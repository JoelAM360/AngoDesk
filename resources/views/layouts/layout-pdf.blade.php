<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <style>
        @page {
            size: A4;
            margin: 0;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 0;
            padding: 0;
            background: white;
        }

        /* Cabeçalho - aparece em todas as páginas */
        thead {
            display: table-header-group;
        }

        /* Rodapé - aparece em todas as páginas */
        tfoot {
            display: table-footer-group;
        }

        /* Evita quebra dentro das linhas */
        tbody tr {
            page-break-inside: avoid;
            break-inside: avoid;
        }

        /* Cabeçalho do documento */
        .document-header {
            text-align: center;
            padding: 20px;
            border-bottom: 2px solid #000;
            margin-bottom: 10px;
        }

        .document-header h2 {
            margin: 0 0 5px 0;
            font-size: 18px;
        }

        .document-header small {
            color: #555;
        }

        /* Tabela */
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 0 auto;
            page-break-inside: auto;
        }

        thead tr {
            background: #f2f2f2;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
            font-size: 11px;
        }

        th {
            font-weight: bold;
            background: #f2f2f2;
        }

        tbody tr:nth-child(even) {
            background: #fafafa;
        }

        tbody tr:hover {
            background: #f0f0f0;
        }

        /* Totais no rodapé da tabela */
        tfoot td {
            font-weight: bold;
            background: #e8e8e8;
            border-top: 2px solid #000;
        }

        tfoot tr:first-child td {
            border-top: 3px solid #000;
            padding-top: 10px;
        }

        /* Mensagem quando não há dados */
        .no-data {
            text-align: center;
            font-style: italic;
            color: #666;
        }

        /* Rodapé do documento */
        .document-footer {
            text-align: center;
            font-size: 10px;
            color: #666;
            margin-top: 20px;
            padding: 10px;
            border-top: 1px solid #ccc;
        }

        /* Container principal com padding */
        .container {
            padding: 20px;
            max-width: 1200px;
            margin: 0 auto;
        }

        /* Estilo para impressão */
        @media print {
            body {
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }

            .document-header {
                position: running(header);
            }

            thead {
                display: table-header-group;
            }

            tfoot {
                display: table-footer-group;
            }

            tbody tr {
                page-break-inside: avoid;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <!-- Cabeçalho do Documento -->
        <div class="document-header">
            <h2>{{ $title }}</h2>
            <small>Gerado em: {{ \Carbon\Carbon::now('Africa/Luanda')->format('d/m/Y H:i') }}</small>
        </div>

        @yield('content')
        <!-- Rodapé do Documento -->
        <div class="document-footer">
            <small>Documento gerado automaticamente pelo sistema ANGODESK</small>
        </div>
    </div>
</body>

</html>