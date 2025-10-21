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
        Schema::create('exercicio', function (Blueprint $table) {
            $table->id();
            $table->text('nome'); 
            $table->string('descricao'); 
            $table->string('imagem'); 
            $table->string('grupo_muscular');
            $table->enum('dificuldade', ['iniciante', 'intermediario', 'avancado']);
            $table->string('video_url');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exercicio');
    }
};
