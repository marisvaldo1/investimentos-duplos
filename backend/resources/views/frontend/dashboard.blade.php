<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistema de Investimentos</title>
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f8fafc;
        }

        .dashboard-container {
            min-height: 100vh;
            padding: 2rem;
        }

        .header {
            background: white;
            padding: 1.5rem 2rem;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header h1 {
            color: #2d3748;
            font-size: 1.875rem;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .btn {
            background: #667eea;
            color: white;
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            cursor: pointer;
            transition: background 0.3s;
        }

        .btn:hover {
            background: #5a6fd8;
        }

        .btn-danger {
            background: #dc2626;
        }

        .btn-danger:hover {
            background: #b91c1c;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }

        .card {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .card h3 {
            color: #2d3748;
            margin-bottom: 1rem;
        }

        .card-body {
            color: #4a5568;
        }

        .status {
            padding: 0.5rem 1rem;
            border-radius: 5px;
            font-size: 0.875rem;
        }

        .status-success {
            background: #d1fae5;
            color: #065f46;
        }

        .features {
            list-style: none;
            padding: 0;
        }

        .features li {
            padding: 0.5rem 0;
            border-bottom: 1px solid #e2e8f0;
        }

        .features li:last-child {
            border-bottom: none;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <header class="header">
            <h1>Dashboard - Sistema de Investimentos</h1>
            <div class="user-info">
                <span id="user-name">Carregando...</span>
                <button onclick="logout()" class="btn btn-danger">Sair</button>
            </div>
        </header>

        <div class="grid">
            <div class="card">
                <h3>Status do Sistema</h3>
                <div class="card-body">
                    <div id="system-status" class="status status-success">
                        ✅ Sistema funcionando normalmente
                    </div>
                </div>
            </div>

            <div class="card">
                <h3>Informações do Usuário</h3>
                <div class="card-body">
                    <div id="user-details">
                        <p><strong>Nome:</strong> <span id="user-display-name">-</span></p>
                        <p><strong>Email:</strong> <span id="user-email">-</span></p>
                        <p><strong>Logado em:</strong> <span id="login-time">-</span></p>
                    </div>
                </div>
            </div>

            <div class="card">
                <h3>Funcionalidades</h3>
                <div class="card-body">
                    <ul class="features">
                        <li>📊 Gerenciamento de Investimentos</li>
                        <li>💱 Análise de Cotações</li>
                        <li>📈 Relatórios Financeiros</li>
                        <li>⚙️ Configurações do Sistema</li>
                        <li>👥 Administração de Usuários</li>
                    </ul>
                </div>
            </div>

            <div class="card">
                <h3>Ações Rápidas</h3>
                <div class="card-body">
                    <button onclick="testAPI()" class="btn" style="width: 100%; margin-bottom: 1rem;">
                        Testar Conexão API
                    </button>
                    <button onclick="viewInvestments()" class="btn" style="width: 100%; margin-bottom: 1rem;">
                        Ver Investimentos
                    </button>
                    <button onclick="showProfile()" class="btn" style="width: 100%;">
                        Meu Perfil
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const token = localStorage.getItem('auth_token');
            const user = localStorage.getItem('user');
            
            // Verificar se está autenticado
            if (!token) {
                window.location.href = '/investimentos-duplos/login';
                return;
            }
            
            // Exibir informações do usuário
            if (user) {
                const userData = JSON.parse(user);
                document.getElementById('user-name').textContent = userData.name || 'Usuário';
                document.getElementById('user-display-name').textContent = userData.name || '-';
                document.getElementById('user-email').textContent = userData.email || '-';
                document.getElementById('login-time').textContent = new Date().toLocaleString();
            }
            
            // Verificar token periodicamente
            setInterval(checkTokenValidity, 300000); // 5 minutos
        });

        function logout() {
            // Limpar dados locais
            localStorage.removeItem('auth_token');
            localStorage.removeItem('user');
            
            // Limpar cookie
            document.cookie = 'auth_token=; path=/; expires=Thu, 01 Jan 1970 00:00:00 GMT';
            
            // Redirecionar para logout do Laravel
            window.location.href = '/investimentos-duplos/logout';
        }

        async function checkTokenValidity() {
            const token = localStorage.getItem('auth_token');
            if (!token) return;

            try {
                const response = await fetch('http://localhost:8000/api/user', {
                    headers: {
                        'Authorization': `Bearer ${token}`,
                        'Accept': 'application/json'
                    }
                });

                if (!response.ok) {
                    logout();
                }
            } catch (error) {
                console.error('Erro ao verificar token:', error);
            }
        }

        async function testAPI() {
            const statusDiv = document.getElementById('system-status');
            statusDiv.innerHTML = '🔄 Testando conexão...';
            
            try {
                const response = await fetch('http://localhost:8000/api/user', {
                    headers: {
                        'Authorization': `Bearer ${localStorage.getItem('auth_token')}`,
                        'Accept': 'application/json'
                    }
                });

                if (response.ok) {
                    statusDiv.innerHTML = '✅ API funcionando normalmente';
                    statusDiv.className = 'status status-success';
                } else {
                    statusDiv.innerHTML = '❌ Problema na API';
                    statusDiv.className = 'status status-error';
                }
            } catch (error) {
                statusDiv.innerHTML = '❌ Erro de conexão com API';
                statusDiv.className = 'status status-error';
            }
        }

        function viewInvestments() {
            alert('Funcionalidade de investimentos em desenvolvimento!');
        }

        function showProfile() {
            const user = JSON.parse(localStorage.getItem('user') || '{}');
            alert(`Perfil:\nNome: ${user.name}\nEmail: ${user.email}`);
        }
    </script>
</body>
</html>