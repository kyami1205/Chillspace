<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;

$email = $argv[1] ?? 'admin@chillspace.com';
$pass = $argv[2] ?? 'admin123456';

// Create request
$request = Request::create('/login', 'POST', [
    'email' => $email,
    'password' => $pass,
]);

// Laravel requires CSRF token for POST; disable VerifyCsrfToken for this script by setting token in session and header
$session = $app->make(Illuminate\Contracts\Session\Session::class);
$session->start();
$request->setLaravelSession($session);

// Add CSRF token
$token = $session->token();
$request->headers->set('X-CSRF-TOKEN', $token);
$request->request->set('_token', $token);

$response = $app->handle($request);

// Output status and some response content
http_response_code($response->getStatusCode());
echo "Status: " . $response->getStatusCode() . "\n";
$body = (string) $response->getContent();
$len = strlen($body);
echo "Response length: $len\n";
// Print first 800 chars for debugging
echo substr($body, 0, 800) . "\n";

// Cleanup
$response->send();
$kernel->terminate($request, $response);
