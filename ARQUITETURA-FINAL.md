# Sistema de Investimentos - Arquitetura Final
## Backend (8000) + Frontend (8080) Separados

---

## 🏗️ **Arquitetura Implementada**

```
┌─────────────────────────────────────────────┐
│          NAVEGADOR (Cliente)                │
│         http://localhost:8080               │
└─────────────────┬───────────────────────────┘
                  │
                  │ Requisições de páginas (HTML/CSS/JS)
                  ▼
┌─────────────────────────────────────────────┐
│      FRONTEND - Servidor PHP                │
│         Porta: 8080                         │
│   frontend/public/                          │
│   ├── index.html (roteamento)               │
│   ├── login.html                            │
│   ├── dashboard.html                        │
│   ├── css/ (estilos)                        │
│   └── js/ (lógica)                          │
└─────────────────┬───────────────────────────┘
                  │
                  │ Requisições API (AJAX)
                  ▼
┌─────────────────────────────────────────────┐
│      BACKEND - Laravel API                  │
│         Porta: 8000                         │
│   backend/                                  │
│   ├── routes/api.php                        │
│   ├── app/Http/Controllers/                 │
│   └── database/                             │
└─────────────────────────────────────────────┘
```

---

## 📁 **Estrutura de Arquivos**

```
investimentos-duplos/
├── backend/                    # Laravel Backend API
│   ├── app/
│   ├── config/
│   ├── database/
│   ├── routes/
│   │   ├── api.php            # Rotas da API
│   │   └── web.php            # Apenas info da API
│   └── .env                   # Configurações
│
├── frontend/                   # Frontend Estático
│   ├── public/
│   │   ├── index.html         # Roteamento principal
│   │   ├── login.html         # Página de login
│   │   ├── dashboard.html     # Página do dashboard
│   │   ├── css/
│   │   │   ├── login.css
│   │   │   └── dashboard.css
│   │   └── js/
│   │       ├── login.js
│   │       └── dashboard.js
│   └── server.php             # Servidor PHP simples
│
└── start-servers.ps1           # Script para iniciar tudo
```

---

## 🚀 **Como Iniciar o Sistema**

### Opção 1: Script Automático (Recomendado)
```powershell
# Inicia ambos os servidores automaticamente
powershell -ExecutionPolicy Bypass -File start-servers.ps1
```

### Opção 2: Manual

**Terminal 1 - Backend:**
```bash
cd backend
php artisan serve --host=127.0.0.1 --port=8000
```

**Terminal 2 - Frontend:**
```bash
cd frontend
php server.php
```

---

## 🌐 **URLs do Sistema**

| Componente | URL | Descrição |
|------------|-----|-----------|
| **Frontend** | http://localhost:8080 | Acesso principal do usuário |
| Login | http://localhost:8080/login.html | Página de autenticação |
| Dashboard | http://localhost:8080/dashboard.html | Painel do usuário |
| **Backend** | http://localhost:8000 | API Laravel |
| API Info | http://localhost:8000/ | Informações da API |
| API Login | http://localhost:8000/api/login | Endpoint de autenticação |
| API User | http://localhost:8000/api/user | Dados do usuário |

---

## 🔐 **Fluxo de Autenticação**

### 1. **Acesso Inicial**
```
Usuário acessa: http://localhost:8080
        ↓
index.html verifica token no localStorage
        ↓
Token existe? → Valida com API → Dashboard
Token não existe? → Login
```

### 2. **Login**
```
Usuário preenche formulário em login.html
        ↓
JavaScript (login.js) envia POST para:
http://localhost:8000/api/login
        ↓
Backend valida credenciais
        ↓
Retorna { token, user }
        ↓
Frontend salva token no localStorage e cookie
        ↓
Redireciona para dashboard.html
```

### 3. **Dashboard**
```
dashboard.html carrega
        ↓
dashboard.js verifica token
        ↓
Faz requisições autenticadas para API:
GET http://localhost:8000/api/user
GET http://localhost:8000/api/investimentos
        ↓
Exibe dados do usuário
```

### 4. **Logout**
```
Usuário clica em "Sair"
        ↓
JavaScript limpa localStorage e cookies
        ↓
Redireciona para login.html
```

