@extends('layouts.layout')

@section('title', 'Lista de Proveniências')
@section('page-title', 'Proveniências')

@section('content')
    <div class="mb-3 d-flex justify-content-between align-items-center">
        <h4>Lista de Proveniências</h4>
        <div>
            <a href="{{ route('proveniencias.reports') }}" class="btn btn-secondary me-2">Relatório de Proveniências</a>
            <a href="{{ route('proveniencias.create') }}" class="btn btn-primary">Nova Proveniência</a>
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
                    <th>Descrição</th>
                    <th class="text-end">Ações</th>
                </tr>
            </thead>
            <tbody>
                @forelse($proveniencias as $proveniencia)
                    <tr>
                        <td>{{ $proveniencia->nome }}</td>
                        <td>{{ $proveniencia->descricao ?? '-' }}</td>
                        <td class="text-end">
                            <a href="{{ route('proveniencias.edit', $proveniencia->id) }}"
                                class="btn btn-sm btn-secondary">Editar</a>
                            <button type="button" class="btn btn-sm btn-danger btn-delete"
                                data-url="{{ route('proveniencias.destroy', $proveniencia->id) }}"
                                data-name="{{ $proveniencia->nome }}">
                                Excluir
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center">Nenhuma proveniência encontrada.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if(method_exists($proveniencias, 'links'))
        <div class="mt-3">
            {{ $proveniencias->links() }}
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
                    <p>Deseja realmente excluir a proveniência <strong id="itemName"></strong>?</p>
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
            const itemNameEl = document.getElementById('itemName');

            document.querySelectorAll('.btn-delete').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    deleteForm.action = this.dataset.url;
                    itemNameEl.textContent = this.dataset.name || '';

                    if (window.bootstrap && typeof bootstrap.Modal === 'function') {
                        new bootstrap.Modal(document.getElementById('deleteModal')).show();
                    } else if (window.jQuery && typeof jQuery.fn.modal === 'function') {
                        $('#deleteModal').modal('show');
                    }
                });
            });
        });
    </script>
@endsection