@extends('mcr.menu_completo')
@section('contenido_pagina')
<!-- <script src="{{ asset('js/datelang_bootstrap.js') }}"></script>	 -->
<script src="{{ asset('js/datelang_bootstrap.js') }}?v={{ filemtime(public_path('js/datelang_bootstrap.js')) }}"></script>
<link rel="stylesheet" href="{{ asset('css/envios/consulta.css') }}?v={{ filemtime(public_path('css/envios/consulta.css')) }}" type="text/css" media="all" />
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="stylesheet" href="{{ asset('mcr/css/estilos-inputs.css') }}?v={{ filemtime(public_path('mcr/css/estilos-inputs.css')) }}">
<link rel="stylesheet" href="{{ asset('css/fulfillment/nuevoEnvio.css') }}?v={{ filemtime(public_path('css/saldo/comprobantes.css')) }}" type="text/css" media="all" />
<link rel="stylesheet" href="{{ asset('css/fulfillment/paginado.css') }}?v={{ filemtime(public_path('css/saldo/comprobantes.css')) }}" type="text/css" media="all" />
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
<!-- <script src="{{ asset('js/fulfillment/nuevo_envio/nuevo_envio.js') }}?v={{ filemtime(public_path('js/fulfillment/nuevo_envio/nuevo_envio.js')) }}"></script> -->
<script src="{{ asset('js/fulfillment/nuevo_envio/tabla_sku.js') }}?v={{ filemtime(public_path('js/fulfillment/nuevo_envio/tabla_sku.js')) }}"></script>

<style>
    .loading-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: -10;
        opacity: 0;
        transition: opacity 0.3s ease-in-out;
    }

    .loading-overlay.show {
        z-index: 10;
        visibility: visible;
        opacity: 1;
    }

    .tipoProducto-error {
        border: 1px solid red;
    }
</style>
<div id="ful_mosDes2" class="row justify-content-start d-none">
    <small id="ful_DN" class=" text-muted">-</small>
    <input type="hidden" id="rsDestino" value="">
    <small id="ful_DU" class=" text-muted">-</small>
</div>
<div class="container-fluid bg-correo-very-light-grey">

    <div id="prin" class="row justify-content-center ">

        <div class="col-12 col-md-6 px-1 px-5 carga pe-0">
            <div class="row">
                <div class="col-12">
                    <h3 class="mt-3">Fulfillment </h3>
                </div>
                <div class="">
                    <div class="col-12 col-md-4 row justify-content-start ms-0 ms-md-1" style="border-bottom: 3px solid #FFCE00;">
                        <button id="envioIndividual_ff" class="btn-ne col-6 nav-link">Individual</button>
                        <a href="{{ url('/fulfillment/enviosMasivos') }}" class="btn-ne-n col-6 nav-link">Masivo</a>
                    </div>
                </div>
            </div>
            <div id="origen">

            </div>
            <div id="pedido">

                @include('fulfillment.nuevo_envio.pedido')
            </div>
            <div id="eDestino" class=" col-12 row jsutify-content-center d-none">
                @include('fulfillment.nuevo_envio.destino')
            </div>


        </div>
        <div id="resumenMobile" class="col-12 col-md-6 resumen ">
            @include('fulfillment.nuevo_envio.resumen')

        </div>
        <div class="col-12 col-md-6 px-1 px-5 carga ">
            <div class="row col-12">
                <div id="div_errores">
                    <small class="text-danger fw-semibold" id="ful_errores_tabla">

                    </small>
                </div>
            </div>
            <div class="row justify-content-center ">
                <div class="col-3 col-md-6 text-start pt-1 ">
                    <!--a href="{{ url('/message-home') }}" class="btn-ne-c fw-semibold">Cancelar</a-->
                    <a id="cancelarButton" href="{{ url('/message-home') }}" class="btn btn-correo-tertiary fw-semibold">Cancelar</a>
                </div>
                 <?php
    $skusValidos = false;

    ?>
   @isset($datos_sku)
      <?php
   $skusValidos = collect($datos_sku)->contains(function ($item) {
        return intval($item->habilitado) === 1 && intval($item->disponible) > 0;
    });
    ?>
    @endisset
                <div class="col-9 col-md-6 text-end ">
                    <!--button id="prev" class="btn-atras-ne fw-semibold  d-none">Atrás</button-->
                    <button id="prev" class="btn btn-correo-secondary fw-semibold  d-none botonDimensiones">Atrás</button>
                    <!--button id='next' class="btn-ne-s fw-semibold">Siguiente</button-->
                    <button id='next' class="btn btn-correo-primary fw-semibold botonDimensiones {{ !$skusValidos ? 'disabled' : '' }}">
                        Siguiente
                    </button>
                </div>
            </div>
        </div>
        <div id="resumenMobile" class="col-12 col-md-6 resumen ">
            <div class="">
                <div class="row justify-content-center   mx-3 mx-md-2 px-md-4 ">
                    <div class="col-10 px-0">
                        <form id="formPagar" name="formPagar" action="{{ url('checkout') }}" method="post">
                            {{-- <form id="formPagar" name="formPagar"  method="post" onsubmit="return false;" >--}}
                            {{ csrf_field() }}

                            <input type="hidden" id="fil_id_envios" name="id_envios" value="">
                            <button type="button" id="pagar" class="col-12 fw-semibold btn-pagar-d" onclick="ful_formPago()">Pagar</button>
                        </form>

                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css"
    integrity="sha512-xodZBNTC5n17Xt2atTPuE1HxjVMSvLVW9ocqUKLsCC5CXdbqCmblAshOMAS6/keqq/sMZMZ19scR4PsZChSR7A=="
    crossorigin="" />
