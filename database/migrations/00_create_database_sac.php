<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Cria o banco de dados 'sac' se não existir
        DB::statement("CREATE DATABASE IF NOT EXISTS sac CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    }

    public function down(): void
    {
        // Remove o banco de dados 'sac'
        DB::statement("DROP DATABASE IF EXISTS sac");
    }
};
