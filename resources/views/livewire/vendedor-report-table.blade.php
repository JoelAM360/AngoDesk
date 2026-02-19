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
                <h5 class="mb-0">Relatório de Vendedor</h5>
                <div class="export-options">
                    <a class="btn btn-sm btn-outline-success"
                        href="{{ route('reports.export', [
                            'reportType' => 'vendedores',
                            'startDate' => $this->startDate,
                            'endDate' => $this->endDate,
                        ]) }}">
                        <i class="fas fa-file-pdf"></i> PDF
                    </a>

                    <a href="{{ route('partner.reports.excel', [
                        'reportType' => 'vendedores',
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
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Vendedor</th>
                                <th>Parceiro N2</th>
                                <th>Parceiro N1</th>
                                <th>Total de Parceiros</th>
                                <th>Percentagem</th>
                            </tr>
                        </thead>

                        <tbody>
                            @php
                                $totalVendedoresParceiros = 0;
                                $percentTotalVendedores = 0;
                            @endphp
                            @foreach ($vendedores as $vendedor)
                                @php
                                    $parceiros = $vendedor->partners;

                                    $total = $parceiros->count();

                                    // Contagem por nível do user do parceiro
                                    $n1 = $parceiros->where('user.level', 1)->count();
                                    $n2 = $parceiros->where('user.level', 2)->count();

                                    $percent = $totalParceirosGeral > 0 ? ($total / $totalParceirosGeral) * 100 : 0;
                                    $percentTotalVendedores += $percent;
                                @endphp

                                <tr>
                                    <td>{{ $vendedor->name }}</td>
                                    <td>{{ $n1 }}</td>
                                    <td>{{ $n2 }}</td>
                                    <td>{{ $total }}</td>
                                    <td>{{ number_format($percent, 2, ',', '.') }}%</td>
                                </tr>
                            @endforeach

                            {{-- LINHA NÃO IDENTIFICADO --}}
                            @php
                                $naoIdentificadoTotal = max(0, $totalParceirosGeral - $totalVendedoresParceiros);
                                $naoIdentificadoPercent = max(0, 100 - $percentTotalVendedores);
                            @endphp

                            <tr class="fw-bold table-secondary">
                                <td>Não Identificado</td>
                                <td>0</td>
                                <td>0</td>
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
