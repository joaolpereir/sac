<?php

namespace App\Observers;

use App\Models\Atleta;
use Illuminate\Support\Facades\Log;

class AtletaLogger
{
    public function created(Atleta $atleta): void
    {
        Log::info("Novo atleta registrado: {$atleta->nome} ({$atleta->email})");
    }

    public function updated(Atleta $atleta): void
    {
        Log::info("Dados do atleta atualizados: {$atleta->id} - {$atleta->nome}");
    }

    public function passwordUpdated(Atleta $atleta): void
    {
        Log::info("Senha do atleta atualizada: {$atleta->id} - {$atleta->nome}");
    }
}
