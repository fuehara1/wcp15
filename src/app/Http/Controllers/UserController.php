<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Redirect;
use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\DB;
use Validator;
use Hash;
use App\User;
use Session;
use App\comunes;
use App\CustomLogger;
use App\Http\Controllers\WSController;
use App\Permissions;
use App\Roles;
use Zizaco\Entrust\EntrustFacade as Entrust;
use App\Models\Role;
use App\Domicilios;
use App\Http\Controllers\PickUPController;
use App\Parametros;
use GuzzleHttp\Client;
use Guzzle\Common\Event;
use GuzzleHttp\Psr7;
use GuzzleHttp\Exception\RequestException;
use App\Http\Controllers\Auth\RegisterController;
use DateTime;

/*
* @modifications
* GCar        - 1.0.2 - 2018-05-24-1718 - Se unificaron los campos requeridos para apellido y nombre (3 a 30)
* GCar        - 1.0.3 - 2018-05-29-1136 - Se cambio la forma de resetear el pass de un usuario en el metodo resetforgotmail.
* GCar        - 1.0.4 - 2018-06-13-1140 - Se cambio el mensaje cuando el usuario ya fue activado en resetforgotmail
* GCar        - 1.0.5 - 2018-08-16-1734 - Se agregan metodos cargaReporteUsuario y getReporteUsuario
* SPantaleo   - 1.0.6 - 2019-07-DD      - Pickup
* GCar        - 1.0.7 - 2019-07-24      - Se agregan los parametros para pickup CP_MAX_PICKUP PICKUP_OK_MSG y PICKUP_OK_MSG_DIAS_BUSCA 
*
*/

class UserController extends Controller
{
    // Inside User Controller
    public function user_switch_start( $new_user )
    {
      $new_user = User::find( $new_user );
      Session::put( 'orig_user', Auth::id() );
      Auth::login( $new_user );
      //return Redirect::back();
	  return redirect()->back()->with('success', ['your message,here']);
    }

    public function user_switch_stop()
    {
      $id = Session::pull( 'orig_user' );
      $orig_user = User::find( $id );
      //Auth::login( $orig_user );
      //return Redirect::back();
      return redirect('message-home');

	  //return redirect()->back()->with('success', ['your message,here']);
    }
	
	public function show()
    {
       return 'Aqui mostramos la info del usuario: ' . $id;
    }
	
    public function postCredentials(Request $request){
            if(Auth::Check()){
					$objCom = new comunesController();
                    $perror = "0";
                    $pmsg = "";
                    $request_data = $request->All();
                    $validator = $this->admin_credential_rules($request_data);
                    if($validator->fails()){
						$perror = "1";
						$mensajes = $validator->errors()->all();
						$msg = "";
						for ($i=0;$i<COUNT($mensajes);$i++){
							$msg .= $mensajes[$i] . " ";
						}						
						$msg =  str_replace("'","",$msg);
						$msg =  str_replace('"',"",$msg);
						$pmsg = "Error al validar los campos";
						$pmsg = $msg;
                    }else	{						
								$user_id = Auth::User()->id;
								$resultado = $objCom->changePass($user_id,$request->currentpassword,$request->password_confirmation);
								$perror = $resultado["error"];
								$pmsg = $resultado["msg"];
                            }
                    $usu_id = Auth::id();
                    $objCom->auditar($request,$usu_id, "created","UserController\\postCredentials",'{"user_id":"'.$usu_id.'","error":"'.$perror.'","msg":"'.$pmsg.'"}');
                    return response()->json(array('error'=>$perror,'msg' =>$pmsg));
            }else	{
                            return redirect()->to('/');
                            }    
    }
	
    public function postDatosUsuario(Request $request){
            if(Auth::Check()){
                    $perror = "0";
                    $pmsg = "";
                    $request_data = $request->All();
                    $validator = $this->datos_usuario_rules_datos_usuario($request_data);
                    if($validator->fails()){
						$perror = "1";
						$pmsg = "Error al validar los campos";
						$mensajes = $validator->errors()->all();
						$msg = "";
						for ($i=0;$i<COUNT($mensajes);$i++){
							$msg .= $mensajes[$i] . "<br>";
						}					
						$msg =  str_replace("'","",$msg);
						$msg =  str_replace('"',"",$msg);
						$pmsg = "Error al validar los campos";
						$pmsg = $msg;
                    }else{
						
						$ws = new WSController(); 		
						$datos = array("mail" => Auth::User()->email, "pass" => $request->pwd); 			
						$resultado = $ws->login($datos);	
						
						if ( (!isset($resultado->cod)) || ($resultado->cod != 0) ){
							$perror = "1";
							$pmsg = "Contrase&ntilde;a incorrecta. No se han podido realizar los cambios.";
						} else 	{
									$user_id = Auth::User()->id;                       
									$obj_user = User::find($user_id);
									$obj_user->name = $request_data['name'];
									$obj_user->lastname = $request_data['lastname'];
									$obj_user->save(); 
									$perror = "0";
									$pmsg = "Cambio correcto!";
								}

                    }
                    $usu_id = Auth::id();
                    $objCom = new comunesController();
					if ($perror != "0")
                    $objCom->auditar($request,$usu_id, "updated","UserController\\postDatosUsuario",'{"user_id":"'.$usu_id.'","error":"'.$perror.'","msg":"'.$pmsg.'"}');
                    return response()->json(array('error'=>$perror,'msg' =>$pmsg));
            }else{
                return redirect()->to('/');
            }    
    }
	
