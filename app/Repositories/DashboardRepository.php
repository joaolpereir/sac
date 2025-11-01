<?php

namespace App\Repositories;

use App\Models\Agendamento;
use App\Models\Campeonato;
use Carbon\Carbon;

class DashboardRepository
{
    public function campeonatosDoMes($empresaId, $mes = null, $ano = null)
    {
        $mes = $mes ?? Carbon::now()->month;
        $ano = $ano ?? Carbon::now()->year;

        return Campeonato::with('inscricoes')
            ->where('empresa_id', $empresaId)
            ->whereYear('data', $ano)
            ->whereMonth('data', $mes)
            ->get();
    }

    public function campeonatosProximoMes($empresaId)
    {
        $proximoMes = Carbon::now()->addMonth();
        return Campeonato::with('inscricoes')
            ->where('empresa_id', $empresaId)
            ->whereYear('data', $proximoMes->year)
            ->whereMonth('data', $proximoMes->month)
            ->get();
    }

    public function totalCampeonatosDoMes($empresaId, $mes = null, $ano = null)
    {
        return $this->campeonatosDoMes($empresaId, $mes, $ano)->count();
    }

    public function totalInscricoesDoMes($empresaId, $mes = null, $ano = null)
    {
        return $this->campeonatosDoMes($empresaId, $mes, $ano)->sum(function ($campeonato) {
            return $campeonato->inscricoes->count();
        });
    }

        public function agendamentosDoMes(int $empresaId, int $mes, int $ano)
    {
        return Agendamento::with('atleta', 'arena')
            ->whereHas('arena', fn($q) => $q->where('empresa_id', $empresaId))
            ->whereMonth('data', $mes)
            ->whereYear('data', $ano)
            ->orderBy('data')
            ->orderBy('horario')
            ->get();
    }
    public function totalAgendamentosDoMes(int $empresaId, int $mes, int $ano)
    {
        return $this->agendamentosDoMes($empresaId, $mes, $ano)->count();
    }


}
