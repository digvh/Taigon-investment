@extends('layouts.app')

@section('title', 'My Profile - Taigon Investments')

@section('content')
<div class="profile-page">
    <div class="profile-header">
        <h1><i class="fas fa-user-edit"></i> My Profile</h1>
        <p>Update your personal information</p>
    </div>

    <div class="profile-card">
        <form action="{{ route('customer.profile.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-grid">
                <div class="form-group">
                    <label>Full Name *</label>
                    <input type="text" name="full_name" value="{{ old('full_name', Auth::user()->full_name) }}" placeholder="e.g. Amina Hassan" required>
                    @error('full_name') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label>Email Address *</label>
                    <input type="email" name="email" value="{{ old('email', Auth::user()->email) }}" placeholder="e.g. amina@example.com" required>
                    @error('email') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label>Phone Number *</label>
                    <input type="tel" name="phone" value="{{ old('phone', Auth::user()->phone) }}" placeholder="e.g. 0740610143" required>
                    @error('phone') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label>Address *</label>
                    <input type="text" name="address" value="{{ old('address', Auth::user()->address) }}" placeholder="e.g. Sokoine Road, Arusha" required>
                    @error('address') <span class="error">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="password-section">
                <h3><i class="fas fa-lock"></i> Change Password (Optional)</h3>
                <div class="form-grid">
                    <div class="form-group">
                        <label>Current Password</label>
                        <input type="password" name="current_password" placeholder="Enter your current password" autocomplete="current-password">
                        @error('current_password') <span class="error">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label>New Password</label>
                        <input type="password" name="password" placeholder="Min. 8 chars with letters & numbers" autocomplete="new-password">
                        @error('password') <span class="error">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label>Confirm New Password</label>
                        <input type="password" name="password_confirmation" placeholder="Re-enter your new password" autocomplete="new-password">
                    </div>
                </div>
            </div>

            <div class="password-section">
                <h3>Notification Preferences</h3>
                <div style="display:flex; gap:1.25rem; flex-wrap:wrap; font-size:0.9rem; color:var(--text-dark);">
                    <label style="display:flex; align-items:center; gap:0.45rem; cursor:pointer;">
                        <input type="checkbox" name="notify_email" value="1" {{ old('notify_email', $user->notify_email ?? true) ? 'checked' : '' }}>
                        Email Updates
                    </label>
                    <label style="display:flex; align-items:center; gap:0.45rem; cursor:pointer;">
                        <input type="checkbox" name="notify_sms" value="1" {{ old('notify_sms', $user->notify_sms ?? true) ? 'checked' : '' }}>
                        SMS Alerts
                    </label>
                    <label style="display:flex; align-items:center; gap:0.45rem; cursor:pointer;">
                        <input type="checkbox" name="notify_whatsapp" value="1" {{ old('notify_whatsapp', $user->notify_whatsapp ?? true) ? 'checked' : '' }}>
                        WhatsApp Alerts
                    </label>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-primary">
                    <i class="fas fa-save"></i> Update Profile
                </button>
                <a href="{{ route('customer.dashboard') }}" class="btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Dashboard
                </a>
            </div>
        </form>
    </div>
</div>

<style>
    .profile-page { padding: 1rem 0; }
    .profile-header { margin-bottom: 2rem; }
    .profile-header h1 {
        font-size: 1.8rem;
        font-weight: 700;
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    .profile-header p { color: var(--text-mid); font-size: 0.95rem; }
    .profile-card {
        background: var(--glass-bg);
        backdrop-filter: blur(16px);
        border-radius: var(--radius-xl);
        border: 1px solid var(--glass-border);
        padding: 2rem;
        max-width: 800px;
        box-shadow: var(--shadow-glass);
    }
    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.5rem;
    }
    .form-group { display: flex; flex-direction: column; gap: 0.25rem; }
    .form-group label { font-weight: 500; font-size: 0.85rem; color: var(--text-dark); }
    .form-group input {
        padding: 0.75rem 1rem;
        background: rgba(15, 23, 42, 0.78);
        color: #f8fafc;
        border: 1.5px solid rgba(148, 163, 184, 0.28);
        border-radius: var(--radius-md);
        font-size: 0.95rem;
        transition: all 0.2s;
    }
    .form-group input:focus {
        outline: none; border-color: var(--primary);
        box-shadow: 0 0 0 3px var(--primary-glow);
    }
    .form-group .error {
        font-size: 0.75rem; color: var(--danger);
        margin-top: 0.25rem;
    }
    .password-section {
        margin-top: 2rem;
        padding-top: 2rem;
        border-top: 1px solid var(--border);
    }
    .password-section h3 {
        font-size: 1rem; margin-bottom: 1rem;
        color: var(--text-dark);
    }
    .form-actions {
        display: flex; gap: 1rem;
        margin-top: 2rem;
        padding-top: 1.5rem;
        border-top: 1px solid var(--border);
    }
    @media (max-width: 600px) {
        .form-grid { grid-template-columns: 1fr; }
        .profile-card { padding: 1.5rem; }
        .form-actions { flex-direction: column; }
        .form-actions a, .form-actions button { width: 100%; justify-content: center; }
    }
</style>
@endsection