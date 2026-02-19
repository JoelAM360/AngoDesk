<?php

namespace App\Services;

use App\Repositories\CompanyRepository;
use App\Repositories\EmpresaRepository;

class CompanyService
{
    protected $companyRepository;
    protected $empresaRepository;

    public function __construct(
        CompanyRepository $companyRepository,
        EmpresaRepository $empresaRepository
    ) {
        $this->companyRepository = $companyRepository;
        $this->empresaRepository = $empresaRepository;
    }


    /**
     * Get or create a company based on input data
     */
    public function getOrCreateCompany(array $data)
    {
        $companyAng = null;
        $company = null;
        // If we have an existing company ID, use it
        if (!empty($data['empresa_id']))
        {
            $companyAng = $this->empresaRepository->findById($data['empresa_id']);
            
            //A empresa no Angomanage precisa ser vazia:
            if(!$companyAng) {
                return $company;
            }
        }

        if(!empty($data['nif']) || !empty($companyAng->nif)) {
            //Verficar com nif da empresa:
            $company = $this->companyRepository->findByNif($data['nif'] ?? $companyAng->nif);
            if ($company)
                return $company;
        }

        $companyData = [
            'nome' => $data['nome'] ?? $companyAng->nome,
            'nif' => $data['nif'] ?? $companyAng->nif,
            'regime' => $data['regime'] ?? $companyAng->regime,
            'contacto' => $data['contacto'] ?? $companyAng->tel_um,
            'email' => $data['email'] ?? $companyAng->email ?? "editar-o-email". $companyAng->id."@gmail.com",
            'provincia' => $data['pais'] ?? $companyAng->pais,
            'cidade' => $data['cidade'] ?? $companyAng->cidade,
            'endereco' => $data['endereco'] ?? $companyAng->rua,
            'razao_social' => $data['razao_social'] ?? 'Redefinir',
            'cod_fatura' => $data['cod_fatura'] ?? "$companyAng->cod_fatura",
            'foto' => $data['foto'] ?? $companyAng->foto ?? null,
            'nome_proprietario' => $data['nome_proprietario'] ?? 'Redefinir',
            'numero_proprietario' => $data['numero_proprietario'] ?? $companyAng->tel_um,
            'tipo_de_negocio' => $data['tipo_de_negocio'] ?? 'Redefinir'
        ];

        return $this->companyRepository->create($companyData);
    }
}