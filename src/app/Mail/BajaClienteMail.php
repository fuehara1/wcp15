<?php

namespace App\Mail;

use App\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Http\Controllers\ParametroController;

class BajaClienteMail extends Mailable
{
    use Queueable, SerializesModels;

    protected $hash;

    public function __construct(array $hash)
    {
        $this->hash = $hash; // datos: numero, fecha_hora, email cliente, etc.
    }

    public function build()
    {
        // Remitente según parámetro
        $from = ParametroController::getParametro('SEND_EMAIL') == 0
            ? ($this->hash['email'] ?? ($_ENV['MAIL_NO_REPLY'] ?? 'no-reply@example.com'))
            : ($_ENV['MAIL_NO_REPLY'] ?? 'no-reply@example.com');

        // Headers opcionales
        $this->withSwiftMessage(function ($message) {
            $message->getHeaders()->addTextHeader('wc-email',   $this->hash['email']  ?? '');
            $message->getHeaders()->addTextHeader('wc-tramite', $this->hash['numero'] ?? '');
            $message->getHeaders()->addTextHeader('wc-tag',     'BajaCliente');
        });

        // Asunto
        $subject = $this->hash['asunto'] ?? ('Tu trámite de baja #'.($this->hash['numero'] ?? '').' está en curso');

        // Render
        return $this->view('emails.baja_cliente', [
                    'user' => $this->hash['email'] ?? '',
                    'msg'  => $this->hash, // la vista usa $msg['numero']
                ])
                ->from($from)
                ->subject($subject);
    }
}
