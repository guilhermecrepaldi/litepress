<?php

namespace LitePress\Console;

class Application
{
    private string $name = 'LitePress CLI';
    private string $version = '0.1.0';
    private array $commands = [];

    public function __construct()
    {
        $this->registerBuiltin();
    }

    public function add(Command $command): void
    {
        $this->commands[$command->getName()] = $command;
    }

    public function run(array $argv = null): int
    {
        $argv = $argv ?? $_SERVER['argv'] ?? [];
        array_shift($argv); // remove script name

        if (empty($argv)) {
            return $this->listCommands();
        }

        $name = $argv[0];
        $args = array_slice($argv, 1);

        if ($name === 'list') {
            return $this->listCommands();
        }

        if (!isset($this->commands[$name])) {
            echo "  Unknown command: {$name}\n\n";
            return $this->listCommands();
        }

        $input = new Input($args);
        $output = new Output();

        try {
            return $this->commands[$name]->handle($input, $output);
        } catch (\Throwable $e) {
            $output->error($e->getMessage());
            return 1;
        }
    }

    private function listCommands(): int
    {
        echo "  {$this->name} v{$this->version}\n\n";
        echo "  Commands:\n\n";
        foreach ($this->commands as $name => $cmd) {
            $desc = $cmd->getDescription();
            echo "    {$name}" . str_repeat(' ', max(1, 22 - strlen($name))) . "{$desc}\n";
        }
        echo "\n";
        return 0;
    }

    private function registerBuiltin(): void
    {
        $this->add(new MakeController());
        $this->add(new MakeModel());
        $this->add(new RouteList());
        $this->add(new MigrateCommand());
    }
}
