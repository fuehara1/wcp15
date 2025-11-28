<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\comunes;
use App\CustomLogger;
use Illuminate\Support\Facades\Cache;
use App\Http\Controllers\WSController;
use Illuminate\Support\Facades\Auth;
use App\MediosDePago;
use App\Envios;
use App\PedidosHistorial;
use App\Pedidos;
use App\Parametros;
use App\User;
use Route;


class SaldoController extends Controller
{   
    public function __construct(){
               	
        $this->middleware('auth');
           
    }

    public function getSaldo($req){
        $usu_id = Auth::id();

//        $stackTrace = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS);
//        $stackTraceLog = json_encode(array_slice($stackTrace, 0, 5));
//
//        CustomLogger::logError(700, "Entrando en getSaldo. Usuario ID: $usu_id");
//        CustomLogger::logError(711, "Stack trace: $stackTraceLog");

        $objCom = new comunesController();
        $hash = new \stdClass();
        $hash->saldo = "";
        if (!isset($usu_id)){
            $hash->error = "2";
            $hash->msg = "Error, ingrese nuevamente al sistema.";
            //$objCom->auditar($req, $usu_id, "created", "SaldoController\\getSaldo", '{"user_id":"' . $usu_id . '","error":"ERROR DEL WS COD 2"}');
            CustomLogger::logError(703, "Usuario ID no está configurado. Usuario ID: $usu_id");
        } else {
            $usuarioPadre = $objCom->devolverPadre();
            $nroCliente = $usuarioPadre->extradata->nroCliente;

//            CustomLogger::logError(704, "Número de cliente obtenido: $nroCliente. Usuario ID: $usu_id");

            if (isset($nroCliente) && $nroCliente != ""){
                $consultarSaldo = WSController::getWS('consultarSaldo');
                $url = $consultarSaldo;
                $clienteWS = new WSController();
                $datos = [ "nroCliente" => $nroCliente ];
				// if($usu_id==1009){
				// 	dd($url);
				// }

//                CustomLogger::logError(705, "URL de consulta de saldo: $url. Datos: " . json_encode($datos));

                $json = $clienteWS->clientMetod($url, $datos, "POST");
                $saldoJson = json_decode($json, true);

//                CustomLogger::logError(706, "Respuesta del WS: " . json_encode($saldoJson));

                if (!isset($saldoJson["cod"])){
                    $error = "1";
                    $msg = "Hubo un problema al consultar el saldo, intentalo nuevamente.";
                    //$objCom->auditar($req, $usu_id, "created", "SaldoController\\getSaldo", '{"user_id":"' . $usu_id . '","error":"ERROR DEL WS RETORNO COD NO SETEADO"}');
                    CustomLogger::logError(707, "Código de error no seteado en la respuesta del WS. Usuario ID: $usu_id");
                } else {
                    $error = $saldoJson["cod"];
                    if ($error == "0"){
                        $msg = "OK";
                        $res = $saldoJson["entity"];
                        $pos = strpos($res["saldo"], "-");
                        if ($pos !== false) {
                            $res["signo"] = "-";
                        }

                        $hash->imp_descubierto = trim($res["importeDescubierto"]);
                        $hash->flag_cta_cte = trim($res["flagCtaCte"]);
                        $hash->flag_credito = trim($res["flagCredito"]);
                        $hash->flag_bloqueo = trim($res["flagBloqueo"]);
                        $hash->obs1 = trim($res["obs1"]);
                        $hash->obs2 = trim($res["obs2"]);

                        $signo = (isset($res["signo"])) ? $res["signo"] : "";
                        $saldo = (isset($res["saldo"])) ? $res["saldo"] : "";
                        $saldo = $signo . $saldo;
                        $saldo = (float)$saldo;
                        if (is_numeric($saldo)) {
                            $hash->saldo = number_format($saldo, 2, ",", ".");
                        } else {
                            $hash->saldo = "";
                        }

//                        CustomLogger::logError(708, "Saldo obtenido: " . $hash->saldo . ". Usuario ID: $usu_id");
                    } else {
                        $msg = (isset($saldoJson["msg"])) ? $saldoJson["msg"] : "ERROR";
                        //$objCom->auditar($req, $usu_id, "created", "SaldoController\\getSaldo", '{"user_id":"' . $usu_id . '","error":"ERROR DEL WS RETORNO COD 1 ' . $msg . '"}');
                        CustomLogger::logError(709, "Error al consultar el saldo. Mensaje: $msg. Usuario ID: $usu_id");
                    }
                }
                $hash->error = $error;
                $hash->msg = $msg;
            } else {
                $hash->error = "0";
                $hash->msg = "";
                $hash->saldo = "0";
                CustomLogger::logError(710, "Número de cliente no seteado. Usuario ID: $usu_id");
            }
        }

        return $hash;
    }
	
	public function getSaldoAjax(Request $request){
		$res = $this->getSaldo($request);
		echo '{"error":"' . $res->error . '","saldo":"' . $res->saldo . '","msg":"' . $res->msg . '"}';
	}
	
	public function getSaldoValor(Request $request){
		$res = $this->getSaldo($request);
		return $res->saldo;
	}
	
