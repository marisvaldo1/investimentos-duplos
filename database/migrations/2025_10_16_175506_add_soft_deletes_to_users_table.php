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
        Schema::table('users', function (Blueprint $table) {
            // Campos de soft delete
            $table->boolean('excluido')->default(false)->after('updated_at');
            $table->timestamp('data_exclusao')->nullable()->after('excluido');

            // Coluna que representa o usuário que realizou a exclusão lógica
            // Usando id_usuario_exclusao para consistência com o padrão em português
            // e foreignId para convenção do Laravel.
            $table->foreignId('id_usuario_exclusao') // <-- Este é o novo nome e tipo
                ->nullable()
                ->constrained('users') // Referencia a própria tabela 'users'
                ->onDelete('set null') // Se o usuário que excluiu for deletado, seta para null
                ->after('data_exclusao'); // Posição após data_exclusao
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Primeiro, dropar a chave estrangeira explicitamente
            $table->dropForeign(['id_usuario_exclusao']); // <-- Apenas este nome agora!

            // Depois, dropar as colunas
            $table->dropColumn(['excluido', 'data_exclusao', 'id_usuario_exclusao']); // <-- Apenas estes nomes agora!
        });
    }
};
