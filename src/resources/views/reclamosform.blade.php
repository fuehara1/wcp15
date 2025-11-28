@extends('mcr.menu_completo')
@section('contenido_pagina')
<script src="{{ asset('js/datelang_bootstrap.js') }}"></script>
<script src="{{ asset('js/envios.js') }}"></script>
<script src="{{ asset('js/grid/grid.js') }}"></script>
<script src="{{ asset('js/pager.js') }}"></script>
@php
$date = date("YmdHis")
@endphp

<script src="{{ asset("js/reclamos/reclamosform.js?date=$date") }}"></script>

<link rel="stylesheet" href="{{ asset('css/reclamos/reclamosform.css') }}" type="text/css" media="all" />
<link rel="stylesheet" href="{{ asset('mcr/css/estilos-inputs-pill.css') }}">

<script>
	var reclamosformtokn = '<?php echo csrf_token() ?>';
	var recformurl = "{{ url('/') }}";
	var pag = "0";
	var sortc = "FECHA_CREACION";
	var sortr = "1";
	var templateurl = "reclamosform";
	var eltoken = "<?php echo csrf_token() ?>";
	var laurl = "{{ url('/') }}";
	var urlreclamosnogrid = "{{ url('/reclamos') }}";
	var urlreclamosnotn = "{{ url('/contacto') }}";
	var urlreclamosff = "{{ url('/reclamosformff') }}";
	$("body").addClass('bg-correo-very-light-grey')
	//V201805311154
