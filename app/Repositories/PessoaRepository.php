<?php

namespace App\Repositories;

use DB;

class PessoaRepository
{

    //Criar acesso do User:
    public function createUser($data)
    {
        //Retorna Id oa Pessoa:
        return DB::connection('mysql_secondary')->table('pessoa')->insertGetId($data);
    }

    public function createAdminUsersForCompany($companyId)
    {
        $pessoaIdAdmin = $this->createUser( [
            'nome_compl' => 'ADMINISTRADOR DO SISTEMA',
            'sexo' => 'Outro',
            'bi' => "00000000000000",
            'telefone' => "000000000",
            'email' => "eu@gmail.com",
            'data_nascimento' => date('Y-m-d'),
            'nacionalidade' => 'AO',
            'pais' => 'Angola',
            'provincia' => 'Luanda',
            'cidade' => 'Luanda',
            'rua' => 'H',
            'edificio' => 'SN',
           #'status' => 'Activo',
            'tipo' => 'User',
            'data_creat' => now(),
            'id_empresa' => $companyId,

        ]);

        return $pessoaIdAdmin;
    }


    public function createDefaultClientForCompany($companyId)
    {
        $pessoaIdClient = $this->createUser([
            "nome_compl" => "Consumidor Final",
            "sexo" => "N",
            "bi" => "00000000000000",
            "telefone" => "99999999",
            "email" => "eu@gmail.com",
            "data_nascimento" => date('Y-m-d'),
            "nacionalidade" => "AO",
            "pais" => "Angola",
            "provincia" => "Luanda",
            "cidade" => "Luanda",
            "rua" => "H",
            "edificio" => "SN",
            "tipo" => "Cliente",
            "entidade" => "Singular",
            'id_empresa' => $companyId,
        ]);
        return $pessoaIdClient;
    }

    //Delete Company People
    public function deleteCompanyPeople(int $companyId)
    {
        return DB::connection('mysql_secondary')
            ->table('pessoa')
            ->where('id_empresa', $companyId)
            ->delete();
    }

}