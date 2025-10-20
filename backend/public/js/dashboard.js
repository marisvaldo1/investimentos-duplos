// JavaScript para a página de dashboard
class DashboardManager {
    constructor() {
        this.apiUrl = window.location.origin + '/api';
        this.token = localStorage.getItem('auth_token') || this.getCookieValue('auth_token');
        this.init();
    }

    init() {
        this.loadUserInfo();
        this.checkSystemStatus();
        this.setupEventListeners();
        this.validateToken();
    }

// Dados em cache
const dashboardData = {
    statistics: {},
    portfolio: [],
    topCryptos: [],
    recentInvestments: [],
    performance: []
};

/**
 * Inicializar dashboard
 */
function initDashboard() {
    loadDashboardData();
    initCharts();
    setupEventListeners();
    
    // Atualizar dados a cada 30 segundos
    refreshInterval = setInterval(loadDashboardData, 30000);
    
    console.log('Dashboard inicializado com sucesso');
}

/**
 * Carregar dados do dashboard
 */
function loadDashboardData() {
    Promise.all([
        Utils.ajax('/api/investimentos/estatisticas'),
        Utils.ajax('/api/investimentos/portfolio'),
        Utils.ajax('/api/cotacoes/top'),
        Utils.ajax('/api/investimentos/recentes'),
        Utils.ajax('/api/investimentos/performance?period=7d')
    ]).then(responses => {
        const [statistics, portfolio, topCryptos, recentInvestments, performance] = responses;
        
        dashboardData.statistics = statistics.data || {};
        dashboardData.portfolio = portfolio.data || [];
        dashboardData.topCryptos = topCryptos.data || [];
        dashboardData.recentInvestments = recentInvestments.data || [];
        dashboardData.performance = performance.data || [];
        
        updateStatisticsCards();
        updatePortfolioChart();
        updateTopCryptos();
        updateRecentInvestments();
        updatePerformanceChart();
        
    }).catch(error => {
        console.error('Erro ao carregar dados do dashboard:', error);
        Notifications.error('Erro ao carregar dados do dashboard. Tente recarregar a página.');
    });
}

/**
 * Atualizar cards de estatísticas
 */
function updateStatisticsCards() {
    const stats = dashboardData.statistics;
    
    // Total Investido
    const totalInvestido = document.getElementById('total-investido');
    if (totalInvestido) {
        totalInvestido.textContent = Utils.formatCurrency(stats.total_investido || 0);
    }
    
    const crescimentoRate = document.getElementById('crescimento-rate');
    if (crescimentoRate && stats.crescimento_rate !== undefined) {
        const rate = stats.crescimento_rate || 0;
        crescimentoRate.innerHTML = `
            ${Utils.formatPercent(rate)}
            <svg xmlns="http://www.w3.org/2000/svg" class="icon ms-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="${rate >= 0 ? 'M3 17l6 -6l4 4l8 -8' : 'M3 7l6 6l4 -4l8 8'}"/>
                <path d="${rate >= 0 ? 'M14 7l7 0l0 7' : 'M14 17l7 0l0 -7'}"/>
            </svg>
        `;
        crescimentoRate.className = `${rate >= 0 ? 'text-green' : 'text-red'} d-inline-flex align-items-center lh-1`;
    }
    
    const progressInvestido = document.getElementById('progress-investido');
    if (progressInvestido) {
        const progress = Math.min((stats.total_investido || 0) / (stats.meta_investimento || 100000) * 100, 100);
        progressInvestido.style.width = `${progress}%`;
    }
    
    // Valor Atual
    const valorAtual = document.getElementById('valor-atual');
    if (valorAtual) {
        valorAtual.textContent = Utils.formatCurrency(stats.valor_atual || 0);
    }
    
    const lucroPrejuizo = document.getElementById('lucro-prejuizo');
    if (lucroPrejuizo) {
        const lucro = (stats.valor_atual || 0) - (stats.total_investido || 0);
        const percentual = stats.total_investido > 0 ? (lucro / stats.total_investido) * 100 : 0;
        
        lucroPrejuizo.innerHTML = `${Utils.formatCurrency(lucro)} (${Utils.formatPercent(percentual)})`;
        lucroPrejuizo.className = `${lucro >= 0 ? 'text-green' : 'text-red'} d-inline-flex align-items-center lh-1`;
    }
    
    const progressLucro = document.getElementById('progress-lucro');
    if (progressLucro) {
        const lucro = (stats.valor_atual || 0) - (stats.total_investido || 0);
        const progress = Math.max(0, Math.min(100, 50 + (lucro / (stats.total_investido || 1)) * 50));
        progressLucro.style.width = `${progress}%`;
        progressLucro.className = `progress-bar ${lucro >= 0 ? 'bg-success' : 'bg-danger'}`;
    }
    
    // Investimentos Ativos
    const investimentosAtivos = document.getElementById('investimentos-ativos');
    if (investimentosAtivos) {
        investimentosAtivos.textContent = stats.investimentos_ativos || 0;
    }
    
    const criptoCount = document.getElementById('cripto-count');
    if (criptoCount) {
        const count = stats.criptos_diferentes || 0;
        criptoCount.textContent = `${count} moeda${count !== 1 ? 's' : ''}`;
    }
    
    const progressDiversificacao = document.getElementById('progress-diversificacao');
    if (progressDiversificacao) {
        const maxCriptos = 10; // Meta de diversificação
        const progress = Math.min((stats.criptos_diferentes || 0) / maxCriptos * 100, 100);
        progressDiversificacao.style.width = `${progress}%`;
    }
    
    // Performance Diária
    const performanceDiaria = document.getElementById('performance-diaria');
    if (performanceDiaria) {
        const performance = stats.performance_diaria || 0;
        performanceDiaria.textContent = Utils.formatPercent(performance);
        performanceDiaria.className = `h1 mb-3 ${performance >= 0 ? 'text-green' : 'text-red'}`;
    }
    
    const variacao24h = document.getElementById('variacao-24h');
    if (variacao24h) {
        const variacao = stats.variacao_24h || 0;
        variacao24h.innerHTML = `${Utils.formatPercent(variacao)}`;
        variacao24h.className = `${variacao >= 0 ? 'text-green' : 'text-red'} d-inline-flex align-items-center lh-1`;
    }
    
    const progressPerformance = document.getElementById('progress-performance');
    if (progressPerformance) {
        const performance = stats.performance_diaria || 0;
        const progress = Math.max(0, Math.min(100, 50 + performance * 10));
        progressPerformance.style.width = `${progress}%`;
        progressPerformance.className = `progress-bar ${performance >= 0 ? 'bg-success' : 'bg-danger'}`;
    }
}

/**
 * Inicializar gráficos
 */
function initCharts() {
    // Portfolio Chart (Donut)
    const portfolioElement = document.getElementById('chart-portfolio');
    if (portfolioElement && typeof ApexCharts !== 'undefined') {
        const portfolioOptions = {
            chart: {
                type: 'donut',
                height: 300,
                fontFamily: 'inherit',
                foreColor: 'inherit',
                animations: {
                    enabled: true
                }
            },
            series: [],
            labels: [],
            colors: ['#206bc4', '#2fb344', '#f76707', '#d63384', '#4299e1', '#9c27b0', '#ff9800'],
            legend: {
                position: 'bottom',
                fontFamily: 'inherit'
            },
            dataLabels: {
                enabled: true,
                formatter: function(val) {
                    return val.toFixed(1) + '%';
                }
            },
            tooltip: {
                y: {
                    formatter: function(val, opts) {
                        return Utils.formatCurrency(val);
                    }
                }
            }
        };
        
        portfolioChart = new ApexCharts(portfolioElement, portfolioOptions);
        portfolioChart.render();
    }
    
    // Performance Chart (Line)
    const performanceElement = document.getElementById('chart-performance');
    if (performanceElement && typeof ApexCharts !== 'undefined') {
        const performanceOptions = {
            chart: {
                type: 'area',
                height: 200,
                fontFamily: 'inherit',
                foreColor: 'inherit',
                toolbar: {
                    show: false
                },
                animations: {
                    enabled: true
                }
            },
            series: [{
                name: 'Valor do Portfólio',
                data: []
            }],
            xaxis: {
                type: 'datetime',
                labels: {
                    format: 'dd/MM'
                }
            },
            yaxis: {
                labels: {
                    formatter: function(val) {
                        return Utils.formatCurrency(val);
                    }
                }
            },
            stroke: {
                curve: 'smooth',
                width: 3
            },
            fill: {
                type: 'gradient',
                gradient: {
                    shade: 'light',
                    type: 'vertical',
                    shadeIntensity: 0.25,
                    gradientToColors: undefined,
                    inverseColors: false,
                    opacityFrom: 0.5,
                    opacityTo: 0.1
                }
            },
            colors: ['#206bc4'],
            grid: {
                borderColor: 'rgba(0,0,0,0.1)'
            },
            tooltip: {
                x: {
                    format: 'dd/MM/yyyy HH:mm'
                },
                y: {
                    formatter: function(val) {
                        return Utils.formatCurrency(val);
                    }
                }
            }
        };
        
        performanceChart = new ApexCharts(performanceElement, performanceOptions);
        performanceChart.render();
    }
}

/**
 * Atualizar gráfico de portfólio
 */
function updatePortfolioChart() {
    if (!portfolioChart || !dashboardData.portfolio.length) return;
    
    const series = dashboardData.portfolio.map(item => item.valor_atual || 0);
    const labels = dashboardData.portfolio.map(item => item.simbolo || 'N/A');
    
    portfolioChart.updateOptions({
        series: series,
        labels: labels
    });
}

/**
 * Atualizar top criptomoedas
 */
function updateTopCryptos() {
    const container = document.getElementById('top-cryptos');
    if (!container) return;
    
    if (!dashboardData.topCryptos.length) {
        container.innerHTML = '<div class="text-center py-4 text-muted">Nenhuma cotação disponível</div>';
        return;
    }
    
    container.innerHTML = dashboardData.topCryptos.map(crypto => {
        const change = crypto.price_change_percentage_24h || 0;
        const changeClass = change >= 0 ? 'text-green' : 'text-red';
        const changeIcon = change >= 0 ? '↗' : '↘';
        
        return `
            <div class="row">
                <div class="col-auto">
                    <span class="crypto-icon ${Utils.getCryptoIconClass(crypto.symbol)}">
                        ${Utils.getCryptoIcon(crypto.symbol)}
                    </span>
                </div>
                <div class="col">
                    <div class="fw-bold">${crypto.name || crypto.symbol}</div>
                    <div class="text-muted">${crypto.symbol}</div>
                </div>
                <div class="col-auto">
                    <div class="fw-bold crypto-price">${Utils.formatCurrency(crypto.current_price, 'USD')}</div>
                    <div class="${changeClass} small">
                        ${changeIcon} ${Utils.formatPercent(Math.abs(change))}
                    </div>
                </div>
            </div>
        `;
    }).join('');
}

/**
 * Atualizar investimentos recentes
 */
function updateRecentInvestments() {
    const tbody = document.getElementById('recent-investments');
    if (!tbody) return;
    
    if (!dashboardData.recentInvestments.length) {
        tbody.innerHTML = '<tr><td colspan="4" class="text-center py-4 text-muted">Nenhum investimento encontrado</td></tr>';
        return;
    }
    
    tbody.innerHTML = dashboardData.recentInvestments.map(investment => {
        const statusClass = investment.ativo ? 'bg-green-lt' : 'bg-red-lt';
        const statusText = investment.ativo ? 'Ativo' : 'Inativo';
        
        return `
            <tr>
                <td>
                    <div class="d-flex align-items-center">
                        <span class="crypto-icon ${Utils.getCryptoIconClass(investment.simbolo_moeda)} me-2">
                            ${Utils.getCryptoIcon(investment.simbolo_moeda)}
                        </span>
                        <div>
                            <div class="fw-bold">${investment.simbolo_moeda}</div>
                            <div class="small text-muted">${investment.nome_moeda || investment.simbolo_moeda}</div>
                        </div>
                    </div>
                </td>
                <td>
                    <div class="fw-bold">${Utils.formatCurrency(investment.valor_inicial)}</div>
                    <div class="small text-muted">${investment.quantidade} ${investment.simbolo_moeda}</div>
                </td>
                <td>
                    <div>${Utils.formatDate(investment.data_investimento)}</div>
                    <div class="small text-muted">${Utils.formatDateTime(investment.created_at)}</div>
                </td>
                <td>
                    <span class="badge ${statusClass}">${statusText}</span>
                </td>
            </tr>
        `;
    }).join('');
}

/**
 * Atualizar gráfico de performance
 */
function updatePerformanceChart() {
    if (!performanceChart || !dashboardData.performance.length) return;
    
    const data = dashboardData.performance.map(item => ({
        x: new Date(item.data).getTime(),
        y: item.valor_total || 0
    }));
    
    performanceChart.updateSeries([{
        name: 'Valor do Portfólio',
        data: data
    }]);
}

/**
 * Configurar event listeners
 */
function setupEventListeners() {
    // Período do gráfico de performance
    document.querySelectorAll('input[name="chart-period"]').forEach(input => {
        input.addEventListener('change', function() {
            if (this.checked) {
                loadPerformanceData(this.id.replace('period-', ''));
            }
        });
    });
    
    // Auto-refresh controls
    const refreshButton = document.querySelector('[onclick="refreshPortfolioChart()"]');
    if (refreshButton) {
        refreshButton.addEventListener('click', function(e) {
            e.preventDefault();
            refreshPortfolioChart();
        });
    }
    
    // Export button
    const exportButton = document.querySelector('[onclick="exportPortfolio()"]');
    if (exportButton) {
        exportButton.addEventListener('click', function(e) {
            e.preventDefault();
            exportPortfolio();
        });
    }
}

/**
 * Carregar dados de performance para período específico
 */
function loadPerformanceData(period) {
    Loading.show('Carregando dados de performance...');
    
    Utils.ajax(`/api/investimentos/performance?period=${period}`)
        .then(response => {
            dashboardData.performance = response.data || [];
            updatePerformanceChart();
            Loading.hide();
        })
        .catch(error => {
            console.error('Erro ao carregar performance:', error);
            Notifications.error('Erro ao carregar dados de performance');
            Loading.hide();
        });
}

/**
 * Atualizar gráfico de portfólio
 */
function refreshPortfolioChart() {
    Loading.show('Atualizando portfólio...');
    
    Utils.ajax('/api/investimentos/portfolio?refresh=true')
        .then(response => {
            dashboardData.portfolio = response.data || [];
            updatePortfolioChart();
            Loading.hide();
            Notifications.success('Portfólio atualizado com sucesso');
        })
        .catch(error => {
            console.error('Erro ao atualizar portfólio:', error);
            Notifications.error('Erro ao atualizar portfólio');
            Loading.hide();
        });
}

/**
 * Exportar dados do portfólio
 */
function exportPortfolio() {
    Loading.show('Preparando exportação...');
    
    Utils.ajax('/api/investimentos/export', {
        method: 'POST'
    })
    .then(response => {
        if (response.download_url) {
            // Criar link de download
            const link = document.createElement('a');
            link.href = response.download_url;
            link.download = response.filename || 'portfolio.xlsx';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            
            Notifications.success('Portfólio exportado com sucesso');
        }
        Loading.hide();
    })
    .catch(error => {
        console.error('Erro ao exportar portfólio:', error);
        Notifications.error('Erro ao exportar portfólio');
        Loading.hide();
    });
}

/**
 * Atualizar dados (função global para auto-refresh)
 */
window.refreshData = function() {
    loadDashboardData();
};

// Inicializar quando DOM estiver pronto
document.addEventListener('DOMContentLoaded', function() {
    // Aguardar um pouco para garantir que todas as dependências foram carregadas
    setTimeout(initDashboard, 500);
});

// Cleanup ao sair da página
window.addEventListener('beforeunload', function() {
    if (refreshInterval) {
        clearInterval(refreshInterval);
    }
});