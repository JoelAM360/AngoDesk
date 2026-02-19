<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserANG extends Model
{
    use HasFactory;

    protected $connection = 'mysql_secondary';
    protected $primaryKey = 'id_pessoa';
    protected $table = "pessoa";
    public $timestamps = false;
    protected $fillable = [
    'id_pessoa',
    'nome_compl',
    'sexo',
    'bi',
    'telefone',
    'email',
    'data_nascimento',
    'nacionalidade',
    'pais',
    'provincia',
    'cidade',
    'rua',
    'edificio',
    'tipo',
    'data_creat',
    'whatsapp_number',
    'id_empresa',
    ];


}
