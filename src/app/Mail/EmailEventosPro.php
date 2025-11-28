<?php
namespace App\Mail;
use App\Http\Controllers\SucursalesController;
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

class EmailEventosPro extends Mailable
{
    use Queueable, SerializesModels;
    protected $request;
    protected $email;

    public function __construct($request,$email)
    {
        $this->request = $request;
        $this->email = $email;
        $this->subject = $request->Subject;
    }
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

        return $this->view('emails.sendevento')->with(['aInputs'=>$aInputs,'mensaje' => 'Punto Correo mensaje'])
            ->from(env('MAIL_NO_REPLY'));

    }
}
