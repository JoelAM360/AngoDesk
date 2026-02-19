<?php

namespace App\Services;

use App\Models\Partner;
use App\Models\PartnerBalanceRecharge;
use App\Models\License;
use App\Repositories\PartnerBalanceRepository;
use App\Http\Requests\PartnerBalanceRechargeRequest;
use App\Http\Requests\ProcessRechargeRequest;
use Illuminate\Support\Facades\Auth;
use Exception;

class PartnerBalanceService
{
    protected $balanceRepository;

    public function __construct(PartnerBalanceRepository $balanceRepository)
    {
        $this->balanceRepository = $balanceRepository;
    }

    /**
     * Request a balance recharge for a partner.
     *
     * @param Partner $partner
     * @param PartnerBalanceRechargeRequest $request
     * @return PartnerBalanceRecharge
     * @throws Exception
     */
    public function requestRecharge(Partner $partner, array $request): PartnerBalanceRecharge
    {
        // Check if partner requires balance (level 1 or 2)
        if (!$partner->requiresBalance())
        {
            throw new Exception('Este parceiro não requer sistema de saldo.');
        }

        return $this->balanceRepository->createRecharge($partner, $request);
    }

    /**
     * Process a recharge request (approve or reject).
     *
     * @param PartnerBalanceRecharge $recharge
     * @param ProcessRechargeRequest $request
     * @return bool
     * @throws Exception
     */
    public function processRecharge(PartnerBalanceRecharge $recharge, ProcessRechargeRequest $request): bool
    {
        $status = $request->validated()['status'];
        $notes = $request->validated()['notes'] ?? null;
        $processedBy = Auth::id();

        return $this->balanceRepository->processRecharge($recharge, $status, $processedBy, $notes);
    }

    /**
     * Check if partner can emit a license based on balance.
     *
     * @param Partner $partner
     * @param float $licenseCost
     * @return bool
     */
    public function canEmitLicense(Partner $partner, float $licenseCost): bool
    {
        // If partner doesn't require balance, they can always emit
        if (!$partner->requiresBalance())
        {
            return true;
        }

        return $partner->hasSufficientBalance($licenseCost);
    }

    /**
     * Deduct balance for license emission.
     *
     * @param Partner $partner
     * @param License $license
     * @param float $licenseCost
     * @return bool
     * @throws Exception
     */
    public function deductBalanceForLicense(Partner $partner, float $licenseCost, $licencaId, $msg): bool
    {
        
        // If partner doesn't require balance, no deduction needed
        if (!$partner->requiresBalance())
        {
            return true;
        }

        if (!$this->canEmitLicense($partner, $licenseCost))
        {
            throw new Exception('Saldo insuficiente para emitir a licença. Saldo atual: ' . $partner->formatted_balance);
        }

        return $this->balanceRepository->deductBalanceForLicense($partner, $licenseCost, Auth::id(), $licencaId, $msg);
    }

    public function deductBalanceForLicenseIA(Partner $partner, float $licenseCost, $msg): bool
    {
        // If partner doesn't require balance, no deduction needed
        if (!$partner->requiresBalance())
        {
            return true;
        }
        return $this->balanceRepository->deductBalanceForLicenseIA($partner, Auth::id(), $licenseCost,  $msg);
    }

    /**
     * Get partner balance summary.
     *
     * @param Partner $partner
     * @return array
     */
    public function getPartnerBalanceSummary(Partner $partner): array
    {
        return $this->balanceRepository->getPartnerBalanceSummary($partner);
    }

    /**
     * Get partner transactions.
     *
     * @param Partner $partner
     * @param int $perPage
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function getPartnerTransactions(Partner $partner, int $perPage = 15)
    {
        return $this->balanceRepository->getPartnerTransactions($partner, $perPage);
    }

    /**
     * Get partner recharges.
     *
     * @param Partner $partner
     * @param int $perPage
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function getPartnerRecharges(Partner $partner, int $perPage = 15)
    {
        return $this->balanceRepository->getPartnerRecharges($partner, $perPage);
    }

    /**
     * Get all pending recharges.
     *
     * @param int $perPage
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function getPendingRecharges(int $perPage = 15)
    {
        return $this->balanceRepository->getPendingRecharges($perPage);
    }

    /**
     * Calculate license cost based on partner level and license type.
     *
     * @param Partner $partner
     * @param string $licenseType
     * @param int $duration
     * @return float
     */
    public function calculateLicenseCost(Partner $partner, string $licenseType, int $duration = 30): float
    {
        // Base costs for different license types
        $baseCosts = [
            'standard' => 50.00,
            'premium' => 100.00,
            'enterprise' => 200.00,
        ];

        $baseCost = $baseCosts[$licenseType] ?? 50.00;

        // Apply partner level discount
        $discount = match ($partner->user->level)
        {
                                '1' => 0.20, // 20% discount for level 1
                                '2' => 0.10, // 10% discount for level 2
                                default => 0.00,
        };

        $cost = $baseCost * ($duration / 30); // Pro-rate for duration
        $discountedCost = $cost * (1 - $discount);

        return round($discountedCost, 2);
    }

    public function calcularDesconto($partner_id, $tipo_licenca, $dias, $newLicense)
    {
        ///Preço Licença:
        $prices = [
            '1' => 5000,
            '2' => 3500,
        ];

        // Verificar saldo do parceiro antes de emitir a licença
        if ($partner_id)
        {
            $partner = Partner::find($partner_id);
            if ($partner && $partner->requiresBalance())
            {

                $licenseCost = $prices[auth()->user()->level];
                // Verificar se o parceiro tem saldo suficiente
                if (!$this->canEmitLicense($partner, $licenseCost))
                {
                    return false;
                }
            }
        }

        // Deduzir saldo do parceiro após criar a licença
        if ($partner_id && $partner && $partner->requiresBalance())
        {
            $this->deductBalanceForLicense($partner, $newLicense, $licenseCost);
        }
    }

    /**
     * Get license cost information for display.
     *
     * @param Partner $partner
     * @param string $licenseType
     * @param int $duration
     * @return array
     */
    public function getLicenseCostInfo(Partner $partner, string $licenseType, int $duration = 30): array
    {
        $cost = $this->calculateLicenseCost($partner, $licenseType, $duration);
        $canAfford = $this->canEmitLicense($partner, $cost);

        return [
            'cost' => $cost,
            'formatted_cost' => 'AOA ' . number_format($cost, 2, ',', '.'),
            'can_afford' => $canAfford,
            'current_balance' => $partner->balance,
            'formatted_balance' => $partner->formatted_balance,
            'remaining_after' => $canAfford ? $partner->balance - $cost : 0,
            'formatted_remaining' => $canAfford ? 'AOA ' . number_format($partner->balance - $cost, 2, ',', '.') : 'N/A',
        ];
    }
}