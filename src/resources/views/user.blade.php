{{--@extends('layouts.app_correo')--}}
{{--@section('content')--}}
@php
    $activador = 0;
    $userId = Auth::id();

    if ($userId) {
        $resultado = DB::table(DB::raw('[dbo].[WEB_DATOS_ADICIONALES]'))
            ->select('FullFilment')
            ->where('USU_ID', $userId)
            ->first();

        $activador = isset($resultado->FullFilment) ? (int) $resultado->FullFilment : 0;
    }
@endphp
@extends('mcr.menu_completo')

@section('contenido_pagina')

<style>
.card-body{
	border: none;	
}
.lblCommentPestania{
	font-family: 'Gilroy-Medium';
}
h6{
	font-size: 18px !important;
	font-family: 'Gilroy-Medium';
}
small {
  color: #191919;
}
.mcr-table .table-text {
	color: var(--color-correo-tertiary);
  }

.form-floating{
        color: #49454f;
    }
    input:disabled {
    background-color:white !important ;
    color: #a7a7a7;
    }
    input:disabled + label{
        color: #a7a7a7 !important;
 
    }
    .form-floating{
        color: #191919 !important;
    }
</style>
<script>

var prov_adic = "<?php echo $usuario->extradata->prov_adic ?>";
var suc_adic="<?php echo $usuario->extradata->sucursal; ?>"
var url= "{{ url('/') }}";
var token="<?php echo csrf_token() ?>";
</script>

<link rel="stylesheet" href="{{ asset('css/cliente/actualizacliente.css') }}" type="text/css" media="all" />
<link rel="stylesheet" href="{{ asset('mcr/css/estilos-inputs.css') }}">

<script src="{{ asset('js/cliente/actualizacliente.js') }}"></script>
<script>
var PICKUP_CP_MIN_CONTROL = "<?php echo $vparametros["PICKUP_CP_MIN_CONTROL"] ;?>";
var PICKUP_CP_MAX_CONTROL = "<?php echo $vparametros["PICKUP_CP_MAX_CONTROL"] ;?>";

var MAXIMO_PERMITIDO_ALTURA_ENVIO = "<?php echo $vparametros["MAXIMO_PERMITIDO_ALTURA_ENVIO"];?>";
var MAXIMO_PERMITIDO_ANCHO_ENVIO = "<?php echo $vparametros["MAXIMO_PERMITIDO_ANCHO_ENVIO"];?>";
var MAXIMO_PERMITIDO_LARGO_ENVIO = "<?php echo $vparametros["MAXIMO_PERMITIDO_LARGO_ENVIO"];?>";
var MAXIMO_PERMITIDO_LARGO_ANCHO_ALTO = "<?php echo $vparametros["MAXIMO_PERMITIDO_LARGO_ANCHO_ALTO"];?>";

alert
<?php
//dd($cupones);
?>

/*
function checkCp(){
	if ( ($("#user-destino-cp").val() != "") && ($("#user-destino-cp").val().length != 4 ) ){
		alert2("C&oacute;digo postal de destino no v&aacute;lido","$('#envio-destino-cp').val('');");
		return;
	}
}
*/




$("#localidad").html('<option value="" id="optionlocdefault" selected="selected">Cargando...</option>');
jQuery.ajax({
	type: "post",
	url: url+'/localidades/'+'<?php echo $datos_adicionales['provincia'] ?>',
	data:'_token = ' + token,
	success: function( msg ) {
		for(var i = 0; i< msg.length; i++ ){

			var opcion_loc = '<option value= '+msg[i].codigo;
				if (msg[i].nombre == '<?php
				 echo $datos_adicionales['localidad'] ?>' ) {
					opcion_loc = opcion_loc + ' selected = "selected" ';
				}
				opcion_loc = opcion_loc +'>'+msg[i].nombre+'</option>';

			$("#localidad").append(opcion_loc);


		}
	}
});




function validaAltura(id)
{
	$('#' + id).val($('#' + id).val().toUpperCase());

	var complete_value = $('#' + id).val().toUpperCase();
	var first_letter = complete_value.charAt(0);
	var last_letter = complete_value.substr(-1);
	var last_letter_position = complete_value.length;
	var value_without_last_character = complete_value.substring(0, complete_value.length - 1);

	// console.log(complete_value);
	// console.log(first_letter);
	// console.log(last_letter);
	// console.log(last_letter_position);
	// console.log(isNaN(last_letter));
	// console.log(complete_value == 'SN');

	if(last_letter_position == 1 && isNaN(last_letter) && last_letter != 'S'){
		complete_value = value_without_last_character;
		$('#' + id).val(complete_value);
	}

	if(last_letter_position == 2 && first_letter == 'S' && last_letter != 'N'){
		complete_value = value_without_last_character;
		$('#' + id).val(complete_value);
	}

	if(last_letter_position > 2 && ( isNaN(last_letter) || value_without_last_character == 'SN')){
		complete_value = value_without_last_character;
		$('#' + id).val(complete_value);
	}
}

function completaSNAltura(id)
{
	if($('#' + id).val() == ""){
		$('#' + id).val('SN');
	}
}

	$(document).ready(function() {
		if ($('#cupones').hasClass('active')){
			$('#fCla').addClass('container');
			//$('#fCla').addClass(' w-100');
			$('#fCla').addClass('fixed-bottom');
		}

		$('ul > li > button').on('click', function() {
			if ($(this).attr('id') == 'cupones') {
				$('#fCla').addClass('container w-100');
				$('#fCla').addClass('fixed-bottom');
			} else {
				$('#fCla').removeClass('fixed-bottom');
		//		$('#fCla').removeClass('container');

			}
		});

		if (!$('#cupones').length) {
	//		$('#fCla').addClass('container');
			$('#fCla').addClass('fixed-bottom');
		}
	});

