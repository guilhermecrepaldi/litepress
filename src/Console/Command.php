<?php

namespace LitePress\Console;

abstract class Command
{
    protected string $name = '';
    protected string $description = '';

    abstract public function handle(Input $input, Output $output): int;

    public function getName(): string
    {
        return $this->name;
    }

    public function getDescription(): string
    {
        return $this->description;
    }
}
