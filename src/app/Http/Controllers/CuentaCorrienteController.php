<?php

namespace App\Http\Controllers;

use App\comunes;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Mail\PagoRecibidoMail;
use App\Mail\PagoCanceladoMail;
use App\Mail\ErrorMail;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\User;
use Session;

use App\Http\Controllers\WSController;
use App\MediosDePago;
use App\Envios;
use App\PedidosHistorial;
use App\Pedidos;
use App\Parametros;
use App\Imposicion;
use Route;
use App\CustomLogger;

// ************************************************************
// Mas info: http://b1842zacw0129/kanboard/project/6/task/144
// ************************************************************

class CuentaCorrienteController extends Controller
{
	// Estados..
	private $_estado_inicial;
	private $_estado_abandonado;
	private $_estado_pago;
	private $_estado_pago_mercadopago;
	private $_estado_envio_pago;
	private $_estado_envio_pagado;
	private $_estado_envio_preimpo;
	private $_estado_envio_error;
	private $_estado_pedido_aceptado;
	private $_estado_pedido_rechazado;
	private $_estado_pedido_cancelado;
	private $_estado_pedido_facturado;
	private $_estado_pago_cuentacorriente;

	const ID_MEDIO_PAGO = '95';

	private $_user = null;
	private $_mail_error;
	private $_mail_error_cc;
	private $_comunesController;

	public function __construct()
	{
		$this->middleware('auth');

		$this->_comunesController = new comunesController();

		//$this->______auditarMercadoPago( "__construct" );

		$this->_estado_inicial = EstadosPedidosController::getEstadoPedidoId('checkout');
		$this->_estado_abandonado = EstadosPedidosController::getEstadoPedidoId('abandoned');
		$this->_estado_pago = EstadosPedidosController::getEstadoPedidoId('payment_saldo');
		$this->_estado_pago_mercadopago = EstadosPedidosController::getEstadoPedidoId('payment_mercadopago');
		$this->_estado_envio_pago = EstadosEnviosController::getEstadoEnvioId('payment');
		$this->_estado_envio_pagado = EstadosEnviosController::getEstadoEnvioId('paid_out');
		$this->_estado_envio_preimpo = EstadosEnviosController::getEstadoEnvioId('preimpo');
		$this->_estado_envio_error = EstadosEnviosController::getEstadoEnvioId('error');
		$this->_estado_pedido_aceptado = EstadosPedidosController::getEstadoPedidoId('accepted');
		$this->_estado_pedido_rechazado = EstadosPedidosController::getEstadoPedidoId('rejected');
		$this->_estado_pedido_cancelado = EstadosPedidosController::getEstadoPedidoId('cancel');
		$this->_estado_pedido_facturado = EstadosPedidosController::getEstadoPedidoId('invoiced');
		$this->_estado_pago_cuentacorriente = EstadosPedidosController::getEstadoPedidoId('payment_cuentacorriente');

		$this->_mail_error = ParametroController::getParametro('MAIL_ERROR');
		$this->_mail_error_cc = ParametroController::getParametro('MAIL_ERROR_CC');
		$this->_mail_error = "spilat@correoargentino.com.ar";
		$this->_mail_error_cc = "zextasainz@correoargentino.com.ar";
	}
	// end fn - __construct

	public function load($user = null)
	{
		// Se usa en app\Http\Controllers\Auth\LoginController.php

		$this->_user = ($user == null) ? $this->_user : $user;

		// kb-156 - star.. ---------------------------------------------------------------------
		// - fix: Para nuevos usuarios al no tener datos adicionales tampoco tiene nro cliente,
		// - así evitamos enviar el email para cada uno de estos usuarios, ya q no es necesario.
		$not_exist_cliente = ($this->_user->nrocliente == null ? true : false);
		$not_exist_cliente = ($this->_user->nrocliente == "" ? true : $not_exist_cliente);
		if ($not_exist_cliente)
			return false;
		// kb-156 - end. -----------------------------------------------------------------------

		$ws_saldo = $this->consultarSaldo($this->_user->nrocliente);
		//CustomLogger::logError(600, "Llama a consultarSaldo desde load");
		//$view_info_msg = "Hubo un problema al intentar procesar tu acceso, intentalo nuevamente.Si el problema persiste contactenos.";
		$subj = "Error de WS consultarSaldo";

		$this->clearSession();

		if ($ws_saldo->error) {
			//Session::put('view_info_msg', $view_info_msg);
			$this->enviarEmailError("Error del WS retorno COD no seteado.", $subj, $this->_user);
			return false;
		}

		if ($ws_saldo->isOK == false) {
			//Session::put('view_info_msg', $view_info_msg);			
			$this->enviarEmailError($ws_saldo->msg, $subj, $this->_user);
			return false;
		}

		//dd('clear');

		Session::put('usuario_cuentacorriente_bloqueada', ($ws_saldo->flag_bloqueo == "SI"));
		Session::put('usuario_cuentacorriente_tiene', ($ws_saldo->flag_cta_cte == "SI"));
		Session::put('usuario_cuentacorriente_credito', ($ws_saldo->flag_credito == "SI"));
		Session::put('usuario_cuentacorriente_importeDescubierto', $ws_saldo->imp_descubierto);
		Session::put('usuario_cuentacorriente_obs1', $ws_saldo->obs1);
		Session::put('usuario_cuentacorriente_obs2', $ws_saldo->obs2);
		Session::save();

		return true;
	}
	// end fn - load

	public function validar($user)
	{
		$this->_user = $user;
		//if ( $user->id == "1087" ) 
		//return false;
		return true;
	}
	// end fn - validar

