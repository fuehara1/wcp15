<style>
    .tabenvios {
        list-style: none;
        padding: 0;
        position: relative;
        max-width: 600px;
        margin: 20px auto 26px;
        border: none;
    }

    .tabenvios li.lienvios::after {
        background: #8a8a8a;
        bottom: 0;
        content: "";
        display: inline-flex;
        height: 4px;
        position: absolute;
        top: 12px;
        z-index: -1;
        transition: all 0.3s;
    }

    /* Envios (Step 1) */
    .tabenvios li#li_internacionales_envio::after {
        right: calc(70% - 8%);
        width: 24%;
    }

    .tabenvios li#li_internacionales_envio.visited::after {
        background: var(--color-correo-secondary);
        right: calc(70% - 8%);
        width: 24%;
    }

    /* Destino (Step 2) */
    .tabenvios li#li_internacionales_destino::after {
        right: calc(46% - 9%);
        width: 26%;
    }

    .tabenvios li#li_internacionales_destino.visited::after {
        background: var(--color-correo-secondary);
        right: calc(46% - 9%);
        width: 26%;
    }

    /* Producto (Step 3) */
    .tabenvios li#li_internacionales_producto::after {
        right: calc(19% - 5%);
        width: 22%;
    }

    .tabenvios li#li_internacionales_producto.visited::after {
        background: var(--color-correo-secondary);
        right: calc(19% - 5%);
        width: 22%;
    }


    .accordion-button::after {
        display: none;
    }

    /* Crea la flecha a la izquierda */
    .accordion-button::before {
        content: "";
        display: inline-block;
        width: 1.25rem;
        height: 1.25rem;
        margin-right: .5rem;
        background-color: #152663;
        -webkit-mask: var(--bs-accordion-btn-icon) no-repeat center;
        -webkit-mask-size: 1.25rem;
        mask: var(--bs-accordion-btn-icon) no-repeat center;
        mask-size: 1.25rem;
        transform: rotate(-90deg);
        transition: transform .2s ease-in-out;
    }

    /* Cuando se abre, rota */
    .accordion-button:not(.collapsed)::before {
        transform: rotate(0deg);
    }

    .accordion-button,
    .accordion-button:not(.collapsed),
    .accordion-button:focus {
        box-shadow: none;
    }

    .accordion-item {
        border: none;
    }

    #addProducto {
        font-size: 16px;
        color: #152663;
        font-family: 'Gilroy-SemiBold';
    }

    .titulo-producto {
        color: #152663;
        font-size: 16px;
        font-family: 'Gilroy-SemiBold';

    }

    .text-muted {
        font-family: 'Gilroy-Regular';
        color: #000000;
        font-size: 14px;
    }

    #addProducto .mas {
        font-size: 30px;
        margin-right: 5px;
        line-height: 0;
        vertical-align: middle;
    }

    .tabenvios li.visited i {
        display: block;
        /* height: 20px;
  width: 22px; */
        height: 25px !important;
        width: 25px !important;
        text-align: center;
        margin: 0 auto;
        background: #ffffff;
        line-height: 30px;
        font-size: 11px !important;
        border-radius: 50%;
        border: 3.2px solid var(--color-correo-secondary) !important;
    }

    .tabenvios li i {
        display: block;
        /* height: 20px;
  width: 22px; */
        height: 28px;
        width: 23px;
        text-align: center;
        margin: 0 auto;
        background: #ffffff;
        line-height: 30px;
        font-size: 22px;
        border-radius: 50%;
    }

    .tabenvios li i::before {
        font-weight: bold !important;
    }

    .tabenvios li.active i {
        height: 25px !important;
        width: 25px !important;
        line-height: 30px;
        background: #fff;
        border: 3.2px solid var(--color-correo-primary) !important;
        font-size: 11px !important;
    }

    .bi::before {
        font-weight: bold !important;
    }
</style>
<div class=" fs-5 fw-semibold" style="padding: 0.5rem 1rem ;">
    <span id="titulo-internacionales" style="font-weight:bold;">Origen</span>
</div>

