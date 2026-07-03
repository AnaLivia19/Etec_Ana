<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Etec extends Model
{
    protected $fillable = [
        'nome',
        'historia',
        'missao',
        'visao',
        'valores',
        'endereco',
        'telefone',
        'email',
        'imagem'
    ];
}