<?php

namespace LitePress\Console;

class MakeModel extends Command
{
    protected string $name = 'make:model';
    protected string $description = 'Create a new model class';

    public function handle(Input $input, Output $output): int
    {
        $name = $input->getArgument(0);
        if (!$name) {
            $output->error('Missing model name');
            return 1;
        }

        $stub = file_get_contents(dirname(__DIR__, 2) . '/stubs/model.stub');
        $stub = str_replace('{{name}}', $name, $stub);
        $table = strtolower(preg_replace('/([a-z])([A-Z])/', '$1_$2', $name)) . 's';
        $stub = str_replace('{{table}}', $table, $stub);

        $path = dirname(__DIR__, 2) . "/app/Models/{$name}.php";
        $dir = dirname($path);
        if (!is_dir($dir)) mkdir($dir, 0755, true);

        file_put_contents($path, $stub);
        $output->success("Model created: {$name}.php");
        return 0;
    }
}
