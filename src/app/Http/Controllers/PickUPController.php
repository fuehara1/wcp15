<?php
namespace App\Http\Controllers;
use App\comunes;
use App\Mail\ErrorMail;
use App\Mail\AltaPickupMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Validator;
use Session;
use App\Http\Controllers\WSController;
use App\Domicilios;
use App\Parametros;
use App\CustomLogger;

/**
 * class PickUPController
 * @modifications
 * 24/07/2019 - GCar - 1.0.1 - Se agrega PICKUP = S en traerPickUp
 */
class PickUPController extends Controller
{
    public function __construct(){       	
        $this->middleware('auth');
    }
	
	/*
	 * Completar combo con ajax
	 */
	public function diasPickup (){
		
		$objCom = new comunesController();
		$usuarioPadre = $objCom->devolverPadre(); 
		$diasPickup['datosPickup'] = array();
		
		$url = WSController::getWS('diasPickup');
		
		$ws = new WSController(); 

		$result = $ws->clientMetod( $url, array( 'nroCliente' => $usuarioPadre->extradata->nroCliente ), 'POST');
		
		$resultArray = json_decode($result);

		//dd($resultArray);
		//print_r($url);print_r($result);
		if(isset( $resultArray->cod ) && ( $resultArray->cod == 0 ) ){		
			return $resultArray->entity;
		}else{
			return $diasPickup;
		}
	}


	/*
	 * Completar combo con ajax
	 */
	public function franjasHorariasPickup (){
		
		$objCom = new comunesController();
		$usuarioPadre = $objCom->devolverPadre(); 
		$franjaHorariaPickUP['franjaHorariaPickUP'] = array();
		
		$url = WSController::getWS('franjasHorariasPickup');
	

		$ws = new WSController(); 
		$result = $ws->clientMetod($url, array('nroCliente' => $usuarioPadre->extradata->nroCliente), 'POST');
		$resultArray = json_decode($result);
		

		
		if(isset( $resultArray->cod ) && ( $resultArray->cod == 0 ) ){
			return $resultArray->entity;
		}else{
			return $franjaHorariaPickUP;
		}
	}
	
