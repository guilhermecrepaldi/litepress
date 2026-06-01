<?php

return new class extends \LitePress\Database\Migration {
    public function up(): void
    {
        $this->schema->create('users', function ($table) {
            $table->id();
            $table->string('name', 100);
            $table->string('email')->unique();
            $table->string('password');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        $this->schema->drop('users');
    }
};
