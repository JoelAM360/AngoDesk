<?php

namespace App\Livewire;

use App\Models\Partner;
use App\Models\Seller;
use Livewire\Attributes\Url;
use Livewire\Component;

class VendedorReportTable extends Component
{
    #[Url]
    public $startDate;
    #[Url]
    public $endDate;



    public function render()
    {
        $totalParceirosGeral = Partner::whereHas('seller', function ($q)
        {
            if ($this->startDate && $this->endDate)
            {
                $q->whereBetween('created_at', [
                    $this->startDate,
                    $this->endDate
                ]);
            }
        })->count();


        $query = Seller::query();

        if ($this->startDate && $this->endDate)
        {
            $query->whereBetween('created_at', [
                $this->startDate,
                $this->endDate
            ]);
        }

        $vendedores = $query
            ->with('partners.user') // caso precise do nível N1/N2
            ->get();


        return view('livewire.vendedor-report-table', compact('totalParceirosGeral', 'vendedores'));
    }
}
