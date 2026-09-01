<?php

namespace App\Http\Controllers;

use App\Http\Requests\OrderRequest;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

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
        $cartItems = $user->cart()->with('product')->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $total = $cartItems->sum(function ($item) {
            return $item->quantity * $item->product->price;
        });

        return view('orders.create', compact('cartItems', 'total', 'user'));
    }

    public function show(int $orderId)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $order = Order::with(['items.product', 'statusHistories'])
            ->where('user_id', $user->id)
            ->findOrFail($orderId);

        return view('customer.orders.show', compact('order'));
    }

    public function store(OrderRequest $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Get cart items (pass Collection directly, NOT toArray())
        $cartItems = $user->cart()->with('product')->get();

        if ($cartItems->isEmpty()) {
            return back()->with('error', 'Your cart is empty.');
        }

        try {
            $order = $this->orderService->createOrder(
                $user->id,
                $request->validated(),
                $cartItems // ✅ Pass the Collection
            );

            // Clear cart after order is placed
            $user->cart()->delete();
            session(['cart_count' => 0]);
            Cache::forget('cart_' . $user->id);

            return redirect()->route('customer.orders.success', $order)
                ->with('success', 'Order placed successfully!');

        } catch (\Exception $e) {
            Log::error('Order creation failed: ' . $e->getMessage(), [
                'user_id' => $user->id,
                'trace' => $e->getTraceAsString(),
            ]);
            return back()->with('error', 'Failed to place order. Please try again.');
        }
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
            $order = Cache::remember($cacheKey, 300, function () use ($request) {
                return Order::where('tracking_id', $request->tracking_id)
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
}
