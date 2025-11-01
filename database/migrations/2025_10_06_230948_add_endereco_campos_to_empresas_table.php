<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('empresas', function (Blueprint $table) {
            // Endereço
            $table->string('telefone', 20)->nullable()->after('cnpj');
            $table->string('cep', 9)->nullable()->after('telefone');
            $table->string('endereco')->nullable()->after('cep');
            $table->string('numero', 10)->nullable()->after('endereco');
            $table->string('cidade', 100)->nullable()->after('numero');
            $table->string('estado', 50)->nullable()->after('cidade');

            // Informações extras
            $table->string('instagram')->nullable()->after('estado');
            $table->text('descricao')->nullable()->after('instagram');
        });
    }

    public function down(): void
    {
        Schema::table('empresas', function (Blueprint $table) {
            $table->dropColumn([
                'cep', 'endereco', 'numero', 'cidade', 'estado','telefone',
                'instagram', 'descricao'
            ]);
        });
    }
};
