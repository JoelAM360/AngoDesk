@forelse ($licencasRecentes as $licenca)
    @php
        $statusClass = match ($licenca->status)
        {
                'Activo' => 'success',
                'Suspensa', 'Bloqueado' => 'warning',
                'Expirada' => 'danger',
                default => 'secondary'
        };
    @endphp
    <tr>
        <td>{{ $licenca->id_confi }}</td>
        <td>{{ $licenca->empresa_nome }}</td>
        <td>{{ $licenca->nif }}</td>
        <td>{{ $licenca->parceiro }}</td>
        <td>{{ $licenca->modulo }}</td>
        <td>{{ date('d/m/Y', strtotime($licenca->data_activacao)) }}</td>
        <td><span class="badge bg-{{ $statusClass }}">{{ $licenca->status }}</span></td>
        <td>
            <div class="btn-group">
                <a href="{{ route('licencas.extend', $licenca->id_confi) }}" class="btn btn-sm btn-primary"><i
                        class="fas fa-eye"></i></a>
                <a href="{{ route('licencas.edit-empresa', $licenca->empresa_id) }}" class="btn btn-sm btn-info"><i
                        class="fas fa-building"></i></a>
                <a href="{{ route('licencas.edit-empresa', $licenca->empresa_id) }}" class="btn btn-sm btn-secondary"><i
                        class="fas fa-unlock"></i></a>
            </div>
        </td>
    </tr>
@empty
    <tr>
        <td colspan="8" class="text-center text-muted">Nenhuma licença encontrada</td>
    </tr>
@endforelse