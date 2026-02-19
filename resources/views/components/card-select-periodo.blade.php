<h5 class="section-title"><i class="fas fa-calendar-alt me-2"></i> 3. Selecionar Período</h5>

<div class="row">
    @if (Auth::user()->level == 3 || Auth::user()->level == 4)
        <div class="col-md-6">
            <div class="option-card selected" onclick="selectPeriod(this, '30')">
                <div class="d-flex align-items-center">
                    <input class="form-check-input me-3" type="radio" name="dias" value="30" id="period30" checked>
                    <label class="form-check-label w-100" for="period30">
                        <div class="option-title d-flex justify-content-between">
                            <span>1 Mês</span>
                        </div>
                        <div class="option-description">Licença válida por 30 dias</div>
                    </label>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="option-card" onclick="selectPeriod(this, '90')">
                <div class="d-flex align-items-center">
                    <input class="form-check-input me-3" type="radio" name="dias" value="90" id="period90">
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
                <input class="form-check-input me-3" type="radio" name="dias" value="180" id="period180">
                <label class="form-check-label w-100" for="period180">
                    <div class="option-title">6 Meses</div>
                    @if (Auth::user()->level == 1) {{-- N2 --}}
                        <span class="option-price fw-bold text-success" id="mes6">AOA 4.250,00</span>
                    @elseif(Auth::user()->level == 2) {{-- N1 --}}
                        <span class="option-price fw-bold text-success" id="mes6">AOA 6.250,00</span>
                    @endif
                    <div class="option-description">Licença válida por 180 dias</div>
                </label>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="option-card" onclick="selectPeriod(this, '365')">
            <div class="d-flex align-items-center">
                <input class="form-check-input me-3" type="radio" name="dias" value="365" id="period365">
                <label class="form-check-label w-100" for="period365">
                    <div class="option-title">1 Ano</div>
                    @if (Auth::user()->level == 1) {{-- N2 --}}
                        <span class="option-price fw-bold text-success" id="1ano">AOA 9.500,00</span>
                    @elseif(Auth::user()->level == 2) {{-- N1 --}}
                        <span class="option-price fw-bold text-success" id="1ano">AOA 12.500,00</span>
                    @endif
                    <div class="option-description">Licença válida por 365 dias</div>
                </label>
            </div>
        </div>
    </div>
    
    <div class="col-md-12">
        <div class="option-card" onclick="selectPeriod(this, '730')">
            <div class="d-flex align-items-center">
                <input class="form-check-input me-3" type="radio" name="dias" value="730" id="period730">
                <label class="form-check-label w-100" for="period730">
                    <div class="option-title">2 Anos</div>
                    @if (Auth::user()->level == 1)
                        {{-- N2 --}}
                        <span class="option-price fw-bold text-success" id="2ano">AOA 14.250,00</span>
                    @elseif(Auth::user()->level == 2)
                        {{-- N1 --}}
                        <span class="option-price fw-bold text-success" id="2ano">AOA 18.750,00</span>
                    @endif
                    <div class="option-description">Licença válida por 730 dias</div>
                </label>
            </div>
        </div>
    </div>
    
        <input type="number" class="d-none" name="dias" id="dias" value="10" disabled>
</div>
@if (Auth::user()->level == 3 || Auth::user()->level == 4)
    <div class="mt-3">
        <div class="form-group">
            <label for="customDays" class="form-label">Ou defina um número personalizado de
                dias:</label>
            <input type="number" class="form-control" id="customDays" name="dias_custom" min="1" max="730"
                placeholder="Número de dias">
            <div class="form-text">Digite um valor entre 1 e 730 dias (2 anos)</div>
        </div>
    </div>
@endif
