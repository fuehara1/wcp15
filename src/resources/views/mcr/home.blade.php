@extends('mcr.base')

@section('body')
@php
$fechaActual = \Carbon\Carbon::now();
//  $fechaActual = \Carbon\Carbon::createFromFormat('Y-m-d', '2024-11-11');
$fechaComparar1 = \Carbon\Carbon::createFromFormat('Y-m-d', '2025-05-12');
$fechaComparar2 = \Carbon\Carbon::createFromFormat('Y-m-d', '2025-05-15');
$fechaComparar3 = \Carbon\Carbon::createFromFormat('Y-m-d', '2025-05-19');
@endphp
<script>
    var url = "{{ url('/') }}";
    $(document).ready(function() {
    limpiarMail($('#emailEvento'));
    cadenaLimpia($('#nombreevento'), 30);

    // Comprobación en PHP antes de pasarlo a JavaScript
    @if( $fechaActual <= $fechaComparar3 && isset($parametros) && isset($parametros['utm_campaign']) && $parametros['utm_campaign'] == 'HotSale2025')
        //  alert2("{{ $parametros['utm_campaign'] }}");
        // $(".modal-content").fadeIn(500);
        $("#myModalEventos").modal("show");
        $(".modal-content").fadeIn(500);

		$(".clasecaptcha").show();

    @endif
    });

    function EnviarEvento(){
        var token = '{{csrf_token()}}';
        var urlSitio = $('#urlEvento').val();
        var nombre = $('#nombreEvento').val();
        var email = $('#emailEvento').val();
        var celular = $('#celularEvento').val();
        var flag = true;
        var recaptchaResponse = grecaptcha.getResponse();

        $('#mensajeError').addClass('d-none');
        $('#mensajeError').html('* Campo obligatorio');

        if (recaptchaResponse === '') {
            $('#rc-anchor-container').addClass('border-danger');
            // alert('Por favor completa el reCAPTCHA.');
	        $('#mensajeError').removeClass('d-none');

            flag = false;
        }
        if (nombre === '') {
            $('#nombreEvento').addClass('border-danger');
	        $('#mensajeError').removeClass('d-none');

            flag = false;
        }
        if (email === '') {
            $('#emailEvento').addClass('border-danger');
	        $('#mensajeError').removeClass('d-none');

            flag = false;
        } 
        if (celular === '') {
            $('#celularEvento').addClass('border-danger');
	        $('#mensajeError').removeClass('d-none');

            flag = false;
        }    
        if(flag){
            var data = {
                _token: token,
                email: email,
                nombre: nombre,
                celular: celular,
                url: urlSitio,
                "g-recaptcha-response": recaptchaResponse,
    
            };
    
            // console.log(data);
    
            $.ajax({
                url: la_url+ "/eventos",
                type  : 'POST',
                data    : data,
                success : function (msg) {
                    console.log('success', msg);
                    $('#myModalEventos').modal('hide');
                },
				error: function (xhr, status)
				{
                    $('#mensajeError').html(xhr.responseJSON.error+'');
	                $('#mensajeError').removeClass('d-none');
					// unloading();
					// $("#pagar").attr("disabled", false);
					// alert2("Se ha producido un error, intenta nuevamente.");
				}
            });
        }
    }
</script>
<style>

    @media screen and (min-width:1524px) {
        .slide img {
            height: 780px;
        }
        #card-overlay{
            max-height: 780px !important;
        }
    }
    @media screen and (max-width:991px) {
        .bg-correo-2{
            background: #fff;
        }
    }
    h2{
    font-family: "Gilroy-Bold";
    font-size: 34px;
        
    }
    @media(min-width: 993px) {

    #banner-subTitulo{
        /* height:73px; */
        height:52px;

        }
    }
    .logo-sie{
        height: 51px;
    }
    #banner-titulo{
        height: 72px;
    }
    @media (max-width: 992px) {
    /* Tus estilos aquí */
    #banner-titulo{
        height: auto;
    }
}
</style>

