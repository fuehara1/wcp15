<?php
/*
jroclaw -> 15/12/20 -> kb-191 - mensaje cuando remitente elije PUDO
*/
namespace App\Mail;

use App\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;


use App\ActivationService;

class PagoRecibidoMailTiendaNube extends Mailable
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
	protected $cli_grupo;
	protected $idPedidoPaqueteCliente;
	protected $id;
	protected $pudo; // kb-191 - mensaje cuando remitente elije PUDO

	
	public function __construct(User $user , $message1, $message2 , $cli_grupo, $idPedidoPaqueteCliente, $id, $pudo) {
		$this->user = $user;
		$this->message1 = $message1;
		$this->message2 = $message2;
		$this->cli_grupo= $cli_grupo;
		$this->idPedidoPaqueteCliente=$idPedidoPaqueteCliente;
		$this->id = $id;
		$this->pudo = $pudo; // kb-191 - mensaje cuando remitente elije PUDO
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
		$cliGrupo = $this->cli_grupo;
		$idPedidoPaqueteCliente = $this->idPedidoPaqueteCliente;
		$id_pedido = $this->id;
		$pudo = $this->pudo; // kb-191 - mensaje cuando remitente elije PUDO
		$name = $user->name;
		

		return $this->view('emails.pagorecibidotiendanube')->with(['name' => $name, 'msg1' => $message1 , 'msg2' => $message2 , 'cliGrupo' => $cliGrupo,'idPedidoPaqueteCliente' => $idPedidoPaqueteCliente, 'id_pedido' => $id_pedido, 'pudo' => $pudo])
					->from(env('MAIL_NO_REPLY'))
					->subject('Pago Recibido - MiCorreo');
			
					
	}
}
