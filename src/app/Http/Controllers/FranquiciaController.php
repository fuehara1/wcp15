<?php
namespace App\Http\Controllers;
use App\CustomLogger;
use App\comunes;
use App\Envios;
use App\Pedidos;
use App\EstadosPedidos;
use App\EstadosEnvios;
use App\PedidosHistorial;
use App\MediosDePago;
use App\Parametros;
use App\DatosAdicionales;
use App\TipoDePago;
use App\Decidir;
use App\Http\Controllers\datosAdicController;
use App\Http\Controllers\SucursalesController;
use App\Http\Controllers\SaldoController;
use App\Http\Controllers\MercadoPagoController;
use App\Http\Controllers\PedidosController;
use App\Http\Controllers\EnviosRepositorioController;
use App\Http\Controllers\PickUPController;
use App\Domicilios;
use App\FranquiciaPedidos;
use App\Mail\ErrorMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Route;
use App\Http\Controllers\Redirect;
use Illuminate\Support\Facades\Validator;
use DateTime;
use Session;
use stdClass;
use App\Mail\PagoRecibidoMail;
use GuzzleHttp\Client;
use App\User;

class FranquiciaController extends Controller
{
	const SPSDECIDIR_APROBADA = 'approved';
	const SPSDECIDIR_RECHAZADA = 'rejected';
	const SPSDECIDIR_REVISION = 'review';
	
	private $sandbox;
	private $public_key;
	private $private_key;
	private $clienteId;
	private $ambiente;

    public function __construct(){

        $this->middleware('auth');
		$this->sandbox = ParametroController::getParametro('WEB_SPSDECIDIR_URL_SANDBOX');
		$this->public_key = ParametroController::getParametro('WEB_SPSDECIDIR_PUBLIC_KEY');
		$this->private_key = ParametroController::getParametro('WEB_SPSDECIDIR_PRIVATE_KEY');
		$this->clienteId = ParametroController::getParametro('WEB_SPS_DECIDIR_NRO_COMERCIO');
		$this->ambiente = ParametroController::getParametro('WEB_SPSDECIDIR_AMBIENTE');

    }
	public function toggleModo()
	{
		$modoActual = session('modo_paqueteria', 0);
		$nuevoModo = $modoActual == 1 ? 0 : 1;

		session(['modo_paqueteria' => $nuevoModo]);
		return response()->json([
			'success' => true,
        	// 'redirect_to' => $nuevoModo === 1 ? url('/message-home') : url('/franquicias'),
		]);
	}
    public function cargaFranquicias(Request $request){
        $objCom = new comunesController();
		$res_usr = $objCom->devolverPadreWS();
 		$NRO_CLIENTE = $res_usr->extradata->nroCliente;
		$RAZON_SOCIAL = $res_usr->extradata->razonSocial;
        $userController = new \App\Http\Controllers\UserController();	
        $id_user = Auth::id();
		$orig_user = User::find( $id_user );
        // dd($orig_user->Franquicia);

        if (!$request->has('activeTab')) {
            $tabActivo = 'carta-tab';
        } else {
            $tabActivo = $request->input('activeTab');
        }        //    dd($tabActivo);
        if($tabActivo == null){
            $selectActivo = 'carta-tab';
        }
        
        if (!$request->has('activeSelect')) {
            $selectActivo = '#clasica';
        } else {
            $selectActivo = $request->input('activeSelect');
        }  
        if($selectActivo == null){
            $selectActivo = '#clasica';
        }
		if($userController->loginCheck() == false){
			return redirect('/logout');
		}
		// $qsql = "exec dbo.[WEB_FRANQUICIAS_RECUPERAR_SERVICIOS] ";
        // $results = DB::select($qsql);
		// dd($results);
		// dd($orig_user->Franquicia);
        $results = DB::select('exec dbo.[WEB_FRANQUICIAS_RECUPERAR_SERVICIOS] ?, ?', [$id_user, $orig_user->Franquicia]);
        // dd($results);
        // dd(Auth::id());
		
        $chatbot = ParametroController::getParametro('CHATBOT_VISIBLE');
        // $qsql = "exec dbo.WEB_Franquicias";
        // $results = DB::select($qsql);
        //         dd($results);
		$postal=null;
		$resultPostal = array_filter($results, function($item) {
			return $item->Desc_Servicio === "Postal";
		});
		$resultEncomienda = array_filter($results, function($item) {
			return $item->Desc_Servicio === "Encomienda";
		});
		$resultTelegrafico = array_filter($results, function($item) {
			return $item->Desc_Servicio === "Telegrafico";
		});
			if(!empty($resultPostal)){
				foreach ($resultPostal as $item) {
					preg_match('/^(.*?)(\shasta|$)/', $item->Producto, $matches);
					$key = isset($matches[1]) ? trim($matches[1]) : $item->Producto;
					$keyWSpaces = str_replace(' ', '', $key);
	
					if (!isset($groupedPostal[$keyWSpaces])) {
						$groupedPostal[$keyWSpaces] = [
							'id' => $key,
							'items' => []
						];
					}
					$groupedPostal[$keyWSpaces]['items'][] = $item;			
				}
			}else{
				$groupedPostal=[];
			}
			if(!empty($resultEncomienda)){
				foreach ($resultEncomienda as $item) {
					preg_match('/^([^\s]+\s+[^\s]+)/u', $item->Producto, $matches);
					$key = isset($matches[1]) ? trim($matches[1]) : $item->Producto;
					$keyWSpaces = str_replace(' ', '', $key);
				
					// Inicializar el grupo si no existe
					if (!isset($groupedEncomienda[$keyWSpaces])) {
						$groupedEncomienda[$keyWSpaces] = [
							'id' => $key,
							'items' => []
						];
					}
				
					// Obtener la parte que sigue hasta "hasta" o final de cadena
					preg_match('/^(.*?)(\shasta|$)/', $item->Producto, $matchesAfterHasta);
					$subKey = isset($matchesAfterHasta[1]) ? trim($matchesAfterHasta[1]) : $item->Producto;
					$subKeyWSpaces = str_replace(' ', '', $subKey);

					
					// Inicializar el subgrupo si no existe
					if (!isset($groupedEncomienda[$keyWSpaces]['items'][$subKeyWSpaces])) {
						$groupedEncomienda[$keyWSpaces]['items'][$subKeyWSpaces] = [
							'id' => $subKey,
							'items' => []
						];
					}
				
					// Añadir el item al subgrupo
					$groupedEncomienda[$keyWSpaces]['items'][$subKeyWSpaces]['items'][] = $item;
				
				}
			}else{
				$groupedEncomienda=[];
			}
			if(!empty($resultTelegrafico)){
				foreach ($resultTelegrafico as $item) {
					preg_match('/^(.*?)(\shasta|$)/', $item->Producto, $matches);
					$key = isset($matches[1]) ? trim($matches[1]) : $item->Producto;
					$keyWSpaces = str_replace(' ', '', $key);
	
					if (!isset($groupedTelegrafico[$keyWSpaces])) {
						$groupedTelegrafico[$keyWSpaces] = [
							'id' => $key,
							'items' => []
						];
					}
					$groupedTelegrafico[$keyWSpaces]['items'][] = $item;			
				}
			}else{
				$groupedTelegrafico=[];
			}
// dd($groupedPostal);
        return view('franquicias', [
            // 'chatbot' => $chatbot,
            // 'envios_usuario' => $envios_usuario,
            'tabActivo' => $tabActivo,
            'selectActivo' => $selectActivo,
            'request' => $request,
            'NRO_CLIENTE' => $NRO_CLIENTE,
            'RAZON_SOCIAL' => $RAZON_SOCIAL,
            'postal' => $groupedPostal,
            'encomienda' => $groupedEncomienda,
            'telegrafico' => $groupedTelegrafico,
            'user' => $id_user,
            'franquicias' => $results
        ]);						
    }
    public function altaFranquicias(Request $request){
        $objCom = new comunesController();
		$res_usr = $objCom->devolverPadreWS();
 		$NRO_CLIENTE = $res_usr->extradata->nroCliente;
		$RAZON_SOCIAL = $res_usr->extradata->razonSocial;

        $chatbot = ParametroController::getParametro('CHATBOT_VISIBLE');
        $id_user = Auth::id();
		$orig_user = User::find( $id_user );
        // $id_franquicias = $request->input('id_franquicia');
        // $cantidad = $request->input('cantidad');
        // $qsql = "exec dbo.[WEB_FRANQUICIAS_GENERAR_ENVIOS] ";
        // dd($request->all());
        $tabActivo = $request->input('activeTab');
    //    dd($tabActivo);
    if($tabActivo == null){
        $tabActivo = 'carta-tab';
    }
    $selectActivo = $request->input('activeSelect');
    //    dd($tabActivo);
    if($selectActivo == null){
        $selectActivo = '#clasica';
    }
        foreach ($request->all() as $key => $value) {
            $franquicia = false;
            if (strpos($key, 'franquicia_') !== false) {
                $franquicia = $value;
            }

            if($franquicia){
                // dd($key,$franquicia );

                $id_franquicias = explode("_", $key);
                $id_franquicias = end($id_franquicias);

                $cantidad = $franquicia;
                // dd($id_franquicias);
                $results = DB::select('EXEC dbo.[WEB_FRANQUICIAS_GENERAR_ENVIOS] ?, ?, ?', [$id_user, $id_franquicias, $cantidad]);
				// dd($results);
            }
        }
		// $qsql = "exec dbo.[WEB_FRANQUICIAS_RECUPERAR_SERVICIOS] ";
        // $resultsFranquicias = DB::select($qsql);
		$resultsFranquicias = DB::select('exec dbo.[WEB_FRANQUICIAS_RECUPERAR_SERVICIOS] ?, ?', [$id_user, $orig_user->Franquicia]);
 
		$resultPostal = array_filter($resultsFranquicias, function($item) {
			return $item->Desc_Servicio === "Postal";
		});
		$resultEncomienda = array_filter($resultsFranquicias, function($item) {
			return $item->Desc_Servicio === "Encomienda";
		});
		$resultTelegrafico = array_filter($resultsFranquicias, function($item) {
			return $item->Desc_Servicio === "Telegrafico";
		});
			if(!empty($resultPostal)){
				foreach ($resultPostal as $item) {
					preg_match('/^(.*?)(\shasta|$)/', $item->Producto, $matches);
					$key = isset($matches[1]) ? trim($matches[1]) : $item->Producto;
					$keyWSpaces = str_replace(' ', '', $key);
	
					if (!isset($groupedPostal[$keyWSpaces])) {
						$groupedPostal[$keyWSpaces] = [
							'id' => $key,
							'items' => []
						];
					}
					$groupedPostal[$keyWSpaces]['items'][] = $item;			
				}
			}else{
				$groupedPostal=[];
			}
			if(!empty($resultEncomienda)){
				foreach ($resultEncomienda as $item) {
					preg_match('/^([^\s]+\s+[^\s]+)/u', $item->Producto, $matches);
					$key = isset($matches[1]) ? trim($matches[1]) : $item->Producto;
					$keyWSpaces = str_replace(' ', '', $key);
				
					// Inicializar el grupo si no existe
					if (!isset($groupedEncomienda[$keyWSpaces])) {
						$groupedEncomienda[$keyWSpaces] = [
							'id' => $key,
							'items' => []
						];
					}
				
					// Obtener la parte que sigue hasta "hasta" o final de cadena
					preg_match('/^(.*?)(\shasta|$)/', $item->Producto, $matchesAfterHasta);
					$subKey = isset($matchesAfterHasta[1]) ? trim($matchesAfterHasta[1]) : $item->Producto;
					$subKeyWSpaces = str_replace(' ', '', $subKey);

					
					// Inicializar el subgrupo si no existe
					if (!isset($groupedEncomienda[$keyWSpaces]['items'][$subKeyWSpaces])) {
						$groupedEncomienda[$keyWSpaces]['items'][$subKeyWSpaces] = [
							'id' => $subKey,
							'items' => []
						];
					}
				
					// Añadir el item al subgrupo
					$groupedEncomienda[$keyWSpaces]['items'][$subKeyWSpaces]['items'][] = $item;
				
				}
			}else{
				$groupedEncomienda=[];
			}
			if(!empty($resultTelegrafico)){
				foreach ($resultTelegrafico as $item) {
					preg_match('/^(.*?)(\shasta|$)/', $item->Producto, $matches);
					$key = isset($matches[1]) ? trim($matches[1]) : $item->Producto;
					$keyWSpaces = str_replace(' ', '', $key);
	
					if (!isset($groupedTelegrafico[$keyWSpaces])) {
						$groupedTelegrafico[$keyWSpaces] = [
							'id' => $key,
							'items' => []
						];
					}
					$groupedTelegrafico[$keyWSpaces]['items'][] = $item;			
				}
			}else{
				$groupedTelegrafico=[];
			}

        $envios_usuario = DB::select('EXEC dbo.[WEB_FRANQUICIAS_RECUPERAR_ENVIOS] ?', [$id_user]);

        // $qsql = "exec dbo.[WEB_FRANQUICIAS_RECUPERAR_SERVICIOS] ";
        // $results = DB::select($qsql);
        return view('franquicias', [
            // 'chatbot' => $chatbot,
            'envios_usuario' => $envios_usuario,
            'tabActivo' => $tabActivo,
            'selectActivo' => $selectActivo,
            'request' => $request,
            'NRO_CLIENTE' => $NRO_CLIENTE,
            'RAZON_SOCIAL' => $RAZON_SOCIAL,
            'postal' => $groupedPostal,
            'encomienda' => $groupedEncomienda,
            'telegrafico' => $groupedTelegrafico,
            'user' => $id_user,
            'franquicias' => $resultsFranquicias
        ]);	
    }

    public function franquiciasPendientes(Request $request){
		$this->recuperoFranquicias($request);
		$qsql = DB::select("exec dbo.[WEB_FRANQUICIAS_PAGOS_CANCELADOS]" . Auth::user()->id);

        $objCom = new comunesController();
		$res_usr = $objCom->devolverPadreWS();
 		$NRO_CLIENTE = $res_usr->extradata->nroCliente;
		$RAZON_SOCIAL = $res_usr->extradata->razonSocial;
        
        $chatbot = ParametroController::getParametro('CHATBOT_VISIBLE');
 
        $qsql = "exec dbo.[WEB_FRANQUICIAS_RECUPERAR_ENVIOS] " . Auth::user()->id;
        $pendientes = DB::select('exec dbo.[WEB_FRANQUICIAS_RECUPERAR_ENVIOS] ?, ?, ?, ?, ?', [ Auth::user()->id,null, null, null, null]);

        // $pendientes = DB::select($qsql);
       
        $franquicias = "exec dbo.[WEB_FRANQUICIAS_RECUPERAR_SERVICIOS] ";
        $franquicias = DB::select($franquicias);
        $franquiciasDesc = collect($franquicias);

         $franquiciasDesc = $franquiciasDesc->groupBy('Desc_Servicio');
        
        // foreach ($franquiciasDesc as $key => $coleccion) {
        //      if ($key === "SERVICIOS POSTALES NACIONALES") {
        //          $coleccion->push("test1");
        //     }
        // }
           
        // dd($franquiciasDesc);

            return view('franquicias.pendientes', [
            // 'chatbot' => $chatbot,
            'NRO_CLIENTE' => $NRO_CLIENTE,
            'RAZON_SOCIAL' => $RAZON_SOCIAL,
            'franquicias' => $franquicias,
            'franquiciasDesc' => $franquiciasDesc,
            'franquicias_pendientes' => $pendientes
        ]);	
    }
    public function franquiciasPendientesFiltro(Request $request){
         
        $chatbot = ParametroController::getParametro('CHATBOT_VISIBLE');
        $detalle = $request->detalle;
        $servicio = $request->servicio;        
		// dd($servicio);

        $fechaDesde = $this->formatearFecha($request->fechaDesde);
        $fechaHasta = $this->formatearFecha($request->fechaHasta);
		// dd($fechaDesde, $request->fechaDesde);
        $qsql = "exec dbo.[WEB_FRANQUICIAS_RECUPERAR_ENVIOS] " . Auth::user()->id;
        $pendientes = DB::select('exec dbo.[WEB_FRANQUICIAS_RECUPERAR_ENVIOS] ?, ?, ?, ?, ?', [ Auth::user()->id,$fechaDesde, $fechaHasta, $servicio, $detalle]);
 
   
        // dd($pendientes);

        $html = $this->makeTableFranquiciasPendientes($pendientes);
        return response()->json([
           'success' => true,
           'html' => $html,
           // 'error' => $error
       ]);
    }

