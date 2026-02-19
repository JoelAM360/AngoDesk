<?php

namespace App\Repositories;
use App\Models\Empresa;
use DB;

class EmpresaRepository extends AbstractRepository
{
    public function __construct()
    {
        parent::__construct(new Empresa());
    }

    public function createEmpresa($data)   {
        return DB::connection('mysql_secondary')->table('empresa')->insertGetId($data);
    }  
}