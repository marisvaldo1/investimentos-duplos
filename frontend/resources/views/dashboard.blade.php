@extends('layouts.app')

@section('title', 'Dashboard - Sistema de Investimentos')

@section('page-header')
    <div class="page-pretitle">
        Visão geral
    </div>
    <h2 class="page-title">
        Dashboard
    </h2>
@endsection

@section('page-actions')
    <div class="btn-list">
        <a href="{{ route('investimentos.create') }}" class="btn btn-primary d-none d-sm-inline-block">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M12 5l0 14"/>
                <path d="M5 12l14 0"/>
            </svg>
            Novo Investimento
        </a>
        <a href="{{ route('investimentos.create') }}" class="btn btn-primary d-sm-none btn-icon">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M12 5l0 14"/>
                <path d="M5 12l14 0"/>
            </svg>
        </a>
    </div>
@endsection

@section('content')
    <!-- Statistics Cards -->
    <div class="row row-deck row-cards">
        <div class="col-sm-6 col-lg-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="subheader">Total Investido</div>
                        <div class="ms-auto lh-1">
                            <div class="dropdown">
                                <a class="dropdown-toggle text-muted" href="#" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Últimos 7 dias</a>
                                <div class="dropdown-menu dropdown-menu-end">
                                    <a class="dropdown-item active" href="#">Últimos 7 dias</a>
                                    <a class="dropdown-item" href="#">Últimos 30 dias</a>
                                    <a class="dropdown-item" href="#">Últimos 3 meses</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="h1 mb-3" id="total-investido">R$ 0,00</div>
                    <div class="d-flex mb-2">
                        <div>Taxa de crescimento</div>
                        <div class="ms-auto">
                            <span class="text-green d-inline-flex align-items-center lh-1" id="crescimento-rate">
                                0%
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon ms-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M3 17l6 -6l4 4l8 -8"/>
                                    <path d="M14 7l7 0l0 7"/>
                                </svg>
                            </span>
                        </div>
                    </div>
                    <div class="progress progress-sm">
                        <div class="progress-bar bg-primary" style="width: 0%" role="progressbar" id="progress-investido"></div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-sm-6 col-lg-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="subheader">Valor Atual</div>
                        <div class="ms-auto lh-1">
                            <div class="dropdown">
                                <a class="dropdown-toggle text-muted" href="#" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Tempo real</a>
                                <div class="dropdown-menu dropdown-menu-end">
                                    <a class="dropdown-item active" href="#">Tempo real</a>
                                    <a class="dropdown-item" href="#">Última hora</a>
                                    <a class="dropdown-item" href="#">Último dia</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="h1 mb-3" id="valor-atual">R$ 0,00</div>
                    <div class="d-flex mb-2">
                        <div>Lucro/Prejuízo</div>
                        <div class="ms-auto">
                            <span class="text-green d-inline-flex align-items-center lh-1" id="lucro-prejuizo">
                                R$ 0,00 (0%)
                            </span>
                        </div>
                    </div>
                    <div class="progress progress-sm">
                        <div class="progress-bar bg-success" style="width: 0%" role="progressbar" id="progress-lucro"></div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-sm-6 col-lg-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="subheader">Investimentos Ativos</div>
                    </div>
                    <div class="h1 mb-3" id="investimentos-ativos">0</div>
                    <div class="d-flex mb-2">
                        <div>Criptomoedas diferentes</div>
                        <div class="ms-auto">
                            <span class="text-blue d-inline-flex align-items-center lh-1" id="cripto-count">
                                0 moedas
                            </span>
                        </div>
                    </div>
                    <div class="progress progress-sm">
                        <div class="progress-bar bg-info" style="width: 0%" role="progressbar" id="progress-diversificacao"></div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-sm-6 col-lg-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="subheader">Performance Diária</div>
                    </div>
                    <div class="h1 mb-3" id="performance-diaria">0%</div>
                    <div class="d-flex mb-2">
                        <div>Variação 24h</div>
                        <div class="ms-auto">
                            <span class="text-green d-inline-flex align-items-center lh-1" id="variacao-24h">
                                0%
                            </span>
                        </div>
                    </div>
                    <div class="progress progress-sm">
                        <div class="progress-bar bg-warning" style="width: 50%" role="progressbar" id="progress-performance"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts and Data -->
    <div class="row row-deck row-cards">
        <!-- Portfolio Allocation -->
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Alocação do Portfólio</h3>
                    <div class="card-actions">
                        <a href="#" class="btn btn-outline-primary btn-sm" onclick="refreshPortfolioChart()">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M20 11a8.1 8.1 0 0 0 -15.5 -2m-.5 -4v4h4"/>
                                <path d="M4 13a8.1 8.1 0 0 0 15.5 2m.5 4v-4h-4"/>
                            </svg>
                            Atualizar
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div id="chart-portfolio" style="height: 300px;"></div>
                </div>
            </div>
        </div>
        
        <!-- Top Cryptocurrencies -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Top Criptomoedas</h3>
                </div>
                <div class="card-body card-body-scrollable card-body-scrollable-shadow">
                    <div class="divide-y" id="top-cryptos">
                        <div class="d-flex justify-content-center py-4">
                            <div class="spinner-border text-blue" role="status"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Investments and Performance -->
    <div class="row row-deck row-cards">
        <!-- Recent Investments -->
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Investimentos Recentes</h3>
                    <div class="card-actions">
                        <a href="{{ route('investimentos.index') }}" class="btn btn-outline-primary btn-sm">
                            Ver todos
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table card-table table-vcenter">
                            <thead>
                                <tr>
                                    <th>Moeda</th>
                                    <th>Valor</th>
                                    <th>Data</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody id="recent-investments">
                                <tr>
                                    <td colspan="4" class="text-center py-4">
                                        <div class="spinner-border text-blue" role="status"></div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Performance Chart -->
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Performance (Últimos 7 dias)</h3>
                    <div class="card-actions">
                        <div class="btn-group btn-group-sm" role="group">
                            <input type="radio" class="btn-check" name="chart-period" id="period-7d" autocomplete="off" checked>
                            <label class="btn btn-outline-primary" for="period-7d">7D</label>
                            
                            <input type="radio" class="btn-check" name="chart-period" id="period-30d" autocomplete="off">
                            <label class="btn btn-outline-primary" for="period-30d">30D</label>
                            
                            <input type="radio" class="btn-check" name="chart-period" id="period-90d" autocomplete="off">
                            <label class="btn btn-outline-primary" for="period-90d">90D</label>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div id="chart-performance" style="height: 200px;"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row row-deck row-cards">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Ações Rápidas</h3>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6 col-lg-3">
                            <a href="{{ route('investimentos.create') }}" class="btn btn-outline-primary w-100 h-100 d-flex flex-column align-items-center justify-content-center py-3">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-lg mb-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M12 5l0 14"/>
                                    <path d="M5 12l14 0"/>
                                </svg>
                                <strong>Novo Investimento</strong>
                                <small class="text-muted">Registrar uma nova aplicação</small>
                            </a>
                        </div>
                        
                        <div class="col-md-6 col-lg-3">
                            <a href="{{ route('cotacoes.index') }}" class="btn btn-outline-success w-100 h-100 d-flex flex-column align-items-center justify-content-center py-3">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-lg mb-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M16.7 8a3 3 0 0 0 -2.7 -2h-4a3 3 0 0 0 0 6h4a3 3 0 0 1 0 6h-4a3 3 0 0 1 -2.7 -2"/>
                                    <path d="M12 3v3m0 12v3"/>
                                </svg>
                                <strong>Ver Cotações</strong>
                                <small class="text-muted">Preços em tempo real</small>
                            </a>
                        </div>
                        
                        <div class="col-md-6 col-lg-3">
                            <a href="{{ route('investimentos.estatisticas') }}" class="btn btn-outline-info w-100 h-100 d-flex flex-column align-items-center justify-content-center py-3">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-lg mb-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M3 12l6 6l4 -4l8 -8"/>
                                </svg>
                                <strong>Relatórios</strong>
                                <small class="text-muted">Análises e estatísticas</small>
                            </a>
                        </div>
                        
                        <div class="col-md-6 col-lg-3">
                            <a href="#" class="btn btn-outline-warning w-100 h-100 d-flex flex-column align-items-center justify-content-center py-3" onclick="exportPortfolio()">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-lg mb-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M14 3v4a1 1 0 0 0 1 1h4"/>
                                    <path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z"/>
                                    <path d="M9 15l2 2l4 -4"/>
                                </svg>
                                <strong>Exportar</strong>
                                <small class="text-muted">Download dos dados</small>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
<link href="{{ asset('css/chart.min.css') }}" rel="stylesheet">
@endpush

@push('scripts')
<script src="{{ asset('js/libs/apexcharts.min.js') }}"></script>
<script src="{{ asset('js/dashboard.js') }}"></script>
@endpush