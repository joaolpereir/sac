<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Atleta extends Authenticatable
{
    use HasFactory;

    protected $fillable = [
        'nome',
        'email',
        'cpf',
        'password',
        'telefone',
        'data_nascimento',
        'cep',
        'endereco',
        'numero',
        'cidade',
        'estado',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function inscricoes()
    {
        return $this->hasMany(Inscricao::class, 'atleta_id', 'id');
    }

    public function campeonatos()
    {
        return $this->hasManyThrough(
            Campeonato::class,
            Inscricao::class,
            'atleta_id',
            'id',
            'id',
            'campeonato_id'
        );
    }
}
