@extends('layouts.layout')

@section('title', 'Emitir Nova Licença')

@section('page-title', 'Emitir Nova Licença')

@section('content')
                                    <style>
                                        .license-form-card {
                                            background-color: #fff;
                                            border-radius: 10px;
                                            padding: 25px;
                                            margin-bottom: 20px;
                                            box-shadow: var(--box-shadow);
                                            border-left: 4px solid #28a745;
                                        }

                                        .section-title {
                                            border-bottom: 1px solid #e0e0e0;
                                            padding-bottom: 10px;
                                            margin-bottom: 20px;
                                            color: #495057;
                                        }

                                        .option-card {
                                            cursor: pointer;
                                            padding: 15px;
                                            border-radius: 8px;
                                            border: 1px solid #dee2e6;
                                            margin-bottom: 15px;
                                            transition: all 0.2s;
                                        }

                                        .option-card:hover {
                                            transform: translateY(-3px);
                                            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
                                        }

                                        .option-card.selected {
                                            border-color: #28a745;
                                            background-color: rgba(40, 167, 69, 0.05);
                                        }

                                        .option-card .form-check-input {
                                            margin-top: 0;
                                        }

                                        .option-title {
                                            font-weight: 600;
                                            margin-bottom: 5px;
                                        }

                                        .option-description {
                                            color: #6c757d;
                                            font-size: 0.9rem;
                                        }

                                        .option-price {
                                            font-weight: bold;
                                            color: #28a745;
                                            font-size: 1.1rem;
                                            margin-top: 5px;
                                        }

                                        .bg-light-gray {
                                            background-color: #f8f9fa;
                                        }

                                        .form-group {
                                            margin-bottom: 1rem;
                                        }
                                    </style>

                                    <div class="row">
                                        <div class="col-12 mb-4">
                                            <a href="{{ route('licencas.index') }}" class="btn btn-secondary">
                                                <i class="fas fa-arrow-left me-2"></i> Voltar para Lista
                                            </a>
                                        </div>

                                        <div class="col-12">
                                            <!-- Adicionar este bloco após os alerts de notificação, antes do conteúdo principal da página -->
                                            @if(session('error'))
                                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                                    {{ session('error') }}
                                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                                </div>
                                            @endif

                                            {{-- Acessar os dados da licença vinda da session --}}
                                            @php
        $licencaAng = request('licencaAng');
                                            @endphp

                                            @if(session('warning'))
                                                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                                                    {!! session('warning') !!}
                                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                                </div>
                                            @endif


                                            @if(session('success'))
                                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                                    {{ session('success') }}
                                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                                </div>
                                            @endif

                                            @if ($errors->any())
                                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                                    <ul class="mb-0">
                                                        @foreach ($errors->all() as $error)
                                                            <li>{{ $error }}</li>
                                                        @endforeach
                                                    </ul>
                                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                                </div>
                                            @endif
                                            <div class="license-form-card">
                                                <h4 class="mb-4"><i class="fas fa-key me-2"></i> Emitir Nova Licença</h4>

                                                <form action="{{ route('licencas.store') }}" method="POST" enctype="multipart/form-data">
                                                    @csrf

                                                    <!-- Step 1: Selecionar Cliente -->
                                                    <div class="mb-4">
                                                        <h5 class="section-title"><i class="fas fa-user me-2"></i> 1. Selecionar Cliente</h5>
                                                        <div class="row mb-3">
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label for="empresa_id" class="form-label">Selecione um cliente existente com Licenças
                                                                        de Teste:</label>
                                                                    <select class="selectpicker form-control" 
                                                            data-style="bg-none"
                                                            data-live-search="true" id="empresa_id" name="empresa_id">
                                                                <option value="">-- Selecione um cliente --</option>
                                                                @foreach ($empresas as $empresa)
                                                                    <option value="{{ $empresa->id }}"
                                                                        @if ($licencaAng && $licencaAng == $empresa->nif) selected @endif>
                                                                        {{ $empresa->nome }} ({{ $empresa->nif }})
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label class="form-label">Ou:</label>
                                                                    <button type="button" class="btn btn-outline-primary w-100" data-bs-toggle="collapse"
                                                                        data-bs-target="#novoClienteCollapse">
                                                                        <i class="fas fa-plus-circle me-2"></i> Cadastrar Novo Cliente
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <!-- Formulário para novo cliente (inicialmente colapsado) -->
                                                        <div class="collapse" id="novoClienteCollapse">
                                                            <div class="card card-body bg-light-gray mb-3">
                                                                <h5 class="mb-3">Dados da Empresa</h5>

                                                                <div class="row">
                                                                    <div class="col-md-6">
                                                                        <div class="form-group mb-3">
                                                                            <label for="nome" class="form-label">Nome da Empresa: <span
                                                                                    class="text-danger">*</span></label>
                                                                            <input type="text" class="form-control" id="nome" name="nome"
                                                                                placeholder="Nome comercial" value="{{ old('nome') }}">
                                                                            @error('nome') <small class="text-danger">{{ $message }}</small> @enderror
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="form-group mb-3">
                                                                            <label for="nif" class="form-label">NIF: <span
                                                                                    class="text-danger">*</span></label>
                                                                            <input type="text" class="form-control" id="nif" name="nif"
                                                                                placeholder="Número de Identificação Fiscal" value="{{ old('nif') }}">
                                                                            @error('nif') <small class="text-danger">{{ $message }}</small> @enderror
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                <div class="row">
                                                                    <div class="col-md-6">
                                                                        <div class="form-group mb-3">
                                                                            <label for="nome_proprietario" class="form-label">Nome do Proprietário: <span
                                                                                    class="text-danger">*</span></label>
                                                                            <input type="text" class="form-control" id="nome_proprietario"
                                                                                name="nome_proprietario" placeholder="Nome do proprietário"
                                                                                value="{{ old('nome_proprietario') }}">
                                                                            @error('nome_proprietario') <small class="text-danger">{{ $message }}</small>
                                                                            @enderror
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="form-group mb-3">
                                                                            <label for="numero_proprietario" class="form-label">Número do Proprietário:
                                                                                <span class="text-danger">*</span></label>
                                                                            <input type="text" class="form-control" id="numero_proprietario"
                                                                                name="numero_proprietario" placeholder="Número do proprietário"
                                                                                value="{{ old('numero_proprietario') }}">
                                                                            @error('numero_proprietario') <small class="text-danger">{{ $message }}</small>
                                                                            @enderror
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                <div class="row">
                                                                    <div class="col-md-6">
                                                                        <div class="form-group mb-3">
                                                                            <label for="registo_civil" class="form-label">Registro Civil:</label>
                                                                            <input type="text" class="form-control" id="registo_civil" name="registo_civil"
                                                                                placeholder="Número de registro" value="{{ old('registo_civil') }}">
                                                                            @error('registo_civil') <small class="text-danger">{{ $message }}</small>
                                                                            @enderror
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="form-group mb-3">
                                                                            <label for="cod_fatura" class="form-label">Código de Fatura: <span
                                                                                    class="text-danger">*</span></label>
                                                                            <input type="text" class="form-control" id="cod_fatura" name="cod_fatura"
                                                                                placeholder="Ex: 00" value="{{ old('cod_fatura', '00') }}">
                                                                            @error('cod_fatura') <small class="text-danger">{{ $message }}</small> @enderror
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                <div class="form-group mb-3">
                                                                    <label for="razao_social" class="form-label">Razão Social:</label>
                                                                    <textarea class="form-control" id="razao_social" name="razao_social" rows="2"
                                                                        placeholder="Razão social completa">{{ old('razao_social') }}</textarea>
                                                                    @error('razao_social') <small class="text-danger">{{ $message }}</small> @enderror
                                                                </div>

                                                                <div class="form-group mb-3">
                                                                    <label for="tipo_de_negocio" class="form-label">Tipo de Negócio:</label>
                                                                    <textarea class="form-control" id="tipo_de_negocio" name="tipo_de_negocio" rows="2"
                                                                        placeholder="Breve Descrição do Negócio">{{ old('tipo_de_negocio') }}</textarea>
                                                                    @error('tipo_de_negocio') <small class="text-danger">{{ $message }}</small> @enderror
                                                                </div>

                                                                <h5 class="mb-3 mt-4">Contato</h5>

                                                                <div class="row">
                                                                    <div class="col-md-6">
                                                                        <div class="form-group mb-3">
                                                                            <label for="contacto" class="form-label">Telefone Principal: <span
                                                                                    class="text-danger">*</span></label>
                                                                            <input type="text" class="form-control" id="contacto" name="contacto"
                                                                                placeholder="Ex: +244 923456789" value="{{ old('contacto') }}">
                                                                            @error('contacto') <small class="text-danger">{{ $message }}</small> @enderror
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="form-group mb-3">
                                                                            <label for="tel_dois" class="form-label">Telefone Alternativo:</label>
                                                                            <input type="text" class="form-control" id="tel_dois" name="tel_dois"
                                                                                placeholder="Número adicional" value="{{ old('tel_dois') }}">
                                                                            @error('tel_dois') <small class="text-danger">{{ $message }}</small> @enderror
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                <div class="row">
                                                                    <div class="col-md-6">
                                                                        <div class="form-group mb-3">
                                                                            <label for="email" class="form-label">E-mail: <span
                                                                                    class="text-danger">*</span></label>
                                                                            <input type="email" class="form-control" id="email" name="email"
                                                                                placeholder="exemplo@dominio.com" value="{{ old('email') }}">
                                                                            @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="form-group mb-3">
                                                                            <label for="site" class="form-label">Site: </label>
                                                                            <input type="text" class="form-control" id="site" name="site"
                                                                                placeholder="www.exemplo.com" value="{{ old('site') }}">
                                                                            @error('site') <small class="text-danger">{{ $message }}</small> @enderror
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                <h5 class="mb-3 mt-4">Endereço</h5>

                                                                <div class="row">
                                                                    <div class="col-md-6">
                                                                        <div class="form-group mb-3">
                                                                            <label for="pais" class="form-label">País: <span
                                                                                    class="text-danger">*</span></label>
                                                                            <input type="text" class="form-control" id="pais" name="pais"
                                                                                value="{{ old('pais', 'Angola') }}">
                                                                            @error('pais') <small class="text-danger">{{ $message }}</small> @enderror
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="form-group mb-3">
                                                                            <label for="cidade" class="form-label">Cidade: <span
                                                                                    class="text-danger">*</span></label>
                                                                            <input type="text" class="form-control" id="cidade" name="cidade"
                                                                                placeholder="Ex: Luanda" value="{{ old('cidade') }}">
                                                                            @error('cidade') <small class="text-danger">{{ $message }}</small> @enderror
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                <div class="form-group mb-3">
                                                                    <label for="endereco" class="form-label">Rua/Endereço: <span
                                                                            class="text-danger">*</span></label>
                                                                    <textarea class="form-control" id="endereco" name="endereco" rows="2"
                                                                        placeholder="Endereço completo">{{ old('endereco') }}</textarea>
                                                                    @error('endereco') <small class="text-danger">{{ $message }}</small> @enderror
                                                                </div>

                                                                <div class="form-group mb-3">
                                                                    <label for="regime" class="form-label">Regime: <span
                                                                            class="text-danger">*</span></label>
                                                                    <select class="form-select" id="regime" name="regime">
                                                                        <option value="">Selecione o regime</option>
                                                                        <option value="Regime de Exclusão" {{ old('regime') == 'Regime Especial' ? 'selected' : '' }}>Regime de Exclusão</option>
                                                                        <option value="Regime Simplificado" {{ old('regime') == 'Regime Simplificado' ? 'selected' : '' }}>Regime Simplificado</option>
                                                                        <option value="Regime Geral" {{ old('regime') == 'Regime Geral' ? 'selected' : '' }}>
                                                                            Regime Geral</option>

                                                                    </select>
                                                                    @error('regime') <small class="text-danger">{{ $message }}</small> @enderror
                                                                </div>

                                                                <div class="form-group mb-3">
                                                                    <label for="foto" class="form-label">Logo da Empresa:</label>
                                                                    <input type="file" class="form-control" id="foto" name="foto" accept="image/*">
                                                                    <div class="form-text">Formatos aceitos: JPG, PNG. Tamanho máximo: 2MB</div>
                                                                    @error('foto') <small class="text-danger">{{ $message }}</small> @enderror
                                                                </div>
                                                            </div>
                                                        </div>

                                                    </div>

                                                    <!-- Step 2: Configurar Licença -->
                                                    <div class="mb-4">
                                                        <h5 class="section-title"><i class="fas fa-cogs me-2"></i> 2. Configurar Licença</h5>

                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label for="modulo" class="form-label">Módulo:</label>
                                                                    <select class="form-select" id="modulo" name="modulo" required>
                                                                        <option value="Faturação">Faturação</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label for="tipo_licenca" class="form-label">Tipo de Licença:</label>
                                                                    <select class="form-select" id="tipo_licenca" name="tipo_licenca" required>
                                                                        <option value="Web">Web</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="row">

                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <label for="dispositivos_permitidos" class="form-label">Dispositivos Permitidos:</label>
                                                                        <select class="form-select" id="dispositivos_permitidos"
                                                                            onchange="selectPrice(this, {{Auth::user()->level}})" name="dispositivos_permitidos"
                                                                            required>
                                                                            <option value="">Selecione uma opção</option>
                                                                            <option value="1">1 User + 1 Sessão</option>
                                                                            <option value="3">3 User + 3 Sessão</option>
                                                                            <option value="5">5 User + 5 Sessão</option>
                                                                            <option value="8">8 User + 8 Sessão</option>
                                                                            <option value="ilimitado">Ilimitado</option>
                                                                        </select>
                                                                    </div>
                                                                </div>

                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label for="situacao" class="form-label">Situação:</label>
                                                                    <select class="form-select" id="situacao" name="situacao" required onchange="selectTestDays(10)">
                                                                        <option value="">Selecione uma opção</option>
                                                                        <option value="Producao">Produção</option>
                                                                        <option value="Teste">Teste</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        @php
        $name = auth()->user()->loadMissing('partner')->partner->company_name ?? 'APTO';
                                                        @endphp
                                                        <div class="form-group">
                                                            <label for="parceiro" class="form-label">Parceiro:</label>
                                                            <input type="text" {{$name !== 'APTO' ? 'disabled' : ''}} class="form-control" id="parceiro"
                                                                name="parceiro" value="{{ $name }}" required>
                                                            <input type="hidden" class="form-control" id="parceiro" name="parceiro" value="{{ $name }}"
                                                                required>
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="password" class="form-label">Senha de Acesso:</label>
                                                            <input type="text" class="form-control" id="password" name="password" value="{{ old('password') }}" required>
                                                        </div>
                                                    </div>

                                                    <!-- Step 3: Selecionar Período -->
                                                    <div class="mb-4">
                                                        <x-card-select-periodo />
                                                    </div>

                                                    @if(auth()->user()->level == 1)
                                                        <input type="hidden" name="precoBase" id="precoBase" value="14250">
                                                    @elseif(auth()->user()->level == 2)
                                                        <input type="hidden" name="precoBase" id="precoBase" value="18750">
                                                    @endif

                                                    <!-- Resumo e Confirmação -->
                                                    <div class="mb-4">
                                                        <h5 class="section-title"><i class="fas fa-check-circle me-2"></i> 4. Resumo e Confirmação</h5>

                                                        <div class="card">
                                                            <div class="card-body">
                                                                <div class="d-flex justify-content-between mb-2">
                                                                    <span>Data de Emissão:</span>
                                                                    <span>{{ date('d/m/Y') }}</span>
                                                                </div>
                                                                <div class="d-flex justify-content-between mb-2">
                                                                    <span>Período:</span>
                                                                    <span id="periodoResumo">30 dias</span>

                                                                    <span class="d-none" id="precoResumoLabel">Preço da Emissão:</span>
                                                                    <span class="d-none" id="precoResumo">30 dias</span>
                                                                </div>
                                                                <div class="d-flex justify-content-between mb-2">
                                                                    <span>Data de Expiração:</span>
                                                                    <span id="dataExpiracaoResumo">
                                                                        @php
        $dataExpiracao = (new DateTime())->modify('+30 days');
        echo $dataExpiracao->format('d/m/Y');
                                                                        @endphp
                                                                    </span>
                                                                </div>
                                                                <hr>
                                                                <div class="d-flex justify-content-between">
                                                                    <span><strong>Status Inicial:</strong></span>
                                                                    <span><strong>Activo</strong></span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                                        <a href="{{ route('licencas.index') }}" class="btn btn-secondary">Cancelar</a>
                                                        <button type="submit" class="btn btn-success">Emitir Licença</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
