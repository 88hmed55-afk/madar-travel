<?php

namespace Tests\Feature;

use App\Mail\TrackingOtpMail;
use App\Models\BookingRequest;
use App\Models\OtpCode;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

final class TrackingTest extends TestCase
{
    public function test_sends_verification_code_by_email_and_allows_tracking(): void
    {
        Mail::fake();

        $reference = 'REQ-TRACK0001';
        BookingRequest::create([
            'public_reference' => $reference,
            'service_type' => 'package',
            'status' => 'new_request',
            'contact_snapshot' => [
                'name' => 'Tracking Customer',
                'email' => 'track.customer@example.test',
                'phone' => '+967700000099',
            ],
        ]);

        $this->post($this->localRoute('track.send'), [
            'reference' => strtolower($reference),
            'channel' => 'email',
        ])->assertSessionHas('success');

        $code = null;
        Mail::assertSent(TrackingOtpMail::class, function (TrackingOtpMail $mail) use (&$code, $reference) {
            $code = $mail->code;

            return $mail->hasTo('track.customer@example.test')
                && $mail->reference === $reference;
        });

        $this->assertMatchesRegularExpression('/^\d{6}$/', (string) $code);
        $this->assertSame(1, OtpCode::where('destination', 'track.customer@example.test')
            ->whereNull('used_at')
            ->count());

        $this->post($this->localRoute('track.verify'), [
            'reference' => $reference,
            'code' => $code,
        ])->assertRedirectContains('/track/'.$reference);

        $this->get($this->localRoute('track.show', ['reference' => strtolower($reference)]))
            ->assertOk();
    }

    public function test_whatsapp_channel_generates_a_prefilled_link_and_verifies(): void
    {
        config([
            'services.whatsapp.access_token' => null,
            'services.whatsapp.phone_number_id' => null,
        ]);

        $reference = 'REQ-WHATS0001';
        BookingRequest::create([
            'public_reference' => $reference,
            'service_type' => 'package',
            'status' => 'new_request',
            'contact_snapshot' => [
                'name' => 'WhatsApp Customer',
                'email' => 'whatsapp.customer@example.test',
                'phone' => '+967700000088',
            ],
        ]);

        $this->post($this->localRoute('track.send'), [
            'reference' => $reference,
            'channel' => 'whatsapp',
        ])->assertSessionHas('success');

        $link = (string) session('whatsappLink');
        $this->assertStringContainsString('https://wa.me/967700000088', $link);

        parse_str((string) parse_url($link, PHP_URL_QUERY), $query);
        $this->assertMatchesRegularExpression('/\b\d{6}\b/', (string) ($query['text'] ?? ''));
        preg_match('/\b(\d{6})\b/', (string) ($query['text'] ?? ''), $matches);

        $this->post($this->localRoute('track.verify'), [
            'reference' => $reference,
            'code' => $matches[1],
        ])->assertRedirectContains('/track/'.$reference);

        $this->assertSame(1, OtpCode::where('destination', '+967700000088')
            ->whereNotNull('used_at')
            ->count());
    }
}
