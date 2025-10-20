@echo off
echo Configurando Laragon para Investimentos Duplos...
echo.

:: Verificar se o Laragon está rodando
echo Verificando Laragon...
tasklist /FI "IMAGENAME eq laragon.exe" | findstr /I "laragon.exe" >NUL 2>&1
if "%ERRORLEVEL%"=="0" (
    echo Laragon está rodando.
) else (
    echo AVISO: Laragon não está rodando. Por favor, inicie o Laragon primeiro.
    pause
    exit /b 1
)

echo.
echo === INSTRUÇÕES PARA CONFIGURAÇÃO DO LARAGON ===
echo.
echo 1. CONFIGURAÇÃO DOS VIRTUAL HOSTS:
echo    - Copie o arquivo 'apache-backend.conf' para a pasta de configuração do Laragon
echo    - Copie o arquivo 'apache-frontend.conf' para a pasta de configuração do Laragon
echo    - Caminho típico: D:\laragon\etc\apache2\sites-enabled\
echo.
echo 2. CONFIGURAR LARAGON:
echo    - Verifique se o Apache esta rodando na porta 8080
echo    - Nao e necessario editar o arquivo hosts
echo    - Os virtual hosts usarao localhost:8080
echo.
echo 3. REINICIAR SERVIÇOS:
echo    - No Laragon, clique em "Stop All"
echo    - Depois clique em "Start All"
echo.
echo 4. TESTAR ACESSO:
echo    - Frontend: http://localhost:8080/investimentos-duplos
echo    - Backend API: http://localhost:8000 (se usar php artisan serve)
echo    - Usuario admin: marisvaldo@gmail.com / 123456
echo.

:: Criar comandos de cópia rápida
echo.
echo Deseja copiar os arquivos de configuração automaticamente?
echo (Tentará D:\laragon ou C:\laragon)
echo.
set /p choice=Digite S para copiar ou N para pular (S/N): 

if /i "%choice%"=="S" (
    echo Copiando arquivos de configuração...
    
    if exist "D:\laragon\etc\apache2\sites-enabled\" (
        copy "apache-frontend.conf" "D:\laragon\etc\apache2\sites-enabled\"
        echo Arquivos copiados com sucesso!
        echo.
        echo IMPORTANTE: Reinicie o Laragon para aplicar as mudanças.
    ) else (
        echo ERRO: Pasta do Laragon não encontrada em D:\laragon
        echo Verificando C:\laragon...
        if exist "C:\laragon\etc\apache2\sites-enabled\" (
            copy "apache-frontend.conf" "C:\laragon\etc\apache2\sites-enabled\"
            echo Arquivos copiados com sucesso!
            echo.
            echo IMPORTANTE: Reinicie o Laragon para aplicar as mudanças.
        ) else (
            echo ERRO: Pasta do Laragon não encontrada
            echo Por favor, copie os arquivos manualmente.
        )
    )
)

echo.
echo === ESTRUTURA DO PROJETO ===
echo.
echo backend/          - API Laravel (localhost:8000)
echo frontend/         - Interface HTML/CSS/JS (localhost:8080/investimentos-duplos)  
echo laragon-config/   - Arquivos de configuração do Laragon
echo.
echo Configuração concluída!
pause