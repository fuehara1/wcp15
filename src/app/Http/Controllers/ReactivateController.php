<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Validator;
use App\User;
use Session;
use App\comunes;
use Zizaco\Entrust\EntrustFacade as Entrust;
use App\Mail\ActivateUserEmailVerification;

/*
 * @modifications
 * SPantaleo - 1.0.7 - 2019-02-19 - Se agrego re-captcha
 * 
 */

class ReactivateController extends Controller
{
	public function index()
	{
		return view('auth.passwords.reactivate');
	}
	
	public function email_rules(array $data){
       $messages = [
              'email.required' => 'Por favor, ingresá tu email'
        ];

        $validator = Validator::make($data, [
			  'email' => 'required|string|email|max:255',
			  'g-recaptcha-response' => 'required|recaptcha',
        ], $messages);
      return $validator;
    }
	
	public function reactivarCuenta(Request $request){
		$perror = "0";
		$msg = "Se ha enviado a su email un enlace para la reactivaci&oacute;n de la cuenta.<br>Record&aacute; revisar la carpeta de spam o correo no deseado.";

		$request_data = $request->All();

		
		$validator = $this->email_rules($request_data);
		
		if ($perror == "0"){
			if($validator->fails()){
			  $perror = "1";
			  $msg = "Error al validar su email";
			}	else	{
							//ACTUALIZO PARA EL USUARIO QUE ESTA EN SESION Y EL ID RESPECTIVO.
							$usuarios = User::where([['email','=',$request->email]])->get();
							if (COUNT($usuarios) == 0){
								$perror = "1";
								$msg = "Error, debe ingresar un email existente.";
							} else 	{
								
										if ($usuarios[0]->firsttime == "1"){
											$perror = "1";
											$msg = "Usted ya ha activado su cuenta.";
											
										} else 	{
													$res = DB::table('user_activations')->where('user_id', $usuarios[0]->id)->get();
													$usuario = User::find($usuarios[0]->id);
													\Mail::to($usuarios[0]->email)->send(new ActivateUserEmailVerification($usuario,$res[0]->token,"",false));
												}
									}
						}
		}
		echo '{"error":"' . $perror . '","msg":"' . $msg . '"}';
	}
	    
    
    
}
