<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Logout;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use App\Models\PartnerUsageLog;

class LogPartnerLogout
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param  \Illuminate\Auth\Events\Logout  $event
     * @return void
     */
    public function handle(Logout $event)
    {
        // Verificar se é um parceiro
        $user = $event->user;
        if (!$user)
        {
            return;
        }

        $partner = $user->partner ?? null;
        if (!$partner)
        {
            return;
        }

        // Obter o ID do log atual da sessão
        $logId = session('usage_log_id');
        if ($logId)
        {
            $usageLog = PartnerUsageLog::find($logId);
            if ($usageLog && $usageLog->session_end === null)
            {
                $usageLog->endSession('logout');
            }

            // Limpar os dados da sessão
            session()->forget(['usage_tracking_session_id', 'usage_log_id']);
        }
    }
}