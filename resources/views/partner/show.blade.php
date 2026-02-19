@extends('layouts.layout')

@section('title', 'Detalhes do Parceiro')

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

        .partner-detail {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
        }

        .partner-header {
            padding: 20px;
            border-bottom: 1px solid #eee;
        }

        .partner-footer {
            padding: 20px;
            border-top: 1px solid #eee;
        }

        .partner-body {
            padding: 20px;
        }

        .partner-logo {
            width: 120px;
            height: 120px;
            object-fit: contain;
            background-color: #f8f9fa;
            border-radius: 6px;
            border: 1px solid #eee;
            padding: 5px;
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

        .level-1 {
            background-color: #dbeafe;
            color: #1e40af;
        }

        .level-2 {
            background-color: #c7d2fe;
            color: #3730a3;
        }

        .header-actions .btn {
            padding: 8px 20px;
            border-radius: 6px;
            margin-left: 10px;
        }
    </style>
    
    <style>
    .hover-shadow {
        transition: all 0.3s ease;
    }
    
    .hover-shadow:hover {
        transform: translateY(-5px);
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
    }
    
    .card-header {
        padding: 1rem 1.5rem;
    }
    
    .badge {
        font-weight: 500;
    }
    
    .rounded-3 {
        border-radius: 0.75rem !important;
    }
    
    .rounded-top-3 {
        border-top-left-radius: 0.75rem !important;
        border-top-right-radius: 0.75rem !important;
    }
    </style>

    <div class="d-flex justify-content-between align-items-center mb-4">
        @if (Auth::user()->level != 2 && Auth::user()->level != 1)
            <h4 class="mb-0">Detalhes do Parceiro</h4>
        @else
            <h4 class="mb-0">Meu Perfil de Parceiro</h4>
        @endif
        <div class="header-actions">
            <a href="{{ route('partners.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Voltar
            </a>
            @if (Auth::user()->level != 2 && Auth::user()->level != 1)
                <a href="{{ route('partners.edit', $partner->id) }}" class="btn btn-outline-primary">
                    <i class="fas fa-edit me-2"></i>Editar
                </a>
                <button class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteModal">
                    <i class="fas fa-trash me-2"></i>Excluir
                </button>
            @endif
        </div>
    </div>

    <div class="partner-detail">
        <div class="partner-header">
            <div class="row align-items-center">
                <div class="col-md-2 text-center">
                    @if ($partner->logo)
                        <img src="{{ $partner->logo_url }}" alt="{{ $partner->company_name }}" class="partner-logo">
                    @else
                        <div class="partner-logo d-flex justify-content-center align-items-center">
                            <i class="fas fa-building fa-3x text-muted"></i>
                        </div>
                    @endif
                </div>
                <div class="col-md-8">
                    <h3 class="mb-2">{{ $partner->company_name }}</h3>
                    <div class="d-flex flex-wrap gap-3 mb-2">
                        <span class="status-badge {{ $partner->is_active ? 'status-active' : 'status-inactive' }}">
                            {{ $partner->is_active ? 'Activo' : 'Inactivo' }}
                        </span>
                        <span class="badge-level level-{{ $partner->user->level }}">
                            Nível {{ $partner->user->level == 1 ? '2' : '1' }}
                        </span>
                        <span class="text-muted">
                            <i class="fas fa-calendar-alt me-1"></i> Registrado em
                            {{ $partner->formatted_registration_date }}
                        </span>
                    </div>
                    <div class="text-muted">
                        <i class="fas fa-user me-1"></i> Responsável: {{ $partner->responsible_name }}
                    </div>
                </div>
                @if (Auth::user()->level != 2 && Auth::user()->level != 1)
                    <div class="col-md-2 text-end">
                        <button type="button" class="btn btn-sm btn-{{ $partner->is_active ? 'warning' : 'success' }}"
                            data-bs-toggle="modal" data-bs-target="#statusModal">
                            <i class="fas fa-{{ $partner->is_active ? 'ban' : 'check' }} me-1"></i>
                            {{ $partner->is_active ? 'Desativar' : 'Ativar' }}
                        </button>
                    </div>
                @endif
            </div>
        </div>
        <!-- Modal de Alteração de Status -->
        <div class="modal fade" id="statusModal" tabindex="-1" aria-labelledby="statusModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="statusModalLabel">
                            {{ $partner->is_active ? 'Desativar' : 'Ativar' }} Parceiro
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                    </div>
                    <form action="{{ route('partners.toggle-status', $partner->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <div class="modal-body">
                            <div class="d-flex align-items-center mt-3 mb-3 p-2 bg-light rounded">
                                @if ($partner->logo)
                                    <img src="{{ $partner->logo_url }}" alt="{{ $partner->company_name }}" class="me-3"
                                        style="width: 40px; height: 40px; object-fit: contain;">
                                @else
                                    <div class="me-3 d-flex justify-content-center align-items-center"
                                        style="width: 40px; height: 40px; background-color: #f8f9fa; border-radius: 4px;">
                                        <i class="fas fa-building text-muted"></i>
                                    </div>
                                @endif
                                <div>
                                    <strong>{{ $partner->company_name }}</strong><br>
                                    <small class="text-muted">{{ $partner->responsible_name }}</small>
                                </div>
                            </div>

                            <div class="form-check form-switch mb-3">
                                <input class="form-check-input" type="checkbox" id="statusToggle" name="active"
                                    value="1" {{ $partner->is_active ? '' : 'checked' }}>
                                <label class="form-check-label" for="statusToggle">
                                    {{ $partner->is_active ? 'Desativar parceiro' : 'Ativar parceiro' }}
                                </label>
                            </div>

                            <div class="mb-3" id="reasonField" {{ $partner->is_active ? '' : 'style="display:none"' }}>
                                <label for="deactivation_reason" class="form-label">Motivo da desativação</label>
                                <textarea class="form-control" id="deactivation_reason" name="status_reason" rows="3">{{ $partner->deactivation_reason ?? '' }}</textarea>
                            </div>

                            @if ($partner->is_active)
                                <p class="text-warning">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    Ao desativar este parceiro, ele não poderá mais acessar o sistema até que seja
                                    reativado.
                                </p>
                            @else
                                <p class="text-success">
                                    <i class="fas fa-info-circle me-2"></i>
                                    Ao ativar este parceiro, ele poderá acessar novamente o sistema.
                                </p>
                            @endif

                            @if (!$partner->is_active && $partner->deactivation_reason)
                                <div class="alert alert-secondary mt-3">
                                    <strong>Motivo da última desativação:</strong>
                                    <p class="mb-0">{{ $partner->deactivation_reason }}</p>
                                    <small class="text-muted">
                                        @if ($partner->deactivation_date)
                                            Desativado em
                                            {{ \Carbon\Carbon::parse($partner->deactivation_date)->format('d/m/Y H:i') }}
                                        @endif
                                    </small>
                                </div>
                            @endif
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-{{ $partner->is_active ? 'warning' : 'success' }}">
                                <i class="fas fa-{{ $partner->is_active ? 'ban' : 'check' }} me-2"></i>
                                {{ $partner->is_active ? 'Desativar' : 'Ativar' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="partner-body d-none">
            <div class="row">
                <!-- Informações do Contrato -->
                <div class="col-md-6 mb-3">
                    <div class="card shadow-sm border-light h-100">
                        <div class="card-body">
                            <h6 class="section-title mb-3">
                                <i class="fas fa-file-contract me-2"></i> Informações do Contrato
                            </h6>

                            <div class="row mb-3">
                                <div class="col-md-3">
                                    <div class="detail-label">Início</div>
                                    <div class="detail-value">{{ $partner->formatted_contract_start_date }}</div>
                                </div>
                                <div class="col-md-3">
                                    <div class="detail-label">Término</div>
                                    <div class="detail-value">{{ $partner->formatted_contract_end_date }}</div>
                                </div>
                                <div class="col-md-3">
                                    <div class="detail-label">Duração</div>
                                    <div class="detail-value">{{ $partner->contract_duration ?? 'N/A' }}</div>
                                </div>
                                <div class="col-md-3">
                                    <div class="detail-label">Status</div>
                                    <div class="detail-value">
                                        @if ($partner->contract_start_date && $partner->contract_end_date)
                                            @if ($partner->is_contract_active)
                                                @php
                                                    $daysRemaining = \Carbon\Carbon::now()->diffInDays(
                                                        \Carbon\Carbon::parse($partner->contract_end_date),
                                                    );
                                                @endphp
                                                @if ($daysRemaining <= 30)
                                                    <span class="badge bg-warning">Expira em {{ $daysRemaining }}
                                                        dias</span>
                                                @else
                                                    <span class="badge bg-success">Ativo</span>
                                                @endif
                                            @else
                                                @if (\Carbon\Carbon::now()->lt(\Carbon\Carbon::parse($partner->contract_start_date)))
                                                    <span class="badge bg-info">Agendado</span>
                                                @else
                                                    <span class="badge bg-danger">Expirado</span>
                                                @endif
                                            @endif
                                        @else
                                            <span class="badge bg-secondary">Sem Contrato</span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <div class="detail-label">NIF</div>
                                    <div class="detail-value">{{ $partner->nif ?? 'Não informado' }}</div>
                                </div>
                                <div class="col-md-4">
                                    <div class="detail-label">E-mail</div>
                                    <div class="detail-value">{{ $partner->user->email }}</div>
                                </div>
                                <div class="col-md-4">
                                    <div class="detail-label">Telefone</div>
                                    <div class="detail-value">{{ $partner->user->phone ?? 'Não informado' }}</div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12">
                                    <h6 class="detail-label mb-2 text-muted">Termos de Uso</h6>
                                    @if ($partner->hasAcceptedTerms())
                                        <span class="badge bg-success">Aceitos</span>
                                        <p class="mt-2">Aceito em {{ $partner->terms_accepted_at->format('d/m/Y H:i') }}
                                        </p>
                                    @else
                                        <span class="badge bg-danger">Pendentes</span>
                                        <p class="mt-2">
                                            <a href="{{ route('partners.terms.show') }}"
                                                class="btn btn-sm btn-outline-primary">
                                                Visualizar e Aceitar
                                            </a>
                                        </p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Localização -->
                <div class="col-md-6 mb-3">
                    <div class="card shadow-sm border-light h-100">
                        <div class="card-body">
                            <h6 class="section-title mb-3">
                                <i class="fas fa-map-marker-alt me-2"></i> Localização
                            </h6>

                            <div class="row mb-3">
                                <div class="col-12">
                                    <div class="detail-label">Endereço</div>
                                    <div class="detail-value">{{ $partner->user->address ?? 'Não informado' }}</div>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="detail-label">Cidade</div>
                                    <div class="detail-value">
                                        @if ($partner->city)
                                            {{ $partner->city->name }}, {{ $partner->city->state }}
                                        @else
                                            Não informada
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="detail-label">Província</div>
                                    <div class="detail-value">{{ ucfirst($partner->user->province) ?? 'Não informada' }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Responsável -->
            <div class="row">
                <div class="col-md-6 mb-3">
                    <div class="card shadow-sm border-light">
                        <div class="card-body">
                            <h6 class="section-title mb-3">
                                <i class="fas fa-user me-2"></i> Responsável
                            </h6>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="detail-label">Nome</div>
                                    <div class="detail-value">{{ $partner->responsible_name }}</div>
                                </div>
                                <div class="col-md-6">
                                    <div class="detail-label">Gênero</div>
                                    <div class="detail-value">
                                        @if ($partner->user->gender == 'M')
                                            Masculino
                                        @elseif($partner->user->gender == 'F')
                                            Feminino
                                        @elseif($partner->user->gender == 'O')
                                            Outro
                                        @else
                                            Não informado
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="detail-label">Nascimento</div>
                                    <div class="detail-value">
                                        {{ $partner->user->birth_date ? \Carbon\Carbon::parse($partner->user->birth_date)->format('d/m/Y') : 'Não informada' }}
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="detail-label">Nacionalidade</div>
                                    <div class="detail-value">{{ $partner->user->nationality ?? 'Não informada' }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                    <div class="card shadow-sm border-light mt-3">
                        <div class="card-body">
                            <h6 class="section-title mb-3">
                                <i class="fas fa-home me-2"></i> Endereço do Responsável
                            </h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="detail-label">Bairro</div>
                                    <div class="detail-value">{{ $partner->user->neighborhood ?? 'Não informado' }}</div>
                                </div>
                                <div class="col-md-6">
                                    <div class="detail-label">Nº Casa</div>
                                    <div class="detail-value">{{ $partner->user->house_number ?? 'Não informado' }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="partner-body bg-light p-4">
            <!-- Header com informações principais -->
            <div class="bg-white rounded-3 shadow-sm p-4 mb-4 border">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div>
                        <h2 class="h3 mb-1 text-dark fw-bold">{{ $partner->responsible_name }}</h2>
                        <p class="text-muted mb-0">
                            <i class="fas fa-envelope me-2"></i>{{ $partner->user->email }}
                        </p>
                    </div>
                    @if ($partner->hasAcceptedTerms())
                        <span class="badge bg-success fs-6 px-3 py-2">
                            <i class="fas fa-check-circle me-1"></i> Termos Aceitos
                        </span>
                    @else
                        <span class="badge bg-danger fs-6 px-3 py-2">
                            <i class="fas fa-exclamation-circle me-1"></i> Termos Pendentes
                        </span>
                    @endif
                </div>
    </div>
        
            <!-- Grid de Cards -->
            <div class="row g-4">
                
                <!-- Card 1: Contrato -->
                <div class="col-12">
                    <div class="card border-0 shadow-sm h-100 rounded-3 hover-shadow">
                        <div class="card-header bg-primary bg-gradient text-white border-0 rounded-top-3">
                            <h5 class="mb-0 fw-semibold">
                                <i class="fas fa-file-contract me-2"></i>Informações do Contrato
                            </h5>
                        </div>
                        <div class="card-body p-4">
                            <!-- Proveniência -->
                            <div class="mb-4">
                                <label class="text-muted small text-uppercase fw-semibold mb-1">Vendedor</label>
                                <div class="fs-5 fw-semibold text-dark">
                                    <i class="fas fa-building me-2 text-primary"></i>
                                    {{ $partner->seller->name ?? 'N/A' }}
                                </div>
                            </div>
        
                            <!-- Datas e Duração -->
                            <div class="row g-3 mb-4">
                                <div class="col-4">
                                    <label class="text-muted small text-uppercase fw-semibold mb-1 d-block">Início</label>
                                    <span class="badge bg-light text-dark border px-3 py-2 fs-6">
                                        {{ $partner->formatted_contract_start_date }}
                                    </span>
                                </div>
                                <div class="col-4">
                                    <label class="text-muted small text-uppercase fw-semibold mb-1 d-block">Término</label>
                                    <span class="badge bg-light text-dark border px-3 py-2 fs-6">
                                        {{ $partner->formatted_contract_end_date }}
                                    </span>
                                </div>
                                <div class="col-4">
                                    <label class="text-muted small text-uppercase fw-semibold mb-1 d-block">Duração</label>
                                    <span class="badge bg-info text-white px-3 py-2 fs-6">
                                        {{ $partner->contract_duration ?? 'N/A' }}
                                    </span>
                                </div>
                            </div>
        
                            <!-- Status do Contrato -->
                            <div class="p-3 rounded-3 bg-light">
                                <label class="text-muted small text-uppercase fw-semibold mb-2 d-block">Status do Contrato</label>
                                @php
                                    $daysRemaining = $partner->contract_end_date 
                                        ? \Carbon\Carbon::now()->diffInDays($partner->contract_end_date) 
                                        : null;
                                @endphp
                                @if (!$partner->contract_start_date || !$partner->contract_end_date)
                                    <span class="badge bg-secondary fs-6 px-3 py-2">
                                        <i class="fas fa-info-circle me-1"></i> Sem Contrato
                                    </span>
                                @elseif ($partner->is_contract_active)
                                    <span class="badge bg-{{ $daysRemaining <= 30 ? 'warning' : 'success' }} fs-6 px-3 py-2">
                                        <i class="fas fa-{{ $daysRemaining <= 30 ? 'clock' : 'check-circle' }} me-1"></i>
                                        {{ $daysRemaining <= 30 ? "Expira em $daysRemaining dias" : 'Ativo' }}
                                    </span>
                                @else
                                    <span class="badge bg-{{ now()->lt($partner->contract_start_date) ? 'info' : 'danger' }} fs-6 px-3 py-2">
                                        <i class="fas fa-{{ now()->lt($partner->contract_start_date) ? 'calendar' : 'times-circle' }} me-1"></i>
                                        {{ now()->lt($partner->contract_start_date) ? 'Agendado' : 'Expirado' }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
        
                <!-- Card 2: Contato & Termos -->
                <div class="col-12">
                    <div class="card border-0 shadow-sm h-100 rounded-3 hover-shadow">
                        <div class="card-header bg-success bg-gradient text-white border-0 rounded-top-3">
                            <h5 class="mb-0 fw-semibold">
                                <i class="fas fa-phone me-2"></i>Contato & Documentação
                            </h5>
                        </div>
                        <div class="card-body p-4">
                            <!-- Informações de Contato -->
                            <div class="row g-3 mb-4">
                                <div class="col-md-4">
                                    <label class="text-muted small text-uppercase fw-semibold mb-1 d-block">NIF</label>
                                    <div class="fw-semibold text-dark">
                                        <i class="fas fa-id-card me-2 text-success"></i>
                                        {{ $partner->nif ?? 'Não informado' }}
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="text-muted small text-uppercase fw-semibold mb-1 d-block">Email</label>
                                    <div class="fw-semibold text-dark small">
                                        <i class="fas fa-envelope me-2 text-success"></i>
                                        {{ $partner->user->email }}
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="text-muted small text-uppercase fw-semibold mb-1 d-block">Telefone</label>
                                    <div class="fw-semibold text-dark">
                                        <i class="fas fa-phone me-2 text-success"></i>
                                        {{ $partner->user->phone ?? 'Não informado' }}
                                    </div>
                                </div>
                            </div>
        
                            <!-- Empresa -->
                            <div class="mb-4">
                                <label class="text-muted small text-uppercase fw-semibold mb-1 d-block">Empresa Telefônica</label>
                                <div class="fs-5 fw-semibold text-dark">
                                    <i class="fas fa-building me-2 text-success"></i>
                                    {{ $partner->phone_company ?? 'Não informado' }}
                                </div>
                            </div>
        
                            <!-- Termos e Condições -->
                            <div class="p-3 rounded-3 bg-light">
                                <label class="text-muted small text-uppercase fw-semibold mb-2 d-block">Termos e Condições</label>
                                @if ($partner->hasAcceptedTerms())
                                    <div class="d-flex align-items-center justify-content-between">
                                        <div>
                                            <span class="badge bg-success fs-6 px-3 py-2 mb-2">
                                                <i class="fas fa-check-circle me-1"></i> Aceitos
                                            </span>
                                            <div class="small text-muted">
                                                <i class="fas fa-clock me-1"></i>
                                                {{ $partner->terms_accepted_at->format('d/m/Y H:i') }}
                                            </div>
                                        </div>
                                        <i class="fas fa-shield-alt fa-2x text-success opacity-50"></i>
                                    </div>
                                @else
                                    <div class="d-flex align-items-center justify-content-between">
                                        <div>
                                            <span class="badge bg-danger fs-6 px-3 py-2 mb-2">
                                                <i class="fas fa-exclamation-circle me-1"></i> Pendentes
                                            </span>
                                            <a href="{{ route('partners.terms.show') }}" class="btn btn-sm btn-outline-primary mt-1">
                                                <i class="fas fa-eye me-1"></i> Visualizar Termos
                                            </a>
                                        </div>
                                        <i class="fas fa-file-signature fa-2x text-danger opacity-50"></i>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
        
                <!-- Card 3: Localização -->
                <div class="col-12">
                    <div class="card border-0 shadow-sm h-100 rounded-3 hover-shadow">
                        <div class="card-header bg-warning bg-gradient text-dark border-0 rounded-top-3">
                            <h5 class="mb-0 fw-semibold">
                                <i class="fas fa-map-marker-alt me-2"></i>Localização
                            </h5>
                        </div>
                        <div class="card-body p-4">
                            <!-- Endereço Completo -->
                            <div class="mb-4">
                                <label class="text-muted small text-uppercase fw-semibold mb-1 d-block">Endereço Completo</label>
                                <div class="p-3 bg-light rounded-3">
                                    <i class="fas fa-home me-2 text-warning"></i>
                                    <span class="fw-semibold text-dark">
                                        {{ $partner->user->address ?? 'Não informado' }}
                                    </span>
                                </div>
                            </div>
        
                            <!-- Detalhes da Localização -->
                            <div class="row g-3 mb-3">
                                <div class="col-6">
                                    <label class="text-muted small text-uppercase fw-semibold mb-1 d-block">Bairro</label>
                                    <div class="fw-semibold text-dark">
                                        <i class="fas fa-map-signs me-2 text-warning"></i>
                                        {{ $partner->user->neighborhood ?? 'Não informado' }}
                                    </div>
                                </div>
                                <div class="col-6">
                                    <label class="text-muted small text-uppercase fw-semibold mb-1 d-block">Nº da Casa</label>
                                    <div class="fw-semibold text-dark">
                                        <i class="fas fa-hashtag me-2 text-warning"></i>
                                        {{ $partner->user->house_number ?? 'Não informado' }}
                                    </div>
                                </div>
                            </div>
        
                            <div class="row g-3">
                                <div class="col-6">
                                    <label class="text-muted small text-uppercase fw-semibold mb-1 d-block">Cidade</label>
                                    <span class="badge bg-warning text-dark fs-6 px-3 py-2">
                                        <i class="fas fa-city me-1"></i>
                                        {{ $partner->city ? $partner->city->name . ', ' . $partner->city->state : 'Não informada' }}
                                    </span>
                                </div>
                                <div class="col-6">
                                    <label class="text-muted small text-uppercase fw-semibold mb-1 d-block">Província</label>
                                    <span class="badge bg-warning text-dark fs-6 px-3 py-2">
                                        <i class="fas fa-map me-1"></i>
                                        {{ ucfirst($partner->user->province) ?? 'Não informada' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
        
                <!-- Card 4: Responsável -->
                <div class="col-12">
                    <div class="card border-0 shadow-sm h-100 rounded-3 hover-shadow">
                        <div class="card-header bg-info bg-gradient text-white border-0 rounded-top-3">
                            <h5 class="mb-0 fw-semibold">
                                <i class="fas fa-user me-2"></i>Dados do Responsável
                            </h5>
                        </div>
                        <div class="card-body p-4">
                            <!-- Nome e Gênero -->
                            <div class="row g-3 mb-4">
                                <div class="col-8">
                                    <label class="text-muted small text-uppercase fw-semibold mb-1 d-block">Nome Completo</label>
                                    <div class="fs-5 fw-semibold text-dark">
                                        <i class="fas fa-user-circle me-2 text-info"></i>
                                        {{ $partner->responsible_name }}
                                    </div>
                                </div>
                                <div class="col-4">
                                    <label class="text-muted small text-uppercase fw-semibold mb-1 d-block">Gênero</label>
                                    <span class="badge bg-info text-white fs-6 px-3 py-2">
                                        <i class="fas fa-{{ $partner->user->gender == 'M' ? 'mars' : ($partner->user->gender == 'F' ? 'venus' : 'genderless') }} me-1"></i>
                                        {{ $partner->user->gender == 'M' ? 'Masculino' : ($partner->user->gender == 'F' ? 'Feminino' : 'Outro') }}
                                    </span>
                                </div>
                            </div>
        
                            <!-- Data de Nascimento e Nacionalidade -->
                            <div class="row g-3 mb-3">
                                <div class="col-6">
                                    <label class="text-muted small text-uppercase fw-semibold mb-1 d-block">Data de Nascimento</label>
                                    <div class="p-2 bg-light rounded-3">
                                        <i class="fas fa-birthday-cake me-2 text-info"></i>
                                        <span class="fw-semibold text-dark">
                                            {{ $partner->user->birth_date ? \Carbon\Carbon::parse($partner->user->birth_date)->format('d/m/Y') : 'Não informada' }}
                                        </span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <label class="text-muted small text-uppercase fw-semibold mb-1 d-block">Nacionalidade</label>
                                    <div class="p-2 bg-light rounded-3">
                                        <i class="fas fa-flag me-2 text-info"></i>
                                        <span class="fw-semibold text-dark">
                                            {{ $partner->user->nationality ?? 'Não informada' }}
                                        </span>
                                    </div>
                                </div>
                            </div>
        
                            <!-- Idade calculada (opcional) -->
                            @if($partner->user->birth_date)
                            <div class="alert alert-info border-0 mb-0">
                                <i class="fas fa-info-circle me-2"></i>
                                <strong>Idade:</strong> {{ \Carbon\Carbon::parse($partner->user->birth_date)->age }} anos
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
        
            </div>
        </div>

        
        <div class="partner-footer">
            <div class="row align-items-center">
                <div class="col-md-12">
                    <!-- Seção de Saldo para Parceiros Nível 1 e 2 -->
                    @if ($partner->requiresBalance())
                        <div class="section-title" style="border-bottom:none ;">
                            <i class="fas fa-wallet me-2"></i>Informações de Saldo
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <div class="detail-label">Saldo</div>
                                <div class="detail-value">
                                    <span class="h5 text-primary">{{ $partner->formatted_balance }}</span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="detail-label">Saldo IA</div>
                                <div class="detail-value">
                                    <span
                                        class="h5 text-primary">{{ 'AOA ' . number_format($partner->balance_free, 2, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-8 mt-3">
                                <div class="d-flex justify-content-start gap-2">
                                    @if ((Auth::user()->level == 4 || Auth::user()->level == 3) && Auth::user()->id !== $partner->user_id)
                                        <a href="{{ route('partner.balance.dashboard', $partner) }}"
                                            class="btn btn-outline-primary btn-sm">
                                            <i class="fas fa-chart-line me-1"></i>Dashboard de Saldo
                                        </a>
                                        <a href="{{ route('partner.balance.transactions', $partner) }}"
                                            class="btn btn-outline-info btn-sm">
                                            <i class="fas fa-list me-1"></i>Transações
                                        </a>
                                    @endif
                                    @if (Auth::user()->level == 1 || Auth::user()->level == 2)
                                        @if (Auth::user()->partner && Auth::user()->partner->id == $partner->id)
                                            <a href="{{ route('partner.balance.dashboard', $partner) }}"
                                                class="btn btn-primary btn-sm">
                                                <i class="fas fa-wallet me-1"></i>Meu Saldo
                                            </a>
                                        @endif
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif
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
                    <p>Tem certeza que deseja excluir o parceiro:</p>
                    <div class="d-flex align-items-center mt-3 mb-3 p-2 bg-light rounded">
                        @if ($partner->logo)
                            <img src="{{ $partner->logo_url }}" alt="{{ $partner->company_name }}" class="me-3"
                                style="width: 40px; height: 40px; object-fit: contain;">
                        @else
                            <div class="me-3 d-flex justify-content-center align-items-center"
                                style="width: 40px; height: 40px; background-color: #f8f9fa; border-radius: 4px;">
                                <i class="fas fa-building text-muted"></i>
                            </div>
                        @endif
                        <div>
                            <strong>{{ $partner->company_name }}</strong><br>
                            <small class="text-muted">{{ $partner->responsible_name }}</small>
                        </div>
                    </div>
                    <p class="text-danger mt-2">Esta ação não pode ser desfeita e também excluirá a conta de usuário
                        associada a este parceiro.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <form action="{{ route('partners.destroy', $partner->id) }}" method="POST">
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
