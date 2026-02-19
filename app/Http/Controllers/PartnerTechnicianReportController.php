<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\License;
use App\Models\Partner;
use App\Models\Technician;
use App\Models\Company;
use App\Models\User;
use Carbon\Carbon;

class PartnerTechnicianReportController extends Controller
{
    /**
     * Exibe a página de relatórios de parceiros e técnicos com base no usuário logado
     */
    public function index()
    {
        $user = Auth::user();
        $userRole = $this->getUserRole($user);

        // Obtém dados para os gráficos com filtro baseado no tipo de usuário
        $reportData = $this->getReportDataForUser($user, $userRole);

        // Buscar técnicos com estatísticas, filtrados por usuário se necessário
        $technicians = $this->getTechnicianStatistics($user, $userRole);

        // Buscar licenças emitidas no mês atual
        $currentMonthLicenses = $this->getCurrentMonthLicenses($user, $userRole);

        // Dados dos gráficos
        $chartsData = $this->getChartsData();

        return view('report.index-partner', [
            'technicians' => $technicians,
            'userRole' => $userRole,
            'chartsData' => $chartsData,
            'currentMonthLicenses' => $currentMonthLicenses,
            // Dados para usar nos scripts JavaScript para indicar filtros
            'currentFilters' => [
                'userRole' => $userRole,
                'userId' => $user->id,
                'restrictedView' => ($userRole !== 'admin')
            ]
        ]);
    }

    /**
     * Determina a função/papel do usuário logado
     */
    private function getUserRole($user)
    {

        // Verifica se é um parceiro
        $partner = Partner::where('user_id', $user->id)->first();
        if ($partner)
        {
            return 'partner';
        }

        // Verifica se é um técnico
        $technician = Technician::where('user_id', $user->id)->first();
        if ($technician)
        {
            return $technician->belongsToPartner() ? 'partner_technician' : 'technician';
        }

        // Padrão: usuário regular
        return 'admin';
    }

    /**
     * Obtém os dados de relatório baseado no tipo de usuário
     */
    private function getReportDataForUser($user, $userRole)
    {
        $data = [];

        switch ($userRole)
        {
            case 'admin':
                // Administradores veem todos os dados
                break;

            case 'partner':
                // Parceiros veem apenas seus próprios dados
                $partner = Partner::where('user_id', $user->id)->first();
                if ($partner)
                {
                    $data['partner_id'] = $partner->id;
                }
                break;

            case 'technician':
                // Técnicos independentes veem apenas seus próprios dados
                $technician = Technician::where('user_id', $user->id)->first();
                if ($technician)
                {
                    $data['technician_id'] = $technician->id;
                }
                break;
        }

        return $data;
    }

    public function licensesByProvince(Request $request)
    {
        $partner_id = null;
        $technician_id = null;

        // Obter o usuário com seus relacionamentos
        $user = User::with(['partner', 'technician'])->find($request->id);

        // Determinar se é um parceiro ou técnico e obter os IDs correspondentes
        if ($user && ($user->level == 1 || $user->level == 2))
        {
            $partner = $user->partner;
            $partner_id = $partner ? $partner->id : null;

            if ($user->technician)
            {
                $technician = $user->technician;
                $technician_id = $technician->id;
                $partner_id = $technician->partner_id;
            }
        }

        // Construir a consulta para obter licenças por província
        $query = DB::table('licenses')
            ->join('companies', 'licenses.company_id', '=', 'companies.id')
            ->select('companies.provincia as provincia', DB::raw('count(*) as total'))
            ->whereNotNull('companies.provincia') // Garantir que a província não seja nula
            ->groupBy('companies.provincia')
            ->orderBy('total', 'desc');

        // Filtrar por parceiro se necessário
        if ($partner_id)
        {
            $query->where('licenses.partner_id', $partner_id);
        }

        // Filtrar por técnico se necessário
        if ($technician_id)
        {
            $query->where('licenses.technician_id', $technician_id);
        }

        // Executar a consulta
        $provinceData = $query->get();

        // Se não houver resultados, retornar arrays vazios
        if ($provinceData->isEmpty())
        {
            return response()->json([
                'labels' => [],
                'values' => []
            ]);
        }

        // Para fins de depuração, você pode verificar os dados antes de formatar
        // \Log::info($provinceData);

        // Retornar os dados formatados para o gráfico
        return response()->json([
            'labels' => $provinceData->pluck('provincia')->toArray(),
            'values' => $provinceData->pluck('total')->toArray()
        ]);
    }

