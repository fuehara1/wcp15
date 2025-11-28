@extends('mcr.menu_completo')

@section('contenido_pagina')
<!--  register  -->
@include('mcr.register')

<!-- <script type="text/javascript" src="{{ asset('js/jquery.mask.js') }}"></script> -->
<script src="{{ asset('js/register.js') }}"></script>
<!-- <script type="text/javascript" src="{{ url('/backend/js/frontend.js') }}"></script> -->
<link rel="stylesheet" href="{{ asset('css/register.css') }}">
<style>
    #form-te-ayudamos {
        padding: 2em;
        /*! width: 1000px; */
    }

    .cuerpo {
        background: #ffcf17;
        padding: 12px;
    }

    :is(#texto1, #texto2) p {
        font-size: 0.9rem;
    }

    #texto1 p {
        color: #152663;
    }

    #texto2 p {
        color: #FFFF;
    }

    #texto3 {
        background: #ffdb6d;
    }

    @media (min-width: 991px) {
        .cuerpo {
            background: #ffcf17;
            padding: 12px;
            height: 310px;
            width: 1000px;
        }

        .cuerpo div {
            margin: 5px 0px 5px 0px;
        }

        #texto3 p {
            padding: 35px 0px 0px 0px;
            position: relative;
            top: 35px;
        }

        #texto3 {
            position: relative;
            left: 12px;
            bottom: 54px;
            height: 310px;
            border-top-left-radius: 40%;
            border-bottom-left-radius: 40%;
            font-size: 0.9rem;
        }

        .circleOne {
            width: 180px;
            height: 190px;
            background: #ffdb6d;
            border-radius: 70%;
            position: absolute;
            top: -5px;
            right: 5px;
            word-wrap: break-word;
        }

        .circleTwo {
            width: 180px;
            height: 190px;
            background: #ffdb6d;
            border-radius: 70%;
            position: absolute;
            bottom: -5px;
            right: 5px;
            word-wrap: break-word;
        }
    }

    @media (max-width: 1030px) {
        #form-te-ayudamos {
            flex-wrap: wrap;
        }
    }

    .primeraFila {
        background-image: url("asset('/mcr/img/Group 48.png')");
    }
    .subTituloPuntoP{
        font-family: "Gilroy-Bold";
        font-size: 34px;
        color: #152663;
    }
    .imgAlto{
        height: 8rem;
    }
    .textIcono{
        margin-top: 1rem;
        font-family: "Gilroy-Regular";
        font-size: 16px;
        color: #49454F;
    }
    .bg-correo-very-light-grey{
        background-color: #F4EFEF;
    }
    .fondoBlanco{
        background-color: #FFFFFF;
    }
    .listaPaqar{
         font-family: "Gilroy-Regular";
        font-size: 18px;
        color: #49454F;
    }
    .logo-que-necesitas{
        width: 70%;
    }
    .cartaForm{
        background-color: #FFFFFF;
        border-radius:20px ;
    }
    .titulo-formulario{
        font-family: "Gilroy-Bold";
        font-size: 34px;
        color: #152663;
    }
    .tituloPaqAr{
        font-family: "Gilroy-Bold";
        font-size: 34px;
        color: #ffffff;    }
        .subTituloPaqAr{
        font-family: "Gilroy-Regular";
        font-size: 18px;
        color: #ffffff;    }
        .resaltado {
        background-color: #152663;
        padding: 2px;
        border-radius: 6px;
        padding: 10px 15px;
    }
    .imgFondo{
        height: 400px;
    /* width: inherit; */
    /* overflow: hidden; */
    object-fit: cover;
    padding: 0;
     }
    .centrarDivPaq{
        text-align: center;
    }
    .hr-azul{
        /* width: 424px; */
    }
    #form-paqar input{
        font-size: 14px;
    }
    #form-paqar label{
        /* font-size: 14px; */
    }
    .elemento-con-clip-path {
    clip-path: polygon(3% 0%, 100% 0%, 97% 100%, 0% 100%);
    
    display: flex;
    justify-content: center;
    align-items: center;
    
}
.elemento-con-clip-path div{
    font-family: "Gilroy-Bold";
        font-size: 16px;
        color: #152663;
}
.elementos-separados{
    justify-content: space-around;
    height: 38px;
    max-width: 447px;
    background: #FFFFFF;
    margin: auto;

}
.que-necesitas{
    height: 44px;
    max-width: 315px;
    background: #FFCE00;
    font-family: "Gilroy-Bold";
        font-size: 34px;
        color: #152663;

}
.que-necesitas-centrado{
    margin: auto;
}
.subTituloPuntoCorreo{
    font-size: 18px;
}
.fondo-gris{
    background-color: #fafafa;
}
.accordion-button:not(.collapsed) {
    /* color: var(--bs-accordion-active-color);
    background-color: var(--bs-accordion-active-bg); */
    box-shadow: none;
}
#contenedorSidebarPagina{
    background-color: #F2F2F2;

}
.accordion-body{
    padding-top: 0px;
}
.accordion-button, .accordion-body{
   padding-left: 0px;
   padding-right: 0px;
}

