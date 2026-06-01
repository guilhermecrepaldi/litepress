<?php

declare(strict_types=1);

use LitePress\Http\Request;
use LitePress\Http\Kernel;

require __DIR__ . '/../vendor/autoload.php';

// .env
if (file_exists(__DIR__ . '/../.env')) {
    $lines = file(__DIR__ . '/../.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (str_starts_with(trim($line), '#')) continue;
        [$key, $value] = explode('=', $line, 2) + ['', ''];
        $_ENV[trim($key)] = trim($value);
    }
}

$container = require __DIR__ . '/../bootstrap/app.php';

// carrega rotas
$router = $container->get(\LitePress\Router\Router::class);
if (file_exists(__DIR__ . '/../routes/web.php')) {
    require __DIR__ . '/../routes/web.php';
}

/** @var Kernel $kernel */
$kernel = $container->get(Kernel::class);

$request = Request::createFromGlobals();
$response = $kernel->handle($request);
$response->send();
