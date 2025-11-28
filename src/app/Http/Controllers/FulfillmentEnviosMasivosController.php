<?php
namespace App\Http\Controllers;

use App\CustomLogger;
use App\TMP_Envio_Fulfillment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\TMP_Envio;
use App\Parametros;
use App\DatosAdicionales;
use App\Domicilios;
use App\Envios;
use App\Http\Controllers\SucursalesController;
use App\Http\Controllers\comunesController;
use App\Http\Controllers\DomicilioRemitenteController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\datosAdicController;
use App\Http\Controllers\PedidosController;
use Log;

/*
* @fechadesde 				2018-05-23
* @version 1.0.3
* @modifications
* GCar - 1.0.2 - 2018-05-23 - Se controla caracteres especiales con tieneCaracEspeciales()
* SPantaleo - 1.0.3 - 2019-03-27 - Se agrega validación para tipo de sucursal "locker"
*
*/

class FulfillmentEnviosMasivosController extends Controller
{
	public function __construct(){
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
		$userController = new \App\Http\Controllers\UserController();

		if($userController->loginCheck() == false){
			return redirect('/logout');
		}

		$request = new \Illuminate\Http\Request;

		if ($this->noDisponePickup($request)) {
			return redirect('/message-home');
		}

		$datosAdicionales = new datosAdicController(Auth::user()->id);

		if(!$datosAdicionales->tieneDatos()){
			return redirect('home');
		} else 	{
			$this->resetPedidosPending();

			return view('masivaenvios', [
				'tipoProductosSucursal' => $this->getTipoProductoSucursal() ,
				'origen_provincia' => '',
				'origen_sucu' => '',
				'provincias' => $this->getProvincias(),
				'aclaracion_sobre_carga' => $this->getAclaraciones(),
				'ERROR' => '-1',
				'MSG'=>''
			]);
		}
	}

