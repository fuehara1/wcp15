<?php
namespace App\Http\Controllers;
use App\comunes;
use App\Http\Controllers\Auth\RegisterController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Zizaco\Entrust\EntrustFacade as Entrust;
use App\Models\Permission;
use App\Models\Role;
use App\Mail\EmailVerification;
use App\User;
use App\RoleUser;
use App\ActivationService; 
use Route;
use Illuminate\Support\Facades\Auth;
/*
* @fechadesde 				2018-05-20
* @version 1.0.2
* @modifications
* GCar - 1.0.2 - 2018-05-20 - Cambios varios en envio de sub usuario (fijarse carpeta spam)
* 
*/

class SubUserController extends Controller
{
	protected $activationService;
    public function __construct(ActivationService $activationService )
    {
        $this->middleware('auth');
		$this->activationService = $activationService;
    }
	public function form()
	{
		
		//Valida si el usuario esta logueado
		$userController = new \App\Http\Controllers\UserController();	
		if($userController->loginCheck() == false){
			return redirect('/logout');
		}
		
		$usu_id = Auth::id();
		$subusuarios = DB::table('users')->where('user_id', '=', $usu_id)->get();
		$roles = DB::table('roles')->where('subuser_enable', '=', 1)->get();
		$objCom = new comunesController();	
		
		if ($objCom->esUsuarioPadre() == true){
			$extradata= array();		
			$extradata["size"] = "LARGE";
			return view('usuario.subusuarios', ['subusuarios' => $subusuarios, 'roles' => $roles, 'modals' => $objCom->getModals("0", $extradata)] );
		} else {
			echo "Error al acceder.";
		}
	}
	public function set(Request $request)
	{
		$perror = "0";
		$msg = "Usuario agregado correctamente<br/>Te enviamos un correo electr&oacute;nico para que puedas activar tu cuenta.<br>Record&aacute; revisar la carpeta de spam o correo no deseado.";
		$usu_id = Auth::id();
		
		//Valida si el usuario esta logueado
		$userController = new \App\Http\Controllers\UserController();	
		
		if ( (!isset($usu_id)) || ($userController->loginCheck() == false) ){
			$perror = "1";
			$msg = "Error, ingrese nuevamente al sistema.";
		} else 	{
			
					$objCom = new comunesController();
					if ($objCom->esUsuarioPadre()==false){
						$perror = "1";
						$msg = "No tiene permisos de usuario para realizar esta accion."; //SOLO UN USUARIO PADRE PUEDE REALIZAR EL ALTA DE SUBUSUARIOS
					} else 	{
						
								$retorno = $objCom->validarInputsUsuarioAlta($request, false);
								if ($retorno["error"] == "1") {
									$perror = "1";
									$msg = "Verifique los siguientes campos:<br/>" . $retorno["msg"];
								} else 	{
											if ( (!isset($request->rol)) || ($request->rol == "") ){
												$perror = "1";
												$msg = "Debe seleccionar un rol para poder continuar.";
											} else	{
														//EL ROL EXISTE?
														$roles = DB::table('roles')->where('id', '=', $request->rol)->get();
														if (COUNT($roles) == 0){
															$perror = "1";
															$msg = "Debe seleccionar un rol para poder continuar.";
														} else 	{
																	//SI EL ROL EXISTE PERO NO ES UNO HABILITADO PARA SETEAR PARA SUBUSUARIOS
																	if ($roles[0]->subuser_enable == "0"){
																		$perror = "1";
																		$msg = "Debe seleccionar un rol para poder continuar.";
																	} else 	{
																				$pwd = $objCom->randomPassword();
																				$resultado = $objCom->altaSubUsu($request,$pwd,$usu_id);
																				if ($resultado["error"] == "1"){
																					$perror = "1";
																					$msg = "No se pudo dar de alta el Usuario";
																				} else {
																						$user = $resultado["usuario"];
																						RoleUser::create([
																							'user_id' => $user->id,
																							'role_id' => $request->rol, 
																						]);
																						$usuario = User::find($user->id);
																						$usuario->user_id = $usu_id;
																						$usuario->save();
																						$objCom->auditar($request,$usu_id, "created","SubUserController\\set",'{"RoleUser->role_id":"' . $request->rol . '","user_id":"'.$usu_id.'","id":"'.$user->id.'","name":"'.$usuario->name.'","lastname":"'.$usuario->lastname.'","email":"'.$usuario->email.'"}');
																						/*
																						$retorno = $this->activa($request, $user->id, true);
																						if ($retorno["error"] == "1"){
																							$perror = "1";
																							$msg = "Se di&oacute; de alta el usuario pero no se pudo activar.";
																						}
																						*/																			
																				}
																			}
																}
													}
										}
							}
				}
		echo '{"error":"' . $perror . '","msg":"' . $msg . '"}';
	}
	public function makeTableSubUsers($usuarios, $opciones) {		
		return view('usuario.tabla_subusuarios', [
				'usuarios' => $usuarios,
				'opciones' => $opciones
		]); 
    }
	public function get(){
		$usu_id = Auth::id();
		if (!isset($usu_id)){
			echo "Error, ingrese nuevamente al sistema.";
		} else 	{
					$usuarios = DB::select("exec dbo.WEB_SUBUSUARIOS_LISTA " . $usu_id);
					$roles = DB::table('roles')->where('subuser_enable', '=', 1)->get();
					$objCom = new comunesController();
		
					//SOLO MUESTRO SUBUSUARIO SI ES UN USUARIO PADRE
					if  ( (COUNT($usuarios) == 0) || ($objCom->esUsuarioPadre()==false) ){
						echo "Sin Usuarios creados.";
					} else {
							$opciones = "<option value='' >Seleccionar...</option>";
							for ($i=0;$i<COUNT($roles);$i++){
								$opciones .= "<option value='" .  $roles[$i]->id . "'>" . $roles[$i]->display_name . "</option>";
							}
							echo $this->makeTableSubUsers($usuarios,$opciones);	
					}

				}
	}
	public function activa(Request $request, $subusu_id = "", $retornar_hash = false){
		$perror = "0";
		$msg = "usuario activado correctamente.";
		if ($subusu_id == "") $subusu_id = $request->subusu_id;
		$usu_id = Auth::id();
		
		//Valida si el usuario esta logueado
		$userController = new \App\Http\Controllers\UserController();
		
		if ( (!isset($usu_id)) || ($userController->loginCheck() == false) ){
			$perror = "1";
			$msg = "Error, ingrese nuevamente al sistema.";
		} else 	{
					//ACTUALIZO PARA EL USUARIO QUE ESTA EN SESION Y EL ID RESPECTIVO.
					$usuarios = User::where([['id','=',$subusu_id],['user_id','=', $usu_id]])->get();
					if (COUNT($usuarios) == 0){
						$perror = "1";
						$msg = "Error, debe ingresar un usuario correcto.";
					} else {
						
								//ACTUALIZO PARA EL USUARIO QUE ESTA EN SESION Y EL ID RESPECTIVO.
								$usuarios = User::where([['id','=',$subusu_id],['user_id','=', $usu_id],['activated','=', 0]])->get();
								if (COUNT($usuarios) == 0){
									$perror = "1";
									$msg = "Error, el usuario debe estar desactivado para poder realizar esta operaci&oacute;n";
								} else {
									
										$usuario = User::find($subusu_id);
										if ($usuario->firsttime == 0){
											$perror = "1";
											$msg = "Error, el usuario debe activar su cuenta antes de poder realizar esta operaci&oacute;n";
										} else 	{
												$usuario->activated = 1;
												$usuario->save();
												$objCom = new comunesController();
												$objCom->auditar($request,$usu_id, "updated","SubUserController\\activa",'{"id":"' . $subusu_id . '","activated":"1"}');
												//$this->activationService->activateUser($usuario->token);									
												}
								}
							}
				}
		if ($retornar_hash){
			$salida = array("error" => $perror, "msg" => $msg);
		} else {
			echo '{"error":"' . $perror . '","msg":"' . $msg . '"}';
		}
	}
	public function desactiva(Request $request){
		$perror = "0";
		$msg = "usuario desactivado correctamente.";
		$subusu_id = $request->subusu_id;
		$usu_id = Auth::id();
		
		//Valida si el usuario esta logueado
		$userController = new \App\Http\Controllers\UserController();	
		
		if ( (!isset($usu_id)) || ($userController->loginCheck() == false) ){
			$perror = "1";
			$msg = "Error, ingrese nuevamente al sistema.";
		} else 	{
					//ACTUALIZO PARA EL USUARIO QUE ESTA EN SESION Y EL ID RESPECTIVO.
					$usuarios = User::where([['id','=',$subusu_id],['user_id','=', $usu_id]])->get();
					if (COUNT($usuarios) == 0){
						$perror = "1";
						$msg = "Error, debe ingresar un usuario correcto.";
					} else {
						
								//ACTUALIZO PARA EL USUARIO QUE ESTA EN SESION Y EL ID RESPECTIVO.
								$usuarios = User::where([['id','=',$subusu_id],['user_id','=', $usu_id],['activated','=', 1]])->get();
								if (COUNT($usuarios) == 0){
									$perror = "1";
									$msg = "Error, el usuario debe estar activado para poder realizar esta operaci&oacute;n";
								} else 	{
									
						
											$usuario = User::find($subusu_id);
											$usuario->activated = 0;
											$usuario->save();
											$objCom = new comunesController();
											$objCom->auditar($request,$usu_id, "updated","SubUserController\\desactiva",'{"id":"' . $request->subusu_id . '","activated":"0"}');
									
										}
					}
				}
		echo '{"error":"' . $perror . '","msg":"' . $msg . '"}';
	}
	public function resend(Request $request){
		$perror = "0";
		$msg = "Reenv&iacute;o de email satisfactorio.";
		$usu_id = Auth::id();
		
		//Valida si el usuario esta logueado
		$userController = new \App\Http\Controllers\UserController();	
		
		if ( (!isset($usu_id)) || ($userController->loginCheck() == false) ){
			$perror = "1";
			$msg = "Error, ingrese nuevamente al sistema.";
		} else 	{
					//ACTUALIZO PARA EL USUARIO QUE ESTA EN SESION Y EL ID RESPECTIVO.
					$usuarios = User::where([['id','=',$request->subusu_id],['user_id','=', $usu_id]])->get();
					if (COUNT($usuarios) == 0){
						$perror = "1";
						$msg = "Error, debe ingresar un usuario correcto.";
					} else {
							$objCom = new comunesController();
							$resultado = $objCom->sendforgotmailForce($usuarios[0]->email,$usu_id);
							$perror = $resultado["error"];
							$msg = $resultado["msg"];
					}
				}
		echo '{"error":"' . $perror . '","msg":"' . $msg . '"}';
	}
	public function resendReactivar(Request $request){
		$perror = "0";
		$msg = "Se ha enviado a su email un enlace para la reactivaci&oacute;n de la cuenta.";
		$usu_id = Auth::id();
		
		//Valida si el usuario esta logueado
		$userController = new \App\Http\Controllers\UserController();	
		
		if ( (!isset($usu_id)) || ($userController->loginCheck() == false) ){
			$perror = "1";
			$msg = "Error, ingrese nuevamente al sistema.";
		} else 	{
					//ACTUALIZO PARA EL USUARIO QUE ESTA EN SESION Y EL ID RESPECTIVO.
					$usuarios = User::where([['email','=',$request->email]])->get();
					if (COUNT($usuarios) == 0){
						$perror = "1";
						$msg = "Error, debe ingresar un email correcto.";
					} else {
							$objCom = new comunesController();
							$resultado = $objCom->sendforgotmailForceReactivate($usuarios[0]->email,$usu_id);
							$perror = $resultado["error"];
							$msg = $resultado["msg"];
					}
				}
		echo '{"error":"' . $perror . '","msg":"' . $msg . '"}';
	}
	public function cambiarrol(Request $request){
		$perror = "0";
		$msg = "Rol modificado correctamente.";

		$usu_id = Auth::id();
		
		//Valida si el usuario esta logueado
		$userController = new \App\Http\Controllers\UserController();	
		
		if ( (!isset($usu_id)) || ($userController->loginCheck() == false) ){
			$perror = "1";
			$msg = "Error, ingrese nuevamente al sistema.";
		} else 	{
					if ( (!isset($request->subusu_id)) || ($request->subusu_id == "") || (!isset($request->rolant)) || ($request->rolant == "") || (!isset($request->rolnew)) || ($request->rolnew == "") ){
						$perror = "1";
						$msg = "Error, debe ingresar usuario y rol.";
					} else 	{
							$subusuarios = DB::select("exec dbo.WEB_SUBUSUARIOS_CAMBIAR_ROL " . $usu_id . ", " . $request->subusu_id . "," . $request->rolant . "," . $request->rolnew);
							$perror = $subusuarios[0]->error;
							$msg = $subusuarios[0]->msg;
							$objCom = new comunesController();
							$objCom->auditar($request,$usu_id, "updated","SubUserController\\cambiarrol",'{"rol_anterior":"'. $request->rolant .'","rol_nuevo":"' . $request->rolnew . '","id":"' . $request->subusu_id . '"}');
							}
				}
		echo '{"error":"' . $perror . '","msg":"' . $msg . '"}';
	}
	
}
?>