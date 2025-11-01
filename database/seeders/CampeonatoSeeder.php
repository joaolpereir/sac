<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Empresa;
use Carbon\Carbon;

class CampeonatoSeeder extends Seeder
{
   public function run(): void
    {
        $empresas = Empresa::all(); // Pega todas as empresas cadastradas
        $modalidades = ['Futebol', 'Vôlei', 'Basquete', 'Futevôlei', 'Natação'];

        foreach ($empresas as $empresa) {
            for ($i = 1; $i <= 20; $i++) {
                $modalidade = $modalidades[array_rand($modalidades)];
                $nome = 'Campeonato ' . $modalidade . ' ' . $i;
                $local = 'Local ' . rand(1, 20);

                // Algumas datas no passado, outras no futuro
                $data = rand(0,1) ? Carbon::now()->subDays(rand(1, 90)) : Carbon::now()->addDays(rand(1, 90));

                DB::table('campeonatos')->insert([
                    'nome' => $nome,
                    'local' => $local,
                    'data' => $data->format('Y-m-d'),
                    'premiacao' => 'Medalha + Troféu',
                    'descricao' => 'Descrição do ' . $nome,
                    'imagem' => null,
                    'empresa_id' => $empresa->id,
                    'modalidade' => $modalidade,
                    'data_envio' => now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
