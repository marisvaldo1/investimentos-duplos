# FASE 5 - Controllers Admin e Rotas

## ✅ Implementações Concluídas

### 1. GrupoUsuarioController (Admin)
**Localização:** `app/Http/Controllers/Admin/GrupoUsuarioController.php`

#### Endpoints Implementados:

**CRUD Grupos:**
- `GET /api/admin/grupos` - Lista todos os grupos com contagem de usuários e permissões
- `POST /api/admin/grupos` - Cria novo grupo
- `GET /api/admin/grupos/{id}` - Detalhes de um grupo específico
- `PUT /api/admin/grupos/{id}` - Atualiza grupo
- `DELETE /api/admin/grupos/{id}` - Exclui grupo (validações: não pode excluir "Administrador" nem grupos com usuários)

**Gerenciamento de Usuários:**
- `GET /api/admin/grupos/{id}/usuarios` - Lista usuários do grupo
- `POST /api/admin/grupos/{id}/usuarios` - Adiciona usuário ao grupo
- `DELETE /api/admin/grupos/{id}/usuarios/{usuarioId}` - Remove usuário do grupo

**Características:**
- Validação de nome único
- Proteção do grupo "Administrador"
- Limpa cache de permissões ao alterar grupos
- withCount para contagem eficiente
- Mensagens em português

---

### 2. PermissaoController (Admin)
**Localização:** `app/Http/Controllers/Admin/PermissaoController.php`

#### Endpoints Implementados:

**Gerenciamento de Permissões:**
- `GET /api/admin/permissoes` - Lista todas permissões do sistema
- `POST /api/admin/permissoes` - Cria nova permissão
- `GET /api/admin/permissoes/grupo/{grupoId}` - Permissões de um grupo
- `PUT /api/admin/permissoes/grupo/{grupoId}` - Atualiza permissões do grupo (sync)
- `POST /api/admin/permissoes/grupo/{grupoId}` - Adiciona permissão ao grupo
- `DELETE /api/admin/permissoes/grupo/{grupoId}/{permissaoId}` - Remove permissão

**Verificação:**
- `GET /api/admin/permissoes/usuario/{usuarioId}` - Verifica permissões de usuário

**Características:**
- Validação de duplicação (tabela + ação únicas)
- Proteção do grupo "Administrador" (não pode remover permissões)
- Limpa cache automaticamente após alterações
- Retorna todas permissões + permissões do grupo (para checkboxes no frontend)

---

### 3. HistoricoAcoesController (Admin)
**Localização:** `app/Http/Controllers/Admin/HistoricoAcoesController.php`

#### Endpoints Implementados:

**Consultas:**
- `GET /api/admin/historico` - Lista histórico com filtros avançados
- `GET /api/admin/historico/{id}` - Detalhes de ação específica
- `GET /api/admin/historico/usuario/{usuarioId}` - Histórico de usuário

**Estatísticas:**
- `GET /api/admin/historico/stats/geral` - Estatísticas consolidadas

**Filtros Auxiliares:**
- `GET /api/admin/historico/filtros/modulos` - Lista módulos únicos
- `GET /api/admin/historico/filtros/acoes` - Lista ações únicas

**Manutenção:**
- `DELETE /api/admin/historico/limpar` - Limpa histórico antigo (mínimo 30 dias)

#### Filtros Disponíveis (GET /api/admin/historico):
- `?usuario_id=1` - Por usuário
- `?modulo=investimentos` - Por módulo
- `?acao=criar` - Por tipo de ação
- `?data_inicio=2025-01-01` - Data inicial
- `?data_fim=2025-12-31` - Data final
- `?ip=127.0.0.1` - Por IP
- `?order_by=created_at&order_dir=desc` - Ordenação
- `?per_page=50` - Paginação

#### Estatísticas (GET /api/admin/historico/stats/geral):
```json
{
  "total_acoes": 1250,
  "acoes_por_modulo": {
    "investimentos": 800,
    "moedas": 300,
    "usuarios": 150
  },
  "acoes_por_tipo": {
    "criar": 400,
    "editar": 500,
    "excluir": 100,
    "visualizar": 250
  },
  "usuarios_mais_ativos": [...],
  "acoes_por_dia": {...}
}
```

---

