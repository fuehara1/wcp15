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

class CPAController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function cargaEnvio(Request $request,$origen_envio = null)
    {
		$userController = new \App\Http\Controllers\UserController();	
		
		if($userController->loginCheck() == false){
			return redirect('/logout');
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
		$plantas = SucursalesController::sucursalesplanta();
		$cpImpoFixed = "";

		if (isset( $envios[0] ) ){
			foreach ($envios as $envio){
				$destino_localidad = $envio->destino_localidad;
				$tipo = 'D';
				$sucursalDestino = "";
				$cpdestino = ($tipo=="D")?$envio->destino_cp:$cpImpoFixed;
				$valor = str_replace(',','.',$envio->valor );	

				if ( (isset($datos[0]->LOCALIDAD)) && (trim($datos[0]->LOCALIDAD) != "") )
					$remitente_localidad = $datos[0]->LOCALIDAD;
				else
					$remitente_localidad = $datos[0]->provincia;
										
				if ( (isset($envio->destino_cod_area_celular)) && (trim($envio->destino_cod_area_celular) != "") )						
					$celular = $envio->destino_cod_area_celular ."". $envio->destino_celular;
				else
					$celular = $envio->destino_celular;

				$esPudo = false; // kb-156 - add line.
				$sucursalImposicion = '';	

				if( isset($plantas[$envio->origen_sucursal  . "_I"]->codPlanta )){
					$sucursalImposicion = $plantas[$envio->origen_sucursal  . "_I"]->codPlanta;
				}
				else {
					$esPudo = substr($envio->origen_sucursal, 0, 3) == "999";
					if ( $esPudo )
						$sucursalImposicion = "999";
				}

				$logistica = 'cpa';
				$pickupDias = '';
				$pickupTurno = '';
				$tnOrigen = '11111-'.$envio->destino_nombre.'-'.$envio->destino_direccion.'-'.$envio->destino_calle;
				$valorPublicado = '';
				$finishing1 = '';
				$finishing2 = '';
				$finishing3 = '';

				if ( $esPudo ) { 
					$locker_id = substr($envio->origen_sucursal, 3);
					$data_locker_kb_166 = LockerPudoController::getLockerById($locker_id);
					if ( $data_locker_kb_166->exist ) {
						$finishing3 = $data_locker_kb_166->data_parse->codprov_coma_cp;
					}
				}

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
					'idCliente' => $nroCliente,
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

					'destinatario' => array(
						"razonSocial"=>  $envio->destino_nombre,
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
						 "cpdestino"=> $cpdestino
					),		 
						'remitente' => array( "razonSocial"=> $envio->origen_nombre,
						"domicilio"=> null,
						"calle"=> $datos[0]->CALLE,
						"altura"=> $alturaRemitente,
						"localidad" => $remitente_localidad,
						"codigoProvincia"=>$datos[0]->PROVINCIA,
						"piso"=> $datos[0]->PISO,
						"codDeAreaTelefonico"=> $cod_area_telefonoRemitente,
						"telefono"=> $datos[0]->TELEFONO,
						"celular"=> $celularRemitente,
						"mail"=>$datos[0]->EMAIL,
						"observacionesDelDomicilio"=>$observacionesRemitente,
						"departamento"=> $datos[0]->DEPARTAMENTO,
						"cpremitente"=> $datos[0]->CP
					)		
				);

				if ($provincia_origen == ""){
					$provincia_origen = $envio->origen_provincia;
					$localidad_origen = $envio->origen_localidad;
					$sucursal_origen  = $envio->origen_sucursal;
				}	
			} //endforeach

					
			// Obtengo URL
			$url = WSController::getWS('validoPreimposiciones');
			$result = $ws->clientMetodPost($url, $lista);
			$resultArray = json_decode($result);
					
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
					
					$envioMod->tn = '11111-'.$envioMod->destino_nombre.'-'.$envioMod->destino_direccion.'-'.$envioMod->destino_calle;
					$envioMod->logistica = 'cpa';
					$envioMod->save();
				
					$envioMod->year_cpa				= $envioMod->destino_direccion;
					$envioMod->expe_cpa				= $envioMod->destino_nombre;
								
					$qsql = "exec dbo.[WEB_CAMARAS] @idCAMARA=".$envioMod->destino_calle;
					$camara = DB::select($qsql);
				
					$envioMod->camara_cpa = $camara[0]->TITULO;
				
					$suc_origen = SucursalesController::getProvinciaById( $envioMod->origen_provincia );
					$envioMod->origen_provincia_nombre = $suc_origen["nombre"];
					$suc_destino = SucursalesController::getProvinciaById( $envioMod->destino_provincia );
					$envioMod->destino_provincia_nombre = $suc_destino["nombre"];
					$envioMod->estadoWeb = $preImposicion->estado;
					$envioMod->comentario = $preImposicion->comentario;
					$envioMod->tn = $preImposicion->tn;
					$enviosProcesados[] = $envioMod;								
				} //endforeach
				
				if($flag_error){
					$msg = "WS validoPreimposiciones - Estado: ERROR " ;
					
					foreach($enviosProcesadosError as $envioProcesadoError){
						$msg .= " Descripcion: " . $envioProcesadoError["comentario"] ;
						$msg .= " Envio id : " . $envioProcesadoError["id"] ;
					}
					
					$usu_id = Auth::user()->id;											
					$objCom->auditar($request,$usu_id, "validaPreImposicion","PedidosController\\index",'{"user_id":"'.$usu_id.'"," error": "Estado ERROR" ,"msg":"'.$msg.'"}');							
				}
			} else {
						
				$error = 'Se produjo un error en la carga, volvé a intentarlo en unos minutos';									
				$msg = "WS validoPreimposiciones - Estado: ERROR  \n" ;
				$msg .=  $resultArray->msg . "\n";	
				$msgLog = "WS validoPreimposiciones - Estado: ERROR ". $resultArray->msg;										
				$subj = "WS validoPreimposiciones";																
				//$email = ParametroController::getParametro('MAIL_ERROR');	
				//$email_CC = ParametroController::getParametro('MAIL_ERROR_CC');
				//mando mails 
				$user = '';

				if(	Auth::user()->id){
					$user = Auth::user();
					$usu_id = Auth::user()->id;	 
				}	
				
				CustomLogger::logError(17, $msgLog);
				//\Mail::to( $email )->cc( $email_CC )->send(new ErrorMail($user, $msg, $subj));
				//$objCom = new comunesController();	
				//$objCom->auditar($request,$usu_id, "validaPreImposicion - 02","PedidosController\\index",'{"user_id":"'.$usu_id.'"," error": "Estado ERROR" ,"msg":"'.$msg.'"}');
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
					if ( isset($plantas[$envioProcesado->origen_sucursal . "_I"]))
						$enviosProcesados[$key]->origen_sucursal_desc = $plantas[$envioProcesado->origen_sucursal . "_I"]->descripcion;
					else
						$enviosProcesados[$key]->origen_sucursal_desc = "";
				}
			}		
					
			if(count($enviosProcesados) > 0){
				$salida = $enviosTable->makeTableEnvios2($enviosProcesados,"","CPA",$request);
				$cantidad_envios = COUNT($enviosProcesados);
			}else{
				$salida = 'No se pudieron obtener los CPA, intentelo nuevamente.';
				$cantidad_envios = 0;
			}
		}else{					
			$salida = 'Sin CPA cargados';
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
			return redirect('/login')->with('warning', 'Se ha terminado la sesión');	
		}
		
		$maximo_altura = ParametroController::getParametro('MAXIMO_PERMITIDO_ALTURA_ENVIO');
		$maximo_ancho  = ParametroController::getParametro('MAXIMO_PERMITIDO_ANCHO_ENVIO');
		$maximo_largo  = ParametroController::getParametro('MAXIMO_PERMITIDO_LARGO_ENVIO');
		$maximo_laa    = ParametroController::getParametro('MAXIMO_PERMITIDO_LARGO_ANCHO_ALTO');
		
		$qsql = "exec dbo.[WEB_CAMARAS] ";
		$camara= DB::select($qsql);
			
		for ($i=0;$i<COUNT($camara);$i++){
			$camaras[$i] = array(
				"ID"		 =>$camara[$i]->ID,
				"TITULO"	 =>$camara[$i]->TITULO
			);
		}

		$chatbot = ParametroController::getParametro('CHATBOT_VISIBLE');

		return view('cpa.cpa', [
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

	public function getCalculoTolerancia($pesoMax,$tolerancia)
	{
		return ( $pesoMax + ( ($tolerancia * $pesoMax)/100 ) ) * 1000;
	}

	public function getModals($fade = "", $extradata = "")
	{
		$objCom = new comunesController();
		return $objCom->getModals($fade, $extradata);
	}

}

