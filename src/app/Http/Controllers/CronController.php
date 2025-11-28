<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Http\Controllers\WSController;
use App\Cron;
use App\Envios;
use App\EstadosPedidos;
use App\Pedidos;
use App\PedidosHistorial;
use App\Mail\EmailCron;

use Session;

class CronController extends Controller
{
    private static $habilitado;
    private static $user_mail;
    private static $user_pass;
    private static $notification_mail;

    public static function procesar_pedidos_MP()
    {
        self::establecer_parametros();

        if(self::$habilitado != 'SI'){
            return response()->json([
                'status' => 'warning',
                'message' => 'CRON_HABILITADO parameter is not true'
            ]);
        }

        $clienteWS = new WSController();

        $clienteWS->login([
            "mail" => self::$user_mail,
            "pass" => self::$user_pass
        ]);

        $results = array();
        $qsql = "exec dbo.[CRON_CONSULTA_MERCADOPAGO]";
        $results = DB::select($qsql);

        //dd('results', $results);
        /*
        array:1 [▼
          0 => {#733 ▼
            +"external_reference": "0000550322-17107-envio"
            +"payment_status": "ingreso"
            +"fechaCupon": "20220816"
            +"id_pedido": "17107"
            +"user_id": 715
          }
        ]
        */

        if(empty($results)) {
            return response()->json([
                'status' => 'warning',
                'message' => 'CRON_CONSULTA_MERCADOPAGO returns empty array'
            ]);
        }

        foreach ($results as $result) {
            
            $res = self::procesar_pedido($result, $clienteWS);
            $res_json = $res ? json_decode($res->content()) : null;

            $reg = Cron::where('pedido_id', $result->id_pedido)
                    ->where('again', true)
                    ->first();

            //dd('result', $result, $res, $res_json);        

            if($res_json == null || $res_json->status != 'ok') {  //el pedido no pudo ser reprocesado
                
                if($reg == null){ // es la primera vez que se reprocesa este pedido
                    Cron::create([
                        'pedido_id' => $result->id_pedido,
                        'explanation' => $res_json->message,
                        'again' => true,
                        'attempts' => 1
                    ]);    
                } else {
                    if($reg->attempts >= 5) {                        
                        CronController::enviarMail(new Request([ //debo mandar un mail
                            'content' => 'aca va el contenido del mail',
                        ]));

                        $reg->again = false;

                        $estado_pedido = EstadosPedidos::where('estado', 'abandoned')->first();
                        
                        $pedido = new Pedidos($reg->pedido_id);
                        $pedido->id_estado_pedido = $estado_pedido->id; //14 paso el pedido a abandonado
                        $pedido->save();
                        
                    } else {
                        $reg->attempts++;
                        $reg->explanation = $res_json->message;
                    }

                    $reg->save();
                }                
            } else {  //el pedido fue procesado correctamente, debo eliminarlo de la lista
                if($reg != null) {
                    $reg->again = false;
                    $reg->save();
                }
            }
        }

        return response()->json([
                'status' => 'ok',
                'message' => ''
            ]);
    }

    public static function enviarMail(Request $request) //aca en el request le envias los datos del envio
    {
        $request->merge(['subject' => config("CRON")]);

        \Mail::to(self::$notification_mail)->send(new EmailCron($request, self::$notification_mail));

        return view('formgenerico_respuesta');


    }