	/**
	 * Guarda y actualiza datos Pickup
	 */	
	public function postPickUp(Request $request){
		
		try	{
			
			$usu_id = Auth::id();
			$request_data = $request->All();
			
			$objCom = new comunesController();
			$usuarioId = $objCom->getPadreId();
			
			if(!isset($usuarioId)){
				return json_encode(array('error' => 1, 'msg' => "Sesión finalizada" ));	
			}
			
			$usuarioPadre = $objCom->devolverDomicilioPadre(); 
			$tipoDomicilio = isset($request->tipo) ? $request->tipo : 2;
			if ($tipoDomicilio == 3) {
				$idClienteSap = $usuarioPadre["nrocliente"] . 'f3';
			} else {
				$idClienteSap = $usuarioPadre["nrocliente"];
			}
			$domicilio = Domicilios::where( 'USU_ID', $usuarioId )->where( 'TIPO_DOMICILIO', $tipoDomicilio )->orderBy( 'created_at', 'DESC' )->limit(1)->get(); 
			$estabaComoBaja = false;
			
			//PARA QUE NO DIGA DATOS MODIFICADOS CORRECTAMENTE SINO, SE ACTIVO LOS DATOS DEL PICKUP CORRECTAMENTE.
			if (isset($domicilio[0]) && $domicilio[0]->ACTIVO == 0){
				$estabaComoBaja = true;
			}
			$activo = 0;
			if($request->activo == "on" || $request->activo == "1"){
				$activo = 1;
			}

			//////////////////////////////////////////
			$url = WSController::getWS('validaCodPostalProv');
			$clienteWS = new WSController();
			
			$datos = array(
				"codProvincia" => $request->provincia, 
				"codPostal" => $request->cp
			);

			$json = $clienteWS->clientMetod($url, $datos, 'POST');

			$rJson = json_decode($json, true);

			//dd($request->provincia, $request->cp, $rJson);
			
			if ($rJson["entity"]["code"] != "OK"){
				return json_encode(array(
					'error' => 1, 
					'msg' => 'El Código Postal ingresado no corresponde con la provincia para el domicilio Remitente.'
				));
			}
			//////////////////////////////////////////
			
			$validator = $this->pickUpController_rules($request_data);
			if($validator->fails() && $request->accion != 'BAJA'){
				$mensajes = $validator->errors()->all();
				$msg = "";
				for ($i=0;$i<COUNT($mensajes);$i++){
					$msg .= $mensajes[$i] . "<br>";
				}					
				$msg =  str_replace("'","",$msg);
				$msg =  str_replace('"',"",$msg);
				return json_encode(array('error' => 1, 'msg' => 'Error al validar los campos para el domicilio<br>' . $msg  ));
			}
			
			//ES UN ALTA
			if(!isset($domicilio[0])){
				
				/*
				if($activo != 1){
					return json_encode(array('error' => 1, 'msg' => 'Activar el campo Domicilio Pickup' ));
				}*/
		
				$url = WSController::getWS('altaPickup');
				// var_dump();
				// dd($url);


				$ws = new WSController(); 				
				$result = $ws->clientMetod( $url, array( 'idClienteSap' => $idClienteSap,
														 'diaPickup' => $request->dias,
														 'turnoPickup' => $request->horario,
														 'estado' => 'REG',
														 'razonSocial' => $request->razon,
														 'cp' =>  $request->cp,
														 'calle' => $request->calle,
														 'altura' => '',
														 'piso' => isset($request->piso)?$request->piso:' ',
														 'dpto' => isset($request->dto)?$request->dto:' ',
														 'localidad' => $request->localidad,
														 'provincia' => $request->provincia,
														 'mail' => $request->mail,
														 'areaTel' => $this->getAreaTel($request), // isset($request->cod_area)?$request->cod_area:' ', // kb-160 - getAreaTel.
														 'tel' => isset($request->telefono)?$request->telefono:' ',
														 'celu' => $request->celular,
														 'contacto' => isset($request->observ)?$request->observ:' '
													), 
										'POST' );	
										
				$resultArray = json_decode($result);
				if(isset( $resultArray->cod ) && ( $resultArray->cod != 0 ) ){
				
					$objCom = new comunesController();				
					$objCom->auditar($request,$usu_id, "created","UserController\\postPickUp", 'Error al guardar domicilio de pickup: ' . $resultArray->cod . ' - '. $resultArray->msg );
					return json_encode(array('error' => 1, 'msg' => 'Error al guardar datos de pickup. Vuelva a intentarlo en unos minutos ' . $resultArray->cod . ' - '. $resultArray->msg ));
				}

				// Domicilios
				$newDomicilio = new Domicilios;	
				$newDomicilio->USU_ID = $usuarioId;	
				$newDomicilio->TIPO_DOMICILIO =  $tipoDomicilio;	
				$newDomicilio->PROVINCIA = $request->provincia;	
				$newDomicilio->LOCALIDAD = $request->localidad;	
				$newDomicilio->CALLE = $request->calle;	
				// $newDomicilio->ALTURA = $request->altura;
				$newDomicilio->ALTURA = '';	
				$newDomicilio->PISO = isset($request->piso)?$request->piso:' ';	
				$newDomicilio->DEPARTAMENTO = isset($request->dto)?$request->dto:' ';	
				$newDomicilio->CP = $request->cp;	
				$newDomicilio->COD_AREA_TELEFONO = isset($request->cod_area)?$request->cod_area:' ';	
				$newDomicilio->TELEFONO = isset($request->telefono)?$request->telefono:' ';	
				$newDomicilio->COD_AREA_CELULAR = $request->cod_area_celular;	
				$newDomicilio->CELULAR = $request->celular;	
				$newDomicilio->EMAIL = $request->mail;	
				$newDomicilio->OBSERVACIONES =  isset($request->observ)?$request->observ:' ';	
				$newDomicilio->RANGO_HORARIO = $request->horario;	
				$newDomicilio->DIA_SEMANA = $request->dias;	
				//$newDomicilio->ACTIVO = $activo;
				$newDomicilio->ACTIVO = 1;
				$newDomicilio->RAZONSOCIAL = $request->razon;					
				$newDomicilio->save();		

				//Enviar Mail al Usuario 
				$user = Auth::user();													
				$subj = ($tipoDomicilio == 3) ? 'Alta de domicilio de Colecta' : 'Alta de domicilio Pickup';
				$msg = ($tipoDomicilio == 3)
					? 'Tu solicitud de alta de domicilio de Colecta está siendo evaluada por áreas operativas.<br> Te contestaremos a la brevedad.'
					: 'Tu solicitud de alta de domcilio de Pickup está siendo evaluada por áreas operativas.<br> Te contestaremos a la brevedad.';


				
				\Mail::to( $request->mail )->send(new AltaPickupMail($user, $msg, $subj));
						
				if( isset( $resultArray->entity ) && ( $resultArray->cod == 0 ) && ($resultArray->entity->error == 1) ){
						
					return json_encode(array('error' => 0, 'msg' => $resultArray->entity->comment .'hola' ));
				}		
					
			}else{
				
				// Es una baja, cambia el estado de activación 
				//if( ( $activo != 1 ) && ( $domicilio[0]->ACTIVO == 1 ) ){
				if ($request->accion == "BAJA"){
					return $this->bajaPickUp( $request );
				}
				
				$url = WSController::getWS('modificacionPickup');
				$ws = new WSController();
				$idClienteSap = ($tipoDomicilio == 3)
				? $usuarioPadre["nrocliente"] . 'f3'
				: $usuarioPadre["nrocliente"];						
				$result = $ws->clientMetod( $url, array(
														 'idClienteSap' => $idClienteSap,
														 'diaPickup' => $request->dias,
														 'turnoPickup' => $request->horario,
														 'estado' => 'MOD',
														 'razonSocial' => $request->razon,
														 'cp' =>  $request->cp,
														 'calle' => $request->calle,
														 'altura' => '',
														 'piso' => isset($request->piso)?$request->piso:' ',
														 'dpto' => isset($request->dto)?$request->dto:' ',
														 'localidad' => $request->localidad,
														 'provincia' => $request->provincia,
														 'mail' => $request->mail,
														 'areaTel' => $this->getAreaTel($request), // isset($request->cod_area)?$request->cod_area:' ', // kb-160 - getAreaTel.
														 'tel' => isset($request->telefono)?$request->telefono:' ',
														 'celu' => $request->celular,
														 'contacto' => isset($request->observ)?$request->observ:' ',
														), 'POST' );	
				
				$resultArray = json_decode($result);
				if(isset( $resultArray->cod ) && ( $resultArray->cod != 0 ) ){
					$objCom = new comunesController();				
					$objCom->auditar($request,$usu_id, "created","UserController\\postPickUp", 'Error al guardar domicilio de pickup: ' . $resultArray->cod . ' - '. $resultArray->msg );		
					return json_encode(array('error' => 1, 'msg' => 'Error al guardar datos de pickup. Vuelva a intentarlo en unos minutos ' . $resultArray->cod . ' - '. $resultArray->msg  ));
				}
				
				Domicilios::where( [['USU_ID','=', $usuarioId ]] )
							->where('TIPO_DOMICILIO', $tipoDomicilio)
							->update(['PROVINCIA' => $request->provincia, 
									 'LOCALIDAD' => $request->localidad,
									 'CALLE' => $request->calle,
									 'ALTURA' => '',
									 'PISO' => isset($request->piso)?$request->piso:' ',
									 'DEPARTAMENTO' => isset($request->dto)?$request->dto:' ',
									 'CP' => $request->cp,
									 'COD_AREA_TELEFONO' => isset($request->cod_area)?$request->cod_area:' ',
									 'TELEFONO' => isset($request->telefono)?$request->telefono:' ',
									 'COD_AREA_CELULAR' => $request->cod_area_celular,
									 'CELULAR' => $request->celular,
									 'EMAIL' => $request->mail,
									 'OBSERVACIONES' => isset($request->observ)?$request->observ:' ',
									 'RANGO_HORARIO' => $request->horario,	
									 'DIA_SEMANA' => $request->dias,
									 'RAZONSOCIAL' => $request->razon,												 
									 'ACTIVO' => 1
									 //'ACTIVO' => $activo
							]);
							
				$user = Auth::user();					
				$msg = 'Tu solicitud está siendo evaluada por áreas operativas.<br> Te contestaremos a la brevedad.';
				if ($tipoDomicilio == 3) {
					$subj = $estabaComoBaja ? 'Activación de domicilio de Colecta' : 'Modificación de domicilio de Colecta';
				} else {
					$subj = $estabaComoBaja ? 'Activación de domicilio de Pickup' : 'Modificación de domicilio de Pickup';
				}


				
				//Enviar Mail al Usuario 
				\Mail::to( $request->mail )->send(new AltaPickupMail($user, $msg, $subj));

				if( isset( $resultArray->entity ) && ( $resultArray->cod == 0 ) && ($resultArray->entity->error == 1) ){
						
					return json_encode(array('error' => 0, 'msg' => $resultArray->entity->comment."salala"  ));
				}
			}		

		}catch(Exception $e){

			$user = '';
			if(	Auth::user()->id){
				$user = Auth::user();
				$usu_id = Auth::user()->id;	
			}else{
				$usu_id = 0;
			}	
			
			// guardar log 
			$objCom = new comunesController();				
			$objCom->auditar($request,$usu_id, "created","UserController\\postPickUp", 'Error al guardar domicilio de pickup: ' . $e->getMessage() );			
			return json_encode(array('error' => 1, 'msg' => 'Error al guardar el domicilio de pickup. Vuelva a intentarlo en unos minutos' ));
		}
		
		$mensaje = 'Estamos evaluando tu solicitud. Podés consultar el estado en la información del domicilio.'; 
		if ($estabaComoBaja)
		$mensaje = 'Estamos evaluando tu solicitud. Podés consultar el estado en la información del domicilio.';
	
		return json_encode(array('error'=> 0 ,  'msg' =>$mensaje));		
	}	
	
	
	public function pickUpController_rules(array $data){
		$cpnovalido = "Código postal de pickup no válido, tu domicilio no se encuentra dentro de la zona de retiro.";
        $messages = [
				'provincia.required' => 'Por favor, seleccionar provincia',
				'razon.required' => 'Por favor, ingresar un nombre o razon social valido',
				'localidad.required' => 'Por favor, ingresar localidad',
				'calle.required' => 'Por favor, ingresar calle',
				// 'altura.required' => 'Por favor, ingresar altura',
				'cp.required' => 'Por favor, ingresar cp',
				'cp.min' => $cpnovalido,
				'cp.max' => $cpnovalido,
				'horario.required' => 'Por favor, seleccionar horario',
				'dias.required' => 'Por favor, seleccionar días',
				'mail.required' => 'Por favor, ingresar mail',
				'celular.required' => 'Por favor, ingresar celular',
				// 'cod_area_celular.required' => 'Por favor, ingresar cod area celular',		  
        ];

		$PICKUP_CP_MIN_CONTROL = ParametroController::getParametro('PICKUP_CP_MIN_CONTROL');
		$PICKUP_CP_MAX_CONTROL = ParametroController::getParametro('PICKUP_CP_MAX_CONTROL');
		
        $validator = Validator::make( $data, [
              'provincia' => 'required',
			  'razon' => 'required|max:100',
              'localidad' => 'required|min:3|max:35',
			  'calle' => 'required|min:3|max:150',
			//   'altura' => 'required|min:1|max:6',
			  'cp' => 'required|numeric|min:' . $PICKUP_CP_MIN_CONTROL . '|max:' . $PICKUP_CP_MAX_CONTROL,
			  'mail' => 'required|min:3|max:100',
			  'horario' => 'required',
			  'dias' => 'required',
			  'celular' => 'required|min:8|max:14',
			//   'cod_area_celular' => 'required|min:1|max:4'
        ], $messages );
		
      return $validator;
	  
    }
	
