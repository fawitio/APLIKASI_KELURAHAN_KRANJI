<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Cek apakah aplikasi sedang dalam mode maintenance
if (file_exists($maintenance = __DIR__ . '/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Load autoloader Composer
require __DIR__ . '/../vendor/autoload.php';

// Bootstrap Laravel dan tangani request
/** @var Application $app */
$app = require_once __DIR__ . '/../bootstrap/app.php';

// Jalankan kernel HTTP Laravel
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

// Tangkap request dan kirim response
$response = $kernel->handle(
    $request = Request::capture()
)->send();

$kernel->terminate($request, $response);
