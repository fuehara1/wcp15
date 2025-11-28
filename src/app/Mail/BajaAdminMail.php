<?php

namespace App\Mail;

use App\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Http\Controllers\ParametroController;

class BajaAdminMail extends Mailable
{
    use Queueable, SerializesModels;

    protected $hash;

    public function __construct(array $hash)
    {
        $this->hash = $hash; // datos: numero, fecha_hora, ip, ua, nombre, telefono, direccion, asunto, email, etc.
    }

    public function build()
    {
        // Remitente según parámetro
        $from = ParametroController::getParametro('SEND_EMAIL') == 0
            ? ($this->hash['email'] ?? ($_ENV['MAIL_NO_REPLY'] ?? 'no-reply@example.com'))
            : ($_ENV['MAIL_NO_REPLY'] ?? 'no-reply@example.com');

        // Headers opcionales (útiles para tracking interno)
        $this->withSwiftMessage(function ($message) {
            $address = trim(
                ($this->hash['calle'] ?? '') .
                (isset($this->hash['localidad']) ? ' - '.$this->hash['localidad'] : '') .
                (isset($this->hash['cp']) ? ' ('.$this->hash['cp'].')' : '') .
                (isset($this->hash['provincia']) ? ' '.$this->hash['provincia'] : '')
            );

            $message->getHeaders()->addTextHeader('wc-email',    $this->hash['email']    ?? '');
            $message->getHeaders()->addTextHeader('wc-name',     $this->hash['nombre']   ?? '');
            $message->getHeaders()->addTextHeader('wc-phone',    $this->hash['telefono'] ?? '');
            $message->getHeaders()->addTextHeader('wc-address',  $address);
            $message->getHeaders()->addTextHeader('wc-tramite',  $this->hash['numero']   ?? '');
            $message->getHeaders()->addTextHeader('wc-tag',      'BajaAdmin');
        });

        // Asunto
        $subject = $this->hash['asunto'] ?? ('Solicitud de Baja #'.($this->hash['numero'] ?? ''));

        // Render
        return $this->view('emails.baja_admin', [
                    'user' => $this->hash['email'] ?? '',
                    'msg'  => $this->hash, // la vista usa $msg['numero'], ['fecha_hora'], ['ip'], ['ua'], etc.
                ])
                ->from($from)
                ->subject($subject);
    }
}
