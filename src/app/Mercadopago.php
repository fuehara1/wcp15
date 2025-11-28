<?php
namespace App;

use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Auditable;
use OwenIt\Auditing\Contracts\Auditable as AuditableContract;


class Mercadopago extends Model implements AuditableContract
{
   use Auditable; 

   protected $table = 'mercadopago';
   
   public $timestamps = false;

   public $fillable = [
   	'preference_id',
    'external_reference',
    'back_url',
    'payment_id',
    'payment_status',
    'payment_status_detail',
    'merchant_order_id',
    'processing_mode',
    'merchant_account_id',
    'numero_oferta',
    'pedido_id',
    'status_mensaje',
    'created_at'
	];


}


?>