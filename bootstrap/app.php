<?php

// Bootstrap do LitePress
use LitePress\Container\Container;
use LitePress\Router\Router;
use LitePress\Database\Connection;
use LitePress\View\Engine;
use LitePress\Http\Kernel;

$container = new Container();

// registra servicos padrao
$container->singleton(Router::class);
$container->singleton(Connection::class, function () {
    $config = [
        'driver' => $_ENV['DB_DRIVER'] ?? 'mysql',
        'host' => $_ENV['DB_HOST'] ?? '127.0.0.1',
        'port' => $_ENV['DB_PORT'] ?? '3306',
        'database' => $_ENV['DB_DATABASE'] ?? 'litecms',
        'username' => $_ENV['DB_USERNAME'] ?? 'root',
        'password' => $_ENV['DB_PASSWORD'] ?? '',
    ];
    return new Connection($config);
});
$container->singleton(Engine::class);
$container->singleton(Kernel::class, function () use ($container) {
    return new Kernel($container);
});

$container->alias(Router::class, 'router');
$container->alias(Connection::class, 'db');
$container->alias(Engine::class, 'view');
$container->alias(Kernel::class, 'kernel');

return $container;