@include('mcr.menu_v1')
<div class="modal fade rounded p-3" id="myModalEventos" role="dialog" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-md modal-dialog-centered" id="modal-content">
      <div class="modal-content" style="border-radius: 25px; background-color:#fafafa">
        <div class="modal-headers border-0" style="padding-bottom: 0;">
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" id="btnXEnventos"></button>
        </div>

        <div class="modal-body" style="padding-top: 0;">
          <div class="row">
            <div class="col-12 d-flex justify-content-center">
                <h5 class="fw-bold" id="mensajeModalTitleGenEnventos" ></h5>
            </div>
            <div class=" ">
                <div class="row d-flex justify-content-center">
                    <div class="col-12 text-center" id="mensajeModalBodyEventos">
                        @if($fechaActual < $fechaComparar1)
                            <script>$("#mensajeModalTitleGenEnventos").html("¡Llega el HotSale 2025!");</script>
                            Faltan {{$fechaActual->diffInDays($fechaComparar1)}} días </br>
                        @elseif($fechaActual >= $fechaComparar1 && $fechaActual <= $fechaComparar2)
                            <script>$("#mensajeModalTitleGenEnventos").html("¡Llegó el HotSale 2025!");</script>
                        @elseif($fechaActual > $fechaComparar2 && $fechaActual <= $fechaComparar3)
                            <script>$("#mensajeModalTitleGenEnventos").html("¡Seguimos en HotWeek 2025!");</script> 
                        @endif
                    </div>
                    <div class="col-8 text-center ">Dejanos tus datos y recibí un descuento exclusivo para impulsar tus envíos</div>
                    <div class="row col-md-10 mt-3">
                        <!-- <div class="col mb-2"> -->
                            <div class="form-group form-floating">
                                <input id="nombreEvento" type="text" class="form-control" name="nombreEvento" onchange="$('#nombreEvento').removeClass('border-danger')" value="" maxlength="190" required="" placeholder="Nombre y apellido" data-checkfield="true">
                                <label for="nombreEvento" class="label-register ms-2">Nombre y apellido</label>
                            </div>
                        <!-- </div> -->
                    </div>
                    <div class="row col-md-10 mt-2">
                        <!-- <div class="col mb-2"> -->
                            <div class="form-group form-floating">
                                <input id="emailEvento" type="text" class="form-control" name="emailEvento" onchange="$('#emailEvento').removeClass('border-danger')" value="" maxlength="190" required="" placeholder="Correo electrónico" data-validation="onlyEmail" data-checkfield="true">
                                <label for="emailEvento" class="label-register ms-2">Correo electrónico</label>
                            </div>
                        <!-- </div> -->
                    </div>
                    <div class="row col-md-10 mt-2">
                        <!-- <div class="col mb-2"> -->
                            <div class="form-group form-floating">
                                <input id="celularEvento" type="text" class="form-control" name="celularEvento" onchange="$('#emailEvento').removeClass('border-danger')" value="" maxlength="190" required="" placeholder="Correo electrónico" data-validation="onlyEmail" data-checkfield="true">
                                <label for="celularEvento" class="label-register ms-2">Celular</label>
                            </div>
                        <!-- </div> -->
                    </div>
                    <div class="row col-md-10 mt-2">
                        <!-- <div class="col mb-2"> -->
                            <div class="form-group form-floating">
                                <input id="urlEvento" type="text" class="form-control" name="urlEvento" value="" maxlength="190" placeholder="Sitio web"  data-checkfield="true">
                                <label for="urlEvento" class="label-register ms-2">Sitio web</label>
                            </div>
                        <!-- </div> -->
                    </div>
                    <div class="">
                        <div class="row row-div dvsep clasecaptcha" id="row_4" style="display:none;">
                            <div class="col-lg-6" id="row_2_col_1"></div>
                            <div class="col-lg-6" id="row_2_col_2"></div>
                        </div>

                        <div class="row mt-2">
                            <div class="col-12">
                                <div class="form-group  d-flex justify-content-center">
                                    <label ayuda="Tildá 'NO SOY ROBOT' para comprobar que sos humano..." class="control-label float-start"></label>
                                    <div class="d-flex justify-content-center">

                                        {!! ReCaptcha::htmlFormSnippet() !!}

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row col-md-10">
					    <span class="text-danger fw-semibold d-none" id="mensajeError">* Campo obligatorio</span>
                    </div>
                </div>
            </div>
          </div>
        </div>

        <div class="modal-footer justify-content-center border-0" id="mensajeModalFooterGen" style="padding-bottom:30px;">
          <div class="row mb-3">
            <div class="col-12">
              <div class="form-group">
                <button type="button" id="miBotonAceptar" class="btn btn-correo-primary" data-dismiss="modal" onclick="EnviarEvento()">Enviar</button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div> 
