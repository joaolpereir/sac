<?php

namespace App\Observers;

use App\Models\Empresa;
use Illuminate\Support\Facades\Log;

class EmpresaLogger
{
    public function created(Empresa $empresa): void
    {
        Log::info("Nova empresa registrada: {$empresa->nome_empresa} ({$empresa->email})");
    }

    public function updated(Empresa $empresa): void
    {
        Log::info("Empresa atualizada: {$empresa->id} - {$empresa->nome_empresa}");
    }
}