.subTituloPuntoCorreo{
    font-family: 'Gilroy-SemiBold';
}
</style>
{{-- @include('templates.google_GTM_body') --}}
{{-- @include('svgs')--}}
<link rel="stylesheet" href="{{ asset('mcr/css/estilos-inputs.css') }}">

<div class="conteiner">
    <div class="row "  style="margin: 0;">
        <!-- <div class="col primeraFila" style="background-image: url('{{ asset('/mcr/img/Group 48.png') }}');">                 
            </div> -->
        <img class="imgFondo" src="{{ asset('/mcr/img/Group 48.png') }}" class="d-block" alt="...">
        <div class="card-img-overlay centrarDiv pt-5 pt-lg-3 mt-5" style="max-height:400px;">
            <div class="container ">
                <div class="row justify-content-center  pt-lg-0 mt-lg-0">
                    <div class="d-none d-lg-flex   col-lg-7 .col-xxl-7 container-logopaqar mt-2 mt-lg-0">
                        <div class="centrarDiv d-flex flex-column">
                        <p class="tituloPaqAr">¿Qué son los Puntos Correo?</p>
                            <div class="centrarDivPaq">

                            <p class="subTituloPaqAr ">Son agentes oficiales/representantes de Correo Argentino que funcionan en comercios de diferentes rubros y organismos 
                                públicos como Municipalidades, etc.</p>
                                <!-- <img class="mb-3 align-self-start" src="{{ asset('/mcr/img/logo_paqar.png') }}" alt=""> -->
                                <!-- <img class="align-self-start" style="width: 447px; height:38px" src="{{ asset('/mcr/img/Rectangle 90.png') }}" alt=""> -->
                                <div class="elemento-con-clip-path elementos-separados">
                                    <div>+ Ingresos</div>
                                    <div>+ Clientes</div>
                                    <div>+ Visibilidad</div>
                                </div>
                            </div>
                            <div class="mt-5">

                                <button type="button" class="btn btn-correo-primary" onclick="scrollToTargetAdjusted('cartaForm')" style="width: 150px;height:44px"> Sumate </button>
                            </div>
                        </div>
                    </div>
                     
                      <!-- <img src="{{ asset('/mcr/img/Rectangle 90.png')  }}" class='mt-3'   alt=""> -->
                </div>
            </div>
        </div>

    </div>


    <div class=' text-center fondo-gris'>
        <div class=' pt-2 pt-md-5'>
            <div class="row g-0 align-items-center seccion-linea">
                <div class="col-3 col-lg-4">
                    <hr class="hr-azul ">
                </div>
                <div class="col-6 col-lg-4">
                    <h2 class="subTituloPuntoP">¿Qué ofrecemos?</h2>
                </div>
                <div class="col-3 col-lg-4">
                    <hr class="hr-azul">
                </div>
            </div>
        </div>
    </div>

</div>
 
