<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use App\Models\Role;
use App\comunes;
use App\User;
use App\Http\Controllers\datosAdicController;
use App\Http\Controllers\SucursalesController;
use Illuminate\Http\Request;
use Zizaco\Entrust\EntrustFacade as Entrust;
use Illuminate\Support\Facades\Auth;
/*
* @fechadesde 				2018-06-06-1452
* @version 1.0.3
* @modifications
* GCar - 1.0.2 - 2018-05-23 - Se evalua el campo localidad_id, si tiene con datos se evalua tambien localidadtxt
* GCar - 1.0.3 - 2018-06-06 - Se pone el cuit en sesion de usuario para evitar posibles problemas de token con validar afip.
*/


class HomeController extends Controller
{
    
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    public function index()    {

		//Valida si el usuario esta logueado
		$userController = new \App\Http\Controllers\UserController();	
		if($userController->loginCheck() == false){
			return redirect('/logout');
		}
	
		$d = new datosAdicController;
		$mensajeregistro = "";
		if (! $d->tieneDatos() ) {
			$mensajeregistro = "Est&aacute; pendiente el &uacute;ltimo paso para poder operar con ". config('app.shortname') ;
			$sucursalesController = new SucursalesController;
			return view('home',['mensajeregistro' => $mensajeregistro, 'provincias' => $sucursalesController->provincias()]);
		} else {
			$mensajeregistro = "";
			return redirect('/');
		}
    } 
	
