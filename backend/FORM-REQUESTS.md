# Form Requests - Validação Centralizada

## ✅ Form Requests Implementados

### 1. InvestimentoRequest
**Localização:** `app/Http/Requests/InvestimentoRequest.php`

**Características:**
- Validação dinâmica (diferencia create vs update)
- Usa `sometimes|required` para updates
- Mensagens em português
- Attributes customizados para melhor UX

**Campos Validados:**
```php
'ativo' => 'required|string|max:255',
'tipo' => 'required|in:CALL,PUT',
'cotacao_atual' => 'required|numeric|min:0',
'abertura' => 'required|numeric|min:0',
'tae' => 'required|numeric',
'strike' => 'required|numeric|min:0',
'distancia' => 'required|numeric',
'prazo' => 'required|integer|min:0',
'cripto' => 'required|numeric',
'premio_cripto' => 'required|numeric',
'premio_usd' => 'required|numeric',
'resultado_percentual' => 'required|numeric',
'data_exercicio' => 'required|date',
'dias_exercicio' => 'required|integer|min:0',
'exercido' => 'sometimes|boolean',
```

**Uso no Controller:**
```php
use App\Http\Requests\InvestimentoRequest;

public function store(InvestimentoRequest $request)
{
    // Dados já validados!
    $investimento = Auth::user()->investimentos()->create($request->validated());
    return response()->json($investimento, 201);
}
```

---

### 2. GrupoUsuarioRequest
**Localização:** `app/Http/Requests/GrupoUsuarioRequest.php`

**Características:**
- Validação de nome único (ignora no update)
- Usa `Rule::unique` com ignore
- Detecta automaticamente create vs update

**Campos Validados:**
```php
'nome' => [
    'required',
    'string',
    'max:100',
    Rule::unique('grupos_usuarios', 'nome')->ignore($grupoId),
],
'descricao' => 'nullable|string|max:255',
```

**Uso:**
```php
use App\Http\Requests\GrupoUsuarioRequest;

public function store(GrupoUsuarioRequest $request)
{
    $grupo = GrupoUsuario::create($request->validated());
    // ...
}
```

---

### 3. PermissaoRequest
**Localização:** `app/Http/Requests/PermissaoRequest.php`

**Características:**
- Validação customizada (tabela + acao únicas)
- Usa `withValidator()` para regras complexas
- Previne duplicação de permissões

**Campos Validados:**
```php
'nome' => 'required|string|max:100',
'tabela' => 'required|string|max:100',
'acao' => 'required|in:criar,editar,excluir,visualizar',
```

**Validação Customizada:**
```php
public function withValidator($validator)
{
    $validator->after(function ($validator) {
        $exists = \App\Models\Permissao::where('tabela', $this->tabela)
            ->where('acao', $this->acao)
            ->exists();

        if ($exists) {
            $validator->errors()->add('tabela', 'Já existe uma permissão com esta tabela e ação.');
        }
    });
}
```

---

### 4. MoedaRequest
**Localização:** `app/Http/Requests/MoedaRequest.php`

**Características:**
- Converte símbolo para uppercase automaticamente
- Validação de símbolo único (ignora no update)
- Usa `prepareForValidation()` para transformação

**Campos Validados:**
```php
'simbolo' => [
    'required',
    'string',
    'max:10',
    'uppercase',
    Rule::unique('moedas_cotacao', 'simbolo')->ignore($moedaId),
],
'nome' => 'required|string|max:100',
'preco_atual' => 'nullable|numeric|min:0',
'variacao_24h' => 'nullable|numeric',
'volume_24h' => 'nullable|numeric|min:0',
'market_cap' => 'nullable|numeric|min:0',
'ativo' => 'sometimes|boolean',
```

**Transformação Automática:**
```php
protected function prepareForValidation(): void
{
    if ($this->has('simbolo')) {
        $this->merge([
            'simbolo' => strtoupper($this->simbolo),
        ]);
    }
}
```

---

### 5. AtualizarPermissoesRequest
**Localização:** `app/Http/Requests/AtualizarPermissoesRequest.php`

**Características:**
- Validação de array de permissões
- Verifica existência de cada ID

**Campos Validados:**
```php
'permissoes' => 'required|array',
'permissoes.*' => 'exists:permissoes,id',
```

**Uso:**
```php
use App\Http\Requests\AtualizarPermissoesRequest;

public function atualizarPermissoes(AtualizarPermissoesRequest $request, int $grupoId)
{
    $grupo->permissoes()->sync($request->permissoes);
    // ...
}
```

---

### 6. AdicionarUsuarioGrupoRequest
**Localização:** `app/Http/Requests/AdicionarUsuarioGrupoRequest.php`

**Características:**
- Validação simples de usuario_id
- Verifica existência do usuário

**Campos Validados:**
```php
'usuario_id' => 'required|exists:users,id',
```

---

## 🎯 Benefícios dos Form Requests

### 1. Código Mais Limpo
**Antes (no controller):**
```php
public function store(Request $request)
{
    $request->validate([
        'nome' => 'required|string|max:100|unique:grupos_usuarios',
        'descricao' => 'nullable|string|max:255',
    ], [
        'nome.required' => 'O nome é obrigatório.',
        // ... mais 10 linhas de mensagens
    ]);
    
    $grupo = GrupoUsuario::create($request->all());
    // ...
}
```

