@extends('layouts.layout')

@section('title', 'Nova Recarga - ' . $partner->company_name)

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-flex align-items-center justify-content-between">
                    <h4 class="mb-0">Nova Recarga de Saldo</h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a
                                    href="{{ route('partners.show', $partner) }}">{{ $partner->company_name }}</a></li>
                            <li class="breadcrumb-item"><a
                                    href="{{ route('partner.balance.dashboard', $partner) }}">Saldo</a></li>
                            <li class="breadcrumb-item active">Nova Recarga</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">

            <div class="col-12">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show mx-4 mt-3" role="alert">
                        {!! session('success') !!}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
                    </div>
                @endif
            </div>
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <h5 class="card-title">Informações do Parceiro</h5>
                                <p><strong>Empresa:</strong> {{ $partner->company_name }}</p>
                                <p><strong>Saldo Atual:</strong> {{ $partner->formatted_balance }}</p>
                                <p><strong>Nível:</strong> Nível {{ $partner->user->level == 1 ? '2' : '1' }}</p>
                            </div>
                        </div>

                        <form action="{{ route('partner.balance.store-recharge', $partner) }}" method="POST">
                            @csrf

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="amount" class="form-label">Operação <span
                                                class="text-danger">*</span></label>
                                        <select class="form-select mb-2 @error('type') is-invalid @enderror" id="type"
                                            name="type" required  onchange="showOrHiddenDescription(this)">
                                            <option value="">Selecione a operação...</option>
                                            <option value="add">Adicionar Saldo</option>
                                            <option value="subtract">Subtrair Saldo</option>
                                        </select>

                                        @error('type')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="amount" class="form-label">Valor da Recarga <span
                                                class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text">AOA</span>
                                            <input type="text" class="form-control @error('amount') is-invalid @enderror"
                                                id="amount" name="amount" value="{{ old('amount') }}" placeholder="0.00"
                                                required>
                                        </div>
                                        @error('amount')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-12 mb-3 d-none" id="obs">
                                    <label for="description" class="form-label">Observação</label>
                                    <textarea class="form-control @error('description') is-invalid @enderror" id="description"
                                        name="description" rows="3">{{ old('description') }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('partner.balance.dashboard', $partner) }}"
                                            class="btn btn-secondary">
                                            <i class="bx bx-arrow-back me-1"></i>Cancelar
                                        </a>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="bx bx-plus-circle me-1"></i>Despositar Recarga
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

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const input = document.getElementById("amount");

            input.addEventListener("input", function(e) {
                let v = e.target.value;

                // Remove tudo exceto números, pontos e vírgulas
                v = v.replace(/[^0-9.,]/g, '');

                // Converte milhares
                let partes = v.split(',');
                partes[0] = partes[0].replace(/\./g, '').replace(/\B(?=(\d{3})+(?!\d))/g, ".");

                e.target.value = partes.join(',');
            });
        });
    </script>

    <script>
        function showOrHiddenDescription(element) {
            if(element.value== 'subtract') {
                document.getElementById('obs').classList.remove('d-none')
            } else {
                document.getElementById('obs').classList.add('d-none')
            }
        }
    </script>
@endsection
