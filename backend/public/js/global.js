/**
 * Global JavaScript - Sistema de Investimentos
 * Funcionalidades comuns para todo o sistema
 */

// Configurações globais
window.App = {
    csrfToken: document.querySelector('meta[name="csrf-token"]')?.getAttribute('content'),
    baseUrl: window.location.origin,
    apiUrl: window.location.origin + '/api',
    locale: 'pt-BR',
    currency: 'BRL',
    debug: false
};

// Utilitários globais
window.Utils = {
    /**
     * Formatar número como moeda brasileira
     */
    formatCurrency: function(value, currency = 'BRL') {
        return new Intl.NumberFormat('pt-BR', {
            style: 'currency',
            currency: currency,
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        }).format(value || 0);
    },

    /**
     * Formatar número como porcentagem
     */
    formatPercent: function(value, decimals = 2) {
        return new Intl.NumberFormat('pt-BR', {
            style: 'percent',
            minimumFractionDigits: decimals,
            maximumFractionDigits: decimals
        }).format((value || 0) / 100);
    },

    /**
     * Formatar data no padrão brasileiro
     */
    formatDate: function(date, options = {}) {
        const defaultOptions = {
            day: '2-digit',
            month: '2-digit',
            year: 'numeric'
        };
        
        return new Intl.DateTimeFormat('pt-BR', {...defaultOptions, ...options})
            .format(new Date(date));
    },

    /**
     * Formatar data e hora no padrão brasileiro
     */
    formatDateTime: function(date) {
        return new Intl.DateTimeFormat('pt-BR', {
            day: '2-digit',
            month: '2-digit',
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        }).format(new Date(date));
    },

    /**
     * Debounce function
     */
    debounce: function(func, wait, immediate) {
        let timeout;
        return function executedFunction() {
            const context = this;
            const args = arguments;
            const later = function() {
                timeout = null;
                if (!immediate) func.apply(context, args);
            };
            const callNow = immediate && !timeout;
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
            if (callNow) func.apply(context, args);
        };
    },

    /**
     * Fazer requisição AJAX com configurações padrão
     */
    ajax: function(url, options = {}) {
        const defaultOptions = {
            method: 'GET',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': App.csrfToken,
                'X-Requested-With': 'XMLHttpRequest'
            }
        };

        return fetch(url, {...defaultOptions, ...options})
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json();
            });
    },

    /**
     * Obter ícone de criptomoeda
     */
    getCryptoIcon: function(symbol) {
        const icons = {
            'BTC': '₿',
            'ETH': 'Ξ',
            'BNB': 'BNB',
            'XRP': 'XRP',
            'ADA': 'ADA',
            'SOL': 'SOL',
            'DOGE': 'Ð'
        };
        return icons[symbol?.toUpperCase()] || symbol?.substr(0, 3).toUpperCase() || '?';
    },

    /**
     * Obter classe CSS para ícone de criptomoeda
     */
    getCryptoIconClass: function(symbol) {
        const classes = {
            'BTC': 'btc',
            'ETH': 'eth',
            'BNB': 'bnb',
            'XRP': 'xrp',
            'ADA': 'ada',
            'SOL': 'sol',
            'DOGE': 'doge'
        };
        return classes[symbol?.toUpperCase()] || 'default';
    }
};

