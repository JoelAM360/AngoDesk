<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
    'nome',
    'nome_proprietario',
    'numero_proprietario',
    'tipo_de_negocio',
    'nif',
    'regime',
    'contacto',
    'email',
    'provincia',
    'cidade',
    'endereco',
    'registo_civil',
    'cod_fatura',
    'foto',
    'razao_social'
    ];

    /**
     * Get the licenses for the company.
     */
    public function licenses()
    {
        return $this->hasMany(License::class);
    }

    /**
     * Get active licenses for the company.
     */
    public function activeLicenses()
    {
        return $this->licenses()->where('estado', 'Activo');
    }

    /**
     * Get blocked licenses for the company.
     */
    public function blockedLicenses()
    {
        return $this->licenses()->where('estado', 'Bloqueado');
    }

    /**
     * Get expired licenses for the company.
     */
    public function expiredLicenses()
    {
        return $this->licenses()->where('estado', 'Expirado');
    }

    /**
     * Get the latest license for the company
     */
    public function latestLicense()
    {
        return $this->licenses()->latest()->first();
    }

    /**
     * Get the latest active license for the company
     */
    public function latestActiveLicense()
    {
        return $this->licenses()->where('estado', 'Activo')->latest()->first();
    }
}