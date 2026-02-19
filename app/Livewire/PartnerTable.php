<?php

namespace App\Livewire;

use App\Models\City;
use App\Models\Partner;
use Livewire\Component;
use Livewire\WithPagination;

class PartnerTable extends Component
{
    use WithPagination;
    public $search = '';
    public $status;
    public $level;
    public $contract_status;
    public $city_id;
    public $paginate = 3;
    public $selectedPage = 1;

    public $style = 'list';

    protected $paginationTheme = 'bootstrap'; //Theme

    public function updatingSearch() {
        $this->resetPage();
    }

    public function updatingLevel()
    {
        $this->resetPage();
    }

    public function updatingContractStatus()
    {
        $this->resetPage();
    }

    public function updatingCityId()
    {
        $this->resetPage();
    }

    public function changePage($page) {
        $page = (int) $page;
        $this->setPage($page);
        $this->selectedPage = $page;
    }

    public function changeStyleList($style) {
        $this->style = $style;
    }
    public function render()
    {
        $query = Partner::query()->with(['user', 'city', 'seller']);
        $cities = City::orderBy('name')->get();

        // Aplicar filtro de pesquisa
        if ($this->search)
        {
            $searchTerm = '%' . $this->search . '%';
            $query->where(function ($q) use ($searchTerm)
            {
                $q->where('company_name', 'like', $searchTerm)
                  ->orWhere('responsible_name', 'like', $searchTerm)
                  ->orWhere('nif', 'like', $searchTerm)
                  ->orWhere('phone_company', 'like', $searchTerm)
                  ->orWhereHas('user', function ($userQuery) use ($searchTerm)
                  {
                      $userQuery->where('email', 'like', $searchTerm)
                               ->orWhere('phone', 'like', $searchTerm);
                  })

                  ->orWhereHas('proveniencia', function ($provenienciaQuery) use ($searchTerm)
                  {
                      $provenienciaQuery->where('nome', 'like', $searchTerm);
                  })

                  ->orWhereHas('seller', function ($query) use ($searchTerm)
                  {
                      $query->where('name', 'like', $searchTerm);
                  });
            });
        }

        // Filtrar por status, se especificado
        if ($this->status)
        {
            if ($this->status === 'active')
            {
                // Substituindo o método active() não existente
                $query->where('is_active', true);
            }
            elseif ($this->status === 'inactive')
            {
                // Substituindo o método inactive() não existente
                $query->where('is_active', false);
            }
        }

        // Filtrar por level, se especificado
        if ($this->level)
        {
            $level = $this->level;
            $query->whereHas('user', function ($q) use ($level)
            {
                $q->where('level', $this->level);
            });
        }

        // Filtrar por cidade, se especificado
        if ( $this->city_id)
        {
            $query->where('city_id', $this->city_id);
        }

        // Filtrar por status do contrato, se especificado
        if ( $this->contract_status)
        {
            $now = now();

            if ($this->contract_status === 'active')
            {
                $query->whereNotNull('contract_start_date')
                      ->whereNotNull('contract_end_date')
                      ->where('contract_start_date', '<=', $now)
                      ->where('contract_end_date', '>=', $now);
            }
            elseif ($this->contract_status === 'expiring')
            {
                $thirtyDaysFromNow = $now->copy()->addDays(30);
                $query->whereNotNull('contract_start_date')
                      ->whereNotNull('contract_end_date')
                      ->where('contract_start_date', '<=', $now)
                      ->where('contract_end_date', '>=', $now)
                      ->where('contract_end_date', '<=', $thirtyDaysFromNow);
            }
            elseif ($this->contract_status === 'expired')
            {
                $query->whereNotNull('contract_start_date')
                      ->whereNotNull('contract_end_date')
                      ->where('contract_end_date', '<', $now);
            }
            elseif ($this->contract_status === 'scheduled')
            {
                $query->whereNotNull('contract_start_date')
                      ->whereNotNull('contract_end_date')
                      ->where('contract_start_date', '>', $now);
            }
            elseif ($this->contract_status === 'none')
            {
                $query->where(function ($q)
                {
                    $q->whereNull('contract_start_date')
                      ->orWhereNull('contract_end_date');
                });
            }
        }

        // Ordenar do mais recente para o mais antigo
        $query->orderBy('company_name');

        // Paginar os resultados
        $partners = $query->paginate($this->paginate);
        $this->selectedPage = $partners->currentPage();
        $iteration = $partners->perPage()*$partners->currentPage() - $partners->perPage();

        return view('livewire.partner-table', compact('partners', 'cities', 'iteration'));
    }
}
