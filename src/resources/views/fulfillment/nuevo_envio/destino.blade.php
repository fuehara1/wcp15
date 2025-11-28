<style>
    #ful_camposEntregaDomicilio {
        top: -40px;
        position: relative;
    }

    #ful_map {
        width: '100%';
        height: 250px;
        top: -2rem;
        height: 18rem;
    }
</style>
<input type="hidden" id="flagCla" name="flagCla" value="{{ isset($flagCla) ? $flagCla : 'n' }}">
<input type="hidden" id="estDD" name="estDD" value="0">
<input type="hidden" id="estDD2" name="estDD2" value="0">
<input type="hidden" id="uid" value="{{ $usuario->id }}">
<input type="hidden" id="ful_estadoControl" value="1">
<input type="hidden" id="ful_estadoControlDestino" value="0">
<input type="hidden" id="ful_cod-sap" value="">
@isset($idCliente)
<input type="hidden" id="ful_idCliente" value="{{ $idCliente }}">
@endisset
@isset($provincia_origen)
<input type="hidden" id="ful_codigoProO" value="{{ $provincia_origen }}">
@endisset

<input type="hidden" id="ful_CP" value="0">
<input type="hidden" id="ful_EP" value="0">
<input type="hidden" id="ful_UP" value="0">

@isset($cpGrupo)
@if(isset($cpGrupo[0]))
<input type="hidden" id="ful_cp_origen" value="{{ $cpGrupo[0] }}">
@endif
@endisset
<input type="hidden" id="fil_estadoEnvio" name="estadoEnvio" value="0">

<div id='fil_dataSet'>
    {{ csrf_field() }}
    <input type="hidden" id="hiddenContadores" name="skus">
    <input type="hidden" id="hiddenContadoresAnterior" name="skus2">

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
    <!-- <input type="hidden" id="peso" name="peso" value=""> -->
    <!-- <input type="hidden" id="largo" name="largo" value="">
        <input type="hidden" id="ancho" name="ancho" value="">
        <input type="hidden" id="altura" name="altura" value="">
        <input type="hidden" id="valor" name="valor" value="">         -->

    <input type="hidden" id="peso-total" name="pedoTotal" value="">
    <input type="hidden" id="nrOfer" name="nrOfer" value="">
</div>
<div class="row">
    <div class="col-6 text-start mt-3 mb-2">
        <span class="ps-1 gilroy-medium">Destino</span>
    </div>

    <div class="col-6 text-end mt-2 mb-2">
        <input type="text" id="ful_nroOpcional" name="nroOpcional" data-bs-toggle="tooltipCla" data-bs-title="Número de orden (opcional)" class="input-nro-orden col-12 col-xl-9 col-xxl-6" style="font-size:14px;" placeholder="N° de orden (opcional)">
    </div>
