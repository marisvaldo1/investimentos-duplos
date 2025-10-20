# 🚀 COMO SUBIR E TESTAR O SISTEMA

## Opções de Servidor

Você tem **3 maneiras** de subir o sistema:

### 1️⃣ **MÉTODO RÁPIDO** - Servidor Laravel Standalone
```bash
# Execute o script automático
.\start-backend.bat
```

### 2️⃣ **MÉTODO MANUAL** - Comandos individuais
```bash
# 1. Entre na pasta backend
cd backend

# 2. Instale dependências (se necessário)
composer install

# 3. Execute migrações (se necessário)  
php artisan migrate --seed

# 4. Inicie servidor
php artisan serve --host=0.0.0.0 --port=8000
```

### 3️⃣ **MÉTODO LARAGON** - Servidor Apache + Virtual Hosts
```bash
# 1. Configure o Laragon primeiro
cd laragon-config
.\setup-laragon.bat

# 2. Inicie o Laragon
# (Interface gráfica: Start All)
```

---

## 🧪 TESTANDO O SISTEMA

### Teste Automático
```bash
.\test-system.bat
```

### URLs para Testar

#### Backend (Laravel API)
- **Health Check**: http://localhost:8000/up
- **API Investimentos**: http://localhost:8000/api/investimentos
- **Documentação**: http://localhost:8000/api/documentation

#### Frontend (se Laragon configurado)
- **Interface**: http://investimentos-frontend.test
- **Backend via Laragon**: http://investimentos-backend.test

---

## 📋 CHECKLIST DE TESTE

### ✅ Backend Laravel

1. **Servidor rodando**:
   ```bash
   curl http://localhost:8000/up
   # Deve retornar: {"status":"ok"}
   ```

2. **API funcionando**:
   ```bash
   curl http://localhost:8000/api/investimentos
   # Deve retornar: lista de investimentos
   ```

3. **POST funcionando**:
   ```bash
   curl -X POST http://localhost:8000/api/investimentos \
        -H "Content-Type: application/json" \
        -d '{"nome":"Teste API","valor":1500,"tipo":"acao"}'
   ```

### ✅ Frontend (Laragon)

1. **Página carrega**: http://investimentos-frontend.test
2. **CSS aplicado**: Estilos do Tabler.io visíveis
3. **JavaScript funcionando**: Console sem erros

### ✅ Integração Frontend-Backend

1. **CORS configurado**: Frontend consegue chamar API
2. **Dados carregam**: Dashboard mostra investimentos
3. **Formulários funcionam**: Criação/edição de investimentos

---

## 🔧 TROUBLESHOOTING

### Problema: "Servidor não inicia"
```bash
# Verifique se a porta 8000 está livre
netstat -an | findstr :8000

# Se estiver ocupada, use outra porta
php artisan serve --port=8001
```

### Problema: "Banco não encontrado"
```bash
cd backend
php artisan migrate:fresh --seed
```

### Problema: "Dependências não instaladas"
```bash
cd backend
composer install --optimize-autoloader
```

### Problema: "CORS Error"
- Verifique se `backend/config/cors.php` está configurado
- URLs frontend permitidas devem incluir o domínio do frontend

### Problema: "Laragon não funciona"
1. Verifique se o Laragon está rodando
2. Confirme hosts no Windows: `C:\Windows\System32\drivers\etc\hosts`
3. Copie arquivos `.conf` para pasta do Laragon

---

## 📊 FERRAMENTAS DE TESTE

### 1. **Browser** (Teste Visual)
- http://localhost:8000 - Backend
- http://investimentos-frontend.test - Frontend

### 2. **Thunder Client** (VS Code)
```json
GET http://localhost:8000/api/investimentos
GET http://localhost:8000/up
POST http://localhost:8000/api/investimentos
{
  "nome": "Bitcoin",
  "valor": 50000,
  "tipo": "crypto"
}
```

### 3. **Postman**
- Importe collection com endpoints da API
- Teste autenticação Sanctum
- Valide responses JSON

### 4. **cURL** (Linha de comando)
```bash
# Health check
curl http://localhost:8000/up

# Listar investimentos  
curl http://localhost:8000/api/investimentos

# Criar investimento
curl -X POST http://localhost:8000/api/investimentos \
     -H "Content-Type: application/json" \
     -d '{"nome":"Teste","valor":1000,"tipo":"acao"}'
```

---

## 🎯 PRÓXIMOS PASSOS

1. **Teste básico**: Execute `.\start-backend.bat`
2. **Verifique API**: Acesse http://localhost:8000/api/investimentos
3. **Configure Laragon**: Execute `laragon-config\setup-laragon.bat`
4. **Teste frontend**: Acesse http://investimentos-frontend.test
5. **Desenvolva**: Use URLs configuradas para desenvolvimento

---

## 📞 SUPORTE

**Logs importantes**:
- Laravel: `backend/storage/logs/laravel.log`
- Apache: `laragon-config/backend-error.log`

**Arquivos de configuração**:
- Backend: `backend/.env`
- CORS: `backend/config/cors.php`
- Laragon: `laragon-config/*.conf`