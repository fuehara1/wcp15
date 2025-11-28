<?php
namespace App\Http\Controllers;
use App\comunes;
use App\Envios;
use App\Pedidos;
use App\EstadosPedidos;
use App\EstadosEnvios;
use App\PedidosHistorial;
use App\MediosDePago;
use App\Parametros;
use App\DatosAdicionales;
use App\Http\Controllers\datosAdicController;
use App\Http\Controllers\SucursalesController;
use App\Http\Controllers\PedidosController;
use App\Http\Controllers\EnviosRepositorioController;
use App\Http\Controllers\PickUPController;
use App\Domicilios;
use App\Mail\ErrorMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Route;
use App\Http\Controllers\Redirect;
use Illuminate\Support\Facades\Validator;
use DateTime;
use Session;
use App\CustomLogger;

/**
 * class EnviosController
 *
 * @modifications
 * 04/05/2018 - GCar      - 1.0.1 - Se cambio el parametro ENVIOS_ARCHIVADOS en el metodo getListado
 * 10/05/2018 - GCar      - 1.0.2 - Se agrega origen_provincia y origen_sucursal a la modificacion en actualizarEnvio
 * 14/05/2018 - GCar      - 1.0.3 - Cuando se cancela el envio cancelarEnvio verifico que sea mio o de mi hijo.
 * 20/05/2018 - GCar      - 1.0.4 - Cambios varios.
 * 28/05/2018 - GCar      - 1.0.5 - Se agrega getTipoProductos para traer el tipo de producto del WS en el detalle del envio.
 * 30/05/2018 - SPantaleo - 1.0.6 - Se comenta la llamada a la constante CPIMPOSICIONFIXED, desde ahora Central Paq carga el CP de la sucursal.
 * 04/06/2018 - GCar      - 1.0.7 - Se agrega setEstadoRepo en getListado para DASHBOARD, OPERACIONES y CONSULTARECLAMOS.
 * 13/06/2018 - GCar/SP   - 1.0.8 - Se modifica el cargaEnvio para que tome la provincia de origen de los datos de facturacion.
 * 19/06/2018 - GCar/SP   - 1.0.9 - Se omite el mensaje de respuesta que devuelve Central PAQ a pedido de SKOL.
 * 19/06/2018 - GCar      - 1.1.0 - Se agrega el control de los posibles estados cancelables en el metodo cancelarEnvio.
 * 18/07/2018 - SPantaleo - 1.1.1 - Se descomenta el envio de la localidad, se toma el de datos de facturacion y si es vacio asignamos la provincia de facturacion. Ej CAP FED.
 * 10/10/2018 - SPantaleo - 1.1.2 - Se agrega el usuid padre para que pueda ver los rotulos del hijo.
 * 06/12/2018 - SPantaleo - 1.1.3 - Se agrega el control de CP en alta y modificacion de envios.
 * 07/02/2019 - SPantaleo - 1.1.4 - Se separan Sucursales y Lockers 
 * 22/04/2019 - SPantaleo - 1.1.5 - Ajuste en modificaci�n de envio a Locker.
 * 26/06/2019 - SPantaleo - 1.1.6 - Se agregan variables para Pickup.
 * 26/06/2019 - SPantaleo - 1.1.7 - Se moficica el punto 1.1.1 solo datos recibidos por POST.
 * 04/07/2019 - SPantaleo - 1.1.8 - Se agrega al envio la consulta por pickup.
 * 18/07/2019 - SPantaleo - 1.1.9 - Se agrega al envio la provincia por pickup.
 * 26/07/2019 - GCar      - 1.2.0 - Se toma la provincia de origen en vez de la de facturacion en cargaEnvio, guardaEnvio y actualizarEnvio
 *
 */
class OficiosController extends Controller
{

	 
    public function __construct(){

        $this->middleware('auth');
    }
    public static function getEnvios($idEstado = 1) {
		
				
		if($idEstado != 'ALL' && $idEstado != ''){
			$envios = Envios::where([['id_estado','=',$idEstado],['id_user','=', Auth::user()->id]])->orderBy('created_at', 'asc')->get();
        }else{
			$envios = Envios::where([['id_user','=', Auth::user()->id]])->orderBy('created_at', 'asc')->get();
		}
		$sucursalesController = new SucursalesController();	
		$hprv = $sucursalesController->provincias();
		$provincias = array();
		$estados = array();
		
		
		if (isset($hprv) && !isset($hprv["cod"])){			
			for ($i=0;$i<COUNT($hprv);$i++){
				$provincias[$hprv[$i]["codigo"]] = $hprv[$i]["nombre"];
			}
			$estados_envio = DB::table('estados_envios')->where('habilitado', '=', 1)->get();
			foreach($estados_envio as $estado){
				$estados[$estado->id] = $estado->descripcion;
			}
			
			//var_dump($usuarioPadre->extradata->razonSocial);
			
			foreach($envios as $envio){
				$envio->origen_nombre = $usuarioPadre->extradata->razonSocial;
				$envio->origen_provincia_nombre = (isset($provincias[$envio->origen_provincia]))?$provincias[$envio->origen_provincia]:"";
				$envio->destino_provincia_nombre = (isset($provincias[$envio->destino_provincia]))?$provincias[$envio->destino_provincia]:"";
				$envio->estado_descripcion = $estados[$envio->id_estado];	
				$envio->ancho = str_replace('.',',', sprintf("%01.3f", $envio->ancho) );		
				$envio->altura =  str_replace('.',',', sprintf("%01.3f", $envio->altura) );		
				$envio->largo =  str_replace('.',',', sprintf("%01.3f", $envio->largo) );		
				$envio->peso =  str_replace('.',',', sprintf("%01.3f", $envio->peso) );	
			}
		}else{
							
				return redirect('/home')->with('warning', 'Se ha producido un error, por favor vuelva a intentar en unos minutos.');
		}
        return $envios;
    }
    public function getTotalEnvios($idEstado = 1) {	  
	  if( Auth::user()){
		if($idEstado != 'ALL' && $idEstado != ''){
			$envios = Envios::where([   ['id_estado','=',$idEstado], ['id_user','=', Auth::user()->id] ])->orderBy('created_at', 'asc')->get();
			/*
			DB::enableQueryLog();
			$envios = Envios::where([   ['id_estado','=',$idEstado], ['id_user','=', Auth::user()->id] ])->get();
			dd(DB::getQueryLog());
			*/
        }else{			
			$envios = Envios::where([['id_user','=', Auth::user()->id]])->orderBy('created_at', 'asc')->get();
		}
        return COUNT($envios);
	  }else{
		return 0;
	  }
	}
	/*
	 * Envios Pendientes
	 */
    static public function getEnviosPendientes() {
        $envios = Envios::where([['id_estado','=',2],['id_user','=', Auth::user()->id]] )->get();
        return $envios;   
    }

    public function cargaEnvio(Request $request)
    {
		//dd('break');
		//Valida si el usuario esta logueado
		$userController = new \App\Http\Controllers\UserController();	
		
		if($userController->loginCheck() == false){
			return redirect('/logout');
		}
        if(Auth::user()){
            app('App\Http\Controllers\EnviosController')->llama_reenviar_grilla(Auth::user()->id);
        }
		$flagF5 = rand();
		Session::put('flagF5',$flagF5);
		$usu_id = Auth::id();
		$ws = new WSController(); 
		$objCom = new comunesController();

		$res_usr = $objCom->devolverPadre();
		$nroCliente = $res_usr->extradata->nroCliente;		
		
		$usuarioPadreDomicilioPickup = $objCom->devolverDomicilioPadre(); 
		$razonSocial = $usuarioPadreDomicilioPickup->extradata->razonSocial;

		$estadoEnvio = EstadosEnviosController::getEstadoEnvioId( 'loaded' ); 
		$estadoEnvioEnProceso = EstadosEnviosController::getEstadoEnvioId( 'payment' );
		$estadoEnvioMasivo = EstadosEnviosController::getEstadoEnvioId( 'masive' );			
			
		$estadoInicial = EstadosPedidosController::getEstadoPedidoId( 'cart' );
		$estadoDescartado = EstadosEnviosController::getEstadoEnvioId( 'discarded' );

        $provincia_origen = "";
        $localidad_origen = "";
        $sucursal_origen = "";
		
		//Limpio todos los pedidos pendientes
		$pedidosController = new PedidosController();
		$pedidosController->abandonarPedidosPendientes();

		$sucursalesController = new SucursalesController;

		$re_padrews = $objCom->devolverDomicilioPadre(); 
		
		$datos = array();
		$datos[0] = $re_padrews->extradata;
					
		$localidades = SucursalesController::localidades($datos[0]->PROVINCIA);		
		$sucursalesImpo = SucursalesController::sucursales( $datos[0]->PROVINCIA, 0 , 'I' )	;
		
		//find estado del envio = cargado	
		$limite = ParametroController::getParametro('WEB_LIMITACION_CARGA_ENVIOS');	
		$envios = Envios::whereIn('id_estado', [$estadoEnvio, $estadoEnvioEnProceso])
		->where( 'id_user', Auth::user()->id  )
		->where('tipo_producto','OF')
		->orderBy( 'origen_provincia', 'ASC')
		->orderBy( 'origen_sucursal', 'DESC')
		->orderBy( 'id', 'DESC')->get();
		
        $enviosProcesados = array();
		$error = '';
		$flag_error = false;	
		$lista = array();	
		$criterio_sucursal = Session::get('criterio_sucursal');
		$criterio_provincia = Session::get('criterio_provincia');
		Session::forget('criterio_sucursal');
		Session::forget('criterio_provincia');
		$plantas = SucursalesController::sucursalesplanta(); //SUCURSALES CON INDICE NIS DE IMPO (I) Y ENTREGA (E)
		//$cpImpoFixed = ParametroController::getParametro('CPIMPOSICIONFIXED'); // La carga la realiza central paq
		$cpImpoFixed = "";

		if (isset( $envios[0] ) ){
			foreach ($envios as $envio){
				$destino_localidad = $envio->destino_localidad;
				$tipo = 'D';
				$sucursalDestino = "";
				$cpdestino = ($tipo=="D")?$envio->destino_cp:$cpImpoFixed;
				$valor = str_replace(',','.',$envio->valor );	

				if ( (isset($datos[0]->LOCALIDAD)) && (trim($datos[0]->LOCALIDAD) != "") )
					$remitente_localidad = $datos[0]->LOCALIDAD; //1.1.1
				else
					$remitente_localidad = $datos[0]->provincia; //1.1.1
										
				if ( (isset($envio->destino_cod_area_celular)) && (trim($envio->destino_cod_area_celular) != "") )						
					$celular = $envio->destino_cod_area_celular ."". $envio->destino_celular;
				else
					$celular = $envio->destino_celular;

				$esPudo = false; // kb-156 - add line.
				$sucursalImposicion = '';	

				if( isset($plantas[$envio->origen_sucursal  . "_I"]->codPlanta )){
					$sucursalImposicion = $plantas[$envio->origen_sucursal  . "_I"]->codPlanta;
				}
				else { // kb-156 - add else.
					$esPudo = substr($envio->origen_sucursal, 0, 3) == "999";
					if ( $esPudo )
						$sucursalImposicion = "999";
				}

				/*print_r('<pre>');
				print_r($envio);
					print_r('</pre>');
					die();*/
					$logistica = 'oficio judicial';
					$pickupDias = '';
					$pickupTurno = '';
					$tnOrigen = '11111-'.$envio->destino_nombre.'-'.$envio->destino_direccion.'-'.$envio->destino_calle;
					$valorPublicado = '';
					$finishing1 = '';
					$finishing2 = '';
					$finishing3 = '';

					// kb-166 - add if.
					if ( $esPudo ) { 
						$locker_id = substr($envio->origen_sucursal, 3);
						$data_locker_kb_166 = LockerPudoController::getLockerById($locker_id);
						if ( $data_locker_kb_166->exist ) {
							$finishing3 = $data_locker_kb_166->data_parse->codprov_coma_cp;
						}
					}
					// kb-166 - end if.

					//Origen
					$cod_area_telefono = '';
					$cod_area_telefono = '';

					$alturaRemitente = '-';
					$cod_area_telefonoRemitente = '';
					$celularRemitente = '';
					$observacionesRemitente = '';


					
						$lista['listaEnvios'][] = array(
										 'idWeb' => $envio->id, 
										 'tipoDeEvento' => 1, 
										 'idCliente' => $nroCliente, //18087,
										 'idDeVendedor' => $nroCliente, 
										 'tipoDeEntrega' => $tipo, 
										 'fechaDeVenta' => date('Y-m-d'), 
										 'tipoProducto' => $envio->tipo_producto, 
										 'peso' => (int)$envio->peso, 
										 'alturaPaquete' => (int)$envio->altura, 
										 'anchoPaquete' => (int)$envio->ancho, 
										 'largoPaquete' => (int)$envio->largo,
										 'valorDeclarado' => (float)$valor,  
										 'codigoDeMaterialSAP' => null,
										 'categoriaDeProducto' => 1,
										 'sucursalDestino'    => $sucursalDestino,
										 'sucursalImposicion' => $sucursalImposicion,

										 //Cambios Pickup	
										 'logistica' 		=> $logistica,	
										 'pickupDias'		=> $pickupDias,
										 'pickupTurno'		=> $pickupTurno,
										 'tnOrigen'			=> $tnOrigen,
										 'valorPublicado'	=> $valorPublicado,
										 'finishing1'		=> $finishing1,
										 'finishing2'		=> $finishing2,
										 'finishing3'		=> $finishing3,

										 'destinatario' => array("razonSocial"=>  $envio->destino_nombre,																					
																 "domicilio"=>null,
																 "calle"=> $envio->destino_calle,
																 "altura"=>  $envio->destino_altura,
																 "localidad"=> $destino_localidad,
																 "codigoProvincia"=> $envio->destino_provincia,																
																 "piso"=>  $envio->destino_piso,
																 "departamento"=> $envio->destino_departamento,
																 "codDeAreaTelefonico"=> $envio->destino_cod_area,
																 "telefono"=> $envio->destino_telefono,
																 "celular"=>  $celular,
																 "mail"=> $envio->destino_mail,
																 "observacionesDelDomicilio"=> $envio->destino_observaciones,
																 "cpdestino"=> $cpdestino),		 
										 'remitente' => array( "razonSocial"=> $envio->origen_nombre,
																"domicilio"=> null,
																//"calle"=> $envio->origen_calle,
																"calle"=> $datos[0]->CALLE,
																"altura"=> $alturaRemitente,
																//"altura"=> $envio->origen_altura,
																"localidad" => $remitente_localidad,  //1.1.1
																//"localidad" => $envio->origen_localidad,
																"codigoProvincia"=>$datos[0]->PROVINCIA, //1.0.8
																//"codigoProvincia"=>$envio->origen_provincia,
																//"codigoProvincia"=> $envio->origen_provincia, //1.2.0 SE PIDIO EXPLICITAMENTE QUE SE TOME DEL COMBO DE ORIGEN PARA QUE SE IMPRIMA BIEN EN EL ROTULO.
																"piso"=> $datos[0]->PISO,
																"codDeAreaTelefonico"=> $cod_area_telefonoRemitente,
																"telefono"=> $datos[0]->TELEFONO,
																"celular"=> $celularRemitente,
																"mail"=>$datos[0]->EMAIL,
																"observacionesDelDomicilio"=>$observacionesRemitente,
																"departamento"=> $datos[0]->DEPARTAMENTO,
																//"cpremitente"=> $envio->origen_cp
																"cpremitente"=> $datos[0]->CP
																)		
										);
										

						/*	
							Estos datos se llenan en el caso de que existan envios cargados previamente correctamente y tiene que forzar la
							provincia, localidad y sucursal de origen para que nunca sean distintas.
						*/
						if ($provincia_origen == ""){
							$provincia_origen = $envio->origen_provincia;
							$localidad_origen = $envio->origen_localidad;
							$sucursal_origen  = $envio->origen_sucursal;
						}	
					}

					
				//	var_export($lista);
				//	DIE();
					
					// Obtengo URL
					$url = WSController::getWS('validoPreimposiciones');
					$result = $ws->clientMetodPost($url, $lista);
					$resultArray = json_decode($result);

					/*print_r('<pre>');
					print_r($lista);
					print_r($url);
					print_r($resultArray);
				print_r('</pre>');
					die();*/
					
					
					if(isset( $resultArray->cod ) && ( $resultArray->cod == 0 ) ){
						
						// Pedido
						$newPedido = new Pedidos;	
						$newPedido->id_estado_pedido = $estadoInicial;	
						$newPedido->id_user =  Auth::user()->id;						
						$newPedido->save();

						$ultimoPedido = Pedidos::where( 'id_estado_pedido', $estadoInicial )->where( 'id_user', Auth::user()->id)->orderBy('created_at', 'DESC')->limit(1)->get(); 
						$idPedido = $ultimoPedido[0]->id;			
						// Historial Pedido

						$newPedido = new PedidosHistorial;	
						$newPedido->id_pedido = $idPedido;	
						$newPedido->id_user =  Auth::user()->id;		
						$newPedido->id_estado_pedido = $estadoInicial;	
						$newPedido->save();


						$envioMod = array();									
						$enviosProcesadosError = array();

						foreach($resultArray->entity->listaEnvios as $preImposicion){
							
								$envioMod = Envios::find($preImposicion->idWeb);
							
								if( $preImposicion->estado == 'ERR' ){
									$flag_error = true;
									$enviosProcesadosError = $envioMod;		
								}else{								
									 $envioMod->id_estado = $estadoEnvio;
								}
								$envioMod->id_pedido = $idPedido;
								$envioMod->codigo_de_material_SAP = $preImposicion->codigoDeMaterialSAP;
								
								//Actualizar envio datos de Remitente pueden cambiarlos en cualquier momento
								$envioMod->tn						= '11111-'.$envioMod->destino_nombre.'-'.$envioMod->destino_direccion.'-'.$envioMod->destino_calle;
								$envioMod->logistica 				= 'oficio judicial';
								
							
								$envioMod->save();
							
								$envioMod->year_oficio				= $envioMod->destino_direccion;
							
								$envioMod->expe_oficio				= $envioMod->destino_nombre;
								
								$qsql = "exec dbo.[WEB_CAMARAS] @idCAMARA=".$envioMod->destino_calle;
								$camara= DB::select($qsql);
							
								$envioMod->camara_oficio			= $camara[0]->TITULO;
							
								$suc_origen = SucursalesController::getProvinciaById( $envioMod->origen_provincia );
								$envioMod->origen_provincia_nombre = $suc_origen["nombre"];
								$suc_destino = SucursalesController::getProvinciaById( $envioMod->destino_provincia );
								$envioMod->destino_provincia_nombre = $suc_destino["nombre"];
								$envioMod->estadoWeb = $preImposicion->estado;
								$envioMod->comentario = $preImposicion->comentario;
								$envioMod->tn = $preImposicion->tn;
								$enviosProcesados[] = $envioMod;								
						}
						if($flag_error){
								$msg = "WS validoPreimposiciones - Estado: ERROR " ;
								foreach($enviosProcesadosError as $envioProcesadoError){
									$msg .= " Descripcion: " . $envioProcesadoError["comentario"] ;
									$msg .= " Envio id : " . $envioProcesadoError["id"] ;
								}
								$usu_id = Auth::user()->id;											
								$objCom->auditar($request,$usu_id, "validaPreImposicion","PedidosController\\index",'{"user_id":"'.$usu_id.'"," error": "Estado ERROR" ,"msg":"'.$msg.'"}');							
						}
					}else{
						
						$error = 'Se produjo un error en la carga, volvé a intentarlo en unos minutos';									
						$msg = "WS validoPreimposiciones - Estado: ERROR  \n" ;
						$msg .=  $resultArray->msg . "\n";
						$msgLog = "WS validoPreimposiciones - Estado: ERROR ". $resultArray->msg;											
						$subj = "WS validoPreimposiciones";																
						$email = ParametroController::getParametro('MAIL_ERROR');	
						$email_CC = ParametroController::getParametro('MAIL_ERROR_CC');
						//mando mails 
						$user = '';
						if(	Auth::user()->id){
							$user = Auth::user();
							$usu_id = Auth::user()->id;	 
						}	
						CustomLogger::logError(50, $msgLog);
						//\Mail::to( $email )->cc( $email_CC )->send(new ErrorMail($user, $msg, $subj));
						// $objCom = new comunesController();	
						// $objCom->auditar($request,$usu_id, "validaPreImposicion - 02","PedidosController\\index",'{"user_id":"'.$usu_id.'"," error": "Estado ERROR" ,"msg":"'.$msg.'"}');
						//return redirect('/ck_envio')->with('warning', 'Hay un error en la carga del envío.'); 
						
	
						Envios::where([['id_user','=', Auth::user()->id]] )->whereIn('id_estado', [$estadoEnvio, $estadoEnvioEnProceso, $estadoEnvioMasivo])->update(['id_estado'=> $estadoDescartado]);
						
						return redirect('/dashboard')->with('warning', $error ); 
					}
									
					if(!$objCom->tieneDatos()){
						 return redirect('datosadicreq');
					}
					$enviosTable = new EnviosController();
					$sucursalesController = new SucursalesController;

					if(isset($enviosProcesados)){
						foreach($enviosProcesados as $key => $envioProcesado){
							if ( isset($plantas[$envioProcesado->origen_sucursal . "_I"])) // kb-156 - add line.
								$enviosProcesados[$key]->origen_sucursal_desc = $plantas[$envioProcesado->origen_sucursal . "_I"]->descripcion;
							else   // kb-156 - add line.
								$enviosProcesados[$key]->origen_sucursal_desc = "";  // kb-156 - add line.
						}
					}	
					
					
					if(count($enviosProcesados) > 0){
						$salida = $enviosTable->makeTableEnvios2($enviosProcesados,"","OFICIOS",$request);
						$cantidad_envios = COUNT($enviosProcesados);
					}else{
						//EL WS NO DEBERIA TRAER EL entity VACIA PERO EN CASO DE QUE SUCEDA SE EMITE UN MENSAJE
						//$salida = self::makeTableEnvios2($envios,"","CARGAR_ENVIO");
						$salida = 'No se pudieron obtener los Oficios, intentelo nuevamente.';
						$cantidad_envios = 0;
					}
			}else{					
					$salida = 'Sin Oficios cargados';
					$cantidad_envios = COUNT($envios);
			}
			$toleranciaPesoGramos = array();

			$toleranciaPesoMaximo = array();
			$toleranciaPorcentaje = array();
			$hash_toleranciaPesoGramos = array();
			
			// Obtengo URL
			$url = WSController::getWS('consultaTipoProductoCliente');
			$datosWS = ["nroClienteSap"=>(string)$nroCliente];	
			$resultWS = $ws->clientMetodPost($url, $datosWS);
			$resTipoProd = json_decode($resultWS);
			
			 // var_export($resTipoProd);
			 // die();
			
			$res_productos = array();
			if ( (isset($resTipoProd->entity)) && (isset($resTipoProd->entity->clienteResp)) ){
				$res_productos = $resTipoProd->entity->clienteResp;
			}
			$existeTipoEntregaLocker = false; // add line kb-93
			$tipoProductos = array(); 
			for ($i=0;$i<COUNT($res_productos);$i++){
				$objhash = new \stdClass();
				$objhash->codigoProducto = $res_productos[$i]->codigoProducto;
				$objhash->descripcionProd = $res_productos[$i]->descripcionProd;
				$objhash->pesoMax = (float)$res_productos[$i]->pesoMax;
				$objhash->tipoEntrega = $res_productos[$i]->tipoEntrega;
				$objhash->tolerancia = (float)$res_productos[$i]->tolerancia;
				$objhash->pesoMaximoPermitido = $this->getCalculoTolerancia($objhash->pesoMax,$objhash->tolerancia);
				if (!isset($hash_toleranciaPesoGramos[$objhash->codigoProducto . "_" . strtoupper($objhash->tipoEntrega)])){
					$tipoProductos[] = $objhash;
					$hash_toleranciaPesoGramos[$objhash->codigoProducto. "_" . strtoupper($objhash->tipoEntrega)] = "X";
				}
				$toleranciaPesoGramos[$objhash->codigoProducto . "_" . strtoupper($objhash->tipoEntrega)] = $objhash->pesoMaximoPermitido;
				$toleranciaPesoMaximo[$objhash->codigoProducto . "_" . strtoupper($objhash->tipoEntrega)] = $objhash->pesoMax;
				$toleranciaPorcentaje[$objhash->codigoProducto . "_" . strtoupper($objhash->tipoEntrega)] = $objhash->tolerancia;
				if ( strtoupper($objhash->tipoEntrega) == "LOCKER" && $existeTipoEntregaLocker == false ) { 
					$existeTipoEntregaLocker = true; 
				}
			}
			if(!isset($tipoProductos[0])){
				return redirect('/')->with('warning', 'Se ha terminado la sesión');	
			}
			$maximo_altura = ParametroController::getParametro('MAXIMO_PERMITIDO_ALTURA_ENVIO');
			$maximo_ancho  = ParametroController::getParametro('MAXIMO_PERMITIDO_ANCHO_ENVIO');
			$maximo_largo  = ParametroController::getParametro('MAXIMO_PERMITIDO_LARGO_ENVIO');
			$maximo_laa    = ParametroController::getParametro('MAXIMO_PERMITIDO_LARGO_ANCHO_ALTO');
			
			//	var_export($tipoProductos);
			//	die();
		
			$qsql = "exec dbo.[WEB_CAMARAS] ";
			$camara= DB::select($qsql);
				
			for ($i=0;$i<COUNT($camara);$i++){
				$camaras[$i] = array(
					"ID"		 =>$camara[$i]->ID,
					"TITULO"	 =>$camara[$i]->TITULO
				);
			};

			$chatbot = ParametroController::getParametro('CHATBOT_VISIBLE');

			return view('oficios.oficios', [
				'envios' => $enviosProcesados,
				'provincias' => $sucursalesController->provincias(),
				'sucursales' => $sucursalesImpo["sucursales"], 
				'tabla' => $salida,
				'origen_nombre' => $razonSocial,
				'datos_facturacion' => $datos[0],
				'cant_envios' => $cantidad_envios,
				'modals' => $this->getModals("0",["size"=>"LARGE"]),
				'criterio_sucursal' => $criterio_sucursal,
				'criterio_provincia' => $criterio_provincia,
				'provincia_origen' => $provincia_origen,
				'localidad_origen' => $localidad_origen,
				'sucursal_origen'  => $sucursal_origen,
				'tolerancia' => $toleranciaPesoGramos,
				'toleranciaPesoMaximo' => $toleranciaPesoMaximo,
				'toleranciaPorcentaje' => $toleranciaPorcentaje,
				'tipoProductos' => $tipoProductos,
				'carga_limite'=> $limite,
				'maximo_altura' => $maximo_altura,
				'maximo_ancho'  => $maximo_ancho,
				'maximo_largo'  => $maximo_largo,
				'maximo_laa'  => $maximo_laa,
				'flagF5' => $flagF5,
				'existeTipoEntregaLocker' => $existeTipoEntregaLocker,
				'camaras' => $camaras,
				'chatbot' => $chatbot
			]);						
	}



