<?php

namespace App\Mail;

use App\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;


use App\ActivationService;

class PagoCanceladoMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    protected $user;


	
	public function __construct(User $user , $id) {
		$this->user = $user;
		$this->id = $id;

	}

    /**
     * Build the message.
     *
     * @return $this
     */
	public function build()  {
		
		
		$user = $this->user;

		$id_pedido = $this->id;

		
		

		return $this->view('emails.pagocancelado')->with(['user' => $user , 'id_pedido' => $id_pedido])
					->from(env('MAIL_NO_REPLY'))
					->subject('Pago Cancelado - Web Costumer Portal');
			
					
	}
}
