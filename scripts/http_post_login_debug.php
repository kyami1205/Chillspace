<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Config;

$email = $argv[1] ?? 'admin@chillspace.com';
$pass = $argv[2] ?? 'admin123456';

$request = Request::create('/login', 'POST', [
    'email' => $email,
    'password' => $pass,
]);

$session = $app->make(Illuminate\Contracts\Session\Session::class);
$session->start();
$request->setLaravelSession($session);
$token = $session->token();
$request->headers->set('X-CSRF-TOKEN', $token);
$request->request->set('_token', $token);

$response = $app->handle($request);

echo "After request:\n";
echo "web guard check: ".(Auth::check() ? 'true' : 'false')."\n";
echo "web id: ".(Auth::check() ? Auth::id() : 'n/a')."\n";
echo "admin guard check: ".(Auth::guard('admin')->check() ? 'true' : 'false')."\n";
echo "admin id: ".(Auth::guard('admin')->check() ? Auth::guard('admin')->id() : 'n/a')."\n";

// show redirect target
$status = $response->getStatusCode();
$location = $response->headers->get('Location') ?: 'n/a';
echo "Response status: $status\n";
echo "Location header: $location\n";

$kernel->terminate($request, $response);
