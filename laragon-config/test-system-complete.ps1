# Script de Teste Completo do Sistema
# PowerShell

Write-Host "============================================================" -ForegroundColor Cyan
Write-Host "   TESTE COMPLETO DO SISTEMA DE INVESTIMENTOS" -ForegroundColor Cyan  
Write-Host "============================================================" -ForegroundColor Cyan
Write-Host ""

# Teste 1: Backend Laravel
Write-Host "[TESTE 1] Verificando Backend Laravel..." -ForegroundColor Yellow
Write-Host ""

try {
    $backendHealth = Invoke-WebRequest -Uri "http://localhost:8000/up" -UseBasicParsing -TimeoutSec 5
    Write-Host "✅ Backend Health Check: " -NoNewline -ForegroundColor Green
    Write-Host "OK (Status: $($backendHealth.StatusCode))" -ForegroundColor White
} catch {
    Write-Host "❌ Backend não está rodando em localhost:8000" -ForegroundColor Red
    Write-Host "   Execute: cd backend && php artisan serve --host=127.0.0.1 --port=8000" -ForegroundColor Yellow
}

try {
    $backendApi = Invoke-WebRequest -Uri "http://localhost:8000/api/investimentos" -UseBasicParsing -TimeoutSec 5
    Write-Host "✅ API Investimentos: " -NoNewline -ForegroundColor Green
    Write-Host "OK (Status: $($backendApi.StatusCode))" -ForegroundColor White
} catch {
    Write-Host "❌ API Investimentos não acessível" -ForegroundColor Red
}

Write-Host ""

# Teste 2: Frontend via Laragon  
Write-Host "[TESTE 2] Verificando Frontend via Laragon..." -ForegroundColor Yellow
Write-Host ""

try {
    $frontend = Invoke-WebRequest -Uri "http://localhost:8080/investimentos-duplos" -UseBasicParsing -TimeoutSec 5
    Write-Host "✅ Frontend Laragon: " -NoNewline -ForegroundColor Green
    Write-Host "OK (Status: $($frontend.StatusCode))" -ForegroundColor White
} catch {
    Write-Host "❌ Frontend não acessível em localhost:8080/investimentos-duplos" -ForegroundColor Red
    Write-Host "   Verifique se o Laragon foi reiniciado após copiar os .conf" -ForegroundColor Yellow
}

Write-Host ""

# Teste 3: Verificar arquivos
Write-Host "[TESTE 3] Verificando arquivos de configuração..." -ForegroundColor Yellow
Write-Host ""

if (Test-Path "D:\laragon\etc\apache2\sites-enabled\apache-frontend.conf") {
    Write-Host "✅ Arquivo apache-frontend.conf copiado para Laragon" -ForegroundColor Green
} else {
    Write-Host "❌ Arquivo apache-frontend.conf NÃO encontrado no Laragon" -ForegroundColor Red
}

if (Test-Path "..\backend\database\database.sqlite") {
    Write-Host "✅ Banco de dados SQLite existe" -ForegroundColor Green
} else {
    Write-Host "❌ Banco de dados SQLite não encontrado" -ForegroundColor Red
}

if (Test-Path "..\frontend\index.html") {
    Write-Host "✅ Frontend index.html existe" -ForegroundColor Green
} else {
    Write-Host "❌ Frontend index.html não encontrado" -ForegroundColor Red
}

Write-Host ""
Write-Host "============================================================" -ForegroundColor Cyan
Write-Host "   INFORMAÇÕES PARA TESTE MANUAL" -ForegroundColor Cyan
Write-Host "============================================================" -ForegroundColor Cyan
Write-Host ""

Write-Host "🌐 URLs para testar no navegador:" -ForegroundColor White
Write-Host "1. Frontend:           http://localhost:8080/investimentos-duplos" -ForegroundColor Green
Write-Host "2. Backend Health:     http://localhost:8000/up" -ForegroundColor Green  
Write-Host "3. API Investimentos:  http://localhost:8000/api/investimentos" -ForegroundColor Green
Write-Host ""

Write-Host "👤 Usuário para login:" -ForegroundColor White
Write-Host "   Email: marisvaldo@gmail.com" -ForegroundColor Yellow
Write-Host "   Senha: 123456" -ForegroundColor Yellow
Write-Host ""

Write-Host "🔧 Comandos úteis:" -ForegroundColor White
Write-Host "   Iniciar Backend: cd backend ; php artisan serve --host=127.0.0.1 --port=8000" -ForegroundColor Cyan
Write-Host "   Recriar DB:      cd backend ; php artisan migrate:fresh --seed" -ForegroundColor Cyan
Write-Host ""

Write-Host "📁 Arquivos importantes:" -ForegroundColor White
Write-Host "   Banco de dados: backend\database\database.sqlite" -ForegroundColor Gray
Write-Host "   Logs Laravel:   backend\storage\logs\laravel.log" -ForegroundColor Gray
Write-Host ""

Read-Host "Pressione Enter para finalizar"