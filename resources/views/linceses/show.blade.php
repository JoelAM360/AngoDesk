@extends('layouts.layout')

@section('title', 'Detalhes da Licença')

@section('page-title', 'Detalhes da Licença #' . $licenca->id_confi)

@section('content')
                    <style>
                        .license-details-card {
                            background-color: #fff;
                            border-radius: 10px;
                            padding: 25px;
                            margin-bottom: 20px;
                            box-shadow: var(--box-shadow);
                            border-left: 4px solid #0d6efd;
                        }

                        .license-details-card.blocked {
                            border-left-color: #ffc107;
                        }

                        .license-details-card.expired {
                            border-left-color: #dc3545;
                        }

                        .info-section {
                            margin-bottom: 30px;
                        }

                        .info-section h5 {
                            border-bottom: 1px solid #e0e0e0;
                            padding-bottom: 10px;
                            margin-bottom: 15px;
                            color: #495057;
                        }

                        .info-item {
                            margin-bottom: 8px;
                        }

                        .label {
                            font-weight: 600;
                            color: #495057;
                        }

                        .value {
                            color: #212529;
                        }

                        .status-badge {
                            padding: 6px 12px;
                            border-radius: 30px;
                            font-size: 0.8rem;
                            font-weight: 600;
                            display: inline-block;
                        }

                        .status-badge.active {
                            background-color: rgba(40, 167, 69, 0.1);
                            color: #28a745;
                            border: 1px solid #28a745;
                        }

                        .status-badge.blocked {
                            background-color: rgba(255, 193, 7, 0.1);
                            color: #ffc107;
                            border: 1px solid #ffc107;
                        }

                        .status-badge.expired {
                            background-color: rgba(220, 53, 69, 0.1);
                            color: #dc3545;
                            border: 1px solid #dc3545;
                        }

                        .days-counter {
                            font-size: 1.1rem;
                            font-weight: 600;
                            margin-top: 10px;
                        }

                        .days-counter.low {
                            color: #dc3545;
                        }

                        .action-buttons {
                            margin-top: 20px;
                        }

                        .action-buttons .btn {
                            margin-right: 10px;
                            margin-bottom: 10px;
                        }
                    </style>

                    @php
    // Determinar o status da licença
    $dataAtual = new DateTime();
    $dataExpiracao = new DateTime($licenca->data_renovacao);
    $diasRestantes = $dataAtual->diff($dataExpiracao)->days;

    // Verificar se está expirada
    $isExpirada = $dataAtual > $dataExpiracao || $licenca->status == 'Expirada';

    // Verificar se está bloqueada
    $isBloqueada = $licenca->status == 'Suspensa' || $licenca->situacao == 'Bloqueado';

    // Status para exibição
    $statusClass = $isExpirada ? 'expired' : ($isBloqueada ? 'blocked' : 'active');
    $statusText = $isExpirada ? 'Expirado' : ($isBloqueada ? 'Bloqueado' : 'Activo');

    // Tempo restante para exibição
    $tempoRestante = $isExpirada ? '0' : $diasRestantes;
    $isLowDays = !$isExpirada && $tempoRestante <= 7;
                    @endphp

                    <div class="row">
                        <div class="col-12 mb-4">
                            <a href="{{ route('licencas.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-2"></i> Voltar para Lista
                            </a>
                        </div>

                        <div class="col-12">
                            <div class="license-details-card {{ $statusClass }}">
                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <h4>Licença #{{ $licenca->id }}</h4>
                                    <span class="status-badge {{ $statusClass }}">{{ $statusText }}</span>
                                </div>

                                <div class="days-counter {{ $isLowDays ? 'low' : '' }}">
                                    <i class="fas fa-calendar-day me-2"></i>
                                    @if($isExpirada)
                                        Licença expirada
                                    @else
                                        {{ $tempoRestante }} dias restantes
                                        @if($isLowDays)
                                            <span class="ms-2 badge bg-danger">Expira em breve</span>
                                        @endif
                                    @endif
                                </div>

                                <div class="row mt-4">
                                    <div class="col-md-6">
                                        <div class="info-section">
                                            <h5><i class="fas fa-building me-2"></i> Informações da Empresa</h5>
                                            <div class="info-item">
                                                <span class="label">Nome da Empresa:</span>
                                                <span class="value">{{ $licenca->company->nome }}</span>
                                            </div>
                                            <div class="info-item">
                                                <span class="label">Nome do Proprietário:</span>
                                                <span class="value">{{ $licenca->company->nome_proprietario }}</span>
                                            </div>
                                            <div class="info-item">
                                                <span class="label">NIF:</span>
                                                <span class="value">{{ $licenca->company->nif }}</span>
                                            </div>
                                            <div class="info-item">
                                                <span class="label">Regime:</span>
                                                <span class="value">{{ $licenca->company->regime ?? 'Não especificado' }}</span>
                                            </div>
                                            <div class="info-item">
                                                <span class="label">E-mail:</span>
                                                <span class="value">{{ $licenca->company->email ?? 'Não especificado' }}</span>
                                            </div>
                                            <div class="info-item">
                                                <span class="label">Telefone da Empresa:</span>
                                                <span class="value">{{ $licenca->company->contacto ?? 'Não especificado' }}</span>
                                            </div>
                                            <div class="info-item">
                                                <span class="label">Telefone do Proprietário:</span>
                                                <span class="value">{{ $licenca->company->numero_proprietario ?? 'Não especificado' }}</span>
                                            </div>
                                            <div class="info-item">
                                                <span class="label">Tipo de Negócio:</span>
                                                <span class="value">{{ $licenca->company->tipo_de_negocio ?? 'Não especificado' }}</span>
                                            </div>
                                            <div class="info-item">
                                                <span class="label">Localização:</span>
                                                <span
                                                    class="value">{{ $licenca->company->provincia . ',' . $licenca->company->cidade ?? 'Não especificado' }}</span>
                                            </div>
                                        </div>

                                        <div class="info-section">
                                            <h5><i class="fas fa-server me-2"></i> Informações do Sistema</h5>
                                            <div class="info-item">
                                                <span class="label">Sistema Operacional:</span>
                                                <span class="value">{{ $licenca->sistema_operativo }}</span>
                                            </div>
                                            <div class="info-item">
                                                <span class="label">Processador:</span>
                                                <span class="value">{{ $licenca->processador }}</span>
                                            </div>
                                            <div class="info-item">
                                                <span class="label">Código da Empresa:</span>
                                                <span class="value">{{ $licenca->company->cod_empresa ?? 'Indefinido' }}</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="info-section">
                                            <h5><i class="fas fa-key me-2"></i> Detalhes da Licença</h5>
                                            <div class="info-item">
                                                <span class="label">Módulo:</span>
                                                <span class="value">{{ $licenca->modulo }}</span>
                                            </div>
                                            <div class="info-item">
                                                <span class="label">Tipo de Licença:</span>
                                                <span class="value">{{ $licenca->tipo_licenca }}</span>
                                            </div>
                                            <div class="info-item">
                                                <span class="label">Situação:</span>
                                                <span class="value">{{ $licenca->situacao }}</span>
                                            </div>
                                            <div class="info-item">
                                                <span class="label">Status:</span>
                                                <span class="value">{{ $licenca->estado }}</span>
                                            </div>
                                            <div class="info-item">
                                                <span class="label">Parceiro:</span>
                                                <span class="value">{{ $licenca->partner->nome ?? 'APTOS' }}</span>
                                            </div>
                                            <div class="info-item">
                                                <span class="label">Dispositivos Permitidos:</span>
                                                <span class="value">{{ $licenca->dispositivos_permitidos }}</span>
                                            </div>
                                        </div>

                                        <div class="info-section">
                                            <h5><i class="fas fa-calendar-alt me-2"></i> Datas</h5>
                                            <div class="info-item">
                                                <span class="label">Data de Ativação:</span>
                                                <span class="value">{{ date('d/m/Y H:i:s', strtotime($licenca->data_activacao)) }}</span>
                                            </div>
                                            <div class="info-item">
                                                <span class="label">Data de Renovação:</span>
                                                <span class="value">{{ date('d/m/Y H:i:s', strtotime($licenca->data_renovacao)) }}</span>
                                            </div>
                                            <div class="info-item">
                                                <span class="label">Última Atualização:</span>
                                                <span class="value">{{ date('d/m/Y H:i:s', strtotime($licenca->updated_at)) }}</span>
                                            </div>
                                            <div class="info-item">
                                                <span class="label">Data de Criação:</span>
                                                <span class="value">{{ date('d/m/Y H:i:s', strtotime($licenca->created_at)) }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="info-section">
                                    <h5><i class="fas fa-code me-2"></i> Informações Técnicas</h5>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="info-item">
                                                <span class="label">Chave de Licença:</span>
                                                <div class="mt-2">
                                                    <textarea class="form-control font-monospace" rows="3"
                                                        readonly>{{ $licenca->hash }}</textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="info-item">
                                                <span class="label">Tempo:</span>
                                                <div class="mt-2">
                                                    <textarea class="form-control font-monospace" rows="3"
                                                        readonly>{{ $licenca->tempo }}</textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="action-buttons">
                                    @if (!$isExpirada)
                                        @if ($isBloqueada)
                                            <a href="{{ route('licencas.toggle-status', $licenca->id) }}" class="btn btn-success">
                                                <i class="fas fa-unlock me-2"></i> Desbloquear Licença
                                            </a>
                                        @else
                                            <a href="{{ route('licencas.toggle-status', $licenca->id) }}" class="btn btn-warning">
                                                <i class="fas fa-ban me-2"></i> Bloquear Licença
                                            </a>
                                        @endif
                                        <!-- Botão para editar empresa associada à licença -->
                                        <a href="{{ route('licencas.edit-empresa', $licenca->company_id) }}" class="btn btn-info">
                                            <i class="fas fa-building me-2"></i> Editar Empresa
                                        </a>

                                        <a href="{{ route('licencas.extend', $licenca->id) }}" class="btn btn-info">
                                            <i class="fas fa-calendar-plus me-2"></i> Estender Licença
                                        </a>
                                    @else
                                        {{-- route('licencas.renew', $licenca->id)--}}
                                        <a href="{{route('licencas.renew', $licenca->id)}}" class="btn btn-success">
                                            <i class="fas fa-sync me-2"></i> Renovar Licença
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Modal de histórico -->
                    <div class="modal fade" id="historyModal" tabindex="-1" aria-labelledby="historyModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="historyModalLabel">Histórico da Licença #{{ $licenca->id }}</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <p class="text-muted">Histórico de eventos desta licença</p>
                                    <div class="table-responsive">
                                        <table class="table">
                                            <thead>
                                                <tr>
                                                    <th>Data</th>
                                                    <th>Evento</th>
                                                    <th>Usuário</th>
                                                    <th>Detalhes</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>{{ date('d/m/Y H:i:s', strtotime($licenca->data_activacao)) }}</td>
                                                    <td>Criação</td>
                                                    <td>Sistema</td>
                                                    <td>Licença criada</td>
                                                </tr>
                                                <tr>
                                                    <td>{{ date('d/m/Y H:i:s', strtotime($licenca->updated_at)) }}</td>
                                                    <td>Atualização</td>
                                                    <td>Sistema</td>
                                                    <td>Licença atualizada</td>
                                                </tr>
                                                <!-- Aqui você pode adicionar mais eventos do histórico quando implementar essa funcionalidade -->
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                                </div>
                            </div>
                        </div>
                    </div>

@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Inicializar tooltips
            const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]')
            if (tooltipTriggerList.length > 0) {
                const tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl))
            }
        });
    </script>
@endsection