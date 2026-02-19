<?php

namespace App\Repositories;

use App\Models\LicenseANG;

//Classe Para Lidar com os dados do Banco de Dados da Licença ANGOMANGE,ou seja, o banco secundario
class LicenseANGRepository extends AbstractRepository
{
    public function __construct()
    {
        parent::__construct(new LicenseANG());
    }

    //Pegar Licença por Status
    public function getByStatus(string $status)
    {
        return $this->findByField('status', $status);
    }

    public function getByHash(string $hash)
    {
        return $this->findBy('licenca', $hash);
    }


    // Block or unblock a license
    // This method is similar to the one in LicenseRepository, but adapted for LicenseANG
    public function toggleBlockStatus(int $id, bool $block = true)
    {
        $status = $block ? 'Bloqueado' : 'Activo';

        return $this->update($id, [
            'status' => $status,
            'data_update' => now()
        ]);
    }

    /**
     * Find a license by company code 
     */
    public function findByCompanyCode(int $companyCodeOrNif)
    {
        return $this->findByField('cod_empresa', $companyCodeOrNif)
            ->OrWhere('nif', $companyCodeOrNif)
            ->first();
    }

    public function findByCompanySituacaoTeste(int $id)
    {
        return $this->findByField('cod_empresa', $id)
            ->where('situacao', '=', 'Teste')
            ->first();
    }

    public function deleteTestLicenseIfExists(int $companyId)
    {
        $existingTestLicense = $this->findByCompanySituacaoTeste($companyId);

        if ($existingTestLicense)
        {
            return $existingTestLicense->delete();
        }

        return false;
    }
}