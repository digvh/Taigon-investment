<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Quotation;
use App\Models\QuotationItem;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class QuotationController extends Controller
{
    public function index(Request $request)
    {
        $query = Quotation::withCount('items');

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }
        if ($request->boolean('bulk')) {
            $query->where('is_bulk_order', true);
        }

        $quotations = $query->latest()->paginate(20);

        $counts = [
            'all' => Quotation::count(),
            'pending' => Quotation::where('status', Quotation::STATUS_PENDING)->count(),
            'quoted' => Quotation::where('status', Quotation::STATUS_QUOTED)->count(),
            'accepted' => Quotation::where('status', Quotation::STATUS_ACCEPTED)->count(),
            'bulk' => Quotation::where('is_bulk_order', true)->count(),
        ];

        return view('admin.quotations.index', compact('quotations', 'counts'));
    }

    public function show(Quotation $quotation)
    {
        $quotation->load(['items.product', 'user', 'convertedOrder']);
        return view('admin.quotations.show', compact('quotation'));
    }

    public function update(Request $request, Quotation $quotation)
    {
        $validated = $request->validate([
            'items' => 'required|array',
            'items.*.quoted_unit_price' => 'required|numeric|min:0',
            'items.*.quantity' => 'required|integer|min:1',
            'discount_amount' => 'nullable|numeric|min:0',
            'valid_until' => 'nullable|date',
            'terms_conditions' => 'nullable|string|max:3000',
            'admin_notes' => 'nullable|string|max:2000',
            'send_to_customer' => 'nullable|boolean',
        ]);

        DB::transaction(function () use ($quotation, $validated, $request) {
            foreach ($validated['items'] as $itemId => $row) {
                $item = QuotationItem::where('quotation_id', $quotation->id)
                    ->where('id', (int) $itemId)
                    ->first();
                if (!$item) {
                    continue;
                }
                $qty = (int) $row['quantity'];
                $unitPrice = (float) $row['quoted_unit_price'];
                $item->update([
                    'quantity' => $qty,
                    'quoted_unit_price' => $unitPrice,
                    'line_total' => round($qty * $unitPrice, 2),
                ]);
            }

            $updates = [
                'discount_amount' => (float) ($validated['discount_amount'] ?? 0),
                'valid_until' => $validated['valid_until'] ?? null,
                'terms_conditions' => $validated['terms_conditions'] ?? null,
                'admin_notes' => $validated['admin_notes'] ?? null,
            ];

            if ($request->boolean('send_to_customer')) {
                $updates['status'] = Quotation::STATUS_QUOTED;
                $updates['sent_at'] = now();
            }

            $quotation->update($updates);
            $quotation->recalculateTotals();
        });

        if ($request->boolean('send_to_customer')) {
            app(\App\Services\NotificationService::class)->sendQuotationSent($quotation->fresh('user'));
        }

        $msg = $request->boolean('send_to_customer')
            ? "Quotation {$quotation->reference_number} updated and sent to customer!"
            : "Quotation {$quotation->reference_number} pricing saved.";

        return back()->with('success', $msg);
    }

    public function convertToOrder(Quotation $quotation)
    {
        if (!$quotation->canConvert()) {
            return back()->with('error', 'Only accepted, unconverted quotations can be converted into orders.');
        }

        try {
            $order = DB::transaction(function () use ($quotation) {
                $quotation->load('items');
                $parts = preg_split('/\s+/', trim($quotation->contact_name), 2);
                $firstName = $parts[0] ?: $quotation->organization_name;
                $lastName = $parts[1] ?? 'Procurement';

                foreach ($quotation->items as $qItem) {
                    if ($qItem->product_id) {
                        $product = Product::where('id', $qItem->product_id)->lockForUpdate()->first();
                        if ($product && $product->quantity < $qItem->quantity) {
                            throw new \RuntimeException(
                                "Insufficient stock for {$product->name}. Requested: {$qItem->quantity}, Available: {$product->quantity}"
                            );
                        }
                    }
                }

                $order = Order::create([
                    'user_id' => $quotation->user_id,
                    'payment_method' => \App\Models\Payment::METHOD_BANK_TRANSFER,
                    'payment_status' => 'pending',
                    'first_name' => mb_substr($firstName, 0, 50),
                    'last_name' => mb_substr($lastName, 0, 50),
                    'email' => $quotation->email,
                    'phone' => mb_substr($quotation->phone, 0, 20),
                    'city' => mb_substr($quotation->city ?: 'Arusha', 0, 50),
                    'state' => mb_substr($quotation->region ?: 'Arusha', 0, 50),
                    'address' => $quotation->delivery_address ?: $quotation->organization_name,
                    'order_status' => Order::STATUS_PROCESSING,
                    'order_date' => now(),
                    'subtotal_amount' => $quotation->subtotal_amount,
                    'discount_amount' => $quotation->discount_amount,
                    'total_amount' => $quotation->total_amount,
                    'notification_method' => 'email',
                    'notes' => "Converted from Quotation {$quotation->reference_number} ({$quotation->organization_name})",
                ]);

                foreach ($quotation->items as $qItem) {
                    if ($qItem->product_id) {
                        $product = Product::where('id', $qItem->product_id)->lockForUpdate()->first();
                        OrderItem::create([
                            'order_id' => $order->id,
                            'product_id' => $qItem->product_id,
                            'quantity' => $qItem->quantity,
                            'price' => $qItem->quoted_unit_price,
                        ]);
                        if ($product) {
                            $oldQty = $product->quantity;
                            $product->quantity = max(0, $product->quantity - $qItem->quantity);
                            $product->sales_count = (int) $product->sales_count + $qItem->quantity;
                            $product->save();

                            StockMovement::create([
                                'product_id' => $product->id,
                                'quantity' => $qItem->quantity,
                                'type' => 'out',
                                'reference_type' => 'quotation_order',
                                'reference_id' => $order->id,
                                'notes' => "Quotation {$quotation->reference_number} -> Order #{$order->id}",
                                'previous_quantity' => $oldQty,
                                'new_quantity' => $product->quantity,
                                'performed_by' => Auth::id(),
                            ]);
                        }
                    }
                }

                $quotation->update([
                    'status' => Quotation::STATUS_CONVERTED,
                    'converted_order_id' => $order->id,
                ]);

                return $order;
            });

            Cache::forget('admin_dashboard_stats');

            return redirect()->route('admin.orders.show', $order)
                ->with('success', "Quotation {$quotation->reference_number} converted into Order #{$order->id}!");
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
