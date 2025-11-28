<?php

namespace App\Mail;

use App\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class EmailPudoReporteExcel extends Mailable
{
    use Queueable, SerializesModels;

	private $_file;
	
	public function __construct($file) {
		$this->_file = $file;
	}

	public function build()  {
		$subj = "Pudo Reporte";
		return $this->view('emails.pudoReporteExcel')
					->from(env('MAIL_NO_REPLY'))
					->subject('MiCorreo - ' . $subj  )->attach($this->_file);
	}
}
