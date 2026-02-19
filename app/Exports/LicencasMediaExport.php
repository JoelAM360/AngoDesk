<?php

namespace App\Exports;

use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class LicencasMediaExport implements FromArray, WithHeadings
{
    protected $partners;
    public function __construct(array $data)
    {
        $this->partners = $data['partners'];
    }

    /* =====================
        CABEÇALHO
    ===================== */
    public function headings(): array
    {
        return [
            'ID',
            'Parceiro',
            'Média de Licenças',
            'Licenças Emitidas',
            'Dias Ativo',
        ];
    }

    /* =====================
        LINHAS DO EXCEL
    ===================== */
    public function array(): array
    {
        return $this->partners->map(function ($partner)
        {
            $days = Carbon::parse($partner->created_at)->diffInDays();
            return [
                $partner->id,
                $partner->company_name ?? '-',
                $days > 0 ? number_format(count($partner->licenses) / $days, 2) : 0,
                count($partner->licenses) ?? 0,
                $days
            ];
        })->toArray();
    }
}
