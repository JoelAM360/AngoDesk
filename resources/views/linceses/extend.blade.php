@extends('layouts.layout')

@section('title', 'Estender Licença')

@section('page-title', 'Estender Licença #' . $licenca->id)

@section('content')
                            <style>
                                .extend-license-card {
                                    background-color: #fff;
                                    border-radius: 10px;
                                    padding: 25px;
                                    margin-bottom: 20px;
                                    box-shadow: var(--box-shadow);
                                    border-left: 4px solid #0d6efd;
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

                                .days-counter {
                                    font-size: 1.1rem;
                                    font-weight: 600;
                                    margin-bottom: 20px;
                                    color: #0d6efd;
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
                                    border-color: #0d6efd;
                                    background-color: rgba(13, 110, 253, 0.05);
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
                                    color: #0d6efd;
                                    font-size: 1.1rem;
                                    margin-top: 5px;
                                }
                            </style>

                            @php
    // Calcular informações de data
    $dataAtual = new DateTime();
    $dataRenovacao = new DateTime($licenca->data_renovacao);
    $diasRestantes = $dataAtual->diff($dataRenovacao)->days;

    // Verificar se a data atual já passou da data de renovação
    $isExpirada = $dataAtual > $dataRenovacao;
    if ($isExpirada)
    {
        $diasRestantes = 0;
    }
                            @endphp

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
                                    <div class="extend-license-card">
                                        <h4 class="mb-4">Informações da Licença</h4>

                                        <div class="days-counter">
                                            <i class="fas fa-calendar-day me-2"></i>
                                            {{ $diasRestantes }} dias restantes
                                        </div>

                                        <div class="info-item">
                                            <span class="label">ID da Licença:</span>
                                            <span class="value">{{ $licenca->id }}</span>
                                        </div>
                                        <div class="info-item">
                                            <span class="label">Cliente:</span>
                                            <span class="value">{{ $licenca->company->nome ?? ($companyLegend->nome ?? 'N/A') }}</span>
                                        </div>
                                        <div class="info-item">
                                            <span class="label">Proprietário:</span>
                                            <span class="value">{{ $licenca->company->nome_proprietario ?? 'N/A' }}</span>
                                        </div>
                                        <div class="info-item">
                                            <span class="label">Módulo:</span>
                                            <span class="value">{{ $licenca->modulo }}</span>
                                        </div>
                                        <div class="info-item">
                                            <span class="label">Tipo:</span>
                                            <span class="value">{{ $licenca->tipo_licenca }}</span>
                                        </div>
                                        <div class="info-item">
                                            <span class="label">Status:</span>
                                            <span class="value">{{ $licenca->estado }}</span>
                                        </div>

                                        <hr class="my-3">

                                        <div class="date-info">
                                            <h6 class="mb-3">Datas Importantes</h6>
                                            <div class="row">
                                                <div class="col-6">
                                                    <div class="date-card">
                                                        <div class="date-label">Data de Ativação</div>
                                                        <div class="date-value">{{ date('d/m/Y', strtotime($licenca->data_activacao)) }}</div>
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <div class="date-card">
                                                        <div class="date-label">Data de Expiração</div>
                                                        <div class="date-value">{{ date('d/m/Y', strtotime($licenca->data_renovacao)) }}</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-8">
                                    <div class="extend-license-card">
                                        <h4 class="mb-4">Estender Período da Licença</h4>

                                        <form action="{{ route('licencas.process-extend', $licenca->id) }}" method="POST">
                                            @csrf

                                            <div class="mb-4">
                                                <h5>Selecione o Período de Extensão</h5>
                                                <p class="text-muted">Escolha por quanto tempo deseja estender esta licença</p>

                                                <div class="row">
                                                    @if (Auth::user()->level == 2)
                                                        {{-- N1 equivale a 2. E N2 equivale a 1. Foi um pequeno erro e
                                                            tive preguiça de ajustar! --}}
                                                        <div class="col-md-12 mb-3">
                                                            <div class="form-group">
                                                                <label for="dispositivos_permitidos" class="form-label">Dispositivos
                                                                    Permitidos:</label>
                                                                <select class="form-select" id="dispositivos_permitidos"
                                                                    name="dispositivos_permitidos"  onchange="selectPrice(this, '{{ $licenca->tipo_licenca }}', {{ Auth::user()->level }})" required>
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
                                                                    <input class="form-check-input me-3" type="radio" name="dias"
                                                                        value="30" id="option30">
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
                                                                    <input class="form-check-input me-3" type="radio" name="dias"
                                                                        value="90" id="option90">
                                                                    <label class="form-check-label w-100" for="option90">
                                                                        <div class="option-title">3 Meses</div>
                                                                        <div class="option-description">Estender a licença por 90 dias</div>
                                                                    </label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endif
                                                    <div class="col-md-6">
                                                        <div class="option-card" onclick="selectOption(this, '180')">
                                                            <div class="d-flex align-items-center">
                                                                <input class="form-check-input me-3" type="radio" name="dias"
                                                                    value="180" id="option180">
                                                                <label class="form-check-label w-100" for="option180">
                                                                    <div class="option-title">6 Meses</div>
                                                                    @if (Auth::user()->level == 1)
                                                                        {{-- N2 --}}
                                                                        <span class="option-price fw-bold text-primary" id="mes6">AOA
                                                                            19.999,00</span>
                                                                    @elseif(Auth::user()->level == 2)
                                                                        {{-- N1 --}}
                                                                        <span class="option-price fw-bold text-primary" id="mes6">AOA
                                                                            6.250,00</span>
                                                                    @endif
                                                                    <div class="option-description">Estender a licença por 180 dias</div>
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="option-card" onclick="selectOption(this, '365')">
                                                            <div class="d-flex align-items-center">
                                                                <input class="form-check-input me-3" type="radio" name="dias"
                                                                    value="365" id="option365">
                                                                <label class="form-check-label w-100" for="option365">
                                                                    <div class="option-title">1 Ano</div>
                                                                    @if (Auth::user()->level == 1)
                                                                        {{-- N2 --}}
                                                                        <span class="option-price fw-bold text-primary" id="1ano">AOA
                                                                            19.999,00</span>
                                                                    @elseif(Auth::user()->level == 2)
                                                                        {{-- N1 --}}
                                                                        <span class="option-price fw-bold text-primary" id="1ano">AOA
                                                                            12.500,00</span>
                                                                    @endif
                                                                    <div class="option-description">Estender a licença por 365 dias</div>
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                @if (Auth::user()->level == 3 || Auth::user()->level == 4)
                                                    <div class="mt-4">
                                                        <div class="mb-3">
                                                            <label for="customDays" class="form-label">Ou defina um número personalizado de
                                                                dias:</label>
                                                            <input type="number" class="form-control" id="customDays" name="dias_custom"
                                                                min="1" max="730" placeholder="Número de dias">
                                                            <div class="form-text">Digite um valor entre 1 e 730 dias (2 anos)</div>
                                                        </div>

                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox" id="resetDays" name="resetDays"
                                                                onclick="selectOption(this)">
                                                            <label class="form-check-label" for="resetDays">
                                                                Reiniciar contagem (começar a contar a partir de hoje, desconsiderando dias
                                                                restantes)
                                                            </label>
                                                        </div>
                                                    </div>
                                            </div>
                                            @endif

                                            <div class="mb-4">
                                                <h5>Resumo da Extensão</h5>
                                                <div class="card">
                                                    <div class="card-body">
                                                        <div class="d-flex justify-content-between mb-2">
                                                            <span>Data Atual:</span>
                                                            <span>{{ date('d/m/Y') }}</span>
                                                        </div>
                                                        <div class="d-flex justify-content-between mb-2">
                                                            <span>Data Atual de Expiração:</span>
                                                            <span>{{ date('d/m/Y', strtotime($licenca->data_renovacao)) }}</span>
                                                        </div>
                                                        <div class="d-flex justify-content-between mb-2">
                                                            <span>Dias adicionados:</span>
                                                            <span id="diasAdicionados">30</span>
                                                        </div>
                                                        <hr>
                                                        <div class="d-flex justify-content-between">
                                                            <span><strong>Nova Data de Expiração:</strong></span>
                                                            <span><strong id="novaDataExpiracao">
                                                                    @php
    $novaData = clone $dataRenovacao;
    $novaData->modify('+30 days');
    echo $novaData->format('d/m/Y');
                                                                    @endphp
                                                                </strong></span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                                <a href="{{ route('licencas.show', $licenca->id) }}" class="btn btn-secondary">Cancelar</a>
                                                <button type="submit" class="btn btn-primary">Confirmar Extensão</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
@endsection

@section('scripts')
    <script>
        // Função para selecionar opção de extensão
        function selectOption(element, dias) {
            // Se o elemento for o checkbox de reiniciar contagem
            if (element.id === 'resetDays') {
                // Não precisa alterar a seleção de dias, apenas atualizar o resumo
                updateSummary(getSelectedDays(), element.checked);
                return;
            }

            // Remove classe selected de todas as opções
            document.querySelectorAll('.option-card').forEach(card => {
                card.classList.remove('selected');
            });

            // Se foi passado dias (opção pré-definida)
            if (dias) {
                // Adiciona classe selected ao elemento clicado (card pai)
                element.classList.add('selected');

                // Seleciona o radio button correspondente
                document.getElementById('option' + dias).checked = true;

                // Limpa o campo de dias personalizado
                if (document.getElementById('customDays'))
                    document.getElementById('customDays').value = '';
            }

            // Verifica se devemos resetar a contagem
            const resetDays = document.getElementById('resetDays')?.checked || false;

            // Atualiza o resumo
            updateSummary(getSelectedDays(), resetDays);
        }

        // Função para obter o número de dias selecionado atualmente
        function getSelectedDays() {
            // Verifica primeiro se há um valor personalizado
            const customDays = document.getElementById('customDays')?.value;
            if (customDays && customDays > 0) {
                return parseInt(customDays);
            }

            // Caso contrário, procura pela opção de radio selecionada
            const selectedRadio = document.querySelector('input[name="dias"]:checked');
            if (selectedRadio) {
                return parseInt(selectedRadio.value);
            }

            // Valor padrão
            return 30;
        }

        // Função para atualizar o resumo com base nos dias selecionados
        function updateSummary(dias, resetDays = false) {
            document.getElementById('diasAdicionados').textContent = dias;

            // Calcula nova data de expiração
            let novaData;

            if (resetDays) {
                // Se resetar, começa a contar a partir de hoje
                novaData = new Date();
            } else {
                // Senão, adiciona dias à data de expiração atual
                novaData = new Date('{{ $licenca->data_renovacao }}');
            }

            // Adiciona os dias selecionados
            novaData.setDate(novaData.getDate() + parseInt(dias));

            // Formata a data para exibição
            const dia = String(novaData.getDate()).padStart(2, '0');
            const mes = String(novaData.getMonth() + 1).padStart(2, '0');
            const ano = novaData.getFullYear();

            document.getElementById('novaDataExpiracao').textContent = `${dia}/${mes}/${ano}`;
        }

        // Eventos para o campo de dias personalizado e outras interações
        document.addEventListener('DOMContentLoaded', function() {
            // Seleciona a opção de 30 dias por padrão
            document.querySelector('.option-card').classList.add('selected');
            if (document.getElementById('option30'))
                document.getElementById('option30').checked = true;

            // Evento para o campo de dias personalizado
            const customDaysInput = document.getElementById('customDays');
            customDaysInput?.addEventListener('input', function() {
                if (this.value && this.value > 0) {
                    // Desmarca todas as opções de radio
                    document.querySelectorAll('input[name="dias"]').forEach(radio => {
                        radio.checked = false;
                    });

                    // Remove a seleção visual
                    document.querySelectorAll('.option-card').forEach(card => {
                        card.classList.remove('selected');
                    });

                    // Atualiza o resumo
                    updateSummary(parseInt(this.value), document.getElementById('resetDays')?.checked ||
                        false);
                } else {
                    // Se o campo for limpo, voltar para a opção padrão
                    document.querySelector('.option-card').classList.add('selected');
                    if (document.getElementById('option30'))
                        document.getElementById('option30').checked = true;

                    updateSummary(30, document.getElementById('resetDays')?.checked || false);
                }
            });

            // Evento para o checkbox de resetar contagem
            if (document.getElementById('resetDays'))
                document.getElementById('resetDays').addEventListener('change', function() {
                    updateSummary(getSelectedDays(), this.checked);
                });

            // Evento de submissão do formulário
            document.querySelector('form').addEventListener('submit', function(e) {
                // Verifica se alguma opção foi selecionada
                const dias = getSelectedDays();

                if (!dias || dias <= 0) {
                    e.preventDefault();
                    alert('Por favor, selecione um período de extensão válido.');
                    return false;
                }

                // Se houver um valor personalizado, desabilitar as opções de radio
                const customDays = document.getElementById('customDays')?.value;
                if (customDays && customDays > 0) {
                    document.querySelectorAll('input[name="dias"]').forEach(radio => {
                        radio.disabled = true;
                    });
                }

                return true;
            });
        });

        // Função para selecionar preços:
        function selectPrice(sessao, type, level) {
                let price = {}
                if (level == 1) {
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
                } else if (level == 2) {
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
