<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Curso extends Model
{
    protected $fillable = [
        'nome',
        'slug',
        'descricao',
        'materias',
        'periodo',
        'imagem'
    ];

    protected $casts = [
        'materias' => 'array',
        'periodo' => 'array',
    ];
}