<div class="bg-correo-2">

<!-- seccion carousel -->
<!-- <div class='container-fluid mt-5 pt-5 bg-correo-2'> -->
<div class='container-flex container-home  mt-5  bg-correo-2'>
    <div class='row g-0 justify-content-center' id="contenedorCarruselLogin">
        <!-- carousel  -->
        <!-- <div class='col-12 col-lg-7 p-0'> -->
        <div id="carouselExampleAutoplaying" class="carousel slide card pe-0 mt-0 mt-lg-2" data-bs-ride="carousel">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide-to="0" class=" active" aria-current="true" aria-label="Slide 1" style="display: block; width: 12px; height: 12px; border-radius: 50%;"></button>
                <button type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide-to="1" aria-label="Slide 2" style="display: block; width: 12px; height: 12px; border-radius: 50%;"></button>
                <button type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide-to="2" aria-label="Slide 3" style="display: block; width: 12px; height: 12px; border-radius: 50%;"></button>
            </div>
            <div class="carousel-inner">
                <div class="carousel-item active">
                        <img src="{{ asset('/mcr/img/mandate_1@2x.png') }}?v={{ filemtime(public_path('/mcr/img/mandate_1@2x.png')) }}" class="d-block" alt="...">
                </div>
                <div class="carousel-item">
                    <img src="{{ asset('/mcr/img/mandate_2@2x.png') }}?v={{ filemtime(public_path('/mcr/img/mandate_2@2x.png')) }}" class="d-block" alt="...">
                </div>
                <div class="carousel-item">                   
                        <img src="{{ asset('/mcr/img/mandate_3@2x.new.png') }}?v={{ filemtime(public_path('/mcr/img/sie-desktop.png')) }}" class="d-block" alt="...">
                </div>
            </div>
        </div>
        <!-- </div> -->
        <!-- card sobre el carrusel -->
        <div class="card-img-overlay centrarDiv pt-5 pt-lg-3 mt-5" style="max-height:600px;">
            <div class="container " id="card-overlay">
                <div class="row justify-content-end pt-5 mt-5 pt-lg-0 mt-lg-0">
                    <div class="d-none d-lg-flex col-lg-7 container-logopaqar mt-2 mt-lg-0">
                        <div class="centrarDiv d-flex flex-column">
                                <img id="banner-titulo" class="mb-3 align-self-start" src="{{ asset('/mcr/img/logo_paqar.png') }}?v={{ filemtime(public_path('/mcr/img/logo_paqar.png')) }}" alt="">
                                <!-- <img class="align-self-start" src="{{ asset('/mcr/img/tusocioecommerce.png') }}" alt=""> -->

                                <!-- <img id="banner-subTitulo" class="align-self-start" style="max-width: 469px; " src="{{ asset('/mcr/img/titulos_socio_ecommerce.png') }}?v={{ filemtime(public_path('/mcr/img/titulos_socio_ecommerce.png')) }}" alt=""> -->
                                <img id="banner-subTitulo" class="align-self-start"   src="{{ asset('/mcr/img/titulos_socio_ecommerce.png') }}?v={{ filemtime(public_path('/mcr/img/titulos_socio_ecommerce.png')) }}" alt="">
                            
                            </div>
                        </div>
                        <div class="col-lg-5 pt-3 pt-lg-0 d-flex justify-content-end">
                            <div class="card bg-dark slider-card  justify-content-center anchoCard" style="--bs-bg-opacity: .6;  max-width: 407px; border-radius: 18px;    min-height: 420px;">
                                <div class="card-body mx-3 pb-2">
                                    @if (Auth::check())
                                    <!-- seccion bienvenido -->
                                    @include('mcr.bienvenido')
                                    @else
                                    <!--  login  -->
                                    @include('mcr.login')

                                <!--  register  -->
                                @include('mcr.register')
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class='bg-correo-2 text-center'>
    <div class='mt-5 pt-2 pt-md-5'>
        <div class="row g-0 align-items-center seccion-linea">
            <div class="col-1 col-lg-3">
                <hr class="hr-azul">
            </div>
            <div class="col-10 col-lg-6">
                <h2>Conocé nuestros servicios</h2>
            </div>
            <div class="col-1 col-lg-3">
                <hr class="hr-azul">
            </div>
        </div>
    </div>
