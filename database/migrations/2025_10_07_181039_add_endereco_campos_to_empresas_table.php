<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('mensagens', function (Blueprint $table) {
            $table->unsignedBigInteger('empresa_id')->nullable()->after('campeonato_id');
            $table->enum('remetente_tipo', ['atleta', 'empresa'])->default('atleta')->after('atleta_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('mensagem', function (Blueprint $table) {
            //
        });
    }
};
