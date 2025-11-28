<?php
namespace App\Http\Controllers;
use App\comunes;
use Illuminate\Http\Request;
use App\Http\Controllers\WSController;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Zizaco\Entrust\EntrustFacade as Entrust;
use App\Http\Controllers\Redirect;
use App\Models\Permission;
use App\Models\Role;
use Route;
use App\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\SucursalesController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\REMController;

/*
* @fechamod 				2018-06-25
* @version 1.0.4
* @modifications
* GCar - 1.0.2 - 2018-05-24 - Se pone min,max en apellido y en telefono
* GCar - 1.0.3 - 2018-05-28 - Se cambia leyenda en form de datos de facturacion
* GCar - 1.0.4 - 2018-06-25 - Se cambia leyenda en el metodo actualizarDatosCliente
* 
*/


class regisAdicController extends Controller
{
    public function __construct()
    {
		$this->middleware('guest');
    }
	public function form()
	{

		//Valida si el usuario esta logueado
											   
		//$resu = SucursalesController::sucursalesplanta(); var_export($resu); die();
		$name = Route::currentRouteName();
		//dump($name);
		$mensaje = "";
		$redireccion = "";		
		$sucursalesController = new SucursalesController;
		$sucursalesImpo = SucursalesController::sucursales2( 'C', 0 , 'I',false,true);
		$condiciones = DB::table('CONDICION_IMPOSITIVA')->where('HABILITADO', '=', 1)->get();
		$valor_crem = ParametroController::getParametro('VALOR_CREM');

		$tipoDocumentos = RegisterController::getDocs();
		$provincias = RegisterController::getProvincias();
		$rubros = RegisterController::getRubros();
		
		return view('regisadic', [
			'provincias' => $sucursalesController->provincias(),
			'sucursales' => $sucursalesImpo["sucursales"], 
			'condicionimp' => $condiciones, 
			'redireccion' => $redireccion,
			'msgRequerido' => $mensaje,
			'tipoDocumentos' => $tipoDocumentos,
			'rubros' => $rubros,
			'valor_crem' => $valor_crem
		]);	
	}
	public function crearRotulo(Request $request){
		$peso_prod = str_replace(",", ".", $request->peso_prod);
		if($request->destinos!='ED'){
			$sqlfilter="@pTIPO_ENTREGA = S , @pCLA_CP_ORIGEN = ".$request->cp_orig.", @pCLA_CP_DESTINO = null, @CLA_LOGISTICA = 'drop_off', @PRD_CODIGO = 'cp', @CLA_PESO = ".$peso_prod.", @SUC_CODIGO_PLANTA = ".$request->suc_orig;  
		}else{
			$sqlfilter="@pTIPO_ENTREGA = D , @pCLA_CP_ORIGEN = ".$request->cp_orig.", @pCLA_CP_DESTINO = ".$request->cp_dest.", @CLA_LOGISTICA = 'drop_off', @PRD_CODIGO = 'cp', @CLA_PESO = ".$peso_prod.", @SUC_CODIGO_PLANTA = null"; 
		}
		$qsql = "exec dbo.[WEB_CLasificacion] " . $sqlfilter;
		$encaminamiento = DB::select($qsql);
		if(!empty($encaminamiento)){
			$encaminamiento = $encaminamiento[0]->CLA_CODIGO;
		}else{
			$encaminamiento = '';
		}
		if($request->destinos!='ED'){
			$tipoEntrega='SUC';
		}else{
			$tipoEntrega='DOM';
		}
		$valor = str_replace(',', '.', $request->peso_prod);
    	$pesoNum = floatval($valor);
		
		if (fmod($pesoNum, 1) == 0.0) {
			$request->peso_prod = intval($pesoNum);
		} else {
			$pesoFormateado = str_replace('.', ',', rtrim(rtrim(number_format($pesoNum, 3, '.', ''), '0'), '.'));
			$request->peso_prod = $pesoFormateado;
		}
		
		//require_once('../lib/impresionServicioRotulo.class.php');
		$arrayDatos = array('NOAP_ORIG'=>$request->noap_orig, 'PROV_ORIG' => $request->prov_orig, 'LOC_ORIG' => $request->loc_orig, 'CALL_ORIG' => $request->call_orig, 'ALT_ORIG' =>$request->alt_orig, 'PISO_ORIG' => $request->piso_orig, 'DPTO_ORIG' =>$request->depto_orig, 'CP_ORIG' => $request->cp_orig, 'SUC_ORIG' => $request->suc_orig, 'DESTINOS' => $request->destinos, 'TIPOENTREGA' => $tipoEntrega, 'NOAP_DEST' => $request->noap_dest, 'PROV_DEST' => $request->prov_dest, 'LOC_DEST' => $request->loc_dest, 'CALL_DEST' => $request->call_dest, 'ALT_DEST' => $request->alt_dest, 'PISO_DEST' => $request->piso_dest, 'DPTO_DEST' => $request->dpto_dest, 'CP_DEST' => $request->cp_dest, 'OBS_DEST' => $request->obs_dest, 'SUC_DEST' => $request->suc_dest, 'SUC_DEST_DIRC' => $request->suc_orig_calle, 'SUC_DEST_NOR' => $request->suc_orig_nombre, 'PESO_PROD' => $request->peso_prod, 'ENCAMINAMIENTO'=>$encaminamiento, 'EsReembolso'=>$request->reembols_hidden, 'MODALIDAD_PROD' => $request->modalidad_prod);
		if($request->reembols_hidden == 1){
			$arrayDatos = array_merge($arrayDatos, [
				'TIPO_DNI_ORIG' => strtoupper($request->tipo_dni_orig),
				'DNI_ORIG'      => $request->dni_orig,
				'IVA_ORIG'      => strtoupper($request->iva_orig),
				'VALOR_PROD'    => $request->valor_prod,
				'RAZON_SOC_ORIGEN' => $request->razon_soc_origen,
				'EMAIL_ORIGEN' => $request->email_origen
			]);

			// $result = DB::select('exec dbo.[WEB_ECOM_OBTENER_TYT]');
			$result = DB::select('exec dbo.WEB_ECOM_OBTENER_TYT ?', [$request->modalidad_prod]);
			if(!empty($result)){
				$tyt = $result[0]->TyT;
				$arrayDatos['TYT'] = $tyt;
				if($request->modalidad_prod == 'HO'){
					$arrayDatos['modoEnvio'] = 'C';
				}elseif($request->modalidad_prod == 'HX'){
					$arrayDatos['modoEnvio'] = 'P';
				}
			}

			// $tipo_producto = $request->modalidad_prod;
            // if ($request->modalidad_prod === 'HO') {
            //     $tipo_producto = 'CP';
            // }elseif($request->modalidad_prod === 'HX'){
            //     $tipo_producto = 'EP';
            // }
            //     $result = DB::select('exec dbo.WEB_ECOM_OBTENER_TYT ?', [$tipo_producto]);
            //     if(!empty($result)){
            //     $tyt = $result[0]->TyT;
            //     $arrayDatos['TYTROTULO'] = $tyt;
            // }

		}else{
			$tipo_producto = $request->modalidad_prod;
            if ($request->modalidad_prod === 'HO') {
                $tipo_producto = 'CP';
				$arrayDatos['modoEnvio'] = 'C';
            }elseif($request->modalidad_prod === 'HX'){
                $tipo_producto = 'EP';
				$arrayDatos['modoEnvio'] = 'P';
            }
                $result = DB::select('exec dbo.WEB_ECOM_OBTENER_TYT ?', [$tipo_producto]);
                if(!empty($result)){
                $tyt = $result[0]->TyT;
                $arrayDatos['TYTROTULO'] = $tyt;
            }
        }      
		$estructPIEs = array(); //estructura necesaria								
  		$pdatos = array();
		$estructPIEs[0] = array("datos" => $arrayDatos, "copias" => 1);
		$pdatos["tituloimp"] = '';
		$pdatos["CRON_IMP_MASIVA_ROTULO"] = "N";

		$tipoDocumentos = RegisterController::getDocs();
		$provincias = RegisterController::getProvincias();
		$rubros = RegisterController::getRubros();

		return view('genrotulo', [
			'estructPIEs'=> $estructPIEs,
			'pdatos'=>$pdatos,
			'tipoDocumentos' => $tipoDocumentos,
			'rubros' => $rubros,
			'provincias' => $provincias,
			'esReembolso' => $request->reembols_hidden
		]);

	}
	
	public function validarCP(Request $request){;
		$prov= $request->prov;
		$cp= $request->cp;
		$sp="exec dbo.WCP_SP_VALIDA_CP_PROV @vCP ='".$cp."', @vPROV='".$prov."'";										
		$data = DB::connection('ecom')->select($sp);
		if (isset($data[0]->CODE) && $data[0]->CODE == "OK"){	
			
			echo '{"error":"0","msg":"OK","CE":"2"}';
		} else 	{
			if ( (!isset($data[0]->CODE)) ){
				//SI NO ES UN ERROR DE NEGOCIO LO QUE ESTA SUCEDIENDO
				echo '{"error":"1","msg":"Error al validar CP, vuelva a intentarlo en unos instantes.","CE":"0"}';
				
			} else 	{
				$msg = "CP incorrecto.";
				if (isset($data[0]->MSG)){
					$msg = $data[0]->MSG;
				}
				echo '{"error":"1","msg":"' . $msg . '","CE":"0"}';
			}
		}
	}
}
?>