</div>
<!--  seccion productos 1  -->
<div class='container pb-3 bg-correo-2 text-center'>
    <div class='container p-0'>

        <div class='row justify-content-center pt-5 servicios-home-contenedor'>
            <!-- imagen logo -->
            <div class='col-12 d-md-block d-lg-none align-items-center align-items-lg-baseline p-0 text-center pe-lg-6 servicios-home-text'>
                <a href="#">
                    <img class="img-fluid servicios-home-logo logo-paqar mb-5" src="{{ asset('/mcr/img/logo_paqar.png') }}" alt="logo mobile">
                </a>
            </div>
            <!-- fin imagen logo -->
            <!-- imagen mobile-->
            <div class='col-10 d-md-block d-lg-none centrarDiv p-0'>
                <img src="{{ asset('/mcr/img/servicio-paqar-mobile.png') }}?v={{ filemtime(public_path('/mcr/img/servicio-paqar-mobile.png')) }}" class='img-fluid' alt="">
            </div>
            <!--fin imagen mobile-->
            <!-- texto con boton  -->
            <div class='col-12 col-lg-6 text-md-center text-lg-start align-items-center align-items-lg-baseline p-0 pe-lg-6 servicios-home-text'>
                <a href="#" class="d-none d-lg-block">
                    <img class="img-fluid servicios-home-logo logo-paqar" src="{{ asset('/mcr/img/logo_paqar.png') }}?v={{ filemtime(public_path('/mcr/img/logo_paqar.png')) }}" alt="">
                </a>
                <!-- <a href="#" i><button class='text-decoration-none mb-5 fs-4' style="color: #FFFFFF; width: 135px; background: #152663 0% 0% no-repeat padding-box; border-radius: 15px; opacity: 1; font-style: italic; border: unset;">PAQ.AR</button></a> -->
                <h4 class='servicios-home-titulo'>Paq.ar es la solución logística que potencia tu eCommerce. Simplificá tus envíos y enfocate en vender con los precios más convenientes del mercado.</h4>
                <a href="#" class='text-decoration-none text-correo-semibold fs-4' i style='border-bottom: 3px solid #FFCE00;'>Ingresá</a>
            </div>
            <!-- fin texto con boton -->
            <!-- imagen desktop -->
            <div class='col-12 col-lg-6 d-none d-lg-block centrarDiv p-0'>
                <img src="{{ asset('/mcr/img/servicio-paqar-desktop.png') }}?v={{ filemtime(public_path('/mcr/img/servicio-paqar-desktop.png')) }}" class='img-fluid' alt="">
            </div>
            <!-- fin imagen desktop -->
        </div>

        <div class='row justify-content-center pt-5 servicios-home-contenedor servicios-home-rotulador' id="generadorRotulo" name="generadorRotulo">
            <!-- imagen logo -->
            <div class='col-12 d-md-block d-lg-none align-items-center align-items-lg-baseline p-0 text-center ps-lg-6 servicios-home-text'>
                <a href="#">
                        <img class="mb-5 img-fluid servicios-home-logo logo-sie" src="{{ asset('/mcr/img/sie-titulo.png') }}?v={{ filemtime(public_path('/mcr/img/sie-titulo.png')) }}" alt="logo mobile">
                </a>
            </div>
            <!-- fin imagen logo -->
            <!-- imagen mobile-->
            <div class='col-10 d-md-block d-lg-none centrarDiv p-0'>
                <img src="{{ asset('/mcr/img/sie-mobile.png') }}?v={{ filemtime(public_path('/mcr/img/sie-mobile.png')) }}" style="border-radius: 20px;" class='img-fluid' alt="img mobile">
            </div>
            <!-- fin imagen mobile-->
            <div class='col-12 col-md-6  d-none d-lg-block centrarDiv p-0'>
                <img src="{{ asset('/mcr/img/sie-desktop.png') }}?v={{ filemtime(public_path('/mcr/img/sie-desktop.png')) }}" style="border-radius: 20px;" class='img-fluid' alt="">
            </div>
            <!-- texto con boton  -->
            <div class='col-12 col-lg-6 text-md-center text-lg-start align-items-center align-items-lg-baseline p-0 text-start ps-lg-6 servicios-home-text'>
                    <img class="img-fluid servicios-home-logo d-none d-lg-block logo-sie" src="{{ asset('/mcr/img/sie-titulo.png') }}?v={{ filemtime(public_path('/mcr/img/sie-titulo.png')) }}" alt="">
                    <!-- <a href="#" i><button class='text-decoration-none mb-5 fs-4' style="color: #FFFFFF; width: 135px; background: #152663 0% 0% no-repeat padding-box; border-radius: 15px; opacity: 1; font-style: italic; border: unset;">PAQ.AR</button></a> -->
                    <h4 class='servicios-home-titulo'>Hacé, pagá y enviá online tu Carta Documento y Telegrama de forma rápida y segura.
                        SIE es una plataforma de imposición electrónica con acceso web seguro que permite a los usuarios registrados imponer virtualmente el envío de Carta Documento y Telegramas.</h4>
                    <a href="https://sie.correoargentino.com.ar" class='text-decoration-none text-correo-semibold fs-4' i style='border-bottom: 3px solid #FFCE00;' title="Correo Argentino - SIE">Ingresá</a>
                </div>
                <!-- fin texto con boton  -->
            </div>

        <div class='row justify-content-center pt-5 servicios-home-contenedor servicios-home-puntopaqar'>
              <!-- imagen logo -->
              <div class='col-12 d-md-block d-lg-none align-items-center align-items-lg-baseline p-0 text-center pe-lg-6 servicios-home-text pe-lg-4'>
                <a href="#">
                    <img class="mb-5 img-fluid servicios-home-logo logo-puntopaqar" src="{{ asset('/mcr/img/logo_puntopaqar.png') }}?v={{ filemtime(public_path('/mcr/img/logo_puntopaqar.png')) }}" alt="logo mobile">
                </a>
            </div>
            <!-- fin imagen logo -->
            <!-- imagen mobile-->
            <div class='col-10 d-md-block d-lg-none centrarDiv p-0'>
                    <img src="{{ asset('/mcr/img/Imagen_punto_correo_miCorreo_web-mobile.png') }}?v={{ filemtime(public_path('/mcr/img/Imagen_punto_correo_miCorreo_web-mobile.png')) }}" class='img-fluid' alt="img mobile">
            </div>
            <!-- fin imagen mobile-->
                <div class='col-12 col-lg-6 text-md-center text-lg-start align-items-center align-items-lg-baseline p-0 text-start pe-lg-6 servicios-home-text'>
            <img class="img-fluid servicios-home-logo d-none d-lg-block logo-puntopaqar" src="{{ asset('/mcr/img/logo_punto_correo.png') }}?v={{ filemtime(public_path('/mcr/img/logo_punto_correo.png')) }}" style="" alt="">

