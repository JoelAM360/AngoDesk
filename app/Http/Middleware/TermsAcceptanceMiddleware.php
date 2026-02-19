<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Partner;

class TermsAcceptanceMiddleware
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

        // Se não for parceiro, permitir acesso (outros middlewares tratarão outros tipos de usuário)
        if (!$partner)
        {
            return $next($request);
        }

        // Se o parceiro ainda não aceitou os termos e não está na rota de aceite de termos
        if (!$partner->hasAcceptedTerms() && !$request->routeIs('partners.terms*'))
        {
            return redirect()->route('partners.terms.show');
        }

        return $next($request);
    }
}