{{--@extends('mcr.base')--}}

{{--@section('body')--}}
{{--@include('mcr.menu_v1')--}}
@extends('mcr.menu_completo')

@section('contenido_pagina')
<!--link rel='stylesheet' href='https://unpkg.com/leaflet@1.8.0/dist/leaflet.css' crossorigin='' /-->
<style>
    #map {
        width: '100%';
        height: 250px;
    }

    #mapSuc {
        width: '100%';
        height: 250px;
    }
</style>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />

<div class="container-fluid bg-correo-very-light-grey" style="min-height:100vh">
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
    <div id="prin" class="row justify-content-center">
        <div class="col-12 col-md-6 px-1 px-5 carga border border-danger">
            <div>
                <h3 class="mt-3">Nuevo envío | Paqueteria</h3>
            </div>
            <div id="claEn" class="">
                <div class="mt-4">
                    <div class="col-12 col-lg-4 col-md-8 row justify-content-start ms-0 ms-md-1" style="border-bottom: 3px solid #FFCE00;">
                        <button id="envioIndividual" class="btn-ne col-6 ">Individual</button>
                        <!--button id="envioMasivo" class="btn-ne-n  col-6">Masivo</button-->
                        <a href="{{ url('/enviosMasivos') }}" class="btn-ne-n  col-6">Masivo</a>
                    </div>
                </div>

                <!-- nuevos envios  -->
                <div id="ne" class="pt-4 ">
                    <!--form action="#" id="formNE" name="formNE" class="p-0"-->

                    <!--  origen  -->
                    <div id="origen" class="row justify-content-start d-none">
                        <div class="col-12 my-2">
                            <span class="ps-1 fw-semibold">Origen</span>
                            <i id="help2" class="ps-4 bi bi-question-circle-fill"></i>
                        </div>
                        <!-- columna 1 -->
                        <div class="col-12 col-lg-6 ">
                            <div class="form-floating col-12 mb-3">
                                <input type="text" id="inputOrigen" name="inputOrigen" data-bs-toggle="tooltipCla" data-bs-title="El nombre de la empresa que realiza el envío o si lo realizás vos, tu nombre y apellido" value="{{$origen_nombre}}" placeholder="Nombre y apellido / Razón social" class="form-control" required>
                                <label for="inputOrigen" class="fs-correo-ne">Nombre y apellido / Razón social</label>
                            </div>
                            <div class="col-12 d-flex justify-content-center mb-3">
                                <div class="form-check  col-6">
                                    <input class="form-check-input" type="radio" name="sucursal-pickup" id="checkPickUp" checked>
                                    <label class="form-check-label" for="checkPickUp">
                                        Pick Up
                                    </label>
                                </div>
                                <div class="form-check  col-6">
                                    <input class="form-check-input" type="radio" name="sucursal-pickup" id="checkSucursal">
                                    <label class="form-check-label" for="checkSucursal">
                                        Sucursal
                                    </label>
                                </div>
                            </div>

                            <div id="direccionOrigen" class="form-floating col-12 mb-3">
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
                                    <option value="-1">-</option>
                                    @foreach ($provincias as $provincia)
                                    <option value="{{ $provincia['codigo'] }}">{{ $provincia['nombre'] }}</option>
                                    @endforeach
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
                            <!--div class="col-12">
                                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d210486.1010369995!2d-58.927247320746375!3d-34.48144779308039!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x95bca48133f855c1%3A0x186b8771c3c27174!2sCorreo%20Argentino%20-%20Sucursal%20General%20Pacheco!5e0!3m2!1ses-419!2sar!4v1689879849874!5m2!1ses-419!2sar" width="100%" height="250" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                            </div-->
                            <div id="mapSuc" class="d-none"></div>
                        </div>
                        <div id="nf2" class="d-none">
                            <small class="text-danger fw-semibold">* Campo obligatorio</small>
                        </div>
                    </div>

                    <div id="medidasPaquete" class=" row justify-content-start ">
                        <!-- inicio medidas del paquete  -->
                        <div class="col-12 my-2">
                            <span class="ps-1 fw-semibold">Medidas del paquete (cm)</span>
                            <i id="help1" class="ps-4 bi bi-question-circle-fill d-none"></i>
                        </div>
                        <div class="col-12 text-start">
                            <div class="form-floating col-12 col-lg-6 mb-2 ">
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
                                    <div class="col-4">
                                        <div class="form-floating ">
                                            <input type="text" id="largo" name="largo" data-bs-toggle="tooltipCla" data-bs-title="Largo en centímetros del paquete que enviás" class="form-control" placeholder="Largo" required>
                                            <label for="largo" class="fs-correo-ne">Largo</label>
                                        </div>
                                        <!--div>
                                        <small class="text-danger fw-bold" style="font-size: 0.75rem;">Campo largo obligatorio</small>
                                    </div-->
                                    </div>

                                    <div class="col-4">
                                        <div class="form-floating">
                                            <input type="text" id="ancho" name="ancho" data-bs-toggle="tooltipCla" data-bs-title="Ancho en centímetros del paquete que enviás" class="form-control" placeholder="Ancho" required>
                                            <label for="ancho" class="fs-correo-ne">Ancho</label>
                                        </div>
                                    </div>

                                    <div class="col-4">
                                        <div class="form-floating">
                                            <input type="text" id="alto" name="alto" data-bs-toggle="tooltipCla" data-bs-title="Altura en centímetros del paquete que envías" class="form-control" placeholder="Alto" required>
                                            <label for="alto" class="fs-correo-ne">Alto</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 text-start">
                            <div class='col-12 col-md-6 fs-correo-7 mt-1 text-end mb-3'>
                                <button id="guardarMedidasF" class='btn text-decoration-none' style="font-size: 0.75rem; color: #0d6efd">Guardar medidas</button>
                            </div>
                        </div>

                        <div class="col-12 text-start">
                            <div class="col-12 col-lg-6 mb-3">
                                <div class="form-floating">
                                    <input type="text" id="peso" name="peso" data-bs-toggle="tooltipCla" data-bs-title="Peso en kilogramos del paquete que enviás" placeholder="Peso (kg)" class="form-control" required>
                                    <label for="peso" class="fs-correo-ne">Peso (kg)</label>
                                </div>
                            </div>

                            <div class="col-12 col-lg-6 ">
                                <div class="form-floating">
                                    <input type="text" id="valorContenido" name="valorContenido" data-bs-toggle="tooltipCla" data-bs-title="Qué valor monetario en moneda o mercancía declarás que estás enviando en tu paquete. NO CONSTITUYE UN SEGURO" placeholder="Valor del contenido ($ ARG)" class="form-control" required>
                                    <label for="valorContenido" class="fs-correo-ne">Valor del contenido ($ ARG)</label>
                                </div>
                                <div>
                                    <small class="text-muted">No constituye un seguro</small>
                                </div>
                                <div id="nf1" class="d-none">
                                    <small class="text-danger fw-semibold">* Campo obligatorio</small>
                                </div>
                                <div id="nf_maximo_medidas" class="alert alert-danger d-none" role="alert">
                                    <small class="text-danger"></small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--  Destino  -->
                    <div id="eDestino" class=" pt-4 col-12 row jsutify-content-center d-none">
                        <!--div class="col-12 my-2 row justify-content-start "-->
                        <div class="col-6 text-start mb-2">
                            <span class="ps-1 fw-semibold">Destino</span>
                        </div>
                        <div class="col-6 text-end mb-2">
                            <input type="text" id="nroOpcional" name="nroOpcional" data-bs-toggle="tooltipCla" data-bs-title="Número de orden (opcional)" class="input-nro-orden col-12 col-lg-7" value="" placeholder="Número de orden (opcional)">
                        </div>
                        <!--/div-->
                        <!-- columna 1 -->
                        <div class="col-12 col-lg-6">
                            <div class="form-floating col-12 mb-2">
                                <select name="tipoEntrega" id="tipoEntrega" data-bs-toggle="tooltipCla" data-bs-title="Tipo de entrega" class="form-select" required>
                                    <option value="-1" selected>-</option>
                                    <option value="domicilio">ENTREGA EN DOMICILIO</option>
                                    <option value="sucursal">ENTREGA EN SUCURSAL</option>
                                </select>
                                <label for="tipoEntrega" class="fs-correo-ne">Tipo de entrega</label>
                            </div>
                            <!--  nombre apellido | razon social  -->
                            <div id="narsD" class="form-floating col-12 datosEntrega2 mb-2 d-none">
                                <input type="text" id="nars" name="nars" data-bs-toggle="tooltipCla" data-bs-title="Nombre de la empresa que recibirá el paquete o el nombre y apellido de la persona que lo hará" placeholder="Nombre y apellido / Razón social" class="form-control" required>
                                <label for="nars" class="fs-correo-ne">Nombre y apellido / Razón social</label>
                            </div>
                            <!--  provincia  -->
                            <div id="provinciaD" class="form-floating col-12 mb-2 datosEntrega d-none">
                                <select name="provincia" id="provincia" data-bs-toggle="tooltipCla" data-bs-title="Provincia a la que enviás el paquete" class="form-select" required>
                                    <option value="-1">-</option>
                                    @foreach ($provincias as $provincia)
                                    <option value="{{ $provincia['codigo'] }}">{{ $provincia['nombre'] }}</option>
                                    @endforeach
                                </select>
                                <label for="provincia" class="fs-correo-ne">Provincia</label>
                            </div>
                            <!--  localidad  -->
                            <div id="localidadD" class="form-floating col-12 mb-2 datosEntrega d-none">
                                <input type="text" id="localidad" name="localidad" data-bs-toggle="tooltipCla" data-bs-title="Indicá la localidad a la cual va dirigido el paquete" placeholder="Localidad" class="form-control" required>
                                <label for="localidad" class="fs-correo-ne">Localidad</label>
                            </div>
                            <!-- direccion (calle, altura, piso y dpto)  -->
                            <div id="direCompletaD" class="form-floating col-12 mb-2 datosEntrega d-none">
                                <input type="text" id="direCompleta" name="direCompleta" data-bs-toggle="tooltipCla" data-bs-title="Dirección de la empresa a la que se le envía o de quién recibe" placeholder="Dirección (calle, altura, piso y dpto.)" class="form-control" required>
                                <label for="direCompleta" class="fs-correo-ne">Dirección (calle, altura, piso y dpto.)</label>
                            </div>
                            <!-- mapa  -->
                            <div class="d-none">
                                <div id="mapD2" class="col-12 d-none">
                                    <div id='map'></div>
                                </div>
                            </div>
                        </div>

                        <!-- columna 2  -->
                        <div class="col-12 col-lg-6 ">
                            <!--  cpa  -->
                            <div id="cpCpaD" class="form-floating col-12 mb-2 datosEntrega d-none">
                                <input type="text" id="cpCpa" name="cpCpa" data-bs-toggle="tooltipCla" data-bs-title="Código postal del domicilio de destino del paquete consignado arriba. Solo los 4 números, por ejemplo: 1842 " placeholder="CP (CPA)" maxlength="4" class="form-control" required>
                                <label for="cpCpa" class="fs-correo-ne">CP (CPA)</label>
                            </div>
                            <!--  correo electronico  -->
                            <div id="correoElectronicoD" class="form-floating col-12 mb-2 datosEntrega d-none">
                                <input type="email" id="correoElectronico" name="correoElectronico" data-bs-toggle="tooltipCla" data-bs-title="Correo electrónico de la empresa o persona a la que va dirigido el paquete" value="" placeholder="Correo electrónico" class="form-control" required>
                                <label for="correoElectronico" class="fs-correo-ne">Correo electrónico</label>
                            </div>
                            <!--  celular  -->
                            <div id="celularD" class="form-floating col-12 mb-2 datosEntrega d-none">
                                <input type="text" id="celular" name="celular" data-bs-toggle="tooltipCla" data-bs-title="Número de teléfono celular de la empresa o persona a la que va dirigido el paquete" placeholder="Celular" maxlength="10" class="form-control" required>
                                <label for="celular" class="fs-correo-ne">Celular</label>
                            </div>
                            <!-- observaciones  -->
                            <div id="observacionesD" class="form-floating col-12 mb-2 datosEntrega d-none">
                                <textarea class="form-control" data-bs-toggle="tooltipCla" data-bs-title="Observaciones que consideres necesarias acerca del domicilio de entrega" placeholder="Observacions (opcional)" id="observaciones" name="observaciones" style="height:125px;"></textarea>
                                <label for="observaciones" class="fs-correo-ne">Observaciones (opcional)</label>
                            </div>
                            <!----------------------------------------------------------------------------------------->
                            <!--  nombre apellido | razon social 2 envios -->
                            <div id="nars2D2" class="form-floating col-12 datosEntrega2 mb-2 d-none">
                                <input type="text" id="nars2" name="nars2" data-bs-toggle="tooltipCla" data-bs-title="Nombre de la empresa que recibirá el paquete o el nombre y apellido de la persona que lo hará" placeholder="Nombre y apellido / Razón social" class="form-control" required>
                                <label for="nars2" class="fs-correo-ne">Nombre y apellido / Razón social</label>
                            </div>
                            <!--  provincia 2 -->
                            <div id="provincia2D2" class="form-floating col-12 datosEntrega2 mb-2 d-none">
                                <select name="provincia2" id="provincia2" data-bs-toggle="tooltipCla" data-bs-title="Provincia a la que enviás el paquete" class="form-select" required>
                                    <option value="-1" selected>-</option>
                                    @foreach ($provincias as $provincia)
                                    <option value="{{ $provincia['codigo'] }}">{{ $provincia['nombre'] }}</option>
                                    @endforeach
                                </select>
                                <label for="provincia2" class="fs-correo-ne">Provincia</label>
                            </div>
                            <!-- sucursal destino  -->
                            <div id="sucursalDestino2D2" class="form-floating col-12 datosEntrega2 mb-2 d-none">
                                <select name="sucursalDestino2" id="sucursalDestino2" data-bs-toggle="tooltipCla" data-bs-title="Como has marcado «Sucursal de destino» debés elegir aquí qué sucursal" class="form-select" required>
                                    <option value="-1" selected>-</option>
                                </select>
                                <label for="sucursalDestino2" class="fs-correo-ne">Sucursal de destino</label>
                            </div>
                            <!--  correo electronico 2  -->
                            <div id="correoElectronico2D2" class="form-floating col-12 datosEntrega2 mb-2 d-none">
                                <input type="email" id="correoElectronico2" name="correoElectronico2" data-bs-toggle="tooltipCla" data-bs-title="Correo electrónico de la empresa o persona a la que va dirigido el paquete" value="" placeholder="Correo electrónico" class="form-control" required>
                                <label for="correoElectronico2" class="fs-correo-ne">Correo electrónico</label>
                            </div>
                            <!--  celular 2 -->
                            <div id="celular2D2" class="form-floating col-12 datosEntrega2 mb-2 d-none">
                                <input type="text" id="celular2" name="celular2" data-bs-toggle="tooltipCla" data-bs-title="Número de teléfono celular de la empresa o persona a la que va dirigido el paquete" placeholder="Celular" class="form-control" required>
                                <label for="celular2" class="fs-correo-ne">Celular</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <div id="verifi-cpO-cp" class="alert alert-danger d-none" role="alert">
                                <small class="text-danger">El codigo postal no se corresponde con la provincia.</small>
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
                    <div id="tipoProduc" class="col-12 row justify-content-center pt-4 d-none mb-3">
                        <div class="col-12 col-lg-4 pb-3 pb-md-0 ps-5 ps-md-0">
                            <input class="form-check-input HOY" type="radio" name="tipoProduc" value="UP" id="pqHoy" disabled>
                            <label class="form-check-label" for="pqHoy" style="cursor: pointer;"><small class="text-muted fw-semibold">PAQ.AR Hoy</small><i id="help2" class="ps-4 bi bi-question-circle-fill " style="color: #b6b4b4;"></i><br><small class="text-muted" style="font-size: 0.78rem;">Llega en 24 horas</small><br>
                                <small id="HOY" class="d-none"></small>
                            </label>
                        </div>
                        <div class="col-12 col-lg-4 pb-3 pb-md-0 ps-5 ps-md-0">
                            <input class="form-check-input EXPRESO" type="radio" name="tipoProduc" value="EP" id="pqExpress" disabled>
                            <label class="form-check-label" for="pqExpress" style="cursor: pointer;"><small class="text-muted fw-semibold">PAQ.AR Expreso</small><br><small class="text-muted" style="font-size: 0.78rem;">Llega en 3 días</small><br>
                                <small id="EXPRESO" class="d-none"></small></label>
                        </div>
                        <div class="col-12 col-lg-4 pb-3 pb-md-0 ps-5 ps-md-0">
                            <input class="form-check-input CLASICO" type="radio" name="tipoProduc" value="CP" id="pqClasic" disabled>
                            <label class="form-check-label" for="pqClasic" style="cursor: pointer;"><small class="text-muted fw-semibold">PAQ.AR Clásico</small><br><small class="text-muted" style="font-size: 0.78rem;">Llega en 5 días</small><br>
                                <small id="CLASICO" class="d-none"></small>
                            </label>
                        </div>
                        <input type="hidden" id="producTi" value="-1">
                    </div>
                    <div id="nf3" class="d-none">
                        <small class="text-danger fw-semibold">* Campo obligatorio</small>
                    </div>

                    <div class="col-12 row justify-content-center pt-4 border border-primary">
                        <div class="col-3 col-md-6 text-start pt-1 ">
                            <a href="{{ url('/message-home') }}" class="btn-ne-c fw-semibold">Cancelar</a>
                        </div>
                        <div class="col-9 col-md-6 text-end ">
                            <button id="prev" class="btn-atras-ne fw-semibold  d-none">Atrás</button>
                            <button id='next' class="btn-ne-s fw-semibold">Siguiente</button>
                        </div>
                    </div>
                    <div id="condi" class="col-12 text-start fs-correo-ne mt-3  d-none">
                        <small class="text-muted">*Los precios están sujétos a cambiós*</small> <br>
                        <small class="text-muted">*Leyenda pickup*</small>
                    </div>
                    <!--/form-->
                </div>
            </div>
            <!-- envios masivos  -->
            <div id="em" class="pt-4 d-none"></div>
        </div>

        <!--  resumnen -->
        <div class="col-12 col-md-6 p-0 pt-md-5 p-lg-5 resumen mt-4 mb-4 mt-md-0 mb-md-0 border border-primary">
            <div class="row justify-content-center">
                <div id='infoRe' class="col-10">
                    <!--form action="#" id="formPago" name="formPago"-->
                    <div class="border border-white bg-white p-5">
                        <div class="mb-3">
                            <h4>Resumen </h4>
                        </div>
                        <!-- resumen origen  -->
                        <div class="row justify-content-center mb-3">
                            <div class="col-8">
                                <span class="fw-semibold">Origen</span>
                            </div>
                            <div class="col-3 text-end">
                                <small id="ediOri" class="editable">Editar</small>
                            </div>
                            <div class="col-1">
                                <i id="mosOri" class="bi bi-chevron-down"></i>
                            </div>
                        </div>

                        <div id="mosOri2" class="row justify-content-center mb-5 ediOri mosOri">
                            <div class="input-group input-group-sm mb-3">
                                <label for="narz" class="col-12 "><small class="text-muted">Nombre y apellido / Razón social</small></label>
                                <span id="narzL" class="text-muted">{{$origen_nombre}}</span>
                                <input type="hidden" id="narz" name="narz" class="col-12 form-control" value="{{$origen_nombre}}" disabled>
                            </div>
                            <div class="input-group input-group-sm">
                                <label for="dire" class="col-12"><small class="text-muted">Dirección</small></label>
                                <span id="direL" class="text-muted">{{ $dirCompletaGrupo[0] }}</span>
                                <input type="hidden" id="dire" name="dire" class="col-12 form-control" value="{{ $dirCompletaGrupo[0] }}" disabled>
                            </div>
                        </div>
                        <!--  resumen medidas  -->
                        <div class="row justify-content-center mb-3">
                            <div class="col-8">
                                <span class="fw-semibold">Paquete</span>
                            </div>
                            <div class="col-3 text-end">
                                <small id="ediPaq" class="editable">Editar</small>
                            </div>
                            <div class="col-1">
                                <i id="mosPaq" class="bi bi-chevron-up"></i>
                            </div>
                        </div>

                        <div id="mosPaq2" class="row justify-content-start mb-5 ediPaq d-none mosPaq">
                            <div class="col-4">
                                <div class="input-group input-group-sm mb-3">
                                    <label for="medi" class="col-12 "><small class="text-muted">Medidas</small></label>
                                    <span id="mediL" class="text-muted">-</span>
                                    <input type="hidden" id="medi" name="medi" class="col-12 form-control" value="">
                                </div>
                            </div>

                            <div class="col-4">
                                <div class="input-group input-group-sm">
                                    <label for="pesoT" class="col-12"><small class="text-muted">Peso</small></label>
                                    <span id="pesoTotalL" class="text-muted">-</span>
                                    <input type="hidden" id="pesoTotal" name="pesoTotal" class="col-12 form-control" value="">
                                </div>
                            </div>

                            <div class="col-4">
                                <div class="input-group input-group-sm">
                                    <label for="valor" class="col-12"><small class="text-muted">Valor</small></label>
                                    <span id="valorL" class="text-muted">-</span>
                                    <input type="hidden" id="valor" name="valor" class="col-12 form-control" value="">
                                </div>
                            </div>
                        </div>

                        <!--  resumen Destino  -->
                        <div class="row justify-content-center mb-3">
                            <div class="col-8">
                                <span class="fw-semibold">Destino</span>
                            </div>
                            <div class="col-3 text-end">
                                <small id="ediDes" class="editable">Editar</small>
                            </div>
                            <div class="col-1">
                                <i id="mosDes" class="bi bi-chevron-up"></i>
                            </div>
                        </div>

                        <div id="mosDes2" class="row justify-content-start mb-5 d-none">
                            <small id="DN" class=" text-muted">-</small>
                            <input type="hidden" id="rsDestino" value="">
                            <small id="DU" class=" text-muted">-</small>
                        </div>
                    </div>
                    <!--/form-->
                    <div class="border border-danger">
                        <form id="formPagar" name="formPagar" action="{{ url('/misEnviosCheckout') }}" method="post">
                            {{-- <form id="formPagar" name="formPagar"  method="post" onsubmit="return false;" >--}}
                            {{ csrf_field() }}
                            <input type="hidden" id="id_envios" name="id_envios" value="">
                            <button type="button" id="pagar" class="col-12 fw-semibold btn-pagar-d" onclick="formPago()" disabled>Pagar</button>
                        </form>
                    </div>
                </div>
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
                                <h5 class=" fw-semibold">Guardar en medidas frecuentes</h5>
                            </div>
                            <div class="text-center">
                                <p>Por favor, indicá el nombre o alias con el que <br>deseás identificar estas medidas. <br>Luego podrás editarlas desde tu perfil.</p>
                            </div>
                            <div>
                                <!--form action="#"-->
                                <div class="row justify-content-center">
                                    <!--  nombre alias medidas  -->
                                    <div class="form-floating col-12 col-md-8 p-1 m-2 m-md-0">
                                        <input type="text" id="aliasMedidas" name="aliasMedidas" placeholder="Normbre o alias de las medidas" class="form-control">
                                        <label for="aliasMedidas" class="fs-correo-ne">Normbre o alias de las medidas</label>
                                    </div>
                                </div>
                                <div class="row justify-content-center">
                                    <div class="form-check col-9  col-md-7 p-1 m-2 m-md-0">
                                        <input class="form-check-input" type="checkbox" id="recordar">
                                        <label class="form-check-label" for="recordar"><small class="fw-semibold">Medida predeterminada</small></label>
                                    </div>
                                </div>
                                <!--/form-->
                            </div>
                        </div>
                        <div class="text-center mt-2 mb-5">
                            <button type="button" class="btn-atras-ne fw-semibold" data-bs-dismiss="modal">Cancelar</button>
                            <button id='btFormModalMF' type="button" class="btn-ne-s fw-semibold">Guardar</button>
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
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script>
    let isEditing = false;
    let sucOrigen = null;
    let sucDestino = null;
    let envioID = null;
    let modEnvioData;

    $(document).ready(function() {
        nuevosEnvios();

        @if(isset($_modEnvio))
        //-- step one
        modEnvioData = <?php echo json_encode($_modEnvio); ?>;
        sucOrigen = modEnvioData['origen_sucursal'];
        sucDestino = modEnvioData['destino_cp'];
        isEditing = true;
        envioID = modEnvioData['id'];
        initModEnvio();
        @endif
    });
</script>
@include('modals_containers',['fade' => 'fade','size' => 'modal-lg'])
@endsection