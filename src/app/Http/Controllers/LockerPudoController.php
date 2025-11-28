<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use App\Http\Controllers\WSController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Mail\ErrorMail;
use App\Mail\EmailGenerico;
use GuzzleHttp\Client;
use Guzzle\Common\Event;
use GuzzleHttp\Psr7;
use GuzzleHttp\Exception\RequestException;

use App\comunes;
use App\Parametros;
use App\CustomLogger;


// kb-156
class LockerPudoController extends Controller
{
	//const URL_TEST = "https://sanbox-apicourier.pudolatam.com";
	//const USR_TEST = "CorasaIntegrationPreReservationWS";
	//const PSS_TEST = "TEST-79D742YP4tRSNZspHvy9";
	const END_POINT_TOKEN = "/token";
	const END_POINT_RESERVE = "/api/Reserve";

	public function __construct() {	}





        // Ruta: /sucursales-pudo/{$prov_id}
    public static function getSucursales($prov_id,$lock=null) {

        $pudo_habilitado = ParametroController::getParametro('WEB_PUDO_HABILITADO');

        //si el lock viene en 1 - se habilitan los lockers para todos

        if ($lock == 1){
            $pudo_habilitado = 0;
        }
		$dataLockersPudo = array();
		if ( $pudo_habilitado == "0" || Auth::user()->id == $pudo_habilitado ) {
			$data = DB::select("exec [Dbo].[WEB_LOCKERS_SELECT] @pCod_Provincia = '" . $prov_id . "'");
			$data_count = COUNT($data);

			for ( $i = 0; $i < $data_count; $i++ ) {	
				$new_LockerPudo 					= new \stdclass();
				$new_LockerPudo->codigoSucursal 	= $data[$i]->codigoSucursal;
				$new_LockerPudo->nombreProvincia 	= $data[$i]->nombreProvincia;
				$new_LockerPudo->codPlanta 			= $data[$i]->codPlanta;
				$new_LockerPudo->tipoSucursal 		= $data[$i]->tipoSucursal;
				$new_LockerPudo->tipoSucursalLocker = $data[$i]->tipoSucursalLocker;
				$new_LockerPudo->domicilio 			= $data[$i]->domicilio;
				$new_LockerPudo->localidad 			= $data[$i]->localidad;
				$new_LockerPudo->altoMax 			= $data[$i]->altoMax;
				$new_LockerPudo->anchoMax 			= $data[$i]->anchoMax;
				$new_LockerPudo->largoMax 			= $data[$i]->largoMax;
				$new_LockerPudo->horario 			= $data[$i]->horario;
				$new_LockerPudo->latitud 			= $data[$i]->latitud;
				$new_LockerPudo->longitud 			= $data[$i]->longitud;
				$new_LockerPudo->codProvincia 		= $data[$i]->codProvincia;
				$new_LockerPudo->descripcion 		= "LOCKER - " . $data[$i]->descripcion;
				$dataLockersPudo[] 					= $new_LockerPudo;
			}
			
			if ( $prov_id == "prueba-token" ) {
				$api_url = LockerPudoController::getURL();
				dd(LockerPudoController::getToken(), $api_url);
			}
			//if ( $prov_id == "prueba-reserve" ) dd(LockerPudoController::isPudoReserve_prueba());
		}
		return $dataLockersPudo;
	}
	
