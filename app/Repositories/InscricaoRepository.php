<?php

namespace App\Repositories;

use App\Models\Inscricao;

class InscricaoRepository
{
    public function create(array $data)
    {
        return Inscricao::create($data);
    }

    public function deleteByAtletaECampeonato($atletaId, $campeonatoId)
    {
        return Inscricao::where('atleta_id', $atletaId)
                        ->where('campeonato_id', $campeonatoId)
                        ->delete();
    }

    public function updateStatus(int $inscricaoId, string $status): Inscricao
    {
        $inscricao = Inscricao::findOrFail($inscricaoId);
        $inscricao->status = $status;
        $inscricao->save();

        return $inscricao;
    }
}