	public function datosUsuario($es_cupon="")
	{
		//dd($es_cupon);
		
		if( Auth::user() ) {
			$objCom = new comunesController();
			$usuario = $objCom->devolverPadreWS();
			//dd($usuario);
			$param = array("size"=>"MIDDLE");
			// $param = array("size"=>"LARGE");
		// dd($param);
			$objPickUP = new PickUPController();
			$diasPickUP = $objPickUP->diasPickup();
			//var_dump($diasPickUP);
			$franjaHorariaPickUP = $objPickUP->franjasHorariasPickup();

			$sucursalesController = new SucursalesController;
			$provincias = $sucursalesController->provincias();
			$provinciasVisibles = ParametroController::getParametro('PICKUP_PROVINCIAS_VISIBLE'); // add line kb-137	
			$vparametros = array();
			$vparametros["PICKUP_CP_MAX_CONTROL"] = ParametroController::getParametro('PICKUP_CP_MAX_CONTROL');
			$vparametros["PICKUP_CP_MIN_CONTROL"] = ParametroController::getParametro('PICKUP_CP_MIN_CONTROL');
			$vparametros["PICKUP_PROVINCIAS_OPTIONS"] = $this->getPickupProvincias($provincias,$provinciasVisibles); // add line kb-137	

			$diasPickUParray = null;		
			
			$esPICKUP_DIAS_PARSE = ParametroController::getParametro('PICKUP_DIAS_PARSE'); // add line kb-134
			//dd($esPICKUP_DIAS_PARSE, $objPickUP, $diasPickUP, empty($diasPickUP->datosPickup[0]));
			
			// dd($sucursales);
			if ( $esPICKUP_DIAS_PARSE != "1" ) {  // add if kb-134 (no contenido else)
				$diasPickUParray = $diasPickUP->datosPickup;
			} else {
				//* kb-132
				//dd($esPICKUP_DIAS_PARSE, $diasPickUP['datosPickup'], empty($diasPickUP['datosPickup']));
				//dd($diasPickUP->datosPickup[0]);
				if( !empty($diasPickUP->datosPickup[0]) ){
					$diasPickUP_temp 	= $diasPickUP->datosPickup[0];
					$diasPickupCodigo 	= explode("-",$diasPickUP_temp->codigo); // "LUNES-MARTES-MIERCOLES-JUEVES-VIERNES-SABADO-"
					$diasPickupDesc 	= $diasPickUP_temp->descripcion; // "234567"
					$diasPickUParray 	= array();
					for( $index = 0; $index < count($diasPickupCodigo); $index++) {
						if ( $diasPickupCodigo[$index] != "" ) {
							$std = new \stdclass;
							$std->codigo = $diasPickupCodigo[$index];
							$std->descripcion = $diasPickupDesc[$index];
							$diasPickUParray[] = $std;
						}
					}
					// end kb-132 */
				}
				 
			}

			//dd($diasPickUParray);
			$vparametros["MAXIMO_PERMITIDO_ALTURA_ENVIO"] = ParametroController::getParametro('MAXIMO_PERMITIDO_ALTURA_ENVIO');
			$vparametros["MAXIMO_PERMITIDO_ANCHO_ENVIO"]  = ParametroController::getParametro('MAXIMO_PERMITIDO_ANCHO_ENVIO');
			$vparametros["MAXIMO_PERMITIDO_LARGO_ENVIO"]  = ParametroController::getParametro('MAXIMO_PERMITIDO_LARGO_ENVIO');
			$vparametros["MAXIMO_PERMITIDO_LARGO_ANCHO_ALTO"]  = ParametroController::getParametro('MAXIMO_PERMITIDO_LARGO_ANCHO_ALTO');

			$chatbot = ParametroController::getParametro('CHATBOT_VISIBLE');

			/*dd( 'name' , Auth::user()->name, 
				'lastname' , Auth::user()->lastname, 
				'email' , Auth::user()->email, 
				'id' , Auth::id(),
				'diasPickUP' , $diasPickUParray,
				'franjaHorariaPickUP' , $franjaHorariaPickUP->datosPickup,
				'provincias' , $provincias,
				'usuario' , $usuario,
				'vparametros' , $vparametros,
				'chatbot' , $chatbot,
				'modals', $objCom->getModals("0",$param) 
			);*/
			$rubros = RegisterController::getRubros();
			$datosAdicionales = DB::table('DATOS_ADICIONALES')
				->where('USU_ID', '=', Auth::id())
				->get();
				
			$qsql = "exec dbo.[WEB_ABM_MF] @action='T',@id_usuario='" . Auth::id() . "'";
			$medidasFrecuentes = DB::select($qsql);

			if($datosAdicionales->isEmpty()){
				$datos_adicionales =[
					'apellido_nombre' => '',
					'email' 	=> '',
					'calle' 	=> '',
					'altura' 	=> '',
					'telefono' 	=> '',
	                'provincia' => '',
	                'localidad' => '',
	                'piso' => '',
	                'departamento' => '',
	                'cp' => '',
					'id_rubro' => ''
				];				
			} else {
				$datos_adicionales =[
					'apellido_nombre' => $datosAdicionales[0]->APELLIDO.', '.$datosAdicionales[0]->NOMBRE,
					'email' => $datosAdicionales[0]->EMAIL,
					'calle' => $datosAdicionales[0]->CALLE,
					'altura' => $datosAdicionales[0]->ALTURA,
					'telefono' =>$datosAdicionales[0]->TELEFONO ,
	                'provincia' =>$datosAdicionales[0]->PROVINCIA,
	                'localidad' =>$datosAdicionales[0]->LOCALIDAD,
	                'piso' =>$datosAdicionales[0]->PISO,
	                'departamento' =>$datosAdicionales[0]->DEPARTAMENTO,
	                'cp' =>$datosAdicionales[0]->CP,
					'id_rubro'=>$datosAdicionales[0]->ID_RUBRO,
					'desc_rubro'=>$datosAdicionales[0]->RUBRO_DESC,
				];
			}

			//trae cupones de SAP para ese usuario

			$objCom = new comunesController();
			$res_usr = $objCom->devolverPadre();
			$nroCliente = $res_usr->extradata->nroCliente;	


			//manda rol por las dudas que sea hijo solo se habilita si es pagador

	
			$rol = DB::table('users')
					->join('role_user', 'users.id', '=', 'role_user.user_id')
					->select('role_id')
					->where('users.id','=',Auth::id())
					->limit(1)->get();

			

			$url = ParametroController::getParametro('URL_CUPONES');
			//$url = "http:mas";
			$username = ParametroController::getParametro('USR_CUPONES');
			$password = ParametroController::getParametro('PWD_CUPONES');
			$passresuelta = ParametroController::encrypt_decrypt('decrypt',$password);

			$payload = '{CLIENTE: "'.$nroCliente.'"; CUPON:""; FUNCION: "2"}';

			if($passresuelta== false) $passresuelta = $password;
			// dd($password,$passresuelta);
	
			$ch = curl_init();
			curl_setopt ($ch, CURLOPT_FOLLOWLOCATION, 1);
			curl_setopt ($ch, CURLOPT_URL, $url);
			curl_setopt ($ch, CURLOPT_POST, 1);
			// curl_setopt($ch, CURLOPT_USERPWD, "$username:$password");
			curl_setopt($ch, CURLOPT_USERPWD, "$username:$passresuelta");
			curl_setopt($ch, CURLOPT_HEADER, true);
			curl_setopt($ch, CURLOPT_NOBODY, false);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
			curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
			curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type:application/json'));

			$data = curl_exec($ch);

			$error_sap = '';
			if($errno = curl_errno($ch)) {
				//$error_sap = curl_strerror($errno);
				$error_sap = "Servicio no disponible. Reintente en unos minutos.";
			}

			
			curl_close($ch);
			$str = substr($data,strpos($data,'MT_cuponesWCP_Response')+24,strlen($data));

			$str = substr($str,0,strlen($str)-1);
	
			// var_dump($str);
			$cupones = json_decode($str ,true);
			// dd($data);

			// dd($cupones);
			if (!(strpos($str,'['))){
				$str = str_replace('"Cupones":','"Cupones":[',$str);
				$str = str_replace('}}','}]}',$str);
				//dd($str);
	
				$cupones = json_decode($str ,true);
				//tiene un cupon
				if (isset($cupones['Cupones'])){
					$cupones = $cupones['Cupones'];
				}
				else{ // no tiene cupones

					$cupones = array();
				}

			}
			else { //ya tiene mas de un cupon cargado
				
				$cupones = $cupones['Cupones'];
			//	var_dump('2');
			}
			// dd($cupones);
			return view('user', [ 'name' => Auth::user()->name, 
								  'lastname' => Auth::user()->lastname, 
								  'email' => Auth::user()->email,
                                  'id' => Auth::id(),
								  'diasPickUP' => $diasPickUParray, // change kb-132 $diasPickUP->datosPickup por $diasPickUParray
								  'franjaHorariaPickUP' => $franjaHorariaPickUP->datosPickup,
								  'provincias' => $provincias,
								  'usuario' => $usuario,
								  'vparametros' => $vparametros,
								  'chatbot' => $chatbot,
								  'modals' => $objCom->getModals("0",$param),
                                  'datos_adicionales' => $datos_adicionales,
								  'cupones' => $cupones,
								  'rol' => $rol[0]->role_id,
								  'error_sap' => $error_sap,
								  'es_cupon' => $es_cupon,
								  'rubros'=> $rubros,
								  'medidasFrecuentes'=>$medidasFrecuentes

                              ]);
		}else{
			return View::make('errors.404');
		}
			
	}
	


