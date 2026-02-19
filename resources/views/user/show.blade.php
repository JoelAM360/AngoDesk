@extends('layouts.layout')

@section('title', 'Detalhes do Usuário')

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

        .user-detail {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
        }

        .user-header {
            padding: 20px;
            border-bottom: 1px solid #eee;
        }

        .user-body {
            padding: 20px;
        }

        .user-avatar {
            width: 120px;
            height: 120px;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: var(--primary-color);
            color: white;
            border-radius: 50%;
            font-size: 3rem;
            font-weight: 600;
            margin: 0 auto;
        }

        .section-title {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
            color: var(--primary-color);
        }

        .detail-label {
            font-weight: 600;
            color: #555;
        }

        .detail-value {
            color: #333;
        }

        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 500;
            display: inline-block;
        }

        .status-active {
            background-color: #dcfce7;
            color: #166534;
        }

        .status-inactive {
            background-color: #fee2e2;
            color: #991b1b;
        }

        .badge-level {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 500;
            display: inline-block;
        }

        .level-3 {
            background-color: #e9d5ff;
            color: #6b21a8;
        }

        .level-4 {
            background-color: #fbcfe8;
            color: #9d174d;
        }

        .header-actions .btn {
            padding: 8px 20px;
            border-radius: 6px;
            margin-left: 10px;
        }
    </style>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">Detalhes do Usuário</h4>
        <div class="header-actions">
            <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Voltar
            </a>
            <a href="{{ route('users.edit', $user->id) }}" class="btn btn-outline-primary">
                <i class="fas fa-edit me-2"></i>Editar
            </a>
            <button class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteModal">
                <i class="fas fa-trash me-2"></i>Excluir
            </button>
        </div>
    </div>

    <div class="user-detail">
        <div class="user-header">
            <div class="row align-items-center">
                <div class="col-md-2 text-center">
                    <div class="user-avatar">
                        {{ substr($user->name, 0, 1) }}
                    </div>
                </div>
                <div class="col-md-8">
                    <h3 class="mb-2">{{ $user->name }}</h3>
                    <div class="d-flex flex-wrap gap-3 mb-2">
                        <span class="status-badge {{ $user->active ? 'status-active' : 'status-inactive' }}">
                            {{ $user->active ? 'Ativo' : 'Inativo' }}
                        </span>
                        <span class="badge-level level-{{ $user->level }}">
                            {{ $user->level_text }}
                        </span>
                        <span class="text-muted">
                            <i class="fas fa-calendar-alt me-1"></i> Registrado em {{ \Carbon\Carbon::parse($user->created_at)->format('d/m/Y') }}
                        </span>
                    </div>
                    <div class="text-muted">
                        <i class="fas fa-envelope me-1"></i> {{ $user->email }}
                        @if($user->phone)
                            <span class="mx-2">|</span>
                            <i class="fas fa-phone me-1"></i> {{ $user->phone }}
                        @endif
                    </div>
                </div>
                <div class="col-md-2 text-end">
                    <form action="{{ route('users.toggle-status', $user->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-sm btn-{{ $user->active ? 'warning' : 'success' }}">
                            <i class="fas fa-{{ $user->active ? 'ban' : 'check' }} me-1"></i>
                            {{ $user->active ? 'Desativar' : 'Ativar' }}
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="user-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="section-title">
                        <i class="fas fa-user me-2"></i>Informações Pessoais
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="detail-label">Nome Completo</div>
                            <div class="detail-value">{{ $user->name }}</div>
                        </div>
                        <div class="col-md-6">
                            <div class="detail-label">Gênero</div>
                            <div class="detail-value">
                                @if($user->gender == 'M')
                                    Masculino
                                @elseif($user->gender == 'F')
                                    Feminino
                                @elseif($user->gender == 'O')
                                    Outro
                                @else
                                    Não informado
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="detail-label">Data de Nascimento</div>
                            <div class="detail-value">
                                {{ $user->birth_date ? \Carbon\Carbon::parse($user->birth_date)->format('d/m/Y') : 'Não informada' }}
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="detail-label">Nacionalidade</div>
                            <div class="detail-value">{{ $user->nationality ?? 'Não informada' }}</div>
                        </div>
                    </div>

                    <div class="section-title">
                        <i class="fas fa-envelope me-2"></i>Informações de Contato
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="detail-label">E-mail</div>
                            <div class="detail-value">{{ $user->email }}</div>
                        </div>
                        <div class="col-md-6">
                            <div class="detail-label">Telefone</div>
                            <div class="detail-value">{{ $user->phone ?? 'Não informado' }}</div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="section-title">
                        <i class="fas fa-map-marker-alt me-2"></i>Endereço
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-12">
                            <div class="detail-label">Endereço Completo</div>
                            <div class="detail-value">{{ $user->address ?? 'Não informado' }}</div>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="detail-label">Bairro</div>
                            <div class="detail-value">{{ $user->neighborhood ?? 'Não informado' }}</div>
                        </div>
                        <div class="col-md-6">
                            <div class="detail-label">Nº Casa</div>
                            <div class="detail-value">{{ $user->house_number ?? 'Não informado' }}</div>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="detail-label">Cidade</div>
                            <div class="detail-value">{{ $user->city ?? 'Não informada' }}</div>
                        </div>
                        <div class="col-md-6">
                            <div class="detail-label">Província</div>
                            <div class="detail-value">{{ ucfirst($user->province) ?? 'Não informada' }}</div>
                        </div>
                    </div>

                    <div class="section-title">
                        <i class="fas fa-shield-alt me-2"></i>Informações da Conta
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="detail-label">Nível de Acesso</div>
                            <div class="detail-value">
                                <span class="badge-level level-{{ $user->level }}">
                                    {{ $user->level_text }}
                                </span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="detail-label">Status da Conta</div>
                            <div class="detail-value">
                                <span class="status-badge {{ $user->active ? 'status-active' : 'status-inactive' }}">
                                    {{ $user->active ? 'Ativo' : 'Inativo' }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de Confirmação de Exclusão -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteModalLabel">Confirmar Exclusão</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                </div>
                <div class="modal-body">
                    <p>Tem certeza que deseja excluir o usuário:</p>
                    <div class="d-flex align-items-center mt-3 mb-3 p-2 bg-light rounded">
                        <div class="d-flex justify-content-center align-items-center me-3" style="width: 40px; height: 40px; background-color: var(--primary-color); color: white; border-radius: 50%; font-weight: 600;">
                            {{ substr($user->name, 0, 1) }}
                        </div>
                        <div>
                            <strong>{{ $user->name }}</strong><br>
                            <small class="text-muted">{{ $user->email }}</small>
                        </div>
                    </div>
                    <p class="text-danger mt-2">Esta ação não pode ser desfeita.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <form action="{{ route('users.destroy', $user->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Excluir</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Inicializar tooltips
            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(function(tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        });
    </script>
@endsection