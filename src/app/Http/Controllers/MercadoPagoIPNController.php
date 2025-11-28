<?php

namespace App\Http\Controllers;

use App\comunes;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Http\Controllers\Controller;
use App\Http\Controllers\EstadosPedidosController;
use App\Mail\PagoRecibidoMail;
use App\Mail\PagoCanceladoMail;
use App\Mail\ErrorMail;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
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

class MercadoPagoIPNController extends Controller
{
	private $_pago;
	private $_pago_existe = false;
	private $_numero_oferta;	
	private $_numero_oferta_existe = false;
	private $_status_code_exception = 400;
	const ID_MEDIO_PAGO = '90';
	private $_mercado_pago;
	private $_user_id;
	private $_user;
	
	// call: url/MiCorreo/public/mercadopago/notificaciones?id=xxxxxx
	public function notificacion( Request $request ) {
		try {
			$this->validarRequest( $request );
			$this->registrarNotificacion( $request->id );
			return response("Err!", $this->_status_code_exception);

		} catch(\Exception $e) { 
			return response($e->getMessage(), $this->_status_code_exception);
		}
	}
	
	private function validarRequest( $request ) {
		$validator = Validator::make($request->all(), [
			'id' => 'required|numeric|min:1|max:9223372036854775807' // bigint max value sql-server
		]);
		if ($validator->fails()) {
			$this->_status_code_exception = 400;
			// id debe ser un valor numerico entre 1 y 9223372036854775807 (ambos inclusive)
			throw new \Exception("#error-1");
		}
	}

	private function registrarNotificacion( $payment_id ) { 
		try {	
			$insertParametros = "";
			$insertParametros .= " @p_payment_id = " . $payment_id;
			$data = DB::select( "exec dbo.WEB_MERCADOPAGO_NOTIFICACIONES_INSERT " . $insertParametros);						
			return $data;
		} catch(\Exception $e) { 
			throw new \Exception("#error-2"  . $e->getMessage());
		}
	}
}
