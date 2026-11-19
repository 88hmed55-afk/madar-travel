<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$user = App\Models\User::where('email', 'customer@madar.local')->first();
if ($user) {
    $user->status = 'active';
    $user->password = Illuminate\Support\Facades\Hash::make('Password123!');
    $user->email_verified_at = now();
    $user->save();
    echo "Updated user status to: " . $user->status . "\n";
}
