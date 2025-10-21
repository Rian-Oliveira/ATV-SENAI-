<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\CadastroController;
use App\Http\Controllers\ExercicioController;
use App\Http\Controllers\FichaTreinoController;
use App\Http\Controllers\ItemFichaController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ValidacaoController;
use App\Http\Controllers\TreinadorController;
use App\Http\Middleware\Api_Auth;
use App\Models\Cadastro;

Route::get('/verifica/{id}', function ($id) {
    $cadastro = Cadastro::find($id);
    if (!$cadastro) {
        abort(404, 'Usuário não encontrado');
    }
    return view('mail.verifica', compact('cadastro'));
})->name('mail.verifica');



Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::post("/register", [CadastroController::class, 'register']);
Route::post('/login', [LoginController::class, 'login_token']);
Route::post('/validacao', [ValidacaoController::class, 'validacao']);
Route::post('/treinador', [TreinadorController::class, 'treinador_function']);
Route::get('/retorna_alunos', [ValidacaoController::class, 'retorna_alunos']);
Route::get('/validar_token', [LoginController::class, 'ValidarToken']);
Route::post('/vem_pdf', [CadastroController::class, 'vem_pdf']);


Route::post('/exercicio', [ExercicioController::class, 'add_exercicio']);
Route::get('/listar', [ExercicioController::class, 'listar']);
Route::post('/ficha_treino', [FichaTreinoController::class, 'add_ficha']);
Route::get('/listarItens', [FichaTreinoController::class, 'listarItens']);
Route::post('/item_ficha', [ItemFichaController::class, 'add_item']);
Route::get('/fichas', [FichaTreinoController::class, 'listarFichas']);
// Alunos (CRUD)
Route::get('/alunos', [ValidacaoController::class, 'retorna_alunos']);  // lista todos
Route::get('/alunos/{id}', [ValidacaoController::class, 'mostrar_aluno']); // mostrar aluno específico
Route::post('/alunos', [ValidacaoController::class, 'validacao']); // cadastrar aluno
Route::put('/alunos/{id}', [ValidacaoController::class, 'editar_aluno']); // editar aluno
Route::delete('/alunos/{id}', [ValidacaoController::class, 'deletar_aluno']); // deletar aluno
Route::get('/alunos/pdf', [ValidacaoController::class, 'gerarPDF']);
Route::get('/alunos/pdf/{id}', [ValidacaoController::class, 'gerarPdf'])->name('alunos.pdf');
Route::get('gerar_todos_Pdf', [ValidacaoController::class, 'gerar_todos_Pdf']);


Route::get('listarUser', [CadastroController::class, 'listarUser']);
Route::put('editar_user', [CadastroController::class, 'editar_user']);
Route::delete('deletar_usuario', [CadastroController::class, 'deletar_usuario']);



Route::get('/alunos', [ValidacaoController::class, 'listarAlunos']);

Route::get('/treinadores', [TreinadorController::class, 'listarTreinadores']);

// Rotas que precisam de autenticação
Route::middleware(['api_auth'])->group(function () {

    // 🔒 Rotas exclusivas para treinador
    Route::middleware(['tipo:treinador'])->group(function () {});

    // 🔒 Rotas exclusivas para aluno
    Route::middleware(['tipo:aluno'])->group(function () {
        // Aqui você coloca as rotas só para alunos
    });
});