	public function datosUsuario03($es_cupon="")
	{
		//dd($es_cupon);
		
		if( Auth::user() ) {
			$objCom = new comunesController();
			$usuario = $objCom->devolverPadreWS();
			//dd($usuario);
			$param = array("size"=>"LARGE");
		
			$objPickUP = new PickUPController();
			$diasPickUP = $objPickUP->diasPickup();
			//var_dump($diasPickUP);
			$franjaHorariaPickUP = $objPickUP->franjasHorariasPickup();

			$sucursalesController = new SucursalesController;
			$provincias = $sucursalesController->provincias();
			$provinciasVisibles = ParametroController::getParametro('PICKUP_PROVINCIAS_VISIBLE'); // add line kb-137	
			$vparametros = array();
			$vparametros["PICKUP_CP_MAX_CONTROL"] = ParametroController::getParametro('PICKUP_CP_MAX_CONTROL');
			$vparametros["PICKUP_CP_MIN_CONTROL"] = ParametroController::getParametro('PICKUP_CP_MIN_CONTROL');
			$vparametros["PICKUP_PROVINCIAS_OPTIONS"] = $this->getPickupProvincias($provincias,$provinciasVisibles); // add line kb-137	

			$diasPickUParray = null;		
			
			$esPICKUP_DIAS_PARSE = ParametroController::getParametro('PICKUP_DIAS_PARSE'); // add line kb-134
			//dd($esPICKUP_DIAS_PARSE, $objPickUP, $diasPickUP, empty($diasPickUP->datosPickup[0]));

			if ( $esPICKUP_DIAS_PARSE != "1" ) {  // add if kb-134 (no contenido else)
				$diasPickUParray = $diasPickUP->datosPickup;
			} else {
				//* kb-132
				//dd($esPICKUP_DIAS_PARSE, $diasPickUP['datosPickup'], empty($diasPickUP['datosPickup']));
				//dd($diasPickUP->datosPickup[0]);
				if( !empty($diasPickUP->datosPickup[0]) ){
					$diasPickUP_temp 	= $diasPickUP->datosPickup[0];
					$diasPickupCodigo 	= explode("-",$diasPickUP_temp->codigo); // "LUNES-MARTES-MIERCOLES-JUEVES-VIERNES-SABADO-"
					$diasPickupDesc 	= $diasPickUP_temp->descripcion; // "234567"
					$diasPickUParray 	= array();
					for( $index = 0; $index < count($diasPickupCodigo); $index++) {
						if ( $diasPickupCodigo[$index] != "" ) {
							$std = new \stdclass;
							$std->codigo = $diasPickupCodigo[$index];
							$std->descripcion = $diasPickupDesc[$index];
							$diasPickUParray[] = $std;
						}
					}
					// end kb-132 */
				}
				 
			}

			//dd($diasPickUParray);
			
			$chatbot = ParametroController::getParametro('CHATBOT_VISIBLE');

			/*dd( 'name' , Auth::user()->name, 
				'lastname' , Auth::user()->lastname, 
				'email' , Auth::user()->email, 
				'id' , Auth::id(),
				'diasPickUP' , $diasPickUParray,
				'franjaHorariaPickUP' , $franjaHorariaPickUP->datosPickup,
				'provincias' , $provincias,
				'usuario' , $usuario,
				'vparametros' , $vparametros,
				'chatbot' , $chatbot,
				'modals', $objCom->getModals("0",$param) 
			);*/

			$datosAdicionales = DB::table('DATOS_ADICIONALES')
				->where('USU_ID', '=', Auth::id())
				->get();

			if($datosAdicionales->isEmpty()){
				$datos_adicionales =[
					'apellido_nombre' => '',
					'email' 	=> '',
					'calle' 	=> '',
					'altura' 	=> '',
					'telefono' 	=> '',
	                'provincia' => '',
	                'localidad' => '',
	                'piso' => '',
	                'departamento' => '',
	                'cp' => '',
				];				
			} else {
				$datos_adicionales =[
					'apellido_nombre' => $datosAdicionales[0]->APELLIDO.', '.$datosAdicionales[0]->NOMBRE,
					'email' => $datosAdicionales[0]->EMAIL,
					'calle' => $datosAdicionales[0]->CALLE,
					'altura' => $datosAdicionales[0]->ALTURA,
					'telefono' =>$datosAdicionales[0]->TELEFONO ,
	                'provincia' =>$datosAdicionales[0]->PROVINCIA,
	                'localidad' =>$datosAdicionales[0]->LOCALIDAD,
	                'piso' =>$datosAdicionales[0]->PISO,
	                'departamento' =>$datosAdicionales[0]->DEPARTAMENTO,
	                'cp' =>$datosAdicionales[0]->CP,
				];
			}

			//trae cupones de SAP para ese usuario

			$objCom = new comunesController();
			$res_usr = $objCom->devolverPadre();
			$nroCliente = $res_usr->extradata->nroCliente;	


			//manda rol por las dudas que sea hijo solo se habilita si es pagador

	
			$rol = DB::table('users')
					->join('role_user', 'users.id', '=', 'role_user.user_id')
					->select('role_id')
					->where('users.id','=',Auth::id())
					->limit(1)->get();

			

			$url = ParametroController::getParametro('URL_CUPONES');
			//$url = "http:mas";
			$username = ParametroController::getParametro('USR_CUPONES');
			$password = ParametroController::getParametro('PWD_CUPONES');
			

			$payload = '{CLIENTE: "'.$nroCliente.'"; CUPON:""; FUNCION: "2"}';

			//dd($payload);
					
			$ch = curl_init();
			curl_setopt ($ch, CURLOPT_FOLLOWLOCATION, 1);
			curl_setopt ($ch, CURLOPT_URL, $url);
			curl_setopt ($ch, CURLOPT_POST, 1);
			curl_setopt($ch, CURLOPT_USERPWD, "$username:$password");
			curl_setopt($ch, CURLOPT_HEADER, true);
			curl_setopt($ch, CURLOPT_NOBODY, false);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
			curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
			curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type:application/json'));


			$data = curl_exec($ch);

			$error_sap = '';
			if($errno = curl_errno($ch)) {
				//$error_sap = curl_strerror($errno);
				$error_sap = "Servicio no disponible. Reintente en unos minutos.";
			}

			//dd($data);
			curl_close($ch);
			$str = substr($data,strpos($data,'MT_cuponesWCP_Response')+24,strlen($data));

			$str = substr($str,0,strlen($str)-1);
	
			//var_dump($str);
			$cupones = json_decode($str ,true);

			if (!(strpos($str,'['))){
				$str = str_replace('"Cupones":','"Cupones":[',$str);
				$str = str_replace('}}','}]}',$str);
				//dd($str);
	
				$cupones = json_decode($str ,true);
				//tiene un cupon
				if (isset($cupones['Cupones'])){
					$cupones = $cupones['Cupones'];
				}
				else{ // no tiene cupones

					$cupones = array();
				}

				

			//	var_dump('1');

			}
			else { //ya tiene mas de un cupon cargado
				
				$cupones = $cupones['Cupones'];
			//	var_dump('2');
			}

		//	dd($cupones);
			

			
			return view('user03', [ 'name' => Auth::user()->name, 
								  'lastname' => Auth::user()->lastname, 
								  'email' => Auth::user()->email,
                                  'id' => Auth::id(),
								  'diasPickUP' => $diasPickUParray, // change kb-132 $diasPickUP->datosPickup por $diasPickUParray
								  'franjaHorariaPickUP' => $franjaHorariaPickUP->datosPickup,
								  'provincias' => $provincias,
								  'usuario' => $usuario,
								  'vparametros' => $vparametros,
								  'chatbot' => $chatbot,
								  'modals' => $objCom->getModals("0",$param),
                                  'datos_adicionales' => $datos_adicionales,
								  'cupones' => $cupones,
								  'rol' => $rol[0]->role_id,
								  'error_sap' => $error_sap,
								  'es_cupon' => $es_cupon
                              ]);
		}else{
			return View::make('errors.404');
		}
			
	}


	
	
		
	
