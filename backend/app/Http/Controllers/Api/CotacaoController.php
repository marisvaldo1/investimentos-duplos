<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\CotacaoService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class CotacaoController extends Controller
{
    protected $cotacaoService;

    public function __construct(CotacaoService $cotacaoService)
    {
        $this->cotacaoService = $cotacaoService;
    }

    /**
     * Retorna todas as cotações das moedas ativas
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $forcarAtualizacao = $request->boolean('atualizar', false);
        
        $cotacoes = $this->cotacaoService->obterCotacoes($forcarAtualizacao);

        return response()->json([
            'sucesso' => true,
            'cotacoes' => $cotacoes,
            'total' => count($cotacoes),
        ]);
    }

    /**
     * Retorna cotação de uma moeda específica
     *
     * @param string $simbolo
     * @param Request $request
     * @return JsonResponse
     */
    public function show(string $simbolo, Request $request): JsonResponse
    {
        $forcarAtualizacao = $request->boolean('atualizar', false);
        
        $cotacao = $this->cotacaoService->obterCotacaoPorSimbolo($simbolo, $forcarAtualizacao);

        if (!$cotacao) {
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Moeda não encontrada',
            ], 404);
        }

        return response()->json([
            'sucesso' => true,
            'cotacao' => $cotacao,
        ]);
    }

    /**
     * Força atualização de todas as cotações
     *
     * @return JsonResponse
     */
    public function atualizar(): JsonResponse
    {
        $resultado = $this->cotacaoService->atualizarTodasCotacoes();

        return response()->json([
            'sucesso' => true,
            'mensagem' => 'Cotações atualizadas com sucesso',
            'estatisticas' => $resultado,
        ]);
    }

    /**
     * Limpa o cache de cotações
     *
     * @return JsonResponse
     */
    public function limparCache(): JsonResponse
    {
        $this->cotacaoService->limparCache();

        return response()->json([
            'sucesso' => true,
            'mensagem' => 'Cache de cotações limpo com sucesso',
        ]);
    }

    /**
     * Verifica status da conexão com Binance
     *
     * @return JsonResponse
     */
    public function status(): JsonResponse
    {
        $status = $this->cotacaoService->verificarStatus();

        return response()->json([
            'sucesso' => true,
            'status' => $status,
        ]);
    }
}
