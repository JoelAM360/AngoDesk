@extends('layouts.layout')

@section('title', 'Usuários')

@section('page-title', 'Usuários')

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

        .top-bar {
            background-color: white;
            padding: 15px;
            margin-bottom: 25px;
            border-radius: 10px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .search-box {
            max-width: 500px;
            margin: 0 auto;
        }

        .search-box .input-group {
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .user-table {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
        }

        .form-container {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            padding: 25px;
        }

        .btn-custom {
            background-color: var(--primary-color);
            color: white;
            border-radius: 6px;
            padding: 8px 16px;
            transition: all 0.2s ease;
        }

        .btn-custom:hover {
            background-color: var(--accent-color);
            color: white;
            transform: translateY(-1px);
        }

        .table th {
            background-color: var(--secondary-color);
            color: var(--text-color);
            font-weight: 600;
            padding: 12px;
        }

        .table td {
            padding: 12px;
            vertical-align: middle;
        }

        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 500;
        }

        .status-active {
            background-color: #dcfce7;
            color: #166534;
        }

        .status-inactive {
            background-color: #fee2e2;
            color: #991b1b;
        }

        .action-buttons button {
            padding: 6px 12px;
            margin: 0 2px;
        }

        .modal-content {
            border-radius: 12px;
            border: none;
        }

        .modal-header {
            background-color: var(--secondary-color);
            border-radius: 12px 12px 0 0;
        }

        .form-control,
        .form-select {
            border-radius: 6px;
            padding: 10px 12px;
            border-color: #e2e8f0;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .toast-container {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 1050;
        }

        .loading-spinner {
            width: 100%;
            height: 100%;
            position: fixed;
            top: 0;
            left: 0;
            background-color: rgba(255, 255, 255, 0.8);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }

        .spinner-border {
            width: 3rem;
            height: 3rem;
        }

        .badge-level {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 500;
        }

        .level-3 {
            background-color: #e9d5ff;
            color: #6b21a8;
        }

        .level-4 {
            background-color: #fbcfe8;
            color: #9d174d;
        }

        .filter-bar {
            background-color: var(--bg-gray);
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 10px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        /* Estilos para dispositivos móveis */
        @media (max-width: 768px) {
            .filter-bar {
                padding: 10px;
            }

            .filter-bar .d-flex {
                flex-direction: column;
                gap: 10px !important;
            }

            .filter-bar .flex-grow-1 {
                flex-grow: 1 !important;
                width: 100%;
            }

            /* Header da tabela responsivo */
            .user-table .d-flex {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }

            .user-table .d-flex .btn-custom {
                width: 100%;
            }

            /* Tabela em formato de cards para mobile */
            .table-responsive {
                border: none;
            }

            .table,
            .table thead,
            .table 4,
            .table th,
            .table td,
            .table tr {
                display: block;
            }

            .table thead tr {
                position: absolute;
                top: -9999px;
                left: -9999px;
            }

            .table tr {
                border: 1px solid #ccc;
                margin-bottom: 15px;
                padding: 10px;
                border-radius: 8px;
                background-color: #fff;
                box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            }

            .table td {
                border: none;
                position: relative;
                padding: 8px 8px 8px 50%;
                text-align: left;
            }

            .table td:before {
                content: attr(data-label);
                position: absolute;
                left: 6px;
                width: 45%;
                padding-right: 10px;
                white-space: nowrap;
                font-weight: bold;
                color: var(--text-color);
            }

            .btn-group {
                display: flex;
                flex-wrap: wrap;
                gap: 5px;
                justify-content: flex-end;
            }

            .btn-group .btn {
                flex: 1;
                min-width: 40px;
            }

            /* Ajustes para botões de ação */
            .action-buttons button {
                margin: 2px;
            }

            /* Modal responsivo */
            .modal-dialog {
                margin: 10px;
            }

            /* Avatar menor em mobile */
            .avatar {
                width: 35px;
                height: 35px;
            }

            .avatar-text {
                font-size: 0.875rem;
            }
        }

        /* Tablet - Portrait */
        @media (min-width: 768px) and (max-width: 991px) {
            .filter-bar .d-flex {
                flex-wrap: wrap;
                gap: 15px !important;
            }

            .filter-bar .flex-grow-1 {
                flex: 1 1 calc(50% - 10px);
            }

            .table th,
            .table td {
                padding: 10px 8px;
                font-size: 0.9rem;
            }

            .btn-group .btn {
                padding: 4px 8px;
            }
        }

        /* Landscape mobile */
        @media (max-width: 767px) and (orientation: landscape) {
            .filter-bar .d-flex {
                flex-direction: row;
                flex-wrap: wrap;
            }

            .filter-bar .flex-grow-1 {
                flex: 1 1 calc(50% - 10px);
            }
        }

        /* Telas muito pequenas */
        @media (max-width: 576px) {
            .container-fluid {
                padding: 10px;
            }

            .user-table,
            .filter-bar {
                margin: 10px 0;
                border-radius: 8px;
            }

            .form-container {
                padding: 15px;
            }

            .btn-custom {
                padding: 10px 15px;
                font-size: 0.9rem;
            }

            .status-badge,
            .badge-level {
                font-size: 0.75rem;
                padding: 4px 8px;
            }
        }

        /* Melhorias para telas grandes */
        @media (min-width: 1200px) {
            .filter-bar .d-flex {
                max-width: 1200px;
                margin: 0 auto;
            }

            .user-table {
                max-width: 1200px;
                margin: 0 auto 30px auto;
            }
        }

        /* Ajustes para impressão */
        @media print {

            .filter-bar,
            .btn-group,
            .modal,
            .loading-spinner {
                display: none !important;
            }

            .table {
                font-size: 12px;
            }

            .user-table {
                box-shadow: none;
            }
        }
    </style>

    <!-- Filtros opcionais -->
    <div class="filter-bar">
        <div class="row">
            <div class="col-md-12">
                <form action="{{ route('users.index') }}" method="GET" class="d-flex flex-wrap gap-3">
                    <div class="flex-grow-1">
                        <div class="input-group">
                            <input type="text" class="form-control" name="search" id="input-pesquisa"
                                placeholder="Pesquisar por nome, e-mail ou telefone" value="{{ request('search') }}">
                            <button class="btn btn-outline-secondary" type="submit" id="button-search">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>
                    <div class="flex-grow-1">
                        <select name="status" class="form-select">
                            <option value="">Todos os Status</option>
                            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Ativos</option>
                            <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inativos</option>
                        </select>
                    </div>
                    <div class="flex-grow-1">
                        <select name="level" class="form-select">
                            <option value="">Todos os Níveis</option>
                            <option value="3" {{ request('level') == '3' ? 'selected' : '' }}>Nível 3</option>
                            <option value="4" {{ request('level') == '4' ? 'selected' : '' }}>Nível 4</option>
                        </select>
                    </div>
                    <div>
                        <button type="submit" class="btn btn-custom">
                            <i class="fas fa-filter me-2"></i>Filtrar
                        </button>
                        @if(request('search') || request('status') || request('level'))
                            <a href="{{ route('users.index') }}" class="btn btn-outline-secondary ms-2">
                                <i class="fas fa-times me-2"></i>Limpar
                            </a>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- User List -->
    <div class="user-table">
        <div class="d-flex justify-content-between align-items-center p-4 border-bottom">
            <div>
                <h4 class="mb-1">Gestão de Usuários</h4>
                <p class="text-muted mb-0">Gerencie todos os usuários do sistema</p>
            </div>
            <a class="btn btn-custom" href="{{ route('users.create') }}">
                <i class="fas fa-plus me-2"></i>Novo Usuário
            </a>
        </div>

        <!-- Mensagens de feedback -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mx-4 mt-3" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show mx-4 mt-3" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Nome Completo</th>
                        <th>Contato</th>
                        <th>Localização</th>
                        <th>Data de Nascimento</th>
                        <th>Nível</th>
                        <th>Status</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td data-label="Nome Completo">
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-3 bg-light rounded-circle">
                                        <span class="avatar-text">{{ substr($user->name, 0, 1) }}</span>
                                    </div>
                                    <div>
                                        <div class="fw-bold">{{ $user->name }}</div>
                                    </div>
                                </div>
                            </td>
                            <td data-label="Contato">
                                <div>{{ $user->email }}</div>
                                @if($user->phone)
                                    <small class="text-muted">{{ $user->phone }}</small>
                                @endif
                            </td>
                            <td data-label="Localização">
                                @if($user->city)
                                    {{ ucfirst($user->city) }}, {{ ucfirst($user->province) }}
                                @elseif($user->province)
                                    {{ ucfirst($user->province) }}
                                @else
                                    <span class="text-muted">N/A</span>
                                @endif
                            </td>
                            <td data-label="Data de Nascimento">
                                {{ $user->birth_date ? \Carbon\Carbon::parse($user->birth_date)->format('d/m/Y') : 'N/A' }}
                            </td>
                            <td data-label="Nível">
                                <span class="badge-level level-{{ $user->level }}">
                                    Nível {{ $user->level }}
                                </span>
                            </td>
                            <td data-label="Status">
                                <span class="status-badge {{ $user->active ? 'status-active' : 'status-inactive' }}">
                                    {{ $user->active ? 'Ativo' : 'Inativo' }}
                                </span>
                            </td>
                            <td data-label="Ações">
                                <div class="btn-group">
                                    <a href="{{ route('users.show', $user->id) }}" class="btn btn-sm btn-outline-info"
                                        title="Visualizar">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('users.edit', $user->id) }}" class="btn btn-sm btn-outline-primary"
                                        title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('users.toggle-status', $user->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                            class="btn btn-sm btn-outline-{{ $user->active ? 'warning' : 'success' }}"
                                            title="{{ $user->active ? 'Desativar' : 'Ativar' }}">
                                            <i class="fas fa-{{ $user->active ? 'ban' : 'check' }}"></i>
                                        </button>
                                    </form>
                                    <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal"
                                        data-bs-target="#deleteModal{{ $user->id }}" title="Excluir">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>

                                <!-- Modal de Confirmação de Exclusão -->
                                <div class="modal fade" id="deleteModal{{ $user->id }}" tabindex="-1"
                                    aria-labelledby="deleteModalLabel{{ $user->id }}" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="deleteModalLabel{{ $user->id }}">Confirmar Exclusão
                                                </h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="Fechar"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p>Tem certeza que deseja excluir o usuário:</p>
                                                <div class="d-flex align-items-center mt-3 mb-3 p-2 bg-light rounded">
                                                    <div class="avatar avatar-sm me-3 bg-primary rounded-circle text-white">
                                                        <span class="avatar-text">{{ substr($user->name, 0, 1) }}</span>
                                                    </div>
                                                    <div>
                                                        <strong>{{ $user->name }}</strong><br>
                                                        <small class="text-muted">{{ $user->email }}</small>
                                                    </div>
                                                </div>
                                                <p class="text-danger mt-2">Esta ação não pode ser desfeita.</p>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-bs-dismiss="modal">Cancelar</button>
                                                <form action="{{ route('users.destroy', $user->id) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger">Excluir</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <div class="d-flex flex-column align-items-center">
                                    <i class="fas fa-users fa-3x text-muted mb-3"></i>
                                    <h5>Nenhum usuário encontrado</h5>
                                    <p class="text-muted">
                                        @if(request('search') || request('status') || request('level'))
                                            Não foram encontrados usuários correspondentes aos filtros aplicados.
                                            <br>
                                            <a href="{{ route('users.index') }}" class="btn btn-sm btn-outline-primary mt-2">
                                                <i class="fas fa-undo me-1"></i> Limpar filtros
                                            </a>
                                        @else
                                            Não há usuários cadastrados no sistema.
                                        @endif
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="d-flex justify-content-between align-items-center p-3 flex-wrap">
            <div class="text-muted">
                Mostrando {{ $users->count() }} de {{ $users->total() }} usuários
            </div>
            <div>
                {{ $users->links() }}
            </div>
        </div>
    </div>

    <!-- Loading Spinner -->
    <div class="loading-spinner">
        <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Carregando...</span>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Inicializar tooltips
            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });

            // Efeito fade out para alertas
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function (alert) {
                setTimeout(function () {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }, 5000);
            });

            // Filtro reativo de usuários
            const input = document.getElementById('input-pesquisa');
            const rows = document.querySelectorAll('tbody tr');

            input.addEventListener('keyup', function () {
                const search = input.value.toLowerCase();

                rows.forEach(row => {
                    const rowText = row.innerText.toLowerCase();
                    if (rowText.includes(search)) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            });
        });
    </script>
@endsection