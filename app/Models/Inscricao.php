<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Inscricao extends Model
{
    use HasFactory;

    protected $fillable = [
        'atleta_id',
        'campeonato_id',
        'data_inscricao',
        'status',
    ];

    protected $table = 'inscricoes';

    public function atleta()
    {
        return $this->belongsTo(Atleta::class, 'atleta_id');
    }

    public function campeonato()
    {
        return $this->belongsTo(Campeonato::class, 'campeonato_id', 'id');
    }
}
