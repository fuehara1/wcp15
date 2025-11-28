<?php

namespace App\Http\Controllers;

use App\comunes;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Session;

class ReportePagoExcelController extends Controller {  
    public function __construct() {		
        $this->middleware('auth');		
    }

	// -----------------------------------------------------------------
	// Ruta: /admin/spsdecidir/consulta_result_export_excel
	// Reporte Pagos Decidir - Exportar a Excel
	// -----------------------------------------------------------------	
	public function getListadoPagosResultadoDecidir( Request $request) {
		$filtros = "";
		$opciones = array();
		$opciones["pagina_actual"] = "";
		if(isset($request->pagina)){ $opciones["pagina_actual"] = $request->pagina;}
		$usu_id = Auth::id();
		if (!isset($usu_id)) {
			echo "Error, ingrese nuevamente al sistema.";
		} else 	{
			if(isset($request->id_pedido)){ $filtros .= " @pID_PEDIDO = " . $request->id_pedido;}
			if(isset($request->nro_cliente)){
				if($filtros != ""){ $filtros  = $filtros . ","; }
				$filtros .= ' @pNRO_CLIENTE = "' . $request->nro_cliente . '"';
			}
			if(isset($request->estado)){
				if($filtros != ""){ $filtros  = $filtros . ",";}
				$filtros .= " @pESTADO = " . $request->estado;
			}
			if(isset($request->fhasta)){
				if($filtros != ""){$filtros  = $filtros . ",";}
				$fecha_hasta = explode( "/", $request->fhasta);				
				$hasta = $fecha_hasta[2]."-".$fecha_hasta[1]."-".$fecha_hasta[0];				
				$filtros .= ' @pFHASTA = "' . $hasta . '"';
			}
			if(isset($request->fdesde)){
				if($filtros != ""){$filtros  = $filtros . ",";}
				$fecha_desde = explode( "/", $request->fdesde);				
				$desde = $fecha_desde[2]."-".$fecha_desde[1]."-".$fecha_desde[0];				
				$filtros .= ' @pFDESDE = "' . $desde . '"';
			}
			$filtros_total = $filtros;
			if(isset($request->pagina)){
				if($filtros != ""){$filtros  = $filtros . ",";}
				$filtros .= " @PageNumber = " . $request->pagina;
			}
			$filtros .= ", @PageSize = 2147483647"; // Es el valor maximo que soporta un entero en SQL-SERVER
			$movimientos = DB::select( "exec dbo.WEB_MOVIMIENTOS_DECIDIR_PAG" . $filtros);
			$movimientos_monto_total = DB::select( "exec dbo.WEB_MOVIMIENTOS_DECIDIR_TOT" . $filtros_total);
			if( COUNT($movimientos) == 0 ) {
				echo "Sin Movimientos.";
			} else {
				$opciones["total_registros"]= $movimientos[0]->TotalRowCount;	
				$opciones["total_monto"] 	= $movimientos_monto_total[0]->total;
				$opciones["movimientos"] 	= $movimientos;
				$opciones["reporte_fecha"] 	= date("Y-m-d-H-i-s");
				header('Content-type: application/vnd.ms-excel;charset=iso-8859-15');
				header('Content-Disposition: attachment; filename=mi_correo_reporte_pagos_decidir__'.$opciones["reporte_fecha"].'.xls');
				echo view('decidir.tabla_consulta_pagos_excel', ['movimientos' => $movimientos, "opciones" => $opciones]); 
			}			
		}
	}
	// end getListadoPagosResultadoDecidir
	// -----------------------------------------------------------------

