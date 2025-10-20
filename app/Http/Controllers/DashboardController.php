<?php

namespace App\Http\Controllers;

use App\Services\PermissaoService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    protected $permissaoService;

    public function __construct(PermissaoService $permissaoService)
    {
        $this->permissaoService = $permissaoService;
    }

    /**
     * Exibir dashboard principal
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        
        // Verificar se o usuário tem permissão para ver o dashboard
        if (!$this->permissaoService->verificarPermissao($user->id, 'dashboard', 'visualizar')) {
            abort(403, 'Acesso negado ao dashboard.');
        }

        // Obter estatísticas básicas em cache
        $estatisticas = Cache::remember("dashboard_stats_user_" . $user->id, 300, function () {
            return $this->obterEstatisticasUsuario();
        });

        // Verificar se é uma requisição AJAX
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'data' => $estatisticas
            ]);
        }

        return view('dashboard', compact('estatisticas'));
    }

    /**
     * Obter estatísticas do usuário atual
     */
    private function obterEstatisticasUsuario()
    {
        $userId = Auth::id();
        
        try {
            // Total investido pelo usuário
            $totalInvestido = DB::table('investimentos')
                ->where('user_id', $userId)
                ->where('ativo', true)
                ->sum('valor_inicial');

            // Quantidade de investimentos ativos
            $investimentosAtivos = DB::table('investimentos')
                ->where('user_id', $userId)
                ->where('ativo', true)
                ->count();

            // Quantidade de criptomoedas diferentes
            $criptosDiferentes = DB::table('investimentos')
                ->join('moedas', 'investimentos.moeda_id', '=', 'moedas.id')
                ->where('investimentos.user_id', $userId)
                ->where('investimentos.ativo', true)
                ->distinct('moedas.simbolo')
                ->count('moedas.simbolo');

            // Último investimento
            $ultimoInvestimento = DB::table('investimentos')
                ->select('investimentos.*', 'moedas.simbolo', 'moedas.nome')
                ->join('moedas', 'investimentos.moeda_id', '=', 'moedas.id')
                ->where('investimentos.user_id', $userId)
                ->orderBy('investimentos.created_at', 'desc')
                ->first();

            // Calcular valor atual (simulado - sem cotações reais)
            $valorAtual = $totalInvestido * (1 + (rand(-10, 20) / 100)); // Variação simulada de -10% a +20%

            // Performance simulada
            $performanceDiaria = (($valorAtual - $totalInvestido) / max($totalInvestido, 1)) * 100;

            return [
                'total_investido' => $totalInvestido,
                'valor_atual' => $valorAtual,
                'lucro_prejuizo' => $valorAtual - $totalInvestido,
                'lucro_prejuizo_percent' => $performanceDiaria,
                'investimentos_ativos' => $investimentosAtivos,
                'criptos_diferentes' => $criptosDiferentes,
                'performance_diaria' => $performanceDiaria,
                'variacao_24h' => rand(-5, 8) / 100, // Variação simulada
                'crescimento_rate' => rand(5, 25) / 100, // Taxa de crescimento simulada
                'ultimo_investimento' => $ultimoInvestimento,
                'meta_investimento' => 100000, // Meta padrão de R$ 100k
                'updated_at' => now()
            ];

        } catch (\Exception $e) {
            Log::error('Erro ao obter estatísticas do dashboard: ' . $e->getMessage());
            
            return [
                'total_investido' => 0,
                'valor_atual' => 0,
                'lucro_prejuizo' => 0,
                'lucro_prejuizo_percent' => 0,
                'investimentos_ativos' => 0,
                'criptos_diferentes' => 0,
                'performance_diaria' => 0,
                'variacao_24h' => 0,
                'crescimento_rate' => 0,
                'ultimo_investimento' => null,
                'meta_investimento' => 100000,
                'error' => 'Erro ao carregar estatísticas',
                'updated_at' => now()
            ];
        }
    }

    /**
     * Obter dados para gráficos
     */
    public function charts(Request $request)
    {
        $period = $request->get('period', '7d');
        $userId = Auth::id();

        // Verificar permissão
        if (!$this->permissaoService->verificarPermissao($userId, 'dashboard', 'visualizar')) {
            return response()->json(['error' => 'Acesso negado'], 403);
        }

        try {
            // Dados do portfólio por criptomoeda
            $portfolio = DB::table('investimentos')
                ->select('moedas.simbolo', 'moedas.nome',
                    DB::raw('SUM(investimentos.valor_inicial) as valor_investido'),
                    DB::raw('COUNT(investimentos.id) as quantidade_investimentos'))
                ->join('moedas', 'investimentos.moeda_id', '=', 'moedas.id')
                ->where('investimentos.user_id', $userId)
                ->where('investimentos.ativo', true)
                ->groupBy('moedas.id', 'moedas.simbolo', 'moedas.nome')
                ->orderBy('valor_investido', 'desc')
                ->get();

            // Dados de performance (simulados)
            $performance = $this->gerarDadosPerformance($period, $userId);

            return response()->json([
                'success' => true,
                'data' => [
                    'portfolio' => $portfolio,
                    'performance' => $performance
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Erro ao obter dados dos gráficos: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'error' => 'Erro ao carregar dados dos gráficos'
            ], 500);
        }
    }

    /**
     * Gerar dados de performance para o período
     */
    private function gerarDadosPerformance($period, $userId)
    {
        $days = match($period) {
            '7d' => 7,
            '30d' => 30,
            '90d' => 90,
            default => 7
        };

        // Obter valor inicial
        $valorInicial = DB::table('investimentos')
            ->where('user_id', $userId)
            ->where('ativo', true)
            ->sum('valor_inicial');

        $dados = [];
        
        for ($i = $days; $i >= 0; $i--) {
            $data = now()->subDays($i);
            
            // Simular variação diária
            $variacao = (rand(-5, 10) / 100); // -5% a +10%
            $valorAtual = $valorInicial * (1 + $variacao);
            
            $dados[] = [
                'data' => $data->format('Y-m-d H:i:s'),
                'valor_total' => round($valorAtual, 2),
                'variacao_diaria' => round($variacao * 100, 2)
            ];
        }

        return $dados;
    }

    /**
     * Invalidar cache do dashboard
     */
    public function refreshCache()
    {
        $userId = Auth::id();
        
        Cache::forget("dashboard_stats_user_{$userId}");
        
        return response()->json([
            'success' => true,
            'message' => 'Cache do dashboard atualizado com sucesso'
        ]);
    }
}