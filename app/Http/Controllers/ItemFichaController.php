<?php

namespace App\Http\Controllers;

use App\Models\Itens_da_ficha;
use Illuminate\Http\Request;

class ItemFichaController extends Controller
{
    public function add_item(Request $request)
    {
        $request->validate([
            'exercicio_id' => 'required',
            'serie' => 'required',
            'repeticoes' => 'required',
            'carga' => 'required',
        ]);



        $ficha = new Itens_da_ficha();
        $ficha->exercicio_id = $request->exercicio_id;
        $ficha->serie = $request->serie;
        $ficha->repeticoes = $request->repeticoes;
        $ficha->carga = $request->carga;
        $ficha->save();


        return response()->json(['ok' => 'ficha cadastrada com sucesso!', 'erro' => 'n'], 200);
    }


}
