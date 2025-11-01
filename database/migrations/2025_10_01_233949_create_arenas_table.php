<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('arenas', function (Blueprint $table) {
            $table->id();
            $table->string('nome', 100);
            $table->string('endereco', 150);
            $table->string('cidade_estado', 100);
            $table->string('modalidade', 50);
            $table->text('descricao');
            $table->string('imagem', 255)->nullable();
            $table->unsignedBigInteger('empresa_id');
            $table->timestamps();

            $table->foreign('empresa_id')->references('id')->on('empresas')->onDelete('cascade');
        });
    }

    public function down(): void {
        Schema::dropIfExists('arenas');
    }
};