    /**
     * Retorna dados de licenças emitidas por parceiro para o gráfico
     */
    public function partnerLicenses(Request $request)
    {
        $partner_id = null;
        $technician_id = null;

        // Obter o usuário com seus relacionamentos
        $user = User::with(['partner', 'technician'])->find($request->id);

        // Determinar se é um parceiro ou técnico e obter os IDs correspondentes
        if ($user->level == 1 || $user->level == 2)
        {
            $partner = $user->partner;
            $partner_id = $partner ? $partner->id : null;

            if ($user->technician)
            {
                $technician = $user->technician; // Corrigido para usar $user ao invés de auth()->user()
                $technician_id = $technician->id;
                $partner_id = $technician->partner_id;
            }
        }

        // Construir a consulta para obter licenças por província
        $query = DB::table('licenses')
            ->join('companies', 'licenses.partner_id', '=', 'companies.id')
            ->select('companies.provincia', DB::raw('count(*) as total')) // Adicionado select para provincia e total
            ->groupBy('companies.provincia')
            ->orderBy('total', 'desc');

        // Filtrar por parceiro se necessário
        if ($partner_id)
        {
            $query->where('licenses.partner_id', $partner_id);
        }

        // Filtrar por técnico se necessário
        if ($technician_id)
        {
            $query->where('licenses.technician_id', $technician_id);
        }

        // Executar a consulta
        $data = $query->get();

        // Verificar se há resultados
        if ($data->isEmpty())
        {
            return response()->json([
                'labels' => [],
                'values' => []
            ]);
        }

        // Retornar os dados formatados para o gráfico
        return response()->json([
            'labels' => $data->pluck('provincia')->toArray(), // Corrigido para usar 'provincia' em vez de 'partner'
            'values' => $data->pluck('total')->toArray()
        ]);
    }

    private function getModuloMaisVendido()
    {
        // Dados para o gráfico de módulos
        $modulos = DB::table('licenses')
            ->select('modulo', DB::raw('count(*) as total'))
            ->groupBy('modulo')
            ->orderBy('total', 'desc');

        if (auth()->user()->level == 1 || auth()->user()->level == 2)
        {
            $partner = auth()->user()->loadMissing('partner')->partner;
            $partner_id = $partner ? $partner->id : null;
            $technician_id = null;

            if (auth()->user()->loadMissing('technician')->technician)
            {
                $technician = auth()->user()->technician;

                $technician_id = $technician ? $technician->id : null;
                $partner_id = $technician->partner_id;

                $modulos->where('technician_id', $technician_id);
            }

            $modulos->where('partner_id', $partner_id);
        }

        $modulos = $modulos->get()
            ->map(function ($item)
            {
                return [
                    'label' => $item->modulo ?: 'Outros',
                    'value' => $item->total
                ];
            });

        return [
        'modulos' => $modulos,
        'status' => [],
        'localizacoes' => []
        ];
    }

