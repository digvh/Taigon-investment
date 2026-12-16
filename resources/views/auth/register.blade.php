@extends('layouts.app')

@section('title', 'Create Account - Taigon Investments')

@section('content')
<div class="register-wrapper">
    <div class="register-card">
        <div class="register-header">
            <div class="register-icon">
                <i class="fas fa-user-plus"></i>
            </div>
            <h1>Create Account</h1>
            <p>Join Taigon Investments and start shopping</p>
        </div>

        <div class="register-body">
            @if(session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif

            @if($errors->any())
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i> {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div style="position:absolute; left:-9999px; opacity:0; height:0; overflow:hidden;" aria-hidden="true">
                    <input type="text" name="website" tabindex="-1" autocomplete="off">
                </div>

                <div class="form-group">
                    <label for="username">Username <span class="required">*</span></label>
                    <div class="input-group">
                        <i class="fas fa-user"></i>
                        <input type="text" id="username" name="username" value="{{ old('username') }}"
                               placeholder="e.g. amina_tz (letters, numbers, _)" autocomplete="username" required autofocus>
                    </div>
                    @error('username') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="two-columns">
                    <div class="form-group">
                        <label for="phone">Phone Number <span class="required">*</span></label>
                        <div class="input-group">
                            <i class="fas fa-phone"></i>
                            <input type="tel" id="phone" name="phone" value="{{ old('phone') }}"
                                   placeholder="e.g. 0740610143" autocomplete="tel" required>
                        </div>
                        @error('phone') <span class="error">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label for="address">Address <span class="required">*</span></label>
                        <div class="input-group">
                            <i class="fas fa-map-marker-alt"></i>
                            <input type="text" id="address" name="address" value="{{ old('address') }}"
                                   placeholder="e.g. Clock Tower, Arusha" autocomplete="street-address" required>
                        </div>
                        @error('address') <span class="error">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="password">Password <span class="required">*</span></label>
                    <div class="input-group">
                        <i class="fas fa-lock"></i>
                        <input type="password" id="password" name="password"
                               placeholder="Min. 8 chars with letters & numbers" autocomplete="new-password" required>
                        <button type="button" class="toggle-password" data-target="password">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    @error('password') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Confirm Password <span class="required">*</span></label>
                    <div class="input-group">
                        <i class="fas fa-lock"></i>
                        <input type="password" id="password_confirmation" name="password_confirmation"
                               placeholder="Re-enter your password" autocomplete="new-password" required>
                        <button type="button" class="toggle-password" data-target="password_confirmation">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="form-group">
                    <label for="role">Register As</label>
                    <select name="role" id="role">
                        <option value="customer">Customer – Shop IT Products</option>
                        <option value="courier">Courier – Delivery Partner</option>
                    </select>
                </div>

                <div class="form-group terms-group">
                    <label class="checkbox-label">
                        <input type="checkbox" name="terms" value="1" required>
                        <span>I agree to the <a href="#" class="terms-link">Terms & Conditions</a></span>
                    </label>
                    @error('terms') <span class="error">{{ $message }}</span> @enderror
                </div>

                <button type="submit" class="btn-primary btn-block">
                    <i class="fas fa-user-plus"></i> Create Account
                </button>
            </form>

            <div class="auth-footer">
                Already have an account? <a href="{{ route('login') }}">Login here</a>
            </div>

            <div class="auth-divider">
                <span>or</span>
            </div>

            <div class="auth-social">
                <a href="{{ route('google.redirect') }}" class="btn-google">
                    <i class="fab fa-google"></i> Sign up with Google
                </a>
            </div>
        </div>
    </div>
</div>

<style>
    .register-wrapper {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 80vh;
        padding: 2rem 1rem;
    }
    .register-card {
        max-width: 580px;
        width: 100%;
        background: var(--surface);
        border-radius: var(--radius-xl);
        box-shadow: var(--shadow-xl);
        overflow: hidden;
        transition: transform 0.3s ease;
        border: 1px solid var(--border);
    }
    .register-card:hover {
        transform: translateY(-4px);
    }
    .register-header {
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        padding: 2rem;
        text-align: center;
        color: white;
    }
    .register-icon {
        width: 64px;
        height: 64px;
        background: rgba(255,255,255,0.15);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem;
        font-size: 2rem;
        border: 2px solid rgba(255,255,255,0.3);
    }
    .register-header h1 {
        font-size: 1.8rem;
        font-weight: 700;
        margin-bottom: 0.25rem;
    }
    .register-header p {
        font-size: 0.95rem;
        opacity: 0.9;
    }
    .register-body {
        padding: 2rem;
    }
    .required {
        color: var(--danger);
        margin-left: 0.2rem;
    }
    .form-group {
        margin-bottom: 1.25rem;
    }
    .form-group label {
        display: block;
        margin-bottom: 0.4rem;
        font-weight: 600;
        font-size: 0.85rem;
        color: var(--text-dark);
        letter-spacing: 0.3px;
    }
    .input-group {
        position: relative;
        display: flex;
        align-items: center;
    }
    .input-group i {
        position: absolute;
        left: 1rem;
        color: var(--text-light);
        font-size: 1rem;
        z-index: 1;
        transition: color 0.2s;
    }
    .input-group input,
    .input-group select {
        width: 100%;
        padding: 0.85rem 3rem 0.85rem 2.8rem;
        border: 1.5px solid var(--border);
        border-radius: 14px;
        font-size: 0.95rem;
        background: var(--surface);
        transition: border-color 0.2s, box-shadow 0.2s;
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23475569' d='M6 8L1 3h10z'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 1rem center;
    }
    .input-group input:focus,
    .input-group select:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 3px var(--primary-glow);
    }
    .input-group input:focus + i,
    .input-group select:focus + i {
        color: var(--primary);
    }
    .toggle-password {
        position: absolute;
        right: 1rem;
        background: none;
        border: none;
        color: var(--text-light);
        cursor: pointer;
        font-size: 1rem;
        padding: 0;
        transition: color 0.2s;
    }
    .toggle-password:hover {
        color: var(--primary);
    }
    .two-columns {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
    }
    .terms-group {
        display: flex;
        align-items: center;
        margin-top: 0.5rem;
    }
    .checkbox-label {
        display: flex;
        align-items: center;
        gap: 0.6rem;
        font-size: 0.9rem;
        color: var(--text-mid);
        cursor: pointer;
    }
    .checkbox-label input[type="checkbox"] {
        width: 18px;
        height: 18px;
        cursor: pointer;
        accent-color: var(--primary);
    }
    .terms-link {
        color: var(--primary);
        text-decoration: none;
        font-weight: 500;
    }
    .terms-link:hover {
        text-decoration: underline;
    }
    .btn-block {
        width: 100%;
        justify-content: center;
        padding: 0.85rem;
        font-size: 1rem;
        border-radius: 2rem;
        margin-top: 0.5rem;
    }
    .auth-footer {
        text-align: center;
        margin-top: 1.5rem;
        font-size: 0.9rem;
        color: var(--text-mid);
    }
    .auth-footer a {
        color: var(--primary);
        text-decoration: none;
        font-weight: 600;
    }
    .auth-footer a:hover {
        text-decoration: underline;
    }
    .auth-divider {
        display: flex;
        align-items: center;
        margin: 1.5rem 0;
        color: var(--text-light);
        font-size: 0.85rem;
    }
    .auth-divider::before,
    .auth-divider::after {
        content: '';
        flex: 1;
        height: 1px;
        background: var(--border);
    }
    .auth-divider span {
        padding: 0 1rem;
    }
    .auth-social {
        text-align: center;
    }
    .btn-google {
        display: inline-flex;
        align-items: center;
        gap: 0.6rem;
        padding: 0.7rem 2.5rem;
        background: #db4437;
        color: white;
        border-radius: 2rem;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s;
        border: none;
    }
    .btn-google:hover {
        background: #c23321;
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(219, 68, 55, 0.3);
    }
    .btn-google i {
        font-size: 1.2rem;
    }
    .alert {
        padding: 0.85rem 1rem;
        border-radius: 12px;
        margin-bottom: 1.5rem;
        font-size: 0.9rem;
        display: flex;
        align-items: center;
        gap: 0.6rem;
    }
    .alert-error {
        background: #fee2e2;
        color: #991b1b;
        border-left: 4px solid var(--danger);
    }
    .error {
        display: block;
        font-size: 0.8rem;
        color: var(--danger);
        margin-top: 0.25rem;
    }

    @media (max-width: 600px) {
        .two-columns {
            grid-template-columns: 1fr;
        }
        .register-body {
            padding: 1.5rem;
        }
    }
</style>

<script>
    document.querySelectorAll('.toggle-password').forEach(button => {
        button.addEventListener('click', function() {
            const target = document.getElementById(this.dataset.target);
            if (target) {
                const type = target.getAttribute('type') === 'password' ? 'text' : 'password';
                target.setAttribute('type', type);
                this.querySelector('i').classList.toggle('fa-eye');
                this.querySelector('i').classList.toggle('fa-eye-slash');
            }
        });
    });
</script>
@endsection
