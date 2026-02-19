<?php

namespace App\Repositories;

use DB;

class ImpostosRepository
{
    public function createImpostos($empresaId)
    {
         $id1= DB::connection('mysql_secondary')->table('imposto')->insertGetId([
            'ds_imposto' => 'IVA 14%',
            'ab_imposto' => 'IMPOSTO SOBRE O VALOR ACRESCENTADO',
            'percentagem' => 14,
            'id_empresa' => $empresaId,
        ]);

        $id2 = DB::connection('mysql_secondary')->table('imposto')->insertGetId([
            'ds_imposto' => 'INSENTO',
            'ab_imposto' => 'IMPOSTO SOBRE O VALOR ACRESCENTADO',
            'percentagem' => 0,
            'id_empresa' => $empresaId,
        ]);

        return ['iva14' => $id1, 'insento' => $id2];
    }

    public function deleteCompanyImpostos(int $companyId)
    {
        return DB::connection('mysql_secondary')
            ->table('imposto')
            ->where('id_empresa', $companyId)
            ->delete();
    }
}