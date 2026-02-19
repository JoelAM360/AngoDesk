<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Empresa extends Model
{
    use HasFactory;

    protected $connection = 'mysql_secondary';
    protected $table = 'empresa';

    protected $fillable = [
        'nome', 
        'nif', 
        'registo_social', 
        'razao_social', 
        'cod_fatura', 
        'regime', 
        'tel_um', 
        'tel_dois', 
        'email', 
        'site', 
        'cidade', 
        'pais', 
        'foto', 
        'data',
    ];
}
