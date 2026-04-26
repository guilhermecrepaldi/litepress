<?php

namespace LitePress\Http\Middleware;

use LitePress\Http\Request;
use LitePress\Http\Response;

class RateLimitMiddleware implements MiddlewareInterface
{
    private int $maxRequests;
    private int $window;

    public function __construct(int $maxRequests = 60, int $window = 60)
    {
        $this->maxRequests = $maxRequests;
        $this->window = $window;
    }

    public function handle(Request $request, callable $next): Response
    {
        $ip = $request->ip();
        $key = "rate_limit_{$ip}";
        $cacheFile = sys_get_temp_dir() . "/{$key}.cache";

        $data = [];
        if (file_exists($cacheFile)) {
            $data = json_decode(file_get_contents($cacheFile), true) ?? [];
            $data = array_filter($data, fn($t) => $t > time() - $this->window);
        }

        if (count($data) >= $this->maxRequests) {
            return Response::plain('Too Many Requests', 429)
                ->withHeader('Retry-After', (string)$this->window);
        }

        $data[] = time();
        file_put_contents($cacheFile, json_encode($data));

        return $next($request);
    }
}
