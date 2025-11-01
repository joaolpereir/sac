<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('campeonatos', function (Blueprint $table) {
            $table->id();
            $table->string('nome', 100);
            $table->string('local', 100)->nullable();
            $table->date('data')->nullable();
            $table->string('premiacao', 100)->nullable();
            $table->text('descricao')->nullable();
            $table->string('imagem', 255)->nullable();
            $table->foreignId('empresa_id')->constrained('empresas')->onDelete('cascade');
            $table->timestamp('data_envio')->useCurrent();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('campeonatos');
    }
};
