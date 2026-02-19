<?php

namespace App\Repositories;

use App\Models\Partner;
use App\Models\PartnerBalanceRecharge;
use App\Models\PartnerBalanceTransaction;
use Illuminate\Support\Facades\DB;
use Exception;

class PartnerBalanceRepository
{
    /**
     * Create a new balance recharge request.
     *
     * @param Partner $partner
     * @param array $data
     * @return PartnerBalanceRecharge
     */
    public function createRecharge(Partner $partner, array $data): PartnerBalanceRecharge
    {
        if (auth()->user()->level >= 3)
        {
            if ($data['type'] == 'add')
            {
                $partner->balance += $data['amount'];
            }
            elseif ($data['type'] == 'subtract')
            {
                $partner->balance -= $data['amount'];
            }
            $status = 'approved';
            $partner->save();
        }
        else
        {
            $status = 'pending';
        }

        $recharge = PartnerBalanceRecharge::create([
            'partner_id' => $partner->id,
            'amount' => $data['amount'],
            'payment_method' => $data['payment_method'] ?? null,
            'reference' => $data['reference'] ?? null,
            'description' => $data['description'] ?? null,
            'status' => $status,
        ]);

        if ($status === 'approved')
        {
            $this->addBalanceToPartner($recharge->partner, $recharge->amount, $recharge->id, auth()->user()->id);
        }

        return $recharge;
    }
    

    /**
     * Process a recharge (approve or reject).
     *
     * @param PartnerBalanceRecharge $recharge
     * @param string $status
     * @param int $processedBy
     * @param string|null $notes
     * @return bool
     */
    public function processRecharge(PartnerBalanceRecharge $recharge, string $status, int $processedBy, ?string $notes = null): bool
    {
        try
        {
            DB::beginTransaction();

            $recharge->update([
                'status' => $status,
                'processed_at' => now(),
                'processed_by' => $processedBy,
                'description' => $notes ? ($recharge->description ? $recharge->description . "\n\n" . $notes : $notes) : $recharge->description,
            ]);

            if ($status === 'approved')
            {
                $this->addBalanceToPartner($recharge->partner, $recharge->amount, $recharge->id, $processedBy);
            }

            DB::commit();
            return true;
        }
        catch (Exception $e)
        {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Add balance to partner and create transaction record.
     *
     * @param Partner $partner
     * @param float $amount
     * @param int|null $rechargeId
     * @param int|null $createdBy
     * @return bool
     */
    public function addBalanceToPartner(Partner $partner, float $amount, ?int $rechargeId = null, ?int $createdBy = null): bool
    {
        try
        {
            DB::beginTransaction();

            $balanceBefore = $partner->balance;
            $balanceAfter = $balanceBefore + $amount;

            // Update partner balance
            $partner->update(['balance' => $balanceAfter]);

            // Create transaction record
            PartnerBalanceTransaction::create([
                'partner_id' => $partner->id,
                'type' => 'recharge',
                'amount' => $amount,
                'balance_before' => $balanceBefore,
                'balance_after' => $balanceAfter,
                'description' => 'Recarga de saldo',
                'recharge_id' => $rechargeId,
                'created_by' => $createdBy,
            ]);

            DB::commit();
            return true;
        }
        catch (Exception $e)
        {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Deduct balance from partner for license emission.
     */
    public function deductBalanceForLicense(Partner $partner, float $amount, ?int $createdBy = null, $licencaId=null, $msg): bool
    {
        try
        {
            DB::beginTransaction();

            if (!$partner->hasSufficientBalance($amount))
            {
                throw new Exception('Saldo insuficiente para emitir a licença.');
            }

            $useBalance = $partner->useBalance($amount);
            $balanceBefore = $useBalance['balance'];
            $balanceAfter = $balanceBefore - $amount;

            // Update partner balance
            $partner->update([$useBalance['type'] => $balanceAfter]);
            if ($useBalance['type'] == "balance")
            {
                // Create transaction record
                PartnerBalanceTransaction::create([
                    'partner_id' => $partner->id,
                    'license_id' => $licencaId,
                    'type' => 'license_emission',
                    'amount' => $amount,
                    'balance_before' => $balanceBefore,
                    'balance_after' => $balanceAfter,
                    'description' => $msg,
                    'created_by' => $createdBy,
                ]);
            }

            DB::commit();
            return true;
        }
        catch (Exception $e)
        {
            DB::rollBack();
            throw $e;
        }
    }

    public function deductBalanceForLicenseIA(Partner $partner, ?int $createdBy = null, $amount,$msg = null): bool
    {
        try
        {
            DB::beginTransaction();
            if (!$partner->hasSufficientBalanceIA($amount))
            {
                throw new Exception('Saldo insuficiente para emitir a licença.');
            }

            $balanceFreeNow = ($partner->balance_free == 0.0 ? $partner->balance : $partner->balance_free) - $amount;

            // Update partner balance
            if ($partner->balance_free == 0.0) {
                $partner->update(['balance' => $balanceFreeNow]);
            } else {
                $partner->update(['balance_free' => $balanceFreeNow]);
            }
            
            // Create transaction record
            PartnerBalanceTransaction::create([
                'partner_id' => $partner->id,
                'type' => 'license_emission',
                'amount' => $amount,
                'balance_before' => ($partner->balance_free == 0.0 ? $partner->balance : $partner->balance_free),
                'balance_after' => $balanceFreeNow,
                'description' => $msg,
                'created_by' => $createdBy,
            ]);

            DB::commit();
            return true;
        }
        catch (Exception $e)
        {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Get partner balance transactions with pagination.
     *
     * @param Partner $partner
     * @param int $perPage
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function getPartnerTransactions(Partner $partner, int $perPage = 15)
    {
        return $partner->balanceTransactions()
            ->with(['license', 'recharge', 'createdBy'])
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    /**
     * Get partner balance recharges with pagination.
     *
     * @param Partner $partner
     * @param int $perPage
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function getPartnerRecharges(Partner $partner, int $perPage = 15)
    {
        return $partner->balanceRecharges()
            ->with(['processedBy'])
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    /**
     * Get all pending recharges.
     *
     * @param int $perPage
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function getPendingRecharges(int $perPage = 15)
    {
        return PartnerBalanceRecharge::with(['partner.user', 'processedBy'])
            ->pending()
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    /**
     * Get partner balance summary.
     *
     * @param Partner $partner
     * @return array
     */
    public function getPartnerBalanceSummary(Partner $partner): array
    {
        $transactions = $partner->balanceTransactions();

        return [
            'current_balance' => $partner->balance,
            'total_recharges' => $transactions->recharges()->sum('amount'),
            'total_license_emissions' => $transactions->licenseEmissions()->sum('amount'),
            'total_refunds' => $transactions->refunds()->sum('amount'),
            'total_adjustments' => $transactions->adjustments()->sum('amount'),
            'transaction_count' => $transactions->count(),
        ];
    }
}