<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class DashboardController extends Controller
{
    public function adminDashboard()
    {
        $stats = Cache::remember('admin_dashboard_stats', 3600, function () {
            return [
                'total_orders' => Order::count(),
                'pending_orders' => Order::pending()->count(),
                'processing_orders' => Order::processing()->count(),
                'completed_orders' => Order::completed()->count(),
                'cancelled_orders' => Order::cancelled()->count(),
                'total_products' => Product::count(),
                'low_stock_products' => Product::lowStock(5)->count(),
                'total_customers' => User::customers()->count(),
                'total_revenue' => Order::completed()->sum('total_amount'),
            ];
        });

        $recentOrders = Order::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $lowStockProducts = Product::lowStock(5)
            ->orderBy('quantity')
            ->limit(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentOrders', 'lowStockProducts'));
    }

    public function customerDashboard()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $orders = $user->orders()->latest()->limit(5)->get();
        return view('customer.dashboard', compact('orders'));
    }

    public function courierDashboard()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $orders = Order::with(['items.product', 'user'])
            ->where(function ($q) use ($user) {
                $q->where('courier_id', $user->id)
                    ->orWhere(function ($unassigned) {
                        $unassigned->whereNull('courier_id')
                            ->whereIn('order_status', [Order::STATUS_PROCESSING, Order::STATUS_SHIPPED]);
                    });
            })
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->get();

        $assignedCount = Order::where('courier_id', $user->id)->count();
        $inTransitCount = Order::where('courier_id', $user->id)->where('order_status', Order::STATUS_SHIPPED)->count();
        $deliveredCount = Order::where('courier_id', $user->id)->whereIn('order_status', [Order::STATUS_DELIVERED, Order::STATUS_COMPLETED])->count();
        $availableCount = Order::whereNull('courier_id')->whereIn('order_status', [Order::STATUS_PROCESSING, Order::STATUS_SHIPPED])->count();

        return view('courier.dashboard', compact(
            'orders',
            'assignedCount',
            'inTransitCount',
            'deliveredCount',
            'availableCount'
        ));
    }

    public function reports()
    {
        return view('admin.reports.index');
    }
}
