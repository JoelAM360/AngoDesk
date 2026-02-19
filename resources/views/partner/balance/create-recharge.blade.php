@extends('layouts.layout')

@section('title', 'Nova Recarga - ' . $partner->company_name)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-flex align-items-center justify-content-between">
                <h4 class="mb-0">Nova Recarga de Saldo</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('partners.show', $partner) }}">{{ $partner->company_name }}</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('partner.balance.dashboard', $partner) }}">Saldo</a></li>
                        <li class="breadcrumb-item active">Nova Recarga</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <h5 class="card-title">Informações do Parceiro</h5>
                            <p><strong>Empresa:</strong> {{ $partner->company_name }}</p>
                            <p><strong>Saldo Atual:</strong> {{ $partner->formatted_balance }}</p>
                            <p><strong>Nível:</strong> Nível {{ $partner->user->level == 1 ? '2' : '1' }}</p>
                        </div>
                    </div>

                    <form action="{{ route('partner.balance.store-recharge', $partner) }}" method="POST">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="amount" class="form-label">Valor da Recarga <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text">AOA</span>
                                        <input type="number" 
                                               class="form-control @error('amount') is-invalid @enderror" 
                                               id="amount" 
                                               name="amount" 
                                               step="0.01" 
                                               min="0.01" 
                                               max="999999.99"
                                               value="{{ old('amount') }}"
                                               placeholder="0,00"
                                               required>
                                    </div>
                                    @error('amount')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">Valor mínimo: AOA 0,01 | Valor máximo: AOA 999.999,99</small>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="payment_method" class="form-label">Método de Pagamento</label>
                                    <select class="form-select @error('payment_method') is-invalid @enderror" 
                                            id="payment_method" 
                                            name="payment_method">
                                        <option value="">Selecione...</option>
                                        <option value="transferencia" {{ old('payment_method') == 'transferencia' ? 'selected' : '' }}>Transferência Bancária</option>
                                        <option value="cartao" {{ old('payment_method') == 'cartao' ? 'selected' : '' }}>Cartão de Crédito/Débito</option>
                                        <option value="dinheiro" {{ old('payment_method') == 'dinheiro' ? 'selected' : '' }}>Dinheiro</option>
                                        <option value="multicaixa" {{ old('payment_method') == 'multicaixa' ? 'selected' : '' }}>Multicaixa</option>
                                        <option value="outro" {{ old('payment_method') == 'outro' ? 'selected' : '' }}>Outro</option>
                                    </select>
                                    @error('payment_method')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="reference" class="form-label">Número de Referência</label>
                                    <input type="text" 
                                           class="form-control @error('reference') is-invalid @enderror" 
                                           id="reference" 
                                           name="reference" 
                                           value="{{ old('reference') }}"
                                           placeholder="Ex: REF123456">
                                    @error('reference')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">Número de referência do pagamento (opcional)</small>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="description" class="form-label">Descrição</label>
                                    <textarea class="form-control @error('description') is-invalid @enderror" 
                                              id="description" 
                                              name="description" 
                                              rows="3"
                                              placeholder="Descrição adicional da recarga...">{{ old('description') }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <div class="alert alert-info">
                                    <h6 class="alert-heading"><i class="bx bx-info-circle me-2"></i>Informação Importante</h6>
                                    <p class="mb-0">
                                        Após submeter esta solicitação de recarga, ela ficará pendente de aprovação. 
                                        Você receberá uma notificação quando a recarga for processada.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('partner.balance.dashboard', $partner) }}" class="btn btn-secondary">
                                        <i class="bx bx-arrow-back me-1"></i>Cancelar
                                    </a>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bx bx-plus-circle me-1"></i>Solicitar Recarga
                                    </button>
                                </div>
                            </div>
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
    // Formatação do campo de valor
    const amountInput = document.getElementById('amount');
    
    amountInput.addEventListener('input', function(e) {
        let value = e.target.value;
        
        // Remove caracteres não numéricos exceto ponto
        value = value.replace(/[^\d.]/g, '');
        
        // Garante apenas um ponto decimal
        const parts = value.split('.');
        if (parts.length > 2) {
            value = parts[0] + '.' + parts.slice(1).join('');
        }
        
        // Limita a 2 casas decimais
        if (parts.length === 2 && parts[1].length > 2) {
            value = parts[0] + '.' + parts[1].substring(0, 2);
        }
        
        e.target.value = value;
    });
});
</script>
@endpush 