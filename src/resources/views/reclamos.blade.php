@extends('mcr.menu_completo')
@section('contenido_pagina')
<style>
	.form-group {
		margin-bottom: 15px;
		/* margin-top: 8px; */
	}

	#page-wrapper {
		margin-left: 0px !important;
	}

	.txtArea {
		resize: none;
		overflow-y: hidden;
	}
	input + label{
		color: #49454f;
	}
	input:disabled {
    background-color:white !important ;
	color: #a7a7a7;
	}
	input:disabled + label{
		color: #a7a7a7 !important;

	}
	input + label{
		color: #191919 !important;
	}
</style>

{{-- <script type="text/javascript" src="{{ url('/backend/js/frontend.js') }}"></script> --}}
<script type="text/javascript" src="{{ url('/js/reclamos/reclamos.js') }}"></script>
<link rel="stylesheet" href="{{ asset('mcr/css/estilos-inputs.css') }}">

{{-- @include('svgs') --}}
<div class="container-fluid bg-correo-very-light-grey mt-3  p-5 pt-0 justify-content-center">
	<div class="row pt-4">
		<div class="mb-4">
			<h3 class="page-header container content-container">
				Contacto, sugerencias y reclamos aquí
			</h3>
		</div>
		<div class="container content-container">
			<div class="card" style="border:0">
				<form id="form_contacto" name="form_contacto" action="{{ url('reclamossend/') }}" method="POST" onsubmit="return false" accept-charset="utf-8">
					{{ csrf_field() }}
					<input type="hidden" name="envio_id" value="<?php echo $envio_id; ?>" />
					
					<div class="card-body p-2 p-md-5">
					<div class="col-sm-6">
							<h3>Datos del remitente</h3>
						</div>
						<div class="row mb-2">
							<div class="col-12">
								<div class="form-group form-floating" id="fgnombre">
									<input disabled ayuda="Ingresa la razón social o nombre completo del remitente" value="{{ $usuario->extradata->razonSocial }}" onfocus="sinError('nombre');" onkeyup="sinError('nombre');" type="text" name="nombre" id="nombre" class="form-control" maxlength="190" />
									<label for="Razon_social_nombre_completo" class="spReq">Raz&oacute;n social / nombre completo</label>
									<input type="hidden" name="nombre" value="{{ $usuario->extradata->razonSocial }}">
								</div>
							</div>
						</div>

						<div class="row row-div dvsep" id="row_4">
							<div class="col-lg-6" id="row_2_col_1"></div>
							<div class="col-lg-6" id="row_2_col_2"></div>
						</div>

						<div class="row mb-2">
							<div class="col-12">
								<div class="form-group form-floating" id="fgdocumento">
									<input disabled ayuda="CUIT CUIL del remitente" value="{{ $usuario->extradata->nroIdentificacionFiscal }}" onfocus="sinError('documento');" onkeyup="sinError('documento');" type="text" name="documento" id="documento" class="form-control" maxlength="11" />
									<label for="Dni_cuit_cuil" class="spReq">DNI / CUIT / CUIL</label>
									<input type="hidden" name="documento" value="{{ $usuario->extradata->nroIdentificacionFiscal }}">
								</div>
							</div>
						</div>
						<div class="row row-div dvsep" id="row_4">
							<div class="col-lg-6" id="row_2_col_1"></div>
							<div class="col-lg-6" id="row_2_col_2"></div>
						</div>
						<div class="row mb-2">
							<div class="col-12">
								<div class="form-group form-floating" id="fgcalle-domicilio">
									<input disabled ayuda="Dirección física del remitente" value="{{ $usuario->extradata->calle }}" type="text" onfocus="sinError('calle');" onkeyup="sinError('calle');" name="calle" id="calle" class="form-control" maxlength="200" />
									<label for="Domicilio" class="spReq">Domicilio</label>
									<input type="hidden" name="calle" value="{{ $usuario->extradata->calle }}">
								</div>
							</div>
						</div>
						<div class="row row-div dvsep" id="row_4">
							<div class="col-lg-6" id="row_2_col_1"></div>
							<div class="col-lg-6" id="row_2_col_2"></div>
						</div>
						<div class="row mb-2">
							<div class="col-12">
								<div class="form-group form-floating" id="fgcalle-localidad">
									<input disabled ayuda="Localidad del remitente" value="{{ $localidad_origen }}" type="text" onfocus="sinError('localidad');" onkeyup="sinError('localidad');" name="localidad" id="localidad" class="form-control" maxlength="200" />
									<label for="Localidad" class="spReq">Localidad</label>
									<input type="hidden" name="localidad" value="{{ $localidad_origen }}">
								</div>
							</div>
						</div>
						<div class="row row-div dvsep" id="row_4">
							<div class="col-lg-6" id="row_2_col_1"></div>
							<div class="col-lg-6" id="row_2_col_2"></div>
						</div>
						<div class="row mb-2">
							<div class="col-12">
								<div class="form-group form-floating" id="fgcalle-cp">
									<input disabled ayuda="Código postal del remitente" value="{{ $usuario->extradata->CP }}" type="text" onfocus="sinError('cp');" onkeyup="sinError('cp');" name="cp" id="cp" class="form-control" maxlength="100" />
									<label for="Codigo_postal" class="spReq">C&oacute;digo postal</label>
									<input type="hidden" name="cp" value="{{ $usuario->extradata->CP }}">
								</div>
							</div>
						</div>
						<div class="row row-div dvsep" id="row_4">
							<div class="col-lg-6" id="row_2_col_1"></div>
							<div class="col-lg-6" id="row_2_col_2"></div>
						</div>
						<div class="row mb-2">
							<div class="col-12">
								<div class="form-group form-floating" id="fgcalle-provincia">
									<input disabled ayuda="Provincia del remitente" value="{{ $usuario->extradata->provincia }}" type="text" onfocus="sinError('provincia');" onkeyup="sinError('provincia');" name="provincia" id="provincia" class="form-control" maxlength="200" />
									<label for="Provincia" class="spReq">Provincia</label>
									<input type="hidden" name="provincia" value="{{ $usuario->extradata->provincia }}">
								</div>
							</div>
						</div>
						<div class="row row-div dvsep" id="row_4">
							<div class="col-lg-6" id="row_2_col_1"></div>
							<div class="col-lg-6" id="row_2_col_2"></div>
						</div>
						<div class="row mb-2">
							<div class="col-12">
								<div class="form-group form-floating" id="fgemail">
									<input disabled ayuda="Correo electrónico del remitente" value="{{ $usuario->extradata->email }}" onfocus="sinError('email');" onkeyup="sinError('email');" type="text" name="email" id="email" class="form-control" maxlength="190" />
									<label for="Correo_electronico" class="spReq">Correo electr&oacute;nico</label>
									<input type="hidden" name="email" value="{{ $usuario->extradata->email }}">
								</div>
							</div>
						</div>
						<div class="row row-div dvsep" id="row_4">
							<div class="col-lg-6" id="row_2_col_1"></div>
							<div class="col-lg-6" id="row_2_col_2"></div>
						</div>
						<div class="row mb-2">
							<div class="col-12">
								<div class="form-group form-floating" id="fgtelefono">
									<input disabled ayuda="Teléfono del remitente" value="{{ $usuario->extradata->telefono }}" onfocus="sinError('telefono');" onkeyup="sinError('telefono');" type="text" name="telefono" id="telefono" class="form-control" maxlength="30" />
									<label for="Telefono" class="spReq">Tel&eacute;fono</label>
									<input type="hidden" name="telefono" value="{{ $usuario->extradata->telefono }}">
								</div>
							</div>
						</div>
						<!-- **************************** CAMPOS DEL DESTINATARIO **************************** -->
						<input type="hidden" name="esreadonly" value="{{ $esreadonly }}">
						
						<div class="row row-div dvsep" id="row_4">
							<div class="col-lg-6" id="row_2_col_1"></div>
							<div class="col-lg-6" id="row_2_col_2"></div>
						</div>
						<div class="col-sm-4"></div>
						<div class="col-sm-6">
							<h3>Datos del destinatario</h3>
						</div>
						<div class="row mb-2">
							<div class="col-12">
								<div class="form-group form-floating" id="fgnombre_des">
									<input {{ $esreadonly }} ayuda="Ingresa el nombre del destinatario" value="{{ $destino_nombre }}" onfocus="sinError('nombre_des');" onkeyup="sinError('nombre_des');" type="text" name="nombre_des" id="nombre_des" class="form-control" maxlength="190" />
									<label for="Nombre_completo" class="spReq">Nombre completo</label>
									<input type="hidden" name="nombre_des" value="{{ $destino_nombre }}">
								</div>
							</div>
						</div>
						<div class="row row-div dvsep" id="row_4">
							<div class="col-lg-6" id="row_2_col_1"></div>
							<div class="col-lg-6" id="row_2_col_2"></div>
						</div>
						<div class="row mb-2">
							<div class="col-12">
								<div class="form-group form-floating" id="fgcalle_des">
									<input {{ $esreadonly }} ayuda="Domicilio del destinatario" value="{{ $destino_calle }}" type="text" name="calle_des" id="calle_des" onfocus="sinError('calle_des');" onkeyup="sinError('calle_des');" class="form-control" maxlength="100" />
									<label for="Domicilio_completo" class="spReq">Domicilio completo</label>
									<input type="hidden" name="calle_des" value="{{ $destino_calle }}">
								</div>
							</div>
						</div>
						<div class="row row-div dvsep" id="row_4">
							<div class="col-lg-6" id="row_2_col_1"></div>
							<div class="col-lg-6" id="row_2_col_2"></div>
						</div>
						<div class="row mb-2">
							<div class="col-12">
								<div class="form-group form-floating" id="fgdestino_localidad">
									<input {{ $esreadonly }} ayuda="Localidad del destinatario" value="{{ $LOCALIDAD }}" type="text" onfocus="sinError('destino_localidad');" onkeyup="sinError('destino_localidad');" name="destino_localidad" id="destino_localidad" class="form-control" maxlength="200" />
									<label for="Localidad" class="spReq">Localidad</label>
									<input type="hidden" name="destino_localidad" value="{{ $LOCALIDAD }}">
								</div>
							</div>
						</div>
						<div class="row row-div dvsep" id="row_4">
							<div class="col-lg-6" id="row_2_col_1"></div>
							<div class="col-lg-6" id="row_2_col_2"></div>
						</div>
						<div class="row mb-2">
							<div class="col-12">
								<div class="form-group form-floating" id="fgdestino_cp">
									<input {{ $esreadonly }} ayuda="Código postal del destinatario" value="{{ $CP }}" type="text" onfocus="sinError('destino_cp');" onkeyup="sinError('destino_cp');" name="destino_cp" id="destino_cp" class="form-control" maxlength="4" />
									<label for="Codigo_postal" class="spReq">C&oacute;digo postal</label>
									<input type="hidden" name="destino_cp" value="{{ $CP }}">
								</div>
							</div>
						</div>
						<div class="row row-div dvsep" id="row_4">
							<div class="col-lg-6" id="row_2_col_1"></div>
							<div class="col-lg-6" id="row_2_col_2"></div>
						</div>
						<div class="row mb-2">
							<div class="col-12">
								<div class="form-group form-floating" id="fgdestino_provincia">
									<input {{ $esreadonly }} ayuda="Provincia del destinatario" value="{{ $PROVINCIA }}" type="text" onfocus="sinError('destino_provincia');" onkeyup="sinError('destino_provincia');" name="destino_provincia" id="destino_provincia" class="form-control" maxlength="200" />
									<label for="Provincia" class="spReq">Provincia</label>
									<input type="hidden" name="destino_provincia" value="{{ $PROVINCIA }}">
								</div>
							</div>
						</div>
						<!-- **************************** CAMPOS DEL SERVICIO **************************** -->
						<div class="row row-div dvsep" id="row_4">
							<div class="col-lg-6" id="row_2_col_1"></div>
							<div class="col-lg-6" id="row_2_col_2"></div>
						</div>
						<div class="col-sm-4"></div>
						<div class="col-sm-6">
							<h3>Datos del servicio</h3>
						</div>
						<div class="row mb-2">
							<div class="col-12">
								<div class="form-group form-floating" id="fgtn">
									<input {{ $esreadonly }} ayuda="Ingrese su nro de TN" value="{{ $tntyt }}" onfocus="sinError('tn');" onkeyup="sinError('tn');" type="text" name="tn" id="tn" class="form-control" maxlength="23" />
									<label for="TN" class="spReq">TN</label>
									<input type="hidden" name="tn" value="{{ $tntyt }}">
								</div>
							</div>
						</div>
						<div class="row row-div dvsep" id="row_4">
							<div class="col-lg-6" id="row_2_col_1"></div>
							<div class="col-lg-6" id="row_2_col_2"></div>
						</div>
						<div class="row mb-2">
							<div class="col-12">
								<div class="form-group form-floating" id="fgimporte">
								<?php
									// $importe = str_replace(',', '.', $importe);
									// echo (float)$importe;
									?>
									<input {{ $esreadonly }} ayuda="Importe abonado por el servicio" value="${{ number_format((float)$importe, 2, ',', '.')  }}"    type="text" name="importe" id="importe" class="form-control" maxlength="15" />
									<label for="Importe_abonado" class="spReq">Importe abonado</label>
									<input type="hidden" name="importe" value="{{ number_format((float)$importe, 2, ',', '.') }}">
								</div>
							</div>
						</div>
						<div class="row row-div dvsep" id="row_4">
							<div class="col-lg-6" id="row_2_col_1"></div>
							<div class="col-lg-6" id="row_2_col_2"></div>
						</div>
						<div class="row mb-2">
							<div class="col-12">
								<div class="form-group form-floating" id="fgvalor">
									<input {{ $esreadonly }} ayuda="Valor del contenido" value="{{ $valorcontenido }}" onfocus="sinError('valor');" onkeyup="sinError('valor');" onblur="checkNro('valor');" type="text" name="valor" id="valor" class="form-control" maxlength="15" />
									<label for="Valor_contenido" class="spReq">Valor del contenido</label>
									<input type="hidden" name="valor" value="{{ $valorcontenido }}">
								</div>
							</div>
						</div>
						<div class="row row-div dvsep" id="row_4">
							<div class="col-lg-6" id="row_2_col_1"></div>
							<div class="col-lg-6" id="row_2_col_2"></div>
						</div>
						<div class="row mb-2">
							<div class="col-12">
								<div class="form-group form-floating" id="fgtipoProducto">
									<input {{ $esreadonly }} value="{{$tipo_producto}}" onfocus="sinError('tipoProducto');" onkeyup="sinError('tipoProducto');" type="text" name="tipoProducto" id="tipoProducto" class="form-control" maxlength="2" />
									<label for="Tipo_producto" class="spReq">Tipo de Producto</label>
									<input type="hidden" name="tipoProducto" value="{{ $tipo_producto }}">
								</div>
							</div>
						</div>
						<div class="row row-div dvsep" id="row_4">
							<div class="col-lg-6" id="row_2_col_1"></div>
							<div class="col-lg-6" id="row_2_col_2"></div>
						</div>
						<div class="row mb-2">
							<div class="col-12">
								<div class="form-group form-floating" id="fgdetalle">
									<textarea placeholder="Describí brevemente el contenido de tu envío" ayuda="Describí brevemente el contenido de tu envío" onfocus="sinError('detalle');" onkeyup="sinError('detalle');" name="detalle" id="detalle" class="form-control txtArea" value="" maxlength="250"></textarea>
									<label for="Descripcion_contenido" class="spReq">Descripci&oacute;n del contenido</label>
								</div>
							</div>
						</div>
						<div class="row row-div dvsep" id="row_4">
							<div class="col-lg-6" id="row_2_col_1"></div>
							<div class="col-lg-6" id="row_2_col_2"></div>
						</div>
						<div class="row mb-2">
							<div class="col-12">
								<div class="form-group form-floating" id="fgasunto">
									<input {{ $esreadonly }} ayuda="" value="<?php echo iconv("ISO-8859-1", "UTF-8", $asunto); ?>" onfocus="sinError('asunto');" onkeyup="sinError('asunto');" type="text" name="asunto" id="asunto" class="form-control" maxlength="100" />
									<label for="Asunto" class="spReq">Asunto</label>
									<input type="hidden" name="asunto" value="<?php echo iconv("ISO-8859-1", "UTF-8", $asunto); ?>">
								</div>
							</div>
						</div>
						<div class="row row-div dvsep" id="row_4">
							<div class="col-lg-6" id="row_2_col_1"></div>
							<div class="col-lg-6" id="row_2_col_2"></div>
						</div>
						<div class="row mb-2">
							<div class="col-12">
								<div class="form-group form-floating" id="fgdescripcion">
									<textarea class="form-control txtArea" placeholder="Contanos brevemente que pasó con tu envío" ayuda="Contanos brevemente que pasó con tu envío" onfocus="sinError('descripcion');" onkeyup="sinError('descripcion');" name="descripcion" id="descripcion" value="" maxlength="250"></textarea>
									<label for="Descripcion" class="spReq">Descripci&oacute;n</label>
								</div>
							</div>
						</div>
						<div class="row mb-2 text-start">
							<div class="col-12">
								<div id="div-oficio-errors" class="d-none">

									<small id="small-oficio-errors" class="text-danger fw-semibold"></small>
								</div>
							</div>
						</div>
						<div class="row row-div dvsep" id="row_4">
							<div class="col-lg-6" id="row_2_col_1"></div>
							<div class="col-lg-6" id="row_2_col_2"></div>
						</div>

						@php
						$emarsys_info = App\Http\Controllers\ParametroController::getParametro('EMARSYS_INFO');
						@endphp
						<div class="row mt-3">
							<div class="form-group" id="fgcamposreqs">
								<div class="col-sm-12  d-flex justify-content-center">
									<button class="btn btn-correo-secondary me-2" style="width: 124px;padding: 0;" id="btnAtrasReclamo" onclick="atrasreclamo();"> Atrás</button>
									<button class="btn btn-correo-primary" style="width: 124px;padding: 0;" onclick="enviar('{{ $emarsys_info }}');">Iniciar reclamo</button>
								</div>
							</div>
						</div>

						<div class="row row-div dvsep" id="row_4">
							<div class="col-lg-6" id="row_2_col_1"></div>
							<div class="col-lg-6" id="row_2_col_2"></div>
						</div>
						<input type="hidden" id="provincia_origen_txt" name="provincia_origen_txt" value="" />
						<input type="hidden" id="localidad_origen_txt" name="localidad_origen_txt" value="" />
						<input type="hidden" id="provincia_destino_txt" name="provincia_destino_txt" value="" />
						<input type="hidden" id="localidad_destino_txt" name="localidad_destino_txt" value="" />
						<input type="hidden" id="cuilok" value="" />
						<input type="hidden" id="alerta3" value="" />
						<input type="hidden" id="alerta2" value="" />
					</div>
				</form>
			</div>
		</div>
	</div>