    public function makeTableFranquiciasPendientes($pendientes){
        return view('franquicias.franquicias_pendientes_tabla', [
             'franquicias_pendientes' => $pendientes,
            //  'pagina' => $pagina
         ])->render();;	
    }
    public function franquiciasPendienteFiltroSelect($servicio){
        $franquicias = "exec dbo.[WEB_FRANQUICIAS_RECUPERAR_SERVICIOS] ";
        $franquicias = DB::select($franquicias);
		if(!($servicio == "null")){
			$resultadoFiltrado = array_filter($franquicias, function ($elemento) use ($servicio) {
				return $elemento->Desc_Servicio === $servicio;
			});
		}else{
			$resultadoFiltrado = $franquicias;
		}
		// dd($resultadoFiltrado);
        return response()->json([
            'datos' => $resultadoFiltrado,
         ]);
    }
    public function checkoutFranquicias (Request $request){
        $userController = new \App\Http\Controllers\UserController();	
        $id_user = Auth::id();

		if($userController->loginCheck() == false){
			return redirect('/logout');
		}
        if(Auth::id()){
            //find estado pedido = cart
			$estadoInicial = EstadosPedidosController::getEstadoPedidoId( 'cart' );
			//find estado pedido = checkout
			$estadoPedido = EstadosPedidosController::getEstadoPedidoId( 'checkout' );

			//Estado Envio cargado
			$estadoEnvio = EstadosEnviosController::getEstadoEnvioId( 'loaded' );
			//Estado Envio en proceso de pago
			$estadoEnvioPago = EstadosEnviosController::getEstadoEnvioId( 'payment' );

			$texto_posicion = false;
			$objCom = new comunesController();
			/**** Analizo si cotiza o no ****/
			$materialesSapSeleccionados = explode(',', $request->id_franquicias);
			$noCotizan = $this->VerificarSiNoCotizan($materialesSapSeleccionados);
			
            /****OBTENGO LOS ENVIOS A GESTIONAR****/
            $envios = DB::select('EXEC dbo.[WEB_FRANQUICIAS_RECUPERAR_xMatSap] ?, ?', [$id_user, $request->id_franquicias]);
            $enviosId = $this->DevolverIds($envios); 
            $nuevo_envios_seleccionados = explode(',',$enviosId);
			if ($enviosId != null){
				$nuevo_envios_seleccionados = explode(',',$enviosId);
				Session::forget('enviosId'); 
				Session::put('enviosId', $enviosId);
			} else {
				$nuevo_envios_seleccionados = explode(",", Session::get('enviosId'));
				$enviosId = Session::get('enviosId');
			}
			// dd($enviosId);
            $cantidad = count($envios);
            // dd($cantidad);
            /****CREACION PEDIDO****/
            $idPedido =  (DB::select('EXEC dbo.[WEB_FRANQUICIAS_GENERAR_PEDIDO] ?, ?', [$id_user, $enviosId]))[0]->id_pedido;

            /****LISTADO A VISUALIZAR****/
            $enviosListado = DB::select('EXEC dbo.[WEB_FRANQUICIAS_RECUPERAR_ENVIOS_COTIZAR_xMatSap] ?, ?', [$id_user, $request->id_franquicias]);

			if ($enviosListado != null){
 				Session::forget('enviosListado'); 
				Session::put('enviosListado', $enviosListado);
			} else {
				$enviosListado = Session::get('enviosListado');
			}
			/**** si no cotiza, armo un result array falso, sino llamo a sap ****/
			if(count($noCotizan) == count($materialesSapSeleccionados)){
				// dd('no cotiza ningun elemento'); 
				$texto_posicion = false;
				$tiene_descuento = false;

				$materialSapAnterior = $enviosListado[0]->codigo_de_material_SAP;
				$posicion = 10;
				for ($i=0; $i< COUNT($enviosListado);$i++){
					//me fijo si cambia el numero de material sap para cambiar el numero de posicion
					if($materialSapAnterior != $enviosListado[$i]->codigo_de_material_SAP){
						$posicion = $posicion + 10;
						$materialSapAnterior = $enviosListado[$i]->codigo_de_material_SAP;
					}

					$enviosListado[$i]->precioUnitario = 0;
					$enviosListado[$i]->precioTotal = 0;
					$enviosListado[$i]->importeTotalPosicion = 0;
					$enviosListado[$i]->nroPosicion = $posicion;
					$enviosListado[$i]->importeDescPosicion = null;
					
					/****ASIGNAR NUMERO OFERTA AL PEDIDO Y A LOS ENVIOS, ACTUALIZAR DATOS DESDE SP****/
					for($j=0; $j < count($envios) ; $j++){
						if($envios[$j]->codigo_de_material_SAP == $enviosListado[$i]->codigo_de_material_SAP){
							// $posicion = $posicion + 10;
							$result = DB::select('EXEC dbo.[WEB_FRANQUICIAS_ACTUALIZAR_ENVIOS] ?, ?, ?, ?, ?', [$envios[$j]->id, $enviosListado[$i]->precioUnitario, $enviosListado[$i]->precioTotal, $enviosListado[$i]->importeTotalPosicion, $enviosListado[$i]->nroPosicion]);
						}
					}
				}

				$envios = DB::select('EXEC dbo.[WEB_FRANQUICIAS_RECUPERAR_xMatSap] ?, ?', [$id_user, $request->id_franquicias]);
	
				/****Guardo Oferta y Importe por Pedido****/
				$monto =  0;
				$monto = (float)trim($monto);
				$numero_oferta = null;
				//falta cambiar estado a 2 ->checkout
				$result = DB::select('EXEC dbo.[WEB_FRANQUICIAS_ACTUALIZAR_PEDIDO] ?, ?, ?', [$idPedido, $numero_oferta, $monto]);

				$mercadopago_habilitado = false; 																// add line kb-61
				/****CUENTA CORRIENTE****/
				$usuario = $objCom->devolverPadreWS();
				$nroCliente = $usuario->cliente;
				$cuentacorriente_habilitado =  false;
		$orig_user = User::find( $id_user );
		if($orig_user->Franquicia === 0) 
		$cuentacorriente_habilitado = true;

				$cuentacorriente_bloqueada = false;
				$saldo_habilitado = false;
				$flag_mensaje = "";
				$imp_descubierto = 0.00;

				$mostrar_mensaje_cc = false;
				$mensaje_cc = "";
				$saldoActual = 0.00;
				$importeTotal = 0.00;

				return view('franquicias.checkout', [
					'medios' => MediosDePago::where([
						['proveedor', '=', 'SPS Decidir'],
						['activa', '=', '1']
					])->get(),
					 'saldo' => $saldoActual,
					 'envios' => $enviosListado,
					 'enviosDesglosados' => $envios,
					 'mercadopago_habilitado' => $mercadopago_habilitado, // add line kb-61
					 'tiene_descuento' => $tiene_descuento,
					 'cotizacion' => null,
					 'texto_posicion' => $texto_posicion,
					 'nroCliente' => $nroCliente,
					 'imp_descubierto' => $imp_descubierto,
					 'cuentacorriente_habilitado' => $cuentacorriente_habilitado,
					 'cuentacorriente_bloqueada' => $cuentacorriente_bloqueada,
					 'cantidad' => $cantidad,
					 'saldo_habilitado' => $saldo_habilitado,
					 'mostrar_mensaje_cc' => $mostrar_mensaje_cc,
					 'mensaje_cc' => $mensaje_cc,
					 'flag_mensaje' => $flag_mensaje,
					 'nuevo_envios_seleccionados' => $nuevo_envios_seleccionados,
					 'id_pedido' => $idPedido,
					 'cotiza' => false,
					 'materialesSAP' => $request->id_franquicias
				]);

			}else{
				/****LLAMO A SAP PARA COTIZAR LA LISTA DE ENVIOS****/
				$enviosListadoNoCotiza = [];
				foreach($enviosListado as  $key => $envioListado){
					foreach($noCotizan as $matSap){
						if($matSap == $envioListado->codigo_de_material_SAP){
							$enviosListadoNoCotiza[] = $envioListado;
							unset($enviosListado[$key]);
							break;
						}
					}
				}
				$enviosListado = array_values($enviosListado);

				$resultArray = $this->CotizarEnviosWS($enviosListado, $idPedido);


				// dd($enviosListado, $enviosListadoNoCotiza);
				//dd($resultArray->entity->importeTotal);
				if (isset($resultArray->cod) && $resultArray->cod == 0 && isset($resultArray->entity->importeTotal) && $resultArray->entity->importeTotal != "0") {
					foreach ( $resultArray->entity->listaDeEnviosAPreimponer as $envioAPreimponer) {
						if($envioAPreimponer->texto != null){
							$texto_posicion = true;
						}
					}
					/****LE ASIGNO A LA VISUALIZACION LOS PRECIOS UNITARIOS****/
					$tiene_descuento = false;
					for ($i=0; $i< COUNT($resultArray->entity->listaDeEnviosAPreimponer);$i++){
						$enviosListado[$i]->precioUnitario = $resultArray->entity->listaDeEnviosAPreimponer[$i]->precioUnitario;
						$enviosListado[$i]->precioTotal = $resultArray->entity->listaDeEnviosAPreimponer[$i]->precioTotal;
						$enviosListado[$i]->importeTotalPosicion = $resultArray->entity->listaDeEnviosAPreimponer[$i]->importeTotalPosicion;
						$enviosListado[$i]->nroPosicion = $resultArray->entity->listaDeEnviosAPreimponer[$i]->nroPosicion;
						$enviosListado[$i]->importeDescPosicion = $resultArray->entity->listaDeEnviosAPreimponer[$i]->importeDescPosicion;
						
						if($resultArray->entity->listaDeEnviosAPreimponer[$i]->importeDescPosicion != null){
							$tiene_descuento = true;
						}
						
						/****ASIGNAR NUMERO OFERTA AL PEDIDO Y A LOS ENVIOS, ACTUALIZAR DATOS DESDE SP****/
						for($j=0; $j < count($envios) ; $j++){
							if($envios[$j]->codigo_de_material_SAP == $enviosListado[$i]->codigo_de_material_SAP){
								// $posicion = $posicion + 10;
								$result = DB::select('EXEC dbo.[WEB_FRANQUICIAS_ACTUALIZAR_ENVIOS] ?, ?, ?, ?, ?', [$envios[$j]->id, $resultArray->entity->listaDeEnviosAPreimponer[$i]->precioUnitario, $resultArray->entity->listaDeEnviosAPreimponer[$i]->precioTotal, $resultArray->entity->listaDeEnviosAPreimponer[$i]->importeTotalPosicion, $resultArray->entity->listaDeEnviosAPreimponer[$i]->nroPosicion]);
								//Envios::where('id_estado', $estadoEnvio)->where( 'id_user', Auth::user()->id )->whereIn('id', $envios_seleccionados)->whereIn('id_pedido', $idPedidos)->update(['id_estado'=> $estadoEnvioPago]);
	
							}
						}
					}
					for ($i=0; $i< COUNT($enviosListadoNoCotiza);$i++){
						$enviosListadoNoCotiza[$i]->precioUnitario = 0;
						$enviosListadoNoCotiza[$i]->precioTotal = 0;
						$enviosListadoNoCotiza[$i]->importeTotalPosicion = 0;
						$enviosListadoNoCotiza[$i]->nroPosicion = 0;
						$enviosListadoNoCotiza[$i]->importeDescPosicion = null;
						
						/****ASIGNAR NUMERO OFERTA AL PEDIDO Y A LOS ENVIOS, ACTUALIZAR DATOS DESDE SP****/
						for($j=0; $j < count($envios) ; $j++){
							if($envios[$j]->codigo_de_material_SAP == $enviosListadoNoCotiza[$i]->codigo_de_material_SAP){
								// $posicion = $posicion + 10;
								$result = DB::select('EXEC dbo.[WEB_FRANQUICIAS_ACTUALIZAR_ENVIOS] ?, ?, ?, ?, ?', [$envios[$j]->id, $enviosListadoNoCotiza[$i]->precioUnitario, $enviosListadoNoCotiza[$i]->precioTotal, $enviosListadoNoCotiza[$i]->importeTotalPosicion, $enviosListadoNoCotiza[$i]->nroPosicion]);
							}
						}
						$enviosListado[]= $enviosListadoNoCotiza[$i];
					}

					$envios = DB::select('EXEC dbo.[WEB_FRANQUICIAS_RECUPERAR_xMatSap] ?, ?', [$id_user, $request->id_franquicias]);
	
					/****Guardo Oferta y Importe por Pedido****/
					$monto =  $resultArray->entity->importeTotal;
					$monto = str_replace('$',"", $monto);
					$monto = str_replace('.',"", $monto);
					$monto = str_replace(',',".",$monto);
					$monto = (float)trim($monto);
					$numero_oferta = $resultArray->entity->nroOferta;
					//falta cambiar estado a 2 ->checkout
					$result = DB::select('EXEC dbo.[WEB_FRANQUICIAS_ACTUALIZAR_PEDIDO] ?, ?, ?', [$idPedido, $numero_oferta, $monto]);
		
					/****MEDIOS DE PAGO MP****/
					$saldoController = new SaldoController();
					$saldoActual = $saldoController->getSaldoValor( $request );//llama WS consultarSaldo
		
					$mercadopago_habilitado_id = ParametroController::getParametro('WEB_MERCADOPAGO_HABILITADO'); 	// add line kb-61
					$mercadopago_habilitado = false; 																// add line kb-61
					if ( Auth::id() == $mercadopago_habilitado_id || $mercadopago_habilitado_id == "0" ) {
						$mercadopago_habilitado = true;
					}
					/****CUENTA CORRIENTE****/
					$usuario = $objCom->devolverPadreWS();
					$nroCliente = $usuario->cliente;
	
					$CuentaCorrienteController = new CuentaCorrienteController();
					$cuentaCorriente =  $CuentaCorrienteController->consultarSaldo($nroCliente);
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
	
					$importeTotal_bkp = $resultArray->entity->importeTotal;
	
					$importeTotal = $importeTotal_bkp;
					$importeTotal = str_replace("$", "", $importeTotal);
					$importeTotal = str_replace(".", "", $importeTotal);
					$importeTotal = str_replace(",", ".", $importeTotal);
					$importeTotal = (float)$importeTotal;
	
					// if ($cuentacorriente_habilitado) {
					// 	if ( $saldoActual + $imp_descubierto < $importeTotal ){
					// 		$cuentacorriente_habilitado = false;
					// 		$saldo_habilitado = false;
					// 		$mostrar_mensaje_cc = true;
					// 		$mensaje_cc = "El precio de este pedido supera tu límite de crédito y/o tu saldo disponible. ¡No te preocupes! Podés abonarlo utilizando los medios de pago alternativos.";
					// 	}
					// }
					return view('franquicias.checkout', [
						'medios' => MediosDePago::where([
							['proveedor', '=', 'SPS Decidir'],
							['activa', '=', '1']
						])->get(),
						 'saldo' => $saldoActual,
						 'envios' => $enviosListado,
						 'enviosDesglosados' => $envios,
						 'mercadopago_habilitado' => $mercadopago_habilitado, // add line kb-61
						 'tiene_descuento' => $tiene_descuento,
						 'cotizacion' => $resultArray,
						 'texto_posicion' => $texto_posicion,
						 'nroCliente' => $nroCliente,
						 'imp_descubierto' => $imp_descubierto,
						 'cuentacorriente_habilitado' => $cuentacorriente_habilitado,
						 'cuentacorriente_bloqueada' => $cuentacorriente_bloqueada,
						 'cantidad' => $cantidad,
						 'saldo_habilitado' => $saldo_habilitado,
						 'mostrar_mensaje_cc' => $mostrar_mensaje_cc,
						 'mensaje_cc' => $mensaje_cc,
						 'flag_mensaje' => $flag_mensaje,
						 'nuevo_envios_seleccionados' => $nuevo_envios_seleccionados,
						 'id_pedido' => $idPedido,
					 	 'cotiza' => true,
						 'materialesSAP' => $request->id_franquicias
					]);
				}else{
					CustomLogger::logError(200, "Error en la cotizacion - " . json_encode($resultArray));
					return redirect('/franquicias/pendientes')->with('warning', 'Ocurrió un problema y no pudimos realizar la cotización de tu pedido, por favor te pedimos que intentes en unos minutos, si aún no pudiste operar, por favor comunícate con nuestro centro de ayuda.');
				}
			}


        }else{
			return redirect('/logout');
        }

    }
    /**
     * Recibo los envios y se los mando a sap para que los cotice
     * Return Respuesta SAP en formato array
     * **/
    public function CotizarEnviosWS($enviosListado, $idPedido)
    {
        $objCom = new comunesController();
        $usuarioPadre = $objCom->devolverPadre();
        $idCliente = $usuarioPadre->extradata->nroCliente;

            $datos = array();
            $datos = array("nroOrdenPedido" => $idPedido,
                           "nroCliente" => $idCliente); //987654

            foreach ($enviosListado as $envio){

                $datos["listaDeEnviosAPreimponer"][] = array(
                    "materialSAP" => $envio->codigo_de_material_SAP,// '141213006',
                    "cantidad" => $envio->Cantidad,
                    "marcaFranqueo" => "",

                    "cupon" => "",
                    "materialPickup" => null,
                    "fechaPickup" =>  null,
                );
            }
            // dd($datos);

            $ws = new WSController();

            // Obtengo URL
            $url = WSController::getWS('realizarCotizacion');

            $result = $ws->clientMetodPost($url, $datos);

            $resultArray = json_decode($result);
            // dd($resultArray);
            return ($resultArray);

    }	
    /**
	* @autor SPantaleo
	* @description : Generacion de Token de Pago Decidir
	*/
	public function paymentFormularioPagoDecidir(Request $request){
		// dd($request->all());
		
		$id_user  = Auth::user()->id;
			
		if(Auth::user()->id){	
						
			//Se cancela review y se unifica
			$estadoInicial = EstadosPedidosController::getEstadoPedidoId( 'checkout' );
			
			$estadoAbandonado = EstadosPedidosController::getEstadoPedidoId( 'abandoned' );
			
			if($request->tipo == 2){
				//carga de saldo
				$estadoPago = EstadosPedidosController::getEstadoPedidoId( 'payment_saldo' );		
			}else{
				$estadoPago = EstadosPedidosController::getEstadoPedidoId( 'payment_decidir' );
			}										
					
			//Estado Envio en proceso de pago						
			$estadoEnvioPago = EstadosEnviosController::getEstadoEnvioId( 'payment' );				
	
			//dd($estadoInicial, $estadoAbandonado, $request->tipo, $estadoPago, $estadoEnvioPago);				
			//Valida si el usuario esta logueado
			$userController = new \App\Http\Controllers\UserController();	
			if($userController->loginCheck() == false){
				return redirect('/logout');
			}
			
			//Pedido
			$pedidosInicial = $request->id_pedido;

			
			/**** UPDATE PEDIDOS -> PASAR DE ESTADO INICIAL A ESTADO PAGO, ASIGNAR EL TIPO DE PAGO Y GENERAR HISTORIAL ****/
			
			$id_envios = $request->id_envios;
			// DD($id_envios);
			if(isset($id_envios)){	   
				$result = DB::select('EXEC dbo.[WEB_FRANQUICIAS_ACTUALIZAR_PEDIDO_TIPO_PAGO] ?, ?, ?, ?', [$pedidosInicial, $estadoPago, $request->tipo, Auth::user()->id]);
				//cambio a estados 12/3 - 5 (en proceso de pago, esto antes lo hacia a penas entraba al checkout)
				if (strpos($request->id_envios, ',') !== false) {
					// Dividir la cadena en un array usando ',' como delimitador
					// $enviosid = explode(',', $request->id_envios);
					$enviosid = explode(';', $request->id_envios);

				} else {
					// Si no hay comas, usar ';' como delimitador
					$enviosid = explode(';', $request->id_envios);
				}
				foreach($enviosid as $id){
					//tambien puedo hacer un uppdate para todos los envios del pedido
					$result =DB::select('EXEC dbo.[WEB_FRANQUICIAS_ACTUALIZAR_ENVIOS_ESTADO] ?, ?', [$id, $estadoEnvioPago]);

				}
			}
			
			$result = DB::select('EXEC dbo.[WEB_FRANQUICIAS_ACTUALIZAR_PEDIDO_TIPO_PAGO] ?, ?, ?, ?', [$pedidosInicial, $estadoPago, 1, Auth::user()->id]);
			// Pedidos::where( 'id_user', Auth::user()->id)->where( 'id_estado_pedido', $estadoInicial )->update([ 'id_tipo_pago'=> 1 ]);
			
			$metodo = 'pedido';
			
			if(!isset($pedidosInicial) || ($request->tipo == NULL ) ){
                return redirect('/franquicias/pendientes');
				
			}
			 
			$tipo = TipoDePago::where('id', $request->tipo)->get(); 	
			$nombreTipoSaldo = TipoDePago::where('nombre', 'Saldo')->get(); 	
				
			$medioPago = null;
			if( $tipo !=  $nombreTipoSaldo){
				$medio = MediosDePago::where('id_medio', $request->medio)->get(); 
			}	

			if($nombreTipoSaldo[0]->id == $request->tipo && !isset($request->tipo_saldoModal) ) {
				// dd($request->all(), 'voy a saldo form');
				return redirect()->route('saldoformfranquicias', [
					'origen' => "franquicia",
					'id_pedido' => $pedidosInicial,
					'id_envios' => $id_envios,
					'_token' => $request->_token
				]);																
			}
			// dd($request->all(), 'F');
			
			if($request->datoextra){
				$datoExtra = $request->datoextra;
			}else{
				$datoExtra = $request->datoModal;
			}

			$objCom = new comunesController();

			//directamente hacer click
			
			return view('franquicias.formulario-pago', [
					   'public_key' =>  ParametroController::getParametro('WEB_SPSDECIDIR_PUBLIC_KEY'),
					   'medios' => MediosDePago::where([  ['proveedor', '=', 'SPS Decidir'], ['activa', '=', '1'] ])->get(),
					   'sandbox' =>  ParametroController::getParametro('WEB_SPSDECIDIR_URL_SANDBOX'),
					   'metodo' => $metodo,
					   'tipo_saldo' => $request->tipo_saldoModal,
					   'pantalla_origen' => $request->pantallaModal,
					   'id_ped' => $pedidosInicial, 
					   'modals' => $objCom->getModals(),
					    'extra' => $datoExtra 
					 ]);	
		}else{
			
			return redirect('/login');
		
		}		
	}	
    public function saldoForm(Request $request){
		// dd("saldoForm",$request->all()); 
		//Valida si el usuario esta logueado
		$userController = new \App\Http\Controllers\UserController();	
		if($userController->loginCheck() == false){
			return redirect('/logout');
		}
		
		$usu_id = Auth::id(); 
		
		if (isset($usu_id)){
			$estadoPedido = EstadosPedidosController::getEstadoPedidoId( 'review' ); 
			$estadoPedidoCheckout = EstadosPedidosController::getEstadoPedidoId( 'checkout' );
			$estadoPedidoSaldo = EstadosPedidosController::getEstadoPedidoId( 'payment_saldo' ); 
			$estadoPedidoSaldoRechazado = EstadosPedidosController::getEstadoPedidoId( 'rejected' ); 
				
			$objCom = new comunesController();	
			$pedido = DB::select('EXEC dbo.[WEB_FRANQUICIAS_RECUPERAR_PEDIDO_xID] ?', [$request->id_pedido])[0];
				// dd($pedido);
			if(isset($pedido)){	
				
				$envios = $request->id_envios; 	
				// DD($envios);
				$saldoController = new SaldoController();
				$saldo = $saldoController->getSaldoValor($request);
				$error = 0;
				// dd($saldo);
				$monto = str_replace( '.', ',', $pedido->monto);

				$saldo_format = str_replace( '.', '', $saldo);
				
				$monto = str_replace( '$','', $monto);
				
				$monto_format = str_replace( ',','.', $monto  );
				$saldo_format = str_replace( ',','.', $saldo_format  );
				
				
				if((float)$monto_format <= (float)$saldo_format){
					$mensaje = "Podés realizar el pago con el saldo actual.";
					// dd($mensaje);
					//Actualiza Pedido		
					//Guardo Historial	
					$result = DB::select('EXEC dbo.[WEB_FRANQUICIAS_ACTUALIZAR_PEDIDO_ESTADO] ?, ?, ?', [$pedido->id, $estadoPedidoSaldo, Auth::user()->id]);


					$req = new Request();
					
					$req->merge([
						'tipoPedido' => 'franquicia',
						'_token' => $request->_token,
					 	'_method' => 'formulariosaldo',
						'id_pedido' => $pedido->id,
						'id_envios' => $envios
					]);

					// $payment = new PedidosController();
					// dd($req->all());
					return $this->payment($req);
					

				} else {
					$mensaje = "No Puede realizar el pago con el saldo, es insuficiente.";

					$result = DB::select('EXEC dbo.[WEB_FRANQUICIAS_ACTUALIZAR_PEDIDO_ESTADO] ?, ?, ?', [$pedido->id, $estadoPedidoCheckout, Auth::user()->id]);

					// $actPedido = \App\Pedidos::find($pedidos[0]->id);
					// $actPedido->id_estado_pedido = $estadoPedidoCheckout;
					// $actPedido->save();
					
					// $envios = Envios::where( 'id_user', Auth::user()->id )->whereIn('id_pedido', [$pedidos[0]->id])->get(); 	
				
					// if(isset($envios)){
					// 	foreach($envios as $envio ){
					// 		$newPedido = new PedidosHistorial;	
					// 		$newPedido->id_pedido = $envio->id_pedido;	
					// 		$newPedido->id_user =  Auth::user()->id;		
					// 		$newPedido->id_estado_pedido = $estadoPedidoCheckout;	
					// 		$newPedido->save();
					// 	}
					// }

					return redirect('/franquicias/pendientes')->with('warning', $mensaje);
				}
			} else {
				$msg = "Hubo un problema al consultar el pedido.";
				$objCom->auditar($request,$usu_id, "created","FranquiciaController\\saldoForm",'{"user_id":"'.$usu_id.'","error":"ERROR Pedido sin contenido' . $msg . '"}');
				
				return redirect('/franquicias/pendientes')->with('warning', 'Se ha producido un error con el pedido, por favor vuelva a intentar en unos minutos.');
			}
		} else {
			return redirect('/login');
		}
	}
	public function noCotizaForm(Request $request){
		if(Auth::user()->id){
			$id_user = Auth::id();
			$materialesSAP = $request->materialesSAP;

			$estadoPedidoNoPaga = EstadosPedidosController::getEstadoPedidoId( 'no_payment' );
			$estadoEnvioPagado = EstadosEnviosController::getEstadoEnvioId( 'paid_out' );
			$estadoEnvio = EstadosEnviosController::getEstadoEnvioId( 'preimpo' );

			$estadoPedidoFacturado = EstadosPedidosController::getEstadoPedidoId( 'invoiced' );

			$pedido = DB::select('EXEC dbo.[WEB_FRANQUICIAS_RECUPERAR_PEDIDO_xID] ?', [$request->idPedido])[0];
			// dd($pedido);

			$result = DB::select('EXEC dbo.[WEB_FRANQUICIAS_ACTUALIZAR_PEDIDO_ESTADO] ?, ?, ?', [$pedido->id, $estadoPedidoNoPaga, Auth::user()->id]);

			if (strpos($request->id_envios, ',') !== false) {
				// Dividir la cadena en un array usando ',' como delimitador
				$id_envios = explode(',', $request->id_envios);
			} else {
				// Si no hay comas, usar ';' como delimitador
				$id_envios = explode(';', $request->id_envios);
			}
			// $id_envios = explode(';', $request->id_envios);
			$enviosAgrupados = DB::select('EXEC dbo.[WEB_FRANQUICIAS_RECUPERAR_ENVIOS_COTIZAR_xMatSap] ?, ?', [$id_user, $request->materialesSAP]);
			// dd($enviosAgrupados);
			foreach($id_envios as $id){
				//tambien puedo hacer un uppdate para todos los envios del pedido
				$result =DB::select('EXEC dbo.[WEB_FRANQUICIAS_ACTUALIZAR_ENVIOS_ESTADO] ?, ?', [$id, $estadoEnvioPagado]);
			}
			$result = DB::select('EXEC dbo.[WEB_FRANQUICIAS_ACTUALIZAR_PEDIDO_TIPO_PAGO] ?, ?, ?, ?', [$pedido->id, $estadoPedidoNoPaga, 5, Auth::user()->id]);
			$result = DB::select('EXEC dbo.[WEB_FRANQUICIAS_ACTUALIZAR_PEDIDO_MEDIO_DE_PAGO] ?, ?', [$pedido->id, 96]);
			$enviosDesglosados = DB::select('EXEC dbo.[WEB_FRANQUICIAS_RECUPERAR_ENVIOS_xPedido] ?', [$pedido->id]);
			// dd($pedido, $envios);
			// $matSapAnterior = $enviosAgrupados[0]['codigo_de_material_SAP'];
			$result = $this->PreimposicionEnviosNoCotizados($enviosAgrupados, $enviosDesglosados);
			$tns = $result->tns;
			// $enviosProcesadosError = [];
			$enviosProcesadosError = isset($result->enviosProcesadosError) ? $result->enviosProcesadosError : [];
			//  dd($result);
			// Actualizo estados de Pedidos a pendiente Facturacion	-
			$result = DB::select('EXEC dbo.[WEB_FRANQUICIAS_ACTUALIZAR_PEDIDO_ESTADO] ?, ?, ?', [$pedido->id, $estadoPedidoFacturado, Auth::user()->id]);
			// Pedidos::where( 'id_user', Auth::id() )->where('id', $id_pedido)->update(['id_estado_pedido' => $estadoPedidoFacturado ]);
			// dd('llegue');
			
			if(isset($enviosProcesadosError[0])){
				$impl = implode(' ', $enviosProcesadosError);
				$msg = 'Error al generar la preimposicion ' . $impl;
				$subj = " Error al generar la preimposicion ";

				//mando mails
				CustomLogger::logError(201, $msg);

				// \Mail::to( $email )->cc( $email_CC )->send(new ErrorMail($user, $msg, $subj));

				//no se pudo realizar la preimposicion
				$objCom = new comunesController();
				$objCom->auditar($request,$id_user, "created" , '"FranquiciaController\\noCotizaForm ",{" msg ":"'.$msg.'"}');
			}

			$cc = new comunesController(); // add kb-128
			$cc = $cc->obtenerEmail(); // add kb-128

			$msg1 = 'Para el seguimiento de los pedidos utilice los siguientes tracking number:';
			$msg2 = implode('<br/>',$tns);

			//mando mails
			\Mail::to($cc)->send(new PagoRecibidoMail(Auth::user(), $msg1 , $msg2 , $pedido->id,null )); // kb-128, replace Auth::user()->email por $cc // kb-191 - mensaje cuando remitente elije PUDO

			// $envios = Envios::whereIn('id_estado', [$estadoEnvioPreImpo, $estadoEnvioError])->where( 'id_pedido', $id_pedido )->where( 'id_user', Auth::user()->id  )->get();
			$envios = DB::select('EXEC dbo.[WEB_FRANQUICIAS_RECUPERAR_ENVIOS_xPedido] ?', [$pedido->id]);

			if(!isset($envios[0])){

					$msg = 'Error al generar la preimposicion';
					$subj = " Error al generar la preimposicion";

					//mando mails
					CustomLogger::logError(202, $msg);

					// \Mail::to( $email )->cc( $email_CC )->send(new ErrorMail($user, $msg, $subj));

					//no se pudo realizar la preimposicion
					$objCom = new comunesController();
					$objCom->auditar($request,$id_user, "payment","FranquiciaController\\noCotizaForm",'{"user_id":"'.$usu_id.'"," error": "" ,"msg":"'.$msg.'"}');
			}


			//dd("payment 2285", $request->all());

			// imprimir tabla - kb-156 - add exist_envio_pudo.
			//  dd($tns, $envios);

			return view('franquicias.payment', [
					'envios' => $envios,
					'noCotiza' => true
			]);
			

		}else{
			redirect('/sesion-expirada'); 
		}
	}
	public function PreimposicionEnviosNoCotizados($enviosAgrupados, $enviosDesglosados){
		$result = new stdClass();
		$comunesController 			= new comunesController();
		$usuarioPadre 				= $comunesController->devolverPadre();
		$idCliente 					= $usuarioPadre->extradata->nroCliente;	
		$id_user = Auth::id();
		$result->tns = [];

		foreach($enviosAgrupados as $envioPorMatSAP){
			$seHizoLaPreimpo = false;
			$i=0;
			foreach ($enviosDesglosados as $envioDesglosado) {
				//me fijo que entre al primer envio con ese material sap por unica vez
				if ($seHizoLaPreimpo == false && $envioDesglosado->codigo_de_material_SAP == $envioPorMatSAP->codigo_de_material_SAP) {
					$seHizoLaPreimpo = true;

					$imposiciones = DB::select('exec wcp_ecom.ecom.dbo.[PI_SP_PIEZAS_PREIMPOSICION_TEL_POSTAL] ?, ?, ?, ?, ?, ?, ?, ?',[	$idCliente, 
																																$envioDesglosado->tipo_producto,
																																$envioDesglosado->codigo_de_material_SAP,
																																$envioDesglosado->tipo_entrega,
																																$id_user,
																																null,
																																null,
																																$envioPorMatSAP->Cantidad]);
					// dd($imposiciones);
					// echo('entre a ver los tn <br>');
				}
				if($seHizoLaPreimpo){
					//asigno tn
					if( $imposiciones[$i]->Code == 'ERROR'){
						$flag_error = true;
						//Estado Envio cargado
						$estadoEnvio = EstadosEnviosController::getEstadoEnvioId( 'loaded' );
						// $estadoEnvio = EstadosEnviosController::getEstadoEnvioId( 'error' );
						$result->enviosProcesadosError[] =  'idEnvio: ' . $envioDesglosado->id . ' | ' . $imposiciones[$i]->Code . ' | ' . $imposiciones[$i]->Comment . ' - ';
					}else{
						$estadoEnvio = EstadosEnviosController::getEstadoEnvioId( 'preimpo' ); 
						$result->tns[]= $imposiciones[$i]->TN;
					}
					// $result->enviosProcesadosError[] =  'idEnvio: ' . $envioDesglosado->id . ' | ' . $imposiciones[$i]->Code . ' | ' . $imposiciones[$i]->Comment . ' - ';
					// dd($result->enviosProcesadosError);
					$resultUpdate =DB::select('EXEC dbo.[WEB_FRANQUICIAS_ACTUALIZAR_ENVIOS_PREIMPO] ?, ?, ?', [$envioDesglosado->id, $estadoEnvio, $imposiciones[$i]->TN]);
					$i++;
					if($i == count($imposiciones)){
						// si ya ubique todos los tn, paso al siguiente mat sap
						break;
					}
				}
			}
		}
		// var_dump($result->tns);

		return $result;
	}
	public function VerificarSiNoCotizan($materialesSapSeleccionados){
		$qsql = "exec dbo.[WEB_FRANQUICIAS_RECUPERAR_SERVICIOS] ";
		$servicios = DB::select($qsql);
		$noCotizan = array();

		for($i=0; $i < count($materialesSapSeleccionados); $i++){
			for($j = 0; $j < count($servicios); $j++){
				if($servicios[$j]->mat_sap == $materialesSapSeleccionados[$i]){
					if($servicios[$j]->Alcance == 0){
						$noCotizan[] = $servicios[$j]->mat_sap;
						break;
					}
				}
			}
		}

		return $noCotizan;
	}
	public function DevolverMaterialesSapYCantidad($envios){
		$codigosUnicos = [];
		$listadoEnvios = [];
		$cantidades = []; // Array para almacenar las cantidades de cada código

		foreach ($envios as $envio) {
			$codigo = $envio->codigo_de_material_SAP;
			
			// Si el código ya está en el array de cantidades, incrementa el contador
			if (isset($cantidades[$codigo])) {
				$cantidades[$codigo]++;
			} else {
				// Si no existe, inicializa el contador en 1
				$cantidades[$codigo] = 1;
			}
		}
		
		foreach ($envios as $envio) {
			if (!in_array($envio->codigo_de_material_SAP, $codigosUnicos)) {
				$stdClass = new stdClass();
				$stdClass->codigo_de_material_SAP = $envio->codigo_de_material_SAP;
				$stdClass->Cantidad = $cantidades[$envio->codigo_de_material_SAP];
				$listadoEnvios[] = $stdClass;
				$codigosUnicos[] = $envio->codigo_de_material_SAP;

			}
		}
		return $listadoEnvios;
	}
	public function cuentaCorrienteForm(Request $request){
		if(Auth::user()->id){
			// dd($request->all());
			$CuentaCorrienteController = (new CuentaCorrienteController());
			$comunesController = new comunesController();
//para casos de franquicia 0 no hacer la validacion
			$validaPago = $CuentaCorrienteController->validarPago( $request );
			if ( $validaPago->error ) {
				return [ "error" => true, "msg" => $validaPago->msg, "code" => $validaPago->code ];
			}
			$usuarioPadre 		= $comunesController->devolverDomicilioPadre(); 
			$extradata 			= $usuarioPadre->extradata;
			$id_tipo_pago 		= 4;
			$idPedidosInicial 	= array();	

			if((new \App\Http\Controllers\UserController())->loginCheck() == false) { 
				return [ "error" => true, "msg" => "", "code" => "COD-OUT"  ]; // redirect('/logout')
			} 
			$pedidosInicial =  DB::select('EXEC dbo.[WEB_FRANQUICIAS_RECUPERAR_PEDIDO_xID] ?', [$request->pedido]);			
			$envios = DB::select('EXEC dbo.[WEB_FRANQUICIAS_RECUPERAR_ENVIOS_xPedido] ?', [$pedidosInicial[0]->id]);
			if(count($envios) > 0) {
				// Actualizo el estado del pedido // ver transaccion
				$estado_pago_cuentacorriente = EstadosPedidosController::getEstadoPedidoId( 'payment_cuentacorriente' );			
				// $result = DB::select('EXEC dbo.[WEB_FRANQUICIAS_ACTUALIZAR_PEDIDO_ESTADO] ?, ?, ?', [$pedidosInicial[0]->id, $estado_pago_cuentacorriente, Auth::user()->id]);
				$result = DB::select('EXEC dbo.[WEB_FRANQUICIAS_ACTUALIZAR_PEDIDO_TIPO_PAGO] ?, ?, ?, ?', [$pedidosInicial[0]->id, $estado_pago_cuentacorriente, $id_tipo_pago, Auth::user()->id]);
			}
			//if(!isset($pedido[0])) { return [ "error" => true, "msg" => "", "code" => "COD-ENV"  ]; } // redirect('/envio');
			return $this->paymentCallbackCuentaCorriente($pedidosInicial[0]->id);
		}else { 
			return [ "error" => true, "msg" => "", "code" => "COD-LOG"]; // redirect('/login');
		}	
	}
	public function paymentCallbackCuentaCorriente($idPedido) {
		
		if(!isset(Auth::user()->id)){ 
			return [ "error" => true, "msg" => "", "code" => "COD-EXP"  ]; // redirect('/sesion-expirada'); 
		} 
		set_time_limit(0);	
		$monto 						= 0; 
		$comunesController 			= new comunesController();
		$usuarioPadre 				= $comunesController->devolverPadre();
		$idCliente 					= $usuarioPadre->extradata->nroCliente;	
		// $in_id_estado_pedido		= [ $this->_estado_pago_cuentacorriente, $this->_estado_pago ];
		// $update_pedido_medio_pago 	= [ 'id_medios_de_pagos'=> self::ID_MEDIO_PAGO ];
		$user_id					= Auth::user()->id;
		$id_pedido					= "0";
		$CuentaCorrienteController = (new CuentaCorrienteController());
		
		$result = DB::select('EXEC dbo.[WEB_FRANQUICIAS_ACTUALIZAR_PEDIDO_MEDIO_DE_PAGO] ?, ?', [$idPedido, $CuentaCorrienteController::ID_MEDIO_PAGO]);

		// Pedidos::where( 'id_user', $user_id )->whereIn( 'id_estado_pedido',$in_id_estado_pedido )->orderBy('id', 'DESC')->limit(1)->update( $update_pedido_medio_pago );
		$pedidosCheckout =  DB::select('EXEC dbo.[WEB_FRANQUICIAS_RECUPERAR_PEDIDO_xID] ?', [$idPedido]);			

		// $pedidosCheckout = Pedidos::where( 'id_user', $user_id )->whereIn( 'id_estado_pedido',$in_id_estado_pedido)->orderBy('id', 'DESC')->limit(1)->get();
		$pedido = $CuentaCorrienteController->getDataPedido($pedidosCheckout);

		if ( $pedido->isOk == false ) {
			return [ "error" => true, "msg" => $pedido->msg, "code" => "COD-REI"  ];
		}

		$id_pedido 		= $pedido->id;
		$monto			= $pedido->monto;
		$numero_oferta	= $pedido->numero_oferta;
			
		$dataInsert = $CuentaCorrienteController->insertCuentaCorriente( $numero_oferta, $id_pedido );
		
		// $update_pedido = ['id_estado_pedido'=> $this->_estado_pedido_aceptado, 'id_medios_de_pagos'=> self::ID_MEDIO_PAGO];
		// Pedidos::where( 'id_user', $user_id)->where('id', $id_pedido )->whereIn( 'id_estado_pedido',$in_id_estado_pedido)->update($update_pedido);

		$result = DB::select('EXEC dbo.[WEB_FRANQUICIAS_ACTUALIZAR_PEDIDO_ESTADO] ?, ?, ?', [$id_pedido, EstadosPedidosController::getEstadoPedidoId( 'accepted' ), $user_id]);
		
		$envios = DB::select('EXEC dbo.[WEB_FRANQUICIAS_RECUPERAR_ENVIOS_xPedido] ?', [$id_pedido]);
		if(isset($envios)){
			foreach($envios as $envio){
				//realmente esta pagado????
				$result =DB::select('EXEC dbo.[WEB_FRANQUICIAS_ACTUALIZAR_ENVIOS_ESTADO] ?, ?', [$envio->id, EstadosEnviosController::getEstadoEnvioId( 'paid_out' )]);
			}
		}		
		return [ "error" => false, "msg" => "", "code" => "COD-OK" ];

	}
	// end fn - paymentCallback.
	public function paymentCuentaCorriente(Request $request){
		// $id_user = Auth::id();
		// 		$orig_user = User::find( $id_user );
		// 		dd($orig_user);
 		if(Auth::user()->id){
			// dd($request->all());

			$usu_id = Auth::user()->id;
			$user 	= Auth::user();		
			$pedidos= DB::select('EXEC dbo.[WEB_FRANQUICIAS_RECUPERAR_PEDIDO_xID] ?', [$request->idPedido]);
			$pedido=$pedidos[0];
			$comunesController 			= new comunesController();

		
			if(count($pedidos) > 0) {
				$envios = DB::select('EXEC dbo.[WEB_FRANQUICIAS_RECUPERAR_ENVIOS_xPedido] ?', [$request->idPedido]);
		    } else {
				return redirect('/franquicias/pendientes')->with('warning', 'Se ha producido un error, no tiene pedidos pendientes de pago.');
			}

			$criterio_sucursal 	= Session::get('criterio_sucursal');
			$criterio_provincia = Session::get('criterio_provincia');
			Session::forget('criterio_sucursal');
			Session::forget('criterio_provincia');

			$enviosListadoNoCotiza = [];
			foreach($envios as  $key => $envio){
				if($envio->nroPosicion == 0){
					$enviosListadoNoCotiza[] = $envio;
					unset($envios[$key]);
					// break;
				}

			}
			if (isset( $envios[0] ) ) {	
				$id_user = Auth::id();
				$orig_user = User::find( $id_user );
				if($orig_user->Franquicia===0){
					$lista = $this->generarListaPreimposiciones($envios, $pedido, "03");
				}else{
					$lista = $this->generarListaPreimposiciones($envios, $pedido, "02");
				}
			} else {
				return redirect('/franquicias/pendientes')->with('warning', 'Se ha producido un error.');
			}

			if( isset( $lista ) ) {
				$ws 			= new WSController(); 
				$url 			= WSController::getWS('preimponer');
				$result 		= $ws->clientMetodPost($url, $lista);
				$resultArray 	= json_decode($result);				
				$tns 			= array();
				$enviosProcesadosError = array();

				//dd($lista);
				
				if(isset( $resultArray->cod ) && ( $resultArray->cod == 0 ) ) {		

					$id_pedido = 0;

					foreach($resultArray->entity->listaImposiciones as $imposicion) {
						/****hago un update de los envios -> id_envio, estado_envio, tn, estado_repositorio****/
						$id_envio = $imposicion->idWeb;

						if( $imposicion->estado == 'ERR' || $imposicion->estado == 'Error' ){
							$flag_error = true;
							$estadoEnvio = EstadosEnviosController::getEstadoEnvioId( 'error' ); 	;
							$enviosProcesadosError[] =  'idEnvio: ' . $imposicion->idWeb . ' | ' . $imposicion->estado . ' | ' . $imposicion->comentario . ' - ';
						}else{
							$estadoEnvio = EstadosEnviosController::getEstadoEnvioId( 'preimpo' ); 
						}

						$tn = $imposicion->tn;
						$estado_repositorio = $imposicion->estado;

						$result =DB::select('EXEC dbo.[WEB_FRANQUICIAS_ACTUALIZAR_ENVIOS_PREIMPO] ?, ?, ?', [$id_envio, $estadoEnvio, $tn]);

						$tns[] = $imposicion->tn;

						$id_pedido = $pedido->id;
					}
					if(isset($enviosListadoNoCotiza[0])){
						$listadoEnvios = $this->DevolverMaterialesSapYCantidad($enviosListadoNoCotiza);
						$resultadoSegundaPreimpo = $this->PreimposicionEnviosNoCotizados($listadoEnvios, $enviosListadoNoCotiza);
						$tns = array_merge($tns, $resultadoSegundaPreimpo->tns);
						$enviosProcesadosError = isset($resultadoSegundaPreimpo->enviosProcesadosError) ? array_merge($enviosProcesadosError, $resultadoSegundaPreimpo->enviosProcesadosError) : $enviosProcesadosError;
					}
					// Actualizo estados de Pedidos a pendiente Facturacion	- 	
					if($id_pedido  != 0 ){
						if(!isset($enviosProcesadosError[0])) {
							$estadoPedidoNotificado = EstadosPedidosController::getEstadoPedidoId( 'notified' );
								$objCom = new comunesController();
								$usuarioPadre = $objCom->devolverDomicilioNewPadre();
								$idCliente = $usuarioPadre->extradata->nroCliente;
								$result = DB::select('EXEC dbo.[WEB_FRANQUICIAS_ACTUALIZAR_PEDIDO_ESTADO] ?, ?, ?', [$pedido->id, EstadosPedidosController::getEstadoPedidoId( 'invoiced' ), Auth::user()->id]);
								$ws2 = new WSController();
								$lista2['nroOferta'] =  $pedido->numero_oferta;
								$lista2['nroOrdenPedido'] = $pedido->id;
								$lista2['nroCliente'] =  $idCliente;
								// dd("test");
								// dd($orig_user->Franquicia);

								if($orig_user->Franquicia===0){
									$lista2['tipoVenta'] =  "03";

								}else{
									$lista2['tipoVenta'] =  "02"; // 01 = Prepago add line kb-144
						
								}
								// $lista2['tipoVenta'] =  "02";  
								$lista2['obs1']='';
								$url=WSController::getWS('pedidoFacturacion');
								// dd($url);
								$result = $ws2->clientMetodPost($url, $lista2);
								$resultArray2 = json_decode($result);    

								if((isset($resultArray2->cod) && $resultArray2->cod == 0) || $result == null){
									$result = DB::select('EXEC dbo.[WEB_FRANQUICIAS_ACTUALIZAR_PEDIDO_ESTADO] ?, ?, ?', [$pedido->id, $estadoPedidoNotificado, Auth::user()->id]);
								}

						}else{
							$impl 	= implode(' ', $enviosProcesadosError);
							$msg 	= 'Error al generar la preimposicion ' . $impl; 			
							$subj 	= " Error al generar la preimposicion ";																			
							$param_4 = "FranquiciaController\\paymentCuentaCorriente";
							CustomLogger::logError(20, $msg);
							//\Mail::to( $this->_mail_error )->cc( $this->_mail_error_cc )->send(new ErrorMail($user, $msg, $subj));
							$comunesController->auditar($request,$usu_id, "payment",$param_4,'{"user_id":"'.$usu_id.'"," error": "" ,"msg":"'.$msg.'"}');
							$estadoEnvioCargado = EstadosEnviosController::getEstadoEnvioId( 'loaded' );

								foreach($envios as $envio){
									$result =DB::select('EXEC dbo.[WEB_FRANQUICIAS_ACTUALIZAR_ENVIOS_PREIMPO] ?, ?, ?', [$envio->id, $estadoEnvioCargado, '']);
								}
								if(isset($enviosListadoNoCotiza[0])){
									foreach($enviosListadoNoCotiza as $envio){
										$result =DB::select('EXEC dbo.[WEB_FRANQUICIAS_ACTUALIZAR_ENVIOS_PREIMPO] ?, ?, ?', [$envio->id, $estadoEnvioCargado, '']);
									}
								}
								return redirect('franquicias/pendientes')->with('warning', 'No pudimos procesar tu cobro. ¡No te preocupes! Tenés el monto disponible en el saldo o cuenta corriente y las piezas pendientes para que puedas reintentar la operación.');

						}
					}				


					$cc = $comunesController->obtenerEmail();
					$msg1 = 'Para el seguimiento de los pedidos utilice los siguientes tracking number:';
					$msg2 = implode('<br/>',$tns);
					\Mail::to($cc)->send(new PagoRecibidoMail(Auth::user(), $msg1 , $msg2 , $id_pedido, null ));

					$envios = DB::select('EXEC dbo.[WEB_FRANQUICIAS_RECUPERAR_ENVIOS_xPedido] ?', [$id_pedido]);	
					
					if(!isset($envios[0])) {
						$impl 	= implode(' ', $enviosProcesadosError);
						$msg 	= 'Error al generar la preimposicion ' . $impl; 			
						$subj 	= " Error al generar la preimposicion ";																			
						$param_4 = "FranquiciaController\\paymentCuentaCorriente";
						CustomLogger::logError(206, $msg);
						//\Mail::to( $this->_mail_error )->cc( $this->_mail_error_cc )->send(new ErrorMail($user, $msg, $subj));
						$comunesController->auditar($request,$usu_id, "payment",$param_4,'{"user_id":"'.$usu_id.'"," error": "" ,"msg":"'.$msg.'"}');	
					}
					

					return view('franquicias.payment', [ 'envios' => $envios]);	
				} else {
					$msg 	= 'Error al generar la preimposicion - result vacio '; 			
					$param_4 = "FranquiciaController\\paymentCuentaCorriente";
					CustomLogger::logError(207, $msg);
					//\Mail::to( $this->_mail_error )->cc( $this->_mail_error_cc )->send(new ErrorMail($user, $msg, $subj));
					$comunesController->auditar($request,$usu_id, "payment",$param_4,'{"user_id":"'.$usu_id.'"," error": "" ,"msg":"'.$msg.'"}');
					$estadoEnvioCargado = EstadosEnviosController::getEstadoEnvioId( 'loaded' );
					foreach($envios as $envio){
						$result =DB::select('EXEC dbo.[WEB_FRANQUICIAS_ACTUALIZAR_ENVIOS_PREIMPO] ?, ?, ?', [$envio->id, $estadoEnvioCargado, '']);
					}
					if(isset($enviosListadoNoCotiza[0])){
						foreach($enviosListadoNoCotiza as $envio){
							$result =DB::select('EXEC dbo.[WEB_FRANQUICIAS_ACTUALIZAR_ENVIOS_PREIMPO] ?, ?, ?', [$envio->id, $estadoEnvioCargado, '']);
						}
					}
					return redirect('franquicias/pendientes')->with('warning', 'No pudimos procesar tu cobro. ¡No te preocupes! Tenés el monto disponible en el saldo o cuenta corriente y las piezas pendientes para que puedas reintentar la operación.');
					//dd("Si entra aca es porque cod es distinto de 0, los datos son..", $url, $resultArray, $lista);
				}
			} else {		
				$msg 	= 'Error al generar la preimposicion '; 			
				$param_4 = "FranquiciaController\\paymentCuentaCorriente";
				CustomLogger::logError(205, $msg);
				//\Mail::to( $this->_mail_error )->cc( $this->_mail_error_cc )->send(new ErrorMail($user, $msg, $subj));
				$comunesController->auditar($request,$usu_id, "payment",$param_4,'{"user_id":"'.$usu_id.'"," error": "" ,"msg":"'.$msg.'"}');
				return redirect('/franquicias/pendientes')->with('warning', 'Se ha producido un error, por favor comuniquese con nosotros.');;
			}
			return view('franquicias.payment');
		} else {
			return redirect('/');
		}
	}
    /*
	 * Confirmación del pago y finalizacion del proceso con la generacion de la preimposición
	 */
    public function payment(Request $request){
    	// dd("payment", $request->all());
    	session_start();
		// Analizar si se genero la imposicion para no volver a realizarla con f5
		$exist_envio_pudo = 0; // kb-156 - add line.
		if(Auth::user()->id){

			$usu_id = Auth::user()->id;
			$user = Auth::user();

			$email = ParametroController::getParametro('MAIL_ERROR');
			$email_CC = ParametroController::getParametro('MAIL_ERROR_CC');

			// validar que el pedido tenga el pago

			// validar con envios y pedido

			// Preimposicion

			//find estado del envio = cargado
			$estadoEnvio = EstadosEnviosController::getEstadoEnvioId( 'paid_out' );
			$estadoEnvioPreImpo = EstadosEnviosController::getEstadoEnvioId( 'preimpo' );
			$estadoEnvioError = EstadosEnviosController::getEstadoEnvioId( 'error' );
			$estadoEnvioCargado = EstadosEnviosController::getEstadoEnvioId( 'loaded' );

			$estadoPedidoAceptado = EstadosPedidosController::getEstadoPedidoId( 'accepted' );
			$estadoPedidoFacturado = EstadosPedidosController::getEstadoPedidoId( 'invoiced' );
			$estadoPedidoCancel = EstadosPedidosController::getEstadoPedidoId( 'cancel' );


			$estadoPedidoSaldo = EstadosPedidosController::getEstadoPedidoId( 'payment_saldo' );
			$estadoPedidoDecidir = EstadosPedidosController::getEstadoPedidoId( 'payment_decidir' );


			//Estado envio pagado
			$estadoEnvioPagado = EstadosEnviosController::getEstadoEnvioId( 'paid_out' );


			if($request->_method == 'formulariosaldo'){

				$pedido = DB::select('EXEC dbo.[WEB_FRANQUICIAS_RECUPERAR_PEDIDO_xID] ?', [$request->id_pedido])[0];
				if (strpos($request->id_envios, ',') !== false) {
					// Dividir la cadena en un array usando ',' como delimitador
					$id_envios = explode(',', $request->id_envios);
				} else {
					// Si no hay comas, usar ';' como delimitador
					$id_envios = explode(';', $request->id_envios);
				}
				// $id_envios = explode(';', $request->id_envios);
				foreach($id_envios as $id){
					//tambien puedo hacer un uppdate para todos los envios del pedido
					$result =DB::select('EXEC dbo.[WEB_FRANQUICIAS_ACTUALIZAR_ENVIOS_ESTADO] ?, ?', [$id, $estadoEnvioPagado]);

				}
				// Envios::where( 'id_user', Auth::user()->id)->where( 'id_pedido', $pedidos[0]->id )->update(['id_estado'=> $estadoEnvioPagado]);

			}else{
				$pedido = DB::select('EXEC dbo.[WEB_FRANQUICIAS_RECUPERAR_PEDIDO_xID] ?', [$request->id_pedido])[0];

				// $pedido = Pedidos::where( 'id_user', Auth::id() )->whereIn('id_estado_pedido',[  $estadoPedidoDecidir ,$estadoPedidoAceptado ])->where('id_tipo_pago',1)->orderBy('id', 'DESC')->limit(1)->get();
			}

			// Solo testeo
			//$envios = Envios::whereIn('id_estado', [$estadoEnvio, $estadoEnvioPreImpo])->where( 'id_pedido', $pedidos[0]->id )->where( 'id_user', Auth::user()->id  )->orderBy('id', 'DESC')->get();

			// TODO: Asi debe ser
			if(isset($pedido)){
				$envios = DB::select('EXEC dbo.[WEB_FRANQUICIAS_RECUPERAR_ENVIOS_xPedido] ?', [$pedido->id]);
		    }else{
				return redirect('/franquicias/pendientes')->with('warning', 'Se ha producido un error, no tiene pedidos pendientes de pago.');
			}


			$criterio_sucursal = Session::get('criterio_sucursal');
			$criterio_provincia = Session::get('criterio_provincia');
			Session::forget('criterio_sucursal');
			Session::forget('criterio_provincia');

			// $unicos = array_unique(array_column($resultadosArray, 'nombre'));

			$enviosListadoNoCotiza = [];
			foreach($envios as  $key => $envio){
				if($envio->nroPosicion == 0){
					$enviosListadoNoCotiza[] = $envio;
					unset($envios[$key]);
					// break;
				}

			}
			$envios = array_values($envios);

			// dd($envios, $enviosListadoNoCotiza);
			if (isset( $envios[0] ) ){
				$lista = $this->generarListaPreimposiciones($envios, $pedido);
			}else{
				return redirect('/franquicias/pendientes');
			}

			if( isset( $lista ) ){
				$ws = new WSController();

				// Obtengo URL
				$url = WSController::getWS('preimponer');

				//dd($url);

				$qsql = "exec dbo.[grabaIncidente] @DESC_PASO = 'log_confirmarEnvio', @DATO = 'Funcion Payment - servicio: ". $url . " - nroOferta: " . $lista[ "nroOferta" ] . " - nroOrdenPedido: " . $lista[ "nroOrdenPedido" ] . " - nroCliente: " . $lista[ "nroCliente" ] ."'";
				$result = DB::statement($qsql);
				// dd($lista);
				for ($i=0; $i < 5; $i++) {

					$result = $ws->clientMetodPost($url, $lista);
					$resultArray = json_decode($result);
					$qsql = "exec dbo.[grabaIncidente] @DESC_PASO = 'log_confirmarEnvio', @DATO = 'cod: ". $resultArray->cod . " msg: " .$resultArray->msg ." nroOrdenPedido: ".$lista['nroOrdenPedido']." cpDestino: " .$lista['listaImposiciones'][0]['destinatario'][ "cpdestino" ]."'";

					$result = DB::statement($qsql);

					if($resultArray->cod == 1){ //error
						sleep(1);
					}
					else {
						break;
					}
				}
				//dd($resultArray);
				///////////////////////////
				//aca ya tengo tn (pudo no haber contestado las 5 veces)

				$tns = array();
				$enviosProcesadosError = array();

				if( isset( $resultArray->cod ) &&  $resultArray->cod == 0 ){
						$id_pedido = 0;
						foreach($resultArray->entity->listaImposiciones as $imposicion){
							/****hago un update de los envios -> id_envio, estado_envio, tn, estado_repositorio****/
							$id_envio = $imposicion->idWeb;

							if( $imposicion->estado == 'ERR' || $imposicion->estado == 'Error' ){
								$flag_error = true;
								$estadoEnvio = $estadoEnvioError;
								$enviosProcesadosError[] =  'idEnvio: ' . $imposicion->idWeb . ' | ' . $imposicion->estado . ' | ' . $imposicion->comentario . ' - ';
							}else{
								$estadoEnvio = $estadoEnvioPreImpo;
							}
							// $enviosProcesadosError[] =  'idEnvio: ' . $imposicion->idWeb . ' | ' . $imposicion->estado . ' | ' . $imposicion->comentario . ' - ';

							$tn = $imposicion->tn;
							$estado_repositorio = $imposicion->estado;

							$result =DB::select('EXEC dbo.[WEB_FRANQUICIAS_ACTUALIZAR_ENVIOS_PREIMPO] ?, ?, ?', [$id_envio, $estadoEnvio, $tn]);

							$tns[] = $imposicion->tn;

							$id_pedido = $pedido->id;
						}
						if(isset($enviosListadoNoCotiza[0])){
							$listadoEnvios = $this->DevolverMaterialesSapYCantidad($enviosListadoNoCotiza);
							$resultadoSegundaPreimpo = $this->PreimposicionEnviosNoCotizados($listadoEnvios, $enviosListadoNoCotiza);
							$tns = array_merge($tns, $resultadoSegundaPreimpo->tns);
							$enviosProcesadosError = isset($resultadoSegundaPreimpo->enviosProcesadosError) ? array_merge($enviosProcesadosError, $resultadoSegundaPreimpo->enviosProcesadosError) : $enviosProcesadosError;
						}
						// dd($enviosProcesadosError);

						// dd($id_pedido);
						// Actualizo estados de Pedidos a pendiente Facturacion	-
						if($id_pedido  != 0 ){
							// Pedidos::where( 'id_user', Auth::id() )->where('id', $id_pedido)->update(['id_estado_pedido' => $estadoPedidoFacturado ]);
							if(!isset($enviosProcesadosError[0])){
								$estadoPedidoNotificado = EstadosPedidosController::getEstadoPedidoId( 'notified' );
								$objCom = new comunesController();
								$usuarioPadre = $objCom->devolverDomicilioNewPadre();
								$idCliente = $usuarioPadre->extradata->nroCliente;

								$result = DB::select('EXEC dbo.[WEB_FRANQUICIAS_ACTUALIZAR_PEDIDO_ESTADO] ?, ?, ?', [$pedido->id, $estadoPedidoFacturado, Auth::user()->id]);
								$ws2 = new WSController();
								$lista2['nroOferta'] =  $pedido->numero_oferta;
								$lista2['nroOrdenPedido'] = $pedido->id;
								$lista2['nroCliente'] =  $idCliente;
								$lista2['tipoVenta'] =  "01"; // 01 = Prepago add line kb-144
								$lista2['obs1']='';
								$url=WSController::getWS('pedidoFacturacion');
								// dd($url);
								$result = $ws2->clientMetodPost($url, $lista2);
								$resultArray2 = json_decode($result);    

								if((isset($resultArray2->cod) && $resultArray2->cod == 0) || $result == null){
									$result = DB::select('EXEC dbo.[WEB_FRANQUICIAS_ACTUALIZAR_PEDIDO_ESTADO] ?, ?, ?', [$pedido->id, $estadoPedidoNotificado, Auth::user()->id]);
								}



							}else{
								// dd($enviosProcesadosError);
								$impl = implode(' ', $enviosProcesadosError);
								$msg = 'Error al generar la preimposicion ' . $impl;
								$subj = " Error al generar la preimposicion ";
	
								//mando mails
								CustomLogger::logError(201, $msg);
								foreach($envios as $envio){
									$result =DB::select('EXEC dbo.[WEB_FRANQUICIAS_ACTUALIZAR_ENVIOS_PREIMPO] ?, ?, ?', [$envio->id, $estadoEnvioCargado, '']);
								}
								if(isset($enviosListadoNoCotiza[0])){
									foreach($enviosListadoNoCotiza as $envio){
										$result =DB::select('EXEC dbo.[WEB_FRANQUICIAS_ACTUALIZAR_ENVIOS_PREIMPO] ?, ?, ?', [$envio->id, $estadoEnvioCargado, '']);
									}
								}
								// \Mail::to( $email )->cc( $email_CC )->send(new ErrorMail($user, $msg, $subj));
	
								//no se pudo realizar la preimposicion
								$objCom = new comunesController();
								$objCom->auditar($request,$usu_id, "created" , '"FranquiciaController\\payment ",{" msg ":"'.$msg.'"}');
								return redirect('franquicias/pendientes')->with('warning', 'No pudimos procesar tu cobro. ¡No te preocupes! Tenés el monto disponible en el saldo o cuenta corriente y las piezas pendientes para que puedas reintentar la operación.');
								
							}
						}
						// dd('llegue');
						

						$cc = new comunesController(); // add kb-128
						$cc = $cc->obtenerEmail(); // add kb-128

						$msg1 = 'Para el seguimiento de los pedidos utilice los siguientes tracking number:';
						$msg2 = implode('<br/>',$tns);

						//mando mails
						\Mail::to($cc)->send(new PagoRecibidoMail(Auth::user(), $msg1 , $msg2 , $id_pedido,$exist_envio_pudo )); // kb-128, replace Auth::user()->email por $cc // kb-191 - mensaje cuando remitente elije PUDO

						// $envios = Envios::whereIn('id_estado', [$estadoEnvioPreImpo, $estadoEnvioError])->where( 'id_pedido', $id_pedido )->where( 'id_user', Auth::user()->id  )->get();
						$envios = DB::select('EXEC dbo.[WEB_FRANQUICIAS_RECUPERAR_ENVIOS_xPedido] ?', [$id_pedido]);

						if(!isset($envios[0])){

								$msg = 'Error al generar la preimposicion';
								$subj = " Error al generar la preimposicion";

								//mando mails
								CustomLogger::logError(202, $msg);

								// \Mail::to( $email )->cc( $email_CC )->send(new ErrorMail($user, $msg, $subj));

								//no se pudo realizar la preimposicion
								$objCom = new comunesController();
								$objCom->auditar($request,$usu_id, "payment","FranquiciaController\\payment",'{"user_id":"'.$usu_id.'"," error": "" ,"msg":"'.$msg.'"}');
						}


						//dd("payment 2285", $request->all());

						// imprimir tabla - kb-156 - add exist_envio_pudo.
						//  dd($tns, $envios);

						return view('franquicias.payment', [
							   'envios' => $envios
						]);
				}else{

  					///aca puede pasar que no contestó pero pagó!!! (ver que pasa en MP)

					$msg = 'Error al generar la preimposicion - result vacio ';
					$subj = " Error al generar la preimposicion, cod: lista vacia" ;

					//mando mails
					CustomLogger::logError(203, $msg);
					// \Mail::to( $email )->cc( $email_CC )->send(new ErrorMail($user, $msg, $subj));

					//no se pudo realizar la preimposicion
					$objCom = new comunesController();
					$objCom->auditar($request,$usu_id, "payment","FranquiciaController\\payment",'{"user_id":"'.$usu_id.'"," error": "" ,"msg":"'.$msg.'"}');

					foreach($envios as $envio){
						$result =DB::select('EXEC dbo.[WEB_FRANQUICIAS_ACTUALIZAR_ENVIOS_PREIMPO] ?, ?, ?', [$envio->id, $estadoEnvioCargado, '']);
					}
					if(isset($enviosListadoNoCotiza[0])){
						foreach($enviosListadoNoCotiza as $envio){
							$result =DB::select('EXEC dbo.[WEB_FRANQUICIAS_ACTUALIZAR_ENVIOS_PREIMPO] ?, ?, ?', [$envio->id, $estadoEnvioCargado, '']);
						}
					}
					// \Mail::to( $email )->cc( $email_CC )->send(new ErrorMail($user, $msg, $subj));
					return redirect('franquicias/pendientes')->with('warning', 'No pudimos procesar tu cobro. ¡No te preocupes! Tenés el monto disponible en el saldo o cuenta corriente y las piezas pendientes para que puedas reintentar la operación.');
				}

				$objCom = new comunesController();
				$objCom->auditar($request,$usu_id, "payment","FranquiciaController\\payment",'{"user_id":"'.$usu_id.'"," error": "" ,"msg":"'.$msg.'"}');

			}else{

					$msg =   'Error al generar la preimposicion';
					$subj = " Error al generar la preimposicion, cod: " ;


					//mando mails
					\Mail::to( $email )->cc( $email_CC )->send(new ErrorMail($user, $msg, $subj));
					CustomLogger::logError(203, $msg);

					//no se pudo realizar la preimposicion
					$objCom = new comunesController();
					$objCom->auditar($request,$usu_id, "payment","FranquiciaController\\payment",'{"user_id":"'.$usu_id.'"," error": "" ,"msg":"'.$msg.'"}');

					//no se pudo realizar la preimposicion , lista vacia
					return redirect('franquicias/pendientes')->with('warning', 'No pudimos procesar tu cobro. ¡No te preocupes! Tenés el monto disponible en el saldo o cuenta corriente y las piezas pendientes para que puedas reintentar la operación.');

			}


			return view(
				'franquicias.payment',[
					'envios' => $envios ,
					'exist_envio_pudo'  => $exist_envio_pudo,
				]);

		}else{
			return redirect('/');
		}
	}
	public function paymentFormularioPagoMP(Request $request){
		//$this->______auditarMercadoPago( "paymentFormularioPago" );
		// dd($request);
		if(Auth::user()->id) {
			$comunesController 	= new comunesController();
			$usuarioPadre 		= $comunesController->devolverDomicilioPadre();
			$extradata 			= $usuarioPadre->extradata;
			$id_tipo_pago 		= 3;
			$idPedido 			= $request->id_pedido;
			$estado_pago_mercadopago	= EstadosPedidosController::getEstadoPedidoId( 'payment_mercadopago' );
			$estadoEnvioPago = EstadosEnviosController::getEstadoEnvioId( 'payment' );


			if((new \App\Http\Controllers\UserController())->loginCheck() == false) { return redirect('/logout'); }

			// $pedidosInicial = Pedidos::whereIn('id_estado_pedido', [$this->_estado_inicial, $this->_estado_pago_mercadopago])->where( 'id_user', Auth::id())->orderBy('id', 'DESC')->limit(1)->get();
			$envios = DB::select('EXEC dbo.[WEB_FRANQUICIAS_RECUPERAR_ENVIOS_xPedido] ?', [$idPedido]);
			// $envios = Envios::where('id_estado', $this->_estado_envio_pago)->where( 'id_user', Auth::id() )->whereIn('id_pedido', $idPedidosInicial)->get();
			
			if(count($envios) > 0) {
				// Actualizo el estado del pedido // ver transaccion
				$result = DB::select('EXEC dbo.[WEB_FRANQUICIAS_ACTUALIZAR_PEDIDO_TIPO_PAGO] ?, ?, ?, ?', [$idPedido, $estado_pago_mercadopago, $id_tipo_pago, Auth::user()->id]);
				$id_envios = explode(';', $request->id_envios);
				foreach($id_envios as $id){
					//tambien puedo hacer un uppdate para todos los envios del pedido
					$result =DB::select('EXEC dbo.[WEB_FRANQUICIAS_ACTUALIZAR_ENVIOS_ESTADO] ?, ?', [$id, $estadoEnvioPago]);
				}
				// $result = DB::select('EXEC dbo.[WEB_FRANQUICIAS_ACTUALIZAR_PEDIDO_ESTADO] ?, ?, ?', [$idPedido, $estado_pago_mercadopago, Auth::user()->id]);

				// foreach($envios as $envio){
				// 	$actPedido = \App\Pedidos::find($envio->id_pedido);
				// 	if($actPedido->id_estado_pedido == $this->_estado_inicial ) {					
				// 		$actPedido->id_estado_pedido = $this->_estado_pago_mercadopago;	
				// 		$actPedido->id_tipo_pago = $id_tipo_pago;	
				// 	}	
				// 	$idPedido = $actPedido->save();						
				// 	// Historial Pedido
				// 	$newPedido = new PedidosHistorial;	
				// 	$newPedido->id_pedido = $envio->id_pedido;	
				// 	$newPedido->id_user = Auth::user()->id;		
				// 	$newPedido->id_estado_pedido = $this->_estado_pago_mercadopago;	
				// 	$newPedido->save();
				// }
			}
			// $result = DB::select('EXEC dbo.[WEB_FRANQUICIAS_ACTUALIZAR_PEDIDO_TIPO_PAGO] ?, ?, ?, ?', [$idPedido, $estado_pago_mercadopago, $id_tipo_pago, Auth::user()->id]);
			
			// Pedidos::where( 'id_user', Auth::user()->id)->where( 'id_estado_pedido', $this->_estado_inicial )->update([ 'id_tipo_pago'=> $id_tipo_pago ]);
			
			// $pedido = Pedidos::where( 'id_user', Auth::user()->id)->where( ['id_estado_pedido'=> $this->_estado_pago_mercadopago] )->orderby('id','desc')->limit(1)->get();

			// if(!isset($pedido[0])) { return redirect('/mis-envios'); }

			//   dd($enviosUnicos);
			$pedidosCheckout = DB::select('EXEC dbo.[WEB_FRANQUICIAS_RECUPERAR_PEDIDO_xID] ?', [$idPedido]);
			// dd($pedidosCheckout[0]->monto);
			
			$paramsGetMP = [
				"extradata" => $extradata, 
				"envios" => $envios, 
				"pedido_id" => $idPedido, 
				'extra' => $request->datoextra,
				'importe_total' => $pedidosCheckout[0]->monto //dentro de la funcion, convierto a flotante
			];

			$objMP =new MercadoPagoController();
			// $objMP->_ambiente_url .= '/franquicias';
			// dd($paramsGetMP);

			$vars_view 	= [ 
				'preference' => $objMP->getMPFranquicias( $paramsGetMP ), 
				'modals' => $comunesController->getModals(), 
				'method_post' => $request->isMethod('post'), 
				'extra' => $request->datoextra
			];
			// dd($vars_view);
			//  dd($request->datoextra);
			// if (env('APP_ENV') == 'prod') {
			// }
			// else {
			// 	return redirect($vars_view['preference']->sandbox_init_point);
			// }	
			return redirect($vars_view['preference']->init_point);
		} else { 
			return redirect('/');
		}
	}
	public function generarListaPreimposiciones($envios, $pedido, $tipoVenta = '01'){
		$objCom = new comunesController();
		//$usuarioPadre = $objCom->devolverPadreWS();
		$usuarioPadre = $objCom->devolverDomicilioNewPadre();
		$idCliente = $usuarioPadre->extradata->nroCliente;
		$lista['nroOferta'] =  $pedido->numero_oferta;
		$lista['nroOrdenPedido'] = $pedido->id;
		$lista['nroCliente'] =  $idCliente;
		$lista['tipoVenta'] =  $tipoVenta; // 01 = Prepago add line kb-144
		$lista['obs1']='';

		foreach ($envios as $envio){
			$finishing1 = '';
			$finishing2 = '';
			$finishing3 =  $envio->id;
			$esPudo = false;

			$lista['listaImposiciones'][] = array(

				 'idWeb' => $envio->id,
				 'tipoDeEvento' => 1,
				 'idCliente' => $idCliente,
				 'idDeVendedor' => $idCliente,
				 'tn' => $envio->tn,//null
				 'tipoDeEntrega' => $envio->tipo_entrega,//'P' ;
				 'fechaDeVenta' => date('Y-m-d H:m:i'),
				 'tipoProducto' => $envio->tipo_producto,// 'FR', etc
				 'peso' => '1',
				 'cliGrupo' => $envio->cli_grupo,//null
				 'idPedidoPaqueteCliente' => $envio->idPedidoPaqueteCliente,//null
				 'orderNumber' => $envio->orderNumber,//null

				 'alturaPaquete' => '1',
				 'anchoPaquete'=> '1',
				 'largoPaquete' => '1',
				 'valorDeclarado' => '1',
				 'codigoDeMaterialSAP' => $envio->codigo_de_material_SAP,
				 'categoriaDeProducto' => 1,
				 'sucursalDestino'    => '', // Segun tipo de envio
				 'sucursalImposicion' => ' ', // kb-156 - change
				 'nroPosicion' => $envio->nroPosicion,

				  //Cambios Pickup
				 'logistica' 	   =>  $envio->logistica, // drop_off
				 'pickupDias'	   =>  ' ',
				 'pickupTurno'     =>  ' ', //$pickupTurno,
				 'tnOrigen'	   	   =>  ' ',
				 'valorPublicado'  =>  ' ',
				 'finishing1'	   =>  $envio->id,
				 'finishing2'	   =>  $finishing2,
				 'finishing3'	   =>  $finishing3,

				 'destinatario'=>array( "razonSocial" =>  null,
										"domicilio" => null,
										"calle" => null,
										"altura" => null,
										"localidad" => null,
										"codigoProvincia" => null,
										"piso" => null,
										"departamento" => null,
										"codDeAreaTelefonico" => null,
										"telefono" => null,
										"celular" => null,
										"mail" => null,
										"observacionesDelDomicilio" => null,
										"cpdestino" => null
									),

				 'remitente' => array( 
										"razonSocial" => '1',
										"domicilio" => '1',
										"calle" => '1',
										"altura" => '1',
										"localidad" => '1',
										"codigoProvincia" => '1',
										"piso" => '1',
										"codDeAreaTelefonico" => '1',
										"telefono" => '1',
										"celular" => '1',
										"mail" => '1',
										"observacionesDelDomicilio" => '1',
										"departamento" => '1',
										"cpremitente" => '1'
									)
			);
		}
		return $lista;
	}
	public function recuperoFranquicias(Request $request){
		// CustomLogger::logError(204, "Entro a recupero franquicias");

        if(Auth::user()){
			if(Auth::user()->id == ''){
				$filtros = "@pUSUARIO = null";
			} else {
				$filtros = "@pUSUARIO = '".Auth::user()->id."'";
			}
			$qsql = "exec dbo.[WEB_CONSULTA_MERCADOPAGO_FRANQUICIAS] ".$filtros;
			$results = DB::select($qsql);
			// if(Auth::user()->id == 878){
			// 	dd($results);
			// }
			foreach ($results as $result) {
				app('App\Http\Controllers\EnviosController')->prePayment($result, 'franquicia');
			}
			$estadoPedidoNotificado = EstadosPedidosController::getEstadoPedidoId( 'notified' );
			$objCom = new comunesController();
			$usuarioPadre = $objCom->devolverDomicilioNewPadre();
			$idCliente = $usuarioPadre->extradata->nroCliente;

			$pedidos = DB::select('EXEC dbo.[WEB_FRANQUICIAS_RECUPERAR_PEDIDOS_A_NOTIFICAR] ?', [Auth::user()->id]);
			foreach($pedidos as $pedido)
			{
				$ws2 = new WSController();
				$envios = DB::select('EXEC dbo.[WEB_FRANQUICIAS_RECUPERAR_ENVIOS_xPedido] ?', [$pedido->id]);


				$lista2['nroOferta'] =  $pedido->numero_oferta;
				$lista2['nroOrdenPedido'] = $pedido->id;
				$lista2['nroCliente'] =  $idCliente;
				$lista2['tipoVenta'] = $pedido->id_medios_de_pagos == '95' ? "02" : "01"; // 01 = Prepago add line kb-144
				$lista2['obs1']=isset($envios[0]->tn) ?$envios[0]->tn : '' ;
				// if($request->datoExtra=='oficio' || $request->datoExtra=='telegrama'){
				// 	$lista2['obs1']= $envios[0]->tn;
				// }else{
				// 	$lista2['obs1']='';
				// }
				$url=WSController::getWS('pedidoFacturacion');
				$result = $ws2->clientMetodPost($url, $lista2);
				$resultArray2 = json_decode($result);

				if((isset($resultArray2->cod) && $resultArray2->cod == 0) || $result == null){
					$result = DB::select('EXEC dbo.[WEB_FRANQUICIAS_ACTUALIZAR_PEDIDO_ESTADO] ?, ?, ?', [$pedido->id, $estadoPedidoNotificado, Auth::user()->id]);

				}
				// dd($resultArray2);
			}
			return response()->json([
					'status' => 'ok'
				]);
        }
    }
    /**
     * Devuelvo string con los id de una lista separado por coma
     * **/
    public function DevolverIds($lista){
        $listaId ='';

        foreach ($lista as $item){
            $listaId .= $item->id .',';
        }
        $listaId = substr($listaId, 0, -1);

        return $listaId;
    }
    public function eliminarFranquicias (Request $request){
        $userController = new \App\Http\Controllers\UserController();	
        $id_user = Auth::id();
        $retornar = "";
        foreach( $request->input('checkboxesMarcados') as $valor){
            $retornar .= $valor .","; 
        }
        $retornar = substr($retornar, 0, -1);

        $envios = DB::select('EXEC dbo.[WEB_FRANQUICIAS_ELIMINAR] ?, ?', [$id_user,$retornar ]);

        return "ok";
    }