<div class="card-body text-center p-1 p-md-5">
    <div class="row mb-2">
        <div class="col-12">
            <ul id="ulinternacionales" class="nav nav-tabs justify-content-around tabenvios" role="tablist">
                <li id="li_internacionales_envio" role="presentation" class="active lienvios">
                    <a id="envio" href="#internacionales_panel1" aria-controls="internacionales_panel1" role="tab" data-bs-toggle="tab" class="botontabsel botonLi1">
                        <i class="bi bi-circle-fill"></i>
                        <!-- <p>Origen</p> -->
                    </a>
                </li>
                <li id="li_internacionales_destino" role="presentation" class="lienvios">
                    <a id="destino" href="#internacionales_panel2" aria-controls="internacionales_panel2" role="tab" data-bs-toggle="tab" class="botontab botontab-estadoinicial botonLi2">
                        <i class="bi bi-circle"></i>
                        <!-- <p>Destino</p> -->
                    </a>
                </li>
                <li id="li_internacionales_producto" role="presentation" class="lienvios">
                    <a id="producto" href="#internacionales_panel3" aria-controls="internacionales_panel3" role="tab" data-bs-toggle="tab" class="botontab botontab-estadoinicial botonLi3">
                        <i class="bi bi-circle"></i>
                        <!-- <p>Paquete</p> -->
                    </a>
                </li>
                <li id="li_internacionales_servicio" role="presentation" class="lienvios">
                    <a id="servicio" href="#internacionales_panel4" aria-controls="internacionales_panel4" role="tab" data-bs-toggle="tab" class="botontab botontab-estadoinicial botonLi4">
                        <i class="bi bi-circle"></i>
                        <!-- <p>Servicio</p> -->
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <form id="internacionales_form1" method="POST" action="{{ url('/') }}/genrotuloIntern">
        {{ csrf_field() }}
        <div class="row">
            <!--Panel 1-->
            <div class="tab-content datos px-2 px-md-5">
                <div class="alert alert-info alert-dismissable fade show" style="display:none;" id="internacionales_divalerta">
                    <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                    <p id="internacionales_mensaje_alerta"></p>
                </div>
                <p class="mensaje-pickup"></p>
                <div id="internacionales_panel1" class="tab-pane px-2 px-md-5 active show internacionales_panel" role="tabpanel">
                    <div class="row mb-2">
                        <div class="col-12">
                            <div class="form-group form-floating">
                                <input id="internacionales_nombre_origen" type="text" class="form-control" name="internacionales_nombre_origen"
                                    placeholder="Nombre/s y Apellido/s" maxlength="35" required
                                    title="El nombre de la empresa que realiza el envío o si lo realizás vos, tu nombre y apellido"
                                    data-checkfield="true">
                                <label for="nombre_origen">Nombre/s y Apellido/s</label>
                            </div>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-12">
                            <div class="form-group form-floating">
                                <input id="internacionales_empresa_origen" type="text" class="form-control" name="internacionales_empresa_origen"
                                    placeholder="Empresa/firma" maxlength="35"
                                    title="El nombre de la empresa que realiza el envío o si lo realizás vos, tu nombre y apellido"
                                    data-checkfield="true">
                                <label for="internacionales_empresa">Empresa/firma</label>
                            </div>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-12">
                            <div class="form-group form-floating">
                                <input id="internacionales_direccion_origen" type="text" class="form-control" name="internacionales_direccion_origen"
                                    placeholder="Dirección" maxlength="35" required
                                    title="Dirección"
                                    data-checkfield="true">
                                <label for="internacionales_empresa">Dirección</label>
                            </div>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-12">
                            <div class="form-group form-floating">
                                <input id="internacionales_telefono_origen" type="text" class="form-control" name="internacionales_telefono_origen"
                                    placeholder="N° de teléfono" required
                                    title="N° de teléfono"
                                    data-checkfield="true">
                                <label for="internacionales_empresa">N° de teléfono</label>
                            </div>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-12">
                            <div class="form-group form-floating">
                                <input id="internacionales_codigo_postal_origen" type="text" class="form-control" name="internacionales_codigo_postal_origen"
                                    placeholder="Código Postal" maxlength="4" required
                                    title="Código Postal"
                                    data-checkfield="true">
                                <label for="internacionales_empresa">Código Postal</label>
                            </div>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-12">
                            <div class="form-group form-floating">
                                <!-- onChange="cambioSucursal('origen','')"  -->
                                <select class="form-select" name="internacionales_ciudad_origen" name="internacionales_ciudad_origen" id="internacionales_ciudad_origen"
                                    required
                                    title="Elegí la provincia desde donde enviás"
                                    data-checkfield="true">
                                    <option value="" selected="selected">Seleccione</option>
                                    @foreach ($provincias as $provincia)
                                    <option value="{{ $provincia['codigo'] }}">{{ $provincia['nombre'] }}</option>
                                    @endforeach
                                </select>
                                <label for="internacionales_ciudad_origen">Ciudad</label>
                            </div>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-12">
                            <div class="form-group form-floating">
                                <input id="internacionales_pais_origen" value="Argentina" type="text" class="form-control" name="internacionales_pais_origen"
                                    placeholder="País" required
                                    title="País"
                                    data-checkfield="true"
                                    disabled>
                                <label for="internacionales_empresa">País</label>
                            </div>
                        </div>
                    </div>


                    <div class="row mb-2 text-start">
                        <div class="col-12">
                            <div id="internacionales_panel1-errors" class="d-none">
                                <small class="text-danger fw-semibold">* Campo obligatorio</small>
                            </div>
                        </div>
                    </div>
                    <div id="internacionales_panel1-errors-back" class="alert alert-danger d-none">
                        <p style="white-space: pre-line;"></p>
                    </div>


                </div>

                <div id="internacionales_panel2" class="tab-pane px-2 px-md-5 internacionales_panel" role="tabpanel">
                    <div class="row mb-2">
                        <div class="col-12">
                            <div class="form-group form-floating">
                                <input id="internacionales_nombre_destino" type="text" class="form-control" name="internacionales_nombre_destino"
                                    placeholder="Nombre/s y Apellido/s" maxlength="35" required
                                    title="El nombre de la empresa que realiza el envío o si lo realizás vos, tu nombre y apellido"
                                    data-checkfield="true">
                                <label for="nombre_origen">Nombre/s y Apellido/s</label>
                            </div>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-12">
                            <div class="form-group form-floating">
                                <input id="internacionales_razon_social_destino" type="text" class="form-control" name="internacionales_razon_social_destino"
                                    placeholder="Razón social" maxlength="35"
                                    title="El nombre de la empresa que realiza el envío o si lo realizás vos, tu nombre y apellido"
                                    data-checkfield="true">
                                <label for="internacionales_empresa">Razón social</label>
                            </div>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-12">
                            <div class="form-group form-floating">
                                <input id="internacionales_direccion_destino" type="text" class="form-control" name="internacionales_direccion_destino"
                                    placeholder="Dirección" maxlength="35" required
                                    title="Dirección"
                                    data-checkfield="true">
                                <label for="internacionales_empresa">Dirección</label>
                            </div>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-12">
                            <div class="form-group form-floating">
                                <input id="internacionales_telefono_destino" type="text" class="form-control" name="internacionales_telefono_destino"
                                    placeholder="N° de teléfono" maxlength="12" required
                                    title="N° de teléfono"
                                    data-checkfield="true">
                                <label for="internacionales_empresa">N° de teléfono</label>
                            </div>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-12">
                            <div class="form-group form-floating">
                                <select class="form-select" name="internacionales_pais_destino" id="internacionales_pais_destino"
                                    required>
                                    <option value="" selected="selected">Seleccione</option>

                                </select>
                                <label for="internacionales_pais_destino">País</label>
                            </div>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-12">
                            <div class="form-group form-floating">
                                <!-- onChange="cambioSucursal('destino','')"  -->
                                <select class="form-select" name="internacionales_ciudad_destino" id="internacionales_ciudad_destino"
                                    required
                                    title="Elegí la provincia desde donde enviás">
                                </select>
                                <label for="internacionales_ciudad_destino">Ciudad</label>
                            </div>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-12">
                            <div class="form-group form-floating">
                                <input id="internacionales_codigo_postal_destino" type="text" class="form-control" name="internacionales_codigo_postal_destino"
                                    placeholder="Código Postal" maxlength="35" required
                                    title="Código Postal"
                                    data-checkfield="true">
                                <label for="internacionales_empresa">Código Postal</label>
                            </div>
                        </div>
                    </div>
                    <div class="row mb-2 text-start">
                        <div class="col-12">
                            <div id="internacionales_panel2-warnning" class="d-none">
                                <small class="text-danger fw-semibold">Los envíos a Estados Unidos se encuentran
                                    momentáneamente suspendidos.
                                </small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- PASO 3 -->
                <div id="internacionales_panel3" class="tab-pane px-2 px-md-5 internacionales_panel" role="tabpanel">
                    <!-- <div class="row mb-2">
                    <div class="col-12">
                        <div class="form-group form-floating">
                            <input id="internacionales_peso_paquete" type="text" class="form-control" name="internacionales_peso_paquete"
                                placeholder="Peso (Kg)" maxlength="35" required
                                data-checkfield="true">
                            <label for="nombre_origen">Peso (Kg)</label>
                        </div>
                    </div>
                </div>
                <div class="row mb-2">
                    <div class="col-12">
                        <div class="form-group form-floating">
                            <input id="internacionales_medidas_paquete" type="text" class="form-control" name="internacionales_medidas_paquete"
                                placeholder="Medidas (cm)(Largo/Alto/Ancho) " maxlength="35" required
                                data-checkfield="true">
                            <label for="nombre_origen">Medidas (cm)(Largo/Alto/Ancho) </label>
                        </div>
                    </div>
                </div>
                <div class="row mb-2">
                    <div class="col-12">
                        <div class="form-group form-floating">
                            <input id="internacionales_valor_paquete" type="text" class="form-control" name="internacionales_valor_paquete"
                                placeholder="Valor (en dólares)" maxlength="35" required
                                data-checkfield="true">
                            <label for="nombre_origen">Valor (en dólares)</label>
                        </div>
                    </div>
                </div>
                <div class="row mb-2">
                    <div class="col-12">
                        <div class="form-group form-floating">
                            <input id="internacionales_valor_letra_paquete" type="text" class="form-control" name="internacionales_valor_letra_paquete"
                                placeholder="Valor (en letras) " maxlength="35" required
                                data-checkfield="true">
                            <label for="nombre_origen">Valor (en letras) </label>
                        </div>
                    </div>
                </div>
                <div class="row mb-2">
                    <div class="col-12">
                        <div class="form-group form-floating">
                             <select class="form-select" name="internacionales_contenido_paquete" name="internacionales_contenido_paquete" id="internacionales_contenido_paquete"
                                required
                                title="Elegí la provincia desde donde enviás">
                             </select>
                            <label for="internacionales_contenido_paquete">Descripción del contenido</label>
                        </div>
                    </div>
                </div>
                <div class="row mb-2">
                    <div class="col-12">
                        <div class="form-group form-floating">
                            <input id="internacionales_detalle_paquete" type="text" class="form-control" name="internacionales_detalle_paquete"
                                placeholder="Detalle" maxlength="35" required
                                data-checkfield="true">
                            <label for="nombre_origen">Detalle</label>
                        </div>
                    </div>
                </div>
                <div class="row mb-2">
                    <div class="col-12">
                        <div class="form-group form-floating">
                            <input id="internacionales_cantidad_paquete" type="text" class="form-control" name="internacionales_cantidad_paquete"
                                placeholder="Cantidad" maxlength="35" required
                                data-checkfield="true">
                            <label for="nombre_origen">Cantidad</label>
                        </div>
                    </div>
                </div>
                <div class="row mb-2">
                    <div class="col-12">
                        <div class="form-group form-floating">
                             <select class="form-select" name="internacionales_categoria_paquete" name="internacionales_categoria_paquete" id="internacionales_categoria_paquete"
                                required
                                title="Elegí la provincia desde donde enviás">
                             </select>
                            <label for="internacionales_categoria_paquete">Categoria de envío</label>
                        </div>
                    </div>
                </div>
                <div class="row mb-2">
                    <div class="col-12">
                        <div class="form-group form-floating">
                            <input id="internacionales_observaciones_paquete" type="text" class="form-control" name="internacionales_observaciones_paquete"
                                placeholder="Observaciones" maxlength="35" required
                                data-checkfield="true">
                            <label for="nombre_origen">Observaciones</label>
                        </div>
                    </div>
                </div> -->
                    <div class="accordion" id="productosAccordion">
                        <!-- Template oculto -->
                        <div class="accordion-item producto-item d-none" id="productoTemplate">
                            <h2 class="accordion-header">
                                <div class="d-flex justify-content-between align-items-center w-100">
                                    <button class="accordion-button collapsed px-0"
                                        type="button"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#producto1"
                                        aria-expanded="false"
                                        aria-controls="producto1">
                                        <span class="titulo-producto">Producto uno</span>
                                    </button>
                                    <button type="button" class="btn btn-link text-danger fw-bold eliminar-producto">
                                        Eliminar
                                    </button>
                                </div>
                            </h2>
                            <div class="accordion-collapse collapse">
                                <div class="accordion-body px-0">

                                    <!-- Valor -->
                                    <div class="form-group form-floating mb-2">
                                        <input type="text" class="form-control" name="valor_paquete[]" placeholder="Valor (USD)" required disabled>
                                        <label>Valor (en dólares)</label>
                                    </div>

                                    <!-- Valor en letras -->
                                    <div class="form-group form-floating mb-2">
                                        <input type="text" class="form-control" name="valor_letra_paquete[]" placeholder="Valor en letras" required disabled>
                                        <label>Valor (en letras)</label>
                                    </div>

                                    <!-- Descripción -->
                                    <div class="form-group form-floating mb-2">
                                        <select class="form-select" name="contenido_paquete[]" required disabled>
                                            <option value="">Seleccione</option>
                                            <option value="Documentos">Documentos</option>
                                            <option value="Ropa">Ropa</option>
                                            <option value="Otro">Otro</option>
                                        </select>
                                        <label>Descripción del contenido</label>
                                    </div>

                                    <!-- Detalle -->
                                    <div class="form-group form-floating mb-2">
                                        <input type="text" class="form-control" name="detalle_paquete[]" placeholder="Detalle" required disabled>
                                        <label>Detalle</label>
                                    </div>

                                    <!-- Cantidad -->
                                    <div class="form-group form-floating mb-2">
                                        <input type="text" class="form-control" name="cantidad_paquete[]" placeholder="Cantidad" required disabled>
                                        <label>Cantidad</label>
                                    </div>


                                    <!-- Observaciones -->
                                    <div class="form-group form-floating mb-2">
                                        <input type="text" class="form-control" name="observaciones_paquete[]" placeholder="Observaciones" disabled>
                                        <label>Observaciones</label>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Botón añadir producto -->
                    <div class="text-start">
                        <button type="button" class="btn ps-0" id="addProducto">
                            <span class="mas">+</span> Añadir producto
                        </button>
                    </div>

                    <!-- Texto de ayuda -->
                    <p class="mt-2 text-muted small text-start">
                        Una vez que termines de cargar los productos, completa con el peso y las medidas totales del paquete. <br><br>
                        Debés configurar el peso de tus productos en kilogramos. Ejemplo: un envío que pesa 500 gramos debe ser ingresado como 0,5 kg.
                    </p>
                    <!-- Medidas -->
                    <div class="row mb-2">
                        <div class="col-12">
                            <div class="form-group form-floating">
                                <input id="internacionales_peso_paquete" type="text" class="form-control" name="internacionales_peso_paquete"
                                    placeholder="Peso total del paquete (Kg)" required data-checkfield="true">
                                <label for="internacionales_peso_paquete">Peso total del paquete (Kg)</label>
                            </div>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-4">
                            <div class="form-group form-floating">
                                <input id="internacionales_largo" type="text" class="form-control" name="internacionales_largo"
                                    placeholder="Largo (cm)" required data-checkfield="true">
                                <label for="internacionales_largo">Largo (cm)</label>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="form-group form-floating">
                                <input id="internacionales_alto" type="text" class="form-control" name="internacionales_alto"
                                    placeholder="Alto (cm)" required data-checkfield="true">
                                <label for="internacionales_alto">Alto (cm)</label>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="form-group form-floating">
                                <input id="internacionales_ancho" type="text" class="form-control" name="internacionales_ancho"
                                    placeholder="Ancho (cm)" required data-checkfield="true">
                                <label for="internacionales_ancho">Ancho (cm)</label>
                            </div>
                        </div>
                    </div>

                    <!-- Categoría -->
                    <div class="row mb-2">
                        <div class="col-12">
                            <div class="form-group form-floating mb-2">
                                <select class="form-select" name="categoria_paquete" required required data-checkfield="true">
                                    <option value="">Seleccione</option>
                                    <option value="Documentos">Documentos</option>
                                    <option value="Mercadería">Mercadería</option>
                                </select>
                                <label>Categoría de envío</label>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- PASO 4 -->
                <div id="internacionales_panel4" class="tab-pane px-2 px-md-5 internacionales_panel" role="tabpanel">
                    <div class="form-group form-floating mb-2">
                        <select class="form-select" id="tipo_form" name="tipo_form" required disabled>
                        </select>
                        <label>servicio</label>
                    </div>
                </div>



            </div>
        </div>
    </form>
    <div class="row mb-2">
        <div class="col-12 row justify-content-center pt-4">
            <!-- <div class="col-12 col-lg-6 text-lg-start text-center my-2">
                <button type="button" class="btn btn-correo-tertiary btn-cancelar-envios">
                    Cancelar
                </button>
            </div> -->
            <div class="col-12 col-lg-3 text-lg-end text-center my-2">
                <button type="button"
                    id="internacional_btn_atras"
                    class="btn btn-correo-secondary boton-siguiente btn-atras-envios">
                    Atrás
                </button>
            </div>
            <div class="col-12 col-lg-3 text-lg-start text-center my-2 px-0">
                <button id="internacional_btn_siguiente"
                    type="button"
                    class="btn btn-correo-primary btn-siguiente-envios boton-siguiente btn-siguiente-envios"
                    style="width: 165px;">
                    siguiente
                </button>
            </div>
        </div>
    </div>
    <form id="internacionales_form" method="POST" action="/genrotulointern">
        {{ csrf_field() }}
        <!-- Inputs hidden que se completarán con JS -->
        <input type="hidden" name="nombre_origen" id="hidden_internacionales_nombre_origen">
        <input type="hidden" name="empresa_origen" id="hidden_internacionales_empresa_origen">
        <input type="hidden" name="direccion_origen" id="hidden_internacionales_direccion_origen">
        <input type="hidden" name="telefono_origen" id="hidden_internacionales_telefono_origen">
        <input type="hidden" name="codigo_postal_origen" id="hidden_internacionales_codigo_postal_origen">
        <input type="hidden" name="ciudad_origen" id="hidden_internacionales_ciudad_origen">

        <input type="hidden" name="nombre_destino" id="hidden_internacionales_nombre_destino">
        <input type="hidden" name="razon_social_destino" id="hidden_internacionales_razon_social_destino">
        <input type="hidden" name="direccion_destino" id="hidden_internacionales_direccion_destino">
        <input type="hidden" name="telefono_destino" id="hidden_internacionales_telefono_destino">
        <input type="hidden" name="codigo_postal_destino" id="hidden_internacionales_codigo_postal_destino">
        <input type="hidden" name="ciudad_destino" id="hidden_internacionales_ciudad_destino">

        <input type="hidden" name="peso_paquete" id="hidden_internacionales_peso_paquete">
        <input type="hidden" name="medidas_paquete" id="hidden_internacionales_medidas_paquete">
        <input type="hidden" name="valor_paquete" id="hidden_internacionales_valor_paquete">
        <input type="hidden" name="valor_letra_paquete" id="hidden_internacionales_valor_letra_paquete">
        <input type="hidden" name="contenido_paquete" id="hidden_internacionales_contenido_paquete">
        <input type="hidden" name="detalle_paquete" id="hidden_internacionales_detalle_paquete">
        <input type="hidden" name="cantidad_paquete" id="hidden_internacionales_cantidad_paquete">
        <input type="hidden" name="categoria_paquete" id="hidden_internacionales_categoria_paquete">
        <input type="hidden" name="observaciones_paquete" id="hidden_internacionales_observaciones_paquete">
    </form>
</div>