<!doctype html>
<html lang="pt">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Relatório Térmico 80mm</title>

    <style>
        /* Página e margens (DOMPDF respeita @page) */
        @page {
            size: 72mm auto;
            /* largura = 72mm, altura automática */
            margin: 0mm;
        }

        html,
        body {
            margin: 0;
            padding: 0;
            font-family: "DejaVu Sans", "Arial", sans-serif;
            font-size: 10px;
            /* ajuste se precisar menor/grande */
            color: #000;
        }

        /* Container do ticket: usa a largura do papel */
        .ticket {
            width: 72mm;
            /* largura útil */
            padding: 4px 6px;
            /* pequenos espaçamentos */
            box-sizing: border-box;
        }

        /* Cabeçalho */
        .header {
            text-align: center;
            margin-bottom: 6px;
        }

        .logo {
            width: 40mm;
            max-width: 100%;
            margin: 0 auto 4px;
        }

        .company-name {
            font-weight: 700;
            font-size: 12px;
            letter-spacing: 0.5px;
        }

        .company-meta {
            font-size: 9px;
            margin-top: 2px;
        }

        .separator {
            border-bottom: 1px dashed #000;
            margin: 6px 0;
        }

        /* Corpo / Lista (relatório) */
        .body {
            margin-bottom: 6px;
        }

        table.items {
            width: 100%;
            border-collapse: collapse;
            font-size: 10px;
        }

        table.items thead th {
            text-align: left;
            font-weight: 700;
            font-size: 10px;
            padding-bottom: 4px;
        }

        table.items tbody td {
            padding: 3px 0;
            vertical-align: top;
        }

        .col-qty {
            width: 12mm;
        }

        /* quantidade */
        .col-desc {
            width: auto;
        }

        /* descrição */
        .col-amt {
            width: 20mm;
            text-align: right;
        }

        /* preço */

        .item-line {
            border-bottom: 1px dotted #bbb;
            padding-bottom: 2px;
            margin-bottom: 2px;
        }

        /* Totais */
        .totals {
            margin-top: 6px;
            width: 100%;
            font-weight: 700;
            font-size: 11px;
        }

        .totals .label {
            float: left;
        }

        .totals .value {
            float: right;
        }

        /* Rodapé */
        .footer {
            clear: both;
            margin-top: 10px;
            text-align: center;
            font-size: 9px;
            line-height: 1.2;
        }

        /* Pequenos ajustes para evitar quebra estranha em DOMPDF */
        .no-break {
            page-break-inside: avoid;
        }
    </style>
</head>

<body>
    <div class="ticket">

        <!-- CABEÇALHO -->
        <div class="header no-break">
            <!-- opcional: substituir por <img src="data:image/..." class="logo" /> -->
            <div class="company-name">NOME DA EMPRESA</div>
            <div class="company-meta">Endereço • Tel: (000) 000 000</div>
            <div class="company-meta">Relatório: Vendas do Dia</div>
            <div style="font-size:9px; margin-top:4px;">Data: 2025-12-02 14:30</div>
        </div>

        <div class="separator"></div>

        <!-- CORPO / LISTA DE DADOS -->
        <div class="body no-break">
            <table class="items">
                <thead>
                    <tr>
                        <th class="col-qty">Qt</th>
                        <th class="col-desc">Descrição</th>
                        <th class="col-amt">Valor</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Repetir linhas conforme necessário -->
                    <tr class="item-line">
                        <td class="col-qty">1</td>
                        <td class="col-desc">Produto A longa descrição curta</td>
                        <td class="col-amt">1.200,00</td>
                    </tr>

                    <tr class="item-line">
                        <td class="col-qty">2</td>
                        <td class="col-desc">Produto B</td>
                        <td class="col-amt">2.000,00</td>
                    </tr>

                    <tr class="item-line">
                        <td class="col-qty">1</td>
                        <td class="col-desc">Serviço C</td>
                        <td class="col-amt">3.500,00</td>
                    </tr>
                </tbody>
            </table>

            <!-- Totais -->
            <div class="totals">
                <div>
                    <span class="label">Subtotal</span>
                    <span class="value">6.700,00</span>
                </div>
                <div style="clear:both;"></div>
                <div>
                    <span class="label">IVA (14%)</span>
                    <span class="value">938,00</span>
                </div>
                <div style="clear:both;"></div>
                <div style="margin-top:4px;">
                    <span class="label">TOTAL</span>
                    <span class="value">7.638,00</span>
                </div>
                <div style="clear:both;"></div>
            </div>
        </div>

        <div class="separator"></div>

        <!-- RODAPÉ -->
        <div class="footer no-break">
            <div>Obrigado pela preferência!</div>
            <div style="margin-top:4px;">Operador: Joel • Caixa: 01</div>
            <div style="margin-top:6px; font-size:8px;">Documento emitido eletronicamente — sem assinatura</div>
        </div>

    </div>
</body>

</html>