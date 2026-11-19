<?php

namespace Tests\Feature;

use App\Http\Middleware\EnsureAdminAccess;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\User;
use App\Policies\ResourcePolicy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\Response;
use Tests\TestCase;

final class RbacTest extends TestCase
{
    public function test_access_admin_gate_grants_staff_roles_and_denies_customers(): void
    {
        $this->scopePermissionsToBranch();

        $customer = $this->makeUser([], ['Customer']);
        $agent = $this->makeUser([], ['Reservations Agent']);
        $finance = $this->makeUser([], ['Finance Officer']);

        $this->assertFalse(Gate::forUser($customer)->allows('access.admin'));
        $this->assertTrue(Gate::forUser($agent)->allows('access.admin'));
        $this->assertTrue(Gate::forUser($finance)->allows('access.admin'));
    }

    public function test_privileged_roles_must_verify_two_factor_before_entering_admin_area(): void
    {
        $finance = $this->makeUser(['two_factor_confirmed_at' => now()], ['Finance Officer']);

        $this->actingAs($finance)
            ->get($this->localRoute('admin.payments.index'))
            ->assertRedirect($this->localRoute('2fa.verify'));
    }

    public function test_non_privileged_staff_is_not_redirected_for_two_factor(): void
    {
        $this->scopePermissionsToBranch();
        $agent = $this->makeUser(['two_factor_confirmed_at' => now()], ['Reservations Agent']);

        $request = Request::create('/admin/requests');
        $request->setUserResolver(fn () => $agent);
        $request->setLaravelSession($this->app['session']->driver());

        $response = (new EnsureAdminAccess())->handle($request, fn () => new Response('allowed', 200));

        $this->assertSame(200, $response->getStatusCode());
    }

    public function test_inactive_privileged_user_is_logged_out_by_admin_middleware(): void
    {
        $this->scopePermissionsToBranch();
        $inactive = $this->makeUser(['status' => 'inactive'], ['Super Admin']);

        $request = Request::create('/admin/dashboard');
        $request->setUserResolver(fn () => $inactive);
        $request->setLaravelSession($this->app['session']->driver());

        $response = (new EnsureAdminAccess())->handle($request, fn () => new Response('allowed', 200));

        $this->assertSame(302, $response->getStatusCode());
        $this->assertStringContainsString('/login', $response->headers->get('Location'));
    }

    public function test_customer_is_denied_access_to_admin_resources_by_the_policy(): void
    {
        $this->scopePermissionsToBranch();
        $customer = $this->makeUser([], ['Customer']);
        $booking = $this->makeBooking();

        $this->assertFalse(Gate::forUser($customer)->allows('viewAny', [Booking::class, Booking::class]));
        $this->assertFalse(Gate::forUser($customer)->allows('create', [Booking::class, Booking::class]));
        $this->assertFalse(Gate::forUser($customer)->allows('view', $booking));

        $payment = Payment::create([
            'booking_id' => $booking->id,
            'payment_no' => madar_unique_reference('payments', 'payment_no', 'PAY', 10),
            'currency_id' => $booking->currency_id,
            'amount' => '100.0000',
            'base_amount' => '100.0000',
            'status' => 'submitted',
        ]);

        $this->assertFalse(Gate::forUser($customer)->allows('view', $payment));
    }

    public function test_finance_and_content_roles_have_distinct_resource_permissions(): void
    {
        $this->scopePermissionsToBranch();
        $finance = $this->makeUser([], ['Finance Officer']);
        $editor = $this->makeUser([], ['Content Editor']);
        $payment = Payment::create([
            'booking_id' => $this->makeBooking()->id,
            'payment_no' => madar_unique_reference('payments', 'payment_no', 'PAY', 10),
            'currency_id' => \App\Models\Currency::where('code', 'YER')->value('id'),
            'amount' => '100.0000',
            'base_amount' => '100.0000',
            'status' => 'submitted',
        ]);

        $this->assertTrue(Gate::forUser($finance)->allows('view', $payment));
        $this->assertFalse(Gate::forUser($editor)->allows('view', $payment));
        $this->assertTrue(Gate::forUser($editor)->allows('viewAny', [\App\Models\Page::class, \App\Models\Page::class]));
    }

    public function test_super_admin_bypasses_the_resource_policy_but_inactive_users_do_not(): void
    {
        $this->scopePermissionsToBranch();
        $admin = $this->makeUser([], ['Super Admin']);
        $inactive = $this->makeUser(['status' => 'inactive'], ['Super Admin']);
        $booking = $this->makeBooking();

        $this->assertTrue(Gate::forUser($admin)->allows('viewAny', [Booking::class, Booking::class]));
        $this->assertTrue(Gate::forUser($admin)->allows('view', $booking));
        $this->assertTrue(Gate::forUser($admin)->allows('approve', $booking));
        $this->assertFalse(Gate::forUser($inactive)->allows('viewAny', [Booking::class, Booking::class]));

        // before() is applied by the Gate, not by calling the policy method directly.
        $policy = new ResourcePolicy();
        $this->assertTrue($policy->before($admin, 'viewAny'));
        $this->assertFalse($policy->before($inactive, 'viewAny'));
    }

    public function test_financial_records_are_append_only_for_non_super_users(): void
    {
        $this->scopePermissionsToBranch();
        $agent = $this->makeUser([], ['Reservations Agent']);
        $booking = $this->makeBooking();

        $response = Gate::forUser($agent)->inspect('delete', $booking);

        $this->assertTrue($response->denied());
        $this->assertStringContainsString('append-only', (string) $response->message());
    }
}
