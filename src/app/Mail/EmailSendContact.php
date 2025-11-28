<?php

namespace App\Mail;

use App\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Http\Controllers\ParametroController;


use App\ActivationService;

class EmailSendContact extends Mailable
{
    use Queueable, SerializesModels;

	protected $user;
	
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($nombre,$email,$telefono,$tipo_documento,$documento,$asunto,$mensaje, $calle, $localidad, $cp, $provincia)
    {
		$this->nombre = $nombre;
		$this->email = $email;
		$this->telefono = $telefono;
		$this->tipo_documento = $tipo_documento;
		$this->documento = $documento;
		$this->asunto = $asunto;
		$this->mensaje = $mensaje;
		$this->calle = $calle;
		$this->localidad = $localidad;
		$this->cp = $cp;
		$this->provincia = $provincia;
    }
    /**
     * Build the message.
     *
     * @return $this
     */
	public function build()  {
		$ParamSend = ParametroController::getParametro('SEND_EMAIL');
		$var_correo ="";

		if ($ParamSend == 0){			
			$var_correo = $this->email; // consultacorreotienda@correoargentino.com.ar - 'no-reply@correoargentino.com.ar'
		}elseif ($ParamSend == 1){
			$var_correo = $_ENV['MAIL_NO_REPLY']; // consultacorreotienda@correoargentino.com.ar - 'no-reply@correoargentino.com.ar'
		}
		$this->withSwiftMessage(function ($message) {
			$ParamSend = ParametroController::getParametro('SEND_EMAIL');
			$var_correo = "";
			if ($ParamSend == 0){			
				$var_correo = $this->email; // consultacorreotienda@correoargentino.com.ar - 'no-reply@correoargentino.com.ar'
			}elseif ($ParamSend == 1){
				$var_correo = $_ENV['MAIL_NO_REPLY']; // consultacorreotienda@correoargentino.com.ar - 'no-reply@correoargentino.com.ar'
			}
			
			$address = $this->calle . " - " . $this->localidad . " (" . $this->cp . ") " . $this->provincia;
			$message->getHeaders()->addTextHeader('wc-email',$var_correo );
			$message->getHeaders()->addTextHeader('wc-name', $this->nombre);
			$message->getHeaders()->addTextHeader('wc-phone', $this->telefono);
			$message->getHeaders()->addTextHeader('wc-address', $address);
			$message->getHeaders()->addTextHeader('wc-tag', 'EmailSendContact');
		});	
	
		return $this->view('emails.sendcontact')->with(['nombre' => $this->nombre,'email' => $this->email, 'telefono' => $this->telefono, 'tipo_documento' => $this->tipo_documento, 'documento' => $this->documento, 'asunto' => $this->asunto, 'mensaje' => $this->mensaje, 'calle' => $this->calle, 'localidad' => $this->localidad, 'cp' => $this->cp, 'provincia' => $this->provincia])
				->from($var_correo)//$this->email) // consultacorreotienda@correoargentino.com.ar - no-reply@correoargentino.com.ar
				->subject('Contacto de persona via form de contacto');	

			
	}
}
