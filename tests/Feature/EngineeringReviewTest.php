<?php

namespace Tests\Feature;

use App\Actions\Bookings\CreateBookingRequest;
use App\Models\Branch;
use App\Models\BookingRequest;
use App\Models\Currency;
use App\Models\ExchangeRate;
use App\Models\FlightOffer;
use App\Models\FlightSearchRequest;
use App\Models\Media;
use App\Models\Notification;
use App\Models\OtpCode;
use App\Models\Payment;
use App\Models\PaymentEvidence;
use App\Services\NotificationService;
use App\Support\Fx;
use App\Support\Money;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Tests\TestCase;

final class EngineeringReviewTest extends TestCase
{
    public function test_admin_data_scope_hides_other_branch_records_and_blocks_direct_urls(): void
    {
        $main = Branch::where('code', 'MAIN')->firstOrFail();
        $other = $this->makeBranch('REVIEW-SECOND');
        $admin = $this->makeUser(['two_factor_confirmed_at' => now()], ['Super Admin']);

        $mainBooking = $this->makeBooking(null, ['branch_id' => $main->id]);
        $otherBooking = $this->makeBooking(null, ['branch_id' => $other->id]);

        $this->actingAs($admin)
            ->withSession([
                'madar.2fa_verified_at' => now()->toIso8601String(),
                'branch_id' => $other->id,
            ])
            ->get($this->localRoute('admin.bookings.index'))
            ->assertOk()
            ->assertSee($otherBooking->booking_no)
            ->assertDontSee($mainBooking->booking_no);

        $this->actingAs($admin)
            ->withSession([
                'madar.2fa_verified_at' => now()->toIso8601String(),
                'branch_id' => $other->id,
            ])
            ->get($this->localRoute('admin.bookings.show', ['booking' => $mainBooking->id]))
            ->assertNotFound();
    }

    public function test_admin_gate_resolves_roles_after_web_middleware_sets_the_team(): void
    {
        $admin = $this->makeUser(['two_factor_confirmed_at' => now()], ['Super Admin']);

        // Simulate a fresh HTTP request where Spatie's team id is still null
        // when the web middleware group starts. The middleware must set the
        // branch team before BranchScope reads any role.
        app(\Spatie\Permission\PermissionRegistrar::class)->setPermissionsTeamId(null);
        $admin->unsetRelation('roles');

        $this->actingAs($admin)
            ->withSession(['madar.2fa_verified_at' => now()->toIso8601String()])
            ->get($this->localRoute('admin.dashboard'))
            ->assertOk();
    }

    public function test_branch_switcher_rejects_unassigned_and_inactive_branches(): void
    {
        $active = $this->makeBranch('REVIEW-ACTIVE');
        $inactive = $this->makeBranch('REVIEW-INACTIVE', false);
        $admin = $this->makeUser(['two_factor_confirmed_at' => now()], ['Super Admin']);

        $this->actingAs($admin)
            ->withSession(['madar.2fa_verified_at' => now()->toIso8601String()])
            ->post($this->localRoute('admin.branch.switch'), ['branch_id' => $active->id])
            ->assertRedirect()
            ->assertSessionHas('branch_id', $active->id);

        $this->actingAs($admin)
            ->withSession(['madar.2fa_verified_at' => now()->toIso8601String()])
            ->post($this->localRoute('admin.branch.switch'), ['branch_id' => $inactive->id])
            ->assertForbidden();

        $this->actingAs($admin)
            ->withSession(['madar.2fa_verified_at' => now()->toIso8601String()])
            ->post($this->localRoute('admin.branch.switch'), ['branch_id' => 999999])
            ->assertForbidden();
    }

