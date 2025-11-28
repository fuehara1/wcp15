@extends('mcr.menu_completo')
@section('contenido_pagina')
    <!-- <script src="{{ asset('js/datelang_bootstrap.js') }}"></script>	 -->
    <script src="{{ asset('js/datelang_bootstrap.js') }}?v={{ filemtime(public_path('js/datelang_bootstrap.js')) }}">
    </script>
    <script src="{{ asset('js/envios.js') }}?v={{ filemtime(public_path('js/envios.js')) }}"></script>
    <script src="{{ asset('js/envios/consulta.js') }}?v={{ filemtime(public_path('js/envios/consulta.js')) }}"></script>
    <script src="{{ asset('js/pager.js') }}?v={{ filemtime(public_path('js/pager.js')) }}"></script>
    <link rel="stylesheet"
        href="{{ asset('css/envios/consulta.css') }}?v={{ filemtime(public_path('css/envios/consulta.css')) }}"
        type="text/css" media="all" />
    <link rel="stylesheet"
        href="{{ asset('css/fulfillment/paginado.css') }}?v={{ filemtime(public_path('css/saldo/comprobantes.css')) }}"
        type="text/css" media="all" />
    <link rel="stylesheet"
        href="{{ asset('mcr/css/estilos-inputs.css') }}?v={{ filemtime(public_path('mcr/css/estilos-inputs.css')) }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script
        src="{{ asset('js/fulfillment/activador.js') }}?v={{ filemtime(public_path('js/fulfillment/activador.js')) }}">
    </script>
    <style>
        /* .terminosCondiciones{
                   position: absolute;
                   bottom: 13vh
                        } */
    </style>
    <div class="minHContainer container-fluid bg-correo-very-light-grey px-5 pb-0 envio">
        <div class="row justify-content-center">
            <div>
                <h3 class="fw-semibold mt-3">Fulfillment</h3>
            </div>
        </div>
        <div class="mt-4">
            <ul class="nav nav-tabs mb-4" id="myTab" role="tablist">
                <li class="nav-item col-xs-3">
                    <a class="nav-link" href="{{ url('/fulfillment/sku-alta/1') }}">
                        Alta SKU
                    </a>
                </li>
                <li class="nav-item col-xs-3">
                    <a class="nav-link active" href="{{ url('/fulfillment/consulta-stock') }}">
                        Consulta de stock
                    </a>
                </li>
            </ul>
            <div class="tab-content clearfix" id="tablaConsultaStock">
                <div id="stock" class=" tab-pane fade show active" role="tabpane5">

                    <!-- grid detalle consulta stock  -->
                    <div class="col-12 pt-2 ">
                        <div class="row">
                            {{-- <div class="col-lg-12">
                                <div class="panel panel-default">
                                    <div class="col-12 mb-2 d-flex justify-content-end">
                                        <input type="text" id="buscarProducto" class="form-control mx-2"
                                            placeholder="Filtrar por producto" onkeyup="filtrarTabla()">
                                        <input type="text" id="buscarSKU" class="form-control mx-2"
                                            placeholder="Filtrar por SKU" onkeyup="filtrarTabla()">
                                    </div>
                                </div>
                            </div> --}}
                            <div class="col-6 col-md-4">
                                <div class="form-group form-floating">
                                    <input id="productoSku" type="text" name="descripcion_material" class="w-100 form-control rounded-pill"
                                        placeholder="Buscar producto">
                                    <label for="floatingInput">Producto</label>
                                </div>
                            </div>
                            <div class="col-6 col-md-4">
                                <div class="form-group form-floating">
                                    <input id="sku" type="text" class="w-100 form-control rounded-pill"
                                        placeholder="Buscar SKU">
                                    <label for="floatingInput">SKU</label>
                                </div>

                            </div>
                            <div class="col-6 col-md-2">
                                <button class="btn btn-correo-tertiary" id="btnLimpiar">
                                    Limpiar filtros
                                </button>
                            </div>
                            <div class="col-6 col-md-2">
                                <button class="btn btn-correo-primary " id="btnConsulta">
                                    Buscar
                                </button>
                            </div>
                            @include('fulfillment.tabla_consulta_stock')
                        </div>
                    </div>
                </div>
                <div id="pagados" class=" tab-pane fade show active" role="tabpane5">
                </div>
            </div>
        </div>

    </div>
    <script>
        $(document).on('click', '#paginador a', function(event) {
            event.preventDefault();
            let producto = $("#productoSku").val();
            let sku = $("#sku").val();

            const dataToSend = {
                descripcion_material: producto,
                sku: sku,
                _token: '{{ csrf_token() }}'
            };
            let pageUrl = $(this).data('url'); // Obtener URL de paginación
            let pageNumber = new URL(pageUrl).searchParams.get('page'); // Extraer número de página

            let urlPaginador = '{{ url('/fulfillment/consulta-stock') }}';
            let fullUrl = urlPaginador + '/' + pageNumber;
            $("#loading").addClass("show");

            $.ajax({
                url: fullUrl,
                type: 'GET',
                data: dataToSend,
                success: function(response) {
                    $('#divListado').html(response); // Actualizar contenido sin recargar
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
            function realizarConsulta() {
                const dataToSend = {
                    descripcion_material: $("#productoSku").val(),
                    sku: $("#sku").val(),
                    _token: '{{ csrf_token() }}'
                };

                $("#loading").addClass("show");

                $.ajax({
                    url: "{{ route('consultaMaterial') }}",
                    type: "GET",
                    data: dataToSend,
                    success: function(response) {
                        $("#divListado").html(response);
                    },
                    error: function() {
                        alert("Hubo un error en la consulta.");
                    },
                    complete: function() {
                        $("#loading").removeClass("show");
                    }
                });
            }

            $("#btnConsulta").click(realizarConsulta);

            $("#btnLimpiar").click(function() {
                $("#productoSku, #sku").val("");
                realizarConsulta();
            });
        });
    </script>
    @include('chatbot')
    @include('mcr.footer2')
    @include('modals_containers', ['fade' => 'fade', 'size' => 'modal-lg'])
@endsection