<!-- <a href="#" i><button class='text-decoration-none mb-5 fs-4' style="color: #FFFFFF; width: 135px; background: #152663 0% 0% no-repeat padding-box; border-radius: 15px; opacity: 1; font-style: italic; border: unset;">PAQ.AR</button></a> -->
<h4 class='servicios-home-titulo'>Transformate en un Punto Correo y mejorá tus ingresos. Sumáte a nuestra red para admitir y entregar paquetería eCommerce.</h4>
<a href="{{url('/puntopaqar')}}" class='text-decoration-none text-correo-semibold fs-4' i style='border-bottom: 3px solid #FFCE00;'>Conocer más</a>

            </div>
            <!-- texto con boton  -->
                <div class='col-12 col-lg-6 d-none d-lg-block centrarDiv p-0'>
            <img src="{{ asset('/mcr/img/Imagen_punto_correo_miCorreo_web.png') }}?v={{ filemtime(public_path('/mcr/img/Imagen_punto_correo_miCorreo_web.png')) }}" class='img-fluid' alt="">

            </div>
            <!-- fin texto con boton  -->
        </div>

        <div class='row justify-content-center pt-5 servicios-home-contenedor servicios-home-rotulador' id="generadorRotulo" name="generadorRotulo">
            <!-- imagen logo -->
            <div class='col-12 d-md-block d-lg-none align-items-center align-items-lg-baseline p-0 text-center ps-lg-6 servicios-home-text'>
                <a href="#">
                    <img class="mb-5 img-fluid servicios-home-logo logo-rotulador" src="{{ asset('/mcr/img/logo_rotulador.png') }}?v={{ filemtime(public_path('/mcr/img/logo_rotulador.png')) }}" alt="logo mobile">
                </a>
            </div>
            <!-- fin imagen logo -->
            <!-- imagen mobile-->
            <div class='col-10 d-md-block d-lg-none centrarDiv p-0'>
                <img src="{{ asset('/mcr/img/servicio-rotulador-mobile.png') }}?v={{ filemtime(public_path('/mcr/img/servicio-rotulador-mobile.png')) }}" class='img-fluid' alt="img mobile">
            </div>
            <!-- fin imagen mobile-->
            <div class='col-12 col-md-6  d-none d-lg-block centrarDiv p-0'>
                <img src="{{ asset('/mcr/img/servicio-rotulador-desktop.png') }}?v={{ filemtime(public_path('/mcr/img/servicio-rotulador-desktop.png')) }}" class='img-fluid' alt="">
            </div>
            <!-- texto con boton  -->
            <div class='col-12 col-lg-6 text-md-center text-lg-start align-items-center align-items-lg-baseline p-0 text-start ps-lg-6 servicios-home-text'>
                <img class="img-fluid servicios-home-logo d-none d-lg-block logo-rotulador" src="{{ asset('/mcr/img/logo_rotulador.png') }}?v={{ filemtime(public_path('/mcr/img/logo_rotulador.png')) }}" alt="">
                <!-- <a href="#" i><button class='text-decoration-none mb-5 fs-4' style="color: #FFFFFF; width: 135px; background: #152663 0% 0% no-repeat padding-box; border-radius: 15px; opacity: 1; font-style: italic; border: unset;">PAQ.AR</button></a> -->
                <h4 class='servicios-home-titulo'>Ahorrá tiempo y esfuerzo confeccionando tus etiquetas de manera rápida, precisa y profesional para luego abonarlas en cualquiera de nuestras sucursales.</h4>
                <a href="{{url('/regisadic')}}" class='text-decoration-none text-correo-semibold fs-4' i style='border-bottom: 3px solid #FFCE00;'>Generar rótulo</a>
            </div>
            <!-- fin texto con boton  -->
        </div>

        <div class='row justify-content-center pt-5 servicios-home-contenedor servicios-home-oficiojuficicales'>
            <!-- imagen logo -->
            <div class='col-12 d-md-block d-lg-none align-items-center align-items-lg-baseline p-0 text-center pe-lg-6 servicios-home-text pe-lg-4'>
                <a href="#">
                    <img class="mb-5 img-fluid servicios-home-logo logo-oficiojuficicales" src="{{ asset('/mcr/img/logo_oficiosjudiciales.png') }}?v={{ filemtime(public_path('/mcr/img/logo_oficiosjudiciales.png')) }}" alt="logo mobile">
                </a>
            </div>
            <!-- fin imagen logo -->
            <!-- imagen mobile-->
            <div class='col-10 d-md-block d-lg-none centrarDiv p-0'>
                <img src="{{ asset('/mcr/img/servicio-oficio-judiciales-mobile.png') }}?v={{ filemtime(public_path('/mcr/img/servicio-oficio-judiciales-mobile.png')) }}" class='img-fluid' alt="">
            </div>
            <!-- texto con boton  -->
            <div class='col-12 col-lg-6 text-md-center text-lg-start align-items-center align-items-lg-baseline p-0 text-start pe-lg-6 servicios-home-text'>
                <img class="d-none d-lg-block img-fluid servicios-home-logo logo-oficiojuficicales" src="{{ asset('/mcr/img/logo_oficiosjudiciales.png') }}?v={{ filemtime(public_path('/mcr/img/logo_oficiosjudiciales.png')) }}" alt="">
                <h4 class='servicios-home-titulo'>Realizá el pago de tus Oficios Judiciales completamente online de forma simple y segura.</h4>
                <a href="#" class='text-decoration-none text-correo-semibold fs-4' i style='border-bottom: 3px solid #FFCE00;'>Ingresá</a>
            </div>
            <!-- fin texto con boton  -->
            <!-- imagen desktop -->
            <div class='col-12 col-lg-6 d-none d-lg-block centrarDiv p-0'>
                <img src="{{ asset('/mcr/img/servicio-oficio-judiciales-desktop.png') }}?v={{ filemtime(public_path('/mcr/img/servicio-oficio-judiciales-desktop.png')) }}" class='img-fluid' alt="">
            </div>
            <!-- fin imagen desktop -->
        </div>

        
    </div>
