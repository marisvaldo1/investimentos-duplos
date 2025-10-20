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
        Schema::create('moedas_cotacao', function (Blueprint $table) {
            $table->id();
            $table->string('simbolo', 10)->unique(); // BTC, ETH, BNB, etc
            $table->string('nome', 100); // Bitcoin, Ethereum, etc
            $table->decimal('preco_atual', 20, 8)->default(0);
            $table->decimal('variacao_24h', 10, 2)->default(0); // Percentual
            $table->decimal('volume_24h', 20, 2)->default(0);
            $table->decimal('market_cap', 20, 2)->nullable();
            $table->boolean('ativo')->default(true);
            $table->timestamp('ultima_atualizacao')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('moedas_cotacao');
    }
};
