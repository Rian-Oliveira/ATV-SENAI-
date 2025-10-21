<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Treinador;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('treinador', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cadastro_id')
                ->constrained('cadastro')
                ->onDelete('cascade');
            $table->date('data_nascimento');
            $table->string('registro_profissional')->unique(); // CREF
            $table->string('formacao')->nullable();
            $table->enum('genero', ['masculino', 'feminino']);
            $table->string('cpf')->unique();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('treinador');
    }

};
