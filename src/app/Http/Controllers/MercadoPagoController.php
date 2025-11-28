<?php

namespace App\Http\Controllers;

use App\comunes;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Controllers\EstadosPedidosController;
use App\Http\Controllers\EstadosEnviosController;
use App\Http\Controllers\FranquiciaController;
use App\Mail\PagoRecibidoMail;
use App\Mail\PagoCanceladoMail;
use App\Mail\PagoRecibidoOficioMail;
use App\Mail\ErrorMail;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

use App\User;
use App\Imposicion;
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
use App\CustomLogger;

use Session;

// Mas info: http://b1842zacw0129/kanboard/project/6/task/61

class MercadoPagoController extends Controller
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

	private $_ambiente;
	public $_ambiente_url;
	private $_access_token;
	private $_comunesController;
	private $_mail_error;
	private $_mail_error_cc;

	private $_auditar = true;

	const ID_MEDIO_PAGO = '90';

	public function __construct()
	{
		$this->middleware('auth')->except(['envioCuponesAutomatico']);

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

		$this->_mail_error = ParametroController::getParametro('MAIL_ERROR');
		$this->_mail_error_cc = ParametroController::getParametro('MAIL_ERROR_CC');
		//$this->_mail_error			= "spilat@correoargentino.com.ar";

		$this->_ambiente = ParametroController::getParametro('WEB_MERCADOPAGO_AMBIENTE');
		$this->_ambiente_url = ParametroController::getParametro('WEB_MERCADOPAGO_AMBIENTE_URL_ALTERNATIVO');

		switch ($this->_ambiente) {
			case "prod":
				$this->_access_token = ParametroController::getParametro('WEB_MERCADOPAGO_ACCESSTOKEN_PRODUCCION');
				break;
			case "test":
				$this->_access_token = ParametroController::getParametro('WEB_MERCADOPAGO_ACCESSTOKEN_TEST');
				break;
			case "prueba-prod":
				$this->_access_token = ParametroController::getParametro('WEB_MERCADOPAGO_ACCESSTOKEN_PRODUCCION_PRUEBA');
				break;
			case "prueba-test":
				$this->_access_token = ParametroController::getParametro('WEB_MERCADOPAGO_ACCESSTOKEN_TEST_PRUEBA');
				break;
		}

		/*
			$msgAuditarMercadoPago  = "fn: __construct(line: " . __LINE__ . ")";
			$msgAuditarMercadoPago .= "- _estado_inicial(checkout) = " . $this->_estado_inicial;
			$msgAuditarMercadoPago .= "- _estado_abandonado(abandoned) = " . $this->_estado_abandonado;
			$msgAuditarMercadoPago .= "- _estado_pago(payment_saldo) = " . $this->_estado_pago;
			$msgAuditarMercadoPago .= "- _estado_pago_mercadopago(payment_mercadopago) = " . $this->_estado_pago_mercadopago;
			$msgAuditarMercadoPago .= "- _estado_envio_pago(payment) = " . $this->_estado_envio_pago;
			$msgAuditarMercadoPago .= "- _estado_envio_pagado(paid_out) = " . $this->_estado_envio_pagado;
			$msgAuditarMercadoPago .= "- _estado_envio_preimpo(preimpo) = " . $this->_estado_envio_preimpo;
			$msgAuditarMercadoPago .= "- _estado_envio_error(error) = " . $this->_estado_envio_error;
			$msgAuditarMercadoPago .= "- _estado_pedido_aceptado(accepted) = " . $this->_estado_pedido_aceptado;
			$msgAuditarMercadoPago .= "- _estado_pedido_rechazado(rejected) = " . $this->_estado_pedido_rechazado;
			$msgAuditarMercadoPago .= "- _estado_pedido_cancelado(cancel) = " . $this->_estado_pedido_cancelado;
			$msgAuditarMercadoPago .= "- _estado_pedido_facturado(invoiced) = " . $this->_estado_pedido_facturado;
			$msgAuditarMercadoPago .= "- _mail_error(MAIL_ERROR) = " . $this->_mail_error;
			$msgAuditarMercadoPago .= "- _mail_error_cc(MAIL_ERROR_CC) = " . $this->_mail_error_cc;
			$msgAuditarMercadoPago .= "- _ambiente(WEB_MERCADOPAGO_AMBIENTE) = " . $this->_ambiente;
			$msgAuditarMercadoPago .= "- _ambiente_url(WEB_MERCADOPAGO_AMBIENTE_URL) = " . $this->_ambiente_url;
			$msgAuditarMercadoPago .= "- prod(WEB_MERCADOPAGO_ACCESSTOKEN_PRODUCCION) = " . ParametroController::getParametro('WEB_MERCADOPAGO_ACCESSTOKEN_PRODUCCION');
			$msgAuditarMercadoPago .= "- test(WEB_MERCADOPAGO_ACCESSTOKEN_TEST) = " . ParametroController::getParametro('WEB_MERCADOPAGO_ACCESSTOKEN_TEST');
			$msgAuditarMercadoPago .= "- prueba-prod(WEB_MERCADOPAGO_ACCESSTOKEN_PRODUCCION_PRUEBA) = " . ParametroController::getParametro('WEB_MERCADOPAGO_ACCESSTOKEN_PRODUCCION_PRUEBA');
			$msgAuditarMercadoPago .= "- prueba-test(WEB_MERCADOPAGO_ACCESSTOKEN_TEST_PRUEBA) = " . ParametroController::getParametro('WEB_MERCADOPAGO_ACCESSTOKEN_TEST_PRUEBA');
			$this->______auditarMercadoPago( $msgAuditarMercadoPago );
		*/
	}

	function validarNroPosicion($lista)
	{
		foreach ($lista['listaImposiciones'] as $imposicion) {
			if (!isset($imposicion['nroPosicion']) || is_null($imposicion['nroPosicion'])) {
				return false;
			}
		}
		return true;
	}
	// end fn - __construct

	public function paymentFormularioPagoSaldo(Request $request)
	{
		//$this->______auditarMercadoPago( "paymentFormularioPagoSaldo" );
		if (Auth::user()->id) {
			if (!is_numeric($request->carga_saldoModal) || $request->carga_saldoModal <= 0) {
				return redirect('/saldo')->with('warning', "El monto no es valido");
			}

			//$this->______auditarMercadoPago( "fn: paymentFormularioPagoSaldo(line: " . __LINE__ . ") - carga_saldoModal: " . $request->carga_saldoModal);

			$id_tipo_pago = 2;

			Pedidos::where('id_user', Auth::user()->id)
				->where('id_tipo_pago', $id_tipo_pago)
				->where('id_estado_pedido', $this->_estado_pago)
				->update(['id_estado_pedido' => $this->_estado_abandonado]);

			//$this->______auditarMercadoPago( "fn: paymentFormularioPagoSaldo(line: " . __LINE__ . ") - where_id_estado_pedido__estado_pago: " . $this->_estado_pago . " - update_id_estado_pedido__estado_abandonado: " . $this->_estado_abandonado);

			/* Se graba la carga de saldo en Pedido solo para seguimiento de la misma. */
			/* */
			$newPedido = new Pedidos;
			/* */
			$newPedido->id_estado_pedido = $this->_estado_inicial;
			/* */
			$newPedido->id_user = Auth::user()->id;
			/* */
			$newPedido->monto = $request->carga_saldoModal;
			/* */
			$newPedido->id_tipo_pago = $id_tipo_pago;
			/* */
			$newPedido->id_medios_de_pagos = $request->medio;
			/* */
			$newPedido->id_estado_pedido = $this->_estado_pago;
			/* */
			$newPedido->tipo_saldo = $request->tipo_saldoModal;
			/* */
			$newPedido->save();

			//$this->______auditarMercadoPago( "fn: paymentFormularioPagoSaldo(line: " . __LINE__ . ") - newPedido - id_estado_pedido = " . $this->_estado_inicial . "- id_user = " . Auth::user()->id . "- monto = " . $request->carga_saldoModal . "- id_tipo_pago = " 	. $id_tipo_pago . "- id_medios_de_pagos = " . $request->medio . "- id_estado_pedido = " . $this->_estado_pago . "- tipo_saldo = " . $request->tipo_saldoModal );

			$pedido = Pedidos::where('id_user', Auth::user()->id)
				->where(['id_estado_pedido' => $this->_estado_pago])
				->orderby('id', 'desc')
				->limit(1)
				->get();

			if (!isset($pedido[0]) || ($request->tipo == NULL)) {
				return redirect('/mis-envios');
			}

			$nombreTipoSaldo = TipoDePago::where('nombre', 'Saldo')->get();
			if ($nombreTipoSaldo[0]->id == $request->tipo && !isset($request->tipo_saldoModal)) {
				return redirect('/saldo/form'); // si paga con saldo
			}

			//$this->______auditarMercadoPago( "fn: paymentFormularioPagoSaldo(line: " . __LINE__ . ") - request->tipo = " . $request->tipo . " - nombreTipoSaldo->id = " . $nombreTipoSaldo[0]->id );

			$envioSaldo = new \stdclass();
			$envioSaldo->tipo_producto = ""; // lo setea despues.
			$envioSaldo->cantidad = 1;
			$envioSaldo->precioUnitario = (float) $request->carga_saldoModal;

			$usuarioPadre = $this->_comunesController->devolverDomicilioPadre();
			$extradata = $usuarioPadre->extradata;
			$paramsGetMP = ["extradata" => $extradata, "envios" => $envioSaldo, "pedido_id" => $pedido[0]->id, 'extra' => $request->datoModal];

			//$this->______auditarMercadoPago( "fn: paymentFormularioPagoSaldo(line: " . __LINE__ . ") - precioUnitario = " . $envioSaldo->precioUnitario . " - pedido_id = " . $pedido[0]->id );

			$vars_view = [
				'preference' => $this->getMP($paramsGetMP, true),
				'modals' => $this->_comunesController->getModals(),
				'method_post' => $request->isMethod('post')
			];

			$this->webPagosMP($request);
			// dd($vars_view['preference']->init_point);
			// if (env('APP_ENV') == 'prod') {
			// 	return redirect($vars_view['preference']->init_point);
			// }
			// else {
			// 	return redirect($vars_view['preference']->sandbox_init_point);
			// }

			return redirect($vars_view['preference']->init_point);

		} else {
			return redirect('/');
		}
	}
	// end fn - paymentFormularioPagoSaldo

	public function paymentFormularioPago(Request $request)
	{
		//$this->______auditarMercadoPago( "paymentFormularioPago" );
		// dd('llegue');
		if (Auth::user()->id) {
			$usuarioPadre = $this->_comunesController->devolverDomicilioPadre();
			$extradata = $usuarioPadre->extradata;
			$id_tipo_pago = 3;
			$idPedidosInicial = array();

			if ((new \App\Http\Controllers\UserController())->loginCheck() == false) {
				return redirect('/logout');
			}

			$pedidosInicial = Pedidos::whereIn('id_estado_pedido', [$this->_estado_inicial, $this->_estado_pago_mercadopago])->where('id_user', Auth::id())->orderBy('id', 'DESC')->limit(1)->get();
			foreach ($pedidosInicial as $pedido) {
				$idPedidosInicial[] = $pedido->id;
			}

			$envios = Envios::where('id_estado', $this->_estado_envio_pago)->where('id_user', Auth::id())->whereIn('id_pedido', $idPedidosInicial)->get();

			//$this->______auditarMercadoPago( "fn: paymentFormularioPago(line: " . __LINE__ . ") - cantidadEnvios = " . count($envios) . " - _estado_inicial = " . $this->_estado_inicial . " - _estado_pago_mercadopago = " . $this->_estado_pago_mercadopago . " - _estado_envio_pago = " . $this->_estado_envio_pago );

			if (count($envios) > 0) {
				// Actualizo el estado del pedido // ver transaccion
				foreach ($envios as $envio) {
					$actPedido = \App\Pedidos::find($envio->id_pedido);
					if ($actPedido->id_estado_pedido == $this->_estado_inicial) {
						$actPedido->id_estado_pedido = $this->_estado_pago_mercadopago;
						$actPedido->id_tipo_pago = $id_tipo_pago;
					}
					$idPedido = $actPedido->save();
					// Historial Pedido
					$newPedido = new PedidosHistorial;
					$newPedido->id_pedido = $envio->id_pedido;
					$newPedido->id_user = Auth::user()->id;
					$newPedido->id_estado_pedido = $this->_estado_pago_mercadopago;
					$newPedido->save();
				}
			}

			Pedidos::where('id_user', Auth::user()->id)->where('id_estado_pedido', $this->_estado_inicial)->update(['id_tipo_pago' => $id_tipo_pago]);

			$pedido = Pedidos::where('id_user', Auth::user()->id)->where(['id_estado_pedido' => $this->_estado_pago_mercadopago])->orderby('id', 'desc')->limit(1)->get();

			if (!isset($pedido[0])) {
				return redirect('/mis-envios');
			}
			$request->datoextra = $request->datoextra == 'sie' ? 'envio' : $request->datoextra;
			$paramsGetMP = [
				"extradata" => $extradata,
				"envios" => $envios,
				"pedido_id" => $pedido[0]->id,
				'extra' => $request->datoextra,
				'importe_total' => (float) $pedido[0]->monto
			];

			// Session::forget('importe_final');


			$vars_view = [
				'preference' => $this->getMP($paramsGetMP),
				'modals' => $this->_comunesController->getModals(),
				'method_post' => $request->isMethod('post'),
				'extra' => $request->datoextra
			];

			$request->request->add(
				[
					'pedido' => $idPedidosInicial[0]
				]
			);

			//dd('hello', $request->all());

			$request->request->add([
				'external_reference' => $extradata->nroCliente . "-" . $request->pedido . "-oficio"
			]);

			//porque si es envío lo hace por Ajax
			if ($request->datoextra == 'oficio') {
				$this->webPagosMP($request);
			}


			// if (env('APP_ENV') == 'prod') {
			// 	return redirect($vars_view['preference']->init_point);
			// }
			// else {
			// 	return redirect($vars_view['preference']->sandbox_init_point);
			// }
			return redirect($vars_view['preference']->init_point);

			// return view('mercadopago.formulario-pago', $vars_view);	
		} else {
			return redirect('/');
		}
	}
	// end fn - paymentFormularioPago

	public function getMP($data, $esSaldo = false)
	{
		//$this->______auditarMercadoPago( "getMP" );
		//dd($_SERVER[ "DOCUMENT_ROOT" ]);
		require $_SERVER["DOCUMENT_ROOT"] . '/MiCorreo/mercadopago/vendor/autoload.php';

		\MercadoPago\SDK::setAccessToken($this->_access_token);
		$preference = new \MercadoPago\Preference();
		$items = array();
		$envios = $data["envios"];
		$pedido_id = $data["pedido_id"];
		$extra = $data["extra"];
		$importe_total = isset($data["importe_total"]) ? $data["importe_total"] : null;

		//dd(isset($importe_total), $importe_total, $data["importe_total"]);

		if ($importe_total != null) {
			$importe = $importe_total;
			$importe = str_replace("$", "", $importe);

			if (substr_count($importe, ',') == 2) {
				$pos = strpos($importe, ','); //arranca desde cero
				$importe = substr($importe, 0, $pos) . substr($importe, $pos + 1);
			}

			//$importe = str_replace(".","",$importe);
			$importe = str_replace(",", ".", $importe);
			$importe = (float) $importe;
		} else {
			$importe = null;
		}

		if ($esSaldo) {
			$item = new \MercadoPago\Item();
			$item = array("title" => "MiCorreo (p " . $pedido_id . ") SALDO", "quantity" => $envios->cantidad, "unit_price" => $envios->precioUnitario);
			$preference->items = array($item);
		} else {
			$item = new \MercadoPago\Item();
			$item = array(
				"title" => "MiCorreo (p " . $pedido_id . ") FACTURA",
				"quantity" => 1,  //no mando mas los envios, mando un solo pedido
				"unit_price" => $data["importe_total"]
			); // $envio->tipo_producto

			$preference->items = array($item);
		}

		/* _ Es para pagos que solo pueden resultar aprobado o rechazado, es decir, _ */
		/* _ nunca van haber pagos pendiente o en proceso, solo aprobado o rechazado. */
		/* _ */
		$preference->binary_mode = true;

		$preference->external_reference = $data["extradata"]->nroCliente . "-" . $pedido_id . "-" . $extra;

		//$this->______auditarMercadoPago( "fn: getMP(line: " . __LINE__ . ") - nroCliente = " . $data["extradata"]->nroCliente );

		//$preference->payer = $payer;

		$preference->back_urls = array(
			"success" => $this->_ambiente_url . "/mercadopago/status?mpmsg=success",
			"failure" => $this->_ambiente_url . "/dashboard?mpmsg=failure",
			"pending" => $this->_ambiente_url . "/dashboard?mpmsg=pending"
		);

		if ($esSaldo)
			$preference->description = "CARGA SALDO ";
		else
			$preference->description = "Envio" . ((count($envios) > 1) ? "s " : " ") . count($envios);

		$preference->payment_methods = array(
			"excluded_payment_methods" => array(),
			"excluded_payment_types" => array(array("id" => "ticket"), array("id" => "atm")),
			"installments" => 1
		);

		$preference->auto_return = "approved";

		$preference->save();
		return $preference;
	}
	// end fn - getMP
	public function getMPFranquicias($data, $esSaldo = false)
	{
		//$this->______auditarMercadoPago( "getMP" );
		//dd($_SERVER[ "DOCUMENT_ROOT" ]);
		require $_SERVER["DOCUMENT_ROOT"] . '/MiCorreo/mercadopago/vendor/autoload.php';

		\MercadoPago\SDK::setAccessToken($this->_access_token);
		$preference = new \MercadoPago\Preference();
		$items = array();
		$envios = $data["envios"];
		$pedido_id = $data["pedido_id"];
		$extra = $data["extra"];
		$importe_total = isset($data["importe_total"]) ? $data["importe_total"] : null;

		// //dd(isset($importe_total), $importe_total, $data["importe_total"]);
		// 	$importe = $importe_total;
		// 	$importe = str_replace("$","",$importe);

		// 	if (substr_count($importe, ',') == 2) {
		// 		$pos = strpos($importe, ','); //arranca desde cero
		// 		$importe = substr($importe, 0, $pos) . substr($importe, $pos + 1);
		// 	}

		// 	//$importe = str_replace(".","",$importe);
		// 	$importe = str_replace(",",".",$importe);
		// 	$importe = (float)$importe;
		// dd($importe_total);
		$item = new \MercadoPago\Item();
		$item = array(
			"title" => "MiCorreo (p " . $pedido_id . ") FACTURA",
			"quantity" => 1, //pongo 1 porque mando a pagar UN PEDIDO, no multiples envios
			"unit_price" => (float) $importe_total
		); // $envio->tipo_producto

		$preference->items = array($item);

		/* _ Es para pagos que solo pueden resultar aprobado o rechazado, es decir, _ */
		/* _ nunca van haber pagos pendiente o en proceso, solo aprobado o rechazado. */
		/* _ */
		$preference->binary_mode = true;

		$preference->external_reference = $data["extradata"]->nroCliente . "-" . $pedido_id . "-" . $extra;

		//$this->______auditarMercadoPago( "fn: getMP(line: " . __LINE__ . ") - nroCliente = " . $data["extradata"]->nroCliente );

		//$preference->payer = $payer;

		$preference->back_urls = array(
			"success" => $this->_ambiente_url . "/franquicias/mercadopago/status?mpmsg=success",
			"failure" => $this->_ambiente_url . "/dashboard?mpmsg=failure",
			"pending" => $this->_ambiente_url . "/dashboard?mpmsg=pending"
		);

		if ($esSaldo)
			$preference->description = "CARGA SALDO ";
		else
			$preference->description = "Envio" . ((count($envios) > 1) ? "s " : " ") . count($envios);

		$preference->payment_methods = array(
			"excluded_payment_methods" => array(),
			"excluded_payment_types" => array(array("id" => "ticket"), array("id" => "atm")),
			"installments" => 1
		);

		$preference->auto_return = "approved";

		$preference->save();
		return $preference;
	}
	// end fn - getMP
	public function getPagosRecibidos(string $external_reference)
	{
		require $_SERVER["DOCUMENT_ROOT"] . '/MiCorreo/mercadopago/vendor/autoload.php';
		\MercadoPago\SDK::setAccessToken($this->_access_token);

		//dd($external_reference);

		$payment = \MercadoPago\Payment::search(
			array(
				"external_reference" => $external_reference //"0000550151-28198"
				//"begin_date" => "2011-05-06T15:07:20.000-04:00",
				//"end_date" => "NOW",
			)
		);

		//dd($this->_ambiente, $this->_ambiente_url, $payment);
		return $payment;

	}

	public function getPagosRecibidosPorPaymentID(string $payment_id)
	{
		require $_SERVER["DOCUMENT_ROOT"] . '/MiCorreo/mercadopago/vendor/autoload.php';
		\MercadoPago\SDK::setAccessToken($this->_access_token);

		$payment = \MercadoPago\Payment::search(
			array(
				"id" => $payment_id
			)
		);

		return $payment;
	}

	/*
	 * Aviso a Ale que intento pagar con MP (inserta en una tabla nuestra) 
	 */
	public function webPagosMP(Request $request)
	{
		$request->datoextra = $request->datoextra == 'sie' ? 'envio' : $request->datoextra;

		if (isset($request->all()['pedido']) && isset($request->all()['external_reference'])) {
			$filtros = "@pPEDIDO = '" . $request->all()['pedido'] . "'";
			$filtros .= ", @pexternal_reference = '" . $request->all()['external_reference'] . "'";
		} else {
			$filtros = "@pusu_id = " . Auth::user()->id;
		}

		//antes de pagar, avisa que va a pagar
		$qsql = "exec dbo.[WEB_PAGOS_MERCADOPAGO] " . $filtros;

		$result = DB::select($qsql);
		//dd($qsql, $result);

		return response()->json([
			'result' => $result
		]);
	}

	public function paymentCallback(Request $request)
	{
		$this->______auditarMercadoPago("fn: paymentCallback(line: " . __LINE__ . ") - RECIBIDO POR GET: " . json_encode($request->all()));

		//$this->______auditarMercadoPago( "paymentCallback" );
		// Se ejecuta cuando retorna del modal de mercadopago, cuando pulsa volver al sitio. (pero, despues de pagar)
		// dd(Auth::user()->id);
		if (!isset(Auth::user()->id)) {
			return redirect('/sesion-expirada');
		}
		set_time_limit(0);
		$monto = 0;
		$usuarioPadre = $this->_comunesController->devolverPadre();
		$idCliente = $usuarioPadre->extradata->nroCliente;
		$in_id_estado_pedido = [$this->_estado_pago_mercadopago, $this->_estado_pago];
		$update_pedido_medio_pago = ['id_medios_de_pagos' => self::ID_MEDIO_PAGO];
		$user_id = Auth::user()->id;
		$id_pedido = $this->getExternalReference_pedidoId($request); // "0"; kb-164 - add fn.
		$extra = $this->getExternalReference_datoExtra($request);

		//$this->______auditarMercadoPago( "fn: paymentCallback(line: " . __LINE__ . ") - nroCliente = " . $idCliente . " - _estado_pago_mercadopago = " . $this->_estado_pago_mercadopago . " - _estado_pago = " . $this->_estado_pago . " - id_medios_de_pagos = " . self::ID_MEDIO_PAGO . " - user_id = " . $user_id );

		$pedidosCheckout = Pedidos::where('id_user', $user_id)
			->where('id', $id_pedido) // kb-164 add where.
			// ->whereIn( 'id_estado_pedido',$in_id_estado_pedido)
			->orderBy('id', 'DESC')
			->limit(1)
			->get();

		if (isset($pedidosCheckout[0])) {
			switch ($pedidosCheckout[0]->id_estado_pedido) {
				case $this->_estado_pago_mercadopago:
					break;

				case $this->_estado_pago:
					//return redirect('/message-home');
					break;
				case $this->_estado_pedido_facturado:
					return redirect('/message-home');
				case $this->_estado_pedido_aceptado: //5
					break;
				case $this->_estado_abandonado:
					// no envio mail si esta abandonado
					return redirect('/message-home');
				default:
					$this->errorMercadoPago(
						$request,
						"pedido " . $pedidosCheckout[0]->id_estado_pedido,
						"paymentCallback " . implode(",", $request->all())
					);
			}
		}
		Pedidos::where('id_user', $user_id)
			->where('id', $id_pedido) // kb-164 add where.		
			// ->whereIn( 'id_estado_pedido',$in_id_estado_pedido )
			->orderBy('id', 'DESC')
			->limit(1)
			->update($update_pedido_medio_pago);

		$my_query = "user_id=" . $user_id . " id_pedido=" . $id_pedido . "id_estado_pedido=" . implode(",", $in_id_estado_pedido);
		$request->merge(['my_query' => $my_query]);

		$method_get = $request->isMethod('get');

		$mp_status = "";
		$mp_collection_id = "";
		$mp_collection_status = "";
		$mp_payment_id = 0;

		if ($method_get) {
			$mp_status = (isset($_GET["collection_status"])) ? $_GET["collection_status"] : "";
			$mp_collection_id = (isset($_GET["collection_id"])) ? $_GET["collection_id"] : "";
			$mp_collection_status = (isset($_GET["collection_status"])) ? $_GET["collection_status"] : "";
			$mp_payment_id = (isset($_GET["payment_id"])) ? $_GET["payment_id"] : "";
		} else {
			$mp_status = (isset($_POST["payment_status"])) ? $_POST["payment_status"] : "";
			$mp_collection_id = (isset($_POST["collection_id"])) ? $_POST["collection_id"] : "";
			$mp_collection_status = (isset($_POST["collection_status"])) ? $_POST["collection_status"] : "";
			$mp_payment_id = (isset($_POST["payment_id"])) ? $_POST["payment_id"] : "";
		}

		//$this->______auditarMercadoPago( "fn: paymentCallback(line: " . __LINE__ . ") - method_get = " . ($method_get ? "SI" : "NO") . " - mp_status = " . $mp_status . " - count(pedidosCheckout) = " . count($pedidosCheckout) );

		$pedido = $this->getDataPedido($pedidosCheckout, $request, $mp_status);
		//$pedido->isOk	= ( $mp_status != "" ); // kb-168 - add line
		$pedido->msg = ($mp_status == "" ? "La acci&oacute;n solicitada es incorrecta." : $pedido->msg);
		$this->_comunesController->auditar($request, Auth::user()->id, "created", "MercadoPagoController\\paymentCallback" . "" . ' ",{" msg ":"' . (($pedido->isOk == false) ? "Pedido id(" . $id_pedido . ") FALSE" : "Pedido id(" . $id_pedido . ") OK!") . '"}'); // kb-168 - add line

		// ---------------------------------- lo saco de la lista de sospechosos
		$filtros = "@pEXTERNAL_REFERENCE = '" . $request->all()['external_reference'] . "'";

		$qsql = "exec dbo.[WEB_MERCADOPAGO_DELETE] " . $filtros;
		$result = DB::select($qsql);
		//dd($result);
		// ----------------------------------

		if ($pedido->isOk == false) {
			return view('mercadopago.error', ["error" => true, "msg" => $pedido->msg, 'modals' => $this->_comunesController->getModals(), 'extra' => $extra]);
		}
		$qsql = "exec dbo.[grabaIncidente] @DESC_PASO = 'log_confirmarEnvio', @DATO = 'Funcion MercadoPagoController/paymentCallback - msg : " . (($pedido->isOk == false) ? " Pedido id(" . $id_pedido . ") FALSE" : "Pedido id(" . $id_pedido . ") OK!") . "'";
		$result = DB::statement($qsql);
		// $id_pedido = $pedido->id; kb-164 - comment.

		$mp_status_array = explode(",", $mp_status);
		$mp_collection_id_array = explode(",", $mp_collection_id);
		$mp_collection_status_array = explode(",", $mp_collection_status);
		$mp_payment_id_array = explode(",", $mp_payment_id);

		//si existe al menos un medio de pago en la url rechazado, se rechaza la operación
		foreach ($mp_status_array as $mp_status_element) {
			if ($mp_status_element != "approved") {
				return $this->pagoRechazado($id_pedido);
			}
		}

		$monto = $pedido->monto;
		$numero_oferta = $pedido->numero_oferta;
		$request_MP = ($request->isMethod('post')) ? $_POST : $_GET;
		$fullUrl = $request->fullUrl();

		$update_pedido = [
			'id_estado_pedido' => $this->_estado_pedido_aceptado,
			'id_medios_de_pagos' => self::ID_MEDIO_PAGO
		];
		//ahora deberíamos armar una nueva estructura con los datos a enviar
		$datos = array(
			"nroCliente" => Auth::user()->nrocliente ?: $idCliente,
			"detalle" => array()
		);
		switch ($pedidosCheckout[0]->id_medios_de_pagos) {
			case 90:
				$dobleClick = true;
				// return redirect('/listadooperaciones');
				// CustomLogger::logError(14, 'entro al case 90 doble click');

				return $this->ejecutarPago(
					$idCliente,
					$id_pedido,
					$monto,
					$request,
					$pedidosCheckout,
					$request_MP,
					$extra,
					$datos,
					$dobleClick
				);
		}
		// CustomLogger::logError(14, 'siguio de largo, no entro al doble click');

		Pedidos::where('id_user', $user_id)
			->where('id', $id_pedido)
			->whereIn('id_estado_pedido', $in_id_estado_pedido)
			->update($update_pedido);

		$update_envio = ['id_estado' => $this->_estado_envio_pagado];

		Envios::where('id_user', $user_id)
			->where('id_pedido', $id_pedido)
			->update($update_envio);

		// $insert_pedHist = [
		// 	'id_pedido' => $id_pedido,
		// 	'id_user' => $user_id,
		// 	'id_estado_pedido' => $this->_estado_pedido_aceptado 
		// ];

		// DB::table('pedidos_historial')->insertGetId( $insert_pedHist );

		//$mp_status_array
		//$mp_collection_id_array
		//$mp_collection_status_array
		//$mp_payment_id_array




		for ($i = 0; $i < count($mp_status_array); $i++) {
			$intentos = 0;
			// si count es == 1, no llamo al get pagos recibidos y tomo los datos del total del pedido y del numero de cupon
			if (count($mp_status_array) == 1) {

				$detalle = array(
					"importeAModificar" => $monto,
					"signo" => "+",
					"codigoTarjeta" => 90,
					"nroCupon" => $mp_payment_id, //al no haber mas de una tarjeta, este valor es el payment id limpio
					"fechaCupon" => date('Ymd')
				);

			} else {

				do {
					$intentos++;

					$payment = $this->getPagosRecibidosPorPaymentID($mp_payment_id_array[$i]);
					$array_payment = (array) $payment;

					if (empty($array_payment) == true) {
						sleep(3);
					}

				} while (empty($array_payment) && $intentos < 2);

				if (empty($array_payment) == true) {
					$this->______auditarMercadoPago("fn: paymentCallback(line: " . __LINE__ . ") - empty array from MP");
					return 'empty array from MP';
				}

				$detalle = array(
					"importeAModificar" => $array_payment[0]->transaction_amount,
					"signo" => "+",
					"codigoTarjeta" => 90,
					"nroCupon" => $array_payment[0]->id,
					"fechaCupon" => date('Ymd')
				);

			}

			array_push($datos['detalle'], $detalle);

			$insertMercadoPago = $this->insertMercadoPago(
				$request_MP,
				$numero_oferta,
				$id_pedido,
				$method_get,
				$fullUrl,
				'',
				(int) $mp_payment_id_array[$i],
				(int) $mp_collection_id_array[$i],
				$mp_status_array[$i],
				$mp_collection_status_array[$i]
			);

			$this->______auditarMercadoPago("fn: paymentCallback(line: " . __LINE__ . ") - array insertMercadoPago: " . json_encode($insertMercadoPago));

			if ($insertMercadoPago[0]->ERROR != "0")
				return 'error';
		}
		$this->______auditarMercadoPago("fn: paymentCallback(line: " . __LINE__ . ") - ENVIADO A SAP: " . json_encode($datos));

		// si en la tabla de mercado pago el campo sap es igual a cero, ejecuto pago
		$selectParametros = " @p_payment_id = " . $mp_payment_id_array[0] . "";

		// $cantSap = DB::select( "exec dbo.WEB_MERCADOPAGO_SELECT " . $selectParametros);	
		// if($cantSap[0]->sap == 0){
		// 	return $this->ejecutarPago(
		// 			$idCliente, 
		// 			$id_pedido,
		// 			$monto,
		// 			$request,
		// 			$pedidosCheckout,
		// 			$request_MP, 
		// 			$extra, 
		// 			$datos
		// 		);
		// }

		return $this->ejecutarPago(
			$idCliente,
			$id_pedido,
			$monto,
			$request,
			$pedidosCheckout,
			$request_MP,
			$extra,
			$datos
		);

	}
	// end fn - paymentCallback.
	public function paymentCallbackRecupero(Request $request)
	{
		//dd($request->all(), $_GET['external_reference']);
		/*
		if(Session::get('paymentCallback') == null){
			Session::put('paymentCallback', 1);	
		} else {
			Session::put('paymentCallback', Session::get('paymentCallback') + 1);
		}
		*/
		//Session::put('paymentCallback', 1);
		//Session::get('paymentCallback');
		//Session::forget('paymentCallback');

		$this->______auditarMercadoPago("fn: paymentCallbackRecupero(line: " . __LINE__ . ") - RECIBIDO POR GET: " . json_encode($request->all()));

		//$this->______auditarMercadoPago( "paymentCallback" );
		// Se ejecuta cuando retorna del modal de mercadopago, cuando pulsa volver al sitio. (pero, despues de pagar)

		//aca deberia preguntar antes de seguir si existe el pedido!


		if (!isset(Auth::user()->id)) {
			return redirect('/sesion-expirada');
		}
		set_time_limit(0);
		$monto = 0;
		$usuarioPadre = $this->_comunesController->devolverPadre();
		$idCliente = $usuarioPadre->extradata->nroCliente;
		$in_id_estado_pedido = [$this->_estado_pago_mercadopago, $this->_estado_pago, $this->_estado_abandonado];
		$update_pedido_medio_pago = ['id_medios_de_pagos' => self::ID_MEDIO_PAGO];
		$user_id = Auth::user()->id;
		$id_pedido = $this->getExternalReference_pedidoId($request); // "0"; kb-164 - add fn.
		$extra = $this->getExternalReference_datoExtra($request);

		//$this->______auditarMercadoPago( "fn: paymentCallback(line: " . __LINE__ . ") - nroCliente = " . $idCliente . " - _estado_pago_mercadopago = " . $this->_estado_pago_mercadopago . " - _estado_pago = " . $this->_estado_pago . " - id_medios_de_pagos = " . self::ID_MEDIO_PAGO . " - user_id = " . $user_id );

		$pedidosCheckout = Pedidos::where('id_user', $user_id)
			->where('id', $id_pedido)
			//->whereIn( 'id_estado_pedido',$in_id_estado_pedido)
			->orderBy('id', 'DESC')
			->limit(1)
			->get();

		if (isset($pedidosCheckout[0])) {
			switch ($pedidosCheckout[0]->id_estado_pedido) {
				case $this->_estado_pago_mercadopago:
					break;

				case $this->_estado_pago:
					//return redirect('/message-home');
					break;
				case $this->_estado_pedido_facturado:
					return redirect('/message-home');

				case $this->_estado_pedido_aceptado: //5
					break;
				case $this->_estado_abandonado:// recupero los pedidos abandonados
					break;
				default:
					$this->errorMercadoPago(
						$request,
						"pedido " . $pedidosCheckout[0]->id_estado_pedido,
						"paymentCallbackRecupero " . implode(",", $request->all())
					);
			}
		}

		Pedidos::where('id_user', $user_id)
			->where('id', $id_pedido) // kb-164 add where.		
			//->whereIn( 'id_estado_pedido',$in_id_estado_pedido )
			->orderBy('id', 'DESC')
			->limit(1)
			->update($update_pedido_medio_pago);


		$my_query = "user_id=" . $user_id . " id_pedido=" . $id_pedido . "id_estado_pedido=" . implode(",", $in_id_estado_pedido);

		$request->merge(['my_query' => $my_query]);

		$method_get = $request->isMethod('get');

		$mp_status = "";
		$mp_collection_id = "";
		$mp_collection_status = "";
		$mp_payment_id = 0;

		if ($method_get) {
			$mp_status = (isset($_GET["collection_status"])) ? $_GET["collection_status"] : "";
			$mp_collection_id = (isset($_GET["collection_id"])) ? $_GET["collection_id"] : "";
			$mp_collection_status = (isset($_GET["collection_status"])) ? $_GET["collection_status"] : "";
			$mp_payment_id = (isset($_GET["payment_id"])) ? $_GET["payment_id"] : "";
		} else {
			$mp_status = (isset($_POST["payment_status"])) ? $_POST["payment_status"] : "";
			$mp_collection_id = (isset($_POST["collection_id"])) ? $_POST["collection_id"] : "";
			$mp_collection_status = (isset($_POST["collection_status"])) ? $_POST["collection_status"] : "";
			$mp_payment_id = (isset($_POST["payment_id"])) ? $_POST["payment_id"] : "";
		}

		//$this->______auditarMercadoPago( "fn: paymentCallback(line: " . __LINE__ . ") - method_get = " . ($method_get ? "SI" : "NO") . " - mp_status = " . $mp_status . " - count(pedidosCheckout) = " . count($pedidosCheckout) );

		$pedido = $this->getDataPedido($pedidosCheckout, $request, $mp_status);

		//$pedido->isOk	= ( $mp_status != "" ); // kb-168 - add line
		$pedido->msg = ($mp_status == "" ? "La acci&oacute;n solicitada es incorrecta." : $pedido->msg);
		$this->_comunesController->auditar($request, Auth::user()->id, "created", "MercadoPagoController\\paymentCallbackRecupero" . "" . ' ",{" msg ":"' . (($pedido->isOk == false) ? "Pedido id(" . $id_pedido . ") FALSE" : "Pedido id(" . $id_pedido . ") OK!") . '"}'); // kb-168 - add line

		// ---------------------------------- lo saco de la lista de sospechosos
		$filtros = "@pEXTERNAL_REFERENCE = '" . $request->all()['external_reference'] . "'";
		$qsql = "exec dbo.[WEB_MERCADOPAGO_DELETE] " . $filtros;
		$result = DB::select($qsql);
		// ----------------------------------


		if ($pedido->isOk == false) {
			return view('mercadopago.error', ["error" => true, "msg" => $pedido->msg, 'modals' => $this->_comunesController->getModals(), 'extra' => $extra]);
		}
		$qsql = "exec dbo.[grabaIncidente] @DESC_PASO = 'log_confirmarEnvio', @DATO = 'Funcion MercadoPagoController/paymentCallbackRecupero - msg : " . (($pedido->isOk == false) ? " Pedido id(" . $id_pedido . ") FALSE" : "Pedido id(" . $id_pedido . ") OK!") . "'";
		$result = DB::select($qsql);
		// $id_pedido = $pedido->id; kb-164 - comment.

		$mp_status_array = explode(",", $mp_status);
		$mp_collection_id_array = explode(",", $mp_collection_id);
		$mp_collection_status_array = explode(",", $mp_collection_status);
		$mp_payment_id_array = explode(",", $mp_payment_id);

		//si existe al menos un medio de pago en la url rechazado, se rechaza la operación
		foreach ($mp_status_array as $mp_status_element) {
			if ($mp_status_element != "approved") {
				return $this->pagoRechazado($id_pedido);
			}
		}

		$monto = $pedido->monto;
		$numero_oferta = $pedido->numero_oferta;
		$request_MP = ($request->isMethod('post')) ? $_POST : $_GET;
		$fullUrl = $request->fullUrl();

		$update_pedido = [
			'id_estado_pedido' => $this->_estado_pedido_aceptado,
			'id_medios_de_pagos' => self::ID_MEDIO_PAGO
		];

		Pedidos::where('id_user', $user_id)
			->where('id', $id_pedido)
			->whereIn('id_estado_pedido', $in_id_estado_pedido)
			->update($update_pedido);

		$update_envio = ['id_estado' => $this->_estado_envio_pagado];

		Envios::where('id_user', $user_id)
			->where('id_pedido', $id_pedido)
			->update($update_envio);

		// $insert_pedHist = [
		// 	'id_pedido' => $id_pedido,
		// 	'id_user' => $user_id,
		// 	'id_estado_pedido' => $this->_estado_pedido_aceptado 
		// ];

		// DB::table('pedidos_historial')->insertGetId( $insert_pedHist );

		//$mp_status_array
		//$mp_collection_id_array
		//$mp_collection_status_array
		//$mp_payment_id_array

		//ahora deberíamos armar una nueva estructura con los datos a enviar
		$datos = array(
			"nroCliente" => $idCliente,
			"detalle" => array()
		);
		// dd($mp_status_array);

		for ($i = 0; $i < count($mp_status_array); $i++) {
			$intentos = 0;
			if (count($mp_status_array) == 1) {
				// \Mail::to('ceciliadelta08@gmail.com')->send(new ErrorMail(Auth::user(), 'recupero entro 1 tarjeta ', 'recupero entro 1 tarjeta'));
				$detalle = array(
					"importeAModificar" => $monto,
					"signo" => "+",
					"codigoTarjeta" => 90,
					"nroCupon" => $mp_payment_id, //al no haber mas de una tarjeta, este valor es el payment id limpio
					"fechaCupon" => date('Ymd')
				);

			} else {
				// \Mail::to('ceciliadelta08@gmail.com')->send(new ErrorMail(Auth::user(), 'recupero entro 2 tarjeta ', 'recupero entro 2 tarjeta'));
				do {
					$intentos++;

					$payment = $this->getPagosRecibidosPorPaymentID($mp_payment_id_array[$i]);
					$array_payment = (array) $payment;

					if (empty($array_payment) == true) {
						sleep(3);
					}

				} while (empty($array_payment) && $intentos < 2);

				if (empty($array_payment) == true) {
					$this->______auditarMercadoPago("fn: paymentCallbackRecupero(line: " . __LINE__ . ") - empty array from MP");
					return 'empty array from MP';
				}

				$detalle = array(
					"importeAModificar" => $array_payment[0]->transaction_amount,
					"signo" => "+",
					"codigoTarjeta" => 90,
					"nroCupon" => $array_payment[0]->id,
					"fechaCupon" => date('Ymd')
				);
			}

			array_push($datos['detalle'], $detalle);

			$insertMercadoPago = $this->insertMercadoPago(
				$request_MP,
				$numero_oferta,
				$id_pedido,
				$method_get,
				$fullUrl,
				'',
				(int) $mp_payment_id_array[$i],
				(int) $mp_collection_id_array[$i],
				$mp_status_array[$i],
				$mp_collection_status_array[$i]
			);

			$this->______auditarMercadoPago("fn: paymentCallbackRecupero(line: " . __LINE__ . ") - array insertMercadoPago: " . json_encode($insertMercadoPago));

			if ($insertMercadoPago[0]->ERROR != "0")
				return 'error';
		}

		$this->______auditarMercadoPago("fn: paymentCallbackRecupero(line: " . __LINE__ . ") - ENVIADO A SAP: " . json_encode($datos));

		return $this->ejecutarPagoRecupero(
			$idCliente,
			$id_pedido,
			$monto,
			$request,
			$pedidosCheckout,
			$request_MP,
			$extra,
			$datos
		);
	}
	public function paymentCallbackFranquicias(Request $request, $esRecupero = null)
	{

		$this->______auditarMercadoPago("fn: paymentCallbackFranquicias(line: " . __LINE__ . ") - RECIBIDO POR GET: " . json_encode($request->all()));

		if (!isset(Auth::user()->id)) {
			return redirect('/sesion-expirada');
		}
		set_time_limit(0);
		$monto = 0;
		$usuarioPadre = $this->_comunesController->devolverPadre();
		$idCliente = $usuarioPadre->extradata->nroCliente;
		$in_id_estado_pedido = [$this->_estado_pago_mercadopago, $this->_estado_pago];
		$user_id = Auth::user()->id;
		$id_pedido = $this->getExternalReference_pedidoId($request); // "0"; kb-164 - add fn.
		$extra = $this->getExternalReference_datoExtra($request);

		$pedidosCheckout = DB::select('EXEC dbo.[WEB_FRANQUICIAS_RECUPERAR_PEDIDO_xID] ?', [$id_pedido]);
		$pedido = $pedidosCheckout[0];

		if (isset($pedido)) {
			switch ($pedido->id_estado_pedido) {
				case $this->_estado_pago_mercadopago:
					break;

				case $this->_estado_pago:
					//return redirect('/message-home');
					break;
				case $this->_estado_pedido_facturado:
					return redirect('/message-home');

				case $this->_estado_pedido_aceptado: //5
					break;
				case $this->_estado_abandonado:
					// no envio mail si esta abandonado
					return redirect('/message-home');
				default:
					$this->errorMercadoPago(
						$request,
						"pedido " . $pedido->id_estado_pedido,
						"paymentCallbackFranquicias " . implode(",", $request->all())
					);
			}
		}

		$result = DB::select('EXEC dbo.[WEB_FRANQUICIAS_ACTUALIZAR_PEDIDO_MEDIO_DE_PAGO] ?, ?', [$id_pedido, self::ID_MEDIO_PAGO]);

		$my_query = "user_id=" . $user_id . " id_pedido=" . $id_pedido . "id_estado_pedido=" . implode(",", $in_id_estado_pedido);
		$request->merge(['my_query' => $my_query]);

		$method_get = $request->isMethod('get');

		$mp_status = "";
		$mp_collection_id = "";
		$mp_collection_status = "";
		$mp_payment_id = 0;

		if ($method_get) {
			$mp_status = (isset($_GET["collection_status"])) ? $_GET["collection_status"] : "";
			$mp_collection_id = (isset($_GET["collection_id"])) ? $_GET["collection_id"] : "";
			$mp_collection_status = (isset($_GET["collection_status"])) ? $_GET["collection_status"] : "";
			$mp_payment_id = (isset($_GET["payment_id"])) ? $_GET["payment_id"] : "";
		} else {
			$mp_status = (isset($_POST["payment_status"])) ? $_POST["payment_status"] : "";
			$mp_collection_id = (isset($_POST["collection_id"])) ? $_POST["collection_id"] : "";
			$mp_collection_status = (isset($_POST["collection_status"])) ? $_POST["collection_status"] : "";
			$mp_payment_id = (isset($_POST["payment_id"])) ? $_POST["payment_id"] : "";
		}

		$pedido = $this->getDataPedido($pedidosCheckout, $request, $mp_status);
		$pedido->msg = ($mp_status == "" ? "La acci&oacute;n solicitada es incorrecta." : $pedido->msg);
		$this->_comunesController->auditar($request, Auth::user()->id, "created", "MercadoPagoController\\paymentCallbackFranquicias" . "" . ' ",{" msg ":"' . (($pedido->isOk == false) ? "Pedido id(" . $id_pedido . ") FALSE" : "Pedido id(" . $id_pedido . ") OK!") . '"}'); // kb-168 - add line

		// ---------------------------------- lo saco de la lista de sospechosos
		$filtros = "@pEXTERNAL_REFERENCE = '" . $request->all()['external_reference'] . "'";
		$qsql = "exec dbo.[WEB_MERCADOPAGO_DELETE] " . $filtros;
		$result = DB::select($qsql);
		// ----------------------------------

		if ($pedido->isOk == false) {
			return view('mercadopago.error', ["error" => true, "msg" => $pedido->msg, 'modals' => $this->_comunesController->getModals(), 'extra' => $extra]);
		}
		$qsql = "exec dbo.[grabaIncidente] @DESC_PASO = 'log_confirmarEnvio', @DATO = 'Funcion MercadoPagoController/paymentCallbackFranquicias - msg : " . (($pedido->isOk == false) ? " Pedido id(" . $id_pedido . ") FALSE" : "Pedido id(" . $id_pedido . ") OK!") . "'";
		$result = DB::statement($qsql);
		// $id_pedido = $pedido->id; kb-164 - comment.

		$mp_status_array = explode(",", $mp_status);
		$mp_collection_id_array = explode(",", $mp_collection_id);
		$mp_collection_status_array = explode(",", $mp_collection_status);
		$mp_payment_id_array = explode(",", $mp_payment_id);

		//si existe al menos un medio de pago en la url rechazado, se rechaza la operación
		foreach ($mp_status_array as $mp_status_element) {
			if ($mp_status_element != "approved") {
				$result = DB::select('EXEC dbo.[WEB_FRANQUICIAS_ACTUALIZAR_PEDIDO_ESTADO] ?, ?, ?', [$id_pedido, $this->_estado_pedido_rechazado, Auth::user()->id]);

				return view('mercadopago.status', ["error" => true, "msg" => " Pago rechazado.", 'modals' => $this->_comunesController->getModals()]);
			}
		}
		$monto = $pedido->monto;
		$numero_oferta = $pedido->numero_oferta;
		$request_MP = ($request->isMethod('post')) ? $_POST : $_GET;
		$fullUrl = $request->fullUrl();
		/****ESTADOS envio-11 pedido-5****/
		$result = DB::select('EXEC dbo.[WEB_FRANQUICIAS_ACTUALIZAR_PEDIDO_ESTADO] ?, ?, ?', [$id_pedido, $this->_estado_pedido_aceptado, Auth::user()->id]);
		$envios = DB::select('EXEC dbo.[WEB_FRANQUICIAS_RECUPERAR_ENVIOS_xPedido] ?', [$id_pedido]);
		foreach ($envios as $envio) {
			//tambien puedo hacer un uppdate para todos los envios del pedido
			$result = DB::select('EXEC dbo.[WEB_FRANQUICIAS_ACTUALIZAR_ENVIOS_ESTADO] ?, ?', [$envio->id, $this->_estado_envio_pagado]);
		}

		//ahora deberíamos armar una nueva estructura con los datos a enviar
		$datos = array(
			"nroCliente" => Auth::user()->nrocliente ?: $idCliente,
			"detalle" => array()
		);


		for ($i = 0; $i < count($mp_status_array); $i++) {
			$intentos = 0;

			do {
				$intentos++;

				$payment = $this->getPagosRecibidosPorPaymentID($mp_payment_id_array[$i]);
				$array_payment = (array) $payment;

				if (empty($array_payment) == true) {
					sleep(3);
				}

			} while (empty($array_payment) && $intentos < 2);

			if (empty($array_payment) == true) {
				$this->______auditarMercadoPago("fn: paymentCallbackFranquicias(line: " . __LINE__ . ") - empty array from MP");
				return 'empty array from MP';
			}

			$detalle = array(
				"importeAModificar" => $array_payment[0]->transaction_amount,
				"signo" => "+",
				"codigoTarjeta" => 90,
				"nroCupon" => $array_payment[0]->id,
				"fechaCupon" => date('Ymd')
			);

			array_push($datos['detalle'], $detalle);

			$insertMercadoPago = $this->insertMercadoPago(
				$request_MP,
				$numero_oferta,
				$id_pedido,
				$method_get,
				$fullUrl,
				'',
				(int) $mp_payment_id_array[$i],
				(int) $mp_collection_id_array[$i],
				$mp_status_array[$i],
				$mp_collection_status_array[$i]
			);

			$this->______auditarMercadoPago("fn: paymentCallbackFranquicias(line: " . __LINE__ . ") - array insertMercadoPago: " . json_encode($insertMercadoPago));

			if ($insertMercadoPago[0]->ERROR != "0")
				return 'error';
		}
		$this->______auditarMercadoPago("fn: paymentCallbackFranquicias(line: " . __LINE__ . ") - ENVIADO A SAP: " . json_encode($datos));

		// si en la tabla de mercado pago el campo sap es igual a cero, ejecuto pago
		$selectParametros = " @p_payment_id = " . $mp_payment_id_array[0] . "";
		// dd('antes de ejecutar pago');
		if ($esRecupero == null) {
			return $this->ejecutarPagoFranquicias(
				$idCliente,
				$id_pedido,
				$monto,
				$request,
				$pedidosCheckout,
				$request_MP,
				$extra,
				$datos
			);
		} else {
			return $this->ejecutarPagoFranquiciasRecupero(
				$idCliente,
				$id_pedido,
				$monto,
				$request,
				$pedidosCheckout,
				$request_MP,
				$extra,
				$datos
			);
		}
	}
	// end fn - paymentCallbackRecupero.
	private function getDataPedido($pedidosCheckout, $request, $mp_payment_status)
	{
		//$this->______auditarMercadoPago( "getDataPedido" );
		$data = new \stdclass();
		$data->msg = "";
		$reintentar = '&nbsp;<input type="button" value="Reintentar" onclick="location.reload();" style="width: 100px; height: 30px; background: #0064b4; color: #ffffff;cursor: pointer; border: 0px; font-weight:normal;" />';
		$reintentarPedido = '&nbsp;<input type="button" value="Reintentar" onclick="document.getElementById(\'formulariopayment\').submit();" style="width: 100px; height: 30px; background: #0064b4; color: #ffffff;cursor: pointer; border: 0px; font-weight:normal;" />';
		$data->isOk = false; 								// kb-168 - add line.
		if (($mp_payment_status == ""))
			return $data; 	// kb-168 - add line.
		if (isset($pedidosCheckout[0])) {
			$data->id = $pedidosCheckout[0]->id;
			$data->monto = (float) trim($pedidosCheckout[0]->monto);
			$data->numero_oferta = $pedidosCheckout[0]->numero_oferta;
			$data->isOk = true;
			//$this->______auditarMercadoPago( "fn: getDataPedido(line: " . __LINE__ . ") - id = " . $data->id . " - monto = " . $data->monto . " - numero_oferta = " . $data->numero_oferta );		
		} else {
			$this->errorMercadoPago($request, "pedido", "ejecucionDePago");
			$data->msg = 'No se pudo procesar la operación (#2). Por favor, pulsa reintentar. ' . $reintentarPedido;
			$data->msg .= ' Si el problema persiste contactanos.';
			$data->isOk = false;
			return $data;
		}

		if ($data->monto == 0) {
			$this->errorMercadoPago($request, "monto", "ejecucionDePago");
			$data->msg = 'No se pudo procesar la operación (#1). Por favor, pulsa reintentar. ' . $reintentar;
			$data->msg .= ' Si el problema persiste contactanos.';
			$data->isOk = false;
		}

		return $data;
	}
	// end fn - getDataPedido.

	private function insertMercadoPago($POST, $numero_oferta, $pedido_id, $method_get, $fullUrl, $status_mensaje = "", $mp_payment_id = null, $mp_collection_id = null, $mp_status = null, $mp_collection_status = null)
	{

		$this->______auditarMercadoPago("insertMercadoPago");
		$data = $this->getDataMercadoPago($POST, $method_get, $fullUrl, $mp_payment_id, $mp_collection_id, $mp_status, $mp_collection_status);

		$this->______auditarMercadoPago("comienza insertMercadoPago - arma insertParametros");

		$msg = ($method_get) ? "" : $status_mensaje;

		$merchant_order_id = $data->merchant_order_id ? $data->merchant_order_id : 0;

		$insertParametros = "";
		$insertParametros .= " @p_preference_id = '" . $data->preference_id . "',";
		$insertParametros .= " @p_external_reference = '" . $data->external_reference . "',";
		$insertParametros .= " @p_back_url = '" . $data->back_url . "',";
		$insertParametros .= " @p_payment_id =  " . $data->payment_id . ",";
		$insertParametros .= " @p_payment_status = '" . $data->payment_status . "',";
		$insertParametros .= " @p_payment_status_detail = '" . $data->payment_status_detail . "',";
		$insertParametros .= " @p_merchant_order_id =  " . $merchant_order_id . ",";
		$insertParametros .= " @p_processing_mode = '" . $data->processing_mode . "',";
		$insertParametros .= " @p_merchant_account_id =  " . $data->merchant_account_id . " ,";
		$insertParametros .= " @p_numero_oferta = '" . $numero_oferta . "',";
		$insertParametros .= " @p_pedido_id =  " . $pedido_id . ",";
		$insertParametros .= " @p_status_mensaje = '" . $msg . "'";

		$this->______auditarMercadoPago("fn: insertMercadoPago(line: " . __LINE__ . ") - insertParametros = " . $insertParametros);

		$insertMercadoPago = DB::select("exec dbo.WEB_MERCADOPAGO_INSERT " . $insertParametros);

		$this->______auditarMercadoPago("fin insertMercadoPago");

		//dd($data, $insertParametros);

		return $insertMercadoPago;
	}
	// end fn - insertMercadoPago.

	private function getDataMercadoPago($req, $method_get, $fullUrl, $mp_payment_id, $mp_collection_id, $payment_status, $collection_status)
	{
		$this->______auditarMercadoPago("getDataMercadoPago");
		/* 
			Hay que ver si es get o post ya que si es get no existe algunos nombres como tal. 

			Esto es porque cuando hice la prueba de manera mobile, no abre un popup/modal _
			va a la pagina de mercadopago y cuando vuelve es mediante un get con todos _ 
			los datos en la url.
		*/

		$mensaje = " DATOS getDataMercadoPago:";
		$mensaje .= " preference_id: " . (isset($req["preference_id"]) ? $req["preference_id"] : 'vacio');
		$mensaje .= " external_reference: " . (isset($req["external_reference"]) ? $req["external_reference"] : 'vacio');
		$mensaje .= " method_get: " . $method_get;
		$mensaje .= " fullUrl: " . $fullUrl;
		$mensaje .= " back_url: " . (isset($req["back_url"]) ? $req["back_url"] : 'vacio');
		$mensaje .= " mp_collection_id: " . $mp_collection_id;
		$mensaje .= " mp_payment_id: " . $mp_payment_id;
		$mensaje .= " collection_status: " . $collection_status;
		$mensaje .= " payment_status: " . $payment_status;
		$mensaje .= " payment_type: " . (isset($req["payment_type"]) ? $req["payment_type"] : 'vacio');
		$mensaje .= " payment_status_detail: " . (isset($req["payment_status_detail"]) ? $req["payment_status_detail"] : 'vacio');
		$mensaje .= " merchant_order_id: " . (isset($req["merchant_order_id"]) ? $req["merchant_order_id"] : 'vacio');
		$mensaje .= " processing_mode: " . (isset($req["processing_mode"]) ? $req["processing_mode"] : 'vacio');
		$mensaje .= " merchant_account_id: " . (isset($req["merchant_account_id"]) ? $req["merchant_account_id"] : 'vacio');

		$this->______auditarMercadoPago("getDataMercadoPago con variables: " . $mensaje);

		$data = new \stdclass();
		$data->preference_id = isset($req["preference_id"]) ? $req["preference_id"] : '';
		$data->external_reference = isset($req["external_reference"]) ? $req["external_reference"] : '';
		$data->back_url = ($method_get) ? $fullUrl : (isset($req["back_url"]) ? $req["back_url"] : '');
		$data->payment_id = ($method_get) ? $mp_collection_id : $mp_payment_id;
		$data->payment_status = ($method_get) ? $collection_status : $payment_status;

		$req_payment_type = isset($req["payment_type"]) ? $req["payment_type"] : '';
		$req_payment_status_detail = isset($req["payment_status_detail"]) ? $req["payment_status_detail"] : '';

		$data->payment_status_detail = ($method_get) ? $req_payment_type : $req_payment_status_detail;

		$data->merchant_order_id = isset($req["merchant_order_id"]) ? $req["merchant_order_id"] : '';
		$data->processing_mode = isset($req["processing_mode"]) ? $req["processing_mode"] : '';

		$req_merchant_account_id = isset($req["merchant_account_id"]) ? $req["merchant_account_id"] : '';

		if ($req_merchant_account_id == 'null' || $req_merchant_account_id == '')
			$data->merchant_account_id = 0;
		else
			$data->merchant_account_id = $req_merchant_account_id;

		$this->______auditarMercadoPago("fin getDataMercadoPago" . json_encode($data));

		return $data;
	}
	// end fn - getDataMercadoPago.

	private function ejecutarPagoRecupero($idCliente, $id_pedido, $monto, $request, $pedidosCheckout, $POST, $extra, $datos)
	{
		$res_ws = $this->getDataWsActualizarSaldo($datos);

		$this->______auditarMercadoPago("fn: ejecutarPagoRecupero(line: " . __LINE__ . ") - cod = " . $res_ws["cod"]);

		$qsql = "exec dbo.[grabaIncidente] @DESC_PASO = 'log_confirmarEnvio', @DATO = 'Funcion MercadoPagoController/paymentCallback - fn: ejecutarPagoRecupero(line: " . __LINE__ . ") - cod = " . $res_ws["cod"] . " nroOrdenPedido: " . $id_pedido . "'";
		$result = DB::select($qsql);


		if ($res_ws["cod"] == 0) {
			$resOk = [
				"error" => false,
				"msg" => "Se acredito el pago, procesando pedido." . $res_ws["cod"],
				'modals' => $this->_comunesController->getModals(),
				'extra' => $extra
			];

			for ($i = 0; $i < count($datos['detalle']); $i++) {
				$this->updateMercadoPago($datos['detalle'][$i]["nroCupon"], $status_mensaje = "");
			}
			$this->paymentRecupero($extra);
			return;
			// return view('mercadopago.status', $resOk);
		}

		/////////////////////////
		$estadoInicial = EstadosPedidosController::getEstadoPedidoId('payment_decidir');
		$estadoPagoSaldo = EstadosPedidosController::getEstadoPedidoId('payment_saldo');
		$estadoPedidoAceptado = EstadosPedidosController::getEstadoPedidoId('accepted');

		$estadoEnvioPagado = EstadosEnviosController::getEstadoEnvioId('paid_out');

		if ($res_ws['cod'] != 0) { //hubo un error en actualizar saldo

			Pedidos::where('id_user', Auth::user()->id)
				->where('id', $id_pedido)
				->update(['actualizar_saldo' => '1']);

			$resError = [
				"error" => true,
				"msg" => 'Por favor, para concluir te pedimos que confirmes la operación desde <a href= "' . route('envio') . '"> aquí</a>',
				'modals' => $this->_comunesController->getModals(),
				'extra' => $extra
			];

			// return view('mercadopago.status', $resOk);
			$this->paymentRecupero($extra);
			return;

		}
		/////////////////////////

		Pedidos::where('id_user', Auth::user()->id)
			->where('id', $id_pedido)
			->update(['id_estado_pedido' => $this->_estado_pedido_cancelado]);

		$insert_pedido_historial = ['id_pedido' => $id_pedido, 'id_user' => Auth::user()->id, 'id_estado_pedido' => $this->_estado_pedido_cancelado];

		$id = DB::table('pedidos_historial')->insertGetId($insert_pedido_historial);

		$msg = 'MercadoPago - ejecucionDePago - Error Saldo - ' . $res_ws["cod"] . ' ' . $res_ws["msg"] . ' - monto:' . $monto . ' pedido:' . $id_pedido . ' - Se cancelo el pago.';
		$this->errorMercadoPago($request, "Error Respuest payment - cancelacion de pago", "ejecucionDePago", $msg);

		$cc = $this->_comunesController->obtenerEmail();
		\Mail::to($cc)->send(new PagoCanceladoMail(Auth::user(), $id_pedido));

		$resError = [
			"error" => true,
			"msg" => 'Se ha producido un error, cancelamos el pago realizado.',
			'modals' => $this->_comunesController->getModals(),
			'extra' => $extra
		];

		//
		// return view('mercadopago.status', $resError);
		$this->paymentRecupero($extra);
		return;

	}
	// end fn - ejecutarPago.
	private function ejecutarPago($idCliente, $id_pedido, $monto, $request, $pedidosCheckout, $POST, $extra, $datos, $dobleClick = false)
	{
		//$this->______auditarMercadoPago( "ejecutarPago" );
		// echo('entro');
		// vieja estructura de datos
		// $datos = array(
		// 	"nroCliente" 		=> $idCliente,
		// 	"importeAModificar" => trim($pedidosCheckout[0]->monto),
		// 	"signo" 			=> "+",
		// 	"codigoTarjeta"		=> (int)$pedidosCheckout[0]->id_medios_de_pagos,
		// 	"nroCupon" 			=> (($request->isMethod('get')) ? $POST["collection_id"] : $POST["payment_id"]),
		// 	"fechaCupon" => date('Ymd')
		// );

		// dd($datos);
		// dd($res_ws);
		if ($dobleClick) {
			$res_ws["cod"] = 0;
			// CustomLogger::logError(13, 'entro por doble click, no llamo a actualizar saldo');
		} else {
			$res_ws = $this->getDataWsActualizarSaldo($datos);
			// CustomLogger::logError(13, 'llamada convencional'. $res_ws["cod"].$res_ws["msg"]);
		}
		$this->______auditarMercadoPago("fn: ejecutarPago(line: " . __LINE__ . ") - cod = " . $res_ws["cod"]);

		$qsql = "exec dbo.[grabaIncidente] @DESC_PASO = 'log_confirmarEnvio', @DATO = 'Funcion MercadoPagoController/paymentCallback - fn: ejecutarPago(line: " . __LINE__ . ") - cod = " . $res_ws["cod"] . " nroOrdenPedido: " . $id_pedido . "'";
		$result = DB::statement($qsql);

		if ($res_ws["cod"] == 0) {
			$resOk = [
				"error" => false,
				"msg" => "Se acredito el pago, procesando pedido." . $res_ws["cod"],
				'modals' => $this->_comunesController->getModals(),
				'extra' => $extra
			];

			for ($i = 0; $i < count($datos['detalle']); $i++) {
				$this->updateMercadoPago($datos['detalle'][$i]["nroCupon"], $status_mensaje = "");
			}

			return view('mercadopago.status', $resOk);
		}

		/////////////////////////
		$estadoInicial = EstadosPedidosController::getEstadoPedidoId('payment_decidir');
		$estadoPagoSaldo = EstadosPedidosController::getEstadoPedidoId('payment_saldo');
		$estadoPedidoAceptado = EstadosPedidosController::getEstadoPedidoId('accepted');

		$estadoEnvioPagado = EstadosEnviosController::getEstadoEnvioId('paid_out');

		if ($res_ws['cod'] != 0) { //hubo un error en actualizar saldo

			Pedidos::where('id_user', Auth::user()->id)
				->where('id', $id_pedido)
				->update(['actualizar_saldo' => '1']);

			$resError = [
				"error" => true,
				"msg" => 'Por favor, para concluir te pedimos que confirmes la operación desde <a href= "' . route('envio') . '"> aquí</a>',
				'modals' => $this->_comunesController->getModals(),
				'extra' => $extra
			];

			return view('mercadopago.status', $resError);
		}
		/////////////////////////

		Pedidos::where('id_user', Auth::user()->id)
			->where('id', $id_pedido)
			->update(['id_estado_pedido' => $this->_estado_pedido_cancelado]);

		$insert_pedido_historial = ['id_pedido' => $id_pedido, 'id_user' => Auth::user()->id, 'id_estado_pedido' => $this->_estado_pedido_cancelado];

		$id = DB::table('pedidos_historial')->insertGetId($insert_pedido_historial);

		$msg = 'MercadoPago - ejecucionDePago - Error Saldo - ' . $res_ws["cod"] . ' ' . $res_ws["msg"] . ' - monto:' . $monto . ' pedido:' . $id_pedido . ' - Se cancelo el pago.';
		$this->errorMercadoPago($request, "Error Respuest payment - cancelacion de pago", "ejecucionDePago", $msg);

		$cc = $this->_comunesController->obtenerEmail();
		\Mail::to($cc)->send(new PagoCanceladoMail(Auth::user(), $id_pedido));

		$resError = [
			"error" => true,
			"msg" => 'Se ha producido un error, cancelamos el pago realizado.',
			'modals' => $this->_comunesController->getModals(),
			'extra' => $extra
		];

		return view('mercadopago.status', $resError);
	}
	// end fn - ejecutarPago.
	private function ejecutarPagoFranquicias($idCliente, $id_pedido, $monto, $request, $pedidosCheckout, $POST, $extra, $datos)
	{
		$res_ws = $this->getDataWsActualizarSaldo($datos); // llama al ws de alctualizar el saldo
		$this->______auditarMercadoPago("fn: ejecutarPagoFranquicias(line: " . __LINE__ . ") - cod = " . $res_ws["cod"]);

		$qsql = "exec dbo.[grabaIncidente] @DESC_PASO = 'log_confirmarEnvio', @DATO = 'Funcion MercadoPagoController/paymentCallback - fn: ejecutarPagoFranquicias(line: " . __LINE__ . ") - cod = " . $res_ws["cod"] . " nroOrdenPedido: " . $id_pedido . "'";
		$result = DB::statement($qsql);

		if ($res_ws["cod"] == 0) {
			$resOk = [
				"error" => false,
				"msg" => "Se acredito el pago, procesando pedido." . $res_ws["cod"],
				'modals' => $this->_comunesController->getModals(),
				'extra' => $extra,
				'idPedido' => $id_pedido
			];

			for ($i = 0; $i < count($datos['detalle']); $i++) {
				$this->updateMercadoPago($datos['detalle'][$i]["nroCupon"], $status_mensaje = "");
			}

			return view('mercadopago.status', $resOk);
		}
		// dd( $pedidosCheckout, $datos);

		/////////////////////////
		// $estadoInicial = EstadosPedidosController::getEstadoPedidoId( 'payment_decidir' );
		// $estadoPagoSaldo = EstadosPedidosController::getEstadoPedidoId( 'payment_saldo' );
		// $estadoPedidoAceptado = EstadosPedidosController::getEstadoPedidoId( 'accepted' );
		// $estadoEnvioPagado = EstadosEnviosController::getEstadoEnvioId( 'paid_out' );

		if ($res_ws['cod'] != 0) { //hubo un error en actualizar saldo
			$result = DB::select('EXEC dbo.[WEB_FRANQUICIAS_ACTUALIZAR_PEDIDO_ACTUALIZAR_SALDO] ?, ?', [$id_pedido, 1]);

			// Pedidos::where( 'id_user', Auth::user()->id)
			// 	->where('id', $id_pedido )
			// 	->update(['actualizar_saldo'=> '1']);

			$resError = [
				"error" => true,
				"msg" => 'Por favor, para concluir te pedimos que confirmes la operación desde <a href= "' . route('envio') . '"> aquí</a>',
				'modals' => $this->_comunesController->getModals(),
				'extra' => $extra,
				'idPedido' => $id_pedido
			];

			return view('mercadopago.status', $resError);
		}
		/////////////////////////
		$result = DB::select('EXEC dbo.[WEB_FRANQUICIAS_ACTUALIZAR_PEDIDO_ESTADO] ?, ?, ?', [$id_pedido, $this->_estado_pedido_cancelado, Auth::user()->id]);

		$msg = 'MercadoPago - ejecucionDePagoFranquicias - Error Saldo - ' . $res_ws["cod"] . ' ' . $res_ws["msg"] . ' - monto:' . $monto . ' pedido:' . $id_pedido . ' - Se cancelo el pago.';
		$this->errorMercadoPago($request, "Error Respuest payment - cancelacion de pago", "ejecucionDePagoFranquicias", $msg);

		$cc = $this->_comunesController->obtenerEmail();
		\Mail::to($cc)->send(new PagoCanceladoMail(Auth::user(), $id_pedido));

		$resError = [
			"error" => true,
			"msg" => 'Se ha producido un error, cancelamos el pago realizado.',
			'modals' => $this->_comunesController->getModals(),
			'extra' => $extra,
			'idPedido' => $id_pedido
		];

		return view('mercadopago.status', $resError);
	}
	private function ejecutarPagoFranquiciasRecupero($idCliente, $id_pedido, $monto, $request, $pedidosCheckout, $POST, $extra, $datos)
	{
		$res_ws = $this->getDataWsActualizarSaldo($datos); // llama al ws de alctualizar el saldo

		$this->______auditarMercadoPago("fn: ejecutarPagoFranquicias(line: " . __LINE__ . ") - cod = " . $res_ws["cod"]);

		$qsql = "exec dbo.[grabaIncidente] @DESC_PASO = 'log_confirmarEnvio', @DATO = 'Funcion MercadoPagoController/paymentCallback - fn: ejecutarPagoFranquicias(line: " . __LINE__ . ") - cod = " . $res_ws["cod"] . " nroOrdenPedido: " . $id_pedido . "'";
		$result = DB::statement($qsql);

		if ($res_ws["cod"] == 0) {
			// $resOk = [ 
			// 	"error" => false, 
			// 	"msg" => "Se acredito el pago, procesando pedido." . $res_ws["cod"], 
			// 	'modals' => $this->_comunesController->getModals(), 
			// 	'extra' => $extra,
			// 	'idPedido' => $id_pedido
			// ];

			for ($i = 0; $i < count($datos['detalle']); $i++) {
				$this->updateMercadoPago($datos['detalle'][$i]["nroCupon"], $status_mensaje = "");
			}
			$this->paymentFranquiciasRecupero($id_pedido);
			// return view('mercadopago.status', $resOk);
		}

		if ($res_ws['cod'] != 0) { //hubo un error en actualizar saldo
			$result = DB::select('EXEC dbo.[WEB_FRANQUICIAS_ACTUALIZAR_PEDIDO_ACTUALIZAR_SALDO] ?, ?', [$id_pedido, 1]);
			// 	"error" => true, 

			$this->paymentFranquiciasRecupero($id_pedido);
			// return view('mercadopago.status', $resError);	
		}
		/////////////////////////
		$result = DB::select('EXEC dbo.[WEB_FRANQUICIAS_ACTUALIZAR_PEDIDO_ESTADO] ?, ?, ?', [$id_pedido, $this->_estado_pedido_cancelado, Auth::user()->id]);

		$msg = 'MercadoPago - ejecucionDePagoFranquicias - Error Saldo - ' . $res_ws["cod"] . ' ' . $res_ws["msg"] . ' - monto:' . $monto . ' pedido:' . $id_pedido . ' - Se cancelo el pago.';
		$this->errorMercadoPago($request, "Error Respuest payment - cancelacion de pago", "ejecucionDePagoFranquicias", $msg);

		$cc = $this->_comunesController->obtenerEmail();
		\Mail::to($cc)->send(new PagoCanceladoMail(Auth::user(), $id_pedido));

		$this->paymentFranquiciasRecupero($id_pedido);

		// return view('mercadopago.status', $resError);
	}
	// end fn - ejecutarFranquicias.
	public function getDataWsActualizarSaldo($datos)
	{
		//$this->______auditarMercadoPago( "getDataWsActualizarSaldo" );

		$url = WSController::getWS('actualizarSaldo');
		$clienteWS = new WSController();
		$json = $clienteWS->clientMetod($url, $datos, "POST");
		$resp = json_decode($json, true);

		//dd($datos, $resp);

		$this->______auditarMercadoPago("fn: getDataWsActualizarSaldo(line: " . __LINE__ . ") - url = " . $url . " - nroCliente = " . $datos["nroCliente"]);
		//dd( $datos, $resp );
		return $resp;
	}
	// end fn - getDataWsActualizarSaldo.

	private function pagoRechazado($id_pedido)
	{
		//$this->______auditarMercadoPago( "pagoRechazado" );
		Pedidos::where('id_user', Auth::user()->id)
			->where('id_estado_pedido', $this->_estado_pago_mercadopago)
			->update(['id_estado_pedido' => $this->_estado_pedido_rechazado]);

		$insert_pedido_historial = [
			'id_pedido' => $id_pedido,
			'id_user' => Auth::user()->id,
			'id_estado_pedido' => $this->_estado_pedido_rechazado
		];

		$id = DB::table('pedidos_historial')->insertGetId($insert_pedido_historial);

		//$this->______auditarMercadoPago( "fn: pagoRechazado(line: " . __LINE__ . ") - _estado_pago_mercadopago = ". $this->_estado_pago_mercadopago . " - _estado_pedido_rechazado = " . $this->_estado_pedido_rechazado );

		return view('mercadopago.status', ["error" => true, "msg" => " Pago rechazado.", 'modals' => $this->_comunesController->getModals()]);
	}
	// end fn - pagoRechazado

	public function errorMercadoPago($request, $comp = '', $metodo = '', $msg = '')
	{
		//$this->______auditarMercadoPago( "errorMercadoPago" );		
		$msg = ($msg == '') ? 'MercadoPago - ejecucionDePago - Error al obtener ' . $comp : $msg;
		$subj = "Error al obtener " . $comp;

		CustomLogger::logError(31, $msg);
		//\Mail::to( $this->_mail_error )->cc( $this->_mail_error_cc )->send(new ErrorMail(Auth::user(), $msg, $subj));							
		$this->_comunesController->auditar($request, Auth::user()->id, "created", "MercadoPagoController\\" . $metodo . ' ",{" msg ":"' . $msg . '"}');
	}
	// end fn - errorMercadoPago
	private function errorPreimposicion($msg, $subj, $request, $user, $usu_id)
	{
		//$this->______auditarMercadoPago( "errorPreimposicion" );				
		$param_4 = "MercadoPagoController\\paymentCallback";
		CustomLogger::logError(32, $msg);
		//\Mail::to( $this->_mail_error )->cc( $this->_mail_error_cc )->send(new ErrorMail($user, $msg, $subj));
		$this->_comunesController->auditar($request, $usu_id, "payment", $param_4, '{"user_id":"' . $usu_id . '"," error": "" ,"msg":"' . $msg . '"}');
	}
	// end fn - errorPreimposicion
	public function payment(Request $request)
	{ // Se saco de PedidosController
		//$this->______auditarMercadoPago( "payment" );		
		// NOTA..
		// _ 1ero. se ejecuta paymentCallback que si da ok se llama la vista mercadopago.status, 
		// _ donde dispone de una llamada javascript para ejecutar esta funcion, mediante la ruta 
		// _ mercadopago/payment.
		//
		// dd($request->all());

		// if($request->datoExtra == 'franquicia'){
		// 	$this->paymentFranquicias($request);
		// 	return;
		// }
		// CustomLogger::logError(63, 'entro a payment');
		$exist_envio_pudo = 0; // kb-164 - add line.
		if (Auth::user()->id) {
			$estadoPedidoNotificado = EstadosPedidosController::getEstadoPedidoId('notified');
			$estadoPedidoFacturado = EstadosPedidosController::getEstadoPedidoId('invoiced');
			$usu_id = Auth::user()->id;
			$user = Auth::user();
			$objCom = new comunesController();
			//$usuarioPadre = $objCom->devolverPadreWS();
			$usuarioPadre = $objCom->devolverDomicilioNewPadre();
			$idCliente = $usuarioPadre->extradata->nroCliente;
			$pedidos = Pedidos::where('id_user', Auth::id())
				->whereIn('id_estado_pedido', [$this->_estado_pago_mercadopago, $this->_estado_pedido_aceptado])
				->orderBy('id', 'DESC')->limit(1)->get();


			$this->______auditarMercadoPago("fn: payment(line: " . __LINE__ . ") - _estado_pago_mercadopago = " . $this->_estado_pago_mercadopago . " - _estado_pedido_aceptado = " . $this->_estado_pedido_aceptado);

			if (count($pedidos) > 0) {

				$envios = Envios::whereIn('id_estado', [$this->_estado_envio_pagado])
					->where('id_pedido', $pedidos[0]->id)
					->where('id_user', Auth::user()->id)
					->orderBy('id', 'DESC')->get();


				/*$envios = Envios::
					orderBy('id', 'DESC')->limit(3)->get();   */
				$this->______auditarMercadoPago("fn: payment(line: " . __LINE__ . ") - id_pedido = " . $pedidos[0]->id . " - _estado_envio_pagado = " . $this->_estado_envio_pagado . " - Encontro Pedido");
			} else {
				$this->______auditarMercadoPago("fn: payment(line: " . __LINE__ . ") - No Encontro Pedido - id_user = " . Auth::id());
				if ($request->datoExtra != 'oficio') {
					return redirect('/mis-envios')->with('warning', 'Se ha producido un error, no tiene pedidos pendientes de pago.');
				} else {
					return redirect('/oficiosjudiciales')->with('warning', 'Se ha producido un error, no tiene pedidos pendientes de pago.');
				}

			}

			foreach ($envios as $envio) {
				$newPedido = new PedidosHistorial;
				$newPedido->id_pedido = $envio->id_pedido;
				$newPedido->id_user = Auth::user()->id;
				$newPedido->id_estado_pedido = $this->_estado_pedido_aceptado;
				$newPedido->id_envio = $envio->id;
				$newPedido->save();
				// $qsql = "exec dbo.[grabaIncidente] @DESC_PASO = 'log_confirmarEnvio', @DATO = 'Funcion MecardoPago/ payment - Ingresando a la funcion - nroOrdenPedido: ".$envio->id_pedido."'";
				// $result = DB::statement($qsql);
			}

			$criterio_sucursal = Session::get('criterio_sucursal');
			$criterio_provincia = Session::get('criterio_provincia');
			Session::forget('criterio_sucursal');
			Session::forget('criterio_provincia');

			if (isset($envios[0])) {
				$this->______auditarMercadoPago("fn: payment(line: " . __LINE__ . ") - Encontro Envio/s - id_pedido = " . $pedidos[0]->id);
				$payment = new PedidosController();
				$req = new Request();

				if ($payment->PedidoSIE($envios)) {
					$req->merge([
						'tipoPedido' => 'SIE',
						'_token' => $request->_token,
						'_method' => 'formulariosaldo',
						'id_pedido' => $pedidos[0]->id //$request->id_pedido
					]);

					return $payment->paymentSIE($req);
				} else {
					$lista = $this->generarPreimposicion($envios, $request->datoExtra);

				}

			} else {
				// genero esta condicion porque los pedidos de saldo no tienen envios
				if ($pedidos[0]->tipo_saldo == null) {
					$this->______auditarMercadoPago("fn: payment(line: " . __LINE__ . ") - No Encontro Envio/s - id_pedido = " . $pedidos[0]->id);

					if ($request->datoExtra == 'error') {
						return redirect('/message-home');
					}
					if ($request->datoExtra == 'sfran') {
						return redirect('/franquicias/pendientes');
					}
					if ($request->datoExtra == 'oficio') {
						return redirect('/oficiosjudiciales')->with('warning', 'Se ha producido un error, no tiene pedidos pendientes de pago.');

					}
					if ($request->datoExtra == 'sie') {
						return redirect('/serviciosPostalesListado')->with('warning', 'Se ha producido un error, no tiene pedidos pendientes de pago.');
					} else {
						return redirect('/mis-envios')->with('warning', 'Se ha producido un error, no tiene pedidos pendientes de pago.');
					}

				} else {
					return redirect('/message-home');
				}


			}
			// dd($lista);
			if (isset($lista)) {
				$ws = new WSController();
				$url = WSController::getWS('preimponer');
				$tns = array();
				$enviosProcesadosError = array();

				// $qsql = "exec dbo.[grabaIncidente] @DESC_PASO = 'log_confirmarEnvio', @DATO = 'Funcion MecardoPago/payment - servicio: ". $url . " - nroOferta: " . $lista[ "nroOferta" ] . " - nroOrdenPedido: " . $lista[ "nroOrdenPedido" ] . " - nroCliente: " . $lista[ "nroCliente" ] ."'";
				// $result = DB::statement($qsql);
				//dd("lista que se va a confirmar: \n", $lista);

				///// 15/06/21 -> jroclaw -> grabaIncidente //
				if ($this->validarNroPosicion($lista)) {
					// dd($lista);
					$result = $ws->clientMetodPost($url, $lista);

					$resultArray = json_decode($result);
					//dd($resultArray);

					//dd($url, $lista,$resultArray);

					// $qsql = "exec dbo.[grabaIncidente] @DESC_PASO = 'log_confirmarEnvio', @DATO = 'cod: ". $resultArray->cod . " msg: " .$resultArray->msg ." nroOrdenPedido: ".$lista['nroOrdenPedido']."'";

					// $result = DB::statement($qsql);
					if ($resultArray->cod != 1) {
						//dd("llamar a [dbo].[WEB_PICKUP_UPDATE]", $lista['listaImposiciones'][0]['logistica'], $request->all(), $lista); //no esta yendo

						// --------------------------------------
						$filtros = "@p_id_user = '" . Auth::user()->id . "'";
						$filtros .= ", @p_numero_oferta = '" . $lista["nroOferta"] . "'";
						$filtros .= ", @p_id_pedido = '" . $lista["nroOrdenPedido"] . "'";

						// ---------------------------------

						$qsql = "exec dbo.[WEB_PICKUP_UPDATE] " . $filtros;
						$result = DB::select($qsql);
						// break;
					}
				} else {
					// Manejar el caso en que algún envío no tenga nroPosicion asignado
					CustomLogger::logError(700, json_encode($lista));
					return redirect('/mis-envios')->with('warning', 'Se ha producido un error, por favor vuelva a intentar en unos minutos.');
				}
				//// 15/06/21 -> jroclaw -> grabaIncidente //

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
						$envioMod->save();

						if ($envioMod->FullFilment == 1) {
							$enviosFF[] = $envioMod;
						} elseif ($envioMod->FullFilment == 2) {
							$enviosFF2[] = $envioMod;
						}

						LockerPudoController::isPudoReserve($envioMod); 									// kb-164 - add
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
							if (isset($enviosFF[0])) {
								$enviosConReserva = [];
								foreach ($enviosFF as $envioFF) {

									$enviosSKU = DB::select('EXEC dbo.[WEB_ENVIOS_SKU_GET] ?', [$envioFF->id]);
									$response = $fulFillmentController->procesarSolicitud2('R', $usuarioPadre["nrocliente"], $envioFF->tn, $enviosSKU, $envioFF->id);
									// CustomLogger::logError(209, 'salgo de procesar solicitud: '.$envioFF->tn);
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
							$lista2['tipoVenta'] = "01"; // 01 = Prepago add line kb-144
							if ($request->datoExtra == 'oficio' || $request->datoExtra == 'telegrama') {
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

							switch ($request->datoExtra) {
								case 'oficio':
									return redirect('/oficiosjudiciales')->with('warning', 'No pudimos procesar tu cobro. ¡No te preocupes! Tenés el monto disponible en el saldo o cuenta corriente y las piezas pendientes para que puedas reintentar la operación.');
									break;
								case 'envio':
									return redirect('/mis-envios')->with('warning', 'No pudimos procesar tu cobro. ¡No te preocupes! Tenés el monto disponible en el saldo o cuenta corriente y las piezas pendientes para que puedas reintentar la operación.');
									break;
								default:
									return redirect('/mis-envios')->with('warning', 'No pudimos procesar tu cobro. ¡No te preocupes! Tenés el monto disponible en el saldo o cuenta corriente y las piezas pendientes para que puedas reintentar la operación.');
									break;


							}
						}
					}

					$cc = $this->_comunesController->obtenerEmail();
					if ($request->datoExtra != 'oficio') {
						$msg1 = 'Para el seguimiento de los pedidos utilice los siguientes tracking number:';
						$msg2 = implode('<br/>', $tns);
						\Mail::to($cc)->send(new PagoRecibidoMail(Auth::user(), $msg1, $msg2, $id_pedido[0], null));
					} else {
						$msg1 = '<b>Estimado usuario,</b> </br> Por medio del presente se confirma que el dia <b>' . date("d-m-Y") . '</b> se registró el pago en concepto de Oficio Judicial, en  relación a los siguientes datos por usted ingresados:';
						$msg2 = 'Expediente: ' . $envios[0]->destino_nombre;
						$msg3 = 'Año: ' . $envios[0]->destino_direccion . '<br>Cantidad de gestiones: ' . $envios[0]->cantidad;
						setlocale(LC_MONETARY, 'es_AR');
						$msg4 = 'Monto Total Abonado: </br> ' . money_format('%i', $envios[0]->precioTotal);
						\Mail::to($cc)->send(new PagoRecibidoOficioMail(Auth::user(), $msg1, $msg2, $msg3, $msg4, $id_pedido[0]));
					}
					$envios = Envios::whereIn('id_estado', [$this->_estado_envio_preimpo, $this->_estado_envio_error])->where('id_pedido', $id_pedido)->where('id_user', Auth::user()->id)->get();

					if (!isset($envios[0])) {
						$this->errorPreimposicion('Error al generar la preimposicion', " Error al generar la preimposicion", $request, $user, $usu_id);
					}

					foreach ($envios as $envio) {
						$suc_origen = SucursalesController::getProvinciaById($envio->origen_provincia);
						$envio->origen_provincia_nombre = $suc_origen["nombre"];
						$suc_destino = SucursalesController::getProvinciaById($envio->destino_provincia);
						$envio->destino_provincia_nombre = $suc_destino["nombre"];
						if ($request->datoExtra == 'oficio') {
							$qsql = "exec dbo.[WEB_CAMARAS] @idCAMARA=" . $envio->destino_calle;
							$camara = DB::select($qsql);

							$envio->camara_oficio = $camara[0]->TITULO;
							$envio->year_oficio = $envio->destino_direccion;
							$envio->expe_oficio = $envio->destino_nombre;
						}
					}

					$exist_envio_pudo = ($exist_envio_pudo > 0); // kb-164 - add line.
					// imprimir tabla - kb-164 - add exist_envio_pudo.
					if ($request->datoExtra != 'oficio') {
						return view('pedido.payment', ['envios' => $envios, 'exist_envio_pudo' => $exist_envio_pudo]);
					} else {
						return view('pedido.paymentOficio', [
							'envios' => $envios,
							'exist_envio_pudo' => $exist_envio_pudo
						]);
					}
				} else {
					//aca pago pero fallo la preimpo
					$this->errorPreimposicion('Error al generar la preimposicion - result vacio ', " Error al generar la preimposicion, cod: lista vacia", $request, $user, $usu_id);
					CustomLogger::logErrorWs(5, 'Timeout. ' . $url . "  Datos de entrada: " . json_encode($lista) . " Datos de salida: " . json_encode($resultArray));

					Envios::where('id_user', Auth::user()->id)->where('id_pedido', $pedidos[0]->id)->update(['tn' => '', 'id_estado' => EstadosEnviosController::getEstadoEnvioId('loaded'), 'nroPosicion' => null, 'id_pedido' => null]);

					if ($request->datoExtra != 'oficio') {
						return redirect('/mis-envios')->with('warning', 'No pudimos procesar tu cobro. ¡No te preocupes! Tenés el monto disponible en el saldo o cuenta corriente y las piezas pendientes para que puedas reintentar la operación.');
					} else {
						return redirect('/oficiosjudiciales')->with('warning', 'No pudimos procesar tu cobro. ¡No te preocupes! Tenés el monto disponible en el saldo o cuenta corriente y las piezas pendientes para que puedas reintentar la operación.');
					}
				}
			} else {
				// genero esta condicion porque los pedidos de saldo no tienen envios
				if ($pedidos[0]->tipo_saldo == null) {
					$subj = " Error al generar la preimposicion..";
					$this->errorPreimposicion('Error al generar la preimposicion', $subj, $request, $user, $usu_id);
				}

				if ($request->datoExtra != 'oficio') {
					return redirect('/mis-envios')->with('warning', 'Se ha producido un error, por favor comuniquese con nosotros.');
				} else {
					return redirect('/oficiosjudiciales')->with('warning', 'Se ha producido un error, por favor comuniquese con nosotros.');
				}
			}


			if ($request->datoExtra != 'oficio') {
				return view('pedido.payment');
			} else {
				return view('pedido.paymentOficio');
			}
		} else {
			$this->______auditarMercadoPago("fn: payment(line: " . __LINE__ . ") - Se desconecto ");
			return redirect('/');
		}
	}
	// end fn - payment
	public function paymentRecupero($extra)
	{
		// comienzo payment
		$exist_envio_pudo = 0; // kb-164 - add line.
		if (Auth::user()->id) {
			$usu_id = Auth::user()->id;
			$user = Auth::user();
			$pedidos = Pedidos::where('id_user', Auth::id())
				->whereIn('id_estado_pedido', [$this->_estado_pago_mercadopago, $this->_estado_pedido_aceptado])
				->orderBy('id', 'DESC')->limit(1)->get();

			//dd($request->all(), $pedidos, count($pedidos));

			$this->______auditarMercadoPago("fn: payment(line: " . __LINE__ . ") - _estado_pago_mercadopago = " . $this->_estado_pago_mercadopago . " - _estado_pedido_aceptado = " . $this->_estado_pedido_aceptado);

			if (count($pedidos) > 0) {

				$envios = Envios::whereIn('id_estado', [$this->_estado_envio_pagado])
					->where('id_pedido', $pedidos[0]->id)
					->where('id_user', Auth::user()->id)
					->orderBy('id', 'DESC')->get();
				/*$envios = Envios::
					orderBy('id', 'DESC')->limit(3)->get();   */

				$this->______auditarMercadoPago("fn: payment(line: " . __LINE__ . ") - id_pedido = " . $pedidos[0]->id . " - _estado_envio_pagado = " . $this->_estado_envio_pagado . " - Encontro Pedido");
			} else {
				$this->______auditarMercadoPago("fn: payment(line: " . __LINE__ . ") - No Encontro Pedido - id_user = " . Auth::id());
			}

			foreach ($envios as $envio) {
				// $newPedido 						= new PedidosHistorial;
				// $newPedido->id_pedido 			= $envio->id_pedido;
				// $newPedido->id_user 			= Auth::user()->id;
				// $newPedido->id_estado_pedido 	= $this->_estado_pedido_aceptado;
				// $newPedido->id_envio 			= $envio->id;
				// $newPedido->save();
				$qsql = "exec dbo.[grabaIncidente] @DESC_PASO = 'log_confirmarEnvio', @DATO = 'Funcion MecardoPago/ payment - Ingresando a la funcion - nroOrdenPedido: " . $envio->id_pedido . "'";
				$result = DB::select($qsql);
			}

			$criterio_sucursal = Session::get('criterio_sucursal');
			$criterio_provincia = Session::get('criterio_provincia');
			Session::forget('criterio_sucursal');
			Session::forget('criterio_provincia');
			// dd($extra);
			if (isset($envios[0])) {
				$this->______auditarMercadoPago("fn: payment(line: " . __LINE__ . ") - Encontro Envio/s - id_pedido = " . $pedidos[0]->id);
				//cecy
				$payment = new PedidosController();
				$req = new Request();

				if ($payment->PedidoSIE($envios)) {
					$req->merge([
						'tipoPedido' => 'SIE',
						'_method' => 'formulariosaldo',
						'id_pedido' => $pedidos[0]->id //$request->id_pedido
					]);

					return $payment->paymentSIERecupero($req);
				} else {
					// $lista = $this->generarPreimposicion( $envios,$request->datoExtra );
					$lista = $this->generarPreimposicion($envios, $extra);

				}
			} else {
				// genero esta condicion porque los pedidos de saldo no tienen envios
				if ($pedidos[0]->tipo_saldo == null) {
					$this->______auditarMercadoPago("fn: payment(line: " . __LINE__ . ") - No Encontro Envio/s - id_pedido = " . $pedidos[0]->id);
				}
			}

			if (isset($lista)) {
				$ws = new WSController();
				$url = WSController::getWS('preimponer');
				$tns = array();
				$enviosProcesadosError = array();

				$qsql = "exec dbo.[grabaIncidente] @DESC_PASO = 'log_confirmarEnvio', @DATO = 'Funcion MecardoPago/payment - servicio: " . $url . " - nroOferta: " . $lista["nroOferta"] . " - nroOrdenPedido: " . $lista["nroOrdenPedido"] . " - nroCliente: " . $lista["nroCliente"] . "'";
				$result = DB::select($qsql);

				///// 15/06/21 -> jroclaw -> grabaIncidente //
				// for ($i=0; $i < 5; $i++) {
				$result = $ws->clientMetodPost($url, $lista);
				$resultArray = json_decode($result);

				//dd($url, $lista,$resultArray);

				$qsql = "exec dbo.[grabaIncidente] @DESC_PASO = 'log_confirmarEnvio', @DATO = 'cod: " . $resultArray->cod . " msg: " . $resultArray->msg . " nroOrdenPedido: " . $lista['nroOrdenPedido'] . "'";

				$result = DB::select($qsql);

				if ($resultArray->cod != 1) {
					//dd("llamar a [dbo].[WEB_PICKUP_UPDATE]", $lista['listaImposiciones'][0]['logistica'], $request->all(), $lista); //no esta yendo

					// --------------------------------------
					$filtros = "@p_id_user = '" . Auth::user()->id . "'";
					$filtros .= ", @p_numero_oferta = '" . $lista["nroOferta"] . "'";
					$filtros .= ", @p_id_pedido = '" . $lista["nroOrdenPedido"] . "'";

					// ---------------------------------

					$qsql = "exec dbo.[WEB_PICKUP_UPDATE] " . $filtros;
					$result = DB::select($qsql);
					// break;
				}
				// }
				//// 15/06/21 -> jroclaw -> grabaIncidente //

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
						$envioMod->save();
						if ($envioMod->FullFilment == 1) {
							$enviosFF[] = $envioMod;
						}
						LockerPudoController::isPudoReserve($envioMod); 									// kb-164 - add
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
							$estadoPedidoNotificado = EstadosPedidosController::getEstadoPedidoId('notified');
							$estadoPedidoFacturado = EstadosPedidosController::getEstadoPedidoId('invoiced');
							$objCom = new comunesController();
							$usuarioPadre = $objCom->devolverDomicilioNewPadre();
							$idCliente = $usuarioPadre->extradata->nroCliente;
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
										// return redirect('/mis-envios')->with('warning', 'Ocurrio un error al procesar el pedido. ¡No te preocupes! Tenés el monto disponible en el saldo o cuenta corriente y las piezas pendientes para que puedas reintentar la operación.'. $response['message']);
										return;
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
							$ws2 = new WSController();
							Pedidos::where('id_user', Auth::id())->where('id', $id_pedido)->update(['id_estado_pedido' => $estadoPedidoFacturado]);
							$lista2['nroOferta'] = $pedidos[0]->numero_oferta;
							$lista2['nroOrdenPedido'] = $pedidos[0]->id;
							$lista2['nroCliente'] = $idCliente;
							$lista2['tipoVenta'] = "01"; // 01 = Prepago add line kb-144
							if ($extra == 'oficio' || $extra == 'telegrama') {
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
							Envios::where('id_user', Auth::user()->id)->where('id_pedido', $pedidos[0]->id)->update(['tn' => '', 'id_estado' => EstadosEnviosController::getEstadoEnvioId('loaded'), 'nroPosicion' => null, 'id_pedido' => null, 'estado_repositorio' => null]);
							$impl = implode(' ', $enviosProcesadosError);
							$msg = 'Error al generar la preimposicion ' . $impl;
							$subj = " Error al generar la preimposicion ";
							//antes de null tenia $request																		
							$this->errorPreimposicion($msg, $subj, null, $user, $usu_id);
						}
					}


					$cc = $this->_comunesController->obtenerEmail();
					if ($extra != 'oficio') {
						$msg1 = 'Para el seguimiento de los pedidos utilice los siguientes tracking number:';
						$msg2 = implode('<br/>', $tns);
						\Mail::to($cc)->send(new PagoRecibidoMail(Auth::user(), $msg1, $msg2, $id_pedido[0], null));
					} else {
						$msg1 = '<b>Estimado usuario,</b> </br> Por medio del presente se confirma que el dia <b>' . date("d-m-Y") . '</b> se registró el pago en concepto de Oficio Judicial, en  relación a los siguientes datos por usted ingresados:';
						$msg2 = 'Expediente: ' . $envios[0]->destino_nombre;
						$msg3 = 'Año: ' . $envios[0]->destino_direccion . '<br>Cantidad de gestiones: ' . $envios[0]->cantidad;
						setlocale(LC_MONETARY, 'es_AR');
						$msg4 = 'Monto Total Abonado: </br> ' . money_format('%i', $envios[0]->precioTotal);
						\Mail::to($cc)->send(new PagoRecibidoOficioMail(Auth::user(), $msg1, $msg2, $msg3, $msg4, $id_pedido[0]));
					}
					$envios = Envios::whereIn('id_estado', [$this->_estado_envio_preimpo, $this->_estado_envio_error])->where('id_pedido', $id_pedido)->where('id_user', Auth::user()->id)->get();

					if (!isset($envios[0])) {
						//antes de null tenia $request																		
						$this->errorPreimposicion('Error al generar la preimposicion', " Error al generar la preimposicion", null, $user, $usu_id);
					}

					foreach ($envios as $envio) {
						$suc_origen = SucursalesController::getProvinciaById($envio->origen_provincia);
						$envio->origen_provincia_nombre = $suc_origen["nombre"];
						$suc_destino = SucursalesController::getProvinciaById($envio->destino_provincia);
						$envio->destino_provincia_nombre = $suc_destino["nombre"];
						if ($extra == 'oficio') {
							$qsql = "exec dbo.[WEB_CAMARAS] @idCAMARA=" . $envio->destino_calle;
							$camara = DB::select($qsql);

							$envio->camara_oficio = $camara[0]->TITULO;
							$envio->year_oficio = $envio->destino_direccion;
							$envio->expe_oficio = $envio->destino_nombre;
						}
					}

					$exist_envio_pudo = ($exist_envio_pudo > 0); // kb-164 - add line.
					// imprimir tabla - kb-164 - add exist_envio_pudo.
					// if($extra!='oficio'){
					// 	return view('pedido.payment', [ 'envios' => $envios , 'exist_envio_pudo'  => $exist_envio_pudo ]);
					// }else{
					// 	return view('pedido.paymentOficio', [
					// 			'envios' => $envios , 'exist_envio_pudo'  => $exist_envio_pudo
					// 		]);
					// }
				} else {
					//antes de null tenia $request			
					Envios::where('id_user', Auth::user()->id)->where('id_pedido', $pedidos[0]->id)->update(['tn' => '', 'id_estado' => EstadosEnviosController::getEstadoEnvioId('loaded'), 'nroPosicion' => null, 'id_pedido' => null, 'estado_repositorio' => null]);
					$this->errorPreimposicion('Error al generar la preimposicion - result vacio ', " Error al generar la preimposicion, cod: lista vacia", null, $user, $usu_id);
					CustomLogger::logErrorWs(6, 'Timeout. ' . $url . "  Datos de entrada: " . json_encode($lista) . " Datos de salida: " . json_encode($resultArray));
				}
			} else {
				// genero esta condicion porque los pedidos de saldo no tienen envios
				if ($pedidos[0]->tipo_saldo == null) {
					$subj = " Error al generar la preimposicion..";
					//antes de null tenia $request																		
					$this->errorPreimposicion('Error al generar la preimposicion', $subj, null, $user, $usu_id);
					// if($extra!='oficio'){
					// 	return redirect('/envio')->with('warning', 'Se ha producido un error, por favor comuniquese con nosotros.');
					// }else{
					// 	return redirect('/oficiosjudiciales')->with('warning', 'Se ha producido un error, por favor comuniquese con nosotros.');
					// }
				}

			}
			// if($extra!='oficio'){
			// 	return view('pedido.payment');
			// }else{
			// 	return view('pedido.paymentOficio');
			// }
		} else {
			$this->______auditarMercadoPago("fn: payment(line: " . __LINE__ . ") - Se desconecto ");
			return redirect('/');
		}
	}
	// fin paymentrecupero

	public function paymentFranquicias(Request $request)
	{ // Se saco de PedidosController
		// dd('llegue ok 2');

		if (Auth::user()->id) {
			$usu_id = Auth::user()->id;
			$user = Auth::user();
			$franquiciaController = new FranquiciaController();
			$pedidos = DB::select('EXEC dbo.[WEB_FRANQUICIAS_RECUPERAR_PEDIDO_xID] ?', [$request->idPedido]);
			$pedido = $pedidos[0];

			// dd($request->all(), $pedidos);

			$this->______auditarMercadoPago("fn: paymentFranquicias(line: " . __LINE__ . ") - _estado_pago_mercadopago = " . $this->_estado_pago_mercadopago . " - _estado_pedido_aceptado = " . $this->_estado_pedido_aceptado);

			if (count($pedidos) > 0) {
				$envios = DB::select('EXEC dbo.[WEB_FRANQUICIAS_RECUPERAR_ENVIOS_xPedido] ?', [$request->idPedido]);
				$this->______auditarMercadoPago("fn: paymentFranquicias(line: " . __LINE__ . ") - id_pedido = " . $pedidos[0]->id . " - _estado_envio_pagado = " . $this->_estado_envio_pagado . " - Encontro Pedido");
			} else {
				$this->______auditarMercadoPago("fn: paymentFranquicias(line: " . __LINE__ . ") - No Encontro Pedido - id_user = " . Auth::id());
				return redirect('/franquicias/pendientes')->with('warning', 'Se ha producido un error, no tiene pedidos pendientes de pago.');

			}

			foreach ($envios as $envio) {
				$qsql = "exec dbo.[grabaIncidente] @DESC_PASO = 'log_confirmarEnvio', @DATO = 'Funcion MecardoPago/ paymentFranquicias - Ingresando a la funcion - nroOrdenPedido: " . $envio->id_pedido . "'";
				$result = DB::statement($qsql);
			}

			$criterio_sucursal = Session::get('criterio_sucursal');
			$criterio_provincia = Session::get('criterio_provincia');
			Session::forget('criterio_sucursal');
			Session::forget('criterio_provincia');

			$enviosListadoNoCotiza = [];
			foreach ($envios as $key => $envio) {
				if ($envio->nroPosicion == 0) {
					$enviosListadoNoCotiza[] = $envio;
					unset($envios[$key]);
					// break;
				}

			}
			if (isset($envios[0])) {
				$this->______auditarMercadoPago("fn: paymentFranquicias(line: " . __LINE__ . ") - Encontro Envio/s - id_pedido = " . $pedidos[0]->id);
				$lista = $franquiciaController->generarListaPreimposiciones($envios, $pedidos[0]);

			} else {
				$this->______auditarMercadoPago("fn: paymentFranquicias(line: " . __LINE__ . ") - No Encontro Envio/s - id_pedido = " . $pedidos[0]->id);
				if ($request->datoExtra == 'error') {
					return redirect('/message-home');
				}
				return redirect('/franquicias/pendientes');
			}

			if (isset($lista)) {
				$ws = new WSController();
				$url = WSController::getWS('preimponer');
				$tns = array();
				$enviosProcesadosError = array();

				$qsql = "exec dbo.[grabaIncidente] @DESC_PASO = 'log_confirmarEnvio', @DATO = 'Funcion MecardoPago/paymentFranquicias - servicio: " . $url . " - nroOferta: " . $lista["nroOferta"] . " - nroOrdenPedido: " . $lista["nroOrdenPedido"] . " - nroCliente: " . $lista["nroCliente"] . "'";
				$result = DB::statement($qsql);

				if ($this->validarNroPosicion($lista)) {
					for ($i = 0; $i < 5; $i++) {
						$result = $ws->clientMetodPost($url, $lista);

						$resultArray = json_decode($result);
						$qsql = "exec dbo.[grabaIncidente] @DESC_PASO = 'log_confirmarEnvio', @DATO = 'cod: " . $resultArray->cod . " msg: " . $resultArray->msg . " nroOrdenPedido: " . $lista['nroOrdenPedido'] . "'";

						$result = DB::statement($qsql);
						if ($resultArray->cod == 1) {
							sleep(1);
						} else {
							break;
						}
					}
				} else {
					// Manejar el caso en que algún envío no tenga nroPosicion asignado
					CustomLogger::logError(700, json_encode($lista));
				}
				//// 15/06/21 -> jroclaw -> grabaIncidente //

				if (isset($resultArray->cod) && ($resultArray->cod == 0)) {

					$id_pedido = 0;

					foreach ($resultArray->entity->listaImposiciones as $imposicion) {
						/****hago un update de los envios -> id_envio, estado_envio, tn, estado_repositorio****/
						$id_envio = $imposicion->idWeb;

						if ($imposicion->estado == 'ERR' || $imposicion->estado == 'Error') {
							$flag_error = true;
							$estadoEnvio = $this->_estado_envio_error;
							$enviosProcesadosError[] = 'idEnvio: ' . $imposicion->idWeb . ' | ' . $imposicion->estado . ' | ' . $imposicion->comentario . ' - ';
						} else {
							$estadoEnvio = $this->_estado_envio_preimpo;
						}

						$tn = $imposicion->tn;
						$estado_repositorio = $imposicion->estado;

						$result = DB::select('EXEC dbo.[WEB_FRANQUICIAS_ACTUALIZAR_ENVIOS_PREIMPO] ?, ?, ?', [$id_envio, $estadoEnvio, $tn]);

						$tns[] = $imposicion->tn;

						$id_pedido = $pedido->id;

					}

					if (isset($enviosListadoNoCotiza[0])) {
						$listadoEnvios = $franquiciaController->DevolverMaterialesSapYCantidad($enviosListadoNoCotiza);
						$resultadoSegundaPreimpo = $franquiciaController->PreimposicionEnviosNoCotizados($listadoEnvios, $enviosListadoNoCotiza);
						$tns = array_merge($tns, $resultadoSegundaPreimpo->tns);
						$enviosProcesadosError = isset($resultadoSegundaPreimpo->enviosProcesadosError) ? $resultadoSegundaPreimpo->enviosProcesadosError : [];
					}

					// Actualizo estados de Pedidos a pendiente Facturacion	- 					
					if ($id_pedido != 0) {
						// Pedidos::where( 'id_user', Auth::id() )->where('id', $id_pedido)->update(['id_estado_pedido' => $estadoPedidoFacturado ]);
						if (!isset($enviosProcesadosError[0])) {
							$estadoPedidoNotificado = EstadosPedidosController::getEstadoPedidoId('notified');
							$estadoPedidoFacturado = EstadosPedidosController::getEstadoPedidoId('invoiced');
							$objCom = new comunesController();
							$usuarioPadre = $objCom->devolverDomicilioNewPadre();
							$idCliente = $usuarioPadre->extradata->nroCliente;

							$result = DB::select('EXEC dbo.[WEB_FRANQUICIAS_ACTUALIZAR_PEDIDO_ESTADO] ?, ?, ?', [$pedido->id, $estadoPedidoFacturado, Auth::user()->id]);
							$ws2 = new WSController();
							$lista2['nroOferta'] = $pedido->numero_oferta;
							$lista2['nroOrdenPedido'] = $pedido->id;
							$lista2['nroCliente'] = $idCliente;
							$lista2['tipoVenta'] = "01"; // 01 = Prepago add line kb-144
							$lista2['obs1'] = '';
							$url = WSController::getWS('pedidoFacturacion');
							// dd($url);
							$result = $ws2->clientMetodPost($url, $lista2);
							$resultArray2 = json_decode($result);

							if ((isset($resultArray2->cod) && $resultArray2->cod == 0) || $result == null) {
								$result = DB::select('EXEC dbo.[WEB_FRANQUICIAS_ACTUALIZAR_PEDIDO_ESTADO] ?, ?, ?', [$pedido->id, $estadoPedidoNotificado, Auth::user()->id]);
							}

						} else {
							$impl = implode(' ', $enviosProcesadosError);
							$msg = 'Error al generar la preimposicion ' . $impl;
							$subj = " Error al generar la preimposicion ";
							$this->errorPreimposicion($msg, $subj, $request, $user, $usu_id);
							$estadoEnvioCargado = EstadosEnviosController::getEstadoEnvioId('loaded');
							foreach ($envios as $envio) {
								$result = DB::select('EXEC dbo.[WEB_FRANQUICIAS_ACTUALIZAR_ENVIOS_PREIMPO] ?, ?, ?', [$envio->id, $estadoEnvioCargado, '']);
							}
							if (isset($enviosListadoNoCotiza[0])) {
								foreach ($enviosListadoNoCotiza as $envio) {
									$result = DB::select('EXEC dbo.[WEB_FRANQUICIAS_ACTUALIZAR_ENVIOS_PREIMPO] ?, ?, ?', [$envio->id, $estadoEnvioCargado, '']);
								}
							}
							// \Mail::to( $email )->cc( $email_CC )->send(new ErrorMail($user, $msg, $subj));

							//no se pudo realizar la preimposicion
							$objCom = new comunesController();
							$objCom->auditar($request, $usu_id, "created", '"FranquiciaController\\payment ",{" msg ":"' . $msg . '"}');
							return redirect('franquicias/pendientes')->with('warning', 'Se ha producido un error, el monto del pedido ha sido reintegrado a su saldo.');

						}
					}


					$cc = $this->_comunesController->obtenerEmail();
					$msg1 = 'Para el seguimiento de los pedidos utilice los siguientes tracking number:';
					$msg2 = implode('<br/>', $tns);
					\Mail::to($cc)->send(new PagoRecibidoMail(Auth::user(), $msg1, $msg2, $id_pedido[0], null));

					$envios = DB::select('EXEC dbo.[WEB_FRANQUICIAS_RECUPERAR_ENVIOS_xPedido] ?', [$id_pedido]);

					// $envios = Envios::whereIn('id_estado', [$this->_estado_envio_preimpo, $this->_estado_envio_error])->where( 'id_pedido', $id_pedido )->where( 'id_user', Auth::user()->id  )->get(); 	

					if (!isset($envios[0])) {
						$this->errorPreimposicion('Error al generar la preimposicion', " Error al generar la preimposicion", $request, $user, $usu_id);
					}

					// imprimir tabla - kb-164 - add exist_envio_pudo.
					return view('franquicias.payment', ['envios' => $envios]);
				} else {
					$this->errorPreimposicion('Error al generar la preimposicion - result vacio ', " Error al generar la preimposicion, cod: lista vacia", $request, $user, $usu_id);
					CustomLogger::logErrorWs(7, 'Timeout. ' . $url . "  Datos de entrada: " . json_encode($lista) . " Datos de salida: " . json_encode($resultArray));
					$estadoEnvioCargado = EstadosEnviosController::getEstadoEnvioId('loaded');
					foreach ($envios as $envio) {
						$result = DB::select('EXEC dbo.[WEB_FRANQUICIAS_ACTUALIZAR_ENVIOS_PREIMPO] ?, ?, ?', [$envio->id, $estadoEnvioCargado, '']);
					}
					if (isset($enviosListadoNoCotiza[0])) {
						foreach ($enviosListadoNoCotiza as $envio) {
							$result = DB::select('EXEC dbo.[WEB_FRANQUICIAS_ACTUALIZAR_ENVIOS_PREIMPO] ?, ?, ?', [$envio->id, $estadoEnvioCargado, '']);
						}
					}
					return redirect('franquicias/pendientes')->with('warning', 'Se ha producido un error, el monto del pedido ha sido reintegrado a su saldo.');
				}
			} else {
				// genero esta condicion porque los pedidos de saldo no tienen envios
				if ($pedidos[0]->tipo_saldo == null) {
					$subj = " Error al generar la preimposicion..";
					$this->errorPreimposicion('Error al generar la preimposicion', $subj, $request, $user, $usu_id);
				}
				return redirect('/franquicias/pendientes')->with('warning', 'Se ha producido un error, por favor comuniquese con nosotros.');
			}
			return view('franquicias.payment');
		} else {
			$this->______auditarMercadoPago("fn: payment(line: " . __LINE__ . ") - Se desconecto ");
			return redirect('/');
		}
	}
	public function paymentFranquiciasRecupero($idPedido)
	{ // Se saco de PedidosController

		if (Auth::user()->id) {
			$usu_id = Auth::user()->id;
			$user = Auth::user();
			$franquiciaController = new FranquiciaController();
			$pedidos = DB::select('EXEC dbo.[WEB_FRANQUICIAS_RECUPERAR_PEDIDO_xID] ?', [$idPedido]);
			$pedido = $pedidos[0];

			// dd($request->all(), $pedidos);

			$this->______auditarMercadoPago("fn: paymentFranquiciasRecupero(line: " . __LINE__ . ") - _estado_pago_mercadopago = " . $this->_estado_pago_mercadopago . " - _estado_pedido_aceptado = " . $this->_estado_pedido_aceptado);

			if (count($pedidos) > 0) {
				$envios = DB::select('EXEC dbo.[WEB_FRANQUICIAS_RECUPERAR_ENVIOS_xPedido] ?', [$idPedido]);
				$this->______auditarMercadoPago("fn: paymentFranquiciasRecupero(line: " . __LINE__ . ") - id_pedido = " . $pedidos[0]->id . " - _estado_envio_pagado = " . $this->_estado_envio_pagado . " - Encontro Pedido");
			} else {
				$this->______auditarMercadoPago("fn: paymentFranquiciasRecupero(line: " . __LINE__ . ") - No Encontro Pedido - id_user = " . Auth::id());
				// return redirect('/franquicias/pendientes')->with('warning', 'Se ha producido un error, no tiene pedidos pendientes de pago.');

			}

			foreach ($envios as $envio) {
				$qsql = "exec dbo.[grabaIncidente] @DESC_PASO = 'log_confirmarEnvio', @DATO = 'Funcion MecardoPago/ paymentFranquiciasRecupero - Ingresando a la funcion - nroOrdenPedido: " . $envio->id_pedido . "'";
				$result = DB::statement($qsql);
			}

			$criterio_sucursal = Session::get('criterio_sucursal');
			$criterio_provincia = Session::get('criterio_provincia');
			Session::forget('criterio_sucursal');
			Session::forget('criterio_provincia');

			$enviosListadoNoCotiza = [];
			foreach ($envios as $key => $envio) {
				if ($envio->nroPosicion == 0) {
					$enviosListadoNoCotiza[] = $envio;
					unset($envios[$key]);
					// break;
				}

			}


			if (isset($envios[0])) {
				$this->______auditarMercadoPago("fn: paymentFranquiciasRecupero(line: " . __LINE__ . ") - Encontro Envio/s - id_pedido = " . $pedidos[0]->id);
				$lista = (new FranquiciaController())->generarListaPreimposiciones($envios, $pedidos[0]);

			} else {
				$this->______auditarMercadoPago("fn: paymentFranquiciasRecupero(line: " . __LINE__ . ") - No Encontro Envio/s - id_pedido = " . $pedidos[0]->id);
				// if($request->datoExtra == 'error'){
				// 	return redirect('/message-home');
				// }
				// return redirect('/franquicias/pendientes');
			}

			if (isset($lista)) {
				$ws = new WSController();
				$url = WSController::getWS('preimponer');
				$tns = array();
				$enviosProcesadosError = array();

				$qsql = "exec dbo.[grabaIncidente] @DESC_PASO = 'log_confirmarEnvio', @DATO = 'Funcion MecardoPago/paymentFranquiciasRecupero - servicio: " . $url . " - nroOferta: " . $lista["nroOferta"] . " - nroOrdenPedido: " . $lista["nroOrdenPedido"] . " - nroCliente: " . $lista["nroCliente"] . "'";
				$result = DB::statement($qsql);
				//dd("lista que se va a confirmar: \n", $lista);

				///// 15/06/21 -> jroclaw -> grabaIncidente //
				if ($this->validarNroPosicion($lista)) {
					for ($i = 0; $i < 5; $i++) {
						// dd($lista);
						$result = $ws->clientMetodPost($url, $lista);

						$resultArray = json_decode($result);
						//dd($resultArray);

						//dd($url, $lista,$resultArray);

						$qsql = "exec dbo.[grabaIncidente] @DESC_PASO = 'log_confirmarEnvio', @DATO = 'cod: " . $resultArray->cod . " msg: " . $resultArray->msg . " nroOrdenPedido: " . $lista['nroOrdenPedido'] . "'";

						$result = DB::statement($qsql);
						if ($resultArray->cod == 1) {
							sleep(1);
						} else {
							break;
						}
					}
				} else {
					// Manejar el caso en que algún envío no tenga nroPosicion asignado
					CustomLogger::logError(700, json_encode($lista));
					// return redirect('/franquicias/pendientes')->with('warning', 'Se ha producido un error, por favor vuelva a intentar en unos minutos.');
				}
				//// 15/06/21 -> jroclaw -> grabaIncidente //

				if (isset($resultArray->cod) && ($resultArray->cod == 0)) {

					$id_pedido = 0;

					foreach ($resultArray->entity->listaImposiciones as $imposicion) {
						/****hago un update de los envios -> id_envio, estado_envio, tn, estado_repositorio****/
						$id_envio = $imposicion->idWeb;

						if ($imposicion->estado == 'ERR' || $imposicion->estado == 'Error') {
							$flag_error = true;
							$estadoEnvio = $this->_estado_envio_error;
							$enviosProcesadosError[] = 'idEnvio: ' . $imposicion->idWeb . ' | ' . $imposicion->estado . ' | ' . $imposicion->comentario . ' - ';
						} else {
							$estadoEnvio = $this->_estado_envio_preimpo;
						}

						$tn = $imposicion->tn;
						$estado_repositorio = $imposicion->estado;

						$result = DB::select('EXEC dbo.[WEB_FRANQUICIAS_ACTUALIZAR_ENVIOS_PREIMPO] ?, ?, ?', [$id_envio, $estadoEnvio, $tn]);

						$tns[] = $imposicion->tn;

						$id_pedido = $pedido->id;

					}
					if (isset($enviosListadoNoCotiza[0])) {
						$listadoEnvios = $franquiciaController->DevolverMaterialesSapYCantidad($enviosListadoNoCotiza);
						$resultadoSegundaPreimpo = $franquiciaController->PreimposicionEnviosNoCotizados($listadoEnvios, $enviosListadoNoCotiza);
						$tns = array_merge($tns, $resultadoSegundaPreimpo->tns);
						$enviosProcesadosError = isset($resultadoSegundaPreimpo->enviosProcesadosError) ? $resultadoSegundaPreimpo->enviosProcesadosError : [];
					}
					// Actualizo estados de Pedidos a pendiente Facturacion	- 					
					// Actualizo estados de Pedidos a pendiente Facturacion	- 					
					if ($id_pedido != 0) {
						// Pedidos::where( 'id_user', Auth::id() )->where('id', $id_pedido)->update(['id_estado_pedido' => $estadoPedidoFacturado ]);
						if (!isset($enviosProcesadosError[0])) {
							$estadoPedidoNotificado = EstadosPedidosController::getEstadoPedidoId('notified');
							$estadoPedidoFacturado = EstadosPedidosController::getEstadoPedidoId('invoiced');
							$objCom = new comunesController();
							$usuarioPadre = $objCom->devolverDomicilioNewPadre();
							$idCliente = $usuarioPadre->extradata->nroCliente;

							$result = DB::select('EXEC dbo.[WEB_FRANQUICIAS_ACTUALIZAR_PEDIDO_ESTADO] ?, ?, ?', [$pedido->id, $estadoPedidoFacturado, Auth::user()->id]);
							$ws2 = new WSController();
							$lista2['nroOferta'] = $pedido->numero_oferta;
							$lista2['nroOrdenPedido'] = $pedido->id;
							$lista2['nroCliente'] = $idCliente;
							$lista2['tipoVenta'] = "01"; // 01 = Prepago add line kb-144
							$lista2['obs1'] = '';
							$url = WSController::getWS('pedidoFacturacion');
							// dd($url);
							$result = $ws2->clientMetodPost($url, $lista2);
							$resultArray2 = json_decode($result);

							if ((isset($resultArray2->cod) && $resultArray2->cod == 0) || $result == null) {
								$result = DB::select('EXEC dbo.[WEB_FRANQUICIAS_ACTUALIZAR_PEDIDO_ESTADO] ?, ?, ?', [$pedido->id, $estadoPedidoNotificado, Auth::user()->id]);
							}

						} else {
							$impl = implode(' ', $enviosProcesadosError);
							$msg = 'Error al generar la preimposicion ' . $impl;
							$subj = " Error al generar la preimposicion ";
							$this->errorPreimposicion($msg, $subj, null, $user, $usu_id);
							$estadoEnvioCargado = EstadosEnviosController::getEstadoEnvioId('loaded');
							foreach ($envios as $envio) {
								$result = DB::select('EXEC dbo.[WEB_FRANQUICIAS_ACTUALIZAR_ENVIOS_PREIMPO] ?, ?, ?', [$envio->id, $estadoEnvioCargado, '']);
							}
							if (isset($enviosListadoNoCotiza[0])) {
								foreach ($enviosListadoNoCotiza as $envio) {
									$result = DB::select('EXEC dbo.[WEB_FRANQUICIAS_ACTUALIZAR_ENVIOS_PREIMPO] ?, ?, ?', [$envio->id, $estadoEnvioCargado, '']);
								}
							}
							// \Mail::to( $email )->cc( $email_CC )->send(new ErrorMail($user, $msg, $subj));

							//no se pudo realizar la preimposicion
							$objCom = new comunesController();
							$objCom->auditar(null, $usu_id, "created", '"FranquiciaController\\payment ",{" msg ":"' . $msg . '"}');
							// return redirect('franquicias/pendientes')->with('warning', 'Se ha producido un error, el monto del pedido ha sido reintegrado a su saldo.');

						}
					}

					$cc = $this->_comunesController->obtenerEmail();
					$msg1 = 'Para el seguimiento de los pedidos utilice los siguientes tracking number:';
					$msg2 = implode('<br/>', $tns);
					\Mail::to($cc)->send(new PagoRecibidoMail(Auth::user(), $msg1, $msg2, $id_pedido[0], null));

					$envios = DB::select('EXEC dbo.[WEB_FRANQUICIAS_RECUPERAR_ENVIOS_xPedido] ?', [$id_pedido]);

					// $envios = Envios::whereIn('id_estado', [$this->_estado_envio_preimpo, $this->_estado_envio_error])->where( 'id_pedido', $id_pedido )->where( 'id_user', Auth::user()->id  )->get(); 	

					if (!isset($envios[0])) {
						$this->errorPreimposicion('Error al generar la preimposicion', " Error al generar la preimposicion", null, $user, $usu_id);
					}

					// imprimir tabla - kb-164 - add exist_envio_pudo.
					// return view('franquicias.payment', [ 'envios' => $envios]);
				} else {
					$this->errorPreimposicion('Error al generar la preimposicion - result vacio ', " Error al generar la preimposicion, cod: lista vacia", null, $user, $usu_id);
					CustomLogger::logErrorWs(8, 'Timeout. ' . $url . "  Datos de entrada: " . json_encode($lista) . " Datos de salida: " . json_encode($resultArray));
				}
			} else {
				// genero esta condicion porque los pedidos de saldo no tienen envios
				if ($pedidos[0]->tipo_saldo == null) {
					$subj = " Error al generar la preimposicion..";
					$this->errorPreimposicion('Error al generar la preimposicion', $subj, null, $user, $usu_id);
					$estadoEnvioCargado = EstadosEnviosController::getEstadoEnvioId('loaded');
					foreach ($envios as $envio) {
						$result = DB::select('EXEC dbo.[WEB_FRANQUICIAS_ACTUALIZAR_ENVIOS_PREIMPO] ?, ?, ?', [$envio->id, $estadoEnvioCargado, '']);
					}
					if (isset($enviosListadoNoCotiza[0])) {
						foreach ($enviosListadoNoCotiza as $envio) {
							$result = DB::select('EXEC dbo.[WEB_FRANQUICIAS_ACTUALIZAR_ENVIOS_PREIMPO] ?, ?, ?', [$envio->id, $estadoEnvioCargado, '']);
						}
					}
				}
				// return redirect('/franquicias/pendientes')->with('warning', 'Se ha producido un error, por favor comuniquese con nosotros.');
			}
			// return view('franquicias.payment');
		} else {
			$this->______auditarMercadoPago("fn: payment(line: " . __LINE__ . ") - Se desconecto ");
		}
	}
	// end fn - paymentFranquicias
	private function generarPreimposicion($envios, $extra)
	{
		//dd($envios, $extra);
		//$this->______auditarMercadoPago( "generarPreimposicion" );				
		$usuarioPadre = $this->_comunesController->devolverDomicilioNewPadre();
		$idCliente = $usuarioPadre->extradata->nroCliente;
		$plantas = SucursalesController::sucursalesplanta(); //SUCURSALES CON INDICE NIS DE IMPO (I) Y ENTREGA (E)



		unset($lista);
		$lista = array();

		foreach ($envios as $key => $envio) {
			//dd($plantas, $envio->destino_sucursal);
			//dd($envio);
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
			if ($extra == 'oficio') {
				$cpdestino = "1842";
			}

			if ($key == 0) {
				$pedidoByEnvio = Pedidos::find($envio->id_pedido);
				$lista['nroOferta'] = $pedidoByEnvio->numero_oferta;
				$lista['nroOrdenPedido'] = $pedidoByEnvio->id;
				$lista['nroCliente'] = $idCliente;
				$lista['tipoVenta'] = "01"; // 01 = Prepago add line kb-144
				if ($extra == 'oficio') {
					$lista['obs1'] = $envio->tn;
				} else {
					$lista['obs1'] = '';
				}
			}

			$remitente_localidad = ((isset($envio->origen_localidad)) && (trim($envio->origen_localidad) != "")) ? $envio->origen_localidad : $usuarioPadre->extradata->provincia;
			$celular = ((isset($envio->destino_cod_area_celular)) && (trim($envio->destino_cod_area_celular) != "")) ? $envio->destino_cod_area_celular . "" . $envio->destino_celular : $envio->destino_celular;
			$isDomicilioPickup = (isset($usuarioPadre->extradata->TIPO) && ($usuarioPadre->extradata->TIPO == 2));

			//$logistica 						= $isDomicilioPickup ? 'pickup' : 'drop_off';
			$logistica = $envio->logistica;
			if ($extra == 'oficio') {
				$logistica = "OFICIO JUDICIAL";
			}
			//$pickupDias 					= $isDomicilioPickup ? $usuarioPadre->extradata->DIA_SEMANA : '';
			$pickupDias = $envio->fechaProximoPickUp;
			$pickupTurno = $isDomicilioPickup ? $usuarioPadre->extradata->RANGO_HORARIO : '';
			$tnOrigen = $isDomicilioPickup ? '' : '';
			if ($extra == 'oficio') {
				$tnOrigen = $envio->tn;
			}
			$valorPublicado = $isDomicilioPickup ? '' : '';


			$finishing1 = $isDomicilioPickup ? '' : '';
			$finishing2 = $isDomicilioPickup ? '' : '';
			$finishing3 = $envio->id;

			/*  if ($finishing1 == ''){
				  $finishing1 = $envio['original']['id'];
			  }

			  if ($finishing2 == ''){
				  $finishing2 =  $envio['original']['id'];
			  }
			  */
			if ($finishing3 == '') {
				$finishing3 = $envio['original']['id'];
			}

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

		//var_dump($lista);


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
		//$this->______auditarMercadoPago( "getImposicion" );							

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

		////////////////////////////////////
		$filtros = "@pUSUARIO = '" . Auth::user()->id . "'";
		$filtros .= ", @pLOGISTICA = '" . $envio->logistica . "'";
		// agrego soporte para tipo de domicilio
		$tipo_domicilio = is_null($envio->FullFilment) ? 2 : 3;

		$qsql = "exec dbo.[WEB_DOMICILIO_REMITENTE] " . $filtros . ", @pTIPO_DOMICILIO = " . $tipo_domicilio;

		$r = DB::select($qsql);

		// dd($qsql, $r);

		////////////////////////////////////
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
			'tipoProducto' => $tipoProducto, // despues tienen que cambair el tipo producto desde la creacion, 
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
			'sucursalDestino' => $envio->FullFilment === 0 ? 'IJL' : $sucursalDestino, // Segun tipo de envio // Segun tipo de envio
			'sucursalImposicion' => $envio->FullFilment === 0 ? 'CBF' : $sucursalImposicion, // $plantas[$envio->origen_sucursal  . "_I"]->codPlanta, // kb-164
			'nroPosicion' => $envio->nroPosicion,
			//Cambios Pickup	
			'logistica' => $logistica,
			'pickupDias' => $pickupDias,
			'pickupTurno' => $logistica == 'pickup' ? '1' : $pickupTurno,
			'tnOrigen' => $tnOrigen,
			'tn' => $tnOrigen,
			'valorPublicado' => $valorPublicado,
			'finishing1' => $envio->FullFilment === 1 ? $envio->nroPosicion + 10 : $finishing1,
			'finishing2' => is_null($envio->FullFilment) ? $finishing2 : 'FF',
			'finishing3' => $finishing3,
			'destinatario' => array(
				"razonSocial" => str_replace("'", " ", $envio->destino_nombre),
				"domicilio" => "",
				"calle" => str_replace("'", " ", $envio->destino_calle),
				"altura" => str_replace("'", " ", $envio->destino_altura),
				"localidad" => str_replace("'", " ", $destino_localidad),
				"codigoProvincia" => $envio->destino_provincia,
				"piso" => str_replace("'", " ", $envio->destino_piso),
				"departamento" => str_replace("'", " ", $envio->destino_departamento),
				"codDeAreaTelefonico" => $envio->destino_cod_area,
				"telefono" => $envio->destino_telefono,
				"celular" => $celular,
				"mail" => $envio->destino_mail,
				"observacionesDelDomicilio" => str_replace("'", " ", $envio->destino_observaciones),
				"cpdestino" => $cpdestino
			),
			'remitente' => Imposicion::remitente(auth()->id(), $remitente_razonSocial)
		);

		return $return;
	}
	// end fn - getImposicion

	private function ______auditarMercadoPago($msg = "")
	{
		if ($this->_auditar) {
			$usu_id = Auth::id();
			$this->_comunesController->auditar(null, $usu_id, "auditaMercadoPago", "MercadoPagoController\\paymentCallback", '{"user_id":"' . $usu_id . '","msg":"' . $msg . '"}');
		}
	}
	// end fn - ______auditarMercadoPago

	// kb-164 - add fn
	public function getExternalReference_pedidoId($request)
	{
		$request_MP = ($request->isMethod('post')) ? $_POST : $_GET;
		$ereference = $request_MP["external_reference"];
		$pedido_id = explode("-", $ereference);
		$pedido_id = $pedido_id[1];
		return $pedido_id;
	}

	public function getExternalReference_datoExtra($request)
	{
		$request_MP = ($request->isMethod('post')) ? $_POST : $_GET;
		$ereference = $request_MP["external_reference"];
		$extra = explode("-", $ereference);
		$extra = $extra[2];
		return $extra;
	}
	// end fn

	// kb-168 - add fn.
	public function updateMercadoPago($payment_id, $status_mensaje = "")
	{
		$updateParametros = "";
		$updateParametros .= " @p_payment_id = " . $payment_id . "";
		$updateParametros .= ($status_mensaje != "") ? ", @p_status_mensaje = '" . $status_mensaje . "'" : "";

		$resp = DB::select("exec dbo.WEB_MERCADOPAGO_UPDATE " . $updateParametros);
	}


	public function envioCuponesAutomatico()
	{
		//verificar si existen envios pendientes en MP para todos los usuarios
		$qsql = "exec dbo.[WEB_CONSULTA_MERCADOPAGO] @pUSUARIO = null";
		$results = DB::select($qsql);

		//dd($results);

		//$mp = new MercadoPagoController();

		if (!empty($results)) {
			foreach ($results as $result) { //puede tener varios pagos sin resolver
				//$payment = $mp->getPagosRecibidos($result->external_reference);
				$payment = $this->getPagosRecibidos($result->external_reference);
				$array_payment = (array) $payment;

				//dd($array_payment);

				if (!empty($array_payment)) {
					/////////////////////////////////////
					// ---------------------------------- lo saco de la lista de sospechosos
					$filtros = "@pEXTERNAL_REFERENCE = '" . $result->external_reference . "'";
					$filtros .= ", @ppayment_status = '" . $array_payment[0]->status . "'";

					$qsql = "exec dbo.[WEB_MERCADOPAGO_DELETE] " . $filtros;


					$r = DB::select($qsql);
					/////////////////////////////////////
					//dd($qsql, $r);

					$filtros = "@pEXTERNAL_REFERENCE = '" . $result->external_reference . "'";
					$filtros .= ", @ppreference_id = '" . $array_payment[0]->id . "'";
					$filtros .= ", @pback_url = ''";
					$filtros .= ", @ppayment_id = '" . $array_payment[0]->id . "'";
					$filtros .= ", @ppayment_status = '" . $array_payment[0]->status . "'";
					$filtros .= ", @ppayment_status_detail = '" . $array_payment[0]->status_detail . "'";
					$filtros .= ", @pmerchant_order_id = '" . $array_payment[0]->order_id . "'";
					$filtros .= ", @pprocessing_mode = '" . $array_payment[0]->processing_mode . "'";
					$filtros .= ", @pmerchant_account_id = '" . $array_payment[0]->merchant_account_id . "'";
					$filtros .= ", @pstatus_mensaje = ''";

					//actualiza el estado de esos external references
					$qsql = "exec dbo.[WEB_ACTUALIZA_MERCADOPAGO] " . $filtros;

					$datas = DB::select($qsql);
					//dd($qsql, $datas);

					if (isset($datas[0]->tipo)) {

						//-------------------------------------------
						//dd('pass', $datas[0]);

						$vec_datos = array(
							"nroCliente" => $datas[0]->nroCliente,
							"importeAModificar" => $datas[0]->importeAModificar,
							"signo" => $datas[0]->signo,
							"codigoTarjeta" => $datas[0]->codigoTarjeta,
							"nroCupon" => $datas[0]->nroCupon,
							"fechaCupon" => $result->fechaCupon
						);

						//-------------------------------------------

						$url = WSController::getWS('actualizarSaldo');
						$ws = new WSController();
						$json = $ws->clientMetod($url, $vec_datos, "POST");
						$res = json_decode($json, true);

						//dd($url, $vec_datos, $res);
					}
				}
			}
		}

		return response()->json([
			'status' => 'ok'
		]);
	}
}