	public function cargaEnvioMasivoFulfillment() {
		$userController = new \App\Http\Controllers\UserController();

		if($userController->loginCheck() == false)
			return redirect('/logout');

		$request = new \Illuminate\Http\Request;

		if ($this->noDisponePickup($request))
			return redirect('/message-home');

		$datosAdicionales = new datosAdicController(Auth::user()->id);

		// take user sucursal cab
		$sucursal_usuario = "";

		$datAdd = $datosAdicionales->traerDatos();

		if (!is_null($datAdd[0]->origen_sucursal))
			$sucursal_usuario = $datAdd[0]->origen_sucursal;

		//-- new params from envios individuales
		$objCom = new comunesController();
		$usuario = $objCom->devolverPadreWS();
		$res_usr = $usuario;
		$usuarioPadreDomicilioPickup = $res_usr;
		//si no está en domicilio
		$domic_remitente = new DomicilioRemitenteController();

		if (isset(json_decode($domic_remitente->traerDomicilio($request))->msg->RAZONSOCIAL))
			$razonSocial = json_decode($domic_remitente->traerDomicilio($request))->msg->RAZONSOCIAL;
		else
			$razonSocial = $usuarioPadreDomicilioPickup->extradata->razonSocial;

		$chatbot = ParametroController::getParametro('CHATBOT_VISIBLE');

		$objCom = new comunesController();
		$usuarioPadre = $objCom->devolverDomicilioPadre(); //aca esta llamando a novedadesPickup

		$_tienePickUp = "0";
		$domicilio = Domicilios::where('USU_ID', Auth::user()->id)->where('TIPO_DOMICILIO', 2)->orderBy('created_at', 'DESC')->limit(1)->get();

		if (isset($domicilio[0]) && isset($domicilio[0]->ACTIVO)) {
			$url = WSController::getWS('novedadesPickup');
			$ws = new WSController();
			$result = $ws->clientMetod($url, array('nroCliente' => $usuarioPadre["nrocliente"]), 'POST');
			$resultArray = json_decode($result);

			if (($domicilio[0]->ACTIVO == '1' || $domicilio[0]->ACTIVO == 1) && $resultArray->cod != 1 && $resultArray->entity->estadoPickup == 'ACE')
				$_tienePickUp = true;
			else
				$_tienePickUp = false;

		} else
			$resultArray = null;

		//si es hijo consulto si el padre tiene pickup activo
		if ($usuarioPadre['attributes']['extradata']->esPadre == false) { //es hijo
			//verificamos el pickup del padre
			$padre_id = $objCom->getPadreId();
			$domicilio_pickup_padre = Domicilios::where('USU_ID', $padre_id)
				->where('TIPO_DOMICILIO', 2)
				->orderBy('created_at', 'DESC')
				->limit(1)
				->get();

			if ($domicilio_pickup_padre->isNotEmpty() && $domicilio_pickup_padre[0]['ACTIVO'] == 1)
				$_tienePickUp = true;
		}

		if (isset($domicilio_pickup_padre))
			$tempDomicilioPickUp = $domicilio_pickup_padre;

		//-- set de provincias mas su codigo
		$sucursalesController = new SucursalesController;
		$dataSetProvincias = $sucursalesController->provincias();
		//-- direccion completa  -----------------------------------------------//
		$dirCompletaGrupo = array();
		$cpGrupo = array();
		$dirCompleta = '';
		$pickupPadre = '';

		if (count($domicilio) > 0 /*&& $_tienePickUp*/) {
			foreach ($domicilio as $d) {
				if ($d->TIPO_DOMICILIO == '2' && $d->ACTIVO == 1) {
					$pickupPadre = 'no';
					$_tienePickUp = 1;
					$dirCompleta = $d->CALLE . ' ' . $d->ALTURA . ' ' .  self::acortadorCaba($d->LOCALIDAD) . ' ' . self::metodoAuxiliarParaCodigoProvincia($dataSetProvincias, $d->PROVINCIA); //--> falta agregar provincia, ya que solo trae el codigo
					break;
				}
			}
			foreach ($domicilio as $d) {
				if ($d->TIPO_DOMICILIO == '2' && $d->ACTIVO == 1) {
					$dirCompletaGrupo[] = $d->CALLE . ' ' . $d->ALTURA . ' ' .  self::acortadorCaba($d->LOCALIDAD) . ' ' . self::metodoAuxiliarParaCodigoProvincia($dataSetProvincias, $d->PROVINCIA); //--> falta agregar provincia, ya que solo trae el codigo
					$cpGrupo[] = $d->CP;
				}
			}
		} elseif (isset($tempDomicilioPickUp) && count(($tempDomicilioPickUp)) > 0) {
			foreach ($tempDomicilioPickUp as $d) {
				if ($d->TIPO_DOMICILIO == '2' && $d->ACTIVO == 1) {
					$pickupPadre = 'si';
					$dirCompleta = $d->CALLE . ' ' . $d->ALTURA . ' ' .  self::acortadorCaba($d->LOCALIDAD) . ' ' . self::metodoAuxiliarParaCodigoProvincia($dataSetProvincias, $d->PROVINCIA); //--> falta agregar provincia, ya que solo trae el codigo
					break;
				}
			}
			foreach ($tempDomicilioPickUp as $d) {
				if ($d->TIPO_DOMICILIO == '2' && $d->ACTIVO == 1) {
					$dirCompletaGrupo[] = $d->CALLE . ' ' . $d->ALTURA . ' ' .  self::acortadorCaba($d->LOCALIDAD) . ' ' . self::metodoAuxiliarParaCodigoProvincia($dataSetProvincias, $d->PROVINCIA); //--> falta agregar provincia, ya que solo trae el codigo
					$cpGrupo[] = $d->CP;
				}
			}
		} else {
			$dirCompletaGrupo[] = '';
			$cpGrupo[] = '';
		}

		if (!isset($dirCompletaGrupo[0])) {
			$dirCompletaGrupo[] = '';
			$cpGrupo[] = '';
		}

		//  dataset para mapa
		$initialMarkers = [
			[
				'position' =>
					[
						'lat' => -34.6158238,
						'lng' => -58.4332985
					],
				'draggable' => true
			]
		];


		$re_padrews = $res_usr;

		$datos = array();
		$datos[0] = $re_padrews->extradata;

		$localidades = SucursalesController::localidades($datos[0]->PROVINCIA);
		$sucursalesImpo = SucursalesController::sucursales($datos[0]->PROVINCIA, 0, 'I');

		if($sucursal_usuario != null && $sucursal_usuario != ""){
			$coleccionSucursales = collect($sucursalesImpo['sucursales']);
			$sucursalEncontrada = $coleccionSucursales->first(function ($sucursal) use ($sucursal_usuario) {
				return $sucursal['codigoSucursal'] === $sucursal_usuario;
			});

			$sucursal_usuario = $sucursalEncontrada;
		}

		$sucursal_usuario = (array) [
			'codProvincia' => $re_padrews->extradata->prov_adic,
			'codigoSucursal' => $re_padrews->extradata->sucursal,
		];

		$origen_sucursal = ParametroController::getParametro('origen_sucursal_fulfillment');
        $parametro_origen = json_decode($origen_sucursal, true);


		if(!$datosAdicionales->tieneDatos())
			return redirect('home');
		else 	{
			$this->resetPedidosPending();
			return view('fulfillment.carga_masiva.masiva_fulfillment', [
				'tipoProductosSucursal' => $this->getTipoProductoSucursal() ,
				'origen_provincia' => '',
				'origen_sucu' => '',
				'provincias' => $this->getProvincias(),
				'aclaracion_sobre_carga' => $this->getAclaraciones(),
				'ERROR' => '-1',
				// 'MSG'=>'',
				'origen_nombre' => $razonSocial,
				'provincias' => $dataSetProvincias,
				//'_tienePickUp' => $_tienePickUp,
				'dirCompleta' => $dirCompleta,
				'dirCompletaGrupo' => $dirCompletaGrupo,
				'cpGrupo' => $cpGrupo,
				'initialMarkers' => $initialMarkers,
				'chatbot' => $chatbot,
				'pickupPadre' => $pickupPadre,
				'sucursal_usuario' => $sucursal_usuario,
				'parametro_origen' => $parametro_origen,
			]);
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


		$objCom = new comunesController();
		$usuarioPadreDomicilioPickup = $objCom->devolverDomicilioPadre();

		$domic_remitente = new DomicilioRemitenteController();

		if (isset(json_decode($domic_remitente->traerDomicilio($request))->msg->RAZONSOCIAL)){
			$razonSocial = 	json_decode($domic_remitente->traerDomicilio($request))->msg->RAZONSOCIAL;
		}
		else {
			$razonSocial = $usuarioPadreDomicilioPickup->extradata->razonSocial;
		}


		/**
		 * establecemos si tiene domicilio de pickup activo (en el caso de FF sería Colecta calculo)
		 * lo vamos a usar mas adelante para saber si corresponde agregar UP como tipoProducto
		 *
		*/
		$objCom = new comunesController();
		$usuarioPadre = $objCom->devolverDomicilioPadre(); //aca esta llamando a novedadesPickup

		if ($usuarioPadre != null) {
			$usuario_id = $usuarioPadre->id;
		}else{
			$usuario_id =  Auth::user()->id;
		}

		$domicilio = Domicilios::where( 'USU_ID', $usuario_id )
			->where( 'TIPO_DOMICILIO', 2 )
			->where( 'ACTIVO', 1 )
			->orderBy( 'created_at', 'DESC' )
			->first();

		$url = WSController::getWS('novedadesPickup');
		$ws = new WSController();
		$result = $ws->clientMetod( $url, array(
			'nroCliente' => $usuarioPadre["nrocliente"]), 'POST' );
		$resultArray = json_decode($result);

		if($domicilio && $resultArray->cod != 1 && $resultArray->entity->estadoPickup == 'ACE'){
			$_tienePickUp = true;
		}
		else{
			$_tienePickUp = false;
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
						//DOMICILIOS///////////////////////////////////////////////////////////////////////
						///////////////////////////////////////////////////////////////////////////////////
						$domicilioTipo1 = Domicilios::where( 'USU_ID', Auth::user()->id )
							->where( 'TIPO_DOMICILIO', 1 )
							->where( 'ACTIVO', 1 )
							->first();

						$domicilioPickup = Domicilios::where( 'USU_ID', $usuario_id )
							->where( 'TIPO_DOMICILIO', 2 )
							->where( 'ACTIVO', 1 )
							->first();

						$datosAdicionales = DatosAdicionales::where( 'USU_ID', $usuario_id)
							->first();


						// if($domicilioTipo1 ){
						// 	$_origen_cp = $domicilioTipo1->CP;
						// 	$_origen_provincia = $domicilioTipo1->PROVINCIA;
						// 	$_origen_sucursal = '';

						// } else{
						// 	$_origen_cp = $datosAdicionales->CP;
						// 	$_origen_provincia = $datosAdicionales->PROVINCIA;
						// 	$_origen_sucursal = '';
						// }



						///////////////////////////////////////////////////////////////////////////////////
						//CONTROL DE PESO//////////////////////////////////////////////////////////////////
						///////////////////////////////////////////////////////////////////////////////////

						$objCom = new comunesController();
						$res_usr = $objCom->devolverPadre();
						$nroCliente = $res_usr->extradata->nroCliente;
						$toleranciaPesoGramos = array();
						// Obtengo URL
						$url = WSController::getWS('consultaTipoProductoCliente');
						$datosWS = [
							"nroClienteSap"=>(string)$nroCliente,
							"codigoOrigen" => 0,
							"codigoDestino" => 0,
						];

						$ws = new WSController();
						$resultWS = $ws->clientMetodPost($url, $datosWS);
						$resTipoProd = json_decode($resultWS);

						//dd($resTipoProd);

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
									//dd($tfila);

									if (mb_detect_encoding($tfila, 'UTF-8', true) === false){
										$esUTF8 = false;
										$esUTF8_fila = $fila; // kb-60
										//en realidad convierte la fila y se podria usar y seguir el proceso pero a nivel base de datos los caracteres no quedan del todo bien.
										//dd($tfila);
										//$tfila = mb_convert_encoding($tfila, 'UTF-8', 'pass');
										$tfila = mb_convert_encoding($tfila, 'UTF-8');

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
												if ( $fpeso > 0 /*&& isset($toleranciaPesoGramos[$tipoProducto . "_" . $tipoEntrega])*/ ) {
													//$tole = $toleranciaPesoGramos[$tipoProducto . "_" . $tipoEntrega];
													//$valorTolerancia = (float) $tole; //tole es ignorado

													$valorPermitido = (float)ParametroController::getParametro('MAXIMO_PERMITIDO_PESO_ENVIO');

													if ($fpeso > $valorPermitido){
														$msgError = "Para el tipo de producto " . $tipoProducto . " el peso debe ser menor o igual a " . $valorPermitido . " Kg, ";
														$tieneError = 1;
													}
												}
												//EN CASO DE QUE NO ESTE DEFINIDO EL PESO, EL SP RETORNA EL ERROR RESPECTIVO

											}

											$insert[] = [
												'TIPO_PRODUCTO' => strtoupper($tipoProducto),
												'LARGO' => $objCom->treatStr($vfila[1]),
												'ANCHO' => $objCom->treatStr($vfila[2]),
												'ESPESOR' => $objCom->treatStr($vfila[3]),
												'PESO' => $peso,
												'VALOR_DECLARADO' => $objCom->treatStr($vfila[5]),
												'PROVINCIA_DESTINO' => $objCom->treatStr($vfila[6]),
												'SUCU_DESTINO' => $sucuDestino,
												'LOCALIDAD_DESTINO' => $objCom->treatStr($vfila[8]),
												'DOMICILIO_DESTINO' => $objCom->treatStr($vfila[9]),
												'ALTURA_DESTINO' => $objCom->treatStr(
													$vfila[10] == '' ? 'SN' : $vfila[10]
												),
												'PISO_DESTINO' => $objCom->treatStr($vfila[11]),
												'DEPTO_DESTINO' => $objCom->treatStr($vfila[12]),
												'CP_DESTINO' => $objCom->treatStr($vfila[13]),
												'DESTINO_NOMBRE' => $objCom->treatStr($vfila[14]),
												'EMAIL_DESTINO' => $objCom->treatStr($vfila[15]),
												'COD_AREA_DESTINO' => $objCom->treatStr($vfila[16]),
												'TELEFONO_DESTINO' => $objCom->treatStr($vfila[17]),
												'COD_AREA_CEL_DESTINO' => $objCom->treatStr($vfila[18]),
												'CELULAR_DESTINO' => $objCom->treatStr($vfila[19]),
												'NUMERO_ORDEN' => $objCom->treatStr($vfila[20]),
												//'PROVINCIA_ORIGEN' => $_origen_provincia,
												'PROVINCIA_ORIGEN' => $_tienePickUp ? $domicilio->PROVINCIA : $objCom->treatStr($request->origen_provincia),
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
								return view('masivaenvios', [
									'tipoProductosSucursal' => $this->getTipoProductoSucursal() ,
									'origen_provincia'=>$request->origen_provincia,
									'origen_sucu'=>$request->origen_sucu,
									'provincias'=>$this->getProvincias(),
									'aclaracion_sobre_carga'=>$this->getAclaraciones(),
									'ERROR'=>'1',
									'MSG'=>'El archivo contiene caracteres inv&aacute;lidos. (Fila '.$esUTF8_fila.')'
									// 'MSG'=>'Controle la codificaci&oacute;n del archivo y vuelva a intentarlo. (Fila '.$esUTF8_fila.')'
								]); // kb-60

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
										$cadsql = "exec dbo.WEB_TMP_ENVIOS_MASIVOS_VALIDA '" . $eltoken . "', " . $usu_id . ", '" . $productos . "UP' ";
										//echo $cadsql; die();
										$datos = DB::select($cadsql);
										// dd($cadsql);

										$cad_error = "<span class='spErrorTitle' >El archivo contiene errores, a continuaci&oacute;n se visualiza el detalle:</span>";


										/*
                    aca tengo un vector con todas las filas del archivo
                    tengo que recorrerlas una a una y ver si tiene tipoProducto UP
                    y si ese registro en realidad no califica como UP es un error de carga.
                    */

										/*
                      si el producto es UP lo que viene en el archivo
                      tiene pickup y eligió domicilio (sucursal destino esta vacia)
                      codigoOrigen es el codigoPickup del usuario
                      codigodestino viene en el archivo codpostal_destino
                    */


										//dd($_tienePickUp);

										// Lo tiro una vez para saber si el cliente tiene habilitado UP

										$prod_up_cliente = false;
										$objCom = new comunesController();
										$res_usr = $objCom->devolverPadre();
										$nroCliente = $res_usr->extradata->nroCliente;
										$toleranciaPesoGramos = array();
										// Obtengo URL
										$url = WSController::getWS('consultaTipoProductoCliente');
										$datosWS = [
											"nroClienteSap" => (string)$nroCliente,
											"codigoOrigen" => 0,
											"codigoDestino" => 0,
										];
										$ws = new WSController();
										$resultWS = $ws->clientMetodPost($url, $datosWS);
										$resTipoProd = json_decode($resultWS);



										//dd($resTipoProd->entity->clienteResp);
										for ($i=0; $i < count($resTipoProd->entity->clienteResp); $i++) {
											if($resTipoProd->entity->clienteResp[$i]->codigoProducto == '99' || $resTipoProd->entity->clienteResp[$i]->codigoProducto == 'UP'){
												$prod_up_cliente = true;
											}
										}




										//dd($resTipoProd->entity->clienteResp, $prod_up_cliente);



										/* solo para ver si tiene una fila con tipo_producto up*/
										$hay_un_error_up = false;
										$vec_errores_up = array();
										$vec_errores_por_zona_up = array();
										$up_habilitado = ParametroController::getParametro('TIPO_PROD_UP');
										foreach ($insert as $ins) {
											if(($ins['TIPO_PRODUCTO'] == 'UP' && $up_habilitado == 'NO') || ($ins['TIPO_PRODUCTO'] == 'UP' && $prod_up_cliente == false)){
												$hay_un_error_up = true;
												array_push($vec_errores_up, $ins['FILA']);
											}

											if($ins['TIPO_PRODUCTO'] == 'UP' && $_tienePickUp == false){
												$hay_un_error_up = true;
												array_push($vec_errores_up, $ins['FILA']);
											}
										}

										//dd($vec_errores_up);
										/* solo para ver si tiene una fila con tipo_producto up*/


										$con_up = false; //eso seria un error de carga
										$tipo_prod_up_habilitado = ParametroController::getParametro('TIPO_PROD_UP') == 'SI';

										foreach ($insert as $ins) {


											if($tipo_prod_up_habilitado == 'SI' && $ins['TIPO_PRODUCTO'] == 'UP' && $_tienePickUp && $ins['SUCU_DESTINO'] == ''){

												// dd(
												// 	'holis',
												// $tipo_prod_up_habilitado,
												// $ins['TIPO_PRODUCTO'],
												// $_tienePickUp,
												// $ins['SUCU_DESTINO']
												// );

												$objCom = new comunesController();
												$res_usr = $objCom->devolverPadre();
												$nroCliente = $res_usr->extradata->nroCliente;
												$toleranciaPesoGramos = array();
												// Obtengo URL
												$url = WSController::getWS('consultaTipoProductoCliente');
												$datosWS = [
													"nroClienteSap" => (string)$nroCliente,
													"codigoOrigen" => $domicilio->CP,
													"codigoDestino" => $ins['CP_DESTINO'],
												];
												$ws = new WSController();
												$resultWS = $ws->clientMetodPost($url, $datosWS);
												$resTipoProd = json_decode($resultWS);

												//dd($resTipoProd);

												$paqar_no_disponible_por_zona = false;

												foreach ($resTipoProd->entity->clienteResp as $tipo_prod) {
													if($tipo_prod->codigoProducto == '99' && $paqar_no_disponible_por_zona == false){
														$paqar_no_disponible_por_zona = true;
														$hay_un_error_up = true;
														array_push($vec_errores_por_zona_up, $ins['FILA']);
													}
												}

												foreach ($resTipoProd->entity->clienteResp as $tipo_prod) {
													if($tipo_prod->codigoProducto == 'UP' && $prod_up_cliente == true && $paqar_no_disponible_por_zona == false){
														$con_up = true;
													}
												}
											}
										}
										if($con_up == false){
											//llamo esta clase para verificar que el cp coincida con la provincia.
											$sucursalesController = new SucursalesController;

											//recorro el insert para saber la fila donde se encuentra UP
											foreach ($insert as $fila) {
												if ($fila['TIPO_PRODUCTO']=="UP"){
													$pro =$fila["PROVINCIA_DESTINO"];
													$pcp =$fila["CP_DESTINO"];
													$result = $sucursalesController->validaCPByProv($pro,$pcp);
													// dd($result);
													if($result["cod"]==1){//si el cp no coincide con la provincia
														$cad_error .= '<li class="liError" >' . iconv("ISO-8859-1", "UTF-8", 'Error Producto UP: '.$result['msg'].'').' <span class="spFilaError" >(Fila ' . $fila['FILA'] . '  )' . '</span></li>';
													}
													else if($fila['SUCU_DESTINO']!=""){
														$cad_error .= '<li class="liError" >' . iconv("ISO-8859-1", "UTF-8", 'Error Producto UP: La sucursal de destino debe estar vacia para realizar envios pickup').' <span class="spFilaError" >(Fila ' . $fila['FILA'] . '  )' . '</span></li>';
													}
												}
											}

										}
										$fila="";

										// dd($insert);
										if ($datos[0]->ERROR == "1" || $hay_un_error_up){

											if($datos[0]->ERROR == "1"){
												for ($i=0;$i<COUNT($datos);$i++){
													$cad_error .= '<li class="liError" >' . iconv("ISO-8859-1", "UTF-8", $datos[$i]->MSG) . ' <span class="spFilaError" >(Fila ' . $datos[$i]->FILA . '  )' . '</span></li>';
												}
											}

											if($hay_un_error_up){
												for ($i=0; $i < count($vec_errores_up); $i++) {
													$cad_error .= '<li class="liError" >UP No Habilitado <span class="spFilaError" >(Fila ' . ($vec_errores_up[$i] - 1) . '  )' . '</span></li>';
												}

												//dd($vec_errores_por_zona_up);

												for ($i=0; $i < count($vec_errores_por_zona_up); $i++) {
													$cad_error .= '<li class="liError" >UP Error por zona <span class="spFilaError" >(Fila ' . ($vec_errores_por_zona_up[$i] - 1) . '  )' . '</span></li>';
												}
											}

											$cad_error .= '</ul>';

											$this->resetPedidosPending();
											return view('masivaenvios', ['tipoProductosSucursal' => $this->getTipoProductoSucursal() ,'origen_provincia'=>$request->origen_provincia,'origen_sucu'=>$request->origen_sucu,'provincias'=>$this->getProvincias(),'aclaracion_sobre_carga'=>$this->getAclaraciones(),'ERROR'=>'1','MSG'=>$cad_error]);
										} else 	{

											$usuario = $objCom->devolverPadreWS();
											$filtro  = " @origen_apellido_nombre = '" . $razonSocial . "', ";
											$filtro .= " @origen_localidad       = '" . $usuario->extradata->localidad_codigo . "', ";
											$filtro .= " @origen_direccion       = '" . $usuario->extradata->calle . "', ";
											$filtro .= " @origen_calle           = '" . $usuario->extradata->calle . "', ";
											//$filtro .= " @origen_altura          = '" . $usuario->extradata->numero . "', "; //SAP NO GUARDA ALTURA, GUARDA CALLE + ALTURA + PISO + DEPTO
											$filtro .= " @origen_altura          = '0', ";
											$filtro .= " @origen_piso            = '" . $usuario->extradata->piso . "', ";
											$filtro .= " @origen_departamento    = '" . $usuario->extradata->depto . "', ";
											$filtro .= " @origen_telefono        = '" . $usuario->extradata->telefono . "', ";
											$filtro .= " @origen_mail            = '" . $usuario->extradata->email . "', ";

											//  dd($domicilio);
											//$filtro .= " @origen_cp              = '" . $usuario->extradata->codigoPostal . "', ";
											$envio = new EnviosController();
											$cp = $envio::cpOrigen($request->origen_sucu);


											// if($domicilioTipo1 ){
											// 	$_origen_cp = $domicilioTipo1->CP;
											// 	$_origen_provincia = $domicilioTipo1->PROVINCIA;
											// 	$_origen_sucursal = '';

											// } else{
											// 	$_origen_cp = $datosAdicionales->CP;
											// 	$_origen_provincia = $datosAdicionales->PROVINCIA;
											// 	$_origen_sucursal = '';
											// }
											///////////////////////////////////////////////////////////////
											//ARMADO DEL FILTRO
											///////////////////////////////////////////////////////////////
											if($domicilioPickup ){
												$_origen_cp_cotiza = $domicilioPickup->CP;
												$_origen_provincia_cotiza = $domicilioPickup->PROVINCIA;
												$_origen_sucursal_cotiza = null;
											} else {
												$_origen_cp_cotiza = $cp["codigoOrigen"];
												$_origen_provincia_cotiza = $request->origen_provincia;
												$_origen_sucursal_cotiza = $request->origen_sucu;
											}
											// dd($_origen_cp,
											// 	$_origen_cp_cotiza ,
											// 	$_origen_provincia_cotiza,
											// 	$_origen_sucursal_cotiza );

											$filtro.= "@origen_cp = '" .$_origen_cp_cotiza . "',";
											$filtro.= "@origen_cp_cotiza = '" .$_origen_cp_cotiza . "',";
											$filtro.= "@origen_provincia_cotiza = '" .$_origen_provincia_cotiza. "', ";
											$filtro.= "@origen_sucursal_cotiza = '" .$_origen_sucursal_cotiza. "'";
											///////////////////////////////////////////////////////////////


											$qisql = "exec dbo.WEB_TMP_ENVIOS_MASIVOS_INSERTA @pUSU_ID =" . $usu_id . ", @ptoken ='" . $eltoken . "', " . $filtro;

											$datosInsert = DB::select($qisql);

											if ($datosInsert[0]->ERROR == "1"){
												$this->resetPedidosPending();
												return view('masivaenvios', ['tipoProductosSucursal' => $this->getTipoProductoSucursal() ,'origen_provincia'=>$request->origen_provincia,'origen_sucu'=>$request->origen_sucu,'provincias'=>$this->getProvincias(),'aclaracion_sobre_carga'=>$this->getAclaraciones(),'ERROR'=>'0','MSG'=>htmlentities($datosInsert[0]->MSG)]);
											} else 	{
												//$objCom->auditar($request,$usu_id, "created","WCPExcelController\\importExcel",'{"path":"'. $request->import_file . '"}');
												return redirect('importExport')->with('warning', 'La importación se realizó con éxito.' );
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

	//--  metodos auxiliares  -----------------------------------------------------------------------//
	function acortadorCaba($n)
	{
		$t = ", ";
		if ($n == 'CIUDAD AUTONOMA BUENOS AIRES') {
			$n = explode(" ", $n);
			foreach ($n as $k) {
				$t .= $k[0];
			}
			return $t .= ", ";
		}
		return ", " . $n . ", ";
	}

	public static function metodoAuxiliarParaCodigoProvincia($dataSet, $codigo)
	{
		for ($i = 0; $i < count($dataSet); $i++) {
			if ($dataSet[$i]['codigo'] == $codigo) {
				return $dataSet[$i]['nombre'];
			}
		}
		return '0';
	}
	//-----------------------------------------------------------------------------------------------//

	public function validaExcelFile(Request $request)
	{
		$res = new \stdClass();
		$res->mensaje = "NO_OK";
		$res->errors = "";
		$res->cantEnvios = 0;
		$res->aclaracion_sobre_carga = $this->getAclaraciones();

		$userController = new \App\Http\Controllers\UserController();
		if ($userController->loginCheck() == false) {
			return redirect('/logout');
		}

		$objCom = new comunesController();
		$usuarioPadre = $objCom->devolverPadre();
		$usuario_id = $usuarioPadre ? $usuarioPadre->id : Auth::user()->id;
		$res_usr = $objCom->devolverPadre();

		$datosAdicionales = new datosAdicController(Auth::user()->id);
		if (!$datosAdicionales->tieneDatos()) {
			return redirect('/message-home');
		}

		if (!$request->hasFile('import_file')) {
			$res->errors = 'Por favor controle el archivo, y vuelva a subirlo para procesarlo.';
			return json_encode($res);
		}

		$eltoken = $request->_token;
		$usu_id = Auth::id();
		$path = $request->file('import_file')->getRealPath();
		$nombrearchivo = $request->file('import_file')->getClientOriginalName();
		$mimetipo = $request->file('import_file')->getMimeType();

		$extension = strtoupper(substr($nombrearchivo, -4));
		$allowedMime = strtoupper($mimetipo);

		if (
			$extension !== ".CSV" ||
			!in_array($allowedMime, [
				"TEXT/PLAIN", "TEXT/CSV", "APPLICATION/OCTET-STREAM",
				"APPLICATION/CSV", "APPLICATION/VND.MS-EXCEL"
			])
		) {
			$res->errors = 'El archivo debe ser de tipo texto y tener la extensión .csv para poder continuar.';
			return json_encode($res);
		}

		// Obtener productos habilitados + stock
		list($productosDisponibles, $codproductos) = $this->obtenerProductosYStockParaCliente($res_usr);
		if ($productosDisponibles === null) {
			$res->errors = 'No se pudo comprobar los productos disponibles del cliente, intentelo nuevamente.';
			return json_encode($res);
		}

		// Parsear CSV y validar filas
		$parseResult = $this->parsearYValidarCsvFulfillment($path, $request, $objCom, $productosDisponibles);

		if ($parseResult['fatal_error']) {
			$res->errors = $parseResult['error_msg'];
			return json_encode($res);
		}

		$insert = $parseResult['insert'];
		$cEnvios = $parseResult['cEnvios'];
		$erroresFilas = $parseResult['row_errors'];
		$totalLines = $parseResult['total_lines'];

		Log::info("Resultado parsearYValidarCsvFulfillment", [
			'cant_envios_validos' => $cEnvios,
			'errores_filas' => count($erroresFilas),
		]);

		// Validar cantidad máxima
		$datos = Parametros::where('ID', '=', 'WEB_IMPORT_ENVIO_MASIVO_MAX_ROWS')->get();
		$cant_max_permitido = (int)$datos[0]->VALOR;
		if ($cEnvios > $cant_max_permitido) {
			$res->errors = 'Excede la cantidad máxima de envíos permitidos por archivo.';
			return json_encode($res);
		}

		Log::info("validaExcelFile: {$cEnvios} envíos agrupados a partir de {$totalLines} filas.");

		// Si no hay filas válidas
		if (empty($insert)) {
			$cad_error = "<span class='spErrorTitle'>Importación fallida: el archivo contiene errores.</span>";
			if (!empty($erroresFilas)) {
				$cad_error .= "<ul>";
				foreach ($erroresFilas as $e) {
					$cad_error .= "<li class='liError'>$e</li>";
				}
				$cad_error .= "</ul>";
			}
			$res->errors = $cad_error;
			return json_encode($res);
		}

		// Armar listado de errores (si los hay)
		$cad_error = "";
		if (!empty($erroresFilas)) {
			$cad_error = "<span class='spErrorTitle'>Algunos envíos contenían errores y fueron omitidos:</span><ul>";
			foreach ($erroresFilas as $e) {
				$cad_error .= "<li class='liError'>$e</li>";
			}
			$cad_error .= "</ul>";
		}

		// Insertar filas válidas
		try {
			TMP_Envio_Fulfillment::where('USU_ID', $usu_id)->delete();
			TMP_Envio_Fulfillment::insert($insert);

			// Agregar tipos de producto válidos
			$tiposValidos = ['CP', 'EP', 'ND'];
			$codproductos .= implode('|', $tiposValidos) . '|';

			// Ejecutar SP de validación
			$sql = "EXEC dbo.WEB_TMP_ENVIOS_MASIVOS_FULFILLMENT_VALIDA ?, ?, ?";
			$datos = DB::select($sql, [$eltoken, $usu_id, $codproductos]);
			Log::info("Resultado SP WEB_TMP_ENVIOS_MASIVOS_FULFILLMENT_VALIDA:", (array)$datos);

			if (!empty($datos)) {
				$primer = $datos[0];

				if (
					(isset($primer->RESULTADO) && strtoupper($primer->RESULTADO) != 'OK') ||
					(isset($primer->ERROR) && $primer->ERROR != 0)
				) {
					$cad_sp = "<span class='spErrorTitle'>Error durante la validación en base de datos:</span><ul>";

					foreach ($datos as $row) {
						$msg = '';
						if (!empty($row->DESCRIPCION_ERROR)) $msg = $row->DESCRIPCION_ERROR;
						elseif (!empty($row->MSG)) $msg = $row->MSG;
						elseif (!empty($row->RESULTADO) && strtoupper($row->RESULTADO) != 'OK')
							$msg = "Resultado devuelto: " . $row->RESULTADO;

						if ($msg) $cad_sp .= "<li class='liError'>$msg</li>";
					}

					$cad_sp .= "</ul>";
					Log::warning("Error devuelto por SP_WEB_TMP_ENVIOS_MASIVOS_FULFILLMENT_VALIDA", (array)$datos);

					$this->resetPedidosPending();
					$res->mensaje = "NO_OK";
					$res->errors = $cad_sp;
					return json_encode($res);
				}
			}

		} catch (\Exception $e) {
			Log::error("Error al ejecutar SP_WEB_TMP_ENVIOS_MASIVOS_FULFILLMENT_VALIDA: " . $e->getMessage());
			CustomLogger::logError(888, 'Error al ejecutar SP_WEB_TMP_ENVIOS_MASIVOS_FULFILLMENT_VALIDA: ' . $e->getMessage());
			$res->mensaje = "NO_OK";
			$res->errors = 'Error interno al procesar la importación.';
			return json_encode($res);
		}

		// Si llegó hasta acá, todo salió bien
		$res->mensaje = "OK";
		$res->msg = 'La importación se realizó con éxito.';
		$res->cantEnvios = $cEnvios;
		$res->errors = $cad_error;

		Log::info("Archivo CSV validado correctamente con {$cEnvios} envíos válidos.");
		return json_encode($res);
	}



	/**
	 * Obtiene productos habilitados y stock para el cliente.
	 */
	private function obtenerProductosYStockParaCliente($res_usr)
	{
		$productos = [];
		$codproductos = "";
		$nroCliente = $res_usr->extradata->nroCliente ?? null;

		try {
			$query = "EXEC SP_WEB_SKU_AMC @accion = 'CONSULTA', @cliente = ?";
			$productosHabilitados = DB::select($query, [$nroCliente]);

			$consultastock = new FulfillmentController();

			$materialesSAP = $consultastock->cMaterial('C', $nroCliente);
			Log::info($materialesSAP);

			$mapaStock = [];
			foreach ($materialesSAP as $mat) {
				$sku = strtoupper(trim($mat['sku']));
				$mapaStock[$sku] = (float)($mat['disponible'] ?? 0);
			}

			foreach ($productosHabilitados as $prod) {
				$sku = strtoupper(trim($prod->sku));
				$productos[$sku] = [
					'descripcion' => $prod->descripcion_material ?? '',
					'peso_neto'   => (float)($prod->peso_neto ?? 0),
					'ancho'       => (float)($prod->ancho ?? 0),
					'alto'        => (float)($prod->alto ?? 0),
					'largo'       => (float)($prod->largo ?? 0),
					'volumen'     => (float)($prod->volumen ?? 0),
					'precio'      => (float)($prod->precio ?? 0),
					'stock'       => $mapaStock[$sku] ?? 0,
				];
				if (strpos($codproductos, $sku . '|') === false) {
					$codproductos .= $sku . '|';
				}
			}

		} catch (\Exception $e) {
			Log::error("Error en obtenerProductosYStockParaCliente ($nroCliente): " . $e->getMessage());
		}

		return [$productos, $codproductos];
	}



	/**
	 * Parsea y valida CSV para Fulfillment.
	 * Devuelve array con:
	 *  - 'insert' => array filas limpias para TMP
	 *  - 'cEnvios' => int
	 *  - 'row_errors' => array de mensajes por fila
	 *  - 'fatal_error' => bool
	 *  - 'error_msg' => string (si fatal_error)
	 *  - 'total_lines' => int
	 */
	private function parsearYValidarCsvFulfillment($path, $request, $objCom, $productosDisponibles)
	{
		//Log::info("=== INICIO parsearYValidarCsvFulfillment ===");

		$result = [
			'insert' => [],
			'cEnvios' => 0,
			'row_errors' => [],
			'fatal_error' => false,
			'error_msg' => '',
			'total_lines' => 0
		];

		$myfile = fopen($path, "r");
		if (!$myfile) {
			$result['fatal_error'] = true;
			$result['error_msg'] = 'No se pudo leer el archivo.';
			return $result;
		}

		$fila = 1;
		$cEnvios = 0;
		$envios = [];
		
		//Log::info("productosDisponibles keys:", array_keys($productosDisponibles));

		$productosDisponiblesMap = [];
		foreach ($productosDisponibles as $sku => $p) {
			$skuUpper = strtoupper(trim($sku));
			$productosDisponiblesMap[$skuUpper] = $p;
		}


		while (!feof($myfile)) {
			$tfila = fgets($myfile);
			if ($fila == 1) { $fila++; continue; } // header
			if (!isset($tfila) || trim($tfila) === '') { $fila++; continue; }

			if (mb_detect_encoding($tfila, 'UTF-8', true) === false) {
				$result['fatal_error'] = true;
				$result['error_msg'] = 'El archivo contiene caracteres inválidos. (Fila ' . $fila . ')';
				fclose($myfile);
				return $result;
			}

			$vfila = explode(";", trim($tfila));
			if (count($vfila) != 16) {
				$result['fatal_error'] = true;
				$result['error_msg'] = "Fila $fila: cantidad incorrecta de columnas (" . count($vfila) . ").";
				fclose($myfile);
				return $result;
			}

			for ($i = 0; $i < 16; $i++) $vfila[$i] = trim($vfila[$i]);

			// Mapear columnas
			$numero_orden      = $objCom->treatStr($vfila[0]);
			$tipoProducto      = $objCom->treatStr($vfila[1]);
			$sku               = strtoupper($objCom->treatStr($vfila[2]));
			$cantidad          = $objCom->treatStr($vfila[3]);
			$provincia_destino = $objCom->treatStr($vfila[4]);
			$sucursal_destino  = $objCom->treatStr($vfila[5]);
			$localidad_destino = $objCom->treatStr($vfila[6]);
			$calle_destino     = $objCom->treatStr($vfila[7]);
			$altura_destino    = $objCom->treatStr($vfila[8]);
			$piso              = $objCom->treatStr($vfila[9]);
			$departamento      = $objCom->treatStr($vfila[10]);
			$cp_destino        = $objCom->treatStr($vfila[11]);
			$destino_nombre    = $objCom->treatStr($vfila[12]);
			$destino_email     = $objCom->treatStr($vfila[13]);
			$cod_area_cel      = $objCom->treatStr($vfila[14]);
			$celular           = $objCom->treatStr($vfila[15]);

			if ($numero_orden == '') {
				$result['row_errors'][] = "Fila $fila: número de orden vacío.";
				$fila++;
				continue;
			}

			$rowErr = [];

			// Validaciones básicas
			if ($tipoProducto == '' || !in_array(strtoupper($tipoProducto), ['ND', 'EP', 'CP'])) {
				$rowErr[] = "Fila $fila: tipo de producto inválido ($tipoProducto).";
			}
			if ($sku == '') $rowErr[] = "Fila $fila: SKU vacío.";
			if (!is_numeric($cantidad) || (int)$cantidad <= 0) $rowErr[] = "Fila $fila: cantidad inválida ($cantidad).";
			else $cantidad = (int)$cantidad;
			if ($destino_email != '' && !filter_var($destino_email, FILTER_VALIDATE_EMAIL)) $rowErr[] = "Fila $fila: email inválido ($destino_email).";

			// Agrupar por número de orden
			if (!isset($envios[$numero_orden])) {
				$envios[$numero_orden] = [
					'base' => compact(
						'numero_orden',
						'tipoProducto',
						'provincia_destino',
						'sucursal_destino',
						'localidad_destino',
						'calle_destino',
						'altura_destino',
						'piso',
						'departamento',
						'cp_destino',
						'destino_nombre',
						'destino_email',
						'cod_area_cel',
						'celular'
					),
					'productos' => [],
					'errores' => $rowErr,
					'invalidar_envio' => !empty($rowErr)
				];
			} else {
				// Comparar base
				$base = &$envios[$numero_orden]['base'];
				$camposValidar = [
					'tipoProducto'=>'tipo de producto','provincia_destino'=>'provincia destino','sucursal_destino'=>'sucursal destino',
					'localidad_destino'=>'localidad destino','calle_destino'=>'calle destino','altura_destino'=>'altura destino',
					'piso'=>'piso','departamento'=>'departamento','cp_destino'=>'código postal','destino_nombre'=>'nombre destino',
					'destino_email'=>'email destino','cod_area_cel'=>'código área cel','celular'=>'celular'
				];

				foreach ($camposValidar as $campo => $desc) {
					$valorBase = trim(strtoupper((string)($base[$campo] ?? '')));
					$valorNuevo = trim(strtoupper((string)($$campo ?? '')));
					if ($valorBase !== '' && $valorNuevo !== '' && $valorBase !== $valorNuevo) {
						$msg = "Envío con número de orden {$numero_orden}: campo '$desc' difiere entre filas ({$valorBase} ≠ {$valorNuevo}). Este envío fue omitido.";
						$envios[$numero_orden]['errores'][] = $msg;
						$envios[$numero_orden]['invalidar_envio'] = true;
					} elseif ($valorBase === '' && $valorNuevo !== '') {
						$base[$campo] = $$campo;
					}
				}
				if (!empty($rowErr)) {
					$envios[$numero_orden]['errores'] = array_merge($envios[$numero_orden]['errores'], $rowErr);
					if (!empty($rowErr)) $envios[$numero_orden]['invalidar_envio'] = true;
				}
			}

			// Registrar producto
			$envios[$numero_orden]['productos'][] = [
				'sku' => $sku,
				'cantidad' => $cantidad,
				'fila' => $fila
			];

			$fila++;
		}

		fclose($myfile);

		// Validación final y construcción de $result['insert']
		foreach ($envios as $numOrden => $envio) {
			if (!empty($envio['errores']) || $envio['invalidar_envio']) {
				$result['row_errors'] = array_merge($result['row_errors'], $envio['errores']);
				continue;
			}

			$cEnvios++;

			$tipoEntrega = 'domicilio';
			if (!empty($envio['base']['sucursal_destino'])) {
				$tipoEntrega = 'sucursal';
			}

			// Construir filas para insertar
			foreach ($envio['productos'] as $prod) {
				$skuProd = $prod['sku'];
				if (!isset($productosDisponiblesMap[$skuProd])) {
					$result['row_errors'][] = "Fila {$prod['fila']}: SKU '$skuProd' no disponible para el cliente.";
					continue;
				}

				$productoData = $productosDisponiblesMap[$skuProd];

				// Validar stock
				if (($productoData['stock'] ?? 0) < $prod['cantidad']) {
					$result['row_errors'][] = "Fila {$prod['fila']}: el SKU '$skuProd' tiene stock insuficiente. Disponible: {$productoData['stock']}, solicitado: {$prod['cantidad']}.";
					continue;
				}

				$origen_sucursal = ParametroController::getParametro('origen_sucursal_fulfillment');
				$parametro_origen = json_decode($origen_sucursal, true);
				$result['insert'][] = [
					'TIPO_PRODUCTO' => strtoupper($envio['base']['tipoProducto']),
					'SKU' => $skuProd,
					'CANTIDAD' => $prod['cantidad'],
					'ANCHO' => $productoData['ancho'] ?? 0,
					'LARGO' => $productoData['largo'] ?? 0,
					'ESPESOR'  => $productoData['alto'] ?? 0,
					'PESO'  => $productoData['peso_neto'] ?? 0,
					'VALOR_DECLARADO' => $productoData['precio'] ?? 0,
					'PROVINCIA_DESTINO' => $envio['base']['provincia_destino'],
					'SUCU_DESTINO' => $envio['base']['sucursal_destino'],
					'LOCALIDAD_DESTINO' => $envio['base']['localidad_destino'],
					'DOMICILIO_DESTINO' => $envio['base']['calle_destino'],
					'ALTURA_DESTINO' => ($envio['base']['altura_destino'] == '' ? 'SN' : $envio['base']['altura_destino']),
					'PISO_DESTINO' => $envio['base']['piso'],
					'DEPTO_DESTINO' => $envio['base']['departamento'],
					'CP_DESTINO' => $envio['base']['cp_destino'],
					'DESTINO_NOMBRE' => $envio['base']['destino_nombre'],
					'EMAIL_DESTINO' => $envio['base']['destino_email'],
					'COD_AREA_CEL_DESTINO' => $envio['base']['cod_area_cel'],
					'CELULAR_DESTINO' => $envio['base']['celular'],
					'NUMERO_ORDEN' => $envio['base']['numero_orden'],
					'PROVINCIA_ORIGEN' => $parametro_origen['SUC_PROVINCIA'] ?? '',
					'SUCU_ORIGEN' => $parametro_origen['CODIGO_SUCURSAL'] ?? '',
					'TIPO_ENTREGA' => $tipoEntrega,
					'LOGISTICA' => 'drop_off',
					'ERROR' => 0,
					'MSG_ERROR' => '',
					'FILA' => $prod['fila'],
					'USU_ID' => $request->user() ? $request->user()->id : 0,
					'TOKEN' => $objCom->treatStr($request->_token),
				];
			}
		}

		if (!empty($result['row_errors'])) {
			$result['mensaje'] = "NO_OK";
			$result['cantEnvios'] = 0;
			$result['insert'] = [];

			// Construir mensaje de detalle de errores por fila
			$result['errors'] = 
				"<span class='spErrorTitle'>El archivo contiene errores y no se procesó ningún envío.</span>" .
				"<ul>" . implode('', $result['row_errors']) . "</ul>";
		} else {
			$result['cEnvios'] = $cEnvios;
		}

		$result['total_lines'] = $fila - 1;

		// Log::info("parsearYValidarCsvFulfillment -> Envíos válidos: $cEnvios, errores totales: " . count($result['row_errors']));
		// Log::debug("Errores detectados por envío: " . json_encode($result['row_errors'], JSON_UNESCAPED_UNICODE));
		// Log::info($result);
		// Log::info("=== FIN parsearYValidarCsvFulfillment ===");

		return $result;
	}
	
	public function processExcelFile (Request $request){
		$res = new \stdClass();

		try {
		$userController = new \App\Http\Controllers\UserController();
		if($userController->loginCheck() == false)
			return redirect('/logout');

		$eltoken = $request->_token;
		$usu_id = Auth::id();

		$destino_sucursal = ParametroController::getParametro('origen_sucursal_fulfillment');

        $array = json_decode($destino_sucursal, true);

		$objCom = new comunesController();
		$domic_remitente = new DomicilioRemitenteController();
		$usuario = $objCom->devolverPadreWS();

		$logistica = 'drop_off';
		$request->merge([
			'origen_provincia' => $array['SUC_PROVINCIA'],
			'origen_sucu' => $array['CODIGO_SUCURSAL'],
		]);

		$res_usr = $usuario;
		$usuarioPadreDomicilioPickup = $res_usr;
		//si no está en domicilio
		$domic_remitente = new DomicilioRemitenteController();


		$razonSocial = $array['SUC_NOMBRE'];

		$usuario = $objCom->devolverPadreWS();
		$filtro  = " @origen_apellido_nombre = '" . $razonSocial . "', ";
		$filtro .= " @origen_localidad       = '" . $array['SUC_LOCALIDAD'] . "', ";
		$filtro .= " @origen_direccion       = '" . $array['SUC_CALLE'] . "', ";
		$filtro .= " @origen_calle           = '" . $array['SUC_CALLE'] . "', ";
		$filtro .= " @origen_altura          = '0', ";
		$filtro .= " @origen_piso            = '" . $usuario->extradata->piso . "', ";
		$filtro .= " @origen_departamento    = '" . $usuario->extradata->depto . "', ";
		$filtro .= " @origen_telefono        = '" . $usuario->extradata->telefono . "', ";
		$filtro .= " @origen_mail            = '" . $usuario->extradata->email . "', ";

		$envio = new EnviosController();
		$cp = $envio::cpOrigen($array['CODIGO_SUCURSAL']);

		//ARMADO DEL FILTRO
		$_origen_provincia_cotiza = $array['SUC_PROVINCIA'];
		$_origen_sucursal_cotiza = $array['CODIGO_SUCURSAL'];
		$_origen_cp_cotiza = $cp["codigoOrigen"];

		$filtro.= "@origen_cp = '" .$_origen_cp_cotiza . "',";
		$filtro.= "@origen_cp_cotiza = '" .$_origen_cp_cotiza . "',";
		$filtro.= "@origen_provincia_cotiza = '" .$_origen_provincia_cotiza. "', ";
		$filtro.= "@origen_sucursal_cotiza = '" .$_origen_sucursal_cotiza. "'";
		///////////////////////////////////////////////////////////////

		$qisql = "exec dbo.WEB_TMP_ENVIOS_MASIVOS_FULFILLMENT_INSERTA @pUSU_ID =" . $usu_id . ", @ptoken ='" . $eltoken . "', " . $filtro;

		$datosInsert = DB::select($qisql);

		if ($datosInsert[0]->ERROR == "1"){
			$this->resetPedidosPending();

			$res->mensaje = "NO_OK";
			$res->aclaracion_sobre_carga = $this->getAclaraciones();
			$res->errors = htmlentities($datosInsert[0]->MSG);
			return json_encode($res);
		} else {

			$estadoEnvio = EstadosEnviosController::getEstadoEnvioId('loaded');
			$estadoEnvioEnProceso = EstadosEnviosController::getEstadoEnvioId('payment');
			$enviosID = [];

			$enviosCargados = Envios::from(DB::raw('web_envios WITH (NOLOCK)'))
				->whereIn('id_estado', [$estadoEnvio, $estadoEnvioEnProceso])
				->where('id_user', Auth::user()->id)
				->whereIn('tipo_producto', ['ND', 'EP', 'CP'])
				->limit($request->cant_envios)
				//->orderBy('origen_provincia', 'ASC')
				//->orderBy('origen_sucursal', 'DESC')
				->orderBy('id', 'DESC')
				->get();

			if (isset($enviosCargados[0])) {
				foreach ($enviosCargados as $e) {
					$enviosID[] = $e->id;
				}
			}

			//update logistica
			Envios::where( 'id_user', Auth::user()->id )->whereIn('id', $enviosID)->update(['logistica'=> $logistica]);

			$eID = implode(";", $enviosID);

			$res->mensaje = "OK";
			$res->msg = 'Envíos procesados con éxito.' ;
			$res->enviosID = $eID;
			return json_encode($res);
		}
			} catch (\Exception $e) {
			$res->mensaje = "NO_OK";
			$res->errors = $e->getMessage();
			CustomLogger::logError(777, 'error: '. $e->getMessage());
			return json_encode($res);
		}
	}
}
?>
