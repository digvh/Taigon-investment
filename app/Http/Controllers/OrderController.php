<?php

namespace App\Http\Controllers;

use App\Http\Requests\OrderRequest;
use App\Models\Cart;
use App\Models\DeliveryZone;
use App\Models\Order;
use App\Models\UserAddress;
use App\Services\CartService;
use App\Services\OrderService;
use App\Services\PromotionService;
use App\Events\OrderStatusChanged;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class OrderController extends Controller
{
    protected OrderService $orderService;

    public function __construct(OrderService $orderService)
    {
        $this->orderService = $orderService;
    }

    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $cacheKey = 'user_orders_' . $user->id . '_page_' . request('page', 1);

        $orders = Cache::remember($cacheKey, 600, function () use ($user) {
            return Order::with('items')
                ->where('user_id', $user->id)
                ->orderBy('created_at', 'desc')
                ->paginate(10);
        });

        return view('customer.orders.index', compact('orders'));
    }

    public function create()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $cartItems = $user->cart()->with(['product', 'variant'])->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $summary = app(PromotionService::class)->calculateCartSummary(
            $cartItems,
            $user->id,
            session('applied_coupon_code')
        );
        $total = $summary['total'];

        $savedAddresses = UserAddress::where('user_id', $user->id)
            ->orderByDesc('is_default')
            ->latest()
            ->get();

        $deliveryZones = DeliveryZone::active()->orderBy('fee')->orderBy('name')->get();

        return view('orders.create', compact('cartItems', 'total', 'summary', 'user', 'savedAddresses', 'deliveryZones'));
    }

    public function show(int $orderId)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $order = Order::with(['items.product', 'statusHistories.changer', 'deliveryZone', 'latestPayment', 'returns'])
            ->where('user_id', $user->id)
            ->findOrFail($orderId);

        return view('customer.orders.show', compact('order'));
    }

    public function reorder(Order $order, CartService $cartService)
    {
        if ((int) $order->user_id !== (int) Auth::id()) {
            abort(403);
        }

        $order->load(['items.product', 'items.variant']);
        $added = 0;
        $skipped = 0;

        foreach ($order->items as $item) {
            if (!$item->product || $item->product->status !== 'active') {
                $skipped++;
                continue;
            }
            try {
                $variantId = $item->variant && $item->variant->is_active ? $item->variant_id : null;
                $cartService->addItem(Auth::id(), $item->product_id, $item->quantity, $variantId);
                $added++;
            } catch (\Exception $e) {
                $skipped++;
            }
        }

        session(['cart_count' => Cart::getTotalItems(Auth::id())]);

        if ($added === 0) {
            return back()->with('error', 'None of the items from this order are currently available in stock.');
        }

        $msg = "{$added} item(s) added back to your cart.";
        if ($skipped > 0) {
            $msg .= " {$skipped} unavailable item(s) were skipped.";
        }

        return redirect()->route('cart.index')->with('success', $msg);
    }

    public function invoice(Request $request, Order $order)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        if ((int) $order->user_id !== (int) $user->id && !$user->isAdmin()) {
            abort(403);
        }

        $order->load(['items.product', 'items.variant', 'user']);

        if ($request->boolean('download')) {
            $html = view('orders.invoice', ['order' => $order, 'isDownload' => true])->render();
            $filename = 'taigon-invoice-' . $order->tracking_id . '.html';
            return response($html, 200, [
                'Content-Type' => 'text/html; charset=UTF-8',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            ]);
        }

        return view('orders.invoice', ['order' => $order, 'isDownload' => false]);
    }

    public function store(OrderRequest $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Get cart items (pass Collection directly, NOT toArray())
        $cartItems = $user->cart()->with(['product', 'variant'])->get();

        if ($cartItems->isEmpty()) {
            return back()->with('error', 'Your cart is empty.');
        }

        try {
            $orderData = $request->validated();
            $orderData['coupon_code'] = session('applied_coupon_code') ?: ($orderData['coupon_code'] ?? null);

            $order = $this->orderService->createOrder(
                $user->id,
                $orderData,
                $cartItems // ✅ Pass the Collection
            );

            // Clear cart and applied coupon after order is placed
            $user->cart()->delete();
            session()->forget('applied_coupon_code');
            session(['cart_count' => 0]);
            Cache::forget('cart_' . $user->id);

            if ($order->latestPayment && $order->payment_method !== \App\Models\Payment::METHOD_COD) {
                return redirect()->route('customer.payments.show', $order->latestPayment)
                    ->with('success', 'Order placed! Complete or verify your payment below.');
            }

            return redirect()->route('customer.orders.success', $order)
                ->with('success', 'Order placed successfully!');

        } catch (\Exception $e) {
            Log::error('Order creation failed: ' . $e->getMessage(), [
                'user_id' => $user->id,
                'trace' => $e->getTraceAsString(),
            ]);
            return back()->with('error', $e->getMessage() ?: 'Failed to place order. Please try again.')->withInput();
        }
    }

    public function cancel(Request $request, Order $order)
    {
        if ((int) $order->user_id !== (int) Auth::id()) {
            abort(403);
        }

        if (!$order->canBeCancelledByCustomer()) {
            return back()->with('error', 'Only pending orders can be cancelled directly. Please contact support for orders already being processed.');
        }

        $validated = $request->validate([
            'cancellation_reason' => 'nullable|string|max:500',
        ]);

        try {
            $this->orderService->cancelOrder(
                $order,
                $validated['cancellation_reason'] ?? 'Cancelled by customer',
                Auth::id(),
                true
            );

            return back()->with('success', "Order #{$order->id} has been cancelled and stock has been restored.");
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function confirmDelivery(Request $request, Order $order)
    {
        if ((int) $order->user_id !== (int) Auth::id()) {
            abort(403);
        }

        if (!in_array($order->order_status, [Order::STATUS_SHIPPED, Order::STATUS_DELIVERED], true)) {
            return back()->with('error', 'Delivery can only be confirmed once your order is shipped or delivered.');
        }

        $validated = $request->validate([
            'proof_of_delivery_note' => 'nullable|string|max:500',
        ]);

        $oldStatus = $order->order_status;

        DB::transaction(function () use ($order, $validated, $oldStatus) {
            $locked = Order::where('id', $order->id)->lockForUpdate()->firstOrFail();

            if ($locked->order_status === Order::STATUS_SHIPPED) {
                $locked->delivered_at = $locked->delivered_at ?? now();
                $locked->statusHistories()->create([
                    'old_status' => Order::STATUS_SHIPPED,
                    'new_status' => Order::STATUS_DELIVERED,
                    'notes' => 'Delivery marked as received by customer',
                    'changed_by' => (string) Auth::id(),
                    'changed_at' => now(),
                ]);
            }

            $locked->order_status = Order::STATUS_COMPLETED;
            $locked->delivered_at = $locked->delivered_at ?? now();
            $locked->delivery_confirmed_at = now();
            $locked->delivery_confirmed_by = 'customer:' . Auth::id();
            if (!empty($validated['proof_of_delivery_note'])) {
                $locked->proof_of_delivery_note = trim(
                    ($locked->proof_of_delivery_note ? $locked->proof_of_delivery_note . ' | ' : '') . $validated['proof_of_delivery_note']
                );
            }
            $locked->save();

            $locked->statusHistories()->create([
                'old_status' => $oldStatus === Order::STATUS_SHIPPED ? Order::STATUS_DELIVERED : $oldStatus,
                'new_status' => Order::STATUS_COMPLETED,
                'notes' => 'Customer confirmed delivery received',
                'changed_by' => (string) Auth::id(),
                'changed_at' => now(),
            ]);
        });

        Cache::forget('admin_dashboard_stats');

        try {
            event(new OrderStatusChanged($order->fresh(), $oldStatus, Order::STATUS_COMPLETED));
        } catch (\Exception $e) {
            Log::warning('OrderStatusChanged dispatch failed: ' . $e->getMessage());
        }

        return back()->with('success', 'Thank you! Delivery has been confirmed and your order is now completed.');
    }

    public function success(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        return view('orders.success', compact('order'));
    }

    public function track(Request $request)
    {
        if ($request->isMethod('post')) {
            $request->validate([
                'tracking_id' => 'required|string|exists:orders,tracking_id',
                'email' => 'required|email',
            ]);

            $cacheKey = 'order_track_' . md5($request->tracking_id . $request->email);
            $order = Cache::remember($cacheKey, 60, function () use ($request) {
                return Order::with(['items.product', 'deliveryZone', 'statusHistories'])
                    ->where('tracking_id', $request->tracking_id)
                    ->where('email', $request->email)
                    ->first();
            });

            if ($order) {
                return view('orders.track', compact('order'));
            }

            return back()->with('error', 'Order not found.');
        }

        return view('orders.track');
    }

    public function courierOrders()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $orders = Order::with(['items.product', 'user', 'deliveryZone'])
            ->where(function ($q) use ($user) {
                $q->where('courier_id', $user->id)
                    ->orWhere(function ($unassigned) {
                        $unassigned->whereNull('courier_id')
                            ->whereIn('order_status', [Order::STATUS_PROCESSING, Order::STATUS_SHIPPED]);
                    });
            })
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('courier.dashboard', [
            'orders' => $orders,
            'assignedCount' => Order::where('courier_id', $user->id)->count(),
            'inTransitCount' => Order::where('courier_id', $user->id)->where('order_status', Order::STATUS_SHIPPED)->count(),
            'deliveredCount' => Order::where('courier_id', $user->id)->whereIn('order_status', [Order::STATUS_DELIVERED, Order::STATUS_COMPLETED])->count(),
            'availableCount' => Order::whereNull('courier_id')->whereIn('order_status', [Order::STATUS_PROCESSING, Order::STATUS_SHIPPED])->count(),
        ]);
    }

    public function updateCourierStatus(Request $request, Order $order)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($order->courier_id !== null && (int) $order->courier_id !== (int) $user->id) {
            abort(403, 'You are not assigned to this order.');
        }

        $request->validate([
            'status' => 'required|in:' . implode(',', [
                Order::STATUS_SHIPPED,
                Order::STATUS_DELIVERED,
                Order::STATUS_COMPLETED,
            ]),
            'notes' => 'nullable|string|max:500',
            'recipient_name' => 'nullable|string|max:120',
            'proof_of_delivery_note' => 'nullable|string|max:500',
            'proof_of_delivery_photo' => 'nullable|image|max:3072',
        ]);

        $oldStatus = $order->order_status;
        $newStatus = $request->status;

        if (!$order->canUpdateStatus($newStatus)) {
            return back()->with('error', "Cannot change order status from {$oldStatus} to {$newStatus}.");
        }

        $podPath = null;
        if ($request->hasFile('proof_of_delivery_photo')) {
            $stored = Storage::disk('public')->putFile('pod', $request->file('proof_of_delivery_photo'));
            $podPath = 'storage/' . $stored;
        }

        DB::transaction(function () use ($order, $user, $oldStatus, $newStatus, $request, $podPath) {
            if ($order->courier_id === null) {
                $order->courier_id = $user->id;
            }
            $order->order_status = $newStatus;
            if (in_array($newStatus, [Order::STATUS_DELIVERED, Order::STATUS_COMPLETED], true)) {
                $order->delivered_at = $order->delivered_at ?? now();
            }
            if ($request->filled('recipient_name')) {
                $order->recipient_name = $request->recipient_name;
            }
            if ($request->filled('proof_of_delivery_note')) {
                $order->proof_of_delivery_note = $request->proof_of_delivery_note;
            }
            if ($podPath) {
                $order->proof_of_delivery_photo = $podPath;
            }
            $order->save();

            $historyNote = $request->notes ?: 'Updated by courier';
            if ($request->filled('recipient_name')) {
                $historyNote .= " (Received by: {$request->recipient_name})";
            }

            $order->statusHistories()->create([
                'old_status' => $oldStatus,
                'new_status' => $newStatus,
                'notes' => $historyNote,
                'changed_by' => (string) $user->id,
                'changed_at' => now(),
            ]);
        });

        Cache::forget('admin_dashboard_stats');

        try {
            event(new OrderStatusChanged($order, $oldStatus, $newStatus));
        } catch (\Exception $e) {
            Log::warning('OrderStatusChanged dispatch failed: ' . $e->getMessage());
        }

        return back()->with('success', "Order #{$order->id} updated to {$newStatus}.");
    }
}