	public function cargaListado(){
		$usu_id = Auth::id();
		
		//Valida si el usuario esta logueado
		$userController = new \App\Http\Controllers\UserController();	
		
		if ( (!isset($usu_id)) || ($userController->loginCheck() == false) ){
			return redirect('logout'); 
		} else 	{
					$objCom = new comunesController();					
					$goback = "dashboard";
					$gobacktxt = "Volver";
					$name = Route::currentRouteName();
					$estados = array();
					$extradata = array("size"=>"SMALL");
					$provincias = array();
					if ($name == "CONSULTAS") {
						$template = "envio.formlistado"; 
						$titulo_menu = "envios_consultas"; 
						$estados = DB::table('estados_envios')->where(([['habilitado','=',1]]))->whereIn('estado',['loaded' , 'cancel' , 'preimpo', 'archive'])->orderBy('descripcion', 'asc')->get();
						$sucursalesController = new SucursalesController;
						$provincias = $sucursalesController->provincias();
					}
					if ($name == "OPERACIONES") { 
						$template = "envio.formoperaciones";
						$titulo_menu = "envios_operaciones";
						$sucursalesController = new SucursalesController;
						$provincias = $sucursalesController->provincias();
					}
					if ($name == "CANCELADOS") { 
						$template = "envio.formcancelados"; 
						$titulo_menu = "envios_cancelados"; 
					}
					if ($name == "COMPROBANTES") {
						$template = "envio.formcomprobantes"; 
						$titulo_menu = "factura";						
					}
					if ($name == "COMPROBANTES_CLIENTES") { // kb-80 add if
						$template = "envio.formcomprobantesclientes"; 
						$titulo_menu = "factura";						
					}
					if ($name == "SEGUIMIENTOS") {
						$template = "envio.formseguimientos"; 
						$titulo_menu = "envios_seguimientos";
						$extradata["size"] = "LARGE";
						if(!$objCom->tieneDatos()){
							 return redirect('datosadicreq'); 
						}
					}
					if ($name == "ARCHIVADOS") { 
						$template = "envio.formarchivados"; 
						$titulo_menu = "envios_archivados"; 
					}
					
					if ($name == "ENVIOSCHILDS") {
						$pedidosController = new PedidosController();
						$pedidosController->abandonarPedidosPendientes();
						$template = "envio.formchilds"; 
						$titulo_menu = "envios_childs";
						$extradata["size"] = "LARGE";
					}
					if ($name == "ENVARCHIVADOS") {
						$template = "envio.formenvarchivados"; 
						$titulo_menu = "envios_archivados"; 
						$sucursalesController = new SucursalesController;
						$provincias = $sucursalesController->provincias();
					}
					$resmenu = $objCom->getMenu($usu_id,$titulo_menu);
					return view($template, [
						'estados' => $estados,
						'provincias' => $provincias,
						'titulo' => iconv("UTF-8", "ISO-8859-1",$resmenu["TITULO"]), // add iconv kb-144
						'modals' => $this->getModals("",$extradata),
						'goback' => $goback,
						'gobacktxt' => $gobacktxt
					]);
				}
	}
	public function makeTableListadoEnvios($template = "", $envios = "", $totalpaginas = "0", $pagina_actual = "0", $sortc = "ID", $sortr = "0") {
		return view($template, [
				'envios' => $envios,
				'totalpaginas' => $totalpaginas,
				'pagina_actual' => $pagina_actual,
				'sortc' => $sortc,
				'sortr' => $sortr
			]); 
    }
	public function getListado(Request $request){
		$salida = "";
		$usu_id = Auth::id();
		
		//Valida si el usuario esta logueado
		$userController = new \App\Http\Controllers\UserController();	
		
		if ( (!isset($usu_id)) || ($userController->loginCheck() == false) ){
			$salida = "<span class='commentMSG' >Error, ingrese nuevamente al sistema.<span>";
		} else 	{
					$name = Route::currentRouteName();
					if ($name == "CONSULTAS"){
						if  ( ( (!isset($request->fdesde)) || ($request->fdesde == "") ) && ( (!isset($request->fhasta)) || ($request->fhasta == "") ) && ( (!isset($request->tn)) || ($request->tn == "") ) && ( (!isset($request->destino_nombre)) || ($request->destino_nombre == "") ) ){
							$salida = "<span class='commentMSG' >Error, debe ingresar al menos un valor de filtros.<span>";
						} else 	{
									$registros_por_pagina = "100";
									if ( (isset($request->paginado)) && ($request->paginado != "") )
									$registros_por_pagina = $request->paginado;
									$pag = (isset($request->pag))?$request->pag:"0";
									$sortc = (isset($request->sortc))?$request->sortc:"ID";
									$sortr = (isset($request->sortr))?$request->sortr:"0";
									
									$objCom = new comunesController();
									$objSucCon = new SucursalesController();
									$filtro = " @pSALIDA = 'CONSULTAS', @pUSU_ID = " . $usu_id . ",";
									$objSucCon->fillZonasTMP($request, $usu_id); //LLENO LAS TEMPORALES PARA PODER USARLAS
									if (isset($request->fdesde))  $filtro .= " @pFECHA_ALTA_DESDE = '" . $objCom->treatStrDate($request->fdesde, "DD/MM/AAAA","AAAA-MM-DD") . "',";
									if (isset($request->fhasta))  $filtro .= " @pFECHA_ALTA_HASTA = '" . $objCom->treatStrDate($request->fhasta, "DD/MM/AAAA","AAAA-MM-DD") . "',";
									if (isset($request->tn) && $request->tn != NULL) $filtro .= " @pTN = '" . $objCom->treatStr($request->tn) . "',";
									if (isset($request->provincia_orig)) $filtro .= " @pPROVINCIA_ORIG = " . $objCom->treatStr($request->provincia_orig) . ",";
									if (isset($request->provincia_dest)) $filtro .= " @pPROVINCIA_DEST = " . $objCom->treatStr($request->provincia_dest) . ",";
									if (isset($request->sucu_orig)) $filtro .= " @pSUCU_ORIG = " . $objCom->treatStr($request->sucu_orig) . ",";
									if (isset($request->sucu_dest)) $filtro .= " @pSUCU_DEST = " . $objCom->treatStr($request->sucu_dest) . ",";
									if (isset($request->destino_nombre)) $filtro .= " @pDESTINATARIO = '" . $objCom->treatStr($request->destino_nombre) . "',";
									$filtro = substr($filtro,0,(strlen($filtro)-1));
									$sqlfilter = " @pag = " . $pag . ", @sortc = '" . $sortc . "', @sortr = " . $sortr . ", @paginado = " . $registros_por_pagina . "," . $filtro;
									
									$qsql0 = "exec dbo.[WEB_ENVIOS_LISTADO] @pTIPO = 'COUNT', " . $sqlfilter;
									$restotalpaginas = DB::select($qsql0);									
									if ( (isset($restotalpaginas[0]->ERROR)) && ($restotalpaginas[0]->ERROR == "1") ){
										$salida = "<span class='commentMSG' >" . $restotalpaginas[0]->MSG . "<span>";
									} else {
											$totalpaginas = ((int) $restotalpaginas[0]->PAGINAS);
											$qsql = "exec dbo.[WEB_ENVIOS_LISTADO] @pTIPO = 'QUERY', " . $sqlfilter;
											//var_dump($qsql); //die();
											$listados = DB::select($qsql);
											if (isset($listados[0]->ERROR)){
												$salida = "<span class='commentMSG' >" . $listados[0]->MSG;
											} else 	{
													$objRepo = new EnviosRepositorioController();
													//SE EVITA LLAMAR AL WEBSERVICE POR EL COSTO BENEFICIO DE LLAMAR A UN WS PARA OBTENER UNA COLUMNA
													//$listados = $objRepo->setEstadosEnviosRepo($listados);
													$pagina_actual = (int) $pag;
													$salida = $this->makeTableListadoEnvios('envio.tabla_listadoenvios',$listados,$totalpaginas,$pagina_actual,$sortc,$sortr); 
													}
									}
								}
					}
					if ($name == "CONSULTASDASHBOARD"){
						$registros_por_pagina = "10000";
						$pCantMaxDashBoard = ParametroController::getParametro('CANTREGENVIOSDASHBOARD');
						
						if ( (isset($pCantMaxDashBoard)) && ($pCantMaxDashBoard != "") )
						$registros_por_pagina = $pCantMaxDashBoard;
						$pag = (isset($request->pag))?$request->pag:"0";
						$sortc = (isset($request->sortc))?$request->sortc:"ID";
						$sortr = (isset($request->sortr))?$request->sortr:"0";
						
						$objCom = new comunesController();
						$objSucCon = new SucursalesController();
						$filtro = " @pSALIDA = 'CONSULTASDASHBOARD', @pUSU_ID = " . $usu_id . ",";
						$objSucCon->fillZonasTMP($request, $usu_id); //LLENO LAS TEMPORALES PARA PODER USARLAS
						if (isset($request->fdesde))  $filtro .= " @pFECHA_ALTA_DESDE = '" . $objCom->treatStrDate($request->fdesde, "DD/MM/AAAA","AAAA-MM-DD") . "',";
						if (isset($request->fhasta))  $filtro .= " @pFECHA_ALTA_HASTA = '" . $objCom->treatStrDate($request->fhasta, "DD/MM/AAAA","AAAA-MM-DD") . "',";
						if (isset($request->tn) && $request->tn != NULL) $filtro .= " @pTN = '" . $objCom->treatStr($request->tn) . "',";
						if (isset($request->provincia_orig)) $filtro .= " @pPROVINCIA_ORIG = " . $objCom->treatStr($request->provincia_orig) . ",";
						if (isset($request->provincia_dest)) $filtro .= " @pPROVINCIA_DEST = " . $objCom->treatStr($request->provincia_dest) . ",";
						if (isset($request->sucu_orig)) $filtro .= " @pSUCU_ORIG = " . $objCom->treatStr($request->sucu_orig) . ",";
						if (isset($request->sucu_dest)) $filtro .= " @pSUCU_DEST = " . $objCom->treatStr($request->sucu_dest) . ",";
						if (isset($request->destino_nombre)) $filtro .= " @pDESTINATARIO = '" . $objCom->treatStr($request->destino_nombre) . "',";
						$filtro = substr($filtro,0,(strlen($filtro)-1));
						$sqlfilter = " @pag = " . $pag . ", @sortc = '" . $sortc . "', @sortr = " . $sortr . ", @paginado = " . $registros_por_pagina . "," . $filtro;
						$qsql0 = "exec dbo.[WEB_ENVIOS_LISTADO] @pTIPO = 'COUNT', " . $sqlfilter;
						$restotalpaginas = DB::select($qsql0);									
						if ( (isset($restotalpaginas[0]->ERROR)) && ($restotalpaginas[0]->ERROR == "1") ){
							$salida = "<span class='commentMSG' >" . $restotalpaginas[0]->MSG . "<span>";
							$salida = '{"error":"1","msg":"'. $salida . '  "}';
						} else {
								$totalpaginas = ((int) $restotalpaginas[0]->PAGINAS);
								$qsql = "exec dbo.[WEB_ENVIOS_LISTADO] @pTIPO = 'QUERY', " . $sqlfilter;
								//var_dump($qsql); die();
								
							
								$listados = DB::select($qsql);
								if (isset($listados[0]->ERROR)){
									$salida = "<span class='commentMSG' >" . $listados[0]->MSG . "</span>";
									$salida = '{"error":"1","msg":"'. $salida . '  "}';
								} else 	{
										$objRepo = new EnviosRepositorioController();
										$listados = $objRepo->setEstadoRepo($listados);
										//var_dump($listados); die();
										//SE EVITA LLAMAR AL WEBSERVICE POR EL COSTO BENEFICIO DE LLAMAR A UN WS PARA OBTENER UNA COLUMNA
										//$listados = $objRepo->setEstadosEnviosRepo($listados,true,true); //Evito los caducados y cancelados
										/*
										$pagina_actual = (int) $pag;
										$salida = $this->makeTableListadoEnvios('envio.tabla_listado_operacionesdashboard',$listados,$totalpaginas,$pagina_actual,$sortc,$sortr); 
										*/
										$salida = $this->enviosToJson($listados);
										}
						}
					}
					if ($name == "CONSULTARECLAMOS"){
						$registros_por_pagina = "10000";
						$pag = (isset($request->pag))?$request->pag:"0";
						$sortc = (isset($request->sortc))?$request->sortc:"ID";
						$sortr = (isset($request->sortr))?$request->sortr:"0";
						
						$objCom = new comunesController();
						$objSucCon = new SucursalesController();
						$filtro = " @pSALIDA = 'OPERACIONES', @pUSU_ID = " . $usu_id . ",";
						$objSucCon->fillZonasTMP($request, $usu_id); //LLENO LAS TEMPORALES PARA PODER USARLAS
						if (isset($request->fdesde))  $filtro .= " @pFECHA_ALTA_DESDE = '" . $objCom->treatStrDate($request->fdesde, "DD/MM/AAAA","AAAA-MM-DD") . "',";
						if (isset($request->fhasta))  $filtro .= " @pFECHA_ALTA_HASTA = '" . $objCom->treatStrDate($request->fhasta, "DD/MM/AAAA","AAAA-MM-DD") . "',";
						if (isset($request->tn) && $request->tn != NULL) $filtro .= " @pTN = '" . $objCom->treatStr($request->tn) . "',";
						if (isset($request->provincia_orig)) $filtro .= " @pPROVINCIA_ORIG = " . $objCom->treatStr($request->provincia_orig) . ",";
						if (isset($request->provincia_dest)) $filtro .= " @pPROVINCIA_DEST = " . $objCom->treatStr($request->provincia_dest) . ",";
						if (isset($request->sucu_orig)) $filtro .= " @pSUCU_ORIG = " . $objCom->treatStr($request->sucu_orig) . ",";
						if (isset($request->sucu_dest)) $filtro .= " @pSUCU_DEST = " . $objCom->treatStr($request->sucu_dest) . ",";
						if (isset($request->destino_nombre)) $filtro .= " @pDESTINATARIO = '" . $objCom->treatStr($request->destino_nombre) . "',";
						$filtro = substr($filtro,0,(strlen($filtro)-1));
						$sqlfilter = " @pag = " . $pag . ", @sortc = '" . $sortc . "', @sortr = " . $sortr . ", @paginado = " . $registros_por_pagina . "," . $filtro;
						$qsql0 = "exec dbo.[WEB_ENVIOS_LISTADO] @pTIPO = 'COUNT', " . $sqlfilter;
						$restotalpaginas = DB::select($qsql0);									
						if ( (isset($restotalpaginas[0]->ERROR)) && ($restotalpaginas[0]->ERROR == "1") ){
							$salida = "<span class='commentMSG' >" . $restotalpaginas[0]->MSG . "<span>";
							$salida = '{"error":"1","msg":"'. $salida . '  "}';
						} else {
								$totalpaginas = ((int) $restotalpaginas[0]->PAGINAS);
								$qsql = "exec dbo.[WEB_ENVIOS_LISTADO] @pTIPO = 'QUERY', " . $sqlfilter;
								//var_dump($qsql); //die();
								$listados = DB::select($qsql);
								if (isset($listados[0]->ERROR)){
									$salida = "<span class='commentMSG' >" . $listados[0]->MSG . "</span>";
									$salida = '{"error":"1","msg":"'. $salida . '  "}';
								} else 	{
										$objRepo = new EnviosRepositorioController();
										$listados = $objRepo->setEstadoRepo($listados); 
										$salida = $this->enviosToJson($listados);
										}
						}
					}
					if ($name == "OPERACIONES"){
						$registros_por_pagina = "100";
						$pag = (isset($request->pag))?$request->pag:"0";
						$sortc = (isset($request->sortc))?$request->sortc:"ID";
						$sortr = (isset($request->sortr))?$request->sortr:"0";
						
						$objCom = new comunesController();
						$objSucCon = new SucursalesController();
						$filtro = " @pSALIDA = 'OPERACIONES', @pUSU_ID = " . $usu_id . ",";
						$objSucCon->fillZonasTMP($request, $usu_id); //LLENO LAS TEMPORALES PARA PODER USARLAS
						if (isset($request->fdesde))  $filtro .= " @pFECHA_ALTA_DESDE = '" . $objCom->treatStrDate($request->fdesde, "DD/MM/AAAA","AAAA-MM-DD") . "',";
						if (isset($request->fhasta))  $filtro .= " @pFECHA_ALTA_HASTA = '" . $objCom->treatStrDate($request->fhasta, "DD/MM/AAAA","AAAA-MM-DD") . "',";
						if (isset($request->tn) && $request->tn != NULL) $filtro .= " @pTN = '" . $objCom->treatStr($request->tn) . "',";
						if (isset($request->provincia_orig)) $filtro .= " @pPROVINCIA_ORIG = " . $objCom->treatStr($request->provincia_orig) . ",";
						if (isset($request->provincia_dest)) $filtro .= " @pPROVINCIA_DEST = " . $objCom->treatStr($request->provincia_dest) . ",";
						if (isset($request->sucu_orig)) $filtro .= " @pSUCU_ORIG = " . $objCom->treatStr($request->sucu_orig) . ",";
						if (isset($request->sucu_dest)) $filtro .= " @pSUCU_DEST = " . $objCom->treatStr($request->sucu_dest) . ",";
						if (isset($request->destino_nombre)) $filtro .= " @pDESTINATARIO = '" . $objCom->treatStr($request->destino_nombre) . "',";
						
						$filtro = substr($filtro,0,(strlen($filtro)-1));
						$objSucCon->fillZonasTMP($request, $usu_id); //LLENO LAS TEMPORALES PARA PODER USARLAS
												
						$sqlfilter = " @pag = " . $pag . ", @sortc = '" . $sortc . "', @sortr = " . $sortr . ", @paginado = " . $registros_por_pagina . "," . $filtro;
						$qsql0 = "exec dbo.[WEB_ENVIOS_LISTADO] @pTIPO = 'COUNT', " . $sqlfilter;
						$restotalpaginas = DB::select($qsql0);
						if ( (isset($restotalpaginas[0]->ERROR)) && ($restotalpaginas[0]->ERROR == "1") ){
							$salida = "<span class='commentMSG' >" . $restotalpaginas[0]->MSG . "<span>";
						} else {
								$totalpaginas = ((int) $restotalpaginas[0]->PAGINAS);
								$qsql = "exec dbo.[WEB_ENVIOS_LISTADO] @pTIPO = 'QUERY', " . $sqlfilter;
								$listados = DB::select($qsql);
								if (isset($listados[0]->ERROR)){
									$salida = "<span class='commentMSG' >" . $listados[0]->MSG;
								} else 	{
									$pagina_actual = (int) $pag;
									$objRepo = new EnviosRepositorioController();
									$listados = $objRepo->setEstadoRepo($listados); 
									//SE EVITA LLAMAR AL WEBSERVICE POR EL COSTO BENEFICIO DE LLAMAR A UN WS PARA OBTENER UNA COLUMNA
									//$listados = $objRepo->setEstadosEnviosRepo($listados,true,true); //Evito los caducados y cancelados
									$salida = $this->makeTableListadoEnvios('envio.tabla_listado_operaciones',$listados,$totalpaginas,$pagina_actual,$sortc,$sortr); 
								}
						}
					}
					if ($name == "CANCELADOS"){
						$registros_por_pagina = "100";
						$pag = (isset($request->pag))?$request->pag:"0";
						$sortc = (isset($request->sortc))?$request->sortc:"ID";
						$sortr = (isset($request->sortr))?$request->sortr:"0";
						
						$objCom = new comunesController();
						$objSucCon = new SucursalesController();
						$filtro = " @pSALIDA = 'CANCELADOS', @pUSU_ID = " . $usu_id;
						$objSucCon->fillZonasTMP($request, $usu_id); //LLENO LAS TEMPORALES PARA PODER USARLAS
												
						$sqlfilter = " @pag = " . $pag . ", @sortc = '" . $sortc . "', @sortr = " . $sortr . ", @paginado = " . $registros_por_pagina . "," . $filtro;
						$qsql0 = "exec dbo.[WEB_ENVIOS_LISTADO] @pTIPO = 'COUNT', " . $sqlfilter;
						$restotalpaginas = DB::select($qsql0);
						if ( (isset($restotalpaginas[0]->ERROR)) && ($restotalpaginas[0]->ERROR == "1") ){
							$salida = "<span class='commentMSG' >" . $restotalpaginas[0]->MSG . "<span>";
						} else {
								$totalpaginas = ((int) $restotalpaginas[0]->PAGINAS);
								$qsql = "exec dbo.[WEB_ENVIOS_LISTADO] @pTIPO = 'QUERY', " . $sqlfilter;
								$listados = DB::select($qsql);
								if (isset($listados[0]->ERROR)){
									$salida = "<span class='commentMSG' >" . $listados[0]->MSG;
								} else 	{
										$pagina_actual = (int) $pag;
										$objRepo = new EnviosRepositorioController();
										$listados = $objRepo->setEstadosEnviosRepo($listados,false,true,true); //Solo traigo cancelados
										$salida = $this->makeTableListadoEnvios('envio.tabla_listado_cancelados',$listados,$totalpaginas,$pagina_actual,$sortc,$sortr); 
										}
						}
					}
					if ($name == "COMPROBANTES"){
						$objCom = new comunesController();
						$clienteWS = new WSController();
						$usuarioPadre = $objCom->devolverPadre();
						$nroCliente = $usuarioPadre->extradata->nroCliente;
						$datosWS = ["nroCliente" => $nroCliente];
						
						if ( (isset($request->maxrecords)) && ($request->maxrecords == "1") ){
							$cantidad = ParametroController::getParametro('CANTREGISTROMAXCOMPROBANTES');
							$datosWS["cantidad"] = $cantidad;
						} else 	{
								$datosWS["fechaDesde"] = $objCom->treatStrDate($request->fechaDesde, "DD/MM/AAAA","AAAA-MM-DD");
								$datosWS["fechaHasta"] = $objCom->treatStrDate($request->fechaHasta, "DD/MM/AAAA","AAAA-MM-DD");
								}
						
						//var_dump($datosWS); die();
						$consultarFacturas = WSController::getWS('consultarFacturas');
						$url = $consultarFacturas;
						$json = $clienteWS->clientMetod($url, $datosWS, "POST");
						$resJson = json_decode($json, true);
						
						//var_dump($resJson); die();
						
						if ( (isset($resJson->cod) && $resJson->cod != "0") || (isset($resJson["cod"]) && $resJson["cod"] != "0") ){
							$salida = "Error al intentar llamar al proceso.";
							$salida = '{"error":"1","msg":"'. $salida . '  "}';							
						} else 	{
									$comprobantes = array();									
									if ( (isset($resJson["entity"])) && (isset($resJson["entity"]["facturas"])) ){
										
										$comprobantes = $resJson["entity"]["facturas"];
										if (COUNT($comprobantes) == 0){
											$salida = "Usted no posee comprobantes para ese rango de fechas.";
											$salida = '{"error":"1","msg":"'. $salida . '  "}';	
										} else 	{
													$salidajs = "[ ";
													for ($i=0;$i<COUNT($comprobantes);$i++){
														
														$monto = trim($comprobantes[$i]["monto"]);
														$negativo = "-";
														if (strpos($monto,"-") === false) 
														$negativo = "";
														$monto = str_replace('$',"",$monto);
														$montoreal = $monto;
														$montoreal = str_replace('-',"",$montoreal);
														$montoreal = str_replace('(',"",$montoreal);
														$montoreal = str_replace(')',"",$montoreal);
														$montoreal = str_replace(',',".",$montoreal);
														$fecha = $objCom->treatStrDate($comprobantes[$i]["fechaHoraDocumento"], "DD.MM.AAAA","DD/MM/AAAA");
														$fechareal = $objCom->treatStrDate($fecha, "DD/MM/AAAA","AAAA-MM-DD");
														$comprobantes[$i]["fechaHoraDocumento"] = $fecha;

														$nroLegalFactura = trim($comprobantes[$i]["nroLegalFactura"]);
														$nroLegalFactura = str_replace('"',"",$nroLegalFactura);
														$nroLegalFactura = str_replace("'","",$nroLegalFactura);
														
														$nroDocSAP = trim($comprobantes[$i]["nroDocSAP"]);
														$nroDocSAP = str_replace('"',"",$nroDocSAP);
														$nroDocSAP = str_replace("'","",$nroDocSAP);
														
														$salidajs .= "{";
														$salidajs .= '"nroLegalFactura":"' . $objCom->treatStr($nroLegalFactura) . '",';
														$salidajs .= '"nroDocSAP":"' . $objCom->treatStr($nroDocSAP) . '",';
														$salidajs .= '"fechaHoraDocumento":"' . trim($objCom->treatStr($fecha)) . '",';
														$salidajs .= '"fechaHoraDocumentoreal":"' . trim($objCom->treatStr($fechareal)) . '",';
														$salidajs .= '"horaDocumento":"' . trim($objCom->treatStr($comprobantes[$i]["horaDocumento"])) . '",';
														$salidajs .= '"tipoDocumento":"' . trim($objCom->treatStr($comprobantes[$i]["tipoDocumento"])) . '",';
														$salidajs .= '"montoreal":' . $negativo . trim($objCom->only09Dot($montoreal)) . ',';
														$salidajs .= '"monto":"' . trim($objCom->treatStr($monto)) . '"';
														$salidajs .= "},";
														
													}
													$salidajs = substr($salidajs,0,strlen($salidajs)-1);
													$salidajs .= "]";
													$salida = $salidajs;	
												}	
										
									} else 	{
												$salida = "Error al intentar obtener los comprobantes, intentelo nuevamente.";
												$salida = '{"error":"1","msg":"'. $salida . '  "}';	
											}
						}
					}
					if ($name == "SEGUIMIENTOS"){
						$registros_por_pagina = "100";
						$pag = (isset($request->pag))?$request->pag:"0";
						$sortc = (isset($request->sortc))?$request->sortc:"ID";
						$sortr = (isset($request->sortr))?$request->sortr:"0";
						
						$objCom = new comunesController();
						$objSucCon = new SucursalesController();
						$filtro = " @pSALIDA = 'SEGUIMIENTOS', @pUSU_ID = " . $usu_id;
						$objSucCon->fillZonasTMP($request, $usu_id); //LLENO LAS TEMPORALES PARA PODER USARLAS
												
						$sqlfilter = " @pag = " . $pag . ", @sortc = '" . $sortc . "', @sortr = " . $sortr . ", @paginado = " . $registros_por_pagina . "," . $filtro;
						$qsql0 = "exec dbo.[WEB_ENVIOS_LISTADO] @pTIPO = 'COUNT', " . $sqlfilter;
						$restotalpaginas = DB::select($qsql0);
						if ( (isset($restotalpaginas[0]->ERROR)) && ($restotalpaginas[0]->ERROR == "1") ){
							$salida = "<span class='commentMSG' >" . $restotalpaginas[0]->MSG . "<span>";
						} else {
								$totalpaginas = ((int) $restotalpaginas[0]->PAGINAS);
								$qsql = "exec dbo.[WEB_ENVIOS_LISTADO] @pTIPO = 'QUERY', " . $sqlfilter;
								$listados = DB::select($qsql);
								if (isset($listados[0]->ERROR)){
									$salida = "<span class='commentMSG' >" . $listados[0]->MSG;
								} else 	{
										$pagina_actual = (int) $pag;
										//$salida = $this->makeTableListadoEnvios('envio.tabla_listado_operaciones',$listados,$totalpaginas,$pagina_actual,$sortc,$sortr) . "<br>" . $qsql; 
										$salida = $this->makeTableListadoEnvios('envio.tabla_listado_seguimiento',$listados,$totalpaginas,$pagina_actual,$sortc,$sortr); 
										}
						}
					}
					if ($name == "ARCHIVADOS"){
						$registros_por_pagina = "100";
						$pag = (isset($request->pag))?$request->pag:"0";
						$sortc = (isset($request->sortc))?$request->sortc:"ID";
						$sortr = (isset($request->sortr))?$request->sortr:"0";
						
						$objCom = new comunesController();
						$objSucCon = new SucursalesController();
						$filtro = " @pSALIDA = 'ARCHIVADOS', @pUSU_ID = " . $usu_id;
						$objSucCon->fillZonasTMP($request, $usu_id); //LLENO LAS TEMPORALES PARA PODER USARLAS
												
						$sqlfilter = " @pag = " . $pag . ", @sortc = '" . $sortc . "', @sortr = " . $sortr . ", @paginado = " . $registros_por_pagina . "," . $filtro;
						$restotalpaginas = $this->getTotalEnviosArchivados($request,$usu_id);
						
						if ( (isset($restotalpaginas[0]->ERROR)) && ($restotalpaginas[0]->ERROR == "1") ){
							$salida = "<span class='commentMSG' >" . $restotalpaginas[0]->MSG . "<span>";
						} else {
								$totalpaginas = ((int) $restotalpaginas[0]->PAGINAS);
								$qsql = "exec dbo.[WEB_ENVIOS_LISTADO] @pTIPO = 'QUERY', " . $sqlfilter;
								$listados = DB::select($qsql);
								if (isset($listados[0]->ERROR)){
									$salida = "<span class='commentMSG' >" . $listados[0]->MSG;
								} else 	{
										$pagina_actual = (int) $pag;
										//$salida = $this->makeTableListadoEnvios('envio.tabla_listado_operaciones',$listados,$totalpaginas,$pagina_actual,$sortc,$sortr) . "<br>" . $qsql; 
										$salida = $this->makeTableListadoEnvios('envio.tabla_listado_guardados',$listados,$totalpaginas,$pagina_actual,$sortc,$sortr); 
										}
						}
					}
					if ($name == "ENVIOSCHILDS"){
						$registros_por_pagina = "100";
						$pag = (isset($request->pag))?$request->pag:"0";
						$sortc = (isset($request->sortc))?$request->sortc:"ID";
						$sortr = (isset($request->sortr))?$request->sortr:"0";
						
						$objCom = new comunesController();
						$objSucCon = new SucursalesController();
						$filtro = " @pUSU_ID = " . $usu_id;
						$objSucCon->fillZonasTMP($request, $usu_id); //LLENO LAS TEMPORALES PARA PODER USARLAS
												
						$sqlfilter = " @pag = " . $pag . ", @sortc = '" . $sortc . "', @sortr = " . $sortr . ", @paginado = " . $registros_por_pagina . "," . $filtro;
						$qsql0 = "exec dbo.[WEB_ENVIOS_LISTADO_HIJOS] @pTIPO = 'COUNT', " . $sqlfilter;
						$restotalpaginas = DB::select($qsql0);
						if ( (isset($restotalpaginas[0]->ERROR)) && ($restotalpaginas[0]->ERROR == "1") ){
							$salida = "<span class='commentMSG' >" . $restotalpaginas[0]->MSG . "<span>";
						} else {
								$totalpaginas = ((int) $restotalpaginas[0]->PAGINAS);
								$qsql = "exec dbo.[WEB_ENVIOS_LISTADO_HIJOS] @pTIPO = 'QUERY', " . $sqlfilter;
								
								$listados = DB::select($qsql);
								
								if (isset($listados[0]->ERROR)){
									$salida = "<span class='commentMSG' >" . $listados[0]->MSG;
								} else 	{
										$pagina_actual = (int) $pag;
										$salida = $this->makeTableListadoEnvios('envio.tabla_listado_childs',$listados,$totalpaginas,$pagina_actual,$sortc,$sortr); 
										}
						}
					}
					if ($name == "ENVARCHIVADOS"){
						$registros_por_pagina = "100";
						if ( (isset($request->paginado)) && ($request->paginado != "") )
						$registros_por_pagina = $request->paginado;
						$pag = (isset($request->pag))?$request->pag:"0";
						$sortc = (isset($request->sortc))?$request->sortc:"ID";
						$sortr = (isset($request->sortr))?$request->sortr:"0";
						$objCom = new comunesController();
						$objSucCon = new SucursalesController();
						$filtro = " @pSALIDA = 'ENVIOS_ARCHIVADOS', @pUSU_ID = " . $usu_id . ",";
						$objSucCon->fillZonasTMP($request, $usu_id); //LLENO LAS TEMPORALES PARA PODER USARLAS
						if (isset($request->fdesde))  $filtro .= " @pFECHA_ALTA_DESDE = '" . $objCom->treatStrDate($request->fdesde, "DD/MM/AAAA","AAAA-MM-DD") . "',";
						if (isset($request->fhasta))  $filtro .= " @pFECHA_ALTA_HASTA = '" . $objCom->treatStrDate($request->fhasta, "DD/MM/AAAA","AAAA-MM-DD") . "',";
						if (isset($request->tn) && $request->tn != NULL) $filtro .= " @pTN = '" . $objCom->treatStr($request->tn) . "',";
						if (isset($request->provincia_orig)) $filtro .= " @pPROVINCIA_ORIG = " . $objCom->treatStr($request->provincia_orig) . ",";
						if (isset($request->provincia_dest)) $filtro .= " @pPROVINCIA_DEST = " . $objCom->treatStr($request->provincia_dest) . ",";
						if (isset($request->sucu_orig)) $filtro .= " @pSUCU_ORIG = " . $objCom->treatStr($request->sucu_orig) . ",";
						if (isset($request->sucu_dest)) $filtro .= " @pSUCU_DEST = " . $objCom->treatStr($request->sucu_dest) . ",";
						if (isset($request->destino_nombre)) $filtro .= " @pDESTINATARIO = '" . $objCom->treatStr($request->destino_nombre) . "',";
						$filtro = substr($filtro,0,(strlen($filtro)-1));
						$sqlfilter = " @pag = " . $pag . ", @sortc = '" . $sortc . "', @sortr = " . $sortr . ", @paginado = " . $registros_por_pagina . "," . $filtro;
						$qsql0 = "exec dbo.[WEB_ENVIOS_LISTADO] @pTIPO = 'COUNT', " . $sqlfilter;
						$restotalpaginas = DB::select($qsql0);									
						if ( (isset($restotalpaginas[0]->ERROR)) && ($restotalpaginas[0]->ERROR == "1") ){
							$salida = "<span class='commentMSG' >" . $restotalpaginas[0]->MSG . "<span>";
						} else {
								$totalpaginas = ((int) $restotalpaginas[0]->PAGINAS);
								$qsql = "exec dbo.[WEB_ENVIOS_LISTADO] @pTIPO = 'QUERY', " . $sqlfilter;
								//var_dump($qsql); //die();
								$listados = DB::select($qsql);
								if (isset($listados[0]->ERROR)){
									$salida = "<span class='commentMSG' >" . $listados[0]->MSG;
								} else 	{
										$objRepo = new EnviosRepositorioController();
										$pagina_actual = (int) $pag;
										$salida = $this->makeTableListadoEnvios('envio.tabla_listadoenvarchivados',$listados,$totalpaginas,$pagina_actual,$sortc,$sortr); 
										}
						}
					}
				}				
		echo $salida;		
	}
	//Dato un resultset de un SP, retorna un string con formato array de json. [{"x":"x","y":"y"},{"x":"x","y":"y"},...]
	public function enviosToJson($penvios){
		$objCom = new comunesController();
		$salidajs = "[ ";
		
		if (isset($penvios) && $penvios != null){
			foreach($penvios as $envio){
				$salidajs .= "{";
				
				//EL ID SIEMPRE LO VA A TENER PERO POR LAS DUDAS PREGUNTAMOS
				$elID = "0";
				if ( (isset($envio->ID)) && ($envio->ID != null) )
					$elID = $envio->ID;
				$salidajs .= '"ID":' . $elID . ',';
				
				$ORIGEN_CALLE = "";
				if (isset($envio->ORIGEN_CALLE)){
				$ORIGEN_CALLE = $objCom->treatStr($envio->ORIGEN_CALLE);
				$salidajs .= '"ORIGEN_CALLE":"' . $ORIGEN_CALLE . '",';
				}
				
				$PROV_ORIGEN_NOMBRE = "";
				if (isset($envio->PROV_ORIGEN_NOMBRE)){
					$PROV_ORIGEN_NOMBRE = $objCom->treatStr($envio->PROV_ORIGEN_NOMBRE);
					$salidajs .= '"PROV_ORIGEN_NOMBRE":"' . $PROV_ORIGEN_NOMBRE . '",';
				}
				if (isset($envio->ORIGEN_SUCURSAL_NIS))
				$salidajs .= '"ORIGEN_SUCURSAL_NIS":"' . $objCom->treatStr($envio->ORIGEN_SUCURSAL_NIS) . '",';
			
				$ORIGEN_SUCURSAL_NOMBRE = "";
				if (isset($envio->ORIGEN_SUCURSAL_NOMBRE)){
				$ORIGEN_SUCURSAL_NOMBRE = $objCom->treatStr($envio->ORIGEN_SUCURSAL_NOMBRE);
				$salidajs .= '"ORIGEN_SUCURSAL_NOMBRE":"' . $ORIGEN_SUCURSAL_NOMBRE . '",';
				}
				
				$salidajs .= '"ORIGEN_PROV_SUCU_NOMBRE":"' . $PROV_ORIGEN_NOMBRE . " " . $ORIGEN_SUCURSAL_NOMBRE . '",';
				
				$PROV_DESTINO_NOMBRE = "";
				if (isset($envio->PROV_DESTINO_NOMBRE)){
				$PROV_DESTINO_NOMBRE = $objCom->treatStr($envio->PROV_DESTINO_NOMBRE);
				$salidajs .= '"PROV_DESTINO_NOMBRE":"' . $PROV_DESTINO_NOMBRE . '",';
				}
			
				if (isset($envio->DESTINO_SUCURSAL_NIS))
				$salidajs .= '"DESTINO_SUCURSAL_NIS":"' . $objCom->treatStr($envio->DESTINO_SUCURSAL_NIS) . '",';
			
				$DESTINO_SUCURSAL_NOMBRE = "";
				if (isset($envio->DESTINO_SUCURSAL_NOMBRE)){
				$DESTINO_SUCURSAL_NOMBRE = $objCom->treatStr($envio->DESTINO_SUCURSAL_NOMBRE);
				$salidajs .= '"DESTINO_SUCURSAL_NOMBRE":"' . $DESTINO_SUCURSAL_NOMBRE . '",';
				}
				
				$DESTINO_CALLE = "";
				if (isset($envio->DESTINO_CALLE)){
				$DESTINO_CALLE = $objCom->treatStr($envio->DESTINO_CALLE);
				$salidajs .= '"DESTINO_CALLE":"' . $DESTINO_CALLE . '",';
				}
				$ORIGEN = "";
				if (isset($envio->ORIGEN)){
					$ORIGEN = $objCom->treatStr($envio->ORIGEN);
					$salidajs .= '"ORIGEN":"' . $ORIGEN . '",';
				}
				
				$TIPO_ENTREGA = "";
				if (isset($envio->TIPO_ENTREGA)){
					$TIPO_ENTREGA = $objCom->treatStr($envio->TIPO_ENTREGA);
					$salidajs .= '"TIPO_ENTREGA":"' . $TIPO_ENTREGA . '",';
				}
				
				$DESTINO = "";
				if (isset($envio->DESTINO)){
					$DESTINO = $objCom->treatStr($envio->DESTINO);
					$salidajs .= '"DESTINO":"' . $DESTINO . '",';
				}
				$salidajs .= '"DESTINO_PROV_SUC_CALLE_NOMBRE":"' . $PROV_DESTINO_NOMBRE . " " . $DESTINO_SUCURSAL_NOMBRE . " " . $DESTINO_CALLE . " " . $DESTINO . '",';
				
				if (isset($envio->ESTADO_REPOSITORIO))
				$salidajs .= '"ESTADO_REPOSITORIO":"' . $objCom->treatStr($envio->ESTADO_REPOSITORIO) . '",';
			
			
				$estado_repo = "";
				if (isset($envio->ESTADO_REPO))
				$estado_repo = $envio->ESTADO_REPO;
				$salidajs .= '"ESTADO_REPO":"' . $estado_repo . '",'; //EL ESTADO REPO SE RETORNA DEL WS DE ULTIMO ESTADO DE REPOSITORIO
			
			
				if (isset($envio->TN))
				$salidajs .= '"TN":"' . $objCom->treatStr($envio->TN) . '",';
			
				if (isset($envio->FECHA_CREACION))
				$salidajs .= '"FECHA_CREACION":"' . $objCom->treatStr($envio->FECHA_CREACION) . '",';
			
				if (isset($envio->FECHA_CREACION_DDMMAAAA))
				$salidajs .= '"FECHA_CREACION_DDMMAAAA":"' . $objCom->treatStr($envio->FECHA_CREACION_DDMMAAAA) . '",';
			
				if (isset($envio->FECHA_CREACION_YYYYMMDDHHMMSS))
				$salidajs .= '"FECHA_CREACION_YYYYMMDDHHMMSS":"' . $objCom->treatStr($envio->FECHA_CREACION_YYYYMMDDHHMMSS) . '",';
			
				if (isset($envio->FECHA_CREACION_YYYYMMDD))
				$salidajs .= '"FECHA_CREACION_YYYYMMDD":"' . $objCom->treatStr($envio->FECHA_CREACION_YYYYMMDD) . '",';
						
				if (isset($envio->ESTADO_NOMBRE))
				$salidajs .= '"ESTADO_NOMBRE":"' . $objCom->treatStr($envio->ESTADO_NOMBRE) . '",';
			
				$ESTADO_CODIGO_DISABLE = "activo";
				$ESTADO_CODIGO = "";
				
				if (isset($envio->ESTADO_CODIGO)){
					$ESTADO_CODIGO = $objCom->treatStr($envio->ESTADO_CODIGO);
					$salidajs .= '"ESTADO_CODIGO":"' . $ESTADO_CODIGO . '",';
				}
				if ($ESTADO_CODIGO == "cancel")
				$ESTADO_CODIGO_DISABLE = "disabled";
				$salidajs .= '"ESTADO_CODIGO_DISABLE":"' . $ESTADO_CODIGO_DISABLE . '",';
				
				$largo = "0";
				if ( (isset($envio->LARGO)) && ($envio->LARGO != null) )
					$largo = trim($envio->LARGO);
				$salidajs .= '"LARGO":' . $largo . ',';
				
				$ancho = "0";
				if ( (isset($envio->ANCHO)) && ($envio->ANCHO != null) )
					$ancho = trim($envio->ANCHO);
				$salidajs .= '"ANCHO":' . $ancho . ',';
				
				$altura = "0";
				if ( (isset($envio->ALTURA)) && ($envio->ALTURA != null) )
					$altura = trim($envio->ALTURA);
				$salidajs .= '"ALTURA":' . $altura . ',';
		
				$peso = "0";
				if ( (isset($envio->PESO)) && ($envio->PESO != null) )
					$peso = trim($envio->PESO);
				$salidajs .= '"PESO":' . $peso . ',';
				
				if (isset($envio->USUARIO))
				$salidajs .= '"USUARIO":"' . $objCom->treatStr($envio->USUARIO) . '",';
			
				$salidajs = substr($salidajs,0,strlen($salidajs)-1);
				$salidajs .= "},";
			}
		}
		$salidajs = substr($salidajs,0,strlen($salidajs)-1);
		$salidajs .= "]";
		return $salidajs;
	}
	/*
	 * Cambiar el usuario a N envios
	 */	
	public function changeChilds(Request $request){
		if ( Auth::user() ){
			
			$usu_id = Auth::id();
			$objCom = new comunesController();
			
			if ( ($objCom->tienePermisos($usu_id, "changechilds", "0")) && ($objCom->esUsuarioPadre() == true) ) {
			   $pedidosController = new PedidosController();
			   $pedidosController->abandonarPedidosPendientes(); //RESETEO LOS ENVIOS EN DISTINTOS ESTADOS ANTES DE CONTROLAR ALGO
				$ids = $objCom->treatStr($request->ids);
				//$objCom->auditar($request,$usu_id, "created","EnviosController\\changeChilds",'{"nuevo usuario":"' . $usu_id .'","id":"'. $ids . '"}');
				$rescan = DB::select("exec dbo.[WEB_ENVIOS_SET_MAIN_USER] " . $usu_id . ", '" . $ids . "'");
				
				if ( (!isset($rescan[0]->ERROR)) || ($rescan[0]->ERROR == "1") ){
					$msg = (isset($rescan[0]->MSG))?$rescan[0]->MSG:"Error al cambiar el envio";
					echo '{"error":"1","msg":"'. $msg . '  "}';
				} else 	{
							echo '{"error":"0","msg":"'. $rescan[0]->MSG . '  "}';
						}
					
			} else 	{
						echo '{"error":"1","msg":"Error, no se puede realizar dicha acci&oacute;n."}';
					}
			
		} else	{
					echo '{"error":"1","msg":"Error, inicie sesi&oacute;n nuevamente en el sistema."}';
				}
	}
	public function getTotalEnviosArchivados($request = null, $usu_id = ""){
		if ($usu_id == "") $usu_id = Auth::id();
		$res = array();
		$objhash = new \stdClass();
		$objhash->ERROR = "0";
		$objhash->MSG = "OK";
		$objhash->PAGINAS = 0;
		$objhash->TOTAL = 0;
		
		if (!isset($usu_id)){
			$objhash->ERROR = "1";
			$objhash->MSG = "Su sesion ha expirado.";
			$res[0] = $objhash;
		} else 	{
					$filtro = " @pSALIDA = 'ARCHIVADOS', @pUSU_ID = " . $usu_id;
					$objSucCon = new SucursalesController();
					$objSucCon->fillZonasTMP($request, $usu_id); //LLENO LAS TEMPORALES PARA PODER USARLAS
					$sqlfilter = " @pag = 0, @sortc = 'ID', @sortr = 0, @paginado = 100," . $filtro;
					$qsql0 = "exec dbo.[WEB_ENVIOS_LISTADO] @pTIPO = 'COUNT', " . $sqlfilter;
					$restotalpaginas = DB::select($qsql0);
					if ( (isset($restotalpaginas[0]->ERROR)) && ($restotalpaginas[0]->ERROR == "1") ){
						$objhash->ERROR = "1";
						$objhash->MSG = $restotalpaginas[0]->MSG;
						$res[0] = $objhash;
					} else 	{
								$objhash->PAGINAS = ((int) $restotalpaginas[0]->PAGINAS);
								$objhash->TOTAL = $restotalpaginas[0]->TOTAL;
								$res[0] = $objhash;
							}
				}
		return $res;
	}
	public function getTotalEnviosPendientesGrafico($request = null, $usu_id = ""){
		if ($usu_id == "") $usu_id = Auth::id();
		$res = array();
		$objhash = new \stdClass();
		$objhash->ERROR = "0";
		$objhash->MSG = "OK";
		$objhash->TOTAL = 0;
		
		if (!isset($usu_id)){
			$objhash->ERROR = "1";
			$objhash->MSG = "Su sesion ha expirado.";
			$res[0] = $objhash;
		} else 	{
					$qsql0 = "exec dbo.[WEB_ENVIOS_PENDIENTES_GRAFICO] @pUSU_ID = " . $usu_id;
					$restotalpaginas = DB::select($qsql0);
					if ( (isset($restotalpaginas[0]->ERROR)) && ($restotalpaginas[0]->ERROR == "1") ){
						
						$objhash->ERROR = "1";
						$objhash->MSG = $restotalpaginas[0]->MSG;
						$res[0] = $objhash;
						
					} else 	{
								$objhash->TOTAL = $restotalpaginas[0]->TOTAL;
								$res[0] = $objhash;
							}
				}
		return $res;
	}
	public function getTotalEnviosComprobantes($request = null, $usu_id = ""){
		if ($usu_id == "") $usu_id = Auth::id();
		$res = array();
		$objhash = new \stdClass();
		$objhash->ERROR = "0";
		$objhash->MSG = "OK";
		$objhash->PAGINAS = 0;
		$objhash->TOTAL = 0;
		$objhash->ERRORWS = 0;
		$fechaDesde = "";
		$fechaHasta = "";
		
		if (!isset($usu_id)){
			$objhash->ERROR = "1";
			$objhash->MSG = "Su sesion ha expirado.";
			$res[0] = $objhash;
		} else 	{
					
					$objCom = new comunesController();
					$DIAS_DESDE_A_MOSTRAR_COMPROBANTES = ParametroController::getParametro('DIAS_DESDE_A_MOSTRAR_COMPROBANTES');	
					if ( (!isset($DIAS_DESDE_A_MOSTRAR_COMPROBANTES)) || ($DIAS_DESDE_A_MOSTRAR_COMPROBANTES == "") )
					$DIAS_DESDE_A_MOSTRAR_COMPROBANTES = "30";
					$ahora=date_create();
					$fdesde=date_create();
					date_sub($fdesde,date_interval_create_from_date_string($DIAS_DESDE_A_MOSTRAR_COMPROBANTES . " days"));
					$fechaDesde = date_format($fdesde,"Y-m-d");
					$fechaDesde = $objCom->treatStrDate($fechaDesde, "AAAA-MM-DD","AAAA-MM-DD");
					$fechaHasta = date_format($ahora,"Y-m-d");
					$fechaHasta = $objCom->treatStrDate($fechaHasta, "AAAA-MM-DD","AAAA-MM-DD");
					$clienteWS = new WSController();
					$usuarioPadre = $objCom->devolverPadre();
					$nroCliente = $usuarioPadre->extradata->nroCliente;
					$datosWS = [
								"nroCliente"  => $nroCliente
								,"fechaDesde" => $fechaDesde
								,"fechaHasta" => $fechaHasta
							];	
					$consultarFacturas = WSController::getWS('consultarFacturas');
					$url = $consultarFacturas;
					$comprobantes = new WSController();
					$json = $clienteWS->clientMetod($url, $datosWS, "POST");
					$resJson = json_decode($json, true);
					if ( (isset($resJson->cod) && $resJson->cod != "0") || (isset($resJson["cod"]) && $resJson["cod"] != "0") ) {
						$objhash->ERROR = "1";
						$objhash->MSG = "Error al intentar llamar al proceso.";
						$objhash->PAGINAS = 0;
						$objhash->TOTAL = 0;
						$objhash->ERRORWS = 1;
						$res[0] = $objhash;
					} else 	{
								if(!isset($resJson["entity"])){
									$objhash->ERROR = "1";
									$objhash->ERRORWS = 1;
									$objhash->MSG = "Error al intentar acceder al valor/entity.";
									$objhash->PAGINAS = 0;
									$objhash->TOTAL = 0;
								}else 	{
											$objhash->PAGINAS = 1;
											$objhash->TOTAL = COUNT($resJson["entity"]["facturas"]);
										}
								$res[0] = $objhash;
							}
				}
		if ($objhash->ERRORWS == 1){
			// guardar log e historial
			$user = '';
			if(	Auth::user()->id){
				$user = Auth::user();
			}
			$objCom = new comunesController();
			$objCom->auditar($request,$usu_id, "created","EnviosController\\getTotalEnviosComprobantes","fechaDesde/fechaHasta: " . $fechaDesde . "-" . $fechaHasta . " usu_id:" . $usu_id . " - " . $objhash->MSG);
			$msg = "WS consultarFacturas - Estado: ERROR " . $objhash->MSG . "  \n" ;
			$msgLog = "WS consultarFacturas - Estado: ERROR " . $objhash->MSG ;
			$subj = "WS consultarFacturas";										
			$email = ParametroController::getParametro('MAIL_ERROR');
			$email_CC = ParametroController::getParametro('MAIL_ERROR_CC');
			CustomLogger::logError(51, $msgLog);
			//\Mail::to( $email )->cc( $email_CC )->send(new ErrorMail($user, $msg, $subj));
		}
		
		return $res;
	}
	public function getCalculoTolerancia($pesoMax,$tolerancia){
		//$objhash->pesoMaximoPermitido = ($objhash->pesoMax + $objhash->tolerancia) * 1000;
		$salida = ( $pesoMax + ( ($tolerancia * $pesoMax)/100 ) ) * 1000;
		return $salida;
	}
	public function getValidacionTolerancias(Request $request, $tipo){
		$maximo_altura = ParametroController::getParametro('MAXIMO_PERMITIDO_ALTURA_ENVIO');
		$maximo_ancho  = ParametroController::getParametro('MAXIMO_PERMITIDO_ANCHO_ENVIO');
		$maximo_largo  = ParametroController::getParametro('MAXIMO_PERMITIDO_LARGO_ENVIO');
		$maximo_laa    = ParametroController::getParametro('MAXIMO_PERMITIDO_LARGO_ANCHO_ALTO');
		$largo_ok = true;
		$ancho_ok = true;
		$alto_ok  = true;
		$peso = ""; if (isset($request->peso)); $peso = str_replace(",",".",$request->peso);
		$largo = ""; if (isset($request->largo)); $largo = str_replace(",",".",$request->largo);
		$ancho = ""; if (isset($request->ancho)); $ancho = str_replace(",",".",$request->ancho);
		$altura = ""; if (isset($request->altura)); $altura = str_replace(",",".",$request->altura);
		$saltolinea = "<br/>";
		if ($tipo == "INSERT")
		$saltolinea = " ";
		$mensaje = "";
		$usu_id = Auth::id();
		$ws = new WSController(); 
		$objCom = new comunesController();
		$res_usr = $objCom->devolverPadre();
		$nroCliente = $res_usr->extradata->nroCliente;
		
		///////////////////////////////////////////////////////////////////////////////////
		//CONTROL DE TOLERANCIAS LARGO, ANCHO, ALTO////////////////////////////////////////
		///////////////////////////////////////////////////////////////////////////////////
		
		$envio_largo = (float) $largo;
		if ($envio_largo <= 0){
			$mensaje .= "El largo debe ser mayor a 0." . $saltolinea;
			$largo_ok = false;
		} else 	{
					$maximo_largo2 = (float) $maximo_largo;
					if ( ($maximo_largo != "") && ($maximo_largo != "0") && ($envio_largo > $maximo_largo2) ){
						$mensaje .= "El largo debe ser menor o igual a " . $maximo_largo . " cm." . $saltolinea;
						$largo_ok = false;
					}
				}
		$envio_ancho = (float) $ancho;
		if ($envio_ancho <= 0){
			$mensaje .= "El largo debe ser mayor a 0." . $saltolinea;
			$largo_ok = false;
		} else 	{
					$maximo_ancho2 = (float) $maximo_ancho;
					if ( ($maximo_ancho != "") && ($maximo_ancho != "0") && ($envio_ancho > $maximo_ancho2) ){
						$mensaje .= "El ancho debe ser menor o igual a " . $maximo_ancho . " cm." . $saltolinea;
						$ancho_ok = false;
					}	
				}
		$envio_altura = (float) $altura;
		if ($envio_altura <= 0){
			$mensaje .= "La altura debe ser mayor a 0." . $saltolinea;
			$alto_ok = false;
		} else 	{
					$maximo_altura2 = (float) $maximo_altura;
					if ( ($maximo_altura != "") && ($maximo_altura != "0") && ($envio_altura > $maximo_altura2) ){
						$mensaje .= "La altura debe ser menor o igual a " . $maximo_altura . " cm." . $saltolinea;
						$alto_ok = false;
					}
				}
		//Si tiene el largo, ancho y alto correcto verifico si la suma total no excede el maximo permitido.
		if ( ($largo_ok == true) && ($ancho_ok == true) && ($alto_ok == true) ){
			$envio_largo  = (float) $largo;
			$envio_ancho  = (float) $ancho;
			$envio_altura = (float) $altura;
			$suma_laa = $envio_largo + $envio_ancho + $envio_altura;
			$fmaximo_laa = 0;
			if ($maximo_laa != ""){
				$fmaximo_laa = (float) $maximo_laa;
			}
			if ( ($maximo_laa != "") && ($maximo_laa != "0") && ($suma_laa > $fmaximo_laa) ){
				
				$maximo_laa_mtrs = $fmaximo_laa / 100;
				$mensaje .= "La suma (largo + ancho + altura) debe ser menor o igual a " . $maximo_laa_mtrs . " metros." . $saltolinea;
			}
		}
		///////////////////////////////////////////////////////////////////////////////////
		//CONTROL DE PESO//////////////////////////////////////////////////////////////////
		///////////////////////////////////////////////////////////////////////////////////
		$toleranciaPesoGramos = array();
		// Obtengo URL
		$url = WSController::getWS('consultaTipoProductoCliente');
		$datosWS = ["nroClienteSap"=>(string)$nroCliente];	
		$resultWS = $ws->clientMetodPost($url, $datosWS);
		$resTipoProd = json_decode($resultWS);
		$res_productos = array();
		if ( (isset($resTipoProd->entity)) && (isset($resTipoProd->entity->clienteResp)) ){
			$res_productos = $resTipoProd->entity->clienteResp;
		}
		for ($i=0;$i<COUNT($res_productos);$i++){
			$objhash = new \stdClass();
			$objhash->codigoProducto = $res_productos[$i]->codigoProducto;
			$objhash->pesoMax = (float)$res_productos[$i]->pesoMax;
			$objhash->tipoEntrega = $res_productos[$i]->tipoEntrega;
			$objhash->tolerancia = (float)$res_productos[$i]->tolerancia;
			$objhash->pesoMaximoPermitido = $this->getCalculoTolerancia($objhash->pesoMax,$objhash->tolerancia);
			$toleranciaPesoGramos[$objhash->codigoProducto . "_" . strtoupper($objhash->tipoEntrega)] = $objhash->pesoMaximoPermitido;
		}
		$tipoEntrega = "DOMICILIO";
		if($request->retiraensucu == "S"){
			$tipoEntrega = "SUCURSAL";
		}
		$fpeso = (float) $peso;
		if ($fpeso <= 0){
			$mensaje .= "El peso debe ser mayor a 0." . $saltolinea;
		} else 	{
					if (isset($toleranciaPesoGramos[$request->tipo_producto . "_" . $tipoEntrega])){
						$tole = $toleranciaPesoGramos[$request->tipo_producto . "_" . $tipoEntrega];
						$valorTolerancia = (float) $tole;
						if ($fpeso > $valorTolerancia){
							$fvalorTolerancia = ($valorTolerancia/1000);
							$mensaje .= "El peso debe ser menor o igual a " . $fvalorTolerancia . " Kg." . $saltolinea;
						}
					} else {
							if ($fpeso > 30000)
							$mensaje .= "El peso debe ser menor o igual a 30 Kg." . $saltolinea;
					}
				}
		return $mensaje;
	}
	public function getRulesEnvio(Request $request, $tipo){
		
		
			$rules = array(
				//Origen
			
				'origen_nombre' => 'required|max:35',
			
				//Destino
				'destino_nombre' => 'required|max:40', //REQUERIDO
				'destino_provincia' => 'required|max:1', //REQUERIDO
				'destino_piso' => 'max:3', //OPCIONAL
				'destino_departamento' => 'max:3', //OPCIONAL
				'destino_cod_area' => 'max:4', //OPCIONAL
				'destino_cp' => 'required|max:4', //REQUERIDO
				'destino_cod_area_celular' => 'required|max:4',
				'destino_celular' => 'required|max:10|min:6',  //REQUERIDO POR QUE MANDAN SMS, EL TEL AHORA ES OPCIONAL... 15022018				
				'destino_observaciones' => 'max:30', //OPCIONAL
				'destino_telefono' => 'max:10', //OPCIONAL 15022018
				'destino_mail' => 'required|email|max:100', //REQUERIDO
				'largo'  => 'required', //REQUERIDO
				'ancho'  => 'required', //REQUERIDO
				'altura' => 'required', //REQUERIDO
				'peso' => 'required|max:8', //REQUERIDO
				'valor' => 'max:9', //REQUERIDO
				'tipo_producto' => 'required|max:2', //REQUERIDO
				'tipoDestino'=> 'required', //REQUERIDO

			);
			
			if($request->retiraensucu == "S"){
				$rules["destino_sucursal"] = 'required|max:6';
				$rules["destino_cp"] = 'max:4'; //NO ES REQUERIDO CUANDO ES SUCURSAL 15022018
			}elseif($request->retiraensucu == "L"){	 // Lockers
				$rules["destino_lockers"] = 'required|max:6';
				$rules["destino_cp"] = 'max:4|min:0'; 
			} else {
					$rules["destino_localidad"] = 'required|max:35';
					$rules["destino_calle"] = 'required|max:150';
					$rules["destino_altura"] = 'required|numeric|max:99999';
			}
		
		if ($tipo == "INSERT" || $tipo == "UPDATE" ){
			//Origen
			//DEPRECATED 'origen_localidad' => 'required|max:6', //REQUERIDO	
			
			$rules["origen_provincia"] = 'required|max:1';
			$rules["origen_sucursal"] = 'required|max:6';
		}
		return $rules;
	}
	/*
	 * Guardar Envio
	 */
	public function guardaEnvio(Request $request)
	{
		$userController = new \App\Http\Controllers\UserController();	
		if($userController->loginCheck() == false){
			return redirect('/logout');
		}
		
        if( Auth::user()){
			
			if ($request->flagF5 != Session::get('flagF5') ) {
				return $this->cargaEnvio($request);
			}
			$objCom = new comunesController();
			$rules = $this->getRulesEnvio($request,"INSERT");

			$usuarioPadre = $objCom->devolverDomicilioPadre();

			//TRAEMOS LOS DATOS ADICIONALES DEL USUARIO PADRE
			$datos = array();
			$datos[0] = $usuarioPadre->extradata;
            $envio = new Envios;

			$cp_destino = '1669';
            $remitente_localidad = '';
			$cod_area_telefonoRemitente = '';

            $envio->user_source_id 			= Auth::user()->id;
            $envio->peso 					= 200;
            $envio->largo 					= 1;
            $envio->ancho 					= 1;
            $envio->altura 					= 1;
            $envio->valor 					= 1;
            $envio->cantidad 				= $request->cantidad ?: 1;
            $envio->tipo_producto 			= 'OF';
            $envio->id_user 				= Auth::user()->id;
            $envio->destino_nombre 	     	= $request->nroexpediente ;
            $envio->destino_direccion 		= $request->anio;
            $envio->origen_mail 		 	= $datos[0]->EMAIL;
            $envio->destino_mail 			= 'pedro@pedro.com.ar' ;
            $envio->id_estado 				= 1;
            $envio->origen_nombre 			= 'A';
			$envio->origen_provincia 	 	= '';
			$envio->origen_localidad	 	= '';
			$envio->origen_sucursal 	 	= 'B0009';
			$envio->origen_direccion 	 	= '';
			$envio->origen_calle    	 	= '';
			$envio->origen_altura    	 	= '';
			$envio->origen_piso      	 	= '';
			$envio->origen_departamento  	= '';
			$envio->origen_observaciones 	= '';
			$envio->origen_cod_area      	= '';
			$envio->origen_telefono      	= '';
			$envio->origen_celular 			= '';
			$envio->origen_cp 				= '';
            
            //DESTINO
            $envio->destino_provincia 		= 'B';
            $envio->destino_localidad 		= 'A';
			$envio->destino_sucursal 		= 'B0009';
			$envio->destino_calle 			= $request->camara;
			$envio->destino_altura 			= '1';
			$envio->destino_piso 			= '';
			$envio->destino_departamento 	= '';
			$envio->destino_observaciones 	= '';
			$envio->destino_cod_area 		= '11';
			$envio->destino_cod_area_celular= '15';
			$envio->destino_telefono 		= '';
			$envio->destino_celular 		= '50000000';
            $envio->destino_cp 				= '1665';
			$envio->tipo_entrega = '';

            $envio->save();

            Session::flash('status','Oficio agregado correctamente.');
			
			return $this->cargaEnvio($request);
        }else{
             return redirect('/app');
        }
	}
	/*
	 *  Envio Masivo
	 */	
	public function envioMasivo(){
		$envios = $this->getEnvios(6);	
		$salida = self::makeTableEnvios2($envios,"","ENVIOS_MASIVOS");
		$goback = "dashboard";
		$gobacktxt = "Volver";
		return view('envio.envios_masivos', [
			'tabla_envios' => $salida,
			'cant_envios' => COUNT($envios),
			'modals' => $this->getModals(0,["size"=>"LARGE"]),
			'goback' => $goback,
			'gobacktxt' => $gobacktxt
        ]);
	}
	/*
	 * Movimientos de un Envio 
	 */	
	public function getMovimientosEnvio(Request $request){
		if(Auth::user()){
			$usu_id = Auth::id();
			$objCom = new comunesController();
			$usuarioPadre = $objCom->devolverPadre();
			$eltn = "";
			$perror = "0";
			$pmsg = "";
			
			$datos = DB::table('envios')->where([['id_user','=',$usu_id],['id','=', $request->id]])->get();
			if ( (COUNT($datos) > 0) && (isset($datos[0]->tn)) ){
				$eltn = $datos[0]->tn;
			} else 	{
						//SI NO TRAJO DATOS, PUEDE SER UN ENVIO DEL HIJO Y NO DEL PADRE
						
						//TOMO EL ID DE ENVIO SIN FILTRAR POR USER_ID
						$tenvios = DB::table('envios')->where([['id','=', $request->id]])->get();
						if ( (COUNT($tenvios) > 0) && (isset($tenvios[0]->id_user)) ){
							
							//POSIBLE ID DE HIJO CANDIDATO
							$id_del_hijo = $tenvios[0]->id_user;
							
							$id_del_padre = "";
							$tusuarios = DB::table('users')->where([['id','=', $id_del_hijo]])->get();
							if ( (COUNT($tusuarios) > 0) && (isset($tusuarios[0]->user_id)) ){
								//POSIBLE CANDIDATO DE USUARIO PADRE
								$id_del_padre = $tusuarios[0]->user_id;
							}
							
							//SI EL PADRE CANDIDATO ES IGUAL AL HIJO ENTONCES TOMAMOS EL TN
							if ($id_del_padre == $usu_id){
								$eltn = $tenvios[0]->tn;
							} else {
									$perror = "1";
									$pmsg = "Hubo un error al consultar el movimiento, intentelo nuevamente.";
							}
						} else 	{
									$perror = "1";
									$pmsg = "Hubo un error al consultar el movimiento, intentelo nuevamente.";
								}
					}
			if ($eltn == "" && $perror == "0"){
				$perror = "1";
				$pmsg = "Hubo un error al consultar el envio, intentelo nuevamente.";
			}
			
			if ($perror == "1"){
				echo '{"error":"' . $perror . '","msg":"' . $pmsg . '","movimientos":"","tn":""}';
			} else 	{
				
						$cliente = $usuarioPadre->extradata->nroCliente;			
						$datos = array( 'idCliente' =>  $cliente , 'tn' =>  $eltn );
						$ws = new WSController();
						//$entidad = '[{"FECHA":"31-08-2016 15:11","PLANTA":"MENDOZA",     "HISTORIA":"INTENTO DE ENTREGA","ESTADO":"EN ESPERA EN SUCURSAL"},{"FECHA":"30-08-2016 10:08","PLANTA":"CDP MENDOZA","HISTORIA":"EN PROCESO DE CLASIFICACION","ESTADO":""},{"FECHA":"30-08-2016 09:10","PLANTA":"CDP MENDOZA","HISTORIA":"LLEGADA AL CENTRO DE PROCESAMIENTO","ESTADO":""},{"FECHA":"30-08-2016 22:20","PLANTA":"CTP BUENOS AIRES","HISTORIA":"EN PROCESO DE CLASIFICACION","ESTADO":""},{"FECHA":"29-08-2016 03:33","PLANTA":"CTP BUENOS AIRES","HISTORIA":"LLEGADA AL CENTRO DE PROCESAMIENTO","ESTADO":""},{"FECHA":"29-08-2016 12:45","PLANTA":"ALMIRANTE BROWN (ADROGUE)","HISTORIA":"EN PROCESO DE CLASIFICACION","ESTADO":""},{"FECHA":"29-08-2016 11:41","PLANTA":"ALMIRANTE BROWN (ADROGUE)","HISTORIA":"REPESAJE","ESTADO":""},{"FECHA":"29-08-2016 11:33","PLANTA":"ALMIRANTE BROWN (ADROGUE)","HISTORIA":"INGRESO AL CORREO","ESTADO":""},{"FECHA":"27-08-2016 01:10","PLANTA":"CORREO ARGENTINO",         "HISTORIA":"PREIMPOSICION","ESTADO":""} ]';
						$entidad = '';
						$arreglo = "";
						// Obtengo URL 
						$url = WSController::getWS('consultarHistorial');
						$result = $ws->clientMetodPost($url, $datos, $request);
						$resultArray = json_decode($result);
						
						if(isset($resultArray->cod)){
							$perror = $resultArray->cod;
							$pmsg = $resultArray->msg;
							if (isset($resultArray->entity)){
								$entidad = $resultArray->entity;
								$res2 = json_decode($entidad);
								$movimientos = $res2->Item->eventos;
								$arreglo = "[ ";
								for ($i=0;$i<COUNT($movimientos);$i++){
									$fecha = $movimientos[$i]->fecha; $fecha = str_replace('"',"",$fecha); $fecha = str_replace("'","",$fecha);
									$planta = $movimientos[$i]->planta; $planta = str_replace('"',"",$planta); $planta = str_replace("'","",$planta);
									$historia = $movimientos[$i]->evento; $historia = str_replace('"',"",$historia); $historia = str_replace("'","",$historia);
									$estado = $movimientos[$i]->estado; $estado = str_replace('"',"",$estado); $estado = str_replace("'","",$estado);
									$arreglo .= '{"fecha":"' . $fecha . '","planta":"' . $planta . '","historia":"' . $historia . '","estado":"' . $estado . '"},';
								}
								$arreglo = substr($arreglo,0,strlen($arreglo)-1);
								$arreglo .= "]";
							}
						
						}else{
							$perror = "1";
							$pmsg = "Se ha producido un error. Por favor, espere unos minutos para volver a intentar";
							$objCom->auditar($request,$usu_id, "created","EnviosController\\getMovimientosEnvio",'{"msg":"' . $pmsg . '","idCliente":"' . $usuario->cliente . '","tn":"'. $eltn . '"}');
						}
						$arreglo = str_replace('"',"'",$arreglo);
						$arreglo = str_replace("\\","",$arreglo);
						$arreglo = str_replace("\n","",$arreglo);
						$arreglo = str_replace("\r","",$arreglo);
						echo '{"error":"' . $perror . '","msg":"' . $pmsg . '","movimientos":"' . $arreglo .  '","tn":"' . $eltn . '"}';
				
					}
		}else{
             echo '{"error":"2","msg":"Debe iniciar sesi&oacute;n nuevamente.","movimientos":""}';
        }	
	}	
	/*
	 * Cancelar Envio 
	 */	
	public function cancelarEnvio(Request $request){
		if ( Auth::user() ){
			
			$usu_id = Auth::id();
			$datosEnv = DB::table('envios')->where('id', '=', $request->ids)->get();
			
			if (COUNT($datosEnv) == 0){
				echo '{"error":"1","msg":"Env&iacute;o no encontrado."}';
			}	else	{				
							$objCom = new comunesController();
							//CONTROLO QUE EL ENVIO SEA MIO O DE MI HIJO.
							$esNuestroEnvio = false; //1.0.3
							
							//SI EL ID DE USUARIO DEL ENVIO ES MI HIJO LO COMPRUEBO
							if ($objCom->esMiHijo($datosEnv[0]->id_user)){
								$esNuestroEnvio = true; //LO QUE ESTOY POR CANCELAR NO ES MIO SINO DE MI HIJO.
							} else if ($datosEnv[0]->id_user == $usu_id){
								$esNuestroEnvio = true; //SI NO ERA DE MI HIJO CONTROLO QUE SEA MIO.
							}
							
							if ($esNuestroEnvio==false){
								//EL ENVIO NO ERA MIO Y EL USER ID DEL ENVIO NO ES MI HIJO.
								echo '{"error":"1","msg":"Env&iacute;o no encontrado, verifique el env&iacute;o."}';
							} else 	{
										//1.1.0
										$objRepo = new EnviosRepositorioController();
										$escancelable = $objRepo->esCancelable($datosEnv[0]->tn);

										if ($escancelable == false){
											//1.1.0
											echo '{"error":"1","msg":"No es posible cancelar este env&iacute;o."}';
										} else 	{											
													$ws = new WSController();
													$usuarioPadre = $objCom->devolverPadre();
													$idCliente = $usuarioPadre->extradata->nroCliente;
													$datos = array( 'idCliente' => $idCliente , 'tn' => $datosEnv[0]->tn);			
													// Obtengo URL
													$url = WSController::getWS('cancelarEnvio');		
													$result = $ws->clientMetodPost($url, $datos);
													$resultArray = json_decode($result);
													
													if( (isset($resultArray->cod)) && (strtoupper($resultArray->cod) == '0') ){
														$ids = $objCom->treatStr($request->ids);
														$objCom->auditar($request,$usu_id, "created","EnviosController\\cancelarEnvio",'{"estadows":"cancelado","id":"'. $ids . '"}');
														//CAMBIO EL ESTADO DEL ENVIO
														$mensajeOK = '';
														
														//SI ES UN ENVIO DE UN HIJO MIO, ENTONCES EN EL SP DE CANCELAR LE PASO SU USU_ID SINO PASO EL MIO.
														$paramUsu = $usu_id;
														if ($objCom->esMiHijo($datosEnv[0]->id_user)){
															$paramUsu = $datosEnv[0]->id_user;
														}
														$rescan = DB::select("exec dbo.WEB_ENVIOS_CANCELA " . $paramUsu . ", '" . $ids . "'");								
														if ( (!isset($rescan[0]->ERROR)) || ($rescan[0]->ERROR == "1") ){
															$msg = (isset($rescan[0]->MSG))?$rescan[0]->MSG:"Error al modificar el estado a cancelado";
															$mensajeOK = $msg;
															$objCom->auditar($request,$usu_id, "created","EnviosController\\cancelarEnvio\\dbo.WEB_ENVIOS_CANCELA",'{"msg":"' . $msg . '","id":"'. $ids . '"}');
															echo '{"error":"1","msg":"'. $mensajeOK . '  "}';
														}else{ 
															if(isset($resultArray->entity)){
																$mensajeOK = $resultArray->entity->respuesta; 
																//echo '{"error":"0","msg":"'.$rescan[0]->MSG. ' ' . $mensajeOK . '  "}'; // 1.0.9 - Por pedido de SKOL se saca el mensaje
																echo '{"error":"0","msg":"'.$rescan[0]->MSG. '. "}';
															}else{
																echo '{"error":"1","msg":" Error en el proceso, comunicate con el administrador "}';
															}
														}
													}else{
														echo '{"error":"1","msg":"Se ha producido un error. Por favor, espere unos minutos para volver a intentar '. $resultArray->msg .'" }';
														$objCom->auditar($request,$usu_id, "created","EnviosController\\cancelarEnvio",'{"estadows":"' . $resultArray->msg . '","id":"'. $request->ids . '"}');
													}
											
												}
									}
						}
		} else	{
					echo '{"error":"1","msg":"Error, inicie sesi&oacute;n nuevamente en el sistema."}';
				}
	}
	/*
	 * Cargar datos Envio
	 */
	public function cancelarEnvioView(){
		$envios = EnviosController::getEnvios();
		$salida = self::makeTableEnvios2($envios,"","CANCELACIONES");
        return view('envio.cancelacion', [
			'tabla_envios' => $salida,
			'cant_envios' => COUNT($envios),
			'modals' => $this->getModals()
        ]);
	}
	public function deleteEnvios(Request $request)
	{
		$usu_id = Auth::id();	
		if (!isset($usu_id)){
			echo '{"error":"1","msg":"Error, ingrese nuevamente al sistema."}';
		} else {
				$usu_id = Auth::id();			
				$ids = $request->ids;
				$salida = "";
				$cantidad = "0";
				$datos = DB::select("exec dbo.[WEB_ENVIOS_ELIMINA] " . $usu_id . ", '" . $ids . "' ");
				echo '{"error":"'.$datos[0]->ERROR.'","msg":"'.$datos[0]->MSG.'"}';
		}
	}
	public function archivaEnvios(Request $request)
	{
		$usu_id = Auth::id();	
		if (!isset($usu_id)){
			echo '{"error":"1","msg":"Error, ingrese nuevamente al sistema."}';
		} else {
				$usu_id = Auth::id();			
				$ids = $request->ids;
				$salida = "";
				$cantidad = "0";
				$datos = DB::select("exec dbo.[WEB_ENVIOS_ARCHIVA] " . $usu_id . ", '" . $ids . "' ");
				echo '{"error":"'.$datos[0]->ERROR.'","msg":"'.$datos[0]->MSG.'"}';
		}
	}
	public function activaEnvios(Request $request)
	{
		$usu_id = Auth::id();	
		if (!isset($usu_id)){
			echo '{"error":"1","msg":"Parece haber un error, ingresá nuevamente al sistema."}';
		} else {
				$usu_id = Auth::id();			
				$ids = $request->ids;
				$salida = "";
				$cantidad = "0";
				$datos = DB::select("exec dbo.[WEB_ENVIOS_ACTIVA] " . $usu_id . ", '" . $ids . "' ");
				echo '{"error":"'.$datos[0]->ERROR.'","msg":"'.$datos[0]->MSG.'"}';
		}
	}
	public function getModals($fade = "", $extradata = ""){
		$objCom = new comunesController();
		return $objCom->getModals($fade, $extradata);
	}
	public function makeTableEnvios2($envios = null, $estado = 'ALL', $formulario = "", $request = null) {
		if( $envios === null ){
			$envios = EnviosController::getEnvios($estado) ;      
		}
		
		$recoleccion = '';
		/* Cambio para saber si es Pickup */
		$usu_id = Auth::id();
		$pickup = Domicilios::where( [['USU_ID','=',$usu_id],['ACTIVO','=', 1]] )->whereIn('TIPO_DOMICILIO', [2])->limit(1)->get(); 

		
		$pickUPController = new PickUPController();
		$datosPickup = $pickUPController->novedadesPickup($request);
		
		$pickupActualizado	= json_decode($datosPickup);
			
		if(isset($pickup) && COUNT($pickup) > 0 ){
			if(isset($pickupActualizado->msg) && ($pickupActualizado->msg == 'ACE'))
				$recoleccion = 'Pickup - ';
		}
	
		
		$sucursalesController = new SucursalesController();
		if ($formulario == "VALIDA_PREIMPOSICION"){
			
			return view('envio.tabla_envios_carga', [
					'provincias' => $sucursalesController->provincias(),
					'envios' => $envios,
					'formulario' => $formulario,
					'origen_provincia' => '',
					'origen_sucursal' => '',
					'pickup' => $recoleccion
				]); 
			
		} else {
			
				return view('envio.tabla_envios', [
						'provincias' => $sucursalesController->provincias(),
						'envios' => $envios,
						'formulario' => $formulario,
					]); 

		}	
    }
	
