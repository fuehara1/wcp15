<?php
namespace App;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Auditable;
use OwenIt\Auditing\Contracts\Auditable as AuditableContract;


class Cron extends Model implements AuditableContract
{
	
   use Auditable;

   protected $table = 'cron_status';
   
   public $fillable = [
    'pedido_id',
    'explanation',
    'again',
    'attempts',
    ];
}
