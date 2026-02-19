<!-- Resumo e Confirmação -->
<div class="mb-4">
    <h5 class="section-title"><i class="fas fa-check-circle me-2"></i> 4. Resumo e Confirmação</h5>

    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between mb-2">
                <span>Data de Emissão:</span>
                <span>{{ date('d/m/Y') }}</span>
            </div>
            <div class="d-flex justify-content-between mb-2">
                <span>Período:</span>
                <span id="periodoResumo">30 dias</span>
            </div>
            <div class="d-flex justify-content-between mb-2">
                <span>Data de Expiração:</span>
                <span id="dataExpiracaoResumo">
                    @php
                        $dataExpiracao = (new DateTime())->modify('+30 days');
                        echo $dataExpiracao->format('d/m/Y');
                    @endphp
                </span>
            </div>
            <hr>
            <div class="d-flex justify-content-between">
                <span><strong>Status Inicial:</strong></span>
                <span><strong>Activo</strong></span>
            </div>
        </div>
    </div>
</div>