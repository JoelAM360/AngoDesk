@section('content_form')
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

            </div>
        </div>
    </div>

@endsection