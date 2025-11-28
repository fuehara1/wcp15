<?php
namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Http\Requests\PuntoPaqarRequest;
use App\Mail\EmailGenerico;
use App\Http\Controllers\Auth\RegisterController;

class PuntoPaqarController extends Controller
{
	public function form()
	{
		$sucursalesController = new SucursalesController;
		$provincias = $sucursalesController->provincias();

		$tipoDocumentos = RegisterController::getDocs();
		$rubros = RegisterController::getRubros();

		return view('puntopaqar',[
			'provincias' => $provincias,
			'tipoDocumentos' => $tipoDocumentos,
			'rubros' => $rubros
		]);
	}

	public function post(Request $request)
	{
		$sucursalesController = new SucursalesController;
		$provincias = $sucursalesController->provincias();

		return view('puntopaqar',[
			'provincias' => $provincias,
		]);
	}

	public function enviarMail(PuntoPaqarRequest $request)
    {
    	$from = env('MAIL_NO_REPLY');
        $emails = ParametroController::getParametro('CORREOS_FORMULARIO_HOME');
        $emails = explode(';',$emails);
        
        foreach ($emails as $email){
            \Mail::to($email)->send(new EmailGenerico($request, $from));
        }

       return view('formgenerico_respuesta');
    }
}

