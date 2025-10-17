<?php

namespace App\Services;

use App\Models\MoedaCotacao;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class BinanceService
{
    /**
     * URL base da API Binance
     */
    private const BINANCE_API_URL = 'https://api.binance.com/api/v3';

    /**
     * Tempo de cache das cotações em minutos
     */
    private const CACHE_TTL = 5;

    /**
     * Timeout para requisições em segundos
     */
    private const TIMEOUT = 10;

    /**
     * Obtém a cotação atual de uma moeda
     *
     * @param string $simbolo Símbolo da moeda (ex: BTC, ETH)
     * @param string $par Par de conversão (padrão: USDT)
     * @return array|null
     */
    public function obterCotacao(string $simbolo, string $par = 'USDT'): ?array
    {
        $symbol = strtoupper($simbolo . $par);
        $cacheKey = "binance_cotacao_{$symbol}";

        return Cache::remember($cacheKey, self::CACHE_TTL * 60, function () use ($symbol) {
            try {
                $response = Http::timeout(self::TIMEOUT)
                    ->get(self::BINANCE_API_URL . '/ticker/24hr', [
                        'symbol' => $symbol
                    ]);

                if ($response->successful()) {
                    $data = $response->json();
                    
                    return [
                        'simbolo' => str_replace('USDT', '', $data['symbol']),
                        'preco_atual' => (float) $data['lastPrice'],
                        'variacao_24h' => (float) $data['priceChangePercent'],
                        'volume_24h' => (float) $data['quoteVolume'],
                        'preco_abertura' => (float) $data['openPrice'],
                        'preco_maximo' => (float) $data['highPrice'],
                        'preco_minimo' => (float) $data['lowPrice'],
                        'timestamp' => now(),
                    ];
                }

                Log::warning("Falha ao obter cotação da Binance para {$symbol}", [
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);

                return null;
            } catch (\Exception $e) {
                Log::error("Erro ao obter cotação da Binance: {$e->getMessage()}", [
                    'symbol' => $symbol,
                    'exception' => $e
                ]);
                
                return null;
            }
        });
    }

    /**
     * Obtém a variação de preço das últimas 24 horas
     *
     * @param string $simbolo
     * @param string $par
     * @return float|null
     */
    public function obterVariacao24h(string $simbolo, string $par = 'USDT'): ?float
    {
        $cotacao = $this->obterCotacao($simbolo, $par);
        
        return $cotacao ? $cotacao['variacao_24h'] : null;
    }

    /**
     * Atualiza a cotação de uma moeda no banco de dados
     *
     * @param string $simbolo
     * @return bool
     */
    public function atualizarCotacaoBD(string $simbolo): bool
    {
        $cotacao = $this->obterCotacao($simbolo);

        if (!$cotacao) {
            return false;
        }

        $moeda = MoedaCotacao::where('simbolo', strtoupper($simbolo))->first();

        if (!$moeda) {
            Log::warning("Moeda não encontrada no banco de dados: {$simbolo}");
            return false;
        }

        $moeda->update([
            'preco_atual' => $cotacao['preco_atual'],
            'variacao_24h' => $cotacao['variacao_24h'],
            'volume_24h' => $cotacao['volume_24h'],
            'ultima_atualizacao' => $cotacao['timestamp'],
        ]);

        return true;
    }

    /**
     * Atualiza todas as moedas ativas
     *
     * @return array Retorna estatísticas da atualização
     */
    public function atualizarTodasCotacoes(): array
    {
        $moedas = MoedaCotacao::ativas()->get();
        $stats = [
            'total' => $moedas->count(),
            'sucesso' => 0,
            'falhas' => 0,
            'moedas_atualizadas' => [],
            'moedas_falhadas' => [],
        ];

        foreach ($moedas as $moeda) {
            if ($this->atualizarCotacaoBD($moeda->simbolo)) {
                $stats['sucesso']++;
                $stats['moedas_atualizadas'][] = $moeda->simbolo;
            } else {
                $stats['falhas']++;
                $stats['moedas_falhadas'][] = $moeda->simbolo;
            }
        }

        return $stats;
    }

    /**
     * Obtém cotações de múltiplas moedas de uma vez
     *
     * @param array $simbolos Array de símbolos ['BTC', 'ETH', 'BNB']
     * @return array
     */
    public function obterCotacoesMultiplas(array $simbolos): array
    {
        $cotacoes = [];

        foreach ($simbolos as $simbolo) {
            $cotacao = $this->obterCotacao($simbolo);
            if ($cotacao) {
                $cotacoes[$simbolo] = $cotacao;
            }
        }

        return $cotacoes;
    }

    /**
     * Verifica se a API da Binance está acessível
     *
     * @return bool
     */
    public function verificarConexao(): bool
    {
        try {
            $response = Http::timeout(5)->get(self::BINANCE_API_URL . '/ping');
            return $response->successful();
        } catch (\Exception $e) {
            Log::error("Erro ao verificar conexão com Binance: {$e->getMessage()}");
            return false;
        }
    }

    /**
     * Obtém informações do servidor Binance
     *
     * @return array|null
     */
    public function obterInfoServidor(): ?array
    {
        try {
            $response = Http::timeout(self::TIMEOUT)
                ->get(self::BINANCE_API_URL . '/time');

            if ($response->successful()) {
                $data = $response->json();
                return [
                    'server_time' => $data['serverTime'],
                    'server_time_formatted' => now()->setTimestamp($data['serverTime'] / 1000)->format('d/m/Y H:i:s'),
                    'conexao' => 'OK',
                ];
            }

            return null;
        } catch (\Exception $e) {
            return [
                'conexao' => 'ERRO',
                'mensagem' => $e->getMessage(),
            ];
        }
    }
}
