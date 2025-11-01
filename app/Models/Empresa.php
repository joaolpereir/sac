<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Empresa extends Authenticatable
{
    use HasFactory;

    protected $table = 'empresas';

    protected $fillable = [
        'nome_empresa',
        'email',
        'cnpj',
        'telefone',
        'cep',
        'endereco',
        'numero',
        'cidade',
        'estado',
        'instagram',
        'descricao',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];
}
