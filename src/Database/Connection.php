<?php

namespace LitePress\Database;

use PDO;
use PDOException;

class Connection
{
    private ?PDO $pdo = null;
    private array $config;
    private int $queryCount = 0;
    private array $queries = [];

    public function __construct(array $config = [])
    {
        $this->config = $config;
    }

    public function connect(): void
    {
        if ($this->pdo !== null) return;

        $driver = $this->config['driver'] ?? 'mysql';
        $host = $this->config['host'] ?? '127.0.0.1';
        $port = $this->config['port'] ?? ($driver === 'mysql' ? 3306 : 3306);
        $database = $this->config['database'] ?? '';
        $username = $this->config['username'] ?? 'root';
        $password = $this->config['password'] ?? '';

        $dsn = "{$driver}:host={$host};port={$port};dbname={$database};charset=utf8mb4";

        try {
            $this->pdo = new PDO($dsn, $username, $password, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (PDOException $e) {
            throw new DatabaseException("Connection failed: " . $e->getMessage());
        }
    }

    public function query(string $sql, array $params = []): \PDOStatement
    {
        $this->connect();

        $start = microtime(true);
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        $time = (microtime(true) - $start) * 1000;

        $this->queryCount++;
        $this->queries[] = compact('sql', 'params', 'time');

        return $stmt;
    }

    public function fetch(string $sql, array $params = []): mixed
    {
        return $this->query($sql, $params)->fetch();
    }

    public function fetchAll(string $sql, array $params = []): array
    {
        return $this->query($sql, $params)->fetchAll();
    }

    public function insert(string $table, array $data): int
    {
        $columns = implode(', ', array_keys($data));
        $placeholders = ':' . implode(', :', array_keys($data));
        $sql = "INSERT INTO {$table} ({$columns}) VALUES ({$placeholders})";
        $this->query($sql, $data);
        return (int)$this->pdo->lastInsertId();
    }

    public function update(string $table, array $data, string $where, array $params = []): int
    {
        $sets = [];
        foreach ($data as $col => $val) {
            $sets[] = "{$col} = :set_{$col}";
            $params["set_{$col}"] = $val;
        }
        $sql = "UPDATE {$table} SET " . implode(', ', $sets) . " WHERE {$where}";
        $stmt = $this->query($sql, $params);
        return $stmt->rowCount();
    }

    public function delete(string $table, string $where, array $params = []): int
    {
        $sql = "DELETE FROM {$table} WHERE {$where}";
        $stmt = $this->query($sql, $params);
        return $stmt->rowCount();
    }

    public function beginTransaction(): bool
    {
        $this->connect();
        return $this->pdo->beginTransaction();
    }

    public function commit(): bool
    {
        return $this->pdo->commit();
    }

    public function rollback(): bool
    {
        return $this->pdo->rollback();
    }

    public function getQueryCount(): int
    {
        return $this->queryCount;
    }

    public function getQueries(): array
    {
        return $this->queries;
    }

    public function getPdo(): PDO
    {
        $this->connect();
        return $this->pdo;
    }
}
