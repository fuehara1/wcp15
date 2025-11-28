<?php

namespace App\Http\Controllers;

use App\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\DatosAdicionales;
use App\Mail\EmailSendReclamoFF;
use App\CustomLogger;
use Illuminate\Support\Facades\Mail;

class ReclamoFFController extends Controller{
    public function index(request $request){
        // dd($request->all());
        $user = Auth::user();
        $datos_adicionales = DatosAdicionales::datosAdicionales($user->id);
        $objCom = new comunesController();
        $extradata = array("size"=>"LARGE");
        $esreadonly = "";	
        $nombre = "";
        $email = "";
        $calle = "";
        $localidad = "";
        $cp = "";
        $provincia = "";
        $tipo_documento = "";
        $tipo_documento_codigo = "";
        $documento = "";
        $res_usr = $objCom->devolverPadre();
        $nroCliente = $res_usr->extradata->nroCliente;	

        if(Auth::user()){
            $usuario = $objCom->devolverPadreWS();
            $nombre = $usuario->extradata->razonSocial;
            $email = $usuario->extradata->email;
            $calle = $usuario->extradata->calle;
            $localidad = $usuario->extradata->LOCALIDAD;
            $cp = $usuario->extradata->CP;
            $provincia = $usuario->extradata->provincia;
            $tipo_documento = $usuario->extradata->indicadorCategoriaFiscal;
            $tipo_documento_codigo = $usuario->extradata->tipoDocumento;
            $documento = $usuario->extradata->nroIdentificacionFiscal;
            $telefono = $usuario->extradata->telefono;
            $esreadonly = " disabled ";
        }

        if (!$datos_adicionales || $datos_adicionales->FullFilment !== 1) {
            return redirect()->to(url('/reclamosform'));
        }
        $asunto = "";
        $redir = "";

        if ( (isset($request->redir)) && ($request->redir != "") ){
            $redir = $request->redir;
        }
        
        if ( (isset($request->asunto)) && ($request->asunto != "") ){
            
            $res = DB::table('MOTIVO_ENVIOS')->where('ID', '=', $request->asunto)->get();
            if (COUNT($res) > 0){
                $asunto = iconv("ISO-8859-1", "UTF-8",$objCom->treatStr($res[0]->DESCRIPCION));
            }
            
        }
        // dd($request->asunto);
        return view('formularios-reclamo.reclamosformff',[
            'modals'=>$objCom->getModals("",$extradata),
            'perror' => '',
            'msg'=>'',
            'esreadonly' => $esreadonly,
            'nombre'=>$nombre,
            'email'=>$email,
            'calle'=>$calle,
            'localidad'=>$localidad,
            'cp'=>$cp,
            'provincia'=>$provincia,
            'tipo_documento'=>$tipo_documento,
            'tipo_documento_codigo' => $tipo_documento_codigo,
            'documento'=>$documento,
            'telefono'=>$telefono,
            'id_asunto' => $request->asunto,
            'asunto' => $asunto,
            'mensaje'=>'',
            'cod_area'=>'',
            'redir' => $redir,
            'asuntoreadonly' => 'S',
            'nroCliente' => $nroCliente
        ]);
    }


}