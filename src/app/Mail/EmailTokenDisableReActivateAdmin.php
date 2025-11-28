<?php

namespace App\Mail;

use App\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;


use App\ActivationService;

class EmailTokenDisableReActivateAdmin extends Mailable
{
    use Queueable, SerializesModels;

	protected $user;
	
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($email, $token)
    {
        $this->email = $email;
		$this->token = $token;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
	public function build(){
		$email = $this->email;
		$token = $this->token;
		return $this->view('emails.sendtokenbyemailbyadmin')->with(['email' =>  $email, 'token' => $this->token  ])
					->from(env('MAIL_NO_REPLY'))
					->subject('Bienvenido a Customer Web Portal!');
	}
}
