<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use App\EstadosPedidos;

class EstadosPedidosController extends Controller
{
    //tiempo permanencia en CACHE
    const MINUTOS_ACTIVO = 60;
	
    public function __construct()
    {		  
		 $this->middleware('auth');
    }
    

	public static function getEstadoPedidoId($estado){
        

        if( Cache::tags('estadopedido')->get($estado) !== null && Cache::tags('estadopedido')->get($estado) !== "" ){
            
            return  Cache::tags('estadopedido')->get($estado);
        
        }else{
            
			$estados = EstadosPedidos::orderBy('id', 'asc')->get();

            $minutes = self::MINUTOS_ACTIVO;
			
			$datoSinCache = '';
			foreach ($estados as $estadopedido){
				if($estadopedido['estado'] == $estado){
					$datoSinCache = $estadopedido['id'];
				}
				
				Cache::tags('estadopedido')->put( $estadopedido['estado'], $estadopedido['id'], $minutes);
			}
			
			return $datoSinCache;	
        }            
    }
}