	public function getRotulo(Request $request){
		 if( Auth::user()){
			$sessionToken = $request->session()->token();
			if (!is_string($sessionToken) || ! is_string($request->_token) || !hash_equals($sessionToken, $request->_token) ) {
			return redirect('/app');
			} else 	{
						$objCom = new comunesController();
						$ws = new WSController(); 
						// Obtengo URL
						$url = WSController::getWS('obtenerRotulo');
						$usu_id = Auth::id();
						$usuarioPadre = $objCom->devolverPadre();
						$nroCliente = $usuarioPadre->extradata->nroCliente;
						
						// Si es padre que vea a todos los hijos -- SPantaleo - 1.1.2
						//SI NO TIENE USU_ID, ES NULO, POR ENDE ES USUARIO PADRE
						$usuarioPadre = DB::table('users')->where('id', '=', $usu_id)->whereNull('user_id')->get();
						if (COUNT($usuarioPadre) > 0) {
						
							$usuariosHijos = DB::table('users')->where('user_id', '=', $usu_id)->get();
							$hijos = array();
							foreach($usuariosHijos as $usuarioHijo){
								$hijos[]= $usuarioHijo->id;
							}
							$usuariosId = array_merge($hijos, array($usu_id));
							
							$datoENV = DB::table('envios')->whereIn( 'id_user', $usuariosId )->where([['id','=', $request->id]])->get();
							
						}else{

							$datoENV = DB::table('envios')->where([['id_user','=',$usu_id],['id','=', $request->id]])->get();
						}
						
						
						if  ( ( COUNT($datoENV) == 0 ) || (!isset($datoENV[0]->tn)) || (!isset($datoENV[0]->id_estado)) ){
		 					if (!isset($datoENV[0]->id_estado))
								echo "Error al generar el rotulo, verifique el envio.";
							else
								echo "Error al generar el rotulo.";
						} else 	{
									$id_estado = $datoENV[0]->id_estado;
									$datoEstado = DB::table('estados_envios')->where([['id','=',$id_estado]])->get();
									if  ( COUNT($datoEstado) == 0 ){
										echo "Error al generar el rotulo, verifique su estado.";
									} else 	{
											
												$estado_codigo = $datoEstado[0]->estado;
												if (strtoupper($estado_codigo) == "CANCEL"){
													echo "Error al generar el rotulo, verifique el estado del envio.";
												} else 	{
															$nroVendedor = $datoENV[0]->ven_codigo;
															$nTN = $datoENV[0]->tn;
															$datos = array("nroCliente" => $nroCliente, "nroVendedor" => $nroCliente, "nTN" => $nTN); 
															$result = $ws->clientMetod($url, $datos, "POST");
															$resrotulos = json_decode($result);
															if (!isset($resrotulos->entity)){
																echo "Error al generar el rotulo";	
															} else 	{
																		$rotulos = $resrotulos->entity;
																		$rotulo = base64_decode($rotulos->fileBase64);					
																		$error = '';		
																		if ( (!isset($resrotulos->msg)) || (strtoupper($resrotulos->msg) != 'OK') ){
																				$error = 'Error al obtener el rotulo';
																		}else{
																			header('Content-Type: application/pdf');
																			echo $rotulo;
																			die();			
																		}
																	}
														}								
											}			
								}
					}
		}else	{
					return redirect('/app');
				}
	}
	
