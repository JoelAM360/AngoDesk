@extends('layouts.app')

@section('title', 'Gerenciamento de Usuários')

@section('page-title', 'Usuários')

@section('content')
<div class="users-container">
    <div class="action-buttons">
        <a href="{{ route('users.create') }}" class="btn btn-primary">Criar Novo</a>
        <a href="#" class="btn btn-secondary" id="btnBuscarUsuario">Buscar Usuário</a>
    </div>
    
    <div class="user-search-modal" id="userSearchModal" style="display: none;">
        <div class="modal-content">
            <h3>Buscar Usuário</h3>
            <form action="{{ route('users.search') }}" method="GET">
                <div class="input-group">
                    <input type="text" name="query" placeholder="Digite o nome do Usuário" required>
                </div>
                <div class="button-group">
                    <button type="submit" class="btn btn-primary">Buscar</button>
                    <button type="button" class="btn btn-cancel" id="btnCancelSearch">Cancelar</button>
                </div>
            </form>
        </div>
    </div>
    
    <div class="data-table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Nome Completo</th>
                    <th>Gênero</th>
                    <th>Telefone</th>
                    <th>Endereço</th>
                    <th>Data de Nascimento</th>
                    <th>Nacionalidade</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->gender }}</td>
                    <td>{{ $user->phone }}</td>
                    <td>{{ $user->address }}</td>
                    <td>{{ $user->birth_date ? date('d/m/Y', strtotime($user->birth_date)) : 'N/A' }}</td>
                    <td>{{ $user->nationality }}</td>
                    <td>
                        <div class="action-buttons">
                            <a href="{{ route('users.edit', $user->id) }}" class="btn-edit">
                                <i class="icon-edit"></i>
                            </a>
                            <a href="{{ route('partnerships.assign', $user->id) }}" class="btn-partnership">
                                Parceria
                            </a>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchModal = document.getElementById('userSearchModal');
        const btnSearch = document.getElementById('btnBuscarUsuario');
        const btnCancel = document.getElementById('btnCancelSearch');
        
        btnSearch.addEventListener('click', function(e) {
            e.preventDefault();
            searchModal.style.display = 'flex';
        });
        
        btnCancel.addEventListener('click', function() {
            searchModal.style.display = 'none';
        });
        
        // Fechar modal ao clicar fora dela
        window.addEventListener('click', function(e) {
            if (e.target === searchModal) {
                searchModal.style.display = 'none';
            }
        });
    });
</script>
@endsection