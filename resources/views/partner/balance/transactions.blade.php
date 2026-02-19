@extends('layouts.layout')

@section('title', 'Transações de Saldo - ' . $partner->company_name)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-flex align-items-center justify-content-between">
                <h4 class="mb-0">Transações de Saldo</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('partners.show', $partner) }}">{{ $partner->company_name }}</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('partner.balance.dashboard', $partner) }}">Saldo</a></li>
                        <li class="breadcrumb-item active">Transações</li>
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
                        <h5 class="card-title mb-0">Histórico de Transações</h5>
                        <div>
                            <span class="badge bg-primary fs-6">Saldo Atual: {{ $partner->formatted_balance }}</span>
                        </div>
                    </div>

                    @if($transactions->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-centered table-nowrap mb-0">
                                <thead>
                                    <tr>
                                        <th>Data</th>
                                        <th>Tipo</th>
                                        <th>Descrição</th>
                                        <th>Valor</th>
                                        <th>Saldo Anterior</th>
                                        <th>Saldo Posterior</th>
                                        <th>Detalhes</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($transactions as $transaction)
                                     @php 
                                                $type = $transaction->type;
                                                $statusClass = [
                                                    'license_emission' => 'bg-danger',
                                                    'recharge' => 'bg-success',
                                                    'adjustment' => 'bg-warning',
                                                    'refund' => 'bg-info',
                                                ]
                                            @endphp
                                    <tr>
                                        <td>{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
                                        <td>
                                            <span class="badge {{ $statusClass[$transaction->type] ?? 'bg-secondary' }}">
                                                {{ $transaction->type_text }}
                                            </span>
                                        </td>
                                        <td>
                                            <div>
                                                <strong>{{ Str::limit($transaction->description, 40) }}</strong>
                                                @if($transaction->license)
                                                    <br><small class="text-muted">Licença: {{ $transaction->license->modulo }}</small>
                                                @endif
                                                @if($transaction->recharge)
                                                    <br><small class="text-muted">Recarga #{{ $transaction->recharge->id }}</small>
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            <span class="fw-bold {{ $transaction->type === 'license_emission' ? 'text-danger' : 'text-success' }}">
                                                {{ $transaction->formatted_amount }}
                                            </span>
                                        </td>
                                        <td>AOA {{ number_format($transaction->balance_before, 2, ',', '.') }}</td>
                                        <td>AOA {{ number_format($transaction->balance_after, 2, ',', '.') }}</td>
                                        <td>
                                            @if($transaction->license)
                                                <a href="{{ route('licencas.show', $transaction->license->id) }}" 
                                                   class="btn btn-sm btn-outline-info">
                                                    <i class="bx bx-key me-1"></i>Ver Licença
                                                </a>
                                            @elseif($transaction->recharge)
                                                <a href="{{-- route('partner.balance.show-recharge', $transaction->recharge) --}}" 
                                                   class="btn btn-sm btn-outline-info">
                                                    <i class="bx bx-plus-circle me-1"></i>Ver Recarga
                                                </a>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="d-flex justify-content-center mt-4">
                            {{ $transactions->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="bx bx-transfer font-size-48 text-muted"></i>
                            <h5 class="mt-3">Nenhuma transação encontrada</h5>
                            <p class="text-muted">Ainda não há transações registradas para este parceiro.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Resumo das Transações -->
    @if($transactions->count() > 0)
    <div class="row mt-4">
        <div class="col-md-3">
            <div class="card mini-stats-wid">
                <div class="card-body">
                    <div class="d-flex">
                        <div class="flex-grow-1">
                            <p class="text-muted fw-medium">Total de Transações</p>
                            <h4 class="mb-0">{{ $transactions->total() }}</h4>
                        </div>
                        <div class="flex-shrink-0 align-self-center">
                            <div class="mini-stat-icon avatar-sm rounded-circle bg-info align-self-center overflow-hidden">
                                <span class="avatar-title">
                                    <i class="bx bx-transfer font-size-24"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card mini-stats-wid">
                <div class="card-body">
                    <div class="d-flex">
                        <div class="flex-grow-1">
                            <p class="text-muted fw-medium">Recargas</p>
                            <h4 class="mb-0">{{ $transactions->where('type', 'recharge')->count() }}</h4>
                        </div>
                        <div class="flex-shrink-0 align-self-center">
                            <div class="mini-stat-icon avatar-sm rounded-circle bg-success align-self-center overflow-hidden">
                                <span class="avatar-title">
                                    <i class="bx bx-plus-circle font-size-24"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card mini-stats-wid">
                <div class="card-body">
                    <div class="d-flex">
                        <div class="flex-grow-1">
                            <p class="text-muted fw-medium">Licenças Emitidas</p>
                            <h4 class="mb-0">{{ $transactions->where('type', 'license_emission')->count() }}</h4>
                        </div>
                        <div class="flex-shrink-0 align-self-center">
                            <div class="mini-stat-icon avatar-sm rounded-circle bg-danger align-self-center overflow-hidden">
                                <span class="avatar-title">
                                    <i class="bx bx-key font-size-24"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card mini-stats-wid">
                <div class="card-body">
                    <div class="d-flex">
                        <div class="flex-grow-1">
                            <p class="text-muted fw-medium">Outras Transações</p>
                            <h4 class="mb-0">{{ $transactions->whereNotIn('type', ['recharge', 'license_emission'])->count() }}</h4>
                        </div>
                        <div class="flex-shrink-0 align-self-center">
                            <div class="mini-stat-icon avatar-sm rounded-circle bg-warning align-self-center overflow-hidden">
                                <span class="avatar-title">
                                    <i class="bx bx-cog font-size-24"></i>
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