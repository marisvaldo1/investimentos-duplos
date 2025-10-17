<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Api\InvestimentoController;

// Rota para pegar os dados do usuário autenticado
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Rotas de Autenticação
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::middleware('auth:sanctum')->post('/logout', [AuthController::class, 'logout']);

// Rotas para o CRUD de Investimentos, protegidas por autenticação
Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('investimentos', InvestimentoController::class);

    // Rota customizada para resumo mensal
    Route::get('investimentos/resumo-mensal', [InvestimentoController::class, 'resumoMensal']);
});