	public function ejecucionDePago(Request $request)
	{
		// dd($request->all());
										
		if(!isset(Auth::user()->id)){
			
			return array( 'error' => 500 , 'msg' => 'Expiro la sessión' );	
			
		}
		
		set_time_limit(0);	
		
		$estadoInicial = EstadosPedidosController::getEstadoPedidoId( 'payment_decidir' );
		$estadoPagoSaldo = EstadosPedidosController::getEstadoPedidoId( 'payment_saldo' );
						
		//find estado pedido = rechazado	
		$estadoPedidoRechazado = EstadosPedidosController::getEstadoPedidoId( 'rejected' ); 
		$estadoPedidoCancelado = EstadosPedidosController::getEstadoPedidoId( 'cancel' ); 	
						
		$estadoEnvioPagado = EstadosEnviosController::getEstadoEnvioId( 'paid_out' );
		
		$monto = 0;  
		$usu_id = Auth::user()->id;
		$user = Auth::user();
	
		$objCom = new comunesController();
		$usuarioPadre = $objCom->devolverPadre();
		$idCliente = $usuarioPadre->extradata->nroCliente;
				
		if(isset(Auth::user()->id)){
				
			// Pedidos::where( 'id_user', Auth::user()->id)
			// 	->whereIn( 'id_estado_pedido',[ $estadoInicial, $estadoPagoSaldo ] )
			// 	->orderBy('id', 'DESC')
			// 	->limit(1)
			// 	->update([ 'id_medios_de_pagos'=> $request->mp ]);	
			$result = DB::select('EXEC dbo.[WEB_FRANQUICIAS_ACTUALIZAR_PEDIDO_ESTADO] ?, ?, ?', [$request->id_pedido, $request->mp, Auth::user()->id]);

			// $pedidosCheckout = Pedidos::where( 'id_user', Auth::user()->id)
			// 	->whereIn( 'id_estado_pedido',[ $estadoInicial, $estadoPagoSaldo ] )
			// 	->orderBy('id', 'DESC')
			// 	->limit(1)
			// 	->get();	
						
			$pedidosCheckout = DB::select('EXEC dbo.[WEB_FRANQUICIAS_RECUPERAR_PEDIDO_xID] ?', [$request->id_pedido]);
			// dd($pedidosCheckout, $request->id_pedido);
			$keys_data = array(
				'public_key' => $this->public_key,
				'private_key' => $this->private_key
			);
			
			if( isset($pedidosCheckout[0]) ){												

				$id_pedido = $pedidosCheckout[0]->id;

				//Saldo	
				$monto = (float)trim($pedidosCheckout[0]->monto);					
														
			}
			else{	
				$this->errorSPSDecidir( $request, "pedido", "ejecucionDePago" );
			
				return array( 
					'error' => 1 , 
					'msg' => 'No se pudo realizar la operación. Por favor, volvé a intentar en unos minutos.' 
				);	
			}

			if( $monto == 0 ){ 
				
				$this->errorSPSDecidir( $request, "monto", "ejecucionDePago" );

				return array( 
					'error' => 1 , 
					'msg' => 'No se pudo realizar la operación. Por favor, volvé a intentar en unos minutos.' 
				);	
			}
				
			//Medios de pago
			//$medios = DB::table('medios_de_pagos')->where( 'id', $id_medio)->get();

			$ambient = $this->ambiente; 	//valores posibles "test" o "prod";

			$connector = new \Decidir\Connector($keys_data, $ambient);
			
			//Primeros 6 digitos de la tarjeta
			$bin = substr($request->cn, 0, 6); 

			$medio_pago = (int)$request->mp;
				
			$data = array(
				"site_transaction_id" => (string)$this->clienteId ."_". (string)$id_pedido, 
				"token" => $request->t,
				"customer" => array("id" => (String)Auth::user()->id, "email" => Auth::user()->email ),
				"payment_method_id" => $medio_pago, // $id_medio,  // ver relaciones de id
				"bin" => $bin,
				"currency" => "ARS",		
				"amount" =>  $monto,								 
				"installments" => 1, // Cuotas de pago
				"description" => "compra por WCP",
				"payment_type" => "single",
				"sub_payments" => array(),
				"fraud_detection" => array()
			);	

			// dd('corte antes de llamar a la tarjeta', $connector);
			
			try {
				$response = $connector->payment()->ExecutePayment($data);
					
				//var_dump($response->getStatus());
				//die();		
					
				$respuesta = $response->getStatus() ;
				
				// Pago aprobado
				if( $response->getStatus() == self::SPSDECIDIR_APROBADA  ){
					//	echo("Respuest payment<br>");
					//	print_r($response->getId());
					//	echo("Grabo<br>");
					// dd('aprobado');
					//NroTicket	 - SP 01/10/2018  
					$nroTicket = $response->getStatus_details()->ticket;

					$id = DB::table('decidir')->insertGetId([
						'id_decidir' => $response->getId(),
						'site_transaction_id' => $id_pedido,
						'payment_method_id' =>$response->getPayment_method_id(),
						'bin' => $response->getBin(),
						'amount' => $response->getAmount(),
						'currency' => $response->getCurrency(),
						'status' => $response->getStatus(),
						'date' => $response->getDate(),
						'ticket' => $nroTicket,
						'negocio' => 'franquicia'
					]);
								
					//find estado pedido = aceptado	
					$estadoPedidoAceptado = EstadosPedidosController::getEstadoPedidoId( 'accepted' ); 
					
					//actualizo estado de pedido		
					$result = DB::select('EXEC dbo.[WEB_FRANQUICIAS_ACTUALIZAR_PEDIDO_MEDIO_DE_PAGO] ?, ?', [$id_pedido, $medio_pago]);
					$result = DB::select('EXEC dbo.[WEB_FRANQUICIAS_ACTUALIZAR_PEDIDO_ESTADO] ?, ?, ?', [$request->id_pedido, $estadoPedidoAceptado, Auth::user()->id]);
					// $result = DB::select('EXEC dbo.[WEB_FRANQUICIAS_ACTUALIZAR_PEDIDO_MEDIO_DE_PAGO] ?, ?, ?', [$request->id_pedido, $request->mp]);
					// dd("test");
					//actualizo estado de envios

					$envios = DB::select('EXEC dbo.[WEB_FRANQUICIAS_RECUPERAR_ENVIOS_xPedido] ?', [$id_pedido]);
					if(isset($envios)){
						foreach($envios as $envio){
							$result =DB::select('EXEC dbo.[WEB_FRANQUICIAS_ACTUALIZAR_ENVIOS_ESTADO] ?, ?', [$envio->id, $estadoEnvioPagado]);
						}
					}
								  
					$pedidosCheckout = DB::select('EXEC dbo.[WEB_FRANQUICIAS_RECUPERAR_PEDIDO_xID] ?', [$request->id_pedido]);
					
					$datos = array(
						"nroCliente" => $idCliente,
						"detalle" => array()
					);
						
					$detalle = array(
						"importeAModificar" =>trim($pedidosCheckout[0]->monto), 
						"signo"=> "+",  
						"codigoTarjeta"=> (int)$pedidosCheckout[0]->id_medios_de_pagos, 
						"nroCupon"=> $nroTicket,
						"fechaCupon" => date('Ymd')
					);
					array_push($datos['detalle'], $detalle);

					$consultarSaldo = WSController::getWS('actualizarSaldo');
					$url = $consultarSaldo;
					$clienteWS = new WSController();
					
					$json = $clienteWS->clientMetod($url, $datos, "POST");
					$saldo = json_decode($json, true);

					if( $saldo['cod'] != 0 ){ //hubo un error en actualizar saldo
						$result = DB::select('EXEC dbo.[WEB_FRANQUICIAS_ACTUALIZAR_PEDIDO_ACTUALIZAR_SALDO] ?, ?', [$id_pedido, 1]);
						return;	//me voy para que no me cancele el pedido
					}
					
					$xxxxxxxx 		= new comunesController();
                	$xxxxxxxx->auditar(null,334, "aaaaaaa" ,"aaaaa\\payment",'{"user_id":"334","msg": "'. $url . " - nroTicket " . $nroTicket.'"}');	
					
					//se cargo correctamente en SAP		
					if($saldo["cod"] == 0 ){
						return array( 'error' => 0 , 'msg' => $response->getStatus(),  'pago' => (int)$pedidosCheckout[0]->id_tipo_pago, 'origen' => $request->ori );	
							
					}
					else{
							
						// No se pudo cargar el Saldo 							
						// TODO : Reintenar por CRON
													
						// anulo el pago
						$mensajeAnulacion = $this->anulacionDevolucionPago($response->getId());
						
						DB::table('decidir')->insertGetId([
							'id_decidir' =>  $response->getId(),
						   	'site_transaction_id' => $id_pedido,
						   	'payment_method_id' =>$response->getPayment_method_id(),
						   	'bin' => $response->getBin(),
						   	'amount' => $response->getAmount(),
						   	'currency' => $response->getCurrency(),
						   	'status' => 'cancel:'. $mensajeAnulacion,
						   	'date' => $response->getDate(),
							'negocio' => 'franquicia'
						]);
						$result = DB::select('EXEC dbo.[WEB_FRANQUICIAS_ACTUALIZAR_PEDIDO_ESTADO] ?, ?, ?', [$id_pedido, $estadoPedidoCancelado, Auth::user()->id]);

						$msg = 'SPSDecidirController - ejecucionDePago - Error Saldo - ' . $saldo["cod"].' '. $saldo["msg"] . ' monto:' .  $monto. ' pedido:' .  $id_pedido. ' - Se cancelo el pago, cancelacion: '. $mensajeAnulacion ;
					
						$this->errorSPSDecidir($request, "Error Respuest payment - cancelacion de pago", "ejecucionDePago", $msg );
						
						//le informamos al usuario
					    $this->pagoCanceladoMail($id_pedido);	
						
						return array( 'error' => 4 , 'msg' => 'Error al cargar el pago, contactanos',  'pago' => (int)$pedidosCheckout[0]->id_tipo_pago );	
					
					}
				}
				elseif( $response->getStatus() == self::SPSDECIDIR_REVISION ){
												
					$id = DB::table('decidir')->insertGetId([
						'id_decidir' => $response->getId(),
						'site_transaction_id' => $id_pedido,
						'payment_method_id' =>$response->getPayment_method_id(),
						'bin' => $response->getBin(),
						'amount' => $response->getAmount(),
						'currency' => $response->getCurrency(),
						'status' => $response->getStatus(),
						'date' => $response->getDate(),
						'negocio' => 'franquicia'
					]);
					
					$msg = 'SPSDecidirController - ejecucionDePago - en revision - ' . $saldo["cod"].' '. $saldo["msg"] . ' monto:' .  $monto. ' pedido:' .  $id_pedido;
				
					$this->errorSPSDecidir($request, "Respuest payment review", "ejecucionDePago", $msg );
					
					return array( 'error' => 2 , 'msg' => $response->getStatus(),  'pago' => (int)$pedidosCheckout[0]->id_tipo_pago);	
										
				}
				else{		
					$result = DB::select('EXEC dbo.[WEB_FRANQUICIAS_ACTUALIZAR_PEDIDO_ESTADO] ?, ?, ?', [$id_pedido, $estadoPedidoRechazado, Auth::user()->id]);				  
					return array( 'error'=> 2 , 'msg'=> $respuesta   );			  
				}	
				
			} catch(\Exception $e) {
				
				// echo("Error Respuest payment<br>"); 
			  
				// var_dump($e->getData());
				// die();
				// var_dump($e->getData()['validation_errors'][0]["param"].' '. $e->getData()['validation_errors'][0]["code"]);
				// echo "error";	
				// dd('corte exception', $e);
											
				$this->ejecucionDePagoErrorException($e, $id_pedido, $monto, $request);
				
			}

			//aca tenemos que ver el flag de actualizar saldo
			//$error_en_actualizar_saldo;
			//dd('sigue');
		}
		else {
			return array('error'=> 1 , 'msg'=> 'No se encuentra logueado.' );
		}	
	}
    public function franquiciasPagados(Request $request){
        
		$this->recuperoFranquicias($request);

        $chatbot = ParametroController::getParametro('CHATBOT_VISIBLE');
        $unificado = [];

        $objCom = new comunesController();
		$res_usr = $objCom->devolverPadreWS();
 		$NRO_CLIENTE = $res_usr->extradata->nroCliente;
		$RAZON_SOCIAL = $res_usr->extradata->razonSocial;

        $qsql = "exec dbo.[WEB_FRANQUICIAS_RECUPERAR_ENVIOS_PAGADOS] " . Auth::user()->id;
        $pagados = DB::select($qsql);
		$pagados = [];

		$sap = array_map(function($item) {
			return $item->tn;
		}, $pagados);

		$sap = implode(", ", $sap);
		// $test = DB::select('exec wcp_ecom.ecom.dbo.[WCP_SP_PIEZA_POSTAL_ESTADO] ?',['H2000000062AR, HC001265517AR'] );
		
		$todosLosSap = DB::select('exec wcp_ecom.ecom.dbo.[WCP_SP_PIEZA_POSTAL_ESTADO] ?',[$sap] );
		$pagados = [];
		
		$estadoMap = [];
		// Guardo los estados recuperados en mi lista de pagados
		// si hay un error, el estado guarda ???
		if(!empty($todosLosSap)){
			foreach ($todosLosSap as $item1) {
				$estadoMap[$item1->ncl_id] = $item1->ESTADO;
			}

			foreach ($pagados as $item2) {
				if (isset($estadoMap[$item2->tn])) {
					$item2->estado = $estadoMap[$item2->tn];
				} else {
					$item2->estado = "Desconocido";
				}
			}
		}else{
			CustomLogger::logError(200, "Error en la carga de los estados");

			foreach ($pagados as $item2) {
					$item2->estado = "???";
			}
		}
		// dd($pagados);
				// Iterar sobre cada elemento del array original
				$unificado = [];

		// Itera sobre cada elemento en $pagados
		// foreach ($pagados as $elemento) {
		//      $codigoSAP = $elemento->codigo_de_material_SAP;
		//     $cantidad = $elemento->cantidad;

		//      if (isset($unificado[$codigoSAP])) {
		//          $unificado[$codigoSAP]->cantidad += $cantidad;
		//     } else {
		//          $unificado[$codigoSAP] = (object) [
		//             'codigoSAP' => $codigoSAP,
		//             'cantidad' => $cantidad
		//         ];
		//     }
		// }
		// dd($pagados);
		// $qsql = "exec dbo.[WEB_FRANQUICIAS_RECUPERAR_SERVICIOS] ";
		// $results = DB::select($qsql);
		// foreach($results as $franquicia){
		//     foreach($unificado as $franquinciaPagado){
		//             if($franquicia->mat_sap == $franquinciaPagado->codigoSAP ){
		//                 $franquinciaPagado->producto = $franquicia->Producto;

		//              }
		//             }
		//     }
			// dd($unificado);
		
		// dd($pagados);
		$perPage =100 ; //20 Número de resultados por página 40
		$page = request()->get('page', 1); // Obtener el número de página actual de la solicitud
		$total = count($pagados);
		$pagina = new \Illuminate\Pagination\LengthAwarePaginator(
			collect($pagados)->forPage($page, $perPage), // Resultados de la página actual
			$total, // Total de elementos
			$perPage, // Número de elementos por página
			$page, // Número de página actual
			['path' => request()->url()] // Opciones adicionales
		);

		//     $perPage = 10; // Número de resultados por página
		// $page = request()->get('page', 1); // Obtener el número de página actual de la solicitud
		// $resultsPaginated = collect($results)->paginate($perPage, ['*'], 'page', $page);

     $franquicias = "exec dbo.[WEB_FRANQUICIAS_RECUPERAR_SERVICIOS] ";
     $franquicias = DB::select($franquicias);
	//  $franquicias = [];


     $franquiciasDesc = collect($franquicias);

      $franquiciasDesc = $franquiciasDesc->groupBy('Desc_Servicio');
	// $franquiciasDesc = [];

    	// dd($franquicias);

            return view('franquicias.pagados', [
            // 'chatbot' => $chatbot,
            'franquicias_pagados' => $pagados,
            'franquiciasDesc' => $franquiciasDesc,
            'pagina' => $pagina,
            'NRO_CLIENTE' => $NRO_CLIENTE,
            'RAZON_SOCIAL' => $RAZON_SOCIAL,
            'franquicias' => $franquicias,
			'modals' => $this->getModals("",array("size"=>"MIDDLE")),
            'franquicias_pagados_unificado' => $unificado
        ]);	
    }

