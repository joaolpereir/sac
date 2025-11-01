<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Arena;
use App\Models\Agendamento;
use Carbon\Carbon;

class AgendamentoSeeder extends Seeder
{
    public function run()
    {
        $atletaIds = [1, 2, 3, 4, 5]; // IDs dos atletas
        $empresaIds = [1, 2, 3, 4, 5]; // IDs das empresas

        foreach ($empresaIds as $empresaId) {
            $arenas = Arena::where('empresa_id', $empresaId)->get();

            if ($arenas->isEmpty()) continue;

            foreach ($arenas as $arena) {
                $horariosUsados = []; // evita duplicidade por arena/data/horario

                foreach ($atletaIds as $atletaId) {
                    $i = 0;
                    while ($i < 10) {
                        $data = Carbon::today()->addDays(rand(0, 30))->format('Y-m-d');
                        $horario = sprintf('%02d:00', rand(8, 20));

                        $key = $data . '-' . $horario;

                        if (!in_array($key, $horariosUsados)) {
                            Agendamento::create([
                                'arena_id' => $arena->id,
                                'atleta_id' => $atletaId,
                                'data' => $data,
                                'horario' => $horario,
                            ]);
                            $horariosUsados[] = $key;
                            $i++;
                        }
                        // se já existe, tenta outro horário
                    }
                }
            }
        }
    }
}
