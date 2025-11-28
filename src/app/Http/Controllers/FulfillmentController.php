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
use App\BolsaVolumenConstante;
use stdClass;
use App\Mail\PagoRecibidoMail;
use GuzzleHttp\Client;
use Illuminate\Pagination\LengthAwarePaginator;
use DOMDocument;
use Carbon\Carbon;
use Symfony\Component\Finder\Iterator\CustomFilterIterator;

class FulfillmentController extends Controller
{
    const SPSDECIDIR_APROBADA = 'approved';
    const SPSDECIDIR_RECHAZADA = 'rejected';
    const SPSDECIDIR_REVISION = 'review';
    private static $datosGlobales = null;

    private $sandbox;
    private $public_key;
    private $private_key;
    private $clienteId;
    private $ambiente;
    private $todosLosSku;

    public function __construct()
    {
        $this->todosLosSku = [];

        $this->middleware('auth');
        $this->sandbox = ParametroController::getParametro('WEB_SPSDECIDIR_URL_SANDBOX');
        $this->public_key = ParametroController::getParametro('WEB_SPSDECIDIR_PUBLIC_KEY');
        $this->private_key = ParametroController::getParametro('WEB_SPSDECIDIR_PRIVATE_KEY');
        $this->clienteId = ParametroController::getParametro('WEB_SPS_DECIDIR_NRO_COMERCIO');
        $this->ambiente = ParametroController::getParametro('WEB_SPSDECIDIR_AMBIENTE');
    }
    public function cargaSKU(Request $request, $pagina = 1)
    {
        $objCom = new comunesController();
        $res_usr = $objCom->devolverPadreWS();

        $user = Auth::user();

        // Datos combo select
        $comboBase = DB::select("EXEC WEB_OBTENER_UNIDADES ?, ?, ?", ['BASE', null, null]);
        $comboPeso = DB::select("EXEC WEB_OBTENER_UNIDADES ?, ?, ?", ['PESO', null, null]);
        $comboVolumen = DB::select("EXEC WEB_OBTENER_UNIDADES ?, ?, ?", ['VOLUMEN', null, null]);

        $activacion = DatosAdicionales::datosAdicionales($user->id);
        $fulfillment = $activacion->FullFilment ?? null;
        $NRO_CLIENTE = $res_usr->extradata->nroCliente;

        $tamano_pagina = 10; // Tamaño de la página
        $accion = 'CONSULTA';
        $materialesSAP = $this->cMaterial('C', $NRO_CLIENTE);

        // dd($materialesSAP);

        $stockDisponiblePorSku = [];
        foreach ($materialesSAP as $item) {
            $sku = strtolower(trim($item['sku']));
            $disponible = floatval(str_replace(',', '.', $item['disponible']));
            $stockDisponiblePorSku[$sku] = $disponible;
        }

        $result = DB::select('EXEC SP_WEB_SKU_AMC @accion = ?, @cliente = ?, @pagina = ?, @tamano_pagina = ?', [
            $accion,
            $NRO_CLIENTE,
            $pagina,
            $tamano_pagina
        ]);

        foreach ($result as $item) {
            $skuResult = strtolower(trim($item->sku));
            if (isset($stockDisponiblePorSku[$skuResult]) && $stockDisponiblePorSku[$skuResult] > 0) {
                $accion = 'MODIFICACION';
                $validado = 1;
                DB::statement(
                    'EXEC SP_WEB_SKU_AMC @accion = ?, @cliente = ?, @sku = ?, @validado = ?, @pagina = ?, @tamano_pagina = ?',
                    [
                        $accion,
                        $NRO_CLIENTE,
                        $skuResult,
                        $validado,
                        $pagina,
                        $tamano_pagina
                    ]
                );
            }
        }

        $accion = 'CONSULTA';
        $resultActualizado = DB::select('EXEC SP_WEB_SKU_AMC @accion = ?, @cliente = ?, @pagina = ?, @tamano_pagina = ?', [
            $accion,
            $NRO_CLIENTE,
            $pagina,
            $tamano_pagina
        ]);

        //  dd($resultActualizado);

        $total_registros = isset($resultActualizado[0]->total_registros) ? $resultActualizado[0]->total_registros : 0;

        $paginador = new LengthAwarePaginator(
            $resultActualizado,
            $total_registros,
            $tamano_pagina,
            $pagina,
            ['path' => url()->current()]
        );
        // dd($paginador);

        return view('fulfillment.alta_sku', [
            'datos_sku' => $resultActualizado,
            'paginador' => $paginador,
            'activador' => $fulfillment,
            'comboBase' => $comboBase,
            'comboPeso' => $comboPeso,
            'comboVolumen' => $comboVolumen
        ]);
    }

