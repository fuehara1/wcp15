<?php
namespace App\Http\Controllers;
use App\comunes;
use App\Envios;
use App\Pedidos;
use App\EstadosPedidos;
use App\EstadosEnvios;
use App\PedidosHistorial;
use App\MediosDePago;
use App\Parametros;
use App\DatosAdicionales;
use App\Http\Controllers\datosAdicController;
use App\Http\Controllers\SucursalesController;
use App\Http\Controllers\PedidosController;
use App\Http\Controllers\EnviosRepositorioController;
use App\Http\Controllers\PickUPController;
use App\Domicilios;
use App\Mail\ErrorMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Route;
use App\Http\Controllers\Redirect;
use Illuminate\Support\Facades\Validator;
use DateTime;
use Session;

class ReporteComprobantesAdminController extends Controller
{
    public function __construct(){
        $this->middleware('auth');
    }
	public function cargaListado(){
		$usu_id = Auth::id();
		$userController = new \App\Http\Controllers\UserController();
		if ( (!isset($usu_id)) || ($userController->loginCheck() == false) ) {
			return redirect('logout'); 
		} else {
			$objCom 	= new comunesController();					
			$goback 	= "dashboard";
			$gobacktxt 	= "Volver";
			$estados 	= array();
			$extradata 	= array("size"=>"SMALL");
			$provincias = array();
			$template 	= "envio.formcomprobantesadmin"; 
			$titulo_menu= "factura";						
			$resmenu = $objCom->getMenu($usu_id,$titulo_menu);
			return view($template, [
				'estados' => $estados,
				'provincias' => $provincias,
				'titulo' => iconv("UTF-8", "ISO-8859-1",$resmenu["TITULO"]),
				'modals' => $this->getModals("",$extradata),
				'goback' => $goback,
				'gobacktxt' => $gobacktxt
			]);
		}
	}
	public function getListado(Request $request){
		$salida = "";
		$usu_id = Auth::id();
		$userController = new \App\Http\Controllers\UserController();	
		if ( (!isset($usu_id)) || ($userController->loginCheck() == false) ){
			$salida = "<span class='commentMSG' >Error, ingrese nuevamente al sistema.<span>";
		} else 	{
			$objCom = new comunesController();
			$clienteWS = new WSController();
			//$usuarioPadre = $objCom->devolverPadre();
			//$nroCliente = $usuarioPadre->extradata->nroCliente;
			$nroCliente = $request->nro_cliente;
			$datosWS = ["nroCliente" => $nroCliente];
						
			if ( (isset($request->maxrecords)) && ($request->maxrecords == "1") ){
				$cantidad = ParametroController::getParametro('CANTREGISTROMAXCOMPROBANTES');
				$datosWS["cantidad"] = $cantidad;
			} else 	{
				$datosWS["fechaDesde"] = $objCom->treatStrDate($request->fechaDesde, "DD/MM/AAAA","AAAA-MM-DD");
				$datosWS["fechaHasta"] = $objCom->treatStrDate($request->fechaHasta, "DD/MM/AAAA","AAAA-MM-DD");
			}		
			//var_dump($datosWS); die();
			$consultarFacturas = WSController::getWS('consultarFacturas');
			$url = $consultarFacturas;
			$json = $clienteWS->clientMetod($url, $datosWS, "POST");
			$resJson = json_decode($json, true);
			//var_dump($resJson); die();
			if ( (isset($resJson->cod) && $resJson->cod != "0") || (isset($resJson["cod"]) && $resJson["cod"] != "0") ){
				$salida = "Error al intentar llamar al proceso.";
				$salida = '{"error":"1","msg":"'. $salida . '  "}';							
			} else {
				$comprobantes = array();									
				if ( (isset($resJson["entity"])) && (isset($resJson["entity"]["facturas"])) ){
					$comprobantes = $resJson["entity"]["facturas"];
					if (COUNT($comprobantes) == 0) {
						$salida = "Usted no posee comprobantes para ese rango de fechas.";
						$salida = '{"error":"1","msg":"'. $salida . '  "}';	
					} else {
						$salidajs = "[ ";
						for ($i=0;$i<COUNT($comprobantes);$i++) {
							$monto = trim($comprobantes[$i]["monto"]);
							$negativo = "-";
							if (strpos($monto,"-") === false) 
								$negativo = "";
							$monto = str_replace('$',"",$monto);
							$montoreal = $monto;
							$montoreal = str_replace('-',"",$montoreal);
							$montoreal = str_replace('(',"",$montoreal);
							$montoreal = str_replace(')',"",$montoreal);
							$montoreal = str_replace(',',".",$montoreal);
							$fecha = $objCom->treatStrDate($comprobantes[$i]["fechaHoraDocumento"], "DD.MM.AAAA","DD/MM/AAAA");
							$fechareal = $objCom->treatStrDate($fecha, "DD/MM/AAAA","AAAA-MM-DD");
							$comprobantes[$i]["fechaHoraDocumento"] = $fecha;

							$nroLegalFactura = trim($comprobantes[$i]["nroLegalFactura"]);
							$nroLegalFactura = str_replace('"',"",$nroLegalFactura);
							$nroLegalFactura = str_replace("'","",$nroLegalFactura);
							
							$nroDocSAP = trim($comprobantes[$i]["nroDocSAP"]);
							$nroDocSAP = str_replace('"',"",$nroDocSAP);
							$nroDocSAP = str_replace("'","",$nroDocSAP);
							
							$salidajs .= "{";
							$salidajs .= '"nroLegalFactura":"' . $objCom->treatStr($nroLegalFactura) . '",';
							$salidajs .= '"nroDocSAP":"' . $objCom->treatStr($nroDocSAP) . '",';
							$salidajs .= '"fechaHoraDocumento":"' . trim($objCom->treatStr($fecha)) . '",';
							$salidajs .= '"fechaHoraDocumentoreal":"' . trim($objCom->treatStr($fechareal)) . '",';
							$salidajs .= '"horaDocumento":"' . trim($objCom->treatStr($comprobantes[$i]["horaDocumento"])) . '",';
							$salidajs .= '"tipoDocumento":"' . trim($objCom->treatStr($comprobantes[$i]["tipoDocumento"])) . '",';
							$salidajs .= '"montoreal":' . $negativo . trim($objCom->only09Dot($montoreal)) . ',';
							$salidajs .= '"monto":"' . trim($objCom->treatStr($monto)) . '"';
							$salidajs .= "},";
						}
						$salidajs = substr($salidajs,0,strlen($salidajs)-1);
						$salidajs .= "]";
						$salida = $salidajs;	
					}	
				} else 	{
					$salida = "Error al intentar obtener los comprobantes, intentelo nuevamente.";
					$salida = '{"error":"1","msg":"'. $salida . '  "}';	
				}
			}
		}				
		echo $salida;		
	}
	
	public function getModals($fade = "", $extradata = ""){
		$objCom = new comunesController();
		return $objCom->getModals($fade, $extradata);
	}
}

