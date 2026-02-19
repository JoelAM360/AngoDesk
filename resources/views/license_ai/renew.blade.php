@extends('layouts.layout')

@section('title', 'Emitir Nova Licença de IA')

@section('page-title', 'Emitir Nova Licença de IA')

@section('content')
    <style>
        .renew-license-card {
            background-color: #fff;
            border-radius: 10px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: var(--box-shadow);
            border-left: 4px solid #dc3545;
        }

        .info-item {
            margin-bottom: 8px;
        }

        .label {
            font-weight: 600;
            color: #495057;
        }

        .value {
            color: #212529;
        }

        .expired-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 30px;
            font-size: 0.9rem;
            font-weight: 600;
            background-color: rgba(220, 53, 69, 0.1);
            color: #dc3545;
            border: 1px solid #dc3545;
        }

        .date-info {
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
        }

        .date-card {
            text-align: center;
            padding: 15px;
            border-radius: 8px;
            background-color: #fff;
            border: 1px solid #dee2e6;
            margin-bottom: 15px;
        }

        .date-label {
            font-weight: 600;
            font-size: 0.9rem;
            color: #6c757d;
            margin-bottom: 5px;
        }

        .date-value {
            font-weight: bold;
            font-size: 1.1rem;
            color: #212529;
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
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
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
    </style>

    <div class="row">
        <div class="col-12 mb-4">
            <a href="{{ route('license-ai.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i> Voltar para Lista
            </a>
        </div>

        @include('license_ai.components.informactionLicense', ['license' => $license, 'action' => 'renew'])

        <div class="col-md-8">
            <!-- Adicionar este bloco após os alerts de notificação, antes do conteúdo principal da página -->
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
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
            <div class="renew-license-card">
                <h4 class="mb-4"><i class="fas fa-sync me-2"></i> Renovar Licença</h4>
                @include('license_ai.components.formCreateOrEdit',
                    ['empresas' => null,
                    'license' => $license,
                    'action' => 'renew'
                ])
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="{{ asset('js/functionLicenseForm.js') }}"></script>
@endsection