<?php

namespace App\Http\Controllers\ECOM;

use App\comunes;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Controllers\EstadosPedidosController;
use App\Mail\ErrorMail;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Session;
use App\Http\Controllers\ParametroController;
use App\Http\Controllers\comunesController;
use App\Parametros;
use GuzzleHttp\Exception\RequestException;

class PudoNovedadesActualizaColectaController extends Controller {
	
	private $_url;
	private $_usr;
	private $_pss;
	private $_END_POINT_RESERVATION_EVENTS = "/api/ReservationEvents";
	private $_data;
	private $_exceptionsArray;
	private $_reponseApiArray;
	
	public function __construct() {
		$this->_url		= ParametroController::getParametro('WEB_PUDO_API_URL');
		$this->_usr		= ParametroController::getParametro('WEB_PUDO_API_USER');
		$this->_pss		= ParametroController::getParametro('WEB_PUDO_API_PASSWORD');	
		$this->_data	= $this->getDataNovedades();
		$this->_exceptionsArray = array();
		$this->_reponseApiArray = array();		
	}
	
	// -------------------------------------------
	// Ruta: /public/ecom/pudo-cron
	// Desa: http://wcpd.correo.local/MiCorreo/public/ecom/pudo-cron
	public function setActualizaColecta($p_index = 0, $exceptionMsg = "") { 
		set_time_limit(300000);
		$index = $p_index;
		$secuenciador = $this->getSecuenciador();
		$this->auditarCall( "Ultimo secuenciador: " . $secuenciador );
		if ( $p_index > 0 ) $this->_exceptionsArray[] = $exceptionMsg;
		try {
			$res 		= \App\Http\Controllers\LockerPudoController::getToken();
			$token 		= $res->access_token;
			$data		= $this->_data;
			//var_dump($data); exit();
			$data_count = count($data);
			if ( $p_index == 0 ) echo "<br/>Registros para procesar: <b>" . $data_count . "</b><br/><hr/>";
			for(; $index < $data_count; $index++ ) {
				$row_data		= $data[$index];
				$tn				= $row_data->PIE_TN;
				$secuenciador	= $secuenciador + 1;
				echo "index: " . $index . " - secuenciador: " . $secuenciador . " - tn: " . $tn . "<br/>";
				$this->_reponseApiArray[] = $this->getReservationEvents( $token, $tn, $secuenciador );
				//sleep(5);
			}			
			echo "<hr/>Respuestas API: <br/><pre>";
			var_dump($this->_reponseApiArray);
			echo "</pre><hr/>Exceptions : <br/><pre>";			
			var_dump($this->_exceptionsArray);
			echo "</pre><br/><hr/>";
			$this->setSecuenciador($secuenciador);
			$this->actualizarColecta($this->_reponseApiArray);
			echo "<hr/><h1>FIN!</h1>";
		} catch (RequestException $e) {
			$this->auditar( $e->getMessage() );	
			$this->setSecuenciador($secuenciador);	
			$index  = $index + 1;
			$this->setActualizaColecta($index, " secuenciador: " . $secuenciador . " - index: " . ($index-1) . " msg: " . $e->getMessage());						
			//$this->sendEmailError( "ECOM - Error - Pudo Cron", $e->getMessage(), "PUDO - setActualizaColecta - RequestException" );
		}			
	}

	private function getReservationEvents( $token, $tn, $secuenciador ) {
		$client = new \GuzzleHttp\Client();	
		try {		
			$query 	= "?ReservationReference=" . $tn . "&TransactionReference=" . $secuenciador;
			$url 	= $this->_url . $this->_END_POINT_RESERVATION_EVENTS . $query;
			$config = [ 'headers' => [ 'Content-Type' => 'application/json', 'Authorization' => 'Bearer ' .  trim($token) ]];
			$res 	= $client->request( 'GET', $url, $config );
			//$this->auditarCall( "Line:" . __LINE__ . " - getReservationEvents - responseContents: " . $res->getBody()->getContents());	
			return json_decode($res->getBody()->getContents());
		} catch (RequestException $e) {
			throw $e;
		}
	}

