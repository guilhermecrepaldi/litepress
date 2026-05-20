<?php

namespace LitePress\Console;

use LitePress\Database\Connection;
use LitePress\Database\Schema;

class MigrateCommand extends Command
{
    protected string $name = 'migrate';
    protected string $description = 'Run all pending migrations';

    public function handle(Input $input, Output $output): int
    {
        $container = require dirname(__DIR__, 2) . '/bootstrap/app.php';
        $connection = $container->get(Connection::class);

        $schema = new Schema($connection);

        // cria tabela de controle se nao existe
        if (!$schema->hasTable('migrations')) {
            $connection->query(
                "CREATE TABLE migrations (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    migration VARCHAR(255) NOT NULL,
                    batch INT NOT NULL,
                    executed_at DATETIME DEFAULT CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
            );
            $output->info('Created migrations tracking table');
        }

        $migrationsDir = dirname(__DIR__, 2) . '/database/migrations';
        if (!is_dir($migrationsDir)) {
            $output->warning('No migrations directory found');
            return 0;
        }

        $files = glob($migrationsDir . '/*.php');
        sort($files);

        $executed = $connection->fetchAll("SELECT migration FROM migrations");
        $executedNames = array_map(fn($r) => $r->migration, $executed);

        $batch = $connection->fetch("SELECT COALESCE(MAX(batch), 0) as b FROM migrations")->b + 1;
        $count = 0;

        foreach ($files as $file) {
            $name = basename($file);
            if (in_array($name, $executedNames)) continue;

            $migration = require $file;
            $output->info("Running: {$name}");
            $migration->up();
            $connection->insert('migrations', [
                'migration' => $name,
                'batch' => $batch,
            ]);
            $count++;
        }

        if ($count === 0) {
            $output->success('Nothing to migrate');
        } else {
            $output->success("Migrated {$count} file(s) (batch {$batch})");
        }

        return 0;
    }
}
