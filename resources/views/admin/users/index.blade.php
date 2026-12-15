@extends('layouts.app')

@section('title', 'Users - Admin')

@section('content')
<div class="admin-page">
    <div class="page-header">
        <div>
            <h1><i class="fas fa-users"></i> Users</h1>
            <p>Manage all registered users</p>
        </div>
    </div>

    <!-- Filters -->
    <div class="filter-bar">
        <form method="GET" action="{{ route('admin.users.index') }}" class="filter-form">
            <div class="filter-group">
                <input type="text" name="search" placeholder="Search by username or phone..." value="{{ request('search') }}">
                <select name="role" onchange="this.form.submit()">
                    <option value="all">All Roles</option>
                    <option value="customer" {{ request('role') == 'customer' ? 'selected' : '' }}>Customer</option>
                    <option value="courier" {{ request('role') == 'courier' ? 'selected' : '' }}>Courier</option>
                    <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                </select>
                <button type="submit" class="btn-primary btn-sm">Filter</button>
                <a href="{{ route('admin.users.index') }}" class="btn-secondary btn-sm">Clear</a>
            </div>
        </form>
    </div>

    <!-- Users Table -->
    <div class="card">
        <div class="card-body table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Phone</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Joined</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td>{{ $user->id }}</td>
                            <td>
                                <strong>{{ $user->username }}</strong>
                                @if($user->google_id)
                                    <span class="badge" style="background: #db4437; color: white; font-size: 0.6rem; padding: 0.2rem 0.5rem; border-radius: 4px; margin-left: 0.4rem;">
                                        <i class="fab fa-google"></i> Google
                                    </span>
                                @endif
                            </td>
                            <td>{{ $user->phone ?? '—' }}</td>
                            <td>
                                <span class="status-badge role-{{ $user->role }}">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>
                            <td>
                                <span class="status-badge status-{{ $user->is_active ? 'active' : 'inactive' }}">
                                    {{ $user->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td>{{ $user->created_at->format('M j, Y') }}</td>
                            <td class="actions">
                                <a href="{{ route('admin.users.edit', $user) }}" class="btn-sm btn-warning">
                                    <i class="fas fa-edit"></i>
                                </a>
                                @if($user->id != auth()->id())
                                    <form action="{{ route('admin.users.destroy', $user) }}" method="POST" style="display:inline;" onsubmit="return confirm('Delete this user?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-sm btn-danger">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">No users found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer">
            {{ $users->appends(request()->query())->links() }}
        </div>
    </div>
</div>

<!-- The original CSS remains unchanged – do not modify -->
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
        align-items: center; justify-content: space-between;
    }
    .filter-form .filter-group {
        display: flex; gap: 0.5rem; flex-wrap: wrap;
        align-items: center;
    }
    .filter-group input, .filter-group select {
        padding: 0.5rem 1rem;
        background: rgba(15, 23, 42, 0.78);
        color: #f8fafc;
        border: 1.5px solid rgba(148, 163, 184, 0.28);
        border-radius: var(--radius-md);
        font-size: 0.85rem;
    }
    .filter-group input:focus, .filter-group select:focus {
        outline: none; border-color: var(--primary);
    }
    .btn-sm { padding: 0.4rem 0.8rem; font-size: 0.75rem; border-radius: var(--radius-sm); }
    .card {
        background: var(--glass-bg);
        backdrop-filter: blur(16px);
        border-radius: var(--radius-lg);
        border: 1px solid var(--glass-border);
        overflow: hidden;
    }
    .card-body { padding: 1.5rem; }
    .card-footer {
        padding: 1rem 1.5rem;
        border-top: 1px solid var(--border);
        background: var(--surface-muted);
    }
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
        white-space: nowrap;
    }
    .data-table tr:hover { background: rgba(14,165,233,0.03); }
    .data-table .text-center { text-align: center; }
    .status-badge {
        display: inline-flex; align-items: center; gap: 0.3rem;
        padding: 0.25rem 0.75rem;
        border-radius: 2rem; font-size: 0.7rem; font-weight: 600;
    }
    .role-customer { background: #dbeafe; color: #1e40af; }
    .role-courier { background: #fef3c7; color: #92400e; }
    .role-admin { background: #fee2e2; color: #991b1b; }
    .status-active { background: #d1fae5; color: #065f46; }
    .status-inactive { background: #fee2e2; color: #991b1b; }
    .actions { display: flex; gap: 0.3rem; align-items: center; }
    .btn-danger {
        display: inline-flex; align-items: center; gap: 0.3rem;
        background: var(--danger); color: white;
        padding: 0.4rem 0.8rem; border: none;
        border-radius: var(--radius-sm);
        font-size: 0.75rem; cursor: pointer;
        transition: all 0.2s;
    }
    .btn-danger:hover { background: #dc2626; }

    @media (max-width: 768px) {
        .filter-bar { flex-direction: column; align-items: stretch; }
        .filter-form .filter-group { flex-direction: column; }
        .data-table { font-size: 0.75rem; }
        .data-table th, .data-table td { padding: 0.5rem; }
        .page-header { flex-direction: column; align-items: stretch; text-align: center; }
    }
</style>
@endsection
