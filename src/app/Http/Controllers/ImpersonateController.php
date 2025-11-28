<?php

namespace App\Http\Controllers;

use App\Http\Controllers\datosAdicController;
use App\Http\Controllers\SaldoController;
use App\Http\Controllers\EnviosController;
use App\Http\Controllers\SucursalesController;
use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\User;
use Session;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\EncuestaRegistro;

class ImpersonateController extends Controller
{
    public function index($id)
    {   
        $user = User::find($id);

        /////////////////////////////////////////LOGOUT
        if(isset($user->last_login) && $user->last_login != false) {
            $user->last_login = false; 
            $user->save();
        }
        
        Session::flush('resJsonSessionUrl');
        Auth::setUser($user);
        Auth::logout();
        ///////////////////////////////////////////////

        $ws = new WSController(); 
        
        $mail = ParametroController::getParametro('remote_login_mail');
        $pass = ParametroController::getParametro('remote_login_pass');

        if ($mail == "" || $pass == "")  {
            return 'error de credenciales';
        }

        $ws->login(array(
            "mail" => $mail, 
            "pass" => base64_decode($pass)
        ));
        
        $user->last_login = "0"; //ver
        Auth::login($user);

        Session::put('remote_login', '1');

        return redirect('message-home');
    }

    public function RecuperadorCron($ids){
        $user = User::find(Auth::user()->id);

        /////////////////////////////////////////LOGOUT
        if(isset($user->last_login) && $user->last_login != false) {
            $user->last_login = false; 
            $user->save();
        }
        
        Session::flush('resJsonSessionUrl');
        Auth::setUser($user);
        Auth::logout();
        ///////////////////////////////////////////////

        // $ids= DB::select('EXEC dbo.[WEB_PEDIDOS_RECUPERO_CRON]');

        $ids = explode('-', $ids);
        if(isset($ids[0])){
            ////////////////////////////////////////////////////////////
            $mail = ParametroController::getParametro('cron_login_mail'); //agregar
            $pass = ParametroController::getParametro('cron_login_pass');

            if (!$mail || !$pass)  {
                return 'error de credenciales';
            }

            $ws = new WSController();
            $result = $ws->login(array(
                "mail" => $mail, 
                "pass" => base64_decode($pass)
            ));
            ////////////////////////////////////////////////////////////
            for ($i = 0; $i < count($ids); $i++) {
                    
                // $user = User::find($ids[$i]->id_user);
                $user = User::find($ids[$i]);

                $forzado = false;
                // dd($user->updated_at);
                $updated_at = "";
                // $usuario_login = DB::table('USERS')->where([['ID','=', $ids[$i]->id_user]])->get();
                $usuario_login = DB::table('USERS')->where([['ID','=', $ids[$i]]])->get();

                if ( (COUNT($usuario_login) > 0) && (isset($usuario_login[0]->updated_at)) ){
                    $updated_at = $usuario_login[0]->updated_at;
                }

                $forzado = (new LoginController)->reLoginTolerancia($updated_at);
            
                // Entiendo que esta parte del codigo se fija que se haya terminado la 
                // Tolerancia en minutos para dejar loguear al usuario por mas que ya tenga la sesion abierta
                // esto es para el caso en el que nunca haya apretado el boton cerrar sesion
                if ( $forzado == true){
                    if(isset($user->last_login) && $user->last_login != false){ 											
                        $user->last_login = false;
                    }	
                }

                if( $user->last_login != false){	
                    continue;
                }
                ////////////////////////LOGIN
                $user->last_login = "0";
                Auth::login($user);
                
                ///////////////////haces tu magia
                app('App\Http\Controllers\EnviosController')->llama_reenviar_grilla(Auth::user()->id);
                /////////////////////////////////////////LOGOUT
                Auth::logout();
            }
        }
    }
}

