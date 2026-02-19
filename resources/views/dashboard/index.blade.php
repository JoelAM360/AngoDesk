@extends('layouts.layout')

@section('title', 'Dashboard')

@section('style_new')
    <link rel="stylesheet" href="{{ asset('css/style_cards.css') }}">
@endsection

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

    @php
        $isParceiro = false;
        $isTecnico = false;
        if (auth()->user()->level == 1 || auth()->user()->level == 2) {
            $partner = auth()->user()->loadMissing('partner')->partner;
            $partner_id = $partner ? $partner->id : null;
            $isParceiro = true;
            if (auth()->user()->loadMissing('technician')->technician) {
                $technician = auth()->user()->technician;
                $isTecnico = true;
                $technician_id = $technician ? $technician->id : null;
                $partner_id = $technician->partner_id;
            }
        }
    @endphp

    @if (Auth::user()->level == 2 || Auth::user()->level == 1)
        <div class="row">
            <div class="col-md-3">
                <div class="card metrics-card">
                    <div class="card-body">

                        <h5>Licenças Diárias</h5>
                        <h2>{{ count($hoje) }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mt-2">
                <div class="card metrics-card">
                    <div class="card-body">


                        <h5>Vendas do Mês</h5>
                        <h2 id="vendas-count">{{ count($totalLicencas) }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mt-2">
                <div class="card metrics-card">
                    <div class="card-body">


                        <h5>Clientes Ativos</h5>
                        <h2 id="usuarios-ativos-count">{{ $stats['usuarios_ativos']['valor'] }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mt-2">
                <div class="card metrics-card">
                    <div class="card-body">


                        <h5>Total de Licenças do Ano</h5>
                        <h2 id="usuarios-count">{{ count($totalLicencasAno) }}</h2>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="row">
            <div class="col-md-3">
                <div class="card metrics-card">
                    <div class="card-body">
                        <h5>Licenças Diárias</h5>
                        <h2>{{ count($hoje) }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mt-2">
                <div class="card metrics-card">
                    <div class="card-body">
                        <h5>Parceiros Diários</h5>
                        <h2>{{ $parceirosHoje }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mt-2">
                <div class="card metrics-card">
                    <div class="card-body">
                        <h5>Licença do Mês</h5>
                        <h2>{{ $licencasMes }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mt-2">
                <div class="card metrics-card">
                    <div class="card-body">
                        <h5>Parceiros do Mês</h5>
                        <h2>{{ $parceirosMes }}</h2>
                    </div>
                </div>
            </div>
        </div>
    @endif
    <!-- Quick Access and Summary -->
    <div class="row mt-4">
        <div class="col-md-12">
            <!-- Table -->
            <div class="table-container">
                <div class="d-flex justify-content-between align-items-center mb-4 p-3">
                    <h5 class="mb-0">Licenças Recentes</h5>
                    <div class="export-buttons">
                        <a href="{{ route('licencas.index') }}" class="btn btn-sm btn-outline-secondary"
                            style="border-radius: 15px;">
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
                                <th>Status</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody id="licenses-table">
                            @foreach ($licencasRecentes as $licenca)
                                @php
                                    $statusClass = '';
                                    if ($licenca->estado == 'Activo') {
                                        $statusClass = 'success';
                                    } elseif ($licenca->estado == 'Suspensa' || $licenca->status == 'Bloqueado') {
                                        $statusClass = 'warning';
                                    } elseif ($licenca->estado == 'Expirado') {
                                        $statusClass = 'danger';
                                    }
                                @endphp
                                <tr>
                                    <td>{{ $licenca->company->nome ?? 'N/S' }}
                                        ({{ $licenca->situacao == 'Producao' ? 'Produção' : $licenca->situacao }})</td>
                                    <td>{{ $licenca->partner->company_name ?? 'APTOS' }}</td>
                                    <td>{{ $licenca->id }}</td>
                                    <td>{{ $licenca->modulo }}</td>
                                    <td>{{ date('d/m/Y', strtotime($licenca->data_activacao)) }}</td>
                                    <td><span class="badge bg-{{ $statusClass }}">{{ $licenca->estado }}</span></td>
                                    <td>
                                        <a href="{{ route('licencas.show', $licenca->id) }}"
                                            class="btn btn-sm btn-outline-secondary" style="border-radius: 15px;">Ver</a>
                                    </td>
                                </tr>
                            @endforeach

                            @if (count($licencasRecentes) == 0)
                                <tr>
                                    <td colspan="7" class="text-center">Nenhuma licença encontrada</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    @if (auth()->user()->level == 4 || auth()->user()->level == 3)
        <div class="row mt-4">
            <div class="col-md-12">
                <!-- Table -->
                <div class="table-container">
                    <div class="d-flex justify-content-between align-items-center mb-4 p-3">
                        <h5 class="mb-0">Parceiros Recentes</h5>
                        <div class="export-buttons">
                            <a href="{{ route('partners.index') }}" class="btn btn-sm btn-outline-secondary"
                                style="border-radius: 15px;">
                                Ver Todas <i class="fas fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Empresa</th>
                                    <th>Responsável</th>
                                    <th>NIF</th>
                                    <th>Nível</th>
                                    <th>Data</th>
                                    <th>Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($parceirosRecentes as $partner)
                                    <tr>
                                        <td>
                                            <div class="fw-bold">{{ $partner->company_name }}</div>
                                        </td>

                                        <td>
                                            {{ $partner->responsible_name }}
                                        </td>

                                        <td>
                                            {{ $partner->nif ?? 'N/A' }}
                                        </td>

                                        <td>
                                            @php
                                                $nivel = $partner->user->level == 1 ? '2' : '1';
                                            @endphp
                                            <span class="badge bg-primary" style="border-radius: 8px;">Nível
                                                {{ $nivel }}</span>
                                        </td>

                                        <td>
                                            {{ \Carbon\Carbon::parse($partner->created_at)->format('d/m/Y') }}
                                        </td>

                                        <td>
                                            <a href="{{ route('partners.show', $partner->id) }}"
                                                class="btn btn-sm btn-outline-secondary"
                                                style="border-radius: 15px;">Ver</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="10" class="text-center py-4">
                                            <div class="d-flex flex-column align-items-center">
                                                <i class="fas fa-handshake fa-3x text-muted mb-3"></i>
                                                <h5>Nenhum parceiro encontrado</h5>
                                                <p class="text-muted">
                                                    @if (request('search') || request('status') || request('level') || request('city_id'))
                                                        Não foram encontrados parceiros com os filtros aplicados.
                                                        <br>
                                                        <a href="{{ route('partners.index') }}"
                                                            class="btn btn-sm btn-outline-primary mt-2">
                                                            <i class="fas fa-undo me-1"></i> Limpar filtros
                                                        </a>
                                                    @else
                                                        Não há parceiros cadastrados no sistema.
                                                    @endif
                                                </p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>

                    </div>
                </div>
            </div>
        </div>
    @endif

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
                <h5>Localização</h5>
                <canvas id="locationChart" class=""></canvas>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Inicializa todos os gráficos
            //createStatusChart();
            createModulesChart();
            createLocationChart();
        });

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
                            '#9CD9C2',
                            '#36b9cc',
                            '#f6c23e',
                            '#000000',
                            '#858796'
                        ],
                        borderRadius: 10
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

        // Gráfico de Localização
        function createLocationChart() {
            const ctx = document.getElementById('locationChart');
            if (!ctx) return;

            // Preparar dados de localização do banco de dados
            const locationLabels = [
                @foreach ($chartsData['localizacoes'] as $local)
                    "{{ $local['label'] }}",
                @endforeach
            ];

            const locationData = [
                @foreach ($chartsData['localizacoes'] as $local)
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
                            '#000000'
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

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const dontShowAgainKey = 'dontShowIndicarModal';

            // Check if the modal should be shown
            if (!localStorage.getItem(dontShowAgainKey)) {
                if (document.getElementById('indicar')) {
                    document.getElementById('indicar').click();
                }
            }

            // Add event listener to "Don't Show Again" button
            const dontShowAgainButton = document.getElementById('dontShowAgain');
            if (dontShowAgainButton) {
                dontShowAgainButton.addEventListener('click', function() {
                    localStorage.setItem(dontShowAgainKey, 'true');
                });
            }
        });
    </script>
@endsection
