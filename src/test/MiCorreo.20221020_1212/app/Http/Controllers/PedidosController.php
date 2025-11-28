<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\Cache;
use App\comunes;
use App\Envios;
use App\EstadosPedidos;
use App\EstadosEnvios;
use App\PedidosHistorial;
use App\Parametros;
use App\Pedidos;
use App\Mail\ErrorMail;
use App\Mail\PagoRecibidoMail;
use App\Mail\PagoRecibidoOficioMail;
use App\Mail\PagoRecibidoMailTiendaNube;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\MediosDePago;
use App\TipoDePago;
use Session;

/**
 * class PedidosController
 *
 * @modifications
 * 13/06/2018 - GCar/SP   - 1.0.1 - Se modifica el payment para que tome la provincia de origen de los datos de facturacion.
 * 14/06/2018 - GCar/SP   - 1.0.2 - Se modifica el payment para que tome la provincia de origen de los datos de facturacion desde devolverPadreWS().
 * 28/06/2018 - SP  	  - 1.0.3 - Se fuerza para que el codigo postal sea "" cuando es sucursal.
 * 17/07/2018 - SP  	  - 1.0.4 - Listado de Pedidos
 * 18/07/2018 - SP/GCar   - 1.0.5 - Se pone el texto literal cuando no tiene texto literal de localidad en el WS.
 * 06/08/2018 - SP  - 1.0.7 - Se agrega al pedido el estado en facturación.
 * 04/07/2019 - SP  - 1.0.8 - Se agrega al pedido la consulta por pickup.
 * jroclaw -> 15/12/20 -> kb-191 - mensaje cuando remitente elije PUDO
 *
 */
class PedidosController extends Controller
{
    public function __construct(){       	
        $this->middleware('auth');
    }

	public function	checkout(Request $request)
	{						
		$method = $request->method();

		//Envios seleccionados
		if ($request->isMethod('post')){				
			$envios_seleccionados = explode(";", $request->id_envios);
		}
	

		//Valida si el usuario esta logueado
		$userController = new \App\Http\Controllers\UserController();	
		if($userController->loginCheck() == false){
			return redirect('/logout');
		}

		$nroCliente = null;
	
		
		if( Auth::id()){
			$user = Auth::user();
			$usu_id = Auth::user()->id;	
   
			//find estado pedido = cart	
			$estadoInicial = EstadosPedidosController::getEstadoPedidoId( 'cart' );					
			//find estado pedido = checkout	
			$estadoPedido = EstadosPedidosController::getEstadoPedidoId( 'checkout' ); 	
			
			//Estado Envio cargado			
			$estadoEnvio = EstadosEnviosController::getEstadoEnvioId( 'loaded' );									
			//Estado Envio en proceso de pago
			$estadoEnvioPago = EstadosEnviosController::getEstadoEnvioId( 'payment' );

			$materialPickUp = ParametroController::getParametro('MATERIAL_PICKUP');

			$texto_posicion = false;

			// //////////////////////////////////
			$objCom = new comunesController();	
			$usuarioPadre = $objCom->devolverDomicilioPadre();

			//$nroCliente = $usuarioPadre["nrocliente"];

			$url = WSController::getWS('novedadesPickup');
			
			$ws = new WSController(); 				
			$result = $ws->clientMetod( $url, array( 
				'nroCliente' => $usuarioPadre["nrocliente"]), 
			'POST' );

			$resultArrayNovedadesPickUp = json_decode($result);

			//dd( 'novedadesPickup: ', $resultArrayNovedadesPickUp->entity );
			// /////////////////////////////////////
				
			//Pedidos
			$pedidos = Pedidos::whereIn('id_estado_pedido', [$estadoInicial, $estadoPedido ])->where( 'id_user', Auth::id())->orderBy('created_at', 'DESC')->limit(1)->get();
				
			if(!isset($pedidos[0])){
				return redirect('/envio')->with('warning', 'Por favor, inicia tu pedido de envio.');
			}
			else {
				$idPedidos[] = $pedidos[0]->id;
			}
				
				
			/*
			 *	Estado del envio en proceso de pago		
			 */	
			if(isset($envios_seleccionados[0])){
				//verifica que los envios seleccionados sean del mismo origen
				$origen = Envios::select('origen_sucursal')->where( 'id_user', Auth::user()->id )->whereIn('id', $envios_seleccionados)->whereIn('id_pedido', $idPedidos)->groupBy('origen_sucursal')->distinct()->get(); 								
				if( isset($origen) && (count($origen ) > 1) ){
					return redirect('/envio')->with('warning', 'Por favor, seleccionar solo una sucursal de origen para cotizar.');						
				}				
				
				Envios::where('id_estado', $estadoEnvio)->where( 'id_user', Auth::user()->id )->whereIn('id', $envios_seleccionados)->whereIn('id_pedido', $idPedidos)->update(['id_estado'=> $estadoEnvioPago]);	 
				
				$envios = Envios::where('id_estado', $estadoEnvioPago)->where( 'id_user', Auth::user()->id )->whereIn('id', $envios_seleccionados)->whereIn('id_pedido', $idPedidos)->get(); 
				
				$envios3 = Envios::where( 'id_user', Auth::user()->id )->whereIn('id_pedido', $idPedidos)->select('id')->get(); 
						
				foreach($envios3 as $env){
					// limpia los envios que están en el pedido y no fueron seleccionados
					if (!in_array($env->id, $envios_seleccionados)) {
						Envios::where( 'id_user', Auth::user()->id )->where('id', $env->id)->whereIn('id_pedido', $idPedidos)->update(['id_estado'=> $estadoEnvio, 'id_pedido' => NULL]);
					}					
				}

			}
			else {		
				//verifica que los envios seleccionados sean del mismo origen
				$origen = Envios::select('origen_sucursal')->where('id_estado', $estadoEnvio)->where( 'id_user', Auth::user()->id )->whereIn('id_pedido', $idPedidos)->groupBy('origen_sucursal')->distinct()->get(); 								
				if( isset($origen) && (count($origen ) > 1) ){
					return redirect('/envio')->with('warning', 'Por favor, seleccionar solo una sucursal de origen para cotizar.');						
				}
											
				Envios::where('id_estado', $estadoEnvio)->where( 'id_user', Auth::user()->id )->whereIn('id_pedido', $idPedidos)->update(['id_estado'=> $estadoEnvioPago]);	 
							
				$envios = Envios::where('id_estado', $estadoEnvioPago)->where( 'id_user', Auth::user()->id )->whereIn('id_pedido', $idPedidos)->get();
			}	
			
			// Si hay envios en el pedido los actualizo de estado
			if(count($envios) > 0){							
				// Actualizo el estado del pedido // ver transaccion
				foreach($envios as $envio){			
					$actPedido = \App\Pedidos::find($envio->id_pedido);
					
					if( $actPedido->id_estado_pedido == $estadoInicial ){					
						$actPedido->id_estado_pedido = $estadoPedido;									
					}	
					
					$actPedido->save();
					
					// Historial Pedido
					$newPedido = new PedidosHistorial;	
					$newPedido->id_pedido = $envio->id_pedido;	
					$newPedido->id_user =  Auth::user()->id;		
					$newPedido->id_estado_pedido = $estadoPedido;	
					$newPedido->save();
				}
					
			}
			else{						
				return redirect('/envio')->with('warning', 'Por favor, cargar envios.');
			}	
										
			//Pedidos
			$pedidosCheckout = Pedidos::where('id_estado_pedido', $estadoPedido)
			->where( 'id_user', Auth::id())
			->orderBy('created_at', 'DESC')
			->limit(1)
			->get();

			//dd($estadoPedido, $pedidosCheckout);
		
			$idpedidosCheckout[] = $pedidosCheckout[0]->id;
		
			if(isset($envios_seleccionados[0])){
				$enviosCheckout = Envios::where('id_estado', $estadoEnvioPago)
				->where( 'id_user', Auth::user()->id )
				->whereIn('id', $envios_seleccionados)
				->whereIn('id_pedido', $idpedidosCheckout)
				->orderBy('id_pedido', 'DESC')
				->get();
				
				//dd($estadoEnvioPago, $envios_seleccionados, $idpedidosCheckout, $enviosCheckout);	
			}
			else {
				$enviosCheckout = Envios::where('id_estado', $estadoEnvioPago)
				->where( 'id_user', Auth::user()->id )
				->whereIn('id_pedido', $idpedidosCheckout)
				->orderBy('id_pedido', 'DESC')
				->get(); 							
			}

			if (isset( $enviosCheckout[0] ) ){			
				$objCom = new comunesController();
				$usuarioPadre = $objCom->devolverPadre();
				$idCliente = $usuarioPadre->extradata->nroCliente;
			
				$datos = array();
				$datos = array("nroOrdenPedido" => $pedidosCheckout[0]->id, 
							   "nroCliente" => $idCliente,
							   ); //987654	 	
							
				foreach ($enviosCheckout as $envio){		
					if($envio->codigo_de_material_SAP == NULL){
						$objCom = new comunesController();	
						$objCom->auditar($request,$usu_id, "checkout","PedidosController\\checkout",'{"user_id":"'.$usu_id.'"," error": "Estado ERROR" ,"msg":"No se pudo obtener el material SAP del envio"}');	
						
						return redirect('/envio')->with('warning', 'Por favor, verifica que existen errores en tus envios.');	
					}
					
					$datos["listaDeEnviosAPreimponer"][] = array(  				
						"materialSAP" => $envio->codigo_de_material_SAP,
						"cantidad" => $envio->cantidad,
						"marcaFranqueo" => "",
						
						"cupon" => "",
					    "materialPickup" => $envio->logistica == 'pickup' ? $materialPickUp : null,
					    // "fechaPickup" => $envio->logistica == 'pickup' ? $resultArrayNovedadesPickUp->entity->fecha_prox_pickup : null,
					    "fechaPickup" => $resultArrayNovedadesPickUp->entity->fecha_prox_pickup
					);									
				}

				// --------------------------
				$nroOrdenPedidoOriginal = $datos['nroOrdenPedido'];
		
				$ws = new WSController(); 
			
				// Obtengo URL
				$url = WSController::getWS('realizarCotizacion');

				$result = $ws->clientMetodPost($url, $datos);
		
				$resultArray = json_decode($result);

				//dd($url, $datos, $resultArray);

				$nroOrdenPedidoModificado = $resultArray->entity->nroOrdenPedido;

				$importePickup = $resultArray->entity->importePickup;
				$importePickup = str_replace("$", "", $importePickup);
				$importePickup = str_replace(",", ".", $importePickup);
				$importePickup = (float)$importePickup;

				$nroOrdenPedidoModificado = $resultArray->entity->nroOrdenPedido;
				$nroOrdenPedidoModificado = str_replace("$", "", $nroOrdenPedidoModificado);
				$nroOrdenPedidoModificado = str_replace(",", ".", $nroOrdenPedidoModificado);
				$nroOrdenPedidoModificado = (float)$nroOrdenPedidoModificado;
				//si el cliente tiene pickup en nroOrdenPedido tendra el monto a cobrar por pickup (descuento aplicado)
				//sino devuelve el nro de id que se envió

				//dd($datos, $resultArray, $nroOrdenPedidoModificado , (float)$idpedidosCheckout[0]);

				if( $nroOrdenPedidoModificado != (float)$idpedidosCheckout[0]){
					$montoPickup = $nroOrdenPedidoModificado;
				}
				else {
					$montoPickup = -1;
				}

				//dd($importePickup, $nroOrdenPedidoModificado, $montoPickup);

				//dd($datos, $resultArray, $montoPickup);
				///terminé realizarCotizacion
				//dd("llamar a [dbo].[WEB_PICKUP_INSERT]");
				
				// --------------------------------------
				
				//$descuentoBonificacion = $result;

				//if( $resultArray->cod == 0 && $importePickup > 0 ){ //modificacion furiosa 27-11
				//if( $resultArray->cod == 0 &&  $montoPickup != -1){
					$filtros = "@p_id_user = '".Auth::user()->id."'";
					$filtros .= ", @p_numero_oferta = '".$resultArray->entity->nroOferta."'";
					$filtros .= ", @p_id_pedido = '".$nroOrdenPedidoOriginal."'";

					$filtros .= ", @p_fechaProximoPickup = '".$datos['listaDeEnviosAPreimponer'][0]['fechaPickup']."'";
					
					$filtros .= ", @p_montoPickUP = '".$montoPickup."'";

					$filtros .= ", @p_materialSAPPickUp = '".$datos['listaDeEnviosAPreimponer'][0]['materialPickup']."'";

					//dd($url, $datos,$resultArray, $filtros);

					$qsql = "exec dbo.[WEB_PICKUP_INSERT] ".$filtros;

					//dd($qsql);
					$result = DB::select($qsql);

					//dd($qsql, $result);
					// -------------------------------------------

					
					
				//}

				if(isset( $resultArray->cod ) && ( $resultArray->cod == 0 ) ){				
					$enviosCheckout->nroOferta = "";
					$enviosCheckout->importeTotal = "";

					///////////////////////////////////////
					foreach ( $resultArray->entity->listaDeEnviosAPreimponer as $envioAPreimponer) {
						if($envioAPreimponer->texto != null){
							$texto_posicion = true;
						}
					}
					///////////////////////////////////////	

					//Se utilizan en la TPL
					if(isset( $resultArray->entity->nroOferta ) and isset($resultArray->entity->importeTotal)){
						$enviosCheckout->nroOferta = $resultArray->entity->nroOferta;
						$enviosCheckout->importeTotal = $resultArray->entity->importeTotal;
																
						if( !isset ($resultArray->entity->listaDeEnviosAPreimponer[0]->precioUnitario) && $resultArray->entity->listaDeEnviosAPreimponer[0]->precioUnitario == NULL ){
									
								$objCom = new comunesController();	
								$objCom->auditar($request,$usu_id, "checkout","PedidosController\\checkout",'{"user_id":"'.$usu_id.'"," error": "Estado ERROR" ,"msg":"No se pudo realizar la cotizacion del envio"}');	
									
									return redirect('/envio')->with('warning', 'Hay envíos que tienen errores, por favor corregir y volvé a intentar cotizarlos.');
						}
								
						$enviosCheckout[0]['cantidad'] = $resultArray->entity->listaDeEnviosAPreimponer[0]->cantidad;
						$enviosCheckout[0]['precioUnitario'] = $resultArray->entity->listaDeEnviosAPreimponer[0]->precioUnitario;
						//dd($enviosCheckout, $resultArray->entity->listaDeEnviosAPreimponer);
						//Guardo datos de los envios -- Pensando que se respeta el order de envio
						for ($i=0; $i< COUNT($resultArray->entity->listaDeEnviosAPreimponer);$i++){
							//dd($resultArray->entity->listaDeEnviosAPreimponer, $enviosCheckout[$i]->id);
							$env = Envios::find($enviosCheckout[$i]->id);
							$env->precioUnitario = $resultArray->entity->listaDeEnviosAPreimponer[$i]->precioUnitario;
							$env->precioTotal = $resultArray->entity->listaDeEnviosAPreimponer[$i]->precioTotal;
							$env->importeTotalPosicion = $resultArray->entity->listaDeEnviosAPreimponer[$i]->importeTotalPosicion;
							$env->nroPosicion = $resultArray->entity->listaDeEnviosAPreimponer[$i]->nroPosicion;	 		
							$env->save();
						}	
					}
					else {												
						$subj = "WS validoPreimposiciones"; 
						$msg = "Sin número de Oferta o Importe total, no se pudo realizar la cotizacion total del pedido";
						
						$email = ParametroController::getParametro('MAIL_ERROR');	
						$email_CC = ParametroController::getParametro('MAIL_ERROR_CC');	 	
											
						//mando mails 
						\Mail::to( $email )->cc( $email_CC )->send(new ErrorMail($user, $msg, $subj));
								
						$objCom = new comunesController();	
						$objCom->auditar($request,$usu_id, "checkout","PedidosController\\checkout",'{"user_id":"'.$usu_id.'"," error": "Estado ERROR" ,"msg":"No se pudo realizar la cotizacion total del pedido"}');	
						
						return redirect('/envio')->with('warning', 'Ocurrió un problema y no pudimos realizar la cotización total del pedido, por favor, vuelva a intentar en unos minutos.');
					}
					
					for ($x=0;$x<COUNT($enviosCheckout);$x++){
						if ( (isset($resultArray->entity->listaDeEnviosAPreimponer[$x]->precioUnitario)) && (isset($enviosCheckout[$x])) )
							$enviosCheckout[$x]['precioUnitario'] = str_replace(".", ",",$resultArray->entity->listaDeEnviosAPreimponer[$x]->precioUnitario);
					}
					
					$importeTotal_bkp = $enviosCheckout->importeTotal;												
					$enviosCheckout->importeTotal= $enviosCheckout->importeTotal?str_replace(".", ",",$enviosCheckout->importeTotal):0;
						
					$pedidosInicial = Pedidos::where('id_estado_pedido', $estadoPedido)->where( 'id_user', Auth::id())->orderBy('created_at', 'DESC')->limit(1)->get();
										
					//Guardo Oferta y Importe por Pedido
					$pedido = \App\Pedidos::find($pedidosInicial[0]->id);
					$pedido->numero_oferta = $resultArray->entity->nroOferta;
					$pedido->monto =  $resultArray->entity->importeTotal;

					$monto = $pedido->monto;

					$pedido->monto = str_replace('$',"",$pedido->monto);
					$pedido->monto = str_replace('.',"",$pedido->monto);
					$pedido->monto = str_replace(',',".",$pedido->monto);
					
					$pedido->monto = (float)trim($pedido->monto);

					//dd($pedido->monto);			
					
					$pedido->save();
												
				}
				else {
					$error = 'Se produjo un error vuelvé a intentarlo en unos minutos';
									
					$msg = "WS realizarCotizacion - Estado: ERROR  \n" ;
					$msg .=  $resultArray->msg . "\n";
					
					$user = '';
					if(isset(Auth::user()->name)){
						$user = Auth::user();
						$usu_id = Auth::user()->id;	
					}
					
					$subj = "WS validoPreimposiciones";
															
					$email = ParametroController::getParametro('MAIL_ERROR');	
					$email_CC = ParametroController::getParametro('MAIL_ERROR_CC');		
										
					//mando mails 
					\Mail::to( $email )->cc( $email_CC )->send(new ErrorMail($user, $msg, $subj));
									
					$objCom = new comunesController();	
					$objCom->auditar($request,$usu_id, "checkout","PedidosController\\checkout",'{"user_id":"'.$usu_id.'"," error": "Estado ERROR" ,"msg":"'.$msg.'"}');					
									
					return redirect('/envio')->with('warning', 'Ocurrió un problema y no pudimos realizar la cotización de tu pedido, por favor te pedimos que intentes en unos minutos, si aún no pudiste operar, por favor comunícate con nuestro centro de ayuda.');
					
				}
			}	

			//Si no hay envios en checkout lo redirecciono a pedido
			if(count($enviosCheckout) > 0){
			
				$sucursalesController = new SucursalesController();	

				$hprv = $sucursalesController->provincias();

				$provincias = array();
				$estados = array();
						
				if (isset($hprv) && !isset($hprv["cod"])){
					
					for ($i=0;$i<COUNT($hprv);$i++){
						$provincias[$hprv[$i]["codigo"]] = $hprv[$i]["nombre"];
					}
					
					$envios = array();
					foreach($enviosCheckout as $envio){
						$envios[] = $envio->origen_provincia_nombre = (isset($provincias[$envio->origen_provincia]))?$provincias[$envio->origen_provincia]:"";
						$envios[] = $envio->destino_provincia_nombre = (isset($provincias[$envio->destino_provincia]))?$provincias[$envio->destino_provincia]:"";
						$envios[] = $envio->ancho = str_replace('.',',', sprintf("%01.3f", $envio->ancho) );		
						$envios[] = $envio->altura =  str_replace('.',',', sprintf("%01.3f", $envio->altura) );		
						$envios[] = $envio->largo =  str_replace('.',',', sprintf("%01.3f", $envio->largo) );		
						$envios[] = $envio->peso =  str_replace('.',',', sprintf("%01.3f", $envio->peso) );	
				
					}
				}
				else {	
					return redirect('/home')->with('warning', 'Se ha producido un error, por favor vuelva a intentar en unos minutos.');
				}
					
				$saldoController = new SaldoController();
				$saldoActual = $saldoController->getSaldoValor( $request );

				$mercadopago_habilitado_id = ParametroController::getParametro('WEB_MERCADOPAGO_HABILITADO'); 	// add line kb-61
				$mercadopago_habilitado = false; 																// add line kb-61
				if ( Auth::id() == $mercadopago_habilitado_id || $mercadopago_habilitado_id == "0" ) {
					$mercadopago_habilitado = true;
				}
				
				$tiene_descuento = false;
				if( $resultArray->cod == 0 ){
					for($i = 0; $i < count($enviosCheckout); $i++) {
						if( $resultArray->entity->listaDeEnviosAPreimponer[$i]->importeDescPosicion != ""){
							$tiene_descuento = true;
							break;
						}
					}
				}

				// $nroCliente = Auth::user()->nrocliente != null ? Auth::user()->nrocliente : Auth::user()->user_id;

				// if($nroCliente = Auth::user()->nrocliente != null) {
				// 	$nroCliente = Auth::user()->nrocliente;					
				// } else {
				// 	$nroCliente = User::where( 'user_id', (Auth::user()->user_id))->get()->nrocliente;
				// 	 //367
				// }

				$usuario = $objCom->devolverPadreWS();
				$nroCliente = $usuario->cliente;

				//dd('usuario: ',$usuario);
				
				///////////////////////////////////////////////////////////////
				$CuentaCorrienteController = new CuentaCorrienteController();
				$cuentaCorriente =  $CuentaCorrienteController->consultarSaldo($nroCliente);

				//$cuentacorriente_habilitado = session("usuario_cuentacorriente_tiene", false);
				$cuentacorriente_habilitado =  $cuentaCorriente->flag_cta_cte == 'SI' ? true : false;
				$cuentacorriente_bloqueada = session("usuario_cuentacorriente_bloqueada", false);
				$saldo_habilitado = true;

				//dd($nroCliente, $cuentaCorriente);

				if ($cuentaCorriente->error == false){
					$imp_descubierto = (float)$cuentaCorriente->imp_descubierto;
				} else {
					$imp_descubierto = 0.00;
				}

				$mostrar_mensaje_cc = false;
				$mensaje_cc = "";

				$saldoActual = str_replace("$", "", $saldoActual);
				$saldoActual = str_replace(".", "", $saldoActual);
				$saldoActual = str_replace(",", ".", $saldoActual);

				//$enviosCheckout->importeTotal = "$111,401,123.14"; //$2.745,25

				//dd($enviosCheckout->importeTotal);

				$importeTotal = $importeTotal_bkp;
				$importeTotal = str_replace("$", "", $importeTotal);
				$importeTotal = str_replace(".", "", $importeTotal);
				$importeTotal = str_replace(",", ".", $importeTotal);
				$importeTotal = (float)$importeTotal;

				if ($cuentacorriente_habilitado) {
					if ( $saldoActual + $imp_descubierto < $importeTotal ){
						$cuentacorriente_habilitado = false;
						$saldo_habilitado = false;
						$mostrar_mensaje_cc = true;
						$mensaje_cc = "El precio de este pedido supera tu límite de crédito y/o tu saldo disponible. ¡No te preocupes! Podés abonarlo utilizando los medios de pago alternativos.";
					}
				}

				/*
				$cuentacorriente_habilitado = false;
				$saldo_habilitado = false;
				$mostrar_mensaje_cc = true;
				*/

				// dd(
				// 	'saldoActual: ', (float)$saldoActual, 
				// 	'imp_descubierto: ', $imp_descubierto, 
				// 	'importeTotal: ', $importeTotal 
				// );
				///////////////////////////////////////////////////////////////
				
				
				
				return view('pedido.checkout', [
						'medios' => MediosDePago::where([  
							['proveedor', '=', 'SPS Decidir'], 
							['activa', '=', '1'] 
						])->get(),
						'saldo' => $saldoActual,
						'envios' => $enviosCheckout,
						'mercadopago_habilitado' => $mercadopago_habilitado, // add line kb-61

						'tiene_descuento' => $tiene_descuento,
						
						'cotizacion' => $resultArray,
						'texto_posicion' => $texto_posicion,
						'nroCliente' => $nroCliente,
						'imp_descubierto' => $imp_descubierto,
						'cuentacorriente_habilitado' => $cuentacorriente_habilitado,
						'cuentacorriente_bloqueada' => $cuentacorriente_bloqueada,
						'saldo_habilitado' => $saldo_habilitado,
						'mostrar_mensaje_cc' => $mostrar_mensaje_cc,
						'mensaje_cc' => $mensaje_cc,
					]);
			}
			else{
				//return redirect('/envio'); // sale porque no hay nada
			}
		}
		else {
			return redirect('/login');
	}	   
}
	
