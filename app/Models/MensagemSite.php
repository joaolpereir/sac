<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MensagemSite extends Model
{
    use HasFactory;

    protected $table = 'mensagens_site';

    protected $fillable = ['nome', 'email', 'mensagem'];
    public $timestamps = false;
}
