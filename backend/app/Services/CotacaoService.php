<?php

namespace App\Services;

use App\Models\MoedaCotacao;
use Illuminate\Support\Facades\Cache;

class CotacaoService
{
    protected $binanceService;

    /**
     * Tempo de cache em minutos
     */
    private const CACHE_TTL = 5;

    public function __construct(BinanceService $binanceService)
    {
        $this->binanceService = $binanceService;
    }

    /**
     * Obtém cotações de todas as moedas ativas (com cache)
     *
     * @param bool $forcarAtualizacao Força buscar da API mesmo com cache
     * @return array
     */
    public function obterCotacoes(bool $forcarAtualizacao = false): array
    {
        $cacheKey = 'cotacoes_todas_moedas';

        if ($forcarAtualizacao) {
            Cache::forget($cacheKey);
        }

        return Cache::remember($cacheKey, self::CACHE_TTL * 60, function () {
            $moedas = MoedaCotacao::ativas()->get();
            $cotacoes = [];

            foreach ($moedas as $moeda) {
                // Tenta obter da API Binance
                $cotacaoBinance = $this->binanceService->obterCotacao($moeda->simbolo);

                if ($cotacaoBinance) {
                    // Atualiza no banco de dados
                    $moeda->update([
                        'preco_atual' => $cotacaoBinance['preco_atual'],
                        'variacao_24h' => $cotacaoBinance['variacao_24h'],
                        'volume_24h' => $cotacaoBinance['volume_24h'],
                        'ultima_atualizacao' => $cotacaoBinance['timestamp'],
                    ]);

                    $cotacoes[] = [
                        'id' => $moeda->id,
                        'simbolo' => $moeda->simbolo,
                        'nome' => $moeda->nome,
                        'preco_atual' => $cotacaoBinance['preco_atual'],
                        'variacao_24h' => $cotacaoBinance['variacao_24h'],
                        'volume_24h' => $cotacaoBinance['volume_24h'],
                        'preco_formatado' => '$' . number_format($cotacaoBinance['preco_atual'], 2, ',', '.'),
                        'variacao_formatada' => ($cotacaoBinance['variacao_24h'] >= 0 ? '+' : '') . number_format($cotacaoBinance['variacao_24h'], 2, ',', '.') . '%',
                        'variacao_positiva' => $cotacaoBinance['variacao_24h'] >= 0,
                        'ultima_atualizacao' => $cotacaoBinance['timestamp']->format('d/m/Y H:i:s'),
                    ];
                } else {
                    // Usa dados do banco se a API falhar
                    $cotacoes[] = [
                        'id' => $moeda->id,
                        'simbolo' => $moeda->simbolo,
                        'nome' => $moeda->nome,
                        'preco_atual' => (float) $moeda->preco_atual,
                        'variacao_24h' => (float) $moeda->variacao_24h,
                        'volume_24h' => (float) $moeda->volume_24h,
                        'preco_formatado' => $moeda->preco_formatado,
                        'variacao_formatada' => $moeda->variacao_formatada,
                        'variacao_positiva' => $moeda->variacao_positiva,
                        'ultima_atualizacao' => $moeda->ultima_atualizacao?->format('d/m/Y H:i:s'),
                        'fonte' => 'cache_local',
                    ];
                }
            }

            return $cotacoes;
        });
    }

    /**
     * Obtém cotação de uma moeda específica
     *
     * @param string $simbolo
     * @param bool $forcarAtualizacao
     * @return array|null
     */
    public function obterCotacaoPorSimbolo(string $simbolo, bool $forcarAtualizacao = false): ?array
    {
        $cacheKey = "cotacao_{$simbolo}";

        if ($forcarAtualizacao) {
            Cache::forget($cacheKey);
        }

        return Cache::remember($cacheKey, self::CACHE_TTL * 60, function () use ($simbolo) {
            $moeda = MoedaCotacao::where('simbolo', strtoupper($simbolo))->first();

            if (!$moeda) {
                return null;
            }

            // Tenta obter da API
            $cotacaoBinance = $this->binanceService->obterCotacao($simbolo);

            if ($cotacaoBinance) {
                $moeda->update([
                    'preco_atual' => $cotacaoBinance['preco_atual'],
                    'variacao_24h' => $cotacaoBinance['variacao_24h'],
                    'volume_24h' => $cotacaoBinance['volume_24h'],
                    'ultima_atualizacao' => $cotacaoBinance['timestamp'],
                ]);

                return [
                    'id' => $moeda->id,
                    'simbolo' => $moeda->simbolo,
                    'nome' => $moeda->nome,
                    'preco_atual' => $cotacaoBinance['preco_atual'],
                    'preco_abertura' => $cotacaoBinance['preco_abertura'],
                    'preco_maximo' => $cotacaoBinance['preco_maximo'],
                    'preco_minimo' => $cotacaoBinance['preco_minimo'],
                    'variacao_24h' => $cotacaoBinance['variacao_24h'],
                    'volume_24h' => $cotacaoBinance['volume_24h'],
                    'preco_formatado' => '$' . number_format($cotacaoBinance['preco_atual'], 2, ',', '.'),
                    'variacao_formatada' => ($cotacaoBinance['variacao_24h'] >= 0 ? '+' : '') . number_format($cotacaoBinance['variacao_24h'], 2, ',', '.') . '%',
                    'variacao_positiva' => $cotacaoBinance['variacao_24h'] >= 0,
                    'ultima_atualizacao' => $cotacaoBinance['timestamp']->format('d/m/Y H:i:s'),
                    'fonte' => 'binance_api',
                ];
            }

            // Retorna dados do banco se API falhar
            return [
                'id' => $moeda->id,
                'simbolo' => $moeda->simbolo,
                'nome' => $moeda->nome,
                'preco_atual' => (float) $moeda->preco_atual,
                'variacao_24h' => (float) $moeda->variacao_24h,
                'volume_24h' => (float) $moeda->volume_24h,
                'preco_formatado' => $moeda->preco_formatado,
                'variacao_formatada' => $moeda->variacao_formatada,
                'variacao_positiva' => $moeda->variacao_positiva,
                'ultima_atualizacao' => $moeda->ultima_atualizacao?->format('d/m/Y H:i:s'),
                'fonte' => 'cache_local',
            ];
        });
    }

    /**
     * Força atualização de todas as cotações
     *
     * @return array
     */
    public function atualizarTodasCotacoes(): array
    {
        Cache::forget('cotacoes_todas_moedas');
        
        $stats = $this->binanceService->atualizarTodasCotacoes();
        
        // Limpa cache individual de cada moeda
        foreach (MoedaCotacao::ativas()->get() as $moeda) {
            Cache::forget("cotacao_{$moeda->simbolo}");
        }

        return $stats;
    }

    /**
     * Limpa todo o cache de cotações
     *
     * @return void
     */
    public function limparCache(): void
    {
        Cache::forget('cotacoes_todas_moedas');
        
        foreach (MoedaCotacao::all() as $moeda) {
            Cache::forget("cotacao_{$moeda->simbolo}");
            Cache::forget("binance_cotacao_{$moeda->simbolo}USDT");
        }
    }

    /**
     * Verifica status da conexão com Binance
     *
     * @return array
     */
    public function verificarStatus(): array
    {
        $conexao = $this->binanceService->verificarConexao();
        $info = $this->binanceService->obterInfoServidor();

        return [
            'binance_online' => $conexao,
            'info_servidor' => $info,
            'total_moedas_ativas' => MoedaCotacao::ativas()->count(),
            'cache_ativo' => Cache::has('cotacoes_todas_moedas'),
        ];
    }
}
