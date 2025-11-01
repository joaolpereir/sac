<?php

namespace App\Repositories;

use App\Models\Campeonato;

class CampeonatoRepository
{
    public function all()
    {
        return Campeonato::orderByDesc('id')->get();
    }

    public function find($id)
    {
        return Campeonato::findOrFail($id);
    }

    public function create(array $data)
    {
        return Campeonato::create($data);
    }

    public function allByEmpresa($empresaId)
    {
        return Campeonato::where('empresa_id', $empresaId)
                        ->orderBy('data', 'asc')
                        ->get();
    }


    public function update(Campeonato $campeonato, array $data)
    {
        $campeonato->update($data);
        return $campeonato;
    }

    public function delete(Campeonato $campeonato)
    {
        return $campeonato->delete();
    }

        public function getByMonthYear(int $month, int $year)
    {
        return Campeonato::withCount('inscricoes')
            ->whereMonth('data', $month)
            ->whereYear('data', $year)
            ->orderBy('data', 'asc')
            ->get();
    }

    public function getNextMonth(int $month, int $year)
    {
        $nextMonth = $month == 12 ? 1 : $month + 1;
        $nextYear = $month == 12 ? $year + 1 : $year;

        return Campeonato::withCount('inscricoes')
            ->whereMonth('data', $nextMonth)
            ->whereYear('data', $nextYear)
            ->orderBy('data', 'asc')
            ->get();
    }

}