	public function saldo(Request $request){
		  
		 $usu_id = Auth::id(); 
		  
		//Valida si el usuario esta logueado
		$userController = new \App\Http\Controllers\UserController();	
		if($userController->loginCheck() == false){
			return redirect('/logout');
		}  
		  
		$par = Parametros::where('ID','=','WEB_SPS_DECIDIR_URL')->first();
		$url = $par['VALOR'];
	
		$par2 = Parametros::where('ID','=','WEB_SPS_DECIDIR_NRO_COMERCIO')->first();
		$nroComercio = $par2['VALOR'];


		if (isset($usu_id)){
					
			$getSaldo = $this->getSaldo($request);
			
			if( $getSaldo->error != 0 ){
				
				$saldo = 0;
			
			}else{
				$saldo = $getSaldo->saldo;	
				
			}
		
			//Checkout Pedido decidir
			$estadoPedido = EstadosPedidosController::getEstadoPedidoId( 'checkout' ); 
			$pedidos = Pedidos::where('id_estado_pedido', $estadoPedido)->where( 'id_user', Auth::id())->orderBy('created_at', 'DESC')->get();
		
			$mensaje = '';
			$monto = null;
					
			$total = 0;
			
			
			$dataSaldo = SaldoController::mensajeSaldo($pedidos, $saldo);
			
			if ( is_array($dataSaldo) ) { // kb-178 - add if
				$mensaje = $dataSaldo['mensaje'];
				$error = $dataSaldo['error'];
				$total = $dataSaldo['total'];
				$monto = $dataSaldo['monto'];
			} else {
				$mensaje = '';
				$error = 0;
				$total = 0;
				$monto = 0;				
			}

			$saldomat = str_replace('.','',$saldo);
			$saldomat = str_replace(',','.',$saldomat);

			if( $saldomat < $total ){

				$diferencia =  (string)$total - $saldomat ;
			
			}else{
				
				$diferencia = (string)$total;
				
			}
	
	//		echo '$total';
	//		echo $total;
	//		echo '$saldomat';
	//		echo $saldomat;
	//		echo '$diferencia';	
	//		echo $diferencia;
	
			$objCom = new comunesController();
	
			$monto = str_replace('.',',',$monto);
	
			return view('pedido.cargarsaldo', [

							'medios' => MediosDePago::where([  ['proveedor', '=', 'SPS Decidir'], ['activa', '=', '1'] ])->get(),				
							'mensaje' => $mensaje,
							'saldo' => (string)$saldo,
							'monto' => (string)$monto ,
							'total' => (string)$total,
							'diferencia' => (string)$diferencia ,
							'modal' => $objCom->getModals()
			]);
		
		} else 	{

			return redirect('/login');
		
		}		
	}
	
	
	public function saldoFormVieja(Request $request){
		//dd($request->all());
		//Valida si el usuario esta logueado
		$userController = new \App\Http\Controllers\UserController();	
		if($userController->loginCheck() == false){
			return redirect('/logout');
		}
		
		$usu_id = Auth::id(); 
		
		if (isset($usu_id)){		
				
				//Checkout Pedido decidir
				
				$estadoPedido = EstadosPedidosController::getEstadoPedidoId( 'review' ); 
				$estadoPedidoCheckout = EstadosPedidosController::getEstadoPedidoId( 'checkout' );
				$estadoPedidoSaldo = EstadosPedidosController::getEstadoPedidoId( 'payment_saldo' ); 
				$estadoPedidoSaldoRechazado = EstadosPedidosController::getEstadoPedidoId( 'rejected' ); 
				

				
				
				
				$pedidos = Pedidos::whereIn('id_estado_pedido',[ $estadoPedido, $estadoPedidoSaldo])->where( 'id_user', Auth::id())->orderBy('id', 'DESC')->limit(1)->get();
					
				$objCom = new comunesController();	
					
				if(isset($pedidos[0])){	
					
					$envios = Envios::where( 'id_user', Auth::user()->id )->where('id_pedido', $pedidos[0]->id )->get(); 	
						

					$saldo = $this->getSaldoValor($request);
					$error = 0;


					
					$monto = str_replace( '.', ',', $pedidos[0]->monto);

					

					$saldo_format = str_replace( '.', '', $saldo);
					
					//$monto =  number_format( (float)$pedidos[0]->monto,  2 ,  "," ,  "" );
					$monto = str_replace( '$','', $monto);
					
					//dd($pedidos[0]->monto, $monto);
					
					$monto_format = str_replace( ',','.', $monto  );
					$saldo_format = str_replace( ',','.', $saldo_format  );
					
					
					if((float)$monto_format <= (float)$saldo_format){
						
						$mensaje = "Podés realizar el pago con el saldo actual.";
						
						//Actualiza Pedido		
						$actPedido = \App\Pedidos::find($pedidos[0]->id);
						$actPedido->id_estado_pedido = $estadoPedidoSaldo;
						$actPedido->save();

							
						//Guardo Historial	
						if(isset($envios))
						foreach($envios as $envio ){
							$newPedido = new PedidosHistorial;	
							$newPedido->id_pedido = $envio->id_pedido;	
							$newPedido->id_user =  Auth::user()->id;		
							$newPedido->id_estado_pedido = $estadoPedidoSaldo;	
							$newPedido->save();
						}
						
						//Actualiza Envios
						//Envios::where( 'id_user', Auth::user()->id)->where( 'id_pedido', $pedidos[0]->id )->update(['id_estado'=> $estadoEnvioPagado]);
						
						
					}else{
						
						$mensaje = "No Puede realizar el pago con el saldo, es insuficiente.";
						$error = 1;
						
						$actPedido = \App\Pedidos::find($pedidos[0]->id);
						$actPedido->id_estado_pedido = $estadoPedidoCheckout;
						$actPedido->save();
						
						
						$envios = Envios::where( 'id_user', Auth::user()->id )->whereIn('id_pedido', [$pedidos[0]->id])->get(); 	
					
						if(isset($envios))
						foreach($envios as $envio ){
							$newPedido = new PedidosHistorial;	
							$newPedido->id_pedido = $envio->id_pedido;	
							$newPedido->id_user =  Auth::user()->id;		
							$newPedido->id_estado_pedido = $estadoPedidoCheckout;	
							$newPedido->save();
						}

					
					}
				}else{
					
					
					$msg = "Hubo un problema al consultar el pedido.";
					$objCom->auditar($request,$usu_id, "created","SaldoController\\saldoForm",'{"user_id":"'.$usu_id.'","error":"ERROR Pedido sin contenido' . $msg . '"}');
					
					return redirect('/mis-envios')->with('warning', 'Se ha producido un error con el pedido, por favor vuelva a intentar en unos minutos.');
				}
				
					
				//$monto =  $pedidos[0]->monto;
				
				return view('saldo.formsaldo', [
					'monto' => $monto,
					'saldo' => $saldo,
					'id_ped' => $pedidos[0]->id,	
					'mensaje' => $mensaje,
					'error'=> $error,
					'modals' => $objCom->getModals()
				  
				]);	
				
		} else 	{

			return redirect('/login');
		
		}		
		
	}

