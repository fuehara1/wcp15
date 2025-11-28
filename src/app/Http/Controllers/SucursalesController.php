<?php
namespace App\Http\Controllers;

use App\CustomLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use App\Http\Controllers\WSController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Mail\ErrorMail;
use App\comunes;
use App\Parametros;
use Session;

/*
* @fechadesde             2018-05-20
* @version 1.0.5
* @modifications
* GCar - 1.0.2 - 2018-05-20 - Se agrega el campo codigo tomando el id en el metodo localidades
* GCar - 1.0.3 - 2018-12-06 - Se agrega el validador de CP segun provincia. validaCPByProv
* SPantaleo - 1.0.4 - 2019-02-07 - Se separan Sucursales y Lockers 
* SPantaleo - 1.0.5 - 2019-03-27 - Se agregan datos de sucursal en tabla temporal
*
*/

class SucursalesController extends Controller
{
	
	//tiempo permanencia en CACHE
    const MINUTOS_ACTIVO = 60;

    const REINTENTOS = 1;

    public function __construct()
    {
        $this->huboerrorWS = false;	
        $this->middleware('guest');
    }
	
	/*
	* deprecated
	*/
    static public function getProvincias(){
        
		$sucursalesController = new SucursalesController();
		return $sucursalesController->provincias(); 
      // return $this->provincias();
        
    }
    
    
    public static function getProvinciaById( $idProvincia = 1){
        $provincias = self::getProvincias();

        foreach($provincias as $provincia){	
                if($provincia['codigo'] == $idProvincia ){
                    return $provincia;
                } 
        }
    }
	
	public static function getLocalidadById( $provincia , $idLocalidad ){
              
		//var_dump($provincia);
		//var_dump($idLocalidad);		
			  
		$localidades = self::localidades( $provincia );
       	//var_dump($localidades);
		
        foreach($localidades as $localidad){
			
                if($localidad['codigo'] == $idLocalidad ){
					
                    return $localidad;
                } 
        }
		
    }
	
	
	public static function getSucursalById( $provincia, $localidad , $tipo , $idSucursal ){
              
        $sucursales = self::sucursales( $provincia, $localidad , $tipo, false, true );
		
        foreach($sucursales["sucursales"] as $sucursal){

                if($sucursal['codigoSucursal'] == $idSucursal ){

                    return $sucursal;
                } 
        }
		
    }
	
	
	public static function getSucursalByCodPlanta( $provincia, $localidad , $tipo , $codPlanta ){
              
        $sucursales = self::sucursales( $provincia, $localidad , $tipo, false, true );
		
        foreach($sucursales["sucursales"] as $sucursal){

                if($sucursal['codPlanta'] == $codPlanta ){

                    return $sucursal;
                } 
        }
		
    }
	
	
	
	
	public function getError(){
		return $this->huboerrorWS;
	}
	public function setError($perr){
		$this->huboerrorWS = $perr;
	}
	//Llama a provincias sin permisos de token
	public function provinciasDB(){
		if( (Cache::tags('provincias')->get('provincia') !== null ) ){
			return  Cache::tags('provincias')->get('provincia');
        }  else	{
					$minutes = self::MINUTOS_ACTIVO;
					//GCar si falla el WS o esta vacio lo sacamos de la base
					$provincias = null;
					$resultado = array();
					$datos = DB::select("exec [Dbo].[WEB_ZONAS_GET] @psalida = 'PROVINCIAS' ");
					
					for ($i=0;$i<COUNT($datos);$i++){
							$resultado[$i] = array("codigo"=>$datos[$i]->PRO_CODIGO,"nombre"=>$datos[$i]->PRO_NOMBRE);
					}
					$provincias = $resultado;
					//Cache::tags('provincias')->put('provincia', $provincias, $minutes);
					return $provincias;
				}
	}
	//Llama a provincias sin permisos de token
	public function localidadesDB($provincia){
		if ( ( Cache::tags('localidades')->get($provincia) !== null ) ){
            

			return  Cache::tags('localidades')->get($provincia);
        }  else	{
					$minutes = self::MINUTOS_ACTIVO;
					
					//GCar si falla el WS o esta vacio lo sacamos de la base
					$localidades = null;
					$resultado = array();
					$datos = DB::select("exec [Dbo].[WEB_ZONAS_GET] 'LOCALIDADES', @pPRO_CODIGO = '" . $provincia . "'");
					
					for ($i=0;$i<COUNT($datos);$i++){
							$resultado[$i] = array("codigo"=>$datos[$i]->LOC_CODIGO,"nombre"=>$datos[$i]->LOC_NOMBRE, "cp" =>"");
					}
					$localidades = $resultado;
					//Cache::tags('localidades')->put($provincia, $localidades, $minutes); //SOLO HAGO EL PUT CUANDO DEVUELVE LOCALIDADES CON COD=0 SIN ERROR, SINO GUARDA EN CACHE ALGO INCORRECTO PARA TODOS LOS USUARIOS.
					return $localidades;
				}
	}
	public function sucursalesDB($provincia, $tipo, $loc_id = "")
	{
		$res = array();
		//GCar si falla el WS o esta vacio lo sacamos de la base
		$resultado = array();
		$resdatos = DB::select("exec [Dbo].[WEB_ZONAS_GET] @psalida = 'SUCURSALES', @pSUC_TIPO = '" . $tipo . "', @pPRO_CODIGO = '" . $provincia . "' ");
		//dd($resdatos);
		for ($i = 0; $i < COUNT($resdatos); $i++) {
			$resultado[$i] = array(
				"tipoSucursal"		=> $resdatos[$i]->SUC_TIPO,
				"codigoSucursal"	=> $resdatos[$i]->SUC_CODIGO,
				"nombreProvincia"	=> $resdatos[$i]->PRO_NOMBRE,
				"codPlanta"			=> $resdatos[$i]->SUC_CODIGO_PLANTA,
				"codProvincia"		=> $resdatos[$i]->PRO_CODIGO,
				"descripcion"		=> $resdatos[$i]->SUC_NOMBRE,
				"cp"				=> $resdatos[$i]->SUC_CP,
				"HABILITADA"		=> $resdatos[$i]->HABILITADA
			);
		}
		$res["sucursales"] = $resultado;
		//Cache::tags('sucursales' . $tipo )->put($provincia, $res, $minutes);
		return $res;
	}

	public function sucursalesDB_backUp($provincia, $tipo, $loc_id = "")
	{
		if ((Cache::tags('sucursales' . $tipo)->get($provincia) !== null)) {
			return  Cache::tags('sucursales' . $tipo)->get($provincia);
		} else {
			$minutes = self::MINUTOS_ACTIVO;
			$res = array();
			//GCar si falla el WS o esta vacio lo sacamos de la base
			$resultado = array();
			$resdatos = DB::select("exec [Dbo].[WEB_ZONAS_GET] @psalida = 'SUCURSALES', @pSUC_TIPO = '" . $tipo . "', @pPRO_CODIGO = '" . $provincia . "' ");
			for ($i = 0; $i < COUNT($resdatos); $i++) {
				$resultado[$i] = array(
					"tipoSucursal"		=> $resdatos[$i]->SUC_TIPO,
					"codigoSucursal"	=> $resdatos[$i]->SUC_CODIGO,
					"nombreProvincia"	=> $resdatos[$i]->PRO_NOMBRE,
					"codPlanta"			=> $resdatos[$i]->SUC_CODIGO_PLANTA,
					"codProvincia"		=> $resdatos[$i]->PRO_CODIGO,
					"descripcion"		=> $resdatos[$i]->SUC_NOMBRE,
					"cp"				=> $resdatos[$i]->SUC_CP
				);
			}
			$res["sucursales"] = $resultado;
			//Cache::tags('sucursales' . $tipo )->put($provincia, $res, $minutes);
			return $res;
		}
	}


