<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CuponesWCPController extends Controller
{
    private $user;
    private $pass;
    private $url;
    private $service_name;

    public function __construct() {
    }

    public function getRespuestaCupones()
    {
        $this->connect();
    }


    public function connect() 
    {
        $client = new \SoapClient("http://podev.correoargentino.com.ar:50000/XISOAPAdapter/MessageServlet");

        $params = [
            'Usuario' => 'PCLIENTE-POD',
            'Clave' => 'Acceso2022'
        ];

        $response = $client->__soapCall("SI_os_CuponesWCPService", array($params));

        dd($response);
    }
}
