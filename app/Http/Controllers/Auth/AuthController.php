<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

final class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'remember' => ['nullable', 'boolean'],
        ]);

        $key = 'login|'.$request->ip().'|'.mb_strtolower($credentials['email']);

        if (RateLimiter::tooManyAttempts($key, 5)) {
            return back()->withInput($request->only('email'))
                ->with('error', __('messages.too_many_attempts'));
        }

        $user = User::where('email', mb_strtolower($credentials['email']))->first();
        $passwordValid = $user && Hash::check($credentials['password'], $user->password);

        if (! $passwordValid || $user->status !== 'active') {
            RateLimiter::hit($key, 60);

            return back()->withInput($request->only('email'))
                ->with('error', __('messages.invalid_credentials'));
        }

        RateLimiter::clear($key);
        $request->session()->regenerate();
        auth()->login($user, (bool) ($credentials['remember'] ?? false));
        $request->session()->regenerate();

        $user->forceFill(['last_login_at' => now()])->save();
        madar_audit('auth.login', $user, null, ['last_login_at' => now()->toIso8601String()], 'Session rotated after successful authentication.');

        if ($this->needsTwoFactorSetup($user)) {
            return redirect()->route('2fa.setup');
        }

        if ($this->needsTwoFactorVerification($user)) {
            return redirect()->route('2fa.verify');
        }

        return redirect()->intended($user->can('access.admin') ? route('admin.dashboard') : route('customer.dashboard'));
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['required', 'string', 'min:10', 'confirmed'],
            'consent' => ['required', 'accepted'],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => mb_strtolower($data['email']),
            'phone' => $data['phone'] ?? null,
            'password' => $data['password'],
            'status' => 'active',
            'preferred_locale' => app()->getLocale(),
            'timezone' => config('madar.timezone'),
            'email_verified_at' => now(),
        ]);

        $user->assignRole('Customer');

        Customer::create([
            'user_id' => $user->id,
            'customer_no' => madar_unique_reference('customers', 'customer_no', 'CUS', 9),
            'name' => $data['name'],
            'email' => $user->email,
            'phone' => $user->phone,
            'preferred_locale' => app()->getLocale(),
            'consents' => ['privacy' => true, 'registered_at' => now()->toIso8601String()],
        ]);

        $request->session()->regenerate();
        auth()->login($user);
        madar_audit('auth.registered', $user, null, ['email' => $user->email], 'Customer account created with minimum required data.');

        return redirect()->route('customer.dashboard')->with('success', __('messages.welcome'));
    }

    public function logout(Request $request)
    {
        auth()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', __('messages.logged_out'));
    }

    public function showForgotPassword()
    {
        return view('auth.passwords.email');
    }

    public function forgotPassword(Request $request)
    {
        $request->validate(['email' => ['required', 'email']]);

        // Always return the same response; account existence is never disclosed.
        Password::broker()->sendResetLink($request->only('email'));

        return back()->with('success', __('messages.reset_link_sent'));
    }

    public function showResetPassword(Request $request, string $token)
    {
        return view('auth.passwords.reset', [
            'token' => $token,
            'email' => $request->string('email')->toString(),
        ]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:10', 'confirmed'],
        ]);

        $status = Password::broker()->reset($request->only('email', 'password', 'password_confirmation', 'token'), function (User $user, string $password) {
            $user->forceFill([
                'password' => Hash::make($password),
                'remember_token' => Str::random(60),
            ])->save();

            madar_audit('auth.password_reset', $user, null, null, 'Password reset using a single-use token.');
        });

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('success', __('messages.password_reset'))
            : back()->with('error', __('messages.reset_failed'));
    }

    private function needsTwoFactorSetup(User $user): bool
    {
        return $user->hasAnyRole(['Super Admin', 'Company Admin', 'Finance Officer'])
            && ! $user->two_factor_confirmed_at;
    }

    private function needsTwoFactorVerification(User $user): bool
    {
        return $user->hasAnyRole(['Super Admin', 'Company Admin', 'Finance Officer'])
            && $user->two_factor_confirmed_at;
    }
}
