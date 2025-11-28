<?php
namespace App\Http\Controllers;
use App\comunes;
use App\Envios;
use App\Pedidos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class CPAController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
    	$cpa_y_normalizacion = ParametroController::getParametro('CPA_Y_NORMALIZACION');
		
		if($cpa_y_normalizacion == null || $cpa_y_normalizacion != 'SI'){
			return redirect('/logout');
		}

		return view('cpa.cpa', [
			'modals' => $this->getModals("0",["size"=>"LARGE"]),
		]);						
	}

	public function getCalculoTolerancia($pesoMax,$tolerancia)
	{
		return ( $pesoMax + ( ($tolerancia * $pesoMax)/100 ) ) * 1000;
	}

	public function getModals($fade = "", $extradata = "")
	{
		$objCom = new comunesController();
		return $objCom->getModals($fade, $extradata);
	}

	public function guardaEnvio(Request $request)
	{
		$pedido = new Pedidos();
		
		$pedido->id_estado_pedido = 1;
		$pedido->id_user =  Auth::user()->id;
		$pedido->save();
		
        $envio = new Envios();

		$envio->id_estado = 1;
		$envio->id_user = Auth::user()->id;
		$envio->cantidad = 1;
		$envio->tipo_producto = 'PA';
		$envio->origen_nombre = $request->servicio;
		$envio->origen_provincia = 'A';
		$envio->origen_observaciones = $request->name;
		$envio->origen_mail = $request->email;
		$envio->origen_telefono = $request->telephone;
		$envio->destino_nombre = ' ';
		$envio->destino_provincia = 'A';
		$envio->destino_observaciones = $request->username;
		$envio->id_pedido = $pedido->id;
		$envio->codigo_de_material_SAP = '190102321';

		$envio->save();

		$request->request->add([
        	'id_envio' => $envio->id,
        	'id_pedido' => $envio->id_pedido
        ]);

		$this->cargaEnvio($request, $envio, $pedido); //ver aca
		//luego de que se hace bien esto recien pasamos al checkout



        

        

        //entes de hacer esto hay que hacer bien el armado del envio
        $pedido_controller = new PedidosController;
		$pedido_controller->checkoutCPA($request);

        return redirect('/home');
	}

	public function cargaEnvio(Request $request, Envios $envio, Pedidos $pedido)
    {
		// $usu_id = Auth::id();
		// $ws = new WSController(); 
		// $objCom = new comunesController();
		// $res_usr = $objCom->devolverPadre();
		// $nroCliente = $res_usr->extradata->nroCliente;		
		
		// $usuarioPadreDomicilioPickup = $objCom->devolverDomicilioPadre(); 
		// $razonSocial = $usuarioPadreDomicilioPickup->extradata->razonSocial;

		// $estadoEnvio = EstadosEnviosController::getEstadoEnvioId( 'loaded' ); 
		// $estadoEnvioEnProceso = EstadosEnviosController::getEstadoEnvioId( 'payment' );
		// $estadoEnvioMasivo = EstadosEnviosController::getEstadoEnvioId( 'masive' );			
			
		// $estadoInicial = EstadosPedidosController::getEstadoPedidoId( 'cart' );
		// $estadoDescartado = EstadosEnviosController::getEstadoEnvioId( 'discarded' );

  //       $provincia_origen = "";
  //       $localidad_origen = "";
  //       $sucursal_origen = "";
		
		// //Limpio todos los pedidos pendientes
		// $pedidosController = new PedidosController();
		// $pedidosController->abandonarPedidosPendientes();

		// $sucursalesController = new SucursalesController;

		// $re_padrews = $objCom->devolverDomicilioPadre(); 
		
		// $datos = array();
		// $datos[0] = $re_padrews->extradata;
					
		// $localidades = SucursalesController::localidades($datos[0]->PROVINCIA);		
		// $sucursalesImpo = SucursalesController::sucursales( $datos[0]->PROVINCIA, 0 , 'I' )	;
		
		// //find estado del envio = cargado	
		// $limite = ParametroController::getParametro('WEB_LIMITACION_CARGA_ENVIOS');	
		// $envios = Envios::whereIn('id_estado', [$estadoEnvio, $estadoEnvioEnProceso])
		// ->where( 'id_user', Auth::user()->id  )
		// ->where('tipo_producto','OF')
		// ->orderBy( 'origen_provincia', 'ASC')
		// ->orderBy( 'origen_sucursal', 'DESC')
		// ->orderBy( 'id', 'DESC')->get();
		
  //       $enviosProcesados = array();
		// $error = '';
		// $flag_error = false;	
		// $lista = array();	
		// $criterio_sucursal = Session::get('criterio_sucursal');
		// $criterio_provincia = Session::get('criterio_provincia');
		// Session::forget('criterio_sucursal');
		// Session::forget('criterio_provincia');
		// $plantas = SucursalesController::sucursalesplanta(); //SUCURSALES CON INDICE NIS DE IMPO (I) Y ENTREGA (E)
		// //$cpImpoFixed = ParametroController::getParametro('CPIMPOSICIONFIXED'); // La carga la realiza central paq
		// $cpImpoFixed = "";

		// if (isset( $envios[0] ) ){
		// 	foreach ($envios as $envio){
		// 		$destino_localidad = $envio->destino_localidad;
		// 		$tipo = 'D';
		// 		$sucursalDestino = "";
		// 		$cpdestino = ($tipo=="D")?$envio->destino_cp:$cpImpoFixed;
		// 		$valor = str_replace(',','.',$envio->valor );	

		// 		if ( (isset($datos[0]->LOCALIDAD)) && (trim($datos[0]->LOCALIDAD) != "") )
		// 			$remitente_localidad = $datos[0]->LOCALIDAD; //1.1.1
		// 		else
		// 			$remitente_localidad = $datos[0]->provincia; //1.1.1
										
		// 		if ( (isset($envio->destino_cod_area_celular)) && (trim($envio->destino_cod_area_celular) != "") )						
		// 			$celular = $envio->destino_cod_area_celular ."". $envio->destino_celular;
		// 		else
		// 			$celular = $envio->destino_celular;

		// 		$esPudo = false; // kb-156 - add line.
		// 		$sucursalImposicion = '';	

		// 		if( isset($plantas[$envio->origen_sucursal  . "_I"]->codPlanta )){
		// 			$sucursalImposicion = $plantas[$envio->origen_sucursal  . "_I"]->codPlanta;
		// 		}
		// 		else { // kb-156 - add else.
		// 			$esPudo = substr($envio->origen_sucursal, 0, 3) == "999";
		// 			if ( $esPudo )
		// 				$sucursalImposicion = "999";
		// 		}

		// 		/*print_r('<pre>');
		// 		print_r($envio);
		// 			print_r('</pre>');
		// 			die();*/
		// 			$logistica = 'oficio judicial';
		// 			$pickupDias = '';
		// 			$pickupTurno = '';
		// 			$tnOrigen = '11111-'.$envio->destino_nombre.'-'.$envio->destino_direccion.'-'.$envio->destino_calle;
		// 			$valorPublicado = '';
		// 			$finishing1 = '';
		// 			$finishing2 = '';
		// 			$finishing3 = '';

		// 			// kb-166 - add if.
		// 			if ( $esPudo ) { 
		// 				$locker_id = substr($envio->origen_sucursal, 3);
		// 				$data_locker_kb_166 = LockerPudoController::getLockerById($locker_id);
		// 				if ( $data_locker_kb_166->exist ) {
		// 					$finishing3 = $data_locker_kb_166->data_parse->codprov_coma_cp;
		// 				}
		// 			}
		// 			// kb-166 - end if.

		// 			//Origen
		// 			$cod_area_telefono = '';
		// 			$cod_area_telefono = '';

		// 			$alturaRemitente = '-';
		// 			$cod_area_telefonoRemitente = '';
		// 			$celularRemitente = '';
		// 			$observacionesRemitente = '';

///////////////////////////////////////////////////////////////////////
					$objCom = new comunesController();
					$res_usr = $objCom->devolverPadre();
					$nroCliente = $res_usr->extradata->nroCliente;

					$re_padrews = $objCom->devolverDomicilioPadre();
					
					$lista['listaEnvios'][] = array(
						'idWeb' 				=> $envio->id, 
						'tipoDeEvento' 			=> 1, 
						'idCliente' 			=> $nroCliente,
						'idDeVendedor' 			=> $nroCliente, 
						'tipoDeEntrega' 		=> 'D', 
						'fechaDeVenta' 			=> date('Y-m-d'), 
						'tipoProducto' 			=> $envio->tipo_producto, 
						'peso' 					=> $request->servicio, //es el valor para cotizar 
						'alturaPaquete' 		=> 1, 
						'anchoPaquete' 			=> 1, 
						'largoPaquete' 			=> 1,
						'valorDeclarado' 		=> 1.0,  
						'codigoDeMaterialSAP' 	=> null,
						'categoriaDeProducto' 	=> 1,
						'sucursalDestino'    	=> '',
						'sucursalImposicion' 	=> '',
						'logistica' 			=> 'CPA',	
						'pickupDias'			=> '',
						'pickupTurno'			=> '',
						'tnOrigen'				=> '11111-destinoNombre-destinoDireccion-destinoCalle',
						'valorPublicado'		=> '',
						'finishing1'			=> '',
						'finishing2'			=> '',
						'finishing3'			=> '',
						'destinatario' => array(
							"razonSocial" 				=> 'envio_destino_nombre',
							"domicilio" 				=> null,
							"calle" 					=> 'envio_destino_calle',
							"altura" 					=> 'envio_destino_altura',
							"localidad" 				=> 'envio_destino_localidad',
							"codigoProvincia" 			=> $envio->destino_provincia,
							"piso" 						=> 'envio_destino_piso',
							"departamento" 				=> 'envio_destino_departamento',
							"codDeAreaTelefonico" 		=> 'envio_destino_cod_area',
							"telefono" 					=> 'envio_destino_telefono',
							"celular" 					=> 'envio_destino_celular',
							"mail" 						=> 'envio_destino_mail',
							"observacionesDelDomicilio" => 'envio_destino_observaciones',
							"cpdestino" 				=> ''
						),
						'remitente' => array(
							"razonSocial" 				=> 'envio_origen_nombre',
							"domicilio" 				=> null,
							"calle" 					=> $re_padrews->extradata->CALLE,
							"altura" 					=> '-',
							"localidad" 				=> $re_padrews->extradata->LOCALIDAD,
							"codigoProvincia" 			=> $re_padrews->extradata->PROVINCIA,
							"piso" 						=> $re_padrews->extradata->PISO,
							"codDeAreaTelefonico" 		=> '',
							"telefono" 					=> $re_padrews->extradata->TELEFONO,
							"celular" 					=> '',
							"mail" 						=> $re_padrews->extradata->EMAIL,
							"observacionesDelDomicilio" => '',
							"departamento" 				=> $re_padrews->extradata->DEPARTAMENTO,
							"cpremitente" 				=> $re_padrews->extradata->CP
						)		
					);
										

						/*	
							Estos datos se llenan en el caso de que existan envios cargados previamente correctamente y tiene que forzar la
							provincia, localidad y sucursal de origen para que nunca sean distintas.
						*/
					// 	if ($provincia_origen == ""){
					// 		$provincia_origen = $envio->origen_provincia;
					// 		$localidad_origen = $envio->origen_localidad;
					// 		$sucursal_origen  = $envio->origen_sucursal;
					// 	}	
					// }

					
				//	var_export($lista);
				//	DIE();
					
					// Obtengo URL
					$ws = new WSController();
					$url = WSController::getWS('validoPreimposiciones');
					$result = $ws->clientMetodPost($url, $lista);
					$resultArray = json_decode($result);

					dd($url, $lista, $resultArray);

					if(isset($resultArray->cod) && $resultArray->cod == 0 ){
						
						// Pedido
						//$newPedido = new Pedidos;	
						//$newPedido->id_estado_pedido = $estadoInicial;	
						//$newPedido->id_user =  Auth::user()->id;						
						//$newPedido->save();

						//$ultimoPedido = Pedidos::where( 'id_estado_pedido', $estadoInicial )->where( 'id_user', Auth::user()->id)->orderBy('created_at', 'DESC')->limit(1)->get(); 
						//$idPedido = $ultimoPedido[0]->id;			
						
						// Historial Pedido
						$newPedido = new PedidosHistorial;	
						$newPedido->id_pedido = $pedido->id;	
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
					// }else{
						
					// 	$error = 'Se produjo un error en la carga, volvé a intentarlo en unos minutos';									
					// 	$msg = "WS validoPreimposiciones - Estado: ERROR  \n" ;
					// 	$msg .=  $resultArray->msg . "\n";											
					// 	$subj = "WS validoPreimposiciones";																
					// 	$email = ParametroController::getParametro('MAIL_ERROR');	
					// 	$email_CC = ParametroController::getParametro('MAIL_ERROR_CC');
					// 	//mando mails 
					// 	$user = '';
					// 	if(	Auth::user()->id){
					// 		$user = Auth::user();
					// 		$usu_id = Auth::user()->id;	 
					// 	}	
						
					// 	\Mail::to( $email )->cc( $email_CC )->send(new ErrorMail($user, $msg, $subj));
					// 	$objCom = new comunesController();	
					// 	$objCom->auditar($request,$usu_id, "validaPreImposicion - 02","PedidosController\\index",'{"user_id":"'.$usu_id.'"," error": "Estado ERROR" ,"msg":"'.$msg.'"}');
					// 	//return redirect('/ck_envio')->with('warning', 'Hay un error en la carga del envío.'); 
						
	
					// 	Envios::where([['id_user','=', Auth::user()->id]] )->whereIn('id_estado', [$estadoEnvio, $estadoEnvioEnProceso, $estadoEnvioMasivo])->update(['id_estado'=> $estadoDescartado]);
						
					// 	return redirect('/dashboard')->with('warning', $error ); 
					}
									
					if(!$objCom->tieneDatos()){
						 return redirect('datosadicreq');
					}
					$enviosTable = new EnviosController();
					$sucursalesController = new SucursalesController;

					$enviosProcesados = array();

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
			// }else{					
			// 		$salida = 'Sin Oficios cargados';
			// 		$cantidad_envios = COUNT($envios);
			// }
			// $toleranciaPesoGramos = array();

			// $toleranciaPesoMaximo = array();
			// $toleranciaPorcentaje = array();
			// $hash_toleranciaPesoGramos = array();
			
			// // Obtengo URL
			// $url = WSController::getWS('consultaTipoProductoCliente');
			// $datosWS = ["nroClienteSap"=>(string)$nroCliente];	
			// $resultWS = $ws->clientMetodPost($url, $datosWS);
			// $resTipoProd = json_decode($resultWS);
			
			//  // var_export($resTipoProd);
			//  // die();
			
			// $res_productos = array();
			// if ( (isset($resTipoProd->entity)) && (isset($resTipoProd->entity->clienteResp)) ){
			// 	$res_productos = $resTipoProd->entity->clienteResp;
			// }
			// $existeTipoEntregaLocker = false; // add line kb-93
			// $tipoProductos = array(); 
			// for ($i=0;$i<COUNT($res_productos);$i++){
			// 	$objhash = new \stdClass();
			// 	$objhash->codigoProducto = $res_productos[$i]->codigoProducto;
			// 	$objhash->descripcionProd = $res_productos[$i]->descripcionProd;
			// 	$objhash->pesoMax = (float)$res_productos[$i]->pesoMax;
			// 	$objhash->tipoEntrega = $res_productos[$i]->tipoEntrega;
			// 	$objhash->tolerancia = (float)$res_productos[$i]->tolerancia;
			// 	$objhash->pesoMaximoPermitido = $this->getCalculoTolerancia($objhash->pesoMax,$objhash->tolerancia);
			// 	if (!isset($hash_toleranciaPesoGramos[$objhash->codigoProducto . "_" . strtoupper($objhash->tipoEntrega)])){
			// 		$tipoProductos[] = $objhash;
			// 		$hash_toleranciaPesoGramos[$objhash->codigoProducto. "_" . strtoupper($objhash->tipoEntrega)] = "X";
			// 	}
			// 	$toleranciaPesoGramos[$objhash->codigoProducto . "_" . strtoupper($objhash->tipoEntrega)] = $objhash->pesoMaximoPermitido;
			// 	$toleranciaPesoMaximo[$objhash->codigoProducto . "_" . strtoupper($objhash->tipoEntrega)] = $objhash->pesoMax;
			// 	$toleranciaPorcentaje[$objhash->codigoProducto . "_" . strtoupper($objhash->tipoEntrega)] = $objhash->tolerancia;
			// 	if ( strtoupper($objhash->tipoEntrega) == "LOCKER" && $existeTipoEntregaLocker == false ) { 
			// 		$existeTipoEntregaLocker = true; 
			// 	}
			// }
			// if(!isset($tipoProductos[0])){
			// 	return redirect('/login')->with('warning', 'Se ha terminado la sesión');	
			// }
			// $maximo_altura = ParametroController::getParametro('MAXIMO_PERMITIDO_ALTURA_ENVIO');
			// $maximo_ancho  = ParametroController::getParametro('MAXIMO_PERMITIDO_ANCHO_ENVIO');
			// $maximo_largo  = ParametroController::getParametro('MAXIMO_PERMITIDO_LARGO_ENVIO');
			// $maximo_laa    = ParametroController::getParametro('MAXIMO_PERMITIDO_LARGO_ANCHO_ALTO');
			
			// //	var_export($tipoProductos);
			// //	die();
		
			// $qsql = "exec dbo.[WEB_CAMARAS] ";
			// $camara= DB::select($qsql);
				
			// for ($i=0;$i<COUNT($camara);$i++){
			// 	$camaras[$i] = array(
			// 		"ID"		 =>$camara[$i]->ID,
			// 		"TITULO"	 =>$camara[$i]->TITULO
			// 	);
			// };

			//$chatbot = ParametroController::getParametro('CHATBOT_VISIBLE');

			// return view('oficios.oficios', [
			// 	'provincias' => $sucursalesController->provincias(),
			// 	'sucursales' => $sucursalesImpo["sucursales"], 
			// 	'tabla' => $salida,
			// 	'origen_nombre' => $razonSocial,
			// 	'datos_facturacion' => $datos[0],
			// 	'cant_envios' => $cantidad_envios,
			// 	'modals' => $this->getModals("0",["size"=>"LARGE"]),
			// 	'criterio_sucursal' => $criterio_sucursal,
			// 	'criterio_provincia' => $criterio_provincia,
			// 	'provincia_origen' => $provincia_origen,
			// 	'localidad_origen' => $localidad_origen,
			// 	'sucursal_origen'  => $sucursal_origen,
			// 	'tolerancia' => $toleranciaPesoGramos,
			// 	'toleranciaPesoMaximo' => $toleranciaPesoMaximo,
			// 	'toleranciaPorcentaje' => $toleranciaPorcentaje,
			// 	'tipoProductos' => $tipoProductos,
			// 	'carga_limite'=> $limite,
			// 	'maximo_altura' => $maximo_altura,
			// 	'maximo_ancho'  => $maximo_ancho,
			// 	'maximo_largo'  => $maximo_largo,
			// 	'maximo_laa'  => $maximo_laa,
			// 	'existeTipoEntregaLocker' => $existeTipoEntregaLocker,
			// 	'camaras' => $camaras,
			// 	'chatbot' => $chatbot
			// ]);						
	}
}

