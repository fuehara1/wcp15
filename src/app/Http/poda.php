public function cargaEnvioPost(Request $request,$origen_envio = null)
  {
    session_start();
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


    if (isset($domicilio[0]) && isset($domicilio[0]->ACTIVO)){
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

    $envios = Envios::whereIn('id_estado', [$estadoEnvio, $estadoEnvioEnProceso])
      ->where( 'id_user', Auth::user()->id  )
      //->where('tipo_producto','CP')
      ->whereIn('tipo_producto',['CP', 'EP', 'UP','EU'])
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
    //dd($plantas);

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
        $filtros .= ", @pLOGISTICA  = '".$envio->logistica."'";

        $qsql = "exec dbo.[WEB_DOMICILIO_REMITENTE] ".$filtros;
        $result = DB::select($qsql);

        if(!empty($result)) {
          $domicilio_remitente["razonSocial"] = $envio->origen_nombre;
          $domicilio_remitente["calle"] = $result[0]->calle;
          $domicilio_remitente["altura"] = $result[0]->altura;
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
          }else{//Si tiene usuario padre le inserta el domicilio de este
            $domicilio_remitente["codigoProvincia"] =$domicilio_pickup_padre[0]->PROVINCIA;
            $domicilio_remitente["cpremitente"] =  $domicilio_pickup_padre[0]->CP;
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
      $url = WSController::getWS('validoPreimposiciones');
      $result = $ws->clientMetodPost($url, $lista);
      $resultArray = json_decode($result);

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

          //Actualizar envio datos de Remitente pueden cambiarlos en cualquier momento
          //$envioMod->origen_provincia     = $datos[0]->PROVINCIA;
          $envioMod->origen_localidad     = $domicilio_remitente["localidad"];//= $datos[0]->LOCALIDAD;
          $envioMod->origen_direccion     = '';//$datos[0]->CALLE;
          $envioMod->origen_calle         = $domicilio_remitente["calle"];//= $datos[0]->CALLE;
          $envioMod->origen_altura        = $domicilio_remitente["altura"];//= $alturaRemitente;
          $envioMod->origen_piso          = $domicilio_remitente["piso"];//= $datos[0]->PISO;
          $envioMod->origen_departamento    = $domicilio_remitente["departamento"];//= $datos[0]->DEPARTAMENTO;
          $envioMod->origen_observaciones   = $domicilio_remitente["observacionesDelDomicilio"];//= $observacionesRemitente;
          $envioMod->origen_cod_area        = $domicilio_remitente["codDeAreaTelefonico"];//= $cod_area_telefonoRemitente;
          $envioMod->origen_telefono        = $domicilio_remitente["telefono"];//= $datos[0]->TELEFONO;
          $envioMod->origen_celular       = $domicilio_remitente["celular"];//= $celularRemitente;
          $envioMod->origen_mail        = $domicilio_remitente["mail"];//= $datos[0]->EMAIL;
          $envioMod->origen_cp        = $envioMod->origen_cp_cotiza;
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
            $envioMod->suc_destino_nombre = $dbSuc[0]->SUC_NOMBRE;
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
        $msg .=  $resultArray->msg . "\n";
        $subj = "WS validoPreimposiciones";
        $email = ParametroController::getParametro('MAIL_ERROR');
        $email_CC = ParametroController::getParametro('MAIL_ERROR_CC');
        //mando mails
        $user = '';

        if( Auth::user()->id) {
          $user = Auth::user();
          $usu_id = Auth::user()->id;
        }

        \Mail::to( $email )->cc( $email_CC )->send(new ErrorMail($user, $msg, $subj));
        $objCom = new comunesController();
        $objCom->auditar($request,$usu_id, "validaPreImposicion - 02","PedidosController\\index",'{"user_id":"'.$usu_id.'"," error": "Estado ERROR" ,"msg":"'.$msg.'"}');

        Envios::where([['id_user','=', Auth::user()->id]] )->whereIn('id_estado', [$estadoEnvio, $estadoEnvioEnProceso, $estadoEnvioMasivo])->update(['id_estado'=> $estadoDescartado]);

        return redirect('/dashboard')->with('warning', $error );
      }

      if(!$objCom->tieneDatos()){
        return redirect('datosadicreq');
      }

      $enviosTable = new MisEnviosController();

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


        $cantidad_enviosComunes = COUNT($enviosProcesadosComunes);
      }
      else {
        //EL WS NO DEBERIA TRAER EL entity VACIA PERO EN CASO DE QUE SUCEDA SE EMITE UN MENSAJE
        //$salida = self::makeTableEnvios2($envios,"","CARGAR_ENVIO");
        $cantidad_enviosComunes = 0;
      }

      $cantidad_envios_erroneos = count($envios_erroneos);
    }
    else {
      $newPedido = new Pedidos;
      $newPedido->id_estado_pedido = $estadoInicial;
      $newPedido->id_user =  Auth::user()->id;
      $newPedido->save();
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

    $enviosTable = new MisEnviosController();
    $salida_erroneos = $enviosTable->makeTableEnvios2($envios_erroneos,"","ENVIOS_ERRONEOS",$request);

    /* ---- Para prueba de Lockers ---- */
    $provincia_origen   = $usuario->extradata->prov_adic;
    $sucursal_origen  = $usuario->extradata->sucursal;

    return view('mcr.mis_envios', [
        'origen_nombre' => $razonSocial,
        'datos_facturacion' => $datos[0],
        'cant_enviosComunes' => $cantidad_enviosComunes,
        'criterio_sucursal' => $criterio_sucursal,
        'criterio_provincia' => $criterio_provincia,
        'provincia_origen' => $provincia_origen,
        'sucursal_origen'  => $sucursal_origen,
        'provincia_adicional' => $datosAdicional[0]->PROVINCIA,
        'sucursal_adicional'  => $datosAdicional[0]->origen_sucursal,
        'pro_suc_adic' => $datoAdicionalSuc,
        'tolerancia' => $toleranciaPesoGramos,
        'toleranciaPesoMaximo' => $toleranciaPesoMaximo,
        'toleranciaPorcentaje' => $toleranciaPorcentaje,
        'carga_limite'=> $limite,
        'tabla_erroneos' => $salida_erroneos,
        'cant_envios_erroneos' => $cantidad_envios_erroneos,
        'newIdPedido' => isset($newPedido) ? $newPedido->id : '',
        '_tienePickUp' => $_tienePickUp,
        'usuario' => $usuario,
      ]);
  }
