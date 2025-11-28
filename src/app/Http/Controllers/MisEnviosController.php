<?php
namespace app\Http\Controllers;
use Illuminate\Support\Facades\Cache;

use Carbon\Carbon;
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
use App\Http\Controllers\MercadoPagoController;
use App\Http\Controllers\DomicilioRemitenteController;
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
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use App\User;
use App\Http\Controllers\comunesController;
use App\Http\Controllers\EstadosEnviosController;
use App\Http\Controllers\EstadosPedidosController;
use App\Http\Controllers\ParametroController;
use App\Http\Controllers\SaldoController;
use App\Http\Controllers\CuentaCorrienteController;
use App\Http\Controllers\FulfillmentController;
use App\Models\SucursalTemp;
use App\Mail\PagoRecibidoMail;
use App\Mail\PagoRecibidoOficioMail;
use App\Mail\PagoRecibidoMailTiendaNube;
use App\TipoDePago;
use App\Http\Controllers\WSController;
use App\CustomLogger;
use Illuminate\Pagination\LengthAwarePaginator;

class MisEnviosController extends Controller
{
  public function __construct()
  {
    $this->middleware('auth',['except' =>['llama_reenviar_grilla','reclama_tn']]);
  }

  public static function getEnvios($idEstado = 1)
  {
    if($idEstado != 'ALL' && $idEstado != ''){
      $envios = Envios::where([['id_estado','=',$idEstado],['id_user','=', Auth::user()->id]])
        ->orderBy('created_at', 'asc')->get();
    }else{
      $envios = Envios::where([['id_user','=', Auth::user()->id]])->orderBy('created_at', 'asc')->get();
    }

    $sucursalesController = new SucursalesController();
    $hprv = $sucursalesController->provincias();
    $provincias = array();
    $estados = array();

    if (isset($hprv) && !isset($hprv["cod"])){
      for ($i=0;$i<COUNT($hprv);$i++){
        $provincias[$hprv[$i]["codigo"]] = $hprv[$i]["nombre"];
      }

      $estados_envio = DB::table('estados_envios')
        ->where('habilitado', '=', 1)
        ->get();

      foreach($estados_envio as $estado){
        $estados[$estado->id] = $estado->descripcion;
      }

      foreach($envios as $envio){
        $envio->origen_nombre = $usuarioPadre->extradata->razonSocial;
        $envio->origen_provincia_nombre = (isset($provincias[$envio->origen_provincia]))?$provincias[$envio->origen_provincia]:"";
        //agregado edu
        $envio->origen_provincia_nombre_cotiza = (isset($provincias[$envio->origen_provincia_cotiza]))?$provincias[$envio->origen_provincia_cotiza]:"";
        //---
        $envio->destino_provincia_nombre = (isset($provincias[$envio->destino_provincia]))?$provincias[$envio->destino_provincia]:"";
        $envio->estado_descripcion = $estados[$envio->id_estado];
        $envio->ancho = str_replace('.',',', sprintf("%01.3f", $envio->ancho) );
        $envio->altura =  str_replace('.',',', sprintf("%01.3f", $envio->altura) );
        $envio->largo =  str_replace('.',',', sprintf("%01.3f", $envio->largo) );
        $envio->peso =  str_replace('.',',', sprintf("%01.3f", $envio->peso) );
      }
    }
    else{
      return redirect('/home')
        ->with('warning', 'Se ha producido un error, por favor vuelva a intentar en unos minutos.');
    }
    return $envios;
  }

  public function getTotalEnvios($idEstado = 1)
  {
    if($idEstado != 'ALL' && $idEstado != ''){
      $envios = Envios::where([
        ['id_estado','=',$idEstado],
        ['id_user','=', Auth::user()->id]
      ])
        ->orderBy('created_at', 'asc')->get();

    }
    else {
      $envios = Envios::where([['id_user','=', Auth::user()->id]])->orderBy('created_at', 'asc')->get();
    }

    return COUNT($envios);
  }

  static public function getEnviosPendientes()
  {
    $envios = Envios::where([
      ['id_estado','=',2],
      ['id_user','=', Auth::user()->id]] )
      ->get();

    return $envios;
  }

    public function cargaEnvio(Request $request,$origen_envio = null)
  {
    session_start();
    app('App\Http\Controllers\EnviosController')->llama_reenviar_grilla(Auth::user()->id);
    $domicilio_remitente = array();
    $objCom = new comunesController();
    $usuarioPadre = $objCom->devolverDomicilioPadre(); //aca esta llamando a novedadesPickup
    $usuario = $objCom->devolverPadreWS();
    $_tienePickUp = "0";
    $usuarioId = $objCom->getPadreId();
    $objeto = $objCom->getMainObjetoPadre();


    $domicilio = Domicilios::where( 'USU_ID', Auth::user()->id )
      ->where( 'TIPO_DOMICILIO', 2 )
      ->orderBy( 'created_at', 'DESC' )
      ->limit(1)
      ->get();

    if (isset($domicilio[0]) && isset($domicilio[0]->ACTIVO)){
//      $url = WSController::getWS('novedadesPickup');
//      $ws = new WSController();
//      $result = $ws->clientMetod( $url, array( 'nroCliente' => $usuarioPadre["nrocliente"]), 'POST' );
//      $resultArray = json_decode($result);

      $resultArray = Session::get('resultArray');

      if(( $domicilio[0]->ACTIVO == '1' || $domicilio[0]->ACTIVO == 1 ) && $resultArray->cod != 1 && $resultArray->entity->estadoPickup == 'ACE'){
        $_tienePickUp = true;
      }
      else{
        $_tienePickUp = false;
      }
    }
    else {
        $resultArray = null;
    }

    // Verificamos si el padre tiene pickup

    //si es hijo consulto si el padre tiene pickup activo
    if($usuarioPadre['attributes']['extradata']->esPadre == false) { //es hijo
      //verificamos el pickup del padre
      $padre_id = $objCom->getPadreId();
      $domicilio_pickup_padre = Domicilios::where( 'USU_ID', $padre_id )
        ->where( 'TIPO_DOMICILIO', 2 )
        ->orderBy( 'created_at', 'DESC' )
        ->limit(1)
        ->get();

      if($domicilio_pickup_padre->isNotEmpty() && $domicilio_pickup_padre[0]['ACTIVO'] == 1 ){
        $_tienePickUp = true;
      }

    }

    //aca vemos si existen pedidos por tarjeta que no hayan sido cancelados
    $qsql = "exec dbo.[WEB_PAGOS_CANCELADOS] @pUSU_ID = '".Auth::user()->id."'";
    $result = DB::select($qsql);


    //Valida si el usuario esta logueado
    $userController = new \App\Http\Controllers\UserController();

    if( $userController->loginCheck() == false ){
      return redirect('/logout');
    }

    if ( $this->noDisponePickup($request) ) {
      return redirect('/message-home');
    }  // add line kb-132

    $flagF5 = rand();
    Session::put('flagF5',$flagF5);
    $usu_id = Auth::id();
    $ws = new WSController();
    $res_usr = $usuario;
    $nroCliente = $res_usr->extradata->nroCliente;
    $datosAdicionales = new datosAdicController(Auth::user()->id);
    $datosAdicional=$datosAdicionales->traerDatos();

    if(!is_null($datosAdicional[0]->origen_sucursal)){
      $filtros="";
      $datoAdicionalSuc=substr($datosAdicional[0]->origen_sucursal,0,1);
      $id_usuario = Auth::user()->id;
    }
    else{
      $datoAdicionalSuc="";
    }

    //$usuarioPadreDomicilioPickup = $objCom->devolverDomicilioPadre();
    $usuarioPadreDomicilioPickup = $res_usr;

    //si no está en domicilio
    $domic_remitente = new DomicilioRemitenteController();

    if (isset(json_decode($domic_remitente->traerDomicilio($request))->msg->RAZONSOCIAL)){
      $razonSocial = json_decode($domic_remitente->traerDomicilio($request))->msg->RAZONSOCIAL;
    }
    else {
      $razonSocial = $usuarioPadreDomicilioPickup->extradata->razonSocial;
    }


    $estadoEnvio = EstadosEnviosController::getEstadoEnvioId( 'loaded' );
    $estadoEnvioEnProceso = EstadosEnviosController::getEstadoEnvioId( 'payment' );
    $estadoEnvioMasivo = EstadosEnviosController::getEstadoEnvioId( 'masive' );

    $estadoEnvioError = EstadosEnviosController::getEstadoEnvioId( 'paid_out' );

    $estadoInicial = EstadosPedidosController::getEstadoPedidoId( 'cart' );
    $estadoDescartado = EstadosEnviosController::getEstadoEnvioId( 'discarded' );

    //Si $origen_envio es nulo entonces se llamo desde get a /envio
    if ($origen_envio == null){
      $provincia_origen = "";
      $localidad_origen = "";
      $sucursal_origen = "";
    }
    else {
      //Estos datos se llenan en el caso de que se inserto un envio correctamente y tiene que forzar la provincia, localidad y sucursal de origen para que nunca sean distintas.
      $provincia_origen = $origen_envio["provincia_origen"];
      $localidad_origen = $origen_envio["localidad_origen"];
      $sucursal_origen = $origen_envio["sucursal_origen"];
    }

    if(!$objCom->tieneDatos()){
      return redirect('datosadicreq');
    }

    //Limpio todos los pedidos pendientes
    $pedidosController = new PedidosController();
    $pedidosController->abandonarPedidosPendientes();

    //$envios = $this->getEnvios($estadoEnvio);
    $sucursalesController = new SucursalesController;
    $re_padrews = $res_usr;

    $datos = array();
    $datos[0] = $re_padrews->extradata;

    $localidades = SucursalesController::localidades($datos[0]->PROVINCIA);
    $sucursalesImpo = SucursalesController::sucursales( $datos[0]->PROVINCIA, 0 , 'I');

    // Se produjo un error al obtener sucursales o localidades
    if( ( (isset($localidades["cod"])) && ($localidades["cod"] == 2) ) || ( (isset($sucursalesImpo["cod"])) && ($sucursalesImpo["cod"] == 2) ) ){
      Auth::logout();
      return redirect('/')->with('warning', 'Tu sesiÃ³n termino, volvÃ© a ingresar con tu usuario y contraseÃ±a.');
    }

    if(isset($localidades)){
      foreach($localidades  as $localidad){
        if( isset($localidad["codigo"]) && ($localidad["codigo"] == $datos[0]->LOCALIDAD )){
          $datos[0]->LOCALIDAD_NOMBRE = $localidad["nombre"];
        }
      }
    }

    $limite = ParametroController::getParametro('WEB_LIMITACION_CARGA_ENVIOS');

    $envios = Envios::from(DB::raw('web_envios WITH (NOLOCK)'))
      ->whereIn('id_estado', [$estadoEnvio, $estadoEnvioEnProceso])
      ->where( 'id_user', Auth::user()->id  )
      //->where('tipo_producto','CP')
      ->whereIn('tipo_producto',['CP', 'EP', 'UP','EU', 'ND'])
      ->limit($limite)
      ->orderBy( 'origen_provincia', 'ASC')
      ->orderBy( 'origen_sucursal', 'DESC')
      ->orderBy( 'id', 'DESC')
      ->get();
    //dd($envios);
    $fecha_actual = date("Y-m-d");
    //resto 3 días
    $fecha_actualizada = date("Y-m-d",strtotime($fecha_actual."- 2 days"));

    //aca llamamos al nuevo storE PARA ARMAR LA GRILLA DE envios erroneos
    $qsql = "exec dbo.[WEB_PEDIDOS_PAGADOS] @pUSU_ID = '".Auth::user()->id."'";
    $result = DB::select($qsql);


    $envios_erroneos = $result;

    //Si hay envios y vengo de "ck_envio"
    if(isset($envios[0])){
      if($objCom->getLastURL() == "ck_envio" &&  $request->flush == TRUE){
        //Borro lo que hay en envios
        Envios::where('id_user','=', Auth::user()->id)
          ->whereIn('id_estado', [$estadoEnvio, $estadoEnvioEnProceso])
          ->update(['id_estado'=> $estadoDescartado]);

        return redirect('/envio');
      }
    }

    $enviosProcesados = array();
    $error = '';
    $flag_error = false;
    $lista = array();
    $criterio_sucursal = Session::get('criterio_sucursal');
    $criterio_provincia = Session::get('criterio_provincia');
    Session::forget('criterio_sucursal');
    Session::forget('criterio_provincia');

    //$plantas = SucursalesController::sucursalesplanta();
    
    $provinciasSucursales = [];

    foreach ($envios as $envio) {
      $provincia = $envio['destino_provincia'];
      
      // Verificar si la provincia ya está en el array
      $found = false;
      foreach ($provinciasSucursales as $provinciaSucursal) {
          if ($provinciaSucursal['codigo'] === $provincia) {
              $found = true;
              break;
          }
      }
      
      // Si no se encontró la provincia, agregar una nueva entrada
      if (!$found) {
          $provinciasSucursales[] = [
              'codigo' => $provincia,
              ];
              }
      }
              
    $plantas = SucursalesController::sucursalesPlantaPorProvincia($provinciasSucursales, $nroCliente);
    $cpImpoFixed = "";

    if (isset( $envios[0] ) ){
      foreach ($envios as $envio){
        $destino_localidad = $envio->destino_localidad;
        $tipo = 'D' ;
        $sucursalDestino = "";
        if( isset($envio->destino_sucursal) && (trim($envio->destino_sucursal) != '') ){
          if($envio->tipo_entrega == 'locker'){
            $tipo = 'B';
          }
          if($envio->tipo_entrega == 'sucursal'){
            $tipo = 'S';
          }
          if(isset($plantas[$envio->destino_sucursal . "_E"]->codPlanta)){
            $sucursalDestino = $plantas[$envio->destino_sucursal . "_E"]->codPlanta;
            $destino_localidad = $plantas[$envio->destino_sucursal . "_E"]->codPlanta;
          }
        }

        $cpdestino = ($tipo=="D")?$envio->destino_cp:$cpImpoFixed;
        $valor = str_replace(',','.',$envio->valor );

        if ( (isset($datos[0]->LOCALIDAD)) && (trim($datos[0]->LOCALIDAD) != "") ){
          $remitente_localidad = $datos[0]->LOCALIDAD; //1.1.1
        }
        else {
          $remitente_localidad = $datos[0]->provincia; //1.1.1
        }

        if ( (isset($envio->destino_cod_area_celular)) && (trim($envio->destino_cod_area_celular) != "") ){
          $celular = $envio->destino_cod_area_celular ."". $envio->destino_celular;
        }
        else {
          $celular = $envio->destino_celular;
        }

        $esPudo = false; // kb-156 - add line.
        $sucursalImposicion = '';

        if( isset($plantas[$envio->origen_sucursal  . "_I"]->codPlanta )){
          $sucursalImposicion = $plantas[$envio->origen_sucursal  . "_I"]->codPlanta;
        }
        else { // kb-156 - add else.
          $esPudo = substr($envio->origen_sucursal, 0, 3) == "999";
          if ( $esPudo ){
            $sucursalImposicion = "999";
          }
        }

        $pickupDias = (isset($resultArray->entity) && isset($resultArray->entity->fecha_prox_pickup)) ? $resultArray->entity->fecha_prox_pickup : date('Ymd');

        $envio->pickupDias;

        $_SESSION["pickupDias_session"] = $pickupDias;
        $pickupTurno = '1'; //$envio->pickupTurno;

        $tnOrigen = '';
        $valorPublicado = '';
        $finishing1 = '';
        $finishing2 = '';
        $finishing3 = '';

        // domicilio Pickup
        if(isset($datos[0]->TIPO) && ($datos[0]->TIPO == 2) && $_tienePickUp == true &&  $request->check_pickup == 'si'){
          //$logistica = 'pickup';
          $pickupDias =  $datos[0]->DIA_SEMANA;
          $pickupTurno = $datos[0]->RANGO_HORARIO;

          $tnOrigen = '';
          $valorPublicado = '';
          $finishing1 = '';
          $finishing2 = '';
          $finishing3 = '';
        }

        if ($envio->FullFilment == 1){
          $finishing2 = 'FF';
        }

        if ( $esPudo ) {
          $locker_id = substr($envio->origen_sucursal, 3);
          $data_locker_kb_166 = LockerPudoController::getLockerById($locker_id);
          if ( $data_locker_kb_166->exist ) {
            $finishing3 = $data_locker_kb_166->data_parse->codprov_coma_cp;
          }
        }

        //Origen
        $cod_area_telefono = '';
        if(isset($usuarioPadre->extradata->COD_AREA_TELEFONO)){
          $cod_area_telefono = $usuarioPadre->extradata->COD_AREA_TELEFONO;
        }

        $cod_area_telefonoRemitente = '';
        if(isset($datos[0]->COD_AREA_TELEFONO)){
          $cod_area_telefonoRemitente = $datos[0]->COD_AREA_TELEFONO;
        }

        $celularRemitente = '';
        if(isset($datos[0]->CELULAR)){
          $celularRemitente = $datos[0]->CELULAR;
        }

        $observacionesRemitente = '';
        if(isset($datos[0]->OBSERVACIONES)){
          $observacionesRemitente = $datos[0]->OBSERVACIONES;
        }

        $filtros = "@pUSUARIO = '".Auth::user()->id."'";
        $filtros .= ", @pLOGISTICA = '".($envio->FullFilment !== null ? "colecta" : $envio->logistica)."'";

        $qsql = "exec dbo.[WEB_DOMICILIO_REMITENTE] ".$filtros;
        $result = DB::select($qsql);

        if(!empty($result)) {
          $domicilio_remitente["razonSocial"] = $envio->origen_nombre;
          $domicilio_remitente["calle"] = $result[0]->calle;
          $domicilio_remitente["altura"] = $result[0]->altura;

          //dado que ECOM necesita un valor en este campo
          if($domicilio_remitente["altura"] == '') {
            $domicilio_remitente["altura"] = '-';
          }

          $domicilio_remitente["localidad"] = $result[0]->localidad;
          $sql = "SELECT user_id FROM WEB_users where id = ".Auth::user()->id."";
          $exec = DB::select($sql);

          //Sino tiene usuario padre le inserta el domicio pickup si elije esa opcion o sino lo que llega del envio (del select)
          if ($exec[0]->user_id == null || $exec[0]->user_id == "" ) {
            if($envio->logistica == 'pickup'){
              $domicilio_remitente["codigoProvincia"] = $domicilio[0]->PROVINCIA;
              $domicilio_remitente["cpremitente"] = $domicilio[0]->CP;
            }else{
              $domicilio_remitente["codigoProvincia"] = $envio->origen_provincia;
              $domicilio_remitente["cpremitente"] = $envio->origen_cp_cotiza;
            }
          } else { //Si tiene usuario padre le inserta el domicilio de este
            /*$domicilio_remitente["codigoProvincia"] = $domicilio_pickup_padre[0]->PROVINCIA;
            $domicilio_remitente["cpremitente"] =  $domicilio_pickup_padre[0]->CP;*/
            // agrego opcion de colecta
            if (!isset($domicilio_pickup_padre[0]->PROVINCIA) || $domicilio_pickup_padre[0]->CP) {
              $tipoDomicilio = $envio->FullFilment !== null ? 3 : 2;
              $qsqlD = "exec dbo.[WEB_DOMICILIO_REMITENTE] 
                  @pUSUARIO = '" . Auth::user()->id . "',
                  @pLOGISTICA = '" . ($envio->FullFilment !== null ? 'colecta' : 'pickup') . "',
                  @pTIPO_DOMICILIO = " . $tipoDomicilio;
              
              $domicilio_pickup_padre = DB::select($qsqlD);       
              $domicilio_remitente["codigoProvincia"] = $domicilio_pickup_padre[0]->Provincia;
              $domicilio_remitente["cpremitente"] =  $domicilio_pickup_padre[0]->cp;
          } else {
              $domicilio_remitente["codigoProvincia"] = $domicilio_pickup_padre[0]->PROVINCIA;
              $domicilio_remitente["cpremitente"] =  $domicilio_pickup_padre[0]->CP;
            }
          }

          $domicilio_remitente["piso"] = $result[0]->piso;
          $domicilio_remitente["codDeAreaTelefonico"] = $result[0]->cod_Area_Telefono;
          $domicilio_remitente["telefono"] = $result[0]->telefono;
          $domicilio_remitente["celular"] = $result[0]->celular;
          $domicilio_remitente["mail"] =$result[0]->email;
          $domicilio_remitente["observacionesDelDomicilio"] = $result[0]->observaciones;
          $domicilio_remitente["departamento"] = $result[0]->departamento;
          $domicilio_remitente["domicilio"] = '';
        }

        $lista['listaEnvios'][] = array(
          'idWeb' => $envio->id,
          'tipoDeEvento' => 1,
          'idCliente' => $nroCliente, //18087,
          'idDeVendedor' => $nroCliente,
          'tipoDeEntrega' => $tipo,
          'fechaDeVenta' => date('Y-m-d'),
          'tipoProducto' => $envio->tipo_producto,
          'peso' => (int)$envio->peso,
          'cliGrupo' => $envio->cli_grupo,
          'idPedidoPaqueteCliente' => $envio->idPedidoPaqueteCliente,
          'orderNumber' => $envio->orderNumber,
          'alturaPaquete' => (int)$envio->altura,
          'anchoPaquete' => (int)$envio->ancho,
          'largoPaquete' => (int)$envio->largo,
          'valorDeclarado' => (float)$valor,
          'codigoDeMaterialSAP' => null,
          'categoriaDeProducto' => 1,
          'sucursalDestino'    => $sucursalDestino,
          //Cambios Pickup
          'logistica' 		=> $envio->logistica,
          'pickupDias'		=> $pickupDias,
          'pickupTurno'		=> $pickupTurno,
          'tnOrigen'			=> $tnOrigen,
          'valorPublicado'	=> $valorPublicado,
          'finishing1'		=> $finishing1,
          'finishing2'		=> $finishing2,
          'finishing3'		=> $finishing3,
          'destinatario' => array(
            "razonSocial"=>  $envio->destino_nombre,
            "domicilio"=>null,
            "calle"=> $envio->destino_calle,
            "altura"=>  $envio->destino_altura,
            "localidad"=> $destino_localidad,
            "codigoProvincia"=> $envio->destino_provincia,
            "piso"=>  $envio->destino_piso,
            "departamento"=> $envio->destino_departamento,
            "codDeAreaTelefonico"=> $envio->destino_cod_area,
            "telefono"=> $envio->destino_telefono,
            "celular"=>  $celular,
            "mail"=> $envio->destino_mail,
            "observacionesDelDomicilio"=> $envio->destino_observaciones,
            "cpdestino"=> $envio->destino_cp,
          ),
          'remitente' => $domicilio_remitente,
        );
        if ($provincia_origen == ""){
          $provincia_origen = $envio->origen_provincia;
          $localidad_origen = $envio->origen_localidad;
          $sucursal_origen  = $envio->origen_sucursal;
        }
      }
      $url = WSController::getWS('validoPreimposiciones');
      $result = $ws->clientMetodPost($url, $lista);
      $resultArray = json_decode($result);
      // dd($resultArray);
      if(isset( $resultArray->cod ) && ( $resultArray->cod == 0 ) ){
        $envioMod = array();
        $enviosProcesadosError = array();

        foreach($resultArray->entity->listaEnvios as $preImposicion){
          $envioMod = Envios::find($preImposicion->idWeb);

          if( $preImposicion->estado == 'ERR' ){
            $flag_error = true;
            $enviosProcesadosError[] = $envioMod;
          }
          else{
            // $envioMod->id_estado = $estadoEnvio;
          }

          // Chequeo de stock
          if (trim($preImposicion->comentario) === 'VALIDADO[0.000]') {
              $sku = $envioMod->codigo_de_material_SAP;
              $nroCliente = $res_usr->extradata->nroCliente;

              if ($sku && $this->verificarStock($sku, $nroCliente)) {
                $flag_error = true;
                $envioMod->comentario = 'Sin stock';
            }
          }
          $envioMod->codigo_de_material_SAP = $preImposicion->codigoDeMaterialSAP;

          //Actualizar envio datos de Remitente pueden cambiarlos en cualquier momento
          //$envioMod->origen_provincia 	 	= $datos[0]->PROVINCIA;
          $envioMod->origen_localidad	 		= $domicilio_remitente["localidad"];//= $datos[0]->LOCALIDAD;
          $envioMod->origen_direccion 	 	= '';//$datos[0]->CALLE;
          $envioMod->origen_calle    	 		= $domicilio_remitente["calle"];//= $datos[0]->CALLE;
          $envioMod->origen_altura    	 	= $domicilio_remitente["altura"];//= $alturaRemitente;
          $envioMod->origen_piso      	 	= $domicilio_remitente["piso"];//= $datos[0]->PISO;
          $envioMod->origen_departamento  	= $domicilio_remitente["departamento"];//= $datos[0]->DEPARTAMENTO;
          $envioMod->origen_observaciones 	= $domicilio_remitente["observacionesDelDomicilio"];//= $observacionesRemitente;
          $envioMod->origen_cod_area      	= $domicilio_remitente["codDeAreaTelefonico"];//= $cod_area_telefonoRemitente;
          $envioMod->origen_telefono      	= $domicilio_remitente["telefono"];//= $datos[0]->TELEFONO;
          $envioMod->origen_celular 			= $domicilio_remitente["celular"];//= $celularRemitente;
          $envioMod->origen_mail 		 		= $domicilio_remitente["mail"];//= $datos[0]->EMAIL;
          $envioMod->origen_cp 				= $envioMod->origen_cp_cotiza;
          $posIni = strpos($preImposicion->comentario, '[');
          $posFin = strpos($preImposicion->comentario, ']');

          if($posIni != false && $posFin != false){
            $envioMod->volumetrico = (float)substr($preImposicion->comentario, $posIni + 1, $posFin - 1);
          }

          $envioMod->save();

          $suc_origen = SucursalesController::getProvinciaById( $envioMod->origen_provincia );
          $envioMod->origen_provincia_nombre = $suc_origen["nombre"];
          //AGREGADO EDU
          $suc_origen = SucursalesController::getProvinciaById( $envioMod->origen_provincia_cotiza );
          $envioMod->origen_provincia_nombre_cotiza = $suc_origen["nombre"];
          $suc_destino = SucursalesController::getProvinciaById( $envioMod->destino_provincia );
          $envioMod->destino_provincia_nombre = $suc_destino["nombre"];
          $envioMod->estadoWeb = $preImposicion->estado;
          $envioMod->comentario = $preImposicion->comentario;


          if($posIni != false && $posFin != false){
            $envioMod->comentario = substr($envioMod->comentario, 0, $posIni);
          }

          // Add suc description
          if($envioMod->destino_sucursal) {
            $dbSuc = DB::table('tmp_sucursal')
              ->where('suc_codigo', $envioMod->destino_sucursal)
              ->where('suc_tipo', 'E')
              ->get();
            // dd($dbSuc);
            $envioMod->suc_destino_nombre = isset($dbSuc[0]) ? $dbSuc[0]->SUC_NOMBRE : null;
          }else{
            $envioMod->suc_destino_nombre = null;
          }

          // Add user name
          $dbUser = DB::table('users')
            ->where('id', Auth::user()->id )
            ->get();

          $envioMod->user_name = $dbUser[0]->name;

          $envioMod->tn = $preImposicion->tn;
          $enviosProcesados[] = $envioMod;
        }

        if($flag_error){
          $msg = "WS validoPreimposiciones - Estado: ERROR " ;
          foreach($enviosProcesadosError as $envioProcesadoError){
            $msg .= " Descripcion: " . $envioProcesadoError["comentario"] ;
            $msg .= " Envio id : " . $envioProcesadoError["id"] ;
          }

          $usu_id = Auth::user()->id;
          $objCom->auditar(
            $request,$usu_id,
            "validaPreImposicion",
            "PedidosController\\index",
            '{"user_id":"'.$usu_id.'"," error": "Estado ERROR" ,"msg":"'.$msg.'"}'
          );
        }
      }
      else {
        $error = 'Se produjo un error en la carga, volvÃ© a intentarlo en unos minutos';
        $msg = "WS validoPreimposiciones - Estado: ERROR  \n" ;
        $msgLog = "WS validoPreimposiciones - Estado: ERROR ". $resultArray->msg;
        $msg .=  $resultArray->msg . "\n";
        $subj = "WS validoPreimposiciones";
        $email = ParametroController::getParametro('MAIL_ERROR');
        $email_CC = ParametroController::getParametro('MAIL_ERROR_CC');
        //mando mails
        $user = '';

        if(	Auth::user()->id) {
          $user = Auth::user();
          $usu_id = Auth::user()->id;
        }

        CustomLogger::logError(33, $msgLog);
        //\Mail::to( $email )->cc( $email_CC )->send(new ErrorMail($user, $msg, $subj));
        // $objCom = new comunesController();
        // $objCom->auditar($request,$usu_id, "validaPreImposicion - 02","PedidosController\\index",'{"user_id":"'.$usu_id.'"," error": "Estado ERROR" ,"msg":"'.$msg.'"}');

        Envios::where([['id_user','=', Auth::user()->id]] )->whereIn('id_estado', [$estadoEnvio, $estadoEnvioEnProceso, $estadoEnvioMasivo])->update(['id_estado'=> $estadoDescartado]);

        return redirect('/dashboard')->with('warning', $error );
      }

      if(!$objCom->tieneDatos()){
        return redirect('datosadicreq');
      }

      $enviosTable = new MisEnviosController();
      $sucursalesController = new SucursalesController;

      if(isset($enviosProcesados)){
        foreach($enviosProcesados as $key => $envioProcesado){
          if ( isset($plantas[$envioProcesado->origen_sucursal . "_I"])) {
            $enviosProcesados[$key]->origen_sucursal_desc = $plantas[$envioProcesado->origen_sucursal . "_I"]->descripcion;
          }
          else{
            $enviosProcesados[$key]->origen_sucursal_desc = "";  // kb-156 - add line.
          }
        }
      }

      if(count($enviosProcesados) > 0){
        $enviosProcesadosComunes = [];

        foreach ($enviosProcesados as $envioProcesado) {
          array_push($enviosProcesadosComunes, $envioProcesado);
        }

        $salidaComun = $enviosTable->makeTableEnvios2($enviosProcesadosComunes,"","VALIDA_PREIMPOSICION",$request);

        $cantidad_enviosComunes = COUNT($enviosProcesadosComunes);
      }
      else {
        //EL WS NO DEBERIA TRAER EL entity VACIA PERO EN CASO DE QUE SUCEDA SE EMITE UN MENSAJE
        //$salida = self::makeTableEnvios2($envios,"","CARGAR_ENVIO");
        $salidaComun = 'No se pudieron obtener los envios, intentelo nuevamente.';
        $cantidad_enviosComunes = 0;
      }

      $cantidad_envios_erroneos = count($envios_erroneos);
    }
    else {
      $salidaComun = 'Sin envios cargados';
      // $newPedido = new Pedidos;
      // $newPedido->id_estado_pedido = $estadoInicial;
      // $newPedido->id_user =  Auth::user()->id;
      // $newPedido->save();
      $cantidad_enviosComunes = COUNT($envios);
      $cantidad_envios_erroneos=count($envios_erroneos);
    }

    $toleranciaPesoGramos = array();
    $toleranciaPesoMaximo = array();
    $toleranciaPorcentaje = array();
    $hash_toleranciaPesoGramos = array();

    $cpOrigen  = "";
    $cpDestino = "";
    $cpOriArray = array();
    $cpDestArray = array();


    $maximo_altura = ParametroController::getParametro('MAXIMO_PERMITIDO_ALTURA_ENVIO');
    $maximo_ancho  = ParametroController::getParametro('MAXIMO_PERMITIDO_ANCHO_ENVIO');
    $maximo_largo  = ParametroController::getParametro('MAXIMO_PERMITIDO_LARGO_ENVIO');
    $maximo_laa    = ParametroController::getParametro('MAXIMO_PERMITIDO_LARGO_ANCHO_ALTO');
    $enviosTable = new MisEnviosController();
    $salida_erroneos = $enviosTable->makeTableEnvios2($envios_erroneos,"","ENVIOS_ERRONEOS",$request);
    $chatbot = ParametroController::getParametro('CHATBOT_VISIBLE');

    /* ---- Para prueba de Lockers ---- */
      $provincia_origen 	= $usuario->extradata->prov_adic;
      $localidad_origen 	= $usuario->extradata->localidad;
      $sucursal_origen 	= $usuario->extradata->sucursal;

    $emarsys_info = ParametroController::getParametro('EMARSYS_INFO');

    return view('mcr.mis_envios', [
      'provincias' => $sucursalesController->provincias(),
      'sucursales' => $sucursalesImpo["sucursales"],
      'tablaComun' => $salidaComun,
      'origen_nombre' => $razonSocial,
      'datos_facturacion' => $datos[0],
      'cant_enviosComunes' => $cantidad_enviosComunes,
      'modals' => $this->getModals("0",["size"=>"LARGE"]),
      'criterio_sucursal' => $criterio_sucursal,
      'criterio_provincia' => $criterio_provincia,
      'provincia_origen' => $provincia_origen,
      'localidad_origen' => $localidad_origen,
      'sucursal_origen'  => $sucursal_origen,
      'provincia_adicional' => $datosAdicional[0]->PROVINCIA,
      'sucursal_adicional'  => $datosAdicional[0]->origen_sucursal,
      'pro_suc_adic' => $datoAdicionalSuc,
      'tolerancia' => $toleranciaPesoGramos,
      'toleranciaPesoMaximo' => $toleranciaPesoMaximo,
      'toleranciaPorcentaje' => $toleranciaPorcentaje,
      'carga_limite'=> $limite,
      'maximo_altura' => $maximo_altura,
      'maximo_ancho'  => $maximo_ancho,
      'maximo_largo'  => $maximo_largo,
      'maximo_laa'  => $maximo_laa,
      'flagF5' => $flagF5,
      'tabla_erroneos' => $salida_erroneos,
      'cant_envios_erroneos' => $cantidad_envios_erroneos,
      'newIdPedido' => isset($newPedido) ? $newPedido->id : '',
      '_tienePickUp' => $_tienePickUp,
      'usuario' => $usuario,
      'chatbot' => $chatbot,
      'emarsys_info' => $emarsys_info
    ]);
  }

  public function cargaEnvioPost(Request $request,$origen_envio = null)
  {
    // dd($request->all());
    $domicilio_remitente = array();
    $objCom = new comunesController();
    $usuarioPadre = $objCom->devolverDomicilioPadre(); //aca esta llamando a novedadesPickup
    $usuario = $objCom->devolverPadreWS();

    $_tienePickUp = "0";
    $usuarioId = $objCom->getPadreId();
    $domicilio = Domicilios::where( 'USU_ID', Auth::user()->id )
      ->where( 'TIPO_DOMICILIO', 2 )
      ->orderBy( 'created_at', 'DESC' )
      ->limit(1)
      ->get();
    if (isset($domicilio[0]) && isset($domicilio[0]->ACTIVO)) {
      $url = WSController::getWS('novedadesPickup');
      $ws = new WSController();
      $result = $ws->clientMetod( $url, array( 'nroCliente' => $usuarioPadre["nrocliente"]), 'POST' );
      $resultArray = json_decode($result);


      if(( $domicilio[0]->ACTIVO == '1' || $domicilio[0]->ACTIVO == 1 ) && $resultArray->cod != 1 && $resultArray->entity->estadoPickup == 'ACE'){
        $_tienePickUp = true;
      }
      else{
        $_tienePickUp = false;
      }
    }
    else {
      $resultArray = null;
    }

    //si es hijo consulto si el padre tiene pickup activo
    if($usuarioPadre['attributes']['extradata']->esPadre == false) { //es hijo
      //verificamos el pickup del padre
      $padre_id = $objCom->getPadreId();
      $domicilio_pickup_padre = Domicilios::where( 'USU_ID', $padre_id )
        ->where( 'TIPO_DOMICILIO', 2 )
        ->orderBy( 'created_at', 'DESC' )
        ->limit(1)
        ->get();

      if($domicilio_pickup_padre->isNotEmpty() && $domicilio_pickup_padre[0]['ACTIVO'] == 1 ){
        $_tienePickUp = true;
      }

    }

    //aca vemos si existen pedidos por tarjeta que no hayan sido cancelados
    $qsql = "exec dbo.[WEB_PAGOS_CANCELADOS] @pUSU_ID = '".Auth::user()->id."'";
    $result = DB::select($qsql);

    //Valida si el usuario esta logueado
    $userController = new \App\Http\Controllers\UserController();

    if( $userController->loginCheck() == false ){
      return redirect('/logout');
    }

    if ( $this->noDisponePickup($request) ) {
      return redirect('/mis-envios')->with('warning', 'No posse Pickup, reintentar.');
    }  // add line kb-132

    $usu_id = Auth::id();
    $ws = new WSController();
    $res_usr = $usuario;
    $nroCliente = $res_usr->extradata->nroCliente;
    $datosAdicionales = new datosAdicController(Auth::user()->id);
    $datosAdicional=$datosAdicionales->traerDatos();

    if(!is_null($datosAdicional[0]->origen_sucursal)){
      $filtros="";
      $datoAdicionalSuc=substr($datosAdicional[0]->origen_sucursal,0,1);
      $id_usuario = Auth::user()->id;
    }
    else{
      $datoAdicionalSuc="";
    }

    //$usuarioPadreDomicilioPickup = $objCom->devolverDomicilioPadre();
    $usuarioPadreDomicilioPickup = $res_usr;

    $estadoEnvio = EstadosEnviosController::getEstadoEnvioId( 'loaded' );
    $estadoEnvioEnProceso = EstadosEnviosController::getEstadoEnvioId( 'payment' );
    $estadoEnvioMasivo = EstadosEnviosController::getEstadoEnvioId( 'masive' );

    $estadoEnvioError = EstadosEnviosController::getEstadoEnvioId( 'paid_out' );

    $estadoInicial = EstadosPedidosController::getEstadoPedidoId( 'cart' );
    $estadoDescartado = EstadosEnviosController::getEstadoEnvioId( 'discarded' );

    //Si $origen_envio es nulo entonces se llamo desde get a /envio
    if ($origen_envio == null){
      $provincia_origen = "";
      $sucursal_origen = "";
    }
    else {
      //Estos datos se llenan en el caso de que se inserto un envio correctamente y tiene que forzar la provincia, localidad y sucursal de origen para que nunca sean distintas.
      $provincia_origen = $origen_envio["provincia_origen"];
      $sucursal_origen = $origen_envio["sucursal_origen"];
    }

    if(!$objCom->tieneDatos()){
      return redirect('datosadicreq');
    }

    //Limpio todos los pedidos pendientes
    $pedidosController = new PedidosController();
    $pedidosController->abandonarPedidosPendientes();

    //$envios = $this->getEnvios($estadoEnvio);
    $re_padrews = $res_usr;

    $datos = array();
    $datos[0] = $re_padrews->extradata;

    $localidades = SucursalesController::localidades($datos[0]->PROVINCIA);
    $sucursalesImpo = SucursalesController::sucursales( $datos[0]->PROVINCIA, 0 , 'I');

    // Se produjo un error al obtener sucursales o localidades
    if( ( (isset($localidades["cod"])) && ($localidades["cod"] == 2) ) || ( (isset($sucursalesImpo["cod"])) && ($sucursalesImpo["cod"] == 2) ) ){
      Auth::logout();
      return redirect('/')->with('warning', 'Tu sesiÃ³n termino, volvÃ© a ingresar con tu usuario y contraseÃ±a.');
    }

    if(isset($localidades)){
      foreach($localidades  as $localidad){
        if( isset($localidad["codigo"]) && ($localidad["codigo"] == $datos[0]->LOCALIDAD )){
          $datos[0]->LOCALIDAD_NOMBRE = $localidad["nombre"];
        }
      }
    }

    $limite = ParametroController::getParametro('WEB_LIMITACION_CARGA_ENVIOS');

    $envios = Envios::where('id', $request->id_envio)->get();

    $fecha_actual = date("Y-m-d");
    //resto 3 días
    $fecha_actualizada = date("Y-m-d",strtotime($fecha_actual."- 2 days"));

    //aca llamamos al nuevo storE PARA ARMAR LA GRILLA DE
    $qsql = "exec dbo.[WEB_PEDIDOS_PAGADOS] @pUSU_ID = '".Auth::user()->id."'";
    $result = DB::select($qsql);

    $envios_erroneos = $result;

    //Si hay envios y vengo de "ck_envio"
    if(isset($envios[0])){
      if($objCom->getLastURL() == "ck_envio" &&  $request->flush == TRUE){
        //Borro lo que hay en envios
        Envios::where('id_user','=', Auth::user()->id)
          ->whereIn('id_estado', [$estadoEnvio, $estadoEnvioEnProceso])
          ->update(['id_estado'=> $estadoDescartado]);

        return redirect('/mis-envios')->with('warning', 'Error actualizando envios -- 01.');
      }
    }

    $enviosProcesados = array();
    $error = '';
    $flag_error = false;
    $lista = array();
    $criterio_sucursal = Session::get('criterio_sucursal');
    $criterio_provincia = Session::get('criterio_provincia');
    Session::forget('criterio_sucursal');
    Session::forget('criterio_provincia');
    
    $plantas = SucursalesController::sucursalesplanta();
    $cpImpoFixed = "";
    //dd($plantas);

      ////////////////////
      foreach ($envios as $envio){
        $destino_localidad = $envio->destino_localidad;
        $tipo = 'D' ;
        $sucursalDestino = "";
        if( isset($envio->destino_sucursal) && (trim($envio->destino_sucursal) != '') ){
          if($envio->tipo_entrega == 'locker'){
            $tipo = 'B';
          }
          if($envio->tipo_entrega == 'sucursal'){
            $tipo = 'S';
          }
          if(isset($plantas[$envio->destino_sucursal . "_E"]->codPlanta)){
            $sucursalDestino = $plantas[$envio->destino_sucursal . "_E"]->codPlanta;
            $destino_localidad = $plantas[$envio->destino_sucursal . "_E"]->codPlanta;
          }
        }

        $cpdestino = ($tipo=="D")?$envio->destino_cp:$cpImpoFixed;
        $valor = str_replace(',','.',$envio->valor );

        if ( (isset($datos[0]->LOCALIDAD)) && (trim($datos[0]->LOCALIDAD) != "") ){
          $remitente_localidad = $datos[0]->LOCALIDAD; //1.1.1
        }
        else {
          $remitente_localidad = $datos[0]->provincia; //1.1.1
        }

        if ( (isset($envio->destino_cod_area_celular)) && (trim($envio->destino_cod_area_celular) != "") ){
          $celular = $envio->destino_cod_area_celular ."". $envio->destino_celular;
        }
        else {
          $celular = $envio->destino_celular;
        }

        $esPudo = false; // kb-156 - add line.
        $sucursalImposicion = '';

        if( isset($plantas[$envio->origen_sucursal  . "_I"]->codPlanta )){
          $sucursalImposicion = $plantas[$envio->origen_sucursal  . "_I"]->codPlanta;
        }
        else { // kb-156 - add else.
          $esPudo = substr($envio->origen_sucursal, 0, 3) == "999";
          if ( $esPudo ){
            $sucursalImposicion = "999";
          }
        }

        $pickupDias = $resultArray ? $resultArray->entity->fecha_prox_pickup : date('Ymd'); //

        $envio->pickupDias;

        $_SESSION["pickupDias_session"] = $pickupDias;
        $pickupTurno = '1'; //$envio->pickupTurno;

        $tnOrigen = '';
        $valorPublicado = '';
        $finishing1 = '';
        $finishing2 = '';
        $finishing3 = '';

        // domicilio Pickup
        if(isset($datos[0]->TIPO) && ($datos[0]->TIPO == 2) && $_tienePickUp == true &&  $request->check_pickup == 'si'){
          //$logistica = 'pickup';
          $pickupDias =  $datos[0]->DIA_SEMANA;
          $pickupTurno = $datos[0]->RANGO_HORARIO;

          $tnOrigen = '';
          $valorPublicado = '';
          $finishing1 = '';
          $finishing2 = '';
          $finishing3 = '';
        }

        if ( $esPudo ) {
          $locker_id = substr($envio->origen_sucursal, 3);
          $data_locker_kb_166 = LockerPudoController::getLockerById($locker_id);
          if ( $data_locker_kb_166->exist ) {
            $finishing3 = $data_locker_kb_166->data_parse->codprov_coma_cp;
          }
        }

        //Origen
        $cod_area_telefono = '';
        if(isset($usuarioPadre->extradata->COD_AREA_TELEFONO)){
          $cod_area_telefono = $usuarioPadre->extradata->COD_AREA_TELEFONO;
        }

        $cod_area_telefonoRemitente = '';
        if(isset($datos[0]->COD_AREA_TELEFONO)){
          $cod_area_telefonoRemitente = $datos[0]->COD_AREA_TELEFONO;
        }

        $celularRemitente = '';
        if(isset($datos[0]->CELULAR)){
          $celularRemitente = $datos[0]->CELULAR;
        }

        $observacionesRemitente = '';
        if(isset($datos[0]->OBSERVACIONES)){
          $observacionesRemitente = $datos[0]->OBSERVACIONES;
        }

        //agrego modificación para tener en cuenta domicilio de colecta
        $tipoDomicilio = $envio->FullFilment !== null ? 3 : 2;
        $logistica = $envio->FullFilment !== null ? 'colecta' : $envio->logistica;

        $filtros = "@pUSUARIO = '".Auth::user()->id."'";
        $filtros .= ", @pLOGISTICA = '".$logistica."'";
        $filtros .= ", @pTIPO_DOMICILIO = ".$tipoDomicilio;

        $qsql = "exec dbo.[WEB_DOMICILIO_REMITENTE] " . $filtros;
        $result = DB::select($qsql);


        if(!empty($result)) {
          $domicilio_remitente["razonSocial"] = $envio->origen_nombre;
          $domicilio_remitente["calle"] = $result[0]->calle;
          $domicilio_remitente["altura"] = $result[0]->altura;
          
          //dado que ECOM necesita un valor en este campo
          if($domicilio_remitente["altura"] == '') {
            $domicilio_remitente["altura"] = '-';
          }

          $domicilio_remitente["localidad"] = $result[0]->localidad;
          $sql = "SELECT user_id FROM WEB_users where id = ".Auth::user()->id."";
          $exec = DB::select($sql);

        //Sino tiene usuario padre le inserta el domicio pickup si elije esa opcion o sino lo que llega del envio (del select)
        if ($exec[0]->user_id == null || $exec[0]->user_id == "") {
          if ($envio->logistica == 'pickup') {
            $domicilio_remitente["codigoProvincia"] = $domicilio[0]->PROVINCIA;
            $domicilio_remitente["cpremitente"] = $domicilio[0]->CP;
          } else {
            $domicilio_remitente["codigoProvincia"] = $envio->origen_provincia;
            $domicilio_remitente["cpremitente"] = $envio->origen_cp_cotiza;
          }
        } else { //Si tiene usuario padre le inserta el domicilio de este
          //dd(1);
          /*$domicilio_remitente["codigoProvincia"] = $domicilio_pickup_padre[0]->PROVINCIA;
          $domicilio_remitente["cpremitente"] =  $domicilio_pickup_padre[0]->CP;*/
          // agrego domicilio de colecta
          if (!isset($domicilio_pickup_padre[0]->PROVINCIA) || $domicilio_pickup_padre[0]->CP) {
            $tipoDomicilio = $envio->FullFilment !== null ? 3 : 2;
            $logistica = $envio->FullFilment !== null ? 'colecta' : 'pickup';
            $qsqlD = "exec dbo.[WEB_DOMICILIO_REMITENTE] 
                @pUSUARIO = '" . Auth::user()->id . "',
                @pLOGISTICA = '".$logistica."',
                @pTIPO_DOMICILIO = ".$tipoDomicilio;
            $domicilio_pickup_padre = DB::select($qsqlD);
            $domicilio_remitente["codigoProvincia"] = $domicilio_pickup_padre[0]->Provincia;
            $domicilio_remitente["cpremitente"] =  $domicilio_pickup_padre[0]->cp;
          } else {
            $domicilio_remitente["codigoProvincia"] = $domicilio_pickup_padre[0]->PROVINCIA;
            $domicilio_remitente["cpremitente"] =  $domicilio_pickup_padre[0]->CP;
          }
        }

          $domicilio_remitente["piso"] = $result[0]->piso;
          $domicilio_remitente["codDeAreaTelefonico"] = $result[0]->cod_Area_Telefono;
          $domicilio_remitente["telefono"] = $result[0]->telefono;
          $domicilio_remitente["celular"] = $result[0]->celular;
          $domicilio_remitente["mail"] =$result[0]->email;
          $domicilio_remitente["observacionesDelDomicilio"] = $result[0]->observaciones;
          $domicilio_remitente["departamento"] = $result[0]->departamento;
          $domicilio_remitente["domicilio"] = '';
        }

        $lista['listaEnvios'][] = array(
          'idWeb' => $envio->id,
          'tipoDeEvento' => 1,
          'idCliente' => $nroCliente,
          'idDeVendedor' => $nroCliente,
          'tipoDeEntrega' => $tipo,
          'fechaDeVenta' => date('Y-m-d'),
          'tipoProducto' => $envio->tipo_producto,
          'peso' => (int)$envio->peso,
          'cliGrupo' => $envio->cli_grupo,
          'idPedidoPaqueteCliente' => $envio->idPedidoPaqueteCliente,
          'orderNumber' => $envio->orderNumber,
          'alturaPaquete' => (int)$envio->altura,
          'anchoPaquete' => (int)$envio->ancho,
          'largoPaquete' => (int)$envio->largo,
          'valorDeclarado' => (float)$valor,
          'codigoDeMaterialSAP' => null,
          'categoriaDeProducto' => 1,
          'sucursalDestino'    => $sucursalDestino,
          //Cambios Pickup
          'logistica'     => $envio->logistica,
          'pickupDias'    => $pickupDias,
          'pickupTurno'   => $pickupTurno,
          'tnOrigen'      => $tnOrigen,
          'valorPublicado'  => $valorPublicado,
          'finishing1'    => $finishing1,
          'finishing2'    => $finishing2,
          'finishing3'    => $finishing3,
          'destinatario' => array(
            "razonSocial"=>  $envio->destino_nombre,
            "domicilio"=>null,
            "calle"=> $envio->destino_calle,
            "altura"=>  $envio->destino_altura,
            "localidad"=> $destino_localidad,
            "codigoProvincia"=> $envio->destino_provincia,
            "piso"=>  $envio->destino_piso,
            "departamento"=> $envio->destino_departamento,
            "codDeAreaTelefonico"=> $envio->destino_cod_area,
            "telefono"=> $envio->destino_telefono,
            "celular"=>  $celular,
            "mail"=> $envio->destino_mail,
            "observacionesDelDomicilio"=> $envio->destino_observaciones,
            "cpdestino"=> $envio->destino_cp,
          ),
          'remitente' => $domicilio_remitente,
        );
        if ($provincia_origen == ""){
          $provincia_origen = $envio->origen_provincia;
          $sucursal_origen  = $envio->origen_sucursal;
        }
      }
      
      //////////////

      $url = WSController::getWS('validoPreimposiciones');
      $result = $ws->clientMetodPost($url, $lista);
      $resultArray = json_decode($result);
      // dd($resultArray);

      if(isset( $resultArray->cod ) && ( $resultArray->cod == 0 ) ){
        // Pedido
        $newPedido = new Pedidos;
        $newPedido->id_estado_pedido = $estadoInicial;
        $newPedido->id_user =  Auth::user()->id;
        $newPedido->save();

        // Historial Pedido
        $newPedidoHistorial = new PedidosHistorial;
        $newPedidoHistorial->id_pedido = $newPedido->id;
        $newPedidoHistorial->id_user =  Auth::user()->id;
        $newPedidoHistorial->id_estado_pedido = $estadoInicial;
        $newPedidoHistorial->save();

        $envioMod = array();
        $enviosProcesadosError = array();

        foreach($resultArray->entity->listaEnvios as $preImposicion){
          $envioMod = Envios::find($preImposicion->idWeb);
          // dd($envioMod);
          if( $preImposicion->estado == 'ERR' ){
            $flag_error = true;
            $enviosProcesadosError = $envioMod;
          }

          $envioMod->id_pedido = $newPedido->id;
          if (($envioMod->FullFilment == 0 || $envioMod->FullFilment ==  1) && !is_null($preImposicion->codigoDeMaterialSAP)) {
              $envioMod->codigo_de_material_SAP = $preImposicion->codigoDeMaterialSAP;
          }

          //Actualizar envio datos de Remitente pueden cambiarlos en cualquier momento
          $envioMod->origen_localidad     = $domicilio_remitente["localidad"];
          $envioMod->origen_direccion     = '';
          $envioMod->origen_calle         = $domicilio_remitente["calle"];
          $envioMod->origen_altura        = $domicilio_remitente["altura"];
          $envioMod->origen_piso          = $domicilio_remitente["piso"];
          $envioMod->origen_departamento    = $domicilio_remitente["departamento"];
          $envioMod->origen_observaciones   = $domicilio_remitente["observacionesDelDomicilio"];
          $envioMod->origen_cod_area        = $domicilio_remitente["codDeAreaTelefonico"];
          $envioMod->origen_telefono        = $domicilio_remitente["telefono"];
          $envioMod->origen_celular       = $domicilio_remitente["celular"];
          $envioMod->origen_mail        = $domicilio_remitente["mail"];
          $envioMod->origen_cp        = $envioMod->origen_cp_cotiza;

          $posIni = strpos($preImposicion->comentario, '[');
          $posFin = strpos($preImposicion->comentario, ']');

          if($posIni != false && $posFin != false){
            $envioMod->volumetrico = (float)substr($preImposicion->comentario, $posIni + 1, $posFin - 1);
          }

          $envioMod->save();
        }
      }
      else {
        $error = 'Se produjo un error en la carga, volvé a intentarlo en unos minutos';

        Envios::where([['id_user','=', Auth::user()->id]] )->whereIn('id_estado', [$estadoEnvio, $estadoEnvioEnProceso, $estadoEnvioMasivo])->update(['id_estado'=> $estadoDescartado]);

        return redirect('/mis-envios')->with('warning', 'Error actualizando envios -- 02 '.$error);
      }

      echo '{"success":"OK","msg":"'.  $envioMod->id_pedido. '-'.$envioMod->codigo_de_material_SAP . '  "}';
  }

  public static function cpOrigen($cpOrigen){
    $cp_origen = DB::table("TMP_SUCURSAL")->where([['SUC_CODIGO','=',$cpOrigen]])->get();

    //dd($cp_origen);

    $codigoOrigen = $cp_origen[0]->SUC_CP;

    $res["codigoOrigen"] = $codigoOrigen;


    return $res;
  }

  public static function cpDestino($cpDestino){
    $cp_destino = DB::table("TMP_SUCURSAL")->where([['SUC_CODIGO','=',$cpDestino]])->get();

    $codigoDestino = $cp_destino[0]->SUC_CP;

    $res["codigoDestino"] = $codigoDestino;


    return $res;
  }

  public static function tipoProductos($cpOrigen,$cpDestino){
    $objCom = new comunesController();
    $res_usr = $objCom->devolverPadre();
    $nroCliente = $res_usr->extradata->nroCliente;
    $ws = new WSController();

    if(strlen($cpOrigen)>4){
      $cp_origen  = MisEnviosController::cpOrigen($cpOrigen);
      $cporigen = json_encode($cp_origen);
      $cpori = json_decode($cporigen);
      $codigoOrigen =	$cpori->codigoOrigen;
    }else{
      $codigoOrigen = $cpOrigen;
    }

    if(strlen($cpDestino)>4){
      $cp_destino =  MisEnviosController::cpDestino($cpDestino);
      $cpdestino = json_encode($cp_destino);
      $cpdesti = json_decode($cpdestino);
      $codigoDestino	 =	$cpdesti->codigoDestino;
    }else{
      $codigoDestino = $cpDestino;
    }

    // return (['codigoOrigen'=>$codigoOrigen, 'codigoDestino'=>$codigoDestino]);
    // Obtengo URL

    $url = WSController::getWS('consultaTipoProductoCliente');

    $datosWS = [
      "nroClienteSap" => (string)$nroCliente,
      "codigoOrigen" => $codigoOrigen,
      "codigoDestino" => $codigoDestino
    ];

    ///esta parte es la de los intentos
    for ($i=0; $i < 3; $i++) {
      $resultWS = $ws->clientMetodPost($url, $datosWS);
      $resTipoProd = json_decode($resultWS);
      if($resTipoProd->cod != 0){
        $objCom = new comunesController();
        $usu_id = Auth::user()->id;

        $objCom->auditar(
          null,
          $usu_id,
          "consultaTipoProductoCliente",
          "EnviosController\\tipoProductos",
          '{"user_id":"'.$usu_id.'"," error": "Estado ERROR" ,"msg":"'.$resTipoProd->msg.'"}',
          '{"nroClienteSap":"'.$datosWS['nroClienteSap'].'"," codigoOrigen": "'.$datosWS['codigoOrigen'].'" ,"codigoDestino":"'.$datosWS['codigoDestino'].'"}',
          "ip_address",
          "url",
          "user_agent",
          date('Y-m-d H:i:s'),
          date('Y-m-d H:i:s'),
          -1
        );
        sleep(1);
      }else{
        break;
      }
    }

    $res_productos = array();
    if ( (isset($resTipoProd->entity)) && (isset($resTipoProd->entity->clienteResp)) ){
      $res_productos = $resTipoProd->entity->clienteResp;
    }
    $tproductos = array();
    $existeTipoEntregaLocker = false; // add line kb-93

    for ($i=0;$i<COUNT($res_productos);$i++){
      $objhash = new \stdClass();
      $objhash->codigoProducto = $res_productos[$i]->codigoProducto;
      $objhash->descripcionProd = $res_productos[$i]->descripcionProd;
      $objhash->pesoMax = (float)$res_productos[$i]->pesoMax;
      $objhash->tipoEntrega = $res_productos[$i]->tipoEntrega;
      $objhash->tolerancia = (float)$res_productos[$i]->tolerancia;
      $misenvios = new MisEnviosController();
      $objhash->pesoMaximoPermitido = $misenvios->getCalculoTolerancia($objhash->pesoMax,$objhash->tolerancia);

      if (!isset($hash_toleranciaPesoGramos[$objhash->codigoProducto . "_" . strtoupper($objhash->tipoEntrega)])){

        if ($objhash->codigoProducto != 'UP' && $objhash->codigoProducto != '99'){
          $tproductos[] = $objhash;
        } else {
          if(ParametroController::getParametro('TIPO_PROD_UP') == 'SI'){
            $tproductos[] = $objhash;
          }
        }

        $hash_toleranciaPesoGramos[$objhash->codigoProducto. "_" . strtoupper($objhash->tipoEntrega)] = "X";
      }

      $toleranciaPesoGramos[$objhash->codigoProducto . "_" . strtoupper($objhash->tipoEntrega)] = $objhash->pesoMaximoPermitido;
      $toleranciaPesoMaximo[$objhash->codigoProducto . "_" . strtoupper($objhash->tipoEntrega)] = $objhash->pesoMax;
      $toleranciaPorcentaje[$objhash->codigoProducto . "_" . strtoupper($objhash->tipoEntrega)] = $objhash->tolerancia;

      if ( strtoupper($objhash->tipoEntrega) == "LOCKER" && $existeTipoEntregaLocker == false ) {
        $existeTipoEntregaLocker = true;
      }
    }

    if(empty($tproductos)){
      $objCom = new comunesController();
      $usu_id = Auth::user()->id;
      $objCom->auditar(
        null,
        $usu_id,
        "consultaTipoProductoCliente",
        "EnviosController\\tipoProductos",
        '{"user_id":"'.$usu_id.'"," error": "Estado ERROR" ,"msg":"'.$resTipoProd->msg.'"}',
        '{"nroClienteSap":"'.$datosWS['nroClienteSap'].'"," codigoOrigen": "'.$datosWS['codigoOrigen'].'" ,"codigoDestino":"'.$datosWS['codigoDestino'].'"}',
        "ip_address",
        "url",
        "user_agent",
        date('Y-m-d H:i:s'),
        date('Y-m-d H:i:s'),
        -3
      );
      return  (["nroClienteSap"=>$nroCliente,'codigoOrigen'=>$codigoOrigen, 'codigoDestino'=>$codigoDestino, "tproductos"=>$tproductos,"mensaje"=>"Lo sentimos, en este momento no podemos obtener sus productos. Aguarde un momento por favor.","resultws"=>$resTipoProd->msg]);
    }else{
      return (["nroClienteSap"=>$nroCliente,'codigoOrigen'=>$codigoOrigen, 'codigoDestino'=>$codigoDestino, "tproductos"=>$tproductos, "mensaje"=>"","datosws"=>$resultWS]);
    }
  }

  public static function enviosPendientesMP()
  {
    //verificar si existen envios pendientes en MP
    $filtros = "@pUSUARIO = '".Auth::user()->id."'";

    $qsql = "exec dbo.[WEB_CONSULTA_MERCADOPAGO] ".$filtros;
    $results = DB::select($qsql);

    $mp = new MercadoPagoController();

    //dd($qsql, $results);

    if(!empty($results)){
      foreach ($results as $result) { //puede tener varios pagos sin resolver
        $payment = $mp->getPagosRecibidos($result->external_reference);
        $array_payment = (array)$payment;

        //dd($array_payment);

        if(!empty( $array_payment )){

          /////////////////////////////////////
          // ---------------------------------- lo saco de la lista de sospechosos
          $filtros = "@pEXTERNAL_REFERENCE = '".$result->external_reference."'";
          $filtros .= ", @ppayment_status = '".$array_payment[0]->status."'";

          $qsql = "exec dbo.[WEB_MERCADOPAGO_DELETE] ".$filtros;


          $r = DB::select($qsql);
          /////////////////////////////////////
          //dd($qsql, $r);

          $filtros  =  "@pEXTERNAL_REFERENCE = '".$result->external_reference."'";
          $filtros .= ", @ppreference_id = '".$array_payment[0]->id."'";
          $filtros .= ", @pback_url = ''";
          $filtros .= ", @ppayment_id = '".$array_payment[0]->id."'";
          $filtros .= ", @ppayment_status = '".$array_payment[0]->status."'";
          $filtros .= ", @ppayment_status_detail = '".$array_payment[0]->status_detail."'";
          $filtros .= ", @pmerchant_order_id = '".$array_payment[0]->order_id."'";
          $filtros .= ", @pprocessing_mode = '".$array_payment[0]->processing_mode."'";
          $filtros .= ", @pmerchant_account_id = '".$array_payment[0]->merchant_account_id."'";
          $filtros .= ", @pstatus_mensaje = ''";

          //actualiza el estado de esos external references
          $qsql = "exec dbo.[WEB_ACTUALIZA_MERCADOPAGO] ".$filtros;

          $datas = DB::select($qsql);
          //dd($qsql, $datas);

          if( isset( $datas[0]->tipo ) ){
            $vec_datos = array(
              "nroCliente" => $datas[0]->nroCliente,
              "detalle" => array()
            );

            $detalle = array(
              "importeAModificar" => $datas[0]->importeAModificar,
              "signo" => $datas[0]->signo,
              "codigoTarjeta" => $datas[0]->codigoTarjeta,
              "nroCupon" => $datas[0]->nroCupon,
              "fechaCupon" => $result->fechaCupon
            );

            array_push($vec_datos['detalle'], $detalle);

            $url = WSController::getWS('actualizarSaldo');
            $ws = new WSController();
            $json = $ws->clientMetod($url, $vec_datos, "POST");
            $res = json_decode($json, true);

            //dd($url, $vec_datos, $res);
          }
        }
      }
    }
  }

  public function reenviar(Request $request)
  {
    //dd($request->all());
    //solo debo tomar un id
    $unico_id = strstr($request->ids, ';', true);
    $ids = $unico_id == false ? $request->ids : $unico_id;

    $qsql = "exec dbo.[WEB_PEDIDOS_ACTUALIZAR_SALDO] @pIDPEDIDO = '".$ids."'";
    $lista = DB::select($qsql);

    //dd($qsql, $lista);

    if($lista[0]->actualizar_saldo == '1'){
      $url = WSController::getWS('actualizarSaldo');
      $clienteWS = new WSController();

      $datos = array(
        "nroCliente" => $lista[0]->nrocliente,
        "detalle" => array()
      );

      $detalle = array(
        "importeAModificar" => $lista[0]->montoingresado,
        "signo"=> "+",
        "codigoTarjeta"=> $lista[0]->codigoTarjeta,
        "nroCupon"=> $lista[0]->nroCupon,
        "fechaCupon" => date('Ymd')
      );

      array_push($datos['detalle'], $detalle);

      $json = $clienteWS->clientMetod($url, $datos, "POST");
      $saldo = json_decode($json, true);

      if( $saldo['cod'] != 0 ){ //hubo un error en actualizar saldo
        return redirect()->back()->with([
          'msg', 'Reintente nuevamente' //ver no se muestra
        ]);
      }


      Pedidos::where( 'id_user', Auth::user()->id)
        ->where('id', $ids )
        ->update(['actualizar_saldo'=> null]);

      //dd('break');
    }


    $qsql = "exec dbo.[WEB_ENVIOS_PAGADOS] @pids = '".$ids."'";
    $lista = DB::select($qsql);

    //dd($qsql, $lista, empty($lista));

    if(empty($lista)){
      return response()->json([
        'status' => 'fail'
      ]);
    }

    //dd($ids, $lista);

    //realizar envio
    $ws = new WSController();
    $url = WSController::getWS('confirmarEnvio');

    $lista_envio = array(
      "nroOferta" =>$lista[0]->nroOferta,
      "nroOrdenPedido" => $lista[0]->nroOrdenPedido,
      "nroCliente" => $lista[0]->nroCliente,
      "tipoVenta" => $lista[0]->tipoVenta,
      "obs1" => $lista[0]->Obs1,
      //"monto" =>  0,//$lista[0]->monto,
      "listaImposiciones" => array()
    );

    foreach ($lista as $item) {

      $qsql = "exec dbo.[WEB_SUCURSAL_GET] @pnis = '".$item->sucursalImposicion."'";
      $result = DB::select($qsql);

      //dd($qsql, $result);

      $sucursalImposicion = empty($result) ? '' : $result[0]->SUC_CODIGO_PLANTA;

      //dd( $item );
      array_push(
        $lista_envio["listaImposiciones"],
        [
          "idWeb" => $item->idWeb,
          "tipoDeEvento" => $item->tipoDeEvento,
          "idCliente" => $item->idCliente,
          //"idDeVendedor" => ($item->idDeVendedor == NULL || $item->idDeVendedor == true) ? '' : $item->idDeVendedor,

          "idDeVendedor" => $item->idCliente,

          "tn" => $item->TN,
          "tipoDeEntrega" => strtoupper($item->tipoDeEntrega),
          "fechaDeVenta" => $item->fechaVenta,
          "tipoProducto" => $item->tipoProducto,
          "peso" => $item->peso,
          "cliGrupo" => $item->cliGrupo,

          'idPedidoPaqueteCliente' => $item->idPedidoPaqueteCliente,

          "orderNumber" => $item->orderNumber,
          "alturaPaquete" => $item->alturaPaquete,
          "anchoPaquete" => $item->anchoPaquete,
          "largoPaquete" => $item->largoPaquete,
          "valorDeclarado" => $item->valorDeclarado,
          "codigoDeMaterialSAP" => $item->codigoDeMaterialSAP,
          "categoriaDeProducto" => ($item->categoriaDeProducto == NULL || $item->categoriaDeProducto == true) ? '' : $item->categoriaDeProducto,
          "sucursalDestino" => $item->sucursalDestino,
          "sucursalImposicion" => $sucursalImposicion,
          "nroPosicion" => $item->nroPosicion,
          "logistica" => $item->logistica,
          "pickupDias" => $item->pickupDias,
          "pickupTurno" => $item->pickupTurno,
          "tnOrigen" => ($item->tnOrigen == NULL || $item->tnOrigen == true) ? '' : $item->tnOrigen,
          "valorPublicado" => ($item->valorPublicado == NULL || $item->valorPublicado == true) ? '' : $item->valorPublicado,
          "finishing1" => $item->finishing1,
          "finishing2" => $item->finishing2,
          "finishing3" => $item->finishing3,
          "destinatario" => array(
            "razonSocial" => $item->destinatarioRazonSocial,
            "domicilio" => $item->destinatarioDomicilio,
            "calle" => $item->destinatarioCalle,
            "altura" => $item->destinatarioAltura,
            "localidad" => $item->destinatarioLocalidad,
            "codigoProvincia" => $item->destinatarioprovincia,
            "piso" => $item->destinatarioPiso,
            "departamento" => $item->destinatarioDepartamento,
            "codDeAreaTelefonico" => $item->destinatarioCodDeAreaTelefonico,
            "telefono" => $item->destinatarioTelefono,
            "celular" => $item->destinatarioCelular != NULL ?: '',
            "mail" => $item->destinatarioMail,
            "observacionesDelDomicilio" => $item->destinatarioObservacionesDelDomicilio,
            "cpdestino" => $item->destinatarioCP
            // "cpdestino" => $request->postalDestino
          ),
          "remitente" => array(
            "razonSocial" => $item->remitenteRazonSocial,
            "domicilio" => $item->remitenteDomicilio,
            "calle" => $item->remitenteCalle,
            "altura" => $item->remitenteAltura != '' ?: '0',
            "localidad" => $item->remitenteLocalidad,
            "codigoProvincia" => $item->remitenteProvincia,
            "piso" => $item->remitentePiso,
            "codDeAreaTelefonico" => $item->remitenteCodDeAreaTelefonico,
            "telefono" => $item->remitentTelefono,
            "celular" => $item->remitenteCelular,
            "mail" => $item->remitentMail,
            "observacionesDelDomicilio" => $item->remitenteObservacionesDelDomicilio,
            "departamento" => $item->remitenteDepartamento,
            "cpremitente" => $item->remitenteCP
            // "cpremitente" => $request->postalOrigen
          )
        ]
      );
    }


    //dd(Auth::user());

    $result = $ws->clientMetodPost($url, $lista_envio); //confirmarEnvio
    $resultArray = json_decode($result);

    // dd('confirmarEnvios', Auth::user(), $url, $lista_envio, $resultArray);

    //1-7 hasta aca esta todo ok
    ////////////////////////////////////////

    // dd($resultArray);
    if( isset( $resultArray->cod ) && $resultArray->cod == 0 ) {

      $id_pedido = 0;


      $estadoEnvioPreImpo = EstadosEnviosController::getEstadoEnvioId( 'preimpo' );
      $estadoPedidoFacturado = EstadosPedidosController::getEstadoPedidoId( 'invoiced' );
      $estadoEnvioError = EstadosEnviosController::getEstadoEnvioId( 'error' );

      $email = ParametroController::getParametro('MAIL_ERROR');
      $email_CC = ParametroController::getParametro('MAIL_ERROR_CC');

      foreach($resultArray->entity->listaImposiciones as $imposicion){


        $envioMod = Envios::find($imposicion->idWeb);

        if( $imposicion->estado == 'ERR' || $imposicion->estado == 'Error' ){
          $flag_error = true;
          $envioMod->id_estado = $estadoEnvioError;
          $enviosProcesadosError[] =  'idEnvio: ' . $imposicion->idWeb . ' | ' . $imposicion->estado . ' | ' . $imposicion->comentario . ' - ';
        }
        else{
          $envioMod->id_estado = $estadoEnvioPreImpo;
        }

        $envioMod->tn = $imposicion->tn;
        $envioMod->estado_repositorio = $imposicion->estado;

        $tns[] = $imposicion->tn;

        $envioMod->id_pedido = $lista_envio['nroOrdenPedido'];
        $envioMod->ven_codigo = $lista_envio['nroCliente'];
        $envioMod->save();

        LockerPudoController::isPudoReserve($envioMod); // kb-156 - add
        // Historial Pedido
        $newPedido = new PedidosHistorial;
        $newPedido->id_pedido = $envioMod->id_pedido;
        $newPedido->id_user =  Auth::user()->id;

        if( $imposicion->estado == 'ERR' ){
          $newPedido->id_estado_pedido = $estadoPedidoCancel;
        }
        else {
          $newPedido->id_estado_pedido = $estadoPedidoFacturado;
        }

        $newPedido->id_envio = $imposicion->idWeb;
        $newPedido->save();

        $id_pedido = $envioMod->id_pedido;
        $cli_grupo = $envioMod->cli_grupo;
        $ordernumber= $envioMod->ordernumber;
      }

      // Actualizo estados de Pedidos a pendiente Facturacion	-
      if($id_pedido  != 0 ){
        Pedidos::where( 'id_user', Auth::id() )
          ->where('id', $id_pedido)
          ->update([
            'id_estado_pedido' => $estadoPedidoFacturado,
            'numero_oferta' => $lista_envio['nroOferta'],
            'monto' => $lista[0]->monto,
          ]);
      }

      if(isset($enviosProcesadosError[0])){

        $impl = implode(' ', $enviosProcesadosError);
        $msg = 'Error al generar la preimposicion ' . $impl;
        $subj = " Error al generar la preimposicion ";

        //mando mails
        if(Auth::user() != null){
          CustomLogger::logError(34, $msg);
          //\Mail::to( $email )->cc( $email_CC )->send(new ErrorMail(Auth::user(), $msg, $subj));
        }


        //no se pudo realizar la preimposicion
        $objCom = new comunesController();
        // $objCom->auditar($request,Auth::user()->id, "created" , '"PedidosController\\payment ",{" msg ":"'.$msg.'"}');
      }

      $cc = new comunesController(); // add kb-128
      $cc = $cc->obtenerEmail(); // add kb-128

      /*if($request->tipoPedido!='oficio' && $request->tipoPedido!='telegrama'){
				if(is_null($cli_grupo)){
					$msg1 = 'Para el seguimiento de los pedidos utilice los siguientes tracking number:';
					$msg2 = implode('<br/>',$tns);

					//mando mails
					\Mail::to($cc)->send(new PagoRecibidoMail(Auth::user(), $msg1 , $msg2 , $id_pedido[0],$exist_envio_pudo )); // kb-128, replace Auth::user()->email por $cc // kb-191 - mensaje cuando remitente elije PUDO
				}
				else {
					$msg1 = 'Para el seguimiento de los pedidos utilice los siguientes tracking number:';
					$msg2 = implode('<br/>',$tns);

					//mando mails
					\Mail::to($cc)->send(new PagoRecibidoMailTiendaNube(Auth::user(), $msg1 , $msg2 , $cli_grupo,$ordernumber, $id_pedido[0],$exist_envio_pudo )); // kb-128, replace Auth::user()->email por $cc // kb-191 - mensaje cuando remitente elije PUDO
				}
			}
			else {
				$msg1 = '<b>Estimado usuario,</b> </br></br> Por medio del presente se confirma que el dia <b>'.date( "d/m/Y").'</b> se registró el pago en concepto de Oficio Judicial, en  relación a los siguientes datos por usted ingresados:';
				$msg2 = 'Expediente: '.$envios[0]->destino_nombre;
				$msg3 = 'Año: '.$envios[0]->destino_direccion;
				setlocale(LC_MONETARY, 'es_AR');
				$msg4 = 'Monto Total Abonado: </br> '.money_format('%i', $envios[0]->precioUnitario);
				\Mail::to($cc)->send(new PagoRecibidoOficioMail(Auth::user(), $msg1 , $msg2 , $msg3, $msg4, $id_pedido[0] ));
			}*/

      $envios = Envios::whereIn('id_estado', [$estadoEnvioPreImpo, $estadoEnvioError])->where( 'id_pedido', $id_pedido )->where( 'id_user', Auth::user()->id  )->get();

      if(!isset($envios[0])){

        $msg = 'Error al generar la preimposicion';
        $subj = " Error al generar la preimposicion - Entorno: ".env('APP_ENV');

        //mando mails
        if(Auth::user()){
          CustomLogger::logError(35, $msg);
          //\Mail::to( $email )->cc( $email_CC )->send(new ErrorMail(Auth::user(), $msg, $subj));
        }

        //no se pudo realizar la preimposicion
        // $objCom = new comunesController();
        // $objCom->auditar($request,$usu_id, "payment","PedidosController\\payment",'{"user_id":"'.$usu_id.'"," error": "" ,"msg":"'.$msg.'"}');
      }

      foreach($envios as $envio){
        $suc_origen = SucursalesController::getProvinciaById( $envio->origen_provincia );
        $envio->origen_provincia_nombre = $suc_origen["nombre"];
        //AGREGADO EDU
        $suc_origen = SucursalesController::getProvinciaById( $envio->origen_provincia_cotiza );
        $envio->origen_provincia_nombre_cotiza = $suc_origen["nombre"];
        //---------
        $suc_destino = SucursalesController::getProvinciaById( $envio->destino_provincia );
        $envio->destino_provincia_nombre = $suc_destino["nombre"];

        // if($request->tipoPedido=='oficio'){
        // 	$qsql = "exec dbo.[WEB_CAMARAS] @idCAMARA=".$envio->destino_calle;
        // 	$camara= DB::select($qsql);

        // 	$envio->camara_oficio 				= $camara[0]->TITULO;
        // 	$envio->year_oficio					= $envio->destino_direccion;
        // 	$envio->expe_oficio					= $envio->destino_nombre;
        // }
        // else {
        // 	if($request->tipoPedido=='telegrama'){
        // 		$envio->expe_telegrama = $envio->destino_nombre;
        // 	}
        // }
      }

      // imprimir tabla - kb-156 - add exist_envio_pudo.
      /*switch($request->tipoPedido){
				case 'envio':
					return view('pedido.payment', [
				   		'envios' => $envios ,
				   		'exist_envio_pudo'  => $exist_envio_pudo
					]);
				break;
				case 'oficio':
					return view('pedido.paymentOficio', [
				   	'envios' => $envios
					]);
				break;
				case 'telegrama':
					return view('pedido.paymentTelegrama', [
				   		'envios' => $envios
					]);
				break;
			}*/

    }
    else {
      $msg = 'Error al generar la preimposicion - result vacio ';
      $subj = " Error al generar la preimposicion, cod: lista vacia" ;


      //mando mails
      $email = ParametroController::getParametro('MAIL_RECLAMO');
      $email_CC = ParametroController::getParametro('MAIL_ERROR_CC');
      $user = new \stdClass();

      if (Auth::user()){
        $usu_id = Auth::user()->id;
        $user->mail = Auth::user()->email;
        $user->email = Auth::user()->email;

        CustomLogger::logError(36, $msg);
        //\Mail::to( $email )->cc( $email_CC )->send(new ErrorMail(Auth::user(), $msg, $subj));

        //no se pudo realizar la preimposicion
        $objCom = new comunesController();
        // $objCom->auditar($request,$usu_id, "payment","PedidosController\\payment",'{"user_id":"'.$usu_id.'"," error": "" ,"msg":"'.$msg.'"}');
      }

      return redirect('/envio')->with('warning', 'Se ha producido un error, por favor comuniquese con nosotros.');
    }

    return redirect()->route('envio');
  }

  public function cargaListado()
  {
    $usu_id = Auth::id();

    //Valida si el usuario esta logueado
    $userController = new \App\Http\Controllers\UserController();

    if ( (!isset($usu_id)) || ($userController->loginCheck() == false) ){
      return redirect('logout');
    } else 	{
      $objCom = new comunesController();
      $goback = "dashboard";
      $gobacktxt = "Volver";
      $name = Route::currentRouteName();
      $estados = array();
      $extradata = array("size"=>"SMALL");
      $provincias = array();
      //dd($name);
      if ($name == "CONSULTAS") {
        $template = "envio.formlistado";
        $titulo_menu = "envios_consultas";
        $estados = DB::table('estados_envios')->where(([['habilitado','=',1]]))->whereIn('estado',['loaded' , 'cancel' , 'preimpo', 'archive'])->orderBy('descripcion', 'asc')->get();
        $sucursalesController = new SucursalesController;
        $provincias = $sucursalesController->provincias();
      }
      if ($name == "OPERACIONES") {
        $template = "envio.formoperaciones";
        $titulo_menu = "envios_operaciones";
        $extradata["size"] = "LARGE";

        $sucursalesController = new SucursalesController;
        $provincias = $sucursalesController->provincias();
      }
      if ($name == "CANCELADOS") {
        $template = "envio.formcancelados";
        $titulo_menu = "envios_cancelados";
      }
      if ($name == "COMPROBANTES") {
        $template = "envio.formcomprobantes";
        $titulo_menu = "factura";
      }
      if ($name == "COMPROBANTES_CLIENTES") { // kb-80 add if
        $template = "envio.formcomprobantesclientes";
        $titulo_menu = "factura";
      }
      if ($name == "SEGUIMIENTOS") {
        $template = "envio.formseguimientos";
        $titulo_menu = "envios_seguimientos";
        $extradata["size"] = "LARGE";
        if(!$objCom->tieneDatos()){
          return redirect('datosadicreq');
        }
      }
      if ($name == "ARCHIVADOS") {
        $template = "envio.formarchivados";
        $titulo_menu = "envios_archivados";
      }

      if ($name == "ENVIOSCHILDS") {
        $pedidosController = new PedidosController();
        $pedidosController->abandonarPedidosPendientes();
        $template = "envio.formchilds";
        $titulo_menu = "envios_childs";
        $extradata["size"] = "LARGE";
      }
      if ($name == "ENVARCHIVADOS") {
        $template = "envio.formenvarchivados";
        $titulo_menu = "envios_archivados";
        $sucursalesController = new SucursalesController;
        $provincias = $sucursalesController->provincias();
      }

      //ejecuta el reenviar grilla
      $this->reclama_tn(Auth::user()->id);

      $resmenu = $objCom->getMenu($usu_id,$titulo_menu);
      // dd(
      // 	$template,
      // 	$estados,
      // 	$provincias,
      // 	iconv("UTF-8", "ISO-8859-1",$resmenu["TITULO"]),
      // 	$this->getModals("",$extradata),
      // 	$goback,
      // 	$gobacktxt
      // );



      //id_user, numero_oferta , id_pedido , fechaProximoPickup , montoPickUP , materialSAPPickUp

      //fecha prox pick , monto

      $filtros = "@p_user_id = '".Auth::user()->id."'";
      $qsql = "exec dbo.[WEB_PICKUP_SELECT] ".$filtros;

      $pickups_array = DB::select($qsql);


      $chatbot = ParametroController::getParametro('CHATBOT_VISIBLE');
      $popup_cambio_rotulo_visible = ParametroController::getParametro('POPUP_CAMBIO_ROTULO_VISIBLE');

      $dias_desde_a_mostrar_comprobantes = (int)ParametroController::getParametro('DIAS_DESDE_A_MOSTRAR_COMPROBANTES');
      //dd($dias_desde_a_mostrar_comprobantes);

      return view($template, [
        'estados' => $estados,
        'provincias' => $provincias,
        'titulo' => iconv("UTF-8", "ISO-8859-1",$resmenu["TITULO"]), // add iconv kb-144
        'modals' => $this->getModals("",$extradata),
        'goback' => $goback,
        'gobacktxt' => $gobacktxt,
        'pickups' => $pickups_array,
        'chatbot' => $chatbot,
        'popup_cambio_rotulo_visible' => $popup_cambio_rotulo_visible,
        'dias_desde_a_mostrar_comprobantes' => $dias_desde_a_mostrar_comprobantes
      ]);
    }
  }

  public function makeTableListadoEnvios($template = "", $envios = "", $totalpaginas = "0", $pagina_actual = "0", $sortc = "ID", $sortr = "0")
  {
    return view($template, [
      'envios' => $envios,
      'totalpaginas' => $totalpaginas,
      'pagina_actual' => $pagina_actual,
      'sortc' => $sortc,
      'sortr' => $sortr
    ]);
  }

  public function getListado(Request $request)
  {
    $salida = "";
    $usu_id = Auth::id();

    //Valida si el usuario esta logueado
    $userController = new \App\Http\Controllers\UserController();

    if ( (!isset($usu_id)) || ($userController->loginCheck() == false) ){
      $salida = "<span class='commentMSG' >Error, ingrese nuevamente al sistema.<span>";
    } else 	{
      $name = Route::currentRouteName();

      if ($name == "CONSULTAS"){
        if  ( ( (!isset($request->fdesde)) || ($request->fdesde == "") ) && ( (!isset($request->fhasta)) || ($request->fhasta == "") ) && ( (!isset($request->tn)) || ($request->tn == "") ) && ( (!isset($request->destino_nombre)) || ($request->destino_nombre == "") ) ){
          $salida = "<span class='commentMSG' >Error, debe ingresar al menos un valor de filtros.<span>";
        } else 	{
          $registros_por_pagina = "100";
          if ( (isset($request->paginado)) && ($request->paginado != "") )
            $registros_por_pagina = $request->paginado;
          $pag = (isset($request->pag))?$request->pag:"0";
          $sortc = (isset($request->sortc))?$request->sortc:"ID";
          $sortr = (isset($request->sortr))?$request->sortr:"0";

          $objCom = new comunesController();
          $objSucCon = new SucursalesController();
          $filtro = " @pSALIDA = 'CONSULTAS', @pUSU_ID = " . $usu_id . ",";
          $objSucCon->fillZonasTMP($request, $usu_id); //LLENO LAS TEMPORALES PARA PODER USARLAS
          if (isset($request->fdesde))  $filtro .= " @pFECHA_ALTA_DESDE = '" . $objCom->treatStrDate($request->fdesde, "DD/MM/AAAA","AAAA-MM-DD") . "',";
          if (isset($request->fhasta))  $filtro .= " @pFECHA_ALTA_HASTA = '" . $objCom->treatStrDate($request->fhasta, "DD/MM/AAAA","AAAA-MM-DD") . "',";
          if (isset($request->tn) && $request->tn != NULL) $filtro .= " @pTN = '" . $objCom->treatStr($request->tn) . "',";
          if (isset($request->provincia_orig)) $filtro .= " @pPROVINCIA_ORIG = " . $objCom->treatStr($request->provincia_orig) . ",";
          if (isset($request->provincia_dest)) $filtro .= " @pPROVINCIA_DEST = " . $objCom->treatStr($request->provincia_dest) . ",";
          if (isset($request->sucu_orig)) $filtro .= " @pSUCU_ORIG = " . $objCom->treatStr($request->sucu_orig) . ",";
          if (isset($request->sucu_dest)) $filtro .= " @pSUCU_DEST = " . $objCom->treatStr($request->sucu_dest) . ",";
          if (isset($request->destino_nombre)) $filtro .= " @pDESTINATARIO = '" . $objCom->treatStr($request->destino_nombre) . "',";
          $filtro = substr($filtro,0,(strlen($filtro)-1));
          $sqlfilter = " @pag = " . $pag . ", @sortc = '" . $sortc . "', @sortr = " . $sortr . ", @paginado = " . $registros_por_pagina . "," . $filtro;

          $qsql0 = "exec dbo.[WEB_ENVIOS_LISTADO] @pTIPO = 'COUNT', " . $sqlfilter;
          $restotalpaginas = DB::select($qsql0);
          if ( (isset($restotalpaginas[0]->ERROR)) && ($restotalpaginas[0]->ERROR == "1") ){
            $salida = "<span class='commentMSG' >" . $restotalpaginas[0]->MSG . "<span>";
          } else {
            $totalpaginas = ((int) $restotalpaginas[0]->PAGINAS);
            $qsql = "exec dbo.[WEB_ENVIOS_LISTADO] @pTIPO = 'QUERY', " . $sqlfilter;
            //var_dump($qsql); //die();
            $listados = DB::select($qsql);
            if (isset($listados[0]->ERROR)){
              $salida = "<span class='commentMSG' >" . $listados[0]->MSG;
            } else 	{
              $objRepo = new EnviosRepositorioController();
              //SE EVITA LLAMAR AL WEBSERVICE POR EL COSTO BENEFICIO DE LLAMAR A UN WS PARA OBTENER UNA COLUMNA
              //$listados = $objRepo->setEstadosEnviosRepo($listados);
              $pagina_actual = (int) $pag;
              $salida = $this->makeTableListadoEnvios('envio.tabla_listadoenvios',$listados,$totalpaginas,$pagina_actual,$sortc,$sortr);
            }
          }
        }
      }
      if ($name == "CONSULTASDASHBOARD"){
        $registros_por_pagina = "10000";
        $pCantMaxDashBoard = ParametroController::getParametro('CANTREGENVIOSDASHBOARD');

        if ( (isset($pCantMaxDashBoard)) && ($pCantMaxDashBoard != "") )
          $registros_por_pagina = $pCantMaxDashBoard;
        $pag = (isset($request->pag))?$request->pag:"0";
        $sortc = (isset($request->sortc))?$request->sortc:"ID";
        $sortr = (isset($request->sortr))?$request->sortr:"0";

        $objCom = new comunesController();
        $objSucCon = new SucursalesController();
        $filtro = " @pSALIDA = 'CONSULTASDASHBOARD', @pUSU_ID = " . $usu_id . ",";
        $objSucCon->fillZonasTMP($request, $usu_id); //LLENO LAS TEMPORALES PARA PODER USARLAS
        if (isset($request->fdesde))  $filtro .= " @pFECHA_ALTA_DESDE = '" . $objCom->treatStrDate($request->fdesde, "DD/MM/AAAA","AAAA-MM-DD") . "',";
        if (isset($request->fhasta))  $filtro .= " @pFECHA_ALTA_HASTA = '" . $objCom->treatStrDate($request->fhasta, "DD/MM/AAAA","AAAA-MM-DD") . "',";
        if (isset($request->tn) && $request->tn != NULL) $filtro .= " @pTN = '" . $objCom->treatStr($request->tn) . "',";
        if (isset($request->provincia_orig)) $filtro .= " @pPROVINCIA_ORIG = " . $objCom->treatStr($request->provincia_orig) . ",";
        if (isset($request->provincia_dest)) $filtro .= " @pPROVINCIA_DEST = " . $objCom->treatStr($request->provincia_dest) . ",";
        if (isset($request->sucu_orig)) $filtro .= " @pSUCU_ORIG = " . $objCom->treatStr($request->sucu_orig) . ",";
        if (isset($request->sucu_dest)) $filtro .= " @pSUCU_DEST = " . $objCom->treatStr($request->sucu_dest) . ",";
        if (isset($request->destino_nombre)) $filtro .= " @pDESTINATARIO = '" . $objCom->treatStr($request->destino_nombre) . "',";
        $filtro = substr($filtro,0,(strlen($filtro)-1));
        $sqlfilter = " @pag = " . $pag . ", @sortc = '" . $sortc . "', @sortr = " . $sortr . ", @paginado = " . $registros_por_pagina . "," . $filtro;
        $qsql0 = "exec dbo.[WEB_ENVIOS_LISTADO] @pTIPO = 'COUNT', " . $sqlfilter;
        //print_r($qsql0);
        $restotalpaginas = DB::select($qsql0);
        if ( (isset($restotalpaginas[0]->ERROR)) && ($restotalpaginas[0]->ERROR == "1") ){
          $salida = "<span class='commentMSG' >" . $restotalpaginas[0]->MSG . "<span>";
          $salida = '{"error":"1","msg":"'. $salida . '  "}';
        } else {
          $totalpaginas = ((int) $restotalpaginas[0]->PAGINAS);
          $qsql = "exec dbo.[WEB_ENVIOS_LISTADO] @pTIPO = 'QUERY', " . $sqlfilter;
          //var_dump($qsql); die();


          $listados = DB::select($qsql);
          if (isset($listados[0]->ERROR)){
            $salida = "<span class='commentMSG' >" . $listados[0]->MSG . "</span>";
            $salida = '{"error":"1","msg":"'. $salida . '  "}';
          } else 	{
            $objRepo = new EnviosRepositorioController();
            $listados = $objRepo->setEstadoRepo($listados);
            //var_dump($listados); die();
            //SE EVITA LLAMAR AL WEBSERVICE POR EL COSTO BENEFICIO DE LLAMAR A UN WS PARA OBTENER UNA COLUMNA
            //$listados = $objRepo->setEstadosEnviosRepo($listados,true,true); //Evito los caducados y cancelados
            /*
										$pagina_actual = (int) $pag;
										$salida = $this->makeTableListadoEnvios('envio.tabla_listado_operacionesdashboard',$listados,$totalpaginas,$pagina_actual,$sortc,$sortr);
										*/
            $salida = $this->enviosToJson($listados);
          }
        }
      }
      if ($name == "CONSULTARECLAMOS"){
        $registros_por_pagina = "10000";
        $pag = (isset($request->pag))?$request->pag:"0";
        $sortc = (isset($request->sortc))?$request->sortc:"ID";
        $sortr = (isset($request->sortr))?$request->sortr:"0";

        $objCom = new comunesController();
        $objSucCon = new SucursalesController();
        $filtro = " @pSALIDA = 'OPERACIONES', @pUSU_ID = " . $usu_id . ",";
        $objSucCon->fillZonasTMP($request, $usu_id); //LLENO LAS TEMPORALES PARA PODER USARLAS
        if (isset($request->fdesde))  $filtro .= " @pFECHA_ALTA_DESDE = '" . $objCom->treatStrDate($request->fdesde, "DD/MM/AAAA","AAAA-MM-DD") . "',";
        if (isset($request->fhasta))  $filtro .= " @pFECHA_ALTA_HASTA = '" . $objCom->treatStrDate($request->fhasta, "DD/MM/AAAA","AAAA-MM-DD") . "',";
        if (isset($request->tn) && $request->tn != NULL) $filtro .= " @pTN = '" . $objCom->treatStr($request->tn) . "',";
        if (isset($request->provincia_orig)) $filtro .= " @pPROVINCIA_ORIG = " . $objCom->treatStr($request->provincia_orig) . ",";
        if (isset($request->provincia_dest)) $filtro .= " @pPROVINCIA_DEST = " . $objCom->treatStr($request->provincia_dest) . ",";
        if (isset($request->sucu_orig)) $filtro .= " @pSUCU_ORIG = " . $objCom->treatStr($request->sucu_orig) . ",";
        if (isset($request->sucu_dest)) $filtro .= " @pSUCU_DEST = " . $objCom->treatStr($request->sucu_dest) . ",";
        if (isset($request->destino_nombre)) $filtro .= " @pDESTINATARIO = '" . $objCom->treatStr($request->destino_nombre) . "',";
        $filtro = substr($filtro,0,(strlen($filtro)-1));
        $sqlfilter = " @pag = " . $pag . ", @sortc = '" . $sortc . "', @sortr = " . $sortr . ", @paginado = " . $registros_por_pagina . "," . $filtro;
        $qsql0 = "exec dbo.[WEB_ENVIOS_LISTADO] @pTIPO = 'COUNT', " . $sqlfilter;
        $restotalpaginas = DB::select($qsql0);
        if ( (isset($restotalpaginas[0]->ERROR)) && ($restotalpaginas[0]->ERROR == "1") ){
          $salida = "<span class='commentMSG' >" . $restotalpaginas[0]->MSG . "<span>";
          $salida = '{"error":"1","msg":"'. $salida . '  "}';
        } else {
          $totalpaginas = ((int) $restotalpaginas[0]->PAGINAS);
          $qsql = "exec dbo.[WEB_ENVIOS_LISTADO] @pTIPO = 'QUERY', " . $sqlfilter;
          //var_dump($qsql); //die();
          $listados = DB::select($qsql);
          if (isset($listados[0]->ERROR)){
            $salida = "<span class='commentMSG' >" . $listados[0]->MSG . "</span>";
            $salida = '{"error":"1","msg":"'. $salida . '  "}';
          } else 	{
            $objRepo = new EnviosRepositorioController();
            $listados = $objRepo->setEstadoRepo($listados);
            $salida = $this->enviosToJson($listados);
          }
        }
      }
      if ($name == "OPERACIONES"){

        $registros_por_pagina = "60";
        $pag = (isset($request->pag))?$request->pag:"0";
        $sortc = (isset($request->sortc))?$request->sortc:"ID";
        $sortr = (isset($request->sortr))?$request->sortr:"0";

        $objCom = new comunesController();
        $objSucCon = new SucursalesController();
        $filtro = " @pSALIDA = 'OPERACIONES', @pUSU_ID = " . $usu_id . ",";
        $objSucCon->fillZonasTMP($request, $usu_id); //LLENO LAS TEMPORALES PARA PODER USARLAS
        if (isset($request->fdesde))  $filtro .= " @pFECHA_ALTA_DESDE = '" . $objCom->treatStrDate($request->fdesde, "DD/MM/AAAA","AAAA-MM-DD") . "',";
        if (isset($request->fhasta))  $filtro .= " @pFECHA_ALTA_HASTA = '" . $objCom->treatStrDate($request->fhasta, "DD/MM/AAAA","AAAA-MM-DD") . "',";
        if (isset($request->tn) && $request->tn != NULL) $filtro .= " @pTN = '" . $objCom->treatStr($request->tn) . "',";
        if (isset($request->provincia_orig)) $filtro .= " @pPROVINCIA_ORIG = " . $objCom->treatStr($request->provincia_orig) . ",";
        if (isset($request->provincia_dest)) $filtro .= " @pPROVINCIA_DEST = " . $objCom->treatStr($request->provincia_dest) . ",";
        if (isset($request->sucu_orig)) $filtro .= " @pSUCU_ORIG = " . $objCom->treatStr($request->sucu_orig) . ",";
        if (isset($request->sucu_dest)) $filtro .= " @pSUCU_DEST = " . $objCom->treatStr($request->sucu_dest) . ",";
        if (isset($request->destino_nombre)) $filtro .= " @pDESTINATARIO = '" . $objCom->treatStr($request->destino_nombre) . "',";

        $filtro = substr($filtro,0,(strlen($filtro)-1));
        $objSucCon->fillZonasTMP($request, $usu_id); //LLENO LAS TEMPORALES PARA PODER USARLAS

        $sqlfilter = "  @cancelados =  'NO' , @pag = " . $pag . ", @sortc = '" . $sortc . "', @sortr = " . $sortr . ", @paginado = " . $registros_por_pagina . "," . $filtro;

        //$sqlfilter = " @pag = " . $pag . ", @sortc = '" . $sortc . "', @sortr = " . $sortr . ", @paginado = " . $registros_por_pagina . "," . $filtro;

        //dd($sqlfilter);

        $qsql0 = "exec dbo.[WEB_ENVIOS_LISTADO] @pTIPO = 'COUNT', " . $sqlfilter;
        $restotalpaginas = DB::select($qsql0);


        if ( (isset($restotalpaginas[0]->ERROR)) && ($restotalpaginas[0]->ERROR == "1") ){
          $salida = "<span class='commentMSG' >" . $restotalpaginas[0]->MSG . "<span>";
        } else {
          $totalpaginas = ((int) $restotalpaginas[0]->PAGINAS);
          $qsql = "exec dbo.[WEB_ENVIOS_LISTADO] @pTIPO = 'QUERY', " . $sqlfilter;
          $listados = DB::select($qsql);
          //dd($qsql, $listados, $sqlfilter);
          //print_r($listados);
          if (isset($listados[0]->ERROR)){
            $salida = "<span class='commentMSG' >" . $listados[0]->MSG;
          }
          else {
            $pagina_actual = (int) $pag;
            $objRepo = new EnviosRepositorioController();
            $listados = $objRepo->setEstadoRepo($listados);
            //print_r($listados);
            //SE EVITA LLAMAR AL WEBSERVICE POR EL COSTO BENEFICIO DE LLAMAR A UN WS PARA OBTENER UNA COLUMNA
            //$listados = $objRepo->setEstadosEnviosRepo($listados,true,true); //Evito los caducados y cancelados

            //dd($listados);
            // foreach ($listados as $listado) {
            // 	$listado->ESTADO_NOMBRE = '';
            // 	$listado->ORIGEN_SUCURSAL_NOMBRE = '';
            // 	$listado->PROV_DESTINO_NOMBRE = '';
            // 	$listado->DESTINO_SUCURSAL_NOMBRE = '';
            // 	$listado->DESTINO = '';
            // 	$listado->DESTINO_CALLE = '';
            // 	$listado->ESTADO_REPO = '';


            // }

            $salida = $this->makeTableListadoEnvios('envio.tabla_listado_operaciones',$listados,$totalpaginas,$pagina_actual,$sortc,$sortr);

            //dd($listados, $totalpaginas, $pagina_actual, $sortc, $sortr, $salida);

            //$salida = "";

            //dd($salida);
          }

        }
      }
      if ($name == "CANCELADOS"){
        $registros_por_pagina = "100";
        $pag = (isset($request->pag))?$request->pag:"0";
        $sortc = (isset($request->sortc))?$request->sortc:"ID";
        $sortr = (isset($request->sortr))?$request->sortr:"0";

        $objCom = new comunesController();
        $objSucCon = new SucursalesController();
        $filtro = " @pSALIDA = 'CANCELADOS', @pUSU_ID = " . $usu_id;
        $objSucCon->fillZonasTMP($request, $usu_id); //LLENO LAS TEMPORALES PARA PODER USARLAS

        $sqlfilter = " @pag = " . $pag . ", @sortc = '" . $sortc . "', @sortr = " . $sortr . ", @paginado = " . $registros_por_pagina . "," . $filtro;
        $qsql0 = "exec dbo.[WEB_ENVIOS_LISTADO] @pTIPO = 'COUNT', " . $sqlfilter;
        $restotalpaginas = DB::select($qsql0);
        if ( (isset($restotalpaginas[0]->ERROR)) && ($restotalpaginas[0]->ERROR == "1") ){
          $salida = "<span class='commentMSG' >" . $restotalpaginas[0]->MSG . "<span>";
        } else {
          $totalpaginas = ((int) $restotalpaginas[0]->PAGINAS);
          $qsql = "exec dbo.[WEB_ENVIOS_LISTADO] @pTIPO = 'QUERY', " . $sqlfilter;
          $listados = DB::select($qsql);
          if (isset($listados[0]->ERROR)){
            $salida = "<span class='commentMSG' >" . $listados[0]->MSG;
          } else 	{
            $pagina_actual = (int) $pag;
            $objRepo = new EnviosRepositorioController();
            $listados = $objRepo->setEstadosEnviosRepo($listados,false,true,true); //Solo traigo cancelados
            $salida = $this->makeTableListadoEnvios('envio.tabla_listado_cancelados',$listados,$totalpaginas,$pagina_actual,$sortc,$sortr);
          }
        }
      }
      if ($name == "COMPROBANTES"){
        $objCom = new comunesController();
        $clienteWS = new WSController();
        $usuarioPadre = $objCom->devolverPadre();
        $nroCliente = $usuarioPadre->extradata->nroCliente;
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
        } else 	{
          $comprobantes = array();
          if ( (isset($resJson["entity"])) && (isset($resJson["entity"]["facturas"])) ){

            $comprobantes = $resJson["entity"]["facturas"];
            if (COUNT($comprobantes) == 0){
              $salida = "Usted no posee comprobantes para ese rango de fechas.";
              $salida = '{"error":"1","msg":"'. $salida . '  "}';
            } else 	{
              $salidajs = "[ ";
              for ($i=0;$i<COUNT($comprobantes);$i++){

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
      if ($name == "SEGUIMIENTOS"){
        $registros_por_pagina = "100";
        $pag = (isset($request->pag))?$request->pag:"0";
        $sortc = (isset($request->sortc))?$request->sortc:"ID";
        $sortr = (isset($request->sortr))?$request->sortr:"0";

        $objCom = new comunesController();
        $objSucCon = new SucursalesController();
        $filtro = " @pSALIDA = 'SEGUIMIENTOS', @pUSU_ID = " . $usu_id;
        $objSucCon->fillZonasTMP($request, $usu_id); //LLENO LAS TEMPORALES PARA PODER USARLAS

        $sqlfilter = " @pag = " . $pag . ", @sortc = '" . $sortc . "', @sortr = " . $sortr . ", @paginado = " . $registros_por_pagina . "," . $filtro;
        $qsql0 = "exec dbo.[WEB_ENVIOS_LISTADO] @pTIPO = 'COUNT', " . $sqlfilter;
        $restotalpaginas = DB::select($qsql0);
        if ( (isset($restotalpaginas[0]->ERROR)) && ($restotalpaginas[0]->ERROR == "1") ){
          $salida = "<span class='commentMSG' >" . $restotalpaginas[0]->MSG . "<span>";
        } else {
          $totalpaginas = ((int) $restotalpaginas[0]->PAGINAS);
          $qsql = "exec dbo.[WEB_ENVIOS_LISTADO] @pTIPO = 'QUERY', " . $sqlfilter;
          $listados = DB::select($qsql);
          if (isset($listados[0]->ERROR)){
            $salida = "<span class='commentMSG' >" . $listados[0]->MSG;
          } else 	{
            $pagina_actual = (int) $pag;
            //$salida = $this->makeTableListadoEnvios('envio.tabla_listado_operaciones',$listados,$totalpaginas,$pagina_actual,$sortc,$sortr) . "<br>" . $qsql;
            $salida = $this->makeTableListadoEnvios('envio.tabla_listado_seguimiento',$listados,$totalpaginas,$pagina_actual,$sortc,$sortr);
          }
        }
      }
      if ($name == "ARCHIVADOS"){
        $registros_por_pagina = "100";
        $pag = (isset($request->pag))?$request->pag:"0";
        $sortc = (isset($request->sortc))?$request->sortc:"ID";
        $sortr = (isset($request->sortr))?$request->sortr:"0";

        $objCom = new comunesController();
        $objSucCon = new SucursalesController();
        $filtro = " @pSALIDA = 'ARCHIVADOS', @pUSU_ID = " . $usu_id;
        $objSucCon->fillZonasTMP($request, $usu_id); //LLENO LAS TEMPORALES PARA PODER USARLAS

        $sqlfilter = " @pag = " . $pag . ", @sortc = '" . $sortc . "', @sortr = " . $sortr . ", @paginado = " . $registros_por_pagina . "," . $filtro;
        $restotalpaginas = $this->getTotalEnviosArchivados($request,$usu_id);

        if ( (isset($restotalpaginas[0]->ERROR)) && ($restotalpaginas[0]->ERROR == "1") ){
          $salida = "<span class='commentMSG' >" . $restotalpaginas[0]->MSG . "<span>";
        } else {
          $totalpaginas = ((int) $restotalpaginas[0]->PAGINAS);
          $qsql = "exec dbo.[WEB_ENVIOS_LISTADO] @pTIPO = 'QUERY', " . $sqlfilter;
          $listados = DB::select($qsql);
          if (isset($listados[0]->ERROR)){
            $salida = "<span class='commentMSG' >" . $listados[0]->MSG;
          } else 	{
            $pagina_actual = (int) $pag;
            //$salida = $this->makeTableListadoEnvios('envio.tabla_listado_operaciones',$listados,$totalpaginas,$pagina_actual,$sortc,$sortr) . "<br>" . $qsql;
            $salida = $this->makeTableListadoEnvios('envio.tabla_listado_guardados',$listados,$totalpaginas,$pagina_actual,$sortc,$sortr);
          }
        }
      }
      if ($name == "ENVIOSCHILDS"){
        $registros_por_pagina = "100";
        $pag = (isset($request->pag))?$request->pag:"0";
        $sortc = (isset($request->sortc))?$request->sortc:"ID";
        $sortr = (isset($request->sortr))?$request->sortr:"0";

        $objCom = new comunesController();
        $objSucCon = new SucursalesController();
        $filtro = " @pUSU_ID = " . $usu_id;
        $objSucCon->fillZonasTMP($request, $usu_id); //LLENO LAS TEMPORALES PARA PODER USARLAS

        $sqlfilter = " @pag = " . $pag . ", @sortc = '" . $sortc . "', @sortr = " . $sortr . ", @paginado = " . $registros_por_pagina . "," . $filtro;
        $qsql0 = "exec dbo.[WEB_ENVIOS_LISTADO_HIJOS] @pTIPO = 'COUNT', " . $sqlfilter;
        $restotalpaginas = DB::select($qsql0);
        if ( (isset($restotalpaginas[0]->ERROR)) && ($restotalpaginas[0]->ERROR == "1") ){
          $salida = "<span class='commentMSG' >" . $restotalpaginas[0]->MSG . "<span>";
        } else {
          $totalpaginas = ((int) $restotalpaginas[0]->PAGINAS);
          $qsql = "exec dbo.[WEB_ENVIOS_LISTADO_HIJOS] @pTIPO = 'QUERY', " . $sqlfilter;

          $listados = DB::select($qsql);

          if (isset($listados[0]->ERROR)){
            $salida = "<span class='commentMSG' >" . $listados[0]->MSG;
          } else 	{
            $pagina_actual = (int) $pag;
            $salida = $this->makeTableListadoEnvios('envio.tabla_listado_childs',$listados,$totalpaginas,$pagina_actual,$sortc,$sortr);
          }
        }
      }
      if ($name == "ENVARCHIVADOS"){
        $registros_por_pagina = "100";
        if ( (isset($request->paginado)) && ($request->paginado != "") )
          $registros_por_pagina = $request->paginado;
        $pag = (isset($request->pag))?$request->pag:"0";
        $sortc = (isset($request->sortc))?$request->sortc:"ID";
        $sortr = (isset($request->sortr))?$request->sortr:"0";
        $objCom = new comunesController();
        $objSucCon = new SucursalesController();
        $filtro = " @pSALIDA = 'ENVIOS_ARCHIVADOS', @pUSU_ID = " . $usu_id . ",";
        $objSucCon->fillZonasTMP($request, $usu_id); //LLENO LAS TEMPORALES PARA PODER USARLAS
        if (isset($request->fdesde))  $filtro .= " @pFECHA_ALTA_DESDE = '" . $objCom->treatStrDate($request->fdesde, "DD/MM/AAAA","AAAA-MM-DD") . "',";
        if (isset($request->fhasta))  $filtro .= " @pFECHA_ALTA_HASTA = '" . $objCom->treatStrDate($request->fhasta, "DD/MM/AAAA","AAAA-MM-DD") . "',";
        if (isset($request->tn) && $request->tn != NULL) $filtro .= " @pTN = '" . $objCom->treatStr($request->tn) . "',";
        if (isset($request->provincia_orig)) $filtro .= " @pPROVINCIA_ORIG = " . $objCom->treatStr($request->provincia_orig) . ",";
        if (isset($request->provincia_dest)) $filtro .= " @pPROVINCIA_DEST = " . $objCom->treatStr($request->provincia_dest) . ",";
        if (isset($request->sucu_orig)) $filtro .= " @pSUCU_ORIG = " . $objCom->treatStr($request->sucu_orig) . ",";
        if (isset($request->sucu_dest)) $filtro .= " @pSUCU_DEST = " . $objCom->treatStr($request->sucu_dest) . ",";
        if (isset($request->destino_nombre)) $filtro .= " @pDESTINATARIO = '" . $objCom->treatStr($request->destino_nombre) . "',";
        $filtro = substr($filtro,0,(strlen($filtro)-1));
        $sqlfilter = " @pag = " . $pag . ", @sortc = '" . $sortc . "', @sortr = " . $sortr . ", @paginado = " . $registros_por_pagina . "," . $filtro;
        $qsql0 = "exec dbo.[WEB_ENVIOS_LISTADO] @pTIPO = 'COUNT', " . $sqlfilter;
        $restotalpaginas = DB::select($qsql0);
        if ( (isset($restotalpaginas[0]->ERROR)) && ($restotalpaginas[0]->ERROR == "1") ){
          $salida = "<span class='commentMSG' >" . $restotalpaginas[0]->MSG . "<span>";
        } else {
          $totalpaginas = ((int) $restotalpaginas[0]->PAGINAS);
          $qsql = "exec dbo.[WEB_ENVIOS_LISTADO] @pTIPO = 'QUERY', " . $sqlfilter;
          //var_dump($qsql); //die();
          $listados = DB::select($qsql);
          if (isset($listados[0]->ERROR)){
            $salida = "<span class='commentMSG' >" . $listados[0]->MSG;
          } else 	{
            $objRepo = new EnviosRepositorioController();
            $pagina_actual = (int) $pag;
            $salida = $this->makeTableListadoEnvios('envio.tabla_listadoenvarchivados',$listados,$totalpaginas,$pagina_actual,$sortc,$sortr);
          }
        }
      }
    }
    echo $salida;
  }

  public function enviosToJson($penvios)
  {
    $meliflex = ParametroController::getParametro('ROTULO_MELIFLEX');

    $objCom = new comunesController();
    $salidajs = "[ ";

    if (isset($penvios) && $penvios != null){
      foreach($penvios as $envio){
        $salidajs .= "{";

        //EL ID SIEMPRE LO VA A TENER PERO POR LAS DUDAS PREGUNTAMOS
        $elID = "0";
        if ( (isset($envio->ID)) && ($envio->ID != null) )
          $elID = $envio->ID;
        $salidajs .= '"ID":' . $elID . ',';

        $ORIGEN_CALLE = "";
        if (isset($envio->ORIGEN_CALLE)){
          $ORIGEN_CALLE = $objCom->treatStr($envio->ORIGEN_CALLE);
          $salidajs .= '"ORIGEN_CALLE":"' . $ORIGEN_CALLE . '",';
        }

        $PROV_ORIGEN_NOMBRE = "";
        if (isset($envio->PROV_ORIGEN_NOMBRE)){
          $PROV_ORIGEN_NOMBRE = $objCom->treatStr($envio->PROV_ORIGEN_NOMBRE);
          $salidajs .= '"PROV_ORIGEN_NOMBRE":"' . $PROV_ORIGEN_NOMBRE . '",';
        }
        if (isset($envio->ORIGEN_SUCURSAL_NIS))
          $salidajs .= '"ORIGEN_SUCURSAL_NIS":"' . $objCom->treatStr($envio->ORIGEN_SUCURSAL_NIS) . '",';

        $ORIGEN_SUCURSAL_NOMBRE = "";
        if (isset($envio->ORIGEN_SUCURSAL_NOMBRE)){
          $ORIGEN_SUCURSAL_NOMBRE = $objCom->treatStr($envio->ORIGEN_SUCURSAL_NOMBRE);
          $salidajs .= '"ORIGEN_SUCURSAL_NOMBRE":"' . $ORIGEN_SUCURSAL_NOMBRE . '",';
        }

        $salidajs .= '"ORIGEN_PROV_SUCU_NOMBRE":"' . $PROV_ORIGEN_NOMBRE . " " . $ORIGEN_SUCURSAL_NOMBRE . '",';

        $PROV_DESTINO_NOMBRE = "";
        if (isset($envio->PROV_DESTINO_NOMBRE)){
          $PROV_DESTINO_NOMBRE = $objCom->treatStr($envio->PROV_DESTINO_NOMBRE);
          $salidajs .= '"PROV_DESTINO_NOMBRE":"' . $PROV_DESTINO_NOMBRE . '",';
        }

        if (isset($envio->DESTINO_SUCURSAL_NIS))
          $salidajs .= '"DESTINO_SUCURSAL_NIS":"' . $objCom->treatStr($envio->DESTINO_SUCURSAL_NIS) . '",';

        $DESTINO_SUCURSAL_NOMBRE = "";
        if (isset($envio->DESTINO_SUCURSAL_NOMBRE)){
          $DESTINO_SUCURSAL_NOMBRE = $objCom->treatStr($envio->DESTINO_SUCURSAL_NOMBRE);
          $salidajs .= '"DESTINO_SUCURSAL_NOMBRE":"' . $DESTINO_SUCURSAL_NOMBRE . '",';
        }

        $DESTINO_CALLE = "";
        if (isset($envio->DESTINO_CALLE)){
          $DESTINO_CALLE = $objCom->treatStr($envio->DESTINO_CALLE);
          $salidajs .= '"DESTINO_CALLE":"' . $DESTINO_CALLE . '",';
        }
        $ORIGEN = "";
        if (isset($envio->ORIGEN)){
          $ORIGEN = $objCom->treatStr($envio->ORIGEN);
          $salidajs .= '"ORIGEN":"' . $ORIGEN . '",';
        }

        $TIPO_ENTREGA = "";
        if (isset($envio->TIPO_ENTREGA)){
          $TIPO_ENTREGA = $objCom->treatStr($envio->TIPO_ENTREGA);
          $salidajs .= '"TIPO_ENTREGA":"' . $TIPO_ENTREGA . '",';
        }

        $DESTINO = "";
        if (isset($envio->DESTINO)){
          $DESTINO = $objCom->treatStr($envio->DESTINO);
          $salidajs .= '"DESTINO":"' . $DESTINO . '",';
        }
        $salidajs .= '"DESTINO_PROV_SUC_CALLE_NOMBRE":"' . $PROV_DESTINO_NOMBRE . " " . $DESTINO_SUCURSAL_NOMBRE . " " . $DESTINO_CALLE . " " . $DESTINO . '",';

        if (isset($envio->ESTADO_REPOSITORIO))
          $salidajs .= '"ESTADO_REPOSITORIO":"' . $objCom->treatStr($envio->ESTADO_REPOSITORIO) . '",';


        $estado_repo = "";
        if (isset($envio->ESTADO_REPO))
          $estado_repo = $envio->ESTADO_REPO;
        $salidajs .= '"ESTADO_REPO":"' . $estado_repo . '",'; //EL ESTADO REPO SE RETORNA DEL WS DE ULTIMO ESTADO DE REPOSITORIO


        if (isset($envio->TN))
          $salidajs .= '"TN":"' . $objCom->treatStr($envio->TN) . '",';

        if (isset($envio->FECHA_CREACION))
          $salidajs .= '"FECHA_CREACION":"' . $objCom->treatStr($envio->FECHA_CREACION) . '",';

        if (isset($envio->FECHA_CREACION_DDMMAAAA))
          $salidajs .= '"FECHA_CREACION_DDMMAAAA":"' . $objCom->treatStr($envio->FECHA_CREACION_DDMMAAAA) . '",';

        if (isset($envio->FECHA_CREACION_YYYYMMDDHHMMSS))
          $salidajs .= '"FECHA_CREACION_YYYYMMDDHHMMSS":"' . $objCom->treatStr($envio->FECHA_CREACION_YYYYMMDDHHMMSS) . '",';

        if (isset($envio->FECHA_CREACION_YYYYMMDD))
          $salidajs .= '"FECHA_CREACION_YYYYMMDD":"' . $objCom->treatStr($envio->FECHA_CREACION_YYYYMMDD) . '",';

        if (isset($envio->ESTADO_NOMBRE))
          $salidajs .= '"ESTADO_NOMBRE":"' . $objCom->treatStr($envio->ESTADO_NOMBRE) . '",';

        $ESTADO_CODIGO_DISABLE = "activo";
        $ESTADO_CODIGO = "";

        if (isset($envio->ESTADO_CODIGO)){
          $ESTADO_CODIGO = $objCom->treatStr($envio->ESTADO_CODIGO);
          $salidajs .= '"ESTADO_CODIGO":"' . $ESTADO_CODIGO . '",';
        }
        if (trim($envio->ESTADO_REPO) != "PREIMPOSICION" || ($meliflex != null && $meliflex == $envio->CLI_GRUPO))
          $ESTADO_CODIGO_DISABLE = "disabled";
        $salidajs .= '"ESTADO_CODIGO_DISABLE":"' . $ESTADO_CODIGO_DISABLE . '",';

        // Para el rotulo
        $ESTADO_ROTULO_DISABLE = "";

        if ((strtoupper(trim($envio->ESTADO_REPO)) != "PREIMPOSICION"
            &&  strtoupper(trim($envio->ESTADO_REPO)) != "PROCESO DE PREIMPOSICION")
          || (substr($envio->TN, 0, 6) === '11111-') || ($meliflex != null && $meliflex == $envio->CLI_GRUPO))
          $ESTADO_ROTULO_DISABLE = "disabled";
        $salidajs .= '"ESTADO_ROTULO_DISABLE":"' . $ESTADO_ROTULO_DISABLE . '",';

        // Para el seguimiento
        $ESTADO_SEGUIMIENTO_DISABLE = "";

        if ((strtoupper(trim($envio->ESTADO_REPO)) != "PREIMPOSICION"
            &&  strtoupper(trim($envio->ESTADO_REPO)) != "PROCESO DE PREIMPOSICION")
          || (substr($envio->TN, 0, 6) === '11111-') || ($meliflex != null && $meliflex == $envio->CLI_GRUPO))
          $ESTADO_SEGUIMIENTO_DISABLE = "disabled";
        $salidajs .= '"ESTADO_SEGUIMIENTO_DISABLE":"' . $ESTADO_SEGUIMIENTO_DISABLE . '",';

        $largo = "0";
        if ( (isset($envio->LARGO)) && ($envio->LARGO != null) )
          $largo = trim($envio->LARGO);
        $salidajs .= '"LARGO":' . $largo . ',';

        $ancho = "0";
        if ( (isset($envio->ANCHO)) && ($envio->ANCHO != null) )
          $ancho = trim($envio->ANCHO);
        $salidajs .= '"ANCHO":' . $ancho . ',';

        $altura = "0";
        if ( (isset($envio->ALTURA)) && ($envio->ALTURA != null) )
          $altura = trim($envio->ALTURA);
        $salidajs .= '"ALTURA":' . $altura . ',';

        $peso = "0";
        if ( (isset($envio->PESO)) && ($envio->PESO != null) )
          $peso = trim($envio->PESO);
        $salidajs .= '"PESO":' . $peso . ',';

        if (isset($envio->USUARIO))
          $salidajs .= '"USUARIO":"' . $objCom->treatStr($envio->USUARIO) . '",';

        if (isset($envio->CLI_GRUPO))
          $salidajs .= '"CLI_GRUPO":"' . $objCom->treatStr($envio->CLI_GRUPO) . '",';

        if (isset($envio->IDPEDIDOPAQUETECLIENTE))
          $salidajs .= '"IDPEDIDOPAQUETECLIENTE":"' . $objCom->treatStr($envio->IDPEDIDOPAQUETECLIENTE) . '",';

        $salidajs = substr($salidajs,0,strlen($salidajs)-1);
        $salidajs .= "},";
      }
    }
    $salidajs = substr($salidajs,0,strlen($salidajs)-1);
    $salidajs .= "]";
    return $salidajs;
  }

  public function changeChilds(Request $request)
  {
    if ( Auth::user() ){

      $usu_id = Auth::id();
      $objCom = new comunesController();

      if ( ($objCom->tienePermisos($usu_id, "changechilds", "0")) && ($objCom->esUsuarioPadre() == true) ) {
        $pedidosController = new PedidosController();
        $pedidosController->abandonarPedidosPendientes(); //RESETEO LOS ENVIOS EN DISTINTOS ESTADOS ANTES DE CONTROLAR ALGO
        $ids = $objCom->treatStr($request->ids);
        //$objCom->auditar($request,$usu_id, "created","EnviosController\\changeChilds",'{"nuevo usuario":"' . $usu_id .'","id":"'. $ids . '"}');
        $rescan = DB::select("exec dbo.[WEB_ENVIOS_SET_MAIN_USER] " . $usu_id . ", '" . $ids . "'");

        if ( (!isset($rescan[0]->ERROR)) || ($rescan[0]->ERROR == "1") ){
          $msg = (isset($rescan[0]->MSG))?$rescan[0]->MSG:"Error al cambiar el envio";
          echo '{"error":"1","msg":"'. $msg . '  "}';
        } else 	{
          echo '{"error":"0","msg":"'. $rescan[0]->MSG . '  "}';
        }

      } else 	{
        echo '{"error":"1","msg":"Error, no se puede realizar dicha acci&oacute;n."}';
      }

    } else	{
      echo '{"error":"1","msg":"Error, inicie sesi&oacute;n nuevamente en el sistema."}';
    }
  }

  public function getTotalEnviosArchivados($request = null, $usu_id = "")
  {
    if ($usu_id == "") $usu_id = Auth::id();
    $res = array();
    $objhash = new \stdClass();
    $objhash->ERROR = "0";
    $objhash->MSG = "OK";
    $objhash->PAGINAS = 0;
    $objhash->TOTAL = 0;

    if (!isset($usu_id)){
      $objhash->ERROR = "1";
      $objhash->MSG = "Su sesion ha expirado.";
      $res[0] = $objhash;
    } else 	{
      $filtro = " @pSALIDA = 'ARCHIVADOS', @pUSU_ID = " . $usu_id;
      $objSucCon = new SucursalesController();
      $objSucCon->fillZonasTMP($request, $usu_id); //LLENO LAS TEMPORALES PARA PODER USARLAS
      $sqlfilter = " @pag = 0, @sortc = 'ID', @sortr = 0, @paginado = 100," . $filtro;
      $qsql0 = "exec dbo.[WEB_ENVIOS_LISTADO] @pTIPO = 'COUNT', " . $sqlfilter;
      $restotalpaginas = DB::select($qsql0);
      if ( (isset($restotalpaginas[0]->ERROR)) && ($restotalpaginas[0]->ERROR == "1") ){
        $objhash->ERROR = "1";
        $objhash->MSG = $restotalpaginas[0]->MSG;
        $res[0] = $objhash;
      } else 	{
        $objhash->PAGINAS = ((int) $restotalpaginas[0]->PAGINAS);
        $objhash->TOTAL = $restotalpaginas[0]->TOTAL;
        $res[0] = $objhash;
      }
    }
    return $res;
  }

  public function getTotalEnviosPendientesGrafico($request = null, $usu_id = "")
  {
    if ($usu_id == "") $usu_id = Auth::id();
    $res = array();
    $objhash = new \stdClass();
    $objhash->ERROR = "0";
    $objhash->MSG = "OK";
    $objhash->TOTAL = 0;

    if (!isset($usu_id)){
      $objhash->ERROR = "1";
      $objhash->MSG = "Su sesion ha expirado.";
      $res[0] = $objhash;
    } else 	{
      $qsql0 = "exec dbo.[WEB_ENVIOS_PENDIENTES_GRAFICO] @pUSU_ID = " . $usu_id;
      $restotalpaginas = DB::select($qsql0);
      if ( (isset($restotalpaginas[0]->ERROR)) && ($restotalpaginas[0]->ERROR == "1") ){

        $objhash->ERROR = "1";
        $objhash->MSG = $restotalpaginas[0]->MSG;
        $res[0] = $objhash;

      } else 	{
        $objhash->TOTAL = $restotalpaginas[0]->TOTAL;
        $res[0] = $objhash;
      }
    }
    return $res;
  }

  public function getTotalEnviosComprobantes($request = null, $usu_id = "")
  {
    if ($usu_id == "") $usu_id = Auth::id();
    $res = array();
    $objhash = new \stdClass();
    $objhash->ERROR = "0";
    $objhash->MSG = "OK";
    $objhash->PAGINAS = 0;
    $objhash->TOTAL = 0;
    $objhash->ERRORWS = 0;
    $fechaDesde = "";
    $fechaHasta = "";

    if (!isset($usu_id)){
      $objhash->ERROR = "1";
      $objhash->MSG = "Su sesion ha expirado.";
      $res[0] = $objhash;
    } else 	{

      $objCom = new comunesController();
      $DIAS_DESDE_A_MOSTRAR_COMPROBANTES = ParametroController::getParametro('DIAS_DESDE_A_MOSTRAR_COMPROBANTES');
      if ( (!isset($DIAS_DESDE_A_MOSTRAR_COMPROBANTES)) || ($DIAS_DESDE_A_MOSTRAR_COMPROBANTES == "") )
        $DIAS_DESDE_A_MOSTRAR_COMPROBANTES = "30";
      $ahora=date_create();
      $fdesde=date_create();
      date_sub($fdesde,date_interval_create_from_date_string($DIAS_DESDE_A_MOSTRAR_COMPROBANTES . " days"));
      $fechaDesde = date_format($fdesde,"Y-m-d");
      $fechaDesde = $objCom->treatStrDate($fechaDesde, "AAAA-MM-DD","AAAA-MM-DD");
      $fechaHasta = date_format($ahora,"Y-m-d");
      $fechaHasta = $objCom->treatStrDate($fechaHasta, "AAAA-MM-DD","AAAA-MM-DD");
      $clienteWS = new WSController();
      $usuarioPadre = $objCom->devolverPadre();
      $nroCliente = $usuarioPadre->extradata->nroCliente;
      $datosWS = [
        "nroCliente"  => $nroCliente
        ,"fechaDesde" => $fechaDesde
        ,"fechaHasta" => $fechaHasta
      ];
      $consultarFacturas = WSController::getWS('consultarFacturas');
      $url = $consultarFacturas;
      $comprobantes = new WSController();
      $json = $clienteWS->clientMetod($url, $datosWS, "POST");
      $resJson = json_decode($json, true);
      if ( (isset($resJson->cod) && $resJson->cod != "0") || (isset($resJson["cod"]) && $resJson["cod"] != "0") ) {
        $objhash->ERROR = "1";
        $objhash->MSG = "Error al intentar llamar al proceso.";
        $objhash->PAGINAS = 0;
        $objhash->TOTAL = 0;
        $objhash->ERRORWS = 1;
        $res[0] = $objhash;
      } else 	{
        if(!isset($resJson["entity"])){
          $objhash->ERROR = "1";
          $objhash->ERRORWS = 1;
          $objhash->MSG = "Error al intentar acceder al valor/entity.";
          $objhash->PAGINAS = 0;
          $objhash->TOTAL = 0;
        }else 	{
          $objhash->PAGINAS = 1;
          $objhash->TOTAL = COUNT($resJson["entity"]["facturas"]);
        }
        $res[0] = $objhash;
      }
    }
    if ($objhash->ERRORWS == 1){
      // guardar log e historial
      $user = '';
      if(	Auth::user()->id){
        $user = Auth::user();
      }
      $objCom = new comunesController();
      $objCom->auditar($request,$usu_id, "created","EnviosController\\getTotalEnviosComprobantes","fechaDesde/fechaHasta: " . $fechaDesde . "-" . $fechaHasta . " usu_id:" . $usu_id . " - " . $objhash->MSG);
      $msg = "WS consultarFacturas - Estado: ERROR " . $objhash->MSG . "  \n" ;
      $msgLog = "WS consultarFacturas - Estado: ERROR " . $objhash->MSG ;
      $subj = "WS consultarFacturas";
      $email = ParametroController::getParametro('MAIL_ERROR');
      $email_CC = ParametroController::getParametro('MAIL_ERROR_CC');
      CustomLogger::logError(37, $msgLog);
      //\Mail::to( $email )->cc( $email_CC )->send(new ErrorMail($user, $msg, $subj));
    }

    return $res;
  }

  public function getCalculoTolerancia($pesoMax,$tolerancia)
  {
    //$objhash->pesoMaximoPermitido = ($objhash->pesoMax + $objhash->tolerancia) * 1000;
    $salida = ( $pesoMax + ( ($tolerancia * $pesoMax)/100 ) ) * 1000;
    return $salida;
  }

  public function getValidacionTolerancias(Request $request, $tipo)
  {
    $maximo_altura = ParametroController::getParametro('MAXIMO_PERMITIDO_ALTURA_ENVIO');
    $maximo_ancho  = ParametroController::getParametro('MAXIMO_PERMITIDO_ANCHO_ENVIO');
    $maximo_largo  = ParametroController::getParametro('MAXIMO_PERMITIDO_LARGO_ENVIO');
    $maximo_laa    = ParametroController::getParametro('MAXIMO_PERMITIDO_LARGO_ANCHO_ALTO');
    $largo_ok = true;
    $ancho_ok = true;
    $alto_ok  = true;
    $peso = ""; if (isset($request->peso)); $peso = str_replace(",",".",$request->peso);
    $largo = ""; if (isset($request->largo)); $largo = str_replace(",",".",$request->largo);
    $ancho = ""; if (isset($request->ancho)); $ancho = str_replace(",",".",$request->ancho);
    $altura = ""; if (isset($request->altura)); $altura = str_replace(",",".",$request->altura);
    $saltolinea = "<br/>";
    if ($tipo == "INSERT")
      $saltolinea = " ";
    $mensaje = "";
    $usu_id = Auth::id();
    $ws = new WSController();
    $objCom = new comunesController();
    $res_usr = $objCom->devolverPadre();
    $nroCliente = $res_usr->extradata->nroCliente;

    ///////////////////////////////////////////////////////////////////////////////////
    //CONTROL DE TOLERANCIAS LARGO, ANCHO, ALTO////////////////////////////////////////
    ///////////////////////////////////////////////////////////////////////////////////

    $envio_largo = (float) $largo;
    if ($envio_largo <= 0){
      $mensaje .= "El largo debe ser mayor a 0." . $saltolinea;
      $largo_ok = false;
    } else 	{
      $maximo_largo2 = (float) $maximo_largo;
      if ( ($maximo_largo != "") && ($maximo_largo != "0") && ($envio_largo > $maximo_largo2) ){
        $mensaje .= "El largo debe ser menor o igual a " . $maximo_largo . " cm." . $saltolinea;
        $largo_ok = false;
      }
    }
    $envio_ancho = (float) $ancho;
    if ($envio_ancho <= 0){
      $mensaje .= "El largo debe ser mayor a 0." . $saltolinea;
      $largo_ok = false;
    } else 	{
      $maximo_ancho2 = (float) $maximo_ancho;
      if ( ($maximo_ancho != "") && ($maximo_ancho != "0") && ($envio_ancho > $maximo_ancho2) ){
        $mensaje .= "El ancho debe ser menor o igual a " . $maximo_ancho . " cm." . $saltolinea;
        $ancho_ok = false;
      }
    }
    $envio_altura = (float) $altura;
    if ($envio_altura <= 0){
      $mensaje .= "La altura debe ser mayor a 0." . $saltolinea;
      $alto_ok = false;
    } else 	{
      $maximo_altura2 = (float) $maximo_altura;
      if ( ($maximo_altura != "") && ($maximo_altura != "0") && ($envio_altura > $maximo_altura2) ){
        $mensaje .= "La altura debe ser menor o igual a " . $maximo_altura . " cm." . $saltolinea;
        $alto_ok = false;
      }
    }
    //Si tiene el largo, ancho y alto correcto verifico si la suma total no excede el maximo permitido.
    if ( ($largo_ok == true) && ($ancho_ok == true) && ($alto_ok == true) ){
      $envio_largo  = (float) $largo;
      $envio_ancho  = (float) $ancho;
      $envio_altura = (float) $altura;
      $suma_laa = $envio_largo + $envio_ancho + $envio_altura;
      $fmaximo_laa = 0;
      if ($maximo_laa != ""){
        $fmaximo_laa = (float) $maximo_laa;
      }
      if ( ($maximo_laa != "") && ($maximo_laa != "0") && ($suma_laa > $fmaximo_laa) ){

        $maximo_laa_mtrs = $fmaximo_laa / 100;
        $mensaje .= "La suma (largo + ancho + altura) debe ser menor o igual a " . $maximo_laa_mtrs . " metros." . $saltolinea;
      }
    }
    ///////////////////////////////////////////////////////////////////////////////////
    //CONTROL DE PESO//////////////////////////////////////////////////////////////////
    ///////////////////////////////////////////////////////////////////////////////////
    $toleranciaPesoGramos = array();

    if($request->cpDestiSucu == null || $request->cpDestiSucu == ""){
      $cpDestino = $request->destino_cp;
    } else {
      $cpD = MisEnviosController::cpDestino($request->cpDestiSucu);
      $cpDestino = $cpD["codigoDestino"];
    }

    $cpOrigen  = $request->cpOrigenSucu;

    if($cpDestino == "" || $cpDestino == null) $cpDestino = $request->destino_cp;

    // Obtengo URL
    $url = WSController::getWS('consultaTipoProductoCliente');
    $datosWS = ["nroClienteSap"=>(string)$nroCliente,"codigoOrigen"=>$cpOrigen,"codigoDestino"=>$cpDestino];
    $resultWS = $ws->clientMetodPost($url, $datosWS);
    $resTipoProd = json_decode($resultWS);
    $res_productos = array();
    if ( (isset($resTipoProd->entity)) && (isset($resTipoProd->entity->clienteResp)) ){
      $res_productos = $resTipoProd->entity->clienteResp;
    }
    for ($i=0;$i<COUNT($res_productos);$i++){
      $objhash = new \stdClass();
      $objhash->codigoProducto = $res_productos[$i]->codigoProducto;
      $objhash->pesoMax = (float)$res_productos[$i]->pesoMax;
      $objhash->tipoEntrega = $res_productos[$i]->tipoEntrega;
      $objhash->tolerancia = (float)$res_productos[$i]->tolerancia;
      $objhash->pesoMaximoPermitido = $this->getCalculoTolerancia($objhash->pesoMax,$objhash->tolerancia);
      $toleranciaPesoGramos[$objhash->codigoProducto . "_" . strtoupper($objhash->tipoEntrega)] = $objhash->pesoMaximoPermitido;
    }
    $tipoEntrega = "DOMICILIO";
    if($request->retiraensucu == "S"){
      $tipoEntrega = "SUCURSAL";
    }
    $fpeso = (float) $peso;
    if ($fpeso <= 0){
      $mensaje .= "El peso debe ser mayor a 0." . $saltolinea;
    } else 	{
      if (isset($toleranciaPesoGramos[$request->tipo_producto . "_" . $tipoEntrega])){
        $tole = $toleranciaPesoGramos[$request->tipo_producto . "_" . $tipoEntrega];
        $valorTolerancia = (float) $tole;
        if ($fpeso > $valorTolerancia){
          $fvalorTolerancia = ($valorTolerancia/1000);
          $mensaje .= "El peso debe ser menor o igual a " . $fvalorTolerancia . " Kg." . $saltolinea;
        }
      } else {
        if ($fpeso > 30000)
          $mensaje .= "El peso debe ser menor o igual a 30 Kg." . $saltolinea;
      }
    }
    return $mensaje;
  }

  public function getRulesEnvio(Request $request, $tipo)
  {
    $rules = array(
      //Origen
      'origen_nombre' => 'required|max:35',
      //Destino
      'destino_nombre' => 'required|max:40', //REQUERIDO
      'destino_provincia' => 'required|max:1', //REQUERIDO
      'destino_piso' => 'max:3', //OPCIONAL
      'destino_departamento' => 'max:3', //OPCIONAL
      'destino_cod_area' => 'max:4', //OPCIONAL
      'destino_cp' => 'required|max:4', //REQUERIDO
      'destino_cod_area_celular' => 'max:4',
      'destino_celular' => 'max:10',  //REQUERIDO POR QUE MANDAN SMS, EL TEL AHORA ES OPCIONAL... 15022018
      'destino_observaciones' => 'max:30', //OPCIONAL
      'destino_telefono' => 'max:10', //OPCIONAL 15022018
      'destino_mail' => 'required|email|max:100', //REQUERIDO
      'largo'  => 'required', //REQUERIDO
      'ancho'  => 'required', //REQUERIDO
      'altura' => 'required', //REQUERIDO
      'peso' => 'required|max:8', //REQUERIDO
      'valor' => 'max:9', //REQUERIDO
      'tipo_producto' => 'required|max:2', //REQUERIDO
      'tipoDestino'=> 'required', //REQUERIDO
    );

    if($request->retiraensucu == "S"){
      $rules["destino_sucursal"] = 'required|max:6';
      $rules["destino_cp"] = 'max:4'; //NO ES REQUERIDO CUANDO ES SUCURSAL 15022018
    }elseif($request->retiraensucu == "L"){	 // Lockers
      $rules["destino_lockers"] = 'required|max:6';
      $rules["destino_cp"] = 'max:4|min:0';
    } else {
      $rules["destino_localidad"] = 'required|max:35';
      $rules["destino_calle"] = 'required|max:150';
      $rules["destino_altura"] = 'required|max:99999';
    }

    if ($tipo == "INSERT" /*| $tipo == "UPDATE"*/ ){
      //Origen
      //DEPRECATED 'origen_localidad' => 'required|max:6', //REQUERIDO

      $rules["origen_provincia"] = 'required|max:1';
      $rules["origen_sucursal"] = 'required|max:6';
    }

    return $rules;
  }

  public function guardaEnvio(Request $request)
  {
    //dd($request->all());
    //dd($request->all(), $request->check_pickup == null);
    //no esta viniendo: origen-provincia, origen-sucursal

    $objCom = new comunesController();
    $usuario = $objCom->devolverPadreWS();

    if( $request->check_pickup == "si" ){ //esta usando PickUp
      $request->merge([
        'origen_provincia' => $usuario->extradata->prov_adic,
        'origen_sucursal' => $usuario->extradata->sucursal,
      ]);

      $logistica = 'pickup';
      //dd('pickup');
    }
    else {
      $logistica = 'drop_off';
      $request->merge([
        'origen_provincia' => $request->input_origen_provincia,
        'origen_sucursal' => $request->input_origen_sucursal,
      ]);
    }

    $userController = new \App\Http\Controllers\UserController();
    if($userController->loginCheck() == false){
      return redirect('/logout');
    }

    if( Auth::user()){
      if ($request->flagF5 != Session::get('flagF5') ) {
        return $this->cargaEnvio($request);
      }

      $objCom = new comunesController();
      $rules = $this->getRulesEnvio($request,"INSERT");

      //dd($rules, $request->all());

      $validator = Validator::make($request->all(), $rules);
      if ($validator->fails()) {
        return redirect('/envio')
          ->withInput()
          ->withErrors( $validator );
      }


      $mensaje = $this->getValidacionTolerancias($request,"INSERT");
      if ($mensaje != ""){
        return redirect('/envio')
          ->withInput()
          ->withErrors( $mensaje );
      }

      if ($objCom->isValidAZaz09($request->destino_localidad) != true){
        return redirect('/envio')
          ->withInput()
          ->withErrors( "Debe ingresar letras y numeros para la localidad" );
      }
      //$usuarioPadre = $objCom->devolverPadreWS();

      $usuarioPadre = $objCom->devolverDomicilioPadre();


      //TRAEMOS LOS DATOS ADICIONALES DEL USUARIO PADRE
      $datos = array();
      $datos[0] = $usuarioPadre->extradata;

      //dd($datos[0]);
      $envio = new Envios;

      $cp_destino = $request->destino_cp;
      if($request->retiraensucu == "S"){
        $cp_destino = "";
        /* La carga del CP la realiza central paq
			$tparametr = DB::table('GEN_PARAMETROS')->where([['ID','=', "CPIMPOSICIONFIXED"]])->get();
			if ( (COUNT($tparametr) > 0) && (isset($tparametr[0]->VALOR)) ){
				$cp_destino = $tparametr[0]->VALOR;
			}
			*/
      }elseif($request->retiraensucu == "L"){
        $cp_destino = "";
      } else 	{

        $sucursalesController = new SucursalesController;
        $pPROV = $request->destino_provincia;
        $ressucu = $sucursalesController->validaCPByProv($pPROV, $cp_destino);

        if ($ressucu["cod"] == "1"){
          //dd("break");
          return redirect('/envio')
            ->withInput()
            ->withErrors( "Cod. postal incorrecto." );
        }
      }

      //Origen
      //SOLAMENTE MODIFICAMOS PROVINCIA, LOCALIDAD Y SUCURSAL, EL RESTO TOMO LOS DATOS DE FACTURACION
      //$envio->origen_nombre   	 	= $datos[0]["NOMBRE"] . " " . $datos[0]["APELLIDO"] ;


      if ( (isset($datos[0]->LOCALIDAD)) && (trim($datos[0]->LOCALIDAD) != "") )
        $remitente_localidad = $datos[0]->LOCALIDAD; //1.1.1
      else
        $remitente_localidad = $datos[0]->provincia; //1.1.1


      // Origen
      $cod_area_telefonoRemitente = '';
      if(isset($datos[0]->COD_AREA_TELEFONO)){
        $cod_area_telefonoRemitente = $datos[0]->COD_AREA_TELEFONO;
      }

      $celularRemitente = '';
      if(isset($datos[0]->CELULAR)){
        $celularRemitente = $datos[0]->CELULAR;
      }

      $observacionesRemitente = '';
      if(isset($datos[0]->OBSERVACIONES)){
        $observacionesRemitente = $datos[0]->OBSERVACIONES;
      }

      $alturaRemitente = '-';
      if(isset($datos[0]->ALTURA) && ($datos[0]->ALTURA != "")){
        $alturaRemitente = $datos[0]->ALTURA;
      }

      //Destino
      $destino_piso = '';
      if(isset($request->destino_piso) && ($request->destino_piso != "")){
        $destino_piso = $request->destino_piso;
      }

      $destino_dto = '';
      if(isset($request->destino_departamento) && ($request->destino_departamento != "")){
        $destino_dto = $request->destino_departamento;
      }

      $envio->origen_nombre 			= $request->origen_nombre;
      //$envio->origen_provincia 	 	= $datos[0]->provincia_codigo; //1.1.1
      //$envio->origen_provincia 	 	= $datos[0]->PROVINCIA; //1.1.1
      // $envio->origen_provincia 	 	= $request->origen_provincia; //1.2.0 //SE PIDIO EXPLICITAMENTE QUE SE TOME LA PROVINCIA DE ORIGEN DEL COMBO PARA QUE FIGURE EN EL ROTULO CORRECTAMENTE.

      //dd($request->all(), $datos);

      // if($request->remitente_provincia ==""){
      // 	$envio->origen_provincia = $datos[0]->PROVINCIA;
      // }else{
      // 	$envio->origen_provincia = $request->remitente_provincia;
      // }

      //$envio->origen_provincia 		= $request->remitente_provincia;
      $envio->origen_localidad	 	= $datos[0]->LOCALIDAD; //DEPRECATED $request->origen_localidad; //1.1.1
      $envio->origen_direccion 	 	= $datos[0]->CALLE;
      $envio->origen_calle    	 	= $datos[0]->CALLE;
      $envio->origen_altura    	 	= $alturaRemitente; //$datos[0]->ALTURA; SAP NO GUARDA ALTURA, GUARDA TODO JUNTO EN CALLE (calle + altura + piso + depto)
      $envio->origen_piso      	 	= $datos[0]->PISO;
      $envio->origen_departamento  	= $datos[0]->DEPARTAMENTO;
      $envio->origen_observaciones 	= $observacionesRemitente; //$request->origen_observaciones;
      $envio->origen_cod_area      	= $cod_area_telefonoRemitente; //$request->origen_cod_area;
      $envio->origen_telefono      	= $datos[0]->TELEFONO;
      $envio->origen_celular 			= $celularRemitente; //$request->origen_celular ;
      $envio->origen_mail 		 	= $datos[0]->EMAIL;
      //$envio->origen_cp 				= $request->remitente_cp;
      //$envio->origen_cp 				= $datos[0]->CP;

      //si tiene pickup grabo en los campos cotiza
      if( $request->check_pickup == "si" ){
        $envio->origen_provincia 		= $request->origenPickup;
        $envio->origen_sucursal 		= $request->origen_sucursal;
        $envio->origen_cp 		= $request->postalOrigen;

        $envio->origen_sucursal_cotiza  = null;
        $envio->origen_provincia_cotiza = $request->origenPickup;
        $envio->origen_cp_cotiza 		= $request->postalOrigen;
      }else if( $request->check_pickup == "no"){ //si indico que no utiliza pickup, le envio lo que indico por pantalla el usuario
        $envio->origen_sucursal_cotiza  = $request->origen_sucursal;
        $envio->origen_provincia_cotiza = $request->origen_provincia;
        $envio->origen_cp_cotiza 		= $request->postalOrigen;

        $envio->origen_sucursal  = $request->origen_sucursal;
        $envio->origen_provincia = $request->origen_provincia;
        $envio->origen_cp 		= $request->postalOrigen;
      }else{//si no tiene pickup al igual como si le indicaramos que no.
        $envio->origen_sucursal_cotiza  = $request->origen_sucursal;
        $envio->origen_provincia_cotiza = $request->origen_provincia;
        $envio->origen_cp_cotiza 		= $request->postalOrigen;

        $envio->origen_sucursal  = $request->origen_sucursal;
        $envio->origen_provincia = $request->origen_provincia;
        $envio->origen_cp 		= $request->postalOrigen;
      }

      //SI NO HAY DATOS DE DOMICILIO, QUE NO GRABE EN ORIGEN_SUCURSAL
      // if($request->remitente_provincia!="" && $request->remitente_localidad != "" && $request->remitente_cp != ""){
      // 	$envio->origen_sucursal = $request->origen_sucursal;
      // }else{
      // 	$envio->origen_sucursal	= $request->origen_sucursal;
      // }

      //Destino
      $envio->destino_nombre 	     	= $request->destino_nombre;
      $envio->destino_provincia 		= $request->destino_provincia;
      $envio->destino_localidad 		= $request->destino_localidad;

      if($request->retiraensucu == "S")
        $envio->destino_sucursal 		= $request->destino_sucursal;

      if($request->retiraensucu == "L")
        $envio->destino_sucursal 		= $request->destino_lockers;

      $envio->destino_direccion 		= $request->destino_direccion;
      $envio->destino_calle 			= $request->destino_calle;
      $envio->destino_altura 			= $request->destino_altura;
      $envio->destino_piso 			= $destino_piso;
      $envio->destino_departamento 	= $destino_dto;
      $envio->destino_observaciones 	= $request->destino_observaciones;
      $envio->destino_cod_area 		= $request->destino_cod_area;
      $envio->destino_cod_area_celular = $request->destino_cod_area_celular;
      $envio->destino_telefono 		= $request->destino_telefono;
      $envio->destino_celular 		= $request->destino_celular;
      $envio->destino_mail 			= $request->destino_mail;
      $envio->destino_cp 				= $request->postalDestino;
      //$envio->created_at 				= $fechaHora;
      $peso = ""; if (isset($request->peso)); $peso = str_replace(",",".",$request->peso);
      $largo = ""; if (isset($request->largo)); $largo = str_replace(",",".",$request->largo);
      $ancho = ""; if (isset($request->ancho)); $ancho = str_replace(",",".",$request->ancho);
      $altura = ""; if (isset($request->altura)); $altura = str_replace(",",".",$request->altura);
      $valor = ""; if (isset($request->valor)); $valor = str_replace(",",".",$request->valor);
      //Datos Envio
      $envio->id_estado = 1; // envio
      $envio->id_user = Auth::user()->id;
      $envio->peso = $peso;
      $envio->largo = $largo;
      $envio->ancho = $ancho;
      $envio->altura = $altura;
      $envio->valor = $valor;
      $envio->cantidad = 1;
      $envio->tipo_producto = $request->tipo_producto;
      $envio->user_source_id = Auth::user()->id;
      $envio->tipo_entrega = $request->tipoDestino;
      $envio->logistica = $logistica;
      $envio->save();


      $origen_envio = array(
        "provincia_origen" => $request->origen_provincia,
        "localidad_origen" => $request->origen_localidad,
        "sucursal_origen" => $request->origen_sucursal,
        "logistica" => $logistica
      );

      $flagF5 = true;

      return $this->cargaEnvio($request,$origen_envio);
      //return redirect('/envio');
    }
    else {
      return redirect('/app');
    }
  }

  public function envioMasivo()
  {
    $envios = $this->getEnvios(6);
    $salida = self::makeTableEnvios2($envios,"","ENVIOS_MASIVOS");
    $goback = "dashboard";
    $gobacktxt = "Volver";
    return view('envio.envios_masivos', [
      'tabla_envios' => $salida,
      'cant_envios' => COUNT($envios),
      'modals' => $this->getModals(0,["size"=>"LARGE"]),
      'goback' => $goback,
      'gobacktxt' => $gobacktxt
    ]);
  }

  public function getMovimientosEnvio(Request $request)
  {
    if(Auth::user()){
      $usu_id = Auth::id();
      $objCom = new comunesController();
      $usuarioPadre = $objCom->devolverPadre();
      $eltn = "";
      $perror = "0";
      $pmsg = "";

      $datos = DB::table('envios')->where([['id_user','=',$usu_id],['id','=', $request->id]])->get();
      if ( (COUNT($datos) > 0) && (isset($datos[0]->tn)) ){
        $eltn = $datos[0]->tn;
      } else 	{
        //SI NO TRAJO DATOS, PUEDE SER UN ENVIO DEL HIJO Y NO DEL PADRE

        //TOMO EL ID DE ENVIO SIN FILTRAR POR USER_ID
        $tenvios = DB::table('envios')->where([['id','=', $request->id]])->get();
        if ( (COUNT($tenvios) > 0) && (isset($tenvios[0]->id_user)) ){

          //POSIBLE ID DE HIJO CANDIDATO
          $id_del_hijo = $tenvios[0]->id_user;

          $id_del_padre = "";
          $tusuarios = DB::table('users')->where([['id','=', $id_del_hijo]])->get();
          if ( (COUNT($tusuarios) > 0) && (isset($tusuarios[0]->user_id)) ){
            //POSIBLE CANDIDATO DE USUARIO PADRE
            $id_del_padre = $tusuarios[0]->user_id;
          }

          //SI EL PADRE CANDIDATO ES IGUAL AL HIJO ENTONCES TOMAMOS EL TN
          if ($id_del_padre == $usu_id){
            $eltn = $tenvios[0]->tn;
          } else {
            $perror = "1";
            $pmsg = "Hubo un error al consultar el movimiento, intentelo nuevamente.";
          }
        } else 	{
          $perror = "1";
          $pmsg = "Hubo un error al consultar el movimiento, intentelo nuevamente.";
        }
      }
      if ($eltn == "" && $perror == "0"){
        $perror = "1";
        $pmsg = "Hubo un error al consultar el envio, intentelo nuevamente.";
      }

      if ($perror == "1"){
        echo '{"error":"' . $perror . '","msg":"' . $pmsg . '","movimientos":"","tn":""}';
      } else 	{

        $cliente = $usuarioPadre->extradata->nroCliente;
        $qsql = "EXEC [dbo].[WCP_SP_CLIENTETT_X_TN] @vPIE_TN = '".$eltn."'";
        $data = DB::connection('ecom')->select($qsql);
        if($data[0]->Msg=='OK'){
          $cliente=$data[0]->CLIENTETT;
        }
        $datos = array( 'idCliente' =>  $cliente , 'tn' =>  $eltn );
        $ws = new WSController();
        //$entidad = '[{"FECHA":"31-08-2016 15:11","PLANTA":"MENDOZA",     "HISTORIA":"INTENTO DE ENTREGA","ESTADO":"EN ESPERA EN SUCURSAL"},{"FECHA":"30-08-2016 10:08","PLANTA":"CDP MENDOZA","HISTORIA":"EN PROCESO DE CLASIFICACION","ESTADO":""},{"FECHA":"30-08-2016 09:10","PLANTA":"CDP MENDOZA","HISTORIA":"LLEGADA AL CENTRO DE PROCESAMIENTO","ESTADO":""},{"FECHA":"30-08-2016 22:20","PLANTA":"CTP BUENOS AIRES","HISTORIA":"EN PROCESO DE CLASIFICACION","ESTADO":""},{"FECHA":"29-08-2016 03:33","PLANTA":"CTP BUENOS AIRES","HISTORIA":"LLEGADA AL CENTRO DE PROCESAMIENTO","ESTADO":""},{"FECHA":"29-08-2016 12:45","PLANTA":"ALMIRANTE BROWN (ADROGUE)","HISTORIA":"EN PROCESO DE CLASIFICACION","ESTADO":""},{"FECHA":"29-08-2016 11:41","PLANTA":"ALMIRANTE BROWN (ADROGUE)","HISTORIA":"REPESAJE","ESTADO":""},{"FECHA":"29-08-2016 11:33","PLANTA":"ALMIRANTE BROWN (ADROGUE)","HISTORIA":"INGRESO AL CORREO","ESTADO":""},{"FECHA":"27-08-2016 01:10","PLANTA":"CORREO ARGENTINO",         "HISTORIA":"PREIMPOSICION","ESTADO":""} ]';
        $entidad = '';
        $arreglo = "";
        // Obtengo URL
        $url = WSController::getWS('consultarHistorial');
        $result = $ws->clientMetodPost($url, $datos, $request);
        $resultArray = json_decode($result);

        if(isset($resultArray->cod)){
          $perror = $resultArray->cod;
          $pmsg = $resultArray->msg;
          if (isset($resultArray->entity)){
            $entidad = $resultArray->entity;
            $res2 = json_decode($entidad);
            $movimientos = $res2->Item->eventos;
            $arreglo = "[ ";
            for ($i=0;$i<COUNT($movimientos);$i++){
              $fecha = $movimientos[$i]->fecha; $fecha = str_replace('"',"",$fecha); $fecha = str_replace("'","",$fecha);
              $planta = $movimientos[$i]->planta; $planta = str_replace('"',"",$planta); $planta = str_replace("'","",$planta);
              $historia = $movimientos[$i]->evento; $historia = str_replace('"',"",$historia); $historia = str_replace("'","",$historia);
              $estado = $movimientos[$i]->estado; $estado = str_replace('"',"",$estado); $estado = str_replace("'","",$estado);
              $arreglo .= '{"fecha":"' . $fecha . '","planta":"' . $planta . '","historia":"' . $historia . '","estado":"' . $estado . '"},';
            }
            $arreglo = substr($arreglo,0,strlen($arreglo)-1);
            $arreglo .= "]";
          }

        }else{
          $perror = "1";
          $pmsg = "Se ha producido un error. Por favor, espere unos minutos para volver a intentar";
          $objCom->auditar($request,$usu_id, "created","EnviosController\\getMovimientosEnvio",'{"msg":"' . $pmsg . '","idCliente":"' . $usuario->cliente . '","tn":"'. $eltn . '"}');
        }
        $arreglo = str_replace('"',"'",$arreglo);
        $arreglo = str_replace("\\","",$arreglo);
        $arreglo = str_replace("\n","",$arreglo);
        $arreglo = str_replace("\r","",$arreglo);
        echo '{"error":"' . $perror . '","msg":"' . $pmsg . '","movimientos":"' . $arreglo .  '","tn":"' . $eltn . '"}';

      }
    }else{
      echo '{"error":"2","msg":"Debe iniciar sesi&oacute;n nuevamente.","movimientos":""}';
    }
  }

  public function cancelarEnvio(Request $request)
  {
    if ( Auth::user() ){

      $usu_id = Auth::id();
      $datosEnv = DB::table('envios')->where('id', '=', $request->ids)->get();

      if (COUNT($datosEnv) == 0){
        echo '{"error":"1","msg":"Env&iacute;o no encontrado."}';
      }	else	{
        $objCom = new comunesController();
        //CONTROLO QUE EL ENVIO SEA MIO O DE MI HIJO.
        $esNuestroEnvio = false; //1.0.3

        //SI EL ID DE USUARIO DEL ENVIO ES MI HIJO LO COMPRUEBO
        if ($objCom->esMiHijo($datosEnv[0]->id_user)){
          $esNuestroEnvio = true; //LO QUE ESTOY POR CANCELAR NO ES MIO SINO DE MI HIJO.
        } else if ($datosEnv[0]->id_user == $usu_id){
          $esNuestroEnvio = true; //SI NO ERA DE MI HIJO CONTROLO QUE SEA MIO.
        }

        if ($esNuestroEnvio==false){
          //EL ENVIO NO ERA MIO Y EL USER ID DEL ENVIO NO ES MI HIJO.
          echo '{"error":"1","msg":"El envío solo puede ser cancelado desde la cuenta que realizo el pago."}';
        } else 	{
          //1.1.0
          $objRepo = new EnviosRepositorioController();
          $escancelable = $objRepo->esCancelable($datosEnv[0]->tn);

          if ($escancelable == false){
            //1.1.0
            echo '{"error":"1","msg":"No es posible cancelar este env&iacute;o."}';
          } else 	{
            $ws = new WSController();
            $usuarioPadre = $objCom->devolverPadre();
            $idCliente = $usuarioPadre->extradata->nroCliente;
            $datos = array( 'idCliente' => $idCliente , 'tn' => $datosEnv[0]->tn);
            // Obtengo URL
            $url = WSController::getWS('cancelarEnvio');
            $result = $ws->clientMetodPost($url, $datos);
            $resultArray = json_decode($result);

            if( (isset($resultArray->cod)) && (strtoupper($resultArray->cod) == '0') ){
              $ids = $objCom->treatStr($request->ids);
              $objCom->auditar($request,$usu_id, "created","EnviosController\\cancelarEnvio",'{"estadows":"cancelado","id":"'. $ids . '"}');
              //CAMBIO EL ESTADO DEL ENVIO
              $mensajeOK = '';

              //SI ES UN ENVIO DE UN HIJO MIO, ENTONCES EN EL SP DE CANCELAR LE PASO SU USU_ID SINO PASO EL MIO.
              $paramUsu = $usu_id;
              if ($objCom->esMiHijo($datosEnv[0]->id_user)){
                $paramUsu = $datosEnv[0]->id_user;
              }
              $rescan = DB::select("exec dbo.WEB_ENVIOS_CANCELA " . $paramUsu . ", '" . $ids . "'");
              if ( (!isset($rescan[0]->ERROR)) || ($rescan[0]->ERROR == "1") ){
                $msg = (isset($rescan[0]->MSG))?$rescan[0]->MSG:"Error al modificar el estado a cancelado";
                $mensajeOK = $msg;
                $objCom->auditar($request,$usu_id, "created","EnviosController\\cancelarEnvio\\dbo.WEB_ENVIOS_CANCELA",'{"msg":"' . $msg . '","id":"'. $ids . '"}');
                echo '{"error":"1","msg":"'. $mensajeOK . '  "}';
              }else{
                if(isset($resultArray->entity)){
                  $mensajeOK = $resultArray->entity->respuesta;
                  //echo '{"error":"0","msg":"'.$rescan[0]->MSG. ' ' . $mensajeOK . '  "}'; // 1.0.9 - Por pedido de SKOL se saca el mensaje
                  echo '{"error":"0","msg":"'.$rescan[0]->MSG. '. "}';
                }else{
                  echo '{"error":"1","msg":" Error en el proceso, comunicate con el administrador "}';
                }
              }
            }else{
              echo '{"error":"1","msg":"Se ha producido un error. Por favor, espere unos minutos para volver a intentar '. $resultArray->msg .'" }';
              $objCom->auditar($request,$usu_id, "created","EnviosController\\cancelarEnvio",'{"estadows":"' . $resultArray->msg . '","id":"'. $request->ids . '"}');
            }

          }
        }
      }
    } else	{
      echo '{"error":"1","msg":"Error, inicie sesi&oacute;n nuevamente en el sistema."}';
    }
  }

  public function cancelarEnvioView()
  {
    $envios = MisEnviosController::getEnvios();
    $salida = self::makeTableEnvios2($envios,"","CANCELACIONES");
    return view('envio.cancelacion', [
      'tabla_envios' => $salida,
      'cant_envios' => COUNT($envios),
      'modals' => $this->getModals()
    ]);
  }

  public function deleteEnvios(Request $request)
  {
    $usu_id = Auth::id();
    if (!isset($usu_id)){
      echo '{"error":"1","msg":"Error, ingrese nuevamente al sistema."}';
    } else {
      $usu_id = Auth::id();
      $ids = $request->ids;
      $salida = "";
      $cantidad = "0";
      $datos = DB::select("exec dbo.[WEB_ENVIOS_ELIMINA] " . $usu_id . ", '" . $ids . "' ");
      echo '{"error":"'.$datos[0]->ERROR.'","msg":"'.$datos[0]->MSG.'"}';
    }
  }

  public function archivaEnvios(Request $request)
  {
    $usu_id = Auth::id();
    if (!isset($usu_id)){
      echo '{"error":"1","msg":"Error, ingrese nuevamente al sistema."}';
    } else {
      $usu_id = Auth::id();
      $ids = $request->ids;
      $salida = "";
      $cantidad = "0";
      $datos = DB::select("exec dbo.[WEB_ENVIOS_ARCHIVA] " . $usu_id . ", '" . $ids . "' ");
      echo '{"error":"'.$datos[0]->ERROR.'","msg":"'.$datos[0]->MSG.'"}';
    }
  }

  public function activaEnvios(Request $request)
  {
    $usu_id = Auth::id();
    if (!isset($usu_id)){
      echo '{"error":"1","msg":"Parece haber un error, ingresÃ¡ nuevamente al sistema."}';
    } else {
      $usu_id = Auth::id();
      $ids = $request->ids;
      $salida = "";
      $cantidad = "0";
      $datos = DB::select("exec dbo.[WEB_ENVIOS_ACTIVA] " . $usu_id . ", '" . $ids . "' ");
      echo '{"error":"'.$datos[0]->ERROR.'","msg":"'.$datos[0]->MSG.'"}';
    }
  }

  public function getModals($fade = "", $extradata = "")
  {
    $objCom = new comunesController();
    return $objCom->getModals($fade, $extradata);
  }

  public function makeTableEnvios2($envios = null, $estado = 'ALL', $formulario = "", $request = null)
  {
    if( $envios === null ){
      $envios = MisEnviosController::getEnvios($estado);
    }

    $recoleccion = '';
    /* Cambio para saber si es Pickup */
    $usu_id = Auth::id();
    $pickup = Domicilios::where([
      ['USU_ID','=',$usu_id],
      ['ACTIVO','=', 1]
    ])
      ->whereIn('TIPO_DOMICILIO', [2])
      ->limit(1)
      ->get();


//    $pickUPController = new PickUPController();
//    $datosPickup = $pickUPController->novedadesPickup($request);
//
//    $pickupActualizado	= json_decode($datosPickup);

      $pickupActualizado = Session::get('resultArray');

    if(isset($pickup) && COUNT($pickup) > 0 ){
      if(isset($pickupActualizado->msg) && $pickupActualizado->msg == 'ACE'){
        $recoleccion = 'Pickup - ';
      }
    }

    $sucursalesController = new SucursalesController();

    //dd($sucursalesController->provincias(),$envios,$formulario,$recoleccion);

    //dd($formulario);

    switch($formulario){
      case "VALIDA_PREIMPOSICION":
        return view('mcr.tabla_envios_carga', [
          'provincias' => $sucursalesController->provincias(),
          'envios' => $envios,
          'formulario' => $formulario,
          'origen_provincia' => '',
          'origen_sucursal' => '',
          'pickup' => $recoleccion
        ]);

      case 'OFICIOS':
        return view('oficios.tabla_envios_carga', [
          'provincias' => $sucursalesController->provincias(),
          'envios' => $envios,
          'formulario' => $formulario,
        ]);

      case 'TELEGRAMA':
        return view('telegrama.tabla_envios_carga', [
          'provincias' => $sucursalesController->provincias(),
          'envios' => $envios,
          'formulario' => $formulario,
        ]);

      case 'ENVIOS_ERRONEOS':
        return view('envio.tabla_envios_carga_erroneos', [
          'provincias' => $sucursalesController->provincias(),
          'envios' => $envios,
          'formulario' => $formulario,
        ]);

      default:
        return view('envio.tabla_envios', [
          'provincias' => $sucursalesController->provincias(),
          'envios' => $envios,
          'formulario' => $formulario,
        ]);

    }
  }

  public static function conseguirTotalizado($tipo='todos')
  {
    /*switch ($tipo) {
			case 'todos' :*/
    $usuario_id=Auth::user()->id;

    $msg_barra = '';
    $msg_linea = '';
    $msg_torta = '';
    /********** obtengo totales pedidos para graficar lÃ­nea ***************/
    $graficar_iguales_linea= 0;
    $fecha_desde='01/01/' . date('Y'); //date('Y/m/d', strtotime('-3 month'));
    $fecha_desde=date('Y/m/d',strtotime('last month'));
    $fecha_hasta=date('Y/m/d'); //hoy
    /*$sql="exec dbo.[CONSEGUIR_TOTALES_PEDIDOS] @fecha_desde='$fecha_desde' , @fecha_hasta='$fecha_hasta' , @usuario_id=$usuario_id ";
				$arrmontos=DB::select($sql);*/
    $objCom = new comunesController();
    $consultarSaldo = WSController::getWS('consultarSaldo');
    $url = $consultarSaldo;
    $clienteWS = new WSController();
    $usuarioPadre = $objCom->devolverPadre();
    $acum=0;
    $arrmontos = array();
    $arrM=array();
    $acumuladosem=0;
    $presemana="";
    $preanio="";
    if (isset($usuarioPadre->extradata->nroCliente) && $usuarioPadre->extradata->nroCliente != ""){
      $nroCliente = $usuarioPadre->extradata->nroCliente;
      $datos = 	[
        "nroCliente" => $nroCliente
        ,"fechaDesde" => date('Y-m-d',strtotime('today - 30 days'))
        ,"fechaHasta" => date('Y-m-d')
      ];
      $json = $clienteWS->clientMetod($url, $datos, "POST");
      $saldoJson = json_decode($json, true);
      if (isset($saldoJson["cod"])){
        $error = $saldoJson["cod"];
        $error = "0"; ////
        if ($error == "0"){
          $msg = "OK";
          if (isset($saldoJson['entity'])) {
            $res = $saldoJson["entity"];
            $res_movimiento = $res["movimientos"];
            if (COUNT($res_movimiento) > 0){
              for ($i=0;$i<COUNT($res_movimiento);$i++){
                $obj = new \stdClass();
                $obj->fecha = $objCom->treatStrDate($res_movimiento[$i]["fechaEntrada"], "AAAAMMDD", "DD/MM/AAAA") ;
                if (substr($res_movimiento[$i]["importe"],-1) == '-')
                  $signomov = '-';
                else
                  $signomov = '';
                $valor = ($signomov . (float) $res_movimiento[$i]["importe"]); //el cast quita si viene el signo detrÃ¡s!
                $acum += $valor;
                $obj->monto = $acum;
                $obj->tipoMovimiento = $res_movimiento[$i]["tipoMovimiento"];
                $fechamov = DateTime::createFromFormat('d/m/Y',$obj->fecha);
                $obj->mes = date_format($fechamov,'m');
                $obj->anio = date_format($fechamov,'Y');
                $obj->dia =  date_format($fechamov,'d');
                $arrmontos[] = $obj;
                $obj->semanaAnio = date_format($fechamov,'W');
                if ($i==0) $presemana= $obj->semanaAnio;
                if ($presemana != $obj->semanaAnio || $preanio != $obj->anio){
                  $arrM[$presemana] = [$preanio,$acumuladosem];
                  $presemana = $obj->semanaAnio;
                  $preanio = $obj->anio;
                  //$acumuladosem =0;
                }
                $acumuladosem += $valor;
                $arrM[$obj->semanaAnio] =[$obj->anio,$acumuladosem];
              }
              //  si saliÃ³ del bucle no asigno el Ãºltimo acumulado
            } else {
              //$salida = "<span class='spInfoMsg' >No poseÃ©s movimientos para ese rango de fechas</span>";
            }
          }
        }
      } else {
        $msg_linea='GrÃ¡fica saldo: OcurriÃ³ un error de WS.';
      }
      $valores_linea_comas='';
      $etiquetas_linea_comas='';
      $arrmeses=[ "Enero","Febrero","Marzo","Abril","Mayo","Junio","Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre"];
      if (count($arrM)>0 ){
        $arrvalores=Array();
        $arrtiempo=Array();
        $preEtiqueta='';
        /*$muchosmontos=count($arrmontos)>10;*/
        foreach ($arrM as $key => $valor){
          $arrvalores[]=$valor[1] ;
          $fe = new DateTime();
          $etiqueta = '"'.  $fe->setISODate($valor[0],$key,1)->format('d/m/Y') . "-" .  $fe->setISODate($valor[0],$key,7)->format('d/m/Y')  .'"';    //$valor->etiqueta; //'"' .  $valor->dia . '/' . $arrmeses[$valor->mes - 1] . '/' . $valor->anio . '"';
          $arrtiempo[]=$etiqueta;
        }
        $valores_linea_comas = implode(',' , $arrvalores);
        $etiquetas_linea_comas =  implode (',', $arrtiempo);
        // linea no grafica si es un Ãºnico valor entonces fuerzo uno al principio
        if ( count($arrM)==1 ) {
          $valores_linea_comas = '0,' . $valores_linea_comas;
          $etiquetas_linea_comas= ' "", ' . $etiquetas_linea_comas;
        }
        // la por...de graph.js si recibe valores iguales no los grafica entonces tengo que modificar parÃ¡metros del plugin en la vista
        $arrV= explode(',',$valores_linea_comas);
        $valorprevio= $arrV[0];
        foreach ($arrV as $valor){
          if ($valor != $valorprevio){
            $graficar_iguales_linea=0;
            break;
          } else  {
            $graficar_iguales_linea= $valor - (3) ; //guardo en el flag el valor para que no grafique un valor del seteo el graph.js
          }
        }
      } else {
        $valores_linea_comas = '0,0';
        $etiquetas_linea_comas = ' "-" , "' . $arrmeses[date('m')-1] . '/' . date('Y') . '" ';
        $graficar_iguales_linea = -1;
      }
      /********* obtengo cantidad de envios para graficar barras*************/
      $valores_barra_comas='';
      $etiquetas_barra_comas='';
      $descontar_semanas = -4; //hardcode de la Ãºltima semana
      /*$sql = "exec dbo.[CONSEGUIR_CANTIDAD_ENVIOS]  @descontar_semanas=$descontar_semanas  ,  @usuario_id=$usuario_id ";
					$arrcantpedidos = DB::select($sql);*/
      //$clienteWS = new WSController();
      //$usuarioPadre = $objCom->devolverPadre();
      //$nroCliente = $usuarioPadre->extradata->nroCliente;
      $arrcantpedidos = Array();
      $semanaactual = date('W');
      for ($i=$semanaactual + $descontar_semanas; $i <= $semanaactual ; $i++){
        $fd = New DateTime();
        $fh = new DateTime();
        $fd->setISODate(date('Y'),$i,1);
        $fh->setISODate(date('Y'),$i,7);
        $datosWS = [
          "nroCliente" => $nroCliente
          ,"fechaDesde" => date_format($fd,'Y-m-d')
          ,"fechaHasta" => date_format($fh,'Y-m-d')
        ];
        //echo "datosws";dump($datosWS);
        $consultarFacturas = WSController::getWS('consultarFacturas');
        $url = $consultarFacturas;
        $comprobantes = new WSController();
        $json = $clienteWS->clientMetod($url, $datosWS, "POST");
        //echo "ws";dump($json);
        $arrjsonComprob =json_decode($json,true);
        if (isset($arrjsonComprob) && $arrjsonComprob['cod'] == '0' && isset($arrjsonComprob['entity'])) {
          //dump('trae',$arrjsonComprob);
          $obj = new \stdClass();
          $obj->anio = $fd->format('Y');
          $obj->semana = $fd->format('W');
          if (isset($arrjsonComprob['entity']['facturas'])) {
            $obj->cantidad = count($arrjsonComprob['entity']['facturas']);
            //dump('llamadas',$arrjsonComprob['entity']['facturas']);
          } else
            $obj->cantidad =0;
          $arrcantpedidos[] = $obj;
        } else {
          $msg_barra='GrÃ¡fica envÃ­os efectuados: OcurriÃ³ un error de WS.';
          $arrcantpedidos = array();
          break;
        }
      }
      $cantmax=0;
      if ( count($arrcantpedidos) > 0 ){
        $fd = New DateTime();
        $fh = New DateTime();
        $arrvalores = Array();
        $arrcols = Array();
        for ( $i = $semanaactual - abs($descontar_semanas) ; $i <= $semanaactual  ; $i++ ){
          $fd = $fd->setISODate(date('Y'),$i,1);
          $fh = $fh->setISODate(date('Y'),$i,7);
          $arrcols['anio'] = $fd->format('Y');
          $arrcols['semana'] = $fd->format('W');
          $arrcols['cantidad'] = 0;
          $desde = $fd->format('d');
          if ($fd->format('m') != $fh->format('m'))	$desde .= '/' . $fd->format('m');
          if ($fd->format('Y') != $fh->format('Y'))	$desde .= '/' . $fd->format('y');
          $arrcols['texto'] = $desde . " âˆ¼ " . $fh->format('d/m/Y') ;
          $arrvalores["{$arrcols['anio']}-{$arrcols['semana']}"]=$arrcols;
        }
        foreach ($arrcantpedidos as $registro){
          $arrvalores["{$registro->anio}-{$registro->semana}"]['cantidad'] = $registro->cantidad;
        }
        $valores_barra_comas='';
        $etiquetas_barra_comas='';
        foreach ($arrvalores as $clave => $col){
          $valores_barra_comas .=  "{$col['cantidad']},";
          $etiquetas_barra_comas .= '"' . $col['texto'] . '",';
          if ($col['cantidad'] > $cantmax){
            $cantmax = $col['cantidad'];
          }
        }
        $valores_barra_comas = substr($valores_barra_comas, 0 ,-1);
        $etiquetas_barra_comas = substr($etiquetas_barra_comas, 0, -1);
      } else {
        $fd = New DateTime();
        $fh = New DateTime();
        $semanaactual = date('W');
        $fd =  $fd->setISODate(date('Y'),$semanaactual,1) ;
        $fh =  $fh->setISODate(date('Y'),$semanaactual,7) ;
        $valores_barra_comas='0';
        $etiquetas_barra_comas= ' "' . $fd->format('d') . ' - ' . $fh->format('d/m/Y') . '" ';
      }
      /***********       grafica  torta     *********/
      $fecha_desde=date('m/d/Y',strtotime('-6 month'));
      $sql="exec dbo.[CONSEGUIR_CANTIDAD_ESTADOS_ENVIOS] @fecha_desde='$fecha_desde' , @usuario_id=$usuario_id ";
      $arrporcentajes = DB::select($sql);
      $porcentajestr = '';
      $htmlvalores = '';
      if (count($arrporcentajes) > 0) {
        $colores= Array(1=>'#8395B7',2 => '#78B46A  ', 3 => '#4acab4', 4=> '#ff8dee', 5=> '#92C9E0', 6=> '#E6A86C', 7 => '#B25048', 8=> '#B1B1B1', 9=> '#CF7C2A',10=>'#D4A3C2',11=>'#D1D16B',12=>'#BFBFBF');
        $c=0;
        $totalcantidad = 0;
        foreach ($arrporcentajes as $valor){
          $porcentajestr .= "{ value:{$valor->cantidad} , color: '{$colores[$valor->id]}' },";
          $totalcantidad += $valor->cantidad;
          $c++;
        }
        $c=0;
        foreach ($arrporcentajes as $valor){
          $cantidad = sprintf('%01.1f',$valor->cantidad / $totalcantidad * 100);
          $htmlvalores .= "<span class='td_etiquetas_torta' style='background-color:{$colores[$valor->id]};  '>{$valor->descripcion}  {$cantidad}%</span> ";
          $c++;
        }
        $porcentajestr =substr($porcentajestr,0,-1);
        $htmlvalores="<p style='margin:0 auto; margin-bottom:15px;' >$htmlvalores</p>";
        //return view('graficos', ['valorestortastr'=>$porcentajestr, 'etiquetastortastr' =>$htmlvalores ,'cantidad_maxima' => $cantmax, 'valoreslineastr' => $valores_linea_comas , 'etiquetaslineastr' => $etiquetas_linea_comas , 'valoresbarrastr' => $valores_barra_comas , 'etiquetasbarrastr' => $etiquetas_barra_comas ] );
      } else {
        $porcentajestr ='{value: 1, color: "#bbb" }';
        $htmlvalores = "<span class='td_etiquetas_torta' style='background-color:#bbb;  '> no hay estados </span> ";
        $htmlvalores = "<p style='margin:0 auto; margin-bottom:15px;' >$htmlvalores</p>";
      }
      return view('graficos', ['mensaje_torta'=>$msg_torta, 'mensaje_linea'=>$msg_linea,'mensaje_barra'=>$msg_barra,'graficar_iguales_linea' => $graficar_iguales_linea, 'valorestortastr'=>$porcentajestr, 'etiquetastortastr' =>$htmlvalores ,'cantidad_maxima' => $cantmax, 'valoreslineastr' => $valores_linea_comas , 'etiquetaslineastr' => $etiquetas_linea_comas , 'valoresbarrastr' => $valores_barra_comas , 'etiquetasbarrastr' => $etiquetas_barra_comas ] );
    }
    /*break;
		}*/
  }

  public function traerEnvio(Request $request)
  {
    // dd($request);
    $envio = array();
    if( Auth::user()){
      $envio = Envios::where('id', $request->id)->where( 'id_user', Auth::user()->id  )->get();
    }
    $envio2 = $envio[0]['attributes'];
    /*$envio2['largo'] = number_format($envio2['largo'],2,',','');
    $envio2['altura'] = number_format($envio2['altura'],2,',','');
    $envio2['ancho'] = number_format($envio2['ancho'],2,',','');
    */$envio2['valor'] = number_format($envio2['valor'],2,',','');
    return  $envio2;
  }

  public function actualizarEnvio(Request $request, $id)
  {
    $objCom = new comunesController();
    $usuarioPadre = $objCom->devolverDomicilioPadre();

    if($usuarioPadre != null){
      $usuarioAdicional = Auth::user()->id;
    }else{
      $usuarioAdicional = $usuarioPadre->extradata->id;
    }

    $datos = array();
    $datos[0] = $usuarioPadre->extradata;
    try	{
      $rules = $this->getRulesEnvio($request,"UPDATE");
      //dd($request->all(), $rules);
      $validator = Validator::make($request->all(), $rules);
      if ($validator->fails()) {
        $mensajes = $validator->errors()->all();
        $msg = "";
        for ($i=0;$i<COUNT($mensajes);$i++){
          $msg .= $mensajes[$i] . "<br>";
        }

        $msg =  str_replace("'","",$msg);
        $msg =  str_replace('"',"",$msg);

        return json_encode(array('error' => 1, 'msg' => 'Error al modificar el env&iacute;o<br>' . $msg ));

      }
      else {
        $mensaje = $this->getValidacionTolerancias($request, "UPDATE");

        if ($objCom->isValidAZaz09($request->destino_localidad) != true){
          return json_encode(array('error' => 1, 'msg' => 'Error al modificar el env&iacute;o<br>Debe ingresar letras y numeros para la localidad<br>' ));
        }
        else if ($mensaje != "") {
          $mensaje =  str_replace("'","",$mensaje);
          $mensaje =  str_replace('"',"",$mensaje);
          return json_encode(array('error' => 1, 'msg' => 'Error al modificar el env&iacute;o<br>' . $mensaje ));
        }
        else {
          $cp_destino = $request->postalDestino;

          // if($request->retiraensucu == "S"){
          // 	$cp_destino = "";
          // }
          // elseif($request->retiraensucu == "L"){
          // 	$cp_destino = "";

          // } else 	{

          // 	$sucursalesController = new SucursalesController;
          // 	$pPROV = $request->destino_provincia;
          // 	$ressucu = $sucursalesController->validaCPByProv($pPROV, $cp_destino);
          // 	if ($ressucu["cod"] == "1"){
          // 		$CE = "";
          // 		if (isset($ressucu["CE"])){
          // 			$CE = $ressucu["CE"];
          // 		}
          // 		return json_encode(array('error' => 1, 'msg' => 'Cod. postal incorrecto.', 'CE' => $CE));
          // 	}
          // }

          $envio = new \stdClass();
          $datosAdicionales = new datosAdicController($usuarioAdicional);
          $datosAdicional=$datosAdicionales->traerDatos();


          //Origen
          if($request->check_pickup == 'si'){
            $envio->origen_provincia_cotiza = $request->origenPickup;
            $envio->origen_sucursal_cotiza = null;
            $envio->origen_provincia = $request->origenPickup;
            $envio->origen_sucursal = $datosAdicional[0]->origen_sucursal;
          }else{
            $envio->origen_provincia_cotiza = $request->input_origen_provincia;
            $envio->origen_sucursal_cotiza = $request->input_origen_sucursal;
            $envio->origen_provincia = $request->input_origen_provincia;
            $envio->origen_sucursal = $request->input_origen_sucursal;
          }

          if(isset($request->origen_nombre)) $envio->origen_nombre = $request->origen_nombre;

          // if(isset($request->origen_sucursal)) $envio->origen_sucursal = $request->origen_sucursal;
          $envio->origen_cp_cotiza = $request->postalOrigen;
          $envio->origen_cp = $request->postalOrigen;
          //Destino
          if(isset($request->destino_nombre)) $envio->destino_nombre = $request->destino_nombre;
          if(isset($request->destino_provincia)) $envio->destino_provincia = $request->destino_provincia;
          if(isset($request->destino_localidad)) $envio->destino_localidad = $request->destino_localidad;


          if(isset($request->retiraensucu) && $request->retiraensucu == "L" && isset($request->destino_lockers))
            $envio->destino_sucursal = $request->destino_lockers;

          if(isset($request->destino_direccion)) $envio->destino_direccion = $request->destino_direccion;
          if(isset($request->destino_calle)) $envio->destino_calle = $request->destino_calle;
          if(isset($request->destino_altura)) $envio->destino_altura = $request->destino_altura;
          if(isset($request->destino_piso)) $envio->destino_piso = $request->destino_piso;
          if(isset($request->destino_departamento)) $envio->destino_departamento = $request->destino_departamento;
          if(isset($request->destino_observaciones)) $envio->destino_observaciones = $request->destino_observaciones;
          if(isset($request->destino_cod_area)) $envio->destino_cod_area = $request->destino_cod_area;
          if(isset($request->destino_cod_area_celular)) $envio->destino_cod_area_celular = $request->destino_cod_area_celular;
          if(isset($request->destino_telefono)) $envio->destino_telefono = $request->destino_telefono;
          if(isset($request->destino_celular)) $envio->destino_celular = $request->destino_celular;
          if(isset($request->destino_mail)) $envio->destino_mail = $request->destino_mail;
          // if(isset($request->destino_cp)) $envio->destino_cp = $cp_destino;
          $envio->destino_cp = $cp_destino;
          // if(isset($request->tipo_entrega)) $envio->tipo_entrega = $request->val_destino;
          $envio->tipo_entrega = $request->val_destino;
          if($request->val_destino == "sucursal"){
            $envio->destino_direccion = "";
            $envio->destino_calle = "";
            $envio->destino_altura = "";
            $envio->destino_piso = "";
            $envio->destino_departamento = "";
            $envio->destino_observaciones = "";
            if(isset($request->destino_sucursal)) $envio->destino_sucursal = $request->destino_sucursal;
          }elseif ($request->val_destino == "domicilio") {
            $envio->destino_sucursal = null;
          }

          $peso = ""; if (isset($request->peso)); $peso = str_replace(",",".",$request->peso);
          $largo = ""; if (isset($request->largo)); $largo = str_replace(",",".",$request->largo);
          $ancho = ""; if (isset($request->ancho)); $ancho = str_replace(",",".",$request->ancho);
          $altura = ""; if (isset($request->altura)); $altura = str_replace(",",".",$request->altura);
          $valor = ""; if (isset($request->valor)); $valor = str_replace(",",".",$request->valor);
          //Datos Envio
          $envio->peso = $peso;
          $envio->largo = $largo;
          $envio->ancho = $ancho;
          $envio->altura = $altura;
          $envio->valor = $valor;
          $envio->tipo_producto = $request->tipo_producto;
          $envio->user_source_id = Auth::user()->id;

          if( isset( $request->check_pickup ) && $request->check_pickup == 'si'){
            $envio->logistica = 'pickup';
          }
          else{
            $envio->logistica = 'drop_off';
          }

          //var_dump($envio);
          //die();

          //SI EL ENVIO ES DEL USUARIO LOGUEADO
          $envioUsu = Envios::where('id', $id)->where( 'id_user', Auth::user()->id  )->get();

          if (COUNT($envioUsu) > 0){
            Envios::whereId($id)->update((array)$envio);
          } else {
            return  json_encode(array('error' => 1, 'msg' => 'Error al modificar envio.' ));
          }
        }
      }
    }catch(Exception $e){
      //envio mails
      $user = '';
      if(	Auth::user()->id){
        $user = Auth::user();
        $usu_id = Auth::user()->id;
      }
      // guardar log e historial
      $objCom->auditar($request,$usu_id, "created","EnviosController\\actualizarEnvio",'Error al guardar modificaciones del envio: ' . $e->getMessage() );
      $error = 'Se produjo un error vuelva a intentarlo en unos minutos';
      $msg = "WS actualizarEnvio - Estado: ERROR  \n" ;
      $msg .=  $resultArray->msg . "\n";
      $msgLog = "WS actualizarEnvio - Estado: ERROR ". $resultArray->msg;
      $subj = "WS actualizarEnvio";
      $email = ParametroController::getParametro('MAIL_ERROR');
      $email_CC = ParametroController::getParametro('MAIL_ERROR_CC');
      CustomLogger::logError(38, $msgLog);
      //\Mail::to( $email )->cc( $email_CC )->send(new ErrorMail($user, $msg, $subj));
      return json_encode(array('error' => 1, 'msg' => 'Error al modificar envio. Vuelva a intentarlo en unos minutos' ));
    }
    return json_encode(array('error'=> 0 ,  'msg' =>''));
  }

  function controlaEnvios(Request $request)
  {

    //Valida si el usuario esta logueado
    $userController = new \App\Http\Controllers\UserController();
    if($userController->loginCheck() == false){
      return redirect('/logout');
    }

    //valida USUARIO
    if(	Auth::user()->id ){
      $estadoEnvio = EstadosEnviosController::getEstadoEnvioId( 'loaded' );
      $estadoEnvioEnProceso = EstadosEnviosController::getEstadoEnvioId( 'payment' );
      $envios = Envios::whereIn('id_estado', [$estadoEnvio, $estadoEnvioEnProceso])->where( 'id_user', Auth::user()->id  )->get();
      if(isset($envios[0])){
        $provOrig = SucursalesController::getProvinciaById($envios[0]->origen_provincia);
        $provDest = SucursalesController::getProvinciaById($envios[0]->destino_provincia);
        $locOrigen = SucursalesController::getLocalidadById($envios[0]->origen_provincia, $envios[0]->origen_localidad );
        $locDestino = SucursalesController::getLocalidadById($envios[0]->destino_provincia, $envios[0]->destino_localidad );
        return view('envio.controla_envios', [
          'provinciaOrig' => $provOrig['nombre'],
          'localidadOrig' => $locOrigen['nombre'],
          'provinciaDest' => $provDest['nombre'],
          'localidadDest' => $locDestino['nombre'],
          'modals' => $this->getModals()
        ]);
      }else{
        return redirect('/envio');
      }
    }else{
      return redirect('/');
    }
  }

  public static function duplicarEnvio(Request $r)
  {
    $objCom = new comunesController(); //1.0.8

    //Valida si el usuario esta logueado
    $userController = new \App\Http\Controllers\UserController();
    if($userController->loginCheck() == false){
      return redirect('/logout');
    }

    if (Auth::user()){
      $id = $r->id;
      $id_usuario = Auth::user()->id;
      if (! $id || ! $id_usuario) {
        return redirect('/');
      }
      $mensaje="";
      $rdup = DB::select("exec dbo.WEB_DUPLICAR_ENVIO @id=" . $objCom->treatStr($id) . ", @id_user=" . $objCom->treatStr($id_usuario));
      if ( ($rdup[0]->OK == "0" )) {
        $mensaje = $rdup[0]->MSG;
        return redirect('/mis-envios')->with('warning', $mensaje);
      } else {
        $mensaje = "Envío duplicado con Éxito";
        return redirect('/mis-envios')->with('status', $mensaje);
      }
    } else {
      return redirect('/app');
    }
  }

  private function getTipoProductos()
  {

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
    $tproductos = array();
    for ($i=0;$i<COUNT($res_productos);$i++){
      if (!isset($tproductos[$objCom->treatStr($res_productos[$i]->codigoProducto)])){
        $tproductos[$objCom->treatStr($res_productos[$i]->codigoProducto)] = $objCom->treatStr($res_productos[$i]->descripcionProd);
      }
    }
    return $tproductos;
  }

  public function consultarEnvio(Request $r)
  {
    if (Auth::user()){
      //DB::enableQueryLog();
      $id = $r->id;
      $id_usuario = Auth::user()->id;
      if (!$id || !$id_usuario) return redirect('/');
      $registros = DB::table('envios as e')->distinct()->select('e.*','e.id_user as id_user','e.tipo_producto as tpnombre','e.tipo_producto as tipo_producto','opr.PRO_NOMBRE as oprnombre','dpr.PRO_NOMBRE as dprnombre',
        'opr.PRO_NOMBRE as olcnombre', 'e.destino_localidad as dlcnombre', 'osu.SUC_NOMBRE as osunombre', 'dsu.SUC_NOMBRE as dsunombre', 'est.descripcion', 'e.logistica as logistica' )->
      join('TMP_PROVINCIA as opr','opr.PRO_CODIGO','=','e.origen_provincia','left outer')->join('TMP_PROVINCIA as dpr','dpr.PRO_CODIGO','=','e.destino_provincia','left outer')->
      join('TMP_SUCURSAL as osu','osu.SUC_CODIGO','=','e.origen_sucursal_cotiza', 'left outer')->join('TMP_SUCURSAL as dsu','dsu.SUC_CODIGO','=','e.destino_sucursal' , 'left outer')->
      join('estados_envios as est', 'est.id','=','e.id_estado', 'left outer')->where('e.id','=',$id)->get();

      $recoleccion = '';
      $pickup = Domicilios::where( [['USU_ID','=',$id_usuario],['ACTIVO','=', 1]] )->whereIn('TIPO_DOMICILIO', [2])->limit(1)->get();



      $pickUPController = new PickUPController();
      $datosPickup = $pickUPController->novedadesPickup($r);

      $pickupActualizado	= json_decode($datosPickup);

      if(isset($pickup) && COUNT($pickup) > 0 ){
        if(isset($pickupActualizado->msg) && ($pickupActualizado->msg == 'ACE'))
          $recoleccion = 'Pickup';
      }


      //var_dump($recoleccion);

      //dd(DB::getQueryLog());

      if (count($registros)>0 ){

        $objCom = new comunesController();
        //CONTROLO QUE EL ENVIO SEA MIO O DE MI HIJO.
        $esNuestroEnvio = false;

        //SI EL ID DE USUARIO DEL ENVIO ES MI HIJO LO COMPRUEBO
        if ($objCom->esMiHijo($registros[0]->id_user)){
          $esNuestroEnvio = true; //LO QUE ESTOY POR CANCELAR NO ES MIO SINO DE MI HIJO.
        } else if ($registros[0]->id_user == $id_usuario){
          $esNuestroEnvio = true; //SI NO ERA DE MI HIJO CONTROLO QUE SEA MIO.
        }
        if ($esNuestroEnvio == true){

          $productos = $this->getTipoProductos();
          $registros[0]->tpnombre = "";
          if (isset($productos[$registros[0]->tipo_producto])){
            $registros[0]->tpnombre = $productos[$registros[0]->tipo_producto];
            $registros[0]->recoleccion = $recoleccion;
          }
          $esPudo = (substr($registros[0]->origen_sucursal, 0, 3) == "999"); // kb-156 - add line.
          // if ( $esPudo ) { $registros[0]->osunombre = "RED PUDO"; } // kb-156 - add line, kb-166 - comment
          // kb-166 - add if
          if ( $esPudo ) {
            $locker_id = substr($registros[0]->origen_sucursal, 3);
            $dataLockerById = LockerPudoController::getLockerById($locker_id);
            $registros[0]->osunombre = $dataLockerById->data_parse->descripcion;
          }
          // kb-166 - end if.
          return $registros;

        } else 	{
          $obj = new \stdClass;
          $obj->error="Error no se puede ampliar detalles, intentÃ¡lo en unos minutos nuevamente.";
          return [$obj];
        }

      } else {
        $obj = new \stdClass;
        $obj->error="Error no se puede ampliar detalles, intentÃ¡lo en  unos minutos nuevamente";
        return [$obj];
      }
    }
  }

  public function datoAdicionalSucursal(Request $request)
  {
    $usu_id = Auth::id();

    //Valida si el usuario esta logueado
    $userController = new \App\Http\Controllers\UserController();

    if ( (!isset($usu_id)) || ($userController->loginCheck() == false) ){
      return redirect('logout');
    }
    else{
      $filtros = "";
      $id_usuario = Auth::user()->id;
      $filtros.= " @vid_user = ". $id_usuario." , ";
      $filtros.= " @vSUc_codigo_planta  = '". $request->envio_datoAdicional_sucursal."'";
      $modificar = DB::select( "exec dbo.JB_SP_WS_ACTUALIZAR_SUC_IMPO" . $filtros);
      return $this->cargaEnvio($request);
    }
  }

  public function verificarActivacion(Request $request)
  {
    $usu_id = Auth::id();

    //Valida si el usuario esta logueado
    $userController = new \App\Http\Controllers\UserController();

    if ( (!isset($usu_id)) || ($userController->loginCheck() == false) ){
      return redirect('logout');
    }else{
      $filtros = "";
      $id_usuario = Auth::user()->id;
      $objCom = new comunesController();
      $res_usr = $objCom->devolverPadreWS();
      if($res_usr->extradata->esPadre){
        $filtros.= " @idUsur = ". $id_usuario;
      }else{
        $filtros.= " @idUsur = ". $res_usr->id;
      }

      $consultar = DB::select( "exec dbo.SP_BUSCAR_ADC_ACTIVOTYT_USER" . $filtros);
      //print_r("exec dbo.SP_BUSCAR_ADC_ACTIVOTYT_USER" . $filtros);
      echo '{"verificar":"' . $consultar[0]->activarTYT . '"}';
    }
  }

  public function getRotulo(Request $request)
  {
    if( Auth::user()){
      $sessionToken = $request->session()->token();

      if (!is_string($sessionToken) || ! is_string($request->_token) || !hash_equals($sessionToken, $request->_token) ) {
        return redirect('/app');
      }
      else{
        $objCom = new comunesController();
        $ws     = new WSController();

        // Obtengo URL
        $url          = WSController::getWS('obtenerRotulo');
        $usu_id       = Auth::id();
        $usuarioPadre = $objCom->devolverPadre();
        $nroCliente   = $usuarioPadre->extradata->nroCliente;

        //Analizando request (armar lista de ID de envios segun sean uno o mas)
        $listENV = explode(':', $request->id);

        // Si es padre que vea a todos los hijos -- SPantaleo - 1.1.2
        //SI NO TIENE USU_ID, ES NULO, POR ENDE ES USUARIO PADRE
        $usuarioPadre = DB::table('users')->where('id', '=', $usu_id)->whereNull('user_id')->get();

        if (COUNT($usuarioPadre) > 0) {
          $usuariosHijos = DB::table('users')->where('user_id', '=', $usu_id)->get();
          $hijos         = array();

          foreach($usuariosHijos as $usuarioHijo){
            $hijos[]= $usuarioHijo->id;
          }

          $usuariosId = array_merge($hijos, array($usu_id));
          if (sizeof($listENV) == 1)
            $datoENVs = DB::table('envios')->whereIn( 'id_user', $usuariosId )->where([['id','=', $request->id]])->get();
          else $datoENVs = DB::table('envios')->whereIn( 'id_user', $usuariosId )->whereIn('id', $listENV);

        }
        else{
          if (sizeof($listENV) == 1)
            $datoENVs = DB::table('envios')->where([['id_user','=',$usu_id],['id','=', $request->id]])->get();
          else $datoENVs = DB::table('envios')->where([['id_user','=',$usu_id]])->whereIn('id', $listENV);
        }

        /*if  ( ( COUNT($datoENV) == 0 ) || (!isset($datoENV[0]->tn)) || (!isset($datoENV[0]->id_estado)) ){
 					   if (!isset($datoENV[0]->id_estado))
						     echo "Error al generar el rotulo, verifique el envio.";
					   else echo "Error al generar el rotulo.";
             */
        if ( ( COUNT($datoENVs) == 0 ) ) {
          echo "Error en generacion de rotulos";
        }
        else {
          ///------ BEGIN cicloEnvios - Ciclando envios segun rotulos pedidos (uno o mas)
          var_dump($datoENVs);
          die;
          foreach ($datoENVs as $datoENV) {
            if ( (!isset($datoENV[0]->tn)) || (!isset($datoENV[0]->id_estado)) ) {
              if (!isset($datoENV[0]->id_estado))
                echo "Error al generar el rotulo, verifique el envio (TN " . $datoENV[0]->tn . ")";
              else echo "Error al generar el rotulo para el envio (TN " . $datoENV[0]->tn . ")";
            }
            else {
              $id_estado  = $datoENV[0]->id_estado;
              $datoEstado = DB::table('estados_envios')->where([['id','=',$id_estado]])->get();

              if ( COUNT($datoEstado) == 0 ){
                echo "Error al generar el rotulo, verifique su estado. (TN " . $datoENV[0]->tn . ")";
              }
              else {
                $estado_codigo = $datoEstado[0]->estado;

                if (strtoupper($estado_codigo) == "CANCEL"){
                  echo "Error al generar el rotulo, verifique el estado del envio. (TN " . $datoENV[0]->tn . ")";
                }
                else {
                  $nroVendedor = $datoENV[0]->ven_codigo;
                  $nTN         = $datoENV[0]->tn;
                  $datos       = array("nroCliente" => $nroCliente, "nroVendedor" => $nroCliente, "nTN" => $nTN);
                  $result      = $ws->clientMetod($url, $datos, "POST");
                  $resrotulos  = json_decode($result);
                  var_dump($resrotulos);
                  die;

                  if (!isset($resrotulos->entity)){
                    echo "Error al generar el rotulo (contenido desconocido - TN " . $datoENV[0]->tn . ")";
                  }
                  elseif ( (!isset($resrotulos->msg)) || (strtoupper($resrotulos->msg) != 'OK') ){
                    echo 'Error al obtener el rotulo';
                  }
                  else	{
                    $rotulos = $resrotulos->entity;
                    $rotPDF[]= base64_decode($rotulos->fileBase64);
                  }
                }
              }
            }
          }
          ///------ END cicloEnvios

          if (sizeof($rotPDF) > 0) {
            header('Content-Type: application/pdf');
            echo $rotulo;
            die();
          }
        }
      }
    }
    else	{
      return redirect('/app');
    }
  }

  public function cancelarPickup(Request $request)
  {
    $datos = array(
      'idClient' => $request->cliente,
      'oferta' => $request->numero_oferta,
      'position' => $request->materialSAPPickUp,
      'nextPickUp' => $request->fechaProximoPickup
    );

    $ws = new WSController();
    // Obtengo URL
    $url = WSController::getWS('cancelPickUP');
    //dd($url);

    $result = $ws->clientMetodPost($url, $datos);
    $resultArray = json_decode($result);
    //dd($resultArray);

    if ( $resultArray->cod == 1){
      echo '{"error":"1","msg":"Pickup no encontrado."}';
    }
    else
    {
      $filtros = "@p_id_pedido = '".$request->id_pedido."'";
      $qsql = "exec dbo.[WEB_PICKUP_cancelacion_marca] ".$filtros;

      $pickups_array = DB::select($qsql);

      //dd($qsql, $filtros, $pickups_array);

      echo '{"error":"0","msg":"Pickup cancelado."}';
    }
  }

  //verificar si existen envios pendientes en MP
  public function llama_reenviar_grilla($usuario = null)
  {
    //dd('llama_reenviar_grilla', $usuario);

    if($usuario == ''){
      $filtros = "@pUSUARIO = null";
    } else {
      $filtros = "@pUSUARIO = '".$usuario."'";
    }

    $qsql = "exec dbo.[WEB_CONSULTA_MERCADOPAGO] ".$filtros;
    $results = DB::select($qsql);

    //dd($qsql, $results);

    foreach ($results as $result) {
      $this->reenviar_grilla($result);
    }

    return response()->json([
      'status' => 'ok'
    ]);
  }

  //grilla automatica
  public function reenviar_grilla($result)
  {
    //solo debo tomar un id
    $unico_id = strstr($result->id_pedido, ';', true);
    $ids = $unico_id == false ? $result->id_pedido : $unico_id;

    $qsql = "exec dbo.[WEB_PEDIDOS_ACTUALIZAR_SALDO] @pIDPEDIDO = '".$ids."'";
    $lista = DB::select($qsql);

    if($lista[0]->actualizar_saldo == '1'){
      $url = WSController::getWS('actualizarSaldo');
      $clienteWS = new WSController();

      $datos = array(
        "nroCliente" => $lista[0]->nrocliente,
        "detalle" => array()
      );

      $detalle = array(
        "importeAModificar" => $lista[0]->montoingresado,
        "signo"=> "+",
        "codigoTarjeta"=> $lista[0]->codigoTarjeta,
        "nroCupon"=> $lista[0]->nroCupon,
        "fechaCupon" => date('Ymd')
      );

      array_push($datos['detalle'], $detalle);

      $json = $clienteWS->clientMetod($url, $datos, "POST");
      $saldo = json_decode($json, true);

      if( $saldo['cod'] != 0 ){ //hubo un error en actualizar saldo
        return response()->json([
          'status' => 'warning',
          'message' => 'Reintente nuevamente.'
        ]);
      }


      Pedidos::where( 'id_user', $result->user_id)
        ->where('id', $ids )
        ->update(['actualizar_saldo'=> null]);

      //dd('break');
    }

    ///////////////////////////////////////////
    $mp = new MercadoPagoController();

    //dd($qsql, $results);

    $payment = $mp->getPagosRecibidos($result->external_reference);
    $array_payment = (array)$payment;

    //dd($array_payment);

    if(!empty($array_payment)){
      // lo saco de la lista de sospechosos
      $filtros = "@pEXTERNAL_REFERENCE = '".$result->external_reference."'";
      $filtros .= ", @ppayment_status = '".$array_payment[0]->status."'";

      $qsql = "exec dbo.[WEB_MERCADOPAGO_DELETE] ".$filtros;


      $r = DB::select($qsql);
      //dd($qsql, $r);

      $filtros  =  "@pEXTERNAL_REFERENCE = '".$result->external_reference."'";
      $filtros .= ", @ppreference_id = '".$array_payment[0]->id."'";
      $filtros .= ", @pback_url = ''";
      $filtros .= ", @ppayment_id = '".$array_payment[0]->id."'";
      $filtros .= ", @ppayment_status = '".$array_payment[0]->status."'";
      $filtros .= ", @ppayment_status_detail = '".$array_payment[0]->status_detail."'";
      $filtros .= ", @pmerchant_order_id = '".$array_payment[0]->order_id."'";
      $filtros .= ", @pprocessing_mode = '".$array_payment[0]->processing_mode."'";
      $filtros .= ", @pmerchant_account_id = '".$array_payment[0]->merchant_account_id."'";
      $filtros .= ", @pstatus_mensaje = ''";

      //actualiza el estado de esos external references
      $qsql = "exec dbo.[WEB_ACTUALIZA_MERCADOPAGO] ".$filtros;

      $datas = DB::select($qsql);
      //dd($qsql, $datas);

      if($array_payment[0]->status != 'approved') {
        return;
      }

      if( isset( $datas[0]->tipo ) ){

        $vec_datos = array(
          "nroCliente" => $datas[0]->nroCliente,
          "detalle" => array()
        );

        $detalle = array(
          "importeAModificar" => $datas[0]->importeAModificar,
          "signo" => $datas[0]->signo,
          "codigoTarjeta" => $datas[0]->codigoTarjeta,
          "nroCupon" => $datas[0]->nroCupon,
          "fechaCupon" => $result->fechaCupon
        );

        array_push($vec_datos['detalle'], $detalle);

        $url = WSController::getWS('actualizarSaldo');
        $ws = new WSController();
        $json = $ws->clientMetod($url, $vec_datos, "POST");
        $res = json_decode($json, true);

        //dd($url, $vec_datos, $res);
      }
    } else {
      return;
    }


    //////////////////////////////////////////////////////////////


    $qsql = "exec dbo.[WEB_ENVIOS_PAGADOS] @pids = '".$ids."'";
    $lista = DB::select($qsql);

    //dd($ids, $lista);

    //realizar envio
    $ws = new WSController();
    $url = WSController::getWS('confirmarEnvio');

    $lista_envio = array(
      "nroOferta" =>$lista[0]->nroOferta,
      "nroOrdenPedido" => $lista[0]->nroOrdenPedido,
      "nroCliente" => $lista[0]->nroCliente,
      "tipoVenta" => $lista[0]->tipoVenta,
      "obs1" => $lista[0]->Obs1,
      //"monto" =>  0,//$lista[0]->monto,
      "listaImposiciones" => array()
    );

    foreach ($lista as $item) {

      $qsql = "exec dbo.[WEB_SUCURSAL_GET] @pnis = '".$item->sucursalImposicion."'";
      $result = DB::select($qsql);

      //dd($qsql, $result);

      $sucursalImposicion = empty($result) ? '' : $result[0]->SUC_CODIGO_PLANTA;

      // dd( $item );
      array_push(
        $lista_envio["listaImposiciones"],
        [
          "idWeb" => $item->idWeb,
          "tipoDeEvento" => $item->tipoDeEvento,
          "idCliente" => $item->idCliente,
          //"idDeVendedor" => ($item->idDeVendedor == NULL || $item->idDeVendedor == true) ? '' : $item->idDeVendedor,

          "idDeVendedor" => $item->idCliente,

          "tn" => $item->TN,
          "tipoDeEntrega" => strtoupper($item->tipoDeEntrega),
          "fechaDeVenta" => $item->fechaVenta,
          "tipoProducto" => $item->tipoProducto,
          "peso" => $item->peso,
          "cliGrupo" => $item->cliGrupo,

          'idPedidoPaqueteCliente' => $item->idPedidoPaqueteCliente,

          "orderNumber" => $item->orderNumber,
          "alturaPaquete" => $item->alturaPaquete,
          "anchoPaquete" => $item->anchoPaquete,
          "largoPaquete" => $item->largoPaquete,
          "valorDeclarado" => $item->valorDeclarado,
          "codigoDeMaterialSAP" => $item->codigoDeMaterialSAP,
          "categoriaDeProducto" => ($item->categoriaDeProducto == NULL || $item->categoriaDeProducto == true) ? '' : $item->categoriaDeProducto,
          "sucursalDestino" => $item->sucursalDestino,
          "sucursalImposicion" => $sucursalImposicion,
          "nroPosicion" => $item->nroPosicion,
          "logistica" => $item->logistica,
          "pickupDias" => $item->pickupDias,
          "pickupTurno" => $item->pickupTurno,
          "tnOrigen" => ($item->tnOrigen == NULL || $item->tnOrigen == true) ? '' : $item->tnOrigen,
          "valorPublicado" => ($item->valorPublicado == NULL || $item->valorPublicado == true) ? '' : $item->valorPublicado,
          "finishing1" => $item->finishing1,
          "finishing2" => $item->finishing2,
          "finishing3" => $item->finishing3,
          "destinatario" => array(
            "razonSocial" => $item->destinatarioRazonSocial,
            "domicilio" => $item->destinatarioDomicilio,
            "calle" => $item->destinatarioCalle,
            "altura" => $item->destinatarioAltura,
            "localidad" => $item->destinatarioLocalidad,
            "codigoProvincia" => $item->destinatarioprovincia,
            "piso" => $item->destinatarioPiso,
            "departamento" => $item->destinatarioDepartamento,
            "codDeAreaTelefonico" => $item->destinatarioCodDeAreaTelefonico,
            "telefono" => $item->destinatarioTelefono,
            "celular" => $item->destinatarioCelular != NULL ?: '',
            "mail" => $item->destinatarioMail,
            "observacionesDelDomicilio" => $item->destinatarioObservacionesDelDomicilio,
            "cpdestino" => $item->destinatarioCP
          ),
          "remitente" => array(
            "razonSocial" => $item->remitenteRazonSocial,
            "domicilio" => $item->remitenteDomicilio,
            "calle" => $item->remitenteCalle,
            "altura" => $item->remitenteAltura != '' ?: '0',
            "localidad" => $item->remitenteLocalidad,
            "codigoProvincia" => $item->remitenteProvincia,
            "piso" => $item->remitentePiso,
            "codDeAreaTelefonico" => $item->remitenteCodDeAreaTelefonico,
            "telefono" => $item->remitentTelefono,
            "celular" => $item->remitenteCelular,
            "mail" => $item->remitentMail,
            "observacionesDelDomicilio" => $item->remitenteObservacionesDelDomicilio,
            "departamento" => $item->remitenteDepartamento,
            "cpremitente" => $item->remitenteCP
          )
        ]
      );
    }

    // dd($lista_envio);
    $result = $ws->clientMetodPost($url, $lista_envio); //confirmarEnvio
    $resultArray = json_decode($result);

    // dd('confirmarEnvio', $url, $lista_envio, $resultArray);

    //1-7 hasta aca esta todo ok
    ////////////////////////////////////////

    //dd($resultArray);
    if( isset( $resultArray->cod ) && $resultArray->cod == 0 ) {

      $id_pedido = 0;


      $estadoEnvioPreImpo = EstadosEnviosController::getEstadoEnvioId( 'preimpo' );
      $estadoPedidoFacturado = EstadosPedidosController::getEstadoPedidoId( 'invoiced' );
      $estadoEnvioError = EstadosEnviosController::getEstadoEnvioId( 'error' );

      $email = ParametroController::getParametro('MAIL_ERROR');
      $email_CC = ParametroController::getParametro('MAIL_ERROR_CC');

      foreach($resultArray->entity->listaImposiciones as $imposicion){


        $envioMod = Envios::find($imposicion->idWeb);

        if( $imposicion->estado == 'ERR' || $imposicion->estado == 'Error' ){
          $flag_error = true;
          $envioMod->id_estado = $estadoEnvioError;
          $enviosProcesadosError[] =  'idEnvio: ' . $imposicion->idWeb . ' | ' . $imposicion->estado . ' | ' . $imposicion->comentario . ' - ';
        }
        else{
          $envioMod->id_estado = $estadoEnvioPreImpo;
        }

        $envioMod->tn = $imposicion->tn;
        $envioMod->estado_repositorio = $imposicion->estado;

        $tns[] = $imposicion->tn;

        $envioMod->id_pedido = $lista_envio['nroOrdenPedido'];
        $envioMod->ven_codigo = $lista_envio['nroCliente'];
        $envioMod->save();

        LockerPudoController::isPudoReserve($envioMod); // kb-156 - add
        // Historial Pedido
        $newPedido = new PedidosHistorial;
        $newPedido->id_pedido = $envioMod->id_pedido;
        $newPedido->id_user =  Auth::user()->id;

        if( $imposicion->estado == 'ERR' ){
          $newPedido->id_estado_pedido = $estadoPedidoCancel;
        }
        else {
          $newPedido->id_estado_pedido = $estadoPedidoFacturado;
        }

        $newPedido->id_envio = $imposicion->idWeb;
        $newPedido->save();

        $id_pedido = $envioMod->id_pedido;
        $cli_grupo = $envioMod->cli_grupo;
        $ordernumber= $envioMod->ordernumber;
      }

      // Actualizo estados de Pedidos a pendiente Facturacion	-
      if($id_pedido  != 0 ){
        Pedidos::where( 'id_user', Auth::id() )
          ->where('id', $id_pedido)
          ->update([
            'id_estado_pedido' => $estadoPedidoFacturado,
            'numero_oferta' => $lista_envio['nroOferta'],
            'monto' => $lista[0]->monto,
          ]);
      }

      if(isset($enviosProcesadosError[0])){

        $impl = implode(' ', $enviosProcesadosError);
        $msg = 'Error al generar la preimposicion ' . $impl;
        $subj = " Error al generar la preimposicion ";

        CustomLogger::logError(39, $msg);

        //mando mails
        //\Mail::to( $email )->cc( $email_CC )->send(new ErrorMail(Auth::user(), $msg, $subj));

        //no se pudo realizar la preimposicion
        //$objCom = new comunesController();
        //$objCom->auditar($request,Auth::user()->id, "created" , '"PedidosController\\payment ",{" msg ":"'.$msg.'"}');
      }

      $cc = new comunesController(); // add kb-128
      $cc = $cc->obtenerEmail(); // add kb-128

      $envios = Envios::whereIn('id_estado', [$estadoEnvioPreImpo, $estadoEnvioError])->where( 'id_pedido', $id_pedido )->where( 'id_user', Auth::user()->id  )->get();

      if(!isset($envios[0])){

        $msg = 'Error al generar la preimposicion';
        $subj = " Error al generar la preimposicion - Entorno: ".env('APP_ENV');

        CustomLogger::logError(40, $msg);
        //mando mails
        //\Mail::to( $email )->cc( $email_CC )->send(new ErrorMail($user, $msg, $subj));

        //no se pudo realizar la preimposicion
        //$objCom = new comunesController();
        //$objCom->auditar($request,$usu_id, "payment","PedidosController\\payment",'{"user_id":"'.$usu_id.'"," error": "" ,"msg":"'.$msg.'"}');
      }
    }
    else {
      $msg = 'Error al generar la preimposicion - result vacio ';
      $subj = " Error al generar la preimposicion, cod: lista vacia" ;


      //mando mails
      // $email = ParametroController::getParametro('MAIL_RECLAMO');
      // $email_CC = ParametroController::getParametro('MAIL_ERROR_CC');
      // $user = new \stdClass();
      // $usu_id = Auth::user()->id;
      // $user->mail = Auth::user()->email;
      // $user->email = Auth::user()->email;

      CustomLogger::logError(41, $msg);
      // \Mail::to( $email )->cc( $email_CC )->send(new ErrorMail($user, $msg, $subj));

      //no se pudo realizar la preimposicion
      // $objCom = new comunesController();
      // $objCom->auditar($request,$usu_id, "payment","PedidosController\\payment",'{"user_id":"'.$usu_id.'"," error": "" ,"msg":"'.$msg.'"}');


      response()->json([
        'status' => 'warning',
        'message' => 'Se ha producido un error, por favor comuniquese con nosotros.'
      ]);

      //return redirect('/envio')->with('warning', 'Se ha producido un error, por favor comuniquese con nosotros.');
    }

    // response()->json([
    // 		'status' => 'ok',
    // 		'message' => 'ok'
    // 	]);
    //return redirect()->route('envio');
  }

  public static function compararEnvios(Envios $a, Envios $b)
  {
    if ($a->origen_sucursal == $b->origen_sucursal) {
      ///////////////////////////////////////////////
      if (is_null($a->orderNumber) && is_null($b->orderNumber)) {
        return 0;
      } elseif(is_null($a->orderNumber) && !is_null($b->orderNumber)) {
        return 1;
      } elseif(!is_null($a->orderNumber) && is_null($b->orderNumber)){
        return -1;
      }
      ///////////////////////////////////////////////
      if ($a->orderNumber == $b->orderNumber) {
        if (strtotime($a->updated_at) == strtotime($b->updated_at)){
          return 0;
        } elseif (strtotime($a->updated_at) < strtotime($b->updated_at)){
          return -1;
        } else {
          return 1;
        }
      } elseif ($a->orderNumber < $b->orderNumber){
        return -1;
      } else {
        return 1;
      }
    } elseif ($a->origen_sucursal < $b->origen_sucursal){
      return -1;
    }
    else {
      return 1;
    }
  }

  //si existen envios sin TN por un error de comunicación
  public function reclama_tn($id_user = null)
  {
    $date_init = "20220421";
    $date_end = "20220422";

    $filtros = "@p_DATE_INIT = '".$date_init."'";
    $filtros .= ", @p_DATE_END = '".$date_end."'";

    if($id_user != null){
      $filtros .= ", @p_ID_USER = '".$id_user."'";
    }

    $qsql = "exec dbo.[WEB_SIN_CONFIRMAR_ENVIOS_MP] ".$filtros;
    $responses = DB::select($qsql);

    //dd($responses);

    if (empty($responses)) {
      return 'no existen envios sin TN para este período.';
    }

    foreach ($responses as $response) {
      $request = new Request();

      $request->merge(['ids' => (string)$response->id_pedido]);

      if($id_user != null){
        $this->reenviar($request);
      }
      //else {
      // 	$this->reenviar_cron($request, $response);
      // }
    }

    return response()->json([
      'status' => 'ok'
    ]);
  }

  public function cargaEnvio03(Request $request,$origen_envio = null)
  {
    //dd($request->all(),$origen_envio);
    //$this->llama_reenviar_grilla();

    //verificar si existen envios pendientes en MP
    $this->enviosPendientesMP();

    session_start();
    $domicilio_remitente = array();
    ////////////////////////////////////////
    $objCom = new comunesController();
    $usuarioPadre = $objCom->devolverDomicilioPadre(); //aca esta llamando a novedadesPickup
    $usuario = $objCom->devolverPadreWS();
    //dd($usuario);

    $_tienePickUp = "0";
    $usuarioId = $objCom->getPadreId();
    $domicilio = Domicilios::where( 'USU_ID', Auth::user()->id )
      ->where( 'TIPO_DOMICILIO', 2 )
      ->orderBy( 'created_at', 'DESC' )
      ->limit(1)
      ->get();

    //dd($usuario);

    if (isset($domicilio[0]) && isset($domicilio[0]->ACTIVO)){
      $url = WSController::getWS('novedadesPickup');
      //var_dump('llame a novedadesPickup desde EnviosController\n');
      $ws = new WSController();
      $result = $ws->clientMetod( $url, array( 'nroCliente' => $usuarioPadre["nrocliente"]), 'POST' );
      $resultArray = json_decode($result);

//      dd($url, $resultArray, $domicilio);

      if(( $domicilio[0]->ACTIVO == '1' || $domicilio[0]->ACTIVO == 1 ) && $resultArray->cod != 1 && $resultArray->entity->estadoPickup == 'ACE'){
        $_tienePickUp = true;
      }
      else{
        $_tienePickUp = false;
      }
    }
    else {
      $resultArray = null;
    }

    // Verificamos si el padre tiene pickup

    //dd($_tienePickUp);

    //si es hijo consulto si el padre tiene pickup activo
    if($usuarioPadre['attributes']['extradata']->esPadre == false) { //es hijo
      //verificamos el pickup del padre
      $padre_id = $objCom->getPadreId();
      $domicilio_pickup_padre = Domicilios::where( 'USU_ID', $padre_id )
        ->where( 'TIPO_DOMICILIO', 2 )
        ->orderBy( 'created_at', 'DESC' )
        ->limit(1)
        ->get();

      //dd($domicilio_pickup_padre, $domicilio_pickup_padre->isNotEmpty(), $domicilio_pickup_padre[0]);

      if($domicilio_pickup_padre->isNotEmpty() && $domicilio_pickup_padre[0]['ACTIVO'] == 1 ){
        $_tienePickUp = true;
      }

    }

    // if ($_tienePickUp == false){

    // 	if ( $usuarioPadre['attributes']['extradata']->ACTIVO == 1
    // 	|| $usuarioPadre['attributes']['extradata']->ACTIVO == '1'){
    // 		$_tienePickUp = true;
    // 	}
    // }

    //dd($usuarioPadre, $_tienePickUp);

    //dd($_tienePickUp, $resultArray);
    ////////////////////////////////////////

    //aca vemos si existen pedidos por tarjeta que no hayan sido cancelados
    $qsql = "exec dbo.[WEB_PAGOS_CANCELADOS] @pUSU_ID = '".Auth::user()->id."'";
    $result = DB::select($qsql);

    //Valida si el usuario esta logueado
    $userController = new \App\Http\Controllers\UserController();

    if( $userController->loginCheck() == false ){
      return redirect('/logout');
    }

    if ( $this->noDisponePickup($request) ) {
      return redirect('/message-home');
    }  // add line kb-132

    $flagF5 = rand();
    Session::put('flagF5',$flagF5);
    $usu_id = Auth::id();
    $ws = new WSController();
    //$objCom = new comunesController();
    //$res_usr = $objCom->devolverPadre();
    $res_usr = $usuario;
    $nroCliente = $res_usr->extradata->nroCliente;
    $datosAdicionales = new datosAdicController(Auth::user()->id);
    $datosAdicional=$datosAdicionales->traerDatos();

    if(!is_null($datosAdicional[0]->origen_sucursal)){
      $filtros="";
      $datoAdicionalSuc=substr($datosAdicional[0]->origen_sucursal,0,1);
      $id_usuario = Auth::user()->id;
      //print_r($datoAdicionalSuc);
    }
    else{
      $datoAdicionalSuc="";
    }

    //$usuarioPadreDomicilioPickup = $objCom->devolverDomicilioPadre();
    $usuarioPadreDomicilioPickup = $res_usr;

    //si no está en domicilio
    $domic_remitente = new DomicilioRemitenteController();

    if (isset(json_decode($domic_remitente->traerDomicilio($request))->msg->RAZONSOCIAL)){
      $razonSocial = json_decode($domic_remitente->traerDomicilio($request))->msg->RAZONSOCIAL;
    }
    else {
      $razonSocial = $usuarioPadreDomicilioPickup->extradata->razonSocial;
    }


    $estadoEnvio = EstadosEnviosController::getEstadoEnvioId( 'loaded' );
    $estadoEnvioEnProceso = EstadosEnviosController::getEstadoEnvioId( 'payment' );
    $estadoEnvioMasivo = EstadosEnviosController::getEstadoEnvioId( 'masive' );

    $estadoEnvioError = EstadosEnviosController::getEstadoEnvioId( 'paid_out' );

    $estadoInicial = EstadosPedidosController::getEstadoPedidoId( 'cart' );
    $estadoDescartado = EstadosEnviosController::getEstadoEnvioId( 'discarded' );

    //Si $origen_envio es nulo entonces se llamo desde get a /envio
    if ($origen_envio == null){
      $provincia_origen = "";
      $localidad_origen = "";
      $sucursal_origen = "";
    }
    else {
      //Estos datos se llenan en el caso de que se inserto un envio correctamente y tiene que forzar la provincia, localidad y sucursal de origen para que nunca sean distintas.
      $provincia_origen = $origen_envio["provincia_origen"];
      $localidad_origen = $origen_envio["localidad_origen"];
      $sucursal_origen = $origen_envio["sucursal_origen"];
    }

    if(!$objCom->tieneDatos()){
      return redirect('datosadicreq');
    }

    //Limpio todos los pedidos pendientes
    $pedidosController = new PedidosController();
    $pedidosController->abandonarPedidosPendientes();

    //$envios = $this->getEnvios($estadoEnvio);
    $sucursalesController = new SucursalesController;
    //$re_padrews = $objCom->devolverPadreWS();

    //$re_padrews = $objCom->devolverDomicilioPadre();
    $re_padrews = $res_usr;

    $datos = array();
    $datos[0] = $re_padrews->extradata;
    //dd($datos[0]);
    //print_r($datos[0]);

    $localidades = SucursalesController::localidades($datos[0]->PROVINCIA);
    $sucursalesImpo = SucursalesController::sucursales( $datos[0]->PROVINCIA, 0 , 'I' )	;

    // Se produjo un error al obtener sucursales o localidades
    if( ( (isset($localidades["cod"])) && ($localidades["cod"] == 2) ) || ( (isset($sucursalesImpo["cod"])) && ($sucursalesImpo["cod"] == 2) ) ){
      Auth::logout();
      return redirect('/')->with('warning', 'Tu sesiÃ³n termino, volvÃ© a ingresar con tu usuario y contraseÃ±a.');
    }

    if(isset($localidades)){
      foreach($localidades  as $localidad){
        if( isset($localidad["codigo"]) && ($localidad["codigo"] == $datos[0]->LOCALIDAD )){
          $datos[0]->LOCALIDAD_NOMBRE = $localidad["nombre"];
        }
      }
    }

    $limite = ParametroController::getParametro('WEB_LIMITACION_CARGA_ENVIOS');

    $envios = Envios::whereIn('id_estado', [$estadoEnvio, $estadoEnvioEnProceso])
      ->where( 'id_user', Auth::user()->id  )
      //->where('tipo_producto','CP')
      ->whereIn('tipo_producto',['CP', 'EP', 'UP'])
      ->limit($limite)
      ->orderBy( 'origen_provincia', 'ASC')
      ->orderBy( 'origen_sucursal', 'DESC')
      ->orderBy( 'id', 'DESC')
      ->get();

    $fecha_actual = date("Y-m-d");
    //resto 3 días
    $fecha_actualizada = date("Y-m-d",strtotime($fecha_actual."- 2 days"));

    //aca llamamos al nuevo storE PARA ARMAR LA GRILLA DE
    $qsql = "exec dbo.[WEB_PEDIDOS_PAGADOS] @pUSU_ID = '".Auth::user()->id."'";
    $result = DB::select($qsql);

    //dd($result);

    $envios_erroneos = $result;

    //Si hay envios y vengo de "ck_envio"
    if(isset($envios[0])){
      if($objCom->getLastURL() == "ck_envio" &&  $request->flush == TRUE){
        //Borro lo que hay en envios
        Envios::where('id_user','=', Auth::user()->id)
          ->whereIn('id_estado', [$estadoEnvio, $estadoEnvioEnProceso])
          ->update(['id_estado'=> $estadoDescartado]);

        return redirect('/envio');
      }
    }

    $enviosProcesados = array();
    $error = '';
    $flag_error = false;
    $lista = array();
    $criterio_sucursal = Session::get('criterio_sucursal');
    $criterio_provincia = Session::get('criterio_provincia');
    Session::forget('criterio_sucursal');
    Session::forget('criterio_provincia');
    $plantas = SucursalesController::sucursalesplanta();
    $cpImpoFixed = "";


    //origen_sucursal - PROVINCIA
    if (isset( $envios[0] ) ){
      foreach ($envios as $envio){
        $destino_localidad = $envio->destino_localidad;
        $tipo = 'D' ;
        $sucursalDestino = "";
        if( isset($envio->destino_sucursal) && (trim($envio->destino_sucursal) != '') ){
          if($envio->tipo_entrega == 'locker'){
            $tipo = 'B';
          }
          if($envio->tipo_entrega == 'sucursal'){
            $tipo = 'S';
          }
          if(isset($plantas[$envio->destino_sucursal . "_E"]->codPlanta)){
            $sucursalDestino = $plantas[$envio->destino_sucursal . "_E"]->codPlanta;
            $destino_localidad = $plantas[$envio->destino_sucursal . "_E"]->codPlanta;
          }
        }

        $cpdestino = ($tipo=="D")?$envio->destino_cp:$cpImpoFixed;
        $valor = str_replace(',','.',$envio->valor );

        if ( (isset($datos[0]->LOCALIDAD)) && (trim($datos[0]->LOCALIDAD) != "") ){
          $remitente_localidad = $datos[0]->LOCALIDAD; //1.1.1
        }
        else {
          $remitente_localidad = $datos[0]->provincia; //1.1.1
        }

        if ( (isset($envio->destino_cod_area_celular)) && (trim($envio->destino_cod_area_celular) != "") ){
          $celular = $envio->destino_cod_area_celular ."". $envio->destino_celular;
        }
        else {
          $celular = $envio->destino_celular;
        }

        $esPudo = false; // kb-156 - add line.
        $sucursalImposicion = '';

        if( isset($plantas[$envio->origen_sucursal  . "_I"]->codPlanta )){
          $sucursalImposicion = $plantas[$envio->origen_sucursal  . "_I"]->codPlanta;
        }
        else { // kb-156 - add else.
          $esPudo = substr($envio->origen_sucursal, 0, 3) == "999";
          if ( $esPudo ){
            $sucursalImposicion = "999";
          }
        }

        $pickupDias = $resultArray ? $resultArray->entity->fecha_prox_pickup : date('Ymd'); //

        $envio->pickupDias;

        $_SESSION["pickupDias_session"] = $pickupDias;
        $pickupTurno = '1'; //$envio->pickupTurno;

        $tnOrigen = '';
        $valorPublicado = '';
        $finishing1 = '';
        $finishing2 = '';
        $finishing3 = '';

        // domicilio Pickup
        if(isset($datos[0]->TIPO) && ($datos[0]->TIPO == 2) && $_tienePickUp == true &&  $request->check_pickup == 'si'){
          //$logistica = 'pickup';
          $pickupDias =  $datos[0]->DIA_SEMANA;
          $pickupTurno = $datos[0]->RANGO_HORARIO;

          $tnOrigen = '';
          $valorPublicado = '';
          $finishing1 = '';
          $finishing2 = '';
          $finishing3 = '';
        }

        //dd($_tienePickUp, $pickupDias, $pickupTurno);

        // kb-166 - add if.
        if ( $esPudo ) {
          $locker_id = substr($envio->origen_sucursal, 3);
          $data_locker_kb_166 = LockerPudoController::getLockerById($locker_id);
          if ( $data_locker_kb_166->exist ) {
            $finishing3 = $data_locker_kb_166->data_parse->codprov_coma_cp;
          }
        }
        // kb-166 - end if.

        //Origen
        $cod_area_telefono = '';
        if(isset($usuarioPadre->extradata->COD_AREA_TELEFONO)){
          $cod_area_telefono = $usuarioPadre->extradata->COD_AREA_TELEFONO;
        }

        $alturaRemitente = '';//'-';
        /*
				if(isset($usuarioPadre->extradata->ALTURA)  && ( $usuarioPadre->extradata->ALTURA != "") ){
					$alturaRemitente = $usuarioPadre->extradata->ALTURA;
				}
				*/

        $cod_area_telefonoRemitente = '';
        if(isset($datos[0]->COD_AREA_TELEFONO)){
          $cod_area_telefonoRemitente = $datos[0]->COD_AREA_TELEFONO;
        }

        $celularRemitente = '';
        if(isset($datos[0]->CELULAR)){
          $celularRemitente = $datos[0]->CELULAR;
        }

        $observacionesRemitente = '';
        if(isset($datos[0]->OBSERVACIONES)){
          $observacionesRemitente = $datos[0]->OBSERVACIONES;
        }

        $filtros = "@pUSUARIO = '".Auth::user()->id."'";
        $filtros .= ", @pLOGISTICA  = '".$envio->logistica."'";

        $qsql = "exec dbo.[WEB_DOMICILIO_REMITENTE] ".$filtros;
        $result = DB::select($qsql);

        //dd($result);

        if(!empty($result)) {
          $domicilio_remitente["razonSocial"] = $envio->origen_nombre;
          $domicilio_remitente["calle"] = $result[0]->calle;
          $domicilio_remitente["altura"] = $result[0]->altura;
          $domicilio_remitente["localidad"] = $result[0]->localidad;
          $domicilio_remitente["codigoProvincia"] = $result[0]->Provincia;
          $domicilio_remitente["piso"] = $result[0]->piso;
          $domicilio_remitente["codDeAreaTelefonico"] = $result[0]->cod_Area_Telefono;
          $domicilio_remitente["telefono"] = $result[0]->telefono;
          $domicilio_remitente["celular"] = $result[0]->celular;
          $domicilio_remitente["mail"] =$result[0]->email;
          $domicilio_remitente["observacionesDelDomicilio"] = $result[0]->observaciones;
          $domicilio_remitente["departamento"] = $result[0]->departamento;
          $domicilio_remitente["cpremitente"] = $result[0]->cp;
          $domicilio_remitente["domicilio"] = '';
        }

        //dd($qsql, $domicilio_remitente, $result);

        $lista['listaEnvios'][] = array(
          'idWeb' => $envio->id,
          'tipoDeEvento' => 1,
          'idCliente' => $nroCliente, //18087,
          'idDeVendedor' => $nroCliente,
          'tipoDeEntrega' => $tipo,
          'fechaDeVenta' => date('Y-m-d'),
          'tipoProducto' => $envio->tipo_producto,
          'peso' => (int)$envio->peso,

          'cliGrupo' => $envio->cli_grupo,
          'idPedidoPaqueteCliente' => $envio->idPedidoPaqueteCliente,
          'orderNumber' => $envio->orderNumber,

          'alturaPaquete' => (int)$envio->altura,
          'anchoPaquete' => (int)$envio->ancho,
          'largoPaquete' => (int)$envio->largo,
          'valorDeclarado' => (float)$valor,
          'codigoDeMaterialSAP' => null,
          'categoriaDeProducto' => 1,
          'sucursalDestino'    => $sucursalDestino,
          'sucursalImposicion' => $sucursalImposicion,

          //Cambios Pickup
          'logistica' 		=> $envio->logistica,
          'pickupDias'		=> $pickupDias,
          'pickupTurno'		=> $pickupTurno,
          'tnOrigen'			=> $tnOrigen,
          'valorPublicado'	=> $valorPublicado,
          'finishing1'		=> $finishing1,
          'finishing2'		=> $finishing2,
          'finishing3'		=> $finishing3,
          'destinatario' => array(
            "razonSocial"=>  $envio->destino_nombre,
            "domicilio"=>null,
            "calle"=> $envio->destino_calle,
            "altura"=>  $envio->destino_altura,
            "localidad"=> $destino_localidad,
            "codigoProvincia"=> $envio->destino_provincia,
            "piso"=>  $envio->destino_piso,
            "departamento"=> $envio->destino_departamento,
            "codDeAreaTelefonico"=> $envio->destino_cod_area,
            "telefono"=> $envio->destino_telefono,
            "celular"=>  $celular,
            "mail"=> $envio->destino_mail,
            "observacionesDelDomicilio"=> $envio->destino_observaciones,
            "cpdestino"=> $cpdestino
          ),
          'remitente' => $domicilio_remitente,
        );

        if ($provincia_origen == ""){
          $provincia_origen = $envio->origen_provincia;
          $localidad_origen = $envio->origen_localidad;
          $sucursal_origen  = $envio->origen_sucursal;
        }
      }

      //dd($lista);
      $url = WSController::getWS('validoPreimposiciones');
      $result = $ws->clientMetodPost($url, $lista);
      $resultArray = json_decode($result);

      //dd($lista, $resultArray);

      if(isset( $resultArray->cod ) && ( $resultArray->cod == 0 ) ){
        // Pedido
        $newPedido = new Pedidos;
        $newPedido->id_estado_pedido = $estadoInicial;
        $newPedido->id_user =  Auth::user()->id;
        $newPedido->save();

        $ultimoPedido = Pedidos::where( 'id_estado_pedido', $estadoInicial )->where( 'id_user', Auth::user()->id)->orderBy('created_at', 'DESC')->limit(1)->get();
        $idPedido = $ultimoPedido[0]->id;
        // Historial Pedido
        $newPedidoHistorial = new PedidosHistorial;
        $newPedidoHistorial->id_pedido = $idPedido;
        $newPedidoHistorial->id_user =  Auth::user()->id;
        $newPedidoHistorial->id_estado_pedido = $estadoInicial;
        $newPedidoHistorial->save();
        $envioMod = array();
        $enviosProcesadosError = array();

        foreach($resultArray->entity->listaEnvios as $preImposicion){
          $envioMod = Envios::find($preImposicion->idWeb);
          if( $preImposicion->estado == 'ERR' ){
            $flag_error = true;
            $enviosProcesadosError = $envioMod;
          }
          else{
            // $envioMod->id_estado = $estadoEnvio;
          }

          $envioMod->id_pedido = $idPedido;
          $envioMod->codigo_de_material_SAP = $preImposicion->codigoDeMaterialSAP;


          //SP web_domicilio_remitente

          //Actualizar envio datos de Remitente pueden cambiarlos en cualquier momento
          //$envioMod->origen_provincia 	 	= $datos[0]->PROVINCIA;
          $envioMod->origen_localidad	 		= $domicilio_remitente["localidad"];//= $datos[0]->LOCALIDAD;
          $envioMod->origen_direccion 	 	= '';//$datos[0]->CALLE;
          $envioMod->origen_calle    	 		= $domicilio_remitente["calle"];//= $datos[0]->CALLE;
          $envioMod->origen_altura    	 	= $domicilio_remitente["altura"];//= $alturaRemitente;
          $envioMod->origen_piso      	 	= $domicilio_remitente["piso"];//= $datos[0]->PISO;
          $envioMod->origen_departamento  	= $domicilio_remitente["departamento"];//= $datos[0]->DEPARTAMENTO;
          $envioMod->origen_observaciones 	= $domicilio_remitente["observacionesDelDomicilio"];//= $observacionesRemitente;
          $envioMod->origen_cod_area      	= $domicilio_remitente["codDeAreaTelefonico"];//= $cod_area_telefonoRemitente;
          $envioMod->origen_telefono      	= $domicilio_remitente["telefono"];//= $datos[0]->TELEFONO;
          $envioMod->origen_celular 			= $domicilio_remitente["celular"];//= $celularRemitente;
          $envioMod->origen_mail 		 		= $domicilio_remitente["mail"];//= $datos[0]->EMAIL;
          $envioMod->origen_cp 				= $domicilio_remitente["cpremitente"];//= $datos[0]->CP;
          //$envioMod->logistica 				= '-';

          ////////////////////////////////
          //aca parseamos el comentario [125.000] => 125.0
          ////////////////////////////////

          //dd($preImposicion->comentario);

          $posIni = strpos($preImposicion->comentario, '[');
          $posFin = strpos($preImposicion->comentario, ']');

          if($posIni != false && $posFin != false){
            $envioMod->volumetrico = (float)substr($preImposicion->comentario, $posIni + 1, $posFin - 1);
          }

          $envioMod->save();

          $suc_origen = SucursalesController::getProvinciaById( $envioMod->origen_provincia );
          $envioMod->origen_provincia_nombre = $suc_origen["nombre"];
          $suc_destino = SucursalesController::getProvinciaById( $envioMod->destino_provincia );
          $envioMod->destino_provincia_nombre = $suc_destino["nombre"];
          $envioMod->estadoWeb = $preImposicion->estado;
          $envioMod->comentario = $preImposicion->comentario;

          if($posIni != false && $posFin != false){
            $envioMod->comentario = substr($envioMod->comentario, 0, $posIni);
          }

          $envioMod->tn = $preImposicion->tn;
          $enviosProcesados[] = $envioMod;
        }

        if($flag_error){
          $msg = "WS validoPreimposiciones - Estado: ERROR " ;
          foreach($enviosProcesadosError as $envioProcesadoError){
            $msg .= " Descripcion: " . $envioProcesadoError["comentario"] ;
            $msg .= " Envio id : " . $envioProcesadoError["id"] ;
          }

          $usu_id = Auth::user()->id;
          $objCom->auditar(
            $request,$usu_id,
            "validaPreImposicion",
            "PedidosController\\index",
            '{"user_id":"'.$usu_id.'"," error": "Estado ERROR" ,"msg":"'.$msg.'"}'
          );
        }
      }
      else {
        $error = 'Se produjo un error en la carga, volvÃ© a intentarlo en unos minutos';
        $msg = "WS validoPreimposiciones - Estado: ERROR  \n" ;
        $msg .=  $resultArray->msg . "\n";
        $msgLog = "WS validoPreimposiciones - Estado: ERROR "- $resultArray->msg;
        $subj = "WS validoPreimposiciones";
        $email = ParametroController::getParametro('MAIL_ERROR');
        $email_CC = ParametroController::getParametro('MAIL_ERROR_CC');
        //mando mails
        $user = '';

        if(	Auth::user()->id) {
          $user = Auth::user();
          $usu_id = Auth::user()->id;
        }

        CustomLogger::logError(42, $msgLog);
        //\Mail::to( $email )->cc( $email_CC )->send(new ErrorMail($user, $msg, $subj));
        // $objCom = new comunesController();
        // $objCom->auditar($request,$usu_id, "validaPreImposicion - 02","PedidosController\\index",'{"user_id":"'.$usu_id.'"," error": "Estado ERROR" ,"msg":"'.$msg.'"}');

        Envios::where([['id_user','=', Auth::user()->id]] )->whereIn('id_estado', [$estadoEnvio, $estadoEnvioEnProceso, $estadoEnvioMasivo])->update(['id_estado'=> $estadoDescartado]);

        return redirect('/dashboard')->with('warning', $error );
      }

      if(!$objCom->tieneDatos()){
        return redirect('datosadicreq');
      }

      $enviosTable = new MisEnviosController();
      $sucursalesController = new SucursalesController;

      if(isset($enviosProcesados)){
        foreach($enviosProcesados as $key => $envioProcesado){
          if ( isset($plantas[$envioProcesado->origen_sucursal . "_I"])) {
            $enviosProcesados[$key]->origen_sucursal_desc = $plantas[$envioProcesado->origen_sucursal . "_I"]->descripcion;
          }
          else{
            $enviosProcesados[$key]->origen_sucursal_desc = "";  // kb-156 - add line.
          }
        }
      }

      if(count($enviosProcesados) > 0){
        $salida = $enviosTable->makeTableEnvios2($enviosProcesados,"","VALIDA_PREIMPOSICION",$request);

        //usort($enviosProcesados, array('App\Http\Controllers\EnviosController', 'compararEnvios'));
        //dd($enviosProcesados);
        $cantidad_envios = COUNT($enviosProcesados);
      }
      else {
        //EL WS NO DEBERIA TRAER EL entity VACIA PERO EN CASO DE QUE SUCEDA SE EMITE UN MENSAJE
        //$salida = self::makeTableEnvios2($envios,"","CARGAR_ENVIO");
        $salida = 'No se pudieron obtener los envios, intentelo nuevamente.';
        $cantidad_envios = 0;
      }

      $cantidad_envios_erroneos=count($envios_erroneos);
    }
    else {
      $salida = 'Sin envios cargados';
      $newPedido = new Pedidos;
      $newPedido->id_estado_pedido = $estadoInicial;
      $newPedido->id_user =  Auth::user()->id;
      $newPedido->save();
      $cantidad_envios = COUNT($envios);
      $cantidad_envios_erroneos=count($envios_erroneos);
    }

    $toleranciaPesoGramos = array();
    $toleranciaPesoMaximo = array();
    $toleranciaPorcentaje = array();
    $hash_toleranciaPesoGramos = array();

    // Obtengo URL
    $url = WSController::getWS('consultaTipoProductoCliente');
    $datosWS = ["nroClienteSap"=>(string)$nroCliente];
    $resultWS = $ws->clientMetodPost($url, $datosWS);
    $resTipoProd = json_decode($resultWS);

    $res_productos = array();
    if ( (isset($resTipoProd->entity)) && (isset($resTipoProd->entity->clienteResp)) ){
      $res_productos = $resTipoProd->entity->clienteResp;
    }

    $existeTipoEntregaLocker = false; // add line kb-93
    $tipoProductos = array();

    for ($i=0;$i<COUNT($res_productos);$i++){
      $objhash = new \stdClass();
      $objhash->codigoProducto = $res_productos[$i]->codigoProducto;
      $objhash->descripcionProd = $res_productos[$i]->descripcionProd;
      $objhash->pesoMax = (float)$res_productos[$i]->pesoMax;
      $objhash->tipoEntrega = $res_productos[$i]->tipoEntrega;
      $objhash->tolerancia = (float)$res_productos[$i]->tolerancia;
      $objhash->pesoMaximoPermitido = $this->getCalculoTolerancia($objhash->pesoMax,$objhash->tolerancia);

      if (!isset($hash_toleranciaPesoGramos[$objhash->codigoProducto . "_" . strtoupper($objhash->tipoEntrega)])){

        if ($objhash->codigoProducto != 'UP'){
          $tipoProductos[] = $objhash;
        } else {
          if(ParametroController::getParametro('TIPO_PROD_UP') == 'SI'){
            $tipoProductos[] = $objhash;
          }
        }

        $hash_toleranciaPesoGramos[$objhash->codigoProducto. "_" . strtoupper($objhash->tipoEntrega)] = "X";
      }

      $toleranciaPesoGramos[$objhash->codigoProducto . "_" . strtoupper($objhash->tipoEntrega)] = $objhash->pesoMaximoPermitido;
      $toleranciaPesoMaximo[$objhash->codigoProducto . "_" . strtoupper($objhash->tipoEntrega)] = $objhash->pesoMax;
      $toleranciaPorcentaje[$objhash->codigoProducto . "_" . strtoupper($objhash->tipoEntrega)] = $objhash->tolerancia;

      if ( strtoupper($objhash->tipoEntrega) == "LOCKER" && $existeTipoEntregaLocker == false ) {
        $existeTipoEntregaLocker = true;
      }
    }

    if(!isset($tipoProductos[0])){
      return redirect('/')->with('warning', 'Se ha terminado la sesión');
    }

    $maximo_altura = ParametroController::getParametro('MAXIMO_PERMITIDO_ALTURA_ENVIO');
    $maximo_ancho  = ParametroController::getParametro('MAXIMO_PERMITIDO_ANCHO_ENVIO');
    $maximo_largo  = ParametroController::getParametro('MAXIMO_PERMITIDO_LARGO_ENVIO');
    $maximo_laa    = ParametroController::getParametro('MAXIMO_PERMITIDO_LARGO_ANCHO_ALTO');
    $enviosTable = new MisEnviosController();
    $salida_erroneos = $enviosTable->makeTableEnvios2($envios_erroneos,"","ENVIOS_ERRONEOS",$request);
    $chatbot = ParametroController::getParametro('CHATBOT_VISIBLE');

    /* ---- Para prueba de Lockers ---- */

    //$lockers = $sucursalesController->sucursalesLockersAle();

    //dd($enviosProcesados, $salida);

    //dd('le manda: ', $_tienePickUp);

    return view('envio.envios03', [
      'provincias' => $sucursalesController->provincias(),
      'sucursales' => $sucursalesImpo["sucursales"],
      'tabla' => $salida,
      'origen_nombre' => $razonSocial,
      'datos_facturacion' => $datos[0],
      'cant_envios' => $cantidad_envios,
      'modals' => $this->getModals("0",["size"=>"LARGE"]),
      'criterio_sucursal' => $criterio_sucursal,
      'criterio_provincia' => $criterio_provincia,
      'provincia_origen' => $provincia_origen,
      'localidad_origen' => $localidad_origen,
      'sucursal_origen'  => $sucursal_origen,
      'provincia_adicional' => $datosAdicional[0]->PROVINCIA,
      'sucursal_adicional'  => $datosAdicional[0]->origen_sucursal,
      'pro_suc_adic' => $datoAdicionalSuc,
      'tolerancia' => $toleranciaPesoGramos,
      'toleranciaPesoMaximo' => $toleranciaPesoMaximo,
      'toleranciaPorcentaje' => $toleranciaPorcentaje,
      'tipoProductos' => $tipoProductos,
      'carga_limite'=> $limite,
      'maximo_altura' => $maximo_altura,
      'maximo_ancho'  => $maximo_ancho,
      'maximo_largo'  => $maximo_largo,
      'maximo_laa'  => $maximo_laa,
      'flagF5' => $flagF5,
      'existeTipoEntregaLocker' => $existeTipoEntregaLocker,
      'tabla_erroneos' => $salida_erroneos,
      'cant_envios_erroneos' => $cantidad_envios_erroneos,
      'newIdPedido' => isset($newPedido) ? $newPedido->id : '',

      '_tienePickUp' => $_tienePickUp,
      'usuario' => $usuario,
      'chatbot' => $chatbot,
      //'lockers' => $lockers, //para prueba de lockers
    ]);
  }

  public function	checkout(Request $request)
  {
    $method = $request->method();

    //Envios seleccionados
    //if ($request->isMethod('post')){
    $envios_seleccionados = explode(";", $request->id_envios);
    //}

    //Valida si el usuario esta logueado
    $userController = new \App\Http\Controllers\UserController();
    if($userController->loginCheck() == false){
      return redirect('/logout');
    }

    $nroCliente = null;


    if( Auth::id()){
      $user = Auth::user();
      $usu_id = Auth::user()->id;

      //find estado pedido = cart
      $estadoInicial = EstadosPedidosController::getEstadoPedidoId( 'cart' );
      //find estado pedido = checkout
      $estadoPedido = EstadosPedidosController::getEstadoPedidoId( 'checkout' );
      //Estado Envio cargado
      $estadoEnvio = EstadosEnviosController::getEstadoEnvioId( 'loaded' );
      //Estado Envio en proceso de pago
      $estadoEnvioPago = EstadosEnviosController::getEstadoEnvioId( 'payment' );

      $materialPickUp = ParametroController::getParametro('MATERIAL_PICKUP');
      $materialPickUpUP = ParametroController::getParametro('MATERIAL_PICKUP_UP');

      $texto_posicion = false;

      // //////////////////////////////////
      $objCom = new comunesController();
      $usuarioPadre = $objCom->devolverDomicilioPadre();

      //$nroCliente = $usuarioPadre["nrocliente"];
      if ($usuarioPadre != null) {
        $usuario_id = $usuarioPadre->id;
      }else{
        $usuario_id =  Auth::user()->id;
      }
      $url = WSController::getWS('novedadesPickup');

      $ws = new WSController();
      $result = $ws->clientMetod( $url, array(
        'nroCliente' => $usuarioPadre["nrocliente"]),
        'POST' );

      $resultArrayNovedadesPickUp = json_decode($result);

      // /////////////////////////////////////

      //Envios
      Envios::whereIn('id', $envios_seleccionados)->update(['id_estado'=> $estadoEnvioPago]);

      $envios = Envios::whereIn('id', $envios_seleccionados)->get();
      
      $pedidos = Pedidos::where('id', $envios[0]->id_pedido)->get();

      //dd('break', $envios, $pedidos);
  
      if(!isset($pedidos[0])){

        //$this->cargaEnvioPost($request);
        //$pedidos = Pedidos::where('id', $envios[0]->id_pedido)->get();
        return redirect('/mis-envios')->with('warning', 'Por favor, inicia tu pedido de envio.');
      }

      //dd($envios, $pedidos, $estadoInicial, $estadoPedido);

      $pedidos[0]->id_estado_pedido = $estadoPedido;
      $pedidos[0]->save();

      // Historial Pedido
      $newPedido = new PedidosHistorial;
      $newPedido->id_pedido = $envios[0]->id_pedido;
      $newPedido->id_user =  Auth::user()->id;
      $newPedido->id_estado_pedido = $estadoPedido;
      $newPedido->save();
      
      $pedidosCheckout = $pedidos;
      $enviosCheckout = $envios;

      //dd($estadoPedido, $pedidosCheckout, $envios, $pedidos);
    
      $idpedidosCheckout[] = $pedidosCheckout[0]->id;

      if (isset( $enviosCheckout[0] ) ){      
        $objCom = new comunesController();
        $usuarioPadre = $objCom->devolverPadre();
        $idCliente = $usuarioPadre->extradata->nroCliente;
      
        $datos = array();
        $datos = array(
          "nroOrdenPedido" => $pedidosCheckout[0]->id,
          "nroCliente" => $idCliente,
        );

 
        
        foreach ($enviosCheckout as $envio){    
          if($envio->codigo_de_material_SAP == NULL){
            $objCom = new comunesController();
            
            $objCom->auditar($request,$usu_id, "checkout","PedidosController\\checkout",'{"user_id":"'.$usu_id.'"," error": "Estado ERROR" ,"msg":"No se pudo obtener el material SAP del envio"}');
              
            return redirect('/mis-envios')->with('warning', 'Por favor, verifica que existen errores en tus envios.');
          }

          $material = $materialPickUp;
          if($envio->tipo_producto == 'UP'){
            $material = $materialPickUpUP;
          }
          
          $datos["listaDeEnviosAPreimponer"][] = array(         
            "materialSAP" => $envio->codigo_de_material_SAP,
            "cantidad" => $envio->cantidad,
            "marcaFranqueo" => "",
            
            "cupon" => "",
              "materialPickup" => $envio->logistica == 'pickup' ? $material : null,
              // "fechaPickup" => $envio->logistica == 'pickup' ? $resultArrayNovedadesPickUp->entity->fecha_prox_pickup : null,
              "fechaPickup" => $resultArrayNovedadesPickUp->entity->fecha_prox_pickup
          );                
        }

        // --------------------------
        $nroOrdenPedidoOriginal = $datos['nroOrdenPedido'];
    
        $ws = new WSController(); 
      
        // Obtengo URL
        $url = WSController::getWS('realizarCotizacion');

        $result = $ws->clientMetodPost($url, $datos);
    
        $resultArray = json_decode($result);

        if(isset( $resultArray->cod ) && ( $resultArray->cod != 0 ) ){
          $toReplace = array("0", "1", "2", "3", "4", "5", "6", "7", "8", "9", "-");
          $result = str_replace($toReplace, "", $resultArray->msg);

          return redirect('/mis-envios')->with('warning', $result);
        }

        $nroOrdenPedidoModificado = $resultArray->entity->nroOrdenPedido;
        $importePickup = $resultArray->entity->importePickup;
        $importePickup = str_replace("$", "", $importePickup);
        $importePickup = str_replace(",", ".", $importePickup);
        $importePickup = (float)$importePickup;

        $nroOrdenPedidoModificado = $resultArray->entity->nroOrdenPedido;
        $nroOrdenPedidoModificado = str_replace("$", "", $nroOrdenPedidoModificado);
        $nroOrdenPedidoModificado = str_replace(".", "", $nroOrdenPedidoModificado);
        $nroOrdenPedidoModificado = str_replace(",", ".", $nroOrdenPedidoModificado);
        $nroOrdenPedidoModificado = (float)$nroOrdenPedidoModificado;

        if( $nroOrdenPedidoModificado != (float)$idpedidosCheckout[0]){
          $montoPickup = $nroOrdenPedidoModificado;
        }
        else {
          $montoPickup = -1;
        }

          $filtros = "@p_id_user = '".Auth::user()->id."'";
          $filtros .= ", @p_numero_oferta = '".$resultArray->entity->nroOferta."'";
          $filtros .= ", @p_id_pedido = '".$nroOrdenPedidoOriginal."'";

          $filtros .= ", @p_fechaProximoPickup = '".$datos['listaDeEnviosAPreimponer'][0]['fechaPickup']."'";
          
          $filtros .= ", @p_montoPickUP = '".$montoPickup."'";

          $filtros .= ", @p_materialSAPPickUp = '".$datos['listaDeEnviosAPreimponer'][0]['materialPickup']."'";

          $qsql = "exec dbo.[WEB_PICKUP_INSERT] ".$filtros;
          $result = DB::select($qsql);


        if(isset( $resultArray->cod ) && ( $resultArray->cod == 0 ) ){        
          $enviosCheckout->nroOferta = "";
          $enviosCheckout->importeTotal = "";

          ///////////////////////////////////////
          foreach ( $resultArray->entity->listaDeEnviosAPreimponer as $envioAPreimponer) {
            if($envioAPreimponer->texto != null){
              $texto_posicion = true;
            }
          }
          /////////////////////////////////////// 

          //Se utilizan en la TPL
          if(isset( $resultArray->entity->nroOferta ) and isset($resultArray->entity->importeTotal)){
            $enviosCheckout->nroOferta = $resultArray->entity->nroOferta;
            $enviosCheckout->importeTotal = $resultArray->entity->importeTotal;
                                
            if( !isset ($resultArray->entity->listaDeEnviosAPreimponer[0]->precioUnitario) && $resultArray->entity->listaDeEnviosAPreimponer[0]->precioUnitario == NULL ){
                  
                $objCom = new comunesController();  
                $objCom->auditar($request,$usu_id, "checkout","PedidosController\\checkout",'{"user_id":"'.$usu_id.'"," error": "Estado ERROR" ,"msg":"No se pudo realizar la cotizacion del envio"}');

              return redirect('/mis-envios')->with('warning', 'Hay envíos que tienen errores, por favor corregir y volvé a intentar cotizarlos.');
            }
                
            $enviosCheckout[0]['cantidad'] = $resultArray->entity->listaDeEnviosAPreimponer[0]->cantidad;
            $enviosCheckout[0]['precioUnitario'] = $resultArray->entity->listaDeEnviosAPreimponer[0]->precioUnitario;
            //dd($enviosCheckout, $resultArray->entity->listaDeEnviosAPreimponer);
            //Guardo datos de los envios -- Pensando que se respeta el order de envio
            for ($i=0; $i< COUNT($resultArray->entity->listaDeEnviosAPreimponer);$i++){
              //dd($resultArray->entity->listaDeEnviosAPreimponer, $enviosCheckout[$i]->id);
              $env = Envios::find($enviosCheckout[$i]->id);
              $env->precioUnitario = $resultArray->entity->listaDeEnviosAPreimponer[$i]->precioUnitario;
              $env->precioTotal = $resultArray->entity->listaDeEnviosAPreimponer[$i]->precioTotal;
              $env->importeTotalPosicion = $resultArray->entity->listaDeEnviosAPreimponer[$i]->importeTotalPosicion;
              $env->nroPosicion = $resultArray->entity->listaDeEnviosAPreimponer[$i]->nroPosicion;      
              $env->save();
            } 
          }
          else {                        
            $subj = "WS validoPreimposiciones"; 
            $msg = "Sin número de Oferta o Importe total, no se pudo realizar la cotizacion total del pedido";
            
            $email = ParametroController::getParametro('MAIL_ERROR'); 
            $email_CC = ParametroController::getParametro('MAIL_ERROR_CC');   
                      
            //mando mails 
            CustomLogger::logError(43, $msg);
            //\Mail::to( $email )->cc( $email_CC )->send(new ErrorMail($user, $msg, $subj));
                
            // $objCom = new comunesController();  
            // $objCom->auditar($request,$usu_id, "checkout","PedidosController\\checkout",'{"user_id":"'.$usu_id.'"," error": "Estado ERROR" ,"msg":"No se pudo realizar la cotizacion total del pedido"}');

            return redirect('/mis-envios')->with('warning', 'Ocurrió un problema y no pudimos realizar la cotización total del pedido, por favor, vuelva a intentar en unos minutos.');
          }
          
          for ($x=0;$x<COUNT($enviosCheckout);$x++){
            if ( (isset($resultArray->entity->listaDeEnviosAPreimponer[$x]->precioUnitario)) && (isset($enviosCheckout[$x])) )
              $enviosCheckout[$x]['precioUnitario'] = str_replace(".", ",",$resultArray->entity->listaDeEnviosAPreimponer[$x]->precioUnitario);
          }
          
          $importeTotal_bkp = $enviosCheckout->importeTotal;                        
          $enviosCheckout->importeTotal= $enviosCheckout->importeTotal?str_replace(".", ",",$enviosCheckout->importeTotal):0;
            
          //$pedidosInicial = Pedidos::where('id_estado_pedido', $estadoPedido)->where( 'id_user', Auth::id())->orderBy('created_at', 'DESC')->limit(1)->get();
                    
          //Guardo Oferta y Importe por Pedido
          $pedido = \App\Pedidos::find($pedidos[0]->id);
          $pedido->numero_oferta = $resultArray->entity->nroOferta;
          $pedido->monto =  $resultArray->entity->importeTotal;

          $monto = $pedido->monto;

          $pedido->monto = str_replace('$',"",$pedido->monto);
          $pedido->monto = str_replace('.',"",$pedido->monto);
          $pedido->monto = str_replace(',',".",$pedido->monto);
          
          $pedido->monto = (float)trim($pedido->monto);

          //dd($pedido->monto);

          $pedido->save();
                        
        }
        else {
          $error = 'Se produjo un error vuelvé a intentarlo en unos minutos';
                  
          $msg = "WS realizarCotizacion - Estado: ERROR  \n" ;
          $msg .=  $resultArray->msg . "\n";

          $msgLog = "WS realizarCotizacion - Estado: ERROR " . $resultArray->msg;
          
          $user = '';
          if(isset(Auth::user()->name)){
            $user = Auth::user();
            $usu_id = Auth::user()->id; 
          }
          
          $subj = "WS validoPreimposiciones";
                              
          $email = ParametroController::getParametro('MAIL_ERROR'); 
          $email_CC = ParametroController::getParametro('MAIL_ERROR_CC');   
                    
          //mando mails 
          CustomLogger::logError(44, $msgLog);
          //\Mail::to( $email )->cc( $email_CC )->send(new ErrorMail($user, $msg, $subj));
                  
          // $objCom = new comunesController();  
          // $objCom->auditar($request,$usu_id, "checkout","PedidosController\\checkout",'{"user_id":"'.$usu_id.'"," error": "Estado ERROR" ,"msg":"'.$msg.'"}');

          return redirect('/mis-envios')->with('warning', 'Ocurrió un problema y no pudimos realizar la cotización de tu pedido, por favor te pedimos que intentes en unos minutos, si aún no pudiste operar, por favor comunícate con nuestro centro de ayuda.');
          
        }
      } 

      //Si no hay envios en checkout lo redirecciono a pedido
      if(count($enviosCheckout) > 0){
      
        $sucursalesController = new SucursalesController(); 

        $hprv = $sucursalesController->provincias();

        $provincias = array();
        $estados = array();
            
        if (isset($hprv) && !isset($hprv["cod"])){
          
          for ($i=0;$i<COUNT($hprv);$i++){
            $provincias[$hprv[$i]["codigo"]] = $hprv[$i]["nombre"];
          }
          
          $envios = array();
          foreach($enviosCheckout as $envio){
            $envios[] = $envio->origen_provincia_nombre = (isset($provincias[$envio->origen_provincia_cotiza]))?$provincias[$envio->origen_provincia_cotiza]:"";
            $envios[] = $envio->destino_provincia_nombre = (isset($provincias[$envio->destino_provincia]))?$provincias[$envio->destino_provincia]:"";
            $envios[] = $envio->ancho = str_replace('.',',', sprintf("%01.3f", $envio->ancho) );    
            $envios[] = $envio->altura =  str_replace('.',',', sprintf("%01.3f", $envio->altura) );   
            $envios[] = $envio->largo =  str_replace('.',',', sprintf("%01.3f", $envio->largo) );   
            $envios[] = $envio->peso =  str_replace('.',',', sprintf("%01.3f", $envio->peso) ); 
        
          }
        }
        else {  
          return redirect('/mis-envios')->with('warning', 'Se ha producido un error, por favor vuelva a intentar en unos minutos.');
        }
          
        $saldoController = new SaldoController();
        $saldoActual = $saldoController->getSaldoValor( $request );

        $mercadopago_habilitado_id = ParametroController::getParametro('WEB_MERCADOPAGO_HABILITADO');   // add line kb-61
        $mercadopago_habilitado = false;                                // add line kb-61
        if ( Auth::id() == $mercadopago_habilitado_id || $mercadopago_habilitado_id == "0" ) {
          $mercadopago_habilitado = true;
        }
        
        $tiene_descuento = false;
        if( $resultArray->cod == 0 ){
          for($i = 0; $i < count($enviosCheckout); $i++) {
            if( $resultArray->entity->listaDeEnviosAPreimponer[$i]->importeDescPosicion != ""){
              $tiene_descuento = true;
              break;
            }
          }
        }

        $usuario = $objCom->devolverPadreWS();
        $nroCliente = $usuario->cliente;

        
        ///////////////////////////////////////////////////////////////
        $CuentaCorrienteController = new CuentaCorrienteController();
        $cuentaCorriente =  $CuentaCorrienteController->consultarSaldo($nroCliente);

        //$cuentacorriente_habilitado = session("usuario_cuentacorriente_tiene", false);
        $cuentacorriente_habilitado =  $cuentaCorriente->flag_cta_cte == 'SI' ? true : false;
        $cuentacorriente_bloqueada = session("usuario_cuentacorriente_bloqueada", false);
        $saldo_habilitado = true;
        $flag_mensaje = "";

        if($cuentacorriente_bloqueada == true){
          $response_ws = $CuentaCorrienteController->consultarSaldo( $nroCliente );
          
          if ( $response_ws->obs1 != "" || $response_ws->obs1 != null ) { 
            $flag_mensaje = $response_ws->obs1;
          }
        }

        if ($cuentaCorriente->error == false){
          $imp_descubierto = (float)$cuentaCorriente->imp_descubierto;
        } else {
          $imp_descubierto = 0.00;
        }

        $mostrar_mensaje_cc = false;
        $mensaje_cc = "";

        $saldoActual = str_replace("$", "", $saldoActual);
        $saldoActual = str_replace(".", "", $saldoActual);
        $saldoActual = str_replace(",", ".", $saldoActual);

        $importeTotal = $importeTotal_bkp;
        $importeTotal = str_replace("$", "", $importeTotal);
        $importeTotal = str_replace(".", "", $importeTotal);
        $importeTotal = str_replace(",", ".", $importeTotal);
        $importeTotal = (float)$importeTotal;

        if ($cuentacorriente_habilitado) {
          if ( $saldoActual + $imp_descubierto < $importeTotal ){
            $cuentacorriente_habilitado = false;
            $saldo_habilitado = false;
            $mostrar_mensaje_cc = true;
            $mensaje_cc = "El precio de este pedido supera tu límite de crédito y/o tu saldo disponible. ¡No te preocupes! Podés abonarlo utilizando los medios de pago alternativos.";
          }
        }
        
        return view('pedido.checkout', [
            'medios' => MediosDePago::where([  
              ['proveedor', '=', 'SPS Decidir'], 
              ['activa', '=', '1'] 
            ])->get(),
            'saldo' => $saldoActual,
            'envios' => $enviosCheckout,
            'mercadopago_habilitado' => $mercadopago_habilitado, // add line kb-61

          'tiene_descuento' => $tiene_descuento,
          'cotizacion' => $resultArray,
          'texto_posicion' => $texto_posicion,
          'nroCliente' => $nroCliente,
          'imp_descubierto' => $imp_descubierto,
          'cuentacorriente_habilitado' => $cuentacorriente_habilitado,
          'cuentacorriente_bloqueada' => $cuentacorriente_bloqueada,
          'saldo_habilitado' => $saldo_habilitado,
          'mostrar_mensaje_cc' => $mostrar_mensaje_cc,
          'mensaje_cc' => $mensaje_cc,
          'flag_mensaje' => $flag_mensaje,
					'origen' => 'envio'
        ]);
      } else {
        return redirect('/mis-envio')->with('warning', 'sale porque no hay nada');
      }
    } else {
      return redirect('/');
    }
  }
  public function  checkoutCla(Request $request)
  {
    //dd('En mantenimiento..');
    //return redirect('/mis-envios');
    $method = $request->method();

    //Envios seleccionados
    //if ($request->isMethod('post')){
    // $swapIdPedidos = session('pedidosCla');
    //$envios_seleccionados = explode(";", $request->id_envios);
    // $envios_seleccionados = explode(";", $swapIdPedidos);


        $envios_seleccionados = explode(";", $request->id_envios);

    /*
    28/09/2023 - CA.
    Esto se agrega de manera temporal ya que surge un error al dar click en 'Atras'
    o 'Cancelar' al momento de recargar saldo. El error se deba a que se esta tratando
    de usar un id_pedido que no existe, no se puede redirigir desde js ya que
    previo se hacen validaciones desde controlador sobre N pedido. Por lo tanto
    hasta que no se redefina una nueva logica, al momento de no tener un id_pedido valido
    en el request o el swap de session, lo redirecciona al /message-home por pedido
    de Juan Carlos 
    */
    if (isset($envios_seleccionados)) {
      // dd("test");
      // return redirect('/checkout');
      return redirect('/checkout')->with('test', $envios_seleccionados);

      // return redirect('/message-home');

    }
    //}
    //Valida si el usuario esta logueado
    $userController = new \App\Http\Controllers\UserController();
    if ($userController->loginCheck() == false) {
      return redirect('/logout');
    }

    $nroCliente = null;


    if (Auth::id()) {
      $user = Auth::user();
      $usu_id = Auth::user()->id;

      //find estado pedido = cart
      $estadoInicial = EstadosPedidosController::getEstadoPedidoId('cart');
      //find estado pedido = checkout
      $estadoPedido = EstadosPedidosController::getEstadoPedidoId('checkout');
      //Estado Envio cargado
      $estadoEnvio = EstadosEnviosController::getEstadoEnvioId('loaded');
      //Estado Envio en proceso de pago
      $estadoEnvioPago = EstadosEnviosController::getEstadoEnvioId('payment');

      $materialPickUp = ParametroController::getParametro('MATERIAL_PICKUP');
      $materialPickUpUP = ParametroController::getParametro('MATERIAL_PICKUP_UP');

      $texto_posicion = false;
      // //////////////////////////////////
      $objCom = new comunesController();
      $usuarioPadre = $objCom->devolverDomicilioPadre();

      //$nroCliente = $usuarioPadre["nrocliente"];

      //-- evaluar si esto es necesario
      if ($usuarioPadre != null) {
        $usuario_id = $usuarioPadre->id;
      } else {
        $usuario_id =  Auth::user()->id;
      }
      $url = WSController::getWS('novedadesPickup');

      $ws = new WSController();
      $result = $ws->clientMetod(
        $url,
        array(
          'nroCliente' => $usuarioPadre["nrocliente"]
        ),
        'POST'
      );
      $resultArrayNovedadesPickUp = json_decode($result);

      // /////////////////////////////////////
      //dd($envios_seleccionados, $estadoEnvioPago);
      //Envios
      //$envios_seleccionados[] = '58126';
      Envios::whereIn('id', $envios_seleccionados)->update(['id_estado' => $estadoEnvioPago]);
      //dd(Envios::whereIn('id', $envios_seleccionados)->get());
      $envios = Envios::whereIn('id', $envios_seleccionados)->get();

      $pedidos = Pedidos::where('id', $envios[0]->id_pedido)->get();
      //dd('break', $envios, $pedidos);

      if (!isset($pedidos[0])) {

        //$this->cargaEnvioPost($request);
        //$pedidos = Pedidos::where('id', $envios[0]->id_pedido)->get();
        return redirect('/mis-envios')->with('warning', 'Por favor, inicia tu pedido de envio.');
      }

      //dd($envios, $pedidos, $estadoInicial, $estadoPedido);

      $pedidos[0]->id_estado_pedido = $estadoPedido;
      $pedidos[0]->save();

      // Historial Pedido
      $newPedido = new PedidosHistorial;
      $newPedido->id_pedido = $envios[0]->id_pedido;
      $newPedido->id_user =  Auth::user()->id;
      $newPedido->id_estado_pedido = $estadoPedido;
      $newPedido->save();

      $pedidosCheckout = $pedidos;
      $enviosCheckout = $envios;

      //dd($estadoPedido, $pedidosCheckout, $envios, $pedidos);

      $idpedidosCheckout[] = $pedidosCheckout[0]->id;

      if (isset($enviosCheckout[0])) {
        $objCom = new comunesController();
        $usuarioPadre = $objCom->devolverPadre();
        $idCliente = $usuarioPadre->extradata->nroCliente;

        $datos = array();
        $datos = array(
          "nroOrdenPedido" => $pedidosCheckout[0]->id,
          "nroCliente" => $idCliente,
        );

        foreach ($enviosCheckout as $envio) {
          if ($envio->codigo_de_material_SAP == NULL) {
            $objCom = new comunesController();
            $objCom->auditar($request, $usu_id, "checkout", "PedidosController\\checkout", '{"user_id":"' . $usu_id . '"," error": "Estado ERROR" ,"msg":"No se pudo obtener el material SAP del envio"}');

            return redirect('/mis-envios')->with('warning', 'Por favor, verifica que existen errores en tus envios.');
          }

          $material = $materialPickUp;
          if ($envio->tipo_producto == 'UP') {
            $material = $materialPickUpUP;
          }

          $datos["listaDeEnviosAPreimponer"][] = array(
            "materialSAP" => $envio->codigo_de_material_SAP,
            "cantidad" => $envio->cantidad,
            "marcaFranqueo" => "",

            "cupon" => "",
            "materialPickup" => $envio->logistica == 'pickup' ? $material : null,
            // "fechaPickup" => $envio->logistica == 'pickup' ? $resultArrayNovedadesPickUp->entity->fecha_prox_pickup : null,
            "fechaPickup" => $resultArrayNovedadesPickUp->entity->fecha_prox_pickup
          );
        }

        // --------------------------
        $nroOrdenPedidoOriginal = $datos['nroOrdenPedido'];

        $ws = new WSController();

        // Obtengo URL
        $url = WSController::getWS('realizarCotizacion');

        $result = $ws->clientMetodPost($url, $datos);

        $resultArray = json_decode($result);

        if (isset($resultArray->cod) && ($resultArray->cod != 0)) {
          $toReplace = array("0", "1", "2", "3", "4", "5", "6", "7", "8", "9", "-");
          $result = str_replace($toReplace, "", $resultArray->msg);

          return redirect('/mis-envios')->with('warning', $result);
        }

        $nroOrdenPedidoModificado = $resultArray->entity->nroOrdenPedido;
        $importePickup = $resultArray->entity->importePickup;
        $importePickup = str_replace("$", "", $importePickup);
        $importePickup = str_replace(",", ".", $importePickup);
        $importePickup = (float)$importePickup;

        $nroOrdenPedidoModificado = $resultArray->entity->nroOrdenPedido;
        $nroOrdenPedidoModificado = str_replace("$", "", $nroOrdenPedidoModificado);
        $nroOrdenPedidoModificado = str_replace(".", "", $nroOrdenPedidoModificado);
        $nroOrdenPedidoModificado = str_replace(",", ".", $nroOrdenPedidoModificado);
        $nroOrdenPedidoModificado = (float)$nroOrdenPedidoModificado;

        if ($nroOrdenPedidoModificado != (float)$idpedidosCheckout[0]) {
          $montoPickup = $nroOrdenPedidoModificado;
        } else {
          $montoPickup = -1;
        }

        $filtros = "@p_id_user = '" . Auth::user()->id . "'";
        $filtros .= ", @p_numero_oferta = '" . $resultArray->entity->nroOferta . "'";
        $filtros .= ", @p_id_pedido = '" . $nroOrdenPedidoOriginal . "'";

        $filtros .= ", @p_fechaProximoPickup = '" . $datos['listaDeEnviosAPreimponer'][0]['fechaPickup'] . "'";

        $filtros .= ", @p_montoPickUP = '" . $montoPickup . "'";

        $filtros .= ", @p_materialSAPPickUp = '" . $datos['listaDeEnviosAPreimponer'][0]['materialPickup'] . "'";

        $qsql = "exec dbo.[WEB_PICKUP_INSERT] " . $filtros;
        $result = DB::select($qsql);


        if (isset($resultArray->cod) && ($resultArray->cod == 0)) {
          $enviosCheckout->nroOferta = "";
          $enviosCheckout->importeTotal = "";

          ///////////////////////////////////////
          foreach ($resultArray->entity->listaDeEnviosAPreimponer as $envioAPreimponer) {
            if ($envioAPreimponer->texto != null) {
              $texto_posicion = true;
            }
          }
          /////////////////////////////////////// 

          //Se utilizan en la TPL
          if (isset($resultArray->entity->nroOferta) and isset($resultArray->entity->importeTotal)) {
            $enviosCheckout->nroOferta = $resultArray->entity->nroOferta;
            $enviosCheckout->importeTotal = $resultArray->entity->importeTotal;

            if (!isset($resultArray->entity->listaDeEnviosAPreimponer[0]->precioUnitario) && $resultArray->entity->listaDeEnviosAPreimponer[0]->precioUnitario == NULL) {

              $objCom = new comunesController();
              $objCom->auditar($request, $usu_id, "checkout", "PedidosController\\checkout", '{"user_id":"' . $usu_id . '"," error": "Estado ERROR" ,"msg":"No se pudo realizar la cotizacion del envio"}');

              return redirect('/mis-envios')->with('warning', 'Hay envíos que tienen errores, por favor corregir y volvé a intentar cotizarlos.');
            }

            $enviosCheckout[0]['cantidad'] = $resultArray->entity->listaDeEnviosAPreimponer[0]->cantidad;
            $enviosCheckout[0]['precioUnitario'] = $resultArray->entity->listaDeEnviosAPreimponer[0]->precioUnitario;
            //dd($enviosCheckout, $resultArray->entity->listaDeEnviosAPreimponer);
            //Guardo datos de los envios -- Pensando que se respeta el order de envio
            for ($i = 0; $i < COUNT($resultArray->entity->listaDeEnviosAPreimponer); $i++) {
              //dd($resultArray->entity->listaDeEnviosAPreimponer, $enviosCheckout[$i]->id);
              $env = Envios::find($enviosCheckout[$i]->id);
              $env->precioUnitario = $resultArray->entity->listaDeEnviosAPreimponer[$i]->precioUnitario;
              $env->precioTotal = $resultArray->entity->listaDeEnviosAPreimponer[$i]->precioTotal;
              $env->importeTotalPosicion = $resultArray->entity->listaDeEnviosAPreimponer[$i]->importeTotalPosicion;
              $env->nroPosicion = $resultArray->entity->listaDeEnviosAPreimponer[$i]->nroPosicion;
              $env->save();
            }
          } else {
            $subj = "WS validoPreimposiciones";
            $msg = "Sin número de Oferta o Importe total, no se pudo realizar la cotizacion total del pedido";

            $email = ParametroController::getParametro('MAIL_ERROR');
            $email_CC = ParametroController::getParametro('MAIL_ERROR_CC');

            //mando mails 
            CustomLogger::logError(45, $msg);
            //\Mail::to($email)->cc($email_CC)->send(new ErrorMail($user, $msg, $subj));

            // $objCom = new comunesController();
            // $objCom->auditar($request, $usu_id, "checkout", "PedidosController\\checkout", '{"user_id":"' . $usu_id . '"," error": "Estado ERROR" ,"msg":"No se pudo realizar la cotizacion total del pedido"}');

            return redirect('/mis-envios')->with('warning', 'Ocurrió un problema y no pudimos realizar la cotización total del pedido, por favor, vuelva a intentar en unos minutos.');
          }

          for ($x = 0; $x < COUNT($enviosCheckout); $x++) {
            if ((isset($resultArray->entity->listaDeEnviosAPreimponer[$x]->precioUnitario)) && (isset($enviosCheckout[$x])))
              $enviosCheckout[$x]['precioUnitario'] = str_replace(".", ",", $resultArray->entity->listaDeEnviosAPreimponer[$x]->precioUnitario);
          }

          $importeTotal_bkp = $enviosCheckout->importeTotal;
          $enviosCheckout->importeTotal = $enviosCheckout->importeTotal ? str_replace(".", ",", $enviosCheckout->importeTotal) : 0;

          //$pedidosInicial = Pedidos::where('id_estado_pedido', $estadoPedido)->where( 'id_user', Auth::id())->orderBy('created_at', 'DESC')->limit(1)->get();

          //Guardo Oferta y Importe por Pedido
          $pedido = \App\Pedidos::find($pedidos[0]->id);
          $pedido->numero_oferta = $resultArray->entity->nroOferta;
          $pedido->monto =  $resultArray->entity->importeTotal;

          $monto = $pedido->monto;

          $pedido->monto = str_replace('$', "", $pedido->monto);
          $pedido->monto = str_replace('.', "", $pedido->monto);
          $pedido->monto = str_replace(',', ".", $pedido->monto);

          $pedido->monto = (float)trim($pedido->monto);

          //dd($pedido->monto);

          $pedido->save();
        } else {
          $error = 'Se produjo un error vuelvé a intentarlo en unos minutos';

          $msg = "WS realizarCotizacion - Estado: ERROR  \n";
          $msg .=  $resultArray->msg . "\n";

          $msgLog = "WS realizarCotizacion - Estado: ERROR ". $resultArray->msg;
          $user = '';
          if (isset(Auth::user()->name)) {
            $user = Auth::user();
            $usu_id = Auth::user()->id;
          }

          $subj = "WS validoPreimposiciones";

          $email = ParametroController::getParametro('MAIL_ERROR');
          $email_CC = ParametroController::getParametro('MAIL_ERROR_CC');

          //mando mails 
          CustomLogger::logError(46, $msgLog);
          //\Mail::to($email)->cc($email_CC)->send(new ErrorMail($user, $msg, $subj));

          // $objCom = new comunesController();
          // $objCom->auditar($request, $usu_id, "checkout", "PedidosController\\checkout", '{"user_id":"' . $usu_id . '"," error": "Estado ERROR" ,"msg":"' . $msg . '"}');

          return redirect('/mis-envios')->with('warning', 'Ocurrió un problema y no pudimos realizar la cotización de tu pedido, por favor te pedimos que intentes en unos minutos, si aún no pudiste operar, por favor comunícate con nuestro centro de ayuda.');
        }
      }

      //Si no hay envios en checkout lo redirecciono a pedido
      if (count($enviosCheckout) > 0) {

        $sucursalesController = new SucursalesController();

        $hprv = $sucursalesController->provincias();

        $provincias = array();
        $estados = array();

        if (isset($hprv) && !isset($hprv["cod"])) {

          for ($i = 0; $i < COUNT($hprv); $i++) {
            $provincias[$hprv[$i]["codigo"]] = $hprv[$i]["nombre"];
          }

          $envios = array();
          foreach ($enviosCheckout as $envio) {
            $envios[] = $envio->origen_provincia_nombre = (isset($provincias[$envio->origen_provincia_cotiza])) ? $provincias[$envio->origen_provincia_cotiza] : "";
            $envios[] = $envio->destino_provincia_nombre = (isset($provincias[$envio->destino_provincia])) ? $provincias[$envio->destino_provincia] : "";
            $envios[] = $envio->ancho = str_replace('.', ',', sprintf("%01.3f", $envio->ancho));
            $envios[] = $envio->altura =  str_replace('.', ',', sprintf("%01.3f", $envio->altura));
            $envios[] = $envio->largo =  str_replace('.', ',', sprintf("%01.3f", $envio->largo));
            $envios[] = $envio->peso =  str_replace('.', ',', sprintf("%01.3f", $envio->peso));
          }
        } else {
          return redirect('/mis-envios')->with('warning', 'Se ha producido un error, por favor vuelva a intentar en unos minutos.');
        }

        $saldoController = new SaldoController();
        $saldoActual = $saldoController->getSaldoValor($request);

        $mercadopago_habilitado_id = ParametroController::getParametro('WEB_MERCADOPAGO_HABILITADO');   // add line kb-61
        $mercadopago_habilitado = false;                                // add line kb-61
        if (Auth::id() == $mercadopago_habilitado_id || $mercadopago_habilitado_id == "0") {
          $mercadopago_habilitado = true;
        }

        $tiene_descuento = false;
        if ($resultArray->cod == 0) {
          for ($i = 0; $i < count($enviosCheckout); $i++) {
            if ($resultArray->entity->listaDeEnviosAPreimponer[$i]->importeDescPosicion != "") {
              $tiene_descuento = true;
              break;
            }
          }
        }

        $usuario = $objCom->devolverPadreWS();
        $nroCliente = $usuario->cliente;


        ///////////////////////////////////////////////////////////////
        $CuentaCorrienteController = new CuentaCorrienteController();
        $cuentaCorriente =  $CuentaCorrienteController->consultarSaldo($nroCliente);

        //$cuentacorriente_habilitado = session("usuario_cuentacorriente_tiene", false);
        $cuentacorriente_habilitado =  $cuentaCorriente->flag_cta_cte == 'SI' ? true : false;
        $cuentacorriente_bloqueada = session("usuario_cuentacorriente_bloqueada", false);
        $saldo_habilitado = true;
        $flag_mensaje = "";

        if ($cuentacorriente_bloqueada == true) {
          $response_ws = $CuentaCorrienteController->consultarSaldo($nroCliente);

          if ($response_ws->obs1 != "" || $response_ws->obs1 != null) {
            $flag_mensaje = $response_ws->obs1;
          }
        }

        if ($cuentaCorriente->error == false) {
          $imp_descubierto = (float)$cuentaCorriente->imp_descubierto;
        } else {
          $imp_descubierto = 0.00;
        }

        $mostrar_mensaje_cc = false;
        $mensaje_cc = "";

        $saldoActual = str_replace("$", "", $saldoActual);
        $saldoActual = str_replace(".", "", $saldoActual);
        $saldoActual = str_replace(",", ".", $saldoActual);

        $importeTotal = $importeTotal_bkp;
        $importeTotal = str_replace("$", "", $importeTotal);
        $importeTotal = str_replace(".", "", $importeTotal);
        $importeTotal = str_replace(",", ".", $importeTotal);
        $importeTotal = (float)$importeTotal;

        if ($cuentacorriente_habilitado) {
          if ($saldoActual + $imp_descubierto < $importeTotal) {
            $cuentacorriente_habilitado = false;
            $saldo_habilitado = false;
            $mostrar_mensaje_cc = true;
            $mensaje_cc = "El precio de este pedido supera tu límite de crédito y/o tu saldo disponible. ¡No te preocupes! Podés abonarlo utilizando los medios de pago alternativos.";
          }
        }

        return view('pedido.checkout', [
          'medios' => MediosDePago::where([
            ['proveedor', '=', 'SPS Decidir'],
            ['activa', '=', '1']
          ])->get(),
          'saldo' => $saldoActual,
          'envios' => $enviosCheckout,
          'mercadopago_habilitado' => $mercadopago_habilitado, // add line kb-61

          'tiene_descuento' => $tiene_descuento,
          'cotizacion' => $resultArray,
          'texto_posicion' => $texto_posicion,
          'nroCliente' => $nroCliente,
          'imp_descubierto' => $imp_descubierto,
          'cuentacorriente_habilitado' => $cuentacorriente_habilitado,
          'cuentacorriente_bloqueada' => $cuentacorriente_bloqueada,
          'saldo_habilitado' => $saldo_habilitado,
          'mostrar_mensaje_cc' => $mostrar_mensaje_cc,
          'mensaje_cc' => $mensaje_cc,
          'flag_mensaje' => $flag_mensaje,
        ]);
      } else {
        return redirect('/mis-envio')->with('warning', 'sale porque no hay nada');
      }
    } else {
      return redirect('/');
    }    
  }

  public function reviewToCheckoutCla(Request $request)
  {
    // dd($request->all());
    $id_pedido = (int)$request->id_ped;

    if (!is_numeric($id_pedido)) {
      return redirect('/mis-envios')->with('warning', 'No se pudo realizar la operación, intentá nuevamente en unos minutos. - 01');
    }

    $checkout = EstadosPedidosController::getEstadoPedidoId('checkout');
    $review = EstadosPedidosController::getEstadoPedidoId('review');
    $estadoPagoSaldo = EstadosPedidosController::getEstadoPedidoId('payment_saldo');
    $estadoPagoDecidir = EstadosPedidosController::getEstadoPedidoId('payment_decidir');
    $abandonado = EstadosPedidosController::getEstadoPedidoId('abandoned');

    // Valido que sea el usuario y este en estado review
    $pedido = Pedidos::where('id_user', Auth::id())->where('id', $id_pedido)->orderBy('id', 'DESC')->limit(1)->get();
    //dd($checkout, $review, $estadoPagoSaldo, $estadoPagoDecidir, $abandonado, $pedido);

    if (isset($pedido[0])) {
      if ($pedido[0]->id_estado_pedido == $review ||  $pedido[0]->id_estado_pedido == $estadoPagoDecidir ||  $pedido[0]->id_estado_pedido == $estadoPagoSaldo) {
        if ($pedido[0]->numero_oferta != NULL) {
          $pedidoMod = Pedidos::find($request->id_ped);
          $pedidoMod->id_estado_pedido = $checkout;
          $pedidoMod->save();

          $id = DB::table('pedidos_historial')->insertGetId(
            [
              'id_pedido' => $pedido[0]->id,
              'id_user' => Auth::user()->id,
              'id_estado_pedido' => $checkout
            ]
          );
        } else {
          $pedidoMod = Pedidos::find($request->id_ped);
          $pedidoMod->id_estado_pedido = $abandonado;
          $pedidoMod->save();

          $id = DB::table('pedidos_historial')->insertGetId(
            [
              'id_pedido' => $pedido[0]->id,
              'id_user' => Auth::user()->id,
              'id_estado_pedido' => $abandonado
            ]
          );
        }
        //dd($request);
        return $this->checkoutCla($request);
      }
    }
    return redirect('/mis-envios');
  }
  // Pasa de estado Review a Checkout
  public function reviewToCheckout(Request $request){

    $id_pedido = (int)$request->id_ped;

    if( !is_numeric( $id_pedido  )){
      return redirect('/mis-envios')->with('warning', 'No se pudo realizar la operación, intentá nuevamente en unos minutos. - 01');
    }

    $checkout = EstadosPedidosController::getEstadoPedidoId( 'checkout' );
    $review = EstadosPedidosController::getEstadoPedidoId( 'review' );
    $estadoPagoSaldo = EstadosPedidosController::getEstadoPedidoId( 'payment_saldo' );
    $estadoPagoDecidir = EstadosPedidosController::getEstadoPedidoId( 'payment_decidir' );
    $abandonado = EstadosPedidosController::getEstadoPedidoId( 'abandoned' );

    // Valido que sea el usuario y este en estado review
    $pedido = Pedidos::where( 'id_user', Auth::id() )->where('id', $id_pedido )->orderBy('id', 'DESC')->limit(1)->get();

    if(isset($pedido[0])){
      if( $pedido[0]->id_estado_pedido == $review ||  $pedido[0]->id_estado_pedido == $estadoPagoDecidir ||  $pedido[0]->id_estado_pedido == $estadoPagoSaldo){

        if($pedido[0]->numero_oferta != NULL){

          $pedidoMod = Pedidos::find( $request->id_ped );
          $pedidoMod->id_estado_pedido = $checkout;
          $pedidoMod->save();

          $id = DB::table('pedidos_historial')->insertGetId(
            ['id_pedido' => $pedido[0]->id,
              'id_user' => Auth::user()->id,
              'id_estado_pedido' => $checkout
            ]
          );

        }else{

          $pedidoMod = Pedidos::find( $request->id_ped );
          $pedidoMod->id_estado_pedido = $abandonado;
          $pedidoMod->save();

          $id = DB::table('pedidos_historial')->insertGetId(
            ['id_pedido' => $pedido[0]->id,
              'id_user' => Auth::user()->id,
              'id_estado_pedido' => $abandonado
            ]
          );
        }
        return $this->checkout($request);
      }
    }

    return redirect('/mis-envios')->with('warning', 'No se pudo realizar la operación, intentá nuevamente en unos minutos. - 02');
  }

  //----  version nuevos envios para nueva vista  -------------------------------------------------//
  public function showModEnvio(Request $request, $origen_envio = null)
  {
    session_start();
    $domicilio_remitente = array();
    $userController = new \App\Http\Controllers\UserController();
    if ($userController->loginCheck() == false) {
      return redirect('/logout');
    }

    $pesoMaximoPermitido = (ParametroController::getParametro('MAXIMO_PERMITIDO_PESO_ENVIO') / 1000);
    $objCom = new comunesController();
    $usuarioPadre = $objCom->devolverDomicilioPadre(); //aca esta llamando a novedadesPickup
    $usuario = $objCom->devolverPadreWS();

    $_tienePickUp = "0";
    $estadoPickup = "";
    $usuarioId = $objCom->getPadreId();
    //--  esto se debe pasar a modelo sp
    $domicilio = Domicilios::where('USU_ID', Auth::user()->id)->where('TIPO_DOMICILIO', 2)->orderBy('created_at', 'DESC')->limit(1)->get();

    //--  test coordenadas  ---------------------------------------------------------------------------//
    $sucursalesController = new SucursalesController;
    $suCoordenadas = $sucursalesController->sucursalesplantaCordenadas();
    //$res["sucursales"] =  SucursalesController::cargoArraySucursales($tipo, $provincia);
    //--------------------------------------------------------------------------------------//
    if (isset($domicilio[0]) && isset($domicilio[0]->ACTIVO)) {
      $url = WSController::getWS('novedadesPickup');
      $ws = new WSController();
      $result = $ws->clientMetod($url, array('nroCliente' => $usuarioPadre["nrocliente"]), 'POST');
      $resultArray = json_decode($result);

      if (($domicilio[0]->ACTIVO == '1' || $domicilio[0]->ACTIVO == 1) && $resultArray->cod != 1 && $resultArray->entity->estadoPickup == 'ACE') {
        $_tienePickUp = true;
      } else {
        $_tienePickUp = false;

        if(($domicilio[0]->ACTIVO == '1' || $domicilio[0]->ACTIVO == 1) && $resultArray->cod != 1 ){
					if($resultArray->entity->estadoPickup == 'REG' ){		
						$estadoPickup = 'Tu solicitud de pickup está siendo evaluada por áreas operativas.';
					}else if($resultArray->entity->estadoPickup == 'REC'){		
						$estadoPickup = 'Tu solicitud de pickup fue rechazada. Tu domicilio no se encuentra dentro de la zona de retiro, puedes cargar otra dirección';
					}
				}
      }
    } else {
      $resultArray = null;
    }

    //si es hijo consulto si el padre tiene pickup activo
    if ($usuarioPadre['attributes']['extradata']->esPadre == false) { //es hijo
      //verificamos el pickup del padre
      $padre_id = $objCom->getPadreId();
      //--  esto se debe pasar a modelo sp
      $domicilio_pickup_padre = Domicilios::where('USU_ID', $padre_id)
        ->where('TIPO_DOMICILIO', 2)
        ->orderBy('created_at', 'DESC')
        ->limit(1)
        ->get();

			//Vuelve a llamar al ws pero con el numero de cliente del padre porque es hijo y necesita saber si esta en revision el dom pickup
			$nroCliente = $usuario->extradata->nroCliente; // la variable $usuario contiene los datos del padre (devolverPadreWS)
			$url = WSController::getWS('novedadesPickup');
			$ws = new WSController();
			$result = $ws->clientMetod($url, array('nroCliente' => $nroCliente), 'POST');
			$resultArray = json_decode($result);
			// dd($resultArray->entity->estadoPickup);

      if ($domicilio_pickup_padre->isNotEmpty() && $domicilio_pickup_padre[0]['ACTIVO'] == 1) {
        $_tienePickUp = true;
      }else{
				$_tienePickUp = false;
				if(($domicilio_pickup_padre->isNotEmpty() && $domicilio_pickup_padre[0]['ACTIVO'] == 1)&& $resultArray->cod != 1 ){
					if($resultArray->entity->estadoPickup == 'REG' ){		
						$estadoPickup = 'Tu solicitud de pickup está siendo evaluada por áreas operativas.';
					}else if($resultArray->entity->estadoPickup == 'REC'){		
						$estadoPickup = 'Tu solicitud de pickup fue rechazada. Tu domicilio no se encuentra dentro de la zona de retiro, puedes cargar otra dirección';
					}
				}
			}
    }
		if (isset($domicilio_pickup_padre)) {
			$tempDomicilioPickUp = $domicilio_pickup_padre;
		}

    //--  esto se debe pasar a modelo sp
    //aca vemos si existen pedidos por tarjeta que no hayan sido cancelados
    $qsql = "exec dbo.[WEB_PAGOS_CANCELADOS] @pUSU_ID = '" . Auth::user()->id . "'";
    $result = DB::select($qsql);
    //Valida si el usuario esta logueado
    $userController = new \App\Http\Controllers\UserController();

    if ($userController->loginCheck() == false) {
      return redirect('/logout');
    }

    if ($this->noDisponePickup($request)) {
      return redirect('/message-home');
    }  // add line kb-132

    $flagF5 = rand();
    Session::put('flagF5', $flagF5);
    $usu_id = Auth::id();
    $ws = new WSController();
    //-- aca estan todo los datos del usuario  --//
    $res_usr = $usuario;
    //-------------------------------------------//
    $nroCliente = $res_usr->extradata->nroCliente;
    $datosAdicionales = new datosAdicController(Auth::user()->id);
    $datosAdicional = $datosAdicionales->traerDatos();

    if (!is_null($datosAdicional[0]->origen_sucursal)) {
      $filtros = "";
      $datoAdicionalSuc = substr($datosAdicional[0]->origen_sucursal, 0, 1);
      $id_usuario = Auth::user()->id;
      //print_r($datoAdicionalSuc);
    } else {
      $datoAdicionalSuc = "";
    }

    //$usuarioPadreDomicilioPickup = $objCom->devolverDomicilioPadre();
    $usuarioPadreDomicilioPickup = $res_usr;
    //si no está en domicilio
    $domic_remitente = new DomicilioRemitenteController();
    if (isset(json_decode($domic_remitente->traerDomicilio($request))->msg->RAZONSOCIAL)) {
      $razonSocial = json_decode($domic_remitente->traerDomicilio($request))->msg->RAZONSOCIAL;
    } else {
      $razonSocial = $usuarioPadreDomicilioPickup->extradata->razonSocial;
    }

    $estadoEnvio = EstadosEnviosController::getEstadoEnvioId('loaded');
    $estadoEnvioEnProceso = EstadosEnviosController::getEstadoEnvioId('payment');
    $estadoEnvioMasivo = EstadosEnviosController::getEstadoEnvioId('masive');
    $estadoEnvioError = EstadosEnviosController::getEstadoEnvioId('paid_out');
    $estadoInicial = EstadosPedidosController::getEstadoPedidoId('cart');
    $estadoDescartado = EstadosEnviosController::getEstadoEnvioId('discarded');

    //Si $origen_envio es nulo entonces se llamo desde get a /envio
    if ($origen_envio == null) {
      $provincia_origen = "";
      $localidad_origen = "";
      $sucursal_origen = "";
    } else {
      //Estos datos se llenan en el caso de que se inserto un envio correctamente y tiene que forzar la provincia, localidad y sucursal de origen para que nunca sean distintas.
      $provincia_origen = $origen_envio["provincia_origen"];
      $localidad_origen = $origen_envio["localidad_origen"];
      $sucursal_origen = $origen_envio["sucursal_origen"];
    }

    if (!$objCom->tieneDatos()) {
      return redirect('datosadicreq');
    }
    //Limpio todos los pedidos pendientes
    $pedidosController = new PedidosController();
    $pedidosController->abandonarPedidosPendientes();

    //$envios = $this->getEnvios($estadoEnvio);
    $sucursalesController = new SucursalesController;
    //$re_padrews = $objCom->devolverPadreWS();

    //$re_padrews = $objCom->devolverDomicilioPadre();
    $re_padrews = $res_usr;

    $datos = array();
    $datos[0] = $re_padrews->extradata;

    $localidades = SucursalesController::localidades($datos[0]->PROVINCIA);
    $sucursalesImpo = SucursalesController::sucursales($datos[0]->PROVINCIA, 0, 'I');

    // Se produjo un error al obtener sucursales o localidades
    if (((isset($localidades["cod"])) && ($localidades["cod"] == 2)) || ((isset($sucursalesImpo["cod"])) && ($sucursalesImpo["cod"] == 2))) {
      Auth::logout();
      return redirect('/')->with('warning', 'Tu sesiÃ³n termino, volvÃ© a ingresar con tu usuario y contraseÃ±a.');
    }

    if (isset($localidades)) {
      foreach ($localidades  as $localidad) {
        if (isset($localidad["codigo"]) && ($localidad["codigo"] == $datos[0]->LOCALIDAD)) {
          $datos[0]->LOCALIDAD_NOMBRE = $localidad["nombre"];
        }
      }
    }

    $limite = ParametroController::getParametro('WEB_LIMITACION_CARGA_ENVIOS');

    //--  esto se debe pasar a modelo sp
    $envios = Envios::from(DB::raw('web_envios WITH (NOLOCK)'))
      ->whereIn('id_estado', [$estadoEnvio, $estadoEnvioEnProceso])
      ->where('id_user', Auth::user()->id)
      ->whereIn('tipo_producto', ['CP', 'EP', 'UP', 'EU'])
      ->limit($limite)
      ->orderBy('origen_provincia', 'ASC')
      ->orderBy('origen_sucursal', 'DESC')
      ->orderBy('id', 'DESC')
      ->get();
    $fecha_actual = date("Y-m-d");
    //resto 3 días
    $fecha_actualizada = date("Y-m-d", strtotime($fecha_actual . "- 2 days"));
    //aca llamamos al nuevo storE PARA ARMAR LA GRILLA DE
    //--  esto se debe pasar a modelo sp
    $qsql = "exec dbo.[WEB_PEDIDOS_PAGADOS] @pUSU_ID = '" . Auth::user()->id . "'";
    $result = DB::select($qsql);
    $envios_erroneos = $result;

    //Si hay envios y vengo de "ck_envio"
    if (isset($envios[0])) {
      if ($objCom->getLastURL() == "ck_envio" &&  $request->flush == TRUE) {
        //--  esto se debe pasar a modelo sp
        //Borro lo que hay en envios
        Envios::where('id_user', '=', Auth::user()->id)
          ->whereIn('id_estado', [$estadoEnvio, $estadoEnvioEnProceso])
          ->update(['id_estado' => $estadoDescartado]);

        return redirect('/envio');
      }
    }

    $enviosProcesados = array();
    $error = '';
    $flag_error = false;
    $lista = array();
    $criterio_sucursal = Session::get('criterio_sucursal');
    $criterio_provincia = Session::get('criterio_provincia');
    Session::forget('criterio_sucursal');
    Session::forget('criterio_provincia');
    $plantas = SucursalesController::sucursalesplanta();
    $cpImpoFixed = "";

    if (isset($envios[0])) {
      foreach ($envios as $envio) {
        $destino_localidad = $envio->destino_localidad;
        $tipo = 'D';
        $sucursalDestino = "";
        if (isset($envio->destino_sucursal) && (trim($envio->destino_sucursal) != '')) {
          if ($envio->tipo_entrega == 'locker') {
            $tipo = 'B';
          }
          if ($envio->tipo_entrega == 'sucursal') {
            $tipo = 'S';
          }
          if (isset($plantas[$envio->destino_sucursal . "_E"]->codPlanta)) {
            $sucursalDestino = $plantas[$envio->destino_sucursal . "_E"]->codPlanta;
            $destino_localidad = $plantas[$envio->destino_sucursal . "_E"]->codPlanta;
          }
        }

        $cpdestino = ($tipo == "D") ? $envio->destino_cp : $cpImpoFixed;
        $valor = str_replace(',', '.', $envio->valor);

        if ((isset($datos[0]->LOCALIDAD)) && (trim($datos[0]->LOCALIDAD) != "")) {
          $remitente_localidad = $datos[0]->LOCALIDAD; //1.1.1
        } else {
          $remitente_localidad = $datos[0]->provincia; //1.1.1
        }

        if ((isset($envio->destino_cod_area_celular)) && (trim($envio->destino_cod_area_celular) != "")) {
          $celular = $envio->destino_cod_area_celular . "" . $envio->destino_celular;
        } else {
          $celular = $envio->destino_celular;
        }

        $esPudo = false; // kb-156 - add line.
        $sucursalImposicion = '';

        if (isset($plantas[$envio->origen_sucursal  . "_I"]->codPlanta)) {
          $sucursalImposicion = $plantas[$envio->origen_sucursal  . "_I"]->codPlanta;
        } else { // kb-156 - add else.
          $esPudo = substr($envio->origen_sucursal, 0, 3) == "999";
          if ($esPudo) {
            $sucursalImposicion = "999";
          }
        }

        $pickupDias = $resultArray ? $resultArray->entity->fecha_prox_pickup : date('Ymd'); //
        $envio->pickupDias;

        $_SESSION["pickupDias_session"] = $pickupDias;
        $pickupTurno = '1'; //$envio->pickupTurno;
        $tnOrigen = '';
        $valorPublicado = '';
        $finishing1 = '';
        $finishing2 = '';
        $finishing3 = '';

        // domicilio Pickup
        if (isset($datos[0]->TIPO) && ($datos[0]->TIPO == 2) && $_tienePickUp == true &&  $request->check_pickup == 'si') {
          $pickupDias =  $datos[0]->DIA_SEMANA;
          $pickupTurno = $datos[0]->RANGO_HORARIO;

          $tnOrigen = '';
          $valorPublicado = '';
          $finishing1 = '';
          $finishing2 = '';
          $finishing3 = '';
        }

        // kb-166 - add if.
        if ($esPudo) {
          $locker_id = substr($envio->origen_sucursal, 3);
          $data_locker_kb_166 = LockerPudoController::getLockerById($locker_id);
          if ($data_locker_kb_166->exist) {
            $finishing3 = $data_locker_kb_166->data_parse->codprov_coma_cp;
          }
        }
        // kb-166 - end if.

        //Origen
        $cod_area_telefono = '';
        if (isset($usuarioPadre->extradata->COD_AREA_TELEFONO)) {
          $cod_area_telefono = $usuarioPadre->extradata->COD_AREA_TELEFONO;
        }

        $alturaRemitente = ''; //'-';

        $cod_area_telefonoRemitente = '';
        if (isset($datos[0]->COD_AREA_TELEFONO)) {
          $cod_area_telefonoRemitente = $datos[0]->COD_AREA_TELEFONO;
        }

        $celularRemitente = '';
        if (isset($datos[0]->CELULAR)) {
          $celularRemitente = $datos[0]->CELULAR;
        }

        $observacionesRemitente = '';
        if (isset($datos[0]->OBSERVACIONES)) {
          $observacionesRemitente = $datos[0]->OBSERVACIONES;
        }

        $filtros = "@pUSUARIO = '" . Auth::user()->id . "'";
        $filtros .= ", @pLOGISTICA  = '" . $envio->logistica . "'";

        //--  esto se debe pasar a modelo sp
        $qsql = "exec dbo.[WEB_DOMICILIO_REMITENTE] " . $filtros;
        $result = DB::select($qsql);

        if (!empty($result)) {
          $domicilio_remitente["razonSocial"] = $envio->origen_nombre;
          $domicilio_remitente["calle"] = $result[0]->calle;
          $domicilio_remitente["altura"] = $result[0]->altura;
          $domicilio_remitente["localidad"] = $result[0]->localidad;
          //--  esto se debe pasar a modelo sp
          $sql = "SELECT user_id FROM WEB_users where id = " . Auth::user()->id . "";
          $exec = DB::select($sql);

          //Sino tiene usuario padre le inserta el domicio pickup si elije esa opcion o sino lo que llega del envio (del select)
          if ($exec[0]->user_id == null || $exec[0]->user_id == "") {
            if ($envio->logistica == 'pickup') {
              $domicilio_remitente["codigoProvincia"] = $domicilio[0]->PROVINCIA;
              $domicilio_remitente["cpremitente"] = $domicilio[0]->CP;
            } else {
              $domicilio_remitente["codigoProvincia"] = $envio->origen_provincia;
              $domicilio_remitente["cpremitente"] = $envio->origen_cp_cotiza;
            }
          } else { //Si tiene usuario padre le inserta el domicilio de este
            /*$domicilio_remitente["codigoProvincia"] = $domicilio_pickup_padre[0]->PROVINCIA;
            $domicilio_remitente["cpremitente"] =  $domicilio_pickup_padre[0]->CP;*/
            if (!isset($domicilio_pickup_padre[0]->PROVINCIA) || $domicilio_pickup_padre[0]->CP) {
              $qsqlD = "exec dbo.[WEB_DOMICILIO_REMITENTE] @pUSUARIO = '" . Auth::user()->id . "'";
              $domicilio_pickup_padre = DB::select($qsqlD);
              $domicilio_remitente["codigoProvincia"] = $domicilio_pickup_padre[0]->Provincia;
              $domicilio_remitente["cpremitente"] =  $domicilio_pickup_padre[0]->cp;
            } else {
              $domicilio_remitente["codigoProvincia"] = $domicilio_pickup_padre[0]->PROVINCIA;
              $domicilio_remitente["cpremitente"] =  $domicilio_pickup_padre[0]->CP;
            }
          }
          $domicilio_remitente["piso"] = $result[0]->piso;
          $domicilio_remitente["codDeAreaTelefonico"] = $result[0]->cod_Area_Telefono;
          $domicilio_remitente["telefono"] = $result[0]->telefono;
          $domicilio_remitente["celular"] = $result[0]->celular;
          $domicilio_remitente["mail"] = $result[0]->email;
          $domicilio_remitente["observacionesDelDomicilio"] = $result[0]->observaciones;
          $domicilio_remitente["departamento"] = $result[0]->departamento;
          $domicilio_remitente["domicilio"] = '';
        }

        $lista['listaEnvios'][] = array(
          'idWeb' => $envio->id,
          'tipoDeEvento' => 1,
          'idCliente' => $nroCliente, //18087,
          'idDeVendedor' => $nroCliente,
          'tipoDeEntrega' => $tipo,
          'fechaDeVenta' => date('Y-m-d'),
          'tipoProducto' => $envio->tipo_producto,
          'peso' => (int)$envio->peso,
          'cliGrupo' => $envio->cli_grupo,
          'idPedidoPaqueteCliente' => $envio->idPedidoPaqueteCliente,
          'orderNumber' => $envio->orderNumber,
          'alturaPaquete' => (int)$envio->altura,
          'anchoPaquete' => (int)$envio->ancho,
          'largoPaquete' => (int)$envio->largo,
          'valorDeclarado' => (float)$valor,
          'codigoDeMaterialSAP' => null,
          'categoriaDeProducto' => 1,
          'sucursalDestino'    => $sucursalDestino,
          'logistica' 		=> $envio->logistica,
          'pickupDias'		=> $pickupDias,
          'pickupTurno'		=> $pickupTurno,
          'tnOrigen'			=> $tnOrigen,
          'valorPublicado'	=> $valorPublicado,
          'finishing1'		=> $finishing1,
          'finishing2'		=> $finishing2,
          'finishing3'		=> $finishing3,
          'destinatario' => array(
            "razonSocial" =>  $envio->destino_nombre,
            "domicilio" => null,
            "calle" => $envio->destino_calle,
            "altura" =>  $envio->destino_altura,
            "localidad" => $destino_localidad,
            "codigoProvincia" => $envio->destino_provincia,
            "piso" =>  $envio->destino_piso,
            "departamento" => $envio->destino_departamento,
            "codDeAreaTelefonico" => $envio->destino_cod_area,
            "telefono" => $envio->destino_telefono,
            "celular" =>  $celular,
            "mail" => $envio->destino_mail,
            "observacionesDelDomicilio" => $envio->destino_observaciones,
            "cpdestino" => $envio->destino_cp,
          ),
          'remitente' => $domicilio_remitente,
        );
        if ($provincia_origen == "") {
          $provincia_origen = $envio->origen_provincia;
          $localidad_origen = $envio->origen_localidad;
          $sucursal_origen  = $envio->origen_sucursal;
        }
      }
      $url = WSController::getWS('validoPreimposiciones');
      $result = $ws->clientMetodPost($url, $lista);
      $resultArray = json_decode($result);

      if (isset($resultArray->cod) && ($resultArray->cod == 0)) {
        // Pedido
        $newPedido = new Pedidos;
        $newPedido->id_estado_pedido = $estadoInicial;
        $newPedido->id_user =  Auth::user()->id;
        $newPedido->save();
        //--  esto se debe pasar a modelo sp
        $ultimoPedido = Pedidos::where('id_estado_pedido', $estadoInicial)->where('id_user', Auth::user()->id)->orderBy('created_at', 'DESC')->limit(1)->get();
        $idPedido = $ultimoPedido[0]->id;
        // Historial Pedido
        $newPedidoHistorial = new PedidosHistorial;
        $newPedidoHistorial->id_pedido = $idPedido;
        $newPedidoHistorial->id_user =  Auth::user()->id;
        $newPedidoHistorial->id_estado_pedido = $estadoInicial;
        $newPedidoHistorial->save();
        $envioMod = array();
        $enviosProcesadosError = array();

        foreach ($resultArray->entity->listaEnvios as $preImposicion) {
          //--  esto se debe pasar a modelo sp
          $envioMod = Envios::find($preImposicion->idWeb);
          if ($preImposicion->estado == 'ERR') {
            $flag_error = true;
            $enviosProcesadosError = $envioMod;
          } else {
            // $envioMod->id_estado = $estadoEnvio;
          }

          $envioMod->id_pedido = $idPedido;
          $envioMod->codigo_de_material_SAP = $preImposicion->codigoDeMaterialSAP;

          //Actualizar envio datos de Remitente pueden cambiarlos en cualquier momento
          $envioMod->origen_localidad	 		= $domicilio_remitente["localidad"]; //= $datos[0]->LOCALIDAD;
          $envioMod->origen_direccion 	 	= ''; //$datos[0]->CALLE;
          $envioMod->origen_calle    	 		= $domicilio_remitente["calle"]; //= $datos[0]->CALLE;
          $envioMod->origen_altura    	 	= $domicilio_remitente["altura"]; //= $alturaRemitente;
          $envioMod->origen_piso      	 	= $domicilio_remitente["piso"]; //= $datos[0]->PISO;
          $envioMod->origen_departamento  	= $domicilio_remitente["departamento"]; //= $datos[0]->DEPARTAMENTO;
          $envioMod->origen_observaciones 	= $domicilio_remitente["observacionesDelDomicilio"]; //= $observacionesRemitente;
          $envioMod->origen_cod_area      	= $domicilio_remitente["codDeAreaTelefonico"]; //= $cod_area_telefonoRemitente;
          $envioMod->origen_telefono      	= $domicilio_remitente["telefono"]; //= $datos[0]->TELEFONO;
          $envioMod->origen_celular 			= $domicilio_remitente["celular"]; //= $celularRemitente;
          $envioMod->origen_mail 		 		= $domicilio_remitente["mail"]; //= $datos[0]->EMAIL;
          $envioMod->origen_cp 				= $envioMod->origen_cp_cotiza;

          $posIni = strpos($preImposicion->comentario, '[');
          $posFin = strpos($preImposicion->comentario, ']');

          if ($posIni != false && $posFin != false) {
            $envioMod->volumetrico = (float)substr($preImposicion->comentario, $posIni + 1, $posFin - 1);
          }

          $envioMod->save();

          $suc_origen = SucursalesController::getProvinciaById($envioMod->origen_provincia);
          $envioMod->origen_provincia_nombre = $suc_origen["nombre"];
          //AGREGADO EDU
          $suc_origen = SucursalesController::getProvinciaById($envioMod->origen_provincia_cotiza);
          $envioMod->origen_provincia_nombre_cotiza = $suc_origen["nombre"];
          //---
          $suc_destino = SucursalesController::getProvinciaById($envioMod->destino_provincia);
          $envioMod->destino_provincia_nombre = $suc_destino["nombre"];
          $envioMod->estadoWeb = $preImposicion->estado;
          $envioMod->comentario = $preImposicion->comentario;

          if ($posIni != false && $posFin != false) {
            $envioMod->comentario = substr($envioMod->comentario, 0, $posIni);
          }

          $envioMod->tn = $preImposicion->tn;
          $enviosProcesados[] = $envioMod;
        }

        if ($flag_error) {
          $msg = "WS validoPreimposiciones - Estado: ERROR ";
          foreach ($enviosProcesadosError as $envioProcesadoError) {
            $msg .= " Descripcion: " . $envioProcesadoError["comentario"];
            $msg .= " Envio id : " . $envioProcesadoError["id"];
          }

          $usu_id = Auth::user()->id;
          $objCom->auditar(
            $request,
            $usu_id,
            "validaPreImposicion",
            "PedidosController\\index",
            '{"user_id":"' . $usu_id . '"," error": "Estado ERROR" ,"msg":"' . $msg . '"}'
          );
        }
      } else {
        $error = 'Se produjo un error en la carga, volvÃ© a intentarlo en unos minutos';
        $msg = "WS validoPreimposiciones - Estado: ERROR  \n";
        $msg .=  $resultArray->msg . "\n";
        $msgLog = "WS validoPreimposiciones - Estado: ERROR ". $resultArray->msg;
        $subj = "WS validoPreimposiciones";
        $email = ParametroController::getParametro('MAIL_ERROR');
        $email_CC = ParametroController::getParametro('MAIL_ERROR_CC');
        //mando mails
        $user = '';

        if (Auth::user()->id) {
          $user = Auth::user();
          $usu_id = Auth::user()->id;
        }

        CustomLogger::logError(47, $msgLog);
        //\Mail::to($email)->cc($email_CC)->send(new ErrorMail($user, $msg, $subj));
        // $objCom = new comunesController();
        // $objCom->auditar($request, $usu_id, "validaPreImposicion - 02", "PedidosController\\index", '{"user_id":"' . $usu_id . '"," error": "Estado ERROR" ,"msg":"' . $msg . '"}');

        Envios::where([['id_user', '=', Auth::user()->id]])->whereIn('id_estado', [$estadoEnvio, $estadoEnvioEnProceso, $estadoEnvioMasivo])->update(['id_estado' => $estadoDescartado]);

        return redirect('/dashboard')->with('warning', $error);
      }

      if (!$objCom->tieneDatos()) {
        return redirect('datosadicreq');
      }

      $enviosTable = new MisEnviosController();
      $sucursalesController = new SucursalesController;

      if (isset($enviosProcesados)) {
        foreach ($enviosProcesados as $key => $envioProcesado) {
          if (isset($plantas[$envioProcesado->origen_sucursal . "_I"])) {
            $enviosProcesados[$key]->origen_sucursal_desc = $plantas[$envioProcesado->origen_sucursal . "_I"]->descripcion;
          } else {
            $enviosProcesados[$key]->origen_sucursal_desc = "";  // kb-156 - add line.
          }
        }
      }

      if (count($enviosProcesados) > 0) {

        //separación en dos grillas de envios
        $enviosProcesadosComunes = [];
        $enviosProcesadosPaqar = [];

        foreach ($enviosProcesados as $envioProcesado) {
          if ($envioProcesado->tipo_producto == 'UP') {
            array_push($enviosProcesadosPaqar, $envioProcesado);
          } else {
            array_push($enviosProcesadosComunes, $envioProcesado);
          }
        }

        $salidaComun = $enviosTable->makeTableEnvios2($enviosProcesadosComunes, "", "VALIDA_PREIMPOSICION", $request);

        $salidaPaqar = $enviosTable->makeTableEnvios2($enviosProcesadosPaqar, "", "VALIDA_PREIMPOSICION", $request);

        $cantidad_enviosComunes = COUNT($enviosProcesadosComunes);
        $cantidad_enviosPaqar = COUNT($enviosProcesadosPaqar);
      } else {
        //EL WS NO DEBERIA TRAER EL entity VACIA PERO EN CASO DE QUE SUCEDA SE EMITE UN MENSAJE
        //$salida = self::makeTableEnvios2($envios,"","CARGAR_ENVIO");
        $salidaComun = 'No se pudieron obtener los envios, intentelo nuevamente.';
        $salidaPaqar = 'No se pudieron obtener los envios, intentelo nuevamente.';
        $cantidad_enviosComunes = 0;
        $cantidad_enviosPaqar = 0;
      }

      $cantidad_envios_erroneos = count($envios_erroneos);
    } else {
      $salidaComun = 'Sin envios cargados';
      $salidaPaqar = 'Sin envios cargados';
      $newPedido = new Pedidos;
      $newPedido->id_estado_pedido = $estadoInicial;
      $newPedido->id_user =  Auth::user()->id;
      $newPedido->save();
      $cantidad_enviosComunes = COUNT($envios);
      $cantidad_enviosPaqar = COUNT($envios);
      $cantidad_envios_erroneos = count($envios_erroneos);
    }

    $toleranciaPesoGramos = array();
    $toleranciaPesoMaximo = array();
    $toleranciaPorcentaje = array();
    $hash_toleranciaPesoGramos = array();

    $cpOrigen  = "";
    $cpDestino = "";

    $cpOriArray = array();
    $cpDestArray = array();

    // Obtengo URL

    $maximo_altura = ParametroController::getParametro('MAXIMO_PERMITIDO_ALTURA_ENVIO');
    $maximo_ancho  = ParametroController::getParametro('MAXIMO_PERMITIDO_ANCHO_ENVIO');
    $maximo_largo  = ParametroController::getParametro('MAXIMO_PERMITIDO_LARGO_ENVIO');
    $maximo_laa    = ParametroController::getParametro('MAXIMO_PERMITIDO_LARGO_ANCHO_ALTO');
    //dd($maximo_altura, $maximo_ancho, $maximo_largo, $maximo_laa);
    $enviosTable = new MisEnviosController();
    $salida_erroneos = $enviosTable->makeTableEnvios2($envios_erroneos, "", "ENVIOS_ERRONEOS", $request);
    $chatbot = ParametroController::getParametro('CHATBOT_VISIBLE');

    $provincia_origen 	= $usuario->extradata->prov_adic;
    $localidad_origen 	= $usuario->extradata->localidad;
    $sucursal_origen 	= $usuario->extradata->sucursal;


    $emarsys_info = ParametroController::getParametro('EMARSYS_INFO');
    //-- set de provincias mas su codigo
    $dataSetProvincias = $sucursalesController->provincias();
    $dirCompletaGrupo = array();
    $cpGrupo = array();
    $dirCompleta = '';
    $pickupPadre = '';
    if (count($domicilio) > 0 && $_tienePickUp) {
      foreach ($domicilio as $d) {
        if ($d->TIPO_DOMICILIO == '2') {
					$pickupPadre = 'no';
					$_tienePickUp = 1;
          $dirCompleta = $d->CALLE . ' ' . $d->ALTURA . ' ' .  self::acortadorCaba($d->LOCALIDAD) . ' ' . self::metodoAuxiliarParaCodigoProvincia($dataSetProvincias, $d->PROVINCIA); //--> falta agregar provincia, ya que solo trae el codigo
          break;
        }
      }
      foreach ($domicilio as $d) {
        $dirCompletaGrupo[] = $d->CALLE . ' ' . $d->ALTURA . ' ' .  self::acortadorCaba($d->LOCALIDAD) . ' ' . self::metodoAuxiliarParaCodigoProvincia($dataSetProvincias, $d->PROVINCIA); //--> falta agregar provincia, ya que solo trae el codigo
        $cpGrupo[] = $d->CP;
			}
		} elseif (isset($tempDomicilioPickUp) && count(($tempDomicilioPickUp)) > 0) {
			foreach ($tempDomicilioPickUp as $d) {
				if ($d->TIPO_DOMICILIO == '2') {
					$pickupPadre = 'si';
					$dirCompleta = $d->CALLE . ' ' . $d->ALTURA . ' ' .  self::acortadorCaba($d->LOCALIDAD) . ' ' . self::metodoAuxiliarParaCodigoProvincia($dataSetProvincias, $d->PROVINCIA); //--> falta agregar provincia, ya que solo trae el codigo
					break;
				}
			}
			foreach ($tempDomicilioPickUp as $d) {
				$dirCompletaGrupo[] = $d->CALLE . ' ' . $d->ALTURA . ' ' .  self::acortadorCaba($d->LOCALIDAD) . ' ' . self::metodoAuxiliarParaCodigoProvincia($dataSetProvincias, $d->PROVINCIA); //--> falta agregar provincia, ya que solo trae el codigo
				$cpGrupo[] = $d->CP;
      }
    } else {
      $dirCompletaGrupo[] = '';
      $cpGrupo[] = '';
    }
		/*if (count($domicilio) > 0) {
			dd($domicilio, 'domi');
		} else {
			dd($tempDomicilioPickUp, 'pi');
		}*/
		//dd($tempDomicilioPickUp);
		/*try {
			if (isset($envio)) {
				$dirCompleta = $envio->origen_calle . ' ' . $envio->origen_altura;
				$dirCompleta .= self::acortadorCaba($envio->origen_localidad);
				$dirCompleta .= (is_null($envio->provincia)) ? $usuario->extradata->provincia : $envio->provincia;
			} else {
				$dirCompleta = $usuario->extradata->calle;
				$dirCompleta .= self::acortadorCaba($usuario->extradata->localidad);
				$dirCompleta .= $usuario->extradata->provincia;
			}
		} catch (Exception $e) {
			$dirCompleta = $usuario->extradata->calle;
			$dirCompleta .= self::acortadorCaba($usuario->extradata->localidad);
			$dirCompleta .= $usuario->extradata->provincia;
		}
		$dirCompletaGrupo = array();
		$cpGrupo = array();
		if (isset($envio)) {
			$d = $envio->origen_calle . ' ' . $envio->origen_altura;
			$d .= self::acortadorCaba($envio->origen_localidad);
			$d .= (is_null($envio->provincia)) ? $usuario->extradata->provincia : $envio->provincia;
			$dirCompletaGrupo[] = $d;
			$cpGrupo[] = $envio->origen_cp;
			$d = $usuario->extradata->calle;
			$d .= self::acortadorCaba($usuario->extradata->localidad);
			$d .= $usuario->extradata->provincia;
			$dirCompletaGrupo[] = $d;
			$cpGrupo[] = $usuario->extradata->codigoPostal;
		} else {
			$d = $usuario->extradata->calle;
			$d .= self::acortadorCaba($usuario->extradata->localidad);
			$d .= $usuario->extradata->provincia;
			$dirCompletaGrupo[] = $d;
			$cpGrupo[] = $usuario->extradata->codigoPostal;
		}*/
		//dd($dirCompleta);
		//----------------------------------------------------------------------//
		// ejecucio sp medidas frecuentes
		// exec dbo.WEB_ABM_MF 'T',725,null,null,null,null
		// exec dbo.WEB_ABM_MF 'I',000,'Medida 1',10,10,10

		//$filtros = "@pUSUARIO = '" . Auth::user()->id . "'";
		//$filtros .= ", @pLOGISTICA  = '" . $envio->logistica . "'";

    $qsql = "exec dbo.[WEB_ABM_MF] @action='T',@id_usuario='" . $usuario->id . "'";
    $medidasFrecuentes = DB::select($qsql);

    $puedePagar = 0;

    $qsql = "select * from dbo.WEB_role_user where user_id = " . $usu_id;
    $lista = DB::select($qsql);
    $puedePagar = $lista[0]->role_id;
    //-----------------------------------------------------------------------------------
		//  dataset para mapa
		$initialMarkers = [
			[
				'position' => [
					'lat' => -34.6158238,
					'lng' => -58.4332985
				],
				'draggable' => true
			]
		];
		/*$initialMarkers = array();
    if (isset($suCoordenadas)) {
      foreach ($suCoordenadas as $k) {
				$initialMarkers[] = array('position' => array('lat' => $k->latitud, 'lng' => $k->longitud), 'draggable' => false);
    }
}*/
    $_modEnvio = $this->traerEnvio($request);

    //dd($_modEnvio);
    $flagCla = 's';
    $sucursal_usuario="";
    //-- vista anterior -> envio.envios
    return view('mcr.nuevos_envios', [
      //'provincias' => $sucursalesController->provincias(),
      'provincias' => $dataSetProvincias,
      'sucursales' => $sucursalesImpo["sucursales"],
      'tablaComun' => $salidaComun,
      'tablaPaqar' => $salidaPaqar,
      'origen_nombre' => $razonSocial,
      'datos_facturacion' => $datos[0],
      'cant_enviosComunes' => $cantidad_enviosComunes,
      'cant_enviosPaqar' => $cantidad_enviosPaqar,
      'modals' => $this->getModals("0", ["size" => "LARGE"]),
      'criterio_sucursal' => $criterio_sucursal,
      'criterio_provincia' => $criterio_provincia,
      'provincia_origen' => $provincia_origen,
      'localidad_origen' => $localidad_origen,
      'sucursal_origen'  => $sucursal_origen,
      'provincia_adicional' => $datosAdicional[0]->PROVINCIA,
      'sucursal_adicional'  => $datosAdicional[0]->origen_sucursal,
      'pro_suc_adic' => $datoAdicionalSuc,
      'tolerancia' => $toleranciaPesoGramos,
      'toleranciaPesoMaximo' => $toleranciaPesoMaximo,
      'toleranciaPorcentaje' => $toleranciaPorcentaje,
      // 'tipoProductos' => $tipoProductos,
      // 'paqarHoyFicticio' => $paqarHoyFicticio,
      'carga_limite' => $limite,
      'maximo_altura' => $maximo_altura,
      'maximo_ancho'  => $maximo_ancho,
      'maximo_largo'  => $maximo_largo,
      'maximo_laa'  => $maximo_laa,
      'flagF5' => $flagF5,
      // 'existeTipoEntregaLocker' => $existeTipoEntregaLocker,
      'sucursal_usuario' => $sucursal_usuario,//ver el select sucursal

      'tabla_erroneos' => $salida_erroneos,
      'cant_envios_erroneos' => $cantidad_envios_erroneos,
      'newIdPedido' => isset($newPedido) ? $newPedido->id : '',

      '_tienePickUp' => $_tienePickUp,
      'usuario' => $usuario,
      'chatbot' => $chatbot,
      //'lockers' => $lockers, //para prueba de lockers
      'emarsys_info' => $emarsys_info,
      'dirCompleta' => $dirCompleta,
      'medidasFrecuentes' => $medidasFrecuentes,
      'dirCompletaGrupo' => $dirCompletaGrupo,
      'cpGrupo' => $cpGrupo,
      'idCliente' => $usuario->cliente,
      'pesoMaximoPermitido' => $pesoMaximoPermitido,
      'puedePagar' => $puedePagar,
			/*'suCoordenadas' => $suCoordenadas,*/
      'initialMarkers' => $initialMarkers,
      'pickupPadre' => $pickupPadre,
      '_modEnvio' => $_modEnvio,
      'flagCla' => $flagCla,
      'estadoPickup' => $estadoPickup
    ]);
    // ->header('Cache-Control','no-store, no-cache, must-revalidate, post-check=0, pre-check=0, max-age=0');
  }
  //----  fin version nuevos envios  --------------------------------------------------------------//
  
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

  public function cargaEnvioMasivoPost(Request $request,$origen_envio = null)
  {
    $domicilio_remitente = array();
    $objCom = new comunesController();
    $usuarioPadre = $objCom->devolverDomicilioPadre(); //aca esta llamando a novedadesPickup
    $usuario = $objCom->devolverPadreWS();

    $_tienePickUp = "0";
    $usuarioId = $objCom->getPadreId();
    $domicilio = Domicilios::where( 'USU_ID', Auth::user()->id )
      ->where( 'TIPO_DOMICILIO', 2 )
      ->orderBy( 'created_at', 'DESC' )
      ->limit(1)
      ->get();

    if (isset($domicilio[0]) && isset($domicilio[0]->ACTIVO)) {
      $url = WSController::getWS('novedadesPickup');
      $ws = new WSController();
      $result = $ws->clientMetod( $url, array( 'nroCliente' => $usuarioPadre["nrocliente"]), 'POST' );
      $resultArray = json_decode($result);

      if(( $domicilio[0]->ACTIVO == '1' || $domicilio[0]->ACTIVO == 1 ) && $resultArray->cod != 1 && $resultArray->entity->estadoPickup == 'ACE'){
        $_tienePickUp = true;
      }
      else{
        $_tienePickUp = false;
      }
    }
    else {
      $resultArray = null;
    }

    //si es hijo consulto si el padre tiene pickup activo
    if($usuarioPadre['attributes']['extradata']->esPadre == false) { //es hijo
      //verificamos el pickup del padre
      $padre_id = $objCom->getPadreId();
      $domicilio_pickup_padre = Domicilios::where( 'USU_ID', $padre_id )
        ->where( 'TIPO_DOMICILIO', 2 )
        ->orderBy( 'created_at', 'DESC' )
        ->limit(1)
        ->get();

      if($domicilio_pickup_padre->isNotEmpty() && $domicilio_pickup_padre[0]['ACTIVO'] == 1 ){
        $_tienePickUp = true;
      }

    }

    //aca vemos si existen pedidos por tarjeta que no hayan sido cancelados
    $qsql = "exec dbo.[WEB_PAGOS_CANCELADOS] @pUSU_ID = '".Auth::user()->id."'";
    $result = DB::select($qsql);

    //Valida si el usuario esta logueado
    $userController = new \App\Http\Controllers\UserController();

    if( $userController->loginCheck() == false ){
      return redirect('/logout');
    }

    if ( $this->noDisponePickup($request) ) {
      return redirect('/mis-envios')->with('warning', 'No posse Pickup, reintentar.');
    }  // add line kb-132

    $usu_id = Auth::id();
    $ws = new WSController();
    $res_usr = $usuario;
    $nroCliente = $res_usr->extradata->nroCliente;
    $datosAdicionales = new datosAdicController(Auth::user()->id);
    $datosAdicional=$datosAdicionales->traerDatos();

    if(!is_null($datosAdicional[0]->origen_sucursal)){
      $filtros="";
      $datoAdicionalSuc=substr($datosAdicional[0]->origen_sucursal,0,1);
      $id_usuario = Auth::user()->id;
    }
    else{
      $datoAdicionalSuc="";
    }

    //$usuarioPadreDomicilioPickup = $objCom->devolverDomicilioPadre();
    $usuarioPadreDomicilioPickup = $res_usr;

    $estadoEnvio = EstadosEnviosController::getEstadoEnvioId( 'loaded' );
    $estadoEnvioEnProceso = EstadosEnviosController::getEstadoEnvioId( 'payment' );
    $estadoEnvioMasivo = EstadosEnviosController::getEstadoEnvioId( 'masive' );

    $estadoEnvioError = EstadosEnviosController::getEstadoEnvioId( 'paid_out' );

    $estadoInicial = EstadosPedidosController::getEstadoPedidoId( 'cart' );
    $estadoDescartado = EstadosEnviosController::getEstadoEnvioId( 'discarded' );

    //Si $origen_envio es nulo entonces se llamo desde get a /envio
    if ($origen_envio == null){
      $provincia_origen = "";
      $sucursal_origen = "";
    }
    else {
      //Estos datos se llenan en el caso de que se inserto un envio correctamente y tiene que forzar la provincia, localidad y sucursal de origen para que nunca sean distintas.
      $provincia_origen = $origen_envio["provincia_origen"];
      $sucursal_origen = $origen_envio["sucursal_origen"];
    }

    if(!$objCom->tieneDatos()){
      return redirect('datosadicreq');
    }

    //Limpio todos los pedidos pendientes
    $pedidosController = new PedidosController();
    $pedidosController->abandonarPedidosPendientes();

    //$envios = $this->getEnvios($estadoEnvio);
    $re_padrews = $res_usr;

    $datos = array();
    $datos[0] = $re_padrews->extradata;

    $localidades = SucursalesController::localidades($datos[0]->PROVINCIA);
    $sucursalesImpo = SucursalesController::sucursales( $datos[0]->PROVINCIA, 0 , 'I');

    // Se produjo un error al obtener sucursales o localidades
    if( ( (isset($localidades["cod"])) && ($localidades["cod"] == 2) ) || ( (isset($sucursalesImpo["cod"])) && ($sucursalesImpo["cod"] == 2) ) ){
      Auth::logout();
      return redirect('/')->with('warning', 'Tu sesiÃ³n termino, volvÃ© a ingresar con tu usuario y contraseÃ±a.');
    }

    if(isset($localidades)){
      foreach($localidades  as $localidad){
        if( isset($localidad["codigo"]) && ($localidad["codigo"] == $datos[0]->LOCALIDAD )){
          $datos[0]->LOCALIDAD_NOMBRE = $localidad["nombre"];
        }
      }
    }

    $limite = ParametroController::getParametro('WEB_LIMITACION_CARGA_ENVIOS');

    //$envios = Envios::where('id', $request->id_envio)->get();

    $envios_post = explode(";", $request->id_envios);
    $envios = Envios::whereIn('id', $envios_post)->get();

    $fecha_actual = date("Y-m-d");
    //resto 3 días
    $fecha_actualizada = date("Y-m-d",strtotime($fecha_actual."- 2 days"));

    //aca llamamos al nuevo storE PARA ARMAR LA GRILLA DE
    $qsql = "exec dbo.[WEB_PEDIDOS_PAGADOS] @pUSU_ID = '".Auth::user()->id."'";
    $result = DB::select($qsql);

    $envios_erroneos = $result;

    //Si hay envios y vengo de "ck_envio"
    if(isset($envios[0])){
      if($objCom->getLastURL() == "ck_envio" &&  $request->flush == TRUE){
        //Borro lo que hay en envios
        Envios::where('id_user','=', Auth::user()->id)
          ->whereIn('id_estado', [$estadoEnvio, $estadoEnvioEnProceso])
          ->update(['id_estado'=> $estadoDescartado]);

        return redirect('/mis-envios')->with('warning', 'Error actualizando envios -- 01.');
      }
    }

    $enviosProcesados = array();
    $error = '';
    $flag_error = false;
    $lista = array();
    $criterio_sucursal = Session::get('criterio_sucursal');
    $criterio_provincia = Session::get('criterio_provincia');
    Session::forget('criterio_sucursal');
    Session::forget('criterio_provincia');

    $plantas = SucursalesController::sucursalesplanta();
    $cpImpoFixed = "";
    //dd($plantas);

    ////////////////////
    foreach ($envios as $envio){
      $destino_localidad = $envio->destino_localidad;
      $tipo = 'D' ;
      $sucursalDestino = "";
      if( isset($envio->destino_sucursal) && (trim($envio->destino_sucursal) != '') ){
        if($envio->tipo_entrega == 'locker'){
          $tipo = 'B';
        }
        if($envio->tipo_entrega == 'sucursal'){
          $tipo = 'S';
        }
        if(isset($plantas[$envio->destino_sucursal . "_E"]->codPlanta)){
          $sucursalDestino = $plantas[$envio->destino_sucursal . "_E"]->codPlanta;
          $destino_localidad = $plantas[$envio->destino_sucursal . "_E"]->codPlanta;
        }
      }

      $cpdestino = ($tipo=="D")?$envio->destino_cp:$cpImpoFixed;
      $valor = str_replace(',','.',$envio->valor );

      if ( (isset($datos[0]->LOCALIDAD)) && (trim($datos[0]->LOCALIDAD) != "") ){
        $remitente_localidad = $datos[0]->LOCALIDAD; //1.1.1
      }
      else {
        $remitente_localidad = $datos[0]->provincia; //1.1.1
      }

      if ( (isset($envio->destino_cod_area_celular)) && (trim($envio->destino_cod_area_celular) != "") ){
        $celular = $envio->destino_cod_area_celular ."". $envio->destino_celular;
      }
      else {
        $celular = $envio->destino_celular;
      }

      $esPudo = false; // kb-156 - add line.
      $sucursalImposicion = '';

      if( isset($plantas[$envio->origen_sucursal  . "_I"]->codPlanta )){
        $sucursalImposicion = $plantas[$envio->origen_sucursal  . "_I"]->codPlanta;
      }
      else { // kb-156 - add else.
        $esPudo = substr($envio->origen_sucursal, 0, 3) == "999";
        if ( $esPudo ){
          $sucursalImposicion = "999";
        }
      }

      $pickupDias = $resultArray ? $resultArray->entity->fecha_prox_pickup : date('Ymd'); //

      $envio->pickupDias;

      $_SESSION["pickupDias_session"] = $pickupDias;
      $pickupTurno = '1'; //$envio->pickupTurno;

      $tnOrigen = '';
      $valorPublicado = '';
      $finishing1 = '';
      $finishing2 = '';
      $finishing3 = '';

      // domicilio Pickup
      if(isset($datos[0]->TIPO) && ($datos[0]->TIPO == 2) && $_tienePickUp == true &&  $request->check_pickup == 'si'){
        //$logistica = 'pickup';
        $pickupDias =  $datos[0]->DIA_SEMANA;
        $pickupTurno = $datos[0]->RANGO_HORARIO;

        $tnOrigen = '';
        $valorPublicado = '';
        $finishing1 = '';
        $finishing2 = '';
        $finishing3 = '';
      }

      if ( $esPudo ) {
        $locker_id = substr($envio->origen_sucursal, 3);
        $data_locker_kb_166 = LockerPudoController::getLockerById($locker_id);
        if ( $data_locker_kb_166->exist ) {
          $finishing3 = $data_locker_kb_166->data_parse->codprov_coma_cp;
        }
      }

      //Origen
      $cod_area_telefono = '';
      if(isset($usuarioPadre->extradata->COD_AREA_TELEFONO)){
        $cod_area_telefono = $usuarioPadre->extradata->COD_AREA_TELEFONO;
      }

      $cod_area_telefonoRemitente = '';
      if(isset($datos[0]->COD_AREA_TELEFONO)){
        $cod_area_telefonoRemitente = $datos[0]->COD_AREA_TELEFONO;
      }

      $celularRemitente = '';
      if(isset($datos[0]->CELULAR)){
        $celularRemitente = $datos[0]->CELULAR;
      }

      $observacionesRemitente = '';
      if(isset($datos[0]->OBSERVACIONES)){
        $observacionesRemitente = $datos[0]->OBSERVACIONES;
      }

      //agrego soporte para domicilio de colecta
      $tipoDomicilio = $envio->FullFilment !== null ? 3 : 2;
      $logistica = $envio->FullFilment !== null ? 'colecta' : $envio->logistica;

      $filtros = "@pUSUARIO = '".Auth::user()->id."'";
      $filtros .= ", @pLOGISTICA = '".$logistica."'";
      $filtros .= ", @pTIPO_DOMICILIO = ".$tipoDomicilio;

      $qsql = "exec dbo.[WEB_DOMICILIO_REMITENTE] " . $filtros;
      $result = DB::select($qsql);


      if(!empty($result)) {
        $domicilio_remitente["razonSocial"] = $envio->origen_nombre;
        $domicilio_remitente["calle"] = $result[0]->calle;
        $domicilio_remitente["altura"] = $result[0]->altura;

        //dado que ECOM necesita un valor en este campo
        if($domicilio_remitente["altura"] == '') {
          $domicilio_remitente["altura"] = '-';
        }

        $domicilio_remitente["localidad"] = $result[0]->localidad;
        $sql = "SELECT user_id FROM WEB_users where id = ".Auth::user()->id."";
        $exec = DB::select($sql);

        //Sino tiene usuario padre le inserta el domicio pickup si elije esa opcion o sino lo que llega del envio (del select)
        if ($exec[0]->user_id == null || $exec[0]->user_id == "") {
          if ($envio->logistica == 'pickup') {
            $domicilio_remitente["codigoProvincia"] = $domicilio[0]->PROVINCIA;
            $domicilio_remitente["cpremitente"] = $domicilio[0]->CP;
          } else {
            $domicilio_remitente["codigoProvincia"] = $envio->origen_provincia;
            $domicilio_remitente["cpremitente"] = $envio->origen_cp_cotiza;
          }
        } else { //Si tiene usuario padre le inserta el domicilio de este
          //dd(1);
          /*$domicilio_remitente["codigoProvincia"] = $domicilio_pickup_padre[0]->PROVINCIA;
          $domicilio_remitente["cpremitente"] =  $domicilio_pickup_padre[0]->CP;*/
          // agrego soporte para domicilio de colecta
          if (!isset($domicilio_pickup_padre[0]->PROVINCIA) || $domicilio_pickup_padre[0]->CP) {
            $tipoDomicilio = $envio->FullFilment !== null ? 3 : 2;
            $logistica = $envio->FullFilment !== null ? 'colecta' : 'pickup';

            $qsqlD = "exec dbo.[WEB_DOMICILIO_REMITENTE] 
              @pUSUARIO = '" . Auth::user()->id . "',
              @pLOGISTICA = '".$logistica."',
              @pTIPO_DOMICILIO = ".$tipoDomicilio;

            $domicilio_pickup_padre = DB::select($qsqlD);

            $domicilio_remitente["codigoProvincia"] = $domicilio_pickup_padre[0]->Provincia;
            $domicilio_remitente["cpremitente"] =  $domicilio_pickup_padre[0]->cp;
          } else {
            $domicilio_remitente["codigoProvincia"] = $domicilio_pickup_padre[0]->PROVINCIA;
            $domicilio_remitente["cpremitente"] =  $domicilio_pickup_padre[0]->CP;
          }
        }

        $domicilio_remitente["piso"] = $result[0]->piso;
        $domicilio_remitente["codDeAreaTelefonico"] = $result[0]->cod_Area_Telefono;
        $domicilio_remitente["telefono"] = $result[0]->telefono;
        $domicilio_remitente["celular"] = $result[0]->celular;
        $domicilio_remitente["mail"] =$result[0]->email;
        $domicilio_remitente["observacionesDelDomicilio"] = $result[0]->observaciones;
        $domicilio_remitente["departamento"] = $result[0]->departamento;
        $domicilio_remitente["domicilio"] = '';
      }

      $lista['listaEnvios'][] = array(
        'idWeb' => $envio->id,
        'tipoDeEvento' => 1,
        'idCliente' => $nroCliente,
        'idDeVendedor' => $nroCliente,
        'tipoDeEntrega' => $tipo,
        'fechaDeVenta' => date('Y-m-d'),
        'tipoProducto' => $envio->tipo_producto,
        'peso' => (int)$envio->peso,
        'cliGrupo' => $envio->cli_grupo,
        'idPedidoPaqueteCliente' => $envio->idPedidoPaqueteCliente,
        'orderNumber' => $envio->orderNumber,
        'alturaPaquete' => (int)$envio->altura,
        'anchoPaquete' => (int)$envio->ancho,
        'largoPaquete' => (int)$envio->largo,
        'valorDeclarado' => (float)$valor,
        'codigoDeMaterialSAP' => null,
        'categoriaDeProducto' => 1,
        'sucursalDestino'    => $sucursalDestino,
        //Cambios Pickup
        'logistica'     => $envio->logistica,
        'pickupDias'    => $pickupDias,
        'pickupTurno'   => $pickupTurno,
        'tnOrigen'      => $tnOrigen,
        'valorPublicado'  => $valorPublicado,
        'finishing1'    => $finishing1,
        'finishing2'    => $finishing2,
        'finishing3'    => $finishing3,
        'destinatario' => array(
          "razonSocial"=>  $envio->destino_nombre,
          "domicilio"=>null,
          "calle"=> $envio->destino_calle,
          "altura"=>  $envio->destino_altura,
          "localidad"=> $destino_localidad,
          "codigoProvincia"=> $envio->destino_provincia,
          "piso"=>  $envio->destino_piso,
          "departamento"=> $envio->destino_departamento,
          "codDeAreaTelefonico"=> $envio->destino_cod_area,
          "telefono"=> $envio->destino_telefono,
          "celular"=>  $celular,
          "mail"=> $envio->destino_mail,
          "observacionesDelDomicilio"=> $envio->destino_observaciones,
          "cpdestino"=> $envio->destino_cp,
        ),
        'remitente' => $domicilio_remitente,
      );
      if ($provincia_origen == ""){
        $provincia_origen = $envio->origen_provincia;
        $sucursal_origen  = $envio->origen_sucursal;
      }
    }

    //////////////

    $url = WSController::getWS('validoPreimposiciones');
    $result = $ws->clientMetodPost($url, $lista);
    $resultArray = json_decode($result);

    if(isset( $resultArray->cod ) && ( $resultArray->cod == 0 ) ){
      // Pedido
      $newPedido = new Pedidos;
      $newPedido->id_estado_pedido = $estadoInicial;
      $newPedido->id_user =  Auth::user()->id;
      $newPedido->save();

      // Historial Pedido
      $newPedidoHistorial = new PedidosHistorial;
      $newPedidoHistorial->id_pedido = $newPedido->id;
      $newPedidoHistorial->id_user =  Auth::user()->id;
      $newPedidoHistorial->id_estado_pedido = $estadoInicial;
      $newPedidoHistorial->save();

      $envioMod = array();
      $enviosProcesadosError = array();

      foreach($resultArray->entity->listaEnvios as $preImposicion){
        $envioMod = Envios::find($preImposicion->idWeb);
        if( $preImposicion->estado == 'ERR' ){
          $flag_error = true;
          $enviosProcesadosError = $envioMod;
        }

        $envioMod->id_pedido = $newPedido->id;
        $envioMod->codigo_de_material_SAP = $preImposicion->codigoDeMaterialSAP;

        //Actualizar envio datos de Remitente pueden cambiarlos en cualquier momento
        $envioMod->origen_localidad     = $domicilio_remitente["localidad"];
        $envioMod->origen_direccion     = '';
        $envioMod->origen_calle         = $domicilio_remitente["calle"];
        $envioMod->origen_altura        = $domicilio_remitente["altura"];
        $envioMod->origen_piso          = $domicilio_remitente["piso"];
        $envioMod->origen_departamento    = $domicilio_remitente["departamento"];
        $envioMod->origen_observaciones   = $domicilio_remitente["observacionesDelDomicilio"];
        $envioMod->origen_cod_area        = $domicilio_remitente["codDeAreaTelefonico"];
        $envioMod->origen_telefono        = $domicilio_remitente["telefono"];
        $envioMod->origen_celular       = $domicilio_remitente["celular"];
        $envioMod->origen_mail        = $domicilio_remitente["mail"];
        $envioMod->origen_cp        = $envioMod->origen_cp_cotiza;

        $posIni = strpos($preImposicion->comentario, '[');
        $posFin = strpos($preImposicion->comentario, ']');

        if($posIni != false && $posFin != false){
          $envioMod->volumetrico = (float)substr($preImposicion->comentario, $posIni + 1, $posFin - 1);
        }

        $envioMod->save();
      }
    }
    else {
      $error = 'Se produjo un error en la carga, volvé a intentarlo en unos minutos';

      Envios::where([['id_user','=', Auth::user()->id]] )->whereIn('id_estado', [$estadoEnvio, $estadoEnvioEnProceso, $estadoEnvioMasivo])->update(['id_estado'=> $estadoDescartado]);

      return redirect('/mis-envios')->with('warning', 'Error actualizando envios -- 02 '.$error);
    }

    echo '{"success":"OK","msg":"'.  $envioMod->id_pedido. '-'.$envioMod->codigo_de_material_SAP . '  "}';
  }

  public function cargaEnvioMasivoFulfillmentPost(Request $request,$origen_envio = null)
  {
    $domicilio_remitente = array();
    $objCom = new comunesController();
    $usuarioPadre = $objCom->devolverDomicilioPadre(); //aca esta llamando a novedadesPickup
    $usuario = $objCom->devolverPadreWS();

    $_tienePickUp = "0";
    $usuarioId = $objCom->getPadreId();
    $domicilio = Domicilios::where( 'USU_ID', Auth::user()->id )
      ->where( 'TIPO_DOMICILIO', 2 )
      ->orderBy( 'created_at', 'DESC' )
      ->limit(1)
      ->get();

    if (isset($domicilio[0]) && isset($domicilio[0]->ACTIVO)) {
      $url = WSController::getWS('novedadesPickup');
      $ws = new WSController();
      $result = $ws->clientMetod( $url, array( 'nroCliente' => $usuarioPadre["nrocliente"]), 'POST' );
      $resultArray = json_decode($result);

      if(( $domicilio[0]->ACTIVO == '1' || $domicilio[0]->ACTIVO == 1 ) && $resultArray->cod != 1 && $resultArray->entity->estadoPickup == 'ACE'){
        $_tienePickUp = true;
      }
      else{
        $_tienePickUp = false;
      }
    }
    else {
      $resultArray = null;
    }

    //si es hijo consulto si el padre tiene pickup activo
    if($usuarioPadre['attributes']['extradata']->esPadre == false) { //es hijo
      //verificamos el pickup del padre
      $padre_id = $objCom->getPadreId();
      $domicilio_pickup_padre = Domicilios::where( 'USU_ID', $padre_id )
        ->where( 'TIPO_DOMICILIO', 2 )
        ->orderBy( 'created_at', 'DESC' )
        ->limit(1)
        ->get();

      if($domicilio_pickup_padre->isNotEmpty() && $domicilio_pickup_padre[0]['ACTIVO'] == 1 ){
        $_tienePickUp = true;
      }

    }

    //aca vemos si existen pedidos por tarjeta que no hayan sido cancelados
    $qsql = "exec dbo.[WEB_PAGOS_CANCELADOS] @pUSU_ID = '".Auth::user()->id."'";
    $result = DB::select($qsql);

    //Valida si el usuario esta logueado
    $userController = new \App\Http\Controllers\UserController();

    if( $userController->loginCheck() == false ){
      return redirect('/logout');
    }

    if ( $this->noDisponePickup($request) ) {
      return redirect('/mis-envios')->with('warning', 'No posse Pickup, reintentar.');
    }  // add line kb-132

    $usu_id = Auth::id();
    $ws = new WSController();
    $res_usr = $usuario;
    $nroCliente = $res_usr->extradata->nroCliente;
    $datosAdicionales = new datosAdicController(Auth::user()->id);
    $datosAdicional=$datosAdicionales->traerDatos();

    if(!is_null($datosAdicional[0]->origen_sucursal)){
      $filtros="";
      $datoAdicionalSuc=substr($datosAdicional[0]->origen_sucursal,0,1);
      $id_usuario = Auth::user()->id;
    }
    else{
      $datoAdicionalSuc="";
    }

    //$usuarioPadreDomicilioPickup = $objCom->devolverDomicilioPadre();
    $usuarioPadreDomicilioPickup = $res_usr;

    $estadoEnvio = EstadosEnviosController::getEstadoEnvioId( 'loaded' );
    $estadoEnvioEnProceso = EstadosEnviosController::getEstadoEnvioId( 'payment' );
    $estadoEnvioMasivo = EstadosEnviosController::getEstadoEnvioId( 'masive' );

    $estadoEnvioError = EstadosEnviosController::getEstadoEnvioId( 'paid_out' );

    $estadoInicial = EstadosPedidosController::getEstadoPedidoId( 'cart' );
    $estadoDescartado = EstadosEnviosController::getEstadoEnvioId( 'discarded' );

    //Si $origen_envio es nulo entonces se llamo desde get a /envio
    if ($origen_envio == null){
      $provincia_origen = "";
      $sucursal_origen = "";
    }
    else {
      //Estos datos se llenan en el caso de que se inserto un envio correctamente y tiene que forzar la provincia, localidad y sucursal de origen para que nunca sean distintas.
      $provincia_origen = $origen_envio["provincia_origen"];
      $sucursal_origen = $origen_envio["sucursal_origen"];
    }

    if(!$objCom->tieneDatos()){
      return redirect('datosadicreq');
    }

    //Limpio todos los pedidos pendientes
    $pedidosController = new PedidosController();
    $pedidosController->abandonarPedidosPendientes();

    //$envios = $this->getEnvios($estadoEnvio);
    $re_padrews = $res_usr;

    $datos = array();
    $datos[0] = $re_padrews->extradata;

    $localidades = SucursalesController::localidades($datos[0]->PROVINCIA);
    $sucursalesImpo = SucursalesController::sucursales( $datos[0]->PROVINCIA, 0 , 'I');

    // Se produjo un error al obtener sucursales o localidades
    if( ( (isset($localidades["cod"])) && ($localidades["cod"] == 2) ) || ( (isset($sucursalesImpo["cod"])) && ($sucursalesImpo["cod"] == 2) ) ){
      Auth::logout();
      return redirect('/')->with('warning', 'Tu sesiÃ³n termino, volvÃ© a ingresar con tu usuario y contraseÃ±a.');
    }

    if(isset($localidades)){
      foreach($localidades  as $localidad){
        if( isset($localidad["codigo"]) && ($localidad["codigo"] == $datos[0]->LOCALIDAD )){
          $datos[0]->LOCALIDAD_NOMBRE = $localidad["nombre"];
        }
      }
    }

    $limite = ParametroController::getParametro('WEB_LIMITACION_CARGA_ENVIOS');

    //$envios = Envios::where('id', $request->id_envio)->get();

    $envios_post = explode(";", $request->id_envios);
    $envios = Envios::whereIn('id', $envios_post)->get();

    $fecha_actual = date("Y-m-d");
    //resto 3 días
    $fecha_actualizada = date("Y-m-d",strtotime($fecha_actual."- 2 days"));

    //aca llamamos al nuevo storE PARA ARMAR LA GRILLA DE
    $qsql = "exec dbo.[WEB_PEDIDOS_PAGADOS] @pUSU_ID = '".Auth::user()->id."'";
    $result = DB::select($qsql);

    $envios_erroneos = $result;

    //Si hay envios y vengo de "ck_envio"
    if(isset($envios[0])){
      if($objCom->getLastURL() == "ck_envio" &&  $request->flush == TRUE){
        //Borro lo que hay en envios
        Envios::where('id_user','=', Auth::user()->id)
          ->whereIn('id_estado', [$estadoEnvio, $estadoEnvioEnProceso])
          ->update(['id_estado'=> $estadoDescartado]);

        return redirect('/mis-envios')->with('warning', 'Error actualizando envios -- 01.');
      }
    }

    $enviosProcesados = array();
    $error = '';
    $flag_error = false;
    $lista = array();
    $criterio_sucursal = Session::get('criterio_sucursal');
    $criterio_provincia = Session::get('criterio_provincia');
    Session::forget('criterio_sucursal');
    Session::forget('criterio_provincia');

    $plantas = SucursalesController::sucursalesplanta();
    $cpImpoFixed = "";
    //dd($plantas);

    ////////////////////
    foreach ($envios as $envio){
      $destino_localidad = $envio->destino_localidad;
      $tipo = 'D' ;
      $sucursalDestino = "";
      if( isset($envio->destino_sucursal) && (trim($envio->destino_sucursal) != '') ){
        if($envio->tipo_entrega == 'locker'){
          $tipo = 'B';
        }
        if($envio->tipo_entrega == 'sucursal'){
          $tipo = 'S';
        }
        if(isset($plantas[$envio->destino_sucursal . "_E"]->codPlanta)){
          $sucursalDestino = $plantas[$envio->destino_sucursal . "_E"]->codPlanta;
          $destino_localidad = $plantas[$envio->destino_sucursal . "_E"]->codPlanta;
        }
      }

      $cpdestino = ($tipo=="D")?$envio->destino_cp:$cpImpoFixed;
      $valor = str_replace(',','.',$envio->valor );

      if ( (isset($datos[0]->LOCALIDAD)) && (trim($datos[0]->LOCALIDAD) != "") ){
        $remitente_localidad = $datos[0]->LOCALIDAD; //1.1.1
      }
      else {
        $remitente_localidad = $datos[0]->provincia; //1.1.1
      }

      if ( (isset($envio->destino_cod_area_celular)) && (trim($envio->destino_cod_area_celular) != "") ){
        $celular = $envio->destino_cod_area_celular ."". $envio->destino_celular;
      }
      else {
        $celular = $envio->destino_celular;
      }

      $esPudo = false; // kb-156 - add line.
      $sucursalImposicion = '';

      if( isset($plantas[$envio->origen_sucursal  . "_I"]->codPlanta )){
        $sucursalImposicion = $plantas[$envio->origen_sucursal  . "_I"]->codPlanta;
      }
      else { // kb-156 - add else.
        $esPudo = substr($envio->origen_sucursal, 0, 3) == "999";
        if ( $esPudo ){
          $sucursalImposicion = "999";
        }
      }

      $pickupDias = $resultArray ? $resultArray->entity->fecha_prox_pickup : date('Ymd'); //

      $envio->pickupDias;

      $_SESSION["pickupDias_session"] = $pickupDias;
      $pickupTurno = '1'; //$envio->pickupTurno;

      $tnOrigen = '';
      $valorPublicado = '';
      $finishing1 = '';
      $finishing2 = '';
      $finishing3 = '';
       if ($finishing3 == '') {
						$finishing3 = $envio->id;
				}

      if ($envio->FullFilment == 1){
          $finishing2 = 'FF';
        }

      // domicilio Pickup
      if(isset($datos[0]->TIPO) && ($datos[0]->TIPO == 2) && $_tienePickUp == true &&  $request->check_pickup == 'si'){
        //$logistica = 'pickup';
        $pickupDias =  $datos[0]->DIA_SEMANA;
        $pickupTurno = $datos[0]->RANGO_HORARIO;

        $tnOrigen = '';
        $valorPublicado = '';
        $finishing1 = '';
        $finishing2 = '';
        $finishing3 = '';
      }

      if ( $esPudo ) {
        $locker_id = substr($envio->origen_sucursal, 3);
        $data_locker_kb_166 = LockerPudoController::getLockerById($locker_id);
        if ( $data_locker_kb_166->exist ) {
          $finishing3 = $data_locker_kb_166->data_parse->codprov_coma_cp;
        }
      }

      //Origen
      $cod_area_telefono = '';
      if(isset($usuarioPadre->extradata->COD_AREA_TELEFONO)){
        $cod_area_telefono = $usuarioPadre->extradata->COD_AREA_TELEFONO;
      }

      $cod_area_telefonoRemitente = '';
      if(isset($datos[0]->COD_AREA_TELEFONO)){
        $cod_area_telefonoRemitente = $datos[0]->COD_AREA_TELEFONO;
      }

      $celularRemitente = '';
      if(isset($datos[0]->CELULAR)){
        $celularRemitente = $datos[0]->CELULAR;
      }

      $observacionesRemitente = '';
      if(isset($datos[0]->OBSERVACIONES)){
        $observacionesRemitente = $datos[0]->OBSERVACIONES;
      }

      //agrego soporte para domicilio de colecta
      $tipoDomicilio = $envio->FullFilment !== null ? 3 : 2;
      $logistica = $envio->FullFilment !== null ? 'colecta' : $envio->logistica;

      $filtros = "@pUSUARIO = '".Auth::user()->id."'";
      $filtros .= ", @pLOGISTICA = '".$logistica."'";
      $filtros .= ", @pTIPO_DOMICILIO = ".$tipoDomicilio;

      $qsql = "exec dbo.[WEB_DOMICILIO_REMITENTE] " . $filtros;
      $result = DB::select($qsql);


      if(!empty($result)) {
        $domicilio_remitente["razonSocial"] = $envio->origen_nombre;
        $domicilio_remitente["calle"] = $result[0]->calle;
        $domicilio_remitente["altura"] = $result[0]->altura;

        //dado que ECOM necesita un valor en este campo
        if($domicilio_remitente["altura"] == '') {
          $domicilio_remitente["altura"] = '-';
        }

        $domicilio_remitente["localidad"] = $result[0]->localidad;
        $sql = "SELECT user_id FROM WEB_users where id = ".Auth::user()->id."";
        $exec = DB::select($sql);

        //Sino tiene usuario padre le inserta el domicio pickup si elije esa opcion o sino lo que llega del envio (del select)
        if ($exec[0]->user_id == null || $exec[0]->user_id == "") {
          if ($envio->logistica == 'pickup') {
            $domicilio_remitente["codigoProvincia"] = $domicilio[0]->PROVINCIA;
            $domicilio_remitente["cpremitente"] = $domicilio[0]->CP;
          } else {
            $domicilio_remitente["codigoProvincia"] = $envio->origen_provincia;
            $domicilio_remitente["cpremitente"] = $envio->origen_cp_cotiza;
          }
        } else { //Si tiene usuario padre le inserta el domicilio de este
          //dd(1);
          /*$domicilio_remitente["codigoProvincia"] = $domicilio_pickup_padre[0]->PROVINCIA;
          $domicilio_remitente["cpremitente"] =  $domicilio_pickup_padre[0]->CP;*/
          // agrego soporte para domicilio de colecta
          if (!isset($domicilio_pickup_padre[0]->PROVINCIA) || $domicilio_pickup_padre[0]->CP) {
            $tipoDomicilio = $envio->FullFilment !== null ? 3 : 2;
            $logistica = $envio->FullFilment !== null ? 'colecta' : 'pickup';

            $qsqlD = "exec dbo.[WEB_DOMICILIO_REMITENTE] 
              @pUSUARIO = '" . Auth::user()->id . "',
              @pLOGISTICA = '".$logistica."',
              @pTIPO_DOMICILIO = ".$tipoDomicilio;

            $domicilio_pickup_padre = DB::select($qsqlD);

            $domicilio_remitente["codigoProvincia"] = $domicilio_pickup_padre[0]->Provincia;
            $domicilio_remitente["cpremitente"] =  $domicilio_pickup_padre[0]->cp;
          } else {
            $domicilio_remitente["codigoProvincia"] = $domicilio_pickup_padre[0]->PROVINCIA;
            $domicilio_remitente["cpremitente"] =  $domicilio_pickup_padre[0]->CP;
          }
        }

        $domicilio_remitente["piso"] = $result[0]->piso;
        $domicilio_remitente["codDeAreaTelefonico"] = $result[0]->cod_Area_Telefono;
        $domicilio_remitente["telefono"] = $result[0]->telefono;
        $domicilio_remitente["celular"] = $result[0]->celular;
        $domicilio_remitente["mail"] =$result[0]->email;
        $domicilio_remitente["observacionesDelDomicilio"] = $result[0]->observaciones;
        $domicilio_remitente["departamento"] = $result[0]->departamento;
        $domicilio_remitente["domicilio"] = '';
      }

      $lista['listaEnvios'][] = array(
        'idWeb' => $envio->id,
        'tipoDeEvento' => 1,
        'idCliente' => $nroCliente,
        'idDeVendedor' => $nroCliente,
        'tipoDeEntrega' => $tipo,
        'fechaDeVenta' => date('Y-m-d'),
        'tipoProducto' => $envio->tipo_producto,
        'peso' => (int)$envio->peso,
        'cliGrupo' => $envio->cli_grupo,
        'idPedidoPaqueteCliente' => $envio->idPedidoPaqueteCliente,
        'orderNumber' => $envio->orderNumber,
        'alturaPaquete' => (int)$envio->altura,
        'anchoPaquete' => (int)$envio->ancho,
        'largoPaquete' => (int)$envio->largo,
        'valorDeclarado' => (float)$valor,
        'codigoDeMaterialSAP' => null,
        'categoriaDeProducto' => 1,
        'sucursalDestino'    => $sucursalDestino,
        //Cambios Pickup
        'logistica'     => $envio->logistica,
        'pickupDias'    => $pickupDias,
        'pickupTurno'   => $pickupTurno,
        'tnOrigen'      => $tnOrigen,
        'valorPublicado'  => $valorPublicado,
        'finishing1' => $envio->FullFilment === 1 ? $envio->nroPosicion + 10 : $finishing1,
        'finishing2'    => $finishing2,
        'finishing3'    => $finishing3,
        'destinatario' => array(
          "razonSocial"=>  $envio->destino_nombre,
          "domicilio"=>null,
          "calle"=> $envio->destino_calle,
          "altura"=>  $envio->destino_altura,
          "localidad"=> $destino_localidad,
          "codigoProvincia"=> $envio->destino_provincia,
          "piso"=>  $envio->destino_piso,
          "departamento"=> $envio->destino_departamento,
          "codDeAreaTelefonico"=> $envio->destino_cod_area,
          "telefono"=> $envio->destino_telefono,
          "celular"=>  $celular,
          "mail"=> $envio->destino_mail,
          "observacionesDelDomicilio"=> $envio->destino_observaciones,
          "cpdestino"=> $envio->destino_cp,
        ),
        'remitente' => $domicilio_remitente,
      );
      if ($provincia_origen == ""){
        $provincia_origen = $envio->origen_provincia;
        $sucursal_origen  = $envio->origen_sucursal;
      }
    }
    //////////////

    $url = WSController::getWS('validoPreimposiciones');
    $result = $ws->clientMetodPost($url, $lista);
    $resultArray = json_decode($result);

    if(isset( $resultArray->cod ) && ( $resultArray->cod == 0 ) ){
      // Pedido
      $newPedido = new Pedidos;
      $newPedido->id_estado_pedido = $estadoInicial;
      $newPedido->id_user =  Auth::user()->id;
      $newPedido->save();

      // Historial Pedido
      $newPedidoHistorial = new PedidosHistorial;
      $newPedidoHistorial->id_pedido = $newPedido->id;
      $newPedidoHistorial->id_user =  Auth::user()->id;
      $newPedidoHistorial->id_estado_pedido = $estadoInicial;
      $newPedidoHistorial->save();

      $envioMod = array();
      $enviosProcesadosError = array();

      foreach($resultArray->entity->listaEnvios as $preImposicion){
        $envioMod = Envios::find($preImposicion->idWeb);
        if( $preImposicion->estado == 'ERR' ){
          $flag_error = true;
          $enviosProcesadosError = $envioMod;
        }

        $envioMod->id_pedido = $newPedido->id;
        $envioMod->codigo_de_material_SAP = $preImposicion->codigoDeMaterialSAP;
        $destino_sucursal = ParametroController::getParametro('origen_sucursal_fulfillment');

        $array = json_decode($destino_sucursal, true);

        //Actualizar envio datos de Remitente pueden cambiarlos en cualquier momento
        $envioMod->origen_localidad     = $array['SUC_LOCALIDAD'];
        $envioMod->origen_direccion     = '';
        $envioMod->origen_calle         = $array['SUC_CALLE'];
        $envioMod->origen_altura        = $array['SUC_ALTURA'];
        $envioMod->origen_piso          = $domicilio_remitente["piso"];
        $envioMod->origen_departamento    = $domicilio_remitente["departamento"];
        $envioMod->origen_observaciones   = $domicilio_remitente["observacionesDelDomicilio"];
        $envioMod->origen_cod_area        = $domicilio_remitente["codDeAreaTelefonico"];
        $envioMod->origen_telefono        = $domicilio_remitente["telefono"];
        $envioMod->origen_celular       = $domicilio_remitente["celular"];
        $envioMod->origen_mail        = $domicilio_remitente["mail"];
        $envioMod->origen_cp        = $envioMod->origen_cp_cotiza;

        $posIni = strpos($preImposicion->comentario, '[');
        $posFin = strpos($preImposicion->comentario, ']');

        if($posIni != false && $posFin != false){
          $envioMod->volumetrico = (float)substr($preImposicion->comentario, $posIni + 1, $posFin - 1);
        }

        $envioMod->save();
      }
    }
    else {
      $error = 'Se produjo un error en la carga, volvé a intentarlo en unos minutos';

      Envios::where([['id_user','=', Auth::user()->id]] )->whereIn('id_estado', [$estadoEnvio, $estadoEnvioEnProceso, $estadoEnvioMasivo])->update(['id_estado'=> $estadoDescartado]);

      return redirect('/mis-envios')->with('warning', 'Error actualizando envios -- 02 '.$error);
      CustomLogger::logError(451, 'Envios Masivos Fulfillment - Error: '.$error);
    }

    echo '{"success":"OK","msg":"'.  $envioMod->id_pedido. '-'.$envioMod->codigo_de_material_SAP . '  "}';
  }

  public function	checkoutMasivo(Request $request)
  {
    $method = $request->method();

    //Envios seleccionados
    $envios_seleccionados = explode(";", $request->id_envios);

    //Valida si el usuario esta logueado
    $userController = new \App\Http\Controllers\UserController();
    if($userController->loginCheck() == false){
      return redirect('/logout');
    }

    $nroCliente = null;

    if( Auth::id()){
      $user = Auth::user();
      $usu_id = Auth::user()->id;

      //find estado pedido = cart
      $estadoInicial = EstadosPedidosController::getEstadoPedidoId( 'cart' );
      //find estado pedido = checkout
      $estadoPedido = EstadosPedidosController::getEstadoPedidoId( 'checkout' );

      //Estado Envio cargado
      $estadoEnvio = EstadosEnviosController::getEstadoEnvioId( 'loaded' );
      //Estado Envio en proceso de pago
      $estadoEnvioPago = EstadosEnviosController::getEstadoEnvioId( 'payment' );

      $materialPickUp = ParametroController::getParametro('MATERIAL_PICKUP');
      $materialPickUpUP = ParametroController::getParametro('MATERIAL_PICKUP_UP');

      $texto_posicion = false;

      // //////////////////////////////////
      $objCom = new comunesController();
      $usuarioPadre = $objCom->devolverDomicilioPadre();

      //$nroCliente = $usuarioPadre["nrocliente"];
      if ($usuarioPadre != null) {
        $usuario_id = $usuarioPadre->id;
      }else{
        $usuario_id =  Auth::user()->id;
      }
      $url = WSController::getWS('novedadesPickup');

      $ws = new WSController();
      $result = $ws->clientMetod( $url, array(
        'nroCliente' => $usuarioPadre["nrocliente"]),
        'POST' );

      $resultArrayNovedadesPickUp = json_decode($result);

      // /////////////////////////////////////

      //Pedidos
      $pedidos = Pedidos::whereIn('id_estado_pedido', [$estadoInicial, $estadoPedido ])->where( 'id_user', Auth::id())->orderBy('created_at', 'DESC')->limit(1)->get();

      if(!isset($pedidos[0])){
        return redirect('/mis-envios')->with('warning', 'Por favor, inicia tu pedido de envio.');
      }
      else {
        $idPedidos[] = $pedidos[0]->id;
      }

      $productos = array();

      //Verifico que un envio no sea UP, para poder cotizar sin importar la sucursal de origen
      foreach($envios_seleccionados as $env){
        $sql = 	"SELECT tipo_producto FROM web_envios where id_user = ".Auth::user()->id." and id = ".$env."";
        $sqltipo = DB::select($sql);

        foreach($sqltipo as $sq){
          array_push($productos, $sq->tipo_producto);
        }
      }

      $existeUP = false;
      $existeUP = in_array('UP', $productos);
      $valorCP =  in_array("CP",$productos);
      $valorEP = in_array('EP', $productos);

      $sqlDomicilio = "SELECT TIPO_DOMICILIO from WEB_DOMICILIOS where USU_ID = ".$usuario_id." and TIPO_DOMICILIO = 2 and ACTIVO = 1";
      $execSQL = DB::select($sqlDomicilio);
      // dd($productos, $valorCP, $valorEP, $existeUP);
      //   dd($valorEP == true || $valorCP == true);
      /*
       *	Estado del envio en proceso de pago
       */
      if(isset($envios_seleccionados[0])){
        //verifica que los envios seleccionados sean del mismo origen. MIENTRAS NO SEAN DE TIPO UP LOS PRODUCTOS
        if($existeUP==false && COUNT($execSQL)<1){
          $origen = Envios::select('origen_sucursal')->where( 'id_user', Auth::user()->id )->whereIn('id', $envios_seleccionados)->whereIn('id_pedido', $idPedidos)->groupBy('origen_sucursal')->distinct()->get();
          if( isset($origen) && (count($origen ) > 1) ){
            return redirect('/mis-envios')->with('warning', 'Por favor, seleccionar solo una sucursal de origen para cotizar.');
          }
        }elseif($existeUP==true && ($valorEP == true || $valorCP == true)){
          return redirect('/mis-envios')->with('warning', 'Por favor, seleccionar solo un tipo de producto.');
        } elseif (COUNT($execSQL)<1 ) {
          $origen = Envios::select('origen_sucursal')->where( 'id_user', Auth::user()->id )->whereIn('id', $envios_seleccionados)->whereIn('id_pedido', $idPedidos)->groupBy('origen_sucursal')->distinct()->get();
          if( isset($origen) && (count($origen ) > 1) ){
            return redirect('/mis-envios')->with('warning', 'Por favor, seleccionar solo un tipo de producto.');
          }
        }else{
          $origen = Envios::select('origen_provincia_cotiza')->where( 'id_user', Auth::user()->id )->whereIn('id', $envios_seleccionados)->whereIn('id_pedido', $idPedidos)->groupBy('origen_provincia_cotiza')->distinct()->get();
        }

        Envios::where('id_estado', $estadoEnvio)->where( 'id_user', Auth::user()->id )->whereIn('id', $envios_seleccionados)->whereIn('id_pedido', $idPedidos)->update(['id_estado'=> $estadoEnvioPago]);

        $envios = Envios::where('id_estado', $estadoEnvioPago)->where( 'id_user', Auth::user()->id )->whereIn('id', $envios_seleccionados)->whereIn('id_pedido', $idPedidos)->get();

        $envios3 = Envios::where( 'id_user', Auth::user()->id )->whereIn('id_pedido', $idPedidos)->select('id')->get();

        foreach($envios3 as $env){
          // limpia los envios que están en el pedido y no fueron seleccionados
          if (!in_array($env->id, $envios_seleccionados)) {
            Envios::where( 'id_user', Auth::user()->id )->where('id', $env->id)->whereIn('id_pedido', $idPedidos)->update(['id_estado'=> $estadoEnvio, 'id_pedido' => NULL]);
          }
        }

      }
      else {
        //verifica que los envios seleccionados sean del mismo origen. MIENTRAS NO SEAN DE TIPO UP LOS PRODUCTOS
        if($existeUP==false && COUNT($execSQL)<1){
          $origen = Envios::select('origen_sucursal')->where('id_estado', $estadoEnvio)->where( 'id_user', Auth::user()->id )->whereIn('id_pedido', $idPedidos)->groupBy('origen_sucursal')->distinct()->get();
          if( isset($origen) && (count($origen ) > 1) ){
            return redirect('/mis-envios')->with('warning', 'Por favor, seleccionar solo una sucursal de origen para cotizar.');
          }
        }elseif($existeUP==true && ($valorEP == true || $valorCP == true)){
          return redirect('/mis-envios')->with('warning', 'Por favor, seleccionar solo un tipo de producto.');
        } elseif (COUNT($execSQL)<1 ) {
          $origen = Envios::select('origen_sucursal')->where( 'id_user', Auth::user()->id )->whereIn('id', $envios_seleccionados)->whereIn('id_pedido', $idPedidos)->groupBy('origen_sucursal')->distinct()->get();
          if( isset($origen) && (count($origen ) > 1) ){
            return redirect('/mis-envios')->with('warning', 'Por favor, seleccionar solo un tipo de producto.');
          }
        }else{
          $origen = Envios::select('origen_provincia_cotiza')->where( 'id_user', Auth::user()->id )->whereIn('id', $envios_seleccionados)->whereIn('id_pedido', $idPedidos)->groupBy('origen_provincia_cotiza')->distinct()->get();
        }

        Envios::where('id_estado', $estadoEnvio)->where( 'id_user', Auth::user()->id )->whereIn('id_pedido', $idPedidos)->update(['id_estado'=> $estadoEnvioPago]);

        $envios = Envios::where('id_estado', $estadoEnvioPago)->where( 'id_user', Auth::user()->id )->whereIn('id_pedido', $idPedidos)->get();
      }

      // Si hay envios en el pedido los actualizo de estado
      if(count($envios) > 0){
        // Actualizo el estado del pedido // ver transaccion
        foreach($envios as $envio){
          $actPedido = \App\Pedidos::find($envio->id_pedido);

          if( $actPedido->id_estado_pedido == $estadoInicial ){
            $actPedido->id_estado_pedido = $estadoPedido;
          }

          $actPedido->save();

          // Historial Pedido
          $newPedido = new PedidosHistorial;
          $newPedido->id_pedido = $envio->id_pedido;
          $newPedido->id_user =  Auth::user()->id;
          $newPedido->id_estado_pedido = $estadoPedido;
          $newPedido->save();
        }

      }
      else{
        return redirect('/mis-envios')->with('warning', 'Por favor, cargar envios.');
      }

      //Pedidos
      $pedidosCheckout = Pedidos::where('id_estado_pedido', $estadoPedido)
        ->where( 'id_user', Auth::id())
        ->orderBy('created_at', 'DESC')
        ->limit(1)
        ->get();

      //dd($estadoPedido, $pedidosCheckout);

      $idpedidosCheckout[] = $pedidosCheckout[0]->id;

      if(isset($envios_seleccionados[0])){
        $enviosCheckout = Envios::where('id_estado', $estadoEnvioPago)
          ->where( 'id_user', Auth::user()->id )
          ->whereIn('id', $envios_seleccionados)
          ->whereIn('id_pedido', $idpedidosCheckout)
          ->orderBy('id_pedido', 'DESC')
          ->get();

        //dd($estadoEnvioPago, $envios_seleccionados, $idpedidosCheckout, $enviosCheckout);
      }
      else {
        $enviosCheckout = Envios::where('id_estado', $estadoEnvioPago)
          ->where( 'id_user', Auth::user()->id )
          ->whereIn('id_pedido', $idpedidosCheckout)
          ->orderBy('id_pedido', 'DESC')
          ->get();
      }

      if (isset( $enviosCheckout[0] ) ){
        $objCom = new comunesController();
        $usuarioPadre = $objCom->devolverPadre();
        $idCliente = $usuarioPadre->extradata->nroCliente;

        $datos = array();
        $datos = array("nroOrdenPedido" => $pedidosCheckout[0]->id,
          "nroCliente" => $idCliente,
        );

        foreach ($enviosCheckout as $envio){
          if($envio->codigo_de_material_SAP == NULL){
            $objCom = new comunesController();
            $objCom->auditar($request,$usu_id, "checkout","PedidosController\\checkout",'{"user_id":"'.$usu_id.'"," error": "Estado ERROR" ,"msg":"No se pudo obtener el material SAP del envio"}');

            return redirect('/mis-envios')->with('warning', 'Por favor, verifica que existen errores en tus envios.');
          }

          $material = $materialPickUp;
          if($envio->tipo_producto == 'UP'){
            $material = $materialPickUpUP;
          }

          $datos["listaDeEnviosAPreimponer"][] = array(
            "materialSAP" => $envio->codigo_de_material_SAP,
            "cantidad" => $envio->cantidad,
            "marcaFranqueo" => "",

            "cupon" => "",
            "materialPickup" => $envio->logistica == 'pickup' ? $material : null,
            // "fechaPickup" => $envio->logistica == 'pickup' ? $resultArrayNovedadesPickUp->entity->fecha_prox_pickup : null,
            "fechaPickup" => $resultArrayNovedadesPickUp->entity->fecha_prox_pickup
          );
        }

        // --------------------------
        $nroOrdenPedidoOriginal = $datos['nroOrdenPedido'];

        $ws = new WSController();

        // Obtengo URL
        $url = WSController::getWS('realizarCotizacion');

        $result = $ws->clientMetodPost($url, $datos);

        $resultArray = json_decode($result);

        if(isset( $resultArray->cod ) && ( $resultArray->cod != 0 ) ){
          $toReplace = array("0", "1", "2", "3", "4", "5", "6", "7", "8", "9", "-");
          $result = str_replace($toReplace, "", $resultArray->msg);

          return redirect('/mis-envios')->with('warning', $result);
        }

        $nroOrdenPedidoModificado = $resultArray->entity->nroOrdenPedido;
        $importePickup = $resultArray->entity->importePickup;
        $importePickup = str_replace("$", "", $importePickup);
        $importePickup = str_replace(",", ".", $importePickup);
        $importePickup = (float)$importePickup;

        $nroOrdenPedidoModificado = $resultArray->entity->nroOrdenPedido;
        $nroOrdenPedidoModificado = str_replace("$", "", $nroOrdenPedidoModificado);
        $nroOrdenPedidoModificado = str_replace(".", "", $nroOrdenPedidoModificado);
        $nroOrdenPedidoModificado = str_replace(",", ".", $nroOrdenPedidoModificado);
        $nroOrdenPedidoModificado = (float)$nroOrdenPedidoModificado;

        if( $nroOrdenPedidoModificado != (float)$idpedidosCheckout[0]){
          $montoPickup = $nroOrdenPedidoModificado;
        }
        else {
          $montoPickup = -1;
        }

        $filtros = "@p_id_user = '".Auth::user()->id."'";
        $filtros .= ", @p_numero_oferta = '".$resultArray->entity->nroOferta."'";
        $filtros .= ", @p_id_pedido = '".$nroOrdenPedidoOriginal."'";

        $filtros .= ", @p_fechaProximoPickup = '".$datos['listaDeEnviosAPreimponer'][0]['fechaPickup']."'";

        $filtros .= ", @p_montoPickUP = '".$montoPickup."'";

        $filtros .= ", @p_materialSAPPickUp = '".$datos['listaDeEnviosAPreimponer'][0]['materialPickup']."'";

        $qsql = "exec dbo.[WEB_PICKUP_INSERT] ".$filtros;
        $result = DB::select($qsql);


        if(isset( $resultArray->cod ) && ( $resultArray->cod == 0 ) ){
          $enviosCheckout->nroOferta = "";
          $enviosCheckout->importeTotal = "";

          ///////////////////////////////////////
          foreach ( $resultArray->entity->listaDeEnviosAPreimponer as $envioAPreimponer) {
            if($envioAPreimponer->texto != null){
              $texto_posicion = true;
            }
          }
          ///////////////////////////////////////

          //Se utilizan en la TPL
          if(isset( $resultArray->entity->nroOferta ) and isset($resultArray->entity->importeTotal)){
            $enviosCheckout->nroOferta = $resultArray->entity->nroOferta;
            $enviosCheckout->importeTotal = $resultArray->entity->importeTotal;

            if( !isset ($resultArray->entity->listaDeEnviosAPreimponer[0]->precioUnitario) && $resultArray->entity->listaDeEnviosAPreimponer[0]->precioUnitario == NULL ){

              $objCom = new comunesController();
              $objCom->auditar($request,$usu_id, "checkout","PedidosController\\checkout",'{"user_id":"'.$usu_id.'"," error": "Estado ERROR" ,"msg":"No se pudo realizar la cotizacion del envio"}');

              return redirect('/mis-envios')->with('warning', 'Hay envíos que tienen errores, por favor corregir y volvé a intentar cotizarlos.');
            }

            $enviosCheckout[0]['cantidad'] = $resultArray->entity->listaDeEnviosAPreimponer[0]->cantidad;
            $enviosCheckout[0]['precioUnitario'] = $resultArray->entity->listaDeEnviosAPreimponer[0]->precioUnitario;
            //dd($enviosCheckout, $resultArray->entity->listaDeEnviosAPreimponer);
            //Guardo datos de los envios -- Pensando que se respeta el order de envio
            for ($i=0; $i< COUNT($resultArray->entity->listaDeEnviosAPreimponer);$i++){
              //dd($resultArray->entity->listaDeEnviosAPreimponer, $enviosCheckout[$i]->id);
              $env = Envios::find($enviosCheckout[$i]->id);
              $env->precioUnitario = $resultArray->entity->listaDeEnviosAPreimponer[$i]->precioUnitario;
              $env->precioTotal = $resultArray->entity->listaDeEnviosAPreimponer[$i]->precioTotal;
              $env->importeTotalPosicion = $resultArray->entity->listaDeEnviosAPreimponer[$i]->importeTotalPosicion;
              $env->nroPosicion = $resultArray->entity->listaDeEnviosAPreimponer[$i]->nroPosicion;
              $env->save();


            }
          }
          else {
            $subj = "WS validoPreimposiciones";
            $msg = "Sin número de Oferta o Importe total, no se pudo realizar la cotizacion total del pedido";

            $email = ParametroController::getParametro('MAIL_ERROR');
            $email_CC = ParametroController::getParametro('MAIL_ERROR_CC');

            //mando mails
            CustomLogger::logError(48, $msg);
            //\Mail::to( $email )->cc( $email_CC )->send(new ErrorMail($user, $msg, $subj));

            // $objCom = new comunesController();
            // $objCom->auditar($request,$usu_id, "checkout","PedidosController\\checkout",'{"user_id":"'.$usu_id.'"," error": "Estado ERROR" ,"msg":"No se pudo realizar la cotizacion total del pedido"}');

            return redirect('/mis-envios')->with('warning', 'Ocurrió un problema y no pudimos realizar la cotización total del pedido, por favor, vuelva a intentar en unos minutos.');
          }

          for ($x=0;$x<COUNT($enviosCheckout);$x++){
            if ( (isset($resultArray->entity->listaDeEnviosAPreimponer[$x]->precioUnitario)) && (isset($enviosCheckout[$x])) ){
              $enviosCheckout[$x]['precioUnitario'] = str_replace(".", ",",$resultArray->entity->listaDeEnviosAPreimponer[$x]->precioUnitario);
              $enviosCheckout[$x]['precioTotal'] = $resultArray->entity->listaDeEnviosAPreimponer[$x]->precioTotal;
              $enviosCheckout[$x]['importeTotalPosicion'] = $resultArray->entity->listaDeEnviosAPreimponer[$x]->importeTotalPosicion;
            }
          }

          $importeTotal_bkp = $enviosCheckout->importeTotal;
          $enviosCheckout->importeTotal= $enviosCheckout->importeTotal?str_replace(".", ",",$enviosCheckout->importeTotal):0;

          $pedidosInicial = Pedidos::where('id_estado_pedido', $estadoPedido)->where( 'id_user', Auth::id())->orderBy('created_at', 'DESC')->limit(1)->get();

          //Guardo Oferta y Importe por Pedido
          $pedido = \App\Pedidos::find($pedidosInicial[0]->id);
          $pedido->numero_oferta = $resultArray->entity->nroOferta;
          $pedido->monto =  $resultArray->entity->importeTotal;

          $monto = $pedido->monto;

          $pedido->monto = str_replace('$',"",$pedido->monto);
          $pedido->monto = str_replace('.',"",$pedido->monto);
          $pedido->monto = str_replace(',',".",$pedido->monto);

          $pedido->monto = (float)trim($pedido->monto);

          //dd($pedido->monto);

          $pedido->save();

        }
        else {
          $error = 'Se produjo un error vuelvé a intentarlo en unos minutos';

          $msg = "WS realizarCotizacion - Estado: ERROR  \n" ;
          $msg .=  $resultArray->msg . "\n";

          $msgLog = "WS realizarCotizacion - Estado: ERROR ". $resultArray->msg;

          $user = '';
          if(isset(Auth::user()->name)){
            $user = Auth::user();
            $usu_id = Auth::user()->id;
          }

          $subj = "WS validoPreimposiciones";

          $email = ParametroController::getParametro('MAIL_ERROR');
          $email_CC = ParametroController::getParametro('MAIL_ERROR_CC');

          //mando mails
          CustomLogger::logError(49, $msgLog);
          //\Mail::to( $email )->cc( $email_CC )->send(new ErrorMail($user, $msg, $subj));

          // $objCom = new comunesController();
          // $objCom->auditar($request,$usu_id, "checkout","PedidosController\\checkout",'{"user_id":"'.$usu_id.'"," error": "Estado ERROR" ,"msg":"'.$msg.'"}');

          return redirect('/mis-envios')->with('warning', 'Ocurrió un problema y no pudimos realizar la cotización de tu pedido, por favor te pedimos que intentes en unos minutos, si aún no pudiste operar, por favor comunícate con nuestro centro de ayuda.');

        }
      }

      //Si no hay envios en checkout lo redirecciono a pedido
      if(count($enviosCheckout) > 0){

        $sucursalesController = new SucursalesController();

        $hprv = $sucursalesController->provincias();

        $provincias = array();
        $estados = array();

        if (isset($hprv) && !isset($hprv["cod"])){

          for ($i=0;$i<COUNT($hprv);$i++){
            $provincias[$hprv[$i]["codigo"]] = $hprv[$i]["nombre"];
          }

          $envios = array();
          foreach($enviosCheckout as $envio){
            $envios[] = $envio->origen_provincia_nombre = (isset($provincias[$envio->origen_provincia_cotiza]))?$provincias[$envio->origen_provincia_cotiza]:"";
            $envios[] = $envio->destino_provincia_nombre = (isset($provincias[$envio->destino_provincia]))?$provincias[$envio->destino_provincia]:"";
            $envios[] = $envio->ancho = str_replace('.',',', sprintf("%01.3f", $envio->ancho) );
            $envios[] = $envio->altura =  str_replace('.',',', sprintf("%01.3f", $envio->altura) );
            $envios[] = $envio->largo =  str_replace('.',',', sprintf("%01.3f", $envio->largo) );
            $envios[] = $envio->peso =  str_replace('.',',', sprintf("%01.3f", $envio->peso) );

          }
        }
        else {
          return redirect('/mis-envios')->with('warning', 'Se ha producido un error, por favor vuelva a intentar en unos minutos.');
        }

        $saldoController = new SaldoController();
        $saldoActual = $saldoController->getSaldoValor( $request );

        $mercadopago_habilitado_id = ParametroController::getParametro('WEB_MERCADOPAGO_HABILITADO'); 	// add line kb-61
        $mercadopago_habilitado = false; 																// add line kb-61
        if ( Auth::id() == $mercadopago_habilitado_id || $mercadopago_habilitado_id == "0" ) {
          $mercadopago_habilitado = true;
        }

        $tiene_descuento = false;
        if( $resultArray->cod == 0 ){
          for($i = 0; $i < count($enviosCheckout); $i++) {
            if( $resultArray->entity->listaDeEnviosAPreimponer[$i]->importeDescPosicion != ""){
              $tiene_descuento = true;
              break;
            }
          }
        }

        $usuario = $objCom->devolverPadreWS();
        $nroCliente = $usuario->cliente;


        ///////////////////////////////////////////////////////////////
        $CuentaCorrienteController = new CuentaCorrienteController();
        $cuentaCorriente =  $CuentaCorrienteController->consultarSaldo($nroCliente);

        //$cuentacorriente_habilitado = session("usuario_cuentacorriente_tiene", false);
        $cuentacorriente_habilitado =  $cuentaCorriente->flag_cta_cte == 'SI' ? true : false;
        $cuentacorriente_bloqueada = session("usuario_cuentacorriente_bloqueada", false);
        $saldo_habilitado = true;
        $flag_mensaje = "";

        if($cuentacorriente_bloqueada == true){
          $response_ws = $CuentaCorrienteController->consultarSaldo( $nroCliente );

          if ( $response_ws->obs1 != "" || $response_ws->obs1 != null ) {
            $flag_mensaje = $response_ws->obs1;
          }
        }

        if ($cuentaCorriente->error == false){
          $imp_descubierto = (float)$cuentaCorriente->imp_descubierto;
        } else {
          $imp_descubierto = 0.00;
        }

        $mostrar_mensaje_cc = false;
        $mensaje_cc = "";

        $saldoActual = str_replace("$", "", $saldoActual);
        $saldoActual = str_replace(".", "", $saldoActual);
        $saldoActual = str_replace(",", ".", $saldoActual);

        $importeTotal = $importeTotal_bkp;
        $importeTotal = str_replace("$", "", $importeTotal);
        $importeTotal = str_replace(".", "", $importeTotal);
        $importeTotal = str_replace(",", ".", $importeTotal);
        $importeTotal = (float)$importeTotal;

        if ($cuentacorriente_habilitado) {
          if ( $saldoActual + $imp_descubierto < $importeTotal ){
            $cuentacorriente_habilitado = false;
            $saldo_habilitado = false;
            $mostrar_mensaje_cc = true;
            $mensaje_cc = "El precio de este pedido supera tu límite de crédito y/o tu saldo disponible. ¡No te preocupes! Podés abonarlo utilizando los medios de pago alternativos.";
          }
        }

        // $enviosCheckout = Envios::where('id_estado', $estadoEnvioPago)
        //   ->where( 'id_user', Auth::user()->id )
        //   ->whereIn('id_pedido', $idpedidosCheckout)
        //   ->orderBy('id_pedido', 'DESC')
        //   ->get();
        //     $enviosCheckout->nroOferta = $resultArray->entity->nroOferta;
        //     $enviosCheckout->importeTotal = $resultArray->entity->importeTotal;
        //     $enviosCheckout[0]['cantidad'] = $resultArray->entity->listaDeEnviosAPreimponer[0]->cantidad;
        //     $enviosCheckout[0]['precioUnitario'] = $resultArray->entity->listaDeEnviosAPreimponer[0]->precioUnitario;

        return view('pedido.checkout', [
          'medios' => MediosDePago::where([
            ['proveedor', '=', 'SPS Decidir'],
            ['activa', '=', '1']
          ])->get(),
          'saldo' => $saldoActual,
          'envios' => $enviosCheckout,
          'mercadopago_habilitado' => $mercadopago_habilitado, // add line kb-61

          'tiene_descuento' => $tiene_descuento,
          'cotizacion' => $resultArray,
          'texto_posicion' => $texto_posicion,
          'nroCliente' => $nroCliente,
          'imp_descubierto' => $imp_descubierto,
          'cuentacorriente_habilitado' => $cuentacorriente_habilitado,
          'cuentacorriente_bloqueada' => $cuentacorriente_bloqueada,
          'saldo_habilitado' => $saldo_habilitado,
          'mostrar_mensaje_cc' => $mostrar_mensaje_cc,
          'mensaje_cc' => $mensaje_cc,
          'flag_mensaje' => $flag_mensaje,
          'origen' => 'envio'
        ]);
      }
      else{
        return redirect('/mis-envio')->with('warning', 'sale porque no hay nada');
      }
    }
    else {
      return redirect('/');
    }
  }
  public function	checkoutMasivoFulfillment(Request $request)
  {
		$nuevo_envios_seleccionados = null;
		$method = $request->method();
		$envios_seleccionados = explode(";", $request->id_envios);
		// dd($envios_seleccionados);
		if (session()->has('test')) {
			// Recuperar los datos de la sesión
			$envios_seleccionados = session('test');
			$nuevo_envios_seleccionados = $envios_seleccionados;
		}
		if (!$request->has('id_envios')) {
			$pedidosCla = session('pedidosCla');
			$envios_seleccionados = $pedidosCla;
		}


		session()->forget('pedidosCla');
		session(['pedidosCla' => $envios_seleccionados]);


		// dd($pedidosCla, $envios_seleccionados);
		//Valida si el usuario esta logueado
		$userController = new \App\Http\Controllers\UserController();
		if ($userController->loginCheck() == false) {

			return redirect('/logout');
		}

		$nroCliente = null;


		if (Auth::id()) {
			$user = Auth::user();
			$usu_id = Auth::user()->id;

			//find estado pedido = cart
			$estadoInicial = EstadosPedidosController::getEstadoPedidoId('cart');
			//find estado pedido = checkout
			$estadoPedido = EstadosPedidosController::getEstadoPedidoId('checkout');

			//Estado Envio cargado
			$estadoEnvio = EstadosEnviosController::getEstadoEnvioId('loaded');
			//Estado Envio en proceso de pago
			$estadoEnvioPago = EstadosEnviosController::getEstadoEnvioId('payment');

			$materialPickUp = ParametroController::getParametro('MATERIAL_PICKUP');
			$materialPickUpUP = ParametroController::getParametro('MATERIAL_PICKUP_UP');
			$materialColecta = ParametroController::getParametro('MATERIAL_COLECTA');
			$texto_posicion = false;

			// //////////////////////////////////
			$objCom = new comunesController();
			$usuarioPadre = $objCom->devolverDomicilioPadre();

			//$nroCliente = $usuarioPadre["nrocliente"];
			if ($usuarioPadre != null) {
				$usuario_id = $usuarioPadre->id;
			} else {
				$usuario_id = Auth::user()->id;
			}
			$url = WSController::getWS('novedadesPickup');

			$ws = new WSController();
			$result = $ws->clientMetod(
				$url,
				array(
					'nroCliente' => $usuarioPadre["nrocliente"]
				),
				'POST'
			);

			$resultArrayNovedadesPickUp = json_decode($result);

			//Pedidos -> creo pedido

			$pedidos = Pedidos::where('id_user', Auth::id())
				->orderBy('id', 'DESC')->limit(1)->get();

			if (isset($pedidos[0]) && $pedidos[0]->id_estado_pedido == $estadoPedido) {
				//Limpio envios cotizados anteriormente
				$idPedido = $pedidos[0]->id;

				Envios::where('id_user', Auth::id())->where('id_pedido', $idPedido)->update([
					'id_estado' => $estadoEnvio,
					'id_pedido' => '',
					'nroPosicion' => ''
					//,'nroOferta' => ''  
				]);
				// $idPedido = $pedidos[0]->id;
			} else {
				// Pedido
				$newPedido = new Pedidos;
				$newPedido->id_estado_pedido = $estadoPedido;
				$newPedido->id_user = Auth::user()->id;
				$newPedido->save();

				$idPedido = $newPedido->id;
				// Historial Pedido
				$newPedidoHistorial = new PedidosHistorial;
				$newPedidoHistorial->id_pedido = $idPedido;
				$newPedidoHistorial->id_user = Auth::user()->id;
				$newPedidoHistorial->id_estado_pedido = $estadoPedido;
				$newPedidoHistorial->save();
			}

			$pedidos = Pedidos::where('id', $idPedido)->get();

			if (!isset($pedidos[0])) {

				return redirect('/mis-envios')->with('warning', 'Por favor, inicia tu pedido de envio.');
			} else {
				$idPedidos[] = $pedidos[0]->id;
			}
			// asigno id pedido a envios seleccionados
			Envios::where('id_user', Auth::user()->id)->whereIn('id', $envios_seleccionados)->update(['id_estado' => $estadoEnvioPago, 'id_pedido' => $idPedido]);
			$envios = Envios::whereIn('id_pedido', $idPedidos)->get();
			//dd($idPedido, $envios);

			$productos = array();

			//Verifico que un envio no sea UP, para poder cotizar sin importar la sucursal de origen
			foreach ($envios_seleccionados as $env) {
				$sql = "SELECT tipo_producto FROM web_envios where id_user = " . Auth::user()->id . " and id = " . $env . "";
				$sqltipo = DB::select($sql);

				foreach ($sqltipo as $sq) {
					array_push($productos, $sq->tipo_producto);
				}
			}


			$existeUP = false;
			$existeUP = in_array('UP', $productos);
			$valorCP = in_array("CP", $productos);
			$valorEP = in_array('EP', $productos);


			$sqlDomicilio = "SELECT TIPO_DOMICILIO from WEB_DOMICILIOS where USU_ID = " . $usuario_id . " and TIPO_DOMICILIO = 2 and ACTIVO = 1";
			$execSQL = DB::select($sqlDomicilio);
			// dd($productos, $valorCP, $valorEP, $existeUP);
			//   dd($valorEP == true || $valorCP == true);
			/*
			 *	Estado del envio en proceso de pago
			 */
			if (isset($envios_seleccionados[0])) {
				//verifica que los envios seleccionados sean del mismo origen. MIENTRAS NO SEAN DE TIPO UP LOS PRODUCTOS
				if ($existeUP == false && COUNT($execSQL) < 1) {
				} elseif (COUNT($execSQL) < 1) {
					$origen = Envios::select('origen_sucursal')->where('id_user', Auth::user()->id)->whereIn('id', $envios_seleccionados)->whereIn('id_pedido', $idPedidos)->groupBy('origen_sucursal')->distinct()->get();
				} else {
					$origen = Envios::select('origen_provincia_cotiza')->where('id_user', Auth::user()->id)->whereIn('id', $envios_seleccionados)->whereIn('id_pedido', $idPedidos)->groupBy('origen_provincia_cotiza')->distinct()->get();
				}

				// Envios::where('id_estado', $estadoEnvio)->where( 'id_user', Auth::user()->id )->whereIn('id', $envios_seleccionados)->whereIn('id_pedido', $idPedidos)->update(['id_estado'=> $estadoEnvioPago]);

				$envios = Envios::where('id_estado', $estadoEnvioPago)->where('id_user', Auth::user()->id)->whereIn('id', $envios_seleccionados)->whereIn('id_pedido', $idPedidos)->get();

				// $envios3 = Envios::where( 'id_user', Auth::user()->id )->whereIn('id_pedido', $idPedidos)->select('id')->get();

				// foreach($envios3 as $env){
				// 	// limpia los envios que están en el pedido y no fueron seleccionados
				// 	if (!in_array($env->id, $envios_seleccionados)) {
				// 		Envios::where( 'id_user', Auth::user()->id )->where('id', $env->id)->whereIn('id_pedido', $idPedidos)->update(['id_estado'=> $estadoEnvio, 'id_pedido' => NULL]);
				// 	}
				// }

			} else {


				return redirect('/mis-envios')->with('warning', 'Por favor, seleccione los envios.');
				// //verifica que los envios seleccionados sean del mismo origen. MIENTRAS NO SEAN DE TIPO UP LOS PRODUCTOS
				// if($existeUP==false && COUNT($execSQL)<1){
				// 	$origen = Envios::select('origen_sucursal')->where('id_estado', $estadoEnvio)->where( 'id_user', Auth::user()->id )->whereIn('id_pedido', $idPedidos)->groupBy('origen_sucursal')->distinct()->get();
				// 	if( isset($origen) && (count($origen ) > 1) ){


				// 		return redirect('/mis-envios')->with('warning', 'Por favor, seleccionar solo una sucursal de origen para cotizar2.');
				// 	}
				// }elseif($existeUP==true && ($valorEP == true || $valorCP == true)){


				// 	return redirect('/mis-envios')->with('warning', 'Por favor, seleccionar solo un tipo de producto.');
				// } elseif (COUNT($execSQL)<1 ) {
				// 	$origen = Envios::select('origen_sucursal')->where( 'id_user', Auth::user()->id )->whereIn('id', $envios_seleccionados)->whereIn('id_pedido', $idPedidos)->groupBy('origen_sucursal')->distinct()->get();
				// 	if( isset($origen) && (count($origen ) > 1) ){

				// 		return redirect('/mis-envios')->with('warning', 'Por favor, seleccionar solo un tipo de producto.');
				// 	}
				// }else{
				// 	$origen = Envios::select('origen_provincia_cotiza')->where( 'id_user', Auth::user()->id )->whereIn('id', $envios_seleccionados)->whereIn('id_pedido', $idPedidos)->groupBy('origen_provincia_cotiza')->distinct()->get();
				// }

				// Envios::where('id_estado', $estadoEnvio)->where( 'id_user', Auth::user()->id )->whereIn('id_pedido', $idPedidos)->update(['id_estado'=> $estadoEnvioPago]);

				// $envios = Envios::where('id_estado', $estadoEnvioPago)->where( 'id_user', Auth::user()->id )->whereIn('id_pedido', $idPedidos)->get();
			}

			// Si hay envios en el pedido los actualizo de estado
			if (count($envios) > 0) {
				// Actualizo el estado del pedido // ver transaccion
				foreach ($envios as $envio) {
					$actPedido = \App\Pedidos::find($envio->id_pedido);

					if ($actPedido->id_estado_pedido == $estadoInicial) {
						$actPedido->id_estado_pedido = $estadoPedido;
					}

					$actPedido->save();

					// Historial Pedido
					$newPedido = new PedidosHistorial;
					$newPedido->id_pedido = $envio->id_pedido;
					$newPedido->id_user = Auth::user()->id;
					$newPedido->id_estado_pedido = $estadoPedido;
					$newPedido->save();
				}

			} else {


				return redirect('/mis-envios')->with('warning', 'Por favor, cargar envios.');
			}
			//hasta acá no hizo el cambio de nroPosicion
			//Pedidos
			$pedidosCheckout = Pedidos::where('id_estado_pedido', $estadoPedido)
				->where('id_user', Auth::id())
				->orderBy('created_at', 'DESC')
				->limit(1)
				->get();

			//dd($estadoPedido, $pedidosCheckout);

			$idpedidosCheckout[] = $pedidosCheckout[0]->id;

			if (isset($envios_seleccionados[0])) {
				$enviosCheckout = Envios::where('id_estado', $estadoEnvioPago)
					->where('id_user', Auth::user()->id)
					->whereIn('id', $envios_seleccionados)
					->whereIn('id_pedido', $idpedidosCheckout)
					->orderBy('id_pedido', 'DESC')
					->get();

				//dd($estadoEnvioPago, $envios_seleccionados, $idpedidosCheckout, $enviosCheckout);
			} else {
				$enviosCheckout = Envios::where('id_estado', $estadoEnvioPago)
					->where('id_user', Auth::user()->id)
					->whereIn('id_pedido', $idpedidosCheckout)
					->orderBy('id_pedido', 'DESC')
					->get();
			}

			if (isset($enviosCheckout[0])) {
				$objCom = new comunesController();
				$usuarioPadre = $objCom->devolverPadre();
				$idCliente = $usuarioPadre->extradata->nroCliente;

				$datos = array();
				$datos = array(
					"nroOrdenPedido" => $pedidosCheckout[0]->id,
					"nroCliente" => $idCliente,
				); //987654

				foreach ($enviosCheckout as $envio) {


					if ($envio->codigo_de_material_SAP == NULL && $envio->FullFilment != 2) {
						$objCom = new comunesController();
						$objCom->auditar($request, $usu_id, "checkout", "PedidosController\\checkout", '{"user_id":"' . $usu_id . '"," error": "Estado ERROR" ,"msg":"No se pudo obtener el material SAP del envio"}');
						return redirect('/mis-envios')->with('warning', 'Por favor, verifica que existen errores en tus envios.');
					}

					$material = $materialPickUp;
					if ($envio->tipo_producto == 'UP') {
						$material = $materialPickUpUP;
					}

					$datos["listaDeEnviosAPreimponer"][] = array(
						"materialSAP" => $envio->codigo_de_material_SAP,
						"cantidad" => $envio->cantidad,
						"marcaFranqueo" => "",

						"cupon" => "",
						"materialPickup" => $envio->logistica == 'pickup' ? $material : null,
						// "fechaPickup" => $envio->logistica == 'pickup' ? $resultArrayNovedadesPickUp->entity->fecha_prox_pickup : null,
						"fechaPickup" => $resultArrayNovedadesPickUp->entity->fecha_prox_pickup
					);
					if ($envio->FullFilment == 1) {
						$results = DB::select('exec dbo.[WEB_FULFILLMENT_OBTENER_MATERIAL_ARMADO] ?', [$envio->peso]);

						$datos["listaDeEnviosAPreimponer"][] = array(
							"materialSAP" => $results[0]->codigo_de_material_SAP,
							"cantidad" => 1,
							"marcaFranqueo" => "",

							"cupon" => "",
							"materialPickup" => null,
							// "fechaPickup" => $envio->logistica == 'pickup' ? $resultArrayNovedadesPickUp->entity->fecha_prox_pickup : null,
							"fechaPickup" => null
						);
						// dd($datos);
					}
					// elseif($envio->FullFilment === 0){
					// 	$datos["listaDeEnviosAPreimponer"][] = array(
					// 		"materialSAP" => $materialColecta,
					// 		"cantidad" => 1,
					// 		"marcaFranqueo" => "",

					// 		"cupon" => "",
					// 		"materialPickup" =>null,
					// 		// "fechaPickup" => $envio->logistica == 'pickup' ? $resultArrayNovedadesPickUp->entity->fecha_prox_pickup : null,
					// 		"fechaPickup" => null
					// 	);
					// }
				}
				//dd($datos);

				// --------------------------
				$nroOrdenPedidoOriginal = $datos['nroOrdenPedido'];

				$ws = new WSController();

				// Obtengo URL
				$url = WSController::getWS('realizarCotizacion');
				//dd($datos);
				$result = $ws->clientMetodPost($url, $datos);

				$resultArray = json_decode($result);
				// dd($datos, $resultArray);

				if (isset($resultArray->cod) && ($resultArray->cod != 0)) {
					$toReplace = array("0", "1", "2", "3", "4", "5", "6", "7", "8", "9", "-");
					$result = str_replace($toReplace, "", $resultArray->msg);

					return redirect('/mis-envios')->with('warning', $result);
				}
				// hasta acá sigue sin haberlo hecho
				$nroOrdenPedidoModificado = $resultArray->entity->nroOrdenPedido;
				$importePickup = $resultArray->entity->importePickup;
				$importePickup = str_replace("$", "", $importePickup);
				$importePickup = str_replace(",", ".", $importePickup);
				$importePickup = (float) $importePickup;

				$nroOrdenPedidoModificado = $resultArray->entity->nroOrdenPedido;
				$nroOrdenPedidoModificado = str_replace("$", "", $nroOrdenPedidoModificado);
				$nroOrdenPedidoModificado = str_replace(".", "", $nroOrdenPedidoModificado);
				$nroOrdenPedidoModificado = str_replace(",", ".", $nroOrdenPedidoModificado);
				$nroOrdenPedidoModificado = (float) $nroOrdenPedidoModificado;
				//si el cliente tiene pickup en nroOrdenPedido tendra el monto a cobrar por pickup (descuento aplicado)
				//sino devuelve el nro de id que se envió


				//dd($resultArray, $nroOrdenPedidoModificado , $idpedidosCheckout[0]);

				if ($nroOrdenPedidoModificado != (float) $idpedidosCheckout[0]) {
					$montoPickup = $nroOrdenPedidoModificado;
				} else {
					$montoPickup = -1;
				}

				//dd($resultArray->entity->nroOrdenPedido, $nroOrdenPedidoModificado, $montoPickup);

				// dd($datos, $resultArray);
				///terminé realizarCotizacion
				//dd("llamar a [dbo].[WEB_PICKUP_INSERT]");

				// --------------------------------------

				//$descuentoBonificacion = $result;

				//if( $resultArray->cod == 0 && $importePickup > 0 ){ //modificacion furiosa 27-11
				//if( $resultArray->cod == 0 &&  $montoPickup != -1){
				$filtros = "@p_id_user = '" . Auth::user()->id . "'";
				$filtros .= ", @p_numero_oferta = '" . $resultArray->entity->nroOferta . "'";
				$filtros .= ", @p_id_pedido = '" . $nroOrdenPedidoOriginal . "'";

				$filtros .= ", @p_fechaProximoPickup = '" . $datos['listaDeEnviosAPreimponer'][0]['fechaPickup'] . "'";

				$filtros .= ", @p_montoPickUP = '" . $montoPickup . "'";

				$filtros .= ", @p_materialSAPPickUp = '" . $datos['listaDeEnviosAPreimponer'][0]['materialPickup'] . "'";

				/*dd(
					"recibido: ",
					$resultArray,
					"tratado: ",
					$nroOrdenPedidoModificado,
					"montoPickup: ",
					$montoPickup,
					$filtros
				);*/

				$qsql = "exec dbo.[WEB_PICKUP_INSERT] " . $filtros;

				//dd($qsql);
				$result = DB::select($qsql);

				//dd($qsql, $result);
				// -------------------------------------------



				//}
				// dd($resultArray);
				if (isset($resultArray->cod) && ($resultArray->cod == 0)) {
					$enviosCheckout->nroOferta = "";
					$enviosCheckout->importeTotal = "";

					///////////////////////////////////////
					foreach ($resultArray->entity->listaDeEnviosAPreimponer as $envioAPreimponer) {
						if ($envioAPreimponer->texto != null) {
							$texto_posicion = true;
						}
					}
					///////////////////////////////////////

					//Se utilizan en la TPL
					if (isset($resultArray->entity->nroOferta) and isset($resultArray->entity->importeTotal)) {
						if (!isset($resultArray->entity->listaDeEnviosAPreimponer[0]->precioUnitario) && $resultArray->entity->listaDeEnviosAPreimponer[0]->precioUnitario == NULL) {

							$objCom = new comunesController();
							$objCom->auditar($request, $usu_id, "checkout", "PedidosController\\checkout", '{"user_id":"' . $usu_id . '"," error": "Estado ERROR" ,"msg":"No se pudo realizar la cotizacion del envio"}');

							return redirect('/mis-envios')->with('warning', 'Hay envíos que tienen errores, por favor corregir y volvé a intentar cotizarlos.');
						}

						//dd($enviosCheckout, $resultArray->entity->listaDeEnviosAPreimponer);
						//Guardo datos de los envios -- Pensando que se respeta el order de envio
						$j = 0;
						for ($i = 0; $i < COUNT($resultArray->entity->listaDeEnviosAPreimponer); $i++) {
							//dd($resultArray->entity->listaDeEnviosAPreimponer, $enviosCheckout[$i]->id);
							$env = Envios::find($enviosCheckout[$j]->id);

							$env->precioUnitario = $resultArray->entity->listaDeEnviosAPreimponer[$i]->precioUnitario;
							$env->precioTotal = (float) $resultArray->entity->listaDeEnviosAPreimponer[$i]->precioTotal;
							$env->importeTotalPosicion = $resultArray->entity->listaDeEnviosAPreimponer[$i]->importeTotalPosicion;
							$env->nroPosicion = $resultArray->entity->listaDeEnviosAPreimponer[$i]->nroPosicion;

							if ($env->FullFilment == 1) {
								//envios y preimposiciones pueden diferir de cantidades por fullFillment, separo contadores para el find
								$i++;
								$env->precioTotal += (float) $resultArray->entity->listaDeEnviosAPreimponer[$i]->precioTotal;
							}

							$env->save();
							$j++;
						}
						$enviosCheckout = Envios::where('id_estado', $estadoEnvioPago)
							->where('id_user', Auth::user()->id)
							->whereIn('id_pedido', $idpedidosCheckout)
							->orderBy('id_pedido', 'DESC')
							->get();

						$enviosCheckout->nroOferta = $resultArray->entity->nroOferta;
						$enviosCheckout->importeTotal = $resultArray->entity->importeTotal;

						$enviosCheckout[0]['cantidad'] = $resultArray->entity->listaDeEnviosAPreimponer[0]->cantidad;
						$enviosCheckout[0]['precioUnitario'] = $resultArray->entity->listaDeEnviosAPreimponer[0]->precioUnitario;

					} else {
						$subj = "WS validoPreimposiciones";
						$msg = "Sin número de Oferta o Importe total, no se pudo realizar la cotizacion total del pedido";

						//$email = ParametroController::getParametro('MAIL_ERROR');
						//$email_CC = ParametroController::getParametro('MAIL_ERROR_CC');

						//mando mails
						CustomLogger::logError(56, $msg);
						//\Mail::to( $email )->cc( $email_CC )->send(new ErrorMail($user, $msg, $subj));

						$objCom = new comunesController();
						$objCom->auditar($request, $usu_id, "checkout", "PedidosController\\checkout", '{"user_id":"' . $usu_id . '"," error": "Estado ERROR" ,"msg":"No se pudo realizar la cotizacion total del pedido"}');

						return redirect('/mis-envios')->with('warning', 'Ocurrió un problema y no pudimos realizar la cotización total del pedido, por favor, vuelva a intentar en unos minutos.');
					}
					// dd($resultArray, $enviosCheckout);

					for ($x = 0; $x < COUNT($enviosCheckout); $x++) {
						// if ( (isset($resultArray->entity->listaDeEnviosAPreimponer[$x]->precioUnitario)) && (isset($enviosCheckout[$x])) )
						$enviosCheckout[$x]['precioUnitario'] = str_replace(".", ",", $enviosCheckout[$x]['precioUnitario']);
					}

					$importeTotal_bkp = $enviosCheckout->importeTotal;
					$enviosCheckout->importeTotal = $enviosCheckout->importeTotal ? str_replace(".", ",", $enviosCheckout->importeTotal) : 0;

					$pedidosInicial = Pedidos::where('id_estado_pedido', $estadoPedido)->where('id_user', Auth::id())->orderBy('created_at', 'DESC')->limit(1)->get();

					//Guardo Oferta y Importe por Pedido
					$pedido = \App\Pedidos::find($pedidosInicial[0]->id);
					$pedido->numero_oferta = $resultArray->entity->nroOferta;
					$pedido->monto = $resultArray->entity->importeTotal;

					$monto = $pedido->monto;

					$pedido->monto = str_replace('$', "", $pedido->monto);
					$pedido->monto = str_replace('.', "", $pedido->monto);
					$pedido->monto = str_replace(',', ".", $pedido->monto);

					$pedido->monto = (float) trim($pedido->monto);

					//dd($pedido->monto);

					$pedido->save();

				} else {
					$error = 'Se produjo un error vuelvé a intentarlo en unos minutos';

					$msg = "WS realizarCotizacion - Estado: ERROR  \n";
					$msg .= $resultArray->msg . "\n";

					$msgLog = "WS realizarCotizacion - Estado: ERROR " . $resultArray->msg;

					$user = '';
					if (isset(Auth::user()->name)) {
						$user = Auth::user();
						$usu_id = Auth::user()->id;
					}

					$subj = "WS validoPreimposiciones";

					//$email = ParametroController::getParametro('MAIL_ERROR');
					//$email_CC = ParametroController::getParametro('MAIL_ERROR_CC');

					//mando mails
					CustomLogger::logError(57, $msgLog);
					//\Mail::to( $email )->cc( $email_CC )->send(new ErrorMail($user, $msg, $subj));

					$objCom = new comunesController();
					$objCom->auditar($request, $usu_id, "checkout", "PedidosController\\checkout", '{"user_id":"' . $usu_id . '"," error": "Estado ERROR" ,"msg":"' . $msg . '"}');

					return redirect('/mis-envios')->with('warning', 'Ocurrió un problema y no pudimos realizar la cotización de tu pedido, por favor te pedimos que intentes en unos minutos, si aún no pudiste operar, por favor comunícate con nuestro centro de ayuda.');

				}
			}
			// acá ya los cambió
			//Si no hay envios en checkout lo redirecciono a pedido
			if (count($enviosCheckout) > 0) {

				$sucursalesController = new SucursalesController();

				$hprv = $sucursalesController->provincias();

				$provincias = array();
				$estados = array();

				if (isset($hprv) && !isset($hprv["cod"])) {

					for ($i = 0; $i < COUNT($hprv); $i++) {
						$provincias[$hprv[$i]["codigo"]] = $hprv[$i]["nombre"];
					}

					$envios = array();
					foreach ($enviosCheckout as $envio) {
						$envios[] = $envio->origen_provincia_nombre = (isset($provincias[$envio->origen_provincia_cotiza])) ? $provincias[$envio->origen_provincia_cotiza] : "";
						$envios[] = $envio->destino_provincia_nombre = (isset($provincias[$envio->destino_provincia])) ? $provincias[$envio->destino_provincia] : "";
						$envios[] = $envio->ancho = str_replace('.', ',', sprintf("%01.3f", $envio->ancho));
						$envios[] = $envio->altura = str_replace('.', ',', sprintf("%01.3f", $envio->altura));
						$envios[] = $envio->largo = str_replace('.', ',', sprintf("%01.3f", $envio->largo));
						$envios[] = $envio->peso = str_replace('.', ',', sprintf("%01.3f", $envio->peso));

					}
				} else {

					return redirect('/home')->with('warning', 'Se ha producido un error, por favor vuelva a intentar en unos minutos.');
				}

				$saldoController = new SaldoController();
				//				CustomLogger::logError(600, "1: Llama a getSaldoValor desde checkout");
				//				$saldoActual = $saldoController->getSaldoValor( $request );


				$saldo = $saldoController->getSaldo($request);
				//dd($saldoActual);

				$mercadopago_habilitado_id = ParametroController::getParametro('WEB_MERCADOPAGO_HABILITADO'); 	// add line kb-61
				$mercadopago_habilitado = false; 																// add line kb-61
				if (Auth::id() == $mercadopago_habilitado_id || $mercadopago_habilitado_id == "0") {
					$mercadopago_habilitado = true;
				}

				$tiene_descuento = false;
				if ($resultArray->cod == 0) {
					for ($i = 0; $i < count($enviosCheckout); $i++) {
						if ($resultArray->entity->listaDeEnviosAPreimponer[$i]->importeDescPosicion != "") {
							$tiene_descuento = true;
							break;
						}
					}
				}

				// $nroCliente = Auth::user()->nrocliente != null ? Auth::user()->nrocliente : Auth::user()->user_id;

				// if($nroCliente = Auth::user()->nrocliente != null) {
				// 	$nroCliente = Auth::user()->nrocliente;
				// } else {
				// 	$nroCliente = User::where( 'user_id', (Auth::user()->user_id))->get()->nrocliente;
				// 	 //367
				// }

				$usuario = $objCom->devolverPadreWS();
				$nroCliente = $usuario->cliente;

				//dd('usuario: ',$usuario);

				///////////////////////////////////////////////////////////////
				//				$CuentaCorrienteController = new CuentaCorrienteController();
				//CustomLogger::logError(600, "2: Llama a consultar saldo desde checkout a Cuenta Corriente");
				//				$cuentaCorriente =  $CuentaCorrienteController->consultarSaldo($nroCliente);
				//dd($cuentaCorriente);

				//$cuentacorriente_habilitado = session("usuario_cuentacorriente_tiene", false);
				$cuentacorriente_habilitado = $saldo->flag_cta_cte == 'SI' ? true : false;
				$cuentacorriente_bloqueada = session("usuario_cuentacorriente_bloqueada", false);
				$saldo_habilitado = true;
				$flag_mensaje = "";
				//dd($nroCliente, $cuentaCorriente);

				if ($cuentacorriente_bloqueada == true) {
					//                    $response_ws = $CuentaCorrienteController->consultarSaldo($nroCliente);
					//CustomLogger::logError(600, "Llama a consultar saldo desde checkout");

					//					if ( $response_ws->obs1 != "" || $response_ws->obs1 != null ) {
					//						$flag_mensaje = $response_ws->obs1;
					if ($saldo->obs1 != "" || $saldo->obs1 != null) {
						$flag_mensaje = $saldo->obs1;
					}
				}

				if ($saldo->error == false) {
					$imp_descubierto = (float) $saldo->imp_descubierto;
				} else {
					$imp_descubierto = 0.00;
				}

				$mostrar_mensaje_cc = false;
				$mensaje_cc = "";

				$saldoActual = str_replace("$", "", $saldo->saldo);
				$saldoActual = str_replace(".", "", $saldoActual);
				$saldoActual = str_replace(",", ".", $saldoActual);

				//$enviosCheckout->importeTotal = "$111,401,123.14"; //$2.745,25

				//dd($enviosCheckout->importeTotal);

				$importeTotal = $importeTotal_bkp;
				$importeTotal = str_replace("$", "", $importeTotal);
				$importeTotal = str_replace(".", "", $importeTotal);
				$importeTotal = str_replace(",", ".", $importeTotal);
				$importeTotal = (float) $importeTotal;
				// if ($cuentacorriente_habilitado) {
				// 	if ( $saldoActual + $imp_descubierto < $importeTotal ){
				// 		$cuentacorriente_habilitado = false;
				// 		$saldo_habilitado = false;
				// 		$mostrar_mensaje_cc = true;
				// 		$mensaje_cc = "El precio de este pedido supera tu límite de crédito y/o tu saldo disponible. ¡No te preocupes! Podés abonarlo utilizando los medios de pago alternativos.";
				// 	}
				// }

				return view('pedido.checkout', [
					'medios' => MediosDePago::where([
						['proveedor', '=', 'SPS Decidir'],
						['activa', '=', '1']
					])->get(),
					'saldo' => $saldoActual,
					'envios' => $enviosCheckout,
					'mercadopago_habilitado' => $mercadopago_habilitado, // add line kb-61

					'tiene_descuento' => $tiene_descuento,
					'cotizacion' => $resultArray,
					'texto_posicion' => $texto_posicion,
					'nroCliente' => $nroCliente,
					'imp_descubierto' => $imp_descubierto,
					'cuentacorriente_habilitado' => $cuentacorriente_habilitado,
					'cuentacorriente_bloqueada' => $cuentacorriente_bloqueada,
					'saldo_habilitado' => $saldo_habilitado,
					'mostrar_mensaje_cc' => $mostrar_mensaje_cc,
					'mensaje_cc' => $mensaje_cc,
					'flag_mensaje' => $flag_mensaje,
					'nuevo_envios_seleccionados' => $nuevo_envios_seleccionados,
					'origen' => 'envio'
				]);
			} else {

				//return redirect('/envio'); // sale porque no hay nada
			}
		} else {

			return redirect('/');
		}
	}
  public function showModEnvioFulFillment(Request $request,$pagina = 0, $origen_envio = null)
  {
      $objCom = new comunesController();
        $res_usr = $objCom->devolverPadreWS();
        $NRO_CLIENTE = $res_usr->extradata->nroCliente;
      $funcionesFulfillment = new FulfillmentController();
 $origen_sucursal = ParametroController::getParametro('origen_sucursal_fulfillment');
        $parametro_origen = json_decode($origen_sucursal, true);
        $materialesSAP = $funcionesFulfillment->cMaterial('C', $NRO_CLIENTE);
        // $total_registros_sap = count($materialesSAP);
        $accion = "CONSULTA";
        $contadores = $request->input('contadores', null);
        $sku = $request->input('sku', null);
        $_modEnvio = $this->traerEnvio($request);
        // dd($_modEnvio);

        $descripcion_material = $request->input('descripcion_material', null);
        $tamano_pagina = 100;
        $pagina_actual = 1;
        if ($pagina != 0) {
            $pagina_actual = $pagina;
        }
        $skuId = (int) $request->input('id');
        $_enviosSKU = DB::select('EXEC dbo.[WEB_ENVIOS_SKU_GET] ?', [$skuId]);
                // dd($_enviosSKU);


        $result = DB::select("EXEC SP_WEB_SKU_AMC ?, ?, ?,?,@pagina = ?, @tamano_pagina = ?", [
            $accion,
            $NRO_CLIENTE,
            $sku,
            $descripcion_material,
            $pagina_actual,
            $tamano_pagina,
        ]);

        $skus = array_column($materialesSAP, 'sku');

        $usuarioPadreDomicilioPickup = $res_usr;
        //si no está en domicilio
        $domic_remitente = new DomicilioRemitenteController();
        if (isset(json_decode($domic_remitente->traerDomicilio($request))->msg->RAZONSOCIAL)) {
            $razonSocial = json_decode($domic_remitente->traerDomicilio($request))->msg->RAZONSOCIAL;
        } else {
            $razonSocial = $usuarioPadreDomicilioPickup->extradata->razonSocial;
        }
        $sucursalesController = new SucursalesController;
        $dataSetProvincias = $sucursalesController->provincias();
        if (!empty($skus)) {
            // Ejecutar el SP para obtener solo la descripción de los SKUs
            $accion = "CONSULTA";

            $resultadosDB = DB::select("EXEC SP_WEB_SKU_AMC ?, ?, ?,?, @tamano_pagina=100", [
                $accion,
                $NRO_CLIENTE,
                $sku,
                $descripcion_material,
            ]);
            // dd($resultadosDB);
            $materialesSAP = $funcionesFulfillment->agruparDatosdeSap($resultadosDB, $materialesSAP);
            $materialesSAPFiltrados = array_filter($materialesSAP, function ($item) {
                return $item->disponible != 0;
            });
            $total_registros_sap = count($materialesSAPFiltrados);
        } else {
            $usuario = $objCom->devolverPadreWS();

            return view('fulfillment.nuevo_envio.nuevo_envio')
                ->with([
                    'usuario' => $usuario,
                    'provincias' => $dataSetProvincias,
                ])
                ->withErrors(['error' => 'Ocurrió un problema al procesar la solicitud de SAP.']);
        }

        $tamano_pagina = 5;
        $total_registros = isset($total_registros_sap) ? $total_registros_sap : 0;

        $inicio = ($pagina_actual - 1) * $tamano_pagina;
        $materiales_paginados = array_slice($materialesSAPFiltrados, $inicio, $tamano_pagina);
        $paginador = new LengthAwarePaginator(
            // $result, 
            $materiales_paginados,
            $total_registros,
            $tamano_pagina,
            $pagina_actual,
            ['path' => url()->current()]
        );

        if ($pagina != 0 || isset($request['descripcion_material'])) {
            // dd($contadores);
            $contadoresArray = $contadores ? json_decode($contadores, true) : [];
            // var_dump($contadoresArray);
            $contadoresCollection = collect($contadoresArray);
            // var_dump($contadoresCollection);
            $usuario = $objCom->devolverPadreWS();

            return view('fulfillment.nuevo_envio.tabla_sku', [
                'datos_sku' => $materiales_paginados,
                'sku' => $sku,
                'descripcion_material' => $descripcion_material,
                'paginador' => $paginador,
                'contadores' => $contadoresCollection,
                'origen_nombre' => $razonSocial,
                'usuario' => $usuario,
            'parametro_origen' => $parametro_origen,


            ]);
        }
        $usuario = $objCom->devolverPadreWS();


        $sucursal_usuario = "";
        $nroCliente = $usuario->extradata->nroCliente; // la variable $usuario contiene los datos del padre (devolverPadreWS)
        $res_usr = $usuario;
        $nroCliente = $res_usr->extradata->nroCliente;
        $datosAdicionales = new datosAdicController(Auth::user()->id);
        $datosAdicional = $datosAdicionales->traerDatos();
        $sucursal_usuario = "";
        if (!is_null($datosAdicional[0]->origen_sucursal)) {
            $filtros = "";
            $sucursal_usuario = $datosAdicional[0]->origen_sucursal;
            $datoAdicionalSuc = substr($datosAdicional[0]->origen_sucursal, 0, 1);
            $id_usuario = Auth::user()->id;
        } else {
            $datoAdicionalSuc = "";
        }

        $re_padrews = $res_usr;
        // dd($re_padrews);
        $datos = array();
        $datos[0] = $re_padrews->extradata;

        $localidades = SucursalesController::localidades($datos[0]->PROVINCIA);
        $sucursalesImpo = SucursalesController::sucursales($datos[0]->PROVINCIA, 0, 'I');
        //$sucursalesImpo1 = SucursalesController::sucursales($datos[0]->prov_adic, 0, 'I');

        if ($sucursal_usuario != null && $sucursal_usuario != "") {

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
        $contadoresCollection = collect($contadores ? json_decode($contadores, true) : []);
        $nroCliente = $res_usr->extradata->nroCliente;
        $provincia_origen     = $usuario->extradata->prov_adic;
        $cpGrupo = [$parametro_origen['CODIGO_POSTAL']];
        $contadoresCollection = collect($contadores ? json_decode($contadores, true) : []);
        // dd($materiales_paginados);
        
        return view('fulfillment.nuevo_envio.nuevo_envio', [
      '_enviosSKU' => $_enviosSKU,
      '_modEnvio' => $_modEnvio,
            'provincias' => $dataSetProvincias,
            'datos_sku' => $materiales_paginados,
            'sku' => $sku,
            'descripcion_material' => $descripcion_material,
            'paginador' => $paginador,
            'sucursal_usuario' => $sucursal_usuario,
            'contadores' => $contadoresCollection,
            'usuario' => $usuario,
            'idCliente' => $nroCliente, //18087,
            'provincia_origen' => $provincia_origen,
            'cpGrupo' => $cpGrupo,
            'origen_nombre' => $razonSocial,
            'parametro_origen' => $parametro_origen,

        ]);
  }

    public function verificarStock(string $sku, string $nroCliente): bool
    {
      try {
        $fulfillmentController = new \App\Http\Controllers\FulfillmentController();
        $materialesSAP = $fulfillmentController->cMaterial('C', $nroCliente);

        if (!is_array($materialesSAP)) {
          return false;
        }

        foreach ($materialesSAP as $material) {
          if (
            isset($material['sku'], $material['stock']) &&
            $material['sku'] === $sku &&
            (int)$material['stock'] > 0
          ) {
            return true;
          }
        }
      } catch (\Exception $e) {
        CustomLogger::logError(6044, "Error al verificar stock en SAP para SKU $sku y cliente $nroCliente: " . $e->getMessage());
      }

      return false;
    }
}