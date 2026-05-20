<?php

namespace LitePress\Console;

class Output
{
    public function info(string $message): void
    {
        echo "  \033[36m{$message}\033[0m\n";
    }

    public function success(string $message): void
    {
        echo "  \033[32m{$message}\033[0m\n";
    }

    public function warning(string $message): void
    {
        echo "  \033[33m{$message}\033[0m\n";
    }

    public function error(string $message): void
    {
        echo "  \033[31m{$message}\033[0m\n";
    }

    public function write(string $message): void
    {
        echo $message;
    }

    public function writeln(string $message): void
    {
        echo $message . "\n";
    }
}
