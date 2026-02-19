<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Notificacao;

class NotificacaoMail extends Mailable
{
    use Queueable, SerializesModels;

    public $notificacao;

    public function __construct(Notificacao $notificacao)
    {
        $this->notificacao = $notificacao;
    }

    public function build()
    {
        return $this->subject($this->notificacao->titulo)
                    ->view('emails.notificacao');
    }
}
