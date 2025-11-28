@extends('mcr.base')
@section('body')
@include('mcr.menu_v1')
<!--  register  -->
@include('mcr.register')
<style>
	#panel1-errors-back {
		/* background-color: #ffd0d0;
		border-color: #f03131; */
	}
/* .form-floating label[for="email_reembolso"] {
    top: 31% !important;
} */
	#panel1-errors-back p,
	#panel2-errors-back p {
		color: #f03131;
	}

	input[type="checkbox"] {
		width: 18px;
		height: 18px;
	}

	.form-check-input[type="radio"] {
		/* width: 28px;
    height: 28px; */
		border: 2px solid #ccc;
		border-radius: 50%;
		background-color: #fff;
		appearance: none;
		/* quitar estilos nativos */
		-webkit-appearance: none;
		outline: none;
		cursor: pointer;
		transition: all 0.2s ease-in-out;
	}

	.form-check-input[type="radio"] {
		--bs-form-check-bg-image: none !important;
		/* quita el SVG de bootstrap */
		background-image: none !important;
		/* fallback por si acaso */
	}

	.form-check-input[type="radio"]:checked {
		background-color: #0a1f63;
		/* círculo azul del centro */
		border: 2px solid #0a1f63;
		/* borde exterior azul */
		box-shadow: 0 0 0 2.5px #fff inset,
			/* anillo blanco */
			0 0 0 0px #0a1f63;
		/* borde ya pintado */
	}

	/* .form-check-input[type="radio"]:checked {
    border-color: #1a2a6c;    
    background-color: #fff;
    box-shadow: inset 0 0 0 6px #1a2a6c;  
} */

	/* Optional: hover effect */
	/* .form-check-input[type="radio"]:hover {
    border-color: #1a2a6c;
} */
	.form-control.is-invalid {
		background-image: none !important;
		padding-right: .75rem !important;
	}

	.card-opcion {
		border-radius: 14%;
		width: 100%;
		max-width: 300px;
		height: 150px;
		/* margin: auto; */
		border: 1px solid #ddd;
		border-radius: 12px;
		text-align: center;
		padding: 15px;
		background: #fff;
		box-shadow: 0 3px 8px rgba(0, 0, 0, 0.1);
		display: flex;
		flex-direction: column;
		justify-content: center;
		cursor: pointer;
	}

	.card-opcion img {
		/* width: 50px;
  height: 50px; */
		margin: 0 auto 10px auto;
	}

	.texto-botones {
		font-family: 'Gilroy-SemiBold';
		font-size: 20px;
		color: #152663;
	}

	.texto-contra {
		font-size: 14px;
		font-family: 'Gilroy-Regular';

	}

	.divImg {
		height: 74px;
		display: flex;
		align-items: center;
	}

	/* .mostrar_reembolso{
			display: none;
		} */
	.bi-circle-fill {
		align-items: center !important;
		justify-content: center !important;
		display: flex !important;
	}

	.modalTamanio {
		border-radius: 20px !important;
		/* padding: 30px !important; */
		padding: 6rem 10px !important;
		background: #fff !important;
		box-shadow: 0 5px 25px rgba(0, 0, 0, 0.15);
		width: 500px !important;
		max-width: 90% !important;
	}

	/* Título */
	.tituloCarga {
		font-family: 'Gilroy-Regular';
		font-size: 22px !important;
		font-weight: 600 !important;
		color: #191919 !important;
		margin-bottom: 10px !important;
		text-align: center !important;
	}

	/* Texto */
	.textoCarga {
		font-family: 'Gilroy-Regular';
		font-size: 18px !important;
		color: #191919 !important;
		text-align: center !important;
		margin: 0 !important;
	}

	/* Ocultar el botón "OK" de SweetAlert2 */
	.swal2-confirm {
		display: none !important;
	}

	.tabenvios li.visited i {
		display: block;
		/* height: 20px;
  width: 22px; */
		height: 25px !important;
		width: 25px !important;
		text-align: center;
		margin: 0 auto;
		background: #ffffff;
		line-height: 30px;
		font-size: 11px !important;
		border-radius: 50%;
		border: 3.2px solid var(--color-correo-secondary) !important;
	}

	.tabenvios li i {
		display: block;
		/* height: 20px;
  width: 22px; */
		height: 28px;
		width: 23px;
		text-align: center;
		margin: 0 auto;
		background: #ffffff;
		line-height: 30px;
		font-size: 22px;
		border-radius: 50%;
	}

	.tabenvios li i::before {
		font-weight: bold !important;
	}

	.tabenvios li.active i {
		height: 25px !important;
		width: 25px !important;
		line-height: 30px;
		background: #fff;
		border: 3.2px solid var(--color-correo-primary) !important;
		font-size: 11px !important;
	}

	.bi::before {
		font-weight: bold !important;
	}
