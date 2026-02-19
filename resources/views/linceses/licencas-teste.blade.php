@extends('layouts.layout')

@section('title', 'Dashboard')

@section('content')
    <style>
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
        .table-container,
        .chart-container {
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
                @if (auth()->user()->level > 2)
                    <a href="{{ route('licencas.empresas') }}" class="btn btn-info me-2">
                        <i class="fas fa-building me-1"></i> Gerenciar Empresas
                    </a>

                    <div class="dropdown">
                        <button class="btn btn-primary dropdown-toggle" type="button" id="quickActions" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            <i class="fas fa-bolt me-1"></i> Ações Rápidas
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="quickActions">
                            <li><a class="dropdown-item" href="{{ route('licencas.create') }}">Nova Licença</a></li>
                            <li><a class="dropdown-item" href="{{ route('licencas.create') }}?new_empresa=1">Nova Empresa</a>
                            </li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item" href="{{ route('licencas.index') }}">Listar Licenças</a></li>
                            <li><a class="dropdown-item" href="{{ route('licencas.empresas') }}">Listar Empresas</a></li>
                        </ul>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Quick Access and Summary -->
    <div class="row mt-4">
        <div class="col-md-12">
            <!-- Table -->
            <div class="table-container">
                <div class="d-flex justify-content-between align-items-center mb-4 p-3">
                    <h5 class="mb-0">Licenças de Teste</h5>
                    <div class="export-buttons">
                        <form action="{{ route('empresas.empresa-teste') }}" method="GET" class="d-flex">
                            <input type="text" name="search" class="form-control form-control-sm me-2"
                                placeholder="Pesquisar licença pelo nome da empresa ou nif..."
                                value="{{ request('search') }}">
                            <button type="submit" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-search"></i>
                            </button>
                        </form>
                    </div>

                </div>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nome da Empresa</th>
                                <th>Nif</th>
                                <th>Parceiro</th>
                                <th>Módulo</th>
                                <th>Data Registro</th>
                                <th>Status</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody id="licenses-table">
                            @foreach ($licencasRecentes as $licenca)
                                @php
                                    $statusClass = '';
                                    if ($licenca->status == 'Activo') {
                                        $statusClass = 'success';
                                    } elseif ($licenca->status == 'Suspensa' || $licenca->status == 'Bloqueado') {
                                        $statusClass = 'warning';
                                    } elseif ($licenca->status == 'Expirada') {
                                        $statusClass = 'danger';
                                    }
                                @endphp
                                <tr>
                                    <td>{{ $licenca->id_confi }}</td>
                                    <td>{{ $licenca->empresa_nome }}</td>
                                    <td>{{ $licenca->nif }}</td>
                                    <td>{{ $licenca->parceiro }}</td>
                                    <td>{{ $licenca->modulo }}</td>
                                    <td>{{ date('d/m/Y', strtotime($licenca->data_activacao)) }}</td>
                                    <td><span class="badge bg-{{ $statusClass }}">{{ $licenca->status }}</span></td>
                                    <td>
                                        <div class="btn-group">
                                            <a title="Ver Detalhes"
                                                href="{{ route('licencas.extend', $licenca->id_confi) }}"
                                                class="btn btn-sm btn-primary"><i class="fas fa-eye"></i></a>
                                            <a title="Ver Empresa"
                                                href="{{ route('licencas.edit-empresa', $licenca->empresa_id) }}"
                                                class="btn btn-sm btn-info"><i class="fas fa-building"></i></a>
                                            <a title="Bloquear/Desbloquear"
                                                href="{{ route('licencas.edit-empresa', $licenca->empresa_id) }}"
                                                class="btn btn-sm btn-secondary"><i class="fas fa-unlock"></i></a>
                                        </div>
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

                <div class="d-flex justify-content-center mt-4">
                    {{ $licencasRecentes->links() }}
                </div>
            </div>
        </div>

    </div>
@endsection

@section('scripts')

@endsection
