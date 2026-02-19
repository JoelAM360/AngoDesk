<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LicenseANG extends Model
{
    use HasFactory;

    protected $connection = 'mysql_secondary';
    protected $table = 'ep_config';
    protected $primaryKey = 'id_confi';

    protected $fillable = [
    'modulo',
    'licenca',
    'tempo',
    'cod_empresa',
    'nif',
    'tipo_licenca',
    'situacao',
    'status',
    'dispositivos_permitidos',
    'parceiro',
    'dispositivo',
    'SO',
    'processador',
    'data_activacao',
    'data_renovacao',
    'data_update',
    'data_criate',
    ];

    protected $casts = [
    'cod_empresa' => 'integer',
    'dispositivos_permitidos' => 'integer',
    'data_activacao' => 'datetime',
    'data_renovacao' => 'datetime',
    'data_update' => 'datetime',
    'data_criate' => 'datetime',
    ];

    public $timestamps = false;

    // Relação com Empresa
    public function empresa()
    {
        return $this->belongsTo(Empresa::class, 'cod_empresa', 'id');
    }
}
