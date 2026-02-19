<?php

namespace App\Repositories;

use App\Models\Partner;
use App\Models\PartnerBalanceRecharge;
use App\Models\PartnerBalanceTransaction;
use Illuminate\Support\Facades\DB;
use Exception;

class PartnerBalanceRepository
{
    /* ==========================================================
     |  RECARGAS
     ========================================================== */

    public function createRecharge(Partner $partner, array $data): PartnerBalanceRecharge
    {
        return DB::transaction(function () use ($partner, $data)
        {
            $approved = auth()->user()->level >= 3;

            if ($data['type'] == 'add')
            {
                $recharge = PartnerBalanceRecharge::create([
                'partner_id' => $partner->id,
                'amount' => $data['amount'],
                'payment_method' => $data['payment_method'] ?? null,
                'reference' => $data['reference'] ?? null,
                'description' => $data['description'] ?? null,
                'status' => $approved ? 'approved' : 'pending',
                'processed_by' => $approved ? auth()->id() : null,
                'processed_at' => $approved ? now() : null,
                ]);
            }

            if ($approved)
            {
                $this->applyBalanceChange(
                    partner: $partner,
                    amount: $data['amount'],
                    operation: $data['type'],
                    type: $data['type'] == 'add' ? 'recharge': 'adjustment',
                    rechargeId: $recharge->id ?? null ,
                    createdBy: auth()->id(),
                    description: $data['type'] == 'add' ? 'Recarga aprovada' : $data['description']
                );
            }

            return $recharge;
        });
    }

    public function processRecharge(
        PartnerBalanceRecharge $recharge,
        string $status,
        int $processedBy,
        ?string $notes = null
    ): bool {
        return DB::transaction(function () use ($recharge, $status, $processedBy, $notes)
        {

            if ($recharge->status !== 'pending')
            {
                throw new Exception('Esta recarga já foi processada.');
            }

            $recharge->update([
                'status' => $status,
                'processed_by' => $processedBy,
                'processed_at' => now(),
                'description' => $notes
                    ? trim(($recharge->description ?? '') . "\n\n" . $notes)
                    : $recharge->description,
            ]);

            if ($status === 'approved')
            {
                $this->applyBalanceChange(
                    partner: $recharge->partner,
                    amount: $recharge->amount,
                    operation: 'credit',
                    type: 'recharge',
                    rechargeId: $recharge->id,
                    createdBy: $processedBy,
                    description: 'Recarga aprovada manualmente'
                );
            }

            return true;
        });
    }

    /* ==========================================================
     |  DÉBITO DE LICENÇA
     ========================================================== */

    public function deductBalanceForLicense(
        Partner $partner,
        float $amount,
        int $licenseId,
        ?int $createdBy = null,
        ?string $msg = null
    ): bool {
        return DB::transaction(function () use ($partner, $amount, $licenseId, $createdBy, $msg)
        {

            if (!$partner->hasSufficientBalance($amount))
            {
                throw new Exception('Saldo insuficiente para emitir a licença.');
            }

            $balanceSource = $partner->useBalance($amount);
            // ['type' => 'balance' | 'balance_free', 'balance' => valor_atual]

            $this->applyBalanceChange(
                partner: $partner,
                amount: $amount,
                operation: 'debit',
                type: 'license_emission',
                licenseId: $licenseId,
                createdBy: $createdBy,
                balanceField: $balanceSource['type'],
                description: $msg ?? 'Emissão de licença'
            );

            return true;
        });
    }

    /* ==========================================================
     |  MÉTODO CENTRAL (ÚNICO PONTO DE ALTERAÇÃO DE SALDO)
     ========================================================== */

    private function applyBalanceChange(
        Partner $partner,
        float $amount,
        string $operation, // credit | debit
        string $type,
        ?int $rechargeId = null,
        ?int $licenseId = null,
        ?int $createdBy = null,
        string $balanceField = 'balance',
        ?string $description = null
    ): void {
        $balanceBefore = $partner->{$balanceField};

        $balanceAfter = match ($operation)
        {
                    'add' => $balanceBefore + $amount,
                    'subtract' => $balanceBefore - $amount,
                    default => throw new Exception('Operação inválida.')
        };

        
        if ($balanceAfter < 0)
        {
            throw new Exception('Saldo não pode ficar negativo.');
        }

        $partner->update([
            $balanceField => $balanceAfter
        ]);

        PartnerBalanceTransaction::create([
            'partner_id' => $partner->id,
            'recharge_id' => $rechargeId,
            'license_id' => $licenseId,
            'type' => $type,
            'amount' => $amount,
            'balance_before' => $balanceBefore,
            'balance_after' => $balanceAfter,
            'description' => $description,
            'created_by' => $createdBy,
        ]);
    }

    /* ==========================================================
     |  CONSULTAS
     ========================================================== */

    public function getPartnerTransactions(Partner $partner, int $perPage = 15)
    {
        return $partner->balanceTransactions()
            ->with(['license', 'recharge', 'createdBy'])
            ->latest()
            ->paginate($perPage);
    }

    public function getPartnerRecharges(Partner $partner, int $perPage = 15)
    {
        return $partner->balanceRecharges()
            ->with(['processedBy'])
            ->latest()
            ->paginate($perPage);
    }

    public function getPendingRecharges(int $perPage = 15)
    {
        return PartnerBalanceRecharge::with(['partner.user', 'processedBy'])
            ->where('status', 'pending')
            ->latest()
            ->paginate($perPage);
    }

    public function getPartnerBalanceSummary(Partner $partner): array
    {
        $transactions = $partner->balanceTransactions();

        return [
            'current_balance' => $partner->balance,
            'total_recharges' => $transactions->where('type', 'recharge')->sum('amount'),
            'total_license_emission' => $transactions->where('type', 'license_emission')->sum('amount'),
            'transaction_count' => $transactions->count(),
        ];
    }
}
