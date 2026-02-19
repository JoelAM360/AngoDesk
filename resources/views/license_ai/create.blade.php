@extends('layouts.layout')

@section('title', 'Emitir Nova Licença de IA')

@section('page-title', 'Emitir Nova Licença de IA')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/form_license.css') }}">

    <div class="row">
        <div class="col-12 mb-4">
            <a href="{{ route('license-ai.index') }}" class="btn btn-secondary">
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
                @component('license_ai.components.formCreateOrEdit', [
                    'empresas' => $empresas,
                    'licenca' => null,
                    'action' => 'create'
                ])
                @endcomponent
            </div>
        </div>
    </div>
@endsection

@section('scripts')
            <script type="text/javascript">
            $(document).ready(function () {
                $('#empresa_id').selectpicker();
            });
        </script>
    <script src="{{ asset('js/functionLicenseForm.js') }}"></script>
@endsection