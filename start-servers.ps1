# Script para iniciar Backend (8000) e Frontend (8080)
# Sistema de Investimentos

Write-Host "===========================================" -ForegroundColor Cyan
Write-Host "  Sistema de Investimentos" -ForegroundColor Yellow
Write-Host "===========================================" -ForegroundColor Cyan
Write-Host ""

# Verificar se as portas já estão em uso
$backend = netstat -an | Select-String ":8000"
$frontend = netstat -an | Select-String ":8080"

if ($backend) {
    Write-Host "[AVISO] Porta 8000 já está em uso!" -ForegroundColor Red
    $response = Read-Host "Deseja continuar mesmo assim? (s/n)"
    if ($response -ne "s") {
        exit
    }
}

if ($frontend) {
    Write-Host "[AVISO] Porta 8080 já está em uso!" -ForegroundColor Red
    $response = Read-Host "Deseja continuar mesmo assim? (s/n)"
    if ($response -ne "s") {
        exit
    }
}

Write-Host ""
Write-Host "Iniciando servidores..." -ForegroundColor Green
Write-Host ""

# Iniciar Backend Laravel (porta 8000)
Write-Host "[1/2] Iniciando Backend API (porta 8000)..." -ForegroundColor Yellow
Start-Process powershell -ArgumentList "-NoExit", "-Command", "cd backend; Write-Host 'Backend Laravel - Porta 8000' -ForegroundColor Cyan; php artisan serve --host=127.0.0.1 --port=8000"

Start-Sleep -Seconds 2

# Iniciar Frontend (porta 8080)
Write-Host "[2/2] Iniciando Frontend (porta 8080)..." -ForegroundColor Yellow
Start-Process powershell -ArgumentList "-NoExit", "-Command", "cd frontend; Write-Host 'Frontend - Porta 8080' -ForegroundColor Cyan; php server.php"

Start-Sleep -Seconds 2

Write-Host ""
Write-Host "===========================================" -ForegroundColor Green
Write-Host "  Servidores Iniciados!" -ForegroundColor Green
Write-Host "===========================================" -ForegroundColor Green
Write-Host ""
Write-Host "Backend API:  http://localhost:8000" -ForegroundColor Cyan
Write-Host "Frontend:     http://localhost:8080" -ForegroundColor Cyan
Write-Host ""
Write-Host "Acesse:       http://localhost:8080" -ForegroundColor Yellow
Write-Host ""
Write-Host "Credenciais de teste:" -ForegroundColor White
Write-Host "  Email:    marisvaldo@gmail.com" -ForegroundColor Gray
Write-Host "  Senha:    123456" -ForegroundColor Gray
Write-Host ""
Write-Host "Para parar os servidores, feche as janelas do PowerShell" -ForegroundColor Yellow
Write-Host "===========================================" -ForegroundColor Green