	private function getFormatSaldo($res)
	{
		$importe_descubierto = (isset($res["importeDescubierto"])) ? $res["importeDescubierto"] : "";
		$importe_descubierto = (float) $importe_descubierto;
		$importe_descubierto = (is_numeric($importe_descubierto)) ? number_format($importe_descubierto, 2, ",", ".") : "";
		return $importe_descubierto;
	}
	// end fn - getFormatSaldo

	public function consultarSaldo($nroCliente)
	{
		$return = new \stdclass();
		$return->error = false;
		$consultarSaldo = WSController::getWS('consultarSaldo');
		$url = $consultarSaldo;
		$clienteWS = new WSController();
		$datos = ["nroCliente" => $nroCliente]; // "0000550139", "0000550137"
		$json = $clienteWS->clientMetod($url, $datos, "POST");
		$saldoJson = json_decode($json, true);
		$return->opcion = "";
		$id_user = Auth::id();
		$orig_user = User::find($id_user);

		//CustomLogger::logError(600, "Consulta saldo POST desde acá");
// dd($saldoJson);
		if (!isset($saldoJson["cod"])) { // 1º prueba entra aca..
			$return->error = true;
			$return->cod = "1";
			$return->msg = "Hubo un problema<br/>al consultar el saldo,<br/>intentalo nuevamente.";
		} else { // 2º, 3º y 4º prueba..
			if (isset($saldoJson["entity"])) {
				$res = $saldoJson["entity"];

				$return->msg = "cod: " . $saldoJson["cod"] . " - " . ((isset($saldoJson["msg"])) ? $saldoJson["msg"] : "ERROR");
				$return->cod = $saldoJson["cod"];
				$return->isOK = ($return->cod == "0");
				$return->imp_descubierto = trim($res["importeDescubierto"]);
				$return->flag_cta_cte = trim($res["flagCtaCte"]);
				// if($orig_user->Franquicia===0){
				// 	$return->flag_cta_cte 	 = "SI";
				// }

				$return->flag_credito = trim($res["flagCredito"]);
				$return->flag_bloqueo = trim($res["flagBloqueo"]);

				$return->obs1 = trim($res["obs1"]);
				$return->obs2 = trim($res["obs2"]);
				$return->saldo = $this->getFormatSaldo($res);
			} else {
				$return->isOK = false;
				$return->msg = "Error del WS retorno COD " . $saldoJson["cod"] . ", pero no esta seteado entity.";
			}
		}
		return $return;
	}
	// end fn - consultarSaldo

	private function enviarEmailError($msg, $subj, $usuario)
	{
		CustomLogger::logError(18, $msg);
		//\Mail::to( $this->_mail_error )->cc($this->_mail_error_cc)->send(new ErrorMail($usuario, $msg, $subj));
	}
	// end fn - enviarEmailError

	private function registrarError($req, $usu_id)
	{
		$error = "1";
		$msg = "Hubo un problema al consultar el saldo, intentalo nuevamente.";
		$subj = "Error de WS consultarSaldo";
		$usuario = User::find($usu_id);
		$this->enviarEmailError($msg, $subj, $usuario);
		$this->_comunesController->auditar($req, $usu_id, "created", "CuentaCorrienteController\\getSaldo", '{"user_id":"' . $usu_id . '","error":"ERROR DEL WS RETORNO COD NO SETEADO"}');
	}
	// end fn - registrarError

	public function getSaldoAjax(Request $request)
	{
		$res = $this->getSaldo($request);
		echo '{"error":"' . $res->error . '","saldo":"' . $res->saldo . '","msg":"' . $res->msg . '"}';
	}
	// end fn - getSaldo

	public function getSaldo($req)
	{
		$usu_id = Auth::id();
		$hash = new \stdClass();
		$hash->saldo = "";
		if (!isset($usu_id)) {
			$hash->error = "2";
			$hash->msg = "Error, ingrese nuevamente al sistema.";
			$this->_comunesController->auditar($req, $usu_id, "created", "CuentaCorrienteController\\getSaldo", '{"user_id":"' . $usu_id . '","error":"ERROR DEL WS COD 2"}');
		} else {
			$usuarioPadre = $this->_comunesController->devolverPadre();
			$nroCliente = $usuarioPadre->extradata->nroCliente;
			$nroCliente_OK = ((isset($nroCliente)) && ($nroCliente != ""));

			if ($nroCliente_OK) {

				$response_ws = $this->consultarSaldo($nroCliente);
				//CustomLogger::logError(600, "Llama a consultarSaldo desde getSaldo");

				if ($response_ws->error) { // 1º prueba..
					$this->registrarError($req, $usu_id);
				} else {
					if ($response_ws->isOK) { // 4º prueba..
						$hash->saldo = $response_ws->saldo; // . ($response_ws->flag_credito == "SI" ? "[CRED" : "[SIN-CRED" ) . ($response_ws->flag_bloqueo == "SI" && $response_ws->flag_credito == "SI" ? "," : "," ) . ($response_ws->flag_bloqueo == "SI" ? "BLOQ]" : "NO-BLOQ]" );
						$response_ws->msg = "OK";
					} else { // 2º y 3º prueba..
						$this->_comunesController->auditar($req, $usu_id, "created", "CuentaCorrienteController\\getSaldo", '{"user_id":"' . $usu_id . '","error":"ERROR DEL WS RETORNO COD 1 ' . $response_ws->msg . '"}');
					}
				}
				$hash->error = $response_ws->cod; // 1º 1, 2º 1, 3º 1 y 4º 0
				$hash->msg = $response_ws->msg; // 1º Hubo un problema..., 2º ERROR, 3º ¡Error! y 4º OK
			} else {
				$hash->error = "0";
				$hash->msg = "";
				$hash->saldo = "0";
			}
		}

		return $hash;

	}
	// end fn - getSaldo

