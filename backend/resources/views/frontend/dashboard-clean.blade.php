<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistema de Investimentos</title>
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
</head>
<body>
    <div class="dashboard-container">
        <div class="dashboard-header">
            <div class="header-info">
                <h1>Dashboard</h1>
                <p>Bem-vindo ao Sistema de Investimentos</p>
            </div>
            <div class="user-actions">
                <div class="user-info">
                    <strong id="userName">Carregando...</strong>
                    <div id="userEmail">usuario@exemplo.com</div>
                </div>
                <button type="button" class="btn-logout" id="logoutBtn">Sair</button>
            </div>
        </div>

        <div class="dashboard-grid">
            <div class="card">
                <h3>
                    <svg class="card-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                    Status do Sistema
                </h3>
                <div class="status-item">
                    <span>API Backend</span>
                    <span id="apiStatus" class="status-value">Verificando...</span>
                </div>
                <div class="status-item">
                    <span>Banco de Dados</span>
                    <span id="dbStatus" class="status-value">Verificando...</span>
                </div>
                <div class="status-item">
                    <span>Autenticação</span>
                    <span class="status-value status-success">Ativo</span>
                </div>
            </div>

            <div class="card">
                <h3>
                    <svg class="card-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                    Informações do Usuário
                </h3>
                <div class="status-item">
                    <span>Nome</span>
                    <span id="userDisplayName" class="status-value">Carregando...</span>
                </div>
                <div class="status-item">
                    <span>E-mail</span>
                    <span id="userDisplayEmail" class="status-value">Carregando...</span>
                </div>
                <div class="status-item">
                    <span>Status</span>
                    <span class="status-value status-success">Online</span>
                </div>
            </div>

            <div class="card">
                <h3>
                    <svg class="card-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                    Funcionalidades
                </h3>
                <ul class="functionality-list">
                    <li>Gerenciar Investimentos</li>
                    <li>Visualizar Portfólio</li>
                    <li>Acompanhar Performance</li>
                    <li>Relatórios Detalhados</li>
                    <li>API REST Completa</li>
                </ul>
            </div>

            <div class="card">
                <h3>
                    <svg class="card-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                    </svg>
                    Ações Rápidas
                </h3>
                <div class="quick-actions">
                    <button class="btn-action btn-primary" id="testApiBtn">Testar API</button>
                    <a href="/api/investimentos" class="btn-action btn-success" target="_blank">Ver API</a>
                    <button class="btn-action btn-info" id="refreshBtn">Atualizar</button>
                </div>
                <div id="message" class="error-message"></div>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/dashboard-clean.js') }}"></script>
</body>
</html>