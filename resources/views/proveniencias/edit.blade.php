@extends('layouts.layout')

@section('title', 'Editar Proveniências')

@section('page-title', 'Proveniências')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-flex align-items-center justify-content-between">
                    <h4 class="mb-0">Editar Proveniência</h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ route('proveniencias.index') }}">Lista de
                                    Proveniências</a></li>
                            <li class="breadcrumb-item active">Editar Proveniência</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <form action="{{ route('proveniencias.update', $proveniencia->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="nome" class="form-label">Nome
                                            <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('nome') is-invalid @enderror"
                                            id="nome" name="nome" value="{{ old('nome', $proveniencia->nome) }}" placeholder="Digite o nome"
                                            required>
                                        @error('nome')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="descricao" class="form-label">Descrição</label>
                                        <input type="text" class="form-control @error('descricao') is-invalid @enderror"
                                            id="descricao" name="descricao" value="{{ old('descricao', $proveniencia->descricao) }}"
                                            placeholder="Digite uma breve descrição" required>
                                        @error('descricao')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('proveniencias.index') }}" class="btn btn-secondary">
                                            <i class="bx bx-arrow-back me-1"></i>Cancelar
                                        </a>
                                        <button type="submit" class="btn btn-warning">
                                            <i class="bx bx-plus-circle me-1"></i>Editar
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')

@endsection