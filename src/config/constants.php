<?php
/*
    app_regex: contiene una expresion regular, es para activar o desactivar 
    Google Tag Manager y Google Analytics. 
*/
    
return [
    'cron' => [
        'habilitado' => "NO",
        'user_mail' => "juancabardo5@yopmail.com",
        'user_pass' => 123456,
        'notification_mail' => "DesaMiCorreo@correoargentino.com.ar",
    ],
    'app_regex' => "/^https:\/\/www.correoargentino.com.ar/",
];