	public function getModals($fade = "", $extradata = ""){
		$objCom = new comunesController();
		return $objCom->getModals($fade,$extradata);
	}
	public function formpermisos(){
		$usu_id = Auth::id();
		
		//Valida si el usuario esta logueado
		$userController = new \App\Http\Controllers\UserController();

		if ( (!isset($usu_id)) || ($userController->loginCheck() == false) ){
			return redirect('/'); 
		} else 	{
				$objCom = new comunesController();
				$roles = DB::table('roles')->orderBy('description', 'asc')->get();
				return view('usuario.formpermisos', [
						'roles' => $roles,
						'modals' => $this->getModals("0",array("size"=>"LARGE"))
					]);
				}
	}
	public function setpermisos(Request $request){
		$usu_id = Auth::id();
		$mensaje = "";
		$perror = "0";
		$objCom = new comunesController();
		
		//Valida si el usuario esta logueado
		$userController = new \App\Http\Controllers\UserController();

		if ( (!isset($usu_id)) || ($userController->loginCheck() == false) ){
			$mensaje = "<span class='spError' >Error, intentelo nuevamente.</span>";
			$perror = "1";
		} else 	{
			
					if( (Auth::user()) && (Auth::user()->can('adminpermisos')) ) {
						
						if ( (!isset($request->permiso)) || (trim($request->permiso) == "") || (comunesController::isValidAZaz09($request->permiso) == false) ){
							$mensaje .= "Debe ingresar un nombre de permiso v&aacute;lido<br>";
							$perror = "1";
						}
						if ( (!isset($request->nombre_a_mostrar)) || (trim($request->nombre_a_mostrar) == "") || (comunesController::isValidAZaz09($request->nombre_a_mostrar) == false) ){
							$mensaje .= "Debe ingresar un nombre de permiso a mostrar v&aacute;lido<br>";
							$perror = "1";
						}
						if ( (!isset($request->descripcion)) || (trim($request->descripcion) == "") || (comunesController::isValidAZaz09($request->descripcion) == false) ){
							$mensaje .= "Debe ingresar una descripci&oacute;n de permiso v&aacute;lida<br>";
							$perror = "1";
						}
						if ($perror == "0"){
							
							$name = $objCom->treatStr($request->permiso);
							$name = str_replace("'","",$name);
							$name = str_replace('"',"",$name);
							$name = str_replace(' ',"_",$name);
							
							$datos_permisos = DB::table('permissions')->where('name', '=', $name)->get();
							if (COUNT($datos_permisos) == 0){
								
								$display_name 	= $objCom->treatStr($request->nombre_a_mostrar);
								$description	= $objCom->treatStr($request->descripcion);
								$permission = new Permissions;
								$permission->name 			= $name;
								$permission->display_name = $display_name;
								$permission->description 		= $description;
								$permission->save();
								$objCom->auditar($request,Auth::user()->id, "created","UserController\\setpermisos",'{"accion":"ALTA","name":"' . $name . '","display_name":"' . $display_name. '","description":"' . $description . '"}');
								$mensaje = "Alta exitosa";
								
							} else 	{
									$mensaje .= "<span class='spError' >Hubo un error, ya existe ese permiso.</span>";
									$perror = "1";
							}
							
						}

					} else 	{
								$mensaje = "<span class='spError' >Error, intentelo nuevamente.</span>";
								$perror = "1";
							}
			
				}
				
		echo '{"error":"' . $perror . '","msg":"' . $mensaje . '"}';
	}
	public function getpermissionbyrol(Request $request){
		$cadena = "";
		if( (Auth::user()) && (Auth::user()->can('adminpermisos')) ) {
				$datos = DB::select("exec dbo.WEB_PERMISOS_BY_ROLE @pROL = " . $request->rol_id);
				if (COUNT($datos) == 0){
					$cadena = "<span class='spError' >No posee datos.</span>";
				} else 	{
					
							for ($i=0;$i<COUNT($datos);$i++){
								$chequeado = "";
								if ($datos[$i]->asignado_a_rol == "1")
								$chequeado = " checked ";
								$cadena .= "<span class='spanPermisos' >" . $datos[$i]->display_name . "&nbsp; ( " . $datos[$i]->name . " ) &nbsp;&nbsp;<input type='checkbox' class='chkBoxesPermisos' " . $chequeado . " onclick='goCheck(" . $datos[$i]->id . ");' /></span><br>";
							}
							
						}
		} else 	{
					$cadena = "<span class='spError' >Error, intentelo nuevamente.</span>";
				}
		echo $cadena;
	}
	public function setterpermisosbyrol(Request $request){
		$usu_id = Auth::id();
		$cadena = "";
		
		//Valida si el usuario esta logueado
		$userController = new \App\Http\Controllers\UserController();

		if ( (!isset($usu_id)) || ($userController->loginCheck() == false) ){
			$cadena = "<span class='spError' >Error, intentelo nuevamente.</span>";
		} else 	{
			
					if( (Auth::user()) && (Auth::user()->can('adminpermisos')) ) {
						
							$datos = DB::select("exec dbo.WEB_SET_PERMISO_BY_ROLE @pROL = " . $request->rol_id . ", @pPERMISO = " . $request->permiso_id . ", @pUSER_ID = " . $usu_id . ", @pvalidapermiso = 'adminpermisos' ");
							$cadena = "<span class='spError' >Hubo un error, intentelo nuevamente.</span>";
							if ( (isset($datos)) && (isset($datos[0])) && (isset($datos[0]->MSG)) )
							$cadena = $datos[0]->MSG;

					} else 	{
								$cadena = "<span class='spError' >Error, intentelo nuevamente.</span>";
							}
			
				}
				
		echo $cadena;
	}
	public function buscarUsuario(Request $request) {
		$query = $request->input('email');
		$usuarios = DB::table('users')
			->where('email', '=', $query)
			->orderBy('email', 'asc')
			->get();

		// $usuarios = DB::select('EXEC dbo.WEB_GET_USERS_ROLES @pemail = ?', [$mail]);
		
		return response()->json($usuarios);
	}

