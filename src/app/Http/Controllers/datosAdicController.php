<?php
namespace App\Http\Controllers;
use App\comunes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Zizaco\Entrust\EntrustFacade as Entrust;
use App\Http\Controllers\Redirect;
use App\Models\Permission;
use App\Models\Role;
use App\DatosAdicionales;
use Route;
use App\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\SucursalesController;
/*
* @fechamod 				2018-06-25
* @version 1.0.4
* @modifications
* GCar - 1.0.2 - 2018-05-24 - Se pone min,max en apellido y en telefono
* GCar - 1.0.3 - 2018-05-28 - Se cambia leyenda en form de datos de facturacion
* GCar - 1.0.4 - 2018-06-25 - Se cambia leyenda en el metodo actualizarDatosCliente
* 
*/


class datosAdicController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

	public function form()
	{
		//Valida si el usuario esta logueado
		$userController = new \App\Http\Controllers\UserController();            
		if($userController->loginCheck() == false){
			return redirect('/logout');
		}
											   
		//$resu = SucursalesController::sucursalesplanta(); var_export($resu); die();
		$name = Route::currentRouteName();
		//dump($name);
		$mensaje = "";
		$redireccion = "";
		if ($name == "ENVIOREDIRECT"){
			$mensaje = "Deb&eacute;s ingresar los siguientes datos para poder realizar un envio";
			$redireccion = "envio";
		}
		if ($name == "MASIVO"){
			$mensaje = "Deb&eacute;s ingresar los siguientes datos para poder realizar una carga masiva de env&iacute;os";
			$redireccion = "importExport";
		}
		if ($name == 'FORM'){
			$mensaje = 'Por favor, complet&aacute; la siguiente informaci&oacute;n';
			$redireccion = 'dashboard';
		}
		$objCom = new comunesController();
		if ($objCom->esUsuarioPadre()==false){
			return redirect('datosadicpadre'); 
		} else {
				$tipodocumentos = DB::table('TIPO_DOCUMENTO')->where('HABILITADO', '=', 1)->get();
				
				$sucursalesController = new SucursalesController;
				
				$condiciones = DB::table('CONDICION_IMPOSITIVA')->where('HABILITADO', '=', 1)->get();
				
				return view('datosadic', [
					'tipodocumentos' => $tipodocumentos, 
					'provincias' => $sucursalesController->provincias(), 
					'condicionimp' => $condiciones, 
					'redireccion' => $redireccion,
					'msgRequerido' => $mensaje
				]);	
		}
	}
	public function getRulesCliente($tipoalta){
		$rules = array();
		if ($tipoalta == "ACTUALIZARDATOS"){
			$rules = array(
				'apellido' => 'required|min:3|max:30', //REQUERIDO
				'email' => 'required|string|email|max:190', //REQUERIDO
				'calle' => 'required|max:30', //REQUERIDO
				'telefono' => 'required|min:6|max:15', //REQUERIDO
				'pwd' => 'required' //REQUERIDO
			);
		} else 	{
			
					$rules = array(
						'tipo_documento' => 'required|max:9', //REQUERIDO
						'documento' => 'required|max:14', //REQUERIDO
						'email' => 'required|string|email|max:190', //REQUERIDO
						'telefono' => 'required|min:6|max:15', //REQUERIDO
						'condicion_impositiva' => 'required|max:50', //REQUERIDO
						//'agente' => 'max:1', //OPCIONAL
						'obs_agente' => 'max:100', //OPCIONAL
						'calle' => 'required|max:30', //REQUERIDO
						'altura' => 'required|max:5', //REQUERIDO
						'provincia' => 'required|max:1', //REQUERIDO
						'localidad' => 'required|max:6', //REQUERIDO
						'localidadtxt' => 'required', //REQUERIDO
						'cp' => 'required|min:4|max:4', //REQUERIDO
						'piso' => 'max:2', //OPCIONAL
						'departamento' => 'max:3', //OPCIONAL
						'EXENTOPERCEPCION' => 'max:1', //OPCIONAL
						'NROCERTIFICADOEXENCION' => 'max:15', //OPCIONAL
						'TASAEXENCION' => 'max:7', //OPCIONAL
						'FECHADESDEEXENTO' => 'max:10', //OPCIONAL
						'FECHAHASTAEXENTO' => 'max:10', //OPCIONAL
					);
					if ($tipoalta == "EMPRESADASHBOARD"){				
						$rules["provincia"] = 'required';
						$rules["localidad"] = 'required';
						$rules["localidadtxt"] = 'required';
					} else 	{
							//NO ES ACTUALIZACION, ES ALTA PERO NO ES EMPRESA, ENTONCES ES CONSUMIDOR FINAL
							$rules["apellido"] = 'required|min:3|max:30';
							$rules["nombre"] = 'required|min:3|max:30';
							}
				}
		return $rules;		
	}
	public function set(Request $request, $arrobj = array())
	{
		$usu_id = Auth::id();
		//Valida si el usuario esta logueado
		$userController = new \App\Http\Controllers\UserController();            

		if ( (!isset($usu_id)) || ($userController->loginCheck() == false) ){
			echo '{"error":"2","msg":"Error, ingres&aacute; nuevamente al sistema."}';
		} 
		else {
			$objCom = new comunesController();
			if ($objCom->esUsuarioPadre()==false){	
				echo '{"error":"1","msg":"Error, deb&eacute;s tener permisos para poder continuar."}';
			} 
			else {
				$tipoalta = "";
				if (isset($arrobj["tipoalta"]))
					$tipoalta = $arrobj["tipoalta"];
				
				$objeto = new \stdClass();
				$objeto->localidad_tieneid = "N";
				if ($tipoalta != "EMPRESADASHBOARD"){	
					$objeto->EXENTOPERCEPCION = $request->EXENTOPERCEPCION;
					$objeto->NROCERTIFICADOEXENCION = $request->NROCERTIFICADOEXENCION;
					$objeto->TASAEXENCION = $request->TASAEXENCION;
					$objeto->FECHADESDEEXENTO = $request->FECHADESDEEXENTO;
					$objeto->FECHAHASTAEXENTO = $request->FECHAHASTAEXENTO;
					$objeto->apellido = $request->apellido;
					$objeto->nombre = $request->nombre;
					$objeto->cp = $request->cp;
					$objeto->tipo_documento = $request->tipo_documento;
					$objeto->condicion_impositiva = $request->condicion_impositiva;
					$objeto->provincia = $request->provincia;
					$objeto->localidad = $request->localidad;
					$objeto->telefono = $request->telefono;
					$objeto->documento = $request->documento;
					$objeto->calle = $request->calle;
					$objeto->altura = $request->altura;
					$objeto->localidadtxt = $request->localidadtxt;
					$objeto->email = $request->email;
					$objeto->piso = $request->piso;
					$objeto->departamento = $request->departamento;
					$objeto->obs_agente = $request->obs_agente;
					$objeto->email_original = $request->email_hidden != '' ? $request->email_hidden : $request->email;
				} 
				else {
					//CASO EMPRESA-AFIP
					$objeto->EXENTOPERCEPCION = $arrobj["EXENTOPERCEPCION"];
					
					if (isset($arrobj["NROCERTIFICADOEXENCION"])) 
						$arrobj["NROCERTIFICADOEXENCION"] = substr($arrobj["NROCERTIFICADOEXENCION"],0,15);
					
					$objeto->NROCERTIFICADOEXENCION = $arrobj["NROCERTIFICADOEXENCION"];
					
					if (isset($arrobj["TASAEXENCION"])) 
						$arrobj["TASAEXENCION"] = substr($arrobj["TASAEXENCION"],0,5);
					
					$objeto->TASAEXENCION = $arrobj["TASAEXENCION"];
					$objeto->FECHADESDEEXENTO = $arrobj["FECHADESDEEXENTO"];
					$objeto->FECHAHASTAEXENTO = $arrobj["FECHAHASTAEXENTO"];
						
					if (isset($arrobj["apellido"])) 
						$arrobj["apellido"] = substr($arrobj["apellido"],0,30);
					$objeto->apellido = $arrobj["apellido"];
					
					if (isset($arrobj["nombre"])) 
						$arrobj["nombre"] = substr($arrobj["nombre"],0,30);
					$objeto->nombre = $arrobj["nombre"];
					
					if (isset($arrobj["cp"])) 
						$arrobj["cp"] = substr($arrobj["cp"],0,4);
					$objeto->cp = $arrobj["cp"];
					
					$objeto->tipo_documento = $arrobj["tipo_documento"]; //SACAMOS EL CODIGO DE LA TABLA
					$objeto->condicion_impositiva = $arrobj["condicion_impositiva"]; //SACAMOS EL CODIGO DE LA TABLA

					$objeto->provincia = $arrobj["provincia"]; //EN EL WS LE PASA UN SUBSTR DE 24
					$objeto->localidad = $arrobj["localidad"]; //EN EL WS LE PASA UN SUBSTR DE 30
					
					if ( (isset($arrobj["localidad_tieneid"])) && (trim($arrobj["localidad_tieneid"]) != "") )
						$objeto->localidad_tieneid = $arrobj["localidad_tieneid"];
					
					if (isset($arrobj["telefono"])) 
						$arrobj["telefono"] = substr($arrobj["telefono"],0,15);
					$objeto->telefono = $arrobj["telefono"];
					
					if (isset($arrobj["documento"])) 
						$arrobj["documento"] = substr($arrobj["documento"],0,14);
					$objeto->documento = $arrobj["documento"];
					
					if (isset($arrobj["calle"])) 
						$arrobj["calle"] = substr($arrobj["calle"],0,30);
					$objeto->calle = $arrobj["calle"];
					
					if (isset($arrobj["altura"])) 
						$arrobj["altura"] = substr($arrobj["altura"],0,5);
					$objeto->altura = $arrobj["altura"];
					
					if (isset($arrobj["localidadtxt"])) 
						$arrobj["localidadtxt"] = substr($arrobj["localidadtxt"],0,30);
					$objeto->localidadtxt = $arrobj["localidadtxt"];
					
					$objeto->email = $arrobj["email"]; //EN EL WS LE PASA UN SUBSTR DE 30

					if (isset($arrobj["piso"])) 
						$arrobj["piso"] = substr($arrobj["piso"],0,2);
					$objeto->piso = $arrobj["piso"];
					
					if (isset($arrobj["departamento"])) 
						$arrobj["departamento"] = substr($arrobj["departamento"],0,3);
					$objeto->departamento = $arrobj["departamento"];
					
					if (isset($arrobj["obs_agente"])) 
						$arrobj["obs_agente"] = substr($arrobj["obs_agente"],0,100);
					$objeto->obs_agente = $arrobj["obs_agente"];

					$objeto->email_original = $objeto->email;
				}
				
				$objeto->EXENTOPERCEPCION = $objCom->treatStr($objeto->EXENTOPERCEPCION);
				$objeto->NROCERTIFICADOEXENCION = $objCom->treatStr($objeto->NROCERTIFICADOEXENCION);
				$objeto->TASAEXENCION = $objCom->treatStr($objeto->TASAEXENCION);
				$objeto->FECHADESDEEXENTO = $objCom->treatStr($objeto->FECHADESDEEXENTO);
				$objeto->FECHAHASTAEXENTO = $objCom->treatStr($objeto->FECHAHASTAEXENTO);
				$objeto->apellido = $objCom->treatStr($objeto->apellido);
				$objeto->nombre = $objCom->treatStr($objeto->nombre);
				$objeto->cp = $objCom->treatStr($objeto->cp);
				$objeto->tipo_documento = $objCom->treatStr($objeto->tipo_documento);
				$objeto->condicion_impositiva = $objCom->treatStr($objeto->condicion_impositiva);
				$objeto->provincia = $objCom->treatStr($objeto->provincia);
				$objeto->localidad = $objCom->treatStr($objeto->localidad);
				$objeto->telefono = $objCom->treatStr($objeto->telefono);
				$objeto->documento = $objCom->treatStr($objeto->documento);
				$objeto->calle = $objCom->treatStr($objeto->calle);
				$objeto->altura = $objCom->treatStr($objeto->altura);
				$objeto->localidadtxt = $objCom->treatStr($objeto->localidadtxt);
				$objeto->email = $objCom->treatStr($objeto->email);
				$objeto->email_original = $objCom->treatStr($objeto->email_original);
				$objeto->piso = $objCom->treatStr($objeto->piso);
				$objeto->departamento = $objCom->treatStr($objeto->departamento);
				$objeto->obs_agente = $objCom->treatStr($objeto->obs_agente);
										
				$rules = $this->getRulesCliente($tipoalta);
				
				if ($tipoalta != "EMPRESADASHBOARD"){				
					$validator = Validator::make($request->all(), $rules);
				} 
				else {
					$validator = Validator::make($arrobj, $rules);
				}
				
				if ($validator->fails()) {
					$mensajes = $validator->errors()->all();
					$msg = "";
					
					for ($i=0;$i<COUNT($mensajes);$i++){
						$msg .= $mensajes[$i] . "<br>";
					}						
					
					$msg =  str_replace("'","",$msg);
					$msg =  str_replace('"',"",$msg);
					echo '{"error":"1","msg":"Verific&aacute; los campos requeridos<br>' . $msg . '"}';
				} 
				else {
					
					$mensaje = "";
					if ( ($objeto->condicion_impositiva == "RI") && ($objeto->EXENTOPERCEPCION == 1) ){
						if ($objeto->NROCERTIFICADOEXENCION == "")
							$mensaje .= "Nro de certificado exenci&oacute;n<br/>";
						
						if ( ($objeto->TASAEXENCION == "") || ( ($objeto->TASAEXENCION != "0") && (!is_numeric($objeto->TASAEXENCION)) ) ){
							$mensaje .= "Tasa de Exenci&oacute;n no v&aacute;lida<br/>";
						} 
						else {
							$tasaok = false;
							$elnro = $objeto->TASAEXENCION;
							$tasa = (float)$elnro;
							
							if ( ($tasa >= 0) && ($tasa <= 100) ){
								$tasaok = true;
							}
							
							if ($tasaok != true)
								$mensaje .= "Tasa de Exenci&oacute;n no v&aacute;lida (Rango 0 a 100)<br/>";
						}
			
						if ($objeto->FECHADESDEEXENTO == "")
							$mensaje .= "Fecha de Inicio exento<br/>";
				
						if ($objeto->FECHAHASTAEXENTO == "")
							$mensaje .= "Fecha hasta exento<br/>";
					}

					$objeto->apellido = $objCom->onlyAZ09($objeto->apellido); //LE SACO LOS CARACTERES RAROS
					$objeto->nombre = $objCom->onlyAZ09($objeto->nombre); //LE SACO LOS CARACTERES RAROS
					$objeto->apellido = substr($objeto->apellido,0,30);
					$objeto->nombre = substr($objeto->nombre,0,30);											
					$apellido = $objeto->apellido;
					$nombre = $objeto->nombre;

					if (isset($objeto->calle))
						$objeto->calle = substr($objeto->calle,0,30);
																
					if (comunesController::isValidAZaz09($apellido) == false) {
					   $mensaje .= "Ingrese un apellido v&aacute;lido<br/>";
					}
					
					if (comunesController::isValidAZaz09($nombre) == false) {
					   $mensaje .= "Ingrese un nombre v&aacute;lido<br/>";
					}
					
					$elcp = $objeto->cp;
					if ( (!is_numeric($elcp)) || (strlen($elcp) != 4) ) {
						$mensaje .= "El C&oacute;digo postal debe ser v&aacute;lido<br/>";
					} 
					else {
						if ($tipoalta != "EMPRESADASHBOARD"){
							if ( (isset($objeto->provincia)) && ($objeto->provincia != "") && (isset($objeto->cp)) && ($objeto->cp != "") ){
								$sucursalesController = new SucursalesController;
								$pPROV = $objeto->provincia;
								$cp_destino = $objeto->cp;
								$ressucu = $sucursalesController->validaCPByProv($pPROV, $cp_destino);
								
								if ($ressucu["cod"] == "1"){
									$mensaje .= "Cod. postal incorrecto.";
								}
								
							}
						}
					}
					
					//CONTROLAMOS SI YA EXISTE LOS DATOS DE FACTURACION
					$datos = DB::table('DATOS_ADICIONALES')->where('USU_ID', '=', $usu_id)->get();
													
					if ( ($mensaje == "") && (COUNT($datos)>0) ){
						$mensaje = "Ya se agregaron los datos del cliente, en estos momentos no puede editar los datos.";
					}
					
					if ($mensaje != ""){
						$mensaje = "Compruebe los campos:<br/>" . $mensaje;
						echo '{"error":"1","msg":"' . $mensaje . '"}';
					} 
					else {
						$razonSocial = $apellido . " " . $nombre;
						$razonSocial = substr($razonSocial,0,30);
						$idtipodocumento = "";

						if ($tipoalta != "EMPRESADASHBOARD"){
							$tipos_docs = DB::table('TIPO_DOCUMENTO')->where('ID', '=', $objeto->tipo_documento)->get();
						}
						else {
							$tipos_docs = DB::table('TIPO_DOCUMENTO')->where('CODIGO', '=', $objeto->tipo_documento)->get();
						}
		
						$tipo_documento_desc = $tipos_docs[0]->DESCRIPCION;
						$tipo_documento_codigo = $tipos_docs[0]->CODIGO;
						$idtipodocumento = $tipos_docs[0]->ID;
						
						if ($tipoalta != "EMPRESADASHBOARD"){
							$datoCI = DB::table('CONDICION_IMPOSITIVA')->where('CODIGO', '=', $objeto->condicion_impositiva)->get();
						}
						else {
							$datoCI = DB::table('CONDICION_IMPOSITIVA')->where('CATEGORIAFISCAL', '=', $objeto->condicion_impositiva)->get();
						}
						
						$condicion_impositiva = $datoCI[0]->ID;
						$condicion_impositiva_fiscal = $datoCI[0]->CATEGORIAFISCAL;
				
						$altaClientePaqueteria = WSController::getWS('altaClientePaqueteria');
						$url = $altaClientePaqueteria;
						$clienteWS = new WSController();
						
						$procodigo = "";
						$idlocalidad = "";
						$datoPRV = DB::table('TMP_PROVINCIA')->where('PRO_CODIGO', '=', $objeto->provincia)->get();
						$provincia_nombre = "";
						
						if (COUNT($datoPRV) > 0)
							$provincia_nombre = $datoPRV[0]->PRO_NOMBRE;
						$procodigo = $objeto->provincia;
														
						if ($tipoalta != "EMPRESADASHBOARD"){
							$idlocalidad = $objeto->localidad;
						} 
						else {
							if ( (isset($objeto->localidad_tieneid)) && ($objeto->localidad_tieneid == "S") )
								$idlocalidad = $objeto->localidad;
							else
								$idlocalidad = "0";
						}
						
						if ( (!isset($objeto->localidadtxt)) || ($objeto->localidadtxt == "") ){
							$objeto->localidadtxt = $provincia_nombre;
						}
								
						$datosWS = [
							"nombreCliente" => "",
							"apellidoCliente" => "",
							"razonSocial" => strtoupper($razonSocial),
							"telefonoCliente" => $objeto->telefono,
							"tipoDocumento" => $tipo_documento_codigo,
							"nroDocunmento" => $objeto->documento,
							"calle" => $objeto->calle,
							"numero" => '0', //LO PIDE COMO REQ ARQ																	
							"codigoProvincia" => $procodigo, //Cod Provincia
							"provincia" => substr($provincia_nombre,0,24), //Nombre Provincia
							"codigoLocalidad" => "",
							"localidad" => substr($objeto->localidadtxt,0,35),
							"email" => substr($objeto->email_original,0,190),
							"codigoPostal" => $objeto->cp,
							"piso" => $objeto->piso,
							"dpto" => $objeto->departamento,
							"indicadorCategoriaFiscal" => "",
							"codigoCategoriaFiscal" => $condicion_impositiva_fiscal
						];

						if ( ($condicion_impositiva_fiscal == "01") && ($objeto->EXENTOPERCEPCION == "1") ){
							
							$datosWS["nroCertificadoExencion"] = $objeto->NROCERTIFICADOEXENCION;
							
							$tasaExencion = $objeto->TASAEXENCION;
							$tasaExencion = str_replace(".",",",$tasaExencion);
							
							$datosWS["tasaExencion"] = $tasaExencion;
							$datosWS["fechaInicioExento"] = $objCom->treatStrDate($objeto->FECHADESDEEXENTO, "DD/MM/AAAA","AAAA-MM-DD");
							$datosWS["fechaHastaExento"] = $objCom->treatStrDate($objeto->FECHAHASTAEXENTO, "DD/MM/AAAA","AAAA-MM-DD");												
						
						} 
						else {
							
							$datosWS["nroCertificadoExencion"] = "";
							$datosWS["tasaExencion"] = "";
							$datosWS["fechaInicioExento"] = "";
							$datosWS["fechaHastaExento"] = "";
						}
						
						if ( (!isset($procodigo)) || (trim($procodigo) == "") ){
							echo '{"error":"1","msg":"Debe seleccionar una provincia"}';
						} 
						else if ( ($datosWS["fechaInicioExento"] != "") && ($datosWS["fechaHastaExento"] != "") && ($datosWS["fechaHastaExento"] <= $datosWS["fechaInicioExento"]) ){
							echo '{"error":"1","msg":"La fecha de fin exento debe ser mayor a la fecha de inicio exento"}';
							} 
							else {

								//dd($datosWS);
								$json = $clienteWS->clientMetod($url, $datosWS, "POST");
								$resJson = json_decode($json, true);
								//var_export($resJson); die();

								///////////////////////////////////////////////////
								$emarsys_info = ParametroController::getParametro('EMARSYS_INFO');
								$emarsys_nro_lista = ParametroController::getParametro('EMARSYS_NRO_LISTA');

								if($emarsys_info == 'SI'){
									$emarsys = new SuiteApiController();

									$sap_id = isset($resJson["entity"]) && isset($resJson["entity"]["nroCliente"]) ? $resJson["entity"]["nroCliente"] : '-';

									//"14":"AR",  <--- problemas con este id
									$emarsys->send(
										'PUT', 
										'contact/?create_if_not_exists=1',
										'{
											"contact_list_id":"'.$emarsys_nro_lista.'",
											"key_id": "3",
											"contacts":[{
												"3":"'.$objeto->email_original.'",
												"12":"'.$objeto->provincia.'",
												"13":"'.$objeto->cp.'",
												"5802":"'. $sap_id .'",
												"14":"7",
												"31":true
											}]
										}'
									);
								}
								///////////////////////////////////////////////////

								//FALTA PROBAR EL WS, SE PONE LA CONDICION FORZADA.
								if (!isset($resJson["cod"]) || $resJson["cod"] != "0" ){
									$msg = (isset($resJson["msg"]))?$resJson["msg"]:"Error al intentar realizar la solicitud, intentelo en unos instantes.";
									$msg = str_replace("'","",$msg);
									$msg = str_replace('"',"",$msg);
									$datos_del_ws = json_encode($datosWS);
									$datos_del_ws = str_replace('"',"'",$datos_del_ws);
									$objCom->auditar($request,$usu_id, "created","datosAdicController\\set",'{"msg":"ERROR EN ALTA DE CLIENTE EN WS","description":"' . $msg . '","url":"'. $url .'","datasend":"' . $datos_del_ws . '"}');

									echo '{"error":"1","msg":"' . $msg . '"}';
								}	
								else {
									$entidad = null;
									if (isset($resJson["entity"]))
									$entidad = $resJson["entity"];
									$nroCliente = "";
									$nroSubCuenta = "";
									if (isset($entidad["nroCliente"])){
										$nroCliente	= $entidad["nroCliente"];
									} else if (isset($entidad->nroCliente)){
										$nroCliente	= $entidad->nroCliente;
									}
									if (isset($entidad["nroSubCuenta"])){
										$nroSubCuenta	= $entidad["nroSubCuenta"];
									} else if (isset($entidad->nroSubCuenta)){
										$nroSubCuenta	= $entidad->nroSubCuenta;
									}
									//var_dump($entidad); die();
									$usuario = User::find($usu_id);
									$usuario->cliente = $nroCliente;
									$usuario->nrocliente = $nroCliente;
									$usuario->save();
																					
									$obs_agente = (isset($objeto->obs_agente))?$objeto->obs_agente:"";
									$datos = DB::table('DATOS_ADICIONALES')->where('USU_ID', '=', $usu_id)->get();

									$valores = '{"TIPO_DOCUMENTO":"' . $tipo_documento_codigo . '","APELLIDO":"'.$apellido.'","NOMBRE":"'.$nombre.'","TELEFONO":"'.$objeto->telefono.'","CONDICION_IMPOSITIVA":"'.$condicion_impositiva.'","DOCUMENTO":"'.$objeto->documento.'","OBS_AGENTE":"'.$obs_agente.'","CALLE":"'.$objeto->calle.'","ALTURA":"'.$objeto->altura.'","PISO":"'.$objeto->piso.'","DEPARTAMENTO":"'.$objeto->departamento.'","PROVINCIA":"'.$objeto->provincia.'","LOCALIDAD":"'.$objeto->localidad.'","CP":"'.$objeto->cp.'","EMAIL":"'."".'","EXENTOPERCEPCION":"'. $objeto->EXENTOPERCEPCION .'","TASAEXENCION":"'. $objeto->TASAEXENCION .'","FECHADESDEEXENTO":"'. $objeto->FECHADESDEEXENTO .'","NROCERTIFICADOEXENCION":"'. $objeto->NROCERTIFICADOEXENCION .'","FECHAHASTAEXENTO":"'. $objeto->FECHAHASTAEXENTO .'"}';
									
									if (COUNT($datos)>0){
										
										/*
										
										DatosAdicionales::where('USU_ID', $usu_id)->update([
										'TIPO_DOCUMENTO' => $objeto->tipo_documento,
										//'APELLIDO' => $objeto->apellido,
										//'NOMBRE' => $objeto->nombre,
										//'EMAIL' => $objeto->email,
										'TELEFONO' => $objeto->telefono,
										'CONDICION_IMPOSITIVA' => $condicion_impositiva,
										'DOCUMENTO' => $objeto->documento,
										'OBS_AGENTE' => $obs_agente,
										'CALLE' => $objeto->calle,
										'ALTURA' => $objeto->altura,
										'PISO' => $objeto->piso,
										'DEPARTAMENTO' => $objeto->departamento,
										'PROVINCIA' => $objeto->provincia,
										'LOCALIDAD' => $objeto->localidad,
										'EXENTOPERCEPCION' => $objeto->EXENTOPERCEPCION,
										'TASAEXENCION' => $objeto->TASAEXENCION,
										'FECHADESDEEXENTO' => $objCom->treatStrDate($objeto->FECHADESDEEXENTO, "DD/MM/AAAA","AAAA-MM-DD") ,
										'FECHAHASTAEXENTO' => $objCom->treatStrDate($objeto->FECHAHASTAEXENTO, "DD/MM/AAAA","AAAA-MM-DD") ,
										'NROCERTIFICADOEXENCION' => $objeto->NROCERTIFICADOEXENCION,
										'CP' => $objeto->cp]);
										$objCom->auditar($request,$usu_id, "updated","datosAdicController\\set",$valores);
										echo '{"error":"0","msg":"Datos modificados correctamente"}';
										
										*/
													
										echo '{"error":"1","msg":"Ya se agregaron los datos del cliente, en estos momentos no pod&eacute;s editar los datos."}';
										
									} 
									else {
										$insert[] = [
										'USU_ID' => $usu_id,
										'APELLIDO' => $objeto->apellido,
										'NOMBRE' => $objeto->nombre,
										'EMAIL' => $objeto->email,
										//'APELLIDO' => $usuario->lastname,
										//'NOMBRE'   => $usuario->name,
										//'EMAIL'    => $usuario->email,
										'TELEFONO' => $objeto->telefono,
										'CONDICION_IMPOSITIVA' => $condicion_impositiva,
										'DOCUMENTO' => $objeto->documento,
										'OBS_AGENTE' => $obs_agente,
										'CALLE' => $objeto->calle,
										'ALTURA' => $objeto->altura,
										'PISO' => $objeto->piso,
										'DEPARTAMENTO' => $objeto->departamento,
										'PROVINCIA' => $procodigo,
										//'LOCALIDAD' => $idlocalidad,
										'LOCALIDAD' => substr($objeto->localidadtxt,0,35),
										'EXENTOPERCEPCION' => $objeto->EXENTOPERCEPCION,
										'TASAEXENCION' => $objeto->TASAEXENCION,
										//'FECHADESDEEXENTO' => date('Y-m-d', strtotime(str_replace('-', '/', $objCom->treatStrDate($objeto->FECHADESDEEXENTO, "DD/MM/AAAA","AAAA-MM-DD")))) ,
										//'FECHAHASTAEXENTO' => date('Y-m-d', strtotime(str_replace('-', '/', $objCom->treatStrDate($objeto->FECHAHASTAEXENTO, "DD/MM/AAAA","AAAA-MM-DD")))) ,
										'FECHADESDEEXENTO' => $objCom->treatStrDate($objeto->FECHADESDEEXENTO, "DD/MM/AAAA","AAAA-MM-DD") ,
										'FECHAHASTAEXENTO' => $objCom->treatStrDate($objeto->FECHAHASTAEXENTO, "DD/MM/AAAA","AAAA-MM-DD") ,
										'NROCERTIFICADOEXENCION' => $objeto->NROCERTIFICADOEXENCION,
										'CP' => $objeto->cp,
										'TIPO_DOCUMENTO' => $idtipodocumento,
										'CLIENTE' => $nroCliente,
										'SUBCUENTA' => $nroSubCuenta
										//,
										// 'created_at' => date("Y-m-d H:m:s"),
										// 'updated_at' => date("Y-m-d H:m:s")
										];
										DatosAdicionales::insert($insert);
										$objCom->auditar($request,$usu_id, "created","datosAdicController\\set",$valores);
										echo '{"error":"0","msg":"Datos agregados correctamente"}';
									}
								}				
							}								
						}
					}
				}
			}
	}

	public function emarsys_contact(string $email, string $provincia, string $cp, string $sap_id)
	{
		$emarsys_info = ParametroController::getParametro('EMARSYS_INFO');

		if($emarsys_info == 'SI'){
			$emarsys = new SuiteApiController();

			//"14":"AR",  <--- problemas con este id
			$emarsys->send(
				'PUT', 
				'contact/?create_if_not_exists=1',
				'{
					"contact_list_id":"'.env('EMARSYS_NRO_LISTA').'",
					"key_id": "3",
					"contacts":[{
						"3":"'.$email.'",
						"11":"'.$provincia.'",
						"13":"'.$cp.'",
						"5802":"'.$sap_id.'",
						"31":true
					}]
				}'
			);
		}
	}

	public function actualizarDatosCliente(Request $request)
	{
		$usu_id = Auth::id();
		//Valida si el usuario esta logueado
		$userController = new \App\Http\Controllers\UserController();


		
		if ( (!isset($usu_id)) || ($userController->loginCheck() == false) ){
			echo '{"error":"2","msg":"Error, ingres&aacute; nuevamente al sistema."}';
		} else 	{
			
			$objCom = new comunesController();
			
			if ($objCom->esUsuarioPadre()==false){
				
				echo '{"error":"1","msg":"Error, deb&eacute;s tener permisos para poder continuar."}';
				
			} 
			else if ($objCom->tieneDatos($usu_id) == false) {	
				echo '{"error":"1","msg":"Error, deb&eacute;s tener datos para poder continuar."}';
				} else {
					$rules = $this->getRulesCliente("ACTUALIZARDATOS");
					$res_usr = $objCom->devolverPadreWS();
					$msg = "";
					$tipoDocumento = $res_usr->extradata->tipoDocumento;
					
					//CASO DISTINTO DE CUIT/EMPRESA YA SABEMOS QUE SE LLAMA PARA UNA ACTUALIZACION
					if ($tipoDocumento != "80"){
						$validator = Validator::make($request->all(), $rules);
						if ($validator->fails()) {
							$mensajes = $validator->errors()->all();
							
							for ($i=0;$i<COUNT($mensajes);$i++){
								$msg .= $mensajes[$i] . "<br>";
							}
							
							$msg =  str_replace("'","",$msg);
							$msg =  str_replace('"',"",$msg);
						}
					}
								
					if ($msg != ""){
						echo '{"error":"1","msg":"Verific&aacute; los campos requeridos<br>' . $msg . '"}';
					} 
					else {
						$clienteWS = new WSController(); 		
						$datos = array("mail" => Auth::User()->email, "pass" => $request->pwd); 			
						$resultado = $clienteWS->login($datos);
						
						if ( (!isset($resultado->cod)) || ($resultado->cod != 0) ){
							echo '{"error":"1","msg":"Contrase&ntilde;a incorrecta. No se han podido realizar los cambios."}';
						} else 	{
							
							$nroCliente = $res_usr->extradata->nroCliente;
							$nroDocumento = $res_usr->extradata->nroIdentificacionFiscal;
							$NroSubCuenta = $res_usr->extradata->nroSubCuenta;


						
							$datosWS = [
								"nroCliente" => $nroCliente,
								"nroSubCuenta"=>$NroSubCuenta,
								"nroDocumento"=>$nroDocumento,
								"tipoDocumento"=>$tipoDocumento
							];


							//CASO SUJETO DISTINTO A EMPRESA
							if ($tipoDocumento <> "80"){
								//la localidad va como descripcion
								$loc_txt =SucursalesController::getLocalidadById($request->provincia , $request->localidad)['nombre'] ;


								$datosWS["nombreCliente"] = $objCom->treatStr($request->apellido);
								$datosWS["apellidoCliente"] = $objCom->treatStr($request->apellido);
								$datosWS["razonSocial"] = $objCom->treatStr($request->apellido);
								$datosWS["telefonoCliente"] = $objCom->treatStr($request->telefono);
								$datosWS["direccion"] = $objCom->treatStr($request->calle);
								$datosWS["codigoPostal"] = $objCom->treatStr($request->cp);
								$datosWS["codigoProvincia"] = $objCom->treatStr($request->provincia);
								$datosWS["localidad"] =$objCom->treatStr($loc_txt);
								$datosWS["codigoCategoriaFiscal"] = $res_usr->extradata->CATEGORIAFISCAL;
								$datosWS["nroCertificadoExencion"] = $res_usr->extradata->nroCertificadoExencion;
								$datosWS["tasaExencion"] = $res_usr->extradata->tasaExencion;
								$datosWS["fechaInicioExento"] = $objCom->treatStrDate($objCom->scanFechaEntrada($res_usr->extradata->fechaInicioExento), "DD/MM/AAAA","AAAA-MM-DD");
								$datosWS["fechaHastaExento"]  = $objCom->treatStrDate($objCom->scanFechaEntrada($res_usr->extradata->fechaHastaExento), "DD/MM/AAAA","AAAA-MM-DD");
							}
														
							$url = WSController::getWS('actualizarCliente');
							$json = $clienteWS->clientMetod($url, $datosWS, "POST");
							$resJson = json_decode($json, true);

							//dd($url, $datosWS, $resJson);

							//var_dump($datosWS);
							$mensajeError = "Error al intentar realizar la solicitud, intentelo en unos instantes.";


							/*
							 *  ------------- Tener cuidado de subir esto a test es para puentear el SAP hasta que se arregle
							 */

							//$resJson["cod"] = 0;

							/*
							 *  ------------- usar lo de arriba cuando no ande SAP
							 */



							if ( (!isset($resJson["cod"])) || ($resJson["cod"] != "0") ){
								$msg = (isset($resJson["msg"]))?$resJson["msg"]:$mensajeError;
								$msg = str_replace("'","",$msg);
								$msg = str_replace('"',"",$msg);
								if ($msg == "") {
									$msg = $mensajeError;
								}

								echo '{"error":"1","msg":"' . $msg . '"}';
								$objCom->auditar($request,$usu_id, "created","datosAdicController\\actualizarDatosCliente",'{"msg":"ERROR EN ACTUALIZACION DE CLIENTE EN WS actualizarCliente","description":"' . $msg . '","url":"'. $url .'","cliente":"' . $nroCliente . '"}');
							}
							else {




								if ( ($resJson["cod"] == "0") && ($tipoDocumento != "80") ){
									$res = DB::table('DATOS_ADICIONALES')
									->where(
										[ ['USU_ID','=',$usu_id],['CLIENTE','=', $nroCliente] ]
									)
									->update( 
										[
											'provincia' => $objCom->treatStr($request->provincia),
											'localidad' => $objCom->treatStr($loc_txt),
											'calle' => $objCom->treatStr($request->calle),
											'altura'=> $objCom->treatStr($request->altura),
											'piso' => $objCom->treatStr($request->piso),
											'departamento'=> $objCom->treatStr($request->departamento),
											'cp'=> $objCom->treatStr($request->cp),
											'telefono' => $objCom->treatStr($request->telefono),
											'id_rubro' => $objCom->treatStr($request->rubro),
											'rubro_desc' => $objCom->treatStr($request->custom_rubro)

										] 
										);
								}
								//1.0.4
								$msg = "Se actualizaron los datos impositivos correctamente ";
								echo '{"error":"' . $resJson["cod"] . '","msg":"' . $msg . '"}';
							}
												
						}
					}	
				}
			}
		}
	/*
	* Ingresa por primera ves el dato adicional de la sucursal *
	*/
	public function datoAdicionalSucursal(Request $request){
		$usu_id = Auth::id();
		
		//Valida si el usuario esta logueado
		$userController = new \App\Http\Controllers\UserController();	
		
		if ( (!isset($usu_id)) || ($userController->loginCheck() == false) ){
			return redirect('logout'); 
		}else{
			$filtros = "";
			$id_usuario = Auth::user()->id;
			$filtros.= " @vid_user = ". $id_usuario." , ";
			$filtros.= " @vSUc_codigo_planta  = '". $request->sucursal."'";
			$modificar = DB::select( "exec dbo.JB_SP_WS_ACTUALIZAR_SUC_IMPO" . $filtros);
			if($modificar[0]->computed=='OK'){
				return json_encode(array('error' => 0, 'msg' => 'Sucursal Modificada' ));
			}else{
				return json_encode(array('error' => 1, 'msg' => 'Error al querer modificar la sucursal' ));
			}
		}
		
	}
	public static function tieneDatos($usuid = "")
	{
		if ($usuid == "")
		$usuid = Auth::id();
		$objCom = new comunesController();
		return $objCom->tieneDatos($usuid);
	}
	public static function traerDatos($usuid = "")
	{
		if ($usuid == "")
		$usuid = Auth::id();
		$objCom = new comunesController();
		return $objCom->traerDatos($usuid);
	}
	public static function modificarSucursalCabecera(Request $request)
	{
 		// $usuid = Auth::id();
		//Valida si el usuario esta logueado
		// $userController = new \App\Http\Controllers\UserController();	
		
		// if ( (!isset($usu_id)) || ($userController->loginCheck() == false) ){
		// 	return redirect('logout'); 
		// }else{
		// 	return $usuid;
		// }

		DB::table('DATOS_ADICIONALES')
        ->where('USU_ID', Auth::user()->id)
        ->update(['origen_sucursal' => $request->nuevaSucursal]);  

		$datosAdicionales = new datosAdicController(Auth::user()->id);
		$datosAdicional = $datosAdicionales->traerDatos();
		return $datosAdicional;
	}
}
?>
