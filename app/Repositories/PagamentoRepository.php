<?php

namespace App\Repositories;

use DB;

class PagamentoRepository
{
    public function createPagamento($empresaId)
    {
         return DB::connection('mysql_secondary')->table('pagamento')->insertGetId([
            'ds_forma' => 'DINHEIRO',
            'tipo' => 'caixa',
            'conta' => 0,
            'dispesa' => 0,
            'id_empresa' => $empresaId,
        ]);
    }

    //Delete Company Payments
    public function deleteCompanyPayments(int $companyId)
    {
        return DB::connection('mysql_secondary')
            ->table('pagamento')
            ->where('id_empresa', $companyId)
            ->delete();
    }
}