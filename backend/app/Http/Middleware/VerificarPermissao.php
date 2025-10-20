<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Services\PermissaoService;

class VerificarPermissao
{
    protected $permissaoService;

    public function __construct(PermissaoService $permissaoService)
    {
        $this->permissaoService = $permissaoService;
    }

    /**
     * Handle an incoming request.
     *
     * Uso: Route::middleware('verificar.permissao:investimentos,criar')
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  $tabela Nome da tabela (ex: 'investimentos')
     * @param  string  $acao Ação (ex: 'criar', 'editar', 'excluir', 'visualizar')
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next, string $tabela = null, string $acao = null): Response
    {
        // Verifica se o usuário está autenticado
        if (!$request->user()) {
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Usuário não autenticado.'
            ], 401);
        }

        $usuarioId = $request->user()->id;

        // Se não foram passados tabela e ação, apenas verifica se está autenticado
        if (!$tabela || !$acao) {
            return $next($request);
        }

        // Verifica a permissão
        if (!$this->permissaoService->verificarPermissao($usuarioId, $tabela, $acao)) {
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Você não tem permissão para realizar esta ação.',
                'permissao_requerida' => "{$acao}_{$tabela}"
            ], 403);
        }

        return $next($request);
    }
}

