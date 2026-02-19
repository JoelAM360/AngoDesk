<?php

namespace App\Services;

use App\Repositories\EmpresaRepository;
use App\Repositories\PessoaRepository;
use App\Repositories\AcessoRepository;
use App\Repositories\ArmazemRepository;
use App\Repositories\PagamentoRepository;
use App\Repositories\RetencaoRepository;
use App\Repositories\ImpostosRepository;


class EmpresaService
{
    protected $empresaRepository;
    protected $pessoaRepository;
    protected $acessoRepository;
    protected $armazemRepository;
    protected $pagamentoRepository;
    protected $retencaoRepository;
    protected $impostosRepository;

    public function __construct(
        EmpresaRepository $empresaRepository,
        PessoaRepository $pessoaRepository,
        AcessoRepository $acessoRepository,
        ArmazemRepository $armazemRepository,
        PagamentoRepository $pagamentoRepository,
        RetencaoRepository $retencaoRepository,
        ImpostosRepository $impostosRepository
    ) {
        $this->empresaRepository = $empresaRepository;
        $this->pessoaRepository = $pessoaRepository;
        $this->acessoRepository = $acessoRepository;
        $this->armazemRepository = $armazemRepository;
        $this->pagamentoRepository = $pagamentoRepository;
        $this->retencaoRepository = $retencaoRepository;
        $this->impostosRepository = $impostosRepository;
    }

    public function getOrCreateCompanyForANG(array $data): mixed
    {
       if (!empty($data['empresa_id']))
        {
            $company = $this->empresaRepository->findById($data['empresa_id']);
            if ($company)
                return $company;
        }

        foreach (['nif', 'email'] as $campo)
        {
            if (!empty($data[$campo]))
            {
                $company = $this->empresaRepository
                    ->findByField($campo, $data[$campo])
                    ->first();

                if ($company)
                    return $company;
            }
        }

        //Dados Pra Criar Empresa:
       $companyData = [
        'nome' => $data['nome'],
        'nif' => $data['nif'],
        'registo_civil' => $data['registo_civil'] ?? null,
        'razao_social' => $data['razao_social'] ?? '',
        'cod_fatura' => $data['cod_fatura'] ?? '',
        'regime' => $data['regime'] ?? 'Regime Geral',
        'tel_um' => $data['contacto'],
        'tel_dois' => $data['contacto2'] ?? null,
        'email' => $data['email'],
        'site' => $data['site'] ?? '',
        'pais' => $data['provincia'] ?? 'Angola',
        'cidade' => $data['cidade'] ?? '',
        'rua' => $data['endereco'] ?? '',
        'edificio' => '-', // Valor padrão
        'foto' => $data['foto'] ?? null, // $request->hasFile('foto') ? file_get_contents($request->file('foto')->getRealPath()) : null
        'data' => now(),
        ];

        $companyId = $this->empresaRepository->createEmpresa($companyData);

        if ($companyId)
        {
            //1) - Criar Pessoa:(Admin):
            $pessoaId = $this->pessoaRepository->createAdminUsersForCompany($companyId);
            
            //2) - Criar Pessoa:(Cliente Default):
            $pessoaIdCons = $this->pessoaRepository->createDefaultClientForCompany($companyId);

            //3) - Criar Armazem:
            $this->armazemRepository->createArmazem($companyId);
            
            //4) - Criar Pagamento:
            $this->pagamentoRepository->createPagamento($companyId);
            
            //5) - Criar Retenção:
            $this->retencaoRepository->createRetencao($companyId);
            
            //6) - Criar Impostos:
            $this->impostosRepository->createImpostos($companyId);
            
            //7) - Acesso ao sistema:
            $this->acessoRepository->createAcessOfTheUser($pessoaId, $companyId, $data['email']);
        }

        return $companyId;
    }

    
}