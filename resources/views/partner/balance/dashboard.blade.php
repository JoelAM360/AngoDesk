@extends('layouts.layout')

@section('title', 'Dashboard de Saldo - ' . $partner->company_name)
@section('style_new')
    <link rel="stylesheet" href="{{ asset('css/style_cards.css') }}">
@endsection
@section('content')
    <div class="">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-flex align-items-center justify-content-between">
                    <h4 class="mb-0">Dashboard de Saldo</h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ route('indexParceria') }}">Parceiros</a></li>
                            <li class="breadcrumb-item"><a
                                    href="{{ route('partners.show', $partner) }}">{{ $partner->company_name }}</a></li>
                            <li class="breadcrumb-item active">Saldo</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        @if (Auth::user()->level == 3 || Auth::user()->level == 4)
            <div class="row mb-3">
                <!-- Saldo Atual -->
                <div class="col-xl-3 col-md-6" style="cursor: pointer" title="Clique aqui" data-bs-toggle="modal"
                    data-bs-target="#saldoModal-{{ $partner->id }}">
                    <div class="card mini-stats-wid">
                        <div class="card-body">
                            <div class="d-flex">
                                <div class="flex-grow-1">
                                    <p class="text-muted fw-medium">Saldo Atual</p>
                                    <h4 class="mb-0">{{ $partner->formatted_balance }}</h4>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal fade" id="saldoModal-{{ $partner->id }}" tabindex="-1"
                    aria-labelledby="iaModalLabel-{{ $partner->id }}" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">

                            <div class="modal-header">
                                <h5 class="modal-title" id="iaModalLabel-{{ $partner->id }}">
                                    Editar Saldo
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>

                            <form action="{{ route('partners.saldo', $partner->id) }}" method="POST">
                                @csrf
                                @method('PUT')

                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label for="amount" class="form-label">Operação <span
                                                class="text-danger">*</span></label>
                                        <select class="form-select mb-2 @error('type') is-invalid @enderror" id="type"
                                            name="type" required onchange="showOrHiddenDescription(this)">
                                            <option value="">Selecione a operação...</option>
                                            <option value="update">Atualizar Saldo</option>
                                            <option value="subtract">Subtrair Saldo</option>
                                        </select>

                                        @error('type')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        {{-- VALOR A DEPOSITAR --}}
                                        <label class="form-label">Editar Valor do Saldo Normal <span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('valor') is-invalid @enderror"
                                            name="valor" id="valor" placeholder="Ex: 23.000,00" required>
                                        @error('valor')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div>
                                        {{-- DESCRIÇÃO DA OPERAÇÃO --}}
                                        <label class="form-label">Descrição da Operação(Motivo) </label>
                                        <textarea class="form-control @error('description') is-invalid @enderror" name="description" id="description"
                                            rows="3"></textarea>
                                        @error('description')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                </div>

                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                        Cancelar
                                    </button>
                                    <button type="submit" class="btn btn-primary">
                                        Salvar
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>


                <!-- Total de Recargas -->
                <div class="col-xl-3 col-md-6">
                    <div class="card mini-stats-wid">
                        <div class="card-body">
                            <div class="d-flex">
                                <div class="flex-grow-1">
                                    <p class="text-muted fw-medium">Total de Recargas</p>
                                    <h4 class="mb-0">AOA {{ number_format($summary['total_recharges'], 2, ',', '.') }}
                                    </h4>
                                </div>
                                <div class="flex-shrink-0 align-self-center">
                                    <div
                                        class="mini-stat-icon avatar-sm rounded-circle bg-success align-self-center overflow-hidden">
                                        <span class="avatar-title">
                                            <i class="bx bx-plus-circle font-size-24"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6" style="cursor: pointer" title="Clique aqui" data-bs-toggle="modal"
                    data-bs-target="#iaModal-{{ $partner->id }}">
                    <div class="card mini-stats-wid">
                        <div class="card-body">
                            <div class="d-flex">
                                <div class="flex-grow-1">
                                    <p class="text-muted fw-medium">Saldo de IA</p>
                                    <h4 class="mb-0">AOA {{ number_format($partner->balance_free, 2, ',', '.') }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal fade" style="cursor: pointer" id="iaModal-{{ $partner->id }}" tabindex="-1"
                    aria-labelledby="iaModalLabel-{{ $partner->id }}" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">

                            <div class="modal-header">
                                <h5 class="modal-title" id="iaModalLabel-{{ $partner->id }}">
                                    Editar Saldo de IA
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>

                            <form action="{{ route('partners.saldo-ia', $partner->id) }}" method="POST">
                                @csrf
                                @method('PUT')

                                <div class="modal-body">
                                    <div class="mb-3">
                                        {{-- VALOR A DEPOSITAR --}}
                                        <label class="form-label">Editar Valor do Saldo de IA</label>
                                        <input type="text" class="form-control" name="valor" id="valorIA"
                                            placeholder="Ex: 23.000,00" required>
                                    </div>
                                </div>

                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                        Cancelar
                                    </button>
                                    <button type="submit" class="btn btn-primary">
                                        Salvar
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Total de Transações -->
                <div class="col-xl-3 col-md-6" style="cursor: pointer" title="Clique aqui" data-bs-toggle="modal"
                    data-bs-target="#freeModal-{{ $partner->id }}">
                    <div class="card mini-stats-wid">
                        <div class="card-body">
                            <div class="d-flex">
                                <div class="flex-grow-1">
                                    <p class="text-muted fw-medium">Saldo Bonús</p>
                                    <h4 class="mb-0">AOA {{ number_format($partner->balance_bonus, 2, ',', '.') }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal fade" id="freeModal-{{ $partner->id }}" tabindex="-1"
                    aria-labelledby="freeModalLabel-{{ $partner->id }}" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">

                            <div class="modal-header">
                                <h5 class="modal-title" id="freeModalLabel-{{ $partner->id }}">
                                    Editar Saldo Bónus
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>

                            <form action="{{ route('partners.saldo-free', $partner->id) }}" method="POST">
                                @csrf
                                @method('PUT')

                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label for="amount" class="form-label">Operação <span
                                                class="text-danger">*</span></label>
                                        <select class="form-select mb-2 @error('type') is-invalid @enderror" id="type"
                                            name="type" required onchange="showOrHiddenDescription(this)">
                                            <option value="">Selecione a operação...</option>
                                            <option value="add">Adicionar Saldo</option>
                                            <option value="update">Atualizar Saldo</option>
                                            <option value="subtract">Subtrair Saldo</option>
                                        </select>

                                        @error('type')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        {{-- VALOR A DEPOSITAR --}}
                                        <label class="form-label">Editar Valor de Depositar</label>
                                        <input type="text" class="form-control" name="valor" id="valor"
                                            placeholder="Ex: 23.000,00" required>
                                    </div>

                                    <div>
                                        {{-- DESCRIÇÃO DA OPERAÇÃO --}}
                                        <label class="form-label">Descrição da Operação(Motivo) </label>
                                        <textarea class="form-control @error('description') is-invalid @enderror" name="description" id="description"
                                            rows="3"></textarea>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                        Cancelar
                                    </button>
                                    <button type="submit" class="btn btn-primary">
                                        Salvar
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="row mb-3">
                <!-- Saldo Atual -->
                <div class="col-md-4">
                    <div class="card mini-stats-wid">
                        <div class="card-body">
                            <div class="d-flex">
                                <div class="flex-grow-1">
                                    <p class="text-muted fw-medium">Saldo Atual</p>
                                    <h4 class="mb-0">{{ $partner->formatted_balance }}</h4>
                                </div>
                                <div class="flex-shrink-0 align-self-center">
                                    <div
                                        class="mini-stat-icon avatar-sm rounded-circle bg-primary align-self-center overflow-hidden">
                                        <span class="avatar-title">
                                            <i class="bx bx-wallet font-size-24"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                <!-- Total de Licenças -->
                <div class="col-md-4">
                    <div class="card mini-stats-wid">
                        <div class="card-body">
                            <div class="d-flex">
                                <div class="flex-grow-1">
                                    <p class="text-muted fw-medium">Saldo de IA</p>
                                    <h4 class="mb-0">AOA {{ number_format($partner->balance_free, 2, ',', '.') }}</h4>
                                </div>
                                <div class="flex-shrink-0 align-self-center">
                                    <div
                                        class="mini-stat-icon avatar-sm rounded-circle bg-danger align-self-center overflow-hidden">
                                        <span class="avatar-title">
                                            <i class="bx bx-key font-size-24"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Total de Transações -->
                <div class="col-md-4">
                    <div class="card mini-stats-wid">
                        <div class="card-body">
                            <div class="d-flex">
                                <div class="flex-grow-1">
                                    <p class="text-muted fw-medium">Saldo Bonús</p>
                                    <h4 class="mb-0">AOA {{ number_format($partner->balance_bonus, 2, ',', '.') }}</h4>
                                </div>
                                <div class="flex-shrink-0 align-self-center">
                                    <div
                                        class="mini-stat-icon avatar-sm rounded-circle bg-info align-self-center overflow-hidden">
                                        <span class="avatar-title">
                                            <i class="bx bx-transfer font-size-24"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <div class="row">
            <!-- Ações Rápidas -->
            <div class="col-12 mb-2">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title mb-4">Ações Rápidas</h4>
                        <div class="row">
                            <div class="col-md-3">
                                <a href="{{ route('partner.balance.create-recharge', $partner) }}"
                                    class="btn btn-primary w-100 mb-3">
                                    <i class="bx bx-plus-circle me-2"></i>Nova Recarga
                                </a>
                            </div>
                            @if (Auth::user()->level == 3 || Auth::user()->level == 4)
                                <div class="col-md-3">
                                    <a href="{{ route('partner.balance.transactions', $partner) }}"
                                        class="btn btn-info w-100 mb-3">
                                        <i class="bx bx-transfer me-2"></i>Ver Transações
                                    </a>
                                </div>

                                <div class="col-md-3">
                                    <a href="{{ route('partner.balance.recharges', $partner) }}"
                                        class="btn btn-success w-100 mb-3">
                                        <i class="bx bx-history me-2"></i>Histórico de Recargas
                                    </a>
                                </div>
                            @endif
                            <div class="col-md-3">
                                <a href="{{ route('partner.history', $partner) }}" class="btn btn-warning w-100 mb-3">
                                    <i class="bx bx-key me-2"></i>Histórico de Licenças
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Últimas Transações -->
            <div class="col-xl-8">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-4">
                            <h4 class="card-title mb-0">Últimas Transações</h4>
                            @if (Auth::user()->level == 3 || Auth::user()->level == 4)
                                <div class="ms-auto">
                                    <a href="{{ route('partner.balance.transactions', $partner) }}"
                                        class="btn btn-sm btn-outline-primary">Ver Todas</a>
                                </div>
                            @endif
                        </div>

                        @if ($transactions->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-centered table-nowrap mb-0">
                                    <thead>
                                        <tr>
                                            <th>Data</th>
                                            <th>Descrição</th>
                                            <th>Valor</th>
                                            <th>Saldo</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($transactions as $transaction)
                                            @php
                                                $type = $transaction->type;
                                                $statusClass = [
                                                    'license_emission' => 'text-danger',
                                                    'recharge' => 'text-success',
                                                    'adjustment' => 'text-warning',
                                                    'refund' => 'text-info',
                                                ];
                                            @endphp
                                            <tr>
                                                <td>{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
                                                <td>{{ Str::limit($transaction->description, 40) }}</td>
                                                <td>
                                                    <span
                                                        class="fw-bold {{ $statusClass[$transaction->type] ?? 'text-success' }}">
                                                        {{ $transaction->formatted_amount }}
                                                    </span>
                                                </td>
                                                <td>AOA {{ number_format($transaction->balance_after, 2, ',', '.') }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-4">
                                <i class="bx bx-transfer font-size-48 text-muted"></i>
                                <p class="text-muted mt-2">Nenhuma transação encontrada</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Últimas Recargas -->
            <div class="col-xl-4">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-4">
                            <h4 class="card-title mb-0">Últimas Recargas</h4>
                            @if (Auth::user()->level == 3 || Auth::user()->level == 4)
                                <div class="ms-auto">
                                    <a href="{{ route('partner.balance.recharges', $partner) }}"
                                        class="btn btn-sm btn-outline-primary">Ver Todas</a>
                                </div>
                            @endif
                        </div>

                        @if ($recharges->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-centered table-nowrap mb-0">
                                    <thead>
                                        <tr>
                                            <th>Data</th>
                                            <th>Valor</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($recharges as $recharge)
                                            <tr>
                                                <td>{{ $recharge->created_at->format('d/m/Y') }}</td>
                                                <td class="fw-bold">{{ $recharge->formatted_amount }}</td>
                                                <td>
                                                    <span class="badge {{ $recharge->status_badge_class }}">
                                                        {{ $recharge->status_text }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-4">
                                <i class="bx bx-plus-circle font-size-48 text-muted"></i>
                                <p class="text-muted mt-2">Nenhuma recarga encontrada</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>


    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const inputs = document.getElementsByName("valor");

            inputs.forEach(function(input) {
                input.addEventListener("input", function(e) {
                    let v = e.target.value;

                    // Remove tudo exceto números, pontos e vírgulas
                    v = v.replace(/[^0-9.,]/g, '');

                    // Converte milhares
                    let partes = v.split(',');
                    partes[0] = partes[0].replace(/\./g, '').replace(/\B(?=(\d{3})+(?!\d))/g, ".");

                    e.target.value = partes.join(',');
                });
            });
        });
    </script>
@endsection
