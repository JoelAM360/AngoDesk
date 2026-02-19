<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LicenseAi extends Model
{
    use HasFactory;

    protected $connection = 'mysql_secondary';

    protected $table = 'license_ais';

    protected $fillable = [
        'id_empresa', // ID da Empresa
        'license_key', // Chave da Licença
        'tempo', // Status da Licença
        'activation_date', // Data de Ativação
        'expiration_date', // Data de Renovação
        'is_active', // Status da Licença Ativa
        'user_id', // ID do Usuário
        'with_whatsapp', // Acesso ao WhatsApp
        'tipo_licenca', // Tipo de Licença (web, desktop, mobile)
    ];
}
