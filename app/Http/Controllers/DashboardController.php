<?php

namespace App\Http\Controllers;

use App\Exports\UsersExport;
use App\Models\License;
use App\Models\Partner;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use DateTime;
use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Facades\Excel;

class DashboardController extends Controller
{
    public function __construct()
    {

    }
    public function index()
    {
        // Datas:
        $ontem = Carbon::yesterday();
        $inicioMes = Carbon::now()->startOfMonth();
        $fimMes = Carbon::now()->endOfMonth();

        // Dados das estatísticas
        $stats = $this->getStatistics();
        $hoje = $this->getLicencasDeHoje();
        $totalLicencas = $this->getLicencasDoMes();
        $totalLicencasAno = $this->getLicencasDoAno();


        // Licenças recentes
        $licencasRecentes = $this->getLicencasRecentes();

        //Parceiros recentes
        $parceirosRecentes = Partner::orderBy('created_at', 'desc')->limit(5)->get();

        // Parceiros de hoje
        $parceirosHoje = Partner::whereDate('created_at', Carbon::today())->count();

        // Licenças do Mes:
        $licencasMes = License::whereBetween('data_activacao', [$inicioMes, $fimMes])
             ->where('situacao', '!=', 'Teste')
            ->count();

        // Parceiros do Mes
        $parceirosMes = Partner::whereBetween('created_at', [$inicioMes, $fimMes])
            ->count();

        // Dados dos gráficos
        $chartsData = $this->getChartsData();

        // Empresas recentes
        $empresasRecentes = $this->getEmpresasRecentes();

        return view('dashboard.index', compact(
             'hoje',
            'totalLicencas',
            'totalLicencasAno',
            'stats',
            'licencasRecentes',
            'chartsData',
            'empresasRecentes',
            'parceirosHoje',
            'licencasMes',
            'parceirosMes',
            'parceirosRecentes'
        ));
    }

    /**
     * Obtém as estatísticas principais para os cards
     */
    private function getStatistics()
    {

        // Data de hoje
        $hoje = Carbon::today();
        $ontem = Carbon::yesterday();
        $inicioMes = Carbon::now()->startOfMonth();
        $fimMes = Carbon::now()->endOfMonth();
        $inicioMesAnterior = Carbon::now()->subMonth()->startOfMonth();
        $fimMesAnterior = Carbon::now()->subMonth()->endOfMonth();
        $inicioSemana = Carbon::now()->startOfWeek();

        $user = $this->isPartnetOrTechincain();

        // Licenças hoje
        $licencasHoje = License::whereDate('data_activacao', $hoje)
            ->where('situacao', '!=', 'Teste')
            ->count();
        #dd($licencasHoje);

        $licencasOntem = License::whereDate('data_activacao', $ontem)
            ->count();

        $percentLicencas = $licencasOntem > 0
            ? round((($licencasHoje - $licencasOntem) / $licencasOntem) * 100, 0)
            : 100;

        // Vendas do mês (simulando com base no número de licenças * 10000)
        $licencasMes = License::whereBetween('data_activacao', [$inicioMes, $fimMes])
            ->count();

        $licencasMesAnterior = License::whereBetween('data_activacao', [$inicioMesAnterior, $fimMesAnterior])
            ->count();

        $vendasMes = $licencasMes * 10000; // Simulação de valor em AOA
        $percentVendas = $licencasMesAnterior > 0
            ? round((($licencasMes - $licencasMesAnterior) / $licencasMesAnterior) * 100, 0)
            : 100;

        // Usuários ativos (empresas com licenças ativas)
        $usuariosAtivos = License::where('estado', 'Activo');

        // Parceiro:
        $usuariosAtivos->where('partner_id', $user['partner_id']);

        // Contar o número de usuários ativos
        $usuariosAtivos = $usuariosAtivos->count();


        $usuariosAtivosSemanaPassada = License::where('estado', 'Activo')
            ->whereDate('updated_at', '<', $inicioSemana)
            ->count('cod_empresa');

        $percentUsuariosAtivos = $usuariosAtivosSemanaPassada > 0
            ? round((($usuariosAtivos - $usuariosAtivosSemanaPassada) / $usuariosAtivosSemanaPassada) * 100, 0)
            : 0;

        // Total de usuários do sistema (total de empresas)
        $totalUsuarios = DB::connection('mysql_secondary')
            ->table('empresa')
            ->count();

        return [
            'licencas_diarias' => [
                'valor' => $licencasHoje,
                'percent' => $percentLicencas,
                'width' => min(abs($percentLicencas), 100)
            ],
            'vendas_mes' => [
                'valor' => $vendasMes,
                'percent' => $percentVendas,
                'width' => min(abs($percentVendas), 100)
            ],
            'usuarios_ativos' => [
                'valor' => $usuariosAtivos,
                'percent' => $percentUsuariosAtivos,
                'width' => min(abs($percentUsuariosAtivos), 100)
            ],
            'total_usuarios' => [
                'valor' => $totalUsuarios,
                'percent' => 0,
                'width' => 50
            ]
        ];
    }

