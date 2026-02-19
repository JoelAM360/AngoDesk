<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 0;
            padding: 0;
        }

        /* Cabeçalho fixo */
        header {
            text-align: center;
            padding: 10px 0;
            border-bottom: 1px solid #000;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
        }

        /* Rodapé fixo */
        footer {
            text-align: center;
            font-size: 11px;
            border-top: 1px solid #000;
            padding: 5px 0;
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
        }

        /* Espaço para não sobrepor */
        .content {
            margin-top: 80px;
            margin-bottom: 50px;
        }

        /* Tabela */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th, td {
            border: 1px solid #000;
            padding: 6px;
            text-align: left;
        }

        th {
            background: #f2f2f2;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <header>
        <h2 style="margin:0;">RELATÓRIO DE DADOS</h2>
        <small>{{ \Carbon\Carbon::now('Africa/Luanda')->format('d/m/Y H:i') }}</small>
    </header>


    <footer>
        <small>Gerado automaticamente - Página <span class="page-number"></span></small>
    </footer>

    <div class="content">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Parceiro</th>
                    <th>Nível</th>
                    <th>Tempo de Contrato</th>
                    <th>Início</th>
                    <th>Fim</th>
                    <th>Valor Pago</th>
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
                    <tr>
                        <td>{{ $partner->id }}</td>
                        <td>{{ $partner->company_name }}</td>
                        <td>{{ $partner->user->level }}</td>
                        <td>{{ $partner->user->level }}</td>
                        <td>{{ $partner->contract_start_date->format('d/m/Y H:i') }}</td>
                        <td>{{ $partner->contract_end_date->format('d/m/Y H:i') }}</td>
                        <td>{{ $partner->price }}</td>
                    </tr>
                @endforeach
                @if (count($data['partners']) == 0)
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
                            <td colspan="2" style="text-align:right; font-weight:bold;">Total de Parceiros:</td>
                            <td colspan="2">{{ $data['partners']->count() }}</td>
                        </tr>
                    
                        <tr>
                            <td colspan="2" style="text-align:right; font-weight:bold;">Total de Valor Pago:</td>
                            <td colspan="2">{{ number_format($data['totalPago'], 2, ',', '.') }} Kz</td>
                        </tr>
                    </tfoot>
        </table>
    </div>

</body>
</html>
