<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use App\Events\OrderStatusChanged;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{
    /**
     * Display a listing of orders for admin.
     */
    public function index(Request $request)
    {
        $query = Order::with(['user', 'courier']);

        if ($request->has('status') && $request->status != 'all') {
            $query->where('order_status', $request->status);
        }

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereLike('tracking_id', "%{$search}%")
                  ->orWhereLike('first_name', "%{$search}%")
                  ->orWhereLike('last_name', "%{$search}%");
            });
        }

        $orders = $query->orderBy('created_at', 'desc')->paginate(20);

        $statusCounts = [
            'pending' => Order::pending()->count(),
            'processing' => Order::processing()->count(),
            'shipped' => Order::shipped()->count(),
            'delivered' => Order::delivered()->count(),
            'completed' => Order::completed()->count(),
            'cancelled' => Order::cancelled()->count(),
        ];

        $couriers = User::couriers()->active()->get();

        return view('admin.orders.index', compact('orders', 'statusCounts', 'couriers'));
    }

    /**
     * Display a single order for admin.
     */
    public function show(Order $order)
    {
        $order->load(['items.product', 'user', 'courier', 'statusHistories']);
        $couriers = User::couriers()->active()->get();
        return view('admin.orders.show', compact('order', 'couriers'));
    }

    /**
     * Update order status.
     */
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:' . implode(',', [
                Order::STATUS_PENDING,
                Order::STATUS_PROCESSING,
                Order::STATUS_SHIPPED,
                Order::STATUS_DELIVERED,
                Order::STATUS_COMPLETED,
                Order::STATUS_CANCELLED,
            ]),
            'notes' => 'nullable|string|max:500',
            'send_notification' => 'boolean',
        ]);

        $oldStatus = $order->order_status;
        $newStatus = $request->status;

        if (!$order->canUpdateStatus($newStatus)) {
            return back()->with('error', 'Invalid status transition.');
        }

        $order->order_status = $newStatus;
        $order->save();

        $order->statusHistories()->create([
            'old_status' => $oldStatus,
            'new_status' => $newStatus,
            'notes' => $request->notes,
            'changed_by' => Auth::id(),
        ]);

        Cache::forget('admin_dashboard_stats');

        if ($request->boolean('send_notification')) {
            event(new OrderStatusChanged($order, $oldStatus, $newStatus));
        }

        Log::info('Admin updated order status', [
            'admin_id' => Auth::id(),
            'order_id' => $order->id,
            'old_status' => $oldStatus,
            'new_status' => $newStatus,
        ]);

        return redirect()->route('admin.orders.show', $order)
            ->with('success', 'Order status updated successfully!');
    }

    /**
     * Assign a courier to the order.
     */
    public function assignCourier(Request $request, Order $order)
    {
        $request->validate([
            'courier_id' => 'required|exists:users,id',
        ]);

        $order->courier_id = $request->courier_id;
        $order->save();

        Log::info('Courier assigned to order', [
            'admin_id' => Auth::id(),
            'order_id' => $order->id,
            'courier_id' => $request->courier_id,
        ]);

        return redirect()->route('admin.orders.show', $order)
            ->with('success', 'Courier assigned successfully!');
    }

    /**
     * Bulk action on orders.
     */
    public function bulkAction(Request $request)
    {
        $request->validate([
            'order_ids' => 'required|array',
            'order_ids.*' => 'exists:orders,id',
            'action' => 'required|in:process,ship,deliver,cancel',
        ]);

        $statusMap = [
            'process' => Order::STATUS_PROCESSING,
            'ship' => Order::STATUS_SHIPPED,
            'deliver' => Order::STATUS_DELIVERED,
            'cancel' => Order::STATUS_CANCELLED,
        ];

        $orders = Order::whereIn('id', $request->order_ids)->get();
        $success = 0;
        $failed = [];

        foreach ($orders as $order) {
            $oldStatus = $order->order_status;
            $newStatus = $statusMap[$request->action];
            if ($order->canUpdateStatus($newStatus)) {
                $order->order_status = $newStatus;
                $order->save();
                $order->statusHistories()->create([
                    'old_status' => $oldStatus,
                    'new_status' => $newStatus,
                    'notes' => 'Bulk action',
                    'changed_by' => (string) Auth::id(),
                ]);
                $success++;
            } else {
                $failed[] = $order->id;
            }
        }

        Cache::forget('admin_dashboard_stats');

        $message = "{$success} orders updated successfully.";
        if (!empty($failed)) {
            $message .= " Failed orders: " . implode(', ', $failed);
        }

        return back()->with('success', $message);
    }
}
