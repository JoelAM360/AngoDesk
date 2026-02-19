<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;
use Illuminate\Session\TokenMismatchException;

class Handler extends ExceptionHandler
{
    /**
     * The list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });
    }

    /**
     * Custom render method to handle TokenMismatch (erro 419)
     */
    public function render($request, Throwable $exception)
    {
        // Detecta sessão expirada ou token inválido (erro 419)
        if ($exception instanceof TokenMismatchException) {
            // Se for AJAX, retorna JSON (sem redirecionar)
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'message' => 'Sua sessão expirou. Atualize a página ou faça login novamente.'
                ], 419);
            }

            // Redireciona para o login (troque 'login' pela rota que quiser)
            return redirect()
                ->route('login')
                ->with('error', 'Sua sessão expirou. Faça login novamente para continuar.');
        }

        // Mantém o comportamento padrão
        return parent::render($request, $exception);
    }
}
