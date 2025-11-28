<?php

namespace App\Http\Controllers;

use App\EstadosEnvios;
use Illuminate\Support\Facades\Cache;
use Illuminate\Http\Request;

class EstadosEnviosController extends Controller
{
    
	//tiempo permanencia en CACHE
    const MINUTOS_ACTIVO = 60;
	
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }
    
	
	public static function getEstadoEnvioId($estado){
        
		
        if( Cache::tags('estadoenvio')->get($estado) !== null && Cache::tags('estadoenvio')->get($estado) !== "" ){
            
            return  Cache::tags('estadoenvio')->get($estado);
        
        }else{
            
			$estados = EstadosEnvios::orderBy('id', 'asc')->get();
			
            $minutes = self::MINUTOS_ACTIVO;
						
			$datoSinCache = '';
			foreach ($estados as $estadoenvio){		
				if($estadoenvio['estado'] == $estado){					
					$datoSinCache = $estadoenvio['id'];
				}
				
				Cache::tags('estadoenvio')->put( $estadoenvio['estado'], $estadoenvio['id'], $minutes);
			}
			
			return $datoSinCache;	

        }            
    }
	
}

