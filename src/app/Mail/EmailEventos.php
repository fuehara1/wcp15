<?php

namespace App\Mail;

use App\Http\Controllers\SucursalesController;
use App\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;


use App\ActivationService;

class EmailEventos extends Mailable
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
        if (isset($request->Subject))
            $this->subject = $request->Subject;
        else
            $this->subject = 'SIN SUBJECT';
    }
    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()  {

        $sucursalesController = new SucursalesController;
        $provincia = [];
        if (isset($this->request->provincia))
            $provincia = $sucursalesController->getProvinciaById($this->request->provincia)['nombre'];

        $aInputs = [
            'Raz&eacute;n Social / Nombre y Apellido:' => $this->request->name,
            'CUIL/CUIT:'                  => $this->request->cuit,
            'Correo electr&oacute;nico:'  => $this->request->email,
            'N Cliente en MiCorreo:'     => $this->request->numero_cliente,
            'Cod. Area:'       => $this->request->codigo_area_celular,
            'Tel&eacute;fono:' => $this->request->celular,
            'Calle:'           => $this->request->calle,
            'Altura:'          => $this->request->altura,
            'Localidad:'       => $this->request->localidad,

        ];

        if (!empty($provincia)) $aInputs['Provincia:'] = $provincia;
        return $this->view('emails.sendevento', ['aInputs'=>$aInputs])->with(['mensaje' => 'Punto Correo mensaje'])->from($this->email);

    }
}
