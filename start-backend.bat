@echo off
echo ============================================================
echo    INICIALIZACAO DO SISTEMA DE INVESTIMENTOS DUPLOS
echo ============================================================
echo.

cd /d "d:\Sistemas\php\Particulares\investimentos-duplos"

echo [1/5] Verificando estrutura do projeto...
if not exist "backend\" (
    echo ERRO: Pasta backend nao encontrada!
    pause
    exit /b 1
)

if not exist "frontend\" (
    echo ERRO: Pasta frontend nao encontrada!
    pause
    exit /b 1
)

echo [2/5] Entrando na pasta backend...
cd backend

echo [3/5] Verificando dependencias do Laravel...
if not exist "vendor\" (
    echo Instalando dependencias do Composer...
    composer install --no-dev --optimize-autoloader
) else (
    echo Dependencias ja instaladas.
)

echo [4/5] Verificando banco de dados...
if not exist "database\database.sqlite" (
    echo Criando banco SQLite...
    php artisan migrate --seed --force
) else (
    echo Banco de dados ja existe.
)

echo [5/5] Iniciando servidor Laravel...
echo.
echo ============================================================
echo    SERVIDOR BACKEND INICIANDO...
echo ============================================================
echo.
echo URLs do Sistema:
echo - Backend API: http://localhost:8000
echo - Backend API (Laragon): http://investimentos-backend.test
echo - Frontend (Laragon): http://investimentos-frontend.test
echo.
echo Para parar o servidor: Ctrl+C
echo.

php artisan serve --host=0.0.0.0 --port=8000