@extends('layouts.layout-pdf')

@section('content')
    <table>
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
            @forelse ($data['partners'] as $partner)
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

@endsection