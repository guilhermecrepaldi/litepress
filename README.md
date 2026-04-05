# LitePress

Micro framework PHP do zero — Container DI, Router, Query Builder, Template Engine, CLI.

## Components

- **Container** — Autowiring via Reflection, singletons, aliases
- **Router** — Regex matching, named params (`{id}`), middleware pipeline
- **Query Builder** — Fluent interface, PDO, migrations
- **Template Engine** — Blade-like syntax, cache, `@if`, `@foreach`, `{{ }}`
- **CLI** — `make:controller`, `make:model`, `route:list`, `migrate`

## Quick Start

```bash
composer install
cp .env.example .env
php litepress migrate
php -S localhost:8000 -t public
```

## Routes

Define in `routes/web.php`:

```php
$router->get('/', fn() => Response::html('<h1>Home</h1>'));
$router->get('/users/{id}', [UserController::class, 'show']);
```

## Author

Guilherme Crepaldi
