<?php
/**
 * View de Login - Sistema de Investimentos
 */
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistema de Investimentos</title>
    
    <!-- Meta tags para API -->
    <meta name="api-base-url" content="<?= API_BASE_URL ?>">
    <meta name="csrf-token" content="">
    
    <link rel="stylesheet" href="../frontend/public/css/login.css">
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
        /**
         * Sistema de Login - JavaScript Inline
         */
        class LoginManager {
            constructor() {
                this.API_BASE_URL = document.querySelector('meta[name="api-base-url"]')?.getAttribute('content') || '<?= API_BASE_URL ?>';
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

                // Definir cookie para o PHP também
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
                window.location.href = '/investimentos-duplos/public/dashboard';
            }
        }

        // Inicializar quando o DOM estiver carregado
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Inicializando sistema de login...');
            new LoginManager();
        });
    </script>
</body>
</html>