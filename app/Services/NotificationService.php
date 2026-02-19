<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class NotificationService
{
    /**
     * Verificar licenças que exigem atenção e gerar notificações
     *
     * @return int Número de notificações geradas
     */
    public function checkLicenses()
    {
        $notificationCount = 0;

        // Verificar licenças prestes a expirar
        $notificationCount += $this->checkExpiringLicenses();

        // Verificar licenças de parceiros inativos
        $notificationCount += $this->checkInactivePartnerLicenses();

        return $notificationCount;
    }

    /**
     * Verificar e notificar sobre licenças prestes a expirar
     *
     * @param int $diasAviso Número de dias antes da expiração para notificar
     * @return int Número de notificações geradas
     */
    public function checkExpiringLicenses($diasAviso = 7)
    {
        // Data limite para aviso (hoje + dias de aviso)
        $dataLimite = Carbon::now()->addDays($diasAviso)->format('Y-m-d');

        // Buscar licenças que expiram nos próximos dias e estão ativas
        $licencas = DB::table('licenses')
            ->join('licenses', 'licenses.companies', '=', 'licenses.id')
            ->where('licenses.estado', 'Activo')
            ->whereDate('licenses.data_renovacao', '<=', $dataLimite)
            ->whereDate('licenses.data_renovacao', '>', Carbon::now()->format('Y-m-d'))
            ->get();

        $count = 0;

        foreach ($licencas as $licenca)
        {
            // Verificar se já existe notificação para esta licença
            $existingNotification = DB::connection('mysql_secondary')
                ->table('notificacoes')
                ->where('licenca_id', $licenca->id_confi)
                ->where('tipo', 'expiracao')
                ->where('lida', false)
                ->exists();

            if (!$existingNotification)
            {
                // Criar notificação para a licença
                $diasRestantes = Carbon::now()->diffInDays(Carbon::parse($licenca->data_renovacao));

                DB::connection('mysql_secondary')
                    ->table('notificacoes')
                    ->insert([
                        'titulo' => 'Licença prestes a expirar',
                        'mensagem' => "A licença do módulo {$licenca->modulo} para {$licenca->nome} expirará em {$diasRestantes} dias.",
                        'tipo' => 'expiracao',
                        'licenca_id' => $licenca->id_confi,
                        'empresa_id' => $licenca->cod_empresa,
                        'lida' => false,
                        'data_criacao' => Carbon::now(),
                        'data_expiracao' => Carbon::now()->addDays(30)
                    ]);

                $count++;
            }
        }

        return $count;
    }

    /**
     * Verificar e notificar sobre licenças de parceiros inativos
     *
     * @return int Número de notificações geradas
     */
    public function checkInactivePartnerLicenses()
    {
        // Buscar parceiros inativos
       /* $parceirosInativos = DB::connection('mysql_secondary')
            ->table('parceiros')
            ->where('active', false)
            ->pluck('nome')
            ->toArray();*/

        if (empty($parceirosInativos))
        {
            return 0;
        }

        // Buscar licenças ativas desses parceiros
        $licencas = DB::connection('mysql_secondary')
            ->table('ep_config')
            ->join('empresa', 'ep_config.cod_empresa', '=', 'empresa.id')
            ->select(
                'ep_config.id_confi',
                'ep_config.cod_empresa',
                'ep_config.modulo',
                'ep_config.parceiro',
                'empresa.nome',
                'empresa.email'
            )
            ->where('ep_config.status', 'Activo')
            ->get();

        $count = 0;

        foreach ($licencas as $licenca)
        {
            // Verificar se já existe notificação para esta licença
            $existingNotification = DB::connection('mysql_secondary')
                ->table('notificacoes')
                ->where('licenca_id', $licenca->id_confi)
                ->where('tipo', 'parceiro_inativo')
                ->where('lida', false)
                ->exists();

            if (!$existingNotification)
            {
                // Criar notificação para a licença
                DB::connection('mysql_secondary')
                    ->table('notificacoes')
                    ->insert([
                        'titulo' => 'Parceiro inativo',
                        'mensagem' => "A licença do módulo {$licenca->modulo} para {$licenca->nome} foi emitida por um parceiro que não está mais ativo. Considere renovar diretamente.",
                        'tipo' => 'parceiro_inativo',
                        'licenca_id' => $licenca->id_confi,
                        'empresa_id' => $licenca->cod_empresa,
                        'lida' => false,
                        'data_criacao' => Carbon::now(),
                        'data_expiracao' => Carbon::now()->addDays(30)
                    ]);

                $count++;
            }
        }

        return $count;
    }

    /**
     * Obter todas as notificações não lidas
     *
     * @param int|null $limit Limite de notificações a retornar
     * @return \Illuminate\Support\Collection
     */
    public function getUnreadNotifications($limit = null)
    {
        $query = DB::connection('mysql_secondary')
            ->table('notificacoes')
            ->where('lida', false)
            ->orderBy('data_criacao', 'desc');

        if ($limit)
        {
            $query->limit($limit);
        }

        return $query->get();
    }

    /**
     * Marcar notificação como lida
     *
     * @param int $id ID da notificação
     * @return bool
     */
    public function markAsRead($id)
    {
        return DB::connection('mysql_secondary')
            ->table('notificacoes')
            ->where('id', $id)
            ->update(['lida' => true]);
    }

    /**
     * Marcar todas as notificações como lidas
     *
     * @return bool
     */
    public function markAllAsRead()
    {
        return DB::connection('mysql_secondary')
            ->table('notificacoes')
            ->where('lida', false)
            ->update(['lida' => true]);
    }

    /**
     * Criar tabela de notificações se não existir
     *
     * @return void
     */
    public function createNotificationsTableIfNotExists()
    {
        $tableExists = DB::connection('mysql_secondary')
            ->getSchemaBuilder()
            ->hasTable('notificacoes');

        if (!$tableExists)
        {
            DB::connection('mysql_secondary')
                ->statement('
                    CREATE TABLE notificacoes (
                        id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                        titulo VARCHAR(255) NOT NULL,
                        mensagem TEXT NOT NULL,
                        tipo VARCHAR(50) NOT NULL,
                        licenca_id BIGINT UNSIGNED NULL,
                        empresa_id BIGINT UNSIGNED NULL,
                        lida BOOLEAN DEFAULT false,
                        data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                        data_expiracao TIMESTAMP NULL,
                        INDEX (tipo),
                        INDEX (licenca_id),
                        INDEX (empresa_id),
                        INDEX (lida)
                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
                ');

            Log::info('Tabela de notificações criada com sucesso');
        }
    }
}