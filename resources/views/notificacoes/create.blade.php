@extends('layouts.layout')

@section('title', 'Lista de Notificação')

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
            <h4 class="mb-0">Criar Nova Notificação</h4>
            <p class="text-muted mb-0">Preencha os dados para cadastrar uma novo notificação</p>
        </div>
        <div class="header-actions">
            <a href="{{ route('notificacoes.index') }}" class="btn btn-outline-primary">
                <i class="fas fa-arrow-left me-2"></i>Voltar
            </a>
        </div>
    </div>

     <!--  Form -->
        <div class="user-form">            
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

            <form id="userForm" method="POST" action="{{ route('notificacoes.store') }}" class="needs-validation" novalidate>
                @csrf
                <div class="row g-3">
                    <div class="col-md-12 mb-3">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title mb-3">Informações da Notificação</h5>

                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="name" class="form-label">Título </label>
                                        <input type="text" class="form-control @error('titulo') is-invalid @enderror" 
                                               id="titulo" name="titulo" value="{{ old('titulo') }}" required>
                                        @error('titulo')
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

                                    <div class="col-md-12">
                                        <label for="motivo" class="form-label">Motivo</label>
                                        <textarea class="form-control" name="motivo" rows="3" required></textarea>
                                        @error('motivo')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                              </div>

                              <div class="mt-3">
                              <button type="submit" class="btn btn-success">Criar Notificação</button>
                                 <a href="{{ route('notificacoes.index') }}" class="btn btn-secondary">Cancelar</a>
                                </div>
                            </div>
                          
                        </div>
                    </div>
                </div>
            </form>
        </div>
@endsection