    public static function procesar_pedido($result, $clienteWS)
    {
        $user_id = $result->user_id;

        //actualizo el saldo en nuestra base
        self::actualizar_saldo($result, $clienteWS);
 
        //le pregunto a la API de "MERCADO PAGO" información sobre el external_reference
        $mp = new MercadoPagoController();
        $payment = $mp->getPagosRecibidos($result->external_reference);
        $array_payment = (array)$payment;

        // si el pedido YA FUE PAGADO ...
        if(!empty($array_payment)){

            //lo quito de la lista de sospechosos (tabla WEB_MERCADOPAGO)
            $res = self::quitar_de_sospechosos($result, $array_payment);

            if($res == null) {
                return response()->json([
                    'status' => 'fail',
                    'message' => '[WEB_MERCADOPAGO_DELETE] returns an empty array'
                ]);
            }

            //actualizo el estado del pedido y el envío y obtengo datos para
            //actualizar el saldo en el integrador
            $datas = self::actualiza_estado_pedido_envio($result, $array_payment);

            if($array_payment[0]->status != 'approved') {
                return response()->json([
                    'status' => 'warning',
                    'message' => 'Payment status is not approved.'
                ]);
            }

            if( isset( $datas[0]->tipo ) ){

                //actualizo el saldo en SAP
                $res = self::actualizar_saldo_integrador($datas, $clienteWS, $result);

                if(empty($res)) {
                    return response()->json([
                        'status' => 'fail',
                        'message' => 'WS actualizarSaldo 2.'
                    ]);
                }
                //dd($url, $vec_datos, $res);
            }
        } else {
            return response()->json([
                    'status' => 'warning',
                    'message' => 'Process without payment.'
                ]);
        }

        //////////////////////////////////////////////////////////////

        //dd('aqui: ', $result);

        $lista = array();
        $lista_envio = array();

        //armo la lista para enviar al integrador de envios para éste pedido
        $response = self::arma_lista_envio($result, $lista, $lista_envio);

        if($response->status == 'fail'){
            return response()->json([
                'status' => 'fail',
                'message' => $response->message
            ]);
        }


        //confirmo al Integrador
        $url = WSController::getWS('confirmarEnvio');
        $result = $clienteWS->clientMetodPost($url, $lista_envio);
        $resultArray = json_decode($result);

        //dd('confirmarEnvio2', $url, $lista_envio, $resultArray);
        
        //1-7 hasta aca esta todo ok
        ////////////////////////////////////////

        //dd($resultArray);
        if( isset( $resultArray->cod ) && $resultArray->cod == 0 ) {
        
            $id_pedido = 0;

            $estadoEnvioPreImpo = EstadosEnviosController::getEstadoEnvioId( 'preimpo' );
            $estadoPedidoFacturado = EstadosPedidosController::getEstadoPedidoId( 'invoiced' );
            $estadoEnvioError = EstadosEnviosController::getEstadoEnvioId( 'error' );
            $estadoPedidoCancel = EstadosEnviosController::getEstadoEnvioId( 'cancel' );

            //actualizo el estado con lo obtenido en las preimposiciones
            $enviosProcesadosError= self::actualizar_estados(
                $user_id,
                $resultArray->entity->listaImposiciones, 
                $lista_envio,
                $id_pedido,
                $estadoEnvioPreImpo,
                $estadoPedidoFacturado,
                $estadoPedidoCancel
            );
                
            // Actualizo estados de Pedidos a pendiente Facturacion -                   
            if($id_pedido  != 0 ){
                Pedidos::where( 'id_user', $user_id )
                ->where('id', $id_pedido)
                ->update([
                    'id_estado_pedido' => $estadoPedidoFacturado,
                    'numero_oferta' => $lista_envio['nroOferta'],
                    'monto' => $lista[0]->monto,
                ]);
            }
            
            if(isset($enviosProcesadosError[0])){
                response()->json([
                    'status' => 'warning',
                    'message' => 'Error al generar la preimposicion. Envíos con errores.'
                ]);                       
            }
                    
            $envios = Envios::whereIn('id_estado', [$estadoEnvioPreImpo, $estadoEnvioError])->where( 'id_pedido', $id_pedido )->where( 'id_user', $user_id  )->get();   
                                        
            if(!isset($envios[0])){
                response()->json([
                    'status' => 'warning',
                    'message' => 'Error al generar la preimposicion.'
                ]);          
            }

            return response()->json([
                'status' => 'ok',
                'response' => 'preimposición generada correctamente.'
            ]);
        }
        else {
            response()->json([
                'status' => 'warning',
                'message' => 'Error al generar la preimposicion - result vacio.'
            ]);
        }
    }

    public static function actualizar_saldo($result, $clienteWS)
    {
        $url = WSController::getWS('actualizarSaldo');

        $qsql = "exec dbo.[WEB_PEDIDOS_ACTUALIZAR_SALDO] @pIDPEDIDO = '".$result->id_pedido."'";
        $lista = DB::select($qsql);

        if(empty($lista)) {
            return response()->json([
                'status' => 'fail',
                'message' => 'WEB_PEDIDOS_ACTUALIZAR_SALDO returns empty array'
            ]);
        }

        //dd($lista);

        /*
        array:1 [▼
          0 => {#740 ▼
            +"nrocliente": "0000550322"
            +"codigoTarjeta": null
            +"montoingresado": "133.71"
            +"actualizar_saldo": null
            +"nroCupon": null
          }
        ]
        */

        if($lista[0]->actualizar_saldo == '1'){

            $datos = array(
                "nroCliente" => $lista[0]->nrocliente,
                "detalle" => array()
            );
                
            $detalle = array(
                "importeAModificar" => $lista[0]->montoingresado,
                "signo"             => "+",
                "codigoTarjeta"     => $lista[0]->codigoTarjeta,
                "nroCupon"          => $lista[0]->nroCupon,
                "fechaCupon"        => date('Ymd')
            );

            array_push($datos['detalle'], $detalle);

            $json = $clienteWS->clientMetod($url, $datos, "POST");
            $saldo = json_decode($json, true);

            //dd('crash actualizarSaldo', $saldo);

            if( $saldo['cod'] != 0){
                return response()->json([
                    'status' => 'fail',
                    'message' => 'WS actualizarSaldo 1. {cod: '.$saldo['cod'].', msg: '.$saldo['msg'].'}'
                ]);
            }
            
            //dd('break');

            Pedidos::where( 'id_user', $result->user_id)
                ->where('id', $result->id_pedido )
                ->update(['actualizar_saldo'=> null]);
        }
    }

    public static function quitar_de_sospechosos($result, $array_payment)
    {
        //lo saco de la tabla WEB_MERCADOPAGO
        $filtros = "@pEXTERNAL_REFERENCE = '".$result->external_reference."'";
        $filtros .= ", @ppayment_status = '".$array_payment[0]->status."'";
        
        $qsql = "exec dbo.[WEB_MERCADOPAGO_DELETE] ".$filtros;

        return DB::select($qsql);
    }

