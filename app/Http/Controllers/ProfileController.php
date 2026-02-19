<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class ProfileController extends Controller
{
    /**
     * Exibe a página de perfil
     */
    public function index()
    {
        $user = Auth::user();
        return view('user.profile', compact('user'));
    }
    
    /**
     * Atualiza as informações do perfil
     */
    public function update(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
            'birth_date' => 'nullable|date',
            'nationality' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'neighborhood' => 'nullable|string|max:255',
            'house_number' => 'nullable|string|max:255',
            'province' => 'nullable|string|max:255',
            'gender' => 'nullable|string|max:255',
        ]);
        
        $user = Auth::user();
        
        $user->update([
            'name' => $request->name,
            'phone' => $request->phone,
            'address' => $request->address,
            'birth_date' => $request->birth_date,
            'nationality' => $request->nationality,
            'city' => $request->city,
            'neighborhood' => $request->neighborhood,
            'house_number' => $request->house_number,
            'province' => $request->province,
            'gender' => $request->gender,
        ]);
        
        return redirect()->route('profile.index')
                         ->with('success', 'Perfil atualizado com sucesso!');
    }
    
    /**
     * Atualiza a senha do usuário
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:8|confirmed',
        ]);
        
        $user = Auth::user();
        
        // Verificar senha atual
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'A senha atual está incorreta.']);
        }
        
        $user->update([
            'password' => Hash::make($request->new_password),
        ]);
        
        return redirect()->route('profile.index')
                         ->with('success', 'Senha alterada com sucesso!');
    }
    
    /**
     * Ativa/Desativa o usuário
     */
    public function toggleActive(Request $request)
    {
        $user = Auth::user();
        
        $user->update([
            'active' => !$user->active,
        ]);
        
        $message = $user->active 
            ? 'Conta ativada com sucesso!' 
            : 'Conta desativada com sucesso!';
            
        return redirect()->route('profile.index')
                         ->with('success', $message);
    }
    
    /**
     * Altera o nível do usuário (apenas para administradores)
     */
    public function updateLevel(Request $request, User $user)
    {
        // Verificar se o usuário é administrador
        if (Auth::user()->level !== '4') {
            return back()->with('error', 'Você não tem permissão para realizar esta ação.');
        }
        
        $request->validate([
            'level' => 'required|in:1,2,3,4',
        ]);
        
        $user->update([
            'level' => $request->level,
        ]);
        
        return back()->with('success', 'Nível do usuário atualizado com sucesso!');
    }
}