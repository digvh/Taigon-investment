@extends('layouts.app')

@section('title', 'My Orders - Taigon Investments')

@section('content')
<style>
    /* --- Pure CSS Styles for Orders Index --- */
    .orders-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 40px 20px;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
    }

    .orders-header {
        font-size: 26px;
        font-weight: 700;
        margin-bottom: 30px;
        display: flex;
        align-items: center;
        gap: 12px;
        color: #1e293b;
    }

    .orders-header i {
        color: #2563eb;
    }

    .order-card {
        background: #ffffff;
        border-radius: 16px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        border: 1px solid #e2e8f0;
        overflow: hidden;
    }

    .order-table-wrapper {
        overflow-x: auto; /* Horizontal scroll on mobile */
    }

    .order-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
        text-align: left;
    }

    .order-table thead {
        background-color: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
    }

    .order-table th {
        padding: 16px 24px;
        color: #64748b;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 12px;
        letter-spacing: 0.5px;
    }

    .order-table td {
        padding: 16px 24px;
        border-bottom: 1px solid #f1f5f9;
        color: #334155;
    }

    .order-table tbody tr:last-child td {
        border-bottom: none;
    }

    .order-table tbody tr:hover {
        background-color: #f8fafc;
    }

    /* Status Badges */
    .status-badge {
        display: inline-block;
        padding: 4px 14px;
        border-radius: 50px;
        font-size: 12px;
        font-weight: 600;
    }
    .status-pending { background-color: #fef3c7; color: #92400e; }
    .status-processing { background-color: #dbeafe; color: #1e40af; }
    .status-shipped { background-color: #e0e7ff; color: #3730a3; }
    .status-delivered { background-color: #d1fae5; color: #065f46; }
    .status-completed { background-color: #a7f3d0; color: #064e3b; }
    .status-cancelled { background-color: #fee2e2; color: #991b1b; }

    .view-link {
        color: #2563eb;
        font-weight: 500;
        text-decoration: none;
        transition: color 0.2s;
    }
    .view-link:hover {
        color: #1d4ed8;
        text-decoration: underline;
    }

    .pagination-wrapper {
        padding: 16px 24px;
        border-top: 1px solid #e2e8f0;
        background-color: #f8fafc;
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 60px 20px;
    }
    .empty-state i {
        font-size: 64px;
        color: #94a3b8;
        margin-bottom: 16px;
    }
    .empty-state h3 {
        font-size: 20px;
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 8px;
    }
    .empty-state p {
        color: #64748b;
        margin-bottom: 24px;
    }
    .btn-shop {
        display: inline-block;
        background: #2563eb;
        color: #fff;
        padding: 12px 28px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        transition: background 0.2s;
    }
    .btn-shop:hover {
        background: #1d4ed8;
    }

    @media (max-width: 768px) {
        .orders-header { font-size: 20px; }
        .order-table th, .order-table td { padding: 12px 16px; font-size: 13px; }
    }
</style>

<div class="orders-container">
    <h1 class="orders-header">
        <i class="fas fa-box"></i> My Orders
    </h1>

    @if($orders->isEmpty())
        <div class="order-card empty-state">
            <i class="fas fa-shopping-bag"></i>
            <h3>No orders yet</h3>
            <p>Start shopping to see your orders here!</p>
            <a href="{{ route('products.index') }}" class="btn-shop">
                <i class="fas fa-store"></i> Browse Products
            </a>
        </div>
    @else
        <div class="order-card">
            <div class="order-table-wrapper">
                <table class="order-table">
                    <thead>
                        <tr>
                            <th>Order #</th>
                            <th>Date</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th style="text-align:right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                        <tr>
                            <td><strong>{{ $order->tracking_id }}</strong></td>
                            <td>{{ $order->created_at->format('M d, Y') }}</td>
                            <td><strong>TShs {{ number_format($order->total_amount, 0) }}</strong></td>
                            <td>
                                <span class="status-badge status-{{ strtolower($order->order_status) }}">
                                    {{ $order->order_status }}
                                </span>
                            </td>
                            <td style="text-align:right;">
                                <a href="{{ route('customer.orders.show', $order->id) }}" class="view-link">
                                    View Details <i class="fas fa-chevron-right" style="font-size:10px;"></i>
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="pagination-wrapper">
                {{ $orders->links() }}
            </div>
        </div>
    @endif
</div>
@endsection