	private function importeTotalMayorA($imp_descubierto)
	{
		$importeTotal = (float) session('importe_total_envios');
		//$importeTotal = (is_numeric($importeTotal)) ? number_format($importeTotal,2,",",".") : "";														
		$imp_descubierto = (float) $imp_descubierto;
		//$imp_descubierto = (is_numeric($imp_descubierto)) ? number_format($imp_descubierto,2,",",".") : "";		
		return $importeTotal > $imp_descubierto;
	}
	// end fn - importeTotalMenorA

	private function condicionesPago($response_ws)
	{
		$res = new \stdclass();
		$res->error = false;
		$res->msg = "";
		$res->code = "";
		if ($response_ws->flag_cta_cte == "SI") {

			if ($response_ws->flag_bloqueo == "SI") {
				$res->error = true;
				$res->msg = "Estimado cliente, su cuenta se encuentra momentáneamente interrumpida. Le pedimos por favor regularizar su deuda para poder seguir operando desde MiCorreo o bien comunicarse con nosotros. Muchas gracias.";
				$res->code = "COD-BLOQ";
			} else {
				if ($response_ws->flag_credito == "NO" && $this->importeTotalMayorA($response_ws->imp_descubierto)) {
					$res->error = true;
					$res->msg = "Importe total no puede ser superior a su importe disponible de descubierto. Por favor seleccione otro medio de pago.";
					$res->code = "COD-IMPMAY";
				}
			}
		} else {
			$res->error = true;
			$res->msg = "Cuenta corriente desactivada.";
			$res->code = "COD-CTADIS";
		}

		return $res;
	}
	// end fn - condicionesPago

	public function validarPago($request)
	{
		$usuarioPadre = $this->_comunesController->devolverPadre();
		$nroCliente = $usuarioPadre->extradata->nroCliente;
		$nroCliente_OK = ((isset($nroCliente)) && ($nroCliente != ""));
		$errorText = "Ocurrio un error, intente nuevamente. Si el problema persiste contactenos.";
		$res = new \stdclass();
		$res->error = false;
		$res->msg = "";
		$res->code = "";

		if ($nroCliente_OK) {

			$response_ws = $this->consultarSaldo($nroCliente);
			//CustomLogger::logError(600, "Llama a consultarSaldo desde validarPago");

			if ($response_ws->error) {
				$this->registrarError($request, Auth::id());
				$res->error = true;
				$res->msg = $errorText;
				$res->code = "COD-ERR";
			} else {
				if ($response_ws->isOK) {
					$res = $this->condicionesPago($response_ws);
				} else {
					$this->_comunesController->auditar($request, Auth::id(), "created", "CuentaCorrienteController\\pago", '{"user_id":"' . Auth::id() . '","error":"ERROR DEL WS RETORNO COD DISTINTO DE 0 ' . $response_ws->msg . '"}');
					$res->error = true;
					$res->msg = $errorText;
					$res->code = "COD-ERR";
				}
			}
		} else {
			$res->error = true;
			$res->msg = $errorText;
			$res->code = "COD-ERR";
		}
		return $res;
	}
	// end fn - validarPago

	public function pago(Request $request)
	{

		// Cuando pulsa el boton pagar.

		if (Auth::user()->id) {

			$validaPago = $this->validarPago($request);
			if ($validaPago->error) {
				return ["error" => true, "msg" => $validaPago->msg, "code" => $validaPago->code];
			}

			$usuarioPadre = $this->_comunesController->devolverDomicilioPadre();
			$extradata = $usuarioPadre->extradata;
			$id_tipo_pago = 4;
			$idPedidosInicial = array();

			if ((new \App\Http\Controllers\UserController())->loginCheck() == false) {
				return ["error" => true, "msg" => "", "code" => "COD-OUT"]; // redirect('/logout')
			}

			$pedidosInicial = Pedidos::whereIn('id_estado_pedido', [$this->_estado_inicial, $this->_estado_pago_cuentacorriente])->where('id_user', Auth::id())->orderBy('id', 'DESC')->limit(1)->get();
			foreach ($pedidosInicial as $pedido) {
				$idPedidosInicial[] = $pedido->id;
			}

			$envios = Envios::where('id_estado', $this->_estado_envio_pago)->where('id_user', Auth::id())->whereIn('id_pedido', $idPedidosInicial)->get();

			if (count($envios) > 0) {
				// Actualizo el estado del pedido // ver transaccion
				foreach ($envios as $envio) {
					$actPedido = \App\Pedidos::find($envio->id_pedido);
					if ($actPedido->id_estado_pedido == $this->_estado_inicial) {
						$actPedido->id_estado_pedido = $this->_estado_pago_cuentacorriente;
						$actPedido->id_tipo_pago = $id_tipo_pago;
					}
					$idPedido = $actPedido->save();
					// Historial Pedido
					$newPedido = new PedidosHistorial;
					$newPedido->id_pedido = $envio->id_pedido;
					$newPedido->id_user = Auth::user()->id;
					$newPedido->id_estado_pedido = $this->_estado_pago_cuentacorriente;
					$newPedido->save();
				}
			}

			Pedidos::where('id_user', Auth::user()->id)->where('id_estado_pedido', $this->_estado_inicial)->update(['id_tipo_pago' => $id_tipo_pago]);

			$pedido = Pedidos::where('id_user', Auth::user()->id)->where(['id_estado_pedido' => $this->_estado_pago_cuentacorriente])->orderby('id', 'desc')->limit(1)->get();

			if (!isset($pedido[0])) {
				return ["error" => true, "msg" => "", "code" => "COD-ENV"];
			} // redirect('/envio');

			return $this->paymentCallback();

		} else {
			return ["error" => true, "msg" => "", "code" => "COD-LOG"]; // redirect('/login');
		}
	}
	// end fn - paymentFormularioPago

