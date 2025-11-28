<?php
namespace App\Http\Controllers;
use App\comunes;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ReporteNumeroOfertaController extends Controller
{
    public function __construct(){
        $this->middleware('auth');
    }

	public function cargaListado(){
		return view('envio.formnumeroofertaadmin', [
			'modals' => $this->getModals("", array("size"=>"SMALL")),
		]);
	}

	public function getListado(Request $request){
		$salida = "";

		$filtros = "@nro_oferta = '" . $request->nro_oferta . "'";
		//$filtros = "@nro_oferta = '4000007365'";
		$qsql = "exec dbo.[WEB_CONSULTA_NRO_OFERTA] ".$filtros;
		$ofertas = DB::select($qsql);
		
		if (empty($ofertas)){
			$salida = "Usted no posee registros para ese número de oferta.";
			$salida = '{"error":"1","msg":"'. $salida . '  "}';							
		} else {
			$salidajs = "[ ";
			for ($i = 0; $i < count($ofertas); $i++) {
			 	$salidajs .= "{";
			 	$salidajs .= '"tn":"' . $ofertas[$i]->tn . '",';
			 	$salidajs .= '"nroPosicion":"' . $ofertas[$i]->nroPosicion . '",';
			 	$salidajs .= '"precioTotal":"' . $ofertas[$i]->precioTotal . '"';
			 	$salidajs .= "},";
			}

			$salidajs = substr($salidajs,0,strlen($salidajs)-1);
			$salidajs .= "]";
			$salida = $salidajs;
		}
				
		echo $salida;		
	}
	
	public function getModals($fade = "", $extradata = ""){
		$objCom = new comunesController();
		return $objCom->getModals($fade, $extradata);
	}
}

