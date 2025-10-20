# Configuração do Sistema de Investimentos
## Laravel Backend + Frontend Integrado

### ✅ **Arquitetura Implementada**

- **Backend Laravel**: Porta 8000
- **Frontend Laravel**: Servido pela mesma porta 8000
- **Sem servidor Python**: Tudo roda no Laravel
- **Estrutura**: Arquivos CSS e JS separados dos Blade templates

---

## 📁 **Estrutura de Arquivos**

```
backend/
├── public/
│   ├── css/
│   │   ├── login.css           # Estilos da página de login
│   │   └── dashboard.css       # Estilos do dashboard
│   └── js/
│       ├── login.js            # Lógica de autenticação
│       └── dashboard-clean.js  # Lógica do dashboard
├── resources/
│   └── views/
│       └── frontend/
│           ├── login-clean.blade.php     # HTML do login
│           └── dashboard-clean.blade.php # HTML do dashboard
└── routes/
    ├── web.php                 # Rotas frontend
    └── api.php                 # Rotas API
```

---

## 🔧 **Configurações Importantes**

### 1. **Arquivo .env**
```env
APP_URL=http://localhost:8000
SESSION_DRIVER=database
SANCTUM_STATEFUL_DOMAINS=localhost:8000,127.0.0.1:8000,localhost,127.0.0.1
```

### 2. **bootstrap/app.php**
```php
// Middleware API sem CSRF validation
$middleware->group('api', [
    \Illuminate\Http\Middleware\HandleCors::class,
    \Illuminate\Routing\Middleware\ThrottleRequests::class.':api',
    \Illuminate\Routing\Middleware\SubstituteBindings::class,
    \App\Http\Middleware\RegistrarAcao::class,
]);
```

### 3. **config/cors.php**
```php
'allowed_origins' => [
    'http://localhost:8000',
    'http://127.0.0.1:8000',
],
'supports_credentials' => true,
```

### 4. **config/sanctum.php**
```php
'stateful' => explode(',', env('SANCTUM_STATEFUL_DOMAINS', 
    'localhost,localhost:8000,127.0.0.1,127.0.0.1:8000,::1'
)),
```

---

## 🚀 **Como Iniciar o Sistema**

### 1. Iniciar o servidor Laravel:
```bash
cd backend
php artisan serve --host=127.0.0.1 --port=8000
```

### 2. Acessar o sistema:
```
http://localhost:8000/investimentos-duplos
```

### 3. Credenciais de teste:
- **Email**: marisvaldo@gmail.com
- **Senha**: 123456

---

## 🔐 **Fluxo de Autenticação**

### Login:
1. Usuário acessa `/investimentos-duplos` ou `/investimentos-duplos/login`
2. Frontend (Blade) carrega `login-clean.blade.php`
3. CSS externo: `/css/login.css`
4. JavaScript externo: `/js/login.js`
5. Ao submeter:
   - POST para `/api/login`
   - Retorna token Sanctum
   - Salva em localStorage e cookie
   - Redireciona para `/investimentos-duplos/dashboard`

### Dashboard:
1. Verifica token no cookie/localStorage
2. Carrega `dashboard-clean.blade.php`
3. CSS externo: `/css/dashboard.css`
4. JavaScript externo: `/js/dashboard-clean.js`
5. Faz requisições autenticadas para API

### Logout:
1. Limpa localStorage
2. Remove cookies
3. Redireciona para `/investimentos-duplos/logout`
4. Laravel invalida sessão
5. Redireciona para login

---

## 📋 **Rotas Principais**

### Web Routes (routes/web.php):
```php
Route::get('/', function () { ... });
Route::get('/investimentos-duplos/{any?}', function ($route = null) {
    // Lógica de roteamento frontend
    // Retorna views Blade apropriadas
});
```

### API Routes (routes/api.php):
```php
Route::post('/login', [LoginController::class, 'login']);
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
Route::middleware('auth:sanctum')->group(function () {
    Route::get('investimentos', [InvestimentoController::class, 'index']);
    // ... outras rotas protegidas
});
```

---

## ✅ **Problemas Resolvidos**

### ❌ CSRF Token Mismatch
**Solução**: Removido `EnsureFrontendRequestsAreStateful` do grupo API no `bootstrap/app.php`

### ❌ CORS Errors
**Solução**: Configurado `cors.php` com domínios corretos e `supports_credentials: true`

### ❌ Servidor Python Desnecessário
**Solução**: Frontend servido diretamente pelo Laravel através de rotas web

### ❌ CSS/JS Inline
**Solução**: Separados em arquivos externos em `public/css/` e `public/js/`

---

## 🔍 **Comandos Úteis**

### Limpar caches:
```bash
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
```

### Verificar rotas:
```bash
php artisan route:list
```

### Verificar usuários:
```bash
php artisan tinker
>>> App\Models\User::all();
```

### Testar API via PowerShell:
```powershell
$body = @{ email = "marisvaldo@gmail.com"; password = "123456" } | ConvertTo-Json
Invoke-RestMethod -Uri "http://localhost:8000/api/login" -Method Post -ContentType "application/json" -Body $body
```

---

## 📊 **Status do Sistema**

- ✅ Backend API funcionando (porta 8000)
- ✅ Frontend funcionando (mesma porta 8000)
- ✅ Autenticação Sanctum implementada
- ✅ CSS e JS em arquivos separados
- ✅ Sem necessidade de servidor Python
- ✅ CSRF configurado corretamente para API
- ✅ CORS configurado
- ✅ Sessões e cookies funcionando

---

## 🎯 **Próximos Passos Sugeridos**

1. Implementar páginas de gerenciamento de investimentos
2. Criar dashboards com gráficos
3. Adicionar validações de formulários
4. Implementar recuperação de senha
5. Criar testes automatizados
6. Adicionar logging de ações de usuário

---

**Sistema 100% Laravel - Sem Python - Arquivos Separados** ✨
