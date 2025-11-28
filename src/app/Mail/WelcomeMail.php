<?php

namespace App\Mail;

use App\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;


use App\ActivationService;

class WelcomeMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    protected $user;
	protected $messge;

	public function __construct(User $user , $message) {
		$this->user = $user;
		$this->message = $message;
	}

    /**
     * Build the message.
     *
     * @return $this
     */
	public function build()  {
		
		$user = $this->user;
		$message = $this->message;
		
	
		return $this->view('emails.welcome')->with(['user' => $user, 'message' => $message ])
					->from(env('MAIL_NO_REPLY'))
					->subject('Bienvenido a Web Costumer Portal!');
	}
}
