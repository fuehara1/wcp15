<?php
namespace App\Http\Controllers;
use App\comunes;
use App\Mail\ErrorMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Validator;
use Session;
use App\Http\Controllers\WSController;
use App\Domicilios;


/**
 * class DomicilioRemitente
 *
 */
class DomicilioRemitenteController extends Controller
{
    public function __construct(){       	
        $this->middleware('auth');
    }
	

	public function postDomicilio(Request $request){
		
		try	{
			
			$usu_id = Auth::id();
			$request_data = $request->All();
			

			//////////////////////////////////////////
			$url = WSController::getWS('validaCodPostalProv');
			$clienteWS = new WSController();
			
			$datos = array(
				"codProvincia" => $request->provincia, 
				"codPostal" => $request->cp
			);

			$json = $clienteWS->clientMetod($url, $datos, 'POST');

			$rJson = json_decode($json, true);

			//dd($request->provincia, $request->cp, $rJson);
			
			if ($rJson["entity"]["code"] != "OK"){
				return json_encode(array(
					'error' => 1, 
					'msg' => 'El Código Postal ingresado no corresponde con la provincia para el domicilio Remitente.'
				));
			}
			//////////////////////////////////////////
			$validator = $this->domicilioRemitenteController_rules($request_data);
			if($validator->fails()){
				$mensajes = $validator->errors()->all();
				$msg = "";
				for ($i=0;$i<COUNT($mensajes);$i++){
					$msg .= $mensajes[$i] . "<br>";
				}					
				$msg =  str_replace("'","",$msg);
				$msg =  str_replace('"',"",$msg);
				return json_encode(array('error' => 1, 'msg' => 'Error al validar los campos para el domicilio Remitente ' . $msg  ));
			}
			
			$objCom = new comunesController();
			$usuarioId = $objCom->getPadreId();
			
			if(!isset($usuarioId)){
				return json_encode(array('error' => 1, 'msg' => "Sesión finalizada" ));	
			}
			
			$domicilio = Domicilios::where( 'USU_ID', $usuarioId )->where( 'TIPO_DOMICILIO', 1 )->orderBy( 'created_at', 'DESC' )->limit(1)->get(); 
			
			if(!isset($domicilio[0])){

				// Domicilios
				$newDomicilio = new Domicilios;	
				$newDomicilio->USU_ID = $usuarioId;	
				$newDomicilio->TIPO_DOMICILIO =  1;		
				$newDomicilio->PROVINCIA = $request->provincia;	
				$newDomicilio->LOCALIDAD = $request->localidad;	
				$newDomicilio->CALLE = $request->calle;	
				$newDomicilio->ALTURA = isset($request->altura)?$request->altura:'';
				$newDomicilio->PISO = isset($request->piso)?$request->piso:'';	
				$newDomicilio->DEPARTAMENTO = isset($request->dto)?$request->dto:'';	
				$newDomicilio->CP = $request->cp;	
				$newDomicilio->COD_AREA_TELEFONO = isset($request->cod_area)?$request->cod_area:' ';	
				$newDomicilio->TELEFONO = isset($request->telefono)?$request->telefono:' ';	
				$newDomicilio->COD_AREA_CELULAR = $request->cod_area_celular;	
				$newDomicilio->CELULAR = $request->celular;	
				$newDomicilio->EMAIL = $request->mail;	
				$newDomicilio->OBSERVACIONES = isset($request->observ)?$request->observ:' ';	
				$newDomicilio->RANGO_HORARIO = '';	
				$newDomicilio->DIA_SEMANA = '';	
				$newDomicilio->RAZONSOCIAL = $request->razon;				
				$newDomicilio->ACTIVO = 1;	
				$newDomicilio->save();
			
			}else{
				
				Domicilios::where([['USU_ID','=', $usuarioId ]] )
							->where('TIPO_DOMICILIO', 1)
							->update(['PROVINCIA' => $request->provincia, 
									 'LOCALIDAD' => $request->localidad,
									 'CALLE' => $request->calle,
									 'ALTURA' => isset($request->altura)?$request->altura:'',
									 'PISO' => isset($request->piso)?$request->piso:' ',
									 'DEPARTAMENTO' => isset($request->dto)?$request->dto:' ',
									 'CP' => $request->cp,
									 'COD_AREA_TELEFONO' => isset($request->cod_area)?$request->cod_area:' ',
									 'TELEFONO' => isset($request->telefono)?$request->telefono:' ',
									 'COD_AREA_CELULAR' => $request->cod_area_celular,
									 'CELULAR' => $request->celular,
									 'EMAIL' => $request->mail,
									 'OBSERVACIONES' => isset($request->observ)?$request->observ:' ',
									 'RAZONSOCIAL' => $request->razon,	
									 'ACTIVO' => 1									 
									]);				
			}
			
		}catch(Exception $e){

			$user = '';
			if(	Auth::user()->id){
				$user = Auth::user();
				$usu_id = Auth::user()->id;	
			}else{
				$usu_id = 0;
			}	
			
			// guardar log 
			$objCom = new comunesController();				
			$objCom->auditar($request,$usu_id, "created","UserController\\postDomicilio",'Error al guardar domicilio: ' . $e->getMessage() );
			
			return json_encode(array('error' => 1, 'msg' => 'Error al guardar el domicilio. Vuelva a intentarlo en unos minutos' ));
		}
		
		return json_encode(array('error'=> 0 ,  'msg' =>'¡Genial! Actualizaste los datos de tu domicilio.'));	
	}	
	
