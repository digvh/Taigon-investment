@extends('layouts.app')

@section('title', 'Sales Report - Admin')

@section('content')
<div class="admin-page">
    <div class="page-header">
        <div>
            <h1><i class="fas fa-chart-line"></i> Sales Report</h1>
            <p>View sales data and revenue statistics</p>
        </div>
        <a href="{{ route('admin.reports.index') }}" class="btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Reports
        </a>
    </div>

    <!-- Period & Date Filter -->
    <div class="filter-bar">
        <form method="GET" action="{{ route('admin.reports.sales') }}" class="filter-form" style="display:flex; gap:0.65rem; flex-wrap:wrap; align-items:center;">
            <div class="filter-group">
                <select name="period" onchange="this.form.submit()">
                    <option value="daily" {{ request('period') == 'daily' ? 'selected' : '' }}>Daily</option>
                    <option value="monthly" {{ request('period') == 'monthly' ? 'selected' : '' }}>Monthly</option>
                    <option value="yearly" {{ request('period') == 'yearly' ? 'selected' : '' }}>Yearly</option>
                </select>
            </div>
            <input type="date" name="start_date" value="{{ $startDate ?? '' }}" style="padding:0.45rem 0.65rem; border:1px solid #cbd5e1; border-radius:8px;">
            <input type="date" name="end_date" value="{{ $endDate ?? '' }}" style="padding:0.45rem 0.65rem; border:1px solid #cbd5e1; border-radius:8px;">
            <button type="submit" class="btn-primary" style="padding:0.45rem 0.9rem;">Filter</button>
        </form>
    </div>

    <!-- Summary Cards -->
    <div class="summary-grid">
        <div class="summary-card">
            <span class="summary-label">Total Orders</span>
            <span class="summary-value">{{ $salesData->sum('total_orders') }}</span>
        </div>
        <div class="summary-card">
            <span class="summary-label">Total Revenue</span>
            <span class="summary-value">TShs {{ number_format($salesData->sum('total_revenue'), 0) }}</span>
        </div>
        <div class="summary-card">
            <span class="summary-label">Average Order Value</span>
            <span class="summary-value">TShs {{ number_format($salesData->avg('average_order_value') ?? 0, 0) }}</span>
        </div>
        <div class="summary-card">
            <span class="summary-label">Periods</span>
            <span class="summary-value">{{ $salesData->count() }}</span>
        </div>
    </div>

    <!-- Sales Table -->
    <div class="card">
        <div class="card-header">
            <span><i class="fas fa-table"></i> {{ ucfirst($period) }} Sales Data</span>
        </div>
        <div class="card-body table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>{{ $label }}</th>
                        <th>Total Orders</th>
                        <th>Total Revenue</th>
                        <th>Average Order Value</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($salesData as $data)
                        <tr>
                            <td><strong>{{ $data->period }}</strong></td>
                            <td>{{ $data->total_orders }}</td>
                            <td>TShs {{ number_format($data->total_revenue, 0) }}</td>
                            <td>TShs {{ number_format($data->average_order_value, 0) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">No sales data available</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    .admin-page { padding: 1rem 0; }
    .page-header {
        display: flex; justify-content: space-between; align-items: center;
        margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;
    }
    .page-header h1 {
        font-size: 1.8rem; font-weight: 700;
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    .page-header p { color: var(--text-mid); font-size: 0.95rem; }
    .filter-bar {
        background: var(--glass-bg);
        backdrop-filter: blur(16px);
        border-radius: var(--radius-lg);
        border: 1px solid var(--glass-border);
        padding: 1rem 1.25rem;
        margin-bottom: 1.5rem;
        display: flex; flex-wrap: wrap; gap: 1rem;
        align-items: center;
    }
    .filter-form .filter-group {
        display: flex; gap: 0.5rem; flex-wrap: wrap;
        align-items: center;
    }
    .filter-group select {
        padding: 0.5rem 1rem;
        border: 1.5px solid var(--border);
        border-radius: var(--radius-md);
        font-size: 0.85rem;
    }
    .filter-group select:focus {
        outline: none; border-color: var(--primary);
    }
    .summary-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1.5rem;
        margin-bottom: 1.5rem;
    }
    .summary-card {
        background: var(--glass-bg);
        backdrop-filter: blur(16px);
        border-radius: var(--radius-lg);
        padding: 1.25rem;
        border: 1px solid var(--glass-border);
        display: flex; flex-direction: column;
        gap: 0.25rem;
    }
    .summary-label {
        font-size: 0.8rem; color: var(--text-mid);
        text-transform: uppercase; font-weight: 500;
    }
    .summary-value {
        font-size: 1.5rem; font-weight: 700;
        color: var(--text-dark);
    }
    .card {
        background: var(--glass-bg);
        backdrop-filter: blur(16px);
        border-radius: var(--radius-lg);
        border: 1px solid var(--glass-border);
        overflow: hidden;
    }
    .card-header {
        padding: 1rem 1.5rem;
        background: var(--surface-muted);
        border-bottom: 1px solid var(--border);
        font-weight: 600;
    }
    .card-body { padding: 1.5rem; }
    .table-responsive { overflow-x: auto; }
    .data-table { width: 100%; border-collapse: collapse; }
    .data-table th, .data-table td {
        padding: 0.75rem 1rem;
        text-align: left;
        border-bottom: 1px solid var(--border);
    }
    .data-table th {
        background: var(--surface-muted);
        font-weight: 600; font-size: 0.8rem;
        color: var(--text-mid);
    }
    .data-table tr:hover { background: rgba(14,165,233,0.03); }
    .data-table .text-center { text-align: center; }

    @media (max-width: 768px) {
        .filter-bar { flex-direction: column; align-items: stretch; }
        .summary-grid { grid-template-columns: 1fr 1fr; }
        .page-header { flex-direction: column; align-items: stretch; text-align: center; }
        .page-header .btn-secondary { justify-content: center; }
    }
    @media (max-width: 480px) {
        .summary-grid { grid-template-columns: 1fr; }
    }
</style>
@endsection