	public function	checkoutOficio(Request $request)
	{						
		$method = $request->method();
		//Envios seleccionados
		
		if ($request->isMethod('post')){				
			$envios_seleccionados = explode(";", $request->id_envios);
		}
	

		//Valida si el usuario esta logueado
		$userController = new \App\Http\Controllers\UserController();	
		if($userController->loginCheck() == false){
			return redirect('/logout');
		}
	
		if( Auth::id()){	
	   
			$user = Auth::user();
			$usu_id = Auth::user()->id;	
   
			//find estado pedido = cart	
			$estadoInicial = EstadosPedidosController::getEstadoPedidoId( 'cart' );					
			//find estado pedido = checkout	
			$estadoPedido = EstadosPedidosController::getEstadoPedidoId( 'checkout' ); 	
			
			//Estado Envio cargado			
			$estadoEnvio = EstadosEnviosController::getEstadoEnvioId( 'loaded' );									
			//Estado Envio en proceso de pago
			$estadoEnvioPago = EstadosEnviosController::getEstadoEnvioId( 'payment' );

			$materialPickUp = ParametroController::getParametro('MATERIAL_PICKUP');

				// //////////////////////////////////
				$objCom = new comunesController();	
				$usuarioPadre = $objCom->devolverDomicilioPadre();

				$url = WSController::getWS('novedadesPickup');
				
				$ws = new WSController(); 				
				$result = $ws->clientMetod( $url, array( 
					'nroCliente' => $usuarioPadre["nrocliente"]), 
				'POST' );

				$resultArrayNovedadesPickUp = json_decode($result);

				//dd( $resultArrayNovedadesPickUp->entity->fecha_prox_pickup );
				// /////////////////////////////////////
				
				//Pedidos
					$pedidos = Pedidos::whereIn('id_estado_pedido', [$estadoInicial, $estadoPedido ])->where( 'id_user', Auth::id())->orderBy('created_at', 'DESC')->limit(1)->get();
					
					//var_dump($pedidos[0]->id);
					//die();
					
					if(!isset($pedidos[0])){
						return redirect('/oficiosjudiciales')->with('warning', 'Por favor, inicia tu pedido de oficio.');
					}else{
						$idPedidos[] = $pedidos[0]->id;
					}
				
				
					/*
					 *	Estado del envio en proceso de pago		
					 */	
					if(isset($envios_seleccionados[0])){

						//verifica que los envios seleccionados sean del mismo origen
						$origen = Envios::select('origen_sucursal')->where( 'id_user', Auth::user()->id )->whereIn('id', $envios_seleccionados)->whereIn('id_pedido', $idPedidos)->groupBy('origen_sucursal')->distinct()->get(); 								
						
						
						Envios::where('id_estado', $estadoEnvio)->where( 'id_user', Auth::user()->id )->whereIn('id', $envios_seleccionados)->whereIn('id_pedido', $idPedidos)->update(['id_estado'=> $estadoEnvioPago]);	 
						$envios = Envios::where('id_estado', $estadoEnvioPago)->where( 'id_user', Auth::user()->id )->whereIn('id', $envios_seleccionados)->whereIn('id_pedido', $idPedidos)->get(); 
						
						$envios3 = Envios::where( 'id_user', Auth::user()->id )->whereIn('id_pedido', $idPedidos)->select('id')->get(); 
						
						foreach($envios3 as $env){
													
									// limpia los envios que están en el pedido y no fueron seleccionados							
									if (!in_array($env->id, $envios_seleccionados)) {
											Envios::where( 'id_user', Auth::user()->id )->where('id', $env->id)->whereIn('id_pedido', $idPedidos)->update(['id_estado'=> $estadoEnvio, 'id_pedido' => NULL]);
									}						
						}

					}else{
						
						//verifica que los envios seleccionados sean del mismo origen
						$origen = Envios::select('origen_sucursal')->where('id_estado', $estadoEnvio)->where( 'id_user', Auth::user()->id )->whereIn('id_pedido', $idPedidos)->groupBy('origen_sucursal')->distinct()->get(); 								
											
						Envios::where('id_estado', $estadoEnvio)->where( 'id_user', Auth::user()->id )->whereIn('id_pedido', $idPedidos)->update(['id_estado'=> $estadoEnvioPago]);	 
							
						$envios = Envios::where('id_estado', $estadoEnvioPago)->where( 'id_user', Auth::user()->id )->whereIn('id_pedido', $idPedidos)->get(); 
						
					}
					
					// Si hay envios en el pedido los actualizo de estado
					if(count($envios) > 0){	
										
						// Actualizo el estado del pedido // ver transaccion
						foreach($envios as $envio){
														
							$actPedido = \App\Pedidos::find($envio->id_pedido);
							if( $actPedido->id_estado_pedido == $estadoInicial ){					
								$actPedido->id_estado_pedido = $estadoPedido;									
							}	
							$actPedido->save();
							
							// Historial Pedido
							$newPedido = new PedidosHistorial;	
							$newPedido->id_pedido = $envio->id_pedido;	
							$newPedido->id_user =  Auth::user()->id;		
							$newPedido->id_estado_pedido = $estadoPedido;	
							$newPedido->save();
						}
					
					}else{						
						return redirect('/oficiosjudiciales')->with('warning', 'Por favor, cargar oficios.');					
					}	
										
					//Pedidos
					$pedidosCheckout = Pedidos::where('id_estado_pedido', $estadoPedido)->where( 'id_user', Auth::id())->orderBy('created_at', 'DESC')->limit(1)->get();

				
					$idpedidosCheckout[] = $pedidosCheckout[0]->id;
				
				
					if(isset($envios_seleccionados[0])){
						$enviosCheckout = Envios::where('id_estado', $estadoEnvioPago)
							->where( 'id_user', Auth::user()->id )
							->whereIn('id', $envios_seleccionados)
							->whereIn('id_pedido', $idpedidosCheckout)
							->orderBy('id_pedido', 'desc')
							->get();	
					}else{
						$enviosCheckout = Envios::where('id_estado', $estadoEnvioPago)->where( 'id_user', Auth::user()->id )->whereIn('id_pedido', $idpedidosCheckout)->get(); 							
					}				

							
					if (isset( $enviosCheckout[0] ) ){
						
							$objCom = new comunesController();
							$usuarioPadre = $objCom->devolverPadre();
							$idCliente = $usuarioPadre->extradata->nroCliente;
						
							$datos = array();
							$datos = array("nroOrdenPedido" => $pedidosCheckout[0]->id, 
										   "nroCliente" => $idCliente); //987654	 	
										
							foreach ($enviosCheckout as $envio){															
								if($envio->codigo_de_material_SAP == NULL){
										$objCom = new comunesController();	
										$objCom->auditar($request,$usu_id, "checkout","PedidosController\\checkout",'{"user_id":"'.$usu_id.'"," error": "Estado ERROR" ,"msg":"No se pudo obtener el material SAP del envio"}');	
										
										return redirect('/oficiosjudiciales')->with('warning', 'Por favor, verifica que existen errores en tus oficios.');	
								}
								
								$datos["listaDeEnviosAPreimponer"][] = array(
									"materialSAP" => env('APP_ENV') == 'local' ? '190102120' :$envio->codigo_de_material_SAP,// '141213006',
									"cantidad" => $envio->cantidad,
									"marcaFranqueo" => "",
									
									"cupon" => "",
								    "materialPickup" => $envio->logistica == 'pickup' ? $materialPickUp : null,
					    "fechaPickup" => $envio->logistica == 'pickup' ? $resultArrayNovedadesPickUp->entity->fecha_prox_pickup : null,
								);									
							}
				
						//var_export( json_encode($datos));
		
						$ws = new WSController(); 
					
						// Obtengo URL
						$url = WSController::getWS('realizarCotizacion');

						$result = $ws->clientMetodPost($url, $datos);
												
						$resultArray = json_decode($result);

						if(isset( $resultArray->cod ) && ( $resultArray->cod == 0 ) ){
									
							$enviosCheckout->nroOferta = "";
							$enviosCheckout->importeTotal = "";
								
							//Se utilizan en la TPL
							if(isset( $resultArray->entity->nroOferta ) and isset($resultArray->entity->importeTotal)){
								$enviosCheckout->nroOferta = $resultArray->entity->nroOferta;
								$enviosCheckout->importeTotal = $resultArray->entity->importeTotal;
																
								if( !isset ($resultArray->entity->listaDeEnviosAPreimponer[0]->precioUnitario) && $resultArray->entity->listaDeEnviosAPreimponer[0]->precioUnitario == NULL ){
									
									$objCom = new comunesController();	
									$objCom->auditar($request,$usu_id, "checkout","PedidosController\\checkout",'{"user_id":"'.$usu_id.'"," error": "Estado ERROR" ,"msg":"No se pudo realizar la cotizacion del envio"}');	
									
									return redirect('/oficiosjudiciales')->with('warning', 'Hay oficios que tienen errores, por favor corregir y volvé a intentar cotizarlos.');
								}
								
								$enviosCheckout[0]['cantidad'] = $resultArray->entity->listaDeEnviosAPreimponer[0]->cantidad;
								$enviosCheckout[0]['precioUnitario'] = $resultArray->entity->listaDeEnviosAPreimponer[0]->precioUnitario;
								
								//Guardo datos de los envios -- Pensando que se respeta el order de envio
								for ($i=0; $i< COUNT($resultArray->entity->listaDeEnviosAPreimponer);$i++){

										$env = Envios::find($enviosCheckout[$i]->id);
										$env->precioUnitario = $resultArray->entity->listaDeEnviosAPreimponer[$i]->precioUnitario;
										$env->precioTotal = $resultArray->entity->listaDeEnviosAPreimponer[$i]->precioTotal;
										$env->importeTotalPosicion = $resultArray->entity->listaDeEnviosAPreimponer[$i]->importeTotalPosicion;
										$env->nroPosicion = $resultArray->entity->listaDeEnviosAPreimponer[$i]->nroPosicion;	 		
										$env->save();
								}	
							}else{
																		
									$subj = "WS validoPreimposiciones"; 
									$msg = "Sin número de Oferta o Importe total, no se pudo realizar la cotizacion total del pedido";
									
									$email = ParametroController::getParametro('MAIL_ERROR');	
									$email_CC = ParametroController::getParametro('MAIL_ERROR_CC');	 	
														
									//mando mails 
									\Mail::to( $email )->cc( $email_CC )->send(new ErrorMail($user, $msg, $subj));
											
									$objCom = new comunesController();	
									$objCom->auditar($request,$usu_id, "checkout","PedidosController\\checkout",'{"user_id":"'.$usu_id.'"," error": "Estado ERROR" ,"msg":"No se pudo realizar la cotizacion total del pedido"}');	
									
									return redirect('/oficiosjudiciales')->with('warning', 'Ocurrió un problema y no pudimos realizar la cotización total del pedido, por favor, vuelva a intentar en unos minutos.');
							}
							
							for ($x=0;$x<COUNT($enviosCheckout);$x++){
								if ( (isset($resultArray->entity->listaDeEnviosAPreimponer[$x]->precioUnitario)) && (isset($enviosCheckout[$x])) )
									$enviosCheckout[$x]['precioUnitario'] = str_replace(".", ",",$resultArray->entity->listaDeEnviosAPreimponer[$x]->precioUnitario);
							}
																			
							$enviosCheckout->importeTotal= $enviosCheckout->importeTotal?str_replace(".", ",",$enviosCheckout->importeTotal):0;
						
							$pedidosInicial = Pedidos::where('id_estado_pedido', $estadoPedido)->where( 'id_user', Auth::id())->orderBy('created_at', 'DESC')->limit(1)->get();
												
							//Guardo Oferta y Importe por Pedido
							$pedido = \App\Pedidos::find($pedidosInicial[0]->id);
							$pedido->numero_oferta = $resultArray->entity->nroOferta;

							//--------------------------------------------------
							$monto = $resultArray->entity->importeTotal;
							$monto = str_replace("$", "", $monto);
							$monto = str_replace(".", "", $monto);
							$monto = str_replace(",", ".", $monto);
							//--------------------------------------------------
							$pedido->monto =  $monto;			
							$pedido->save();
														
						}else{
							
							$error = 'Se produjo un error vuelvé a intentarlo en unos minutos';
											
							$msg = "WS realizarCotizacion - Estado: ERROR  \n" ;
							$msg .=  $resultArray->msg . "\n";
							
							$user = '';
							if(isset(Auth::user()->name)){
								$user = Auth::user();
								$usu_id = Auth::user()->id;	
							}
							
							$subj = "WS validoPreimposiciones";
																	
							$email = ParametroController::getParametro('MAIL_ERROR');	
							$email_CC = ParametroController::getParametro('MAIL_ERROR_CC');		
												
							//mando mails 
							\Mail::to( $email )->cc( $email_CC )->send(new ErrorMail($user, $msg, $subj));
											
							$objCom = new comunesController();	
							$objCom->auditar($request,$usu_id, "checkout","PedidosController\\checkout",'{"user_id":"'.$usu_id.'"," error": "Estado ERROR" ,"msg":"'.$msg.'"}');					
											
							return redirect('/oficiosjudiciales')->with('warning', 'Ocurrió un problema y no pudimos realizar la cotización de tu pedido, por favor te pedimos que intentes en unos minutos, si aún no pudiste operar, por favor comunícate con nuestro centro de ayuda.');
							
						}
					}	

					
					//Si no hay envios en checkout lo redirecciono a pedido
					if(count($enviosCheckout) > 0){
					
								$sucursalesController = new SucursalesController();	

								$hprv = $sucursalesController->provincias();

								$provincias = array();
								$estados = array();
								
								if (isset($hprv) && !isset($hprv["cod"])){
									
									for ($i=0;$i<COUNT($hprv);$i++){
										$provincias[$hprv[$i]["codigo"]] = $hprv[$i]["nombre"];
									}
									
									$envios = array();
									foreach($enviosCheckout as $envio){
											$qsql = "exec dbo.[WEB_CAMARAS] @idCAMARA=".$envio->destino_calle;
											$camara= DB::select($qsql);

											$envio->camara_oficio 				= $camara[0]->TITULO;
											$envio->year_oficio					= $envio->destino_direccion;
											$envio->expe_oficio					= $envio->destino_nombre;
									
									}
								}else{
													
										return redirect('/home')->with('warning', 'Se ha producido un error, por favor vuelva a intentar en unos minutos.');
								}
					
					
						$saldoController = new SaldoController();
						$saldoActual = $saldoController->getSaldoValor( $request );

						$mercadopago_habilitado_id = ParametroController::getParametro('WEB_MERCADOPAGO_HABILITADO'); 	// add line kb-61
						$mercadopago_habilitado = false; 																// add line kb-61
						if ( Auth::id() == $mercadopago_habilitado_id || $mercadopago_habilitado_id == "0" ) 			// add line kb-61
							$mercadopago_habilitado = true; 															// add line kb-61
			
						return view('pedido.checkout_oficio', [
						'medios' => MediosDePago::where([  ['proveedor', '=', 'SPS Decidir'], ['activa', '=', '1'] ])->get(),
						'saldo' => $saldoActual,
						'envios' => $enviosCheckout,
						'mercadopago_habilitado' => $mercadopago_habilitado // add line kb-61
						]);
					}else{
						//return redirect('/envio'); // sale porque no hay nada
					}
			}else{
				return redirect('/login');
			}	   
	}
	public function	checkoutTelegrama(Request $request){
							
			$method = $request->method();
			//Envios seleccionados
			if ($request->isMethod('post')){				
				$envios_seleccionados = explode(";", $request->id_envios);
			}
		

			//Valida si el usuario esta logueado
			$userController = new \App\Http\Controllers\UserController();	
			if($userController->loginCheck() == false){
				return redirect('/logout');
			}
		
		
			if( Auth::id()){	
		   
					$user = Auth::user();
					$usu_id = Auth::user()->id;	
		   
					//find estado pedido = cart	
					$estadoInicial = EstadosPedidosController::getEstadoPedidoId( 'cart' );					
					//find estado pedido = checkout	
					$estadoPedido = EstadosPedidosController::getEstadoPedidoId( 'checkout' ); 	
					
					//Estado Envio cargado			
					$estadoEnvio = EstadosEnviosController::getEstadoEnvioId( 'loaded' );									
					//Estado Envio en proceso de pago
					$estadoEnvioPago = EstadosEnviosController::getEstadoEnvioId( 'payment' );

					$materialPickUp = ParametroController::getParametro('MATERIAL_PICKUP');

					// //////////////////////////////////
					$objCom = new comunesController();	
					$usuarioPadre = $objCom->devolverDomicilioPadre();

					$url = WSController::getWS('novedadesPickup');
					
					$ws = new WSController(); 				
					$result = $ws->clientMetod( $url, array( 
						'nroCliente' => $usuarioPadre["nrocliente"]), 
					'POST' );

					$resultArrayNovedadesPickUp = json_decode($result);

					//dd( $resultArrayNovedadesPickUp->entity->fecha_prox_pickup );
					// /////////////////////////////////////
					
					//Pedidos
					$pedidos = Pedidos::whereIn('id_estado_pedido', [$estadoInicial, $estadoPedido ])->where( 'id_user', Auth::id())->orderBy('created_at', 'DESC')->limit(1)->get();
					
					//var_dump($pedidos[0]->id);
					//die();
					
					if(!isset($pedidos[0])){
						return redirect('/telegramas')->with('warning', 'Por favor, inicia tu pedido de oficio.');
					}else{
						$idPedidos[] = $pedidos[0]->id;
					}
				
				
					/*
					 *	Estado del envio en proceso de pago		
					 */	
					if(isset($envios_seleccionados[0])){

						//verifica que los envios seleccionados sean del mismo origen
						$origen = Envios::select('origen_sucursal')->where( 'id_user', Auth::user()->id )->whereIn('id', $envios_seleccionados)->whereIn('id_pedido', $idPedidos)->groupBy('origen_sucursal')->distinct()->get(); 								
						
						
						Envios::where('id_estado', $estadoEnvio)->where( 'id_user', Auth::user()->id )->whereIn('id', $envios_seleccionados)->whereIn('id_pedido', $idPedidos)->update(['id_estado'=> $estadoEnvioPago]);	 
						$envios = Envios::where('id_estado', $estadoEnvioPago)->where( 'id_user', Auth::user()->id )->whereIn('id', $envios_seleccionados)->whereIn('id_pedido', $idPedidos)->get(); 
						
						$envios3 = Envios::where( 'id_user', Auth::user()->id )->whereIn('id_pedido', $idPedidos)->select('id')->get(); 
						
						foreach($envios3 as $env){
													
									// limpia los envios que están en el pedido y no fueron seleccionados							
									if (!in_array($env->id, $envios_seleccionados)) {
											Envios::where( 'id_user', Auth::user()->id )->where('id', $env->id)->whereIn('id_pedido', $idPedidos)->update(['id_estado'=> $estadoEnvio, 'id_pedido' => NULL]);
									}						
						}

					}else{
						
						//verifica que los envios seleccionados sean del mismo origen
						$origen = Envios::select('origen_sucursal')->where('id_estado', $estadoEnvio)->where( 'id_user', Auth::user()->id )->whereIn('id_pedido', $idPedidos)->groupBy('origen_sucursal')->distinct()->get(); 								
											
						Envios::where('id_estado', $estadoEnvio)->where( 'id_user', Auth::user()->id )->whereIn('id_pedido', $idPedidos)->update(['id_estado'=> $estadoEnvioPago]);	 
							
						$envios = Envios::where('id_estado', $estadoEnvioPago)->where( 'id_user', Auth::user()->id )->whereIn('id_pedido', $idPedidos)->get(); 
						
					}	
					
					// Si hay envios en el pedido los actualizo de estado
					if(count($envios) > 0){	
										
						// Actualizo el estado del pedido // ver transaccion
						foreach($envios as $envio){
														
							$actPedido = \App\Pedidos::find($envio->id_pedido);
							if( $actPedido->id_estado_pedido == $estadoInicial ){					
								$actPedido->id_estado_pedido = $estadoPedido;									
							}	
							$actPedido->save();
							
							// Historial Pedido
							$newPedido = new PedidosHistorial;	
							$newPedido->id_pedido = $envio->id_pedido;	
							$newPedido->id_user =  Auth::user()->id;		
							$newPedido->id_estado_pedido = $estadoPedido;	
							$newPedido->save();
						}
					
					}else{						
						return redirect('/telegramas')->with('warning', 'Por favor, cargar oficios.');					
					}	
										
					//Pedidos
					$pedidosCheckout = Pedidos::where('id_estado_pedido', $estadoPedido)->where( 'id_user', Auth::id())->orderBy('created_at', 'DESC')->limit(1)->get();
				
					$idpedidosCheckout[] = $pedidosCheckout[0]->id;
				
				
					if(isset($envios_seleccionados[0])){
						$enviosCheckout = Envios::where('id_estado', $estadoEnvioPago)
							->where( 'id_user', Auth::user()->id )
							->whereIn('id', $envios_seleccionados)
							->whereIn('id_pedido', $idpedidosCheckout)
							->orderBy('id_pedido', 'desc')
							->get(); 	
					}else{
						$enviosCheckout = Envios::where('id_estado', $estadoEnvioPago)->where( 'id_user', Auth::user()->id )->whereIn('id_pedido', $idpedidosCheckout)->get(); 							
					}				

							
					if (isset( $enviosCheckout[0] ) ){
						
							$objCom = new comunesController();
							$usuarioPadre = $objCom->devolverPadre();
							$idCliente = $usuarioPadre->extradata->nroCliente;
						
							$datos = array();
							$datos = array("nroOrdenPedido" => $pedidosCheckout[0]->id, 
										   "nroCliente" => $idCliente); //987654	 	
										
							foreach ($enviosCheckout as $envio){															
								if($envio->codigo_de_material_SAP == NULL){
										$objCom = new comunesController();	
										$objCom->auditar($request,$usu_id, "checkout","PedidosController\\checkout",'{"user_id":"'.$usu_id.'"," error": "Estado ERROR" ,"msg":"No se pudo obtener el material SAP del envio"}');	
										
										return redirect('/telegramas')->with('warning', 'Por favor, verifica que existen errores en tus oficios.');	
								}
								
								$datos["listaDeEnviosAPreimponer"][] = array(
									"materialSAP" => $envio->codigo_de_material_SAP,// '141213006',
									"cantidad" => $envio->cantidad,
									"marcaFranqueo" => NULL,
									"cupon" => '999',
								    "materialPickup" => $envio->logistica == 'pickup' ? $materialPickUp : null,
					    "fechaPickup" => $envio->logistica == 'pickup' ? $resultArrayNovedadesPickUp->entity->fecha_prox_pickup : null,
								);									
							}
				
						//var_export( json_encode($datos));
		
						$ws = new WSController(); 
					
						// Obtengo URL
						$url = WSController::getWS('realizarCotizacion');
						
						$result = $ws->clientMetodPost($url, $datos);
						/*print_r($url);
						print_r('</br>');
						print_r($datos);
						print_r('</br>');
						print_r($result);
						die();*/
						$resultArray = json_decode($result);
						if(isset( $resultArray->cod ) && ( $resultArray->cod == 0 ) ){
									
							$enviosCheckout->nroOferta = "";
							$enviosCheckout->importeTotal = "";
								
							//Se utilizan en la TPL
							if(isset( $resultArray->entity->nroOferta ) and isset($resultArray->entity->importeTotal)){
								$enviosCheckout->nroOferta = $resultArray->entity->nroOferta;
								$enviosCheckout->importeTotal = $resultArray->entity->importeTotal;
																
								if( !isset ($resultArray->entity->listaDeEnviosAPreimponer[0]->precioUnitario) && $resultArray->entity->listaDeEnviosAPreimponer[0]->precioUnitario == NULL ){
									
									$objCom = new comunesController();	
									$objCom->auditar($request,$usu_id, "checkout","PedidosController\\checkout",'{"user_id":"'.$usu_id.'"," error": "Estado ERROR" ,"msg":"No se pudo realizar la cotizacion del envio"}');	
									
									return redirect('/telegramas')->with('warning', 'Hay oficios que tienen errores, por favor corregir y volvé a intentar cotizarlos.');
								}
								
								$enviosCheckout[0]['cantidad'] = $resultArray->entity->listaDeEnviosAPreimponer[0]->cantidad;
								$enviosCheckout[0]['precioUnitario'] = $resultArray->entity->listaDeEnviosAPreimponer[0]->precioUnitario;
								
								//Guardo datos de los envios -- Pensando que se respeta el order de envio
								for ($i=0; $i< COUNT($resultArray->entity->listaDeEnviosAPreimponer);$i++){

										$env = Envios::find($enviosCheckout[$i]->id);
										$env->precioUnitario = $resultArray->entity->listaDeEnviosAPreimponer[$i]->precioUnitario;
										$env->precioTotal = $resultArray->entity->listaDeEnviosAPreimponer[$i]->precioTotal;
										$env->importeTotalPosicion = $resultArray->entity->listaDeEnviosAPreimponer[$i]->importeTotalPosicion;
										$env->nroPosicion = $resultArray->entity->listaDeEnviosAPreimponer[$i]->nroPosicion;	 		
										$env->save();
								}	
							}else{
																		
									$subj = "WS validoPreimposiciones"; 
									$msg = "Sin número de Oferta o Importe total, no se pudo realizar la cotizacion total del pedido";
									
									$email = ParametroController::getParametro('MAIL_ERROR');	
									$email_CC = ParametroController::getParametro('MAIL_ERROR_CC');	 	
														
									//mando mails 
									\Mail::to( $email )->cc( $email_CC )->send(new ErrorMail($user, $msg, $subj));
											
									$objCom = new comunesController();	
									$objCom->auditar($request,$usu_id, "checkout","PedidosController\\checkout",'{"user_id":"'.$usu_id.'"," error": "Estado ERROR" ,"msg":"No se pudo realizar la cotizacion total del pedido"}');	
									
									return redirect('/telegramas')->with('warning', 'Ocurrió un problema y no pudimos realizar la cotización total del pedido, por favor, vuelva a intentar en unos minutos.');
							}
							
							for ($x=0;$x<COUNT($enviosCheckout);$x++){
								if ( (isset($resultArray->entity->listaDeEnviosAPreimponer[$x]->precioUnitario)) && (isset($enviosCheckout[$x])) )
									$enviosCheckout[$x]['precioUnitario'] = str_replace(".", ",",$resultArray->entity->listaDeEnviosAPreimponer[$x]->precioUnitario);
							}
																			
							$enviosCheckout->importeTotal= $enviosCheckout->importeTotal?str_replace(".", ",",$enviosCheckout->importeTotal):0;
						
							$pedidosInicial = Pedidos::where('id_estado_pedido', $estadoPedido)->where( 'id_user', Auth::id())->orderBy('created_at', 'DESC')->limit(1)->get();
												
							//Guardo Oferta y Importe por Pedido
							$pedido = \App\Pedidos::find($pedidosInicial[0]->id);
							$pedido->numero_oferta = $resultArray->entity->nroOferta;
							$pedido->monto =  $resultArray->entity->importeTotal;			
							$pedido->save();
														
						}else{
							
							$error = 'Se produjo un error vuelvé a intentarlo en unos minutos';
											
							$msg = "WS realizarCotizacion - Estado: ERROR  \n" ;
							$msg .=  $resultArray->msg . "\n";
							
							$user = '';
							if(isset(Auth::user()->name)){
								$user = Auth::user();
								$usu_id = Auth::user()->id;	
							}
							
							$subj = "WS validoPreimposiciones";
																	
							$email = ParametroController::getParametro('MAIL_ERROR');	
							$email_CC = ParametroController::getParametro('MAIL_ERROR_CC');		
												
							//mando mails 
							\Mail::to( $email )->cc( $email_CC )->send(new ErrorMail($user, $msg, $subj));
											
							$objCom = new comunesController();	
							$objCom->auditar($request,$usu_id, "checkout","PedidosController\\checkout",'{"user_id":"'.$usu_id.'"," error": "Estado ERROR" ,"msg":"'.$msg.'"}');					
											
							return redirect('/telegramas')->with('warning', 'Ocurrió un problema y no pudimos realizar la cotización de tu pedido, por favor te pedimos que intentes en unos minutos, si aún no pudiste operar, por favor comunícate con nuestro centro de ayuda.');
							
						}
					}	

					
					//Si no hay envios en checkout lo redirecciono a pedido
					if(count($enviosCheckout) > 0){
					
								$sucursalesController = new SucursalesController();	

								$hprv = $sucursalesController->provincias();

								$provincias = array();
								$estados = array();
								
								if (isset($hprv) && !isset($hprv["cod"])){
									
									for ($i=0;$i<COUNT($hprv);$i++){
										$provincias[$hprv[$i]["codigo"]] = $hprv[$i]["nombre"];
									}
									
									$envios = array();
									foreach($enviosCheckout as $envio){
											$envio->expe_oficio					= $envio->destino_nombre;
									
									}
								}else{
													
										return redirect('/home')->with('warning', 'Se ha producido un error, por favor vuelva a intentar en unos minutos.');
								}
					
					
						$saldoController = new SaldoController();
						$saldoActual = $saldoController->getSaldoValor( $request );

						$mercadopago_habilitado_id = ParametroController::getParametro('WEB_MERCADOPAGO_HABILITADO'); 	// add line kb-61
						$mercadopago_habilitado = false; 																// add line kb-61
						if ( Auth::id() == $mercadopago_habilitado_id || $mercadopago_habilitado_id == "0" ) 			// add line kb-61
							$mercadopago_habilitado = true; 															// add line kb-61
			
						return view('pedido.checkout_telegrama', [
						'medios' => MediosDePago::where([  ['proveedor', '=', 'SPS Decidir'], ['activa', '=', '1'] ])->get(),
						'saldo' => $saldoActual,
						'envios' => $enviosCheckout,
						'mercadopago_habilitado' => $mercadopago_habilitado // add line kb-61
						]);
					}else{
						//return redirect('/envio'); // sale porque no hay nada
					}
			}else{
				return redirect('/login');
			}	   
	}

