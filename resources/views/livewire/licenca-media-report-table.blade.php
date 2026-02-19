<div>
    <div class="card mt-4" id="licencasMes">
        <div class="card-header">
            <form class="row">
                <div class="col-md-5">
                    <label for="#" class="form-label">Data de Inicio</label>
                    <input type="date" class="form-control" value="{{ request('startDate2') }}" name="startDate"
                        wire:model.live="startDate2">
                </div>

                <div class="col-md-5">
                    <label for="#" class="form-label">Data de Término</label>
                    <input type="date" class="form-control" value="{{ request('endDate2') }}" name="endDate"
                        wire:model.live="endDate2">
                </div>
                <div class="col-md-2">
                    <label for="#" class="form-label">Limpar Filtros</label>
                    <button type="button" class="btn btn-secondary" wire:click="resetFilters()">Limpar</button>
                </div>
            </form>
        </div>

        <div class="card-body" style="padding: 3px">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">Média de Licenças Emitadas Por Parceiros</h5>
                <div class="export-options">
                    <a class="btn btn-sm btn-outline-success"
                        href="{{ route('reports.export', [
                            'reportType' => 'licenses-media',
                            'startDate' => request('startDate2'),
                            'endDate' => request('endDate2'),
                        ]) }}">
                        <i class="fas fa-file-pdf"></i> PDF
                    </a>

                    <a class="btn btn-sm btn-outline-primary"
                       href="{{ route('partner.reports.excel', [
                            'reportType' => 'licenses-media',
                            'startDate' => request('startDate2'),
                            'endDate' => request('endDate2'),
                        ]) }}">
                        <i class="fas fa-file-excel"></i> Excel
                    </a>
                </div>
            </div>
            <div class="table-container">
                <div class="table-responsive">
                    <table class="table table-hover" id="datatableDefault">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Parceiro</th>
                                <th>Média de Licenças</th>
                                <th>Licenças Emitidas</th>
                                <th>Dias Ativo</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($partners as $partner)
                                @php
    $days = Carbon\Carbon::parse($partner->created_at)->diffInDays();
                                @endphp
                                <tr>
                                    <td>{{ $partner->id }}</td>
                                    <td>{{ $partner->company_name ?? 'N/A' }}</td>
                                    <td>
                                        {{ $days > 0 ? number_format(count($partner->licenses) / $days, 2) : 0 }}
                                    </td>
                                    <td>{{ count($partner->licenses) }}</td>
                                    <td>{{ $days }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center">Nenhuma parceiro encontrado</td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
