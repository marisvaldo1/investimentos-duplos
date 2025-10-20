# Configuração do Laragon - Sistema de Investimentos

## Visão Geral

Este projeto foi reestruturado para separar o **backend** (Laravel API) do **frontend** (HTML/CSS/JS), permitindo que ambos sejam servidos em domínios diferentes pelo Laragon.

## Estrutura do Projeto

```
investimentos-duplos/
├── backend/                 # Laravel API
│   ├── app/
│   ├── config/
│   ├── database/
│   ├── routes/
│   └── public/             # Endpoint: investimentos-backend.test
├── frontend/               # Interface do usuário
│   ├── css/
│   ├── js/
│   ├── views/
│   └── index.html          # Endpoint: investimentos-frontend.test
└── laragon-config/         # Configurações do Laragon
    ├── apache-backend.conf
    ├── apache-frontend.conf
    └── setup-laragon.bat
```

## Configuração Automática

### Passo 1: Executar o Script
```bash
cd laragon-config
setup-laragon.bat
```

### Passo 2: Configuração Manual (se necessário)

#### 2.1 Copiar arquivos de configuração do Apache
Copie os arquivos `.conf` para a pasta do Laragon:
```
C:\laragon\etc\apache2\sites-enabled\
```

#### 2.2 Editar arquivo hosts do Windows
Abra como Administrador: `C:\Windows\System32\drivers\etc\hosts`

Adicione:
```
127.0.0.1    investimentos-backend.test
127.0.0.1    investimentos-frontend.test
```

#### 2.3 Reiniciar Laragon
- Stop All
- Start All

## URLs de Acesso

- **Backend (Laravel API)**: http://investimentos-backend.test
- **Frontend (Interface)**: http://investimentos-frontend.test

## Funcionalidades

### Backend (Laravel)
- API REST para investimentos
- Autenticação Sanctum
- Banco SQLite
- Endpoints CRUD completos

### Frontend (HTML/CSS/JS)
- Interface baseada no Tabler.io
- Consumo da API via JavaScript
- Dashboard responsivo
- Páginas de login e gestão

## Desenvolvimento

### Comandos Úteis

#### Backend
```bash
cd backend
php artisan serve --host=0.0.0.0 --port=8000
php artisan migrate
php artisan db:seed
```

#### Frontend
O frontend é servido diretamente pelo Apache do Laragon. Para desenvolvimento:
- Edite arquivos em `frontend/`
- Alterações são refletidas imediatamente
- Use DevTools do navegador para debug

## Logs

Os logs são armazenados em:
- Backend: `laragon-config/backend-error.log`
- Frontend: `laragon-config/frontend-access.log`

## Troubleshooting

### Backend não carrega
1. Verifique se o PHP está ativo no Laragon
2. Confirme que o arquivo `backend/.env` existe
3. Verifique logs: `backend/storage/logs/laravel.log`

### Frontend não carrega
1. Verifique se o Apache está rodando
2. Confirme os virtual hosts em sites-enabled
3. Verifique o arquivo hosts do Windows

### API não responde
1. Teste diretamente: `http://investimentos-backend.test/api/investimentos`
2. Verifique CORS no backend
3. Confirme que o Sanctum está configurado

## Próximos Passos

1. **Testar endpoints**: Use Postman ou browser
2. **Configurar CORS**: Para comunicação frontend-backend
3. **Deploy**: Adaptar configuração para produção
4. **SSL**: Configurar HTTPS se necessário

## Suporte

Em caso de problemas:
1. Verifique os logs do Apache e Laravel
2. Confirme que todas as extensões PHP estão ativas
3. Teste cada serviço individualmente