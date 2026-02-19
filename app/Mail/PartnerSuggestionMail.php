<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PartnerSuggestionMail extends Mailable
{
    use Queueable, SerializesModels;

    public $data;

    /**
     * Criar nova instância de mensagem.
     *
     * @param array $data
     */
    public function __construct(array $data)
    {
        $this->data = $data;
    }

    /**
     * Construir o e-mail.
     *
     * @return $this
     */
    public function build()
    {
        return $this->from('partnership@angomanage.com', 'AngoManage')
                    ->subject('Nova Sugestão de Parceiro')
                    ->view('emails.partner-suggestion')
                    ->with([
                        'data' => $this->data,
                    ]);
    }
}
