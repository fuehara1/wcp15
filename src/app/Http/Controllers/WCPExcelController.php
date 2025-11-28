<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Zizaco\Entrust\EntrustFacade as Entrust;
use App\Models\Permission;
use App\Models\Role;
use App\TMP_Envio;
use App\Parametros;
use App\EstadosEnvios;
use App\comunes;
use App\Envios;
use App\Http\Controllers\SucursalesController;
use Excel;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\datosAdicController;
use App\Http\Controllers\Redirect;
use App\Http\Controllers\PedidosController;
/*
* @fechadesde 				2018-05-23
* @version 1.0.3
* @modifications
* GCar - 1.0.2 - 2018-05-23 - Se controla caracteres especiales con tieneCaracEspeciales()
* SPantaleo - 1.0.3 - 2019-03-27 - Se agrega validación para tipo de sucursal "locker"
* 
*/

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
		//deprecado
		return "";
	}
	private function getProvincias(){
		
		$sucursalesController = new SucursalesController();	
		$hprv = $sucursalesController->provincias();
		return $hprv;
		
	}
	public function getProvinciasPlano(){
		
		header("Content-type: text/csv");
		header("Content-Disposition: attachment; filename=pub_provincias.csv");
		header("Pragma: no-cache");
		header("Expires: 0");
		$sucursalesController = new SucursalesController();	
		$hprv = $sucursalesController->provincias();
		$salida = "ERROR DE PROCESO, INTENTELO NUEVAMENTE.";
		if (isset($hprv) && !isset($hprv["cod"])){
			$salida = "codigo;nombre\n";
			for ($i=0;$i<COUNT($hprv);$i++){
				$salida .= $hprv[$i]["codigo"] . ";" . $hprv[$i]["nombre"] . "\n";
			}
		}
		echo $salida;
		die();
	}
	public function getSucurcalesPlano(){
		
		header("Content-type: text/csv");
		header("Content-Disposition: attachment; filename=pub_sucursales.csv");
		header("Pragma: no-cache");
		header("Expires: 0");
				
		$sucursalesController = new SucursalesController();	

		$hprv = $sucursalesController->provincias();
		
		$hsucs = array();
		for ($i=0; $i < COUNT($hprv); $i++){
			$hsucs[] = SucursalesController::sucursales($hprv[$i]["codigo"],' ', 'E', false, true);
		}
		
		$salida = "ERROR DE PROCESO, INTENTELO NUEVAMENTE.";
		$hashprov = array();
		
		if (isset($hsucs[0]["sucursales"]))
			$salida = "codigo_provincia;nombre_provincia;codigo_sucursal;nombre_sucursal\n";
		
		for ($i=0; $i < COUNT($hsucs); $i++){		
			if (isset($hsucs[$i]["sucursales"])){
				$arrsucur = $hsucs[$i]["sucursales"];
				for ($j=0;$j<COUNT($arrsucur);$j++){
					$salida .= trim($arrsucur[$j]["codProvincia"]) . ";" . $arrsucur[$j]["nombreProvincia"] . ";" . $arrsucur[$j]["codPlanta"] . ";" . $arrsucur[$j]["descripcion"] . "\n";
					$hashprov[trim($arrsucur[$j]["codProvincia"])] = "X";
				}
			}
		}
			
		if (isset($hprv) && !isset($hprv["cod"])){
			for ($i=0;$i<COUNT($hprv);$i++){
			
				if (!isset($hashprov[trim($hprv[$i]["codigo"])]))
				$salida .= $hprv[$i]["codigo"] . ";" . $hprv[$i]["nombre"] . "\n";
			}
		} else 	{
					$salida = "ERROR EN PROCESO, INTENTELO NUEVAMENTE.";
		}
		echo $salida;
		die();
	}
	private function getTipoProductos(){
		
		$objCom = new comunesController();
		$res_usr = $objCom->devolverPadre();
		$nroCliente = $res_usr->extradata->nroCliente;	
		$ws = new WSController();
		// Obtengo URL
		$url = WSController::getWS('consultaTipoProductoCliente');
		$datosWS = ["nroClienteSap"=>(string)$nroCliente];	
		$resultWS = $ws->clientMetodPost($url, $datosWS);
		$resTipoProd = json_decode($resultWS);
		
		$res_productos = array();
		if ( (isset($resTipoProd->entity)) && (isset($resTipoProd->entity->clienteResp)) ){
			$res_productos = $resTipoProd->entity->clienteResp;
		}
		
		$codproductos = "";
		$tproductos = array();
		for ($i=0;$i<COUNT($res_productos);$i++){
			if (!isset($tproductos[$res_productos[$i]->codigoProducto])){
				$codproductos .= $res_productos[$i]->codigoProducto . "|";
				$tproductos[$res_productos[$i]->codigoProducto] = "X";
			}
		}
		
		return $codproductos;
	}
	public function resetPedidosPending(){
	   $pedidosController = new PedidosController();
	   $pedidosController->abandonarPedidosPendientes();
	}
	private function getTipoProductoSucursal(){
		$objCom = new comunesController();
		$res_usr = $objCom->devolverPadre();
		$nroCliente = $res_usr->extradata->nroCliente;	
		$ws = new WSController();
		// Obtengo URL
		$url = WSController::getWS('consultaTipoProductoCliente');
		$datosWS = ["nroClienteSap"=>(string)$nroCliente];	
		$resultWS = $ws->clientMetodPost($url, $datosWS);
		$resTipoProd = json_decode($resultWS);
		$res_productos = array();
		if ( (isset($resTipoProd->entity)) && (isset($resTipoProd->entity->clienteResp)) ){
			$res_productos = $resTipoProd->entity->clienteResp;
		}
		$codproductos = "";
		$tproductos = array();
		//var_dump($res_productos); die();
		for ($i=0;$i<COUNT($res_productos);$i++){
			if (strtoupper($res_productos[$i]->tipoEntrega) == "SUCURSAL"){
				if (!isset($tproductos[$res_productos[$i]->codigoProducto])){
					$codproductos .= $res_productos[$i]->codigoProducto . " (" . $res_productos[$i]->descripcionProd . "), ";
					$tproductos[$res_productos[$i]->codigoProducto] = "OK";
				}
			}
		}
		if ($codproductos != "")
		$codproductos = substr($codproductos,0,strlen($codproductos)-2);
		return $codproductos;
	}
	public function importExport()
	{
		//phpinfo(); die();
		echo "Control";  die();
		//echo date('m/d/Y h:i:s a', time()) . "<br>";
		//echo date_default_timezone_get(); die();
		//Valida si el usuario esta logueado
		$userController = new \App\Http\Controllers\UserController();	
		if($userController->loginCheck() == false){
			return redirect('/logout');
		}
		
		//$data = Parametros::get('ID','WEB_IMPORT_ENVIO_MASIVO_ACLARACIONES')->get();
		$datosAdicionales = new datosAdicController(Auth::user()->id);
				
		if(!$datosAdicionales->tieneDatos()){
			 return redirect('home');
		} else 	{
			$this->resetPedidosPending();
			return view('masivaenvios', ['tipoProductosSucursal' => $this->getTipoProductoSucursal() ,'origen_provincia'=>'','origen_sucu'=>'','provincias'=>$this->getProvincias(),'aclaracion_sobre_carga'=>$this->getAclaraciones(),'ERROR'=>'-1','MSG'=>'']);
		}
	}
	/**
     * Import file into database Code
     *
     * @var array
     */
	public function errorFileImport(){
		$this->resetPedidosPending();
		return view('masivaenvios', ['provincias'=>$this->getProvincias(),'aclaracion_sobre_carga'=>$this->getAclaraciones(),'ERROR'=>'1','MSG'=>'Por favor controle el archivo, hubo un error al procesarlo.']);
	}
	public function getCalculoTolerancia($pesoMax,$tolerancia){
		$salida = ( $pesoMax + ( ($tolerancia * $pesoMax)/100 ) ) * 1000;
		return $salida;
	}
	public function importExcel(Request $request) 	{
		
		//Valida si el usuario esta logueado
		$userController = new \App\Http\Controllers\UserController();	
		if($userController->loginCheck() == false){
			return redirect('/logout');
		}
		
		
		$datosAdicionales = new datosAdicController(Auth::user()->id);	
		if(!$datosAdicionales->tieneDatos()){
			 return redirect('home');
		} else 	{
			
			if($request->hasFile('import_file')){
				
				try{
					
					$estadoEnvio = EstadosEnviosController::getEstadoEnvioId( 'loaded' ); 
					$limite = 1;	
					$perrorEnviosSucu = "0";
					
					/*
					DEPRECADO AHORA PUEDE HABER ENVIOS CON SUCURSAL DE ORIGEN DISTINTOS
					$envios = Envios::whereIn('id_estado', [$estadoEnvio])->where( 'id_user', Auth::user()->id  )->get(); 
					//SI TIENE ALGUN ENVIO PENDIENTE CONTROLO QUE TENGAN LA MISMA SUCU TODOS
					foreach($envios as $envio){
						
						if ($envio->origen_sucursal != $request->origen_sucu){
							$perrorEnviosSucu = "1";
						}
					}
					*/
					if ($perrorEnviosSucu == "1"){
						$this->resetPedidosPending();
						return view('masivaenvios', ['tipoProductosSucursal' => $this->getTipoProductoSucursal() ,'origen_provincia'=>$request->origen_provincia,'origen_sucu'=>$request->origen_sucu,'provincias'=>$this->getProvincias(),'aclaracion_sobre_carga'=>$this->getAclaraciones(),'ERROR'=>'1','MSG'=>'Existen env&iacute;os pendientes con distinta sucursal.']);
						
					} else 	{

						///////////////////////////////////////////////////////////////////////////////////
						//CONTROL DE PESO//////////////////////////////////////////////////////////////////
						///////////////////////////////////////////////////////////////////////////////////
						$objCom = new comunesController();
						$res_usr = $objCom->devolverPadre();
						$nroCliente = $res_usr->extradata->nroCliente;
						$toleranciaPesoGramos = array();
						// Obtengo URL
						$url = WSController::getWS('consultaTipoProductoCliente');
						$datosWS = ["nroClienteSap"=>(string)$nroCliente];	
						$ws = new WSController();
						$resultWS = $ws->clientMetodPost($url, $datosWS);
						$resTipoProd = json_decode($resultWS);
						
						$res_productos = array();
						if ( (isset($resTipoProd->entity)) && (isset($resTipoProd->entity->clienteResp)) ){
							$res_productos = $resTipoProd->entity->clienteResp;
						}
						$codproductos = "";
						$tproductos = array();
						for ($i=0;$i<COUNT($res_productos);$i++){
							$objhash = new \stdClass();
							$objhash->codigoProducto = $res_productos[$i]->codigoProducto;
							$objhash->pesoMax = (float)$res_productos[$i]->pesoMax;
							$objhash->tipoEntrega = $res_productos[$i]->tipoEntrega;
							$objhash->tolerancia = (float)$res_productos[$i]->tolerancia;
							$objhash->pesoMaximoPermitido = $this->getCalculoTolerancia($objhash->pesoMax,$objhash->tolerancia);
							$toleranciaPesoGramos[$objhash->codigoProducto . "_" . strtoupper($objhash->tipoEntrega)] = $objhash->pesoMaximoPermitido;
						
							if (!isset($tproductos[$res_productos[$i]->codigoProducto])){
								$codproductos .= $res_productos[$i]->codigoProducto . "|";
								$tproductos[$res_productos[$i]->codigoProducto] = "X";
							}
						
						}
						///////////////////////////////////////////////////////////////////////////////////
						//CONTROL DE PESO//////////////////////////////////////////////////////////////////
						///////////////////////////////////////////////////////////////////////////////////
						
							
						$eltoken = $request->_token;
						$usu_id = Auth::id();
						$path = $request->file('import_file')->getRealPath();
						$nombrearchivo = $request->file('import_file')->getClientOriginalName();
						$mimetipo = $request->file('import_file')->getMimeType();
																
						$extension = substr($nombrearchivo,strlen($nombrearchivo)-4,4);
						if( (strtoupper($extension) == ".CSV") && (strtoupper($mimetipo) == "TEXT/PLAIN") ){
							$myfile = fopen($path, "r") or die("Unable to open file!");
							// Output one line until end-of-file
							$conta = 0;
							$insert  = array();
							$fila = 1; //LA 1  es del titulo de columnas
							$filasvacias = 0;
							$cantidadmenorvalores = false;
							$contador = 0;
							$ultimafilavacia = 0;
							$esUTF8 = true;
							$esUTF8_fila = 0; // kb-60
							$tieneCaracEspeciales = false;
							
							while(!feof($myfile)) {
								
								$tfila = fgets($myfile);
								$contador++;
								
								//LA PRIMERA LINEA ES LA CABECERA, NO SE PROCESA.
								if ($conta > 0){								
									if (mb_detect_encoding($tfila, 'UTF-8', true) === false){
										$esUTF8 = false;
										$esUTF8_fila = $fila; // kb-60
										//en realidad convierte la fila y se podria usar y seguir el proceso pero a nivel base de datos los caracteres no quedan del todo bien.
										$tfila = mb_convert_encoding($tfila, 'UTF-8', 'pass'); 
										break;
									}
									if ( (!isset($tfila)) || ($tfila == null) || (trim($tfila) == "") ){
										$filasvacias++;
										$ultimafilavacia = $contador;
										//break;
									} else 	{
										
										$vfila = explode(";",$tfila);
										
										//var_dump($tfila);
										//die();
										if (COUNT($vfila) != 20){
											$cantidadmenorvalores = true;
											break;
										} else 	{
												$cadenat = $tfila;
												$cadenat = str_replace("\n","",$cadenat);
												$cadenat = str_replace("\r","",$cadenat);
												$cadenat = str_replace('@','',$cadenat);
												$cadenat = str_replace('.','',$cadenat);
												$cadenat = str_replace(',','',$cadenat);
												$cadenat = str_replace(';','',$cadenat);
												$cadenat = str_replace(' ','',$cadenat);
												$cadenat = str_replace('_','',$cadenat); 
												$cadenat = str_replace('-','',$cadenat); 
												$cadenat = str_replace("'",'',$cadenat); // kb-60
												$cadenat = str_replace("´",'',$cadenat); // kb-60
												if(!$objCom->isAZ09SinEnieValida($cadenat)) {
								
													$tieneCaracEspeciales = true;
													break;
												}
												$tieneError = 0;
												$msgError = "";
												$sucuDestino = $objCom->treatStr($vfila[7]);
												$peso = $objCom->treatStr($vfila[4]);
												$tipoProducto = $objCom->treatStr($vfila[0]);
												
								
												$te = '';
												if (is_numeric($peso)){
													$tipoEntrega = "DOMICILIO";
													$te = strtolower ( $tipoEntrega ); 
													if( (isset($sucuDestino)) && (trim($sucuDestino) != "") ){

														$tipoEntrega = "SUCURSAL";
														$te = strtolower ( $tipoEntrega ); 
														
														//busco datos de la sucursal para saber si es locker
														$datosSucursal = SucursalesController::getSucursalByCodPlanta( $objCom->treatStr($vfila[6]), ' ' , 'E' , $sucuDestino  );
												
														if($datosSucursal['tipoSucursalLocker'] == 'SL'){
															$te = 'locker';				
														}
													}
													
													$fpeso = (float) $peso;
													$fpeso = $fpeso * 1000; //Ahora se pide en kilos pero en los metodos lo calculamos en gramos.
													if ( ($fpeso > 0) && ( isset($toleranciaPesoGramos[$tipoProducto . "_" . $tipoEntrega]) ) ){
															$tole = $toleranciaPesoGramos[$tipoProducto . "_" . $tipoEntrega];
															$valorTolerancia = (float) $tole;
															if ($fpeso > $valorTolerancia){
																$fvalorTolerancia = ($valorTolerancia/1000);
																$msgError = "Para el tipo de producto " . $tipoProducto . " el peso debe ser menor o igual a " . $fvalorTolerancia . " Kg, ";
																$tieneError = 1;
															}
													}
													//EN CASO DE QUE NO ESTE DEFINIDO EL PESO, EL SP RETORNA EL ERROR RESPECTIVO
													
												}
												

												$insert[] = [
												'TIPO_PRODUCTO' => $tipoProducto,
												'LARGO' => $objCom->treatStr($vfila[1]),
												'ANCHO' => $objCom->treatStr($vfila[2]),
												'ESPESOR' => $objCom->treatStr($vfila[3]),
												'PESO' => $peso,
												'VALOR_DECLARADO' => $objCom->treatStr($vfila[5]),
												'PROVINCIA_DESTINO' => $objCom->treatStr($vfila[6]),
												'SUCU_DESTINO' => $sucuDestino,
												'LOCALIDAD_DESTINO' => $objCom->treatStr($vfila[8]),
												'DOMICILIO_DESTINO' => $objCom->treatStr($vfila[9]),
												'ALTURA_DESTINO' => $objCom->treatStr($vfila[10]),
												'PISO_DESTINO' => $objCom->treatStr($vfila[11]),
												'DEPTO_DESTINO' => $objCom->treatStr($vfila[12]),
												'CP_DESTINO' => $objCom->treatStr($vfila[13]),
												'DESTINO_NOMBRE' => $objCom->treatStr($vfila[14]),
												'EMAIL_DESTINO' => $objCom->treatStr($vfila[15]),
												'COD_AREA_DESTINO' => $objCom->treatStr($vfila[16]),
												'TELEFONO_DESTINO' => $objCom->treatStr($vfila[17]),
												'COD_AREA_CEL_DESTINO' => $objCom->treatStr($vfila[18]),
												'CELULAR_DESTINO' => $objCom->treatStr($vfila[19]),
												'PROVINCIA_ORIGEN' => $objCom->treatStr($request->origen_provincia),
												'LOCALIDAD_ORIGEN' => '',
												'SUCU_ORIGEN' => $objCom->treatStr($request->origen_sucu),
												'DOMICILIO_ORIGEN' => '',
												'TIPO_ENTREGA' =>  $te ,
												'CP_ORIGEN' => '',
												'ERROR' => $tieneError,
												'MSG_ERROR' => $msgError,
												'FILA' => $fila,
												'USU_ID' => $usu_id,
												'TOKEN' => $objCom->treatStr($eltoken)
												];													
										}
							
									}
								}
								$conta++;
								$fila++;
							}
							
							fclose($myfile);
							
							$datos = Parametros::where('ID', '=', 'WEB_IMPORT_ENVIO_MASIVO_MAX_ROWS')->get();
							$cant_max_permitido = (int)$datos[0]->VALOR;
							//$productos = $this->getTipoProductos();
							$productos = $codproductos;
										
							$errorfilas = false;
							//UNICAMENTE LA ULTIMA FILA ES VACIA
							if ( ($filasvacias == 1) && ($ultimafilavacia == $contador) ){
								//NO PASA NADA, PUEDE PASAR QUE EL ULTIMO SALTO DE LINEA SEA VACIO
								$errorfilas = false;
							} else if ($filasvacias > 0){
								$errorfilas = true;
							}
							
							
							
							if ($tieneCaracEspeciales == true){
								$this->resetPedidosPending();
								return view('masivaenvios', ['tipoProductosSucursal' => $this->getTipoProductoSucursal() ,'origen_provincia'=>$request->origen_provincia,'origen_sucu'=>$request->origen_sucu,'provincias'=>$this->getProvincias(),'aclaracion_sobre_carga'=>$this->getAclaraciones(),'ERROR'=>'1','MSG'=>'Para procesar correctamente el archivo no debe contener: &ntilde;, caracteres especiales o acentos.']);
							}   else if ($esUTF8 == false){
								$this->resetPedidosPending();
								return view('masivaenvios', ['tipoProductosSucursal' => $this->getTipoProductoSucursal() ,'origen_provincia'=>$request->origen_provincia,'origen_sucu'=>$request->origen_sucu,'provincias'=>$this->getProvincias(),'aclaracion_sobre_carga'=>$this->getAclaraciones(),'ERROR'=>'1','MSG'=>'Controle la codificaci&oacute;n del archivo y vuelva a intentarlo. (Fila '.$esUTF8_fila.')']); // kb-60
							}   else if ( (!isset($request->origen_provincia)) || ($request->origen_provincia == "") || (!isset($request->origen_sucu)) || ($request->origen_sucu == "") ){
								$this->resetPedidosPending();
								return view('masivaenvios', ['tipoProductosSucursal' => $this->getTipoProductoSucursal() ,'origen_provincia'=>$request->origen_provincia,'origen_sucu'=>$request->origen_sucu,'provincias'=>$this->getProvincias(),'aclaracion_sobre_carga'=>$this->getAclaraciones(),'ERROR'=>'1','MSG'=>'Los campos provincia y sucursal son obligatorios.']);
							}	else if ($productos == ""){
								$this->resetPedidosPending();
								return view('masivaenvios', ['tipoProductosSucursal' => $this->getTipoProductoSucursal() ,'origen_provincia'=>$request->origen_provincia,'origen_sucu'=>$request->origen_sucu,'provincias'=>$this->getProvincias(),'aclaracion_sobre_carga'=>$this->getAclaraciones(),'ERROR'=>'1','MSG'=>'No se pudo comprobar los tipos de productos disponibles del cliente, intentelo nuevamente.']);
							}	else if ($conta > $cant_max_permitido){
									$this->resetPedidosPending();
									return view('masivaenvios', ['tipoProductosSucursal' => $this->getTipoProductoSucursal() ,'origen_provincia'=>$request->origen_provincia,'origen_sucu'=>$request->origen_sucu,'provincias'=>$this->getProvincias(),'aclaracion_sobre_carga'=>$this->getAclaraciones(),'ERROR'=>'1','MSG'=>'Excede la cantidad m&aacute;xima de filas permitidas por archivo.']);
							} 	else 	if ($cantidadmenorvalores == true){
										$this->resetPedidosPending();
										return view('masivaenvios', ['tipoProductosSucursal' => $this->getTipoProductoSucursal() ,'origen_provincia'=>$request->origen_provincia,'origen_sucu'=>$request->origen_sucu,'provincias'=>$this->getProvincias(),'aclaracion_sobre_carga'=>$this->getAclaraciones(),'ERROR'=>'1','MSG'=>'Existe alguna fila con una menor o mayor cantidad de campos, verifique el archivo y vuelva a intentarlo.']);
							} 	else 	if ($errorfilas == true){
										$this->resetPedidosPending();
										return view('masivaenvios', ['tipoProductosSucursal' => $this->getTipoProductoSucursal() ,'origen_provincia'=>$request->origen_provincia,'origen_sucu'=>$request->origen_sucu,'provincias'=>$this->getProvincias(),'aclaracion_sobre_carga'=>$this->getAclaraciones(),'ERROR'=>'1','MSG'=>'Existe alguna fila vacia, verifique el archivo y vuelva a intentarlo.']);												
							} else 	{
								
									if ($conta <= 1){
										$this->resetPedidosPending();
										return view('masivaenvios', ['tipoProductosSucursal' => $this->getTipoProductoSucursal() ,'origen_provincia'=>$request->origen_provincia,'origen_sucu'=>$request->origen_sucu,'provincias'=>$this->getProvincias(),'aclaracion_sobre_carga'=>$this->getAclaraciones(),'ERROR'=>'1','MSG'=>'Por favor controle los datos del archivo, hubo un error al procesarlo.']);
									} else 	{

									
										if(!empty($insert)){
											//LIMPIO LA TABLA TEMPORAL PARA ESE USUARIO Y TOKEN
											//TMP_Envio::where('USU_ID', $usu_id)->where('TOKEN', $eltoken)->delete();
											TMP_Envio::where('USU_ID', $usu_id)->delete(); //POR USU Y TOKEN GENERA MUCHA BASURA
											TMP_Envio::insert($insert);
											$hash_prov_loc = array();
											$objSucCon = new SucursalesController();
											$objSucCon->fillZonasTMP($request, $usu_id, false); //LLENO LAS TEMPORALES PARA PODER USARLAS
											$cadsql = "exec dbo.WEB_TMP_ENVIOS_MASIVOS_VALIDA '" . $eltoken . "', " . $usu_id . ", '" . $productos . "' ";
											//echo $cadsql; die();
											$datos = DB::select($cadsql);
											$cad_error = "<span class='spErrorTitle' >El archivo contiene errores, a continuaci&oacute;n se visualiza el detalle:</span>";
											if ($datos[0]->ERROR == "1"){
												//var_dump($datos); die();
												for ($i=0;$i<COUNT($datos);$i++){
													$cad_error .= '<li class="liError" >' . iconv("ISO-8859-1", "UTF-8", $datos[$i]->MSG) . ' <span class="spFilaError" >(Fila ' . $datos[$i]->FILA . '  )' . '</span></li>';
												}
												$cad_error .= '</ul>';
												$this->resetPedidosPending();
												return view('masivaenvios', ['tipoProductosSucursal' => $this->getTipoProductoSucursal() ,'origen_provincia'=>$request->origen_provincia,'origen_sucu'=>$request->origen_sucu,'provincias'=>$this->getProvincias(),'aclaracion_sobre_carga'=>$this->getAclaraciones(),'ERROR'=>'1','MSG'=>$cad_error]);
											} else 	{
													
												$usuario = $objCom->devolverPadreWS();
												$filtro  = " @origen_apellido_nombre = '" . $usuario->extradata->razonSocial . "', "; 
												$filtro .= " @origen_localidad       = '" . $usuario->extradata->localidad_codigo . "', "; 
												$filtro .= " @origen_direccion       = '" . $usuario->extradata->calle . "', "; 
												$filtro .= " @origen_calle           = '" . $usuario->extradata->calle . "', "; 
												//$filtro .= " @origen_altura          = '" . $usuario->extradata->numero . "', "; //SAP NO GUARDA ALTURA, GUARDA CALLE + ALTURA + PISO + DEPTO
												$filtro .= " @origen_altura          = '0', "; 
												$filtro .= " @origen_piso            = '" . $usuario->extradata->piso . "', "; 
												$filtro .= " @origen_departamento    = '" . $usuario->extradata->depto . "', "; 
												$filtro .= " @origen_telefono        = '" . $usuario->extradata->telefono . "', "; 
												$filtro .= " @origen_mail            = '" . $usuario->extradata->email . "', "; 
												$filtro .= " @origen_cp              = '" . $usuario->extradata->codigoPostal . "'  ";
												$qisql = "exec dbo.WEB_TMP_ENVIOS_MASIVOS_INSERTA @pUSU_ID =" . $usu_id . ", @ptoken ='" . $eltoken . "', " . $filtro;
												//echo $qisql; die();
												$datosInsert = DB::select($qisql);
												if ($datosInsert[0]->ERROR == "1"){
													$this->resetPedidosPending();
													return view('masivaenvios', ['tipoProductosSucursal' => $this->getTipoProductoSucursal() ,'origen_provincia'=>$request->origen_provincia,'origen_sucu'=>$request->origen_sucu,'provincias'=>$this->getProvincias(),'aclaracion_sobre_carga'=>$this->getAclaraciones(),'ERROR'=>'0','MSG'=>htmlentities($datosInsert[0]->MSG)]);
												} else 	{	
														//$objCom->auditar($request,$usu_id, "created","WCPExcelController\\importExcel",'{"path":"'. $request->import_file . '"}');
														return redirect('envio#divListado')->with('warning', 'La importación se realizó con éxito.' );
												}
											}
										} else 	{
													$this->resetPedidosPending();
													return view('masivaenvios', ['tipoProductosSucursal' => $this->getTipoProductoSucursal() ,'origen_provincia'=>$request->origen_provincia,'origen_sucu'=>$request->origen_sucu,'provincias'=>$this->getProvincias(),'aclaracion_sobre_carga'=>$this->getAclaraciones(),'ERROR'=>'1','MSG'=>'Por favor controle el archivo, hubo un error al cargarlos.']);
										}
									}
							}
						} else 	{
								$this->resetPedidosPending();
								return view('masivaenvios', ['tipoProductosSucursal' => $this->getTipoProductoSucursal() ,'origen_provincia'=>$request->origen_provincia,'origen_sucu'=>$request->origen_sucu,'provincias'=>$this->getProvincias(),'aclaracion_sobre_carga'=>$this->getAclaraciones(),'ERROR'=>'1','MSG'=>'El archivo debe ser de tipo texto y tener la extensi&oacute;n .csv para poder continuar.']);
								}

					}
				}
				catch (Illuminate\Filesystem\FileNotFoundException $exception)
				{
					$this->resetPedidosPending();
					return view('masivaenvios', ['tipoProductosSucursal' => $this->getTipoProductoSucursal() ,'origen_provincia'=>$request->origen_provincia,'origen_sucu'=>$request->origen_sucu,'provincias'=>$this->getProvincias(),'aclaracion_sobre_carga'=>$this->getAclaraciones(),'ERROR'=>'1','MSG'=>'Por favor controle el archivo, hubo un error al procesarlo.']);
				}
			} else 	{
						$this->resetPedidosPending();
						return view('masivaenvios', ['tipoProductosSucursal' => $this->getTipoProductoSucursal() ,'origen_provincia'=>$request->origen_provincia,'origen_sucu'=>$request->origen_sucu,'provincias'=>$this->getProvincias(),'aclaracion_sobre_carga'=>$this->getAclaraciones(),'ERROR'=>'1','MSG'=>'Por favor controle el archivo, hubo un error al procesarlo.']);						
			}

		}
	}
}
?>