    public function franquiciasPagadosFiltro(Request $request){
         $chatbot = ParametroController::getParametro('CHATBOT_VISIBLE');
        $unificado = [];
//         $fechaDesde = $request->fechaDesde;
// $tipoDeDato = gettype($fechaDesde);
// dd($tipoDeDato);
$detalle = $request->detalle;
$servicio = $request->servicio;
$seguimiento = $request->seguimiento;
            $fechaDesde = $this->formatearFecha($request->fechaDesde);
         $fechaHasta = $this->formatearFecha($request->fechaHasta);
         $pagados = DB::select('exec dbo.[WEB_FRANQUICIAS_RECUPERAR_ENVIOS_PAGADOS] ?, ?, ?, ?,?,?,?',  [Auth::user()->id,null,$fechaDesde,$fechaHasta,$seguimiento, $servicio, $detalle]);

 
		 $sap = array_map(function($item) {
			return $item->tn;
		}, $pagados);

		$sap = implode(", ", $sap);
		// $test = DB::select('exec wcp_ecom.ecom.dbo.[WCP_SP_PIEZA_POSTAL_ESTADO] ?',['H2000000062AR, HC001265517AR, 0000550536B0012280524165426634'] );
		$todosLosSap = DB::select('exec wcp_ecom.ecom.dbo.[WCP_SP_PIEZA_POSTAL_ESTADO] ?',[$sap] );
		
		$estadoMap = [];
		// Guardo los estados recuperados en mi lista de pagados
		// si hay un error, el estado guarda ???
		if(!empty($todosLosSap)){
			foreach ($todosLosSap as $item1) {
				$estadoMap[$item1->ncl_id] = $item1->ESTADO;
			}

			foreach ($pagados as $item2) {
				if (isset($estadoMap[$item2->tn])) {
					$item2->estado = $estadoMap[$item2->tn];
				} else {
					$item2->estado = "Desconocido";
				}
			}
		}else{
			CustomLogger::logError(200, "Error en la carga de los estados, llega vacío");

			foreach ($pagados as $item2) {
					$item2->estado = "???";
			}
		}
// dd($request->estado);
		if($request->estado){
			// Filtrar el array de objetos pagados
			$pagados = array_filter($pagados, function ($pagado) use ($request) {
				return $pagado->estado === $request->estado;
			});
		}
    $perPage = 100; // Número de resultados por página
    $page = request()->get('page', 1); // Obtener el número de página actual de la solicitud
    $total = count($pagados);
    $pagina = new \Illuminate\Pagination\LengthAwarePaginator(
        collect($pagados)->forPage($page, $perPage), // Resultados de la página actual
        $total, // Total de elementos
        $perPage, // Número de elementos por página
        $page, // Número de página actual
        ['path' => request()->url()] // Opciones adicionales
    );
    
    // dd($request->fechaDesde);
    // dd($pagados);
    $error = "";
    $html = $this->makeTableFranquiciasPagados($pagados,$chatbot,$pagina);
     return response()->json([
        'success' => true,
        'html' => $html,
        // 'error' => $error
    ]);
    // return view('franquicias.pagados_sub_tabla', [
    //         'chatbot' => $chatbot,
    //         'franquicias_pagados' => $pagados,
    //          'pagina' => $pagina,
    //         'franquicias_pagados_unificado' => $unificado
    //     ]);	
    }

