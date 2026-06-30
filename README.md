# ⚡ LitePress

**Lightweight PHP micro-framework built from scratch — Container DI, Router, Query Builder, Template Engine, CLI.**

![PHP](https://img.shields.io/badge/PHP-8.1+-777BB4)
![Composer](https://img.shields.io/badge/Composer-ready-F05D0E)
![License](https://img.shields.io/badge/License-MIT-yellow)
![CLI](https://img.shields.io/badge/CLI-Included-brightgreen)

> **Zero dependências externas. Apenas PHP puro, componentes desacoplados e uma arquitetura limpa.**  
> Ideal para estudos, projetos pequenos e entender como frameworks funcionam por baixo dos panos.

---

## 🧩 Componentes

### 📦 Container DI
- Autowiring via Reflection (sem configuração manual)
- Suporte a singletons, aliases e parâmetros
- Resolução automática de dependências em profundidade

### 🛣️ Router
- Regex matching com parâmetros nomeados: `{id}`, `{slug}`
- Middleware pipeline (before/after)
- Agrupamento de rotas com prefixo
- Named routes para geração de URLs

### 🗄️ Query Builder
- Interface fluente: `$db->table('users')->where('id', 1)->first()`
- PDO com prepared statements (SQL injection-free)
- Migrations versionadas
- Relationships: hasMany, belongsTo

### 🎨 Template Engine
- Sintaxe Blade-like: `@if`, `@foreach`, `@while`, `@include`
- `{{ }}` com escape automático
- `{!! !!}` para HTML cru
- Cache de templates compilados

### 🖥️ CLI
```
php litepress make:controller UserController
php litepress make:model User
php litepress make:migration create_users_table
php litepress migrate
php litepress route:list
```

---

## 🚀 Quick Start

```bash
# 1. Criar projeto
composer create-project guilhermecrepaldi/litepress meu-projeto
cd meu-projeto

# 2. Configurar
cp .env.example .env
# Editar .env com suas credenciais de banco

# 3. Migrar
php litepress migrate

# 4. Servir
php -S localhost:8000 -t public

# 5. Abrir http://localhost:8000
```

---

## 📝 Exemplo de Uso

### Rotas (`routes/web.php`)
```php
$router->get('/', function() {
    return view('home', ['title' => 'Home']);
});

$router->get('/users/{id}', [UserController::class, 'show'])
       ->middleware(AuthMiddleware::class)
       ->name('users.show');

$router->post('/users', [UserController::class, 'store']);
```

### Controller
```php
class UserController {
    public function __construct(
        private UserRepository $users
    ) {}

    public function show(int $id): Response
    {
        $user = $this->users->find($id);
        return view('users.show', ['user' => $user]);
    }
}
```

### Template (`resources/views/users/show.html`)
```html
@extends('layouts.app')

@section('content')
    <h1>{{ $user->name }}</h1>
    <p>Email: {{ $user->email }}</p>
    
    @if($user->posts)
        @foreach($user->posts as $post)
            <article>
                <h2>{{ $post->title }}</h2>
                <p>{{ $post->excerpt }}</p>
            </article>
        @endforeach
    @endif
@endsection
```

### Query Builder
```php
$users = DB::table('users')
    ->where('active', true)
    ->where('role', 'admin')
    ->orderBy('name', 'asc')
    ->limit(10)
    ->get();

$user = DB::table('users')->find(1);
```

---

## 📁 Estrutura

```
litepress/
├── public/
│   └── index.php           # Entry point
├── src/
│   ├── Container/          # DI Container
│   ├── Router/             # Router + Middleware
│   ├── Database/           # Query Builder + Migrations
│   └── Template/           # Template Engine
├── app/
│   ├── Controllers/        # Seus controllers
│   ├── Models/             # Seus models
│   └── Middleware/          # Seus middlewares
├── resources/
│   └── views/              # Seus templates
├── routes/
│   └── web.php             # Suas rotas
├── migrations/             # Migrations
├── storage/
│   └── cache/             # Cache de templates
└── litepress               # CLI
```

---

## 🎯 Para quem é este框架

| Perfil | Benefício |
|--------|-----------|
| **Estudantes** | Aprenda como frameworks funcionam internamente |
| **Projetos pequenos** | Menos overhead que Laravel/Symfony |
| **APIs simples** | Roteamento + banco + CLI pronto |
| **Prototipação** | Do zero ao ar em 5 minutos |

---

## 📄 Licença

MIT — use, estude, modifique, compartilhe.

---

## 📫 Contato

**Guilherme Crepaldi** — [silvagui8@gmail.com](mailto:silvagui8@gmail.com)  
🔗 [LinkedIn](https://linkedin.com/in/guilherme-crepaldi-778b3b237) · [Portfolio](https://crepaldi.online)

---

> *Construído para aprender. Robusto o suficiente para usar.*
