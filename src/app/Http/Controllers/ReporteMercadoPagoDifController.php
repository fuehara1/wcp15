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

class ReporteMercadoPagoDifController extends Controller 
{
	// ---------------------------------------------------------------- //
	// Fn: getListadoPagos	
	// Method: GET - Router: /admin/mercadopago/dif
	// ---------------------------------------------------------------- //
	public function getListadoPagos() {
		$estados = DB::table('estados_pedidos')->get();
		foreach($estados as $key => $estado) {
			if($estado->id == 8) $estado->descripcion = "Revision";
			if( $estado->id <> 6 && $estado->id <> 5 && $estado->id <> 8 && $estado->id <> 13 ) unset($estados[$key]);
		}
		return view('mercadopago.dif.consulta_pagos', ['estados' => $estados,]); 
    }
	
	// ---------------------------------------------------------------- //
	// Fn: getListadoPagosResultado
	// Method: POST - Router: /admin/mercadopago/consulta_result
	// ---------------------------------------------------------------- //
	public function getListadoPagosResultado(Request $request){
		$params		= array();		
		$data 		= array();
		$usu_id 	= Auth::id();
		if (!isset($usu_id)) { echo "Error, ingrese nuevamente al sistema.";
		} else 	{
			$fecha_desde = explode( "/", $request->fdesde);				
			$desde = $fecha_desde[2]."-".$fecha_desde[1]."-".$fecha_desde[0];
			$params["begin_date"] = $desde;				
			$mp = new ctrlMercadoPagoApiPaymentsController();
			$mp->searchInsert(["fecha" => $params["begin_date"]]);
			$query 				= "exec dbo.WEB_DIF_MERCADOPAGO '" . $params["begin_date"] ."'";
			$data_dif 			= DB::select( $query );
			$data["data_dif"] = $data_dif;
			
			if ( $request->exportExcel == "1" ) {
				$fecha_actual = date("Y-m-d-H-i-s");
				header('Content-type: application/vnd.ms-excel;charset=iso-8859-15');
				header('Content-Disposition: attachment; filename=mi_correo_reporte_dif_mp__'.$fecha_actual.'.xls');
				echo view('mercadopago.dif.tabla_consulta_pagos_excel', [
					'data' 	=> $data,
					'fecha_actual' => $fecha_actual
				]);				
			} else {
				return view('mercadopago.dif.tabla_consulta_pagos', [
					'data' 	=> $data
				]);
			}
		}
	}

}
