<?php

namespace App\Repositories;

use DB;

class ArmazemRepository
{

    public function createArmazem($empresaId)
    {
        return DB::connection('mysql_secondary')->table('armazem')->insertGetId([
            'des_armazem' => 'COMERCIAL',
            'localizacao' => 'Luanda',
            'status' => 1,
            'id_empresa' => $empresaId,
        ]);
    }
    
    //Delete Company Armazens
    public function deleteCompanyArmazens(int $companyId)
    {
        return DB::connection('mysql_secondary')
            ->table('armazem')
            ->where('id_empresa', $companyId)
            ->delete();
    }

}