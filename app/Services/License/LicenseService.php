<?php

namespace App\Services\License;

use App\Repositories\LicenseRepository;
use App\Services\CompanyService;
use Source\Api\Core\AsymmetricCrypto;

class LicenseService
{
    protected $licenseRepository;
    protected $companyService;
    protected $asymmetricCrypto;
    protected $licenseDataService;

    //LicenseService constructor.
    public function __construct(
        CompanyService $companyService,
        AsymmetricCrypto $asymmetricCrypto,
        LicenseDataPrepare $licenseDataService,
        LicenseRepository $licenseRepository,
    ) {
        $this->companyService = $companyService;
        $this->asymmetricCrypto = $asymmetricCrypto;
        $this->licenseDataService = $licenseDataService;
        $this->licenseRepository = $licenseRepository;
    }


    // Generate a new license for a company
    public function generateLicense(array $data): mixed
    {
        $days = $data['dias'] ?? $data['dias_custom'];
        $dispositivo = $_SERVER['HTTP_HOST'] ?? 'Unknown';
        $so = PHP_OS;

        //Verifica se tem licença de teste para excluir:
           /* if(isset($data['cod_empresa'])) {
                $this->licenseRepository->deleteLicenseOfTesteByCompanyId($data['cod_empresa']);

            }*/
        
        //Dados Para Licença Em AngoDesk:
        $data['tempo'] = $this->asymmetricCrypto->encrypt($days);
        $data['hash'] = $this->licenseRepository->generateHash($data['nif'], $days);
        $data['dispositivo'] = $dispositivo;
        $data['sistema_operativo'] = $so;

        $licenses = $this->licenseDataService->prepare($data);

        return $this->licenseRepository->create($licenses);
    }
}