@extends('mcr.menu_completo')
@section('contenido_pagina')

<style>

/* .footer2{
	position: fixed;
} */
	.hide{display:none;}
	.firstGroupSep{margin-top:20px;}
	.dvsep20{height:20px;}
	.form-group{margin-bottom:25px;}
	.dvSubUsers{ padding-top:10px; padding-bottom:10px; }
	#page-wrapper{margin: 0 auto;width: 90%;}
	.alert-danger {
    --bs-alert-color: #f03131;
    --bs-alert-bg: #ffd0d0;
    --bs-alert-border-color: #f03131;
	}
	th{
		font-size: 14px;
		font-family: 'Gilroy-Semibold';
		color: #191919;
	}
	td div{
		font-size: 14px;
		color: #49454f;
	}
	
</style>
<link rel="stylesheet" href="{{ asset('mcr/css/estilos-inputs.css') }}">

<script>

function permite(elEvento, permitidos) {
  // Variables que definen los caracteres permitidos
  var numeros = "0123456789";
  var caracteres = " aábcdeéfghiíjklmnñoópqrstuvwxyzAÁBCDEÉFGHIÍJKLMNÑOÓPQRSTUVWXYZ";
  var numeros_caracteres = numeros + caracteres;
  var teclas_especiales = [8, 37, 39, 46];
  // 8 = BackSpace, 46 = Supr, 37 = flecha izquierda, 39 = flecha derecha
 
 
  // Seleccionar los caracteres a partir del parámetro de la función
  switch(permitidos) {
    case 'num':
      permitidos = numeros;
      break;
    case 'car':
      permitidos = caracteres;
      break;
    case 'num_car':
      permitidos = numeros_caracteres;
      break;
  }
 
  // Obtener la tecla pulsada 
  var evento = elEvento || window.event;
  var codigoCaracter = evento.charCode || evento.keyCode;
  var caracter = String.fromCharCode(codigoCaracter);
 
  // Comprobar si la tecla pulsada es alguna de las teclas especiales
  // (teclas de borrado y flechas horizontales)
  var tecla_especial = false;
  for(var i in teclas_especiales) {
    if(codigoCaracter == teclas_especiales[i]) {
      tecla_especial = true;
      break;
    }
  }
 
  // Comprobar si la tecla pulsada se encuentra en los caracteres permitidos
  // o si es una tecla especial
  return permitidos.indexOf(caracter) != -1 || tecla_especial;
}




	var eltoken = "<?php echo csrf_token() ?>";
	var laurl= "{{ url('/') }}";
	var sinSubUsuarios = "Sin usuarios";

	function guardarDatos(){
		$("#small-user-errors").html('* Campo obligatorio');
	    var error = false;

	    if ( validateRol('#rol') ){
	        $('#div-user-errors').removeClass('d-none');
	        $("#small-user-errors");
	        error = true;
	    }

	    if ( validateNombre('#nombre') ){
	        $('#div-user-errors').removeClass('d-none');
	        $("#small-user-errors");
	        error = true;
	    }

	    if ( validateApellido('#apellido') ){
	        $('#div-user-errors').removeClass('d-none');
	        $("#small-user-errors");
	        error = true;
	    }

		if ( validateEmail('#email') ){
			$('#div-user-errors').removeClass('d-none');
			$("#small-user-errors");
			error = true;
		}

		if(error == false) {
	        $('#div-user-errors').addClass('d-none');
	        addSubUser();
	    }
	}
	function validateRol(obj) {
		if ( $(obj).val() == '') {
		    $(obj).addClass('border border-danger');
		    return true;
		}
		$(obj).removeClass('border border-danger');
		return false;
	}
	function validateNombre(obj) {
		if ( $(obj).val() == '') {
		    $(obj).addClass('border border-danger');
		    return true;
		}
		$(obj).removeClass('border border-danger');
		return false;
	}
	function validateApellido(obj) {
		if ( $(obj).val() == '') {
		    $(obj).addClass('border border-danger');
		    return true;
		}
		$(obj).removeClass('border border-danger');
		return false;
	}
	function validateEmail(obj) {
		const value = $(obj).val();
		const regex = /[a-zA-Z0-9.-_]{1,}@[a-zA-Z.-]{2,}[.]{1}[a-zA-Z]{2,}/;
		const found = value.match(regex);

		if ( $(obj).val() == '' || found == null ) {
		    $(obj).addClass('border border-danger');
		    return true;
		}
		$(obj).removeClass('border border-danger');
		return false;
	}
	function addSubUser(){
		var poststr = '_token = <?php echo csrf_token() ?>';
		poststr += '&rol=' + $("#rol").val();
		poststr += '&name=' + $("#nombre").val();
		poststr += '&lastname=' + $("#apellido").val();
		poststr += '&email=' + $("#email").val();

		var url= "{{ url('/') }}";
		window.jQuery.ajax({
			type: "POST",
			url: url + '/subuserset',
			data: poststr,
			dataType: 'json',
			success: function(result){
				var mensaje = "";
				if (result == undefined || result.msg == undefined)
					mensaje = "Hubo un error, intentalo nuevamente.";
				else
					mensaje = result.msg;
				
				window.location.href = laurl + '/addsubuser';
			},
			error: function(XMLHttpRequest, textStatus, errorThrown){
				on_error_session(XMLHttpRequest, textStatus, errorThrown);
			}
		});
	}
	function activa(subusu_id){
		activa2(subusu_id);
	}
	function activa2(subusu_id){
		var poststr = '_token = <?php echo csrf_token() ?>';
		poststr += '&subusu_id=' + subusu_id;

		var url= "{{ url('/') }}";
		window.jQuery.ajax({
			type: "POST",
			url: url + '/subuseractiva',
			data: poststr,
			dataType: 'json',
			success: function(result){
				if(result.error == 1){
					$('#error').html(result.msg);
					$('#success').html('');
				}
				else{
					$('#success').html(result.msg);
					$('#error').html('');
					// localStorage.setItem('activeTab', "tab2");
					getSubUsers();
				}
			},
			error: function(XMLHttpRequest, textStatus, errorThrown){
				// alert('usuario desactivado correctamente');
				on_error_session(XMLHttpRequest, textStatus, errorThrown);
				window.location.reload();
			}
		});
	}
	function desactiva(subusu_id){
		desactiva2(subusu_id);
	}
	function desactiva2(subusu_id){
		var poststr = '_token = <?php echo csrf_token() ?>';
		poststr += '&subusu_id=' + subusu_id;
		poststr += '&tab=misUsuarios';
		var url= "{{ url('/') }}";
		window.jQuery.ajax({
			type: "POST",
			url: url + '/subuserdesactiva',
			data: poststr,
			dataType: 'json',
			success: function(result){
				console.log(result);
				if(result.error == 1){
					$('#error').html(result.msg);
					$('#success').html('');
 				}
				else{
					// console.log("11111")

					$('#success').html(result.msg);
					$('#error').html('');
					// localStorage.setItem('activeTab', "tab2");
					getSubUsers();
				}
			},
			error: function(XMLHttpRequest, textStatus, errorThrown){
				// alert('usuario NO desactivado');
				on_error_session(XMLHttpRequest, textStatus, errorThrown);
				window.location.reload();
			}
		});
	}
	function cambiarRol(subusu_id,role_id,idcombo){
		
		if ($("#"+idcombo).val() == "") return;


		if ($("#roluser_"+subusu_id).val() == $("#"+idcombo).val()){
			// alert('El Rol seleccionado ya está asignado a este usuario, seleccione otro.');
			$('#error').html('El Rol seleccionado ya está asignado a este usuario, seleccione otro.');
			$('#success').html('');
			return;
		}
		
		var poststr = '_token = <?php echo csrf_token() ?>';
		poststr += '&subusu_id=' + subusu_id + "&rolant=" + role_id + "&rolnew=" + $("#"+idcombo).val();
		var url= "{{ url('/') }}";
		window.jQuery.ajax({
			type: "POST",
			url: url + '/subusercambiarol',
			data: poststr,
			dataType: 'json',
			success: function(result){
				$('#success').html('Rol cambiado correctamente');
				$('#error').html('');
				// alert('Rol cambiado correctamente');				
				window.location.reload();
			},
			error: function(XMLHttpRequest, textStatus, errorThrown){
				// alert('Rol NO cambiado');
				$('#error').html('Rol NO cambiado');
				$('#success').html('');
				on_error_session(XMLHttpRequest, textStatus, errorThrown);
			}
		});
	}
	function resend(subusu_id){
		resend2(subusu_id);
	}
	function resend2(subusu_id){		
		var poststr = '_token = <?php echo csrf_token() ?>';
		poststr += '&subusu_id=' + subusu_id;
		var url= "{{ url('/') }}";
		window.jQuery.ajax({
			type: "POST",
			url: url + '/subuserresend',
			data: poststr,
			dataType: 'json',
			success: function(result){
				// alert('mail enviado correctamente');
				$('#success').html('Mail enviado correctamente');
				$('#error').html('');
				window.location.reload();
			},
			error: function(XMLHttpRequest, textStatus, errorThrown){
				// alert('mail NO enviado');
				$('#error').html('Mail NO enviado');
				$('#success').html('');
				on_error_session(XMLHttpRequest, textStatus, errorThrown);
			}
		});
	}
	function getSubUsers(){
		var poststr = '_token = <?php echo csrf_token() ?>';
		var url= "{{ url('/') }}";
		window.jQuery.ajax({
			type: "GET",
			url: url + '/getsubusers',
			data: poststr,
			dataType: 'text',
			success: function(result){
				$(".dvSubUsers").html(result);
			},
			error: function(XMLHttpRequest, textStatus, errorThrown){
				on_error_session(XMLHttpRequest, textStatus, errorThrown);
			}
		});
	}
	function seteoInicial(){
		$("#rol").val("");
		$("#apellido").val("");
		$("#nombre").val("");
		$("#email").val("");
		$("#pwd").val("");
		$("#pwd2").val("");
		getSubUsers();
	}
	jQuery(document).ready(function(){

    //  if (activeTab) {
	// 	console.log(activeTab)
    //      $('#' + activeTab).tab('show');
 	// 	console.log("AAAAAAAAAAAA")
    // }else{
	// 	$('#tab1').addClass('active');
	// 	$('#panel1').addClass('active');
	// 	console.log("BBBBBBB")

	// }
 		$.ajaxSetup({
			headers: {'X-CSRF-TOKEN': '<?php echo csrf_token() ?>'}
		});
		cadenaLimpia($('#nombre'), 30);
		cadenaLimpia($('#apellido'), 30);
		limpiarMail($('#email'));
		seteoInicial();

		$('#tab1').click(function() {
			$('#success').html('');
		});
    });