</div>

<!--  seccion productos 2  -->

<div class='bg-correo-3 pt-0 pt-md-3 pt-lg-5 text-center'>
    <div class='pt-2 pb-2 py-md-5'>
        <div class="row g-0 align-items-center seccion-linea">
            <div class="col-1 col-lg-3">
                <hr class="hr-azul">
            </div>
            <div class="col-10 col-lg-6">
                <h2>Accesos directos</h2>
            </div>
            <div class="col-1 col-lg-3">
                <hr class="hr-azul">
            </div>
        </div>
    </div>
</div>
<div class='container-fluid py-5 pb-3 pb-lg-5 text-center py-5 bg-correo-3'>
    {{-- <div class='container-fluid'>
    </div> --}}
    <div class='container pb-3 pb-lg-5 '>
        <div class="row justify-content-center">
            <!-- <div class='col-12 col-md-3 rounded p-5 m-3 bg-correo-3' id="generadorRotulo" name="generadorRotulo">
                <div class='p-2'>
                    <h3 class='text-decoration-none text-start'>Rotulador</h3>
                </div>
                <div class='row justify-content-center'>
                    <div class='col-4 p-3'>
                        <img src="{{ asset('/mcr/img/qr-code.png')  }}" class='img-fluid' alt="">
                    </div>
                    <div class='col-8 text-start p-3'>
                        <h5 class=' py-2 text-correo-1'>Ahora podés crear e imprimir tus propias etiquetas con rótulos para seguir tus envíos.</h5>
                        <a href="regisadic" class='text-decoration-none text-correo-semibold fs-4'i style='border-bottom: 3px solid #FFCE00;' >Creá tu etiqueta</a>

                    </div>
                </div>
            </div> -->
            <div class='col-12 col-lg-6 rounded pe-lg-4 mb-4'>
                <div class="bg-correo-2 box-acceso box-acceso-1 me-lg-4" style="--bs-bg-opacity: 1; background-color:#F4EFEF;">
                    <div class="d-flex justify-content-center align-items-start flex-column">
                        <div class='p-2'>
                            <h3 class='text-decoration-none text-start'>Seguimiento de envíos</h3>
                        </div>
                        <div class='row justify-content-center align-items-center'>
                            <div class='col-4'>
                                <img src="{{ asset('/mcr/img/SeguimientoEnvios.png')  }}?v={{ filemtime(public_path('/mcr/img/SeguimientoEnvios.png')) }}" class='img-seguimiento-envio' alt="">
                            </div>
                            <div class='col-8 text-start p-3 seguimiento-text'>
                                <h5 class=' py-2 text-correo-1'>Hacé el seguimiento de tus envíos de forma práctica y ágil.</h5>
                                <a href="https://www.correoargentino.com.ar/formularios/e-commerce" class='text-decoration-none text-correo-semibold fs-4 ' i style='border-bottom: 3px solid #FFCE00;' target="_blank">Buscar envíos</a>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class='col-12 col-lg-6 rounded ps-lg-4' >
                <div class="bg-correo-2 box-acceso box-acceso-2 ms-lg-4" style="--bs-bg-opacity: 1; background-color:#F4EFEF;">
                    <div class="d-flex justify-content-center align-items-start flex-column">
                        <div class='p-2'>
                            <h3 class='text-decoration-none text-start'>Sucursales</h3>
                        </div>
                        <div class='row justify-content-center align-items-center'>
                            <div class='col-4'>
                                <img src="{{ asset('/mcr/img/Grupo_339.png')  }}?v={{ filemtime(public_path('/mcr/img/Grupo_339.png')) }}" class='w-100' alt="">
                            </div>
                            <div class='col-8 text-start p-3 seguimiento-text'>
                                <h5 class=' py-2 text-correo-1'>Buscá tu sucursal más cercana y conocé todos sus servicios</h5>
                                <a href="https://www.correoargentino.com.ar/formularios/sucursales" class='text-decoration-none text-correo-semibold  fs-4 ' i style='border-bottom: 3px solid #FFCE00;' target="_blank">Buscar sucursales</a>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- </div> --}}
