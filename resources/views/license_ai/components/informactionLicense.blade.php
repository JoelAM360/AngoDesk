@php
// Calcular informações de data
$dataAtual = new DateTime();
$dataRenovacao = new DateTime($license->expiration_date);
$diasRestantes = $dataAtual->diff($dataRenovacao)->days;

// Verificar se a data atual já passou da data de renovação
$isExpirada = $dataAtual > $dataRenovacao;
if ($isExpirada)
{
    $diasRestantes = 0;
}
@endphp

<div class="col-md-4">
    <div class={{ $action !== 'renew' ? "extend-license-card" : "renew-license-card"}} >

        @if ($action === 'extend')
            <h4 class="mb-4">Informações da Licença - Extensão</h4>
        @else
            <h4 class="mb-4">Informações da Licença - Renovação</h4>
            <div class="mb-3 text-center">
                <span class="expired-badge">
                    <i class="fas fa-exclamation-circle me-2"></i> Licença Expirada
                </span>
            </div>
        @endif

        <div class="days-counter">
            <i class="fas fa-calendar-day me-2"></i>
            {{ $diasRestantes ?? '0' }} dias restantes
        </div>

        <div class="info-item">
            <span class="label">ID da Licença:</span>
            <span class="value">{{ $license->id }}</span>
        </div>
        <div class="info-item">
            <span class="label">Cliente/Empresa:</span>
            <span class="value">{{ $license->nome }}</span>
        </div>

        <div class="info-item">
            <span class="label">NIF:</span>
            <span class="value">{{ $license->nif }}</span>
        </div>
        <div class="info-item">
            <span class="label">Status:</span>
            <span class="value">{{ $license->is_active ? 'Activo' : 'Desactivado' }}</span>
        </div>

        <hr class="my-3">

        <div class="date-info">
            <h6 class="mb-3">Datas Importantes</h6>
            <div class="row">
                <div class="col-6">
                    <div class="date-card">
                        <div class="date-label">Data de Ativação</div>
                        <div class="date-value">{{ date('d/m/Y', strtotime($license->created_at)) }}</div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="date-card">
                        <div class="date-label">Data de Expiração</div>
                        <div class="date-value">{{ date('d/m/Y', strtotime($license->expiration_date)) }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>