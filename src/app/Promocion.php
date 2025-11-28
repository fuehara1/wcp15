<?php
namespace App;

use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Auditable;
use OwenIt\Auditing\Contracts\Auditable as AuditableContract;


class Promocion extends Model implements AuditableContract
{
   use Auditable; 

   protected $table = 'PROMOCIONES';
   
   public $fillable = [
      "titulo",
      "archivo",
      "desde",
      "hasta",
      "habilitado",
   ];
}


?>