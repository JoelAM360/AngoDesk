<?php
namespace App\Support;

use App\Models\Partner;
use App\Models\Technician;

class PartnerContext
{
    public static function get(): array
    {
        return [
        'partner_id' => Partner::isPartner()
        ?? Technician::partnerOfTechnician()['partner_id'],
        'technician_id' => Technician::partnerOfTechnician()['technician_id'],
        ];
    }
}