	// add 2018-02-02 - sp2.
	public function getDataByCuit(Request $request) {
		
		//Valida si el usuario esta logueado
		$userController = new \App\Http\Controllers\UserController();	
		
		if ($userController->loginCheck() == false){
			echo '{"error":"1","msg":"Error, inicie sesi&oacute;n nuevamente en el sistema."}';
		} else 	{
			
					if ( Auth::user() ){
						$usu_id = Auth::user()->id;
						$ws = new WSController();
						$objCom = new comunesController();
						$perror = "0";
						$pmsg = "";
						$elcuit    = $request->cuitRepresentada;
						$elcuitses = $request->session()->get($usu_id . 'elcuit' . $elcuit);
						$tieneses = "0";
						$tipoDocSAP = "";
						$nroDocSAP = "";
						$razonSocialAfip = "";
						$nroDocumentoAfip = "";
						$tipoDocumentoAfip = "";
						$codPostalAfip = "";
						$direccionAfip = "";
						$codProvinciaAfip = "";
						$provinciaNombre = "";
						$localidadAfip = "";
						$codCatFiscalAfip = "";
						$codCatFiscalDesc = "";
						
						$usuario = User::find(Auth::user()->id);
						$telefono = $usuario->codigo_area_celular . " " . $usuario->celular;
						$email  = $usuario->email;
						
						
						//SI ESTABA SETEADO, TRAIGO LOS DATOS
						if ( (isset($elcuitses)) && ($elcuitses != null) && ($elcuitses != "") ){
								
								$tipoDocSAP			= $request->session()->get($usu_id . 'tipoDocSAP'         . $elcuit);
								$nroDocSAP 			= $request->session()->get($usu_id . 'nroDocSAP'          . $elcuit);
								$razonSocialAfip 	= $request->session()->get($usu_id . 'razonSocialAfip'    . $elcuit);
								$nroDocumentoAfip 	= $request->session()->get($usu_id . 'nroDocumentoAfip'   . $elcuit);
								$tipoDocumentoAfip 	= $request->session()->get($usu_id . 'tipoDocumentoAfip'  . $elcuit);
								$codPostalAfip 		= $request->session()->get($usu_id . 'codPostalAfip'      . $elcuit);
								$direccionAfip 		= $request->session()->get($usu_id . 'direccionAfip'      . $elcuit);
								$codProvinciaAfip 	= $request->session()->get($usu_id . 'codProvinciaAfip'   . $elcuit);
								$localidadAfip 		= $request->session()->get($usu_id . 'localidadAfip'      . $elcuit);
								$codCatFiscalAfip 	= $request->session()->get($usu_id . 'codCatFiscalAfip'   . $elcuit);
								$tieneses = "1";

						} else 	{
									//ENTRO COMO CONSULTA, NO ESTA EL CUIT EN SESION
									$url = WSController::getWS('validarCliente');
									$datosWS = ["nroDocumento"=>$request->cuitRepresentada,"tipoDocumento"=>"80"];	
									$resultWS = $ws->clientMetodPost($url, $datosWS);
									var_dump($datosWS);
									$resTipoProd = json_decode($resultWS);
									//var_dump($url, $resultWS);die;
									if (!isset($resTipoProd->cod)){
										$perror = "1";
										$pmsg = "Hubo un error intentelo nuevamente.";
									}else {
												$perror = $resTipoProd->cod;
												if (!isset($resTipoProd->msg)){
													$perror = "1";
													$pmsg = "Hubo un error intentelo nuevamente.";
												} else {
													$pmsg = $resTipoProd->msg . "-";
												}
									}
									
									if ($perror == "0"){
										if ( (!isset($resTipoProd->entity)) || (!isset($resTipoProd->entity->datosAfip)) ){
											$perror = "1";
											$pmsg = "Hubo un error intentelo nuevamente.";
										} else 	{
													$objEntidad = $resTipoProd->entity->datosAfip;
													$tipoDocSAP = ( (isset($objEntidad->tipoDocumento)) && (trim($objEntidad->tipoDocumento) != "") )?$objEntidad->tipoDocumento:"";
													$nroDocSAP = ( (isset($objEntidad->nroDocumento)) && (trim($objEntidad->nroDocumento) != "") )?$objEntidad->nroDocumento:"";
													$razonSocialAfip = ( (isset($objEntidad->razonSocial)) && (trim($objEntidad->razonSocial) != "") )?$objEntidad->razonSocial:"";
													$nroDocumentoAfip = ( (isset($objEntidad->nroDocumento)) && (trim($objEntidad->nroDocumento) != "") )?$objEntidad->nroDocumento:"";
													$tipoDocumentoAfip = ( (isset($objEntidad->tipoDocumento)) && (trim($objEntidad->tipoDocumento) != "") )?$objEntidad->tipoDocumento:"";
													$codPostalAfip = ( (isset($objEntidad->codigoPostal)) && (trim($objEntidad->codigoPostal) != "") )?$objEntidad->codigoPostal:"";
													$direccionAfip = ( (isset($objEntidad->direccion)) && (trim($objEntidad->direccion) != "") )?$objEntidad->direccion:"";
													$codProvinciaAfip = ( (isset($objEntidad->codigoProvincia)) && (trim($objEntidad->codigoProvincia) != "") )?$objEntidad->codigoProvincia:"";
													$localidadAfip = ( (isset($objEntidad->localidad)) && (trim($objEntidad->localidad) != "") )?$objEntidad->localidad:"";
													$codCatFiscalAfip = ( (isset($objEntidad->codigoCategoriaFiscal)) && (trim($objEntidad->codigoCategoriaFiscal) != "") )?$objEntidad->codigoCategoriaFiscal:"";
												
													$request->session()->put(($usu_id . 'tipoDocSAP'         . $elcuit), $tipoDocSAP);
													$request->session()->put(($usu_id . 'nroDocSAP'          . $elcuit), $nroDocSAP);
													$request->session()->put(($usu_id . 'razonSocialAfip'    . $elcuit), $razonSocialAfip);
													$request->session()->put(($usu_id . 'nroDocumentoAfip'   . $elcuit), $nroDocumentoAfip);
													$request->session()->put(($usu_id . 'tipoDocumentoAfip'  . $elcuit), $tipoDocumentoAfip);
													$request->session()->put(($usu_id . 'codPostalAfip'      . $elcuit), $codPostalAfip);
													$request->session()->put(($usu_id . 'direccionAfip'      . $elcuit), $direccionAfip);
													$request->session()->put(($usu_id . 'codProvinciaAfip'   . $elcuit), $codProvinciaAfip);
													$request->session()->put(($usu_id . 'localidadAfip'      . $elcuit), $localidadAfip);
													$request->session()->put(($usu_id . 'codCatFiscalAfip'   . $elcuit), $codCatFiscalAfip);
													//ESTE ES EXTRA ME SIRVE COMO FLASH DE CONTROL
													$request->session()->put(($usu_id . 'elcuit'   . $elcuit), $elcuit);
												
												}
									}
						
								}
						
						//$perror = "0";
						//$codCatFiscalAfip = "07";
						//$codCatFiscalAfip = "01";
						if ( (isset($request->tipo)) && ($request->tipo == "SET") && ($perror == "0") ){
							$datosAdicionales = new datosAdicController(Auth::user()->id);
							$arrobj = array();
							$arrobj['tipoalta']  = 'EMPRESADASHBOARD';
							$arrobj['tipo_documento']  = '80';
							$arrobj['apellido']  = $objCom->treatStr($razonSocialAfip);
							$arrobj['nombre']  = '';
							$arrobj['documento']  = $objCom->treatStr($request->cuitRepresentada);
							$arrobj['telefono']  = $telefono;
							$arrobj['condicion_impositiva']  = $objCom->treatStr($codCatFiscalAfip) ;
							$arrobj['obs_agente']  = '';
							$arrobj['calle']  = $objCom->treatStr($direccionAfip);
							$arrobj['altura']  = '0';
							$arrobj['provincia']  = $objCom->treatStr($codProvinciaAfip);
							$arrobj['localidad']  = $objCom->treatStr($localidadAfip);
							$arrobj['localidad_tieneid'] = "N";
							$arrobj['localidadtxt']  = $objCom->treatStr($localidadAfip);
							$arrobj['cp']  = $objCom->treatStr($codPostalAfip);
							$arrobj['email']  = $objCom->treatStr($email);
							$arrobj['piso']  = '';
							$arrobj['departamento']  = '';
							$arrobj['EXENTOPERCEPCION']  = '';
							$arrobj['NROCERTIFICADOEXENCION']  = '';
							$arrobj['TASAEXENCION']  = '';
							$arrobj['FECHADESDEEXENTO']  = '';
							$arrobj['FECHAHASTAEXENTO']  = '';
							
							//if ($codCatFiscalAfip == "07"){
								if ( ($razonSocialAfip == "") && (isset($request->apellido)) ){
									$arrobj['apellido'] = $objCom->treatStr($request->apellido);
								}
								if ( ($telefono == "") && (isset($request->telefono)) ){
									$arrobj['telefono'] = $objCom->treatStr($request->telefono);
								}
								if ( ($direccionAfip == "") && (isset($request->calle)) ){
									$arrobj['calle'] = $objCom->treatStr($request->calle);
								}
								if ( ($codProvinciaAfip == "") && (isset($request->provincia)) ){
									$arrobj['provincia'] = $objCom->treatStr($request->provincia);
								}
								if ( ($localidadAfip == "") && (isset($request->localidad)) ){
									$arrobj['localidad'] = $objCom->treatStr($request->localidad);
									//SI LLEGO A ESTA INSTANCIA EL REQUEST LOCALIDAD ES NUMERICO, JUSTAMENTE POR QUE $localidadAfip es vacia
									//SIGNIFICA QUE SE LE PONE UN COMBO DE LOCALIDADES AL USUARIO PARA QUE LO LLENE MANUALMENTE.
									if ( (isset($request->localidadtxt)) && ($request->localidadtxt != "") ){
										$arrobj['localidadtxt']  = $request->localidadtxt;
										$arrobj['localidad_tieneid'] = "S";
									}
								}
								if ( ($codPostalAfip == "") && (isset($request->cp)) ){
									$arrobj['cp'] = $objCom->treatStr($request->cp);
								}
							//}END IF CODIGO 07//
							$datosAdicionales->set($request,$arrobj);
							
						} else 	{
									if ($perror == "0"){
										$datoCI = DB::table('CONDICION_IMPOSITIVA')->where('CATEGORIAFISCAL', '=', $objCom->treatStr($codCatFiscalAfip))->get();
										if (isset($datoCI[0]) && isset($datoCI[0]->DESCRIPCION)){
										$codCatFiscalDesc = $objCom->treatStr($datoCI[0]->DESCRIPCION);
										} else {
											$perror = "1";
											$pmsg = "Error no se puede procesar su categoria fiscal (c&oacute;digo -" . $objCom->treatStr($codCatFiscalAfip) . "- inexistente)";
										}
									}
									$datoPrv = DB::table('TMP_PROVINCIA')->where('PRO_CODIGO', '=', $objCom->treatStr($codProvinciaAfip))->get();
									if (isset($datoPrv[0]) && isset($datoPrv[0]->PRO_NOMBRE))
									$provinciaNombre = $datoPrv[0]->PRO_NOMBRE;
									
									echo '{"error":"' . $perror . '","msg":"'.$objCom->treatStr($pmsg) . '","codCatFiscalDesc":"' . $codCatFiscalDesc . '","telefono":"' . $objCom->treatStr($telefono) .  '","tipoDocSAP":"'.$objCom->treatStr($tipoDocSAP) . '","nroDocSAP":"'.$objCom->treatStr($nroDocSAP) . '","razonSocialAfip":"'.$objCom->treatStr($razonSocialAfip) . '","nroDocumentoAfip":"'.$objCom->treatStr($nroDocumentoAfip) . '","tipoDocumentoAfip":"'.$objCom->treatStr($tipoDocumentoAfip) . '","codPostalAfip":"'.$objCom->treatStr($codPostalAfip) . '","direccionAfip":"'.$objCom->treatStr($direccionAfip) . '","provinciaNombre":"' . $objCom->treatStr($provinciaNombre) . '","codProvinciaAfip":"'.$objCom->treatStr($codProvinciaAfip) . '","localidadAfip":"'.$objCom->treatStr($localidadAfip) . '","codCatFiscalAfip":"'.$objCom->treatStr($codCatFiscalAfip) . '","ses":"' . $tieneses . '"}';
								}
						
						
					} else { 
						echo '{"error":"1","msg":"Error, inicie sesi&oacute;n nuevamente en el sistema."}';
					}
				}		
	}
}