<script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"
    integrity="sha512-XQoYMqMTK8LvdxXYG3nZ448hOEQiglfqkJs1NOQV44cWnUrBc8PkAOcXy20w0vlaXaVUearIOBhiXZ5V3ynxwA=="
    crossorigin=""></script>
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

    $(document).ready(function() {

        $("#btnConsulta").click(function() {
            let contadores = $("#hiddenContadores").val();
            let producto = $("#productoSku").val();
            let sku = $("#sku").val();
            const dataToSend = {
                contadores: contadores,
                descripcion_material: producto,
                sku: sku,
                _token: '{{ csrf_token() }}'
            };
            $("#loading").addClass("show");
            $.ajax({
                url: "{{ route('nuevoEnvioFulfillment') }}",
                type: "GET",
                data: dataToSend,
                success: function(response) {
                    $("#divListado").html(response);
                },
                error: function() {
                    alert("Hubo un error en la consulta.");
                },
                complete: function() {
                    $("#loading").remove("show");
                }
            });
        });
        $("#btnLimpiar").click(function() {
            $("#productoSku").val("");
            $("#sku").val("");
            let contadores = $("#hiddenContadores").val();
            let producto = $("#productoSku").val();
            let sku = $("#sku").val();
            const dataToSend = {
                contadores: contadores,
                descripcion_material: producto,
                sku: sku,
                _token: '{{ csrf_token() }}'
            };
            $("#loading").addClass("show");
            $.ajax({
                url: "{{ route('nuevoEnvioFulfillment') }}",
                type: "GET",
                data: dataToSend,
                success: function(response) {
                    $("#divListado").html(response);
                },
                error: function() {
                    alert("Hubo un error en la consulta.");
                },
                complete: function() {
                    $("#loading").remove("show");
                }
            });
        });
        seccionActual()
    });

    function seccionActual() {
        $("#lienvio").addClass("visited");
        $("#lienvio").removeClass("active");

        $("#lidestino").addClass("active");

        if (!$("#divPedido").hasClass("d-none")) {
            $("#lidestino").addClass("active");
            $("#lidestino").removeClass("visited");
            $("#liproducto").removeClass("active");
            $("#liproducto").removeClass("visited");

            console.log("visto lidestino");
        }

        if (!$("#eDestino").hasClass("d-none")) {
            console.log("visto liproducto");
            $("#lidestino").removeClass("active");

            $("#lidestino").addClass("visited");
            $("#liproducto").addClass("visited");
            $("#liproducto").addClass("active");

        }

        // 🔄 Actualizar iconos
        $("#lidestino, #lienvio, #liproducto").each(function() {
            const li = $(this);
            const icon = li.find("i");

            if (li.hasClass("active") || li.hasClass("visited")) {
                icon.removeClass("bi bi-circle").addClass("bi bi-circle-fill");
            } else {
                icon.removeClass("bi bi-circle-fill").addClass("bi bi-circle");
            }
        });
    }

  $(document).on('click', '#paginador a', function(event) {
    event.preventDefault();

    let producto = $("#productoSku").val();
    let sku = $("#sku").val();
    let contadores = $("#hiddenContadores").val();
    const dataToSend = {
        contadores: contadores,
        descripcion_material: producto,
        sku: sku,
        _token: '{{ csrf_token() }}'
    };

    let pageUrl = $(this).data('url');
    let pageNumber = new URL(pageUrl).searchParams.get('page');

    // ahora no lo metemos en la URL, lo pasamos en el body
    let urlPaginador = '{{ url("/fulfillment/nuevo-envio") }}' + '/' + pageNumber;

    $("#loading").addClass("show");

    $.ajax({
        url: urlPaginador,
        type: 'POST',  // 👈 cambiamos a POST
        data: dataToSend, // 👈 ahora viaja en el body
        success: function(response) {
            $('#divListado').html(response);
        },
        error: function(xhr, status, error) {
            console.error("Error en la paginación:", error);
        },
            complete: function() {
                $("#loading").remove("show");
            }
        });
    });

    $(document).ready(function() {
        console.log("ORIGEN SUCU");
        parametro_origen = <?php echo json_encode($parametro_origen); ?>;
        console.log(parametro_origen);
        $('input[name="tipoProduc"]').on('change', function() {
            const seleccionado = $('input[name="tipoProduc"]:checked').val();
            $('#tipo_producto').val(seleccionado);
        });
        console.log("test0-0")

        fulNuevosEnvios();
        if (existeSucursalCabecera) {
            // console.log(test['codigoSucursal']);
            // console.log(test);
            var test1 = 1;
            var valorSeleccionado = $("#selectSucursalProvOrigen option:selected").val();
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
                                // console.log("sfsd")
                                $opcion.attr("selected", "selected");
                            }
                            $("#sucursalOrigen").append($opcion);
                        });

                        //si no tiene pickup, sino me carga la sucursal por defecto
                        if (test1 != 1) {
                            $("#sucursalOrigen").change();
                        } else {
                            $("#checkPickUp").change();
                        }

                        var e2 = $("#sucursalProvinciaOrigen option:selected").val();
                        provinciaCabecera = $("#sucursalProvinciaOrigen option:selected").val();
                        // console.log(e2);
                        $("#input_origen_provincia").val(e2);
                        var e1 = $("#sucursalOrigen").val();
                        // console.log(e1);
                        $("#cp_origen").val($("#sucursalOrigen option:selected").attr("class"));
                        $("#input_origen_sucursal").val($("#sucursalOrigen option:selected").val());

                        if (test1 != 1 && e1 != "-1" && e2 != "-1") {
                            var po = $("#sucursalProvinciaOrigen option:selected").text();
                            var soT = $("#sucursalOrigen option:selected").text();
                            var n = "SUC: " + soT + ", " + po;

                            $("#dire").val(n);
                            $("#direL").text(n);

                            console.log(n);
                        }
                        if (isEditing) {
                            // $("#sucursalOrigen").val(sucOrigen);
                            // if (!document.querySelector("#mapSuc").children.length > 0) {
                            //     initMapSucOrigen();
                            // }

                            // $("#sucursalOrigen").change();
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
        datasku = <?php echo json_encode($_enviosSKU); ?>;

        sucOrigen = modEnvioData['origen_sucursal'];
        sucDestino = modEnvioData['destino_cp'];
        sucDestinoNue = modEnvioData['destino_sucursal'];
        isEditing = true;
        envioID = modEnvioData['id'];
        // if (isEditing) {
        //     if (modEnvioData["tipo_entrega"] == "sucursal") {
        //         // $("#ful_provincia2").val(modEnvioData["destino_provincia"]);
        //         // $("#ful_provincia2").change();
        //         // ful_setUpPointCla();
        //         if (!document.querySelector("#ful_map").children.length > 0) {
        //             ful_initMap();
        //         }
        //     } else {
        //         // provincia dest
        //         $("#ful_provincia").val(modEnvioData["destino_provincia"]);

        //         // cpCpa dest
        //         $("#ful_cpCpa").val(modEnvioData["destino_cp"]);

        //         // activate change
        //         $("#ful_provincia").change();
        //     }
        // }
        fulInitModEnvio();
        @endif

        $("#next").on("click", function() {
            let pesoTotal = obtenerPesoTotal(document.getElementById("hiddenContadores").value);
        if(pesoTotal >= 30){
            $('#ful_errores_tabla').text('Los productos solicitados superan el peso maximo de 30kg del envio');
            // restaurarValoresAnteriores();
            return false
        }
            console.log(parametro_origen.CODIGO_POSTAL)
            if ($('#ful_tipoEntrega').val() == 'sucursal') {
                if ($("#ful_provincia2").val() != '-1' && $("#ful_sucursalDestino2").val() != '-1') {
                    //recotizo envio a sucursal
                    $("#ful_sucursalDestino2").change();
                }
                
                
            }
            // $("#next").attr("disabled", "disabled")
            if ($(this).text() === "Guardar") {

                console.log("peso")

                console.log($("#pesoDS").val())
                // console.log($("#largoDS").val())

                // console.log($("#anchoDS").val())
                // console.log($("#alturaDS").val())

                let validado = validarInputs()
                if (validado) {
                    $("#nf3").addClass("d-none");

                    $('#ful_errores_tabla').text('');

                    let tipoEntrega = $("#ful_tipoEntrega").val();
                    $("#tipoDestino").val(tipoEntrega);
                    if (tipoEntrega === 'sucursal') {
                        console.log(parametro_origen.CODIGO_POSTAL)
                        console.log("TESTEO CODIGO POSTAL ORI")
                        // $("#destino_nombre").val($("#ful_nars2").val());
                        // $("#destino_telefono").val($("#ful_celula2r").val());
                        // $("#destino_celular").val($("#ful_celular2").val());
                        // $("#destino_mail").val($("#ful_correoElectronico2").val());
                        // $("#destino_cp").val($("#sucursalDestino2").val());
                        // $("#origen_nombre").val("tortuguitas"); // ok
                        $("#origen_nombre").val(parametro_origen.SUC_NOMBRE); // ok
                        $("#origen_fantasia").val();
                        $("#origen_mail").val(); //-> buscar
                        // $("#input_origen_provincia").val("B"); // codigo provincia de la sucursal
                        $("#input_origen_provincia").val(parametro_origen.SUC_PROVINCIA); // codigo provincia de la sucursal
                        // $("#input_origen_sucursal").val("O6123"); // codigo sucursal
                        $("#input_origen_sucursal").val(parametro_origen.CODIGO_SUCURSAL); // codigo sucursal
                        $("#cpOrigenSucu").val($("#ful_cp_origen").val()); // se pasa vacio xq es p/domicilio.
                        $("#origenPickup").val($("#ful_codigoProO").val());
                        $("#remitente_localidad").val();
                        $("#remitente_provincia").val();
                        $("#remitente_cp").val();
                        $("#origen_observaciones").val(); //--> no se esta usando en el nuevo modelo
                        $("#pesoDS").val();
                        $("#largoDS").val();
                        $("#anchoDS").val();
                        $("#alturaDS").val();
                        $("#valorDS").val();
                        $("#tipoDestino").val($("#ful_tipoEntrega").val());
                        $("#destino_nombre").val($("#ful_nars2").val());
                        $("#destino_provincia").val($("#ful_provincia2").val());
                        $("#retiraensucu").val("S");
                        $("#destino_sucursal").val(
                            $("#ful_sucursalDestino2 option:selected").attr("class")
                        );
                        $("#cpDestiSucu").val(); //-> $('#sucursalDestino2').val() codigo postal de la sucursal
                        $("#destino_lockers").val();
                        $("#destino_localidad").val($("#ful_localidad").val());
                        $("#destino_direccion").val($("#ful_direCompleta").val());
                        $("#destino_calle").val();
                        $("#destino_altura").val();
                        $("#destino_piso").val();
                        $("#destino_departamento").val();
                        $("#destino_observaciones").val($("#ful_observaciones").val());
                        $("#destino_cp").val($("#ful_sucursalDestino2").val());
                        $("#destino_cod_area").val();
                        $("#destino_telefono").val($("#ful_celular3").val()); //Numero de Celular
                        $("#destino_cod_area_celular").val($("#ful_codArea2").val());
                        $("#destino_celular").val($("#ful_celular3").val());
                        $("#destino_mail").val($("#ful_correoElectronico2").val());
                        // $("#postalOrigen").val("1667");
                        $("#postalOrigen").val(parametro_origen.CODIGO_POSTAL);
                        $("#postalDestino").val($("#ful_sucursalDestino2").val());
                        $("#val_destino").val($("#ful_tipoEntrega").val());
                        $("#nrOfer").val($("#ful_nroOpcional").val());
                        // $("#tipo_producto").val("ND");

                        //------------------------------------------------------------------------------//

                        $("#origen_mail").val($("#ful_correoElectronico").val());

                    } else if (tipoEntrega === 'domicilio') {
                        // $("#destino_nombre").val($("#ful_nars").val());
                        // $("#destino_telefono").val($("#ful_celular").val());
                        // $("#destino_celular").val($("#ful_celular").val());
                        // $("#destino_mail").val($("#ful_correoElectronico").val());
                        // $("#destino_cp").val($("#ful_cpCpa").val());
                        // $("#origen_nombre").val($("#inputOrigen").val()); 
                        // $("#origen_nombre").val("totuguitas"); // ok
                        $("#origen_nombre").val(parametro_origen.SUC_NOMBRE); // ok
                        $("#origen_fantasia").val();
                        $("#origen_mail").val(); //-> buscar
                        $("#input_origen_provincia").val(parametro_origen.SUC_PROVINCIA); // harcodeado
                        $("#input_origen_sucursal").val(); // esto no es necesario xq tiene pickup
                        $("#cpOrigenSucu").val(); // se pasa vacio xq es p/domicilio.
                        $("#origenPickup").val($("#ful_codigoProO").val());
                        $("#remitente_localidad").val();
                        $("#remitente_provincia").val();
                        $("#remitente_cp").val();
                        $("#origen_observaciones").val(); //--> no se esta usando en el nuevo modelo
                        $("#pesoDS").val();
                        $("#largoDS").val();
                        $("#anchoDS").val();
                        $("#alturaDS").val();
                        $("#valorDS").val();
                        $("#tipoDestino").val($("#ful_tipoEntrega").val());
                        $("#destino_nombre").val($("#ful_nars").val());
                        $("#destino_provincia").val($("#ful_provincia").val());
                        $("#retiraensucu").val("N");
                        $("#destino_sucursal").val();
                        $("#cpDestiSucu").val();
                        $("#destino_lockers").val();
                        $("#destino_localidad").val($("#ful_localidad").val());
                        $("#destino_direccion").val($("#ful_direCompleta").val());
                        $("#destino_calle").val($("#ful_direCompleta").val());
                        // $("#destino_altura").val("SN");
                        $("#destino_altura").val("-");
                        $("#destino_piso").val();
                        $("#destino_departamento").val();
                        $("#destino_observaciones").val($("#ful_observaciones").val());
                        $("#destino_cp").val($("#ful_cpCpa").val());
                        $("#destino_cod_area").val();
                        $("#destino_telefono").val($("#ful_celular").val());
                        $("#destino_cod_area_celular").val($("#ful_codArea").val());
                        $("#destino_celular").val($("#ful_celular").val());
                        $("#destino_mail").val($("#ful_correoElectronico").val());
                        // $("#postalOrigen").val("1667");
                        $("#postalOrigen").val(parametro_origen.CODIGO_POSTAL);
                        $("#postalDestino").val($("#ful_cpCpa").val());
                        $("#val_destino").val($("#ful_tipoEntrega").val());
                        $("#nrOfer").val($("#ful_nroOpcional").val());
                        // $("#tipo_producto").val("ND");
                    }

                    ful_guardarEnvio();
                    return;
                } else {
                    $('#ful_errores_tabla').text('*Campos son obligatorios');
                    $("#ful_nf3").removeClass("d-none");

                }
            }
            // Primera vez: cambio de pantalla
            let estaVacio = validarVacioSku()
            if (estaVacio) {
                calcularCantidadPedidos();
                $("#divPedido").removeClass("trueTwo").addClass("d-none");
                $("#eDestino").removeClass("d-none");
                $('#ful_errores_tabla').text('');

                $("#prev").removeClass("d-none");
                $(this).text("Guardar");
                $("#next").attr("disabled", "disabled")
            }
            seccionActual();

        });
        $("#prev").on("click", function() {
             $("#next")
      .removeAttr("disabled")
            $("#divPedido").removeClass("trueTwo");
            $("#divPedido").removeClass("d-none");
            $("#eDestino").addClass("d-none");
            $("#prev").addClass("d-none");
            $("#next").text("Siguiente");
            seccionActual();
        });



        function validarVacioSku() {
            let value = $('#hiddenContadores').val();
            console.log(value);
            $("#pagar")
      .removeAttr("disabled")
            // Check if the value is empty
            if (!value) {
                $('#ful_errores_tabla').text('Se necesita agregar al menos un producto');
                return false;
            }

            // If the value is not empty, try to parse it
            let rawValue;
            try {
                // Check if value is valid JSON, or use an empty array if it's not
                rawValue = value.trim() ? JSON.parse(value) : [];
            } catch (e) {
                console.error("Error parsing JSON:", e); // Log the error for debugging
                $('#ful_errores_tabla').text('Error al procesar los productos');
                return false;
            }

            // Check if the parsed value is empty
            if (!rawValue || rawValue.length === 0) {
                $('#ful_errores_tabla').text('Se necesita agregar al menos un producto');
                return false;
            }

            return true;
        }

        function calcularCantidadPedidos() {
            let skus = JSON.parse($('#hiddenContadores').val());
            let total = 0;
            skus.forEach((element) => {
                total += element.cantidad;
            });
            $('#mediL').text(total);
            console.log("Total de cantidades:", total);
            $("#mosPaq").click();

        }
        $("#ful_ediPaq").on("click", function() {
            $("#divPedido").removeClass("trueTwo");
            $("#divPedido").removeClass("d-none");
            $("#eDestino").addClass("d-none");
            $("#prev").addClass("d-none");
            $("#next").removeAttr("disabled")
            $("#next").text("Siguiente");
            seccionActual();
        });
        $("#ful_ediDes").on("click", function() {
            //  calcularCantidadPedidos();
            $("#divPedido").removeClass("trueTwo").addClass("d-none");
            $("#eDestino").removeClass("d-none");
            $('#ful_errores_tabla').text('');

            $("#prev").removeClass("d-none");
            $("#next").text("Guardar");

            seccionActual();
        });
       
    });
</script>
<script src="{{ asset('js/fulfillment/nuevo_envio/nuevo_envio.js') }}?v={{ filemtime(public_path('js/fulfillment/nuevo_envio/nuevo_envio.js')) }}"></script>
@include('modals_containers',['fade' => 'fade','size' => 'modal-lg'])
@endsection