	public function traerDomicilio(Request $request){
	
		$domicilio = array();
		$datos = array();
		
		$objCom = new comunesController();
		$usuarioId = $objCom->getPadreId();
	
		if(!isset($usuarioId)){
			return json_encode(array('error' => 1, 'msg' => "Sesión finalizada" ));	
		}
	
		try	{
		
			$domicilio = Domicilios::where( 'USU_ID', $usuarioId )->where( 'TIPO_DOMICILIO', 1 )->where( 'ACTIVO', 1 )->orderBy( 'created_at', 'DESC' )->limit(1)->get(); 
		
		}catch(Exception $e){
			
			return json_encode(array('error' => 1, 'msg' => $e->getMessage() ));
		
		}
	
		if(isset($domicilio[0])){
			$datos = array(	'LOCALIDAD' => $domicilio[0]->LOCALIDAD,
							'PROVINCIA' => $domicilio[0]->PROVINCIA,
							'CALLE' => $domicilio[0]->CALLE,
							'ALTURA' => $domicilio[0]->ALTURA,
							'PISO' => $domicilio[0]->PISO,
							'DEPARTAMENTO' => $domicilio[0]->DEPARTAMENTO,
							'CP' => $domicilio[0]->CP,
							'COD_AREA_TELEFONO' => $domicilio[0]->COD_AREA_TELEFONO,
							'TELEFONO' => $domicilio[0]->TELEFONO,
							'COD_AREA_CELULAR' => $domicilio[0]->COD_AREA_CELULAR,
							'CELULAR' => $domicilio[0]->CELULAR,
							'EMAIL' => $domicilio[0]->EMAIL,
							'OBSERVACIONES' => $domicilio[0]->OBSERVACIONES,
							'RAZONSOCIAL' => $domicilio[0]->RAZONSOCIAL
			);
		}
		
		return json_encode(array('error' => 0, 'msg' => $datos ));
	}	
	
	
	public function bajaDomicilio(Request $request){
	
		$domicilio = array();
		$datos = array();
		
		$objCom = new comunesController();
		$usuarioId = $objCom->getPadreId();
			
		if(!isset($usuarioId)){
			return json_encode(array('error' => 1, 'msg' => "Sesión finalizada" ));	
		}
	
		try	{
		
		$domicilio = Domicilios::where( 'USU_ID', $usuarioId )->where( 'TIPO_DOMICILIO', 1 )->update(['ACTIVO' => 0]); 
		
		}catch(Exception $e){
			
			return json_encode(array('error' => 1, 'msg' => $e->getMessage() ));
			
		}
	
		$datos = array(	'PROVINCIA' => "",
						'CALLE' => "",
						'ALTURA' => "",
						'PISO' => "",
						'DEPARTAMENTO' => "",
						'CP' => "",
						'COD_AREA_TELEFONO' => "",
						'TELEFONO' => "",
						'COD_AREA_CELULAR' => "",
						'CELULAR' => "",
						'EMAIL' => "",
						'OBSERVACIONES' => "",
						'RAZONSOCIAL' => ""
					  );

		return json_encode(array('error' => 0, 'msg' => $datos ));
	}	
	
	public function domicilioRemitenteController_rules(array $data){
		
        $messages = [
				'provincia.required' => 'Por favor, seleccionar provincia',
				'razon.required' => 'Por favor, ingresar un nombre o razon social valido',
				'localidad.required' => 'Por favor, ingresar localidad',
				'calle.required' => 'Por favor, ingresar calle',
				// 'altura.required' => 'Por favor, ingresar altura',
				'cp.required' => 'Por favor, ingresar cp',
				'mail.required' => 'Por favor, ingresar mail',
				'celular.required' => 'Por favor, ingresar celular',
				// 'cod_area_celular.required' => 'Por favor, ingresar cod area celular',		  
        ];

        $validator = Validator::make( $data, [
              'provincia' => 'required',
			  'razon' => 'required|max:100',
              'localidad' => 'required|min:3|max:35',
			  'calle' => 'required|min:3|max:150',
			//   'altura' => 'required|min:1|max:6',
			  'cp' => 'required|min:2|max:6',
			  'mail' => 'required|min:3|max:100',
			  'celular' => 'required|min:8|max:14',
			//   'cod_area_celular' => 'required|min:1|max:4'
        ], $messages );
		
      return $validator;
    }	
}	