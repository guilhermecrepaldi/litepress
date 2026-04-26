<?php

namespace LitePress\Http\Middleware;

use LitePress\Http\Request;
use LitePress\Http\Response;

class CorsMiddleware implements MiddlewareInterface
{
    public function handle(Request $request, callable $next): Response
    {
        $response = $next($request);
        $response->withHeader('Access-Control-Allow-Origin', '*');
        $response->withHeader('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS');
        $response->withHeader('Access-Control-Allow-Headers', 'Content-Type, Authorization');
        return $response;
    }
}
