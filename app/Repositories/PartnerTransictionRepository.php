<?php

namespace App\Repositories;
use App\Models\PartnerBalanceTransaction;

class PartnerTransictionRepository
{
    public function create($partner, $amount, $balanceBefore, $createdBy, $msg = null)
    {
        $msg = $msg ?? "emissão";
        $balanceAfter = $balanceBefore - $amount;
        PartnerBalanceTransaction::create([
        'partner_id' => $partner->id,
        'type' => 'license_emission',
        'amount' => $amount,
        'balance_before' => $balanceBefore,
        'balance_after' => $balanceAfter,
        'description' => "Débito por $msg de licença",
        'created_by' => $createdBy,
        ]);
    }


}


