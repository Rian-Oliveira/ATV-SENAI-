<?php

namespace App\Http\Controllers;

use App\Models\Cadastro;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Barryvdh\DomPDF\Facade\Pdf;

use App\Mail\WelcomeMail;
use Illuminate\Support\Facades\Mail;

class CadastroController extends Controller
{
    public function register(Request $request)
    {

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255',
            'password' => 'required|string',
            'tipo' => 'required|in:aluno,treinador',
        ]);

        $user = new Cadastro();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->tipo = $request->tipo;
        $user->codigo = (string) rand(1000, 9999);

        $user->save();

        session(['cadastro' => $user]);  // salva na sessão
        Mail::to($user->email)->send(new WelcomeMail($user));


        return response()->json(['ok' => ' tudo certinho', 'deu_bom' => 'S', 'id' => $user->id,], 200);
    }

    public function vem_pdf(Request $request)
    {

        $data = [];
        $data['cadastro'] = Cadastro::get()->all();
        $pdf = Pdf::loadView('primeiropdf', $data);
        return $pdf->download('nome_arquivo.pdf');
    }

    public function listarUser()
    {
        try {
            $alunos = Cadastro::with('id')
                ->get()
                ->map(function ($cadastro) {
                    return [ 
                        'id' => $cadastro->id,
                        'nome' => $cadastro->name,
                        'mail' => $cadastro->mail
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

    public function editar_user(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255',
            'password' => 'required|string',
            'tipo' => 'required|in:aluno,treinador',
        ]);

        try {

            $aluno = Cadastro::findOrFail($id);

            $aluno->name = $request->name;
            $aluno->mail = $request->mail;
            $aluno->password = $request->password;
            $aluno->tipo = $request->tipo;
            $aluno->save();

            return response()->json([
                'erro' => 'n',
                'data' => 'Aluno atualizado com sucesso!',
                'aluno' => [
                    'id' => $aluno->id,
                    'name' => $aluno->name,
                    'mail' => $aluno->mail,
                    'password' => $aluno->password,
                    'tipo' => $aluno->tipo,
                ]
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'erro' => 's',
                'data' => $e->getMessage(),
            ], 500);
        }
    }


    public function deletar_usuario($id)
    {
        try {
            Cadastro::findOrFail($id)->delete();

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
}
