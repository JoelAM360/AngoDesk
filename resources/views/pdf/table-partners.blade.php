@extends('layouts.layout-pdf')

@section('content')
    <!-- Tabela Principal -->
    <table>
        <thead>
            <tr>
                <th style="width: 5%;">ID</th>
                <th style="width: 25%;">Parceiro</th>
                <th style="width: 10%;">Nível</th>
                <th style="width: 12%;">Valor Pago</th>
                <th style="width: 12%;">Dias Restantes</th>
                <th style="width: 18%;">Início</th>
                <th style="width: 18%;">Fim</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data['partners'] as $partner)
                @php
                    $now = \Carbon\Carbon::now();
                    $start = \Carbon\Carbon::parse($partner->contract_start_date);
                    $end = \Carbon\Carbon::parse($partner->contract_end_date);
                    $daysRemaining = $now->diffInDays($end, false);
                    $isPast = $daysRemaining < 0;
                @endphp
                <tr style="{{ $isPast ? 'background: #ffe6e6;' : '' }}">
                    <td>{{ $partner->id }}</td>
                    <td>{{ $partner->company_name }}</td>
                    <td>{{ $partner->user->level == '1' ? "2" :"1" }}</td>
                    <td>{{ number_format($partner->price, 2, ',', '.') }} Kz</td>
                    <td style="{{ $isPast ? 'color: red; font-weight: bold;' : '' }}">
                        {{ abs($daysRemaining) }} {{ $isPast ? '(expirado)' : 'dias' }}
                    </td>
                    <td>{{ $partner->contract_start_date->format('d/m/Y H:i') }}</td>
                    <td>{{ $partner->contract_end_date->format('d/m/Y H:i') }}</td>
                </tr>
            @endforeach

            @if (count($data['partners']) == 0)
                <tr>
                    <td colspan="7" class="no-data">Nenhum parceiro encontrado</td>
                </tr>
            @endif
        </tbody>

        <!-- Totais -->
        <tfoot>
            <tr>
                <td colspan="4" style="text-align:right;">Total de Parceiros:</td>
                <td colspan="3">{{ $data['partners']->count() }}</td>
            </tr>
            <tr>
                <td colspan="4" style="text-align:right;">Total de Valor Pago:</td>
                <td colspan="3">{{ number_format($data['totalPago'], 2, ',', '.') }} Kz</td>
            </tr>
        </tfoot>
    </table>
@endsection
