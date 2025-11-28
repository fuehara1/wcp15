<?php
namespace App;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Auditable;
use OwenIt\Auditing\Contracts\Auditable as AuditableContract;

class Popups extends Model implements AuditableContract
{
   use Auditable;	
   protected $table = 'POPUP';
   public $fillable = ['ID','Fec_Inicio','Fec_Fin','Titulo','Cuerpo','Habilitado','Mandatorio'];
}
?>