	public static function getSucursalesEntrega($prov_id,$suc_tipo,$lock=null) {

        $pudo_habilitado = ParametroController::getParametro('WEB_PUDO_HABILITADO');

        //si el lock viene en 1 - se habilitan los lockers para todos

        if ($lock == 1){
            $pudo_habilitado = 0;
        }
		
		$dataLockersPudo = array();
		if ( $pudo_habilitado == "0" || Auth::user()->id == $pudo_habilitado ) {
			$data = DB::select("exec [Dbo].[WEB_LOCKERS_SELECT_ENTREGA]  @pSuc_tipo = '".$suc_tipo."' , @pCod_Provincia = '" . $prov_id . "'");
			$data_count = COUNT($data);

			for ( $i = 0; $i < $data_count; $i++ ) {	
				$new_LockerPudo 					= new \stdclass();
				$new_LockerPudo->codigoSucursal 	= $data[$i]->codigoSucursal;
				$new_LockerPudo->nombreProvincia 	= $data[$i]->nombreProvincia;
				$new_LockerPudo->codPlanta 			= $data[$i]->codPlanta;
				$new_LockerPudo->tipoSucursal 		= $data[$i]->tipoSucursal;
				$new_LockerPudo->tipoSucursalLocker = $data[$i]->tipoSucursalLocker;
				$new_LockerPudo->domicilio 			= $data[$i]->domicilio;
				$new_LockerPudo->localidad 			= $data[$i]->localidad;
				$new_LockerPudo->altoMax 			= $data[$i]->altoMax;
				$new_LockerPudo->anchoMax 			= $data[$i]->anchoMax;
				$new_LockerPudo->largoMax 			= $data[$i]->largoMax;
				$new_LockerPudo->horario 			= $data[$i]->horario;
				$new_LockerPudo->latitud 			= $data[$i]->latitud;
				$new_LockerPudo->longitud 			= $data[$i]->longitud;
				$new_LockerPudo->codProvincia 		= $data[$i]->codProvincia;
				$new_LockerPudo->descripcion 		= "LOCKER - " . $data[$i]->descripcion;
				$dataLockersPudo[] 					= $new_LockerPudo;
			}
			
			if ( $prov_id == "prueba-token" ) {
				$api_url = LockerPudoController::getURL();
				dd(LockerPudoController::getToken(), $api_url);
			}
			//if ( $prov_id == "prueba-reserve" ) dd(LockerPudoController::isPudoReserve_prueba());
		}
		return $dataLockersPudo;
	}

	public static function getToken() {
		$url = LockerPudoController::getURL();
		$client = new \GuzzleHttp\Client();
		$config = [			
			'headers' => [
				'Content-Type' => 'application/x-www-form-urlencoded'
			],
			'form_params' => [
				'grant_type' => 'password',
				'username' => LockerPudoController::getUSR(),
				'password' => LockerPudoController::getPSS()
			]			
		];
		try {  
			$response = $client->request(
				'POST', 
				$url . LockerPudoController::END_POINT_TOKEN, 
				$config
			);
			//LockerPudoController::auditar( $url, "PUDO - getToken");			
			return json_decode($response->getBody()->getContents());
		} catch (RequestException $e) {
			throw $e;
		}
	}
	
	public static function isPudoReserve($envio, $user = null) {
		$errorFN = "Error al intentar reservar un locker";
		try {
			$isPUDO = substr($envio->origen_sucursal, 0, 3) == "999";
			if ( $isPUDO ) {
				if ( $envio->tn != "" && $envio->tn != null ) {
					$user 			= ($user == null) ? Auth::user() : $user;
					$client 		= new \GuzzleHttp\Client();
					$url 			= LockerPudoController::getURL();			
					$data_token 	= LockerPudoController::getToken();
					$request_reserve= LockerPudoController::getRequestReserve($envio);
					$data_audit 	= json_encode($request_reserve);

					LockerPudoController::auditar( $data_audit, "PUDO - isPudoReserve - preRequest");

					$config = [	
						'body' => $request_reserve->json,
						'headers' => [
							'Content-Type' => 'application/json',
							'Authorization' => 'Bearer ' . trim($data_token->access_token) // $data_token->token_type 
						]			
					];
					$response = $client->request( 'POST', $url . LockerPudoController::END_POINT_RESERVE, $config );
					$data_all = [
						"response" => json_decode($response->getBody()->getContents()),
						"request" => $request_reserve
					];
					LockerPudoController::savePUDO($data_all);
				} else {
					LockerPudoController::sendEmailError( $errorFN, "El TN es vacio o nulo.", "PUDO - isPudoReserve - Valida TN" );		
				}
			}
		} catch (RequestException $e) {
			LockerPudoController::sendEmailError( $errorFN, $e->getMessage(), "PUDO - isPudoReserve - RequestException" );
		}
	}
	
	private static function sendEmailError($subj, $msg, $call) {
		$msg 		= $subj . ": " . $msg;
		$mail_to	= ParametroController::getParametro('MAIL_ERROR');	
		$mail_cc	= ParametroController::getParametro('MAIL_ERROR_CC');
		LockerPudoController::auditar( $msg, $call);
	
		CustomLogger::logError(29, $msg); 
		//\Mail::to( $mail_to )->cc( $mail_cc )->send(new ErrorMail(Auth::user(), $msg, $subj));			
	}
	
