@extends('layouts.layout')

@section('title', 'Relátorio de Vendedores')

@section('page-title', 'Vendedores')

@section('content')
    <div id="relatorios" class="content-section active">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Relatórios de Proveniências</h2>
        </div>

        <div class="row mt-4">
            <!-- Relátorio de Gráfico de Barras -->
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="mb-0">Quantidade de Parceiro Por Proveniência</h5>
                        </div>
                        <div class="chart-container">
                            <canvas id="provenienciaPorParceiros"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Reletorio de Gráfico de Sector(Top 10 Mais Melhores Proveniências) -->
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="mb-0">Top 10 dos Melhores Proveniências</h5>
                        </div>
                        <div class="chart-container">
                            <canvas id="top10Proveniencias"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <livewire:proveniencia-report-table />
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
            createTop10ProvenienciaChart()
            createProvenienciaPorParceirosChart()
        }
        // Gráfico de Top 10
        function createTop10ProvenienciaChart() {
            const ctx = document.getElementById('top10Proveniencias');
            if (!ctx) return;

            // Preparar dados dos módulos do banco de dados
            const moduleLabels = [
                @foreach ($chartsData['topProveniencia'] as $modulo)
                    "{{ $modulo->nome }}",
                @endforeach 
            ];

            const moduleData = [
                @foreach ($chartsData['topProveniencia'] as $modulo)
                    {{ $modulo->total_parceiros }},
                @endforeach
            ];

            new Chart(ctx.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: moduleLabels,
                    datasets: [{
                        label: 'Total de Parceiro',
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

        // Total de Licenças
        function createProvenienciaPorParceirosChart() {
            const ctx = document.getElementById('provenienciaPorParceiros');
            if (!ctx) return;

            // Preparar dados dos módulos do banco de dados
            const moduleLabels = [
                @foreach ($chartsData['totalDeParceirosPorProveniencia'] as $modulo)
                    "{{ $modulo->nome }}",
                @endforeach 
            ];

            const moduleData = [
                @foreach ($chartsData['totalDeParceirosPorProveniencia'] as $modulo)
                    {{ $modulo->total_parceiros }},
                @endforeach
            ];


            new Chart(ctx.getContext('2d'), {
                type: 'pie',
                data: {
                    labels: moduleLabels,
                    datasets: [{
                        label: 'Total de Parceiro',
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
                    plugins: {
                        legend: {
                            position: 'right'
                        }
                    }
                }
            });

        }
    </script>
@endsection
