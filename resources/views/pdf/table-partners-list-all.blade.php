@extends('layouts.layout-pdf')

@section('content')
    <table class="table table-hover mb-0" id="datatableDefault">
        <thead>
            <tr>
                <th>Parceiro</th>
                <th>Responsável</th>
                <th>Localização</th>
                <th>NIF</th>
                <th>Proveniência</th>
                <th>Vendedor</th>
                <th>Contrato</th>
                <th>Nível</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data['partners'] as $partner)
                <tr>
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
                    <td>{{ $partner->seller->name }}</td>
                    <td>{{ $partner->proveniencia->nome }}</td>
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
                                <span class="badge-level" style="background-color: #cff4fc; color: #055160;">
                                    Agendado
                                </span>
                            @elseif($now->between($start, $end))
                                @if ($daysRemaining <= 30)
                                    <span class="badge-level" style="background-color: #fff3cd; color: #664d03;">
                                        <i class="fas fa-exclamation-triangle me-1"></i>{{ $daysRemaining }}
                                        dias
                                    </span>
                                @else
                                    <span class="badge-level" style="background-color: #d1e7dd; color: #0f5132;">
                                        Ativo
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
                    </td>
                    <td>
                        Nível {{ $partner->user->level == 1 ? '2' : '1' }}
                    </td>
                    <td>
                        <span class="status-badge {{ $partner->is_active ? 'status-active' : 'status-inactive' }}">
                            {{ $partner->is_active ? 'Ativo' : 'Inativo' }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="text-center py-4">
                        <div class="d-flex flex-column align-items-center">
                            <i class="fas fa-handshake fa-3x text-muted mb-3"></i>
                            <h5>Nenhum parceiro encontrado</h5>
                            <p class="text-muted">
                                Não há parceiros cadastrados no sistema.
                            </p>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
