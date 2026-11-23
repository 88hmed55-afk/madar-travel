<?php

/**
 * MADAR typography QA — prepares authenticated sessions for dashboard audits.
 * Run with: php scripts/typography-qa-login.php
 *
 * Creates deterministic QA users (or resets their passwords), then logs in
 * through the real HTTP login flow and writes curl cookie jars used by
 * scripts/typography-auth-audit.mjs.
 */

require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Branch;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use PragmaRX\Google2FA\Google2FA;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

$base = 'http://127.0.0.1:8000';
$cookieAdmin = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'madar-typography-admin.cookies.txt';
$cookieCustomer = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'madar-typography-customer.cookies.txt';
$password = 'TypoQA!2026';
$secret = 'JBSWY3DPEHPK3PXP';

$main = Branch::where('code', 'MAIN')->firstOrFail();
app(PermissionRegistrar::class)->setPermissionsTeamId($main->id);
foreach ([
    'manage.content', 'manage.bookings', 'manage.finance', 'manage.suppliers',
    'manage.users', 'manage.settings', 'manage.secrets', 'approve.finance', 'approve.refunds',
] as $permission) {
    Permission::findOrCreate($permission, 'web');
}
$adminRole = Role::firstOrCreate(['name' => 'Super Admin', 'guard_name' => 'web']);
$adminRole->syncPermissions(Permission::all());
Role::firstOrCreate(['name' => 'Customer', 'guard_name' => 'web']);
app(PermissionRegistrar::class)->forgetCachedPermissions();

$admin = User::withTrashed()->firstOrNew(['email' => 'typo.qa.admin@madar.local']);
$admin->forceFill([
    'name' => 'Typography QA Admin',
    'password' => Hash::make($password),
    'branch_id' => $main->id,
    'status' => 'active',
    'preferred_locale' => 'en',
    'timezone' => 'Asia/Aden',
    'email_verified_at' => now(),
    'two_factor_secret' => $secret,
    'two_factor_recovery_codes' => ['typography-qa-recovery'],
    'two_factor_confirmed_at' => now(),
])->save();
$admin->assignRole('Super Admin');

$customerUser = User::withTrashed()->firstOrNew(['email' => 'typo.qa.customer@madar.local']);
$customerUser->forceFill([
    'name' => 'Typography QA Customer',
    'password' => Hash::make($password),
    'branch_id' => $main->id,
    'status' => 'active',
    'preferred_locale' => 'en',
    'timezone' => 'Asia/Aden',
    'email_verified_at' => now(),
])->save();
$customerUser->assignRole('Customer');

$customer = Customer::firstOrNew(['user_id' => $customerUser->id]);
$customer->forceFill([
    'branch_id' => $main->id,
    'customer_no' => $customer->customer_no ?: madar_unique_reference('customers', 'customer_no', 'CUS', 9),
    'name' => $customerUser->name,
    'email' => $customerUser->email,
    'phone' => '+967700000456',
    'preferred_locale' => 'en',
    'consents' => ['privacy' => true],
])->save();

function requestOnce(string $url, ?array $fields = null, ?string $cookieFile = null): array
{
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HEADER => false,
        CURLOPT_FOLLOWLOCATION => false,
        CURLOPT_TIMEOUT => 20,
        CURLOPT_SSL_VERIFYPEER => false,
    ]);
    if ($cookieFile) {
        curl_setopt($ch, CURLOPT_COOKIEJAR, $cookieFile);
        curl_setopt($ch, CURLOPT_COOKIEFILE, $cookieFile);
    }
    if ($fields !== null) {
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($fields));
    }
    $body = curl_exec($ch);
    $status = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
    curl_close($ch);

    return ['status' => $status, 'body' => (string) $body];
}

function tokenFrom(string $html): ?string
{
    return preg_match('/name="_token"\s+value="([^"]+)"/', $html, $m) ? $m[1] : null;
}

function login(string $email, string $password, string $cookieFile, ?string $twoFactorCode = null): array
{
    global $base;
    @unlink($cookieFile);
    $page = requestOnce($base . '/en/login', null, $cookieFile);
    $token = tokenFrom($page['body']);
    if (! $token) {
        return ['ok' => false, 'stage' => 'token', 'status' => $page['status']];
    }
    $post = requestOnce($base . '/en/login', ['_token' => $token, 'email' => $email, 'password' => $password], $cookieFile);
    if (! in_array($post['status'], [302, 303], true)) {
        return ['ok' => false, 'stage' => 'credentials', 'status' => $post['status']];
    }
    if ($twoFactorCode !== null) {
        $verify = requestOnce($base . '/en/2fa/verify', null, $cookieFile);
        $verifyToken = tokenFrom($verify['body']);
        if (! $verifyToken) {
            return ['ok' => false, 'stage' => '2fa-token', 'status' => $verify['status']];
        }
        $post = requestOnce($base . '/en/2fa/verify', ['_token' => $verifyToken, 'code' => $twoFactorCode], $cookieFile);
        if (! in_array($post['status'], [302, 303], true)) {
            return ['ok' => false, 'stage' => '2fa', 'status' => $post['status']];
        }
    }

    return ['ok' => true];
}

$adminLogin = login('typo.qa.admin@madar.local', $password, $cookieAdmin, (new Google2FA())->getCurrentOtp($secret));
$customerLogin = login('typo.qa.customer@madar.local', $password, $cookieCustomer);

echo json_encode([
    'admin' => $adminLogin,
    'customer' => $customerLogin,
    'cookies' => ['admin' => $cookieAdmin, 'customer' => $cookieCustomer],
    'customer_id' => $customer->id,
], JSON_UNESCAPED_SLASHES) . PHP_EOL;

exit(($adminLogin['ok'] && $customerLogin['ok']) ? 0 : 1);