	public static function conseguirTotalizado($tipo='todos'){
		/*switch ($tipo) {
			case 'todos' :*/
				$usuario_id=Auth::user()->id;
				
				$msg_barra = '';
				$msg_linea = '';
				$msg_torta = '';
				/********** obtengo totales pedidos para graficar línea ***************/
				$graficar_iguales_linea= 0;
				$fecha_desde='01/01/' . date('Y'); //date('Y/m/d', strtotime('-3 month'));
				$fecha_desde=date('Y/m/d',strtotime('last month'));
				$fecha_hasta=date('Y/m/d'); //hoy
				/*$sql="exec dbo.[CONSEGUIR_TOTALES_PEDIDOS] @fecha_desde='$fecha_desde' , @fecha_hasta='$fecha_hasta' , @usuario_id=$usuario_id ";
				$arrmontos=DB::select($sql);*/				
				$objCom = new comunesController();
				$consultarSaldo = WSController::getWS('consultarSaldo');
				$url = $consultarSaldo;
				$clienteWS = new WSController();
				$usuarioPadre = $objCom->devolverPadre();				
				$acum=0;
				$arrmontos = array();
				$arrM=array();
				$acumuladosem=0;
				$presemana="";
				$preanio="";
				if (isset($usuarioPadre->extradata->nroCliente) && $usuarioPadre->extradata->nroCliente != ""){
					$nroCliente = $usuarioPadre->extradata->nroCliente;
					$datos = 	[
								"nroCliente" => $nroCliente
								,"fechaDesde" => date('Y-m-d',strtotime('today - 30 days')) 
								,"fechaHasta" => date('Y-m-d') 
								];
					$json = $clienteWS->clientMetod($url, $datos, "POST");
					$saldoJson = json_decode($json, true);
					if (isset($saldoJson["cod"])){
						$error = $saldoJson["cod"];
						$error = "0"; ////
						if ($error == "0"){
							$msg = "OK";
							if (isset($saldoJson['entity'])) { 
								$res = $saldoJson["entity"];
								$res_movimiento = $res["movimientos"];
								if (COUNT($res_movimiento) > 0){
									for ($i=0;$i<COUNT($res_movimiento);$i++){
										$obj = new \stdClass();
										$obj->fecha = $objCom->treatStrDate($res_movimiento[$i]["fechaEntrada"], "AAAAMMDD", "DD/MM/AAAA") ;
										if (substr($res_movimiento[$i]["importe"],-1) == '-') 
											$signomov = '-';
										else
											$signomov = '';
										$valor = ($signomov . (float) $res_movimiento[$i]["importe"]); //el cast quita si viene el signo detrás!
										$acum += $valor;
										$obj->monto = $acum;
										$obj->tipoMovimiento = $res_movimiento[$i]["tipoMovimiento"];
										$fechamov = DateTime::createFromFormat('d/m/Y',$obj->fecha);
										$obj->mes = date_format($fechamov,'m');
										$obj->anio = date_format($fechamov,'Y');
										$obj->dia =  date_format($fechamov,'d');
										$arrmontos[] = $obj;
										$obj->semanaAnio = date_format($fechamov,'W');
										if ($i==0) $presemana= $obj->semanaAnio;
										if ($presemana != $obj->semanaAnio || $preanio != $obj->anio){
											$arrM[$presemana] = [$preanio,$acumuladosem];
											$presemana = $obj->semanaAnio;
											$preanio = $obj->anio;
											//$acumuladosem =0;
										} 
										$acumuladosem += $valor;
										$arrM[$obj->semanaAnio] =[$obj->anio,$acumuladosem];	
									}
									//  si salió del bucle no asigno el último acumulado
								} else {
									//$salida = "<span class='spInfoMsg' >No poseés movimientos para ese rango de fechas</span>";
								}
							}
						}
					} else {
						$msg_linea='Gráfica saldo: Ocurrió un error de WS.';
					}
					$valores_linea_comas='';
					$etiquetas_linea_comas='';
					$arrmeses=[ "Enero","Febrero","Marzo","Abril","Mayo","Junio","Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre"];
					if (count($arrM)>0 ){
						$arrvalores=Array();
						$arrtiempo=Array();
						$preEtiqueta='';
						/*$muchosmontos=count($arrmontos)>10;*/
						foreach ($arrM as $key => $valor){
							$arrvalores[]=$valor[1] ;
							$fe = new DateTime();
							$etiqueta = '"'.  $fe->setISODate($valor[0],$key,1)->format('d/m/Y') . "-" .  $fe->setISODate($valor[0],$key,7)->format('d/m/Y')  .'"';    //$valor->etiqueta; //'"' .  $valor->dia . '/' . $arrmeses[$valor->mes - 1] . '/' . $valor->anio . '"';
							$arrtiempo[]=$etiqueta;
						}
						$valores_linea_comas = implode(',' , $arrvalores);
						$etiquetas_linea_comas =  implode (',', $arrtiempo);
						// linea no grafica si es un único valor entonces fuerzo uno al principio
						if ( count($arrM)==1 ) {
							$valores_linea_comas = '0,' . $valores_linea_comas;
							$etiquetas_linea_comas= ' "", ' . $etiquetas_linea_comas;
						}
						// la por...de graph.js si recibe valores iguales no los grafica entonces tengo que modificar parámetros del plugin en la vista
						$arrV= explode(',',$valores_linea_comas);
						$valorprevio= $arrV[0];
						foreach ($arrV as $valor){
							if ($valor != $valorprevio){
								$graficar_iguales_linea=0;
								break;
							} else  {
								$graficar_iguales_linea= $valor - (3) ; //guardo en el flag el valor para que no grafique un valor del seteo el graph.js
							}
						}
					} else {
						$valores_linea_comas = '0,0';
						$etiquetas_linea_comas = ' "-" , "' . $arrmeses[date('m')-1] . '/' . date('Y') . '" ';
						$graficar_iguales_linea = -1;
					}
					/********* obtengo cantidad de envios para graficar barras*************/
					$valores_barra_comas='';
					$etiquetas_barra_comas='';
					$descontar_semanas = -4; //hardcode de la última semana
					/*$sql = "exec dbo.[CONSEGUIR_CANTIDAD_ENVIOS]  @descontar_semanas=$descontar_semanas  ,  @usuario_id=$usuario_id ";
					$arrcantpedidos = DB::select($sql);*/
					//$clienteWS = new WSController();
					//$usuarioPadre = $objCom->devolverPadre();
					//$nroCliente = $usuarioPadre->extradata->nroCliente;
					$arrcantpedidos = Array();
					$semanaactual = date('W');
					for ($i=$semanaactual + $descontar_semanas; $i <= $semanaactual ; $i++){
						$fd = New DateTime();
						$fh = new DateTime();
						$fd->setISODate(date('Y'),$i,1);
						$fh->setISODate(date('Y'),$i,7);
						$datosWS = [
									"nroCliente" => $nroCliente
									,"fechaDesde" => date_format($fd,'Y-m-d') 
									,"fechaHasta" => date_format($fh,'Y-m-d')
								];
						//echo "datosws";dump($datosWS);	
						$consultarFacturas = WSController::getWS('consultarFacturas');
						$url = $consultarFacturas;
						$comprobantes = new WSController();
						$json = $clienteWS->clientMetod($url, $datosWS, "POST");
						//echo "ws";dump($json);
						$arrjsonComprob =json_decode($json,true);
						if (isset($arrjsonComprob) && $arrjsonComprob['cod'] == '0' && isset($arrjsonComprob['entity'])) {						
							//dump('trae',$arrjsonComprob);
							$obj = new \stdClass();
							$obj->anio = $fd->format('Y');
							$obj->semana = $fd->format('W');
							if (isset($arrjsonComprob['entity']['facturas'])) {
								$obj->cantidad = count($arrjsonComprob['entity']['facturas']);
								//dump('llamadas',$arrjsonComprob['entity']['facturas']);
							} else
								$obj->cantidad =0;
							$arrcantpedidos[] = $obj;
						} else {
							$msg_barra='Gráfica envíos efectuados: Ocurrió un error de WS.';
							$arrcantpedidos = array();
							break;
						}
					}			
					$cantmax=0;
					if ( count($arrcantpedidos) > 0 ){
						$fd = New DateTime();
						$fh = New DateTime();
						$arrvalores = Array();
						$arrcols = Array();
						for ( $i = $semanaactual - abs($descontar_semanas) ; $i <= $semanaactual  ; $i++ ){
							$fd = $fd->setISODate(date('Y'),$i,1);
							$fh = $fh->setISODate(date('Y'),$i,7);
							$arrcols['anio'] = $fd->format('Y');
							$arrcols['semana'] = $fd->format('W');
							$arrcols['cantidad'] = 0;
							$desde = $fd->format('d');
							if ($fd->format('m') != $fh->format('m'))	$desde .= '/' . $fd->format('m');
							if ($fd->format('Y') != $fh->format('Y'))	$desde .= '/' . $fd->format('y');
							$arrcols['texto'] = $desde . " ∼ " . $fh->format('d/m/Y') ;
							$arrvalores["{$arrcols['anio']}-{$arrcols['semana']}"]=$arrcols;
						}
						foreach ($arrcantpedidos as $registro){
							$arrvalores["{$registro->anio}-{$registro->semana}"]['cantidad'] = $registro->cantidad;
						}
						$valores_barra_comas='';
						$etiquetas_barra_comas='';
						foreach ($arrvalores as $clave => $col){
							$valores_barra_comas .=  "{$col['cantidad']},";
							$etiquetas_barra_comas .= '"' . $col['texto'] . '",';
							if ($col['cantidad'] > $cantmax){
								$cantmax = $col['cantidad'];
							}
						}
						$valores_barra_comas = substr($valores_barra_comas, 0 ,-1);
						$etiquetas_barra_comas = substr($etiquetas_barra_comas, 0, -1);
					} else {
						$fd = New DateTime();
						$fh = New DateTime();
						$semanaactual = date('W');
						$fd =  $fd->setISODate(date('Y'),$semanaactual,1) ;
						$fh =  $fh->setISODate(date('Y'),$semanaactual,7) ;
						$valores_barra_comas='0';
						$etiquetas_barra_comas= ' "' . $fd->format('d') . ' - ' . $fh->format('d/m/Y') . '" ';
					}
					 /***********       grafica  torta     *********/
					$fecha_desde=date('m/d/Y',strtotime('-6 month'));
					$sql="exec dbo.[CONSEGUIR_CANTIDAD_ESTADOS_ENVIOS] @fecha_desde='$fecha_desde' , @usuario_id=$usuario_id ";
					$arrporcentajes = DB::select($sql);
					$porcentajestr = '';
					$htmlvalores = '';
					if (count($arrporcentajes) > 0) {
						$colores= Array(1=>'#8395B7',2 => '#78B46A  ', 3 => '#4acab4', 4=> '#ff8dee', 5=> '#92C9E0', 6=> '#E6A86C', 7 => '#B25048', 8=> '#B1B1B1', 9=> '#CF7C2A',10=>'#D4A3C2',11=>'#D1D16B',12=>'#BFBFBF');
						$c=0;
						$totalcantidad = 0;
						foreach ($arrporcentajes as $valor){
							$porcentajestr .= "{ value:{$valor->cantidad} , color: '{$colores[$valor->id]}' },"; 
							$totalcantidad += $valor->cantidad;
							$c++;
						}
						$c=0;
						foreach ($arrporcentajes as $valor){
							$cantidad = sprintf('%01.1f',$valor->cantidad / $totalcantidad * 100);
							$htmlvalores .= "<span class='td_etiquetas_torta' style='background-color:{$colores[$valor->id]};  '>{$valor->descripcion}  {$cantidad}%</span> ";
							$c++;
						}
						$porcentajestr =substr($porcentajestr,0,-1);
						$htmlvalores="<p style='margin:0 auto; margin-bottom:15px;' >$htmlvalores</p>";
						//return view('graficos', ['valorestortastr'=>$porcentajestr, 'etiquetastortastr' =>$htmlvalores ,'cantidad_maxima' => $cantmax, 'valoreslineastr' => $valores_linea_comas , 'etiquetaslineastr' => $etiquetas_linea_comas , 'valoresbarrastr' => $valores_barra_comas , 'etiquetasbarrastr' => $etiquetas_barra_comas ] );
					} else {
						$porcentajestr ='{value: 1, color: "#bbb" }';
						$htmlvalores = "<span class='td_etiquetas_torta' style='background-color:#bbb;  '> no hay estados </span> ";
						$htmlvalores = "<p style='margin:0 auto; margin-bottom:15px;' >$htmlvalores</p>";
					}
				return view('graficos', ['mensaje_torta'=>$msg_torta, 'mensaje_linea'=>$msg_linea,'mensaje_barra'=>$msg_barra,'graficar_iguales_linea' => $graficar_iguales_linea, 'valorestortastr'=>$porcentajestr, 'etiquetastortastr' =>$htmlvalores ,'cantidad_maxima' => $cantmax, 'valoreslineastr' => $valores_linea_comas , 'etiquetaslineastr' => $etiquetas_linea_comas , 'valoresbarrastr' => $valores_barra_comas , 'etiquetasbarrastr' => $etiquetas_barra_comas ] );
				}
				/*break;
		}*/
	}
	/*
	 * traer Envio
	 */
	public function traerEnvio(Request $request){
		$envio = array();
		if( Auth::user()){	
			$envio = Envios::where('id', $request->id)->where( 'id_user', Auth::user()->id  )->get();
		}
		$envio2 = $envio[0]['attributes'];
		$envio2['largo'] = number_format($envio2['largo'],2,',','');
		$envio2['altura'] = number_format($envio2['altura'],2,',','');
		$envio2['ancho'] = number_format($envio2['ancho'],2,',','');
		$envio2['valor'] = number_format($envio2['valor'],2,',','');
		return  $envio2; 
	}
	/*
	 * Actualizar Envio
	 */
	public function actualizarEnvio(Request $request, $id){
		
		//var_dump($request->destino_cp);
		//var_dump($request->retiraensucu);
		//die();
		$objCom = new comunesController();
		$usuarioPadre = $objCom->devolverDomicilioPadre(); 
			
		$datos = array();
		$datos[0] = $usuarioPadre->extradata;
		
	//	echo "antes";
	//	die();
		
		try	{
				$rules = $this->getRulesEnvio($request,"UPDATE");
				$validator = Validator::make($request->all(), $rules);
				if ($validator->fails()) {
					
						$mensajes = $validator->errors()->all();
						$msg = "";
						for ($i=0;$i<COUNT($mensajes);$i++){
							$msg .= $mensajes[$i] . "<br>";
						}						
						$msg =  str_replace("'","",$msg);
						$msg =  str_replace('"',"",$msg);
						return json_encode(array('error' => 1, 'msg' => 'Error al modificar el env&iacute;o<br>' . $msg ));
				
				} else 	{
					
						$mensaje = $this->getValidacionTolerancias($request, "UPDATE");
						if ($objCom->isValidAZaz09($request->destino_localidad) != true){
							return json_encode(array('error' => 1, 'msg' => 'Error al modificar el env&iacute;o<br>Debe ingresar letras y numeros para la localidad<br>' ));
						} else if ($mensaje != ""){
							$mensaje =  str_replace("'","",$mensaje);
							$mensaje =  str_replace('"',"",$mensaje);
							return json_encode(array('error' => 1, 'msg' => 'Error al modificar el env&iacute;o<br>' . $mensaje ));
						} else 	{

							$cp_destino = $request->destino_cp;
							
	
							if($request->retiraensucu == "S"){
								$cp_destino = "";
								/* La carga del CP lo realiza central paq
								$tparametr = DB::table('GEN_PARAMETROS')->where([['ID','=', "CPIMPOSICIONFIXED"]])->get();
								if ( (COUNT($tparametr) > 0) && (isset($tparametr[0]->VALOR)) ){
									$cp_destino = $tparametr[0]->VALOR;
								}
								*/
							}elseif($request->retiraensucu == "L"){
								$cp_destino = "";	
								
								
								
							} else 	{
								
								$sucursalesController = new SucursalesController;
								$pPROV = $request->destino_provincia;
								$ressucu = $sucursalesController->validaCPByProv($pPROV, $cp_destino);
								if ($ressucu["cod"] == "1"){
									$CE = "";
									if (isset($ressucu["CE"])){
										$CE = $ressucu["CE"];
									}
									return json_encode(array('error' => 1, 'msg' => 'Cod. postal incorrecto.', 'CE' => $CE));
								}
							}
					
							$envio = new \stdClass();	
							
							/*
																	
									$provincias = SucursalesController::getProvincias();
												
									if(isset($request->destino_localidad)){
										
										$localidad = '';
										foreach($provincias as $provincia){	
												
											$localidad = SucursalesController::getLocalidadById( $provincia["codigo"], $request->destino_localidad);
										
										}										
									}
				
							*/							
							
							//Origen
							$envio->origen_nombre 	     	 = $request->origen_nombre;
							$envio->origen_provincia     	 = $datos[0]->PROVINCIA; //1.0.2 
							$envio->origen_sucursal     	 = $request->origen_sucursal;  //1.0.2
							//$envio->origen_provincia     	 = $request->origen_provincia; //1.2.0 SE PIDIO EXPLICITAMENTE QUE SE GUARDA LA PROVINCIA DE ORIGEN DEL COMBO, PARA QUE SALGA CORRECTAMENTE EN EL COMBO.
							//Destino
							$envio->destino_nombre 	     	 = $request->destino_nombre;
							$envio->destino_provincia 		 = $request->destino_provincia;
							$envio->destino_localidad 		 = $request->destino_localidad;
							$envio->destino_sucursal 		 = $request->destino_sucursal;
							
							if($request->retiraensucu == "L")
								$envio->destino_sucursal 		= $request->destino_lockers;
							
							$envio->destino_direccion 		 = $request->destino_direccion;
							$envio->destino_calle 			 = $request->destino_calle;
							$envio->destino_altura 			 = $request->destino_altura;
							$envio->destino_piso 			 = $request->destino_piso;
							$envio->destino_departamento 	 = $request->destino_departamento;
							$envio->destino_observaciones 	 = $request->destino_observaciones;
							$envio->destino_cod_area 		 = $request->destino_cod_area;
							$envio->destino_cod_area_celular = $request->destino_cod_area_celular;
							$envio->destino_telefono 		 = $request->destino_telefono;
							$envio->destino_celular 		 = $request->destino_celular;
							$envio->destino_mail 			 = $request->destino_mail;
							$envio->destino_cp 				 = $cp_destino;
							
							$envio->tipo_entrega 			 = $request->tipoDestino;
							
							$peso = ""; if (isset($request->peso)); $peso = str_replace(",",".",$request->peso);
							$largo = ""; if (isset($request->largo)); $largo = str_replace(",",".",$request->largo);
							$ancho = ""; if (isset($request->ancho)); $ancho = str_replace(",",".",$request->ancho);
							$altura = ""; if (isset($request->altura)); $altura = str_replace(",",".",$request->altura);
							$valor = ""; if (isset($request->valor)); $valor = str_replace(",",".",$request->valor);
							//Datos Envio
							$envio->peso = $peso;
							$envio->largo = $largo;
							$envio->ancho = $ancho;
							$envio->altura = $altura;
							$envio->valor = $valor;
							$envio->tipo_producto = $request->tipo_producto;
							$envio->user_source_id = Auth::user()->id;
							
							
							//var_dump($envio);
							//die();
							
							//SI EL ENVIO ES DEL USUARIO LOGUEADO
							$envioUsu = Envios::where('id', $id)->where( 'id_user', Auth::user()->id  )->get();
							if (COUNT($envioUsu) > 0){
								Envios::whereId($id)->update((array)$envio);
																																								
							} else {
								return  json_encode(array('error' => 1, 'msg' => 'Error al modificar envio.' ));
							}
						}
				}	
		}catch(Exception $e){
				//envio mails 
				$user = '';
				if(	Auth::user()->id){
					$user = Auth::user();
					$usu_id = Auth::user()->id;	
				}	
				// guardar log e historial			
				$objCom->auditar($request,$usu_id, "created","EnviosController\\actualizarEnvio",'Error al guardar modificaciones del envio: ' . $e->getMessage() );
				$error = 'Se produjo un error vuelva a intentarlo en unos minutos';									
				$msg = "WS actualizarEnvio - Estado: ERROR  \n" ;
				$msg .=  $resultArray->msg . "\n";		
				$msgLog = "WS actualizarEnvio - Estado: ERROR ". $resultArray->msg;									
				$subj = "WS actualizarEnvio";																
				$email = ParametroController::getParametro('MAIL_ERROR');	
				$email_CC = ParametroController::getParametro('MAIL_ERROR_CC');			
				CustomLogger::logError(52, $msgLog);								
				//\Mail::to( $email )->cc( $email_CC )->send(new ErrorMail($user, $msg, $subj));
				return json_encode(array('error' => 1, 'msg' => 'Error al modificar envio. Vuelva a intentarlo en unos minutos' ));
		}
		return json_encode(array('error'=> 0 ,  'msg' =>''));	
	}
	/*
	 * Controla que no tenga envios previos, si tiene pregunta al usuario que desea realizar
	 */
	function controlaEnvios(Request $request){
				
		//Valida si el usuario esta logueado
		$userController = new \App\Http\Controllers\UserController();	
		if($userController->loginCheck() == false){
			return redirect('/logout');
		}
				
		//valida USUARIO
		if(	Auth::user()->id ){
			$estadoEnvio = EstadosEnviosController::getEstadoEnvioId( 'loaded' ); 
			$estadoEnvioEnProceso = EstadosEnviosController::getEstadoEnvioId( 'payment' ); 
			$envios = Envios::whereIn('id_estado', [$estadoEnvio, $estadoEnvioEnProceso])->where( 'id_user', Auth::user()->id  )->get(); 	
			if(isset($envios[0])){
				$provOrig = SucursalesController::getProvinciaById($envios[0]->origen_provincia);
				$provDest = SucursalesController::getProvinciaById($envios[0]->destino_provincia);
				$locOrigen = SucursalesController::getLocalidadById($envios[0]->origen_provincia, $envios[0]->origen_localidad );
				$locDestino = SucursalesController::getLocalidadById($envios[0]->destino_provincia, $envios[0]->destino_localidad );
				return view('envio.controla_envios', [
							'provinciaOrig' => $provOrig['nombre'],
							'localidadOrig' => $locOrigen['nombre'],
							'provinciaDest' => $provDest['nombre'],
							'localidadDest' => $locDestino['nombre'],							
							'modals' => $this->getModals()
						]);
			}else{
				return redirect('/envio');
			}
		}else{
			return redirect('/');
		}	
	}
	public static function duplicarEnvio(Request $r){
		$objCom = new comunesController(); //1.0.8
		
		//Valida si el usuario esta logueado
		$userController = new \App\Http\Controllers\UserController();	
		if($userController->loginCheck() == false){
			return redirect('/logout');
		}
		
		if (Auth::user()){
			$id = $r->id;
			$id_usuario = Auth::user()->id;
			if (! $id || ! $id_usuario) {
				return redirect('/');
			}
			$mensaje="";
			$rdup = DB::select("exec dbo.WEB_DUPLICAR_ENVIO @id=" . $objCom->treatStr($id) . ", @id_user=" . $objCom->treatStr($id_usuario));
			if ( ($rdup[0]->OK == "0" )) {
				$mensaje = $rdup[0]->MSG;
				return redirect('/envio')->with('warning', $mensaje);
			} else {
				$mensaje = "Envío duplicado con éxito";
				return redirect('/envio')->with('status', $mensaje);
			}
		} else {
			return redirect('/app');
		}
	}
	private function getTipoProductos(){
		
		$objCom = new comunesController();
		$res_usr = $objCom->devolverPadre();
		$nroCliente = $res_usr->extradata->nroCliente;	
		$ws = new WSController();
		// Obtengo URL
		$url = WSController::getWS('consultaTipoProductoCliente');
		$datosWS = ["nroClienteSap"=>(string)$nroCliente];	
		$resultWS = $ws->clientMetodPost($url, $datosWS);
		$resTipoProd = json_decode($resultWS);
		
		$res_productos = array();
		if ( (isset($resTipoProd->entity)) && (isset($resTipoProd->entity->clienteResp)) ){
			$res_productos = $resTipoProd->entity->clienteResp;
		}
		$tproductos = array();
		for ($i=0;$i<COUNT($res_productos);$i++){
			if (!isset($tproductos[$objCom->treatStr($res_productos[$i]->codigoProducto)])){
				$tproductos[$objCom->treatStr($res_productos[$i]->codigoProducto)] = $objCom->treatStr($res_productos[$i]->descripcionProd);
			}
		}
		return $tproductos;
	}
	public function consultarEnvio(Request $r){
		if (Auth::user()){
			//DB::enableQueryLog();
			$id = $r->id;
			$id_usuario = Auth::user()->id;
			if (!$id || !$id_usuario) return redirect('/');
			$registros = DB::table('envios as e')->distinct()->select('e.*','e.id_user as id_user','e.tipo_producto as tpnombre','e.tipo_producto as tipo_producto','opr.PRO_NOMBRE as oprnombre','dpr.PRO_NOMBRE as dprnombre', 
					'opr.PRO_NOMBRE as olcnombre', 'e.destino_localidad as dlcnombre', 'osu.SUC_NOMBRE as osunombre', 'dsu.SUC_NOMBRE as dsunombre', 'est.descripcion', 'e.logistica as logistica' )->
					join('TMP_PROVINCIA as opr','opr.PRO_CODIGO','=','e.origen_provincia','left outer')->join('TMP_PROVINCIA as dpr','dpr.PRO_CODIGO','=','e.destino_provincia','left outer')->
					join('TMP_SUCURSAL as osu','osu.SUC_CODIGO','=','e.origen_sucursal', 'left outer')->join('TMP_SUCURSAL as dsu','dsu.SUC_CODIGO','=','e.destino_sucursal' , 'left outer')->
					join('estados_envios as est', 'est.id','=','e.id_estado', 'left outer')->where('e.id','=',$id)->get();
			
			$recoleccion = '';
			$pickup = Domicilios::where( [['USU_ID','=',$id_usuario],['ACTIVO','=', 1]] )->whereIn('TIPO_DOMICILIO', [2])->limit(1)->get(); 

			
		
			$pickUPController = new PickUPController();
			$datosPickup = $pickUPController->novedadesPickup($r);
			
			$pickupActualizado	= json_decode($datosPickup);
				
			if(isset($pickup) && COUNT($pickup) > 0 ){
				if(isset($pickupActualizado->msg) && ($pickupActualizado->msg == 'ACE'))
					$recoleccion = 'Pickup';
			}
			
			
			//var_dump($recoleccion);
			
			//dd(DB::getQueryLog());
			
			if (count($registros)>0 ){
				
				$objCom = new comunesController();
				//CONTROLO QUE EL ENVIO SEA MIO O DE MI HIJO.
				$esNuestroEnvio = false; 
				
				//SI EL ID DE USUARIO DEL ENVIO ES MI HIJO LO COMPRUEBO
				if ($objCom->esMiHijo($registros[0]->id_user)){
					$esNuestroEnvio = true; //LO QUE ESTOY POR CANCELAR NO ES MIO SINO DE MI HIJO.
				} else if ($registros[0]->id_user == $id_usuario){
					$esNuestroEnvio = true; //SI NO ERA DE MI HIJO CONTROLO QUE SEA MIO.
				}
				if ($esNuestroEnvio == true){

					$productos = $this->getTipoProductos();
					$registros[0]->tpnombre = "";
					if (isset($productos[$registros[0]->tipo_producto])){
						$registros[0]->tpnombre = $productos[$registros[0]->tipo_producto];
						$registros[0]->recoleccion = $recoleccion;
					}
					$esPudo = (substr($registros[0]->origen_sucursal, 0, 3) == "999"); // kb-156 - add line.
					// if ( $esPudo ) { $registros[0]->osunombre = "RED PUDO"; } // kb-156 - add line, kb-166 - comment
					// kb-166 - add if
					if ( $esPudo ) {
						$locker_id = substr($registros[0]->origen_sucursal, 3); 
						$dataLockerById = LockerPudoController::getLockerById($locker_id);
						$registros[0]->osunombre = $dataLockerById->data_parse->descripcion;
					}
					// kb-166 - end if.
					return $registros;
				
				} else 	{					
					$obj = new \stdClass;
					$obj->error="Error no se puede ampliar detalles, intentálo en unos minutos nuevamente.";
					return [$obj];
				}
				
			} else {
				$obj = new \stdClass;
				$obj->error="Error no se puede ampliar detalles, intentálo en  unos minutos nuevamente";
				return [$obj];
			}
		}
	}
}

