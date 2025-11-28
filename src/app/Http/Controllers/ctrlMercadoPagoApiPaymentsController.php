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

class ctrlMercadoPagoApiPaymentsController extends Controller 
{
	private $_registros_por_pagina = 50; // Valor Maximo 50.

	// ---------------------------------------------------------------- //
	// Fn: getListadoPagosResultado
	// Method: GET - Router: /admin/mercadopago/api-search-payments
	// ---------------------------------------------------------------- //
	public function searchInsert($params){
		$param			= $this->getParams($params);	
		$res			= new \stdclass();
		$res->data_ins	= array();
		$load_data_api 	= true;
		$first_execute	= true;
		$param["offset"]= 1;
		$res->data_api 	= $this->getDataMP($param);
		$tot_registros 	= $res->data_api["paging"]["total"];		
		$data_results	= $res->data_api["results"];
		$res->data_offset = array();
		$res->data_offset[]	= "1";
		$count_bucle = 1;
		while ( $load_data_api ) {
			for($i = 0; $i < count($data_results); $i++) { 
				$res->data_ins[] = array(
					/* grabar */ "id" 								=> $data_results[$i]["id"],				
					/* grabar */ "date_created"						=> $data_results[$i]["date_created"],					
					/* grabar */ "date_approved"					=> $data_results[$i]["date_approved"],					
					/* grabar */ "date_last_updated"				=> $data_results[$i]["date_last_updated"],					
					/* grabar */ "external_reference"				=> $data_results[$i]["external_reference"],					
					/* grabar */ "status"							=> $data_results[$i]["status"],					
					/* grabar */ "status_detail"					=> $data_results[$i]["status_detail"],
					/* grabar */ "transaction_amount"				=> $data_results[$i]["transaction_amount"],										
					/* grabar */ "description"						=> $data_results[$i]["description"],
					/* grabar */ "fecha_local"						=> $param["begin_date"],
					/*"currency_id"									=> $data_results[$i]["currency_id"],				
					"operation_type"								=> $data_results[$i]["operation_type"],					
					"payment_type_id" 								=> $data_results[$i]["payment_type_id"],					
					"order_id"										=> $data_results[$i]["order"]["id"],
					"order_type"									=> $data_results[$i]["order"]["type"],					
					"payer_last_name"								=> $data_results[$i]["payer"]["last_name"],
					"payer_id"										=> $data_results[$i]["payer"]["id"],
					"payer_type"									=> $data_results[$i]["payer"]["type"],
					"payer_first_name"								=> $data_results[$i]["payer"]["first_name"],
					"payer_email"									=> $data_results[$i]["payer"]["email"],
					"payer_identification_number"					=> $data_results[$i]["payer"]["identification"]["number"],
					"payer_identification_type"						=> $data_results[$i]["payer"]["identification"]["type"],
					"payer_phone_number"							=> $data_results[$i]["payer"]["phone"]["number"],
					"payer_phone_extension"							=> $data_results[$i]["payer"]["phone"]["extension"],
					"payer_phone_area_code"							=> $data_results[$i]["payer"]["phone"]["area_code"],				
					"transaction_details_total_paid_amount"			=> $data_results[$i]["transaction_details"]["total_paid_amount"],
					"transaction_details_acquirer_reference"		=> $data_results[$i]["transaction_details"]["acquirer_reference"],
					"transaction_details_installment_amount"		=> $data_results[$i]["transaction_details"]["installment_amount"],
					"transaction_details_financial_institution"		=> $data_results[$i]["transaction_details"]["financial_institution"],
					"transaction_details_net_received_amount"		=> $data_results[$i]["transaction_details"]["net_received_amount"],
					"transaction_details_overpaid_amount"			=> $data_results[$i]["transaction_details"]["overpaid_amount"],					
					"transaction_details_external_resource_url"		=> $data_results[$i]["transaction_details"]["external_resource_url"],					
					"transaction_details_payable_deferral_period"	=> $data_results[$i]["transaction_details"]["payable_deferral_period"],					
					"transaction_details_payment_method_reference_id"=> $data_results[$i]["transaction_details"]["payment_method_reference_id"],
					"integrator_id" 								=> $data_results[$i]["integrator_id"],					
					"transaction_amount_refunded" 					=> $data_results[$i]["transaction_amount_refunded"],
					"money_release_date" 							=> $data_results[$i]["money_release_date"],														
					// ...*/
				);		
			}
			$param["offset"]= $res->data_api["paging"]["offset"] + $this->_registros_por_pagina;	
			$res->data_offset[]	= $param["offset"];
			$res->data_api 	= $this->getDataMP($param);
			$data_results	= $res->data_api["results"];
			$load_data_api  = (count($data_results) > 0);
			$count_bucle++;
		}
		for( $index = 0; $index < count($res->data_ins); $index++ ) {
			$this->insertMercadoPagoControlPagos($res->data_ins[$index]);
		}
		//return response()->json($res);
	}

