@extends('mcr.menu_completo')
@section('contenido_pagina')
{{-- @php
        $date = date('YmdHis');
    @endphp --}}
<script src="{{ asset('js/datelang_bootstrap.js') }}"></script>
<link rel="stylesheet" href="{{ asset('mcr/css/estilos-inputs-pill.css') }}">

<script type="text/javascript" src="{{ asset('js/jquery.mask.js') }}"></script>

<div class=" container-fluid bg-correo-very-ligth-grey px-5">
    <div class="row justify-content-center ">
        <div class="col-12 mx-5 ">
            <div>
                <h3 class="fw-semibold mt-3">Asistencia</h3>
            </div>
            <div class="pt-2">
                <h5 class="gilroy-medium mb-0">{{ $RAZON_SOCIAL }}</h5>
                <div class="col-md-12" style="font-size: 18px;">
                    <h6>N° Cliente: {{ $NRO_CLIENTE }}</h6>
                </div>
            </div>
            <div class="mt-4 px-1">
                <ul class="nav nav-tabs" id="myTab" role="tablist">
                    <li class="nav-item col-xs-3" id="li_capacitaciones" role="presentation">
                        <a id="carta-capacitaciones" class="nav-link active" data-bs-toggle="tab" href="#tab_capacitaciones" role="tab">
                            Capacitaciones
                        </a>
                    </li>
                    
                    <li class="nav-item col-xs-3" id="li_asistencia" role="presentation">
                        <a id="carta-asistencia" class="nav-link" data-bs-toggle="tab" href="#tab_asistencia" role="tab">
                            Asistencia
                        </a>
                    </li>
                </ul>
                <p><span></span></p>
                <!-- <p><span>Si tu consulta es por <strong>asistencia
                                tecnológica </strong>(inconvenientes con la impresora; con la lectora; acceso a
                            sistemas, etc.) envianos un mail a esta dirección: </span><a
                            href="mailto:soportetecnicofranquicias@correoargentino.com.ar" rel="noreferrer noopener"
                            target="_blank"
                            title="mailto:soportetecnicofranquicias@correoargentino.com.ar"><span><u>soportetecnicofranquicias@correoargentino.com.ar</u></span></a><span>,
                            aportando la siguiente información:</span></p>
                    <ul>
                        <li>Nombre y Apellido</li>
                        <li>NIS</li>
                        <li>Número de celular / WhatsApp</li>
                        <li>Breve descripción del problema</li>
                    </ul>

                    <p><span>Si necesitás <strong>asistencia operativa</strong> (condiciones de admisión, tratamiento y
                            entrega de los envíos), envianos un mail a esta dirección:
                        </span><a href="mailto:asistenciaoperativaredcomercial@correoargentino.com.ar"
                            rel="noreferrer noopener" target="_blank"
                            title="mailto:asistenciaoperativaredcomercial@correoargentino.com.ar"><span>
                                <u>asistenciaoperativaredcomercial@correoargentino.com.ar</u></span></a><span>, aportando la
                            siguiente información:</span></p>
                    <ul>
                        <li>Nombre y Apellido</li>
                        <li>NIS</li>
                        <li>Breve descripción del problema incluyendo datos relevantes para su análisis, como T&T y/o TN, de
                            corresponder y adjuntando también evidencias para la mejor compresión del caso</li>
                    </ul>
                    <p><span></span></p>
                    <p><span></span></p>
                    <p><span>Si tenés dudas con la <strong>facturación/cuentas a
                                pagar, etc.:</strong> por favor, ponete en contacto con el equipo comercial de tu
                            región.</span></p>
                    <p><span>Si necesitás asistencia con el <strong>servicio de
                                transporte:</strong> por favor, ponete en contacto con el equipo comercial de tu
                            región.</span></p>
                    <p><span>Si tenes dudas con el uso de la plataforma MiCorreo, te compartimos
                            nuestro canal de contacto: </span><a href="mailto:atencionclientemedio@correoargentino.com.ar"
                            rel="noreferrer noopener" target="_blank"
                            title="mailto:atencionclientemedio@correoargentino.com.ar"><span><u>atencionclientemedio@correoargentino.com.ar</u></span></a>
                    </p> -->
                <!-- <p><span>En caso de algún inconveniente comunicarse con </span><a
                        href="mailto:atencionfranquicias@correoargentino.com.ar" rel="noreferrer noopener"
                        target="_blank"
                        title="mailto:atencionfranquicias@correoargentino.com.ar"><span><u>atencionfranquicias@correoargentino.com.ar</u></span></a> -->

                <div class="tab-content mt-3">

                    <div class="tab-pane fade " id="tab_asistencia" role="tabpanel">
                        @include('franquicias.capacitaciones_y_asistencia.asistencia')
                    </div>

                    <div class="tab-pane fade show active" id="tab_capacitaciones" role="tabpanel">
                        @include('franquicias.capacitaciones_y_asistencia.capacitaciones')
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>




@include('chatbot')
@include('mcr.footer2')
@include('modals_containers',['fade' => 'fade','size' => 'modal-lg'])

@endsection