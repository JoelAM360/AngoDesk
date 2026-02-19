@extends('layouts.layout')

@section('title', 'Processar Recarga #' . $recharge->id)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-flex align-items-center justify-content-between">
                <h4 class="mb-0">Processar Recarga #{{ $recharge->id }}</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.balance.pending-recharges') }}">Recargas Pendentes</a></li>
                        <li class="breadcrumb-item active">Processar</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title mb-4">Detalhes da Recarga</h5>
                    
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

                    @if($recharge->description)
                    <div class="row">
                        <div class="col-12">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Descrição</label>
                                <p class="mb-0">{{ $recharge->description }}</p>
                            </div>
                        </div>
                    </div>
                    @endif

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Data da Solicitação</label>
                                <p class="mb-0">{{ $recharge->created_at->format('d/m/Y H:i') }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Saldo Atual do Parceiro</label>
                                <p class="mb-0 h5">{{ $recharge->partner->formatted_balance }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title mb-4">Processar Recarga</h5>
                    
                    <form action="{{ route('admin.balance.process-recharge', $recharge) }}" method="POST">
                        @csrf
                        
                        <div class="mb-3">
                            <label for="status" class="form-label">Ação <span class="text-danger">*</span></label>
                            <select class="form-select @error('status') is-invalid @enderror" 
                                    id="status" 
                                    name="status" 
                                    required>
                                <option value="">Selecione...</option>
                                <option value="approved" {{ old('status') == 'approved' ? 'selected' : '' }}>
                                     Aprovar Recarga
                                </option>
                                <option value="rejected" {{ old('status') == 'rejected' ? 'selected' : '' }}>
                                     Rejeitar Recarga
                                </option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="notes" class="form-label">Observações</label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" 
                                      id="notes" 
                                      name="notes" 
                                      rows="4"
                                      placeholder="Observações sobre o processamento...">{{ old('notes') }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="alert alert-info">
                            <h6 class="alert-heading"><i class="bx bx-info-circle me-2"></i>Importante</h6>
                            <ul class="mb-0">
                                <li><strong>Aprovar:</strong> O valor será adicionado ao saldo do parceiro</li>
                                <li><strong>Rejeitar:</strong> A recarga será marcada como rejeitada sem alterar o saldo</li>
                            </ul>
                        </div>

                        <div class="d-grid gap-2">
                            <a href="{{ route('admin.balance.pending-recharges') }}" class="btn btn-secondary">
                                <i class="bx bx-arrow-back me-1"></i>Cancelar
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bx bx-check-circle me-1"></i>Processar Recarga
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const statusSelect = document.getElementById('status');
    const notesTextarea = document.getElementById('notes');
    
    statusSelect.addEventListener('change', function() {
        const selectedStatus = this.value;
        
        if (selectedStatus === 'approved') {
            notesTextarea.placeholder = 'Observações sobre a aprovação (opcional)...';
        } else if (selectedStatus === 'rejected') {
            notesTextarea.placeholder = 'Motivo da rejeição (recomendado)...';
        } else {
            notesTextarea.placeholder = 'Observações sobre o processamento...';
        }
    });
});
</script>
@endpush 