<div>
    <div class="card mt-4">
        <div class="card-header">
            <form action="{{ route('reports.indexPartner') }}" class="report-filters mb-1">
                <div class="row">
                    <div class="col-md-4">
                        <label for="startDate" class="form-label">Data Inicial</label>
                        <input type="date" wire:model.live="startDate" class="form-control" name="startDate"
                            value="{{ request('startDate') }}">
                    </div>

                    <div class="col-md-4">
                        <label for="endDate" class="form-label">Data Final</label>
                        <input type="date" wire:model.live="endDate" class="form-control" name="endDate"
                            value="{{ request('endDate') }}">
                    </div>


                    <div class="col-md-4 mt-md-4">
                        <button type="submit" class="btn btn-primary mt-md-2">
                            <i class="fas fa-filter me-1"></i> Filtrar
                        </button>

                        <a href="{{ route('reports.indexPartner') }}" class="btn btn-secondary mt-md-2">
                            Limpar
                        </a>
                    </div>
                </div>
            </form>

            <small>Filtra pelo tempo de contrato</small>
        </div>
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">Relatório de Vendas</h5>
                <div class="export-options">
                    <a class="btn btn-sm btn-outline-success"
                        href="{{ route('partner.reports.pdf', ['startDate' => request('startDate'), 'endDate' => request('endDate')]) }}">
                        <i class="fas fa-file-pdf"></i> PDF
                    </a>
                    <a href="{{ route('partner.reports.excel', [
                        'reportType' => 'vendas',
                        'startDate' => request('startDate'),
                        'endDate' => request('endDate'),
                    ]) }}"
                        class="btn btn-sm btn-outline-primary">
                        <i class="fas fa-file-excel"></i> Excel
                    </a>
                </div>
            </div>
            <div class="table-container">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Parceiro</th>
                            <th>Nível</th>
                            <th>Valor Pago</th>
                            <th>Tempo de Contrato</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($partners as $partner)
                            <tr>
                                <td>{{ $partner->id }}</td>
                                <td>{{ $partner->company_name }}</td>
                                <td>{{ $partner->user->level == 1 ? '2' : '1' }}</td>
                                <td>{{ $partner->price }}</td>
                                <td>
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
                                </td>
                            </tr>
                        @endforeach
                        @if (count($partners) == 0)
                            <tr>
                                <td colspan="9" class="text-center">Nenhuma licença emitida no mês atual</td>
                            </tr>
                        @endif
                    </tbody>

                    <!-- ====================== -->
                    <!--   TOTAIS ABAIXO        -->
                    <!-- ====================== -->
                    <tfoot>
                        <tr>
                            <td colspan="3" style="text-align:right;">Total de Parceiros:</td>
                            <td colspan="3">{{ $partners->count() }}</td>
                        </tr>

                        <tr>
                            <td colspan="3" style="text-align:right; font-weight:bold;">Total de Valor Pago:</td>
                            <td colspan="3">{{ number_format($totalPago, 2, ',', '.') }} Kz</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>
