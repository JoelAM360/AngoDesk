<?php

namespace App\Exports;

use App\Models\Proveniencia;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ProvenienciaExport implements FromArray, WithHeadings
{
    protected $proveniencias;
    protected $totalParceirosGeral;
    protected $percentTotalDosParceiro = 0;
    protected $totalProvenienciaDosParceiros = 0;

    public function __construct(array $data)
    {
        $this->totalParceirosGeral = $data['totalParceirosGeral'];
        $this->proveniencias = $data['proveniencias'];
    }

    public function headings(): array
    {
        return ['Proveniência', 'Total de Parceiros', 'Percentagem'];
    }

    /* =====================
    LINHAS DO EXCEL
    ===================== */

    public function array(): array
{
    $rows = [];

    $totalProvenienciaDosParceiros = 0;
    $percentTotalDosParceiro = 0;

    foreach ($this->proveniencias as $proveniencia) {

        $total = $proveniencia->partners->count();
        $totalProvenienciaDosParceiros += $total;

        $percent = $this->totalParceirosGeral > 0
            ? ($total / $this->totalParceirosGeral) * 100
            : 0;

        $percentTotalDosParceiro += $percent;

        $rows[] = [
            $proveniencia->nome,
            $total ?? '0',
            number_format($percent, 2, ',', '.') . '%',
        ];
    }

    /* =========================
        LINHA NÃO IDENTIFICADO
    ========================= */
    $rows[] = [
        'Não Identificado',
        max(0, $this->totalParceirosGeral - $totalProvenienciaDosParceiros) ?? "0",
        number_format(
            max(0, 100 - $percentTotalDosParceiro),
            2,
            ',',
            '.'
        ) . '%',
    ];

    return $rows;
}

    public function arrayOld(): array
    {

        return $this->proveniencias->map(function ($proveniencia)
        {
            $parceiros = $proveniencia->partners;
            $total = $parceiros->count();
            $this->totalProvenienciaDosParceiros += $total;

            $percent = $this->totalParceirosGeral > 0
                ? ($total / $this->totalParceirosGeral) * 100
                : 0;

            $this->percentTotalDosParceiro += $percent;
            return [
                $proveniencia->nome,
                $this->totalProvenienciaDosParceiros,
                number_format($percent, 2, ',', '.').'%',
            ];
        })->toArray();
    }

    /* =====================
        ESTILO DO HEADER
    ===================== */
    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true],
                'alignment' => ['horizontal' => 'center'],
            ],
        ];
    }

}
