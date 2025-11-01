<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('avaliacoes_site', function (Blueprint $table) {
            $table->id();
            $table->tinyInteger('nota')->comment('Quantidade de estrelas (1 a 5)');
            $table->text('comentario')->nullable();
            $table->timestamp('data_envio')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('avaliacoes_site');
    }
};
