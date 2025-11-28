<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FranquiciasUser extends Model
{
    // Indica el nombre de la tabla
    protected $table = 'Franquicias_User';

    // Si la tabla no tiene timestamps, deshabilítalos
    public $timestamps = false;

    // Define los campos que pueden ser asignados masivamente
    protected $fillable = ['id_user', 'id_franquicia'];
}
