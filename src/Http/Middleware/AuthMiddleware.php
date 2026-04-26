<?php

namespace LitePress\Http\Middleware;

use LitePress\Http\Request;
use LitePress\Http\Response;

class AuthMiddleware implements MiddlewareInterface
{
    public function handle(Request $request, callable $next): Response
    {
        session_start();
        if (!isset($_SESSION['user_id'])) {
            return Response::redirect('/login')->withHeader('X-Auth-Required', 'true');
        }
        return $next($request);
    }
}