	private static function getRequestReserve($envio) {
		$return = new \stdclass();
		$id_lockers = (int)substr($envio->origen_sucursal, 3);
		$request_reserve = new \stdclass();
		$request_reserve->TransactionReference = $envio->id; // PUDO: Si lo envias mas de una vez falla.
		$request_reserve->ReservationReference = $envio->tn;
		$request_reserve->Alias = "";
		$request_reserve->Mail = "corasa@pudolatam.com"; // $envio->origen_mail; - // kb-166
		//$request_reserve->MobilePhoneNumber = "123123213213"; // PUDO: Valida el telefono, OJO!!!, por eso se comento.
		$request_reserve->LockerId = $id_lockers;
		$request_reserve->DoorSizeId = LockerPudoController::getDoorSizeId($envio);
		$request_reserve->Period = 1;			
		$request_reserve->DepositCode = $envio->tn;
		$return->json = json_encode($request_reserve);
		$return->data = $request_reserve;
		return $return;
	}

	private static function savePUDO( $data ) {
		$reservation_reference 	= $data["response"]->ReservationReference;
		$alias 					= $data["response"]->Alias;
		$reservation_id 		= $data["response"]->ReservationId;
		$deposit_code 			= $data["response"]->DepositCode;
		$state_id 				= $data["response"]->StateId;
		$locker_id 				= $data["response"]->LockerId;
		$deposit_period_start_ts= $data["response"]->DepositPeriodStartTs;
		$deposit_period_end_ts 	= $data["response"]->DepositPeriodEndTs;
		$transaction_reference 	= $data["response"]->TransactionReference;			
		$door_size_id 			= $data["request"]->data->DoorSizeId;
		$envio_id				= $data["request"]->data->TransactionReference;
		$tn						= $data["request"]->data->ReservationReference;
		$nro_cliente			= substr($tn,0,10);
		
		//$data_audit = json_encode($data);
		//LockerPudoController::auditar( $data_audit, "PUDO - savePUDO - preInsert");

		$insert_parametros  = "";
		$insert_parametros .= " @p_reservation_reference = '".$reservation_reference."',";
		$insert_parametros .= " @p_alias = '".$alias."',";		
		$insert_parametros .= " @p_reservation_id =  ".$reservation_id.",";
		$insert_parametros .= " @p_deposit_code = '".$deposit_code."',";
		$insert_parametros .= " @p_state_id =  ".$state_id.",";
		$insert_parametros .= " @p_locker_id =  ".$locker_id.",";
		$insert_parametros .= " @p_door_size_id =  ".$door_size_id.",";
		$insert_parametros .= " @p_deposit_period_start_ts =  ".$deposit_period_start_ts.",";
		$insert_parametros .= " @p_deposit_period_end_ts =  ".$deposit_period_end_ts.",";
		$insert_parametros .= " @p_transaction_reference =  ".$transaction_reference.",";
		$insert_parametros .= " @p_envio_id =  ".$envio_id.",";
		$insert_parametros .= " @p_tn = '".$tn."',";
		$insert_parametros .= " @p_nro_cliente = '".$nro_cliente."',";
		$insert_parametros .= " @p_status_mensaje = ''";
		$insert_pudo = DB::select( "exec dbo.WEB_PUDO_INSERT " . $insert_parametros);
	}
	
	private static function getURL() { 
		$URL = ParametroController::getParametro('WEB_PUDO_API_URL');
		return $URL; 
	}

	private static function getUSR() { 
		$USR = ParametroController::getParametro('WEB_PUDO_API_USER');
		return $USR; 
	}	
	
	private static function getPSS() { 
		$PSS = ParametroController::getParametro('WEB_PUDO_API_PASSWORD');
		return $PSS; 
	}
	
	// Ruta: /locker-pudo/{alto}/{largo}/{ancho}/
	public static function validateLocker($alto, $largo, $ancho) {
		$simulate_envio = new \stdclass();
		$simulate_envio->altura = $alto;
		$simulate_envio->largo = $largo;
		$simulate_envio->ancho = $ancho;		
		return LockerPudoController::getDoorSizeId($simulate_envio, true);
	}
	
