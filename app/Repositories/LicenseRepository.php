<?php

namespace App\Repositories;

use App\Models\License;
use App\Models\Company;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Source\Api\Core\AsymmetricCrypto;


class LicenseRepository extends AbstractRepository
{
    public function __construct()
    {
        parent::__construct(new License());
    }

    // Get all licenses by status
    public function getByStatus(string $status)
    {
        return $this->findByField('estado', $status);
    }

    public function paginateForIndex(array $filters): LengthAwarePaginator
    {
        return License::query()
            ->where('situacao', 'Producao')
            ->when($filters['partner_id'], function ($q) use ($filters)
            {
                $q->where('partner_id', $filters['partner_id']);

                if ($filters['technician_id'])
                {
                    $q->where('technician_id', $filters['technician_id']);
                }
            })
            ->when($filters['tipo'], fn($q, $tipo) =>
                $q->where('tipo_licenca', $tipo)
            )
            ->when($filters['search'], function ($q, $search)
            {
                $q->whereHas('company', function ($q) use ($search)
                {
                    $q->where('nome', 'like', "%{$search}%")
                      ->orWhere('nif', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->with(['company', 'partner'])
            ->orderBy(
                $filters['sort'] === 'antigas' ? 'created_at' : 'created_at',
                $filters['sort'] === 'antigas' ? 'asc' : 'desc'
            )
            ->paginate(6);
    }

    /**
     * Find a license by Hash 
     */
    public function findByHash(string $hash)
    {
        return $this->findByField('hash', $hash)
                    ->orderBy('created_at', 'desc')
                    ->get();
    }

    /**
     * Find a license by company code (legacy system)
     */
    public function findByCompanyCode(int $companyCodeOrNif)
    {
        return $this->findByField('cod_empresa', $companyCodeOrNif)
            ->OrWhere('nif', $companyCodeOrNif)
            ->where('estado', '!=', 'Expirado')
            ->orderBy('created_at', 'desc')
            ->first();
    }

    /**
     * Get licenses that will expire soon (within next 7 days)
     */
    public function getExpiringLicenses()
    {
        $todayPlus7Days = now()->addDays(7)->toDateString();
        $today = now()->toDateString();

        return $this->findByField('estado', 'Activo')
            ->whereDate('data_create', '<=', $todayPlus7Days)
            ->whereDate('data_create', '>=', $today)
            ->orderBy('data_create', 'asc')
            ->get();
    }


    /**
     * Block or unblock a license
     */
    public function toggleBlockStatus(int $id, bool $block = true)
    {
        $status = $block ? 'Bloqueado' : 'Activo';

        return $this->update($id, [
            'estado' => $status,
            'updated_at' => now()
        ]);
    }

    /**
     * Delete a license
     */
    public function delete(int $id)
    {
        $license = $this->findById($id);

        if (!$license)
        {
            return false;
        }

        return $license->delete();
    }

    public function deleteLicenseOfTesteByCompanyId(string $companyId)
    {
        $license = License::where('cod_empresa', $companyId)
                            ->where('situacao', 'Teste')
                            ->first();
        if (!$license)
        {
            return false;
        }

        return $license->delete();
    }


    /**
     * Generate hash for license
     */
    public function generateHash(
    $nif,
    int $days,
    $data_inicial = null,
    $data_expira = null
    ) {
        $data_inicial = $data_inicial ?? date("Y-m-d");
        $data_expira = $data_expira ?? date('Y-m-d', strtotime("+{$days} days"));

        $message = $nif . ";tempo:{$days};data_inicial:" . $data_inicial . ";data_expira:" . $data_expira;

        return app(AsymmetricCrypto::class)->encrypt($message);
    }


}