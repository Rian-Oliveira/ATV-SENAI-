<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Exercicio extends Model
{
    protected $table = 'exercicio';

    protected $fillable = [
        'nome',
        'descricao',
        'imagem',
        'grupo_muscular',
        'dificuldade',
        'video_url'
    ];
}
