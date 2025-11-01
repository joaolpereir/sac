<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AtletaSeeder extends Seeder
{
    public function run(): void
    {
        $atletas = [
            'Gabriel Silva', 'Lucas Oliveira', 'Pedro Santos', 'Matheus Costa', 'Rafael Pereira',
            'Gustavo Almeida', 'Felipe Rodrigues', 'Vinicius Ferreira', 'Bruno Carvalho', 'Thiago Lima',
            'Daniel Souza', 'Caio Martins', 'André Rocha', 'Rodrigo Mendes', 'Eduardo Gomes',
            'Henrique Ribeiro', 'João Paulo Nascimento', 'Carlos Henrique', 'Fernando Batista', 'Marcos Araújo',
            'Diego Pinto', 'Alexandre Cardoso', 'Leonardo Moreira', 'Murilo Fernandes', 'Victor Hugo',
            'Samuel Dias', 'Ricardo Lopes', 'Fábio Teixeira', 'João Vitor', 'Bruno Henrique'
        ];

        foreach ($atletas as $index => $nome) {
            $cpf = str_pad($index + 10000000001, 11, '0', STR_PAD_LEFT);
            DB::table('atletas')->insert([
                'nome' => $nome,
                'email' => strtolower(str_replace(' ', '.', $nome)) . '@email.com',
                'cpf' => $cpf,
                'password' => Hash::make('123456'),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
