@extends('layouts.layout')

@section('title', 'Gerenciamento de Licenças')

@section('page-title', 'Licenças')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/form_license.css') }}">
    
        <style>
        .loader-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.4);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }

        .spinner {
            width: 60px;
            height: 60px;
            border: 6px solid #f3f3f3;
            border-top: 6px solid #007bff;;
            /* cor amarela */
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        .filter-bar {
            background-color: #fff;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 20px;
            box-shadow: var(--box-shadow);
        }

        .partner-card {
            background-color: #fff;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 20px;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .partner-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }


        .license-card {
            background-color: #fff;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 20px;
            border-left: 4px solid #0d6efd;
            /* Azul para Activo */
        }

        .license-card.blocked {
            border-left-color: #ffc107;
            /* Amarelo para Bloqueado */
        }

        .license-card.expired {
            border-left-color: #dc3545;
            /* Vermelho para Expirado */
        }

        .logo-circle {
            width: 60px;
            height: 60px;
            background-color: #075e09;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            margin-bottom: 10px;
            font-weight: bold;
        }

        .text-small {
            font-size: 0.85rem;
        }

        .partner-btn {
            background-color: #0d6efd;
            color: white;
            border: none;
            border-radius: 5px;
            padding: 8px 15px;
            cursor: pointer;
            width: 100%;
        }

        .partner-btn:hover {
            background-color: #0b5ed7;
        }

        .status-indicator {
            display: inline-block;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            margin-right: 5px;
        }

        .status-indicator.active {
            background-color: #28a745;
            /* Verde para Activo */
        }

        .status-indicator.blocked {
            background-color: #ffc107;
            /* Amarelo para Bloqueado */
        }

        .status-indicator.expired {
            background-color: #dc3545;
            /* Vermelho para Expirado */
        }

        .status-text {
            font-size: 0.85rem;
            font-weight: bold;
        }

        .status-text.active {
            color: #28a745;
        }

        .status-text.blocked {
            color: #ffc107;
        }

        .status-text.expired {
            color: #dc3545;
        }

        .filter-button {
            background-color: transparent;
            border: 1px solid #dee2e6;
            color: #212529;
            border-radius: 5px;
            padding: 6px 12px;
            margin-right: 8px;
        }

        .filter-button.active {
            background-color: #0d6efd;
            color: white;
            border-color: #0d6efd;
        }

        .filter-button:hover:not(.active) {
            background-color: #e9ecef;
        }
    </style>
    
    <!-- Visualização de Licenças -->
    <div id="licenses-view">      
         <div class="filter-bar d-flex align-items-center justify-content-between mb-4">
            <div class="row w-100">
                <!-- Coluna Pesquisa -->
                <div class="col-md-5 mb-2 mb-md-0">
                    <form action="{{ route('license-ai.index') }}" method="GET" class="input-group">
                        <input type="text" name="search" class="form-control"
                            placeholder="Pesquisar pelo nif, nome da empresa, proprietario..." value="{{ request('search') }}">

                        <!-- Preserva os outros filtros -->
                        @foreach(['tipo', 'sort'] as $param)
                            @if(request($param))
                                <input type="hidden" name="{{ $param }}" value="{{ request($param) }}">
                            @endif
                        @endforeach
                        <button class="btn btn-outline-secondary" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                    </form>
                </div>

                <!-- Coluna Filtros -->
                <div class="col-md-5 mb-2 mb-md-0 d-flex">
                    <!-- Filtro Tipo de Licença -->
                    <div class="dropdown  me-2">
                        <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            Tipo de Licença
                        </button>
                        <ul class="dropdown-menu">
                            <li>
                                <a class="dropdown-item filter-button active" href="?tipo=" data-filter="all">
                                    <i class="fas fa-list me-1"></i> Todas
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item filter-button" href="?tipo=Desktop" data-filter="desktop">
                                    <i class="fas fa-desktop me-1"></i> Desktop
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item filter-button" href="?tipo=Web" data-filter="web">
                                    <i class="fas fa-globe me-1"></i> Web
                                </a>
                            </li>
                        </ul>
                    </div>

                    <!-- Filtro Data -->
                    <div class="dropdown me-2">
                        <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            Data
                        </button>
                        <ul class="dropdown-menu">
                            <li>
                                <a class="dropdown-item"
                                    href="{{ route('license-ai.index', array_merge(request()->query(), ['sort' => 'recentes'])) }}">
                                    Mais recentes
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item"
                                    href="{{ route('license-ai.index', array_merge(request()->query(), ['sort' => 'antigas'])) }}">
                                    Mais antigas
                                </a>
                            </li>
                        </ul>
                    </div>

                    <!-- Filtro Status -->
                    <div class="dropdown me-2">
                        <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            Status
                        </button>
                        <ul class="dropdown-menu">
                            <li>
                                <a class="dropdown-item filter-button active" href="#" data-filter="all">
                                    <i class="fas fa-list me-1"></i> Todos
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item filter-button" href="#" data-filter="active">
                                    <i class="fas fa-check-circle me-1"></i> Activos
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item filter-button" href="#" data-filter="blocked">
                                    <i class="fas fa-ban me-1"></i> Bloqueados
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item filter-button" href="#" data-filter="expired">
                                    <i class="fas fa-times-circle me-1"></i> Expirados
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item filter-button" href="#" data-filter="ending-soon">
                                    <i class="fas fa-clock me-1"></i> Quase a Terminar
                                </a>
                            </li>
                        </ul>
                    </div>

                                        <!-- Filtro WhatsApp -->
                    <div class="dropdown me-2">
                        <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            WhatsApp
                        </button>
                        <ul class="dropdown-menu">
                            <li>
                                <a class="dropdown-item {{ request('whatsapp') == null ? 'active' : '' }}"
                                    href="{{ route('license-ai.index', array_merge(request()->query(), ['whatsapp' => null])) }}">
                                    <i class="fas fa-list me-1"></i> Todos
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item {{ request('whatsapp') == '1' ? 'active' : '' }}"
                                    href="{{ route('license-ai.index', array_merge(request()->query(), ['whatsapp' => 1])) }}">
                                    <i class="fab fa-whatsapp me-1 text-success"></i> Com WhatsApp
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item {{ request('whatsapp') == '0' ? 'active' : '' }}"
                                    href="{{ route('license-ai.index', array_merge(request()->query(), ['whatsapp' => 0])) }}">
                                    <i class="fas fa-phone-slash me-1 text-danger"></i> Sem WhatsApp
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Coluna Botão Nova Licença -->
                <div class="col-md-2 text-md-end">
                    <a href="{{ route('license-ai.create') }}" class="btn btn-primary w-100 w-md-auto">
                        <i class="fas fa-plus-circle me-1"></i> Nova
                    </a>
                </div>
            </div>
        </div>

        <div class="row" id="license-container">
              @if (session('success'))
                <div class="col-12">
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {!! session('success') !!}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                </div>
            @endif
            @if($licenses->isEmpty())
                <div class="col-12">
                    <div class="alert alert-info text-center">
                        <i class="fas fa-info-circle fa-2x mb-3"></i>
                        <h5>Nenhuma licença encontrada</h5>
                        <p>Não existem licenças disponíveis com os filtros selecionados.</p>
                    </div>
                </div>
            @else
                @foreach ($licenses as $license)
                    @include('license_ai.components.containerLicenses', ['license' => $license])
                @endforeach
            @endif
        </div>
    </div>
@endsection

@section('scripts')
    <script src="{{ asset('js/functionListLicense.js')}}"></script>
@endsection