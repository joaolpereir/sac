<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('inscricoes', function (Blueprint $table) {
            // Adiciona o campo 'status' após 'campeonato_id', pode ser null inicialmente
            $table->enum('status', ['presente', 'ausente'])->nullable()->after('campeonato_id');
        });
    }

    public function down(): void
    {
        Schema::table('inscricoes', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};
