<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('agendamentos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('arena_id');
            $table->unsignedBigInteger('atleta_id');
            $table->date('data');
            $table->time('horario');
            $table->timestamps();

            $table->foreign('arena_id')->references('id')->on('arenas')->onDelete('cascade');
            $table->foreign('atleta_id')->references('id')->on('atletas')->onDelete('cascade');

            $table->unique(['arena_id', 'data', 'horario']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agendamentos');
    }
};
