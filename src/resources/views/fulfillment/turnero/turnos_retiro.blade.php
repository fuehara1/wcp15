@extends('mcr.menu_completo')
@section('contenido_pagina')
<!-- <script src="{{ asset('js/datelang_bootstrap.js') }}"></script>	 -->
<script src="{{ asset('js/datelang_bootstrap.js') }}?v={{ filemtime(public_path('js/datelang_bootstrap.js')) }}"></script>
<script src="{{ asset('js/envios.js') }}?v={{ filemtime(public_path('js/envios.js')) }}"></script>
<script src="{{ asset('js/envios/consulta.js') }}?v={{ filemtime(public_path('js/envios/consulta.js')) }}"></script>
<script src="{{ asset('js/pager.js') }}?v={{ filemtime(public_path('js/pager.js')) }}"></script>
<link rel="stylesheet" href="{{ asset('css/envios/consulta.css') }}?v={{ filemtime(public_path('css/envios/consulta.css')) }}" type="text/css" media="all" />
<link rel="stylesheet" href="{{ asset('css/fulfillment/nuevoEnvio.css') }}?v={{ filemtime(public_path('css/fulfillment/nuevoEnvio.css')) }}" type="text/css" media="all" />
<link rel="stylesheet" href="{{ asset('css/fulfillment/turnero.css') }}?v={{ filemtime(public_path('css/fulfillment/turnero.css')) }}" type="text/css" media="all" />
<link rel="stylesheet" href="{{ asset('css/fulfillment/paginado.css') }}?v={{ filemtime(public_path('css/saldo/comprobantes.css')) }}" type="text/css" media="all" />
<link rel="stylesheet" href="{{ asset('mcr/css/estilos-inputs.css') }}">
<meta name="csrf-token" content="{{ csrf_token() }}">
{{-- <script>
    const urlPaginador = "{{ url('/fulfillment/turnos-tabla') }}";
</script> --}}
{{-- <script src="{{ asset('js/fulfillment/paginador.js') }}?v={{ filemtime(public_path('js/fulfillment/paginador.js')) }}"></script> --}}
{{-- <script src="{{ asset('js/fulfillment/turnero/tabla_sku.js') }}?v={{ filemtime(public_path('js/fulfillment/turnero/tabla_sku.js')) }}"></script> --}}
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/locales/es.global.min.js"></script>
<script src="{{ asset('js/fulfillment/turnero/turnero.js') }}?v={{ filemtime(public_path('js/fulfillment/turnero/turnero.js')) }}"></script>
<script src="{{ asset('js/fulfillment/turnero/turnero_retiro.js') }}?v={{ filemtime(public_path('js/fulfillment/turnero/turnero_retiro.js')) }}"></script>
<style>
</style>
<div class="minHContainer container-fluid bg-correo-very-light-grey px-5 pb-0 envio">
    <div class="row align-items-stretch" style="min-height: 100%;">
        <!-- Turnero a la izquierda -->
        <div class="col-lg-4 d-flex flex-column">
            <div class="card p-4 shadow-sm h-100" style="margin-top: 20px;">
                <h4 class="fw-semibold mb-3">Fulfillment | Turnos</h4>

                    <div class="mt-4">
                    <ul class="nav nav-tabs mb-4" id="myTab" role="tablist">
                        <li class="nav-item col-xs-3">
                            <a class="nav-link {{ Request::is('fulfillment/turnos') ? 'active' : '' }}" data-value="0" href="{{ url('/fulfillment/turnos') }}">
                                Entrega
                            </a>
                        </li>
                        <li class="nav-item col-xs-3">
                            <a class="nav-link {{ Request::is('fulfillment/turnos-retiro') ? 'active' : '' }}" data-value="1" href="{{ url('/fulfillment/turnos-retiro') }}">
                                Retiro
                            </a>
                        </li>
                    </ul>
                </div>
                <input type="hidden" id="TipoSolicitud" name="TipoSolicitud" value="1">

                <div class="form-group form-floating mb-3">
                    <select id="TipoEntrega" class="form-select">
                        <option value="-1">-</option>
                        <option value="0" selected>En Planta</option>
                    </select>
                    <label for="TipoEntrega">Tipo de Entrega</label>
                </div>

                <div class="form-group form-floating mb-3">
                    <input type="email" id="correoElectronico2" name="correoElectronico2" value="{{ old('correoElectronico2', $mail) }}" placeholder="Correo electrónico" class="form-control" required>
                    <label for="correoElectronico2">Correo electrónico</label>
                </div>

                <div class="form-group form-floating mb-3">
                    <input type="tel" id="celular2" name="celular2" value="{{ old('celular2', $telefono) }}" placeholder="Celular" class="form-control" pattern="^\+?[\d]{10,15}$" maxlength="15" required>
                    <label for="celular2">Celular</label>
                </div>

                <div class="form-group mb-3" id="check-quientrae">
                    <label class="fs-correo-ne mb-1 d-block">¿Quién retirará la mercadería?</label>
                    <div class="d-flex flex-wrap gap-3">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="quientrae" id="yo" value="1" checked>
                            <label class="form-check-label" for="yo">Yo</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="quientrae" id="proveedor" value="0" >
                            <label class="form-check-label" for="proveedor">Proveedor (Servicio tercerizado)</label>
                        </div>
                    </div>
                    <div class="form-group form-floating mb-3" id="nameproveedor" hidden>
                            <input type="text" id="nameproveedor" name="nameproveedor" placeholder="Nombre Proveedor" class="form-control" maxlength="40">
                            <label for="nameproveedor">Nombre Proveedor</label>
                        </div>
                </div>

                <div id="bloque-cuando-trae">
                    <label id="title-trae" class="fs-correo-ne mb-1 d-block">¿Cuándo vas a retirar la mercadería?</label>
                        <div class="form-group form-floating mb-3 mt-2">                    
                            <input id="cuando-trae" type="text" class="form-control rounded-pill" placeholder="dd/mm/aaaa - hh:mm" readonly>
                            <label for="cuando-trae">dd/mm/aaaa - hh:mm</label>
                        </div>
                </div>

                {{-- @if ($errors->any())
                    <div class="alert alert-danger mt-2">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif --}}

            </div>
        </div>
