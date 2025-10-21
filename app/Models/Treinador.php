<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Treinador extends Model
{

    protected $table = 'treinador';

    protected $fillable = [
        'cadastro_id',
        'data_nascimento',
        'registro_profissional',
        'formacao',
        'genero',
        'cpf'
    ];

    public function cadastro()
    {
        return $this->belongsTo(Cadastro::class, 'cadastro_id');
    }
}