// Sistema de notificações
window.Notifications = {
    /**
     * Mostrar notificação de sucesso
     */
    success: function(message, title = 'Sucesso') {
        if (typeof iziToast !== 'undefined') {
            iziToast.success({
                title: title,
                message: message,
                position: 'topRight',
                timeout: 5000
            });
        } else {
            alert(`${title}: ${message}`);
        }
    },

    /**
     * Mostrar notificação de erro
     */
    error: function(message, title = 'Erro') {
        if (typeof iziToast !== 'undefined') {
            iziToast.error({
                title: title,
                message: message,
                position: 'topRight',
                timeout: 8000
            });
        } else {
            alert(`${title}: ${message}`);
        }
    },

    /**
     * Mostrar notificação de aviso
     */
    warning: function(message, title = 'Atenção') {
        if (typeof iziToast !== 'undefined') {
            iziToast.warning({
                title: title,
                message: message,
                position: 'topRight',
                timeout: 6000
            });
        } else {
            alert(`${title}: ${message}`);
        }
    },

    /**
     * Mostrar notificação de informação
     */
    info: function(message, title = 'Informação') {
        if (typeof iziToast !== 'undefined') {
            iziToast.info({
                title: title,
                message: message,
                position: 'topRight',
                timeout: 5000
            });
        } else {
            alert(`${title}: ${message}`);
        }
    }
};

// Sistema de loading
window.Loading = {
    /**
     * Mostrar modal de loading
     */
    show: function(message = 'Carregando...') {
        const modal = document.getElementById('modal-loading');
        if (modal) {
            const messageEl = modal.querySelector('.text-muted');
            if (messageEl) {
                messageEl.textContent = message;
            }
            
            if (typeof bootstrap !== 'undefined') {
                const bsModal = new bootstrap.Modal(modal);
                bsModal.show();
            }
        }
    },

    /**
     * Ocultar modal de loading
     */
    hide: function() {
        const modal = document.getElementById('modal-loading');
        if (modal && typeof bootstrap !== 'undefined') {
            const bsModal = bootstrap.Modal.getInstance(modal);
            if (bsModal) {
                bsModal.hide();
            }
        }
    },

    /**
     * Adicionar classe loading a elemento
     */
    element: function(element, show = true) {
        if (typeof element === 'string') {
            element = document.querySelector(element);
        }
        
        if (element) {
            if (show) {
                element.classList.add('loading');
            } else {
                element.classList.remove('loading');
            }
        }
    }
};

