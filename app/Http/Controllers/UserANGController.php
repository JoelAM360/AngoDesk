<?php

namespace App\Http\Controllers;

use App\Models\UserANG;
use Illuminate\Http\Request;

class UserANGController extends Controller
{
    public function updateWhastApp(Request $request, $id_empresa) {

        // Formata o número de WhatsApp:
        // remove espaços, parênteses e traços
        $whatsapp_number = str_replace([' ', '-', '(', ')'], '', $request->whatsapp_number);
        $whatsapp_number = ltrim($whatsapp_number, '+');

        if (!str_starts_with($whatsapp_number, '244'))
        {
            $whatsapp_number = '244' . $whatsapp_number;
        }

        $user =  UserANG::where('id_empresa', $id_empresa)->first();
        $user->whatsapp_number = $whatsapp_number;
        $user->save();
       return redirect()->route('license-ai.index')->with('success', "O contacto <strong>$request->whatsapp_number</strong>  WhatsApp Confirguador com sucesso!");

    }
}
