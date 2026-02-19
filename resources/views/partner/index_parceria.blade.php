@extends('layouts.layout')

@section('title', 'Gerenciamento de Licenças')

@section('page-title', 'Licenças')
@section('style_new')
    <link rel="stylesheet" href="{{ asset('css/style_cards.css') }}">
@endsection
@section('content')
    <style>
        .filter-bar {
            background-color: #fff;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 20px;
            box-shadow: var(--box-shadow);
        }

        .partner-card {
            background-color: #fff;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 20px;
            transition: transform 0.2s, box-shadow 0.2s;
            box-shadow: var(--box-shadow);
        }

        .partner-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .license-card {
            background-color: #fff;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 20px;
            border-left: 4px solid #0d6efd;
        }

        .license-card.inactive {
            border-left-color: #dc3545;
        }

        .logo-circle {
            width: 60px;
            height: 60px;
            background-color: #075e09;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            margin-bottom: 10px;
            font-weight: bold;
        }

        .text-small {
            font-size: 0.85rem;
        }

        .partner-btn {
            background-color: #0d6efd;
            color: white;
            border: none;
            border-radius: 5px;
            padding: 8px 15px;
            cursor: pointer;
            width: 100%;
        }

        .partner-btn:hover {
            background-color: #0b5ed7;
        }

        .status-indicator {
            display: inline-block;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background-color: #28a745;
            margin-right: 5px;
        }

        .status-indicator.inactive {
            background-color: #dc3545;
        }

        .filter-button {
            background-color: transparent;
            border: 1px solid #dee2e6;
            color: #212529;
            border-radius: 5px;
            padding: 6px 12px;
            margin-right: 8px;
        }

        .filter-button.active {
            background-color: #0d6efd;
            color: white;
            border-color: #0d6efd;
        }

        .filter-button:hover:not(.active) {
            background-color: #e9ecef;
        }
    </style>
    <style>
        :root {
            --primary-color: #2C3E50;
            --secondary-color: #3498DB;
            --accent-color: #E74C3C;
            --background-light: #ECF0F1;
        }

        .card {
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            transition: transform 0.3s ease;
            height: 100%;
            position: relative;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .metrics-card {
            background: linear-gradient(135deg, var(--secondary-color), var(--primary-color));
            color: white;
        }
    </style>

<!-- CSS -->
<style>
/* Reset pequeno para a barra */
.pagination-panel{
  display:flex;
  align-items:center;
  justify-content:space-between;
  gap:12px;
  font-family:system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
  font-size:13px;
  color:#2f4f6f; /* tom de cinza-azulado como na imagem */
  padding:10px 12px;
  background:transparent;
  user-select:none;
}

/* esquerda, centro, direita */
.pp-left, .pp-center, .pp-right{
  display:flex;
  align-items:center;
  gap:8px;
}

/* rótulos pequenos */
.pp-label{
  color:#6b7a89;
  font-size:12px;
}

/* range / total */
#pp-range, #pp-total, #pp-pages{
  color:#1b6fb3; /* azul para destacar números/links */
  font-weight:600;
  font-size:13px;
}

/* select estilizado (borda azul suave e leve sombra interna) */
.pp-select{
  -webkit-appearance:none;
  -moz-appearance:none;
  appearance:none;
  padding:4px 28px 4px 10px;
  height:30px;
  border-radius:6px;
  border:1px solid rgba(27,111,179,0.18);
  background: #fff;
  box-shadow: inset 0 0 0 1px rgba(27,111,179,0.03);
  font-size:13px;
  color:#244a6b;
  position:relative;
  background-image: linear-gradient(45deg, transparent 50%, #9fbfe0 50%), linear-gradient(135deg, #9fbfe0 50%, transparent 50%);
  background-position: calc(100% - 14px) calc(50% - 3px), calc(100% - 10px) calc(50% - 3px);
  background-size: 6px 6px, 6px 6px;
  background-repeat: no-repeat;
  cursor:pointer;
}

/* pequeno input de limite */
.pp-limit{
  width:56px;
  height:30px;
  padding:4px 8px;
  border-radius:6px;
  border:1px solid #d6dbe0;
  font-size:13px;
  color:#2f4f6f;
}

/* acessibilidade - escondendo label visualmente */
.sr-only{
  position:absolute !important;
  width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0;
}

/* responsividade */
@media (max-width:520px){
  .pagination-panel{
    flex-direction:column;
    align-items:flex-start;
    gap:8px;
  }
  .pp-right{ margin-top:4px; }
}
</style>

    <!-- Visualização de Parcerias (Baseada na Imagem 1) -->
    <div id="partners-view">
        <!-- Stats Cards -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card metrics-card">
                    <div class="card-body">
                        <h6>Total de Parceiros</h6>
                        <h2>{{ $partnersCount }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card metrics-card">
                    <div class="card-body">
                        <h6>Total de Licenças Emitadas Hoje</h6>
                        <h2 id="vendas-count">{{ count($licencasDeHoje) }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card metrics-card">
                    <div class="card-body">
                        <h6>Total de Licenças Emitas Pelo Parceiro</h6>
                        <h2 id="usuarios-ativos-count">{{ count($licencasTotal) }}</h2>
                    </div>
                </div>
            </div>
        </div>
        <!-- Mensagens de feedback -->
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show mx-4 mt-3" role="alert">
                {!! session('success') !!}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show mx-4 mt-3" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show mx-4 mt-3" role="alert">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
            </div>
        @endif

        {{-- Aqui o component livewire --}}
        <livewire:partner-paginate />
    </div>
@endsection

@section('scripts')
    <script>
        // Inicialização
        document.addEventListener('DOMContentLoaded', function() {
            // Inicializar tooltips
            const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
            if (tooltipTriggerList.length > 0) {
                const tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(
                    tooltipTriggerEl));
            }

            // Código para os botões de filtro
            const filterButtons = document.querySelectorAll('.filter-button');
            filterButtons.forEach(button => {
                button.addEventListener('click', function() {
                    filterButtons.forEach(btn => btn.classList.remove('active'));
                    this.classList.add('active');
                });
            });
        });
    </script>

    <!-- JS opcional para interação -->
<script>
document.getElementById('pp-page').addEventListener('change', function(e){
  const selected = e.target.value;
  // exemplo: enviar evento para Livewire ou fazer fetch
  console.log('Ir para página', selected);
  // Ex.: window.livewire.emit('gotoPage', parseInt(selected));
});

document.getElementById('pp-limit').addEventListener('change', function(e){
  const limit = parseInt(e.target.value) || 1;
  console.log('Alterar limite para', limit);
  // Ex.: atualizar a listagem
});
</script>
@endsection
