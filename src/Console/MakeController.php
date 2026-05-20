<?php

namespace LitePress\Console;

use LitePress\Console\Command;
use LitePress\Console\Input;
use LitePress\Console\Output;

class MakeController extends Command
{
    protected string $name = 'make:controller';
    protected string $description = 'Create a new controller class';

    public function handle(Input $input, Output $output): int
    {
        $name = $input->getArgument(0);
        if (!$name) {
            $output->error('Missing controller name');
            return 1;
        }

        $stub = file_get_contents(dirname(__DIR__, 2) . '/stubs/controller.stub');
        $stub = str_replace('{{name}}', $name, $stub);
        $stub = str_replace('{{namespace}}', 'App\\Http\\Controllers', $stub);

        $path = dirname(__DIR__, 2) . "/app/Http/Controllers/{$name}.php";
        $dir = dirname($path);
        if (!is_dir($dir)) mkdir($dir, 0755, true);

        file_put_contents($path, $stub);
        $output->success("Controller created: {$name}.php");
        return 0;
    }
}
