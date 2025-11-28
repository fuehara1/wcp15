<?php
namespace App\Mail;
use App\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\ActivationService;

/*
* @fechamod 20180528-1713
* @version 1.0.2
* @modifications
* GCar - 20180528 - 1.0.2 - Se cambio el asunto del email.
*  
*/

class ActivateUserEmailVerification extends Mailable
{
    use Queueable, SerializesModels;
	protected $user;
	
    public function __construct($user,$eltoken,$pwd = "",$maketoken = true)
    {
		$this->pwd = $pwd;
        $this->user = $user;
		$this->eltoken = $eltoken;
		$this->maketoken = $maketoken;
    }
	public function build()  {
		$user = $this->user;
		$ar  = new \App\ActivationRepository();
		if ($this->maketoken == true)
        $token = $ar->createActivation($user);
        $link = route('user.activate', $this->eltoken);
	
		return $this->view('emails.activateuser_byemail')->with(['user' => $user ,'link' =>  $link , 'pwd' => $this->pwd ])
					->from(env('MAIL_NO_REPLY'))
					->subject('Activacion de usuario Correo Argentino');
	}
}
