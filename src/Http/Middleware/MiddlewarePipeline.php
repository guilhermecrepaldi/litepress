<?php

namespace LitePress\Http\Middleware;

use LitePress\Http\Request;
use LitePress\Http\Response;

class MiddlewarePipeline
{
    private array $middleware = [];

    public function __construct(array $middleware)
    {
        $this->middleware = $middleware;
    }

    public function run(Request $request, callable $target): Response
    {
        $pipeline = array_reduce(
            array_reverse($this->middleware),
            fn($next, $middleware) => fn($req) => $middleware->handle($req, $next),
            $target
        );
        return $pipeline($request);
    }
}
