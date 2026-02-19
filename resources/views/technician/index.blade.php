@extends('layouts.layout')

@section('title', 'Gestão de Técnicos')

@section('content')
    <style>
        .header-actions {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .header-actions .btn {
            padding: 8px 20px;
            border-radius: 20px;
        }

        .filter-form {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .status-badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .status-active {
            background-color: #d1e7dd;
            color: #0f5132;
        }

        .status-inactive {
            background-color: #f8d7da;
            color: #842029;
        }

        .table-responsive {
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            border-radius: 8px;
        }

        .table-hover tbody tr:hover {
            background-color: rgba(13, 110, 253, 0.05);
        }

        .action-column {
            width: 130px;
        }

        .action-buttons {
            display: flex;
            gap: 5px;
        }
    </style>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="mb-0">Técnicos</h4>
            <p class="text-muted mb-0">Gerencie os técnicos do sistema</p>
        </div>
        <div class="header-actions">
            {{-- @if(Auth::user()->hasPermission('create technicians')) --}}
                 <a href="{{ route('technicians.create') }}" class="btn btn-primary">
                     <i class="fas fa-plus-circle me-2"></i>Novo Técnico 
                </a> 
            {{-- @endif --}}
        </div>
    </div>

    <!-- Mensagens de feedback -->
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

    <!-- Tabela de Técnicos -->
    <div class="table-responsive bg-white">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Nome</th>
                    <th scope="col">Email</th>
                    <th scope="col">BI</th>
                    {{-- @if(Auth::user()->isSystemManager() || Auth::user()->isPartnerManager()) --}}
                        {{-- <th scope="col">Parceiro</th> --}}
                    {{-- @endif --}}
                    <th scope="col">Status</th>
                    <th scope="col" class="action-column">Ações</th>
                </tr>
            </thead>
            <tbody>
                @forelse($technicians as $technician)
                    <tr>
                        <td>{{ $technician->id }}</td>
                        <td>{{ $technician->user->name }}</td>
                        <td>{{ $technician->user->email }}</td>
                        <td>{{ $technician->bi ?: 'N/A' }}</td>
                        {{-- @if(Auth::user()->isSystemManager() || Auth::user()->isPartnerManager()) --}}
                            {{-- <td>{{ $technician->partner->name ?? 'Sem Parceiro' }}</td> --}}
                        {{-- @endif --}}
                        <td>
                            <span class="status-badge {{ $technician->active ? 'status-active' : 'status-inactive' }}">
                                {{ $technician->active ? 'Ativo' : 'Inativo' }}
                            </span>
                        </td>
                        <td>
                            <div class="action-buttons">
                                {{-- @if(Auth::user()->hasPermission('view technicians')) --}}
                                     <a href="{{ route('technicians.show', $technician->id) }}" class="btn btn-sm btn-info" title="Visualizar"> 
                                         <i class="fas fa-eye"></i> 
                                     </a> 
                                {{-- @endif --}}

                                {{-- @if(Auth::user()->hasPermission('edit technicians')) --}}
                                     <a href="{{ route('technicians.edit', $technician->id) }}" class="btn btn-sm btn-primary" title="Editar"> 
                                         <i class="fas fa-edit"></i> 
                                     </a> 
                                {{-- @endif --}}

                                {{-- @if(Auth::user()->hasPermission('block technicians')) --}}
                                     <form action="{{ route('technicians.toggle-status', $technician->id) }}" method="POST" class="d-inline">
                                       @csrf 
                                       @method('PATCH')
                                       <button type="submit" class="btn btn-sm {{ $technician->active ? 'btn-warning' : 'btn-success' }}" title="{{ $technician->active ? 'Desativar' : 'Ativar' }}">
                                         <i class="fas {{ $technician->active ? 'fa-ban' : 'fa-check' }}"></i>
                                        </button>
                                     </form>
                                {{-- @endif --}}

                                <form action="{{ route('technicians.destroy', $technician->id) }}" method="POST" class="d-inline delete-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger delete-btn" title="Excluir">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4">
                            <div class="d-flex flex-column align-items-center">
                                <i class="fas fa-user-slash fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">Nenhum técnico encontrado</h5>
                                <p class="text-muted">Não existem técnicos com os filtros selecionados</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Manipulador para o botão de exclusão
            const deleteButtons = document.querySelectorAll('.delete-btn');
            const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
            let formToSubmit;

            deleteButtons.forEach(button => {
                button.addEventListener('click', function () {
                    formToSubmit = this.closest('.delete-form');
                    deleteModal.show();
                });
            });

            // Manipulador para confirmação de exclusão
            document.getElementById('confirmDelete').addEventListener('click', function () {
                if (formToSubmit) {
                    formToSubmit.submit();
                }
                deleteModal.hide();
            });
        });
    </script>
@endsection