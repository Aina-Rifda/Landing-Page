<?php

namespace App\Http\Controllers;

use App\Models\Flower;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            return view('dashboard', [
                'isAdmin' => true,
                'totalRevenue' => (int) Order::query()
                    ->where('status', '!=', Order::STATUS_CANCELLED)
                    ->sum('total_amount'),
                'pendingOrdersCount' => Order::query()
                    ->where('status', Order::STATUS_PENDING)
                    ->count(),
                'totalOrdersCount' => Order::query()->count(),
                'activeFlowersCount' => Flower::query()->active()->count(),
                'lowStockFlowers' => Flower::query()
                    ->with('category')
                    ->where('stock', '<=', 5)
                    ->orderBy('stock')
                    ->limit(5)
                    ->get(),
                'recentOrders' => Order::query()
                    ->with('items')
                    ->latest()
                    ->limit(6)
                    ->get(),
            ]);
        }

        $orders = $user->orders()
            ->with('items')
            ->latest()
            ->paginate(8);

        return view('dashboard', [
            'isAdmin' => false,
            'orders' => $orders,
        ]);
    }
}
