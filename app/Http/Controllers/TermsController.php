<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Partner;
use Illuminate\Support\Facades\Auth;

class TermsController extends Controller
{
    /**
     * Mostra a página de termos de uso.
     *
     * @return \Illuminate\View\View
     */
    public function show()
    {
        $user = Auth::user();
        $partner = Partner::where('user_id', $user->id)->first();

        // Se já aceitou os termos, redirecionar para a dashboard
        if ($partner && $partner->hasAcceptedTerms())
        {
            return redirect()->route('dashboard');
        }

        return view('partner.terms', compact('partner'));
    }

    /**
     * Processa o aceite dos termos.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function accept(Request $request)
    {
        $request->validate([
            'accept_terms' => 'required|accepted',
        ], [
            'accept_terms.required' => 'Você deve marcar a caixa para aceitar os termos.',
            'accept_terms.accepted' => 'Você deve aceitar os termos para continuar.',
        ]);

        $user = Auth::user();
        $partner = Partner::where('user_id', $user->id)->first();

        if (!$partner)
        {
            abort(403, 'Apenas parceiros podem aceitar estes termos.');
        }

        // Registrar o aceite dos termos
        $partner->acceptTerms('1.0', $request->ip());

        return redirect()->route('dashboard')
            ->with('success', 'Termos aceitos com sucesso! Bem-vindo ao sistema.');
    }
}