	public function saldoForm(Request $request){
		// dd("saldoForm",$request->all());
		//Valida si el usuario esta logueado
		$userController = new \App\Http\Controllers\UserController();	
		if($userController->loginCheck() == false){
			return redirect('/logout');
		}
		
		$usu_id = Auth::id(); 
		
		if (isset($usu_id)){
			$estadoPedido = EstadosPedidosController::getEstadoPedidoId( 'review' ); 
			$estadoPedidoCheckout = EstadosPedidosController::getEstadoPedidoId( 'checkout' );
			$estadoPedidoSaldo = EstadosPedidosController::getEstadoPedidoId( 'payment_saldo' ); 
			$estadoPedidoSaldoRechazado = EstadosPedidosController::getEstadoPedidoId( 'rejected' ); 
			
			$pedidos = Pedidos::whereIn('id_estado_pedido',[ $estadoPedido, $estadoPedidoSaldo])->where( 'id', $request->id_pedido)->where( 'id_user', Auth::id())->orderBy('id', 'DESC')->limit(1)->get();
				
			$objCom = new comunesController();	
				
			if(isset($pedidos[0])){	
				
				$envios = Envios::where( 'id_user', Auth::user()->id )->where('id_pedido', $pedidos[0]->id )->get(); 	
				
				$saldo = $this->getSaldoValor($request);
				$error = 0;
				
				$monto = str_replace( '.', ',', $pedidos[0]->monto);

				$saldo_format = str_replace( '.', '', $saldo);
				
				$monto = str_replace( '$','', $monto);
				
				$monto_format = str_replace( ',','.', $monto  );
				$saldo_format = str_replace( ',','.', $saldo_format  );
				
				
				if((float)$monto_format <= (float)$saldo_format){
					$mensaje = "Podés realizar el pago con el saldo actual.";
					
					//Actualiza Pedido		
					$actPedido = \App\Pedidos::find($pedidos[0]->id);
					$actPedido->id_estado_pedido = $estadoPedidoSaldo;
					$actPedido->save();

					//Guardo Historial	
					if(isset($envios)){
						foreach($envios as $envio ){
							$newPedido = new PedidosHistorial;	
							$newPedido->id_pedido = $envio->id_pedido;	
							$newPedido->id_user =  Auth::user()->id;		
							$newPedido->id_estado_pedido = $estadoPedidoSaldo;	
							$newPedido->save();
						}	
					}
					
					$req = new Request();
					$payment = new PedidosController();
					if($payment->PedidoSIE($envios)){
						$req->merge([
							'tipoPedido' => 'SIE',
							'_token' => $request->_token,
							 '_method' => 'formulariosaldo',
							 'id_pedido' => $request->id_pedido
						]);
	
						return $payment->paymentSIE($req);
					}else{
						$req->merge([
							'tipoPedido' => 'envio',
							'_token' => $request->_token,
							 '_method' => 'formulariosaldo',
						]);
	
						return $payment->payment($req);
					}
					

				} else {
					$mensaje = "No Puede realizar el pago con el saldo, es insuficiente.";
					$actPedido = \App\Pedidos::find($pedidos[0]->id);
					$actPedido->id_estado_pedido = $estadoPedidoCheckout;
					$actPedido->save();
					
					$envios = Envios::where( 'id_user', Auth::user()->id )->whereIn('id_pedido', [$pedidos[0]->id])->get(); 	
				
					if(isset($envios)){
						foreach($envios as $envio ){
							$newPedido = new PedidosHistorial;	
							$newPedido->id_pedido = $envio->id_pedido;	
							$newPedido->id_user =  Auth::user()->id;		
							$newPedido->id_estado_pedido = $estadoPedidoCheckout;	
							$newPedido->save();
						}
					}

					return redirect('/mis-envios')->with('warning', $mensaje);
				}
			} else {
				$msg = "Hubo un problema al consultar el pedido.";
				$objCom->auditar($request,$usu_id, "created","SaldoController\\saldoForm",'{"user_id":"'.$usu_id.'","error":"ERROR Pedido sin contenido' . $msg . '"}');
				
				return redirect('/mis-envios')->with('warning', 'Se ha producido un error con el pedido, por favor vuelva a intentar en unos minutos.');
			}
		} else {
			return redirect('/login');
		}
	}
	
