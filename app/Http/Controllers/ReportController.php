<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Member;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    /**
     * Resolve start and end dates from the request with sensible 30-day defaults.
     *
     * @return array{0: Carbon, 1: Carbon}
     */
    private function resolveDateRange(Request $request): array
    {
        $endDate = $request->query('end_date')
            ? Carbon::parse((string) $request->query('end_date'))->endOfDay()
            : Carbon::today()->endOfDay();

        $startDate = $request->query('start_date')
            ? Carbon::parse((string) $request->query('start_date'))->startOfDay()
            : $endDate->copy()->subDays(29)->startOfDay();

        if ($startDate->greaterThan($endDate)) {
            [$startDate, $endDate] = [$endDate->copy()->startOfDay(), $startDate->copy()->endOfDay()];
        }

        return [$startDate, $endDate];
    }

    /**
     * Stream a UTF-8 CSV download response.
     *
     * @param  list<string>  $headers
     * @param  iterable<list<string|int|float|null>>  $rows
     */
    private function streamCsv(string $filename, array $headers, iterable $rows): StreamedResponse
    {
        return response()->streamDownload(function () use ($headers, $rows): void {
            $handle = fopen('php://output', 'w');
            if ($handle === false) {
                return;
            }
            // UTF-8 BOM for Excel compatibility
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, $headers);
            foreach ($rows as $row) {
                fputcsv($handle, $row);
            }
            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Display the Transactions report with charts and optional CSV export.
     */
    public function transactions(Request $request): View|StreamedResponse
    {
        [$startDate, $endDate] = $this->resolveDateRange($request);
        $paymentMethod = $request->query('payment_method', 'all');
        $status = $request->query('status', 'completed');

        $baseQuery = Order::query()
            ->whereBetween('created_at', [$startDate, $endDate])
            ->when(in_array($paymentMethod, ['cash', 'qris', 'transfer', 'debit'], true), function ($query) use ($paymentMethod): void {
                $query->where('payment_method', $paymentMethod);
            })
            ->when(in_array($status, ['completed', 'cancelled'], true), function ($query) use ($status): void {
                $query->where('status', $status);
            });

        if ($request->query('export') === 'csv') {
            $exportOrders = (clone $baseQuery)->with(['member', 'user'])->latest()->get();
            $rows = $exportOrders->map(fn (Order $o): array => [
                $o->invoice_number,
                $o->created_at->format('Y-m-d H:i:s'),
                $o->member?->name ?? 'Umum',
                $o->user?->name ?? '-',
                $o->payment_method_label,
                $o->subtotal,
                $o->discount_amount,
                $o->tax_amount,
                $o->total_amount,
                $o->status,
            ]);

            return $this->streamCsv(
                'laporan-transaksi-'.now()->format('Ymd-His').'.csv',
                ['Invoice', 'Tanggal', 'Member', 'Kasir', 'Metode', 'Subtotal', 'Diskon', 'Pajak', 'Total', 'Status'],
                $rows
            );
        }

        $completedQuery = (clone $baseQuery)->where('status', 'completed');
        $summary = [
            'total_orders' => (clone $baseQuery)->count(),
            'completed_orders' => (clone $completedQuery)->count(),
            'total_revenue' => (int) (clone $completedQuery)->sum('total_amount'),
            'total_discount' => (int) (clone $completedQuery)->sum('discount_amount'),
            'avg_order' => (int) round((float) ((clone $completedQuery)->avg('total_amount') ?? 0)),
        ];

        $dailyRows = (clone $completedQuery)
            ->select(
                DB::raw('DATE(created_at) as date_key'),
                DB::raw('SUM(total_amount) as revenue'),
                DB::raw('COUNT(*) as count')
            )
            ->groupBy('date_key')
            ->orderBy('date_key')
            ->get();

        $chartLabels = $dailyRows->map(fn ($r): string => Carbon::parse($r->date_key)->format('d M'))->values();
        $chartRevenues = $dailyRows->map(fn ($r): int => (int) $r->revenue)->values();
        $chartCounts = $dailyRows->map(fn ($r): int => (int) $r->count)->values();

        $paymentRows = (clone $completedQuery)
            ->select('payment_method', DB::raw('SUM(total_amount) as total_amount'))
            ->groupBy('payment_method')
            ->get();

        $methodMap = ['cash' => 'Tunai', 'qris' => 'QRIS', 'transfer' => 'Transfer', 'debit' => 'Debit'];
        $paymentLabels = $paymentRows->map(fn ($r): string => $methodMap[$r->payment_method] ?? ucfirst($r->payment_method))->values();
        $paymentTotals = $paymentRows->map(fn ($r): int => (int) $r->total_amount)->values();

        $orders = (clone $baseQuery)
            ->with(['member', 'user'])
            ->withCount('items')
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('reports.transactions', [
            'orders' => $orders,
            'startDate' => $startDate->format('Y-m-d'),
            'endDate' => $endDate->format('Y-m-d'),
            'paymentMethod' => $paymentMethod,
            'status' => $status,
            'summary' => $summary,
            'chartLabels' => $chartLabels,
            'chartRevenues' => $chartRevenues,
            'chartCounts' => $chartCounts,
            'paymentLabels' => $paymentLabels,
            'paymentTotals' => $paymentTotals,
        ]);
    }

    /**
     * Display the Products sales & stock report with charts and optional CSV export.
     */
    public function products(Request $request): View|StreamedResponse
    {
        [$startDate, $endDate] = $this->resolveDateRange($request);
        $categoryId = $request->query('category_id');

        $salesByProduct = OrderItem::query()
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.status', 'completed')
            ->whereBetween('orders.created_at', [$startDate, $endDate])
            ->select(
                'order_items.product_id',
                DB::raw('SUM(order_items.quantity) as qty_sold'),
                DB::raw('SUM(order_items.subtotal) as revenue')
            )
            ->groupBy('order_items.product_id')
            ->get()
            ->keyBy('product_id');

        $products = Product::with('category')
            ->when($categoryId, fn ($query) => $query->where('category_id', $categoryId))
            ->get()
            ->map(function (Product $product) use ($salesByProduct): array {
                $stat = $salesByProduct->get($product->id);

                return [
                    'product' => $product,
                    'qty_sold' => $stat ? (int) $stat->qty_sold : 0,
                    'revenue' => $stat ? (int) $stat->revenue : 0,
                ];
            })
            ->sortByDesc('qty_sold')
            ->values();

        $totalRevenue = $products->sum('revenue');
        $totalQtySold = $products->sum('qty_sold');

        if ($request->query('export') === 'csv') {
            $rows = $products->map(fn (array $row): array => [
                $row['product']->sku ?: '-',
                $row['product']->name,
                $row['product']->category?->name ?? '-',
                $row['product']->price,
                $row['product']->stock,
                $row['qty_sold'],
                $row['revenue'],
            ]);

            return $this->streamCsv(
                'laporan-produk-'.now()->format('Ymd-His').'.csv',
                ['SKU', 'Nama Produk', 'Kategori', 'Harga', 'Stok Tersisa', 'Qty Terjual', 'Total Omzet'],
                $rows
            );
        }

        $top10 = $products->where('qty_sold', '>', 0)->take(10)->values();
        $chartLabels = $top10->map(fn (array $r): string => $r['product']->name)->values();
        $chartQtys = $top10->map(fn (array $r): int => $r['qty_sold'])->values();
        $chartRevenues = $top10->map(fn (array $r): int => $r['revenue'])->values();

        $summary = [
            'total_products' => $products->count(),
            'total_qty_sold' => $totalQtySold,
            'total_revenue' => $totalRevenue,
            'best_seller' => $top10->first()['product']->name ?? '-',
            'low_stock_count' => $products->filter(fn (array $r): bool => $r['product']->stock <= 10)->count(),
        ];

        $categories = Category::orderBy('name')->get();

        return view('reports.products', [
            'rows' => $products,
            'categories' => $categories,
            'categoryId' => $categoryId,
            'startDate' => $startDate->format('Y-m-d'),
            'endDate' => $endDate->format('Y-m-d'),
            'summary' => $summary,
            'chartLabels' => $chartLabels,
            'chartQtys' => $chartQtys,
            'chartRevenues' => $chartRevenues,
        ]);
    }

    /**
     * Display the Members activity & spending report with charts and optional CSV export.
     */
    public function members(Request $request): View|StreamedResponse
    {
        [$startDate, $endDate] = $this->resolveDateRange($request);
        $status = $request->query('status', 'all');

        $ordersByMember = Order::query()
            ->where('status', 'completed')
            ->whereNotNull('member_id')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->select(
                'member_id',
                DB::raw('COUNT(*) as order_count'),
                DB::raw('SUM(total_amount) as total_spent'),
                DB::raw('MAX(created_at) as last_order_at')
            )
            ->groupBy('member_id')
            ->get()
            ->keyBy('member_id');

        $itemsByMember = OrderItem::query()
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.status', 'completed')
            ->whereNotNull('orders.member_id')
            ->whereBetween('orders.created_at', [$startDate, $endDate])
            ->select('orders.member_id', DB::raw('SUM(order_items.quantity) as total_items'))
            ->groupBy('orders.member_id')
            ->pluck('total_items', 'orders.member_id');

        $members = Member::query()
            ->when(in_array($status, ['active', 'inactive'], true), fn ($query) => $query->where('status', $status))
            ->get()
            ->map(function (Member $member) use ($ordersByMember, $itemsByMember): array {
                $stat = $ordersByMember->get($member->id);

                return [
                    'member' => $member,
                    'order_count' => $stat ? (int) $stat->order_count : 0,
                    'total_items' => (int) ($itemsByMember[$member->id] ?? 0),
                    'total_spent' => $stat ? (int) $stat->total_spent : 0,
                    'last_order_at' => $stat?->last_order_at ? Carbon::parse($stat->last_order_at) : null,
                ];
            })
            ->sortByDesc('total_spent')
            ->values();

        if ($request->query('export') === 'csv') {
            $rows = $members->map(fn (array $row): array => [
                $row['member']->name,
                $row['member']->email ?: '-',
                $row['member']->phone ?: '-',
                $row['member']->status,
                $row['order_count'],
                $row['total_items'],
                $row['total_spent'],
                $row['last_order_at']?->format('Y-m-d H:i') ?? '-',
            ]);

            return $this->streamCsv(
                'laporan-member-'.now()->format('Ymd-His').'.csv',
                ['Nama Member', 'Email', 'Telepon', 'Status', 'Jumlah Transaksi', 'Total Item', 'Total Belanja', 'Transaksi Terakhir'],
                $rows
            );
        }

        $activeBuyers = $members->where('order_count', '>', 0)->values();
        $totalSpent = $members->sum('total_spent');
        $topMembers = $activeBuyers->take(8)->values();

        $summary = [
            'total_members' => $members->count(),
            'active_buyers' => $activeBuyers->count(),
            'total_spent' => $totalSpent,
            'avg_spent' => $activeBuyers->count() > 0 ? (int) round($totalSpent / $activeBuyers->count()) : 0,
        ];

        $chartLabels = $topMembers->map(fn (array $r): string => $r['member']->name)->values();
        $chartSpends = $topMembers->map(fn (array $r): int => $r['total_spent'])->values();

        return view('reports.members', [
            'rows' => $members,
            'status' => $status,
            'startDate' => $startDate->format('Y-m-d'),
            'endDate' => $endDate->format('Y-m-d'),
            'summary' => $summary,
            'chartLabels' => $chartLabels,
            'chartSpends' => $chartSpends,
        ]);
    }
}
