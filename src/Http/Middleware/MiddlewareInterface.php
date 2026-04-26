<?php

namespace LitePress\Http\Middleware;

use LitePress\Http\Request;
use LitePress\Http\Response;

interface MiddlewareInterface
{
    public function handle(Request $request, callable $next): Response;
}
