<?php

namespace App\Http\Controllers;
use App\User;
use App\CustomLogger;
use App\WebService;
use App\Parametros;
use Illuminate\Http\Request;
use GuzzleHttp\Client;
use Guzzle\Common\Event;
use GuzzleHttp\Psr7;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use JWTAuth;
use Session;
use Exception;
use App\comunes; // add - kb-114
use App\Mail\ErrorMail;
use Illuminate\Support\Facades\Cache;

class WSController extends Controller
{
	//Plataforma Centralizado
	const PLATAFORMA_CENTRALIZADO = "Web";
	
	//Aplicacion Centralizado
	CONST APLICACION_CENTRALIZADO = "WCP";

	//tiempo permanencia en CACHE
    const MINUTOS_ACTIVO = 60;
    
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {		
        $this->middleware('auth');
		
    }	
	/*
	 * Utilización de Librería GuzzleHttp 
	 * Actualmente utilizamos todo por POST
	 */
	public static function clientMetodGet ($url){
	
		$token = JWTAuth::fromUser(Auth::user());
	
		//return file_get_contents($url);  
		$client = new \GuzzleHttp\Client();
										
		try {
			$response = $client->request('GET', $url, 
										['headers' => [
											'Content-Type' => 'application/json',											
											'authorization' => $token
										]]);
			// WSController::clientMetodAuditar( $url, "clientMetodGet"); // add line - kb-114
		} catch (RequestException $e) {
			
			$msg = (String)$e->getResponse()->getStatusCode() ;
			if (!isset($url)) $url = "";
			$msg = "Estado: ERR metodo clientMetodGet url: " . $url . " \n" .  GuzzleHttp\Psr7\str($e->getRequest()) . " \n";
			$msg = str_replace("'","",$msg);
			$msg = str_replace('"',"",$msg);
			
			$subj = "clientMetodGet";
			$msglog = "Estado: ERR metodo clientMetodGet url: ";
						
			//mando mails 
			CustomLogger::logError(77, $msglog);
			CustomLogger::logErrorWs(1, $url . "  Datos de entrada: " . json_encode($url) . " Datos de salida: " . json_encode($msg));
			//\Mail::to(EnviosController::ERROR_MAIL)->send(new ErrorMail(Auth::user()->name, $msg, $subj));
			
		}
		$body = $response->getBody();
		return  $body;
	}
	/*
	 * Obtener token 
	 */
	public function getToken($url, $datos){
		$jsonDatos = json_encode($datos);	
		$client = new \GuzzleHttp\Client();
		
		try {
			$response = $client->request(   'POST', 
											 $url , 
											['body' => $jsonDatos,
											 'headers' => [
												'Content-Type' => 'application/json',
												'Content-Length' => strlen($jsonDatos),										
											]]
										);
			} catch (RequestException $e) {


				$subj = "getToken";
				
				if ($e->hasResponse()) {
					
					//No autorizado o error de datos
					if($e->getResponse()->getStatusCode() == 400 || $e->getResponse()->getStatusCode() == 401){

						return  json_encode(array("cod" => 2, "msg" => (String)$e->getResponse()->getStatusCode() . ' - ' . (String)$e->getResponse()->getReasonPhrase() ));
						
					}
					
					$msg = (String)$e->getResponse()->getStatusCode()  . ' - ' . (String)$e->getResponse()->getReasonPhrase();
					
								
				}else{
					
					$msg = 	"No se pudo establecer comunicacion con el servidor";
					
				}
				
				// $email = ParametroController::getParametro('MAIL_ERROR');	
				// $email_CC = ParametroController::getParametro('MAIL_ERROR_CC');	

				
				//envia mails 
				CustomLogger::logError(78, $msg);
				//\Mail::to($email )->cc($email_CC)->send(new ErrorMail(Auth::user(), $msg, $subj));
				
				
				//auditing
				$usu_id = Auth::id();
				$objCom = new comunesController();
				$objCom->auditar("",$usu_id, "getToken 2","WSController\\getToken",'{"user_id":"'.$usu_id.'"," error": "'. $subj.'" ,"msg":"'.$msg.'"}');
				
				
				return  json_encode(array("cod" => 1, "msg" => $msg  ));
				//return redirect('/')->with('warning', 'Se ha producido un error, por favor vuelva a intentar en unos minutos.');
				
			}

			$token =  $response->getHeaders()["authorization"][0];
			
			Session::put('ws-token', $token);

			return json_encode(array("cod" => 0, "msg" => "Ok" , "token" =>  $token));
	}
	public static function setToken($token){
		Session::put('ws-token', $token);
	}
	/*
	 * Utilización de Librería GuzzleHttp 
	 * Invoca servicios 
	 */
	public static function clientMetodPost($url, $datos, $request = null){
		$token = Session::get('ws-token');
		if (!isset($token)) {
			return json_encode(array("cod" => 1, "msg" => "Problemas de comunicación"));
		}
	
		$user = Auth::user();
		if (!Session::has('timeout_ws')) {
			$timeout = ParametroController::getParametro('TimeOut_WS');

			if ($timeout === null) {
				$timeout = config('app.time_timeout.timeout');
			}

			Session::put('timeout_ws', $timeout);
		} else {
			$timeout = Session::get('timeout_ws');
		}
		$jsonDatos = json_encode($datos);
		$client = new \GuzzleHttp\Client();
		
		// analiza la que el token no expire en los proximos 30 min., si es asi lo regenera.	
		$tks = explode('.', $token);

		list($headb64, $bodyb64, $cryptob64) = $tks;
		$body = json_decode(base64_decode($bodyb64));

		//WEB_TOKEN_REFRESH_TIEMPO_MINIMO
		$tiempo_token = ParametroController::getParametro('WEB_TOKEN_REFRESH_TIEMPO_MINIMO');
		
		$tiempo_token_seg = $tiempo_token * 60 ;

		// Si faltan X min. regenera el token	
		$expira = $body->exp - $tiempo_token_seg - time();

		if( $expira <= 0 ){				
	
			//intentamos obtener otro token
			$json_token = self::refreshToken();
			
			$data_token = json_decode( $json_token );
				
			if( is_array($data_token) && ($data_token['cod'] == 0) ){
				$token = Session::get('ws-token', $token);
			}else{
				return $json_token;
			}	
		}
		//dd(1);
		try {

			$response = $client->request(
				'POST',
				$url,
				[
					'body' => $jsonDatos,
					'headers' => [
						'Content-Type' => 'application/json',
						'Content-Length' => strlen($jsonDatos),
						'authorization' => $token
					],
					'timeout' => $timeout
				]
			);
		//dd(2);

			// WSController::clientMetodAuditar($url, "clientMetodPost", $datos);
			// if ($response->getStatusCode() != 200){
			// 	// dd($response);
			// }
			$body = $response->getBody()->getContents();

			$bodyJson = json_decode($body);
	
			return $body;
	
		} catch (RequestException $e) {
			// dd($e);
			//return $e->getMessage();
			$subj = "WCP - clientMetodPost";
			if (!isset($url)) $url = "";
			$msg_header = "Estado: ERR metodo clientMetodPost \n url: " . $url . " \n";
			$msg_header = str_replace("'", "", $msg_header);
			$msg_header = str_replace('"', "", $msg_header);
	
			if ($e->hasResponse()) {
				$resp = json_decode($e->getResponse()->getBody(true)->getContents());
				$mensaje_detalle = isset($resp->msg) && $resp->msg != '' ? $resp->msg : '';
	
				$msg = (string)$e->getResponse()->getStatusCode() . ' - ' . (string)$e->getResponse()->getReasonPhrase() . ' - ' . $mensaje_detalle;
	
				// No autorizado o error de datos
				if ($e->getResponse()->getStatusCode() == 400 || $e->getResponse()->getStatusCode() == 401) {
					$elmensaje = $mensaje_detalle;
					$tokenexpirado = "0";
					if (strpos(strtoupper($elmensaje), 'THE TOKEN HAS EXPIRED') !== false) {
						$tokenexpirado = "1";
					}
					
					
					CustomLogger::logErrorWs(2, $url . "  Datos de entrada: " . $jsonDatos . " Datos de salida: " . json_encode($resp));

					return json_encode(array("cod" => 2, "msg" => $elmensaje, "TOKENEXPIRED" => $tokenexpirado));
				}
			} else {
				$msg = " Problemas de comunicación con WS ";
				CustomLogger::logErrorWs(4, 'Timeout. '. $url . "  Datos de entrada: " . $jsonDatos);
			}
	
			// Auditoría
			$resp = $e->hasResponse() ? json_decode($e->getResponse()->getBody(true)->getContents()) : 'sin response';
			CustomLogger::logErrorWs(3, $url . "  Datos de entrada: " . $jsonDatos . " Datos de salida: " . json_encode($resp));
			$objCom = new comunesController();
			$objCom->auditar($request, $user->id, "clientMetodPost 2", "WSController\\clientMetodPost", '{"user_id":"' . $user->id . '"," error":"' . $subj . '","msg":"' . $msg . '"}');
			return json_encode(array("cod" => 1, "msg" => $msg));
		}
	}
	/*
	 * Refesh token 
	 */
	public static function refreshToken($sendToken=false){
	
		if($sendToken == false){
			$token = Session::get('ws-token');
		}else{
			$token = $sendToken;
		}
		$client = new \GuzzleHttp\Client();
		$url = self::getWS('refreshTokenJWT');
		$msg_header = "Estado: ERR metodo refreshToken \n";
	  
		try {
		
			$response = $client->request(   'POST', 
											 $url , 
											['body' => '',
											 'headers' => [
												'Content-Type' => 'application/json',
												'Content-Length' => '',
												'authorization' => $token
											]]
										);

		} catch (RequestException $e) {
					
			$subj = "WCP - refreshToken";				
			if ($e->hasResponse()) {
				
				//No autorizado o error de datos
				if($e->getResponse()->getStatusCode() == 400 || $e->getResponse()->getStatusCode() == 401 ){
					
					return  json_encode(array("cod" => 2, "msg" => (String)$e->getResponse()->getStatusCode() . ' - ' . (String)$e->getResponse()->getReasonPhrase() ));
										
				}else{
					
					$msg =  $e->getResponse()->getStatusCode() . " - " . $e->getResponse()->getReasonPhrase();										
				}
				
			}else{
				$msg = "No se pudo establecer comunicacion con el servidor";				
			}
			

			// $email = ParametroController::getParametro('MAIL_ERROR');	
			// $email_CC = ParametroController::getParametro('MAIL_ERROR_CC');	

			$user = Auth::user();
				
			//envia mails 
			CustomLogger::logError(80, $msg);
			//\Mail::to($email )->cc($email_CC)->send(new ErrorMail(Auth::user(), $msg_header . $msg, $subj));
			
			//auditing
			$usu_id = Auth::id();
			$objCom = new comunesController();
			$objCom->auditar("",$usu_id, "refreshToken 1","WSController\\refreshToken",'{"user_id":"'.$usu_id.'"," error": "'. $subj.'" ,"msg":"'.$msg.'"}');
			
			return  json_encode(array("cod" => 1, "msg" => $msg ));
		
		}							
	
		$token  = $response->getHeaders()["authorization"][0];

		Session::put('ws-token', $token);
		
		return  json_encode(array("cod" => 0, "msg" => "", "token" => $token ));
	}
	/*
	 * Utilización de Librería GuzzleHttp 
	 * Invoca generacion de usuario
	 */
	public static function addUser($datos){
		$datos["plat"] = self::PLATAFORMA_CENTRALIZADO;
		$datos["app"] =  self::APLICACION_CENTRALIZADO;
		$jsonDatos = json_encode($datos);
		$client = new \GuzzleHttp\Client();
		$url = self::getWS('addUser');
		try {
			$response = $client->request(   'POST', 
											 $url , 
											['body' => $jsonDatos,
											 'headers' => [
												'Content-Type' => 'application/json',
											]]
										);							
		} catch (RequestException $e) {
			$subj = "WCP - Registrar nuevo usuario";
			$msg_header = "Estado: ERR metodo addUser \n";
			if ($e->hasResponse() ) {
				$msg = (String)$e->getResponse()->getStatusCode() . ' - ' . (String)$e->getResponse()->getReasonPhrase();
			}else	{
					$msg = " Problemas de comunicacion con WS ";
					}
					// $email = ParametroController::getParametro('MAIL_ERROR');	
					// $email_CC = ParametroController::getParametro('MAIL_ERROR_CC');	
					$usuario = new \stdClass();
					$usuario->mail = $datos["mail"];			
					//envia mails 
					$objCom = new comunesController();
					$msg = $objCom->treatStr($msg);
					CustomLogger::logError(81, $msg);
					//\Mail::to( $email )->cc($email_CC)->send(new ErrorMail($usuario, $msg_header . $msg, $subj));
					$objCom->auditar("",0, "login","WSController\\addUser",'{"email":"' . $usuario->mail . '"," error": "' . $subj . '" ,"msg":"' . $msg . '"}');
					return  json_encode(array("cod" => 1, "msg" => "Error al intentar procesar la solicitud, intente nuevamente en unos instantes." ));
		}
		$body  = $response->getBody()->getContents();
		return  $body;
	}
	/*
	 * Utilización de Librería GuzzleHttp 
	 * Invoca activacion de usuario
	 */
	public static function activeUser($url, $datos){
		$datos["plat"] = self::PLATAFORMA_CENTRALIZADO;
		$datos["app"] =  self::APLICACION_CENTRALIZADO;
		$jsonDatos = json_encode($datos);
		$client = new \GuzzleHttp\Client();
		$huboerror = false;
		try {
			$response = $client->request(   'POST', 
											 $url , 
											['body' => $jsonDatos,
											 'headers' => [
												'Content-Type' => 'application/json',
											]]
										);							
		} catch (RequestException $e) {
			$huboerror = true;
			$subj = "WCP - Activar usuario";
			$msg_header = "Estado: ERR metodo activeUser \n";
			if ($e->hasResponse() ) {
				$msg = (String)$e->getResponse()->getStatusCode() . ' - ' . (String)$e->getResponse()->getReasonPhrase();
			}else	{
					$msg = " Problemas de comunicacion con WS ";
					}			
					// $email = ParametroController::getParametro('MAIL_ERROR');	
					// $email_CC = ParametroController::getParametro('MAIL_ERROR_CC');	
					$usuario = new \stdClass();
					$usuario->mail = $datos["remember_token"];
					//envia mails 
					$objCom = new comunesController();
					$msg = $objCom->treatStr($msg);
					CustomLogger::logError(82, $msg);
					//\Mail::to( $email )->cc($email_CC)->send(new ErrorMail($usuario, $msg_header . $msg, $subj));
					//auditing
					$objCom->auditar("",0, "login","WSController\\activeUser",'{"remember_token":"' . $usuario->mail . '"," error": "' . $subj . '" ,"msg":"' . $msg . '"}');
					$salida = array();
					$salida["resultado"] = json_encode(array("cod" => 1, "msg" => $msg ));
					$salida["token"] = "";
					return $salida;
		}
		
		$token = "";
		$res_head = $response->getHeaders();
		if ( ($huboerror == false) && (isset($res_head)) && (isset($res_head["authorization"])) && (isset($res_head["authorization"][0])) ){
				$token = $response->getHeaders()["authorization"][0];
				//TOMAMOS EL TOKEN DE USER_ACTIVATIONS Y OBTENEMOS EL ID DE USUARIO PARA SETEAR firsttime=1
				$userActs = DB::table('user_activations')->where('token', '=', $datos["remember_token"])->get();
				if (COUNT($userActs) == 0){										
					$objCom = new comunesController();
					//auditing
					$msg = "No se pudo actualizar la columna firsttime ya que no se encontro el token de WUA " . $datos["remember_token"];
					$objCom->auditar("",0, "login","WSController\\activeUser",'{"remember_token":"' . $datos["remember_token"] . '"," error": "' . $msg . '" ,"msg":"' . $msg . '"}');
					
				} else 	{
							$user_id = $userActs[0]->user_id;
							$usuario = User::find($user_id);
							$usuario->firsttime = 1;
							$usuario->save();
						}
				
				
		}
		$salida = array();
		$salida["resultado"] = $response->getBody()->getContents();
		$salida["token"] = $token;
		return $salida;
	}
	/*
	 * Utilización de Librería GuzzleHttp 
	 * Invoca login de usuario
	 */
	public function login( $datos){
		$datos["plat"] = self::PLATAFORMA_CENTRALIZADO;
		$datos["app"] =  self::APLICACION_CENTRALIZADO;
		$jsonDatos = json_encode($datos);
		$client = new \GuzzleHttp\Client();
		$url = self::getWS('authUser');
		$msg = "Error al iniciar sesion, por favor intentelo en unos instantes.";
		$cod = "1";

		try {
			$response = $client->request('POST',$url, 
										['body' => $jsonDatos,
											 'headers' => [
											 'Content-Type' => 'application/json',
										 ]]
										);
			
			if ($response->getStatusCode() == 200){
				$cod = "0"; 
				$msg = "OK";
				$token =  $response->getHeaders()["authorization"][0];
				self::setToken($token);
			}
		} catch (RequestException $e) {
			$subj = "WCP - login";
			$msg_header = "Estado: ERR metodo authUser \n";
			$cod = "2";
			$msgErr = "";
		

		if ($e->hasResponse()) {
		
				if($e->getResponse()->getStatusCode() != 401){
					$msgErr = (String)$e->getResponse()->getStatusCode() . ' - ' . (String)$e->getResponse()->getReasonPhrase();
					$cod = "2";
				} else {
						//ERROR 401 ES ERROR DE NEGOCIO PARA NOSOTROS
						$res = json_decode($e->getResponse()->getBody()->getContents());
						$msg = $res->msg;
						$cod = "1";
				}
			}
			//SI ES CUALQUIER TIPO DE ERROR MENOS EL 401, LO ENVIO POR EMAIL, ALGO PASO.
			if ($cod == "2"){
				//$msg2 = "Problemas de comunicacion con WS / Login de usuario ";
				$msg2 = $msgErr;
				// $email = ParametroController::getParametro('MAIL_ERROR');	
				// $email_CC = ParametroController::getParametro('MAIL_ERROR_CC');
				$usuario = new \stdClass();
				$usuario->mail = $datos["mail"];
				$objCom = new comunesController();
				$msg2 = $objCom->treatStr($msg2);
				//	envia mails 
				CustomLogger::logError(83, $subj);
				//\Mail::to( $email )->cc($email_CC)->send(new ErrorMail($usuario, $msg_header . $msg2, $subj));
				//auditing
				$objCom->auditar("",0, "login","WSController\\login",'{"email":"' . $usuario->mail . '"," error": "'. $subj.'" ,"msg":"'.$msg2.'"}');
			}
		}
		$resul = new \stdClass();
		$resul->cod = $cod;
		$resul->msg = $msg;
		return $resul;
	}
	/*
	 * Utilización de Librería GuzzleHttp 
	 * Invoca disableUser de usuario
	 */
	public function disableUser($datos){
		$datos["plat"] = self::PLATAFORMA_CENTRALIZADO;
		$datos["app"] =  self::APLICACION_CENTRALIZADO;
		$jsonDatos = json_encode($datos);
		$client = new \GuzzleHttp\Client();
		$url = self::getWS('disableUser');
		$msgErr = "Error al procesar la solicitud del usuario, intente nuevamente.";
		$msg = "";
		$cod = "1";
		$token = "";
		try {
			$response = $client->request('POST',$url, 
										['body' => $jsonDatos,
											 'headers' => [
											 'Content-Type' => 'application/json',
										 ]]
										);
			$res = json_decode($response->getBody()->getContents());
			if (isset($res->cod)){
				$cod = $res->cod;
				$msg = $res->msg;
				if (isset($res->entity)){
					$entidad = $res->entity;				
					$token = $entidad->remember_token;
				}
			} else {
					$msg = $msgErr . "-";
					$cod = "1";
			}
		} catch (RequestException $e) {
			$subj = "WCP - olvido contrasena ";
			$msg_header = "Estado: ERR metodo disableUser \n";
			$msg2 = "Problemas de comunicacion con WS / olvido de password ";
			if ($e->hasResponse()) {
				$msg2 = (String)$e->getResponse()->getStatusCode() . ' - ' . (String)$e->getResponse()->getReasonPhrase();
			}
			// $email = ParametroController::getParametro('MAIL_ERROR');	
			// $email_CC = ParametroController::getParametro('MAIL_ERROR_CC');
			$usuario = new \stdClass();
			$usuario->mail = $datos["mail"];
			//	envia mails 
			$objCom = new comunesController();
			$msg2 = $objCom->treatStr($msg2);
			CustomLogger::logError(84, $subj);
			//\Mail::to( $email )->cc($email_CC)->send(new ErrorMail($usuario, $msg_header . $msg2, $subj));
			//auditing
			$objCom->auditar("",0, "login","WSController\\disableUser",'{"email":"' . $usuario->mail . '"," error": "'. $subj.'" ,"msg":"'.$msg2.'"}');			
			$msg = $msgErr . "_";
		}
		$resul = new \stdClass();
		$resul->cod = $cod;
		$resul->msg = $msg;
		$resul->token = $token;
		return $resul;
	}
	/*
	 * Utilización de Librería GuzzleHttp 
	 * Invoca changePassByTkn de usuario
	 */
	public function changePassByTkn($datos){
		$datos["plat"] = self::PLATAFORMA_CENTRALIZADO;
		$datos["app"] =  self::APLICACION_CENTRALIZADO;
		$jsonDatos = json_encode($datos);
		$client = new \GuzzleHttp\Client();
		$url = self::getWS('changePassByTkn');
		$msgErr = "Error al procesar la solicitud del usuario, intente nuevamente.";
		$msg = "";
		$cod = "1";
		$token = "";
		try {
			$response = $client->request('POST',$url, 
										['body' => $jsonDatos,
											 'headers' => [
											 'Content-Type' => 'application/json',
										 ]]
										);
			$res = json_decode($response->getBody()->getContents());
			if (isset($res->cod)){
				$cod = $res->cod;
				$msg = $res->msg;
				if (isset($res->entity)){
					$entidad = $res->entity;				
					$token = $entidad->remember_token;
				}
			} else {
					$msg = $msgErr . "-";
					$cod = "1";
			}
		} catch (RequestException $e) {
			$subj = "WCP - cambio contrasena ";
			$msg_header = "Estado: ERR metodo changePassByTkn \n";
			$msg2 = "Problemas de comunicacion con WS / olvido de password ";
			if ($e->hasResponse()) {
				$msg2 = (String)$e->getResponse()->getStatusCode() . ' - ' . (String)$e->getResponse()->getReasonPhrase();
			}
			// $email = ParametroController::getParametro('MAIL_ERROR');	
			// $email_CC = ParametroController::getParametro('MAIL_ERROR_CC');
			$usuario = new \stdClass();
			$usuario->mail = $datos["mail"];
			//	envia mails 
			$objCom = new comunesController();
			$msg2 = $objCom->treatStr($msg2);
			CustomLogger::logError(85, $subj);			
			//\Mail::to( $email )->cc($email_CC)->send(new ErrorMail($usuario, $msg_header . $msg2, $subj));
			//auditing
			$objCom->auditar("",0, "login","WSController\\changePassByTkn",'{"email":"' . $usuario->mail . '"," error": "'. $subj.'" ,"msg":"'.$msg2.'"}');			
			$msg = $msgErr . "_";
		}
		$resul = new \stdClass();
		$resul->cod = $cod;
		$resul->msg = $msg;
		$resul->token = $token;
		return $resul;
	}
	public function clientMetod($url, $datos, $tipo){
		if ($tipo == "GET"){
				$cadena = "";
				$ampersend = "";
				$conta = 0;
				foreach($datos as $clave => $valor) {
					$ampersend = ($conta==0)?"?":"&";
					$cadena .= $ampersend . $clave . "=" . $valor;
					$conta++;
				}
				$url = $url . $cadena;
				return WSController::clientMetodGet($url);
				
		} else {	
			
				return WSController::clientMetodPost($url,$datos);
				
		}
	}
    public static function getWS($id){
        if( Cache::tags('ws')->get($id) !== NULL ){
			
            return  Cache::tags('ws')->get($id);
        
        }else{
			
			$ws = WebService::orderBy('created_at', 'asc')->get();

            $minutes = self::MINUTOS_ACTIVO;
			
			$datoSinCache = '';
			foreach ($ws as $webService){
				
				if($webService['ID'] == $id){
					$datoSinCache = $webService['VALOR'];
				}
	
				Cache::tags('ws')->put( $webService['ID'], $webService['VALOR'], $minutes);
				
			}
			return $datoSinCache;	
		
            //return  Cache::tags('ws')->get($id);

        }            
    }
	public function destroy(Request $request){
			DB::table('WEB_SERVICES')->where('id', '=', $request->id)->delete();
			$objCom = new comunesController();
			$objCom->auditar($request,Auth::user()->id, "deleted","WSController\\destroy",'{"accion":"DELETE","ID":"' . $request->id . '"}');
			return redirect('admin/ws')->with('message', 'WS borrado.');;
	}
	
