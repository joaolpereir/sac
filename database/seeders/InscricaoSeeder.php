<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Campeonato;
use App\Models\Atleta;
use Carbon\Carbon;

class InscricaoSeeder extends Seeder
{
    public function run(): void
    {
        $campeonatos = Campeonato::all();
        $atletas = Atleta::all();

        foreach ($campeonatos as $campeonato) {
            // Número aleatório de inscrições por campeonato (5 a 15)
            $numInscricoes = rand(5, 15);

            // Shuffle para pegar atletas diferentes
            $atletasShuffle = $atletas->shuffle()->take($numInscricoes);

            foreach ($atletasShuffle as $atleta) {
                DB::table('inscricoes')->insert([
                    'atleta_id' => $atleta->id,
                    'campeonato_id' => $campeonato->id,
                    'data_inscricao' => Carbon::now()->subDays(rand(0, 30))->format('Y-m-d H:i:s'),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