	public function paymentCallback()
	{
		if (!isset(Auth::user()->id)) {
			return ["error" => true, "msg" => "", "code" => "COD-EXP"]; // redirect('/sesion-expirada'); 
		}
		set_time_limit(0);
		$monto = 0;
		$usuarioPadre = $this->_comunesController->devolverPadre();
		$idCliente = $usuarioPadre->extradata->nroCliente;
		$in_id_estado_pedido = [$this->_estado_pago_cuentacorriente, $this->_estado_pago];
		$update_pedido_medio_pago = ['id_medios_de_pagos' => self::ID_MEDIO_PAGO];
		$user_id = Auth::user()->id;
		$id_pedido = "0";

		Pedidos::where('id_user', $user_id)->whereIn('id_estado_pedido', $in_id_estado_pedido)->orderBy('id', 'DESC')->limit(1)->update($update_pedido_medio_pago);

		$pedidosCheckout = Pedidos::where('id_user', $user_id)->whereIn('id_estado_pedido', $in_id_estado_pedido)->orderBy('id', 'DESC')->limit(1)->get();
		$pedido = $this->getDataPedido($pedidosCheckout);

		if ($pedido->isOk == false) {
			return ["error" => true, "msg" => $pedido->msg, "code" => "COD-REI"];
		}

		$id_pedido = $pedido->id;
		$monto = $pedido->monto;
		$numero_oferta = $pedido->numero_oferta;

		$dataInsert = $this->insertCuentaCorriente($numero_oferta, $id_pedido);

		$update_pedido = ['id_estado_pedido' => $this->_estado_pedido_aceptado, 'id_medios_de_pagos' => self::ID_MEDIO_PAGO];
		Pedidos::where('id_user', $user_id)->where('id', $id_pedido)->whereIn('id_estado_pedido', $in_id_estado_pedido)->update($update_pedido);

		$update_envio = ['id_estado' => $this->_estado_envio_pagado];
		Envios::where('id_user', $user_id)->where('id_pedido', $id_pedido)->update($update_envio);

		// $insert_pedHist = ['id_pedido' => $id_pedido,'id_user' => $user_id,'id_estado_pedido' => $this->_estado_pedido_aceptado ];
		// DB::table('pedidos_historial')->insertGetId( $insert_pedHist );

		return ["error" => false, "msg" => "", "code" => "COD-OK"];

	}
	// end fn - paymentCallback.

	public function getDataPedido($pedidosCheckout)
	{
		$data = new \stdclass();
		$data->msg = "";

		if (isset($pedidosCheckout[0])) {
			$data->id = $pedidosCheckout[0]->id;
			$data->monto = (float) trim($pedidosCheckout[0]->monto);
			$data->numero_oferta = $pedidosCheckout[0]->numero_oferta;
			$data->isOk = true;
		} else {
			$this->errorCtaCte("", "pedido", "ejecucionDePago");
			$data->msg = 'No se pudo procesar la operación (#2). Reintenta, si el problema persiste contactanos.';
			$data->isOk = false;
			return $data;
		}

		return $data;
	}
	// end fn - getDataPedido.

	public function errorCtaCte($request, $comp = '', $metodo = '', $msg = '')
	{
		$msg = ($msg == '') ? 'Cuenta Corriente - ejecucionDePago - Error al obtener ' . $comp : $msg;
		$subj = "Error al obtener " . $comp;

		CustomLogger::logError(19, $msg);
		//\Mail::to( $this->_mail_error )->cc( $this->_mail_error_cc )->send(new ErrorMail(Auth::user(), $msg, $subj));							
		$this->_comunesController->auditar($request, Auth::user()->id, "created", "CuentaCorrienteController\\" . $metodo . ' ",{" msg ":"' . $msg . '"}');
	}
	// end fn - errorCtaCte

	public function insertCuentaCorriente($numero_oferta, $pedido_id, $status_mensaje = "")
	{
		$insertParametros = "";
		$insertParametros .= " @p_numero_oferta 		= '" . $numero_oferta . "',";
		$insertParametros .= " @p_pedido_id 			=  " . $pedido_id . ",";
		$insertParametros .= " @p_status_mensaje 		= '" . $status_mensaje . "'";
		$insert = DB::select("exec dbo.WEB_CUENTACORRIENTE_INSERT " . $insertParametros);
		return $insert;
	}
	// end fn - insertCuentaCorriente.

