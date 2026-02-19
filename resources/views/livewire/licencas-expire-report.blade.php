<div>

    <!-- Modal para Detalhes do Relatório -->
    <div class="modal fade" id="reportModal" wire:ignore.self tabindex="-1" aria-labelledby="reportModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="reportModalLabel">Detalhes do Relatório: Previsão de Renovação de Licenças</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="report-filters mb-4">
                        <div class="row">
                            <div class="col-md-5 mb-3">
                                <label for="startDate" class="form-label">Data Inicial</label>
                                <input type="date" wire:model.live="startDate" class="form-control" name="startDate">
                            </div>
                            <div class="col-md-5 mb-3">
                                <label for="endDate" class="form-label">Data Final</label>
                                <input type="date" wire:model.live="endDate" class="form-control" name="endDate">
                            </div>

                            <div class="col-md-2">
                                <label for="#" class="form-label">Limpar Filtros</label>
                                <button type="button" class="btn btn-secondary"
                                    wire:click="resetFilters()">Limpar</button>
                            </div>
                        </div>
                        <div class="d-flex justify-content-end">

                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Cliente</th>
                                    <th>Cidade</th>
                                    <th>Módulo</th>
                                    <th>Data</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                            
                                {{-- Loading --}}
                                <tr wire:loading>
                                    <td colspan="6" class="text-center">
                                        Carregando dados...
                                    </td>
                                </tr>
                            
                                {{-- Dados --}}
                                @forelse ($licencas as $item)
                                    @php
                                        $statusClass = match ($item->estado ?? null)
                                        {
                                                'Activo' => 'success',
                                                'Suspensa' => 'warning',
                                                'Bloqueado' => 'warning',
                                                'Expirada' => 'danger',
                                                'Teste' => 'info',
                                                default => 'secondary',
                                        };
                                    @endphp

                                    <tr wire:loading.remove>
                                        <td>{{ $item->id }}</td>
                                        <td>{{ $item->cliente ?? 'N/A' }}</td>
                                        <td>{{ $item->cidade ?? 'N/A' }}</td>
                                        <td>{{ $item->modulo ?? 'N/A' }}</td>
                                        <td>{{ \Carbon\Carbon::parse($item->data)->format('d/m/Y') }}</td>
                                        <td>
                                            <span class="badge bg-{{ $statusClass }}">
                                                {{ $item->estado ?? 'N/A' }}
                                            </span>
                                        </td>
                                    </tr>

                                @empty
                                    <tr wire:loading.remove>
                                        <td colspan="6" class="text-center">
                                            Nenhum dado encontrado
                                        </td>
                                    </tr>
                                @endforelse
                            
                            </tbody>

                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                </div>
            </div>
        </div>
    </div>
</div>