**Depois (com Form Request):**
```php
public function store(GrupoUsuarioRequest $request)
{
    $grupo = GrupoUsuario::create($request->validated());
    // Código limpo e focado na lógica!
}
```

### 2. Reutilização
- Mesma validação em `store()` e `update()`
- Regras dinâmicas baseadas no método HTTP
- Sem duplicação de código

### 3. Mensagens Consistentes
- Todas em português
- Attributes customizados para UX
- Mensagens claras e amigáveis

### 4. Validações Complexas
- `withValidator()` para lógica customizada
- `prepareForValidation()` para transformações
- Acesso a route parameters

### 5. Separação de Responsabilidades
- Controller foca na lógica
- Form Request foca na validação
- Mais fácil testar e manter

---

## 📝 Como Usar nos Controllers

### Substituindo Validação Inline

**InvestimentoController:**
```php
use App\Http\Requests\InvestimentoRequest;

// Antes
public function store(Request $request)
{
    $request->validate([...longos arrays...]);
    // ...
}

// Depois
public function store(InvestimentoRequest $request)
{
    $investimento = Auth::user()->investimentos()->create($request->validated());
    return response()->json($investimento, 201);
}

public function update(InvestimentoRequest $request, Investimento $investimento)
{
    $investimento->update($request->validated());
    return response()->json($investimento);
}
```

**GrupoUsuarioController:**
```php
use App\Http\Requests\GrupoUsuarioRequest;
use App\Http\Requests\AdicionarUsuarioGrupoRequest;

public function store(GrupoUsuarioRequest $request)
{
    $grupo = GrupoUsuario::create($request->validated());
    // ...
}

public function adicionarUsuario(AdicionarUsuarioGrupoRequest $request, int $grupoId)
{
    $grupo->usuarios()->sync([$request->usuario_id]);
    // ...
}
```

**PermissaoController:**
```php
use App\Http\Requests\PermissaoRequest;
use App\Http\Requests\AtualizarPermissoesRequest;

public function store(PermissaoRequest $request)
{
    $permissao = Permissao::create($request->validated());
    // ...
}

public function atualizarPermissoes(AtualizarPermissoesRequest $request, int $grupoId)
{
    $grupo->permissoes()->sync($request->permissoes);
    // ...
}
```

---

## 🧪 Testando Form Requests

### 1. Teste via API (cURL)
```bash
# Teste com dados inválidos
curl -X POST http://127.0.0.1:8000/api/admin/grupos \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"nome":""}' # Nome vazio - deve falhar

# Resposta esperada:
{
  "message": "O nome do grupo é obrigatório.",
  "errors": {
    "nome": ["O nome do grupo é obrigatório."]
  }
}
```

### 2. Teste de Símbolo Uppercase
```bash
# Envia btc em minúscula
curl -X POST http://127.0.0.1:8000/api/moedas \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"simbolo":"btc","nome":"Bitcoin"}'

# Será salvo como BTC (uppercase automático)
```

### 3. Teste de Duplicação
```bash
# Tenta criar grupo com nome existente
curl -X POST http://127.0.0.1:8000/api/admin/grupos \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"nome":"Administrador"}'

# Resposta:
{
  "message": "Já existe um grupo com este nome.",
  "errors": {
    "nome": ["Já existe um grupo com este nome."]
  }
}
```

---

## 📊 Lista Completa de Form Requests

| Form Request | Uso | Características |
|--------------|-----|-----------------|
| **InvestimentoRequest** | Criar/Editar investimentos | Validação dinâmica create/update |
| **GrupoUsuarioRequest** | Criar/Editar grupos | Rule::unique com ignore |
| **PermissaoRequest** | Criar permissões | Validação customizada (tabela+acao) |
| **MoedaRequest** | Criar/Editar moedas | prepareForValidation uppercase |
| **AtualizarPermissoesRequest** | Atualizar permissões grupo | Validação de array |
| **AdicionarUsuarioGrupoRequest** | Adicionar usuário a grupo | Validação exists |

---

## 🔄 Próximas Melhorias

### Form Requests Adicionais (Opcional)
- `LoginRequest` - Validação de login
- `RegisterRequest` - Validação de registro
- `FiltroHistoricoRequest` - Validação de filtros
- `LimparHistoricoRequest` - Validação de dias mínimos

### Validações Customizadas
- Criar Rule customizado para validar CALL/PUT
- Validar datas de exercício no futuro
- Validar valores mínimos de investimento

---

## ✅ Checklist de Implementação

- [x] InvestimentoRequest criado
- [x] GrupoUsuarioRequest criado
- [x] PermissaoRequest criado
- [x] MoedaRequest criado
- [x] AtualizarPermissoesRequest criado
- [x] AdicionarUsuarioGrupoRequest criado
- [x] Mensagens em português
- [x] Attributes customizados
- [x] Validações dinâmicas (create/update)
- [x] Transformações automáticas (uppercase)
- [x] Validações customizadas (withValidator)
- [ ] Atualizar controllers para usar Form Requests (opcional - pode ser feito gradualmente)

---

## 📦 Resumo

**6 Form Requests criados** com validação completa:
- ✅ Mensagens em português
- ✅ Validação dinâmica (create/update)
- ✅ Regras complexas (unique, exists, in)
- ✅ Transformações automáticas
- ✅ Validações customizadas
- ✅ Código limpo e reutilizável

**Pronto para FASE 6 - Frontend!** 🚀
