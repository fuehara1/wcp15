<?php

namespace App\Http\Controllers;

use App\comunes;
use App\CustomLogger;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Controllers\EstadosPedidosController;

use App\Mail\PagoCanceladoMail;
use App\Mail\ErrorMail;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

use App\User;
use App\Parametros;
use App\MediosDePago;
use App\TipoDePago;
use App\Envios;
use App\SaldoTemp;
use App\Decidir;
use App\Pedidos;
use App\EstadosPedidos;
use App\EstadosEnvios;
use App\PedidosHistorial;

use Session;

/**
 * class PedidosController
 *
 * @modifications
 * 07/11/2018 - SP   - 1.0.1 - Se modifica el envio de id pedido por el nroTicket de decidir al actualizar el saldo.
 * 15/04/2019 - SP   - 1.0.2 - set_time_limit en ejecucion del pago, para que mantenga la espera de la respuesta.
 *
 */
class SPSDecidirController extends Controller
{
	
	const SPSDECIDIR_APROBADA = 'approved';
	const SPSDECIDIR_RECHAZADA = 'rejected';
	const SPSDECIDIR_REVISION = 'review';
	
	private $sandbox;
	private $public_key;
	private $private_key;
	private $clienteId;
	private $ambiente;
	

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {		
        $this->middleware('auth');
		
		$this->sandbox = ParametroController::getParametro('WEB_SPSDECIDIR_URL_SANDBOX');
		$this->public_key = ParametroController::getParametro('WEB_SPSDECIDIR_PUBLIC_KEY');
		$this->private_key = ParametroController::getParametro('WEB_SPSDECIDIR_PRIVATE_KEY');
		$this->clienteId = ParametroController::getParametro('WEB_SPS_DECIDIR_NRO_COMERCIO');
		$this->ambiente = ParametroController::getParametro('WEB_SPSDECIDIR_AMBIENTE');
		
    }
	
	
	
	public function listarParametros(Request $request){
		
	
			if( Auth::user() && (Auth::user()->can('settings'))){     
				
				$par = Parametros::where('ID','=','WEB_SPSDECIDIR_AMBIENTE')->first();
				$entorno = $par['VALOR'];

				$par2 = Parametros::where('ID','=','WEB_SPS_DECIDIR_NRO_COMERCIO')->first();
				$nroComercio = $par2['VALOR'];
				
				$par3 = Parametros::where('ID','=','WEB_SPS_DECIDIR_NOMBRE_METODO_PAGO')->first();
				$nombre_metodo = $par3['VALOR'];
				
				$par4 = Parametros::where('ID','=','WEB_SPSDECIDIR_PUBLIC_KEY')->first();
				$public_key = $par4['VALOR'];
				
				$par5 = Parametros::where('ID','=','WEB_SPSDECIDIR_PRIVATE_KEY')->first();
				$private_key = $par5['VALOR'];
				
				$par6 = Parametros::where('ID','=','WEB_SPSDECIDIR_URL_SANDBOX')->first();
				$url_sanbox = $par6['VALOR'];
				
				$todos_medios =  MediosDePago::where([  ['proveedor', '=', 'SPS Decidir'] ])->get();
				
				return view('configuraciones.spsdecidir', ['entorno' => $entorno, 'numero_comercio' => $nroComercio, 'nombre' => $nombre_metodo, 'medios' => $todos_medios, 'public_key' => $public_key, 'private_key' => $private_key, 'url_sanbox'=> $url_sanbox]);
				
			}else{
				
				return redirect('/login');
				
			}	
		
	}
	
	public function guardarParametros(Request $request){
			
			if( Auth::user() && (Auth::user()->can('settings'))){     
				
				Parametros::where('ID', 'WEB_SPSDECIDIR_AMBIENTE')
							  ->update(['VALOR' => $request->entorno]);
							  
				Parametros::where('ID', 'WEB_SPS_DECIDIR_NRO_COMERCIO')
							  ->update(['VALOR' => $request->numero_comercio]);	
							  
				Parametros::where('ID', 'WEB_SPS_DECIDIR_NOMBRE_METODO_PAGO')
							  ->update(['VALOR' => $request->nombre]);
							  
				Parametros::where('ID', 'WEB_SPSDECIDIR_PUBLIC_KEY')
							  ->update(['VALOR' => $request->public_key]);

				Parametros::where('ID', 'WEB_SPSDECIDIR_PRIVATE_KEY')
							  ->update(['VALOR' => $request->private_key]);						  
				
				Parametros::where('ID', 'WEB_SPSDECIDIR_URL_SANDBOX')
							  ->update(['VALOR' => $request->url_sanbox]);			
		
				MediosDePago::where([ ['proveedor', '=', 'SPS Decidir'] ])->update(array('activa' => 0));
				
				foreach($request->medio as $medio){	
					MediosDePago::where([['proveedor', '=', 'SPS Decidir'] , ['id_medio', '=', $medio ]])->update(array('activa' => 1));
				}
				
				return redirect()->to('/admin/spsdecidir');
				
			}else{
				
				return redirect('/login');
				
			}	
	}	

    	
	/**
	* @autor SPantaleo
	* @description : Generacion de Token de Pago Decidir
	*/
	
