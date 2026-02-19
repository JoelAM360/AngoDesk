<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Partner extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
    'user_id',
    'company_name',
    'responsible_name',
    'nif',
    'logo',
    'registration_date',
    'city_id',
    'contract_start_date',
    'contract_end_date',
    'has_accepted_terms',
    'terms_accepted_at',
    'is_active', // Adicionado campo is_active
    'status_reason', // Motivo para desativação (opcional)
    'balance', // Saldo do parceiro
    'balance_free', //Saldo gratis do parceiro
    "balance_bonus",
    'phone_company',
    'seller_id',
    'contract_details',
    'types_of_service',
    'proveniencia_id',
    'price',
    'balance_free_start_date',
    'balance_free_end_date'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
    'registration_date' => 'datetime',
    'balance_free_start_date' => 'datetime',
    'balance_free_end_date' => 'datetime',
    'contract_start_date' => 'date',
    'contract_end_date' => 'date',
    'has_accepted_terms' => 'boolean',
    'terms_accepted_at' => 'datetime',
    'is_active' => 'boolean', // Assegura que is_active é tratado como booleano
    'balance' => 'decimal:2', // Saldo com 2 casas decimais
    ];

    //isPartner:
    public static function isPartner()
    {
        if (auth()->user()->level == 1 || auth()->user()->level == 2)
        {
            $partner = auth()->user()->loadMissing('partner')->partner;
            return $partner ? $partner->id : null;
        }

        return null;
    }

    /**
     * Get the user associated with the partner.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function technicians()
    {
        return $this->hasMany(Technician::class);
    }

    public function seller()
    {
        return $this->belongsTo(Seller::class);
    }

    public function proveniencia()
    {
        return $this->belongsTo(Proveniencia::class);
    }

    /**
     * Get the city associated with the partner.
     */
    public function city()
    {
        return $this->belongsTo(City::class);
    }

    public function suggestions()
    {
        return $this->hasMany(Suggestion::class);
    }

    /**
     * Get the licenses issued by this partner.
     */
    public function licenses()
    {
        return $this->hasMany(License::class);
    }

    /**
     * Get the active licenses issued by this partner.
     */
    public function activeLicenses()
    {
        return $this->licenses()->where('estado', 'Activo');
    }

    /**
     * Get the blocked licenses issued by this partner.
     */
    public function blockedLicenses()
    {
        return $this->licenses()->where('estado', 'Bloqueado');
    }

    /**
     * Get the expired licenses issued by this partner.
     */
    public function expiredLicenses()
    {
        return $this->licenses()->where('estado', 'Expirado');
    }

    /**
     * Get the logo URL.
     *
     * @return string
     */
    public function getLogoUrlAttribute()
    {
        if ($this->logo)
        {
            return asset('storage/' . $this->logo);
        }

        return asset('images/default-company-logo.png');
    }

    /**
     * Get the initial letters for avatar/placeholder.
     *
     * @return string
     */
    public function getInitialsAttribute()
    {
        $words = explode(' ', $this->company_name);
        $initials = '';

        foreach ($words as $word)
        {
            $initials .= strtoupper(substr($word, 0, 1));
        }

        return substr($initials, 0, 2);
    }

    /**
     * Verifica se o parceiro está ativo.
     *
     * @return bool
     */
    public function isActive()
    {
        return $this->is_active;
    }

    // Adicionar método acessor para obter a duração do contrato
    public function getContractDurationAttribute()
    {
        if (!$this->contract_start_date || !$this->contract_end_date)
        {
            return null;
        }

        $start = \Carbon\Carbon::parse($this->contract_start_date);
        $end = \Carbon\Carbon::parse($this->contract_end_date);

        $diffInMonths = $start->diffInMonths($end);
        $diffInYears = $start->diffInYears($end);

        if ($diffInYears > 0)
        {
            return $diffInYears . ($diffInYears == 1 ? ' ano' : ' anos') .
                   ($diffInMonths % 12 > 0 ? ' e ' . ($diffInMonths % 12) . ($diffInMonths % 12 == 1 ? ' mês' : ' meses') : '');
        }

        return $diffInMonths . ($diffInMonths == 1 ? ' mês' : ' meses');
    }

    // Adicionar método acessor para verificar se o contrato está ativo
    public function getIsContractActiveAttribute()
    {
        if (!$this->contract_start_date || !$this->contract_end_date)
        {
            return false;
        }

        $now = \Carbon\Carbon::now();
        $start = \Carbon\Carbon::parse($this->contract_start_date);
        $end = \Carbon\Carbon::parse($this->contract_end_date);

        return $now->between($start, $end);
    }

    // Adicionar método acessor para obter o status do contrato
    public function getContractStatusAttribute()
    {
        if (!$this->contract_start_date || !$this->contract_end_date)
        {
            return 'Sem contrato';
        }

        $now = \Carbon\Carbon::now();
        $start = \Carbon\Carbon::parse($this->contract_start_date);
        $end = \Carbon\Carbon::parse($this->contract_end_date);

        if ($now->lt($start))
        {
            return 'Contrato agendado';
        }
        else if ($now->between($start, $end))
        {
            // Verifica se está próximo do fim do contrato (menos de 30 dias)
            if ($now->diffInDays($end) <= 30)
            {
                return 'Expirando em breve (' . $now->diffInDays($end) . ' dias)';
            }
            return 'Contrato ativo';
        }
        else
        {
            return 'Contrato expirado';
        }
    }

    // Adicionar formatação das datas de contrato
    public function getFormattedContractStartDateAttribute()
    {
        return $this->contract_start_date ? \Carbon\Carbon::parse($this->contract_start_date)->format('d/m/Y') : 'N/A';
    }

    public function getFormattedContractEndDateAttribute()
    {
        return $this->contract_end_date ? \Carbon\Carbon::parse($this->contract_end_date)->format('d/m/Y') : 'N/A';
    }


    /**
     * Verifica se o parceiro aceitou os termos
     *
     * @return bool
     */
    public function hasAcceptedTerms()
    {
        return $this->has_accepted_terms;
    }

    /**
     * Registra o aceite dos termos pelo parceiro
     *
     * @param string $termsVersion
     * @param string $ipAddress
     * @return void
     */
    public function acceptTerms($termsVersion = '1.0', $ipAddress = null)
    {
        $this->has_accepted_terms = true;
        $this->terms_accepted_at = now();
        $this->save();

        // Registrar o aceite detalhado na tabela terms_acceptances
        TermsAcceptance::create([
            'user_id' => $this->user_id,
            'terms_version' => $termsVersion,
            'accepted_at' => now(),
            'ip_address' => $ipAddress,
        ]);
    }

    /**
     * Get the balance recharges for this partner.
     */
    public function balanceRecharges()
    {
        return $this->hasMany(PartnerBalanceRecharge::class);
    }

    /**
     * Get the balance transactions for this partner.
     */
    public function balanceTransactions()
    {
        return $this->hasMany(PartnerBalanceTransaction::class);
    }

    /**
     * Check if partner has sufficient balance for license emission.
     *
     * @param float $licenseCost
     * @return bool
     */
    public function hasSufficientBalance($licenseCost)
    {
        $condition = $this->balance_bonus < $licenseCost;
        return ($condition ? $this->balance : $this->balance_bonus) >= $licenseCost;
    }

    public function useBalance($licenseCost)
    {
        $condition = $this->balance_bonus < $licenseCost;
        return ($condition ? ["balance" => $this->balance, "type" => "balance"] : ["balance" => $this->balance_bonus, "type" => "balance_bonus"]);
    }

    public function hasSufficientBalanceIA($licenseCost)
    {
        return ($this->balance_free == 0.0 ? $this->balance : $this->balance_free) >= $licenseCost;
    }

    /**
     * Get formatted balance attribute.
     *
     * @return string
     */
    public function getFormattedBalanceAttribute()
    {
        return 'AOA ' . number_format($this->balance, 2, ',', '.');
    }

    /**
     * Check if partner is level 1 or 2 (requires balance).
     *
     * @return bool
     */
    public function requiresBalance()
    {
        return in_array($this->user->level, ['1', '2']);
    }
}