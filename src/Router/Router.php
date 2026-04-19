<?php

namespace LitePress\Router;

class Router
{
    private array $routes = [];
    private array $globalMiddleware = [];
    private array $groupAttributes = [];

    public function get(string $uri, callable|array $handler): Route
    {
        return $this->addRoute(['GET', 'HEAD'], $uri, $handler);
    }

    public function post(string $uri, callable|array $handler): Route
    {
        return $this->addRoute(['POST'], $uri, $handler);
    }

    public function put(string $uri, callable|array $handler): Route
    {
        return $this->addRoute(['PUT'], $uri, $handler);
    }

    public function delete(string $uri, callable|array $handler): Route
    {
        return $this->addRoute(['DELETE'], $uri, $handler);
    }

    public function match(array $methods, string $uri, callable|array $handler): Route
    {
        return $this->addRoute($methods, $uri, $handler);
    }

    public function any(string $uri, callable|array $handler): Route
    {
        return $this->addRoute(['GET', 'POST', 'PUT', 'DELETE', 'PATCH'], $uri, $handler);
    }

    public function group(callable $callback): void
    {
        $previous = $this->groupAttributes;
        $callback($this);
        $this->groupAttributes = $previous;
    }

    public function prefix(string $prefix): self
    {
        $this->groupAttributes['prefix'] = ($this->groupAttributes['prefix'] ?? '') . $prefix;
        return $this;
    }

    public function middleware(string $middleware): self
    {
        $this->groupAttributes['middleware'][] = $middleware;
        return $this;
    }

    public function globalMiddleware(string $middleware): void
    {
        $this->globalMiddleware[] = $middleware;
    }

    private function addRoute(array $methods, string $uri, callable|array $handler): Route
    {
        $prefix = $this->groupAttributes['prefix'] ?? '';
        $fullUri = $prefix . $uri;

        $route = new Route($fullUri, $methods, $handler);

        if (isset($this->groupAttributes['middleware'])) {
            foreach ($this->groupAttributes['middleware'] as $mw) {
                $route->middleware($mw);
            }
        }

        $this->routes[] = $route;
        return $route;
    }

    public function dispatch(string $uri, string $method): array
    {
        $uri = parse_url($uri, PHP_URL_PATH);
        $uri = rtrim($uri, '/') ?: '/';

        foreach ($this->routes as $route) {
            if ($route->matches($uri, $method)) {
                return [
                    'route' => $route,
                    'middleware' => array_merge($this->globalMiddleware, $route->getMiddleware()),
                    'handler' => $route->getHandler(),
                    'parameters' => $route->getParameters(),
                ];
            }
        }

        return ['route' => null, 'middleware' => [], 'handler' => null, 'parameters' => []];
    }

    public function getRoutes(): array
    {
        return $this->routes;
    }
}