	public function	checkoutCPA(Request $request)
	{
		$id_envio = $request->id_envio;
		$id_pedido = $request->id_pedido;

		$estadoEnvioPago = EstadosEnviosController::getEstadoEnvioId( 'payment' );
		$estadoPedido = EstadosPedidosController::getEstadoPedidoId( 'checkout' );

		// dd(
		// 	'id_envio', $id_envio,
		// 	'id_pedido', $id_pedido,
		// 	'estadoEnvioPago', $estadoEnvioPago,
		// 	'estadoPedido', $estadoPedido
		// );
		
		Envios::where('id', $id_envio)
			->update([
				'id_estado'=> $estadoEnvioPago
			]);

		Pedidos::where('id', $id_pedido)
			->update([
				'id_estado_pedido'=> $estadoPedido
			]);

		// Historial Pedido
		$newPedido = new PedidosHistorial;
		$newPedido->id_pedido = $id_pedido;	
		$newPedido->id_user =  Auth::user()->id;		
		$newPedido->id_estado_pedido = $estadoPedido;	
		$newPedido->save();
									
		//Pedidos
		$pedidoCheckout = Pedidos::find($id_pedido);

		// dd(
		// 	'id_envio', $id_envio,
		// 	'id_pedido', $id_pedido,
		// 	'estadoEnvioPago', $estadoEnvioPago,
		// 	'estadoPedido', $estadoPedido,
		// 	'pedidoCheckout', $pedidosCheckout
		// );

		$enviosCheckout = Envios::where('id', $id_envio)->get();

		if (isset( $enviosCheckout[0] ) ){
			$objCom = new comunesController();
			$usuarioPadre = $objCom->devolverPadre();
			$idCliente = $usuarioPadre->extradata->nroCliente;

			$datos = array(
				"nroOrdenPedido" => $pedidoCheckout->id, 
				"nroCliente" => $idCliente,
				"listaDeEnviosAPreimponer" => array(
					"materialSAP" => $enviosCheckout[0]->codigo_de_material_SAP,
					"cantidad" => $enviosCheckout[0]->cantidad,
					"marcaFranqueo" => "",
					"cupon" => "",
					"materialPickup" => null,
				    "fechaPickup" => null
				)
			);

			$ws = new WSController(); 	
			$url = WSController::getWS('realizarCotizacion');
			$result = $ws->clientMetodPost($url, $datos);
			$resultArray = json_decode($result);

			dd($url, $datos, $resultArray);

			if(isset($resultArray->cod)  &&  $resultArray->cod == 0){
				$enviosCheckout->nroOferta = "";
				$enviosCheckout->importeTotal = "";
							
				//Se utilizan en la TPL
				if(isset($resultArray->entity->nroOferta) and isset($resultArray->entity->importeTotal)){
					$enviosCheckout->nroOferta = $resultArray->entity->nroOferta;
					$enviosCheckout->importeTotal = $resultArray->entity->importeTotal;
															
					if( !isset ($resultArray->entity->listaDeEnviosAPreimponer[0]->precioUnitario) && $resultArray->entity->listaDeEnviosAPreimponer[0]->precioUnitario == NULL ){
								
						$objCom = new comunesController();	
						$objCom->auditar($request,Auth::user()->id, "checkout","PedidosController\\checkout",'{"user_id":"'.Auth::user()->id.'"," error": "Estado ERROR" ,"msg":"No se pudo realizar la cotizacion del envio"}');	
								
						return redirect('/dashboars')->with('warning', 'Hay pedidos que tienen errores, por favor corregir y volver a intentar cotización.');
					}
							
					$enviosCheckout[0]['cantidad'] = $resultArray->entity->listaDeEnviosAPreimponer[0]->cantidad;
					$enviosCheckout[0]['precioUnitario'] = $resultArray->entity->listaDeEnviosAPreimponer[0]->precioUnitario;
							
					//Guardo datos de los envios -- Pensando que se respeta el order de envio
					for ($i=0; $i< COUNT($resultArray->entity->listaDeEnviosAPreimponer);$i++){
						$env = Envios::find($enviosCheckout[$i]->id);
						$env->precioUnitario = $resultArray->entity->listaDeEnviosAPreimponer[$i]->precioUnitario;
						$env->precioTotal = $resultArray->entity->listaDeEnviosAPreimponer[$i]->precioTotal;
						$env->importeTotalPosicion = $resultArray->entity->listaDeEnviosAPreimponer[$i]->importeTotalPosicion;
						$env->nroPosicion = $resultArray->entity->listaDeEnviosAPreimponer[$i]->nroPosicion;	 		
						$env->save();
					}	
				}else{
					$subj = "WS validoPreimposiciones"; 
					$msg = "Sin número de Oferta o Importe total, no se pudo realizar la cotizacion total del pedido";
					$email = ParametroController::getParametro('MAIL_ERROR');	
					$email_CC = ParametroController::getParametro('MAIL_ERROR_CC');	 	

					//mando mails 
					\Mail::to( $email )->cc( $email_CC )->send(new ErrorMail($user, $msg, $subj));
										
					$objCom = new comunesController();	
					$objCom->auditar($request,Auth::user()->id, "checkout","PedidosController\\checkout",'{"user_id":"'.Auth::user()->id.'"," error": "Estado ERROR" ,"msg":"No se pudo realizar la cotizacion total del pedido"}');	
							
					return redirect('/dashboard')->with('warning', 'Ocurrió un problema y no pudimos realizar la cotización total del pedido, por favor, vuelva a intentar en unos minutos.');
				}
						
				for ($x=0;$x<COUNT($enviosCheckout);$x++){
					if ( (isset($resultArray->entity->listaDeEnviosAPreimponer[$x]->precioUnitario)) && (isset($enviosCheckout[$x])) )
						$enviosCheckout[$x]['precioUnitario'] = str_replace(".", ",",$resultArray->entity->listaDeEnviosAPreimponer[$x]->precioUnitario);
				}
																		
				$enviosCheckout->importeTotal= $enviosCheckout->importeTotal?str_replace(".", ",",$enviosCheckout->importeTotal):0;
					
				$pedidosInicial = Pedidos::where('id_estado_pedido', $estadoPedido)->where( 'id_user', Auth::id())->orderBy('created_at', 'DESC')->limit(1)->get();
											
				//Guardo Oferta y Importe por Pedido
				$pedido = \App\Pedidos::find($pedidosInicial[0]->id);
				$pedido->numero_oferta = $resultArray->entity->nroOferta;

				//--------------------------------------------------
				$monto = $resultArray->entity->importeTotal;
				$monto = str_replace("$", "", $monto);
				$monto = str_replace(".", "", $monto);
				$monto = str_replace(",", ".", $monto);
				//--------------------------------------------------
				$pedido->monto =  $monto;			
				$pedido->save();
			}else{
				$error = 'Se produjo un error vuelvé a intentarlo en unos minutos';
				$msg = "WS realizarCotizacion - Estado: ERROR  \n" ;
				$msg .=  $resultArray->msg . "\n";
				$user = '';

				if(isset(Auth::user()->name)){
					$user = Auth::user();
					$usu_id = Auth::user()->id;	
				}
						
				$subj = "WS validoPreimposiciones";
																
				$email = ParametroController::getParametro('MAIL_ERROR');	
				$email_CC = ParametroController::getParametro('MAIL_ERROR_CC');		
											
				//mando mails 
				\Mail::to( $email )->cc( $email_CC )->send(new ErrorMail($user, $msg, $subj));
										
				$objCom = new comunesController();	
				$objCom->auditar($request,$usu_id, "checkout","PedidosController\\checkout",'{"user_id":"'.$usu_id.'"," error": "Estado ERROR" ,"msg":"'.$msg.'"}');					
				return redirect('/dashboard')->with('warning', 'Ocurrió un problema y no pudimos realizar la cotización de tu pedido, por favor te pedimos que intentes en unos minutos, si aún no pudiste operar, por favor comunícate con nuestro centro de ayuda.');
			}
		}	

		//Si no hay envios en checkout lo redirecciono a pedido
		if(count($enviosCheckout) > 0){				
			$saldoController = new SaldoController();
			$saldoActual = $saldoController->getSaldoValor( $request );

			$mercadopago_habilitado_id = ParametroController::getParametro('WEB_MERCADOPAGO_HABILITADO'); 	// add line kb-61
			$mercadopago_habilitado = false; 													

			if ( Auth::id() == $mercadopago_habilitado_id || $mercadopago_habilitado_id == "0" )
				$mercadopago_habilitado = true;
			
			return view('pedido.checkout_cpa', [
					'medios' => MediosDePago::where([  ['proveedor', '=', 'SPS Decidir'], ['activa', '=', '1'] ])->get(),
					'saldo' => $saldoActual,
					'envios' => $enviosCheckout,
					'mercadopago_habilitado' => $mercadopago_habilitado
					]);
		}
	}

