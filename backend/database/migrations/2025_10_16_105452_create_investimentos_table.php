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
        Schema::create('investimentos', function (Blueprint $table) {
            $table->id();
            $table->string('ativo');
            $table->enum('tipo', ['CALL', 'PUT']);
            $table->decimal('cotacao_atual', 15, 8);
            $table->decimal('abertura', 15, 8);
            $table->decimal('tae', 15, 8);
            $table->decimal('strike', 15, 8);
            $table->decimal('distancia', 15, 8);
            $table->integer('prazo');
            $table->decimal('cripto', 15, 8);
            $table->decimal('premio_cripto', 15, 8);
            $table->decimal('premio_usd', 15, 8);
            $table->decimal('resultado_percentual', 15, 8);
            $table->date('data_exercicio');
            $table->integer('dias_exercicio');
            $table->boolean('exercido')->default(false);
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // Relaciona com a tabela 'users'
            $table->timestamps(); // Já inclui 'criado_em' e 'atualizado_em'
            // Adicione os campos de exclusão lógica
            $table->boolean('excluido')->default(false);
            $table->timestamp('data_exclusao')->nullable();
            $table->foreignId('usuario_exclusao_id')->nullable()->constrained('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('investimentos');
    }
};
