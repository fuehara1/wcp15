@extends('layouts.app_correo') 
@section('content')

<script>
var prov_adic = "<?php echo $usuario->extradata->prov_adic ?>";
var suc_adic="<?php echo $usuario->extradata->sucursal; ?>"
var url= "{{ url('/') }}";
var token="<?php echo csrf_token() ?>";
</script>
<link rel="stylesheet" href="{{ asset('css/cliente/actualizacliente.css') }}" type="text/css" media="all" />
<script src="{{ asset('js/cliente/actualizacliente03.js') }}"></script>
<script src="{{ url('/') }}/js/gmap/markerclusterer/markerclusterer.js"></script>
<!-- <script async defer src="https://maps.googleapis.com/maps/api/js?key={{ config('googlemaps.key') }}&callback=initMap" ></script> -->

<!-- MAPA DE PRUEBA -->
<script async defer src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBDaeWicvigtP9xPv919E-RNoxfvC-Hqik&callback=initMap" ></script>

<script>
var PICKUP_CP_MIN_CONTROL = "<?php echo $vparametros["PICKUP_CP_MIN_CONTROL"] ;?>";
var PICKUP_CP_MAX_CONTROL = "<?php echo $vparametros["PICKUP_CP_MAX_CONTROL"] ;?>";


var sucursalesLockersProvincia = [];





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
				if (msg[i].nombre == '<?php echo $datos_adicionales['localidad'] ?>' ) {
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
	$('#' + id).val('SN');
}



</script>

<script>	
	function scroll_arriba(id){
		$(id + ' a')[0].click();
		$('html, body').delay(500).animate({
							scrollTop: $(id + ' a').offset().top - 50
						},500);

	}
