<?php

namespace App\Http\Controllers;
use App\comunes;
use App\CustomLogger;
use App\Http\Controllers\datosAdicController;
use Illuminate\Http\Request;
use Zizaco\Entrust\EntrustFacade as Entrust;
use App\Models\Permission;
use App\Models\Role;
use App\Http\Controllers\SaldoController;
use App\Http\Controllers\EnviosController;
use App\Parametros;
use OwenIt\Auditing\Facades\Auditor;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\SucursalesController;
use App\User;
use Session;
use App\EncuestaRegistro;
use Illuminate\Support\Facades\DB;

use App\Http\Controllers\UserController;

use Carbon\Carbon;

use Cookie;

class MessageHomeController extends Controller
{
    public function __construct() {
        $this->middleware('auth');
    }

    public function index(Request $request) {
		$this->checkUser();

		if(Auth::user()!== null ){
			$datosAdicionales = new datosAdicController(Auth::user()->id);
			if(!$datosAdicionales->tieneDatos()){
				return redirect('/');
				}
		}else{
			return redirect('/');

		}
		app('App\Http\Controllers\EnviosController')->llama_reenviar_grilla(Auth::user()->id);


		$objCom = new comunesController();
		$res_usr = $objCom->devolverPadreWS();
		$CATEGORIAFISCAL = $res_usr->extradata->CATEGORIAFISCAL;
		$NRO_CLIENTE = $res_usr->extradata->nroCliente;
		$RAZON_SOCIAL = $res_usr->extradata->razonSocial;
		$usu_id = Auth::id();
		$estadoPickup = $this->noDisponePickup($request, true);
		$saldoControll = new SaldoController();
		$envioControll = new EnviosController();
		$resarch = $envioControll->getTotalEnviosArchivados($request,$usu_id);
		$rescomp = $envioControll->getTotalEnviosComprobantes($request,$usu_id);
		$totalArchivados = $resarch[0]->TOTAL;
		$totalComprobantes = $rescomp[0]->TOTAL;
		$resPending = $envioControll->getTotalEnviosPendientesGrafico();
		$totalEnvios = $resPending[0]->TOTAL;
		if ($totalArchivados === 0) $totalArchivados = "0";
		if ($totalComprobantes === 0) $totalComprobantes = "0";
		$sucursalesController = new SucursalesController;
		$provincias = $sucursalesController->provincias();
		
		$pCantMaxDashBoard = ParametroController::getParametro('CANTREGENVIOSDASHBOARD');
		$chatbot = ParametroController::getParametro('CHATBOT_VISIBLE');
		$popup_dia_no_laboral_visible = ParametroController::getParametro('POPUP_DIA_NO_LABORABLE_VISIBLE');
		
		//$popup_encuesta_visible = ParametroController::getParametro('POPUP_ENCUESTA_VISIBLE');

		$fecha_imple = ParametroController::getParametro('POP_UP_USER_IMPLE');
		
				
		/*
		* ---- leer pop-pups activos de la tabla WEB_POPUP que esten habilitados con fecha vigente y que no este en la tabla
		* de encuestas
		*/

		$hoy = Carbon::today();

		if (!$request->session()->get('popups')){

		
			/*			$popups = DB::table('popup')					
									->whereDate('Fec_Inicio','<=',$hoy)
									->whereDate('Fec_Fin','>=', $hoy)
									->where('Habilitado','=',1)
									->whereNotIn('ID', function($q){
										$q->select('id_encuesta')->from('encuesta_registro')->where('user_id','=',Auth::user()->id);
									})
									->get();
			*/
					

			$filtros = "@pOperacion = 'E', @pUser = ".Auth::user()->id;
			$qsql = "exec dbo.[WEB_ABM_POPUPS] ".$filtros;

			
			$popups = DB::select($qsql);

			$session_popups = array(0);

			foreach ($popups as $popup){

				array_push($session_popups,$popup->ID);

				//dd($popup->ID);
			}	
			
			$request->session()->put('popups', $session_popups);
			session(["popupup"=>$popups]);

		}
		else {



			$pin = implode(",",$request->session()->get('popups'));
			
			$pin = substr($pin,2,strlen($pin));
			


			$filtros = "@pOperacion = 'E', @pUser = ".Auth::user()->id.", @pIdEncuesta = NULL,@pFecIni = NULL,@pFecFin = NULL,@pTitulo = NULL,@pCuerpo = NULL,@pHabilitado = NULL,@pMandatorio = NULL,@pIn = '".$pin."'";
			$qsql = "exec dbo.[WEB_ABM_POPUPS] ".$filtros;
	
			
			$popups = DB::select($qsql);
			//dd($qsql);
			/*
			$popups = DB::table('popup')					
			->whereDate('Fec_Inicio','<=',$hoy)
			->whereDate('Fec_Fin','>=', $hoy)
			->where('Habilitado','=',1)
			->whereIn('ID',$request->session()->get('popups'))
			->orderBy('ID','DESC')
			->get();
			*/
		
			session(["popupup"=>$popups]);
			
		}

		if( Session::get('remote_login_route') == 'pendientes') {
			Session::put('remote_login_route', 'otros');
			return redirect('serviciosPostalesListado');
		} elseif( Session::get('remote_login_route') == 'comprobantes') {
			Session::put('remote_login_route', 'otros');
			return redirect()->to('/listadocomprobantes');
		}
		
		return view( 'mcr/message_home', //'messagehome',
            [
			'estadoPickup' => $estadoPickup->msg,
			'CATEGORIAFISCAL' => $CATEGORIAFISCAL,	
			'NRO_CLIENTE' => $NRO_CLIENTE,
			'RAZON_SOCIAL' => $RAZON_SOCIAL,
			'montoSaldo' => $saldoControll->getSaldoValor($request), 
			'totalEnvios' => $totalEnvios,
			'totalAlmacenados' => $totalArchivados,
			'totalComprobantes' => $totalComprobantes,
			'modals' => $envioControll->getModals("0",["size"=>"LARGE"]),
			'provincias' => $provincias,
			'pCantMaxDashBoard' => $pCantMaxDashBoard,
			'chatbot' => $chatbot,
			'popup_dia_no_laboral_visible' => $popup_dia_no_laboral_visible,
			'popup_encuesta_visible99' => $this->verifica_encuesta(99), //$popup_encuesta_visible
			'popup_encuesta_visible100' => $this->verifica_encuesta(100), //$popup_encuesta_visible
			'fecha_imple' => $fecha_imple, 
			'popups' => $popups, 
			'request' => $request,
		]);
    }

