<?php

namespace App\Livewire;

use DB;
use Livewire\Component;
use Livewire\Attributes\Url;

class LicencasExpireReport extends Component
{
    public $per_page = 100;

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
        $startDate = $this->startDate;
        $endDate = $this->endDate;

        // Consulta base
        $query = DB::table('licenses')
            ->join('companies', 'companies.id', '=', 'licenses.company_id')
            ->select(
                'licenses.id',
                'companies.nome as cliente',
                'companies.cidade',
                'licenses.modulo',
                'licenses.data_activacao as data',
                'licenses.estado'
            );

        // Aplicar filtros de data se fornecidos
        if ($startDate && $endDate)
        {
            $query->whereBetween('licenses.data_activacao', [$startDate, $endDate]);
        }

        $query->orderBy('licenses.data_activacao', 'desc');
        
        // Limitar e obter resultados
        $licencas = $query->limit($this->per_page)->get();

        return view('livewire.licencas-expire-report', compact('licencas'));
    }
}
