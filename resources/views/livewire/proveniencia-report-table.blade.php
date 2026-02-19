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

        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">Relatório de Proveniência</h5>
                <div class="export-options">
                    <a class="btn btn-sm btn-outline-success"
                        href="{{ route('reports.export', [
                            'reportType' => 'provenienvcia',
                            'startDate' => $this->startDate,
                            'endDate' => $this->endDate,
                        ]) }}">
                        <i class="fas fa-file-pdf"></i> PDF
                    </a>

                    <a href="{{ route('partner.reports.excel', [
                            'reportType' => 'provenienvcia',
                            'startDate' => $this->startDate,
                            'endDate' => $this->endDate,
                        ]) }}" class="btn btn-sm btn-outline-primary">
                        <i class="fas fa-file-excel"></i> Excel
                    </a>
                </div>
            </div>

            <div class="table-container">
                <div class="table-responsive">
                    <table class="table table-bordered d-none">
                        <thead>
                            <tr>
                                <th>Proveniência</th>
                                <th>Total de Parceiros</th>
                                <th>Percentagem</th>
                            </tr>
                        </thead>

<tbody>
    @php
$percentTotalDosParceiro = 0;
$totalProvenienciaDosParceiros = 0;
    @endphp

    @foreach ($proveniencias as $proveniencia)
        @php
    $parceiros = $proveniencia->partners;

    $total = $parceiros->count();
    $totalProvenienciaDosParceiros += $total;

    $percent = $totalParceirosGeral > 0
        ? ($total / $totalParceirosGeral) * 100
        : 0;

    $percentTotalDosParceiro += $percent;
        @endphp

        <tr>
            <td>{{ $proveniencia->nome }}</td>
            <td>{{ $total }}</td>
            <td>{{ number_format($percent, 2, ',', '.') }}%</td>
        </tr>
    @endforeach

    <tr>
        <td>Não Identificado</td>
        <td>{{ max(0, $totalParceirosGeral - $totalProvenienciaDosParceiros) }}</td>
        <td>{{ number_format(max(0, 100 - $percentTotalDosParceiro), 2, ',', '.') }}%</td>
    </tr>
</tbody>

                    </table>

                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Proveniência</th>
                                <th>Total de Parceiros</th>
                                <th>Percentagem</th>
                            </tr>
                        </thead>
                    
                        <tbody>
                            @php
                                $percentTotalDosParceiro = 0;
                                $totalProvenienciaDosParceiros = 0;
                            @endphp
                    
                            @foreach ($proveniencias as $proveniencia)
                                @php
                                    $total = $proveniencia->partners->count();

                                    $totalProvenienciaDosParceiros += $total;

                                    $percent = $totalParceirosGeral > 0
                                        ? ($total / $totalParceirosGeral) * 100
                                        : 0;

                                    $percentTotalDosParceiro += $percent;
                                @endphp

                                <tr>
                                    <td>{{ $proveniencia->nome }}</td>
                                    <td>{{ $total }}</td>
                                    <td>{{ number_format($percent, 2, ',', '.') }}%</td>
                                </tr>
                            @endforeach
                    
                            {{-- LINHA NÃO IDENTIFICADO --}}
                            @php
                                $naoIdentificadoTotal = max(0, $totalParceirosGeral - $totalProvenienciaDosParceiros);
                                $naoIdentificadoPercent = max(0, 100 - $percentTotalDosParceiro);
                            @endphp
                    
                            <tr class="table-secondary fw-bold">
                                <td>Não Identificado</td>
                                <td>{{ $naoIdentificadoTotal }}</td>
                                <td>{{ number_format($naoIdentificadoPercent, 2, ',', '.') }}%</td>
                            </tr>
                        </tbody>
                    </table>


                </div>
            </div>

        </div>
    </div>
</div>