</script>
<style>
	/* #containerStep2 .row>* {
		padding: 12px;
	} */
	.footer2{
    position: fixed;
    width: calc(100% - 6em);
    bottom: 0;
    margin-top: 3em;
}
#motivo{
	font-size: 14px;
	font-family: 'Gilroy-Regular';
	color: #49454f;
}
.form-floating input, .form-floating select, .form-floating + label{
	font-size: 14px !important;

}
.tituloOficio{
	font-size: 16px;
	font-family: 'Gilroy-Regular';
	color: #49454f;
}
select.form-control {
    -webkit-appearance: menulist-button;
    appearance: menulist-button;
}
.thHeaderGrid{
	font-family: 'Gilroy-Semibold';
	color: #191919;
	font-size: 14px !important;
}
.table-text.text-center div{
	padding: 18px 0px;
    /* width: max-content; */
	margin: 0 auto;
	color: #49454f;
	font-size: 14px !important;
}
.table-text.text-center div:not(:first-child) {
	width: max-content;

}
@media screen and (max-width:767px) {
  	 .footer2{
        width: 100%;
    }
}
</style>
{{-- @include('svgs') --}}
<div class="container-fluid minHContainer bg-correo-very-light-grey page-reclamos" style="padding-bottom: 0;">
	<div class="row d-flex justify-content-center px-5">
		<div class=" ps-0">
			{{-- <h1 class="page-header">Contacto, sugerencias y reclamos</h1> --}}

			<h3 class="fw-semibold mt-3" style="color: #191919;    margin-bottom: 0;">Reclamos</h3>
		</div>
		<!-- <div class="card p-4 mb-4" id="containerStep1" style="background-color: #fafafa;"> -->
		<div class=" p-4 mb-4" id="containerStep1" style="background-color: #fafafa;">
			<div class="card-body">
				<div class=" tituloOficio text-center py-4" >
	                <!-- Datos del Oficio Judicial -->
	                Ingresá tu solicitud
					</div>
				<div class="row justify-content-center">
					{{-- <label class="col-sm-2 control-label">Seleccionar motivo</label> --}}
					<div class="col-12 col-md-10 col-lg-8">
						<!-- <div class="form-floating mb-4"> -->
						<div class=" mb-4 mx-auto" style="height:38px; width:370px" >
							<select class="form-control" name="motivo" id="motivo" onchange="cambioMotivo();" class="form-control" style="height:38px">
								<option value="" selected="selected">Motivo del reclamo</option>
								@foreach ($motivos as $motivo)
								<!-- <option value="{{ $motivo->ID }}_{{ $motivo->USATN }}">{{ iconv("ISO-8859-1", "UTF-8//TRANSLIT",$motivo->DESCRIPCION) }}</option> -->
								@php
									$valor = $motivo->ID . '_' . $motivo->USATN;
								@endphp
								@if($valor !== 'INCSES_0')
									<option value="{{ $valor }}">{{ iconv("ISO-8859-1", "UTF-8//TRANSLIT", $motivo->DESCRIPCION) }}</option>
								@endif
								@endforeach
							</select>
							<!-- <label class="">Motivo</label> -->
						</div>
						<div class="row justify-content-center">
							<div class="col-md-4" style="text-align: center">
								<button class="btn btn-correo-primary" id="btnsiguientemotivo" onclick="goNext();" style="height: 44px;; width: 124px;">Siguiente</button>
							</div>
						</div>
					</div>
				</div>


			</div>
			<form id="reclamosForm" action="" method="POST">
				{{ csrf_field() }}
				<input type="hidden" name="motivo" id="pmotivo" value="" />
				<input type="hidden" name="envio_id" id="envio_id" value="" />
				<input type="hidden" name="asunto" id="elasunto" value="" />
				<input type="hidden" name="redir" id="redir" value="" />
			</form>
			<form id="reclamosFormff" action="" method="POST">
				{{ csrf_field() }}
				<input type="hidden" name="motivo" id="pmotivo" value="" />
				<input type="hidden" name="envio_id" id="envio_id" value="" />
				<input type="hidden" name="asunto" id="elasuntoff" value="" />
				<input type="hidden" name="redirff" id="redirff" value="" />
			</form>
		</div>

		<!------------------------------------------------------------>
		<!------------------------------------------------------------>
		<div class="envio" id="containerStep2" style="display:none;">
			<div class="row d-flex justify-content-center">
				<div class="mb-1 ps-0" style="    padding-top: 0;">
					<div class="">Por favor, busc&aacute; el env&iacute;o con inconvenientes para luego iniciar el reclamo.</div>
					<div class="card-body">
					<div class="collapse show" id="collapseExample">
						<!-- <div style="" class="row row-div dvsep" id="row_1">
							<div class="col-lg-6 p-0" id="row_2_col_1"></div>
							<div class="col-lg-6 p-0" id="row_2_col_2"></div>
						</div> -->
						<div id="inputsFiltrosTxt"></div>
						<div id="inputsFiltros">
							<div class="form-group *col-sm-12 row margin-grupo-campos  " style=" ">
								{{-- <label class="col-sm-1 control-label">TN</label>    --}}
								<div class="col-12 col-sm-6 col-md-3 mb-2">
									<div class="form-group form-floating">
										<input placeholder="TN" type="text" name="tn" id="tn" class="form-control rounded-pill" value="" maxlength="30" />
										<label for="">TN</label>
									</div>
								</div>
								{{-- <label class="col-sm-1 control-label">Destinatario</label>    --}}
								<div class="col-12 col-sm-6 col-md-3 mb-2">
									<div class="form-group form-floating">
										<input placeholder="Destinatario" type="text" name="destino_nombre" id="destino_nombre" class="form-control rounded-pill"  value="" maxlength="40" />
										<label for="">Destinatario</label>
									</div>
								</div>

								{{-- <label class="col-sm-1 control-label">Fecha desde</label>    --}}
								<div class="col-12 col-sm-6 col-md-3 mb-2">
									<div class="form-group form-floating">
										<input placeholder="Fecha desde" type="text" name="fdesde" id="fdesde" class="form-control rounded-pill" value="" maxlength="10" readonly  />
										<label for="">Fecha desde</label>
									</div>
								</div>
								{{-- <label class="col-sm-1 control-label">Fecha hasta</label>    --}}
								<div class="col-12 col-sm-6 col-md-3 mb-2">
									<div class="form-group form-floating">
										<input placeholder="Fecha hasta"  type="text" name="fhasta" id="fhasta" class="form-control rounded-pill" value="" maxlength="10" readonly  />
										<label for="">Fecha hasta</label>
									</div>
								</div>
							</div>
							<div class="form-group  *col-sm-12 row margin-grupo-campos " style=" ">
								{{-- <label class="col-sm-1 control-label">Provincia de origen</label>    --}}
								<div class="col-12 col-sm-6 col-md-3 mb-2">
									<div class="form-group form-floating">
										<select class="form-control rounded-pill" name="origen_provincia" id="envio-origen-provincia" class="form-control" required>
											<option value="">Todas...</option>
											@foreach ($provincias as $provincia)
											<option value="{{ $provincia['codigo'] }}">{{ $provincia['nombre'] }}</option>
											@endforeach
										</select>
										<label for="">Provincia de origen</label>
									</div>
								</div>
								{{-- <label class="col-sm-1 control-label">Sucursal de origen</label>    --}}
								<div class="col-12 col-sm-6 col-md-3 mb-2">
									<div class="form-group form-floating">
										<select class="form-control rounded-pill" name="origen_sucursal" id="envio-origen-sucursal" class="form-control">
											<option value="" selected="selected">Seleccionar ...</option>
										</select>
										<label for="">Sucursal de origen</label>
									</div>
								</div>
								{{-- <label class="col-sm-1 control-label">Provincia de destino</label>    --}}
								<div class="col-12 col-sm-6 col-md-3 mb-2">
									<div class="form-group form-floating">
										<select class="form-control rounded-pill" name="destino_provincia" id="envio-destino-provincia" class="form-control" required>
											<option value="">Todas...</option>
											@foreach ($provincias as $provincia)
											<option value="{{ $provincia['codigo'] }}">{{ $provincia['nombre'] }}</option>
											@endforeach
										</select>
										<label for="">Provincia de destino</label>
									</div>
								</div>
								{{-- <label class="col-sm-1 control-label">Sucursal de destino</label>    --}}
								<div class="col-12 col-sm-6 col-md-3 mb-2">
									<div class="form-group form-floating">
										<select class="form-control rounded-pill" name="destino_sucursal" id="envio-destino-sucursal" class="form-control">
											<option value="" selected="selected">Seleccionar ...</option>
										</select>
										<label for="">Sucursal de destino</label>
									</div>
								</div>
							</div>
						</div>
						<div class="form-group mt-4">
							<div class="col-sm-12" style="text-align:right !important;">
								<button class="btn btn-correo-tertiary" id="btnLimpiarCampos" onclick="limpiar();">&nbsp;Limpiar filtro</button>
								<button class="btn btn-correo-primary" id="btnConsulta" onclick="consultar();"> Consultar</button>
								<button class="btn btn-correo-secondary" id="btnLimpia" onclick="nuevabusqueda();">&nbsp;Nueva b&uacute;squeda</button>
							</div>

						</div>
						</div>
							<div class="d-flex flex-row justify-content-end pt-2">
											<p class="d-inline-flex gap-1 justify-content-end">
												<a class="btn btn-correo-link-primary" data-bs-toggle="collapse" style="font-family:'Gilroy-Semibold'" href="#collapseExample" role="button" aria-expanded="false" aria-controls="collapseExample">
													<img src="{{ asset('/mcr/img/filtros.png') }}" alt="">
													<!-- Filtros -->
													Filtrar
												</a>
											</p>
											<div>
											<button class="btn btn-correo-primary" id="btnAtrasReclamo" onclick="atrasreclamo();"> Atrás</button>
											</div>
									</div>
						
					</div>
				</div>
			</div>


			<!-- Bootstrap Boilerplate... -->
			<div class="row mb-3">
				<div class="col-lg-12">
					<!-- Current Envios -->
					<div class="">
						{{-- <div class="">
							Por favor, busc&aacute; el env&iacute;o con inconvenientes para luego iniciar el reclamo.
						</div> --}}
						<div class="panel-body">
							<div class="table-responsive alert alert-danger" id="contenedor_tabla_error" style="display:none;"></div>

							<div class="table-responsive" id="contenedor_tabla">
								<div class="dvEnvios" style="max-height: 375px; overflow: auto;">
									<table class="table table-hover mcr-table table-responsive">
										<thead class="text-center align-middle">
											{{-- <th>
												Reclamo
											</th>
											<th>
												Detalle
											</th>
											<th>
												Seguimientos
											</th> --}}
											<th></th>
											<th class="thHeaderGrid thCab table-header" id="thFECHA_CREACION_YYYYMMDDHHMMSS" onclick="fsortTable('FECHA_CREACION_YYYYMMDDHHMMSS');" order="">
												Fecha
												<i class="fa fa-arrow-down fa-fw arrows_grilla" id="FECHA_CREACION_YYYYMMDDHHMMSS_ArrowDown" style="display:none;"></i>
												<i class="fa fa-arrow-up fa-fw arrows_grilla" id="FECHA_CREACION_YYYYMMDDHHMMSS_ArrowUp" style="display:none;"></i>
											</th>
											<th class="thHeaderGrid thCab table-header" id="thTN" onclick="fsortTable('TN');" order="">
												TN
												<i class="fa fa-arrow-down fa-fw arrows_grilla" id="TN_ArrowDown" style="display:none;"></i>
												<i class="fa fa-arrow-up fa-fw arrows_grilla" id="TN_ArrowUp" style="display:none;"></i>
											</th>
											<th class="thHeaderGrid thCab table-header" id="thESTADO_NOMBRE" onclick="fsortTable('ESTADO_NOMBRE');" order="">
												Estado
												<i class="fa fa-arrow-down fa-fw arrows_grilla" id="ESTADO_NOMBRE_ArrowDown" style="display:none;"></i>
												<i class="fa fa-arrow-up fa-fw arrows_grilla" id="ESTADO_NOMBRE_ArrowUp" style="display:none;"></i>
											</th>
											<th class="thHeaderGrid thCab table-header" id="thUSUARIO" onclick="fsortTable('USUARIO');" order="">Env&iacute;o cargado por<i class="fa fa-arrow-down fa-fw arrows_grilla" id="USUARIO_ArrowDown" style="display:none;"></i><i class="fa fa-arrow-up fa-fw arrows_grilla" id="USUARIO_ArrowUp" style="display:none;"></i></th>
											<th class="thHeaderGrid thCab table-header" id="thORIGEN_PROV_SUCU_NOMBRE" onclick="fsortTable('ORIGEN_PROV_SUCU_NOMBRE');" order="">
												Origen
												<i class="fa fa-arrow-down fa-fw arrows_grilla" id="ORIGEN_PROV_SUCU_NOMBRE_ArrowDown" style="display:none;"></i>
												<i class="fa fa-arrow-up fa-fw arrows_grilla" id="ORIGEN_PROV_SUCU_NOMBRE_ArrowUp" style="display:none;"></i>
											</th>
											<th class="thHeaderGrid thCab table-header" id="thDESTINO_PROV_SUC_CALLE_NOMBRE" onclick="fsortTable('DESTINO_PROV_SUC_CALLE_NOMBRE');" order="">
												Destino
												<i class="fa fa-arrow-down fa-fw arrows_grilla" id="DESTINO_PROV_SUC_CALLE_NOMBRE_ArrowDown" style="display:none;"></i>
												<i class="fa fa-arrow-up fa-fw arrows_grilla" id="DESTINO_PROV_SUC_CALLE_NOMBRE_ArrowUp" style="display:none;"></i>
											</th>
										</thead>
										<tbody id="tableBody"></tbody>
									</table>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!------------------------------------------------------------>
		<!------------------------------------------------------------>
	</div>
