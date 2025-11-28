<?php
namespace App\Http\Controllers;
use App\comunes;
use App\Parametros;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\MediosDePago;
use App\TipoDePago;
use Session;

class ReporteMovimientosController extends Controller
{
    public function __construct(){       	
        $this->middleware('auth');
    }
	// ______________________________________________________
	// Ruta: /admin/pedidos/movimientos
	public function getListado() {		
		return view('movimientos.consulta_movimientos'); 
    }	
	// ______________________________________________________
	// Ruta: /admin/pedidos/movimientos_result
	public function getListadoResultado(Request $request) {
		if ( $this->valida($request) ) {
			$data = $this->getData($request);
			if ( $data["opciones"]["total_registros"] > 0 ) {
				echo view('movimientos.tabla_consulta_movimientos', $data );			
			} else {	
				echo "Sin movimientos.";
			}
		}
		else {
			echo "Debe ingresar todos los filtros.";
		}
	}
	// ______________________________________________________
	// Ruta: /admin/pedidos/movimientos_result_export_excel
	public function exportarXLS(Request $request) {
		$data = $this->getData($request);
		header('Content-type: application/vnd.ms-excel;charset=iso-8859-15');
		header('Content-Disposition: attachment; filename=mi_correo_reporte_movimientos__'.$data["opciones"]["reporte_fecha"].'.xls');
		echo view('movimientos.tabla_consulta_movimientos_excel', $data); 
	}
	// ______________________________________________________
	private function getData($request) {
		$objCom 				= new comunesController();
		$clienteWS 				= new WSController();
		$consultarSaldo_url		= WSController::getWS('consultarSaldo');
		$params["nroCliente"]	= isset( $request->nro_cliente ) ? $request->nro_cliente : ""; // "0000550151";
		$params["fechaDesde"]	= $this->getFechaDesde($request); //date('Y-m-d',strtotime('today - 720 days'));
		$params["fechaHasta"]	= $this->getFechaHasta($request); //date('Y-m-d');
		$json 					= $clienteWS->clientMetod($consultarSaldo_url, $params, "POST");
		$data 					= json_decode($json, true);
		$movimientos			= array();
		$opciones				= array( 
			"total_registros" 	=> 0, 
			"total_monto" 		=> 0, 
			"reporte_fecha" 	=> date("Y-m-d-H-i-s"),
			"nro_cliente" 		=> $params["nroCliente"],
			"fecha_desde" 		=> isset( $request->fdesde ) ? $request->fdesde : "",
			"fecha_hasta" 		=> isset( $request->fhasta ) ? $request->fhasta : "",
			"saldo_actual"		=> 0
		);
		if( isset( $data["cod"] ) ) { 
			$is_ok 		= ( $data["cod"] == "0" );
			$entity_ok 	= ( isset( $data['entity'] ) );
			if ( $entity_ok ) {
				$entity_data 		= $data["entity"];
				$movimientos_data 	= $entity_data["movimientos"];	
				$columns = array_column($movimientos_data, 'fechaEntrada');
				array_multisort($columns, SORT_DESC, $movimientos_data);				
				$movimientos_count 	= count($movimientos_data);
				$importe_total		= 0;
				for ( $i=0; $i < $movimientos_count; $i++ ) { 
					$movimiento_fecha_entrada 	= $objCom->treatStrDate($movimientos_data[$i]["fechaEntrada"], "AAAAMMDD", "DD/MM/AAAA");
					$movimiento_signo_importe 	= ( substr( $movimientos_data[$i]["importe"], -1 ) == '-' ) ? "-" : "";
					$movimiento_importe 		= ($movimiento_signo_importe . (float) $movimientos_data[$i]["importe"]);
					$movimiento_tipo 			=  $movimientos_data[$i]["tipoMovimiento"];
					$importe_total				= $importe_total + $movimiento_importe;
					$movimiento					= new \stdclass();
					$movimiento->fecha_entrada	= $movimiento_fecha_entrada;
					$movimiento->importe		= $movimiento_importe;
					$movimiento->tipo			= $movimiento_tipo;					
					$movimientos[]				= $movimiento;
				}				
				$opciones["total_registros"] 	= $movimientos_count;
				$opciones["total_monto"] 		= $importe_total;
				$saldo_signo_importe 			= ( substr( $entity_data["saldo"], -1 ) == '-' ) ? "-" : ""; // kb-180 - add line.
				$opciones["saldo_actual"]		= ($saldo_signo_importe . (float) $entity_data["saldo"]); // kb-180 - add line.
			}
		}
		
		return ['movimientos' => $movimientos, "opciones" => $opciones];
	}
	// ______________________________________________________
	private function getFechaDesde($request) {
		if ( !isset( $request->fdesde ) ) return ""; else $fecha = $request->fdesde;
		$fecha_array = explode("/",$fecha);
		if ( count($fecha_array) > 0 )
			$fecha = $fecha_array[2] . "-" . $fecha_array[1] . "-" . $fecha_array[0];
		return $fecha;
	}
	// ______________________________________________________	
	private function getFechaHasta($request) {
		if ( !isset( $request->fhasta ) ) return ""; else $fecha = $request->fhasta;
		$fecha_array = explode("/",$fecha);
		if ( count($fecha_array) > 0 )
			$fecha = $fecha_array[2] . "-" . $fecha_array[1] . "-" . $fecha_array[0];
		return $fecha;
	}
	// ______________________________________________________	
	private function valida($request) { 
		$v1 = isset( $request->nro_cliente );
		$v2 = isset( $request->fdesde );
		$v3 = isset( $request->fhasta );
		return $v1 && $v2 && $v3;
	}
}