	/*
	 * 2018-02-02 - sp2
	 */
	public function getCUIT ($cuitRepresentada, $idPersona){
		//$token = JWTAuth::fromUser(Auth::user());
		$token = Session::get('ws-token');
		//$token = self::refreshToken();
		$datos["cuitRepresentada"] 	= $cuitRepresentada;
		$datos["idPersona"] 		= $idPersona;
		$jsonDatos 					= json_encode($datos);
		$client 					= new \GuzzleHttp\Client();
		$my_url 					= "http://10.1.10.18:8180/IntegradorWC/rest/validaciones/validaCuit";
		//$my_url 					= self::getWS('validaciones_validaCuit'); /* PANTALEO AGREGA  validaciones_validaCuit */ 
		$msg						= "";

		try {
			$response = $client->request( 'POST', $my_url , ['body' => $jsonDatos, 'headers' => [ 'Content-Type' => 'application/json', 'authorization' => $token ]]);
			$res = json_decode($response->getBody()->getContents());
		} catch (RequestException $e) { 
			if ($e->hasResponse()) {				
				//No autorizado o error de datos
				if($e->getResponse()->getStatusCode() == 400 || $e->getResponse()->getStatusCode() == 401 ){
					return  json_encode(array("cod" => 2, "msg" => (String)$e->getResponse()->getStatusCode() . ' - ' . (String)$e->getResponse()->getReasonPhrase() ));										
				}else{
					$msg =  $e->getResponse()->getStatusCode() . " - " . $e->getResponse()->getReasonPhrase();										
				}
			}else{
				$msg = "No se pudo establecer comunicacion con el servidor";				
			}
			return json_encode(array("cod"=>0,"msg"=>$msg));
		}
		return  $res;
	}
	
