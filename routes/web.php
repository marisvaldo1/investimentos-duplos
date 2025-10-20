<?php

use Illuminate\Support\Facades\Route;

// Redirecionar para login se não autenticado
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
})->name('home');

// Rotas de autenticação
Route::middleware('guest')->group(function () {
    Route::get('/login', [App\Http\Controllers\Auth\LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [App\Http\Controllers\Auth\LoginController::class, 'login']);
    Route::get('/register', [App\Http\Controllers\Auth\RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [App\Http\Controllers\Auth\RegisterController::class, 'register']);
});

Route::post('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');

// Rotas protegidas por autenticação
Route::middleware(['auth', 'registrar.acao'])->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');
    
    // Investimentos
    Route::middleware(['verificar.permissao:investimentos,visualizar'])->group(function () {
        Route::get('/investimentos', [App\Http\Controllers\InvestimentoController::class, 'index'])->name('investimentos.index');
        Route::get('/investimentos/estatisticas', [App\Http\Controllers\InvestimentoController::class, 'estatisticas'])->name('investimentos.estatisticas');
        
        Route::middleware(['verificar.permissao:investimentos,criar'])->group(function () {
            Route::get('/investimentos/criar', [App\Http\Controllers\InvestimentoController::class, 'create'])->name('investimentos.create');
            Route::post('/investimentos', [App\Http\Controllers\InvestimentoController::class, 'store'])->name('investimentos.store');
        });
        
        Route::middleware(['verificar.permissao:investimentos,editar'])->group(function () {
            Route::get('/investimentos/{investimento}/editar', [App\Http\Controllers\InvestimentoController::class, 'edit'])->name('investimentos.edit');
            Route::put('/investimentos/{investimento}', [App\Http\Controllers\InvestimentoController::class, 'update'])->name('investimentos.update');
        });
        
        Route::middleware(['verificar.permissao:investimentos,excluir'])->group(function () {
            Route::delete('/investimentos/{investimento}', [App\Http\Controllers\InvestimentoController::class, 'destroy'])->name('investimentos.destroy');
        });
        
        Route::get('/investimentos/{investimento}', [App\Http\Controllers\InvestimentoController::class, 'show'])->name('investimentos.show');
    });
    
    // Cotações
    Route::middleware(['verificar.permissao:cotacoes,visualizar'])->group(function () {
        Route::get('/cotacoes', [App\Http\Controllers\CotacaoController::class, 'index'])->name('cotacoes.index');
        Route::get('/cotacoes/{simbolo}', [App\Http\Controllers\CotacaoController::class, 'show'])->name('cotacoes.show');
    });
    
    // Perfil do usuário
    Route::get('/perfil', [App\Http\Controllers\ProfileController::class, 'show'])->name('profile');
    Route::put('/perfil', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    
    // Configurações
    Route::get('/configuracoes', [App\Http\Controllers\SettingsController::class, 'index'])->name('settings');
    Route::put('/configuracoes', [App\Http\Controllers\SettingsController::class, 'update'])->name('settings.update');
    
    // Administração
    Route::middleware(['verificar.permissao:admin,visualizar'])->prefix('admin')->name('admin.')->group(function () {
        
        // Grupos de Usuários
        Route::middleware(['verificar.permissao:grupos_usuarios,visualizar'])->group(function () {
            Route::get('/grupos', [App\Http\Controllers\Admin\GrupoUsuarioController::class, 'index'])->name('grupos.index');
            Route::get('/grupos/{grupo}', [App\Http\Controllers\Admin\GrupoUsuarioController::class, 'show'])->name('grupos.show');
            
            Route::middleware(['verificar.permissao:grupos_usuarios,criar'])->group(function () {
                Route::get('/grupos/criar', [App\Http\Controllers\Admin\GrupoUsuarioController::class, 'create'])->name('grupos.create');
                Route::post('/grupos', [App\Http\Controllers\Admin\GrupoUsuarioController::class, 'store'])->name('grupos.store');
            });
            
            Route::middleware(['verificar.permissao:grupos_usuarios,editar'])->group(function () {
                Route::get('/grupos/{grupo}/editar', [App\Http\Controllers\Admin\GrupoUsuarioController::class, 'edit'])->name('grupos.edit');
                Route::put('/grupos/{grupo}', [App\Http\Controllers\Admin\GrupoUsuarioController::class, 'update'])->name('grupos.update');
                Route::post('/grupos/{grupo}/usuarios', [App\Http\Controllers\Admin\GrupoUsuarioController::class, 'adicionarUsuario'])->name('grupos.adicionar-usuario');
                Route::delete('/grupos/{grupo}/usuarios/{usuario}', [App\Http\Controllers\Admin\GrupoUsuarioController::class, 'removerUsuario'])->name('grupos.remover-usuario');
            });
            
            Route::middleware(['verificar.permissao:grupos_usuarios,excluir'])->group(function () {
                Route::delete('/grupos/{grupo}', [App\Http\Controllers\Admin\GrupoUsuarioController::class, 'destroy'])->name('grupos.destroy');
            });
        });
        
        // Permissões
        Route::middleware(['verificar.permissao:permissoes,visualizar'])->group(function () {
            Route::get('/permissoes', [App\Http\Controllers\Admin\PermissaoController::class, 'index'])->name('permissoes.index');
            Route::get('/permissoes/{permissao}', [App\Http\Controllers\Admin\PermissaoController::class, 'show'])->name('permissoes.show');
            
            Route::middleware(['verificar.permissao:permissoes,criar'])->group(function () {
                Route::get('/permissoes/criar', [App\Http\Controllers\Admin\PermissaoController::class, 'create'])->name('permissoes.create');
                Route::post('/permissoes', [App\Http\Controllers\Admin\PermissaoController::class, 'store'])->name('permissoes.store');
            });
            
            Route::middleware(['verificar.permissao:permissoes,editar'])->group(function () {
                Route::get('/permissoes/{permissao}/editar', [App\Http\Controllers\Admin\PermissaoController::class, 'edit'])->name('permissoes.edit');
                Route::put('/permissoes/{permissao}', [App\Http\Controllers\Admin\PermissaoController::class, 'update'])->name('permissoes.update');
                Route::post('/grupos/{grupo}/permissoes', [App\Http\Controllers\Admin\PermissaoController::class, 'atualizarPermissoes'])->name('permissoes.atualizar');
            });
            
            Route::middleware(['verificar.permissao:permissoes,excluir'])->group(function () {
                Route::delete('/permissoes/{permissao}', [App\Http\Controllers\Admin\PermissaoController::class, 'destroy'])->name('permissoes.destroy');
            });
        });
        
        // Histórico de Ações
        Route::middleware(['verificar.permissao:historico_acoes,visualizar'])->group(function () {
            Route::get('/historico', [App\Http\Controllers\Admin\HistoricoAcoesController::class, 'index'])->name('historico.index');
            Route::get('/historico/{historico}', [App\Http\Controllers\Admin\HistoricoAcoesController::class, 'show'])->name('historico.show');
        });
        
        // Monitoramento
        Route::middleware(['verificar.permissao:monitoramento,visualizar'])->group(function () {
            Route::get('/monitoramento', [App\Http\Controllers\Admin\MonitoramentoController::class, 'index'])->name('monitoramento.index');
        });
    });
    
    // Documentação e Suporte
    Route::get('/documentacao', function () {
        return view('docs.index');
    })->name('docs');
    
    Route::get('/suporte', function () {
        return view('support.index');
    })->name('support');
});
