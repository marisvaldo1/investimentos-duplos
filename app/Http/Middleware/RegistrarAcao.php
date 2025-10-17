<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\HistoricoAcao;
use Illuminate\Support\Facades\Auth;

class RegistrarAcao
{
    /**
     * Handle an incoming request.
     *
     * Registra automaticamente todas as ações dos usuários autenticados
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Só registra se o usuário estiver autenticado
        if (Auth::check()) {
            $this->registrarAcao($request, $response);
        }

        return $response;
    }

    /**
     * Registra a ação no histórico
     *
     * @param Request $request
     * @param Response $response
     * @return void
     */
    protected function registrarAcao(Request $request, Response $response): void
    {
        try {
            // Determina o módulo baseado na rota
            $modulo = $this->determinarModulo($request);
            
            // Determina a ação baseada no método HTTP
            $acao = $this->determinarAcao($request);

            // Captura detalhes relevantes
            $detalhes = $this->capturarDetalhes($request, $response);

            // Só registra se for uma ação relevante (não GET simples)
            if ($this->deveRegistrar($request)) {
                HistoricoAcao::create([
                    'usuario_id' => Auth::id(),
                    'acao' => $acao,
                    'modulo' => $modulo,
                    'detalhes' => json_encode($detalhes),
                    'ip' => $request->ip(),
                ]);
            }
        } catch (\Exception $e) {
            // Não interrompe a aplicação se houver erro ao registrar
            \Log::error('Erro ao registrar ação: ' . $e->getMessage());
        }
    }

    /**
     * Determina o módulo baseado na rota
     *
     * @param Request $request
     * @return string
     */
    protected function determinarModulo(Request $request): string
    {
        $path = $request->path();
        
        if (str_contains($path, 'investimentos')) return 'Investimentos';
        if (str_contains($path, 'usuarios')) return 'Usuários';
        if (str_contains($path, 'grupos')) return 'Grupos';
        if (str_contains($path, 'permissoes')) return 'Permissões';
        if (str_contains($path, 'moedas')) return 'Moedas';
        if (str_contains($path, 'cotacoes')) return 'Cotações';
        if (str_contains($path, 'admin')) return 'Administração';
        
        return 'Sistema';
    }

    /**
     * Determina a ação baseada no método HTTP
     *
     * @param Request $request
     * @return string
     */
    protected function determinarAcao(Request $request): string
    {
        $method = $request->method();
        $route = $request->route();
        
        switch ($method) {
            case 'POST':
                return $route && str_contains($route->uri(), 'login') ? 'Login' : 'Criar';
            case 'PUT':
            case 'PATCH':
                return 'Editar';
            case 'DELETE':
                return 'Excluir';
            case 'GET':
                return 'Visualizar';
            default:
                return $method;
        }
    }

    /**
     * Captura detalhes da requisição
     *
     * @param Request $request
     * @param Response $response
     * @return array
     */
    protected function capturarDetalhes(Request $request, Response $response): array
    {
        $detalhes = [
            'url' => $request->fullUrl(),
            'metodo' => $request->method(),
            'user_agent' => $request->userAgent(),
            'status_code' => $response->getStatusCode(),
        ];

        // Adiciona dados da requisição (exceto senha)
        if ($request->isMethod('POST') || $request->isMethod('PUT') || $request->isMethod('PATCH')) {
            $dados = $request->except(['password', 'password_confirmation', 'token']);
            if (!empty($dados)) {
                $detalhes['dados'] = $dados;
            }
        }

        // Adiciona ID do recurso se disponível na rota
        if ($request->route() && $request->route()->parameter('id')) {
            $detalhes['recurso_id'] = $request->route()->parameter('id');
        }

        return $detalhes;
    }

    /**
     * Determina se deve registrar a ação
     *
     * @param Request $request
     * @return bool
     */
    protected function deveRegistrar(Request $request): bool
    {
        // Não registra GETs simples de listagem
        if ($request->isMethod('GET') && !$request->route()->parameter('id')) {
            return false;
        }

        // Não registra rotas de status/health check
        if (str_contains($request->path(), 'status') || str_contains($request->path(), 'health')) {
            return false;
        }

        return true;
    }
}

