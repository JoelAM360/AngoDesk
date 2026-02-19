@extends('layouts.layout')

@section('title', 'Detalhes da Recarga #' . $recharge->id)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-flex align-items-center justify-content-between">
                <h4 class="mb-0">Detalhes da Recarga #{{ $recharge->id }}</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('partners.show', $recharge->partner) }}">{{ $recharge->partner->company_name }}</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('partner.balance.dashboard', $recharge->partner) }}">Saldo</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('partner.balance.recharges', $recharge->partner) }}">Recargas</a></li>
                        <li class="breadcrumb-item active">Detalhes</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title mb-4">Informações da Recarga</h5>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Parceiro</label>
                                <p class="mb-0">{{ $recharge->partner->company_name }}</p>
                                <small class="text-muted">{{ $recharge->partner->user->email }}</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Valor</label>
                                <p class="mb-0 h4 text-success">{{ $recharge->formatted_amount }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Método de Pagamento</label>
                                <p class="mb-0">
                                    @if($recharge->payment_method)
                                        <span class="badge bg-light text-dark">
                                            {{ ucfirst($recharge->payment_method) }}
                                        </span>
                                    @else
                                        <span class="text-muted">Não informado</span>
                                    @endif
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Referência</label>
                                <p class="mb-0">
                                    @if($recharge->reference)
                                        <code>{{ $recharge->reference }}</code>
                                    @else
                                        <span class="text-muted">Não informada</span>
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Status</label>
                                <p class="mb-0">
                                    <span class="badge {{ $recharge->status_badge_class }}">
                                        {{ $recharge->status_text }}
                                    </span>
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Data da Solicitação</label>
                                <p class="mb-0">{{ $recharge->created_at->format('d/m/Y H:i') }}</p>
                            </div>
                        </div>
                    </div>

                    @if($recharge->processed_at)
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Data do Processamento</label>
                                <p class="mb-0">{{ $recharge->processed_at->format('d/m/Y H:i') }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Processado Por</label>
                                <p class="mb-0">
                                    @if($recharge->processedBy)
                                        {{ $recharge->processedBy->name }}
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>
                    @endif

                    @if($recharge->description)
                    <div class="row">
                        <div class="col-12">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Descrição</label>
                                <div class="p-3 bg-light rounded">
                                    {{ $recharge->description }}
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title mb-4">Ações</h5>
                    
                    <div class="d-grid gap-2">
                        <a href="{{ route('partner.balance.recharges', $recharge->partner) }}" class="btn btn-outline-secondary">
                            <i class="bx bx-arrow-back me-1"></i>Voltar às Recargas
                        </a>
                        
                        @if(Auth::user()->level == 4 && $recharge->status === 'pending')
                            <a href="{{ route('admin.balance.process-recharge-form', $recharge) }}" class="btn btn-primary">
                                <i class="bx bx-check-circle me-1"></i>Processar Recarga
                            </a>
                        @endif

                        @if(Auth::user()->level == 1 || Auth::user()->level == 2)
                            @if(Auth::user()->partner && Auth::user()->partner->id == $recharge->partner_id)
                                <a href="{{ route('partner.balance.create-recharge', $recharge->partner) }}" class="btn btn-success">
                                    <i class="bx bx-plus-circle me-1"></i>Nova Recarga
                                </a>
                            @endif
                        @endif
                    </div>

                    @if($recharge->status === 'pending')
                    <div class="alert alert-warning mt-3">
                        <h6 class="alert-heading"><i class="bx bx-info-circle me-2"></i>Recarga Pendente</h6>
                        <p class="mb-0">
                            Esta recarga está aguardando aprovação. Você receberá uma notificação quando ela for processada.
                        </p>
                    </div>
                    @elseif($recharge->status === 'approved')
                    <div class="alert alert-success mt-3">
                        <h6 class="alert-heading"><i class="bx bx-check-circle me-2"></i>Recarga Aprovada</h6>
                        <p class="mb-0">
                            Esta recarga foi aprovada e o valor foi adicionado ao seu saldo.
                        </p>
                    </div>
                    @elseif($recharge->status === 'rejected')
                    <div class="alert alert-danger mt-3">
                        <h6 class="alert-heading"><i class="bx bx-x-circle me-2"></i>Recarga Rejeitada</h6>
                        <p class="mb-0">
                            Esta recarga foi rejeitada. Entre em contato com o administrador para mais informações.
                        </p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Informações do Parceiro -->
            <div class="card mt-3">
                <div class="card-body">
                    <h6 class="card-title">Informações do Parceiro</h6>
                    <p class="mb-1"><strong>Saldo Atual:</strong></p>
                    <p class="h5 text-primary mb-2">{{ $recharge->partner->formatted_balance }}</p>
                    <p class="mb-1"><strong>Nível:</strong> Nível {{ $recharge->partner->user->level == 1 ? '2' : '1' }}</p>
                    <p class="mb-0"><strong>Status:</strong> 
                        <span class="badge {{ $recharge->partner->is_active ? 'bg-success' : 'bg-danger' }}">
                            {{ $recharge->partner->is_active ? 'Ativo' : 'Inativo' }}
                        </span>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 