<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Partner;
use Carbon\Carbon;

class CheckBalanceBonusOfThePartner
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Verificar todos os parceiros que têm o tempo saldo de dados expirado
        $partner = Partner::whereNotNull('balance_free_end_date')
         ->where('balance_free_end_date', '<', now())
         ->update([
          'balance_bonus' => 0,
          'balance_free_start_date' => null,
          'balance_free_end_date' => null,
         ]);


        if (!$partner)
        {
            Partner::where('contract_end_date', '<', now())
                    ->update([
                        'balance_bonus' => 0,
                      'balance_free_start_date' => null,
                      'balance_free_end_date' => null,
                    ]);
        }


        return $next($request);
    }
}