    public function editarSKU(Request $request, $sku)
    {
        $objCom = new comunesController();
        $res_usr = $objCom->devolverPadreWS();
        $NRO_CLIENTE = $res_usr->extradata->nroCliente;
        $user = Auth::user();
        $activacion = DatosAdicionales::datosAdicionales($user->id);
        $fulfillment = $activacion->FullFilment ?? null;
        // dd($request->all());

        $fields = ['peso_neto', 'largo', 'ancho', 'alto', 'volumen', 'precio'];
        $input = $request->all();
        foreach ($fields as $f) {
            if (!isset($input[$f]))
                continue;
            $v = trim((string) $input[$f]);

            if ($v === '') {
                $input[$f] = $v;
                continue;
            }

            if (strpos($v, ',') !== false) {
                $v = str_replace('.', '', $v);
                $v = str_replace(',', '.', $v);
            }
            $input[$f] = $v;
        }
        $request->merge($input);

        $validated = Validator::make($request->all(), [
            'descripcion_del_material' => 'required',
            'unidad_de_medida_base' => 'required',
            'unidad_de_peso' => 'required',
            'peso_neto' => 'required|numeric',
            'largo' => 'required|regex:/^\d{1,10}(\.\d{1,2})?$/',
            'ancho' => 'required|regex:/^\d{1,10}(\.\d{1,2})?$/',
            'alto' => 'required|regex:/^\d{1,10}(\.\d{1,2})?$/',
            'volumen' => 'required|regex:/^\d{1,10}(\.\d{1,2})?$/',
            'unidad_volumen' => 'required',
            // 'lote' => 'nullable|boolean',
            // 'tiene_fecha_caducidad' => 'nullable|boolean',
            // 'serie' => 'nullable|boolean',
            // 'caja_propia' => '',
            'precio' => 'required|regex:/^\d{1,10}(\.\d{1,2})?$/',
        ], [
            'descripcion_del_material.required' => 'La Descripción del material es obligatorio.',
            'unidad_de_medida_base.required' => 'La Unidad de medida base es obligatorio.',
            'unidad_de_peso.required' => 'La Unidad de peso es obligatorio.',
            'peso_neto.required' => 'El Peso neto es obligatorio.',
            'peso_neto.numeric' => 'El Peso neto debe ser un número.',
            'largo.required' => 'El Largo es obligatorio.',
            'largo.regex' => 'El Largo debe ser un número.',
            'ancho.required' => 'El Ancho es obligatorio.',
            'ancho.regex' => 'El Ancho debe ser un número.',
            'alto.required' => 'El Alto es obligatorio.',
            'alto.regex' => 'El Alto debe ser un número.',
            'volumen.required' => 'El Volumen es obligatorio.',
            'volumen.regex' => 'El Volumen debe ser un número.',
            'unidad_volumen.required' => 'La Unidad volumen es obligatorio.',
            'precio.required' => 'El Precio es obligatorio.',
            'precio.numeric' => 'El Precio debe ser un número.',
        ]);
        if ($validated->fails()) {
            return redirect('/fulfillment/sku-alta')->withErrors($validated)->withInput();
        }
        $accion = "MODIFICACION";
        $ean = $request->input('codigo_de_ean');
        $descripcion_del_material = $request->input('descripcion_del_material');
        $unidad_de_medida_base = $request->input('unidad_de_medida_base');
        $unidad_de_peso = $request->input('unidad_de_peso');
        $peso_neto = $request->input('peso_neto');
        $largo = $request->input('largo');
        $ancho = $request->input('ancho');
        $alto = $request->input('alto');
        $volumen = $request->input('volumen');
        $unidad_volumen = $request->input('unidad_volumen');
        $serie = $request->input('serie', 0);
        $tiene_fecha_caducidad = $request->input('tiene_fecha_caducidad', 0);
        $lote = $request->input('lote', 0);
        // $caja_propia              = $request->input('caja_propia');
        $precio = $request->input('precio');

        $unidad_de_medida_base_name = DB::select("EXEC WEB_OBTENER_UNIDADES ?, ?, ?", ['BASE', null, $unidad_de_medida_base]);
        $unidad_de_medida_base_name_value = $unidad_de_medida_base_name[0]->unidad_medida;
        $unidad_de_peso_name = DB::select("EXEC WEB_OBTENER_UNIDADES ?, ?, ?", ['PESO', null, $unidad_de_peso]);
        $unidad_de_peso_name_value = $unidad_de_peso_name[0]->unidad_medida;
        $unidad_volumen_name = DB::select("EXEC WEB_OBTENER_UNIDADES ?, ?, ?", ['VOLUMEN', null, $unidad_volumen]);
        $unidad_volumen_name_value = $unidad_volumen_name[0]->unidad_medida;
        $caja_propia = 'X';

        try {
            $response = $this->editarMaterial(
                'M',
                $NRO_CLIENTE,
                $sku,
                $ean,
                $unidad_de_medida_base_name_value,
                $unidad_de_peso_name_value,
                $peso_neto,
                $volumen,
                $unidad_volumen_name_value,
                $caja_propia,
                $precio
            );
            // $response = "<SOAP:Envelope xmlns:SOAP='http://schemas.xmlsoap.org/soap/envelope/'><SOAP:Header/><SOAP:Body xmlns:urn='urn:correoargentino.com:MiCorreo:AltaMaterial'><ns0:MT_AltaMaterial_Fullfillment_Res xmlns:ns0='urn:correoargentino.com:MiCorreo:AltaMaterial'><Material><sku>225-Prueba</sku><materialSAP>550659-$sku</materialSAP><estado>E</estado><observaciones>Material: 225-Prueba  Unidad de Peso no existe: 12</observaciones></Material><Material><sku>$sku</sku><materialSAP>550659-225-PRUEBA</materialSAP><estado>E</estado><observaciones>Material: $sku - No es posible modificar el Material. </observaciones></Material></ns0:MT_AltaMaterial_Fullfillment_Res></SOAP:Body></SOAP:Envelope>";
            $valorMaterial = $this->extraerValorXML($response, 'Material');

            if (empty($valorMaterial)) {
                CustomLogger::logError(143, 'Error SAP retorna vacío.');
                // return back()->with('error', 'Error en la respuesta de SAP.');
                return response()->json([
                    'success' => false,
                    'error' => 'Error en la respuesta de SAP.',
                    'message' => 'Error en la respuesta de SAP.'
                ]);
            }

            $estado = $this->extraerValorXML($response, 'estado');
            $observaciones = $this->extraerValorXML($response, 'observaciones');

            if ($estado != 'S') {
                CustomLogger::logError(141, $observaciones);
                // return back()->with('error', $observaciones);
                return response()->json([
                    'success' => false,
                    'error' => $observaciones,
                    'message' => $observaciones
                ]);
            }
        } catch (\Exception $e) {
            CustomLogger::logError(140, 'Error al procesar la solicitud SAP: ' . $e->getMessage());
            // return back()->with('error', 'Hubo un error al procesar la solicitud.');
            return response()->json([
                'success' => false,
                'error' => 'Hubo un error al procesar la solicitud.',
                'message' => 'Hubo un error al procesar la solicitud.'
            ]);
        }
        try {
            // dd($peso_neto, $unidad_de_peso);
            $result = DB::select("EXEC SP_WEB_SKU_AMC ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?", [
                $accion,
                $NRO_CLIENTE,
                $sku,
                $ean,
                $descripcion_del_material,
                $unidad_de_medida_base,
                $unidad_de_peso,
                $peso_neto,
                $alto,
                $ancho,
                $largo,
                $volumen,
                $unidad_volumen,
                $lote,
                1, // caja propia
                $tiene_fecha_caducidad,
                $serie,
                1, // habilitado
                $precio,
                'test', // codigo_de_material_SAP
                1, // libre_disponibilidad
                1, // reservado
                'ALM001', // almacen
                null // validado
            ]);
            // $this->altaMaterial('A', $NRO_CLIENTE, $codigo_de_material, $codigo_de_ean, $descripcion_del_material, $unidad_de_medida_base, $unidad_de_peso, $peso_neto, $volumen, $unidad_volumen, $precio);

            $accion = "CONSULTA";
            $result = DB::select("EXEC SP_WEB_SKU_AMC ?, ?", [
                $accion,
                $NRO_CLIENTE,
            ]);
            // return redirect()->back()
            // ->with('success', 'SKU modificado correctamente')
            // ->with('datos_sku', $result)
            // ->with('activador', $fulfillment);
            return response()->json([
                'success' => true,
                'message' => 'SKU modificado correctamente',
                'datos_sku' => $result,
                'activador' => $fulfillment
            ]);
        } catch (\Illuminate\Database\QueryException $e) {


            $accion = "CONSULTA";
            $result = DB::select("EXEC SP_WEB_SKU_AMC ?, ?", [
                $accion,
                $NRO_CLIENTE,
            ]);
            // Verifica si el error es el que indica que el SKU ya existe
            // if (strpos($e->getMessage(), 'El SKU ya existe para el cliente especificado') !== false) {
            //     // return redirect()->back()
            //     //     ->withInput()
            //     //     ->with('error', 'El SKU ya existe para este cliente.')
            //     //     ->with('datos_sku', $result)
            //     //     ->with('activador', $fulfillment);
            //     return response()->json([
            //         'success' => false,
            //         'message' => 'El SKU ya existe para este cliente.',
            //         'datos_sku' => $result,
            //         'activador' => $fulfillment
            //     ]);
            // }
            $errorPatterns = [
    'El SKU ya existe para el cliente especificado' => 'El SKU ya existe para este cliente.',
    'El EAN ya existe para el cliente especificado' => 'El EAN ya existe para este cliente.'
];

foreach ($errorPatterns as $pattern => $userMessage) {
    if (strpos($e->getMessage(), $pattern) !== false) {
        return redirect('/fulfillment/sku-alta')
            ->withInput()
            ->with('error', $userMessage)
            ->with('datos_sku', $result)
            ->with('activador', $fulfillment);
    }
}


            CustomLogger::logError(175, 'Error en la base de datos: ' . $e->getMessage());
            // return redirect()->back()
            //     ->withInput()
            //     ->with('error', 'Hubo un error al procesar el SKU. Inténtelo nuevamente.')
            //     ->with('datos_sku', $result)
            //     ->with('activador', $fulfillment);
            return response()->json([
                'success' => false,
                'message' => 'Hubo un error al procesar el SKU. Inténtelo nuevamente.',
                'datos_sku' => $result,
                'activador' => $fulfillment
            ]);
        }
    }
    public function altaSKU(Request $request)
    {
        $objCom = new comunesController();
        $res_usr = $objCom->devolverPadreWS();
        $NRO_CLIENTE = $res_usr->extradata->nroCliente;
        $RAZON_SOCIAL = $res_usr->extradata->razonSocial;
        $user = Auth::user();
        $activacion = DatosAdicionales::datosAdicionales($user->id);
        $fulfillment = $activacion->FullFilment ?? null;
        // dd($request->all());
        $chatbot = ParametroController::getParametro('CHATBOT_VISIBLE');
        $id_user = Auth::id();


        $fields = ['peso_neto', 'largo', 'ancho', 'alto', 'volumen', 'precio'];
        $input = $request->all();
        foreach ($fields as $f) {
            if (!isset($input[$f]))
                continue;
            $v = trim((string) $input[$f]);

            if ($v === '') {
                $input[$f] = $v;
                continue;
            }

            if (strpos($v, ',') !== false) {
                $v = str_replace('.', '', $v);
                $v = str_replace(',', '.', $v);
            }
            $input[$f] = $v;
        }
        $request->merge($input);

        $validated = Validator::make($request->all(), [
            'codigo_de_material' => 'required',
            'descripcion_del_material' => 'required',
            'unidad_de_medida_base' => 'required',
            'unidad_de_peso' => 'required',
            'peso_neto' => 'required|numeric',
            'largo' => 'required|regex:/^\d{1,10}(\.\d{1,2})?$/',
            'ancho' => 'required|regex:/^\d{1,10}(\.\d{1,2})?$/',
            'alto' => 'required|regex:/^\d{1,10}(\.\d{1,2})?$/',
            'volumen' => 'required|regex:/^\d{1,10}(\.\d{1,2})?$/',
            'unidad_volumen' => 'required',
            // 'lote' => 'nullable|boolean',
            // 'tiene_fecha_caducidad' => 'nullable|boolean',
            // 'serie' => 'nullable|boolean',
            // 'caja_propia' => '',
            'precio' => 'required|regex:/^\d{1,21}(\.\d{1,2})?$/',
        ], [
            'codigo_de_material.required' => 'El Código de material (SKU) es obligatorio.',
            'descripcion_del_material.required' => 'La Descripción del material es obligatorio.',
            'unidad_de_medida_base.required' => 'La Unidad de medida base es obligatorio.',
            'unidad_de_peso.required' => 'La Unidad de peso es obligatorio.',
            'peso_neto.required' => 'El Peso neto es obligatorio.',
            'peso_neto.numeric' => 'El Peso neto debe ser un número.',
            'largo.required' => 'El Largo es obligatorio.',
            'largo.regex' => 'El Largo debe ser un número.',
            'ancho.required' => 'El Ancho es obligatorio.',
            'ancho.regex' => 'El Ancho debe ser un número.',
            'alto.required' => 'El Alto es obligatorio.',
            'alto.regex' => 'El Alto debe ser un número.',
            'volumen.required' => 'El Volumen es obligatorio.',
            'volumen.regex' => 'El Volumen debe ser un número.',
            'unidad_volumen.required' => 'La Unidad volumen es obligatorio.',
            'precio.required' => 'El Precio es obligatorio.',
            'precio.numeric' => 'El Precio debe ser un número.',
        ]);
        if ($validated->fails()) {
            return redirect('/fulfillment/sku-alta')->withErrors($validated)->withInput();
        }
        $accion = "ALTA";
        $validado = 0;
        $codigo_de_material = $request->input('codigo_de_material');
        $codigo_de_ean = $request->input('codigo_de_ean');
        // dd($codigo_de_material);
        $accion = "ALTA";
        $validado = 0;
        $codigo_de_material = $request->input('codigo_de_material');
        $codigo_de_ean = $request->input('codigo_de_ean');
        // dd($codigo_de_material);
        $descripcion_del_material = $request->input('descripcion_del_material');
        $unidad_de_medida_base = $request->input('unidad_de_medida_base');
        $unidad_de_peso = $request->input('unidad_de_peso');
        $peso_neto = $request->input('peso_neto');
        // dd($peso_neto);
        // // conversion a gramos obligada
        // if ($unidad_de_peso == 2) {
        //     $peso_neto = $peso_neto * 1000;
        //     $unidad_de_peso = 1; // Siempre guardamos en gramos
        // }
        $largo = $request->input('largo');
        $ancho = $request->input('ancho');
        $alto = $request->input('alto');
        $volumen = $request->input('volumen');
        $unidad_volumen = $request->input('unidad_volumen');
        $serie = $request->has('serie') ? 1 : 0;
        $tiene_fecha_caducidad = $request->has('tiene_fecha_caducidad') ? 1 : 0;
        $lote = 1;
        // $caja_propia              = $request->input('caja_propia');
        $precio = $request->input('precio');
        // dd($precio);
        $unidad_de_medida_base_name = DB::select("EXEC WEB_OBTENER_UNIDADES ?, ?, ?", ['BASE', null, $unidad_de_medida_base]);
        $unidad_de_medida_base_name_value = $unidad_de_medida_base_name[0]->unidad_medida;
        $unidad_de_peso_name = DB::select("EXEC WEB_OBTENER_UNIDADES ?, ?, ?", ['PESO', null, $unidad_de_peso]);
        $unidad_de_peso_name_value = $unidad_de_peso_name[0]->unidad_medida;
        $unidad_volumen_name = DB::select("EXEC WEB_OBTENER_UNIDADES ?, ?, ?", ['VOLUMEN', null, $unidad_volumen]);
        $unidad_volumen_name_value = $unidad_volumen_name[0]->unidad_medida;

        // SAP
        $caja_propia = 'X';
        try {
            $response = $this->altaMaterial('A', $NRO_CLIENTE, $codigo_de_material, $codigo_de_ean, $descripcion_del_material, $unidad_de_medida_base_name_value, $unidad_de_peso_name_value, $peso_neto, $volumen, $unidad_volumen_name_value, $lote, $caja_propia, $serie, $precio);
            // dd($response);
            if (empty($response)) {
                CustomLogger::logError(143, 'Error SAP retorna vacío.');
                return back()->with('error', 'Error en la respuesta de SAP.');
            }
            $estado = $this->extraerValorXML($response, 'estado');
            $observaciones = $this->extraerValorXML($response, 'observaciones');

            if ($estado != 'S') {
                CustomLogger::logError(141, $observaciones);
                return back()->with('error', $observaciones);
            }
        } catch (\Exception $e) {
            CustomLogger::logError(140, 'Error al procesar la solicitud SAP: ' . $e->getMessage());
            return back()->with('error', 'Hubo un error al procesar la solicitud.');
        }
        try {
            // dd($peso_neto);
            $result = DB::select("EXEC SP_WEB_SKU_AMC ?,?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?", [
                $accion,
                $NRO_CLIENTE,
                $codigo_de_material,
                $codigo_de_ean,
                $descripcion_del_material,
                $unidad_de_medida_base,
                $unidad_de_peso,
                $peso_neto,
                $alto,
                $ancho,
                $largo,
                $volumen,
                $unidad_volumen,
                $lote,
                1, // caja propia
                $tiene_fecha_caducidad,
                $serie,
                1, // habilitado
                $precio,
                'test', // codigo_de_material_SAP
                1, // libre_disponibilidad
                1, // reservado
                'ALM001', // almacen
                $validado  //validado
            ]);

            $accion = "CONSULTA";
            $result = DB::select("EXEC SP_WEB_SKU_AMC ?, ?", [
                $accion,
                $NRO_CLIENTE,
            ]);
            // dd($observaciones);
            return redirect('/fulfillment/sku-alta')
                ->with('success', $observaciones)
                ->with('datos_sku', $result)
                ->with('activador', $fulfillment);
        } catch (\Illuminate\Database\QueryException $e) {
            $accion = "CONSULTA";
            $result = DB::select("EXEC SP_WEB_SKU_AMC ?, ?", [
                $accion,
                $NRO_CLIENTE,
            ]);
            // Verifica si el error es el que indica que el SKU ya existe
            // if (strpos($e->getMessage(), 'El SKU ya existe para el cliente especificado') !== false) {
            //     return redirect('/fulfillment/sku-alta')
            //         ->withInput()
            //         ->with('error', 'El SKU ya existe para este cliente.')
            //         ->with('datos_sku', $result)
            //         ->with('activador', $fulfillment);
            // }
$errorPatterns = [
    'El SKU ya existe para el cliente especificado' => 'El SKU ya existe para este cliente.',
    'El EAN ya existe para el cliente especificado' => 'El EAN ya existe para este cliente.'
];

foreach ($errorPatterns as $pattern => $userMessage) {
    if (strpos($e->getMessage(), $pattern) !== false) {
        return redirect('/fulfillment/sku-alta')
            ->withInput()
            ->with('error', $userMessage)
            ->with('datos_sku', $result)
            ->with('activador', $fulfillment);
    }
}
            CustomLogger::logError(142, 'Error al insertar SKU en la base de datos: ' . $e->getMessage());
            return redirect('/fulfillment/sku-alta')
                ->withInput()
                ->with('error', 'Hubo un error al procesar el SKU. Inténtelo nuevamente.')
                ->with('datos_sku', $result)
                ->with('activador', $fulfillment);
        }
        /*         } catch (\Illuminate\Database\QueryException $e) {
            \Log::error('Error al insertar SKU en la base de datos: ' . $e->getMessage());
            dd($e->getMessage()); 
        } */
    }

