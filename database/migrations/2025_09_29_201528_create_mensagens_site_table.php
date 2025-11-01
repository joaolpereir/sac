<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('mensagens_site', function (Blueprint $table) {
            $table->id();
            $table->string('nome', 100);
            $table->string('email', 100);
            $table->text('mensagem');
            $table->timestamp('data_envio')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mensagens_site');
    }
};