<div class="col-lg-8 d-flex flex-column" style="margin-top: 20px;">
        @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
    @endif
    <div id="mensaje" class="alert" style="display: none; margin-top: 20px;"></div>

    {{-- @if ($errors->any())
        <div class="alert alert-danger">
            <div>{{ $errors->first() }}</div>
        </div>
    @endif --}}
    <div id="contenedorTablaSkuNuevo" class="mt-3 estilo-colecta">
        <h4>Código de artículo</h3>
        <p>Selecciona los productos que vas a entregar en el almacén </p>
            <div id="contenedorFiltrosTablaSku">
                <div id="filtrosTablaSku">
                    <div class="filtros-wrapper">
                        <div class="form-group form-floating">
                            <input id="productoSku" type="text" class="form-control rounded-pill input-filtro" placeholder="Producto">
                            <label for="productoSku">Producto</label>
                        </div>

                        <div class="form-group form-floating">
                            <input id="sku" type="text" class="form-control rounded-pill input-filtro" placeholder="SKU">
                            <label for="sku">SKU</label>
                        </div>

                        <div class="form-group filtros-acciones">
                            <button class="btn btn-correo-tertiary" id="btnLimpiarRetiro">Limpiar filtros</button>
                            <button class="btn btn-correo-primary" id="btnConsultaRetiro">Buscar</button>
                        </div>
                    </div>
                </div>
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <div>{{ $errors->first() }}</div>
                    </div>
                @endif
            </div>
            <div class="panel-body position-relative" id="divListado">
                    
                                @if (!empty($datos_sku))
                                @include('fulfillment.turnero.tabla_sku_retiro')
                                @endif
            </div>
        </div>

            <div class="d-flex justify-content-center gap-3 mt-auto">
                <button type="button" id="btn-pagar" class="btn btn-correo-primary">
                    Pagar
                </button>
                <button type="button" class="btn btn-correo-tertiary" id="btn-cancelar">
                    Cancelar
                </button>
            </div>
</div>
</div>
</div>
@include('chatbot')
<input type="hidden" id="estadoEnvio" value="">
<form id="formPagar" action="{{ url('checkout') }}" method="POST">
    {{ csrf_field() }}
    <input type="hidden" id="id_envios" name="id_envios" value="">
</form>
@include('fulfillment.turnero.modales.turno_modal_calendar')
@include('fulfillment.turnero.modales.turno_modal_exito')
@include('fulfillment.turnero.modales.turno_modal_cancelar')
@include('mcr.footer2')
<?php //echo $modals; 
   ?>
<script>
    window.csrfToken = '{{ csrf_token() }}';
    // window.getTablaTurnosUrl = '{{ route('getTablaTurnos') }}';
    window.urlHome = "{{ url('/message-home') }}";
    const nroClienteActual = "{{ isset($nrocliente) ? $nrocliente : '' }}";
    const urlPaginadorRetiro = "{{ url('/fulfillment/turnos-retiro') }}";
    window.urlMisEnviosCheckout = "{{ url('/misEnviosCheckout') }}";
    var urlGuardarEnvioRetiro = '{{ route("guardaEnvioTurnoRetiro") }}';
    var urlGuardarTurno = '{{ route("guardarTurno") }}';

        $(document).ready(function () {
        $(document).on('click', 'a', function (e) {
            const href = $(this).attr('href');
            if (href && href.includes('/fulfillment/turnos')) {
                // console.log('ingreso');
                localStorage.removeItem('cantidades_sku');
                localStorage.removeItem('filtros_turnero');
            }
        });
    });
</script>
@include('modals_containers',['fade' => 'fade','size' => 'modal-lg'])
@endsection
