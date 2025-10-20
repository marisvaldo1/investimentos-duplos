// JavaScript para a página de dashboard
class DashboardManager {
    constructor() {
        // API Backend sempre na porta 8000
        this.apiUrl = 'http://localhost:8000/api';
        this.token = localStorage.getItem('auth_token') || this.getCookieValue('auth_token');
        this.init();
    }

    init() {
        this.loadUserInfo();
        this.checkSystemStatus();
        this.setupEventListeners();
        this.validateToken();
    }

    setupEventListeners() {
        // Botão de logout
        const logoutBtn = document.getElementById('logoutBtn');
        if (logoutBtn) {
            logoutBtn.addEventListener('click', () => this.handleLogout());
        }

        // Botões de ação rápida
        const testApiBtn = document.getElementById('testApiBtn');
        if (testApiBtn) {
            testApiBtn.addEventListener('click', () => this.testApiConnection());
        }

        const refreshBtn = document.getElementById('refreshBtn');
        if (refreshBtn) {
            refreshBtn.addEventListener('click', () => this.refreshDashboard());
        }
    }

    getCookieValue(name) {
        const value = `; ${document.cookie}`;
        const parts = value.split(`; ${name}=`);
        if (parts.length === 2) return parts.pop().split(';').shift();
        return null;
    }

    async validateToken() {
        if (!this.token) {
            this.redirectToLogin();
            return;
        }

        try {
            const response = await fetch(`${this.apiUrl}/user`, {
                headers: {
                    'Authorization': `Bearer ${this.token}`,
                    'Accept': 'application/json'
                }
            });

            if (!response.ok) {
                throw new Error('Token inválido');
            }
        } catch (error) {
            console.error('Token inválido:', error);
            this.redirectToLogin();
        }
    }

    async loadUserInfo() {
        if (!this.token) return;

        try {
            const response = await fetch(`${this.apiUrl}/user`, {
                headers: {
                    'Authorization': `Bearer ${this.token}`,
                    'Accept': 'application/json'
                }
            });

            if (response.ok) {
                const user = await response.json();
                this.updateUserInfo(user);
            }
        } catch (error) {
            console.error('Erro ao carregar informações do usuário:', error);
        }
    }

    updateUserInfo(user) {
        const userNameElement = document.getElementById('userName');
        const userEmailElement = document.getElementById('userEmail');

        if (userNameElement) {
            userNameElement.textContent = user.name || 'Usuário';
        }

        if (userEmailElement) {
            userEmailElement.textContent = user.email || '';
        }
    }

    async checkSystemStatus() {
        const apiStatusElement = document.getElementById('apiStatus');
        const dbStatusElement = document.getElementById('dbStatus');
        
        // Testar API
        try {
            const response = await fetch(`${this.apiUrl}/user`, {
                headers: {
                    'Authorization': `Bearer ${this.token}`,
                    'Accept': 'application/json'
                }
            });

            if (apiStatusElement) {
                if (response.ok) {
                    apiStatusElement.textContent = 'Online';
                    apiStatusElement.className = 'status-value status-success';
                } else {
                    apiStatusElement.textContent = 'Erro';
                    apiStatusElement.className = 'status-value status-error';
                }
            }
        } catch (error) {
            if (apiStatusElement) {
                apiStatusElement.textContent = 'Offline';
                apiStatusElement.className = 'status-value status-error';
            }
        }

        // Testar Database (através de endpoint de investimentos)
        try {
            const response = await fetch(`${this.apiUrl}/investimentos`, {
                headers: {
                    'Authorization': `Bearer ${this.token}`,
                    'Accept': 'application/json'
                }
            });

            if (dbStatusElement) {
                if (response.ok) {
                    dbStatusElement.textContent = 'Conectado';
                    dbStatusElement.className = 'status-value status-success';
                } else {
                    dbStatusElement.textContent = 'Erro';
                    dbStatusElement.className = 'status-value status-error';
                }
            }
        } catch (error) {
            if (dbStatusElement) {
                dbStatusElement.textContent = 'Desconectado';
                dbStatusElement.className = 'status-value status-error';
            }
        }
    }

    async testApiConnection() {
        const testApiBtn = document.getElementById('testApiBtn');
        if (!testApiBtn) return;

        const originalText = testApiBtn.textContent;
        testApiBtn.innerHTML = 'Testando... <span class="loading"></span>';
        testApiBtn.disabled = true;

        try {
            const response = await fetch(`${this.apiUrl}/investimentos`, {
                headers: {
                    'Authorization': `Bearer ${this.token}`,
                    'Accept': 'application/json'
                }
            });

            if (response.ok) {
                const data = await response.json();
                alert(`API funcionando! ${data.length || 0} investimentos encontrados.`);
            } else {
                alert('Erro na API: ' + response.statusText);
            }
        } catch (error) {
            alert('Erro de conexão: ' + error.message);
        } finally {
            testApiBtn.textContent = originalText;
            testApiBtn.disabled = false;
        }
    }

    refreshDashboard() {
        window.location.reload();
    }

    handleLogout() {
        if (confirm('Tem certeza que deseja sair?')) {
            // Limpar token do localStorage
            localStorage.removeItem('auth_token');
            
            // Limpar cookie
            document.cookie = 'auth_token=; path=/; expires=Thu, 01 Jan 1970 00:00:01 GMT;';
            
            // Redirecionar para login
            window.location.href = 'login.html';
        }
    }

    redirectToLogin() {
        localStorage.removeItem('auth_token');
        document.cookie = 'auth_token=; path=/; expires=Thu, 01 Jan 1970 00:00:01 GMT;';
        window.location.href = 'login.html';
    }
}

// Inicializar quando o DOM estiver pronto
document.addEventListener('DOMContentLoaded', () => {
    new DashboardManager();
});