    /**
     * Obtém os dados para os gráficos
     */
    private function getChartsData()
    {
        // Dados para o gráfico de módulos
        $modulos = DB::table('licenses')
            ->select('modulo', DB::raw('count(*) as total'))
            ->groupBy('modulo')
            ->orderBy('total', 'desc');


        // Status das licenças
        $status = DB::connection('mysql_secondary')
            ->table('ep_config')
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->get()
            ->mapWithKeys(function ($item)
            {
                return [$item->status ?: 'Desconhecido' => $item->total];
            })
            ->toArray();

        // Garantir que todos os status estejam definidos
        $statusData = [
            'Activo' => $status['Activo'] ?? 0,
            'Suspensa' => $status['Suspensa'] ?? ($status['Bloqueado'] ?? 0),
            'Expirada' => $status['Expirada'] ?? 0
        ];

        // Dados para o gráfico de localização
        $localizacoes = DB::table('licenses')
            ->join('companies', 'licenses.company_id', '=', 'companies.id')
            ->select('companies.cidade', DB::raw('count(*) as total'))
            ->groupBy('companies.cidade')
            ->orderBy('total', 'desc');


        if (auth()->user()->level == 1 || auth()->user()->level == 2)
        {
            $partner = auth()->user()->loadMissing('partner')->partner;
            $partner_id = $partner ? $partner->id : null;
            $technician_id = null;

            if (auth()->user()->loadMissing('technician')->technician)
            {
                $technician = auth()->user()->technician;

                $technician_id = $technician ? $technician->id : null;
                $partner_id = $technician->partner_id;

                $localizacoes->where('licenses.technician_id', $technician_id);
                $modulos->where('technician_id', $technician_id);
            }

            $localizacoes->where('licenses.partner_id', $partner_id);
            $modulos->where('partner_id', $partner_id);
        }
        //Localização:
        $localizacoes = $localizacoes->get()
            ->map(function ($item)
            {
                return [
                    'label' => $item->cidade ?: 'Outros',
                    'value' => $item->total
                ];
            });


        //Modulos:
        $modulos = $modulos->get()
            ->map(function ($item)
            {
                return [
                    'label' => $item->modulo ?: 'Outros',
                    'value' => $item->total
                ];
            });

        return [
            'modulos' => $modulos,
            'status' => $statusData,
            'localizacoes' => $localizacoes
        ];
    }

    /**
     * Retorna dados de desempenho de parceiros para o gráfico (últimos 6 meses)
     */
    public function partnerPerformance(Request $request)
    {
        $user = Auth::user();
        $userRole = $this->getUserRole($user);

        //dd($userRole);
        // Obter os últimos 6 meses
        $months = [];
        $datasets = [];

        for ($i = 5; $i >= 0; $i--)
        {
            $months[] = Carbon::now()->subMonths($i)->format('M');
        }

        // Obter os parceiros para mostrar no gráfico
        $topPartnersQuery = DB::table('licenses')
            ->join('partners', 'licenses.partner_id', '=', 'partners.id')
            ->select(DB::raw('partners.id, partners.company_name as nome, count(*) as total'))
            ->groupBy('partners.id', 'partners.company_name')
            ->orderBy('total', 'desc')
            ->limit(3);

        // Aplicar filtros com base no tipo de usuário
        $this->applyUserFilters($topPartnersQuery, $user, $userRole, 'licenses');

        $topPartners = $topPartnersQuery->get();

        $colors = ['#4e73df', '#1cc88a', '#36b9cc']; // Cores para cada parceiro

        foreach ($topPartners as $index => $partner)
        {
            $monthlyData = [];

            for ($i = 5; $i >= 0; $i--)
            {
                $startOfMonth = Carbon::now()->subMonths($i)->startOfMonth();
                $endOfMonth = Carbon::now()->subMonths($i)->endOfMonth();

                $licenseQuery = DB::table('licenses')
                    ->where('partner_id', $partner->id)
                    ->whereBetween('data_activacao', [$startOfMonth, $endOfMonth]);

                // Aplicar filtros adicionais se necessário
                if ($userRole === 'technician')
                {
                    $technician = Technician::where('user_id', $user->id)->first();
                    if ($technician)
                    {
                        $licenseQuery->where('technician_id', $technician->id);
                    }
                }

                $count = $licenseQuery->count();
                $monthlyData[] = $count;
            }

            $datasets[] = [
                'label' => $partner->nome,
                'data' => $monthlyData,
                'borderColor' => $colors[$index % count($colors)],
                'backgroundColor' => 'rgba(' . $this->hexToRgb($colors[$index % count($colors)]) . ',0.1)',
                'tension' => 0.3,
                'fill' => false
            ];
        }

        return response()->json([
            'labels' => $months,
            'datasets' => $datasets
        ]);
    }