	// add fn - kb-114
	public static function clientMetodAuditar( $url, $msg, $datos = "" ) {
		
		$auditar = WSController::clientMetodAuditarOK( $url );
		
		if ( $auditar->isOK ) {
			$request	= null;
			$objCom 	= new comunesController();	
			$now 		= \DateTime::createFromFormat('U.u', microtime(true));
			$dateCall 	= $now->format("Y-m-d H:i:s.u");
			$usu_id 	= Auth::user() ? Auth::user()->id : 999;
			$msg		= $msg . WSController::getJsonDatosLike( $auditar->urls, $datos );
			$objCom->auditar($request,$usu_id, "clientMetodAuditar","WSController\\clientMetodAuditar",'{"user_id":"'.$usu_id.'"," error": "" ,"msg":"'. $url . ' - ' . $dateCall . ' - ' . $msg.'"}');
		}

	}
	

	// add fn - kb-114	
	public static function getJsonDatosLike( $urls, $datos ) 
	{
		for( $i = 0; $i < count ((is_array($urls) || $urls instanceof Countable) ? $urls : []); $i++ ) {
			if ( $urls[$i] == "IntegradorWC/rest/envios/confirmarEnvios" ) {			
				$nroOferta 		= ( isset( $datos[ "nroOferta" ] ) ) ? $datos[ "nroOferta" ] : "No exist key nroOferta";
				$nroOrdenPedido = ( isset( $datos[ "nroOrdenPedido" ] ) ) ? $datos[ "nroOrdenPedido" ] : "No exist key nroOrdenPedido";
				$nroCliente 	= ( isset( $datos[ "nroCliente" ] ) ) ? $datos[ "nroCliente" ] : "No exist key nroCliente";
					
				return "- nroOferta: " . $nroOferta . " - nroOrdenPedido: " . $nroOrdenPedido . " - nroCliente: " . $nroCliente;
			}
		}
		
		return "";
	}

