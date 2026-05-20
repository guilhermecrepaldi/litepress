<?php

namespace LitePress\Console;

class Input
{
    private array $args;
    private array $options;

    public function __construct(array $argv)
    {
        $this->args = [];
        $this->options = [];

        foreach ($argv as $arg) {
            if (str_starts_with($arg, '--')) {
                $parts = explode('=', substr($arg, 2), 2);
                $this->options[$parts[0]] = $parts[1] ?? true;
            } elseif (str_starts_with($arg, '-') && strlen($arg) === 2) {
                $this->options[$arg[1]] = true;
            } else {
                $this->args[] = $arg;
            }
        }
    }

    public function getArgument(int $index, mixed $default = null): mixed
    {
        return $this->args[$index] ?? $default;
    }

    public function getArguments(): array
    {
        return $this->args;
    }

    public function getOption(string $key, mixed $default = null): mixed
    {
        return $this->options[$key] ?? $default;
    }

    public function hasOption(string $key): bool
    {
        return isset($this->options[$key]);
    }
}
