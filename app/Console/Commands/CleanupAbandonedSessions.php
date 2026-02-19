<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\PartnerUsageLog;
use Carbon\Carbon;

class CleanupAbandonedSessions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sessions:cleanup 
                            {--hours=8 : Considerar sessões inativas por este número de horas como abandonadas}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Encerra sessões abandonadas para cálculo correto de tempo de uso';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $hours = $this->option('hours');
        $cutoffTime = Carbon::now()->subHours($hours);

        $this->info("Buscando sessões abandonadas (inativas por mais de {$hours} horas)...");

        // Buscar sessões ativas que foram iniciadas antes do tempo de corte
        $abandonedSessions = PartnerUsageLog::whereNull('session_end')
            ->where('session_start', '<', $cutoffTime)
            ->get();

        $count = $abandonedSessions->count();

        if ($count === 0)
        {
            $this->info("Não foram encontradas sessões abandonadas.");
            return 0;
        }

        $this->info("Encontradas {$count} sessões abandonadas. Processando...");

        $bar = $this->output->createProgressBar($count);
        $bar->start();

        foreach ($abandonedSessions as $session)
        {
            // Encerrar a sessão com o motivo "abandonada"
            $session->endSession('abandoned');
            $bar->advance();
        }

        $bar->finish();
        $this->newLine();

        $this->info("Processamento concluído. {$count} sessões abandonadas foram encerradas.");

        return 0;
    }
}