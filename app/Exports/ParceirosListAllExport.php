<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ParceirosListAllExport implements FromArray, WithHeadings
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
        return ['Parceiro', 'Responsável', 'Localização', 'NIF', 'Proveniência', 'Vendedor', 'Contrato', 'Nível', 'Status'];
    }

    /* =====================
    LINHAS DO EXCEL
    ===================== */
    public function array(): array
    {

        return $this->partners->map(function ($partner)
        {
            $textStatus = '';
            if ($partner->contract_start_date && $partner->contract_end_date)
            {
                $now = \Carbon\Carbon::now();
                $start = \Carbon\Carbon::parse($partner->contract_start_date);
                $end = \Carbon\Carbon::parse($partner->contract_end_date);
                $daysRemaining = $now->diffInDays($end);

                if ($now->lt($start))
                    $textStatus = "Agendado";
                elseif ($now->between($start, $end))
                    $textStatus = "Restante $daysRemaining dias";
                else
                    $textStatus = "Expirado";
            }
            else
                $textStatus = "N/A";

            return [
                $partner->company_name,
                $partner->responsible_name,
                $partner->city ? $partner->city->name : 'N/A',
                $partner->nif,
                $partner->proveniencia ? $partner->proveniencia->name : 'N/A',
                $partner->seller ? $partner->seller->name : 'N/A',
                $textStatus,
                $partner->user->level == '1' ? "2" : "1",

            ];
        })->toArray();
    }

}
