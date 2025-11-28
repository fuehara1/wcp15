<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Zizaco\Entrust\EntrustFacade as Entrust;
use App\Models\Permission;
use App\Models\Role;
use App\DatosAdicionales;
use App\Audits;
use App\Popups;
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

/*
* @version 1.0.7

*/

class PopupsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
	public function getPopups($id=''){

		
		if ($id == ''){
			$id = " NULL ";
		}

	    $filtros = "@pOperacion = 'C', @pUser = NULL, @pIdEncuesta = ".$id;
		$qsql = "exec dbo.[WEB_ABM_POPUPS] ".$filtros;

	//	dd($qsql);
		$popups = DB::select($qsql);
		
		
		return $popups; 
	}


	public function getPopupsUser($id_user){

        $filtros = "@pOperacion = 'E', @pUser = ".$id_user;
		$qsql = "exec dbo.[WEB_ABM_POPUPS] ".$filtros;

		var_dump($qsql);
		$popups = DB::select($qsql);
		
		
		return $popups; 
	}



	public function insertPopup($pID,$pFec_Inicio,$pFec_Fin,$pTitulo,$pCuerpo,$pHabilitado,$pMandatorio){

		$mensaje = "ok";

		if ($pFec_Inicio <= $pFec_Fin) {

			$filtros = "@pOperacion = 'I', @pUser = NULL, @pIdEncuesta = ".$pID.", @pFecIni = '".$pFec_Inicio."',@pFecFin = '".$pFec_Fin."',@pTitulo = '".$pTitulo."',
						@pCuerpo = '".$pCuerpo."', @pHabilitado = ".$pHabilitado.", @pMandatorio = ".$pMandatorio ;
			$qsql = "exec dbo.[WEB_ABM_POPUPS] ".$filtros;
			
			
			$popups = DB::select($qsql);
		}

		else {
			$mensaje = "Error - Fecha Inicio no puede ser mayor a Fecha Fin";
		}

       
		return $mensaje; 
	}

	public function updatePopup($pID,$pFec_Inicio,$pFec_Fin,$pTitulo,$pCuerpo,$pHabilitado,$pMandatorio){

		$mensaje = "ok";

		if ($pFec_Inicio <= $pFec_Fin) {
			
			$filtros = "@pOperacion = 'U', @pUser = NULL, @pIdEncuesta = ".$pID.", @pFecIni = '".$pFec_Inicio."',@pFecFin = '".$pFec_Fin."',@pTitulo = '".$pTitulo."',
			@pCuerpo = '".$pCuerpo."', @pHabilitado = ".$pHabilitado.", @pMandatorio = ".$pMandatorio ;
			$qsql = "exec dbo.[WEB_ABM_POPUPS] ".$filtros;

			$popups = DB::select($qsql);

		}
		else {
			$mensaje = "Error - Fecha Inicio no puede ser mayor a Fecha Fin";
		}

       
		return $mensaje; 
	}







    public function delPopup($id){

        $filtros = "@pOperacion = 'D', @pUser = ".Auth::user()->id.", @pIdEncuesta = ".$id;
		$qsql = "exec dbo.[WEB_ABM_POPUPS] ".$filtros;
		
		$popups = DB::select($qsql);
		

		//return $popups; 
	}
    	
	
}
?>