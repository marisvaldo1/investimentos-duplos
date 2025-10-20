# COMO INICIALIZAR O SISTEMA - Guia Rápido

## ✅ CONFIGURAÇÃO CONCLUÍDA

Todas as configurações foram atualizadas para usar **localhost** sem domínios .test.

## 🚀 COMO SUBIR OS SERVIDORES

### 1. BACKEND (Laravel API)

Abra um terminal PowerShell no projeto e execute:

```powershell
cd backend
php artisan migrate:fresh --seed
php artisan serve --host=127.0.0.1 --port=8000
```

**URLs do Backend:**
- API: http://localhost:8000
- Health Check: http://localhost:8000/up
- Investimentos: http://localhost:8000/api/investimentos

### 2. FRONTEND (Interface Web)

**Opção A - Via Laragon (Recomendado):**

1. Copie os arquivos de configuração:
   ```
   laragon-config\apache-frontend.conf → D:\laragon\etc\apache2\sites-enabled\
   ```

2. Reinicie o Laragon (Stop All → Start All)

3. Acesse: **http://localhost:8080/investimentos-duplos**

**Opção B - Servidor Local:**
```powershell
cd frontend
python -m http.server 3000
# Acesse: http://localhost:3000
```

## 👤 USUÁRIO ADMINISTRADOR

**Email:** marisvaldo@gmail.com  
**Senha:** 123456  
**Perfil:** Administrador com acesso total

## 🔗 URLs FINAIS

| Serviço | URL |
|---------|-----|
| **Frontend** | http://localhost:8080/investimentos-duplos |
| **Backend API** | http://localhost:8000 |
| **Health Check** | http://localhost:8000/up |
| **API Investimentos** | http://localhost:8000/api/investimentos |

## 🧪 TESTE RÁPIDO

Execute o script de teste:
```powershell
.\test-system.bat
```

Ou teste manualmente:
```powershell
# Testar backend
Invoke-WebRequest -Uri http://localhost:8000/up -UseBasicParsing
Invoke-WebRequest -Uri http://localhost:8000/api/investimentos -UseBasicParsing

# Testar frontend (no navegador)
# http://localhost:8080/investimentos-duplos
```

## ⚙️ CONFIGURAÇÕES ATUALIZADAS

✅ **frontend/index.html** - API aponta para localhost:8000  
✅ **backend/.env** - APP_URL = http://localhost:8000  
✅ **backend/config/cors.php** - Permite localhost:8080  
✅ **backend/bootstrap/app.php** - CORS middleware adicionado  
✅ **UserSeeder** - Usuário marisvaldo@gmail.com criado  
✅ **laragon-config/** - Arquivos atualizados para localhost  

## 🔧 TROUBLESHOOTING

**Backend não sobe:**
- Verifique se o PHP está no PATH: `php -v`
- Verifique se a porta 8000 está livre: `netstat -an | findstr :8000`

**Frontend não carrega:**
- Confirme que o Laragon está rodando na porta 8080
- Verifique se os arquivos .conf foram copiados para sites-enabled

**Erro de CORS:**
- Verifique se o backend está rodando
- Confirme que o CORS permite localhost:8080

**Banco de dados:**
- Localização: `backend/database/database.sqlite`
- Recriar: `php artisan migrate:fresh --seed`

## 📝 PRÓXIMOS PASSOS

1. Execute `cd backend && php artisan serve`
2. Configure o Laragon e acesse http://localhost:8080/investimentos-duplos
3. Faça login com marisvaldo@gmail.com / 123456
4. Teste as funcionalidades do sistema

**Sistema pronto para uso! 🎉**