<?php

namespace App\Services\LicenseAng;
use App\Repositories\LicenseANGRepository;
use App\Services\EmpresaService;


class LicenseAngService
{
    protected $licenseRepository;
    protected $companyService;
    protected $asymmetricCrypto;
    protected $licenseDataService;

    //LicenseService constructor.
    public function __construct(
        EmpresaService $companyService,
        LicenseAngDataPrepare $licenseDataService,
        LicenseANGRepository $licenseRepository,
    ) {
        $this->companyService = $companyService;
        $this->licenseDataService = $licenseDataService;
        $this->licenseRepository = $licenseRepository;
    }

    // Generate a new license for a empresa(Angomanage)
    public function generateLicense(array $data): mixed
    {
        //Dados Para Licença Em Angomanage:
        $data['dispositivo'] = $_SERVER['HTTP_HOST'] ?? 'Unknown';
        $data['hash'] = $data['licenca'];
        $data['so'] = PHP_OS;

        $licenses = $this->licenseDataService->prepare($data);

        return $this->licenseRepository->create($licenses);
    }
}
