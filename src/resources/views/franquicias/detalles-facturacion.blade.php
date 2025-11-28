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
                    <h3 class="mt-3">Detalle para facturación</h3>
                </div>
            </div>

            <ul class="nav nav-tabs mt-4" id="myTab" role="tablist">
                <li class="nav-item col-xs-3" id="li_pendientes" role="presentation">
                    <button class="nav-link active" data-bs-toggle="tab" href="#pendientes" id="destino" role="tab">
                        Acumulado mes actual
                    </button>
                </li>
                <li class="nav-item col-xs-3" >
                    <a class="nav-link" href="{{url('/franquicias/detalles-facturacion-actual')}}" >
                        Pedidos meses anteriores
                    </a>
                </li>
            </ul>
            <div class="row">
                <div>
                    <div class="panel-body card-body">
                        <div class="form-group">
                            <div class="col-sm-10 mb-2 d-none">
                                Filtros de facturación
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
                                    <div class="">
                                        A continuación verás un resumen de actividad correspondiente al mes en curso, hasta el último día finalizado.
                                        <br/>
    No verás la actividad correspondiente al día de hoy.
     
                                        </p>
                                    </div>
                                    <p>
                                    <div class="table-responsive alert alert-danger" id="contenedor_tabla_error" style="display:none;"></div>
                                        <div class="table-responsive" id="contenedor_tabla">
                                            <div class="dvEnvios" style="max-height: 375px; overflow: auto; width: 60%; margin: 0 auto;">
                                                <!-- Tabla principal -->
                                                <table class="table table-hover mcr-table table-responsive" >
                                                    <thead class="cabeceratabla text-center align-middle">
                                                        <th style="width: 70%;">Descripción</th>
                                                        <th style="width: 20%;">Cantidad</th>
                                                    </thead>
                                                    <tbody>
                                                        @foreach($franquiciaConsultaActual as $i)
                                                        <tr>
                                                            <td class="table-text text-center">{{ $i->MAT_DESCRIPCION }}</td>
                                                            <td class="table-text text-center">{{ $i->CANTIDAD }}</td>
                                                        </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                                @if($subtotalCantidad != 0)
                                                <table class="table table-hover mcr-table table-responsive table-responsive-custom">
                                                    <tr style="height: 50px;">
                                                        <td class="table-text text-right" style="width: 60%; padding: 10px;"><strong>Subtotal:</strong></td>
                                                        <td class="table-text text-left" style="width: 23%; padding: 10px;"><strong>{{ $subtotalCantidad }}</strong></td>
                                                    </tr>
                                                </table> 
                                                @endif                                          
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
@endsection