</div>

<style>
	.subtitulo {
		border-top-color: white;
		border-right-color: white;
		border-bottom-color: white;
		border-left-color: white;
		border-top-width: 3px;
		border-right-width: 3px;
		border-bottom-width: 3px;
		border-left-width: 3px;
		border-top-style: solid;
		border-right-style: solid;
		border-bottom-style: solid;
		border-left-style: solid;
		background-color: #dedede;
		width: 25%;
	}

	.titulo {
		background-color: #B6B6B6;
		width: 25%;
		color: white;
	}

	.tabladatos {
		color: #636B6F;
		font-weight: bold;
	}

	.tddatos {
		font-weight: normal;
	}

	.recoleccion {
		display: inline;
		margin-left: 10px;
		margin-bottom: 10px;
	}
</style>

<div id="divtabladatos" style="display:none">
	<h3 class="tituloTN"></h3>
	<table class="tabladatos" style="width: 100%; " id="tabladatos" border="0" cellspacing="0">
		<tbody>
			<tr>
				<td class="titulo">Origen<div class="recoleccion"></div> <br>
				</td>
				<td class="titulo"><br>
				</td>
				<td class="titulo"><br>
				</td>
				<td class="titulo"><br>
				</td>
				<td class="titulo"><br>
				</td>
			</tr>
			<tr class="titulos-origen">
				<!-- td class="subtitulo">Provincia<br>
			 </td-->
				<td class="subtitulo">Sucursal<br>
				</td>
				<td class="subtitulo">Mail<br>
				</td>
				<td class="subtitulo"><br>
				</td>
				<td class="subtitulo"><br>
				</td>
			</tr>
			<tr class="datos-origen">
				<!-- td id="tdmprovincia" class="tddatos">-&nbsp;
			 </td -->
				<td id="tdmsucursal" class="tddatos">-&nbsp;
				</td>
				<td id="tdmmail" class="tddatos">-&nbsp;
				</td>
				<td id="tdmlocalidad" class="tddatos">-&nbsp;
				</td>
			</tr>
			<tr>
				<td class="titulo">Destino<br>
				</td>
				<td class="titulo"><br>
				</td>
				<td class="titulo"><br>
				</td>
				<td class="titulo"><br>
				</td>

			</tr>
			<tr>

			<tr>
				<td class="subtitulo">Nombre / Razón social<br>
				</td>
				<td class="subtitulo">Provincia<br>
				</td>
				<td class="subtitulo" id="tdmtitulolocalidad">Localidad<br>
				</td>
				<td class="subtitulo">Calle<br>
				</td>
			</tr>
			<tr>
				<td id="tdmnombredest" class="tddatos">-&nbsp;
				</td>
				<td id="tdmprovinciadest" class="tddatos">-&nbsp;
				</td>
				<td id="tdmlocalidaddest" class="tddatos">-&nbsp;
				</td>
				<td id="tdmcalledest" class="tddatos">-&nbsp;
				</td>
			</tr>
			<tr>
				<td class="subtitulo">Altura<br>
				</td>
				<td class="subtitulo">Piso<br>
				</td>
				<td class="subtitulo">Dpto<br>
				</td>
				<td class="subtitulo">Tipo de Entrega<br>
				</td>

			</tr>
			<tr>
				<td id="tdmalturadest" class="tddatos">-&nbsp;
				</td>
				<td id="tdmpisodest" class="tddatos">-&nbsp;
				</td>
				<td id="tdmdptodest" class="tddatos">-&nbsp;
				</td>
				<td id="tdmdptoentrega" class="tddatos">-&nbsp;
				</td>
			</tr>

			<tr>
				<td class="subtitulo">Código postal</td>
				<td class="subtitulo">Código Área</td>
				<td class="subtitulo">Teléfono</td>
				<td class="subtitulo">Celular</td>
			</tr>
			<tr>
				<td id="tdmcpdest" class="tddatos">-&nbsp;
				</td>
				<td id="tdmcodareadest" class="tddatos">-&nbsp;
				</td>
				<td id="tdmtelefonodest" class="tddatos">-&nbsp;
				</td>
				<td id="tdmcelulardest" class="tddatos">-&nbsp;
				</td>
			</tr>
			<tr>
				<td colspan=4 class="subtitulo">Observaciones</td>
			</tr>
			<tr>
				<td colspan=4 id="tdmobservacionesdest" class="tddatos">-&nbsp&nbsp&nbsp&nbsp;
				</td>
			</tr>
			<tr>
				<td class="titulo">Datos del paquete</td>
				<td class="titulo"><br>
				</td>
				<td class="titulo"><br>
				</td>
				<td class="titulo"><br>
				</td>
			</tr>
			<tr>
				<td class="subtitulo">Tipo de producto</td>
				<td class="subtitulo">Peso (kg)</td>
				<td class="subtitulo">Largo (cm)</td>
				<td class="subtitulo">Ancho (cm)</td>
			</tr>
			<tr>
				<td id="tdmtipoproducto" class="tddatos">-&nbsp;
				</td>
				<td id="tdmpeso" class="tddatos">-&nbsp;
				</td>
				<td id="tdmlargo" class="tddatos">-&nbsp;
				</td>
				<td id="tdmancho" class="tddatos">-&nbsp;
				</td>
			</tr>
			<tr>
				<td class="subtitulo">Altura (cm)</td>
				<td class="subtitulo">Valor del contenido</td>
				<td class="subtitulo">Estado</td>
				<td class="subtitulo">Precio</td>
			</tr>
			<tr>
				<td id="tdmaltura" class="tddatos">-&nbsp;
				</td>
				<td id="tdmdeclarado" class="tddatos">-&nbsp;
				</td>
				<td id="tdmestado" class="tddatos">-&nbsp;
				</td>
				<td id="tdmprecio" class="tddatos">-&nbsp;
				</td>
			</tr>
		</tbody>
	</table>
