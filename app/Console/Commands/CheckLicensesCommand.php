<?php

namespace App\Console\Commands;

use App\Services\NotificationService;
use Illuminate\Console\Command;

class CheckLicensesCommand extends Command
{
    protected $signature = 'licenses:check';
    protected $description = 'Verificar licenças e gerar notificações necessárias';

    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        parent::__construct();
        $this->notificationService = $notificationService;
    }

    public function handle()
    {
        $this->info('Iniciando verificação de licenças...');

        // Verificar se a tabela existe e criar se necessário
        $this->notificationService->createNotificationsTableIfNotExists();

        // Verificar licenças e gerar notificações
        $count = $this->notificationService->checkLicenses();

        $this->info("Verificação concluída. {$count} notificações geradas.");

        return Command::SUCCESS;
    }
}