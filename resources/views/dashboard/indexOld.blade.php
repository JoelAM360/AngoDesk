@extends('layouts.layout')

@section('title', 'Dashboard')

@section('content')
<style>
/* Adicione estes estilos ao seu arquivo CSS principal ou inclua em um bloco <style> no layout */

/* Cards de estatísticas */
.stats-card {
    background-color: #fff;
    border-radius: 10px;
    padding: 20px;
    margin-bottom: 20px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    position: relative;
    display: flex;
    flex-direction: column;
    overflow: hidden;
}

.stats-card .stats-icon {
    position: absolute;
    top: -15px;
    right: -15px;
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0.2;
    font-size: 24px;
    color: white;
}

.stats-info {
    position: relative;
    z-index: 1;
}

.stats-card h6 {
    color: #6c757d;
    font-size: 0.9rem;
    margin-bottom: 10px;
}

.stats-card h2 {
    color: #212529;
    font-size: 1.8rem;
    font-weight: 600;
    margin-bottom: 15px;
}

.stats-progress {
    margin-top: auto;
}

.stats-progress .progress {
    height: 6px;
    margin-bottom: 5px;
    background-color: rgba(0, 0, 0, 0.05);
}

.stats-progress small {
    color: #6c757d;
    font-size: 0.75rem;
}

/* Containers de tabelas e gráficos */
.table-container, .chart-container {
    background-color: #fff;
    border-radius: 10px;
    padding: 20px;
    margin-bottom: 20px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
}

.table-container .table {
    margin-bottom: 0;
}

.table-container .table th {
    border-top: none;
    font-weight: 600;
    color: #495057;
}

.chart-container {
    min-height: 350px;
}

.chart-container h5 {
    color: #495057;
    margin-bottom: 20px;
    font-size: 1.1rem;
}

/* Ações rápidas */
.quick-actions {
    margin-bottom: 1.5rem;
}

.quick-actions .btn {
    margin-right: 0.5rem;
    margin-bottom: 0.5rem;
}

/* Cards */
.card {
    border: none;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    margin-bottom: 20px;
}

.card-header {
    background-color: transparent;
    border-bottom: 1px solid rgba(0, 0, 0, 0.05);
    padding: 15px 20px;
}

.card-body {
    padding: 20px;
}

.card-title {
    color: #495057;
    font-size: 1.1rem;
}

/* Botões de acção nas tabelas */
.btn-group .btn-sm {
    padding: 0.25rem 0.5rem;
    font-size: 0.75rem;
}

