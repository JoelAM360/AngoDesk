<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ParceirosReportVendasExport implements FromArray, WithHeadings
{
    protected $partners;
    protected $totalPago;
    public function __construct(array $data)
    {
        $this->totalParceirosGeral = $data['totalPago'];
        $this->partners = $data['partners'];
    }

    public function headings(): array
    {
        return ['ID','Parceiro', 'Nível', 'Valor Pago', 'Dias Restantes', 'Início', 'Fim'];
    }

    /* =====================
LINHAS DO EXCEL
===================== */
    public function array(): array
    {

        return $this->partners->map(function ($partner)
        {
            $now = \Carbon\Carbon::now();
            $start = \Carbon\Carbon::parse($partner->contract_start_date);
            $end = \Carbon\Carbon::parse($partner->contract_end_date);
            $daysRemaining = $now->diffInDays($end, false);
            $isPast = $daysRemaining < 0;

            $days = abs($daysRemaining) . " " . $isPast ? '(expirado)' : 'dias';
            return [
                $partner->id,
                $partner->company_name,
                $partner->user->level == '1' ? "2" : "1",
                number_format($partner->price, 2, ',', '.') . "Kz",
                $days,
                $partner->contract_start_date->format('d/m/Y H:i'),
                $partner->contract_end_date->format('d/m/Y H:i')
            ];
        })->toArray();
    }

}
