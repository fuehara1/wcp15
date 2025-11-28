@extends('mcr.menu_completo')
@section('contenido_pagina')
    <style>
        .hide {
            display: none;
        }

        .firstGroupSep {
            margin-top: 20px;
        }

        .dvsep20 {
            height: 20px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .dvSubUsers {
            padding-top: 10px;
            padding-bottom: 10px;
        }

        #page-wrapper {
            margin: 0 auto;
            width: 90%;
        }

        .nav-link.active {
            height: 44px;
            width: 149px;
        }

        .form-floating #fdesde,
        #fhasta {
            /* height: 34px !important;
                 width: 250px !important; */
        }

        .thHeaderGrid {
            font-size: 14px;
            font-family: "Gilroy-Semibold";
        }

        tr td.table-text div.col_sm_4 {
            font-size: 14px;
            font-family: "Gilroy-Regular";
            color: #49454f;
        }

        /* input#fdesde,input#fhasta{
                 min-height: 34px;
                 height: 34px;
                   width: 250px;
                }
                #btnConsulta,#btnLimpia{
                 height: 34px;
                 padding-top: 0px !important;
                 padding-bottom: 0px !important;
                }
                input#fdesde+label,input#fhasta+label{
                 padding-bottom: 0;
                    padding-top: 5px;
                 height: 30px;
                } */
    </style>
    <script src="{{ asset('js/datelang_bootstrap.js') }}"></script>
    <script src="{{ asset('js/saldo/movimientos.js') }}"></script>
    <script src="{{ asset('js/grid/grid.js') }}"></script>
    <link rel="stylesheet" href="{{ asset('css/saldo/movimientos.css') }}" type="text/css" media="all" />
    <link rel="stylesheet" href="{{ asset('mcr/css/estilos-inputs-pill.css') }}">

    <script>
        var eltoken = "<?php echo csrf_token(); ?>";
        var laurl = "{{ url('/') }}";
    </script>
    <div class="minHContainer bg-correo-very-light-grey px-5">
        <div class="row d-flex justify-content-center">
            <div>
                <h3 class="mt-3"> {{ $titulo }}</h3>
            </div>
            <div class="mt-3 px-3">

                <ul class="nav nav-tabs" id="myTab" role="tablist">
                    <li class="nav-item col-xs-3" id="li_pendientes" role="presentation">

                        <button class="nav-link active" data-bs-toggle="tab" href="#pendientes" id="destino"
                            role="tab">
                            Saldo
                        </button>
                    </li>
                    <?php if ( session("usuario_cuentacorriente_tiene", false) ) { ?>

                    <li class="nav-item col-xs-3">
                        <a class="nav-link" href="{{ url('/cuentacorriente/movimientos') }}">
                            Cuenta corriente
                        </a>
                    </li>
                    <?php }  ?>
                </ul>
            </div>
        </div>





        <div class="row d-flex justify-content-center">
            <div class="panel panel-default">
                <div class="collapse" id="collapseExample">
                    <div id="inputsFiltros" style="margin-top: 1rem">
                        <div class="form-group row">
                            <div class="col-md-3 col-6 mb-3">
                                <div class="form-group form-floating ">
                                    <input data-checkfield="true" placeholder="Fecha desde" type="text" name="fdesde"
                                        id="fdesde" class="w-100 form-control  rounded-pill" data-date-end-date="0d"
                                        value="" maxlength="10" readonly />
                                    <label for="floatingInput">Fecha desde</label>
                                </div>
                                <div id="msgError1" class="d-none">
                                    <small class="text-danger fw-semibold">* Campo obligatorio</small>
                                </div>
                            </div>
                            <div class="col-md-3 col-6 mb-3">
                                <div class="form-group form-floating ">
                                    <input type="text" name="fhasta" placeholder="Fecha hasta" id="fhasta"
                                        class="w-100 form-control  rounded-pill" data-date-end-date="0d" value=""
                                        maxlength="10" readonly />
                                    <label for="floatingInput">Fecha hasta</label>
                                </div>
                            </div>
                            <div class="col-md-6">
								<button style="float:right;" class="btn btn-correo-primary " id="btnConsulta"
									onclick="consultar();">
									Consultar 
								</button>
                                <button style="float:right; margin-right: 10px;" class="btn btn-correo-tertiary" id="btnLimpia"
                                    onclick="limpiar();">Limpiar filtro</button>


                            </div>
                        </div>
                    </div>
                    <div class="row row-div dvsep" id="row_2">
                        <div class="col-lg-6" id="row_2_col_1"></div>
                        <div class="col-lg-6" id="row_2_col_2"></div>
                    </div>
                </div>
            </div>
        </div>


        <div class="row">
            <div class="col-lg-12">
                <div class="panel panel-default">
                    <div class="panel-body">
                        <div class="d-flex flex-row justify-content-end">
                            <p class="d-inline-flex gap-1 justify-content-end">
                                <a class="btn btn-correo-link-primary" data-bs-toggle="collapse"
                                    style="font-family:'Gilroy-Semibold'" href="#collapseExample" role="button"
                                    aria-expanded="false" aria-controls="collapseExample">
                                    <img src="{{ asset('/mcr/img/filtros.png') }}" alt="">Filtrar
                                </a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="panel-body">
            <div class="row">
                <!-- TABLA -->
                <div class="form-group text-left px-0">
                    <div style="max-height: 375px; overflow: auto;">
                        <div class="col-sm-12 dvSubUsers ">
                            <div class="table-responsive alert alert-danger" id="contenedor_tabla_error"
                                style="display:none;"></div>
                            <div class="" id="contenedor_tabla">
                                <table class="table table-hover mcr-table table-responsive h-100">
                                    <thead class="cabeceratabla text-center align-middle" style="position:sticky;top:0;">
                                        <th class="thHeaderGrid thCab" id="thfechaEntradareal"
                                            onclick="fsortTable('fechaEntradareal');" order="">
                                            Fecha
                                            <i class="fa fa-arrow-down fa-fw arrows_grilla"
                                                id="fechaEntradareal_ArrowDown" style="display:none;"></i>
                                            <i class="fa fa-arrow-up fa-fw arrows_grilla" id="fechaEntradareal_ArrowUp"
                                                style="display:none;"></i>
                                        </th>
                                        <th class="thHeaderGrid thCab" id="thimportereal"
                                            onclick="fsortTable('importereal');" order="">
                                            Monto
                                            <i class="fa fa-arrow-down fa-fw arrows_grilla" id="importereal_ArrowDown"
                                                style="display:none;"></i>
                                            <i class="fa fa-arrow-up fa-fw arrows_grilla" id="importereal_ArrowUp"
                                                style="display:none;"></i>
                                        </th>
                                        <th class="thHeaderGrid thCab" id="thtipoMovimiento"
                                            onclick="fsortTable('tipoMovimiento');" order="">
                                            Descripci&oacute;n
                                            <i class="fa fa-arrow-down fa-fw arrows_grilla" id="tipoMovimiento_ArrowDown"
                                                style="display:none;"></i>
                                            <i class="fa fa-arrow-up fa-fw arrows_grilla" id="tipoMovimiento_ArrowUp"
                                                style="display:none;"></i>
                                        </th>
                                    </thead>
                                    <tbody id="tableBody">
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- </div> -->






    <!-- </div> -->

    @include('mcr.footer2')
    @include('chatbot')

    @include('modals_containers', ['fade' => 'fade', 'size' => 'modal-lg'])
@endsection
