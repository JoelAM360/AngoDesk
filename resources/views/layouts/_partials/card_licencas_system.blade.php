@forelse($licencas as $licenca)
    @php
    // Determinar o status da licença baseado no campo 'status' ou calculando com as datas
    $dataAtual = new DateTime();
    $dataExpiracao = new DateTime($licenca->data_renovacao);
    $diasRestantes = $dataAtual->diff($dataExpiracao)->days;

    // Verificar se está expirada
    $isExpirada = $dataAtual > $dataExpiracao || $licenca->estado == 'Expirada';

    // Verificar se está bloqueada (supondo que tenha um campo status)
    $isBloqueada = $licenca->estado == 'Bloqueado' ? true : false;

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
                <p class="mb-1"><strong>ID da Licença:</strong> {{ $licenca->id }}</p>
                <p class="mb-1">
                    <strong>Tipo de Licença:</strong>
                    @if($licenca->tipo_licenca === 'Desktop')
                        <span class="badge bg-primary">Desktop</span>
                    @elseif($licenca->tipo_licenca === 'Web')
                        <span class="badge bg-success">Web</span>
                    @else
                        <span class="badge bg-secondary">{{ $licenca->tipo_licenca }}</span>
                    @endif
                </p>
                <p class="mb-1"><strong>Nome da Empresa:</strong> {{ $licenca->company->nome }}</p>
                <p class="mb-1"><strong>Nome do Proprietário:</strong> {{ $licenca->company->nome_proprietario }}
                </p>
                <p class="mb-1"><strong>Tipo de Negócio:</strong> {{ $licenca->company->tipo_de_negocio }}</p>
                <p class="mb-1"><strong>NIF do cliente:</strong> {{ $licenca->company->nif }}</p>
                <p class="mb-1"><strong>E-mail:</strong> {{ $licenca->company->email ?? 'N/A' }}</p>
                <p class="mb-1"><strong>Telefone da Empresa:</strong> {{ $licenca->company->contacto ?? 'N/A' }}</p>
                <p class="mb-1"><strong>Telefone do
                        Proprietário:</strong>{{ $licenca->company->numero_proprietario ?? 'N/A' }}</p>
                <p class="mb-1"><strong>Código:</strong> {{ $licenca->cod_empresa }}</p>
                <p class="mb-1"><strong>Província:</strong> {{ $licenca->company->provincia ?? 'N/A' }}</p>
                <p class="mb-1"><strong>Módulo:</strong> {{ $licenca->modulo }}</p>
                <p class="mb-1"><strong>Data de Emissão:</strong>
                    {{ date('d-m-Y H:i:s', strtotime($licenca->data_activacao)) }}</p>
                <p class="mb-1"><strong>Data de Expiração:</strong>
                    {{ date('d-m-Y H:i:s', strtotime($licenca->data_renovacao)) }}</p>
                <p class="mb-1"><strong>Data de Atualização:</strong>
                    {{ date('d-m-Y H:i:s', strtotime($licenca->updated_at)) }}</p>
                <p class="mb-1"><strong>Dispositivo:</strong> {{ $licenca->PC_nome }}</p>
                <p class="mb-1"><strong>Sistema:</strong> {{ $licenca->sistema_operativo }}</p>

                <p class="mb-1"><strong>Parceiro:</strong> {{ $licenca->partner->company_name ?? 'Sem Parceiro' }}
                </p>
            </div>

            <div class="mt-3">
                <a href="{{ route('licencas.show', $licenca->id) }}" class="btn btn-sm btn-primary">
                    <i class="fas fa-eye me-1"></i> Ver
                </a>

                @if (!$isExpirada)
                    @if ($isBloqueada)
                        <a href="{{ route('licencas.toggle-status', $licenca->id) }}" class="btn btn-sm btn-success">
                            <i class="fas fa-unlock me-1"></i> Desbloquear
                        </a>
                    @else
                        <a href="{{ route('licencas.toggle-status', $licenca->id) }}" class="btn btn-sm btn-warning">
                            <i class="fas fa-ban me-1"></i> Bloquear
                        </a>
                    @endif

                    <a href="{{ route('licencas.extend', $licenca->id) }}" class="btn btn-sm btn-info">
                        <i class="fas fa-calendar-plus me-1"></i> Estender
                    </a>
                    <a href="{{ route('licencas.edit-empresa', $licenca->company->id) }}" class="btn btn-sm btn-info">
                        <i class="fas fa-building me-1"></i> Empresa
                    </a>
                @else
                    <a href="{{route('licencas.renew', $licenca->id)}}" class="btn btn-success btn-sm">
                        <i class="fas fa-sync me-2"></i> Renovar Licença
                    </a>
                @endif
            </div>
        </div>
    </div>
@empty
    <div class="col-12">
        <div class="alert alert-info text-center">
            <i class="fas fa-info-circle fa-2x mb-3"></i>
            <h5>Nenhuma licença encontrada</h5>
            <p>Não existem licenças disponíveis com os filtros selecionados.</p>
        </div>
    </div>
@endforelse