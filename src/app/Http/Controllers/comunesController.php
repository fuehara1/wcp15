<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Zizaco\Entrust\EntrustFacade as Entrust;
use App\Models\Permission;
use App\Models\Role;
use App\DatosAdicionales;
use App\Audits;
use Route;
use App\User;
use App\RoleUser;
use App\UserActivations;
use App\PasswordResets;
use App\ActivationRepository;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use App\Mail\ErrorMail;
use App\Mail\EmailVerification;
use App\Mail\EmailSubUserVerification;
use App\Mail\EmailTokenDisable;
use App\Mail\EmailTokenDisableSubUsu;
use App\Mail\EmailTokenDisableReActivateAdmin;
use App\Mail\EmailTokenDisableForgotMail;
use App\Parametros;
use App\Domicilios;
use Hash;
use Session;
use App\CustomLogger;

/*
* @version 1.0.7
* @fechamod                     2018-05-30-1556
* @modifications
* GCar - 2018-05-20 - Modificaciones varias, envios de email olvido de contrasena, only09Dot y isAZ09SinEnieValida para Importacion masiva.
* GCar - 2018-05-28 - Se cambia el orden del envio de los emails apellido + nombre por nombre + apellido.
* GCar - 2018-05-29 - Se cambia la manera de regenerar el recupero de contrasena en sendforgotmail( usuario desde la web) 
*					  y en sendforgotmailForce( sub usuarios ).
*					  Cambio en validator para dejarlo comun a todos los validadores de apellido y nombre como el registro.
* GCar - 2018-05-30 - Se agrego el control por valores nulos en el WS devolverPadreWS()
* GCar - 2019-07-02 - Cambio de prioridades en la obtencion de los datos de Padre Primero Pickup, luego datos remitente y ultimo AFIP.
*					  Se crea el metodo devolverDomicilioPadre()
* SP   - 2019-07-15 - Se agrega validación de estado de pickup en domicilio padre.
*
* JR   - 2021-07-02 - Se agrego una nueva funcion que suplanta a la funcion devolverDomicilioPadre para que no llame al servicio consultarClientePaqueteria
*/