</style>
<script>
	//V20181207GC
	var url = "{{ url('/') }}";
	var urllogout = "{{ url('/logout') }}";
	var urldashboard = "{{ url('/dashboard') }}";
	var urlmessage_home = "{{ url('/message-home') }}"; /* add message_home kb-132 */
	var eltoken = "<?php echo csrf_token() ?>";
</script>
<script src="{{ asset('js/regisadic.js') }}"></script>
<script src="{{ asset('js/formularios_regisadic/formulario_internacionales.js') }}"></script>
<script src="{{ asset('js/datelang_bootstrap.js') }}"></script>
<link rel="stylesheet" href="{{ asset('mcr/css/estilos-inputs.css') }}">
<input type="hidden" id="documentohidden" value="" />
<input type="hidden" id="cuilok" value="" />
<input type="hidden" id="alerta3" value="" />
<input type="hidden" id="alerta2" value="" />
{{-- div de ayuda que se activa con mouseover o focus  --}}
<link rel="stylesheet" href="{{ asset('css/ayudita.css') }}" type="text/css">
{{--<link rel="stylesheet" href="{{ asset('css/cliente/datosadic.css') }}?r={{ config('version.v') }}" type="text/css" media="all" />--}}
<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


<div class="container mt-5 p-4">
	<div class="row justify-content-center">
		<div class="col-12 py-3">
			<h3 class="page-header" id="titulo_rotulador">Generador de rótulos y formularios </h3>
		</div>
		<div class="col-12 fs-7 mb-4" style="margin-top: -10px; font-size:14px;color:#49454f">
			<!-- ¡Ahorra tiempo y esfuerzo con nuestra herramienta líder en confección de etiquetas de envío! Nuestro Generador de rótulos te permite crear etiquetas de manera rápida, precisa y profesional -->
			Rótulos y formularios en segundos. Rápido, fácil y profesional, como lo necesitás.
		</div>
	</div>
	<div class="card" style="border: 0;">
		<div class="container p-2 position-relative">
			<!-- Botones -->
			<div class=" my-5 p-2 row justify-content-center gap-md-4 gap-3" id="formularios">
				<div class="col-12 row justify-content-md-end justify-content-center col-md-6 mb-3">
					<div id="btn-nacionales" class="card-opcion">
						<div class="divImg  ">
							<img src="{{ asset('/mcr/img/enviosNacionales.png') }}" alt="Argentina" />
						</div>
						<p class="mb-0 texto-botones">Envíos Nacionales</p>
					</div>
				</div>
				<div class="col-12 row justify-content-md-start col-md-6 mb-3 justify-content-center">
					<div id="btn-internacionales" class="card-opcion ">
						<div class="divImg  ">
							<img src="{{ asset('/mcr/img/enviosInternacionales.png') }}" alt="Mundo" />
						</div>
						<p class="mb-0 texto-botones">Envíos Internacionales</p>
					</div>
				</div>
			</div>
		</div>
		<div id="formulario_nacional" class="d-none">
			<div class=" fs-5 fw-semibold" style="padding: 0.5rem 1rem ;">
				<!-- Datos del <span id="etiqueta-datosdel" style="font-weight:bold;">Origen</span> -->
				<span id="etiqueta-datosdel" style="font-weight:bold;">Origen</span>
			</div>
			<div class="card-body text-center p-1 p-md-5 pt-md-0">
				<div class="row mb-2">
					<div class="col-12">
						<ul id="ulenvios" class="nav nav-tabs justify-content-around tabenvios" role="tablist">
							<li id="lienvio" role="presentation" class="active lienvios">
								<a id="envio" href="#panel1" aria-controls="panel1" role="tab" data-bs-toggle="tab" class="botontabsel botonLi1">
									<i class="bi bi-circle-fill"></i>
									<!-- <p>Origen</p> -->
								</a>
							</li>
							<li id="lidestino" role="presentation" class="lienvios">
								<a id="destino" href="#panel2" aria-controls="panel2" role="tab" data-bs-toggle="tab" class="botontab botontab-estadoinicial botonLi2">
									<i class="bi bi-circle"></i>
									<!-- <p>Destino</p> -->
								</a>
							</li>
							<li id="liproducto" role="presentation" class="lienvios">
								<a id="producto" href="#panel3" aria-controls="panel3" role="tab" data-bs-toggle="tab" class="botontab botontab-estadoinicial botonLi3">
									<i class="bi bi-circle"></i>
									<!-- <p>Paquete</p> -->
								</a>
							</li>
						</ul>
					</div>
				</div>

				<div class="row">
					<!--Panel 1-->
					<div class="tab-content datos px-2 px-md-5">
						<div class="alert alert-info alert-dismissable fade show" style="display:none;" id="divalerta">
							<a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
							<p id="mensaje_alerta"></p>
						</div>
						<p class="mensaje-pickup"></p>
						<div id="panel1" class="tab-pane px-2 px-md-5 active show" role="tabpanel">
							<div class="row mb-2">
								<div class="col-12">
									<div class="form-group form-floating">
										<input id="nombre_origen" type="text" class="form-control" name="nombre_origen"
											placeholder="Razón Social / Nombre y Apellido" maxlength="35" required
											data-checkfield="true">
										<label for="nombre_origen">Razón Social / Nombre y Apellido</label>
									</div>
								</div>
							</div>
							<div class="row mb-2">
								<div class="col-12">
									<div class="form-group form-floating">
										<select class="form-select" name="provincia_origen" name="provincia_origen" id="provincia_origen"
											onChange="cambioSucursal('origen',''); checkcp('origen', document.getElementById('cp_origen'))" required
											data-checkfield="true">
											<option value="" selected="selected">Seleccione</option>
											@foreach ($provincias as $provincia)
											<option value="{{ $provincia['codigo'] }}">{{ $provincia['nombre'] }}</option>
											@endforeach
										</select>
										<label for="provincia_origen">Provincia</label>
									</div>
								</div>
							</div>
							<div class="row mb-2">
								<div class="col-12">
									<div class="form-group form-floating">
										<input id="localidad_origen" type="text" class="form-control" name="localidad_origen"
											placeholder="Localidad" maxlength="40" required
 											data-checkfield="true">
										<label for="localidad_origen">Localidad</label>
									</div>
								</div>
							</div>
							<!-- <div class="row mb-2">
										<div class="col-12">
											<div class="form-group form-floating">
												<input id="calle_origen" type="text" class="form-control" name="calle_origen"
													placeholder="Calle" maxlength="150" required
													title="Nombre de la calle desde donde realizás el envío"
													data-checkfield="true">
												<label for="calle_origen">Calle</label>
											</div>
										</div>
									</div> -->
							<div class="row mb-2">
								<div class="col-12">
									<div class="form-group form-floating">
										<input id="calle_origen" type="text" class="form-control" name="calle_origen"
											placeholder="Dirección" maxlength="40" required
											data-checkfield="true">
										<label for="calle_origen">Dirección</label>
									</div>
								</div>
							</div>
							<div class="row mb-2">
								<div class="col-12">
									<div class="form-group form-floating">
										<input id="cp_origen" type="text" class="form-control" name="cp_origen"
											placeholder="Código postal" maxlength="4" onBlur="checkcp('origen', this)" required
											data-checkfield="true">
										<label for="cp_origen">Código postal</label>
									</div>
								</div>
							</div>
							<!-- LO DE ANTES -->
							<!-- <div class="row mb-2">
										<div class="col-12">
											<div class="form-group form-floating">
												<input id="origen_altura" type="text" class="form-control" name="origen_altura"
													placeholder="Altura"  maxlength="10" pattern="[0-9]{1,10}$" required
													title="Altura de la calle desde donde realizás el envío"
													data-checkfield="false">
												<label for="origen_altura">Altura</label>
											</div>
										</div>
									</div>
									<div class="row mb-2">
										<div class="col-lg-4 col-12 mb-2">
											<div class="form-group form-floating">
												<input id="piso_origen" type="text" class="form-control" name="piso_origen"
													placeholder="Piso" maxlength="3" pattern="[a-z0-9]{1,3}$" required
													title="Piso del domicilio desde donde realizás el envío"
													data-checkfield="false">
												<label for="piso_origen">Piso</label>
											</div>
										</div>
										<div class="col-lg-4 col-12 mb-2">
											<div class="form-group form-floating">
												<input id="departamento_origen" type="text" class="form-control" name="departamento_origen"
													placeholder="Depto" maxlength="3" pattern="[a-z0-9]{1,3}$" required
													title="Departamento del domicilio desde donde realizás el envío"
													data-checkfield="false">
												<label for="departamento_origen">Depto</label>
											</div>
										</div>

										<div class="col-lg-4 col-12 mb-2">
											<div class="form-group form-floating">
												<input id="cp_origen" type="text" class="form-control" name="cp_origen"
													placeholder="Código postal" maxlength="4" onBlur="checkcp('origen')" required
													title="Código postal del domicilio consignado arriba"
													data-checkfield="true">
												<label for="cp_origen">Código postal</label>
											</div>
										</div>
									</div> -->
							<div class="row mb-2 text-start">
								<div class="col-12">
									<div class="form-group">
										<label for="origen">Vas a llevar tu/s paquetes a:</label>
									</div>
								</div>
							</div>
							<div class="row mb-2">
								<div class="col-12">
									<div class="form-group form-floating">
										<select class="form-select" name="sucursal_origen" id="sucursal_origen"
											onChange="cambioSucursal('origen',this.value)" required
											data-checkfield="true">
											<option value="" selected="selected">Seleccione</option>
										</select>
										<label for="sucursal_origen">Sucursal</label>
										<span class="datosSucursal text-muted small"></span>
									</div>
								</div>
							</div>
							<div id="panel1-errors-back" class="text-start d-none">
								<p></p>
							</div>
							<!-- PARTE NUEVA DE REEMBOLSO -->
							<div class="row mb-2">
								<div class="col-12">
									<div class="form-group d-flex align-items-center">
										<label class="me-4">¿Envío contra reembolso?</label>

										<div class="form-check me-3">
											<input class="form-check-input" type="radio" name="reembolso" id="reembolso_si" value="1">
											<label class="form-check-label" for="reembolso_si">Sí</label>
										</div>

										<div class="form-check">
											<input class="form-check-input" type="radio" name="reembolso" id="reembolso_no" value="0" checked>
											<label class="form-check-label" for="reembolso_no">No</label>
										</div>
									</div>
								</div>
							</div>
							<div class="row mb-2 mostrar_reembolso d-none">
								<div class="col-12">
									<p class="text-start">
										A continuación completá los datos que utilizaremos para
										generar el giro de cobro. Tené en cuenta que, en caso de
										indicar una persona jurídica, al momento del cobro deberás
										presentar la documentación que acredite la personería.
									</p>
								</div>
							</div>
							<div class="row mb-2 mostrar_reembolso d-none">
								<div class="col-12">
									<div class="form-group form-floating">
										<input id="razon_social_reembolso" type="text" class="form-control validar" name="razon_social_reembolso"
											placeholder="Razón social - Nombre/s y Apellido/s"
											maxlength="35">
										<label for="razon_social_reembolso">Razón social - Nombre/s y Apellido/s</label>
									</div>
								</div>
							</div>
							<div class="row mb-2 mostrar_reembolso d-none">
								<div class="col-12">
									<div class="form-group form-floating">
										<input id="email_reembolso" type="email" class="form-control validar" name="email_reembolso"
											placeholder="Correo electrónico"
											maxlength="50">
										<label for="email_reembolso">Correo electrónico</label>
									</div>
									<div id="emailFeedback" class="invalid-feedback text-start">
										Por favor ingrese un correo válido.
									</div>
								</div>
							</div>
							<div class="row mb-2 mostrar_reembolso d-none">
								<div class="col-12">
									<div class="row">
										<div class="col-4">
											<div class="form-group form-floating">
												<select class="form-select validar" name="tipo_documento" id="tipo_documento"
													>
													<option value="" selected>Seleccione</option>
													<option value="LE">Libreta de Enrolamiento</option>
													<option value="LC">Libreta Cívica</option>
													<option value="DNI">Documento Nac. de Identidad</option>
													<option value="CI">Cédula Extranjera</option>
													<option value="PAS">Pasaporte</option>
													<option value="CUIT">CUIT</option>
													<option value="CUIL">CUIL</option>
												</select>
												<label for="tipo_documento">Tipo Documento</label>
											</div>
										</div>

										<div class="col-8">
											<div class="form-group form-floating">
												<input id="dni" type="text" class="form-control validar" name="dni"
													placeholder="Código postal">
												<label for="dni">Número de documento</label>
											</div>
										</div>
									</div>
								</div>
							</div>
							<!-- <div class="row mb-2 mostrar_reembolso d-none">
								<div class="col-12">
									<div class="form-group form-floating">
										<input id="dni" type="text" class="form-control validar" name="dni"
											placeholder="Código postal"
											title="Código postal del domicilio consignado arriba">
										<label for="dni">Número de documento</label>
									</div>
								</div>
							</div> -->
							<div class="row mb-2 mostrar_reembolso d-none">
								<div class="col-12">
									<div class="form-group form-floating">
										<select class="form-select validar" name="posicion_iva" id="posicion_iva"
											>
											<option value="" selected>Seleccione</option>
											<option value="CF">Consumidor Final</option>
											<option value="EXE">Exento</option>
											<option value="NR">No Responsable</option>
											<option value="RI">Responsable Inscripto</option>
											<option value="RM">Responsable Monotributo</option>
											<option value="SNC">Sujeto No Categorizado</option>
										</select>
										<label for="posicion_iva">Posición fiscal ante el IVA</label>
									</div>
								</div>
							</div>

							<div class="row mb-2 text-start">
								<div class="col-12">
									<div id="panel1-errors" class="d-none">
										<small class="text-danger fw-semibold">* Campo obligatorio</small>
									</div>
								</div>
							</div>
							<div class="row mb-2 text-start">
								<div class="col-12">
									<div id="panel1-errors-documento" class="d-none">
										<small class="text-danger fw-semibold"></small>
									</div>
								</div>
							</div>
							<!-- <div id="panel1-errors-back" class="alert alert-danger d-none">
								<p style="white-space: pre-line;"></p>
							</div> -->
							<!-- <div id="panel1-errors-back" class="text-start d-none">
								<p></p>
							</div> -->

							<div class="row mb-2">
								<div class="col-12 row justify-content-center pt-4">
									<div class="col-12 col-lg-6 text-lg-start text-center my-2">
										<button type="button" onclick="window.location.href='{{ url("") }}'; " class="btn btn-correo-tertiary btn-cancelar-envios">
											Cancelar
										</button>
									</div>
									<div class="col-12 col-lg-3 text-lg-end text-center my-2">
										<button  type="button"
											onClick='clickAtras("origen")' class="btn btn-correo-secondary boton-siguiente btn-atras-envios">
											Atrás
										</button>
									</div>
									<div class="col-12 col-lg-3 text-lg-start text-center my-2 px-0">
										<button id="btn-siguiente-envios" 
											type="button" onClick='clicksiguiente("#lidestino")'
											class="btn btn-correo-primary btn-siguiente-envios boton-siguiente btn-siguiente-envios">
											Siguiente
										</button>
									</div>
								</div>
							</div>
						</div>
						<!--/.Panel 1-->
						<!--Panel 2-->
						<div id="panel2" class="tab-pane px-2 px-md-5" role="tabpanel">
							<div class="col-12 row justify-content-center mb-2 encabezado">
								<!-- <p>Completar los datos de 'destino', te pedimos que selecciones qué modalidad de entrega vas a querer.</p> -->
								<p>Seleccioná modalidad de entrega.</p>
								<!-- <div class="col-12 col-lg-4 pb-3 pb-md-0 ps-5 ps-md-0">
									<div class="form-check">
										<input class="form-check-input" type="radio" name="tipoDestino" id="sucursal" value="ES" onClick="destino(this);">
										<label class="form-check-label" for="sucursal">
 											Sucursal
										</label>
									</div>
								</div>
								<div class="col-12 col-lg-4 pb-3 pb-md-0 ps-5 ps-md-0">
									<div class="form-check">
										<input class="form-check-input" type="radio" name="tipoDestino" id="domicilio" value="ED" onClick="destino(this);">
										<label class="form-check-label" for="domicilio">
 											Domicilio
										</label>
									</div>
								</div> -->

								<div class="row justify-content-center">
									<div class="col-md-auto">
										<div class="form-check d-flex justify-content-center gap-2">
											<input class="form-check-input" type="radio" name="tipoDestino" id="sucursal" value="ES" onClick="destino(this);">
											<label class="form-check-label" for="sucursal">
												<!-- Entrega en sucursal -->
												Sucursal
											</label>
										</div>
									</div>
									<div class="col-md-auto">
										<div class="form-check d-flex justify-content-center gap-2">
											<input class="form-check-input" type="radio" name="tipoDestino" id="domicilio" value="ED" onClick="destino(this);">
											<label class="form-check-label" for="domicilio">
												<!-- Entrega en domicilio -->
												Domicilio
											</label>
										</div>
									</div>
								</div>
							</div>

							<!-- DESTINO  -->
							<div class="destino">
								<div class="row mb-2">
									<div class="col-12">
										<div class="form-group form-floating">
											<input id="nombre_destino" type="text" class="form-control" name="nombre_destino"
												placeholder="Razón Social / Nombre y Apellido" maxlength="35" required
												data-checkfield="true">
											<label for="nombre_destino">Razón Social / Nombre y Apellido</label>
										</div>
									</div>
								</div>
								<div class="row mb-2">
									<div class="col-12">
										<div class="form-group form-floating">
											<select class="form-select" name="provincia_destino" id="provincia_destino"
												onChange="cambioSucursal('destino',''); checkcp('destino', document.getElementById('cp_destino'))" required
												data-checkfield="true">
												<option value="" selected="selected">Seleccione</option>
												@foreach ($provincias as $provincia)
												<option value="{{ $provincia['codigo'] }}">{{ $provincia['nombre'] }}</option>
												@endforeach
											</select>
											<label for="provincia_destino">Provincia</label>
										</div>
									</div>
								</div>

								<div id="sucursal_destino_label">
									<div class="row mb-2">
										<div class="col-12">
											<div class="form-group form-floating">
												<select class="form-select" name="sucursal_destino" id="sucursal_destino"
													onChange="cambioSucursal('destino',this.value)" required
													data-checkfield="false">
													<option value="" selected="selected">Seleccione</option>
													@foreach ($sucursales as $sucursal)
													<option value="{{ $sucursal['codigoSucursal'] }}">{{ $sucursal['descripcion'] }}</option>
													@endforeach
												</select>
												<label for="sucursal_destino">Sucursal de destino</label>

												<label for="sucursal_destino">Sucursal</label>
												<span class="datosSucursalDestino text-muted small"></span>
											</div>
										</div>
									</div>
									<input type="hidden" id="retiraensucu" name="retiraensucu" value="" data-checkfield="false" />
									<input type="hidden" id="sucursal_destino_direcc" data-checkfield="false">
									<input type="hidden" id="sucursal_destino_nombre" data-checkfield="false">
									<input type="hidden" id="sucursal_destino_cp" data-checkfield="false">
								</div>

								<div class="domicilio-destino">
									<div class="row mb-2">
										<div class="col-12">
											<div class="form-group form-floating">
												<input id="localidad_destino" type="text" class="form-control" name="localidad_destino"
													placeholder="Localidad" maxlength="35" required
													data-checkfield="true">
												<label for="localidad_destino">Localidad</label>
											</div>
										</div>
									</div>
									<!-- <div class="row mb-2">
												<div class="col-12">
													<div class="form-group form-floating">
														<input id="calle_destino" type="text" class="form-control" name="calle_destino"
															placeholder="Dirección" maxlength="150" required
															title="Nombre de la calle de la empresa a la que se le envía o de quién recibe"
															data-checkfield="true">
														<label for="calle_destino">Dirección</label>
													</div>
												</div>
											</div> -->
									<div class="row mb-2">
										<div class="col-12">
											<div class="form-group form-floating">
												<input id="calle_destino" type="text" class="form-control" name="calle_destino"
													placeholder="Dirección" maxlength="50" required
													data-checkfield="true">
												<label for="calle_destino">Dirección</label>
											</div>
										</div>
									</div>
									<div class="row mb-2">
										<div class="col-12">
											<div class="form-group form-floating">
												<input id="cp_destino" type="text" class="form-control" name="cp_destino"
													placeholder="Código postal" maxlength="4" onBlur="checkcp('destino', this)" required
													data-checkfield="true">
												<label for="cp_destino">Código postal</label>
											</div>
										</div>
									</div>

									<!-- LO DE ANTES -->
									<!-- <div class="row mb-2">
												<div class="col-12">
													<div class="form-group form-floating">
														<input id="altura_destino" type="text" class="form-control" name="altura_destino"
															placeholder="Altura"  maxlength="10" pattern="[0-9]{1,10}$"
															title="Altura de la calle ingresada arriba"
															data-checkfield="false">
														<label for="altura_destino">Altura</label>
													</div>
												</div>
											</div>
											<div class="row mb-2">
												<div class="col-lg-4 col-12 mb-2">
													<div class="form-group form-floating">
														<input id="piso_destino" type="text" class="form-control" name="piso_destino"
															placeholder="Piso" maxlength="3" pattern="[a-z0-9]{1,3}$" required
															title="Piso del domicilio desde donde realizás el envío"
															data-checkfield="false">
														<label for="piso_destino">Piso</label>
													</div>
												</div>
												<div class="col-lg-4 col-12 mb-2">
													<div class="form-group form-floating">
														<input id="departamento_destino" type="text" class="form-control" name="departamento_destino"
															placeholder="Depto" maxlength="3" pattern="[a-z0-9]{1,3}$" required
															title="Departamento del domicilio desde donde realizás el envío"
															data-checkfield="false">
														<label for="departamento_destino">Depto</label>
													</div>
												</div>

												<div class="col-lg-4 col-12 mb-2">
													<div class="form-group form-floating">
														<input id="cp_destino" type="text" class="form-control" name="cp_destino"
															placeholder="Código postal" maxlength="4" onBlur="checkcp('destino')" required
															title="Código postal del domicilio de destino del paquete consignado arriba. Solo los 4 números, por ejemplo: 1842 "
															data-checkfield="true">
														<label for="cp_destino">Código postal</label>
													</div>
												</div>
											</div> -->
									<div class="row mb-2">
										<div class="col-12">
											<div class="form-group form-floating">
												<input id="observaciones_destino" type="text" class="form-control" name="observaciones_destino"
													placeholder="Observaciones del domicilio" maxlength="30"
													data-checkfield="false">
												<label for="observaciones_destino">Observaciones del domicilio</label>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="row mb-2 text-start">
								<div class="col-12">
									<div id="panel2-errors" class="d-none">
										<small class="text-danger fw-semibold">* Campo obligatorio</small>
									</div>
								</div>
							</div>
							<div class="row mb-2 text-start">
								<div class="col-12">
									<div id="panel2-msg-warnning" class="d-none">
										<small style="color:#131313" class="fw-semibold">Para retirar el envío, el destinatario deberá abonar la tarifa vigente en concepto de Poste Restante.</small>
									</div>
								</div>
							</div>
							<!-- <div id="panel2-errors-back" class="alert alert-danger d-none">
								<p style="white-space: pre-line;"></p>
							</div> -->
							<div id="panel2-errors-back" class="text-start d-none">
								<p style=""></p>
							</div>
							<div class="row mb-2">
								<div class="col-12 row justify-content-center pt-4">
									<div class="col-12 col-lg-6 text-lg-start text-center my-2">
										<button type="button" onclick="window.location.href='{{ url("") }}'; " class="btn btn-correo-tertiary btn-cancelar-envios">
											Cancelar
										</button>
									</div>
									<div class="col-12 col-lg-3 text-lg-end text-center my-2">
										<button  type="button"
											onClick='clickAtras("#lienvio")' class="btn btn-correo-secondary boton-siguiente btn-atras-envios">
											Atrás
										</button>
									</div>
									<div class="col-12 col-lg-3 text-lg-start text-center my-2 px-0">
										<button id="btn-siguiente-envios"
											type="button" onClick='clicksiguiente("#liproducto")'
											class="btn btn-correo-primary btn-siguiente-envios boton-siguiente btn-siguiente-envios">
											Siguiente
										</button>
									</div>
								</div>
							</div>
						</div>
						<!--/.Panel 2-->
						<!--Panel 3-->
						<div id="panel3" class="tab-pane px-2 px-md-5" role="tabpanel">
							<div class="row mb-2">
								<div class="col-12">
									<p class="texto-contra">
										Debés configurar el peso de tus productos en kilogramos. <br/>
										Ejemplo: un envío que pesa 500 gramos debe ser ingresado como 0,5 kg.
									</p>
								</div>
							</div>
							<div class="row mb-2">
								<div class="col-12">
									<div class="form-group form-floating">
										<input id="envio-peso" type="text" class="form-control clsEnvioPeso" name="peso"
											placeholder="Peso (kg)" size="9" required
											
											texto_ayuda="Peso en kilogramos del paquete que enviás"
											data-checkfield="true">
										<label for="envio-peso">Peso (kg)</label>
									</div>
									<input pattern="[0-9]{1,6}$"
										texto_ayuda="Peso en kilogramos del paquete que enviás"
										type="text" id="envio-peso-hidden" class="form-control clsEnvioPeso" size="9"
										pattern="[0-9]{1,6}$" placeholder="3 Kgs" style="display:none;" data-checkfield="false" />
								</div>
							</div>
							<div class="row mb-2  mostrar_reembolso d-none ">
								<div class="col-12">
									<div class="form-group form-floating">
										<input id="valor_contra_rembolso"
											type="text" class="form-control validar" name="valor_contra_rembolso"
											placeholder="Valor Contra Rembolso" maxlength="11">
										<label for="valor_contra_rembolso">Valor Contra Rembolso</label>
									</div>
								</div>
							</div>
							
							<div class="row mb-2 ">
								<div class="col-12">
									<div class="form-group form-floating">
										<select class="form-select" name="modalidad_envio" id="modalidad_envio"
											required data-checkfield="true">
											<option value="" selected>Seleccione</option>
											<option value="HO">Encomienda Correo Clásica</option>
											<option value="HX">Encomienda Correo Prioritaria</option>
										</select>
										<label for="modalidad_envio">Modalidad de envío</label>
									</div>
								</div>
							</div>

							<div class="row mb-2 text-start">
								<div class="col-12">
									<div id="panel3-errors" class="d-none">
										<small class="text-danger fw-semibold">* Campo obligatorio</small>
									</div>
								</div>
							</div>
							<div class="row mb-2 text-start">
								<div class="col-12">
							<div id="panel3-errors-back" class=" d-none">
								<small class="text-danger personalizado fw-semibold"></small>
							</div>
								</div>
							</div>
							<div class="row mb-2">
								<div class="col-12 row justify-content-center pt-4">
									<div class="col-12 col-lg-6 text-lg-start text-center my-2">
										<button type="button" onclick="window.location.href='{{ url("") }}'; " class="btn btn-correo-tertiary btn-cancelar-envios">
											Cancelar
										</button>
									</div>
									<div class="col-12 col-lg-3 text-lg-end text-center my-2">
										<button  type="button"
											onClick='clickAtras("#lidestino");'
											class="btn btn-correo-secondary boton-siguiente btn-atras-envios">
											Atrás
										</button>
									</div>
									<div class="col-12 col-lg-3 text-lg-start text-center my-2 px-0">
										<button id="btnagregar" 
											type="button" onclick="ultimoCheck();"
											class="btn btn-correo-primary btn-siguiente-envios boton-siguiente btn-siguiente-envios"
											style="width: 165px;">
											Generar Rótulo
										</button>
									</div>
								</div>
							</div>
							<div id="imgcargando" style="font-size: 0.8em; width: 120% !important; color: #1c8895; float: right; width: 50%; position: absolute; margin: 20px; margin-top: 20px; display:none">
								<img src="{{ url('/') }}/img/cargandochiquito2.gif" style="height:20px; " id="imgcarga">
								por favor esperá un momento mientras se genera el rótulo...
							</div>
						</div>
						<!--/.Panel 3-->
						<form id="formRotulo" method="post" action="{{ url('/') }}/genrotulo">
							<input type="hidden" name="noap_orig" id="noap_orig">
							<input type="hidden" name="prov_orig" id="prov_orig">
							<input type="hidden" name="loc_orig" id="loc_orig">
							<input type="hidden" name="call_orig" id="call_orig">
							<input type="hidden" name="alt_orig" id="alt_orig">
							<input type="hidden" name="piso_orig" id="piso_orig">
							<input type="hidden" name="depto_orig" id="depto_orig">
							<input type="hidden" name="cp_orig" id="cp_orig">
							<input type="hidden" name="obs_orig" id="obs_orig">
							<input type="hidden" name="suc_orig" id="suc_orig">
							<input type="hidden" name="suc_orig_calle" id="suc_orig_calle">
							<input type="hidden" name="suc_orig_nombre" id="suc_orig_nombre">
							<input type="hidden" name="destinos" id="destinos">
							<input type="hidden" name="noap_dest" id="noap_dest">
							<input type="hidden" name="prov_dest" id="prov_dest">
							<input type="hidden" name="loc_dest" id="loc_dest">
							<input type="hidden" name="call_dest" id="call_dest">
							<input type="hidden" name="alt_dest" id="alt_dest">
							<input type="hidden" name="piso_dest" id="piso_dest">
							<input type="hidden" name="dpto_dest" id="dpto_dest">
							<input type="hidden" name="cp_dest" id="cp_dest">
							<input type="hidden" name="obs_dest" id="obs_dest">
							<input type="hidden" name="suc_dest" id="suc_dest">
							<input type="hidden" name="peso_prod" id="peso_prod">
							<input type="hidden" name="modalidad_prod" id="modalidad_prod">

							<input type="hidden" name="razon_soc_origen" id="razon_soc_origen">
							<input type="hidden" name="email_origen" id="email_origen">
							<input type="hidden" name="tipo_dni_orig" id="tipo_dni_orig">
							<input type="hidden" name="dni_orig" id="dni_orig">
							<input type="hidden" name="iva_orig" id="iva_orig">
							<input type="hidden" name="valor_prod" id="valor_prod">
							<input type="hidden" id="reembols_hidden" name="reembols_hidden" value="0">

						</form>
					</div>
				</div>
			</div>
		</div>
		<div id="formulario_internacional" class="d-none">
			@include('formularios_regisadic.formularios_internacionales')
		</div>
	</div>

</div>

<!-- MODALS GENERICOS -->
<!--div class="modal fade" id="myModalGenerico" role="dialog" el face trae problemas con el loading-->
<div class="modal fade" id="myModalGenerico" role="dialog">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal">&times;</button>
				<h4 class="modal-title" id="mensajeModalTitleGen">Mensaje</h4>
			</div>
			<div class="modal-body" id="mensajeModalBodyGen">
			</div>
			<div class="modal-footer" id="mensajeModalFooterGen">
				<button type="button" class="btn btn-default" data-dismiss="modal">Aceptar</button>
			</div>
		</div>
	</div>
</div>
<!-- MODAL LOADING -->
<div class="modal" id="modalLoading" role="dialog">
	<div class="modal-dialog modal-sm">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title" id="msgLoading">Cargando...</h4>
			</div>
			<div class="modal-body" id="dvLoading">
			</div>
		</div>
	</div>
</div>
<script>
    const VALOR_CREM = {{ $valor_crem }};
</script>
<!--  footer  -->
@include('mcr.footer')
@endsection