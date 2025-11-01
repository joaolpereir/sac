<?php

namespace App\Repositories;

use App\Models\Empresa;
use Illuminate\Support\Facades\Hash;
use App\Factories\EmpresaFactory;
use App\Observers\EmpresaLogger;

class EmpresaRepository
{
    protected $model;

    public function __construct(Empresa $empresa)
    {
        $this->model = $empresa;
    }

    public function create(array $data)
    {
        $empresa = EmpresaFactory::make($data);
        $empresa->save();

        $logger = new EmpresaLogger();
        $logger->created($empresa);

        return $empresa;
    }

    public function findByEmail(string $email)
    {
        return $this->model->where('email', $email)->first();
    }

    public function getById(int $id): ?Empresa
    {
        return Empresa::find($id);
    }

    public function updateDados(int $id, array $data): bool
    {
        $empresa = Empresa::find($id);
        if (!$empresa) return false;

        $campos = [
            'nome_empresa', 'email', 'cnpj', 'telefone',
            'cep', 'endereco', 'numero', 'cidade', 'estado',
            'instagram', 'descricao'
        ];

        foreach ($campos as $campo) {
            if (array_key_exists($campo, $data)) {
                $empresa->$campo = $data[$campo];
            }
        }

        $logger = new EmpresaLogger();
        $logger->updated($empresa);

        return $empresa->save();
    }


    public function updateSenha(int $id, string $novaSenha): bool
    {
        $empresa = Empresa::find($id);
        if (!$empresa) return false;

        $empresa->password = Hash::make($novaSenha);
        return $empresa->save();
    }
}