class comunesController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
	public function getModals($fade = "1", $extradata = ""){
		$sizemodal = "modal-sm";
		if ( (isset($extradata)) && ($extradata != "") ){
			if ( (isset($extradata["size"])) && ($extradata["size"] == "SMALL") ){

				$sizemodal = "modal-sm";
			}
			if ( (isset($extradata["size"])) && ($extradata["size"] == "LARGE") ){

				$sizemodal = "modal-lg";
			}
			if ( (isset($extradata["size"])) && ($extradata["size"] == "MIDDLE") ){

				$sizemodal = "modal-md";
			}
		}
		// dd($extradata, $fade);
		if ($fade == "1") $fade = "fade"; else $fade = "";
		return view('modals_containers', [ 
			'fade' => $fade,
			'size' => $sizemodal
		]);	  
	}
    protected function validator(array $data,$validaPassword)
    {
		$datosval = array(
            'name' => 'required|string|min:3|max:30',
			'lastname' => 'required|string|min:3|max:30',
            'email' => 'required|string|email|max:190|unique:users'
		);
		
		$datosvalTxt = array(
			'name.required' => 'Debe ingresar un nombre. ',
			'lastname.required' => 'Debe ingresar un apellido. ',
			'email.required' => 'Debe ingresar un email y debe ser valido. ',
			'name.min' => 'El nombre debe contener entre 3 y 30 caracteres. ',
			'name.max' => 'El nombre debe contener entre 3 y 30 caracteres. ',
			'lastname.min' => 'El apellido debe contener entre 3 y 30 caracteres. ',
			'lastname.max' => 'El apellido debe contener entre 3 y 30 caracteres. '
		);
		
		if ($validaPassword == true){
			$datosval['password'] = 'required|string|min:6|max:20|confirmed';
			$datosvalTxt['password.required'] = 'Debe ingresar una contraseña. ';
			$datosvalTxt['password.min'] = 'La contraseña debe contener entre 6 y 20 caracteres. ';
			$datosvalTxt['password.max'] = 'La contraseña debe contener entre 6 y 20 caracteres. ';
		}
        return Validator::make($data,$datosval,$datosvalTxt);
    }
	public function randomPassword($alphabet = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890',$strlongitud = 8) {
		$pass = array(); //remember to declare $pass as an array
		$alphaLength = strlen($alphabet) - 1; //put the length -1 in cache
		for ($i = 0; $i < $strlongitud; $i++) {
			$n = rand(0, $alphaLength);
			$pass[] = $alphabet[$n];
		}
		return implode($pass); //turn the array into a string
	}
	public function internalMail($request = null, $mensaje = "", $asunto = "", $auditar = true, $email = "") {
		if ($email == "")
		$email = ParametroController::getParametro('MAIL_ERROR');

  
		CustomLogger::logError(13, $mensaje);
		//\Mail::to($email)->send(new ErrorMail(Auth::user(), $mensaje, $asunto));
		if ($auditar == true){
			$usu_id = Auth::id();
			// $this->auditar($request,$usu_id, "internalMail" ,"comunesController\\internalMail",'{"user_id":"'.$usu_id.'"," error": "'. $asunto.'" ,"msg":"'. $mensaje.'"}');
		}
	}
    public function validarInputsUsuarioAlta(Request $request, $validaPassword = true)
    {
		$objeto = array("error"=>"0","msg"=>"OK");
		$validator = $this->validator($request->all(),$validaPassword);
		if ($validator->fails()) {
			$msg = "";
			$errors = $validator->errors();
			foreach ($errors->all() as $message) {
				$msg .= $message . "<br>";
			}
			$objeto["error"] = "1";
			$objeto["msg"] = $msg;
		}
		return $objeto;
    }
	public function altaUsu(Request $request,$pwd = "", $envioMail = 1){
		if ($pwd == "") $pwd = $request->password;
		$user = User::create([
			'name' => $request->name,
			'lastname' => $request->lastname,
			'email' => $request->email,
			'password' => bcrypt($pwd)
		]);
		if ($envioMail == 1){
			\Mail::to($user->email)->send(new EmailVerification($user));
		}
		return $user;
	}
	public function altaSubUsu(Request $request,$pwd = "", $usu_id, $envioMail = 1){
		$resultado = array("error"=>"0","msg"=>"OK");
		if ($pwd == "") $pwd = $request->password;
		
		$ws = new WSController(); 			
		$datos = array("mail" => $request->email, "name" =>$request->name , "lastname"=>$request->lastname, "pass" => $pwd); 			
		$json_user = $ws->addUser($datos);		
		$userWS = json_decode($json_user);
		
		if (!isset($userWS->cod)){
			
			$this->auditar($request,"0", "created","comunesController\\altaSubUsu",'{"email":"' . $request->email . '","msg":"atributo cod no seteado","user_id":"' . $usu_id . '"}');
			$resultado["error"] = "1";
			$resultado["msg"] = 'Error al procesar la solicitud, intente por favor nuevamente en unos instantes.';
			
		} else if ($userWS->cod != "0"){
			
			$mensaje = (isset($userWS->msg))?$userWS->msg:"Error al registrar el usuario, intente por favor nuevamente en unos instantes.";
			$mensaje = $this->treatStr($mensaje);
			// $this->auditar($request,"0", "created","comunesController\\altaSubUsu",'{"email":"' . $request->email . '","msg":"'. $mensaje . '","user_id":"' . $usu_id . '"}');
			$resultado["error"] = "1";
			$resultado["msg"] = $mensaje;
			
		} else {
				if (!isset($userWS->entity)){
					$mensaje = 'Error al procesar la solicitud de registro, intente por favor nuevamente en unos instantes.';
					$this->auditar($request,"0", "created","comunesController\\altaSubUsu",'{"email":"' . $request->email . '","msg":"atributo entity no seteado","user_id":"' . $usu_id . '"}');
					$resultado["error"] = "1";
					$resultado["msg"] = $mensaje;
				} else 	{
					
							$objeto = $userWS->entity;
							$user = User::create([
								'name' => $request->name,
								'lastname' => $request->lastname,
								'email' => $request->email,
								'password' => bcrypt($pwd),
								'cliente' => 0,
								'nrocliente' => 0
							]);
							
							/*
							\Mail::to($user->email)->send(new EmailVerification($user,$objeto->remember_token, $pwd));
							*/
							
							$uas = DB::table('user_activations')->where('user_id', $user->id)->get();
							if (COUNT($uas) > 0){
								$res = DB::table('user_activations')->where('user_id', $user->id)->update(['token'=>$objeto->remember_token]);
							} else 	{
										$ua = UserActivations::create([
											'user_id' => $user->id,
											'token' => $objeto->remember_token
										]);
									}
							
							$this->auditar($request,"0", "created","comunesController\\altaSubUsu",'{"email":"' . $request->email . '","new_user_id":"'. $user->id .'","msg":"registrado correctamente en WS addUser","user_id":"' . $usu_id . '","token":"'.$objeto->remember_token.'"}');
							$resultado["usuario"] = $user;
							$this->sendforgotmailSubUsu($request);
						
						}
		}
		return $resultado;
	}
	public function reSendEmailPassword(User $user, $pwd){
		\Mail::to($user->email)->send(new EmailSubUserVerification($user,$pwd));
		return $user;
	}
	public function reSendEmailTokenSubUsu($email, $token, $nombre = ""){
		$usuarios = DB::table('users')->where('email', '=', $email)->get();
		$nombre = $email;
		if (COUNT($usuarios) > 0){
			$nombre = $usuarios[0]->name . " " . $usuarios[0]->lastname;
		}
		if ($nombre == "")
		$nombre = $email;
		\Mail::to($email)->send(new EmailTokenDisableSubUsu($nombre, $token, $nombre));
		return true;
	}
	public function reSendEmailToken($email, $token){
		$usuarios = DB::table('users')->where('email', '=', $email)->get();
		$nombre = $email;
		if (COUNT($usuarios) > 0){
			$nombre = $usuarios[0]->name . " " . $usuarios[0]->lastname;
		}
		\Mail::to($email)->send(new EmailTokenDisable($nombre, $token));
		return true;
	}
	public function reSendEmailTokenForgotMail($email, $token){
		$usuarios = DB::table('users')->where('email', '=', $email)->get();
		$nombre = $email;
		if (COUNT($usuarios) > 0){
			$nombre = $usuarios[0]->name . " " . $usuarios[0]->lastname;
		}
		\Mail::to($email)->send(new EmailTokenDisableForgotMail($nombre, $token));
		return true;
	}
	public function reSendEmailTokenbyAdmin($email, $token){
		$usuarios = DB::table('users')->where('email', '=', $email)->get();
		$nombre = $email;
		if (COUNT($usuarios) > 0){
			$nombre = $usuarios[0]->name . " " . $usuarios[0]->lastname;
		}
		\Mail::to($email)->send(new EmailTokenDisableReActivateAdmin($nombre, $token));
		//$this->reSendEmailTokenSubUsu($request->email,$userWS->token);
		return true;
	}
    public function email_rules(array $data){
       $messages = [
              'email.required' => 'Por favor, ingrese su email'
        ];

        $validator = Validator::make($data, [
			  'email' => 'required|string|email|max:255',
        ], $messages);
      return $validator;
    }
	public static function isValidAZaz09($valor){
		return !preg_match("/[^A-Za-z0-9-ñÑ-áÁéÉíÍóÓúÚ ]/", $valor);
	}
    public function sendforgotmailSubUsu(Request $request){
		$perror = "0";
		$pmsg = "";
		$request_data = $request->All();
		$validator = $this->email_rules($request_data);
		if($validator->fails()){
		  $perror = "1";
		  $pmsg = "Error al validar su email";
		}else	{
					$ws     = new WSController(); 				
					$datos  = array("mail" => $request->email);
					$userWS = $ws->disableUser($datos);
					
					if ( (!isset($userWS->cod)) || ($userWS->cod != "0") ){
						$perror = "1";
						$pmsg = (isset($userWS->msg))?$userWS->msg:"Error al validar su email";
					} else {
								if (isset($userWS->token)) {
									$perror = "0";
									$pmsg = "Email enviado correctamente.";
									$nombre = $request->email;
									if (isset($request->name))
									$nombre = $request->name;
									$this->reSendEmailTokenSubUsu($request->email,$userWS->token,$nombre);
									$usuarios = User::where([['email','=',$request->email]])->get();
									if (COUNT($usuarios) > 0){
										$usuario = User::find($usuarios[0]->id);
										$usuario->activated = 0;
										$usuario->save();									
										$uas = PasswordResets::where([['email','=',$request->email]])->get();
										if (COUNT($uas) > 0){
											$res = DB::table('password_resets')->where('email', $request->email)->limit(1)->update(array('token' => $userWS->token));
										} else {
												$ua = PasswordResets::create([
													'email' => $request->email,
													'token' => $userWS->token
												]);
										}
									}
								} else {
										$perror = "1";
										$pmsg = "Error al validar su email.";
								}
					}
				}
		$objeto = array("error"=>$perror, "msg"=>$pmsg);
		return $objeto;
    }
    public function sendforgotmail(Request $request){
		$perror = "0";
		$pmsg = "";
		$request_data = $request->All();
		$validator = $this->email_rules($request_data);
		if($validator->fails()){
		  $perror = "1";
		  $pmsg = "Error al validar su email";
		}else	{
			
					$usuariosActivo = User::where([['email','=',$request->email]])->get();
					if (COUNT($usuariosActivo) == 0){
					  $perror = "1";
					  $pmsg = "Email inexistente";
					} else 	{
								$firsttime = $usuariosActivo[0]->firsttime;
								$activated = $usuariosActivo[0]->activated;
								if ($firsttime == 0 || $activated == 0){
									$perror = "1";
									$pmsg = "El usuario tiene que estar activo para poder realizar esta acci&oacute;n.";
								} else 	{
											$usuario = User::find($usuariosActivo[0]->id);
											$objAR = new ActivationRepository();
											$eltoken = $objAR->createActivation($usuario);
											
											$perror = "0";
											$pmsg = "Email enviado correctamente.\nRecordá revisar la carpeta de spam o correo no deseado.";
											$this->reSendEmailTokenForgotMail($request->email,$eltoken);
											$usuarios = User::where([['email','=',$request->email]])->get();
											if (COUNT($usuarios) > 0){
												$uas = PasswordResets::where([['email','=',$request->email]])->get();
												if (COUNT($uas) > 0){
													$res = DB::table('password_resets')->where('email', $request->email)->limit(1)->update(array('token' => $eltoken));
												} else {
														$ua = PasswordResets::create([
															'email' => $request->email,
															'token' => $eltoken
														]);
												}
											}
											
											/*
											DEPRECADO
											$ws     = new WSController(); 				
											$datos  = array("mail" => $request->email);
											$userWS = $ws->disableUser($datos); //En realidad genera un nuevo token, no desactiva
											
											if ( (!isset($userWS->cod)) || ($userWS->cod != "0") ){
												$perror = "1";
												$pmsg = (isset($userWS->msg))?$userWS->msg:"Error al validar su email";
											} else 	{
														if (isset($userWS->token)) {
															$perror = "0";
															$pmsg = "Email enviado correctamente.\nRecordá revisar la carpeta de spam o correo no deseado.";
															$this->reSendEmailTokenForgotMail($request->email,$userWS->token);
															$usuarios = User::where([['email','=',$request->email]])->get();
															if (COUNT($usuarios) > 0){
																$usuario = User::find($usuarios[0]->id);
																//$usuario->activated = 0; //SI ESTA DESACTIVADO ENVIABA LA CONTRASEÑA UNA VEZ Y DESPUES NO DEJABA N VECES POR ESTAR DESACTIVADO
																$usuario->save();									
																$uas = PasswordResets::where([['email','=',$request->email]])->get();
																if (COUNT($uas) > 0){
																	$res = DB::table('password_resets')->where('email', $request->email)->limit(1)->update(array('token' => $userWS->token));
																} else {
																		$ua = PasswordResets::create([
																			'email' => $request->email,
																			'token' => $userWS->token
																		]);
																}
															}
														} else {
																$perror = "1";
																$pmsg = "Error al validar su email.";
														}
													}
											*/
											
										}
															
							}
							
				}
		$objeto = array("error"=>$perror, "msg"=>$pmsg);
		return $objeto;
    }
    public function sendforgotmailForce($email,$user_id){
		
		$perror = "0";
		$pmsg = "";
		$usuarios = User::where([['email','=',$email],['user_id','=', $user_id]])->get();
		if (COUNT($usuarios) == 0){
		  $perror = "1";
		  $pmsg = "Email inexistente";
		} else 	{
			
					$usuario = User::find($usuarios[0]->id);
					$objAR = new ActivationRepository();
					$eltoken = $objAR->createActivation($usuario);
					$perror = "0";
					$pmsg = "Email enviado correctamente. Recordá revisar la carpeta de spam o correo no deseado.";
					$this->reSendEmailToken($email,$eltoken); //SE PIDIO FINALMENTE QUE PONGAMOS ESTE
					$usuarios = User::where([['email','=',$email]])->get();
					if (COUNT($usuarios) > 0){
						$uas = PasswordResets::where([['email','=',$email]])->get();
						if (COUNT($uas) > 0){
							$res = DB::table('password_resets')->where('email', $email)->limit(1)->update(array('token' => $eltoken));
						} else {
								$ua = PasswordResets::create([
									'email' => $email,
									'token' => $eltoken
								]);
						}
					}
			
					/*
					DEPRECADO
					$ws     = new WSController(); 				
					$datos  = array("mail" => $email);
					$userWS = $ws->disableUser($datos); //En realidad genera un nuevo token, no desactiva
					
					if ( (!isset($userWS->cod)) || ($userWS->cod != "0") ){
						$perror = "1";
						$pmsg = (isset($userWS->msg))?$userWS->msg:"Error al validar su email";
					} else 	{
								if (isset($userWS->token)) {
									$perror = "0";
									$pmsg = "Email enviado correctamente.";
									$this->reSendEmailToken($email,$userWS->token); //SE PIDIO FINALMENTE QUE PONGAMOS ESTE
									//$this->reSendEmailTokenbyAdmin($email,$userWS->token);
									if (COUNT($usuarios) > 0){
										$usuario = User::find($usuarios[0]->id);
										$usuario->activated = 0;
										$usuario->save();									
										$uas = PasswordResets::where([['email','=',$email]])->get();
																				
										if (COUNT($uas) > 0){
											$res = DB::table('password_resets')->where('email', $email)->limit(1)->update(array('token' => $userWS->token));
										} else {
												$ua = PasswordResets::create([
													'email' => $email,
													'token' => ($userWS->token)
												]);
										}
									}
								} else {
										$perror = "1";
										$pmsg = "Error al validar su email.";
								}
							}
					*/
					
				}
							
		$objeto = array("error"=>$perror, "msg"=>$pmsg);
		return $objeto;
    }
    public function sendforgotmailForceReactivate($email){
		
		$perror = "0";
		$pmsg = "";
		$usuarios = User::where([['email','=',$email]])->get();
		if (COUNT($usuarios) == 0){
		  $perror = "1";
		  $pmsg = "Email inexistente";
		} else 	{
					$ws     = new WSController(); 				
					$datos  = array("mail" => $email);
					$userWS = $ws->disableUser($datos); //En realidad genera un nuevo token, no desactiva
					
					if ( (!isset($userWS->cod)) || ($userWS->cod != "0") ){
						$perror = "1";
						$pmsg = (isset($userWS->msg))?$userWS->msg:"Error al validar su email";
					} else 	{
								if (isset($userWS->token)) {
									$perror = "0";
									$pmsg = "Email de reactivaci&oacute;n enviado correctamente.";
									$this->reSendEmailToken($email,$userWS->token); //SE PIDIO FINALMENTE QUE PONGAMOS ESTE
									//$this->reSendEmailTokenbyAdmin($email,$userWS->token);
									if (COUNT($usuarios) > 0){
										$usuario = User::find($usuarios[0]->id);
										$usuario->activated = 0;
										$usuario->save();									
										$uas = PasswordResets::where([['email','=',$email]])->get();
																				
										if (COUNT($uas) > 0){
											$res = DB::table('password_resets')->where('email', $email)->limit(1)->update(array('token' => $userWS->token));
										} else {
												$ua = PasswordResets::create([
													'email' => $email,
													'token' => ($userWS->token)
												]);
										}
									}
								} else {
										$perror = "1";
										$pmsg = "Error al validar su email.";
								}
							}												
				}
							
		$objeto = array("error"=>$perror, "msg"=>$pmsg);
		return $objeto;
    }
	public function changePass($user_id,$currentpassword,$password_confirmation)
	{
			$resultado = array("error"=>"0","msg"=>"OK");
			$obj_user = User::find($user_id);
			$changePass = WSController::getWS('changePass');
			$url = $changePass;
			$clienteWS = new WSController();
			$datos = [ "mail" => $obj_user->email, "pass" => $currentpassword, "pass_reent" => $password_confirmation, "plat" => "Web", "app" => "WCP" ];
			$json = $clienteWS->clientMetod($url, $datos, "POST");
			$resJson = json_decode($json, true);

			if ( (!isset($resJson["cod"])) || ($resJson["cod"] != "0") ){
				$perror = "1";
				$pmsg = "Contrase&ntilde;a incorrecta. No se han podido realizar los cambios.";
			} else 	{                  
						$obj_user = User::find($user_id);
						$obj_user->password = Hash::make($password_confirmation);
						$obj_user->save();
						$perror = "0";
						$pmsg = "Cambio de contrase&ntilde;a correcto!";
					}
			$resultado["error"] = $perror;
			$resultado["msg"] = $pmsg;
			return $resultado;
	}
	public function esMiHijo($hijo = "")
	{
		$yo = Auth::id();
		//PREGUNTO SI ES MI HIJO Y SI YO SOY EL PADRE
		$datos = DB::table('users')->where([['id','=', $hijo],['user_id','=',$yo]])->get();
		if (COUNT($datos) > 0) return true; else return false;
	}
	public function esUsuarioPadre($usuid = "")
	{
		if ($usuid == "")
		$usuid = Auth::id();
		//SI NO TIENE USU_ID, ES NULO, POR ENDE ES USUARIO PADRE
		$datos = DB::table('users')->where('id', '=', $usuid)->whereNull('user_id')->get();
		if (COUNT($datos) > 0) return true; else return false;

	}
	public static function esUsuarioPadreSt($usuid = "")
	{
		if ($usuid == "")
		$usuid = Auth::id();
		//SI NO TIENE USU_ID, ES NULO, POR ENDE ES USUARIO PADRE
		$datos = DB::table('users')->where('id', '=', $usuid)->whereNull('user_id')->get();
		if (COUNT($datos) > 0) return true; else return false;
	}
	//1.0.6
	public function getMainObjetoPadre(){
		$objeto = new \stdClass();
		$objeto->cod = "0";
		$objeto->msg = "";
		$objeto->nroCliente = "";
		$objeto->nroSubCuenta = "";
		$objeto->razonSocial = "";
		$objeto->telefono = "";
		$objeto->tipoNIF = "";
		$objeto->tipoDocumento = "";
		$objeto->nroIdentificacionFiscal = "";
		$objeto->calle = "";
		$objeto->numero = ""; //VACIO, LO TOMO SIEMPRE DE CALLE, LO GUARDAN UNIFICADO calle + altura + piso + depto
		$objeto->piso = ""; //VACIO, LO TOMO SIEMPRE DE CALLE, LO GUARDAN UNIFICADO calle + altura + piso + depto
		$objeto->depto = ""; //VACIO, LO TOMO SIEMPRE DE CALLE, LO GUARDAN UNIFICADO calle + altura + piso + depto
		$objeto->localidad = "";
		$objeto->localidad_codigo = "0"; //SOLO GUARDAN EL TEXTO, NO DEBERIA CONSULTAR EN LARAVEL
		$objeto->email = ""; //LO TOMO SIEMPRE DE LARAVEL, NADIE LO GUARDA
		$objeto->provincia = "";
		$objeto->provincia_codigo = "";
		$objeto->codigoPostal = "";
		$objeto->claseImpuesto = "";
		$objeto->indicadorCategoriaFiscal = "";
		$objeto->CATEGORIAFISCAL = "";
		$objeto->nroCertificadoExencion = "";
		$objeto->tasaExencion = "";
		$objeto->fechaInicioSujetoaIVA = "";
		$objeto->fechaFinSujetoaIVA = "";
		$objeto->fechaInicioExento = "";
		$objeto->fechaHastaExento = "";
		$objeto->nroIdentificacionFiscal2 = "";
		$objeto->claseDistribucion = "";
		$objeto->PROVINCIA = "";
		$objeto->EMAIL = "";
		$objeto->CALLE = "";
		$objeto->ALTURA = "";
		$objeto->PISO = "";
		$objeto->DEPARTAMENTO = "";
		$objeto->CP = "";
		$objeto->TELEFONO = "";
		$objeto->LOCALIDAD = "";
		$objeto->DOMICILIO = "";
		$objeto->COD_AREA_CELULAR = ""; //1.0.6
		$objeto->CELULAR = ""; //1.0.6
		$objeto->OBSERVACIONES = ""; //1.0.6
		$objeto->RANGO_HORARIO = ""; //1.0.6
		$objeto->DIA_SEMANA = ""; //1.0.6
		$objeto->PROVINCIANOMBRE = ""; //1.0.6
		$objeto->ACTIVO = "";
		$objeto->suc_adic="";
		return $objeto;
	}
	public function devolverPadre($usuid = "")
	{
		if ($usuid == "")
		$usuid = Auth::id();
		$usuario = User::find($usuid);
		//SI NO TIENE USU_ID, ES NULO, POR ENDE ES USUARIO PADRE
		$datos = DB::table('users')->where('id', '=', $usuid)->whereNotNull('user_id')->get();
		if (COUNT($datos) > 0) {
			$usuario = User::find($datos[0]->user_id);
		}
		$objeto = $this->getMainObjetoPadre(); //1.0.6
		
		if(!isset($usuario->id)){
			
			return redirect('/logout');
		}
		
		$datosAdic = DB::table('DATOS_ADICIONALES')->where('USU_ID', '=', $usuario->id)->get();

		if (COUNT($datosAdic) > 0){
			
			$objeto->nroCliente = $datosAdic[0]->CLIENTE;
			$objeto->nroSubCuenta = $datosAdic[0]->SUBCUENTA;
			$objeto->email = $datosAdic[0]->EMAIL; 
			//SIEMRE DE LARAVEL, NADIE LO GUARDA
			//ESTE METODO SOLO ES UTIL PARA TRAER EL CLIENTE Y SUBCUENTA, NO ES RECOMENDABLE QUE TOME ALGUN DATO EXTRA DE LA DB
			//SALVO EL EMAIL QUE NO LO GUARDAN EN SAP.
			
		}
		$usuario->extradata = $objeto;
		return $usuario;
	}
	public function devolverPadreWS($usuid = ""){
		if ($usuid == "")
		$usuid = Auth::id();
		$objeto = $this->getMainObjetoPadre(); //1.0.6
		$esPadre = null;
		if (isset($usuid)){
			$esPadre = true;
			$usuario = User::find($usuid);
			$usuarioMailLogin = "";
			$datosMailLogin = DB::table('users')->where('id', '=', $usuid)->get();
			if (COUNT($datosMailLogin) > 0) {
				$usuarioMailLogin = $datosMailLogin[0]->email;
			}
			//SI NO TIENE USU_ID, ES NULO, POR ENDE ES USUARIO PADRE
			$datos = DB::table('users')->where('id', '=', $usuid)->whereNotNull('user_id')->get();
			if (COUNT($datos) > 0) {
				$esPadre = false;
				$usuario = User::find($datos[0]->user_id);
			}
			$usuario->extradata = $objeto;
			//dd($objeto);

			$clienteWS = new WSController();
			
			if( Session::get('session_url') ){
				$url = Session::get('session_url');
			}
			else {
				$url = WSController::getWS('consultarClientePaqueteria');
				Session::put('session_url', $url);
			}

			//dd( Session::get('session_url') );
			
			$datosAdic = DB::table('DATOS_ADICIONALES')->where('USU_ID', '=', $usuario->id)->get();
			//dd($datosAdic);
			if (COUNT($datosAdic) > 0){
				
				$datos = [
					"nroCliente" => $datosAdic[0]->CLIENTE, 
					"nroSubCuenta" => $datosAdic[0]->SUBCUENTA
				];
				//$json = $clienteWS->clientMetod($url, $datos, "POST");
				//$resJson = json_decode($json, true);

				if( Session::get('resJsonSessionUrl') ){
					$resJson = Session::get('resJsonSessionUrl');
				}
				else {
					$json = $clienteWS->clientMetod($url, $datos, "POST");
					$resJson = json_decode($json, true);

					if(isset($resJson["cod"]) && ($resJson["cod"] == "0")){	
						Session::put('resJsonSessionUrl', $resJson);
					}
				}

				//dd($datos, $resJson);

				/*print_r($resJson);
				die();*/
				$objeto->nroCliente = $datosAdic[0]->CLIENTE;
				$objeto->nroSubCuenta = $datosAdic[0]->SUBCUENTA;
				$objeto->email = $datosAdic[0]->EMAIL; //SIEMRE DE LARAVEL, NADIE LO GUARDA
				if(is_null($datosAdic[0]->origen_sucursal) || $datosAdic[0]->origen_sucursal==''){
					$objeto->prov_adic = $datosAdic[0]->PROVINCIA;
				}else{
					$objeto->prov_adic = substr($datosAdic[0]->origen_sucursal,0,1);
				}
				$objeto->sucursal =$datosAdic[0]->origen_sucursal;
				//{"user_id":"1279"," error": "" ,"msg":"http://10.1.10.18:8080/IntegradorWC/rest/envios/confirmarEnvios - 2021-07-02 16:11:19.767500 - clientMetodPost - nroOferta: 4000013359 - nroOrdenPedido: 33155 - nroCliente: 0000550883"}
                $now 		= \DateTime::createFromFormat('U.u', microtime(true));
			    $dateCall 	= $now->format("Y-m-d H:i:s.u");
                $request = null;
                // $this->auditar($request,$usuid, "consultarClientePaqueteria - Ejecuto" ,"comunesController\\consultarClientePaqueteria",'{"user_id":"'.$usuid.'"," error":"" ,"msg":"'.$url.' - '.$dateCall.' - Ejecuto Servicio", "" }');
				if ( (!isset($resJson["cod"])) || ($resJson["cod"] != "0") ){
					$objeto->cod = "1";
					$objeto->msg = "Error al intentar realizar la solicitud, intentelo en unos instantes.";
					$this->internalMail(null, "Error al consultar los datos del cliente: " . $datosAdic[0]->CLIENTE . " usuario: " . $usuarioMailLogin , "Error consulta cliente WS consultarClientePaqueteria", true, "");
                    $request = null;
                    // $this->auditar($request,$usuid, "consultarClientePaqueteria" ,"comunesController\\consultarClientePaqueteria",'{"user_id":"'.$usuid.'"," error": "'. $resJson["cod"].'" ,"msg":"'. $resJson["msg"].'","Hora":"'.$dateCall.'","url:":"'.$url.'"}');
				} else 	{

							if (isset($resJson["entity"])) {
								$entidad = $resJson["entity"];
								
								if (isset($entidad["tipoDocumento"])){
									$res_tipodoc = DB::table('TIPO_DOCUMENTO')->where('CODIGO', '=', $entidad["tipoDocumento"])->get();
									if (COUNT($res_tipodoc) > 0)
									$objeto->tipoNIF = $res_tipodoc[0]->DESCRIPCION;
								}	

								if (isset($entidad["codigoCategoriaFiscal"])){
									$res_cond = DB::table('CONDICION_IMPOSITIVA')->where('CATEGORIAFISCAL', '=', $entidad["codigoCategoriaFiscal"])->get();
									if (COUNT($res_cond) > 0){
										$objeto->indicadorCategoriaFiscal = $res_cond[0]->DESCRIPCION;
										$objeto->CATEGORIAFISCAL = $res_cond[0]->CATEGORIAFISCAL;
									}
								}
															
								if (isset($entidad["codigoProvincia"])){
									$res_prov = DB::table('TMP_PROVINCIA')->where('PRO_CODIGO', '=', trim($entidad["codigoProvincia"]))->get();
									if (COUNT($res_prov) > 0){
										$objeto->provincia = $res_prov[0]->PRO_NOMBRE;
										$objeto->provincia_codigo = $res_prov[0]->PRO_CODIGO;
									}
								}


								if (isset($entidad["nroSubCuenta"])) $objeto->nroSubCuenta = $entidad["nroSubCuenta"];
								if (isset($entidad["razonSocial"])) $objeto->razonSocial = $entidad["razonSocial"];
								if (isset($entidad["telefonoCliente"])) $objeto->telefono = $entidad["telefonoCliente"];
								if (isset($entidad["nroDocunmento"])) $objeto->nroIdentificacionFiscal = $entidad["nroDocunmento"]; // $entidad["nroDocunmento"];
								if (isset($entidad["tipoDocumento"])) $objeto->tipoDocumento = $entidad["tipoDocumento"];
								if (isset($entidad["calle"])) $objeto->calle = $entidad["calle"];
								if (isset($entidad["numero"])) $objeto->numero = $entidad["numero"];
								if (isset($entidad["localidad"])) $objeto->localidad = $entidad["localidad"];
								if (isset($entidad["codigoPostal"])) $objeto->codigoPostal = $entidad["codigoPostal"];
								if (isset($entidad["claseImpuesto"])) $objeto->claseImpuesto = $entidad["claseImpuesto"];
								if (isset($entidad["indicadorCategoriaFiscal"])) $objeto->indicadorCategoriaFiscal = $entidad["indicadorCategoriaFiscal"];
								if (isset($entidad["codigoCategoriaFiscal"])) $objeto->CATEGORIAFISCAL = $entidad["codigoCategoriaFiscal"];
								if (isset($entidad["nroCertificadoExencion"])) $objeto->nroCertificadoExencion = $entidad["nroCertificadoExencion"];
								if (isset($entidad["tasaExencion"])) $objeto->tasaExencion = $entidad["tasaExencion"];
								if (isset($entidad["fechaInicioSujetoaIVA"])) $objeto->fechaInicioSujetoaIVA = $entidad["fechaInicioSujetoaIVA"];
								if (isset($entidad["fechaFinSujetoaIVA"])) $objeto->fechaFinSujetoaIVA = $entidad["fechaFinSujetoaIVA"];
								if (isset($entidad["fechaInicioExento"])) $objeto->fechaInicioExento = $entidad["fechaInicioExento"];
								if (isset($entidad["fechaHastaExento"])) $objeto->fechaHastaExento = $entidad["fechaHastaExento"];
								if (isset($entidad["nroIdentificacionFiscal2"])) $objeto->nroIdentificacionFiscal2 = $entidad["nroIdentificacionFiscal2"];
								if (isset($entidad["claseDistribucion"])) $objeto->claseDistribucion = $entidad["claseDistribucion"];
								if (isset($entidad["email"])) $objeto->email = $entidad["email"];

								if ( (isset($resJson["entity"])) && (isset($resJson["entity"]["listaAcuerdos"])) ) {
									$objeto->listaAcuerdos = $resJson["entity"]["listaAcuerdos"];
								}
								
								$objeto->PROVINCIA = $objeto->provincia_codigo;
								$objeto->EMAIL = $objeto->email;
								$objeto->CALLE = $datosAdic[0]->CALLE;
                                $objeto->ALTURA = $datosAdic[0]->ALTURA;
								$objeto->PISO = $objeto->piso;
								$objeto->DEPARTAMENTO = $objeto->depto;
								$objeto->CP = $objeto->codigoPostal;
								//$objeto->TELEFONO = $objeto->telefono;
								$objeto->TELEFONO = $datosAdic[0]->TELEFONO;
								$objeto->LOCALIDAD = $objeto->localidad;
								
							} else {
									$objeto->cod = "1";
									$objeto->msg = "No se pudo suministrar la informacion solicitada.";
							}
						}
			}
			
			
		} else 	{
					$usuario = new \stdClass();
				}
				
		foreach($objeto as $key => $value) {
			if ( ($value == null) || ($value == "null") || ($value == "NULL") ) {
				$objeto->$key = "";
			}
		}
		
		$objeto->esPadre = $esPadre;
		$usuario->extradata = $objeto;
		
		//dd($usuario->extradata);
		
		return $usuario;
	}
	
	//1.0.6
	public function devolverDomicilioPadre(){
		
			// $usuid = $this->getPadreId();

			// $objeto = $this->getMainObjetoPadre();
			// //CONSULTA DE LA TABLA NUEVA DOMICILIOS

			// $pickup = false;

			// //TIENE UN ORDER BY DESC, POR QUE EL PRIORITARIO ES PICKUP (ID == 2) Y LUEGO DASTOS REMITENTE (ID == 1)
			// //$domicilio = Domicilios::where( [['USU_ID','=',$usuid],['ACTIVO','=', 1]] )->whereIn('TIPO_DOMICILIO', [1, 2])->orderBy( 'TIPO_DOMICILIO', 'DESC' )->limit(1)->get();
			// $domicilio = Domicilios::where( [['USU_ID','=',$usuid],['ACTIVO','=', 1]] )->whereIn('TIPO_DOMICILIO', [1])->orderBy( 'TIPO_DOMICILIO', 'DESC' )->limit(1)->get();

			// /*dd(
			// 	$usuid,
			// 	$objeto,
			// 	$pickup,
			// 	$domicilio
			// );*/
			// if ( COUNT($domicilio) > 0 ){

			// 		/* Pregunto por pickup */
			// 		if($domicilio[0]->TIPO_DOMICILIO == 2){
						
			// 			// Novedades Pickup - Solo si es aceptado			
			// 			$url = WSController::getWS('novedadesPickup');
			// 			//var_dump('llame a novedadesPickup desde ComunesController\n');
			// 			$ws = new WSController(); 				
			// 			$nroCliente  = $this->getClienteNro($usuid);

			// 			$result = $ws->clientMetod( $url, array( 'nroCliente' => $nroCliente ), 'POST' );
			// 			$resultArray = json_decode($result); 

			// 			if( isset( $resultArray->entity ) && ( $resultArray->cod  == 0)){ 	
			// 				if($resultArray->entity->estadoPickup == 'ACE'){					
			// 					$pickup = true;
			// 				}
			// 			}					

			// 			/* El pick up no esta aceptado */
			// 			if( !$pickup ){

			// 				/* Preguntar por domicilio remitente */
			// 				$domicilioRemitente = Domicilios::where( [['USU_ID','=',$usuid],['ACTIVO','=', 1]] )->whereIn('TIPO_DOMICILIO', [1])->limit(1)->get(); 

			// 				if(isset($domicilioRemitente) && COUNT($domicilioRemitente) > 0 ){
								
			// 					$domicilio = $domicilioRemitente;
								
			// 				}else{

			// 					return $this->devolverPadreWS();
						
			// 				}
			// 			}								
			// 		} 

								
			// 		if (isset($domicilio[0]->PROVINCIA)){
			// 			$res_prov = DB::table('TMP_PROVINCIA')->where('PRO_CODIGO', '=', trim($domicilio[0]->PROVINCIA))->limit(1)->get();
			// 			if (COUNT($res_prov) > 0){
			// 				$objeto->PROVINCIANOMBRE = $res_prov[0]->PRO_NOMBRE;
			// 				$objeto->provincia_codigo = $res_prov[0]->PRO_CODIGO;
			// 				$objeto->PROVINCIA = $res_prov[0]->PRO_CODIGO;
			// 			}
			// 		}

			// 		$objeto->COD_AREA_TELEFONO = $domicilio[0]->COD_AREA_TELEFONO;
			// 		$objeto->TELEFONO = $domicilio[0]->TELEFONO;
			// 		$objeto->TELEFONOCOMPLETO = $domicilio[0]->COD_AREA_TELEFONO . " " . $domicilio[0]->TELEFONO;
			// 		$objeto->COD_AREA_CELULAR = $domicilio[0]->COD_AREA_CELULAR;
			// 		$objeto->CELULAR = $domicilio[0]->CELULAR;
			// 		$objeto->CELULARCOMPLETO = $domicilio[0]->COD_AREA_CELULAR . " " . $domicilio[0]->CELULAR;
			// 		$objeto->codigoPostal = $domicilio[0]->CP;
			// 		$objeto->CP = $domicilio[0]->CP;
			// 		$objeto->EMAIL = $domicilio[0]->EMAIL;
			// 		$objeto->CALLE = $domicilio[0]->CALLE;
			// 		$objeto->ALTURA = $domicilio[0]->ALTURA;
			// 		$objeto->NUMERO = $domicilio[0]->ALTURA;
			// 		$objeto->PISO = $domicilio[0]->PISO;
			// 		$objeto->DEPARTAMENTO = $domicilio[0]->DEPARTAMENTO;
			// 		$objeto->DOMICILIO = $domicilio[0]->CALLE . " " . $domicilio[0]->ALTURA . " " . $domicilio[0]->PISO . " " . $domicilio[0]->DEPARTAMENTO;
			// 		$objeto->LOCALIDAD = $domicilio[0]->LOCALIDAD;
			// 		$objeto->OBSERVACIONES = $domicilio[0]->OBSERVACIONES;
			// 		$objeto->RANGO_HORARIO = $domicilio[0]->RANGO_HORARIO;
			// 		$objeto->DIA_SEMANA = $domicilio[0]->DIA_SEMANA;
			// 		$objeto->TIPO = $domicilio[0]->TIPO_DOMICILIO;
			// 		$objeto->razonSocial = $domicilio[0]->RAZONSOCIAL;
			// 		$objeto->ACTIVO = $domicilio[0]->ACTIVO;
					
			// 		$datosAdic = DB::table('DATOS_ADICIONALES')->where('USU_ID', '=', $usuid)->limit(1)->get();
			// 		if (COUNT($datosAdic) > 0){
			// 			$objeto->nroCliente = $datosAdic[0]->CLIENTE;
			// 			$objeto->nroSubCuenta = $datosAdic[0]->SUBCUENTA;
			// 		}
					
			// 		$usuario = User::find($usuid);
			// 		$objeto->esPadre = $this->esUsuarioPadre();
			// 		$usuario->extradata = $objeto;
			// 		return $usuario;
				
			// }

			// //CASO CONTRARIO, SIGUE POR AFIP COMO SIEMPRE.
			// return $this->devolverPadreWS();
		return $this->devolverDomicilioNewPadre();

	}

    //1.0.7
    public function devolverDomicilioNewPadre(){
        $usuid = $this->getPadreId();

        $objeto = $this->getMainObjetoPadre();
        $novedadesPickup = new PickUPController();

        // Realiza la consulta de domicilios
        $domicilio = Domicilios::where([['USU_ID','=',$usuid],['ACTIVO','=', 1]])
            ->whereIn('TIPO_DOMICILIO', [1, 2])
            ->orderBy('TIPO_DOMICILIO', 'DESC')
            ->limit(1)
            ->get();

        if (COUNT($domicilio) > 0) {
            // Consulta si el pickup está activo
            $pickup = $domicilio[0]->TIPO_DOMICILIO == 2;

            if ($pickup) {
                // Novedades Pickup - Solo si es aceptado
                $url = WSController::getWS('novedadesPickup');
                $ws = new WSController();
                $nroCliente  = $this->getClienteNro($usuid);

                $result = $ws->clientMetod($url, ['nroCliente' => $nroCliente], 'POST');
                $resultArray = json_decode($result);

                Session::put('resultArray', $resultArray);

                if (isset($resultArray->entity) && $resultArray->cod == 0 && $resultArray->entity->estadoPickup == 'ACE') {
                    $pickup = true;
                } else {
                    $pickup = false;
                }
            }

            // Si el pickup no está activo, verifica el domicilio remitente
            if (!$pickup) {
                $domicilioRemitente = Domicilios::where([['USU_ID','=',$usuid],['ACTIVO','=', 1]])
                    ->whereIn('TIPO_DOMICILIO', [1])
                    ->limit(1)
                    ->get();

                if (isset($domicilioRemitente[0])) {
                    $domicilio = $domicilioRemitente;
                } else {
                    return $this->devolverPadreWS();
                }
            }


        	if (isset($domicilio[0]->PROVINCIA)){
        		$res_prov = DB::table('TMP_PROVINCIA')->where('PRO_CODIGO', '=', trim($domicilio[0]->PROVINCIA))->limit(1)->get();
        		if (COUNT($res_prov) > 0){
        			$objeto->PROVINCIANOMBRE = $res_prov[0]->PRO_NOMBRE;
        			$objeto->provincia_codigo = $res_prov[0]->PRO_CODIGO;
        			$objeto->PROVINCIA = $res_prov[0]->PRO_CODIGO;
        		}
        	}

        	$objeto->COD_AREA_TELEFONO = $domicilio[0]->COD_AREA_TELEFONO;
        	$objeto->TELEFONO = $domicilio[0]->TELEFONO;
        	$objeto->TELEFONOCOMPLETO = $domicilio[0]->COD_AREA_TELEFONO . " " . $domicilio[0]->TELEFONO;
        	$objeto->COD_AREA_CELULAR = $domicilio[0]->COD_AREA_CELULAR;
        	$objeto->CELULAR = $domicilio[0]->CELULAR;
        	$objeto->CELULARCOMPLETO = $domicilio[0]->COD_AREA_CELULAR . " " . $domicilio[0]->CELULAR;
        	$objeto->codigoPostal = $domicilio[0]->CP;
        	$objeto->CP = $domicilio[0]->CP;
        	$objeto->EMAIL = $domicilio[0]->EMAIL;
        	$objeto->CALLE = $domicilio[0]->CALLE;
        	$objeto->ALTURA = $domicilio[0]->ALTURA;
        	$objeto->NUMERO = $domicilio[0]->ALTURA;
        	$objeto->PISO = $domicilio[0]->PISO;
        	$objeto->DEPARTAMENTO = $domicilio[0]->DEPARTAMENTO;
        	$objeto->DOMICILIO = $domicilio[0]->CALLE . " " . $domicilio[0]->ALTURA . " " . $domicilio[0]->PISO . " " . $domicilio[0]->DEPARTAMENTO;
        	$objeto->LOCALIDAD = $domicilio[0]->LOCALIDAD;
        	$objeto->OBSERVACIONES = $domicilio[0]->OBSERVACIONES;
        	$objeto->RANGO_HORARIO = $domicilio[0]->RANGO_HORARIO;
        	$objeto->DIA_SEMANA = $domicilio[0]->DIA_SEMANA;
        	$objeto->TIPO = $domicilio[0]->TIPO_DOMICILIO;
        	$objeto->razonSocial = $domicilio[0]->RAZONSOCIAL;
        	$objeto->ACTIVO = $domicilio[0]->ACTIVO;

        	$datosAdic = DB::table('DATOS_ADICIONALES')->where('USU_ID', '=', $usuid)->limit(1)->get();
        	if (COUNT($datosAdic) > 0){
        		$objeto->nroCliente = $datosAdic[0]->CLIENTE;
        		$objeto->nroSubCuenta = $datosAdic[0]->SUBCUENTA;
        	}

        	$usuario = User::find($usuid);
        	$objeto->esPadre = $this->esUsuarioPadre();
        	$usuario->extradata = $objeto;
        	return $usuario;

        }else{
            $datosAdic = DB::table('DATOS_ADICIONALES')->where('USU_ID', '=', $usuid)->limit(1)->get();
            $objeto->nroCliente = $datosAdic[0]->CLIENTE;
			$objeto->nroSubCuenta = $datosAdic[0]->SUBCUENTA;
			$objeto->email = $datosAdic[0]->EMAIL; //SIEMRE DE LARAVEL, NADIE LO GUARDA
            if(is_null($datosAdic[0]->origen_sucursal) || $datosAdic[0]->origen_sucursal==''){
					$objeto->prov_adic = $datosAdic[0]->PROVINCIA;
				}else{
					$objeto->prov_adic = substr($datosAdic[0]->origen_sucursal,0,1);
				}
			$objeto->sucursal =$datosAdic[0]->origen_sucursal;

            if (isset($datosAdic[0]->PROVINCIA)){
            	$res_prov = DB::table('TMP_PROVINCIA')->where('PRO_CODIGO', '=', trim($datosAdic[0]->PROVINCIA))->get();
            	if (COUNT($res_prov) > 0){
            		$objeto->provincia = $res_prov[0]->PRO_NOMBRE;
            		$objeto->provincia_codigo = $res_prov[0]->PRO_CODIGO;
            	}
            }

            $objeto->PROVINCIA = $objeto->provincia_codigo;
            $objeto->EMAIL = $objeto->email;
            $objeto->CALLE = $datosAdic[0]->CALLE;
            $objeto->ALTURA = $datosAdic[0]->ALTURA;
            $objeto->PISO = $datosAdic[0]->PISO;
            $objeto->DEPARTAMENTO = $datosAdic[0]->DEPARTAMENTO;
            $objeto->CP = $datosAdic[0]->CP;
            $objeto->TELEFONO = $datosAdic[0]->TELEFONO;
            $objeto->LOCALIDAD = $datosAdic[0]->LOCALIDAD;

            $usuario = User::find($usuid);
        	$objeto->esPadre = $this->esUsuarioPadre();
        	$usuario->extradata = $objeto;
        	return $usuario;
        }

    }
    //1.0.7

	public function getPadreId($usuid = "")
	{
		if ($usuid == "")
		$usuid = Auth::id();

		//SI NO TIENE USU_ID, ES NULO, POR ENDE ES USUARIO PADRE
		$datos = DB::table('users')->where('id', '=', $usuid)->whereNotNull('user_id')->get();
		if (COUNT($datos) > 0) {
			$usuid = $datos[0]->user_id;
		}
		return $usuid;
	}
	public function getClienteNro($usuid = "")
	{
		if ($usuid == "")
		$usuid = Auth::id();

		//SI NO TIENE USU_ID, ES NULO, POR ENDE ES USUARIO PADRE
		$datos = DB::table('users')->where('id', '=', $usuid)->whereNotNull('user_id')->get();
		if (COUNT($datos) > 0) {
			$usuid = $datos[0]->user_id;
		}
		$datosAdic = DB::table('DATOS_ADICIONALES')->where('USU_ID', '=', $usuid)->get();
		$nroCliente = (isset($datosAdic[0]->CLIENTE))?$datosAdic[0]->CLIENTE:"";
		return $nroCliente;
	}
	/*Verifica si tiene datos adicionales/fiscales o si el padre tiene datos adicionales*/
	public function tieneDatos($usuid = "")
	{
		if ($usuid == "")
		$usuid = Auth::id();
		$usuid = $this->getPadreId($usuid);
		$datos = DB::table('DATOS_ADICIONALES')->where('USU_ID', '=', $usuid)->get();
		$tienedatos = false;
		if (COUNT($datos)>0){
			$tienedatos = true;
		}
		return $tienedatos;
	}
	/*Trae Datos Adicionales*/
	public function traerDatos($usuid = "")
	{
		if ($usuid == "")
		$usuid = Auth::id();
		$usuid = $this->getPadreId($usuid);
		$traerdatos = DB::table('DATOS_ADICIONALES')->where('USU_ID', '=', $usuid)->get();
		return $traerdatos;
	}
	public function treatStrDate($valor = "", $origen = "DD/MM/AAAA", $destino = "AAAA-MM-DD")
	{
		if ( (isset($valor)) && ($valor != "") ){
			$valor = str_replace("'","",$valor);
			$valor = str_replace('"',"",$valor);
			$valor = str_replace("\\","",$valor);
			$valor = str_replace("\n","",$valor);
			$valor = str_replace("\r","",$valor);
			
			if ($origen == "DD/MM/AAAA" && $destino == "AAAA-MM-DD"){
				$vvalor = explode("/",$valor);
				if (COUNT($vvalor) == 3)
				$valor = $vvalor[2] . "-" . $vvalor[1] . "-" . $vvalor[0];
			}
			if ($origen == "AAAA-MM-DD" && $destino == "DD.MM.AAAA"){
				$vvalor 	= explode("-",$valor);
				if (COUNT($vvalor) == 3){
					$valorAAAA 	= $vvalor[0];
					$valorMM   	= $vvalor[1]; if (strlen($valorMM) == 1) $valorMM = "0" . $valorMM;
					$valorDD   	= $vvalor[2]; if (strlen($valorDD) == 1) $valorDD = "0" . $valorDD;
					$valor 		= $valorDD . "." . $valorMM . "." . $valorAAAA;
				}
			}
			if ($origen == "DD.MM.AAAA" && $destino == "DD/MM/AAAA"){
				$valor = str_replace(".","/",$valor);
			}
			if ($origen == "AAAA-MM-DD" && $destino == "AAAA-MM-DD"){
				$vvalor 	= explode("-",$valor);
				if (COUNT($vvalor) == 3){
					$valorAAAA 	= $vvalor[0];
					$valorMM   	= $vvalor[1]; if (strlen($valorMM) == 1) $valorMM = "0" . $valorMM;
					$valorDD   	= $vvalor[2]; if (strlen($valorDD) == 1) $valorDD = "0" . $valorDD;
					$valor 		= $valorAAAA . "-" . $valorMM . "-" . $valorDD;
				}
			}
			if ($origen == "DD/MM/AAAA" && $destino == "DD.MM.AAAA"){
				$valor = str_replace("/",".",$valor);
			}
			if ($origen == "DD/MM/AAAA" && $destino == "AAAAMMDD"){
				$vvalor = explode("/",$valor);
				if (COUNT($vvalor) == 3)
				$valor = $vvalor[2] . $vvalor[1] . $vvalor[0];
			}
			if ($origen == "AAAAMMDD" && $destino == "DD/MM/AAAA"){
				if (strlen($valor) == 8)
				$valor = substr($valor,6,2) . "/" .  substr($valor,4,2) . "/" . substr($valor,0,4);
			}
		}
		return $valor;
	}
	public function scanFechaEntrada($valor = ""){
		$fechasalida = ""; //SIEMPRE DEBE RETORNAR LA FUNCION "DD/MM/AAAA"
		
		if (isset($valor)){
			$fechasalida = $valor;
			$fechasalida = trim($fechasalida);
			//CONVIERTO A UN SEPARADOR EN COMUN (-)
			$fecha_a_tratar = str_replace("/","-",$fechasalida);
			$vfecha = explode("-",$fecha_a_tratar);

			//SI TIENE 3 indices  ["AAAA","MM","DD"] o ["DD","MM","AAAA"]
			if (COUNT($vfecha) == 3){
				
				$suma = strlen($vfecha[0]) + strlen($vfecha[1]) + strlen($vfecha[2]);
				
				
				//LA SUMA TIENE QUE SER 8 CARACTERES (Ej "31122018") 
				//ADEMAS TIENE QUE TENER EL ANO DE 4 CARACTERES YA SEA AL PRINCIPIO O AL FINAL AAAAMMDD o DDMMAAAA.
				//ADEMAS EL MES QUE VIENE SIEMPRE EN EL MEDIO TIENE QUE TENER 2 CARACTERES.
				
				if  ( ($suma == 8) && (strlen($vfecha[1]) == 2) && ( (strlen($vfecha[0]) == 4) || (strlen($vfecha[2]) == 4) ) ){
				
					//CASO "AAAA-MM-DD"
					if ( (strlen($vfecha[0]) == 4) && (strlen($vfecha[1]) == 2) && (strlen($vfecha[2]) == 2) ) {
						$fechasalida = $vfecha[2] . "/" . $vfecha[1] . "/" . $vfecha[0]; 	
					}
					//CASO "DD-MM-AAAA"
					if ( (strlen($vfecha[0]) == 2) && (strlen($vfecha[1]) == 2) && (strlen($vfecha[2]) == 4) ) {
						$fechasalida = $vfecha[0] . "/" . $vfecha[1] . "/" . $vfecha[2]; 	
					}
				
				}
				
			}
		}
		return $fechasalida; //RETORNA DD/MM/AAAA SIEMPRE
	}
	public function treatStr($valor = "")
	{
		$valor = str_replace("'","",$valor);
		$valor = str_replace('"',"",$valor);
		$valor = str_replace("\\","",$valor);
		$valor = str_replace("\n","",$valor);
		$valor = str_replace("\r","",$valor);
		$valor = trim($valor);
		return $valor;
	}
	public function onlyAZ09($valor = "")
	{
		$valor = str_replace("'","",$valor);
		$valor = str_replace('"',"",$valor);
		$valor = str_replace("\\","",$valor);
		$valor = str_replace("\n","",$valor);
		$valor = str_replace("\r","",$valor);
		$valor = trim($valor);
		$nuevovalor = "";
		$valores = array();
		$valores[" "] = "OK";
		$valores["A"] = "OK";
		$valores["B"] = "OK";
		$valores["C"] = "OK";
		$valores["D"] = "OK";
		$valores["E"] = "OK";
		$valores["F"] = "OK";
		$valores["G"] = "OK";
		$valores["H"] = "OK";
		$valores["I"] = "OK";
		$valores["J"] = "OK";
		$valores["K"] = "OK";
		$valores["L"] = "OK";
		$valores["M"] = "OK";
		$valores["N"] = "OK";
		$valores["Ñ"] = "OK";
		$valores["O"] = "OK";
		$valores["P"] = "OK";
		$valores["Q"] = "OK";
		$valores["R"] = "OK";
		$valores["S"] = "OK";
		$valores["T"] = "OK";
		$valores["U"] = "OK";
		$valores["V"] = "OK";
		$valores["W"] = "OK";
		$valores["X"] = "OK";
		$valores["Y"] = "OK";
		$valores["Z"] = "OK";
		
		$valores["a"] = "OK";
		$valores["b"] = "OK";
		$valores["c"] = "OK";
		$valores["d"] = "OK";
		$valores["e"] = "OK";
		$valores["f"] = "OK";
		$valores["g"] = "OK";
		$valores["h"] = "OK";
		$valores["i"] = "OK";
		$valores["j"] = "OK";
		$valores["k"] = "OK";
		$valores["l"] = "OK";
		$valores["m"] = "OK";
		$valores["n"] = "OK";
		$valores["ñ"] = "OK";
		$valores["o"] = "OK";
		$valores["p"] = "OK";
		$valores["q"] = "OK";
		$valores["r"] = "OK";
		$valores["s"] = "OK";
		$valores["t"] = "OK";
		$valores["u"] = "OK";
		$valores["v"] = "OK";
		$valores["w"] = "OK";
		$valores["x"] = "OK";
		$valores["y"] = "OK";
		$valores["z"] = "OK";
		
		$valores["0"] = "OK";
		$valores["1"] = "OK";
		$valores["2"] = "OK";
		$valores["3"] = "OK";
		$valores["4"] = "OK";
		$valores["5"] = "OK";
		$valores["6"] = "OK";
		$valores["7"] = "OK";
		$valores["8"] = "OK";
		$valores["9"] = "OK";		
		
		$vvalor = str_split($valor);
		for ($i=0;$i<COUNT($vvalor);$i++){
			if (isset($valores[$vvalor[$i]]))
				$nuevovalor .= $vvalor[$i];
		}
		return $nuevovalor;
	}
	public function isAZ09SinEnieValida($valor = "")
	{
		$valores = array();
		$valores[" "] = "OK";
		$valores["A"] = "OK";
		$valores["B"] = "OK";
		$valores["C"] = "OK";
		$valores["D"] = "OK";
		$valores["E"] = "OK";
		$valores["F"] = "OK";
		$valores["G"] = "OK";
		$valores["H"] = "OK";
		$valores["I"] = "OK";
		$valores["J"] = "OK";
		$valores["K"] = "OK";
		$valores["L"] = "OK";
		$valores["M"] = "OK";
		$valores["N"] = "OK";
		//$valores["Ñ"] = "OK";
		$valores["O"] = "OK";
		$valores["P"] = "OK";
		$valores["Q"] = "OK";
		$valores["R"] = "OK";
		$valores["S"] = "OK";
		$valores["T"] = "OK";
		$valores["U"] = "OK";
		$valores["V"] = "OK";
		$valores["W"] = "OK";
		$valores["X"] = "OK";
		$valores["Y"] = "OK";
		$valores["Z"] = "OK";
		
		$valores["a"] = "OK";
		$valores["b"] = "OK";
		$valores["c"] = "OK";
		$valores["d"] = "OK";
		$valores["e"] = "OK";
		$valores["f"] = "OK";
		$valores["g"] = "OK";
		$valores["h"] = "OK";
		$valores["i"] = "OK";
		$valores["j"] = "OK";
		$valores["k"] = "OK";
		$valores["l"] = "OK";
		$valores["m"] = "OK";
		$valores["n"] = "OK";
		//$valores["ñ"] = "OK";
		$valores["o"] = "OK";
		$valores["p"] = "OK";
		$valores["q"] = "OK";
		$valores["r"] = "OK";
		$valores["s"] = "OK";
		$valores["t"] = "OK";
		$valores["u"] = "OK";
		$valores["v"] = "OK";
		$valores["w"] = "OK";
		$valores["x"] = "OK";
		$valores["y"] = "OK";
		$valores["z"] = "OK";
		
		$valores["0"] = "OK";
		$valores["1"] = "OK";
		$valores["2"] = "OK";
		$valores["3"] = "OK";
		$valores["4"] = "OK";
		$valores["5"] = "OK";
		$valores["6"] = "OK";
		$valores["7"] = "OK";
		$valores["8"] = "OK";
		$valores["9"] = "OK";
		$valores["@"] = "OK";
		$valores["."] = "OK";

		$esvalida = true;
		$vvalor = str_split($valor);
		//dd($valor, $vvalor);
		for ($i=0;$i<COUNT($vvalor);$i++){
			if (!isset($valores[$vvalor[$i]])){
				//dd($valor, $vvalor, $valores, $vvalor[$i], $i);
				$esvalida = false;
				break;
			}
		}
		return $esvalida;
	}
	public function only09Dot($valor = "")
	{
		$valor = str_replace("'","",$valor);
		$valor = str_replace(",","",$valor);
		$valor = str_replace('"',"",$valor);
		$valor = str_replace("\\","",$valor);
		$valor = str_replace("\n","",$valor);
		$valor = str_replace("\r","",$valor);
		$valor = trim($valor);
		$nuevovalor = "";
		$valores = array();		
		$valores["."] = "OK";
		$valores["0"] = "OK";
		$valores["1"] = "OK";
		$valores["2"] = "OK";
		$valores["3"] = "OK";
		$valores["4"] = "OK";
		$valores["5"] = "OK";
		$valores["6"] = "OK";
		$valores["7"] = "OK";
		$valores["8"] = "OK";
		$valores["9"] = "OK";		
		
		$vvalor = str_split($valor);
		for ($i=0;$i<COUNT($vvalor);$i++){
			if (isset($valores[$vvalor[$i]]))
				$nuevovalor .= $vvalor[$i];
		}
		return $nuevovalor;
	}
	public function cleanLine($valor = "")
	{
		$valor = str_replace("'","",$valor);
		$valor = str_replace('"',"",$valor);
		$valor = str_replace("\\","",$valor);
		$valor = str_replace("\n","",$valor);
		$valor = str_replace("\r","",$valor);
		$valor = trim($valor);
		return $valor;
	}
	public function auditar($request = null,$user_id = "", $evento = "", $auditable_type = "", $new_values = "", $old_values = "", $ip_address = "", $url = "", $user_agent = "", $created_at = "", $updated_at = "", $auditable_id=0)
	{
		$objaudit = new AuditController();
		return $objaudit->auditar($request,$user_id,$evento,$auditable_type,$new_values,$old_values,$ip_address,$url,$user_agent,$created_at,$updated_at,$auditable_id);
	}
	public function getMenu($pUSU_ID = "", $pNAME = "", $pDISPLAY_NAME = "", $pDESCRIPTION = "")
	{
		$sqlfilter = "";
		if ($pNAME != "") $sqlfilter .= " @pNAME = '" .  $pNAME . "',";
		if ($pDISPLAY_NAME != "") $sqlfilter .= " @pDISPLAY_NAME = '" .  $pDISPLAY_NAME . "',";
		if ($pDESCRIPTION != "") $sqlfilter .= " @pDESCRIPTION = '" .  $pDESCRIPTION . "',";
		$sqlfilter = substr($sqlfilter,0,(strlen($sqlfilter)-1));
		$qsql = "exec dbo.[WEB_MENU_TITULO_OBTENER] @pUSU_ID = " . $pUSU_ID . ", " . $sqlfilter;
		//print_r($qsql);
		$res = DB::select($qsql);
		
		
		
		if (COUNT($res) == 0){
			return array("TITULO"=>"","NAME"=>"","DISPLAY_NAME"=>"","DESCRIPTION"=>"");
		} else 
			{
				try {
					//SE TIENE QUE GARANTIZAR QUE EL DATO DE SQL/STORE PROCEDURE ES latin1_general_cs_as PARA QUE NO GENERE PROBLEMAS.
					return array(
								"TITULO" => iconv("ISO-8859-1", "UTF-8", $res[0]->DESCRIPTION),
								"NAME" => iconv("ISO-8859-1", "UTF-8", $res[0]->NAME),
								"DISPLAY_NAME" => iconv("ISO-8859-1", "UTF-8", $res[0]->DISPLAY_NAME),
								"DESCRIPTION" => iconv("ISO-8859-1", "UTF-8", $res[0]->DESCRIPTION)
					);
				}
				//catch exception
				catch(Exception $e) {
					return array("TITULO"=>$res[0]->DESCRIPTION,"NAME"=>$res[0]->NAME,"DISPLAY_NAME"=>$res[0]->DISPLAY_NAME,"DESCRIPTION"=>$res[0]->DESCRIPTION);
				}
			}
	}
	public function getMenues($pUSU_ID = "", $pNAME = "", $pDISPLAY_NAME = "", $pDESCRIPTION = "")
	{
		$sqlfilter = "";
		if ($pNAME != "") $sqlfilter .= " @pNAME = '" .  $pNAME . "',";
		if ($pDISPLAY_NAME != "") $sqlfilter .= " @pDISPLAY_NAME = '" .  $pDISPLAY_NAME . "',";
		if ($pDESCRIPTION != "") $sqlfilter .= " @pDESCRIPTION = '" .  $pDESCRIPTION . "',";
		$sqlfilter = substr($sqlfilter,0,(strlen($sqlfilter)-1));
		$qsql = "exec dbo.[WEB_MENU_TITULO_OBTENER] @pUSU_ID = " . $pUSU_ID . ", " . $sqlfilter;
		$res = DB::select($qsql);
		return $res;
	}
	public function tienePermisos($pUSU_ID, $pPERMISSION, $redirectto = "1"){
		$tiene = false;
		$qsql = "exec dbo.[WEB_TIENE_PERMISOS] @pUSU_ID = " . $pUSU_ID . ", @pPERMISSION = '" . $pPERMISSION . "'";
		$res = DB::select($qsql);
		if ( (COUNT($res) > 0) && (isset($res[0]->ERROR)) && ($res[0]->ERROR == "0") )
		$tiene = true;
		if ($redirectto == "1")
		return redirect('/logout');
		else
		return $tiene;
	}
	
	
	
	/*
     * Trae la url de donde proviene
     */	 
	public function getLastURL(){
			
			$url = request()->headers->get('referer');
			
			$test = explode("/",$url);

			$end = end( $test );
			
			$t = explode ("?", $end);
		
			return current($t);
		
	}
	
	
	public function getEncuestaDondeNosConociste(){ 
		return DB::table('encuesta_donde_nos_conociste')->get();
	}
	
	// add fn kb-128 - funcion base: devolverDomicilioPadre
	public function obtenerEmail() {
		$usuid 		= $this->getPadreId();
		$where 		= [['USU_ID','=',$usuid],['ACTIVO','=', 1]];
		$domicilio 	= Domicilios::where( $where )->whereIn('TIPO_DOMICILIO', [1, 2])->orderBy( 'TIPO_DOMICILIO', 'DESC' )->limit(1)->get(); 
		if ( COUNT($domicilio) > 0 ) {
			$esDomicilioPickup = ( $domicilio[0]->TIPO_DOMICILIO == 2 );
			if( $esDomicilioPickup ) {
				$url 			= WSController::getWS('novedadesPickup');
				$ws 			= new WSController(); 				
				$nroCliente  	= $this->getClienteNro($usuid);
				$result 		= $ws->clientMetod( $url, array( 'nroCliente' => $nroCliente ), 'POST' );
				$resultArray 	= json_decode($result); 
				$pickupAceptado	= false;
				$ws_execute_ok	= ( isset( $resultArray->entity ) && ( $resultArray->cod  == 0) );
				if( $ws_execute_ok ) {
					$pickupAceptado = ($resultArray->entity->estadoPickup == 'ACE');
				}
				if( !$pickupAceptado ) {
					$domicilioRemitente = Domicilios::where( $where )->whereIn('TIPO_DOMICILIO', [1])->limit(1)->get();
					$esRemitenteOK = (isset($domicilioRemitente) && COUNT($domicilioRemitente) > 0 );
					if( $esRemitenteOK ) {
						$domicilio = $domicilioRemitente;
					} else {
						$return = $this->devolverDomicilioNewPadre();
						return $return->extradata->EMAIL;
					}
				}								
			}
			return $domicilio[0]->EMAIL;		
		}
		$return = $this->devolverDomicilioNewPadre();
		return $return->extradata->EMAIL;
	}
	// end fn obtenerEmail
	
}
?>