    public static function actualiza_estado_pedido_envio($result, $array_payment)
    {
        //si el pago fue aprobado 'approved' en "MERCADO PAGO" cambio el estado del pedido y del envío
            
        //envio->id_estado  = 5 (payment - En proceso de pago)  
        /// ... cambia a ...
        //envio->id_estado = 11 (paid_out - Pagado)

        //pedido->id_estado = 15 (payment_mercadopago - En proceso de pago MercadoPago)
        /// ... cambia a ...
        ///pedido->id_estado = 5 (accepted - Aceptado)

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

        //devuelve una estructura para modificar el saldo en el integrador
        return $datas;
    }

    public static function actualizar_saldo_integrador($datas, $clienteWS, $result)
    {
        $vec_datos = array(
            "nroCliente" => $datas[0]->nroCliente,
            "detalle" => array()
        );
            
        $detalle = array(
            "importeAModificar" => $datas[0]->importeAModificar,
            "signo"             => $datas[0]->signo,
            "codigoTarjeta"     => $datas[0]->codigoTarjeta,
            "nroCupon"          => $datas[0]->nroCupon,
            "fechaCupon"        => $result->fechaCupon
        );

        array_push($vec_datos['detalle'], $detalle);

        $url = WSController::getWS('actualizarSaldo');
        
        $json = $clienteWS->clientMetod($url, $vec_datos, "POST");
        
        return json_decode($json, true);
    }

    public static function arma_lista_envio($result, &$lista, &$lista_envio)
    {
        //arma un lista con todos los envíos con estado paid_out - Pagados pertenecientes al pedido
        //
        $qsql = "exec dbo.[WEB_ENVIOS_PAGADOS] @pids = '".$result->id_pedido."'";
        $lista = DB::select($qsql);

        if($lista == null){
            return response()->json([
                'status' => 'fail',
                'message' => '[WEB_ENVIOS_PAGADOS] returns empty array'
            ]);
        }

        //dd('WEB_ENVIOS_PAGADOS', $result, $lista);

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
            $r = DB::select($qsql);

            if($r == null){
                return response()->json([
                    'status' => 'fail',
                    'message' => '[WEB_SUCURSAL_GET] returns empty array'
                ]);
            }

            //dd($qsql, $r);

            $sucursalImposicion = empty($r) ? '' : $r[0]->SUC_CODIGO_PLANTA;

            //dd( $item );
            array_push(
                $lista_envio["listaImposiciones"],  
                [
                    "idWeb" => $item->idWeb,
                    "tipoDeEvento" => $item->tipoDeEvento,
                    "idCliente" => $item->idCliente,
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

        return response()->json([
            'status' => 'ok',
            'message' => ''
        ]);
    }

    public static function actualizar_estados($user_id, $listaImposiciones, $lista_envio, &$id_pedido, $estadoEnvioPreImpo, $estadoPedidoFacturado, $estadoPedidoCancel)
    {
        $enviosProcesadosError = array();

        foreach($listaImposiciones as $imposicion){
            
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
            
            //$tns[] = $imposicion->tn;

            $envioMod->id_pedido = $lista_envio['nroOrdenPedido'];
            $envioMod->ven_codigo = $lista_envio['nroCliente'];
            $envioMod->save();
            
            LockerPudoController::isPudoReserve($envioMod); // kb-156 - add
            // Historial Pedido
            $newPedido = new PedidosHistorial;
            $newPedido->id_pedido = $envioMod->id_pedido;
            $newPedido->id_user =  $user_id;
            
            if( $imposicion->estado == 'ERR' ){                                 
                $newPedido->id_estado_pedido = $estadoPedidoCancel;
            }
            else {
                $newPedido->id_estado_pedido = $estadoPedidoFacturado;
            }
            
            $newPedido->id_envio = $imposicion->idWeb;
            $newPedido->save();
                                        
            $id_pedido = $envioMod->id_pedido;
            //$cli_grupo = $envioMod->cli_grupo;
            //$ordernumber= $envioMod->ordernumber;       
        }

        return $enviosProcesadosError;
    }

    public static function establecer_parametros()
    {
        self::$habilitado = ParametroController::getParametro('CRON_HABILITADO');
        self::$user_mail = ParametroController::getParametro('CRON_USER_MAIL');
        self::$user_pass = ParametroController::getParametro('CRON_USER_PASS');
        self::$notification_mail = ParametroController::getParametro('CRON_NOTIFICATION_MAIL');

        if(self::$habilitado == null ){
            self::$habilitado = \Config::get('constants.cron.habilitado');
        }

        if(self::$user_mail == null || self::$user_pass == null){
            self::$user_mail = \Config::get('constants.cron.user_mail');
            self::$user_pass = \Config::get('constants.cron.user_pass');
        }

        if(self::$notification_mail == null ){
            self::$notification_mail = \Config::get('constants.cron.notification_mail');
        }
    }
}
