<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LicencaEmitada extends Model
{
    use HasFactory;

    protected $table = 'licencas_emitidas';
    protected $fillable = [
    'licenca_id',
    'partner_id',
    'technician_id',
    ];


    public function technician() {
        return $this->belongsTo(Technician::class);
    }

    public function partner() {
        return $this->belongsTo(Partner::class);
    }
}