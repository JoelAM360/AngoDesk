<?php

namespace App\Livewire;

use App\Models\Partner;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\Attributes\Url;

class LicencaMediaReportTable extends Component
{
    public $per_page = 10;

    #[Url]
    public $startDate2;

    #[Url]
    public $endDate2;

    public function render()
    {
        $query = Partner::query();
        if ($this->startDate2 && $this->endDate2)
        {
            $query->whereDate('created_at', '>=', $this->startDate2);
            $query->whereDate('created_at', '<=', $this->endDate2);
        }

        $partners = $query->with(['licenses' => function($q) {
            $q->where('situacao', '!=', 'Teste');
        }])->get();
        return view('livewire.licenca-media-report-table', compact('partners'));
    }
}
