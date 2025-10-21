<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Treinador;
use App\Http\Controllers\ValidacaoController;
use App\Models\Aluno;

class TreinadorController extends Controller
{
    public function treinador_function(Request $request)
    {
        try {
            $validated = $request->validate([
                'cadastro_id' => 'required|exists:cadastro,id',
                'data_nascimento' => 'required|date',
                'registro_profissional' => 'required',
                'formacao' => 'required',
                'genero' => 'required',
                'cpf' => 'required|cpf',
                // outras validações aqui
            ]);

            if (Aluno::where('cadastro_id', $request->cadastro_id)->exists()) {
                return response()->json([
                    'erro' => 'Este usuário já está cadastrado como aluno e não pode ser treinador.'
                ], 422);
            }

            $treinador =  new Treinador();
            $treinador->cadastro_id = $request->cadastro_id;
            $treinador->data_nascimento = $request->data_nascimento;
            $treinador->registro_profissional = $request->registro_profissional;
            $treinador->formacao = $request->formacao;
            $treinador->genero = $request->genero;
            $treinador->cpf = str_replace(".", "", str_replace("-", "", $request->cpf));
            $treinador->save();

            if (Treinador::where('cadastro_id', $request->cadastro_id)->exists()) {
                return response()->json([
                    'erro' => 'Este usuário já está cadastrado como treinador.'
                ], 422);
            }

            return response()->json(["treinador" => $treinador, "erro" => "n"], 200);
        } catch (\Illuminate\Validation\ValidationException $e) {
            dd($e->errors());
        }
    }
    public function listarTreinadores()
    {
        try {
            $treinadores = Treinador::with('cadastro:id,name')
                ->get()
                ->map(function ($treinador) {
                    return [
                        'id' => $treinador->id,
                        'nome' => $treinador->cadastro->name ?? 'Sem nome'
                    ];
                });

            return response()->json($treinadores, 200);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Erro ao buscar treinadores',
                'msg' => $e->getMessage()
            ], 500);
        }
    }
}
