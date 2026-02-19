<?php

namespace App\Http\Controllers;

use App\Models\Empresa;
use App\Models\LicenseAi;

//Repository
use App\Models\Partner;
use App\Models\Technician;
use App\Repositories\LicenseAIRepository;

//Service
use App\Services\LicenseAIService;

//LicenseAIRequest
use App\Http\Requests\LicenseAIRequest;
use App\Services\PartnerBalanceService;
use DB;
use Exception;
use Illuminate\Http\Request;

class LicenseAIController extends Controller
{
    protected $licenseRepository;
    protected $licenseService;
    protected $balanceService;
    /**
     * LicenseAIController constructor.
     */
    public function __construct(
        LicenseAIRepository $licenseRepository,
        LicenseAIService $licenseService,
        PartnerBalanceService $balanceService
    ) {
        $this->licenseRepository = $licenseRepository;
        $this->licenseService = $licenseService;
        $this->balanceService = $balanceService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $licenses = $this->licenseRepository->getAll(auth()->id(), $request);

        return view('license_ai.index', compact('licenses'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $partner_id = Partner::isPartner() ?? Technician::partnerOfTechnician()['partner_id'];
        $empresas = DB::connection('mysql_secondary')
            ->table('empresa')
            ->select('empresa.id', 'empresa.nome', 'empresa.nif')
            ->join('ep_config', 'empresa.id', '=', 'ep_config.cod_empresa')
            ->where('ep_config.id_parceiro', $partner_id ?? 2)
            ->orderBy('nome')
            ->get(); // Fetch all companies for the dropdown
        return view('license_ai.create', compact('empresas'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(LicenseAIRequest $request)
    {
        $partner_id = Partner::isPartner();

        //Validar os dados do formulário:
        $data = $request->validated();

        //Preço Licença:
        $days = $data['dias'] ?? $data['dias_custom'];
        $tipo = (isset($data['with_whatsapp']) && $data['with_whatsapp']) ? 'iaw' : 'ia';


        // Verificar saldo do parceiro antes de emitir a licença
        if ($partner_id)
        {
            //Divisor baseado na quantidade de dias:
            $divisor = ['180' => 2, '365' => 1, '90' => 3, '30' => 4];
            $licenseCost = $this->licenseService->priceLicence(auth()->user()->level, $tipo) / $divisor[$days] ?? 0;


            $partner = Partner::find($partner_id);
            if ($partner && $partner->requiresBalance())
            {
                // Verificar se o parceiro tem saldo suficiente
                if (!$this->balanceService->canEmitLicense($partner, $licenseCost))
                {
                    return redirect()->route('license-ai.create')
                        ->with('error', 'Saldo insuficiente para renovar a licença. Saldo atual: ' . $partner->formatted_balance . '. Custo da licença: AOA ' . number_format($licenseCost, 2, ',', '.'))
                        ->withInput();
                }
            }
        }

        $license = $this->licenseService->createLicense($data);

        // Deduzir saldo do parceiro após criar a licença
        if ($partner_id && $partner && $partner->requiresBalance())
        {
            try
            {
                $this->balanceService->deductBalanceForLicenseIA($partner, $licenseCost, 'Débito por emissão de licença de IA ' . ($tipo == 'iaw' ? 'com WhatsApp' : ''));
            }
            catch (Exception $e)
            {
                DB::rollBack();
                return redirect()->route('license-ai.create')
                    ->with('error', $e->getMessage())
                    ->withInput();
            }
        }

        if ($license)
        {
            return redirect()->route('license-ai.index')->with('success', 'Licença criada com sucesso.');
        }
        else
        {
            return redirect()->back()->with('error', 'Erro ao criar a licença 1.')->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $licenseAi = $this->licenseRepository->findById($id);

        if (!$licenseAi)
        {
            return redirect()->route('license_ai.index')->with('error', 'Licença não encontrada.');
        }

        return view('license_ai.show', compact('licenseAi'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $licenseAi = $this->licenseRepository->findById($id);

        if (!$licenseAi)
        {
            return redirect()->route('license-ai.index')->with('error', 'Licença não encontrada.');
        }

        $empresas = Empresa::all(); // Fetch all companies for the dropdown
        return view('license_ai.edit', compact('licenseAi', 'empresas'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(LicenseAIRequest $LicenseAIRequest, LicenseAi $licenseAi)
    {
        // Validate and process the request data
        $data = $LicenseAIRequest->validated();
        $updated = $this->licenseRepository->update($licenseAi->id, $data);

        if ($updated)
        {
            return redirect()->route('license-ai.index')->with('success', 'Licença atualizada com sucesso.');
        }
        else
        {
            return redirect()->back()->with('error', 'Erro ao atualizar a licença.')->withInput();
        }
    }

    /**
     * Extend the specified resource in storage.
     */
    public function extend(LicenseAIRequest $request, $id)
    {
        $partner_id = Partner::isPartner();

        //Validar os dados do formulário:
        $data = $request->validated();

        //Preço Licença:
        $days = $data['dias'] ?? $data['dias_custom'];
        $tipo = (isset($data['with_whatsapp']) && $data['with_whatsapp']) ? 'iaw' : 'ia';

        // Verificar saldo do parceiro antes de emitir a licença
        if ($partner_id)
        {
            //Divisor baseado na quantidade de dias:
            $divisor = ['180' => 2, '365' => 1, '90' => 3, '30' => 4];
            $licenseCost = $this->licenseService->priceLicence(auth()->user()->level, $tipo) / $divisor[$days] ?? 0;
            
            $partner = Partner::find($partner_id);
            if ($partner && $partner->requiresBalance())
            {
                // Verificar se o parceiro tem saldo suficiente
                if (!$this->balanceService->canEmitLicense($partner, $licenseCost))
                {
                    return redirect()->route('license-ai.create')
                        ->with('error', 'Saldo insuficiente para renovar a licença. Saldo atual: ' . $partner->formatted_balance . '. Custo da licença: AOA ' . number_format($licenseCost, 2, ',', '.'))
                        ->withInput();
                }
            }
        }


        $this->licenseService->extendLicense($id, $data);
        // Deduzir saldo do parceiro após criar a licença
        if ($partner_id && $partner && $partner->requiresBalance())
        {

            try
            {
                $this->balanceService->deductBalanceForLicenseIA($partner, $licenseCost, 'Débito por extensão da licença de IA ' . ($tipo == 'iaw' ? 'com WhatsApp' : ''));
            }
            catch (\Exception $e)
            {
                DB::rollBack();
                return redirect()->route('license-ai.viewExtend', $id)
                    ->with('error', 'Erro ao processar pagamento')
                    ->withInput();
            }
        }
        return redirect()->route('license-ai.viewExtend', $id)->with('success', 'Licença estendida com sucesso.');
    }

    public function viewExtend($id)
    {
        $license = $this->licenseRepository->findById($id);

        if (!$license)
        {
            return redirect()->route('license-ai.index')->with('error', 'Licença não encontrada.');
        }

        return view('license_ai.extend', compact('license'));
    }

    /**
     * Renew the specified resource in storage.
     */
    public function renew(LicenseAIRequest $request, $id)
    {
        $partner_id = Partner::isPartner();

        //Validar os dados do formulário:
        $data = $request->validated();

        //Preço Licença:
        $days = $data['dias'] ?? $data['dias_custom'];
        $tipo = (isset($data['with_whatsapp']) && $data['with_whatsapp']) ? 'iaw' : 'ia';



        // Verificar saldo do parceiro antes de emitir a licença
        if ($partner_id)
        {
            //Divisor baseado na quantidade de dias:
            $divisor = ['180' => 2, '365' => 1, '90' => 3, '30' => 4];
            $licenseCost = $this->licenseService->priceLicence(auth()->user()->level, $tipo) / $divisor[$days] ?? 0;
            
            $partner = Partner::find($partner_id);
            if ($partner && $partner->requiresBalance())
            {
                // Verificar se o parceiro tem saldo suficiente
                if (!$this->balanceService->canEmitLicense($partner, $licenseCost))
                {
                    return redirect()->route('license-ai.create')
                        ->with('error', 'Saldo insuficiente para renovar a licença. Saldo atual: ' . $partner->formatted_balance . '. Custo da licença: AOA ' . number_format($licenseCost, 2, ',', '.'))
                        ->withInput();
                }
            }
        }

        $this->licenseService->RenewLicense($id, $data); // Assuming 30 days for renewal

        // Deduzir saldo do parceiro após criar a licença
        if ($partner_id && $partner && $partner->requiresBalance())
        {
            try
            {
                $this->balanceService->deductBalanceForLicenseIA($partner, $licenseCost, 'Débito por renovação de licença de IA ' . ($data['with_whatsapp'] == 'on' ? 'com WhatsApp' : ''));
            }
            catch (\Exception $e)
            {
                DB::rollBack();
                return redirect()->route('license-ai.create')
                    ->with('error', 'Erro ao processar pagamento')
                    ->withInput();
            }
        }

        return redirect()->route('license-ai.index')->with('success', 'Licença renovada com sucesso.');
    }

    public function viewRenew($id)
    {
        $license = $this->licenseRepository->findById($id);
        if (!$license)
        {
            return redirect()->route('license-ai.index')->with('error', 'Licença não encontrada.');
        }

        return view('license_ai.renew', compact('license'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(LicenseAi $licenseAi)
    {
        //
    }

    /**
     * Toggle the status of the specified resource.
     */
    public function toggleStatus($id)
    {
        $licenseAi = $this->licenseRepository->findById($id);
        if (!$licenseAi)
        {
            return redirect()->route('license-ai.index')->with('error', 'Licença não encontrada.');
        }
        // Toggle the status logic here
        $licenseAi->is_active = !$licenseAi->is_active;
        $licenseAi->estado = $licenseAi->estado == "activo" ? 'bloqueado' : 'activo'; 
        $licenseAi->save();
        return redirect()->route('license-ai.index')->with('success', 'Status da licença atualizado com sucesso.');
    }
}
