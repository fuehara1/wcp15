<?php

namespace App\Http\Controllers;

//use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use OwenIt\Auditing\Facades\Auditor;
use App\Envios;
use Exception;

class FacturaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
		
		//$datos = array{ "nroCliente"=> $nroCliente };
		$datos = [ "nroCliente" => "","fechaDesde" => "", "fechaHasta" => ""];
		
		if( Auth::user()){		
			$ws = new WSController(); 
			// Obtengo URL
			$url = WSController::getWS('consultarFacturas');
			try{
				$result = $ws->clientMetodPost($url, $datos);			
				$facturas = json_decode($result);
					
	
				$error = '';
				if (isset($facturas->cod) && $facturas->cod != "0"){
					
					if(isset($facturas->cod) && $facturas->cod == "2"){
						Auth::logout(); 
						return redirect('/')->with('warning', 'Tu sesión termino, volver a logearse.');
					}
					
					return view('envio.factura', [ 'facturas' => array(), 'error' => "Vuelva a intentar en unos instantes." ]);
				
				} else 	{
							//	var_dump($facturas->entity->facturas);
						return view('envio.factura', [ 'facturas' => $facturas->entity->facturas, 'error' => $error ]);
				}
			}catch(\Exception $e){
				Auth::logout(); 
				return redirect('/')->with('warning', 'Tu sesión termino, volver a logearse.');		
			}	
		}else{
			
			 return redirect('/');
		} 
	}

	public function obtenerFacturas(Request $request){		
		$usu_id = Auth::id();
		if($usu_id){
						
				if ( (!isset($request->nroLegalFactura)) || (!isset($request->nroDocSAP)) ){
					echo "Error de datos";
					die();
				} else 	{
						
						
							$datos = array( "facturas" => array( 0 => array ("nroLegalFactura" => $request->nroLegalFactura,"nroDocSAP" => $request->nroDocSAP))); 
							$ws = new WSController(); 			
							// Obtengo URL
							$url = WSController::getWS('obtenerFactura');
							$result = $ws->clientMetodPost($url, $datos);
							$facturas = json_decode($result);
							$error = '';	
						
							if($facturas->cod != '0'){
								$error = 'Error al obtener la factura';
								if (isset($facturas->msg) && $facturas->msg != null){
									$error = $error . "<br>" . $facturas->msg;
								}
								echo $error;
								die();
							}else	{
										$objCom = new comunesController();
										$objCom->auditar($request,$usu_id, "obtenerFacturas","FacturaController\\obtenerFacturas",'{"user_id":"'.$usu_id.'"," error": "" ,"msg":"Descarga de factura", "nroLegalFactura": "'.$request->nroLegalFactura.'", "nroDocSAP": "'.$request->nroDocSAP.'"}');
										$factura = base64_decode($facturas->entity->facturas[0]->imagenBase64);
										header('Content-Type: application/pdf');
										echo $factura;
										die();	
									}
								return view('envio.factura', [ 'facturas' => $facturas->facturas, 'error' => $error ]);			
						
						}
		}else{
			 return redirect('/');
		} 
	}
}
