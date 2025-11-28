<?php

namespace App\Http\Controllers;
use App\comunes;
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

use App\Http\Controllers\UserController;

use Cookie;

class DashboardController extends Controller
{

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');


    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
		app('App\Http\Controllers\EnviosController')->llama_reenviar_grilla(Auth::user()->id);
		if( isset(Auth::user()->id) ){

			$user = User::find(Auth::user()->id);
			if($user->last_login == false){
				$user->last_login = \Session::getId();
				$user->save();
				\Cookie::queue('_uid', Auth::user()->id);
			}else{

				//Valida si el usuario esta logueado
				$userController = new \App\Http\Controllers\UserController();
				if($userController->loginCheck() == false){
					return redirect('/logout');
				}
			}
		}else{
			 return redirect('/logout');
		}



		$datosAdicionales = new datosAdicController(Auth::user()->id);
		if(!$datosAdicionales->tieneDatos()){
			 return redirect('/');
		}else 	{

					// $objCom = new comunesController();
					// $res_usr = $objCom->devolverPadreWS();
					// $CATEGORIAFISCAL = $res_usr->extradata->CATEGORIAFISCAL;

					// $usu_id = Auth::id();
					// $saldoControll = new SaldoController();
					// $envioControll = new EnviosController();

					// $resarch = $envioControll->getTotalEnviosArchivados($request,$usu_id);
					// $rescomp = $envioControll->getTotalEnviosComprobantes($request,$usu_id);

					// $totalArchivados = $resarch[0]->TOTAL;
					// $totalComprobantes = $rescomp[0]->TOTAL;

					// $resPending = $envioControll->getTotalEnviosPendientesGrafico();
					// $totalEnvios = $resPending[0]->TOTAL;

					// if ($totalArchivados === 0) $totalArchivados = "0";
					// if ($totalComprobantes === 0) $totalComprobantes = "0";

					// $sucursalesController = new SucursalesController;
					// $provincias = $sucursalesController->provincias();

					// $pCantMaxDashBoard = ParametroController::getParametro('CANTREGENVIOSDASHBOARD');
					// $chatbot = ParametroController::getParametro('CHATBOT_VISIBLE');
					// $dias_desde_a_mostrar_comprobantes = (int)ParametroController::getParametro('DIAS_DESDE_A_MOSTRAR_COMPROBANTES');

						// return view('dashboard',[
						// 		'CATEGORIAFISCAL' => $CATEGORIAFISCAL,
						// 		'montoSaldo' => $saldoControll->getSaldoValor($request),
						// 		'totalEnvios' => $totalEnvios,
						// 		'totalAlmacenados' => $totalArchivados,
						// 		'totalComprobantes' => $totalComprobantes,
						// 		'modals' => $envioControll->getModals("0",["size"=>"LARGE"]),
						// 		'provincias' => $provincias,
						// 		'pCantMaxDashBoard' => $pCantMaxDashBoard,
						// 		'chatbot' => $chatbot,
						// 		'dias_desde_a_mostrar_comprobantes' => $dias_desde_a_mostrar_comprobantes
						// 		]);
					return redirect('/message-home');

				}
    }
    public function recupero(){
        if(Auth::user()){
            app('App\Http\Controllers\EnviosController')->llama_reenviar_grilla(Auth::user()->id);
        }
    }

    public function mostrarEstadistica(Request $request)
    {


			return view('estadisticas');



    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
