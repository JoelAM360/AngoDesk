<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PartnerBalanceTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'partner_id',
        'type',
        'amount', // Valor da transação 
        'balance_before', // Saldo antes da transação
        'balance_after', // Saldo após a transação
        'description',
        'license_id', // ID da licença associada (se aplicável)
        'license_ia_id', // ID da licença de IA associada (se aplicável)
        'recharge_id', // ID da recarga associada (se aplicável)
        'created_by', // Quem criou a transação
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'balance_before' => 'decimal:2',
        'balance_after' => 'decimal:2',
    ];

    /**
     * Get the partner that owns the transaction.
     */
    public function partner()
    {
        return $this->belongsTo(Partner::class);
    }

    /**
     * Get the license associated with the transaction.
     */
    public function license()
    {
        return $this->belongsTo(License::class);
    }

    /**
     * Get the recharge associated with the transaction.
     */
    public function recharge()
    {
        return $this->belongsTo(PartnerBalanceRecharge::class, 'recharge_id');
    }

    /**
     * Get the user who created the transaction.
     */
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get formatted amount attribute.
     */
    public function getFormattedAmountAttribute()
    {
        $prefix = $this->type === 'license_emission' ? '-' : '+';
        return $prefix . 'AOA ' . number_format($this->amount, 2, ',', '.');
    }

    /**
     * Get type text attribute.
     */
    public function getTypeTextAttribute()
    {
        return match ($this->type) {
            'recharge' => 'Recarga',
            'license_emission' => 'Emissão de Licença',
            'refund' => 'Reembolso',
            'adjustment' => 'Ajuste',
            'bonus' => 'Bónus',
            default => 'Desconhecido',
        };
    }

    /**
     * Get type badge class attribute.
     */
    public function getTypeBadgeClassAttribute()
    {
        return match ($this->type) {
            'recharge' => 'badge-success',
            'license_emission' => 'badge-danger',
            'refund' => 'badge-info',
            'adjustment' => 'badge-warning',
            'bonus' => 'badge-primary',
            default => 'badge-secondary',
        };
    }

    /**
     * Scope a query to only include recharge transactions.
     */
    public function scopeRecharges($query)
    {
        return $query->where('type', 'recharge');
    }

    /**
     * Scope a query to only include license emission transactions.
     */
    public function scopeLicenseEmissions($query)
    {
        return $query->where('type', 'license_emission');
    }

    /**
     * Scope a query to only include refund transactions.
     */
    public function scopeRefunds($query)
    {
        return $query->where('type', 'refund');
    }

    /**
     * Scope a query to only include adjustment transactions.
     */
    public function scopeAdjustments($query)
    {
        return $query->where('type', 'adjustment');
    }
} 