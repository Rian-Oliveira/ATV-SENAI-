<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Itens_da_ficha extends Model
{
    protected $table = 'itens_ficha';

    protected $fillable = [
        'exercicio_id',
        'serie',
        'repeticoes',
        'carga'
    ];

    public function exercicio()
    {
        return $this->belongsTo(Exercicio::class, 'exercicio_id');
    }
}
