@extends('layouts.layout')

@section('title', 'Relatórios de Parceiros')

@section('page-title', 'Relatórios de Parceiros')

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

    <div id="relatorios-parcerias" class="content-section active">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Relatórios de Parceiros</h2>
            <div class="d-flex gap-2">
                <div class="dropdown">
                    <button class="btn btn-outline-primary dropdown-toggle" type="button" id="filterDropdown"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-filter me-1"></i> Período
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="filterDropdown">
                        <li><a class="dropdown-item" href="#" onclick="changePeriod('month')">Mês Atual</a></li>
                        <li><a class="dropdown-item" href="#" onclick="changePeriod('quarter')">Trimestre Atual</a>
                        </li>
                        <li><a class="dropdown-item" href="#" onclick="changePeriod('year')">Ano Atual</a></li>
                    </ul>
                </div>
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
            <!-- Receita por Parceria Chart -->
            <div class="col-md-6 mb-4 d-none">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="mb-0">Receita por Parceria</h5>
                            <div class="export-options">
                                <button class="btn btn-sm btn-outline-success" onclick="exportToPDF('partnership-revenue')">
                                    <i class="fas fa-file-pdf"></i> PDF
                                </button>
                                <button class="btn btn-sm btn-primary" onclick="viewReportDetails('partnership-revenue')">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                        <div class="chart-container">
                            <canvas id="partnershipRevenueChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Desempenho das Parcerias Chart -->
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="mb-0">Desempenho das Parcerias</h5>
                            <div class="export-options">
                                <button class="btn btn-sm btn-outline-success"
                                    onclick="exportToPDF('partnership-performance')">
                                    <i class="fas fa-file-pdf"></i> PDF
                                </button>
                                <button class="btn btn-sm btn-primary"
                                    onclick="viewReportDetails('partnership-performance')">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                        <div class="chart-container">
                            <canvas id="partnershipPerformanceChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Top 10 Parceiros Chart -->
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="mb-0">Top 10 Parceiros por Vendas</h5>
                            <div class="export-options">
                                <button class="btn btn-sm btn-outline-success" onclick="exportToPDF('top-partners')">
                                    <i class="fas fa-file-pdf"></i> PDF
                                </button>
                                <button class="btn btn-sm btn-primary" onclick="viewReportDetails('top-partners')">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                        <div class="chart-container">
                            <canvas id="topPartnersChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Crescimento por Parceiro Chart -->
            <div class="col-md-6 mb-4 d-none">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="mb-0">Crescimento por Parceiro</h5>
                            <div class="export-options">
                                <button class="btn btn-sm btn-outline-success" onclick="exportToPDF('partner-growth')">
                                    <i class="fas fa-file-pdf"></i> PDF
                                </button>
                                <button class="btn btn-sm btn-primary" onclick="viewReportDetails('partner-growth')">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                        <div class="chart-container">
                            <canvas id="partnerGrowthChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Relatório de Vendas por Parceiro -->
        <div class="row mt-4">
            <div class="col-md-12 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="mb-0">Relatório de Vendas por Parceiro</h5>
                            <div class="export-options">
                                <button class="btn btn-sm btn-outline-success" onclick="exportToPDF('partner-sales')">
                                    <i class="fas fa-file-pdf"></i> PDF
                                </button>
                                <button class="btn btn-sm btn-primary" onclick="viewReportDetails('partner-sales')">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table" id="partnerSalesTable">
                                <thead>
                                    <tr>
                                        <th>Parceiro</th>
                                        <th>Total de Vendas</th>
                                        <th>Nº de Licenças</th>
                                        <th>Crescimento</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td colspan="6" class="text-center">Carregando dados...</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <livewire:partner-vendas-report />

    </div>

    <!-- Modal para Detalhes do Relatório -->
    <div class="modal fade" id="reportDetailsModal" tabindex="-1" aria-labelledby="reportDetailsModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="reportDetailsModalLabel">Detalhes do Relatório</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="report-filters mb-4">
                        <h6>Filtros</h6>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="startDate" class="form-label">Data Inicial</label>
                                <input type="date" class="form-control" id="startDate">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="endDate" class="form-label">Data Final</label>
                                <input type="date" class="form-control" id="endDate">
                            </div>
                            <div class="col-md-4 mb-3 d-none">
                                <label for="filterModulo" class="form-label">Filtro Módulos</label>
                                <select class="form-select" name="filterModulo" id="filterModulo"
                                    onchange="filterModulo()">
                                    <option value="all">Todos</option>
                                    <option value="pos">POS</option>
                                    <option value="fat">Faturação</option>
                                    <option value="stock">Stock</option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3 d-none">
                                <label for="filterStatus" class="form-label">Filtro por Status</label>
                                <select class="form-select" name="filterStatus" id="filterStatus"
                                    onchange="filterStatus()">
                                    <option value="all">Todos</option>
                                    <option value="1">Activo</option>
                                    <option value="0">Inativo</option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3 d-none">
                                <label for="filterParceiro" class="form-label">Filtro por Parceiro</label>
                                <select class="form-select" name="filterParceiro" id="filterParceiro"
                                    onchange="filterParceiro()">
                                    <option value="all">Todos</option>
                                    @foreach ($partners as $partner)
                                        <option value="{{ $partner->id }}"> {{ $partner->company_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="d-flex justify-content-end">
                            <button type="button" class="btn btn-primary" onclick="applyReportFilters()">
                                <i class="fas fa-filter me-1"></i> Aplicar Filtros
                            </button>
                        </div>
                    </div>

                    <div id="reportDetailsContent">
                        <!-- O conteúdo detalhado será carregado aqui dinamicamente -->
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

    <script>
        let reportCharts = {};
        let currentReportType = '';
        let currentPeriod = 3;

        document.addEventListener('DOMContentLoaded', function() {
            loadDashboardData();
        });

        function filterStatus() {
            const filterStatus = document.getElementById('filterStatus')
            alert(filterStatus.value)
        }

        function filterModulo() {
            const filterModulo = document.getElementById('filterModulo')
            alert(filterModulo.value)
        }

        function filterParceiro() {
            const filterParceiro = document.getElementById('filterParceiro')
            alert(filterParceiro.value)
        }

        // Load dashboard data
        function loadDashboardData() {
            // Show loading indicators
            showLoading();

            // Fetch data from API
            fetch(`/reports/partnerships?period=${currentPeriod}`)
                .then(response => response.json())
                .then(data => {
                    console.log(data)
                    // Initialize charts
                    initializeCharts(data);

                    // Populate tables
                    populateSalesTable(data.sales_report);

                    // Hide loading indicators
                    hideLoading();

                    showToast('Dados atualizados com sucesso!');
                })
                .catch(error => {
                    console.error('Erro ao carregar dados do dashboard:', error);
                    hideLoading();
                    showToast('Erro ao carregar dados do dashboard');
                });
        }

        // Initialize charts
        function initializeCharts(data) {
            // Receita por Parceria Chart
            if (reportCharts.revenueChart) {
                reportCharts.revenueChart.destroy();
            }

            const revenueCtx = document.getElementById('partnershipRevenueChart').getContext('2d');
            reportCharts.revenueChart = new Chart(revenueCtx, {
                type: 'pie',
                data: data.revenue_chart,
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'right',
                        }
                    }
                }
            });

            // Desempenho das Parcerias Chart
            if (reportCharts.performanceChart) {
                reportCharts.performanceChart.destroy();
            }

            const performanceCtx = document.getElementById('partnershipPerformanceChart').getContext('2d');
            reportCharts.performanceChart = new Chart(performanceCtx, {
                type: 'bar',
                data: data.performance_chart,
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top',
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });

            // Top Partners Chart
            if (reportCharts.topPartnersChart) {
                reportCharts.topPartnersChart.destroy();
            }

            const topPartnersCtx = document.getElementById('topPartnersChart').getContext('2d');
            reportCharts.topPartnersChart = new Chart(topPartnersCtx, {
                type: 'bar',
                data: data.top_partners_chart,
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    indexAxis: 'y',
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        x: {
                            beginAtZero: true
                        }
                    }
                }
            });

            // Partner Growth Chart
            if (reportCharts.growthChart) {
                reportCharts.growthChart.destroy();
            }

            // Create a growth chart from performance data
            const growthData = {
                labels: data.performance_chart.labels,
                datasets: [{
                    label: 'Crescimento (%)',
                    data: data.performance_chart.labels.map((_, i) => {
                        const current = data.performance_chart.datasets[0].data[i] || 0;
                        const previous = data.performance_chart.datasets[1].data[i] || 0;
                        return previous > 0 ? ((current - previous) / previous * 100).toFixed(1) : 0;
                    }),
                    backgroundColor: function(context) {
                        const value = context.dataset.data[context.dataIndex];
                        return value >= 0 ? 'rgba(40, 167, 69, 0.7)' : 'rgba(220, 53, 69, 0.7)';
                    },
                    borderColor: function(context) {
                        const value = context.dataset.data[context.dataIndex];
                        return value >= 0 ? 'rgb(40, 167, 69)' : 'rgb(220, 53, 69)';
                    },
                    borderWidth: 1
                }]
            };

            const growthCtx = document.getElementById('partnerGrowthChart').getContext('2d');
            reportCharts.growthChart = new Chart(growthCtx, {
                type: 'bar',
                data: growthData,
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return context.parsed.y + '%';
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return value + '%';
                                }
                            }
                        }
                    }
                }
            });
        }

        // Populate sales table
        function populateSalesTable(salesData) {
            const tableBody = document.querySelector('#partnerSalesTable tbody');
            tableBody.innerHTML = '';

            if (!salesData || salesData.length === 0) {
                tableBody.innerHTML = '<tr><td colspan="6" class="text-center">Nenhum dado disponível</td></tr>';
                return;
            }

            salesData.forEach(partner => {
                const growthClass = partner.growth >= 0 ? 'text-success' : 'text-danger';
                const growthIcon = partner.growth >= 0 ? 'fa-arrow-up' : 'fa-arrow-down';

                tableBody.innerHTML += `
                                        <tr>
                                            <td>${partner.partner_name}</td>
                                            <td>${partner.sales_count}</td>
                                            <td>${partner.total_licenses}</td>
                                            <td><span class="${growthClass}"><i class="fas ${growthIcon}"></i> ${Math.abs(partner.growth)}%</span></td>
                                        </tr>
                                    `;
            });
        }

        // Change time period
        function changePeriod(period) {
            currentPeriod = period;
            loadDashboardData();

            // Update dropdown button text
            const periodTexts = {
                'month': 'Mês Atual',
                'quarter': 'Trimestre Atual',
                'year': 'Ano Atual'
            };
            document.getElementById('filterDropdown').innerHTML =
                `<i class="fas fa-filter me-1"></i> ${periodTexts[period]}`;
        }

        // Refresh reports
        function refreshReports(button) {
            // Adicionar animação de rotação ao botão
            button.classList.add('rotating');

            // Recarregar os dados
            loadDashboardData();

            // Remover animação de rotação após um tempo
            setTimeout(() => {
                button.classList.remove('rotating');
            }, 1000);
        }

        // View report details
        function viewReportDetails(reportType) {
            currentReportType = reportType;

            // Configurar título do modal
            const modalTitles = {
                'partnership-revenue': 'Detalhes: Receita por Parceria',
                'partnership-performance': 'Detalhes: Desempenho das Parcerias',
                'top-partners': 'Detalhes: Top 10 Parceiros por Vendas',
                'partner-growth': 'Detalhes: Crescimento por Parceiro',
                'partner-sales': 'Detalhes: Relatório de Vendas por Parceiro'
            };

            document.getElementById('reportDetailsModalLabel').textContent = modalTitles[reportType];

            // Limpar conteúdo anterior
            document.getElementById('reportDetailsContent').innerHTML = '<p class="text-center">Carregando dados...</p>';

            // Definir valores padrão para filtros
            document.getElementById('startDate').value = '';
            document.getElementById('endDate').value = '';
            //document.getElementById('filterType').value = 'all';

            // Carregar dados para a tabela
            if (reportType == 'top-partners') {
                loadReportDetailsDataTop10(reportType);

            } else {
                loadReportDetailsData(reportType)
            }

            // Exibir modal
            const modal = new bootstrap.Modal(document.getElementById('reportDetailsModal'));
            modal.show();
        }

        // Load report details data
        function loadReportDetailsData(reportType) {
            // Get filter values
            const startDate = document.getElementById('startDate').value;
            const endDate = document.getElementById('endDate').value;
            //const filterType = document.getElementById('filterType').value;

            // Build URL with parameters
            let url = `/reports/details/${reportType}?period=${currentPeriod}`;
            if (startDate) url += `&start_date=${startDate}`;
            if (endDate) url += `&end_date=${endDate}`;
            /// if (filterType && filterType !== 'all') url += `&filter=${filterType}`;

            // Fetch report details
            fetch(url)
                .then(response => response.json())
                .then(data => {

                    console.log("DADOS:", data)
                    let detailedContent = '';

                    switch (reportType) {
                        case 'partnership-revenue':
                            detailedContent = generateRevenueDetailedContent(data);
                            break;
                        case 'partnership-performance':
                            //console.log("Aqui")
                            detailedContent = generatePerformanceDetailedContent(data);
                            break;
                        case 'top-partners':
                            detailedContent = generateTopPartnersDetailedContent(data);
                            break;
                        case 'partner-growth':
                            detailedContent = generateGrowthDetailedContent(data);
                            break;
                        case 'partner-sales':
                            detailedContent = generateSalesDetailedContent(data);
                            break;
                    }

                    document.getElementById('reportDetailsContent').innerHTML = detailedContent;
                })
                .catch(error => {
                    console.error('Erro ao carregar detalhes do relatório:', error);
                    document.getElementById('reportDetailsContent').innerHTML =
                        '<p class="text-center text-danger">Erro ao carregar dados do relatório</p>';
                    showToast('Erro ao carregar detalhes do relatório');
                });
        }

        // Load report details data
        function loadReportDetailsDataTop10(reportType) {
            // Get filter values
            const startDate = document.getElementById('startDate').value;
            const endDate = document.getElementById('endDate').value;
            //const filterType = document.getElementById('filterType').value;

            // Build URL with parameters
            let url = `/reports/details/v1/${reportType}?period=${currentPeriod}`;
            if (startDate) url += `&start_date=${startDate}`;
            if (endDate) url += `&end_date=${endDate}`;
            //if (filterType && filterType !== 'all') url += `&filter=${filterType}`;

            // Fetch report details
            fetch(url)
                .then(response => response.json())
                .then(data => {

                    console.log("DADOS:", data)
                    let detailedContent = '';

                    switch (reportType) {
                        case 'partnership-revenue':
                            detailedContent = generateRevenueDetailedContent(data);
                            break;
                        case 'partnership-performance':
                            //console.log("Aqui")
                            detailedContent = generatePerformanceDetailedContent(data);
                            break;
                        case 'top-partners':
                            detailedContent = generateTopPartnersDetailedContent(data);
                            break;
                        case 'partner-growth':
                            detailedContent = generateGrowthDetailedContent(data);
                            break;
                        case 'partner-sales':
                            detailedContent = generateSalesDetailedContent(data);
                            break;
                    }

                    document.getElementById('reportDetailsContent').innerHTML = detailedContent;
                })
                .catch(error => {
                    console.error('Erro ao carregar detalhes do relatório:', error);
                    document.getElementById('reportDetailsContent').innerHTML =
                        '<p class="text-center text-danger">Erro ao carregar dados do relatório</p>';
                    showToast('Erro ao carregar detalhes do relatório');
                });
        }

        // Generate detailed content for revenue report
        function generateRevenueDetailedContent(data) {
            let content = `
                                    <div class="mb-3">
                                        <strong>Licenças Geradas:</strong>
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-striped">
                                            <thead>
                                                <tr>
                                                    <th>Parceiro</th>
                                                    <th>Nº de Licenças</th>
                                                    <th>Total de Dias</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                `;

            data.forEach(item => {
                content += `
                                        <tr>
                                            <td>${item.partner_name}</td>
                                            <td>${item.license_count}</td>
                                            <td>${item.total_days}</td>
                                        </tr>
                                    `;
            });

            content += `
                                            </tbody>
                                        </table>
                                    </div>
                                `;

            return content;
        }

        function generatePerformanceDetailedContent(data) {
            let content = `
                        <div class="mb-3">
                            <strong>Período:</strong> ${data.period}
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Parceiro</th>
                                        <th>Cliente</th>
                                        <th>Módulo</th>
                                        <th>Data de Activação</th>
                                        <th>Estado</th>
                                    </tr>
                                </thead>
                                <tbody>
                    `;

            if (!data.licenses || data.licenses.length === 0) {
                content += `
                            <tr>
                                <td colspan="5" class="text-center">Nenhuma licença encontrada para o período.</td>
                            </tr>
                        `;
            } else {
                data.licenses.forEach(lic => {
                    const partner = lic.partner?.company_name || 'Sem Parceiro';
                    const company = lic.company?.nome || 'Sem Cliente';
                    const modulo = lic.modulo || '---';
                    const estado = lic.estado || '---';

                    // Formatar data (opcional)
                    const dataActivacao = new Date(lic.data_activacao).toLocaleDateString('pt-PT');

                    content += `
                                <tr>
                                    <td>${partner}</td>
                                    <td>${company}</td>
                                    <td>${modulo}</td>
                                    <td>${dataActivacao}</td>
                                    <td>${estado}</td>
                                </tr>
                            `;
                });
            }

            content += `
                                </tbody>
                            </table>
                        </div>
                    `;

            return content;
        }

        function generateTopPartnersDetailedContent(data) {
            const topVendedores = data.top_vendedores
                .sort((a, b) => b.total_vendas - a.total_vendas)
                .slice(0, 10); // garante top 10 mesmo que a API já envie filtrado

            let content = `
                <div class="mb-3">
                    <strong>Ranking dos Melhores Vendedores</strong>
                </div>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Posição</th>
                                <th>Parceiro</th>
                                <th>Total de Vendas</th>
                            </tr>
                        </thead>
                        <tbody>
            `;

            topVendedores.forEach((item, index) => {
                content += `
                    <tr>
                        <td>#${index + 1}</td>
                        <td>${item.partner_name}</td>
                        <td>${item.total_vendas}</td>
                    </tr>
                `;
            });

            content += `
                        </tbody>
                    </table>
                </div>
            `;

            return content;
        }

        // Generate detailed content for growth report
        function generateGrowthDetailedContent(data) {
            let content = `
                                    <div class="mb-3">
                                        <strong>Período:</strong> ${data.period}
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-striped">
                                            <thead>
                                                <tr>
                                                    <th>Parceiro</th>
                                                    <th>Licenças no Período Atual</th>
                                                    <th>Licenças no Período Anterior</th>
                                                    <th>Crescimento (%)</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                `;

            const partners = data.partners;
            const currentLicenses = data.current_licenses;
            const previousLicenses = data.previous_licenses;
            const growth = data.growth;

            for (let i = 0; i < partners.length; i++) {
                const growthClass = growth[i] >= 0 ? 'text-success' : 'text-danger';
                const growthIcon = growth[i] >= 0 ? 'fa-arrow-up' : 'fa-arrow-down';

                content += `
                                        <tr>
                                            <td>${partners[i]}</td>
                                            <td>${currentLicenses[i]}</td>
                                            <td>${previousLicenses[i]}</td>
                                            <td><span class="${growthClass}"><i class="fas ${growthIcon}"></i> ${Math.abs(growth[i])}%</span></td>
                                        </tr>
                                    `;
            }

            content += `
                                            </tbody>
                                        </table>
                                    </div>
                                `;

            return content;
        }

        // Generate detailed content for sales report
        function generateSalesDetailedContent(data) {
            let content = `
                                    <div class="mb-3">
                                        <strong>Período:</strong> ${data.period}
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-striped">
                                            <thead>
                                                <tr>
                                                    <th>Parceiro</th>
                                                    <th>Total de Vendas</th>
                                                    <th>Valor Total (AOA)</th>
                                                    <th>Nº de Licenças</th>
                                                    <th>Média por Venda (AOA)</th>
                                                    <th>Crescimento (%)</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                `;

            data.forEach(partner => {
                const growthClass = partner.growth >= 0 ? 'text-success' : 'text-danger';
                const growthIcon = partner.growth >= 0 ? 'fa-arrow-up' : 'fa-arrow-down';

                content += `
                                        <tr>
                                            <td>${partner.partner_name}</td>
                                            <td>${partner.sales_count}</td>
                                            <td>${partner.total_revenue.toLocaleString()} AOA</td>
                                            <td>${partner.total_licenses}</td>
                                            <td>${partner.average_per_sale.toLocaleString()} AOA</td>
                                            <td><span class="${growthClass}"><i class="fas ${growthIcon}"></i> ${Math.abs(partner.growth)}%</span></td>
                                        </tr>
                                    `;
            });

            content += `
                                            </tbody>
                                        </table>
                                    </div>
                                `;

            return content;
        }

        // Apply filters to report
        function applyReportFilters() {
            if (currentReportType == 'top-partners') {
                loadReportDetailsDataTop10(currentReportType)

            } else {
                loadReportDetailsData(currentReportType);

            }
        }

        // Export to PDF
        function exportToPDF(reportType) {
            showToast(`Iniciando exportação para PDF...`);

            fetch(`/reports/export-pdf/${reportType}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        period: currentPeriod,
                        start_date: document.getElementById('startDate')?.value,
                        end_date: document.getElementById('endDate')?.value,
                        //filter_type: document.getElementById('filterType')?.value
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showToast('Relatório exportado com sucesso!');

                        // Se o backend retornar um URL para download
                        if (data.download_url) {
                            window.open(data.download_url, '_blank');
                        }
                    } else {
                        showToast('Erro ao exportar relatório: ' + (data.message || 'Erro desconhecido'));
                    }
                })
                .catch(error => {
                    console.error('Erro na exportação:', error);
                    showToast('Erro ao exportar relatório');
                });
        }

        // Export all reports
        function exportAllReports(format) {
            showToast(`Iniciando exportação de todos os relatórios...`);

            fetch(`/reports/export-all`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        period: currentPeriod,
                        format: format
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showToast('Todos os relatórios exportados com sucesso!');

                        // Se o backend retornar um URL para download
                        if (data.download_url) {
                            window.open(data.download_url, '_blank');
                        }
                    } else {
                        showToast('Erro ao exportar relatórios: ' + (data.message || 'Erro desconhecido'));
                    }
                })
                .catch(error => {
                    console.error('Erro na exportação:', error);
                    showToast('Erro ao exportar relatórios');
                });
        }

        // Export modal report
        function exportModalReport() {
            showToast('Exportando relatório detalhado...');

            fetch(`/reports/export-detailed/${currentReportType}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        period: currentPeriod,
                        start_date: document.getElementById('startDate')?.value,
                        end_date: document.getElementById('endDate')?.value,
                        // filter_type: document.getElementById('filterType')?.value
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showToast('Relatório detalhado exportado com sucesso!');

                        // Se o backend retornar um URL para download
                        if (data.download_url) {
                            window.open(data.download_url, '_blank');
                        }
                    } else {
                        showToast('Erro ao exportar relatório detalhado: ' + (data.message || 'Erro desconhecido'));
                    }
                })
                .catch(error => {
                    console.error('Erro na exportação detalhada:', error);
                    showToast('Erro ao exportar relatório detalhado');
                });
        }

        // Show loading indicators
        function showLoading() {
            // You can add loading indicators here if needed
            document.querySelectorAll('.chart-container').forEach(container => {
                container.classList.add('loading');
            });
        }

        // Hide loading indicators
        function hideLoading() {
            document.querySelectorAll('.chart-container').forEach(container => {
                container.classList.remove('loading');
            });
        }

        // Show toast notification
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
            const toast = new bootstrap.Toast(toastElement, {
                delay: 3000
            });
            toast.show();

            // Remover após fechar
            toastElement.addEventListener('hidden.bs.toast', function() {
                toastElement.remove();
            });
        }
    </script>

    <style>
        @keyframes rotating {
            from {
                transform: rotate(0deg);
            }

            to {
                transform: rotate(360deg);
            }
        }

        .rotating {
            animation: rotating 1s linear infinite;
        }

        .chart-container.loading::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(255, 255, 255, 0.7);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 1;
        }

        .chart-container.loading::after {
            content: "";
            position: absolute;
            top: 50%;
            left: 50%;
            width: 30px;
            height: 30px;
            margin-top: -15px;
            margin-left: -15px;
            border: 3px solid #f3f3f3;
            border-top: 3px solid #3498db;
            border-radius: 50%;
            z-index: 2;
            animation: rotating 1s linear infinite;
        }
    </style>
@endsection