	/**
	 * retorna datos Pickup
	 */
	public function traerPickUp(Request $request){
			
		$domicilio = array();
		$datos = array();
		
		$objCom = new comunesController();
		$usuarioId = $objCom->getPadreId();
	
		if(!isset($usuarioId)){
			return json_encode(array('error' => 1, 'msg' => "Sesión finalizada" ));	
		}

		$tipo = $request->get('tipo', 2);
	
		try	{
		
			$domicilio = Domicilios::where( 'USU_ID', $usuarioId )->where( 'TIPO_DOMICILIO', $tipo)->orderBy( 'created_at', 'DESC' )->limit(1)->get(); 
		
		}catch(Exception $e){
			
			return json_encode(array('error' => 1, 'msg' => $e->getMessage() ));
		
		}
		$datos["PICKUP"] = "N";
		if(isset($domicilio[0])){
			$datos = array(	'LOCALIDAD' => $domicilio[0]->LOCALIDAD,
							'PROVINCIA' => $domicilio[0]->PROVINCIA,
							'CALLE' => $domicilio[0]->CALLE,
							'ALTURA' => $domicilio[0]->ALTURA,
							'PISO' => $domicilio[0]->PISO,
							'DEPARTAMENTO' => $domicilio[0]->DEPARTAMENTO,
							'CP' => $domicilio[0]->CP,
							'COD_AREA_TELEFONO' => $domicilio[0]->COD_AREA_TELEFONO,
							'TELEFONO' => $domicilio[0]->TELEFONO,
							'COD_AREA_CELULAR' => $domicilio[0]->COD_AREA_CELULAR,
							'CELULAR' => $domicilio[0]->CELULAR,
							'EMAIL' => $domicilio[0]->EMAIL,
							'OBSERVACIONES' => $domicilio[0]->OBSERVACIONES,
							'DIA_SEMANA' => $domicilio[0]->DIA_SEMANA,	
							'RANGO_HORARIO' => $domicilio[0]->RANGO_HORARIO,
							'RAZONSOCIAL' => $domicilio[0]->RAZONSOCIAL,
							'ACTIVO' => $domicilio[0]->ACTIVO,
							'PICKUP' => "S"
			);
		}
		
		return json_encode(array('error' => 0, 'datos' => $datos ));
	}	
	
