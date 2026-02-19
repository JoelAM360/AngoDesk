<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Partner;
use App\Models\PartnerUsageLog;
use Illuminate\Support\Str;
use Carbon\Carbon;

class UsageTrackingMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        // Se não estiver autenticado, não há o que rastrear
        if (!Auth::check())
        {
            return $next($request);
        }

        $user = Auth::user();
        $partner = Partner::where('user_id', $user->id)->first();

        // Se não for um parceiro, não rastrear
        if (!$partner)
        {
            return $next($request);
        }

        // Obter sessão atual da requisição ou criar uma nova sessão
        $sessionId = $request->session()->get('usage_tracking_session_id');
        if (!$sessionId)
        {
            $sessionId = Str::uuid()->toString();
            $request->session()->put('usage_tracking_session_id', $sessionId);

            // Criar novo log de uso
            $usageLog = PartnerUsageLog::create([
                'user_id' => $user->id,
                'partner_id' => $partner->id,
                'session_start' => now(),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'session_id' => $sessionId,
            ]);

            $request->session()->put('usage_log_id', $usageLog->id);
        }
        else
        {
            // Verificar se o log existe
            $logId = $request->session()->get('usage_log_id');
            $usageLog = PartnerUsageLog::find($logId);

            // Se o log não existir, cria um novo
            if (!$usageLog)
            {
                $usageLog = PartnerUsageLog::create([
                    'user_id' => $user->id,
                    'partner_id' => $partner->id,
                    'session_start' => now(),
                    'ip_address' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                    'session_id' => $sessionId,
                ]);

                $request->session()->put('usage_log_id', $usageLog->id);
            }
        }

        // Atualizar o last_activity_at do parceiro
        $partner->last_activity_at = now();
        $partner->save();

        // Registrar a ação do usuário (rota acessada)
        if ($usageLog)
        {
            $route = $request->route()->getName() ?: $request->path();
            $usageLog->recordAction($route);
        }

        return $next($request);
    }
}