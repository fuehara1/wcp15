<?php

namespace App\Http\Controllers;

use App\Mail\EmailEventosPro;
use Illuminate\Http\Request;

class EventosMiCorreoController extends Controller
{

    public function enviarMailEventos(Request $request){

        $email2 = env('MAIL_NO_REPLY');
        $emailEventos = config('mailsEventos.MI_CORREO.MAIL','eventosmicorreo@correoargentino.com.ar');//


        if (isset($request->formEventos))
            $request->merge(['Subject' => config("mailsEventos.$request->formEventos.SUBJECT")]);


        \Mail::to($emailEventos)->send(new EmailEventosPro($request,$email2));

        return view('formgenerico_respuesta');


    }




}