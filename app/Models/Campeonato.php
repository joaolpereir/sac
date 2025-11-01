<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Campeonato extends Model
{
    use HasFactory;

    protected $fillable = [
        'nome',
        'local',
        'data',
        'premiacao',
        'descricao',
        'imagem',
        'modalidade',
        'empresa_id',
        'data_envio',
    ];

    public function empresa()
    {
        return $this->belongsTo(Empresa::class, 'empresa_id');
    }

    public function inscricoes()
    {
        return $this->hasMany(Inscricao::class, 'campeonato_id', 'id');
    }

}
