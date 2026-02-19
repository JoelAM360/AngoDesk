@extends('layouts.layout')

@section('title', 'Renovar Licença')

@section('page-title', 'Renovar Licença #' . $licenca->id)

@section('content')
        <style>
            .renew-license-card {
                background-color: #fff;
                border-radius: 10px;
                padding: 25px;
                margin-bottom: 20px;
                box-shadow: var(--box-shadow);
                border-left: 4px solid #dc3545;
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

            .expired-badge {
                display: inline-block;
                padding: 6px 12px;
                border-radius: 30px;
                font-size: 0.9rem;
                font-weight: 600;
                background-color: rgba(220, 53, 69, 0.1);
                color: #dc3545;
                border: 1px solid #dc3545;
            }

            .date-info {
                background-color: #f8f9fa;
                border-radius: 8px;
                padding: 15px;
                margin-bottom: 20px;
            }

            .date-card {
                text-align: center;
                padding: 15px;
                border-radius: 8px;
                background-color: #fff;
                border: 1px solid #dee2e6;
                margin-bottom: 15px;
            }

            .date-label {
                font-weight: 600;
                font-size: 0.9rem;
                color: #6c757d;
                margin-bottom: 5px;
            }

            .date-value {
                font-weight: bold;
                font-size: 1.1rem;
                color: #212529;
            }

            .option-card {
                cursor: pointer;
                padding: 15px;
                border-radius: 8px;
                border: 1px solid #dee2e6;
                margin-bottom: 15px;
                transition: all 0.2s;
            }

            .option-card:hover {
                transform: translateY(-3px);
                box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            }

            .option-card.selected {
                border-color: #28a745;
                background-color: rgba(40, 167, 69, 0.05);
            }

            .option-card .form-check-input {
                margin-top: 0;
            }

            .option-title {
                font-weight: 600;
                margin-bottom: 5px;
            }

            .option-description {
                color: #6c757d;
                font-size: 0.9rem;
            }

            .option-price {
                font-weight: bold;
                color: #28a745;
                font-size: 1.1rem;
                margin-top: 5px;
            }
        </style>

        <div class="row">
            <div class="col-12 mb-4">
                <a href="{{ route('licencas.show', $licenca->id) }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-2"></i> Voltar para Detalhes
                </a>
            </div>
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="col-md-4">
                <div class="renew-license-card">
                    <h4 class="mb-4">Informações da Licença</h4>

                    <div class="mb-3 text-center">
                        <span class="expired-badge">
                            <i class="fas fa-exclamation-circle me-2"></i> Licença Expirada
                        </span>
                    </div>

                    <div class="info-item">
                        <span class="label">ID da Licença:</span>
                        <span class="value">{{ $licenca->id }}</span>
                    </div>
                    <div class="info-item">
                        <span class="label">Cliente:</span>
                        <span class="value">{{ $licenca->company->nome ?? 'N/A' }}</span>
                    </div>
                    <div class="info-item">
                        <span class="label">NIF:</span>
                        <span class="value">{{ $licenca->company->nif ?? 'N/A' }}</span>
                    </div>
                    <div class="info-item">
                        <span class="label">Módulo:</span>
                        <span class="value">{{ $licenca->modulo }}</span>
                    </div>
                    <div class="info-item">
                        <span class="label">Tipo:</span>
                        <span class="value">{{ $licenca->tipo_licenca }}</span>
                    </div>

                    <hr class="my-3">

                    <div class="date-info">
                        <h6 class="mb-3">Datas da Licença Anterior</h6>
                        <div class="row">
                            <div class="col-6">
                                <div class="date-card">
                                    <div class="date-label">Ativada em</div>
                                    <div class="date-value">{{ date('d/m/Y', strtotime($licenca->data_activacao)) }}</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="date-card">
                                    <div class="date-label">Expirou em</div>
                                    <div class="date-value">{{ date('d/m/Y', strtotime($licenca->data_renovacao)) }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="renew-license-card">
                    <h4 class="mb-4"><i class="fas fa-sync me-2"></i> Renovar Licença</h4>

                    <form action="{{ route('licencas.process-renew', $licenca->id) }}" method="POST">
                        @csrf

                        <div class="mb-4">
                            <h5>Selecione o Período de Renovação</h5>
                            <p class="text-muted">Escolha por quanto tempo deseja renovar esta licença</p>

                            <div class="row">
                                @if (Auth::user()->level == 2)
                                    {{-- N1 equivale a 2. E N2 equivale a 1. Foi um pequeno erro e
                                    tive preguiça de ajustar! --}}
                                    <div class="col-md-12 mb-3">
                                        <div class="form-group">
                                            <label for="dispositivos_permitidos" class="form-label">Dispositivos
                                                Permitidos:</label>
                                            <select class="form-select" id="dispositivos_permitidos" name="dispositivos_permitidos"
                                                onchange="selectPrice(this, '{{ $licenca->tipo_licenca }}', {{ Auth::user()->level }})" required>
                                                <option value="1">1 User + 1 Sessão</option>
                                                <option value="3">3 User + 3 Sessão</option>
                                                <option value="5">5 User + 5 Sessão</option>
                                                <option value="8">8 User + 8 Sessão</option>
                                                <option value="ilimitado">Ilimitado</option>
                                            </select>
                                        </div>
                                    </div>
                                @else
                                    <div class="col-md-12 mb-3">
                                        <div class="form-group">
                                            <label for="dispositivos_permitidos" class="form-label">Dispositivos
                                                Permitidos:</label>
                                            <input type="text" disabled class="form-control" id="dispositivos_permitidos"
                                                value="Iliimitado">
                                            <input type="hidden" name="dispositivos_permitidos" value="ilimitado">
                                        </div>
                                    </div>
                                @endif
                                @if (Auth::user()->level == 3 || Auth::user()->level == 4)
                                    <div class="col-md-6">
                                        <div class="option-card" onclick="selectOption(this, '30')">
                                            <div class="d-flex align-items-center">
                                                <input class="form-check-input me-3" type="radio" name="dias" value="30"
                                                    id="option30">
                                                <label class="form-check-label w-100" for="option30">
                                                    <div class="option-title">1 Mês</div>
                                                    <div class="option-description">Estender a licença por 30 dias</div>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="option-card" onclick="selectOption(this, '90')">
                                            <div class="d-flex align-items-center">
                                                <input class="form-check-input me-3" type="radio" name="dias" value="90"
                                                    id="option90">
                                                <label class="form-check-label w-100" for="option90">
                                                    <div class="option-title">3 Meses</div>
                                                    <div class="option-description">Estender a licença por 90 dias</div>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                <div class="col-md-6">
                                    <div class="option-card" onclick="selectPeriod(this, '180')">
                                        <div class="d-flex align-items-center">
                                            <input class="form-check-input me-3" type="radio" name="dias" value="180"
                                                id="period180">
                                            <label class="form-check-label w-100" for="period180">
                                                <div class="option-title">6 Meses</div>
                                                @if (Auth::user()->level == 1)
                                                    {{-- N2 --}}
                                                    <span class="option-price fw-bold text-success" id="mes6">AOA
                                                        6.250,00</span>
                                                @elseif(Auth::user()->level == 2)
                                                    {{-- N1 --}}
                                                    <span class="option-price fw-bold text-success" id="mes6">AOA
                                                        6.250,00</span>
                                                @endif
                                                <div class="option-description">Renovar licença por 180 dias</div>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="option-card" onclick="selectPeriod(this, '365')">
                                        <div class="d-flex align-items-center">
                                            <input class="form-check-input me-3" type="radio" name="dias" value="365"
                                                id="period365">
                                            <label class="form-check-label w-100" for="period365">
                                                <div class="option-title">1 Ano</div>
                                                @if (Auth::user()->level == 1)
                                                    {{-- N2 --}}
                                                    <span class="option-price fw-bold text-success" id="1ano">AOA
                                                        12.500,00</span>
                                                @elseif(Auth::user()->level == 2)
                                                    {{-- N1 --}}
                                                    <span class="option-price fw-bold text-success" id="1ano">AOA
                                                        12.500,00</span>
                                                @endif
                                                <div class="option-description">Renovar licença por 365 dias</div>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @if (Auth::user()->level == 3 || Auth::user()->level == 4)
                                <div class="mt-3">
                                    <div class="mb-3">
                                        <label for="customDays" class="form-label">Ou defina um número personalizado de
                                            dias:</label>
                                        <input type="number" class="form-control" id="customDays" name="dias_custom" min="1"
                                            max="730" placeholder="Número de dias">
                                        <div class="form-text">Digite um valor entre 1 e 730 dias (2 anos)</div>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <div class="mb-4">
                            <h5>Resumo da Renovação</h5>
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Data Atual:</span>
                                        <span>{{ date('d/m/Y') }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Período de Renovação:</span>
                                        <span id="periodoResumo">30 dias</span>
                                    </div>
                                    <hr>
                                    <div class="d-flex justify-content-between">
                                        <span><strong>Nova Data de Expiração:</strong></span>
                                        <span><strong id="dataExpiracaoResumo">
                                                @php
$novaData = (new DateTime())->modify('+30 days');
echo $novaData->format('d/m/Y');
                                                @endphp
                                            </strong></span>
                                    </div>
                                    <div class="alert alert-info mt-3 mb-0">
                                        <i class="fas fa-info-circle me-2"></i> Ao renovar, a licença será reativada com novas
                                        chaves e contagem iniciada a partir de hoje.
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="{{ route('licencas.show', $licenca->id) }}" class="btn btn-secondary">Cancelar</a>
                            <button type="submit" class="btn btn-success">Confirmar Renovação</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
@endsection

@section('scripts')
    <script>
        // Função para selecionar período
        function selectPeriod(element, dias) {
            // Remover classe selected de todas as opções
            document.querySelectorAll('.option-card').forEach(card => {
                card.classList.remove('selected');
            });

            // Adicionar classe selected ao elemento clicado
            element.classList.add('selected');

            // Selecionar o radio button correspondente
            document.getElementById('period' + dias).checked = true;

            // Limpar o campo de dias personalizado
            if (document.getElementById('customDays'))
                document.getElementById('customDays').value = '';

            // Atualizar o resumo
            updateSummary(dias);
        }

        // Função para atualizar o resumo com base nos dias selecionados
        function updateSummary(dias) {
            document.getElementById('periodoResumo').textContent = dias + ' dias';

            // Calcular nova data de expiração
            const dataAtual = new Date();
            dataAtual.setDate(dataAtual.getDate() + parseInt(dias));

            // Formatar a data para exibição
            const dia = String(dataAtual.getDate()).padStart(2, '0');
            const mes = String(dataAtual.getMonth() + 1).padStart(2, '0');
            const ano = dataAtual.getFullYear();

            document.getElementById('dataExpiracaoResumo').textContent = `${dia}/${mes}/${ano}`;
        }

        // Detectar mudanças no campo de dias personalizado
        document.addEventListener('DOMContentLoaded', function () {
            const customDaysInput = document.getElementById('customDays');
            customDaysInput?.addEventListener('input', function () {
                if (this.value) {
                    // Remover seleção dos cartões de opção
                    document.querySelectorAll('.option-card').forEach(card => {
                        card.classList.remove('selected');
                    });

                    // Desmarcar todos os radio buttons
                    document.querySelectorAll('input[name="dias"]').forEach(radio => {
                        radio.checked = false;
                    });

                    // Atualizar o resumo com o valor personalizado
                    updateSummary(this.value);
                }
            });

            // Lidar com o envio do formulário
            const form = document.querySelector('form');
            form.addEventListener('submit', function (e) {
                e.preventDefault();

                // Verificar se dias personalizados foram inseridos
                const customDays = customDaysInput.value;
                if (customDays) {
                    // Usar dias personalizados em vez dos pré-definidos
                    const hiddenInput = document.createElement('input');
                    hiddenInput.type = 'hidden';
                    hiddenInput.name = 'dias';
                    hiddenInput.value = customDays;
                    form.appendChild(hiddenInput);
                }

                // Enviar o formulário
                this.submit();
            });
        });


        // Função para selecionar preços:
        function selectPrice(sessao, type, level) {
            let price = {}
            if(level == 1) {
                //N2 
                price = {
                'Web': {
                    1: 12500,
                    3: 14500,
                    5: 16500,
                    8: 18500,
                    "ilimitado": 20500
                },
                'Desktop': {
                    1: 12500,
                    3: 14500,
                    5: 16500,
                    8: 18500,
                    "ilimitado": 20500
                }
            };
            } else if(level == 2) {
                //N1
                price = {
                'Web': {
                    1: 12500,
                    3: 14500,
                    5: 16500,
                    8: 18500,
                    "ilimitado": 20500
                },
                'Desktop': {
                    1: 12500,
                    3: 14500,
                    5: 16500,
                    8: 18500,
                    "ilimitado": 20500
                }
            };
            } 
            console.log(sessao, type, level)
            // Atualiza preços com base no tipo
            if (price[type][sessao.value]) {
                document.getElementById('mes6').innerText = "AOA " + ((price[type][sessao.value]) / 2)
                    .toLocaleString() + ",00";
                document.getElementById('1ano').innerText = "AOA " + ((price[type][sessao.value]))
                    .toLocaleString() + ",00";
            }
        }
    </script>
@endsection