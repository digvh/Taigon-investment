<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DeliveryZone;
use App\Models\Order;
use App\Models\User;
use App\Events\OrderStatusChanged;
use App\Services\OrderService;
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
        $order->load(['items.product', 'user', 'courier', 'statusHistories.changer', 'deliveryZone', 'latestPayment', 'returns']);
        $couriers = User::couriers()->active()->get();
        $deliveryZones = DeliveryZone::active()->orderBy('fee')->get();
        return view('admin.orders.show', compact('order', 'couriers', 'deliveryZones'));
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

        if ($newStatus === Order::STATUS_CANCELLED) {
            app(OrderService::class)->cancelOrder(
                $order,
                $request->notes ?: 'Cancelled by administrator',
                Auth::id(),
                $request->boolean('send_notification')
            );

            return redirect()->route('admin.orders.show', $order)
                ->with('success', 'Order cancelled, stock restored, and customer updated.');
        }

        $order->order_status = $newStatus;
        if (in_array($newStatus, [Order::STATUS_DELIVERED, Order::STATUS_COMPLETED], true)) {
            $order->delivered_at = $order->delivered_at ?? now();
        }
        $order->save();

        $order->statusHistories()->create([
            'old_status' => $oldStatus,
            'new_status' => $newStatus,
            'notes' => $request->notes,
            'changed_by' => Auth::id(),
            'changed_at' => now(),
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

        $courier = User::couriers()->active()->find($request->courier_id);
        if (!$courier) {
            return back()->with('error', 'Selected user is not an active courier.');
        }

        $order->courier_id = $courier->id;
        $order->save();

        $order->statusHistories()->create([
            'old_status' => $order->order_status,
            'new_status' => $order->order_status,
            'notes' => "Courier assigned: {$courier->full_name} ({$courier->phone})",
            'changed_by' => Auth::id(),
            'changed_at' => now(),
        ]);

        Log::info('Courier assigned to order', [
            'admin_id' => Auth::id(),
            'order_id' => $order->id,
            'courier_id' => $courier->id,
        ]);

        return redirect()->route('admin.orders.show', $order)
            ->with('success', 'Courier assigned successfully!');
    }

    public function updateEstimate(Request $request, Order $order)
    {
        $validated = $request->validate([
            'estimated_delivery_date' => 'required|date',
            'delivery_zone_id' => 'nullable|exists:delivery_zones,id',
            'notes' => 'nullable|string|max:300',
        ]);

        $order->estimated_delivery_date = $validated['estimated_delivery_date'];
        if (!empty($validated['delivery_zone_id'])) {
            $order->delivery_zone_id = $validated['delivery_zone_id'];
        }
        $order->save();

        $order->statusHistories()->create([
            'old_status' => $order->order_status,
            'new_status' => $order->order_status,
            'notes' => "Estimated delivery date updated to {$order->estimated_delivery_date->format('M j, Y')}"
                . (!empty($validated['notes']) ? " ({$validated['notes']})" : ''),
            'changed_by' => Auth::id(),
            'changed_at' => now(),
        ]);

        return back()->with('success', 'Estimated delivery details updated.');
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
                if ($newStatus === Order::STATUS_CANCELLED) {
                    app(OrderService::class)->cancelOrder($order, 'Bulk admin cancellation', Auth::id(), false);
                } else {
                    $order->order_status = $newStatus;
                    if ($newStatus === Order::STATUS_DELIVERED) {
                        $order->delivered_at = $order->delivered_at ?? now();
                    }
                    $order->save();
                    $order->statusHistories()->create([
                        'old_status' => $oldStatus,
                        'new_status' => $newStatus,
                        'notes' => 'Bulk action',
                        'changed_by' => (string) Auth::id(),
                        'changed_at' => now(),
                    ]);
                }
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
