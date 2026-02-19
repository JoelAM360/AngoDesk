@extends('layouts.layout')

@section('title', 'Gerenciamento de Empresas')

@section('page-title', 'Empresas')

@section('content')
    <style>
        .empresa-card {
            background-color: #fff;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 15px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            transition: transform 0.2s;
            border-left: 4px solid #0d6efd;
        }

        .empresa-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }

        .filter-bar {
            background-color: var(--bg-gray);
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 20px;
            box-shadow: var(--box-shadow);
        }

        .empresa-logo-small {
            width: 50px;
            height: 50px;
            object-fit: contain;
            border-radius: 4px;
            border: 1px solid #dee2e6;
        }

        .badge-licencas {
            font-size: 0.75rem;
            padding: 0.2rem 0.4rem;
            background-color: #f8f9fa;
            color: #495057;
            border: 1px solid #dee2e6;
            border-radius: 4px;
        }
    </style>

    <div class="filter-bar d-flex align-items-center justify-content-between mb-4">
        <div>
            <form action="{{ route('licencas.empresas') }}" method="GET" class="d-flex">
                <div class="input-group">
                    <input type="text" class="form-control" placeholder="Buscar por nome, NIF ou e-mail..." name="search" value="{{ $search ?? '' }}">
                    <button class="btn btn-primary" type="submit">
                        <i class="fas fa-search me-1"></i> Buscar
                    </button>
                </div>
                @if($search)
                    <a href="{{ route('licencas.empresas') }}" class="btn btn-outline-secondary ms-2">
                        <i class="fas fa-times me-1"></i> Limpar
                    </a>
                @endif
            </form>
        </div>
        <div>
            <a href="{{ route('licencas.create') }}" class="btn btn-primary">
                <i class="fas fa-plus-circle me-1"></i> Nova Empresa
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title mb-3">Empresas Cadastradas ({{ $empresas->total() }})</h5>

                    @if($empresas->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead>
                                        <tr>
                                            <th>Logo</th>
                                            <th>Nome</th>
                                            <th>NIF</th>
                                            <th>Contato</th>
                                            <th>Cidade</th>
                                            <th>Licenças</th>
                                            <th>Ações</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($empresas as $empresa)
                                            <tr>
                                                <td>
                                                    @if($empresa->foto)
                                                        <img src="data:image/jpeg;base64,{{ base64_encode($empresa->foto) }}" alt="Logo" class="empresa-logo-small">
                                                    @else
                                                        <div class="bg-light d-flex align-items-center justify-content-center empresa-logo-small">
                                                            <i class="fas fa-building text-secondary"></i>
                                                        </div>
                                                    @endif
                                                </td>
                                                <td>{{ $empresa->nome }}</td>
                                                <td>{{ $empresa->nif }}</td>
                                                <td>
                                                    <div><i class="fas fa-phone-alt fa-xs text-muted me-1"></i> {{ $empresa->tel_um }}</div>
                                                    <div><i class="fas fa-envelope fa-xs text-muted me-1"></i> {{ $empresa->email }}</div>
                                                </td>
                                                <td>{{ $empresa->cidade }}</td>
                                                <td>
                                                    <span class="badge-licencas">
                                                        <i class="fas fa-key me-1"></i> {{ $licencasCounts[$empresa->id] ?? 0 }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="btn-group" role="group">
                                                        <a href="{{ route('licencas.extend', $empresa->id) }}" class="btn btn-sm btn-primary">
                                                            <i class="fas fa-eye"></i>
                                                        </a>
                                                        <a href="{{ route('licencas.edit-empresa', $empresa->id) }}" class="btn btn-sm btn-warning">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                        @if(($licencasCounts[$empresa->id] ?? 0) == 0)
                                                            <button type="button" class="btn btn-sm btn-danger" 
                                                                    data-bs-toggle="modal" 
                                                                    data-bs-target="#deleteModal" 
                                                                    data-empresa-id="{{ $empresa->id }}" 
                                                                    data-empresa-nome="{{ $empresa->nome }}">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        @endif
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                        <div class="d-flex justify-content-center mt-4">
                            <nav>
                                {{ $empresas->appends(['search' => $search])->links('pagination::bootstrap-4') }}
                            </nav>
                        </div>
                    @else
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i> Nenhuma empresa encontrada.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para confirmar exclusão -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirmar Exclusão</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Tem certeza que deseja excluir a empresa <strong id="empresaName"></strong>?</p>
                    <p class="text-danger">Esta ação não pode ser desfeita.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <form id="deleteForm" action="" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Excluir</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Configurar modal de exclusão
            const deleteModal = document.getElementById('deleteModal');
            if (deleteModal) {
                deleteModal.addEventListener('show.bs.modal', function(event) {
                    const button = event.relatedTarget;
                    const empresaId = button.getAttribute('data-empresa-id');
                    const empresaNome = button.getAttribute('data-empresa-nome');
                    
                    document.getElementById('empresaName').textContent = empresaNome;
                    document.getElementById('deleteForm').action = "{{ url('empresas/destroy') }}/" + empresaId;
                });
            }
        });
    </script>
@endsection