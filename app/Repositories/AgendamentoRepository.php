<?php

namespace App\Repositories;

use App\Models\Agendamento;

class AgendamentoRepository
{
    protected $model;

    public function __construct(Agendamento $model)
    {
        $this->model = $model;
    }

    public function create(array $data)
    {
        return $this->model->create($data);
    }

    public function exists(array $data)
    {
        return $this->model
            ->where('arena_id', $data['arena_id'])
            ->where('data', $data['data'])
            ->where('horario', $data['horario'])
            ->exists();
    }

    public function getByArena($arenaId)
    {
        return $this->model->where('arena_id', $arenaId)->get();
    }
}
