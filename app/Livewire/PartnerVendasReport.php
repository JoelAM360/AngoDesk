<?php

namespace App\Livewire;

use App\Models\Partner;
use Carbon\Carbon;
use Livewire\Attributes\Url;
use Livewire\Component;

class PartnerVendasReport extends Component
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
        $query = Partner::query();

        if ($this->startDate && $this->endDate)
        {
            $start = Carbon::parse($this->startDate)->startOfDay();
            $end = Carbon::parse($this->endDate)->endOfDay();

            $query->whereBetween('contract_start_date', [$start, $end]);
        }

        $partners = $query->with('user')
         ->where('is_active', 1)
         ->where('has_accepted_terms', 1)
         ->get();

        $totalPago = 0;
        foreach ($partners as $value)
        {
            $totalPago += $value->price;
        }

        return view('livewire.partner-vendas-report', compact('partners', 'totalPago'));
    }
}