</script>
	<div class="minHContainer bg-correo-very-light-grey" >
		<div class="row d-flex justify-content-center px-5 g-0" >
			<br>
			<div>                     
				<div class="panel panel-default">
					<div><h3 class="mt-3" >Mi Perfil</h3></div>
					<div class="panel-body">
						<!-- Nav tabs -->
						<div id="exTab1" >						
							<ul class="nav nav-tabs my-3" id="list_tabs" role="tablist">	

								<li class="nav-item col-xs-3" id="li_password" role="presentation">
								@if ($es_cupon == '')
									<button class="nav-link active" data-bs-toggle="tab" href="#panel8" id="destino" role="tab">Información de la cuenta</button>
								@else
									<button class="nav-link " data-bs-toggle="tab" href="#panel8" id="destino" role="tab">Información de la cuenta</button>
								@endif
								</li>
								@if ($usuario->extradata->esPadre)
								<li class="nav-item col-xs-3" id="li_domicilios" role="presentation">
									@if ($es_cupon == 'm')
									<button class="nav-link active" data-bs-toggle="tab" href="#panel9" id="pickup" role="tab">Configuraciones</button>
									@else
									<button class="nav-link" data-bs-toggle="tab" href="#panel9" id="pickup" role="tab">Configuraciones</button>
									@endif
								</li>
								@endif
								<!-- <li class="nav-item col-xs-3" id="li_sucursal" role="presentation">
									<button class="nav-link" data-bs-toggle="tab" href="#panel6" id="pickup" role="tab">Sucursal Cabecera</button>
								</li> -->
								
								<li class="nav-item col-xs-3" id="li_datos_user" role="presentation">
								@if ($es_cupon == 'c')
									<button class="nav-link active" data-bs-toggle="tab" href="#panel7" id="cupones" role="tab">Mis promociones</button>
								@else
									<button class="nav-link" data-bs-toggle="tab" href="#panel7" id="cupones" role="tab">Mis promociones</button>
								@endif
								</li>
							</ul>	
						</div>
						@if ($errors->any())
							<div class="alert alert-danger">
								<ul>
									@foreach ($errors->all() as $error)
										<li>{{ $error }}</li>
									@endforeach
								</ul>
							</div>
						@endif
						
						<!-- Tab panels -->
						<div class="tab-content clearfix mb-5">
							<!-- MIS PROMOCIONES -->
							@if ($usuario->extradata->esPadre == true or $rol == 7)
								@if ($es_cupon == 'c')
									<div id="panel7" class="card card-body tab-pane fade show active" role="tabpane5">
								@else
									<div id="panel7" class="card card-body tab-pane fade show " role="tabpane5">
								@endif

								<div class="col-md-12">
									<label for="name" class="col-sm-12 control-label lblCommentPestania">
										Ingresá tu cupón de descuento para acceder a nuestras promociones	
									</label>
									<!--<h6 style="color: var(--color-correo-tertiary);" class="d-flex justify-content-center">Ingresá tu cupón de descuento </h6> -->
									<div class="col-sm-4 offset-sm-4 mb-3 v-alineacion" >
										<div class="form-group form-floating" >
											<input  title="Cupón" type="text" name="cupon" id="cupon" placeholder="Cupón de descuento" class="form-control" maxlength="100">
											<label for="cupon" id="pickup-mail-label">
												Cup&oacute;n de descuento
											</label>
										</div>
									</div>
									<div class="col-sm-4 offset-sm-4 text-danger fw-semibold" id="msgErrorCuponModal" >
										{{$error_sap}}
									</div>
									<div class="row">
										<div class="col text-center">
										  <button class="btn btn-correo-primary" id="btnSaveCupon" style="margin-bottom: 20px;" name="btnSaveCupon" onclick="btnSaveCupon();" >
										  	Ingresar
										  </button>
										</div>
									</div>

									{{-- @include('terminos') --}}
								</div>
								<div class="col-12 text-start" style="max-height: 375px; overflow: auto;" id="dv_cupones">
									@if (count($cupones) >0)	
										<table class="table table-hover mcr-table table-responsive">
											<thead class="text-center align-middle">
												<th class="table-header text-center">Cupón</th>
												<th class="table-header text-center">Fecha Hasta</th>
												<th class="table-header text-center">Descuento (%)</th>
												<th class="table-header text-center">Descripción</th>
											</thead>
											<tbody>
												@foreach ($cupones as $cupon)
													<tr>
														<td class="table-text text-center" >
															<div>
																{{$cupon['Cupon']}} 
															</div>
														</td>
														<td class="table-text text-center">
															<div>
																{!! date('d/m/Y', strtotime($cupon['Fecha_H'])) !!}
															</div>
														</td>
														<td class="table-text text-center">
															<div>
																{{str_replace('-','',$cupon['Monto'])}}
															</div>
														</td>
														<td class="table-text text-center">
															<div>
																{{$cupon['Descripcion']}}
															</div>
														</td>
													</tr>
												@endforeach
											</tbody>
										</table>
									@endif	
								</div>
								
							</div>
							@endif
							@if($usuario->extradata->esPadre)
							<!-- tab panel nuevo para configuraciones (domicilios y medidas frecuentes)-->
							@if ($es_cupon == 'm')
							<div id="panel9" class="tab-pane fade show active" role="tabpane9">
							@else
							<div id="panel9" class="tab-pane fade show" role="tabpane9">
							
							@endif
								<div class="col-md-12"> 	
									<ul class="nav nav-tabs nav-tabs-secondary mb-3" id="list_tabs" role="tablist">	
										<li class="nav-item col-xs-3" id="li_domicilios" role="presentation">
											@if ($es_cupon != 'm')
											<button class="nav-link nav-link-secondary active" data-bs-toggle="tab" href="#panel5" id="pickup" role="tab">Domicilios</button>
											@else
											<button class="nav-link nav-link-secondary" data-bs-toggle="tab" href="#panel5" id="pickup" role="tab">Domicilios</button>
											@endif
										</li>	
										<li class="nav-item col-xs-3" id="li_password" role="presentation">
											@if ($es_cupon == 'm')
											<button class="nav-link nav-link-secondary active" data-bs-toggle="tab" href="#panel10" id="destino" role="tab">Medidas frecuentes</button>
											@else
											<button class="nav-link nav-link-secondary" data-bs-toggle="tab" href="#panel10" id="destino" role="tab">Medidas frecuentes</button>
											@endif
						
										</li>
									</ul>
								</div>
								<div class="tab-content clearfix card card-body">
								@if ($es_cupon == 'm')
									<div id="panel5" class="tab-pane fade show " role="panel5">
									@else
									<div id="panel5" class="tab-pane fade show active" role="panel5">
									@endif
										<div class="col-md-12"> 				 								
											<div class="row">
											<!-- Domicilio Remitente -->
											<h6>Domicilio Remitente</h6>
												<div class="col-sm-8 offset-sm-2 mb-2">
													<div class="form-group form-floating">
														<input type="text" class="form-control" id="remitente-razon"  name="remitente_razon" maxlength="40" placeholder="{{$datos_adicionales['apellido_nombre']}}" required>
														<label for="remitente" >Razón Social / Nombre y Apellido</label>
													</div>
												</div>
												<div class="col-sm-8 offset-sm-2 mb-2">
													<div class="form-group form-floating ">
														<select title="Provincia"class="form-select" name="remitente_provincia" id="remitente-provincia" placeholder="Provincia" required>
															<option value="" selected="selected">Seleccione</option>
															@foreach ($provincias as $provincia)
															<option value="{{ $provincia['codigo'] }}"  >{{ $provincia['nombre'] }}</option>
															@endforeach
														</select>
														<label for="remitente_provincia" class="col-sm-4 control-label v-alineacion">Provincia</label>
													</div>
												</div>
												<div class="col-sm-8 offset-sm-2 mb-2">
													<div class="form-group form-floating">
														<input title="Indicá la localidad" type="text" name="remitente_localidad" id="remitente-localidad" placeholder="Localidad" class="form-control" maxlength="35" required />
														<label for="remitente-localidad" >Localidad</label>   
													</div>
												</div>
																						
												<div class="col-sm-8 offset-sm-2 mb-2">
													<div class="form-group form-floating ">
														<input title="Nombre de la calle" type="text" name="remitente_calle" id="remitente-calle" placeholder="Domicilio" class="form-control" maxlength="150">
														<label for="remitente_calle"  id="remitente-calle-label">Domicilio</label>
													</div>
												</div>
												<div class="col-sm-8 offset-sm-2 mb-2">
													<div class="form-group form-floating ">
														<textarea title="Observaciones que consideres necesarias" name="remitente_observaciones" placeholder="Observaciones del Domicilio" id="remitente-observaciones" class="form-control" maxlength="25" ></textarea> <!-- kb-160 - change maxlength 30 a 25 -->
														<label for="remitente-observaciones"  id="remitente-observaciones-label">Observaciones del domicilio</label>
													</div>
												</div>
												<div class="col-sm-8 offset-sm-2 mb-2">
													<div class="form-group form-floating">
														<input title="Código postal del domicilio consignado arriba. Solo los 4 números, por ejemplo: 1842 " placeholder="CP" type="text" onblur="checkCpRemitente();" name="remitente_cp" id="remitente-cp" maxlength="4" class="form-control" pattern="[a-z0-9]{1,8}$" onchange="checkCpRemitente();" /> 
														<label for="remitente-cp" id="remitente-cp-label">CP</label>
													</div>
													<span class="d-none text-danger fw-semibold" id="mensajeErrorCPRemitente"></span>
												</div>

												<div class="col-sm-8 offset-sm-2 mb-2">
														<div class=" form-group form-floating " > 
															<input  title="Número de teléfono celular" type="text" name="remitente_celular" id="remitente-celular" class="form-control" maxlength="10" placeholder="Celular" pattern="[0-9]{1,10}$">
															<label for="remitente-celular" >Celular</label>														
														</div>
												</div>
												<div class="col-sm-8 offset-sm-2 mb-2">
													<div class="form-group form-floating" >
														<input title="Correo electrónico" type="text" name="remitente_mail" id="remitente-mail" class="form-control" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,3}$"   placeholder="Correo electrónico" maxlength="100"  type="email" data-fv-emailaddress-message="La dirección de correo no es correcta" >
														<label for="remitente-mail">Correo electrónico</label>
													</div>
												</div>	
												<span class="col-sm-8 offset-sm-2 d-none text-danger fw-semibold mb-2" id="mensajeErrorDomicilioRemitente"></span>
												<span class="col-sm-8 offset-sm-2 d-none text-success mb-2" id="mensajeSuccessDomicilioRemitente"></span>
											<div class="form-group">
												<div class="d-flex justify-content-center">
													<button class="btn btn-correo-secondary mx-1" id="btnBajaDatosDomicilio" name="btnBajaDatosDomicilio" class="btnBajaDatosDomicilio" onclick="domicilioBaja();" >Cancelar Domicilio</button>
													<button class="btn btn-correo-primary mx-1" id="btnActDatosDomicilio" name="btnActDatosDomicilio" class="btnActDatosDomicilio" onclick="domicilioDatos();" >Guardar</button>
												</div>
											</div>												
										
											<br/>
											
											<!-- Domicilio Pickup -->
											<h6>Domicilio Pickup</h6>
											<p>Tené en cuenta que si cambias de dirección dejaremos de pasar a buscar los envíos hasta que se regularice tu nuevo domicilio.</p>
												<div class="form-group mb-3" id="rowInfoPickUp" >
													<label for="pan2_domicilio" class="col-sm-4 control-label" >Informaci&oacute;n:</label>
													<div class="col-sm-6 v-alineacion">
														<div class="form-group">											
																<div class="mensaje-pickup" style="color:green;"></div>						
														</div>
														<div class="form-group" style="display:none;" >											
																<input type="checkbox" name="pickup-activo" class="pickup-activo" id="pickup-activo" > Activo										  
														</div>
													</div>
												</div>
												
												
												
												<div class="col-sm-8 offset-sm-2 mb-2">
													<div class="form-group form-floating ">
														@if( $diasPickUP )
														<select id="pickup-dias" class="form-select" name="dias-pickup" placeholder="Rango dias pickup" >
															<option value="" selected="selected">Seleccione</option>
															@foreach ( $diasPickUP as $dias ) 
															<option value="{{ $dias->descripcion }}"  >{{  $dias->codigo  }}</option>
															@endforeach
														</select>
														@else
														<p>No tiene días</p>
														@endif
														<label for="pickup-dias"  >Dias</label>
													</div>
												</div>

												<div class="col-sm-8 offset-sm-2 mb-2">
													<div class="form-group form-floating ">
														<select class="form-select" id="pickup-horario" name="horario-pickup" placeholder=" Rango horario pickup">
															<option value="" selected="selected">Seleccione</option>
															@foreach ( $franjaHorariaPickUP as $franja )
															<option value="{{ $franja->codigo }}"  >{{ $franja->descripcion }}</option>
															@endforeach
														</select>
														<label for="pickup-horario" >Horarios</label>
													</div>
												</div>	
									
												<div class="col-sm-8 offset-sm-2 mb-2">
													<div class="form-group form-floating ">
														<input title="El nombre de la Persona o Empresa" maxlength="40" type="text" name="pickup_razon" placeholder="Razón Social / Nombre y Apellido"  id="pickup-razon"  class="form-control"  required >
														<label for="pickup-razon" id="pickup-razon-label" >Razón Social / Nombre y Apellido</label>
													</div>
												</div>
									
												<div class="col-sm-8 offset-sm-2 mb-2">
													<div class="form-group form-floating ">
														<select title="Provincia" class="form-select" name="pickup_provincia" id="pickup-provincia" placeholder="Provincia" class="form-control" required>												 
															<?php echo $vparametros["PICKUP_PROVINCIAS_OPTIONS"]; /* kb-137 */ ?>
															<!--option value="B">BUENOS AIRES</option>
															<option value="C">CAPITAL FEDERAL</option-->
															<!-- @foreach ($provincias as $provincia)
															<option value="{{ $provincia['codigo'] }}"  >{{ $provincia['nombre'] }}</option>
															@endforeach -->	
														</select>
														<label for="pickup-provincia">Provincia</label>
													</div>
												</div>
										
												<div class="col-sm-8 offset-sm-2 mb-2">
													<div class="form-group form-floating ">
														<input  title="Indicá la localidad" type="text" name="pickup_localidad" id="pickup-localidad" placeholder="Localidad" class="form-control" maxlength="35" required />
														<label for="pickup-localidad">Localidad</label>   
													</div>
												</div>
																						
												<div class="col-sm-8 offset-sm-2 mb-2">
													<div class="form-group form-floating ">
														<input title="Nombre de la calle" type="text" name="pickup_calle" id="pickup-calle" placeholder="Domicilio" class="form-control" maxlength="150">
														<label for="pickup-calle" id="pickup-calle-label">Domicilio</label>
													</div>
												</div>
												<div class="col-sm-8 offset-sm-2 mb-2">
													<div class="form-group form-floating ">
														<textarea title="Observaciones que consideres necesarias" name="pickup_observaciones" id="pickup-observaciones" placeholder="Observaciones del Domicilio" class="form-control" maxlength="25" ></textarea> <!-- kb-160 - change maxlength 30 a 25 -->
														<label for="pickup-observaciones" id="pickup-observaciones-label">Observaciones del domicilio</label>
													</div>
												</div>
												<div class="col-sm-8 offset-sm-2 mb-2">
													<div class="form-group form-floating">
														<input title="Código postal del domicilio consignado arriba. Solo los 4 números, por ejemplo: 1842 " placeholder="CP" type="text" onblur="checkCpPickUp();" name="pickup_cp" id="pickup-cp" maxlength="4" class="form-control" pattern="[a-z0-9]{1,8}$" onchange="checkCpPickUp();" /> 
														<label for="pickup-cp" id="pickup-cp-label">CP</label>
													</div>
													<span class="d-none text-danger fw-semibold" id="mensajeErrorCPPickup"></span>
												</div>
												<div class="col-sm-8 offset-sm-2 mb-2">
													<div class="form-group form-floating ">
														<input  title="Número de teléfono celular" type="text" name="pickup_celular" id="pickup-celular" class="form-control" placeholder="Celular" maxlength="10" pattern="[0-9]{1,10}$">
														<label for="pickup-celular" >Celular</label>														
													</div>
												</div>
												<div class="col-sm-8 offset-sm-2 mb-2">
													<div class="form-group form-floating">
														<input title="Correo electrónico" type="text" name="pickup_mail" id="pickup-mail" class="form-control" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,3}$"   placeholder="Correo electrónico" maxlength="100"  type="email" data-fv-emailaddress-message="La dirección de correo no es correcta" >
														<label for="pickup-mail" id="pickup-mail-label">Correo electrónico</label>
													</div>
													<!-- <span class="d-none text-danger fw-semibold" id="mensajeErrorCamposDomicilioPickup"></span> -->
													<span class="d-none text-danger fw-semibold" id="mensajeErrorDomicilioPickup"></span>
													<span class="d-none text-success" id="mensajeSuccessDomicilioPickup"></span>
												</div>																	

											<div class="form-group">
												<div class="boton-modificacion d-flex justify-content-center">
													<button class="btn btn-correo-secondary mx-1" id="btnBajaDatosPickup" name="btnBajaDatosPickupo" class="btnBajaDatosPickup" onclick="pickUpDesactivar();" >Cancelar Pickup</button>
													<button class="btn btn-correo-primary mx-1" id="btnActDatosPickup" name="btnActDatos" onclick="pickUpDatos();" >Guardar</button> 
													<input type="hidden" id="tienePickUp" value="" />
												</div>
											</div>		
								@if ($activador == 1)										
								<!-- Domicilio Colecta -->
									<div id="domicilioColectaDiv">
									<h6>Domicilio Colecta</h6>
										<div class="form-group mb-3" id="rowInfoColecta" >
											<div class="col-sm-6 v-alineacion">
												<div class="form-group">											
														<div class="mensaje-colecta" style="color:green;"></div>						
												</div>
												<div class="form-group" style="display:none;" >											
														<input type="checkbox" name="colecta-activo" class="colecta-activo" id="colecta-activo" > Activo										  
												</div>
											</div>
										</div>
										
										<div class="col-sm-8 offset-sm-2 mb-2">
											<div class="form-group form-floating ">
												<select id="colecta-dias" class="form-select" name="dias-colecta" placeholder="Rango días colecta">
													<option value="" disabled>Seleccione</option>
													<option value="8">LUNES A VIERNES</option>
												</select>
												<label for="colecta-dias">Días</label>
											</div>
										</div>

										<div class="col-sm-8 offset-sm-2 mb-2">
											<div class="form-group form-floating ">
												<select class="form-select" id="colecta-horario" name="horario-colecta" placeholder=" Rango horario colecta">
													<option value="" selected="selected">Seleccione</option>
													@foreach ( $franjaHorariaPickUP as $franja )
													<option value="{{ $franja->codigo }}"  >{{ $franja->descripcion }}</option>
													@endforeach
												</select>
												<label for="colecta-horario" >Horarios</label>
											</div>
										</div>	
							
										<div class="col-sm-8 offset-sm-2 mb-2">
											<div class="form-group form-floating ">
												<input title="El nombre de la Persona o Empresa" maxlength="40" type="text" name="colecta_razon" placeholder="Razón Social / Nombre y Apellido"  id="colecta-razon"  class="form-control"  required >
												<label for="colecta-razon" id="colecta-razon-label" >Razón Social / Nombre y Apellido</label>
											</div>
										</div>
							
										<div class="col-sm-8 offset-sm-2 mb-2">
											<div class="form-group form-floating ">
												<select title="Provincia" class="form-select" name="colecta_provincia" id="colecta-provincia" placeholder="Provincia" class="form-control" required>												 
													<?php echo $vparametros["PICKUP_PROVINCIAS_OPTIONS"]; /* kb-137 */ ?>
													<!-- @foreach ($provincias as $provincia)
													<option value="{{ $provincia['codigo'] }}"  >{{ $provincia['nombre'] }}</option>
													@endforeach -->	
												</select>
												<label for="colecta-provincia">Provincia</label>
											</div>
										</div>
								
										<div class="col-sm-8 offset-sm-2 mb-2">
											<div class="form-group form-floating ">
												<input  title="Indicá la localidad" type="text" name="colecta_localidad" id="colecta-localidad" placeholder="Localidad" class="form-control" maxlength="35" required />
												<label for="colecta-localidad">Localidad</label>   
											</div>
										</div>
																				
										<div class="col-sm-8 offset-sm-2 mb-2">
											<div class="form-group form-floating ">
												<input title="Nombre de la calle" type="text" name="colecta_calle" id="colecta-calle" placeholder="Domicilio" class="form-control" maxlength="150">
												<label for="colecta-calle" id="colecta-calle-label">Domicilio</label>
											</div>
										</div>
										<div class="col-sm-8 offset-sm-2 mb-2">
											<div class="form-group form-floating ">
												<textarea title="Observaciones que consideres necesarias" name="colecta_observaciones" id="colecta-observaciones" placeholder="Observaciones del Domicilio" class="form-control" maxlength="25" ></textarea>
												<label for="colecta-observaciones" id="colecta-observaciones-label">Observaciones del domicilio</label>
											</div>
										</div>
										<div class="col-sm-8 offset-sm-2 mb-2">
											<div class="form-group form-floating">
												<input title="Código postal del domicilio consignado arriba. Solo los 4 números, por ejemplo: 1842 " placeholder="CP" type="text" onblur="checkCpColecta();" name="colecta_cp" id="colecta-cp" maxlength="4" class="form-control" pattern="[a-z0-9]{1,8}$" onchange="checkCpColecta();" /> 
												<label for="colecta-cp" id="colecta-cp-label">CP</label>
											</div>
											<span class="d-none text-danger fw-semibold" id="mensajeErrorCPColecta"></span>
										</div>
										<div class="col-sm-8 offset-sm-2 mb-2">
											<div class="form-group form-floating ">
												<input  title="Número de teléfono celular" type="text" name="colecta_celular" id="colecta-celular" class="form-control" placeholder="Celular" maxlength="10" pattern="[0-9]{1,10}$">
												<label for="colecta-celular" >Celular</label>														
											</div>
										</div>
										<div class="col-sm-8 offset-sm-2 mb-2">
											<div class="form-group form-floating">
												<input title="Correo electrónico" name="colecta_mail" id="colecta-mail" class="form-control" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,3}$"   placeholder="Correo electrónico" maxlength="100"  type="email" data-fv-emailaddress-message="La dirección de correo no es correcta" >
												<label for="colecta-mail" id="colecta-mail-label">Correo electrónico</label>
											</div>
											<!-- <span class="d-none text-danger fw-semibold" id="mensajeErrorCamposDomicilioColecta"></span> -->
											<span class="d-none text-danger fw-semibold" id="mensajeErrorDomicilioColecta"></span>
											<span class="d-none text-success" id="mensajeSuccessDomicilioColecta"></span>
										</div>																	

									<div class="form-group">
										<div class="boton-modificacion d-flex justify-content-center">
											<button class="btn btn-correo-secondary mx-1" id="btnBajaDatosColecta" name="btnBajaDatosColecta" class="btnBajaDatosColecta" onclick="colectaDesactivar();" >Cancelar Colecta</button>
											<button class="btn btn-correo-primary mx-1" id="btnActDatosColecta" name="btnActDatosColecta" onclick="colectaDatos();" >Guardar</button> 
											<input type="hidden" id="tieneColecta" value="" />
										</div>
									</div>	
									</div>			
								@endif
								<!-- fin colecta -->
										</div>
										</div>
									</div>
									@if ($es_cupon == 'm')
									<div id="panel10" class="tab-pane fade show active" role="tabpane10">
									@else
									<div id="panel10" class="tab-pane fade show" role="tabpane10">
									@endif
										<div class="col-md-12"> 
											<h6>Medidas frecuentes</h6>
											<form id="formMedidasFrecuentes" role="form" method="POST" onsubmit="return false;">
											<div class="col-12 text-start">
												<div class="col-12">
													<div class="row mb-3">
															<div class="col-lg-3 mb-2 pe-0">
																<div class="form-group form-floating">
																	<input type="hidden" id="uid" value="{{ $usuario->id }}">
																	<input type="hidden" id="mid">
																	<input type="hidden" id="esPred">
																	<input type="text" id="aliasMedidas" name="aliasMedidas" placeholder="Normbre o alias de las medidas" class="form-control">
																	<label for="aliasMedidas" class="fs-correo-ne">Alias de las medidas</label>
																</div>
															</div>
															<div class="col-lg-2 mb-2 pe-0">
																<div class="form-group form-floating ">
																	<input type="text" id="largo" name="largo" class="form-control" placeholder="Largo">
																	<label for="largo" class="fs-correo-ne">Largo (cm)</label>
																</div>
															</div>
	
															<div class="col-lg-2 mb-2 pe-0">
																<div class="form-group form-floating">
																	<input type="text" id="ancho" name="ancho" class="form-control" placeholder="Ancho">
																	<label for="ancho" class="fs-correo-ne">Ancho (cm)</label>
																</div>
															</div>
	
															<div class="col-lg-2 mb-2 pe-0">
																<div class="form-group form-floating">
																	<input type="text" id="alto" name="alto" class="form-control" placeholder="Alto">
																	<label for="alto" class="fs-correo-ne">Alto (cm)</label>
																</div>
															</div>
															{{--  <div class="col-lg-2 mb-2">
																<div class="form-check ">
																	<input class="form-check-input" type="checkbox" id="recordar">
																	<label class="form-check-label" for="recordar"><small class="fw-semibold">Medida predeterminada</small></label>
																</div>
															</div> --}}
															<div class="col-lg-3 mb-2 ">
																<button id="btnGuardarMedidas" class='btn btn-correo-tertiary' onclick="GuardarMedidas()">Guardar</button>
																<button id="btnModificarMedidas" class='btn btn-correo-tertiary d-none mb-2' onclick="MostrarModalConfirmacion('M')">Modificar</button>
																<button id="btnCancelarModificar" class='btn btn-correo-secondary d-none mb-2' onclick="CancelarModificar()">Cancelar</button>
															</div>
														</div>
													</div>
												</div>
											</form>
											<div class="col-12 text-start">
												<span class="d-none text-danger fw-semibold my-2 col-sm-8 offset-sm-2" id="mensajeError"></span>
											</div>

											<!-- Modal confirmar eliminacion -->
											<div class="modal fade rounded p-3" id="showModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
												<div class="modal-dialog modal-dialog-centered">
													<div class="modal-content" style="border-radius: 25px;">
														<div class="modal-header border-0">
															<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
														</div>
														<div class="modal-body">
															<div class="row mb-3">
																<div class="col-12 d-flex justify-content-center">
																	<h5 id="header-content" class="fw-bold"></h5>
																</div>
																<div class="row">
																	<div class="col-12 d-flex justify-content-center">
																		<p id="mensaje-content" class="text-center"></p>
																	</div>
																</div>
															</div>
														</div>
														<div class="modal-footer justify-content-center border-0">
															<div class="row mb-3">
																<div class="col-12">
																	<div class="form-group">
																		<button type="button" class="btn btn-correo-secondary" data-bs-dismiss="modal">Atrás</button>
																		<button type="button" id='btnConfirmarModificar' class="btn btn-correo-primary" onclick="ModalConfirmacion('M')" data-bs-dismiss="modal" >Confirmar</button>
																		<button type="button" id='btnConfirmarEliminar' class="btn btn-correo-primary" onclick="ModalConfirmacion('D')" data-bs-dismiss="modal" >Confirmar</button>
																	</div>
																</div>
															</div>
														</div>
													</div>
												</div>
											</div>
											<!-- fin modal eliminacion -->
											<div class="col-12 text-start" style="max-height: 385px; overflow: auto;">
												@if(count($medidasFrecuentes)>0)
											<table class="table table-hover mcr-table table-responsive">
												<thead class="text-center align-middle">
													<th class="table-header" scope="col"></th>
													<th class="table-header" scope="col">Predeterminado</th>
													<th class="table-header" scope="col">Alias</th>
													<th class="table-header" scope="col">Medidas<br><small>(Largo x Ancho x Alto)</small></th>
												</thead>
												<tbody>
													@foreach ($medidasFrecuentes as $medidaFrecuente)
													<tr>
														<td class="id-envio">
															<div class="row">
																<div class="btn-group dropend">
																	<!-- inputs ocultos para cargar el form -->
																	<input type="hidden" id="alias{{$medidaFrecuente->ID}}" value="{{$medidaFrecuente->ALIAS}}">
																	<input type="hidden" id="alto{{$medidaFrecuente->ID}}" value="{{$medidaFrecuente->AL}}">
																	<input type="hidden" id="largo{{$medidaFrecuente->ID}}" value="{{$medidaFrecuente->LA}}">
																	<input type="hidden" id="ancho{{$medidaFrecuente->ID}}" value="{{$medidaFrecuente->AN}}">
																	<input type="hidden" id="predeterminado{{$medidaFrecuente->ID}}" value="{{$medidaFrecuente->PRE}}">
																	<button class="btn btn-outline rounded" type="button" data-bs-toggle="dropdown" aria-expanded="false">
																		<i class="bi bi-three-dots-vertical"></i>
																	</button>
																	<ul class="dropdown-menu">
																		<li><button class="dropdown-item botonmodificar" type="button" onclick="ModificarFormulario('{{$medidaFrecuente->ID}}')">Modificar</button></li>
																		<li><button class="dropdown-item" type="button" onclick="MostrarModalConfirmacion('D', '{{$medidaFrecuente->ID}}')">Eliminar</button></li>
																	</ul>
																</div>
															</div>
														</td>
														<td class="table-text text-center">
															<div class="form-check d-flex justify-content-center align-items-center my-1">
																<input class="form-check-input" type="radio" name="exampleRadios" id="exampleRadios1" value="option1" onchange="MedidaPredeterminada({{ json_encode($medidaFrecuente) }})"
																@if($medidaFrecuente->PRE == 'y')
																	checked
																@endif	
																>
															</div>
														</td>
														<td class="table-text text-center">
															<div>
																{{$medidaFrecuente->ALIAS}}
															</div>
														</td>
														<td class="table-text text-center">
															<div>
																{{$medidaFrecuente->LA}}x{{$medidaFrecuente->AN}}x{{$medidaFrecuente->AL}}cm
															</div>
														</td>
													</tr>
													@endforeach	
												</tbody>
											</table>
											@endif
											</div>
										</div>
									</div>
								</div>
							</div>	
									@endif

							<div id="panel6" class="tab-pane fade show " role="tabpane5">
								<div class="col-md-12">
									<h2>Sucursal Cabecera para envíos de otras plataformas</h2>
									<label for="name" class="col-sm-12 control-label lblCommentPestania">
									Indicanos la sucursal de cabecera en la que vas a ir a depositar habitualmente tus envíos provenientes de plataformas de ecommerce (quedará pre establecido para los próximos envíos) o bien podes hacerlo en cada una de las cargas individuales de paquetes que realices. El cambio de sucursal puede llegar a generar modificaciones en el precio cotizado.
									</label>
									<div class="form-group" >
										<label for="pickup" class="col-sm-4 control-label v-alineacion" id="pickup-mail-label">Provincia</span></label>
										<div class="col-sm-6 v-alineacion">
											<select title="Provincia" class="form-select" name="prov_adic" id="prov_adic" onchange="cambiarProvinciaModal();">
												 @foreach ($provincias as $provincia)
													<option value="{{ $provincia['codigo'] }}"  >{{ $provincia['nombre'] }}</option>
												 @endforeach
											</select>
										</div>
									</div>
									<div class="form-group">
										<label for="origen" class="col-sm-4 control-label v-alineacion">Sucursal<span id="label-modal-locker-pudo" style="display:none;">/Locker</span></label>
										<div class="col-sm-6 v-alineacion" id="suc_adicional" >
												<select id="suc_adic" class="form-control" >
													<option value="" >Seleccionar...</option>
												</select>
												<span class="datosSucursal"></span>
										</div>
									</div>
									<div class="modal-footer" id="msgErrorModlal" ></div>
									<div class="modal-footer" id="msgErrorModlal" ></div>
									<div class="form-group">
										<div class="col-sm-offset-6 col-sm-6 boton-modificacion">
											<button class="btn btn-success" id="btnDatosAdic" style="margin-right: 20px;" name="btnDatosAdic" onclick="btnDatosAdic();" >Modificar Sucursal</button> 
										</div>
									</div>
								</div>
							</div>
							<!-- Tab panel nuevo para informacion de la cuenta (datos usuario, datos adicionales y cambio contrseña) -->
							@if ($es_cupon == '')
							<div id="panel8" class="tab-pane fade show active" role="tabpane8">
							@else
							<div id="panel8" class="tab-pane fade show" role="tabpane8">
							@endif
								<div class="col-md-12"> 	
									<ul class="nav nav-tabs nav-tabs-secondary mb-3" id="list_tabs" role="tablist">	
										@if ($es_cupon == '')
										<li class="nav-item col-xs-3" id="li_datos_user" role="presentation">
										@else
										<li class="nav-item col-xs-3" id="li_datos_user" role="presentation">
										@endif
										
											<button class="nav-link nav-link-secondary active" data-bs-toggle="tab" href="#panel1" role="tab">Datos de Usuario</button>
										</li>
										<!-- <li class="nav-item col-xs-3" id="li_password" role="presentation">
											<button class="nav-link nav-link-secondary" data-bs-toggle="tab" href="#panel2" id="destino" role="tab">Contrase&ntilde;a</button>
										</li> -->
										<?php
											if ($usuario->extradata->esPadre == true){
												echo '<li class="nav-item col-xs-3" id="li_datos_adic"><button class="nav-link nav-link-secondary" data-bs-toggle="tab" href="#panel3" id="destino" role="tab">Datos de facturación</button></li>';
											}
										?>
									</ul>
								</div>
								<div class="tab-content clearfix card card-body">
									<!-- panel datos usuario -->
									
									<div id="panel1" class="tab-pane fade show active" role="tabpanel">
									
										<div class="col-md-12">
											<div class="row">
											<label for="name" class="col-sm-12 control-label lblCommentPestania">
											Los datos que figuran a continuaci&oacute;n pertenecen a la informaci&oacute;n de usuario registrados en el sitio web.
											</label>
											
											<!-- pregunta si es empresa -->
											@if($usuario->extradata->tipoDocumento == "80")
											<div class="col-sm-8 offset-sm-2">
											  <div class="form-group form-floating mb-3">
												<input type="text" autocomplete="off" name="apellido" id="apellido" class="form-control" value="{{$datos_adicionales['apellido_nombre']}}" maxlength="40" disabled/>
												<label id="lbRazonSocial" for="apellido">
													Nombre completo o Raz&oacute;n Social
												</label>
											  </div>
											</div>
											@endif

											<div class="col-sm-8 offset-sm-2 mb-2">
											  <div class="form-group form-floating ">
												<input type="hidden" name="_token" value="{{ csrf_token() }}"> 
												<input type="text" class="form-control inputreal pan1_name" value="{{ $name }}" id1="pan1_name" name1="pan1_name" placeholder="{{ $name }}" maxlength="30" autocomplete="off">
												<label for="pan1_name">Nombre de usuario</label>
											  </div>
											</div>
											<div class="col-sm-8 offset-sm-2 mb-2">
												<div class="form-group form-floating ">
													<input type="text" class="form-control inputreal pan1_lastname" autocomplete="off" value="{{ $lastname }}" id1="pan1_lastname" name1="pan1_lastname" placeholder="{{ $lastname }}" maxlength="30">
													<label for="pan1_lastname">Apellido de usuario</label>
												</div>
											</div>
											<div class="col-sm-8 offset-sm-2 mb-2">
												<div class=" form-group form-floating">
													<input type="text" class="form-control" autocomplete="off" value="{{ $email }}" id1="pan1_email" name1="pan1_email" placeholder="{{ $email }}" maxlength="30" disabled>
													<label for="pan1_email">Usuario</label>
												</div>
											</div>
											<div class="col-sm-8 offset-sm-2 mb-2">
												<div class="form-group form-floating">
													<input type="password" autocomplete="off" class="form-control inputreal pan1_password" id1="pan1_password" name1="pan1_password" maxlength="20" placeholder="Ingrese su contraseña" />
													<label for="pan1_password" class="col-sm-4 control-label">Contrase&ntilde;a</label>
												</div>
												<small for="name" style="font-size:12px;" class="col-sm-12">
												(Contrase&ntilde;a: Es necesario ingresarla para poder modificar sus datos.)
												<br></small>
												<span class="text-success d-none" id="mensajeSuccessNomApe"></span>
												<span class="text-danger fw-semibold d-none" id="mensajeErrorNomApe"></span>
											</div>

											<div class="col-sm-8 offset-sm-2 mb-3 d-flex justify-content-center">
												<button class="btn btn-correo-primary mx-1" onclick="validaDatos();" > Modificar mis datos</button>
												<button class="btn btn-correo-secondary mx-1" type="button" data-bs-toggle="collapse" data-bs-target="#collapseExample" aria-expanded="false" aria-controls="collapseExample">
													Cambiar contraseña
												</button>
											</div>
											<div class="collapse" id="collapseExample">
												<div class="col-sm-8 offset-sm-2">
													<div class="col-md-12">      
														<div class="form-group form-floating mb-3">
															<input type="hidden" name="_token" value="{{ csrf_token() }}"> 
															<input type="password" autocomplete="off" class="form-control" id="pan2_current-password" name="pan2_current-password" maxlength="20" placeholder="Contraseña actual">
															<label for="pan2_current-password">Contraseña actual</label>
														</div>       
														<div class="form-group form-floating mb-3">
															<input type="password" autocomplete="off" class="form-control" id="pan2_password" name="pan2_password" maxlength="20" placeholder="Nueva contraseña">
															<label for="pan2_password">Nueva contraseña</label>
														</div>
														<div class="form-group form-floating mb-3">
															<input type="password" autocomplete="off" class="form-control" id="pan2_password_confirmation" name="pan2_password_confirmation" maxlength="20" placeholder="Nueva contraseña">
															<label for="pan2_password_confirmation">Reingresá nueva contraseña</label>
														</div>
														<span class="text-danger fw-semibold d-none" id="mensajeErrorCamposPass"></span>
														<span class="text-danger fw-semibold d-none" id="mensajeErrorPass"></span>
														<span class="text-success d-none" id="mensajeSuccessPass"></span>
													</div>
													<div class="form-group">
														<div class="d-flex justify-content-center">
															<button class="btn btn-correo-primary" onclick="validaPassw();" ><!--i class="fa fa-btn fa-check"></i--> Modificar contrase&ntilde;a</button>
														</div>
													</div>
												</div>
											</div>
											</div>
										</div>
										<!-- <div class="form-group">
											<div class="col-sm-offset-5 col-sm-6">
												<button class="btn btn-success" onclick="validaDatos();" >Modificar mis datos</button>
											</div>
										</div> -->
									</div>
									<!-- panel cambio contraseña -->
									<div id="panel2" class="tab-pane fade show " role="tabpane2">
										<div class="col-md-9"> 

											<label for="pan2_current-password" class="col-sm-4 control-label">Contrase&ntilde;a actual</label>
											<div class="col-sm-8">
											  <div class="form-group">
												<input type="hidden" name="_token" value="{{ csrf_token() }}"> 
												<input type="password" autocomplete="off" class="form-control" id="pan2_current-password" name="pan2_current-password" placeholder="Contraseña actual">
											  </div>
											</div>

											<label for="pan2_password" class="col-sm-4 control-label" >Nueva contrase&ntilde;a</label>
											<div class="col-sm-8">
											  <div class="form-group">
												<input type="password" autocomplete="off" class="form-control" id="pan2_password" name="pan2_password" maxlength="20" placeholder="Nueva contraseña">
											  </div>
											</div>

											<label for="pan2_password_confirmation" class="col-sm-4 control-label">Reingresá nueva contrase&ntilde;a</label>
											<div class="col-sm-8">
												<div class="form-group">
												<input type="password" autocomplete="off" class="form-control" id="pan2_password_confirmation" name="pan2_password_confirmation" maxlength="20" placeholder="Nueva Contraseña otra vez">
												</div>
											</div>
										</div>
										<div class="form-group">
											<div class="col-sm-offset-5 col-sm-6">
												<button class="btn btn-success" onclick="validaPassw();" ><!--i class="fa fa-btn fa-check"></i--> Modificar contrase&ntilde;a</button>
											</div>
										</div>
									</div>
									<!-- panel datos facturacion - datos adicionales -->
									{{-- CONTROLO SI ES PADRE LE MUESTRO LOS DATOS DE FACTURACION --}}
									<?php
										if ($usuario->extradata->esPadre != true){
									?>
										</div>
									<?php
										}
									?>
									<?php
										if ($usuario->extradata->esPadre == true){
									?>
									<div id="panel3" class="tab-pane fade show" role="tabpane3">
										<label class="col-sm-12 control-label lblCommentPestania">
										Los datos que se muestran a continuaci&oacute;n ser&aacute;n utilizados para la facturaci&oacute;n.
										</label>
										<div class="row col-md-12">      
											<!--  nro cliente no editable-->
											<div class="col-sm-8 offset-sm-2 mb-2">
												<div class="form-group form-floating ">
													<input type="text" class="form-control" autocomplete="off" value="{{ $usuario->extradata->nroCliente }}" id="nrocliente" name="nrocliente" placeholder="{{ $usuario->extradata->nroCliente }}" maxlength="30" disabled>
													<label for="nrocliente">Nro cliente</label>
													<input type="hidden" autocomplete="off" name="email" id="email" class="form-control" value="{{$datos_adicionales['email']}}" maxlength="190" />
													<input type="hidden" autocomplete="off" name="telefono" id="telefono" class="form-control" value="{{$datos_adicionales['telefono']}}" maxlength="15" />
													<input type='hidden' id='aperazon' value='Nombre completo o Razon social' />
													<input type="hidden" autocomplete="off" name="apellido" id="apellido" class="form-control" value="{{$datos_adicionales['apellido_nombre']}}" maxlength="40" />
												</div>
											</div>

											<!-- nro subcuenta no editable -->
											<div class="col-sm-8 offset-sm-2 mb-2">
												<div class="form-group form-floating">
													<input type="text" class="form-control" autocomplete="off" value="{{ $usuario->extradata->nroSubCuenta }}" id="nrosubcuenta" name="nrosubcuenta" placeholder="{{ $usuario->extradata->nroSubCuenta }}" maxlength="30" disabled>
													<label for="nrosubcuenta">Nro subcuenta</label>
												</div>
											</div>

											<!-- tipo de nif no editable -->

											<div class="col-sm-8 offset-sm-2 mb-2">
												<div class="form-group form-floating">
													<input type="text" class="form-control" autocomplete="off" value="{{ $usuario->extradata->tipoDocumento }}" id="tipodocumento" name="tipodocumento" placeholder="{{ $usuario->extradata->tipoDocumento }}" maxlength="30" disabled>
													<label for="tipodocumento">Tipo de NIF</label>
													<input type="hidden" id="tipo_documento" value="<?php echo $usuario->extradata->tipoDocumento; ?>" />
												</div>
											</div>

											<!-- nro de identificacion fiscal no editable -->
											<div class="col-sm-8 offset-sm-2 mb-2">
												<div class="form-group form-floating">
													<input type="text" class="form-control" autocomplete="off" value="{{ $usuario->extradata->nroIdentificacionFiscal }}" id="nrocertfiscal" name="nrocertfiscal" placeholder="{{ $usuario->extradata->nroIdentificacionFiscal }}" maxlength="30" disabled>
													<label for="nrocertfiscal">Nro Identificaci&oacute;n Fiscal</label>
												</div>
											</div>

											<!-- provincia no editable si es cuit-->
											<div class="col-sm-8 offset-sm-2 mb-2">
                                            <div class="form-group form-floating">
                                                <select class="form-select" id="provincia" name="provincia" tabindex=6 data-checkfield="true" placeholder="Provincia"  onchange="chgprov(token)"
												@if (($usuario->extradata->tipoDocumento == "80") || ($usuario->extradata->esPadre == false)) 
												 disabled
												@endif
												 >
                                                    <option value="" selected="selected">Seleccione</option>
                                                    @if(isset($provincias))
                                                        @foreach ($provincias as $provincia)
                                                            <option value="{{ $provincia['codigo'] }}"
															@if($provincia['codigo']  == $datos_adicionales['provincia'])
																selected="selected"
															@endif
															
															>{{ $provincia['nombre']}}
															</option>
                                                        @endforeach
                                                    @endif
                                                </select>
                                                <label for="provincia">Provincia</label>
                                            </div>
                                        	</div>
											
											<!-- ciudad o localidad no editable si es cuit-->
											<div class="col-sm-8 offset-sm-2 mb-2">
												<div class="form-group form-floating">
													<?php
													if (($usuario->extradata->tipoDocumento != "80") && ($usuario->extradata->esPadre == true)) {
														echo '<select ayuda="Localidad del domicilio de facturación" class="form-select" name="origen_localidad" id="localidad">';
														
														echo '</select>
														<label for="localidad">Localidad</label>';
													}
													else {
														echo \App\Http\Controllers\SucursalesController::getLocalidadById( $datos_adicionales['provincia'] , $datos_adicionales['localidad'] )['nombre'];
													}
													?>
													

												</div>
											</div>

											<!-- domicilio no editable si es cuit-->
											<div class="col-sm-8 offset-sm-2 mb-2">
												<div class="form-group form-floating">
													<?php
														$domicilio = $datos_adicionales['altura'] == "" ||  $datos_adicionales['altura'] ==" " ? $datos_adicionales['calle'] : $datos_adicionales['calle'] .' '. $datos_adicionales['altura'] .' '. $datos_adicionales['piso'] .' '. $datos_adicionales['departamento'];
													?>
													<input type="text" class="form-control" autocomplete="off" value="{{$domicilio}}" id="calle" name="calle" placeholder="{{ $usuario->extradata->nroIdentificacionFiscal }}" maxlength="30" 
													@if (($usuario->extradata->tipoDocumento == "80") || ($usuario->extradata->esPadre == false)) 
														disabled
													@endif
													>
													<label for="calle">Domicilio</label>
												</div>
											</div>

											<!-- fin domicilio -->
											<!-- cp no editable si es cuit -->



											<div class="col-sm-8 offset-sm-2 mb-2">
												<div class="form-group form-floating">
													<input type="text" onblur="checkcp(token,'cp');" placeholder="CP" name="destino_cp" id="user-destino-cp" class="form-control" pattern="[a-z0-9]{1,8}$" maxlength="4" value="{{ $datos_adicionales['cp'] }}"
													@if( ($usuario->extradata->tipoDocumento == "80") || ($usuario->extradata->esPadre == false) )
													disabled
													@endif
													/>
													<label for="user-destino-cp" class="control-label" id="envio-destino-cp-label">CP</label>
												</div>
												<span class="d-none text-danger fw-semibold" id="mensajeErrorCPDatosFacturacion"></span>
											</div>
											
											<!-- rubro editable -->
											<div class="col-sm-8 offset-sm-2 mb-2">
												<div class="form-group form-floating">
													<select class="form-select" id="rubro" name="rubro" tabindex=6 placeholder="Rubro" data-checkfield="true">
														<option value="" selected="selected">Seleccione</option>
														@if(isset($rubros))
															@foreach ($rubros as $rubro)
																<option value="{{ $rubro['id'] }}"
																	<?php 
																	if($datos_adicionales['id_rubro'] == $rubro['id'] )
																	echo 'selected="selected" ';
																	?>
									
																
																>{{ $rubro['descripcion'] }}
																</option>
															@endforeach
														@endif
													</select>
													<label for="rubro">Rubro</label>
												</div>
                                        	</div>
											<!--  row custom Rubro  -->
											<div class="col-sm-8 offset-sm-2 d-none row-custom_rubro  mb-3">
												<div class="form-group form-floating">
													<input id="custom_rubro" type="text" class="form-control" name="custom_rubro" value="{{$datos_adicionales['desc_rubro']}}" maxlength="30" tabindex=7 placeholder="Indicá el rubro de tu empresa" data-validation="onlyLetters" data-checkfield="false">
													<label for="custom_rubro" class="label-register">Indicá el rubro de tu empresa</label>
												</div>
											</div>
											<!-- telefono se saca -->
											<!-- <label for="telefono" class="col-sm-6 control-label">Tel&eacute;fono</label>
											<div class="col-sm-6">
											  <div class="form-group"> -->
												<?php
												// if (($usuario->extradata->tipoDocumento != "80") && ($usuario->extradata->esPadre == true))
												// 	echo '<input type="text" autocomplete="off" name="telefono" id="telefono" class="form-control" value="' . $datos_adicionales['telefono'] . '" maxlength="15" />';
												// else	  
												// 	echo $datos_adicionales['telefono'];
												?>
												<!-- &nbsp;&nbsp;
											  </div>
											</div> -->
											<div class="col-sm-8 offset-sm-2 mb-2">
												<div class="form-group form-floating">
													<input type="text" class="form-control" autocomplete="off" value="{{ $usuario->extradata->indicadorCategoriaFiscal }}" id="indcatfiscal" name="indcatfiscal" placeholder="{{ $usuario->extradata->indicadorCategoriaFiscal }}" maxlength="30" disabled>
													<label for="indcatfiscal">Indicador categor&iacute;a fiscal</label>
												</div>
											</div>
											@permission('datosadicionales')
												<?php
												if( ($usuario->extradata->tipoDocumento == "80") || ($usuario->extradata->esPadre == false) )
												// if (($esPadre) && ($re_padrews->extradata->tipoDocumento == "80"))
												{
												?>
												<div class="col-sm-8 offset-sm-2 d-flex justify-content-end">
												
													<a class="btn btn-correo-link-primary p-0" href="#" onclick="validarDatosAfip();">Actualizar Datos Impositivos</a>
												</div>
												<?php
												}
												?>
											@endpermission
											
											<div class="col-sm-8 offset-sm-2 mb-2">
												<div class="form-group form-floating "> <!-- my-3 -->
												<!-- <input type="text" class="form-control" autocomplete="off" value="{{ $usuario->extradata->indicadorCategoriaFiscal }}" id="indcatfiscal" name="indcatfiscal" placeholder="{{ $usuario->extradata->indicadorCategoriaFiscal }}" maxlength="30" disabled> -->

													<input type="text" class="form-control" autocomplete="off" value="{{ $usuario->extradata->nroCertificadoExencion }}" id="nrocertexen" name="nrocertexen" placeholder="{{ $usuario->extradata->nroCertificadoExencion }}" maxlength="30" disabled>
													<label for="nrocertexen">Nro certificado exenci&oacute;n</label>
											  </div>
											</div>

											<div class="col-sm-8 offset-sm-2 mb-2">
												<div class="form-group form-floating ">
													<input type="text" class="form-control" autocomplete="off" value="{{ $usuario->extradata->tasaExencion }}" id="tasaexenc" name="tasaexenc" placeholder="{{ $usuario->extradata->tasaExencion }}" maxlength="30" disabled>
													<label for="tasaexenc">Tasa exenci&oacute;n</label>
											  </div>
											</div>	

											<div class="col-sm-8 offset-sm-2 mb-2">
												<div class="form-group form-floating ">
													<input type="text" class="form-control" autocomplete="off" value="{{ $usuario->extradata->fechaInicioExento }}" id="fechainiex" name="fechainiex" placeholder="{{ $usuario->extradata->fechaInicioExento }}" maxlength="30" disabled>
													<label for="fechainiex">Fecha de inicio exento</label>
											  </div>
											</div>
											
											<div class="col-sm-8 offset-sm-2 mb-2">
												<div class="form-group form-floating">
													<input type="text" class="form-control" autocomplete="off" value="{{ $usuario->extradata->fechaHastaExento }}" id="fechafinexen" name="fechafinexen" placeholder="{{ $usuario->extradata->fechaHastaExento }}" maxlength="30" disabled>
													<label for="fechafinexen">Fecha de fin exento</label>
											  </div>
											</div>	

											<div class="col-sm-8 offset-sm-2 mb-2">
												<div class="form-group form-floating">
													<input type="text" class="form-control" autocomplete="off" value="{{ $usuario->extradata->fechaInicioSujetoaIVA }}" id="fechainicioiva" name="fechainicioiva" placeholder="{{ $usuario->extradata->fechaInicioSujetoaIVA }}" maxlength="30" disabled>
													<label for="fechainicioiva">Fecha de Inicio sujeto a IVA</label>
											  </div>
											</div>
											
											<div class="col-sm-8 offset-sm-2 mb-2">
												<div class="form-group form-floating">
													<input type="text" class="form-control" autocomplete="off" value="{{ $usuario->extradata->claseDistribucion }}" id="clasedistiva" name="clasedistiva" placeholder="{{ $usuario->extradata->claseDistribucion }}" maxlength="30" disabled>
													<label for="clasedistiva">Clase distribuci&oacute;n</label>
											  </div>
											</div>
											<?php
												if (($usuario->extradata->tipoDocumento != "80") && ($usuario->extradata->esPadre == true)){
											?>
											
											<div class="col-sm-8 offset-sm-2 mb-2">
												<div class="form-group form-floating">
													<input type="password" autocomplete="off" class="form-control" id="password_pan3" name="password_pan3" placeholder="Ingrese su contraseña" maxlength="20" />
													<label for="password_pan3" class="col-sm-6 control-label">Contrase&ntilde;a</label>
												</div>
											</div>
											<label  class="offset-sm-2 col-sm-8 control-label mb-3" style="font-size:12px;">
											(Es necesario ingresarla para poder modificar sus datos.)
											</label>
											<span class="d-none text-danger fw-semibold my-2 col-sm-8 offset-sm-2" id="mensajeErrorDatosFacturacion"></span>
											<span class="d-none text-success my-2 col-sm-8 offset-sm-2" id="mensajeSuccessDatosFacturacion"></span>
											<div class="form-group">
												<div class="offset-sm-2 col-sm-8 d-flex justify-content-center">
													<button class="btn btn-correo-primary" id="btnActDatos" name="btnActDatos" onclick="actualizarDatos();" >Modificar mis datos</button>
												</div>
											</div>
											
											<?php
											}
											?>
											
											<!-- DATOS SOLO LECTURA -->

											<!-- <label for="provincia" class="col-sm-6 control-label">Provincia</label>
											<div class="col-sm-6">
											  <div class="form-group">
												{{ $usuario->extradata->provincia }}&nbsp;&nbsp;
											  </div>
											</div>
											<label for="localidad" class="col-sm-6 control-label">Localidad</label>
											<div class="col-sm-6">
											  <div class="form-group">
												{{ $usuario->extradata->localidad }}&nbsp;&nbsp;
											  </div>
											</div>
											<label for="cp" class="col-sm-6 control-label">C&oacute;digo postal</label>
											<div class="col-sm-6">
											  <div class="form-group">
												{{ $usuario->extradata->codigoPostal }}&nbsp;&nbsp;
											  </div>
											</div> -->

										</div>
										<div class="col-sm-12 control-label"> <!-- add div - kb-158, change email kb-176 -->
											<hr/>
											CORREO OFICIAL DE LA REPUBLICA ARGENTINA S.A. actúa como Agente de Percepción del Impuesto al Valor Agregado de la Resolución General Nº 2.408 por las operaciones de ventas de cosas muebles - excluidas las de bienes de uso -, locaciones y prestaciones gravadas, que efectúen a responsables inscriptos en el citado tributo.
											<br/><br/>
											Por favor, de contar con certificado de exención o exclusión al régimen, enviarlo por email a la siguiente dirección atencionclientemedio@correoargentino.com.ar, caso contrario se aplicara la percepción correspondiente.
										</div>
									{{-- FIN CONTROLO SI ES PADRE LE MUESTRO LOS DATOS DE FACTURACION --}}
									</div>
									
								</div>
							</div>	
							
							<?php
							}
						?>



										</div>
									</div>
								</div>
							</div>
						</div>
						</div>

							@include('mcr.footer2')
							@include('chatbot')

						<?php echo $modals; ?>
						@endsection