	public function provincias($forzarllenado = false)
	{
		$usu_id = Auth::id();

		//dd($forzarllenado, Session::get('provinciasJsonSession'));
		
		if( (Cache::tags('provincias')->get('provincia') !== null ) && ($forzarllenado == false) ){
			return  Cache::tags('provincias')->get('provincia');
        }  else	{
				//////////////////////////////////////////////////
				// Obtengo URL Provincias
				//$url = WSController::getWS('consultarProvincias');
				//$clienteWS = new WSController();
				//$json = $clienteWS->clientMetod($url, array(), 'POST');
				//$provinciasJson = json_decode($json, true);
				//////////////////////////////////////////////////
				
				/////////////////////////////////////
        		$provinciasJson = [];
				
				if( Session::get('provinciasJsonSession') ){
					//Session::put('provinciasJsonSession', $provinciasJson);
					$provinciasJson = Session::get('provinciasJsonSession');
				}
				else {
					$url = WSController::getWS('consultarProvincias');
					$clienteWS = new WSController();
					$json = $clienteWS->clientMetod($url, array(), 'POST');
					$provinciasJson = json_decode($json, true);
					Session::put('provinciasJsonSession', $provinciasJson);
				}

				//////////////////////////////////////
				
				if ( (isset($provinciasJson["cod"])) && ($provinciasJson["cod"] == "0") ){
					if ( (isset($provinciasJson["entity"])) && (gettype($provinciasJson["entity"]) == "string") )
					$res = json_decode($provinciasJson["entity"], true);
					else if ( (isset($provinciasJson["entity"])) && (gettype($provinciasJson["entity"]) != "string") )
					$res = $provinciasJson["entity"];	
					else
					$res = ["Provincias"=>[ "lista" => array()]];

					if ((!isset($res["Provincias"])) || ($res["Provincias"] == null) || ($res["Provincias"] == ""))
						$provincias = array();
					else
						$provincias = $res["Provincias"]['lista'];
				
					$minutes = self::MINUTOS_ACTIVO;
					
					if (COUNT($provincias) == 0){
						
						//GCar si falla el WS o esta vacio lo sacamos de la base
						$provincias = null;
						$resultado = array();
						$datos = DB::select("exec [Dbo].[WEB_ZONAS_GET] @psalida = 'PROVINCIAS' ");
						
						for ($i=0;$i<COUNT($datos);$i++){
								$resultado[$i] = array("codigo"=>$datos[$i]->PRO_CODIGO,"nombre"=>$datos[$i]->PRO_NOMBRE);
						}
						$provincias = $resultado;
						
					}
					
					Cache::tags('provincias')->put('provincia', $provincias, $minutes);
					
					return  $provincias;
				
				} else 	{
							//SI NO ES UN ERROR DE NEGOCIO LO QUE ESTA SUCEDIENDO
							if ( (!isset($provinciasJson["cod"])) || ($provinciasJson["cod"] != "1") ){
								//SI EL TOKEN NO EXPIRO ENTONCES MANDAMOS MAIL CON EL ERROR YA QUE NO ES UN ERROR DE TOKEN EXPIRADO
								if ( (!isset($provinciasJson["TOKENEXPIRED"])) || ($provinciasJson["TOKENEXPIRED"] == "0") ){
									$provinciasJson = array();	
									// $msg = "Estado: ERR metodo provincias \n"  ;
									// $subj = "provincias";
									// $email = ParametroController::getParametro('MAIL_ERROR');	
									// $email_CC = ParametroController::getParametro('MAIL_ERROR_CC');	
									//mando mails
									CustomLogger::logError(70, "Estado: ERR metodo provincias" . $provinciasJson["TOKENEXPIRED"]);							
									// \Mail::to($email )->cc($email_CC)->send(new ErrorMail(Auth::user(), $msg, $subj)); //por un tiempo estará comentado
									$this->setError(true);
									
									// $objCom = new comunesController();
									// $objCom->auditar("",$usu_id, "created","SucursalController\\provincias",'{"msg":"Error en metodo provincias, no se pudo completar la accion"}');
									
								}
							}
							
							//GCar si falla el WS o esta vacio lo sacamos de la base
							$resultado = array();
							$datos = DB::select("exec [Dbo].[WEB_ZONAS_GET] @psalida = 'PROVINCIAS' ");
							for ($i=0;$i<COUNT($datos);$i++){
								$resultado[$i] = array("codigo"=>$datos[$i]->PRO_CODIGO,"nombre"=>$datos[$i]->PRO_NOMBRE);
							}
							$provinciasJson = $resultado;							
						}
				return $provinciasJson;
        }
    }
	
