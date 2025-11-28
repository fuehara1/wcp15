@extends('mcr.menu_completo')
@section('contenido_pagina')
    @php
        $date = date('YmdHis');
    @endphp
    <style>
        .table {
            width: 100%;
            table-layout: fixed;
        }
        .table th, .table td {
            padding: 2px 5px; 
            vertical-align: middle;
        }
        .table th.id-column, .table td.id-column {
            width: 20px;
            text-align: left;
        }
        .table th.product-column, .table td.product-column {
            width: 100px;
            text-align: left;
        }
        .table th, .table td {
            width: 10px;
        }
        .table th:last-child, .table td:last-child {
            width: 180px;
        }
            .table-responsive-custom {
            width: 45%;
            margin-left: auto;
        }
        @media (max-width: 768px) {
        .table-responsive-custom {
            width: 80%;
            margin-left: auto;
        }
    }
    </style>

    <script src="{{ asset("js/franquicias/detalle-facturacion.js?date=$date") }}"></script>
    <script src="{{ asset('js/datelang_bootstrap.js') }}"></script>
    <link rel="stylesheet" href="{{ asset('mcr/css/estilos-inputs-pill.css') }}">
    <script type="text/javascript" src="{{ asset('js/jquery.mask.js') }}"></script>
    
    <script>
       
    </script>

<div class="container-fluid bg-correo-very-light-grey px-5 page-listadocomprobantes">
    <div class="envio">
        <div class="row d-flex justify-content-center">
            <div>
                <h3 class="mt-3">Detalle para facturaci&oacute;n</h3>
            </div>
        </div>
            <ul class="nav nav-tabs mt-4" id="myTab" role="tablist" style="margin-bottom: 20px;">
                <li class="nav-item col-xs-3" >
                    <a class="nav-link" href="{{url('/franquicias/detalles-facturacion')}}" >
                        Acumulado mes actual
                    </a>
                </li>
                <li class="nav-item col-xs-3" id="li_pendientes" role="presentation">
                    <button class="nav-link active" data-bs-toggle="tab" href="#pendientes" id="destino" role="tab">
                        Pedidos meses anteriores
                    </button>
                </li>
            </ul>
            <div class="row">
                <div>
                    <div class="panel-body card-body">
                        <div class="form-group">
                            <div class="col-sm-10 mb-2 d-none">
                                Filtros de facturaci&oacute;n
                            </div>
                        </div>
                        <div id="inputsFiltrosTxt"></div>
                        <div id="inputsFiltros">
                            <div class="form-group row">
                                <div class="col-md-3 col-6 mb-3">
                                    <div class="form-group form-floating">
                                        <input type="text" class="form-control rounded-pill" id="mdesde" name="mdesde" placeholder="Fecha desde" data-date-end-date="0d" value="" maxlength="10" readonly />
                                        <label for="mdesde">Fecha desde</label>
                                    </div>
                                </div>
                               
                                <div class="col-md-3 col-6 mb-3">
                                    <div class="form-group form-floating">
                                        <input type="text" name="mhasta" id="mhasta" class="form-control rounded-pill" data-date-end-date="0d" placeholder="Fecha Hasta" value="" maxlength="10" readonly />
                                        <label for="mhasta">Fecha hasta</label>
                                    </div>
                                </div>
                               
                                <div class="col-md-6">
                                    <button style="float:right;" class="btn btn-correo-primary" id="btnConsulta" onclick="consultar();">Consultar</button>
                                    <button style="float:right;" class="btn btn-correo-tertiary" id="btnLimpia" onclick="limpiar();">Limpiar filtro</button>
                                </div>
 
                                <div class="row">
                                    <div class="col-12">
                                        <div id="msgError" class="d-none">
                                            <small class="text-danger fw-semibold">* Campo obligatorio</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                   
                    <div class="row mt-4">
                        <div class="col-md-12">
                            <div class="row row-div dvsep" id="row_2">
                                <div class="col-lg-6" id="row_2_col_1"></div>
                                <div class="col-lg-6" id="row_2_col_2"></div>
                            </div>
                            <div class="form-group text-left">
                                <div class="col-sm-12">
                                    <div class="alert alert-warning" role="alert" id="msjError" style="display: none;">

                                    </div>
                                    <div class="table-responsive alert alert-danger" id="contenedor_tabla_error" style="display:none;"></div>
                                    <div class="table-responsive" id="contenedor_tabla_pedido" style="display:none;">
                                        <div class="dvEnvios" style="max-height: 375px; overflow: auto; width: 60%; margin: 0 auto;">
                                            <table class="table table-hover mcr-table table-responsive">
                                                <thead class="cabeceratabla text-center align-middle">
                                                    <tr>
                                                        <th style="width: 10%;">Descargar</th>
                                                        <th style="width: 20%;">N&deg; de Pedido</th>
                                                        <th style="width: 20%;">Fecha</th>
                                                        <th style="width: 20%;">Monto</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>                                    
                                    </div>                              
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>      
        
       
    @include('chatbot')
    @include('mcr.footer2')
    @include('svgs')
    @include('modals_containers',['fade' => 'fade','size' => 'modal-lg'])
    <script>
        var obtenerPedidosUrl = '{{ url("/franquicias/detalles-facturacion-actual/obtenerPedidos") }}';
        var descargarDocumentopdf = '{{ url("/franquicias/detalles-facturacion-actual/descargar-documento")  }}';
    </script>
@endsection