	private function actualizarColecta($reponseApiArray) {
		$responseAPI = $reponseApiArray;
		$countResponseAPI = count($responseAPI);
		echo "Line: " . __LINE__ . " - actualizarColecta - count Response Api: " . $countResponseAPI . "<br/><br/>";			
		$data = array();
		for($indexResponse = 0; $indexResponse < $countResponseAPI; $indexResponse++) {
			echo "<b>- " . ($indexResponse+1) . "</b>";
			$response = $responseAPI[$indexResponse];
			if ( isset( $response->Events ) ) {
				if ( is_array( $response->Events ) ) {
					$data[] = $this->getDataEvent($response);				
				}
			}
		}
		$params = $this->getDataEventParse($data);
		
		echo "<br/><hr/>Parametros..<br/><pre>";
		var_dump($params);
		echo "</pre>";

		if ( count($params) > 0 )
			$this->setDataActualizaColecta( $params );
	}
	
	private function getDataEvent( $response ) {

		$returnData		= array(
			"ReservationCollected" => array( "exist" => false ),
			"ReservationDepositTimerExpired" => array( "exist" => false ),
			"ReservationDeposited" => array( "exist" => false )
		);
		
		$tn 			= $response->ReservationReference;
		$events 		= $response->Events;
		$countEvents 	= count( $events );		

		echo "<br/>Line: " . __LINE__ . " - getDataEvent - Response Event - tn: " . $tn . ", countEvents: " . $countEvents;			

		for( $iEvent = 0; $iEvent < $countEvents; $iEvent++ ) {
			$e = $events[ $iEvent ];

			if ( trim($e->TypeName) == "ReservationCollected" ) {
				$returnData["ReservationCollected"]["exist"] = true;
				$returnData["ReservationCollected"]["tn"] = $tn; 
				$returnData["ReservationCollected"]["timestamp"] = $e->TimeStamp;
				echo "<br/>Line: " . __LINE__ . " - getDataEvent - Response Event - tn: " . $tn . ", ReservationCollected.timestamp : " . $e->TimeStamp;
			}

			if ( trim($e->TypeName) == "ReservationDepositTimerExpired" ) { 
				$returnData["ReservationDepositTimerExpired"]["exist"] = true;			
				$returnData["ReservationDepositTimerExpired"]["tn"] = $tn; 
				$returnData["ReservationDepositTimerExpired"]["timestamp"] = $e->TimeStamp;
				echo "<br/>Line: " . __LINE__ . " - getDataEvent - Response Event - tn: " . $tn . ", ReservationDepositTimerExpired.timestamp : " . $e->TimeStamp;
			}

			if ( trim($e->TypeName) == "ReservationDeposited" ) { 
				$returnData["ReservationDeposited"]["exist"] = true;			
				$returnData["ReservationDeposited"]["tn"] = $tn; 
				$returnData["ReservationDeposited"]["timestamp"] = $e->TimeStamp;
				echo "<br/>Line: " . __LINE__ . " - getDataEvent - Response Event - tn: " . $tn . ", ReservationDeposited.timestamp : " . $e->TimeStamp;
			}

		}
		
		echo "<br/>";

		return $returnData;
	}
	
