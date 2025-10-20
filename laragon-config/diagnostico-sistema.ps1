# Script de Diagnóstico e Correção do Laragon
# PowerShell

Write-Host "🔧 DIAGNÓSTICO DO SISTEMA DE INVESTIMENTOS" -ForegroundColor Cyan
Write-Host "============================================" -ForegroundColor Cyan
Write-Host ""

# 1. Verificar se o Laragon está rodando
Write-Host "📋 1. VERIFICANDO LARAGON..." -ForegroundColor Yellow

$laragonProcess = Get-Process -Name "laragon" -ErrorAction SilentlyContinue
if ($laragonProcess) {
    Write-Host "✅ Laragon está rodando (PID: $($laragonProcess.Id))" -ForegroundColor Green
} else {
    Write-Host "❌ Laragon NÃO está rodando" -ForegroundColor Red
    Write-Host "   → Abra o Laragon e clique em 'Start All'" -ForegroundColor Yellow
}

# 2. Verificar Apache
Write-Host ""
Write-Host "📋 2. VERIFICANDO APACHE..." -ForegroundColor Yellow

$apacheProcess = Get-Process -Name "httpd" -ErrorAction SilentlyContinue
if ($apacheProcess) {
    Write-Host "✅ Apache está rodando" -ForegroundColor Green
    
    # Verificar se está na porta 8080
    $port8080 = netstat -an | Select-String ":8080.*LISTENING"
    if ($port8080) {
        Write-Host "✅ Apache escutando na porta 8080" -ForegroundColor Green
    } else {
        Write-Host "⚠️ Apache não está na porta 8080" -ForegroundColor Yellow
        Write-Host "   → Verifique a configuração do Laragon" -ForegroundColor Yellow
    }
} else {
    Write-Host "❌ Apache NÃO está rodando" -ForegroundColor Red
}

# 3. Verificar arquivo de configuração
Write-Host ""
Write-Host "📋 3. VERIFICANDO CONFIGURAÇÕES..." -ForegroundColor Yellow

$confPathD = "D:\laragon\etc\apache2\sites-enabled\apache-frontend.conf"
$confPathC = "C:\laragon\etc\apache2\sites-enabled\apache-frontend.conf"

if (Test-Path $confPathD) {
    Write-Host "✅ Configuração encontrada em D:\laragon" -ForegroundColor Green
} elseif (Test-Path $confPathC) {
    Write-Host "✅ Configuração encontrada em C:\laragon" -ForegroundColor Green
} else {
    Write-Host "❌ Arquivo de configuração NÃO encontrado" -ForegroundColor Red
    Write-Host "   → Executando cópia automática..." -ForegroundColor Yellow
    
    # Tentar copiar automaticamente
    if (Test-Path "D:\laragon\etc\apache2\sites-enabled\") {
        Copy-Item "apache-frontend.conf" "D:\laragon\etc\apache2\sites-enabled\" -Force
        Write-Host "✅ Arquivo copiado para D:\laragon" -ForegroundColor Green
    } elseif (Test-Path "C:\laragon\etc\apache2\sites-enabled\") {
        Copy-Item "apache-frontend.conf" "C:\laragon\etc\apache2\sites-enabled\" -Force
        Write-Host "✅ Arquivo copiado para C:\laragon" -ForegroundColor Green
    } else {
        Write-Host "❌ Pasta sites-enabled não encontrada" -ForegroundColor Red
    }
}

# 4. Testar conectividade
Write-Host ""
Write-Host "📋 4. TESTANDO CONECTIVIDADE..." -ForegroundColor Yellow

# Testar backend
try {
    $backendTest = Invoke-WebRequest -Uri "http://localhost:8000/" -UseBasicParsing -TimeoutSec 3
    Write-Host "✅ Backend respondendo (Status: $($backendTest.StatusCode))" -ForegroundColor Green
} catch {
    Write-Host "❌ Backend não está respondendo" -ForegroundColor Red
    Write-Host "   → Execute: cd backend && php artisan serve --host=127.0.0.1 --port=8000" -ForegroundColor Yellow
}

# Testar frontend
try {
    $frontendTest = Invoke-WebRequest -Uri "http://localhost:8080/investimentos-duplos/" -UseBasicParsing -TimeoutSec 3
    Write-Host "✅ Frontend respondendo (Status: $($frontendTest.StatusCode))" -ForegroundColor Green
} catch {
    Write-Host "❌ Frontend não está respondendo" -ForegroundColor Red
    Write-Host "   → Verifique se o Laragon foi reiniciado após copiar o .conf" -ForegroundColor Yellow
}

# 5. Verificar arquivos do projeto
Write-Host ""
Write-Host "📋 5. VERIFICANDO ARQUIVOS DO PROJETO..." -ForegroundColor Yellow

$frontendIndex = Test-Path "..\frontend\index.html"
$frontendLogin = Test-Path "..\frontend\login.html"
$backendEnv = Test-Path "..\backend\.env"

Write-Host "Frontend index.html: $(if($frontendIndex){'✅'}else{'❌'})" -ForegroundColor $(if($frontendIndex){'Green'}else{'Red'})
Write-Host "Frontend login.html: $(if($frontendLogin){'✅'}else{'❌'})" -ForegroundColor $(if($frontendLogin){'Green'}else{'Red'})
Write-Host "Backend .env: $(if($backendEnv){'✅'}else{'❌'})" -ForegroundColor $(if($backendEnv){'Green'}else{'Red'})

# 6. Comandos de solução
Write-Host ""
Write-Host "🔧 COMANDOS DE SOLUÇÃO" -ForegroundColor Cyan
Write-Host "=====================" -ForegroundColor Cyan
Write-Host ""

Write-Host "Para iniciar o Backend:" -ForegroundColor White
Write-Host "cd ..\backend" -ForegroundColor Gray
Write-Host "php artisan serve --host=127.0.0.1 --port=8000" -ForegroundColor Gray
Write-Host ""

Write-Host "Para configurar o Laragon:" -ForegroundColor White
Write-Host "1. Copie apache-frontend.conf para sites-enabled/" -ForegroundColor Gray
Write-Host "2. No Laragon: Stop All -> Start All" -ForegroundColor Gray
Write-Host "3. Verifique se Apache está na porta 8080" -ForegroundColor Gray
Write-Host ""

Write-Host "URLs de teste:" -ForegroundColor White
Write-Host "Backend: http://localhost:8000/" -ForegroundColor Green
Write-Host "API Login (GET): http://localhost:8000/api/login" -ForegroundColor Green
Write-Host "Frontend: http://localhost:8080/investimentos-duplos/" -ForegroundColor Green

Write-Host ""
Read-Host "Pressione Enter para continuar"