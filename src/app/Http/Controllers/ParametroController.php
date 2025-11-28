<?php

namespace App\Http\Controllers;

use App\Parametros;
use Illuminate\Support\Facades\Cache;

class ParametroController extends Controller
{
	//tiempo permanencia en CACHE
    const MINUTOS_ACTIVO = 60;
	
    public function __construct(){		  
		
    }
	public static function getParametro($id){
        
        if( Cache::tags('parametro')->get($id) !== null ){
			
            return  Cache::tags('parametro')->get($id);
        
        }else{
            
			$params = Parametros::orderBy('ID', 'asc')->get();

            $minutes = self::MINUTOS_ACTIVO;
			
			$data = array();
			foreach ($params as $parametro){
				Cache::tags('parametro')->put( $parametro['ID'], $parametro['VALOR'], $minutes);
				
				IF($parametro['ID'] == $id){
					$data['ID'] = $parametro['ID'];
					$data['VALOR'] = $parametro['VALOR'];
				}
			}
		
			return isset( $data['VALOR'] ) ? $data['VALOR'] : null;
			
		 //	Fix: en caso que memcahced este caido
         // return  Cache::tags('parametro')->get($id);

        }            
    }
	public static function setParametro($id,$valor){
        $minutes = self::MINUTOS_ACTIVO;
		Cache::tags('parametro')->put( $id, $valor, $minutes);
    }

	public static function encrypt_decrypt($action, $string) 
	{
		$output = false;
		$encrypt_method = "AES-256-CBC";
		$secret_key = 'xxxxxxxxxxxxxxxxxxxxxxxx';
		$secret_iv = 'xxxxxxxxxxxxxxxxxxxxxxxxx';
		// hash
		$key = hash('sha256', $secret_key);    
		// iv - encrypt method AES-256-CBC expects 16 bytes 
		$iv = substr(hash('sha256', $secret_iv), 0, 16);
		if ( $action == 'encrypt' ) {
			$output = openssl_encrypt($string, $encrypt_method, $key, 0, $iv);
			$output = base64_encode($output);
		} else if( $action == 'decrypt' ) {
			$output = openssl_decrypt(base64_decode($string), $encrypt_method, $key, 0, $iv);
		}
		return $output;
	}
}	