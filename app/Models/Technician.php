<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Technician extends Model
{
    use HasFactory;

    /**
     * Os atributos que são atribuíveis em massa.
     *
     * @var array<int, string>
     */
    protected $fillable = [
    'user_id',
    'partner_id',
    'bi',
    'active'
    ];

    /**
     * Os atributos que devem ser convertidos.
     *
     * @var array<string, string>
     */
    protected $casts = [
    'active' => 'boolean',
    ];

    //Partner of Technician:
    public static function partnerOfTechnician()
    {
        if (auth()->user()->loadMissing('technician')->technician)
        {
            $technician = auth()->user()->technician;
            $technician_id = $technician ? $technician->id : null;
            $partner_id = $technician->partner_id;
            return [
                'partner_id' => $partner_id,
                'technician_id' => $technician_id
            ];
        }

        return [
            'partner_id' => null,
            'technician_id' => null
        ];
    }

    /**
     * Obtém o usuário associado ao técnico.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Obtém o parceiro associado ao técnico (se houver).
     */
    public function partner(): BelongsTo
    {
        return $this->belongsTo(Partner::class);
    }

    /**
     * Verifica se o técnico está ativo.
     */
    public function isActive(): bool
    {
        return $this->active;
    }

    /**
     * Verifica se o técnico pertence a um parceiro.
     */
    public function belongsToPartner(): bool
    {
        return !is_null($this->partner_id);
    }

    /**
     * Retorna o texto do status.
     */
    public function getStatusTextAttribute(): string
    {
        return $this->active ? 'Ativo' : 'Inativo';
    }
}