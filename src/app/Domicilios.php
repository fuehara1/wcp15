<?php
namespace App;

use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Auditable;
use OwenIt\Auditing\Contracts\Auditable as AuditableContract;


class Domicilios extends Model implements AuditableContract
{
   use Auditable; 

   protected $table = 'DOMICILIOS';
   
   public $fillable = [
      "USU_ID",
      "TIPO_DOMICILIO",
      "PROVINCIA",
      "LOCALIDAD",
      "CALLE" ,
      "ALTURA",
      "PISO",
      "DEPARTAMENTO",
      "CP",
      "COD_AREA_TELEFONO",
      "TELEFONO",
      "COD_AREA_CELULAR",
      "CELULAR",
      "EMAIL",
      "OBSERVACIONES",
      "RANGO_HORARIO",
      "DIA_SEMANA",
      "created_at",
      "updated_at"
   ];

   /**
     * Devuelve el domicilio del usuario o de su padre 
     * de acuerdo al tipo solicitado.
     * Si no lo tiene devuelve null
     *
     * @param  string  $usu_id id del usuario (puede ser padre o hijo)
     * @param  string  $tipo puede tomar los valores: 
     *         'remitente': domicilio TIPO 1 | 'pickup': domicilio TIPO 2 
     * @return Domicilio | null
     */
   static public function domicilio(int $usu_id, string $tipo) {
      $id_padre = User::idPadre($usu_id);

      $tipo_domicilio = Domicilios::tipoDomicilio($tipo);
      
      return Domicilios::where( 'USU_ID', $id_padre )
         ->where( 'TIPO_DOMICILIO', $tipo_domicilio )
         ->where( 'ACTIVO', 1 )
         ->first();
   }

   /**
     * Devuelve el tipo de domicilio del usuario o de su padre 
     *
     * @param  string  $tipo puede tomar los valores: 
     *         'remitente' | 'pickup' 
     * @return int
     */
   static public function tipoDomicilio(string $tipo){
      
      switch ($tipo) {
         case 'remitente':
            return 1;
         
         case 'pickup':
            return 2;
      }
   }
}


?>
