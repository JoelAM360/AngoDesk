<?php
// Passo 3: Crie um Middleware para verificar permissões

// app/Http/Middleware/CheckPermission.php
namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckPermission
{
    public function handle(Request $request, Closure $next, $permission)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        if (!Auth::user()->hasPermission($permission)) {
            abort(403, 'Acesso não autorizado. Não tens permisão para acessar essa função ou área!');
        }

        return $next($request);
    }
}