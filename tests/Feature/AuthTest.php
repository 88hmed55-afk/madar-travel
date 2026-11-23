<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword as ResetPasswordNotification;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Route;
use PragmaRX\Google2FA\Google2FA;
use Tests\TestCase;

final class AuthTest extends TestCase
{
    public function test_registration_creates_a_customer_account_and_marks_email_verified(): void
    {
        $this->scopePermissionsToBranch();

        $this->post($this->localRoute('register.store'), [
            'name' => 'New Customer',
            'email' => 'new.customer@example.test',
            'phone' => '+967700000001',
            'password' => static::TEST_PASSWORD,
            'password_confirmation' => static::TEST_PASSWORD,
            'consent' => '1',
        ])->assertRedirect($this->localRoute('customer.dashboard'));

        $user = User::where('email', 'new.customer@example.test')->firstOrFail();

        $this->assertDatabaseHas('customers', ['user_id' => $user->id, 'email' => $user->email]);
        $this->assertNotNull($user->email_verified_at);
        $this->assertTrue($user->hasVerifiedEmail());
        $this->assertTrue($user->fresh()->hasRole('Customer'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_registration_validation_rejects_duplicate_email_and_weak_password(): void
    {
        $existing = $this->makeUser();

        $this->post($this->localRoute('register.store'), [
            'name' => 'Duplicate',
            'email' => $existing->email,
            'password' => static::TEST_PASSWORD,
            'password_confirmation' => static::TEST_PASSWORD,
            'consent' => '1',
        ])->assertSessionHasErrors(['email']);

        $this->post($this->localRoute('register.store'), [
            'name' => 'Weak Password',
            'email' => 'weak.password@example.test',
            'password' => 'short',
            'password_confirmation' => 'short',
            'consent' => '1',
        ])->assertSessionHasErrors(['password']);

        $this->assertGuest();
    }

    public function test_login_authenticates_and_rotates_the_session_id(): void
    {
        $user = $this->makeUser();

        $session = $this->app['session']->driver();
        $session->put('pre_login_marker', 'present');
        $before = $session->getId();

        $this->post($this->localRoute('login.store'), [
            'email' => $user->email,
            'password' => static::TEST_PASSWORD,
        ])->assertRedirect($this->localRoute('customer.dashboard'));

        $this->assertNotSame($before, $session->getId());
        $this->assertAuthenticatedAs($user);
        $this->assertNotNull($user->fresh()->last_login_at);
        $this->assertDatabaseHas('activity_logs', ['action' => 'auth.login', 'subject_id' => $user->id]);
    }

    public function test_login_errors_are_generic_for_unknown_email_and_wrong_password(): void
    {
        $user = $this->makeUser();
        app()->setLocale('en');
        $generic = __('messages.invalid_credentials');

        $this->from('/login')->post($this->localRoute('login.store'), [
            'email' => 'unknown.account@example.test',
            'password' => 'a-wrong-passphrase',
        ])->assertSessionHas('error', $generic);

        $this->from('/login')->post($this->localRoute('login.store'), [
            'email' => $user->email,
            'password' => 'a-wrong-passphrase',
        ])->assertSessionHas('error', $generic);

        $this->assertGuest();
    }

    public function test_logout_invalidates_the_session(): void
    {
        $user = $this->makeUser();

        $this->actingAs($user)
            ->post($this->localRoute('logout'))
            ->assertRedirect($this->localRoute('home'));

        $this->assertGuest();
    }

    public function test_password_reset_uses_a_single_use_token_and_never_discloses_account_existence(): void
    {
        Notification::fake();
        $user = $this->makeUser();

        $this->from('/forgot-password')->post($this->localRoute('password.email'), [
            'email' => $user->email,
        ])->assertSessionHas('success');

        $this->from('/forgot-password')->post($this->localRoute('password.email'), [
            'email' => 'no.such.account@example.test',
        ])->assertSessionHas('success');

        Notification::assertSentTo($user, ResetPasswordNotification::class);

        $token = Password::broker()->createToken($user);
        $newPassword = 'reset-passphrase-9Kx2!';

        $this->post($this->localRoute('password.store'), [
            'token' => $token,
            'email' => $user->email,
            'password' => $newPassword,
            'password_confirmation' => $newPassword,
        ])->assertRedirect($this->localRoute('login'));

        $this->assertTrue(Hash::check($newPassword, $user->fresh()->password));
        $this->assertFalse(Hash::check(static::TEST_PASSWORD, $user->fresh()->password));
        $this->assertDatabaseHas('activity_logs', ['action' => 'auth.password_reset', 'subject_id' => $user->id]);

        // The same token cannot be used twice.
        $this->from('/reset-password/'.$token)->post($this->localRoute('password.store'), [
            'token' => $token,
            'email' => $user->email,
            'password' => static::TEST_PASSWORD,
            'password_confirmation' => static::TEST_PASSWORD,
        ])->assertSessionHas('error');
    }

    public function test_email_verification_middleware_is_applied_to_the_customer_area(): void
    {
        $middleware = Route::getRoutes()->getByName('customer.dashboard')?->gatherMiddleware() ?? [];

        $this->assertContains('auth', $middleware);
        $this->assertContains('verified:customer.dashboard', $middleware);

        // Registration issues an already-verified account, so no verification
        // challenge route is required for the customer workflow.
        $this->post($this->localRoute('register.store'), [
            'name' => 'Verified Customer',
            'email' => 'verified.customer@example.test',
            'password' => static::TEST_PASSWORD,
            'password_confirmation' => static::TEST_PASSWORD,
            'consent' => '1',
        ])->assertRedirect($this->localRoute('customer.dashboard'));

        $this->assertTrue(User::where('email', 'verified.customer@example.test')->firstOrFail()->hasVerifiedEmail());
    }

    public function test_two_factor_setup_and_enable_requires_a_valid_totp_and_issues_recovery_codes(): void
    {
        $admin = $this->makeUser([], ['Super Admin']);
        $google2fa = app(Google2FA::class);

        $this->actingAs($admin)
            ->get($this->localRoute('2fa.setup'))
            ->assertOk()
            ->assertSee((string) $admin->fresh()->two_factor_secret);

        $secret = (string) $admin->fresh()->two_factor_secret;
        $validCode = $google2fa->getCurrentOtp($secret);
        $wrongCode = str_pad((string) (((int) $validCode + 1) % 1_000_000), 6, '0', STR_PAD_LEFT);

        $this->post($this->localRoute('2fa.enable'), ['code' => $wrongCode])
            ->assertSessionHas('error', __('messages.invalid_otp'));

        $this->assertNull($admin->fresh()->two_factor_confirmed_at);
        $this->assertNull($admin->fresh()->two_factor_recovery_codes);

        $response = $this->post($this->localRoute('2fa.enable'), ['code' => $validCode])
            ->assertRedirect($this->localRoute('admin.dashboard'))
            ->assertSessionHas('recoveryCodes', fn ($codes) => is_array($codes) && count($codes) === 8);

        $this->assertNotNull($admin->fresh()->two_factor_confirmed_at);
        $this->assertCount(8, $admin->fresh()->two_factor_recovery_codes);
        $this->assertNotNull(session('madar.2fa_verified_at'));
        $this->assertDatabaseHas('activity_logs', [
            'action' => 'auth.2fa_enabled',
            'subject_id' => $admin->id,
        ]);

        $codes = session('recoveryCodes');
        $this->assertIsArray($codes);
        $response->assertSessionHas('success');
    }

    public function test_local_two_factor_page_shows_the_current_code(): void
    {
        $google2fa = app(Google2FA::class);
        $secret = $google2fa->generateSecretKey(32);
        $admin = $this->makeUser([
            'two_factor_secret' => $secret,
            'two_factor_confirmed_at' => now(),
        ], ['Super Admin']);

        $this->actingAs($admin)
            ->get($this->localRoute('2fa.verify'))
            ->assertOk()
            ->assertSee($google2fa->getCurrentOtp($secret));
    }

    public function test_two_factor_verification_accepts_totp_and_single_use_recovery_codes(): void
    {
        $google2fa = app(Google2FA::class);
        $secret = $google2fa->generateSecretKey(32);
        $recoveryCode = 'ABCD-EFGH-IJKL';
        $admin = $this->makeUser([
            'two_factor_secret' => $secret,
            'two_factor_confirmed_at' => now(),
            'two_factor_recovery_codes' => [Hash::make($recoveryCode)],
        ], ['Super Admin']);

        $this->actingAs($admin)
            ->get($this->localRoute('2fa.verify'))
            ->assertOk();

        $this->post($this->localRoute('2fa.verify.post'), [
            'code' => $google2fa->getCurrentOtp($secret),
        ])->assertRedirect($this->localRoute('admin.dashboard'));

        $this->assertNotNull(session('madar.2fa_verified_at'));
        $this->assertSame(1, \App\Models\ActivityLog::where('action', 'auth.2fa_verified')->count());

        $this->app['session']->driver()->forget('madar.2fa_verified_at');

        $this->post($this->localRoute('2fa.verify.post'), [
            'recovery_code' => strtolower($recoveryCode),
        ])->assertRedirect($this->localRoute('admin.dashboard'));

        $this->assertNotNull(session('madar.2fa_verified_at'));
        $this->assertSame([], $admin->fresh()->two_factor_recovery_codes);
        $this->assertSame(2, \App\Models\ActivityLog::where('action', 'auth.2fa_verified')->count());

        $this->app['session']->driver()->forget('madar.2fa_verified_at');

        $this->post($this->localRoute('2fa.verify.post'), [
            'recovery_code' => $recoveryCode,
        ])->assertSessionHas('error', __('messages.invalid_otp'));

        $this->assertNull(session('madar.2fa_verified_at'));
        $this->assertSame(2, \App\Models\ActivityLog::where('action', 'auth.2fa_verified')->count());
    }
}