    public static function localidades($provincia = ' ', $forzarllenado = false){
		$usu_id = Auth::id();

		if ( ( Cache::tags('localidades')->get($provincia) !== null ) && ($forzarllenado == false) ){
            	
			return  Cache::tags('localidades')->get($provincia);
        }else{		
				// Obtengo URL Localidades
				$urlLocalidades = WSController::getWS('consultarLocalidades');			
				$url = $urlLocalidades.'?paramProv='.$provincia;
				//$url = $urlLocalidades;
				$clienteWS = new WSController();
				$datos = ["paramProv"=>$provincia];

				/**********************************************************/
				// for ($i = 0; $i < self::REINTENTOS; $i++) {
					$json = $clienteWS->clientMetod($url, [], 'POST');
					$localidadJson = json_decode($json, true);
					
					if (isset($localidadJson["cod"]) && $localidadJson['cod'] != 0) {
						sleep(1);
					} else {
						// break;
					}
				// }
				/**********************************************************/
				
				//var_dump($datos); die();
				if ( (isset($localidadJson["cod"])) && ($localidadJson["cod"] == "0") ){
					if ( (isset($localidadJson["entity"])) && (gettype($localidadJson["entity"]) == "string") )
					$res = json_decode($localidadJson["entity"], true);
					else if ( (isset($localidadJson["entity"])) && (gettype($localidadJson["entity"]) != "string") )
					$res = $localidadJson["entity"];	
					else
					$res = ["Localidades"=>[ "lista" => array()]];
				
					if ((!isset($res["Localidades"])) || ($res["Localidades"] == null) || ($res["Localidades"] == ""))
					$localidades = $localidadJson;
						else
					$localidades = $res["Localidades"]['lista'];
					$minutes = self::MINUTOS_ACTIVO;
					
					//if (1==1){
					/*	
					if (COUNT($localidades) == 0){
						
						//GCar si falla el WS o esta vacio lo sacamos de la base
						$localidades = null;
						$resultado = array();
						$datos = DB::select("exec [Dbo].[WEB_ZONAS_GET] 'LOCALIDADES', @pPRO_CODIGO = '" . $provincia . "'");
						
						for ($i=0;$i<COUNT($datos);$i++){
								$resultado[$i] = array("codigo"=>$datos[$i]->LOC_CODIGO,"nombre"=>$datos[$i]->LOC_NOMBRE, "cp" =>"");
						}
						$localidades = $resultado;
						
					}
					*/
					//var_dump($localidades); die();
					for ($x=0;$x<COUNT($localidades);$x++){
						if (isset($localidades[$x]["id"]))
						$localidades[$x]["codigo"] = $localidades[$x]["id"];
					}
					Cache::tags('localidades')->put($provincia, $localidades, $minutes); //SOLO HAGO EL PUT CUANDO DEVUELVE LOCALIDADES CON COD=0 SIN ERROR, SINO GUARDA EN CACHE ALGO INCORRECTO PARA TODOS LOS USUARIOS.
				} else 	{
							$localidades = $localidadJson;
							
							//SI NO ES UN ERROR DE NEGOCIO LO QUE ESTA SUCEDIENDO
							if ( (!isset($localidadJson["cod"])) || ($localidadJson["cod"] != "1") ){
								//SI EL TOKEN NO EXPIRO ENTONCES MANDAMOS MAIL CON EL ERROR YA QUE NO ES UN ERROR DE TOKEN EXPIRADO
								if ( (!isset($localidadJson["TOKENEXPIRED"])) || ($localidadJson["TOKENEXPIRED"] == "0") ){
									// $msg = "Estado: ERR metodo localidades \n"  ;
									// $subj = "localidades";
									// $email = ParametroController::getParametro('MAIL_ERROR');	
									// $email_CC = ParametroController::getParametro('MAIL_ERROR_CC');	
									$msgLog = "Estado: ERR metodo localidades";
									
									//mando mails 	
									CustomLogger::logError(71, $msgLog);						
									//\Mail::to($email )->cc($email_CC)->send(new ErrorMail(Auth::user(), $msg, $subj));
									//self::setError(true);
									// $objCom = new comunesController();
									// $objCom->auditar("",$usu_id, "created","SucursalController\\localidades",'{"msg":"Error en metodo localidades, no se pudo completar la accion"}');
									
								}
							}
							
							//GCar si falla el WS o esta vacio lo sacamos de la base
							$localidades = null;
							/*
							DEPRECADO YA NO SE INSERTAN LOCALIDADES EN LA DB
							$resultado = array();
							$datos = DB::select("exec [Dbo].[WEB_ZONAS_GET] 'LOCALIDADES', @pPRO_CODIGO = '" . $provincia . "'");
							
							for ($i=0;$i<COUNT($datos);$i++){
									$resultado[$i] = array("codigo"=>$datos[$i]->LOC_CODIGO,"nombre"=>$datos[$i]->LOC_NOMBRE, "cp" =>"");
							}
							$localidades = $resultado;
							*/
					
						}
				return  $localidades;
        }
    }
	public function tratarSucs($res){
		if (isset($res["sucursales"])){
			$arrsucus = array();
			$arrsalida = array();
			$conta = 0;
			$tmpres = $res["sucursales"];
			for ($i=0;$i<COUNT($tmpres);$i++){
				
				if (!isset($arrsucus[$tmpres[$i]["tipoSucursal"] . "-" . $tmpres[$i]["codProvincia"] . "-" . $tmpres[$i]["codPlanta"]])){
					$arrsucus[$tmpres[$i]["tipoSucursal"] . "-" . $tmpres[$i]["codProvincia"] . "-" . $tmpres[$i]["codPlanta"]] = "1";
					$arrsalida[$conta] = $tmpres[$i];
					$conta++;
				}
				
			}
			$res["sucursales"] = $arrsalida;
		}
		return $res;
	}
	/*
	 * Obtiene sucursales	
	 * @tipo: I (imposicion),  E (entrega)
	 * @$sucTipo: 'SL' Locker
	 *
	 */
    public static function sucursales($provincia = ' ', $localidad = ' ', $tipo,  $forzado = false, $todas = false){
		$usu_id = Auth::id();	
		
		$objCom = new comunesController();
		$usuarioPadre = $objCom->devolverPadre();
		$nroCliente = $usuarioPadre->extradata->nroCliente;
		
        //Ahora el webservice de sucursales no filtra por localidad, solamente por provincia.
        $res = array();
		// Obtengo URL Sucursales
		$urlSucursales = WSController::getWS('consultarSucursales');
		$url = $urlSucursales; //.'?codProvincia='.$provincia.'&tipoSucursal='.$localidad;
		$datos = [
			"codProvincia" => $provincia, 
			"tipoSucursal" => $tipo, 
			"cliente" => $nroCliente
		];	

		$clienteWS = new WSController();

		$json = $clienteWS->clientMetod($url, $datos, 'POST');
		$sucursalJson = json_decode($json, true);

		if ( (isset($sucursalJson["cod"])) && ($sucursalJson["cod"] == "0") ){
			
			if ( (isset($sucursalJson["entity"])) && (gettype($sucursalJson["entity"]) == "string") ){
				$res = json_decode($sucursalJson["entity"], true);
				
				if (COUNT($res["sucursales"]) == 0){
					$msgLog = "Estado: ERR metodo sucursales, no trajo sucursales";
						
					//mando mails 					
					CustomLogger::logError(100, $msgLog);
					
				}

				return $res;
				
			} else if ( (isset($sucursalJson["entity"])) && (gettype($sucursalJson["entity"]) != "string") ){
				$res = $sucursalJson["entity"];	

				if (COUNT($res["sucursales"]) == 0){
					//GCar si falla el WS o esta vacio lo sacamos de la base	
					// $res["sucursales"] =  SucursalesController::cargoArraySucursales($tipo, $provincia);
					$msgLog = "Estado: ERR metodo sucursales, no trajo sucursales";
						
					//mando mails 					
					CustomLogger::logError(99, $msgLog);
				}
				
				return  $res;
				
			}else{
				$msgLog = "Estado: ERR metodo sucursales, no trajo sucursales (sin entity)";
						
				//mando mails 					
				CustomLogger::logError(101, $msgLog);
				$res = $sucursalJson;

				return  $res;	
			}	
		} else 	{			
				//SI NO ES UN ERROR DE NEGOCIO LO QUE ESTA SUCEDIENDO
				if ( (!isset($sucursalJson["cod"])) || ($sucursalJson["cod"] != "1") ){
					//SI EL TOKEN NO EXPIRO ENTONCES MANDAMOS MAIL CON EL ERROR YA QUE NO ES UN ERROR DE TOKEN EXPIRADO
					if ( (!isset($sucursalJson["TOKENEXPIRED"])) || ($sucursalJson["TOKENEXPIRED"] == "0") ){
						$msgLog = "Estado: ERR metodo sucursales ";
						
						//mando mails 					
						CustomLogger::logError(72, $msgLog);			
						//\Mail::to($email )->cc($email_CC)->send(new ErrorMail(Auth::user(), $msg, $subj));
						//self::setError(true);
						
						// $objCom->auditar("",$usu_id, "created","SucursalController\\sucursales",'{"msg":"Error en metodo sucursales, no se pudo completar la accion"}');
						
					}
				}
		}
		return $res;          
    }
	/*
	 * Obtiene sucursales sin usuario	
	 * @tipo: I (imposicion),  E (entrega)
	 * @$sucTipo: 'SL' Locker
	 * Jroclaw 16/11/20
	 */
    public static function sucursales2($provincia = ' ', $localidad = ' ', $tipo = 'I',  $forzado = false, $todas = false){

		if ( ( Cache::tags('sucursales' . $tipo )->get($provincia) !== null ) && ($forzado == false) ){
		
				return  Cache::tags('sucursales' . $tipo )->get($provincia);        
        }else{			
			$minutes = self::MINUTOS_ACTIVO;
			//GCar si falla el WS o esta vacio lo sacamos de la base							
			$res["sucursales"] =  SucursalesController::cargoArraySucursales($tipo, $provincia); 
			if(!$todas)
				$res = SucursalesController::sucursalNoLocker($res);

			Cache::forget('sucursales' . $tipo);
			Cache::tags('sucursales' . $tipo )->put($provincia, $res, $minutes);
			return $res;
        }            
    }
	/*
	 * Solo Sucursales, no lockers
     * @author spantaleo	
     * @version 1.0.4	 
	 */
	public static function sucursalNoLocker($sucursales){
		
		$sucursalNoLocker = array();
		if(isset($sucursales["sucursales"]))
			foreach($sucursales["sucursales"] as $suc){
				if($suc['tipoSucursalLocker'] != 'SL'){
					$sucursalNoLocker["sucursales"][] = $suc;
				}
			}
				
		return $sucursalNoLocker;	
	}
	
	
	public static function cargoArraySucursales($tipo, $provincia){
		
		$resultado = array();
		$tipo_sucursal_incluida = array('NG', 'SA', 'SF', 'SL', 'SB', 'SN');
		
		if(isset($provincia)){
			$resdatos = DB::select("exec [Dbo].[WEB_ZONAS_GET] @psalida = 'SUCURSALES', @pSUC_TIPO = '" . $tipo . "', @pPRO_CODIGO = '" . $provincia . "' ");

			for ($i=0;$i<COUNT($resdatos);$i++){
				if(isset($resdatos[$i]->TIPO_SUCURSAL_LOCKER) && in_array($resdatos[$i]->TIPO_SUCURSAL_LOCKER , $tipo_sucursal_incluida)){
					$resultado[$i] = array(
						"tipoSucursal"		 =>$resdatos[$i]->SUC_TIPO,
						"codigoSucursal"	 =>$resdatos[$i]->SUC_CODIGO,
						"nombreProvincia"	 =>$resdatos[$i]->PRO_NOMBRE,
						"codPlanta"			 =>$resdatos[$i]->SUC_CODIGO_PLANTA,
						"codProvincia"		 =>$resdatos[$i]->PRO_CODIGO,
						"descripcion"		 =>$resdatos[$i]->SUC_NOMBRE,
						"tipoSucursalLocker" =>isset($resdatos[$i]->TIPO_SUCURSAL_LOCKER) ? $resdatos[$i]->TIPO_SUCURSAL_LOCKER : '',								
						"domicilio"			 =>isset($resdatos[$i]->DOMICILIO)?$resdatos[$i]->DOMICILIO:'',
						"localidad"			 =>isset($resdatos[$i]->LOCALIDAD)?$resdatos[$i]->LOCALIDAD:'',
						"altoMax" 			 =>isset($resdatos[$i]->ALTO_MAX)?$resdatos[$i]->ALTO_MAX:'',
						"anchoMax" 			 =>isset($resdatos[$i]->ANCHO_MAX)?$resdatos[$i]->ANCHO_MAX:'',
						"largoMax" 			 =>isset($resdatos[$i]->LARGO_MAX)?$resdatos[$i]->LARGO_MAX:'',
						"horario" 			 =>isset($resdatos[$i]->HORARIO)?$resdatos[$i]->HORARIO:'',
						"latitud"			 =>isset($resdatos[$i]->LATITUD)?$resdatos[$i]->LATITUD:'',
						"longitud" 			 =>isset($resdatos[$i]->LONGITUD)?$resdatos[$i]->LONGITUD:'',
						"CP" 			 =>isset($resdatos[$i]->SUC_CP)?$resdatos[$i]->SUC_CP:''
					//	"descripcion" 		 =>isset($resdatos[$i]->DESCRIPCION)?$resdatos[$i]->DESCRIPCION:''
					);
				}
			}
		}
		return  $resultado;
	}

