<?php

namespace App\Http\Controllers;

use App\comunes;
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

// -------------------------------------------------------------------- //
// Class: CuentaCorrienteConsultaController
// NOTA: Todas las funciones se copiaron del controlador _ 
// SPSDecidirController.php, se modifico nombres de los  _ 
// stores y de las vistas nada mas.
// ---------------------------------------------------------------- //
class CuentaCorrienteConsultaController extends Controller 
{
	// Stores Names..
	const SP_PAG = 'WEB_MOVIMIENTOS_CUENTACORRIENTE_PAG';
	const SP_TOT = 'WEB_MOVIMIENTOS_CUENTACORRIENTE_TOT';
	const SP_ENP = 'WEB_ENVIOS_PEDIDO';	
	const SP_ENF = 'WEB_FRANQUICIAS_ENVIOS_PEDIDO';
	
	private $_comunesController;

	public function __construct() {
		$this->_comunesController = new comunesController();
	}
	// ---------------------------------------------------------------- //
	// Fn: getListadoPagos	
	// Method: GET - Router: /cuentacorriente/movimientos
	// ---------------------------------------------------------------- //
	public function getListadoPagos() {
		return view('cuentacorriente.consulta_pagos'); 
    }
	
	// ---------------------------------------------------------------- //
	// Fn: getListadoPagosResultado
	// Method: POST - Router: /cuentacorriente/consulta_result
	// ---------------------------------------------------------------- //
	public function getListadoPagosResultado( Request $request){
		$filtros = "";
		$opciones = array();
		$opciones["pagina_actual"] = "";
		$usuarioPadre = $this->_comunesController->devolverPadre();
		$nroCliente = $usuarioPadre->extradata->nroCliente;
		if(isset($request->pagina)){
			$opciones["pagina_actual"] = $request->pagina;
		}
		$usu_id = Auth::id();
		if (!isset($usu_id)){
			echo "Error, ingrese nuevamente al sistema.";
		} else 	{
			$filtros .= ' @pNRO_CLIENTE = "' . $nroCliente . '"';
			if(isset($request->fhasta)) {
				if($filtros != "") { $filtros  = $filtros . ","; }
				$fecha_hasta = explode( "/", $request->fhasta);				
				$hasta = $fecha_hasta[2]."-".$fecha_hasta[1]."-".$fecha_hasta[0];
				$filtros .= ' @pFHASTA = "' . $hasta . '"';
			}
			if(isset($request->fdesde)){
				if($filtros != ""){ $filtros  = $filtros . ","; }
				$fecha_desde = explode( "/", $request->fdesde);				
				$desde = $fecha_desde[2]."-".$fecha_desde[1]."-".$fecha_desde[0];				
				$filtros .= ' @pFDESDE = "' . $desde . '"';
			}
			$filtros_total = $filtros;
			if(isset($request->pagina)) {
				if($filtros != ""){$filtros  = $filtros . ",";}
				$filtros .= " @PageNumber = " . $request->pagina;
			}
			$movimientos = DB::select( "exec dbo." . self::SP_PAG . $filtros);
			$movimientos_monto_total = DB::select( "exec dbo." . self::SP_TOT . $filtros_total);
			if( isset($movimientos[0]->TotalRowCount) ) {
				$total = intval($movimientos[0]->TotalRowCount/100);
				if(is_float($movimientos[0]->TotalRowCount/100)) { $total = $total + 1; }
				for( $i=1; $i <= $total; $i++ ) { $paginas[] = $i; }
			}
			if((COUNT($movimientos) == 0)) { 
				echo '{"error":"1","msg":"Usted no posee movimientos para ese rango de fechas  "}';
			} else {
				$opciones["total_registros"] = $movimientos[0]->TotalRowCount;	
				$opciones["total_monto"] = $movimientos_monto_total[0]->total;
				echo $this->makeTableListadoPagos($movimientos, $paginas ,$opciones);
			}
		}
	}
	
	public function makeTableListadoPagos($movimientos,$paginas , $opciones) {		
		return view('cuentacorriente.tabla_consulta_pagos', [
				'movimientos' => $movimientos,
				'opciones' => $opciones,
				'paginas' => $paginas
		]); 
    }
	
	// ---------------------------------------------------------------- //
	// Fn: getListadoPagosEnvios
	// Method: POST - Router: /cuentacorriente/consulta_envios_result
	// ---------------------------------------------------------------- //
	public function getListadoPagosEnvios(Request $request) {
		$usu_id = Auth::id();
	
		if (!isset($usu_id)) {
			return "Error, ingrese nuevamente al sistema.";
		}
	

		try {

			$movimientos = DB::select("exec dbo." . self::SP_PAG . " @pID_PEDIDO = ?", [$request->id_pedido]);
			
			if (empty($movimientos)) {
				return "";
			}
	
			foreach ($movimientos as $movimiento) {
				if ($movimiento->id_user == $usu_id) {
					if ($movimiento->bin == 0) {
						$envios = DB::select("exec dbo." . self::SP_ENP . " ?", [$request->id_pedido]);
					} else {
						$envios = DB::select("exec dbo." . self::SP_ENF . " ?", [$request->id_pedido]);
					}
				}
			}
	
			if (empty($envios)) {
				return "Solo carga de Saldo.";
			} else {
				return view('cuentacorriente.tabla_consulta_envios', [
					'envios' => $envios,
					'id_corriente' => $request->id_corriente,
					'id_pedido' => $request->id_pedido,
				]);
			}
		} catch (\Exception $e) {
			return "Error al realizar la consulta: " . $e->getMessage();
		}
	}
	
	public function makeTableListadoEnvios($envios ) {		
		return view('cuentacorriente.tabla_consulta_envios', [
				'envios' => $envios
		]); 
    }

}