// Sistema de monitoramento
window.Monitor = {
    statusCheckInterval: null,
    notificationCheckInterval: null,

    /**
     * Iniciar monitoramento do sistema
     */
    start: function() {
        this.checkSystemStatus();
        this.checkNotifications();
        
        // Verificar status a cada 30 segundos
        this.statusCheckInterval = setInterval(() => {
            this.checkSystemStatus();
        }, 30000);
        
        // Verificar notificações a cada 60 segundos
        this.notificationCheckInterval = setInterval(() => {
            this.checkNotifications();
        }, 60000);
    },

    /**
     * Parar monitoramento
     */
    stop: function() {
        if (this.statusCheckInterval) {
            clearInterval(this.statusCheckInterval);
        }
        if (this.notificationCheckInterval) {
            clearInterval(this.notificationCheckInterval);
        }
    },

    /**
     * Verificar status do sistema
     */
    checkSystemStatus: function() {
        Utils.ajax('/api/admin/monitoramento/status')
            .then(data => {
                this.updateStatusIndicator(data.status);
                this.updateStatusContent(data);
            })
            .catch(error => {
                console.error('Erro ao verificar status:', error);
                this.updateStatusIndicator('offline');
            });
    },

    /**
     * Verificar notificações
     */
    checkNotifications: function() {
        Utils.ajax('/api/notificacoes')
            .then(data => {
                this.updateNotificationsBadge(data.total || 0);
                this.updateNotificationsList(data.notificacoes || []);
            })
            .catch(error => {
                console.error('Erro ao verificar notificações:', error);
            });
    },

    /**
     * Atualizar indicador de status
     */
    updateStatusIndicator: function(status) {
        const indicator = document.getElementById('status-indicator');
        if (indicator) {
            indicator.className = 'badge';
            switch (status) {
                case 'online':
                    indicator.classList.add('bg-green-lt');
                    indicator.textContent = '●';
                    break;
                case 'warning':
                    indicator.classList.add('bg-yellow-lt');
                    indicator.textContent = '●';
                    break;
                case 'offline':
                default:
                    indicator.classList.add('bg-red-lt');
                    indicator.textContent = '●';
                    break;
            }
        }
    },

    /**
     * Atualizar conteúdo do status
     */
    updateStatusContent: function(data) {
        const content = document.getElementById('status-content');
        if (content) {
            content.innerHTML = `
                <div class="row g-2">
                    <div class="col-6">
                        <div class="text-muted">API Binance</div>
                        <div class="fw-bold ${data.binance_status === 'online' ? 'text-green' : 'text-red'}">
                            ${data.binance_status === 'online' ? 'Online' : 'Offline'}
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="text-muted">Cache</div>
                        <div class="fw-bold ${data.cache_status === 'online' ? 'text-green' : 'text-red'}">
                            ${data.cache_status === 'online' ? 'Ativo' : 'Inativo'}
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="text-muted">Usuários</div>
                        <div class="fw-bold">${data.users_online || 0}</div>
                    </div>
                    <div class="col-6">
                        <div class="text-muted">Última atualização</div>
                        <div class="fw-bold">${Utils.formatDateTime(data.last_update || new Date())}</div>
                    </div>
                </div>
            `;
        }
    },

    /**
     * Atualizar badge de notificações
     */
    updateNotificationsBadge: function(count) {
        const badge = document.getElementById('notifications-count');
        if (badge) {
            badge.textContent = count;
            badge.style.display = count > 0 ? 'inline' : 'none';
        }
    },

    /**
     * Atualizar lista de notificações
     */
    updateNotificationsList: function(notifications) {
        const list = document.getElementById('notifications-list');
        if (list) {
            if (notifications.length === 0) {
                list.innerHTML = '<div class="list-group-item"><div class="text-muted">Nenhuma notificação</div></div>';
            } else {
                list.innerHTML = notifications.map(notification => `
                    <div class="list-group-item">
                        <div class="row align-items-center">
                            <div class="col">
                                <div class="fw-bold">${notification.titulo}</div>
                                <div class="text-muted">${notification.mensagem}</div>
                                <div class="small text-muted">${Utils.formatDateTime(notification.created_at)}</div>
                            </div>
                            <div class="col-auto">
                                <span class="badge bg-${notification.tipo || 'blue'}">${notification.tipo || 'info'}</span>
                            </div>
                        </div>
                    </div>
                `).join('');
            }
        }
    }
};

// Inicialização quando DOM estiver pronto
document.addEventListener('DOMContentLoaded', function() {
    // Configurar tooltips
    if (typeof bootstrap !== 'undefined') {
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    }

    // Iniciar monitoramento se usuário estiver logado
    if (document.querySelector('meta[name="csrf-token"]')) {
        Monitor.start();
    }

    // Configurar tema
    const savedTheme = localStorage.getItem('theme');
    if (savedTheme) {
        document.documentElement.setAttribute('data-bs-theme', savedTheme);
    }

    // Listener para mudanças de tema
    document.addEventListener('click', function(e) {
        const themeLink = e.target.closest('[href*="theme="]');
        if (themeLink) {
            e.preventDefault();
            const url = new URL(themeLink.href);
            const theme = url.searchParams.get('theme');
            
            document.documentElement.setAttribute('data-bs-theme', theme);
            localStorage.setItem('theme', theme);
        }
    });

    // Auto-refresh para páginas de dados em tempo real
    const autoRefreshElements = document.querySelectorAll('[data-auto-refresh]');
    autoRefreshElements.forEach(element => {
        const interval = parseInt(element.dataset.autoRefresh) || 30000;
        setInterval(() => {
            if (typeof window.refreshData === 'function') {
                window.refreshData();
            }
        }, interval);
    });

    console.log('Sistema de Investimentos - JavaScript carregado com sucesso');
});

// Cleanup ao sair da página
window.addEventListener('beforeunload', function() {
    Monitor.stop();
});