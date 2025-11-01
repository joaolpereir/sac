<?php

namespace App\Repositories;

use App\Models\Arena;

class ArenaRepository
{
    public function allByEmpresa($empresaId, $filters = [])
    {
        return Arena::where('empresa_id', $empresaId)
            ->when(!empty($filters['nome']), function ($q) use ($filters) {
                $q->where('nome', 'like', "%{$filters['nome']}%");
            })
            ->latest()
            ->get();
    }

    public function find($id)
    {
        return Arena::findOrFail($id);
    }

    public function create(array $data)
    {
        return Arena::create($data);
    }

    public function update(Arena $arena, array $data)
    {
        $arena->update($data);
        return $arena;
    }

    public function delete(Arena $arena)
    {
        $arena->agendamentos()->delete();
        return $arena->delete();
    }
}
