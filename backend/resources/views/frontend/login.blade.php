<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistema de Investimentos</title>
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 1rem;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            padding: 2rem;
            width: 100%;
            max-width: 400px;
        }

        .login-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .login-title {
            color: #2d3748;
            font-size: 1.875rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .login-subtitle {
            color: #718096;
            font-size: 0.875rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            color: #374151;
            font-size: 0.875rem;
            font-weight: 500;
            margin-bottom: 0.5rem;
        }

        .form-input {
            width: 100%;
            padding: 0.75rem;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.2s;
            background-color: #fff;
        }

        .form-input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .btn-login {
            width: 100%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 0.75rem 1rem;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .btn-login:hover:not(:disabled) {
            transform: translateY(-2px);
        }

        .btn-login:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        .alert {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            font-size: 0.875rem;
        }

        .alert-error {
            background-color: #fee2e2;
            border: 1px solid #fecaca;
            color: #dc2626;
        }

        .alert-success {
            background-color: #d1fae5;
            border: 1px solid #a7f3d0;
            color: #059669;
        }

        .loading {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255,255,255,.3);
            border-radius: 50%;
            border-top-color: #fff;
            animation: spin 1s ease-in-out infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        @media (max-width: 480px) {
            .login-card {
                margin: 1rem;
                padding: 1.5rem;
            }
            
            .login-title {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <h1 class="login-title">Sistema de Investimentos</h1>
                <p class="login-subtitle">Entre com suas credenciais para acessar o sistema</p>
            </div>
            
            <div id="alert-container"></div>
            
            <form id="login-form" method="POST" action="javascript:void(0)">
                <div class="form-group">
                    <label for="email" class="form-label">Email:</label>
                    <input type="email" id="email" name="email" class="form-input" required>
                </div>
                
                <div class="form-group">
                    <label for="password" class="form-label">Senha:</label>
                    <input type="password" id="password" name="password" class="form-input" required>
                </div>
                
                <button type="submit" id="login-btn" class="btn-login">
                    <span id="login-text">Entrar</span>
                    <span id="login-loading" class="loading" style="display: none;"></span>
                </button>
            </form>
        </div>
    </div>

    <script>
        class LoginManager {
            constructor() {
                this.API_BASE_URL = 'http://localhost:8000';
                this.initializeElements();
                this.bindEvents();
                this.checkExistingAuth();
            }

            initializeElements() {
                this.loginForm = document.getElementById('login-form');
                this.loginBtn = document.getElementById('login-btn');
                this.loginText = document.getElementById('login-text');
                this.loginLoading = document.getElementById('login-loading');
                this.alertContainer = document.getElementById('alert-container');
                this.emailInput = document.getElementById('email');
                this.passwordInput = document.getElementById('password');
            }

            bindEvents() {
                if (this.loginForm) {
                    this.loginForm.addEventListener('submit', (e) => this.handleLogin(e));
                }
            }

            checkExistingAuth() {
                if (localStorage.getItem('auth_token')) {
                    this.redirectToDashboard();
                }
            }

            showAlert(message, type = 'error') {
                const alertClass = type === 'success' ? 'alert-success' : 'alert-error';
                if (this.alertContainer) {
                    this.alertContainer.innerHTML = `<div class="alert ${alertClass}">${message}</div>`;
                }
            }

            clearAlerts() {
                if (this.alertContainer) {
                    this.alertContainer.innerHTML = '';
                }
            }

            setLoading(loading) {
                if (this.loginBtn) {
                    this.loginBtn.disabled = loading;
                }
                
                if (loading) {
                    if (this.loginText) this.loginText.style.display = 'none';
                    if (this.loginLoading) this.loginLoading.style.display = 'inline-block';
                } else {
                    if (this.loginText) this.loginText.style.display = 'inline-block';
                    if (this.loginLoading) this.loginLoading.style.display = 'none';
                }
            }

            async handleLogin(event) {
                event.preventDefault();
                this.clearAlerts();
                this.setLoading(true);

                const email = this.emailInput?.value;
                const password = this.passwordInput?.value;

                if (!email || !password) {
                    this.showAlert('Por favor, preencha email e senha');
                    this.setLoading(false);
                    return;
                }

                try {
                    await this.authenticateUser(email, password);
                } catch (error) {
                    console.error('Erro no login:', error);
                    this.showAlert('Erro inesperado. Tente novamente.');
                } finally {
                    this.setLoading(false);
                }
            }

            async authenticateUser(email, password) {
                try {
                    const response = await fetch(`${this.API_BASE_URL}/api/login`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify({
                            email: email,
                            password: password
                        })
                    });

                    const data = await response.json();

                    if (response.ok && data.success) {
                        this.handleLoginSuccess(data);
                    } else {
                        this.handleLoginError(data, response.status);
                    }
                } catch (error) {
                    this.handleNetworkError(error);
                }
            }

            handleLoginSuccess(data) {
                localStorage.setItem('auth_token', data.token);
                localStorage.setItem('user', JSON.stringify(data.user));

                // Definir cookie para o Laravel também
                document.cookie = `auth_token=${data.token}; path=/; max-age=86400`;

                this.showAlert('Login realizado com sucesso! Redirecionando...', 'success');

                setTimeout(() => {
                    this.redirectToDashboard();
                }, 1500);
            }

            handleLoginError(data, status) {
                let message = 'Erro ao fazer login';
                
                if (status === 401) {
                    message = 'Email ou senha incorretos';
                } else if (data.message) {
                    message = data.message;
                }

                this.showAlert(message);
            }

            handleNetworkError(error) {
                console.error('Erro de rede:', error);
                let message = 'Erro de conexão. ';
                
                if (error.name === 'TypeError' && error.message.includes('fetch')) {
                    message += 'Verifique se o backend está rodando em ' + this.API_BASE_URL;
                } else {
                    message += 'Verifique sua conexão e tente novamente.';
                }
                
                this.showAlert(message);
            }

            redirectToDashboard() {
                window.location.href = '/investimentos-duplos/dashboard';
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            console.log('Inicializando sistema de login...');
            new LoginManager();
        });
    </script>
</body>
</html>