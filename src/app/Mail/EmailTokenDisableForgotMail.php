<?php
namespace App\Mail;
use App\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\ActivationService;
/*
* @version 1.0.2
* @fechamod                     2018-05-20
* @modifications
* GCar - 2018-05-20 - Modificaciones en el aseunto
*/
class EmailTokenDisableForgotMail extends Mailable
{
    use Queueable, SerializesModels;
	protected $user;
    public function __construct($email, $token)
    {
        $this->email = $email;
		$this->token = $token;
    }
	public function build(){
		$email = $this->email;
		$token = $this->token;
		return $this->view('emails.sendtokenbyemailforgot')->with(['email' =>  $email, 'token' => $this->token  ])
					->from(env('MAIL_NO_REPLY'))
					->subject('=?utf-8?B?'.base64_encode('Recupero de contraseña').'?=');
	}
}
