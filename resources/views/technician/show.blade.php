@extends('layouts.layout')

@section('title', 'Detalhes do Técnico')@section('content')
    <style>
        .header-actions {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .header-actions .btn {
            padding: 8px 20px;
            border-radius: 20px;
        }

        .info-card {
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
        }

        .info-card .card-header {
            background-color: #f8f9fa;
            border-bottom: 1px solid #dee2e6;
            padding: 15px 20px;
        }

        .info-card .card-header h5 {
            margin-bottom: 0;
            font-weight: 600;
        }

        .info-label {
            font-weight: 600;
            color: #495057;
        }

        .status-badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
            display: inline-block;
        }

        .status-active {
            background-color: #d1e7dd;
            color: #0f5132;
        }

        .status-inactive {
            background-color: #f8d7da;
            color: #842029;
        }

        .licenses-table {
            margin-top: 20px;
        }
    </style>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="mb-0">Detalhes do Técnico</h4>
            <p class="text-muted mb-0">Informações completas do técnico</p>
        </div>
        <div class="header-actions">
            @if(Auth::user()->hasPermission('edit technicians'))
                <a href="{{ route('technicians.edit', $technician->id) }}" class="btn btn-primary">
                    <i class="fas fa-edit me-2"></i>Editar
                </a>
            @endif
            <a href="{{ route('technicians.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Voltar
            </a>
        </div>
    </div>

    <!-- Mensagens de feedback -->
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

    <div class="row">
        <!-- Informações do Usuário -->
        <div class="col-md-6">
            <div class="info-card">
                <div class="card-header">
                    <h5><i class="fas fa-user-alt me-2"></i>Informações Pessoais</h5>
                </div>
                <div class="card-body p-4">
                    <div class="row mb-3">
                        <div class="col-md-12 text-center mb-4">
                            <div style="width: 100px; height: 100px; background-color: #e9ecef; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 10px;">
                                <i class="fas fa-user-tie fa-3x text-secondary"></i>
                            </div>
                            <h4>{{ $technician->user->name }}</h4>
                            <span class="status-badge {{ $technician->active ? 'status-active' : 'status-inactive' }}">
                                {{ $technician->active ? 'Ativo' : 'Inativo' }}
                            </span>
                        </div>

                        <div class="col-md-6 mb-3">
                            <p class="info-label mb-1">E-mail:</p>
                            <p>{{ $technician->user->email }}</p>
                        </div>

                        <div class="col-md-6 mb-3">
                            <p class="info-label mb-1">Telefone:</p>
                            <p>{{ $technician->user->phone ?: 'Não informado' }}</p>
                        </div>

                        <div class="col-md-6 mb-3">
                            <p class="info-label mb-1">BI:</p>
                            <p>{{ $technician->bi ?: 'Não informado' }}</p>
                        </div>

                        <div class="col-md-6 mb-3">
                            <p class="info-label mb-1">Data de Cadastro:</p>
                            <p>{{ $technician->created_at->format('d/m/Y H:i') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Informações do Sistema -->
        <div class="col-md-6">
            <div class="info-card">
                <div class="card-header">
                    <h5><i class="fas fa-cogs me-2"></i>Informações do Sistema</h5>
                </div>
                <div class="card-body p-4">
                    <div class="row mb-3">
                        <div class="col-md-6 mb-3">
                            <p class="info-label mb-1">ID do Técnico:</p>
                            <p>{{ $technician->id }}</p>
                        </div>

                        <div class="col-md-6 mb-3">
                            <p class="info-label mb-1">ID do Usuário:</p>
                            <p>{{ $technician->user_id }}</p>
                        </div>

                        <div class="col-md-6 mb-3">
                            <p class="info-label mb-1">Nível:</p>
                            <p>{{ $technician->user->getLevelTextAttribute() }}</p>
                        </div>

                        <div class="col-md-6 mb-3">
                            <p class="info-label mb-1">Parceiro:</p>
                            <p>{{ $technician->partner->name ?? 'Sem parceiro associado' }}</p>
                        </div>

                        <div class="col-md-6 mb-3">
                            <p class="info-label mb-1">Status da Conta:</p>
                            <p>{{ $technician->user->getStatusTextAttribute() }}</p>
                        </div>

                        <div class="col-md-6 mb-3">
                            <p class="info-label mb-1">Última Atualização:</p>
                            <p>{{ $technician->updated_at->format('d/m/Y H:i') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Licenças Emitidas -->
    <div class="info-card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5><i class="fas fa-file-contract me-2"></i>Licenças Emitidas</h5>
            <button class="btn btn-sm btn-outline-primary" onclick="toggleLicensesTable()">
                <i class="fas fa-filter me-1"></i>Filtrar
            </button>
        </div>
        <div class="card-body">
            <div id="licensesFilter" class="mb-3" style="display: none;">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label for="moduleFilter" class="form-label">Módulo</label>
                        <select class="form-select form-select-sm" id="moduleFilter">
                            <option value="">Todos</option>
                            <option value="comercial">Comercial</option>
                            <option value="restaurante">Restaurante</option>
                            <option value="farmacia">Farmácia</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="statusFilter" class="form-label">Status</label>
                        <select class="form-select form-select-sm" id="statusFilter">
                            <option value="">Todos</option>
                            <option value="active">Ativas</option>
                            <option value="expired">Expiradas</option>
                            <option value="expiring">Prestes a Expirar</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="dateRangeFilter" class="form-label">Período</label>
                        <div class="input-group input-group-sm">
                            <input type="date" class="form-control" id="startDateFilter">
                            <span class="input-group-text">até</span>
                            <input type="date" class="form-control" id="endDateFilter">
                        </div>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button class="btn btn-sm btn-primary w-100">Aplicar</button>
                    </div>
                </div>
            </div>

            <div class="table-responsive licenses-table">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Cliente</th>
                            <th>Módulo</th>
                            <th>Tipo</th>
                            <th>Emissão</th>
                            <th>Validade</th>
                            <th>Status</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Se houver conectividade com o modelo License, substituir isso por um loop real -->
                        <tr>
                            <td colspan="8" class="text-center py-4">
                                <div class="d-flex flex-column align-items-center">
                                    <i class="fas fa-file-alt fa-3x text-muted mb-3"></i>
                                    <h5 class="text-muted">Nenhuma licença encontrada</h5>
                                    <p class="text-muted">Este técnico ainda não emitiu nenhuma licença.</p>
                                </div>
                            </td>
                        </tr>

                        <!-- Isso seria um exemplo de linha quando houver dados -->
                        <!--
                        <tr>
                            <td>123</td>
                            <td>Empresa Exemplo</td>
                            <td>Comercial</td>
                            <td>Desktop</td>
                            <td>01/10/2024</td>
                            <td>01/10/2025</td>
                            <td>
                                <span class="status-badge status-active">Ativa</span>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <a href="#" class="btn btn-outline-primary"><i class="fas fa-eye"></i></a>
                                    <a href="#" class="btn btn-outline-secondary"><i class="fas fa-print"></i></a>
                                </div>
                            </td>
                        </tr>
                        -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection

@section('scripts')
    <script>
        function toggleLicensesTable() {
            const filterSection = document.getElementById('licensesFilter');
            if (filterSection.style.display === 'none') {
                filterSection.style.display = 'block';
            } else {
                filterSection.style.display = 'none';
            }
        }
    </script>
@endsection