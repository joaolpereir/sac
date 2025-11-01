<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Agendamento extends Model
{
    use HasFactory;

    protected $fillable = [
        'arena_id',
        'atleta_id',
        'data',
        'horario',
    ];

    public function arena()
    {
        return $this->belongsTo(Arena::class);
    }

    public function atleta()
    {
        return $this->belongsTo(Atleta::class);
    }
}
