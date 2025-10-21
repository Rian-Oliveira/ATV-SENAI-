<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('ficha_completa', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('aluno_id');
            $table->foreign('aluno_id', 'fk_ficha_completa_aluno')
                ->references('id')
                ->on('alunos')
                ->onDelete('cascade');

            $table->unsignedBigInteger('treinador_id');
            $table->foreign('treinador_id', 'fk_ficha_completa_treinador')
                ->references('id')
                ->on('treinador')
                ->onDelete('cascade');

            $table->unsignedBigInteger('itens_id');
            $table->foreign('itens_id', 'fk_ficha_completa_itens')
                ->references('id')
                ->on('itens_ficha')
                ->onDelete('cascade');

            $table->string('titulo');
            $table->string('descricao');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ficha_completa');
    }
};
