@extends('layouts.app_correo')
@section('content')
<script src="{{ asset('js/datelang_bootstrap.js') }}"></script>
<script src="{{ asset('js/saldo/comprobantes.js') }}"></script>
<script src="{{ asset('js/grid/grid.js') }}"></script>
<link rel="stylesheet" href="{{ asset('css/saldo/comprobantes.css') }}" type="text/css" media="all" />
<script>
var templateurl = "listadocomprobantes";
var eltoken = "<?php echo csrf_token() ?>";
var laurl= "{{ url('/') }}";
</script>
<div class="envio">
    <div class="row">
		<div>
			<h1 class="page-header"><!--span class="fa fa-tags fa-fw" style="font-size:2em;vertical-align:middle;color:#aaa"></span--><?php echo $titulo; ?></h1>
		</div>
    </div>
    <!-- Bootstrap Boilerplate... -->
    <div class="row">
         <div class="col-lg-12">
            <!-- Current Envios -->
                <div class="panel panel-default">
                    <div class="panel-heading">
						<p><b>La generación del comprobante puede demorar.</b></p>
                    </div>
                    <div class="panel-body">
						<div class="form-group">
							<div class="col-sm-10">
								Filtros de comprobantes
							</div>
						</div>
						<div class="row row-div dvsep" id="row_1"><div class="col-lg-6" id="row_2_col_1"></div><div class="col-lg-6" id="row_2_col_2"></div></div>
						<div id="inputsFiltrosTxt" ></div>
						<div id="inputsFiltros" >
							<div class="form-group">
								<label class="col-sm-1 control-label">Fecha desde</label>   
								<div class="col-sm-2">
									<input type="text" name="fdesde" id="fdesde" class="form-control" data-date-end-date="0d" value="" maxlength="10" readonly />
								</div>
								<label class="col-sm-1 control-label">Fecha hasta</label>   
								<div class="col-sm-2">
									<input type="text" name="fhasta" id="fhasta" class="form-control" data-date-end-date="0d" value="" maxlength="10" readonly />
								</div>
								<div class="col-sm-4">
									<button class="btn btn-success" id="btnConsulta" onclick="consultar();" style="margin-bottom:5px;min-width:205px;">Consultar comprobantes</button>
									<button class="btn btn-success" id="btnLimpia" onclick="limpiar();" style="margin-bottom:5px;min-width:205px;" ><!--i class="fa fa-btn fa fa-archive"></i-->&nbsp;Limpiar b&uacute;squeda</button>
								</div>
							</div>
						</div>
						<div class="row row-div dvsep" id="row_2"><div class="col-lg-6" id="row_2_col_1"></div><div class="col-lg-6" id="row_2_col_2"></div></div>
						<div class="row row-div dvsep" id="row_2"><div class="col-lg-6" id="row_2_col_1"></div><div class="col-lg-6" id="row_2_col_2"></div></div>
						<div class="form-group text-left">
							<div class="col-sm-12">
								<div class="table-responsive" id="contenedor_tabla_error" style="display:none;" ></div>
								<div class="table-responsive" id="contenedor_tabla" >
									<table class="table table-striped envio-table" >
										<thead> 
											<th>
												<div class="col-sm-1 text-left">
												Descargar
												</div>
												<div class="col-sm-2 text-right thHeaderGrid thCab" id="thnroLegalFactura" onclick="fsortTable('nroLegalFactura');" order="" >
													Nro de factura 
													<i class="fa fa-arrow-down fa-fw arrows_grilla" id="nroLegalFactura_ArrowDown" style="display:none;" ></i>
													<i class="fa fa-arrow-up fa-fw arrows_grilla" id="nroLegalFactura_ArrowUp" style="display:none;" ></i>
												</div>
												<div class="col-sm-2 text-right thHeaderGrid thCab" id="thfechaHoraDocumentoreal" onclick="fsortTable('fechaHoraDocumentoreal');" order="" >
													Fecha 
													<i class="fa fa-arrow-down fa-fw arrows_grilla" id="fechaHoraDocumentoreal_ArrowDown" style="display:none;" ></i>
													<i class="fa fa-arrow-up fa-fw arrows_grilla" id="fechaHoraDocumentoreal_ArrowUp" style="display:none;" ></i>
												</div>												
												<div class="col-sm-2 text-right thHeaderGrid thCab" id="thhoraDocumento" onclick="fsortTable('horaDocumento');" order="" >
													Hora
													<i class="fa fa-arrow-down fa-fw arrows_grilla" id="horaDocumento_ArrowDown" style="display:none;" ></i>
													<i class="fa fa-arrow-up fa-fw arrows_grilla" id="horaDocumento_ArrowUp" style="display:none;" ></i>
												</div>
												<div class="col-sm-2 text-right thHeaderGrid thCab" id="thtipoDocumento" onclick="fsortTable('tipoDocumento');" order="" >
													Tipo Documento
													<i class="fa fa-arrow-down fa-fw arrows_grilla" id="tipoDocumento_ArrowDown" style="display:none;" ></i>
													<i class="fa fa-arrow-up fa-fw arrows_grilla" id="tipoDocumento_ArrowUp" style="display:none;" ></i>
												</div>
												<div class="col-sm-2 text-right thHeaderGrid thCab" id="thmontoreal" onclick="fsortTable('montoreal');" order="" >
													Monto
													<i class="fa fa-arrow-down fa-fw arrows_grilla" id="montoreal_ArrowDown" style="display:none;" ></i>
													<i class="fa fa-arrow-up fa-fw arrows_grilla" id="montoreal_ArrowUp" style="display:none;" ></i>
												</div>
											</th>
										</thead>
										<tbody id="tableBody" ></tbody>
									</table>	
								</div>
							</div>
						</div>
					</div>
				</div>
        </div>
        <div class="col-lg-12 text-center">
			<button class="btn btn-success" id="btnGoBack" onclick="goto('{{ url('/') }}/{{ $goback }}');">
				<!--i class='fa fa-tachometer fa-tachometer'></i><i class='fa fa-angle-left fa-fw'></i-->{{ $gobacktxt }}</a>
			</button><br/><br/>
        </div>
    </div>
</div>
<?php echo $modals; ?>
@endsection
