<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration {

    public function up(): void
    {
        Schema::create('user_token', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('token');
            $table->timestamp('valido_ate');
            $table->foreign('user_id')
                ->references('id')
                ->on('cadastro')
                ->onDelete('cascade');
            $table->timestamps();
        });
    }


    public function down(): void
    {
        Schema::table('user_token', function (Blueprint $table) {

            // $table->dropForeign(['user_token']);
        });

        Schema::dropIfExists('user_token');
    }
};