	private function getDataEventParse( $p_array_data ) {
		$separator = ",";		
		$count_data = count($p_array_data);
		if ( $count_data == 0 ) return array();
		$return_array = array(
			"collected_tn_concat" 			=> "",
			"collected_timestamp_concat" 	=> "",
			"expired_tn_concat" 			=> "",
			"expired_timestamp_concat" 		=> "",
			"deposited_tn_concat" 			=> "",
			"deposited_timestamp_concat" 	=> ""
		);		
		for( $index = 0; $index < $count_data; $index++ ) {
			$data = $p_array_data[$index];
			if ( $data[ "ReservationCollected" ][ "exist" ] ) {
				$return_array["collected_tn_concat"] 		.= $data[ "ReservationCollected" ][ "tn" ] . $separator;
				$return_array["collected_timestamp_concat"] .= $data[ "ReservationCollected" ][ "timestamp" ] . $separator;
			}
			if ( $data[ "ReservationDepositTimerExpired" ][ "exist" ] ) {
				$return_array["expired_tn_concat"] 		  .= $data[ "ReservationDepositTimerExpired" ][ "tn" ] . $separator;
				$return_array["expired_timestamp_concat"] .= $data[ "ReservationDepositTimerExpired" ][ "timestamp" ] . $separator;				
			}
			if ( $data[ "ReservationDeposited" ][ "exist" ] ) {
				$return_array["deposited_tn_concat"] 		.= $data[ "ReservationDeposited" ][ "tn" ] . $separator;
				$return_array["deposited_timestamp_concat"] .= $data[ "ReservationDeposited" ][ "timestamp" ] . $separator;
			}
		}
		
		$return_array["collected_tn_concat"] 		= substr($return_array["collected_tn_concat"], 			0, -1);
		$return_array["collected_timestamp_concat"] = substr($return_array["collected_timestamp_concat"], 	0, -1);
		$return_array["expired_tn_concat"] 			= substr($return_array["expired_tn_concat"], 			0, -1);
		$return_array["expired_timestamp_concat"] 	= substr($return_array["expired_timestamp_concat"],		0, -1);
		$return_array["deposited_tn_concat"] 		= substr($return_array["deposited_tn_concat"], 			0, -1);
		$return_array["deposited_timestamp_concat"] = substr($return_array["deposited_timestamp_concat"], 	0, -1);		
		
		return $return_array;
	}
	
	// private function sendEmailError($subj, $msg, $call) {
	// 	$msg 		= $subj . ": " . $msg;
	// 	$mail_to	= ParametroController::getParametro('MAIL_ERROR');	
	// 	$mail_cc	= ParametroController::getParametro('MAIL_ERROR_CC');
	// 	\Mail::to( $mail_to )->cc( $mail_cc )->send(new ErrorMail("", $msg, $subj));
	// }
	
	private function auditarCall( $msg ) {
		if ( true ) {
			echo $msg . "<br/>";
			$this->auditar( $msg );
		}
	}
	private function auditar( $msg ) {
		$request	= null;
		$objCom 	= new comunesController();	
		$now 		= \DateTime::createFromFormat('U.u', microtime(true));
		$dateCall 	= $now->format("Y-m-d H:i:s.u");
		$objCom->auditar($request,0, "auditar","App\\PudoNovedadesActualizaColectaController\\auditar",'{"user_id":0," error": "" ,"msg":"'.$msg.'"}');
	}
	
	private function getSecuenciador() {
		// WEB_PUDO_ECOM_SECUENCIADOR_NOVEDADES
		$parametro = Parametros::where('ID', '=', 'WEB_PUDO_ECOM_SECUENCIADOR_NOVEDADES')->get();
		return $parametro[0]->VALOR;
	}
	
	private function setSecuenciador($valor) {
		$parametro = new Parametros;
		// WEB_PUDO_ECOM_SECUENCIADOR_NOVEDADES		
		$parametro->where([['ID','=','WEB_PUDO_ECOM_SECUENCIADOR_NOVEDADES']])->update(['VALOR' => $valor]);
	}

	public function getDataNovedades() {
		return DB::connection('ecom')->select('dbo.[PUDO_SP_NOVEDADES]');
	}
	
	public function setDataActualizaColecta( $params ) {
		$params_string = "";
		$params_string .= " @vPIE_TN_Colecta='" . $params[ "collected_tn_concat" ] . "', @vFechaColecta  ='" . $params[ "collected_timestamp_concat" ] . "',";
		$params_string .= " @vPIE_TN_Deposito='". $params[ "deposited_tn_concat" ] . "', @vFechaDeposito ='" . $params[ "deposited_timestamp_concat" ] . "',";
		$params_string .= " @vPIE_TN_Expirado='". $params[ "expired_tn_concat" ] .   "', @vFechaExpirado ='" . $params[ "expired_timestamp_concat" ]   . "'";
		echo "exec dbo.[PUDO_SP_ACTUALIZA_COLECTA] " . $params_string;
		return DB::connection('ecom')->select("exec dbo.[PUDO_SP_ACTUALIZA_COLECTA] " . $params_string);
	}

