<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\WSController;
use App\Http\Controllers\CuentaCorrienteController; // kb-144
use App\User;
use App\Http\Controllers\ParametroController;
use Illuminate\Support\Facades\DB;
use Session;
use DateTime;

use Illuminate\Support\Facades\Redirect;
//SP
use Illuminate\Console\Scheduling\Event;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/message-home'; // 'dashboard'; change kb-132

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }
	
	
	 /**
     * Autenticacion por email.
     */
	public function authenticated($request, $user)
	{
		if (!$user->activated) {

			auth()->logout();
			return back()->with('warning', 'Necesitás tener tu cuenta activa para ingresar al sistema de envíos.');
		}
		return redirect()->intended($this->redirectPath());
	}
	
	
	
	public function getAuthUser(Request $request){
		
        $user = JWTAuth::toUser($request->token);
        return response()->json(['result' => $user]);
		
    }
	
	/*
 	 *  @ Overrider
	 */
	 
	public function logOut(){
		
		$user = Auth::user();

		if (!empty($user->last_login)) {
			$user->last_login = false; 
            $user->save();
		}
		
		Session::flush('resJsonSessionUrl');
		Auth::logout();
		return redirect('/');
	} 

	public function showLoginForm(){
		return view('welcome');
	}
	
	
	private function contarIntentos($borrar=false){
		
		if ($borrar == 'borrar'){
			Session::forget('intentos');
		}
		if (null == Session::get('intentos') ) {
			$cont=0; 
		} else {
			$cont=Session::get('intentos');
		}
		$cont++;
		Session::put('intentos',$cont); 
		Session::save();		
		return $cont;
	}
	
	public function login(Request $request)
    {
        $this->validateLogin($request);
		

        // If the class is using the ThrottlesLogins trait, we can automatically throttle
        // the login attempts for this application. We'll key this by the username and
        // the IP address of the client making these requests into this application.
        if ($this->hasTooManyLoginAttempts($request)) {
            $this->fireLockoutEvent($request);
            return $this->sendLockoutResponse($request);
        }		
		
		/****************  verifica captcha ***********************/		
			if (isset($request->captcha) && null != Session::get('captcha') ) {
				$captcha = unserialize(Session::get('captcha'));
				$captcha = $captcha['code'];
				if ( strtolower( $request->captcha )  != strtolower($captcha) ) {
					Auth::logout();
					//return redirect('/app')->with('error','El código de verificación de humano no es correcto');
					return view('mcr/home',[ 'mensajeerror' => 'El código de verificación de humano no es correcto' ,'mostrarCaptcha'=>4]);
				}
			} /*else {
				Auth::logout();
				//return redirect('/app')->with('error','¡Falló verificación de humano!');
				return view('welcome',[ 'mensajeerror' => '¡Falló verificación de humano!' ]);
			}*/
			
		// Si pasa la validacioon de laravel, validamos contra el WS
		$ws = new WSController(); 		
		$datos = array("mail" => $request->email, "pass" => $request->password); 			
		$resultado = $ws->login($datos);

		$intentos = self::contarIntentos();
		$mostrarCaptcha = $intentos > 3;
		
		//dd(self::contarIntentos(),'x');
	
		if($resultado){
			if ( (isset($resultado->cod)) && ($resultado->cod == 1) ){
				Auth::logout();
				//return $this->sendFailedLoginResponse($request);
				//return redirect('/app')->with('warning', $resultado->msg);
				
				//SOBRE ESCRIBIMOS EL MENSAJE
				// $resultado->msg = "Para poder operar en CWP, te pedimos verifiques tu correo electrónico, contrase&ntilde;a y que tu cuenta est&eacute; activa";
				// $resultado->msg = "Correo electrónico y/o contraseña incorrectos.";

				if($resultado->msg == "Error de Autenticacion..Usuario desactivado.."){
					$resultado->msg = "Cuenta sin activar.";
					return redirect('/')->with('mensajeerrorModal', $resultado->msg)->with('mostrarCaptcha', $mostrarCaptcha)->with('mail',$request->email);
				}
				else{
					$resultado->msg = "Correo electrónico y/o contraseña incorrectos.";
					return redirect('/')->with('mensajeerror', $resultado->msg)->with('mostrarCaptcha', $mostrarCaptcha);
				}

				// return view('mcr/home',[ 'mensajeerror' => $resultado->msg, 'mostrarCaptcha' => $mostrarCaptcha ]);
			} else if ( (isset($resultado->cod)) && ($resultado->cod == 2) ){
				Auth::logout();
				//return redirect('/app')->with('warning', 'Por favor, intentá de nuevo en unos minutos.');
				return redirect('/')->with('mensajewarning', 'Por favor, intentá de nuevo en unos minutos.')->with('mostrarCaptcha', $mostrarCaptcha);
				// return view('mcr/home',[ 'mensajewarning' => 'Por favor, intentá de nuevo en unos minutos.' , 'mostrarCaptcha' => $mostrarCaptcha ] );
			} else 	{
						$usuario = DB::table('users')->where('email', '=', $request->email)->get();
						if (COUNT($usuario) == 0){
							Auth::logout();
							return redirect('/')->with('mensajewarning', 'Error al acceder al usuario, por favor, intentá de nuevo en unos minutos.')->with('mostrarCaptcha', $mostrarCaptcha);

							//return redirect('/app')->with('warning', 'Error al acceder al usuario, por favor, intentá de nuevo en unos minutos.');
							// return view('mcr/home',[ 'mensajewarning' => 'Error al acceder al usuario, por favor, intentá de nuevo en unos minutos.' , 'mostrarCaptcha' => $mostrarCaptcha ]);
						} else {
							
							
							
									//DE ESTA MANERA DEBERIA DE FORZAR EL LOGIN EN SESION PARA EL USUARIO ESPECIFICO.
									$orig_user = User::find($usuario[0]->id);
									$updated_at = "";
									$usuario_login = DB::table('USERS')->where([['ID','=', $usuario[0]->id]])->get();
									if ( (COUNT($usuario_login) > 0) && (isset($usuario_login[0]->updated_at)) ){
										$updated_at = $usuario_login[0]->updated_at;
									}
									
									$forzado = false;
									

									$forzado = $this->reLoginTolerancia($updated_at);
								
									//Forzado de login con el usuario
									if ( ($request->force == "1") || ($forzado == true) ){

										if(isset($orig_user->last_login) && $orig_user->last_login != false){ 											
											Auth::logout();
											$orig_user->last_login = false;
											$orig_user->save();
										}	
									}
									
									// Si la session es distinta
									if( $orig_user->last_login != false){	
										return redirect('/')->with('mensajewarning', 'Tiene una sesión activa. Recuerde siempre cerrar su sesión desde la opción "Cerrar sesión" desde el menu del usuario. Si desea continuar intente nuevamente y cerrará su sesión anterior. ' )->with('mostrarCaptcha', false)->with('force', true);
																																														
										// return view('mcr/home',[ 'mensajewarning' => 'Tiene una sesión activa. Recuerde siempre cerrar su sesión desde la opción "Cerrar sesión" desde el menu del usuario. Si desea continuar intente nuevamente y cerrará su sesión anterior. ' , 'mostrarCaptcha' => false, 'force' => true ]);
									}
									
									Auth::login( $orig_user );
									
									//cambio el valor de la sesion en la tabla user
									//$orig_user->last_login = \Session::getId();
									//$orig_user->save();
										
									self::contarIntentos('borrar');


									//app('App\Http\Controllers\EnviosController')->enviosPendientesMP();
									
									app('App\Http\Controllers\EnviosController')->llama_reenviar_grilla(Auth::user()->id);
									
									//app('App\Http\Controllers\EnviosController')->reclama_tn(Auth::user()->id);									
									// kb-144 -------------------------------------------
									$cuentaCorriente = new CuentaCorrienteController();
									if ( !$cuentaCorriente->load( Auth::user() ) ) {
										// Lo comente porque puede ser que el usuario sea nuevo...
										// Es decir todavia ni cargo los datos adicionales.
										// En caso de descomentar buscar en fn load, la variable de 
										// sessioon view_info_msg para descomentarla tambien.
										//Auth::logout();
										//return redirect('/info');
									}
									// end kb-144 ---------------------------------------
							//	}

								$fecha_objetivo = "2024-04-10";

								$fecha_actual = new DateTime(); // Obtiene la fecha y hora actual
								
								// Crea un objeto DateTime para la fecha objetivo
								$fecha_objetivo_dt = DateTime::createFromFormat('Y-m-d', $fecha_objetivo);
								
								$orig_user = User::find($usuario[0]->id);

								if($orig_user->activar15 == 1 || $fecha_actual >= $fecha_objetivo_dt){

									return $this->sendLoginResponse($request);	
								}else{
									Auth::logout();
									// return redirect("/enreparacion");
									return redirect('/')->with('mensajeerror', 'Sitio en homologación');

								}
								
								
						}
			}			
		}	else	{
					// Analizar que pasa en caso de error	
					return $this->sendFailedLoginResponse($request);
		}
        // If the login attempt was unsuccessful we will increment the number of attempts
        // to login and redirect the user back to the login form. Of course, when this
        // user surpasses their maximum number of attempts they will get locked out.
        $this->incrementLoginAttempts($request);		
        return $this->sendFailedLoginResponse($request);
    }
	
	
	public function reLoginTolerancia($updated_at){
		
		
			$forzado = false;
		
			if (isset($updated_at)){
				 
				$tolerancia_minutos_ses = ParametroController::getParametro('TOLERANCIAMINUTOSENSESION');
				if ( (!isset($tolerancia_minutos_ses)) || ($tolerancia_minutos_ses == "") )
					$tolerancia_minutos_ses = "0";

				if ($tolerancia_minutos_ses != "0"){
					
					$tolerancia_minutos_ses = ((int) $tolerancia_minutos_ses);
														
					$fecha1 = date_create();
					$fecha2 = new \DateTime($updated_at);//fecha de cierre
					
					$inicion_hace = $fecha2->diff($fecha1);
					$inicion_hace_minutos = 0;
															
					if ($inicion_hace->y > 0)
						$inicion_hace_minutos = $inicion_hace->y * 525600;
					if ($inicion_hace->m > 0)
						$inicion_hace_minutos = $inicion_hace_minutos + ($inicion_hace->m * 43800);
					if ($inicion_hace->d > 0)
						$inicion_hace_minutos = $inicion_hace_minutos + ($inicion_hace->d * 1440);
					if ($inicion_hace->h > 0)
						$inicion_hace_minutos = $inicion_hace_minutos + ($inicion_hace->h * 60);
					if ($inicion_hace->i > 0)
						$inicion_hace_minutos = $inicion_hace_minutos + $inicion_hace->i;
					
					if ($inicion_hace_minutos > $tolerancia_minutos_ses)
						$forzado = true;
					
					
				}

			}
		
			return $forzado;
			
	}
	
	

	
	
	
}
