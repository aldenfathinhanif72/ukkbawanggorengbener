<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalSales = Order::whereMonth('order_date', Carbon::now()->month)
            ->whereYear('order_date', Carbon::now()->year)
            ->sum('total');
        $newOrders = Order::where('status', 'menunggu_pembayaran')->count();
        $criticalStock = Product::where('stock', '<', 10)->count();
        $recentOrders = Order::with('user', 'items.product')
            ->orderBy('created_at', 'desc')
            ->take(4)
            ->get();

        return view('admin.dashboard', compact('totalSales', 'newOrders', 'criticalStock', 'recentOrders'));
            $outOfStockCount = Product::where('stock', 0)->count();

        return view('admin.dashboard', compact('totalSales', 'newOrders', 'criticalStock', 'recentOrders', 'outOfStockCount'));
    }
}