<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Exercicio;
use App\Models\Ficha_de_treino;

class ExercicioController extends Controller
{
    public function add_exercicio(Request $request)
    {
        // Validação dos dados
        $request->validate([
            'nome' => 'required',
            'descricao' => 'required|string',
            'grupo_muscular' => 'required|string',
            'dificuldade' => 'required|in:iniciante,intermediario,avancado',
            'video_url' => 'required|url',
            'imagem' => 'required|file|mimes:jpg,png,jpeg|max:2048',
        ]);

        $path = $request->file('imagem')->store('exercicios', 'public');

        // Criação no banco
        $exercicio = Exercicio::create([
            'nome' => $request->nome,
            'descricao' => $request->descricao,
            'grupo_muscular' => $request->grupo_muscular,
            'dificuldade' => $request->dificuldade,
            'video_url' => $request->video_url,
            'imagem' => $path,
        ]);

        $exercicio->imagem_url = asset('storage/' . $exercicio->imagem);


        return response()->json([
            'deu_bom' => 's',
            'message' => 'Exercício cadastrado com sucesso!',
            'data'    => $exercicio
        ], 201);
    }

    public function index()
    {
        return Exercicio::all();
    }

    public function listar()
    {
        try {
            $exercicios = Exercicio::select('id', 'nome')->get();

            return response()->json([
                'deu_bom' => 'S',
                'exercicios' => $exercicios
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'deu_bom' => 'N',
                'message' => 'Erro ao listar exercícios',
                'erro' => $e->getMessage()
            ], 500);
        }
    }

    public function listarFichas()
    {
        $fichas = Ficha_de_treino::with(['aluno', 'treinador', 'itens'])->get();

        $resultado = $fichas->map(function ($ficha) {
            return [
                'id' => $ficha->id,
                'titulo' => $ficha->titulo,
                'descricao' => $ficha->descricao,
                'aluno' => $ficha->aluno
                    ? ['id' => $ficha->aluno->id, 'nome' => $ficha->aluno->nome]
                    : null,
                'treinador' => $ficha->treinador
                    ? ['id' => $ficha->treinador->id, 'nome' => $ficha->treinador->nome]
                    : null,
                'itens' => $ficha->itens
                    ? $ficha->itens->map(function ($exercicio) {
                        return [
                            'id' => $exercicio->id,
                            'nome' => $exercicio->nome,
                            'series' => $exercicio->series ?? 0,
                            'repeticoes' => $exercicio->repeticoes ?? 0,
                            'carga' => $exercicio->carga ?? '0kg',
                            'imagem_url' => $exercicio->imagem
                                ? asset('storage/' . $exercicio->imagem)
                                : null,
                        ];
                    })
                    : [],
            ];
        });

        return response()->json($resultado);
    }
}
