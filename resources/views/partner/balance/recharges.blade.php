@extends('layouts.layout')

@section('title', 'Histórico de Recargas - ' . $partner->company_name)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-flex align-items-center justify-content-between">
                <h4 class="mb-0">Histórico de Recargas</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('partners.show', $partner) }}">{{ $partner->company_name }}</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('partner.balance.dashboard', $partner) }}">Saldo</a></li>
                        <li class="breadcrumb-item active">Recargas</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="card-title mb-0">Recargas de Saldo</h5>
                        <a href="{{ route('partner.balance.create-recharge', $partner) }}" class="btn btn-primary">
                            <i class="bx bx-plus-circle me-1"></i>Nova Recarga
                        </a>
                    </div>

                    @if($recharges->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-centered table-nowrap mb-0">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Valor</th>
                                        <th>Método de Pagamento</th>
                                        <th>Referência</th>
                                        <th>Status</th>
                                        <th>Data da Solicitação</th>
                                        <th>Data do Processamento</th>
                                        <th>Processado Por</th>
                                        <th>Ações</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recharges as $recharge)
                                    <tr>
                                        <td>#{{ $recharge->id }}</td>
                                        <td>
                                            <span class="fw-bold text-success">
                                                {{ $recharge->formatted_amount }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($recharge->payment_method)
                                                <span class="badge bg-light text-dark">
                                                    {{ ucfirst($recharge->payment_method) }}
                                                </span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($recharge->reference)
                                                <code>{{ $recharge->reference }}</code>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge {{ $recharge->status_badge_class }}">
                                                {{ $recharge->status_text }}
                                            </span>
                                        </td>
                                        <td>{{ $recharge->created_at->format('d/m/Y H:i') }}</td>
                                        <td>
                                            @if($recharge->processed_at)
                                                {{ $recharge->processed_at->format('d/m/Y H:i') }}
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($recharge->processedBy)
                                                {{ $recharge->processedBy->name }}
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{-- route('partner.balance.show-recharge', $recharge) --}}" 
                                               class="btn btn-sm btn-outline-info">
                                                <i class="bx bx-eye me-1"></i>Ver Detalhes
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="d-flex justify-content-center mt-4">
                            {{ $recharges->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="bx bx-plus-circle font-size-48 text-muted"></i>
                            <h5 class="mt-3">Nenhuma recarga encontrada</h5>
                            <p class="text-muted">Você ainda não fez nenhuma solicitação de recarga.</p>
                            <a href="{{ route('partner.balance.create-recharge', $partner) }}" class="btn btn-primary">
                                <i class="bx bx-plus-circle me-1"></i>Fazer Primeira Recarga
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Resumo das Recargas -->
    @if($recharges->count() > 0)
    <div class="row mt-4">
        <div class="col-md-4">
            <div class="card mini-stats-wid">
                <div class="card-body">
                    <div class="d-flex">
                        <div class="flex-grow-1">
                            <p class="text-muted fw-medium">Total de Recargas</p>
                            <h4 class="mb-0">{{ $recharges->total() }}</h4>
                        </div>
                        <div class="flex-shrink-0 align-self-center">
                            <div class="mini-stat-icon avatar-sm rounded-circle bg-primary align-self-center overflow-hidden">
                                <span class="avatar-title">
                                    <i class="bx bx-plus-circle font-size-24"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card mini-stats-wid">
                <div class="card-body">
                    <div class="d-flex">
                        <div class="flex-grow-1">
                            <p class="text-muted fw-medium">Recargas Aprovadas</p>
                            <h4 class="mb-0">{{ $recharges->where('status', 'approved')->count() }}</h4>
                        </div>
                        <div class="flex-shrink-0 align-self-center">
                            <div class="mini-stat-icon avatar-sm rounded-circle bg-success align-self-center overflow-hidden">
                                <span class="avatar-title">
                                    <i class="bx bx-check-circle font-size-24"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card mini-stats-wid">
                <div class="card-body">
                    <div class="d-flex">
                        <div class="flex-grow-1">
                            <p class="text-muted fw-medium">Recargas Pendentes</p>
                            <h4 class="mb-0">{{ $recharges->where('status', 'pending')->count() }}</h4>
                        </div>
                        <div class="flex-shrink-0 align-self-center">
                            <div class="mini-stat-icon avatar-sm rounded-circle bg-warning align-self-center overflow-hidden">
                                <span class="avatar-title">
                                    <i class="bx bx-clock font-size-24"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection 