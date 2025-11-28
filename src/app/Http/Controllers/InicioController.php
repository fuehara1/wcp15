<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\ParametroController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Mail\EventoMail;
use Illuminate\Support\Facades\Validator;

class InicioController extends Controller
{
    public function index(Request $request)
    {
        $parametros = $request->all(); 
        // dd($parametros);
        if(Auth::user()){
            app('App\Http\Controllers\EnviosController')->llama_reenviar_grilla(Auth::user()->id);
        }
        
        $chatbot = ParametroController::getParametro('CHATBOT_VISIBLE');
        $tipoDocumentos = RegisterController::getDocs();
        $provincias = RegisterController::getProvincias();
        $rubros = RegisterController::getRubros();
        //return view('mantenimiento');

      
    	return view('mcr/home', compact('chatbot', 'tipoDocumentos', 'provincias', 'rubros','parametros'));
    	//return view('inicio', compact('chatbot'));
        
    } 
    public function rules(array $data){
        $messages = [
               'email.required' => 'Por favor, ingresá tu email'
         ];
 
         $validator = Validator::make($data, [
               'g-recaptcha-response' => 'required|recaptcha',	
               'email' => 'required|string|email|max:255',
               'celular' => 'required|min:6|max:15',
               'nombre' => 'required|string|max:255'			  

         ], $messages);
       return $validator;
     }
    public function Eventos(Request $request){
        // return echo ('llegue');
        $validator = $this->rules($request->all());
        $mensajes = $validator->errors()->all();
        $mensaje = '';
        for ($i=0;$i<COUNT($mensajes);$i++){
            $mensaje .= $mensajes[$i] . " <br/>";
        }

        if($mensaje == ''){
            \Mail::to('mabarrera@correoargentino.com.ar')->send(new EventoMail($request->email, $request->nombre, $request->url, 'Hot Sale', $request->celular));
            \Mail::to('eventosmicorreo@correoargentino.com.ar')->send(new EventoMail($request->email, $request->nombre, $request->url, 'Hot Sale', $request->celular));
            return response()->json(['success' => 'Formulario enviado correctamente.']);
        }else{
            return response()->json(['error' => $mensaje], 422);
        }
    }

}