	public function paymentFormularioPagoDecidir(Request $request){
		//  dd($request->all());
		
		$id_user  = Auth::user()->id;
			
		if(Auth::user()->id){	
						
			//Se cancela review y se unifica
			$estadoInicial = EstadosPedidosController::getEstadoPedidoId( 'checkout' );
			
			$estadoAbandonado = EstadosPedidosController::getEstadoPedidoId( 'abandoned' );
			
			if($request->tipo == 2){
				//carga de saldo
				$estadoPago = EstadosPedidosController::getEstadoPedidoId( 'payment_saldo' );		
			}else{
				$estadoPago = EstadosPedidosController::getEstadoPedidoId( 'payment_decidir' );
			}										
					
			//Estado Envio en proceso de pago						
			$estadoEnvioPago = EstadosEnviosController::getEstadoEnvioId( 'payment' );				
	
			//dd($estadoInicial, $estadoAbandonado, $request->tipo, $estadoPago, $estadoEnvioPago);

			// por carga de saldo
			if(isset($request->tipo_saldoModal)){
				if(!is_numeric($request->carga_saldoModal) || $request->carga_saldoModal <= 0){
					return redirect('/saldo')->with('warning', "El monto no es valido");
				}		
				
				Pedidos::where( 'id_user', Auth::user()->id)
				->where( 'id_tipo_pago', 2 )
				->where( 'id_estado_pedido', $estadoPago )
				->update([ 'id_estado_pedido'=> $estadoAbandonado ]);
					
				// Solo para seguimiento de carga de saldo					
				// Pedido
				$newPedido = new Pedidos;	
				$newPedido->id_estado_pedido = $estadoInicial;	
				$newPedido->id_user =  Auth::user()->id;
				$newPedido->monto =  $request->carga_saldoModal;	
				$newPedido->id_tipo_pago =  2;		
				$newPedido->id_medios_de_pagos = $request->medio;
				$newPedido->id_estado_pedido = $estadoPago;
				$newPedido->tipo_saldo = $request->tipo_saldoModal;					
				$newPedido->save();
				
				$metodo = 'saldo';
								
			}else{				
				//Valida si el usuario esta logueado
				$userController = new \App\Http\Controllers\UserController();	
				if($userController->loginCheck() == false){
					return redirect('/logout');
				}
				
				//Pedidos
				$pedidosInicial = Pedidos::whereIn('id_estado_pedido', [$estadoInicial, $estadoPago])
				->where( 'id_user', Auth::id())
				->where( 'id', $request->id_pedido)
				->orderBy('id', 'DESC')
				->limit(1)
				->get();
			
				$idPedidosInicial = array();
				foreach($pedidosInicial as $pedido){
					$idPedidosInicial[] = $pedido->id;
				}
				
				
				$envios = Envios::where('id_estado', $estadoEnvioPago)
				->where( 'id_user', Auth::id() )
				->whereIn('id_pedido', $idPedidosInicial)
				->get(); 	
							
				if(count($envios) > 0){	   
				   
					// Actualizo el estado del pedido // ver transaccion
					foreach($envios as $envio){
							$actPedido = \App\Pedidos::find($envio->id_pedido);
							if($actPedido->id_estado_pedido == $estadoInicial ){					
								$actPedido->id_estado_pedido = $estadoPago;	
								$actPedido->id_tipo_pago = $request->tipo;	
								//$actPedido->id_medios_de_pagos = $request->medio;									
							}	
							$idPedido = $actPedido->save();
													
							// Historial Pedido
							$newPedido = new PedidosHistorial;	
							$newPedido->id_pedido = $envio->id_pedido;	
							$newPedido->id_user = Auth::user()->id;		
							$newPedido->id_estado_pedido = $estadoPago;	
							$newPedido->save();
					}
				}
							
				Pedidos::where( 'id_user', Auth::user()->id)->where( 'id_estado_pedido', $estadoInicial )->where( 'id', $request->id_pedido)->update([ 'id_tipo_pago'=> 1 ]);
				
				$metodo = 'pedido';
			}
	
			// $pedido = Pedidos::where( 'id_user', Auth::user()->id)->where( ['id_estado_pedido'=> $estadoPago] )->where( 'id', $request->id_pedido)->orderby('id','desc')->limit(1)->get();
			$pedido = Pedidos::where('id_user', Auth::user()->id)
					->where(['id_estado_pedido' => $estadoPago])
					->when($request->id_pedido, function($query) use ($request) {
						return $query->where('id', $request->id_pedido);
					})
					->orderby('id', 'desc')
					->limit(1)
					->get();
			// dd($request->id_pedido);
			
			$idPedidosInicial2 = array();
			foreach($pedido as $pedido2){
				$idPedidosInicial2[] = $pedido2->id;
			}		
			// dd($pedido);
			if(!isset($pedido[0]) || ($request->tipo == NULL ) ){
				switch($request->datoextra){
					case 'envio':
						return redirect('/envio');
					break;
					case 'sie':
						return redirect('/serviciosPostalesListado');
					break;
					case 'oficio':
						return redirect('/oficiosjudiciales');
					break;
					case 'telegrama':
						return redirect('/telegramas');
					break;
				}
				
			}
			 
			$tipo = TipoDePago::where('id', $request->tipo)->get(); 	
			$nombreTipoSaldo = TipoDePago::where('nombre', 'Saldo')->get(); 	
				
			$medioPago = null;
			if( $tipo !=  $nombreTipoSaldo){
				$medio = MediosDePago::where('id_medio', $request->medio)->get(); 
			}	

			if($nombreTipoSaldo[0]->id == $request->tipo && !isset($request->tipo_saldoModal) ) {
							switch($request->datoextra){
								case 'envio':
									//return redirect('/saldo/form');
									return redirect()->route('saldoform', [
										'origen' => "envio", 
										'_token' => $request->_token,
										'id_pedido' => $request->id_pedido
									]);
								break;
								case 'sie':
									//return redirect('/saldo/form');
									return redirect()->route('saldoform', [
										'origen' => "envio", 
										'_token' => $request->_token,
										'id_pedido' => $request->id_pedido
									]);
								break;
								case 'oficio':
									//return redirect('/saldo_oficio/form');
									return redirect()->route('saldooficioform', [
											'origen' => "oficio", 
											'_token' => $request->_token
										]);
								break;
								case 'telegrama':
									return redirect('/saldo_telegrama/form');
								break;
							}					
																	
			}			
			if($request->datoextra){
				$datoExtra = $request->datoextra;
			}else{
				$datoExtra = $request->datoModal;
			}

			$objCom = new comunesController();

			//directamente hacer click
			
			return view('decidir.formulario-pago', [
					   'public_key' => $this->public_key,
					   'medios' => MediosDePago::where([  ['proveedor', '=', 'SPS Decidir'], ['activa', '=', '1'] ])->get(),
					   'sandbox' => $this->sandbox,
					   'metodo' => $metodo,
					   'tipo_saldo' => $request->tipo_saldoModal,
					   'pantalla_origen' => $request->pantallaModal,
					   'id_ped' => $pedido[0]->id, 
					   'modals' => $objCom->getModals(),
					    'extra' => $datoExtra 
					 ]);	
		}else{
			
			return redirect('/login');
		
		}		
	}	
	

