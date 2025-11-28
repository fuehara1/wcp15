<?php
namespace App\Http\Controllers;
use App\comunes;
use App\Audits;
use Route;
use App\Mail\ErrorMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Redirect;

class AuditController extends Controller
{
    public function __construct(){       	
        $this->middleware('auth');
    }
	public function form(){
		
		$usu_id = Auth::id();
		
		//Valida si el usuario esta logueado
		$userController = new \App\Http\Controllers\UserController();	
		
		if ( (!isset($usu_id)) || ($userController->loginCheck() == false) ){
			return redirect('login'); 
		} else 	{
				
					$objCom = new comunesController();
					
					$usuarios = DB::table('users')->orderBy('lastname', 'asc')->get();
					return view('audit.form', [
						'usuarios' => $usuarios,
						'modals' => $this->getModals()
					]);
				}
	}
	public function get(Request $request){
		$salida = "";
		$usu_id = Auth::id();
		if (!isset($usu_id)){
			$salida = "<span class='commentMSG' >Error, ingrese nuevamente al sistema.<span>";
		} else 	{
					if  ( ( (!isset($request->fdesde)) || ($request->fdesde == "") ) && ( (!isset($request->fhasta)) || ($request->fhasta == "") ) && ( (!isset($request->usuario)) || ($request->usuario == "") ) && ( (!isset($request->textobusuqeda)) || ($request->textobusuqeda == "") ) ){
						$salida = "<span class='commentMSG' >Error, debe ingresar al menos un valor de filtros.<span>";
					} else 	{
								$registros_por_pagina = "100";
								$pag = (isset($request->pag))?$request->pag:"0";
								$sortc = (isset($request->sortc))?$request->sortc:"ID";
								$sortr = (isset($request->sortr))?$request->sortr:"0";
								
								$objCom = new comunesController();
								$filtro = "";
								
								if (isset($request->fdesde))  $filtro .= " @pFECHA_DESDE = '" . $objCom->treatStrDate($request->fdesde, "DD/MM/AAAA","AAAA-MM-DD") . "',";
								if (isset($request->fhasta))  $filtro .= " @pFECHA_HASTA = '" . $objCom->treatStrDate($request->fhasta, "DD/MM/AAAA","AAAA-MM-DD") . "',";
								if (isset($request->usuario)) $filtro .= " @pUSU_ID = " . $objCom->treatStr($request->usuario) . ",";
								if (isset($request->textobusuqeda)) $filtro .= " @pFILTRO = '" . $objCom->treatStr($request->textobusuqeda) . "',";
								$filtro = substr($filtro,0,(strlen($filtro)-1));
								$sqlfilter = " @pag = " . $pag . ", @sortc = '" . $sortc . "', @sortr = " . $sortr . ", @paginado = " . $registros_por_pagina . "," . $filtro;
								$qsql0 = "exec dbo.[WEB_AUDIT_LISTADO] @pTIPO = 'COUNT', " . $sqlfilter;
								$restotalpaginas = DB::select($qsql0);
								if (isset($restotalpaginas[0]->ERROR)){
									$salida = "<span class='commentMSG' >" . $restotalpaginas[0]->MSG . "<span>";
								} else {
										$totalpaginas = ((int) $restotalpaginas[0]->PAGINAS);
										$qsql = "exec dbo.[WEB_AUDIT_LISTADO] @pTIPO = 'QUERY', " . $sqlfilter;
										$eventos = DB::select($qsql);
										if (isset($eventos[0]->ERROR)){
											$salida = "<span class='commentMSG' >" . $eventos[0]->MSG;
										} else 	{
												$pagina_actual = (int) $pag;
												//$salida = $this->makeTableAudit($eventos,$totalpaginas,$pagina_actual,$sortc,$sortr) . "<br>" . $qsql;
												$salida = $this->makeTableAudit($eventos,$totalpaginas,$pagina_actual,$sortc,$sortr); 
												}
								}
							}
				}
		echo $salida;		
		
	}
	public function getModals($fade = ""){
		$objCom = new comunesController();
		return $objCom->getModals($fade);
	}
	public function makeTableAudit($eventos = "", $totalpaginas = "0", $pagina_actual = "0", $sortc = "ID", $sortr = "0") {
		return view('audit.tabla_eventos', [
				'eventos' => $eventos,
				'totalpaginas' => $totalpaginas,
				'pagina_actual' => $pagina_actual,
				'sortc' => $sortc,
				'sortr' => $sortr
			]); 
    }
	public function auditar($request = null,$user_id = "", $evento = "", $auditable_type = "", $new_values = "", $old_values = "", $ip_address = "", $url = "", $user_agent = "", $created_at = "", $updated_at = "",$auditable_id=0)
	{
		try {
			$fecha = date('Y-m-d H:i:s');
			$old_values = str_replace("'","",$old_values);
			$old_values = str_replace("\\","",$old_values);
			$old_values = str_replace("\n","",$old_values);
			$old_values = str_replace("\r","",$old_values);
			
			$new_values = str_replace("'","",$new_values);
			$new_values = str_replace("\\","",$new_values);
			$new_values = str_replace("\n","",$new_values);
			$new_values = str_replace("\r","",$new_values);
			
			if ($old_values == "")
			$old_values = "N/A";
			
			if ($created_at == "")
			$created_at = $fecha;
		
			if ($updated_at == "")
			$updated_at = $fecha;
		
			if ($url == "")
			$url= Route::getFacadeRoot()->current()->uri();
		
			if ($ip_address == ""){
				if ((isset($request)) && ($request != ""))
				$ip_address = $request->ip();
				else
				$ip_address = "N/A";
			}
		
			if ($user_agent == ""){
				if ((isset($request)) && ($request != ""))
				$user_agent = $request->server('HTTP_USER_AGENT');
				else
				$user_agent = "N/A";
			}
		
			
			$insert[] = [
				'user_id' => $user_id,
				'event' => $evento,
				'auditable_type' => $auditable_type,
				'auditable_id' => $auditable_id,
				'old_values' => $old_values,
				'new_values' => $new_values,
				'url' => $url,
				'ip_address' => $ip_address,
				'user_agent' => $user_agent,
				'created_at' => $created_at,
				'updated_at' => $updated_at
			];
														
			Audits::insert($insert);
			return "OK";
		} catch(Exception $e) {
			return 'ERROR AL INSERTAR EN AUDITORIA: ' . $e->getMessage();
		}
	}
}

