<?php

namespace App\Livewire;

use App\Models\License;
use Livewire\Attributes\Url;
use Livewire\Component;

class LicensesReportTable extends Component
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
        $query = License::query();
            if($this->startDate && $this->endDate) {
                $query->whereDate('created_at', '>=', $this->startDate);
                $query->whereDate('created_at', '<=', $this->endDate);
            }

        $licenses =$query->with(['transaction', 'partner', 'company'])
        ->whereHas('transaction')
        ->whereHas('partner')
        ->where('situacao', '!=', 'Teste')
        ->get();

        $totalCusto = 0;
        foreach ($licenses as $key => $license)
        {
            $totalCusto += $license->transaction->amount;
        }

        return view('livewire.licenses-report-table', compact('licenses', 'totalCusto'));
    }
}
