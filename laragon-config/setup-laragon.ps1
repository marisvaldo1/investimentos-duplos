# Setup do Laragon para Sistema de Investimentos
# PowerShell Script

Write-Host "Configurando Laragon para Investimentos Duplos..." -ForegroundColor Green
Write-Host ""

# Verificar se o Laragon está rodando
Write-Host "Verificando Laragon..." -ForegroundColor Yellow
$laragonProcess = Get-Process -Name "laragon" -ErrorAction SilentlyContinue

if ($laragonProcess) {
    Write-Host "✅ Laragon está rodando." -ForegroundColor Green
} else {
    Write-Host "❌ AVISO: Laragon não está rodando. Por favor, inicie o Laragon primeiro." -ForegroundColor Red
    Read-Host "Pressione Enter para continuar..."
    exit 1
}

Write-Host ""
Write-Host "=== INSTRUÇÕES PARA CONFIGURAÇÃO DO LARAGON ===" -ForegroundColor Cyan
Write-Host ""
Write-Host "1. CONFIGURAÇÃO DOS VIRTUAL HOSTS:"
Write-Host "   - Copie o arquivo 'apache-frontend.conf' para a pasta de configuração do Laragon"
Write-Host "   - Caminho típico: D:\laragon\etc\apache2\sites-enabled\"
Write-Host ""
Write-Host "2. CONFIGURAR LARAGON:"
Write-Host "   - Verifique se o Apache está rodando na porta 8080"
Write-Host "   - Não é necessário editar o arquivo hosts"
Write-Host "   - Os virtual hosts usarão localhost:8080"
Write-Host ""
Write-Host "3. REINICIAR SERVIÇOS:"
Write-Host "   - No Laragon, clique em 'Stop All'"
Write-Host "   - Depois clique em 'Start All'"
Write-Host ""
Write-Host "4. TESTAR ACESSO:"
Write-Host "   - Frontend: http://localhost:8080/investimentos-duplos" -ForegroundColor Green
Write-Host "   - Backend API: http://localhost:8000 (se usar php artisan serve)" -ForegroundColor Green
Write-Host "   - Usuário admin: marisvaldo@gmail.com / 123456" -ForegroundColor Yellow
Write-Host ""

# Tentar copiar arquivos automaticamente
Write-Host ""
$choice = Read-Host "Deseja copiar os arquivos de configuração automaticamente? (S/N)"

if ($choice -eq "S" -or $choice -eq "s") {
    Write-Host "Copiando arquivos de configuração..." -ForegroundColor Yellow
    
    # Verificar D:\laragon primeiro
    if (Test-Path "D:\laragon\etc\apache2\sites-enabled\") {
        try {
            Copy-Item "apache-frontend.conf" "D:\laragon\etc\apache2\sites-enabled\" -Force
            Write-Host "✅ Arquivos copiados com sucesso para D:\laragon!" -ForegroundColor Green
            Write-Host ""
            Write-Host "⚠️ IMPORTANTE: Reinicie o Laragon para aplicar as mudanças." -ForegroundColor Yellow
        } catch {
            Write-Host "❌ Erro ao copiar para D:\laragon: $($_.Exception.Message)" -ForegroundColor Red
        }
    } 
    # Tentar C:\laragon se D:\ não existir
    elseif (Test-Path "C:\laragon\etc\apache2\sites-enabled\") {
        try {
            Copy-Item "apache-frontend.conf" "C:\laragon\etc\apache2\sites-enabled\" -Force
            Write-Host "✅ Arquivos copiados com sucesso para C:\laragon!" -ForegroundColor Green
            Write-Host ""
            Write-Host "⚠️ IMPORTANTE: Reinicie o Laragon para aplicar as mudanças." -ForegroundColor Yellow
        } catch {
            Write-Host "❌ Erro ao copiar para C:\laragon: $($_.Exception.Message)" -ForegroundColor Red
        }
    } 
    else {
        Write-Host "❌ ERRO: Pasta do Laragon não encontrada em D:\laragon nem C:\laragon" -ForegroundColor Red
        Write-Host "Por favor, copie os arquivos manualmente para:" -ForegroundColor Yellow
        Write-Host "   [CAMINHO_LARAGON]\etc\apache2\sites-enabled\"
    }
}

Write-Host ""
Write-Host "=== ESTRUTURA DO PROJETO ===" -ForegroundColor Cyan
Write-Host ""
Write-Host "backend/          - API Laravel (localhost:8000)" -ForegroundColor White
Write-Host "frontend/         - Interface HTML/CSS/JS (localhost:8080/investimentos-duplos)" -ForegroundColor White
Write-Host "laragon-config/   - Arquivos de configuração do Laragon" -ForegroundColor White
Write-Host ""
Write-Host "🎉 Configuração concluída!" -ForegroundColor Green

Read-Host "Pressione Enter para continuar..."