	public static function sucursalesPlantaPorProvincia($arrayProvincias, $nroCliente, $forzado = false)
	{
		$usu_id = Auth::id();

		//Ahora el webservice de sucursales no filtra por localidad, solamente por provincia.
		$res_cache = Cache::tags('sucursalesplanta')->get('plantas');
    
		//if(1==2){
		if (($res_cache != null) && ($forzado == false)) {
			return $res_cache;
		} else {
			$tipos_impos = array();
			$tipos_impos[0] = "I";
			$tipos_impos[1] = "E";
			$sucus = array();
			$provincias = $arrayProvincias; //OBTENGO LAS PROVINCIAS DEL WEBSERVICE

			$huboerrores = 0;
			//asigno el valor de session, para ver si debo obtener datos al webservice
			$session = session("suc_entran");


			if ($session == null || $session == false || is_null($session)) { //si es nula o vacia entro a obtener las sucursales
				for ($j = 0; $j < COUNT($tipos_impos); $j++) {
					for ($i = 0; $i < COUNT($provincias); $i++) {
						// Obtengo URL Sucursales
						$urlSucursales = WSController::getWS('consultarSucursales');
						$url = $urlSucursales;
						$datos = ["codProvincia" => $provincias[$i]["codigo"], "tipoSucursal" => $tipos_impos[$j], "cliente" => $nroCliente];
						//dd($url, $datos);
						$clienteWS = new WSController();
						
						/**********************************************************/
						// for ($k = 0; $k < self::REINTENTOS; $k++) {
							$json = $clienteWS->clientMetod($url, $datos, 'POST');
							$sucursalJson = json_decode($json, true);
							if (isset($sucursalJson["cod"]) && $sucursalJson['cod'] != 0) {
								sleep(1);
							} else {
								// break;
							}
						// }
						/**********************************************************/

						if ((isset($sucursalJson["cod"])) && ($sucursalJson["cod"] == "0")) {
							if ((isset($sucursalJson["entity"])) && (gettype($sucursalJson["entity"]) == "string")) {
								$res = json_decode($sucursalJson["entity"], true);
							} else if ((isset($sucursalJson["entity"])) && (gettype($sucursalJson["entity"]) != "string")) {
								$res = $sucursalJson["entity"];
							} else {
								$res = $sucursalJson;
							}
						} else {

							//SI HUBO ERRORES NO GUARDO EN CACHE NADA.
							$huboerrores = 1;
							$res = $sucursalJson;

							//SI NO ES UN ERROR DE NEGOCIO LO QUE ESTA SUCEDIENDO
							if ((!isset($sucursalJson["cod"])) || ($sucursalJson["cod"] != "1")) {
								//SI EL TOKEN NO EXPIRO ENTONCES MANDAMOS MAIL CON EL ERROR YA QUE NO ES UN ERROR DE TOKEN EXPIRADO
								if ((!isset($sucursalJson["TOKENEXPIRED"])) || ($sucursalJson["TOKENEXPIRED"] == "0")) {
									$huboerrores = 2;
								}
							}
						}



						if ((isset($res["sucursales"])) && (COUNT($res["sucursales"]) > 0)) {
							$res_sucus = $res["sucursales"];

							for ($x = 0; $x < COUNT($res_sucus); $x++) {
								$objeto = new \stdClass();
								$objeto->tipoSucursal = $res_sucus[$x]["tipoSucursal"];
								$objeto->codigoSucursal = $res_sucus[$x]["codigoSucursal"];
								$objeto->codPlanta = $res_sucus[$x]["codPlanta"];
								$objeto->codProvincia = $res_sucus[$x]["codProvincia"];

								// 1.0.5
								$objeto->tipoSucursalLocker = isset($res_sucus[$x]["tipoSucursalLocker"]) ? $res_sucus[$x]["tipoSucursalLocker"] : '';
								$objeto->domicilio = isset($res_sucus[$x]["domicilio"]) ? $res_sucus[$x]["domicilio"] : '';
								$objeto->localidad = isset($res_sucus[$x]["localidad"]) ? $res_sucus[$x]["localidad"] : '';
								$objeto->altoMax = isset($res_sucus[$x]["altoMax"]) ? $res_sucus[$x]["altoMax"] : '';
								$objeto->anchoMax = isset($res_sucus[$x]["anchoMax"]) ? $res_sucus[$x]["anchoMax"] : '';
								$objeto->largoMax = isset($res_sucus[$x]["largoMax"]) ? $res_sucus[$x]["largoMax"] : '';
								$objeto->horario = isset($res_sucus[$x]["horario"]) ? $res_sucus[$x]["horario"] : '';
								$objeto->latitud = isset($res_sucus[$x]["latitud"]) ? $res_sucus[$x]["latitud"] : '';
								$objeto->longitud = isset($res_sucus[$x]["longitud"]) ? $res_sucus[$x]["longitud"] : '';
								$objeto->descripcion = isset($res_sucus[$x]["descripcion"]) ? $res_sucus[$x]["descripcion"] : '';

								$sucus[$res_sucus[$x]["codigoSucursal"] . "_" . $tipos_impos[$j]] = $objeto;
							}
						} else {
							//GCar si falla el WS o esta vacio lo sacamos de la base
							$resultado = array();
							$resdatos = DB::select("exec [Dbo].[WEB_ZONAS_GET] @psalida = 'SUCURSALES', @pSUC_TIPO = '" . $tipos_impos[$j] . "', @pPRO_CODIGO = '" . $provincias[$i]["codigo"] . "' ");
							for ($x = 0; $x < COUNT($resdatos); $x++) {
								$objeto = new \stdClass();
								$objeto->tipoSucursal = $resdatos[$x]->SUC_TIPO;
								$objeto->codigoSucursal = $resdatos[$x]->SUC_CODIGO;
								$objeto->codPlanta = $resdatos[$x]->SUC_CODIGO_PLANTA;
								$objeto->codProvincia = $resdatos[$x]->PRO_CODIGO;

								// 1.0.5
								$objeto->tipoSucursalLocker = isset($resdatos[$x]->TIPO_SUCURSAL_LOCKER) ? $resdatos[$x]->TIPO_SUCURSAL_LOCKER : '';
								//$objeto->domicilio = isset($resdatos[$x]->DOMICILIO)?resdatos[$x]->DOMICILIO:'';
								$objeto->localidad = isset($resdatos[$x]->LOCALIDAD) ? $resdatos[$x]->LOCALIDAD : '';
								$objeto->altoMax = isset($resdatos[$x]->ALTO_MAX) ? $resdatos[$x]->ALTO_MAX : '';
								$objeto->anchoMax = isset($resdatos[$x]->ANCHO_MAX) ? $resdatos[$x]->ANCHO_MAX : '';
								$objeto->largoMax = isset($resdatos[$x]->LARGO_MAX) ? $resdatos[$x]->LARGO_MAX : '';
								$objeto->horario = isset($resdatos[$x]->HORARIO) ? $resdatos[$x]->HORARIO : '';
								$objeto->latitud = isset($resdatos[$x]->LATITUD) ? $resdatos[$x]->LATITUD : '';
								$objeto->longitud = isset($resdatos[$x]->LONGITUD) ? $resdatos[$x]->LONGITUD : '';
								$objeto->descripcion = isset($resdatos[$x]->descripcion) ? $resdatos[$x]->descripcion : '';

								$sucus[$resdatos[$x]->SUC_CODIGO . "_" . $tipos_impos[$j]] = $objeto;
							}
						}
					}
				}



				if ($huboerrores == 0) {
					//SOLO GUARDO EN CACHE CUANDO NO HUBO ERRORES EN NINGUNA PROVINCIA
					$minutes = self::MINUTOS_ACTIVO;
					Cache::tags('sucursalesplanta')->put('plantas', $sucus, $minutes);
				}
				if ($huboerrores == 2) {

					// $msg = "Estado: ERR metodo sucursalesplanta \n";
					// $subj = "sucursalesplanta";
					// $email = ParametroController::getParametro('MAIL_ERROR');
					// $email_CC = ParametroController::getParametro('MAIL_ERROR_CC');
					$msgLog = "Estado: ERR metodo sucursalesplanta";
					//mando mails 	
					CustomLogger::logError(73, $msgLog);							
					//\Mail::to($email)->cc($email_CC)->send(new ErrorMail(Auth::user(), $msg, $subj));
					//self::setError(true);

					//$objCom->auditar("", $usu_id, "created", "SucursalController\\sucursalesplanta", '{"msg":"Error en metodo sucursalesplanta, no se pudo completar la accion"}');
				}
				//$sucusSession = session(["suc_entran" => $sucus]);
				Cache::put('suc_entran', $sucus, 60);
				$sucusSession = $sucus;

				return $sucus; //retorno $sucus, porque al iniciar sesion e ir a nuevo envio, no toma las sucursales y da error
			} else { // si no es nula o vacia la variable session, retorno el valor $sucusSession
				$sucusSession = $session;
				return $sucusSession;
			}
		}
	}

	
	
