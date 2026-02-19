@extends('layouts.layout')

@section('title', 'Novo Técnico')

@section('content')
<style>
    :root {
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
    
    .technician-form {
        background-color: white;
        padding: 25px;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    }
</style>
 
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="mb-0">Cadastro de Técnico</h4>
        <p class="text-muted mb-0">Preencha os dados para cadastrar um novo técnico</p>
    </div>
    <div class="header-actions">
        <a href="{{ route('technicians.index') }}" class="btn btn-outline-primary">
            <i class="fas fa-arrow-left me-2"></i>Voltar
        </a>
    </div>
</div>

<!-- Technician Form -->
<div class="technician-form">            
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

    <form id="technicianForm" method="POST" action="{{ route('technicians.store') }}" class="needs-validation" novalidate>
        @csrf
        <div class="row g-3">
            <div class="col-md-12 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title mb-3">Informações do Técnico</h5>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label">Nome Completo</label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                       id="name" name="name" value="{{ old('name') }}" required>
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

                            <div class="col-md-6">
                                <label for="phone" class="form-label">Telefone</label>
                                <input type="tel" class="form-control @error('phone') is-invalid @enderror" 
                                       id="phone" name="phone" value="{{ old('phone') }}">
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="bi" class="form-label">Bilhete de Identidade (BI)</label>
                                <input type="text" class="form-control @error('bi') is-invalid @enderror" 
                                       id="bi" name="bi" value="{{ old('bi') }}">
                                @error('bi')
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
                                    <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                           id="password" name="password" required minlength="8">
                                    <button type="button" class="password-toggle" onclick="togglePassword('password')">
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
                                    <input type="password" class="form-control" 
                                           id="password_confirmation" name="password_confirmation" required minlength="8">
                                    <button type="button" class="password-toggle" onclick="togglePassword('password_confirmation')">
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
                    <i class="fas fa-save me-2"></i>Cadastrar Técnico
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
        const form = document.getElementById('technicianForm');
        
        form.addEventListener('submit', function(event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            
            // Validação adicional para confirmar se as senhas coincidem
            const password = document.getElementById('password').value;
            const passwordConfirmation = document.getElementById('password_confirmation').value;
            
            if (password !== passwordConfirmation) {
                document.getElementById('password_confirmation').setCustomValidity('As senhas não coincidem');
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