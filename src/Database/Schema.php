<?php

namespace LitePress\Database;

class Schema
{
    private Connection $connection;

    public function __construct(Connection $connection)
    {
        $this->connection = $connection;
    }

    public function create(string $table, callable $callback): void
    {
        $blueprint = new Blueprint($table);
        $callback($blueprint);
        $sql = $blueprint->toCreateSql();
        $this->connection->query($sql);
    }

    public function drop(string $table): void
    {
        $this->connection->query("DROP TABLE IF EXISTS {$table}");
    }

    public function table(string $table, callable $callback): void
    {
        $blueprint = new Blueprint($table, true);
        $callback($blueprint);
        $sql = $blueprint->toAlterSql();
        if ($sql) {
            $this->connection->query($sql);
        }
    }

    public function hasTable(string $table): bool
    {
        $pdo = $this->connection->getPdo();
        $stmt = $pdo->query("SHOW TABLES LIKE '{$table}'");
        return $stmt->rowCount() > 0;
    }
}

class Blueprint
{
    private string $table;
    private array $columns = [];
    private array $modifiers = [];
    private bool $alter;

    public function __construct(string $table, bool $alter = false)
    {
        $this->table = $table;
        $this->alter = $alter;
    }

    public function id(): void
    {
        $this->columns[] = 'id INT AUTO_INCREMENT PRIMARY KEY';
    }

    public function string(string $name, int $length = 255): void
    {
        $this->columns[] = "{$name} VARCHAR({$length}) NOT NULL";
    }

    public function text(string $name): void
    {
        $this->columns[] = "{$name} TEXT NOT NULL";
    }

    public function integer(string $name, bool $unsigned = false): void
    {
        $unsigned = $unsigned ? ' UNSIGNED' : '';
        $this->columns[] = "{$name} INT{$unsigned} NOT NULL";
    }

    public function bigInteger(string $name, bool $unsigned = false): void
    {
        $unsigned = $unsigned ? ' UNSIGNED' : '';
        $this->columns[] = "{$name} BIGINT{$unsigned} NOT NULL";
    }

    public function boolean(string $name): void
    {
        $this->columns[] = "{$name} TINYINT(1) NOT NULL DEFAULT 0";
    }

    public function decimal(string $name, int $total = 10, int $places = 2): void
    {
        $this->columns[] = "{$name} DECIMAL({$total}, {$places}) NOT NULL";
    }

    public function enum(string $name, array $values): void
    {
        $vals = implode("', '", $values);
        $this->columns[] = "{$name} ENUM('{$vals}') NOT NULL";
    }

    public function nullable(): void
    {
        $last = array_key_last($this->columns);
        if ($last !== null) {
            $this->columns[$last] = str_replace(' NOT NULL', '', $this->columns[$last]) . ' NULL';
        }
    }

    public function unique(string $name): void
    {
        $this->modifiers[] = "UNIQUE ({$name})";
    }

    public function timestamps(): void
    {
        $this->columns[] = 'created_at DATETIME DEFAULT CURRENT_TIMESTAMP';
        $this->columns[] = 'updated_at DATETIME NULL ON UPDATE CURRENT_TIMESTAMP';
    }

    public function foreignId(string $name): ForeignId
    {
        $this->columns[] = "{$name} BIGINT UNSIGNED NOT NULL";
        return new ForeignId($name, $this);
    }

    public function addModifier(string $modifier): void
    {
        $this->modifiers[] = $modifier;
    }

    public function toCreateSql(): string
    {
        $cols = implode(",\n  ", $this->columns);
        if ($this->modifiers) {
            $cols .= ",\n  " . implode(",\n  ", $this->modifiers);
        }
        return "CREATE TABLE {$this->table} (\n  {$cols}\n) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
    }

    public function toAlterSql(): string
    {
        if (!$this->columns) return '';
        $parts = [];
        foreach ($this->columns as $col) {
            $parts[] = "ADD {$col}";
        }
        return "ALTER TABLE {$this->table} " . implode(', ', $parts) . ';';
    }
}

class ForeignId
{
    private string $name;
    private Blueprint $blueprint;

    public function __construct(string $name, Blueprint $blueprint)
    {
        $this->name = $name;
        $this->blueprint = $blueprint;
    }

    public function constrained(string $table = null): void
    {
        $table = $table ?? preg_replace('/_id$/', '', $this->name) . 's';
        $this->blueprint->addModifier(
            "FOREIGN KEY ({$this->name}) REFERENCES {$table}(id) ON DELETE CASCADE"
        );
    }
}
