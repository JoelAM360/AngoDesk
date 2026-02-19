<?php

namespace App\Services;

use App\Repositories\LicenseAIRepository;
use DateTime;
use Source\Api\Core\AsymmetricCrypto;

class LicenseAIService
{
    protected $licenseRepository;
    protected $asymmetricCrypto;

    /**
     * LicenseAIService constructor.
     */
    public function __construct(
        LicenseAIRepository $licenseRepository,
        AsymmetricCrypto $asymmetricCrypto
    ) {
        $this->licenseRepository = $licenseRepository;
        $this->asymmetricCrypto = $asymmetricCrypto;
    }

    /**
     * Create a new license
     */
    public function createLicense(array $data)
    {
        //Prepare data for license creation
        $data['dias'] =  isset($data['dias_custom']) ? (int)$data['dias_custom'] : (int)$data['dias']; 
        $data['activation_date'] = date('Y-m-d');
        $data['expiration_date'] = date('Y-m-d', strtotime("+{$data['dias']} days"));

        //User ID is set to the authenticated user
        $data['user_id'] = auth()->id();
        $data['id_empresa'] = $data['id_empresa'] ?? $data['empresa_id'];

        //Verify if the company exists
        if (!$this->licenseRepository->exists($data['id_empresa'])) {
            throw new \Exception("Empresa selecionada não existe");
        }
       
        $data['nif'] = isset($data['nif'] ) ? $data['nif'] : $this->licenseRepository->find($data['id_empresa'])->nif;

        // Encrypt the license key and tempo
        $data['license_key'] = $this->licenseRepository->generateHash(
            $data['nif'],
            $data['dias'],
            $data['activation_date'],
            $data['expiration_date']
        );

        $data['tempo'] = $this->asymmetricCrypto->encrypt($data['dias']);
        $data['with_whatsapp'] = (isset($data['with_whatsapp']) && $data['with_whatsapp']) ? true : false;

        // Create the license in the repository
        return $this->licenseRepository->create($data);
    }

    /**
     *  Extend a license
     */
    public function extendLicense(int $id, array $data)
    {
        $license = $this->licenseRepository->findById($id);

        if ($license === null)
        {
            throw new \Exception("A licença não foi encontrada para o ID da empresa fornecido.");
        }
        

        //Configurar dados da extensão para gerar nova licença
        $dayOld = $this->asymmetricCrypto->decrypt($license->tempo);
        $days = $data['dias']  + $dayOld;
        $dataExpitarion = new DateTime($license->data_renovacao);
        $dataExpitarion->modify("+{$days} days");
        
        $tempo = $this->asymmetricCrypto->encrypt($days);
        $hash = $this->licenseRepository->generateHash($license->nif, $days, $license->activation_date, $dataExpitarion->format('Y-m-d H:m:s'));
        $license->license_key = $hash;
        $license->tempo = $tempo;
        $license->expiration_date = $dataExpitarion;

        $license->with_whatsapp = (isset($data['with_whatsapp']) && $data['with_whatsapp']) ? true : false;
        #dd($license->with_whatsapp);
        //Salvar a licença estendida
        $license->save();

        return $license;
    }

    /**
     *  Renew a license
     */
    public function RenewLicense(int $id, $data)
    {
        $license = $this->licenseRepository->findById($id);

        if ($license === null)
        {
            throw new \Exception("A licença não foi encontrada para o ID da empresa fornecido.");
        }

        $license->expiration_date = date('Y-m-d', strtotime("+{$data['dias']} days"));
        $license->activation_date = date('Y-m-d');
        $license->tempo = $this->asymmetricCrypto->encrypt($data['dias']);
        $license->is_active = true;

        $hash = $this->licenseRepository->generateHash($license->nif, $data['dias'], $license->activation_date, $license->expiration_date);
        $license->license_key = $hash;
        $license->with_whatsapp = (isset($data['with_whatsapp']) && $data['with_whatsapp']) ? true : false;
        $license->save();
        return $license;
    }

    //Preço da licença Web
    public function priceLicence(int $level, $tipo = null)
    {
        $prices = [
            '2' => $this->priceLicenseIATheOfSystemN1($tipo), // N1 equivalente a '2'
            '1' => 7000, //Anual e N2 equivalente a '1'
        ];
        return $prices[$level] ?? 0.0;
    }

    public function priceLicenseIATheOfSystemN1($tipo = 'ia')
    {
        //Precificação por número de usuários para o parceiro N1 por cada licença de ia c/s whatsapp: Anual
        $prices = [
           'ia' => 10000.0,  //Sem WhatsApp
           'iaw' =>16000.0, //Com WhatsApp
        ];
        return $prices[$tipo] ?? 0.0;
    }

    public function priceLicenseIATheOfSystemofflineN2($tipo = 'ia')
    {
        //Precificação por número de usuários para o parceiro N2(Que equivale a 1) por cada licença de ia c/s whatsapp: Anual
        $prices = [
           'ia' => 7000.0,  //Sem WhatsApp
           'iaw' => 11000.0, //Com WhatsApp
        ];
        return $prices[$tipo] ?? 0.0;
    }

    //Preço da licença Desktop
    public function priceLicenceOffline(int $level, $tipo = null) {
        $prices = [
            '1' => $this->priceLicenseIATheOfSystemofflineN2($tipo), //Anual-> n2 equivalente a '1'
            '2' => 9500.0, //Anual -> n1 equivalente a '2'
        ];
        return $prices[$level] ?? 0.0;
    }
}