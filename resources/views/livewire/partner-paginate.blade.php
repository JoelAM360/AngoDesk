<div>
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

    <div class="row">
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
                            <div class="dropdown">
                                <button class="btn btn-outline-secondary dropdown-toggle" type="button"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    Opções
                                </button>
                                <ul class="dropdown-menu">
                                    <li>
                                        <a class="dropdown-item" href="#" data-bs-toggle="modal"
                                            data-bs-target="#freeModal-{{ $partner->id }}">
                                            <i class="fas fa-wallet"></i> Bonús
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('partner.balance.dashboard', $partner) }}">
                                            <i class="fas fa-chart-line me-1"></i>Dashboard de Saldo
                                        </a>
                                    </li>
                                </ul>
                            </div>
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
                                        <span class="badge-level" style="background-color: #cff4fc; color: #055160;">
                                            Agendado
                                        </span>
                                    @elseif($now->between($start, $end))
                                        @if ($daysRemaining <= 30)
                                            <span class="badge-level"
                                                style="background-color: #fff3cd; color: #664d03;">
                                                <i class="fas fa-exclamation-triangle me-1"></i>{{ $daysRemaining }}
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
                                        <span class="badge-level" style="background-color: #f8d7da; color: #842029;">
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
                        <!-- Botão para abrir a modal -->
                        <button type="button" class="btn btn-sm btn-info" data-bs-toggle="modal"
                            data-bs-target="#extendContractModal-{{ $partner->id }}">
                            <i class="fas fa-calendar-plus me-1"></i> Estender
                        </button>
                        <a href="{{ route('partners.deposit', $partner->id) }}" class="btn btn-sm btn-success">
                            <i class="fas fa-wallet"></i> Depositar Saldo
                        </a>
                        
                    </div>
                </div>
            </div>

            <!-- Modal -->
            <div class="modal fade" id="extendContractModal-{{ $partner->id }}" tabindex="-1"
                aria-labelledby="extendContractModalLabel-{{ $partner->id }}" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="extendContractModalLabel-{{ $partner->id }}">Estender
                                Contrato</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <form action="{{ route('partners.extend-contract', $partner->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="modal-body">
                                <div class="mb-3">

                                    <label for="contract_end_date" class="form-label">O contrato expira
                                        aos</label>
                                    <input type="date" class="form-control mb-4" disabled
                                        value="{{ $partner->contract_end_date->format('Y-m-d') }}">
                                    <input type="hidden" name="current_end_date"
                                        value="{{ $partner->contract_end_date->format('Y-m-d') }}">

                                    <div class="col-md-12">
                                        <label for="contract_end_date" class="form-label">Estender Contrato
                                            Até</label>
                                        <input type="date"
                                            class="form-control date-picker @error('contract_end_date') is-invalid @enderror"
                                            id="contract_end_date" name="contract_end_date"
                                            value="{{ old('contract_end_date', $partner->contract_end_date ? \Carbon\Carbon::parse($partner->contract_end_date)->format('Y-m-d') : '') }}">
                                        @error('contract_end_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @else
                                            <div class="invalid-feedback">Por favor, selecione uma data válida.</div>
                                        @enderror
                                        <div class="form-text">A data de término deve ser posterior à data de
                                            termino
                                            atual.</div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary"
                                    data-bs-dismiss="modal">Cancelar</button>
                                <button type="submit" class="btn btn-primary">Salvar</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="freeModal-{{ $partner->id }}" tabindex="-1"
                aria-labelledby="freeModalLabel-{{ $partner->id }}" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">

                        <div class="modal-header">
                            <h5 class="modal-title" id="freeModalLabel-{{ $partner->id }}">
                                Depositar Saldo Bónus
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>

                        <form action="{{ route('partners.saldo-store-free', $partner->id) }}" method="POST">
                            @csrf

                            <div class="modal-body">
                                <div class="mb-3">
                                    {{-- VALOR A DEPOSITAR --}}
                                    <label class="form-label">Valor a Depositar</label>
                                    <input type="text" class="form-control" name="valor"
                                        id="valor-{{ $partner->id }}" placeholder="Ex: 23.000,00" required>
                                </div>
                            </div>

                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                    Cancelar
                                </button>
                                <button type="submit" class="btn btn-primary">
                                    Salvar
                                </button>
                            </div>
                        </form>

                        {{-- SCRIPT opcional para formatar enquanto digita --}}
                        <script>
                            document.addEventListener("DOMContentLoaded", function() {
                                const input = document.getElementById("valor-{{ $partner->id }}");

                                input.addEventListener("input", function(e) {
                                    let v = e.target.value;

                                    // Remove tudo exceto números, pontos e vírgulas
                                    v = v.replace(/[^0-9.,]/g, '');

                                    // Converte milhares
                                    let partes = v.split(',');
                                    partes[0] = partes[0].replace(/\./g, '').replace(/\B(?=(\d{3})+(?!\d))/g, ".");

                                    e.target.value = partes.join(',');
                                });
                            });
                        </script>

                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- HTML -->
    <div class="mt-3">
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