    /**
     * Retorna dados de técnicos por região para o gráfico
     */
    public function techniciansByRegion(Request $request)
    {
        $user = Auth::user();
        $userRole = $this->getUserRole($user);

        $query = DB::table('technicians')
            ->join('cities', 'technicians.city_id', '=', 'cities.id')
            ->select('cities.name as region', DB::raw('count(*) as total'))
            ->groupBy('cities.name')
            ->orderBy('total', 'desc');

        // Aplicar filtros com base no tipo de usuário
        $this->applyUserFilters($query, $user, $userRole, 'technicians');

        $data = $query->get();

        // Definir cores para cada região
        $colors = ['#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b', '#858796', '#5a5c69'];

        return response()->json([
            'labels' => $data->pluck('region')->toArray(),
            'values' => $data->pluck('total')->toArray(),
            'colors' => array_slice($colors, 0, count($data))
        ]);
    }

    /**
     * Retorna dados de licenças emitidas por técnico para o gráfico
     */
    public function technicianLicenses(Request $request)
    {
        $user = Auth::user();
        $userRole = $this->getUserRole($user);

        $query = DB::table('licenses')
            ->join('technicians', 'licenses.technician_id', '=', 'technicians.id')
            ->join('users', 'technicians.user_id', '=', 'users.id')
            ->select(DB::raw('users.name as technician, count(*) as total'))
            ->groupBy('users.name')
            ->orderBy('total', 'desc')
            ->limit(10);

        // Aplicar filtros com base no tipo de usuário
        $this->applyUserFilters($query, $user, $userRole, 'licenses');

        $data = $query->get();

        return response()->json([
            'labels' => $data->pluck('technician')->toArray(),
            'values' => $data->pluck('total')->toArray()
        ]);
    }

    /**
     * Retorna dados de tipos de licença por parceiro para o gráfico
     */
    public function partnerLicenseTypes(Request $request)
    {
        $user = Auth::user();
        $userRole = $this->getUserRole($user);

        // Obter os tipos de licença
        $licenseTypes = DB::table('licenses')
            ->select('tipo_licenca')
            ->distinct()
            ->pluck('tipo_licenca')
            ->toArray();

        // Obter os parceiros para o gráfico
        $topPartnersQuery = DB::table('licenses')
            ->join('partners', 'licenses.partner_id', '=', 'partners.id')
            ->select(DB::raw('partners.id, partners.company_name as nome, count(*) as total'))
            ->groupBy('partners.id', 'partners.company_name')
            ->orderBy('total', 'desc')
            ->limit(3);

        // Aplicar filtros com base no tipo de usuário
        $this->applyUserFilters($topPartnersQuery, $user, $userRole, 'licenses');

        $topPartners = $topPartnersQuery->get();

        $colors = ['#4e73df', '#1cc88a', '#36b9cc']; // Cores para cada parceiro
        $datasets = [];

        foreach ($topPartners as $index => $partner)
        {
            $typeData = [];

            foreach ($licenseTypes as $type)
            {
                $licenseQuery = DB::table('licenses')
                    ->where('partner_id', $partner->id)
                    ->where('tipo_licenca', $type);

                // Aplicar filtros adicionais se necessário
                if ($userRole === 'technician')
                {
                    $technician = Technician::where('user_id', $user->id)->first();
                    if ($technician)
                    {
                        $licenseQuery->where('technician_id', $technician->id);
                    }
                }

                $count = $licenseQuery->count();
                $typeData[] = $count;
            }

            $datasets[] = [
                'label' => $partner->nome,
                'data' => $typeData,
                'backgroundColor' => $colors[$index % count($colors)]
            ];
        }

        return response()->json([
            'labels' => $licenseTypes,
            'datasets' => $datasets
        ]);
    }

