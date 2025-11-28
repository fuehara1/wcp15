<?php

namespace App\Http\Controllers;

use App\comunes;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Session;

class ReporteFacturacionExcelController extends Controller {  
    public function __construct() {		
        $this->middleware('auth');		
    }

	// -----------------------------------------------------------------
	// Ruta: /admin/pedidos/consulta_result_export_excel
	// Reporte Facturacion - Exportar a Excel
	// -----------------------------------------------------------------	
	public function getListado( Request $request) {
		$opciones 		= array();
		$filtro			= $this->getFiltros($request);
		$movimientos 	= DB::select( "exec dbo.WEB_MOVIMIENTOS_PEDIDOS_PAG" . $filtro->pag); 
		$monto_total 	= DB::select( "exec dbo.WEB_MOVIMIENTOS_PEDIDOS_TOT" . $filtro->tot);
		if( COUNT($movimientos) > 0 ) { 
			$opciones["pagina_actual"] 	= (isset($request->pagina)) ? $request->pagina : 1;
			$opciones["total_registros"]= $movimientos[0]->TotalRowCount;	
			$opciones["total_monto"] 	= $monto_total[0]->total;
			$opciones["movimientos"] 	= $movimientos;
			$opciones["reporte_fecha"] 	= date("Y-m-d-H-i-s");
			header('Content-type: application/vnd.ms-excel;charset=iso-8859-15');
			header('Content-Disposition: attachment; filename=mi_correo_reporte_facturacion__'.$opciones["reporte_fecha"].'.xls');
			echo view('pedido.tabla_consulta_pedidos_excel', ['movimientos' => $movimientos, "opciones" => $opciones]); 		
		} else {
			echo "Sin Movimientos.";
		}
	}

	public function getListadoCSV(Request $request) {
		$opciones = array();
		$filtro = $this->getFiltros($request);
		$movimientos = DB::select("exec dbo.WEB_MOVIMIENTOS_PEDIDOS_PAG" . $filtro->pag); 
		$monto_total = DB::select("exec dbo.WEB_MOVIMIENTOS_PEDIDOS_TOT" . $filtro->tot);
	
		if (count($movimientos) > 0) { 
			$opciones["pagina_actual"] = (isset($request->pagina)) ? $request->pagina : 1;
			$opciones["total_registros"] = $movimientos[0]->TotalRowCount;	
			$opciones["total_monto"] = $monto_total[0]->total;
			$opciones["movimientos"] = $movimientos;
			$opciones["reporte_fecha"] = date("Y-m-d-H-i-s");
	
			header('Content-Type: text/csv; charset=iso-8859-15');
			header('Content-Disposition: attachment; filename=mi_correo_reporte_facturacion__' . $opciones["reporte_fecha"] . '.csv');
	
			$output = fopen('php://output', 'w');
	
			fputcsv($output, array_keys((array) $movimientos[0]), ';'); 
	
			foreach ($movimientos as $movimiento) {
				fputcsv($output, (array) $movimiento, ';'); 
			}
	
			fclose($output);
			exit; 
		} else {
			echo "Sin Movimientos.";
		}
	}
	
	// end getListado
	// -----------------------------------------------------------------
	
	// -----------------------------------------------------------------
	// Ruta: /admin/pedidos/consulta_result_export_excel
	// Reporte Facturacion - Exportar a Excel
	// -----------------------------------------------------------------	
	public function getListadoEnvios( Request $request) {
		$opciones 		= array();
		$filtro			= $this->getFiltros($request);
		$movimientos 	= DB::select( "exec dbo.WEB_MOVIMIENTOS_ENVIOS_PAG" . $filtro->pag); 
		$monto_total 	= DB::select( "exec dbo.WEB_MOVIMIENTOS_ENVIOS_TOT" . $filtro->tot);
		if( COUNT($movimientos) > 0 ) { 
			$opciones["pagina_actual"] 	= (isset($request->pagina)) ? $request->pagina : 1;
			$opciones["total_registros"]= $movimientos[0]->TotalRowCount;	
			$opciones["total_monto"] 	= $monto_total[0]->total;
			$opciones["movimientos"] 	= $movimientos;
			$opciones["reporte_fecha"] 	= date("Y-m-d-H-i-s");
			header('Content-type: application/vnd.ms-excel;charset=iso-8859-15');
			header('Content-Disposition: attachment; filename=mi_correo_reporte_facturacion__'.$opciones["reporte_fecha"].'.xls');
			echo view('pedido.tabla_consulta_pedidos_excel_envios', ['movimientos' => $movimientos, "opciones" => $opciones]); 		
		} else {
			echo "Sin Movimientos.";
		}
	}
	// end getListado
	// -----------------------------------------------------------------
	
	private function getFiltros($request) {
		$filtros	= "";		
		$ret 		= new \stdclass();
		$ret->pag 	= "";
		$ret->tot 	= "";

		if ( isset($request->id_pedido) ) { $filtros .= " @pID_PEDIDO = " . $request->id_pedido;}
		
		if ( isset($request->nro_cliente) ) {
			if($filtros != ""){$filtros .= ",";}
			$filtros .= ' @pNRO_CLIENTE = "' . $request->nro_cliente . '"';
		}
		if ( isset($request->fhasta) ) {
			if($filtros != ""){$filtros .= ",";}
			$fecha_hasta 	 = explode( "/", $request->fhasta);				
			$hasta 			 = $fecha_hasta[2]."-".$fecha_hasta[1]."-".$fecha_hasta[0];				
			$filtros   		.= ' @pFHASTA = "' . $hasta . '"';
		}
		if ( isset($request->fdesde) ) {
			if($filtros != ""){$filtros .= ",";}
			$fecha_desde = explode( "/", $request->fdesde);				
			$desde 		 = $fecha_desde[2]."-".$fecha_desde[1]."-".$fecha_desde[0];				
			$filtros 	.= ' @pFDESDE = "' . $desde . '"';
		}
		if ( isset( $request->tipo_pago ) ) {
			$tipo_pago_select 	= explode(",", $request->tipo_pago);
			$elimino_vacio 		= array_diff($tipo_pago_select, array(''));
			$tipo_pago_select 	= implode(",", $elimino_vacio);
			$filtros 			= ( $filtros != "" ) ? $filtros . "," : $filtros;
			$filtros 			= $filtros . " @pTIPO_PAGO = '" . $tipo_pago_select . "'";
		}
		if ( isset( $request->tipo_prod ) ) { 
			$filtros 			= ( $filtros != "" ) ? $filtros . "," : $filtros;
			$filtros 			= $filtros . " @pTIPO_PROD = " . $request->tipo_prod ;
		}

		if ( isset( $request->ecommers ) ) { 
			$filtros 			= ( $filtros != "" ) ? $filtros . "," : $filtros;
			$filtros = $filtros . " @pECOMMERS = ".$request->ecommers;
		}
		if ( isset( $request->tn ) ) { 
			$filtros 			= ( $filtros != "" ) ? $filtros . "," : $filtros;
			$filtros = $filtros . '@pTN = "'.$request->tn.'"';
		}
		$filtros_total = $filtros;
		if ( isset($request->pagina) ) {
			if($filtros != ""){$filtros .= ",";}
			$filtros .= " @PageNumber = " . $request->pagina;
		}
		$filtros .= ", @PageSize = 2147483647"; // Es el valor maximo que soporta un entero en SQL-SERVER
		
		$ret->pag = $filtros;
		$ret->tot = $filtros_total;

		return $ret;
	}
}