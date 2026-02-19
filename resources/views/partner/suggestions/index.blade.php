@extends('layouts.layout')

@section('title', 'Parceiros')@section('page-title', 'Parceiros')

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

        .partner-table {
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

        .partner-logo {
            width: 40px;
            height: 40px;
            border-radius: 4px;
            object-fit: contain;
            background-color: #f8f9fa;
        }

        .filter-bar {
            background-color: var(--bg-gray);
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 10px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .badge-level {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 500;
        }

        .level-1 {
            background-color: #dbeafe;
            color: #1e40af;
        }

        .level-2 {
            background-color: #c7d2fe;
            color: #3730a3;
        }

        /* Adicionar no bloco de estilos das views (index.blade.php, show.blade.php) */
        .badge-contract {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 500;
            display: inline-block;
        }

        .contract-active {
            background-color: #d1e7dd;
            color: #0f5132;
        }

        .contract-expiring {
            background-color: #fff3cd;
            color: #664d03;
        }

        .contract-expired {
            background-color: #f8d7da;
            color: #842029;
        }

        .contract-scheduled {
            background-color: #cff4fc;
            color: #055160;
        }

        .contract-none {
            background-color: #e2e3e5;
            color: #41464b;
        }
    </style>

    <!-- Partners List -->
    <div class="partner-table">
        <div class="d-flex justify-content-between align-items-center p-4 border-bottom">
            <div>
                <h4 class="mb-1">Lista de Indicações</h4>
            </div>
            <a class="btn btn-custom" href="{{ route('suggestion.create') }}">
                <i class="fas fa-plus me-2"></i>Novo Indicação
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
                        <th>Nome do Parceiro</th>
                        <th>Empresa</th>
                        <th>Telefone</th>
                        <th>Email</th>
                        <th>Cidade</th>
                        <th>Província</th>
                        <th>Observações</th>
                        <th>Status</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($suggestions as $suggestion)
                        <tr>
                            <td>{{ $suggestion->partner_name }}</td>
                            <td>{{ $suggestion->company_name }}</td>
                            <td>{{ $suggestion->telefone }}</td>
                            <td>{{ $suggestion->email }}</td>
                            <td>{{ $suggestion->city }}</td>
                            <td>{{ $suggestion->provincia }}</td>
                            <td>{{ $suggestion->obs ?? '—' }}</td>
                            <td>
                                @if($suggestion->status === 'aceite')
                                    <span class="badge bg-success">Aprovado</span>
                                @elseif($suggestion->status === 'rejeitado')
                                    <span class="badge bg-danger">Rejeitado</span>
                                @else
                                    <span class="badge bg-warning">Pendente</span>
                                @endif
                            </td>
                            <td>
                                @if (auth()->user()->level == 4 || auth()->user()->level == 3)
                                    @if ($suggestion->status === 'pendente')
                                        <button type="submit" class="btn btn-sm btn-info" data-bs-toggle="modal"
                                            data-bs-target="#statusModal{{ $suggestion->id }}">Validar</button>

                                        <!-- Modal de Alteração de Status -->
                                        <div class="modal fade" id="statusModal{{ $suggestion->id }}" tabindex="-1"
                                            aria-labelledby="statusModalLabel{{ $suggestion->id }}" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="statusModalLabel{{ $suggestion->id }}">
                                                            Confirmar Bónus
                                                        </h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                                                    </div>

                                                    <div class="modal-body">
                                                        Os dados da indicação são válidos?
                                                    </div>

                                                    <div class="modal-footer justify-content-between">
                                                        <form action="{{ route('indicacoes.toggle-status', $suggestion->id) }}" method="POST">
                                                            @csrf
                                                            @method('PATCH')
                                                            <input type="hidden" name="partner_id" value="{{ $suggestion->partner_id }}">
                                                            <button type="submit" class="btn btn-success">Aprovar</button>
                                                        </form>

                                                        <form action="{{ route('indicacoes.reproved-status', $suggestion->id) }}" method="POST">
                                                            @csrf
                                                            @method('PATCH')
                                                            <input type="hidden" name="partner_id" value="{{ $suggestion->partner_id }}">
                                                            <button type="submit" class="btn btn-danger">Reprovar</button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal"
                                            data-bs-target="#deleteModal{{ $suggestion->id }}">Remover</button>

                                        <!-- Modal de Remoção -->
                                        <div class="modal fade" id="deleteModal{{ $suggestion->id }}" tabindex="-1"
                                            aria-labelledby="deleteModalLabel{{ $suggestion->id }}" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="deleteModalLabel{{ $suggestion->id }}">
                                                            Remover Indicação
                                                        </h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        Tem certeza que deseja remover esta indicação?
                                                    </div>
                                                    <div class="modal-footer">
                                                        <form action="{{ route('suggestion.destroy', $suggestion->id) }}" method="POST">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                                            <button type="submit" class="btn btn-danger">Remover</button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endif


                                @endif

                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center text-muted py-4">
                                Nenhuma sugestão registrada até o momento.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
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


            // Find all status toggle checkboxes
            const statusToggles = document.querySelectorAll('[id^="statusToggle"]');

            statusToggles.forEach(function (toggle) {
                // Extract the partner ID from the toggle ID
                const partnerId = toggle.id.replace('statusToggle', '');
                const reasonField = document.getElementById('reasonField' + partnerId);

                // Set initial state
                reasonField.style.display = toggle.checked ? 'none' : 'block';

                // Add event listener to toggle
                toggle.addEventListener('change', function () {
                    // Show reason field when deactivating (unchecked), hide when activating (checked)
                    reasonField.style.display = this.checked ? 'none' : 'block';

                    // Update the label text
                    const label = toggle.nextElementSibling;
                    if (label && label.classList.contains('form-check-label')) {
                        label.textContent = this.checked ? 'Ativar parceiro' : 'Desativar parceiro';
                    }
                });
            });
        });

    </script>
@endsection