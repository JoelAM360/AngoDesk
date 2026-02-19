<?php

namespace App\Livewire;

use App\Models\Partner;
use App\Models\Proveniencia;
use Livewire\Attributes\Url;
use Livewire\Component;

class ProvenienciaReportTable extends Component
{
    #[Url]
    public $startDate;
    #[Url]
    public $endDate;


    public function resetFilters() {
        $this->startDate = null;
        $this->endDate = null;
    }

    public function render()
    {
        $queryTotal = Partner::query();

        if ($this->startDate && $this->endDate)
        {
            $queryTotal->whereBetween('created_at', [
                $this->startDate,
                $this->endDate
            ]);
        }

        $totalParceirosGeral = $queryTotal->count();

        $proveniencias = Proveniencia::with(['partners' => function ($q)
        {
            if ($this->startDate && $this->endDate)
            {
                $q->whereBetween('created_at', [
                    $this->startDate,
                    $this->endDate
                ]);
            }
        }])->get();

        return view('livewire.proveniencia-report-table', compact(
            'totalParceirosGeral',
            'proveniencias'
        ));
    }
}
