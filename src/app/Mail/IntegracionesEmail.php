<?php

namespace App\Mail;

use App\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;


use App\ActivationService;

class IntegracionesEmail extends Mailable
{
    use Queueable, SerializesModels;

	protected $user;
	
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($asunto,$razon_social,$nombre,$cuit,$email, $cod_area, $telefono, $sitio_web)
    {
		$this->asunto = $asunto;
		$this->razon_social = $razon_social;
		$this->nombre = $nombre;
		$this->cuit = $cuit;
		$this->email = $email;
		$this->cod_area = $cod_area;
		$this->telefono = $telefono;
		$this->sitio_web = $sitio_web;

    }
    /**
     * Build the message.
     *
     * @return $this
     */
	public function build()  {	
		$var_correo = $_ENV['MAIL_NO_REPLY'];	
		$this->withSwiftMessage(function ($message) {
			$var_correo = $_ENV['MAIL_NO_REPLY'];
			$address = "";
			$message->getHeaders()->addTextHeader('wc-email', $var_correo);//$this->email);
			$message->getHeaders()->addTextHeader('wc-name', $this->nombre);
			$message->getHeaders()->addTextHeader('wc-phone', $this->telefono);
			$message->getHeaders()->addTextHeader('wc-address', $address);
			$message->getHeaders()->addTextHeader('wc-tag', 'IntegracionesEmails');
		});	
		
		return $this->view('integraciones.email.sendEmail')->with(['nombre' => $this->nombre,'email' => $this->email, 'cod_area' => $this->cod_area, 'telefono' => $this->telefono, 'cuit' => $this->cuit,  'asunto' => $this->asunto, 'sitio_web' => $this->sitio_web, 'razon_social' => $this->razon_social])
					->from($var_correo)//$this->email) // consultacorreotienda@correoargentino.com.ar - no-reply@correoargentino.com.ar
					->subject($this->asunto);				
			
	}
}
