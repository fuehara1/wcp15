<?php

namespace App\Mail;

use App\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class EventoMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    protected $mail;
	protected $nombre;
	protected $url;
	protected $evento;
	protected $celular;


	public function __construct($mail, $nombre, $url, $evento, $celular) {
		$this->mail = $mail;
		$this->nombre = $nombre;
		$this->url = $url;
		$this->evento = $evento;
		$this->celular = $celular;


	}

    /**
     * Build the message.
     *
     * @return $this
     */
	public function build()  {
		$entorno = config('app.env', 'local');
		return $this->view('emails.eventos', ['mail' => $this->mail, 'nombre' => $this->nombre, 'url' => $this->url, 'celular' => $this->celular])
					->from(env('MAIL_NO_REPLY'))
					->subject($this->evento);
	}
}
