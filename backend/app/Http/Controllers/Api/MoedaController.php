<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MoedaCotacao;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class MoedaController extends Controller
{
    /**
     * Lista todas as moedas ativas
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        $moedas = MoedaCotacao::ativas()
            ->orderBy('nome')
            ->get()
            ->map(function ($moeda) {
                return [
                    'id' => $moeda->id,
                    'simbolo' => $moeda->simbolo,
                    'nome' => $moeda->nome,
                    'preco_atual' => $moeda->preco_atual,
                    'variacao_24h' => $moeda->variacao_24h,
                    'volume_24h' => $moeda->volume_24h,
                    'market_cap' => $moeda->market_cap,
                    'preco_formatado' => $moeda->preco_formatado,
                    'variacao_formatada' => $moeda->variacao_formatada,
                    'variacao_positiva' => $moeda->variacao_positiva,
                    'ultima_atualizacao' => $moeda->ultima_atualizacao?->format('d/m/Y H:i:s'),
                ];
            });

        return response()->json([
            'sucesso' => true,
            'moedas' => $moedas
        ]);
    }

    /**
     * Cria uma nova moeda
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'simbolo' => 'required|string|max:10|unique:moedas_cotacao,simbolo',
            'nome' => 'required|string|max:100',
            'preco_atual' => 'required|numeric|min:0',
            'variacao_24h' => 'nullable|numeric',
            'volume_24h' => 'nullable|numeric|min:0',
            'market_cap' => 'nullable|numeric|min:0',
            'ativo' => 'boolean',
        ]);

        $validated['ultima_atualizacao'] = now();

        $moeda = MoedaCotacao::create($validated);

        return response()->json([
            'sucesso' => true,
            'mensagem' => 'Moeda criada com sucesso!',
            'moeda' => $moeda
        ], 201);
    }

    /**
     * Exibe uma moeda específica
     *
     * @param int $id
     * @return JsonResponse
     */
    public function show(int $id): JsonResponse
    {
        $moeda = MoedaCotacao::find($id);

        if (!$moeda) {
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Moeda não encontrada.'
            ], 404);
        }

        return response()->json([
            'sucesso' => true,
            'moeda' => [
                'id' => $moeda->id,
                'simbolo' => $moeda->simbolo,
                'nome' => $moeda->nome,
                'preco_atual' => $moeda->preco_atual,
                'variacao_24h' => $moeda->variacao_24h,
                'volume_24h' => $moeda->volume_24h,
                'market_cap' => $moeda->market_cap,
                'ativo' => $moeda->ativo,
                'preco_formatado' => $moeda->preco_formatado,
                'variacao_formatada' => $moeda->variacao_formatada,
                'ultima_atualizacao' => $moeda->ultima_atualizacao?->format('d/m/Y H:i:s'),
            ]
        ]);
    }

    /**
     * Atualiza uma moeda
     *
     * @param Request $request
     * @param int $id
     * @return JsonResponse
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $moeda = MoedaCotacao::find($id);

        if (!$moeda) {
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Moeda não encontrada.'
            ], 404);
        }

        $validated = $request->validate([
            'simbolo' => 'sometimes|string|max:10|unique:moedas_cotacao,simbolo,' . $id,
            'nome' => 'sometimes|string|max:100',
            'preco_atual' => 'sometimes|numeric|min:0',
            'variacao_24h' => 'nullable|numeric',
            'volume_24h' => 'nullable|numeric|min:0',
            'market_cap' => 'nullable|numeric|min:0',
            'ativo' => 'boolean',
        ]);

        if (isset($validated['preco_atual'])) {
            $validated['ultima_atualizacao'] = now();
        }

        $moeda->update($validated);

        return response()->json([
            'sucesso' => true,
            'mensagem' => 'Moeda atualizada com sucesso!',
            'moeda' => $moeda
        ]);
    }

    /**
     * Remove uma moeda (soft delete)
     *
     * @param int $id
     * @return JsonResponse
     */
    public function destroy(int $id): JsonResponse
    {
        $moeda = MoedaCotacao::find($id);

        if (!$moeda) {
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Moeda não encontrada.'
            ], 404);
        }

        $moeda->delete();

        return response()->json([
            'sucesso' => true,
            'mensagem' => 'Moeda removida com sucesso!'
        ]);
    }

    /**
     * Ativa ou desativa uma moeda
     *
     * @param int $id
     * @return JsonResponse
     */
    public function toggleAtivo(int $id): JsonResponse
    {
        $moeda = MoedaCotacao::find($id);

        if (!$moeda) {
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Moeda não encontrada.'
            ], 404);
        }

        $moeda->ativo = !$moeda->ativo;
        $moeda->save();

        $status = $moeda->ativo ? 'ativada' : 'desativada';

        return response()->json([
            'sucesso' => true,
            'mensagem' => "Moeda {$status} com sucesso!",
            'moeda' => $moeda
        ]);
    }
}

