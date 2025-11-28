<?php


namespace App\Http\Controllers;

use App\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

use Session;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Route;
use App\Http\Controllers\Redirect;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Input;

class BusquedaController extends Controller
{

    public static function buscar() {
		
		
		$criterio = Input::get('criterio');
		$palabras= Input::get('palabras');
		//$sucursal = Input::get('sucursal');

		
		$arrpalabras = explode(',' , $palabras);
		
		/************** cuando se ingresa alguna de las palabras claves almacenadas en el data-list del index.html
		 * ***********  y se  seleccionó sucursal entonces pasa la sucursal para que el form de envios se precargue con esta
		 * *********** en el método cargaEnvio del controlador de envio */
		if ($criterio && $palabras) {
			$arrcriterio =  explode(' ', $criterio);
			$arrresultado = array_intersect($arrcriterio,$arrpalabras) ;
			
			if ( count($arrresultado) > 0) {
				/****** el formato que se espera en $sucursal = "SALTA|SUCURSAL:CACHI" *********/
				//list($provincia,$sucursal) = explode('|',$sucursal);
				//$sucursal = substr(strstr($sucursal,':'),1);
				//Session::put('criterio_sucursal',trim($sucursal));
				//Session::put('criterio_provincia',trim($provincia));
				return redirect('/envio');
			} else {
				return redirect('/faqs');
			}
			 
		} else {
			return redirect('/');
		} 
		
    }
	
	
	public static function buscarNoLogueado() {
		
		
		$criterio = Input::get('criterio');
		$palabras= Input::get('palabras');
		//$sucursal = Input::get('sucursal');

		
		$arrpalabras = explode(',' , $palabras);
		
		/************** cuando se ingresa alguna de las palabras claves almacenadas en el data-list del index.html
		 * ***********  y se  seleccionó sucursal entonces pasa la sucursal para que el form de envios se precargue con esta
		 * *********** en el método cargaEnvio del controlador de envio */
		if ($criterio && $palabras) {
			$arrcriterio =  explode(' ', $criterio);
			$arrresultado = array_intersect($arrcriterio,$arrpalabras) ;
			
			if ( count($arrresultado) > 0) {
				/****** el formato que se espera en $sucursal = "SALTA|SUCURSAL:CACHI" *********/
			
				return redirect('/faqs');
				
			} else {
				return redirect('/faqs');
			}
			 
		} else {
			return redirect('/');
		} 
		
    }
}
?>
