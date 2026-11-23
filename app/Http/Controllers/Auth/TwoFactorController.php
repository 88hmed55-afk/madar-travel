<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use PragmaRX\Google2FA\Google2FA;

final class TwoFactorController extends Controller
{
    public function __construct(private readonly Google2FA $google2fa) {}

    public function showSetup(Request $request)
    {
        $user = $request->user();
        abort_unless($user, 403);

        if (! $user->two_factor_secret) {
            $user->forceFill(['two_factor_secret' => $this->google2fa->generateSecretKey(32)])->save();
        }

        // The model cast decrypts the secret on access.
        $secret = (string) $user->two_factor_secret;

        return view('auth.two-factor.setup', [
            'secret' => $secret,
            'qrUrl' => $this->google2fa->getQRCodeUrl(
                config('app.name', 'MADAR'),
                $user->email,
                $secret
            ),
        ]);
    }

    public function enable(Request $request)
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'size:6', 'regex:/^[0-9]{6}$/'],
        ]);

        $user = $request->user();
        abort_unless($user?->two_factor_secret, 403);

        if (! $this->google2fa->verifyKey((string) $user->two_factor_secret, $data['code'])) {
            return back()->with('error', __('messages.invalid_otp'));
        }

        $codes = collect(range(1, 8))->map(fn () => Str::upper(Str::random(4).'-'.Str::random(4).'-'.Str::random(4)))->all();

        $user->forceFill([
            'two_factor_confirmed_at' => now(),
            'two_factor_recovery_codes' => collect($codes)->map(fn ($code) => Hash::make($code))->all(),
        ])->save();

        $request->session()->put('madar.2fa_verified_at', now()->toIso8601String());
        madar_audit('auth.2fa_enabled', $user, null, null, 'TOTP authenticator confirmed.');

        return redirect()->route('admin.dashboard')->with('success', __('messages.two_factor_enabled'))->with('recoveryCodes', $codes);
    }

    public function showVerify(Request $request)
    {
        // On the local demo site there is no authenticator app or mail relay,
        // so surface the current code directly instead of making the owner
        // hunt for it. Production never exposes it.
        $code = null;
        if (app()->environment('local', 'testing') && $request->user()?->two_factor_secret) {
            $code = $this->google2fa->getCurrentOtp((string) $request->user()->two_factor_secret);
        }

        return view('auth.two-factor.verify', ['currentCode' => $code]);
    }

    public function verify(Request $request)
    {
        $data = $request->validate([
            'code' => ['nullable', 'string', 'size:6', 'regex:/^[0-9]{6}$/', 'required_without:recovery_code'],
            'recovery_code' => ['nullable', 'string', 'required_without:code'],
        ]);

        $key = '2fa|'.$request->ip().'|'.$request->user()->id;
        if (RateLimiter::tooManyAttempts($key, 5)) {
            return back()->with('error', __('messages.too_many_attempts'));
        }

        $user = $request->user();
        $verified = false;

        if (! empty($data['code']) && $user->two_factor_secret) {
            $verified = $this->google2fa->verifyKey((string) $user->two_factor_secret, $data['code']);
        }

        if (! $verified && ! empty($data['recovery_code']) && is_array($user->two_factor_recovery_codes)) {
            $remaining = [];
            foreach ($user->two_factor_recovery_codes as $hashed) {
                if (! $verified && Hash::check(Str::upper($data['recovery_code']), $hashed)) {
                    $verified = true;
                    continue;
                }
                $remaining[] = $hashed;
            }
            if ($verified) {
                $user->forceFill(['two_factor_recovery_codes' => $remaining])->save();
            }
        }

        if (! $verified) {
            RateLimiter::hit($key, 60);

            return back()->with('error', __('messages.invalid_otp'));
        }

        RateLimiter::clear($key);
        $request->session()->put('madar.2fa_verified_at', now()->toIso8601String());
        madar_audit('auth.2fa_verified', $user, null, null, 'Second factor verified for privileged session.');

        return redirect()->intended(route('admin.dashboard'));
    }

    public function disable(Request $request)
    {
        $data = $request->validate([
            'password' => ['required', 'string'],
            'code' => ['required', 'string', 'size:6', 'regex:/^[0-9]{6}$/'],
        ]);

        $user = $request->user();

        if (! Hash::check($data['password'], $user->password)
            || ! $this->google2fa->verifyKey((string) $user->two_factor_secret, $data['code'])) {
            return back()->with('error', __('messages.invalid_credentials'));
        }

        $user->forceFill([
            'two_factor_secret' => null,
            'two_factor_recovery_codes' => null,
            'two_factor_confirmed_at' => null,
        ])->save();

        $request->session()->forget('madar.2fa_verified_at');
        madar_audit('auth.2fa_disabled', $user, null, null, 'Second factor removed after password and OTP verification.');

        return redirect()->route('admin.settings.index')->with('success', __('messages.saved'));
    }
}
