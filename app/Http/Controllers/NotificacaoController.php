<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notificacao;
use App\Models\User;
use Mail;
use App\Mail\NotificacaoMail;

class NotificacaoController extends Controller
{
    public function index()
    {
        $notificacoes = Notificacao::all();

        return view('notificacoes.index', compact('notificacoes'));
    }

    public function create()
    {
        return view('notificacoes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'motivo' => 'required|string',
            'email' => 'required|email'
        ]);

        $notificacao = Notificacao::create($request->all());

        // Enviar e-mail
        Mail::to($request->email)->send(new NotificacaoMail($notificacao));
        #dd($notificacao);
        return redirect()->route('notificacoes.index')->with('success', 'Notificação criada e enviada com sucesso!');
    }

    public function edit(Notificacao $notificacao)
    {
        return view('notificacoes.edit', compact('notificacao'));
    }

    public function update(Request $request, Notificacao $notificacao)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'motivo' => 'required|string',
            'email' => 'required|email'
        ]);

        $notificacao->update($request->all());

        return redirect()->route('notificacoes.index')->with('success', 'Notificação atualizada com sucesso!');
    }

    public function destroy($id)
    {
        $notificacao = Notificacao::find($id);

        $notificacao->delete();
        return redirect()->route('notificacoes.index')->with('success', 'Notificação removida com sucesso!');
    }
}