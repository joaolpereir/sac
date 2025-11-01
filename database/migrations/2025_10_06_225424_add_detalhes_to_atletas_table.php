<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('atletas', function (Blueprint $table) {
            $table->string('telefone', 20)->nullable()->after('cpf');
            $table->date('data_nascimento')->nullable()->after('telefone');
            $table->string('cep', 15)->nullable()->after('data_nascimento');
            $table->string('endereco', 255)->nullable()->after('cep');
            $table->string('cidade', 100)->nullable()->after('endereco');
            $table->string('estado', 50)->nullable()->after('cidade');
        });
    }

    public function down(): void
    {
        Schema::table('atletas', function (Blueprint $table) {
            $table->dropColumn(['telefone', 'data_nascimento', 'cep', 'endereco', 'cidade', 'estado']);
        });
    }
};
