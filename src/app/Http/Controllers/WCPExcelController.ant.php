<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Zizaco\Entrust\EntrustFacade as Entrust;
use App\Models\Permission;
use App\Models\Role;
use App\TMP_Envio;
use App\Parametros;
use App\comunes;
use Excel;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\datosAdicController;
use App\Http\Controllers\Redirect;


class WCPExcelController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
	/**
     * Return View file
     *
     * @var array
     */
	private function getAclaraciones(){

		$data1 = Parametros::where('ID', '=', 'WEB_IMPORT_ENVIO_MASIVO_ACLARACIONES_1')->get();
		$data2 = Parametros::where('ID', '=', 'WEB_IMPORT_ENVIO_MASIVO_ACLARACIONES_2')->get();
		$data3 = Parametros::where('ID', '=', 'WEB_IMPORT_ENVIO_MASIVO_ACLARACIONES_3')->get();
		
		//$datos = DB::select("exec dbo.WEB_GEN_PARAMETROS_OBTENER 'WEB_IMPORT_ENVIO_MASIVO_ACLARACIONES_1'"); var_dump($datos[0]->VALOR); die();
		
		$aclaracion_sobre_carga = "";
		if (COUNT($data1)>0){
			$aclaracion_sobre_carga = (isset($data1[0]->VALOR))?$data1[0]->VALOR:"";
		}
		if (COUNT($data2)>0){
			$aclaracion_sobre_carga .= (isset($data2[0]->VALOR))?$data2[0]->VALOR:"";
		}
		if (COUNT($data3)>0){
			$aclaracion_sobre_carga .= (isset($data3[0]->VALOR))?$data3[0]->VALOR:"";
		}			
		return $aclaracion_sobre_carga;
	} 
	public function importExport()
	{
		//$data = Parametros::get('ID','WEB_IMPORT_ENVIO_MASIVO_ACLARACIONES')->get();
		$datosAdicionales = new datosAdicController(Auth::user()->id);	
		if(!$datosAdicionales->tieneDatos()){
			 return redirect('datosadicreqmasivo');
		} else 	{
				return view('masivaenvios', ['aclaracion_sobre_carga'=>$this->getAclaraciones(),'ERROR'=>'-1','MSG'=>'']);
				}
	}
	/**
     * Import file into database Code
     *
     * @var array
     */
	public function importExcel(Request $request)
	{
		$datosAdicionales = new datosAdicController(Auth::user()->id);	
		if(!$datosAdicionales->tieneDatos()){
			 return redirect('datosadicreqmasivo');
		} else 	{
					if($request->hasFile('import_file')){
						$eltoken = $request->_token;
						$usu_id = Auth::id();
						$path = $request->file('import_file')->getRealPath();
						$data = Excel::load($path, function($reader) {})->get();
						$prov_suc = array();  
						$prov_sucursales = array();												
						if ( (!empty($data)) && ($data->count()) ){		
							dump($data->toArray(),count($data->toArray()));			
							foreach ($data->toArray() as $key => $value) {
								dump($value);
								if(!empty($value)){
									$datos = Parametros::where('ID', '=', 'WEB_IMPORT_ENVIO_MASIVO_MAX_ROWS')->get();
									$cant_max_permitido = (int)$datos[0]->VALOR;
									$cant_rows_xls = COUNT($value);
									$fila = 3; //LA 1 contiene logo y boton de macro y la 2da es del titulo de columnas  
									if ($cant_rows_xls > $cant_max_permitido){
										dump($cant_rows_xls, $cant_max_permitido);
										return view('masivaenvios', ['aclaracion_sobre_carga'=>$this->getAclaraciones(),'ERROR'=>'1','MSG'=>'Excede la cantidad m&aacute;xima de filas permitidas por archivo.']);
									} else {
												foreach ($value as $v) {
													/*
													if (!isset($prov_suc[$v['provincia_origen']])){
														$prov_suc[$v['provincia_origen']] = 1;
														$prov_sucursales[]="".$v['provincia_origen'];
													}
													if (!isset($prov_suc[$v['provincia_destino']])){
														$prov_suc[$v['provincia_destino']] = 1;
														$prov_sucursales[]="".$v['provincia_destino'];
													}
													*/
													/*$insert[] = [
													'LARGO' => $v['largo'],
													'ANCHO' => $v['ancho'],
													'ESPESOR' => $v['altura'],
													'PESO' => $v['peso'],
													'VALOR_DECLARADO' => $v['valor_declarado'],
													'PROVINCIA_ORIGEN' => $v['provincia_origen'],
													'LOCALIDAD_ORIGEN' => '',
													'SUCU_ORIGEN' => $v['sucursal_imposicion'],
													'DOMICILIO_ORIGEN' => '',
													'CP_ORIGEN' => '',
													'PROVINCIA_DESTINO' => $v['provincia_destino'],
													'LOCALIDAD_DESTINO' => $v['localidad_destino'],						
													'SUCU_DESTINO' => $v['sucursal_destino'],
													'DOMICILIO_DESTINO' => $v['calle_destino'],
													'ALTURA_DESTINO' => $v['altura_destino'],
													'CP_DESTINO' => $v['codpostal_destino'],
													'ERROR' => '0',
													'MSG_ERROR' => '',
													'TIPO_PRODUCTO' => $v['tipo_producto'],
													'DESTINO_NOMBRE' => $v['destino_nombre'],
													'EMAIL_DESTINO' => $v['destino_email'],
													'FILA' => $fila,
													'USU_ID' => $usu_id,
													'TOKEN' => $eltoken
													];*/
													if (!isset($prov_suc[$v['cod_provincia_origen']])){
														$prov_suc[$v['cod_provincia_origen']] = 1;
														$prov_sucursales[]="".$v['cod_provincia_origen'];
													}
													if (!isset($prov_suc[$v['cod_provincia_destino']])){
														$prov_suc[$v['cod_provincia_destino']] = 1;
														$prov_sucursales[]="".$v['cod_provincia_destino'];
													}
													$insert[] = [
													'LARGO' => $v['largo'],
													'ANCHO' => $v['ancho'],
													'ESPESOR' => $v['altura'],
													'PESO' => $v['peso'],
													'VALOR_DECLARADO' => $v['valor_declarado'],
													'PROVINCIA_ORIGEN' => $v['COD_provincia_ORIGEN'],
													'LOCALIDAD_ORIGEN' => '',
													'SUCU_ORIGEN' => $v['COD_SUC_IMPO'],
													'DOMICILIO_ORIGEN' => '',
													'CP_ORIGEN' => '',
													'PROVINCIA_DESTINO' => $v['cod_provincia_destino'],
													'LOCALIDAD_DESTINO' => $v['cod_localidad_destino'],						
													'SUCU_DESTINO' => $v['cod_sucursal_destino'],
													'DOMICILIO_DESTINO' => $v['calle_destino'],
													'ALTURA_DESTINO' => $v['altura_destino'],
													'CP_DESTINO' => $v['codpostal_destino'],
													'ERROR' => '0',
													'MSG_ERROR' => '',
													'TIPO_PRODUCTO' => $v['cod_tipo_producto'],
													'DESTINO_NOMBRE' => $v['destino_nombre'],
													'EMAIL_DESTINO' => $v['destino_email'],
													'FILA' => $fila,
													'USU_ID' => $usu_id,
													'TOKEN' => $eltoken
													];
													$fila++;
												}
											}	
								}
							}
							
							if(!empty($insert)){
								//LIMPIO LA TABLA TEMPORAL PARA ESE USUARIO Y TOKEN
								TMP_Envio::where('USU_ID', $usu_id)->where('TOKEN', $eltoken)->delete();
								TMP_Envio::insert($insert);
								$hash_prov_loc = array();
								
								$cadpro = "";
								$cadloc = "";
								$cadsuc = "";
								$objSucCon = new SucursalesController();
								$objSucCon->fillZonasTMP($request, $usu_id, false); //LLENO LAS TEMPORALES PARA PODER USARLAS
								
								/*
								$provincias = $objSucCon->provincias();
								for ($i=0;$i<COUNT($provincias);$i++){
									$cadpro .= $provincias[$i]["codigo"] . "|";
								}
								$cadpro = substr($cadpro,0,strlen($cadpro)-1);
								
								
								//CARGO LAS LOCALIDADES DE TODAS LAS PROVINCIAS
								//for ($i=0;$i<COUNT($provincias);$i++){
									
								for ($i=0;$i<COUNT($prov_sucursales);$i++){
									$localidades = $objSucCon->localidades($prov_sucursales[$i]);
									$provincia = $prov_sucursales[$i];
									if (strlen($provincia) == 1) $provincia = "0" . $provincia;
									for ($j=0;$j<COUNT($localidades);$j++){
										$cadloc .= $provincia . "_" . $localidades[$j]["codigo"] . "|";
									}
								}
								$cadloc = substr($cadloc,0,strlen($cadloc)-1);
								
								for ($i=0;$i<COUNT($prov_sucursales);$i++){
									$obj_sucursales = $objSucCon->sucursales($prov_sucursales[$i],"");
									$provincia = $prov_sucursales[$i];
									if ( (!isset($obj_sucursales["sucursales"])) ||  ( (isset($obj_sucursales["cod"])) && ($obj_sucursales["cod"] == "1" || $obj_sucursales["cod"] == "2") ) ) {
										return view('masivaenvios', ['aclaracion_sobre_carga'=>$this->getAclaraciones(),'ERROR'=>'1','MSG'=>"Error al procesar las sucursales, consulte al administrador del sitio."]);
									} else 	{
												$sucursales = $obj_sucursales["sucursales"];
												//var_dump($obj_sucursales); die();
												//var_dump($sucursales); die();
												if (strlen($provincia) == 1) $provincia = "0" . $provincia;
												for ($j=0;$j<COUNT($sucursales);$j++){
													$cadsuc .= $provincia . "_" . $sucursales[$j]["codigoSucursal"] . "|";
												}
											}

								}
								$cadsuc = substr($cadsuc,0,strlen($cadsuc)-1);					
								*/
								//echo "exec dbo.WEB_TMP_ENVIOS_MASIVOS_VALIDA '" . $eltoken . "', " . $usu_id . ", '" . $cadpro . "', '" . $cadloc . "', '" . $cadsuc . "' ";
								//die();
								$datos = DB::select("exec dbo.WEB_TMP_ENVIOS_MASIVOS_VALIDA '" . $eltoken . "', " . $usu_id . ", '" . $cadpro . "', '" . $cadloc . "', '" . $cadsuc . "' ");
								$cad_error = "<span class='spErrorTitle' >El archivo contiene errores, a continuaci&oacute;n se visualiza el detalle:</span>";
								if ($datos[0]->ERROR == "1"){
									for ($i=0;$i<COUNT($datos);$i++){
										$cad_error .= '<li class="liError" >' . htmlentities($datos[$i]->MSG) . ' <span class="spFilaError" >(Fila ' . $datos[$i]->FILA . '  )' . '</span></li>';
									}
									$cad_error .= '</ul>';
									return view('masivaenvios', ['aclaracion_sobre_carga'=>$this->getAclaraciones(),'ERROR'=>'1','MSG'=>$cad_error]);
								} else 	{
									
											$objCom = new comunesController();
											$usuario = $objCom->devolverPadre();
											$filtro  = " @origen_apellido_nombre = '" . $usuario->extradata->razonSocial . "', "; 
											//$filtro .= " @origen_localidad       = '" . $usuario->extradata->localidad_codigo . "', "; 
											$filtro .= " @origen_localidad       = '0, "; 
											$filtro .= " @origen_direccion       = '" . $usuario->extradata->calle . "', "; 
											$filtro .= " @origen_calle           = '" . $usuario->extradata->calle . "', "; 
											$filtro .= " @origen_altura          = '" . $usuario->extradata->numero . "', "; 
											$filtro .= " @origen_piso            = '" . $usuario->extradata->piso . "', "; 
											$filtro .= " @origen_departamento    = '" . $usuario->extradata->depto . "', "; 
											$filtro .= " @origen_telefono        = '" . $usuario->extradata->telefono . "', "; 
											$filtro .= " @origen_mail            = '" . $usuario->extradata->email . "', "; 
											$filtro .= " @origen_cp              = '" . $usuario->extradata->codigoPostal . "'  "; 
									
									
											$datosInsert = DB::select("exec dbo.WEB_TMP_ENVIOS_MASIVOS_INSERTA @pUSU_ID =" . $usu_id . ", @ptoken ='" . $eltoken . "', " . $filtro);
											if ($datosInsert[0]->ERROR == "1"){
												return view('masivaenvios', ['aclaracion_sobre_carga'=>$this->getAclaraciones(),'ERROR'=>'0','MSG'=>htmlentities($datosInsert[0]->MSG)]);
											} else 	{
												
													
													$objCom->auditar($request,$usu_id, "created","WCPExcelController\\importExcel",'{"path":"'. $request->import_file . '"}');
													return redirect('envio-masivo');
													}
										}
							} else 	{
									return view('masivaenvios', ['aclaracion_sobre_carga'=>$this->getAclaraciones(),'ERROR'=>'1','MSG'=>'Por favor controle el archivo, hubo un error al cargarlos.']);
									}
						} else 	{
									return view('masivaenvios', ['aclaracion_sobre_carga'=>$this->getAclaraciones(),'ERROR'=>'1','MSG'=>'Por favor controle los datos del archivo, hubo un error al procesarlo.']);
								}
					} else 	{
							return view('masivaenvios', ['aclaracion_sobre_carga'=>$this->getAclaraciones(),'ERROR'=>'1','MSG'=>'Por favor controle el archivo, hubo un error al procesarlo.']);
							}
				}
	}
}
?>
