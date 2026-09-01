@extends('layouts.app')

@section('title', 'Order Placed - Taigon Investments')

@section('content')
<div class="order-success" style="max-width: 600px; margin: 2rem auto; text-align: center;">
    <div style="background: white; padding: 2rem; border-radius: 24px; box-shadow: var(--shadow-lg); border: 1px solid var(--border);">
        <div style="font-size: 4rem; color: var(--success); margin-bottom: 1rem;">
            <i class="fas fa-check-circle"></i>
        </div>
        <h1>Order Placed Successfully!</h1>
        <p>Thank you for your order. Your order has been received and is being processed.</p>
        <div style="background: var(--surface-muted); padding: 1rem; border-radius: 12px; margin: 1.5rem 0;">
            <p><strong>Order #{{ $order->id }}</strong></p>
            <p><strong>Tracking ID:</strong> {{ $order->tracking_id }}</p>
            <p><strong>Total:</strong> TShs {{ number_format($order->total_amount, 0) }}</p>
        </div>
        <a href="{{ route('customer.orders.index') }}" class="btn-primary">
            <i class="fas fa-list"></i> View My Orders
        </a>
        <a href="{{ route('home') }}" class="btn-secondary" style="margin-left: 0.5rem;">
            <i class="fas fa-home"></i> Continue Shopping
        </a>
    </div>
</div>
@endsection