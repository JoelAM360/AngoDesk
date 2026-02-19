<?php

namespace App\Actions\License;

use App\Models\Partner;
use App\Repositories\LicenseANGRepository;
use App\Services\CompanyService;
use App\Services\EmpresaService;
use App\Services\LicenseAng\LicenseAngService;
use App\Services\License\LicensePrice;
use App\Services\LicenseAIService;
use App\Services\License\LicenseService;
use App\Services\PartnerBalanceService;
use App\Support\PartnerContext;
use DB;
use Exception;


class EmitLicenseAction
{
    protected $licenseAngService;
    protected $balanceService;
    protected $licenseService;
    protected $licenseServiceIA;
    protected $empresaService; //Empresa do Angomanage
    protected $companyService; //Empresa do Angodesk
    protected $licenseANGRepository; //Licença do Angomanage
    protected $licensePrice;

    public function __construct(
    LicenseAngService $licenseAngService,
    LicenseAIService $licenseServiceIA,
    PartnerBalanceService $balanceService,
    LicenseService $licenseService,
    EmpresaService $empresaService,
    CompanyService $companyService,
    LicenseANGRepository $licenseANGRepository,
    LicensePrice $licensePrice,
    ) {
        $this->balanceService = $balanceService;
        $this->licenseService = $licenseService;
        $this->licenseServiceIA = $licenseServiceIA;
        $this->licenseAngService = $licenseAngService;
        $this->empresaService = $empresaService;
        $this->companyService = $companyService;
        $this->licenseANGRepository = $licenseANGRepository;
        $this->licensePrice = $licensePrice;
    }

    public function execute(array $data)
    {
        DB::beginTransaction();
        DB::connection('mysql_secondary')->beginTransaction();

        try {
            //Partner Or Technician Context
            $context = PartnerContext::get();
            $partnerId = $context['partner_id'];
            $technicianId = $context['technician_id'];

            //Get Partner With parnterId
            $partner = Partner::find($partnerId);

            if (!$partner)
            {
                throw new Exception('Parceiro não encontrado.');
            }

            // 0) Calcular Valor da Licença:
            $price = $this->licensePrice->calculateLicenseCost($data);

            // 1) Verificar Saldo
            if (!$this->balanceService->canEmitLicense($partner, $price))
            {
                throw new Exception('Saldo insuficiente para emitir licença.');
            }

            // 2) Empresa no AngoManage
            $empresa = $this->empresaService->getOrCreateCompanyForANG($data);

            // 2.1) Verificar se a empresa foi criada corretamente
            if (!$empresa)
            {
                throw new Exception('Erro ao criar ou recuperar empresa no AngoManage.');
            }
            else
            {
                $data['empresa_id'] = $empresa->id ?? null;

                //Se existir licença de teste para a empresa, ela deve ser excluida
                $this->licenseANGRepository->deleteTestLicenseIfExists($empresa->id);
            }

            // 3) Empresa no AngoDesk
            $company = $this->companyService->getOrCreateCompany($data);

            // 4) Emitir Licença(AngoDesk)

            dd($company);
            $newLicense = $this->licenseService->generateLicense($data);

            // 5) Emitir Licença(Angomanage)
            $data['licenca'] = $newLicense->hash;
            $this->licenseAngService->generateLicense($data);

            // 6) Registrar Transação

            return [
                'success' => true,
                'message' => 'Licença emitida com sucesso'
            ];
        } catch (Exception $th) {
            // Rollback nas duas bases
            DB::rollBack();
            DB::connection('mysql_secondary')->rollBack();

            throw $th;
        }
       
    }
}
