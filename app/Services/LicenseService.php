<?php

namespace App\Services;

use App\Repositories\LicenseRepository;
use App\Repositories\LicenseANGRepository;
use App\Services\CompanyService;
use App\Services\EmpresaService;
use DateTime;
use Source\Api\Core\AsymmetricCrypto;

class LicenseService
{
    protected $licenseRepository;
    protected $licenseANGRepository;
    protected $companyService;
    protected $empresaService;


    //LicenseService constructor.
    public function __construct(
        CompanyService $companyService,
        EmpresaService $empresaService,
        AsymmetricCrypto $asymmetricCrypto
    ) {
        $this->companyService = $companyService;
        $this->empresaService = $empresaService;
    }

    //Generate Hash
    public function generateHash($nif, $days)
    {
        return $this->licenseRepository->generateHash($nif, $days);
    }

    // Generate a new license for a company
    public function generateLicense(array $data, $partner_id, $technician_id): mixed
    {
        $days = $data['dias'] ?? $data['dias_custom'];
        $dispositivo = $_SERVER['HTTP_HOST'] ?? 'Unknown';
        $so = PHP_OS;
        $processador = 'Generico';
        
        //Dados Para Licença Em Angomanga:
        $licenses = [
              'company_id' => $company->id,
              'partner_id' => $partner_id,
              'technician_id' => $technician_id,
              'modulo' => $data['modulo'],
              'licenca' => $hash,
              'hash' => $hash,
              'tempo' => $tempo,
              'cod_empresa' => $companyAng->id ?? $companyAng,
              'nif' => $data['nif'] ?? $companyAng->nif,
              'tipo_licenca' => $data['tipo_licenca'] ?? 'Desktop',
              'situacao' => $data['situacao'],
              'status' => $data['status'] ?? 'Activo',
              'dispositivos_permitidos' => $data['dispositivos_permitidos'] ?? 1,
              'parceiro' => $data['parceiro'] ?? 'APTO',
              'dispositivo' => $dispositivo ?? null,
              'PC_nome' => $dispositivo,
              'SO' => $so ?? null,
              'sistema_operativo' => $so,
              'hd' => '0',
              'placa' => '0',
              'id_parceiro' => $partner_id ?? 2,
              'processador' => $processador ?? null,
              'data_activacao' => now(),
              'data_renovacao' => now()->addDays($days),
              'data_update' => now(),
              'data_criate' => now(),
         ];


        //Salvar or Recuperar Empresa no AngoManage:
        if ($this->licenseANGRepository->create($licenses))
        {
            //Salvar no AngoDesk:
            $licenses['estado'] = $data['status'] ?? 'Activo';
            return $this->licenseRepository->create($licenses);
        }
        return null;
    }

    public function priceLicence(int $level, $users_length = null)
    {
        $prices = [
            '1' => 9500.0, //Anual -> N2 equivale a '1'
            '2' => $this->priceLicensTheOfSystemN1($users_length), //Anual -> N1 equivale a '2'
        ];
        return $prices[$level] ?? 0.0;
    }
    
    public function priceLicensTheOfSystemN1($users_length)
    {
        //Precificação por número de usuários para o parceiro N1 por cada licença de sistema: Anual
        $prices = [
            '1' => 12500.0, //1 usuário + 1 sessão
            '3' => 14500.0, //3 usuários + 3 sessões
            '5' => 16500.0, //5 usuários + 5 sessões
            '8' => 18500.0, //8 usuários + 8 sessões
            'ilimitado' => 20500.0, //Ilimitado usuários + ilimitado sessões
        ];
        return $prices[$users_length] ?? 0.0;
    }

    public function priceLicenceOffline(int $level)
    {
        $prices = [
            '1' => 7000, //Anual -> N2 equivale a 1
            '2' => 10000.0, //Anual-> N1 equivale a 2
        ];
        return $prices[$level] ?? 0.0;
    }

    public function calculateLicenseCost(array $data): float
    {
        $dias = $data['dias'] ?? $data['dias_custom'];
        $level = auth()->user()->level;

        //Preço Licença:
        if ($dias == '730')
        {
            return $data['precoBase'];
        } elseif ($data['tipo_licenca'] === 'Web')
        {
            //Divisor baseado na quantidade de dias:
            $divisor = ['180' => 2, '365' => 1, '90' => 3, '30' => 4];
            return $this->priceLicence($level, $data['dispositivos_permitidos']) / $divisor[$dias] ?? 0;
        } elseif ($data['tipo_licenca'] === 'Desktop')
        {
            return $this->priceLicenceOffline($level);
        }

        return 0.0;
    }
}