<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LicenseNotification extends Model
{
    use HasFactory;

    /**
     * Os atributos que são atribuíveis em massa.
     *
     * @var array<int, string>
     */
    protected $fillable = [
    'user_id',
    'license_id',
    'title',
    'message',
    'type',
    'is_read',
    'action_url'
    ];

    /**
     * Os atributos que devem ser convertidos.
     *
     * @var array<string, string>
     */
    protected $casts = [
    'is_read' => 'boolean',
    ];

    /**
     * Obter o usuário associado à notificação.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Obter a licença associada à notificação.
     */
    public function license(): BelongsTo
    {
        return $this->belongsTo(License::class);
    }

    /**
     * Cria uma notificação para um usuário sobre renovação de licença
     * quando o parceiro que emitiu não tem parceria ativa.
     *
     * @param int $userId - ID do usuário a ser notificado
     * @param int $licenseId - ID da licença a ser renovada
     * @param string $licenseCode - Código ou número da licença
     * @param string $expirationDate - Data de expiração da licença
     * @return LicenseNotification
     */
    public static function createRenewalNotification(
        int $userId,
        int $licenseId,
        string $licenseCode,
        string $expirationDate
    ): LicenseNotification {
        return self::create([
            'user_id' => $userId,
            'license_id' => $licenseId,
            'title' => 'Renovação de Licença Necessária',
            'message' => "Sua licença {$licenseCode} expira em {$expirationDate} e a empresa parceira que a emitiu não possui uma parceria ativa. Por favor, entre em contato conosco para renovar diretamente.",
            'type' => 'license_renewal',
            'is_read' => false,
            'action_url' => route('licenses.show', $licenseId)
        ]);
    }

    /**
     * Verifica todas as licenças prestes a expirar e onde o parceiro não está ativo,
     * e cria notificações para os usuários.
     *
     * @param int $daysThreshold - Dias antes da expiração para começar a notificar
     * @return int - Número de notificações criadas
     */
    public static function checkAndCreateRenewalNotifications(int $daysThreshold = 30): int
    {
        // Este método pressupõe a existência de um modelo License
        // Ajuste conforme a estrutura do seu banco de dados

        $expirationDate = now()->addDays($daysThreshold);

        // Buscar licenças que:
        // 1. Estão prestes a expirar (dentro do período de threshold)
        // 2. O parceiro associado não está ativo
        // 3. Ainda não tem notificação de renovação pendente

        // Presumindo um relacionamento entre License, Partner e User
        $licenses = License::where('expiration_date', '<=', $expirationDate)
            ->where('active', true)
            ->whereHas('technician', function ($query)
            {
                $query->whereHas('partner', function ($q)
                {
                    $q->where('active', false);
                });
            })
            ->get();

        $notificationCount = 0;

        foreach ($licenses as $license)
        {
            // Verificar se já existe uma notificação para esta licença
            $existingNotification = self::where('license_id', $license->id)
                ->where('type', 'license_renewal')
                ->where('is_read', false)
                ->exists();

            if (!$existingNotification)
            {
                // Criar notificação para o cliente
                self::createRenewalNotification(
                    $license->client_id, // Presumindo que o cliente é um usuário
                    $license->id,
                    $license->license_code,
                    $license->expiration_date->format('d/m/Y')
                );

                $notificationCount++;
            }
        }

        return $notificationCount;
    }
}