@extends('layouts.layout-pdf')

@section('content')
    <table>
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

            @foreach ($data['proveniencias'] as $proveniencia)
                @php
                    $parceiros = $proveniencia->partners;

                    $total = $parceiros->count();
                    $totalProvenienciaDosParceiros += $total;

                    $percent = $data['totalParceirosGeral'] > 0 ? ($total / $data['totalParceirosGeral']) * 100 : 0;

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
                <td>{{ max(0, $data['totalParceirosGeral'] - $totalProvenienciaDosParceiros) }}</td>
                <td>{{ number_format(max(0, 100 - $percentTotalDosParceiro), 2, ',', '.') }}%</td>
            </tr>
        </tbody>

    </table>
@endsection
