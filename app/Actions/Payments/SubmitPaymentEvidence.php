<?php

namespace App\Actions\Payments;

use App\Models\Booking;
use App\Models\Media;
use App\Models\Payment;
use App\Services\NotificationService;
use App\Support\Fx;
use App\Support\Idempotency;
use App\Support\Money;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

final class SubmitPaymentEvidence
{
    public function __construct(private readonly NotificationService $notifications) {}

    public function handle(array $data, UploadedFile $evidence): array
    {
        $key = isset($data['idempotency_key']) ? Idempotency::assertKey($data['idempotency_key']) : null;

        return Idempotency::run('payment_evidence', $key, function () use ($data, $evidence, $key) {
            $allowed = ['jpg', 'jpeg', 'png', 'webp', 'pdf'];
            $extension = strtolower($evidence->getClientOriginalExtension());

            if (! in_array($extension, $allowed, true) || ! in_array($evidence->getMimeType(), [
                'image/jpeg', 'image/png', 'image/webp', 'application/pdf',
            ], true)) {
                throw new RuntimeException('Unsupported evidence file type.');
            }

            if ($evidence->getSize() > 8 * 1024 * 1024) {
                throw new RuntimeException('Evidence file is too large (maximum 8 MB).');
            }

            return DB::transaction(function () use ($data, $evidence, $extension, $key) {
                $booking = Booking::whereKey($data['booking_id'])->lockForUpdate()->firstOrFail();

                if (! in_array($booking->status, ['awaiting_payment', 'payment_review', 'quote_accepted'], true)) {
                    throw new RuntimeException('This booking is not awaiting payment.');
                }

                $currency = $booking->currency;
                $baseCode = (string) config('madar.base_currency');
                $amount = Money::make((string) $data['amount'], $currency->code);

                if ($amount->isNegative() || $amount->isZero()) {
                    throw new RuntimeException('Payment amount must be greater than zero.');
                }

                $fxSnapshot = $booking->fx_snapshot;
                if (! Fx::rateFromSnapshot($fxSnapshot, $currency->code, $baseCode)) {
                    $fxSnapshot = Fx::snapshotFor($currency->code, $baseCode);
                }
                $baseAmount = Fx::convert($amount, $fxSnapshot, $baseCode, true);

                $path = $evidence->storeAs(
                    'payment-evidence/'.now()->format('Y/m'),
                    Str::random(48).'.'.$extension,
                    ['disk' => 'private', 'visibility' => 'private']
                );

                $media = Media::create([
                    'disk' => 'private',
                    'path' => $path,
                    'mime' => $evidence->getMimeType(),
                    'size' => $evidence->getSize(),
                    'visibility' => 'private',
                    'alt_text' => 'Payment evidence for booking '.$booking->booking_no,
                    'uploaded_by' => auth()->id(),
                ]);

                $payment = Payment::create([
                    'booking_id' => $booking->id,
                    'payment_no' => madar_unique_reference('payments', 'payment_no', 'PAY', 10),
                    'method_id' => $data['payment_method_id'],
                    'currency_id' => $currency->id,
                    'amount' => $amount->value(),
                    'base_amount' => $baseAmount->value(),
                    'fx_snapshot' => $fxSnapshot,
                    'status' => 'submitted',
                    'idempotency_key' => $key,
                    'received_at' => now(),
                    'created_by' => auth()->id(),
                ]);

                $payment->evidence()->create([
                    'media_id' => $media->id,
                    'uploaded_by' => auth()->id(),
                    'uploaded_at' => now(),
                ]);

                $booking->update(['payment_status' => 'under_review', 'status' => 'payment_review']);
                $booking->addStatus('payment_review', 'Payment evidence submitted; awaiting finance review');

                madar_audit('payment.evidence_submitted', $payment, null, [
                    'payment_no' => $payment->payment_no,
                    'amount' => $payment->amount,
                    'currency' => $currency->code,
                    'media_id' => $media->id,
                ], 'Uploading evidence does NOT verify a payment.');

                $this->notifications->notifyRole('Finance Officer', 'payment.submitted', [
                    'reference' => $booking->booking_no,
                    'payment' => $payment->payment_no,
                ], route('admin.payments.show', [
                    'locale' => app()->getLocale(),
                    'payment' => $payment,
                ]));

                return ['payment' => $payment, 'media' => $media, 'created' => true];
            });
        });
    }
}
