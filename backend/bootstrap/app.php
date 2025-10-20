<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Registrar aliases de middleware
        $middleware->alias([
            'verificar.permissao' => \App\Http\Middleware\VerificarPermissao::class,
            'registrar.acao' => \App\Http\Middleware\RegistrarAcao::class,
        ]);

        // Adicionar middleware global de auditoria para rotas API
        // Removido EnsureFrontendRequestsAreStateful para evitar CSRF em API
        $middleware->group('api', [
            \Illuminate\Http\Middleware\HandleCors::class,
            \Illuminate\Routing\Middleware\ThrottleRequests::class.':api',
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
            \App\Http\Middleware\RegistrarAcao::class, // Auditoria global
        ]);
    })

    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
