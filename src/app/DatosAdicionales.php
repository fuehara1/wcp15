<?php
namespace App;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Auditable;
use OwenIt\Auditing\Contracts\Auditable as AuditableContract;


class DatosAdicionales extends Model implements AuditableContract
{
    
   use Auditable;       
   
   protected $table = 'DATOS_ADICIONALES';
   
   public $fillable = [
        'USU_ID',
        'APELLIDO',
        'NOMBRE',
        'TELEFONO',
        'CONDICION_IMPOSITIVA',
        'DOCUMENTO',
        'AGENTE',
        'OBS_AGENTE',
        'CALLE',
        'ALTURA',
        'PISO',
        'DEPARTAMENTO',
        'PROVINCIA',
        'LOCALIDAD',
        'CP',
        'EMAIL'
    ];


   static public function datosAdicionales(int $usu_id) {
      $id_padre = User::idPadre($usu_id);

      return DatosAdicionales::where( 'USU_ID', $id_padre )
         ->first();
   }
}
?>