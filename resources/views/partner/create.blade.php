@extends('layouts.layout')

@section('title', 'Parceiros')

@section('content')
    <style>
        :root {
            --sidebar-width: 250px;
            --primary-blue: #0d6efd;
            --hover-blue: #0b5ed7;
        }

        .header {
            background-color: white;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .search-box {
            max-width: 400px;
            margin: 20px auto;
        }

        .search-container {
            position: relative;
        }

        .search-container .form-control {
            padding-right: 40px;
            border-radius: 20px;
        }

        .search-container .search-btn {
            position: absolute;
            right: 5px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--primary-blue);
        }

        .partner-form {
            background-color: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .top-buttons {
            margin-bottom: 20px;
        }

        .btn-primary {
            background-color: var(--primary-blue);
            border: none;
        }

        .btn-primary:hover {
            background-color: var(--hover-blue);
        }

        .form-label {
            font-weight: 500;
            color: #333;
        }

        .header-actions {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .header-actions .btn {
            padding: 8px 20px;
            border-radius: 20px;
        }

        .alert-container {
            margin-bottom: 20px;
        }

        .logo-preview {
            width: 100%;
            height: 200px;
            border: 2px dashed #ddd;
            border-radius: 5px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 10px;
            overflow: hidden;
            position: relative;
        }

        .logo-preview img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }

        .logo-preview .upload-icon {
            font-size: 3rem;
            color: #ccc;
        }

        .logo-preview .upload-text {
            color: #777;
            text-align: center;
            margin-top: 10px;
        }

        .form-control,
        .form-select {
            background-color: var(--bg-ligth-blue);
        }

            {
            background-color: var(--bg-ligth-blue);
        }

        .form-control:focus,
        .form-select:focus {
            background-color: var(--bg-ligth-blue);
        }

        .form-control.date-picker {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%23212529' viewBox='0 0 16 16'%3E%3Cpath d='M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5zM1 4v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V4H1z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 0.75rem center;
            background-size: 16px;
        }

        .password-group {
            position: relative;
        }

        .password-toggle {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #666;
            cursor: pointer;
        }

        /* Adicionado: Estilo para os botões de navegação entre abas */
        .tab-navigation {
            margin-top: 20px;
            display: flex;
            justify-content: space-between;
        }

        .tab-navigation.end {
            justify-content: flex-end;
        }
    </style>

    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h4 class="mb-0">Cadastro de Parceiro</h4>
            <p class="text-muted mb-0">Preencha os dados para cadastrar um novo parceiro</p>
        </div>
        <div class="header-actions">
            <a href="{{ route('partners.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-list me-2"></i>Listar Parceiros
            </a>
        </div>
    </div>

    <!-- Partner Form -->
    <div class="partner-form">
        <!-- Mensagens de feedback -->
        <div class="alert-container">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Por favor, corrija os seguintes erros:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
                </div>
            @endif
        </div>

        <form id="partnerForm" method="POST" action="{{ route('partners.store') }}" class="needs-validation"
            enctype="multipart/form-data" novalidate>
            @csrf

            <ul class="nav nav-tabs mb-4" id="partnerTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="company-tab" data-bs-toggle="tab" data-bs-target="#company"
                        type="button" role="tab" aria-controls="company" aria-selected="true">Empresa</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="user-tab" data-bs-toggle="tab" data-bs-target="#user" type="button"
                        role="tab" aria-controls="user" aria-selected="false">Responsável / Conta de Usuário</button>
                </li>
            </ul>

            <div class="tab-content" id="partnerTabContent">
                <!-- Dados da Empresa -->
                <div class="tab-pane fade show active" id="company" role="tabpanel" aria-labelledby="company-tab">
                    <div class="row g-3">
                        <div class="col-md-12 mb-3">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title mb-3">Informações da Empresa</h5>

                                    <div class="row g-3">
                                        <div class="col-md-8">
                                            <label for="company_name" class="form-label">Nome da Empresa</label>
                                            <input type="text" style=""
                                                class="form-control @error('company_name') is-invalid @enderror"
                                                id="company_name" name="company_name" value="{{ old('company_name') }}"
                                                required>
                                            @error('company_name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @else
                                                <div class="invalid-feedback">Por favor, insira o nome da empresa.</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-4">
                                            <label for="nif" class="form-label">NIF</label>
                                            <input type="text" class="form-control @error('nif') is-invalid @enderror"
                                                id="nif" name="nif" value="{{ old('nif') }}">
                                            @error('nif')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @else
                                                <div class="invalid-feedback">Por favor, insira um NIF válido.</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-6">
                                            <label for="level" class="form-label">Nível de Parceria</label>
                                            <select class="form-select @error('level') is-invalid @enderror" id="level"
                                                name="level" required>
                                                <option value="">Selecione...</option>
                                                <option value="1" {{ old('level') == '1' ? 'selected' : '' }}>Nível 2
                                                </option>
                                                <option value="2" {{ old('level') == '2' ? 'selected' : '' }}>Nível 1
                                                </option>
                                            </select>
                                            @error('level')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @else
                                                <div class="invalid-feedback">Por favor, selecione o nível do parceiro.</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-6">
                                            <label for="balance_free" class="form-label">Saldo Free</label>
                                            <select class="form-select @error('balance_free') is-invalid @enderror"
                                                id="balance_free" name="balance_free" required>
                                                <option value="">Selecione...</option>
                                                <option value="0">Sem saldo</option>
                                                <option value="82500"
                                                    {{ old('balance_free') == '82500' ? 'selected' : '' }}>Nível 2 até 15
                                                    licenças</option>
                                                <option value="120000"
                                                    {{ old('balance_free') == '120000' ? 'selected' : '' }}>Nível 1 até 15
                                                    licenças</option>
                                            </select>
                                            @error('balance_free')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @else
                                                <div class="invalid-feedback">Por favor, selecione está uma opção.</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-6">
                                            <label for="price" class="form-label">Valor Pago</label>
                                            <input type="text"
                                                class="form-control @error('price') is-invalid @enderror" id="price"
                                                name="price" value="{{ old('price', 0.0) }}" required>
                                            @error('price')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-6">
                                            <label for="balance_bonus" class="form-label">Saldo Bônus</label>
                                            <input type="text"
                                                class="form-control @error('balance_bonus') is-invalid @enderror"
                                                id="balance" name="balance_bonus"
                                                value="{{ old('balance_bonus', 0.0) }}">
                                            @error('balance')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @else
                                                <div class="invalid-feedback">Por favor, um saldo bônus</div>
                                            @enderror
                                        </div>



                                        <div class="col-md-6">
                                            <label for="seller_id" class="form-label">Vendedor</label>
                                            <select class="form-select @error('seller_id') is-invalid @enderror"
                                                id="seller_id" name="seller_id" required>
                                                <option value="">Selecione...</option>
                                                @foreach ($sellers as $seller)
                                                    <option value="{{ $seller->id }}">{{ $seller->name }}</option>
                                                @endforeach
                                            </select>
                                            @error('seller_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @else
                                                <div class="invalid-feedback">Por favor, selecione está uma opção.</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-6">
                                            <label for="proveniencia_id" class="form-label">Proveniência</label>
                                            <select class="form-select @error('proveniencia_id') is-invalid @enderror"
                                                id="proveniencia_id" name="proveniencia_id" required>
                                                <option value="">Selecione...</option>
                                                @foreach ($proveniencias as $proveniencia)
                                                    <option value="{{ $proveniencia->id }}">{{ $proveniencia->nome }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('proveniencia_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @else
                                                <div class="invalid-feedback">Por favor, selecione está uma opção.</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-6 d-none">
                                            <label for="registration_date" class="form-label">Data de Registro</label>
                                            <input type="date"
                                                class="form-control date-picker @error('registration_date') is-invalid @enderror"
                                                id="registration_date" name="registration_date"
                                                value="{{ old('registration_date') ?? date('Y-m-d') }}">
                                            @error('registration_date')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @else
                                                <div class="invalid-feedback">Por favor, selecione uma data válida.</div>
                                            @enderror
                                        </div>

                                        <!-- Adicionar na seção "Informações da Empresa" do formulário de criação, após o campo de "Data de Registro" -->
                                        <div class="col-md-12 mt-3">
                                            <h6 class="mb-3">Informações do Contrato</h6>
                                            <div class="row g-3">
                                                <div class="col-md-6">
                                                    <label for="contract_start_date" class="form-label">Data de Início do
                                                        Contrato</label>
                                                    <input type="date"
                                                        class="form-control date-picker @error('contract_start_date') is-invalid @enderror"
                                                        id="contract_start_date" name="contract_start_date"
                                                        value="{{ old('contract_start_date') }}" required>
                                                    @error('contract_start_date')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @else
                                                        <div class="invalid-feedback">Por favor, selecione uma data válida.
                                                        </div>
                                                    @enderror
                                                </div>

                                                <div class="col-md-6">
                                                    <label for="contract_end_date" class="form-label">Data de Término do
                                                        Contrato</label>
                                                    <input type="date"
                                                        class="form-control date-picker @error('contract_end_date') is-invalid @enderror"
                                                        id="contract_end_date" name="contract_end_date"
                                                        value="{{ old('contract_end_date') }}" required>
                                                    @error('contract_end_date')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @else
                                                        <div class="invalid-feedback">Por favor, selecione uma data válida.
                                                        </div>
                                                    @enderror
                                                    <div class="form-text">A data de término deve ser igual ou posterior à
                                                        data de início.</div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-12 mt-3">
                                            <h6 class="mb-3">Detalhes do Contrato</h6>
                                            <div class="row g-3">
                                                <div class="col-md-6">
                                                    <label for="contract_details" class="form-label">Observação</label>
                                                    <textarea class="form-control @error('contract_details') is-invalid @enderror" id="contract_details"
                                                        name="contract_details" rows="3">{{ old('contract_details') }}</textarea>
                                                    @error('contract_details')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @else
                                                        <div class="invalid-feedback">Por favor, insira os detalhes do
                                                            contrato.</div>
                                                    @enderror
                                                </div>

                                                <div class="col-md-6">
                                                    <label for="types_of_service" class="form-label">Tipo de
                                                        Negocio</label>
                                                    <textarea class="form-control @error('types_of_service') is-invalid @enderror" id="types_of_service"
                                                        name="types_of_service" rows="3">{{ old('types_of_service') }}</textarea>
                                                    @error('types_of_service')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @else
                                                        <div class="invalid-feedback">Por favor, insira tipo de negocio.</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="col-md-12 mb-3">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title mb-3">Endereço</h5>

                                    <div class="row g-3">
                                        <div class="col-md-12">
                                            <label for="address" class="form-label">Endereço Completo</label>
                                            <input type="text"
                                                class="form-control @error('address') is-invalid @enderror"
                                                id="address" name="address" value="{{ old('address') }}">
                                            @error('address')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @else
                                                <div class="invalid-feedback">Por favor, insira o endereço completo.</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-6">
                                            <label for="city_id" class="form-label">Cidade</label>
                                            <select class="form-select @error('city_id') is-invalid @enderror"
                                                id="city_id" name="city_id">
                                                <option value="">Selecione...</option>
                                                @foreach ($cities as $city)
                                                    <option value="{{ $city->id }}"
                                                        {{ old('city_id') == $city->id ? 'selected' : '' }}>
                                                        {{ $city->name }}, {{ $city->state }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('city_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @else
                                                <div class="invalid-feedback">Por favor, selecione uma cidade.</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-6">
                                            <label for="phone_company" class="form-label">Número da Empresa</label>
                                            <input type="text"
                                                class="form-control @error('phone_company') is-invalid @enderror"
                                                id="phone_company" name="phone_company"
                                                value="{{ old('phone_company') }}" required>
                                            @error('phone_company')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @else
                                                <div class="invalid-feedback">Por favor, insira o Número da empresa.</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-12 mb-3">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title mb-3">Logo da Empresa</h5>

                                    <div class="row g-3">
                                        <div class="col-md-12">
                                            <div class="logo-preview" id="logoPreview">
                                                <div class="text-center">
                                                    <i class="fas fa-cloud-upload-alt upload-icon"></i>
                                                    <p class="upload-text">Clique ou arraste uma imagem aqui</p>
                                                </div>
                                            </div>
                                            <input type="file"
                                                class="form-control @error('logo') is-invalid @enderror" id="logo"
                                                name="logo" accept="image/*" onchange="previewLogo(this)">
                                            <div class="form-text">Formatos aceitos: JPG, PNG, GIF. Tamanho máximo: 2MB
                                            </div>
                                            @error('logo')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Botões de navegação da aba Empresa -->
                    <div class="tab-navigation">
                        <button type="button" class="btn btn-secondary btn-lg px-5" id="clearCompanyBtn">
                            <i class="fas fa-eraser me-2"></i>Limpar
                        </button>
                        <button type="button" class="btn btn-primary btn-lg px-5" id="nextTabBtn">
                            <i class="fas fa-arrow-right me-2"></i>Próximo: Dados do Responsável
                        </button>
                    </div>
                </div>

                <!-- Dados do Usuário -->
                <div class="tab-pane fade" id="user" role="tabpanel" aria-labelledby="user-tab">
                    <div class="row g-3">
                        <div class="col-md-12 mb-3">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title mb-3">Informações do Responsável</h5>

                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label for="responsible_name" class="form-label">Nome Completo</label>
                                            <input type="text"
                                                class="form-control @error('responsible_name') is-invalid @enderror"
                                                id="responsible_name" name="responsible_name"
                                                value="{{ old('responsible_name') }}" required>
                                            @error('responsible_name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @else
                                                <div class="invalid-feedback">Por favor, insira o nome do responsável.</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-6">
                                            <label for="email" class="form-label">E-mail</label>
                                            <input type="email"
                                                class="form-control @error('email') is-invalid @enderror" id="email"
                                                name="email" value="{{ old('email') }}" required>
                                            @error('email')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @else
                                                <div class="invalid-feedback">Por favor, insira um e-mail válido.</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-4">
                                            <label for="gender" class="form-label">Gênero</label>
                                            <select class="form-select @error('gender') is-invalid @enderror"
                                                id="gender" name="gender">
                                                <option value="">Selecione...</option>
                                                <option value="M" {{ old('gender') == 'M' ? 'selected' : '' }}>
                                                    Masculino</option>
                                                <option value="F" {{ old('gender') == 'F' ? 'selected' : '' }}>
                                                    Feminino</option>
                                                <option value="O" {{ old('gender') == 'O' ? 'selected' : '' }}>Outro
                                                </option>
                                            </select>
                                            @error('gender')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @else
                                                <div class="invalid-feedback">Por favor, selecione o gênero.</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-4">
                                            <label for="phone" class="form-label">Telefone</label>
                                            <input type="tel"
                                                class="form-control @error('phone') is-invalid @enderror" id="phone"
                                                name="phone" value="{{ old('phone') }}" required>
                                            @error('phone')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @else
                                                <div class="invalid-feedback">Por favor, insira um telefone válido.</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-4">
                                            <label for="birth_date" class="form-label">Data de Nascimento</label>
                                            <input type="date"
                                                class="form-control @error('birth_date') is-invalid @enderror"
                                                id="birth_date" name="birth_date" value="{{ old('birth_date') }}">
                                            @error('birth_date')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @else
                                                <div class="invalid-feedback">Por favor, insira a data de nascimento.</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-12 mb-3">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title mb-3">Detalhes do Endereço</h5>

                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label for="nationality" class="form-label">Nacionalidade</label>
                                            <input type="text"
                                                class="form-control @error('nationality') is-invalid @enderror"
                                                id="nationality" name="nationality" value="{{ old('nationality') }}">
                                            @error('nationality')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-6">
                                            <label for="province" class="form-label">Província</label>
                                            <select class="form-select @error('province') is-invalid @enderror"
                                                id="province" name="province" required>
                                                <option value="">Selecione...</option>
                                                <option value="cabinda">Cabinda</option>
                                                <option value="zaire">Zaire</option>
                                                <option value="uige">Uíge</option>
                                                <option value="bengo">Bengo</option>
                                                <option value="luanda">Luanda</option>
                                                <option value="icolo-e-bengo">Icolo e Bengo</option>
                                                <option value="cuanza-norte">Cuanza Norte</option>
                                                <option value="Cuanza-Sul">Cuanza Sul</option>
                                                <option value="malanje">Malanje</option>
                                                <option value="lunda-norte">Lunda Norte</option>
                                                <option value="lunda-sul">Lunda Sul</option>
                                                <option value="moxico">Moxico</option>
                                                <option value="moxico-leste">Moxico Leste</option>
                                                <option value="bie">Bié</option>
                                                <option value="huambo">Huambo</option>
                                                <option value="benguela">Benguela</option>
                                                <option value="namibe">Namibe</option>
                                                <option value="huila">Huíla</option>
                                                <option value="cunene">Cunene</option>
                                                <option value="cubango">Cubango</option>
                                                <option value="cuando">Cuando</option>
                                            </select>

                                            @error('province')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>


                                        <div class="col-md-6">
                                            <label for="neighborhood" class="form-label">Bairro</label>
                                            <input type="text"
                                                class="form-control @error('neighborhood') is-invalid @enderror"
                                                id="neighborhood" name="neighborhood" value="{{ old('neighborhood') }}">
                                            @error('neighborhood')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-6">
                                            <label for="house_number" class="form-label">Nº casa</label>
                                            <input type="text"
                                                class="form-control @error('house_number') is-invalid @enderror"
                                                id="house_number" name="house_number" value="{{ old('house_number') }}">
                                            @error('house_number')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-12 mb-3">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title mb-3">Credenciais de Acesso</h5>

                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label for="password" class="form-label">Senha</label>
                                            <div class="password-group">
                                                <input type="password"
                                                    class="form-control @error('password') is-invalid @enderror"
                                                    id="password" name="password" required minlength="8">
                                                <button type="button" class="password-toggle"
                                                    onclick="togglePassword('password')">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            </div>
                                            @error('password')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @else
                                                <div class="invalid-feedback">A senha deve ter pelo menos 8 caracteres.</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-6">
                                            <label for="password_confirmation" class="form-label">Confirmar Senha</label>
                                            <div class="password-group">
                                                <input type="password" class="form-control" id="password_confirmation"
                                                    name="password_confirmation" required minlength="8">
                                                <button type="button" class="password-toggle"
                                                    onclick="togglePassword('password_confirmation')">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            </div>
                                            <div class="invalid-feedback">As senhas não coincidem.</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Botões de navegação da aba Responsável -->
                    <div class="tab-navigation">
                        <button type="button" class="btn btn-secondary btn-lg px-5" id="clearUserBtn">
                            <i class="fas fa-eraser me-2"></i>Limpar
                        </button>
                        <button type="submit" class="btn btn-primary btn-lg px-5 ms-2">
                            <i class="fas fa-save me-2"></i>Cadastrar Parceiro
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection

@section('scripts')
    <script>
        // Validação do formulário
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('partnerForm');
            const companyTab = document.getElementById('company-tab');
            const userTab = document.getElementById('user-tab');
            const nextTabBtn = document.getElementById('nextTabBtn');
            const clearCompanyBtn = document.getElementById('clearCompanyBtn');
            const clearUserBtn = document.getElementById('clearUserBtn');

            // Função para navegar para a próxima aba
            nextTabBtn.addEventListener('click', function() {
                // Verificar se os campos obrigatórios da aba Empresa estão preenchidos
                const companyName = document.getElementById('company_name');
                const level = document.getElementById('level');

                let isValid = true;

                if (!companyName.value.trim()) {
                    companyName.classList.add('is-invalid');
                    isValid = false;
                } else {
                    companyName.classList.remove('is-invalid');
                }

                if (!level.value) {
                    level.classList.add('is-invalid');
                    isValid = false;
                } else {
                    level.classList.remove('is-invalid');
                }

                if (isValid) {
                    // Ativar a aba do usuário
                    const userTabEl = new bootstrap.Tab(userTab);
                    userTabEl.show();
                }
            });

            // Botão limpar da aba Empresa
            clearCompanyBtn.addEventListener('click', function() {
                // Limpar apenas os campos da aba Empresa
                const companyFields = document.querySelectorAll('#company input, #company select');
                companyFields.forEach(field => {
                    field.value = '';
                    field.classList.remove('is-invalid');
                });

                // Definir a data de registro para o dia atual
                document.getElementById('registration_date').value = new Date().toISOString().split('T')[0];

                // Limpar a prévia do logo
                document.getElementById('logoPreview').innerHTML = `
                <div class="text-center">
                    <i class="fas fa-cloud-upload-alt upload-icon"></i>
                    <p class="upload-text">Clique ou arraste uma imagem aqui</p>
                </div>
            `;
            });

            // Botão limpar da aba Usuário
            clearUserBtn.addEventListener('click', function() {
                // Limpar apenas os campos da aba Usuário
                const userFields = document.querySelectorAll('#user input, #user select');
                userFields.forEach(field => {
                    field.value = '';
                    field.classList.remove('is-invalid');
                });
            });

            form.addEventListener('submit', function(event) {
                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                }

                // Verificar se as senhas coincidem
                const password = document.getElementById('password').value;
                const passwordConfirmation = document.getElementById('password_confirmation').value;

                if (password !== passwordConfirmation) {
                    document.getElementById('password_confirmation').setCustomValidity(
                        'As senhas não coincidem');
                    event.preventDefault();
                    event.stopPropagation();
                } else {
                    document.getElementById('password_confirmation').setCustomValidity('');
                }

                form.classList.add('was-validated');
            });

            // Inicializar tooltips
            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(function(tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });

            const contractStartDate = document.getElementById('contract_start_date');
            const contractEndDate = document.getElementById('contract_end_date');

            if (contractStartDate && contractEndDate) {
                // Função para validar as datas
                function validateContractDates() {
                    if (contractStartDate.value && contractEndDate.value) {
                        const startDate = new Date(contractStartDate.value);
                        const endDate = new Date(contractEndDate.value);

                        if (endDate < startDate) {
                            contractEndDate.setCustomValidity(
                                'A data de término deve ser igual ou posterior à data de início.');
                        } else {
                            contractEndDate.setCustomValidity('');
                        }
                    } else {
                        contractEndDate.setCustomValidity('');
                    }
                }

                // Adicionar event listeners para validar quando as datas mudarem
                contractStartDate.addEventListener('change', validateContractDates);
                contractEndDate.addEventListener('change', validateContractDates);

                // Adicionar a validação ao submit do formulário
                const originalSubmitHandler = form.onsubmit;

                form.addEventListener('submit', function(event) {
                    validateContractDates();

                    if (originalSubmitHandler) {
                        return originalSubmitHandler(event);
                    }
                });
            }


        });

        // Prévia da imagem do logo
        function previewLogo(input) {
            const preview = document.getElementById('logoPreview');

            if (input.files && input.files[0]) {
                const reader = new FileReader();

                reader.onload = function(e) {
                    preview.innerHTML = `<img src="${e.target.result}" alt="Logo Preview">`;
                }

                reader.readAsDataURL(input.files[0]);
            } else {
                preview.innerHTML = `
                <div class="text-center">
                    <i class="fas fa-cloud-upload-alt upload-icon"></i>
                    <p class="upload-text">Clique ou arraste uma imagem aqui</p>
                </div>
            `;
            }
        }

        // Função para alternar visibilidade da senha
        function togglePassword(fieldId) {
            const passwordField = document.getElementById(fieldId);
            const icon = event.currentTarget.querySelector('i');

            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                passwordField.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const input = document.getElementById("balance");

            console.log(input)

            input.addEventListener("input", function(e) {
                let v = e.target.value;

                // Remove tudo exceto números, pontos e vírgulas
                v = v.replace(/[^0-9.,]/g, '');

                // Converte milhares
                let partes = v.split(',');
                partes[0] = partes[0].replace(/\./g, '').replace(/\B(?=(\d{3})+(?!\d))/g, ".");

                e.target.value = partes.join(',');
            });

            const inputPrice = document.getElementById("price");

            inputPrice.addEventListener("input", function(e) {
                let v = e.target.value;

                // Remove tudo exceto números, pontos e vírgulas
                v = v.replace(/[^0-9.,]/g, '');

                // Converte milhares
                let partes = v.split(',');
                partes[0] = partes[0].replace(/\./g, '').replace(/\B(?=(\d{3})+(?!\d))/g, ".");

                e.target.value = partes.join(',');
            });
        });
    </script>
@endsection