	public function payment(Request $request)
	{
		$exist_envio_pudo = 0; // kb-164 - add line.		
		if (Auth::user()->id) {
			// dd($request->all());
			$estadoPedidoFacturado = EstadosPedidosController::getEstadoPedidoId('invoiced');
			$estadoPedidoNotificado = EstadosPedidosController::getEstadoPedidoId('notified');

			$objCom = new comunesController();
			//$usuarioPadre = $objCom->devolverPadreWS();
			$usuarioPadre = $objCom->devolverDomicilioNewPadre();
			$idCliente = $usuarioPadre->extradata->nroCliente;

			$usu_id = Auth::user()->id;
			$user = Auth::user();
			$pedidos = Pedidos::where('id_user', Auth::id())
				->whereIn('id_estado_pedido', [$this->_estado_pago_cuentacorriente, $this->_estado_pedido_aceptado])
				->orderBy('id', 'DESC')->limit(1)->get();

			if (count($pedidos) > 0) {
				$envios = Envios::whereIn('id_estado', [$this->_estado_envio_pagado])
					->where('id_pedido', $pedidos[0]->id)
					->where('id_user', Auth::user()->id)
					->orderBy('id', 'DESC')->get();
			} else {
				return redirect('/envio')->with('warning', 'Se ha producido un error, no tiene pedidos pendientes de pago.');
			}

			foreach ($envios as $envio) {
				$newPedido = new PedidosHistorial;
				$newPedido->id_pedido = $envio->id_pedido;
				$newPedido->id_user = Auth::user()->id;
				$newPedido->id_estado_pedido = $this->_estado_pedido_aceptado;
				$newPedido->id_envio = $envio->id;
				$newPedido->save();
			}

			$criterio_sucursal = Session::get('criterio_sucursal');
			$criterio_provincia = Session::get('criterio_provincia');
			Session::forget('criterio_sucursal');
			Session::forget('criterio_provincia');


			if (isset($envios[0])) {
				$payment = new PedidosController();
				$req = new Request();

				if ($payment->PedidoSIE($envios)) {
					$req->merge([
						'tipoPedido' => 'SIE',
						'_token' => $request->_token,
						'_method' => 'formulariosaldo',
						'id_pedido' => $pedidos[0]->id //$request->id_pedido
					]);

					return $payment->paymentSIE($req, '02');
				} else {
					$lista = $this->generarPreimposicion($envios);

				}
			} else {
				return redirect('/envio');
			}

			if (isset($lista)) {
				$ws = new WSController();
				$url = WSController::getWS('preimponer');
				$result = $ws->clientMetodPost($url, $lista);
				$resultArray = json_decode($result);
				$tns = array();
				$enviosProcesadosError = array();

				//dd($lista);

				if (isset($resultArray->cod) && ($resultArray->cod == 0)) {

					$id_pedido = 0;
					$enviosFF = [];
					$enviosFF2 = [];

					foreach ($resultArray->entity->listaImposiciones as $imposicion) {

						$envioMod = Envios::find($imposicion->idWeb);

						if ($imposicion->estado == 'ERR' || $imposicion->estado == 'Error') {
							$flag_error = true;
							$envioMod->id_estado = $this->_estado_envio_error;
							$enviosProcesadosError[] = 'idEnvio: ' . $imposicion->idWeb . ' | ' . $imposicion->estado . ' | ' . $imposicion->comentario . ' - ';
						} else {
							$envioMod->id_estado = $this->_estado_envio_preimpo;
						}

						$envioMod->tn = $imposicion->tn;
						$envioMod->estado_repositorio = $imposicion->estado;
						$tns[] = $imposicion->tn;

						if ($envioMod->FullFilment == 1) {
							$enviosFF[] = $envioMod;
						} elseif ($envioMod->FullFilment == 2) {
							$enviosFF2[] = $envioMod;
						}

						$envioMod->save();
						LockerPudoController::isPudoReserve($envioMod); // kb-164 - add						
						$exist_envio_pudo += (substr($envioMod->origen_sucursal, 0, 3) == "999") ? 1 : 0; 	// kb-164 - add
						// Historial Pedido
						$newPedido = new PedidosHistorial;
						$newPedido->id_pedido = $envioMod->id_pedido;
						$newPedido->id_user = Auth::user()->id;
						$newPedido->id_estado_pedido = ($imposicion->estado == 'ERR') ? $this->_estado_pedido_cancelado : $this->_estado_pedido_facturado;
						$newPedido->id_envio = $imposicion->idWeb;
						$newPedido->save();

						$id_pedido = $envioMod->id_pedido;
					}

					// Actualizo estados de Pedidos a pendiente Facturacion	- 					
					if ($id_pedido != 0) {

						if (!isset($enviosProcesadosError[0])) {
							$ws2 = new WSController();
							$fulFillmentController = new FulfillmentController();
							//esto para envios FF
							if (isset($enviosFF[0])) {
								$enviosConReserva = [];
								foreach ($enviosFF as $envioFF) {

									$enviosSKU = DB::select('EXEC dbo.[WEB_ENVIOS_SKU_GET] ?', [$envioFF->id]);

									$response = $fulFillmentController->procesarSolicitud2('R', $usuarioPadre["nrocliente"], $envioFF->tn, $enviosSKU, $envioFF->id);
									$response = json_decode($response->getContent(), true);

									if (isset($response['success']) && $response['success'] == true) {
										$envioActualizado = Envios::find($envioFF->id);
										$enviosConReserva[] = $envioActualizado;
										// CustomLogger::logError(501, 'Envíos con reserva: ' . json_encode(array_map(function($e) {
										// 	return ['id' => $e->id, 'reserva' => $e->reserva];
										// }, $enviosConReserva)));
										continue;
									}

									if ((isset($response['success']) && $response['success'] == false) || isset($response['error'])) {

										CustomLogger::logError(500, 'Error: ' . json_encode($response));
											foreach ($enviosConReserva as $envioCancelar) {
												if (!empty($envioCancelar->reserva)) {
													$envioSap = $fulFillmentController->accionCancelar($idCliente, $envioCancelar->reserva);
													CustomLogger::logError(500, 'Cancelación por error (reserva generada): ' . json_encode($envioSap));
												}
											}

										Envios::where('id_user', Auth::user()->id)->where('id_pedido', $pedidos[0]->id)->update(['tn' => '', 'id_estado' => EstadosEnviosController::getEstadoEnvioId('loaded'), 'nroPosicion' => null, 'id_pedido' => null, 'estado_repositorio' => null, 'reserva'=> null]);
										return redirect('/mis-envios')->with('warning', 'Ocurrio un error al procesar el pedido. ¡No te preocupes! Tenés el monto disponible en el saldo o cuenta corriente y las piezas pendientes para que puedas reintentar la operación.' . $response['message']);
									}
								}
							}

							if (!empty($enviosFF2)) {
								foreach ($enviosFF2 as $envioFF) {
									$enviosSKU = DB::select('EXEC dbo.[WEB_ENVIOS_SKU_GET] ?', [$envioFF->id]);

									//Llamo al Stored Procedure para obtener la fecha de inicio de turno
									$fecha = DB::select('EXEC dbo.[WEB_OBTENER_TURNO_FECHA] ?, ?', [$idCliente, 1]);

									$response = $fulFillmentController->procesarSolicitud2(
										'R',
										$usuarioPadre["nrocliente"],
										null,
										$enviosSKU,
										$envioFF->id,
										$fecha
									);
									$response = json_decode($response->getContent(), true);
									if ((isset($response['success']) && $response['success'] == false) || isset($response['error'])) {
										$mensajeError = $response['message'] ?? ($response['error'] ?? 'Error desconocido');
										Envios::where('id_user', Auth::user()->id)->where('id_pedido', $pedidos[0]->id)->update(['tn' => '', 'id_estado' => EstadosEnviosController::getEstadoEnvioId('loaded'), 'nroPosicion' => null, 'id_pedido' => null, 'estado_repositorio' => null]);
										return redirect('/mis-envios')->with('warning', 'Ocurrio un error al procesar el pedido. ¡No te preocupes! Tenés el monto disponible en el saldo o cuenta corriente y las piezas pendientes para que puedas reintentar la operación.' . $mensajeError);
									}
								}
							}

							Pedidos::where('id_user', Auth::id())->where('id', $id_pedido)->update(['id_estado_pedido' => $estadoPedidoFacturado]);
							$lista2['nroOferta'] = $pedidos[0]->numero_oferta;
							$lista2['nroOrdenPedido'] = $pedidos[0]->id;
							$lista2['nroCliente'] = $idCliente;
							$lista2['tipoVenta'] = "02";
							if ($request->tipoPedido == 'oficio' || $request->tipoPedido == 'telegrama') {
								$lista2['obs1'] = $envios[0]->tn;
							} else {
								$lista2['obs1'] = '';
							}

							$url = WSController::getWS('pedidoFacturacion');
							$result = $ws2->clientMetodPost($url, $lista2);
							$resultArray2 = json_decode($result);

							if ((isset($resultArray2->cod) && $resultArray2->cod == 0) || $result == null) {
								Pedidos::where('id_user', Auth::id())->where('id', $id_pedido)->update(['id_estado_pedido' => $estadoPedidoNotificado]);
							}
						} else {
							$impl = implode(' ', $enviosProcesadosError);
							$msg = 'Error al generar la preimposicion ' . $impl;
							$subj = " Error al generar la preimposicion ";
							$this->errorPreimposicion($msg, $subj, $request, $user, $usu_id);

							Envios::where('id_user', Auth::user()->id)->where('id_pedido', $pedidos[0]->id)->update(['tn' => '', 'id_estado' => EstadosEnviosController::getEstadoEnvioId('loaded'), 'nroPosicion' => null, 'id_pedido' => null]);

							return redirect('/mis-envios')->with('warning', 'No pudimos procesar tu cobro. ¡No te preocupes! Tenés el monto disponible en el saldo o cuenta corriente y las piezas pendientes para que puedas reintentar la operación.');
						}

					}


					$cc = $this->_comunesController->obtenerEmail();
					$msg1 = 'Para el seguimiento de los pedidos utilice los siguientes tracking number:';
					$msg2 = implode('<br/>', $tns);
					\Mail::to($cc)->send(new PagoRecibidoMail(Auth::user(), $msg1, $msg2, $id_pedido[0], null));

					$envios = Envios::whereIn('id_estado', [$this->_estado_envio_preimpo, $this->_estado_envio_error])->where('id_pedido', $id_pedido)->where('id_user', Auth::user()->id)->get();

					if (!isset($envios[0])) {
						$this->errorPreimposicion('Error al generar la preimposicion', " Error al generar la preimposicion", $request, $user, $usu_id);
					}

					foreach ($envios as $envio) {
						$suc_origen = SucursalesController::getProvinciaById($envio->origen_provincia);
						$envio->origen_provincia_nombre = $suc_origen["nombre"];
						$suc_destino = SucursalesController::getProvinciaById($envio->destino_provincia);
						$envio->destino_provincia_nombre = $suc_destino["nombre"];
					}

					$exist_envio_pudo = ($exist_envio_pudo > 0); // kb-164 - add line.
					// imprimir tabla - kb-164 - add exist_envio_pudo.

					////////////////////////////////////////////////////////////////////
					//pude hacer confirmarEnvio
					//dd("llamar a [dbo].[WEB_PICKUP_UPDATE]", $lista['listaImposiciones'][0]['logistica'], $request->all(), $lista);

					// --------------------------------------
					$filtros = "@p_id_user = '" . Auth::user()->id . "'";
					$filtros .= ", @p_numero_oferta = '" . $lista["nroOferta"] . "'";
					$filtros .= ", @p_id_pedido = '" . $lista["nroOrdenPedido"] . "'";

					// ---------------------------------

					$qsql = "exec dbo.[WEB_PICKUP_UPDATE] " . $filtros;
					$result = DB::select($qsql);

					//dd($result);
					////////////////////////////////////////////////////////////////////

					return view('pedido.payment', ['envios' => $envios, 'exist_envio_pudo' => $exist_envio_pudo]);
				} else {
					$this->errorPreimposicion('Error al generar la preimposicion - result vacio ', " Error al generar la preimposicion, cod: lista vacia", $request, $user, $usu_id);
					Envios::where('id_user', Auth::user()->id)->where('id_pedido', $pedidos[0]->id)->update(['tn' => '', 'id_estado' => EstadosEnviosController::getEstadoEnvioId('loaded'), 'nroPosicion' => null, 'id_pedido' => null]);

					return redirect('/mis-envios')->with('warning', 'No pudimos procesar tu cobro. ¡No te preocupes! Tenés el monto disponible en el saldo o cuenta corriente y las piezas pendientes para que puedas reintentar la operación.');
				}
			} else {
				$subj = " Error al generar la preimposicion..";
				$this->errorPreimposicion('Error al generar la preimposicion', $subj, $request, $user, $usu_id);
				return redirect('/envio')->with('warning', 'Se ha producido un error, por favor comuniquese con nosotros.');
			}
			return view('pedido.payment');
		} else {
			return redirect('/');
		}
	}
	// end fn - payment

