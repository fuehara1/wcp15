<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Http\Controllers\ParametroController;


class EmailSendBajaCuenta extends Mailable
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
			$var_correo = $this->hash["email"]; 
		}elseif ($ParamSend == 1){
			$var_correo = $_ENV['MAIL_NO_REPLY'];
		}

		$this->withSwiftMessage(function ($message) {
			$var_correo = "";
			$ParamSend = ParametroController::getParametro('SEND_EMAIL');
			if ($ParamSend == 0 ){			
				$var_correo = $this->hash["email"];
			}elseif ($ParamSend == 1 ){
				$var_correo = $_ENV['MAIL_NO_REPLY'];
			}

			$address = $this->hash["calle"] . " - " . $this->hash["localidad"] . " (" . $this->hash["cp"] . ") " . $this->hash["provincia"];

			$message->getHeaders()->addTextHeader('wc-email',$var_correo);
			$message->getHeaders()->addTextHeader('wc-name', $this->hash["nombre"]);
			$message->getHeaders()->addTextHeader('wc-address', $address);
			$message->getHeaders()->addTextHeader('wc-tag', 'EmailSendReclamos');
		});	

		

		return $this->view('emails.bajacuenta')->with(['hash' => $this->hash])
					->from($var_correo)
					->subject("Solicitud de baja MiCorreo");
		
	}
}