	public function saldoOficioForm(Request $request)
	{
		$userController = new \App\Http\Controllers\UserController();

		if($userController->loginCheck() == false){
			return redirect('/logout');
		}
		
		$usu_id = Auth::id(); 
		
		if (isset($usu_id)) {		
			$estadoPedido = EstadosPedidosController::getEstadoPedidoId( 'review' ); 
			$estadoPedidoCheckout = EstadosPedidosController::getEstadoPedidoId( 'checkout' );
			$estadoPedidoSaldo = EstadosPedidosController::getEstadoPedidoId( 'payment_saldo' ); 
			$estadoPedidoSaldoRechazado = EstadosPedidosController::getEstadoPedidoId( 'rejected' ); 
				
			$pedidos = Pedidos::whereIn('id_estado_pedido',[ $estadoPedido, $estadoPedidoSaldo])->where( 'id_user', Auth::id())->orderBy('id', 'DESC')->limit(1)->get();
					
			$objCom = new comunesController();	
					
			if(isset($pedidos[0])) {
					$envios = Envios::where( 'id_user', Auth::user()->id )->where('id_pedido', $pedidos[0]->id )->get();

					$saldo = $this->getSaldoValor($request);
					$error = 0;
					
					$monto = str_replace( '.', ',', $pedidos[0]->monto);

					$saldo_format = str_replace( '.', '', $saldo);
					
					$monto =  number_format( (float)$pedidos[0]->monto,  2 ,  "," ,  "" );

					$monto_format = str_replace( ',','.', $monto  );
					$saldo_format = str_replace( ',','.', $saldo_format  );
					
					if((float)$monto_format <= (float)$saldo_format){
						$mensaje = "Podés realizar el pago con el saldo actual.";
						
						//Actualiza Pedido		
						$actPedido = \App\Pedidos::find($pedidos[0]->id);
						$actPedido->id_estado_pedido = $estadoPedidoSaldo;
						$actPedido->save();

							
						//Guardo Historial	
						if(isset($envios)){
							foreach($envios as $envio ){
								$newPedido = new PedidosHistorial;	
								$newPedido->id_pedido = $envio->id_pedido;	
								$newPedido->id_user =  Auth::user()->id;		
								$newPedido->id_estado_pedido = $estadoPedidoSaldo;	
								$newPedido->save();
							}
						}

						$req = new Request();
					
						$req->merge([
							'tipoPedido' => 'oficio',
							'_token' => $request->_token,
						 	'_method' => 'formulariosaldo',
						]);

						$payment = new PedidosController();
						return $payment->payment($req);


					} else {
						$mensaje = "No Puede realizar el pago con el saldo, es insuficiente.";
						$error = 1;
						
						$actPedido = \App\Pedidos::find($pedidos[0]->id);
						$actPedido->id_estado_pedido = $estadoPedidoCheckout;
						$actPedido->save();
						
						
						$envios = Envios::where( 'id_user', Auth::user()->id )->whereIn('id_pedido', [$pedidos[0]->id])->get(); 	
					
						if(isset($envios))
						foreach($envios as $envio ){
							$newPedido = new PedidosHistorial;	
							$newPedido->id_pedido = $envio->id_pedido;	
							$newPedido->id_user =  Auth::user()->id;		
							$newPedido->id_estado_pedido = $estadoPedidoCheckout;	
							$newPedido->save();
						}

					
					}
				}else{
					
					
					$msg = "Hubo un problema al consultar el pedido.";
					$objCom->auditar($request,$usu_id, "created","SaldoController\\saldoForm",'{"user_id":"'.$usu_id.'","error":"ERROR Pedido sin contenido' . $msg . '"}');
					
					return redirect('/oficiosjudiciales')->with('warning', 'Se ha producido un error con el pedido, por favor vuelva a intentar en unos minutos.');
				}
				
					
				//$monto =  $pedidos[0]->monto;
				
				return view('saldo.formsaldoficio', [
					'monto' => $monto,
					'saldo' => $saldo,
					'id_ped' => $pedidos[0]->id,	
					'mensaje' => $mensaje,
					'error'=> $error,
					'modals' => $objCom->getModals()
				  
				]);	
				
		} else 	{

			return redirect('/login');
		
		}		
		
	}

