<?php

namespace App\Http\Controllers;

// use App\comunes;
use App\Envios;
// use App\Pedidos;
// use App\EstadosPedidos;
// use App\EstadosEnvios;
// use App\PedidosHistorial;
// use App\MediosDePago;
// use App\Parametros;
// use App\DatosAdicionales;
// use App\Http\Controllers\datosAdicController;
use App\Http\Controllers\comunesController;
use App\Http\Controllers\WSController;
// use App\Http\Controllers\SucursalesController;
// use App\Http\Controllers\PedidosController;
// use App\Http\Controllers\EnviosRepositorioController;
// use App\Http\Controllers\PickUPController;
// use App\Domicilios;
// use App\Mail\ErrorMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
// use Route;
// use App\Http\Controllers\Redirect;
// use Illuminate\Support\Facades\Validator;
// use DateTime;
// use Session;
use Illuminate\Support\Facades\Storage;

use App\Models\SucursalTemp;
include_once('../lib/tcpdf/fpdf_merge.php');
include '../lib/tcpdf/PDFMerger.php';

use PDFMerger\PDFMerger;
use Response;

class RotuloController extends Controller
{
    public function __construct(){
        $this->middleware('auth');
    }

    public function getRotulo(Request $request, $rm ='')
    {
    	//dd("probando metodo", $request->all());

		 if( Auth::user()){
			//dd('break', $request->_token);
			//$sessionToken = $request->session()->token();
			$sessionToken = $request->_token;

			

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
					     $datoENVs = Envios::whereIn( 'id_user', $usuariosId )->where([['id','=', $request->id]])->get();
               else $datoENVs = Envios::whereIn( 'id_user', $usuariosId )->whereIn('id', $listENV)->get();
					
            }
            else{
            	
               if (sizeof($listENV) == 1){
					     $datoENVs = Envios::where([['id_user','=',$usu_id],['id','=', $request->id]])->get();

					     if ($datoENVs->isEmpty()){ //es el hijo
					     		
					     		$datoENVs = Envios::where([['id_user','=',$objCom->devolverPadre()->id],['id','=', $request->id]])->get();
					     }
					     
               }
               else 
               	$datoENVs = Envios::where([['id_user','=',$usu_id]])->whereIn('id', $listENV)->get();

               //dd($usu_id, $request->all(), $datoENVs);
				}

            if ( ( COUNT($datoENVs) == 0 ) ) {
			      echo "Error en generacion de rotulos";
            }
            else {
               ///------ BEGIN cicloEnvios - Ciclando envios segun rotulos pedidos (uno o mas)
               foreach ($datoENVs as $datoENV) {
                  if ( (!isset($datoENV->tn)) || (!isset($datoENV->id_estado)) ) {
 				         if (!isset($datoENV->id_estado))
					           echo "Error al generar el rotulo, verifique el envio (TN " . $datoENV->tn . ")";
				         else echo "Error al generar el rotulo para el envio (TN " . $datoENV->tn . ")";
                  }  
                  else {
					      $id_estado  = $datoENV->id_estado;
					      $datoEstado = DB::table('estados_envios')->where([['id','=',$id_estado]])->get();

					      if ( COUNT($datoEstado) == 0 ){
						      echo "Error al generar el rotulo, verifique su estado. (TN " . $datoENV->tn . ")";
                     }
                     else {
      						$estado_codigo = $datoEstado[0]->estado;

						      if (strtoupper($estado_codigo) == "CANCEL"){
							      echo "Error al generar el rotulo, verifique el estado del envio. (TN " . $datoENV->tn . ")";
                        }
                        else {
							      $nroVendedor = $datoENV->ven_codigo;
							      $nTN         = $datoENV->tn;
							      $datos       = array("nroCliente" => $nroCliente, "nroVendedor" => $nroCliente, "nTN" => $nTN); 
							      $result      = $ws->clientMetod($url, $datos, "POST");
							      $resrotulos  = json_decode($result);

							     // dd($url, $datos,$resrotulos);
      
							      if (!isset($resrotulos->entity)){
								      echo "Error al generar el rotulo (contenido desconocido - TN " . $datoENV->tn . ")";	
                           }
								   elseif ( (!isset($resrotulos->msg)) || (strtoupper($resrotulos->msg) != 'OK') ){
									   echo 'Error al obtener el rotulo';
                           }
                           else	{
								      $rotulos = $resrotulos->entity;
								      $rotPDF[]= base64_decode($rotulos->fileBase64 . $rotulos->fileBase64);					
                           }
                        }
                     }
						}								
			      }
               ///------ END cicloEnvios

               if (isset($rotPDF) && sizeof($rotPDF) > 0) {
                  /*
                  $merge = new FPDF_Merge();

                  foreach ($rotPDF as $pdf64) {
                     $merge->add($pdf64);
                  }
                   */
                  $rotulo = false;

                  foreach ($rotPDF as $pdf64) {
                     $rotulo .= $pdf64;
                  }

                  Storage::disk('local')->put('pdfs/'.Auth::id().'-'.$request->id.'.pdf', $rotulo);

						if ($rm == '') {
                            header('Content-Type: application/pdf');
                            echo $rotulo;
                        }

						//die();
					}
				}
			}

       }
       else	{
		  	 return redirect('/app');
		 }
	}

    public function rotuloMasivo(){
        return view('rotMasivoPdfs');
    }

    public function generarRotulos(Request $request){
      //borrar antes de empezar todos los archivos del usuario y el merge tambien
        array_map('unlink', glob('../storage/app/pdfs/'. Auth::id().'*'));

      $ids = explode(";", $request->ids);



        //recibimos varios ids, los guardamos uno a uno
        foreach ($ids as $id) {
        		
        		$request2 = new Request();
		 	
		 		$request2->merge([
		 			'_token' => $request->_token,
		 			'id' => $id
		 		]);

				$this->getRotulo($request2,'RM');
        }



        //mezclas y devolves

        $usu_id       = Auth::id();

       $pdf_merge = new PDFMerger;

        $listENV = glob('../storage/app/pdfs/'.$usu_id.'*');


        foreach ($listENV as $file_envio) {
            $pdf_merge->addPDF($file_envio, '1');
        }

        //si el pdf es cero no hacer merge

        $pdf_merge->merge('file', '../storage/app/pdfs/merge_'.$usu_id.'.pdf');

        array_map('unlink', glob('../storage/app/pdfs/'.$usu_id.'*'));



    }

     public function getPdf(){


     	$filename = '../storage/app/pdfs/merge_'.Auth::id().'.pdf';

		$path = storage_path($filename);

         if (file_exists($path)){

             return Response::make(file_get_contents($path), 200, [
                 'Content-Type' => 'application/pdf',
                 'Content-Disposition' => 'inline; filename="'.$filename.'"'
             ]);

         }
         else {
             dd('No existe el archivo del merge');

         }



     }
}