	// -----------------------------------------------------------------
	// Ruta: /admin/mercadopago/consulta_result_export_excel
	// Reporte Pagos Mercado Pago - Exportar a Excel
	// -----------------------------------------------------------------
	public function getListadoPagosResultadoMercadoPago(Request $request){ 
		$filtros = "";
		$opciones = array();
		$opciones["pagina_actual"] = "";
		if(isset($request->pagina)){$opciones["pagina_actual"] = $request->pagina;}
		$usu_id = Auth::id();
		if (!isset($usu_id)){
			echo "Error, ingrese nuevamente al sistema.";
		} else 	{	
			if(isset($request->id_pedido)){$filtros .= " @pID_PEDIDO = " . $request->id_pedido;}
			if(isset($request->nro_cliente)){
				if($filtros != ""){$filtros  = $filtros . ",";}
				$filtros .= ' @pNRO_CLIENTE = "' . $request->nro_cliente . '"';
			}	
			if(isset($request->estado)){
				if($filtros != ""){$filtros  = $filtros . ",";}
				$filtros .= " @pESTADO = " . $request->estado;
			}
			if(isset($request->fhasta)){
				if($filtros != ""){$filtros  = $filtros . ",";}
				$fecha_hasta = explode( "/", $request->fhasta);				
				$hasta = $fecha_hasta[2]."-".$fecha_hasta[1]."-".$fecha_hasta[0];				
				$filtros .= ' @pFHASTA = "' . $hasta . '"';
			}
			if(isset($request->fdesde)){
				if($filtros != ""){$filtros  = $filtros . ",";}
				$fecha_desde = explode( "/", $request->fdesde);				
				$desde = $fecha_desde[2]."-".$fecha_desde[1]."-".$fecha_desde[0];				
				$filtros .= ' @pFDESDE = "' . $desde . '"';
			}
			$filtros_total = $filtros;
			if(isset($request->pagina)){
				if($filtros != ""){$filtros  = $filtros . ",";}
				$filtros .= " @PageNumber = " . $request->pagina;
			}
			ini_set('max_execution_time', '300');
			$filtros .= ", @PageSize = 2147483647"; // Es el valor maximo que soporta un entero en SQL-SERVER
			$movimientos = DB::select( "exec dbo.WEB_MOVIMIENTOS_MERCADOPAGO_PAG " . $filtros);
			$movimientos_monto_total = DB::select( "exec dbo.WEB_MOVIMIENTOS_MERCADOPAGO_TOT " . $filtros_total);
			
			if  ( (COUNT($movimientos) == 0)){
				echo "Sin Movimientos.";
			} else {
				$opciones["total_registros"]= $movimientos[0]->TotalRowCount;	
				$opciones["total_monto"] 	= $movimientos_monto_total[0]->total;
				$opciones["movimientos"] 	= $movimientos;
				$opciones["reporte_fecha"] 	= date("Y-m-d-H-i-s");
				header('Content-type: application/vnd.ms-excel;charset=iso-8859-15');
				header('Content-Disposition: attachment; filename=mi_correo_reporte_pagos_mercadopago__'.$opciones["reporte_fecha"].'.xls');
				echo view('mercadopago.tabla_consulta_pagos_excel', ['movimientos' => $movimientos, "opciones" => $opciones]); 
			}	
		} 
	}
	// end getListadoPagosResultadoMercadoPago
	// -----------------------------------------------------------------
	
	// -----------------------------------------------------------------
	// Ruta: /admin/cuentacorriente/consulta_result_export_excel
	// Reporte Pagos Cuenta Corriente - Exportar a Excel
	// -----------------------------------------------------------------
	public function getListadoPagosResultadoCuentaCorriente(Request $request){ 
		$filtros = "";
		$opciones = array();
		$opciones["pagina_actual"] = "";
		if(isset($request->pagina)){$opciones["pagina_actual"] = $request->pagina;}
		$usu_id = Auth::id();
		if (!isset($usu_id)){
			echo "Error, ingrese nuevamente al sistema.";
		} else 	{	
			if(isset($request->id_pedido)){$filtros .= " @pID_PEDIDO = " . $request->id_pedido;}
			if(isset($request->nro_cliente)){
				if($filtros != ""){$filtros  = $filtros . ",";}
				$filtros .= ' @pNRO_CLIENTE = "' . $request->nro_cliente . '"';
			}	
			if(isset($request->estado)){
				if($filtros != ""){$filtros  = $filtros . ",";}
				$filtros .= " @pESTADO = " . $request->estado;
			}
			if(isset($request->fhasta)){
				if($filtros != ""){$filtros  = $filtros . ",";}
				$fecha_hasta = explode( "/", $request->fhasta);				
				$hasta = $fecha_hasta[2]."-".$fecha_hasta[1]."-".$fecha_hasta[0];				
				$filtros .= ' @pFHASTA = "' . $hasta . '"';
			}
			if(isset($request->fdesde)){
				if($filtros != ""){$filtros  = $filtros . ",";}
				$fecha_desde = explode( "/", $request->fdesde);				
				$desde = $fecha_desde[2]."-".$fecha_desde[1]."-".$fecha_desde[0];				
				$filtros .= ' @pFDESDE = "' . $desde . '"';
			}
			$filtros_total = $filtros;
			if(isset($request->pagina)){
				if($filtros != ""){$filtros  = $filtros . ",";}
				$filtros .= " @PageNumber = " . $request->pagina;
			}	
			$filtros .= ", @PageSize = 2147483647"; // Es el valor maximo que soporta un entero en SQL-SERVER
			$movimientos = DB::select( "exec dbo.WEB_MOVIMIENTOS_CUENTACORRIENTE_PAG " . $filtros);
			$movimientos_monto_total = DB::select( "exec dbo.WEB_MOVIMIENTOS_CUENTACORRIENTE_TOT " . $filtros_total);
			
			if  ( (COUNT($movimientos) == 0)){
				echo "Sin Movimientos.";
			} else {
				$opciones["total_registros"]= $movimientos[0]->TotalRowCount;	
				$opciones["total_monto"] 	= $movimientos_monto_total[0]->total;
				$opciones["movimientos"] 	= $movimientos;
				$opciones["reporte_fecha"] 	= date("Y-m-d-H-i-s");
				header('Content-type: application/vnd.ms-excel;charset=iso-8859-15');
				header('Content-Disposition: attachment; filename=mi_correo_reporte_pagos_cuentacorriente__'.$opciones["reporte_fecha"].'.xls');
				echo view('cuentacorriente.adminpagos.tabla_consulta_pagos_excel', ['movimientos' => $movimientos, "opciones" => $opciones]); 
			}	
		} 
	}
	// end getListadoPagosResultadoCuentaCorriente
	// -----------------------------------------------------------------
}
