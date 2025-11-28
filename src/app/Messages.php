<?php
namespace App;
use Illuminate\Database\Eloquent\Model;
class Messages extends Model
{
   protected $table = 'GEN_MSGCODES';
   public $fillable = ['CODE','MSG','COMMENT'];
}
?>