    public function makeTableFranquiciasPagados($pagados,$chatbot,$pagina){
        return view('franquicias.pagados_sub_tabla', [
            // 'chatbot' => $chatbot,
            'franquicias_pagados' => $pagados,
             'pagina' => $pagina
         ])->render();;	
    }

    public function formatearFecha($fecha){
        if (is_null($fecha) || trim($fecha) === '') {
            return null;
        }
        $partes = explode('/', $fecha);
        $fechaReorganizada = $partes[1] . '/' . $partes[0] . '/' . $partes[2];
         return $fechaReorganizada;
    }

	public function cancelarFranquicia(Request $request){
		$usu_id = Auth::id();
		$msg = "";
		$error = 0;
		if(isset($usu_id)){

			// $objRepo = new EnviosRepositorioController();
			// $escancelable = $objRepo->esCancelable($request->tn);

 			$objCom = new comunesController();
			$ws = new WSController();

			$usuarioPadre = $objCom->devolverPadre();
			$idCliente = $usuarioPadre->extradata->nroCliente;
			$datos = array( 'idCliente' => $idCliente , 'tn' => $request->tn);			
			$url = WSController::getWS('cancelarEnvio');		
			$result = $ws->clientMetodPost($url, $datos);
			$resultArray = json_decode($result);
			if( (isset($resultArray->cod)) && (strtoupper($resultArray->cod) == '0') ){
				$msg = "El servicio ingresó al proceso de cancelación, el estado será actualizado en unos minutos.";// . $resultArray->msg;

			}else{
				$msg = "Se ha producido un error. Por favor, espere unos minutos para volver a intentar";
				$error = 1;
			}
			
			
		}else{
			$msg = "Error, inicie sesi&oacute;n nuevamente en el sistema";
			$error = 1;
		}
		echo '{"error":"'. $error .'","msg":"'. $msg .'"}';
		// dd($resultArray);

	}
	public function getModals($fade = "", $extradata = "")
	{
		$objCom = new comunesController();
		return $objCom->getModals($fade, $extradata);
	}


