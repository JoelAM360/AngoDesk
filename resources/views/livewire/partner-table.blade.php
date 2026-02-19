<div>
    <div class="clearfix mb-3">
        <div class="btn-group float-end" role="group" aria-label="View mode">
            <button type="button" wire:click="$set('style', 'grid')"
                class="btn btn-outline-primary  {{ $style === 'grid' ? 'active' : '' }}">
                <i class="fa fa-th"></i>
            </button>

            <button type="button" wire:click="$set('style', 'list')"
                class="btn btn-outline-primary  {{ $style === 'list' ? 'active' : '' }}">
                <i class="fa fa-list"></i>
            </button>
        </div>

        <div class="float-end ms-1 me-1">
            <a class="btn btn-sm btn-outline-primary" style="padding: 7px 12px" href="{{ route('reports.export', [
                        'reportType' => 'partners-list-all',
                    ]) }}">
                <i class="fas fa-file-pdf"></i> PDF
            </a>
            <a href="{{ route('partner.reports.excel', [
                        'reportType' => 'vendas',
                        'startDate' => request('startDate'),
                        'endDate' => request('endDate'),
                    ]) }}" class="btn btn-sm btn-outline-success" style="padding: 7px 12px">
                <i class="fas fa-file-excel"></i> Excel
            </a>
        </div>
    </div>

    <div class="filter-bar d-flex align-items-center justify-content-between mb-4">
        <div class="col-md-12">
            <form action="{{ route('indexParceria') }}" method="GET" class="d-flex flex-wrap gap-3">
                <div class="flex-grow-2">
                    <div class="input-group" style="width: 250px;">
                        <input type="text" class="form-control" value="{{ request('search') }}" name="search"
                            placeholder="Nome da empresa, NIF" wire:model.live="search">
                        <button class="btn btn-outline-secondary" type="button">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
                <div class="flex-grow-1">
                    <select name="status" class="form-select" wire:model.live="status">
                        <option value="">Todos os Status</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Ativos</option>
                        <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inativos
                        </option>
                    </select>
                </div>
                <div class="flex-grow-1">
                    <select name="level" class="form-select" wire:model.live="level">
                        <option value="">Todos os Níveis</option>
                        <option value="1" {{ request('level') == '1' ? 'selected' : '' }}>Nível 2</option>
                        <option value="2" {{ request('level') == '2' ? 'selected' : '' }}>Nível 1</option>
                    </select>
                </div>
                <div class="flex-grow-1">
                    <select name="city_id" class="form-select" wire:model.live="city_id">
                        <option value="">Todas as Cidades</option>
                        @foreach ($cities as $city)
                            <option value="{{ $city->id }}" {{ request('city_id') == $city->id ? 'selected' : '' }}>
                                {{ $city->name }}, {{ $city->state }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="flex-grow-1">
                    <select name="contract_status" class="form-select" wire:model.live="contract_status">
                        <option value="">Todos os Contratos</option>
                        <option value="active" {{ request('contract_status') == 'active' ? 'selected' : '' }}>
                            Contratos
                            Ativos</option>
                        <option value="expiring" {{ request('contract_status') == 'expiring' ? 'selected' : '' }}>
                            Expirando em 30 dias
                        </option>
                        <option value="expired" {{ request('contract_status') == 'expired' ? 'selected' : '' }}>
                            Contratos
                            Expirados
                        </option>
                        <option value="scheduled" {{ request('contract_status') == 'scheduled' ? 'selected' : '' }}>
                            Contratos Agendados
                        </option>
                        <option value="none" {{ request('contract_status') == 'none' ? 'selected' : '' }}>Sem
                            Contrato
                        </option>
                    </select>
                </div>
            </form>
        </div>
    </div>

    <div wire:loading wire:target="search, level, status, contract_status, city_id" class="mt-2">
        <div class="spinner-border text-primary" style="width: 0.8rem; height: 0.8rem; border-width: 2px;">
        </div>
        <span>Processando filtros...</span>
    </div>

    <!-- Partners List -->
    <div class="partner-table {{ $style === 'grid' ? 'd-none' : '' }}">
        <div class="d-flex justify-content-between align-items-center p-4 border-bottom">
            <div>
                <h4 class="mb-1">Gestão de Parceiros</h4>
                <p class="text-muted mb-0">Gerencie todos os parceiros do sistema</p>
            </div>
            <a class="btn btn-custom" href="{{ route('partners.create') }}">
                <i class="fas fa-plus me-2"></i>Novo Parceiro
            </a>
        </div>

        <!-- Mensagens de feedback -->
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show mx-4 mt-3" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show mx-4 mt-3" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
            </div>
        @endif
        <div class="table-container">
            <div>
                <table class="table table-hover mb-0" id="datatableDefault">
                    <thead>
                        <tr>
                            <th style="width: 50px;"></th>
                            <th>Nº do Parceiro</th>
                            <th>Empresa</th>
                            <th>Responsável</th>
                            <th>Localização</th>
                            <th>NIF</th>
                            <th>Contrato</th>
                            <th>Nível</th>
                            <th>Status</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($partners as $idx => $partner)

                            <tr>

                                <td>
                                    @if ($partner->logo)
                                        <img src="{{ $partner->logo_url }}" alt="" class="partner-logo">
                                    @else
                                        <div class="partner-logo d-flex justify-content-center align-items-center">
                                            <i class="fas fa-building text-muted"></i>
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-bold">{{ $idx + 1 + $iteration }}</div>
                                </td>
                                </td>
                                <td>
                                    <div class="fw-bold">{{ $partner->company_name }}</div>
                                </td>
                                <td>{{ $partner->responsible_name }}</td>
                                <td>
                                    @if ($partner->city)
                                        {{ $partner->city->name }}, {{ $partner->city->state }}
                                    @else
                                        <span class="text-muted">N/A</span>
                                    @endif
                                </td>
                                <td>{{ $partner->nif ?? 'N/A' }}</td>
                                <!-- Na seção <tbody> após a coluna "Status" -->
                                <td>
                                    @if ($partner->contract_start_date && $partner->contract_end_date)
                                        @php
        $now = \Carbon\Carbon::now();
        $start = \Carbon\Carbon::parse($partner->contract_start_date);
        $end = \Carbon\Carbon::parse($partner->contract_end_date);
        $daysRemaining = $now->diffInDays($end);
                                        @endphp

                                        @if ($now->lt($start))
                                            <span class="badge-level"
                                                style="background-color: #cff4fc; color: #055160;">
                                                Agendado
                                            </span>
                                        @elseif($now->between($start, $end))
                                            @if ($daysRemaining <= 30)
                                                <span class="badge-level"
                                                    style="background-color: #fff3cd; color: #664d03;">
                                                    <i
                                                        class="fas fa-exclamation-triangle me-1"></i>{{ $daysRemaining }}
                                                    dias
                                                </span>
                                            @else
                                                <span class="badge-level"
                                                    style="background-color: #d1e7dd; color: #0f5132;">
                                                    Ativo
                                                </span>
                                            @endif
                                        @else
                                            <span class="badge-level"
                                                style="background-color: #f8d7da; color: #842029;">
                                                Expirado
                                            </span>
                                        @endif
                                    @else
                                        <span class="text-muted">Sem contrato</span>
                                    @endif
                                </td>
                                <td>
                                    Nível {{ $partner->user->level == 1 ? '2' : '1' }}
                                </td>
                                <td>
                                    <span
                                        class="status-badge {{ $partner->is_active ? 'status-active' : 'status-inactive' }}">
                                        {{ $partner->is_active ? 'Ativo' : 'Inativo' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <a href="{{ route('partners.show', $partner->id) }}"
                                            class="btn btn-sm btn-outline-info" title="Visualizar">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('partners.edit', $partner->id) }}"
                                            class="btn btn-sm btn-outline-primary" title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <!-- Replace the toggle-status button with this -->
                                        <button type="button"
                                            class="btn btn-sm btn-outline-{{ $partner->is_active ? 'warning' : 'success' }}"
                                            data-bs-toggle="modal" data-bs-target="#statusModal{{ $partner->id }}"
                                            title="{{ $partner->is_active ? 'Desativar' : 'Ativar' }}">
                                            <i class="fas fa-{{ $partner->is_active ? 'ban' : 'check' }}"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal"
                                            data-bs-target="#deleteModal{{ $partner->id }}" title="Excluir">
                                            <i class="fas fa-trash"></i>
                                        </button>

                                        <!-- Modal de Alteração de Status -->
                                        <div class="modal fade" id="statusModal{{ $partner->id }}" tabindex="-1"
                                            aria-labelledby="statusModalLabel{{ $partner->id }}" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title"
                                                            id="statusModalLabel{{ $partner->id }}">
                                                            {{ $partner->is_active ? 'Desativar' : 'Ativar' }} Parceiro
                                                        </h5>
                                                        <button type="button" class="btn-close"
                                                            data-bs-dismiss="modal" aria-label="Fechar"></button>
                                                    </div>
                                                    <form action="{{ route('partners.toggle-status', $partner->id) }}"
                                                        method="POST">
                                                        @csrf
                                                        @method('PATCH')
                                                        <div class="modal-body">
                                                            <div
                                                                class="d-flex align-items-center mt-3 mb-3 p-2 bg-light rounded">
                                                                @if ($partner->logo)
                                                                    <img src="{{ $partner->logo_url }}"
                                                                        alt="{{ $partner->company_name }}"
                                                                        class="partner-logo me-3">
                                                                @else
                                                                    <div
                                                                        class="partner-logo d-flex justify-content-center align-items-center me-3">
                                                                        <i class="fas fa-building text-muted"></i>
                                                                    </div>
                                                                @endif
                                                                <div>
                                                                    <strong>{{ $partner->company_name }}</strong><br>
                                                                    <small
                                                                        class="text-muted">{{ $partner->responsible_name }}</small>
                                                                </div>
                                                            </div>

                                                            <div class="form-check form-switch mb-3">
                                                                <input class="form-check-input" type="checkbox"
                                                                    id="statusToggle{{ $partner->id }}"
                                                                    name="active" value="1"
                                                                    {{ $partner->is_active ? '' : 'checked' }}>
                                                                <label class="form-check-label"
                                                                    for="statusToggle{{ $partner->id }}">
                                                                    {{ $partner->is_active ? 'Desativar parceiro' : 'Ativar parceiro' }}
                                                                </label>
                                                            </div>

                                                            <div class="mb-3" id="reasonField{{ $partner->id }}"
                                                                {{ $partner->is_active ? '' : 'style="display:none"' }}>
                                                                <label for="deactivation_reason{{ $partner->id }}"
                                                                    class="form-label">Motivo da
                                                                    desativação</label>
                                                                <textarea class="form-control" id="deactivation_reason{{ $partner->id }}" name="status_reason" rows="3"></textarea>
                                                            </div>

                                                            @if ($partner->is_active)
                                                                <p class="text-warning">
                                                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                                                    Ao desativar este parceiro, ele não poderá mais
                                                                    acessar
                                                                    o sistema
                                                                    até que seja reativado.
                                                                </p>
                                                            @else
                                                                <p class="text-success">
                                                                    <i class="fas fa-info-circle me-2"></i>
                                                                    Ao ativar este parceiro, ele poderá acessar
                                                                    novamente o
                                                                    sistema.
                                                                </p>
                                                            @endif
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary"
                                                                data-bs-dismiss="modal">Cancelar</button>
                                                            <button type="submit"
                                                                class="btn btn-{{ $partner->is_active ? 'warning' : 'success' }}">
                                                                <i
                                                                    class="fas fa-{{ $partner->is_active ? 'ban' : 'check' }} me-2"></i>
                                                                {{ $partner->is_active ? 'Desativar' : 'Ativar' }}
                                                            </button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Modal de Confirmação de Exclusão -->
                                    <div class="modal fade" id="deleteModal{{ $partner->id }}" tabindex="-1"
                                        aria-labelledby="deleteModalLabel{{ $partner->id }}" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="deleteModalLabel{{ $partner->id }}">
                                                        Confirmar
                                                        Exclusão</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Fechar"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <p>Tem certeza que deseja excluir o parceiro:</p>
                                                    <div
                                                        class="d-flex align-items-center mt-3 mb-3 p-2 bg-light rounded">
                                                        @if ($partner->logo)
                                                            <img src="{{ $partner->logo_url }}"
                                                                alt="{{ $partner->company_name }}"
                                                                class="partner-logo me-3">
                                                        @else
                                                            <div
                                                                class="partner-logo d-flex justify-content-center align-items-center me-3">
                                                                <i class="fas fa-building text-muted"></i>
                                                            </div>
                                                        @endif
                                                        <div>
                                                            <strong>{{ $partner->company_name }}</strong><br>
                                                            <small
                                                                class="text-muted">{{ $partner->responsible_name }}</small>
                                                        </div>
                                                    </div>
                                                    <p class="text-danger mt-2">Esta ação não pode ser desfeita e
                                                        também
                                                        excluirá a
                                                        conta de usuário associada a este parceiro.</p>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary"
                                                        data-bs-dismiss="modal">Cancelar</button>
                                                    <form action="{{ route('partners.destroy', $partner->id) }}"
                                                        method="POST">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger">Excluir</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center py-4">
                                    <div class="d-flex flex-column align-items-center">
                                        <i class="fas fa-handshake fa-3x text-muted mb-3"></i>
                                        <h5>Nenhum parceiro encontrado</h5>
                                        <p class="text-muted">
                                            @if (request('search') || request('status') || request('level') || request('city_id'))
                                                Não foram encontrados parceiros com os filtros aplicados.
                                                <br>
                                                <a href="{{ route('partners.index') }}"
                                                    class="btn btn-sm btn-outline-primary mt-2">
                                                    <i class="fas fa-undo me-1"></i> Limpar filtros
                                                </a>
                                            @else
                                                Não há parceiros cadastrados no sistema.
                                            @endif
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center p-3">
            <div class="text-muted">
                Mostrando {{ $partners->count() }} de {{ $partners->total() }} parceiros
            </div>
            <div class="d-flex justify-content-between">


                {{-- DIREITA: mudar limite --}}
                <div class="pp-right">
                    <label class="pp-label">Limite</label>
                    <input class="pp-limit" type="number" min="1" wire:model.live="paginate" />
                </div>

                {{-- CENTRO: seleção de página --}}
                <div class="pp-center ms-5">
                    <span class="pp-label">Página</span>

                    <select class="pp-select" wire:model="selectedPage" wire:change="changePage($event.target.value)"
                        aria-label="Selecionar página">

                        @for ($i = 1; $i <= $partners->lastPage(); $i++)
                            <option value="{{ $i }}">{{ $i }}</option>
                        @endfor
                    </select>

                    <span class="pp-of">de</span>
                    <span id="pp-pages">{{ $partners->lastPage() }}</span>
                </div>
            </div>
        </div>
    </div>


    <div>
        <div class="row {{ $style === 'list' ? 'd-none' : '' }}">
            @foreach ($partners as $idx => $partner)
                <div class="col-md-4 mb-4">
                    <div class="partner-card">
                        <div class="d-flex justify-content-between mb-3">
                            <div>
                                <a href="{{ route('partners.show', $partner->id) }}">
                                    <i class="fas fa-user me-1"></i> {{ $partner->company_name }}
                                </a>
                            </div>
                            <div>
                                <i class="fas fa-map-marker-alt me-1"></i>
                                @if ($partner->city)
                                    {{ $partner->city->state }}
                                @else
                                    <span class="text-muted">N/A</span>
                                @endif
                            </div>
                        </div>
                        <div>
                            <div class="d-flex justify-content-between mb-2">
                                <h6 class="mb-0">Tempo Restante:
                                    @if ($partner->contract_start_date && $partner->contract_end_date)
                                        @php
        $now = \Carbon\Carbon::now();
        $start = \Carbon\Carbon::parse($partner->contract_start_date);
        $end = \Carbon\Carbon::parse($partner->contract_end_date);
        $daysRemaining = $now->diffInDays($end);
        $isExpired = $now->gt($end);
                                        @endphp

                                        @if ($now->lt($start))
                                            <span class="badge-level"
                                                style="background-color: #cff4fc; color: #055160;">
                                                Agendado
                                            </span>
                                        @elseif($now->between($start, $end))
                                            @if ($daysRemaining <= 30)
                                                <span class="badge-level"
                                                    style="background-color: #fff3cd; color: #664d03;">
                                                    <i
                                                        class="fas fa-exclamation-triangle me-1"></i>{{ $daysRemaining }}
                                                    dias
                                                </span>
                                            @else
                                                <span class="badge-level"
                                                    style="background-color: #d1e7dd; color: #0f5132;">
                                                    {{ $daysRemaining }}
                                                    dias
                                                </span>
                                            @endif
                                        @else
                                            <span class="badge-level"
                                                style="background-color: #f8d7da; color: #842029;">
                                                Expirado
                                            </span>
                                        @endif
                                    @else
                                        <span class="text-muted">Sem contrato</span>
                                    @endif

                                </h6>
                                <div class="d-flex align-items-center">
                                    <span
                                        class="status-badge {{ $partner->is_active ? 'status-active' : 'status-inactive' }}">
                                        {{ $partner->is_active ? 'Ativo' : 'Inativo' }}
                                    </span>
                                </div>
                            </div>
                            <div class="text-small">
                                <p class="mb-1"><strong>ID do Parceiro:</strong> {{ $partner->id ?? 'N/A' }}</p>
                                <p class="mb-1"><strong>Número do Parceiro:</strong> {{ $idx + 1 + $iteration }}</p>
                                <p class="mb-1"><strong>Nível do Parceiro:</strong>
                                    @if ($partner->user->level === '2')
                                        <span class="badge bg-primary">1</span>
                                    @elseif($partner->user->level === '1')
                                        <span class="badge bg-primary">2</span>
                                    @endif

                                </p>
                                <p class="mb-1"><strong>Nome da Empresa:</strong>
                                    {{ $partner->company_name ?? 'N/A' }}
                                </p>
                                <p class="mb-1"><strong>Nome do Proprietário:</strong>
                                    {{ $partner->responsible_name ?? 'N/A' }}</p>
                                <p class="mb-1"><strong>NIF do cliente:</strong> {{ $partner->nif ?? 'N/A' }}</p>
                                <p class="mb-1"><strong>E-mail:</strong> {{ $partner->user->email }} </p>
                                <p class="mb-1"><strong>Telefone do Proprietário:</strong>
                                    {{ $partner->user->phone }}
                                </p>
                                <p class="mb-1"><strong>Telefone da Empresa:</strong>
                                    {{ $partner->phone_company ?? 'N/A' }}
                                </p>
                                <p class="mb-1"> <strong>Vendedor:</strong> {{ $partner->seller->name ?? 'N/A' }}
                                </p>
                                <p class="mb-1"> <strong>Proveniência:</strong>
                                    {{ $partner->proveniencia->nome ?? 'N/A' }}
                                </p>
                                <p class="mb-1"><strong>Endereço:</strong>
                                    {{ $partner->user->city . ',' . $partner->user->neighborhood }}</p>
                                <p class="mb-1"><strong>Data de Registro:</strong>
                                    {{ $partner->created_at->format('d/m/Y H:i') }}</p>
                                <p class="mb-1"><strong>Data de Inicio do Contrato:</strong>
                                    {{ $partner->contract_start_date->format('d/m/Y H:i') }}</p>
                                <p class="mb-1"><strong>Data de Fim do Contrato:</strong>
                                    {{ $partner->contract_end_date->format('d/m/Y H:i') }}</p>

                            </div>

                        </div>
                        <div class="mt-3">
                            <a href="{{ route('partners.show', $partner->id) }}" class="btn btn-sm btn-primary">
                                <i class="fas fa-eye"></i> Ver
                            </a>
                            <!-- Botão para abrir a modal -->
                            <a href="{{ route('partners.edit', $partner->id) }}" class="btn btn-sm btn-info">
                                <i class="fas fa-edit me-1"></i> Editar
                            </a>
                            <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal"
                                data-bs-target="#deleteModalGrid{{ $partner->id }}" title="Excluir">
                                <i class="fas fa-trash"></i> Remover
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Modal de Confirmação de Exclusão -->
                <div class="modal fade" id="deleteModalGrid{{ $partner->id }}" tabindex="-1"
                    aria-labelledby="deleteModalLabelGrid{{ $partner->id }}" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="deleteModalLabelGrid{{ $partner->id }}">
                                    Confirmar
                                    Exclusão</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Fechar"></button>
                            </div>
                            <div class="modal-body">
                                <p>Tem certeza que deseja excluir o parceiro:</p>
                                <div class="d-flex align-items-center mt-3 mb-3 p-2 bg-light rounded">
                                    @if ($partner->logo)
                                        <img src="{{ $partner->logo_url }}" alt="{{ $partner->company_name }}"
                                            class="partner-logo me-3">
                                    @else
                                        <div
                                            class="partner-logo d-flex justify-content-center align-items-center me-3">
                                            <i class="fas fa-building text-muted"></i>
                                        </div>
                                    @endif
                                    <div>
                                        <strong>{{ $partner->company_name }}</strong><br>
                                        <small class="text-muted">{{ $partner->responsible_name }}</small>
                                    </div>
                                </div>
                                <p class="text-danger mt-2">Esta ação não pode ser desfeita e também
                                    excluirá a
                                    conta de usuário associada a este parceiro.</p>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary"
                                    data-bs-dismiss="modal">Cancelar</button>
                                <form action="{{ route('partners.destroy', $partner->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">Excluir</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- HTML -->
        <div class="mt-3 {{ $style === 'list' ? 'd-none' : '' }}">
            <nav class="pagination-panel" aria-label="Navegação de registos">

                {{-- ESQUERDA: info --}}
                <div class="pp-left">
                    <span class="pp-label">Registos:</span>
                    <strong>{{ $partners->firstItem() }}</strong>
                    <span class="pp-sep">-</span>
                    <strong>{{ $partners->lastItem() }}</strong>
                    <span class="pp-sep">de</span>
                    <span id="pp-total">{{ $partners->total() }}</span>
                </div>

                {{-- CENTRO: seleção de página --}}
                <div class="pp-center">
                    <span class="pp-label">Página</span>

                    <select class="pp-select" wire:model="selectedPage" wire:change="changePage($event.target.value)"
                        aria-label="Selecionar página">

                        @for ($i = 1; $i <= $partners->lastPage(); $i++)
                            <option value="{{ $i }}">{{ $i }}</option>
                        @endfor
                    </select>

                    <span class="pp-of">de</span>
                    <span id="pp-pages">{{ $partners->lastPage() }}</span>
                </div>

                {{-- DIREITA: mudar limite --}}
                <div class="pp-right">
                    <label class="pp-label">Limite</label>
                    <input class="pp-limit" type="number" min="1" wire:model.live="paginate" />
                </div>

            </nav>
        </div>

    </div>
</div>
