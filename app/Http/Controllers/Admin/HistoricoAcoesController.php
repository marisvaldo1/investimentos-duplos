<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HistoricoAcao;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class HistoricoAcoesController extends Controller
{
    /**
     * Lista histórico de ações com filtros
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $query = HistoricoAcao::with('usuario:id,name,email');

        // Filtro por usuário
        if ($request->has('usuario_id')) {
            $query->where('usuario_id', $request->usuario_id);
        }

        // Filtro por módulo
        if ($request->has('modulo')) {
            $query->where('modulo', $request->modulo);
        }

        // Filtro por ação
        if ($request->has('acao')) {
            $query->where('acao', $request->acao);
        }

        // Filtro por data inicial
        if ($request->has('data_inicio')) {
            $query->whereDate('created_at', '>=', $request->data_inicio);
        }

        // Filtro por data final
        if ($request->has('data_fim')) {
            $query->whereDate('created_at', '<=', $request->data_fim);
        }

        // Filtro por IP
        if ($request->has('ip')) {
            $query->where('ip', $request->ip);
        }

        // Ordenação
        $orderBy = $request->get('order_by', 'created_at');
        $orderDir = $request->get('order_dir', 'desc');
        $query->orderBy($orderBy, $orderDir);

        // Paginação
        $perPage = $request->get('per_page', 50);
        $acoes = $query->paginate($perPage);

        return response()->json([
            'sucesso' => true,
            'acoes' => $acoes->items(),
            'total' => $acoes->total(),
            'pagina_atual' => $acoes->currentPage(),
            'total_paginas' => $acoes->lastPage(),
            'por_pagina' => $acoes->perPage(),
        ]);
    }

    /**
     * Retorna histórico de ações de um usuário específico
     *
     * @param int $usuarioId
     * @param Request $request
     * @return JsonResponse
     */
    public function porUsuario(int $usuarioId, Request $request): JsonResponse
    {
        $usuario = User::findOrFail($usuarioId);

        $perPage = $request->get('per_page', 50);
        $acoes = HistoricoAcao::where('usuario_id', $usuarioId)
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);

        return response()->json([
            'sucesso' => true,
            'usuario' => [
                'id' => $usuario->id,
                'name' => $usuario->name,
                'email' => $usuario->email,
            ],
            'acoes' => $acoes->items(),
            'total' => $acoes->total(),
        ]);
    }

    /**
     * Retorna detalhes de uma ação específica
     *
     * @param int $id
     * @return JsonResponse
     */
    public function show(int $id): JsonResponse
    {
        $acao = HistoricoAcao::with('usuario:id,name,email')
            ->findOrFail($id);

        return response()->json([
            'sucesso' => true,
            'acao' => $acao,
        ]);
    }

    /**
     * Retorna estatísticas do histórico
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function estatisticas(Request $request): JsonResponse
    {
        $dataInicio = $request->get('data_inicio', now()->subDays(30)->format('Y-m-d'));
        $dataFim = $request->get('data_fim', now()->format('Y-m-d'));

        $query = HistoricoAcao::whereDate('created_at', '>=', $dataInicio)
            ->whereDate('created_at', '<=', $dataFim);

        $totalAcoes = $query->count();
        
        // Ações por módulo
        $acoesPorModulo = (clone $query)
            ->selectRaw('modulo, COUNT(*) as total')
            ->groupBy('modulo')
            ->get()
            ->pluck('total', 'modulo');

        // Ações por tipo
        $acoesPorTipo = (clone $query)
            ->selectRaw('acao, COUNT(*) as total')
            ->groupBy('acao')
            ->get()
            ->pluck('total', 'acao');

        // Usuários mais ativos
        $usuariosMaisAtivos = (clone $query)
            ->selectRaw('usuario_id, COUNT(*) as total')
            ->groupBy('usuario_id')
            ->orderBy('total', 'desc')
            ->limit(10)
            ->with('usuario:id,name,email')
            ->get()
            ->map(function ($item) {
                return [
                    'usuario' => $item->usuario,
                    'total_acoes' => $item->total,
                ];
            });

        // Ações por dia (últimos 7 dias)
        $acoesPorDia = (clone $query)
            ->whereDate('created_at', '>=', now()->subDays(7))
            ->selectRaw('DATE(created_at) as dia, COUNT(*) as total')
            ->groupBy('dia')
            ->orderBy('dia', 'asc')
            ->get()
            ->pluck('total', 'dia');

        return response()->json([
            'sucesso' => true,
            'periodo' => [
                'inicio' => $dataInicio,
                'fim' => $dataFim,
            ],
            'estatisticas' => [
                'total_acoes' => $totalAcoes,
                'acoes_por_modulo' => $acoesPorModulo,
                'acoes_por_tipo' => $acoesPorTipo,
                'usuarios_mais_ativos' => $usuariosMaisAtivos,
                'acoes_por_dia' => $acoesPorDia,
            ],
        ]);
    }

    /**
     * Retorna lista de módulos únicos
     *
     * @return JsonResponse
     */
    public function modulos(): JsonResponse
    {
        $modulos = HistoricoAcao::select('modulo')
            ->distinct()
            ->orderBy('modulo')
            ->pluck('modulo');

        return response()->json([
            'sucesso' => true,
            'modulos' => $modulos,
        ]);
    }

    /**
     * Retorna lista de ações únicas
     *
     * @return JsonResponse
     */
    public function acoes(): JsonResponse
    {
        $acoes = HistoricoAcao::select('acao')
            ->distinct()
            ->orderBy('acao')
            ->pluck('acao');

        return response()->json([
            'sucesso' => true,
            'acoes' => $acoes,
        ]);
    }

    /**
     * Limpa histórico antigo
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function limpar(Request $request): JsonResponse
    {
        $request->validate([
            'dias' => 'required|integer|min:30',
        ], [
            'dias.required' => 'Informe quantos dias manter.',
            'dias.min' => 'Deve manter pelo menos 30 dias de histórico.',
        ]);

        $dataLimite = now()->subDays($request->dias);
        $quantidade = HistoricoAcao::where('created_at', '<', $dataLimite)->count();
        
        HistoricoAcao::where('created_at', '<', $dataLimite)->delete();

        return response()->json([
            'sucesso' => true,
            'mensagem' => "Histórico limpo com sucesso",
            'registros_removidos' => $quantidade,
            'mantido_apos' => $dataLimite->format('d/m/Y'),
        ]);
    }
}