	public function saldoOficioFormVieja(Request $request){
		
		//Valida si el usuario esta logueado
		$userController = new \App\Http\Controllers\UserController();	
		if($userController->loginCheck() == false){
			return redirect('/logout');
		}
		
		$usu_id = Auth::id(); 
		
		if (isset($usu_id)){		
				
				//Checkout Pedido decidir
				
				$estadoPedido = EstadosPedidosController::getEstadoPedidoId( 'review' ); 
				$estadoPedidoCheckout = EstadosPedidosController::getEstadoPedidoId( 'checkout' );
				$estadoPedidoSaldo = EstadosPedidosController::getEstadoPedidoId( 'payment_saldo' ); 
				$estadoPedidoSaldoRechazado = EstadosPedidosController::getEstadoPedidoId( 'rejected' ); 
				

				
				
				
				$pedidos = Pedidos::whereIn('id_estado_pedido',[ $estadoPedido, $estadoPedidoSaldo])->where( 'id_user', Auth::id())->orderBy('id', 'DESC')->limit(1)->get();
					
				$objCom = new comunesController();	
					
				if(isset($pedidos[0])){	
					
					$envios = Envios::where( 'id_user', Auth::user()->id )->where('id_pedido', $pedidos[0]->id )->get(); 	
						

					$saldo = $this->getSaldoValor($request);
					$error = 0;
					
					$monto = str_replace( '.', ',', $pedidos[0]->monto);

					$saldo_format = str_replace( '.', '', $saldo);
					
					$monto =  number_format( (float)$pedidos[0]->monto,  2 ,  "," ,  "" );
				
					
					$monto_format = str_replace( ',','.', $monto  );
					$saldo_format = str_replace( ',','.', $saldo_format  );
					
					
					if((float)$monto_format <= (float)$saldo_format){
						
						$mensaje = "Podés realizar el pago con el saldo actual.";
						
						//Actualiza Pedido		
						$actPedido = \App\Pedidos::find($pedidos[0]->id);
						$actPedido->id_estado_pedido = $estadoPedidoSaldo;
						$actPedido->save();

							
						//Guardo Historial	
						if(isset($envios))
						foreach($envios as $envio ){
							$newPedido = new PedidosHistorial;	
							$newPedido->id_pedido = $envio->id_pedido;	
							$newPedido->id_user =  Auth::user()->id;		
							$newPedido->id_estado_pedido = $estadoPedidoSaldo;	
							$newPedido->save();
						}
						
						//Actualiza Envios
						//Envios::where( 'id_user', Auth::user()->id)->where( 'id_pedido', $pedidos[0]->id )->update(['id_estado'=> $estadoEnvioPagado]);
						
						
					}else{
						
						$mensaje = "No Puede realizar el pago con el saldo, es insuficiente.";
						$error = 1;
						
						$actPedido = \App\Pedidos::find($pedidos[0]->id);
						$actPedido->id_estado_pedido = $estadoPedidoCheckout;
						$actPedido->save();
						
						
						$envios = Envios::where( 'id_user', Auth::user()->id )->whereIn('id_pedido', [$pedidos[0]->id])->get(); 	
					
						if(isset($envios))
						foreach($envios as $envio ){
							$newPedido = new PedidosHistorial;	
							$newPedido->id_pedido = $envio->id_pedido;	
							$newPedido->id_user =  Auth::user()->id;		
							$newPedido->id_estado_pedido = $estadoPedidoCheckout;	
							$newPedido->save();
						}

					
					}
				}else{
					
					
					$msg = "Hubo un problema al consultar el pedido.";
					$objCom->auditar($request,$usu_id, "created","SaldoController\\saldoForm",'{"user_id":"'.$usu_id.'","error":"ERROR Pedido sin contenido' . $msg . '"}');
					
					return redirect('/oficiosjudiciales')->with('warning', 'Se ha producido un error con el pedido, por favor vuelva a intentar en unos minutos.');
				}
				
					
				//$monto =  $pedidos[0]->monto;
				
				return view('saldo.formsaldoficio', [
					'monto' => $monto,
					'saldo' => $saldo,
					'id_ped' => $pedidos[0]->id,	
					'mensaje' => $mensaje,
					'error'=> $error,
					'modals' => $objCom->getModals()
				  
				]);	
				
		} else 	{

			return redirect('/login');
		
		}		
		
	}
	public function saldoTelegramaForm(Request $request)
	{
		//Valida si el usuario esta logueado
		$userController = new \App\Http\Controllers\UserController();	
		if($userController->loginCheck() == false){
			return redirect('/logout');
		}
		
		$usu_id = Auth::id();


		
		if (isset($usu_id)){		
				
				//Checkout Pedido decidir
				
				$estadoPedido = EstadosPedidosController::getEstadoPedidoId( 'review' ); 
				$estadoPedidoCheckout = EstadosPedidosController::getEstadoPedidoId( 'checkout' );
				$estadoPedidoSaldo = EstadosPedidosController::getEstadoPedidoId( 'payment_saldo' ); 
				$estadoPedidoSaldoRechazado = EstadosPedidosController::getEstadoPedidoId( 'rejected' ); 
				

				
				
				
				$pedidos = Pedidos::whereIn('id_estado_pedido',[ $estadoPedido, $estadoPedidoSaldo])->where( 'id_user', Auth::id())->orderBy('id', 'DESC')->limit(1)->get();
					
				$objCom = new comunesController();	
					
				if(isset($pedidos[0])){	
					
					$envios = Envios::where( 'id_user', Auth::user()->id )->where('id_pedido', $pedidos[0]->id )->get(); 	
						

					$saldo = $this->getSaldoValor($request);
					$error = 0;
					
					$monto = str_replace( '.', ',', $pedidos[0]->monto);

					$saldo_format = str_replace( '.', '', $saldo);
					
					$monto =  number_format( (float)$pedidos[0]->monto,  2 ,  "," ,  "" );
				
					
					$monto_format = str_replace( ',','.', $monto  );
					$saldo_format = str_replace( ',','.', $saldo_format  );
					
					
					if((float)$monto_format <= (float)$saldo_format){
						
						$mensaje = "Podés realizar el pago con el saldo actual.";
						
						//Actualiza Pedido		
						$actPedido = \App\Pedidos::find($pedidos[0]->id);
						$actPedido->id_estado_pedido = $estadoPedidoSaldo;
						$actPedido->save();

							
						//Guardo Historial	
						if(isset($envios))
						foreach($envios as $envio ){
							$newPedido = new PedidosHistorial;	
							$newPedido->id_pedido = $envio->id_pedido;	
							$newPedido->id_user =  Auth::user()->id;		
							$newPedido->id_estado_pedido = $estadoPedidoSaldo;	
							$newPedido->save();
						}
						
						//Actualiza Envios
						//Envios::where( 'id_user', Auth::user()->id)->where( 'id_pedido', $pedidos[0]->id )->update(['id_estado'=> $estadoEnvioPagado]);
						
						
					}else{
						
						$mensaje = "No Puede realizar el pago con el saldo, es insuficiente.";
						$error = 1;
						
						$actPedido = \App\Pedidos::find($pedidos[0]->id);
						$actPedido->id_estado_pedido = $estadoPedidoCheckout;
						$actPedido->save();
						
						
						$envios = Envios::where( 'id_user', Auth::user()->id )->whereIn('id_pedido', [$pedidos[0]->id])->get(); 	
					
						if(isset($envios))
						foreach($envios as $envio ){
							$newPedido = new PedidosHistorial;	
							$newPedido->id_pedido = $envio->id_pedido;	
							$newPedido->id_user =  Auth::user()->id;		
							$newPedido->id_estado_pedido = $estadoPedidoCheckout;	
							$newPedido->save();
						}

					
					}
				}else{
					
					
					$msg = "Hubo un problema al consultar el pedido.";
					$objCom->auditar($request,$usu_id, "created","SaldoController\\saldoForm",'{"user_id":"'.$usu_id.'","error":"ERROR Pedido sin contenido' . $msg . '"}');
					
					return redirect('/telegramas')->with('warning', 'Se ha producido un error con el pedido, por favor vuelva a intentar en unos minutos.');
				}
				
					
				//$monto =  $pedidos[0]->monto;
				
				return view('saldo.formsaldtelegrama', [
					'monto' => $monto,
					'saldo' => $saldo,
					'id_ped' => $pedidos[0]->id,	
					'mensaje' => $mensaje,
					'error'=> $error,
					'modals' => $objCom->getModals()
				  
				]);	
				
		} else 	{

			return redirect('/login');
		
		}		
		
	}
	public function actualizarSaldo($datos){
		
		//Obtengo URL de saldos
		$consultarSaldo = WSController::getWS('actualizarSaldo');
		$url = $consultarSaldo;

		$clienteWS = new WSController();
		
		$json = $clienteWS->clientMetod($url, $datos, "POST");
		
		return json_decode($json, true);
		
	}
	