</div>


<script>
	function detalles(id) {

		var url = "{{ url('/detalleenvio') }}" + '/' + id;
		var html = '';
		$.ajax({
			type: "get",
			url: url,
			data: '_token = <?php echo csrf_token() ?>',
			success: function(msg) {
				//console.log(msg);
				r = {};
				r = msg[0];
				if (!r.error) {
					if (r.oprnombre == undefined || r.oprnombre == null) r.oprnombre = "";
					if (r.olcnombre == undefined || r.olcnombre == null) r.olcnombre = "";
					if (r.osunombre == undefined || r.osunombre == null) r.osunombre = "";
					if (r.destino_mail == undefined || r.destino_mail == null) r.destino_mail = "";
					if (r.destino_nombre == undefined || r.destino_nombre == null) r.destino_nombre = "";
					if (r.dprnombre == undefined || r.dprnombre == null) r.dprnombre = "";
					if (r.dlcnombre == undefined || r.dlcnombre == null) r.dlcnombre = "";
					if (r.destino_calle == undefined || r.destino_calle == null) r.destino_calle = "";
					if (r.destino_altura == undefined || r.destino_altura == null) r.destino_altura = "";
					if (r.destino_piso == undefined || r.destino_piso == null) r.destino_piso = "";
					if (r.destino_departamento == undefined || r.destino_departamento == null) r.destino_departamento = "";
					if (r.destino_observaciones == undefined || r.destino_observaciones == null) r.destino_observaciones = "";
					if (r.destino_cp == undefined || r.destino_cp == null) r.destino_cp = "";
					if (r.destino_cod_area == undefined || r.destino_cod_area == null) r.destino_cod_area = "";
					if (r.destino_telefono == undefined || r.destino_telefono == null) r.destino_telefono = "";
					if (r.destino_cod_area_celular == undefined || r.destino_cod_area_celular == null) r.destino_cod_area_celular = "";
					if (r.destino_celular == undefined || r.destino_celular == null) r.destino_celular = "";
					if (r.tpnombre == undefined || r.tpnombre == null) r.tpnombre = "";
					if (r.tipo_producto == "UP") r.tpnombre = "PAQ.AR HOY";
					if (r.peso == undefined || r.peso == null) r.peso = "";
					if (r.largo == undefined || r.largo == null) r.largo = "";
					if (r.ancho == undefined || r.ancho == null) r.ancho = "";
					if (r.altura == undefined || r.altura == null) r.altura = "";
					if (r.valor == undefined || r.valor == null) r.valor = "";
					if (r.descripcion == undefined || r.descripcion == null) r.descripcion = "";
					if (r.dsunombre == undefined || r.dsunombre == null) r.dsunombre = "";
					if (r.precioTotal == undefined || r.precioTotal == null) r.precioTotal = "";



					//console.log(r.logistica);
					if (r.logistica == 'pickup') {
						$('.tabladatos .recoleccion').html(r.logistica);
					}

					//$('.tabladatos .recoleccion').html(r.recoleccion);

					$('.tabladatos #tdmprovincia').html(r.oprnombre);

					//	if( r.recoleccion == '' ){
					//$('.tabladatos #tdmsucursal').html(r.osunombre);
					//	}else{
					//	    $('.tabladatos .titulos-origen').hide();
					//		$('.tabladatos .datos-origen').hide();
					//	}

					if (r.logistica == 'pickup') {
						$('.tabladatos #tdmsucursal').html('Pickup');
					} else {
						$('.tabladatos #tdmsucursal').html(r.osunombre);
					}

					$('.tabladatos #tdmmail').html(r.destino_mail);
					$('.tabladatos #tdmnombredest').html(r.destino_nombre);
					$('.tabladatos #tdmprovinciadest').html(r.dprnombre);
					$('.tabladatos #tdmlocalidaddest').html(r.dlcnombre);
					$('.tabladatos #tdmcalledest').html(r.destino_calle);
					$('.tabladatos #tdmalturadest').html(r.destino_altura);
					$('.tabladatos #tdmpisodest').html(r.destino_piso);
					$('.tabladatos #tdmdptodest').html(r.destino_departamento);
					$('.tabladatos #tdmdptoentrega').html(r.tipo_entrega);
					if (r.destino_observaciones) {
						$('.tabladatos #tdmobservacionesdest').html(r.destino_observaciones);
					} else {
						$('.tabladatos #tdmobservacionesdest').html("&nbsp;");
					}
					$('.tabladatos #tdmcpdest').html(r.destino_cp);
					$('.tabladatos #tdmcodareadest').html(r.destino_cod_area);
					$('.tabladatos #tdmtelefonodest').html(r.destino_telefono);
					$('.tabladatos #tdmcelulardest').html(r.destino_cod_area_celular + ' ' + r.destino_celular);
					$('.tabladatos #tdmtipoproducto').html(r.tpnombre);

					$('.tabladatos #tdmlargo').html(formatNumber.new(r.largo));
					$('.tabladatos #tdmancho').html(formatNumber.new(r.ancho));
					$('.tabladatos #tdmaltura').html(formatNumber.new(r.altura));
					$('.tabladatos #tdmdeclarado').html(formatNumber.new(r.valor));


					//console.log("dvEstado-"+id);

					$('.tabladatos #tdmestado').html($(".dvEstado-" + id).text().trim());
					//$('.tabladatos #tdmestado').html(r.descripcion);

					if (r.tn != null) {
						$('#divtabladatos .tituloTN').html('TN:' + r.tn);
					}
					//precio del paquete
					var precioTotal = r.precioTotal;
					if (r.precioTotal != "") {
						precioTotal = precioTotal.toString();
						precioTotal = precioTotal.replace(',', '');
						precioTotal = precioTotal.replace('.', ',');
					}
					$('.tabladatos #tdmprecio').html(precioTotal);

					var peso = r.peso;
					if (r.peso != "") {
						peso = peso / 1000;
						peso = peso.toString();
						peso = peso.replace('.', ',');
					}

					$('.tabladatos #tdmpeso').html(peso);


					var valor = r.valor;
					if (r.valor != "") {
						valor = valor.toString();

						valor = valor.replace(',', '');
						valor = valor.replace('.', ',');
					}
					$('.tabladatos #tdmdeclarado').html(valor);


					if (r.dsunombre) { //o tiene sucursal de impo o tiene localidad
						$('.tabladatos #tdmtitulolocalidad').html('Sucursal');
						$('.tabladatos #tdmlocalidaddest').html(r.dsunombre);
					} else {
						$('.tabladatos #tdtitulolocalidad').html('Localidad');
						$('.tabladatos #tdmlocalidaddest').html(r.dlcnombre);
					}




					contenido = '';
					contenido = $('#divtabladatos').html();


					alert2(contenido, undefined, {
						'lblTitle': '<i class="fa fa-icon fa-search-plus"></i> Detalles del envío',
						'lblAceptar': 'Cerrar detalle'
					}, {
						'transform': 'scale(0.5)',
						'transition': 'all 0.5s ease'
					}, {
						'transform': 'scale(1)'
					})
				} else {
					alert2(r.error);
				}
			}
		});
	}
</script>

@include('mcr.footer2')
@include('chatbot')

<?php echo $modals ?>
@endsection