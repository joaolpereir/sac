<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mensagem extends Model
{
    protected $table = 'mensagens';

    protected $fillable = ['campeonato_id', 'atleta_id', 'conteudo','remetente_tipo','empresa_id'];

    public function campeonato()
    {
        return $this->belongsTo(Campeonato::class);
    }

    public function atleta()
    {
        return $this->belongsTo(Atleta::class);
    }
}