</div>

<!--  seccion producto 3  -->
<div class='bg-correo-2 pt-5 text-center'>
    <div class='pt-2 pb-2 pt-md-5 pb-md-4 '>
        <div class="row g-0 align-items-center seccion-linea">
            <div class="col-1 col-lg-3">
                <hr class="hr-azul">
            </div>
            <div class="col-10 col-lg-6">
                <h2>¿Por qué elegirnos?</h2>
            </div>
            <div class="col-1 col-lg-3">
                <hr class="hr-azul">
            </div>
        </div>
    </div>
</div>
<div class='container py-5 pt-3 seccion-elegirnos'>
    {{-- <div class='row justify-content-center my-4'>
        <div class='col-12 text-center'>
            <div class="row">
                <div class="col-sm-3">
                    <hr class="hr-azul">
                </div>
                <div class="col-sm-6">
                    
                    <h2 class=''>¿Por qué elegirnos?</h2>
                </div>
                <div class="col-sm-3">
                    <hr class="hr-azul">
                </div>
            </div>

        </div>
    </div> --}}

    <div class='row justify-content-center pb-3 pb-lg-5 '>

        <div class='col-12 col-lg-3 p-0 p-md-2 text-center'>
        <h4 class='text-correo-1'>Tenemos el precio<br> más bajo</h4>
        <!-- <h4 class='text-correo-1'>Pago de comisiones comisiones​<br>Por envíos y entregas.</h4> -->
            <img src="{{ asset('/mcr/img/Grupo_235.svg')  }}" class='mt-3' style="width: 20%;" alt="">
        </div>

        <div class='col-12 col-lg-3 p-0 p-md-2  text-center'>
        <h4 class='text-correo-1'>¡Llegamos a dónde los<br> demás no llegan!</h4>
             <img src="{{ asset('/mcr/img/Grupo_236.svg')  }}" class='mt-3 mt-lg-4' style="width: 28%;" alt="">
        </div>

        <div class='col-12 col-lg-3 p-0 p-md-2  text-center'>
            <h4 class='text-correo-1'>Simple, rápido y<br> cómodo</h4>
            <img src="{{ asset('/mcr/img/shipped2.svg')  }}" class='mt-3 mt-lg-4' style="width: 33%;" alt="">
        </div>

        <div class='col-12 col-lg-3 p-0 p-md-2  text-center'>
        <h4 class='text-correo-1'>Atención<br> personalizada</h4>
        <!-- <h4 class='text-correo-1'>Capacitación del servicio.<br>Atención personalizada</h4> -->
            <img src="{{ asset('/mcr/img/Grupo_273.svg')  }}" class='mt-3' style="width: 23%;" alt="">
        </div>

    </div>
