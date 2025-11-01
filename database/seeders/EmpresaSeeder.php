<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class EmpresaSeeder extends Seeder
{
    public function run(): void
    {
        $empresas = [
            ['nome_empresa' => 'EsporteMax', 'email' => 'contato@esportemax.com', 'cnpj' => '12345678000101'],
            ['nome_empresa' => 'AtletaPro', 'email' => 'contato@atletapro.com', 'cnpj' => '23456789000102'],
            ['nome_empresa' => 'FitnessCorp', 'email' => 'contato@fitnesscorp.com', 'cnpj' => '34567890000103'],
            ['nome_empresa' => 'RunFast', 'email' => 'contato@runfast.com', 'cnpj' => '45678901000104'],
            ['nome_empresa' => 'VivaEsportes', 'email' => 'contato@vivaesportes.com', 'cnpj' => '56789012000105'],
        ];

        foreach ($empresas as $empresa) {
            DB::table('empresas')->insert([
                'nome_empresa' => $empresa['nome_empresa'],
                'email' => $empresa['email'],
                'cnpj' => $empresa['cnpj'],
                'password' => Hash::make('123456'),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
