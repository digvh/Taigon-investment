@extends('layouts.app')

@section('title', 'Order Details - Taigon Investments')

@section('content')
<style>
    /* --- Pure CSS Styles for Order Show --- */
    .order-show-container {
        max-width: 1000px;
        margin: 0 auto;
        padding: 40px 20px;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
    }

    .back-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #2563eb;
        text-decoration: none;
        margin-bottom: 24px;
        font-weight: 500;
        transition: color 0.2s;
    }
    .back-link:hover {
        color: #1d4ed8;
        text-decoration: underline;
    }

    .order-detail-card {
        background: #ffffff;
        border-radius: 16px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        border: 1px solid #e2e8f0;
        overflow: hidden;
    }

    .order-header {
        padding: 24px 32px;
        background-color: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
    }

    .order-header h1 {
        font-size: 20px;
        font-weight: 700;
        color: #1e293b;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .order-header h1 i {
        color: #2563eb;
    }

    .order-header .order-date {
        color: #64748b;
        font-size: 14px;
        margin-top: 4px;
        display: block;
    }

    .status-badge-large {
        display: inline-block;
        padding: 6px 20px;
        border-radius: 50px;
        font-size: 14px;
        font-weight: 600;
    }
    .status-pending { background-color: #fef3c7; color: #92400e; }
    .status-processing { background-color: #dbeafe; color: #1e40af; }
    .status-shipped { background-color: #e0e7ff; color: #3730a3; }
    .status-delivered { background-color: #d1fae5; color: #065f46; }
    .status-completed { background-color: #a7f3d0; color: #064e3b; }
    .status-cancelled { background-color: #fee2e2; color: #991b1b; }

    .order-body {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 32px;
        padding: 32px;
    }

    .section-title {
        font-size: 16px;
        font-weight: 700;
        color: #1e293b;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 16px;
    }

    /* Items Section */
    .item-row {
        display: flex;
        justify-content: space-between;
        padding: 12px 0;
        border-bottom: 1px solid #f1f5f9;
        align-items: flex-start;
    }
    .item-row:last-child {
        border-bottom: none;
    }
    .item-name {
        font-weight: 500;
        color: #334155;
    }
    .item-qty {
        font-size: 13px;
        color: #64748b;
    }
    .item-price {
        font-weight: 600;
        color: #1e293b;
    }

    .total-row {
        display: flex;
        justify-content: space-between;
        padding-top: 16px;
        margin-top: 16px;
        border-top: 2px solid #1e293b;
        font-size: 18px;
        font-weight: 700;
        color: #1e293b;
    }

    /* Delivery Details Section */
    .delivery-section {
        background-color: #f8fafc;
        padding: 20px;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
    }
    .delivery-row {
        margin-bottom: 12px;
        font-size: 14px;
    }
    .delivery-row strong {
        display: block;
        color: #64748b;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 2px;
    }
    .delivery-row p {
        margin: 0;
        color: #334155;
    }

    /* Status History Section */
    .status-history-section {
        padding: 0 32px 32px 32px;
        border-top: 1px solid #e2e8f0;
    }
    .history-timeline {
        position: relative;
        padding-left: 20px;
        border-left: 2px solid #cbd5e1;
        margin-left: 10px;
        padding-top: 8px;
    }
    .history-item {
        position: relative;
        margin-bottom: 20px;
        padding-left: 16px;
    }
    .history-item::before {
        content: '';
        position: absolute;
        left: -26px;
        top: 6px;
        width: 12px;
        height: 12px;
        background: #2563eb;
        border-radius: 50%;
        border: 2px solid #fff;
        box-shadow: 0 0 0 2px #2563eb;
    }
    .history-item h4 {
        font-size: 14px;
        font-weight: 600;
        color: #1e293b;
        margin: 0 0 2px 0;
    }
    .history-item .h-time {
        font-size: 12px;
        color: #94a3b8;
    }
    .history-item .h-notes {
        font-size: 13px;
        color: #64748b;
        margin-top: 4px;
        font-style: italic;
    }

    @media (max-width: 768px) {
        .order-header { flex-direction: column; align-items: flex-start; }
        .order-body { grid-template-columns: 1fr; padding: 16px; gap: 24px; }
        .total-row { font-size: 16px; }
        .status-history-section { padding: 0 16px 24px 16px; }
    }
</style>

<div class="order-show-container">
    <a href="{{ route('customer.orders.index') }}" class="back-link">
        <i class="fas fa-arrow-left"></i> Back to Orders
    </a>

    <div class="order-detail-card">
        <!-- Header -->
        <div class="order-header">
            <div>
                <h1><i class="fas fa-receipt"></i> Order #{{ $order->tracking_id }}</h1>
                <span class="order-date">Placed on {{ $order->created_at->format('F j, Y \a\t g:i A') }}</span>
            </div>
            <div>
                <span class="status-badge-large status-{{ strtolower($order->order_status) }}">
                    {{ $order->order_status }}
                </span>
            </div>
        </div>

        <!-- Body -->
        <div class="order-body">
            <!-- Items -->
            <div class="items-section">
                <h3 class="section-title"><i class="fas fa-shopping-bag" style="color:#2563eb; margin-right:8px;"></i>Items</h3>
                @foreach($order->items as $item)
                <div class="item-row">
                    <div>
                        <div class="item-name">
                            {{ $item->product->name ?? ('Product #' . $item->product_id) }}
                            @if($item->variant_name)
                                <small style="display:block; color:#059669;">{{ $item->variant_name }}</small>
                            @endif
                        </div>
                        <div class="item-qty">Qty: {{ $item->quantity }}</div>
                    </div>
                    <div class="item-price">TShs {{ number_format($item->price, 0) }}</div>
                </div>
                @endforeach
                @if(($order->delivery_fee ?? 0) > 0)
                <div class="item-row">
                    <div>
                        <div class="item-name">Delivery Fee {{ $order->deliveryZone ? "({$order->deliveryZone->name})" : '' }}</div>
                    </div>
                    <div class="item-price">TShs {{ number_format($order->delivery_fee, 0) }}</div>
                </div>
                @endif
                <div class="total-row">
                    <span>Total</span>
                    <span>TShs {{ number_format($order->total_amount, 0) }}</span>
                </div>
                <div style="display:flex; gap:0.75rem; flex-wrap:wrap; margin-top:1.25rem;">
                    <form action="{{ route('customer.orders.reorder', $order->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn-primary" style="padding:0.6rem 1.15rem; font-size:0.85rem;">
                            <i class="fas fa-redo"></i> Reorder Items
                        </button>
                    </form>
                    <a href="{{ route('customer.orders.invoice', $order->id) }}" class="btn-secondary" style="padding:0.6rem 1.15rem; font-size:0.85rem; color:#0f172a; border-color:#cbd5e1;">
                        <i class="fas fa-file-invoice"></i> View / Print Invoice
                    </a>
                    <a href="{{ route('customer.orders.invoice', ['order' => $order->id, 'download' => 1]) }}" class="btn-secondary" style="padding:0.6rem 1.15rem; font-size:0.85rem; color:#0f172a; border-color:#cbd5e1;">
                        <i class="fas fa-download"></i> Download Receipt
                    </a>
                    @if($order->latestPayment)
                        <a href="{{ route('customer.payments.show', $order->latestPayment) }}" class="btn-secondary" style="padding:0.6rem 1.15rem; font-size:0.85rem; color:#059669; border-color:#10b981;">
                            <i class="fas fa-wallet"></i> Payment ({{ ucwords(str_replace('_', ' ', $order->latestPayment->status)) }})
                        </a>
                    @elseif($order->payment_status !== 'paid' && !$order->isCancelled())
                        <form action="{{ route('customer.payments.initiate', $order->id) }}" method="POST" style="display:inline;">
                            @csrf
                            <input type="hidden" name="payment_method" value="{{ $order->payment_method ?: \App\Models\Payment::METHOD_MOBILE_MONEY }}">
                            <button type="submit" class="btn-primary" style="padding:0.6rem 1.15rem; font-size:0.85rem;">
                                <i class="fas fa-credit-card"></i> Pay Now
                            </button>
                        </form>
                    @endif
                    @if(in_array($order->order_status, [\App\Models\Order::STATUS_SHIPPED, \App\Models\Order::STATUS_DELIVERED], true))
                        <form action="{{ route('customer.orders.confirm-delivery', $order->id) }}" method="POST" style="display:inline;">
                            @csrf
                            <button type="submit" class="btn-primary" style="padding:0.6rem 1.15rem; font-size:0.85rem; background:#059669;">
                                <i class="fas fa-check-double"></i> Confirm Delivery Received
                            </button>
                        </form>
                    @endif
                </div>

                @if($order->canBeCancelledByCustomer())
                    <form action="{{ route('customer.orders.cancel', $order->id) }}" method="POST" style="margin-top:1.25rem; padding:1rem; background:#fef2f2; border:1px solid #fecaca; border-radius:10px;" onsubmit="return confirm('Cancel this pending order and restore inventory?')">
                        @csrf
                        <strong style="display:block; color:#991b1b; font-size:0.88rem; margin-bottom:0.5rem;">Need to cancel this pending order?</strong>
                        <div style="display:flex; gap:0.5rem; flex-wrap:wrap;">
                            <input type="text" name="cancellation_reason" placeholder="Reason for cancelling (optional)" style="flex:1; min-width:180px; padding:0.45rem 0.75rem; border:1px solid #fca5a5; border-radius:8px; font-size:0.85rem;">
                            <button type="submit" style="padding:0.45rem 1rem; border:none; border-radius:8px; background:#dc2626; color:#fff; font-weight:600; cursor:pointer; font-size:0.85rem;">Cancel Order</button>
                        </div>
                    </form>
                @endif

                @if($order->canRequestReturn())
                    @php
                        $openReturn = $order->returns->first(fn ($r) => $r->isOpen());
                    @endphp
                    @if(!$openReturn)
                        <form action="{{ route('customer.orders.returns.store', $order->id) }}" method="POST" style="margin-top:1.25rem; padding:1rem; background:#f8fafc; border:1px solid #e2e8f0; border-radius:10px; display:grid; gap:0.6rem;">
                            @csrf
                            <strong style="color:#0f172a; font-size:0.9rem;"><i class="fas fa-undo-alt"></i> Request Return or Refund</strong>
                            <div style="display:grid; grid-template-columns: 1fr 1fr; gap:0.5rem;">
                                <select name="resolution_type" required style="padding:0.45rem; border:1px solid #cbd5e1; border-radius:8px;">
                                    <option value="refund">Refund to Customer</option>
                                    <option value="replacement">Product Replacement</option>
                                </select>
                                <input type="number" step="0.01" min="0" max="{{ $order->total_amount }}" name="requested_amount" value="{{ $order->total_amount }}" placeholder="Requested Amount" style="padding:0.45rem; border:1px solid #cbd5e1; border-radius:8px;">
                            </div>
                            <input type="text" name="reason" required placeholder="Reason (e.g. Damaged on arrival, Wrong specification)" style="padding:0.45rem 0.75rem; border:1px solid #cbd5e1; border-radius:8px;">
                            <textarea name="customer_notes" rows="2" placeholder="Additional details for our team..." style="padding:0.45rem 0.75rem; border:1px solid #cbd5e1; border-radius:8px;"></textarea>
                            <button type="submit" class="btn-secondary" style="justify-content:center; color:#0f172a; border-color:#94a3b8;">Submit Return Request</button>
                        </form>
                    @else
                        <div style="margin-top:1rem; padding:0.85rem 1rem; background:#eff6ff; border:1px solid #bfdbfe; border-radius:10px; font-size:0.86rem; color:#1e40af;">
                            Active Return Request: <strong>{{ $openReturn->return_number }}</strong> ({{ \App\Models\OrderReturn::STATUSES[$openReturn->status] ?? $openReturn->status }})
                        </div>
                    @endif
                @endif
            </div>

            <!-- Details -->
            <div class="delivery-section">
                <h3 class="section-title" style="border-bottom-color:#cbd5e1;"><i class="fas fa-truck" style="color:#2563eb; margin-right:8px;"></i>Delivery Details</h3>
                <div class="delivery-row">
                    <strong>Name</strong>
                    <p>{{ $order->first_name }} {{ $order->last_name }}</p>
                </div>
                <div class="delivery-row">
                    <strong>Email</strong>
                    <p>{{ $order->email }}</p>
                </div>
                <div class="delivery-row">
                    <strong>Phone</strong>
                    <p>{{ $order->phone }}</p>
                </div>
                <div class="delivery-row">
                    <strong>Address</strong>
                    <p>{{ $order->address }}, {{ $order->city }}, {{ $order->state }}</p>
                </div>
                @if($order->deliveryZone)
                <div class="delivery-row">
                    <strong>Delivery Zone &amp; Fee</strong>
                    <p>{{ $order->deliveryZone->name }} ({{ ($order->delivery_fee ?? 0) > 0 ? 'TShs ' . number_format($order->delivery_fee, 0) : 'Free' }})</p>
                </div>
                @endif
                @if($order->estimated_delivery_date)
                <div class="delivery-row">
                    <strong>Estimated Delivery</strong>
                    <p>{{ $order->estimated_delivery_date->format('D, M j, Y') }}</p>
                </div>
                @endif
                @if($order->hasProofOfDelivery() || $order->isDeliveryConfirmed())
                <div class="delivery-row" style="padding-top:12px; border-top:1px solid #e2e8f0;">
                    <strong>Proof of Delivery</strong>
                    @if($order->recipient_name)<p>Received by: {{ $order->recipient_name }}</p>@endif
                    @if($order->delivery_confirmed_at)<p style="color:#059669;">Confirmed on {{ $order->delivery_confirmed_at->format('M j, Y H:i') }}</p>@endif
                    @if($order->proof_of_delivery_note)<p style="font-size:13px; color:#475569;">{{ $order->proof_of_delivery_note }}</p>@endif
                    @if($order->proof_of_delivery_photo)
                        <a href="{{ asset($order->proof_of_delivery_photo) }}" target="_blank" style="color:#2563eb; font-size:13px;">View Proof Photo</a>
                    @endif
                </div>
                @endif
                @if($order->isCancelled() && $order->cancellation_reason)
                <div class="delivery-row" style="padding-top:12px; border-top:1px solid #fecaca;">
                    <strong style="color:#b91c1c;">Cancellation Reason</strong>
                    <p style="color:#991b1b;">{{ $order->cancellation_reason }}</p>
                </div>
                @endif
                <div class="delivery-row" style="margin-bottom:12px; padding-top:12px; border-top:1px solid #e2e8f0;">
                    <strong>Payment Status</strong>
                    <p>
                        <span style="background:#ecfdf5; color:#065f46; padding:2px 10px; border-radius:20px; font-size:12px; font-weight:600;">
                            {{ ucwords(str_replace('_', ' ', $order->payment_status ?? 'pending')) }}
                        </span>
                        &bull; {{ \App\Models\Payment::METHODS[$order->payment_method] ?? ucwords(str_replace('_', ' ', $order->payment_method ?? 'cash_on_delivery')) }}
                    </p>
                </div>
                <div class="delivery-row" style="margin-bottom:0; padding-top:12px; border-top:1px solid #e2e8f0;">
                    <strong>Notification Method</strong>
                    <p><span style="background:#e0e7ff; padding:2px 10px; border-radius:20px; font-size:12px;">{{ ucfirst($order->notification_method) }}</span></p>
                </div>
            </div>
        </div>

        <!-- Status History -->
        @if($order->statusHistories && $order->statusHistories->count())
        <div class="status-history-section">
            <h3 class="section-title" style="border-bottom:none; padding-bottom:0;"><i class="fas fa-history" style="color:#2563eb; margin-right:8px;"></i>Status History</h3>
            <div class="history-timeline">
                @foreach($order->statusHistories as $history)
                <div class="history-item">
                    <h4>{{ $history->new_status }}</h4>
                    <div class="h-time">{{ $history->formatted_date }}</div>
                    @if($history->notes)
                    <div class="h-notes">"{{ $history->notes }}"</div>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
