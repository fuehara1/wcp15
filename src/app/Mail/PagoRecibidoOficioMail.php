<?php

namespace App\Mail;

use App\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;


use App\ActivationService;

class PagoRecibidoOficioMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    protected $user;
	protected $message1;
	protected $message2;
	protected $message3;
	protected $message4;
	protected $id;

	
	public function __construct(User $user , $message1, $message2 , $message3 , $message4 , $id) {
		$this->user = $user;
		$this->message1 = $message1;
		$this->message2 = $message2;
		$this->message3 = $message3;
		$this->message4 = $message4;
		$this->id = $id;
	}

    /**
     * Build the message.
     *
     * @return $this
     */
	public function build()  {
		
		$user = $this->user;
		$message1 = $this->message1;
		$message2 = $this->message2;
		$message3 = $this->message3;
		$message4 = $this->message4;
		$id_pedido = $this->id;
		
		$name = $user->name;
		

		return $this->view('emails.pagorecibidoficio')->with(['name' => $name, 'msg1' => $message1 , 'msg2' => $message2 , 'msg3' => $message3 , 'msg4' => $message4 , 'id_pedido' => $id_pedido])
					->from(env('MAIL_NO_REPLY'))
					->subject('Pago Recibido - En Concepto de Oficio Judicial');
			
					
	}
}
