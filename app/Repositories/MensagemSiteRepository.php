<?php
namespace App\Repositories;

use App\Models\MensagemSite;

class MensagemSiteRepository
{
    protected $model;

    public function __construct(MensagemSite $model)
    {
        $this->model = $model;
    }

    public function criar(array $dados): MensagemSite
    {
        return $this->model->create($dados);
    }

    public function listar()
    {
        return $this->model->orderBy('data_envio', 'desc')->get();
    }
}