	public function formroles(){
		$usu_id = Auth::id();
		
		//Valida si el usuario esta logueado
		$userController = new \App\Http\Controllers\UserController();

		if ( (!isset($usu_id)) || ($userController->loginCheck() == false) ){
			return redirect('/'); 
		} else 	{
				$objCom = new comunesController();
				// $usuarios = DB::table('users')->orderBy('email', 'asc')->get();
				return view('usuario.formroles', [
						// 'usuarios' => $usuarios,
						'modals' => $this->getModals("0",array("size"=>"LARGE"))
					]);
				}
	}
	public function getrolbyuser(Request $request) {
		$cadena = "";
		
		try {
			if ((Auth::user()) && (Auth::user()->can('adminroles'))) {
				$userId = (int) $request->user_id;
				$datos = DB::select("exec dbo.WEB_ROLES_BY_USER @pUSER = ?", [$userId]);
	
				if (COUNT($datos) == 0) {
					$cadena = "<span class='spError'>No posee datos.</span>";
				} else {
					for ($i = 0; $i < COUNT($datos); $i++) {
						$chequeado = ($datos[$i]->asignado_a_user == "1") ? " checked " : "";
						$cadena .= "<span class='spanRoles'>" 
									. $datos[$i]->display_name 
									. "&nbsp; ( " . $datos[$i]->name 
									. " ) &nbsp;&nbsp;<input type='checkbox' class='chkBoxesRoles' " 
									. $chequeado 
									. " onclick='goCheck(" . $datos[$i]->id . ");' /></span><br>";
					}
				}
			} else {
				$cadena = "<span class='spError'>Error: Usuario no autorizado.</span>";
			}
		} catch (\Exception $e) {
			$cadena = "<span class='spError'>Error: {$e->getMessage()}</span>";
		}
	
		echo $cadena;
	}
	
	public function setterrolbyuser(Request $request){
		$usu_id = Auth::id();
		$cadena = "";
	
		if ((!isset($usu_id)) || (Auth::user()->can('adminroles') == false)) {
			$cadena = "<span class='spError'>Error, intentelo nuevamente.</span>";
		} else {
			try {
				$userId = (int) $request->user_id; 
            	$rolId = (int) $request->rol_id;
				$datos = DB::select("exec dbo.WEB_SET_ROLE_BY_USER @pUSER = ?, @pROLE = ?, @pUSER_ID = ?, @pvalidapermiso = 'adminroles'", [
					$userId,
                	$rolId,
                	$usu_id,
				]);
				
				$cadena = "<span class='spError'>Hubo un error, intentelo nuevamente.</span>";
				if ((isset($datos)) && (isset($datos[0])) && (isset($datos[0]->MSG))) {
					$cadena = $datos[0]->MSG;
				}
			} catch (\Exception $e) {
				// Captura el error y muestra un mensaje
				$cadena = "<span class='spError'>Error: {$e->getMessage()}</span>";
				CustomLogger::logError(130, 'Error en setterrolbyuser: '.$e->getMessage());
			}
		}
	
		echo $cadena;
	}
	
	public function setroles(Request $request){
		$usu_id = Auth::id();
		$mensaje = "";
		$perror = "0";
		$objCom = new comunesController();
		
		//Valida si el usuario esta logueado
		$userController = new \App\Http\Controllers\UserController();

		if ( (!isset($usu_id)) || ($userController->loginCheck() == false) ){
			$mensaje = "<span class='spError' >Error, intentelo nuevamente.</span>";
			$perror = "1";
		} else 	{
			
					if( (Auth::user()) && (Auth::user()->can('adminroles')) ) {
						
						if ( (!isset($request->rol)) || (trim($request->rol) == "") || (comunesController::isValidAZaz09($request->rol) == false) ){
							$mensaje .= "Debe ingresar un nombre de rol v&aacute;lido<br>";
							$perror = "1";
						}
						if ( (!isset($request->nombre_a_mostrar)) || (trim($request->nombre_a_mostrar) == "") || (comunesController::isValidAZaz09($request->nombre_a_mostrar) == false) ){
							$mensaje .= "Debe ingresar un nombre de rol a mostrar v&aacute;lido<br>";
							$perror = "1";
						}
						if ( (!isset($request->descripcion)) || (trim($request->descripcion) == "") || (comunesController::isValidAZaz09($request->descripcion) == false) ){
							$mensaje .= "Debe ingresar una descripci&oacute;n de rol v&aacute;lida<br>";
							$perror = "1";
						}
						if ($perror == "0"){
							
							$name = $objCom->treatStr($request->rol);
							$name = str_replace("'","",$name);
							$name = str_replace('"',"",$name);
							$name = str_replace(' ',"_",$name);
							
							$datos_roles = DB::table('roles')->where('name', '=', $name)->get();
							if (COUNT($datos_roles) == 0){
								
								$display_name 	= $objCom->treatStr($request->nombre_a_mostrar);
								$description	= $objCom->treatStr($request->descripcion);
								$rol = new Roles;
								$rol->name 			= $name;
								$rol->display_name 	= $display_name;
								$rol->description 	= $description;
								$rol->save();
								$objCom->auditar($request,Auth::user()->id, "created","UserController\\setroles",'{"accion":"ALTA","name":"' . $name . '","display_name":"' . $display_name. '","description":"' . $description . '"}');
								$mensaje = "Alta exitosa";
								
							} else 	{
									$mensaje .= "<span class='spError' >Hubo un error, ya existe ese rol.</span>";
									$perror = "1";
							}
							
						}

					} else 	{
								$mensaje = "<span class='spError' >Error, intentelo nuevamente.</span>";
								$perror = "1";
							}	
			
				}
				
		echo '{"error":"' . $perror . '","msg":"' . $mensaje . '"}';
	}
	public function ResetPassword(Request $request){
		$objCom = new comunesController();
		//esta funcion no retorna una vista y es la encargada de enviar el mail
		$res = $objCom->sendforgotmail($request);
		return json_encode($res);
	}
    public function sendforgotmail(Request $request){
		$objCom = new comunesController();
		$res = $objCom->sendforgotmail($request);
		return view('auth.passwords.email', [
			'msg' => $res["msg"]
		]);
    }
    public function admin_credential_rules(array $data){
      $messages = [
            'currentpassword.required' => 'Ingrese su actual password',
            'password.required' => 'Ingrese su nuevo password',
			'password_confirmation.required' => 'Ingrese la confirmacion de su nuevo password',
			'password.min' => 'La contraseña debe contener entre 6 y 20 caracteres',
			'password.max' => 'La contraseña debe contener entre 6 y 20 caracteres',
			'password.same' 					=> 'Las contraseñas deben coincidir',
			'password_confirmation.same' 		=> 'Las contraseñas deben coincidir'
      ];

      $validator = Validator::make($data, [
            'currentpassword' => 'required',
            'password' => 'required|string|min:6|max:20|same:password',
            'password_confirmation' => 'required|same:password',     
      ], $messages);

      return $validator;
    }
    public function reset_credential_rules(array $data){
      $messages = [
            'password.required' 				=> 'Ingrese su nuevo password',
			'password_confirmation.required' 	=> 'Ingrese la confirmacion de su nuevo password',
			'password.min'  					=> 'La contraseña debe contener entre 6 y 20 caracteres',
			'password.max'  					=> 'La contraseña debe contener entre 6 y 20 caracteres',
			'password.same' 					=> 'Las contraseñas deben coincidir',
			'password_confirmation.same' 		=> 'Las contraseñas deben coincidir'
      ];

      $validator = Validator::make($data, [
            'password' => 'required|string|min:6|max:20|same:password',
            'password_confirmation' => 'required|same:password',     
      ], $messages);

      return $validator;
    }
    public function datos_usuario_rules(array $data){
       $messages = [
              'name.required' => 'Por favor, ingresar nombre',
              'lastname.required' => 'Por favor, ingresar apellido',
			  'name.min' => 'El nombre debe contener entre 3 y 30 caracteres.',
			  'name.max' => 'El nombre debe contener entre 3 y 30 caracteres.',
			  'lastname.min' => 'El apellido debe contener entre 3 y 30 caracteres.',
			  'lastname.max' => 'El apellido debe contener entre 3 y 30 caracteres.'
        ];

        $validator = Validator::make($data, [
              'name' => 'required|min:3|max:30',
              'lastname' => 'required|min:3|max:30'
        ], $messages);
      return $validator;
    }
    public function datos_usuario_rules_datos_usuario(array $data){
       $messages = [
				'name.required' => 'Por favor, ingresar nombre',
				'lastname.required' => 'Por favor, ingresar apellido',
				'pwd.required' => 'Por favor, ingresar contraseña',
				'name.min' => 'El nombre debe contener entre 3 y 30 caracteres ',
				'name.max' => 'El nombre debe contener entre 3 y 30 caracteres ',
				'lastname.min' => 'El apellido debe contener entre 3 y 30 caracteres ',
				'lastname.max' => 'El apellido debe contener entre 3 y 30 caracteres '			  
        ];

        $validator = Validator::make($data, [
              'name' => 'required|min:3|max:30',
              'lastname' => 'required|min:3|max:30',
			  'pwd' => 'required'
        ], $messages);
      return $validator;
    }

