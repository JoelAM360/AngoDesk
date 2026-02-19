@php
// Determinar o status da licença baseado no campo 'status' ou calculando com as datas
$dataAtual = new DateTime();
$dataExpiracao = new DateTime($license->expiration_date);
$diasRestantes = $dataAtual->diff($dataExpiracao)->days;
// Verificar se está expirada
$isExpirada = $dataAtual > $dataExpiracao || $license->estado == 'expirado';

// Verificar se está bloqueada (supondo que tenha um campo status)
$isBloqueada = $license->estado == 'bloqueado' ? true : false;

// Status para exibição
$statusClass = $isExpirada ? 'expired' : ($isBloqueada ? 'blocked' : 'active');
$statusText = $isExpirada ? 'Expirado' : ($isBloqueada ? 'Bloqueado' : 'Activo');

// Tempo restante para exibição
$tempoRestante = $isExpirada ? '0' : $diasRestantes;
@endphp

<div class="col-md-6 mb-4 license-item {{ $statusClass }}">
    <div class="license-card {{ $statusClass }}">
        <div class="d-flex justify-content-between mb-2">
            <h6 class="mb-0">Tempo Restante: {{ $tempoRestante }} dias</h6>
            <div class="d-flex align-items-center">
                <span class="status-indicator {{ $statusClass }}"></span>
                <span class="status-text {{ $statusClass }}">{{ $statusText }}</span>
            </div>
        </div>
        <div class="text-small">
            <p class="mb-1"><strong>ID da Licença:</strong> {{ $license->id }}</p>
            <p class="mb-1"><strong>Nome da Empresa:</strong> {{ $license->nome }}</p>
            <p class="mb-1"><strong>NIF do cliente:</strong> {{ $license->nif }}</p>
            <p class="mb-1"><strong>Com WhatsApp:</strong> <span
                    class="badge bg-{{ $license->with_whatsapp ? 'primary' : 'danger' }}">{{ $license->with_whatsapp ? 'Sim' : 'Não' }}</span>
            </p>
            <p class="mb-1"><strong>Data de Emissão:</strong> {{ $license->created_at }}</p>
            <p class="mb-1"><strong>Data de Expiração:</strong> {{ $license->expiration_date }}</p>
            <p class="mb-1"><strong>Data de Atualização:</strong> {{ $license->updated_at }}</p>
        </div>

        <div class="mt-3">
            <a href="#" class="btn btn-sm btn-primary"><i class="fas fa-eye me-1"></i> Ver</a>
            @if (!$isExpirada)
                @if ($isBloqueada)
                    <a href="{{ route('license-ai.toggle-status', $license->id) }}" class="btn btn-sm btn-success">
                        <i class="fas fa-unlock me-1"></i> Desbloquear
                    </a>
                @else
                    <a href="{{ route('license-ai.toggle-status', $license->id) }}" class="btn btn-sm btn-warning">
                        <i class="fas fa-ban me-1"></i> Bloquear
                    </a>
                @endif

                <a href="{{ route('license-ai.viewExtend', $license->id) }}" class="btn btn-sm btn-info">
                    <i class="fas fa-calendar-plus me-1"></i> Estender
                </a>
                @if($license->with_whatsapp)
                    <a href="" class="btn btn-success btn-sm" data-bs-toggle="modal"
                        data-bs-target="#whatsappModal{{ $license->id }}">
                        <i class="fas fa-sync me-2"></i> Definir Contacto
                    </a>
                    <!-- Modal de Alteração de WhatsApp -->
                    <div class="modal fade" id="whatsappModal{{ $license->id }}" tabindex="-1"
                        aria-labelledby="statusModalLabel{{ $license->id }}" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="statusModalLabel{{ $license->id }}">
                                        Definir contacto para o WhatsApp
                                    </h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Fechar"></button>
                                </div>
                                <form action="{{ route('users.whatsapp', ['id_empresa' => $license->id_empresa]) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <div class="modal-body">
                                        <div>
                                            <label for="whatsapp_number" class="form-label">Nome Completo</label>
                                            <input type="text" class="form-control @error('whatsapp_number') is-invalid @enderror" id="whatsapp_number"
                                                name="whatsapp_number" value="{{ old('whatsapp_number') }}" required>
                                            @error('whatsapp_number')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @else
                                                <div class="invalid-feedback">Por favor, insira o contacto do WhatsApp.</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">Cancelar</button>
                                        <button type="submit" class="btn btn-success">
                                            Salvar
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                @endif
            @else
                <a href="{{ route('license-ai.renew', $license->id) }}" class="btn btn-success btn-sm">
                    <i class="fas fa-sync me-2"></i> Renovar Licença
                </a>
            @endif
        </div>
    </div>
</div>