</div>
<!-- columna 1 -->
<div class="row">
    <div class="col-12 col-lg-6">
        <div class="row">
            <div class="col-12 mb-2">
                <div class="form-group form-floating ">
                    <select name="ful_tipoEntrega" id="ful_tipoEntrega" data-bs-toggle="tooltipCla" data-bs-title="Tipo de entrega" class="form-select" required>
                        <option value="-1" selected>-</option>
                        <option value="domicilio">Entrega en Domicilio</option>
                        <option value="sucursal">Entrega en Sucursal</option>
                    </select>
                    <label for="ful_tipoEntrega" class="fs-correo-ne">Tipo de entrega</label>
                </div>
            </div>
        </div>
        <!----------------------------------------------------------------------------------------->
        <div id="ful_camposEntregaSucursal">
            <!--  nombre apellido | razon social 2 envios -->
            <div class="row">
                <div class="col-12 mb-2">
                    <div id="ful_nars2D2" class="form-group form-floating datosEntrega2 d-none">
                        <input type="text" id="ful_nars2" name="nars2" data-bs-toggle="tooltipCla" data-bs-title="Nombre de la empresa que recibirá el paquete o el nombre y apellido de la persona que lo hará" placeholder="Nombre y apellido / Razón social" class="form-control" required>
                        <label for="nars2" class="fs-correo-ne">Nombre y apellido / Razón social</label>
                    </div>
                </div>
            </div>
            <!--  provincia 2 -->
            <div class="row">
                <div class="col-12 mb-2">
                    <div id="ful_provincia2D2" class="form-group form-floating datosEntrega2 d-none">
                        <select name="provincia2" id="ful_provincia2" data-bs-toggle="tooltipCla" data-bs-title="Provincia a la que enviás el paquete" class="form-select" required>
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
                    <div id="ful_sucursalDestino2D2" class="form-group form-floating datosEntrega2 d-none">
                        <select name="sucursalDestino2" id="ful_sucursalDestino2" data-bs-toggle="tooltipCla" data-bs-title="Como has marcado «Sucursal de destino» debés elegir aquí qué sucursal" class="form-select" required>
                            <option value="-1" selected>-</option>
                        </select>
                        <label for="sucursalDestino2" class="fs-correo-ne">Sucursal de destino</label>
                    </div>
                </div>
            </div>
            <!--  correo electronico 2  -->
            <div class="row">
                <div class="col-12 mb-2">
                    <div id="ful_correoElectronico2D2" class="form-group form-floating datosEntrega2 d-none">
                        <input type="email" id="ful_correoElectronico2" name="correoElectronico2" data-bs-toggle="tooltipCla" data-bs-title="Correo electrónico de la empresa o persona a la que va dirigido el paquete" value="" placeholder="Correo electrónico" class="form-control" required>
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
                            <div id="ful_codArea2D2" class="form-group form-floating datosEntrega2 d-none">
                                <input type="text" id="ful_codArea2" name="ful_codArea2" maxlength="4" minlength="2" data-bs-toggle="tooltipCla" data-bs-title="Código de área del celular de la empresa o persona a la que va dirigido el paquete" placeholder="Cód. Área (sin 0)" class="form-control" required>
                                <label for="ful_codArea2" class="fs-correo-ne">Cód. Área (sin 0)</label>
                            </div>
                        </div>
                        <!-- número -->
                        <div class="col-6">
                            <div id="ful_celular2D2" class="form-group form-floating datosEntrega2 d-none">
                                <input type="text" id="ful_celular3" name="ful_celular3" maxlength="8" minlength="6" data-bs-toggle="tooltipCla" data-bs-title="Número de teléfono celular de la empresa o persona a la que va dirigido el paquete" placeholder="Celular (sin 15)" class="form-control" required>
                                <label for="ful_celular3" class="fs-correo-ne">Celular (sin 15)</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div id="ful_camposEntregaDomicilio">
            <!--  nombre apellido | razon social  -->
            <div class="row">
                <div class="col-12 mb-2">
                    <div id="ful_narsD" class="form-group form-floating  datosEntrega2 d-none">
                        <input type="text" id="ful_nars" name="nars" data-bs-toggle="tooltipCla" data-bs-title="Nombre de la empresa que recibirá el paquete o el nombre y apellido de la persona que lo hará" placeholder="Nombre y apellido / Razón social" class="form-control" required>
                        <label for="nars" class="fs-correo-ne">Nombre y apellido / Razón social</label>
                    </div>
                </div>
            </div>
            <!--  provincia  -->
            <div class="row">
                <div class="col-12 mb-2">
                    <div id="ful_provinciaD" class="form-group form-floating datosEntrega d-none">
                        <select name="provincia" id="ful_provincia" data-bs-toggle="tooltipCla" data-bs-title="Provincia a la que enviás el paquete" class="form-select" required>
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
                    <div id="ful_localidadD" class="form-group form-floating datosEntrega d-none">
                        <input type="text" id="ful_localidad" name="localidad" data-bs-toggle="tooltipCla" data-bs-title="Indicá la localidad a la cual va dirigido el paquete" placeholder="Localidad" class="form-control" required>
                        <label for="localidad" class="fs-correo-ne">Localidad</label>
                    </div>
                </div>
            </div>
            <!-- direccion (calle, altura, piso y dpto)  -->
            <div class="row">
                <div class="col-12 mb-2">
                    <div id="ful_direCompletaD" class="form-group form-floating datosEntrega d-none">
                        <input type="text" id="ful_direCompleta" name="direCompleta" data-bs-toggle="tooltipCla" data-bs-title="Dirección de la empresa a la que se le envía o de quién recibe" placeholder="Dirección (calle, altura, piso&#10; y dpto.)" class="form-control" required>
                        <label for="direCompleta" class="fs-correo-ne">Dirección (calle, altura, piso y dpto.)</label>
                    </div>
                </div>
            </div>
            {{-- <!-- mapa  -->
                                <div id="ful_mapD2" class="col-12 d-none">
                                    <div id='ful_map'></div>
                                </div> --}}
        </div>
    </div>

    <!-- columna 2  -->
    <div class="col-12 col-lg-6 ">
        <!--  cpa  -->
        <div class="row">
            <div class="col-12 mb-2">

                <div id="ful_cpCpaD" class="form-group form-floating datosEntrega d-none">
                    <input type="text" id="ful_cpCpa" name="cpCpa" data-bs-toggle="tooltipCla" data-bs-title="Código postal del domicilio de destino del paquete consignado arriba. Solo los 4 números, por ejemplo: 1842 " placeholder="CP (CPA)" maxlength="4" class="form-control" required>
                    <label for="cpCpa" class="fs-correo-ne">CP (CPA)</label>
                </div>
            </div>
        </div>
        <!--  correo electronico  -->
        <div class="row">
            <div class="col-12 mb-2">
                <div id="ful_correoElectronicoD" class="form-group form-floating datosEntrega d-none">
                    <input type="email" id="ful_correoElectronico" name="correoElectronico" data-bs-toggle="tooltipCla" data-bs-title="Correo electrónico de la empresa o persona a la que va dirigido el paquete" value="" placeholder="Correo electrónico" class="form-control" required>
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
                        <div id="ful_codAreaD" class="form-group form-floating datosEntrega d-none">
                            <input type="text" id="ful_codArea" name="ful_codArea" minlength="2" maxlength="4" data-bs-toggle="tooltipCla" data-bs-title="Código de área del celular de la empresa o persona a la que va dirigido el paquete" placeholder="Cód. Área (sin 0)" class="form-control" required>
                            <label for="ful_codArea" class="fs-correo-ne">Cód. Área (sin 0)</label>
                        </div>
                    </div>
                    <!-- número -->
                    <div class="col-6">
                        <div id="ful_celularD" class="form-group form-floating datosEntrega d-none">
                            <input type="text" id="ful_celular" name="ful_celular" minlength="6" maxlength="8" data-bs-toggle="tooltipCla" data-bs-title="Número de teléfono celular de la empresa o persona a la que va dirigido el paquete" placeholder="Celular (sin 15)" class="form-control" required>
                            <label for="ful_celular" class="fs-correo-ne">Celular (sin 15)</label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- observaciones  -->
        <div class="row">
            <div class="col-12 mb-2">
                <div id="ful_observacionesD" class="form-group form-floating datosEntrega d-none">
                    <textarea class="form-control" data-bs-toggle="tooltipCla" data-bs-title="Observaciones que consideres necesarias acerca del domicilio de entrega" placeholder="Observacions (opcional)" id="ful_observaciones" name="observaciones" style="height:88px !important; resize: none" maxlength="30"></textarea>
                    <label for="observaciones" class="fs-correo-ne text-area">Observaciones (opcional)</label>
                </div>
            </div>
        </div>
        {{-- <!----------------------------------------------------------------------------------------->
                            <!--  nombre apellido | razon social 2 envios -->
                            <div class="row">
                                <div class="col-12 mb-2">
                                    <div id="ful_nars2D2" class="form-group form-floating datosEntrega2 d-none">
                                        <input type="text" id="ful_nars2" name="nars2" data-bs-toggle="tooltipCla" data-bs-title="Nombre de la empresa que recibirá el paquete o el nombre y apellido de la persona que lo hará" placeholder="Nombre y apellido / Razón social" class="form-control" required>
                                        <label for="nars2" class="fs-correo-ne">Nombre y apellido / Razón social</label>
                                    </div>
                                </div>
                            </div>
                            <!--  provincia 2 -->
                            <div class="row">
                                <div class="col-12 mb-2">
                                    <div id="ful_provincia2D2" class="form-group form-floating datosEntrega2 d-none">
                                        <select name="provincia2" id="ful_provincia2" data-bs-toggle="tooltipCla" data-bs-title="Provincia a la que enviás el paquete" class="form-select" required>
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
        <div id="ful_sucursalDestino2D2" class="form-group form-floating datosEntrega2 d-none">
            <select name="sucursalDestino2" id="ful_sucursalDestino2" data-bs-toggle="tooltipCla" data-bs-title="Como has marcado «Sucursal de destino» debés elegir aquí qué sucursal" class="form-select" required>
                <option value="-1" selected>-</option>
            </select>
            <label for="sucursalDestino2" class="fs-correo-ne">Sucursal de destino</label>
        </div>
    </div>
</div>

<!--  correo electronico 2  -->
<div class="row">
    <div class="col-12 mb-2">
        <div id="ful_correoElectronico2D2" class="form-group form-floating datosEntrega2 d-none">
            <input type="email" id="ful_correoElectronico2" name="correoElectronico2" data-bs-toggle="tooltipCla" data-bs-title="Correo electrónico de la empresa o persona a la que va dirigido el paquete" value="" placeholder="Correo electrónico" class="form-control" required>
            <label for="correoElectronico2" class="fs-correo-ne">Correo electrónico</label>
        </div>
    </div>
</div>
<!--  celular 2 -->
<div class="row">
    <div class="col-12 mb-2">
        <div id="ful_celular2D2" class="form-group form-floating datosEntrega2 d-none">
            <input type="text" id="ful_celular3" name="celular3" data-bs-toggle="tooltipCla" data-bs-title="Número de teléfono celular de la empresa o persona a la que va dirigido el paquete" placeholder="Celular" class="form-control">
            <label for="celular3" class="fs-correo-ne">Celular (opcional)</label>
        </div>
    </div>
</div> --}}
<!-- mapa  -->
<div id="ful_mapD2" class="col-12 d-none">
    <div id='ful_map'></div>
