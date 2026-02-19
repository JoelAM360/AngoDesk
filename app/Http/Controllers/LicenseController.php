<?php

namespace App\Http\Controllers;

use App\Actions\License\EmitLicenseAction;
use App\Http\Requests\LicenseRequest;
use App\Http\Requests\ProcessarExtensaoRequest;
use App\Models\License;
use App\Models\Company;
use App\Models\LicenseANG;
use App\Models\Partner;

use App\Models\Technician;

use App\Services\LicenseAIService;
use App\Services\LicenseService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use DateTime;
use Exception;

use App\Services\PartnerBalanceService;

use Source\Api\Core\LicenciValid;

class LicenseController extends Controller
{
    private LicenciValid $licenciValid;
    protected $balanceService;
    protected $licenseService;
    protected $licenseServiceIA;
    protected $emitLicenseAction;

    public function __construct(
        LicenciValid $licenciValid,
        LicenseService $licenseService,
        LicenseAIService $licenseServiceIA,
        PartnerBalanceService $balanceService,
        EmitLicenseAction $emitLicenseAction
    ) {
        $this->licenciValid = $licenciValid;
        $this->balanceService = $balanceService;
        $this->licenseService = $licenseService;
        $this->licenseServiceIA = $licenseServiceIA;
        $this->emitLicenseAction = $emitLicenseAction;
        $this->middleware('permission:view licenses')->only('index', 'show');
        $this->middleware('permission:issue licenses')->only('create', 'store');
        $this->middleware('permission:renew licenses')->only('renew', 'processRenewal');
        $this->middleware('permission:block licenses')->only('toggleStatus');
        $this->middleware('permission:view license status')->only('status');
        $this->middleware('permission:view license reports')->only('reports');
    }

    public function index(Request $request)
    {
        $query = License::query();

        $query->with(['company', 'partner']);
        $licencas = $query->paginate(6);

        $iteration = $licencas->perPage()*$licencas->currentPage() - $licencas->perPage();
        return view('linceses.index', compact('licencas', 'iteration'));
    }


    public function indexLicencasDeTeste(Request $request)
    {
        
        $search = $request->input('search'); // Captura o texto pesquisado
        $partner_id = Partner::isPartner() ?? Technician::partnerOfTechnician()['partner_id'];

        $licencasRecentes = DB::connection('mysql_secondary')
            ->table('empresa')
            ->select(
                'ep_config.id_confi',
                'ep_config.modulo',
                'ep_config.parceiro',
                'ep_config.data_activacao',
                'ep_config.status',
                'empresa.*',
                'empresa.nome as empresa_nome',
                'empresa.id as empresa_id',
            )
            ->join('ep_config', 'empresa.id', '=', 'ep_config.cod_empresa')
            ->where('ep_config.situacao', 'Teste')
            ->where('ep_config.id_parceiro', $partner_id ?? 2)
            ->when($search, function ($query, $search)
            {
                $query->where(function ($q) use ($search)
                {
                    $q->where('empresa.nome', 'like', "%{$search}%")
                      ->orWhere('empresa.nif', 'like', "%{$search}%");
                });
            })
            ->orderBy('empresa.data', 'desc')
            ->paginate(10);

        return view('linceses.licencas-teste', compact('licencasRecentes'));
    }
    
    public function searchLicencasDeTeste(Request $request)
    {
        $search = $request->input('search');
        $partner_id = Partner::isPartner() ?? Technician::partnerOfTechnician()['partner_id'];

        $licencasRecentes = DB::connection('mysql_secondary')
            ->table('empresa')
            ->select(
                'ep_config.id_confi',
                'ep_config.modulo',
                'ep_config.parceiro',
                'ep_config.data_activacao',
                'ep_config.status',
                'empresa.*',
                'empresa.nome as empresa_nome',
                'empresa.id as empresa_id',
            )
            ->join('ep_config', 'empresa.id', '=', 'ep_config.cod_empresa')
            ->where('ep_config.situacao', 'Teste')
            ->where('ep_config.id_parceiro', $partner_id ??  2)
            ->when($search, function ($query, $search)
            {
                $query->where(function ($q) use ($search)
                {
                    $q->where('empresa.nome', 'like', "%{$search}%")
                      ->orWhere('empresa.nif', 'like', "%{$search}%");
                });
            })
            ->orderBy('empresa.nome')
            ->paginate(10);

        // Gera o HTML das linhas
        $html = view('layouts._partials.tabela_licencas', compact('licencasRecentes'))->render();

        return response()->json([
            'html' => $html,
            'pagination' => (string)$licencasRecentes->links(), // caso use paginação
        ]);
    }
    
    
    public function search(Request $request)
    {
       
        $search = $request->input('search');

        $query = License::query();

        $partner_id = Partner::isPartner() ?? Technician::partnerOfTechnician()['partner_id'];
        $technician_id = Technician::partnerOfTechnician()['technician_id'];

        if ($partner_id)
        {
            if ($technician_id)
            {
                $query->where('technician_id', $technician_id);
            }

            $query->where('partner_id', $partner_id);
        }
        $query->with(['company', 'partner']);

        // Pesquisa global (license + company + partner)
        if ($search)
        {
            $query->where(function ($q) use ($search)
            {
                // pesquisa nos campos da empresa
                $q->orWhereHas('company', function ($q) use ($search)
                {
                    $q->where('nome', 'like', "%{$search}%")
                      ->orWhere('nif', 'like', "%{$search}%");
                });

                $q->orWhereHas('partner', function ($q) use ($search)
                {
                    $q->where('company_name', 'like', "%{$search}%");
                });
            });
        }
        $licencas = $query->orderBy('created_at', 'desc')->paginate(10);

        // Gera o HTML das linhas
        $html = '';
        $html .= view('layouts._partials.card_licencas_system', compact('licencas'))->render();

        return response()->json([
            'html' => $html,
            'pagination' => (string)$licencas->links(), // caso use paginação
        ]);
    }


    /**
     * Mostra os detalhes de uma licença específica
     * 
     * @param int $id ID da licença
     * @return \Illuminate\View\View
     */
    public function show($id)
    {
        // Buscar uma licença específica
        $licenca = License::with(['company', 'partner'])->find($id);

        if (!$licenca)
            return redirect()->route('licencas.index')
                ->with('error', 'Licença não encontrada.');

        return view('linceses.show', compact('licenca'));
    }

    //Mostra o formulário para criar uma nova licença
    public function create()
    {
        $partner_id = Partner::isPartner() ?? Technician::partnerOfTechnician()['partner_id'];
        // Buscar todas as empresas para o dropdown
        $empresas = DB::connection('mysql_secondary')
            ->table('empresa')
            ->select('empresa.id', 'empresa.nome', 'empresa.nif')
            ->join('ep_config', 'empresa.id', '=', 'ep_config.cod_empresa')
            ->where('ep_config.situacao', 'Teste')
            ->where('ep_config.id_parceiro', $partner_id ?? 2)
            ->orderBy('nome')
            ->get();
            
        return view('linceses.create', compact('empresas'));
    }
    
    public function store(LicenseRequest $request)
    {
         $result = $this->emitLicenseAction->execute($request->validated());
        try {
           
            return redirect()
                ->back()
                ->with('success', $result['message']);

        } catch (Exception $e) {
            //Registrar Log :
            \Log::error("Erro ao emitir licença: " . $e->getMessage());
            
            //Enviar Um Email aos Devs
            
            return redirect()
                ->back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function tablePrices()
    {
        return view('linceses.table-prices');
    }
}