    public function bajaSKU(Request $request, $sku)
    {
        //dd($request, $sku);
        try {
            $objCom = new comunesController();
            $res_usr = $objCom->devolverPadreWS();
            $NRO_CLIENTE = $res_usr->extradata->nroCliente;
            $user = Auth::user();
            $activacion = DatosAdicionales::datosAdicionales($user->id);
            $fulfillment = $activacion->FullFilment ?? null;

            $habilitado = $request->input('habilitado');
            $accion = 'BAJA';
            $accionSap = '';

            $accionSap = $habilitado ? 'B' : 'H';


            $response = $this->bajaMaterial($accionSap, $NRO_CLIENTE, $sku);
            if (empty($response)) {
                CustomLogger::logError(143, 'Error SAP retorna vacío.');
                // return back()->with('error', 'Error en la respuesta de SAP.');
                return response()->json([
                    'success' => false,
                    'error' => 'Error en la respuesta de SAP.',
                ]);
            }

            $estado = $this->extraerValorXML($response, 'estado');
            $observaciones = $this->extraerValorXML($response, 'observaciones');

            if ($estado != 'S' && $accionSap !== 'H') {
                CustomLogger::logError(141, $observaciones);
                // return back()->with('error', $observaciones);
                return response()->json([
                    'success' => false,
                    'error' => $observaciones,
                ]);
            }
            DB::select("exec dbo.[SP_WEB_SKU_AMC] @accion = ?, @cliente = ?, @sku = ?, @habilitado = ?", [
                $accion,
                $NRO_CLIENTE,
                $sku,
                $habilitado
            ]);
            $accion = "CONSULTA";
            $result = DB::select("exec dbo.[SP_WEB_SKU_AMC] ?, ?", [
                $accion,
                $NRO_CLIENTE,
            ]);

            $mensaje = ($habilitado) ? 'SKU habilitado correctamente' : 'SKU inhabilitado correctamente';

            /*  return redirect()
        ->with('success', 'SKU inhabilitado correctamente')
        ->with('datos_sku', $result)
        ->with('activador', $fulfillment); */
            return response()->json([
                'success' => true,
                'message' => $mensaje,
                //'datos_sku' => $result,
                'activador' => $fulfillment
            ]);
        } catch (\Exception $e) {
            $accion = "CONSULTA";
            $result = DB::select("exec dbo.[SP_WEB_SKU_AMC] ?, ?", [
                $accion,
                $NRO_CLIENTE,
            ]);

            CustomLogger::logError(142, 'Error al insertar SKU en la base de datos: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Hubo un error al procesar el SKU. Inténtelo nuevamente.',
                'datos_sku' => $result,
                'activador' => $fulfillment
            ]);
            /* return redirect()->back()
                ->withInput()
                ->with('error', 'Hubo un error al procesar el SKU. Inténtelo nuevamente.')
                ->with('datos_sku', $result)
                ->with('activador', $fulfillment); */
        }
    }
    public function procesarSolicitud($accion, $NRO_CLIENTE = null, $codigo_de_material = null, $codigo_de_ean = null, $descripcion_del_material = null, $unidad_de_medida_base = null, $unidad_de_peso = null, $peso_neto = null, $volumen = null, $unidad_volumen = null, $lote = null, $caja_propia = null, $serie = null, $precio = null)
    {
        $username = ParametroController::getParametro('USR_CUPONES');
        $password = ParametroController::getParametro('PWD_CUPONES');
        $passresuelta = ParametroController::encrypt_decrypt('decrypt', $password) ?: $password;

        $url = WSController::getWS('urlAltaMaterial');
        // dd($url);

        $soapBody = '
        <soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/" xmlns:urn="urn:correoargentino.com:MiCorreo:AltaMaterial">
            <soapenv:Header/>
            <soapenv:Body>
                <urn:MT_AltaMaterial_Fullfillment_Req>
                    <Cliente>
                        <accion>' . $accion . '</accion>
                        <cliente>' . ($NRO_CLIENTE ?? '') . '</cliente>
                    </Cliente>';
        if ($accion === 'M') {
            $soapBody .= '
                <Material>
                    <codsku>' . ($codigo_de_material ?? '') . '</codsku>
                                                                                    <CodigoEAN>' . ($codigo_de_ean ?? '') . '</CodigoEAN>
                                <CodigoEAN>' . ($codigo_de_ean ?? '') . '</CodigoEAN>
                                <descMat> </descMat>
                    <unidadMedidaBase>' . ($unidad_de_medida_base ?? '') . '</unidadMedidaBase>
                    <unidadPeso>' . ($unidad_de_peso ?? '') . '</unidadPeso>
                    <peso>' . ($peso_neto ?? '') . '</peso>
                    <volumen>' . ($volumen ?? '') . '</volumen>
                    <unidadVolumen>' . ($unidad_volumen ?? '') . '</unidadVolumen>
                    <lote></lote>
                    <cajaPropia></cajaPropia>
                    <serie></serie>
                    <precio>' . ($precio ?? '') . '</precio>
                </Material>';
        }
        if ($accion !== 'C' && $accion !== 'M') {
            $soapBody .= '
                            <Material>
                                <codsku>' . ($codigo_de_material ?? '') . '</codsku>
                                                                                                <CodigoEAN>' . ($codigo_de_ean ?? '') . '</CodigoEAN>
                                <CodigoEAN>' . ($codigo_de_ean ?? '') . '</CodigoEAN>
                                <descMat>' . ($descripcion_del_material ?? '') . '</descMat>
                                <CodigoEAN>' . ($codigo_de_ean ?? '') . '</CodigoEAN>
                                <unidadMedidaBase>' . ($unidad_de_medida_base ?? '') . '</unidadMedidaBase>
                                <unidadPeso>' . ($unidad_de_peso ?? '') . '</unidadPeso>
                                <peso>' . ($peso_neto ?? '') . '</peso>
                                <volumen>' . ($volumen ?? '') . '</volumen>
                                <unidadVolumen>' . ($unidad_volumen ?? '') . '</unidadVolumen>
                                <lote>' . ($lote = isset($lote) && $lote !== 0 ? 'X' : '') . '</lote>
                                <cajaPropia>' . ($caja_propia ?? '') . '</cajaPropia>
                                <serie>' . ($serie = isset($serie) && $serie !== 0 ? 'X' : '') . '</serie>
                                <precio>' . ($precio ?? '') . '</precio>
                            </Material>';
        }
        $soapBody .= '
                        </urn:MT_AltaMaterial_Fullfillment_Req>
                    </soapenv:Body>
                </soapenv:Envelope>';
        // dd($soapBody);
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
            if ($accion == "C") {
                $materialesSAP = [];
                $dataXml = $response->getBody()->getContents();
                $materialesSAP = $this->extraerTodosMateriales($dataXml);
                //dd($dataXml);
                foreach ($materialesSAP as $material) {
                    $this->actualizarDimensionesSiCambiaron($NRO_CLIENTE, $material);
                }
                return $materialesSAP;
            }
            return $response->getBody()->getContents();
        } catch (\Exception $e) {
            $msg = 'Error al conectar con el servicio: ' . $e->getMessage();
            CustomLogger::logError(140, $msg);
            return response()->json(['error' => $msg], 500);
        }
    }
    /**
     * Llamado necesario para generar reservas de stock en deposito. Comunicacion con SAP
     */
    public function procesarSolicitud2($accion, $NRO_CLIENTE, $TN, $SKUs, $idenvio = null, $fecha = null)
    {
        $username = ParametroController::getParametro('USR_CUPONES');
        $password = ParametroController::getParametro('PWD_CUPONES');
        $passresuelta = ParametroController::encrypt_decrypt('decrypt', $password) ?: $password;

        $url = WSController::getWS('urlConsultaMateriales');

        //dd($url);
        $bodySKUs = '';
        foreach ($SKUs as $SKU) {
            $bodySKUs .= '<SKU>
                            <Sku>' . $SKU->SKU . '</Sku>
                            <cantidad>' . $SKU->cantidad . '</cantidad>
                        </SKU>';
        }
        //<lote>' . ($lote ?? '') . '</lote> 

        // === Formateo de fecha para SAP (dd.mm.YYYY -> 14.10.2025)
        $fechaTag = '';
        if (!empty($fecha)) {
            try {
                $fecha = Carbon::parse($fecha[0]->inicio)->format('d.m.Y');
                $fechaTag = '<Fecha>' . $fecha . '</Fecha>'; // solo si parseó OK
            } catch (\Throwable $e) {
              $fechaTag = '';
            }
            
        }      

        $soapBody = '
        <soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/" xmlns:urn="urn:correoargentino.com:MiCorreo:ABMC_Materiales">
            <soapenv:Header/>
            <soapenv:Body>
                <urn:MT_ABMC_Materiales_Req>
                    <Cliente>
                        <accion>' . $accion . '</accion>
                        <cliente>' . $NRO_CLIENTE . '</cliente>
                        <tn>' . $TN . '</tn>
                        ' . $fechaTag . '
                    </Cliente>
                    ' . $bodySKUs . '
                    
                </urn:MT_ABMC_Materiales_Req>
            </soapenv:Body>
        </soapenv:Envelope>';
        //dd($soapBody);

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

            $response = $response->getBody()->getContents();
            //dd($response);
            $estado = $this->extraerValorXML($response, 'estado');
            $observaciones = $this->extraerValorXML($response, 'observacion');
            $reserva = $this->extraerValorXML($response, 'reserva');

            if ($estado == 'OK') {
                if (!empty($idenvio)) {
                    $envioMod = Envios::find($idenvio);
                    if ($envioMod) {
                        $envioMod->reserva = $reserva;
                        $envioMod->save();
                    }
                }
                
                // return back()->with('error', $observaciones);
                return (response()->json([
                    'success' => true,
                    'message' => $observaciones,
                ]));
            } else {
                CustomLogger::logError(144, 'Estado: ' . $estado . ' Observaciones: ' . $observaciones);
                return (response()->json([
                    'success' => false,
                    'message' => 'Estado: ' . $estado . ' Observaciones: ' . $observaciones,
                ]));
            }
        } catch (\Exception $e) {
            $msg = 'Error al conectar con el servicio: ' . $e->getMessage();
            CustomLogger::logError(140, $msg);
            return response()->json(['error' => $msg, 'message' => 'Error al conectar con el servicio.'], 500);
        }
    }
    public function altaMaterial($accion, $NRO_CLIENTE, $codigo_de_material, $codigo_de_ean, $descripcion_del_material, $unidad_de_medida_base, $unidad_de_peso, $peso_neto, $volumen, $unidad_volumen, $lote, $caja_propia, $serie, $precio)
    {

        $response = $this->procesarSolicitud($accion, $NRO_CLIENTE, $codigo_de_material, $codigo_de_ean, $descripcion_del_material, $unidad_de_medida_base, $unidad_de_peso, $peso_neto, $volumen, $unidad_volumen, $lote, $caja_propia, $serie, $precio);

        return $response;
        // dd($response);
    }

    public function editarMaterial($accion, $NRO_CLIENTE, $codigo_de_material, $codigo_de_ean, $unidad_de_medida_base, $unidad_de_peso, $peso_neto, $volumen, $unidad_volumen, $caja_propia, $precio)
    {
        //  $response = $this->procesarSolicitud($accion, $NRO_CLIENTE, $codigo_de_material, $codigo_de_ean, $descripcion_del_material, $peso_neto, $volumen, $precio);
        $response = $this->procesarSolicitud($accion, $NRO_CLIENTE, $codigo_de_material, $codigo_de_ean, NULL, $unidad_de_medida_base, $unidad_de_peso, $peso_neto, $volumen, $unidad_volumen, null, $caja_propia, null, $precio);

        return $response;
        // // dd($response);
    }
    public function bajaMaterial($accion, $NRO_CLIENTE, $codigo_de_material)
    {
        $response = $this->procesarSolicitud($accion, $NRO_CLIENTE, $codigo_de_material, '', '', '', '', '', '', '', '', '', '');

        return $response;
        // // dd($response);
    }
    public function cMaterial($accion, $NRO_CLIENTE)
    {
        $response = $this->procesarSolicitud($accion, $NRO_CLIENTE);

        return $response;
        //    // dd($response);
    }
    public function consultaMaterial(Request $request, $pagina = 0)
    {
        if ($request->has('test_reserva')) {
            $objCom = new comunesController();
            $res_usr = $objCom->devolverPadreWS();
            $nroCliente = $res_usr->extradata->nroCliente;
            $accion = "C";
            $resultado = $this->accionCancelar($nroCliente, 12835);
            dd($resultado);
        }
        $estadoEnvio = EstadosEnviosController::getEstadoEnvioId('loaded');
        $limite = ParametroController::getParametro('WEB_LIMITACION_CARGA_ENVIOS');

        $envios = Envios::from(DB::raw('web_envios WITH (NOLOCK)'))
            ->select('id', 'id_estado', 'id_user', 'Fullfilment')
            ->where('id_estado', $estadoEnvio)
            ->where('id_user', Auth::id())
            ->where('Fullfilment', 1)
            ->limit($limite)
            ->orderBy('id', 'DESC')
            ->get();
        $enviosSku = collect();
        foreach ($envios as $envio) {
            $result = DB::select('EXEC dbo.[WEB_ENVIOS_SKU_GET] ?, ?', [$envio->id, $envio->id_user]);
            $enviosSku = $enviosSku->merge($result);
        }

        $username = ParametroController::getParametro('USR_CUPONES');
        $password = ParametroController::getParametro('PWD_CUPONES');
        $passresuelta = ParametroController::encrypt_decrypt('decrypt', $password) ?: $password;

        $objCom = new comunesController();
        $res_usr = $objCom->devolverPadreWS();
        $NRO_CLIENTE = $res_usr->extradata->nroCliente;
        $materialesSAP = $this->cMaterial('C', $NRO_CLIENTE);
        $error_sap = null;
        // dd($materialesSAP);
        $accion = "CONSULTA";
        $sku = $request->input('sku', null);
        $descripcion_material = $request->input('descripcion_material', null);

        $pagina_actual = $pagina ?: 1;

        $result = DB::select("EXEC SP_WEB_SKU_AMC ?, ?, ?, ?, @pagina = ?, @tamano_pagina=100", [
            $accion,
            $NRO_CLIENTE,
            $sku,
            $descripcion_material,
            $pagina_actual,
        ]);

        $data = $materialesSAP instanceof \Illuminate\Http\JsonResponse
            ? $materialesSAP->getData()
            : $materialesSAP;

        // SAP respondió pero sin materiales
        if (isset($data->Material->observaciones) && str_contains($data->Material->observaciones, 'No se encontraron Materiales')) {
            $error_sap = 'No se encontraron materiales en SAP';
            $materialesSAP = [];
        } elseif (isset($data->error)) {
            $error_sap = $data->error;
            $materialesSAP = [];
        } else {
            $materialesSAP = $data;
        }


        $skus = array_column($materialesSAP, 'sku');
        // Si SAP no trajo nada, igual consultamos la base local
        if (empty($skus)) {
            $accion = "CONSULTA";
            $resultadosDB = DB::select("EXEC SP_WEB_SKU_AMC ?, ?, ?,?, @tamano_pagina=100", [
                $accion,
                $NRO_CLIENTE,
                $sku,
                $descripcion_material,
            ]);

            // Construimos lista a partir de la base local
            $materialesSAP = $this->agruparDatosdeSap($resultadosDB, []);
        } else {
            $accion = "CONSULTA";
            $resultadosDB = DB::select("EXEC SP_WEB_SKU_AMC ?, ?, ?,?, @tamano_pagina=100", [
                $accion,
                $NRO_CLIENTE,
                $sku,
                $descripcion_material,
            ]);

            $materialesSAP = $this->agruparDatosdeSap($resultadosDB, $materialesSAP);
        }


        foreach ($materialesSAP as &$dato) {
            $dato->reservado_pendiente = $enviosSku
            ->filter(function($envio) use ($dato) {
                $sku_envio = strtoupper(trim($envio->SKU));
                $sku_material = strtoupper(trim($dato->sku));
                return $sku_envio === $sku_material;
            })
            ->sum('cantidad');
        }
        $tamano_pagina = 5;
        $total_registros_sap = count($materialesSAP);
        $total_registros = $total_registros_sap ?? 0;

        $inicio = ($pagina_actual - 1) * $tamano_pagina;
        $materiales_paginados = array_slice($materialesSAP, $inicio, $tamano_pagina);
        $paginador = new LengthAwarePaginator(
            $materiales_paginados,
            $total_registros,
            $tamano_pagina,
            $pagina_actual,
            ['path' => url()->current()]
        );

        if ($pagina != 0 || isset($request['descripcion_material'])) {
            return view('fulfillment.tabla_consulta_stock', [
                'datos_sku' => $materiales_paginados,
                'sku' => $sku,
                'descripcion_material' => $descripcion_material,
                'paginador' => $paginador,
            ]);
        }

        return view('fulfillment.consulta_stock', [
            'datos_sku' => $materiales_paginados,
            'sku' => $sku ?? null,
            'descripcion_material' => $descripcion_material ?? null,
            'paginador' => $paginador,
            'error_sap' => $error_sap,
        ]);
    }


    public function actualizaActivador(Request $request)
    {
        try {
            $id_user = Auth::id();
            $activador = $request->input('activador');
            // CustomLogger::logError(9009, "ID de usuario: $id_user, activador: $activador");

            if (!$id_user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Sesión vencida. Usuario no autenticado.'
                ], 401);
            }

            $accion = $activador == 1 ? 'A' : 'B';

            $objCom = new comunesController();
            $clienteData = $objCom->devolverPadreWS();
            $nroCliente = $clienteData->extradata->nroCliente ?? null;

            if (!$nroCliente) {
                return response()->json([
                    'success' => false,
                    'message' => 'No se encontró el número de cliente.'
                ], 400);
            }
            // CustomLogger::logError(9009, "Ejecutando SP con nroCliente=$nroCliente y accion=$accion");
            $resultado = DB::select('exec wcp_ecom.ecom.dbo.[WCP_SP_ALTA_PRODUCTOXCLIENTE] ?, ?', [$nroCliente, $accion]);
            // CustomLogger::logError(9009, 'Resultado del SP: ' . json_encode($resultado));
            if (!empty($resultado) && isset($resultado[0]->Code)) {
                $contador = $resultado[0]->Contador ?? 0;
                //CustomLogger::logError(9009, "SP Code: {$resultado[0]->Code}, Comment: {$resultado[0]->Comment}, Contador: $contador");

                if ($resultado[0]->Code === 'OK' && $contador > 0) {
                    DB::select('exec dbo.[WEB_ACTIVADOR_FULFILLMENT] ?, ?', [$id_user, $activador]);
                    return response()->json([
                        'success' => true,
                        'message' => $resultado[0]->Comment ?? 'Activación correcta.',
                        'inserciones' => $contador
                    ]);
                } else {
                    return response()->json([
                        'success' => false,
                        'message' => 'SP no devolvió resultado o falló la ejecución.'
                    ], 400);
                }
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'SP no devolvió resultado o falló la ejecución.'
                ], 400);
            }
        } catch (\Exception $e) {
            CustomLogger::logError(9009, 'Excepción en actualizaActivador: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Error en el servidor: ' . $e->getMessage()
            ], 500);
        }
    }
    public function terminosYCondiciones()
    {
        return view('fulfillment.terminos_y_condiciones.terminos_y_condiciones');
    }
    private function extraerValorXML($xml, $etiqueta)
    {
        $pattern = '/<' . $etiqueta . '>(.*?)<\/' . $etiqueta . '>/';
        preg_match($pattern, $xml, $matches);
        return $matches[1] ?? '';
    }
    private function extraerMateriales($xml)
    {
        $pattern = '/<Material>.*?<sku>(.*?)<\/sku>.*?<disponible>(.*?)<\/disponible>.*?<comprometido>(.*?)<\/comprometido>.*?<\/Material>/s';
        preg_match_all($pattern, $xml, $matches, PREG_SET_ORDER);

        $materiales = [];
        foreach ($matches as $match) {
            $materiales[] = [
                'sku' => trim($match[1]),
                'disponible' => trim($match[2]),
                'comprometido' => trim($match[3])
            ];
        }

        return $materiales;
    }

    private function extraerTodosMateriales($xml)
    {
        $pattern = '/<Material>.*?<sku>(.*?)<\/sku>.*?<disponible>(.*?)<\/disponible>.*?<comprometido>(.*?)<\/comprometido>.*?<Deposito>(.*?)<\/Deposito>.*?(?:<Volumetria>(.*?)<\/Volumetria>)?.*?<\/Material>/s';
        preg_match_all($pattern, $xml, $matches, PREG_SET_ORDER);

        $materiales = [];
        foreach ($matches as $match) {
            $materiales[] = [
                'sku' => trim($match[1]),
                'disponible' => trim($match[2]),
                'comprometido' => trim($match[3]),
                'deposito' => trim($match[4]),
                'volumetria' => isset($match[5]) ? trim($match[5]) : null,
            ];
        }

        return $materiales;
    }

    private function actualizarDimensionesSiCambiaron($cliente, $material)
    {
        if (empty($material['volumetria']) || !isset($material['sku']))
            return;

        $volParts = explode('-', $material['volumetria']);
        if (count($volParts) !== 3)
            return;

        $alto = floatval($volParts[0]);
        $ancho = floatval($volParts[1]);
        $largo = floatval($volParts[2]);
        $volumen = round($alto * $ancho * $largo, 2);
        $sku = $material['sku'];

        $result = DB::select("EXEC SP_WEB_OBTENER_DIMENSIONES ?, ?", [$cliente, $sku]);
        $result = $result[0] ?? null;

        if (
            !$result ||
            floatval($result->alto) !== $alto ||
            floatval($result->ancho) !== $ancho ||
            floatval($result->largo) !== $largo ||
            floatval($result->volumen) !== $volumen
        ) {
            DB::statement("EXEC dbo.SP_WEB_ACTUALIZAR_DIMENSIONES ?, ?, ?, ?, ?, ?", [
                $cliente,
                $sku,
                $alto,
                $ancho,
                $largo,
                $volumen
            ]);
        }
    }

    function agruparDatosdeSap($resultadosDB, $materialesSAP)
    {
        // Crear un mapa de `materialesSAP` con `sku` como clave
        $mapaMateriales = [];
        foreach ($materialesSAP as $material) {
            $skuNormalizado = strtolower(trim($material['sku']));
            $mapaMateriales[$skuNormalizado] = [
                'disponible' => $material['disponible'],
                'comprometido' => $material['comprometido'],
                'deposito' => $material['deposito'],

            ];
        }

        // Agregar `disponible` y `comprometido` a los resultados de la BD
        foreach ($resultadosDB as &$row) {
            $skuNormalizado = strtolower(trim($row->sku));
            $row->disponible = $mapaMateriales[$skuNormalizado]['disponible'] ?? "0.000";
            $row->comprometido = $mapaMateriales[$skuNormalizado]['comprometido'] ?? "0.000";
            $row->deposito = $mapaMateriales[$skuNormalizado]['deposito'] ?? "";
        }

        return $resultadosDB;
    }
    public function nuevoEnvio(Request $request, $pagina = 0)
    {
        $estadoEnvio = EstadosEnviosController::getEstadoEnvioId('loaded');
        $limite = ParametroController::getParametro('WEB_LIMITACION_CARGA_ENVIOS');

        $envios = Envios::from(DB::raw('web_envios WITH (NOLOCK)'))
            ->select('id', 'id_estado', 'id_user', 'Fullfilment')
            ->where('id_estado', $estadoEnvio)
            ->where('id_user', Auth::id())
            ->where('Fullfilment', 1)
            ->limit($limite)
            ->orderBy('id', 'DESC')
            ->get();
        $enviosSku = collect();
        foreach ($envios as $envio) {
            $result = DB::select('EXEC dbo.[WEB_ENVIOS_SKU_GET] ?, ?', [$envio->id, $envio->id_user]);
            $enviosSku = $enviosSku->merge($result);
        }
        $objCom = new comunesController();
        $res_usr = $objCom->devolverPadreWS();
        $NRO_CLIENTE = $res_usr->extradata->nroCliente;
        $materialesSAP = $this->cMaterial('C', $NRO_CLIENTE);
        // $total_registros_sap = count($materialesSAP);
        $accion = "CONSULTA";
        $contadores = $request->input('contadores', null);
        $sku = $request->input('sku', null);

        $descripcion_material = $request->input('descripcion_material', null);
        $tamano_pagina = 100;
        $pagina_actual = 1;
        if ($pagina != 0) {
            $pagina_actual = $pagina;
        }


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
        $origen_sucursal = ParametroController::getParametro('origen_sucursal_fulfillment');
        $parametro_origen = json_decode($origen_sucursal, true);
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
            $materialesSAP = $this->agruparDatosdeSap($resultadosDB, $materialesSAP);
            $materialesSAPFiltrados = array_filter($materialesSAP, function ($item) {
                return $item->disponible != 0;
            });
            $total_registros_sap = count($materialesSAPFiltrados);
        } else {
            $usuario = $objCom->devolverPadreWS();
            $sucursal_usuario = "";

            return view('fulfillment.nuevo_envio.nuevo_envio')
                ->with([
                    'usuario' => $usuario,
                    'provincias' => $dataSetProvincias,
                    'origen_nombre' => $razonSocial,
                    'sucursal_usuario' => $sucursal_usuario,
                    'parametro_origen' => $parametro_origen,

                ])
                ->withErrors(['error' => 'No tiene sku disponibles.']);
        }

        foreach ($materialesSAP as &$dato) {
            $dato->reservado_pendiente = $enviosSku
            ->filter(function($envio) use ($dato) {
                $sku_envio = strtoupper(trim($envio->SKU));
                $sku_material = strtoupper(trim($dato->sku));
                return $sku_envio === $sku_material;
            })
            ->sum('cantidad');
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
        // dd($sucursalesImpo);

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
        $provincia_origen = $usuario->extradata->prov_adic;
        // $cpGrupo = ["1667"];
        $cpGrupo = ["1667"];
        $contadoresCollection = collect($contadores ? json_decode($contadores, true) : []);
        // dd($materiales_paginados);
        // dd($parametro_origen);

        return view('fulfillment.nuevo_envio.nuevo_envio', [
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

    public function getPedidos(Request $request, $pagina = 0)
    {
        return view('fulfillment.mis_pedidos', []);
    }
    //  public function cargarTablaNuevoEnvio(Request $request, $pagina = 1){
    //     $objCom = new comunesController();
    //     $res_usr = $objCom->devolverPadreWS();
    //     $NRO_CLIENTE = $res_usr->extradata->nroCliente;
    //     dd(isset($request['descripcion_material']));


    //     dd($request->all());

    //     $accion = "CONSULTA";
    //     $sku = $request->input('sku', null); // Capturar SKU
    //     dd($request->has('descripcion_material'));
    //     $descripcion_material = $request->input('descripcion_material', null); // Capturar Descripción
    //     $tamano_pagina = 10;

    //      $result = DB::select("EXEC SP_WEB_SKU_AMC ?, ?, ?, ?, @pagina = ?, @tamano_pagina = ?", [
    //         $accion,
    //         $NRO_CLIENTE,
    //         $sku, 
    //         $descripcion_material,
    //         $pagina,
    //         $tamano_pagina
    //     ]);

    //     $total_registros = isset($result[0]->total_registros) ? $result[0]->total_registros : 0;

    //     $paginador = new LengthAwarePaginator(
    //         $result, 
    //         $total_registros,
    //         $tamano_pagina,
    //         $pagina, 
    //         ['path' => url()->current()]
    //     );
    //     return view('fulfillment.nuevo_envio.tabla_sku', [
    //         'datos_sku' => $result,
    //         'sku' => $sku, 
    //         'descripcion_material' => $descripcion_material,
    //         'paginador' => $paginador,

    //     ]);
    //  }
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
            'largo' => 'required', //REQUERIDO
            'ancho' => 'required', //REQUERIDO
            'altura' => 'required', //REQUERIDO
            'peso' => 'required|max:8', //REQUERIDO
            'valor' => 'max:9', //REQUERIDO
            'tipo_producto' => 'required|max:2', //REQUERIDO
            'tipoDestino' => 'required', //REQUERIDO
        );

        if ($request->retiraensucu == "S") {
            $rules["destino_sucursal"] = 'required|max:6';
            $rules["destino_cp"] = 'max:4'; //NO ES REQUERIDO CUANDO ES SUCURSAL 15022018
        } elseif ($request->retiraensucu == "L") {     // Lockers
            $rules["destino_lockers"] = 'required|max:6';
            $rules["destino_cp"] = 'max:4|min:0';
        } else {
            $rules["destino_localidad"] = 'required|max:35';
            $rules["destino_calle"] = 'required|max:150';
            $rules["destino_altura"] = 'required|max:99999';
        }

        if ($tipo == "INSERT" /*| $tipo == "UPDATE"*/) {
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

        //dd('controller', Auth::id(), $request->all());
        //dd($request->destino_sucursal);
        //dd($request->cpDestiSucu);
        $userController = new \App\Http\Controllers\UserController();
        if ($userController->loginCheck() == false) {
            return redirect('/logout');
        }
        $objCom = new comunesController();
        $usuario = $objCom->devolverPadreWS();
        $domicilioPickup = Domicilios::where('USU_ID', Auth::id())
            ->where('TIPO_DOMICILIO', 2)
            ->first();

        if ($request->check_pickup == "si") { //esta usando PickUp

            $request->merge([
                'origen_provincia' => $usuario->extradata->prov_adic,
                'origen_sucursal' => $usuario->extradata->sucursal,
            ]);
            $logistica = 'pickup';
            //dd('pickup');
        } else {
            $logistica = 'drop_off';
            $request->merge([
                'origen_provincia' => $request->input_origen_provincia,
                'origen_sucursal' => $request->input_origen_sucursal,
            ]);
        }

        $userController = new \App\Http\Controllers\UserController();
        if ($userController->loginCheck() == false) {
            return redirect('/logout');
        }

        if (Auth::user()) {
            /*if ($request->flagF5 != Session::get('flagF5')) {
                return $this->cargaEnvio($request);
            }
            dd(2);*/
            $objCom = new comunesController();
            $rules = $this->getRulesEnvio($request, "INSERT");

            //dd($rules, $request->destino_provincia);

            $validator = Validator::make($request->all(), $rules);
            //dd($validator);
            /*if ($validator->fails()) {
                dd(1);
                return redirect('/envio')
                    ->withInput()
                    ->withErrors($validator);
            }*/

            $mensaje = $this->getValidacionTolerancias($request, "INSERT");
            if ($mensaje != "") {
                dd('error cod: L3854' . $mensaje);
                return redirect('/envio')
                    ->withInput()
                    ->withErrors($mensaje);
            }
            /*if ($objCom->isValidAZaz09($request->destino_localidad) != true) {
                return redirect('/envio')
                    ->withInput()
                    ->withErrors("Debe ingresar letras y numeros para la localidad");
            }*/
            //$usuarioPadre = $objCom->devolverPadreWS();

            $usuarioPadre = $objCom->devolverDomicilioPadre();


            //TRAEMOS LOS DATOS ADICIONALES DEL USUARIO PADRE
            $datos = array();
            $datos[0] = $usuarioPadre->extradata;

            //dd($datos[0]);
            $envio = new Envios;
            $cp_destino = $request->destino_cp;
            if ($request->retiraensucu == "S") {
                $cp_destino = "";
            } elseif ($request->retiraensucu == "L") {
                $cp_destino = "";
            } else {

                $sucursalesController = new SucursalesController;
                $pPROV = $request->destino_provincia;
                //dd($pPROV, $cp_destino);
                $ressucu = $sucursalesController->validaCPByProv($pPROV, $cp_destino);
                //dd($ressucu);
                if ($ressucu["cod"] == "1") {
                    //dd("break");
                    //dd($ressucu["cod"]);
                    dd('error cod: L3890');
                    return redirect('/envio')
                        ->withInput()
                        ->withErrors("Cod. postal incorrecto.");
                }
            }
            if ((isset($datos[0]->LOCALIDAD)) && (trim($datos[0]->LOCALIDAD) != ""))
                $remitente_localidad = $datos[0]->LOCALIDAD; //1.1.1
            else
                $remitente_localidad = $datos[0]->provincia; //1.1.1


            // Origen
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

            $alturaRemitente = '-';
            if (isset($datos[0]->ALTURA) && ($datos[0]->ALTURA != "")) {
                $alturaRemitente = $datos[0]->ALTURA;
            }

            //Destino
            $destino_piso = '';
            if (isset($request->destino_piso) && ($request->destino_piso != "")) {
                $destino_piso = $request->destino_piso;
            }
            $destino_dto = '';
            if (isset($request->destino_departamento) && ($request->destino_departamento != "")) {
                $destino_dto = $request->destino_departamento;
            }

            $envio->origen_nombre = $request->origen_nombre;

            //$envio->origen_provincia 		= $request->remitente_provincia;
            $envio->origen_localidad = $datos[0]->LOCALIDAD; //DEPRECATED $request->origen_localidad; //1.1.1
            $envio->origen_direccion = $datos[0]->CALLE;
            $envio->origen_calle = $datos[0]->CALLE;
            $envio->origen_altura = $alturaRemitente; //$datos[0]->ALTURA; SAP NO GUARDA ALTURA, GUARDA TODO JUNTO EN CALLE (calle + altura + piso + depto)
            $envio->origen_piso = $datos[0]->PISO;
            $envio->origen_departamento = $datos[0]->DEPARTAMENTO;
            $envio->origen_observaciones = $observacionesRemitente; //$request->origen_observaciones;
            $envio->origen_cod_area = $cod_area_telefonoRemitente; //$request->origen_cod_area;
            $envio->origen_telefono = $datos[0]->TELEFONO;
            $envio->origen_celular = $celularRemitente; //$request->origen_celular ;
            $envio->origen_mail = $datos[0]->EMAIL;
            //$envio->origen_cp 				= $request->remitente_cp;
            //$envio->origen_cp 				= $datos[0]->CP;	
            //si tiene pickup grabo en los campos cotiza
            if ($request->check_pickup == "si") {
                //-->$envio->origen_provincia 		= $request->origenPickup;
                //--> $envio->origen_provincia 		= $domicilioPickup->PROVINCIA;
                //-- implementacion a prueba  03-11-2023  
                $envio->origen_provincia = (isset($domicilioPickup->PROVINCIA)) ? $domicilioPickup->PROVINCIA : $request->origenPickup;
                $envio->origen_sucursal = $request->origen_sucursal;

                $envio->origen_cp = $request->postalOrigen;

                $envio->origen_sucursal_cotiza = null;
                $envio->origen_provincia_cotiza = $request->origenPickup;
                //-->$envio->origen_provincia_cotiza 	= $domicilioPickup->PROVINCIA;
                //--> $envio->origen_cp_cotiza 		= $request->postalOrigen;
                //-- implementacion a prueba  03-11-2023
                $envio->origen_cp_cotiza = (isset($domicilioPickup->PROVINCIA)) ? $domicilioPickup->PROVINCIA : $request->origenPickup;
            } else if ($request->check_pickup == "no") { //si indico que no utiliza pickup, le envio lo que indico por pantalla el usuario
                //dd($request->input_origen_provincia);
                $envio->origen_sucursal_cotiza = $request->origen_sucursal;
                $envio->origen_provincia_cotiza = $request->origen_provincia;
                $envio->origen_cp_cotiza = $request->postalOrigen;

                $envio->origen_sucursal = $request->origen_sucursal;
                $envio->origen_provincia = $request->origen_provincia;
                $envio->origen_cp = $request->postalOrigen;
            } else { //si no tiene pickup al igual como si le indicaramos que no.
                //dd(2);
                $envio->origen_sucursal_cotiza = $request->origen_sucursal;
                $envio->origen_provincia_cotiza = $request->origen_provincia;
                $envio->origen_cp_cotiza = $request->postalOrigen;

                $envio->origen_sucursal = $request->origen_sucursal;
                $envio->origen_provincia = $request->origen_provincia;
                $envio->origen_cp = $request->postalOrigen;
            }
            //dd(3);
            //Destino
            //dd($request->destino_provincia);
            $envio->destino_nombre = $request->destino_nombre;
            $envio->destino_provincia = $request->destino_provincia;
            $envio->destino_localidad = $request->destino_localidad;

            if ($request->retiraensucu == "S")
                $envio->destino_sucursal = $request->destino_sucursal;

            if ($request->retiraensucu == "L")
                $envio->destino_sucursal = $request->destino_lockers;

            $envio->destino_direccion = $request->destino_direccion;
            $envio->destino_calle = $request->destino_calle;
            $envio->destino_altura = $request->destino_altura;
            $envio->destino_piso = $destino_piso;
            $envio->destino_departamento = $destino_dto;
            $envio->destino_observaciones = $request->destino_observaciones;
            $envio->destino_cod_area = $request->destino_cod_area;
            $envio->destino_cod_area_celular = $request->destino_cod_area_celular;
            $envio->destino_telefono = $request->destino_telefono;
            $envio->destino_celular = $request->destino_celular;
            $envio->destino_mail = $request->destino_mail;
            $envio->destino_cp = $request->postalDestino;
            //$envio->created_at 				= $fechaHora;
            //dd($request->peso, $request->largo, $request->ancho, $request->altura, $request->valor);
            $peso = "";
            if (isset($request->peso));
            $peso = str_replace(",", ".", $request->peso);
            //$peso = $request->peso * 1000;
            $peso = $peso * 1000;
            $largo = "";
            if (isset($request->largo));
            $largo = str_replace(",", ".", $request->largo);
            $ancho = "";
            if (isset($request->ancho));
            $ancho = str_replace(",", ".", $request->ancho);
            $altura = "";
            if (isset($request->altura));
            $altura = str_replace(",", ".", $request->altura);
            $valor = "";
            if (isset($request->valor));
            $valor = str_replace(",", ".", $request->valor);
            //dd($peso, $largo, $ancho, $altura, $valor);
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
            $envio->orderNumber = $request->nrOfer;
            $envio->FullFilment = 1;

            $envio->save();



            $origen_envio = array(
                "provincia_origen" => $request->origen_provincia,
                "localidad_origen" => $request->origen_localidad,
                "sucursal_origen" => $request->origen_sucursal,
                "logistica" => $logistica
            );

            $flagF5 = true;
            //echo ('Se guardo');
            $estadoEnvio = EstadosEnviosController::getEstadoEnvioId('loaded');
            $estadoEnvioEnProceso = EstadosEnviosController::getEstadoEnvioId('payment');
            //se deberia hacer un sp
            $envios = Envios::from(DB::raw('web_envios WITH (NOLOCK)'))
                ->whereIn('id_estado', [$estadoEnvio, $estadoEnvioEnProceso])
                ->where('id_user', Auth::user()->id)
                ->whereIn('tipo_producto', ['CP', 'EP', 'UP', 'EU', 'ND'])
                ->limit(1)
                // ->orderBy('origen_provincia', 'ASC')
                // ->orderBy('origen_sucursal', 'DESC')
                ->orderBy('id', 'DESC')
                ->get();

            $items = json_decode($request->input('skus'), true);

            foreach ($items as $item) {
                DB::select('EXEC dbo.[WEB_ALTA_SKU] ?, ?, ?', [
                    $envios[0]->id,
                    $item['sku'],
                    $item['cantidad']
                ]);
            }
            if (isset($envios[0])) {
                echo ($envios[0]->id);
            } else {
                echo ("Error");
            }
            //dd('error: linea 3926 - EnviosController');
            //return $this->cargaEnvio($request, $origen_envio);
            //return redirect('/envio');
        } else {
            //dd('error: linea 3930 - EnviosController');
            //return redirect('/app');
            echo ('Error');
        }
    }
    public function getValidacionTolerancias(Request $request, $tipo)
    {
        $maximo_altura = ParametroController::getParametro('MAXIMO_PERMITIDO_ALTURA_ENVIO');
        $maximo_ancho = ParametroController::getParametro('MAXIMO_PERMITIDO_ANCHO_ENVIO');
        $maximo_largo = ParametroController::getParametro('MAXIMO_PERMITIDO_LARGO_ENVIO');
        $maximo_laa = ParametroController::getParametro('MAXIMO_PERMITIDO_LARGO_ANCHO_ALTO');
        $largo_ok = true;
        $ancho_ok = true;
        $alto_ok = true;
        $peso = "";
        if (isset($request->peso));
        $peso = str_replace(",", ".", $request->peso);
        $largo = "";
        if (isset($request->largo));
        $largo = str_replace(",", ".", $request->largo);
        $ancho = "";
        if (isset($request->ancho));
        $ancho = str_replace(",", ".", $request->ancho);
        $altura = "";
        if (isset($request->altura));
        $altura = str_replace(",", ".", $request->altura);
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
        if ($envio_largo <= 0) {
            $mensaje .= "El largo debe ser mayor a 0." . $saltolinea;
            $largo_ok = false;
        } else {
            $maximo_largo2 = (float) $maximo_largo;
            if (($maximo_largo != "") && ($maximo_largo != "0") && ($envio_largo > $maximo_largo2)) {
                $mensaje .= "El largo debe ser menor o igual a " . $maximo_largo . " cm." . $saltolinea;
                $largo_ok = false;
            }
        }
        $envio_ancho = (float) $ancho;
        if ($envio_ancho <= 0) {
            $mensaje .= "El largo debe ser mayor a 0." . $saltolinea;
            $largo_ok = false;
        } else {
            $maximo_ancho2 = (float) $maximo_ancho;
            if (($maximo_ancho != "") && ($maximo_ancho != "0") && ($envio_ancho > $maximo_ancho2)) {
                $mensaje .= "El ancho debe ser menor o igual a " . $maximo_ancho . " cm." . $saltolinea;
                $ancho_ok = false;
            }
        }
        $envio_altura = (float) $altura;
        if ($envio_altura <= 0) {
            $mensaje .= "La altura debe ser mayor a 0." . $saltolinea;
            $alto_ok = false;
        } else {
            $maximo_altura2 = (float) $maximo_altura;
            if (($maximo_altura != "") && ($maximo_altura != "0") && ($envio_altura > $maximo_altura2)) {
                $mensaje .= "La altura debe ser menor o igual a " . $maximo_altura . " cm." . $saltolinea;
                $alto_ok = false;
            }
        }
        //Si tiene el largo, ancho y alto correcto verifico si la suma total no excede el maximo permitido.
        if (($largo_ok == true) && ($ancho_ok == true) && ($alto_ok == true)) {
            $envio_largo = (float) $largo;
            $envio_ancho = (float) $ancho;
            $envio_altura = (float) $altura;
            $suma_laa = $envio_largo + $envio_ancho + $envio_altura;
            $fmaximo_laa = 0;
            if ($maximo_laa != "") {
                $fmaximo_laa = (float) $maximo_laa;
            }
            if (($maximo_laa != "") && ($maximo_laa != "0") && ($suma_laa > $fmaximo_laa)) {

                $maximo_laa_mtrs = $fmaximo_laa / 100;
                $mensaje .= "La suma (largo + ancho + altura) debe ser menor o igual a " . $maximo_laa_mtrs . " metros." . $saltolinea;
            }
        }
        ///////////////////////////////////////////////////////////////////////////////////
        //CONTROL DE PESO//////////////////////////////////////////////////////////////////
        ///////////////////////////////////////////////////////////////////////////////////
        $toleranciaPesoGramos = array();

        if ($request->cpDestiSucu == null || $request->cpDestiSucu == "") {
            $cpDestino = $request->destino_cp;
        } else {
            $cpD = EnviosController::cpDestino($request->cpDestiSucu);
            $cpDestino = $cpD["codigoDestino"];
        }

        $cpOrigen = $request->cpOrigenSucu;

        if ($cpDestino == "" || $cpDestino == null)
            $cpDestino = $request->destino_cp;

        // Obtengo URL
        $url = WSController::getWS('consultaTipoProductoCliente');
        $datosWS = ["nroClienteSap" => (string) $nroCliente, "codigoOrigen" => $cpOrigen, "codigoDestino" => $cpDestino];
        $resultWS = $ws->clientMetodPost($url, $datosWS);
        $resTipoProd = json_decode($resultWS);
        $res_productos = array();
        if ((isset($resTipoProd->entity)) && (isset($resTipoProd->entity->clienteResp))) {
            $res_productos = $resTipoProd->entity->clienteResp;
        }
        for ($i = 0; $i < COUNT($res_productos); $i++) {
            $objhash = new \stdClass();
            $objhash->codigoProducto = $res_productos[$i]->codigoProducto;
            $objhash->pesoMax = (float) $res_productos[$i]->pesoMax;
            $objhash->tipoEntrega = $res_productos[$i]->tipoEntrega;
            $objhash->tolerancia = (float) $res_productos[$i]->tolerancia;
            $objhash->pesoMaximoPermitido = $this->getCalculoTolerancia($objhash->pesoMax, $objhash->tolerancia);
            $toleranciaPesoGramos[$objhash->codigoProducto . "_" . strtoupper($objhash->tipoEntrega)] = $objhash->pesoMaximoPermitido;
        }
        $tipoEntrega = "DOMICILIO";
        if ($request->retiraensucu == "S") {
            $tipoEntrega = "SUCURSAL";
        }
        $fpeso = (float) $peso;
        if ($fpeso <= 0) {
            $mensaje .= "El peso debe ser mayor a 0." . $saltolinea;
        } else {
            if (isset($toleranciaPesoGramos[$request->tipo_producto . "_" . $tipoEntrega])) {
                $tole = $toleranciaPesoGramos[$request->tipo_producto . "_" . $tipoEntrega];
                $valorTolerancia = (float) $tole;
                if ($fpeso > $valorTolerancia) {
                    $fvalorTolerancia = ($valorTolerancia / 1000);
                    $mensaje .= "El peso debe ser menor o igual a " . $fvalorTolerancia . " Kg." . $saltolinea;
                }
            } else {
                if ($fpeso > 30000)
                    $mensaje .= "El peso debe ser menor o igual a 30 Kg." . $saltolinea;
            }
        }
        return $mensaje;
    }
    public function getCalculoTolerancia($pesoMax, $tolerancia)
    {
        //$objhash->pesoMaximoPermitido = ($objhash->pesoMax + $objhash->tolerancia) * 1000;
        $salida = ($pesoMax + (($tolerancia * $pesoMax) / 100)) * 1000;
        return $salida;
    }


    public function obtenerDatosContacto(Request $request)
    {
        $user = Auth::user();
        $datosAdicionales = \App\DatosAdicionales::datosAdicionales($user->id);
        $tipoEntrega = $request->input('tipo_entrega');

        if ($tipoEntrega == '1') {
            $colecta = Domicilios::where('USU_ID', $user->id)
                ->where('TIPO_DOMICILIO', 3)
                ->first();
            return response()->json([
                'mail' => $colecta->EMAIL ?? '',
                'telefono' => $colecta->CELULAR ?? ''
            ]);
        }

        return response()->json([
            'mail' => $user->email ?? '',
            'telefono' => $datosAdicionales->TELEFONO ?? ''
        ]);
    }
    public function getTablaTurnos(Request $request, $pagina = 0)
    {
        $user = Auth::user();
        $tipoEntrega = $request->input('tipo_entrega');
        $datosAdicionales = \App\DatosAdicionales::datosAdicionales($user->id);
        if ($tipoEntrega == '1') {
            $colecta = Domicilios::where('USU_ID', Auth::id())->where('TIPO_DOMICILIO', 3)->first();
            $mail = $colecta->EMAIL ?? null;
            $telefono = $colecta->CELULAR ?? null;
        } else {
            $mail = $user->email ?? null;
            $telefono = $datosAdicionales->TELEFONO ?? null;
        }

        // $telefono = $datosAdicionales->TELEFONO ?? null;
        $objCom = new comunesController();
        $res_usr = $objCom->devolverPadreWS();
        $NRO_CLIENTE = $res_usr->extradata->nroCliente;
        $userController = new \App\Http\Controllers\UserController();
        if ($userController->loginCheck() == false) {
            return redirect('/logout');
        }
        // $total_registros_sap = count($materialesSAP);
        $accion = "CONSULTA";
        $contadores = $request->input('contadores', null);
        $sku = $request->input('sku', null);

        $descripcion_material = $request->input('descripcion_material', null);
        $tamano_pagina = 5;
        $pagina_actual = 1;
        $habilitado = 1;
        if ($pagina != 0) {
            $pagina_actual = $pagina;
        }

        $result = DB::select("EXEC SP_WEB_SKU_AMC ?, ?, ?, ?,@pagina = ?, @tamano_pagina = ?, @habilitado = ?", [
            $accion,
            $NRO_CLIENTE,
            $sku,
            $descripcion_material,
            $pagina_actual,
            $tamano_pagina,
            $habilitado
        ]);

        if (empty($result)) {
            $mensaje = 'No tiene sku disponibles';

            if ($request->ajax()) {
                return view('fulfillment.turnero.tabla_sku', [
                    'datos_sku' => [],
                    'sku' => $sku,
                    'paginador' => null,
                    'contadores' => collect(),
                ])->withErrors(['error' => $mensaje]);
            } else {
                return view('fulfillment.turnero.turnos', [
                    'datos_sku' => [],
                    'sku' => $sku,
                    'paginador' => null,
                    'contadores' => collect(),
                    'origen_nombre' => $razonSocial ?? '',
                    'nrocliente' => $NRO_CLIENTE,
                    'mail' => $mail,
                    'telefono' => $telefono,
                ])->withErrors(['error' => $mensaje]);
            }
        }

        $total_registros = isset($result[0]->total_registros) ? $result[0]->total_registros : 0;

        $paginador = new LengthAwarePaginator(
            $result,
            $total_registros,
            $tamano_pagina,
            $pagina,
            ['path' => url()->current()]
        );

        // $skus = array_column($materialesSAP, 'sku');

        $usuarioPadreDomicilioPickup = $res_usr;
        //si no está en domicilio
        $domic_remitente = new DomicilioRemitenteController();
        if (isset(json_decode($domic_remitente->traerDomicilio($request))->msg->RAZONSOCIAL)) {
            $razonSocial = json_decode($domic_remitente->traerDomicilio($request))->msg->RAZONSOCIAL;
        } else {
            $razonSocial = $usuarioPadreDomicilioPickup->extradata->razonSocial;
        }

        // dd($contadores);
        $contadoresArray = $contadores ? json_decode($contadores, true) : [];
        // var_dump($contadoresArray);
        $contadoresCollection = collect($contadoresArray);
        // var_dump($contadoresCollection);

        if ($request->ajax()) {
            return view('fulfillment.turnero.tabla_sku', [
                'datos_sku' => $result,
                'sku' => $sku,
                'paginador' => $paginador,
                'contadores' => $contadoresCollection,
            ]);
        } else {
            return view('fulfillment.turnero.turnos', [
                'datos_sku' => $result,
                'sku' => $sku,
                'paginador' => $paginador,
                'contadores' => $contadoresCollection,
                'origen_nombre' => $razonSocial,
                'nrocliente' => $NRO_CLIENTE,
                'mail' => $mail,
                'telefono' => $telefono,
            ]);
        }
    }

    public function getTablaTurnosRetiro(Request $request, $pagina = 0)
    {
        $user = Auth::user();
        $mail = $user->email;
        $datosAdicionales = \App\DatosAdicionales::datosAdicionales($user->id);
        $telefono = $datosAdicionales->TELEFONO ?? null;
        $objCom = new comunesController();
        $res_usr = $objCom->devolverPadreWS();
        $NRO_CLIENTE = $res_usr->extradata->nroCliente;
        $userController = new \App\Http\Controllers\UserController();
        if ($userController->loginCheck() == false) {
            return redirect('/logout');
        }
        try {
            $materialesSAP = $this->cMaterial('C', $NRO_CLIENTE);
            if (!is_array($materialesSAP)) {
                if ($materialesSAP instanceof \Illuminate\Http\JsonResponse) {
                    $data = $materialesSAP->getData(true);
                    $mensaje = $data['error'] ?? 'Error desconocido al consultar materiales.';
                } else {
                    $mensaje = 'El servicio no devolvió una respuesta válida.';
                }

                return view('fulfillment.turnero.turnos_retiro', [
                    'datos_sku' => [],
                    'sku' => null,
                    'paginador' => null,
                    'contadores' => collect(),
                    'origen_nombre' => $res_usr->extradata->razonSocial ?? '',
                    'nrocliente' => $NRO_CLIENTE,
                    'mail' => $mail,
                    'telefono' => $telefono,
                ])
                    ->withErrors(['error' => $mensaje]);
            }
        } catch (\Exception $e) {
            return view('fulfillment.turnero.turnos_retiro', [
                'datos_sku' => [],
                'sku' => null,
                'paginador' => null,
                'contadores' => collect(),
                'origen_nombre' => $res_usr->extradata->razonSocial ?? '',
                'nrocliente' => $NRO_CLIENTE,
                'mail' => $mail,
                'telefono' => $telefono,
            ])->withErrors(['error' => 'No se pudo conectar con el servicio de materiales. Intente nuevamente más tarde.']);
        }
        // $total_registros_sap = count($materialesSAP);
        $accion = "CONSULTA";
        $contadores = $request->input('contadores', null);
        $sku = $request->input('sku', null);

        $descripcion_material = $request->input('descripcion_material', null);
        $tamano_pagina = 100;
        $pagina_actual = 1;
        if ($pagina != 0) {
            $pagina_actual = $pagina;
        }

        $result = DB::select("EXEC SP_WEB_SKU_AMC ?, ?, ?, ?,@pagina = ?, @tamano_pagina = ?, @habilitado = ?", [
            $accion,
            $NRO_CLIENTE,
            $sku,
            $descripcion_material,
            $pagina_actual,
            $tamano_pagina,
            1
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

        $materialesSAPFiltrados = [];
        if (!empty($skus)) {
            // Ejecutar el SP para obtener solo la descripción de los SKUs
            $accion = "CONSULTA";

            $resultadosDB = DB::select("EXEC SP_WEB_SKU_AMC ?, ?, ?, ?, @tamano_pagina=100", [
                $accion,
                $NRO_CLIENTE,
                $sku,
                $descripcion_material,
            ]);
            $materialesSAP = $this->agruparDatosdeSap($resultadosDB, $materialesSAP);
            $materialesSAPFiltrados = array_filter($materialesSAP, function ($item) {
                return $item->disponible != 0;
            });
            $total_registros_sap = count($materialesSAPFiltrados);
        } else {

            $materialesSAP = [];
            $total_registros_sap = 0;

            if ($request->ajax()) {
                return view('fulfillment.turnero.tabla_sku_retiro', [
                    'datos_sku' => [],
                    'sku' => $sku,
                    'paginador' => null,
                    'contadores' => collect(),
                ])->withErrors(['error' => 'No tiene sku disponibles.']);
            } else {
                return view('fulfillment.turnero.turnos_retiro', [
                    'datos_sku' => [],
                    'sku' => $sku,
                    'paginador' => null,
                    'contadores' => collect(),
                    'origen_nombre' => $razonSocial,
                    'nrocliente' => $NRO_CLIENTE,
                    'mail' => $mail,
                    'telefono' => $telefono,
                ])->withErrors(['error' => 'No tiene sku disponibles.']);
            }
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

        // dd($contadores);
        $contadoresArray = $contadores ? json_decode($contadores, true) : [];
        // var_dump($contadoresArray);
        $contadoresCollection = collect($contadoresArray);
        // var_dump($contadoresCollection);

        if ($request->ajax()) {
            return view('fulfillment.turnero.tabla_sku_retiro', [
                'datos_sku' => $materiales_paginados,
                'sku' => $sku,
                'paginador' => $paginador,
                'contadores' => $contadoresCollection,
            ]);
        } else {
            return view('fulfillment.turnero.turnos_retiro', [
                'datos_sku' => $materiales_paginados,
                'sku' => $sku,
                'paginador' => $paginador,
                'contadores' => $contadoresCollection,
                'origen_nombre' => $razonSocial,
                'nrocliente' => $NRO_CLIENTE,
                'mail' => $mail,
                'telefono' => $telefono,
            ]);
        }
    }
    public function obtenerTurnosOcupados()
    {
        $eventos = DB::select('EXEC dbo.WEB_TURNOS_OCUPADOS');
        return response()->json($eventos);
    }

    public function obtenerProductosPorTurno($idTurno)
    {
        $productos = DB::select('EXEC WEB_OBTENER_TURNOS_SKU ?', [$idTurno]);

        return response()->json($productos);
    }

    public function guardarTurno(Request $request)
    {
        // dd($request->all());
        try {
            $form = $request->input('form') ?? $request->input('formRetiro');
            $isFormRetiro = $request->has('formRetiro');
            $formTipo = $isFormRetiro ? null : $form['tipo'];
            $formCantidadUni = $isFormRetiro ? null : $form['cantidaduni'];
            $formUsaSerie = $isFormRetiro ? null : $form['usa_serie'];
            $turno = $request->input('turno');
            $productos = $request->input('productos');
            $cliente = (new comunesController())->devolverPadreWS()->extradata->nroCliente;

            if ($form['quien_trae'] == 0 && isset($form['nombre_proveedor'])) {
                if (mb_strlen($form['nombre_proveedor']) > 255) {
                    return response()->json([
                        'success' => false,
                        'message' => 'El nombre del proveedor no puede superar los 255 caracteres.'
                    ], 422);
                }
            }

            $result = DB::select('EXEC WEB_GUARDAR_TURNO ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?', [
                $cliente,
                1,
                Carbon::parse($turno['start'])->format('Y-m-d H:i:s'),
                Carbon::parse($turno['end'])->format('Y-m-d H:i:s'),
                null,
                $form['tipo_solicitud'],
                $form['tipo_entrega'],
                $formTipo,
                $formCantidadUni,
                $formUsaSerie,
                $form['correo'],
                (string) $form['celular'],
                $form['quien_trae'],
                $form['nombre_proveedor'] = $form['quien_trae'] == 0 ? (string) $form['nombre_proveedor'] : null
            ]);

            $turnoId = $result[0]->id ?? null;

            foreach ($productos as $producto) {
                DB::statement('EXEC WEB_GUARDAR_TURNO_SKU ?, ?, ?', [
                    $turnoId,
                    $producto['sku'],
                    $producto['cantidad']
                ]);
            }

            return response()->json(['success' => true]);
        } catch (\Throwable $e) {
            $msg = $e->getMessage();

            if (str_contains($msg, 'ya tiene un turno asignado')) {
                return response()->json([
                    'success' => false,
                    'message' => 'El cliente ya tiene un turno asignado para esta fecha.'
                ], 400);
            }

            return response()->json([
                'success' => false,
                'message' => 'Error al guardar el turno. Intentalo de nuevo.'
            ], 500);
        }
    }

    public function editarTurno(Request $request)
    {
        try {
            $formedit = $request->input('formedit');
            $productos = $request->input('productos');
            $cliente = (new comunesController())->devolverPadreWS()->extradata->nroCliente;

            foreach ($productos as $producto) {
                DB::select('EXEC WEB_EDITAR_TURNO ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?', [
                    $formedit['turno_id'],
                    $cliente,
                    $formedit['tipo_solicitud'],
                    $formedit['tipo_entrega'],
                    $formedit['tipo_recipiente'],
                    $formedit['cantidad'],
                    $formedit['serie'],
                    $formedit['email'],
                    (string) $formedit['celular'],
                    $formedit['quien_trae'],
                    $formedit['nombre_proveedor'] = $formedit['quien_trae'] == 0 ? (string) $formedit['nombre_proveedor'] : null,
                    $producto['sku'],
                    $producto['cantidad'],
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Turno editado correctamente'
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al editar turno: ' . $e->getMessage()
            ], 500);
        }
    }

    public function editarTurnoRetiro(Request $request)
    {
        try {
            $formedit = $request->input('formedit');
            $productos = $request->input('productos');
            $cliente = (new comunesController())->devolverPadreWS()->extradata->nroCliente;

            $nombreProveedor = ($formedit['quien_trae'] == 0 && !empty($formedit['nombre_proveedor']))
                ? (string) $formedit['nombre_proveedor']
                : null;

            foreach ($productos as $producto) {
                DB::select('EXEC WEB_EDITAR_TURNO ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?', [
                    $formedit['turno_id'],
                    $cliente,
                    $formedit['tipo_solicitud'],
                    $formedit['tipo_entrega'],
                    null,
                    null,
                    null,
                    $formedit['email'],
                    (string) $formedit['celular'],
                    $formedit['quien_trae'],
                    $nombreProveedor,
                    $producto['sku'],
                    $producto['cantidad'],
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Turno editado correctamente'
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al editar turno: ' . $e->getMessage()
            ], 500);
        }
    }

    public function cancelarTurno($id)
    {
        try {
            DB::statement('EXEC WEB_CANCELAR_TURNO @turno_id = ?', [$id]);
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error al cancelar el turno.']);
        }
    }

    public function guardaEnvioTurnoColecta(Request $request)
    {
        try {
            $formColecta = $request->input('formColecta');
            $productos = $request->input('productos');
            $materialColecta = ParametroController::getParametro('MATERIAL_COLECTA');

            $userController = new \App\Http\Controllers\UserController();
            if ($userController->loginCheck() == false) {
                return redirect('/logout');
            }

            $domicilioPickup = Domicilios::where('USU_ID', Auth::id())
                ->where('TIPO_DOMICILIO', 3)
                ->first();

            if (!$domicilioPickup) {
                return response()->json([
                    'success' => false,
                    'message' => 'No tenés configurado un domicilio Colecta. Es necesario para generar la Colecta.'
                ], 400);
            }

            $destino_sucursal = ParametroController::getParametro('origen_sucursal_fulfillment');

            $array = json_decode($destino_sucursal, true);

            $envio = new Envios;

            $envio->origen_nombre = $domicilioPickup->RAZONSOCIAL;
            $envio->origen_localidad = $domicilioPickup->LOCALIDAD;
            $envio->origen_direccion = $domicilioPickup->CALLE;
            $envio->origen_calle = $domicilioPickup->CALLE;
            $envio->origen_altura = $domicilioPickup->ALTURA ?? '-';
            $envio->origen_piso = $domicilioPickup->PISO;
            $envio->origen_departamento = $domicilioPickup->DEPARTAMENTO;
            $envio->origen_observaciones = $domicilioPickup->OBSERVACIONES ?? '';
            $envio->origen_cod_area = $domicilioPickup->COD_AREA_TELEFONO ?? '';
            $envio->origen_telefono = $domicilioPickup->TELEFONO ?? '';
            $envio->origen_celular = $domicilioPickup->CELULAR ?? '';
            $envio->origen_mail = $domicilioPickup->EMAIL ?? '';
            $envio->origen_provincia = $domicilioPickup->PROVINCIA;
            $envio->origen_cp = $domicilioPickup->CP;
            // $envio->origen_sucursal          = $request->origen_sucursal;
            // $envio->origen_sucursal_cotiza   = $request->origen_sucursal;
            $envio->origen_provincia_cotiza = $domicilioPickup->PROVINCIA;
            $envio->origen_cp_cotiza = $domicilioPickup->CP;

            $envio->destino_nombre = isset($array['SUC_NOMBRE']) ? $array['SUC_NOMBRE'] : '';
            $envio->destino_provincia = isset($array['SUC_PROVINCIA']) ? $array['SUC_PROVINCIA'] : '';
            $envio->destino_localidad = isset($array['SUC_LOCALIDAD']) ? strtoupper($array['SUC_LOCALIDAD']) : '';
            $envio->destino_direccion = isset($array['SUC_PARTIDO']) ? strtoupper($array['SUC_PARTIDO']) : '';
            $envio->destino_calle = isset($array['SUC_CALLE']) ? strtoupper($array['SUC_CALLE']) : '';
            $envio->destino_altura = isset($array['SUC_ALTURA']) ? $array['SUC_ALTURA'] : '';
            $envio->destino_piso = '';
            $envio->destino_departamento = '';
            $envio->destino_observaciones = NULL;
            $envio->destino_cod_area = '';
            $envio->destino_cod_area_celular = '';
            $envio->destino_telefono = '';
            $envio->destino_celular = '';
            $envio->destino_mail = '';
            $envio->destino_cp = isset($array['CODIGO_POSTAL']) ? $array['CODIGO_POSTAL'] : '';
            $envio->destino_sucursal = isset($array['CODIGO_SUCURSAL']) ? $array['CODIGO_SUCURSAL'] : '';
            $peso = 1;
            //$peso = $request->peso * 1000;
            $largo = 1;
            $ancho = 1;
            $altura = 1;
            $valor = 1;

            $envio->id_estado = 2; // envio
            $envio->codigo_de_material_SAP = $materialColecta;
            $envio->id_user = Auth::user()->id;
            $envio->peso = $peso;
            $envio->largo = $largo;
            $envio->ancho = $ancho;
            $envio->altura = $altura;
            $envio->valor = $valor;
            $envio->cantidad = 1;
            $envio->tipo_producto = 'A1';
            $envio->user_source_id = Auth::user()->id;
            $envio->tipo_entrega = 'sucursal';
            $envio->logistica = 'drop_off';
            $envio->orderNumber = NULL;
            $envio->FullFilment = 0;

            $envio->save();

            $estadoEnvio = EstadosEnviosController::getEstadoEnvioId('loaded');
            $estadoEnvioEnProceso = EstadosEnviosController::getEstadoEnvioId('payment');

            $envios = Envios::from(DB::raw('web_envios WITH (NOLOCK)'))
                ->whereIn('id_estado', [$estadoEnvio, $estadoEnvioEnProceso])
                ->where('id_user', Auth::user()->id)
                ->whereIn('tipo_producto', ['CP', 'EP', 'UP', 'EU', 'ND'])
                ->limit(1)
                // ->orderBy('origen_provincia', 'ASC')
                // ->orderBy('origen_sucursal', 'DESC')
                ->orderBy('id', 'DESC')
                ->get();
            $cliente = (new comunesController())->devolverPadreWS()->extradata->nroCliente;

            DB::select('EXEC WEB_GUARDAR_TURNO ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?', [
                $cliente,
                1,
                null,
                null,
                null,
                $formColecta['tipo_solicitud'],
                $formColecta['tipo_entrega'],
                $formColecta['tipo'],
                $formColecta['cantidaduni'],
                $formColecta['usa_serie'],
                $formColecta['correo'],
                (string) $formColecta['celular'],
                null,
                null
            ]);

            foreach ($productos as $producto) {
                DB::select('EXEC dbo.[WEB_ALTA_SKU] ?, ?, ?, ?, ?', [
                    $envio->id,
                    $producto['sku'],
                    $producto['cantidad'],
                    $formColecta['tipo'],
                    $formColecta['cantidaduni']
                ]);
            }

            return response()->json([
                'success' => true,
                'id_envio' => $envio->id
            ]);
        } catch (\Throwable $e) {

            return response()->json([
                'success' => false,
                'message' => 'Error al generar el Envio colecta. Intentalo de nuevo.' . $e->getMessage()
            ], 500);
        }
    }
    public function guardaEnvioTurnoRetiro(Request $request)
    {
        try {
            $formRetiro = $request->input('formRetiro');
            $productos = $request->input('productos');

            $userController = new \App\Http\Controllers\UserController();
            if ($userController->loginCheck() == false) {
                return redirect('/logout');
            }

            $destino_sucursal = ParametroController::getParametro('origen_sucursal_fulfillment');

            $array = json_decode($destino_sucursal, true);

            $envio = new Envios;

            $envio->origen_nombre = isset($array['SUC_NOMBRE']) ? $array['SUC_NOMBRE'] : '';
            $envio->origen_localidad = isset($array['SUC_LOCALIDAD']) ? strtoupper($array['SUC_LOCALIDAD']) : '';
            $envio->origen_direccion = isset($array['SUC_PARTIDO']) ? strtoupper($array['SUC_PARTIDO']) : '';
            $envio->origen_calle = isset($array['SUC_CALLE']) ? strtoupper($array['SUC_CALLE']) : '';
            $envio->origen_altura = isset($array['SUC_ALTURA']) ? $array['SUC_ALTURA'] : '';
            $envio->origen_piso = '';
            $envio->origen_departamento = '';
            $envio->origen_observaciones = NULL;
            $envio->origen_cod_area = '';
            $envio->origen_telefono = '';
            $envio->origen_celular = '';
            $envio->origen_mail = '';
            $envio->origen_provincia = isset($array['SUC_PROVINCIA']) ? $array['SUC_PROVINCIA'] : '';
            $envio->origen_cp = isset($array['CODIGO_POSTAL']) ? $array['CODIGO_POSTAL'] : '';
            // $envio->origen_sucursal          = $request->origen_sucursal;
            // $envio->origen_sucursal_cotiza   = $request->origen_sucursal;
            $envio->origen_provincia_cotiza = isset($array['SUC_PROVINCIA']) ? $array['SUC_PROVINCIA'] : '';
            $envio->origen_cp_cotiza = isset($array['CODIGO_POSTAL']) ? $array['CODIGO_POSTAL'] : '';

            $envio->destino_nombre = isset($array['SUC_NOMBRE']) ? $array['SUC_NOMBRE'] : '';
            $envio->destino_provincia = isset($array['SUC_PROVINCIA']) ? $array['SUC_PROVINCIA'] : '';
            $envio->destino_localidad = isset($array['SUC_LOCALIDAD']) ? strtoupper($array['SUC_LOCALIDAD']) : '';
            $envio->destino_direccion = isset($array['SUC_PARTIDO']) ? strtoupper($array['SUC_PARTIDO']) : '';
            $envio->destino_calle = isset($array['SUC_CALLE']) ? strtoupper($array['SUC_CALLE']) : '';
            $envio->destino_altura = isset($array['SUC_ALTURA']) ? $array['SUC_ALTURA'] : '';
            $envio->destino_piso = '';
            $envio->destino_departamento = '';
            $envio->destino_observaciones = NULL;
            $envio->destino_cod_area = '';
            $envio->destino_cod_area_celular = '';
            $envio->destino_telefono = '';
            $envio->destino_celular = '';
            $envio->destino_mail = '';
            $envio->destino_cp = isset($array['CODIGO_POSTAL']) ? $array['CODIGO_POSTAL'] : '';
            $envio->destino_sucursal = isset($array['CODIGO_SUCURSAL']) ? $array['CODIGO_SUCURSAL'] : '';
            $peso = 1;
            //$peso = $request->peso * 1000;
            $largo = 1;
            $ancho = 1;
            $altura = 1;
            $valor = 1;

            $envio->id_estado = 2; // envio
            $envio->codigo_de_material_SAP = null;
            $envio->id_user = Auth::user()->id;
            $envio->peso = $peso;
            $envio->largo = $largo;
            $envio->ancho = $ancho;
            $envio->altura = $altura;
            $envio->valor = $valor;
            $envio->cantidad = 1;
            $envio->tipo_producto = '02';
            $envio->user_source_id = Auth::user()->id;
            $envio->tipo_entrega = 'sucursal';
            $envio->logistica = 'drop_off';
            $envio->orderNumber = NULL;
            $envio->FullFilment = 2;

            $envio->save();

            $estadoEnvio = EstadosEnviosController::getEstadoEnvioId('loaded');
            $estadoEnvioEnProceso = EstadosEnviosController::getEstadoEnvioId('payment');

            $envios = Envios::from(DB::raw('web_envios WITH (NOLOCK)'))
                ->whereIn('id_estado', [$estadoEnvio, $estadoEnvioEnProceso])
                ->where('id_user', Auth::user()->id)
                ->whereIn('tipo_producto', ['CP', 'EP', 'UP', 'EU', 'ND'])
                ->limit(1)
                // ->orderBy('origen_provincia', 'ASC')
                // ->orderBy('origen_sucursal', 'DESC')
                ->orderBy('id', 'DESC')
                ->get();

            foreach ($productos as $producto) {
                DB::select('EXEC dbo.[WEB_ALTA_SKU] ?, ?, ?, ?, ?', [
                    $envio->id,
                    $producto['sku'],
                    $producto['cantidad'],
                    null,
                    null
                ]);
            }

            // if ($envio->FullFilment == 2) {
            //     $results = DB::select('exec dbo.[WEB_COTIZAR_RETIRO_FULFILLMENT] ?, ?', [$envio->id, 'R']);
            //     if (count($results) > 0 && isset($results[0]->codigo_de_material_SAP)) {
            //         $envio->codigo_de_material_SAP = $results[0]->codigo_de_material_SAP;
            //         $envio->save();
            //     }
            // }

            return response()->json([
                'success' => true,
                'id_envio' => $envio->id
            ]);
        } catch (\Throwable $e) {

            return response()->json([
                'success' => false,
                'message' => 'Error al generar el Envio colecta. Intentalo de nuevo.' . $e->getMessage()
            ], 500);
        }
    }

    public function validarDomicilioColecta()
    {
        $domicilioPickup = Domicilios::where('USU_ID', Auth::id())
            ->where('TIPO_DOMICILIO', 3)
            ->where('ACTIVO', 1)
            ->first();

        if (!$domicilioPickup) {
            return response()->json([
                'success' => false,
                'message' => 'No tenés configurado un domicilio Colecta. Es necesario para generar la Colecta.'
            ], 400);
        }

        return response()->json(['success' => true]);
    }

    public function agregarProductoBolsa(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }
        //  echo phpversion();
        $productos = $request->input('productos');
        $objetos = [];
        $maxAncho = 0;
        $maxLargo = 0;
        $sumaAlto = 0;
        foreach ($productos as $item) {
            $cantidad = (int) $item['cantidad'];
            $alto = (float) $item['alto'];
            $ancho = (float) $item['ancho'];
            $largo = (float) $item['largo'];

            for ($i = 0; $i < $cantidad; $i++) {
                $objetos[] = [$ancho, $alto, $largo];
                if ($ancho > $maxAncho) {
                    $maxAncho = $ancho;
                }

                if ($largo > $maxLargo) {
                    $maxLargo = $largo;
                }
                $sumaAlto += $alto;
            }
        }
        $totalObjetos = count($objetos);
        $param = ParametroController::getParametro('BOLSA_FULLFILLMENT_MEDIDAS');

        // dd($param);
        $medidas = json_decode($param, true);

        $bolsas = collect($medidas)->map(function ($medida) {
            return new BolsaVolumenConstante($medida['alto'], $medida['ancho']);
        })->toArray();
        // $bolsas = [
        //     new BolsaVolumenConstante(20, 32),
        //     new BolsaVolumenConstante(30, 45),
        //     new BolsaVolumenConstante(43, 54),
        //     // new BolsaVolumenConstante(32, 54),
        // ];

        $result = null;

        foreach ($bolsas as $bolsa) {
            $result = null;
            $ok = true;

            foreach ($objetos as $objeto) {
                list($ancho, $alto, $largo) = $objeto;
                $result = $bolsa->agregarObjeto($largo, $ancho, $alto);
                if (!$result['success'] && $totalObjetos === 1) {
                    // Agregar manualmente si entra en volumen
                    $volumenObjeto = $largo * $ancho * $alto;

                    $bolsa->volumenOcupado += $volumenObjeto;
                    $bolsa->volumenDisponible -= $volumenObjeto;

                    $bolsa->objetos[] = [
                        'largo' => $largo,
                        'ancho' => $ancho,
                        'alto' => $alto
                    ];

                    $result = [
                        'success' => true,
                        'mensaje' => 'Objeto único agregado aunque exceda las medidas.',
                        'volumenDisponible' => $bolsa->getVolumenDisponible(),
                        'volumenOcupado' => $bolsa->getVolumenOcupado()
                    ];
                }
                if (!$result['success']) {
                    $ok = false;
                    break;
                }
            }

            if ($ok && $result['success']) {
                // Calcular dimensiones cúbicas aproximadas
                $lado = round(pow($result['volumenOcupado'], 1 / 3), 2);
                $result['dimensiones']['ancho'] = $maxAncho; //$lado;
                $result['dimensiones']['largo'] = $maxLargo; //$lado;
                $result['dimensiones']['alto'] = $sumaAlto; //$lado;
                break; // ya encontramos una bolsa que funcionó
            }
        }

        return response()->json([
            'exito' => $result['success'],
            'dimensiones' => $result,
            'objetos' => $objetos
        ]);

    }
    public function getMaterialArmadoFulfillment(Request $request)
    {
        $objCom = new comunesController();
        $usuarioPadre = $objCom->devolverPadre();
        $idCliente = $usuarioPadre->extradata->nroCliente;

        $estadoPedido = EstadosPedidosController::getEstadoPedidoId('checkout');
        $pedidosCheckout = Pedidos::where('id_estado_pedido', $estadoPedido)
            ->where('id_user', Auth::id())
            ->orderBy('created_at', 'DESC')
            ->limit(1)
            ->get();
        $datos = array();
        $datos = array(
            "nroOrdenPedido" => $pedidosCheckout[0]->id,
            "nroCliente" => $idCliente,
        ); //987654
        // Convertir a gramos (1 kg = 1000 g)
        $pesoKg = (float) $request->ePeso;

        $pesoGramos = (int) ($pesoKg * 1000);
        // dd($request->all());
        $results = DB::select('exec dbo.[WEB_FULFILLMENT_OBTENER_MATERIAL_ARMADO] ?', [$pesoGramos]);
        // dd($results);
        $datos["listaDeEnviosAPreimponer"][] = array(
            "materialSAP" => $results[0]->codigo_de_material_SAP,
            "cantidad" => 1,
            "marcaFranqueo" => "",
            "cupon" => "",
            "materialPickup" => null,
            // "fechaPickup" => $envio->logistica == 'pickup' ? $resultArrayNovedadesPickUp->entity->fecha_prox_pickup : null,
            "fechaPickup" => null
        );
        $ws = new WSController();

        // Obtengo URL
        $url = WSController::getWS('realizarCotizacion');
        $result = $ws->clientMetodPost($url, $datos);

        $resultArray = json_decode($result);
        return response()->json([
            'success' => true,
            'data' => $resultArray
        ]);
    }
    public function procesarReserva($accion, $nroCliente, $reserva)
    {
        $username = ParametroController::getParametro('USR_CUPONES');
        $password = ParametroController::getParametro('PWD_CUPONES');
        $passresuelta = ParametroController::encrypt_decrypt('decrypt', $password) ?: $password;

        $url = WSController::getWS('urlReservaFulFillment');

        $soapBody = '
        <soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/" xmlns:urn="urn:correoargentino.com:MiCorreo:ABMC_Materiales">
            <soapenv:Header/>
            <soapenv:Body>
                <urn:MT_CA_Reserva_Req>
                    <Cliente>
                        <accion>' . $accion . '</accion>
                        <cliente>' . $nroCliente . '</cliente>
                        <Reserva>12835</Reserva>
                    </Cliente>              
                </urn:MT_CA_Reserva_Req>
            </soapenv:Body>
        </soapenv:Envelope>';

        $client = new Client();

        try {
            $response = $client->post($url, [
                'auth' => [$username, $passresuelta],
                'headers' => [
                    'Content-Type' => 'text/xml; charset=utf-8',
                    'SOAPAction'   => '""',
                ],
                'body' => $soapBody,
            ]);

            return response()->json([
                'success' => true,
                'raw_response' => (string) $response->getBody()
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
                'raw_response' => method_exists($e, 'getResponse') && $e->getResponse()
                    ? (string) $e->getResponse()->getBody()
                    : null,
            ], 500);
        }
    }
    public function consultarEstadoReserva($nroCliente, $reserva)
    {
        $username = ParametroController::getParametro('USR_CUPONES');
        $password = ParametroController::getParametro('PWD_CUPONES');
        $passresuelta = ParametroController::encrypt_decrypt('decrypt', $password) ?: $password;

        $url = WSController::getWS('urlReservaFulFillment');
        $accion = 'C';

        $soapBody = '
        <soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/" xmlns:urn="urn:correoargentino.com:MiCorreo:ABMC_Materiales">
            <soapenv:Header/>
            <soapenv:Body>
                <urn:MT_CA_Reserva_Req>
                    <Cliente>
                        <accion>'.$accion.'</accion>
                        <cliente>'.$nroCliente.'</cliente>
                        <Reserva>'.$reserva.'</Reserva>
                    </Cliente>              
                </urn:MT_CA_Reserva_Req>
            </soapenv:Body>
        </soapenv:Envelope>';

        $client = new Client();

        try {
            $response = $client->post($url, [
                'auth' => [$username, $passresuelta],
                'headers' => [
                    'Content-Type' => 'text/xml; charset=utf-8',
                    'SOAPAction'   => '""',
                ],
                'body' => $soapBody,
            ]);

            $raw = (string) $response->getBody();


            if (preg_match('/<estado>(.*?)<\/estado>/', $raw, $matches)) {
                $estado = strtoupper(trim($matches[1]));

                switch ($estado) {
                    case 'PENDIENTE':
                        return 'En preparación';
                    case 'TRATADO':
                        return 'Empaquetado';
                    case 'CANCELADO':
                        return 'Cancelado';
                    case 'EXPEDIDO':
                        return 'Expedido';
                    default:
                        return $matches[1];
                }
            }

            return "No disponible";

        } catch (\Exception $e) {
            CustomLogger::logError(7667, "Error en la comunicación con el servicio de CA_Reserva de SAP ");
            return "No disponible"; 
        }
    }

    public function accionCancelar($nroCliente, $reserva)
    {
        $username = ParametroController::getParametro('USR_CUPONES');
        $password = ParametroController::getParametro('PWD_CUPONES');
        $passresuelta = ParametroController::encrypt_decrypt('decrypt', $password) ?: $password;

        $url = WSController::getWS('urlReservaFulFillment');

        $soapBody = '
        <soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/" xmlns:urn="urn:correoargentino.com:MiCorreo:ABMC_Materiales">
            <soapenv:Header/>
            <soapenv:Body>
                <urn:MT_CA_Reserva_Req>
                    <Cliente>
                        <accion>A</accion>
                        <cliente>' . $nroCliente . '</cliente>
                        <Reserva>' . $reserva . '</Reserva>
                    </Cliente>              
                </urn:MT_CA_Reserva_Req>
            </soapenv:Body>
        </soapenv:Envelope>';

        $client = new Client();

        try {
            $response = $client->post($url, [
                'auth' => [$username, $passresuelta],
                'headers' => [
                    'Content-Type' => 'text/xml; charset=utf-8',
                    'SOAPAction'   => '""',
                ],
                'body' => $soapBody,
            ]);

            $raw = (string) $response->getBody();

            $estado = $this->extraerValorXML($raw, 'estado');
            $observacion = $this->extraerValorXML($raw, 'observacion');

            if (strtoupper($estado) === 'OK') {
                return $estado;
            } else {
                CustomLogger::logError(7670, "Error en cancelación (Reserva $reserva). Estado: $estado - Obs: $observacion");
                return $estado;
            }

        } catch (\Exception $e) {
            CustomLogger::logError(7667, "Error en la comunicación con el servicio de CA_Reserva de SAP ");
            return "No disponible"; 
        }
    }
}