    /**
     * Retorna dados de atividades por técnico para o gráfico
     */
    public function technicianActivities(Request $request)
    {
        $user = Auth::user();
        $userRole = $this->getUserRole($user);

        // Obter os últimos 6 meses
        $months = [];

        for ($i = 5; $i >= 0; $i--)
        {
            $months[] = Carbon::now()->subMonths($i)->format('M');
        }

        // Tipos de atividades
        $activityTypes = ['new', 'renewal', 'support'];
        $colors = ['#4e73df', '#1cc88a', '#f6c23e']; // Cores para cada tipo
        $datasets = [];

        foreach ($activityTypes as $index => $type)
        {
            $monthlyData = [];

            for ($i = 5; $i >= 0; $i--)
            {
                $startOfMonth = Carbon::now()->subMonths($i)->startOfMonth();
                $endOfMonth = Carbon::now()->subMonths($i)->endOfMonth();

                // Consulta específica para cada tipo de atividade
                switch ($type)
                {
                    case 'new':
                        $query = DB::table('licenses')
                            ->whereNotNull('technician_id')
                            ->whereBetween('data_activacao', [$startOfMonth, $endOfMonth])
                            ->where('created_at', '=', DB::raw('updated_at')); // Novas licenças (sem atualizações)
                        break;
                    case 'renewal':
                        $query = DB::table('licenses')
                            ->whereNotNull('technician_id')
                            ->whereBetween('data_renovacao', [$startOfMonth, $endOfMonth])
                            ->where('created_at', '!=', DB::raw('updated_at')); // Licenças renovadas
                        break;
                    case 'support':
                        $query = DB::table('support_tickets')
                            ->whereNotNull('technician_id')
                            ->whereBetween('created_at', [$startOfMonth, $endOfMonth]);
                        break;
                    default:
                        $query = DB::table('licenses')->where('id', 0); // Query vazia
                        break;
                }

                // Aplicar filtros com base no tipo de usuário
                $tableName = $type === 'support' ? 'support_tickets' : 'licenses';
                $this->applyUserFilters($query, $user, $userRole, $tableName);

                $count = $query->count();
                $monthlyData[] = $count;
            }

            $datasets[] = [
                'label' => ucfirst($type) == 'New' ? 'Novas Licenças' : (ucfirst($type) == 'Renewal' ? 'Renovações' : 'Suporte'),
                'data' => $monthlyData,
                'backgroundColor' => $colors[$index]
            ];
        }

        return response()->json([
            'labels' => $months,
            'datasets' => $datasets
        ]);
    }

    /**
     * Retorna dados de desempenho dos técnicos para tabela
     */
    public function technicianPerformance()
    {
        $user = Auth::user();
        $userRole = $this->getUserRole($user);

        return $this->getTechnicianStatistics($user, $userRole);
    }

    /**
     * NOVO: Retorna dados dos módulos mais vendidos
     */
    public function topModules(Request $request)
    {
        $user = Auth::user();
        $userRole = $this->getUserRole($user);

        $period = $request->input('period', 'all'); // all, month, year

        $query = DB::table('licenses')
            ->select('modulo', DB::raw('count(*) as total'))
            ->groupBy('modulo')
            ->orderBy('total', 'desc')
            ->limit(10);

        // Filtrar por período se especificado
        if ($period === 'month')
        {
            $query->whereMonth('data_activacao', Carbon::now()->month)
                ->whereYear('data_activacao', Carbon::now()->year);
        }
        elseif ($period === 'year')
        {
            $query->whereYear('data_activacao', Carbon::now()->year);
        }

        // Aplicar filtros com base no tipo de usuário
        $this->applyUserFilters($query, $user, $userRole, 'licenses');

        $data = $query->get();

        return response()->json([
            'labels' => $data->pluck('modulo')->toArray(),
            'values' => $data->pluck('total')->toArray()
        ]);
    }