</script>

<div class="minHContainer bg-correo-very-light-grey px-5" >
	<div class="row d-flex justify-content-center pb-5" >
		<div class=" mb-5">                     
			<div class="panel panel-default">
				<div>
					<h3 class="mt-3" >Usuarios</h3>
				</div>
				<div class="panel-body">
					<div id="exTab1" >
						<ul class="nav nav-tabs my-3" id="list_tabs" role="tablist">	
						  	<li class="nav-item col-xs-3">
							  <a id="tab1" class="nav-link active" data-bs-toggle="tab" href="#panel1" role="tab">
							  <!-- <a id="tab1" class="nav-link" data-bs-toggle="tab" href="#panel1" role="tab"> -->
									Nuevo Usuario
								</a>
							</li>
						  	<li class="nav-item col-xs-3">
								<a id="tab2" class="nav-link" data-bs-toggle="tab" href="#panel2" role="tab">
									Mis Usuarios
								</a>
							</li>
						</ul>	
					</div>
					<div class="tab-content clearfix card card-body" style="border: none;">
						@include('common.error')
						@include('common.success')
						@include('common.warning')
						<div id="panel1" class="tab-pane fade show active" role="tabpanel">
						<!-- <div id="panel1" class="tab-pane fade show" role="tabpanel"> -->
							<div class="row">			
								<div class="col-md">
									<div class="form-group form-floating mb-3">
										<input type="text" name="nombre" id="nombre" class="form-control" maxlength="30" onkeypress="return permite(event, 'car')" placeholder="Nombre" required/>
										<label for="nombre">Nombre</label>
									</div>
								</div>
								<div class="col-md">
									<div class="form-group form-floating mb-3">
										<input type="text" name="apellido" id="apellido" class="form-control" maxlength="30" onkeypress="return permite(event, 'car')" placeholder="Apellido" required/>
										<label for="apellido">Apellido</label> 
									</div>
								</div>
							</div>									
							<div class="row justify-content-center">
								<div class="col-md">
									<div class="form-group form-floating mb-3">
										<select class="form-select" name="rol" id="rol" data-checkfield="true" required>
											<option value="" selected="selected">Seleccionar ...</option>
											@foreach ($roles as $rol)
												<option value="{{ $rol->id }}">{{ $rol->display_name }}</option>
											@endforeach
										</select>
										<label for="rol">Tipo de rol</label>
									</div>
								</div>
								<div class="col-md">
									<div class="form-group form-floating mb-3">
									<input type="email" name="email" id="email" class="form-control" maxlength="70" placeholder="Correo electrónico" required/>
									<label for="email">Correo electrónico</label>   
									</div>
								</div>
							</div>
							<div class="row justify-content-center">
								<div class="col-md">
									<div id="div-user-errors" class="d-none">
										<small id="small-user-errors" class="text-danger fw-semibold"></small>
									</div>
								</div>
								
								<div class="col-md-12 d-flex justify-content-center">
									<button type="button" class="btn btn-correo-primary" style="width: 124px;" onclick="guardarDatos();">Guardar</button>  
								</div>
							</div>
						</div>
						<div id="panel2" class="tab-pane fade show" role="tabpanel" style="max-height: 375px; overflow: auto;">		
							<div class="color">
								<div class="col-xs-12 dvSubUsers">
								</div>
							</div>
						</div>
						<div>
							<small id="error"  class="text-danger fw-semibold"></small>
							<small id="success"  class="text-success fw-semibold"></small>
						</div>
					</div>

				</div>
			</div>	
		</div>	
	</div>
</div>	
 
@include('mcr.footer2')
@include('modals_containers',['fade' => 'fade','size' => 'modal-lg'])
@endsection 
		