	public function review(Request $request){
		
			if( Auth::id()){	
		 
				//Valida si el usuario esta logueado
				$userController = new \App\Http\Controllers\UserController();	
				if($userController->loginCheck() == false){
					return redirect('/logout');
				}
		 
				//Pedido
				//find estado pedido = checkout		
				$estadoInicial = EstadosPedidosController::getEstadoPedidoId( 'checkout' ); 
				
				//Checkout Pedido decidir
				$estadoPedido = EstadosPedidosController::getEstadoPedidoId( 'review' ); 
				
				
				//Estado Envio en proceso de pago						
				$estadoEnvioPago = EstadosEnviosController::getEstadoEnvioId( 'payment' );	
				
				//Pedidos
				$pedidosInicial = Pedidos::where('id_estado_pedido', $estadoInicial)->where( 'id_user', Auth::id())->orderBy('created_at')->get();
			
				$idPedidosInicial = array();
				foreach($pedidosInicial as $pedido){
					$idPedidosInicial[] = $pedido->id;
				}
				
				$envios = Envios::where('id_estado', $estadoEnvioPago)->where( 'id_user', Auth::id() )->whereIn('id_pedido', $idPedidosInicial)->get(); 	
						
				if(count($envios) > 0){	   
				   
					// Actualizo el estado del pedido // ver transaccion
					foreach($envios as $envio){
							$actPedido = \App\Pedidos::find($envio->id_pedido);
							if($actPedido->id_estado_pedido == $estadoInicial ){					
								$actPedido->id_estado_pedido = $estadoPedido;	
								$actPedido->id_tipo_pago = $request->tipo;	
								$actPedido->id_medios_de_pagos = $request->medio;									
							}	
							$idPedido = $actPedido->save();
													
							// Historial Pedido
							$newPedido = new PedidosHistorial;	
							$newPedido->id_pedido = $envio->id_pedido;	
							$newPedido->id_user = Auth::user()->id;		
							$newPedido->id_estado_pedido = $estadoPedido;	
							$newPedido->save();
					}
				}
				
				$pedidos = Pedidos::where('id_estado_pedido', $estadoPedido)->where( 'id_user', Auth::id())->get();
	
				$idPedidos = array();
				foreach($pedidos as $pedido){
					$idPedidos[] = $pedido->id;
				}
				
				$enviosReview = Envios::where('id_estado', $estadoEnvioPago)->where( 'id_user', Auth::id() )->whereIn('id_pedido', $idPedidos)->get(); 	
						
				if(count($enviosReview) > 0){	

						$sucursalesController = new SucursalesController();	

						$hprv = $sucursalesController->provincias();

						$provincias = array();
						$estados = array();

						if (isset($hprv) && !isset($hprv["cod"])){
							
							for ($i=0;$i<COUNT($hprv);$i++){
								$provincias[$hprv[$i]["codigo"]] = $hprv[$i]["nombre"];
							}
							
							$envios = array();
							foreach($enviosReview as $envio){
									$envios[] = $envio->origen_provincia_nombre = (isset($provincias[$envio->origen_provincia]))?$provincias[$envio->origen_provincia]:"";
									$envios[] = $envio->destino_provincia_nombre = (isset($provincias[$envio->destino_provincia]))?$provincias[$envio->destino_provincia]:"";
									$envios[] = $envio->ancho = str_replace('.',',', sprintf("%01.3f", $envio->ancho) );		
									$envios[] = $envio->altura =  str_replace('.',',', sprintf("%01.3f", $envio->altura) );		
									$envios[] = $envio->largo =  str_replace('.',',', sprintf("%01.3f", $envio->largo) );		
									$envios[] = $envio->peso =  str_replace('.',',', sprintf("%01.3f", $envio->peso) );	
							
							}

						}else{
													
							return redirect('/home')->with('warning', 'Se ha producido un error, por favor vuelva a intentar en unos minutos.');
						}
			
						$par = Parametros::where('ID','=','WEB_SPS_DECIDIR_URL')->first();
						$url = $par['VALOR'];
					
						$par2 = Parametros::where('ID','=','WEB_SPS_DECIDIR_NRO_COMERCIO')->first();
						$nroComercio = $par2['VALOR'];
						
					
								   
						$tipo = TipoDePago::where('id', $request->tipo)->get(); 	
						$nombreTipoSaldo = TipoDePago::where('nombre', 'Saldo')->get(); 	
					
						$medioPago = null;
						IF( $tipo !=  $nombreTipoSaldo){
							$medio = MediosDePago::where('id_medio', $request->medio)->get(); 
							$medioPago = $medio[0]->nombre;
						}		   

						//Saldo
						if($nombreTipoSaldo[0]->id == $request->tipo) {
						
							return view('pedido.reviewSaldo', [
							   'forma' => $tipo[0]->nombre ,
							   'medio_pago' => $medioPago,
							   'envios' => $enviosReview ,
							   'monto' => str_replace(".", ",", $pedidos[0]->monto )
							]);	
						
						}else{
							
							return view('pedido.review', [
							//   'forma' => $tipo[0]->nombre ,
							   'forma' => 'Tarjeta' ,
							   'medio_pago' => $medioPago,
							   'envios' => $enviosReview ,
							   'monto' => str_replace(".", ",", $pedidos[0]->monto ) 
							]);	
						}
				}else{
					return redirect('/envio');
				}		
			}else{
				return redirect('/login');
			}	
	}
	public function cancelarPedido(Request $request){
		
		// Segun el cual entre cancelar la operación
		$pedido = EstadosPedidosController::getEstadoPedidoId( 'cart' ); 
		$checkout = EstadosPedidosController::getEstadoPedidoId( 'checkout' ); 
		$review = EstadosPedidosController::getEstadoPedidoId( 'review' ); 
		$cancel = EstadosPedidosController::getEstadoPedidoId( 'cancel' ); 
		
		$payment = EstadosEnviosController::getEstadoEnvioId( 'payment' ); 
	
		$envios = Envios::where('id_pedido', '<>' , NULL )->where( 'id_user', Auth::id() )->where('id_estado', $payment)->get(); 
		
		$estados = [ $pedido, $review, $checkout ];
		
		//Pedidos
		$pedidos = Pedidos::whereIn('id_estado_pedido', $estados)->where( 'id_user', Auth::id())->get();
	
		$idPedidos = array();
		foreach($pedidos as $pedido){
			$idPedidos[] = $pedido->id;
		}
		
		if(count($envios) > 0){	   
				   
				// Actualizo el estado del pedido // ver transaccion
				foreach($envios as $envio){
			
					Pedidos::where( 'id_user', Auth::id() )->where( 'id', $envio->id_pedido )->whereIn('id_estado_pedido', $estados)->update(['id_estado_pedido'=> $cancel ]); 
		
					// Historial Pedido
					$newPedido = new PedidosHistorial;	
					$newPedido->id_pedido = $envio->id_pedido;	
					$newPedido->id_user =  Auth::user()->id;		
					$newPedido->id_estado_pedido = $cancel;	
					$newPedido->save();
				}	
		}	
		return redirect('/envio');
	}
	/*
	 * Envios abandonados pasan al estado inicial cargados
 	 */
	public function abandonarPedidosPendientes(){
		
		// Segun en cual entra, cancelar la operación
		
		//Pedidos
		$pedido = EstadosPedidosController::getEstadoPedidoId( 'cart' ); 
		$checkout = EstadosPedidosController::getEstadoPedidoId( 'checkout' ); 
		$review = EstadosPedidosController::getEstadoPedidoId( 'review' ); 
		$payment_decidir = EstadosPedidosController::getEstadoPedidoId( 'payment_decidir' ); 
		$payment_saldo = EstadosPedidosController::getEstadoPedidoId( 'payment_saldo' );
		$payment_mercadopago = EstadosPedidosController::getEstadoPedidoId( 'payment_mercadopago' );
		$payment_cuentacorriente = EstadosPedidosController::getEstadoPedidoId( 'payment_cuentacorriente' );
		$abandonado = EstadosPedidosController::getEstadoPedidoId( 'abandoned' );  
		
		$estados = [ 
			$pedido, 
			$checkout, 
			$review, 
			$payment_decidir, 
			$payment_saldo,
			$payment_mercadopago,
			$payment_cuentacorriente
		];

		// Envios	
		$payment = EstadosEnviosController::getEstadoEnvioId( 'payment' );  
		$cargado = EstadosEnviosController::getEstadoEnvioId( 'loaded' );  

			
		// Actualizo el estado del pedido
		Pedidos::where( 'id_user', Auth::id() )
			->whereIn('id_estado_pedido', $estados)
			->update(['id_estado_pedido' => $abandonado ]); 
			
		$envios = Envios::where('id_pedido', '<>' , NULL )
			->where( 'id_user', Auth::id() )
			->where('id_estado', $payment)
			->get();

		if(count($envios) > 0){	//los pone en estado uno (reestablece)
			Envios::where('id_pedido', '<>' , NULL )
				->where( 'id_user', Auth::id() )
				->where('id_estado', $payment)
				->update([
					'id_pedido' => NULL, 
					'id_estado' => $cargado, 
					'codigo_de_material_SAP' => NULL
			]);

			foreach($envios as $envio){
				$newPedido = new PedidosHistorial;	
				$newPedido->id_pedido = $envio->id_pedido;	
				$newPedido->id_user =  Auth::user()->id;		
				$newPedido->id_estado_pedido = $abandonado;	
				$newPedido->save();
			}	
		}	
	}

