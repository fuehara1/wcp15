<?php

namespace App;

use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Zizaco\Entrust\Traits\EntrustUserTrait;
use OwenIt\Auditing\Auditable;
use OwenIt\Auditing\Contracts\Auditable as AuditableContract;


class User extends Authenticatable implements AuditableContract
{
    use Notifiable;
    use EntrustUserTrait;
	use Auditable;
	
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'lastname', 'email', 'password', 'codigo_area_celular', 'celular'
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    static public function esPadre(int $usu_id) {
        return User::find( $usu_id )->user_id ? false : true;
    }

   static public function idPadre(int $usu_id) { //el usu_id puede ser de un padre o un hijo
        $id = User::find( $usu_id )->user_id;

        return $id ?: $usu_id;
    }
}
