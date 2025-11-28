
@extends('mcr.menu_completo')
@section('contenido_pagina')
<style>
    #map {
        width: '100%';
        height: 250px;
    }

    #mapSuc {
        width: '100%';
        height: 250px;
    }
    .botonPagar {
    margin-left: 8.2%;
    margin-right: 8.2%;
    padding-left: 0.3%;
    padding-right: 0.3%;
}
#mosOri2 div label{
    /* font-size: 12px !important; */
font-family: "Gilroy-Semibold";
color: #49454f;
}
#mosOri2 div span{
    font-size: 14px !important;
font-family: "Gilroy-Regular";
color: #49454f;
}
.tituloMasivo{
    font-size: 16px;
font-family: "Gilroy-Semibold";

}
.subTituloMasivo{
    font-size: 12px;
font-family: "Gilroy-Medium";
color: #152663;
}
#editCarga, #editOrigen{
    font-family: "Gilroy-Medium";
}
select#sucursalProvinciaOrigen,select#sucursalOrigen {
    font-size: 16px;
    font-family: "Gilroy-Regular";
color: #545454;
}
#btnModalConfirm{
    font-size: 16px;
font-family: "Gilroy-Semibold";}
.alert.alert-danger{
    background-color: #FFd0d0;
    font-family: "Gilroy-SemiBold";
}
.alert.alert-danger small{
    color: #191919 !important;

}
.tituloCarga{
    font-size: 22px;

    font-family: "Gilroy-Semibold"; 
    color: #191919 !important;

}
.swal2-loader {
    border-color: #152663 rgba(0,0,0,0) #152663 rgba(0,0,0,0);
    }
    .fuente-em{
        font-size: 14px;
        font-family: "Gilroy-Medium"; 
        color: #152663;
    }
    .paso{
        font-size: 16px;
    }
    .fechaActualizacion{
        font-size: 14px;
        font-family: "Gilroy-Regular"; 
        color: #49454f;
    }
    .pasoStrong{
        font-family: "Gilroy-Semibold";

    }
    #title-content-delete, #title-content-replace{
        font-size: 22px;
        font-family: "Gilroy-Semibold"; 
    }
    #mensaje-content-delete, #title-content-replace{
        font-size: 15px;
        font-family: "Gilroy-Regular"; 
    }
    div:where(.swal2-container).swal2-backdrop-show,
div:where(.swal2-container).swal2-noanimation {
    background: rgba(0, 0, 0, 0.7); /* Cambiar el valor de opacidad al 70% */
}
.tabs-masivo{
    font-family: 'Gilroy-Medium';
}
#botonesForm {
        margin-top: 20px;
}
@media only screen and (min-width: 768px){
    #verResumen {
        display: none
    }
}
@media only screen and (max-width: 768px){
    #resumenMobile {
        display: none;
    }
    #resumenMobile.mostrar {
        display: block;
    }
    button#pagar {
        margin: 15px 0;
        border-radius: 25px;
    }
    #verResumen {
        margin: 10px;
        width: 175px;
        height: 44px;
    }
    div#dropzone {
        display: none;
    }
    #step3 {
        display: flex;
        flex-direction: column;
        align-items: center;
    }
}
</style>
<link rel="stylesheet" href="{{ asset('mcr/css/estilos-inputs.css') }}">

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
<script src="{{ asset('js/envios/masivosFulfillment.js') }}"></script>


<script>
    var eltoken = "<?php echo csrf_token() ?>";
    var elerror = "<?php echo $ERROR; ?>";
    var url = "{{ url('/') }}";
    let estadoEnvio = null;
    let step = null;
    let estadoAyuda = null;
    let validFile = false;
    let userSucursal = null;
    let userSucursalProv = null;

    $(document).ready(function() {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': '<?php echo csrf_token() ?>'
            }
        });

        userSucursal = "<?php echo $sucursal_usuario['codigoSucursal']; ?>";
        userSucursalProv = "<?php echo $sucursal_usuario['codProvincia']; ?>";
        estadoEnvio = 'carga';
        step = 'origen';
        estadoAyuda = 'off';

        initEnvioMasivo();
    });
</script>

@include('chatbot')

