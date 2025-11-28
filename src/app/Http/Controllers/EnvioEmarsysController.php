<?php

namespace App\Http\Controllers;

use App\CustomLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Exception;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\File;

class EnvioEmarsysController extends Controller
{
    public function cargaArchivo()
    {
        $mensaje = null;
        $exito = null;
        $directorioSalida = ParametroController::getParametro('EMARSYS_PATH') . '/salida';
        $directorioProcesados = ParametroController::getParametro('EMARSYS_PATH') . '/procesados';
        $ultimodiagenerado = ParametroController::getParametro('EMARSYS_ULTIMO_DIA_GENERADO');
        $emarsysEstado = ParametroController::getParametro('EMARSYS_API_HABILITADO');

        if ($emarsysEstado !== 'SI') {
            $mensaje = 'La generación de archivos está deshabilitada por configuración.';
            $exito = false;
            CustomLogger::logError(121, $mensaje);
            return view('envioemarsys', compact('mensaje', 'exito'));
        }
        // $fecha = '2024-10-18';
        $fechaActual = date('Y-m-d');
        // $fechaUltimoDiaGenerado = $ultimodiagenerado ? date('Y-m-d', strtotime($ultimodiagenerado)) : null;
        $fechaGeneracion = $ultimodiagenerado ? date('Y-m-d', strtotime($ultimodiagenerado . ' +1 day')) : $fechaActual;

        if($fechaActual == $ultimodiagenerado){
            $mensaje = 'El archivo no se puede regenerar para el día de hoy porque ya fue generado.';
            $exito = false;
            CustomLogger::logError(122, $mensaje);
            return view('envioemarsys', compact('mensaje', 'exito'));
        }
        if (empty($ultimodiagenerado)) {
            $this->actualizarParametro('EMARSYS_ULTIMO_DIA_GENERADO', $fechaActual);
        }
        try {
                $datos = DB::select('exec dbo.[WEB_ENVIO_EMARSYS] ?', [$fechaGeneracion]);
                if (empty($datos)) {
                    $mensaje = 'No se encontraron datos para generar el archivo CSV.';
                    $exito = false;
                    CustomLogger::logError(105, $mensaje);

                    if ($fechaGeneracion != $ultimodiagenerado && $fechaGeneracion <= $fechaActual) {
                        // $this->actualizarParametro('EMARSYS_ULTIMO_DIA_GENERADO', $fechaGeneracion);
                        DB::update("UPDATE WEB_GEN_PARAMETROS SET VALOR = ? WHERE ID = ?", [$fechaGeneracion, 'EMARSYS_ULTIMO_DIA_GENERADO']);
                    }
                } else {
                    $nombreArchivo = 'sales_items_' . date('Ymd', strtotime($fechaGeneracion)) . '.csv';
                    $pathSalida = storage_path($directorioSalida);
                    $pathProcesados = storage_path($directorioProcesados);
    
                    if (!File::exists($pathSalida)) {
                        File::makeDirectory($pathSalida, 0777, true, true);
                    }
                    if (!File::exists($pathProcesados)) {
                        File::makeDirectory($pathProcesados, 0777, true, true);
                    }

                    $csvFile = $pathSalida . '/' . $nombreArchivo;
                    $fileHandle = fopen($csvFile, 'w');
    
                    if ($fileHandle === false) {
                        $mensaje = 'No se pudo crear el archivo CSV.';
                        $exito = false;
                        CustomLogger::logError(106, $mensaje);
                        return view('envioemarsys', compact('mensaje', 'exito'));
                    }
    
                    fputcsv($fileHandle, ['item', 'price', 'order', 'timestamp', 'email', 'quantity', 's_logistica'], ',', '"');
    
                    foreach ($datos as $fila) {
                        $precioUnitario = !is_null($fila->precioUnitario) ? preg_replace("/\r|\n/", "", $fila->precioUnitario) : '';

                        if ($precioUnitario !== '') {
                            $precioUnitario = str_replace(',', '.', $precioUnitario);
                            $precioUnitario = preg_replace('/[^\d.-]/', '', $precioUnitario); 

                            $precioUnitario = floatval($precioUnitario);
                            if ($precioUnitario == 0) {
                                $precioUnitario = '0.00';
                            }
                        }
                        $csvRow = [
                            !is_null($fila->codigo_de_material_SAP) ? preg_replace("/\r|\n/", "", $fila->codigo_de_material_SAP) : '',
                            $precioUnitario,
                            !is_null($fila->numero_oferta) ? preg_replace("/\r|\n/", "", $fila->numero_oferta) : '',
                            !is_null($fila->updated_at) ? preg_replace("/\r|\n/", "", date('Y-m-d\TH:i:s\Z', strtotime($fila->updated_at))) : '',
                            !is_null($fila->email) ? preg_replace("/\r|\n/", "", $fila->email) : '',
                            !is_null($fila->cantidad) ? preg_replace("/\r|\n/", "", $fila->cantidad) : '',
                            !is_null($fila->logistica) ? preg_replace("/\r|\n/", "", $fila->logistica) : ''
                        ];
    
                        foreach ($csvRow as $campo => $valor) {
                            $valor = str_replace('"', '""', $valor);
                            if (strlen($valor) > 65536) { // 64KB
                                $mensaje = "El campo excede el tamaño máximo de 64KB.";
                                $exito = false;
                                CustomLogger::logError(108, $mensaje);
                                return view('envioemarsys', compact('mensaje', 'exito'));
                            }
                        }
    
                        if (count($csvRow) > 255) {
                            $mensaje = "Se han excedido las 255 columnas en el CSV.";
                            $exito = false;
                            CustomLogger::logError(109, $mensaje);
                            return view('envioemarsys', compact('mensaje', 'exito'));
                        }
    
                        fputcsv($fileHandle, array_map(function($item) {
                            return mb_convert_encoding($item, 'UTF-8');
                        }, $csvRow), ',', '"');
                    }
    
                    fclose($fileHandle);
    
                    if (File::exists($pathSalida)) {
                        $mensaje = 'El archivo CSV se generó correctamente como ' . $nombreArchivo;
                        $exito = true;
                        CustomLogger::logError(110, $mensaje);

                        if ($fechaGeneracion != $ultimodiagenerado && $fechaGeneracion <= $fechaActual) {
                            $this->actualizarParametro('EMARSYS_ULTIMO_DIA_GENERADO', $fechaGeneracion);
                        }
                    }else{
                        $mensaje = 'No se pudo generar el archivo CSV.';
                        $exito = false;
                        CustomLogger::logError(111, $mensaje);
                    }

                    $envio = $this->enviarEmarsys($csvFile);

                    if ($envio['exito']) {
                        $archivoProcesado = $pathProcesados . '/' . $nombreArchivo;
                        File::move($csvFile, $archivoProcesado);
                        CustomLogger::logError(115, 'Archivo '.$nombreArchivo.' movido a la carpeta procesados.');
                       
                    } else {
                        $mensaje = 'El archivo '.$nombreArchivo.' no se pudo enviar a Emarsys y permanecerá en la carpeta de salida.';
                        $exito = false;
                        CustomLogger::logError(116, $mensaje);
                    }

                    $archivosPendientes = File::files(storage_path($directorioSalida));
                    $this->procesarArchivosPendientes($archivosPendientes, $directorioProcesados);

                    return view('envioemarsys', compact('mensaje', 'exito'));
                }
        } catch (Exception $e) {
            $mensaje = 'Hubo un error al generar el archivo CSV: ' . $e->getMessage();
            $exito = false;
            CustomLogger::logError(111, $mensaje);
        }
    
        return view('envioemarsys', compact('mensaje', 'exito'));
    }
    private function procesarArchivosPendientes($archivosPendientes, $directorioProcesados)
    {
        foreach ($archivosPendientes as $archivoPendiente) {
            $pathArchivoPendiente = $archivoPendiente;
            $envioPendiente = $this->enviarEmarsys($pathArchivoPendiente);

            if ($envioPendiente['exito']) {
                $archivoProcesado = storage_path($directorioProcesados) . '/' . basename($archivoPendiente);
                File::move($pathArchivoPendiente, $archivoProcesado);
                CustomLogger::logError(119, 'Archivo pendiente ' . basename($archivoPendiente) . ' enviado y movido a la carpeta procesados.');
            } else {
                CustomLogger::logError(120, 'El archivo pendiente ' . basename($archivoPendiente) . ' no se pudo enviar y permanece en la carpeta de salida.');
            }
        }
    }   
    private function actualizarParametro($nombreParametro, $nuevoValor)
    {
        DB::update('UPDATE WEB_GEN_PARAMETROS SET VALOR = ? WHERE ID = ?', [$nuevoValor, $nombreParametro]);
    }
        private function enviarEmarsys($csvFile)
    {
        $client = new Client();
        $urlApi = ParametroController::getParametro('EMARSYS_API_URL_ENVIO');
        $token = ParametroController::getParametro('EMARSYS_API_TOKEN');
        $nombreArchivo = basename($csvFile);
    
        try {
            $response = $client->post($urlApi, [
                'headers' => [
                    'Authorization' => "Bearer $token",
                    'Content-Type' => 'text/csv',
                    'Accept' => 'text/plain',
                    
                ],
                'body' => fopen($csvFile, 'r'),
            ]);
    
            if ($response->getStatusCode() == 200) {
                $mensaje = 'Archivo '.$nombreArchivo.' enviado correctamente a Emarsys.';
                $exito = true;
                CustomLogger::logError(112, 'Archivo '.$nombreArchivo.' enviado correctamente a Emarsys.');
            } else {
                $mensaje = 'Error al enviar el archivo '.$nombreArchivo.' a Emarsys: ' . $response->getBody();
                $exito = false;
                CustomLogger::logError(113, 'Error al enviar el archivo '.$nombreArchivo.' a Emarsys: ' . $response->getBody());
            }
        } catch (Exception $e) {
            $mensaje = 'Hubo un error al enviar el archivo '.$nombreArchivo.' a Emarsys: ' . $e->getMessage();
            $exito = false;
            CustomLogger::logError(114, 'Hubo un error al enviar el archivo '.$nombreArchivo.' a Emarsys: ' . $e->getMessage());
        }
        return compact('mensaje', 'exito');
    }    
}
