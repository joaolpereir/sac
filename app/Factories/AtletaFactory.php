<?php

namespace App\Factories;

use App\Models\Atleta;
use Illuminate\Support\Facades\Hash;

class AtletaFactory
{
    public static function make(array $data): Atleta
    {
        $atleta = new Atleta();

        $atleta->nome = $data['nome'] ?? '';
        $atleta->email = $data['email'] ?? '';
        $atleta->cpf = $data['cpf'] ?? '';
        $atleta->telefone = $data['telefone'] ?? null;
        $atleta->data_nascimento = $data['data_nascimento'] ?? null;
        $atleta->cep = $data['cep'] ?? null;
        $atleta->endereco = $data['endereco'] ?? null;
        $atleta->numero = $data['numero'] ?? null;
        $atleta->cidade = $data['cidade'] ?? null;
        $atleta->estado = $data['estado'] ?? null;
        $atleta->password = Hash::make($data['password'] ?? '123456');

        return $atleta;
    }
}
