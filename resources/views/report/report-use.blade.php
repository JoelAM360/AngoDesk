@extends('layouts.layout')

@section('title', 'Relatório de Uso de Parceiros')

@section('content')
<style>
    :root {
        --primary-color: #2563eb;
        --secondary-color: #f8fafc;
        --accent-color: #3b82f6;
        --success-color: #22c55e;
        --danger-color: #ef4444;
        --warning-color: #f59e0b;
        --text-color: #1e293b;
    }

    .report-container {
        background-color: white;
        border-radius: 10px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        padding: 25px;
        margin-bottom: 30px;
    }

    .filter-section {
        background-color: #f8fafc;
        padding: 20px;
        border-radius: 8px;
        margin-bottom: 25px;
    }

    .chart-container {
        height: 300px;
        margin-bottom: 30px;
    }

    .stat-card {
        background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
        border-radius: 10px;
        border-left: 4px solid var(--primary-color);
        padding: 20px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        height: 100%;
        transition: transform 0.2s;
    }

    .stat-card:hover {
        transform: translateY(-3px);
    }

    .stat-value {
        font-size: 1.8rem;
        font-weight: 600;
        color: var(--primary-color);
        margin: 10px 0;
    }

    .stat-label {
        font-size: 0.9rem;
        color: #6c757d;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .stat-icon {
        float: right;
        font-size: 2.5rem;
        color: rgba(37, 99, 235, 0.1);
    }

    .table th {
        background-color: var(--secondary-color);
        color: var(--text-color);
        font-weight: 600;
    }

    .partner-usage-table th {
        position: sticky;
        top: 0;
        z-index: 10;
    }

    .session-detail {
        font-size: 0.85rem;
        color: #6c757d;
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-0">Relatório de Uso de Parceiros</h4>
        <p class="text-muted mb-0">Analise o tempo de uso e engajamento dos parceiros no sistema</p>
    </div>
    @if($reportData)
    <div>
        <form action="{{ route('reports.usage.export') }}" method="GET" class="d-inline">
            <input type="hidden" name="start_date" value="{{ $startDate }}">
            <input type="hidden" name="end_date" value="{{ $endDate }}">
            @if($partnerId)
            <input type="hidden" name="partner_id" value="{{ $partnerId }}">
            @endif
            <button type="submit" class="btn btn-outline-success">
                <i class="fas fa-file-csv me-2"></i>Exportar CSV
            </button>
        </form>
    </div>
    @endif
</div>

<div class="report-container">
    <!-- Filtros -->
    <div class="filter-section">
        <form action="{{ route('reports.usage') }}" method="GET">
            <div class="row">
                <div class="col-md-3">
                    <div class="mb-3">
                        <label for="partner_id" class="form-label">Parceiro</label>
                        <select name="partner_id" id="partner_id" class="form-select">
                            <option value="">Todos os Parceiros</option>
                            @foreach($partners as $p)
                            <option value="{{ $p->id }}" {{ $partnerId == $p->id ? 'selected' : '' }}>
                                {{ $p->company_name }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-3">
                        <label for="start_date" class="form-label">Data Inicial</label>
                        <input type="date" class="form-control" id="start_date" name="start_date" value="{{ $startDate }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-3">
                        <label for="end_date" class="form-label">Data Final</label>
                        <input type="date" class="form-control" id="end_date" name="end_date" value="{{ $endDate }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-3">
                        <label for="report_type" class="form-label">Tipo de Relatório</label>
                        <select name="report_type" id="report_type" class="form-select">
                            <option value="summary" {{ $reportType == 'summary' ? 'selected' : '' }}>Resumo</option>
                            <option value="daily" {{ $reportType == 'daily' ? 'selected' : '' }}>Detalhado por Dia</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="text-center">
                <button type="submit" name="generate_report" value="1" class="btn btn-primary px-4">
                    <i class="fas fa-chart-line me-2"></i>Gerar Relatório
                </button>
            </div>
        </form>
    </div>

    @if($reportData)
        @if($partnerId)
            <!-- Relatório de um parceiro específico -->
            <h5>
                Relatório de Uso: <strong>{{ $reportData['partner']->company_name }}</strong>
                <span class="text-muted ms-2 small">
                    ({{ $reportData['period']['start'] }} até {{ $reportData['period']['end'] }})
                </span>
            </h5>
            <hr>

            <!-- Cards de estatísticas resumidas -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-sign-in-alt"></i>
                        </div>
                        <div class="stat-label">Total de Sessões</div>
                        <div class="stat-value">{{ $reportData['summary']['total_sessions'] }}</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="stat-label">Tempo Total</div>
                        <div class="stat-value">{{ $reportData['summary']['formatted_total_time'] }}</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-stopwatch"></i>
                        </div>
                        <div class="stat-label">Tempo Médio por Sessão</div>
                        <div class="stat-value">{{ $reportData['summary']['formatted_avg_session_time'] }}</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-calendar-week"></i>
                        </div>
                        <div class="stat-label">Dia Mais Ativo</div>
                        <div class="stat-value" style="font-size: 1.4rem;">{{ $reportData['summary']['most_active_day'] }}</div>
                    </div>
                </div>
            </div>

            <!-- Gráficos -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h6 class="mb-0">Distribuição por Hora do Dia</h6>
                        </div>
                        <div class="card-body">
                            <div class="chart-container" id="hourlyChart"></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h6 class="mb-0">Distribuição por Dia da Semana</h6>
                        </div>
                        <div class="card-body">
                            <div class="chart-container" id="weekdayChart"></div>
                        </div>
                    </div>
                </div>
            </div>

            @if($reportType == 'daily' && count($reportData['daily_stats']) > 0)
                <!-- Gráfico de uso diário -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h6 class="mb-0">Tempo de Uso Diário</h6>
                    </div>
                    <div class="card-body">
                        <div class="chart-container" id="dailyUsageChart"></div>
                    </div>
                </div>

                <!-- Tabela de estatísticas diárias -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h6 class="mb-0">Estatísticas Diárias</h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>Data</th>
                                        <th>Sessões</th>
                                        <th>Tempo Total</th>
                                        <th>Tempo Médio/Sessão</th>
                                        <th>Hora Pico</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($reportData['daily_stats'] as $day)
                                    <tr>
                                        <td>{{ \Carbon\Carbon::parse($day['date'])->format('d/m/Y') }}</td>
                                        <td>{{ $day['total_sessions'] }}</td>
                                        <td>{{ $day['total_time'] }}</td>
                                        <td>{{ $day['avg_session_time'] }}</td>
                                        <td>{{ $day['peak_hour'] }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Sessões recentes -->
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0">Sessões Recentes</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Início</th>
                                    <th>Fim</th>
                                    <th>Duração</th>
                                    <th>IP</th>
                                    <th>Dispositivo</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($reportData['recent_sessions'] as $session)
                                <tr>
                                    <td>{{ $session->session_start->format('d/m/Y H:i:s') }}</td>
                                    <td>
                                        @if($session->session_end)
                                            {{ $session->session_end->format('d/m/Y H:i:s') }}
                                        @else
                                            <span class="badge bg-success">Sessão Ativa</span>
                                        @endif
                                    </td>
                                    <td>{{ $session->formatted_duration }}</td>
                                    <td>{{ $session->ip_address }}</td>
                                    <td>
                                        <small class="session-detail">{{ Str::limit($session->user_agent, 50) }}</small>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center">Nenhuma sessão registrada no período.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        @else
            <!-- Relatório comparativo de todos os parceiros -->
            <h5>
                Relatório Comparativo de Parceiros
                <span class="text-muted ms-2 small">
                    ({{ $reportData['period']['start'] }} até {{ $reportData['period']['end'] }})
                </span>
            </h5>
            <hr>

            <!-- Gráficos comparativos -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h6 class="mb-0">Top 10 - Tempo Total de Uso (horas)</h6>
                        </div>
                        <div class="card-body">
                            <div class="chart-container" id="usageComparisonChart"></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h6 class="mb-0">Top 10 - Engajamento Semanal Médio (horas)</h6>
                        </div>
                        <div class="card-body">
                            <div class="chart-container" id="weeklyEngagementChart"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabela comparativa de parceiros -->
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0">Estatísticas de Uso por Parceiro</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive" style="max-height: 600px;">
                        <table class="table table-striped table-hover partner-usage-table">
                            <thead>
                                <tr>
                                    <th>Parceiro</th>
                                    <th>Sessões</th>
                                    <th>Tempo Total</th>
                                    <th>Tempo Médio/Sessão</th>
                                    <th>Engajamento Semanal</th>
                                    <th>Hora Pico</th>
                                    <th>Dia Mais Ativo</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($reportData['partner_stats'] as $stat)
                                <tr>
                                    <td>
                                        <a href="{{ route('reports.usage', ['partner_id' => $stat['partner']->id, 'start_date' => $startDate, 'end_date' => $endDate, 'generate_report' => 1]) }}">
                                            {{ $stat['partner']->company_name }}
                                        </a>
                                    </td>
                                    <td>{{ $stat['total_sessions'] }}</td>
                                    <td>{{ $stat['total_time'] }}</td>
                                    <td>{{ $stat['avg_session_time'] }}</td>
                                    <td>{{ $stat['weekly_engagement_hours'] }} h</td>
                                    <td>{{ $stat['peak_hour'] }}</td>
                                    <td>{{ $stat['most_active_day'] }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center">Nenhum dado de uso registrado no período.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif
    @else
        <!-- Mensagem inicial -->
        <div class="text-center py-5">
            <i class="fas fa-chart-line fa-4x text-muted mb-3"></i>
            <h5>Selecione os filtros e clique em "Gerar Relatório"</h5>
            <p class="text-muted">
                Use os filtros acima para gerar um relatório detalhado sobre o uso do sistema pelos parceiros.
            </p>
        </div>
    @endif
</div>
@endsection

@section('scripts')
@if($reportData && $chartData)
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Configuração de cores
        const primaryColor = '#2563eb';
        const secondaryColor = '#3b82f6';
        const accentColor = '#93c5fd';
        
        @if($partnerId)
            // Gráfico de distribuição por hora do dia
            const hourlyCtx = document.getElementById('hourlyChart').getContext('2d');
            new Chart(hourlyCtx, {
                type: 'bar',
                data: {
                    labels: {!! json_encode(array_column($chartData['hourly'], 'hour')) !!},
                    datasets: [{
                        label: 'Tempo de Uso (horas)',
                        data: {!! json_encode(array_column($chartData['hourly'], 'usage')) !!},
                        backgroundColor: primaryColor,
                        borderColor: primaryColor,
                        borderWidth: 1
                    }]
                },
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
                                    return `${context.raw} horas`;
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'Tempo (horas)'
                            }
                        }
                    }
                }
            });
            
            // Gráfico de distribuição por dia da semana
            const weekdayCtx = document.getElementById('weekdayChart').getContext('2d');
            new Chart(weekdayCtx, {
                type: 'bar',
                data: {
                    labels: {!! json_encode(array_column($chartData['weekday'], 'day')) !!},
                    datasets: [{
                        label: 'Tempo de Uso (horas)',
                        data: {!! json_encode(array_column($chartData['weekday'], 'usage')) !!},
                        backgroundColor: secondaryColor,
                        borderColor: secondaryColor,
                        borderWidth: 1
                    }]
                },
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
                                    return `${context.raw} horas`;
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'Tempo (horas)'
                            }
                        }
                    }
                }
            });
            
            @if($reportType == 'daily' && isset($chartData['daily']))
                // Gráfico de uso diário
                const dailyCtx = document.getElementById('dailyUsageChart').getContext('2d');
                new Chart(dailyCtx, {
                    type: 'line',
                    data: {
                        labels: {!! json_encode(array_column($chartData['daily'], 'date')) !!},
                        datasets: [{
                            label: 'Tempo de Uso (horas)',
                            data: {!! json_encode(array_column($chartData['daily'], 'usage')) !!},
                            backgroundColor: 'rgba(59, 130, 246, 0.2)',
                            borderColor: primaryColor,
                            borderWidth: 2,
                            tension: 0.1,
                            fill: true
                        }, {
                            label: 'Número de Sessões',
                            data: {!! json_encode(array_column($chartData['daily'], 'sessions')) !!},
                            backgroundColor: 'rgba(16, 185, 129, 0.2)',
                            borderColor: '#10b981',
                            borderWidth: 2,
                            tension: 0.1,
                            yAxisID: 'y1'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        interaction: {
                            mode: 'index',
                            intersect: false,
                        },
                        plugins: {
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        if (context.datasetIndex === 0) {
                                            return `Tempo: ${context.raw} horas`;
                                        } else {
                                            return `Sessões: ${context.raw}`;
                                        }
                                    }
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                title: {
                                    display: true,
                                    text: 'Tempo (horas)'
                                }
                            },
                            y1: {
                                beginAtZero: true,
                                position: 'right',
                                grid: {
                                    drawOnChartArea: false
                                },
                                title: {
                                    display: true,
                                    text: 'Sessões'
                                }
                            }
                        }
                    }
                });
            @endif
            
        @else
            // Gráfico comparativo de uso total
            const usageComparisonCtx = document.getElementById('usageComparisonChart').getContext('2d');
            new Chart(usageComparisonCtx, {
                type: 'bar',
                data: {
                    labels: {!! json_encode(array_column($chartData['usage_by_partner'], 'partner')) !!},
                    datasets: [{
                        label: 'Tempo Total (horas)',
                        data: {!! json_encode(array_column($chartData['usage_by_partner'], 'hours')) !!},
                        backgroundColor: primaryColor,
                        borderColor: primaryColor,
                        borderWidth: 1
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return `${context.raw} horas`;
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'Tempo (horas)'
                            }
                        }
                    }
                }
            });
            
            // Gráfico de engajamento semanal
            const weeklyEngagementCtx = document.getElementById('weeklyEngagementChart').getContext('2d');
            new Chart(weeklyEngagementCtx, {
                type: 'bar',
                data: {
                    labels: {!! json_encode(array_column($chartData['weekly_engagement'], 'partner')) !!},
                    datasets: [{
                        label: 'Engajamento Semanal (horas)',
                        data: {!! json_encode(array_column($chartData['weekly_engagement'], 'hours')) !!},
                        backgroundColor: secondaryColor,
                        borderColor: secondaryColor,
                        borderWidth: 1
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return `${context.raw} horas/semana`;
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'Tempo (horas/semana)'
                            }
                        }
                    }
                }
            });
        @endif
    });
</script>
@endif
@endsection