	/*
     * Ejecucion del pago por ajax
	 */	
	

	 public function ejecucionDePago(Request $request)
	 {
		//   dd($request->all());
										 
		 if(!isset(Auth::user()->id)){
			 
			 return array( 'error' => 500 , 'msg' => 'Expiro la sessión' );	
			 
		 }
		 
		 set_time_limit(0);	
		 
		 $estadoInicial   = EstadosPedidosController::getEstadoPedidoId( 'payment_decidir' );
		 $estadoPagoSaldo = EstadosPedidosController::getEstadoPedidoId( 'payment_saldo' );
						 
		 //find estado pedido = rechazado	
		 $estadoPedidoRechazado = EstadosPedidosController::getEstadoPedidoId( 'rejected' ); 
		 $estadoPedidoCancelado = EstadosPedidosController::getEstadoPedidoId( 'cancel' ); 	
						 
		 $estadoEnvioPagado      = EstadosEnviosController::getEstadoEnvioId( 'paid_out' );

		 $estadoPedidoFacturado	= EstadosPedidosController::getEstadoPedidoId( 'invoiced' );
		 $estadoPedidoAceptado 	= EstadosPedidosController::getEstadoPedidoId( 'accepted' ); 
		 $estadoAbandonado 		= EstadosPedidosController::getEstadoPedidoId( 'abandoned' );
 
		 $monto = 0;  
		 $usu_id = Auth::user()->id;
		 $user = Auth::user();
	 
		 $objCom = new comunesController();
		 $usuarioPadre = $objCom->devolverPadre();
		 $idCliente = $usuarioPadre->extradata->nroCliente;
				 
		 if(isset(Auth::user()->id)){
			 // acá actualiza todos los registros!!!!!!!!!!!! JCB

			 Pedidos::where( 'id_user', Auth::user()->id)
			 ->whereIn( 'id_estado_pedido',[ $estadoInicial, $estadoPagoSaldo ] )
			 ->orderBy('id', 'DESC')
			 ->where('id', $request->id_pedido)
			 ->update([ 'id_medios_de_pagos'=> $request->mp ]);	
			 			 
			 $pedidosCheckout = Pedidos::where( 'id_user', Auth::user()->id)
			 ->whereIn( 'id_estado_pedido',[ $estadoInicial, $estadoPagoSaldo ] )
			 ->where('id', $request->id_pedido)
			 ->orderBy('id', 'DESC')
			 ->limit(1)
			 ->get();	
			 
			//  dd($pedidosCheckout);

			//  Pedidos::where( 'id_user', Auth::user()->id)
			// 	  ->whereIn( 'id_estado_pedido',[ $estadoInicial, $estadoPagoSaldo ] )
			// 	 ->orderBy('id', 'DESC')
			// 	 ->limit(1)
			// 	 ->update([ 'id_medios_de_pagos'=> $request->mp ]);	
								 
			 $keys_data = array(
				 'public_key' => $this->public_key,
				 'private_key' => $this->private_key
			 );
		  
			 if( isset($pedidosCheckout[0]) ){												
 
				 $id_pedido = $pedidosCheckout[0]->id;
 
				 //Saldo	
				 $monto = (float)trim($pedidosCheckout[0]->monto);					
														 
			 }
			 else{	
				//  $this->errorSPSDecidir( $request, "pedido", "ejecucionDePago" );
				//comento este audit porque no es un error que nos genera inconvenientes de cara al publico, no nos genera reclamos
			 
				 return array( 
					 'error' => 1 , 
					 'msg' => 'No se pudo realizar la operación. Por favor, volvé a intentar en unos minutos.' 
				 );	
			 }
 
			 if( $monto == 0 ){ 
				 
				 $this->errorSPSDecidir( $request, "monto", "ejecucionDePago" );
 
				 return array( 
					 'error' => 1 , 
					 'msg' => 'No se pudo realizar la operación. Por favor, volvé a intentar en unos minutos.' 
				 );	
			 }
				 
			 //Medios de pago
			 //$medios = DB::table('medios_de_pagos')->where( 'id', $id_medio)->get();
 
			 $ambient = $this->ambiente; 	//valores posibles "test" o "prod";
 
			 $connector = new \Decidir\Connector($keys_data, $ambient);
			 
			 //Primeros 6 digitos de la tarjeta
			 $bin = substr($request->cn, 0, 6); 
 
			 $medio_pago = (int)$request->mp;
				 
			 $data = array(
				 "site_transaction_id" => (string)$this->clienteId ."_". (string)$id_pedido, 
				 "token" => $request->t,
				 "customer" => array("id" => (String)Auth::user()->id, "email" => Auth::user()->email ),
				 "payment_method_id" => $medio_pago, // $id_medio,  // ver relaciones de id
				 "bin" => $bin,
				 "currency" => "ARS",		
				 "amount" =>  $monto,								 
				 "installments" => 1, // Cuotas de pago
				 "description" => "compra por WCP",
				 "payment_type" => "single",
				 "sub_payments" => array(),
				 "fraud_detection" => array()
			 );	
 
			 //dd('corte antes de llamar a la tarjeta');
 
			 try {
				 
				 $response = $connector->payment()->ExecutePayment($data);
					 
				 //var_dump($response->getStatus());
				 //die();		
					 
				 $respuesta = $response->getStatus() ;
				 
				 // Pago aprobado
				 if( $response->getStatus() == self::SPSDECIDIR_APROBADA  ){
				 
					 //	echo("Respuest payment<br>");
					 //	print_r($response->getId());
					 //	echo("Grabo<br>");
					 
					 //NroTicket	 - SP 01/10/2018  
					 $nroTicket = $response->getStatus_details()->ticket;
 
					 $id = DB::table('decidir')->insertGetId([
						 'id_decidir' => $response->getId(),
						 'site_transaction_id' => $id_pedido,
						 'payment_method_id' =>$response->getPayment_method_id(),
						 'bin' => $response->getBin(),
						 'amount' => $response->getAmount(),
						 'currency' => $response->getCurrency(),
						 'status' => $response->getStatus(),
						 'date' => $response->getDate(),
						 'ticket' => $nroTicket,
						 'negocio' => 'paqueteria'
					 ]);
								 
					 //find estado pedido = aceptado	
					 $estadoPedidoAceptado = EstadosPedidosController::getEstadoPedidoId( 'accepted' ); 
			 
					 //actualizo estado de pedido		
					 Pedidos::where( 'id_user', Auth::user()->id)
						 ->where('id', $id_pedido )
						 ->whereIn( 'id_estado_pedido',[ $estadoInicial, $estadoPagoSaldo ] )
						 ->update(['id_estado_pedido'=> $estadoPedidoAceptado, 'id_medios_de_pagos'=> $medio_pago]);
										 
					 //actualizo estado de envios
					 $envios = Envios::where( 'id_user', Auth::user()->id)
						 ->where( 'id_pedido', $id_pedido )
						 ->update( ['id_estado' => $estadoEnvioPagado] ); 
					 
					 
					//  $id = DB::table('pedidos_historial')->insertGetId([
					// 	 'id_pedido' => $id_pedido,
					// 	 'id_user' => Auth::user()->id,
					// 	 'id_estado_pedido' => $estadoPedidoAceptado 
					//  ]);										  
					 
					 $datos = array(
						 "nroCliente" => $idCliente,
						 "detalle" => array()
					 );
						 
					 $detalle = array(
						 "importeAModificar" =>trim($pedidosCheckout[0]->monto), 
						 "signo"=> "+",  
						 "codigoTarjeta"=> (int)$pedidosCheckout[0]->id_medios_de_pagos, 
						 "nroCupon"=> $nroTicket,
						 "fechaCupon" => date('Ymd')
					 );
 
					 array_push($datos['detalle'], $detalle);
 
					 $consultarSaldo = WSController::getWS('actualizarSaldo');
					 $url = $consultarSaldo;
					 $clienteWS = new WSController();
					 
					 $json = $clienteWS->clientMetod($url, $datos, "POST");
					 $saldo = json_decode($json, true);
 
					 //dd($saldo);
 
					 if( $saldo['cod'] != 0 ){ //hubo un error en actualizar saldo
 
						 Pedidos::where( 'id_user', Auth::user()->id)
							 ->where('id', $id_pedido )
							 ->update(['actualizar_saldo'=> '1']);
 
						 return;	//me voy para que no me cancele el pedido
					 }
					 
					 $xxxxxxxx 		= new comunesController();
					 $xxxxxxxx->auditar(null,334, "aaaaaaa" ,"aaaaa\\payment",'{"user_id":"334","msg": "'. $url . " - nroTicket " . $nroTicket.'"}');	
					 $payment = new PedidosController();
					 $envios = Envios::where( 'id_user', Auth::user()->id)
					 				->where( 'id_pedido', $id_pedido )
					 				->get(); 
					 
					if($payment->PedidoSIE($envios) ){
					 	$request->ori = 'SIE';
					 }
					 //se cargo correctamente en SAP		
					 if($saldo["cod"] == 0 ){
						//  dd($request->ori);
						 return array( 'error' => 0 , 'msg' => $response->getStatus(),  'pago' => (int)$pedidosCheckout[0]->id_tipo_pago, 'origen' => $request->ori );	
					 }
					 else{
							 
						 // No se pudo cargar el Saldo 							
						 // TODO : Reintenar por CRON
													 
						 // anulo el pago
						 $mensajeAnulacion = $this->anulacionDevolucionPago($response->getId());
						 
						 DB::table('decidir')->insertGetId([
							 'id_decidir' =>  $response->getId(),
								'site_transaction_id' => $id_pedido,
								'payment_method_id' =>$response->getPayment_method_id(),
								'bin' => $response->getBin(),
								'amount' => $response->getAmount(),
								'currency' => $response->getCurrency(),
								'status' => 'cancel:'. $mensajeAnulacion,
								'date' => $response->getDate(),
								'negocio' => 'paqueteria'
						 ]);

						 Pedidos::where( 'id_user', Auth::user()->id)
						 ->where( 'id', $id_pedido )
						 ->update(['id_estado_pedido'=> $estadoPedidoCancelado]);
 
						 $id = DB::table('pedidos_historial')->insertGetId([
							 'id_pedido' => $id_pedido,
							 'id_user' => Auth::user()->id,
							 'id_estado_pedido' => $estadoPedidoCancelado 
						 ]);
						 
						 $msg = 'SPSDecidirController - ejecucionDePago - Error Saldo - ' . $saldo["cod"].' '. $saldo["msg"] . ' monto:' .  $monto. ' pedido:' .  $id_pedido. ' - Se cancelo el pago, cancelacion: '. $mensajeAnulacion ;
					 
						 $this->errorSPSDecidir($request, "Error Respuest payment - cancelacion de pago", "ejecucionDePago", $msg );
						 
						 //le informamos al usuario
						 $this->pagoCanceladoMail($id_pedido);	
						 
						 return array( 'error' => 4 , 'msg' => 'Error al cargar el pago, contactanos',  'pago' => (int)$pedidosCheckout[0]->id_tipo_pago );	
					 
					 }
				 }
				 elseif( $response->getStatus() == self::SPSDECIDIR_REVISION ){
												 
					 $id = DB::table('decidir')->insertGetId([
						 'id_decidir' => $response->getId(),
						 'site_transaction_id' => $id_pedido,
						 'payment_method_id' =>$response->getPayment_method_id(),
						 'bin' => $response->getBin(),
						 'amount' => $response->getAmount(),
						 'currency' => $response->getCurrency(),
						 'status' => $response->getStatus(),
						 'date' => $response->getDate(),
						 'negocio' => 'paqueteria'
					 ]);
					 
					 $msg = 'SPSDecidirController - ejecucionDePago - en revision - ' . $saldo["cod"].' '. $saldo["msg"] . ' monto:' .  $monto. ' pedido:' .  $id_pedido;
				 
					 $this->errorSPSDecidir($request, "Respuest payment review", "ejecucionDePago", $msg );
					 
					 return array( 'error' => 2 , 'msg' => $response->getStatus(),  'pago' => (int)$pedidosCheckout[0]->id_tipo_pago);	
										 
				 }
				 else{	
													
					 Pedidos::where( 'id_user', Auth::user()->id)
					 ->where( 'id_estado_pedido', $estadoInicial )
					 ->update(['id_estado_pedido'=> $estadoPedidoRechazado]);
					 
					 $id = DB::table('pedidos_historial')->insertGetId([
						 'id_pedido' => $id_pedido,
						 'id_user' => Auth::user()->id,
						 'id_estado_pedido' => $estadoPedidoRechazado
					 ]);
				   
					 return array( 'error'=> 2 , 'msg'=> $respuesta   );			  
				 }	
				 
			 } catch(\Exception $e) {
				 
				 // echo("Error Respuest payment<br>"); 
			   
				 // var_dump($e->getData());
				 // die();
				 // var_dump($e->getData()['validation_errors'][0]["param"].' '. $e->getData()['validation_errors'][0]["code"]);
				 // echo "error";	
											 
				 $this->ejecucionDePagoErrorException($e, $id_pedido, $monto, $request);
				 
			 }
 
			 //aca tenemos que ver el flag de actualizar saldo
			 //$error_en_actualizar_saldo;
			 //dd('sigue');
		 }
		 else {
			 return array('error'=> 1 , 'msg'=> 'No se encuentra logueado.' );
		 }	
	 }
 
	
	
