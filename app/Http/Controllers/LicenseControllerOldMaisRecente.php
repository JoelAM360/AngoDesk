<?php

namespace App\Http\Controllers;

use App\Http\Requests\LicenseRequest;
use App\Http\Requests\ProcessarExtensaoRequest;
use App\Models\License;
use App\Models\Company;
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

    public function index()
    {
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
        $licencas = $query->orderBy('created_at', 'desc')->get();

        // Passando os dados para a view
        return view('linceses.index', compact('licencas'));
    }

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
        // Buscar todas as empresas para o dropdown
        $empresas = DB::connection('mysql_secondary')
            ->table('empresa')
            ->select('id', 'nome', 'nif')
            ->orderBy('nome')
            ->get();

        return view('linceses.create', compact('empresas'));
    }

    //Emitir nova licença:
    public function store(LicenseRequest $request)
    {
        $partner_id = Partner::isPartner() ?? Technician::partnerOfTechnician()['partner_id'];
        $technician_id = Technician::partnerOfTechnician()['technician_id'];

        //Validar os dados do formulário:
        $data = $request->validated();

        //Preço Licença:
        $licenseCost = $this->licenseService->priceLicence(auth()->user()->level) ?? 0;

        // Verificar saldo do parceiro antes de emitir a licença
        if ($partner_id)
        {
            $partner = Partner::find($partner_id);
            if ($partner && $partner->requiresBalance())
            {
                if ($partner->balance_free == 0)
                {
                    // Verificar se o parceiro tem saldo suficiente
                    if (!$this->balanceService->canEmitLicense($partner, $licenseCost))
                    {
                        return redirect()->route('licencas.create')
                            ->with('error', 'Saldo insuficiente para emitir a licença. Saldo atual: ' . $partner->formatted_balance . '. Custo da licença: AOA ' . number_format($licenseCost, 2, ',', '.'))
                            ->withInput();
                    }
                }
            }
        }

        //Processar os serviço:  
        $newLicense = $this->licenseService->generateLicense($data, $partner_id, $technician_id);

        $aux = $data['dias_custom'] ?? '';
        $data['dias_custom'] = 90; //3 meses
        $this->licenseServiceIA->createLicense($data);
        $data['dias_custom'] = $aux;
        // Deduzir saldo do parceiro após criar a licença
        if ($partner_id && $partner && $partner->requiresBalance() && $newLicense)
        {
            $this->balanceService->deductBalanceForLicense($partner, $licenseCost, 'Débito por emissão de licença do sistema');

            try
            {
            }
            catch (\Exception $e)
            {
                DB::rollBack();
                return redirect()->route('licencas.create')
                    ->with('error', 'Erro ao processar pagamento 2')
                    ->withInput();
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

        // Alternar entre Ativo e Suspenso
        $novoStatus = $licenca->estado === 'Activo' ? 'Bloqueado' : 'Activo';
        $licenca->estado = $novoStatus;
        // Atualizar o status da licença
        $licenca->save();

        $mensagem = $novoStatus === 'Activo' ? 'Licença ativada com sucesso.' : 'Licença bloqueada com sucesso.';

        return redirect()->route('licencas.index')
            ->with('success', $mensagem);
    }

    //View
    public function extend($id)
    {
        // Buscar a licença
        $licenca = License::with(['company', 'partner'])->find($id);
        $companyLegend = [];

        if (!$licenca)
        {
            return redirect()->route('licenses.index')
                ->with('error', 'Licença não encontrada.');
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

        //Preço Licença:
        $licenseCost = $this->licenseService->priceLicence(auth()->user()->level) ?? 0;

        // Verificar saldo do parceiro antes de emitir a licença
        if ($partner_id)
        {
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

        $newLicense = $this->licenseService->prolongarValidade($id, $days, false, $partner_id, $technician_id);

        // Deduzir saldo do parceiro após criar a licença
        if ($partner_id && $partner && $partner->requiresBalance() && $newLicense)
        {
            try
            {
                $this->balanceService->deductBalanceForLicense($partner, $licenseCost, 'Débito por extensão de licença do sistema');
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

        //Preço Licença:
        
        // Verificar saldo do parceiro antes de emitir a licença
        if ($partner_id)
        {
            $partner = Partner::find($partner_id);
            if ($partner && $partner->requiresBalance())
            {

                $licenseCost = $prices[auth()->user()->level] ?? 2000;
                // Verificar se o parceiro tem saldo suficiente
                if (!$this->balanceService->canEmitLicense($partner, $licenseCost))
                {
                    return redirect()->route('licencas.renew', $id)
                        ->with('error', 'Saldo insuficiente para renovar a licença. Saldo atual: ' . $partner->formatted_balance . '. Custo da licença: AOA ' . number_format($licenseCost, 2, ',', '.'))
                        ->withInput();
                }
            }
        }

        $newLicense = $this->licenseService->prolongarValidade($id, $days, true, $partner_id, $technician_id);

        // Deduzir saldo do parceiro após criar a licença
        if ($partner_id && $partner && $partner->requiresBalance() && $newLicense)
        {
            try
            {
                $this->balanceService->deductBalanceForLicense($partner, $licenseCost, 'Débito por renovação de licença do sistema');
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
}