	/*
	 * Obtiene sucursales por indice de NIS
	 * @tipo: I (imposicion),  E (entrega)
	 */
	public static function sucursalesplanta($forzado = false)
	{
		$usu_id = Auth::id();

		$objCom = new comunesController();
		$usuarioPadre = $objCom->devolverPadre();
		$nroCliente = $usuarioPadre->extradata->nroCliente;

		//Ahora el webservice de sucursales no filtra por localidad, solamente por provincia.
		$res_cache = Cache::tags('sucursalesplanta')->get('plantas');
    
		//if(1==2){
		if (($res_cache != null) && ($forzado == false)) {
			return $res_cache;
		} else {
			$tipos_impos = array();
			$tipos_impos[0] = "I";
			$tipos_impos[1] = "E";
			$sucus = array();
			$obj = new SucursalesController();
			$provincias = $obj->provincias(); //OBTENGO LAS PROVINCIAS DEL WEBSERVICE
			$huboerrores = 0;
			//asigno el valor de session, para ver si debo obtener datos al webservice
			$session = session("suc_entran");


			if ($session == null || $session == false || is_null($session)) { //si es nula o vacia entro a obtener las sucursales
				for ($j = 0; $j < COUNT($tipos_impos); $j++) {
					for ($i = 0; $i < COUNT($provincias); $i++) {


						// Obtengo URL Sucursales
						$urlSucursales = WSController::getWS('consultarSucursales');
						$url = $urlSucursales;
						$datos = ["codProvincia" => $provincias[$i]["codigo"], "tipoSucursal" => $tipos_impos[$j], "cliente" => $nroCliente];
						// dd($datos);
						$clienteWS = new WSController();
						
						/**********************************************************/
						// for ($k = 0; $k < self::REINTENTOS; $k++) {
							$json = $clienteWS->clientMetod($url, $datos, 'POST');
							$sucursalJson = json_decode($json, true);
							
							if (isset($sucursalJson["cod"]) && $sucursalJson['cod'] != 0) {
								sleep(1);
							} else {
								// break;
							}
						// }
						/**********************************************************/

						if ((isset($sucursalJson["cod"])) && ($sucursalJson["cod"] == "0")) {
							if ((isset($sucursalJson["entity"])) && (gettype($sucursalJson["entity"]) == "string")) {
								$res = json_decode($sucursalJson["entity"], true);
							} else if ((isset($sucursalJson["entity"])) && (gettype($sucursalJson["entity"]) != "string")) {
								$res = $sucursalJson["entity"];
							} else {
								$res = $sucursalJson;
							}
						} else {

							//SI HUBO ERRORES NO GUARDO EN CACHE NADA.
							$huboerrores = 1;
							$res = $sucursalJson;

							//SI NO ES UN ERROR DE NEGOCIO LO QUE ESTA SUCEDIENDO
							if ((!isset($sucursalJson["cod"])) || ($sucursalJson["cod"] != "1")) {
								//SI EL TOKEN NO EXPIRO ENTONCES MANDAMOS MAIL CON EL ERROR YA QUE NO ES UN ERROR DE TOKEN EXPIRADO
								if ((!isset($sucursalJson["TOKENEXPIRED"])) || ($sucursalJson["TOKENEXPIRED"] == "0")) {
									$huboerrores = 2;
								}
							}
						}



						if ((isset($res["sucursales"])) && (COUNT($res["sucursales"]) > 0)) {
							$res_sucus = $res["sucursales"];

							for ($x = 0; $x < COUNT($res_sucus); $x++) {
								$objeto = new \stdClass();
								$objeto->tipoSucursal = $res_sucus[$x]["tipoSucursal"];
								$objeto->codigoSucursal = $res_sucus[$x]["codigoSucursal"];
								$objeto->codPlanta = $res_sucus[$x]["codPlanta"];
								$objeto->codProvincia = $res_sucus[$x]["codProvincia"];

								// 1.0.5
								$objeto->tipoSucursalLocker = isset($res_sucus[$x]["tipoSucursalLocker"]) ? $res_sucus[$x]["tipoSucursalLocker"] : '';
								$objeto->domicilio = isset($res_sucus[$x]["domicilio"]) ? $res_sucus[$x]["domicilio"] : '';
								$objeto->localidad = isset($res_sucus[$x]["localidad"]) ? $res_sucus[$x]["localidad"] : '';
								$objeto->altoMax = isset($res_sucus[$x]["altoMax"]) ? $res_sucus[$x]["altoMax"] : '';
								$objeto->anchoMax = isset($res_sucus[$x]["anchoMax"]) ? $res_sucus[$x]["anchoMax"] : '';
								$objeto->largoMax = isset($res_sucus[$x]["largoMax"]) ? $res_sucus[$x]["largoMax"] : '';
								$objeto->horario = isset($res_sucus[$x]["horario"]) ? $res_sucus[$x]["horario"] : '';
								$objeto->latitud = isset($res_sucus[$x]["latitud"]) ? $res_sucus[$x]["latitud"] : '';
								$objeto->longitud = isset($res_sucus[$x]["longitud"]) ? $res_sucus[$x]["longitud"] : '';
								$objeto->descripcion = isset($res_sucus[$x]["descripcion"]) ? $res_sucus[$x]["descripcion"] : '';

								$sucus[$res_sucus[$x]["codigoSucursal"] . "_" . $tipos_impos[$j]] = $objeto;
							}
						} else {
							//GCar si falla el WS o esta vacio lo sacamos de la base
							$resultado = array();
							$resdatos = DB::select("exec [Dbo].[WEB_ZONAS_GET] @psalida = 'SUCURSALES', @pSUC_TIPO = '" . $tipos_impos[$j] . "', @pPRO_CODIGO = '" . $provincias[$i]["codigo"] . "' ");
							for ($x = 0; $x < COUNT($resdatos); $x++) {
								$objeto = new \stdClass();
								$objeto->tipoSucursal = $resdatos[$x]->SUC_TIPO;
								$objeto->codigoSucursal = $resdatos[$x]->SUC_CODIGO;
								$objeto->codPlanta = $resdatos[$x]->SUC_CODIGO_PLANTA;
								$objeto->codProvincia = $resdatos[$x]->PRO_CODIGO;

								// 1.0.5
								$objeto->tipoSucursalLocker = isset($resdatos[$x]->TIPO_SUCURSAL_LOCKER) ? $resdatos[$x]->TIPO_SUCURSAL_LOCKER : '';
								//$objeto->domicilio = isset($resdatos[$x]->DOMICILIO)?resdatos[$x]->DOMICILIO:'';
								$objeto->localidad = isset($resdatos[$x]->LOCALIDAD) ? $resdatos[$x]->LOCALIDAD : '';
								$objeto->altoMax = isset($resdatos[$x]->ALTO_MAX) ? $resdatos[$x]->ALTO_MAX : '';
								$objeto->anchoMax = isset($resdatos[$x]->ANCHO_MAX) ? $resdatos[$x]->ANCHO_MAX : '';
								$objeto->largoMax = isset($resdatos[$x]->LARGO_MAX) ? $resdatos[$x]->LARGO_MAX : '';
								$objeto->horario = isset($resdatos[$x]->HORARIO) ? $resdatos[$x]->HORARIO : '';
								$objeto->latitud = isset($resdatos[$x]->LATITUD) ? $resdatos[$x]->LATITUD : '';
								$objeto->longitud = isset($resdatos[$x]->LONGITUD) ? $resdatos[$x]->LONGITUD : '';
								$objeto->descripcion = isset($resdatos[$x]->descripcion) ? $resdatos[$x]->descripcion : '';

								$sucus[$resdatos[$x]->SUC_CODIGO . "_" . $tipos_impos[$j]] = $objeto;
							}
						}
					}
				}



				if ($huboerrores == 0) {
					//SOLO GUARDO EN CACHE CUANDO NO HUBO ERRORES EN NINGUNA PROVINCIA
					$minutes = self::MINUTOS_ACTIVO;
					Cache::tags('sucursalesplanta')->put('plantas', $sucus, $minutes);
				}
				if ($huboerrores == 2) {

					// $msg = "Estado: ERR metodo sucursalesplanta \n";
					// $subj = "sucursalesplanta";
					// $email = ParametroController::getParametro('MAIL_ERROR');
					// $email_CC = ParametroController::getParametro('MAIL_ERROR_CC');
					$msgLog = "Estado: ERR metodo sucursalesplanta";
					//mando mails 	
					CustomLogger::logError(73, $msgLog);							
					//\Mail::to($email)->cc($email_CC)->send(new ErrorMail(Auth::user(), $msg, $subj));
					//self::setError(true);

					//$objCom->auditar("", $usu_id, "created", "SucursalController\\sucursalesplanta", '{"msg":"Error en metodo sucursalesplanta, no se pudo completar la accion"}');
				}
				//$sucusSession = session(["suc_entran" => $sucus]);
				Cache::put('suc_entran', $sucus, 60);
				$sucusSession = $sucus;

				return $sucus; //retorno $sucus, porque al iniciar sesion e ir a nuevo envio, no toma las sucursales y da error
			} else { // si no es nula o vacia la variable session, retorno el valor $sucusSession
				$sucusSession = $session;
				return $sucusSession;
			}
		}
	}

