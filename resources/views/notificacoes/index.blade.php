@extends('layouts.layout')

@section('title', 'Lista de Notificação')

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
                background-color: white;
                padding: 15px;
                margin-bottom: 20px;
                border-radius: 10px;
                box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            }
        </style>
        <div class="user-table">
            <div class="d-flex justify-content-between align-items-center p-4 border-bottom">
                <div>
                    <h4 class="mb-1">Gestão de Notificações</h4>
                    <p class="text-muted mb-0">Gerencie todos as notificações do sistema</p>
                </div>
                <a class="btn btn-custom" href="{{ route('notificacoes.create') }}">
                    <i class="fas fa-plus me-2"></i>Nova Notificação
                </a>
            </div>

            <div class="table-responsive">

                <!-- Mensagens de feedback -->
                <div class="alert-container">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>Por favor, corrija os seguintes erros:</strong>
                            <ul class="mb-0 mt-2">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
                        </div>
                    @endif
                </div>
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Título</th>
                            <th>Motivo</th>
                            <th>Email</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($notificacoes as $notificacao)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $notificacao->titulo }}</td>
                                <td>{{ $notificacao->motivo }}</td>
                                <td>{{ $notificacao->email }}</td>
                                <td>
                                    <a href="{{ route('notificacoes.edit', $notificacao->id) }}" class="btn btn-warning">Editar</a>
                                    <form action="{{ route('notificacoes.destroy', $notificacao->id) }}" method="POST"
                                        style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">Excluir</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>


@endsection