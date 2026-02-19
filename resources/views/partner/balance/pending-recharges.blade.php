@extends('layouts.layout')

@section('title', 'Recargas Pendentes')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-flex align-items-center justify-content-between">
                <h4 class="mb-0">Recargas Pendentes</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Recargas Pendentes</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    @if($recharges->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-centered table-nowrap mb-0">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Parceiro</th>
                                        <th>Valor</th>
                                        <th>Método</th>
                                        <th>Referência</th>
                                        <th>Data</th>
                                        <th>Status</th>
                                        <th>Ações</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recharges as $recharge)
                                    <tr>
                                        <td>#{{ $recharge->id }}</td>
                                        <td>
                                            <div>
                                                <h6 class="mb-0">{{ $recharge->partner->company_name }}</h6>
                                                <small class="text-muted">{{ $recharge->partner->user->email }}</small>
                                            </div>
                                        </td>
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
                                        <td>{{ $recharge->created_at->format('d/m/Y H:i') }}</td>
                                        <td>
                                            <span class="badge {{ $recharge->status_badge_class }}">
                                                {{ $recharge->status_text }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="d-flex gap-2">
                                                <a href="{{ route('admin.balance.process-recharge-form', $recharge) }}" 
                                                   class="btn btn-sm btn-primary">
                                                    <i class="bx bx-check-circle me-1"></i>Processar
                                                </a>
                                                <a href="#{{-- route('partner.balance.show-recharge', $recharge) --}}" 
                                                   class="btn btn-sm btn-outline-info">
                                                    <i class="bx bx-eye me-1"></i>Ver
                                                </a>
                                            </div>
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
                            <i class="bx bx-check-circle font-size-48 text-success"></i>
                            <h5 class="mt-3">Nenhuma recarga pendente</h5>
                            <p class="text-muted">Todas as recargas foram processadas.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 