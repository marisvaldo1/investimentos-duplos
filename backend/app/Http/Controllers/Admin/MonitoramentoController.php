<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\BinanceService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Laravel\Sanctum\PersonalAccessToken;

class MonitoramentoController extends Controller
{
    protected $binanceService;

    public function __construct(BinanceService $binanceService)
    {
        $this->binanceService = $binanceService;
    }

    /**
     * Retorna status geral do sistema
     *
     * @return JsonResponse
     */
    public function statusSistema(): JsonResponse
    {
        // Status do banco de dados
        try {
            DB::connection()->getPdo();
            $bancoDados = [
                'status' => 'online',
                'tipo' => DB::connection()->getDriverName(),
                'banco' => DB::connection()->getDatabaseName(),
            ];
        } catch (\Exception $e) {
            $bancoDados = [
                'status' => 'offline',
                'erro' => $e->getMessage(),
            ];
        }

        // Status da API Binance
        $binanceOnline = $this->binanceService->verificarConexao();
        $binanceInfo = $this->binanceService->obterInfoServidor();

        // Status do cache
        $cacheStatus = [
            'disponivel' => Cache::has('test_cache_key'),
            'driver' => config('cache.default'),
        ];

        // Estatísticas do sistema
        $stats = [
            'total_usuarios' => User::count(),
            'usuarios_ativos_hoje' => $this->contarUsuariosAtivosHoje(),
            'total_investimentos' => DB::table('investimentos')->count(),
            'total_moedas' => DB::table('moedas_cotacao')->count(),
            'espaco_banco_mb' => $this->calcularTamanhoBanco(),
        ];

        return response()->json([
            'sucesso' => true,
            'status' => [
                'sistema' => 'online',
                'timestamp' => now()->format('d/m/Y H:i:s'),
            ],
            'banco_dados' => $bancoDados,
            'api_binance' => [
                'status' => $binanceOnline ? 'online' : 'offline',
                'info' => $binanceInfo,
            ],
            'cache' => $cacheStatus,
            'estatisticas' => $stats,
        ]);
    }

    /**
     * Retorna usuários online (com tokens ativos)
     *
     * @return JsonResponse
     */
    public function usuariosOnline(): JsonResponse
    {
        // Considera online usuários com token usado nas últimas 15 minutos
        $usuariosOnline = User::whereHas('tokens', function ($query) {
            $query->where('last_used_at', '>', now()->subMinutes(15));
        })
        ->with(['tokens' => function ($query) {
            $query->where('last_used_at', '>', now()->subMinutes(15))
                ->select('id', 'tokenable_id', 'name', 'last_used_at');
        }])
        ->get()
        ->map(function ($user) {
            return [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'tokens_ativos' => $user->tokens->count(),
                'ultimo_acesso' => $user->tokens->max('last_used_at')?->format('d/m/Y H:i:s'),
            ];
        });

        return response()->json([
            'sucesso' => true,
            'total_online' => $usuariosOnline->count(),
            'usuarios' => $usuariosOnline,
        ]);
    }

    /**
     * Desloga um usuário (revoga todos os tokens)
     *
     * @param int $id
     * @return JsonResponse
     */
    public function deslogarUsuario(int $id): JsonResponse
    {
        $usuario = User::findOrFail($id);

        // Revoga todos os tokens do usuário
        $usuario->tokens()->delete();

        return response()->json([
            'sucesso' => true,
            'mensagem' => "Usuário {$usuario->name} foi deslogado com sucesso",
        ]);
    }

    /**
     * Retorna log de erros recentes
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function logsErros(Request $request): JsonResponse
    {
        $linhas = $request->get('linhas', 100);
        $logFile = storage_path('logs/laravel.log');

        if (!file_exists($logFile)) {
            return response()->json([
                'sucesso' => true,
                'logs' => [],
                'mensagem' => 'Arquivo de log não encontrado',
            ]);
        }

        // Lê as últimas N linhas do arquivo
        $logs = $this->lerUltimasLinhas($logFile, $linhas);

        return response()->json([
            'sucesso' => true,
            'total_linhas' => count($logs),
            'logs' => $logs,
        ]);
    }

    /**
     * Limpa cache do sistema
     *
     * @return JsonResponse
     */
    public function limparCache(): JsonResponse
    {
        Cache::flush();

        return response()->json([
            'sucesso' => true,
            'mensagem' => 'Cache do sistema limpo com sucesso',
        ]);
    }

    /**
     * Retorna informações sobre filas de trabalho
     *
     * @return JsonResponse
     */
    public function statusFilas(): JsonResponse
    {
        $filas = [
            'default' => DB::table('jobs')->where('queue', 'default')->count(),
            'failed' => DB::table('failed_jobs')->count(),
        ];

        return response()->json([
            'sucesso' => true,
            'filas' => $filas,
        ]);
    }

    /**
     * Retorna métricas de performance
     *
     * @return JsonResponse
     */
    public function metricas(): JsonResponse
    {
        $metricas = [
            'memoria_usada_mb' => round(memory_get_usage(true) / 1024 / 1024, 2),
            'memoria_pico_mb' => round(memory_get_peak_usage(true) / 1024 / 1024, 2),
            'php_versao' => phpversion(),
            'laravel_versao' => app()->version(),
            'servidor' => $_SERVER['SERVER_SOFTWARE'] ?? 'Desconhecido',
            'sistema_operacional' => PHP_OS,
        ];

        return response()->json([
            'sucesso' => true,
            'metricas' => $metricas,
        ]);
    }

    /**
     * Conta usuários ativos hoje
     *
     * @return int
     */
    private function contarUsuariosAtivosHoje(): int
    {
        return User::whereHas('tokens', function ($query) {
            $query->whereDate('last_used_at', today());
        })->count();
    }

    /**
     * Calcula tamanho do banco em MB
     *
     * @return float
     */
    private function calcularTamanhoBanco(): float
    {
        $dbPath = database_path('database.sqlite');
        
        if (file_exists($dbPath)) {
            return round(filesize($dbPath) / 1024 / 1024, 2);
        }

        return 0;
    }

    /**
     * Lê últimas N linhas de um arquivo
     *
     * @param string $file
     * @param int $lines
     * @return array
     */
    private function lerUltimasLinhas(string $file, int $lines): array
    {
        $handle = fopen($file, 'r');
        $linhas = [];

        if ($handle) {
            fseek($handle, -1, SEEK_END);
            $lineCount = 0;

            for ($pos = -1; $lineCount < $lines && fseek($handle, $pos, SEEK_END) !== -1; $pos--) {
                $char = fgetc($handle);
                if ($char === "\n") {
                    $lineCount++;
                }
            }

            while (!feof($handle)) {
                $linhas[] = fgets($handle);
            }

            fclose($handle);
        }

        return array_filter($linhas);
    }
}
