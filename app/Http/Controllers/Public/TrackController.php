<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Mail\TrackingOtpMail;
use App\Models\BookingRequest;
use App\Models\OtpCode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;

final class TrackController extends Controller
{
    public function create()
    {
        return view('public.track.create', [
            'reference' => request('reference', ''),
            'devCode' => null,
        ]);
    }

    public function send(Request $request)
    {
        $data = $request->validate([
            'reference' => ['required', 'string', 'max:32'],
            'channel' => ['required', 'in:email,phone'],
        ]);

        $key = 'otp|'.$request->ip().'|'.$data['reference'];
        if (RateLimiter::tooManyAttempts($key, 3)) {
            return back()->with('error', __('messages.too_many_attempts'));
        }
        RateLimiter::hit($key, 600);

        $bookingRequest = BookingRequest::where('public_reference', strtoupper($data['reference']))->first();
        if (! $bookingRequest) {
            // Generic response prevents reference enumeration.
            return back()->with('success', __('messages.otp_sent_if_found'));
        }

        $snapshot = $bookingRequest->contact_snapshot ?? [];
        $destination = $data['channel'] === 'email' ? ($snapshot['email'] ?? null) : ($snapshot['phone'] ?? null);

        if (! $destination) {
            return back()->with('success', __('messages.otp_sent_if_found'));
        }

        $code = (string) random_int(100000, 999999);

        // Only the newest code for a destination should remain valid.
        OtpCode::where('purpose', 'track')
            ->where('channel', $data['channel'])
            ->where('destination', $destination)
            ->whereNull('used_at')
            ->update(['used_at' => now()]);

        $otp = OtpCode::create([
            'channel' => $data['channel'],
            'destination' => $destination,
            'purpose' => 'track',
            'code_hash' => Hash::make($code),
            'expires_at' => now()->addMinutes(10),
        ]);

        $request->session()->put('madar.otp_channel.'.$bookingRequest->public_reference, $data['channel']);

        $delivery = $data['channel'] === 'phone' ? 'provider_not_configured' : 'sent';
        if ($data['channel'] === 'email') {
            try {
                Mail::to($destination)->send(
                    new TrackingOtpMail($code, $bookingRequest->public_reference, app()->getLocale())
                );
            } catch (\Throwable $e) {
                report($e);
                $delivery = 'failed';
                $otp->delete();
            }
        }

        // Never write the plaintext code to the log.
        Log::info('MADAR tracking OTP dispatched', [
            'reference' => $bookingRequest->public_reference,
            'channel' => $data['channel'],
            'delivery' => $delivery,
            'correlation' => madar_correlation(),
        ]);

        if ($delivery === 'failed') {
            return back()->with('error', __('messages.track.otp_mail_failed'))
                ->with('reference', strtoupper($data['reference']));
        }

        return back()->with('success', __('messages.otp_sent_if_found'))
            ->with('reference', strtoupper($data['reference']))
            ->with('devCode', app()->environment('local') ? $code : null);
    }

    public function verify(Request $request)
    {
        $data = $request->validate([
            'reference' => ['required', 'string', 'max:32'],
            'code' => ['required', 'string', 'size:6', 'regex:/^[0-9]{6}$/'],
        ]);

        $reference = strtoupper($data['reference']);
        $verifyKey = 'otp_verify|'.$request->ip().'|'.$reference;
        if (RateLimiter::tooManyAttempts($verifyKey, 10)) {
            return back()->with('error', __('messages.too_many_attempts'));
        }
        RateLimiter::hit($verifyKey, 600);

        $bookingRequest = BookingRequest::where('public_reference', $reference)->first();
        if (! $bookingRequest) {
            return back()->with('error', __('messages.invalid_otp'));
        }
        $snapshot = $bookingRequest->contact_snapshot ?? [];
        $channel = $request->session()->get(
            'madar.otp_channel.'.$bookingRequest->public_reference,
            isset($snapshot['email']) ? 'email' : 'phone'
        );
        $destination = $channel === 'phone' ? ($snapshot['phone'] ?? null) : ($snapshot['email'] ?? null);

        $otp = DB::transaction(fn () => OtpCode::where('purpose', 'track')
            ->where('channel', $channel)
            ->where('destination', $destination)
            ->whereNull('used_at')
            ->where('expires_at', '>', now())
            ->latest('id')
            ->lockForUpdate()
            ->first());

        if (! $otp) {
            return back()->with('error', __('messages.invalid_otp'));
        }

        // Lockout is checked before verification and every wrong code counts,
        // otherwise unlimited guessing would remain possible.
        if ($otp->attempts >= 5) {
            return back()->with('error', __('messages.too_many_attempts'));
        }

        if (! Hash::check($data['code'], $otp->code_hash)) {
            $otp->increment('attempts');

            return back()->with('error', __('messages.invalid_otp'));
        }

        $otp->update(['used_at' => now()]);
        RateLimiter::clear($verifyKey);
        $request->session()->put('madar.tracked.'.$bookingRequest->public_reference, now()->toIso8601String());

        return redirect()->route('track.show', $bookingRequest->public_reference);
    }

    public function show(Request $request, string $reference)
    {
        $reference = strtoupper($reference);

        abort_unless($request->session()->has('madar.tracked.'.$reference), 403, __('messages.forbidden'));

        $bookingRequest = BookingRequest::with(['booking'])
            ->where('public_reference', $reference)
            ->firstOrFail();

        return view('public.track.show', ['request' => $bookingRequest]);
    }
}
