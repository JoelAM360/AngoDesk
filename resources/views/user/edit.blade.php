@extends('layouts.layout')

@section('title', 'Editar Usuário')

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
            <h4 class="mb-0">Editar Usuário</h4>
            <p class="text-muted mb-0">Alterar informações do usuário</p>
        </div>
        <div class="header-actions">
            <a href="{{ route('users.index') }}" class="btn btn-outline-primary">
                <i class="fas fa-arrow-left me-2"></i>Voltar
            </a>
            <a href="{{ route('users.show', $user->id) }}" class="btn btn-outline-primary">
                <i class="fas fa-eye me-2"></i>Visualizar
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

        <form id="userForm" method="POST" action="{{ route('users.update', $user->id) }}" class="needs-validation"
            novalidate>
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-12 mb-3">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title mb-3">Informações do Usuário</h5>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="name" class="form-label">Nome Completo</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror"
                                        id="name" name="name" value="{{ old('name', $user->name) }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @else
                                        <div class="invalid-feedback">Por favor, insira o nome completo.</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="email" class="form-label">E-mail</label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror"
                                        id="email" name="email" value="{{ old('email', $user->email) }}" required>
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
                                        <option value="M" {{ old('gender', $user->gender) == 'M' ? 'selected' : '' }}>
                                            Masculino</option>
                                        <option value="F" {{ old('gender', $user->gender) == 'F' ? 'selected' : '' }}>
                                            Feminino</option>
                                        <option value="O" {{ old('gender', $user->gender) == 'O' ? 'selected' : '' }}>
                                            Outro</option>
                                    </select>
                                    @error('gender')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4">
                                    <label for="phone" class="form-label">Telefone</label>
                                    <input type="tel" class="form-control @error('phone') is-invalid @enderror"
                                        id="phone" name="phone" value="{{ old('phone', $user->phone) }}">
                                    @error('phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4">
                                    <label for="birth_date" class="form-label">Data de Nascimento</label>
                                    <input type="date" class="form-control @error('birth_date') is-invalid @enderror"
                                        id="birth_date" name="birth_date"
                                        value="{{ old('birth_date', isset($user->birth_date) ? \Carbon\Carbon::parse($user->birth_date)->format('Y-m-d') : '') }}">
                                    @error('birth_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="level" class="form-label">Nível de Usuário</label>
                                    <select class="form-select @error('level') is-invalid @enderror" id="level"
                                        name="level" required>
                                        <option value="">Selecione...</option>
                                        <option value="3" {{ old('level', $user->level) == '3' ? 'selected' : '' }}>
                                            Nível 3</option>
                                        <option value="4" {{ old('level', $user->level) == '4' ? 'selected' : '' }}>
                                            Nível 4</option>
                                    </select>
                                    @error('level')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @else
                                        <div class="invalid-feedback">Por favor, selecione o nível do usuário.</div>
                                    @enderror
                                </div>
                                <!-- Seção de permissões para adicionar ao formulário de edição -->
                                <div class="col-md-12 mb-3">
                                    @if (Auth::user()->hasPermission('assign roles'))
                                        <div class="card">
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
                                                                                {{ in_array($permission->id, old('permissions', $userPermissions)) ? 'checked' : '' }}>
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
                                <div class="col-md-6">
                                    <div class="form-check form-switch mt-4">
                                        <input class="form-check-input" type="checkbox" id="active" name="active"
                                            {{ old('active', $user->active) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="active">
                                            Usuário Ativo
                                        </label>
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
                                <div class="col-12">
                                    <label for="address" class="form-label">Endereço</label>
                                    <input type="text" class="form-control @error('address') is-invalid @enderror"
                                        id="address" name="address" value="{{ old('address', $user->address) }}">
                                    @error('address')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4">
                                    <label for="neighborhood" class="form-label">Bairro</label>
                                    <input type="text" class="form-control @error('neighborhood') is-invalid @enderror"
                                        id="neighborhood" name="neighborhood"
                                        value="{{ old('neighborhood', $user->neighborhood) }}">
                                    @error('neighborhood')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4">
                                    <label for="house_number" class="form-label">Nº casa</label>
                                    <input type="text" class="form-control @error('house_number') is-invalid @enderror"
                                        id="house_number" name="house_number"
                                        value="{{ old('house_number', $user->house_number) }}">
                                    @error('house_number')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4">
                                    <label for="province" class="form-label">Província</label>
                                    <select class="form-select @error('province') is-invalid @enderror" id="province"
                                        name="province">
                                        <option value="">Selecione...</option>
                                        <option value="luanda"
                                            {{ old('province', $user->province) == 'luanda' ? 'selected' : '' }}>Luanda
                                        </option>
                                        <option value="benguela"
                                            {{ old('province', $user->province) == 'benguela' ? 'selected' : '' }}>Benguela
                                        </option>
                                        <option value="huambo"
                                            {{ old('province', $user->province) == 'huambo' ? 'selected' : '' }}>Huambo
                                        </option>
                                        <option value="huila"
                                            {{ old('province', $user->province) == 'huila' ? 'selected' : '' }}>Huíla
                                        </option>
                                        <option value="cabinda"
                                            {{ old('province', $user->province) == 'cabinda' ? 'selected' : '' }}>Cabinda
                                        </option>
                                        <option value="cunene"
                                            {{ old('province', $user->province) == 'cunene' ? 'selected' : '' }}>Cunene
                                        </option>
                                        <option value="malanje"
                                            {{ old('province', $user->province) == 'malanje' ? 'selected' : '' }}>Malanje
                                        </option>
                                        <option value="namibe"
                                            {{ old('province', $user->province) == 'namibe' ? 'selected' : '' }}>Namibe
                                        </option>
                                    </select>
                                    @error('province')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="city" class="form-label">Cidade</label>
                                    <input type="text" class="form-control @error('city') is-invalid @enderror"
                                        id="city" name="city" value="{{ old('city', $user->city) }}">
                                    @error('city')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="nationality" class="form-label">Nacionalidade</label>
                                    <input type="text" class="form-control @error('nationality') is-invalid @enderror"
                                        id="nationality" name="nationality"
                                        value="{{ old('nationality', $user->nationality) }}">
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
                            <h5 class="card-title mb-3">Alterar Senha</h5>
                            <p class="text-muted mb-3">Deixe os campos em branco para manter a senha atual</p>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="password" class="form-label">Nova Senha</label>
                                    <div class="password-group">
                                        <input type="password"
                                            class="form-control @error('password') is-invalid @enderror" id="password"
                                            name="password" minlength="8">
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
                                    <label for="password_confirmation" class="form-label">Confirmar Nova Senha</label>
                                    <div class="password-group">
                                        <input type="password" class="form-control" id="password_confirmation"
                                            name="password_confirmation" minlength="8">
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
                        <i class="fas fa-save me-2"></i>Salvar Alterações
                    </button>
                    <a href="{{ route('users.index') }}" class="btn btn-secondary btn-lg px-5 ms-2">
                        <i class="fas fa-times me-2"></i>Cancelar
                    </a>
                </div>
            </div>
        </form>
    </div>

@endsection

@section('scripts')
    <script>
        // Validação do formulário


        // Adicionar este JavaScript ao arquivo de edição

        // Manipulador de "selecionar todos"
        document.addEventListener('DOMContentLoaded', function() {
            const checkAllBox = document.getElementById('checkAll');
            const permissionCheckboxes = document.querySelectorAll('.permission-checkbox');

            if (checkAllBox) {
                // Verificar o estado inicial do checkAll com base nas permissões já selecionadas
                const allChecked = Array.from(permissionCheckboxes).every(checkbox => checkbox.checked);
                checkAllBox.checked = allChecked;

                // Adicionar event listener para o checkAll
                checkAllBox.addEventListener('change', function() {
                    const isChecked = this.checked;

                    permissionCheckboxes.forEach(checkbox => {
                        checkbox.checked = isChecked;
                    });
                });
            }

            // Verifique o status do "selecionar todos" quando as permissões individuais forem alteradas
            permissionCheckboxes.forEach(checkbox => {
                checkbox.addEventListener('change', updateSelectAllCheckbox);
            });

            // Verificar inicialmente o status do "selecionar todos"
            updateSelectAllCheckbox();

            // Atualizar automaticamente permissões com base no nível do usuário
            const levelSelect = document.getElementById('level');
            if (levelSelect) {
                levelSelect.addEventListener('change', function() {
                    const selectedLevel = this.value;

                    // Confirmar com o usuário antes de redefinir as permissões
                    if (confirm(
                            'Alterar o nível do usuário redefinirá as permissões de acordo com o novo nível. Deseja continuar?'
                            )) {
                        // Desmarcar todas as permissões primeiro
                        permissionCheckboxes.forEach(checkbox => {
                            checkbox.checked = false;
                        });

                        // Para Nível 4 (gestor do sistema), marcar todas as permissões
                        if (selectedLevel === '4') {
                            permissionCheckboxes.forEach(checkbox => {
                                checkbox.checked = true;
                            });
                            if (checkAllBox) checkAllBox.checked = true;
                        }
                        // Para Nível 3 (gerente de parceiros), marcar permissões específicas
                        else if (selectedLevel === '3') {
                            const nivel3Permissions = [
                                'view partners', 'create partners', 'edit partners', 'delete partners',
                                'assign partnership', 'revoke partnership', 'view partner stats',
                                'notify partners', 'notify clients', 'view users'
                            ];

                            permissionCheckboxes.forEach(checkbox => {
                                // Obter o ID da permissão do atributo value
                                const permissionId = checkbox.value;

                                // Obter o elemento label correspondente para extrair o nome da permissão
                                const label = document.querySelector(
                                    `label[for="permission-${permissionId}"]`);

                                if (label) {
                                    const permissionText = label.textContent.trim().toLowerCase();

                                    // Verificar se a permissão deve ser marcada para o nível 3
                                    for (const nivel3Perm of nivel3Permissions) {
                                        if (permissionText.includes(nivel3Perm.replace(/_/g,
                                            ' '))) {
                                            checkbox.checked = true;
                                            break;
                                        }
                                    }
                                }
                            });

                            // Atualizar o "selecionar todos" checkbox
                            updateSelectAllCheckbox();
                        }
                    } else {
                        // Se o usuário cancelar, reverter para o nível anterior
                        // Recuperar o nível antigo dos dados originais
                        const originalLevel = document.querySelector('input[name="original_level"]').value;
                        levelSelect.value = originalLevel;
                    }
                });
            }

            function updateSelectAllCheckbox() {
                if (!checkAllBox) return;

                const allChecked = Array.from(permissionCheckboxes).every(checkbox => checkbox.checked);
                const someChecked = Array.from(permissionCheckboxes).some(checkbox => checkbox.checked);

                checkAllBox.checked = allChecked;
                checkAllBox.indeterminate = someChecked && !allChecked;
            }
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
    </script>
@endsection
