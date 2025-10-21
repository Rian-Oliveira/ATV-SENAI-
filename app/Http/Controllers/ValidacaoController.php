<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Aluno;
use App\Models\Treinador;
use App\Models\User;
use App\Models\Cadastro;
use Barryvdh\DomPDF\Facade\Pdf;

class ValidacaoController extends Controller
{
    public function validacao(Request $request)
    {
        try {
            $validated = $request->validate([
                'cadastro_id' => 'required|exists:cadastro,id',
                'cpf' => 'required|cpf',
                'data_nascimento' => 'required|date',
                'peso' => 'required',
                'altura' => 'required'
                // outras validações aqui
            ]);

            if (Treinador::where('cadastro_id', $request->cadastro_id)->exists()) {
                return response()->json([
                    'erro' => 'Este usuário já está cadastrado como treinador e não pode ser aluno.'
                ], 422);
            }

            $alunos =  new Aluno();
            $alunos->cadastro_id = $request->cadastro_id;
            $alunos->cpf = str_replace(".", "", str_replace("-", "", $request->cpf));
            $alunos->data_nascimento = $request->data_nascimento;
            $alunos->peso = $request->peso;
            $alunos->altura = $request->altura;

            $alunos->save();

            return response()->json(["aluno" => $alunos, "erro" => "n"], 200);
        } catch (\Illuminate\Validation\ValidationException $e) {
            dd($e->errors());
        }
    }

    public function retorna_alunos()
    {
        $alunos = Aluno::all()->map(function ($a) {
            $user = Cadastro::find($a->cadastro_id);

            return [
                'id' => $a->id,
                'name' => $user->name ?? 'Sem nome',
                'cpf' => $a->cpf,
                'data_nascimento' => $a->data_nascimento,
                'peso' => $a->peso,
                'altura' => $a->altura,
            ];
        });

        return response()->json([
            "data" => $alunos
        ], 200);
    }


    // Retornar todos os alunos
    public function listarAlunos()
    {
        try {
            $alunos = Aluno::with('cadastro:id,name')
                ->get()
                ->map(function ($aluno) {
                    return [
                        'id' => $aluno->id,
                        'nome' => $aluno->cadastro->name ?? 'Sem nome'
                    ];
                });

            return response()->json($alunos, 200);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Erro ao buscar alunos',
                'msg' => $e->getMessage()
            ], 500);
        }
    }


    public function editar_aluno(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'cpf' => 'required|cpf',
            'data_nascimento' => 'required|date',
            'peso' => 'required|numeric',
            'altura' => 'required|numeric',
        ]);

        try {
            // Atualiza tabela alunos
            $aluno = Aluno::findOrFail($id);
            $aluno->cpf = str_replace([".", "-"], "", $request->cpf);
            $aluno->data_nascimento = $request->data_nascimento;
            $aluno->peso = $request->peso;
            $aluno->altura = $request->altura;
            $aluno->save();

            // Atualiza tabela cadastro (nome)
            $cadastro = Cadastro::findOrFail($aluno->cadastro_id);
            $cadastro->name = $request->name;
            $cadastro->save();

            return response()->json([
                'erro' => 'n',
                'data' => 'Aluno atualizado com sucesso!',
                'aluno' => [
                    'id' => $aluno->id,
                    'name' => $cadastro->name,
                    'cpf' => $aluno->cpf,
                    'data_nascimento' => $aluno->data_nascimento,
                    'peso' => $aluno->peso,
                    'altura' => $aluno->altura,
                ]
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'erro' => 's',
                'data' => $e->getMessage(),
            ], 500);
        }
    }



    public function mostrar_aluno($id)
    {
        try {
            $aluno = Aluno::with('cadastro:id,name')->findOrFail($id);

            return response()->json([
                'id' => $aluno->id,
                'name' => $aluno->cadastro->name ?? 'Sem nome',
                'cpf' => $aluno->cpf,
                'data_nascimento' => $aluno->data_nascimento,
                'peso' => $aluno->peso,
                'altura' => $aluno->altura,
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'erro' => 's',
                'data' => $e->getMessage()
            ], 404);
        }
    }




    public function deletar_aluno($id)
    {
        try {
            Aluno::findOrFail($id)->delete();

            return response()->json([
                'erro' => 'n',
                'data' => 'Aluno deletado com sucesso!',
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'erro' => 's',
                'data' => $e->getMessage(),
            ], 500);
        }
    }


    public function gerarPdf($id)
    {
        $aluno = Aluno::find($id);

        if (!$aluno) {
            abort(404, "Aluno nao encontrado");
        }

        $data = ['aluno' => $aluno];

        $pdf = Pdf::loadView('enviapdf', $data);
        return $pdf->download('enviapdf' . $id . '.pdf');
    }
    public function gerar_todos_Pdf()
    {
        $alunos = Aluno::with('cadastro:id,name')->get()->map(function ($a) {
            return [
                'id' => $a->id,
                'name' => $a->cadastro->name ?? 'Sem nome',
                'cpf' => $a->cpf,
                'data_nascimento' => $a->data_nascimento,
                'peso' => $a->peso,
                'altura' => $a->altura
            ];
        });

        $pdf = Pdf::loadView('primeiropdf', ['alunos' => $alunos]);
        return $pdf->download('relatorio_alunos.pdf');
    }
}
