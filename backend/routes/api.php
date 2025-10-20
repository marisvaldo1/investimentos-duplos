<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Api\InvestimentoController;
use App\Http\Controllers\Api\MoedaController;
use App\Http\Controllers\Api\CotacaoController;
use App\Http\Controllers\Admin\GrupoUsuarioController;
use App\Http\Controllers\Admin\PermissaoController;
use App\Http\Controllers\Admin\HistoricoAcoesController;
use App\Http\Controllers\Admin\MonitoramentoController;

// Rota para pegar os dados do usuário autenticado
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Rotas de Autenticação (sem proteção CSRF)
Route::get('/login', function() {
    return response()->json([
        'message' => 'Para fazer login, use POST com email e senha',
        'redirect' => 'http://localhost:8080/investimentos-duplos'
    ], 405);
});

// Rota de login sem CSRF protection para requisições AJAX
Route::post('/login', [App\Http\Controllers\Auth\LoginController::class, 'login'])
    ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class]);

Route::middleware('auth:sanctum')->post('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout']);

// Rotas para o CRUD de Investimentos, protegidas por autenticação
Route::middleware('auth:sanctum')->group(function () {
    // Investimentos com permissões
    Route::get('investimentos', [InvestimentoController::class, 'index']);
    Route::get('investimentos/estatisticas', [InvestimentoController::class, 'estatisticas']); // Estatísticas gerais
    Route::get('investimentos/resumo-mensal', [InvestimentoController::class, 'resumoMensal']); // Resumo mensal
    Route::get('investimentos/{id}', [InvestimentoController::class, 'show']);
    Route::get('investimentos/{id}/resumo', [InvestimentoController::class, 'resumo']); // Resumo completo
    Route::post('investimentos', [InvestimentoController::class, 'store'])
        ->middleware('verificar.permissao:investimentos,criar');
    Route::put('investimentos/{id}', [InvestimentoController::class, 'update'])
        ->middleware('verificar.permissao:investimentos,editar');
    Route::delete('investimentos/{id}', [InvestimentoController::class, 'destroy'])
        ->middleware('verificar.permissao:investimentos,excluir');

    // Rotas de Moedas
    Route::get('moedas', [MoedaController::class, 'index']); // Listar moedas ativas
    Route::get('moedas/{id}', [MoedaController::class, 'show']); // Ver moeda específica
    
    // Admin: Gerenciar moedas (requer permissão)
    Route::post('moedas', [MoedaController::class, 'store'])
        ->middleware('verificar.permissao:moedas,criar');
    Route::put('moedas/{id}', [MoedaController::class, 'update'])
        ->middleware('verificar.permissao:moedas,editar');
    Route::delete('moedas/{id}', [MoedaController::class, 'destroy'])
        ->middleware('verificar.permissao:moedas,excluir');
    Route::patch('moedas/{id}/toggle', [MoedaController::class, 'toggleAtivo'])
        ->middleware('verificar.permissao:moedas,editar');

    // Rotas de Cotações (públicas dentro de auth)
    Route::get('cotacoes', [CotacaoController::class, 'index']); // Listar todas cotações
    Route::get('cotacoes/{simbolo}', [CotacaoController::class, 'show']); // Cotação específica
    Route::get('cotacoes/status/check', [CotacaoController::class, 'status']); // Status Binance
    
    // Admin: Gerenciar cotações (requer permissão)
    Route::post('cotacoes/atualizar', [CotacaoController::class, 'atualizar'])
        ->middleware('verificar.permissao:moedas,editar');
    Route::post('cotacoes/limpar-cache', [CotacaoController::class, 'limparCache'])
        ->middleware('verificar.permissao:moedas,editar');

    // ==================== ROTAS ADMIN ====================
    
    // Grupos de Usuários (requer permissão admin)
    Route::prefix('admin/grupos')->middleware('verificar.permissao:usuarios,editar')->group(function () {
        Route::get('/', [GrupoUsuarioController::class, 'index']);
        Route::post('/', [GrupoUsuarioController::class, 'store']);
        Route::get('/{id}', [GrupoUsuarioController::class, 'show']);
        Route::put('/{id}', [GrupoUsuarioController::class, 'update']);
        Route::delete('/{id}', [GrupoUsuarioController::class, 'destroy']);
        Route::get('/{id}/usuarios', [GrupoUsuarioController::class, 'listarUsuarios']);
        Route::post('/{id}/usuarios', [GrupoUsuarioController::class, 'adicionarUsuario']);
        Route::delete('/{id}/usuarios/{usuarioId}', [GrupoUsuarioController::class, 'removerUsuario']);
    });

    // Permissões (requer permissão admin)
    Route::prefix('admin/permissoes')->middleware('verificar.permissao:usuarios,editar')->group(function () {
        Route::get('/', [PermissaoController::class, 'index']);
        Route::post('/', [PermissaoController::class, 'store']);
        Route::get('/grupo/{grupoId}', [PermissaoController::class, 'obterPermissoes']);
        Route::put('/grupo/{grupoId}', [PermissaoController::class, 'atualizarPermissoes']);
        Route::post('/grupo/{grupoId}', [PermissaoController::class, 'adicionarPermissao']);
        Route::delete('/grupo/{grupoId}/{permissaoId}', [PermissaoController::class, 'removerPermissao']);
        Route::get('/usuario/{usuarioId}', [PermissaoController::class, 'verificarPermissoesUsuario']);
    });

    // Histórico de Ações (requer permissão admin)
    Route::prefix('admin/historico')->middleware('verificar.permissao:usuarios,visualizar')->group(function () {
        Route::get('/', [HistoricoAcoesController::class, 'index']);
        Route::get('/{id}', [HistoricoAcoesController::class, 'show']);
        Route::get('/usuario/{usuarioId}', [HistoricoAcoesController::class, 'porUsuario']);
        Route::get('/stats/geral', [HistoricoAcoesController::class, 'estatisticas']);
        Route::get('/filtros/modulos', [HistoricoAcoesController::class, 'modulos']);
        Route::get('/filtros/acoes', [HistoricoAcoesController::class, 'acoes']);
        Route::delete('/limpar', [HistoricoAcoesController::class, 'limpar'])
            ->middleware('verificar.permissao:usuarios,excluir');
    });

    // Monitoramento (requer permissão admin)
    Route::prefix('admin/monitoramento')->middleware('verificar.permissao:usuarios,visualizar')->group(function () {
        Route::get('/status', [MonitoramentoController::class, 'statusSistema']);
        Route::get('/usuarios-online', [MonitoramentoController::class, 'usuariosOnline']);
        Route::post('/deslogar/{id}', [MonitoramentoController::class, 'deslogarUsuario'])
            ->middleware('verificar.permissao:usuarios,excluir');
        Route::get('/logs', [MonitoramentoController::class, 'logsErros']);
        Route::post('/cache/limpar', [MonitoramentoController::class, 'limparCache'])
            ->middleware('verificar.permissao:usuarios,excluir');
        Route::get('/filas', [MonitoramentoController::class, 'statusFilas']);
        Route::get('/metricas', [MonitoramentoController::class, 'metricas']);
    });
});