</div>

<?php echo $modals; ?>
<script type="text/javascript" src="{{ url('/mcr/js/funCla.js') }}?r={{ config('version.fecha') }}"></script>
<script type="text/javascript" src="{{ url('/front/js/move-top.js') }}"></script>
<script type="text/javascript" src="{{ url('/front/js/easing.js') }}"></script>
<script>
// 	var importeVar = {{$importe}};
// 	// var importe = parseInt(importeVar);
// 	var importe = 12345;

// 	const formatearNumero = (numero)=> {     
// 		 // Convierte el número a cadena y separa parte entera de parte decimal
// 		 let [parteEntera, parteDecimal] = numero.toString().split(".");

// // Agrega puntos como separadores de miles
// parteEntera = parteEntera.replace(/\B(?=(\d{3})+(?!\d))/g, ".");

// // Une la parte entera con la parte decimal usando coma como separador
// let numeroFormateado = parteDecimal ? `${parteEntera},${parteDecimal}` : parteEntera;

// return numeroFormateado;
// }
// console.log(formatearNumero(importe));
// 	document.getElementById('importe').value = formatearNumero(importe) ;


	var usatn = "<?php echo $usatn; ?>";
	var msg = "<?php echo $msg; ?>";
	var asunto = "<?php echo iconv("ISO-8859-1", "UTF-8", $asunto); ?>";
	var reclamosform = "{{ url('/reclamosform') }}";
	var dashpage = "{{ url('/dashboard') }}";
	
	cadenaLimpia($("#nombre"), 190);
	cadenaLimpia($("#documento"), 11);
	cadenaLimpia($("#calle"), 200);
	cadenaLimpia($("#localidad"), 200);
	cadenaLimpia($("#cp"), 100);
	cadenaLimpia($("#provincia"), 200);
	cadenaLimpia($("#telefono"), 30);

	
	cadenaLimpia($("#nombre_des"), 190);
	cadenaLimpia($("#calle_des"), 100);
	cadenaLimpia($("#destino_localidad"), 200);
	cadenaLimpia($("#destino_cp"), 4);
	cadenaLimpia($("#destino_provincia"), 200);
	
	cadenaLimpia($("#tn"), 23);
	cadenaLimpia($("#importe"), 15);
	cadenaLimpia($("#valor"), 15);
	cadenaLimpia($("#tipoProducto"), 2);
	cadenaLimpia($("#detalle"), 250);
	cadenaLimpia($("#asunto"), 100);
	cadenaLimpia($("#descripcion"), 250);

	


	//V20180629GC
</script>
<script type="text/javascript" src="{{ url('/js/jquery.mask.js') }}"></script>
@include('mcr.footer2')
@endsection