<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AvaliacaoSite extends Model
{
    use HasFactory;

    protected $table = 'avaliacoes_site';

    protected $fillable = ['nota', 'comentario'];
    public $timestamps = false;
}
