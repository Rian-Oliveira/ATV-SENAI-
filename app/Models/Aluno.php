<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\File;


class Aluno extends Model
{
    protected $table = 'alunos';

    protected $fillable = [
        'cadastro_id',
        'cpf',
        'data_nascimento',
        'peso',
        'altura'
    ];

    public function cadastro()
    {
        return $this->belongsTo(Cadastro::class, 'cadastro_id');
    }

    public static function salvaPdf($id)
    {
        $aluno = self::find($id);

        if (!$aluno) {
            return response()->json(['error' => 'Aluno não encontrado'], 404);
        }

        $pdf = Pdf::loadView('enviapdf', ['aluno' => $aluno]);

        $output = $pdf->output();

        $caminho = public_path('pdfs/teste.pdf');

        if (!File::exists(public_path('pdfs'))) {
            File::makeDirectory(public_path('pdfs'), 0755, true);
        }

        file_put_contents($caminho, $output);

        return response()->json([
            'message' => 'PDF gerado e salvo com sucesso!',
            'caminho' => asset('pdfs/teste.pdf')
        ]);
    }
}