    public function resetforgotmail(Request $request){
		$perror = "0";
		$pmsg = "";
		$request_data = $request->All();
		$validator = $this->reset_credential_rules($request_data);
		if($validator->fails()){
			$mensajes = $validator->errors()->all();
			$msg = "";
			for ($i=0;$i<COUNT($mensajes);$i++){
				$msg .= $mensajes[$i] . " ";
			}
			$msg =  str_replace("'","",$msg);
			$msg =  str_replace('"',"",$msg);
			$perror = "1";
			$pmsg = "Error al validar su nueva contrase&ntilde;a";
			$pmsg = $msg;
		}else	{
			
					$usuariosActivo = User::where([['email','=',$request->email]])->get();
					if (COUNT($usuariosActivo) == 0){
					  
					  $perror = "1";
					  $pmsg = "Email inexistente";
					  
					} else 	{
						
								$eluserlid = $usuariosActivo[0]->id;
								$datosUA = DB::table('user_activations')->where([['user_id','=', $eluserlid],['token','=',$request->token]])->get();
								if (COUNT($datosUA)>0){
									
									$ws      = new WSController(); 				
									$elpassw = $request->password;
									
									$datos   = array("mail" => $request->email);
									$userWS  = $ws->disableUser($datos); //En realidad genera un nuevo token, no desactiva
									
									if ( (!isset($userWS->cod)) || ($userWS->cod != "0") ){
										$perror = "1";
										$pmsg = (isset($userWS->msg))?$userWS->msg:"Error al validar su email";
									} else 	{
												if (isset($userWS->token)) {
												
													$datos  = array("remember_token" => $userWS->token,"pass_reent" => $elpassw);
													$userWSCP = $ws->changePassByTkn($datos);

													if ( (!isset($userWSCP->cod)) || ($userWSCP->cod != "0") ){
														$perror = "1";
														$pmsg = (isset($userWSCP->msg))?$userWSCP->msg:"Error al reactivar su usuario";
													} else	{
																if  ($userWSCP->cod == "0"){
																	$perror = "0";
																	$pmsg = "Usuario activado correctamente";
																	$usuarios = User::where([['email','=',$request->email]])->get();
																	if (COUNT($usuarios) > 0){
																		$usuario = User::find($usuarios[0]->id);
																		$usuario->activated = 1;
																		$usuario->firsttime = 1;

																		// parche si viene de creacion de un usuario hijo, hago el update de ese usuario para que este habilitado
																		if(isset($request->botonreseteo) && $request->botonreseteo == "Crear"){
																			$usuario->activar15=1;
																		}

																		$usuario->password = Hash::make($elpassw);
																		$usuario->save();
																	}
																	$resuldel = DB::table('user_activations')->where([['user_id','=', $eluserlid],['token','=',$request->token]])->delete();
																	
																	$datos = array("mail" => $request->email, "pass" => $elpassw); 			
																	$resultado = $ws->login($datos);	
																	if($resultado){
																		
																		if ( (isset($resultado->cod)) && ($resultado->cod == 1) ){
																			return redirect('/')->with('mensajewarning', $resultado->msg);
																		} else if ( (isset($resultado->cod)) && ($resultado->cod == 2) ){
																			return view('welcome',[ 'mensajewarning' => 'Por favor, intentá de nuevo en unos minutos.' ]);
																		} else 	{
																					$usuario = DB::table('users')->where('email', '=', $request->email)->get();
																					if (COUNT($usuario) == 0){
																						$perror = "1";
																						$pmsg = "Error al iniciar sesion con el usuario.";
																					} else 	{
																					 	// $orig_user = User::find($usuario[0]->id);
																						// parche candado																								
																						$fecha_objetivo = "2024-04-10";
																						$fecha_actual = new DateTime(); // Obtiene la fecha y hora actual
																						
																						// Crea un objeto DateTime para la fecha objetivo
																						$fecha_objetivo_dt = DateTime::createFromFormat('Y-m-d', $fecha_objetivo);
																						
																						$orig_user = User::find($usuario[0]->id);
														
																						if($orig_user->activar15 == 1 || $fecha_actual >= $fecha_objetivo_dt){
																							//DE ESTA MANERA DEBERIA DE FORZAR EL LOGIN EN SESION PARA EL USUARIO ESPECIFICO.
																							Auth::login( $orig_user );
																								// return redirect('dashboard');
																								return redirect('message-home');
																							}else{
																								return redirect('/');
																							}
																						}
																				}
																				
																	}	else	{
																				$perror = "1";
																				$pmsg = "Error al iniciar sesion con el usuario.";
																				}

																} else 	{
																			$perror = "1";
																			$pmsg = "Error al reactivar su usuario.";
																		}
															}

												} else 	{
														
														$perror = "1";
														$pmsg = "Error al verificar su activaci&oacute;n";
														
														}
											}		
								} else 	{
										
											$perror = "1";
											$pmsg = "Error. El usuario ya fue activado"; //1.0.4
									
										}
					
							}			
				}
				
		if ($perror != "0")	{
			$botonreseteo = "";
			$leyendaform = "";
			
			if ( (isset($request->botonreseteo)) && ($request->botonreseteo != "") )
			$botonreseteo = trim($request->botonreseteo);
			
			if ( (isset($request->leyendaform)) && ($request->leyendaform != "") )
			$leyendaform = trim($request->leyendaform);
		
			return view('auth.passwords.reset', [
				'msg' 			=> $pmsg,
				'token' 		=> $request->token,
				'email' 		=> $request->email,
				'botonreseteo' 	=> $botonreseteo,
				'leyendaform' 	=> $leyendaform
			]);
		}
    }
	public static function quienEstaLogueado(){

		$user = Auth::user();
		if ($user) {
			return response()->json(['nombre' => $user->name , 'apellido' => $user->lastname ,'email' => $user->email ]);
		} 
		return ;
	}
	/*
	 * Chequeo si es el último logueado.
	 * Si es correcto devuelve true sino false.
     */  	
	public function loginCheck(){
	
		$user = Auth::user();
		$sessionId = \Session::getId();
				
		if( isset($user->last_login) && ($user->last_login != $sessionId) ){			
			Auth::logout();			
			return false;
		}
	
		return true;
	}
	public static function forceLogout(){
		$userController = new UserController();	
		if($userController->loginCheck() == false){
			return redirect('/logout');
			die();
		}		
	}
	//1.0.5
	public function cargaReporteUsuario(){
		$usu_id = Auth::id();
		
		//Valida si el usuario esta logueado
		$userController = new UserController();	
		
		if ( (!isset($usu_id)) || ($userController->loginCheck() == false) ){
			return redirect('logout'); 
		} else 	{
					$objCom = new comunesController();					
					$goback = "dashboard";
					$gobacktxt = "Volver";
					$extradata = array("size"=>"SMALL");
					
					$template = "usuario.form_reporte_usuarios";
					$titulo_menu = "reporte_usuarios";
					$resmenu = $objCom->getMenu($usu_id,$titulo_menu);
					$tipodocumentos = DB::table('TIPO_DOCUMENTO')->whereIn('CODIGO', ["96", "80"])->get();
					
					
					return view($template, [
						'titulo' => $resmenu["TITULO"],
						'modals' => $objCom->getModals("",$extradata),
						'tipodocumentos' => $tipodocumentos,
						'goback' => $goback,
						'gobacktxt' => $gobacktxt
					]);
				}
	}
	//1.0.5
	public function getReporteUsuario(Request $request){
		$salida = "";
		$usu_id = Auth::id();
		
		//Valida si el usuario esta logueado
		$userController = new UserController();	
		
		if ( (!isset($usu_id)) || ($userController->loginCheck() == false) ){
			$salida = "<span class='commentMSG' >Error, ingrese nuevamente al sistema.</span>";
		} else 	{
				
					$registros_por_pagina = "100";
					$pag = (isset($request->pag))?$request->pag:"0";
					$sortc = (isset($request->sortc))?$request->sortc:"FECHA_CREACION";
					$sortr = (isset($request->sortr))?$request->sortr:"0";
					
					$objCom = new comunesController();
					$filtro = " ";
					$contaf = 0;
					
					if (isset($request->fdesde)) { $contaf++; $filtro .= " @pFECHA_ALTA_DESDE = '" . $objCom->treatStrDate($request->fdesde, "DD/MM/AAAA","AAAA-MM-DD") . "',"; }
					if (isset($request->fhasta)) { $contaf++; $filtro .= " @pFECHA_ALTA_HASTA = '" . $objCom->treatStrDate($request->fhasta, "DD/MM/AAAA","AAAA-MM-DD") . "',"; }
					if (isset($request->apellidonombre) && $request->apellidonombre != NULL) { $contaf++; $filtro .= " @pAPELLIDONOMBRE = '" . $objCom->treatStr($request->apellidonombre) . "',"; }
					if (isset($request->tipo_documento) && $request->tipo_documento != NULL) { $contaf++; $filtro .= " @pTIPODOCUMENTO = '" . $objCom->treatStr($request->tipo_documento) . "',"; }
					if (isset($request->documento) && $request->documento != NULL) { $contaf++; $filtro .= " @pDOCUMENTO = '" . $objCom->treatStr($request->documento) . "',"; }
					if (isset($request->cliente) && $request->cliente != NULL) { $contaf++; $filtro .= " @pCLIENTE = '" . $objCom->treatStr($request->cliente) . "',"; }
					if (isset($request->email) && $request->email != NULL) { $contaf++; $filtro .= " @pEMAIL = '" . $objCom->treatStr($request->email) . "',"; }
					if (isset($request->activo) && $request->activo != NULL) { $contaf++; $filtro .= " @pACTIVO = '" . $objCom->treatStr($request->activo) . "',"; }
							
					if ($contaf == 0){
						$salida = "<span class='commentMSG' >Ingrese al menos un filtro de b&uacute;squeda.</span>";
					} else 	{
						
								$filtro = substr($filtro,0,(strlen($filtro)-1));
								
								if ( ($filtro != "") && ($filtro != " ") )
								$filtro = "," . $filtro;
														
								$sqlfilter = " @pag = " . $pag . ", @sortc = '" . $sortc . "', @sortr = " . $sortr . ", @paginado = " . $registros_por_pagina . $filtro;
								$qsql0 = "exec dbo.[WEB_REPORTE_USUARIOS] @pTIPO = 'COUNT', " . $sqlfilter;
								$restotalpaginas = DB::select($qsql0);
								if ( (isset($restotalpaginas[0]->ERROR)) && ($restotalpaginas[0]->ERROR == "1") ){
									$salida = "<span class='commentMSG' >" . $restotalpaginas[0]->MSG . "</span>";
								} else 	{
											$totalpaginas = ((int) $restotalpaginas[0]->PAGINAS);
											$qsql = "exec dbo.[WEB_REPORTE_USUARIOS] @pTIPO = 'QUERY', " . $sqlfilter;
											$listados = DB::select($qsql);
											if (isset($listados[0]->ERROR)){
												$salida = "<span class='commentMSG' >" . $listados[0]->MSG . "</span>";
											} else 	{
														
														if (COUNT($listados) == 0){
															$salida = "<span class='commentMSG' >Su b&uacute;squeda no arroj&oacute; resultados.</span>";
														} else 	{
																	$pagina_actual = (int) $pag;
																	$salida =  view('usuario.tabla_reporte_usuarios', [
																			'usuarios' => $listados,
																			'totalpaginas' => $totalpaginas,
																			'pagina_actual' => $pagina_actual,
																			'sortc' => $sortc,
																			'sortr' => $sortr
																		]);
																}

													}
										}
							}
				}
		echo $salida;
	}
	