<div class='py-5 pt-4   fondo-gris'>
    <div class="container">

        <div class='row  justify-content-center pb-3 pb-lg-5 '>
        
            <div class='col   p-0 p-md-2 text-center'>
                <div class="imgAlto">
                    <img src="{{ asset('/mcr/img/image.png')  }}" height="122px" width="141px"  alt="">
                </div>
    
                <h4 class='textIcono'><strong style="font-family:Gilroy-Semibold;">Tráfico</strong> 
                <br>Mayor afluencia de personas entrarán a tu negocio.
            
                </h4>
            </div>
    
            <div class='col   p-0 p-md-2  text-center'>
                <div class="imgAlto">
                <img src="{{ asset('/mcr/img/incentivo economico.png')  }}" class='"w-100 h-100 ' height="125px" width="165px" alt="">
                </div>
                <h4 class='textIcono' ><strong style="font-family:Gilroy-Semibold;">Incentivo económico</strong> 
                <br> ganancia sin costo adicional.</h4>            </div>
    
            <div class='col   p-0 p-md-2  text-center'>
                <div class="imgAlto">
                <img src="{{ asset('/mcr/img/visibilidad.png')  }}" class='mt-3 mt-lg-2' height="109px" width="155px"  alt="">
                </div>
                <h4 class='textIcono'><strong style="font-family:Gilroy-Semibold;">Visibilidad</strong> 
                <br> tu comercio será visible al figurar en las plataformas de comercio electrónico.
                </h4>
            </div>
    
            <div class='col   p-0 p-md-2  text-center'>
                <div class="imgAlto">
                <img src="{{ asset('/mcr/img/punto correo.png')  }}" class='mt-2' height="108px" width="146px"  alt="">
                </div>
                <h4 class='textIcono'><strong style="font-family:Gilroy-Semibold;">Punto Correo</strong> 
                <br>Según la zona geográfica, ser parte de punto correo te puede posicionar como representante exclusivo de Correo Argentino.
                </h4>
            </div>

    
        </div>
    </div>
