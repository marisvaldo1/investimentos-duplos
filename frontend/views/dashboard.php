<?php
/**
 * View de Dashboard - Sistema de Investimentos
 */
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistema de Investimentos</title>
    
    <link rel="stylesheet" href="../frontend/public/css/login.css">
</head>
<body>
    <div class="login-container" style="min-height: 100vh;">
        <div class="login-card" style="max-width: 800px;">
            <div class="login-header">
                <h1 class="login-title">Dashboard</h1>
                <p class="login-subtitle">Bem-vindo ao Sistema de Investimentos</p>
            </div>
            
            <div id="user-info"></div>
            
            <div style="margin-top: 2rem;">
                <h3>Funcionalidades do Sistema:</h3>
                <ul style="margin: 1rem 0; padding-left: 1.5rem; color: #374151;">
                    <li>Gerenciamento de Investimentos</li>
                    <li>Análise de Cotações</li>
                    <li>Relatórios Financeiros</li>
                    <li>Configurações do Sistema</li>
                    <li>Administração de Usuários</li>
                </ul>
            </div>
            
            <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                <button id="investimentos-btn" class="btn-login" style="flex: 1;">
                    Ver Investimentos
                </button>
                <button id="logout-btn" class="btn-login" style="flex: 1; background: #dc2626;">
                    Sair do Sistema
                </button>
            </div>
        </div>
    </div>

    <script>
        /**
         * Dashboard - JavaScript Inline
         */
        document.addEventListener('DOMContentLoaded', function() {
            const token = localStorage.getItem('auth_token');
            const user = JSON.parse(localStorage.getItem('user') || '{}');
            
            // Verificar se está autenticado
            if (!token) {
                window.location.href = '/investimentos-duplos/public/login';
                return;
            }
            
            // Exibir informações do usuário
            const userInfo = document.getElementById('user-info');
            if (user.name) {
                userInfo.innerHTML = `
                    <div style="background: #f0f9ff; padding: 1rem; border-radius: 8px; margin-bottom: 1rem; border: 1px solid #bae6fd;">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <div>
                                <strong style="color: #0369a1;">Usuário:</strong> ${user.name}<br>
                                <strong style="color: #0369a1;">Email:</strong> ${user.email}
                            </div>
                            <div style="color: #059669; font-size: 0.875rem;">
                                ✓ Conectado
                            </div>
                        </div>
                    </div>
                `;
            }
            
            // Event listeners
            document.getElementById('investimentos-btn').addEventListener('click', function() {
                alert('Funcionalidade de investimentos será implementada em breve!');
            });
            
            document.getElementById('logout-btn').addEventListener('click', function() {
                // Limpar dados do localStorage
                localStorage.removeItem('auth_token');
                localStorage.removeItem('user');
                
                // Limpar cookie
                document.cookie = 'auth_token=; path=/; expires=Thu, 01 Jan 1970 00:00:00 GMT';
                
                // Redirecionar para logout do PHP (que limpa a sessão)
                window.location.href = '/investimentos-duplos/public/logout';
            });
            
            // Verificar token periodicamente (a cada 5 minutos)
            setInterval(function() {
                fetch('<?= API_BASE_URL ?>/api/user', {
                    headers: {
                        'Authorization': `Bearer ${token}`,
                        'Accept': 'application/json'
                    }
                })
                .then(response => {
                    if (!response.ok) {
                        // Token inválido, fazer logout
                        localStorage.removeItem('auth_token');
                        localStorage.removeItem('user');
                        window.location.href = '/investimentos-duplos/public/login';
                    }
                })
                .catch(error => {
                    console.error('Erro ao verificar token:', error);
                });
            }, 300000); // 5 minutos
        });
    </script>
</body>
</html>