---

## 🔧 **Configurações Importantes**

### Backend (.env)
```env
APP_URL=http://localhost:8000
FRONTEND_URL=http://localhost:8080
SANCTUM_STATEFUL_DOMAINS=localhost:8080,127.0.0.1:8080,localhost:8000,127.0.0.1:8000
SESSION_DRIVER=database
```

### CORS (backend/config/cors.php)
```php
'allowed_origins' => [
    'http://localhost:8080',
    'http://127.0.0.1:8080',
    'http://localhost:8000',
    'http://127.0.0.1:8000',
],
'supports_credentials' => true,
```

### JavaScript (frontend/public/js/)
```javascript
// API Backend sempre na porta 8000
this.apiUrl = 'http://localhost:8000/api';
```

---

## 🔍 **Endpoints da API**

### Públicos (sem autenticação)
```
POST /api/login
Body: { "email": "...", "password": "..." }
Response: { "success": true, "token": "...", "user": {...} }
```

### Protegidos (requer token)
```
GET /api/user
Headers: Authorization: Bearer {token}
Response: { "id": 1, "name": "...", "email": "..." }

GET /api/investimentos
Headers: Authorization: Bearer {token}
Response: [ {...}, {...} ]
```

---

## 👤 **Credenciais de Teste**

```
Email:    marisvaldo@gmail.com
Senha:    123456
```

Ou

```
Email:    admin@investimentos.com
Senha:    password
```

---

## ✅ **Checklist de Funcionamento**

- [x] Backend Laravel rodando na porta 8000
- [x] Frontend PHP rodando na porta 8080
- [x] CORS configurado corretamente
- [x] Sanctum sem CSRF para API
- [x] Login funcional
- [x] Redirecionamento correto para dashboard após login
- [x] Dashboard carrega dados do usuário
- [x] Logout funciona e redireciona para login
- [x] CSS e JS em arquivos separados
- [x] Sem código inline

---

## 🐛 **Solução de Problemas**

### Erro: "CSRF token mismatch"
**Solução:** Removido `EnsureFrontendRequestsAreStateful` do grupo API

### Erro: "CORS policy"
**Solução:** Adicionado `localhost:8080` em `allowed_origins` no cors.php

### Erro: "Token inválido"
**Solução:** Verificar se o token está sendo enviado no header `Authorization: Bearer {token}`

### Login redireciona para login novamente
**Solução:** Agora o frontend está separado na porta 8080 e gerencia suas próprias rotas

---

## 📊 **Comandos Úteis**

### Limpar cache do Laravel
```bash
cd backend
php artisan config:clear
php artisan cache:clear
php artisan route:clear
```

### Verificar rotas da API
```bash
cd backend
php artisan route:list --path=api
```

### Testar API via PowerShell
```powershell
$body = @{ email = "marisvaldo@gmail.com"; password = "123456" } | ConvertTo-Json
Invoke-RestMethod -Uri "http://localhost:8000/api/login" -Method Post -ContentType "application/json" -Body $body
```

### Verificar portas em uso
```powershell
netstat -an | Select-String ":8000"
netstat -an | Select-String ":8080"
```

---

## 🎯 **Diferenças da Arquitetura Anterior**

| Aspecto | Antes | Agora |
|---------|-------|-------|
| Backend | Porta 8000 (Laravel) | ✅ Porta 8000 (Laravel) |
| Frontend | Servido pelo Laravel | ✅ Porta 8080 (PHP simples) |
| Arquivos | Blade templates | ✅ HTML estático |
| Roteamento | Routes web.php | ✅ JavaScript no cliente |
| CSS/JS | Blade com asset() | ✅ Referência direta |

---

## 🎉 **Sistema Funcionando!**

- ✅ **Backend** na porta **8000**
- ✅ **Frontend** na porta **8080**  
- ✅ Arquitetura **separada** e **escalável**
- ✅ Sem **CSRF** em rotas API
- ✅ **CORS** configurado
- ✅ **Login/Logout** funcionando
- ✅ **Redirecionamento** correto após autenticação

---

**Pronto para desenvolvimento! 🚀**
