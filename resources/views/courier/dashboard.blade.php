@extends('layouts.app')

@section('title', 'Courier Dashboard - Taigon Investments')

@section('content')
<div class="courier-dashboard">
    <div class="dashboard-header tg-reveal">
        <h1><i class="fas fa-truck"></i> Courier Portal</h1>
        <p>Welcome back, {{ Auth::user()->full_name ?: Auth::user()->username }} &bull; Manage assigned and available deliveries</p>
    </div>

    <div class="stats-grid">
        <div class="stat-card tg-reveal" style="--tg-stagger: 0;">
            <div class="stat-header">
                <span>Assigned to Me</span>
                <i class="fas fa-clipboard-list"></i>
            </div>
            <div class="stat-value" data-countup="{{ $assignedCount ?? 0 }}">{{ $assignedCount ?? 0 }}</div>
        </div>
        <div class="stat-card tg-reveal" style="--tg-stagger: 1;">
            <div class="stat-header">
                <span>In Transit</span>
                <i class="fas fa-shipping-fast"></i>
            </div>
            <div class="stat-value" data-countup="{{ $inTransitCount ?? 0 }}">{{ $inTransitCount ?? 0 }}</div>
        </div>
        <div class="stat-card tg-reveal" style="--tg-stagger: 2;">
            <div class="stat-header">
                <span>Delivered / Completed</span>
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="stat-value" data-countup="{{ $deliveredCount ?? 0 }}">{{ $deliveredCount ?? 0 }}</div>
        </div>
        <div class="stat-card tg-reveal" style="--tg-stagger: 3;">
            <div class="stat-header">
                <span>Unassigned Ready</span>
                <i class="fas fa-box-open"></i>
            </div>
            <div class="stat-value" data-countup="{{ $availableCount ?? 0 }}">{{ $availableCount ?? 0 }}</div>
        </div>
    </div>

    <div class="card tg-reveal">
        <div class="card-header">
            <span><i class="fas fa-route"></i> Active &amp; Available Deliveries</span>
            <a href="{{ route('courier.orders') }}" class="btn-secondary" style="padding: 0.4rem 0.9rem; font-size: 0.8rem;">
                Refresh List
            </a>
        </div>
        <div class="card-body" style="overflow-x: auto;">
            @if(isset($orders) && $orders->count() > 0)
                <table class="table">
                    <thead>
                        <tr>
                            <th>Tracking ID</th>
                            <th>Customer &amp; Destination</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Update Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                            <tr>
                                <td>
                                    <strong>{{ $order->tracking_id }}</strong>
                                    <div style="font-size: 0.78rem; color: var(--text-light);">#{{ $order->id }}</div>
                                </td>
                                <td>
                                    <div>{{ $order->first_name }} {{ $order->last_name }}</div>
                                    <div style="font-size: 0.82rem; color: var(--text-light);">
                                        {{ $order->phone }} &bull; {{ $order->city }}, {{ $order->state }}
                                    </div>
                                    @if($order->address)
                                        <div style="font-size: 0.78rem; color: var(--text-light);">{{ $order->address }}</div>
                                    @endif
                                    @if($order->deliveryZone)
                                        <div style="font-size: 0.75rem; color: #6ee7b7; margin-top: 0.2rem;">
                                            <i class="fas fa-map-pin"></i> {{ $order->deliveryZone->name }}
                                            @if($order->estimated_delivery_date)
                                                &bull; ETA: {{ $order->estimated_delivery_date->format('M d') }}
                                            @endif
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    TShs {{ number_format($order->total_amount, 0) }}
                                    <div style="font-size:0.74rem; color:var(--text-light);">{{ ucwords(str_replace('_', ' ', $order->payment_method ?? 'cod')) }} ({{ $order->payment_status ?? 'pending' }})</div>
                                </td>
                                <td>
                                    <span class="badge-inline">{{ $order->order_status }}</span>
                                    @if(!$order->courier_id)
                                        <div style="font-size: 0.72rem; color: var(--warning); margin-top: 0.25rem;">Unassigned</div>
                                    @endif
                                    @if($order->recipient_name || $order->proof_of_delivery_photo)
                                        <div style="font-size:0.74rem; color:#6ee7b7; margin-top:0.25rem;">POD Recorded</div>
                                    @endif
                                </td>
                                <td>
                                    @php
                                        $nextStatuses = [];
                                        if (in_array($order->order_status, ['Pending', 'Processing'])) {
                                            $nextStatuses[] = 'Shipped';
                                        }
                                        if ($order->order_status === 'Shipped') {
                                            $nextStatuses[] = 'Delivered';
                                        }
                                        if ($order->order_status === 'Delivered') {
                                            $nextStatuses[] = 'Completed';
                                        }
                                    @endphp

                                    @if(count($nextStatuses) > 0)
                                        <form action="{{ route('courier.orders.update-status', $order) }}" method="POST" enctype="multipart/form-data" style="display:grid; gap:0.4rem; min-width:220px;">
                                            @csrf
                                            @method('PUT')
                                            <div style="display:flex; gap:0.45rem; align-items:center;">
                                                <select name="status" style="width:auto; padding:0.4rem 0.6rem; font-size:0.82rem;">
                                                    @foreach($nextStatuses as $statusOption)
                                                        <option value="{{ $statusOption }}">{{ $statusOption }}</option>
                                                    @endforeach
                                                </select>
                                                <button type="submit" class="btn-primary" style="padding:0.45rem 0.9rem; font-size:0.8rem;">
                                                    Update
                                                </button>
                                            </div>
                                            @if(in_array($order->order_status, ['Shipped', 'Delivered'], true))
                                                <input type="text" name="recipient_name" placeholder="Recipient Name (POD)" class="form-control" style="padding:0.35rem 0.55rem; font-size:0.78rem;">
                                                <input type="text" name="proof_of_delivery_note" placeholder="Handover note / ID" class="form-control" style="padding:0.35rem 0.55rem; font-size:0.78rem;">
                                                <input type="file" name="proof_of_delivery_photo" accept="image/*" style="font-size:0.74rem; color:var(--text-light);">
                                            @endif
                                        </form>
                                    @else
                                        <span style="color: var(--text-light); font-size: 0.82rem;">No action needed</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                @if(method_exists($orders, 'links'))
                    <div style="margin-top: 1.25rem;">
                        {{ $orders->links() }}
                    </div>
                @endif
            @else
                <p style="text-align:center; color: var(--text-light); padding: 2rem 0;">
                    No deliveries assigned or available at the moment.
                </p>
            @endif
        </div>
    </div>
