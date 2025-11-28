@extends('mcr.menu_completo')
@section('contenido_pagina')
@include('integraciones.header')

<div class="grupo1 col-md-8 mt-6" style="display:block; background-color:#ffffff;margin-bottom:30px;">
    <div class="container col-md-12 row justify-content-evenly">
        <div class="px-5 pt-4">
            <!-- <h4 class="" style="font-family: 'Gilroy-Semibold';" >
                Primeros Pasos
            </h4> -->
            
            <p class="textoIntegrate" style="text-align: justify;">
            Optimizá tu proceso de venta, integrate a Correo Argentino y comenzá a utilizar los servicios de paquetería PAQ.AR.
            Si trabajas con plataformas eCommerce o vendes online, a través de nuestro servicio de paquetería PAQ.AR podés generar tus envíos, pagarlos o imprimir tus rótulos integrándote a nuestra plataforma online MiCorreo.
            También podés integrar tus propios sistemas (ERP) y resolver todo desde tu plataforma utilizando nuestras API’s de PAQ.AR.
            </p>
        </div>
        <div class="col-sm-10 row justify-content-evenly">

            <div class="btn-correo" id="paqar-btn">
                PAQ.AR
            </div>

        </div>


        <div class="col-sm-10 row justify-content-evenly">

            <div class="carda-paqar col-md-5">
                <a class="primeroPasosCard" href="{{url('/')}}/mi-correo">
                    <center>
                        <div class="btn-correo btn-correo-min fst-italic fs-6" id="btn-card" style="max-width: 150px; text-align:center;">
                            MICORREO
                        </div>
                        <img src="{{ url('/img/pag/circuite.png') }}" width="90" />
                    </center>
                    <p class="textoIntegrate" style="">Utilizá PAQ.AR desde nuestra plataforma y resolvé tu logística de forma online. Además, podés integrar tus
                    plataformas de eCommerce.
                    </p>
                </a>
            </div>


            <div class="carda-paqar col-md-5 ">
                <a class="primeroPasosCard" href="{{url('/')}}/paq-ar">
                    <center>
                        <div class="btn-correo btn-correo-min fst-italic fs-6" id="btn-card" style="max-width: 150px;">
                            APIs
                        </div>
                        <img src="{{ url('/img/pag/circuite.png')}}" width="90" />
                    </center>
                    <p class="textoIntegrate" style="">Utiliza PAQ.AR desde tu ERP o tus propios sistemas,
                        integrándote desde nuestras APIs y
                        resolvé la logística de tu comercio.
                    </p>
                </a>
            </div>
            <div class="col-12 col-xs-12 col-md-12">
                <p  class="textoIntegrate" style="margin-top:30px;justify-content: center;text-align: justify;">
                    Una vez descargados los manuales debemos avanzar con el registro de la cuenta, y si se requiere,
                    solicitar las credenciales para utilizar la integración.
                    ¡Ingresá desde <a style="color:#0d6efd; text-decoration:underline;" href="{{url('/')}}/contact">aquí</a> tus datos e intégrate a Correo Argentino!
                </p>
                <br><br>
            </div>
        </div>
    </div>

</div>
<div class="grupo2 col-md-8 mt-6 d-none">
    @include('integraciones.mi-correo')
</div>
<div class="grupo3 col-md-8 mt-6 d-none">
    @include('integraciones.paq-ar')
</div>
<div class="grupo5 col-md-8 mt-12 d-none">
    @include('integraciones.contacto')
</div>
<div class="grupo4 col-md-8 mt-12 d-none">
    @include('integraciones.preguntas-frecuentes')
</div>


</div>
</div>
</div>
</div>



@if (Auth::check())

@include('mcr.footer2')

@else
@include('mcr.footer')
@endif

@endsection