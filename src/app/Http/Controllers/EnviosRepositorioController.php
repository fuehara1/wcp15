<?php
namespace App\Http\Controllers;
use App\comunes;
use App\CustomLogger;
use App\Envios;
use App\Pedidos;
use App\EstadosPedidos;
use App\EstadosEnvios;
use App\PedidosHistorial;
use App\Parametros;
use App\DatosAdicionales;
use App\Http\Controllers\datosAdicController;
use App\Http\Controllers\SucursalesController;
use App\Http\Controllers\PedidosController;
use App\Mail\ErrorMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Route;
use App\Http\Controllers\Redirect;
use Illuminate\Support\Facades\Validator;
use DateTime;
use Session;

/**
 * class EnviosRepositorioController
 * @fechamod 			2018-06-25
 * @modifications
 * 04/05/2018 - GCar - 1.0.2 - Se agrega el metodo setEstadoRepo
 * 19/06/2018 - GCar - 1.0.3 - Se agrega el metodo getEstadoRepo
 * 25/06/2018 - GCar - 1.0.4 - Se agrega el metodo esCancelable
 * 09/08/2019 - GCar - 1.0.5 - Se reemplaza devolverPadreWS por devolverPadreWS (ya que solo usa el nro de cliente, ese no cambia y esta en la base)
 *
 */
class EnviosRepositorioController extends Controller
{
 
	//Estados Repositorio T&T
	const CADUCA = 'CADUCA';
	const CANCELADO = 'CANCELADA';
	
    public function __construct(){
        	
        $this->middleware('auth');
           
    }
    