	private function getPickupProvincias($provinciasData, $provinciasVisibles ) { // add fn kb-137
		$option = "";
		$provincias_code = $provinciasVisibles;
		$provincias_code = explode( ",", $provincias_code);
		$provincias_code_count = count($provincias_code);
		$provincias_data_count = count($provinciasData);		
		for( $i = 0; $i < $provincias_code_count; $i++ ) {
			for( $d = 0; $d < $provincias_data_count; $d++ ) {	
				if ( trim($provincias_code[$i]) == $provinciasData[$d]["codigo"] )
					$option .= "<option value='".$provinciasData[$d]["codigo"]."'>".$provinciasData[$d]["nombre"]."</option>";
			}
		}
		return $option;
	}

	public function addCupon(Request $request){
		$usu_id = Auth::id();
		
		
		//Valida si el usuario esta logueado
		$userController = new UserController();	
			
		if ( (!isset($usu_id)) || ($userController->loginCheck() == false) ){
			return redirect('logout'); 
		} 
		else
		{
			
			/* ---------------------- agregar cupon --------------------- */
			
			$objCom = new comunesController();
			$res_usr = $objCom->devolverPadre();
			$nroCliente = $res_usr->extradata->nroCliente;	
		
			
			$url = ParametroController::getParametro('URL_CUPONES');
			//$url = "http:ss";
			$username = ParametroController::getParametro('USR_CUPONES');
			$password = ParametroController::getParametro('PWD_CUPONES');
			
			$passresuelta = ParametroController::encrypt_decrypt('decrypt',$password);

			if($passresuelta== false) $passresuelta = $password;
		
			$payload = '{CLIENTE: "'.$nroCliente.'"; CUPON:"'.$request->cupon.'"; FUNCION: "1"}';

			 //var_dump($payload);
					
			$ch = curl_init();
			curl_setopt ($ch, CURLOPT_FOLLOWLOCATION, 1);
			curl_setopt ($ch, CURLOPT_URL, $url);
			curl_setopt ($ch, CURLOPT_POST, 1);
			curl_setopt($ch, CURLOPT_USERPWD, "$username:$passresuelta");
			curl_setopt($ch, CURLOPT_HEADER, true);
			curl_setopt($ch, CURLOPT_NOBODY, false);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
			curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
			curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type:application/json'));


			$data = curl_exec($ch);
			//dd($data);
			//var_dump($data);
			
			$mensaje = '';
			if($errno = curl_errno($ch)) {
				//$error_sap = curl_strerror($errno);
				$mensaje = "No se pudo guardar. Servicio no disponible. Reintente en unos minutos.";
			}
			
			curl_close($ch);
			$status = null;

			// Reemplaza "\r\n" con "\n" para unir el texto y facilitar el análisis
			$data = str_replace("\r\n", "\n", $data);

			// Busca el JSON en el texto y lo decodifica
			if (preg_match('/{.*}\n*$/s', $data, $matches)) {
				$json = json_decode($matches[0], true);
				
				// Verifica si hay un elemento 'Status' en el JSON y guarda su valor en la variable $status
				if (isset($json['MT_cuponesWCP_Response']['Status'])) {
					$status = $json['MT_cuponesWCP_Response']['Status'];
				}
			}
			// echo ('statusasdfgh: '.$status);
			// dd(); // Muestra "NOK"
			if ($mensaje == ''){

				$mensaje = substr($data,strpos($data,'Descripcion')+14,200);		
				$mensaje = str_replace('"}}','',$mensaje);

			}
		
			


			//trae cupones de SAP para ese usuario

			$objCom = new comunesController();
			$res_usr = $objCom->devolverPadre();
			$nroCliente = $res_usr->extradata->nroCliente;	

			$url = ParametroController::getParametro('URL_CUPONES');
			//$url = "http:ss";
			$username = ParametroController::getParametro('USR_CUPONES');
			$password = ParametroController::getParametro('PWD_CUPONES');
			$passresuelta = ParametroController::encrypt_decrypt('decrypt',$password);

			$payload = '{CLIENTE: "'.$nroCliente.'"; CUPON:""; FUNCION: "2"}';
			if($passresuelta== false) $passresuelta = $password;

			// dd($passresuelta);
					
			$ch = curl_init();
			curl_setopt ($ch, CURLOPT_FOLLOWLOCATION, 1);
			curl_setopt ($ch, CURLOPT_URL, $url);
			curl_setopt ($ch, CURLOPT_POST, 1);
			// curl_setopt($ch, CURLOPT_USERPWD, "$username:$password");
			curl_setopt($ch, CURLOPT_USERPWD, "$username:$passresuelta");
			curl_setopt($ch, CURLOPT_HEADER, true);
			curl_setopt($ch, CURLOPT_NOBODY, false);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
			curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
			curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type:application/json'));


			$data = curl_exec($ch);

			$mensaje2 = '';
			if($errno = curl_errno($ch)) {
				//$error_sap = curl_strerror($errno);
				$mensaje2 = "No se puede traer información. Servicio no disponible. Reintente en unos minutos.";
			}

			//dd($data);
			curl_close($ch);
			$str = substr($data,strpos($data,'MT_cuponesWCP_Response')+24,strlen($data));

			$str = substr($str,0,strlen($str)-1);

		
			$cupones = json_decode($str ,true);

			if (!(strpos($str,'['))){
				$str = str_replace('"Cupones":','"Cupones":[',$str);
				$str = str_replace('}}','}]}',$str);
		
				$cupones = json_decode($str ,true);
				
				//tiene un cupon
				if (isset($cupones['Cupones'])){
					$cupones = $cupones['Cupones'];
				}
				else{ // no tiene cupones
					$cupones = array();
				}

				

				

			}
			else { //ya tiene mas de un cupon cargado
				
				$cupones = $cupones['Cupones'];
				
			}

			//dd($cupones);
			$tabla = '';

			if (sizeof($cupones) > 0){

				$tabla = '<table class="table table-hover mcr-table table-responsive">
				<!-- Table Headings -->
				<thead>
					<th class="table-header text-center">Cupón</th>
					<th class="table-header text-center">Fecha Hasta</th>
					<th class="table-header text-center">Descuento (%)</th>
					<th class="table-header text-center">Descripción</th>
				</thead>
				<!-- Table Body -->
				<tbody>';

				
				foreach($cupones as $cupon)	{
					$tabla = $tabla.'
						<tr>
						<!-- Task Name -->
						<td class="table-text text-center" >
							<div>'.$cupon['Cupon'].'</div>
						</td>
						<td class="table-text text-center">
							<div>'.date('d/m/Y', strtotime($cupon['Fecha_H'])).'</div>
						</td>
						<td class="table-text text-center">
							<div>'.str_replace('-','',$cupon['Monto']).'</div>
						</td>
					
						<td class="table-text text-center">
							<div>'.$cupon['Descripcion'].'</div>
						</td>					
						</tr>';

				}			
								

				$tabla = $tabla.'				
							</tbody>
						</table>';


			}
			
			if ($mensaje2 != ''){
				$mensaje = $mensaje2;
			}

			
			return json_encode(array('error' => 1, 'msg' => $mensaje,'tabla' => $tabla, 'status'=> $status));


	
		}
	}

	




}
