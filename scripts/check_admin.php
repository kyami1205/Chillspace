<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
$a = App\Models\Admin::first();
if ($a) {
    echo $a->email . '|' . $a->password . PHP_EOL;
} else {
    echo "NO_ADMIN" . PHP_EOL;
}