/* Responsividade */
@media (max-width: 767.98px) {
    .stats-card h2 {
        font-size: 1.5rem;
    }
    
    .chart-container {
        min-height: 300px;
    }
}
</style>
    <!-- Action Buttons -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-end">
                <a href="{{ route('licencas.create') }}" class="btn btn-success me-2">
                    <i class="fas fa-plus-circle me-1"></i> Nova Licença
                </a>
                <a href="{{ route('licencas.empresas') }}" class="btn btn-info me-2">
                    <i class="fas fa-building me-1"></i> Gerenciar Empresas
                </a>
                <div class="dropdown">
                    <button class="btn btn-primary dropdown-toggle" type="button" id="quickActions" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-bolt me-1"></i> Ações Rápidas
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="quickActions">
                        <li><a class="dropdown-item" href="{{ route('licencas.create') }}">Nova Licença</a></li>
                        <li><a class="dropdown-item" href="{{ route('licencas.create') }}?new_empresa=1">Nova Empresa</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="{{ route('licencas.index') }}">Listar Licenças</a></li>
                        <li><a class="dropdown-item" href="{{ route('licencas.empresas') }}">Listar Empresas</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row">
        <div class="col-md-3">
            <div class="stats-card">
                <div class="stats-icon bg-primary">
                    <i class="fas fa-key"></i>
                </div>
                <div class="stats-info">
                    <h6>Licenças Diárias</h6>
                    <h2 id="licencas-count">265</h2>
                </div>
                <div class="stats-progress">
                    <div class="progress">
                        <div class="progress-bar bg-primary" role="progressbar" style="width: 70%" aria-valuenow="70" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <small>+12% desde ontem</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <div class="stats-icon bg-success">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div class="stats-info">
                    <h6>Vendas do Mês</h6>
                    <h2 id="vendas-count">4.578.000 AOA</h2>
                </div>
                <div class="stats-progress">
                    <div class="progress">
                        <div class="progress-bar bg-success" role="progressbar" style="width: 85%" aria-valuenow="85" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <small>+8% desde o mês passado</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <div class="stats-icon bg-warning">
                    <i class="fas fa-user-check"></i>
                </div>
                <div class="stats-info">
                    <h6>Usuários Ativos</h6>
                    <h2 id="usuarios-ativos-count">128</h2>
                </div>
                <div class="stats-progress">
                    <div class="progress">
                        <div class="progress-bar bg-warning" role="progressbar" style="width: 60%" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <small>+5% desde a semana passada</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <div class="stats-icon bg-info">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stats-info">
                    <h6>Usuários do Sistema</h6>
                    <h2 id="usuarios-count">156</h2>
                </div>
                <div class="stats-progress">
                    <div class="progress">
                        <div class="progress-bar bg-info" role="progressbar" style="width: 50%" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <small>Total de usuários registrados</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Access and Summary -->
    <div class="row mt-4">
        <div class="col-md-12">
            <!-- Table -->
            <div class="table-container">
                <div class="d-flex justify-content-between align-items-center mb-4 p-3">
                    <h5 class="mb-0">Licenças Recentes</h5>
                    <div class="export-buttons">
                        <a href="{{ route('licencas.index') }}" class="btn btn-sm btn-outline-primary">
                            Ver Todas <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Nome da Empresa</th>
                                <th>Parceiro</th>
                                <th>ID</th>
                                <th>Módulo</th>
                                <th>Data</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody id="licenses-table">
                            <!-- Preenchido via JavaScript ou loop PHP -->
                            <tr>
                                <td>Empresa ABC</td>
                                <td>APTO</td>
                                <td>10023</td>
                                <td>Todos</td>
                                <td>15/03/2025</td>
                                <td>
                                    <div class="btn-group">
                                        <a href="#" class="btn btn-sm btn-primary"><i class="fas fa-eye"></i></a>
                                        <a href="#" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>Empresa XYZ</td>
                                <td>APTO</td>
                                <td>10022</td>
                                <td>Faturação</td>
                                <td>14/03/2025</td>
                                <td>
                                    <div class="btn-group">
                                        <a href="#" class="btn btn-sm btn-primary"><i class="fas fa-eye"></i></a>
                                        <a href="#" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>TechSoft Lda</td>
                                <td>APTO</td>
                                <td>10021</td>
                                <td>POS</td>
                                <td>14/03/2025</td>
                                <td>
                                    <div class="btn-group">
                                        <a href="#" class="btn btn-sm btn-primary"><i class="fas fa-eye"></i></a>
                                        <a href="#" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    <!-- Charts -->
    <div class="row mt-4">
        <div class="col-md-6">
            <div class="chart-container">
                <h5 class="mb-4">Módulos mais vendidos</h5>
                <canvas id="modulesChart"></canvas>
            </div>
        </div>
        <div class="col-md-6">
            <div class="chart-container">
                    <h5 >Localização</h5>
                    <canvas id="locationChart" class=""></canvas>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Status Chart
        const statusCtx = document.getElementById('statusChart').getContext('2d');
        const statusChart = new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: ['Ativas', 'Bloqueadas', 'Expiradas'],
                datasets: [{
                    data: [65, 15, 20],
                    backgroundColor: ['#28a745', '#ffc107', '#dc3545'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                cutout: '70%'
            }
        });

           });
</script>
@endsection
