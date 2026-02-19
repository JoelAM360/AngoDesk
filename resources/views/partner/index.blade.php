@extends('layouts.layout')

@section('title', 'Parceiros')

@section('page-title', 'Parceiros')

@section('content')
    <style>
        :root {
            --primary-color: #2563eb;
            --secondary-color: #f8fafc;
            --accent-color: #3b82f6;
            --success-color: #22c55e;
            --danger-color: #ef4444;
            --warning-color: #f59e0b;
            --text-color: #1e293b;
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

        .partner-table {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
        }

        .form-container {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            padding: 25px;
        }

        .btn-custom {
            background-color: var(--primary-color);
            color: white;
            border-radius: 6px;
            padding: 8px 16px;
            transition: all 0.2s ease;
        }

        .btn-custom:hover {
            background-color: var(--accent-color);
            color: white;
            transform: translateY(-1px);
        }


        .table th {
            background-color: var(--secondary-color);
            color: var(--text-color);
            font-weight: 600;
            padding: 12px;
        }

        .table td {
            padding: 12px;
            vertical-align: middle;
        }

        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 500;
        }

        .status-active {
            background-color: #dcfce7;
            color: #166534;
        }

        .status-inactive {
            background-color: #fee2e2;
            color: #991b1b;
        }

        .action-buttons button {
            padding: 6px 12px;
            margin: 0 2px;
        }


        .form-control,
        .form-select {
            border-radius: 6px;
            padding: 10px 12px;
            border-color: #e2e8f0;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .toast-container {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 1050;
        }

        .loading-spinner {
            width: 100%;
            height: 100%;
            position: fixed;
            top: 0;
            left: 0;
            background-color: rgba(255, 255, 255, 0.8);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }

        .spinner-border {
            width: 3rem;
            height: 3rem;
        }

        .partner-logo {
            width: 40px;
            height: 40px;
            border-radius: 4px;
            object-fit: contain;
            background-color: #f8f9fa;
        }

        .filter-bar {
            background-color: #FFF;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 10px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .badge-level {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 500;
        }

        .level-1 {
            background-color: #dbeafe;
            color: #1e40af;
        }

        .level-2 {
            background-color: #c7d2fe;
            color: #3730a3;
        }

        /* Adicionar no bloco de estilos das views (index.blade.php, show.blade.php) */
        .badge-contract {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 500;
            display: inline-block;
        }

        .contract-active {
            background-color: #d1e7dd;
            color: #0f5132;
        }

        .contract-expiring {
            background-color: #fff3cd;
            color: #664d03;
        }

        .contract-expired {
            background-color: #f8d7da;
            color: #842029;
        }

        .contract-scheduled {
            background-color: #cff4fc;
            color: #055160;
        }

        .contract-none {
            background-color: #e2e3e5;
            color: #41464b;
        }
    </style>

    <!-- CSS -->
    <style>
        /* Reset pequeno para a barra */
        .pagination-panel {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
            font-size: 13px;
            color: #2f4f6f;
            /* tom de cinza-azulado como na imagem */
            padding: 10px 12px;
            background: transparent;
            user-select: none;
        }

        /* esquerda, centro, direita */
        .pp-left,
        .pp-center,
        .pp-right {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* rótulos pequenos */
        .pp-label {
            color: #6b7a89;
            font-size: 12px;
        }

        /* range / total */
        #pp-range,
        #pp-total,
        #pp-pages {
            color: #1b6fb3;
            /* azul para destacar números/links */
            font-weight: 600;
            font-size: 13px;
        }

        /* select estilizado (borda azul suave e leve sombra interna) */
        .pp-select {
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
            padding: 4px 28px 4px 10px;
            height: 30px;
            border-radius: 6px;
            border: 1px solid rgba(27, 111, 179, 0.18);
            background: #fff;
            box-shadow: inset 0 0 0 1px rgba(27, 111, 179, 0.03);
            font-size: 13px;
            color: #244a6b;
            position: relative;
            background-image: linear-gradient(45deg, transparent 50%, #9fbfe0 50%), linear-gradient(135deg, #9fbfe0 50%, transparent 50%);
            background-position: calc(100% - 14px) calc(50% - 3px), calc(100% - 10px) calc(50% - 3px);
            background-size: 6px 6px, 6px 6px;
            background-repeat: no-repeat;
            cursor: pointer;
        }

        /* pequeno input de limite */
        .pp-limit {
            width: 56px;
            height: 30px;
            padding: 4px 8px;
            border-radius: 6px;
            border: 1px solid #d6dbe0;
            font-size: 13px;
            color: #2f4f6f;
        }

        /* acessibilidade - escondendo label visualmente */
        .sr-only {
            position: absolute !important;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border: 0;
        }

        /* responsividade */
        @media (max-width:520px) {
            .pagination-panel {
                flex-direction: column;
                align-items: flex-start;
                gap: 8px;
            }

            .pp-right {
                margin-top: 4px;
            }
        }
    </style>

        <style>
            .card {
                border-radius: 10px;
                box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
                border: none;
                margin-bottom: 20px;
                transition: transform 0.3s ease;
                height: 100%;
                position: relative;
            }

            .card:hover {
                transform: translateY(-5px);
            }

            .metrics-card {
                background: linear-gradient(135deg, #3498DB, #2C3E50);
                color: white;
            }
        </style>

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

  
    <livewire:partner-table />

    <!-- Loading Spinner -->
    <div class="loading-spinner">
        <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Carregando...</span>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Inicializar tooltips
            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(function(tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });

            // Efeito fade out para alertas
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                setTimeout(function() {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }, 5000);
            });


            // Find all status toggle checkboxes
            const statusToggles = document.querySelectorAll('[id^="statusToggle"]');

            statusToggles.forEach(function(toggle) {
                // Extract the partner ID from the toggle ID
                const partnerId = toggle.id.replace('statusToggle', '');
                const reasonField = document.getElementById('reasonField' + partnerId);

                // Set initial state
                reasonField.style.display = toggle.checked ? 'none' : 'block';

                // Add event listener to toggle
                toggle.addEventListener('change', function() {
                    // Show reason field when deactivating (unchecked), hide when activating (checked)
                    reasonField.style.display = this.checked ? 'none' : 'block';

                    // Update the label text
                    const label = toggle.nextElementSibling;
                    if (label && label.classList.contains('form-check-label')) {
                        label.textContent = this.checked ? 'Ativar parceiro' : 'Desativar parceiro';
                    }
                });
            });
        });
    </script>
@endsection
