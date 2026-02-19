@extends('layouts.layout')

@section('title', 'Configurações de Perfil')

@section('page-title', 'Meu Perfil')

@section('content')
<style>
    .profile-container {
        max-width: 1200px;
        margin: 0 auto;
    }
    
    .profile-card {
        background-color: #fff;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        margin-bottom: 20px;
    }
    
    .profile-header {
        padding: 25px;
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
    }
    
    .profile-body {
        padding: 25px;
    }
    
    .profile-avatar {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background-color: #f0f0f0;
        overflow: hidden;
        margin-right: 20px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        position: relative;
    }
    
    .profile-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    .profile-avatar .change-avatar {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        background-color: rgba(0, 0, 0, 0.6);
        color: white;
        text-align: center;
        padding: 4px 0;
        font-size: 12px;
        cursor: pointer;
        opacity: 0;
        transition: opacity 0.3s;
    }
    
    .profile-avatar:hover .change-avatar {
        opacity: 1;
    }
    
    .profile-info h4 {
        margin-bottom: 5px;
        color: #333;
    }
    
    .profile-info p {
        color: #666;
        margin-bottom: 0;
    }
    
    .profile-role {
        display: inline-block;
        padding: 3px 10px;
        border-radius: 15px;
        font-size: 0.8rem;
        font-weight: 600;
        margin-top: 5px;
        background-color: #e3f2fd;
        color: #1565c0;
    }
    
    .nav-tabs {
        border-bottom: none;
        margin-bottom: 20px;
    }
    
    .nav-tabs .nav-link {
        border: none;
        border-bottom: 2px solid transparent;
        color: #666;
        font-weight: 600;
        padding: 10px 15px;
    }
    
    .nav-tabs .nav-link:hover {
        border-color: transparent;
        color: #333;
    }
    
    .nav-tabs .nav-link.active {
        background-color: transparent;
        border-color: transparent;
        border-bottom: 2px solid #0d6efd;
        color: #0d6efd;
    }
    
    .form-label {
        font-weight: 600;
        color: #555;
    }
    
    .input-group-text {
        background-color: #f8f9fa;
    }
    
    .btn-save {
        min-width: 120px;
    }
    
    .settings-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
        padding-bottom: 15px;
        border-bottom: 1px solid #eee;
    }
    
    .settings-item:last-child {
        border-bottom: none;
        padding-bottom: 0;
        margin-bottom: 0;
    }
    
    .settings-info h5 {
        margin-bottom: 5px;
        color: #333;
    }
    
    .settings-info p {
        color: #666;
        margin-bottom: 0;
    }
    
    .form-check-input:checked {
        background-color: #0d6efd;
        border-color: #0d6efd;
    }
</style>

<div class="profile-container">
    <!-- Perfil Header -->
    <div class="profile-card">
        <div class="profile-header d-flex">
            <div class="profile-avatar">
                <img src="{{ Auth::user()->avatar ? asset('storage/' . Auth::user()->avatar) : asset('img/default-avatar.png') }}" alt="Foto de Perfil">
                <div class="change-avatar" data-bs-toggle="modal" data-bs-target="#changeAvatarModal">
                    <i class="fas fa-camera"></i> Alterar
                </div>
            </div>
            <div class="profile-info d-flex flex-column justify-content-center">
                <h4>{{ Auth::user()->name }}</h4>
                <p>{{ Auth::user()->email }}</p>
                <div class="profile-role">{{ Auth::user()->role ?? 'Usuário' }}</div>
            </div>
        </div>
    </div>
    
    <!-- Abas do Perfil -->
    <ul class="nav nav-tabs" id="profileTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="personal-tab" data-bs-toggle="tab" data-bs-target="#personal" type="button" role="tab" aria-controls="personal" aria-selected="true">
                <i class="fas fa-user me-1"></i> Dados Pessoais
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="security-tab" data-bs-toggle="tab" data-bs-target="#security" type="button" role="tab" aria-controls="security" aria-selected="false">
                <i class="fas fa-lock me-1"></i> Segurança
            </button>
        </li>
    </ul>
    
    <!-- Conteúdo das Abas -->
    <div class="tab-content" id="profileTabsContent">
        <!-- Dados Pessoais -->
