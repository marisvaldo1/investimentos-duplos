# Diagnostico do Sistema - Investimentos Duplos
# Script para verificar configuracao do Laragon e conectividade

Write-Host "=== DIAGNOSTICO DO SISTEMA ===" -ForegroundColor Yellow
Write-Host ""

# 1. Verificar processos do Laragon
Write-Host "1. PROCESSOS DO LARAGON:" -ForegroundColor Cyan
$laraprocesses = Get-Process | Where-Object { $_.ProcessName -like "*apache*" -or $_.ProcessName -like "*httpd*" -or $_.ProcessName -like "*mysql*" }
if ($laraprocesses) {
    Write-Host "Processos encontrados:" -ForegroundColor Green
    $laraprocesses | Format-Table ProcessName, Id, CPU -AutoSize
} else {
    Write-Host "Nenhum processo do Laragon encontrado" -ForegroundColor Red
}

# 2. Verificar portas
Write-Host ""
Write-Host "2. PORTAS EM USO:" -ForegroundColor Cyan
try {
    $ports = @(80, 8080, 3000, 8000)
    foreach ($port in $ports) {
        $connection = Test-NetConnection -ComputerName localhost -Port $port -WarningAction SilentlyContinue
        if ($connection.TcpTestSucceeded) {
            Write-Host "Porta $port: ATIVA" -ForegroundColor Green
        } else {
            Write-Host "Porta $port: INATIVA" -ForegroundColor Red
        }
    }
} catch {
    Write-Host "Erro ao verificar portas: $($_.Exception.Message)" -ForegroundColor Red
}

# 3. Verificar arquivos de configuracao
Write-Host ""
Write-Host "3. ARQUIVOS DE CONFIGURACAO:" -ForegroundColor Cyan

$configFiles = @(
    "apache-frontend.conf",
    "apache-backend.conf"
)

foreach ($file in $configFiles) {
    if (Test-Path $file) {
        Write-Host "$file: EXISTE" -ForegroundColor Green
        $size = (Get-Item $file).Length
        Write-Host "  Tamanho: $size bytes" -ForegroundColor Gray
    } else {
        Write-Host "$file: NAO ENCONTRADO" -ForegroundColor Red
    }
}

# 4. Testar conectividade
Write-Host ""
Write-Host "4. TESTE DE CONECTIVIDADE:" -ForegroundColor Cyan

$urls = @(
    "http://localhost:8080/investimentos-duplos",
    "http://localhost:8000/api/login"
)

foreach ($url in $urls) {
    try {
        Write-Host "Testando: $url" -ForegroundColor Gray
        $response = Invoke-WebRequest -Uri $url -Method GET -TimeoutSec 5 -ErrorAction Stop
        Write-Host "  Status: $($response.StatusCode) - OK" -ForegroundColor Green
    } catch {
        Write-Host "  Status: ERRO - $($_.Exception.Message)" -ForegroundColor Red
    }
}

# 5. Verificar estrutura de diretorios
Write-Host ""
Write-Host "5. ESTRUTURA DE DIRETORIOS:" -ForegroundColor Cyan

$basePath = "d:\Sistemas\php\Particulares\investimentos-duplos"
$dirs = @("backend", "frontend", "laragon-config")

foreach ($dir in $dirs) {
    $fullPath = Join-Path $basePath $dir
    if (Test-Path $fullPath) {
        $count = (Get-ChildItem $fullPath -Recurse | Measure-Object).Count
        Write-Host "$dir: EXISTE ($count arquivos)" -ForegroundColor Green
    } else {
        Write-Host "$dir: NAO ENCONTRADO" -ForegroundColor Red
    }
}

# Sugestoes
Write-Host ""
Write-Host "=== SUGESTOES ===" -ForegroundColor Yellow
Write-Host "Se o frontend nao estiver acessivel:" -ForegroundColor White
Write-Host "1. Copie apache-frontend.conf para sites-enabled/" -ForegroundColor Gray
Write-Host "2. No Laragon: Stop All -> Start All" -ForegroundColor Gray
Write-Host "3. Verifique se Apache esta na porta 8080" -ForegroundColor Gray
Write-Host ""
Write-Host "URLs do sistema:" -ForegroundColor White
Write-Host "Backend: http://localhost:8000/api/login" -ForegroundColor Green
Write-Host "Frontend: http://localhost:8080/investimentos-duplos" -ForegroundColor Green

Write-Host ""
Write-Host "Diagnostico concluido!" -ForegroundColor Yellow