	/*
	 *  Error Exception en ejecucion del pago
	 */
	
	public function ejecucionDePagoErrorException($e, $id_pedido, $monto, $request){
		
			$usu_id = Auth::user()->id;
			$user = Auth::user();
		
			if(!method_exists( $e , 'getData' )){
				
				$msg = 'SPSDecidirController - ejecucionDePago - Error Respuest paymen -   monto:' .  $monto. ' pedido:' .  $id_pedido; 
				
				$subj = "Error Respuest paymen ";
								
				$this->errorSPSDecidir($request, "Error Respuest payment", "ejecucionDePago", $msg );
				
				return array('error'=> 6 , 'msg'=> 'Error'  );
			}

			if(!isset( $e->getData()['validation_errors']) ){
				
				$msg = 'SPSDecidirController - ejecucionDePago - Error Respuest paymen -   monto:' .  $monto. ' pedido:' .  $id_pedido; 
				
				$subj = "Error Respuest paymen ";
								
				$this->errorSPSDecidir($request, "Error Respuest payment", "ejecucionDePago", $msg );
				
				return array('error'=> 6 , 'msg'=> 'Error'  );

			}

			//Error de datos tarjeta	
			if( $e->getData()['validation_errors'][0]["code"] == 'invalid_param'  ){

				$objCom = new comunesController();	
				$objCom->auditar($request,$usu_id, "created" , "SPSDecidirController\\". "Error Respuest payment" .' ",{" msg ":"' . "ejecucionDePago - datos de tarjeta invalidos" . '"}');
			
				return array('error'=> 3 , 'msg' => $e->getData()['validation_errors'][0]["param"]   ); 
			}	
			
			//envio repetido
			if( $e->getData()['validation_errors'][0]["code"] == 'repeated' && isset( $e->getData()['validation_errors']) ){
				
				 return array('error'=> 3 , 'msg'=> $e->getData()['validation_errors'][0]["param"].' '. $e->getData()['validation_errors'][0]["code"]  );
				
			}else{

				$msg = 'SPSDecidirController - ejecucionDePago - Error Respuest paymen - ' . $e->getData()['validation_errors'][0]["param"].' '. $e->getData()['validation_errors'][0]["code"] . ' monto:' .  $monto;
				
				$subj = "Error Respuest paymen";
								
				$this->errorSPSDecidir($request, "Error Respuest payment", "ejecucionDePago", $msg );
					
			}	
	}

	
	/**
	 * Anulación del pago en Decidir 
	 */
	public function anulacionDevolucionPago($id_pago){
	
			$ambient = $this->ambiente;
	
			$keys_data = array( 'public_key' => $this->public_key,
								'private_key' => $this->private_key);
	
			$connector = new \Decidir\Connector($keys_data, $ambient);
	
			$data = array();
			$response = $connector->payment()->Refund( $data, $id_pago ); //es el id de la operacion de compra
			
			return $response->getStatus();
	}	
	
	
	/**
	 * errorSPSDecidir envia email y guarda en auditar en caso de error
	 *
	 * metodo = metodo
	 * comp = bloque de error o componente
	 */
	public function errorSPSDecidir( $request ,$comp = '', $metodo='', $msg = '' ){
		
			$usu_id = Auth::user()->id;
			$user = Auth::user();
			
			if( $msg == '' ){
				$msg = 'SPSDecidirController - ejecucionDePago - Error al obtener ' . $comp ;							
			}
			// $subj = "Error al obtener " . $comp ;																	
			// $email = ParametroController::getParametro('MAIL_ERROR');	
			// $email_CC = ParametroController::getParametro('MAIL_ERROR_CC');	 	
								
			//mando mails 
			CustomLogger::logError(93, $msg);
			//\Mail::to( $email )->cc( $email_CC )->send(new ErrorMail($user, $msg, $subj));							
			
			$objCom = new comunesController();	
			$objCom->auditar($request,$usu_id, "created" , "SPSDecidirController\\". $metodo .' ",{" msg ":"' . $msg . '"}');
	
	}
	

