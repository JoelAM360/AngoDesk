@extends('layouts.layout')

@section('title', 'Editar Empresa')

@section('page-title', 'Editar Empresa: ' . $empresa->nome)

@section('content')
    <style>
        .empresa-form-card {
            background-color: #fff;
            border-radius: 10px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: var(--box-shadow);
            border-left: 4px solid #0d6efd;
        }

        .section-title {
            border-bottom: 1px solid #e0e0e0;
            padding-bottom: 10px;
            margin-bottom: 20px;
            color: #495057;
        }

        .form-group {
            margin-bottom: 1rem;
        }

        .current-logo {
            max-width: 200px;
            max-height: 200px;
            border: 1px solid #dee2e6;
            border-radius: 4px;
            padding: 5px;
            margin-bottom: 10px;
        }
    </style>

    <div class="row">
        <div class="col-12 mb-4">
            <a href="{{ url()->previous() }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i> Voltar
            </a>
        </div>

        <div class="col-12">
            <div class="empresa-form-card">
                <h4 class="mb-4"><i class="fas fa-building me-2"></i> Editar Dados da Empresa</h4>

                <form action="{{ route('licencas.update-empresa', $empresa->id) }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <!-- Nome da Empresa -->
                    <div class="form-group mb-3">
                        <label for="nome" class="form-label">Nome da Empresa: <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nome" name="nome"
                            value="{{ old('nome', $empresa->nome) }}" required>
                        @error('nome') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <!-- NIF -->
                    <div class="form-group mb-3">
                        <label for="nif" class="form-label">NIF: <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nif" name="nif" disabled value="{{ old('nif', $empresa->nif) }}"
                            required>
                        @error('nif') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
            
                    <!-- Nome do Proprietário -->
                    <div class="form-group mb-3">
                        <label for="nome_proprietario" class="form-label">Nome do Proprietário: <span
                                class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nome_proprietario" name="nome_proprietario"
                            value="{{ old('nome_proprietario', $empresa->nome_proprietario) }}" required>
                        @error('nome_proprietario') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <!-- Número do Proprietário -->
                    <div class="form-group mb-3">
                        <label for="numero_proprietario" class="form-label">Número do Proprietário: <span
                                class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="numero_proprietario" name="numero_proprietario"
                            value="{{ old('numero_proprietario', $empresa->numero_proprietario) }}" required>
                        @error('numero_proprietario') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <!-- Código de Fatura -->
                    <div class="form-group mb-3">
                        <label for="cod_fatura" class="form-label">Código de Fatura: <span
                                class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="cod_fatura" name="cod_fatura"
                            value="{{ old('cod_fatura', $empresa->cod_fatura) }}" required>
                        @error('cod_fatura') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <!-- Telefone Principal -->
                    <div class="form-group mb-3">
                        <label for="tel_um" class="form-label">Telefone Principal: <span
                                class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="tel_um" name="contacto"
                            value="{{ old('contacto', $empresa->contacto) }}" required>
                        @error('contacto') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <!-- E-mail -->
                    <div class="form-group mb-3">
                        <label for="email" class="form-label">E-mail: <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" id="email" name="email"
                            value="{{ old('email', $empresa->email) }}" required>
                        @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <!-- Província -->
                    <div class="form-group mb-3">
                        <label for="pais" class="form-label">Província: <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="pais" name="provincia"
                            value="{{ old('provincia', $empresa->provincia) }}" required>
                        @error('provincia') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <!-- Cidade -->
                    <div class="form-group mb-3">
                        <label for="cidade" class="form-label">Cidade: <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="cidade" name="cidade"
                            value="{{ old('cidade', $empresa->cidade) }}" required>
                        @error('cidade') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <!-- Endereço -->
                    <div class="form-group mb-3">
                        <label for="endereco" class="form-label">Rua/Endereço: <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="endereco" name="endereco" rows="2"
                            required>{{ old('endereco', $empresa->endereco) }}</textarea>
                        @error('endereco') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <!-- Regime -->
                    <div class="form-group mb-3">
                        <label for="regime" class="form-label">Regime: <span class="text-danger">*</span></label>
                        <select class="form-select" id="regime" name="regime" required disabled>
                            <option value="Regime de Exclusão" {{ old('regime', $empresa->regime) == 'Regime de Exclusão' ? 'selected' : '' }}>Regime de Exclusão</option>
                            <option value="Regime Simplificado" {{ old('regime', $empresa->regime) == 'Regime Simplificado' ? 'selected' : '' }}>Regime Simplificado</option>
                            <option value="Regime Geral" {{ old('regime', $empresa->regime) == 'Regime Geral' ? 'selected' : '' }}>Regime Geral</option>
                        </select>
                        @error('regime') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>


                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="{{ route('licencas.show-empresa', $empresa->id) }}" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Salvar Alterações</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Validação de formulário personalizada
            const form = document.querySelector('form');
            form.addEventListener('submit', function (e) {
                let isValid = true;

                // Verificar NIF como número
                const nifInput = document.getElementById('nif');
                if (nifInput.value && isNaN(nifInput.value)) {
                    alert('O campo NIF deve conter apenas números.');
                    nifInput.focus();
                    isValid = false;
                }

                // Verificar tamanho do arquivo
                const fotoInput = document.getElementById('foto');
                if (fotoInput.files.length > 0) {
                    const fileSize = fotoInput.files[0].size;
                    const maxSize = 2 * 1024 * 1024; // 2MB
                    if (fileSize > maxSize) {
                        alert('O tamanho do arquivo excede o limite de 2MB.');
                        fotoInput.focus();
                        isValid = false;
                    }
                }

                if (!isValid) {
                    e.preventDefault();
                }
            });
        });
    </script>
@endsection