</div>

</div>

<!-- seccion buscador  -->
<!-- <div class='container-fluid py-5 bg-correo-2'>
        <div class='row justify-content-center text-center'>
            <div class='py-2'>
                <h3 class=''>Rastreá tu paquete</h3>
            </div>
            <div class='col-12 col-md-4 px-4'>
                <form action="#" id='formBusqueda' name='formBusqueda'>
                    <div class='row justify-content-center'>
                        <div class='col-12 col-md-8 mb-0 mb-md-0'>
                            <div class='col-12 mb-3 mb-md-0'>
                                <input type="text" class='form-control' placeholder='Código de seguimiento'>
                            </div>
                        </div>
                        <div class='col-12 col-md-4 d-flex justify-content-center align-items-center '>
                            <button class='btn btn-correo-1 px-5 rounded-pill'>Buscar</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div> -->
<!--  footer  -->
  <script>
     $('#carouselExampleAutoplaying').on('slid.bs.carousel', function () {
    // Obtener el índice del elemento activo
    var activeIndex = $('#carouselExampleAutoplaying .carousel-inner .carousel-item.active').index();
        // console.log(activeIndex)
    // Cambiar contenido basado en el índice activo
    if (activeIndex === 2) {
        $('#banner-titulo').attr('src', '{{ asset("/mcr/img/sie-logo.png") }}');
        // $('#banner-titulo').css('max-width', '198px');
        // $('#banner-titulo').css('max-heigth', '72px');
 

        $('#banner-subTitulo').attr('src', '{{ asset("/mcr/img/titulos_CD_y_telegramas.png") }}');
        // $('#banner-subTitulo').css('heigth', '73px');
        $('#banner-subTitulo').css('heigth', '52px');

    }else{
        $('#banner-titulo').attr('src', '{{ asset("/mcr/img/logo_paqar.png") }}');
        $('#banner-subTitulo').attr('src', '{{ asset("/mcr/img/titulos_socio_ecommerce.png") }}');

    }
  });
  </script>
@include('chatbot')
@include('mcr.footer')
@include('modals_containers',['fade' => 'fade','size' => 'modal-lg'])
@endsection