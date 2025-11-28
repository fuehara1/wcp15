<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class EncuestaRegistro extends Model
{
		public $timestamps = false;
	    protected $table = 'encuesta_registro';
		public $fillable = [ 'id_encuesta', 'user_id', 'numero_ejecutivo'];
    
}