	/*
	 * Confirmación del pago y finalizacion del proceso con la generacion de la preimposición
	 */
    public function payment(Request $request){
    	session_start();
		// Analizar si se genero la imposicion para no volver a realizarla con f5 
		$exist_envio_pudo = 0; // kb-156 - add line.
		if(Auth::user()->id){
			
			$usu_id = Auth::user()->id;
			$user = Auth::user();

			$email = ParametroController::getParametro('MAIL_ERROR');	
			$email_CC = ParametroController::getParametro('MAIL_ERROR_CC');		
			
			// validar que el pedido tenga el pago
		   		
			// validar con envios y pedido
						
			// Preimposicion
		
			//find estado del envio = cargado	
			$estadoEnvio = EstadosEnviosController::getEstadoEnvioId( 'paid_out' ); 
			$estadoEnvioPreImpo = EstadosEnviosController::getEstadoEnvioId( 'preimpo' ); 
			$estadoEnvioError = EstadosEnviosController::getEstadoEnvioId( 'error' ); 
			
			
			$estadoPedidoAceptado = EstadosPedidosController::getEstadoPedidoId( 'accepted' );
			$estadoPedidoFacturado = EstadosPedidosController::getEstadoPedidoId( 'invoiced' );
			$estadoPedidoCancel = EstadosPedidosController::getEstadoPedidoId( 'cancel' );
			
			
			$estadoPedidoSaldo = EstadosPedidosController::getEstadoPedidoId( 'payment_saldo' ); 
			$estadoPedidoDecidir = EstadosPedidosController::getEstadoPedidoId( 'payment_decidir' ); 


			//Estado envio pagado
			$estadoEnvioPagado = EstadosEnviosController::getEstadoEnvioId( 'paid_out' );
				
			
			if($request->_method == 'formulariosaldo'){
								
				$pedidos = Pedidos::where( 'id_user', Auth::id() )->whereIn('id_estado_pedido',[  $estadoPedidoSaldo ])->orderBy('id', 'DESC')->limit(1)->get();
				
				Envios::where( 'id_user', Auth::user()->id)->where( 'id_pedido', $pedidos[0]->id )->update(['id_estado'=> $estadoEnvioPagado]);
				
			}else{
				
				$pedidos = Pedidos::where( 'id_user', Auth::id() )->whereIn('id_estado_pedido',[  $estadoPedidoDecidir ,$estadoPedidoAceptado ])->where('id_tipo_pago',1)->orderBy('id', 'DESC')->limit(1)->get();
			}

		
			// Solo testeo
			//$envios = Envios::whereIn('id_estado', [$estadoEnvio, $estadoEnvioPreImpo])->where( 'id_pedido', $pedidos[0]->id )->where( 'id_user', Auth::user()->id  )->orderBy('id', 'DESC')->get(); 	
			
			// TODO: Asi debe ser 		
			if(count($pedidos) > 0){
				$envios = Envios::whereIn('id_estado', [$estadoEnvio])->where( 'id_pedido', $pedidos[0]->id )->where( 'id_user', Auth::user()->id  )->orderBy('id', 'DESC')->get(); 	
		    }else{
				switch($request->tipoPedido){
					case 'envio':
						return redirect('/envio')->with('warning', 'Se ha producido un error, no tiene pedidos pendientes de pago.');
					break;
					case 'oficio':
						return redirect('/oficiosjudiciales')->with('warning', 'Se ha producido un error, no tiene pedidos pendientes de pago.');
					break;
					case 'telegrama':
						return redirect('/telegramas')->with('warning', 'Se ha producido un error, no tiene pedidos pendientes de pago.');
					break;
				}
								
			
			}

			foreach($envios as $envio){
				// Historial Pedido
				$newPedido = new PedidosHistorial;	
				$newPedido->id_pedido = $envio->id_pedido;	
				$newPedido->id_user =  Auth::user()->id;		
				$newPedido->id_estado_pedido = $estadoPedidoAceptado;	
				$newPedido->id_envio = $envio->id;	
				$newPedido->save();
			}
		
			
			$criterio_sucursal = Session::get('criterio_sucursal');
			$criterio_provincia = Session::get('criterio_provincia');
			Session::forget('criterio_sucursal');
			Session::forget('criterio_provincia');
			$plantas = SucursalesController::sucursalesplanta(); //SUCURSALES CON INDICE NIS DE IMPO (I) Y ENTREGA (E)
			
			$objCom = new comunesController();
			//$usuarioPadre = $objCom->devolverPadreWS();

			$usuarioPadre = $objCom->devolverDomicilioNewPadre();

			$idCliente = $usuarioPadre->extradata->nroCliente;


			//dd($envios);
			if (isset( $envios[0] ) ){	

				foreach ($envios as $key => $envio){

					$tipo = 'D' ;
					$sucursalDestino = "";
					$destino_localidad  = $envio->destino_localidad;
					
					$cpdestino = $envio->destino_cp;
					if( isset($envio->destino_sucursal) && (trim($envio->destino_sucursal) != '') ){
						
						if($envio->tipo_entrega == 'locker'){
							$tipo = 'B';
						}
							
						if($envio->tipo_entrega == 'sucursal'){
							$tipo = 'S';
						}
						
						$sucursalDestino   = $plantas[$envio->destino_sucursal . "_E"]->codPlanta;
						$destino_localidad = $plantas[$envio->destino_sucursal . "_E"]->codPlanta;
						$cpdestino = ""; //1.0.3
					}
					if($request->tipoPedido=='oficio' || $request->tipoPedido=='telegrama'){
						$cpdestino = "1842";
					}
					//Con el priumero cargo los datos de Nro Oferta y pedido	
					if($key == 0){	
						
						$pedidoByEnvio = Pedidos::find( $envio->id_pedido );
											
						$lista['nroOferta'] =  $pedidoByEnvio->numero_oferta;
						$lista['nroOrdenPedido'] = $pedidoByEnvio->id;
						$lista['nroCliente'] =  $idCliente;
						$lista['tipoVenta'] =  "01"; // 01 = Prepago add line kb-144
						if($request->tipoPedido=='oficio' || $request->tipoPedido=='telegrama'){
							$lista['obs1']= $envio->tn;
						}else{
							$lista['obs1']='';
						}
					}
					
					if ( ( isset( $envio->origen_localidad )) && ( trim( $envio->origen_localidad ) != "") )
						$remitente_localidad = $envio->origen_localidad;
					else
						$remitente_localidad = $usuarioPadre->extradata->provincia; //1.0.5
					
					if ( (isset($envio->destino_cod_area_celular)) && (trim($envio->destino_cod_area_celular) != "") )						
						$celular = $envio->destino_cod_area_celular ."". $envio->destino_celular;
					else
						$celular = $envio->destino_celular;
					
					switch($request->tipoPedido){
					case 'envio':
						$logistica = $envio->logistica;
					break;
					case 'oficio':
						$logistica = 'OFICIO JUDICIAL';
					break;
					case 'telegrama':
						$logistica = 'TELEGRAMA';
					break;
					}
					
					$pickupDias = '';
					$pickupTurno = '';
					$tnOrigen = $envio->tn;
					
					// if($request->tipoPedido=='oficio' || $request->tipoPedido=='telegrama'){
					// 	$tnOrigen = $envio->tn;
					// }else{
					// 	$tnOrigen='';
					// }
					
					$valorPublicado = '';
					$finishing1 = '';
					$finishing2 = '';
					$finishing3 = '';

					/*dd( 
							$logistica, 	
							$pickupDias, 
							$pickupTurno, 
							$tnOrigen, 
							$valorPublicado, 
							$finishing1, 
							$finishing2, 
							$finishing3
						);*/

					// domicilio Pickup
					if( isset($usuarioPadre->extradata->TIPO) && ($usuarioPadre->extradata->TIPO == 2) && $request->tipoPedido != 'telegrama'){

						$logistica = $envio->logistica;	
						//$pickupDias =  $usuarioPadre->extradata->DIA_SEMANA;

						//$pickupDias = $_SESSION["pickupDias_session"];
						$pickupDias = '';
						$pickupTurno = $usuarioPadre->extradata->RANGO_HORARIO;
						//$tnOrigen = ''; //para que no pierda el valor
						$valorPublicado = '';
						$finishing1 = '';
						$finishing2 = '';
						$finishing3 = '';

						/*dd( 
							$logistica, 	
							$pickupDias, 
							$pickupTurno, 
							$tnOrigen, 
							$valorPublicado, 
							$finishing1, 
							$finishing2, 
							$finishing3
						);*/
					}	
					
					$cod_area_telefonoRemitente = '';
					if(isset($usuarioPadre->extradata->COD_AREA_TELEFONO)){
						$cod_area_telefonoRemitente = $usuarioPadre->extradata->COD_AREA_TELEFONO;
					}

					$celularRemitente = '';
					if(isset($usuarioPadre->extradata->CELULAR)){
						$celularRemitente = $usuarioPadre->extradata->CELULAR;
					}
					
					$observacionesRemitente = '';
					if(isset($usuarioPadre->extradata->OBSERVACIONES)){
						$observacionesRemitente = $usuarioPadre->extradata->OBSERVACIONES;
					}
					
					$alturaRemitente = '-';
					if(isset($usuarioPadre->extradata->ALTURA) && ( $usuarioPadre->extradata->ALTURA != "")){
						$alturaRemitente = $usuarioPadre->extradata->ALTURA; 
					}
					
					if ( (isset($usuarioPadre->extradata->LOCALIDAD)) && (trim($usuarioPadre->extradata->LOCALIDAD) != "") ){
						$remitente_localidad = $usuarioPadre->extradata->LOCALIDAD; //1.1.1
					}else{
						$remitente_localidad = $usuarioPadre->extradata->PROVINCIA; //1.1.1
					}
					
					// kb-156 - add.
					$esPudo = false;
					$sucursalImposicion = '';	
					if( isset($plantas[$envio->origen_sucursal  . "_I"]->codPlanta )){
						$sucursalImposicion = $plantas[$envio->origen_sucursal  . "_I"]->codPlanta;
					}
					else {
						$esPudo = substr($envio->origen_sucursal, 0, 3) == "999";
						if ( $esPudo ) {
							$exist_envio_pudo = 1;
							$sucursalImposicion = "999";
							$logistica = "PUDO";
						}
					}
					// end kb-156

					////////////////////////////////////
					$filtros = "@pUSUARIO = '".Auth::user()->id."'";
					$filtros .= ", @pLOGISTICA = '".$envio->logistica."'";
					
					$qsql = "exec dbo.[WEB_DOMICILIO_REMITENTE] ".$filtros;

					$r = DB::select($qsql);

					//dd($qsql, $r);

					////////////////////////////////////

                    if ($finishing3 == ''){
                        $finishing3 =  $envio->id;
                    }


					$lista['listaImposiciones'][] = array(  

						 'idWeb' => $envio->id, 
						 'tipoDeEvento' => 1, 							
						 'idCliente' => $idCliente, 							
						 'idDeVendedor' => $idCliente,
						 'tn' => $tnOrigen,
						 'tipoDeEntrega' => $tipo, 
						 'fechaDeVenta' => date('Y-m-d H:m:i'), 
						 'tipoProducto' => $envio->tipo_producto, 
						 'peso' => $envio->peso ,
						 'cliGrupo' => $envio->cli_grupo,
						 'idPedidoPaqueteCliente' => $envio->idPedidoPaqueteCliente,

						 'orderNumber' => $envio->orderNumber,
						 
						 'alturaPaquete' => (int)$envio->altura,
						 'anchoPaquete'=> (int)$envio->ancho, 
						 'largoPaquete' => (int)$envio->largo,
						 'valorDeclarado' => (int)$envio->valor,
						 'codigoDeMaterialSAP' => $envio->codigo_de_material_SAP,
						 'categoriaDeProducto' => 1,									
						 'sucursalDestino'    => $sucursalDestino, // Segun tipo de envio
						 'sucursalImposicion' => $sucursalImposicion, // kb-156 - change 									 
						 'nroPosicion' => $envio->nroPosicion,			
						 
						  //Cambios Pickup	
						 'logistica' 	   =>  $logistica,	
						 //'pickupDias'	   =>  $pickupDias,
						 'pickupDias'	   =>  $envio->fechaProximoPickUp,
						 'pickupTurno'     =>  '1', //$pickupTurno,
						 'tnOrigen'	   	   =>  $tnOrigen,
						 'valorPublicado'  =>  $valorPublicado,
						 'finishing1'	   =>  $finishing1,
						 'finishing2'	   =>  $finishing2,
						 'finishing3'	   =>  $finishing3,
						
						 'destinatario'=>array( "razonSocial" =>  str_replace("'"," ",$envio->destino_nombre),																				
												"domicilio" => "",
												"calle" => str_replace("'"," ",$envio->destino_calle),
												"altura" =>  str_replace("'","",$envio->destino_altura),
												"localidad" => str_replace("'","",$destino_localidad),
												"codigoProvincia" => $envio->destino_provincia,																
												"piso" =>str_replace("'","",$envio->destino_piso),
												"departamento" => str_replace("'","",$envio->destino_departamento),
												"codDeAreaTelefonico" => $envio->destino_cod_area,
												"telefono" => $envio->destino_telefono,
												"celular" => $celular,
												"mail" => $envio->destino_mail,
												"observacionesDelDomicilio" => str_replace("'","",$envio->destino_observaciones),
												"cpdestino" => $cpdestino ),
												 
						 'remitente' => array( 
						 	"razonSocial" => $envio->origen_nombre,//$r[0]->razonsocial,
							"domicilio" => "",
							"calle" => $r[0]->calle,
							"altura" => $r[0]->altura,
							"localidad" => $r[0]->localidad,
							"codigoProvincia" => $r[0]->Provincia,
							"piso" => $r[0]->piso,
							"codDeAreaTelefonico" => $r[0]->cod_Area_Telefono,
							"telefono" => $r[0]->telefono,
							"celular" => $r[0]->celular,
							"mail" => $r[0]->email,
							"observacionesDelDomicilio" => $r[0]->observaciones,
							"departamento" => $r[0]->departamento,
							"cpremitente" => $r[0]->cp
						)
					);														
				}		
			}else{
				
				return redirect('/oficiosjudiciales');
				
			}
			/*print_r($lista);
			die();*/

			// dd
			// (
			// 	'envios: ', $envios,
			// 	'lista: ', $lista
			// );
			
			if( isset( $lista ) ){
				$ws = new WSController();

				// Obtengo URL
				$url = WSController::getWS('confirmarEnvio');

				//dd($url);

				$qsql = "exec dbo.[grabaIncidente] @DESC_PASO = 'log_confirmarEnvio', @DATO = 'Funcion Payment - servicio: ". $url . " - nroOferta: " . $lista[ "nroOferta" ] . " - nroOrdenPedido: " . $lista[ "nroOrdenPedido" ] . " - nroCliente: " . $lista[ "nroCliente" ] ."'";
				$result = DB::select($qsql);
				//dd("estoy llamando a confirmarEnvio con:", $lista);
				for ($i=0; $i < 5; $i++) {

					//dd($url, $lista);
                    //var_dump($lista);

					$result = $ws->clientMetodPost($url, $lista);
					$resultArray = json_decode($result);

					//dd('payment', $url, $lista, $resultArray);
					
					$qsql = "exec dbo.[grabaIncidente] @DESC_PASO = 'log_confirmarEnvio', @DATO = 'cod: ". $resultArray->cod . " msg: " .$resultArray->msg ." nroOrdenPedido: ".$lista['nroOrdenPedido']."'";

					$result = DB::select($qsql);

					if($resultArray->cod == 1){ //error
						sleep(1);
					}
					else {
						//pude hacer confirmarEnvio
						//dd("llamar a [dbo].[WEB_PICKUP_UPDATE]", $lista['listaImposiciones'][0]['logistica'], $request->all(), $lista);
						
						// --------------------------------------
						$filtros = "@p_id_user = '".Auth::user()->id."'";
						$filtros .= ", @p_numero_oferta = '".$lista[ "nroOferta" ]."'";
						$filtros .= ", @p_id_pedido = '".$lista[ "nroOrdenPedido" ]."'";

						// ---------------------------------
							
						$qsql = "exec dbo.[WEB_PICKUP_UPDATE] ".$filtros;
						$result = DB::select($qsql);
						
						//dd($result);

						break;
					}
				}
				///////////////////////////
				//aca ya tengo tn (pudo no haber contestado las 5 veces)
				
				/*
				{#4100 ▼
				  +"cod": 1
				  +"msg": "404 - Not Found - "
				}
				*/

				$tns = array();
				$enviosProcesadosError = array();


				/*var_dump($lista);
				die();*/
				
				//dd( $lista );

				//

				//dd($url, $lista, $resultArray);
				
				if( isset( $resultArray->cod ) &&  $resultArray->cod == 0 ){
						$id_pedido = 0;
		
						foreach($resultArray->entity->listaImposiciones as $imposicion){
													
							$envioMod = Envios::find($imposicion->idWeb);
											
							if( $imposicion->estado == 'ERR' || $imposicion->estado == 'Error' ){					
								$flag_error = true;
								$envioMod->id_estado = $estadoEnvioError;	
								$enviosProcesadosError[] =  'idEnvio: ' . $imposicion->idWeb . ' | ' . $imposicion->estado . ' | ' . $imposicion->comentario . ' - ';		
							}else{								
								$envioMod->id_estado = $estadoEnvioPreImpo;
							}
							
							$envioMod->tn = $imposicion->tn;
							$envioMod->estado_repositorio = $imposicion->estado;
							
							$tns[] = $imposicion->tn;
					
							$envioMod->save();							
							LockerPudoController::isPudoReserve($envioMod); // kb-156 - add
							// Historial Pedido
							$newPedido = new PedidosHistorial;	
							$newPedido->id_pedido = $envioMod->id_pedido;	
							$newPedido->id_user =  Auth::user()->id;	
							if( $imposicion->estado == 'ERR' ){									
								$newPedido->id_estado_pedido = $estadoPedidoCancel;
							}else{
								$newPedido->id_estado_pedido = $estadoPedidoFacturado;
							}
							$newPedido->id_envio = $imposicion->idWeb;	
							$newPedido->save();
														
							$id_pedido = $envioMod->id_pedido;
							$cli_grupo = $envioMod->cli_grupo;
							$idPedidoPaqueteCliente= $envioMod->idPedidoPaqueteCliente;			
						}

						// Actualizo estados de Pedidos a pendiente Facturacion	- 					
						if($id_pedido  != 0 ){
							Pedidos::where( 'id_user', Auth::id() )->where('id', $id_pedido)->update(['id_estado_pedido' => $estadoPedidoFacturado ]);
						}

						if(isset($enviosProcesadosError[0])){
							$impl = implode(' ', $enviosProcesadosError);
							$msg = 'Error al generar la preimposicion ' . $impl; 			
							$subj = " Error al generar la preimposicion ";
																												
							//mando mails 
							\Mail::to( $email )->cc( $email_CC )->send(new ErrorMail($user, $msg, $subj));
							
							//no se pudo realizar la preimposicion
							$objCom = new comunesController();		
							$objCom->auditar($request,$usu_id, "created" , '"PedidosController\\payment ",{" msg ":"'.$msg.'"}');						
						}

						$cc = new comunesController(); // add kb-128 
						$cc = $cc->obtenerEmail(); // add kb-128

						if($request->tipoPedido!='oficio' && $request->tipoPedido!='telegrama'){
							if(is_null($cli_grupo)){
								$msg1 = 'Para el seguimiento de los pedidos utilice los siguientes tracking number:';
								$msg2 = implode('<br/>',$tns);

								//mando mails 	
								\Mail::to($cc)->send(new PagoRecibidoMail(Auth::user(), $msg1 , $msg2 , $id_pedido[0],$exist_envio_pudo )); // kb-128, replace Auth::user()->email por $cc // kb-191 - mensaje cuando remitente elije PUDO
							}else{
								$msg1 = 'Para el seguimiento de los pedidos utilice los siguientes tracking number:';
								$msg2 = implode('<br/>',$tns);
								
								//mando mails 	
								\Mail::to($cc)->send(new PagoRecibidoMailTiendaNube(Auth::user(), $msg1 , $msg2 , $cli_grupo,$idPedidoPaqueteCliente, $id_pedido[0],$exist_envio_pudo )); // kb-128, replace Auth::user()->email por $cc // kb-191 - mensaje cuando remitente elije PUDO
							}
						
						}else{
							$msg1 = '<b>Estimado usuario,</b> </br></br> Por medio del presente se confirma que el dia <b>'.date( "d/m/Y").'</b> se registró el pago en concepto de Oficio Judicial, en  relación a los siguientes datos por usted ingresados:';
							$msg2 = 'Expediente: '.$envios[0]->destino_nombre;
							$msg3 = 'Año: '.$envios[0]->destino_direccion;
							setlocale(LC_MONETARY, 'es_AR');
							$msg4 = 'Monto Total Abonado: </br> '.money_format('%i', $envios[0]->precioUnitario);
							\Mail::to($cc)->send(new PagoRecibidoOficioMail(Auth::user(), $msg1 , $msg2 , $msg3, $msg4, $id_pedido[0] ));
						}

						$envios = Envios::whereIn('id_estado', [$estadoEnvioPreImpo, $estadoEnvioError])->where( 'id_pedido', $id_pedido )->where( 'id_user', Auth::user()->id  )->get(); 	
										
						if(!isset($envios[0])){
							
								$msg = 'Error al generar la preimposicion';								
								$subj = " Error al generar la preimposicion";
																							
								//mando mails 
								\Mail::to( $email )->cc( $email_CC )->send(new ErrorMail($user, $msg, $subj));								
								
								//no se pudo realizar la preimposicion
								$objCom = new comunesController();	
								$objCom->auditar($request,$usu_id, "payment","PedidosController\\payment",'{"user_id":"'.$usu_id.'"," error": "" ,"msg":"'.$msg.'"}');			
						}
						
						foreach($envios as $envio){								
								$suc_origen = SucursalesController::getProvinciaById( $envio->origen_provincia );
								$envio->origen_provincia_nombre = $suc_origen["nombre"];
								$suc_destino = SucursalesController::getProvinciaById( $envio->destino_provincia );
								$envio->destino_provincia_nombre = $suc_destino["nombre"];
								if($request->tipoPedido=='oficio'){
									$qsql = "exec dbo.[WEB_CAMARAS] @idCAMARA=".$envio->destino_calle;
									$camara= DB::select($qsql);

									$envio->camara_oficio 				= $camara[0]->TITULO;
									$envio->year_oficio					= $envio->destino_direccion;
									$envio->expe_oficio					= $envio->destino_nombre;
								}else{
									if($request->tipoPedido=='telegrama'){
										$envio->expe_telegrama					= $envio->destino_nombre;
									}
								}
								
						}

						//dd($request->tipoPedido);
		
						// imprimir tabla - kb-156 - add exist_envio_pudo.
						switch($request->tipoPedido){
							case 'envio':
								return view('pedido.payment', [
							   		'envios' => $envios , 'exist_envio_pudo'  => $exist_envio_pudo
								]);
							break;
							case 'oficio':
								return view('pedido.paymentOficio', [
							   	'envios' => $envios 
								]);
							break;
							case 'telegrama':
								return view('pedido.paymentTelegrama', [
							   		'envios' => $envios 
								]);
							break;
						}
					
				}else{
  					
  					///aca puede pasar que no contestó pero pagó!!! (ver que pasa en MP)

					$msg = 'Error al generar la preimposicion - result vacio ';					
					$subj = " Error al generar la preimposicion, cod: lista vacia" ;
												
														
					//mando mails 
					\Mail::to( $email )->cc( $email_CC )->send(new ErrorMail($user, $msg, $subj));
						
					//no se pudo realizar la preimposicion
					$objCom = new comunesController();	
					$objCom->auditar($request,$usu_id, "payment","PedidosController\\payment",'{"user_id":"'.$usu_id.'"," error": "" ,"msg":"'.$msg.'"}');							
					
					
					return redirect('/envio')->with('warning', 'Se ha producido un error, por favor comuniquese con nosotros.');
				}	
				
				$objCom = new comunesController();	
				$objCom->auditar($request,$usu_id, "payment","PedidosController\\payment",'{"user_id":"'.$usu_id.'"," error": "" ,"msg":"'.$msg.'"}');		

			}else{
				
					$msg =   'Error al generar la preimposicion';					
					$subj = " Error al generar la preimposicion, cod: ". $resultArray->cod  ;
												
														
					//mando mails 
					\Mail::to( $email )->cc( $email_CC )->send(new ErrorMail($user, $msg, $subj));
						
					//no se pudo realizar la preimposicion
					$objCom = new comunesController();	
					$objCom->auditar($request,$usu_id, "payment","PedidosController\\payment",'{"user_id":"'.$usu_id.'"," error": "" ,"msg":"'.$msg.'"}');		
							
				//no se pudo realizar la preimposicion , lista vacia
				switch($request->tipoPedido){
					case 'envio':
						return redirect('/envio')->with('warning', 'Se ha producido un error, por favor comuniquese con nosotros1.');
					break;
					case 'oficio':
						return redirect('/oficiosjudiciales')->with('warning', 'Se ha producido un error, por favor comuniquese con nosotros2.');
					break;
					case 'telegrama':
						return redirect('/telegrama')->with('warning', 'Se ha producido un error, por favor comuniquese con nosotros3.');
					break;
				}			
			}

			switch($request->tipoPedido){
					case 'envio':
						return view(
							'pedido.payment',[
								'envios' => $envios , 
								'exist_envio_pudo'  => $exist_envio_pudo
							]);
					break;
					case 'oficio':
						return view(
							'pedido.paymentOficio',[
								'envios' => $envios , 
								'exist_envio_pudo'  => $exist_envio_pudo
							]);
					break;
					case 'telegrama':
						return view(
							'pedido.paymentTelegrama',[
								'envios' => $envios , 
								'exist_envio_pudo'  => $exist_envio_pudo
							]);
					break;
				}
			
		}else{
			return redirect('/login');
		}
	}
	public function rechazado(Request $request){
		
		if(Auth::id()){
		   //actualizar saldo
		   
		    $usu_id = Auth::user()->id;
		   
		    $msg = 'El pago ha sido rechazado.';
		   
		    $objCom = new comunesController();	
			$objCom->auditar($request,$usu_id, "rechazado","PedidosController\\rechazado",'{"user_id":"'.$usu_id.'"," error": "" ,"msg":"'.$msg.'"}');		
		   
			return view('pedido.rechazado');
			
		}else{
			
			return redirect('/login');
		
		}
	}
	public function getModals($fade = ""){
		$objCom = new comunesController();
		return $objCom->getModals($fade);
	}
	// Pasa de estado Review a Checkout
	public function reviewToCheckout(Request $request){
	
		$id_pedido = (int)$request->id_ped;
	
		if( !is_numeric( $id_pedido  )){
			return redirect('/envio')->with('warning', 'No se pudo realizar la operación, intentá nuevamente en unos minutos. - 01');
		}
	
		$checkout = EstadosPedidosController::getEstadoPedidoId( 'checkout' ); 
		$review = EstadosPedidosController::getEstadoPedidoId( 'review' ); 
		$estadoPagoSaldo = EstadosPedidosController::getEstadoPedidoId( 'payment_saldo' );	
		$estadoPagoDecidir = EstadosPedidosController::getEstadoPedidoId( 'payment_decidir' );
		$abandonado = EstadosPedidosController::getEstadoPedidoId( 'abandoned' );  
	
		// Valido que sea el usuario y este en estado review
		$pedido = Pedidos::where( 'id_user', Auth::id() )->where('id', $id_pedido )->orderBy('id', 'DESC')->limit(1)->get();
		
		if(isset($pedido[0])){
			if( $pedido[0]->id_estado_pedido == $review ||  $pedido[0]->id_estado_pedido == $estadoPagoDecidir ||  $pedido[0]->id_estado_pedido == $estadoPagoSaldo){
				
				if($pedido[0]->numero_oferta != NULL){
			
					$pedidoMod = Pedidos::find( $request->id_ped );
					$pedidoMod->id_estado_pedido = $checkout;
					$pedidoMod->save();
					
					$id = DB::table('pedidos_historial')->insertGetId(
									['id_pedido' => $pedido[0]->id,
									 'id_user' => Auth::user()->id,
									 'id_estado_pedido' => $checkout 
									]
					);
					
				}else{
					
					$pedidoMod = Pedidos::find( $request->id_ped );
					$pedidoMod->id_estado_pedido = $abandonado;
					$pedidoMod->save();				
					
					$id = DB::table('pedidos_historial')->insertGetId(
									['id_pedido' => $pedido[0]->id,
									 'id_user' => Auth::user()->id,
									 'id_estado_pedido' => $abandonado 
									]
					);					
				}
				
				return redirect('/checkout');
			}
		}	
		
		return redirect('/envio')->with('warning', 'No se pudo realizar la operación, intentá nuevamente en unos minutos. - 02');
		
			
	}
	public function reviewToCheckoutOficio(Request $request){
	
		$id_pedido = (int)$request->id_ped;
	
		if( !is_numeric( $id_pedido  )){
			return redirect('/oficiosjudiciales')->with('warning', 'No se pudo realizar la operación, intentá nuevamente en unos minutos. - 01');
		}
	
		$checkout = EstadosPedidosController::getEstadoPedidoId( 'checkout' ); 
		$review = EstadosPedidosController::getEstadoPedidoId( 'review' ); 
		$estadoPagoSaldo = EstadosPedidosController::getEstadoPedidoId( 'payment_saldo' );	
		$estadoPagoDecidir = EstadosPedidosController::getEstadoPedidoId( 'payment_decidir' );
		$abandonado = EstadosPedidosController::getEstadoPedidoId( 'abandoned' );  
	
		// Valido que sea el usuario y este en estado review
		$pedido = Pedidos::where( 'id_user', Auth::id() )->where('id', $id_pedido )->orderBy('id', 'DESC')->limit(1)->get();
		
		if(isset($pedido[0])){
			if( $pedido[0]->id_estado_pedido == $review ||  $pedido[0]->id_estado_pedido == $estadoPagoDecidir ||  $pedido[0]->id_estado_pedido == $estadoPagoSaldo){
				
				if($pedido[0]->numero_oferta != NULL){
			
					$pedidoMod = Pedidos::find( $request->id_ped );
					$pedidoMod->id_estado_pedido = $checkout;
					$pedidoMod->save();
					
					$id = DB::table('pedidos_historial')->insertGetId(
									['id_pedido' => $pedido[0]->id,
									 'id_user' => Auth::user()->id,
									 'id_estado_pedido' => $checkout 
									]
					);
					
				}else{
					
					$pedidoMod = Pedidos::find( $request->id_ped );
					$pedidoMod->id_estado_pedido = $abandonado;
					$pedidoMod->save();				
					
					$id = DB::table('pedidos_historial')->insertGetId(
									['id_pedido' => $pedido[0]->id,
									 'id_user' => Auth::user()->id,
									 'id_estado_pedido' => $abandonado 
									]
					);					
				}
				
				return redirect('/checkout_oficio');
			}
		}	
		
		return redirect('/oficiosjudiciales')->with('warning', 'No se pudo realizar la operación, intentá nuevamente en unos minutos. - 02');
		
			
	}
	
	
	/*
	 * Listado estado de Pedidos
     * Version	1.0.4 
	 */
	public function getListadoPedidos() {		
	
		/*
		$estados = DB::table('estados_pedidos')->get();

		foreach($estados as $key => $estado){
			
			if($estado->id == 8){
				$estado->descripcion = "Revision";
			}
						
			// Solo enviados a facturar
		
			if($estado->id <> 6){
				unset($estados[$key]);
			}
			
		}
		*/
		return view('pedido.consulta_pedidos', [ 'tipos_de_pago' => TipoDePago::all() /* add tipos_de_pago kb-151 */
				//'estados' => $estados,
		]); 
    }	
	
