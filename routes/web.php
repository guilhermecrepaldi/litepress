<?php

$router->get('/', function (\LitePress\Http\Request $request) {
    return \LitePress\Http\Response::html('<h1>LitePress</h1><p>Micro framework rodando.</p>');
});

$router->get('/api/status', function () {
    return \LitePress\Http\Response::json([
        'app' => 'LitePress',
        'version' => '0.1.0',
        'php' => PHP_VERSION,
    ]);
});
