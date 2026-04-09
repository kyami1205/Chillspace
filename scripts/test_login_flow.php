<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Config;

$email = $argv[1] ?? 'admin@chillspace.com';
$pass = $argv[2] ?? 'admin123456';

echo "Testing login for: $email with password: $pass\n";

// Attempt user login
$credentials = ['email' => $email, 'password' => $pass];

$userAttempt = Auth::attempt($credentials);

echo "Auth::attempt(web) result: ".($userAttempt ? 'SUCCESS' : 'FAIL')."\n";

$admin = App\Models\Admin::where('email', $email)->first();
if ($admin) {
    echo "Admin record found. email={$admin->email}\n";
    echo "Stored hash: {$admin->password}\n";
    $hashCheck = Hash::check($pass, $admin->password);
    echo "Hash::check(password, stored) => ".($hashCheck ? 'MATCH' : 'NO MATCH')."\n";
} else {
    echo "No admin record for this email.\n";
}

$master = Config::get('auth.admin_master_password');
echo "Config admin_master_password is: ".($master ? $master : '(empty)')."\n";

if ($admin && (Hash::check($pass, $admin->password) || ($master && $pass === $master))) {
    echo "Would login as admin (guard 'admin') and redirect to admin.dashboard\n";
} else {
    echo "Admin login conditions not met.\n";
}