	private function errorPreimposicion($msg, $subj, $request, $user, $usu_id)
	{
		$param_4 = "CuentaCorrienteController\\payment";
		CustomLogger::logError(20, $msg);
		//\Mail::to( $this->_mail_error )->cc( $this->_mail_error_cc )->send(new ErrorMail($user, $msg, $subj));
		$this->_comunesController->auditar($request, $usu_id, "payment", $param_4, '{"user_id":"' . $usu_id . '"," error": "" ,"msg":"' . $msg . '"}');
	}
	// end fn - errorPreimposicion

	private function generarPreimposicion($envios)
	{
		$usuarioPadre = $this->_comunesController->devolverDomicilioPadre();
		$idCliente = $usuarioPadre->extradata->nroCliente;
		$plantas = SucursalesController::sucursalesplanta(); //SUCURSALES CON INDICE NIS DE IMPO (I) Y ENTREGA (E)

		foreach ($envios as $key => $envio) {
			$tipo = 'D';
			$sucursalDestino = "";
			$destino_localidad = $envio->destino_localidad;
			$cpdestino = $envio->destino_cp;

			if (isset($envio->destino_sucursal) && (trim($envio->destino_sucursal) != '')) {
				if ($envio->tipo_entrega == 'locker') {
					$tipo = 'B';
				}
				if ($envio->tipo_entrega == 'sucursal') {
					$tipo = 'S';
				}
				$sucursalDestino = $plantas[$envio->destino_sucursal . "_E"]->codPlanta;
				$destino_localidad = $plantas[$envio->destino_sucursal . "_E"]->codPlanta;
				$cpdestino = ""; //1.0.3
			}

			if ($key == 0) {
				$pedidoByEnvio = Pedidos::find($envio->id_pedido);
				$lista['nroOferta'] = $pedidoByEnvio->numero_oferta;
				$lista['nroOrdenPedido'] = $pedidoByEnvio->id;
				$lista['nroCliente'] = $idCliente;
				$lista['tipoVenta'] = "02"; // 02 = Cuenta Corriente
			}

			$remitente_localidad = ((isset($envio->origen_localidad)) && (trim($envio->origen_localidad) != "")) ? $envio->origen_localidad : $usuarioPadre->extradata->provincia;
			$celular = ((isset($envio->destino_cod_area_celular)) && (trim($envio->destino_cod_area_celular) != "")) ? $envio->destino_cod_area_celular . "" . $envio->destino_celular : $envio->destino_celular;
			$isDomicilioPickup = (isset($usuarioPadre->extradata->TIPO) && ($usuarioPadre->extradata->TIPO == 2));
			//$logistica 						= $isDomicilioPickup ? 'pickup' : 'drop_off';
			//dd($envio);
			$logistica = $envio->logistica;
			$pickupDias = $envio->fechaProximoPickUp;
			$pickupTurno = 1; //$isDomicilioPickup ? $usuarioPadre->extradata->RANGO_HORARIO : '';
			$tnOrigen = $isDomicilioPickup ? '' : '';
			$valorPublicado = $isDomicilioPickup ? '' : '';
			$finishing1 = $finishing2 = $envio->FullFilment != null ? 'FF' : '';
			$finishing2 = $isDomicilioPickup ? '' : '';
			$finishing3 = $envio->id;
			$cod_area_telefonoRemitente = (isset($usuarioPadre->extradata->COD_AREA_TELEFONO)) ? $usuarioPadre->extradata->COD_AREA_TELEFONO : '';
			$celularRemitente = (isset($usuarioPadre->extradata->CELULAR)) ? $usuarioPadre->extradata->CELULAR : '';
			$observacionesRemitente = (isset($usuarioPadre->extradata->OBSERVACIONES)) ? $usuarioPadre->extradata->OBSERVACIONES : '';
			$alturaRemitente = (isset($usuarioPadre->extradata->ALTURA) && ($usuarioPadre->extradata->ALTURA != "")) ? $usuarioPadre->extradata->ALTURA : '0';
			$remitente_localidad = (isset($usuarioPadre->extradata->LOCALIDAD) && (trim($usuarioPadre->extradata->LOCALIDAD) != "")) ? $usuarioPadre->extradata->LOCALIDAD : $usuarioPadre->extradata->PROVINCIA;

			$lista['listaImposiciones'][] = $this->getImposicion(
				$envio,
				$idCliente,
				$tipo,
				$sucursalDestino,
				$plantas,
				$logistica,
				$pickupDias,
				$pickupTurno,
				$tnOrigen,
				$valorPublicado,
				$finishing1,
				$finishing2,
				$finishing3,
				$destino_localidad,
				$celular,
				$cpdestino,
				$usuarioPadre,
				$alturaRemitente,
				$remitente_localidad,
				$cod_area_telefonoRemitente,
				$celularRemitente,
				$observacionesRemitente
			);
		}
		return $lista;
	}
	// end fn - generarPreimposicion

