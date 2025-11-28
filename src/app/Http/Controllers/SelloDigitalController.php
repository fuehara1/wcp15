<?php

namespace App\Http\Controllers;

use App\Envios;
use App\User;

use App\Http\Controllers\comunesController;
use App\Http\Controllers\WSController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;



include_once('../lib/tcpdf/fpdf_merge.php');
include '../lib/tcpdf/PDFMerger.php';

//require_once('../lib/impresionSelloDigital.class.php');
//use App\Models\ImpresionSelloDigital;


use PDFMerger\PDFMerger;
use Response;

class SelloDigitalController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // public function index()
    // {
    // 	return view('sello_digital.index');
    // }

    public function getSello(Request $request)
    {
    	$user_id = Auth::user()->user_id;

    	if ($user_id) {
    		$nro_cliente = User::find($user_id)->nrocliente;
    	} else {
    		$nro_cliente = Auth::user()->nrocliente;
    	}

		$postdata = http_build_query(
		    array(
				'CLI_FAP' 		=> $nro_cliente, //$request->CLI_FAP, //'62426', //
				'VEN_CODIGO' 	=> $nro_cliente, //$request->VEN_CODIGO, //'16276', //
				'TN' 			=> $request->id, //$request->TN, //'HC857409046AR', //
				'tipo' 			=> 'SELLO_DIGITAL', // 'SELLO_DIGITAL',
				'salida' 		=> 'I',
				'controlador' 	=> 'ctrlImpresionRotuloPdf',
				'accion' 		=> 'imprimir',
				'id_pdf' 		=> '',
				'VALIDA_TN' 	=> 'N',
				'CLI_CODIGO' 	=> $nro_cliente, //$request->CLI_CODIGO, //'62426', //
				'_token' 	=> $request->_token,
		    )
		);

		$opts = array('http' =>
		    array(
		        'method'  => 'POST',
		        'header'  => 'Content-Type: application/x-www-form-urlencoded',
		        'content' => $postdata
		    )
		);

		//dd($postdata, $opts, $request->all());

		$context  = stream_context_create($opts);

		$url_ecom = ParametroController::getParametro('URL_ECOM_SELLO_DIGITAL');
		
		if ($url_ecom == null) {
			return;
		}

		$rotulo = file_get_contents($url_ecom, false, $context);

		if ($rotulo == null) {
			return;
		}

		Storage::disk('local')->put('pdfs/sellos/'.Auth::id().'-'.$request->id.'.pdf', $rotulo);

    	//header('Content-Type: application/pdf');
    	//echo $rotulo;
	}

	public function generarSellos(Request $request){
    //borrar antes de empezar todos los archivos del usuario y el merge tambien
    array_map('unlink', glob('../storage/app/pdfs/sellos/'. Auth::id().'*'));

    $ids = explode(";", $request->ids);

    //recibimos varios ids, los guardamos uno a uno
    foreach ($ids as $id) {    		
		$request2 = new Request();
 	
 		$request2->merge([
 			'_token' => $request->_token,
 			'id' => $id
 		]);

		$this->getSello($request2,'RM');
	}

    //mezclas y devolves
    $usu_id       = Auth::id();

    $pdf_merge = new PDFMerger;

    $listENV = glob('../storage/app/pdfs/sellos/'.$usu_id.'*');

    foreach ($listENV as $file_envio) {
        $pdf_merge->addPDF($file_envio, '1');
        
    }

    //dd($pdf_merge);

    //si el pdf es cero no hacer merge (aca daría error)
    $pdf_merge->merge('file', '../storage/app/pdfs/sellos/merge_'.$usu_id.'.pdf');

    array_map('unlink', glob('../storage/app/pdfs/sellos/'.$usu_id.'*'));

    return $this->getPdfSello(); //se agregó
    }

	public function getPdfSello()
	{
     	$filename = '../storage/app/pdfs/sellos/merge_'.Auth::id().'.pdf';

		$path = storage_path($filename);

		//dd($path);

        if (file_exists($path)){
            return Response::make(file_get_contents($path), 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="'.$filename.'"'
            ]);
        } else {
             dd('No existe el archivo del merge');
        }
    }
}