	public function ejecucionDePagoErrorException($e, $id_pedido, $monto, $request){
		
		$usu_id = Auth::user()->id;
		$user = Auth::user();
	
		if(!method_exists( $e , 'getData' )){
			
			$msg = 'SPSDecidirController - ejecucionDePago - Error Respuest paymen -   monto:' .  $monto. ' pedido:' .  $id_pedido; 
			
			$subj = "Error Respuest paymen ";
							
			$this->errorSPSDecidir($request, "Error Respuest payment", "ejecucionDePago", $msg );
			
			return array('error'=> 6 , 'msg'=> 'Error'  );
		}

		if(!isset( $e->getData()['validation_errors']) ){
			
			$msg = 'SPSDecidirController - ejecucionDePago - Error Respuest paymen -   monto:' .  $monto. ' pedido:' .  $id_pedido; 
			
			$subj = "Error Respuest paymen ";
							
			$this->errorSPSDecidir($request, "Error Respuest payment", "ejecucionDePago", $msg );
			
			return array('error'=> 6 , 'msg'=> 'Error'  );

		}

		//Error de datos tarjeta	
		if( $e->getData()['validation_errors'][0]["code"] == 'invalid_param'  ){

			$objCom = new comunesController();	
			$objCom->auditar($request,$usu_id, "created" , "SPSDecidirController\\". "Error Respuest payment" .' ",{" msg ":"' . "ejecucionDePago - datos de tarjeta invalidos" . '"}');
		
			return array('error'=> 3 , 'msg' => $e->getData()['validation_errors'][0]["param"]   ); 
		}	
		
		//envio repetido
		if( $e->getData()['validation_errors'][0]["code"] == 'repeated' && isset( $e->getData()['validation_errors']) ){
			
			 return array('error'=> 3 , 'msg'=> $e->getData()['validation_errors'][0]["param"].' '. $e->getData()['validation_errors'][0]["code"]  );
			
		}else{

			$msg = 'SPSDecidirController - ejecucionDePago - Error Respuest paymen - ' . $e->getData()['validation_errors'][0]["param"].' '. $e->getData()['validation_errors'][0]["code"] . ' monto:' .  $monto;
			
			$subj = "Error Respuest paymen";
							
			$this->errorSPSDecidir($request, "Error Respuest payment", "ejecucionDePago", $msg );
				
		}	
}


/**
 * Anulación del pago en Decidir 
 */
public function anulacionDevolucionPago($id_pago){

		$ambient = $this->ambiente;

		$keys_data = array( 'public_key' => $this->public_key,
							'private_key' => $this->private_key);

		$connector = new \Decidir\Connector($keys_data, $ambient);

		$data = array();
		$response = $connector->payment()->Refund( $data, $id_pago ); //es el id de la operacion de compra
		
		return $response->getStatus();
}	


/**
 * errorSPSDecidir envia email y guarda en auditar en caso de error
 *
 * metodo = metodo
 * comp = bloque de error o componente
 */
public function errorSPSDecidir( $request ,$comp = '', $metodo='', $msg = '' ){
	
		$usu_id = Auth::user()->id;
		$user = Auth::user();
		
		if( $msg == '' ){
			$msg = 'SPSDecidirController - ejecucionDePago - Error al obtener ' . $comp ;							
		}
		$subj = "Error al obtener " . $comp ;																	
		// $email = ParametroController::getParametro('MAIL_ERROR');	
		// $email_CC = ParametroController::getParametro('MAIL_ERROR_CC');	 	
		$msgLog = 'SPSDecidirController - ejecucionDePago - Error al obtener ';
							
		//mando mails 
		CustomLogger::logError(69, $msgLog);
		//\Mail::to( $email )->cc( $email_CC )->send(new ErrorMail($user, $msg, $subj));							
		
		$objCom = new comunesController();	
		$objCom->auditar($request,$usu_id, "created" , "SPSDecidirController\\". $metodo .' ",{" msg ":"' . $msg . '"}');

}


/**
 * Pago cancelado envio de email al usuario
 *
 */
public function pagoCanceladoMail( $id ){
	
		$user = Auth::user();				
		$cc = new comunesController(); $cc = $cc->obtenerEmail(); // add kb-128
		$msgLog = "error";									
		//mando mails 
		CustomLogger::logError(74, $msgLog);
		\Mail::to( $cc )->send(new PagoCanceladoMail($user , $id)); // kb-128, replace Auth::user()->email por $cc
		
}
public function asistencia(Request $request)
{
	$objCom = new comunesController();
	$res_usr = $objCom->devolverPadreWS();
	$NRO_CLIENTE = $res_usr->extradata->nroCliente;
	$RAZON_SOCIAL = $res_usr->extradata->razonSocial;

	$chatbot = ParametroController::getParametro('CHATBOT_VISIBLE');

	return view('franquicias.capacitaciones_y_asistencia.capacitaciones_y_asistencia', [
		// 'chatbot' => $chatbot,
		'request' => $request,
		'NRO_CLIENTE' => $NRO_CLIENTE,
		'RAZON_SOCIAL' => $RAZON_SOCIAL,
	]);
}
public function detallesFacturacion(Request $request) {
    try {
        $objCom = new comunesController();
        $res_usr = $objCom->devolverPadreWS();
        $NRO_CLIENTE = $res_usr->extradata->nroCliente;
        $RAZON_SOCIAL = $res_usr->extradata->razonSocial;

        $franquiciaConsultaActual = DB::select('exec wcp_ecom.ecom.dbo.[JB_SP_LISTAR_PEDIDO_SAP_FRANQUICIA] ?', [$NRO_CLIENTE]);
        $subtotalCantidad = 0;

        foreach ($franquiciaConsultaActual as $item) {
            $subtotalCantidad += $item->CANTIDAD;
        }

        $chatbot = ParametroController::getParametro('CHATBOT_VISIBLE');

        return view('franquicias.detalles-facturacion', [
            'chatbot' => $chatbot,
            'request' => $request,
            'NRO_CLIENTE' => $NRO_CLIENTE,
            'RAZON_SOCIAL' => $RAZON_SOCIAL,
            'franquiciaConsultaActual' => $franquiciaConsultaActual,
            'subtotalCantidad' => $subtotalCantidad,
        ]);
    } catch (\Exception $e) {
        $msg = 'Error al obtener lo acumulado del mes actual: ' . $e->getMessage();

        // Loguear el error en el logger personalizado
        CustomLogger::logError(112, $msg);

        return response()->json(['error' => $msg], 500);
    }
}

