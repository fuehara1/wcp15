<?php
namespace App\Http\Controllers;

use App\comunes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Audits;
use Route;
use App\User;
use App\RoleUser;
//use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Session;
use Validator;
use Illuminate\Support\Facades\Input;


class NewsController extends Controller
{

	private static $cenviados; 
	private static $cerrores ; 
	private static $cmalformados ;
	private static $celiminados;
	
	
	
	
	public static function leerNovedades(){
		//if (Auth::user()){
			$result =  DB::table('novedades')->where('estado','=',1)->orderBy('fecha','desc')->limit(10)->get();
			if ($result){
				$m ='';
				foreach ($result as $reg){
					$m .= $reg->cuerpo . '<br><br>';
				}
				return $m;
			} else {
				return "no hay novedades.";
			}
		//}
	}
	
	public static function guardar(Request $r){
		if (Auth::user()){
			if (! $r->cuerpo) {
				return false;
			}
			$fechahoy=date('m-d-Y H:i:s');
			if ( $r->idnovedad  == 0) { 
				$result = DB::table('novedades')->insert(['cuerpo' => htmlentities($r->cuerpo) , 'fecha' => "$fechahoy" , 'id_usuario' =>  Auth::user()->id ] );
				if ($result) {
					$msg="Guardado con éxito.";
				}
			} elseif ($r->idnovedad >0 ) {
				$result =DB::table('novedades')->where('id','=',$r->idnovedad)->update(['cuerpo' => htmlentities($r->cuerpo) , 'fecha' => "$fechahoy" ] );
				if ($result){
					$msg="Editado con éxito.";
				}
			} else {
				return false;
			}
			return self::dibujaListaNovedades($msg);
		}
	}
	
	public static function dibujaListaNovedades($mensaje=''){
		if (Auth::user()){
			$result = DB::table('novedades as n')->select('n.*')->
						where('n.id_usuario','=',Auth::user()->id)->
						orderBy('n.fecha','DESC')->get();
			
			$objCom = new comunesController();
			
			//dump($result);
			
			return view('novedades',['novedades' => $result ,  'mensaje' => $mensaje,   'modals' => $objCom->getModals("0")]);
		} else {
			return redirect('/app');
		}
	}
	
	
	public static function eliminarnovedad(Request $r){
		if (Auth::user()){
			if ($r->idnovedad){
				$result=DB::table('novedades')->where('id_usuario','=',Auth::user()->id)->where('id','=', $r->idnovedad )->delete();
				if ($result){
					//dd($result);
					$msg="Eliminada la notificación con éxito.";
				} else {
					$msg="Ups!, ocurrió un error, intentalo nuevamente.";
				}
			} else {
				$msg="No se eliminó la notificación debido a que no se seleccionó una.";
			}
			return self::dibujaListaNovedades($msg);
		}
	}
	
	



}
 
?>
