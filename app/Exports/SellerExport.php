<?php

namespace App\Exports;

use App\Models\Seller;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class SellerExport implements FromArray, WithHeadings
{
    protected $vendedores;
    protected $totalParceirosGeral;
    public function __construct(array $data)
    {
        $this->totalParceirosGeral = $data['totalParceirosGeral'];
        $this->vendedores = $data['vendedores'];
    }

    public function headings(): array
    {
        return ['Vendedor', 'Parceiro N2', 'Parceiro N1', 'Total de Parceiros', 'Percentagem'];
    }

    /* =====================
    LINHAS DO EXCEL
    ===================== */
    public function array(): array
    {

        return $this->vendedores->map(function ($vendedor)
        {
            $parceiros = $vendedor->partners;

            $total = $parceiros->count();

            // Contagem por nível do user do parceiro
            $n1 = $parceiros->where('user.level', 1)->count();
            $n2 = $parceiros->where('user.level', 2)->count();

            $percent = $this->totalParceirosGeral > 0
                ? ($total / $this->totalParceirosGeral) * 100
                : 0;

            return [
                $vendedor->name,
                $n2,
                $n1,
                $total,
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
