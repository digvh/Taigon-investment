<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderReturn;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Quotation;
use App\Models\ServiceRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function adminDashboard(Request $request)
    {
        $startDate = $request->filled('start_date') ? $request->input('start_date') : null;
        $endDate = $request->filled('end_date') ? $request->input('end_date') : null;

        $applyDateFilter = function ($query, string $column = 'created_at') use ($startDate, $endDate) {
            if ($startDate) {
                $query->whereDate($column, '>=', $startDate);
            }
            if ($endDate) {
                $query->whereDate($column, '<=', $endDate);
            }
            return $query;
        };

        $recognizedRevenue = function ($query) {
            return $query->where('order_status', '!=', Order::STATUS_CANCELLED)
                ->where(function ($q) {
                    $q->where('payment_status', 'paid')
                        ->orWhereIn('order_status', [Order::STATUS_DELIVERED, Order::STATUS_COMPLETED]);
                });
        };

        $todayRevenue = (float) $recognizedRevenue(Order::whereDate('created_at', today()))->sum('total_amount');
        $monthRevenue = (float) $recognizedRevenue(
            Order::whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()])
        )->sum('total_amount');

        $filteredOrders = fn () => $applyDateFilter(Order::query());

        $stats = [
            'revenue_today' => $todayRevenue,
            'revenue_this_month' => $monthRevenue,
            'total_revenue' => (float) $recognizedRevenue($filteredOrders())->sum('total_amount'),
            'total_orders' => $filteredOrders()->count(),
            'pending_orders' => $filteredOrders()->where('order_status', Order::STATUS_PENDING)->count(),
            'processing_orders' => $filteredOrders()->where('order_status', Order::STATUS_PROCESSING)->count(),
            'completed_orders' => $filteredOrders()->where('order_status', Order::STATUS_COMPLETED)->count(),
            'cancelled_orders' => $filteredOrders()->where('order_status', Order::STATUS_CANCELLED)->count(),
            'total_products' => Product::count(),
            'low_stock_products' => Product::where('quantity', '>', 0)->where('quantity', '<=', 5)->count(),
            'out_of_stock_products' => Product::where('quantity', '<=', 0)->count(),
            'total_customers' => User::customers()->count(),
            'pending_quotations' => Quotation::where('status', Quotation::STATUS_PENDING)->count(),
            'pending_service_requests' => ServiceRequest::whereIn('status', ['pending', 'scheduled', 'in_progress'])->count(),
        ];

        $paymentSummaries = [
            'paid_total' => (float) $applyDateFilter(Payment::where('status', Payment::STATUS_PAID))->sum('amount'),
            'pending_total' => (float) $applyDateFilter(Payment::whereIn('status', [Payment::STATUS_PENDING, Payment::STATUS_PROCESSING]))->sum('amount'),
            'pending_count' => $applyDateFilter(Payment::whereIn('status', [Payment::STATUS_PENDING, Payment::STATUS_PROCESSING]))->count(),
            'failed_count' => $applyDateFilter(Payment::where('status', Payment::STATUS_FAILED))->count(),
            'refunded_total' => (float) $applyDateFilter(Payment::where('status', Payment::STATUS_REFUNDED))->sum('refunded_amount'),
            'by_method' => $applyDateFilter(Payment::query())
                ->select('provider', DB::raw('COUNT(*) as tx_count'), DB::raw('SUM(amount) as total_amount'))
                ->groupBy('provider')
                ->get(),
        ];

        $deliverySummaries = [
            'processing_count' => $filteredOrders()->where('order_status', Order::STATUS_PROCESSING)->count(),
            'in_transit_count' => $filteredOrders()->where('order_status', Order::STATUS_SHIPPED)->count(),
            'delivered_count' => $filteredOrders()->whereIn('order_status', [Order::STATUS_DELIVERED, Order::STATUS_COMPLETED])->count(),
            'cancelled_count' => $filteredOrders()->where('order_status', Order::STATUS_CANCELLED)->count(),
            'delivery_fees_total' => (float) $filteredOrders()->where('order_status', '!=', Order::STATUS_CANCELLED)->sum('delivery_fee'),
            'open_returns_count' => OrderReturn::whereIn('status', [
                OrderReturn::STATUS_REQUESTED,
                OrderReturn::STATUS_APPROVED,
                OrderReturn::STATUS_ITEMS_RECEIVED,
            ])->count(),
        ];

        $bestSellingProducts = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->join('products', 'products.id', '=', 'order_items.product_id')
            ->whereNull('orders.deleted_at')
            ->where('orders.order_status', '!=', Order::STATUS_CANCELLED)
            ->when($startDate, fn ($q) => $q->whereDate('orders.created_at', '>=', $startDate))
            ->when($endDate, fn ($q) => $q->whereDate('orders.created_at', '<=', $endDate))
            ->select(
                'products.id',
                'products.name',
                'products.category',
                'products.quantity as stock_quantity',
                DB::raw('SUM(order_items.quantity) as units_sold'),
                DB::raw('SUM(order_items.quantity * order_items.price) as revenue')
            )
            ->groupBy('products.id', 'products.name', 'products.category', 'products.quantity')
            ->orderByDesc('units_sold')
            ->limit(6)
            ->get();

        $topCategories = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->join('products', 'products.id', '=', 'order_items.product_id')
            ->whereNull('orders.deleted_at')
            ->where('orders.order_status', '!=', Order::STATUS_CANCELLED)
            ->when($startDate, fn ($q) => $q->whereDate('orders.created_at', '>=', $startDate))
            ->when($endDate, fn ($q) => $q->whereDate('orders.created_at', '<=', $endDate))
            ->select(
                'products.category',
                DB::raw('SUM(order_items.quantity) as units_sold'),
                DB::raw('SUM(order_items.quantity * order_items.price) as revenue')
            )
            ->groupBy('products.category')
            ->orderByDesc('revenue')
            ->limit(6)
            ->get();

        $recentOrders = $applyDateFilter(Order::with(['user', 'deliveryZone']))
            ->orderBy('created_at', 'desc')
            ->limit(8)
            ->get();

        $lowStockProducts = Product::where('quantity', '>', 0)
            ->where('quantity', '<=', 5)
            ->orderBy('quantity')
            ->limit(8)
            ->get();

        $outOfStockProducts = Product::where('quantity', '<=', 0)
            ->orderBy('name')
            ->limit(8)
            ->get();

        $recentCustomers = User::customers()
            ->withCount('orders')
            ->latest()
            ->limit(6)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'paymentSummaries',
            'deliverySummaries',
            'bestSellingProducts',
            'topCategories',
            'recentOrders',
            'lowStockProducts',
            'outOfStockProducts',
            'recentCustomers',
            'startDate',
            'endDate'
        ));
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
