<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$u = App\Models\User::where('email', 'admin@madar.local')->first();
if ($u && $u->two_factor_secret) {
    $google2fa = app(\PragmaRX\Google2FA\Google2FA::class);
    echo $google2fa->getCurrentOtp($u->two_factor_secret);
}
