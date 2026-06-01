<?php

namespace LitePress\Http;

use LitePress\Container\Container;
use LitePress\Http\Middleware\MiddlewarePipeline;
use LitePress\Router\Router;
use LitePress\Http\Response;
use LitePress\Http\Request;

class Kernel
{
    private Container $container;
    private array $bootstrappers = [];

    public function __construct(Container $container)
    {
        $this->container = $container;
    }

    public function bootstrap(): void
    {
        foreach ($this->bootstrappers as $bootstrapper) {
            $instance = $this->container->get($bootstrapper);
            if (method_exists($instance, 'boot')) {
                $instance->boot();
            }
        }
    }

    public function addBootstrapper(string $class): void
    {
        $this->bootstrappers[] = $class;
    }

    public function handle(Request $request): Response
    {
        try {
            $this->bootstrap();

            $router = $this->container->get(Router::class);
            $dispatch = $router->dispatch($request->path(), $request->method());

            if ($dispatch['route'] === null) {
                return Response::notFound('Page not found');
            }

            $handler = $dispatch['handler'];
            $params = $dispatch['parameters'];

            // resolve controller do container
            if (is_array($handler)) {
                $controller = $this->container->get($handler[0]);
                $target = fn($req) => $controller->{$handler[1]}($req, ...$params);
            } else {
                $target = fn($req) => $handler($req, ...$params);
            }

            // cria middleware pipeline
            $middlewareInstances = [];
            foreach ($dispatch['middleware'] as $mwClass) {
                $middlewareInstances[] = $this->container->get($mwClass);
            }

            $pipeline = new MiddlewarePipeline($middlewareInstances);
            return $pipeline->run($request, $target);

        } catch (\Throwable $e) {
            $code = $e->getCode();
            if ($code < 400 || $code > 599) $code = 500;

            if ($request->expectsJson()) {
                return Response::json([
                    'error' => $e->getMessage(),
                    'code' => $code,
                ], $code);
            }

            return Response::html(
                "<h1>Error {$code}</h1><p>{$e->getMessage()}</p>",
                $code
            );
        }
    }
}
