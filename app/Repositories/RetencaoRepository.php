<?php

namespace App\Repositories;

use DB;

class RetencaoRepository
{

    public function createRetencao($empresaId)
    {
         return DB::connection('mysql_secondary')->table('fina_retencao')->insertGetId([
            'percentagem' => 6.50,
            'valor' => 20000,
            'id_empresa' => $empresaId,
        ]);
    }

    //Delete Company Retencoes
    public function deleteCompanyRetencoes(int $companyId)
    {
        return DB::connection('mysql_secondary')
            ->table('fina_retencao')
            ->where('id_empresa', $companyId)
            ->delete();
    }
    
}