### 4. MonitoramentoController (Admin)
**Localização:** `app/Http/Controllers/Admin/MonitoramentoController.php`

#### Endpoints Implementados:

**Status do Sistema:**
- `GET /api/admin/monitoramento/status` - Status completo do sistema
  - Banco de dados (online/offline, tipo, nome)
  - API Binance (status, info do servidor)
  - Cache (disponível, driver)
  - Estatísticas gerais

**Usuários:**
- `GET /api/admin/monitoramento/usuarios-online` - Usuários ativos (últimos 15min)
- `POST /api/admin/monitoramento/deslogar/{id}` - Revoga tokens do usuário

**Sistema:**
- `GET /api/admin/monitoramento/logs?linhas=100` - Últimas N linhas do log
- `POST /api/admin/monitoramento/cache/limpar` - Limpa todo cache
- `GET /api/admin/monitoramento/filas` - Status das filas de trabalho
- `GET /api/admin/monitoramento/metricas` - Métricas de performance

#### Exemplo Status Sistema:
```json
{
  "status": {
    "sistema": "online",
    "timestamp": "17/10/2025 15:30:00"
  },
  "banco_dados": {
    "status": "online",
    "tipo": "sqlite",
    "banco": "database.sqlite"
  },
  "api_binance": {
    "status": "online",
    "info": {...}
  },
  "cache": {
    "disponivel": true,
    "driver": "file"
  },
  "estatisticas": {
    "total_usuarios": 25,
    "usuarios_ativos_hoje": 10,
    "total_investimentos": 150,
    "total_moedas": 7,
    "espaco_banco_mb": 2.5
  }
}
```

#### Métricas de Performance:
```json
{
  "memoria_usada_mb": 45.2,
  "memoria_pico_mb": 52.8,
  "php_versao": "8.3.16",
  "laravel_versao": "11.46.1",
  "servidor": "Apache/2.4.x",
  "sistema_operacional": "Windows NT"
}
```

---

## 🔐 Permissões Requeridas

Todas as rotas admin estão protegidas por `auth:sanctum` + middleware de permissões:

### Grupos e Permissões:
- **Permissão:** `usuarios,editar`
- Rotas: `/api/admin/grupos/*`, `/api/admin/permissoes/*`

### Histórico de Ações:
- **Permissão:** `usuarios,visualizar` (leitura)
- **Permissão:** `usuarios,excluir` (limpar histórico)

### Monitoramento:
- **Permissão:** `usuarios,visualizar` (consultas)
- **Permissão:** `usuarios,excluir` (ações destrutivas: deslogar, limpar cache)

---

## 📋 Rotas Completas da API

### Públicas
```
POST   /api/register
POST   /api/login
```

### Autenticadas (auth:sanctum)
```
GET    /api/user
POST   /api/logout

# Investimentos
GET    /api/investimentos
GET    /api/investimentos/estatisticas
GET    /api/investimentos/resumo-mensal
GET    /api/investimentos/{id}
GET    /api/investimentos/{id}/resumo
POST   /api/investimentos (permissão: investimentos,criar)
PUT    /api/investimentos/{id} (permissão: investimentos,editar)
DELETE /api/investimentos/{id} (permissão: investimentos,excluir)

# Moedas
GET    /api/moedas
GET    /api/moedas/{id}
POST   /api/moedas (permissão: moedas,criar)
PUT    /api/moedas/{id} (permissão: moedas,editar)
DELETE /api/moedas/{id} (permissão: moedas,excluir)
PATCH  /api/moedas/{id}/toggle (permissão: moedas,editar)

# Cotações
GET    /api/cotacoes
GET    /api/cotacoes/{simbolo}
GET    /api/cotacoes/status/check
POST   /api/cotacoes/atualizar (permissão: moedas,editar)
POST   /api/cotacoes/limpar-cache (permissão: moedas,editar)
```

