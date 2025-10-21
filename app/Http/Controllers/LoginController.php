<?php

namespace App\Http\Controllers;

use App\Models\Cadastro;
use App\Models\Usertoken;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\Aluno;

class LoginController extends Controller
{
    public function login_token(Request $request)
    {
        $request->validate([
            'email' => 'required',
            'password' => 'required'
        ]);

        $usuario = Cadastro::where('email', $request->email)->first();

        if (!$usuario) {
            return response()->json(['erro' => 'Usuário não encontrado.'], 404);
        }

        // Remove tokens antigos e gera um novo
        Usertoken::where("user_id", $usuario->id)->delete();
        $usertoken = new Usertoken();
        $usertoken->user_id = $usuario->id;
        $usertoken->token = md5($request->password . $request->email . Carbon::now());
        $usertoken->valido_ate = Carbon::now()->addDays(7);
        $usertoken->save();

        return response()->json([
            'mensagem' => 'Login realizado com sucesso.',
            'deu_bom' => 'S',
            'usuario' => [
                'nome' => $usuario->name,
                'email' => $usuario->email,
                'token' =>  $usertoken->token,
                'id' => $usuario->id,
                'tipo' => $usuario->tipo
            ]
        ]);
    }

    public function validarToken(Request $request)
    {
        $token = str_replace('Bearer ', '', $request->header('Authorization'));

        $userToken = Usertoken::where('token', $token)
            ->where('valido_ate', '>', Carbon::now())
            ->first();

        if (!$userToken) {
            return response()->json(['valido' => false, 'erro' => 'Token inválido ou expirado'], 401);
        }

        $usuario = Cadastro::find($userToken->user_id);

        if (!$usuario) {
            return response()->json(['valido' => false, 'erro' => 'Usuário não encontrado'], 404);
        }

        // Retorna válido sem checar tipo
        return response()->json([
            'valido' => true,
            'usuario' => [
                'id' => $usuario->id,
                'nome' => $usuario->name,
                'email' => $usuario->email,
                'tipo' => $usuario->tipo
            ]
        ]);
    }

    
}