	// add fn - kb-114	
	public static function clientMetodAuditarOK( $url ) {

		$return = new \stdclass();
		$auditarUrl	= ParametroController::getParametro('AUDITAR_LLAMADA_INTEGRADOR_URL');	 		
		
		$return->isOK = false;
		$return->urls = "";
		
		if ( $auditarUrl == "TODAS" ) {
			$return->urls = "TODAS";
			$return->isOK = true;
			return $return;
		}

		if ( $auditarUrl != "" ) {

			$urls = explode("|", $auditarUrl);
			$return->urls = $urls;
			for( $i = 0; $i < count($urls); $i++ ) {

				$ok = strpos($url, $urls[$i]);
				if ( $ok !== false ) {
					$return->isOK = true;
					return $return;
				}
			}
		}
		
		
		return $return;
		
		/*
			Vacio no audita, distinto de vacio audita, si dice "TODAS" audito todas las llamadas, 
			sino, especificar la/s url/s sin el http, ni ip y puerto, en caso de especificar mas 
			de una separarlas por |, tener en cuenta que soporta hasta 512 caracteres. Ejemplos:
			
			- IntegradorWC/rest/cliente/validarCliente
			- gestorUCent/rest/users/validUserPass
			- IntegradorWC/rest/cliente/validarCliente|gestorUCent/rest/users/validUserPass
			
			Para obtener las mismas ver en la base tabla WEB_WEB_SERVICES columna valor.
			
			SQL que aplique en desarrollo (anduvo OK!)

			INSERT INTO WEB_GEN_PARAMETROS
				SELECT 
					'AUDITAR_LLAMADA_INTEGRADOR_URL' as ID,
					'Auditar llamadas al integrador, si valor es TODAS graba todas las llamadas, si vacio no graba nada y si se especifica un/varios paths solo graba los que se indiquen, si es mas de uno separados por |, va sin http,ip ni puerto.Ver tabla WEB_WEB_SERVICES' as DESCRIPCION,
					'gestorUCent/rest/users/authUser' as VALOR,
					NULL as updated_at, 
					GETDATE() as created_at
		*/	

		
	}
}
