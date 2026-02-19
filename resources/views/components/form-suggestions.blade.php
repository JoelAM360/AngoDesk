<div class="row g-3">
    <div class="col-md-12 mb-3">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title mb-3">{{$title}}</h5>

                <div class="row g-3">
                    <x-input name="partner_name[]" class="col-md-8" required='required' label="Nome do Parceiro"/>
                    <x-input name="telefone[]" class="col-md-4" required='required' label="WhatsApp/Telefone" />
                    <x-input name="company_name[]" class="col-md-6" required='required' label="Nome da Empresa" />
                    <x-input name="email[]" class="col-md-6"  label="Email(Opcional)" />
                    <x-input name="atividade[]" class="col-md-6" label="Atividade(Opcional)" />
                    <x-input name="city[]" class="col-md-3" required='required' label="Cidade" />
                    <x-input name="provincia[]" class="col-md-3" required='required' label="Província" />
                    <input type="hidden" value="{{ auth()->user()->partner->id }}" name="partner_id">

                    <div class="col-md-8">
                        <label for="obs" class="form-label">Observação(Opcional)</label>
                        <textarea class="form-control" id="obs" name="obs" rows="2">{{ old('obs') }}</textarea>
                        @error('obs')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Botões de navegação da aba Empresa -->
@if ($end == 'true')
<div class="tab-navigation">
     <button type="button" class="btn btn-secondary btn-lg px-5" id="clearUserBtn">
        <i class="fas fa-eraser me-2"></i>Limpar
    </button>
    <button type="submit" class="btn btn-primary btn-lg px-5 ms-2">
       <i class="fas fa-save me-2"></i>Indicar Parceiro
    </button>
</div>
@endif



                        