	/**
	 * Baja Pickup
	 */
	public function bajaPickUp(Request $request){
			
		$user = '';
		if(	Auth::user()->id){
			$user = Auth::user();
			$usu_id = Auth::user()->id;
		}else{
			$usu_id = 0;
		}	
				
			
		$objCom = new comunesController();	
		$usuarioPadre = $objCom->devolverDomicilioPadre(); 

		$tipoDomicilio = isset($request->tipo) ? $request->tipo : 2;
		if ($tipoDomicilio == 3) {
			$idClienteSap = $usuarioPadre["nrocliente"] . 'f3';
		} else {
			$idClienteSap = $usuarioPadre["nrocliente"];
		}
			
		$url = WSController::getWS('bajaPickup');
		
		$ws = new WSController(); 				
		$result = $ws->clientMetod( $url, array( 'idClienteSap' => $idClienteSap,											
												 'estado' => 'BAJ'												
												// 'mail' =>  Auth::user()->email
												), 
									'POST' );
									
		$resultArray = json_decode($result); 

		
		if(isset( $resultArray->cod ) && ( $resultArray->cod != 0 ) ){
			
			$objCom = new comunesController();				
			$objCom->auditar($request,$usu_id, "created","UserController\\postPickUp", 'Error al guardar domicilio de pickup: ' . $resultArray->cod . ' - '. $resultArray->msg );
			
			return json_encode(array('error' => 1, 'msg' => 'Error al guardar datos de pickup. Vuelva a intentarlo en unos minutos ' . $resultArray->cod . ' - '. $resultArray->msg  ));
			
		}else{
			
			if( isset( $resultArray->entity ) && ($resultArray->entity->error == 1)){
					
					return json_encode(array('error' => 0, 'msg' => $resultArray->entity->comment  ));
			}
		}
		
		$usuarioId = $objCom->getPadreId();
		//CUANDO SE DA DE BAJA, SE DESACTIVA TAMBIEN
		Domicilios::where([['USU_ID','=', $usuarioId]])->where('TIPO_DOMICILIO', $tipoDomicilio)->update(['ACTIVO' => '0']);

		// Enviar mail al usuario
		$user = Auth::user();
		$tipoDomicilio = $request->tipo ?? 2;
		$subj = ($tipoDomicilio == 3) ? 'Baja de domicilio de Colecta' : 'Baja de domicilio de Pickup';
		$msg = ($tipoDomicilio == 3)
			? 'Se ha registrado tu solicitud de baja de domicilio de Colecta. Será procesada a la brevedad.'
			: 'Se ha registrado tu solicitud de baja de domicilio de Pickup. Será procesada a la brevedad.';

		\Mail::to($request->mail)->send(new AltaPickupMail($user, $msg, $subj));

		
		$tipoTexto = ($tipoDomicilio == 3) ? 'colecta' : 'pickup';
		return json_encode(array('error' => 0, 'msg' => "Diste de baja tu domicilio de $tipoTexto."));
	}
	
