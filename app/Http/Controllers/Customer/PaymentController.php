<?php

namespace App\Http\Controllers\Customer;

use App\Actions\Payments\SubmitPaymentEvidence;
use App\Http\Controllers\Controller;
use App\Http\Requests\SubmitEvidenceRequest;
use App\Models\Booking;
use App\Models\PaymentMethod;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

final class PaymentController extends Controller
{
    public function __construct(private readonly SubmitPaymentEvidence $submitEvidence) {}

    public function create(Request $request, Booking $booking)
    {
        abort_unless($booking->customer?->user_id === auth()->id(), 403, __('messages.forbidden'));
        abort_unless(in_array($booking->status, ['awaiting_payment', 'payment_review', 'quote_accepted', 'quote_sent'], true), 403, __('messages.payment_not_available'));

        $quote = $booking->quotes()->where('status', 'accepted')->latest('version')->first();
        $amount = $quote?->deposit ?: $booking->total;

        if (! $request->session()->has('madar.payment_idempotency_key')) {
            $request->session()->put('madar.payment_idempotency_key', Str::uuid()->toString());
        }

        return view('customer.payments.create', [
            'booking' => $booking,
            'paymentMethods' => PaymentMethod::where('is_active', true)->with('currency')->get(),
            'amount' => $amount,
            'idempotencyKey' => $request->session()->get('madar.payment_idempotency_key'),
        ]);
    }

    public function store(SubmitEvidenceRequest $request, Booking $booking)
    {
        abort_unless($booking->customer?->user_id === auth()->id(), 403, __('messages.forbidden'));

        $data = $request->validated();
        $data['booking_id'] = $booking->id;
        $data['idempotency_key'] ??= $request->session()->get('madar.payment_idempotency_key');

        try {
            $this->submitEvidence->handle($data, $request->file('evidence'));
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        $request->session()->forget('madar.payment_idempotency_key');

        return redirect()->route('customer.bookings.show', $booking)
            ->with('success', __('messages.evidence_submitted'));
    }
}