</div>

<style>
    .courier-dashboard { padding: 1rem 0; }
    .dashboard-header { margin-bottom: 1.75rem; }
    .dashboard-header h1 {
        font-size: 1.85rem;
        font-weight: 800;
        background: linear-gradient(135deg, #ffffff 0%, #34d399 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    .dashboard-header p { color: var(--text-light); font-size: 0.95rem; margin-top: 0.25rem; }
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1.25rem;
        margin-bottom: 2rem;
    }
    .stat-card {
        background: var(--glass-bg);
        backdrop-filter: blur(16px);
        border: 1px solid var(--glass-border);
        border-radius: var(--radius-lg);
        padding: 1.35rem;
        box-shadow: var(--shadow-glass);
    }
    .stat-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 0.8rem;
        color: var(--text-light);
        text-transform: uppercase;
        letter-spacing: 0.04em;
        margin-bottom: 0.55rem;
    }
    .stat-header i { color: var(--emerald-bright); font-size: 1.25rem; }
    .stat-value { font-size: 1.9rem; font-weight: 800; color: var(--text-dark); }
    .card-header {
        padding: 1.1rem 1.35rem;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-weight: 700;
    }
    .badge-inline {
        display: inline-block;
        padding: 0.25rem 0.7rem;
        border-radius: 999px;
        font-size: 0.76rem;
        font-weight: 700;
        background: rgba(16, 185, 129, 0.18);
        border: 1px solid rgba(52, 211, 153, 0.4);
        color: var(--emerald-bright);
    }
</style>
@endsection
