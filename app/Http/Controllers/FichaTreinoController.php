<?php

namespace App\Http\Controllers;

use App\Models\Cadastro;
use App\Models\Ficha_de_treino;
use Illuminate\Http\Request;
use App\Models\Itens_da_ficha;
use App\Models\Treinador;

class FichaTreinoController extends Controller
{
    public function add_ficha(Request $request)
    {
        $request->validate([
            'aluno_id' => 'required',
            'treinador_id' => 'required',
            'itens_id' => 'required|array',
            'titulo' => 'required',
            'descricao' => 'required',
        ]);

        $ficha = Ficha_de_treino::create([
            'aluno_id' => $request->aluno_id,
            'treinador_id' => $request->treinador_id,
            'titulo' => $request->titulo,
            'descricao' => $request->descricao
        ]);
        // Atualiza os exercícios para pertencer a essa ficha
        \App\Models\Exercicio::whereIn('id', $request->itens_id)
            ->update(['ficha_id' => $ficha->id]);

        return response()->json([
            'status' => 'success',
            'mensagem' => 'Ficha cadastrada com sucesso!',
        ], 200);
    }

    public function listarItens()
    {
        $itens = \App\Models\Exercicio::select('id', 'nome')->get();
        return response()->json($itens, 200);
    }

    public function listarFichas(Request $request)
    {
        $fichas = Ficha_de_treino::find($request->id);

        $treinador = Treinador::find($fichas->treinador_id);

        $cadastro = Cadastro::find($treinador->cadastro_id);

    }
}