</script>

	<div class="minHContainer" >
		<div class="row" >
			<br>
			<div class="col-md-9 col-md-offset-2-2">                     
				<div class="panel panel-default">
					<div><h1 class="page-header h1tituloMisdatos" >Mi Perfil</h1></div>
					<div class="panel-body">
						<!-- Nav tabs -->
						<div id="exTab1" >						
							<ul class="nav nav-tabs nav-pills" id="list_tabs">
								
								@if ($es_cupon == '')
								<li class="active nav-item col-xs-3 nav_usuario" id="li_datos_user">
								@else
								<li class="nav-item col-xs-3 nav_usuario" id="li_datos_user">
								@endif
								
									<a data-toggle="tab" href="#panel1" role="tab">Datos de Usuario</a>
								</li>
								<li class="nav-item col-xs-3 nav_usuario" id="li_password">
									<a data-toggle="tab" href="#panel2" id="destino" role="tab">Contrase&ntilde;a</a>
								</li>
								<?php
									if ($usuario->extradata->esPadre == true){
										echo '<li class="nav-item col-xs-3 nav_usuario" id="li_datos_adic"><a data-toggle="tab" href="#panel3" id="destino" role="tab">Datos adicionales</a></li>';
									}
								?>
			
								<li class="nav-item col-xs-3 nav_usuario" id="li_domicilios">
									<a data-toggle="tab" href="#panel5" id="pickup" role="tab">Domicilios</a>
								</li>
								<li class="nav-item col-xs-3 nav_usuario" id="li_sucursal">
									<a data-toggle="tab" href="#panel6" id="pickup" role="tab">Sucursal Cabecera</a>
								</li>
								
								@if ($es_cupon == 'c')
								<li class="active nav-item col-xs-3 nav_usuario" id="li_cupones">
								@else
								<li class="nav-item col-xs-3 nav_usuario" id="li_datos_user">
								@endif

									<a data-toggle="tab" href="#panel7" id="cupones" role="tab">Mis promociones</a>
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
						<div class="tab-content clearfix">
							@if ($es_cupon == '')
							<div id="panel1" class="tab-pane fade in active" role="tabpanel">
							@else
							<div id="panel1" class="tab-pane fade in" role="tabpanel">
							@endif
								<div class="col-md-10">
									<label for="name" class="col-sm-12 control-label lblCommentPestania">
									Los datos que figuran a continuaci&oacute;n pertenecen a la informaci&oacute;n de usuario registrados en el sitio web.
									</label>
									<label for="name" class="col-sm-4 control-label">Nombre de usuario</label>
									<div class="col-sm-8">
									  <div class="form-group">
										<input type="hidden" name="_token" value="{{ csrf_token() }}"> 
										<input type="text" autocomplete="off" value="{{ $name }}" class="form-control inputreal pan1_name" id1="pan1_name" name1="pan1_name" placeholder="{{ $name }}" maxlength="30" />
										<!--input class="form-control inputvacio" type="text" autocomplete="off" value="" placeholder="{{ $name }}" /-->
									  </div>
									</div>
									<label for="lastname" class="col-sm-4 control-label">Apellido de usuario</label>
									<div class="col-sm-8">
									  <div class="form-group">
										<input type="text" autocomplete="off" value="{{ $lastname }}" class="form-control inputreal pan1_lastname" id1="pan1_lastname" name1="pan1_lastname" placeholder="{{ $lastname }}" maxlength="30" />
										<!--input class="form-control inputvacio" type="text" autocomplete="off" value="" placeholder="{{ $lastname }}" /-->
									  </div>
									</div>
									<label for="pan1_password" class="col-sm-4 control-label">Contrase&ntilde;a</label>
									<div class="col-sm-8">
									  <div class="form-group">
										<input type="password" autocomplete="off" class="form-control inputreal pan1_password" id1="pan1_password" name1="pan1_password" maxlength="20" placeholder="Ingrese su contraseña" />
										<!--input class="form-control inputvacio" type="text" autocomplete="off" value="" placeholder="Ingrese su contraseña" /-->
									  </div>
									</div>
									<label for="name" class="col-sm-12 control-label lblCommentPestania">
									(Contrase&ntilde;a: Es necesario ingresarla para poder modificar sus datos.)
									</label>
								</div>
								<div class="form-group">
								<div class="col-sm-offset-5 col-sm-6">
									<button class="btn btn-success" onclick="validaDatos();" ><!--i class="fa fa-btn fa-check"></i--> Modificar mis datos</button>
								</div>
								</div>
							</div>
							<div id="panel2" class="tab-pane fade in " role="tabpane2">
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
									<div >
										<label for="pan2_password_confirmation" class="col-sm-4 control-label">Reingresá nueva contrase&ntilde;a</label>
										<div class="col-sm-8">
										  <div class="form-group">
											<input type="password" autocomplete="off" class="form-control" id="pan2_password_confirmation" name="pan2_password_confirmation" maxlength="20" placeholder="Nueva Contraseña otra vez">
										  </div>
										</div>
									</div>
								</div>
								<div class="form-group">
									<div class="col-sm-offset-5 col-sm-6">
										<button class="btn btn-success" onclick="validaPassw();" ><!--i class="fa fa-btn fa-check"></i--> Modificar contrase&ntilde;a</button>
									</div>
								</div>
							</div>
							
							{{-- CONTROLO SI ES PADRE LE MUESTRO LOS DATOS DE FACTURACION --}}
							<?php
								if ($usuario->extradata->esPadre == true){
							?>
							<div id="panel3" class="tab-pane fade in" role="tabpane3">
								<label class="col-sm-12 control-label lblCommentPestania">
								Los datos que se muestran a continuaci&oacute;n ser&aacute;n utilizados para la facturaci&oacute;n.
								</label>
								<div class="col-md-9">      
									<label id="lbRazonSocial" for="aperazon" class="col-sm-6 control-label">
									<?php
										if ($usuario->extradata->tipoDocumento == "80")
											echo "Nombre completo o Raz&oacute;n Social<input type='hidden' id='aperazon' value='Nombre completo o Razon social' />";
										else
											echo "Apellido y nombre<input type='hidden' id='aperazon' value='Apellido y nombre' />";
									?>
									</label>
									<div class="col-sm-6">
									  <div class="form-group">
										<?php
										if (($usuario->extradata->tipoDocumento != "80") && ($usuario->extradata->esPadre == true))
											echo '<input type="text" autocomplete="off" name="apellido" id="apellido" class="form-control" value="' . $datos_adicionales['apellido_nombre']  .'" maxlength="30" disabled/>';
										else	  
											echo $datos_adicionales['apellido_nombre'];
										?>
										&nbsp;&nbsp;
									  </div>
									</div>

									<label class="col-sm-6 control-label">Provincia<span class="spReq" >*</span></label>
									<div class="col-sm-6">
										<div class="form-group">
											<?php
											if (($usuario->extradata->tipoDocumento != "80") && ($usuario->extradata->esPadre == true)) {
												echo '<select ayuda="Provincia del domicilio de facturación" name="provincia" id="provincia"  class="form-control" onchange="chgprov(token);">
													<option value="" selected="selected">Seleccionar...</option>';
												foreach ($provincias as $provincia){
													echo "<option value=".$provincia['codigo'];
													if ($provincia['codigo']  == $datos_adicionales['provincia'] ) {
														echo ' selected = "selected" ';
													}
													echo " >".$provincia['nombre']."</option>";
												}
												echo '</select>';
											}
											else {
												foreach ($provincias as $provincia){
													if ($provincia['codigo']  == $datos_adicionales['provincia'] ) {
														 echo $provincia['nombre'];
													}
											}
										}
										?>



										</div>

									</div>

									<label class="col-sm-6 control-label">Localidad<span class="spReq" >*</span></label>
									<div class="col-sm-6">
										<div class="form-group">
										<?php
											if (($usuario->extradata->tipoDocumento != "80") && ($usuario->extradata->esPadre == true)) {
											 echo '<select ayuda="Localidad del domicilio de facturación" class="form-control" name="origen_localidad" id="localidad" class="form-control">';

											 echo '</select>';
											 }
											else {
												echo \App\Http\Controllers\SucursalesController::getLocalidadById( $datos_adicionales['provincia'] , $datos_adicionales['localidad'] )['nombre'];
											}
										?>

										</div>
									</div>



									<label for="email" class="col-sm-6 control-label">Email</label>
									<div class="col-sm-6">
									  <div class="form-group">
										<?php
										if (($usuario->extradata->tipoDocumento != "80") && ($usuario->extradata->esPadre == true))
											echo '<input type="text" autocomplete="off" name="email" id="email" class="form-control" value="' . $datos_adicionales['email'] . '" maxlength="190" disabled />';
										else	  
											echo $datos_adicionales['email'];
										?>
										&nbsp;&nbsp;
									  </div>
									</div>	
									<label for="calle" class="col-sm-6 control-label">Calle<span class="spReq" >*</span></label>
									<div class="col-sm-6">
									  <div class="form-group">
										<?php
										if (($usuario->extradata->tipoDocumento != "80") && ($usuario->extradata->esPadre == true))
											echo '<input type="text" autocomplete="off" name="calle" id="calle" class="form-control" value="' . $datos_adicionales['calle'] . '" maxlength="30" />';
										else	  
											echo $datos_adicionales['calle'];
										?>
										&nbsp;&nbsp;
									  </div>
									</div>
									<label for="altura" class="col-sm-6 control-label">Altura<span class="spReq" >*</span></label>
									<div class="col-sm-3">

										<div class="form-group">

											@if($usuario->extradata->tipoDocumento != "80" && $usuario->extradata->esPadre == true)
												<input type="text" autocomplete="off" name="altura" id="altura" class="form-control" value="{{ $datos_adicionales['altura'] }}" maxlength="6" oninput="validaAltura('altura')" onblur="completaSNAltura('altura')"/>
											@else
												<input type="text" class="form-control" value="{{ $datos_adicionales['altura'] }}" />
											@endif

											&nbsp;&nbsp;
										</div>
									</div>
									
									

									<label for="piso" class="col-sm-6 control-label">Piso</label>
									<div class="col-sm-6">
										<div class="form-group">
											<?php
											if (($usuario->extradata->tipoDocumento != "80") && ($usuario->extradata->esPadre == true))
												echo '<input type="text" autocomplete="off" name="piso" id="piso" class="form-control" value="' . $datos_adicionales['piso'] . '" maxlength="25" />';
											else
												echo $datos_adicionales['piso'];
											?>
											&nbsp;&nbsp;
										</div>
									</div>

									<label for="departamento" class="col-sm-6 control-label">Departamento</label>
									<div class="col-sm-6">
										<div class="form-group">
											<?php
											if (($usuario->extradata->tipoDocumento != "80") && ($usuario->extradata->esPadre == true))
												echo '<input type="text" autocomplete="off" name="departamento" id="departamento" class="form-control" value="' . $datos_adicionales['departamento'] . '" maxlength="25" />';
											else
												echo $datos_adicionales['departamento'];
											?>
											&nbsp;&nbsp;
										</div>
									</div>

									<label for="destino_cp" class="col-sm-6 control-label" id="envio-destino-cp-label">CP<span class="spReq" >*</span></label>
									<div class="col-sm-6">
										<div class="form-group">
											@if( ($usuario->extradata->tipoDocumento != "80") && ($usuario->extradata->esPadre == true) )
												<input type="text" onblur="checkcp(token,'cp');" name="destino_cp" id="user-destino-cp" class="form-control" pattern="[a-z0-9]{1,8}$" maxlength="4" value="{{ $datos_adicionales['cp'] }}"/>
											@else
												<p> {{ $datos_adicionales['cp'] }} </p>	
											@endif
										</div>
									</div>

									<label for="telefono" class="col-sm-6 control-label">Tel&eacute;fono</label>
									<div class="col-sm-6">
									  <div class="form-group">
										<?php
										if (($usuario->extradata->tipoDocumento != "80") && ($usuario->extradata->esPadre == true))
											echo '<input type="text" autocomplete="off" name="telefono" id="telefono" class="form-control" value="' . $datos_adicionales['telefono'] . '" maxlength="15" />';
										else	  
											echo $datos_adicionales['telefono'];
										?>
										&nbsp;&nbsp;
									  </div>
									</div>
									
									
									<?php
										if (($usuario->extradata->tipoDocumento != "80") && ($usuario->extradata->esPadre == true)){
									?>
									
										<label for="password_pan3" class="col-sm-6 control-label">Contrase&ntilde;a</label>
										<div class="col-sm-6">
										  <div class="form-group">
											<input type="password" autocomplete="off" class="form-control" id="password_pan3" name="password_pan3" placeholder="Ingrese su contraseña" maxlength="20" />
										  </div>
										</div>
										<label  class="col-sm-12 control-label lblCommentPestania">
										(Contrase&ntilde;a: Es necesario ingresarla para poder modificar sus datos.)
										</label>
										<div class="form-group">
											<div class="col-sm-offset-6 col-sm-6">
												<button class="btn btn-success" id="btnActDatos" name="btnActDatos" onclick="actualizarDatos();" >Modificar mis datos</button>
											</div>
										</div>
										<label class="col-sm-12 control-label lblCommentPestania">
										<br>
										</label>
									
									<?php
									}
									?>
									
									<!-- DATOS SOLO LECTURA -->
									<label for="nrocliente" class="col-sm-6 control-label">Nro cliente</label>
									<div class="col-sm-6">
									  <div class="form-group">	
									  {{ $usuario->extradata->nroCliente }}&nbsp;&nbsp;
									  </div>
									</div>
									<label for="nrosubcuenta" class="col-sm-6 control-label">Nro subcuenta</label>
									<div class="col-sm-6">
									  <div class="form-group">
										{{ $usuario->extradata->nroSubCuenta }}&nbsp;&nbsp;
									  </div>
									</div>
									<label for="tipodocumento" class="col-sm-6 control-label">Tipo de NIF</label>
									<div class="col-sm-6">
									  <div class="form-group">
										{{ $usuario->extradata->tipoNIF }}&nbsp;&nbsp;
										<input type="hidden" id="tipo_documento" value="<?php echo $usuario->extradata->tipoDocumento; ?>" />
									  </div>
									</div>
									<label for="nrocertfiscal" class="col-sm-6 control-label">Nro Identificaci&oacute;n Fiscal</label>
									<div class="col-sm-6">
									  <div class="form-group">
										{{ $usuario->extradata->nroIdentificacionFiscal }}&nbsp;&nbsp;
									  </div>
									</div>
									<label for="provincia" class="col-sm-6 control-label">Provincia</label>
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
									</div>
									<label for="indcatfiscal" class="col-sm-6 control-label">Indicador categor&iacute;a fiscal</label>
									<div class="col-sm-6">
									  <div class="form-group">
										{{ $usuario->extradata->indicadorCategoriaFiscal }}&nbsp;&nbsp;
									  </div>
									</div>
									<label for="nrocertexen" class="col-sm-6 control-label">Nro certificado exenci&oacute;n</label>
									<div class="col-sm-6">
									  <div class="form-group">
										{{ $usuario->extradata->nroCertificadoExencion }}&nbsp;&nbsp;
									  </div>
									</div>
									<label for="tasaexenc" class="col-sm-6 control-label">Tasa exenci&oacute;n</label>
									<div class="col-sm-6">
									  <div class="form-group">
										{{ $usuario->extradata->tasaExencion }}&nbsp;&nbsp;
									  </div>
									</div>						
									<label for="fechainiex" class="col-sm-6 control-label">Fecha de inicio exento</label>
									<div class="col-sm-6">
									  <div class="form-group">
										{{ $usuario->extradata->fechaInicioExento }}&nbsp;&nbsp;
									  </div>
									</div>
									<label for="fechafinexen" class="col-sm-6 control-label">Fecha de fin exento</label>
									<div class="col-sm-6">
									  <div class="form-group">
										{{ $usuario->extradata->fechaHastaExento }}&nbsp;&nbsp;
									  </div>
									</div>								
									<label for="fechainiciioiva" class="col-sm-6 control-label">Fecha de Inicio sujeto a IVA</label>
									<div class="col-sm-6">
									  <div class="form-group">
										{{ $usuario->extradata->fechaInicioSujetoaIVA }}&nbsp;&nbsp;
									  </div>
									</div>
									<label for="fechainiciiva" class="col-sm-6 control-label">Fecha de Inicio sujeto a IVA</label>
									<div class="col-sm-6">
									  <div class="form-group">
										{{ $usuario->extradata->fechaInicioSujetoaIVA }}&nbsp;&nbsp;
									  </div>
									</div>
									<label for="clasedistiva" class="col-sm-6 control-label">Clase distribuci&oacute;n</label>
									<div class="col-sm-6">
									  <div class="form-group">
										{{ $usuario->extradata->claseDistribucion }}&nbsp;&nbsp;
									  </div>
									</div>
								</div>
								<div class="col-sm-12 control-label"> <!-- add div - kb-158, change email kb-176 -->
									<hr/>
									CORREO OFICIAL DE LA REPUBLICA ARGENTINA S.A. actúa como Agente de Percepción del Impuesto al Valor Agregado de la Resolución General Nº 2.408 por las operaciones de ventas de cosas muebles - excluidas las de bienes de uso -, locaciones y prestaciones gravadas, que efectúen a responsables inscriptos en el citado tributo.
									<br/><br/>
									Por favor, de contar con certificado de exención o exclusión al régimen, enviarlo por email a la siguiente dirección atencionclientemedio@correoargentino.com.ar, caso contrario se aplicara la percepción correspondiente.
								</div>
							{{-- FIN CONTROLO SI ES PADRE LE MUESTRO LOS DATOS DE FACTURACION --}}
							</div>
							
							<div id="panel5" class="tab-pane fade in " role="tabpane5">
								<div class="col-md-12"> 				 								
									
									<!-- Domicilio Remitente -->
									<h2>Domicilio Remitente</h2>

										<div class="form-group">
											<label for="remitente" class="col-sm-4 control-label v-alineacion" id="remitente-razon-label" >Razón Social / Nombre y Apellido<span class="spReq" >*</span></label>
												<div class="col-sm-6 v-alineacion">
													<input title="El nombre de la Persona o Empresa" maxlength="35" type="text" name="remitente_razon"  id="remitente-razon"  class="form-control"  required >
												</div>
										</div>
									
										<div class="form-group">
											<label for="remitente" class="col-sm-4 control-label v-alineacion">Provincia<span class="spReq" >*</span></label>
											<div class="col-sm-6 v-alineacion">
												 <select title="Provincia" class="form-control" name="remitente_provincia" id="remitente-provincia" class="form-control" required>
													 @foreach ($provincias as $provincia)
														<option value="{{ $provincia['codigo'] }}"  >{{ $provincia['nombre'] }}</option>
													 @endforeach
												</select>
											</div>
										</div>
								
										<div class="form-group">
										 <label for="remitente" class="col-sm-4 control-label v-alineacion">Localidad<span class="spReq" >*</span></label>   
										 <div class="col-sm-6 v-alineacion">
											<input  title="Indicá la localidad" type="text" name="remitente_localidad" id="remitente-localidad" class="form-control" maxlength="35" required />
										</div>
										</div>
																				
										<div class="form-group">
											<label for="remitente" class="col-sm-4 control-label  v-alineacion" id="remitente-calle-label">Calle<span class="spReq" >*</span></label>
											<div class="col-sm-6 v-alineacion">
												<input title="Nombre de la calle" type="text" name="remitente_calle" id="remitente-calle" class="form-control" maxlength="150">
											</div>
										</div>
										<div class="form-group">
											<label for="remitente" class="col-sm-4 control-label  v-alineacion" id="remitente-altura-label" >Altura<span class="spReq" >*</span></label>
											<div class="col-sm-6 v-alineacion">
												<input title="Altura de la calle ingresada arriba" type="text" name="remitente_altur" id="remitente-altura" class="form-control" maxlength="6" oninput="validaAltura('remitente-altura')" onblur="completaSNAltura('remitente-altura')">
											</div>
										</div>
										<div class="form-group">
											<label for="remitente" class="col-sm-4 control-label  v-alineacion" id="remitente-piso-label">Piso</label>
											<div class="col-sm-6 v-alineacion">
												<input title="Piso, si aplica, del domicilio consignado arriba" type="text" name="remitente_piso" id="remitente-piso" class="form-control" maxlength="3" pattern="[a-z0-9]{1,3}$" />
											</div>
										</div>
										<div class="form-group">
											<label for="remitente" class="col-sm-4 control-label  v-alineacion" id="remitente-departamento-label" >Departamento</label>
											<div class="col-sm-6 v-alineacion">
												<input title="Departamento del domicilio" type="text" name="remitente_departamento" id="remitente-departamento" class="form-control " maxlength="3" pattern="[a-z0-9]{1,3}$">
											</div>
										</div>
										<div class="form-group">
											<label for="remitente" class="col-sm-4 control-label  v-alineacion" id="remitente-observaciones-label">Observaciones del domicilio</label>
											<div class="col-sm-6 v-alineacion">
												<textarea title="Observaciones que consideres necesarias" name="remitente_observaciones" id="remitente-observaciones" class="form-control" maxlength="25" ></textarea> <!-- kb-160 - change maxlength 30 a 25 -->
											</div>
										</div>
										<div class="form-group">
											<label for="remitente" class="col-sm-4 control-label  v-alineacion" id="remitente-cp-label">CP<span class="spReq" >*</span></label>
											<div class="col-sm-6 v-alineacion">
												<input title="Código postal del domicilio consignado arriba. Solo los 4 números, por ejemplo: 1842 " type="text" onblur="checkCpRemitente();" name="remitente_cp" id="remitente-cp" maxlength="4" class="form-control" pattern="[a-z0-9]{1,8}$" onchange="checkCpRemitente();" /> 
											</div>
										</div>
										<div class="form-group">
											<label for="remitente" class="col-sm-4 control-label v-alineacion" id="remitente-cod_area-label"  >Cód. Área</label>
											<div class="col-sm-2 v-alineacion">
												<input title="Código de área del teléfono" type="text" name="remitente_cod_area" id="remitente-cod_area" class="form-control" maxlength="4" pattern="[0-9]{1,4}$">
											</div>
											<label for="" style="padding-left: 1px;width: 55px;"  class="col-sm-1 control-label v-alineacion">
											 Teléfono
											</label>
											<div class="col-sm-3 v-alineacion" > 
												<input title="Sólo el número de teléfono" type="text" name="remitente_telefono" id="remitente-telefono" class="form-control hacia-izquierda" maxlength="10" pattern="[0-9]{1,10}$">
											</div>
										</div>										
										<div class="form-group" >
										
												<label for="remitente" class="col-sm-4 control-label v-alineacion" id="remitente-celular-label">Cód. Área<span class="spReq" >*</span></label>
												<div class="col-sm-2 v-alineacion">
													<input title="Código de área del teléfono celular" type="text" name="remitente_cod_area_celular" id="remitente-cod_area_celular" class="form-control" maxlength="4" pattern="[0-9]{1,4}$">
												</div>
												<label for="" style="padding-left: 1px;width: 55px;" class="col-sm-1 control-label v-alineacion">Celular<span class="spReq" >*</span></label>														
												<div class="col-sm-3 v-alineacion"  >
													<input  title="Número de teléfono celular" type="text" name="remitente_celular" id="remitente-celular" class="form-control hacia-izquierda" maxlength="10" pattern="[0-9]{1,10}$">
												</div>
										
										</div>
										<div class="form-group" >
											<label for="remitente" class="col-sm-4 control-label v-alineacion" id="remitente-mail-label">Correo electrónico<span class="spReq" >*</span></label>
											<div class="col-sm-6 v-alineacion">
												<input title="Correo electrónico" type="text" name="remitente_mail" id="remitente-mail" class="form-control" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,3}$"   placeholder="name@email.com" maxlength="100"  type="email" data-fv-emailaddress-message="La dirección de correo no es correcta" >
											</div>
										</div>	

									<div class="form-group">
										<div class="col-sm-offset-6 col-sm-6 ">
											<button class="btn btn-success" style="margin-right: 20px;" id="btnActDatosDomicilio" name="btnActDatosDomicilio" class="btnActDatosDomicilio" onclick="domicilioDatos();" >Guardar</button>
											<button class="btn btn-success" id="btnBajaDatosDomicilio" name="btnBajaDatosDomicilio" class="btnBajaDatosDomicilio" onclick="domicilioBaja();" >Cancelar Domicilio</button>
										</div>
									</div>												
								
									<br/>
									
									<!-- Domicilio Pickup -->
									<h2>Domicilio Pickup</h2>
									<p>Tene en cuenta que si cambias de dirección dejaremos de pasar a buscar los envíos hasta que se regularice tu nuevo domicilio.</p>
									<br/>
										<div class="form-group" id="rowInfoPickUp" >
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
										
										
										
										<div class="form-group">
										<label for="pan2_dias" class="col-sm-4 control-label" >Dias<span class="spReq" >*</span></label>
										<div class="col-sm-6 v-alineacion">
										  <div class="form-group">
										  	@if( $diasPickUP )
											<select id="pickup-dias" name="dias-pickup" placeholder="Rango dias pickup" multiple>
												@foreach ( $diasPickUP as $dias ) 
														<option value="{{ $dias->descripcion }}"  >{{  $dias->codigo  }}</option>
												@endforeach
											</select>
											@else
											<p>No tiene días</p>
											@endif
										  </div>
										</div>
										</div>										

										<div class="form-group">
										<label for="pan2_dias" class="col-sm-4 control-label" >Horarios<span class="spReq" >*</span></label>
										<div class="col-sm-6 v-alineacion">
										  <div class="form-group">																			
											<select id="pickup-horario" name="horario-pickup" placeholder=" Rango horario pickup">
												@foreach ( $franjaHorariaPickUP as $franja )
														<option value="{{ $franja->codigo }}"  >{{ $franja->descripcion }}</option>
												@endforeach
											</select>
										  </div>
										</div>
										</div>	
							
										<div class="form-group">
											<label for="pickup" class="col-sm-4 control-label v-alineacion" id="pickup-razon-label" >Razón Social / Nombre y Apellido<span class="spReq" >*</span></label>
												<div class="col-sm-6 v-alineacion">
													<input title="El nombre de la Persona o Empresa" maxlength="35" type="text" name="pickup_razon"  id="pickup-razon"  class="form-control"  required >
												</div>
										</div>
							
										<div class="form-group">
											<label for="pickup" class="col-sm-4 control-label v-alineacion">Provincia<span class="spReq" >*</span></label>
											<div class="col-sm-6 v-alineacion">
												 <select title="Provincia" class="form-control" name="pickup_provincia" id="pickup-provincia" class="form-control" required>												 
												 <?php echo $vparametros["PICKUP_PROVINCIAS_OPTIONS"]; /* kb-137 */ ?>
														<!--option value="B">BUENOS AIRES</option>
														<option value="C">CAPITAL FEDERAL</option-->
													<!-- @foreach ($provincias as $provincia)
														<option value="{{ $provincia['codigo'] }}"  >{{ $provincia['nombre'] }}</option>
													 @endforeach -->	
												</select>
											</div>
										</div>
								
										<div class="form-group">
										 <label for="pickup" class="col-sm-4 control-label v-alineacion">Localidad<span class="spReq" >*</span></label>   
										 <div class="col-sm-6 v-alineacion">
											<input  title="Indicá la localidad" type="text" name="pickup_localidad" id="pickup-localidad" class="form-control" maxlength="35" required />
										</div>
										</div>
																				
										<div class="form-group">
											<label for="pickup" class="col-sm-4 control-label  v-alineacion" id="pickup-calle-label">Calle<span class="spReq" >*</span></label>
											<div class="col-sm-6 v-alineacion">
												<input title="Nombre de la calle" type="text" name="pickup_calle" id="pickup-calle" class="form-control" maxlength="150">
											</div>
										</div>
										<div class="form-group">
											<label for="pickup" class="col-sm-4 control-label  v-alineacion" id="pickup-altura-label" >Altura<span class="spReq" >*</span></label>
											<div class="col-sm-6 v-alineacion">
												<input title="Altura de la calle ingresada arriba" type="text" name="pickup_altura" id="pickup-altura" class="form-control" maxlength="6" oninput="validaAltura('pickup-altura')" onblur="completaSNAltura('pickup-altura')">
											</div>
										</div>
										<div class="form-group">
											<label for="pickup" class="col-sm-4 control-label  v-alineacion" id="pickup-piso-label">Piso</label>
											<div class="col-sm-6 v-alineacion">
												<input title="Piso, si aplica, del domicilio consignado arriba" type="text" name="pickup_piso" id="pickup-piso" class="form-control" maxlength="3" pattern="[a-z0-9]{1,3}$" />
											</div>
										</div>
										<div class="form-group">
											<label for="pickup" class="col-sm-4 control-label  v-alineacion" id="pickup-departamento-label" >Departamento</label>
											<div class="col-sm-6 v-alineacion">
												<input title="Departamento del domicilio" type="text" name="pickup_departamento" id="pickup-departamento" class="form-control " maxlength="3" pattern="[a-z0-9]{1,3}$">
											</div>
										</div>
										<div class="form-group">
											<label for="pickup" class="col-sm-4 control-label  v-alineacion" id="pickup-observaciones-label">Observaciones del domicilio</label>
											<div class="col-sm-6 v-alineacion">
												<textarea title="Observaciones que consideres necesarias" name="pickup_observaciones" id="pickup-observaciones" class="form-control" maxlength="25" ></textarea> <!-- kb-160 - change maxlength 30 a 25 -->
											</div>
										</div>
										<div class="form-group">
											<label for="destino_cp" class="col-sm-4 control-label  v-alineacion" id="pickup-cp-label">CP<span class="spReq" >*</span></label>
											<div class="col-sm-6 v-alineacion">
												<input title="Código postal del domicilio consignado arriba. Solo los 4 números, por ejemplo: 1842 " type="text" onblur="checkCpPickUp();" name="pickup_cp" id="pickup-cp" maxlength="4" class="form-control" pattern="[a-z0-9]{1,8}$" onchange="checkCpPickUp();" /> 
											</div>
										</div>
										<div class="form-group">
											<label for="pickup" class="col-sm-4 control-label v-alineacion" id="pickup-cod_area-label"  >Cód. Área</label>
											<div class="col-sm-2 v-alineacion">
												<input title="Código de área del teléfono" type="text" name="pickup_cod_area" id="pickup-cod_area" class="form-control" maxlength="4" pattern="[0-9]{1,4}$">
											</div>
											<label for="" style="padding-left: 1px;width: 55px;"  class="col-sm-1 control-label v-alineacion">
											 Teléfono
											</label>
											<div class="col-sm-3 v-alineacion" >
												<input title="Sólo el número de teléfono" type="text" name="pickup_telefono" id="pickup-telefono" class="form-control hacia-izquierda" maxlength="10" pattern="[0-9]{1,10}$">
											</div>
										</div>										
										<div class="form-group" >
											<label for="pickup" class="col-sm-4 control-label v-alineacion" id="pickup-celular-label">Cód. Área<span class="spReq" >*</span></label>
											<div class="col-sm-2 v-alineacion">
												<input title="Código de área del teléfono celular" type="text" name="pickup_cod_area_celular" id="pickup-cod_area_celular" class="form-control" maxlength="4" pattern="[0-9]{1,4}$">
											</div>
											<label for="" style="padding-left: 1px;width: 55px;" class="col-sm-1 control-label v-alineacion">Celular<span class="spReq" >*</span></label>														
											<div class="col-sm-3 v-alineacion" >
												<input  title="Número de teléfono celular" type="text" name="pickup_celular" id="pickup-celular" class="form-control hacia-izquierda" maxlength="10" pattern="[0-9]{1,10}$">
											</div>
										</div>
										<div class="form-group" >
											<label for="pickup" class="col-sm-4 control-label v-alineacion" id="pickup-mail-label">Correo electrónico<span class="spReq" >*</span></label>
											<div class="col-sm-6 v-alineacion">
												<input title="Correo electrónico" type="text" name="pickup_mail" id="pickup-mail" class="form-control" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,3}$"   placeholder="name@email.com" maxlength="100"  type="email" data-fv-emailaddress-message="La dirección de correo no es correcta" >
											</div>
										</div>																	

									<div class="form-group">
										<div class="col-sm-offset-6 col-sm-6 boton-modificacion">
											<button class="btn btn-success" id="btnActDatosPickup" style="margin-right: 20px;" name="btnActDatos" onclick="pickUpDatos();" >Guardar</button> 
											<button class="btn btn-success" id="btnBajaDatosPickup" name="btnBajaDatosPickupo" class="btnBajaDatosPickup" onclick="pickUpDesactivar();" >Cancelar Pickup</button>
											<input type="hidden" id="tienePickUp" value="" />
										</div>
	
										<!-- div class="col-sm-offset-6 col-sm-6 boton-baja">
											<button class="btn btn-success" id="btnActDatos" name="btnActDatos" onclick="actualizarDatos();" >Dar de Baja</button>
										</div -->
									</div>																	
								</div>
							</div>
							<div id="panel6" class="tab-pane fade in " role="tabpane5">
								<div class="col-md-12">
									<h2>Sucursal Cabecera para envíos de otras plataformas</h2>
									<label for="name" class="col-sm-12 control-label lblCommentPestania">
									Indicanos la sucursal de cabecera en la que vas a ir a depositar habitualmente tus envíos provenientes de plataformas de ecommerce (quedará pre establecido para los próximos envíos) o bien podes hacerlo en cada una de las cargas individuales de paquetes que realices. El cambio de sucursal puede llegar a generar modificaciones en el precio cotizado.
									</label>
									<div class="form-group" >
										<label for="pickup" class="col-sm-4 control-label v-alineacion" id="pickup-mail-label">Provincia</span></label>
										<div class="col-sm-6 v-alineacion">
											<select title="Provincia" class="form-control" name="prov_adic" id="prov_adic" onchange="cambiarProvinciaModal();">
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
			
									<!-- MAPA -->					
									<div class=" showMap">												
										<div class="col-sm-12 text-center">																	
											<center>	
												<div class="map">	
													<div id="map"></div>
												</div>
											</center>	
										</div>
									</div>
																											
							<!-- FIN MAPA -->
									<div class="modal-footer" id="msgErrorModlal" ></div>
									<div class="modal-footer" id="msgErrorModlal" ></div>
									<div class="form-group">
										<div class="col-sm-offset-6 col-sm-6 boton-modificacion">
											<button class="btn btn-success" id="btnDatosAdic" style="margin-right: 20px;" name="btnDatosAdic" onclick="btnDatosAdic();" >Modificar Sucursal</button> 
										</div>
									</div>
								</div>
							</div>
							
							<?php
							}
						?>

							<!-- MIS PROMICIONES -->

							<?php
								if ($usuario->extradata->esPadre == true or $rol == 7){
							?>


							@if ($es_cupon == 'c')
							<div id="panel7" class="tab-pane fade in active" role="tabpane5">
							@else
							<div id="panel7" class="tab-pane fade in " role="tabpane5">
							@endif

								<div class="col-md-12">
									
									<label for="name" class="col-sm-12 control-label lblCommentPestania">
									Ingres&aacute; tu cup&oacute;n de descuento para acceder a nuestras promociones
									</label>
									<div class="form-group" >
										<label for="pickup" class="col-sm-4 control-label v-alineacion" id="pickup-mail-label">
											Cup&oacute;n de descuento
										</label>

										<div class="col-sm-3-offset-6 v-alineacion" >
											<input  title="Cupón" type="text" name="cupon" id="cupon" class="form-control hacia-izquierda" maxlength="10" style="margin-left: 30px;">
										</div>
									</div>
									
									<div class="modal-footer" id="msgErrorCuponModal" >{{$error_sap}}</div>

									
									  <div class="row">
									    <div class="col text-center">
									      <button class="btn btn-success" id="btnSaveCupon" style="margin-bottom: 20px;" name="btnSaveCupon" onclick="btnSaveCupon();" >
									      	Confirmar
									      </button>
									    </div>
									  </div>
									
									
									
								</div>


								<div class="panel-body" id="dv_cupones">

								@if (count($cupones) >0)
											
												
									<table class="table table-striped task-table">
										<!-- Table Headings -->
										<thead>
											<th>Cupón</th>
											<th>Fecha Hasta</th>
											<th>Descuento (%)</th>
										</thead>
										<!-- Table Body -->
										<tbody>
											@foreach ($cupones as $cupon)
												<tr>
													<!-- Task Name -->
													<td class="table-text" >
														<div>
																{{$cupon['Cupon']}} 

														</div>
													</td>
													<td class="table-text">
														<div>{!! date('d/m/Y', strtotime($cupon['Fecha_H'])) !!}
															
														</div>
													</td>
													<td class="table-text">
														<div>{{str_replace('-','',$cupon['Monto'])}}</div>
													</td>
													
												</tr>
											@endforeach
										</tbody>
									</table>
																
								@endif	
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
	<script>
		/* GMAP */
		function initMap() {					
			locations = sucursalesLockersProvincia;
			
			if(latCenter!="" && lngCenter!=""){
				var map = new google.maps.Map(document.getElementById('map'), {
					zoom: 9,
					center: {lat: latCenter, lng: lngCenter}
				});
			}else{
				
				var map = new google.maps.Map(document.getElementById('map'), {
				zoom: 9,
				center: {lat: -34.63483919, lng: -58.48796013},
				mapTypeId: 'roadmap'
				});
			}
		
			/*
			var infowindow = new google.maps.InfoWindow();

			// Event that closes the InfoWindow with a click on the map
			google.maps.event.addListener(map, 'click', function() {
				infoWindow.close();
			});
			*/
			
			// Add some markers to the map.
			// Note: The code uses the JavaScript Array.prototype.map() method to
			// create an array of markers based on a given "locations" array.
			// The map() method here has nothing to do with the Google Maps API.
			
			var markers = locations.map(function(location, i) {
												
				var codigoOrig = location.codigo;
				var descOrig = location.descripcion;		
				var marker = new google.maps.Marker({
					position: location,
					title: location.descripcion,
					codigo: location.codigo,
					lat: location.lat, 
					lng: location.lng,
					content: '<p><b>'+location.descripcion+'</b></p><p>'+location.domicilio+' | '+location.provincia+'</p><p>'+location.horario+'</p>',
					content2: '<br/><p>'+location.domicilio+' | '+location.provincia+'</p><p>'+location.horario+'</p>',
					icon: 'https://www.correoargentino.com.ar/sites/all/modules/custom/ca_forms/img/icono.png'
				});
				
				marker.addListener('click', function(location) {
				var infowindow = new google.maps.InfoWindow();	
					
				$('#suc_adic').find('option[value=""]').val('').attr("selected", false); 		  
				$('#suc_adic').find('option[value=""]').val('').remove(); 

				$('#suc_adic option[selected="selected"]').attr("selected", false);
				$('#suc_adic option[value="'+marker.codigo+'"]').attr("selected", true);			  
				$('#suc_adic option[text="'+descOrig+'"]').attr("selected", true);			 
					
				$('.datosSucursal').html(marker.content2);

				infowindow.setContent(marker.content);
				infowindow.open(map, marker);
			
				});
				
				// Event that closes the Info Window with a click on the map
				return marker; 
			});

			// Add a marker clusterer to manage the markers.
			var markerCluster = new MarkerClusterer(map, markers,
				{imagePath: 'https://developers.google.com/maps/documentation/javascript/examples/markerclusterer/m'});
		}
		var locations = sucursalesLockersProvincia;

	</script>
<script>
	
	jQuery(".showMap" ).show();
	jQuery("#suc_adic").change(function () {  
		var data1 = cambioSucursales( $(this).val());				
	});	
</script>

<?php echo $modals; ?>
@endsection
