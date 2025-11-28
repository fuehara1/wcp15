<?php

namespace App\Mail;

use App\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Http\Controllers\ParametroController;

use App\ActivationService;

class EmailSendReclamos extends Mailable
{
    use Queueable, SerializesModels;

	protected $user;
	
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($hash)
    {
		$this->hash = $hash; // kb-185 - is array not object.
    }

    /**
     * Build the message.
     *
     * @return $this
     */
	public function build()  {	
		$var_correo ="";
		$ParamSend = ParametroController::getParametro('SEND_EMAIL');

		if ($ParamSend == 0){			
			$var_correo = $this->hash["email"]; // consultacorreotienda@correoargentino.com.ar - 'no-reply@correoargentino.com.ar'
		}elseif ($ParamSend == 1){
			$var_correo = $_ENV['MAIL_NO_REPLY']; // consultacorreotienda@correoargentino.com.ar - 'no-reply@correoargentino.com.ar'
		}

		$this->withSwiftMessage(function ($message) {
			$var_correo = "";
			$ParamSend = ParametroController::getParametro('SEND_EMAIL');
			if ($ParamSend == 0 ){			
				$var_correo = $this->hash["email"]; //email del usuario
			}elseif ($ParamSend == 1 ){
				$var_correo = $_ENV['MAIL_NO_REPLY']; //email no reply
			}

			$address = $this->hash["calle"] . " - " . $this->hash["localidad"] . " (" . $this->hash["cp"] . ") " . $this->hash["provincia"];

			$message->getHeaders()->addTextHeader('wc-email',$var_correo);
			$message->getHeaders()->addTextHeader('wc-name', $this->hash["nombre"]);
			$message->getHeaders()->addTextHeader('wc-phone', $this->hash["telefono"]);
			$message->getHeaders()->addTextHeader('wc-address', $address);
			$message->getHeaders()->addTextHeader('wc-tag', 'EmailSendReclamos');
		});	

		

		return $this->view('emails.sendcontactenos')->with(['hash' => $this->hash])
					->from($var_correo) // consultacorreotienda@correoargentino.com.ar - 'no-reply@correoargentino.com.ar'
					// ->subject('Contacto de persona via form de reclamo');
					->subject($this->hash["asunto"]);
		
	}
}
