<?php

namespace App\Repositories;

use App\Models\LicenseAi;
use App\Models\Empresa;
use Date;
use DateTime;
use Illuminate\Http\Request;
use Source\Api\Core\AsymmetricCrypto;

class LicenseAIRepository
{
    /**
     * Get all licenses
     */
    public function getAll(int $userId, Request $request)
    {
        $query = LicenseAi::select(
                'license_ais.*',
                'empresa.nome',
                'empresa.id as empresa_id',
                'empresa.nif'
            )
            ->join('empresa', 'license_ais.id_empresa', '=', 'empresa.id')
            ->where('license_ais.user_id', $userId);

        // Filtro de busca
        if ($request->filled('search'))
        {
            $search = $request->search;
            $query->where(function ($q) use ($search)
            {
                $q->where('empresa.nome', 'like', "%{$search}%")
                  ->orWhere('empresa.nif', 'like', "%{$search}%")
                  ->orWhere('license_ais.license_key', 'like', "%{$search}%");
            });
        }

        // Filtro de tipo (Desktop / Web)
        if ($request->filled('tipo'))
        {
            $query->where('license_ais.tipo_licenca', $request->tipo);
        }

        // Filtro WhatsApp
        if ($request->filled('whatsapp'))
        {
            $query->where('license_ais.with_whatsapp', $request->whatsapp);
        }

        // Ordenação por Data
        if ($request->filled('sort'))
        {
            if ($request->sort === 'recentes')
            {
                $query->orderBy('license_ais.created_at', 'desc');
            }
            elseif ($request->sort === 'antigas')
            {
                $query->orderBy('license_ais.created_at', 'asc');
            }
        }
        else
        {
            $query->orderBy('license_ais.created_at', 'desc'); // padrão
        }


        return $query->paginate(10); // já pagina para usar no Blade
    }


    /**
     * Find a license by its ID
     */
    public function findById(int $id)
    {
        return LicenseAi::select('license_ais.*', 'empresa.nome', 'empresa.id as empresa_id', 'empresa.nif')
            ->join('empresa', 'license_ais.id_empresa', '=', 'empresa.id')
            ->where('license_ais.id', $id)
            ->first();
    }

    /**
     * Verify if a company exists
     */
    public function exists($companyId): bool
    {
        return Empresa::where('id', $companyId)->exists();
    }

    public function find(int $companyId)
    {
        return Empresa::find($companyId);
    }

    /**
     * Find a license by company ID
     */
    public function findByCompanyId(int $companyId)
    {
        return LicenseAi::where('id_empresa', $companyId)
            ->where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->first();
    }

    /**
     * Find a license by Hash 
     */
    public function findByHash(string $hash)
    {
        return LicenseAi::where('license_key', $hash)
            ->first();
    }

    /**
     * Get all active licenses
     */
    public function getAllActive()
    {
        return LicenseAi::where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Get licenses that will expire soon (within next 7 days)
     */
    public function getExpiringLicenses()
    {
        $todayPlus7Days = now()->addDays(7)->toDateString();
        $today = now()->toDateString();

        return LicenseAi::where('is_active', true)
            ->whereDate('expiration_date', '<=', $todayPlus7Days)
            ->whereDate('expiration_date', '>=', $today)
            ->orderBy('expiration_date', 'asc')
            ->get();
    }

    /**
     * Create a new license
     */
    public function create(array $data)
    {
        return LicenseAi::create($data);
    }

    /**
     * Update a license
     */
    public function update(int $id, array $data)
    {
        $license = $this->findById($id);

        if (!$license)
        {
            return false;
        }

        return $license->update($data);
    }

    /**
     * Block or unblock a license
     */
    public function toggleBlockStatus(int $id, bool $block = true)
    {
        return $this->update($id, [
            'is_active' => $block,
            'updated_at' => now()
        ]);
    }

    /**
     * Delete a license
     */
    public function delete(int $id)
    {
        $license = LicenseAi::findById($id);

        if (!$license)
        {
            return false;
        }

        return $license->delete();
    }

    /**
     * Generate hash for license
     */
    public function generateHash($nif,
    int $days,
    string $activationDate,
    string $expirationDate
    ) {
        $message = $nif . ";tempo:{$days};activation_date:" . $activationDate . ";expiration_date:" . $expirationDate;
        return app(AsymmetricCrypto::class)->encrypt($message);
    }
}