	// -------------------------------------------
	// Ruta: /public/ecom/pudo-cron/{tn}
	//
	public function setActualizaColectaPorTN($tn) { 
		$secuenciador = $this->getSecuenciador();
		try {
			$res = \App\Http\Controllers\LockerPudoController::getToken();
			$token = $res->access_token;
			$tn = trim($tn);
			echo "Registros para procesar, uno.<br/><hr/>";
			$secuenciador	= $secuenciador + 1;
			echo "secuenciador: " . $secuenciador . " - tn: " . $tn . "<br/>";				
			$response_api 	= $this->getReservationEvents( $token, $tn, $secuenciador );
			$this->setSecuenciador($secuenciador);			
			echo "<hr/>Respuesta API: <br/><pre>";
			var_dump($response_api);
			echo "</pre>";			
		} catch (RequestException $e) {
			$this->setSecuenciador($secuenciador);	
			echo "<hr/>Respuesta API: <br/><pre>";
			var_dump(array());
			echo "</pre>";			
			echo "<hr/>Exception : <br/><pre>";			
			echo $e->getMessage();
			echo "</pre>";
		}			
	}
	
	/*
		--------------------------------------------
						Respuestas
		--------------------------------------------
		
		-- Posible 1.. -----------------------------
		
		object(stdClass)#599 (7) {
		  ["ReservationReference"]=>
		  string(23) "000055015150MMP3IC0E501"
		  ["ReservationId"]=>
		  int(1)
		  ["LockerId"]=>
		  int(116)
		  ["ParcelStateId"]=>
		  int(3)
		  ["PickupCode"]=>
		  NULL
		  ["Events"]=>
		  array(2) {
			[0]=>
			object(stdClass)#601 (4) {
			  ["Id"]=>
			  int(1594063607)
			  ["TypeId"]=>
			  int(2)
			  ["TypeName"]=>
			  string(20) "ReservationConfirmed"
			  ["TimeStamp"]=>
			  int(1594595681)
			}
			[1]=>
			object(stdClass)#630 (4) {
			  ["Id"]=>
			  int(1594063608)
			  ["TypeId"]=>
			  int(3)
			  ["TypeName"]=>
			  string(20) "ReservationDeposited"
			  ["TimeStamp"]=>
			  int(1594595691)
			}
		  }
		  ["TransactionReference"]=>
		  int(83)
		}

		-- Posible 2.. -----------------------------
		
		object(stdClass)#599 (7) {
		  ["ReservationReference"]=>
		  string(23) "000055015150MMP3IC0E501"
		  ["ReservationId"]=>
		  int(1)
		  ["LockerId"]=>
		  int(116)
		  ["ParcelStateId"]=>
		  int(3)
		  ["PickupCode"]=>
		  NULL
		  ["Events"]=>
		  array(3) {
			[0]=>
			object(stdClass)#601 (4) {
			  ["Id"]=>
			  int(1594063607)
			  ["TypeId"]=>
			  int(2)
			  ["TypeName"]=>
			  string(20) "ReservationConfirmed"
			  ["TimeStamp"]=>
			  int(1594595681)
			}
			[1]=>
			object(stdClass)#630 (4) {
			  ["Id"]=>
			  int(1594063608)
			  ["TypeId"]=>
			  int(3)
			  ["TypeName"]=>
			  string(20) "ReservationDeposited"
			  ["TimeStamp"]=>
			  int(1594595691)
			}
			[2]=>
			object(stdClass)#614 (4) {
			  ["Id"]=>
			  int(1594063609)
			  ["TypeId"]=>
			  int(4)
			  ["TypeName"]=>
			  string(20) "ReservationCollected"
			  ["TimeStamp"]=>
			  int(1594595701)
			}			
		  }
		  ["TransactionReference"]=>
		  int(85)
		}

		{
            "Id": 55112570,
            "TypeId": 19,
            "TypeName": "ReservationDepositTimerExpired",
            "TimeStamp": 1594683259
        }
	*/
}