<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ferramenta extends Model
{
    protected $fillable = [
        'nome',
        'marca',
        'categoria',
        'descricao',
        'preco',
        'quantidade',
        'imagem',

    ];
}