	public function makeTableListadoPedidos($movimientos, $paginas , $opciones) {		
		
		return view('pedido.tabla_consulta_pedidos', [
				'movimientos' => $movimientos,
				'opciones' => $opciones,
				'paginas' => $paginas
		]); 
    }
	
	public function getListadoPedidosResultado( Request $request){
		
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
			/*
			if(isset($request->estado)){
				if($filtros != ""){
					$filtros  = $filtros . ",";
				}
				$filtros .= " @pESTADO = " . $request->estado;
			}
			*/
			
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

			if ( isset( $request->tipo_pago ) ) { // add if kb-151
				$tipo_pago_select 	= explode(",", $request->tipo_pago);
				$elimino_vacio 		= array_diff($tipo_pago_select, array(''));
				$tipo_pago_select 	= implode(",", $elimino_vacio);
				$filtros 			= ( $filtros != "" ) ? $filtros . "," : $filtros;
				$filtros 			= $filtros . ' @pTIPO_PAGO = "' . $tipo_pago_select . '"';
			}
			
			
			$filtros_total = $filtros;  // kb-80 add line
			if(isset($request->pagina)){
				if($filtros != ""){
					$filtros  = $filtros . ",";
				}
				$filtros .= " @PageNumber = " . $request->pagina;
			}
			

			
			/*var_dump("exec dbo.WEB_MOVIMIENTOS_PEDIDOS_PAG" . $filtros);
			var_dump("exec dbo.WEB_MOVIMIENTOS_PEDIDOS_TOT" . $filtros);*/
			$movimientos = DB::select( "exec dbo.WEB_MOVIMIENTOS_PEDIDOS_PAG" . $filtros);
			$movimientos_monto_total = DB::select( "exec dbo.WEB_MOVIMIENTOS_PEDIDOS_TOT" . $filtros_total); // kb-80 add line
			
	
			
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
			} 
			else {
				
				$total = 0;
				foreach($movimientos as $pedido){
					$total = $total + (float)$pedido->monto;
				}
					
				$total= number_format($total,2,",",".");	
				
				//dd($request->all(), $filtros_total, $movimientos_monto_total);
				$opciones["total_monto"] = $movimientos_monto_total[0]->total; // $total; kb-80 upd 
				$opciones["total_registros"] = $movimientos[0]->TotalRowCount;		
				
				//var_dump($opciones);
				//die();
				
				echo $this->makeTableListadoPedidos($movimientos, $paginas ,$opciones);	
			}		
		}
	}
}
