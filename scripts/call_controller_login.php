<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Http\Request;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Auth;

$email = $argv[1] ?? 'admin@chillspace.com';
$pass = $argv[2] ?? 'admin123456';

$request = Request::create('/login', 'POST', [
    'email' => $email,
    'password' => $pass,
]);

$session = $app->make(Illuminate\Contracts\Session\Session::class);
$session->start();
$request->setLaravelSession($session);
$request->request->set('_token', $session->token());

$controller = new AuthController();
$response = $controller->login($request);

echo "Controller returned instance of: " . get_class($response) . "\n";
if (method_exists($response, 'getTargetUrl')) {
    echo "Redirect to: " . $response->getTargetUrl() . "\n";
}
if (method_exists($response, 'getStatusCode')) echo "Status: " . $response->getStatusCode() . "\n";

// Show auth guards
echo "web check: " . (Auth::check() ? 'true' : 'false') . "\n";
echo "admin check: " . (Auth::guard('admin')->check() ? 'true' : 'false') . "\n";

?>