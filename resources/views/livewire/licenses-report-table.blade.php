<div>
    <div class="card mt-4">
        <div class="card-header">
            <form class="row">
                <div class="col-md-5">
                    <label for="#" class="form-label">Data de Inicio</label>
                    <input type="date" class="form-control" value="{{ request('startDate') }}" name="startDate"
                        wire:model.live="startDate">
                </div>

                <div class="col-md-5">
                <label for="#" class="form-label">Data de Término</label>
                    <input type="date" class="form-control" value="{{ request('endDate') }}" name="endDate"
                        wire:model.live="endDate">
                </div>

                <div class="col-md-2">
                    <label for="#" class="form-label">Limpar Filtros</label>
                    <button type="button" class="btn btn-secondary" wire:click="resetFilters()">Limpar</button>
                </div>

            </form>
        </div>

    <div class="card-body" style="padding:3px">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0">Licenças Emitidas</h5>
            <div class="export-options">
                <a class="btn btn-sm btn-outline-success" href="{{ route('reports.export', [
                        'reportType' => 'licenses',
                        'startDate' => $this->startDate,
                        'endDate' => $this->endDate,
                    ]) }}">
                    <i class="fas fa-file-pdf"></i> PDF
                </a>

                <a 
                href="{{ route('partner.reports.excel', [
                        'reportType' => 'licenses',
                        'startDate' => $this->startDate,
                        'endDate' => $this->endDate,
                    ]) }}"
                class="btn btn-sm btn-outline-primary">
                    <i class="fas fa-file-excel"></i> Excel
                </a>
            </div>
        </div>

        <div class="table-container">
            <div class="table-responsive">
                <table class="table table-hover" id="datatableDefault2">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Parceiro</th>
                            <th>Cliente</th>
                            <th>Custo</th>
                            <th>Tipo de Licença</th>
                            <th>Status</th>
                        </tr>
                    </thead>
            
                    <tbody>
                        @forelse ($licenses as $license)
                            <tr>
                                <td>{{ $license->id }}</td>
                                <td>{{ $license->partner->company_name ?? 'N/A' }}</td>
                                <td>{{ $license->company->nome ?? 'N/A' }}</td>
                                <td>{{ number_format($license->transaction->amount, 2, ',', '.') }}</td>
                                <td>{{ $license->tipo_licenca ?? 'N/A' }}</td>
                                <td>
                                    <span
                                        class="badge bg-{{ $license->estado == 'Activo' ? 'success' : ($license->estado == 'Expirado' ? 'danger' : ($license->estado == 'Suspensa' || $license->estado == 'Bloqueado' ? 'warning' : 'info')) }}">
                                        {{ $license->estado }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">Sem dados</td>
                            </tr>
                        @endforelse
                    </tbody>
            
                    <!-- ====================== -->
                    <!--       TOTAIS AQUI      -->
                    <!-- ====================== -->
                    <tfoot>
                        <tr class="fw-bold">
                            <td colspan="3">Total de Licenças:</td>
                            <td colspan="3">{{ $licenses->count() }}</td>
                        </tr>
            
                        <tr class="fw-bold">
                            <td colspan="3">Total de Custo:</td>
                            <td colspan="3">{{ number_format($totalCusto, 2, ',', '.') }} Kz</td>
                        </tr>
                    </tfoot>
            
                </table>
            </div>
        </div>

    </div>
</div>
</div>
