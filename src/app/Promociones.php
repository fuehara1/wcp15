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


}


?>
