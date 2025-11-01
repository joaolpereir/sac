<?php
namespace App\Repositories;

use App\Models\AvaliacaoSite;

class AvaliacaoSiteRepository
{
    protected $model;

    public function __construct(AvaliacaoSite $model)
    {
        $this->model = $model;
    }

    public function criar(array $dados): AvaliacaoSite
    {
        return $this->model->create($dados);
    }

    public function listar()
    {
        return $this->model->orderBy('data_envio', 'desc')->get();
    }

    public function mediaNotas(): float
    {
        return (float) $this->model->avg('nota');
    }
}
