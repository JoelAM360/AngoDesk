<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PartnerBalanceRecharge extends Model
{
    use HasFactory;

    protected $fillable = [
        'partner_id',
        'amount',
        'payment_method',
        'reference', // Referência do pagamento
        'description',
        'status',
        'processed_at', // Data de processamento do recarregamento
        'processed_by', // Quem processou o recarregamento
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'processed_at' => 'datetime',
    ];

    /**
     * Get the partner that owns the recharge.
     */
    public function partner()
    {
        return $this->belongsTo(Partner::class);
    }

    /**
     * Get the user who processed the recharge.
     */
    public function processedBy()
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    /**
     * Get the balance transactions for this recharge.
     */
    public function balanceTransactions()
    {
        return $this->hasMany(PartnerBalanceTransaction::class, 'recharge_id');
    }

    /**
     * Get formatted amount attribute.
     */
    public function getFormattedAmountAttribute()
    {
        return 'AOA ' . number_format($this->amount, 2, ',', '.');
    }

    /**
     * Get status text attribute.
     */
    public function getStatusTextAttribute()
    {
        return match ($this->status) {
            'pending' => 'Pendente',
            'approved' => 'Aprovado',
            'rejected' => 'Rejeitado',
            default => 'Desconhecido',
        };
    }

    /**
     * Get status badge class attribute.
     */
    public function getStatusBadgeClassAttribute()
    {
        return match ($this->status) {
            'pending' => 'badge-warning',
            'approved' => 'badge-success',
            'rejected' => 'badge-danger',
            default => 'badge-secondary',
        };
    }

    /**
     * Scope a query to only include pending recharges.
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope a query to only include approved recharges.
     */
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    /**
     * Scope a query to only include rejected recharges.
     */
    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }
} 