    private function isPartnetOrTechincain()
    {
        $partner_id = null;
        $technician_id = null;
        if (auth()->user()->level == 1 || auth()->user()->level == 2)
        {
            $partner = auth()->user()->loadMissing('partner')->partner;
            $partner_id = $partner ? $partner->id : null;

            if (auth()->user()->loadMissing('technician')->technician)
            {
                $technician = auth()->user()->technician;

                $technician_id = $technician ? $technician->id : null;
                $partner_id = $technician->partner_id;
            }

        }

        return compact('partner_id', 'technician_id');
    }

    public function ajuda()
    {
        $partner = auth()->user()->partner;
        return view('partner.help', compact('partner'));
    }

    /**
     * Obtém as licenças mais recentes
     */
    private function getLicencasRecentes($limit = 5)
    {
        $user = $this->isPartnetOrTechincain();
        $query = License::with(['company', 'partner'])
            ->orderBy('data_activacao', 'desc')
            ->limit($limit);
        //Parceiro:
        $query->where('partner_id', $user['partner_id']);

        return $query->get();
    }

    private function getLicencasDeHoje()
    {
        $user = $this->isPartnetOrTechincain();
        // Início e fim do dia de hoje
        $inicioHoje = date('Y-m-d 00:00:00');
        $fimHoje = date('Y-m-d 23:59:59');

        $query = License::whereBetween('data_activacao', [$inicioHoje, $fimHoje])
            ->orderBy('data_activacao', 'desc');
        //Parceiro:
        $query->where('partner_id', $user['partner_id']);
        $query->where('situacao', '!=', 'Teste');
        return $query->get();
    }

    private function getLicencasDoMes()
    {
        $user = $this->isPartnetOrTechincain();
        // Obter o primeiro e último dia do mês atual
        $primeiroDiaMes = date('Y-m-01 00:00:00'); // Primeiro dia do mês atual
        $ultimoDiaMes = date('Y-m-t 23:59:59');   // Último dia do mês atual

        $query = License::with(['company'])
            ->whereBetween('data_activacao', [$primeiroDiaMes, $ultimoDiaMes])
            ->where('partner_id', $user['partner_id'])
             ->where('situacao', '!=', 'Teste')
            ->orderBy('data_activacao', 'desc');

        return $query->get();
    }

    private function getLicencasDoAno()
    {
        $user = $this->isPartnetOrTechincain();

        // Obter o primeiro e último dia do ano atual com Carbon
        $primeiroDiaAno = Carbon::now()->startOfYear()->toDateTimeString();
        $ultimoDiaAno = Carbon::now()->endOfYear()->toDateTimeString();

        $query = License::with(['company'])
            ->whereBetween('data_activacao', [$primeiroDiaAno, $ultimoDiaAno])
            ->where('situacao', '!=', 'Teste')
            ->where('partner_id', $user['partner_id'])
            ->orderBy('data_activacao', 'desc');

        return $query->get();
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
     * Obtém as empresas mais recentes
     */
    private function getEmpresasRecentes($limit = 5)
    {
        $empresas = DB::connection('mysql_secondary')
            ->table('empresa')
            ->select('id', 'nome', 'cidade', 'data')
            ->orderBy('data', 'desc')
            ->limit($limit)
            ->get();

        // Contar licenças para cada empresa
        foreach ($empresas as $empresa)
        {
            $empresa->licencas_count = DB::connection('mysql_secondary')
                ->table('ep_config')
                ->where('cod_empresa', $empresa->id)
                ->count();
        }

        return $empresas;
    }
}