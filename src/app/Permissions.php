<?php
namespace App;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Auditable;
use OwenIt\Auditing\Contracts\Auditable as AuditableContract;

class Permissions extends Model implements AuditableContract
{
   use Auditable;	
   protected $table = 'permissions';
   public $fillable = ['name','display_name','description'];
}
?>
