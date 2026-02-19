<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class LicencesEmitidasPorParceirosExport implements
    FromArray,
    WithHeadings,
    WithStyles,
    WithEvents
{
    protected $licenses;
    protected $totalCusto;

    public function __construct(array $data)
    {
        $this->licenses = $data['licenses'];
        $this->totalCusto = $data['totalCusto'];
    }

    /* =====================
        CABEÇALHO
    ===================== */
    public function headings(): array
    {
        return [
            'ID',
            'Parceiro',
            'Cliente',
            'Custo',
            'Tipo de Licença',
            'Status'
        ];
    }

    /* =====================
        LINHAS DO EXCEL
    ===================== */
    public function array(): array
    {
        return $this->licenses->map(function ($license)
        {
            return [
                $license->id,
                optional($license->partner)->company_name ?? '-',
                optional($license->company)->nome ?? '-',
                number_format($license->transaction->amount, 2, ',', '.') ?? 0,
                $license->tipo_licenca,
                $license->estado,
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

    /* =====================
        FORMATAÇÃO FINAL
    ===================== */
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event)
            {

                $sheet = $event->sheet->getDelegate();
                $lastRow = $sheet->getHighestRow();
                $lastColumn = $sheet->getHighestColumn();

                /* Auto size */
                foreach (range('A', $lastColumn) as $col)
                {
                    $sheet->getColumnDimension($col)->setAutoSize(true);
                }

                /* Bordas */
                $sheet->getStyle("A1:{$lastColumn}{$lastRow}")
                    ->getBorders()->getAllBorders()
                    ->setBorderStyle('thin');

                /* Custo formatado */
                $sheet->getStyle("D2:D{$lastRow}")
                    ->getNumberFormat()
                    ->setFormatCode('#,##0.00 "Kz"');

                /* Totais */
                $sheet->setCellValue("C" . ($lastRow + 2), 'Total de Licenças:');
                $sheet->setCellValue("D" . ($lastRow + 2), $lastRow - 1);

                $sheet->setCellValue("C" . ($lastRow + 3), 'Total de Custo:');
                $sheet->setCellValue("D" . ($lastRow + 3), $this->totalCusto);

                $sheet->getStyle("C" . ($lastRow + 2) . ":D" . ($lastRow + 3))
                    ->getFont()->setBold(true);
            }
        ];
    }
}
