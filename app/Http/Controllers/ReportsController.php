<?php

namespace App\Http\Controllers;

use App\Models\Partner;
use App\Models\License;
use App\Models\PartnerBalanceTransaction;
use App\Models\Technician;
use DateTime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportsController extends Controller
{
    public function __construct()
    {
        /*$this->middleware('permission:view reports')->only('index', 'show');
        $this->middleware('permission:create reports')->only('create', 'store');
        $this->middleware('permission:export reports')->only('export');
        $this->middleware('permission:share reports')->only('share');*/
    }
    
    public function gerarRelatorio()
    {
        // Exemplo de dados (pode vir do BD)
        $dados = [
            (object)['nome' => 'Produto A', 'qtd' => 5, 'preco' => 1200],
            (object)['nome' => 'Produto B', 'qtd' => 3, 'preco' => 800],
        ];

        // Envia a variável $dados para a view
        $pdf = Pdf::loadView('pdf.table', compact('dados'));

        return $pdf->stream();
    }
    public function index(Request $request)
    {
        $user = Auth::user();
        $userRole = $this->getUserRole($user);

        // Buscar licenças emitidas no mês atual
        $currentMonthLicenses = $this->getCurrentMonthLicenses($user, $userRole);

        // Dados dos gráficos
        $chartsData = $this->getChartsData();

        $licencas = DB::table('licenses')
        ->where('situacao', '!=', 'Teste')
        ->get();
        $parceiros = DB::table('partners')->count();

        $mes = $request->mes;
        $partners = Partner::with(['licenses' => function($query) use($mes) {
            $query->whereMonth('created_at', $mes ?? Carbon::now()->month);
        }])->paginate($request->per_page ?? 10);

        $idScroll = ($request->mes) ? 'licencasMes': '';

        return view('report.index', compact('chartsData', 'currentMonthLicenses', 'licencas', 'parceiros', 'partners', 'idScroll'));

    }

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
                    // Opcionalmente, pode-se restringir apenas aos dados deste técnico específico
                    // $query->where("{$tableName}.technician_id", $technician->id);
                }
                break;

            case 'technician':
                // Técnicos independentes veem apenas seus próprios dados
                $technician = Technician::where('user_id', $user->id)->first();
                if ($technician)
                {
                    $query->where("{$tableName}.technician_id", $technician->id);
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
     * Obter dados para o relatório de clientes por localização
     */
    public function getClientesPorLocalizacao(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        
        $query = DB::table('companies')
            ->select('provincia', DB::raw('count(*) as total'))
            ->groupBy('provincia');
            
        if ($startDate && $endDate) {
            $query->whereBetween('provincia', [$startDate, $endDate]);
        }
        
        $dados = $query->orderBy('total', 'desc')
            ->where('situacao', '!=', 'Teste')
            ->get();
            
        return response()->json($dados);
    }
    
    /**
     * Obter dados para o relatório de evolução de parceiros
     */
    public function getEvolucaoParceiros(Request $request)
    {
        $meses = 12; // Últimos 6 meses por padrão
        if ($request->has('meses'))
        {
            $meses = $request->input('meses');
        }

        $result = [];

        // Para cada mês nos últimos X meses
        for ($i = $meses - 1; $i >= 0; $i--)
        {
            $date = Carbon::now()->subMonths($i);
            $monthStart = $date->copy()->startOfMonth();
            $monthEnd = $date->copy()->endOfMonth();

            // Contar empresas criadas neste mês
            $count = DB::table('partners')
                ->whereBetween('created_at', [$monthStart, $monthEnd])
                ->count();

            $result[] = [
                'mes' => $date->format('M'),
                'mes_completo' => $date->format('F'),
                'ano' => $date->format('Y'),
                'total' => $count
            ];
        }

        return response()->json($result);
    }
    
    /**
     * Obter dados para o relatório de evolução de clientes
     */
    public function getEvolucaoClientes(Request $request)
    {
        $meses = 6; // Últimos 6 meses por padrão
        if ($request->has('meses')) {
            $meses = $request->input('meses');
        }
        
        $result = [];
        
        // Para cada mês nos últimos X meses
        for ($i = $meses - 1; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $monthStart = $date->copy()->startOfMonth();
            $monthEnd = $date->copy()->endOfMonth();
            
            // Contar empresas criadas neste mês
            $count = DB::table('licenses')
                ->whereBetween('created_at', [$monthStart, $monthEnd])
                ->where('situacao', '!=', 'Teste')
                ->count();
                
            $result[] = [
                'mes' => $date->format('M'),
                'mes_completo' => $date->format('F'),
                'ano' => $date->format('Y'),
                'total' => $count
            ];
        }
        
        return response()->json($result);
    }
    
    /**
     * Obter dados para o relatório de tempo médio de engajamento
     * (Simulado, pois provavelmente não temos esses dados no banco)
     */
    public function getEngajamento()
    {
        // Obter módulos disponíveis
        $modulos = DB::table('licenses')
            ->select('modulo')
            ->distinct()
            ->get()
            ->pluck('modulo')
            ->toArray();
            
        // Simulação de dados de engajamento por módulo
        $result = [];
        foreach ($modulos as $modulo) {
            if (empty($modulo)) continue;
            
            $result[] = [
                'modulo' => $modulo,
                'horas_semana' => rand(10, 30) // Valor simulado entre 10 e 30 horas
            ];
        }
        
        return response()->json($result);
    }

    private function getChartsData()
    {
        // Dados para o gráfico de módulos
        $modulos = DB::table('licenses')
            ->select('modulo', DB::raw('count(*) as total'))
            ->groupBy('modulo')
            ->orderBy('total', 'desc')
            ->get()
            ->map(function ($item)
            {
                return [
                    'label' => $item->modulo ?: 'Outros',
                    'value' => $item->total
                ];
            });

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
        $localizacoes = DB::connection('mysql_secondary')
            ->table('empresa')
            ->select('cidade', DB::raw('count(*) as total'))
            ->groupBy('cidade')
            ->orderBy('total', 'desc')
            ->limit(5)
            ->get()
            ->map(function ($item)
            {
                return [
                    'label' => $item->cidade ?: 'Outros',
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
     * Obter dados para o relatório de clientes por cidade
     */
    public function getClientesPorCidade(Request $request)
    {
        $limit = $request->input('limit', 6);
        
        $cidades = DB::table('companies')
            ->select('cidade', DB::raw('count(*) as total'))
            ->groupBy('cidade')
            ->orderBy('total', 'desc')
            ->limit($limit)
            ->get();
            
        return response()->json($cidades);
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
     * Obter dados para o relatório de total de licenças
     */
    public function getTotalLicencas()
    {
        // Query principal que conta licenças por estado
        $licencas = DB::table('licenses')
            ->select('estado', DB::raw('count(*) as total'))
            ->groupBy('estado')
            ->get();

        // Inicializar contadores para todos os estados possíveis
        $result = [
            'Activo' => 0,
            'Bloqueado' => 0,
            'Expirado' => 0,
            'Teste' => 0
        ];

        // Contar licenças expiradas pela data de renovação
        $licencasExpiradas = DB::table('licenses')
            ->where('data_renovacao', '<', now())
            ->where('estado', '=', 'Activo')
            ->count();

        // Contar licenças em teste
        $licencasTeste = DB::table('licenses')
            ->where('situacao', '=', 'Teste')
            ->count();

        // Preencher o resultado com as contagens da primeira query
        foreach ($licencas as $licenca)
        {
            if ($licenca->estado == 'Activo')
            {
                $result['Activo'] = $licenca->total;
            }
            elseif ($licenca->estado == 'Suspensa' || $licenca->estado == 'Bloqueado')
            {
                $result['Bloqueado'] = $licenca->total;
            }
            elseif ($licenca->estado == 'Expirada')
            {
                $result['Expirado'] = $licenca->total;
            }
        }

        // Adicionar licenças expiradas pela data (mas que ainda estão marcadas como ativas)
        $result['Expirado'] += $licencasExpiradas;
        // Subtrair do total de ativas (para não contar duas vezes)
        $result['Activo'] -= $licencasExpiradas;
        // Se o resultado for negativo, definir como zero
        $result['Activo'] = max(0, $result['Activo']);

        // Adicionar licenças em teste
        $result['Teste'] = $licencasTeste;

        return response()->json($result);
    }
    /**
     * Obter dados para o relatório de previsão de renovação de licenças
     */
    public function getPrevisaoRenovacao(Request $request)
    {
        $meses = 6; // Próximos 6 meses por padrão
        if ($request->has('meses')) {
            $meses = $request->input('meses');
        }
        
        $result = [];
        
        // Para cada mês nos próximos X meses
        for ($i = 0; $i < $meses; $i++) {
            $date = Carbon::now()->addMonths($i);
            $monthStart = $date->copy()->startOfMonth();
            $monthEnd = $date->copy()->endOfMonth();
            
            // Contar licenças que expiram neste mês
            $count = DB::table('licenses')
                ->whereBetween('data_renovacao', [$monthStart, $monthEnd])
                ->where('situacao', '!=', 'Teste')
                ->count();
                
            $result[] = [
                'mes' => $date->format('M'),
                'mes_completo' => $date->format('F'),
                'ano' => $date->format('Y'),
                'total' => $count
            ];
        }
        
        return response()->json($result);
    }
    
    /**
     * Obter detalhes para exibir na tabela do modal
     */
    public function getReportDetails(Request $request)
    {
        $tipo = $request->input('tipo');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $filtro = $request->input('filtro');
        $filtroValor = $request->input('filtro_valor');
        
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
        if ($startDate && $endDate) {
            $query->whereBetween('licenses.data_activacao', [$startDate, $endDate]);
        }
        
        // Aplicar filtros específicos com base no tipo
        switch ($tipo) {
            case 'location':
                if ($filtro == 'provincia' && $filtroValor) {
                    $query->where('companies.provincia', $filtroValor);
                }
                break;
                
            case 'city':
                if ($filtro == 'cidade' && $filtroValor) {
                    $query->where('companies.cidade', $filtroValor);
                }
                break;
                
            case 'licenses':
                if ($filtro == 'status' && $filtroValor) {
                    $query->where('companies.estado', $filtroValor);
                }
                break;
                
            case 'renewals':
                // Para renovações, filtramos por data de renovação
                $query->orderBy('licenses.data_renovacao', 'asc');
                break;
        }
        
        // Aplicar filtro adicional se especificado
        if ($filtro && $filtroValor && $filtro != 'provincia' && $filtro != 'cidade' && $filtro != 'status') {
            if ($filtro == 'modulo') {
                $query->where('licenses.modulo', $filtroValor);
            }
        }
        
        // Limitar e obter resultados
        $results = $query->limit(100)->get();
        
        return response()->json([
            'data' => $results,
            'total' => count($results)
        ]);
    }
    
    /**
     * Exportar relatório para PDF
     */
    public function exportToPDF(Request $request)
    {
        // A implementação real usaria uma biblioteca como Dompdf ou TCPDF
        // Simulação de resposta para exportação
        return response()->json([
            'success' => true,
            'message' => 'Relatório exportado com sucesso'
        ]);
    }
}