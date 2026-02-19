<?php

namespace App\Http\Controllers;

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

use App\Repositories\LicenseRepository;
use App\Repositories\CompanyRepository;
use App\Services\PartnerBalanceService;

use Source\Api\Core\LicenciValid;

class LicenseController extends Controller
{
    private LicenciValid $licenciValid;
    protected $balanceService;
    protected $licenseService;
    protected $licenseServiceIA;

    public function __construct(
        LicenciValid $licenciValid,
        LicenseService $licenseService,
        LicenseAIService $licenseServiceIA,
        PartnerBalanceService $balanceService
    ) {
        $this->licenciValid = $licenciValid;
        $this->balanceService = $balanceService;
        $this->licenseService = $licenseService;
        $this->licenseServiceIA = $licenseServiceIA;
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

        $partner_id = Partner::isPartner() ?? Technician::partnerOfTechnician()['partner_id'];
        $technician_id = Technician::partnerOfTechnician()['technician_id'];

        if ($partner_id)
        {
            $query->where('partner_id', $partner_id);
        }

        // Filtro pelo tipo de licença
        if ($request->filled('tipo'))
        {
            $query->where('tipo_licenca', $request->tipo);
        }

        // Pesquisa global (license + company + partner)
        if ($request->filled('search'))
        {
            $search = $request->search;

            $query->where(function ($q) use ($search)
            {
                // pesquisa nos campos da empresa
                $q->orWhereHas('company', function ($q) use ($search)
                {
                    $q->where('nome', 'like', "%{$search}%")
                      ->orWhere('nome_proprietario', 'like', "%{$search}%")
                      ->orWhere('nif', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                      ->orWhere('cidade', 'like', "%{$search}%")
                      ->orWhere('endereco', 'like', "%{$search}%");
                });
            });
        }
        
        $query->where('situacao', "Producao");

        if ($request->filled('sort'))
        {
            if ($request->sort === 'recentes')
            {
                $query->orderBy('created_at', 'desc');
            }
            elseif ($request->sort === 'antigas')
            {
                $query->orderBy('created_at', 'asc');
            }
        }
        else
        {
            // padrão: mais recentes
            $query->orderBy('created_at', 'desc');
        }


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
    
    public function storeOld(LicenseRequest $request)
    {
        $partner_id = Partner::isPartner() ?? Technician::partnerOfTechnician()['partner_id'];
        $technician_id = Technician::partnerOfTechnician()['technician_id'];

        //Validar os dados do formulário:
        $data = $request->validated();
        
        if(isset($data['nif'])){
            //Verficar nif da empresa:
            $empresa = Company::with(['licenses' => function ($query)
            {
                $query->where('tipo_licenca', 'Web')
                    ->where('situacao', '!=','Teste');
            }])
            ->where('nif', $data['nif'])
            ->first();
            if ($empresa)
            {
                return redirect()
                ->route('licencas.create')
                ->withErrors([
                'nif' => 'NIF da empresa já existe no sistema.'
                ])
                ->withInput();

            }
        } 
        

        if($data['situacao'] == 'Producao'){
            //Divisor baseado na quantidade de dias:
            $dias = $data['dias'] ?? $data['dias_custom'];
            $user = auth()->user();

            //Preço Licença:
            if($dias == '730') {
                $licenseCost = $data['precoBase'];
            } else {
                $divisor = ['180' => 2, '365' => 1, '90' => 3, '30' => 4];
                $licenseCost = $this->licenseService->
                priceLicence($user->level,
                $data['dispositivos_permitidos']) / $divisor[$dias] ?? 0;
            }

            if ($partner_id)
            {
                // Verificar saldo do parceiro antes de emitir a licença
                $partner = Partner::find($partner_id);
                if ($partner)
                {
                    // Verificar se o parceiro tem saldo suficiente
                    if (!$this->balanceService->canEmitLicense($partner, $licenseCost))
                    {
                        return redirect()->route('licencas.create')
                            ->with('error', 'Saldo insuficiente para emitir a licença. Saldo atual: ' . $partner->formatted_balance . '. Custo da licença: AOA ' . number_format($licenseCost, 2, ',', '.'))
                            ->withInput();
                    }
                }
                else
                {
                    return redirect()->route('licencas.create')
                            ->with('error', 'Parceiro não encontrado!!')
                            ->withInput();
                }
            }

        } elseif($data['situacao'] == 'Teste'){
            $data['id_parceiro'] = $partner_id;
            $data['id_tecnico'] = $technician_id;
            $data['dias'] = 10; //10 dias para teste
        }

        
        //Processar os serviço:  
        $newLicense = $this->licenseService->generateLicense($data, $partner_id, $technician_id);
        if ($data['situacao'] !== 'Teste')
        {
            $aux = $data['dias_custom'] ?? '';
            $data['dias_custom'] = 90; //3 meses
            $data['empresa_id'] = $newLicense->company_id;

            #$this->licenseServiceIA->createLicense($data);
            $data['dias_custom'] = $aux;

            // Deduzir saldo do parceiro após criar a licença
            if ($partner_id && $partner && $partner->requiresBalance() && $newLicense)
            {
                try
                {
                    $this->balanceService->deductBalanceForLicense($partner, $licenseCost,$newLicense->id, 'Débito por emissão de licença do sistema');
                }
                catch (\Exception $e)
                {
                    DB::rollBack();
                    return redirect()->route('licencas.create')
                        ->with('error', 'Erro ao processar pagamento 2')
                        ->withInput();
                }
            }
        }

        return redirect()->route('licencas.show', $newLicense->id)->with('success', 'Licença emitida com sucesso.');

    }


    public function toggleStatus($id)
    {
        // Buscar a licença
        $licenca = License::find($id);

        if (!$licenca)
        {
            return redirect()->route('licenses.index')
                ->with('error', 'Licença não encontrada.');
        }
        
        $licencaAng = LicenseANG::where('cod_empresa', $licenca->cod_empresa)->first();
        if (!$licencaAng)
        {
            return redirect()->route('licenses.index')
                ->with('error', 'Licença não encontrada no Banco de Dados do ANGOMANAGE. Contacto o suporte técnico.');
        }
        
        // Alternar entre Ativo e Suspenso
        $novoStatus = $licenca->estado === 'Activo' ? 'Bloqueado' : 'Activo';
        $licenca->estado = $novoStatus;

        $licencaAng->status = $novoStatus;
        
        // Atualizar o status da licença
        $licenca->save();
        $licencaAng->save();

        //Supender ou Ativar a licença no sistema externo:
        $mensagem = $novoStatus === 'Activo' ? 'Licença ativada com sucesso.' : 'Licença bloqueada com sucesso.';

        return redirect()->route('licencas.index')
            ->with('success', $mensagem);
    }

    //View
    public function extend($id)
    {
        // Buscar a licença
        $licenca = License::with(['company', 'partner'])->find($id);
        $licencaAng = LicenseANG::with(['empresa'])->find($id);
        $companyLegend = [];

        if($licencaAng && !$licenca) {
            $licenca = $licencaAng;
            return redirect()->route('licenses.create', [
            'licencaAng' => $licencaAng->nif, 
            ])
                ->with('warning', "Atenção: Por favor, emita uma nova licença para enpresa: <strong>{$licencaAng->empresa->nome}({$licencaAng->empresa->nif})</strong>");
        }

        if (!$licenca)
        {
            return redirect()->route('licenses.index')
                ->with('error', 'Licença não encontrada. Atenção: a licença de teste para está empresa não podem ser extendidas, apenas renovadas.');
        }
        return view('linceses.extend', compact('licenca', 'companyLegend'));
    }

    //Processar Extensão:
    public function processExtend(ProcessarExtensaoRequest $request, $id)
    {
        $partner_id = Partner::isPartner() ?? Technician::partnerOfTechnician()['partner_id'];
        $technician_id = Technician::partnerOfTechnician()['technician_id'];

        $data = $request->validated();
        $days = $data['dias'] ?? $data['dias_custom'];
        $licenseCost = 0;

        // Verificar saldo do parceiro antes de emitir a licença
        if ($partner_id)
        {
            //Divisor baseado na quantidade de dias:
            $divisor = ['180' => 2, '365' => 1, '90' => 3, '30' => 4];
            //Preço Licença:
            $licenseCost = $this->licenseService->priceLicence(auth()->user()->level, $data['dispositivos_permitidos']) / $divisor[$days] ?? 0;
            
            $partner = Partner::find($partner_id);
            if ($partner && $partner->requiresBalance())
            {
                // Verificar se o parceiro tem saldo suficiente
                if (!$this->balanceService->canEmitLicense($partner, $licenseCost))
                {
                    return redirect()->route('licencas.extend', $id)
                        ->with('error', 'Saldo insuficiente para extender a licença. Saldo atual: ' . $partner->formatted_balance . '. Custo da licença: AOA ' . number_format($licenseCost, 2, ',', '.'))
                        ->withInput();
                }
            }
        }

        $newLicense = $this->licenseService->prolongarValidade($id, $days, false, $partner_id, $technician_id, $data['dispositivos_permitidos']);

        // Deduzir saldo do parceiro após criar a licença
        if ($partner_id && $partner && $partner->requiresBalance() && $newLicense)
        {
            try
            {
                $this->balanceService->deductBalanceForLicense($partner, $licenseCost, $newLicense->id,'Débito por extensão de licença do sistema');
            }
            catch (\Exception $e)
            {
                DB::rollBack();
                return redirect()->route('licencas.create')
                    ->with('error', 'Erro ao processar pagamento')
                    ->withInput();
            }
        }

        return redirect()->route('licencas.index')
                 ->with('success', 'Licença estendida com sucesso por ' . $days . ' dias.');
    }

    // Atualização do método de renovação para comparar com a emissão de nova licença
    public function renew($id)
    {
        $licenca = License::with(['company', 'partner'])->find($id);

        if (!$licenca)
            return redirect()->route('licencas.index')
                ->with('error', 'Licença não encontrada.');

        return view('linceses.renew', compact('licenca'));
    }

    //Processar Renovação:
    public function processRenew(ProcessarExtensaoRequest $request, $id)
    {
        $partner_id = Partner::isPartner() ?? Technician::partnerOfTechnician()['partner_id'];
        $technician_id = Technician::partnerOfTechnician()['technician_id'];

        $data = $request->validated();
        $days = $data['dias'] ?? $data['dias_custom'];
        $licenseCost = 0;

        // Verificar saldo do parceiro antes de emitir a licença
        if ($partner_id)
        {
            //Divisor baseado na quantidade de dias:
            $divisor = ['180' => 2, '365' => 1, '90' => 3, '30' => 4];
            $licenseCost = $this->licenseService->priceLicence(auth()->user()->level, $data['dispositivos_permitidos']) / $divisor[$days] ?? 0;
            $partner = Partner::find($partner_id);
            if ($partner && $partner->requiresBalance())
            {

                // Verificar se o parceiro tem saldo suficiente
                if (!$this->balanceService->canEmitLicense($partner, $licenseCost))
                {
                    return redirect()->route('licencas.renew', $id)
                        ->with('error', 'Saldo insuficiente para renovar a licença. Saldo atual: ' . $partner->formatted_balance . '. Custo da licença: AOA ' . number_format($licenseCost, 2, ',', '.'))
                        ->withInput();
                }
            }
        }

        $newLicense = $this->licenseService->prolongarValidade($id, $days, true, $partner_id, $technician_id, $data['dispositivos_permitidos']);

        // Deduzir saldo do parceiro após criar a licença
        if ($partner_id && $partner && $partner->requiresBalance() && $newLicense)
        {
            try
            {
                $this->balanceService->deductBalanceForLicense($partner, $licenseCost, $newLicense->id,'Débito por renovação de licença do sistema');
            }
            catch (\Exception $e)
            {
                DB::rollBack();
                return redirect()->route('licencas.create')
                    ->with('error', 'Erro ao processar pagamento')
                    ->withInput();
            }
        }

        return redirect()->route('licencas.index')
                 ->with('success', 'Licença renovado com sucesso por ' . $days . ' dias.');
    }

    // Remove a licença do sistema:
    public function destroy($id)
    {
        // Verifica se a licença existe
        $licenca = DB::connection('mysql_secondary')
            ->table('ep_config')
            ->where('id_confi', $id)
            ->first();

        if (!$licenca)
        {
            return redirect()->route('licencas.index')
                ->with('error', 'Licença não encontrada.');
        }

        // Excluir a licença
        DB::connection('mysql_secondary')
            ->table('ep_config')
            ->where('id_confi', $id)
            ->delete();

        return redirect()->route('licencas.index')
            ->with('success', 'Licença excluída com sucesso.');
    }

    public function tablePrices()
    {
        return view('linceses.table-prices');
    }
}