<div class="container-fluid bg-correo-very-light-grey">
    <div id="prin" class="row justify-content-start">
        <div class="col-12 col-md-6 px-1 px-5 carga">
            <div>
                <h3 class="mt-3">Fulfillment</h3>
            </div>
            <div id="claEn" class="">
                <div class="">
                    <div class="col-12 col-md-4 row justify-content-start ms-0 ms-md-1" style="border-bottom: 3px solid #FFCE00;">
                        <a href="{{ url('/fulfillment/nuevo-envio') }}" class="btn-ne-n col-6 tabs-masivo">Individual</a>
                        <button id="envioMasivo_ff" class="btn-ne  col-6 tabs-masivo">Masivo</button>
                    </div>
                </div>

                <!--  origen  -->
                <div id="origen" class="row justify-content-start d-none">
                    <div class="col-12 my-3">
                        <span class="ps-1 fw-semibold ">Origen</span>
                    </div>
                    <!-- columna 1 -->
                    <div class="col-12 col-lg-6 ">
                        <div class="form-group form-floating col-12 mb-2">
                            <input type="text" id="inputOrigen" name="inputOrigen" data-bs-toggle="tooltipCla" data-bs-title="El nombre de la empresa que realiza el envío o si lo realizás vos, tu nombre y apellido" value="{{$origen_nombre}}" placeholder="Nombre y apellido / Razón social" class="form-control" required>
                            <label for="inputOrigen"  class="fs-correo-ne">Nombre y apellido / Razón social</label>
                        </div>
                        <div class="col-12 d-flex justify-content-center mb-2">
                            <div class="form-check m-0 col-6">
                                <input class="form-check-input" type="radio" name="sucursal-pickup" id="checkPickUp" checked>
                                <label class="form-check-label" for="checkPickUp">
                                    Pick Up
                                </label>
                            </div>
                            <div class="form-check m-0 col-6">
                                <input class="form-check-input" type="radio" name="sucursal-pickup" id="checkSucursal">
                                <label class="form-check-label" for="checkSucursal">
                                    Sucursal
                                </label>
                            </div>
                        </div>
                        <div id="direccionOrigen" class="form-group form-floating col-12 mb-3">
                            <select name="dirOrigen" id="dirOrigen" data-bs-toggle="tooltipCla" data-bs-title="El nombre de la empresa que realiza el envío o si lo realizás vos, tu nombre y apellido" class="form-select">
                                <option value="-1">-</option>
                                @foreach ($dirCompletaGrupo as $i => $d)
                                <option id="{{ $cpGrupo[$i] }}" value="{{ $d }}">{{ $d }}</option>
                                @endforeach
                            </select>
                            <label for="dirOrigen" class="fs-correo-ne">Dirección de origen</label>
                        </div>
                        <div id="selectSucursalProvOrigen" class="form-floating col-12 mb-3 d-none">
                                <select name="sucursalProvinciaOrigen" id="sucursalProvinciaOrigen" data-bs-toggle="tooltipCla" data-bs-title="Elegí la provincia y luego la localidad de la misma desde donde enviás" class="form-select" required>
                                @if(isset($sucursal_usuario))

                                    @if (!empty($sucursal_usuario) && is_array($sucursal_usuario))
                                        <option value="-1">-</option>

                                        @foreach ($provincias as $provincia) 
                                            <option value="{{ $provincia['codigo'] }}"
                                            @if ($provincia['codigo'] == $sucursal_usuario['codProvincia'])
                                                selected
                                            @endif
                                             >
                                            {{ $provincia['nombre'] }}
                                            </option>
                                         @endforeach
                                    @else
                                    <option value="-1">-</option>
                                    @foreach ($provincias as $provincia)
                                    <option value="{{ $provincia['codigo'] }}">{{ $provincia['nombre'] }}</option>
                                    @endforeach
                                    @endif
                                @else
                                <option value="-1">-</option>
                                    @foreach ($provincias as $provincia)
                                    <option value="{{ $provincia['codigo'] }}">{{ $provincia['nombre'] }}</option>
                                    @endforeach
                                @endif
                                </select>
                                <label for="sucursalProvinciaOrigen" class="fs-correo-ne">Provincia</label>
                            </div>
                        <div id="selectSucursalOrigen" class="form-floating col-12 mb-3 d-none">
                            <select name="sucursalOrigen" id="sucursalOrigen" data-bs-toggle="tooltipCla" data-bs-title="Marcaste que llevás el paquete a la sucursal, ahora podés indicar a cuál." class="form-select" required>
                                <option value="-1">-</option>
                            </select>
                            <label for="sucursalOrigen" class="fs-correo-ne">Sucursal de origen</label>
                        </div>
                    </div>
                    <!-- columna 2 -->
                    <div id="columnaMapCorreo" class="col-12 col-lg-6 d-none">
                        <div id="mapSuc"></div>
                    </div>
                    <div id="errorOrigen" class="d-none">
                        <small class="text-danger fw-semibold">* Campo obligatorio</small>
                    </div>
                </div>

                <!-- envios masivos fulfillment  -->
                <div id="cargaDatos" class="row justify-content-start pt-4 tipoFuenteGeneral">
                    <div class="espacio col-12 mb-3">
                        <h5 class="fw-semibold" style="font-family:'Gilroy-Semibold'">Cargá tu envío en 2 pasos</h5>
                    </div>
                    <div class="espacio mb-3">
                        <h6 class="mb-3 paso"><strong class="pasoStrong">Paso 1 - </strong>Descargá la plantilla e ingresa tus envíos.</h6>
                        <div class="mb-1">
                            <a style="color: #152663;" href="{{ asset('/files/Plantilla_Carga_Masiva_Fulfillment.csv') }}" target="_blank" class="fuente-em text-decoration-none"><img class="download-img-em me-1" src="{{ asset('mcr/img/download.png') }}" alt=""> Plantilla de datos</a>
                        </div>
                        <div class="mb-1">
                            <a style="color: #152663;" style="color:#5C6892;" href="{{ asset('/files/codigos_sucursales_y_provincias_MiCorreo.xlsx') }}" target="_blank" class="fuente-em text-decoration-none"><img class="download-img-em me-1" src="{{ asset('mcr/img/download.png') }}" alt=""> Códigos de provincias y sucursales </a>
                            <small class="text-muted fechaActualizacion ms-2"> Última actualización: 01/08/25</small>
                        </div>
                        <div style="color:red;" class="mb-1">
                            <a style="color: #152663;" href="{{ asset('/files/carga_masiva_fulfillment_ejemplos_e_instrucciones.xlsx') }}" target="_blank" class="fuente-em text-decoration-none"><img class="download-img-em me-1" src="{{ asset('mcr/img/download.png') }}" alt=""> Instructivo y ejemplo de carga de datos</a>
                        </div>
                    </div>
                    <!-- FORM -->
                    <form style="padding: 0 10px !important;" id="formExcelFile" name="formExcelFile" action="{{ url('/fulfillment/processFile') }}" class="form-horizontal" method="post" enctype="multipart/form-data">
                        {{ csrf_field() }}

                        <input type="hidden" name="origen_nombre" id="origen_nombre">
                        <input type="hidden" name="origen_provincia" id="origen_provincia">
                        <input type="hidden" name="origen_sucu" id="origen_sucu">
                        {{-- <input type="hidden" name="check_pickup" id="check_pickup" value="{{ ($_tienePickUp) ? 'si' : 'no' }}"> --}}
                        <input type="hidden" name="cant_envios" id="cant_envios">
                        @permission('pedidos')
                        <input type="hidden" name="pp" id="pp" value="1">
                        @endpermission

                        <div class="dvSteps my-3" id="step3">
                           <h6 class="paso">
                               <strong class="pasoStrong">Paso 2 - </strong> Subí la plantilla anterior con tus envíos <span class="spSteps"></span>
                           </h6>

                            <div class="row justify-content-start align-items-center mt-3">
                                <div class="col-6 col-lg-4 col-xl-3">
                                    <a style="width:124px; height:44px;" href="" type="button" class="btn btn-correo-secondary" onclick="document.getElementById('btnsubir').click();return false;" id="btnsubir2">
                                        Subir
                                    </a>
                                </div>
                                <div class="col-6 p-0">
                                    <div class="d-flex justify-content-center dropzone p-2 border border-2" id="dropzone" style="border-style: dotted !important;">
                                        o arrastrá el archivo aquí
                                        <input type="file" class="dropzone-input" name="import_file" id="btnsubir" style="display: none;" />
                                    </div>
                                </div>
                            </div>
                            <div id="mostraArchivo" style="margin-top: 1rem;display: none;">
                                <p style="font-style: italic;color: #0E2889;margin:0 1rem 0 0;" id="fileName"> </p>
                                <a style="color:var(--bs-body-color); text-decoration:none" href="javascript:void(0);" onclick="handleModalEnviosMasivos('delete')"> Eliminar </a>
                            </div>
                        </div>
                    </form>
                    <div id="errorCarga" class="d-none">
                        <small class="text-danger fw-semibold">* Campo obligatorio <br /> Debe subir un archivo para continuar</small>
                    </div>
                </div>
                <div class="col-12">
                    <div id="cargaError" class="alert alert-danger d-none" role="alert">
                        <small class="text-danger"></small>
                    </div>
                    <div id="cargaCorrecta" class="alert alert-success d-none" role="alert">
                        <small class="text-success"></small>
                    </div>
                </div>
            </div>
        </div>

        <div id="resumenMobile" class="col-12 col-md-6 resumen ">
            @include('fulfillment.carga_masiva.resumen')

        </div>

        <div class="col-12 col-md-6 px-1 px-5" id="botonesForm">
                <div class="col-12 row justify-content-center ">
                    <div class="col-3 col-md-6 text-start pt-1 ">
                        <a href="{{ url('/message-home') }}" class="btn-ne-c fw-semibold">Cancelar</a>
                    </div>
                    <div class="col-9 col-md-6 text-end ">
                        <button id='next' class="btn-ne-s fw-semibold">Guardar</button>
                    </div>
                </div>
        </div >
        <div class="col-12 col-md-6 1 px-5 ">
            <div class="botonPagar "  >
               
            <form id="formPagar" name="formPagar" action="{{ url('/fulfillment/misEnviosMasivosFulfillmentCheckout') }}" method="post">
            {{-- <form id="formPagar" name="formPagar"  method="post" onsubmit="return false;" >--}}
                            {{ csrf_field() }}
                            <input type="hidden" id="id_envios" name="id_envios" value="">
                            <button type="button" id="pagar" class="col-12 fw-semibold btn-pagar-d" 
                            onclick="handlePagarBtn()" 
                            disabled>Pagar</button>
                        </form>
            </div>
        </div >
    </div>
    <div class="modal fade rounded p-3" id="envios-masivos-modal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 25px;">
                <div class="modal-header justify-content-end border-0">
                </div>
                <div class="modal-body">
                    <div class="row mb-2 mt-3">
                        <div class="col-12 d-flex justify-content-center">
                            <h4 id="title-content-delete" class="text-center fw-bold d-none" style="color: #191919;">Eliminar archivo</h4>
                            <h4 id="title-content-replace" class="text-center fw-bold d-none" style="color: #191919;">Ya tenés un archivo cargado</h4>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-12 d-flex justify-content-center">
                            <input type="hidden" id="envios-masivos-modal-action"  name="envios-masivos-modal-action">
                            <p id="mensaje-content-delete" class="text-center d-none" style="color: #191919;">¿Seguro que deseas eliminar este envío?</p>
                            <p id="mensaje-content-replace" class="text-center d-none" style="color: #191919;">¿Deseás reemplazarlo?</p>
                        </div>
                    </div>
                </div>
                <div class="modal-footer justify-content-center border-0">
                    <div class="row mb-3">
                        <div class="col-12 d-flex justify-content-center">
                            <div class="form-group">
                                <button type="button" id="btnModalCancel" class="btn btn-correo-secondary" data-bs-dismiss="modal">
                                    Cancelar
                                </button>
                                <button type="button" id="btnModalConfirm" class="btn btn-correo-primary">
                                    Confirmar
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@include('modals_containers',['fade' => 'fade','size' => 'modal-lg'])
@include('mcr.footer2')
@endsection
@section('js')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script src="{{ asset('js/fulfillment/nuevo_envio/nuevo_envio.js') }}?v={{ filemtime(public_path('js/fulfillment/nuevo_envio/nuevo_envio.js')) }}"></script>

@endsection