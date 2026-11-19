<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$u = App\Models\User::where('email', 'admin@madar.local')->first();
if ($u) {
    echo "2FA Secret: " . ($u->two_factor_secret ? 'present' : 'none') . "\n";
    $codes = $u->two_factor_recovery_codes;
    echo "Recovery Codes Count: " . (is_array($codes) ? count($codes) : '0') . "\n";
    if (is_array($codes) && count($codes) > 0) {
        echo "First recovery code: " . $codes[0] . "\n";
    }
}
