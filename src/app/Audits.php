<?php
namespace App;
use Illuminate\Database\Eloquent\Model;
class Audits extends Model 
{
   protected $table = 'Audits';
   public $fillable = ['id','user_id','event','auditable_id','auditable_type','old_values','new_values','url','ip_address','user_agent','created_at','updated_at'];
}
