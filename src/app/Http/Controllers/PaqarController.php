<?php

namespace App\Http\Controllers;

use App\Parametros;
use Illuminate\Http\Request;

class PaqarController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // public function goToPaqar(Request $request)
    // {
    // 	$url_paqar = ParametroController::getParametro('URL_PAQAR');

	// 	$data = array(
	// 		'controlador' => 'sesion',
	// 		'accion' => 'login',
	// 		'nombreUsuario' => 'fran5',
	// 		//'idUsuario' => '8412',
	// 		'contraseniaUsuario' => '1234',
	// 		'enviar' => 'Ingresar'
	// 	);
		
	// 	$options = array(
	// 	        'http' => array(
	// 	        'header'  => "Content-type: application/x-www-form-urlencoded\r\n",
	// 	        'method'  => 'POST',
	// 	        'content' => http_build_query($data),
	// 	    )
	// 	);

	// 	$context  = stream_context_create($options);
	// 	$result = file_get_contents($url_paqar, false, $context);
	// 	dd($result);

	// 	return Redirect::to($url_paqar, $data); 
	// }
}