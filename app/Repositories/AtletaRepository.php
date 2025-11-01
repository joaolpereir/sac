<?php

namespace App\Repositories;

use App\Models\Atleta;
use Illuminate\Support\Facades\Hash;
use App\Factories\AtletaFactory;
use App\Observers\AtletaLogger;

class AtletaRepository
{
    protected $model;

    public function __construct(Atleta $atleta)
    {
        $this->model = $atleta;
    }

    public function create(array $data)
    {
        $atleta = AtletaFactory::make($data);
        $atleta->save();

        $logger = new AtletaLogger();
        $logger->created($atleta);

        return $atleta;
    }


    public function findByEmail(string $email)
    {
        return $this->model->where('email', $email)->first();
    }

    public function updateDados(int $id, array $data): bool
    {
        $atleta = Atleta::find($id);
        if (!$atleta) return false;

        $campos = [
            'nome', 'email', 'cpf',
            'telefone', 'data_nascimento',
            'cep', 'endereco', 'numero', 'cidade', 'estado'
        ];

        foreach ($campos as $campo) {
            if (array_key_exists($campo, $data)) {
                $atleta->$campo = $data[$campo];
            }
        }

        $logger = new AtletaLogger();
        $logger->updated($atleta);

        return $atleta->save();
    }



    public function updateSenha(int $id, string $novaSenha): bool
    {
        $atleta = Atleta::find($id);
        if (!$atleta) return false;

        $atleta->password = Hash::make($novaSenha);

        $logger = new AtletaLogger();
        $logger->passwordUpdated($atleta);

        return $atleta->save();
    }

}
