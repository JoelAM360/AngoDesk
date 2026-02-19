<?php

namespace App\Services;

use App\Models\License;
use App\Models\Company;
use App\Models\Partner;
use App\Repositories\LicenseRepository;
use App\Repositories\LicenseANGRepository;
use App\Repositories\CompanyRepository;
use DateTime;
use Illuminate\Support\Facades\DB;
use Source\Api\Core\AsymmetricCrypto;

class LicenseServiceCopy
{
    protected $licenseRepository;
    protected $licenseANGRepository;
    protected $companyRepository;
    protected $asymmetricCrypto;

    /**
     * LicenseService constructor.
     */
    public function __construct(
        LicenseRepository $licenseRepository,
        LicenseANGRepository $licenseANGRepository,
        CompanyRepository $companyRepository,
        AsymmetricCrypto $asymmetricCrypto
    ) {
        $this->licenseRepository = $licenseRepository;
        $this->licenseANGRepository = $licenseANGRepository;
        $this->companyRepository = $companyRepository;
        $this->asymmetricCrypto = $asymmetricCrypto;
    }

    /**
     * Generate a new license for a company
     */
    public function generateLicense(array $data, Partner $partner)
    {
        //Process the data and create a new license
    }

    /**
     * Renew an existing license
     *
     * @param int $licenseId
     * @param int $days
     * @param bool $resetDays
     * @return bool
     */
    public function renewLicense(int $licenseId, int $days = 30, bool $resetDays = false)
    {
        // Find the license
        $license = $this->licenseRepository->findById($licenseId);

        if (!$license)
        {
            return false;
        }

        // Find the company
        $company = $this->companyRepository->findById($license->company_id);

        if (!$company)
        {
            return false;
        }

        DB::beginTransaction();

        try
        {
            // Determine new expiration date
            $dataActivation = new DateTime($license->data_solicitacao);

            if ($resetDays)
            {
                $dataRenewal = new DateTime();
            }
            else
            {
                // Check if license is expired, if so start from today
                $now = new DateTime();
                $expirationDate = new DateTime($license->data_create);
                $expirationDate->modify("+{$license->tempo} days");

                if ($now > $expirationDate)
                {
                    $dataRenewal = new DateTime();
                }
                else
                {
                    $dataRenewal = $expirationDate;
                }
            }

            $dataClone = clone $dataRenewal;
            $dataClone->modify("+{$days} days");

            // Generate new hash
            $newHash = $this->licenseRepository->generateHash($company, $days);

            // Update the license
            $updated = $this->licenseRepository->update($licenseId, [
                'hash' => $newHash,
                'tempo' => $this->asymmetricCrypto->encrypt((string)$days),
                'estado' => 'Activo',
                'data_create' => $dataRenewal->format('Y-m-d'),
                'updated_at' => now()
            ]);

            if ($updated)
            {
                DB::commit();
                return true;
            }
            else
            {
                DB::rollBack();
                return false;
            }
        }
        catch (\Exception $e)
        {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Extend an existing license
     *
     * @param int $licenseId
     * @param int $days
     * @param bool $resetDays
     * @return bool
     */
    public function extendLicense(int $licenseId, int $days = 30, bool $resetDays = false)
    {
        return $this->renewLicense($licenseId, $days, $resetDays);
    }

    /**
     * Get or create a company based on input data
     *
     * @param array $data
     * @return Company
     */
    protected function getOrCreateCompany(array $data)
    {
        // If we have an existing company ID, use it
        if (!empty($data['empresa_id']))
        {
            $company = $this->companyRepository->findById($data['empresa_id']);

            if ($company)
            {
                return $company;
            }
        }

        // Otherwise create a new company
        $companyData = [
            'nome' => $data['nome'] ?? '',
            'nif' => $data['nif'] ?? '',
            'regime' => $data['regime'] ?? 'Regime Geral',
            'contacto' => $data['tel_um'] ?? '',
            'email' => $data['email'] ?? '',
            'provincia' => $data['provincia'] ?? '',
            'cidade' => $data['cidade'] ?? '',
            'endereco' => $data['rua'] ?? ''
        ];

        return $this->companyRepository->create($companyData);
    }

    /**
     * Block or unblock a license
     *
     * @param int $licenseId
     * @param bool $block
     * @return bool
     */
    public function toggleBlockStatus(int $licenseId, bool $block = true)
    {
        return $this->licenseRepository->toggleBlockStatus($licenseId, $block);
    }

    /**
     * Check if a license is expired
     *
     * @param License $license
     * @return bool
     */
    public function isExpired(License $license)
    {
        $creationDate = new DateTime($license->data_create);
        $days = (int)$this->asymmetricCrypto->decrypt($license->tempo);
        $expirationDate = clone $creationDate;
        $expirationDate->modify("+{$days} days");

        return new DateTime() > $expirationDate;
    }

    /**
     * Get days remaining for a license
     *
     * @param License $license
     * @return int
     */
    public function getDaysRemaining(License $license)
    {
        if ($license->estado === 'Expirado' || $this->isExpired($license))
        {
            return 0;
        }

        $creationDate = new DateTime($license->data_create);
        $days = (int)$this->asymmetricCrypto->decrypt($license->tempo);
        $expirationDate = clone $creationDate;
        $expirationDate->modify("+{$days} days");

        $now = new DateTime();
        $daysRemaining = $now->diff($expirationDate)->days;

        return $daysRemaining > 0 ? $daysRemaining : 0;
    }
}