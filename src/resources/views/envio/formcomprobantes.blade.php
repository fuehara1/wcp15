@extends('mcr.menu_completo')
@section('contenido_pagina')
<script src="{{ asset('js/datelang_bootstrap.js') }}"></script>
@php
$date = date("YmdHis")
@endphp

<script src="{{ asset("js/saldo/comprobantes.js?date=$date") }}"></script>
<script src="{{ asset('js/grid/grid.js') }}"></script>
<link rel="stylesheet" href="{{ asset('css/saldo/comprobantes.css') }}" type="text/css" media="all" />
<link rel="stylesheet" href="{{ asset('mcr/css/estilos-inputs-pill.css') }}">

<script>
var templateurl = "listadocomprobantes";
var eltoken = "<?php echo csrf_token() ?>";
var laurl= "{{ url('/') }}";
</script>
@include('svgs')	
<style>
	@media screen and (max-width: 340px) {
  #btnLimpia {
	margin-right: 0; /* No aplica margen */

  }
}

/* Media query para pantallas de 341px hacia arriba */
@media screen and (min-width: 341px) {
  #btnLimpia {
	margin-right: 10px; /* Aplica un margen de 10px */

  }
}
</style>
<div class="container-fluid bg-correo-very-light-grey px-5 page-listadocomprobantes">
	<div class="envio">
		{{-- row d-flex justify-content-center --}}
		<div class="row d-flex justify-content-center">
			<div >
				{{-- col-md-9 col-md-offset-2-2 --}}
				<h3 class="mt-3"><!--span class="fa fa-tags fa-fw" style="font-size:2em;vertical-align:middle;color:#aaa"></span--><?php echo $titulo; ?></h3>
			</div>
		</div>
		<!-- Bootstrap Boilerplate... -->
		<div class="row ">
			{{-- col-lg-9  --}}
			<div>
				<!-- Current Envios -->
					<div class="">
						<div class="mt-2 mb-3">
							{{-- <p><b>La generación del comprobante puede demorar.</b></p> --}}
							<p style="color:#49454f;">La generación del comprobante puede demorar.</p>
						</div>
						<div class="panel-body card-body">
							<div class="form-group">
								<div class="col-sm-10 mb-2 d-none">
									Filtros de comprobantes
								</div>
							</div>
							<div id="inputsFiltrosTxt" ></div>
							<div id="inputsFiltros" >
								<div class="form-group row">
									{{-- <label class="col-sm-1 control-label">Fecha desde</label>    --}}
									<div class="col-md-3 col-6 mb-3">
										<div class="form-group form-floating">
										<input type="text" class="form-control rounded-pill" id="fdesde" name="fdesde" placeholder="Fecha desde"  data-date-end-date="0d" value="" maxlength="10" readonly />
										<!-- <input type="text" class="form-control rounded-pill" id="fdesde" name="fdesde" placeholder="Fecha desde"  data-date-end-date="0d"  maxlength="10" > -->

										<label for="floatingInput">Fecha desde</label>
										</div>
									</div>
									{{-- <label class="col-sm-1 control-label">Fecha hasta</label>    --}}
									<div class="col-md-3 col-6 mb-3">
										<div class="form-group form-floating">
										<input type="text" name="fhasta" id="fhasta" class="form-control rounded-pill" data-date-end-date="0d" placeholder="Fecha Hasta" value="" maxlength="10" readonly />
										<label for="floatingInput">Fecha hasta</label>
										</div>
									</div>
									{{-- <div class="col-sm-2">
										<button class="btn btn-correo-primary" id="btnConsulta" onclick="consultar();" style="margin-bottom:5px;min-width:205px;">Consultar comprobantes</button>
										<button class="btn btn-correo-primary" id="btnLimpia" onclick="limpiar();" style="margin-bottom:5px;min-width:205px;" ><!--i class="fa fa-btn fa fa-archive"></i-->&nbsp;Limpiar b&uacute;squeda</button>
									</div> --}}
									<!-- <div class="col-md-3 col-6 mb-3">
										<div class="form-floating h-100 flex-column d-flex justify-content-center">
											<div class="form-floating  d-flex  justify-content-center">
												<button class="btn btn-correo-tertiary" id="btnLimpia" onclick="limpiar();"  >Limpiar filtro</button>
                                            </div>
                                        </div>
                                    </div>
									<div class="col-md-3 col-6 mb-3">
										<div class="d-flex h-100 flex-column justify-content-center">
											<div class="form-floating   d-flex justify-content-center" >
												<button class="btn btn-correo-primary" id="btnConsulta"   > Comprobantes</button>
											</div>
										</div>
									</div> -->
                                    <div class="col-md-6">
										<!-- <div class="form-floating h-100 flex-column d-flex justify-content-center">
											<div class="form-floating  d-flex  justify-content-center"> -->
											<button style="float:right;" class="btn btn-correo-primary" id="btnConsulta" onclick="consultar(undefined);"  > Consultar</button>
	
                                            <!-- </div>
                                        </div> -->
                                    <!-- </div>
									<div class="col-md-3 col-6 mb-3"> -->
										<!-- <div class="d-flex h-100 flex-column justify-content-center">
											<div class="form-floating   d-flex justify-content-center" > -->
											<button style="float:right;" class="btn btn-correo-tertiary" id="btnLimpia" onclick="limpiar();"  >Limpiar filtro</button>
											<!-- </div>
										</div> -->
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
					</div>
					<div class="row mt-4">
						<div class="col-md-12">
							<div class="row row-div dvsep" id="row_2"><div class="col-lg-6" id="row_2_col_1"></div><div class="col-lg-6" id="row_2_col_2"></div></div>
							<div class="form-group text-left">
								<div class="col-sm-12">
									<div class="table-responsive alert alert-danger" id="contenedor_tabla_error" style="display:none;" ></div>
									<div class="table-responsive" id="contenedor_tabla" >
										<div class="dvEnvios" style="max-height: 375px; overflow: auto;">
										<table class="table table-hover mcr-table table-responsive envio-table" >
											<thead class="cabeceratabla text-center align-middle" style="display: none"> 
												{{-- <tr> --}}
													<th class="col-sm-1 table-header text-left">
													Descargar
													</th>
													<th class="thHeaderGrid thCab table-header" id="thnroLegalFactura" onclick="fsortTable('nroLegalFactura');" order="" >
														N° de factura 
														<i class="fa fa-arrow-down fa-fw arrows_grilla" id="nroLegalFactura_ArrowDown" style="display:none;" ></i>
														<i class="fa fa-arrow-up fa-fw arrows_grilla" id="nroLegalFactura_ArrowUp" style="display:none;" ></i>
													</th>
													<th class="thHeaderGrid thCab table-header" id="thfechaHoraDocumentoreal" onclick="fsortTable('fechaHoraDocumentoreal');" order="" >
														Fecha 
														<i class="fa fa-arrow-down fa-fw arrows_grilla" id="fechaHoraDocumentoreal_ArrowDown" style="display:none;" ></i>
														<i class="fa fa-arrow-up fa-fw arrows_grilla" id="fechaHoraDocumentoreal_ArrowUp" style="display:none;" ></i>
													</th>												
													<th class="thHeaderGrid thCab table-header" id="thhoraDocumento" onclick="fsortTable('horaDocumento');" order="" >
														Hora
														<i class="fa fa-arrow-down fa-fw arrows_grilla" id="horaDocumento_ArrowDown" style="display:none;" ></i>
														<i class="fa fa-arrow-up fa-fw arrows_grilla" id="horaDocumento_ArrowUp" style="display:none;" ></i>
													</th>
													<th class="thHeaderGrid thCab table-header" id="thmontoreal" onclick="fsortTable('montoreal');" order="" >
														Monto
														<i class="fa fa-arrow-down fa-fw arrows_grilla" id="montoreal_ArrowDown" style="display:none;" ></i>
														<i class="fa fa-arrow-up fa-fw arrows_grilla" id="montoreal_ArrowUp" style="display:none;" ></i>
													</th>
													<th class="thHeaderGrid thCab table-header" id="thtipoDocumento" onclick="fsortTable('tipoDocumento');" order="" >
														Tipo Documento
														<i class="fa fa-arrow-down fa-fw arrows_grilla" id="tipoDocumento_ArrowDown" style="display:none;" ></i>
														<i class="fa fa-arrow-up fa-fw arrows_grilla" id="tipoDocumento_ArrowUp" style="display:none;" ></i>
													</th>
													
												{{-- </tr> --}}
											</thead>
											<tbody id="tableBody" ></tbody>
										</table>	
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
			</div>
			{{-- <div class="col-lg-12 text-center">
				<button class="btn btn-success" id="btnGoBack" onclick="goto('{{ url('/') }}/{{ $goback }}');">
					<!--i class='fa fa-tachometer fa-tachometer'></i><i class='fa fa-angle-left fa-fw'></i-->{{ $gobacktxt }}</a>
				</button><br/><br/>
			</div> --}}
		</div>
	</div>
</div>
@include('chatbot')

@include('mcr.footer2')
<?php echo $modals; ?>
@endsection
