<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MoedaCotacao;
use Carbon\Carbon;

class MoedaCotacaoSeeder extends Seeder
{
    public function run()
    {
        $moedas = [
            [
                'simbolo' => 'BTC',
                'nome' => 'Bitcoin',
                'preco_atual' => 67500.00,
                'variacao_24h' => 2.45,
                'volume_24h' => 25000000000.00,
                'market_cap' => 1320000000000.00,
                'ativo' => true,
                'ultima_atualizacao' => Carbon::now(),
            ],
            [
                'simbolo' => 'ETH',
                'nome' => 'Ethereum',
                'preco_atual' => 3250.00,
                'variacao_24h' => 1.85,
                'volume_24h' => 12000000000.00,
                'market_cap' => 390000000000.00,
                'ativo' => true,
                'ultima_atualizacao' => Carbon::now(),
            ],
            [
                'simbolo' => 'BNB',
                'nome' => 'Binance Coin',
                'preco_atual' => 520.00,
                'variacao_24h' => 3.12,
                'volume_24h' => 1500000000.00,
                'market_cap' => 80000000000.00,
                'ativo' => true,
                'ultima_atualizacao' => Carbon::now(),
            ],
            [
                'simbolo' => 'XRP',
                'nome' => 'Ripple',
                'preco_atual' => 0.55,
                'variacao_24h' => -0.75,
                'volume_24h' => 1200000000.00,
                'market_cap' => 30000000000.00,
                'ativo' => true,
                'ultima_atualizacao' => Carbon::now(),
            ],
            [
                'simbolo' => 'SOL',
                'nome' => 'Solana',
                'preco_atual' => 145.00,
                'variacao_24h' => 5.25,
                'volume_24h' => 2500000000.00,
                'market_cap' => 65000000000.00,
                'ativo' => true,
                'ultima_atualizacao' => Carbon::now(),
            ],
            [
                'simbolo' => 'ADA',
                'nome' => 'Cardano',
                'preco_atual' => 0.35,
                'variacao_24h' => -1.20,
                'volume_24h' => 800000000.00,
                'market_cap' => 12000000000.00,
                'ativo' => true,
                'ultima_atualizacao' => Carbon::now(),
            ],
            [
                'simbolo' => 'DOGE',
                'nome' => 'Dogecoin',
                'preco_atual' => 0.08,
                'variacao_24h' => 4.50,
                'volume_24h' => 650000000.00,
                'market_cap' => 11000000000.00,
                'ativo' => true,
                'ultima_atualizacao' => Carbon::now(),
            ],
        ];

        foreach ($moedas as $moeda) {
            MoedaCotacao::create($moeda);
        }

        $this->command->info('7 moedas criadas com sucesso!');
    }
}