	/**
	 * Novedades Pickup
	 * NOTA: El SP de ECOM también se llama Novedades 
	 */
	public function novedadesPickup(){
		$objCom = new comunesController();
//		$usuarioPadre = $objCom->devolverDomicilioPadre();
        $usuarioId = $objCom->getPadreId();
		$tipo = isset($_GET['tipo']) ? $_GET['tipo'] : 2;
        $nroCliente = $objCom->getClienteNro($usuarioId);

        $domicilio = Domicilios::where('USU_ID', $usuarioId)
            ->where('TIPO_DOMICILIO', $tipo)
            ->orderBy('created_at', 'DESC')
            ->limit(1)
            ->get();

        $activo = "0";
        if (isset($domicilio[0]) && isset($domicilio[0]->ACTIVO)) {
            $activo = $domicilio[0]->ACTIVO;
        }

       $url = WSController::getWS('novedadesPickup');
	   if ($tipo == 3) {
			$nroCliente .= 'f3';
		}
       $ws = new WSController();
       $result = $ws->clientMetod($url, array('nroCliente' => $nroCliente), 'POST');
       $resultArray = json_decode($result);

        // $resultArray = Session::get('resultArray');
        if (isset($resultArray->cod) && $resultArray->cod != 0) {
            return json_encode(array(
                'activo' => '',
                'error' => 1,
                'msg' => 'Error al consultar domicilio activo. Vuelva a intentarlo en unos minutos ' . $resultArray->cod . ' - ' . $resultArray->msg
            ));
        }

        if (isset($resultArray->entity)) {
            if (isset($resultArray->entity->error) && $resultArray->entity->error == 1) {
                return json_encode(array(
                    'activo' => '',
                    'error' => 0,
                    'msg' => $resultArray->entity->comment
                ));
            }

            if ($resultArray->cod == 0 && isset($resultArray->entity->estadoPickup)) {
				return json_encode(array(
					'activo' => $activo,
					'error' => 0,
					'msg' => $resultArray->entity->estadoPickup
				));
			}


            return json_encode(array(
				'activo' => '',
				'error' => 0,
				'msg' => 'Estado de colecta no disponible en este momento.'
			));
        }

        return json_encode(array(
            'activo' => '',
            'error' => 0,
            'msg' => 'Error desconocido al procesar la respuesta del servicio.'
        ));
    }
		
		// ["cod"]=> int(0) ["msg"]=> string(2) "ok" ["entity"]=> object(stdClass)#656 (3) { ["cliCod"]=> string(3) "119" ["venCod"]=> string(10) "0000550137" ["estadoPickup"]=> string(3) "ACE" }

	// kb-160 - add fn.
	private function getAreaTel($request) {
		$tiene_cod_area_cel = isset($request->cod_area_celular);
		if ( $tiene_cod_area_cel ) {
			$cal = trim($request->cod_area_celular);
			if ( $cal != "" ) {
				return $cal;
			}
		}
		return isset($request->cod_area) ? $request->cod_area : ' ';
	}
	// end kb-160 - add fn.
}	