	/*
	 * Envios en Repositorio
	 */
    static public function getEnviosRepositorio() {
		$objCom = new comunesController();
		$usuarioPadre = $objCom->devolverPadre(); //1.0.5
		$estadoEnvioPreImpo = EstadosEnviosController::getEstadoEnvioId( 'preimpo' ); 
		$envios = Envios::whereIn('id_estado', [$estadoEnvioPreImpo])->where( 'id_user', Auth::user()->id  )->take(5000)->get(); 
		$tns = [];
		$hashEnv = array();
		
		foreach( $envios as $envio ){
			$tns[] = $envio->tn;
		}
		
		//$datos = array('idCliente' => "0000016276", //$usuarioPadre->extradata->nroCliente,
		$datos = array('idCliente' => $usuarioPadre->extradata->nroCliente,
						'listaTN'  => $tns
		);
		
		$url = WSController::getWS('consultarUltimoEstadoPedidos');
		$ws = new WSController(); 
		$result = $ws->clientMetod($url, $datos, "POST");	
		$resJson = json_decode($result, true);
		
		if ($resJson["cod"] == 0){		
			if (isset($resJson["entity"]) && isset($resJson["entity"]["evento"])){
				
				$eventos = $resJson["entity"]["evento"];
				for ($x=0;$x<COUNT($eventos);$x++){
					if ( ( (isset($eventos[$x]["idPedido"])) && ($eventos[$x]["idPedido"] != null) ) && ( (isset($eventos[$x]["estado"])) && ($eventos[$x]["estado"] != null) ) ){
						$hashEnv[$eventos[$x]["idPedido"]] = $eventos[$x]["estado"];
					}
				}
				
			}
		} else {
			CustomLogger::logError(1505, "Respuesta inesperada en consultarUltimoEstadoPedidos");
		}
		//Parametrizar la respuesta segun variables de entrada
		return $result;
    }
	/*
	 * Envios en Repositorio
	 */
    static public function setEstadosEnviosRepo($enviosSP = null,$evitarCancelados = false, $evitarCaducados = false, $solocancelados = false) {
        
		$objCom = new comunesController();
		$usuarioPadre = $objCom->devolverPadre(); //1.0.5
		
		$tns = [];
		$hashEnv = array();
		if (isset($enviosSP) && $enviosSP != null){
			foreach( $enviosSP as $envio ){
				$tns[] = $envio->TN;
			}
		}
		$datos = array('idCliente' => $usuarioPadre->extradata->nroCliente,
						'listaTN'  => $tns
		);
				
		$url = WSController::getWS('consultarUltimoEstadoPedidos');
		$ws = new WSController(); 		
		$result = $ws->clientMetod($url, $datos, "POST");	
		$resJson = json_decode($result, true);
		$estadoEv = "evento";
		//var_dump($resJson); die();
		
		if ($resJson["cod"] == 0){
		
			if (isset($resJson["entity"]) && isset($resJson["entity"]["evento"])){
				
				$eventos = $resJson["entity"]["evento"];				
				//PRUEBA CANCELADOS, METER ACA CUALES SERIAN CANCELADOS
				//$eventos[0]["idPedido"] = " 000057A4EP19CX0501    ";
				//$eventos[0][$estadoEv] = "cancelado";
				//$eventos[1]["idPedido"] = "000057G6XPC9CX0501    ";
				//$eventos[1][$estadoEv] = "cancelado";
				//$eventos[2]["idPedido"] = "000057PGPP191XA701    ";
				//$eventos[2][$estadoEv] = "cancelado";
				
				for ($x=0;$x<COUNT($eventos);$x++){
					if ( ( (isset($eventos[$x]["idPedido"])) && ($eventos[$x]["idPedido"] != null) ) && ( (isset($eventos[$x][$estadoEv])) && ($eventos[$x][$estadoEv] != null) ) ){
						$hashEnv[trim($eventos[$x]["idPedido"])] = strtoupper($eventos[$x][$estadoEv]);
					} 
				}
				
			}

		}
		$salida = array();
		if ($enviosSP != null){
			for ($i=0;$i<COUNT($enviosSP);$i++){
				
				if ($solocancelados == true){

					if ( (isset($enviosSP[$i]->TN)) && ($enviosSP[$i]->TN != null) && (isset($hashEnv[trim($enviosSP[$i]->TN)])) && ($hashEnv[trim($enviosSP[$i]->TN)] == self::CANCELADO) ){
						$salida[] = $enviosSP[$i];
					}
					
				} else 	{

							if ( ($evitarCancelados == true) && ( isset($enviosSP[$i]->TN) ) && ($enviosSP[$i]->TN != null) && (isset($hashEnv[trim($enviosSP[$i]->TN)])) && ($hashEnv[trim($enviosSP[$i]->TN)] == self::CANCELADO) ){
								
							}
							else if ( ($evitarCaducados == true) && ( isset($enviosSP[$i]->TN) ) && ($enviosSP[$i]->TN != null) && (isset($hashEnv[trim($enviosSP[$i]->TN)])) && ($hashEnv[trim($enviosSP[$i]->TN)] == self::CADUCA) ){
								
							} else 	{
										$enviosSP[$i]->ESTADO_REPO = $enviosSP[$i]->ESTADO_NOMBRE;
										if ( (isset($enviosSP[$i]->TN)) && ($enviosSP[$i]->TN != null) && (trim($enviosSP[$i]->TN) != "") && (isset($hashEnv[trim($enviosSP[$i]->TN)])) )
										$enviosSP[$i]->ESTADO_REPO = $hashEnv[trim($enviosSP[$i]->TN)];
										$salida[] = $enviosSP[$i];
									}
				
						}

			}
		}
		
		//Parametrizar la respuesta segun variables de entrada
		return $salida;
		
    }
	/*
	 * Reemplazamos el estado del repositorio de los TN
	 */
    public function setEstadoRepo($enviosSP = null) {
        
		$objCom = new comunesController();
		$usuarioPadre = $objCom->devolverPadre(); //1.0.5
		
		$tns = [];
		$hashEnv = array();
		if (isset($enviosSP) && $enviosSP != null){
			foreach( $enviosSP as $envio ){
				if ( (isset($envio->TN)) && ($envio->TN != "") ){
					$tns[] = $envio->TN;
				}
			}
		}
		$datos = array('idCliente' => $usuarioPadre->extradata->nroCliente,
						'listaTN'  => $tns
		);
			
		$url = WSController::getWS('consultarUltimoEstadoPedidos');
		$ws = new WSController(); 
		
		//var_dump($datos); die();
		
		$result = $ws->clientMetod($url, $datos, "POST");	
		$resJson = json_decode($result, true);
		$estadoEv = "evento";
		//var_dump($resJson); die();
		
		// if(Auth::id() == 1727){
		// 	dd(
		// 		$url,
		// 		$datos,
		// 		$resJson
				
		// 	);
		// }

		
		$salida = array();
		$huboerror = true;
		//SI SALIO TODO BIEN ACUMULO LOS NUEVOS ESTADOS EN CADA TN
		if ($resJson["cod"] == 0){
			if (isset($resJson["entity"]) && isset($resJson["entity"]["evento"])){
				$eventos = $resJson["entity"]["evento"];
				
				//RECORRO CADA PIEZA Y LE SETEO EL ESTADO DE REPOSITORIO A CADA TN
				for ($x=0;$x<COUNT($eventos);$x++){
					if ( ( (isset($eventos[$x]["idPedido"])) && ($eventos[$x]["idPedido"] != null) ) && ( (isset($eventos[$x][$estadoEv])) && ($eventos[$x][$estadoEv] != null) ) ){
						$hashEnv[trim($eventos[$x]["idPedido"])] = strtoupper($eventos[$x][$estadoEv]);
					}
				}
				//SI TENGO ENVIOS RECORRO CADA UNO Y LE PONGO EL ESTADO DE REPO DE CADA PIEZA
				if ($enviosSP != null){
					$huboerror = false;
					for ($i=0;$i<COUNT($enviosSP);$i++){
						
						$enviosSP[$i]->ESTADO_REPO = "";
						if (isset($enviosSP[$i]->ESTADO_NOMBRE))
						$enviosSP[$i]->ESTADO_REPO = $enviosSP[$i]->ESTADO_NOMBRE;
						
						if ( ( isset($enviosSP[$i]->TN) ) && ($enviosSP[$i]->TN != null) && (trim($enviosSP[$i]->TN) != "") && (isset($hashEnv[trim($enviosSP[$i]->TN)])) ){
							$enviosSP[$i]->ESTADO_REPO = $objCom->treatStr($hashEnv[trim($enviosSP[$i]->TN)]);


							if(/*Auth::id() == 1727 &&*/ $enviosSP[$i]->ESTADO_CODIGO == 'cancel'){
								$enviosSP[$i]->ESTADO_REPO = 'CANCELADA';
							}
						}
						
						//SIEMPRE ASIGNO POR MAS QUE NO EXISTA ESE TN PARA ESE ESTADO DE REPO
						$salida[] = $enviosSP[$i];
					
					}
				}	
			}
		}
		
		if ($huboerror==true){
			$salida = $enviosSP;
		}
		//Parametrizar la respuesta segun variables de entrada
		return $salida;
    }
	/*
	 * Obtenemos el ultimo estado de un TN
	 */
    public function getEstadoRepo($ptn) {
        
		$objCom = new comunesController();
		$usuarioPadre = $objCom->devolverPadre(); //1.0.5
		$tns = [];
		$tns[] = $ptn;
		$datos = array('idCliente' => $usuarioPadre->extradata->nroCliente,
						'listaTN'  => $tns
		);
			
		$url = WSController::getWS('consultarUltimoEstadoPedidos');
		$ws = new WSController(); 
		
		$result = $ws->clientMetod($url, $datos, "POST");	
		$resJson = json_decode($result, true);
		$estadoEv = "estado";		
		$salidaESTADO = "ERROR";
		
		//SI SALIO TODO BIEN ACUMULO LOS NUEVOS ESTADOS EN CADA TN
		if ($resJson["cod"] == 0){
			if (isset($resJson["entity"]) && isset($resJson["entity"]["evento"])){
				$eventos = $resJson["entity"]["evento"];
				if (COUNT($eventos) > 0){
					if (isset($eventos[0][$estadoEv])){
						$salidaESTADO = strtoupper($eventos[0][$estadoEv]);
					}
				}
			}
		}
		return $salidaESTADO;
    }
	/*
	 * Preguntamos si el envio se puede cancelar
	 */
    public function esCancelable($ptn, $envio = null) {
		// CustomLogger::logError(998989, "Ejecuto la función esCancelable");
		$sepuedecancelar = false;

		// Caso especial: envíos de Fulfillment
		if ($envio && !is_null($envio->FullFilment)) {
			$objCom = new comunesController();
			$usuarioPadre = $objCom->devolverPadre();
			$nroCliente = $usuarioPadre->extradata->nroCliente;

			// Consulto la reserva asociada al envío
			$reservaResult = DB::select(
            'exec dbo.WEB_ENVIO_RESERVA @pENVIO_ID = ?, @pUSU_ID = ?',
            [$envio->id, $envio->id_user]);
			$reserva = $reservaResult[0]->reserva ?? null;
			CustomLogger::logError(10101010, "Se ejecutó la query de consulta de reserva " . $reserva);

			if ($reserva) {
				$fulfillmentController = new FulfillmentController();
				$estadoReserva = $fulfillmentController->consultarEstadoReserva($nroCliente, $reserva);
				// CustomLogger::logError(87866, "Estado de la reserva $reserva: " . $estadoReserva);
				if(in_array($estadoReserva, ['Cancelado', 'Expedido'])){
					$sepuedecancelar = false;
					return $sepuedecancelar;
				}
				// Solo se puede cancelar si está en preparación o empaquetado
				if (in_array($estadoReserva, ['En preparación', 'Empaquetado'])) {
					$sepuedecancelar = true;

					// Ajusto el TN, P para "Pendiente" y T para "Tratado"
					if ($estadoReserva === "En preparación") {
						$envio->tn .= '|P';
					} elseif ($estadoReserva === "Empaquetado") {
						$envio->tn .= '|T';
					}
					// CustomLogger::logError(87867, "Se ajustó el TN con pipe: " . $envio->tn);
				}
			}else{
				CustomLogger::logError(451, "El envío {$envio->id} no posee reserva. No se puede cancelar.");
			}

			return $sepuedecancelar;
		}
        
		$objCom = new comunesController();
		$usuarioPadre = $objCom->devolverPadre(); //1.0.5
		$tns = [];
		$tns[] = $ptn;
		$datos = array('idCliente' => $usuarioPadre->extradata->nroCliente,
						'listaTN'  => $tns
		);
			
		$url = WSController::getWS('consultarUltimoEstadoPedidos');
		$ws = new WSController(); 
		
		$result = $ws->clientMetod($url, $datos, "POST");	
		$resJson = json_decode($result, true);
		$estadoEv = "fechaAux";	
		$sepuedecancelar = false;
		
		//SI SALIO TODO BIEN ACUMULO LOS NUEVOS ESTADOS EN CADA TN
		if ($resJson["cod"] == 0){
			if (isset($resJson["entity"]) && isset($resJson["entity"]["evento"])){
				$eventos = $resJson["entity"]["evento"];
				if (COUNT($eventos) > 0){
					if ( (isset($eventos[0][$estadoEv])) && ($eventos[0][$estadoEv] != null) && ($eventos[0][$estadoEv] == "SI_CANCE") ){
						$sepuedecancelar = true;
					}
				}
			}
		}
		return $sepuedecancelar;
    }
}

