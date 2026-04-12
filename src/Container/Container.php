<?php

namespace LitePress\Container;

use ReflectionClass;
use ReflectionNamedType;

class Container
{
    private array $bindings = [];
    private array $instances = [];
    private array $aliases = [];

    public function set(string $abstract, callable|string $concrete = null, bool $singleton = false): void
    {
        if ($concrete === null) {
            $concrete = $abstract;
        }
        $this->bindings[$abstract] = [
            'concrete' => $concrete,
            'singleton' => $singleton,
        ];
    }

    public function singleton(string $abstract, callable|string $concrete = null): void
    {
        $this->set($abstract, $concrete, true);
    }

    public function alias(string $abstract, string $alias): void
    {
        $this->aliases[$alias] = $abstract;
    }

    public function get(string $abstract): object
    {
        $abstract = $this->resolveAlias($abstract);

        if (isset($this->instances[$abstract])) {
            return $this->instances[$abstract];
        }

        $concrete = $this->resolveConcrete($abstract);

        $object = $this->build($concrete);

        if (isset($this->bindings[$abstract]['singleton']) && $this->bindings[$abstract]['singleton']) {
            $this->instances[$abstract] = $object;
        }

        return $object;
    }

    public function has(string $abstract): bool
    {
        return isset($this->bindings[$abstract]) || isset($this->aliases[$abstract]);
    }

    private function resolveAlias(string $abstract): string
    {
        return $this->aliases[$abstract] ?? $abstract;
    }

    private function resolveConcrete(string $abstract): string
    {
        if (isset($this->bindings[$abstract])) {
            $binding = $this->bindings[$abstract];
            if (is_callable($binding['concrete'])) {
                return $binding['concrete']($this);
            }
            return $binding['concrete'];
        }
        return $abstract;
    }

    public function build(string $class): object
    {
        if (!class_exists($class)) {
            throw new ContainerException("Class {$class} not found");
        }

        $reflection = new ReflectionClass($class);
        $constructor = $reflection->getConstructor();

        if ($constructor === null) {
            return new $class;
        }

        $dependencies = [];
        foreach ($constructor->getParameters() as $param) {
            $type = $param->getType();

            if ($type === null || !($type instanceof ReflectionNamedType) || $type->isBuiltin()) {
                if ($param->isDefaultValueAvailable()) {
                    $dependencies[] = $param->getDefaultValue();
                } else {
                    throw new ContainerException("Cannot resolve parameter {$param->getName()} in {$class}");
                }
                continue;
            }

            $dependencies[] = $this->get($type->getName());
        }

        return $reflection->newInstanceArgs($dependencies);
    }
}
