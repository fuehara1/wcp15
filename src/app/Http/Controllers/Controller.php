<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;
	
	public function setLog( $msg = "") {
		file_put_contents( __DIR__ . "/mylog.txt", "1 - " . date('Y-m-d H:m:i.s') . " - " . $msg . "\n", FILE_APPEND );
	}
	
	public function noDisponePickup($request, $returnObject = false) { // add fn kb-132
		$esPickupObligatorio = ParametroController::getParametro('PICKUP_DOMICILIO_OBLIGATORIO');
		$pickUPController = new PickUPController();
		$resNovedades = $pickUPController->novedadesPickup($request);
		$resNovedades = json_decode($resNovedades);
		$isActive	= ( $resNovedades->activo == 1 ); /* isActive = true, si ya dispone de pickup. */
		$isMsg		= ( $resNovedades->msg == 'ACE' ); /* isMsg = true, si esta aceptado puedo trabajar con pickup. */
		if ( $returnObject ) {
			return $resNovedades;
		}
		if ( $esPickupObligatorio == "0" ) {
			return false;
		}
		return !( $isMsg && $isActive );		
	}
				
}
