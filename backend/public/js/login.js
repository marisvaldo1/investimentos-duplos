// JavaScript para a página de login
class LoginManager {
    constructor() {
        this.apiUrl = window.location.origin + '/api';
        this.init();
    }

    init() {
        const form = document.getElementById('loginForm');
        if (form) {
            form.addEventListener('submit', (e) => this.handleLogin(e));
        }
    }

    async handleLogin(event) {
        event.preventDefault();

        const email = document.getElementById('email').value;
        const password = document.getElementById('password').value;
        const submitButton = document.querySelector('.btn-login');
        const errorDiv = document.getElementById('error-message');
        const successDiv = document.getElementById('success-message');

        // Limpar mensagens anteriores
        if (errorDiv) errorDiv.textContent = '';
        if (successDiv) successDiv.textContent = '';

        // Validação básica
        if (!email || !password) {
            this.showError('Por favor, preencha todos os campos.');
            return;
        }

        // Mostrar loading
        submitButton.disabled = true;
        submitButton.innerHTML = 'Entrando... <span class="loading"></span>';

        try {
            const response = await fetch(`${this.apiUrl}/login`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                credentials: 'include',
                body: JSON.stringify({ email, password })
            });

            const data = await response.json();

            if (response.ok && data.token) {
                // Salvar token
                localStorage.setItem('auth_token', data.token);
                
                // Definir cookie
                document.cookie = `auth_token=${data.token}; path=/; max-age=86400; SameSite=Strict`;
                
                this.showSuccess('Login realizado com sucesso! Redirecionando...');
                
                // Redirecionar após 1 segundo
                setTimeout(() => {
                    window.location.href = '/investimentos-duplos/dashboard';
                }, 1000);
            } else {
                this.showError(data.message || 'Credenciais inválidas. Tente novamente.');
            }
        } catch (error) {
            console.error('Erro no login:', error);
            this.showError('Erro de conexão. Verifique sua internet e tente novamente.');
        } finally {
            // Restaurar botão
            submitButton.disabled = false;
            submitButton.innerHTML = 'Entrar';
        }
    }

    showError(message) {
        const errorDiv = document.getElementById('error-message');
        if (errorDiv) {
            errorDiv.textContent = message;
        }
    }

    showSuccess(message) {
        const successDiv = document.getElementById('success-message');
        if (successDiv) {
            successDiv.textContent = message;
        }
    }

    getCsrfTokenFromCookie() {
        const name = 'XSRF-TOKEN';
        const value = `; ${document.cookie}`;
        const parts = value.split(`; ${name}=`);
        if (parts.length === 2) {
            return decodeURIComponent(parts.pop().split(';').shift());
        }
        return null;
    }
}

// Inicializar quando o DOM estiver pronto
document.addEventListener('DOMContentLoaded', () => {
    new LoginManager();
});