@extends('layouts.layout-pdf')

@section('content')

    <table>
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
            @forelse ($data['licenses'] as $license)
                <tr>
                    <td>{{ $license->id }}</td>
                    <td>{{ $license->partner->company_name ?? 'N/A' }}</td>
                    <td>{{ $license->company->nome ?? 'N/A' }}</td>
                    <td>{{ number_format($license->transaction->amount, 2, ',', '.') }} Kz</td>
                    <td>{{ $license->tipo_licenca }}</td>
                    <td>{{ $license->estado }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">
                        Nenhuma licença encontrada no período selecionado
                    </td>
                </tr>
            @endforelse
        </tbody>

        <!-- ====================== -->
        <!--   TOTAIS ABAIXO        -->
        <!-- ====================== -->
        <tfoot>
            <tr>
                <td colspan="3" style="text-align:right;">Total de Licenças:</td>
                <td colspan="3">{{ $data['licenses']->count() }}</td>
            </tr>

            <tr>
                <td colspan="3" style="text-align:right; font-weight:bold;">Total de Custo:</td>
                <td colspan="3">{{ number_format($data['totalCusto'], 2, ',', '.') }} Kz</td>
            </tr>
        </tfoot>

    </table>

@endsection