	private static function getDoorSizeId($envio, $returnJson = false) {
		// return 5; // kb-156 
		// kb-164 - add calcular..
		$data 		= DB::select("exec [Dbo].[WEB_LOCK_SIZE_SELECT]");
		$data_count = COUNT($data);
		$alto_mm	= str_replace(',', '.', $envio->altura) * 10;
		$largo_mm	= str_replace(',', '.', $envio->largo) * 10;
		$ancho_mm	= str_replace(',', '.', $envio->ancho) * 10;		
		$envio_size	= array( "alto" => $alto_mm, "largo" => $largo_mm, "ancho" => $ancho_mm );
		$id 	= 0;
		$size	= "";
		$error	= true;
		for ( $i = 0; $i < $data_count; $i++ ) { 
			$alto		= $data[$i]->alto;
			$largo		= $data[$i]->largo;
			$ancho		= $data[$i]->ancho;
			$size		= trim($data[$i]->tamano);
			$id			= $data[$i]->id;
			$alto_ok 	= $envio_size["alto"] <= $alto; 		// Dejar en menor a. se volvio a poner <= kb-166
			$largo_ok 	= $envio_size["largo"] <= $largo; 	// Dejar en menor a. se volvio a poner <= kb-166
			$ancho_ok 	= $envio_size["ancho"] <= $ancho; 	// Dejar en menor a. se volvio a poner <= kb-166
			$todo_ok	= $alto_ok && $largo_ok && $ancho_ok;
			if ( $todo_ok ) { $error = false; break; }
		}
		if ( $returnJson ) {
			$res 					= array();
			$res["door_size_id"]	= ( $error ) ? "0" : $id;
			$res["size"] 			= ( $error ) ? "" : $size;
			$res["msg"] 			= ( $error ) ? "El tamaño no es soportado por los lockers pudo (alto x largo x ancho)." : "";
			$res["alto_en_mm"] = $alto_mm;
			$res["largo_en_mm"] = $largo_mm;
			$res["ancho_en_mm"] = $ancho_mm;			
			$res["medidas_lockers_mm"]	= $data;			
			return $res;
		}
		return $id;
	}
	
	private static function auditar( $url, $msg, $datos = "" ) {
		$request	= null;
		$objCom 	= new comunesController();	
		$now 		= \DateTime::createFromFormat('U.u', microtime(true));
		$dateCall 	= $now->format("Y-m-d H:i:s.u");
		$usu_id 	= Auth::user()->id;
		$objCom->auditar($request,$usu_id, "auditar","App\\LockerPudoController\\auditar",'{"user_id":"'.$usu_id.'"," error": "" ,"msg":"'. $url . ' - ' . $dateCall . ' - ' . $msg.'"}');
	}
	
	// add fns kb-166
	public static function getLockerById($locker_id) {
		$data 			= DB::select("exec [Dbo].[WEB_LOCKERS_SELECT] @pId_Locker = " . $locker_id);
		$data_count 	= COUNT($data);
		$locker 		= new \stdclass();
		$locker->exist 	= false;
		if ( isset($data[0]) ) {
			$locker->exist 		= true;
			$locker->data_store = new \stdclass();
			$locker->data_parse = LockerPudoController::getParseData($data[0]);
			$locker->data_store = $data[0];
		}
		return $locker;
	}
	
	public static function getParseData($locker) {
		$data_parse = new \stdclass(); 
		$cod_prov = $locker->codProvincia;
		$cp = LockerPudoController::getParseCP($locker->cp);		
		$data_parse->codprov_coma_cp = $cod_prov . "," . $cp;
		$data_parse->descripcion = "LOCKER - " . $locker->descripcion;
		return $data_parse;
	}
	
	public static function getParseCP($cp) {
		if ( strlen($cp) == 4 ) return $cp;
		$cp = substr($cp, 1, 4);
		return $cp;
	}
	// end fns kb-166

    public function enviarMailGenerico(Request $request)
    {
        $emails = ParametroController::getParametro('CORREOS_FORMULARIO_HOME');;

        $emails = explode(';',$emails);

        $email2 = env('MAIL_NO_REPLY');

        foreach ($emails as $email1){
            \Mail::to($email1)->send(new EmailGenerico($request,$email2));
        }

       return view('formgenerico_respuesta');
    }


    public function printRotulosPdfs(){

        //$datoENVs = DB::table('envios')->where([['id_user','=',718]]);

        $data = array();

        $data[0] = "Primer pagina";
        $data[1] = "segunda pagina";
        $data[2] = "tercera pagina";
        $data[3] = "cuarta pagina";


        return view('printRotulosPdfs', [
            'tabla_envios' => $data ]);


        //require_once dirname(__DIR__). '/../../lib/impresionServicioRotulo.class.php';

       // $pdf = PDF::loadView('printRotulosPdfs', $data);

        //return $pdf->download('archivo.pdf');


    }


}