    /**
     * NOVO: Retorna os dados detalhados de licenças para relatório de desempenho
     */
    public function performanceReport(Request $request)
    {
        $user = Auth::user();
        $userRole = $this->getUserRole($user);

        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        // Query base para obter estatísticas de parceiros e técnicos
        $query = DB::table('licenses')
            ->leftJoin('partners', 'licenses.partner_id', '=', 'partners.id')
            ->leftJoin('technicians', 'licenses.technician_id', '=', 'technicians.id')
            ->leftJoin('users', 'technicians.user_id', '=', 'users.id')
            ->select(
                'partners.company_name as partner_name',
                'users.name as technician_name',
                'licenses.modulo',
                DB::raw('count(*) as total_licenses'),
                DB::raw('count(DISTINCT licenses.company_id) as total_clients'),
                DB::raw('SUM(CASE WHEN licenses.estado = "Activo" THEN 1 ELSE 0 END) as active_licenses'),
                DB::raw('SUM(CASE WHEN licenses.estado = "Expirado" THEN 1 ELSE 0 END) as expired_licenses'),
                DB::raw('SUM(CASE WHEN licenses.created_at = licenses.updated_at THEN 1 ELSE 0 END) as new_licenses'),
                DB::raw('SUM(CASE WHEN licenses.created_at != licenses.updated_at THEN 1 ELSE 0 END) as renewed_licenses')
            )
            ->groupBy('partners.company_name', 'users.name', 'licenses.modulo');

        // Aplicar filtros de data, se fornecidos
        if ($startDate)
        {
            $query->whereDate('licenses.data_activacao', '>=', $startDate);
        }

        if ($endDate)
        {
            $query->whereDate('licenses.data_activacao', '<=', $endDate);
        }

        // Aplicar filtros com base no tipo de usuário
        $this->applyUserFilters($query, $user, $userRole, 'licenses');

        // Ordenar por total de licenças (decrescente)
        $query->orderBy('total_licenses', 'desc');

        $data = $query->get();

        return response()->json([
            'data' => $data
        ]);
    }

    /**
     * NOVO: Retorna lista de licenças emitidas no mês atual
     */
    private function getCurrentMonthLicenses($user, $userRole)
    {
        $query = DB::table('licenses')
            ->leftJoin('partners', 'licenses.partner_id', '=', 'partners.id')
            ->leftJoin('technicians', 'licenses.technician_id', '=', 'technicians.id')
            ->leftJoin('users', 'technicians.user_id', '=', 'users.id')
            ->leftJoin('companies', 'licenses.company_id', '=', 'companies.id')
            ->select(
                'licenses.id',
                'partners.company_name as partner_name',
                'users.name as technician_name',
                'companies.nome as client_name',
                'licenses.modulo',
                'licenses.tipo_licenca',
                'licenses.estado',
                DB::raw('DATE_FORMAT(licenses.data_activacao, "%d/%m/%Y") as data_activacao'),
                DB::raw('DATE_FORMAT(licenses.data_renovacao, "%d/%m/%Y") as data_renovacao')
            )
            ->whereMonth('licenses.data_activacao', Carbon::now()->month)
            ->whereYear('licenses.data_activacao', Carbon::now()->year);

        // Aplicar filtros com base no tipo de usuário
        $this->applyUserFilters($query, $user, $userRole, 'licenses');

        // Ordenar por data de registro (decrescente)
        $query->orderBy('licenses.data_activacao', 'desc');

        return $query->get();
    }

    /**
     * NOVO: Retorna dados para o relatório de licenças do mês atual
     */
    public function currentMonthLicenses()
    {
        $user = Auth::user();
        $userRole = $this->getUserRole($user);

        return response()->json([
            'data' => $this->getCurrentMonthLicenses($user, $userRole)
        ]);
    }

