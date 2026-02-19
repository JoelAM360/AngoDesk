<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Suggestion extends Model
{
    use HasFactory;

    protected $fillable = [
    'partner_id',
    'partner_name',
    'telefone',
    'company_name',
    'email',
    'atividade',
    'city',
    'provincia',
    'obs',
    'status'
    ];

    public function partner()
    {
        return $this->belongsTo(Partner::class);
    }
}