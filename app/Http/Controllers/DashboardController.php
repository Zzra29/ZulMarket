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

class DashboardController extends Controller
{
    /**
     * Display the interactive store dashboard.
     */
    public function index(Request $request): View
    {
        $range = (int) $request->query('range', 7);
        if (! in_array($range, [7, 14, 30], true)) {
            $range = 7;
        }

        $today = Carbon::today();
        $yesterday = Carbon::yesterday();

        $todayRevenue = (int) Order::where('status', 'completed')
            ->whereDate('created_at', $today)
            ->sum('total_amount');

        $yesterdayRevenue = (int) Order::where('status', 'completed')
            ->whereDate('created_at', $yesterday)
            ->sum('total_amount');

        $revenueGrowth = $yesterdayRevenue > 0
            ? round((($todayRevenue - $yesterdayRevenue) / $yesterdayRevenue) * 100, 1)
            : ($todayRevenue > 0 ? 100.0 : 0.0);

        $todayOrdersCount = Order::where('status', 'completed')
            ->whereDate('created_at', $today)
            ->count();

        $todayItemsSold = (int) OrderItem::whereHas('order', function ($query) use ($today): void {
            $query->where('status', 'completed')->whereDate('created_at', $today);
        })->sum('quantity');

        $totalProducts = Product::count();
        $lowStockCount = Product::where('stock', '<=', 10)->count();

        $activeMembers = Member::where('status', 'active')->count();
        $totalMembers = Member::count();
        $totalCategories = Category::count();

        // Build daily sales series for Chart.js
        $startDate = Carbon::today()->subDays($range - 1);
        $dailyOrders = Order::where('status', 'completed')
            ->whereDate('created_at', '>=', $startDate)
            ->select(
                DB::raw('DATE(created_at) as date_key'),
                DB::raw('SUM(total_amount) as total_revenue'),
                DB::raw('COUNT(*) as order_count')
            )
            ->groupBy('date_key')
            ->get()
            ->keyBy('date_key');

        $chartLabels = [];
        $chartRevenues = [];
        $chartOrderCounts = [];

        for ($i = 0; $i < $range; $i++) {
            $date = $startDate->copy()->addDays($i);
            $key = $date->format('Y-m-d');
            $row = $dailyOrders->get($key);

            $chartLabels[] = $date->format('d M');
            $chartRevenues[] = $row ? (int) $row->total_revenue : 0;
            $chartOrderCounts[] = $row ? (int) $row->order_count : 0;
        }

        // Payment method distribution
        $paymentRows = Order::where('status', 'completed')
            ->whereDate('created_at', '>=', $startDate)
            ->select('payment_method', DB::raw('COUNT(*) as total_orders'), DB::raw('SUM(total_amount) as total_amount'))
            ->groupBy('payment_method')
            ->get();

        $paymentLabels = [];
        $paymentTotals = [];
        $methodNames = [
            'cash' => 'Tunai (Cash)',
            'qris' => 'QRIS',
            'transfer' => 'Transfer Bank',
            'debit' => 'Kartu Debit',
        ];
        foreach ($paymentRows as $payment) {
            $paymentLabels[] = $methodNames[$payment->payment_method] ?? ucfirst($payment->payment_method);
            $paymentTotals[] = (int) $payment->total_amount;
        }

        $recentOrders = Order::with(['member', 'user'])
            ->latest()
            ->take(6)
            ->get();

        $lowStockProducts = Product::with('category')
            ->where('stock', '<=', 10)
            ->orderBy('stock')
            ->take(6)
            ->get();

        $topProducts = OrderItem::select(
            'product_name',
            DB::raw('SUM(quantity) as total_qty'),
            DB::raw('SUM(subtotal) as total_sales')
        )
            ->whereHas('order', function ($query): void {
                $query->where('status', 'completed');
            })
            ->groupBy('product_name')
            ->orderByDesc('total_qty')
            ->take(5)
            ->get();

        return view('dashboard.index', compact(
            'range',
            'todayRevenue',
            'revenueGrowth',
            'todayOrdersCount',
            'todayItemsSold',
            'totalProducts',
            'lowStockCount',
            'activeMembers',
            'totalMembers',
            'totalCategories',
            'chartLabels',
            'chartRevenues',
            'chartOrderCounts',
            'paymentLabels',
            'paymentTotals',
            'recentOrders',
            'lowStockProducts',
            'topProducts'
        ));
    }
}
