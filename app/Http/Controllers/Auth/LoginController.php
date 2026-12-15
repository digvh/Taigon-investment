<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Services\WishlistService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request)
    {
        // 🧪 DEBUG: Log the incoming request
        Log::info('Login request received', [
            'username' => $request->username,
            'ip' => $request->ip(),
        ]);

        $throttleKey = 'login_' . $request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            Log::warning('Login throttled', ['ip' => $request->ip()]);
            throw ValidationException::withMessages([
                'username' => "Too many login attempts. Please try again in {$seconds} seconds.",
            ]);
        }

        $credentials = [
            'username' => $request->username,
            'password' => $request->password,
        ];

        // 🧪 DEBUG: Log the credentials being used
        Log::info('Attempting login with credentials', [
            'username' => $credentials['username'],
            'password_length' => strlen($credentials['password']),
        ]);

        // Attempt login
        $attempt = Auth::attempt($credentials, $request->boolean('remember'));

        // 🧪 DEBUG: Log the result of Auth::attempt()
        Log::info('Auth::attempt() result', [
            'success' => $attempt,
            'username' => $credentials['username'],
        ]);

        if ($attempt) {
            $request->session()->regenerate();
            RateLimiter::clear($throttleKey);

            /** @var \App\Models\User $user */
            $user = Auth::user();
            app(WishlistService::class)->syncGuestWishlistToUser($user->id);

            // 🧪 DEBUG: Log the authenticated user
            Log::info('User authenticated', [
                'user_id' => $user->id,
                'username' => $user->username,
                'role' => $user->role,
                'is_active' => $user->is_active,
            ]);

            // Check if user is active
            if (!$user->is_active) {
                Auth::logout();
                Log::warning('User account not active', ['user_id' => $user->id]);
                return back()->withErrors([
                    'username' => 'Your account is not activated. Please contact admin.',
                ])->onlyInput('username');
            }

            // Redirect based on role
            if ($user->isAdmin()) {
                return redirect()->intended(route('admin.dashboard'));
            } elseif ($user->isCourier()) {
                return redirect()->intended(route('courier.dashboard'));
            }

            return redirect()->intended(route('home'));
        }

        // 🧪 DEBUG: Log failure
        Log::warning('Login attempt failed', [
            'username' => $credentials['username'],
            'ip' => $request->ip(),
        ]);

        RateLimiter::hit($throttleKey);
        return back()->withErrors([
            'username' => 'The provided credentials do not match our records.',
        ])->onlyInput('username');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
