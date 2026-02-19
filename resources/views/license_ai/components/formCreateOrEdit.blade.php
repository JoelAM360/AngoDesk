@if ($action == 'create')
    <form action="{{ route('license-ai.store') }}" method="POST">
    @elseif ($action == 'extend')
        <form action="{{ route('license-ai.extend', $license->id) }}" method="POST">
            @method('PUT')
        @else
            <form action="{{ route('license-ai.renew', $license->id) }}" method="POST">
                @method('PUT')
@endif
@csrf

<div class="row">
    <!-- Step 1: Selecionar Cliente -->
    <div class="col-md-12">
        <h5 class="section-title"><i class="fas fa-user me-2"></i> 1. Selecionar Cliente</h5>
        <div class="row">
            <div class="col-md-12">
                {{-- Acessar os dados da licença vinda da session --}} @php
                    $licencaAng = request('licencaAng');
                @endphp <div class="form-group">
                    <label for="empresa_id" class="form-label">Selecione um cliente existente:</label>
                    @if (isset($license) && $license->id_empresa)
                        <input type="hidden" name="id_empresa" value="{{ $license->id_empresa }}">
                        <input type="hidden" name="nif" value="{{ $license->nif }}">

                        <input type="text" class="form-control" value="{{ $license->nome }} ({{ $license->nif }})"
                            disabled>
                    @else
                        <select class="selectpicker form-control" data-style="bg-none" data-live-search="true"
                            id="empresa_id" name="empresa_id">
                            <option value="">-- Selecione um cliente --</option>
                            @foreach ($empresas as $empresa)
                                <option value="{{ $empresa->id . '#' . $empresa->nif }}"
                                    @if ($licencaAng && $licencaAng == $empresa->nif) selected @endif>
                                    {{ $empresa->nome }} ({{ $empresa->nif }})
                                </option>
                            @endforeach
                        </select>
                        <input type="hidden" name="nif" id="nif" value="">
                        <input type="hidden" name="id_empresa" id="id_empresa" value="">

                    @endif

                </div>

            </div>
        </div>
    </div>

    <div class="row mb-4">
        <!-- Step 2: Configurar Licença -->
        <div class="col-md-12">
            <h5 class="section-title"><i class="fas fa-cogs me-2"></i> 2. Configurar Licença</h5>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="tipo_licenca" class="form-label">Tipo de Licença:</label>
                        <select class="form-select" id="tipo_licenca" onchange="changePrice({{ Auth::user()->level }})"
                            {{ $empresas ? null : 'disabled' }} name="tipo_licenca" required>
                            <option value="web"
                                {{ isset($license) && $license->tipo_licenca == 'web' ? 'selected' : '' }}>Web
                            </option>
                            <option value="desktop"
                                {{ isset($license) && $license->tipo_licenca == 'desktop' ? 'selected' : '' }}>Desktop
                            </option>
                            <option value="mobile" disabled>Mobile</option>
                        </select>
                        <input type="hidden" name="tipo_licenca1" value="{{ $license->tipo_licenca ?? 'desktop' }}">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="dispositivos_permitidos" class="form-label">Dispositivos Permitidos:</label>
                        <select class="form-select" id="dispositivos_permitidos" name="dispositivos_permitidos"
                            required>
                            <option value="1">1 User + 1 Sessão</option>
                            <option value="3">3 User + 3 Sessão</option>
                            <option value="5">5 User + 5 Sessão</option>
                            <option value="8">8 User + 8 Sessão</option>
                            <option value="ilimitado">Ilimitado</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Step 3: Selecionar Período -->
    <div class="mb-4">
        <h5 class="section-title"><i class="fas fa-calendar-alt me-2"></i> 3. Selecionar Período</h5>

        <div class="row">
            @if (Auth::user()->level == 3 || Auth::user()->level == 4)
                <div class="col-md-6">
                    <div class="option-card selected" onclick="selectPeriod(this, '30')">
                        <div class="d-flex align-items-center">
                            <input class="form-check-input me-3" type="radio" name="dias" value="30"
                                id="period30" checked>
                            <label class="form-check-label w-100" for="period30">
                                <div class="option-title">1 Mês</div>
                                <div class="option-description">Licença válida por 30 dias</div>
                            </label>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="option-card" onclick="selectPeriod(this, '90')">
                        <div class="d-flex align-items-center">
                            <input class="form-check-input me-3" type="radio" name="dias" value="90"
                                id="period90">
                            <label class="form-check-label w-100" for="period90">
                                <div class="option-title">3 Meses</div>
                                <div class="option-description">Licença válida por 90 dias</div>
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
                                <span class="option-price fw-bold text-success" id="mes6">AOA 3.500,00</span>
                            @elseif(Auth::user()->level == 2)
                                {{-- N1 --}}
                                <span class="option-price fw-bold text-success" id="mes6">AOA 5.000,00</span>
                            @endif
                            <div class="option-description">Licença válida por 180 dias</div>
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
                                <span class="option-price fw-bold text-success" id="1ano">AOA 7.000,00</span>
                            @elseif(Auth::user()->level == 2)
                                {{-- N1 --}}
                                <span class="option-price fw-bold text-success" id="1ano">AOA 10.000,00</span>
                            @endif
                            <div class="option-description">Licença válida por 365 dias</div>
                        </label>
                    </div>
                </div>
            </div>
        </div>
        @if (Auth::user()->level == 3 || Auth::user()->level == 4)
            <div class="mt-3">
                <div class="form-group">
                    <label for="">Pernolizar de Dias:</label>
                    <input type="checkbox" class="form-check" id="personalizarDias">
                </div>
                <div class="form-group">
                    <label for="customDays" class="form-label">Ou defina um número personalizado de
                        dias:</label>
                    <input type="number" disabled class="form-control" id="customDays" name="dias_custom"
                        min="1" max="730" placeholder="Número de dias">
                    <div class="form-text">Digite um valor entre 1 e 730 dias (2 anos)</div>
                </div>
            </div>
        @endif

        <div class="mt-4">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="withWhatsApp" name="with_whatsapp"
                    onclick="selectPriceWhatsApp(this, {{ Auth::user()->level }})">
                <label class="form-check-label" for="withWhatsApp">
                    Com acesso ao WhataApp (poderá usar o serviço de IA via WhatsApp)
                </label>
            </div>
        </div>
    </div>

    <!-- Resumo e Confirmação -->
    @component('license_ai.components.containerCardDays')
    @endcomponent

    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
        <a href="{{ route('license-ai.index') }}" class="btn btn-secondary">Cancelar</a>
        <button type="submit" class="btn btn-success">{{ $action == 'extend' ? 'Confirmar Extensão de' : 'Emitir' }}
            Licença</button>
    </div>
    </form>
