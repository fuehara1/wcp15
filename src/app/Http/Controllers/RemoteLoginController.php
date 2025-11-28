<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CuentaCorrienteController;
use App\Http\Controllers\WSController;
use Illuminate\Http\Request;
use App\User;
use Illuminate\Support\Facades\Auth;
use Session;
use Illuminate\Support\Facades\DB;

//https://wcpzd.correo.local/MiCorreo/public/remote_login?email=juancabardo10@yopmail.com&fap=0000550367&action=pendientes
class RemoteLoginController extends Controller
{
    public function login(Request $request)
    {
		$Json = json_decode(base64_decode($request->data));

		if (!isset ($Json->email) || !isset ($Json->fap) || !isset ($Json->action) )  {
			return 'error en formato';
		}
			
    	$user = User::where('email', $Json->email)->first();

    	/////////////////////////////////////////LOGOUT
		if(isset($user->last_login) && $user->last_login != false) {
			$user->last_login = false; 
            $user->save();
		}
		
		Session::flush('resJsonSessionUrl');
		Auth::setUser($user);
   		Auth::logout();
		///////////////////////////////////////////////

    	if ($Json->fap != $user->cliente) {
    		return 'error de FAP';
    	}
		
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

		switch ($Json->action) {	
			case 'pendientes':
				Session::put('remote_login_route', 'pendientes');
				break;
			case 'comprobantes':
				Session::put('remote_login_route', 'comprobantes');
				break;
		}

		return redirect('message-home');
    }
}