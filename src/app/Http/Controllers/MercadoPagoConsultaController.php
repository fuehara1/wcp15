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

// -------------------------------------------------------------------- //
// Class: MercadoPagoConsultaController
// NOTA: Todas las funciones se copiaron del controlador _ 
// SPSDecidirController.php, se modifico nombres de los  _ 
// stores y de las vistas nada mas.
// ---------------------------------------------------------------- //
class MercadoPagoConsultaController extends Controller 
{
	// Stores Names..
	const SP_PAG = 'WEB_MOVIMIENTOS_MERCADOPAGO_PAG';
	const SP_TOT = 'WEB_MOVIMIENTOS_MERCADOPAGO_TOT';
	const SP_ENP = 'WEB_ENVIOS_PEDIDO';	

	// ---------------------------------------------------------------- //
	// Fn: getListadoPagos	
	// Method: GET - Router: /admin/mercadopago/consulta
	// ---------------------------------------------------------------- //
	public function getListadoPagos() {
		$estados = DB::table('estados_pedidos')->get();
		foreach($estados as $key => $estado) {
			if($estado->id == 8) $estado->descripcion = "Revision";
			if( $estado->id <> 6 && $estado->id <> 5 && $estado->id <> 8 && $estado->id <> 13 ) unset($estados[$key]);
		}
		return view('mercadopago.consulta_pagos', ['estados' => $estados,]); 
    }
	
	// ---------------------------------------------------------------- //
	// Fn: getListadoPagosResultado
	// Method: POST - Router: /admin/mercadopago/consulta_result
	// ---------------------------------------------------------------- //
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
			$movimientos = DB::select("exec dbo." . self::SP_PAG . $filtros);
			$movimientos_monto_total = DB::select( "exec dbo." . self::SP_TOT . $filtros_total);  // kb-80 add line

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
	
	public function makeTableListadoPagos($movimientos,$paginas , $opciones) {		
		return view('mercadopago.tabla_consulta_pagos', [
				'movimientos' => $movimientos,
				'opciones' => $opciones,
				'paginas' => $paginas
		]); 
    }
	
	// ---------------------------------------------------------------- //
	// Fn: getListadoPagosEnvios
	// Method: POST - Router: /admin/mercadopago/consulta_envios_result
	// ---------------------------------------------------------------- //
	public function getListadoPagosEnvios( Request $request){
		$usu_id = Auth::id();		
		if (!isset($usu_id)){
			echo "Error, ingrese nuevamente al sistema.";
		} else 	{
			$envios = DB::select("exec dbo." . self::SP_ENP . " " . $request->id_pedido);
			// SOLO MUESTRO SUBUSUARIO SI ES UN USUARIO PADRE
			if  ( (COUNT($envios) == 0)){
				echo "Solo carga de Saldo.";
			} else {							
				echo $this->makeTableListadoEnvios($envios);	
			}
		}
	}
	
	public function makeTableListadoEnvios($envios ) {		
		return view('mercadopago.tabla_consulta_envios', [
				'envios' => $envios
		]); 
    }

}
