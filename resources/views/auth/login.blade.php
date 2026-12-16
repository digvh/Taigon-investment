@extends('layouts.auth')

@section('title', 'Login / Register - Taigon Investments')

@push('styles')
<style>
    /* ============================================================
       WEBSITE COLOR VARIABLES (same as main site)
       ============================================================ */
    :root {
        --primary: #10b981;
        --primary-dark: #059669;
        --primary-light: #34d399;
        --primary-glow: rgba(16, 185, 129, 0.28);
        --accent: #38bdf8;
        --accent-glow: rgba(56, 189, 248, 0.28);
        --success: #10b981;
        --danger: #f87171;
        --warning: #fbbf24;
        --text-dark: #f8fafc;
        --text-mid: #cbd5e1;
        --text-light: #94a3b8;
        --surface: rgba(10, 26, 20, 0.86);
        --surface-muted: rgba(255, 255, 255, 0.06);
        --border: rgba(16, 185, 129, 0.25);
        --shadow-sm: 0 1px 2px rgba(0,0,0,0.2);
        --shadow-md: 0 4px 6px -1px rgba(0,0,0,0.3);
        --shadow-lg: 0 10px 15px -3px rgba(0,0,0,0.4);
        --shadow-xl: 0 24px 55px rgba(0,0,0,0.65);
    }

    /* ============================================================
       AUTH CONTAINER – Emerald Glassmorphism
       ============================================================ */
    .auth-wrapper {
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        background:
            radial-gradient(circle at 15% 20%, rgba(16, 185, 129, 0.22) 0%, transparent 45%),
            radial-gradient(circle at 85% 80%, rgba(56, 189, 248, 0.14) 0%, transparent 45%),
            linear-gradient(135deg, #030907 0%, #071611 100%);
        padding: 1rem;
    }

    .auth-container {
        background-color: var(--surface);
        backdrop-filter: blur(22px) saturate(160%);
        -webkit-backdrop-filter: blur(22px) saturate(160%);
        border-radius: 24px;
        box-shadow: var(--shadow-xl);
        position: relative;
        overflow: hidden;
        width: 850px;
        max-width: 100%;
        min-height: 520px;
        border: 1px solid var(--border);
    }

    /* ---------- Forms ---------- */
    .form-container {
        position: absolute;
        top: 0;
        height: 100%;
        transition: all 0.6s ease-in-out;
    }

    .form-container form {
        background-color: var(--surface);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        padding: 0 50px;
        height: 100%;
        text-align: center;
    }

    .form-container form h1 {
        color: var(--text-dark);
        font-weight: 700;
        margin-bottom: 8px;
        font-size: 1.8rem;
    }

    .social-icons {
        margin: 16px 0;
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        justify-content: center;
    }

    .social-icons .icon {
        border: 1px solid var(--border);
        border-radius: 50%;
        display: inline-flex;
        justify-content: center;
        align-items: center;
        width: 42px;
        height: 42px;
        color: var(--text-mid);
        text-decoration: none;
        font-size: 14px;
        font-weight: 700;
        transition: all 0.25s ease;
        background: transparent;
    }

    .social-icons .icon:hover {
        background: var(--primary);
        border-color: var(--primary);
        color: white;
        transform: translateY(-2px);
    }

    .social-icons .icon.google {
        font-size: 18px;
    }

    form span.divider {
        font-size: 12px;
        color: var(--text-light);
        margin-bottom: 14px;
        display: block;
        width: 100%;
    }

    .input-group {
        position: relative;
        width: 100%;
        margin: 8px 0;
    }

    .input-group input,
    .input-group select {
        background-color: var(--surface-muted);
        border: 1px solid var(--border);
        color: var(--text-dark);
        padding: 13px 45px 13px 15px;
        font-size: 13px;
        border-radius: 10px;
        width: 100%;
        outline: none;
        transition: border-color 0.25s ease;
        appearance: none;
        -webkit-appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23475569' d='M6 8L1 3h10z'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 1rem center;
    }

    .input-group input::placeholder {
        color: var(--text-light);
    }

    .input-group input:focus,
    .input-group select:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px var(--primary-glow);
    }

    /* Eye icon */
    .toggle-password {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        background: transparent;
        border: none;
        color: var(--text-light);
        cursor: pointer;
        font-size: 16px;
        padding: 0;
        transition: color 0.2s;
    }
    .toggle-password:hover {
        color: var(--primary);
    }

    .forgot-link {
        align-self: flex-end;
        color: var(--text-light);
        font-size: 12px;
        text-decoration: none;
        margin: 10px 0 18px;
    }

    .forgot-link:hover {
        color: var(--primary);
    }

    form button[type="submit"] {
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        color: #fff;
        font-size: 13px;
        font-weight: 700;
        letter-spacing: 0.5px;
        padding: 13px 45px;
        border: none;
        border-radius: 12px;
        cursor: pointer;
        margin-top: 8px;
        text-transform: uppercase;
        transition: transform 0.25s ease, box-shadow 0.25s ease;
        width: 100%;
    }

    form button[type="submit"]:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px var(--primary-glow);
    }

    .sign-in {
        left: 0;
        width: 50%;
        z-index: 2;
    }

    .auth-container.active .sign-in {
        transform: translateX(100%);
    }

    .sign-up {
        left: 0;
        width: 50%;
        opacity: 0;
        z-index: 1;
    }

    .auth-container.active .sign-up {
        transform: translateX(100%);
        opacity: 1;
        z-index: 5;
        animation: show 0.6s;
    }

    @keyframes show {
        0%, 49.99% { opacity: 0; z-index: 1; }
        50%, 100% { opacity: 1; z-index: 5; }
    }

    /* ---------- Toggle overlay ---------- */
    .toggle-container {
        position: absolute;
        top: 0;
        left: 50%;
        width: 50%;
        height: 100%;
        overflow: hidden;
        transition: all 0.6s ease-in-out;
        z-index: 1000;
        border-radius: 150px 0 0 100px;
    }

    .auth-container.active .toggle-container {
        transform: translateX(-100%);
        border-radius: 0 150px 100px 0;
    }

    .toggle {
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        height: 100%;
        color: #fff;
        position: relative;
        left: -100%;
        width: 200%;
        transform: translateX(0);
        transition: all 0.6s ease-in-out;
    }

    .auth-container.active .toggle {
        transform: translateX(50%);
    }

    .toggle-panel {
        position: absolute;
        width: 50%;
        height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 0 40px;
        text-align: center;
        top: 0;
        transition: all 0.6s ease-in-out;
    }

    .toggle-panel h1 {
        margin-bottom: 12px;
        font-weight: 700;
        font-size: 1.6rem;
    }

    .toggle-panel p {
        font-size: 13px;
        line-height: 1.6;
        opacity: 0.9;
        margin-bottom: 22px;
    }

    .toggle-left {
        transform: translateX(-200%);
    }

    .auth-container.active .toggle-left {
        transform: translateX(0);
    }

    .toggle-right {
        right: 0;
        transform: translateX(0);
    }

    .auth-container.active .toggle-right {
        transform: translateX(200%);
    }

    /* ---------- Ghost button ---------- */
    .ghost-btn {
        padding: 14px 40px;
        border-radius: 12px;
        border: 1px solid rgba(255, 255, 255, 0.4);
        background: transparent;
        color: #ffffff;
        font-size: 0.95rem;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s ease;
        letter-spacing: 0.5px;
        text-transform: uppercase;
    }

    .ghost-btn:hover {
        background: #ffffff;
        color: var(--primary-dark);
        border-color: #ffffff;
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
    }

    /* ---------- Errors & Alerts ---------- */
    .form-error {
        color: var(--danger);
        font-size: 12px;
        margin-top: 4px;
        text-align: left;
        width: 100%;
    }

    .alert {
        padding: 0.75rem 1rem;
        border-radius: 10px;
        margin-bottom: 1rem;
        font-size: 0.85rem;
        width: 100%;
        text-align: left;
    }
    .alert-success { background: #d1fae5; color: #065f46; border-left: 4px solid var(--success); }
    .alert-error { background: #fee2e2; color: #991b1b; border-left: 4px solid var(--danger); }

    /* ---------- Responsive ---------- */
    @media (max-width: 650px) {
        .auth-container { min-height: 700px; }
        .form-container form { padding: 0 25px; }
        .toggle-panel { padding: 0 20px; }
        .toggle-panel h1 { font-size: 1.2rem; }
    }
</style>
@endpush

@section('content')
@php
    // Determine if we should show sign-up form initially
    $showSignUp = $errors->any() && (request()->is('register') || request()->routeIs('register'));
@endphp

<div class="auth-wrapper">
    <div class="auth-container" id="authContainer" data-show-sign-up="{{ $showSignUp ? 'true' : 'false' }}">
        <!-- ========== SIGN-IN FORM ========== -->
        <div class="form-container sign-in">
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <h1>Sign In</h1>
                <div class="social-icons">
                    <a href="{{ route('google.redirect') }}" class="icon google">
                        <i class="fab fa-google"></i>
                    </a>
                    <a href="#" class="icon"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="icon"><i class="fab fa-twitter"></i></a>
                </div>
                <span class="divider">or use your credentials</span>

                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="alert alert-error">{{ session('error') }}</div>
                @endif

                @if($errors->any())
                    <div class="alert alert-error">
                        @foreach($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <div class="input-group">
                    <input type="text" name="username" placeholder="Username (e.g. john_doe)" value="{{ old('username') }}" autocomplete="username" required autofocus>
                </div>
                @error('username') <div class="form-error">{{ $message }}</div> @enderror

                <div class="input-group">
                    <input type="password" name="password" id="loginPassword" placeholder="Password (min. 8 characters)" autocomplete="current-password" required>
                    <button type="button" class="toggle-password" onclick="togglePassword('loginPassword')">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
                @error('password') <div class="form-error">{{ $message }}</div> @enderror

                <a href="{{ route('password.request') }}" class="forgot-link">Forgot Password?</a>

                <div style="display: flex; align-items: center; width:100%; justify-content: space-between; margin: 8px 0;">
                    <label style="color: var(--text-mid); font-size: 13px; display: flex; align-items: center; gap: 6px;">
                        <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }} style="width:auto; margin:0;">
                        Remember me
                    </label>
                </div>

                <div class="g-recaptcha" data-sitekey="{{ config('services.recaptcha.site_key') }}" style="margin: 8px 0;"></div>
@error('g-recaptcha-response') <div class="form-error">{{ $message }}</div> @enderror

                <button type="submit">Sign In</button>
            </form>
        </div>

        <!-- ========== SIGN-UP FORM ========== -->
        <div class="form-container sign-up">
            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div style="position:absolute; left:-9999px; opacity:0; height:0; overflow:hidden;" aria-hidden="true">
                    <input type="text" name="website" tabindex="-1" autocomplete="off">
                </div>
                <h1>Create Account</h1>
                <div class="social-icons">
                    <a href="{{ route('google.redirect') }}" class="icon google">
                        <i class="fab fa-google"></i>
                    </a>
                    <a href="#" class="icon"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="icon"><i class="fab fa-twitter"></i></a>
                </div>
                <span class="divider">or use your credentials</span>

                @if($errors->any())
                    <div class="alert alert-error">
                        @foreach($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <div class="input-group">
                    <input type="text" name="username" placeholder="Username (e.g. amina_tz, letters/numbers/_)" value="{{ old('username') }}" autocomplete="username" required>
                </div>
                @error('username') <div class="form-error">{{ $message }}</div> @enderror

                <div class="input-group">
                    <input type="tel" name="phone" placeholder="Phone e.g. 0740610143 (optional)" value="{{ old('phone') }}" autocomplete="tel">
                </div>
                @error('phone') <div class="form-error">{{ $message }}</div> @enderror

                <div class="input-group">
                    <input type="text" name="address" placeholder="Address e.g. Njiro, Arusha (optional)" value="{{ old('address') }}" autocomplete="street-address">
                </div>
                @error('address') <div class="form-error">{{ $message }}</div> @enderror

                <div class="input-group">
                    <input type="password" name="password" id="registerPassword" placeholder="Strong password (min 8 chars, letters + numbers)" autocomplete="new-password" required>
                    <button type="button" class="toggle-password" onclick="togglePassword('registerPassword')">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
                @error('password') <div class="form-error">{{ $message }}</div> @enderror

                <div class="input-group">
                    <input type="password" name="password_confirmation" id="registerPasswordConfirm" placeholder="Re-enter your password" autocomplete="new-password" required>
                    <button type="button" class="toggle-password" onclick="togglePassword('registerPasswordConfirm')">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>

                <!-- Terms Checkbox -->
                <div style="display: flex; align-items: center; width:100%; margin: 8px 0; gap: 8px;">
                    <label style="color: var(--text-mid); font-size: 13px; display: flex; align-items: center; gap: 6px; cursor: pointer;">
                        <input type="checkbox" name="terms" value="1" required style="width:auto; margin:0; accent-color: var(--primary);">
                        I agree to the
                        <a href="{{ route('terms') }}" target="_blank" style="color: var(--primary); text-decoration: none;">Terms & Conditions</a>
                    </label>
                </div>
                @error('terms') <div class="form-error">{{ $message }}</div> @enderror


                <button type="submit">Sign Up</button>
            </form>
        </div>

        <!-- ========== TOGGLE OVERLAY ========== -->
        <div class="toggle-container">
            <div class="toggle">
                <div class="toggle-panel toggle-left">
                    <h1>Welcome Back!</h1>
                    <p>Enter your credentials to access your account</p>
                    <button class="ghost-btn" id="loginBtn">Sign In</button>
                </div>
                <div class="toggle-panel toggle-right">
                    <h1>Hello, Friend!</h1>
                    <p>Register with your personal details to start shopping</p>
                    <button class="ghost-btn" id="registerBtn">Sign Up</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Toggle password visibility
    function togglePassword(inputId) {
        var input = document.getElementById(inputId);
        if (!input) return;
        var icon = input.parentElement.querySelector('.toggle-password i');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        var container = document.getElementById('authContainer');
        var registerBtn = document.getElementById('registerBtn');
        var loginBtn = document.getElementById('loginBtn');

        var showSignUp = container.dataset.showSignUp === 'true';

        if (showSignUp) {
            container.classList.add('active');
        }

        registerBtn.addEventListener('click', function(e) {
            e.preventDefault();
            container.classList.add('active');
        });

        loginBtn.addEventListener('click', function(e) {
            e.preventDefault();
            container.classList.remove('active');
        });
    });
</script>
@endpush
