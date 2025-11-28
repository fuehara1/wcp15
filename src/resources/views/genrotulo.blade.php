<?php
require_once('../lib/impresionServicioRotulo.class.php');
$objPrint = new ImpresionRotulo();

$linkPdf = $objPrint->imprimirRotulo($estructPIEs, $pdatos);
$linkPdf2 = "/pdffiles/".$linkPdf.".pdf";
?>
@extends('mcr.base')
@section('body')
    @include('mcr.menu_v1')
    <!--  register  -->
    @include('mcr.register')
    <style>
        .hide{
            display:none;
        }
        #portapdf, #portapdfrem {
            width: 100%;
            max-width: 90vw;
            height: 70vh;
            max-height: 600px;
            margin: 0 auto;
            box-sizing: border-box;
        }

        @media (max-width: 768px) {
            #portapdf, #portapdfrem {
                height: 60vh;       /* un poco más bajo en móviles */
            }
        }
       .modalTamanio {
		border-radius: 20px !important;
		/* padding: 30px !important; */
		padding: 6rem 10px !important;
		background: #fff !important;
		box-shadow: 0 5px 25px rgba(0, 0, 0, 0.15);
		width: 500px !important;
		max-width: 90% !important;
	}

    @media (max-width: 768px) {
        .modalTamanio {
            width: 95% !important;
            padding: 1.5rem 0.5rem !important;
        }
    }

	/* Título */
	.tituloCarga {
		font-family: 'Gilroy-Regular';
		font-size: 22px !important;
		font-weight: 600 !important;
		color: #191919 !important;
		margin-bottom: 10px !important;
		text-align: center !important;
	}

	/* Texto */
	.textoCarga {
		font-family: 'Gilroy-Regular';
		font-size: 18px !important;
		color: #191919 !important;
		text-align: center !important;
		margin: 0 !important;
	}

	/* Ocultar el botón "OK" de SweetAlert2 */
	.swal2-confirm {
		display: none !important;
	}
 
    </style>
    <style class="cp-pen-styles">
        @keyframes arrows {
            0% {
                border-left: 10px solid transparent;
                border-bottom: 10px solid transparent;
                transform: translate(0.33333px, -20.33333px) rotate(-45deg);
            }
            10%, 90% {
                border-left: 10px solid transparent;
                border-bottom: 10px solid transparent;
            }
            50% {
                border-left: 10px solid rgba(0, 0, 0, 0.4);
                border-bottom: 10px solid rgba(0, 0, 0, 0.4);
                transform: translate(0.33333px, 0px) rotate(-45deg);
            }
            100% {
                border-left: 10px solid transparent;
                border-bottom: 10px solid transparent;
                transform: translate(0.33333px, 20.33333px) rotate(-45deg);
            }
        }
        #spTolerancia{/*font-size:14px;font-weight:bold;*/}
        #spLargo{font-size:14px;font-weight:bold;display:none;}
        #spAncho{font-size:14px;font-weight:bold;display:none;}
        #spAltura{font-size:14px;font-weight:bold;display:none;}
        #envio-largo{display:inline;}
        #envio-ancho{display:inline;}
        #envio-espesor{display:inline;}
        .clsEnvioPeso{display:inline;}
        .botonLi1{margin-left:-33px;}
        .botonLi3{margin-left:35px;}
        .mensaje-pickup{font-weight:bold;color:crimson;}
    </style>
    <style class="cp-pen-styles">

        @-webkit-keyframes rebote {
            0%,
            20%,
            50%,
            80%,
            100% {
                -webkit-transform: translateX(65px);
                transform: translateX(65px);
            }
            40% {
                -webkit-transform: translateX(50px);
                transform: translateX(50px);
            }
            60% {
                -webkit-transform: translateX(60px);
                transform: translateX(60px);
            }
        }
        @-moz-keyframes rebote {
            0%,
            20%,
            50%,
            80%,
            100% {
                transform: translateX(65px);
            }
            40% {
                transform: translateX(50px);
            }
            60% {
                transform: translateX(60px);
            }
        }
        @keyframes rebote {
            0%,
            20%,
            50%,
            80%,
            100% {
                -ms-transform: translateX(65px);
                transform: translateX(65px);
            }
            40% {
                -ms-transform: translateX(50px);
                transform: translateX(50px);
            }
            60% {
                -ms-transform: translateX(60px);
                transform: translateX(60px);
            }
        }
        .arrowderecha {
            opacity: 0.2;
            position: fixed;
            top: 50%;
            right: 0;
            margin-top: -20px;
            width: 40px;
            height: 40px;
            background-image: url("{{ url('/') }}/img/flechaderecha.svg");
            background-size: contain;
        }
        .rebote {
            -webkit-animation: bounce 2s infinite;
            animation: rebote 2s infinite;
        }
        #page-wrapper{
            margin: 0 auto;
            width: 90%;
        }
        .spReq{color:red;font-weight:bold;font-size:19px;margin-left:5px;}
        .descripcion{ font-size:10px;}

        @media (min-width: 1200px){
            .encabezado {
                margin-left: 130px;
            }
        }

        .col-sm-12.encabezado {
            margin-bottom: 45px;
        }

        .col-sm-12.encabezado p {
            font-weight: bold;
            text-align: center;
        }

        #map {
            height: 100%;
            width: 100%;
        }

        .map {
            height: 400px;
            width: 60%;
            margin-bottom: 20px;
            margin-left: 26%;
        }

        .encabezado .col-sm-3 {
            margin-left: 7%;
        }

        .showMap{
            display:none;
        }

        @media screen and (min-width: 765px) and (max-width: 1040px) {
            input#envio-destino-telefono{
                width: 85%;
                margin-left: 10px;
            }

            input#envio-destino-celular{
                width: 85%;
                margin-left: 10px;
            }
        }

        span.datosSucursal {
            font-size: 10px;
            margin-top: -6px;
            margin-left: 10px;
            display: block;
        }

        .envio .encabezado label { width: 200px; }

    </style>
    <script>
        //V20181207GC
        var url= "{{ url('/') }}";
        var linkPDF = url+"<?php echo $linkPdf2 ?>";
        var urllogout = "{{ url('/logout') }}";
        var urldashboard = "{{ url('/dashboard') }}"; var urlmessage_home = "{{ url('/message-home') }}"; /* add message_home kb-132 */
        var eltoken = "<?php echo csrf_token() ?>";
    </script>
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <input type="hidden" id="documentohidden" value="" />
    <input type="hidden" id="cuilok" value="" />
    <input type="hidden" id="alerta3" value="" />
    <input type="hidden" id="alerta2" value="" />
    <div class="container mt-5 mb-5">
        <div class="row justify-content-center pt-5">
            <div class="col-12 py-3">
                <h1 class="page-header" style="font-size: 28px; font-family:'Gilroy-Semibold'">Generador de rótulos y formularios - Envíos Nacionales</h1>
            </div>
            <div class="col-12 fs-5 mb-3" style="font-size: 14px !important; font-family:'Gilroy-Regular'; color:#49454f">
                Rótulos y formularios en segundos, Rápido, fácil y profesional, como lo necesitás.
            </div>
        </div>
        <!-- <div class="card"> -->
        <div class="">
            <div class="card-body text-center p-2">
                <div class="row">
                    <div class="px-2">
                        <div class="px-2">
                            <div id="portapdf" class="row mb-3">
                                <!-- <img src="{{ url('/') }}/img/cargandochiquito2.gif" style="height:20px; " id="imgcarga">
                                <p>por favor esperá un momento mientras se genera el rótulo...</p> -->
                            </div>
                            <div class="row mb-3 justify-content-center">
                                <div class="col-auto d-flex justify-content-center gap-3">
                                    <button id="btn-nuevo-rotulo"
                                        title="Generar un nuevo rótulo"
                                        type="button"
                                        onclick="generarNuevoRotulo()"
                                        class="btn btn-correo-secondary">
                                        Generar nuevo rótulo
                                    </button>
                                    <button id="btn-download-rotulo"
                                            title="Puede descargar el rótulo creado"
                                            type="button"
                                            onclick="descargarPDF(linkPDF)"
                                            class="btn btn-correo-primary">
                                        Descargar
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

    <!-- MODALS GENERICOS -->
    <!--div class="modal fade" id="myModalGenerico" role="dialog" el face trae problemas con el loading-->
    <div class="modal fade" id="myModalGenerico" role="dialog">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title" id="mensajeModalTitleGen" >Mensaje</h4>
                </div>
                <div class="modal-body" id="mensajeModalBodyGen" >
                </div>
                <div class="modal-footer" id="mensajeModalFooterGen" >
                    <button type="button" class="btn btn-default" data-dismiss="modal">Aceptar</button>
                </div>
            </div>
        </div>
    </div>
    <!-- MODAL LOADING -->
    <div class="modal" id="modalLoading" role="dialog">
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="msgLoading" >Cargando...</h4>
                </div>
                <div class="modal-body" id="dvLoading" >
                </div>
            </div>
        </div>
    </div>
    <script>
        jQuery(document).ready(function(){
            verificar(linkPDF);
        });

        function verificar(linkPdf){
        Swal.fire({
		title: "Estamos generando el rótulo",
		html: "Por favor, no cierres tu navegador",
		allowOutsideClick: false,
		showConfirmButton: false,
		customClass: {
			title: 'tituloCarga',
			htmlContainer: 'textoCarga',
			popup: 'modalTamanio'
		}
	});
            setTimeout(function(){
                const esMobile = /Mobi|Android|iPhone|iPad|iPod/i.test(navigator.userAgent);
                const container = document.getElementById('portapdf');

                if(esMobile){
                    window.open(linkPdf, '_blank');
                    container.innerHTML = '<p>Se abrió el PDF en una nueva pestaña.</p>';
                } else {
                    container.innerHTML = '<iframe src="'+linkPdf+'" width="100%" height="100%" style="border:none;" type="application/pdf"></iframe>';
                }

                Swal.close();
            }, 1000);
        }
        function descargarPDF(pdfLink) {
            window.open(pdfLink, '_blank');
        }
        function generarNuevoRotulo(){
            window.open("{{ url('/regisadic') }}", "_blank");
        }
    </script>
    <!-- END LOADING-->
    <!-- END MODALS -->
    <!--  footer  -->
    @include('mcr.footer')
@endsection