    public function test_private_payment_evidence_download_requires_finance_permission_and_matching_branch(): void
    {
        Storage::fake('private');
        Storage::disk('private')->put('evidence/review-receipt.txt', 'private-evidence-content');

        $booking = $this->makeBooking(null, ['status' => 'payment_review']);
        $payment = Payment::create([
            'booking_id' => $booking->id,
            'payment_no' => madar_unique_reference('payments', 'payment_no', 'PAY', 10),
            'method_id' => $this->paymentMethod()->id,
            'currency_id' => $booking->currency_id,
            'amount' => '100.0000',
            'base_amount' => '100.0000',
            'status' => 'submitted',
        ]);
        $medium = Media::create([
            'disk' => 'private',
            'path' => 'evidence/review-receipt.txt',
            'mime' => 'text/plain',
            'size' => 23,
            'visibility' => 'private',
            'uploaded_by' => $payment->created_by,
        ]);
        PaymentEvidence::create([
            'payment_id' => $payment->id,
            'media_id' => $medium->id,
            'uploaded_at' => now(),
        ]);

        $url = $this->localRoute('admin.media.download', ['medium' => $medium->id]);
        $finance = $this->makeUser(['two_factor_confirmed_at' => now()], ['Finance Officer']);

        $this->actingAs($finance)
            ->withSession(['madar.2fa_verified_at' => now()->toIso8601String()])
            ->get($url)
            ->assertOk()
            ->assertSee('private-evidence-content');

        $agent = $this->makeUser(['two_factor_confirmed_at' => now()], ['Reservations Agent']);
        $this->actingAs($agent)
            ->withSession(['madar.2fa_verified_at' => now()->toIso8601String()])
            ->get($url)
            ->assertForbidden();

        $admin = $this->makeUser(['two_factor_confirmed_at' => now()], ['Super Admin']);
        $other = $this->makeBranch('REVIEW-MEDIA-OTHER');

        $this->actingAs($admin)
            ->withSession([
                'madar.2fa_verified_at' => now()->toIso8601String(),
                'branch_id' => $other->id,
            ])
            ->get($url)
            ->assertNotFound();
    }

    public function test_tracking_otp_counts_every_failure_and_locks_the_code(): void
    {
        $request = app(CreateBookingRequest::class)->handle([
            'contact_name' => 'OTP Review',
            'email' => 'otp.review@example.test',
            'phone' => '+967700000099',
            'service_type' => 'package',
            'service_ref_id' => null,
            'departure_id' => null,
            'travelers_count' => 1,
            'locale' => 'en',
            'consent' => true,
        ])['result'];

        $otp = OtpCode::create([
            'channel' => 'email',
            'destination' => $request->contact_snapshot['email'],
            'purpose' => 'track',
            'code_hash' => Hash::make('123456'),
            'expires_at' => now()->addMinutes(10),
        ]);

        $url = $this->localRoute('track.verify');
        $throttleKey = md5('otp'.$this->app['request']->ip().'|'.$request->public_reference);

        for ($attempt = 0; $attempt < 5; $attempt++) {
            RateLimiter::clear($throttleKey);
            $this->from($this->localRoute('track.create'))
                ->post($url, ['reference' => $request->public_reference, 'code' => '000000'])
                ->assertSessionHas('error', __('messages.invalid_otp'));
        }

        $this->assertSame(5, $otp->fresh()->attempts);

        RateLimiter::clear($throttleKey);
        $this->from($this->localRoute('track.create'))
            ->post($url, ['reference' => $request->public_reference, 'code' => '123456'])
            ->assertSessionHas('error', __('messages.too_many_attempts'));

        $this->assertSame(5, $otp->fresh()->attempts);
        $this->assertNull($otp->fresh()->used_at);
    }

    public function test_exchange_rates_are_server_resolved_dated_and_sourced(): void
    {
        $from = Currency::where('code', 'USD')->firstOrFail()->id;
        $to = Currency::where('code', 'YER')->firstOrFail()->id;

        $initial = Fx::rateFor('USD', 'YER');
        $this->assertSame('250.00000000', $initial['rate']);
        $this->assertSame('local_demo_reference', $initial['source']);

        ExchangeRate::where('from_currency_id', $from)
            ->where('to_currency_id', $to)
            ->update(['valid_to' => now()->subDay()]);

        ExchangeRate::create([
            'from_currency_id' => $from,
            'to_currency_id' => $to,
            'rate' => '260.00000000',
            'source' => 'review_sourced_rate',
            'valid_from' => now()->subHour(),
        ]);

        $resolved = Fx::rateFor('USD', 'YER');
        $this->assertSame('260.00000000', $resolved['rate']);
        $this->assertSame('review_sourced_rate', $resolved['source']);

        $snapshot = Fx::snapshotFor('USD', 'YER');
        $converted = Fx::convert(Money::make('100.00', 'USD'), $snapshot, 'YER');
        $this->assertSame('26000.00', $converted->value());

        ExchangeRate::where('from_currency_id', $from)->where('to_currency_id', $to)->delete();
        try {
            Fx::rateFor('USD', 'YER');
            $this->fail('An expired or missing exchange rate must not be used.');
        } catch (RuntimeException $exception) {
            $this->assertStringContainsString('No valid exchange rate', $exception->getMessage());
        }
    }

