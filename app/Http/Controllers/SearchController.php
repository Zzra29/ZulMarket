<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Member;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SearchController extends Controller
{
    /**
     * Search across products, categories, members, and orders.
     */
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        $products = collect();
        $members = collect();
        $categories = collect();
        $orders = collect();

        if ($q !== '') {
            $products = Product::with('category')
                ->where(function ($query) use ($q): void {
                    $query->where('name', 'like', "%{$q}%")
                        ->orWhere('sku', 'like', "%{$q}%")
                        ->orWhere('description', 'like', "%{$q}%");
                })
                ->limit(12)
                ->get();

            $members = Member::where(function ($query) use ($q): void {
                $query->where('name', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%")
                    ->orWhere('phone', 'like', "%{$q}%");
            })
                ->limit(12)
                ->get();

            $categories = Category::withCount('products')
                ->where('name', 'like', "%{$q}%")
                ->orWhere('description', 'like', "%{$q}%")
                ->limit(12)
                ->get();

            $orders = Order::with(['member', 'user'])
                ->where('invoice_number', 'like', "%{$q}%")
                ->orWhereHas('member', function ($query) use ($q): void {
                    $query->where('name', 'like', "%{$q}%");
                })
                ->latest()
                ->limit(12)
                ->get();
        }

        return view('search.index', compact('q', 'products', 'members', 'categories', 'orders'));
    }
}