    public function goToPaqar()
    {
    	$objCom = new comunesController();
		$res_usr = $objCom->devolverPadreWS();

		return response()->json([
                'url_paqar' => ParametroController::getParametro('URL_PAQAR'),
				'nombre_usuario_paqar' => $res_usr->User_PaqAr,
				'id_usuario_paqar' => $res_usr->id_paqar,
				'timestamp' => getdate()[0],
            ]);
    }
	
	private function checkUser() {		
		if( isset(Auth::user()->id) ) {
			$user = User::find(Auth::user()->id);

			if($user->last_login == false) {
				$user->last_login = \Session::getId();
				$user->save();
				\Cookie::queue('_uid', Auth::user()->id);
			} else {
				//Valida si el usuario esta logueado
				$userController = new \App\Http\Controllers\UserController();
					
				if($userController->loginCheck() == false){
					return redirect('/logout');
				}
			}
		} else {		
			 return redirect('/logout');
		}
	}
	
	private function noTieneDatosAdicionales() {
		$datosAdicionales = new datosAdicController(Auth::user()->id);	
		return !$datosAdicionales->tieneDatos();
	}

	public function acepta_encuesta(Request $request)
	{

	
		
			
			$session_popups = $request->session()->get('popups');

			$session_popups = array_diff($session_popups, array($request['_encuesta']));

			session()->forget('popups');

			session()->put('popups', $session_popups);

			

		if ($request['_entendido'] != 'false'){

			EncuestaRegistro::create([
				'id_encuesta' => $request['_encuesta'],
				'user_id' => Auth::user()->id,
				'numero_ejecutivo' => date('Y-m-d')
			]);
	
			echo '{"error":"0","msg":"Encuesta grabada"}';

		}
		else {
			echo '{"error":"0","msg":"Encuesta no grabada "}';
		}

		

		
	}

	public function verifica_encuesta($codigo ) 
	{
		return EncuestaRegistro::where('id_encuesta', $codigo)
		->where('user_id', Auth::user()->id)
		->get()
		->isNotEmpty();
	}
}
