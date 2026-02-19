@extends('layouts.layout')

@section('title', 'Indicações')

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
            <a href="{{ route('suggestion.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-list me-2"></i>Minhas Indicações
            </a>
        </div>
    </div>

    <!-- Partner Form -->
    <div class="partner-form">
        <!-- Mensagens de feedback -->
        <div class="alert-container">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Por favor, corrija os seguintes erros:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
                </div>
            @endif
        </div>
        <!-- Botão para adicionar mais indicações -->
        <div class="mt-3 mb-2">
            <button type="button" class="btn btn-primary" onclick="addForm()">Adicionar Mais</button>
        </div>

        <form id="partnerForm" method="POST" action="{{ route('suggestion.store') }}" class="needs-validation"
            enctype="multipart/form-data" novalidate>
            @csrf
            <!-- Dados da Indicação 1 -->
            <div class="" id="indicacao1">
                <x-form-suggestions title="Informações da 1º Indicação" />
            </div>

            <!-- Dados da Indicação 2 -->
            <div class="mt-2 d-none" id="indicacao2">
                <x-form-suggestions title="Informações da 2º Indicação" />
            </div>

            <!-- Dados da Indicação 3 -->
            <div class="mt-2 d-none" id="indicacao3">
                <x-form-suggestions title="Informações da 3º Indicação" :end="true" />
            </div>
        </form>
    </div>
@endsection

@section('scripts')
    <script>

        let count = 1;

        function todosCamposPreenchidos(parentElement) {
            const campos = parentElement.querySelectorAll('input[required]');
            for (let campo of campos) {
                if (!campo.value || campo.value.trim() === '') {
                    campo.classList.add('is-invalid'); // opcional: marca visualmente
                    campo.focus(); // foca no primeiro campo inválido
                    return false;
                } else {
                    campo.classList.remove('is-invalid');
                }
            }
            return true;
        }

        async function addForm() {
            const indicacaoAtual = document.getElementById('indicacao' + count);
            if (!todosCamposPreenchidos(indicacaoAtual)) {
                alert('Preencha todos os campos obrigatórios antes de adicionar outra indicação.');
                return;
            }

            const valido = await verificarIndicacoes(indicacaoAtual);

            if (!valido) {
                return;
            }

            if (count === 1) {
                document.getElementById('indicacao2').classList.remove('d-none');
                // Foca no primeiro input dentro da indicação 2
                const firstInput = indicacao2.querySelector('input');
                if (firstInput) firstInput.focus();
            } else if (count === 2) {
                document.getElementById('indicacao3').classList.remove('d-none');
                const firstInput = indicacao3.querySelector('input');
                if (firstInput) firstInput.focus();

                // Desabilita o botão e muda o texto
                event.target.disabled = true;
                event.target.innerText = 'Limite atingido';
            }
            count++;
        }

        async function verificarIndicacoes(element) {
            const telefoneInput = element.querySelector('[name="telefone[]"]');
            const emailInput = element.querySelector('[name="email[]"]');

            const telefone = encodeURIComponent(telefoneInput?.value || '');
            const email = encodeURIComponent(emailInput?.value || '');

            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

            const url = `/check_partner?telefone=${telefone}&email=${email}`;

            try {
                const response = await fetch(url, {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    }
                });

                if (!response.ok) {
                    throw new Error(`Erro na requisição: ${response.status}`);
                }

                const data = await response.json();
                console.log('Resposta da verificação:', data);

                if (data.emailExiste || data.telefoneExiste) {
                    alert("Este parceiro já foi indicado!");
                    element.querySelector('input').focus();
                    return false;
                }
                else if (data.empresaExiste) {
                    alert("Está empresa já existe no AngoManage!");
                    element.querySelector('input').focus();
                    return false;
                }

                return true; // Tudo certo

            } catch (error) {
                console.error('Erro na verificação:', error);
                return false;
            }
        }
    </script>
@endsection