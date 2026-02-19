@extends('layouts.layout')

@section('title', 'Lisat de Vendedores')

@section('page-title', 'Vendedores')

@section('content')
    <div class="mb-3 d-flex justify-content-between align-items-center">
        <h4>Lista de Vendedores</h4>
        <div>
        <a href="{{ route('sellers.reports') }}" class="btn btn-secondary me-2">Relatório de Vendedor</a>
        <a href="{{ route('sellers.create') }}" class="btn btn-primary">Novo Vendedor</a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Email</th>
                    <th>Telefone</th>
                    <th class="text-end">Ações</th>
                </tr>
            </thead>
            <tbody>
                @forelse($sellers as $seller)
                    <tr>
                        <td>{{ $seller->name }}</td>
                        <td>{{ $seller->email }}</td>
                        <td>{{ $seller->phone ?? '-' }}</td>
                        <td class="text-end">
                            <a href="{{ route('sellers.edit', $seller->id) }}" class="btn btn-sm btn-secondary">Editar</a>
                            <button
                                type="button"
                                class="btn btn-sm btn-danger btn-delete"
                                data-url="{{ route('sellers.destroy', $seller->id) }}"
                                data-name="{{ $seller->name }}"
                            >
                                Excluir
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center">Nenhum vendedor encontrado.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if(method_exists($sellers, 'links'))
        <div class="mt-3">
            {{ $sellers->links() }}
        </div>
    @endif

    <!-- Modal de confirmação de exclusão -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form id="deleteForm" method="POST" class="modal-content">
                @csrf
                @method('DELETE')

                <div class="modal-header">
                    <h5 class="modal-title">Confirmar exclusão</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                </div>

                <div class="modal-body">
                    <p>Deseja realmente excluir o vendedor <strong id="sellerName"></strong>?</p>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-danger">Excluir</button>
                </div>
            </form>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const deleteForm = document.getElementById('deleteForm');
        const sellerNameEl = document.getElementById('sellerName');

        document.querySelectorAll('.btn-delete').forEach(function(btn) {
            btn.addEventListener('click', function () {
                const url = this.dataset.url;
                const name = this.dataset.name || '';
                deleteForm.action = url;
                sellerNameEl.textContent = name;

                if (window.bootstrap && typeof bootstrap.Modal === 'function') {
                    const modalEl = document.getElementById('deleteModal');
                    const modal = new bootstrap.Modal(modalEl);
                    modal.show();
                } else if (window.jQuery && typeof jQuery.fn.modal === 'function') {
                    $('#deleteModal').modal('show');
                }
            });
        });
    });
    </script>
@endsection

@section('scripts')

@endsection