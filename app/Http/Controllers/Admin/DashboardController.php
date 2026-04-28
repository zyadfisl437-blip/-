<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $stats = [
            'products' => Product::query()->count(),
            'orders' => Order::query()->count(),
            'pending_orders' => Order::query()->where('status', 'pending')->count(),
        ];

        $latestOrders = Order::query()
            ->latest()
            ->limit(10)
            ->get();

        return view('admin.dashboard', [
            'stats' => $stats,
            'latestOrders' => $latestOrders,
        ]);
    }
}

