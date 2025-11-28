<?php

namespace App\Mail;

use App\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;


use App\ActivationService;

class EmailTokenDisableSubUsu extends Mailable
{
    use Queueable, SerializesModels;

	protected $user;
	
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($email, $token, $nombre)
    {
        $this->email = $email;
		$this->token = $token;
		$this->nombre = $nombre;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
	public function build(){
		$email = $this->email;
		$token = $this->token;
		$nombre = $this->nombre;
		return $this->view('emails.sendtokenbyemailSubUsu')->with(['email' =>  $email, 'nombre' => $nombre, 'token' => $this->token  ])
					->from(env('MAIL_NO_REPLY'))
					->subject('Alta de nuevo usuario');
	}
}
