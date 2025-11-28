<?php

namespace App\Mail;

use App\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;


use App\ActivationService;

class EmailSubUserVerification extends Mailable
{
    use Queueable, SerializesModels;

	protected $user;
	
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($user,$pwd)
    {
        $this->user = $user;
		$this->pwd = $pwd;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
	public function build()  {
		
		$user = $this->user;
		
		$ar  = new \App\ActivationRepository();
		
        $token = $ar->createActivation($user);

        $link = route('user.activate', $token);
       // $msg = sprintf('Activar cuenta <a href="%s">%s</a>', $link, $link);
	
		return $this->view('emails.verifysubuseremail')->with(['user' => $user ,'link' =>  $link, 'pwd' => $this->pwd  ])
					->from(env('MAIL_NO_REPLY'))
					->subject('Bienvenido a Web Costumer Portal!');
	}
}