	private function getImposicion(
		$envio,
		$idCliente,
		$tipo,
		$sucursalDestino,
		$plantas,
		$logistica,
		$pickupDias,
		$pickupTurno,
		$tnOrigen,
		$valorPublicado,
		$finishing1,
		$finishing2,
		$finishing3,
		$destino_localidad,
		$celular,
		$cpdestino,
		$usuarioPadre,
		$alturaRemitente,
		$remitente_localidad,
		$cod_area_telefonoRemitente,
		$celularRemitente,
		$observacionesRemitente
	) {

		// kb-164 - add.
		$esPudo = false;
		$sucursalImposicion = '';
		if (isset($plantas[$envio->origen_sucursal . "_I"]->codPlanta)) {
			$sucursalImposicion = $plantas[$envio->origen_sucursal . "_I"]->codPlanta;
		} else {
			$esPudo = substr($envio->origen_sucursal, 0, 3) == "999";
			if ($esPudo) {
				$exist_envio_pudo = true;
				$sucursalImposicion = "999";
				$logistica = "PUDO";
			}
		}
		// end kb-164
		if ($envio->FullFilment === 0) {
			$enviosSKU = DB::select('EXEC dbo.[WEB_ENVIOS_SKU_GET] ?', [$envio->id]);
			$contendor = $enviosSKU[0]->tipo_recipiente == 1 ? 'BULTO' : 'PALLET';
		}
		$remitente_razonSocial = $envio->origen_nombre;
		if ($envio->FullFilment == 1) {
			$remitente_razonSocial = null;
		}
		if ($envio->FullFilment === 0) {
			$tipoProducto = '01';
		} elseif ($envio->FullFilment === 2) {
			$tipoProducto = '02';
		} else {
			$tipoProducto = $envio->tipo_producto;
		}
		$return = array(
			'idWeb' => $envio->id,
			'tipoDeEvento' => $envio->FullFilment === 0 ? 'A' : 1,
			'idCliente' => $idCliente,
			'idDeVendedor' => $idCliente,
			'tipoDeEntrega' => $envio->FullFilment === 0 ? 'SUCURSAL' : $tipo,
			'fechaDeVenta' => date('Y-m-d H:m:i'),
			'tipoProducto' => $tipoProducto,
			'peso' => $envio->peso,

			'cliGrupo' => $envio->cli_grupo,
			'idPedidoPaqueteCliente' => $envio->idPedidoPaqueteCliente,
			'orderNumber' => $envio->orderNumber,

			'alturaPaquete' => (int) $envio->altura,
			'anchoPaquete' => (int) $envio->ancho,
			'largoPaquete' => (int) $envio->largo,
			'valorDeclarado' => (int) $envio->valor,
			'codigoDeMaterialSAP' => $envio->codigo_de_material_SAP,
			'categoriaDeProducto' => $envio->FullFilment === 0 ? $contendor : 1,
			'sucursalDestino' => $envio->FullFilment === 0 ? 'IJL' : $sucursalDestino, // Segun tipo de envio
			'sucursalImposicion' => $envio->FullFilment === 0 ? 'CBF' : $sucursalImposicion, // $plantas[$envio->origen_sucursal  . "_I"]->codPlanta, kb-164
			'nroPosicion' => $envio->nroPosicion,
			//Cambios Pickup	
			'logistica' => $logistica,
			'pickupDias' => $pickupDias,
			'pickupTurno' => $pickupTurno,
			'tnOrigen' => $tnOrigen,
			'valorPublicado' => $valorPublicado,
			'finishing1' => $envio->FullFilment === 1 ? $envio->nroPosicion + 10 : $finishing1,
			'finishing2' => $finishing2,
			'finishing3' => $finishing3,
			'destinatario' => array(
				"razonSocial" => $envio->destino_nombre,
				"domicilio" => "",
				"calle" => $envio->destino_calle,
				"altura" => $envio->destino_altura,
				"localidad" => $destino_localidad,
				"codigoProvincia" => $envio->destino_provincia,
				"piso" => $envio->destino_piso,
				"departamento" => $envio->destino_departamento,
				"codDeAreaTelefonico" => $envio->destino_cod_area,
				"telefono" => $envio->destino_telefono,
				"celular" => $celular,
				"mail" => $envio->destino_mail,
				"observacionesDelDomicilio" => $envio->destino_observaciones,
				"cpdestino" => $cpdestino
			),

			'remitente' => Imposicion::remitente(auth()->id(), $remitente_razonSocial)
		);

		return $return;
	}
	// end fn - getImposicion

	public function clearSession($name = null)
	{
		if ($name == null) {
			Session::forget('usuario_cuentacorriente_bloqueada');
			Session::forget('usuario_cuentacorriente_tiene');
			Session::forget('usuario_cuentacorriente_credito');
			Session::forget('usuario_cuentacorriente_importeDescubierto');
			Session::forget('usuario_cuentacorriente_obs1');
			Session::forget('usuario_cuentacorriente_obs2');
		} else {
			Session::forget($name);
		}
	}
	// end fn - clearSession

	private function ______auditarCuentaCorriente($msg = "")
	{
		if ($this->_auditar) {
			$usu_id = Auth::id();
			$this->_comunesController->auditar(null, $usu_id, "auditaCuentaCorriente", "CuentaCorrienteController\\payment", '{"user_id":"' . $usu_id . '","msg":"' . $msg . '"}');
		}
	}
	// end fn - ______auditarMercadoPago
}
