<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Http\Controllers\ParametroController;

class EmailSendReclamoFF extends Mailable
{
    use Queueable, SerializesModels;

    protected $hash;
    public $attachments;

    /**
     * Create a new message instance.
     *
     * @param array $hash
     * @param array $attachments
     */
    public function __construct(array $hash, array $attachments = [])
    {
        $this->hash = $hash;
        $this->attachments = $attachments;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $ParamSend = ParametroController::getParametro('SEND_EMAIL');
        $var_correo = $ParamSend == 0 ? $this->hash['email'] : $_ENV['MAIL_NO_REPLY'];

        $email = $this->view('emails.sendcontactff')
                      ->with(['hash' => $this->hash])
                      ->from($var_correo)
                      ->subject('Contacto de persona via form de contacto');

        if (!empty($this->attachments)) {
		foreach ($this->attachments as $attach) {
			if (isset($attach['file'])) {
				$email->attach($attach['file'], $attach['options'] ?? []);
			}
		}
	}


        $email->withSwiftMessage(function ($message) use ($var_correo) {
            $address = $this->hash['calle'] . " - " . $this->hash['localidad'] . " (" . $this->hash['cp'] . ") " . $this->hash['provincia'];
            
            $message->getHeaders()->addTextHeader('wc-email', $var_correo);
            $message->getHeaders()->addTextHeader('wc-name', $this->hash['nombre']);
            $message->getHeaders()->addTextHeader('wc-phone', $this->hash['telefono']);
            $message->getHeaders()->addTextHeader('wc-address', $address);
            $message->getHeaders()->addTextHeader('wc-sku', $this->hash['sku'] ?? '');
            $message->getHeaders()->addTextHeader('wc-nrocliente', $this->hash['nrocliente'] ?? '');
            $message->getHeaders()->addTextHeader('wc-asunto', $this->hash['asunto'] ?? '');
            $message->getHeaders()->addTextHeader('wc-tag', 'EmailSendContact');

            if (($this->hash['asunto'] ?? '') === 'NOVSTOCK') {
                $message->getHeaders()->addTextHeader('wc-fecha_hora_consulta', $this->hash['fecha_hora_consulta'] ?? '');
                $message->getHeaders()->addTextHeader('wc-msgerror', $this->hash['msgerror'] ?? '');
                $message->getHeaders()->addTextHeader('wc-canal_modulo', $this->hash['canal_modulo'] ?? '');
            }

            if (($this->hash['asunto'] ?? '') === 'DIFFSTOCK') {
                $fields = [
                    'cantidad_sistema' => 'wc-cantidad_sistema',
                    'cantidad_declarada' => 'wc-cantidad_declarada',
                    'diferencia_absoluta' => 'wc-dif_abs',
                    'diferencia_porcentual' => 'wc-dif_pct',
                    'descripcion_adicional' => 'wc-descripcion_adicional',
                    'fecha_comparacion' => 'wc-fecha_comparacion'
                ];

                foreach ($fields as $key => $header) {
                    if (isset($this->hash[$key])) {
                        $message->getHeaders()->addTextHeader($header, $this->hash[$key]);
                    }
                }
            }

            if (($this->hash['asunto'] ?? '') === 'INCOCARGPED') {
                $fields = [
                    'categoria_error' => 'wc-categoria_error',
                    'descripcion_error' => 'wc-descripcion_error',
                    'canal_modulo' => 'wc-canal_modulo',
                    'nombre_archivo' => 'wc-nombre_archivo',
                    'mensaje_error' => 'wc-mensaje_error',
                    'fecha_hora_consulta' => 'wc-fecha_hora_consulta'
                ];

                foreach ($fields as $key => $header) {
                    if (isset($this->hash[$key])) {
                        $message->getHeaders()->addTextHeader($header, $this->hash[$key]);
                    }
                }
            }
            if (($this->hash['asunto'] ?? '') === 'DEMARMENV') {
                $fields = [
                    'fecha_pedido' => 'wc-fecha_pedido',
                    'fecha_despacho' => 'wc-fecha_despacho',
                    'fecha_armado_real' => 'wc-fecha_armado_real',
                    'severidad' => 'wc-severidad',
                    'demora_calculada' => 'wc-demora_calculada',
                    'motivo_demora' => 'wc-motivo_demora'
                ];

                foreach ($fields as $key => $header) {
                    if (isset($this->hash[$key])) {
                        $message->getHeaders()->addTextHeader($header, $this->hash[$key]);
                    }
                }
            }
            if (($this->hash['asunto'] ?? '') === 'DIFFARMENVI') {
                $fields = [
                    'cantidad_sistema' => 'wc-cantidad_sistema',
                    'cantidad_declarada' => 'wc-cantidad_declarada',
                    'diferencia_absoluta' => 'wc-dif_abs',
                    'diferencia_porcentual' => 'wc-dif_pct',
                    // 'descripcion_adicional' => 'wc-descripcion_adicional',
                    'fecha_comparacion' => 'wc-fecha_comparacion'
                ];

                foreach ($fields as $key => $header) {
                    if (isset($this->hash[$key])) {
                        $message->getHeaders()->addTextHeader($header, $this->hash[$key]);
                    }
                }
            }
        });

        return $email;
    }
}
