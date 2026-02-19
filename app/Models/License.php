<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Source\Api\Core\AsymmetricCrypto;

class License extends Model
{
    use HasFactory;

    /**
     * Nome da tabela
     *
     * @var string
     */
    protected $table = 'licenses';

    /**
     * Chave primária
     *
     * @var string
     */
   # protected $primaryKey = 'id_confi';

    /**
     * Indica se a chave primária é incremental
     *
     * @var bool
     */
    #public $incrementing = true;

    /**
     * Os atributos que são atribuíveis em massa.
     *
     * @var array<int, string>
     */
    protected $fillable = [
    'company_id',
    'partner_id',
    'technician_id',
    'tipo_licenca',
    'data_activacao',
    'modulo',
    'PC_nome',
    'sistema_operativo',
    'processador',
    'hd',
    'placa',
    'situacao',
    'hash',
    'tempo',
    'estado',
    'data_renovacao',
    'cod_empresa',
    'dispositivos_permitidos',
    'numero_de_usuario'
    ];


    /**
     * Os atributos que devem ser convertidos.
     *
     * @var array<string, string>
     */
    protected $casts = [
    'data_activacao' => 'datetime',
    'data_renovacao' => 'datetime',
    'dispositivos_permitidos' => 'integer',
    ];

    /**
     * Obtém a empresa associada à licença
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class, 'company_id', 'id');
    }

    public function transaction() {
        return $this->hasOne(PartnerBalanceTransaction::class, 'license_id', 'id');
    }

    public function transactionByDate()
    {
        return $this->hasOne(PartnerBalanceTransaction::class, 'created_at', 'created_at');
    }


    /**
     * Obtém o parceiro associado à licença
     */
    public function partner(): BelongsTo
    {
        return $this->belongsTo(Partner::class);
    }

    /**
     * Obtém o técnico associado à licença
     */
    public function technician(): BelongsTo
    {
        return $this->belongsTo(Technician::class, 'technician_id');
    }

    /**
     * Verifica se a licença está ativa
     *
     * @return bool
     */
    public function isActive(): bool
    {
        return $this->status === 'Activo';
    }

    /**
     * Verifica se a licença está expirada
     *
     * @return bool
     */
    public function isExpired(): bool
    {
        if ($this->status === 'Expirado')
        {
            return true;
        }

        if (!$this->data_renovacao)
        {
            return false;
        }

        return now() > $this->data_renovacao;
    }

    /**
     * Verifica se a licença está bloqueada
     *
     * @return bool
     */
    public function isBlocked(): bool
    {
        return $this->status === 'Suspensa' || $this->situacao === 'Bloqueado';
    }

    /**
     * Obtém o número de dias restantes da licença
     *
     * @return int
     */
    public function getRemainingDays(): int
    {
        if ($this->isExpired() || !$this->data_renovacao)
        {
            return 0;
        }

        return now()->diffInDays($this->data_renovacao, false);
    }

    /**
     * Gera um hash para a licença
     *
     * @param int $days
     * @return string
     */
    public static function createLicenseHash($company, int $days = 15): string
    {
        $mensagem = $company['nif'] . ";tempo:" . $days . ";data_inicial:" . now()->format('Y-m-d') . ";data_expira:" . now()->addDays($days)->format('Y-m-d');
        return AsymmetricCrypto::encrypt($mensagem);
    }

    /**
     * Decodifica a licença
     *
     * @return array
     */
    public function decodeLicense(): array
    {
        try
        {
            $decrypted = AsymmetricCrypto::decrypt($this->licenca);
            $parts = explode(';', $decrypted);

            $result = ['nif' => $parts[0]];

            foreach (array_slice($parts, 1) as $part)
            {
                list($key, $value) = explode(':', $part);
                $result[$key] = $value;
            }

            return $result;
        }
        catch (\Exception $e)
        {
            return [];
        }
    }

    /**
     * Atualiza o tempo restante da licença
     *
     * @return bool
     */
    public function updateRemainingTime(): bool
    {
        try
        {
            $licenseData = $this->decodeLicense();

            if (empty($licenseData) || !isset($licenseData['data_expira']) || !isset($licenseData['tempo']))
            {
                return false;
            }

            $today = now()->format('Y-m-d');
            $expireDate = $licenseData['data_expira'];

            // Calcula os dias restantes
            $daysLeft = now()->diffInDays(
                \Carbon\Carbon::createFromFormat('Y-m-d', $expireDate),
                false
            );

            // Se a data de atualização não for hoje, decrementar o tempo
            if ($this->data_update && $this->data_update->format('Y-m-d') !== $today)
            {
                // Atualiza o tempo restante
                $this->tempo = AsymmetricCrypto::encrypt((string)$daysLeft);
                $this->data_renovacao = $expireDate;
                $this->data_update = now();

                // Se o tempo acabou, marca como expirado
                if ($daysLeft <= 0 && $this->status === 'Activo')
                {
                    $this->status = 'Expirado';
                    $this->tempo = AsymmetricCrypto::encrypt('0');
                }

                return $this->save();
            }

            return true;
        }
        catch (\Exception $e)
        {
            \Log::error('Erro ao atualizar tempo da licença: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Renova a licença por um número específico de dias
     *
     * @param int $days
     * @return bool
     */
    public function renew(int $days = 30): bool
    {
        try
        {
            // Obtém a empresa associada
            $company = $this->company;

            if (!$company)
            {
                return false;
            }

            // Cria uma nova hash para a licença
            $this->licenca = self::createLicenseHash($company, $days);
            $this->tempo = AsymmetricCrypto::encrypt((string)$days);
            $this->status = 'Activo';
            $this->situacao = 'Activo';
            $this->data_activacao = now();
            $this->data_renovacao = now()->addDays($days);
            $this->data_update = now();

            return $this->save();
        }
        catch (\Exception $e)
        {
            \Log::error('Erro ao renovar licença: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Bloqueia ou desbloqueia a licença
     *
     * @param bool $block
     * @return bool
     */
    public function toggleBlock(bool $block = true): bool
    {
        $this->status = $block ? 'Suspensa' : 'Activo';
        $this->situacao = $block ? 'Bloqueado' : 'Activo';
        return $this->save();
    }
}