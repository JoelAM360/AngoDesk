<?php

namespace App\Http\Middleware;

use App\Models\PartnerBalanceTransaction;
use App\Models\Technician;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Partner;
use Carbon\Carbon;

class ActivePartnerMiddleware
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
        // Verificar se o usuário está autenticado
        if (!Auth::check())
        {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // Verificar se o usuário é um parceiro
        $partner = Partner::where('user_id', $user->id)->first();

        //Verficar Se é um técnico:
        $technician = Technician::with('partner')
        ->where('user_id', $user->id)
        ->first();

        if ($technician)
            $partner = $technician->partner;

        // Se não for parceiro, permitir acesso (assumindo que outras verificações de nível serão feitas em outros middlewares)
        if (!$partner && !$technician)
        {
            return $next($request);
        }

       # $transictions = new PartnerBalanceTransaction();
        $now = Carbon::now();
        $shouldBlock = false;
        $blockReason = '';

        // Verificar se o parceiro está ativo
        if (!$partner->is_active)
        {
            $shouldBlock = true;
            $blockReason = ($technician) ? 'A conta da sua compania encontra-se inativa' : 'Sua conta de parceiro está inativa.';
        }


        // Verificar se o contrato está expirado
        if ($partner->contract_start_date && $partner->contract_end_date)
        {
            if ($now->gt(Carbon::parse($partner->contract_end_date)))
            {
                $shouldBlock = true;
                $blockReason = ($technician) ? 'A licenças da sua compania expirou' : 'Seu contrato de parceria expirou.';

                //Zerar saldo de bonús:
                $partner->balance_free = 0.00;
                $partner->balance_bonus = 0.00;
                $partner->save();
            }

        }

        //Verificar se saldo bonus expirou:
        if ($partner->balance_free_start_date && $partner->balance_free_end_date)
        {
            if ($now->gt(Carbon::parse($partner->balance_free_end_date)))
            {
                //Zerar saldo de bonús:
                $partner->balance_free = 0.00;
                $partner->balance_bonus = 0.00;
                $partner->save();
            }
        }

        // Se deve bloquear, deslogar o usuário e barrar o acesso
        if ($shouldBlock)
        {
            // Deslogar o usuário
            Auth::logout();

            // Invalidar a sessão e regenerar token CSRF
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            // Barrar acesso
            abort(403, $blockReason . ' Entre em contato com o administrador para mais informações: 928024543.');
        }

        // Se o parceiro estiver ativo e o contrato não estiver expirado, permitir o acesso
        return $next($request);
    }
}