	/**
	 * Pago cancelado envio de email al usuario
	 *
	 */
	public function pagoCanceladoMail( $id ){
		
			$user = Auth::user();				
			$cc = new comunesController(); $cc = $cc->obtenerEmail(); // add kb-128									
			//mando mails 
			\Mail::to( $cc )->send(new PagoCanceladoMail($user , $id)); // kb-128, replace Auth::user()->email por $cc
			
	}
	
	
	/* 
	 * Consulta estado de pagos
	 */
		
	public function getListadoPagos() {		
	
		$estados = DB::table('estados_pedidos')->get();
	
		foreach($estados as $key => $estado){
			if($estado->id == 8){
				$estado->descripcion = "Revision";
			}
		
			if( $estado->id <> 6 && $estado->id <> 5 && $estado->id <> 8 && $estado->id <> 13 ){
				unset($estados[$key]);
			}
		
		}
		
		
	
		return view('decidir.consulta_pagos', [
				'estados' => $estados,
		]); 
    }	
		
	public function makeTableListadoPagos($movimientos,$paginas , $opciones) {		
		return view('decidir.tabla_consulta_pagos', [
				'movimientos' => $movimientos,
				'opciones' => $opciones,
				'paginas' => $paginas
		]); 
    }
	
	public function getListadoPagosResultado( Request $request){
		
		$filtros = "";
		$opciones = array();
		$opciones["pagina_actual"] = "";
		
		if(isset($request->pagina)){
			$opciones["pagina_actual"] = $request->pagina;
		}
		
		$usu_id = Auth::id();
		if (!isset($usu_id)){
			echo "Error, ingrese nuevamente al sistema.";
		} else 	{
			
			if(isset($request->id_pedido)){
					$filtros .= " @pID_PEDIDO = " . $request->id_pedido;
			}
			

			if(isset($request->nro_cliente)){
				if($filtros != ""){
					$filtros  = $filtros . ",";
				}
				$filtros .= ' @pNRO_CLIENTE = "' . $request->nro_cliente . '"';
			}
			
			if(isset($request->estado)){
				if($filtros != ""){
					$filtros  = $filtros . ",";
				}
				$filtros .= " @pESTADO = " . $request->estado;
			}
			
			if(isset($request->fhasta)){
				if($filtros != ""){
					$filtros  = $filtros . ",";
				}
				
				$fecha_hasta = explode( "/", $request->fhasta);				
				$hasta = $fecha_hasta[2]."-".$fecha_hasta[1]."-".$fecha_hasta[0];
				
				$filtros .= ' @pFHASTA = "' . $hasta . '"';
			}
			
			if(isset($request->fdesde)){
				if($filtros != ""){
					$filtros  = $filtros . ",";
				}
				
				$fecha_desde = explode( "/", $request->fdesde);				
				$desde = $fecha_desde[2]."-".$fecha_desde[1]."-".$fecha_desde[0];
				
				$filtros .= ' @pFDESDE = "' . $desde . '"';
			}
			$filtros_total = $filtros; // kb-80 add line
			if(isset($request->pagina)){
				if($filtros != ""){
					$filtros  = $filtros . ",";
				}
				$filtros .= " @PageNumber = " . $request->pagina;
			}
			
			$movimientos = DB::select( "exec dbo.WEB_MOVIMIENTOS_DECIDIR_PAG" . $filtros);

			$movimientos_monto_total = DB::select( "exec dbo.WEB_MOVIMIENTOS_DECIDIR_TOT" . $filtros_total);  // kb-80 add line

			//obtengo el numero de paginas y si el resultado es flotante sumo una pagina para el resto
			if(isset($movimientos[0]->TotalRowCount)){
				$total = intval($movimientos[0]->TotalRowCount/100);
				if(is_float($movimientos[0]->TotalRowCount/100)){			
					$total = $total + 1; 
				}
				
				for( $i=1; $i <= $total; $i++ ){
					$paginas[] = $i; 
				}
			}
			
			
			if  ( (COUNT($movimientos) == 0)){
				echo "Sin Movimientos.";
			} else {
				$opciones["total_registros"] = $movimientos[0]->TotalRowCount;	
				$opciones["total_monto"] = $movimientos_monto_total[0]->total;  // kb-80 add line
				echo $this->makeTableListadoPagos($movimientos, $paginas ,$opciones);	
			}
			
		}
	}
	
	
	public function makeTableListadoEnvios($envios ) {		
		return view('decidir.tabla_consulta_envios', [
				'envios' => $envios
		]); 
    }
	
	
	public function getListadoPagosEnvios( Request $request){
		$usu_id = Auth::id();
		
		if (!isset($usu_id)){
			echo "Error, ingrese nuevamente al sistema.";
		} else 	{
				$envios = DB::select("exec dbo.WEB_ENVIOS_PEDIDO " . $request->id_pedido);
							
				// SOLO MUESTRO SUBUSUARIO SI ES UN USUARIO PADRE
				if  ( (COUNT($envios) == 0)){
					echo "Solo carga de Saldo.";
				} else {
											
					echo $this->makeTableListadoEnvios($envios);	
				}

		}
	}
	
	
	
	
}
