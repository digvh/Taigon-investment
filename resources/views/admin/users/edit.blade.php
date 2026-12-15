@extends('layouts.app')

@section('title', 'Edit User - Admin')

@section('content')
<div class="admin-page">
    <div class="page-header">
        <div>
            <h1><i class="fas fa-user-edit"></i> Edit User</h1>
            <p>Update user details</p>
        </div>
        <a href="{{ route('admin.users.index') }}" class="btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Users
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <!-- ========== UPDATE FORM (standalone) ========== -->
            <form action="{{ route('admin.users.update', $user) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-grid">
                    <div class="form-group">
                        <label>Username *</label>
                        <input type="text" name="username" value="{{ old('username', $user->username) }}" required>
                        @error('username') <span class="error">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label>Phone</label>
                        <input type="tel" name="phone" value="{{ old('phone', $user->phone) }}">
                        @error('phone') <span class="error">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label>Address</label>
                        <input type="text" name="address" value="{{ old('address', $user->address) }}">
                        @error('address') <span class="error">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label>Role *</label>
                        <select name="role" required>
                            <option value="customer" {{ old('role', $user->role) == 'customer' ? 'selected' : '' }}>Customer</option>
                            <option value="courier" {{ old('role', $user->role) == 'courier' ? 'selected' : '' }}>Courier</option>
                            <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                        </select>
                        @error('role') <span class="error">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label>Status</label>
                        <select name="status">
                            <option value="active" {{ old('status', $user->is_active) ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status', !$user->is_active) ? 'selected' : '' }}>Inactive</option>
                        </select>
                        @error('status') <span class="error">{{ $message }}</span> @enderror
                    </div>

                    @if($user->google_id)
                        <div class="form-group full-width google-info">
                            <p><i class="fab fa-google" style="color: #db4437;"></i>
                            <strong>Google Account:</strong> This user signed up with Google.
                            They can still log in via Google or use a password if you set one below.</p>
                        </div>
                    @endif

                    <div class="form-group full-width">
                        <hr>
                        <h4><i class="fas fa-lock"></i> Set Password <small>(Optional)</small></h4>
                        <p><small>Leave blank to keep current password. For Google users, this will allow them to also log in with username/password.</small></p>
                    </div>

                    <div class="form-group">
                        <label>New Password</label>
                        <input type="password" name="password">
                        @error('password') <span class="error">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label>Confirm Password</label>
                        <input type="password" name="password_confirmation">
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-primary">
                        <i class="fas fa-save"></i> Update User
                    </button>
                    <a href="{{ route('admin.users.index') }}" class="btn-secondary">
                        <i class="fas fa-times"></i> Cancel
                    </a>
                </div>
            </form>

            <!-- ========== DELETE FORM (standalone – outside the update form) ========== -->
            @if($user->id != auth()->id())
                <div class="delete-section" style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid var(--border);">
                    <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Delete this user?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-danger">
                            <i class="fas fa-trash"></i> Delete User
                        </button>
                    </form>
                </div>
            @endif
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
    .card {
        background: var(--glass-bg);
        backdrop-filter: blur(16px);
        border-radius: var(--radius-lg);
        border: 1px solid var(--glass-border);
        overflow: hidden;
    }
    .card-body { padding: 2rem; }
    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.5rem;
    }
    .form-group { display: flex; flex-direction: column; gap: 0.25rem; }
    .form-group label {
        font-weight: 500; font-size: 0.85rem; color: var(--text-dark);
    }
    .form-group input, .form-group select {
        padding: 0.75rem 1rem;
        background: rgba(15, 23, 42, 0.78);
        color: #f8fafc;
        border: 1.5px solid rgba(148, 163, 184, 0.28);
        border-radius: var(--radius-md);
        font-size: 0.9rem;
        font-family: inherit;
        transition: all 0.2s;
    }
    .form-group input:focus, .form-group select:focus {
        outline: none; border-color: var(--primary);
        box-shadow: 0 0 0 3px var(--primary-glow);
    }
    .form-group .error {
        font-size: 0.75rem; color: var(--danger);
        margin-top: 0.25rem;
    }
    .full-width { grid-column: span 2; }
    .full-width h4 { margin-bottom: 0.5rem; }
    .full-width p { margin: 0; }
    .full-width hr { margin: 0.5rem 0; border: 0; border-top: 1px solid var(--border); }
    .google-info {
        background: #f8fafc;
        padding: 0.75rem 1rem;
        border-radius: 12px;
        border-left: 4px solid #db4437;
    }
    .form-actions {
        display: flex; gap: 1rem;
        margin-top: 2rem;
        padding-top: 1.5rem;
        border-top: 1px solid var(--border);
        grid-column: span 2;
        flex-wrap: wrap;
    }
    .delete-section {
        display: flex;
        justify-content: flex-end;
    }
    .btn-danger {
        display: inline-flex; align-items: center; gap: 0.3rem;
        background: var(--danger); color: white;
        padding: 0.8rem 2rem; border: none;
        border-radius: 2rem; font-weight: 600; cursor: pointer;
        transition: all 0.2s;
    }
    .btn-danger:hover { background: #dc2626; }
    small { font-size: 0.75rem; color: var(--text-light); }

    @media (max-width: 768px) {
        .form-grid { grid-template-columns: 1fr; }
        .full-width { grid-column: span 1; }
        .form-actions { grid-column: span 1; flex-direction: column; }
        .form-actions a, .form-actions button { width: 100%; justify-content: center; }
        .page-header { flex-direction: column; align-items: stretch; text-align: center; }
        .page-header .btn-secondary { justify-content: center; }
        .card-body { padding: 1.5rem; }
        .delete-section { justify-content: center; }
    }
</style>
@endsection
