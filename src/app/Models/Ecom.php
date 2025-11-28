<?php 

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Ecom extends Model {

	static public function listarSucursales(string $nroFap, string $tipoSuc, string $CodProv){
    	
    	$filtros  = "@pCLI_FAP = '".$nroFap."'";
		$filtros .= ", @pTIPO_SUC  = '".$tipoSuc."'";
		$filtros .= ", @pCOD_PROVINCIA  = '".$CodProv."'";

		$qsql = "exec dbo.[WCP_SP_LISTAR_SUCURSALES] " . $filtros;

		return DB::connection('ecom')->select($qsql);
    }
}
