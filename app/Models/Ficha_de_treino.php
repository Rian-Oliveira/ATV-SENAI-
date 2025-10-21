<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Ficha_de_treino extends Model
{
    protected $table = 'ficha_completa';

    protected $fillable = [
        'aluno_id',
        'treinador_id',
        'titulo',
        'descricao',
        'itens_id'
    ];

    public function aluno()
    {
        return $this->belongsTo(\App\Models\Aluno::class, 'aluno_id', 'id');
    }

    public function treinador()
    {
        return $this->belongsTo(\App\Models\Treinador::class, 'treinador_id', 'id');
    }


    public function itens()
    {
        return $this->hasMany(\App\Models\Exercicio::class, 'ficha_id');
    }
}