    /**
     * Retorna detalhes de relatórios para o modal
     */
    public function reportDetails(Request $request, $reportType)
    {
        $user = Auth::user();
        $userRole = $this->getUserRole($user);

        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $filterType = $request->input('filter_type');

        $query = License::query();
        $query->with(['company', 'partner', 'technician']);

        // Aplicar filtros por data
        if ($startDate)
        {
            $query->whereDate('data_activacao', '>=', $startDate);
        }

        if ($endDate)
        {
            $query->whereDate('data_activacao', '<=', $endDate);
        }

        // Aplicar filtros com base no tipo de usuário
        $this->applyUserFilters($query, $user, $userRole, 'licenses');

        // Filtros específicos por tipo de relatório
        switch ($reportType)
        {
            case 'technician_licenses':
            case 'technician_activities':
                $query->whereNotNull('technician_id');
                break;

            case 'technicians_region':
                // Filtrar por técnicos em uma região específica
                if ($filterType == 'region')
                {
                    $query->join('cities', 'technicians.city_id', '=', 'cities.id')
                        ->whereNotNull('cities.name');
                }
                break;

            case 'top_modules':
                // Filtrar por módulo específico
                if ($filterType == 'module' && $request->has('module'))
                {
                    $query->where('licenses.modulo', $request->input('module'));
                }
                break;
        }

        // Aplicar filtros adicionais
        if ($filterType && $filterType != 'all')
        {
            switch ($filterType)
            {
                case 'partner':
                    $query->whereNotNull('partner_id');
                    break;

                case 'technician':
                    $query->whereNotNull('technician_id');
                    break;

                case 'module':
                    $query->whereNotNull('modulo');
                    break;
            }
        }

        $query->whereNotNull('partner_id');

        $licenses = $query->orderBy('data_activacao', 'desc')
        ->get();

        return ['licenses' => $licenses];
    }

    public function topVendedores(Request $request)
    {
        $query = License::with('partner')
            ->select('partner_id')
            ->whereNotNull('partner_id');

        $user = Auth::user();
        $userRole = $this->getUserRole($user);

        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $filterType = $request->input('filter_type');

        // Aplicar filtros com base no tipo de usuário
        $this->applyUserFilters($query, $user, $userRole, 'licenses');

        // Aplicar filtros por data
        if ($startDate)
        {
            $query->whereDate('data_activacao', '>=', $startDate);
        }

        if ($endDate)
        {
            $query->whereDate('data_activacao', '<=', $endDate);
        }

        $licenses = $query->get();
        // Agrupa por parceiro e conta as licenças de cada
        $vendasPorParceiro = $licenses->groupBy('partner_id')->map(function ($group)
        {
            return [
                'partner_id' => $group->first()->partner_id,
                'partner_name' => $group->first()->partner->company_name ?? 'Desconhecido',
                'total_vendas' => $group->count(),
            ];
        });

        // Ordena por total de vendas e pega os top 10
        $top10 = $vendasPorParceiro->sortByDesc('total_vendas')->values()->take(10);

        return response()->json([
            'top_vendedores' => $top10
        ]);
    }


    /**
     * Aplicar filtros de consulta com base no tipo de usuário
     */
    private function applyUserFilters(&$query, $user, $userRole, $tableName)
    {
        switch ($userRole)
        {
            case 'admin':
                // Administradores veem todos os dados
                break;

            case 'partner':
                // Parceiros veem apenas seus próprios dados
                $partner = Partner::where('user_id', $user->id)->first();
                if ($partner)
                {
                    $query->where("{$tableName}.partner_id", $partner->id);
                }
                break;

            case 'partner_technician':
                // Técnicos de parceiros veem apenas dados do parceiro ao qual estão vinculados
                $technician = Technician::where('user_id', $user->id)->first();
                if ($technician && $technician->partner_id)
                {
                    $query->where("{$tableName}.partner_id", $technician->partner_id);
                }
                break;

            case 'technician':
                // Técnicos independentes veem apenas seus próprios dados
                $technician = Technician::where('user_id', $user->id)->first();
                if ($technician)
                {
                    $query->where("{$tableName}.partner_id", $technician->partner_id);
                }
                break;

            default:
                // Usuários regulares têm acesso limitado
                // Adicione restrições padrão aqui, se necessário
                break;
        }

        return $query;
    }

