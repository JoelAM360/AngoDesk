@extends('layouts.layout-pdf')

@section('content')
    <table>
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

            @foreach ($data['vendedores'] as $vendedor)
                @php
                    $parceiros = $vendedor->partners;

                    $n1 = $parceiros->where('user.level', 1)->count();
                    $n2 = $parceiros->where('user.level', 2)->count();

                    $total = $parceiros->count();

                    $totalVendedoresParceiros += $total;

                    $percent = $data['totalParceirosGeral'] > 0 ? ($total / $data['totalParceirosGeral']) * 100 : 0;

                    $percentTotalVendedores += $percent;
                @endphp

                <tr>
                    <td>{{ $vendedor->name }}</td>
                    <td>{{ $n2 }}</td>
                    <td>{{ $n1 }}</td>
                    <td>{{ $total }}</td>
                    <td>{{ number_format($percent, 2, ',', '.') }}%</td>
                </tr>
            @endforeach

            {{-- LINHA NÃO IDENTIFICADO --}}
            @php
                $naoIdentificadoTotal = max(0, $data['totalParceirosGeral'] - $totalVendedoresParceiros);
                $naoIdentificadoPercent = max(0, 100 - $percentTotalVendedores);
            @endphp

            <tr>
                <td>Não Identificado</td>
                <td>0</td>
                <td>0</td>
                <td>{{ $naoIdentificadoTotal }}</td>
                <td>{{ number_format($naoIdentificadoPercent, 2, ',', '.') }}%</td>
            </tr>
        </tbody>
    </table>
@endsection