	public function detallesFacturacionActual(Request $request){
		$objCom = new comunesController();
		$res_usr = $objCom->devolverPadreWS();
		$NRO_CLIENTE = $res_usr->extradata->nroCliente;
		$RAZON_SOCIAL = $res_usr->extradata->razonSocial;

		$chatbot = ParametroController::getParametro('CHATBOT_VISIBLE');
		return view('franquicias.detalles-facturacion-actual', [
			'chatbot' => $chatbot,
			'request' => $request,
			'NRO_CLIENTE' => $NRO_CLIENTE,
			'RAZON_SOCIAL' => $RAZON_SOCIAL
		]);
	}

	public function obtenerPedidos(Request $request)
{
    $objCom = new comunesController();
    $res_usr = $objCom->devolverPadreWS();
    $NRO_CLIENTE = $res_usr->extradata->nroCliente;
    $RAZON_SOCIAL = $res_usr->extradata->razonSocial;

    $fechaDesde = $request->input('mdesde');
    $fechaHasta = $request->input('mhasta');

    $username = ParametroController::getParametro('USR_CUPONES');
    $password = ParametroController::getParametro('PWD_CUPONES');
    $passresuelta = ParametroController::encrypt_decrypt('decrypt', $password) ?: $password;

    $url = ParametroController::getParametro('URL_Pedidos_Facturacion');

    $soapBody = '
    <soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/" xmlns:urn="urn:correoargentino.com:PedidosCompras">
        <soapenv:Header/>
        <soapenv:Body>
            <urn:MT_PedidosCompras_MiCorreo_Req>
                <Pedidos>
                    <FechaDesde>' . $fechaDesde . '</FechaDesde>
                    <FechaHasta>' . $fechaHasta . '</FechaHasta>
                    <NroCliente>' . $NRO_CLIENTE . '</NroCliente>
                </Pedidos>
            </urn:MT_PedidosCompras_MiCorreo_Req>
        </soapenv:Body>
    </soapenv:Envelope>';

    $client = new Client();

    try {
        $response = $client->post($url, [
            'auth' => [$username, $passresuelta],
            'headers' => [
                'Content-Type' => 'text/xml; charset=utf-8',
                'Content-Length' => strlen($soapBody),
            ],
            'body' => $soapBody,
        ]);

        $responseBody = $response->getBody()->getContents();
        $datosPedidos = [];
        preg_match_all('/<Pedidos>(.*?)<\/Pedidos>/', $responseBody, $matches);
        
        foreach ($matches[1] as $pedidoXml) {
            $pedido = $this->extraerValorXML($pedidoXml, 'Pedido');
            $total = $this->extraerValorXML($pedidoXml, 'Total');
            $fecha = $this->extraerValorXML($pedidoXml, 'Fecha');

            if ($pedido && $total && $fecha) {
                $fechadocFormateada = DateTime::createFromFormat('Ymd', $fecha)->format('d/m/Y');
                
                $datosPedidos[$pedido] = [
                    'pedido' => $pedido,
                    'fecha' => $fechadocFormateada,
                    'monto' => $total,
                    'tiene_documento' => false,
                    'documentobase64' => null,
                ];
            }
        }

        return response()->json(['datosPedidos' => array_values($datosPedidos)]);
    } catch (\Exception $e) {
        $msg = 'Error al obtener los pedidos anteriores: ' . $e->getMessage();
    
		CustomLogger::logError(110, $msg);
		
		return response()->json(['error' => $msg], 500);
    }
}

public function descargarDocumento(Request $request, $pedidoId)
{
    $objCom = new comunesController();
    $res_usr = $objCom->devolverPadreWS();
    $NRO_CLIENTE = $res_usr->extradata->nroCliente;

    $username = ParametroController::getParametro('USR_CUPONES');
    $password = ParametroController::getParametro('PWD_CUPONES');
    $passresuelta = ParametroController::encrypt_decrypt('decrypt', $password) ?: $password;

    $urlDoc = ParametroController::getParametro('URL_Pedidos_DocFacturacion');
    $client = new Client();

    $soapBodyDoc = '<soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/" xmlns:urn="urn:correoargentino.com:DocPedidosCompras">
        <soapenv:Header/>
        <soapenv:Body>
            <urn:MT_DocPedidosCompras_MiCorreo_Req>
                <Documentos>
                    <Cliente>' . $NRO_CLIENTE . '</Cliente>
                    <Pedido>' . $pedidoId . '</Pedido>
                </Documentos>
            </urn:MT_DocPedidosCompras_MiCorreo_Req>
        </soapenv:Body>
    </soapenv:Envelope>';

    try {
        $responseDoc = $client->post($urlDoc, [
            'auth' => [$username, $passresuelta],
            'headers' => [
                'Content-Type' => 'text/xml; charset=utf-8',
                'Content-Length' => strlen($soapBodyDoc),
            ],
            'body' => $soapBodyDoc,
        ]);

        $responseDocBody = $responseDoc->getBody()->getContents();
        preg_match_all('/<Documentos>(.*?)<\/Documentos>/', $responseDocBody, $docMatches);

        foreach ($docMatches[1] as $documentoXml) {
            $pedidodoc = $this->extraerValorXML($documentoXml, 'Pedido');
            $doc = $this->extraerValorXML($documentoXml, 'DocumentoBase64');

            if ($pedidodoc && $doc) {
                return response()->json(['documentobase64' => $doc]);
            }
        }

        return response()->json(['error' => 'Documento no encontrado'], 404);
    } catch (\Exception $e) {
        $msg = 'Error al obtener el documento: ' . $e->getMessage();
    
    	CustomLogger::logError(111, $msg);
    
    	return response()->json(['error' => $msg], 500);
    }
}
	
	private function extraerValorXML($xml, $etiqueta) {
		$pattern = '/<' . $etiqueta . '>(.*?)<\/' . $etiqueta . '>/';
		preg_match($pattern, $xml, $matches);
		return $matches[1] ?? '';
	}
}