	public static function coordenadasSuc($codProv, $codSuc, $tipo)
	{
		$objCom = new comunesController();
		$usuarioPadre = $objCom->devolverPadre();
		$nroCliente = $usuarioPadre->extradata->nroCliente;
		//dd($codProv, $codSuc, $tipo);
		//---------------------------------------------------------
		// Obtengo URL Sucursales
		$urlSucursales = WSController::getWS('consultarSucursales');
		$url = $urlSucursales;
		$datos = ["codProvincia" => $codProv, "tipoSucursal" => $tipo, "cliente" => $nroCliente];
		
		$clienteWS = new WSController();
		
		$huboerrores = 0;
		$suCla = array();

		/**********************************************************/
		// for ($i = 0; $i < self::REINTENTOS; $i++) {
			$json = $clienteWS->clientMetod($url, $datos, 'POST');
			$sucursalJson = json_decode($json, true);
			
			if (isset($sucursalJson["cod"]) && $sucursalJson['cod'] != 0) {
				sleep(1);
			} else {
				// break;
			}
		// }
		/**********************************************************/

		if ((isset($sucursalJson["cod"])) && ($sucursalJson["cod"] == "0")) {
			if ((isset($sucursalJson["entity"])) && (gettype($sucursalJson["entity"]) == "string")) {
				$res = json_decode($sucursalJson["entity"], true);
			} else if ((isset($sucursalJson["entity"])) && (gettype($sucursalJson["entity"]) != "string")) {
				$res = $sucursalJson["entity"];
			} else {
				$res = $sucursalJson;
			}
		} else {

			//SI HUBO ERRORES NO GUARDO EN CACHE NADA.
			$huboerrores = 1;
			$res = $sucursalJson;

			//SI NO ES UN ERROR DE NEGOCIO LO QUE ESTA SUCEDIENDO
			if ((!isset($sucursalJson["cod"])) || ($sucursalJson["cod"] != "1")) {
				//SI EL TOKEN NO EXPIRO ENTONCES MANDAMOS MAIL CON EL ERROR YA QUE NO ES UN ERROR DE TOKEN EXPIRADO
				if ((!isset($sucursalJson["TOKENEXPIRED"])) || ($sucursalJson["TOKENEXPIRED"] == "0")) {
					$huboerrores = 2;
				}
			}
		}

		if ((isset($res["sucursales"])) && (COUNT($res["sucursales"]) > 0)) {
			$res_sucus = $res["sucursales"];

			for ($x = 0; $x < COUNT($res_sucus); $x++) {
				if ($res_sucus[$x]["codigoSucursal"] == ($codSuc)) {

					
					 $objeto = new \stdClass();
					// $objeto->tipoSucursal = $res_sucus[$x]["tipoSucursal"];
					// $objeto->codigoSucursal = $res_sucus[$x]["codigoSucursal"];
					// $objeto->codPlanta = $res_sucus[$x]["codPlanta"];
					// $objeto->codProvincia = $res_sucus[$x]["codProvincia"];
					// // 1.0.5
					// $objeto->tipoSucursalLocker = isset($res_sucus[$x]["tipoSucursalLocker"]) ? $res_sucus[$x]["tipoSucursalLocker"] : '';
					 $objeto->domicilio = isset($res_sucus[$x]["domicilio"]) ? $res_sucus[$x]["domicilio"] : '';
					// $objeto->localidad = isset($res_sucus[$x]["localidad"]) ? $res_sucus[$x]["localidad"] : '';
					// $objeto->altoMax = isset($res_sucus[$x]["altoMax"]) ? $res_sucus[$x]["altoMax"] : '';
					// $objeto->anchoMax = isset($res_sucus[$x]["anchoMax"]) ? $res_sucus[$x]["anchoMax"] : '';
					// $objeto->largoMax = isset($res_sucus[$x]["largoMax"]) ? $res_sucus[$x]["largoMax"] : '';
					 $objeto->horario = isset($res_sucus[$x]["horario"]) ? $res_sucus[$x]["horario"] : '';
					// $objeto->latitud = isset($res_sucus[$x]["latitud"]) ? $res_sucus[$x]["latitud"] : '';
					// $objeto->longitud = isset($res_sucus[$x]["longitud"]) ? $res_sucus[$x]["longitud"] : '';
					 $objeto->descripcion = isset($res_sucus[$x]["descripcion"]) ? $res_sucus[$x]["descripcion"] : '';

					// $sucus[$res_sucus[$x]["codigoSucursal"] . "_" . $tipo] = $objeto;
					
					$suCla[] = array('position' => array('lat' => $res_sucus[$x]["latitud"], 'lng' => $res_sucus[$x]["longitud"]), 
									'draggable' => false,
									'datos_sucursal'=> array('domicilio'=>$objeto->domicilio, 'horario'=>$objeto->horario, 'descripcion'=>$objeto->descripcion),
									'sucursales_provincia' => $res_sucus);
								
				}
			}
		}
		//dd($sucus);
		return $suCla;
	}
	/*
	Metodo alternativo para obtener coordenadas de las sucursales
	en este caso, solo devuelve para sucursales tipo 'E'
	*/
	public static function sucursalesplantaCordenadas()
	{
		$forzado = false;
		$usu_id = Auth::id();

		$objCom = new comunesController();
		$usuarioPadre = $objCom->devolverPadre();
		$nroCliente = $usuarioPadre->extradata->nroCliente;

		//Ahora el webservice de sucursales no filtra por localidad, solamente por provincia.
		$res_cache = Cache::tags('sucursalesplanta')->get('plantas');
		//dd($res_cache);
		//if(1==2){
		if (($res_cache != null) && ($forzado == false)) {
			return $res_cache;
		} else {
			$tipos_impos = array();
			/*$tipos_impos[0] = "I";
			$tipos_impos[1] = "E";*/
			$tipos_impos[0] = "E";
			$sucus = array();
			$obj = new SucursalesController();
			$provincias = $obj->provincias(); //OBTENGO LAS PROVINCIAS DEL WEBSERVICE
			$huboerrores = 0;
			//asigno el valor de session, para ver si debo obtener datos al webservice
			$session = Cache::get('suc_entran');
			//if ($session == null || $session == false || is_null($session)) { //si es nula o vacia entro a obtener las sucursales
			if ($session == null || $session == false || is_null($session)) { //si es nula o vacia entro a obtener las sucursales
				for ($j = 0; $j < COUNT($tipos_impos); $j++) {
					for ($i = 0; $i < COUNT($provincias); $i++) {


						// Obtengo URL Sucursales
						$urlSucursales = WSController::getWS('consultarSucursales');
						$url = $urlSucursales;
						$datos = ["codProvincia" => $provincias[$i]["codigo"], "tipoSucursal" => $tipos_impos[$j], "cliente" => $nroCliente];

						$clienteWS = new WSController();

						/**********************************************************/
						// for ($i = 0; $i < self::REINTENTOS; $i++) {
							$json = $clienteWS->clientMetod($url, $datos, 'POST');
							$sucursalJson = json_decode($json, true);
							
							if (isset($sucursalJson["cod"]) && $sucursalJson['cod'] != 0) {
								sleep(1);
							} else {
								// break;
							}
						// }
						/**********************************************************/

						if ((isset($sucursalJson["cod"])) && ($sucursalJson["cod"] == "0")) {
							if ((isset($sucursalJson["entity"])) && (gettype($sucursalJson["entity"]) == "string")) {
								$res = json_decode($sucursalJson["entity"], true);
							} else if ((isset($sucursalJson["entity"])) && (gettype($sucursalJson["entity"]) != "string")) {
								$res = $sucursalJson["entity"];
							} else {
								$res = $sucursalJson;
							}
						} else {

							//SI HUBO ERRORES NO GUARDO EN CACHE NADA.
							$huboerrores = 1;
							$res = $sucursalJson;

							//SI NO ES UN ERROR DE NEGOCIO LO QUE ESTA SUCEDIENDO
							if ((!isset($sucursalJson["cod"])) || ($sucursalJson["cod"] != "1")) {
								//SI EL TOKEN NO EXPIRO ENTONCES MANDAMOS MAIL CON EL ERROR YA QUE NO ES UN ERROR DE TOKEN EXPIRADO
								if ((!isset($sucursalJson["TOKENEXPIRED"])) || ($sucursalJson["TOKENEXPIRED"] == "0")) {
									$huboerrores = 2;
								}
							}
						}



						if ((isset($res["sucursales"])) && (COUNT($res["sucursales"]) > 0)) {
							$res_sucus = $res["sucursales"];

							for ($x = 0; $x < COUNT($res_sucus); $x++) {
								$objeto = new \stdClass();
								$objeto->tipoSucursal = $res_sucus[$x]["tipoSucursal"];
								$objeto->codigoSucursal = $res_sucus[$x]["codigoSucursal"];
								$objeto->codPlanta = $res_sucus[$x]["codPlanta"];
								$objeto->codProvincia = $res_sucus[$x]["codProvincia"];

								// 1.0.5
								$objeto->tipoSucursalLocker = isset($res_sucus[$x]["tipoSucursalLocker"]) ? $res_sucus[$x]["tipoSucursalLocker"] : '';
								$objeto->domicilio = isset($res_sucus[$x]["domicilio"]) ? $res_sucus[$x]["domicilio"] : '';
								$objeto->localidad = isset($res_sucus[$x]["localidad"]) ? $res_sucus[$x]["localidad"] : '';
								$objeto->altoMax = isset($res_sucus[$x]["altoMax"]) ? $res_sucus[$x]["altoMax"] : '';
								$objeto->anchoMax = isset($res_sucus[$x]["anchoMax"]) ? $res_sucus[$x]["anchoMax"] : '';
								$objeto->largoMax = isset($res_sucus[$x]["largoMax"]) ? $res_sucus[$x]["largoMax"] : '';
								$objeto->horario = isset($res_sucus[$x]["horario"]) ? $res_sucus[$x]["horario"] : '';
								$objeto->latitud = isset($res_sucus[$x]["latitud"]) ? $res_sucus[$x]["latitud"] : '';
								$objeto->longitud = isset($res_sucus[$x]["longitud"]) ? $res_sucus[$x]["longitud"] : '';
								$objeto->descripcion = isset($res_sucus[$x]["descripcion"]) ? $res_sucus[$x]["descripcion"] : '';

								$sucus[$res_sucus[$x]["codigoSucursal"] . "_" . $tipos_impos[$j]] = $objeto;
							}
						} else {
							//GCar si falla el WS o esta vacio lo sacamos de la base
							$resultado = array();
							$resdatos = DB::select("exec [Dbo].[WEB_ZONAS_GET] @psalida = 'SUCURSALES', @pSUC_TIPO = '" . $tipos_impos[$j] . "', @pPRO_CODIGO = '" . $provincias[$i]["codigo"] . "' ");
							for ($x = 0; $x < COUNT($resdatos); $x++) {
								$objeto = new \stdClass();
								$objeto->tipoSucursal = $resdatos[$x]->SUC_TIPO;
								$objeto->codigoSucursal = $resdatos[$x]->SUC_CODIGO;
								$objeto->codPlanta = $resdatos[$x]->SUC_CODIGO_PLANTA;
								$objeto->codProvincia = $resdatos[$x]->PRO_CODIGO;

								// 1.0.5
								$objeto->tipoSucursalLocker = isset($resdatos[$x]->TIPO_SUCURSAL_LOCKER) ? $resdatos[$x]->TIPO_SUCURSAL_LOCKER : '';
								//$objeto->domicilio = isset($resdatos[$x]->DOMICILIO)?resdatos[$x]->DOMICILIO:'';
								$objeto->localidad = isset($resdatos[$x]->LOCALIDAD) ? $resdatos[$x]->LOCALIDAD : '';
								$objeto->altoMax = isset($resdatos[$x]->ALTO_MAX) ? $resdatos[$x]->ALTO_MAX : '';
								$objeto->anchoMax = isset($resdatos[$x]->ANCHO_MAX) ? $resdatos[$x]->ANCHO_MAX : '';
								$objeto->largoMax = isset($resdatos[$x]->LARGO_MAX) ? $resdatos[$x]->LARGO_MAX : '';
								$objeto->horario = isset($resdatos[$x]->HORARIO) ? $resdatos[$x]->HORARIO : '';
								$objeto->latitud = isset($resdatos[$x]->LATITUD) ? $resdatos[$x]->LATITUD : '';
								$objeto->longitud = isset($resdatos[$x]->LONGITUD) ? $resdatos[$x]->LONGITUD : '';
								$objeto->descripcion = isset($resdatos[$x]->descripcion) ? $resdatos[$x]->descripcion : '';

								$sucus[$resdatos[$x]->SUC_CODIGO . "_" . $tipos_impos[$j]] = $objeto;
							}
						}
					}
				}



				if ($huboerrores == 0) {
					//SOLO GUARDO EN CACHE CUANDO NO HUBO ERRORES EN NINGUNA PROVINCIA
					$minutes = self::MINUTOS_ACTIVO;
					Cache::tags('sucursalesplanta')->put('plantas', $sucus, $minutes);
				}
				if ($huboerrores == 2) {

					// $msg = "Estado: ERR metodo sucursalesplanta \n";
					// $subj = "sucursalesplanta";
					// $email = ParametroController::getParametro('MAIL_ERROR');
					// $email_CC = ParametroController::getParametro('MAIL_ERROR_CC');
					$msgLog = "Estado: ERR metodo sucursalesplanta";
					//mando mails 			
					CustomLogger::logError(74, $msgLog);				
					//\Mail::to($email)->cc($email_CC)->send(new ErrorMail(Auth::user(), $msg, $subj));
					//self::setError(true);

					//$objCom->auditar("", $usu_id, "created", "SucursalController\\sucursalesplanta", '{"msg":"Error en metodo sucursalesplanta, no se pudo completar la accion"}');
				}
				$sucusSession = session(["suc_entran" => $sucus]); //tomo los datos del webservice, para no repetir el llamado siempre.
				return $sucus; //retorno $sucus, porque al iniciar sesion e ir a nuevo envio, no toma las sucursales y da error
			} else { // si no es nula o vacia la variable session, retorno el valor $sucusSession
				$sucusSession = $session;
				return $sucusSession;
			}
		}
	}
	//---------------------------------------------------------------------------
	public function fillZonasTMP($request, $usu_id, $forzarllenado = false)
	{
		$qsql = "exec dbo.[WEB_FILL_TMP_ZONAS] @pTIPO = 'COUNT'";
		$res = DB::select($qsql);
		
		//SI HUBO ERROR ENTONCES DEBO LLENAR DE NUEVO LAS PROVINCIAS, LOCALIDADES Y SUCURSALES.
		if ( ($forzarllenado == true) || ( (isset($res[0]->ERROR)) && ($res[0]->ERROR == "1") ) ){
			
			//////////////////////////////////////////////////////////////////////////////////////////
			//LLENO LAS PROVINCIAS Y LAS LOCALIDADES DE CADA PROVINCIA
			//////////////////////////////////////////////////////////////////////////////////////////
			$cad = "";
			$cadpro = "";
			$cadpronombre = "";
			$cadloc = "";
			$cadlocnombre = "";
			$provincias = $this->provincias($forzarllenado); //OBTENGO LAS PROVINCIAS DEL WEBSERVICE
			
			if ($this->getError() == false){
			
				for ($i=0;$i<COUNT($provincias);$i++){
					$cadpro .= $provincias[$i]["codigo"] . "|";
					$cadpronombre .= $provincias[$i]["nombre"] . "|";
					/*
					$localidades = $this->localidades($provincias[$i]["codigo"],$forzarllenado);
					
					if ( ( (isset($localidades["cod"]) && $localidades["cod"] == "0") ) || (!isset($localidades["cod"])) ){
						$provincia = $provincias[$i]["codigo"];
						if (strlen($provincia) == 1) $provincia = "%" . $provincia;
						for ($j=0;$j<COUNT($localidades);$j++){
							$cadloc .= $provincia . "_" . $localidades[$j]["codigo"] . "|";
							$cadlocnombre .= $provincia . "_" . $localidades[$j]["nombre"] . "|";
						
							//$cad .= "Provincia: " . $provincias[$i]["nombre"] . " - Codigo: " . $provincias[$i]["codigo"] . " - Localidad: " . $localidades[$j]["nombre"] . " - Codigo: " . $localidades[$j]["codigo"] . "<br>\n";
						
						}
					}*/
					
					
				}
				//echo $cad; 
				if ($cadpro != "")
				$cadpro = substr($cadpro,0,strlen($cadpro)-1);
				if ($cadpro != "")
				$cadpronombre = substr($cadpronombre,0,strlen($cadpronombre)-1);
				if ($cadloc != "")
				$cadloc = substr($cadloc,0,strlen($cadloc)-1);
				if ($cadloc != "")
				$cadlocnombre = substr($cadlocnombre,0,strlen($cadlocnombre)-1);
			}
			
			//////////////////////////////////////////////////////////////////////////////////////////
			//LLENO LAS SUCURSALES////////////////////////////////////////////////////////////////////
			//////////////////////////////////////////////////////////////////////////////////////////
			$cadsuc = "";
			$cadsucnombre = "";
			$cadsuctipo = "";
			$cadsucplanta = "";

			
			$tiposucursallocker = "";
			$domicilio = "";
			$localidad = "";
			$altoMax = "";
			$anchoMax = "";
			$largoMax = "";
			$horario = "";
			$latitud = "";
			$longitud = "";
			
			
			$hsucus = SucursalesController::sucursalesplanta($forzarllenado);
			
			if ($this->getError() == false){
				
				foreach ($hsucus as $ind => $v) {
					$provincia = $hsucus[$ind]->codProvincia;
					if (strlen($provincia) == 1) $provincia = "%" . $provincia;
					$cadsuc       .= $provincia . "_" . $hsucus[$ind]->codigoSucursal . "|";
					$cadsucnombre .= $provincia . "_" . $hsucus[$ind]->descripcion . "|";
					$cadsuctipo   .= $provincia . "_" . $hsucus[$ind]->tipoSucursal . "|";
					$cadsucplanta .= $provincia . "_" . $hsucus[$ind]->codPlanta . "|";	
					
					// 1.0.5
					$tiposucursallocker .= $hsucus[$ind]->tipoSucursalLocker . "|";					
					$domicilio .= $hsucus[$ind]->domicilio . "|";	
					$localidad .= $hsucus[$ind]->localidad . "|";	
					$altoMax .= $hsucus[$ind]->altoMax . "|";	
					$anchoMax .= $hsucus[$ind]->anchoMax . "|";	
					$largoMax .= $hsucus[$ind]->largoMax . "|";	
					$horario .= $hsucus[$ind]->horario . "|";	
					$latitud .= $hsucus[$ind]->latitud . "|";	
					$longitud .= $hsucus[$ind]->longitud . "|";	

				}
							
				
				$cadsuc = substr($cadsuc,0,strlen($cadsuc)-1);
				$cadsucnombre = substr($cadsucnombre,0,strlen($cadsucnombre)-1);
				$cadsuctipo = substr($cadsuctipo,0,strlen($cadsuctipo)-1);
				$cadsucplanta = substr($cadsucplanta,0,strlen($cadsucplanta)-1);
				
				$filtro = "";
				$filtro .= " @pprovincias_cod = '" . $cadpro . "',"; //PARAMETRO PROVINCIA
				$filtro .= " @pprovincias_nombre = '" . $cadpronombre . "',"; //PARAMETRO PROVINCIA
				
				$filtro .= " @plocalidades_cod = '" . $cadloc . "',"; //PARAMETRO LOCALIDAD
				$filtro .= " @plocalidades_nombre = '" . $cadlocnombre . "',"; //PARAMETRO LOCALIDAD
				
				$filtro .= " @psucursales_cod = '" . $cadsuc . "',"; //PARAMETRO SUCURSAL
				$filtro .= " @psucursales_nombre = '" . $cadsucnombre . "',"; //PARAMETRO SUCURSAL
				$filtro .= " @psucursales_tipo = '" . $cadsuctipo . "', "; //PARAMETRO SUCURSAL
				$filtro .= " @psucursales_codplanta = '" . $cadsucplanta .  "', "; //PARAMETRO SUCURSAL
				
				// 1.0.5
				$filtro .= " @psucursales_tipoSucursalLocker = '" . $tiposucursallocker .  "', "; 
				$filtro .= " @psucursales_domicilio = '" . $domicilio .  "', "; 
				$filtro .= " @psucursales_localidad = '" . $localidad .  "', "; 
				$filtro .= " @psucursales_altoMax = '" . $altoMax .  "', "; 		
				$filtro .= " @psucursales_anchoMax = '" . $anchoMax .  "', "; 		
				$filtro .= " @psucursales_largoMax = '" . $largoMax . "', ";	
				$filtro .= " @psucursales_horario = '" . $horario . "', ";
				$filtro .= " @psucursales_latitud = '" . $latitud .  "', ";
				$filtro .= " @psucursales_longitud = '" . $longitud . "' "; 	
									
				$qsql = "exec dbo.[WEB_FILL_TMP_ZONAS] @pTIPO = 'INSERT'," . $filtro;

				$res = DB::select($qsql);
					
			}
			
			$objCom = new comunesController();
			$forzar = ($forzarllenado)?"true":"false";
			if ($this->getError() == false){
				$objCom->auditar($request,$usu_id, "created","SucursalController\\fillZonasTMP",'{"msg":"Llenamos tablas de zonas temporales por estar vacias","forzarllenado":"'.$forzar.'"}');
			} else {
				$objCom->auditar($request,$usu_id, "created","SucursalController\\fillZonasTMP",'{"msg":"Hubo un error al llenar las tablas de zonas temporales por estar vacias","forzarllenado":"'.$forzar.'"}');
			}
		}
		
		return true;
		
	}
	public function clsZonas(Request $request){
		$objSucCon = new SucursalesController();
		$usu_id = Auth::id();
		$objSucCon->fillZonasTMP($request, $usu_id, true); //LLENO LAS TEMPORALES PARA PODER USARLAS
		echo "-";
	}
	public function clsSucursales(){
		$tipos_impos = array();
		$tipos_impos[0] = "I";
		$tipos_impos[1] = "E";
		$obj = new SucursalesController();
		$provincias = $obj->provincias(true); //OBTENGO LAS PROVINCIAS DEL WEBSERVICE
			
		for($j=0;$j<COUNT($tipos_impos);$j++){
			for ($i=0;$i<COUNT($provincias);$i++){
				SucursalesController::sucursales($provincias[$i]["codigo"],' ',$tipos_impos[$j],true);
			}
		}
		echo "-";
	}
	public function clsPlantas(){
		SucursalesController::sucursalesplanta(true);
		echo "-";
	}
	public function validaCPyProvincia(Request $request){
		$pPROV = $request->prov;
		$pCP   = $request->cp;
		$res   = $this->validaCPByProv($pPROV, $pCP);
		$objCom = new comunesController();
		$msg = $objCom->treatStr($res["msg"]);
		$cod = $objCom->treatStr($res["cod"]);
		$CE = "";
		if (isset($res["CE"])){
			$CE = $res["CE"];
		}
		echo '{"error":"' . $cod . '","msg":"' . $msg . '","CE":"' . $CE . '"}';
	}
    public function validaCPByProv($pPROV, $pCP){
		$usu_id = Auth::id();
		$combinatoria = $pPROV . "-" . $pCP;
		if(Auth::user()){
			$res_cache = Cache::tags('postalcode')->get($combinatoria);
			if ($res_cache != null){
				$salida = Cache::tags('postalcode')->get($combinatoria);
				if ($res_cache == "VALID"){
					return array("cod"=>"0","msg"=>"OK","CE"=>"1");
				} else {
					return array("cod"=>"1","msg"=>"CP Invalido","CE"=>"0");
				}
			} else 	{
						$url = WSController::getWS('validaCodPostalProv');
						$clienteWS = new WSController();
						$datos = array("codProvincia"=>$pPROV, "codPostal"=>$pCP);
						$json = $clienteWS->clientMetod($url, $datos, 'POST');
						$rJson = json_decode($json, true);
						if ($rJson["entity"]["code"]=="OK"){
							$minutes = self::MINUTOS_ACTIVO;
							Cache::tags('postalcode')->put($combinatoria, "VALID", $minutes);							
							return array("cod"=>"0","msg"=>"OK","CE"=>"2");
						} else 	{
							if ( (!isset($rJson["cod"])) ){
								//SI NO ES UN ERROR DE NEGOCIO LO QUE ESTA SUCEDIENDO
								$msg = "Estado: ERR metodo validaCodPostalProv \n"  ;
								// $subj = "validaCodPostalProv";
								// $email = ParametroController::getParametro('MAIL_ERROR');	
								// $email_CC = ParametroController::getParametro('MAIL_ERROR_CC');	
								$msgLog = "Estado: ERR metodo validaCodPostalProv";
								//mando mails 			
								CustomLogger::logError(75, $msgLog);				
								//\Mail::to($email )->cc($email_CC)->send(new ErrorMail(Auth::user(), $msg, $subj));	
								// $objCom = new comunesController();
								// $objCom->auditar("",$usu_id, "created","SucursalController\\validaCPByProv",'{"msg":"Error en metodo validaCodPostalProv, no se pudo completar la accion"}');
								return array("cod"=>"1","msg"=>"Error al validar CP, vuelva a intentarlo en unos instantes.","CE"=>"0");
							} else 	{
								//$msg = "CP incorrecto.";
								if (isset($rJson["entity"]["comment"]  )){
									$msg = $rJson["entity"]["comment"];
								}
								return array("cod"=>"1","msg"=>$msg,"CE"=>"0");
							}
						}
					}
		} else 	{
					return array("cod"=>"1","msg"=>"Inicie sesion nuevamente.","CE"=>"0");
				}
    }
	
	
	/**
	 * Obtiene sucursales con locker	
	 * @tipo: I (imposicion),  E (entrega)
	 * @sucTipo: 'SL' Locker
	 *
	 */
    public function sucursalesLockers( $provincia = ' ', $localidad = ' ', $tipo = 'I' ){
		
		$usu_id = Auth::id();	
		
		$objCom = new comunesController();
		$usuarioPadre = $objCom->devolverPadreWS();
		$nroCliente = $usuarioPadre->extradata->nroCliente;
		
        $sucursalLocker = array();

		if ( ( Cache::tags('sucursalesLocker' . $tipo )->get($provincia) !== null ) ){
			
			return  Cache::tags('sucursalesLocker' . $tipo )->get($provincia);     
			
        }else{
				
			// Obtengo URL Sucursales
			$urlSucursales = WSController::getWS('consultarSucursales');
			$url = $urlSucursales; 
			
			//Ahora el webservice de sucursales no filtra por localidad, solamente por provincia.
			
			$datos = ["codProvincia" => $provincia, "tipoSucursal" => $tipo, "cliente" => $nroCliente];	

			$clienteWS = new WSController();

			/**********************************************************/
			// for ($i = 0; $i < self::REINTENTOS; $i++) {
				$json = $clienteWS->clientMetod($url, $datos, 'POST');
				$sucursalJson = json_decode($json, true);
				
				if (isset($sucursalJson["cod"]) && $sucursalJson['cod'] != 0) {
					sleep(1);
				} else {
					// break;
				}
			// }
			/**********************************************************/
			
			if(isset($sucursalJson['entity']))
				foreach($sucursalJson['entity']['sucursales'] as $suc){

					if($suc['tipoSucursalLocker'] == 'SL'){
						$sucursalLocker[] = $suc;
					}
				}

				
			if ( (isset($sucursalJson["cod"])) && ($sucursalJson["cod"] == "0") ){
				
				$minutes = self::MINUTOS_ACTIVO;

				Cache::forget('sucursalesLocker' . $tipo);
				Cache::tags('sucursalesLocker' . $tipo )->put($provincia, $sucursalLocker, $minutes);
	
			} else 	{

				//SI EL TOKEN NO EXPIRO ENTONCES MANDAMOS MAIL CON EL ERROR YA QUE NO ES UN ERROR DE TOKEN EXPIRADO
				if ( (!isset($sucursalJson["TOKENEXPIRED"])) || ($sucursalJson["TOKENEXPIRED"] == "0") ){
					// $msg = "Estado: ERR metodo sucursalesLockers \n"  ;
					// $subj = "sucursalesLockers";
					// $email = ParametroController::getParametro('MAIL_ERROR');	
					// $email_CC = ParametroController::getParametro('MAIL_ERROR_CC');	
					$msgLog = "Estado: ERR metodo sucursalesLockers";
					//mando mails 	
					CustomLogger::logError(76, $msgLog);						
					//\Mail::to($email )->cc($email_CC)->send(new ErrorMail(Auth::user(), $msg, $subj));
				
					//$objCom->auditar("",$usu_id, "created","SucursalController\\sucursalesLockers",'{"msg":"Error en metodo sucursalesLockers, no se pudo completar la accion"}');
					
				}
			}

			
			return $sucursalLocker;  
		}	
	}	
}
