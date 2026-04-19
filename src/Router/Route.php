<?php

namespace LitePress\Router;

class Route
{
    private string $uri;
    private array $methods;
    private $handler;
    private array $middleware = [];
    private ?string $name = null;
    private array $parameters = [];

    public function __construct(string $uri, array $methods, callable|array $handler)
    {
        $this->uri = $uri;
        $this->methods = $methods;
        $this->handler = $handler;
    }

    public function middleware(string $middleware): self
    {
        $this->middleware[] = $middleware;
        return $this;
    }

    public function name(string $name): self
    {
        $this->name = $name;
        return $this;
    }

    public function getUri(): string
    {
        return $this->uri;
    }

    public function getMethods(): array
    {
        return $this->methods;
    }

    public function getHandler(): callable|array
    {
        return $this->handler;
    }

    public function getMiddleware(): array
    {
        return $this->middleware;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setParameters(array $parameters): void
    {
        $this->parameters = $parameters;
    }

    public function getParameters(): array
    {
        return $this->parameters;
    }

    public function matches(string $uri, string $method): bool
    {
        if (!in_array(strtoupper($method), array_map('strtoupper', $this->methods))) {
            return false;
        }

        $pattern = preg_replace('/\{([a-zA-Z_]+)\}/', '([^/]+)', $this->uri);
        $pattern = '#^' . $pattern . '$#';

        if (preg_match($pattern, $uri, $matches)) {
            array_shift($matches);
            preg_match_all('/\{([a-zA-Z_]+)\}/', $this->uri, $paramNames);
            $this->parameters = array_combine($paramNames[1], $matches) ?: [];
            return true;
        }

        return false;
    }
}
