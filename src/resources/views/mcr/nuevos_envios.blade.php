{{--@extends('mcr.base')--}}
<!--19-04-2024 -->
{{--@section('body')--}}
{{--@include('mcr.menu_v1')--}}
@extends('mcr.menu_completo')

@section('contenido_pagina')
<!--link rel='stylesheet' href='https://unpkg.com/leaflet@1.8.0/dist/leaflet.css' crossorigin='' /-->
<style>
    #camposEntregaDomicilio {
        top: -40px;
        position: relative;
    }

    select#tipoEntrega {
        font-size: 14px;
    }

    select#medidasFrecuentes {
        font-size: 14px;
    }

    div#camposEntregaDomicilio select {
        font-size: 14px;
    }

    div#camposEntregaSucursal select {
        font-size: 14px;
    }

    #map {
        width: '100%';
        height: 250px;
        top: -2rem;
        height: 18rem;
    }

    #mapSuc {
        width: '100%';
        height: 250px;
        border-radius: 15px;
    }

    .botonDimensiones {
        width: 124px;
        height: 44px;
    }

    .tabenvios li#lienvio.visited::after {
        right: calc(59% - 25px);
        width: 30%;
    }

    .tabenvios li#lienvio::after {
        right: calc(57% - 25px);
        width: 33%;
    }

    .tabenvios li#lidestino::after {
        right: calc(22% - 25px);
        width: 35%;
    }

    .tabenvios li#lidestino.visited::after {
        right: calc(30% - 25px);
        width: 30%;
    }

    .botonPagar {
        margin-left: 9%;
        margin-right: 9%;
        padding-left: 0.3%;
        padding-right: 0.3%;
    }

    .alert-danger {
        border: none;
        font-family: 'Gilroy-Medium';
        --bs-alert-bg: #FFD0D0;
    }


    /* small{
        color: var(--color-correo-black);
    } */
    @media only screen and (min-width: 768px) {
        #verResumen {
            display: none
        }
    }

    @media only screen and (max-width: 768px) {
        #resumenMobile {
            display: none;
        }

        #resumenMobile.mostrar {
            display: block;
        }

        button#next {
            margin-top: 10px;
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

        #cancelarButton {
            margin-top: 10px;
        }

        #contenedorPagina {
            margin-bottom: 100px;
        }

        button#pagar[disabled] {
            display: none !important;
        }
    }

    @media only screen and (min-width: 768px) and (max-width: 1268px) {
        #next {
            margin-top: 10px;
        }

        #cancelarButton {
            margin-top: 10px;
        }
    }

    .form-group.form-floating .form-control:not(:placeholder-shown)+label,
    .form-group.form-floating .form-control.focused+label,
    .form-group.form-floating .form-control:focus+label,
    .form-group.form-floating .form-select:focus~label {
        background-image: linear-gradient(to bottom, #fafafa 55%, white 45%);
    }

    .form-floating>.form-select~label {
        background-image: linear-gradient(to bottom, #fafafa 55%, white 45%);

    }
</style>
{{-- <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" /> --}}
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css"
    integrity="sha512-xodZBNTC5n17Xt2atTPuE1HxjVMSvLVW9ocqUKLsCC5CXdbqCmblAshOMAS6/keqq/sMZMZ19scR4PsZChSR7A=="
    crossorigin="" />
<script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"
    integrity="sha512-XQoYMqMTK8LvdxXYG3nZ448hOEQiglfqkJs1NOQV44cWnUrBc8PkAOcXy20w0vlaXaVUearIOBhiXZ5V3ynxwA=="
    crossorigin=""></script>
<link rel="stylesheet" href="{{ asset('mcr/css/estilos-inputs.css') }}">

<!-- <script src="{{ asset('js/nuevos_envios.js') }}"></script> -->

<div class="container-fluid bg-correo-very-light-grey">
    <div>
        <input type="hidden" id="uid" value="{{ $usuario->id }}">
        <input type="hidden" id="estadoControl" value="1">
        <input type="hidden" id="estadoControlDestino" value="0">
        <input type="hidden" id="cp_origen" value="{{ $cpGrupo[0] }}">
        <input type="hidden" id="cod-sap" value="">
        <input type="hidden" id="idCliente" value="{{ $idCliente }}">
        <input type="hidden" id="codigoProO" value="{{ $provincia_origen }}">
        <input type="hidden" id="CP" value="0">
        <input type="hidden" id="EP" value="0">
        <input type="hidden" id="UP" value="0">
        <input type="hidden" id="limitePrecio" name="limitePrecio" value="6">
        <input type="hidden" id="limitePrecioSwap" name="limitePrecioSwap" value="6">
        <input type="hidden" id="maximo_altura" name="maximo_altura" value="{{$maximo_altura}}">
        <input type="hidden" id="maximo_ancho" name="maximo_ancho" value="{{$maximo_ancho}}">
        <input type="hidden" id="maximo_largo" name="maximo_largo" value="{{$maximo_largo}}">
        <input type="hidden" id="maximo_laa" name="maximo_laa" value="{{$maximo_laa}}">
        <input type="hidden" id="estadoAyuda" name="estadoAyuda" value="0">
        <input type="hidden" id="estadoEnvio" name="estadoEnvio" value="0">
        <input type="hidden" id="pesoMaximoPermitido" name="pesoMaximoPermitido" value="{{ $pesoMaximoPermitido }}">
        <input type="hidden" id="puedePagar" name="puedePagar" value="{{ $puedePagar }}">
        <input type="hidden" id="flagCla" name="flagCla" value="{{ isset($flagCla) ? $flagCla : 'n' }}">
        <input type="hidden" id="estDD" name="estDD" value="0">
        <input type="hidden" id="estDD2" name="estDD2" value="0">

        <input type="hidden" id="tieneSucursalCabecera" name="tieneSucursalCabecera" value="{{$sucursal_origen}}">

        @permission('pedidos')
        <input type="hidden" id="pp" name="pp" value="1">
        @endpermission
    </div>
    <div id='dataSet'>
        {{ csrf_field() }}
        <input type="hidden" id="flagF5" name="flagF5" value="{{ $flagF5 }}">
        <input type="hidden" id='envio-provincia-adicional' name="envio-provincia-adicional" value="">
        <input type="hidden" id='origen_nombre' name="origen_nombre" value="">
        <input type="hidden" id='origen_fantasia' name="origen_fantasia" value="">
        <input type="hidden" id='origen_mail' name="origen_mail" value="">
        <input type="hidden" id='input_origen_provincia' name="input_origen_provincia" value="">
        <input type="hidden" id='input_origen_sucursal' name="input_origen_sucursal" value="">
        <input type="hidden" id='cpOrigenSucu' name="cpOrigenSucu" value="">
        <input type="hidden" id='origenPickup' name="origenPickup" value="">
        <input type="hidden" id="remitente_localidad" name="remitente_localidad" value="">
        <input type="hidden" id="remitente_provincia" name="remitente_provincia" value="">
        <input type="hidden" id="remitente_cp" name="remitente_cp" value="">
        <input type="hidden" id="origen_observaciones" name="origen_observaciones" value="">
        <input type="hidden" id="tipoDestino" name="tipoDestino" value="">
        <input type="hidden" id="destino_nombre" name="destino_nombre" value="">
        <input type="hidden" id="destino_provincia" name="destino_provincia" value="">
        <input type="hidden" id="retiraensucu" name="retiraensucu" value="">
        <input type="hidden" id="destino_sucursal" name="destino_sucursal" value="">
        <input type="hidden" id="cpDestiSucu" name="cpDestiSucu" value="">
        <input type="hidden" id="destino_lockers" name="destino_lockers" value="">
        <input type="hidden" id="destino_localidad" name="destino_localidad" value="">
        <input type="hidden" id="destino_direccion" name="destino_direccion" value="">
        <input type="hidden" id="destino_calle" name="destino_calle" value="">
        <input type="hidden" id="destino_altura" name="destino_altura" value="">
        <input type="hidden" id="destino_piso" name="destino_piso" value="">
        <input type="hidden" id="destino_departamento" name="destino_departamento" value="">
        <input type="hidden" id="destino_observaciones" name="destino_observaciones" value="">
        <input type="hidden" id="destino_cp" name="destino_cp" value="">
        <input type="hidden" id="destino_cod_area" name="destino_cod_area" value="">
        <input type="hidden" id="destino_telefono" name="destino_telefono" value="">
        <input type="hidden" id="destino_cod_area_celular" name="destino_cod_area_celular" value="">
        <input type="hidden" id="destino_celular" name="destino_celular" value="">
        <input type="hidden" id="destino_mail" name="destino_mail" value="">
        <input type="hidden" id="postalOrigen" name="postalOrigen" value="">
        <input type="hidden" id="postalDestino" name="postalDestino" value="">
        <input type="hidden" id="val_destino" name="val_destino" value="">
        <input type="hidden" id="tipo_producto" name="tipo_producto" value="">
        <input type="hidden" id="pesoDS" name="peso" value="">
        <input type="hidden" id="largoDS" name="largo" value="">
        <input type="hidden" id="anchoDS" name="ancho" value="">
        <input type="hidden" id="alturaDS" name="altura" value="">
        <input type="hidden" id="valorDS" name="valor" value="">
        <input type="hidden" id="tienePickUp" name="_tienePickUp" value="{{ $_tienePickUp }}">
        <input type="hidden" id="check_pickup" name="check_pickup" value="{{ ($_tienePickUp) ? 'si' : 'no' }}">
        <input type="hidden" id="pickupPadre" name="pickupPadre" value="{{ $pickupPadre }}">
        <input type="hidden" id="nrOfer" name="nrOfer" value="">
    </div>
    <div id="coordenadasSucursales">
        @if(isset($suCoordenadas))
        @foreach ($suCoordenadas as $k)
        <input type="hidden" id="{{ $k->codigoSucursal }}" value="{{ $k->latitud . ',' .$k->longitud }}">
        @endforeach
        @endif
    </div>
    <div id="prin" class="row justify-content-center ">
        <div class="col-12 col-md-6 px-1 px-5 carga ">
            <div>
                <h3 class="mt-3">Nuevo envío | Paquetería </h3>
            </div>
            <div id="claEn" class="">
                <div class="">
                    <div class="col-12 col-lg-4 col-md-8 row justify-content-start ms-0 ms-md-1" style="border-bottom: 3px solid #FFCE00;">
                        <button id="envioIndividual" class="btn-ne col-6 nav-link">Individual</button>
                        <a href="{{ url('/enviosMasivos') }}" class="btn-ne-n col-6 nav-link">Masivo</a>
                    </div>
                    <div class="d-block d-md-none mt-3 ">
                        <div class="col-12">
                            <ul id="ulenvios" class="nav nav-tabs justify-content-around tabenvios m-0 mb-3" role="tablist" tabindex="-1">
                                <li id="lienvio" role="presentation" class="active lienvios" onclick="$('#ediOri').click();">
                                    <a id="envio" href="#panel1" aria-controls="panel1" role="tab" data-bs-toggle="tab" class="botontabsel botonLi1">
                                        <i id="iconop1" class="bi bi-circle-fill"></i>
                                        <!-- <p>Origen</p> -->
                                    </a>
                                </li>
                                <li id="lidestino" role="presentation" class="lienvios " onclick="$('#ediPaq').click();">
                                    <a id="destino" href="#panel2" aria-controls="panel2" role="tab" data-bs-toggle="tab" class="botontab botontab-estadoinicial botonLi2">
                                        <i id="iconop2" class="bi bi-circle"></i>
                                        <!-- <p>Destino</p> -->
                                    </a>
                                </li>
                                <li id="liproducto" role="presentation" class="lienvios " onclick="$('#ediDes').click();">
                                    <a id="producto" href="#panel3" aria-controls="panel3" role="tab" data-bs-toggle="tab" class="botontab botontab-estadoinicial botonLi3">
                                        <i id="iconop3" class="bi bi-circle"></i>
                                        <!-- <p>Paquete</p> -->
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- nuevos envios  -->
                <div id="ne" class="">

                    <!--  origen  -->
                    <div id="origen" class="row justify-content-start d-none">
                        <div class="col-12 my-3 mt-3">
                            <span class="ps-1 gilroy-medium">Origen</span>
                            <!-- <i id="help2" class="ps-4 bi bi-question-circle-fill"></i> -->
                        </div>
                        <!-- columna 1 -->
                        <div class="col-12 col-lg-6 ">
                            <div class="form-group form-floating col-12 mb-2">
                                <input type="text" id="inputOrigen" name="inputOrigen" data-bs-toggle="tooltipCla" data-bs-title="El nombre de la empresa que realiza el envío o si lo realizás vos, tu nombre y apellido" value="{{$origen_nombre}}" placeholder="Nombre y apellido / Razón social" class="form-control" required>
                                <label for="inputOrigen" class="fs-correo-ne">Nombre y apellido / Razón social</label>
                            </div>
                            <div class="col-12 d-flex justify-content-center mb-2">
                                <div class="form-check  col-6">
                                    <input class="form-check-input" type="radio" name="sucursal-pickup" id="checkPickUp" checked>
                                    <label class="form-check-label gilroy-medium" style="font-size: 14px;" for="checkPickUp">
                                        Pick Up
                                    </label>
                                </div>
                                <div class="form-check  col-6">
                                    <input class="form-check-input" type="radio" name="sucursal-pickup" id="checkSucursal">
                                    <label class="form-check-label gilroy-medium" style="font-size: 14px;" for="checkSucursal">
                                        Sucursal
                                    </label>
                                </div>
                            </div>

                            <div id="direccionOrigen" class="form-group form-floating col-12 mb-3">
                                <select name="dirOrigen" id="dirOrigen" data-bs-toggle="tooltipCla" data-bs-title="El nombre de la empresa que realiza el envío o si lo realizás vos, tu nombre y apellido" class="form-select" required>
                                    <option value="-1">-</option>
                                    @foreach ($dirCompletaGrupo as $i => $d)
                                    <option id="{{ $cpGrupo[$i] }}" value="{{ $d }}">{{ $d }}</option>
                                    {{-- <script>cargarDOR();</script> --}}
                                    @endforeach
                                </select>
                                <label for="dirOrigen" class="fs-correo-ne">Dirección de origen</label>
                            </div>

                            <div id="selectSucursalProvOrigen" class="form-group form-floating col-12 mb-3 d-none">
                                <select name="sucursalProvinciaOrigen" id="sucursalProvinciaOrigen" data-bs-toggle="tooltipCla" data-bs-title="Elegí la provincia y luego la localidad de la misma desde donde enviás" class="form-select" required>
                                    @if(isset($sucursal_usuario))

                                    @if (!empty($sucursal_usuario) && is_array($sucursal_usuario))
                                    <option value="-1">-</option>

                                    @foreach ($provincias as $provincia)
                                    <option value="{{ $provincia['codigo'] }}"
                                        @if ($provincia['codigo']==$sucursal_usuario['codProvincia'])
                                        selected
                                        @endif>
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

                            <div id="selectSucursalOrigen" class="form-group form-floating col-12 mb-3 d-none">
                                <select name="sucursalOrigen" id="sucursalOrigen" data-bs-toggle="tooltipCla" data-bs-title="Marcaste que llevás el paquete a la sucursal, ahora podés indicar a cuál." class="form-select" required>
                                    <option value="-1">-</option>
                                </select>
                                <label for="sucursalOrigen" class="fs-correo-ne">Sucursal de origen</label>
                            </div>
                            <div id="recordarSucursal" class="col-12 d-none pb-2" style="font-size: 12px; font-family:'Gilroy-regular'; colo:#49454f;">
                                <input id="recordarSucursalCheckBox" type="checkbox">Utilizar esta sucursal para próximos envíos
                                <!-- <i id="help2" class="ps-4 bi bi-question-circle-fill"></i> -->
                            </div>
                        </div>
                        <!-- columna 2 -->
                        <div id="columnaMapCorreo" class="col-12 col-lg-6 d-none">
                            <div id="mapSuc"></div>
                        </div>
                        <div id="nf2" class="d-none">
                            <small class="text-danger fw-semibold">* Campo obligatorio</small>
                        </div>
                        <!-- <div id="recordarSucursal" class="col-12 d-none" style="font-size: 12px; font-family:'Gilroy-regular'; colo:#49454f;">
                        <input id="recordarSucursalCheckBox" type="checkbox"> Quiero utilizar esta sucursal para próximos envíos
                         </div>   -->
                        <small class="text-success fw-semibold"> {{$estadoPickup}}</small>
                    </div>
                    <!-- <div id="recodarSucursal" class="col-12 col-lg-6 d-none">
                            <input type="checkbox"> Quiero utilizar esta sucursal para próximos envíos
                        </div> -->
                    <div id="medidasPaquete" class=" row justify-content-start ">
                        <!-- inicio medidas del paquete  -->
                        <div class="col-12 my-2 mt-3">
                            <span class="ps-1 gilroy-medium">Medidas del paquete (cm)</span>
                            <i id="help1" class="ps-4 bi bi-question-circle-fill d-none"></i>
                        </div>
                        <div class="col-12 text-start mb-2 ">
                            <div class="form-group form-floating col-12 col-lg-6 ">
                                <select name="" id="medidasFrecuentes" data-bs-toggle="tooltipCla" data-bs-title="Medidas frecuentes" class="form-select">
                                    <option value="-1">-</option>
                                    @foreach($medidasFrecuentes as $m)
                                    @if($m->PRE == 'y')
                                    <option value="{{ $m->ID }}" selected>{{ $m->ALIAS }}</option>
                                    @else
                                    <option value="{{ $m->ID }}">{{ $m->ALIAS }}</option>
                                    @endif
                                    @endforeach
                                </select>
                                <label for="medidasFrecuentes" class="fs-correo-ne">Medidas frecuentes</label>
                            </div>
                            <div id="contenidoMeFre" class="d-none">
                                @foreach ($medidasFrecuentes as $m)
                                <div id="{{ $m->ID }}">
                                    <input type="text" value="{{ $m->LA }}" class="mLA">
                                    <input type="text" value="{{ $m->AL }}" class="mAL">
                                    <input type="text" value="{{ $m->AN }}" class="mAN">
                                </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="col-12 text-start">
                            <div class="col-12 col-lg-6">
                                <div class="row justify-content-center">
                                    <div class="col-4 ">
                                        <div class="form-group form-floating m-0">
                                            <input type="text" id="largo" name="largo" data-bs-toggle="tooltipCla" data-bs-title="Largo en centímetros del paquete que enviás" class="form-control" placeholder="Largo" required>
                                            <label for="largo" class="fs-correo-ne">Largo</label>
                                        </div>
                                    </div>

                                    <div class="col-4 ">
                                        <div class="form-group form-floating m-0">
                                            <input type="text" id="ancho" name="ancho" data-bs-toggle="tooltipCla" data-bs-title="Ancho en centímetros del paquete que enviás" class="form-control" placeholder="Ancho" required>
                                            <label for="ancho" class="fs-correo-ne">Ancho</label>
                                        </div>
                                    </div>

                                    <div class="col-4">
                                        <div class="form-group form-floating m-0">
                                            <input type="text" id="alto" name="alto" data-bs-toggle="tooltipCla" data-bs-title="Altura en centímetros del paquete que envías" class="form-control" placeholder="Alto" required>
                                            <label for="alto" class="fs-correo-ne">Alto</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 text-start">
                            <div class='col-12 col-md-6 fs-correo-7 text-end'>
                                <button id="guardarMedidasF" tabindex="-1" class='btn text-decoration-none  gilroy-medium' style="font-size: 0.75rem;">Guardar medida</button>
                            </div>
                        </div>

                        <div class="col-12 text-start">
                            <div class="row">
                                <div class="col-12 col-lg-6 mb-2 pe-0">
                                    <div class="form-group form-floating">
                                        <input type="text" id="peso" name="peso" data-bs-toggle="tooltipCla" data-bs-title="Peso en kilogramos del paquete que enviás" placeholder="Peso (kg)" class="form-control" required>
                                        <label for="peso" class="fs-correo-ne">Peso (kg)</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row">

                                <div class="col-12 col-lg-6 mb-2 pe-0">
                                    <div class="form-group form-floating">
                                        <input type="text" id="valorContenido" name="valorContenido" data-bs-toggle="tooltipCla" data-bs-title="Qué valor monetario en moneda o mercancía declarás que estás enviando en tu paquete. NO CONSTITUYE UN SEGURO" placeholder="Valor del contenido ($)" class="form-control" required>
                                        <label for="valorContenido" class="fs-correo-ne">Valor del contenido ($)</label>
                                    </div>
                                    <div>
                                        <small class="text-muted" style="font-size: 12px;">No constituye un seguro</small>
                                    </div>
                                    <div id="nf1" class="d-none">
                                        <small class="text-danger fw-semibold">* Campo obligatorio</small>
                                    </div>
                                    <div id="nf_maximo_medidas" class="alert alert-danger d-none" role="alert">
                                        <small style="color: var(--color-correo-black);"></small>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                    <!--  Destino  -->
                    <div id="eDestino" class=" col-12 row jsutify-content-center d-none">
                        <div class="col-6 text-start mt-3 mb-2">
                            <span class="ps-1 gilroy-medium">Destino</span>
                        </div>
                        <div class="col-6 text-end mt-2 mb-2">
                            <input type="text" id="nroOpcional" name="nroOpcional" data-bs-toggle="tooltipCla" data-bs-title="Número de orden (opcional)" class="input-nro-orden col-12 col-xl-9 col-xxl-6" style="font-size:14px;" placeholder="N° de orden (opcional)">
                        </div>
                        <!-- columna 1 -->
                        <div class="col-12 col-lg-6">
                            <div class="row">
                                <div class="col-12 mb-2">
                                    <div class="form-group form-floating ">
                                        <select name="tipoEntrega" id="tipoEntrega" data-bs-toggle="tooltipCla" data-bs-title="Tipo de entrega" class="form-select" required>
                                            <option value="-1" selected>-</option>
                                            <option value="domicilio">Entrega en Domicilio</option>
                                            <option value="sucursal">Entrega en Sucursal</option>
                                        </select>
                                        <label for="tipoEntrega" class="fs-correo-ne">Tipo de entrega</label>
                                    </div>
                                </div>
                            </div>
                            <!----------------------------------------------------------------------------------------->
                            <div id="camposEntregaSucursal">
                                <!--  nombre apellido | razon social 2 envios -->
                                <div class="row">
                                    <div class="col-12 mb-2">
                                        <div id="nars2D2" class="form-group form-floating datosEntrega2 d-none">
                                            <input type="text" id="nars2" name="nars2" data-bs-toggle="tooltipCla" data-bs-title="Nombre de la empresa que recibirá el paquete o el nombre y apellido de la persona que lo hará" placeholder="Nombre y apellido / Razón social" class="form-control" required>
                                            <label for="nars2" class="fs-correo-ne">Nombre y apellido / Razón social</label>
                                        </div>
                                    </div>
                                </div>
                                <!--  provincia 2 -->
                                <div class="row">
                                    <div class="col-12 mb-2">
                                        <div id="provincia2D2" class="form-group form-floating datosEntrega2 d-none">
                                            <select name="provincia2" id="provincia2" data-bs-toggle="tooltipCla" data-bs-title="Provincia a la que enviás el paquete" class="form-select" required>
                                                <option value="-1" selected>-</option>
                                                @foreach ($provincias as $provincia)
                                                <option value="{{ $provincia['codigo'] }}">{{ $provincia['nombre'] }}</option>
                                                @endforeach
                                            </select>
                                            <label for="provincia2" class="fs-correo-ne">Provincia</label>
                                        </div>
                                    </div>
                                </div>
                                <!-- sucursal destino  -->
                                <div class="row">
                                    <div class="col-12 mb-2">
                                        <div id="sucursalDestino2D2" class="form-group form-floating datosEntrega2 d-none">
                                            <select name="sucursalDestino2" id="sucursalDestino2" data-bs-toggle="tooltipCla" data-bs-title="Como has marcado «Sucursal de destino» debés elegir aquí qué sucursal" class="form-select" required>
                                                <option value="-1" selected>-</option>
                                            </select>
                                            <label for="sucursalDestino2" class="fs-correo-ne">Sucursal de destino</label>
                                        </div>
                                    </div>
                                </div>
                                <!--  correo electronico 2  -->
                                <div class="row">
                                    <div class="col-12 mb-2">
                                        <div id="correoElectronico2D2" class="form-group form-floating datosEntrega2 d-none">
                                            <input type="email" id="correoElectronico2" name="correoElectronico2" data-bs-toggle="tooltipCla" data-bs-title="Correo electrónico de la empresa o persona a la que va dirigido el paquete" value="" placeholder="Correo electrónico" class="form-control" required>
                                            <label for="correoElectronico2" class="fs-correo-ne">Correo electrónico</label>
                                        </div>
                                    </div>
                                </div>
                                <!--  celular 2 -->
                                <div class="row">
                                    <div class="col-12 mb-2">
                                        <div class="row">
                                            <!-- cód. área -->
                                            <div class="col-6">
                                                <div id="codArea2D2" class="form-group form-floating datosEntrega2 d-none">
                                                    <input type="text" id="codAreaPaqSuc" name="codAreaPaqSuc" maxlength="4" minlength="2" data-bs-toggle="tooltipCla" data-bs-title="Código de área del celular de la empresa o persona a la que va dirigido el paquete" placeholder="Cód. Área (sin 0)" class="form-control" required>
                                                    <label for="codAreaPaqSuc" class="fs-correo-ne">Cód. Área (sin 0)</label>
                                                </div>
                                            </div>
                                            <!-- número -->
                                            <div class="col-6">
                                                <div id="celular2D2" class="form-group form-floating datosEntrega2 d-none">
                                                    <input type="text" id="celularPaqSuc" name="celularPaqSuc" maxlength="8" minlength="6" data-bs-toggle="tooltipCla" data-bs-title="Número de teléfono celular de la empresa o persona a la que va dirigido el paquete" placeholder="Celular (sin 15)" class="form-control" required>
                                                    <label for="celularPaqSuc" class="fs-correo-ne">Celular (sin 15)</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div id="camposEntregaDomicilio">
                                <!--  nombre apellido | razon social  -->
                                <div class="row">
                                    <div class="col-12 mb-2">
                                        <div id="narsD" class="form-group form-floating  datosEntrega2 d-none">
                                            <input type="text" id="nars" name="nars" data-bs-toggle="tooltipCla" data-bs-title="Nombre de la empresa que recibirá el paquete o el nombre y apellido de la persona que lo hará" placeholder="Nombre y apellido / Razón social" class="form-control" required>
                                            <label for="nars" class="fs-correo-ne">Nombre y apellido / Razón social</label>
                                        </div>
                                    </div>
                                </div>
                                <!--  provincia  -->
                                <div class="row">
                                    <div class="col-12 mb-2">
                                        <div id="provinciaD" class="form-group form-floating datosEntrega d-none">
                                            <select name="provincia" id="provincia" data-bs-toggle="tooltipCla" data-bs-title="Provincia a la que enviás el paquete" class="form-select" required>
                                                <option value="-1">-</option>
                                                @foreach ($provincias as $provincia)
                                                <option value="{{ $provincia['codigo'] }}">{{ $provincia['nombre'] }}</option>
                                                @endforeach
                                            </select>
                                            <label for="provincia" class="fs-correo-ne">Provincia</label>
                                        </div>
                                    </div>
                                </div>
                                <!--  localidad  -->
                                <div class="row">
                                    <div class="col-12 mb-2">
                                        <div id="localidadD" class="form-group form-floating datosEntrega d-none">
                                            <input type="text" id="localidad" name="localidad" data-bs-toggle="tooltipCla" data-bs-title="Indicá la localidad a la cual va dirigido el paquete" placeholder="Localidad" class="form-control" required>
                                            <label for="localidad" class="fs-correo-ne">Localidad</label>
                                        </div>
                                    </div>
                                </div>
                                <!-- direccion (calle, altura, piso y dpto)  -->
                                <div class="row">
                                    <div class="col-12 mb-2">
                                        <div id="direCompletaD" class="form-group form-floating datosEntrega d-none">
                                            <input type="text" id="direCompleta" name="direCompleta" data-bs-toggle="tooltipCla" data-bs-title="Dirección de la empresa a la que se le envía o de quién recibe" placeholder="Dirección (calle, altura, piso&#10; y dpto.)" class="form-control" required>
                                            <label for="direCompleta" class="fs-correo-ne">Dirección (calle, altura, piso y dpto.)</label>
                                        </div>
                                    </div>
                                </div>
                                {{-- <!-- mapa  -->
                                <div id="mapD2" class="col-12 d-none">
                                    <div id='map'></div>
                                </div> --}}
                            </div>
                        </div>
                        <!-- columna 2  -->
                        <div class="col-12 col-lg-6 ">
                            <!--  cpa  -->
                            <div class="row">
                                <div class="col-12 mb-2">

                                    <div id="cpCpaD" class="form-group form-floating datosEntrega d-none">
                                        <input type="text" id="cpCpa" name="cpCpa" data-bs-toggle="tooltipCla" data-bs-title="Código postal del domicilio de destino del paquete consignado arriba. Solo los 4 números, por ejemplo: 1842 " placeholder="CP (CPA)" maxlength="4" class="form-control" required>
                                        <label for="cpCpa" class="fs-correo-ne">CP (CPA)</label>
                                    </div>
                                </div>
                            </div>
                            <!--  correo electronico  -->
                            <div class="row">
                                <div class="col-12 mb-2">
                                    <div id="correoElectronicoD" class="form-group form-floating datosEntrega d-none">
                                        <input type="email" id="correoElectronico" name="correoElectronico" data-bs-toggle="tooltipCla" data-bs-title="Correo electrónico de la empresa o persona a la que va dirigido el paquete" value="" placeholder="Correo electrónico" class="form-control" required>
                                        <label for="correoElectronico" class="fs-correo-ne">Correo electrónico</label>
                                    </div>
                                </div>
                            </div>
                            <!-- celular -->
                            <div class="row">
                                <div class="col-12 mb-2">
                                    <div class="row">
                                        <!-- cód. área -->
                                        <div class="col-6">
                                            <div id="codAreaD" class="form-group form-floating datosEntrega d-none">
                                                <input type="text" id="codAreaPaqDom" name="codAreaPaqDom" minlength="2" maxlength="4" data-bs-toggle="tooltipCla" data-bs-title="Código de área del celular de la empresa o persona a la que va dirigido el paquete" placeholder="Cód. Área" class="form-control" required>
                                                <label for="codAreaPaqDom" class="fs-correo-ne">Cód. Área (sin 0)</label>
                                            </div>
                                        </div>
                                        <!-- número -->
                                        <div class="col-6">
                                            <div id="celularD" class="form-group form-floating datosEntrega d-none">
                                                <input type="text" id="celularPaqDom" name="celularPaqDom" minlength="6" maxlength="10" data-bs-toggle="tooltipCla" data-bs-title="Número de teléfono celular de la empresa o persona a la que va dirigido el paquete" placeholder="Celular" class="form-control" required>
                                                <label for="celularPaqDom" class="fs-correo-ne">Celular (sin 15)</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- observaciones  -->
                            <div class="row">
                                <div class="col-12 mb-2">
                                    <div id="observacionesD" class="form-group form-floating datosEntrega d-none">
                                        <textarea class="form-control" data-bs-toggle="tooltipCla" data-bs-title="Observaciones que consideres necesarias acerca del domicilio de entrega" placeholder="Observacions (opcional)" id="observaciones" name="observaciones" style="height:88px !important; resize: none" maxlength="30"></textarea>
                                        <label for="observaciones" class="fs-correo-ne text-area">Observaciones (opcional)</label>
                                    </div>
                                </div>
                            </div>
                            {{-- <!----------------------------------------------------------------------------------------->
                            <!--  nombre apellido | razon social 2 envios -->
                            <div class="row">
                                <div class="col-12 mb-2">
                                    <div id="nars2D2" class="form-group form-floating datosEntrega2 d-none">
                                        <input type="text" id="nars2" name="nars2" data-bs-toggle="tooltipCla" data-bs-title="Nombre de la empresa que recibirá el paquete o el nombre y apellido de la persona que lo hará" placeholder="Nombre y apellido / Razón social" class="form-control" required>
                                        <label for="nars2" class="fs-correo-ne">Nombre y apellido / Razón social</label>
                                    </div>
                                </div>
                            </div>
                            <!--  provincia 2 -->
                            <div class="row">
                                <div class="col-12 mb-2">
                                    <div id="provincia2D2" class="form-group form-floating datosEntrega2 d-none">
                                        <select name="provincia2" id="provincia2" data-bs-toggle="tooltipCla" data-bs-title="Provincia a la que enviás el paquete" class="form-select" required>
                                            <option value="-1" selected>-</option>
                                            @foreach ($provincias as $provincia)
                                            <option value="{{ $provincia['codigo'] }}">{{ $provincia['nombre'] }}</option>
                            @endforeach
                            </select>
                            <label for="provincia2" class="fs-correo-ne">Provincia</label>
                        </div>
                    </div>
                </div>
                <!-- sucursal destino  -->
                <div class="row">
                    <div class="col-12 mb-2">
                        <div id="sucursalDestino2D2" class="form-group form-floating datosEntrega2 d-none">
                            <select name="sucursalDestino2" id="sucursalDestino2" data-bs-toggle="tooltipCla" data-bs-title="Como has marcado «Sucursal de destino» debés elegir aquí qué sucursal" class="form-select" required>
                                <option value="-1" selected>-</option>
                            </select>
                            <label for="sucursalDestino2" class="fs-correo-ne">Sucursal de destino</label>
                        </div>
                    </div>
                </div>

                <!--  correo electronico 2  -->
                <div class="row">
                    <div class="col-12 mb-2">
                        <div id="correoElectronico2D2" class="form-group form-floating datosEntrega2 d-none">
                            <input type="email" id="correoElectronico2" name="correoElectronico2" data-bs-toggle="tooltipCla" data-bs-title="Correo electrónico de la empresa o persona a la que va dirigido el paquete" value="" placeholder="Correo electrónico" class="form-control" required>
                            <label for="correoElectronico2" class="fs-correo-ne">Correo electrónico</label>
                        </div>
                    </div>
                </div>
                <!--  celular 2 -->
                <div class="row">
                    <div class="col-12 mb-2">
                        <div id="celular2D2" class="form-group form-floating datosEntrega2 d-none">
                            <input type="text" id="celular2" name="celular2" data-bs-toggle="tooltipCla" data-bs-title="Número de teléfono celular de la empresa o persona a la que va dirigido el paquete" placeholder="Celular" class="form-control">
                            <label for="celular2" class="fs-correo-ne">Celular (opcional)</label>
                        </div>
                    </div>
                </div> --}}
                <!-- mapa  -->

                <div id="mapD2" class="col-12 d-none">
                    <div id='map'></div>
                </div>

            </div>
            <div class="col-12">
                <div id="verifi-cpO-cp" class="alert alert-danger d-none" role="alert">
                    <small class="text-danger">El código postal no se corresponde con la provincia.</small>
                </div>
                <div id="verifi-ne-guardado" class="alert alert-success d-none" role="alert">
                    <small class="text-success">El envio se guardo correctamente.</small>
                </div>
                <div id="error-ne-guardado" class="alert alert-danger d-none" role="alert">
                    <small class="text-danger">Ocurrio un error al procesar su pedido, por favor intentelo nuevamente.</small>
                </div>
                <div id="nf_resumen_faltante" class="alert alert-danger d-none" role="alert">
                    <small class="text-danger"></small>
                </div>
            </div>
        </div>

        <!-- cantidad destinos  -->
        <div id="multipleDestinos" class="col-12 row jsutify-content-center d-none">
            <div class="col-6 text-start ">
                <span class="ps-1 fw-semibold">Destino 1</span>
            </div>
            <div class="col-6 text-end">
                <input type="text" class="input-nro-orden col-12 col-md-7" value="" placeholder="Número de orden (opcional)">
            </div>
            <!-- columna 1 -->
            <div class="col-12 col-md-6">
                <!-- tipoEntrega -->
                <div class="form-floating col-12  datosEntrega2 mb-2">
                    <select name="tipoEntrega" id="tipoEntrega2" class="form-select">
                        <option selected></option>
                        <option value="entregaDomicilio">Entrega a domicilio</option>
                        <option value="entregaSucursal">Entrega en sucursal</option>
                    </select>
                    <label for="tipoEntrega" class="fs-correo-ne">Tipo de entrega</label>
                </div>
                <div class="col-12">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d210486.1010369995!2d-58.927247320746375!3d-34.48144779308039!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x95bca48133f855c1%3A0x186b8771c3c27174!2sCorreo%20Argentino%20-%20Sucursal%20General%20Pacheco!5e0!3m2!1ses-419!2sar!4v1689879849874!5m2!1ses-419!2sar" width="100%" height="250" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
            <!-- columna 2  -->
            <div class="col-12 col-md-6 ">
            </div>
        </div>

        <!--  tipo de productos, paqar hoy , express, clasico  -->
        <div id="tipoProduc" class="col-12 row justify-content-center d-none mt-3 mb-4">
            <div class="col-12 col-lg-4 pb-3 pb-md-0 ps-5 ps-md-0">
                <input class="form-check-input HOY" type="radio" name="tipoProduc" value="UP" id="pqHoy" disabled>
                <label class="form-check-label" for="pqHoy" style="cursor: pointer;"><small class="text-muted gilroy-medium">PAQ.AR Hoy</small><br><small class="text-muted" style="font-size: 12px;">En el día*</small><br>
                    <small id="HOY" style="color: var(--color-correo-tertiary);" class="text-correo-bold d-none"></small>
                </label>
            </div>
            <div class="col-12 col-lg-4 pb-3 pb-md-0 ps-5 ps-md-0">
                <input class="form-check-input EXPRESO" type="radio" name="tipoProduc" value="EP" id="pqExpress" disabled>
                <label class="form-check-label" for="pqExpress" style="cursor: pointer;"><small class="text-muted gilroy-medium">PAQ.AR Expreso</small><br><small class="text-muted" style="font-size: 12px;">De 1 a 3 días hábiles*</small><br>
                    <small id="EXPRESO" style="color: var(--color-correo-tertiary);" class="text-correo-bold d-none"></small></label>
            </div>
            <div class="col-12 col-lg-4 pb-3 pb-md-0 ps-5 ps-md-0">
                <input class="form-check-input CLASICO" type="radio" name="tipoProduc" value="CP" id="pqClasic" disabled>
                <label class="form-check-label" for="pqClasic" style="cursor: pointer;"><small class="text-muted gilroy-medium">PAQ.AR Clásico</small><br><small class="text-muted" style="font-size: 12px;">De 2 a 5 días hábiles*</small><br>
                    <small id="CLASICO" style="color: var(--color-correo-tertiary);" class="text-correo-bold d-none"></small>
                </label>
            </div>
            <input type="hidden" id="producTi" value="-1">
        </div>
        <div id="nf3" class="d-none error-msg">
            <small class="text-danger fw-semibold">* Campo obligatorio</small>
        </div>
        <div id="mensajespaqueteria" class="d-none">
            <small class="text-danger fw-semibold"></small>
        </div>

        <!-- aca iva seccion siguiente, atras, y terminos -->
    </div>
</div>
<!-- envios masivos  -->
<div id="em" class="pt-4 d-none"></div>
</div>

<!--  resumen -->
<!-- p-0 pt-md-5 p-lg-5  mt-4  mt-md-0 mb-md-0 -->
<button type="button" id="verResumen" class="btn btn-correo-secondary" onclick="toggleResumen()">Ver resumen</button>
<div id="resumenMobile" class="col-12 col-md-6 resumen ">
    <div class="row justify-content-center  mx-3 mx-md-2 px-md-4" style="min-height: 100%;">
        <div id='infoRe' class="col-10 mt-4 px-0 px-md-2">
            <div class="border border-white bg-white  p-4 p-md-5  pt-4" style="min-height: 100%;">
                <div class="row d-none d-md-block">
                    <div class="col-12">
                        <ul id="ulenvios" class="nav nav-tabs justify-content-around tabenvios m-0 mb-3" role="tablist" tabindex="-1">
                            <li id="lienvio" role="presentation" class="active lienvios">
                                <a id="envio" href="#panel1" aria-controls="panel1" role="tab" data-bs-toggle="tab" class="botontabsel botonLi1" tabindex="-1">
                                    <i id="iconop1" class="bi bi-circle-fill"></i>
                                    <!-- <p>Origen</p> -->
                                </a>
                            </li>
                            <li id="lidestino" role="presentation" class="lienvios ">
                                <a id="destino" href="#panel2" aria-controls="panel2" role="tab" data-bs-toggle="tab" class="botontab botontab-estadoinicial botonLi2" tabindex="-1">
                                    <i id="iconop2" class="bi bi-circle"></i>
                                    <!-- <p>Destino</p> -->
                                </a>
                            </li>
                            <li id="liproducto" role="presentation" class="lienvios ">
                                <a id="producto" href="#panel3" aria-controls="panel3" role="tab" data-bs-toggle="tab" class="botontab botontab-estadoinicial botonLi3" tabindex="-1">
                                    <i id="iconop3" class="bi bi-circle"></i>
                                    <!-- <p>Paquete</p> -->
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="mb-3">
                    <h6 class="text-correo-semibold">Resumen </h6>
                </div>

                <!-- resumen origen  -->
                <div class="row justify-content-center mb-3">
                    <div class="col-8">
                        <span class="text-correo-semibold" style="font-size: 15px;">Origen</span>
                    </div>
                    <div class="col-3 text-end">
                        <small id="ediOri" class="editable gilroy-medium">Editar</small>
                    </div>
                    <div class="col-1">
                        <i id="mosOri" class="bi bi-chevron-down"></i>
                    </div>
                </div>

                <div id="mosOri2" class="row justify-content-center mb-1 ediOri mosOri">
                    <div class="input-group input-group-sm mb-3">
                        <p style="line-height:normal;"><label for="narz" class="col-12 "><small class="text-muted text-correo-semibold" style="font-size: 12px;">Nombre y apellido / Razón social</small></label>
                            <span id="narzL" class="text-muted" style="font-size: 14px;">{{$origen_nombre}}</span>
                        </p>
                        <input type="hidden" id="narz" name="narz" class="col-12 form-control" value="{{$origen_nombre}}" disabled>
                    </div>
                    <div class="input-group input-group-sm">
                        <p style="line-height:normal;"><label for="dire" class="col-12"><small class="text-muted text-correo-semibold" style="font-size: 12px;">Dirección</small></label>
                            <span id="direL" class="text-muted" style="font-size: 14px;">{{ $dirCompletaGrupo[0] }}</span>
                        </p>
                        <input type="hidden" id="dire" name="dire" class="col-12 form-control" value="{{ $dirCompletaGrupo[0] }}" disabled>
                    </div>
                </div>
                <!--  resumen medidas  -->
                <div class="row justify-content-center mb-3">
                    <div class="col-8">
                        <span class="text-correo-semibold" style="font-size: 15px;">Paquete</span>
                    </div>
                    <div class="col-3 text-end">
                        <small id="ediPaq" class="editable gilroy-medium">Editar</small>
                    </div>
                    <div class="col-1">
                        <i id="mosPaq" class="bi bi-chevron-up"></i>
                    </div>
                </div>

                <div id="mosPaq2" class="row justify-content-start mb-1 ediPaq d-none mosPaq">
                    <div class="col-lg-4">
                        <div class="input-group input-group-sm mb-3">
                            <p style="line-height:normal;"><label for="medi" class="col-12 "><small class="text-muted text-correo-semibold" style="font-size: 12px;">Medidas</small></label>
                                <span id="mediL" class="text-muted" style="font-size: 14px;">-</span>
                            </p>
                            <input type="hidden" id="medi" name="medi" class="col-12 form-control" value="">
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="input-group input-group-sm mb-2">
                            <p style="line-height:normal;"><label for="pesoT" class="col-12"><small class="text-muted text-correo-semibold" style="font-size: 12px;">Peso</small></label>
                                <span id="pesoTotalL" class="text-muted" style="font-size: 14px;">-</span>
                            </p>
                            <input type="hidden" id="pesoTotal" name="pesoTotal" class="col-12 form-control" value="">
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="input-group input-group-sm mb-3">
                            <p style="line-height:normal;"><label for="valor" class="col-12"><small class="text-muted text-correo-semibold" style="font-size: 12px;">Valor</small></label>
                                <span id="valorL" class="text-muted" style="font-size: 14px;">-</span>
                            </p>
                            <input type="hidden" id="valor" name="valor" class="col-12 form-control" value="">
                        </div>
                    </div>
                </div>

                <!--  resumen Destino  -->
                <div class="row justify-content-center">
                    <div class="col-8">
                        <span class="text-correo-semibold" style="font-size: 15px;">Destino</span>
                    </div>
                    <div class="col-3 text-end">
                        <small id="ediDes" class="editable gilroy-medium">Editar</small>
                    </div>
                    <div class="col-1">
                        <i id="mosDes" class="bi bi-chevron-up"></i>
                    </div>
                </div>

                <div id="mosDes2" class="row justify-content-start d-none">
                    <small id="DN" class=" text-muted">-</small>
                    <input type="hidden" id="rsDestino" value="">
                    <small id="DU" class=" text-muted">-</small>
                </div>
                <div id='nivelador' class="pb-4"></div>
            </div>
            <!-- aca iva el form pagar-->

        </div>
    </div>
</div>
<!-- seccion pagar -->
<div id="seccionPagar" class="col-12 col-md-6 px-md-5 px-4 order-md-4">
    <div class="botonPagar  justify-content-center">
        <form id="formPagar" name="formPagar" action="{{ url('checkout') }}" method="post">
            {{-- <form id="formPagar" name="formPagar"  method="post" onsubmit="return false;" >--}}
            {{ csrf_field() }}
            <input type="hidden" id="id_envios" name="id_envios" value="">
            <button type="button" id="pagar" class="col-12 fw-semibold btn-pagar-d" onclick="formPago()" disabled>Pagar</button>
        </form>
    </div>
</div>
<!-- seccion siguiente, atras, terminos -->
<div class="col-12 col-md-6 px-1 ps-5 order-md-3">
    <div class="col-12 row justify-content-center ">
        <div class="col-3 col-md-6 text-start pt-1 ">
            <!--a href="{{ url('/message-home') }}" class="btn-ne-c fw-semibold">Cancelar</a-->
            <a id="cancelarButton" href="{{ url('/message-home') }}" class="btn btn-correo-tertiary fw-semibold">Cancelar</a>
        </div>
        <div class="col-9 col-md-6 text-end ">
            <!--button id="prev" class="btn-atras-ne fw-semibold  d-none">Atrás</button-->
            <button id="prev" class="btn btn-correo-secondary fw-semibold  d-none botonDimensiones" onclick="nuevos_envios('#panel2')">Atrás</button>
            <!--button id='next' class="btn-ne-s fw-semibold">Siguiente</button-->
            <button id='next' class="btn btn-correo-primary fw-semibold botonDimensiones" onclick="enviarRecordarSucursal()">Siguiente</button>
        </div>
    </div>
    <div id="condi" class="col-12 text-start fs-correo-ne mt-3  d-none">
        <small class="text-muted">*El precio se encuentra sujeto al tarifario vigente al momento del pago.</small> <br>
        <small class="text-muted">*La cotización no incluye pickup. Lo verás detallado al momento del pago.</small>
        <small class="text-muted">*Consultá las características de los servicios <a href="{{url('/infopaqarpymes')}}">PAQ.AR</a>.</small>
    </div>
</div>


</div>

<div class="d-none">
    <!-- Button trigger modal -->
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">Modal medidas frecuentes</button>
    <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#guardarEnvio">Modal guardar envio</button>
    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#guardarInfo">Modal info guardado</button>
    <button type="button" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#guardarCambios">Modal gurdar cambios</button>
</div>
<!-- Modales -->
<div class="">
    <!--  modal medidas frecuentes  -->
    <form action="#">
        <div class="modal fade col-12 col-md-6" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <!--div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Modal title</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div-->
                    <div class="modal-body">
                        <div class="text-center mt-3">
                            <h5 class="text-correo-semibold">Guardar en medidas frecuentes</h5>
                        </div>
                        <div class="text-center">
                            <p style="font-size: 15px;">Por favor, indicá el nombre o alias con el que <br>deseás identificar estas medidas. <br>Luego podrás editarlas desde tu perfil.</p>
                        </div>
                        <div>
                            <!--form action="#"-->
                            <div class="row justify-content-center">
                                <!--  nombre alias medidas  -->
                                <div class="form-group form-floating col-12 col-md-8 p-1 m-2 m-md-0">
                                    <input type="text" id="aliasMedidas" name="aliasMedidas" placeholder="Normbre o alias de las medidas" class="form-control">
                                    <label for="aliasMedidas" class="d-flex align-items-center">Nombre o alias de las medidas</label>
                                </div>
                            </div>
                            <div class="row justify-content-center">
                                <div class="form-check col-9  col-md-7 p-1 m-2 m-md-0">
                                    <input class="form-check-input" type="checkbox" id="recordar">
                                    <label class="form-check-label" for="recordar"><small class="fw-semibold">Medida predeterminada</small></label>
                                </div>
                            </div>
                            <span class="row justify-content-center col-9  col-md-7 p-1 m-2 m-md-0 text-danger fw-semibold d-none" id="mensajeError"></span>
                            <!--/form-->
                        </div>
                    </div>
                    <div class="text-center mt-2 mb-5">
                        <button type="button" class="btn-atras-ne btn btn-correo-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button id='btFormModalMF' type="button" class="btn-ne-s btn btn-correo-primary" style="width: 132px; height: 44px;">Guardar</button>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <!-- modal info  -->
    <div class="modal fade col-12 col-md-6" id="guardarInfo" tabindex="-1" aria-labelledby="guardarInfoLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <!--div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Modal title</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div-->
                <div class="modal-body">
                    <div class="text-end">
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="text-center mt-5 pb-5">
                        <h5 class=" fw-semibold">¡Guardado exitosamente!</h5>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- modal guardar envio  -->
    <div class="modal fade col-12 col-md-6" id="guardarEnvio" tabindex="-1" aria-labelledby="guardarEnvioLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <!--div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Modal title</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div-->
                <div class="modal-body">
                    <div class="text-center mt-3">
                        <h5 class=" fw-semibold">Guardar envio</h5>
                    </div>
                    <div class="text-center">
                        <p>¿Seguro que deseas salir de esta pantalla?<br>Tu envió será guardado en enviós<br>pendientes</p>
                    </div>

                </div>
                <div class="text-center mt-2 mb-5">
                    <button type="button" class="btn-atras-ne fw-semibold" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn-ne-s fw-semibold">Guardar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- modal guardar cambios  -->
    <div class="modal fade col-12 col-md-6" id="guardarCambios" tabindex="-1" aria-labelledby="guardarCambiosLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <!--div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Modal title</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div-->
                <div class="modal-body">
                    <div class="text-center mt-3">
                        <h5 class=" fw-semibold">Guardar cambios</h5>
                    </div>
                    <div class="text-center">
                        <p>¿Seguro que deseas salir de esta pantalla?<br>Se guardarán los cambios realizados<br>hasta el momento</p>
                    </div>

                </div>
                <div class="text-center mt-2 mb-5">
                    <button type="button" class="btn-atras-ne fw-semibold" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn-ne-s fw-semibold">Guardar</button>
                </div>
            </div>
        </div>
    </div>

</div>
</div>

@include('mcr.footer2')
@include('chatbot')

@endsection

@section('js')

<!--script src='https://unpkg.com/leaflet@1.8.0/dist/leaflet.js' crossorigin=''></script>
<script src='https://unpkg.com/leaflet-control-geocoder@2.4.0/dist/Control.Geocoder.js'></script-->
{{-- <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script> --}}
<script>
    let isEditing = false;
    let sucOrigen = null;
    let sucDestino = null;
    let envioID = null;
    let modEnvioData;

    var provinciaCabecera;


    var existeSucursalCabecera = typeof <?php echo (isset($sucursal_usuario))  ? json_encode($sucursal_usuario) : 'undefined'; ?> !== 'undefined';
    // existeSucursalCabecera = existeSucursalCabecera && existeSucursalCabecera['codigoSucursal'] != '' ? true  : false;

    var test = existeSucursalCabecera ? <?php echo json_encode($sucursal_usuario); ?> : '';
    var existeSucursalCabecera = (test['codigoSucursal'] != '') ? true : false;
    var test1 = <?php echo json_encode($_tienePickUp); ?>; // tiene pickup

    console.log("pickUp: " + test1);

    $(document).ready(function() {
        nuevosEnvios();
        if (existeSucursalCabecera) {
            // var test =  <?php echo json_encode($sucursal_usuario); ?>;
            // console.log(test['codigoSucursal']);
            // console.log(test);
            var valorSeleccionado = $("#selectSucursalProvOrigen option:selected").val();
            console.log("Testeo de cp origen");
            console.log(valorSeleccionado);
            if (valorSeleccionado !== "-1") {
                var e = $("#selectSucursalProvOrigen option:selected").val();
                var action = "I";

                if (e != "-1") {
                    $.post(la_url + "/consultarSO", {
                        token: $("input[name='_token']").val(),
                        codProv: e,
                        action: action
                    }, function(data) {
                        var res = JSON.parse(data);
                        $("#sucursalOrigen").empty();
                        $("#sucursalOrigen").append(
                            $("<option></option>").attr("value", "-1").text("-")
                        );

                        $.each(res.sucursales, function(i, item) {
                            var $opcion = $("<option></option>")
                                .attr("value", res.sucursales[i].codigoSucursal)
                                .text(res.sucursales[i].descripcion)
                                .addClass(res.sucursales[i].cp);
                            if (res.sucursales[i].codigoSucursal == test['codigoSucursal']) {
                                console.log("sfsd")
                                if (test1 != 1) {
                                    $opcion.attr("selected", "selected");
                                }
                            }
                            $("#sucursalOrigen").append($opcion);
                        });

                        //si no tiene pickup, sino me carga la sucursal por defecto
                        if (test1 != 1) {
                            $("#sucursalOrigen").change();
                            $("#cp_origen").val($("#sucursalOrigen option:selected").attr("class"));
                            $("#input_origen_sucursal").val($("#sucursalOrigen option:selected").val());
                        } else {
                            $("#checkPickUp").change();
                            let primeraOpcionValida = $("#dirOrigen option").filter(function() {
                                return $(this).val() !== "-1";
                            }).first();
                            $("#cp_origen").val(primeraOpcionValida.attr("id"));
                            $("#dirOrigen").val(primeraOpcionValida.val());
                            // $("#input_origen_sucursal").val($("#sucursalOrigen option:selected").val());                    
                        }

                        var e2 = $("#sucursalProvinciaOrigen option:selected").val();
                        provinciaCabecera = $("#sucursalProvinciaOrigen option:selected").val();
                        // console.log(e2);
                        $("#input_origen_provincia").val(e2);
                        var e1 = $("#sucursalOrigen").val();
                        // console.log(e1);
                        // $("#cp_origen").val($("#sucursalOrigen option:selected").attr("class"));
                        // $("#input_origen_sucursal").val($("#sucursalOrigen option:selected").val());

                        if (test1 != 1 && e1 != "-1" && e2 != "-1") {
                            var po = $("#sucursalProvinciaOrigen option:selected").text();
                            var soT = $("#sucursalOrigen option:selected").text();
                            var n = "SUC: " + soT + ", " + po;

                            $("#dire").val(n);
                            $("#direL").text(n);

                            console.log(n);
                        }
                        if (isEditing) {
                            $("#sucursalOrigen").val(sucOrigen);
                            if (!document.querySelector("#mapSuc").children.length > 0) {
                                initMapSucOrigen();
                            }

                            $("#sucursalOrigen").change();
                        }
                    });
                }
            }
        } else {
            $('#sucursalProvinciaOrigen option[value="-1"]').prop('selected', true);

        }

        @if(isset($_modEnvio))
        //-- step one

        modEnvioData = <?php echo json_encode($_modEnvio); ?>;
        sucOrigen = modEnvioData['origen_sucursal'];
        sucDestino = modEnvioData['destino_cp'];
        sucDestinoNue = modEnvioData['destino_sucursal'];
        isEditing = true;
        envioID = modEnvioData['id'];
        console.log(modEnvioData);
        initModEnvio();
        @endif
    });
</script>
@include('modals_containers',['fade' => 'fade','size' => 'modal-md'])
@endsection