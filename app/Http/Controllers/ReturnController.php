<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderReturn;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\StockMovement;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ReturnController extends Controller
{
    public function customerIndex()
    {
        $returns = OrderReturn::with('order')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(15);

        return view('customer.returns.index', compact('returns'));
    }

    public function store(Request $request, Order $order)
    {
        if ((int) $order->user_id !== (int) Auth::id()) {
            abort(403);
        }

        if (!$order->canRequestReturn()) {
            return back()->with('error', 'Return or refund requests are only permitted for delivered or completed orders.');
        }

        $hasOpen = $order->returns()
            ->whereIn('status', [
                OrderReturn::STATUS_REQUESTED,
                OrderReturn::STATUS_APPROVED,
                OrderReturn::STATUS_ITEMS_RECEIVED,
            ])
            ->exists();

        if ($hasOpen) {
            return back()->with('error', 'There is already an active return request for this order.');
        }

        $validated = $request->validate([
            'resolution_type' => 'required|in:refund,replacement',
            'reason' => 'required|string|max:255',
            'requested_amount' => 'nullable|numeric|min:0|max:' . (float) $order->total_amount,
            'customer_notes' => 'nullable|string|max:1500',
        ]);

        $orderReturn = OrderReturn::create([
            'return_number' => 'RET-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6)),
            'order_id' => $order->id,
            'user_id' => Auth::id(),
            'status' => OrderReturn::STATUS_REQUESTED,
            'resolution_type' => $validated['resolution_type'],
            'reason' => $validated['reason'],
            'customer_notes' => $validated['customer_notes'] ?? null,
            'requested_amount' => $validated['requested_amount'] ?? $order->total_amount,
        ]);

        $order->statusHistories()->create([
            'old_status' => $order->order_status,
            'new_status' => $order->order_status,
            'notes' => "Return/refund request submitted ({$orderReturn->return_number}): {$validated['reason']}",
            'changed_by' => (string) Auth::id(),
            'changed_at' => now(),
        ]);

        return back()->with('success', "Return request {$orderReturn->return_number} submitted for review.");
    }

    public function adminIndex(Request $request)
    {
        $query = OrderReturn::with(['order.latestPayment', 'user']);

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        $returns = $query->latest()->paginate(20);
        $counts = [
            'all' => OrderReturn::count(),
            'requested' => OrderReturn::where('status', OrderReturn::STATUS_REQUESTED)->count(),
            'approved' => OrderReturn::where('status', OrderReturn::STATUS_APPROVED)->count(),
            'items_received' => OrderReturn::where('status', OrderReturn::STATUS_ITEMS_RECEIVED)->count(),
            'refunded' => OrderReturn::where('status', OrderReturn::STATUS_REFUNDED)->count(),
            'rejected' => OrderReturn::where('status', OrderReturn::STATUS_REJECTED)->count(),
        ];

        return view('admin.returns.index', compact('returns', 'counts'));
    }

    public function update(Request $request, OrderReturn $orderReturn, PaymentService $paymentService)
    {
        $validated = $request->validate([
            'status' => 'required|in:' . implode(',', array_keys(OrderReturn::STATUSES)),
            'approved_refund_amount' => 'nullable|numeric|min:0',
            'admin_notes' => 'nullable|string|max:1500',
            'restock_items' => 'nullable|boolean',
        ]);

        DB::transaction(function () use ($request, $orderReturn, $validated, $paymentService) {
            $locked = OrderReturn::where('id', $orderReturn->id)
                ->with('order.items')
                ->lockForUpdate()
                ->firstOrFail();

            $newStatus = $validated['status'];
            $refundAmount = $validated['approved_refund_amount'] !== null
                ? min((float) $locked->order->total_amount, (float) $validated['approved_refund_amount'])
                : (float) $locked->requested_amount;

            $locked->status = $newStatus;
            $locked->approved_refund_amount = $refundAmount;
            $locked->admin_notes = $validated['admin_notes'] ?? $locked->admin_notes;
            $locked->reviewed_by = Auth::id();
            $locked->reviewed_at = now();
            if (in_array($newStatus, [OrderReturn::STATUS_REFUNDED, OrderReturn::STATUS_REJECTED], true)) {
                $locked->completed_at = now();
            }
            $locked->save();

            $order = $locked->order;
            $payment = $order->latestPayment;

            if ($newStatus === OrderReturn::STATUS_APPROVED && $locked->resolution_type === 'refund' && $payment && $payment->isPaid()) {
                $paymentService->updateRefund($payment, 'refund_pending', $refundAmount, "Return {$locked->return_number} approved");
            }

            if ($newStatus === OrderReturn::STATUS_REFUNDED && $payment && in_array($payment->status, ['paid', 'refund_pending'], true)) {
                $paymentService->updateRefund($payment, 'refunded', $refundAmount, $validated['admin_notes'] ?? "Return {$locked->return_number} refunded");
            }

            if ($request->boolean('restock_items') && in_array($newStatus, [OrderReturn::STATUS_ITEMS_RECEIVED, OrderReturn::STATUS_REFUNDED], true)) {
                foreach ($order->items as $item) {
                    $product = Product::where('id', $item->product_id)->lockForUpdate()->first();
                    if ($product) {
                        $prev = (int) $product->quantity;
                        $product->quantity = $prev + $item->quantity;
                        $product->save();

                        StockMovement::create([
                            'product_id' => $product->id,
                            'quantity' => $item->quantity,
                            'type' => 'in',
                            'reference_type' => 'order_return',
                            'reference_id' => $locked->id,
                            'notes' => "Restocked from return {$locked->return_number} (Order #{$order->id})",
                            'previous_quantity' => $prev,
                            'new_quantity' => $product->quantity,
                            'performed_by' => Auth::id(),
                        ]);
                    }

                    if ($item->variant_id) {
                        $variant = ProductVariant::where('id', $item->variant_id)->lockForUpdate()->first();
                        if ($variant) {
                            $variant->stock_quantity = (int) $variant->stock_quantity + $item->quantity;
                            $variant->save();
                        }
                    }
                }
            }

            $order->statusHistories()->create([
                'old_status' => $order->order_status,
                'new_status' => $order->order_status,
                'notes' => "Return {$locked->return_number} updated to " . (OrderReturn::STATUSES[$newStatus] ?? $newStatus),
                'changed_by' => (string) Auth::id(),
                'changed_at' => now(),
            ]);
        });

        return back()->with('success', "Return {$orderReturn->return_number} updated.");
    }
}
