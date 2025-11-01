<?php

namespace App\Factories;

use App\Models\Empresa;
use Illuminate\Support\Facades\Hash;

class EmpresaFactory
{
    public static function make(array $data): Empresa
    {
        $empresa = new Empresa();

        $empresa->nome_empresa = $data['nome_empresa'] ?? '';
        $empresa->email = $data['email'] ?? '';
        $empresa->cnpj = $data['cnpj'] ?? '';
        $empresa->telefone = $data['telefone'] ?? null;
        $empresa->cep = $data['cep'] ?? null;
        $empresa->endereco = $data['endereco'] ?? null;
        $empresa->numero = $data['numero'] ?? null;
        $empresa->cidade = $data['cidade'] ?? null;
        $empresa->estado = $data['estado'] ?? null;
        $empresa->instagram = $data['instagram'] ?? null;
        $empresa->descricao = $data['descricao'] ?? null;
        $empresa->password = Hash::make($data['password'] ?? '123456');

        return $empresa;
    }
}
