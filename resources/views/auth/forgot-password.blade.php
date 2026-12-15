@extends('layouts.auth')

@section('title', 'Forgot Password - Taigon Investments')

@section('content')
<div class="auth-page-shell">
    <div class="auth-card">
        <div class="auth-logo">
            <img src="{{ asset('images/taigon-logo-dark.svg') }}" alt="Taigon Investments">
        </div>
        <h1>Reset Your Password</h1>
        <p class="subtitle">Enter your account email address and we will send you a password reset link.</p>

        @if(session('success'))
            <div class="msg msg-success">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="msg msg-error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf
            <label for="email">Email Address</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="you@example.com">
            <button type="submit" class="btn-submit">Send Reset Link</button>
        </form>

        <a href="{{ route('login') }}" class="back-link">Back to Login</a>
    </div>
</div>
<style>
    .auth-page-shell {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 1.5rem;
        background: radial-gradient(circle at 15% 20%, rgba(16, 185, 129, 0.22) 0%, transparent 45%),
                    linear-gradient(135deg, #030907 0%, #071611 100%);
        color: #f8fafc;
    }
    .auth-card {
        width: 100%;
        max-width: 440px;
        padding: 2.25rem;
        border-radius: 22px;
        background: rgba(10, 26, 20, 0.88);
        border: 1px solid rgba(16, 185, 129, 0.28);
        box-shadow: 0 24px 55px rgba(0, 0, 0, 0.65);
    }
    .auth-logo { display: flex; justify-content: center; margin-bottom: 1.25rem; }
    .auth-logo img { height: 42px; width: auto; }
    .auth-card h1 { font-size: 1.5rem; font-weight: 800; text-align: center; margin-bottom: 0.5rem; }
    .subtitle { text-align: center; color: #94a3b8; font-size: 0.9rem; margin-bottom: 1.5rem; }
    label { display: block; font-size: 0.85rem; font-weight: 600; color: #cbd5e1; margin-bottom: 0.4rem; }
    input {
        width: 100%;
        padding: 0.78rem 1rem;
        border-radius: 10px;
        border: 1px solid rgba(148, 163, 184, 0.28);
        background: rgba(255, 255, 255, 0.06);
        color: #f8fafc;
        margin-bottom: 1.1rem;
    }
    .btn-submit {
        width: 100%;
        padding: 0.82rem;
        border: none;
        border-radius: 999px;
        background: linear-gradient(135deg, #10b981, #059669);
        color: #03130d;
        font-weight: 700;
        cursor: pointer;
    }
    .back-link {
        display: block;
        text-align: center;
        margin-top: 1.25rem;
        color: #34d399;
        text-decoration: none;
        font-size: 0.9rem;
    }
    .msg { padding: 0.75rem 1rem; border-radius: 10px; margin-bottom: 1rem; font-size: 0.88rem; }
    .msg-success { background: rgba(16, 185, 129, 0.18); border: 1px solid rgba(16, 185, 129, 0.45); color: #a7f3d0; }
    .msg-error { background: rgba(239, 68, 68, 0.18); border: 1px solid rgba(248, 113, 113, 0.45); color: #fecaca; }
</style>
@endsection