	public function formmovimientos(Request $request){
		$usu_id = Auth::id();
		 
		//Valida si el usuario esta logueado
		$userController = new \App\Http\Controllers\UserController();

		if ( (!isset($usu_id)) || ($userController->loginCheck() == false) ){
			return redirect('login');
		} else 	{
					$objCom = new comunesController();
					$goback = "dashboard";
					$gobacktxt = "Volver";
					$name = Route::currentRouteName();
					//dd($name);
					if ($name == "FORM") {
						$template = "saldo.formmovimientos";
						$titulo_menu = "user_saldo_movimientos";
						$extradata = array("size"=>"SMALL");
						$resmenu = $objCom->getMenu($usu_id,$titulo_menu);
						
						return view($template, [
							'titulo' => $resmenu["TITULO"],
							'modals' => $objCom->getModals("",$extradata),
							'goback' => $goback,
							'gobacktxt' => $gobacktxt
						]);
					}
					if ($name == "LISTADO") {
							//Obtengo URL de saldos
							$consultarSaldo = WSController::getWS('consultarSaldo');
							$url = $consultarSaldo;

							$clienteWS = new WSController();
							$usuarioPadre = $objCom->devolverPadre();
							if (!isset($usuarioPadre->extradata->nroCliente) || $usuarioPadre->extradata->nroCliente == ""){
								$salida = "<span class='spErrorMsg' >Debe darse de alta como cliente.</span>";
								$salida = '{"error":"1","msg":"'. $salida . '  "}';
							} else 	{
										$nroCliente = $usuarioPadre->extradata->nroCliente;
										$datos = 	[
													//"nroCliente" => "0000550048"
													"nroCliente" => $nroCliente
													,"fechaDesde" => $objCom->treatStrDate($request->fdesde, "DD/MM/AAAA","AAAA-MM-DD")
													,"fechaHasta" => $objCom->treatStrDate($request->fhasta, "DD/MM/AAAA","AAAA-MM-DD") 
													];
													
										if ( (isset($request->maxrecords)) && ($request->maxrecords == "1") ){
											$dias = ParametroController::getParametro('CANTREGISTROMAXMOVSALDOS');
											$fechaDesde = "";
											$fechaHasta = "";
											$ahora=date_create();
											$fdesde=date_create();
											date_sub($fdesde,date_interval_create_from_date_string($dias . " days"));
											$fechaDesde = date_format($fdesde,"Y-m-d");
											$fechaDesde = $objCom->treatStrDate($fechaDesde, "AAAA-MM-DD","AAAA-MM-DD");
											$fechaHasta = date_format($ahora,"Y-m-d");
											$fechaHasta = $objCom->treatStrDate($fechaHasta, "AAAA-MM-DD","AAAA-MM-DD");
											$datos["fechaDesde"] = $fechaDesde;
											$datos["fechaHasta"] = $fechaHasta;
										}
										
										$json = $clienteWS->clientMetod($url, $datos, "POST");
										$saldoJson = json_decode($json, true);										
										$salida = "";
										
										if (!isset($saldoJson["cod"])){
											$salida = "<span class='spErrorMsg' >Hubo un problema al consultar los movimientos, intentelo nuevamente.</span>";
											$salida = '{"error":"1","msg":"'. $salida . '  "}';
											$msg = "Hubo un problema al consultar los movimientos, intentalo nuevamente.";
											// $subj = "Error de WS consultarSaldo/movimientos ";
											// $email = ParametroController::getParametro('MAIL_ERROR');	
											// $email_CC = ParametroController::getParametro('MAIL_ERROR_CC');	
											// $usuario = User::find($usu_id);
											$user = Auth::user();
											//envia mails

											CustomLogger::logError(68, $msg);
											//\Mail::to( $email )->cc($email_CC)->send(new ErrorMail($usuario, $msg, $subj));
											$objCom->auditar($request,$usu_id, "created","SaldoController\\formmovimiento[LISTADO]",'{"user_id":"'.$usu_id.'","error":"ERROR DEL WS consultarSaldo/movimientos"}');
											// dd();


										} else 	{
													$error = $saldoJson["cod"];
													// dd();												
													if ($error == "0"){
														$msg = "OK";
														$res = $saldoJson["entity"];
														$res_movimiento = $res["movimientos"];
														$movimientos = array();
														$ftemp = "";
													// return $res_movimiento;
														
														
													if (COUNT($res_movimiento) > 0){
														$salidajs = "[";
														for ($i=0;$i<COUNT($res_movimiento);$i++){
															$objhash = new \stdClass();
															$ftemp = trim($objCom->treatStrDate($res_movimiento[$i]["fechaEntrada"], "AAAAMMDD", "DD/MM/AAAA"));
															$importe = trim($res_movimiento[$i]["importe"]);
															$tipoMovimiento = trim($res_movimiento[$i]["tipoMovimiento"]);
															$tipoMovimiento = str_replace('"',"",$tipoMovimiento);
															$tipoMovimiento = str_replace("'","",$tipoMovimiento);
															
															$negativo = "-";
															if (strpos($importe,"-") === false) 
															$negativo = "";
															$importe = str_replace('$',"",$importe);
															$importereal = $importe;
															$importereal = str_replace('-',"",$importereal);
															$importereal = str_replace('(',"",$importereal);
															$importereal = str_replace(')',"",$importereal);
															$importereal = str_replace(',',".",$importereal);
															
															$objhash->fechaEntrada = $objCom->treatStrDate($res_movimiento[$i]["fechaEntrada"], "AAAAMMDD", "DD/MM/AAAA");
															$objhash->importe = $importe;
															$objhash->tipoMovimiento = $tipoMovimiento;
															$movimientos[] = $objhash;
															//$salidajs .= " jsondatos.push({";
															$salidajs .= '{"fechaEntradareal":"' . trim($objCom->treatStrDate($ftemp, "DD/MM/AAAA", "AAAA-MM-DD")) . '",';
															$salidajs .= '"fechaEntrada":"' . trim($objCom->treatStr($ftemp)) . '",';
															$salidajs .= '"importereal":' . $negativo . trim($objCom->only09Dot($importereal)) . ',';
															// $salidajs .= '"importe":"' . trim($objCom->treatStr($importe)) . '",';
															$salidajs .= '"importe":"' .$importe.'",';
															//$salidajs .= '"importe":"' .number_format(trim($objCom->treatStr($importe)), 2, ',', '.')  . '",';
															$salidajs .= '"tipoMovimiento":"' . trim($objCom->treatStr($tipoMovimiento)) . '"';
															$salidajs .= "},";
														}

														$salidajs = substr($salidajs,0,strlen($salidajs)-1);
														$salidajs .= "]";

														/////////////////////////////////////////////
														$template = "saldo.tabla_movimientos";
														//$salida = view($template, ['movimientos' => $movimientos, 'jsonmovimientos' => $salidajs]);
														$salida = $salidajs;
													} else 	{
																$salida = "<span class='spInfoMsg' >Usted no posee movimientos para ese rango de fechas</span>";
																$salida = '{"error":"1","msg":"'. $salida . '  "}';
															}
													} else {
															$msg = (isset($saldoJson["msg"]))?$saldoJson["msg"]:"ERROR";
															$msg = str_replace('"',"",$msg);
															$msg = str_replace("'","",$msg);
															$salida = "<span class='spErrorMsg' >" . $msg . "</span>";
															$salida = '{"error":"1","msg":"'. $salida . '  "}';
													}
												}
							
									}
							
						return $salida;
						
					}
		}
	}
	
	
	public function modalSaldo(){
		
		$usu_id = Auth::id(); 
		 
		$par = Parametros::where('ID','=','WEB_SPS_DECIDIR_URL')->first();
		$url = $par['VALOR'];
	
		$par2 = Parametros::where('ID','=','WEB_SPS_DECIDIR_NRO_COMERCIO')->first();
		$nroComercio = $par2['VALOR'];

		if (isset($usu_id)){
					
			$getSaldo = $this->getSaldo(null);
			
			if( $getSaldo->error != 0 ){				
				$saldo = 0;			
			}else{
				$saldo = $getSaldo->saldo;				
			}
		
			//Checkout Pedido decidir
			$estadoPedido = EstadosPedidosController::getEstadoPedidoId( 'checkout' ); 
			$pedidos = Pedidos::where('id_estado_pedido', $estadoPedido)->where( 'id_user', Auth::id())->orderBy('created_at', 'DESC')->get();
		
		
			$dataSaldo = SaldoController::mensajeSaldo($pedidos, $saldo);

			if ( is_array($dataSaldo) ) { // kb-178 - add if
				$mensaje = $dataSaldo['mensaje'];
				$error = $dataSaldo['error'];
				$total = $dataSaldo['total'];
				$monto = $dataSaldo['monto'];				
			} else {
				$mensaje = '';
				$error = 0;
				$total = 0;
				$monto = 0;				
			}
			
			$saldomat = str_replace('.','',$saldo);
			$saldomat = str_replace(',','.',$saldomat);

			if( $saldomat < $total ){
				$diferencia =  (string)$total - $saldomat ;			
			}else{			
				$diferencia = (string)$total;		
			}
	
			// echo '$total';
			// echo $total;
			// echo '$saldomat';
			// echo $saldomat;
			// echo '$diferencia';	
			// echo $diferencia;
			// dd();
		$mercadopago_habilitado_id = ParametroController::getParametro('WEB_MERCADOPAGO_HABILITADO'); 	// add line kb-61
		$mercadopago_habilitado = false; 																// add line kb-61
		if ( Auth::id() == $mercadopago_habilitado_id || $mercadopago_habilitado_id == "0" ) 			// add line kb-61
			$mercadopago_habilitado = true; 															// add line kb-61
	
			$objCom = new comunesController();
	
			return view('saldo.carga_de_saldo', [

							'medios' => MediosDePago::where([  ['proveedor', '=', 'SPS Decidir'], ['activa', '=', '1'] ])->get(),				
							'mensaje' => $mensaje,
							'saldo' => (string)$saldo,
							'monto' => (string)$monto,
							'total' => (string)$total,
							'diferencia' => (string)$diferencia,
							'modal' => $objCom->getModals(),
							'mercadopago_habilitado' => $mercadopago_habilitado // add line kb-61
			]);
		
		} else 	{

			return redirect('/login');
		
		}		
	}

	
	public static function mensajeSaldo($pedidos, $saldo){
		
			$mensaje = '';
			$error = 0;
			$total = 0;
			$monto = 0;
		
			if(isset($pedidos[0])){
					
				if(isset($pedidos[0]->monto)){
							
							$monto = (string)trim($pedidos[0]->monto);						
																										
							$saldo_format = str_replace( '.', '', $saldo);
														
							$total = $monto;
																
							$monto_format = str_replace( ',','.', $monto  );
							$saldo_format = str_replace( ',','.', $saldo_format  );
							
							
							if( (float)$monto_format <= (float)$saldo_format){
				
								// $mensaje = "Podés realizar el envío con el saldo actual en nuestro sistema.";
								$mensaje = "¿Cómo deseás hacer la recarga?";

								
							}else{
								$mensaje = "¿Cómo deseás hacer la recarga?";

								// $mensaje = "Saldo insuficiente, realizá una carga de saldo para poder hacer tus envíos.";
								$error = 1;
							}
				}else{
					// NO esta seteado el monto
					return redirect('/mis-envios')->with('warning', 'Se produjo un error, volvé a intentarlo en unos minutos.');
				}	
				
			}else{		
				//$mensaje = "Cargá tu saldo, aún no poseés envíos";
				$mensaje = "¿Cómo deseás hacer la recarga?";
			}
				
			return array('mensaje' => $mensaje, 'error' => $error, 'total' => $total, 'monto' => $monto);
			
	}
	
}