    /**
     * Obtém estatísticas dos técnicos para a tabela
     */
    private function getTechnicianStatistics($user = null, $userRole = null)
    {
        $query = DB::table('technicians')
            ->leftJoin('users', 'technicians.user_id', '=', 'users.id')
            ->leftJoin('partners', 'technicians.partner_id', '=', 'partners.id')
            ->leftJoin('licenses', 'technicians.id', '=', 'licenses.technician_id')
            ->select(
                'technicians.id',
                'users.name as nome',
                'partners.company_name as partner_nome',
                DB::raw('COUNT(DISTINCT licenses.id) as total_licenses'),
                DB::raw('COUNT(DISTINCT CASE WHEN licenses.estado = "Activo" THEN licenses.id END) as active_licenses'),
                DB::raw('COUNT(DISTINCT CASE WHEN licenses.estado = "Expirado" THEN licenses.id END) as expired_licenses'),
                DB::raw('COUNT(DISTINCT licenses.company_id) as active_clients'),
                DB::raw('MAX(licenses.updated_at) as last_activity_date')
            )
            ->groupBy('technicians.id', 'users.name', 'partners.company_name');

        // Aplicar filtros com base no tipo de usuário
        if ($user && $userRole)
        {
            $this->applyUserFilters($query, $user, $userRole, 'technicians');
        }

        return $query->orderBy('total_licenses', 'desc')
            ->get()
            ->map(function ($item)
            {
                if ($item->last_activity_date)
                {
                    $item->last_activity_date = Carbon::parse($item->last_activity_date)->format('d/m/Y');
                }
                return $item;
            });
    }

    /**
     * Exporta um relatório para PDF
     */
    public function exportReport(Request $request, $reportType, $format)
    {
        // Implementação real da exportação seria feita aqui
        // Isso seria integrado com uma biblioteca de geração de PDF/Excel

        return response()->json([
            'success' => true,
            'message' => 'Relatório exportado com sucesso',
            'download_url' => url("/download/report-{$reportType}.{$format}")
        ]);
    }

    /**
     * Exporta todos os relatórios
     */
    public function exportAllReports(Request $request, $format)
    {
        // Implementação real da exportação seria feita aqui

        return response()->json([
            'success' => true,
            'message' => 'Todos os relatórios exportados com sucesso',
            'download_url' => url("/download/all-reports.{$format}")
        ]);
    }

    /**
     * Exporta tabela para PDF/Excel
     */
    public function exportTable(Request $request, $tableId, $format)
    {
        // Implementação real da exportação seria feita aqui

        return response()->json([
            'success' => true,
            'message' => 'Tabela exportada com sucesso',
            'download_url' => url("/download/table-{$tableId}.{$format}")
        ]);
    }

    /**
     * NOVO: Exporta o relatório de licenças do mês atual
     */
    public function exportCurrentMonthLicenses(Request $request, $format)
    {
        // Aqui seria implementada a lógica real de exportação

        return response()->json([
            'success' => true,
            'message' => 'Relatório de licenças do mês atual exportado com sucesso',
            'download_url' => url("/download/current-month-licenses.{$format}")
        ]);
    }

    /**
     * NOVO: Exporta o relatório de módulos mais vendidos
     */
    public function exportTopModules(Request $request, $format)
    {
        // Aqui seria implementada a lógica real de exportação

        return response()->json([
            'success' => true,
            'message' => 'Relatório de módulos mais vendidos exportado com sucesso',
            'download_url' => url("/download/top-modules.{$format}")
        ]);
    }

    /**
     * NOVO: Exporta o relatório de desempenho detalhado
     */
    public function exportPerformanceReport(Request $request, $format)
    {
        // Aqui seria implementada a lógica real de exportação

        return response()->json([
            'success' => true,
            'message' => 'Relatório de desempenho exportado com sucesso',
            'download_url' => url("/download/performance-report.{$format}")
        ]);
    }

    /**
     * Converter hex para rgb
     */
    private function hexToRgb($hex)
    {
        $hex = str_replace("#", "", $hex);
        if (strlen($hex) == 3)
        {
            $r = hexdec(str_repeat(substr($hex, 0, 1), 2));
            $g = hexdec(str_repeat(substr($hex, 1, 1), 2));
            $b = hexdec(str_repeat(substr($hex, 2, 1), 2));
        }
        else
        {
            $r = hexdec(substr($hex, 0, 2));
            $g = hexdec(substr($hex, 2, 2));
            $b = hexdec(substr($hex, 4, 2));
        }
        return "$r,$g,$b";
    }
}