</div>
</div>
</div>
<div class="col-12">
    <!-- <div id="ful_verifi-cpO-cp" class="alert alert-danger d-none" role="alert">
                                <small class="text-danger">El código postal no se corresponde con la provincia.</small>
                            </div>
                            <div id="ful_verifi-ne-guardado" class="alert alert-success d-none" role="alert">
                                <small class="text-success">El envio se guardo correctamente.</small>
                            </div>
                            <div id="ful_error-ne-guardado" class="alert alert-danger d-none" role="alert">
                                <small class="text-danger">Ocurrio un error al procesar su pedido, por favor intentelo nuevamente.</small>
                            </div>
                            <div id="ful_nf_resumen_faltante" class="alert alert-danger d-none" role="alert">
                                <small class="text-danger"></small>
                            </div> -->
</div>
<!--  tipo de productos, paqar hoy , express, clasico  -->
<div id="ful_tipoProduc" class="col-12 row justify-content-center d-none mt-3 mb-4">
    <div class="col-12 col-lg-4 pb-3 pb-md-0 ps-5 ps-md-0">
        <input class="form-check-input HOY" type="radio" name="tipoProduc" value="ND" id="ful_pqHoy" disabled>
        <label class="form-check-label" for="pqHoy" style="cursor: pointer;"><small class="text-muted gilroy-medium">PAQ.AR Full Next Day</small><br><small class="text-muted" style="font-size: 12px;">En 24 horas hábiles*</small><br>
            <small id="ful_HOY" style="color: var(--color-correo-tertiary);" class="text-correo-bold d-none"></small>
        </label>
    </div>
    <div class="col-12 col-lg-4 pb-3 pb-md-0 ps-5 ps-md-0">
        <input class="form-check-input EXPRESO" type="radio" name="tipoProduc" value="EP" id="ful_pqExpress" disabled>
        <label class="form-check-label" for="pqExpress" style="cursor: pointer;"><small class="text-muted gilroy-medium">PAQ.AR Full Expreso</small><br><small class="text-muted" style="font-size: 12px;">De 1 a 3 días hábiles*</small><br>
            <small id="ful_EXPRESO" style="color: var(--color-correo-tertiary);" class="text-correo-bold d-none"></small></label>
    </div>
    <div class="col-12 col-lg-4 pb-3 pb-md-0 ps-5 ps-md-0">
        <input class="form-check-input CLASICO" type="radio" name="tipoProduc" value="CP" id="ful_pqClasic" disabled>
        <label class="form-check-label" for="pqClasic" style="cursor: pointer;"><small class="text-muted gilroy-medium">PAQ.AR Full Clásico</small><br><small class="text-muted" style="font-size: 12px;">De 2 a 5 días hábiles*</small><br>
            <small id="ful_CLASICO" style="color: var(--color-correo-tertiary);" class="text-correo-bold d-none"></small>
        </label>
    </div>
    <input type="hidden" id="ful_producTi" value="-1">
</div>
<div id="ful_nf3" class="d-none">
    <small class="text-danger fw-semibold">* Campo obligatorio</small>
</div>
<div id="mensajesfullfillment" class="d-none">
    <small class="text-danger fw-semibold"></small>
</div>
<div id="mensajesfullfillmentsucu" class="d-none">
    <small class="text-danger fw-semibold"></small>
</div>