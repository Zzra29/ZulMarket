<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Member;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * Display the interactive POS order screen.
     */
    public function create(): View
    {
        $categories = Category::where('is_active', true)
            ->orderBy('name')
            ->get();

        $products = Product::with('category')
            ->where('is_active', true)
            ->orderByDesc('stock')
            ->orderBy('name')
            ->get();

        $members = Member::where('status', 'active')
            ->orderBy('name')
            ->get();

        return view('transactions.order', compact('categories', 'products', 'members'));
    }

    /**
     * Process and store a POS order transaction atomically.
     */
    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'member_id' => ['nullable', 'exists:members,id'],
            'payment_method' => ['required', Rule::in(['cash', 'qris', 'transfer', 'debit'])],
            'discount_percent' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'tax_percent' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'paid_amount' => ['required', 'integer', 'min:0'],
            'notes' => ['nullable', 'string', 'max:500'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:10000'],
        ]);

        // Consolidate duplicate product IDs
        $quantitiesByProduct = [];
        foreach ($validated['items'] as $item) {
            $pid = (int) $item['product_id'];
            $quantitiesByProduct[$pid] = ($quantitiesByProduct[$pid] ?? 0) + (int) $item['quantity'];
        }

        $order = DB::transaction(function () use ($request, $validated, $quantitiesByProduct): Order {
            $productIds = array_keys($quantitiesByProduct);
            $products = Product::whereIn('id', $productIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $subtotal = 0;
            $lineItems = [];

            foreach ($quantitiesByProduct as $productId => $qty) {
                $product = $products->get($productId);
                if (! $product || ! $product->is_active) {
                    throw ValidationException::withMessages([
                        'items' => ['Salah satu produk tidak tersedia atau non-aktif.'],
                    ]);
                }

                if ($product->stock < $qty) {
                    throw ValidationException::withMessages([
                        'items' => ["Stok produk {$product->name} tidak mencukupi (tersisa {$product->stock})."],
                    ]);
                }

                $lineSubtotal = $product->price * $qty;
                $subtotal += $lineSubtotal;

                $lineItems[] = [
                    'product' => $product,
                    'quantity' => $qty,
                    'price' => $product->price,
                    'subtotal' => $lineSubtotal,
                ];
            }

            $discountPercent = round((float) ($validated['discount_percent'] ?? 0), 2);
            $taxPercent = round((float) ($validated['tax_percent'] ?? 0), 2);

            $discountAmount = (int) round($subtotal * ($discountPercent / 100));
            $afterDiscount = max(0, $subtotal - $discountAmount);
            $taxAmount = (int) round($afterDiscount * ($taxPercent / 100));
            $totalAmount = $afterDiscount + $taxAmount;

            $paidAmount = (int) $validated['paid_amount'];
            if ($validated['payment_method'] === 'cash') {
                if ($paidAmount < $totalAmount) {
                    throw ValidationException::withMessages([
                        'paid_amount' => ['Nominal bayar tunai tidak boleh kurang dari total pembayaran.'],
                    ]);
                }
            } elseif ($paidAmount < $totalAmount) {
                $paidAmount = $totalAmount;
            }

            $changeAmount = max(0, $paidAmount - $totalAmount);

            $invoiceNumber = $this->generateInvoiceNumber();

            $order = Order::create([
                'invoice_number' => $invoiceNumber,
                'user_id' => $request->user()?->id,
                'member_id' => $validated['member_id'] ?? null,
                'subtotal' => $subtotal,
                'discount_percent' => $discountPercent,
                'discount_amount' => $discountAmount,
                'tax_percent' => $taxPercent,
                'tax_amount' => $taxAmount,
                'total_amount' => $totalAmount,
                'payment_method' => $validated['payment_method'],
                'paid_amount' => $paidAmount,
                'change_amount' => $changeAmount,
                'status' => 'completed',
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($lineItems as $line) {
                /** @var Product $product */
                $product = $line['product'];

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'product_sku' => $product->sku,
                    'price' => $line['price'],
                    'quantity' => $line['quantity'],
                    'subtotal' => $line['subtotal'],
                ]);

                $product->decrement('stock', $line['quantity']);
            }

            return $order->load(['items', 'member', 'user']);
        });

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Transaksi {$order->invoice_number} berhasil diproses.",
                'order' => [
                    'id' => $order->id,
                    'invoice_number' => $order->invoice_number,
                    'created_at' => $order->created_at->format('d M Y H:i'),
                    'cashier' => $order->user?->name ?? 'Kasir',
                    'member' => $order->member?->name ?? 'Umum',
                    'subtotal' => $order->subtotal,
                    'discount_percent' => $order->discount_percent,
                    'discount_amount' => $order->discount_amount,
                    'tax_percent' => $order->tax_percent,
                    'tax_amount' => $order->tax_amount,
                    'total_amount' => $order->total_amount,
                    'payment_method_label' => $order->payment_method_label,
                    'paid_amount' => $order->paid_amount,
                    'change_amount' => $order->change_amount,
                    'notes' => $order->notes,
                    'items' => $order->items->map(fn (OrderItem $item): array => [
                        'name' => $item->product_name,
                        'price' => $item->price,
                        'quantity' => $item->quantity,
                        'subtotal' => $item->subtotal,
                    ])->values(),
                    'receipt_url' => route('transactions.receipt', $order),
                    'show_url' => route('transactions.show', $order),
                ],
                'updated_stocks' => Product::whereIn('id', array_keys($quantitiesByProduct))
                    ->pluck('stock', 'id'),
            ]);
        }

        return redirect()
            ->route('transactions.show', $order)
            ->with('success', "Transaksi {$order->invoice_number} berhasil disimpan.");
    }

    /**
     * Display transaction history with filters and summary KPIs.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');
        $paymentMethod = $request->query('payment_method', 'all');
        $status = $request->query('status', 'all');

        $baseQuery = Order::query()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($q) use ($search): void {
                    $q->where('invoice_number', 'like', "%{$search}%")
                        ->orWhereHas('member', function ($mq) use ($search): void {
                            $mq->where('name', 'like', "%{$search}%");
                        })
                        ->orWhereHas('user', function ($uq) use ($search): void {
                            $uq->where('name', 'like', "%{$search}%");
                        });
                });
            })
            ->when($startDate, fn ($query) => $query->whereDate('created_at', '>=', $startDate))
            ->when($endDate, fn ($query) => $query->whereDate('created_at', '<=', $endDate))
            ->when(in_array($paymentMethod, ['cash', 'qris', 'transfer', 'debit'], true), function ($query) use ($paymentMethod): void {
                $query->where('payment_method', $paymentMethod);
            })
            ->when(in_array($status, ['completed', 'cancelled'], true), function ($query) use ($status): void {
                $query->where('status', $status);
            });

        $orders = (clone $baseQuery)
            ->with(['member', 'user'])
            ->withCount('items')
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $completedQuery = (clone $baseQuery)->where('status', 'completed');
        $summary = [
            'total_orders' => (clone $baseQuery)->count(),
            'completed_orders' => (clone $completedQuery)->count(),
            'total_revenue' => (int) (clone $completedQuery)->sum('total_amount'),
            'avg_order' => (int) round((float) ((clone $completedQuery)->avg('total_amount') ?? 0)),
        ];

        return view('transactions.history', compact(
            'orders',
            'search',
            'startDate',
            'endDate',
            'paymentMethod',
            'status',
            'summary'
        ));
    }

    /**
     * Display detailed information for a specific transaction.
     */
    public function show(Order $order): View
    {
        $order->load(['items.product', 'member', 'user']);

        return view('transactions.show', compact('order'));
    }

    /**
     * Display a printable thermal receipt for a specific transaction.
     */
    public function receipt(Order $order): View
    {
        $order->load(['items', 'member', 'user']);

        return view('transactions.receipt', compact('order'));
    }

    /**
     * Cancel a completed transaction and restore product stock.
     */
    public function cancel(Order $order): RedirectResponse
    {
        if ($order->status === 'cancelled') {
            return back()->with('warning', "Transaksi {$order->invoice_number} sudah dibatalkan sebelumnya.");
        }

        DB::transaction(function () use ($order): void {
            $order->load('items');

            foreach ($order->items as $item) {
                if ($item->product_id) {
                    Product::where('id', $item->product_id)->increment('stock', $item->quantity);
                }
            }

            $order->update(['status' => 'cancelled']);
        });

        return back()->with('success', "Transaksi {$order->invoice_number} dibatalkan dan stok produk telah dikembalikan.");
    }

    /**
     * Generate a unique daily invoice number.
     */
    private function generateInvoiceNumber(): string
    {
        $datePrefix = now()->format('Ymd');
        $todayCount = Order::whereDate('created_at', today())->count() + 1;

        do {
            $candidate = 'INV-'.$datePrefix.'-'.str_pad((string) $todayCount, 4, '0', STR_PAD_LEFT);
            $exists = Order::where('invoice_number', $candidate)->exists();
            if ($exists) {
                $todayCount++;
            }
        } while ($exists);

        if (strlen($candidate) > 40) {
            return 'INV-'.$datePrefix.'-'.strtoupper(Str::random(5));
        }

        return $candidate;
    }
}