### Admin (permissões específicas)
```
# Grupos
GET    /api/admin/grupos
POST   /api/admin/grupos
GET    /api/admin/grupos/{id}
PUT    /api/admin/grupos/{id}
DELETE /api/admin/grupos/{id}
GET    /api/admin/grupos/{id}/usuarios
POST   /api/admin/grupos/{id}/usuarios
DELETE /api/admin/grupos/{id}/usuarios/{usuarioId}

# Permissões
GET    /api/admin/permissoes
POST   /api/admin/permissoes
GET    /api/admin/permissoes/grupo/{grupoId}
PUT    /api/admin/permissoes/grupo/{grupoId}
POST   /api/admin/permissoes/grupo/{grupoId}
DELETE /api/admin/permissoes/grupo/{grupoId}/{permissaoId}
GET    /api/admin/permissoes/usuario/{usuarioId}

# Histórico
GET    /api/admin/historico
GET    /api/admin/historico/{id}
GET    /api/admin/historico/usuario/{usuarioId}
GET    /api/admin/historico/stats/geral
GET    /api/admin/historico/filtros/modulos
GET    /api/admin/historico/filtros/acoes
DELETE /api/admin/historico/limpar

# Monitoramento
GET    /api/admin/monitoramento/status
GET    /api/admin/monitoramento/usuarios-online
POST   /api/admin/monitoramento/deslogar/{id}
GET    /api/admin/monitoramento/logs
POST   /api/admin/monitoramento/cache/limpar
GET    /api/admin/monitoramento/filas
GET    /api/admin/monitoramento/metricas
```

---

## 🧪 Como Testar

### 1. Login como Admin
```bash
curl -X POST http://127.0.0.1:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@investimentos.com","password":"admin123"}'

# Copie o token da resposta
TOKEN="seu_token_aqui"
```

### 2. Testar Grupos
```bash
# Listar grupos
curl -H "Authorization: Bearer $TOKEN" http://127.0.0.1:8000/api/admin/grupos

# Criar grupo
curl -X POST -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"nome":"Analistas","descricao":"Grupo de analistas"}' \
  http://127.0.0.1:8000/api/admin/grupos

# Adicionar usuário ao grupo
curl -X POST -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"usuario_id":2}' \
  http://127.0.0.1:8000/api/admin/grupos/1/usuarios
```

### 3. Testar Permissões
```bash
# Ver permissões de um grupo
curl -H "Authorization: Bearer $TOKEN" \
  http://127.0.0.1:8000/api/admin/permissoes/grupo/1

# Atualizar permissões
curl -X PUT -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"permissoes":[1,2,3]}' \
  http://127.0.0.1:8000/api/admin/permissoes/grupo/2
```

### 4. Testar Histórico
```bash
# Histórico com filtros
curl -H "Authorization: Bearer $TOKEN" \
  "http://127.0.0.1:8000/api/admin/historico?modulo=investimentos&per_page=20"

# Estatísticas
curl -H "Authorization: Bearer $TOKEN" \
  http://127.0.0.1:8000/api/admin/historico/stats/geral
```

### 5. Testar Monitoramento
```bash
# Status do sistema
curl -H "Authorization: Bearer $TOKEN" \
  http://127.0.0.1:8000/api/admin/monitoramento/status

# Usuários online
curl -H "Authorization: Bearer $TOKEN" \
  http://127.0.0.1:8000/api/admin/monitoramento/usuarios-online

# Métricas
curl -H "Authorization: Bearer $TOKEN" \
  http://127.0.0.1:8000/api/admin/monitoramento/metricas
```

---

## 📊 Progresso Geral - FASE 5

### ✅ Completado (100%)
- GrupoUsuarioController (8 endpoints)
- PermissaoController (8 endpoints)
- HistoricoAcoesController (7 endpoints)
- MonitoramentoController (7 endpoints)
- Rotas admin configuradas (30+ endpoints)
- Middlewares de permissão aplicados

### Próximos Passos
1. Form Requests para validação centralizada
2. FASE 6 - Frontend (layouts, dashboard, formulários)
3. Testes automatizados
4. WebSocket para atualizações em tempo real

---

## 🔒 Segurança

- ✅ Todas rotas protegidas por autenticação
- ✅ Validação de permissões em operações sensíveis
- ✅ Proteção de grupos/permissões críticos (Administrador)
- ✅ Validação de ownership (usuário só vê seus dados)
- ✅ Cache invalidado automaticamente
- ✅ Audit trail em todas as ações (RegistrarAcao middleware)
- ✅ Rate limiting na API Binance
- ✅ Sanitização de inputs via Form Validation
