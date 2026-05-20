<?php

namespace LitePress\Console;

use LitePress\Router\Router;

class RouteList extends Command
{
    protected string $name = 'route:list';
    protected string $description = 'List all registered routes';

    public function handle(Input $input, Output $output): int
    {
        // Pega o router do container via arquivo bootstrap
        $container = require dirname(__DIR__, 2) . '/bootstrap/app.php';
        $router = $container->get(Router::class);

        $output->writeln("  Methods  | URI                                  | Middleware");
        $output->writeln("  ---------+--------------------------------------+------------------");

        foreach ($router->getRoutes() as $route) {
            $methods = implode(',', $route->getMethods());
            $uri = $route->getUri();
            $mw = implode(', ', $route->getMiddleware()) ?: '-';
            $output->writeln("  {$methods} | {$uri}" . str_repeat(' ', max(1, 38 - strlen($uri))) . "| {$mw}");
        }

        return 0;
    }
}