<div class="tab-pane fade show active" id="personal" role="tabpanel" aria-labelledby="personal-tab">
    <div class="profile-card">
        <div class="profile-body">
            <form id="personalForm" action="{{ route('profile.update') }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="name" class="form-label">Nome Completo</label>
                        <input type="text" class="form-control" id="name" name="name" value="{{ Auth::user()->name }}">
                    </div>
                    <div class="col-md-6">
                        <label for="email" class="form-label">E-mail</label>
                        <input type="email" class="form-control" id="email" name="email" value="{{ Auth::user()->email }}">
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="phone" class="form-label">Telefone</label>
                        <input type="tel" class="form-control" id="phone" name="phone" value="{{ Auth::user()->phone }}">
                    </div>
                    <div class="col-md-6">
                        <label for="birth_date" class="form-label">Data de Nascimento</label>
                        <input type="date" class="form-control" id="birth_date" name="birth_date" value="{{ Auth::user()->birth_date ? Auth::user()->birth_date : '' }}">
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="gender" class="form-label">Gênero</label>
                        <select class="form-select" id="gender" name="gender">
                            <option value="">Selecione...</option>
                            <option value="Masculino" {{ Auth::user()->gender == 'Masculino' ? 'selected' : '' }}>Masculino</option>
                            <option value="Feminino" {{ Auth::user()->gender == 'Feminino' ? 'selected' : '' }}>Feminino</option>
                            <option value="Outro" {{ Auth::user()->gender == 'Outro' ? 'selected' : '' }}>Outro</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="nationality" class="form-label">Nacionalidade</label>
                        <input type="text" class="form-control" id="nationality" name="nationality" value="{{ Auth::user()->nationality }}">
                    </div>
                </div>
                
                <h5 class="mb-3 mt-4">Endereço</h5>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="province" class="form-label">Província</label>
                        <input type="text" class="form-control" id="province" name="province" value="{{ Auth::user()->province }}">
                    </div>
                    <div class="col-md-6">
                        <label for="city" class="form-label">Cidade</label>
                        <input type="text" class="form-control" id="city" name="city" value="{{ Auth::user()->city }}">
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="neighborhood" class="form-label">Bairro</label>
                        <input type="text" class="form-control" id="neighborhood" name="neighborhood" value="{{ Auth::user()->neighborhood }}">
                    </div>
                    <div class="col-md-6">
                        <label for="house_number" class="form-label">Número da Casa</label>
                        <input type="text" class="form-control" id="house_number" name="house_number" value="{{ Auth::user()->house_number }}">
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="address" class="form-label">Endereço Completo</label>
                    <textarea class="form-control" id="address" name="address" rows="2">{{ Auth::user()->address }}</textarea>
                </div>
                
                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary btn-save">
                        <i class="fas fa-save me-1"></i> Salvar Alterações
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
        <!-- Segurança -->
        <div class="tab-pane fade" id="security" role="tabpanel" aria-labelledby="security-tab">
            <div class="profile-card">
                <div class="profile-body">
                    <form id="securityForm" action="{{ route('profile.password') }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-3">
                            <label for="current_password" class="form-label">Senha Atual</label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="current_password" name="current_password">
                                <span class="input-group-text toggle-password" data-target="current_password">
                                    <i class="fas fa-eye"></i>
                                </span>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="new_password" class="form-label">Nova Senha</label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="new_password" name="new_password">
                                <span class="input-group-text toggle-password" data-target="new_password">
                                    <i class="fas fa-eye"></i>
                                </span>
                            </div>
                            <div class="form-text">
                                A senha deve ter pelo menos 8 caracteres e incluir letras e números.
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="new_password_confirmation" class="form-label">Confirmar Nova Senha</label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="new_password_confirmation" name="new_password_confirmation">
                                <span class="input-group-text toggle-password" data-target="new_password_confirmation">
                                    <i class="fas fa-eye"></i>
                                </span>
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary btn-save">
                                <i class="fas fa-key me-1"></i> Alterar Senha
                            </button>
                        </div>
                    </form>    
                </div>
            </div>
        </div>
                
    </div>
</div>

@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Toggle password visibility
        document.querySelectorAll('.toggle-password').forEach(toggle => {
            toggle.addEventListener('click', function() {
                const targetId = this.getAttribute('data-target');
                const target = document.getElementById(targetId);
                const icon = this.querySelector('i');
                
                if (target.type === 'password') {
                    target.type = 'text';
                    icon.classList.remove('fa-eye');
                    icon.classList.add('fa-eye-slash');
                } else {
                    target.type = 'password';
                    icon.classList.remove('fa-eye-slash');
                    icon.classList.add('fa-eye');
                }
            });
        });
        
        // Preview avatar image
        const avatarInput = document.getElementById('avatar');
        const avatarPreview = document.getElementById('avatarPreview');
        const previewContainer = document.querySelector('.avatar-preview');
        
        if (avatarInput && avatarPreview) {
            avatarInput.addEventListener('change', function() {
                if (this.files && this.files[0]) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        avatarPreview.src = e.target.result;
                        previewContainer.classList.remove('d-none');
                    }
                    reader.readAsDataURL(this.files[0]);
                }
            });
        }
        
        // Form submission with validation
        const personalForm = document.getElementById('personalForm');
        if (personalForm) {
            personalForm.addEventListener('submit', function(e) {
                const name = document.getElementById('name').value.trim();
                if (!name) {
                    e.preventDefault();
                    alert('Por favor, preencha o nome completo.');
                }
            });
        }
        
        const securityForm = document.getElementById('securityForm');
        if (securityForm) {
            securityForm.addEventListener('submit', function(e) {
                const currentPassword = document.getElementById('current_password').value;
                const newPassword = document.getElementById('new_password').value;
                const confirmPassword = document.getElementById('new_password_confirmation').value;
                
                if (!currentPassword) {
                    e.preventDefault();
                    alert('Por favor, informe sua senha atual.');
                    return;
                }
                
                if (newPassword && newPassword.length < 8) {
                    e.preventDefault();
                    alert('A nova senha deve ter pelo menos 8 caracteres.');
                    return;
                }
                
                if (newPassword !== confirmPassword) {
                    e.preventDefault();
                    alert('A confirmação da nova senha não corresponde.');
                    return;
                }
            });
        }
        
        // Theme toggle
        const darkThemeToggle = document.getElementById('darkTheme');
        if (darkThemeToggle) {
            darkThemeToggle.addEventListener('change', function() {
                if (this.checked) {
                    document.body.classList.add('dark-theme');
                    localStorage.setItem('dark-theme', 'enabled');
                } else {
                    document.body.classList.remove('dark-theme');
                    localStorage.setItem('dark-theme', 'disabled');
                }
            });
            
            // Check if dark theme is enabled in localStorage
            if (localStorage.getItem('dark-theme') === 'enabled') {
                darkThemeToggle.checked = true;
                document.body.classList.add('dark-theme');
            }
        }
    });
</script>
@endsection