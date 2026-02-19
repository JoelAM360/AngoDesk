@extends('layouts.layout')

@section('title', 'Novo Usuário')

@section('content')
    <style>
        :root {
            --sidebar-width: 250px;
            --primary-blue: #0d6efd;
            --hover-blue: #0b5ed7;
        }

        .form-label {
            font-weight: 500;
            color: #333;
        }

        .form-control,
        .form-select,
        .form-check-input {
            background-color: var(--bg-ligth-blue);
        }

            {
            background-color: var(--bg-ligth-blue);
        }

        .form-control:focus,
        .form-select:focus {
            background-color: var(--bg-ligth-blue);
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

        .alert-container {
            margin-bottom: 20px;
        }

        .user-form {
            background-color: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }
    </style>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="mb-0">Cadastro de Usuário</h4>
            <p class="text-muted mb-0">Preencha os dados para cadastrar um novo usuário</p>
        </div>
        <div class="header-actions">
            <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Voltar
            </a>
        </div>
    </div>
    <!-- User Form -->
    <div class="user-form">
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

        <form id="userForm" method="POST" action="{{ route('users.store') }}" class="needs-validation" novalidate>
            @csrf
            <div class="row g-3">
                <div class="col-md-12 mb-3">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title mb-3">Informações do Usuário</h5>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="name" class="form-label">Nome Completo</label>
                                    <input type="text" style="background-color: var(--bg-ligth-blue);"
                                        class="form-control @error('name') is-invalid @enderror" id="name"
                                        name="name" value="{{ old('name') }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @else
                                        <div class="invalid-feedback">Por favor, insira o nome completo.</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="email" class="form-label">E-mail</label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror"
                                        id="email" name="email" value="{{ old('email') }}" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @else
                                        <div class="invalid-feedback">Por favor, insira um e-mail válido.</div>
                                    @enderror
                                </div>

                                <div class="col-md-4">
                                    <label for="gender" class="form-label">Gênero</label>
                                    <select class="form-select @error('gender') is-invalid @enderror" id="gender"
                                        name="gender">
                                        <option value="">Selecione...</option>
                                        <option value="M" {{ old('gender') == 'M' ? 'selected' : '' }}>Masculino
                                        </option>
                                        <option value="F" {{ old('gender') == 'F' ? 'selected' : '' }}>Feminino
                                        </option>
                                        <option value="O" {{ old('gender') == 'O' ? 'selected' : '' }}>Outro</option>
                                    </select>
                                    @error('gender')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4">
                                    <label for="phone" class="form-label">Telefone</label>
                                    <input type="tel" class="form-control @error('phone') is-invalid @enderror"
                                        id="phone" name="phone" value="{{ old('phone') }}">
                                    @error('phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4">
                                    <label for="birth_date" class="form-label">Data de Nascimento</label>
                                    <input type="date" class="form-control @error('birth_date') is-invalid @enderror"
                                        id="birth_date" name="birth_date" value="{{ old('birth_date') }}">
                                    @error('birth_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="level" class="form-label">Nível de Usuário</label>
                                    <select class="form-select @error('level') is-invalid @enderror" id="level"
                                        name="level" required>
                                        <option value="">Selecione...</option>
                                        <option value="3" {{ old('level') == '3' ? 'selected' : '' }}>Nível 3</option>
                                        <option value="4" {{ old('level') == '4' ? 'selected' : '' }}>Nível 4</option>
                                    </select>
                                    @error('level')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @else
                                        <div class="invalid-feedback">Por favor, selecione o nível do usuário.</div>
                                    @enderror
                                </div>

                                <!-- Substitua a seção atual de papéis por este código -->
                                <div class="col-md-12">
                                    @if (Auth::user()->hasPermission('assign roles'))
                                        {{-- @if (Auth::user()->level == 4) --}}
                                        <div class="card mt-3">
                                            <div class="card-body">
                                                <h5 class="card-title mb-3">Permissões</h5>
                                                <div class="row">
                                                    <div class="col-md-12 mb-3">
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox"
                                                                id="checkAll">
                                                            <label class="form-check-label fw-bold" for="checkAll">
                                                                Selecionar todas as permissões
                                                            </label>
                                                        </div>
                                                    </div>

                                                    <!-- Permissões -->
                                                    @foreach ($groupedPermissions as $category => $permissions)
                                                        @if ($category !== 'Técnicos')
                                                            <div class="category-section mb-4 col-md-6">
                                                                <h5 class="border-bottom pb-2">{{ $category }}</h5>
                                                                <div class="ms-2">
                                                                    @foreach ($permissions as $permission)
                                                                        <div class="form-check">
                                                                            <input
                                                                                class="form-check-input permission-checkbox"
                                                                                type="checkbox" name="permissions[]"
                                                                                id="permission-{{ $permission->id }}"
                                                                                value="{{ $permission->id }}"
                                                                                {{ in_array($permission->id, old('permissions', $userPermissions ?? [])) ? 'checked' : '' }}>
                                                                            <label class="form-check-label"
                                                                                for="permission-{{ $permission->id }}">
                                                                                {{ $permission->description }}
                                                                            </label>
                                                                        </div>
                                                                    @endforeach
                                                                </div>
                                                            </div>
                                                        @endif
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    @endif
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
                                <div class="col-12">
                                    <label for="address" class="form-label">Endereço</label>
                                    <input type="text" class="form-control @error('address') is-invalid @enderror"
                                        id="address" name="address" value="{{ old('address') }}">
                                    @error('address')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4">
                                    <label for="neighborhood" class="form-label">Bairro</label>
                                    <input type="text" class="form-control @error('neighborhood') is-invalid @enderror"
                                        id="neighborhood" name="neighborhood" value="{{ old('neighborhood') }}">
                                    @error('neighborhood')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4">
                                    <label for="house_number" class="form-label">Nº casa</label>
                                    <input type="text" class="form-control @error('house_number') is-invalid @enderror"
                                        id="house_number" name="house_number" value="{{ old('house_number') }}">
                                    @error('house_number')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4">
                                    <label for="province" class="form-label">Província</label>
                                    <select class="form-select @error('province') is-invalid @enderror" id="province"
                                        name="province">
                                        <option value="">Selecione...</option>
                                        <option value="luanda" {{ old('province') == 'luanda' ? 'selected' : '' }}>Luanda
                                        </option>
                                        <option value="benguela" {{ old('province') == 'benguela' ? 'selected' : '' }}>
                                            Benguela</option>
                                        <option value="huambo" {{ old('province') == 'huambo' ? 'selected' : '' }}>Huambo
                                        </option>
                                        <option value="huila" {{ old('province') == 'huila' ? 'selected' : '' }}>Huíla
                                        </option>
                                        <option value="cabinda" {{ old('province') == 'cabinda' ? 'selected' : '' }}>
                                            Cabinda</option>
                                        <option value="cunene" {{ old('province') == 'cunene' ? 'selected' : '' }}>Cunene
                                        </option>
                                        <option value="malanje" {{ old('province') == 'malanje' ? 'selected' : '' }}>
                                            Malanje</option>
                                        <option value="namibe" {{ old('province') == 'namibe' ? 'selected' : '' }}>Namibe
                                        </option>
                                    </select>
                                    @error('province')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="city" class="form-label">Cidade</label>
                                    <input type="text" class="form-control @error('city') is-invalid @enderror"
                                        id="city" name="city" value="{{ old('city') }}">
                                    @error('city')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="nationality" class="form-label">Nacionalidade</label>
                                    <input type="text" class="form-control @error('nationality') is-invalid @enderror"
                                        id="nationality" name="nationality" value="{{ old('nationality') }}">
                                    @error('nationality')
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
                                            class="form-control @error('password') is-invalid @enderror" id="password"
                                            name="password" required minlength="8">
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

                <div class="col-12 text-center mt-4">
                    <button type="submit" class="btn btn-primary btn-lg px-5">
                        <i class="fas fa-save me-2"></i>Cadastrar Usuário
                    </button>
                    <button type="reset" class="btn btn-secondary btn-lg px-5 ms-2">
                        <i class="fas fa-eraser me-2"></i>Limpar
                    </button>
                </div>
            </div>
        </form>
    </div>

@endsection

@section('scripts')
    <script>
        // Validação do formulário
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('userForm');

            form.addEventListener('submit', function(event) {
                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                }

                // Validação adicional para confirmar se as senhas coincidem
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

            // Resetar validação quando o formulário for limpo
            form.addEventListener('reset', function() {
                form.classList.remove('was-validated');
                // Limpar mensagens de erro customizadas
                document.getElementById('password_confirmation').setCustomValidity('');

                // Remover classes de validação do Bootstrap
                const invalidInputs = form.querySelectorAll('.is-invalid');
                invalidInputs.forEach(input => {
                    input.classList.remove('is-invalid');
                });
            });

            // Inicializar tooltips
            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(function(tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        });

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

        // Selecionar/Deselecionar todas as permissões
        document.getElementById('checkAll').addEventListener('change', function() {
            const isChecked = this.checked;
            const checkboxes = document.querySelectorAll('.permission-checkbox');

            checkboxes.forEach(checkbox => {
                checkbox.checked = isChecked;
            });
        });
    </script>
@endsection