    public function test_quote_ignores_client_supplied_fx_values(): void
    {
        $booking = $this->makeBooking();

        $quote = app(\App\Actions\Quotes\IssueQuote::class)->handle([
            'booking_id' => $booking->id,
            'currency_code' => 'USD',
            'items' => [[
                'description' => 'Review line',
                'qty' => 1,
                'unit_price' => '10.00',
            ]],
            'fx_rate' => '1',
            'fx_source' => 'browser_supplied',
        ]);

        $this->assertSame('250.00000000', data_get($quote->fx_snapshot, 'rate'));
        $this->assertSame('local_demo_reference', data_get($quote->fx_snapshot, 'source'));
        $this->assertStringNotContainsString('browser_supplied', json_encode($quote->fx_snapshot));
    }

    public function test_refund_requester_is_derived_from_the_booking_and_payment_binding_is_checked(): void
    {
        $booking = $this->makeBooking(null, ['status' => 'confirmed', 'payment_status' => 'verified']);
        $payment = Payment::create([
            'booking_id' => $booking->id,
            'payment_no' => madar_unique_reference('payments', 'payment_no', 'PAY', 10),
            'method_id' => $this->paymentMethod()->id,
            'currency_id' => $booking->currency_id,
            'amount' => '100.0000',
            'base_amount' => '100.0000',
            'status' => 'verified',
            'received_at' => now(),
        ]);

        $otherBooking = $this->makeBooking(null, ['status' => 'confirmed', 'payment_status' => 'verified']);

        try {
            app(\App\Actions\Payments\ProcessRefund::class)->handle([
                'payment_id' => $payment->id,
                'booking_id' => $otherBooking->id,
                'amount' => '10.00',
                'reason' => 'Cross-booking attempt',
            ]);
            $this->fail('A payment must not be refunded through a different booking.');
        } catch (RuntimeException $exception) {
            $this->assertStringContainsString('does not belong', $exception->getMessage());
        }

        $refund = app(\App\Actions\Payments\ProcessRefund::class)->handle([
            'payment_id' => $payment->id,
            'booking_id' => $booking->id,
            'amount' => '10.00',
            'reason' => 'Legitimate review refund',
            'requested_by' => 999999,
        ]);

        $this->assertNull($refund->requested_by);
        $this->assertNull($refund->fresh()->requested_by);
    }

    public function test_external_notification_delivery_is_honestly_marked_skipped(): void
    {
        $notification = Notification::create([
            'event_key' => 'booking.request_received',
            'recipient_type' => 'user',
            'recipient_id' => $this->makeUser()->id,
            'locale' => 'en',
            'title' => 'Review notification',
            'body' => 'Review body',
        ]);

        $delivery = app(NotificationService::class)->queueNotification($notification, 'email');

        $this->assertSame('skipped', $delivery->fresh()->status);
        $this->assertSame('provider_not_configured', $delivery->fresh()->redacted_error);
        $this->assertNull($delivery->fresh()->sent_at);
    }

    public function test_demo_flight_offers_cannot_be_attached_to_booking_requests(): void
    {
        $search = FlightSearchRequest::create([
            'trip_type' => 'one_way',
            'origin' => 'SANA',
            'destination' => 'ADE',
            'departure_date' => now()->addDays(10)->toDateString(),
            'passenger_mix' => ['adults' => 1],
        ]);
        $offer = FlightOffer::create([
            'search_request_id' => $search->id,
            'currency_id' => Currency::where('code', 'YER')->firstOrFail()->id,
            'price' => '100000.0000',
            'queried_at' => now(),
            'snapshot_redacted' => ['demo' => true],
            'status' => 'quoted',
        ]);

        $this->post($this->localRoute('booking.store'), [
            'service_type' => 'flight',
            'service_ref_id' => $offer->id,
            'travelers_count' => 1,
            'contact_name' => 'Demo Flight Reviewer',
            'email' => 'demo.flight@example.test',
            'phone' => '+967700000098',
            'locale' => 'en',
            'consent' => '1',
        ])->assertSessionHasErrors('service_ref_id');

        $this->assertSame(0, BookingRequest::count());
    }

    private function makeBranch(string $code, bool $active = true): Branch
    {
        return Branch::create([
            'name' => $code,
            'name_ar' => $code,
            'code' => $code,
            'timezone' => 'Asia/Aden',
            'locale' => 'en',
            'base_currency_id' => Currency::where('code', 'YER')->firstOrFail()->id,
            'is_active' => $active,
        ]);
    }
}
