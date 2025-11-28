{{--@include('templates.header')--}}
@extends('mcr.menu_completo')

@section('contenido_pagina')
	<!--  register  -->
	@include('mcr.register')
	<link rel="stylesheet" href="{{ asset('mcr/css/estilos-inputs.css') }}">

	<style>
		.form-group {
			margin-bottom: 15px;
			/* margin-top: 8px; */
		}

		/* .form-floating  {
			color: #191919;
		} */
		/* .form-group.form-floating{
			margin: 0.5rem 0px;
			} */
		.form-group.form-floating .form-control:not(:placeholder-shown)+label,
		.form-group.form-floating .form-control.focused+label,
		.form-group.form-floating .form-control:focus+label,
		.form-group.form-floating .form-select:focus~label {
			background-image: none;
		}

		input+label {
			color: #49454f;
		}

		input:disabled {
			background-color: white !important;
			color: #a7a7a7;
		}

		input:disabled+label {
			color: #a7a7a7 !important;

		}

		input+label {
			/* color: #191919 !important; */
		}

		#image_captcha {
			width: 120px !important;
		}

		#div_captcha {
			text-align: left !important;
		}

		.contenedorContacto {
			width: 100% !important;
		}

		.txtArea {
			resize: none;
			overflow-y: hidden;
		}
	</style>

	@if (Auth::guest())
		<style>
			.ocultarAnonimo {
				display: none !important;
			}
		</style>
	@else
		<style>
			.ocultarLoged {
				display: none !important;
			}
		</style>
	@endif

	@include('templates.google_GTM_body')
	<div class="container-fluid bg-correo-very-light-grey mt-3  p-5 pt-0 justify-content-center">
		<div class="row contenedorContacto g-0 ">
			<div class="">
				<h3 class="page-header " style="padding: 0;">
					Contacto, sugerencias y reclamos aquí
				</h3>
			</div>
			<div class="mb-4">
				Completá el siguiente formulario y te responderemos a la brevedad
			</div>
			<div class="container content-container">
				<div class="card" style="border:0">
					<div class="card-body p-2 p-md-5">
						<div class="row">
							<div>
								<form class="px-2 px-md-5" style="padding:0!important ;" id="form_reclamoff"
									name="form_reclamoff" action="{{ url('/reclamosend') }}" method="POST"
									enctype="multipart/form-data" onsubmit="return false;">
									{{ csrf_field() }}
									<div class="row mb-2">
										<div class="col-12">
											<div class="form-group form-floating" id="fgnombre">
												<input placeholder="Nombre completo" {{ $esreadonly }}
													ayuda="Ingresa tu nombre" onfocus="sinError('nombre');"
													onkeyup="sinError('nombre');" type="text" name="nombre" id="nombre"
													class="form-control" value="{{ $nombre }}" maxlength="30" />
												<label for="Nombre completo" class="spReq">Nombre completo</label>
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
												<input placeholder="Correo electrónico" {{ $esreadonly }}
													ayuda="Email de contacto" onfocus="sinError('email');"
													onkeyup="sinError('email');" type="text" name="email" id="email"
													class="form-control" value="{{ $email }}" maxlength="190" />
												<label for="Correo electronico" class="spReq">Correo electrónico</label>
											</div>
										</div>
									</div>

									<div class="row row-div dvsep ocultarAnonimo" id="row_4">
										<div class="col-lg-6" id="row_2_col_1"></div>
										<div class="col-lg-6" id="row_2_col_2"></div>
									</div>

									<div class="row mb-2 ocultarAnonimo">
										<div class="col-12">
											<div class="form-group form-floating ocultarAnonimo" id="fgtelefono">
												<input {{ $esreadonly }} placeholder="Teléfono"
													onfocus="sinError('telefono');" onkeyup="sinError('telefono');"
													value="{{$telefono}}" name="telefono" id="telefono" class="form-control"
													pattern="[0-9]{1,10}$"
													data-original-title="Sólo el número de teléfono de la empresa o persona"
													type="text" maxlength="10" />
												<label for="telefono" class="spReq">Tel&eacute;fono</label>
											</div>
										</div>
									</div>

									<div class="row row-div dvsep ocultarAnonimo" id="row_4">
										<div class="col-lg-6" id="row_2_col_1"></div>
										<div class="col-lg-6" id="row_2_col_2"></div>
									</div>

									<div class="row mb-2 ocultarAnonimo">
										<div class="col-12">
											<div class="form-group form-floating ocultarAnonimo" id="fgcalle">
												<input {{ $esreadonly }} ayuda="Dirección" value="{{ $calle }} " type="text"
													name="calle" id="calle" onfocus="sinError('calle');"
													onkeyup="sinError('calle');" class="form-control" maxlength="100" />
												<label for="Direccion" class="spReq">Direcci&oacute;n</label>
											</div>
										</div>
									</div>

									<div class="row row-div dvsep ocultarAnonimo" id="row_4">
										<div class="col-lg-6" id="row_2_col_1"></div>
										<div class="col-lg-6" id="row_2_col_2"></div>
									</div>

									<div class="row mb-2 ocultarAnonimo">
										<div class="col-12">
											<div class="form-group form-floating ocultarAnonimo" id="fglocalidad">
												<input {{ $esreadonly }} ayuda="Localidad" value="{{ $localidad }}"
													type="text" onfocus="sinError('localidad');"
													onkeyup="sinError('localidad');" name="localidad" id="localidad"
													class="form-control" maxlength="200" />
												<label for="Localidad" class="spReq">Localidad</label>
											</div>
										</div>
									</div>

									<div class="row row-div dvsep ocultarAnonimo" id="row_4">
										<div class="col-lg-6" id="row_2_col_1"></div>
										<div class="col-lg-6" id="row_2_col_2"></div>
									</div>

									<div class="row mb-2 ocultarAnonimo">
										<div class="col-12">
											<div class="form-group form-floating ocultarAnonimo" id="fgcp">
												<input {{ $esreadonly }} ayuda="Código postal" value="{{ $cp }}" type="text"
													onfocus="sinError('cp');" onkeyup="sinError('cp');" name="cp" id="cp"
													class="form-control" maxlength="4" />
												<label for="Codigo postal" class="spReq">C&oacute;digo postal</label>
											</div>
										</div>
									</div>

									<div class="row row-div dvsep ocultarAnonimo" id="row_4">
										<div class="col-lg-6" id="row_2_col_1"></div>
										<div class="col-lg-6" id="row_2_col_2"></div>
									</div>

									<div class="row mb-2 ocultarAnonimo">
										<div class="col-12">
											<div class="form-group form-floating ocultarAnonimo" id="fgprovincia">
												<input {{ $esreadonly }} ayuda="Provincia" value="{{ $provincia }}"
													type="text" onfocus="sinError('provincia');"
													onkeyup="sinError('provincia');" name="provincia" id="provincia"
													class="form-control" maxlength="200" />
												<label for="Provincia" class="spReq">Provincia</label>
											</div>
										</div>
									</div>
									<div class="row row-div dvsep ocultarLoged" id="row_4">
										<div class="col-lg-6" id="row_2_col_1"></div>
										<div class="col-lg-6" id="row_2_col_2"></div>
									</div>

									{{-- <div class="row mb-2">
										<div class="col-sm-12 mb-2 mb-md-0 col-md-4 ">
											<div class="form-group form-floating ocultarLoged" id="fgcodigo_area">
												<input placeholder="Cod. Area" onfocus="sinError('codigo_area');"
													onkeyup="sinError('codigo_area');" value="{{$cod_area}}"
													name="codigo_area" id="codigo_area" class="form-control ayudita"
													pattern="[0-9]{1,6}$"
													data-original-title="Código de área del teléfono de la empresa o persona"
													type="text" maxlength="4" />
												<label for="codigo_area" class="spReq">Cod. Area</label>
											</div>
										</div>
										<div class="col-sm-12 col-md-8">
											<div class="form-group form-floating ocultarLoged" id="fgtelefono">
												<input placeholder="Teléfono" onfocus="sinError('telefono');"
													onkeyup="sinError('telefono');" value="{{$telefono}}" name="telefono"
													id="telefono" class="form-control" pattern="[0-9]{1,10}$"
													data-original-title="Sólo el número de teléfono de la empresa o persona"
													type="text" maxlength="10" />
												<label for="telefono" class="spReq">Tel&eacute;fono</label>
											</div>
										</div>
									</div> --}}

									<div class="row row-div dvsep ocultarAnonimo" id="row_4">
										<div class="col-lg-6" id="row_2_col_1"></div>
										<div class="col-lg-6" id="row_2_col_2"></div>
									</div>

									<div class="row mb-2 ocultarAnonimo">
										<div class="col-12">
											<div class="form-group form-floating ocultarAnonimo" id="fgtipo_documento">
												@if($esreadonly == "")
													<select ayuda="Tipo de documento: Ej. CUIT, CUIL, DNI."
														onfocus="sinError('tipo_documento');"
														onchange="sinError('tipo_documento');cambiaTipoDoc(this.value);"
														class="form-control" name="tipo_documento" id="tipo_documento"
														class="form-control">
														<option value="">Seleccionar...</option>
														<option value="CUIT">CUIT</option>
														<option value="CUIL">CUIL</option>
														<option value="DNI">DNI</option>
													</select>
												@else
													<input disabled readonly value="{{ $tipo_documento }}"
														ayuda="Tipo de documento" onfocus="sinError('tipo_documento');"
														onkeyup="sinError('tipo_documento');" type="text" name="tipo_documento"
														id="tipo_documento" class="form-control" maxlength="15" />
												@endif
												<label for="tipo_documento" class="spReq">Tipo de documento</label>
											</div>
										</div>
									</div>

									<div class="row row-div dvsep ocultarAnonimo" id="row_4">
										<div class="col-lg-6" id="row_2_col_1"></div>
										<div class="col-lg-6" id="row_2_col_2"></div>
									</div>

									<div class="row mb-2 ocultarAnonimo">
										<div class="col-12">
											<div class="form-group form-floating ocultarAnonimo" id="fgdocumento">
												<input {{ $esreadonly }} value="{{ $documento }}"
													ayuda="Número de documento" onfocus="sinError('documento');"
													onkeyup="sinError('documento');" type="text" name="documento"
													id="documento" class="form-control" maxlength="11" />
												<label for="numero_documento" class="spReq">N&uacute;mero de
													documento</label>
											</div>
											<input type="hidden" id="documentohidden" value="" />
											<input type="hidden" id="cuilok" value="" />
											<input type="hidden" id="alerta3" value="" />
											<input type="hidden" id="alerta2" value="" />
										</div>
									</div>

									@if (!Auth::guest())
										<div class="row row-div dvsep" id="row_4">
											<div class="col-lg-6" id="row_2_col_1"></div>
											<div class="col-lg-6" id="row_2_col_2"></div>
										</div>

										<div class="row mb-2">
											<div class="col-12">
												<div class="form-group form-floating" id="fgasunto">
													<!-- cambie el orden de los inputs -->
													<input type="hidden" name="asunto"
														value="{{ isset($asunto) ? $asunto : '' }}">
													<input {{ $esreadonly }} placeholder="Cuál es el asunto de tu contacto"
														ayuda="Contanos brevemente que pasó con tu envío"
														onfocus="sinError('asunto');" onkeyup="sinError('asunto');" type="text"
														name="asunto" id="asunto" class="form-control"
														value="{{ isset($asunto) ? $asunto : '' }}" maxlength="80" />
													<label for="asunto" class="spReq">Asunto</label>
												</div>
											</div>
										</div>

										<div class="row row-div dvsep" id="row_4">
											<div class="col-lg-6" id="row_2_col_1"></div>
											<div class="col-lg-6" id="row_2_col_2"></div>
										</div>

										<input type="hidden" id="id_asunto" name="id_asunto"
											value="{{ isset($id_asunto) ? $id_asunto : '' }}">
										@if($id_asunto == 'NOVSTOCK')
											<div class="row mb-2">
												<div class="col-12">
													<div class="form-group form-floating" id="fgsku">
														<input placeholder="Cuál es el asunto de tu contacto"
															ayuda="Contanos brevemente que pasó con tu envío" type="text" name="sku"
															id="sku" class="form-control" value="" maxlength="11" />
														<label for="sku" class="spReq">N° SKU</label>
													</div>
												</div>
											</div>

											<div class="row row-div dvsep" id="row_4">
												<div class="col-lg-6" id="row_2_col_1"></div>
												<div class="col-lg-6" id="row_2_col_2"></div>
											</div>

											<div class="row mb-2">
												<div class="col-12">
													<div class="form-group form-floating" id="fgcliente">
														<input {{ $esreadonly }} placeholder="N° de Cliente"
															ayuda="Número de cliente" type="text" name="nrocliente" id="nrocliente"
															class="form-control" value="{{ $nroCliente }}" maxlength="10" />
														<label for="nrocliente" class="spReq">N° de Cliente</label>
													</div>
												</div>
											</div>

											<div class="row row-div dvsep" id="row_4">
												<div class="col-lg-6" id="row_2_col_1"></div>
												<div class="col-lg-6" id="row_2_col_2"></div>
											</div>

											<div class="row mb-2">
												<div class="col-12">
													<div class="form-group form-floating" id="fgfechayhora">
														<input placeholder="Fecha y hora del intento de consulta"
															ayuda="Fecha y hora del intento de consulta" type="datetime-local"
															name="fecha_hora_consulta" id="fecha_hora_consulta" class="form-control"
															value="" maxlength="10" />
														<label for="fecha_hora_consulta" class="spReq">Fecha y hora del intento de
															consulta</label>
													</div>
												</div>
											</div>

											<div class="row row-div dvsep" id="row_4">
												<div class="col-lg-6" id="row_2_col_1"></div>
												<div class="col-lg-6" id="row_2_col_2"></div>
											</div>

											<div class="row mb-2">
												<div class="col-12">
													<div class="form-group form-floating" id="fgcanal">
														<select ayuda="" name="canal_modulo" id="canal_modulo" class="form-select">
															<option value="">Canal / módulo donde intentó ver stock</option>
															<option value="WEB">WEB</option>
															<option value="APP">APP</option>
														</select>
													</div>
												</div>
											</div>

											<div class="row row-div dvsep" id="row_4">
												<div class="col-lg-6" id="row_2_col_1"></div>
												<div class="col-lg-6" id="row_2_col_2"></div>
											</div>

											<div class="row mb-2">
												<div class="col-12">
													<div class="form-group form-floating" id="fgerrormensaje">
														<input placeholder="Mensaje de error observado"
															ayuda="Ingresar mensaje de error" type="text" name="msgerror"
															id="msgerror" class="form-control" value="" maxlength="500" />
														<label for="msgerror" class="spReq">Mensaje de error observado</label>
													</div>
												</div>
											</div>

										@elseif($id_asunto == 'DEMARMENV')

											<div class="row mb-2">
												<div class="col-12">
													<div class="form-group form-floating" id="fgcliente">
														<input {{ $esreadonly }} placeholder="N° de Cliente"
															ayuda="Número de cliente" type="text" name="nrocliente" id="nrocliente"
															class="form-control" value="{{ $nroCliente }}" maxlength="10" />
														<label for="nrocliente" class="spReq">N° de Cliente</label>
													</div>
												</div>
											</div>

											<div class="row row-div dvsep" id="row_4">
												<div class="col-lg-6" id="row_2_col_1"></div>
												<div class="col-lg-6" id="row_2_col_2"></div>
											</div>

											<div class="row mb-2">
												<div class="col-12">
													<div class="form-group form-floating" id="fg_fecha_pedido">
														<input placeholder="Fecha del pedido"
															ayuda="Momento en que se generó el pedido." type="datetime-local"
															name="fecha_pedido" id="fecha_pedido" class="form-control" value=""
															maxlength="10" />
														<label for="fecha_pedido" class="spReq">Fecha del pedido</label>
													</div>
												</div>
											</div>

											<div class="row row-div dvsep" id="row_4">
												<div class="col-lg-6" id="row_2_col_1"></div>
												<div class="col-lg-6" id="row_2_col_2"></div>
											</div>

											<div class="row mb-2">
												<div class="col-12">
													<div class="form-group form-floating" id="fg_fecha_armado_est">
														<input placeholder="Fecha de armado (estimada/planificada)"
															ayuda="Fecha objetivo de armado según planificación." type="datetime-local"
															name="fecha_armado_est" id="fecha_armado_est" class="form-control"
															value="" maxlength="10" />
														<label for="fecha_armado_est" class="spReq">Fecha de armado
															(estimada/planificada)</label>
													</div>
												</div>
											</div>

											<div class="row row-div dvsep" id="row_4">
												<div class="col-lg-6" id="row_2_col_1"></div>
												<div class="col-lg-6" id="row_2_col_2"></div>
											</div>

											<div class="row mb-2">
												<div class="col-12">
													<div class="form-group form-floating" id="fg_fecha_armado_real">
														<input placeholder="Fecha real de armado"
															ayuda="Momento en que efectivamente se armó el pedido." type="datetime-local"
															name="fecha_armado_real" id="fecha_armado_real" class="form-control"
															value="" maxlength="10" />
														<label for="fecha_armado_real" class="spReq">Fecha real de armado</label>
													</div>
												</div>
											</div>

											<div class="row row-div dvsep" id="row_4">
												<div class="col-lg-6" id="row_2_col_1"></div>
												<div class="col-lg-6" id="row_2_col_2"></div>
											</div>

											<div class="row mb-2">
												<div class="col-12">
													<div class="form-group form-floating" id="fg_fecha_despacho">
														<input placeholder="Fecha de despacho/salida"
															ayuda="Momento en que salió de planta / se despachó." type="datetime-local"
															name="fecha_despacho" id="fecha_despacho" class="form-control" value=""
															maxlength="10" />
														<label for="fecha_despacho" class="spReq">Fecha de despacho/salida</label>
													</div>
												</div>
											</div>

											<div class="row row-div dvsep" id="row_4">
												<div class="col-lg-6" id="row_2_col_1"></div>
												<div class="col-lg-6" id="row_2_col_2"></div>
											</div>

											<div class="row mb-2">
												<div class="col-12">
													<div class="form-group form-floating" id="fg_demora_calculada">
														<input placeholder="Diferencia / demora calculada"
															ayuda="Se calcula automáticamente a partir de las fechas informadas."
															type="text" name="demora_calculada" id="demora_calculada"
															class="form-control" value="" {{ $esreadonly }} />
														<label for="demora_calculada" class="spReq">Diferencia / demora
															calculada</label>
													</div>
												</div>
											</div>

											<div class="row row-div dvsep" id="row_4">
												<div class="col-lg-6" id="row_2_col_1"></div>
												<div class="col-lg-6" id="row_2_col_2"></div>
											</div>

											<div class="row mb-2">
												<div class="col-12">
													<div class="form-group form-floating" id="fg_motivo_demora">
														<input placeholder="Motivo (catálogo)"
															ayuda="Explicación breve o selección de motivo." type="text"
															name="motivo_demora" id="motivo_demora" class="form-control" value=""
															maxlength="200" />
														<label for="motivo_demora" class="spReq">Motivo de demora</label>
													</div>
												</div>
											</div>

											<div class="row row-div dvsep" id="row_4">
												<div class="col-lg-6" id="row_2_col_1"></div>
												<div class="col-lg-6" id="row_2_col_2"></div>
											</div>

											<div class="row mb-2">
												<div class="col-12">
													<div class="form-group form-floating" id="fgadjuntos">
														<input type="file" name="adjuntos[]" id="adjuntos" class="form-control"
															multiple>
														<label for="adjuntos">Adjuntar archivos</label>
														<small class="text-muted">Podés subir varios archivos (PDF, JPG, PNG, XLS,
															XLSX, CSV).</small>
													</div>
												</div>
											</div>
											<div div class="row">
												<div class="col-12">
													<div class="form-group form-floating" id="fg_motivo_demora">
														<input placeholder="Motivo (catálogo)" hidden
															ayuda="Explicación breve o selección de motivo." type="text"
															name="severidad" id="severidad" class="form-control" value=""
															maxlength="200" />
													</div>
												</div>
											</div>


										@elseif($id_asunto == 'DIFFARMENVI')
										<div class="row mb-2">
												<div class="col-12">
													<div class="form-group form-floating" id="fgcliente_tn">
														<input placeholder="N° TN (tracking) o ID cliente"
															ayuda="Envío/órden asociado" type="text" name="nrocliente_tn" id="nrocliente_tn"
															class="form-control" value="" maxlength="11" />
														<label for="nrocliente_tn" class="spReq">N° TN (tracking) o ID cliente</label>
													</div>
												</div>
											</div>

											<div class="row mb-2">
												<div class="col-12">
													<div class="form-group form-floating" id="fgsku">
														<input placeholder="Cuál es el asunto de tu contacto"
															ayuda="Contanos brevemente que pasó con tu envío" type="text" name="sku"
															id="sku" class="form-control" value="" maxlength="11" />
														<label for="sku" class="spReq">N° SKU</label>
													</div>
												</div>
											</div>

											<div class="row row-div dvsep" id="row_4">
												<div class="col-lg-6" id="row_2_col_1"></div>
												<div class="col-lg-6" id="row_2_col_2"></div>
											</div>

											<div class="row mb-2">
												<div class="col-12">
													<div class="form-group form-floating" id="fgcantidadsistema">
														<input placeholder="Cantidad armada"
															ayuda="Lo que el sistema indica (stock registrado)." type="number"
															name="cantidad_sistema" id="cantidad_sistema" class="form-control"
															value="" min="0" />
														<label for="cantidad_sistema" class="spReq">Cantidad armada</label>
													</div>
												</div>
											</div>

											<div class="row row-div dvsep" id="row_4">
												<div class="col-lg-6" id="row_2_col_1"></div>
												<div class="col-lg-6" id="row_2_col_2"></div>
											</div>

											<div class="row mb-2">
												<div class="col-12">
													<div class="form-group form-floating" id="fgcantidaddeclarada">
														<input placeholder="Cantidad declarada por el seller"
															ayuda="Lo que el seller indica (conteo físico / real)." type="number"
															name="cantidad_declarada" id="cantidad_declarada" class="form-control"
															value="" min="0" />
														<label for="cantidad_declarada" class="spReq">Cantidad solicitada</label>
													</div>
												</div>
											</div>

											<div class="row row-div dvsep" id="row_4">
												<div class="col-lg-6" id="row_2_col_1"></div>
												<div class="col-lg-6" id="row_2_col_2"></div>
											</div>

											<div class="row mb-2">
												<div class="col-12">
													<div class="form-group form-floating" id="fgdescripcionadicional">
														<input placeholder="Descripción adicional"
															ayuda="Explicaciones/notas (ej. lote, ubicación, incidente)."
															type="text" name="descripcion_adicional" id="descripcion_adicional"
															class="form-control" value="" maxlength="500" />
														<label for="descripcion_adicional" class="spReq">Motivo (catálogo)</label>
													</div>
												</div>
											</div>

											<div class="row row-div dvsep" id="row_4">
												<div class="col-lg-6" id="row_2_col_1"></div>
												<div class="col-lg-6" id="row_2_col_2"></div>
											</div>

											<div class="row mb-2">
												<div class="col-12">
													<div class="form-group form-floating" id="fgfechacomparacion">
														<input placeholder="Fecha de la comparación"
															ayuda="Momento en que se detectó la discrepancia." type="date"
															name="fecha_comparacion" id="fecha_comparacion" class="form-control"
															value="" maxlength="10" />
														<label for="fecha_comparacion" class="spReq">Fecha de envío </label>
													</div>
												</div>
											</div>

											<div class="row row-div dvsep" id="row_4">
												<div class="col-lg-6" id="row_2_col_1"></div>
												<div class="col-lg-6" id="row_2_col_2"></div>
											</div>


											<div class="row mb-2">
												<div class="col-12">
													<div class="form-group form-floating" id="fgadjuntos">
														<input type="file" name="adjuntos[]" id="adjuntos" class="form-control"
															multiple>
														<label for="adjuntos">Adjuntar archivos</label>
														<small class="text-muted">Podés subir varios archivos (PDF, JPG, PNG, XLS,
															XLSX, CSV).</small>
													</div>
												</div>
											</div>

										@elseif($id_asunto == 'DIFFSTOCK')
											<div class="row mb-2">
												<div class="col-12">
													<div class="form-group form-floating" id="fgsku">
														<input placeholder="Cuál es el asunto de tu contacto"
															ayuda="Contanos brevemente que pasó con tu envío" type="text" name="sku"
															id="sku" class="form-control" value="" maxlength="11" />
														<label for="sku" class="spReq">N° SKU</label>
													</div>
												</div>
											</div>

											<div class="row row-div dvsep" id="row_4">
												<div class="col-lg-6" id="row_2_col_1"></div>
												<div class="col-lg-6" id="row_2_col_2"></div>
											</div>

											<div class="row mb-2">
												<div class="col-12">
													<div class="form-group form-floating" id="fgcantidadsistema">
														<input {{ $esreadonly }} placeholder="Cantidad en sistema"
															ayuda="Lo que el sistema indica (stock registrado)." type="number"
															name="cantidad_sistema" id="cantidad_sistema" class="form-control"
															value="" min="0" />
														<label for="cantidad_sistema" class="spReq">Cantidad en sistema</label>
													</div>
												</div>
											</div>

											<input type="hidden" name="cantidad_sistema" id="cantidad_sistema_hidden" value="">

											<div class="row row-div dvsep" id="row_4">
												<div class="col-lg-6" id="row_2_col_1"></div>
												<div class="col-lg-6" id="row_2_col_2"></div>
											</div>

											<div class="row mb-2">
												<div class="col-12">
													<div class="form-group form-floating" id="fgcantidaddeclarada">
														<input placeholder="Cantidad declarada por el seller"
															ayuda="Lo que el seller indica (conteo físico / real)." type="number"
															name="cantidad_declarada" id="cantidad_declarada" class="form-control"
															value="" min="0" />
														<label for="cantidad_declarada" class="spReq">Cantidad declarada por el
															seller</label>
													</div>
												</div>
											</div>

											<div class="row row-div dvsep" id="row_4">
												<div class="col-lg-6" id="row_2_col_1"></div>
												<div class="col-lg-6" id="row_2_col_2"></div>
											</div>

											<div class="row mb-2">
												<div class="col-12">
													<div class="form-group form-floating" id="fgdescripcionadicional">
														<input placeholder="Descripción adicional"
															ayuda="Explicaciones/notas (ej. lote, ubicación, incidente)."
															type="text" name="descripcion_adicional" id="descripcion_adicional"
															class="form-control" value="" maxlength="500" />
														<label for="descripcion_adicional" class="spReq">Descripción
															adicional</label>
													</div>
												</div>
											</div>

											<div class="row row-div dvsep" id="row_4">
												<div class="col-lg-6" id="row_2_col_1"></div>
												<div class="col-lg-6" id="row_2_col_2"></div>
											</div>

											<div class="row mb-2">
												<div class="col-12">
													<div class="form-group form-floating" id="fgfechacomparacion">
														<input placeholder="Fecha de la comparación"
															ayuda="Momento en que se detectó la discrepancia." type="date"
															name="fecha_comparacion" id="fecha_comparacion" class="form-control"
															value="" maxlength="10" />
														<label for="fecha_comparacion" class="spReq">Fecha de la comparación</label>
													</div>
												</div>
											</div>

											<div class="row row-div dvsep" id="row_4">
												<div class="col-lg-6" id="row_2_col_1"></div>
												<div class="col-lg-6" id="row_2_col_2"></div>
											</div>

											<div class="row mb-2">
												<div class="col-12">
													<div class="form-group form-floating" id="fgcliente">
														<input {{ $esreadonly }} placeholder="N° de Cliente"
															ayuda="Número de cliente" type="text" name="nrocliente" id="nrocliente"
															class="form-control" value="{{ $nroCliente }}" maxlength="10" />
														<label for="nrocliente" class="spReq">N° de Cliente</label>
													</div>
												</div>
											</div>

											<div class="row mb-2">
												<div class="col-12">
													<div class="form-group form-floating" id="fgadjuntos">
														<input type="file" name="adjuntos[]" id="adjuntos" class="form-control"
															multiple>
														<label for="adjuntos">Adjuntar archivos</label>
														<small class="text-muted">Podés subir varios archivos (PDF, JPG, PNG, XLS,
															XLSX, CSV).</small>
													</div>
												</div>
											</div>

										@elseif($id_asunto == 'INCOCARGPED')
											<div class="row mb-2">
												<div class="col-12">
													<div class="form-group form-floating" id="fgdescripcionerror">
														<input placeholder="Descripción del error / inconveniente"
															ayuda="Explicaciones/notas (ej. lote, ubicación, incidente)."
															type="text" name="descripcion_error" id="descripcion_error"
															class="form-control" value="" maxlength="500" />
														<label for="descripcion_adicional" class="spReq">Descripción del error /
															inconveniente</label>
													</div>
												</div>
											</div>
											<div class="row mb-2">
												<div class="col-12">
													<div class="form-group form-floating" id="fgmodulocanal">
														<select name="modulo_canal" id="modulo_canal" class="form-select">
															<option value="">Seleccione</option>
															<option value="web">Web</option>
															<option value="app">App</option>
															<option value="api">API</option>
															<option value="integracion">Integración</option>
															<option value="csv">CSV / Batch</option>
														</select>
														<label for="modulo_canal" class="spReq">
															Módulo / Canal de carga
														</label>
													</div>
												</div>
											</div>

											<div class="row mb-2">
												<div class="col-12">
													<div class="form-group form-floating" id="fgfechayhora">
														<input placeholder="Fecha y hora del intento de carga" type="datetime-local"
															name="fecha_hora_consulta" id="fecha_hora_consulta" class="form-control"
															value="" maxlength="10" />
														<label for="fecha_hora_consulta" class="spReq">Fecha y hora del intento de
															carga</label>
													</div>
												</div>
											</div>

											<div class="row mb-2">
												<div class="col-12">
													<div class="form-group form-floating" id="fgnombrearchivo">
														<input placeholder="Nombre del archivo / referencia" type="text"
															name="nombre_archivo" id="nombre_archivo" class="form-control"
															maxlength="200" />
														<label for="nombre_archivo">Nombre del archivo / referencia</label>
													</div>
												</div>
											</div>

											<div class="row mb-2">
												<div class="col-12">
													<div class="form-group form-floating" id="fgmensajeerror">
														<input placeholder="Mensaje de error recibido" type="text"
															name="mensaje_error" id="mensaje_error" class="form-control"
															maxlength="500" />
														<label for="mensaje_error">Mensaje de error recibido</label>
													</div>
												</div>
											</div>
											
											<div class="row mb-2">
												<div class="col-12">
													<div class="form-group form-floating" id="fgcliente">
														<input {{ $esreadonly }} placeholder="N° de Cliente"
															ayuda="Número de cliente" type="text" name="nrocliente" id="nrocliente"
															class="form-control" value="{{ $nroCliente }}" maxlength="10" />
														<label for="nrocliente" class="spReq">N° de Cliente</label>
													</div>
												</div>
											</div>

											<div class="row mb-2">
												<div class="col-12">
													<div class="form-group form-floating" id="fgskus">
														<input placeholder="SKU(s) / ítems afectados" type="text"
															name="skus_afectados" id="skus_afectados" class="form-control"
															maxlength="300" />
														<label for="skus_afectados">SKU(s) / ítems afectados</label>
													</div>
												</div>
											</div>

											<div class="row mb-2">
												<div class="col-12">
													<div class="form-group form-floating" id="fgadjuntos">
														<input type="file" name="adjuntos[]" id="adjuntos" class="form-control"
															multiple>
														<label for="adjuntos">Adjuntar archivos</label>
														<small class="text-muted">Podés subir varios archivos (PDF, JPG, PNG, XLS,
															XLSX, CSV).</small>
													</div>
												</div>
											</div>
										@endif

										<div class="row row-div dvsep" id="row_4">
											<div class="col-lg-6" id="row_2_col_1"></div>
											<div class="col-lg-6" id="row_2_col_2"></div>
										</div>

										{{-- <div class="row mb-2">
											<div class="col-12">
												<div class="form-group form-floating" id="fgmensaje">
													<textarea class="form-control txtArea"
														placeholder="Contanos brevemente tu problema"
														ayuda="Contanos brevemente tu problema" onfocus="sinError('mensaje');"
														onkeyup="sinError('mensaje');" name="mensaje" id="mensaje" value=""
														maxlength="250"></textarea>
													<label for="descripcion_problema" class="spReq">Descripci&oacute;n del
														problema</label>
												</div>
											</div>
										</div> --}}

									@else
										<div class="row row-div dvsep" id="row_4">
											<div class="col-lg-6" id="row_2_col_1"></div>
											<div class="col-lg-6" id="row_2_col_2"></div>
										</div>
										<div class="row mb-2">
											<div class="col-12">
												<div class="form-group form-floating" id="fgmensaje">
													<input placeholder="Descripción del problema" type="hidden"
														ayuda="Contanos brevemente que pasó con tu envío"
														value="Tipo de problema" name="asunto" id="asunto" class="form-control"
														maxlength="10" />
													<select style="font-size: 14px;"
														ayuda="Tipo de problema: Ej. No puedo registrarme en MiCorreo"
														class="form-control" name="mensaje" id="mensaje" class="form-control">
														<option value="NO PUEDO REGISTRARME EN MICORREO">No puedo registrarme en
															MiCorreo</option>
														<option value="NO PUEDO INGRESAR A MICORREO">No puedo ingresar a
															MiCorreo</option>
													</select>
													<label for="descripcion_problema" class="spReq">Descripci&oacute;n del
														problema</label>
												</div>
											</div>
										</div>
									@endif
									<div class="row row-div dvsep clasecaptcha" id="row_4" style="display:none;">
										<div class="col-lg-6" id="row_2_col_1"></div>
										<div class="col-lg-6" id="row_2_col_2"></div>
									</div>

									<div class="row mb-2">
										<div class="col-12">
											<div class="form-group">
												<label ayuda="Tildá 'NO SOY ROBOT' para comprobar que sos humano..."
													class="col-sm-4 control-label float-start">¿sos humano?</label>
												<div class="col-sm-12 col-md-6">

													{!! ReCaptcha::htmlFormSnippet() !!}

												</div>
											</div>
										</div>
									</div>
									<div class="row mb-2 text-start">
										<div class="col-12">
											<div id="div-oficio-errors2" class="<?= isset($perror) ? '' : 'd-none' ?>">
												<?php if (isset($perror) && $perror == 1): ?>
												<small id="small-oficio-errors2" class="text-danger fw-semibold">
													<?= $msg ?>
												</small>
												<?php elseif (isset($perror) && $perror == 0): ?>
												<small id="small-oficio-success2" class="text-success fw-semibold">
													<?= $msg ?>
												</small>
												<?php endif; ?>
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


									@php
										$emarsys_info = App\Http\Controllers\ParametroController::getParametro('EMARSYS_INFO');
									@endphp

									<div class="row row-div dvsep" id="row_4">
										<div class="col-lg-6" id="row_2_col_1"></div>
										<div class="col-lg-6" id="row_2_col_2"></div>
									</div>
									<div class="row row-div dvsep" id="row_4">
										<div class="col-lg-6" id="row_2_col_1"></div>
										<div class="col-lg-6" id="row_2_col_2"></div>
									</div>
									<div class="row mt-3">
										<div class="form-group" id="fgmensaje">
											<div class="col-sm-12  d-flex justify-content-center">
												@if($esreadonly != "")
													<button class="btn btn-correo-secondary me-2"
														style="width: 124px;padding: 0;height: 44px;" id="btnAtrasReclamo"
														onclick="atrasreclamo();"> Atrás</button>
												@endif

												<button class="btn btn-correo-primary"
													style="width: 124px;padding: 0;height: 44px;"
													onclick="enviar('{{ $emarsys_info }}');">Enviar mensaje</button>
											</div>
										</div>
									</div>

									<div class="row row-div dvsep" id="row_4">
										<div class="col-lg-6" id="row_2_col_1"></div>
										<div class="col-lg-6" id="row_2_col_2"></div>
									</div>

									<input type="hidden" name="redir" id="redir" value="<?php echo $redir; ?>" />
									<input type="hidden" name="asuntoreadonly" id="asuntoreadonly"
										value="<?php echo $asuntoreadonly; ?>" />
								</form>
							</div>
						</div>

					</div>
				</div>
			</div>


		</div>
	</div>
	<?php echo $modals; ?>
	<script type="text/javascript"
		src="{{ url('/js/reclamos/reclamosformff.js') }}?r={{ config('version.fecha') }}"></script>
	<script>
		var reclamosform = "{{ url('/reclamosform') }}";
		var islogin = false;
		@if(!Auth::guest())
			islogin = true;
		@endif
			var esreadonly = "{{ $esreadonly }}";

		if (esreadonly == "") {
			$(".clasecaptcha").show();
			$("#txtcaptcha").val("");
		} else {
			$("#txtcaptcha").val(esreadonly);
		}
		if ($("#asuntoreadonly").val() == "S") {
			document.getElementById("asunto").readOnly = true;
		}
	</script>
	@if(isset($perror) && $perror === 0)
		<script>
			document.addEventListener('DOMContentLoaded', function () {
				document.getElementById('mensajeModalTitleGen').textContent = 'Mensaje';
				document.getElementById('mensajeModalBodyGen').innerHTML = `{!! $msg !!}`;

				var myModal = new bootstrap.Modal(document.getElementById('myModalGenerico'));
				myModal.show();

				document.getElementById('miBotonAceptar').addEventListener('click', function () {
					myModal.hide();
					if (typeof atrasreclamo === "function") {
						atrasreclamo();
					}
				});
			});
		</script>
	@endif
	@if (Auth::check())
		@include('mcr.footer2')
	@else
		@include('mcr.footer')
	@endif
@endsection