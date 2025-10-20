// JavaScript para a página de login
class LoginManager {
    constructor() {
        // API Backend sempre na porta 8000
        this.apiUrl = 'http://localhost:8000/api';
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
        const submitButton = document.querySelector('button[type="submit"]');
        const errorDiv = document.getElementById('error-message');
        const successDiv = document.getElementById('success-message');

        // Limpar mensagens anteriores
        if (errorDiv) {
            errorDiv.textContent = '';
            errorDiv.classList.add('d-none');
        }
        if (successDiv) {
            successDiv.textContent = '';
            successDiv.classList.add('d-none');
        }

        // Validação básica
        if (!email || !password) {
            this.showError('Por favor, preencha todos os campos.');
            return;
        }

        // Mostrar loading
        const originalButtonHtml = submitButton.innerHTML;
        submitButton.disabled = true;
        submitButton.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status"></span>Entrando...';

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
                    window.location.href = 'dashboard.html';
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
            submitButton.innerHTML = originalButtonHtml;
        }
    }

    showError(message) {
        const errorDiv = document.getElementById('error-message');
        if (errorDiv) {
            errorDiv.textContent = message;
            errorDiv.classList.remove('d-none');
        }
    }

    showSuccess(message) {
        const successDiv = document.getElementById('success-message');
        if (successDiv) {
            successDiv.textContent = message;
            successDiv.classList.remove('d-none');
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