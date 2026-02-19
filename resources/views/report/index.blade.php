 @extends('layouts.layout')

 @section('title', 'Relatórios')

 @section('page-title', 'Relatórios')

 @section('content')
     <style>
         :root {
             --primary-color: #2C3E50;
             --secondary-color: #3498DB;
             --accent-color: #E74C3C;
             --background-light: #ECF0F1;
         }

         .card {
             border-radius: 10px;
             box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
             margin-bottom: 20px;
             transition: transform 0.3s ease;
             height: 100%;
             position: relative;
         }

         .card:hover {
             transform: translateY(-5px);
         }

         .metrics-card {
             background: linear-gradient(135deg, var(--secondary-color), var(--primary-color));
             color: white;
         }
     </style>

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

         /* Cards Styling */
         .report-card {
             height: 80px;
             border-radius: 8px;
             cursor: pointer;
             transition: all 0.3s ease;
             position: relative;
             overflow: hidden;
             box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
             background: white;
             border: 1px solid #e9ecef;
         }

         .orange-card {
             border-left: 6px solid #FF8C42;
             background: white;
         }

         .blue-card {
             border-left: 6px solid #4A90E2;
             background: linear-gradient(135deg, #4A90E2 0%, #357ABD 100%);
         }

         .blue-card.active {
             background: linear-gradient(135deg, #357ABD 0%, #2E5F8A 100%);
             transform: translateY(-2px);
             box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
         }

         .report-card:hover {
             transform: translateY(-2px);
             box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
         }

         .card-content {
             padding: 15px;
             height: 100%;
             display: flex;
             align-items: center;
             justify-content: center;
             text-align: center;
         }

         .orange-card .card-content h6 {
             color: #333;
             font-weight: 600;
             font-size: 11px;
             margin: 0;
             line-height: 1.2;
             text-transform: uppercase;
             letter-spacing: 0.5px;
         }

         .blue-card .card-content h6 {
             color: white;
             font-weight: 600;
             font-size: 11px;
             margin: 0;
             line-height: 1.2;
             text-transform: uppercase;
             letter-spacing: 0.5px;
         }
     </style>


     @if (Auth::user()->level > 2)
         <div class="row mb-3">
             <div class="col-md-6">
                 <div class="card metrics-card">
                     <div class="card-body">
                         <h5>Total de Licenças</h5>
                         <h2>{{ count($licencas) }}</h2>
                     </div>
                 </div>
             </div>
             <div class="col-md-6">
                 <div class="card metrics-card">
                     <div class="card-body">
                         <h5>Total de Parceiros</h5>
                         <h2>{{ $parceiros }}</h2>
                     </div>
                 </div>
             </div>
         </div>
     @endif
     <div id="relatorios" class="content-section active">
         <div class="d-flex justify-content-between align-items-center mb-4">
             <h2>Relatórios</h2>
         </div>

         <div class="row mt-4">
             <!-- Clientes por Localização -->
             <div class="col-md-6 mb-4">
                 <div class="card">
                     <div class="card-body">
                         <div class="d-flex justify-content-between align-items-center mb-3">
                             <h5 class="mb-0">Evolução de Parceiros</h5>
                             <div class="export-options">
                                 <button class="btn btn-sm btn-outline-success d-none" onclick="exportToPDF('location')">
                                     <i class="fas fa-file-pdf"></i> PDF
                                 </button>
                                 <button class="btn btn-sm btn-primary" onclick="viewReportDetails('location')">
                                     <i class="fas fa-eye"></i>
                                 </button>
                             </div>
                         </div>
                         <div class="chart-container">
                             <canvas id="clientesLocalizacaoChart"></canvas>
                         </div>
                     </div>
                 </div>
             </div>

             <!-- Evolução de Clientes -->
             <div class="col-md-6 mb-4">
                 <div class="card">
                     <div class="card-body">
                         <div class="d-flex justify-content-between align-items-center mb-3">
                             <h5 class="mb-0">Evolução de Clientes</h5>
                             <div class="export-options">
                                 <button class="btn btn-sm btn-outline-success d-none" onclick="exportToPDF('evolution')">
                                     <i class="fas fa-file-pdf"></i> PDF
                                 </button>
                                 <button class="btn btn-sm btn-primary" onclick="viewReportDetails('evolution')">
                                     <i class="fas fa-eye"></i>
                                 </button>
                             </div>
                         </div>
                         <div class="chart-container">
                             <canvas id="clientesTempoChart"></canvas>
                         </div>
                     </div>
                 </div>
             </div>

             <!-- Módulo mais vendido -->
             <div class="col-md-6 mb-4">
                 <div class="card">
                     <div class="card-body">
                         <div class="d-flex justify-content-between align-items-center mb-3">
                             <h5 class="mb-0">Módulo mais vendido</h5>
                             <div class="export-options">
                                 <button class="btn btn-sm btn-outline-success d-none" onclick="exportToPDF('engagement')">
                                     <i class="fas fa-file-pdf"></i> PDF
                                 </button>
                                 <button class="btn btn-sm btn-primary" onclick="viewReportDetails('engagement')">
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

             <!-- Clientes por Cidade -->
             <div class="col-md-6 mb-4">
                 <div class="card">
                     <div class="card-body">
                         <div class="d-flex justify-content-between align-items-center mb-3">
                             <h5 class="mb-0">Clientes por Cidade</h5>
                             <div class="export-options">
                                 <button class="btn btn-sm btn-outline-success d-none" onclick="exportToPDF('city')">
                                     <i class="fas fa-file-pdf"></i> PDF
                                 </button>
                                 <button class="btn btn-sm btn-primary" onclick="viewReportDetails('city')">
                                     <i class="fas fa-eye"></i>
                                 </button>
                             </div>
                         </div>
                         <div class="chart-container">
                             <canvas id="clientesCidadeChart"></canvas>
                         </div>
                     </div>
                 </div>
             </div>

             <!-- Total de Licenças -->
             <div class="col-md-6 mb-4">
                 <div class="card">
                     <div class="card-body">
                         <div class="d-flex justify-content-between align-items-center mb-3">
                             <h5 class="mb-0">Total de Licenças</h5>
                             <div class="export-options">
                                 <button class="btn btn-sm btn-outline-success d-none" onclick="exportToPDF('licenses')">
                                     <i class="fas fa-file-pdf"></i> PDF
                                 </button>
                                 <button class="btn btn-sm btn-primary" onclick="viewReportDetails('licenses')">
                                     <i class="fas fa-eye"></i>
                                 </button>
                             </div>
                         </div>
                         <div class="chart-container">
                             <canvas id="licencasTotaisChart"></canvas>
                         </div>
                     </div>
                 </div>
             </div>

             <!-- Previsão de Renovação de Licenças -->
             <div class="col-md-6 mb-4">
                 <div class="card">
                     <div class="card-body">
                         <div class="d-flex justify-content-between align-items-center mb-3">
                             <h5 class="mb-0">Previsão de Renovação de Licenças</h5>
                             <div class="export-options">
                                 <button class="btn btn-sm btn-outline-success d-none" onclick="exportToPDF('renewals')">
                                     <i class="fas fa-file-pdf"></i> PDF
                                 </button>
                                 <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal"
                                     data-bs-target="#reportModal">
                                     <i class="fas fa-eye"></i>
                                 </button>

                             </div>
                         </div>
                         <div class="chart-container">
                             <canvas id="previsaoRenovacaoChart"></canvas>
                         </div>
                     </div>
                 </div>
             </div>

             <livewire:licencas-expire-report />
         </div>

         <div class="row mb-4">
             <div class="col-md-2 col-sm-6 mb-3">
                 <div class="report-card orange-card" onclick="selectReport('licencasEmitadas')">
                     <div class="card-content">
                         <h6>Licenças Emitidas</h6>
                     </div>
                 </div>
             </div>
             <div class="col-md-2 col-sm-6 mb-3">
                 <div class="report-card orange-card" onclick="selectReport('mediaLicencas')">
                     <div class="card-content">
                         <h6>Média de Licenças Emitidas Por Parceiros</h6>
                     </div>
                 </div>
             </div>
         </div>

         <div id="mediaLicencas" class="d-none">
             <!-- Relatoio de Media de Licenças Emitidas -->
             <livewire:licenca-media-report-table />
         </div>

         <div id="licencasEmitadas" class="d-none">
             <!-- NOVO: Licenças Emitidas no Mês Atual -->
             <livewire:licenses-report-table />
         </div>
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
                             <div class="col-md-4 mb-3">
                                 <label for="startDate" class="form-label">Data Inicial</label>
                                 <input type="date" class="form-control" id="startDate">
                             </div>
                             <div class="col-md-4 mb-3">
                                 <label for="endDate" class="form-label">Data Final</label>
                                 <input type="date" class="form-control" id="endDate">
                             </div>
                             <div class="col-md-4 mb-3">
                                 <label for="filterType" class="form-label">Filtro</label>
                                 <select class="form-select" id="filterType">
                                     <option value="all">Todos</option>
                                     <option value="cidade">Por Cidade</option>
                                     <option value="modulo">Por Módulo</option>
                                     <option value="status">Por Status</option>
                                 </select>
                             </div>
                         </div>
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
                                     <th>Cliente</th>
                                     <th>Cidade</th>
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
         let reportCharts = {};
         let currentReportType = '';

         document.addEventListener('DOMContentLoaded', function() {
             initializeCharts();
         });

         function initializeCharts() {
             //createClientesLocalizacaoChart();
             createClientesTempoChart();
             createParceirosTempoChart();
             // createEngajamentoChart();
             createClientesCidadeChart();
             createLicencasTotaisChart();
             createPrevisaoRenovacaoChart();
             createModulesChart();
         }

         // Gráfico de Módulos
         function createModulesChart() {
             const ctx = document.getElementById('modulesChart');
             if (!ctx) return;

             // Preparar dados dos módulos do banco de dados
             const moduleLabels = [
                 @foreach ($chartsData['modulos'] as $modulo)
                     "{{ $modulo['label'] }}",
                 @endforeach
             ];

             const moduleData = [
                 @foreach ($chartsData['modulos'] as $modulo)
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

         // Clientes por Localização
         function createClientesLocalizacaoChart() {
             const ctx = document.getElementById('clientesLocalizacaoChart');
             if (!ctx) return;

             // Obter dados do servidor
             fetch('/reports/localizacao')
                 .then(response => response.json())
                 .then(responseData => {
                     // Preparar os dados para o gráfico
                     const labels = responseData.map(item => item.provincia || 'N/A');
                     const data = responseData.map(item => item.total);

                     const colors = ['#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b'];

                     reportCharts.location = new Chart(ctx.getContext('2d'), {
                         type: 'doughnut',
                         data: {
                             labels: labels,
                             datasets: [{
                                 data: data,
                                 backgroundColor: colors.slice(0, labels.length),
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
                 })
                 .catch(error => {
                     console.error('Erro ao carregar dados de localização:', error);
                     showToast('Erro ao carregar dados do gráfico de localização');
                 });
         }

         //Evolução de Parceiros
         function createParceirosTempoChart() {
             const ctx = document.getElementById('clientesLocalizacaoChart');
             if (!ctx) return;

             // Obter dados do servidor
             fetch('/reports/parceiros')
                 .then(response => response.json())
                 .then(responseData => {
                     // Preparar os dados para o gráfico
                     const labels = responseData.map(item => item.mes);
                     const data = responseData.map(item => item.total);

                     reportCharts.evolution = new Chart(ctx.getContext('2d'), {
                         type: 'line',
                         data: {
                             labels: labels,
                             datasets: [{
                                 label: 'Novos Clientes',
                                 data: data,
                                 borderColor: '#4e73df',
                                 backgroundColor: 'rgba(78, 115, 223, 0.1)',
                                 tension: 0.3,
                                 fill: true
                             }]
                         },
                         options: {
                             maintainAspectRatio: false,
                             scales: {
                                 y: {
                                     beginAtZero: true
                                 }
                             }
                         }
                     });
                 })
                 .catch(error => {
                     console.error('Erro ao carregar dados de evolução:', error);
                     showToast('Erro ao carregar dados do gráfico de evolução');
                 });
         }

         // Evolução de Clientes
         function createClientesTempoChart() {
             const ctx = document.getElementById('clientesTempoChart');
             if (!ctx) return;

             // Obter dados do servidor
             fetch('/reports/evolucao')
                 .then(response => response.json())
                 .then(responseData => {
                     // Preparar os dados para o gráfico
                     const labels = responseData.map(item => item.mes);
                     const data = responseData.map(item => item.total);

                     reportCharts.evolution = new Chart(ctx.getContext('2d'), {
                         type: 'line',
                         data: {
                             labels: labels,
                             datasets: [{
                                 label: 'Novos Clientes',
                                 data: data,
                                 borderColor: '#4e73df',
                                 backgroundColor: 'rgba(78, 115, 223, 0.1)',
                                 tension: 0.3,
                                 fill: true
                             }]
                         },
                         options: {
                             maintainAspectRatio: false,
                             scales: {
                                 y: {
                                     beginAtZero: true
                                 }
                             }
                         }
                     });
                 })
                 .catch(error => {
                     console.error('Erro ao carregar dados de evolução:', error);
                     showToast('Erro ao carregar dados do gráfico de evolução');
                 });
         }

         // Tempo Médio de Engajamento
         function createEngajamentoChart() {
             const ctx = document.getElementById('engajamentoChart');
             if (!ctx) return;

             // Obter dados do servidor
             fetch('/reports/engajamento')
                 .then(response => response.json())
                 .then(responseData => {
                     // Preparar os dados para o gráfico
                     const labels = responseData.map(item => item.modulo);
                     const data = responseData.map(item => item.horas_semana);

                     reportCharts.engagement = new Chart(ctx.getContext('2d'), {
                         type: 'bar',
                         data: {
                             labels: labels,
                             datasets: [{
                                 label: 'Horas por Semana',
                                 data: data,
                                 backgroundColor: '#1cc88a',
                                 borderColor: '#1cc88a',
                                 borderWidth: 1
                             }]
                         },
                         options: {
                             maintainAspectRatio: false,
                             scales: {
                                 y: {
                                     beginAtZero: true,
                                     title: {
                                         display: true,
                                         text: 'Horas por Semana'
                                     }
                                 }
                             }
                         }
                     });
                 })
                 .catch(error => {
                     console.error('Erro ao carregar dados de engajamento:', error);
                     showToast('Erro ao carregar dados do gráfico de engajamento');
                 });
         }

         // Clientes por Cidade
         function createClientesCidadeChart() {
             const ctx = document.getElementById('clientesCidadeChart');
             if (!ctx) return;

             // Obter dados do servidor
             fetch('/reports/cidades')
                 .then(response => response.json())
                 .then(responseData => {
                     // Preparar os dados para o gráfico
                     const labels = responseData.map(item => item.cidade || 'N/A');
                     const data = responseData.map(item => item.total);

                     const colors = ['#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b', '#858796'];

                     reportCharts.city = new Chart(ctx.getContext('2d'), {
                         type: 'bar',
                         data: {
                             labels: labels,
                             datasets: [{
                                 label: 'Número de Clientes',
                                 data: data,
                                 backgroundColor: colors.slice(0, labels.length),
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
                 })
                 .catch(error => {
                     console.error('Erro ao carregar dados de cidades:', error);
                     showToast('Erro ao carregar dados do gráfico de cidades');
                 });
         }

         // Total de Licenças
         function createLicencasTotaisChart() {
             const ctx = document.getElementById('licencasTotaisChart');
             if (!ctx) return;

             // Obter dados do servidor
             fetch('/reports/licencas')
                 .then(response => response.json())
                 .then(responseData => {
                     // Preparar os dados para o gráfico
                     const labels = Object.keys(responseData);
                     const data = Object.values(responseData);

                     const colors = {
                         'Activo': '#1cc88a',
                         'Bloqueado': '#f6c23e',
                         'Expirado': '#e74a3b',
                         'Teste': '#36b9cc'
                     };

                     const backgroundColors = labels.map(label => colors[label] || '#858796');

                     reportCharts.licenses = new Chart(ctx.getContext('2d'), {
                         type: 'pie',
                         data: {
                             labels: labels,
                             datasets: [{
                                 data: data,
                                 backgroundColor: backgroundColors,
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
                 })
                 .catch(error => {
                     console.error('Erro ao carregar dados de licenças:', error);
                     showToast('Erro ao carregar dados do gráfico de licenças');
                 });
         }

         // Previsão de Renovação de Licenças
         function createPrevisaoRenovacaoChart() {
             const ctx = document.getElementById('previsaoRenovacaoChart');
             if (!ctx) return;

             // Obter dados do servidor
             fetch('/reports/renovacao')
                 .then(response => response.json())
                 .then(responseData => {
                     // Preparar os dados para o gráfico
                     const labels = responseData.map(item => item.mes);
                     const data = responseData.map(item => item.total);

                     reportCharts.renewals = new Chart(ctx.getContext('2d'), {
                         type: 'bar',
                         data: {
                             labels: labels,
                             datasets: [{
                                 label: 'Licenças a Vencer',
                                 data: data,
                                 backgroundColor: '#f6c23e',
                                 borderColor: '#f6c23e',
                                 borderWidth: 1
                             }]
                         },
                         options: {
                             maintainAspectRatio: false,
                             scales: {
                                 y: {
                                     beginAtZero: true
                                 }
                             }
                         }
                     });
                 })
                 .catch(error => {
                     console.error('Erro ao carregar dados de renovação:', error);
                     showToast('Erro ao carregar dados do gráfico de renovação');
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
                 'location': 'Detalhes: Clientes por Localização',
                 'evolution': 'Detalhes: Evolução de Clientes',
                 'engagement': 'Detalhes: Tempo Médio de Engajamento',
                 'city': 'Detalhes: Clientes por Cidade',
                 'licenses': 'Detalhes: Total de Licenças',
                 'renewals': 'Detalhes: Previsão de Renovação de Licenças'
             };

             document.getElementById('reportDetailsModalLabel').textContent = modalTitles[reportType];

             // Limpar tabela
             const tableBody = document.getElementById('reportDetailsTable').querySelector('tbody');
             tableBody.innerHTML = '';

             // Definir valores padrão para filtros
             document.getElementById('startDate').value = '';
             document.getElementById('endDate').value = '';
             document.getElementById('filterType').value = 'all';

             // Carregar dados para a tabela
             loadReportDetailsData(reportType);

             // Exibir modal
             const modal = new bootstrap.Modal(document.getElementById('reportDetailsModal'));
             modal.show();
         }

         // Carregar dados detalhados do relatório
         function loadReportDetailsData(reportType) {
             // Obter valores dos filtros
             const startDate = document.getElementById('startDate').value;
             const endDate = document.getElementById('endDate').value;
             const filterType = document.getElementById('filterType').value;

             // Construir URL com parâmetros
             let url = `/reports/detalhes?tipo=${reportType}`;
             if (startDate) url += `&start_date=${startDate}`;
             if (endDate) url += `&end_date=${endDate}`;
             if (filterType && filterType !== 'all') url += `&filtro=${filterType}`;

             // Mostrar indicador de carregamento
             const tableBody = document.getElementById('reportDetailsTable').querySelector('tbody');
             tableBody.innerHTML = '<tr><td colspan="6" class="text-center">Carregando dados...</td></tr>';

             // Fazer requisição ao servidor
             fetch(url)
                 .then(response => response.json())
                 .then(data => {
                     tableBody.innerHTML = '';

                     if (data.data.length === 0) {
                         tableBody.innerHTML =
                             '<tr><td colspan="6" class="text-center">Nenhum dado encontrado</td></tr>';
                         return;
                     }

                     // Preencher tabela com dados reais
                     data.data.forEach(item => {
                         const statusClass = {
                             'Activo': 'success',
                             'Suspensa': 'warning',
                             'Bloqueado': 'warning',
                             'Expirada': 'danger',
                             'Teste': 'info'
                         } [item.estado] || 'secondary';

                         tableBody.innerHTML += `
                            <tr>
                                <td>${item.id}</td>
                                <td>${item.cliente || 'N/A'}</td>
                                <td>${item.cidade || 'N/A'}</td>
                                <td>${item.modulo || 'N/A'}</td>
                                <td>${formatDate(item.data)}</td>
                                <td><span class="badge bg-${statusClass}">${item.estado || 'N/A'}</span></td>
                            </tr>
                        `;
                     });
                 })
                 .catch(error => {
                     console.error('Erro ao carregar detalhes do relatório:', error);
                     tableBody.innerHTML =
                         '<tr><td colspan="6" class="text-center text-danger">Erro ao carregar dados</td></tr>';
                     showToast('Erro ao carregar detalhes do relatório');
                 });
         }

         // Função para formatar data
         function formatDate(dateString) {
             if (!dateString) return 'N/A';

             const date = new Date(dateString);
             if (isNaN(date.getTime())) return dateString;

             return date.toLocaleDateString('pt-BR');
         }
         // Exportar para PDF
         function exportToPDF(reportType) {
             showToast(`Iniciando exportação para PDF...`);

             fetch(`/reports/export-pdf/${reportType}`, {
                     method: 'POST',
                     headers: {
                         'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                         'Content-Type': 'application/json'
                     },
                     body: JSON.stringify({
                         // Enviar filtros se necessário
                         start_date: document.getElementById('startDate')?.value,
                         end_date: document.getElementById('endDate')?.value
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

         // Exportar relatório do modal
         function exportModalReport() {
             showToast('Exportando relatório detalhado...');

             // Simulação de download após 1s
             setTimeout(() => {
                 showToast('Relatório detalhado exportado com sucesso!');
             }, 1000);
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
             const toast = new bootstrap.Toast(toastElement, {
                 delay: 3000
             });
             toast.show();

             // Remover após fechar
             toastElement.addEventListener('hidden.bs.toast', function() {
                 toastElement.remove();
             });
         }


         function selectReport(reportId) {
             // Pega todos os relatórios
             const allReports = ['licencasEmitadas', 'mediaLicencas'];

             // Esconde todos os relatórios
             allReports.forEach(id => {
                 const element = document.getElementById(id);
                 if (element) {
                     element.classList.add('d-none');
                 }
             });

             // Mostra apenas o relatório selecionado
             const selectedReport = document.getElementById(reportId);
             if (selectedReport) {
                 selectedReport.classList.remove('d-none');
             }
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
     </style>
 @endsection
