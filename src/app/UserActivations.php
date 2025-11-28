<?php
namespace App;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Auditable;
use OwenIt\Auditing\Contracts\Auditable as AuditableContract;
/*
* @version 1.0.2
* @fechamod                     2018-05-29-1348
* @modifications
* GCar - 2018-05-29 - Se agregan campos fillables
*					  
*					  
*
*/
class UserActivations extends Model implements AuditableContract
{
	use Auditable; 	 	
	protected $table = 'user_activations';
	public $fillable = ['user_id','token','created_at','updated_at'];
}
