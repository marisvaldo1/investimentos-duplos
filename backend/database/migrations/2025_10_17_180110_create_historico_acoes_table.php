<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('historico_acoes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('usuario_id')->constrained('users')->onDelete('cascade');
            $table->string('acao', 200); // Ex: 'LOGIN', 'CRIAR_INVESTIMENTO'
            $table->string('modulo', 50); // Ex: 'AUTH', 'INVESTIMENTOS'
            $table->text('detalhes')->nullable();
            $table->string('ip', 45);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('historico_acoes');
    }
};
