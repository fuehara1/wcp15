<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\PDF\PdfCn23;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\SucursalesController;
use App\Http\Controllers\Auth\RegisterController;
use Illuminate\Support\Facades\DB;
/**
 * @description Clase para la impresion de pdf
 * @autor RP
 * @version 1.0.0
 * @since 2025-08-26
 * @modifications
 *
 *
 */
//PDF CLASS//////////////////////////////////////////////////////////////////////////////////////

class InternacionalesController extends Controller{
    
    public function crearRotuloIntern(Request $request){
		// dd($request->all());
		$valor = str_replace(',', '.', $request->internacionales_peso_paquete);
    	$pesoNum = floatval($valor);
		
		if (fmod($pesoNum, 1) == 0.0) {
			$request->internacionales_peso_paquete = intval($pesoNum);
		} else {
			$pesoFormateado = str_replace('.', ',', rtrim(rtrim(number_format($pesoNum, 3, '.', ''), '0'), '.'));
			$request->internacionales_peso_paquete = $pesoFormateado;
		}
		
		//require_once('../lib/impresionServicioRotulo.class.php');
		$arrayDatos = array(
		'NOM_APE_ORIG' => $request->internacionales_nombre_origen,
		'RAZON_SOC_ORIG' => $request->internacionales_empresa_origen,
		'DIRECCION_ORIG' => $request->internacionales_direccion_origen,
		'TELEFONO_ORIG' => $request->internacionales_telefono_origen,
		'CP_ORIG' => $request->internacionales_codigo_postal_origen,
		'PROV_ORIG' => $request->internacionales_ciudad_origen,
		'PAIS_ORIG' => $request->internacionales_pais_origen,

		'NOM_APE_DEST' => $request->internacionales_nombre_destino,
		'RAZON_SOC_DEST' => $request->internacionales_razon_social_destino,
		'DIRECCION_DEST' => $request->internacionales_direccion_destino,
		'TELEFONO_DEST' => $request->internacionales_telefono_destino,
		'CP_DEST' => $request->internacionales_codigo_postal_destino,
		'PROV_DEST' => $request->internacionales_ciudad_destino ?? '',
		'PAIS_DEST' => $request->internacionales_pais_destino,

		'PESO_PROD' => $request->internacionales_peso_paquete,
		'LARGO_PROD' => $request->internacionales_largo,
		'ALTO_PROD' => $request->internacionales_alto,
		'ANCHO_PROD' => $request->internacionales_ancho,
		'TIPO_FORM'=>$request->tipo_form
		);
		     
		$detallesPaquete = [];

		foreach ($request->contenido_paquete as $i => $contenido) {
		$detallesPaquete[] = [
				'CANTIDAD' => $request->cantidad_paquete[$i],
				'CONTENIDO' => $contenido,
				'DETALLE' => $request->detalle_paquete[$i],
				'VALOR' => $request->valor_paquete[$i],
				'VALOR_LETRA' => $request->valor_letra_paquete[$i],
				'CATEGORIA' => $request->categoria_paquete[$i],
				'OBSERVACIONES' => $request->observaciones_paquete[$i],
			];
		}

		$estructPIEs = [];								
  		$pdatos = array();
		$estructPIEs[0] = [
        "datos" => $arrayDatos,
        "detalles" => $detallesPaquete,
        "copias" => 1
    	];
		// dd($estructPIEs);
		$pdatos["tituloimp"] = '';
		$pdatos["CRON_IMP_MASIVA_ROTULO"] = "N";

		$tipoDocumentos = RegisterController::getDocs();
		$provincias = RegisterController::getProvincias();
		$rubros = RegisterController::getRubros();

		return view('genrotuloIntern', [
			'estructPIEs'=> $estructPIEs,
			'pdatos'=>$pdatos,
			'tipoDocumentos' => $tipoDocumentos,
			'rubros' => $rubros,
			'provincias' => $provincias,
		]);

	}
}