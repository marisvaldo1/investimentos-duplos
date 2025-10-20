@echo off
echo ============================================================
echo    TESTE COMPLETO DO SISTEMA DE INVESTIMENTOS
echo ============================================================
echo.

cd /d "d:\Sistemas\php\Particulares\investimentos-duplos"

echo [TESTE 1] Verificando Backend Laravel...
echo.
echo Testando endpoints da API...

echo - GET /api/investimentos
curl -s -w "Status: %%{http_code}\n" http://localhost:8000/api/investimentos || echo Servidor nao esta rodando

echo.
echo - GET /up (Health Check)
curl -s -w "Status: %%{http_code}\n" http://localhost:8000/up || echo Servidor nao esta rodando

echo.
echo [TESTE 2] Verificando Frontend...
echo.
if exist "frontend\index.html" (
    echo ✅ Frontend configurado
    echo Arquivo principal: frontend\index.html
) else (
    echo ❌ Frontend nao encontrado
)

echo.
echo [TESTE 3] Verificando Laragon (se configurado)...
echo.
echo Testando URLs do Laragon:
echo - Backend: http://investimentos-backend.test
curl -s -w "Status: %%{http_code}\n" http://investimentos-backend.test/up --max-time 5 || echo Laragon nao configurado ou nao esta rodando

echo - Frontend: http://investimentos-frontend.test  
curl -s -w "Status: %%{http_code}\n" http://investimentos-frontend.test --max-time 5 || echo Laragon nao configurado ou nao esta rodando

echo.
echo ============================================================
echo    INFORMACOES PARA TESTE MANUAL
echo ============================================================
echo.
echo URLs para testar no browser:
echo 1. Backend Laravel:     http://localhost:8000
echo 2. API Health Check:    http://localhost:8000/up  
echo 3. API Investimentos:   http://localhost:8000/api/investimentos
echo 4. Backend Laragon:     http://investimentos-backend.test
echo 5. Frontend Laragon:    http://investimentos-frontend.test
echo.
echo Teste Postman/Thunder Client:
echo - GET http://localhost:8000/api/investimentos
echo - POST http://localhost:8000/api/investimentos
echo   Body: {"nome":"Teste","valor":1000,"tipo":"acao"}
echo.
echo Banco de dados: backend\database\database.sqlite
echo Logs: backend\storage\logs\laravel.log
echo.
pause