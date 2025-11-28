<?php

namespace App\Mail;

use App\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class AltaPickupMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    protected $user;
	protected $msg;
	protected $subj;

	public function __construct($user, $msg, $subj) {
		$this->user = $user;
		$this->msg = $msg;
		$this->subj = $subj;
	}

    /**
     * Build the message.
     *
     * @return $this
     */
	public function build()  {
		
		$user = $this->user;
		$usuario = '';
		
		if (isset($user->email))
			$usuario = $user->email;

			
		//if (isset($user->mail))
			//$usuario = $user->mail;
		

		
	
		$msg = $this->msg; 
		$subj = $this->subj;
		return $this->view('emails.altapickup', ['user' => $usuario,  'msg' => $msg])
					->from(env('MAIL_NO_REPLY'))
					->subject('MiCorreo - ' . $subj  );
	}
}
