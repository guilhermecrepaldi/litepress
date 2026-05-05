<?php

namespace LitePress\Database;

class QueryBuilder
{
    private Connection $connection;
    private string $table;
    private array $columns = ['*'];
    private array $wheres = [];
    private array $params = [];
    private ?string $orderBy = null;
    private ?string $groupBy = null;
    private ?int $limit = null;
    private ?int $offset = null;
    private ?string $having = null;
    private array $joins = [];

    public function __construct(Connection $connection, string $table)
    {
        $this->connection = $connection;
        $this->table = $table;
    }

    public function select(string ...$columns): self
    {
        $this->columns = $columns ?: ['*'];
        return $this;
    }

    public function where(string $column, string $operator = '=', mixed $value = null): self
    {
        if ($value === null) {
            $value = $operator;
            $operator = '=';
        }
        $param = ':where_' . count($this->params);
        $this->wheres[] = "{$column} {$operator} {$param}";
        $this->params[$param] = $value;
        return $this;
    }

    public function whereRaw(string $sql, array $params = []): self
    {
        $this->wheres[] = $sql;
        $this->params = array_merge($this->params, $params);
        return $this;
    }

    public function orWhere(string $column, string $operator = '=', mixed $value = null): self
    {
        if ($value === null) {
            $value = $operator;
            $operator = '=';
        }
        $param = ':where_' . count($this->params);
        $this->wheres[] = "OR {$column} {$operator} {$param}";
        $this->params[$param] = $value;
        return $this;
    }

    public function whereIn(string $column, array $values): self
    {
        $placeholders = [];
        foreach ($values as $i => $v) {
            $p = ':in_' . count($this->params);
            $placeholders[] = $p;
            $this->params[$p] = $v;
        }
        $this->wheres[] = "{$column} IN (" . implode(',', $placeholders) . ")";
        return $this;
    }

    public function join(string $table, string $first, string $operator, string $second, string $type = 'INNER'): self
    {
        $this->joins[] = "{$type} JOIN {$table} ON {$first} {$operator} {$second}";
        return $this;
    }

    public function leftJoin(string $table, string $first, string $operator, string $second): self
    {
        return $this->join($table, $first, $operator, $second, 'LEFT');
    }

    public function orderBy(string $column, string $direction = 'ASC'): self
    {
        $this->orderBy = "{$column} {$direction}";
        return $this;
    }

    public function groupBy(string ...$columns): self
    {
        $this->groupBy = implode(', ', $columns);
        return $this;
    }

    public function having(string $sql): self
    {
        $this->having = $sql;
        return $this;
    }

    public function limit(int $limit): self
    {
        $this->limit = $limit;
        return $this;
    }

    public function offset(int $offset): self
    {
        $this->offset = $offset;
        return $this;
    }

    public function get(): array
    {
        return $this->connection->fetchAll($this->toSql(), $this->params);
    }

    public function first(): mixed
    {
        $this->limit(1);
        return $this->connection->fetch($this->toSql(), $this->params);
    }

    public function count(): int
    {
        $this->columns = ['COUNT(*) as count'];
        $result = $this->first();
        return (int)($result->count ?? 0);
    }

    public function exists(): bool
    {
        return $this->count() > 0;
    }

    public function insert(array $data): int
    {
        return $this->connection->insert($this->table, $data);
    }

    public function update(array $data): int
    {
        $where = $this->wheres ? implode(' AND ', $this->wheres) : '1=0';
        $params = $this->params;

        foreach ($data as $col => $val) {
            $p = ':set_' . $col;
            $params[$p] = $val;
        }

        $sets = [];
        foreach ($data as $col => $val) {
            $sets[] = "{$col} = :set_{$col}";
        }

        $sql = "UPDATE {$this->table} SET " . implode(', ', $sets) . " WHERE {$where}";
        $stmt = $this->connection->query($sql, $params);
        return $stmt->rowCount();
    }

    public function delete(): int
    {
        $where = $this->wheres ? implode(' AND ', $this->wheres) : '1=0';
        $sql = "DELETE FROM {$this->table} WHERE {$where}";
        $stmt = $this->connection->query($sql, $this->params);
        return $stmt->rowCount();
    }

    public function toSql(): string
    {
        $sql = "SELECT " . implode(', ', $this->columns) . " FROM {$this->table}";

        if ($this->joins) {
            $sql .= ' ' . implode(' ', $this->joins);
        }

        if ($this->wheres) {
            $sql .= ' WHERE ' . implode(' AND ', $this->wheres);
        }

        if ($this->groupBy) {
            $sql .= " GROUP BY {$this->groupBy}";
        }

        if ($this->having) {
            $sql .= " HAVING {$this->having}";
        }

        if ($this->orderBy) {
            $sql .= " ORDER BY {$this->orderBy}";
        }

        if ($this->limit !== null) {
            $sql .= " LIMIT {$this->limit}";
        }

        if ($this->offset !== null) {
            $sql .= " OFFSET {$this->offset}";
        }

        return $sql;
    }
}