</div>
<div class='container pb-5 mb-5  bg-correo-2 text-center' style="background-color: #f2f2f2;">
    <div class='container p-0'>

        <div class='row justify-content-center pt-5 servicios-home-contenedor '>
            <!-- imagen logo -->
            <div class='col-12 d-md-block d-lg-none align-items-center align-items-lg-baseline p-0 text-center pe-lg-6 servicios-home-text '>
                <!-- <a href="#">
                    <img class="img-fluid servicios-home-logo logo-que-necesitas mb-5" src="{{ asset('/mcr/img/Rectangle 102.png') }}" alt="logo mobile">
                </a> -->
                <div class="elemento-con-clip-path que-necesitas que-necesitas-centrado mb-5">
                                     ¿Qué necesitás?
                                </div>
            </div>
            <!-- fin imagen logo -->
            <!-- imagen mobile-->
            <div class='col-10 d-md-block d-lg-none centrarDiv p-0'>
                <img src="{{ asset('/mcr/img/Group 49.png') }}" class='img-fluid' alt="">
            </div>
            <!--fin imagen mobile-->
            <!-- texto con boton  -->
            <div class='col-12 col-lg-6 text-md-center text-lg-start align-items-center align-items-lg-baseline p-0 pe-lg-6 servicios-home-text'>
                <!-- <a href="#" class="d-none d-lg-block"> -->
                    <div class="d-none d-lg-block">
                    <div class="elemento-con-clip-path que-necesitas mb-4">
                                     ¿Qué necesitás?
                                </div>
                        <!-- <img class="img-fluid servicios-home-logo logo-que-necesitas" src="{{ asset('/mcr/img/Rectangle 102.png') }}" alt=""> -->
                    </div>
                <!-- </a> -->
                <!-- <a href="#" i><button class='text-decoration-none mb-5 fs-4' style="color: #FFFFFF; width: 135px; background: #152663 0% 0% no-repeat padding-box; border-radius: 15px; opacity: 1; font-style: italic; border: unset;">PAQ.AR</button></a> -->

                <div>

                    <ul class="listaPaqar">
                        <li class="mb-2">
                        Computadora con Mozilla Firefox 5.0 o superior.                        
                        </li>
                        <li class="mb-2">
                        Impresora - no excluyente.
                        </li>
                        <li class="mb-2">
                        Conexión a Internet vía cable/WiFi (no módem telefónico).
                        </li>
                        <li class="mb-2">
                        Seguro de Responsabilidad Civil.
                        </li>
                        <li class="mb-2">
                        Balanza electrónica de 50 Kg, Mínimo 10 grs.
                        </li>
                        <li>
                        Espacio de guarda: mínimo 2 m² de piso y libre hasta el techo.
                        </li>
                    </ul>
                </div>
            </div>
            <!-- fin texto con boton -->
            <!-- imagen desktop -->
            <div class='col-12 col-lg-6 d-none d-lg-block centrarDiv p-0'>
                <img src="{{ asset('/mcr/img/Group 49.png') }}" class='img-fluid' alt="">
            </div>
            <!-- fin imagen desktop -->
        </div>
    </div>

    <div class="card-body text-center p-2 p-md-5 cartaForm" id="cartaForm">
                    <div class="row">
                        <div class=" px-md-5">
                            <div class="titulo-formulario">
                            Registro de Punto Correo
                            </div>
                            <div class=" px-md-5 pt-5">
                                <div class="row">
                                    <form id="form-paqar" role="form" method="POST" onsubmit="return false;">
                                        {{ csrf_field() }}
                                        <div class="row">
                                            <div class="col-md-6 col-12 mb-2">
                                                <div class="form-group form-floating">
                                                    <input id="name" type="text" class="form-control" name="name"
                                                        placeholder="Razón Social / Nombre y Apellido" value="{{ old('name') }}" maxlength="30"
                                                        data-checkfield="true" data-validation="onlyLetters">
                                                    <label for="name">Razón Social / Nombre y Apellido</label>
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-12 mb-2">
                                                <div class="form-group form-floating">
                                                    <input id="cuit" type="text" class="form-control" name="cuit"
                                                        placeholder="CUIT" value="{{ old('cuit') }}" maxlength="30"
                                                        data-checkfield="true" data-validation="onlyNumbers">
                                                    <label for="cuit">CUIT</label>
                                                </div>
                                            </div>
                                        </div>


                                        <div class="row">
                                            <div class="col-md-6 col-12 mb-2">
                                                 <div class="form-group form-floating">
                                                    <select class="form-select" name="provincia" id="provincia"
                                                            data-checkfield="true">
                                                        <option value="" selected="selected">Seleccione</option>
                                                        @foreach ($provincias as $provincia)
                                                            <option value="{{ $provincia['codigo'] }}"  >{{ $provincia['nombre'] }}</option>
                                                        @endforeach
                                                    </select>
                                                    <label for="provincia">Provincia</label>
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-12 mb-2">
                                                <div class="form-group form-floating">
                                                    <input id="email" type="text" class="form-control" name="email"
                                                        placeholder="Correo electr&oacute;nico" value="{{ old('email') }}" maxlength="190"
                                                        data-checkfield="true">
                                                    <label for="email">Correo electr&oacute;nico</label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6 col-12 mb-2">
                                                 <div class="form-group form-floating">
                                                    <input id="localidad" type="text" class="form-control" name="localidad"
                                                        placeholder="Localidad" maxlength="40"
                                                        data-checkfield="true">
                                                    <label for="localidad">Localidad</label>
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-12 mb-2">
                                                <div class="form-group form-floating">
                                                    <input id="celular" type="text" class="form-control" name="celular"
                                                        placeholder="Teléfono" maxlength="10" pattern="[0-9]{1,10}$"
                                                        data-original-title="Sólo el número de teléfono de la empresa o persona"
                                                        data-checkfield="true" data-validation="onlyNumbers">
                                                    <label for="celular">Celular</label>
                                                </div>
                                            </div>
                                        </div>
                                       
                                        <div class="row">
                                            <div class="col-md-6 col-12 mb-2">
                                                  <div class="form-group form-floating">
                                                    <input id="calle" type="text" class="form-control" name="calle"
                                                        placeholder="Calle" maxlength="40"
                                                        data-checkfield="true">
                                                    <label for="calle">Dirección</label>
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-12 mb-2">
                                                 
                                            </div>
                                        </div>
                                        <!-- <div class="row mb-2">
                                            <div class="col-12">
                                                <div class="form-group form-floating">
                                                    <input id="calle" type="text" class="form-control" name="calle"
                                                        placeholder="Calle" maxlength="40"
                                                        data-checkfield="true">
                                                    <label for="calle">Calle</label>
                                                </div>
                                            </div>
                                        </div> -->

                                        <div class="row mb-2 text-start">
                                            <label ayuda="Tildá 'NO SOY ROBOT' para comprobar que sos humano..."  class="control-label">¿sos humano?</label>
                                            <div class="col-md-6 ">
                                                {!! ReCaptcha::htmlFormSnippet() !!}
                                            </div>
                                        </div>
                                        <div class="row mb-2 text-start">
                                            <div class="col-12">
                                                <div id="form-paqar-errors" class="d-none">
                                                    <small class="text-danger fw-semibold">* Campo obligatorio</small>
                                                </div>
                                            </div>
                                        </div>
                                        <div id="form-paqar-errors-back" class="alert alert-danger d-none">
                                            <p style="white-space: pre-line;"></p>
                                            @if (session('status'))
                                                <div class="alert alert-success">
                                                    {{ session('status') }}
                                                </div>
                                            @endif
                                            @if (session('warning'))
                                                <div class="alert alert-warning">
                                                    {{ session('warning') }}
                                                </div>
                                            @endif
                                            @if ( isset($mensajeerror) )
                                                <div class="alert alert-warning">
                                                    {{ $mensajeerror }}
                                                </div>
                                            @endif
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-12 row justify-content-center pt-4">
                                                <div class="col-12 col-md-6 text-center ">
                                                    <button style="width: 150px; height:44px" id="btn-register-paqar" type="button" class="btn btn-correo-primary">
                                                        Enviar
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
</div>
<div class="conteiner fondo-gris">
<div class=' text-center fondo-gris pb-5'>
        <div class=' pt-2 pt-md-5'>
            <div class="row g-0 align-items-center seccion-linea">
                <div class="col-3 col-lg-4">
                    <hr class="hr-azul ">
                </div>
                <div class="col-6 col-lg-4">
                    <h2 class="subTituloPuntoP">Preguntas frecuentes</h2>
                </div>
                <div class="col-3 col-lg-4">
                    <hr class="hr-azul">
                </div>
            </div>
        </div>
    </div>
    <div class='container py-5 bg-correo-2 text-center fondo-gris'>
            <div class="card-body mb-5 text-center p-2 p-md-5 cartaForm" id="cartaForm">
            <div class="accordion accordion-flush" id="accordionFlushExample">
                            <div class="accordion-item">
                                    <button class="accordion-button collapsed bg-correo-very-ligth-grey" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseZero" aria-expanded="false" aria-controls="flush-collapseZero">
                                        <a id ="colapsoZero"style="cursor:pointer;">
                                         <h4  class="subTituloPuntoCorreo">¿Qué es un Punto Correo?</h4>
                                        </a>
                                        </button>
                                 
                                    <div id="flush-collapseZero" class="accordion-collapse collapse bg-correo-very-ligth-grey" data-bs-parent="#accordionFlushExample">
                                        <div class="accordion-body">
                                        <p  class="textoIntegrate" style="text-align: justify;">
                                        Son agentes oficiales/representantes de Correo Argentino que funcionan en comercios de diferentes rubros y organismos públicos como Municipalidades, etc.                                                     
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item">
                                
                                <button class="accordion-button collapsed bg-correo-very-ligth-grey" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseOne" aria-expanded="false" aria-controls="flush-collapseOne">
                                        <a id ="colapsoOne"style="cursor:pointer; color:black;">
                                        <h4  class="subTituloPuntoCorreo">¿Qué tipos de servicios voy a ofrecer como franquicia?</h4>
                                        </a>
                                        </button>

                                        <div id="flush-collapseOne" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                                        <div class="accordion-body bg-correo-very-ligth-grey">
                                        <p style="font-family: Gilroy-Regular;text-align: justify;" class="textoIntegrate">Los servicios a ofrecer son postales (cartas y encomiendas) y paquetería de comercio electrónico.
                                        </p>
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item">
                                <button class="accordion-button collapsed bg-correo-very-ligth-grey " type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseTwo   " aria-expanded="false" aria-controls="flush-collapseTwo'">
                                        <a id ="colapsoTwo"style="cursor:pointer; color:black;">
                                    <h4  class="subTituloPuntoCorreo">¿Cuál es el peso máximo de los envíos?
                                    </h4></a>
                                        </button>
                                        <div id="flush-collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                                        <div class="accordion-body bg-correo-very-ligth-grey">
                                        <p style="font-family: Gilroy-Regular;text-align: justify;" class="textoIntegrate">
                                        Hasta 50 kg.
                                        </p>
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item">
                                <button class="accordion-button collapsed bg-correo-very-ligth-grey " type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseThree   " aria-expanded="false" aria-controls="flush-collapseThree'">
                                        <a id ="colapsoThree"style="cursor:pointer; color:black;">
                                    <h4  class="subTituloPuntoCorreo">¿Cuáles son los requisitos para ser Punto Correo?</h4></a>
                                        </button>
                                        <div id="flush-collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                                        <div class="accordion-body bg-correo-very-ligth-grey">
                                        <p style="font-family: Gilroy-Regular;text-align: justify;" class="textoIntegrate">
                                        Necesitás una computadora o tablet con acceso a internet, balanza de 50 kg, espacio de guarda de 2 m2, estar abierto de lunes a viernes (8 hs diarias) y seguro de responsabilidad civil.
                                        </p>
                                        </div>
                                    </div>
                                </div>

                                         
                                <div class="accordion-item">
                                <button class="accordion-button collapsed bg-correo-very-ligth-grey " type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseFour" aria-expanded="false" aria-controls="flush-collapseFour'">
                                        <a id ="colapsoFour"style="cursor:pointer; color:black;">
                                    <h4  class="subTituloPuntoCorreo">¿Cual es la inversión que tengo que hacer?</h4></a>
                                        </button>
                                        <div id="flush-collapseFour" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                                        <div class="accordion-body bg-correo-very-ligth-grey">
                                        <p style="font-family: Gilroy-Regular;text-align: justify;" class="textoIntegrate">
                                        No necesitas realizar inversión para ser un Punto Correo.
                                        </p>
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item">
                                <button class="accordion-button collapsed bg-correo-very-ligth-grey " type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseFive   " aria-expanded="false" aria-controls="flush-collapseFive'">
                                        <a id ="colapsoFive"style="cursor:pointer; color:black;">
                                    <h4  class="subTituloPuntoCorreo">¿Qué métodos de pago tengo que tener?</h4></a>
                                        </button>
                                        <div id="flush-collapseFive" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                                        <div class="accordion-body bg-correo-very-ligth-grey">
                                        <p style="font-family: Gilroy-Regular;text-align: justify;" class="textoIntegrate">
                                        Para facturarle al Correo solo necesitas un CBU de una cuenta bancaria. Para la compra de sellos podés utilizar Mercado Pago, Tarjeta de crédito o saldo.
                                        </p>
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item">
                                <button class="accordion-button collapsed bg-correo-very-ligth-grey " type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseSix" aria-expanded="false" aria-controls="flush-collapseSix'">
                                        <a id ="colapsoSix"style="cursor:pointer; color:black;">
                                    <h4  class="subTituloPuntoCorreo">¿Qué elementos me otorga Correo Argentino?</h4></a>
                                        </button>
                                        <div id="flush-collapseSix" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                                        <div class="accordion-body bg-correo-very-ligth-grey">
                                        <p style="font-family: Gilroy-Regular;text-align: justify;" class="textoIntegrate">
                                        Te entregaremos una impresora de sellos digitales, una pistola lectora de códigos de barras en consignación y un kit de apertura con los elementos necesarios.
                                        </p>
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item">
                                <button class="accordion-button collapsed bg-correo-very-ligth-grey " type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseSeven" aria-expanded="false" aria-controls="flush-collapseSeven'">
                                        <a id ="colapsoSeven"style="cursor:pointer; color:black;">
                                    <h4  class="subTituloPuntoCorreo">¿Cual es el tiempo mínimo obligatorio y plazos para cancelar?</h4></a>
                                        </button>
                                        <div id="flush-collapseSeven" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                                        <div class="accordion-body bg-correo-very-ligth-grey">
                                        <p style="font-family: Gilroy-Regular;text-align: justify;" class="textoIntegrate">
                                        El contrato tiene una vigencia por 4 años, el franquiciado puede realizar la cancelación del mismo con un aviso anticipado de 120 días.
                                        </p>
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item">
                                <button class="accordion-button collapsed bg-correo-very-ligth-grey " type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseEigth" aria-expanded="false" aria-controls="flush-collapseEigth'">
                                        <a id ="colapsoEigth"style="cursor:pointer; color:black;">
                                    <h4  class="subTituloPuntoCorreo">¿Cuanta ganancia recibo?</h4></a>
                                        </button>
                                        <div id="flush-collapseEigth" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                                        <div class="accordion-body bg-correo-very-ligth-grey">
                                        <p style="font-family: Gilroy-Regular;text-align: justify;" class="textoIntegrate">
                                        Tendrás una comisión por paquete recibido o entregado y un porcentaje de bonficacion por la compra de los sellos digitales que usaras imposiciones postales y encomiendas.
                                        </p>
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item">
                                <button class="accordion-button collapsed bg-correo-very-ligth-grey " type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseNine" aria-expanded="false" aria-controls="flush-collapseNine'">
                                        <a id ="colapsoNine"style="cursor:pointer; color:black;">
                                    <h4  class="subTituloPuntoCorreo">¿Qué debo hacer si el cliente no busca sus envíos?</h4></a>
                                        </button>
                                        <div id="flush-collapseNine" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                                        <div class="accordion-body bg-correo-very-ligth-grey">
                                        <p style="font-family: Gilroy-Regular;text-align: justify;" class="textoIntegrate">
                                        Los paquetes tienen un tiempo de entrega de 5 días hábiles, una vez vencidos los mismos serán devueltos por medio del transportista.
                                        </p>
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item">
                                <button class="accordion-button collapsed bg-correo-very-ligth-grey " type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseTen" aria-expanded="false" aria-controls="flush-collapseTen'">
                                        <a id ="colapsoTen"style="cursor:pointer; color:black;">
                                    <h4  class="subTituloPuntoCorreo">¿Cómo me inscribo?</h4></a>
                                        </button>
                                        <div id="flush-collapseTen" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                                        <div class="accordion-body bg-correo-very-ligth-grey">
                                        <p style="font-family: Gilroy-Regular;text-align: justify;" class="textoIntegrate">
                                        Podes hacerlo desde nuestra pagina de adhesión: 
                                        <a style="color:#0d6efd; text-decoration: underline;" href="{{url('/')}}/puntopaqar">https://www.correoargentino.com.ar/MiCorreo/public/puntopaqar</a> 
                                        </p>
                                        </div>
                                    </div>
                                </div>
