<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use App\Models\Stock;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user    = Auth::user();
        $storeId = $user->store_id;

        if (!$storeId) {
            $stats = [
                'total_products'   => Product::where('is_active', true)->count(),
                'low_stock_count'  => Stock::whereColumn('quantity', '<=', 'min_threshold')->count(),
                'pending_orders'   => Order::where('status', 'pending')->count(),
                'delivered_orders' => Order::where('status', 'delivered')->count(),
            ];
            $recentOrders  = Order::with(['user', 'items.product'])->orderByDesc('created_at')->take(5)->get();
            $criticalStock = Stock::with('product')->whereColumn('quantity', '<=', 'min_threshold')->take(5)->get();
        } else {
            $stats = [
                'total_products'   => Product::where('store_id', $storeId)->where('is_active', true)->count(),
                'low_stock_count'  => Stock::where('store_id', $storeId)->whereColumn('quantity', '<=', 'min_threshold')->count(),
                'pending_orders'   => Order::where('store_id', $storeId)->where('status', 'pending')->count(),
                'delivered_orders' => Order::where('store_id', $storeId)->where('status', 'delivered')->count(),
            ];
            $recentOrders  = Order::with(['user', 'items.product'])->where('store_id', $storeId)->orderByDesc('created_at')->take(5)->get();
            $criticalStock = Stock::with('product')->where('store_id', $storeId)->whereColumn('quantity', '<=', 'min_threshold')->take(5)->get();
        }

        return view('dashboard.index', compact('stats', 'recentOrders', 'criticalStock', 'user'));
    }
}