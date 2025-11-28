<?php

namespace App\Mail;

use App\Http\Controllers\SucursalesController;
use App\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;


use App\ActivationService;

class EmailGenerico extends Mailable
{
    use Queueable, SerializesModels;

    protected $request;
    protected $email;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($request,$email)
    {
        $this->request = $request;
        $this->email = $email;
    }
    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()  {
// die("test");
        $sucursalesController = new SucursalesController;

        $provincia = $sucursalesController->getProvinciaById($this->request->provincia);



        return $this->view('emails.sendgenerico', ['name' => $this->request->name,
                                                        'cuit' => $this->request->cuit,
                                                        'email' => $this->request->email,
                                                        'codigo_area_celular' => $this->request->codigo_area_celular,
                                                        'celular' => $this->request->celular,
                                                        'calle' => $this->request->calle,
                                                        'altura' => $this->request->altura,
                                                        'localidad' => $this->request->localidad,
                                                        'provincia' => $provincia['nombre']
                                                        ]
                        )->with(['mensaje' => 'Punto Correo mensaje'])
            ->from($this->email)
            ->subject('Punto Correo');

    }
}