@endsection

@section('scripts')

    <script type="text/javascript">
        $(document).ready(function() {
            $('#empresa_id').selectpicker();
        });
    </script>
    
        <script>
        //Selecinar dias de Teste
            function selectTestDays(dias) {
                // Definir valor do input hidden
                const diasInput = document.getElementById('dias');
                if(document.getElementById('situacao').value === 'Teste'){
                    diasInput.value = dias;
                    diasInput.disabled = false;
                   // Remover classe selected de todas as opções
                    document.querySelectorAll('.option-card').forEach(card => {
                        card.querySelector('.form-check-input').checked = false;
                        card.classList.remove('selected');
                    });
                } 

                // Atualizar o resumo
                updateSummary(dias);
            }
        </script>

    <script>
        // Função para selecionar período
        function selectPeriod(element, dias) {
            // Remover classe selected de todas as opções
            document.querySelectorAll('.option-card').forEach(card => {
                card.classList.remove('selected');
            });

            // Adicionar classe selected ao elemento clicado
            element.classList.add('selected');
            
            document.getElementById("situacao").selectedIndex = 1;

            // Selecionar o radio button correspondente
            document.getElementById('period' + dias).checked = true;

            // Limpar o campo de dias personalizado
            const customDays = document.getElementById('customDays');
            if (customDays) {
                customDays.value = '';
            }

            // Atualizar o resumo
            updateSummary(dias);
        }

        // Função para atualizar o resumo com base nos dias selecionados
        function updateSummary(dias) {
            document.getElementById('periodoResumo').textContent = dias + ' dias';
            /*let preco =['180' => '15.000 AOA', '365' => '25.000 AOA'];

            if(dias == 180 || dias == 365){
                document.getElementById('precoResumoLabel').classList.remove('d-none');
                document.getElementById('precoResumo').classList.remove('d-none');
                document.getElementById('periodoResumo').textContent = preco[dias];
            } 
    */
            // Calcular nova data de expiração
            const dataAtual = new Date();
            dataAtual.setDate(dataAtual.getDate() + parseInt(dias));

            // Formatar a data para exibição
            const dia = String(dataAtual.getDate()).padStart(2, '0');
            const mes = String(dataAtual.getMonth() + 1).padStart(2, '0');
            const ano = dataAtual.getFullYear();

            document.getElementById('dataExpiracaoResumo').textContent = `${dia}/${mes}/${ano}`;
        }

        // Função principal quando o DOM estiver pronto
        document.addEventListener('DOMContentLoaded', function () {
            const empresaSelect = document.getElementById('empresa_id');
            const novoClienteCollapse = document.getElementById('novoClienteCollapse');
            const novoClienteBtn = document.querySelector('[data-bs-target="#novoClienteCollapse"]');
            const form = document.querySelector('form');
            const customDaysInput = document.getElementById('customDays');

            // Função para atualizar campos do novo cliente
            function updateNewClientFields() {
                const novoClienteInputs = novoClienteCollapse.querySelectorAll('input, select, textarea');

                if (empresaSelect.value) {
                    // Cliente existente foi selecionado, desabilitar e limpar campos de novo cliente
                    novoClienteInputs.forEach(input => {
                        input.disabled = true;
                        // Limpar apenas campos de texto/número, não botões
                        if (input.type !== 'button' && input.type !== 'submit') {
                            if (input.type === 'select-one') {
                                input.selectedIndex = 0;
                            } else {
                                input.value = '';
                            }
                        }
                    });

                    // Fechar o collapse
                    try {

                        let bsCollapse = bootstrap.Collapse.getInstance(novoClienteCollapse);
                        if (bsCollapse) {
                            bsCollapse.hide();
                        } /*else {
                                                new bootstrap.Collapse(novoClienteCollapse, { hide: true });
                                                alert("Teste 12")
                                            }*/
                    } catch (e) {
                        // Fallback se o objeto bootstrap não estiver disponível
                        $(novoClienteCollapse).collapse('hide');
                    }
                } else {
                    // Nenhum cliente foi selecionado, habilitar campos de novo cliente
                    novoClienteInputs.forEach(input => {
                        input.disabled = false;
                    });
                }
            }

            // Quando o select de empresa mudar
            empresaSelect.addEventListener('change', updateNewClientFields);

            // Quando o botão de novo cliente for clicado
            if (novoClienteBtn) {
                novoClienteBtn.addEventListener('click', function () {
                    empresaSelect.value = '';
                    updateNewClientFields();
                });
            }

            // Quando o collapse de novo cliente abrir
            novoClienteCollapse.addEventListener('shown.bs.collapse', function () {
                // Limpar o select de empresa existente
                empresaSelect.value = '';
                updateNewClientFields();
            });

            // Detectar mudanças no campo de dias personalizado
            if (customDaysInput) {
                customDaysInput.addEventListener('input', function () {
                    if (this.value) {
                        // Remover seleção dos cartões de opção
                        document.querySelectorAll('.option-card').forEach(card => {
                            card.classList.remove('selected');
                        });

                        // Desmarcar todos os radio buttons
                        document.querySelectorAll('input[name="dias"]').forEach(radio => {
                            radio.checked = false;
                        });

                        // Atualizar o resumo com o valor personalizado
                        updateSummary(this.value);
                    }
                });
            }

            // Lidar com o envio do formulário
            form.addEventListener('submit', function (e) {
                // Verificar se cliente foi selecionado ou novo cliente foi preenchido
                const empresaId = empresaSelect.value;
                const novoNome = document.getElementById('nome').value;
                const novoNif = document.getElementById('nif').value;

                if (!empresaId && (!novoNome || !novoNif)) {
                    e.preventDefault(); // Impedir envio apenas se faltarem dados críticos
                    alert('Por favor, selecione um cliente existente ou preencha os dados do novo cliente (nome e NIF são obrigatórios).');
                    return;
                }

                // Verificar seleção de dias
                const radioDias = document.querySelector('input[name="dias"]:checked');
                const diasCustom = customDaysInput ? customDaysInput.value : '';

                if (!radioDias && !diasCustom) {
                    e.preventDefault();
                    alert('Por favor, selecione um período de validade para a licença.');
                    return;
                }

                // Se chegou aqui, o formulário será enviado normalmente
                // Desabilitar os campos de novo cliente se uma empresa existente foi selecionada
                if (empresaId) {
                    const novoClienteInputs = novoClienteCollapse.querySelectorAll('input, select, textarea');
                    novoClienteInputs.forEach(input => {
                        if (input.type !== 'button' && input.type !== 'submit' && input.type !== 'hidden') {
                            input.disabled = true;
                        }
                    });
                }
            });
        });

        // Função para selecionar preços:
        function selectPriceOld(sessao, level) {
            const type = document.getElementById("tipo_licenca").value; // ← pega o valor correto ("Web" ou "Desktop")

            let price = {};

            if (level == 1) {

                // Nível 2 (N2)
                price = {
                    'Web': {
                        "ilimitado": 9500.0
                    },
                    'Desktop': {
                        "ilimitado": 10500
                    }
                };
            } else if (level == 2) {
                // Nível 1 (N1)
                price = {
                    'Web': {
                        1: 12500,
                        3: 14500,
                        5: 16500,
                        8: 18500,
                        "ilimitado": 20500
                    },
                    'Desktop': { // Ajustar Preço do DeskTop:
                        1: 5500,
                        3: 20500,
                        5: 12500,
                        8: 44500,
                        "ilimitado": 56500
                    }
                };
            }

            // Verifica se existe preço para o tipo e sessão escolhidos
            if (price[type] && price[type][sessao.value]) {
                const precoBase = price[type][sessao.value];

                // Atualiza os elementos do HTML
                document.getElementById('mes6').innerText =
                    "AOA " + (precoBase / 2).toLocaleString('pt-AO') + ",00";

                document.getElementById('1ano').innerText =
                    "AOA " + precoBase.toLocaleString('pt-AO') + ",00";
            } else {
                // Caso algo não seja encontrado
                document.getElementById('mes6').innerText = "—";
                document.getElementById('1ano').innerText = "—";
            }
        }
        
        
        // Função para selecionar preços:
        function selectPrice(sessao, level) {
            const type = document.getElementById("tipo_licenca").value; // ← pega o valor correto ("Web" ou "Desktop")

            let price = {};

            if (level == 1) {

                // Nível 2 (N2)
                price = {
                    'Web': {
                        1: 9500,
                        3: 9500,
                        5: 9500,
                        8: 9500,
                        "ilimitado": 9500.0
                    },
                    'Desktop': {
                        1: 10500,
                        3: 10500,
                        5: 10500,
                        8: 10500,
                        "ilimitado": 10500
                    }
                };
            } else if (level == 2) {
                // Nível 1 (N1)
                price = {
                    'Web': {
                        1: 12500,
                        3: 14500,
                        5: 16500,
                        8: 18500,
                        "ilimitado": 20500
                    },
                    'Desktop': { // Ajustar Preço do DeskTop:
                        1: 5500,
                        3: 20500,
                        5: 12500,
                        8: 44500,
                        "ilimitado": 56500
                    }
                };
            }

            // Verifica se existe preço para o tipo e sessão escolhidos
            if (price[type] && price[type][sessao.value]) {
                // Formata corretamente para AOA 4.750,00
                document.getElementById('mes6').innerText =
                    "AOA " + (price[type][sessao.value] / 2).toLocaleString('pt-AO', { minimumFractionDigits: 2 });

                document.getElementById('1ano').innerText =
                    "AOA " + price[type][sessao.value].toLocaleString('pt-AO', { minimumFractionDigits: 2 });

                let precoBase = price[type][sessao.value]*0.5 +price[type][sessao.value]
                document.getElementById('2ano').innerText =
                    "AOA " + precoBase.toLocaleString('pt-AO', { minimumFractionDigits: 2 });

                document.getElementById('precoBase').value= precoBase
            } 
        }
    </script>
@endsection