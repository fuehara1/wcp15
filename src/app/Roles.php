<?php
namespace App;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Auditable;
use OwenIt\Auditing\Contracts\Auditable as AuditableContract;

class Roles extends Model implements AuditableContract
{
   use Auditable;	
   protected $table = 'roles';
   public $fillable = ['name','display_name','description'];
}
?>
