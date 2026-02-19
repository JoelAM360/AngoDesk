@extends('layouts.layout')

@section('title', 'Relatórios de Parceiros e Técnicos')

@section('page-title', 'Relatórios de Parceiros e Técnicos')

@section('content')
    <style>
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
        }

        .card-body {
            padding: 20px;
        }

        .chart-container {
            position: relative;
            margin: auto;
            height: 300px;
        }

        .refresh-btn {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .refresh-btn i {
            font-size: 16px;
        }

        .btn-sm.btn-primary {
            padding: 0.25rem 0.5rem;
            font-size: 0.75rem;
        }

        .export-options {
            display: flex;
            gap: 10px;
        }

        .export-options .btn {
            display: flex;
            align-items: center;
        }

        .export-options .btn i {
            margin-right: 5px;
        }
    </style>

    <div id="relatorios" class="content-section active">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Relatórios do Parceiro/Técnico</h2>
            <div class="d-flex gap-2">
                <div class="dropdown">
                    <button class="btn btn-outline-primary dropdown-toggle" type="button" id="exportDropdown"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-file-export me-1"></i> Exportar
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="exportDropdown">
                        <li><a class="dropdown-item" href="#" onclick="exportAllReports('pdf')"><i
                                    class="fas fa-file-pdf me-2"></i> Exportar Todos (PDF)</a></li>
                        <li><a class="dropdown-item" href="#" onclick="exportAllReports('excel')"><i
                                    class="fas fa-file-excel me-2"></i> Exportar Todos (Excel)</a></li>
                    </ul>
                </div>
                <button class="btn btn-light refresh-btn" onclick="refreshReports(this)">
                    <i class="fas fa-sync-alt"></i>
                </button>
            </div>
        </div>

        <div class="row mt-4">
            <!-- Licenças Emitidas por Parceiro -->
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="mb-0">Licenças Emitidas por Parceiro</h5>
                            <div class="export-options">
                                <button class="btn btn-sm btn-outline-success" onclick="exportToPDF('partner_licenses')">
                                    <i class="fas fa-file-pdf"></i> PDF
                                </button>
                                <button class="btn btn-sm btn-primary" onclick="viewReportDetails('partner_licenses')">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                        <div class="chart-container">
                            <canvas id="locationChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>


            <!-- Licenças Emitidas por Técnico -->
            @if (auth()->user()->level == 1)
            <div class="col-md-6 mb-4 d-none">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="mb-0">Licenças Emitidas por Técnico</h5>
                            <div class="export-options">
                                <button class="btn btn-sm btn-outline-success" onclick="exportToPDF('technician_licenses')">
                                    <i class="fas fa-file-pdf"></i> PDF
                                </button>
                                <button class="btn btn-sm btn-primary" onclick="viewReportDetails('technician_licenses')">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                        <div class="chart-container">
                            <canvas id="technicianLicensesChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- Tipo de Licenças por Parceiro -->
            <div class="col-md-6 mb-4 d-none">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="mb-0">Tipo de Licenças por Parceiro</h5>
                            <div class="export-options">
                                <button class="btn btn-sm btn-outline-success"
                                    onclick="exportToPDF('partner_license_types')">
                                    <i class="fas fa-file-pdf"></i> PDF
                                </button>
                                <button class="btn btn-sm btn-primary" onclick="viewReportDetails('partner_license_types')">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                        <div class="chart-container">
                            <canvas id="partnerLicenseTypesChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>


        <!-- NOVO: Módulos Mais Vendidos -->
                <div class="col-md-6 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="mb-0">Módulos Mais Vendidos </h5>
                                <div class="export-options">
                                    <button class="btn btn-sm btn-outline-success" onclick="exportToPDF('top_modules')">
                                        <i class="fas fa-file-pdf"></i> PDF
                                    </button>
                                    <button class="btn btn-sm btn-primary" onclick="viewReportDetails('top_modules')">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="chart-container">
                                <canvas id="modulesChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabela de Desempenho dos Técnicos -->
            @if (auth()->user()->level == 1)
                <div class="card mt-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="mb-0">Desempenho dos Técnicos</h5>
                            <div class="export-options">
                                <button class="btn btn-sm btn-outline-success"
                                    onclick="exportTableToPDF('technician_performance_table')">
                                    <i class="fas fa-file-pdf"></i> PDF
                                </button>
                                <button class="btn btn-sm btn-outline-primary"
                                    onclick="exportTableToExcel('technician_performance_table')">
                                    <i class="fas fa-file-excel"></i> Excel
                                </button>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover" id="technicianPerformanceTable">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Técnico</th>
                                        <th>Parceiro</th>
                                        <th>Total de Licenças</th>
                                        <th>Licenças Ativas</th>
                                        <th>Licenças Expiradas</th>
                                        <th>Clientes Ativos</th>
                                        <th>Data da Última Atividade</th>
                                    </tr>
                                </thead>
                                <tbody id="technicianPerformanceData">
                                    @foreach($technicians as $technician)
                                        <tr>
                                            <td>{{ $technician->id }}</td>
                                            <td>{{ $technician->nome }}</td>
                                            <td>{{ $technician->partner_nome ?? 'N/A' }}</td>
                                            <td>{{ $technician->total_licenses }}</td>
                                            <td>{{ $technician->active_licenses }}</td>
                                            <td>{{ $technician->expired_licenses }}</td>
                                            <td>{{ $technician->active_clients }}</td>
                                            <td>{{ $technician->last_activity_date ?? 'N/A' }}</td>
                                        </tr>
                                    @endforeach
                                    @if(count($technicians) == 0)
                                        <tr>
                                            <td colspan="8" class="text-center">Nenhum dado encontrado</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endif


            <!-- NOVO: Licenças Emitidas no Mês Atual -->
            <div class="card mt-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0">Licenças Emitidas no Mês Atual</h5>
                        <div class="export-options">
                            <button class="btn btn-sm btn-outline-success" onclick="exportCurrentMonthLicenses('pdf')">
                                <i class="fas fa-file-pdf"></i> PDF
                            </button>
                            <button class="btn btn-sm btn-outline-primary" onclick="exportCurrentMonthLicenses('excel')">
                                <i class="fas fa-file-excel"></i> Excel
                            </button>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover" id="currentMonthLicensesTable">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Parceiro</th>
                                    <th>Técnico</th>
                                    <th>Cliente</th>
                                    <th>Módulo</th>
                                    <th>Tipo de Licença</th>
                                    <th>Data de Registro</th>
                                    <th>Data de Expiração</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($currentMonthLicenses as $license)
                                    <tr>
                                        <td>{{ $license->id }}</td>
                                        <td>{{ $license->partner_name ?? 'N/A' }}</td>
                                        <td>{{ $license->technician_name ?? 'N/A' }}</td>
                                        <td>{{ $license->client_name ?? 'N/A' }}</td>
                                        <td>{{ $license->modulo ?? 'N/A' }}</td>
                                        <td>{{ $license->tipo_licenca ?? 'N/A' }}</td>
                                        <td>{{ $license->data_renovacao }}</td>
                                        <td>{{ $license->data_renovacao }}</td>
                                        <td>
                                            <span class="badge bg-{{ $license->estado == 'Activo' ? 'success' : ($license->estado == 'Expirado' ? 'danger' : ($license->estado == 'Suspensa' || $license->estado == 'Bloqueado' ? 'warning' : 'info')) }}">
                                                {{ $license->estado }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                                @if(count($currentMonthLicenses) == 0)
                                    <tr>
                                        <td colspan="9" class="text-center">Nenhuma licença emitida no mês atual</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal para Detalhes do Relatório -->
        <div class="modal fade" id="reportDetailsModal" tabindex="-1" aria-labelledby="reportDetailsModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="reportDetailsModalLabel">Detalhes do Relatório</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="report-filters mb-4">
                            <h6>Filtros</h6>
                            <form id="reportFiltersForm">
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label for="start_date" class="form-label">Data Inicial</label>
                                        <input type="date" class="form-control" id="start_date" name="start_date">
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label for="end_date" class="form-label">Data Final</label>
                                        <input type="date" class="form-control" id="end_date" name="end_date">
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label for="filter_type" class="form-label">Filtro</label>
                                        <select class="form-select" id="filter_type" name="filter_type">
                                            <option value="all">Todos</option>
                                            <option value="partner">Por Parceiro</option>
                                            <option value="technician">Por Técnico</option>
                                            <option value="module">Por Módulo</option>
                                            <option value="region">Por Região</option>
                                        </select>
                                    </div>
                                </div>
                            </form>
                            <div class="d-flex justify-content-end">
                                <button type="button" class="btn btn-primary" onclick="applyReportFilters()">
                                    <i class="fas fa-filter me-1"></i> Aplicar Filtros
                                </button>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-striped" id="reportDetailsTable">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Parceiro</th>
                                        <th>Técnico</th>
                                        <th>Cliente</th>
                                        <th>Módulo</th>
                                        <th>Data</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Dados do relatório serão carregados aqui dinamicamente -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-success" onclick="exportModalReport()">
                            <i class="fas fa-file-export me-1"></i> Exportar
                        </button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                    </div>
                </div>
            </div>
        </div>
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>


    <script>
        // Scripts para a página de relatórios
        let reportCharts = {};
        let currentReportType = '';

        document.addEventListener('DOMContentLoaded', function () {
            initializeCharts();
        });

        function initializeCharts() {
            createPartnerLicensesChart();
            createModulesChart(); // Nova função
            createLocationChart(); //Nova função

           // createPartnerPerformanceChart();
           // createTechniciansByRegionChart();
            //createTechnicianLicensesChart();
            createTechnicianActivitiesChart();
            loadPerformanceReportData(); // Nova função

            createPartnerLicenseTypesChart();
        }

        function createPartnerLicenseTypesChart() {
            alert("Teste")
                // Referência ao elemento canvas do gráfico
                const ctx = document.getElementById('partnerLicenseTypesChart');

                console.log(ctx)
                // Verificar se o elemento existe
                if (!ctx) {
                    console.error('Elemento do gráfico partnerLicenseTypesChart não encontrado!');
                    return;
                }

                // Mostrar indicador de carregamento se necessário
                if (document.getElementById('loadingIndicator')) {
                    document.getElementById('loadingIndicator').style.display = 'block';
                }

                // Obter token CSRF para requisições POST (se necessário)
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

                // Fazer a requisição para a API
                fetch('/api/partner-license-types', {
                    method: 'GET',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    credentials: 'same-origin' // Importante para cookies de sessão
                })
                    .then(response => {
                        if (!response.ok) {
                            throw new Error(`Erro na requisição: ${response.status}`);
                        }
                        return response.json();
                    })
                    .then(data => {
                        // Esconder indicador de carregamento
                        if (document.getElementById('loadingIndicator')) {
                            document.getElementById('loadingIndicator').style.display = 'none';
                        }

                        // Verificar se há dados
                        if (!data.labels || !data.datasets || data.datasets.length === 0) {
                            ctx.parentElement.innerHTML = '<div class="text-center p-3">Não há dados para exibir.</div>';
                            return;
                        }

                        // Criar o gráfico
                        const myChart = new Chart(ctx, {
                            type: 'bar',
                            data: {
                                labels: data.labels,
                                datasets: data.datasets
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                plugins: {
                                    legend: {
                                        position: 'top',
                                        labels: {
                                            font: {
                                                size: 12
                                            }
                                        }
                                    },
                                    title: {
                                        display: true,
                                        text: 'Tipos de Licenças por Parceiro',
                                        font: {
                                            size: 16
                                        }
                                    },
                                    tooltip: {
                                        callbacks: {
                                            label: function (context) {
                                                return `${context.dataset.label}: ${context.raw} licenças`;
                                            }
                                        }
                                    }
                                },
                                scales: {
                                    x: {
                                        title: {
                                            display: true,
                                            text: 'Tipos de Licença'
                                        },
                                        ticks: {
                                            maxRotation: 45,
                                            minRotation: 45
                                        }
                                    },
                                    y: {
                                        beginAtZero: true,
                                        title: {
                                            display: true,
                                            text: 'Quantidade de Licenças'
                                        },
                                        ticks: {
                                            precision: 0 // Apenas números inteiros
                                        }
                                    }
                                },
                                interaction: {
                                    intersect: false,
                                    mode: 'index'
                                }
                            }
                        });

                        // Armazenar referência ao gráfico para possível destruição posterior
                        if (!window.dashboardCharts) {
                            window.dashboardCharts = {};
                        }
                        window.dashboardCharts.partnerLicenseTypes = myChart;
                    })
                    .catch(error => {
                        console.error('Erro ao carregar dados do gráfico:', error);

                        // Esconder indicador de carregamento
                        if (document.getElementById('loadingIndicator')) {
                            document.getElementById('loadingIndicator').style.display = 'none';
                        }

                        // Mostrar mensagem de erro
                        ctx.parentElement.innerHTML = `
            <div class="alert alert-danger text-center p-3">
                Erro ao carregar o gráfico. Por favor, tente novamente mais tarde.
            </div>
        `;
                    });
            }

        // Licenças Emitidas por Parceiro
        function createPartnerLicensesChart() {
            const ctx = document.getElementById('partnerLicensesChart');
            if (!ctx) return;

            fetch('/api/reports/partner-licenses/' +{{ auth()->user()->id}})
                .then(response => response.json())
                .then(data => {
                    reportCharts.partner_licenses = new Chart(ctx.getContext('2d'), {
                        type: 'bar',
                        data: {
                            labels: data.labels,
                            datasets: [{
                                label: 'Licenças Emitidas',
                                data: data.values,
                                backgroundColor: '#4e73df',
                                borderColor: '#4e73df',
                                borderWidth: 1
                            }]
                        },
                        options: {
                            maintainAspectRatio: false,
                            scales: {
                                x: {
                                    stacked: false
                                },
                                y: {
                                    stacked: false,
                                    beginAtZero: true,
                                    title: {
                                        display: true,
                                        text: 'Quantidade de Licenças'
                                    }
                                }
                            }
                        }
                    });
                })
                .catch(error => {
                    console.error('Erro ao carregar dados de tipos de licença por parceiro:', error);
                    showToast('Erro ao carregar dados do gráfico de tipos de licença por parceiro');
                });
        }

        // Histórico de Atividades por Técnico
        function createTechnicianActivitiesChart() {
            const ctx = document.getElementById('technicianActivitiesChart');
            if (!ctx) return;

            fetch('/api/reports/technician-activities')
                .then(response => response.json())
                .then(data => {
                    reportCharts.technician_activities = new Chart(ctx.getContext('2d'), {
                        type: 'bar',
                        data: {
                            labels: data.labels,
                            datasets: data.datasets
                        },
                        options: {
                            maintainAspectRatio: false,
                            scales: {
                                x: {
                                    stacked: true
                                },
                                y: {
                                    stacked: true,
                                    beginAtZero: true,
                                    title: {
                                        display: true,
                                        text: 'Quantidade de Atividades'
                                    }
                                }
                            }
                        }
                    });
                })
                .catch(error => {
                    console.error('Erro ao carregar dados de atividades de técnicos:', error);
                    showToast('Erro ao carregar dados do gráfico de atividades de técnicos');
                });
        }

            // Gráfico de Localização
            function createLocationChart() {
                const ctx = document.getElementById('locationChart');
                if (!ctx) return;

                // Preparar dados de localização do banco de dados
                const locationLabels = [
                    @foreach($chartsData['localizacoes'] as $local)
                        "{{ $local['label'] }}",
                    @endforeach
                    ];

                const locationData = [
                    @foreach($chartsData['localizacoes'] as $local)
                        {{ $local['value'] }},
                    @endforeach
                    ];

                new Chart(ctx.getContext('2d'), {
                    type: 'doughnut',
                    data: {
                        labels: locationLabels,
                        datasets: [{
                            data: locationData,
                            backgroundColor: [
                                '#4e73df',
                                '#1cc88a',
                                '#36b9cc',
                                '#f6c23e',
                                '#858796'
                            ],
                        }]
                    },
                    options: {
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'right'
                            }
                        }
                    }
                });
            }

        // Gráfico de Módulos
            function createModulesChart() {
                const ctx = document.getElementById('modulesChart');
                if (!ctx) return;

                // Preparar dados dos módulos do banco de dados
                const moduleLabels = [
                    @foreach($chartsData['modulos'] as $modulo)
                        "{{ $modulo['label'] }}",
                    @endforeach
                    ];

                const moduleData = [
                    @foreach($chartsData['modulos'] as $modulo)
                        {{ $modulo['value'] }},
                    @endforeach
                    ];

                new Chart(ctx.getContext('2d'), {
                    type: 'bar',
                    data: {
                        labels: moduleLabels,
                        datasets: [{
                            label: 'Vendas por Módulo',
                            data: moduleData,
                            backgroundColor: [
                                '#4e73df',
                                '#1cc88a',
                                '#36b9cc',
                                '#f6c23e',
                                '#e74a3b',
                                '#858796'
                            ],
                        }]
                    },
                    options: {
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true
                            }
                        },
                        plugins: {
                            legend: {
                                display: false
                            }
                        }
                    }
                });
            }
        // NOVO: Carregar dados para o relatório de desempenho detalhado
        function loadPerformanceReportData() {
            const tbody = document.getElementById('performanceReportData');
            if (!tbody) return;

            fetch('/api/reports/performance-report')
                .then(response => response.json())
                .then(response => {
                    const data = response.data;
                    tbody.innerHTML = '';

                    if (data.length === 0) {
                        tbody.innerHTML = '<tr><td colspan="9" class="text-center">Nenhum dado encontrado</td></tr>';
                        return;
                    }

                    data.forEach(item => {
                        tbody.innerHTML += `
                            <tr>
                                <td>${item.partner_name || 'N/A'}</td>
                                <td>${item.technician_name || 'N/A'}</td>
                                <td>${item.modulo || 'N/A'}</td>
                                <td>${item.total_licenses}</td>
                                <td>${item.total_clients}</td>
                                <td>${item.active_licenses}</td>
                                <td>${item.expired_licenses}</td>
                                <td>${item.new_licenses}</td>
                                <td>${item.renewed_licenses}</td>
                            </tr>
                        `;
                    });
                })
                .catch(error => {
                    console.error('Erro ao carregar dados do relatório de desempenho:', error);
                    tbody.innerHTML = '<tr><td colspan="9" class="text-center text-danger">Erro ao carregar dados</td></tr>';
                    showToast('Erro ao carregar dados do relatório de desempenho');
                });
        }

        // Função para atualizar os relatórios
        function refreshReports(button) {
            // Adicionar animação de rotação ao botão
            button.classList.add('rotating');

            // Destruir gráficos existentes
            Object.values(reportCharts).forEach(chart => {
                if (chart) chart.destroy();
            });

            // Reinicializar todos os gráficos com dados atualizados
            initializeCharts();

            // Atualizar tabela de técnicos
            fetch('/api/reports/technician-performance')
                .then(response => response.json())
                .then(data => {
                    const tbody = document.getElementById('technicianPerformanceData');
                    tbody.innerHTML = '';

                    data.forEach(technician => {
                        tbody.innerHTML += `
                        <tr>
                            <td>${technician.id}</td>
                            <td>${technician.nome}</td>
                            <td>${technician.partner_nome || 'N/A'}</td>
                            <td>${technician.total_licenses}</td>
                            <td>${technician.active_licenses}</td>
                            <td>${technician.expired_licenses}</td>
                            <td>${technician.active_clients}</td>
                            <td>${technician.last_activity_date || 'N/A'}</td>
                        </tr>
                    `;
                    });
                })
                .catch(error => {
                    console.error('Erro ao atualizar tabela de técnicos:', error);
                    showToast('Erro ao atualizar tabela de técnicos');
                });

            // Atualizar tabela de licenças do mês atual
            fetch('/api/reports/current-month-licenses')
                .then(response => response.json())
                .then(response => {
                    const tbody = document.querySelector('#currentMonthLicensesTable tbody');
                    if (!tbody) return;

                    const data = response.data;
                    tbody.innerHTML = '';

                    if (data.length === 0) {
                        tbody.innerHTML = '<tr><td colspan="9" class="text-center">Nenhuma licença emitida no mês atual</td></tr>';
                        return;
                    }

                    data.forEach(license => {
                        const statusClass = {
                            'Activo': 'success',
                            'Suspensa': 'warning',
                            'Bloqueado': 'warning',
                            'Expirado': 'danger',
                            'Teste': 'info'
                        }[license.estado] || 'secondary';

                        tbody.innerHTML += `
                        <tr>
                            <td>${license.id}</td>
                            <td>${license.partner_name || 'N/A'}</td>
                            <td>${license.technician_name || 'N/A'}</td>
                            <td>${license.client_name || 'N/A'}</td>
                            <td>${license.modulo || 'N/A'}</td>
                            <td>${license.tipo_licenca || 'N/A'}</td>
                            <td>${license.data_renovacao}</td>
                            <td>${license.data_renovacao}</td>
                            <td><span class="badge bg-${statusClass}">${license.estado || 'N/A'}</span></td>
                        </tr>
                        `;
                    });
                })
                .catch(error => {
                    console.error('Erro ao atualizar tabela de licenças do mês atual:', error);
                    showToast('Erro ao atualizar tabela de licenças do mês atual');
                });

            // Remover animação de rotação após um tempo
            setTimeout(() => {
                button.classList.remove('rotating');
                showToast('Relatórios atualizados com sucesso!');
            }, 1000);
        }

        // Função para visualizar detalhes do relatório
        function viewReportDetails(reportType) {
            currentReportType = reportType;

            // Configurar título do modal
            const modalTitles = {
                'partner_licenses': 'Detalhes: Licenças Emitidas por Parceiro',
                'partner_performance': 'Detalhes: Desempenho dos Parceiros',
                'technicians_region': 'Detalhes: Técnicos por Região',
                'technician_licenses': 'Detalhes: Licenças Emitidas por Técnico',
                'partner_license_types': 'Detalhes: Tipo de Licenças por Parceiro',
                'technician_activities': 'Detalhes: Histórico de Atividades por Técnico',
                'top_modules': 'Detalhes: Módulos Mais Vendidos'
            };

            document.getElementById('reportDetailsModalLabel').textContent = modalTitles[reportType];

            // Limpar tabela
            const tableBody = document.getElementById('reportDetailsTable').querySelector('tbody');
            tableBody.innerHTML = '';

            // Limpar formulário de filtros
            document.getElementById('reportFiltersForm').reset();

            // Carregar dados para a tabela
            loadReportDetailsData(reportType);

            // Exibir modal
            const modal = new bootstrap.Modal(document.getElementById('reportDetailsModal'));
            modal.show();
        }

        // Carregar dados detalhados do relatório
        function loadReportDetailsData(reportType) {
            // Obter valores dos filtros
            const formData = new FormData(document.getElementById('reportFiltersForm'));
            const startDate = formData.get('start_date');
            const endDate = formData.get('end_date');
            const filterType = formData.get('filter_type');

            // Construir URL com parâmetros
            let url = `/api/reports/details/${reportType}`;
            const params = new URLSearchParams();
            if (startDate) params.append('start_date', startDate);
            if (endDate) params.append('end_date', endDate);
            if (filterType && filterType !== 'all') params.append('filter_type', filterType);

            if (params.toString()) {
                url += `?${params.toString()}`;
            }

            // Mostrar indicador de carregamento
            const tableBody = document.getElementById('reportDetailsTable').querySelector('tbody');
            tableBody.innerHTML = '<tr><td colspan="7" class="text-center">Carregando dados...</td></tr>';

            // Fazer requisição ao servidor
            fetch(url)
                .then(response => response.json())
                .then(data => {
                    tableBody.innerHTML = '';

                    if (data.length === 0) {
                        tableBody.innerHTML = '<tr><td colspan="7" class="text-center">Nenhum dado encontrado</td></tr>';
                        return;
                    }

                    // Preencher tabela com dados reais
                    data.forEach(item => {
                        const statusClass = {
                            'Activo': 'success',
                            'Suspensa': 'warning',
                            'Bloqueado': 'warning',
                            'Expirado': 'danger',
                            'Teste': 'info'
                        }[item.status] || 'secondary';

                        tableBody.innerHTML += `
                        <tr>
                            <td>${item.id}</td>
                            <td>${item.partner_nome || 'N/A'}</td>
                            <td>${item.technician_nome || 'N/A'}</td>
                            <td>${item.client_nome || 'N/A'}</td>
                            <td>${item.modulo || 'N/A'}</td>
                            <td>${item.data_activacao || 'N/A'}</td>
                            <td><span class="badge bg-${statusClass}">${item.status || 'N/A'}</span></td>
                        </tr>
                    `;
                    });
                })
                .catch(error => {
                    console.error('Erro ao carregar detalhes do relatório:', error);
                    tableBody.innerHTML = '<tr><td colspan="7" class="text-center text-danger">Erro ao carregar dados</td></tr>';
                    showToast('Erro ao carregar detalhes do relatório');
                });
        }

        // Aplicar filtros ao relatório
        function applyReportFilters() {
            showToast('Aplicando filtros...');
            loadReportDetailsData(currentReportType);
        }

        // Exportar para PDF
        function exportToPDF(reportType) {
            showToast(`Iniciando exportação do relatório para PDF...`);

            const formData = new FormData(document.getElementById('reportFiltersForm'));
            const startDate = formData.get('start_date');
            const endDate = formData.get('end_date');

            let url = `/reports/export/${reportType}/pdf`;
            const params = new URLSearchParams();
            if (startDate) params.append('start_date', startDate);
            if (endDate) params.append('end_date', endDate);

            if (params.toString()) {
                url += `?${params.toString()}`;
            }

            window.location.href = url;
        }

        // Exportar todo o relatório
        function exportAllReports(format) {
            showToast(`Iniciando exportação de todos os relatórios para ${format.toUpperCase()}...`);
            window.location.href = `/reports/export-all/${format}`;
        }

        // Exportar relatório do modal
        function exportModalReport() {
            showToast('Exportando relatório detalhado...');

            const formData = new FormData(document.getElementById('reportFiltersForm'));
            const params = new URLSearchParams(formData);

            window.location.href = `/reports/export-detail/${currentReportType}?${params.toString()}`;
        }

        // Exportar tabela para PDF
        function exportTableToPDF(tableId) {
            showToast('Exportando tabela para PDF...');
            window.location.href = `/reports/export-table/${tableId}/pdf`;
        }

        // Exportar tabela para Excel
        function exportTableToExcel(tableId) {
            showToast('Exportando tabela para Excel...');
            window.location.href = `/reports/export-table/${tableId}/excel`;
        }

        // NOVO: Exportar relatório de desempenho detalhado
        function exportPerformanceReport(format) {
            showToast(`Iniciando exportação do relatório de desempenho para ${format.toUpperCase()}...`);

            const formData = new FormData(document.getElementById('reportFiltersForm') || new FormData());
            const params = new URLSearchParams(formData);

            window.location.href = `/reports/export-performance/${format}?${params.toString()}`;
        }

        // NOVO: Exportar relatório de licenças do mês atual
        function exportCurrentMonthLicenses(format) {
            showToast(`Iniciando exportação das licenças do mês atual para ${format.toUpperCase()}...`);
            window.location.href = `/reports/export-current-month-licenses/${format}`;
        }

        // Exibir toast de notificação
        function showToast(message) {
            // Verificar se já existe um toast container
            let toastContainer = document.querySelector('.toast-container');

            if (!toastContainer) {
                toastContainer = document.createElement('div');
                toastContainer.className = 'toast-container position-fixed bottom-0 end-0 p-3';
                document.body.appendChild(toastContainer);
            }

            // Criar o toast
            const toastId = 'toast-' + Date.now();
            const toastHTML = `
            <div id="${toastId}" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="toast-header">
                    <strong class="me-auto">Notificação</strong>
                    <small>Agora</small>
                    <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
                <div class="toast-body">
                    ${message}
                </div>
            </div>
        `;

            toastContainer.innerHTML += toastHTML;

            // Inicializar e exibir o toast
            const toastElement = document.getElementById(toastId);
            const toast = new bootstrap.Toast(toastElement, { delay: 3000 });
            toast.show();

            // Remover após fechar
            toastElement.addEventListener('hidden.bs.toast', function () {
                toastElement.remove();
            });
        }
    </script>
@endsection
                           