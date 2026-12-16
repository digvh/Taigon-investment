<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use App\Events\UserRegistered;
use App\Services\WishlistService;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Laravel\Socialite\Facades\Socialite;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.login', ['showSignUp' => true]);
    }

    public function register(RegisterRequest $request)
    {
        if ($request->filled('website')) {
            Log::warning('Blocked automated registration spam', ['ip' => $request->ip()]);
            return redirect()->route('login')
                ->with('success', 'Registration successful! Your account is pending admin approval.');
        }

        $throttleKey = 'register_' . $request->ip();
        if (RateLimiter::tooManyAttempts($throttleKey, 3)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            Log::warning('Registration throttled', ['ip' => $request->ip()]);
            throw ValidationException::withMessages([
                'username' => "Too many registration attempts. Please try again in {$seconds} seconds.",
            ]);
        }

        try {
            $role = in_array($request->role, ['customer', 'courier'], true) ? $request->role : 'customer';

            $user = User::create([
                'full_name' => $request->full_name ?: $request->username,
                'email' => $request->email ?: null,
                'username' => $request->username,
                'phone' => $request->phone,
                'address' => $request->address,
                'password' => Hash::make($request->password),
                'role' => $role,
                'is_active' => false, // pending admin approval
            ]);

            if ($user->isCourier()) {
                $user->courierProfile()->create([
                    'vehicle_type' => $request->vehicle_type ?? null,
                    'license_plate' => $request->license_plate ?? null,
                    'status' => 'inactive',
                ]);
            }

            event(new Registered($user));
            event(new UserRegistered($user));
            app(WishlistService::class)->syncGuestWishlistToUser($user->id);

            RateLimiter::clear($throttleKey);
            Log::info('New user registered', [
                'user_id' => $user->id,
                'username' => $user->username,
                'role' => $user->role,
            ]);

            return redirect()->route('login')
                ->with('success', 'Registration successful! Your account is pending admin approval.');
        } catch (\Exception $e) {
            Log::error('Registration failed: ' . $e->getMessage());
            return back()->with('error', 'Registration failed. Please try again.')->withInput();
        }
    }

    // Google OAuth Redirect
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }




    // Google OAuth Callback
    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            // Check if user already exists by google_id or email (if we still have email)
            // Since we removed email, we can check by google_id only, or maybe we keep email for Google users.
            // Let's still check by google_id.
            $user = User::where('google_id', $googleUser->getId())->first();

            if ($user) {
                Auth::login($user, true);
                app(WishlistService::class)->syncGuestWishlistToUser($user->id);
            } else {
                // Create new user
                $username = explode('@', $googleUser->getEmail())[0];
                $base = $username;
                $counter = 1;
                while (User::where('username', $username)->exists()) {
                    $username = $base . $counter;
                    $counter++;
                }

                $user = User::create([
                    'full_name' => $googleUser->getName() ?: $username,
                    'email' => $googleUser->getEmail(),
                    'username' => $username,
                    'google_id' => $googleUser->getId(),
                    'phone' => null,
                    'address' => null,
                    'password' => Hash::make(Str::random(32)),
                    'role' => 'customer',
                    'is_active' => true,
                ]);

                event(new Registered($user));
                event(new UserRegistered($user));

                Auth::login($user, true);
                app(WishlistService::class)->syncGuestWishlistToUser($user->id);
            }

            return redirect()->intended(route('home'));

        } catch (\Exception $e) {
            Log::error('Google login failed: ' . $e->getMessage());
            return redirect()->route('login')
                ->with('error', 'Google authentication failed. Please try again.');
        }
    }
}