	private function insertMercadoPagoControlPagos($params) {
		$insertParametros = "";
		$insertParametros .= " @p_external_reference 	= '".$params["external_reference"]."',";
		$insertParametros .= " @p_payment_id 			=  ".$params["id"].",";
		$insertParametros .= " @p_payment_status 		= '".$params["status"]."',";
		$insertParametros .= " @p_payment_status_detail = '".$params["status_detail"]."',";
		$insertParametros .= " @p_transaction_amount 	= '".$params["transaction_amount"]."',";
		$insertParametros .= " @p_description 			= '".$params["description"]."',";
		$insertParametros .= " @p_date_created 			= '".$params["date_created"]."',";
		$insertParametros .= " @p_date_approved 		= '".$params["date_approved"]."',";
		$insertParametros .= " @p_date_last_updated 	= '".$params["date_last_updated"]."',";		
		$insertParametros .= " @p_status_mensaje 		= '',";		
		$insertParametros .= " @p_fecha_local 			= '".$params["fecha_local"]."'";
		$insertMercadoPago = DB::select( "exec dbo.WEB_MERCADOPAGO_CONTROL_PAGOS_INS_OR_UPD " . $insertParametros);						
	}
	
	private function getParams($param) {
		$params 			= array();		
		/*if(isset($request->fdesde)){			
			$fecha_desde = explode( "/", $request->fdesde);				
			$desde = $fecha_desde[2]."-".$fecha_desde[1]."-".$fecha_desde[0];
			$params["begin_date"] = $desde;				
		}*/		
		$params["begin_date"] = $param["fecha"];
		$params["end_date"] = $param["fecha"];
		return $params;
	}
 
	public function getDataMP($params) {
		$token 		= "APP_USR-605697363416524-120218-f3f1c1a4d31ddc8c895e8b8b53744f39-495978679"; // token prod.
		//$token		= "TEST-605697363416524-120218-9ca9fb6681037e6fd71572f282ea10fd-495978679";
		$limit 		= isset($params["limit"]) ? $params["limit"] : $this->_registros_por_pagina;
		$offset 	= isset($params["offset"]) ? $params["offset"] : 0;		
		$token 		= isset($params["token"]) ? $params["token"] : $token;
		$fechad 	= isset($params["begin_date"]) ? $params["begin_date"] : "";
		$fechah 	= isset($params["end_date"]) ? $params["end_date"] : "";
		$horad 		= isset($params["begin_date_time"]) ? $params["begin_date_time"] : "00:00";
		$horah 		= isset($params["end_date_time"]) ? $params["end_date_time"] : "23:59";	
		$ext_ref	= isset($params["external_reference"]) ? $params["external_reference"] : "";		
		$range		= isset($params["range"]) ? $params["range"] : "date_created";			
		$status		= isset($params["status"]) ? $params["status"] : "";			
		$payment_id = isset($params["payment_id"]) ? $params["payment_id"] : "";					
		$limit		= "limit=" . $limit;
		$offset		= "&offset=" . $offset;		
		$begin_date	= ($fechad!="") ? "&begin_date=".$fechad."T".$horad.":00.000-03:00" : "&begin_date=2020-01-01T00:00:00.000-03:00";
		$end_date	= ($fechah!="") ? "&end_date=".$fechah."T".$horah.":59.999-03:00" : "&end_date=".date("Y-m-d")."T23:59:59.999-03:00";
		$sort		= "&sort=date_created";
		$criteria	= "&criteria=desc";
		$status 	= ($status != "") ? "&status=" . $status : "";				
		$payment_id = ($payment_id != "") ? "&id=" . $payment_id : "";		
		$range 		= ($range != "") ? "&range=" . $range : "";	
		$ext_ref 	= ($ext_ref != "") ? "&external_reference=" . $ext_ref : "";
		$query 		= $limit . $ext_ref . $status . $range . $begin_date . $end_date . $sort . $criteria . $offset . $payment_id;
		$url		= "https://api.mercadopago.com/v1/payments/search?access_token=$token&$query#json";
		//var_dump($url);
		$curl 		= curl_init($url);	
		$options 	= array( CURLOPT_RETURNTRANSFER => true, CURLOPT_HTTPHEADER => array('Content-type: application/json'));
		curl_setopt_array( $curl, $options );
		$result 	= curl_exec($curl);
		curl_close($curl);
		$data 		= json_decode($result, true);
		$payment_id_concat = "";
		for($i=0;$i<count($data["results"]);$i++) {
			$payment_id_concat .= $data["results"][$i]["id"] . ",";
		}
		return [ "results" => $data["results"], "url" => $url, "paging" => $data["paging"] ,"payment_id_concat" => $payment_id_concat];
	}

}
