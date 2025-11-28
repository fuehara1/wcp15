<?php


namespace App\Http\Controllers;

use Mail;
use App\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class pruebaController extends Controller
{
    /**
     * Send an e-mail reminder to the user.
     *
     * @param  Request  $request
     * @param  int  $id
     * @return Response
     */
    public static function email(Request $request)
    {
        //$user = User::findOrFail($id);
		$user = new \StdClass;
		$user->name='juancito perez';
		
		
        $estado = Mail::send('emails.activateuser_byemail', ['user' => $user, 'link' => 'http://wcpd.correo.aqui/ya', 'email' => 'jedgcrc@gmail.com', 'token' => 'skskjf43KAAKsddfWzZ', 'name'=>'jose pin ocho'], function ($m) use ($user) {
            $m->from('no_reply@correoargentino.com.ar', 'CWP');

            $m->to('jedgcrc@gmail.com')->subject('prueba de verificación' . time());
        });
        
        dd( $estado, date('d/m/y h:i:s'));
    }
}
?>
