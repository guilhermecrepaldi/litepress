<?php

namespace LitePress\Database;

abstract class Migration
{
    protected Connection $connection;
    protected Schema $schema;

    public function __construct(Connection $connection)
    {
        $this->connection = $connection;
        $this->schema = new Schema($connection);
    }

    abstract public function up(): void;
    abstract public function down(): void;
}