</div>   
            </div>
    </div>
</div>

<!--  register modal complete card  -->
<div class="modal fade rounded p-3" id="registerpaqar-modal-complete" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 25px;">
                <div class="modal-header justify-content-end border-0">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row mb-2">
                        <div class="col-12 d-flex justify-content-center">
                            <h5>¡Recibimos tus datos!</h5>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-12 d-flex justify-content-center">
                            <p>Pronto nos pondremos en contacto. Muchas gracias</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<script>
    $(document).ready(function($) {
        let selfUrl = "{{ url('/') }}";
        initRegisterPaqAr(selfUrl);
    });
    function scrollToTargetAdjusted(id) {

var element = document.getElementById(id);
var headerOffset = 80;
var elementPosition = element.getBoundingClientRect().top;
// if (window.innerWidth < 576) {
//   headerOffset = 70;
// }
// else if(window.innerWidth < 992) {
//     headerOffset = 117;
// }
// else if (window.innerWidth >= 1400) {
//   headerOffset = 0;
// }

var offsetPosition = elementPosition + window.pageYOffset - headerOffset;

window.scrollTo({
  top: offsetPosition,
  behavior: "smooth"
});
}
</script>
<!--  footer  -->
@if (Auth::check())
@include('mcr.footer2')
@else
@include('mcr.footer')
@endif
@include('modals_containers',['fade' => 'fade','size' => 'modal-lg'])
@endsection