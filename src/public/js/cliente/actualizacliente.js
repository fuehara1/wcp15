// const { extendWith } = require("lodash");

//20180524
document.addEventListener("DOMContentLoaded", function(event) {
	$.ajaxSetup({
	headers: {'X-CSRF-TOKEN': el_token}
	});
	//panel 1
	//setTimeout("blanqueoCampos_pan1();",1000);
	//blanqueoCampos_pan1();

	//panel 2
	setTimeout("blanqueoCampos_pan2();",1000);

	//panel 3
	setTimeout("blanqueoCampos_pan3();",1000);

	$('.pan1_name').mask('XXXXXXXXXXXXXXXXXXXXXXXXXXXXXX', {'translation': {
		X: {pattern: /[A-Za-z ÑñáéíóúÁÉÍÓÚ]/}
	  }
	});
	$('.pan1_lastname').mask('XXXXXXXXXXXXXXXXXXXXXXXXXXXXXX', {'translation': {
		X: {pattern: /[A-Za-z ÑñáéíóúÁÉÍÓÚ]/}
	  }
	});

	if ($('#apellido').val() != undefined){
		if ($("#tipo_documento").val() == "80"){
			$('#apellido').mask('XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX', {'translation': {
				X: {pattern: /[A-Za-z0-9 ÑñáéíóúÁÉÍÓÚ]/}
			  }
			});
		} else 	{
					$('#apellido').mask('XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX', {'translation': {
						X: {pattern: /[A-Za-z ÑñáéíóúÁÉÍÓÚ]/}
					  }
					});
				}
	}
	if ( ($("#telefono").val() != undefined) && ($("#telefono").val() != null) ){
		$('#telefono').mask('000000000000000');
	}

	$("#prov_adic").val(prov_adic);
	if(suc_adic!=""){
		cambioSucursales(suc_adic);
	}
	cambiarProvinciaModal();
	traerDomicilio();
	traerPickUp();
	traerColecta();
	mascaraDomicilios();

	novedadesPickup();
	novedadesColecta();

	if ( ($("#pickup-razon").val() == undefined) || ($("#pickup-razon").val() == "") ){
		$('#btnBajaDatosPickup').hide();
	}
	$("#suc_adic" ).on( "change", function() {

		var data1 = cambioSucursales( $(this).val());

	});
	// medidas frecuentes
	soloNumerosConLimite($('#largo'), 3);
    soloNumerosConLimite($('#ancho'), 3);
    soloNumerosConLimite($('#alto'), 3);
    cadenaLimpia($('#aliasMedidas'), 30);
	// domicilio remitente
    cadenaLimpia($('#remitente-razon'), 40);
	limpiarTextArea($('#remitente-observaciones'));
	cadenaLimpia($('#remitente-localidad'), 40);
	cadenaLimpia($('#remitente-calle'), 40);
	limpiarMail($('#remitente-mail'));

	// domicilio pickup
    cadenaLimpia($('#pickup-razon'), 40);
	limpiarTextArea($('#pickup-observaciones'));
	cadenaLimpia($('#pickup-localidad'), 40);
	cadenaLimpia($('#pickup-calle'), 40);
	limpiarMail($('#pickup-mail'));

	// datos facturacion
	limpiarTextArea($('#calle'));
	if($('#rubro').val() === '23'){
		$('.row-custom_rubro').removeClass('d-none');
		$('.row-custom_rubro').addClass('d-block');
	}
	$('#rubro').change(function() {
		$('#custom_rubro').val(null);
		const r = document.getElementById("custom_rubro");
	
		if($(this).val() === '23') {
			r.dataset.checkfield = "true";
			$('.row-custom_rubro').removeClass('d-none');
			$('.row-custom_rubro').addClass('d-block');
		} else {
			r.dataset.checkfield = "false";
			$('.row-custom_rubro').addClass('d-none');
			$('.row-custom_rubro').removeClass('d-block');
		}
	});




});
var latCenter;
var lngCenter;
function blanqueoCampos_pan1(){
	//$(".inputvacio").val("");
	//$(".inputreal").val("");
	$(".pan1_name").val("");
	$(".pan1_lastname").val("");
	$(".pan1_password").val("");
	//$(".inputvacio").hide();
	//$(".inputreal").show();
}
function blanqueoCampos_pan2(){
	$("#pan2_current-password").val("");
	$("#pan2_password").val("");
	$("#pan2_password_confirmation").val("");
}
function blanqueoCampos_pan3(){
	$("#password_pan3").val("");
}
function cleanPWDs(){
	$("#pan2_current-password").val("");
	$("#pan2_password").val("");
	$("#pan2_password_confirmation").val("");
}
function validaPassw(){

	var flagCurrentPass=valCamposNE($('#pan2_current-password'));
	var flagPass = valCamposNE($('#pan2_password'));
	var flagConfPass  = valCamposNE($('#pan2_password_confirmation')) ;

	//por si previamente habia cometido un error de validacion contraseña
	$('#mensajeErrorPass').addClass('d-none');
	$('#mensajeSuccessPass').addClass('d-none');

	if( !flagCurrentPass|| !flagPass || !flagConfPass){
		$('#mensajeErrorCamposPass').removeClass('d-none');
		$('#mensajeErrorCamposPass').html('*Campo Obligatorio');
		return;
	}
	// if ( (myTrim($("#pan2_current-password").val()) == "") || (myTrim($("#pan2_password").val()) == "") && (myTrim($("#pan2_password_confirmation").val()) == "") ){
	// 	alert2("Debe ingresar la contrase&ntilde;a actual y la nueva.","cleanPWDs();");
	// 	return;
	// }
	if ( myTrim($("#pan2_password").val()) != myTrim($("#pan2_password_confirmation").val()) ){
		// alert2("La nueva contrase&ntilde;a y la confirmaci&oacute;n de la misma deben coincidir.","cleanPWDs();");
		$('#mensajeErrorPass').removeClass('d-none');
		$('#mensajeErrorPass').html('* La nueva contrase&ntilde;a y la confirmaci&oacute;n de la misma deben coincidir');
		return;
	}
	if ( myTrim($("#pan2_current-password").val()) == myTrim($("#pan2_password_confirmation").val()) ){
		// alert2("La nueva contrase&ntilde;a debe ser distinta a la contrase&ntilde;a actual.","cleanPWDs();");
		$('#mensajeErrorPass').removeClass('d-none');
		$('#mensajeErrorPass').html('* La nueva contrase&ntilde;a debe ser distinta a la contrase&ntilde;a actual');
		return;
	}

	var poststr = '_token = ' + el_token;
		poststr += '&currentpassword=' + $("#pan2_current-password").val();
		poststr += '&password=' + $("#pan2_password").val();
		poststr += '&password_confirmation=' + $("#pan2_password_confirmation").val();
		window.jQuery.ajax({
		type: "POST",
		url: la_url + '/admin/user/credentials',
		data: poststr,
		dataType: 'json',
		success: function(result){
			var mensaje = "";
			if (result == undefined || result.msg == undefined){
				mensaje = "Hubo un error, intentelo nuevamente.";
				$('#mensajeErrorPass').removeClass('d-none');
				$('#mensajeErrorPass').html(mensaje);

			}
			else{
				mensaje = result.msg;
				$('#mensajeSuccessPass').removeClass('d-none');
				$('#mensajeSuccessPass').html(mensaje);
			}


			// alert2(mensaje,"cleanPWDs();");
		},
		error: function(XMLHttpRequest, textStatus, errorThrown){
			on_error_session(XMLHttpRequest, textStatus, errorThrown);
		},
		dataFilter: function (data, type) { return data; }
		});

}
function validaDatos(){
	var msg = "";
	$('#mensajeErrorNomApe').addClass('d-none');
	$('#mensajeSuccessNomApe').addClass('d-none');

	if (myTrim($(".pan1_name").val()) == ""){
		msg += "Nombre<br>";
		$(".pan1_name").addClass('border border-danger');
	}
	if (myTrim($(".pan1_lastname").val()) == ""){
		msg += "Apellido<br>";
		$(".pan1_lastname").addClass('border border-danger');
	}
	if (myTrim($(".pan1_password").val()) == ""){
		msg += "Contrase&ntilde;a<br>";
		$(".pan1_password").addClass('border border-danger');
	}

	if (msg != ""){
		// alert2("Verifique los campos requeridos:<br>" + msg);
		$('#mensajeErrorNomApe').removeClass('d-none');
		$('#mensajeErrorNomApe').html('*Campo obligatorio.');

		return;
	} else 	{

		var poststr = '_token = ' + el_token;
		poststr += '&name=' + $(".pan1_name").val();
		poststr += '&lastname=' + $(".pan1_lastname").val();
		poststr += '&pwd=' + $(".pan1_password").val();
		window.jQuery.ajax({
		type: "POST",
		url: la_url + '/admin/user/datos',
		data: poststr,
		dataType: 'json',
		success: function(result){
				var mensaje = "";
				if (result == undefined || result.msg == undefined){
					mensaje = "Hubo un error, intentelo nuevamente.";
					$('#mensajeErrorNomApe').removeClass('d-none');
					$('#mensajeErrorNomApe').html(mensaje);
				}
				else if(result.error == 0){
					mensaje = result.msg;
					$('#mensajeSuccessNomApe').removeClass('d-none');
					$('#mensajeSuccessNomApe').html(mensaje);					
				}else{
					mensaje = result.msg;
					$('#mensajeErrorNomApe').removeClass('d-none');
					$('#mensajeErrorNomApe').html(mensaje);
				}

				// alert2(mensaje,"$('.pan1_password').val('');");
		},
		error: function(XMLHttpRequest, textStatus, errorThrown){
				on_error_session(XMLHttpRequest, textStatus, errorThrown);
		},
		dataFilter: function (data, type) { return data; }
		});

	}
}
function validarDatosReqAfip(){
	var datosreqafip = "apellido,email,calle,telefono,password_pan3";
	var datoslabelafip = $("#aperazon").val() + ",Email,Calle,Telefono,Contrase&ntilde;a";
	var mensaje = "";
	var vdatos = datosreqafip.split(",");
	var vdatoslabel = datoslabelafip.split(",");
	for (var i=0;i<vdatos.length;i++){
		if (myTrim($("#"+vdatos[i]).val()) == ""){
			mensaje += vdatoslabel[i] + "<br>";
		}
	}
	return mensaje;
}
function actualizarDatos(){

	var mensaje = validarDatosReqAfip();

	var flagEmail  = valCamposNE($('#email'));
	var flagProvincia  = valCamposNE($('#provincia'));
	var flagRubro  = valCamposNE($('#rubro'));
	var flagLocalidad  = valCamposNE($('#localidad'));
	var flagCalle  = valCamposNE($('#calle'));
	var flagCP  = valCamposNE($('#user-destino-cp'));
	var flagPass = valCamposNE($('#password_pan3'));

	$('#mensajeErrorDatosFacturacion').addClass('d-none');
	$('#mensajeSuccessDatosFacturacion').addClass('d-none');

	if( !flagEmail || !flagProvincia || !flagRubro || !flagCalle || !flagCP || !flagPass || !flagLocalidad){
		$('#mensajeErrorDatosFacturacion').removeClass('d-none');
		$('#mensajeErrorDatosFacturacion').html('*Campo Obligatorio');
		return false;
	}
	if (validarMail() == false){
		mensaje += "* Debés ingresar un Email valido<br>";
	}

	if (mensaje != ""){
		$('#mensajeErrorDatosFacturacion').removeClass('d-none');
		$('#mensajeErrorDatosFacturacion').html(mensaje);
		return false;
	} else 	{
		// /***** valida cp *****/
		var combinatoria = $("#provincia").val() + "-" + $("#user-destino-cp").val();

		var poststr = '_token=' + token;
		poststr += '&prov=' + $("#provincia").val();
		poststr += '&cp='   + $("#user-destino-cp").val();
	
		// loading();
		window.jQuery.ajax({
			type: "POST",
			url: la_url + '/checkcp',
			data: poststr,
			dataType: 'json',
			success: function(result){
	
				// unloading();
				var mensaje = "";
				if (result == undefined || result.msg == undefined){
					mensaje = "Hubo un error, intentalo nuevamente.";
					$('#mensajeErrorDatosFacturacion').removeClass('d-none');
					$('#mensajeErrorDatosFacturacion').html(mensaje);
					return 0;
				}
	
				mensaje = result.msg;
	
				if (result.error == 1){
					// alert2("El c&oacute;digo postal no corresponde con la provincia seleccionada .", "$('#cp').val('')");
					$("#user-destino-cp").addClass('border border-danger');
					$("#provincia").addClass('border border-danger');
	
					$('#mensajeErrorDatosFacturacion').removeClass('d-none');
					$('#mensajeErrorDatosFacturacion').html('El c&oacute;digo postal no corresponde con la provincia seleccionada .');
	
					return 0;
				}
				if (result.error == "0"){
					hashcps[combinatoria] = "OK";
					$("#user-destino-cp").removeClass('border border-danger');
					$("#provincia").removeClass('border border-danger');
					$('#mensajeErrorCPDatosFacturacion').addClass('d-none');

					// valido bien cp, ahora subo a la bd
					var poststr  = '_token = ' + el_token;
					poststr += '&apellido=' + $("#apellido").val();
					poststr += '&provincia=' + $("#provincia").val();
					poststr += '&localidad=' + $("#localidad").val();
					poststr += '&email=' + $("#email").val();
					poststr += '&calle=' + $("#calle").val();
					poststr += '&altura=' + '';
					poststr += '&piso=' + '';
					poststr += '&departamento=' + '';
					poststr += '&rubro=' + $("#rubro").val();
					poststr += '&custom_rubro=' + $("#custom_rubro").val();
					poststr += '&cp=' + $("#user-destino-cp").val();
					poststr += '&telefono=' + $("#telefono").val();
					poststr += '&pwd=' + $("#password_pan3").val();
					// loading();
		
					window.jQuery.ajax({
						type: "POST",
						url: la_url + '/actualizainfocliente',
						data: poststr,
						dataType: 'json',
						success: function(result){
		
							// unloading();
							var mensaje = "";
							if (result == undefined || result.msg == undefined){
								mensaje = "Ocurrio un problema, intentelo nuevamente.";
								$('#mensajeErrorDatosFacturacion').removeClass('d-none');
								$('#mensajeErrorDatosFacturacion').html(mensaje);
							}else{
								mensaje = result.msg;
								$('#mensajeSuccessDatosFacturacion').removeClass('d-none');
								$('#mensajeSuccessDatosFacturacion').html(mensaje);
							}
		
							if ( (result != undefined) && (result.error != undefined) && (result.error == "0") )
							$("#password_pan3").val("");
						},
						error: function(XMLHttpRequest, textStatus, errorThrown){
							// unloading();
							$('#mensajeErrorDatosFacturacion').removeClass('d-none');
							$('#mensajeErrorDatosFacturacion').html("Hubo un error, intentelo nuevamente.");
						},
						dataFilter: function (data, type) { return data; }
					});



				}
	
			},
			error: function(XMLHttpRequest, textStatus, errorThrown){
				// unloading();
				on_error_session(XMLHttpRequest, textStatus, errorThrown);
				return 0;
			},
			dataFilter: function (data, type) { return data; }
		});

		// /***** fin valida cp *****/




	}
}


function domicilioDatos(){
	if(ValidarCamposVaciosDomicilioRemitente() && checkReq_remitente()){
	confirm2("¿Deseás actualizar tu domicilio remitente?", "domDatos();",null, {lblTitle:'Actualizar domicilio'});
	}
}



function pickUpDesactivar(){

	document.getElementById( "pickup-activo" ).checked = false;

	pickUpDatos("BAJA");

}

function colectaDesactivar(){
	document.getElementById("colecta-activo" ).checked = false;
	colectaDatos("BAJA");
}


function pickUpDatos(accion){

	//if( document.getElementById( "pickup-activo" ).checked == false){
	if (accion == "BAJA"){
		// console.log("test")
		confirm2("<br>¿Deseás desactivar tu domicilio de pickup?", "pickUpActualizaDatosBaja();",null,{ lblAceptar: 'Confirmar', lblCancelar: 'Atrás', lblTitle:'Desactivar pickup' });
		document.getElementById( "pickup-activo" ).checked = true;
	}else{
		pickUpActualizaDatos("");
	}
}

function colectaDatos(accion){
	if (accion == "BAJA"){
		// console.log("test baja colecta")
		confirm2("<br>¿Deseás desactivar tu domicilio de colecta?", "colectaActualizaDatosBaja();",null,{ lblAceptar: 'Confirmar', lblCancelar: 'Atrás', lblTitle:'Desactivar colecta' });
		document.getElementById("colecta-activo" ).checked = true;
	}else{
		colectaActualizaDatos("");
	}
}

function colectaActualizaDatosBaja(){
	colectaActualizaDatos("BAJA");
}

function colectaActualizaDatos(accion) {

	if(( !ValidarCamposVaciosDomicilioColecta() || !checkReq_colecta()) && accion != "BAJA")
		return;

	var mensaje = "";

	var colecta_razon  		 	  = $("#colecta-razon").val();
	var colecta_provincia  		  = $("#colecta-provincia").val();
	var colecta_localidad  		  = $("#colecta-localidad").val();
	var colecta_calle      		  = $("#colecta-calle").val();
	var colecta_altura     		  = ' ';
	var colecta_piso       		  = '';
	var colecta_dto        		  = '';
	var colecta_observ     		  = $("#colecta-observaciones").val();
	var colecta_cp    	   		  = $("#colecta-cp").val();
	var colecta_cod_area   		  = '';
	var colecta_telefono   		  = '';
	var colecta_cod_area_celular  = '';
	var colecta_celular    	      = $("#colecta-celular").val();
	var colecta_mail    	      = $("#colecta-mail").val();
	var colecta_dias    	      = $("#colecta-dias").val();
	var colecta_horario    	      = $("#colecta-horario").val();
	var colecta_activo    	      = 0;

	if (document.getElementById("colecta-activo").checked == true) {
		colecta_activo = 1;
	}

	if (myTrim(colecta_mail) != "") {
		if (validarMail('colecta-mail') == false)
			mensaje += "Debés ingresar un correo electrónico válido para Domicilio Colecta<br/>";
	}

	if (mensaje != "") {
		alert2("Verifique los campos requeridos:<br>" + mensaje);
		return;
	} else {
		var poststr  = '_token=' + el_token;
			poststr += '&razon=' + colecta_razon;
			poststr += '&provincia=' + colecta_provincia;
			poststr += '&localidad=' + colecta_localidad;
			poststr += '&calle=' + colecta_calle;
			poststr += '&altura=' + colecta_altura;
			poststr += '&piso=' + colecta_piso;
			poststr += '&dto=' + colecta_dto;
			poststr += '&observ=' + colecta_observ;
			poststr += '&cp=' + colecta_cp;
			poststr += '&cod_area=' + colecta_cod_area;
			poststr += '&telefono=' + colecta_telefono;
			poststr += '&cod_area_celular=' + colecta_cod_area_celular;
			poststr += '&celular=' + colecta_celular;
			poststr += '&mail=' + colecta_mail;
			poststr += '&dias=' + colecta_dias;
			poststr += '&horario=' + colecta_horario;
			poststr += '&activo=' + colecta_activo;
			poststr += '&accion=' + accion;
			poststr += '&tipo=3';

			// console.log("actualiza colecta: ", poststr);

		window.jQuery.ajax({
			type: "POST",
			url: la_url + '/datos-colecta',
			data: poststr,
			dataType: 'json',
			success: function(result) {
				var mensaje = "";
				if (result == undefined || result.msg == undefined)
					mensaje = "Ocurrió un problema, intentelo nuevamente.";
				else
					mensaje = result.msg;

				if (accion != "BAJA") {
					if (colecta_activo == 1) {
						alert2(mensaje, null, { lblTitle: 'Actualizar Colecta' });
					} else {
						alert2(mensaje, null, { lblTitle: 'Activar Colecta' });
					}
				} else {
					alert2(mensaje, null, { lblTitle: 'Cancelar Colecta' });
				}
			},
			error: function(XMLHttpRequest, textStatus, errorThrown) {
				// console.log(textStatus);
				// console.log(XMLHttpRequest);
				// console.log(errorThrown);
				alert2("Hubo un error, intentelo nuevamente.");
			},
			dataFilter: function (data, type) { return data; }
		});
	}
}


function pickUpActualizaDatosBaja(){
	pickUpActualizaDatos("BAJA");
}
function pickUpActualizaDatos(accion){

	if(( !ValidarCamposVaciosDomicilioPickup() || !checkReq_pickup()) && accion!="BAJA")
		return; 

	
	var mensaje = "";

	var pickup_razon  		 	 = $("#pickup-razon").val();
	var pickup_provincia  		 = $("#pickup-provincia").val();
	var pickup_localidad  		 = $("#pickup-localidad").val();
	var pickup_calle      		 = $("#pickup-calle").val();
	var pickup_altura     		 = ' ';
	var pickup_piso       		 = '';
	var pickup_dto        		 = '';
	var pickup_observ     		 = $("#pickup-observaciones").val();
	var pickup_cp    	   		 = $("#pickup-cp").val();
	var pickup_cod_area   		 = '';
	var pickup_telefono   		 = '';
	var pickup_cod_area_celular  = '';
	var pickup_celular    	     = $("#pickup-celular").val();
	var pickup_mail    	    	 = $("#pickup-mail").val();
	var pickup_dias    	    	 = $("#pickup-dias").val();
	var pickup_horario    	     = $("#pickup-horario").val();
	var pickup_activo    	     = 0;

	if( document.getElementById( "pickup-activo" ).checked == true){
		pickup_activo = 1;
	}

	if ( myTrim(pickup_mail) != ""){
		if ( validarMail('pickup-mail') == false )
		mensaje += "Debés ingresar un Email para Domicilio Remitente valido<br/>";
	}

	if (mensaje != ""){
		alert2("Verifique los campos requeridos:<br>" + mensaje);
		return;
	} else 	{
		var poststr  = '_token = ' + el_token;
			poststr += '&razon=' + pickup_razon;
			poststr += '&provincia=' + pickup_provincia;
			poststr += '&localidad=' + pickup_localidad;
			poststr += '&calle=' + pickup_calle;
			poststr += '&altura=' + pickup_altura;
			poststr += '&piso=' + pickup_piso;
			poststr += '&dto=' + pickup_dto;
			poststr += '&observ=' + pickup_observ;
			poststr += '&cp=' + pickup_cp;
			poststr += '&cod_area=' + pickup_cod_area;
			poststr += '&telefono=' + pickup_telefono;
			poststr += '&cod_area_celular=' + pickup_cod_area_celular;
			poststr += '&celular=' + pickup_celular;
			poststr += '&mail=' + pickup_mail;
			poststr += '&dias=' + pickup_dias;
			poststr += '&horario=' + pickup_horario;
			poststr += '&activo=' + pickup_activo;
			poststr += '&accion=' + accion;

			// loading();
			// console.log("datos actualizar pickup:", poststr);

			window.jQuery.ajax({
				type: "POST",
				url: la_url + '/datos-pickup',
				data: poststr,
				dataType: 'json',
				success: function(result){
					// unloading();
					var mensaje = "";
					if (result == undefined || result.msg == undefined)
						mensaje = "Ocurrio un problema, intentelo nuevamente.";
					else {
						mensaje = result.msg;
					}
					if(accion!="BAJA"){
						if(pickup_activo == 1){
							alert2(mensaje, null, {lblTitle:'Actualizar Pickup'});
						}else{
							alert2(mensaje, null, {lblTitle:'Activar Pickup'});
						}
					}else{
						alert2(mensaje, null, {lblTitle:'Cancelar Pickup'});

					}

				},
				error: function(XMLHttpRequest, textStatus, errorThrown){
					// unloading();
					// console.log(textStatus);
					// console.log(XMLHttpRequest);

					// console.log(errorThrown);

					alert2("Hubo un error, intentelo nuevamente.");
				},
				dataFilter: function (data, type) { return data; }
			});
	}
}

function domDatos(){

	if(!checkReq_remitente())
		return;

	$('#mensajeErrorDomicilioRemitente').addClass('d-none');
	$('#mensajeSuccessDomicilioRemitente').addClass('d-none');

	var mensaje = "";

	var rem_razon  		 	 = $("#remitente-razon").val();
	var rem_provincia  		 = $("#remitente-provincia").val();
	var rem_localidad  		 = $("#remitente-localidad").val();
	var rem_calle      		 = $("#remitente-calle").val();
	var rem_observ     		 = $("#remitente-observaciones").val();
	var rem_cp    	   		 = $("#remitente-cp").val();
	var rem_celular    	     = $("#remitente-celular").val();
	var rem_mail    	     = $("#remitente-mail").val();

	if ( myTrim(rem_mail) != ""){
		if ( validarMail('remitente-mail') == false )
		mensaje += "Debés ingresar un Email para Domicilio Remitente valido<br/>";
	}

	if (mensaje != ""){
		$('#mensajeErrorDomicilioRemitente').removeClass('d-none');
		$('#mensajeErrorDomicilioRemitente').html("Verifique los campos requeridos:<br>" + mensaje);
		return;
	} else 	{
		var poststr  = '_token = ' + el_token;
			poststr += '&razon=' + rem_razon;
			poststr += '&provincia=' + rem_provincia;
			poststr += '&localidad=' + rem_localidad;
			poststr += '&calle=' + rem_calle;
			// cambio por strings vacios porque ahora la calle es el domicilio
			poststr += '&altura=' + '';
			poststr += '&piso=' + '';
			poststr += '&dto=' + '';
			poststr += '&observ=' + rem_observ;
			poststr += '&cp=' + rem_cp;
			poststr += '&cod_area=' + '';
			poststr += '&telefono=' + '';
			poststr += '&cod_area_celular=' + '';
			poststr += '&celular=' + rem_celular;
			poststr += '&mail=' + rem_mail;

			// loading();

			window.jQuery.ajax({
				type: "POST",
				url: la_url + '/datos-domicilio',
				data: poststr,
				dataType: 'json',
				success: function(result){
					// unloading();
					var mensaje = "";
					if (result == undefined || result.msg == undefined){
						mensaje = "Ocurrio un problema, intentelo nuevamente.";
						// $('#mensajeErrorDomicilioRemitente').removeClass('d-none');
						// $('#mensajeErrorDomicilioRemitente').html(mensaje);
					}else {
						mensaje = result.msg;
						// console.log(result);
						
						// if(result.error == 1){
						// 	$('#mensajeErrorDomicilioRemitente').removeClass('d-none');
						// 	$('#mensajeErrorDomicilioRemitente').html(mensaje);
						// }else{
						// 	$('#mensajeSuccessDomicilioRemitente').removeClass('d-none');
						// 	$('#mensajeSuccessDomicilioRemitente').html(mensaje);
						// }
					}
					alert2(mensaje,null, {lblTitle:''});
					//location.reload();

				},
				error: function(XMLHttpRequest, textStatus, errorThrown){
					// unloading();
					// $('#mensajeErrorDomicilioRemitente').removeClass('d-none');
					// $('#mensajeErrorDomicilioRemitente').html("Hubo un error, intentelo nuevamente.");
					alert2("Hubo un error, intentelo nuevamente.");

				},
				dataFilter: function (data, type) { return data; }
			});
	}
}

function traerDomicilio(){

	var mensaje = "";

	// loading();

	window.jQuery.ajax({
		type: "GET",
		url: la_url + '/traer-domicilio',
		//data: poststr,
		dataType: 'json',
		success: function(result){
			// unloading();
			var mensaje = "";
			if (result == undefined || result.msg == undefined){
				mensaje = "Ocurrio un problema, intentelo nuevamente.";
			}else{

				// console.log(result.msg);

				$("#remitente-razon").val(result.msg.RAZONSOCIAL);
				$("#remitente-provincia").val(result.msg.PROVINCIA);
				$("#remitente-localidad").val(result.msg.LOCALIDAD);
				result.msg.ALTURA == null || result.msg.ALTURA == '' ? $("#remitente-calle").val(result.msg.CALLE):$("#remitente-calle").val(result.msg.CALLE +' '+ result.msg.ALTURA +' '+ result.msg.PISO +' '+ result.msg.DEPARTAMENTO);
				$("#remitente-piso").val(result.msg.PISO);
				$("#remitente-departamento").val(result.msg.DEPARTAMENTO);
				$("#remitente-observaciones").val(result.msg.OBSERVACIONES);
				$("#remitente-cp").val(result.msg.CP);
				result.msg.COD_AREA_CELULAR == null || result.msg.COD_AREA_CELULAR == '' ? $("#remitente-celular").val(result.msg.CELULAR):$("#remitente-celular").val(result.msg.COD_AREA_CELULAR +result.msg.CELULAR);
				$("#remitente-mail").val(result.msg.EMAIL);

				botonActualizarRemitente();
			}
		},
		error: function(XMLHttpRequest, textStatus, errorThrown){
			// unloading();
			$('#mensajeErrorDomicilioRemitente').removeClass('d-none');
			$('#mensajeErrorDomicilioRemitente').html("Hubo un error, intentelo nuevamente.");
		},
		dataFilter: function (data, type) { return data; }
	});
}

function mascaraDomicilios(){

		//PickUp
		$('#pickup-piso').mask('AAA');
		$('#pickup-departamento').mask('AAA');
		$('#pickup-cp').mask('0000');
		$('#pickup-celular').mask('00000000000000');

		//Remitente
		$('#remitente-piso').mask('AAA');
		$('#remitente-departamento').mask('AAA');
		$('#remitente-cp').mask('0000');
		$('#remitente-celular').mask('00000000000000');

		$.fn.extend({
			valorPrimitiva: function(){
				var valor;
				valor = this.val().replace(/\./g,''); //el orden importa, este va primero.
				valor = valor.replace(',','.');
				valor = valor.replace(/-/g,'');
				valor = valor.replace(/ /g,'');
				return valor;
			}
		});
}

function checkCpRemitente(){
	if ( ($("#remitente-cp").val() != "") && ($("#remitente-cp").val().length != 4 ) ){
		$("#remitente-cp").addClass('border border-danger');

		$('#mensajeErrorCPRemitente').removeClass('d-none');
		$('#mensajeErrorCPRemitente').html('C&oacute;digo postal de remitente no v&aacute;lido.');
		return;
	}else{
		$("#remitente-cp").removeClass('border border-danger');
		$('#mensajeErrorCPRemitente').addClass('d-none');
	}
}


function checkCpPickUp(){
	if ( ($("#pickup-cp").val() != "") && ($("#pickup-cp").val().length != 4 ) ){
		$("#pickup-cp").addClass('border border-danger');

		$('#mensajeErrorCPPickup').removeClass('d-none');
		$('#mensajeErrorCPPickup').html('C&oacute;digo postal de remitente no v&aacute;lido.');
		return;
	}else{
		$("#pickup-cp").removeClass('border border-danger');
		$('#mensajeErrorCPPickup').addClass('d-none');
	}
}

function checkCpColecta(){
	if ( ($("#colecta-cp").val() != "") && ($("#colecta-cp").val().length != 4 ) ){
		$("#colecta-cp").addClass('border border-danger');

		$('#mensajeErrorCPColecta').removeClass('d-none');
		$('#mensajeErrorCPColecta').html('C&oacute;digo postal de remitente no v&aacute;lido.');
		return;
	}else{
		$("#colecta-cp").removeClass('border border-danger');
		$('#mensajeErrorCPColecta').addClass('d-none');
	}
}


function botonActualizarRemitente(){
	var remitente_localidad  		 = $("#remitente-localidad").val();
	var remitente_calle      		 = $("#remitente-calle").val();

	if( remitente_localidad != '' && remitente_calle != '' ){
		$("#panel5 #btnActDatosDomicilio").text('Actualizar'); //ES UNA MODIFICACION
	}else{
		$("#panel5 #btnBajaDatosDomicilio").hide(); //ES UNA ALTA
	}
}

function botonActualizarColecta() {
	var colecta_localidad = $("#colecta-localidad").val();
	var colecta_calle     = $("#colecta-calle").val();

	if (colecta_localidad != '' && colecta_calle != '') {
		$("#btnActDatosColecta").text('Actualizar');
	} else {
		$("#btnBajaDatosColecta").hide();
	}
}

function botonActualizarPickup(){
	var pickup_localidad  		 = $("#pickup-localidad").val();
	var pickup_calle      		 = $("#pickup-calle").val();
	var pickup_altura     		 = '';


	if( pickup_localidad != '' && pickup_calle != '' ){
		$("#panel5 #btnActDatosPickup").text('Actualizar'); //ES UNA MODIFICACION
	}else{
		$("#panel5 #btnBajaDatosPickup").hide(); //ES UNA ALTA
	}

}

function novedadesColecta() {
	$("#rowInfoColecta").css('display','');
	let mensaje = "";

	$.ajax({
		type: "GET",
		url: la_url + '/novedades-colecta?tipo=3',
		dataType: 'json',
		success: function(result) {
			if (!result || result.msg === undefined) {
				mensaje = "Ocurrió un problema, intentelo nuevamente.";
				$(".mensaje-colecta").text(mensaje).css("color", "red");
				return;
			}

			const estado = result.msg.trim();
			const estaActivo = result.activo == "1";

			const campos = "#colecta-razon, #colecta-provincia, #colecta-localidad, #colecta-calle, #colecta-observaciones, #colecta-cp, #colecta-celular, #colecta-mail, #colecta-activo, #colecta-dias, #colecta-horario";

			if (estado === 'ACE' && estaActivo) {
				$(".mensaje-colecta").text('Su solicitud de colecta fue aceptada.').css("color", "green");
				$(campos).attr('disabled', false);
				$("#btnActDatosColecta").css('display', 'inline');
				$("#btnBajaDatosColecta").css('display', 'inline');

			} else if (estado === 'CAN' && estaActivo) {
				$(".mensaje-colecta").text('Tiene una dirección de colecta cancelada.').css("color", "gray");
				$(campos).attr('disabled', false);
				$("#btnActDatosColecta").css('display', 'inline');
				$("#btnBajaDatosColecta").css('display', 'inline');

			} else if (estado === 'REC' && estaActivo) {
				$(".mensaje-colecta").text('Tu solicitud de colecta fue rechazada.').css("color", "orange");
				$(campos).attr('disabled', false);
				$("#btnActDatosColecta").css('display', 'inline');
				$("#btnBajaDatosColecta").css('display', 'inline');

			} else if (estado === 'REG' && estaActivo) {
				$(".mensaje-colecta").text('Tu solicitud de colecta está siendo evaluada.').css("color", "orange");
				$(campos).attr('disabled', true);
				$("#btnActDatosColecta").css('display', 'none');
				$("#btnBajaDatosColecta").css('display', 'none');

			} else {
				$(".mensaje-colecta").text('');
				$(campos).attr('disabled', false);
				$("#btnActDatosColecta").css('display', 'inline');
				$("#btnBajaDatosColecta").css('display', 'none');
				$("#rowInfoColecta").css('display', 'none');

				if (estado === 'BAJ') {
					$(".mensaje-colecta").text('La dirección de colecta se encuentra desactivada.').css("color", "gray");
					$("#btnActDatosColecta").text('Activar Colecta');
					$("#rowInfoColecta").css('display', '');
				}
			}
		},
		error: function() {
			alert2("Hubo un error al consultar el estado de domicilio de colecta.");
			const campos = "#colecta-razon, #colecta-provincia, #colecta-localidad, #colecta-calle, #colecta-observaciones, #colecta-cp, #colecta-celular, #colecta-mail, #colecta-activo, #colecta-dias, #colecta-horario";
			$(campos).attr('disabled', 'disabled');
			$("#btnActDatosColecta").css('display', 'none');
			$("#btnBajaDatosColecta").css('display', 'none');
		},
		dataFilter: function (data, type) { return data; }
	});
}


function novedadesPickup(){
	$("#panel5 #rowInfoPickUp").css('display',''); //FILA INICIAL DONDE SE MUESTRA EL TEXTO RECIBIDO POR LA NOVEDADES DE PICKUP
	var mensaje = "";
	// loading();
	window.jQuery.ajax({
		type: "GET",
		url: la_url + '/novedades-pickup',
		dataType: 'json',
		success: function(result){
			// unloading();
			if (result == undefined || result.msg == undefined){
				mensaje = "Ocurrio un problema, intentelo nuevamente.";
			}else{
					//var estaActivo = document.getElementById( "pickup-activo").checked;
					var estaActivo = result.activo;
				if(result.msg == 'ACE' && estaActivo == "1"){

					$('.mensaje-pickup').text('Su solicitud de pickup fue aceptada.');
					$("#pickup-razon").attr('disabled',false);
					$("#pickup-provincia").attr('disabled',false);
					$("#pickup-localidad").attr('disabled',false);
					$("#pickup-calle").attr('disabled',false);
					$("#pickup-observaciones").attr('disabled',false);
					$("#pickup-cp").attr('disabled',false);
					$("#pickup-celular").attr('disabled',false);
					$("#pickup-mail").attr('disabled',false);
					$("#pickup-activo").attr('disabled',false);
					$("#pickup-dias").attr('disabled',false);
					$("#pickup-horario").attr('disabled',false);
					$("#panel5 #btnActDatosPickup").css('display','inline');
					$("#panel5 #btnBajaDatosPickup").css('display','inline');

				}else if(result.msg == 'CAN' && estaActivo == "1"){
					$('.mensaje-pickup').text('Tiene una dirección de pickup cancelada.');
					$("#pickup-razon").attr('disabled',false);
					$("#pickup-provincia").attr('disabled',false);
					$("#pickup-localidad").attr('disabled',false);
					$("#pickup-calle").attr('disabled',false);
					$("#pickup-observaciones").attr('disabled',false);
					$("#pickup-cp").attr('disabled',false);
					$("#pickup-celular").attr('disabled',false);
					$("#pickup-mail").attr('disabled',false);
					$("#pickup-activo").attr('disabled',false);
					$("#pickup-dias").attr('disabled',false);
					$("#pickup-horario").attr('disabled',false);
					$("#panel5 #btnActDatosPickup").css('display','inline');
					$("#panel5 #btnBajaDatosPickup").css('display','inline');

				}else if(result.msg == 'REC' && estaActivo == "1"){
					$('.mensaje-pickup').text('Tu solicitud de pickup fue rechazada. Tu domicilio no se encuentra dentro de la zona de retiro. Disculpa las molestias.');
					$("#pickup-razon").attr('disabled',false);
					$("#pickup-provincia").attr('disabled',false);
					$("#pickup-localidad").attr('disabled',false);
					$("#pickup-calle").attr('disabled',false);
					// $("#pickup-altura").attr('disabled',false);
					// $("#pickup-piso").attr('disabled',false);
					// $("#pickup-departamento").attr('disabled',false);
					$("#pickup-observaciones").attr('disabled',false);
					$("#pickup-cp").attr('disabled',false);
					// $("#pickup-cod_area").attr('disabled',false);
					// $("#pickup-telefono").attr('disabled',false);
					// $("#pickup-cod_area_celular").attr('disabled',false);
					$("#pickup-celular").attr('disabled',false);
					$("#pickup-mail").attr('disabled',false);
					$("#pickup-activo").attr('disabled',false);
					$("#pickup-dias").attr('disabled',false);
					$("#pickup-horario").attr('disabled',false);
					$("#panel5 #btnActDatosPickup").css('display','inline');
					$("#panel5 #btnBajaDatosPickup").css('display','inline');

				}else if(result.msg == 'REG' && estaActivo == "1"){

					$('.mensaje-pickup').text('Tu solicitud de pickup está siendo evaluada por áreas operativas.');
					$("#pickup-razon").attr('disabled','disabled');
					$("#pickup-provincia").attr('disabled','disabled');
					$("#pickup-localidad").attr('disabled','disabled');
					$("#pickup-calle").attr('disabled','disabled');
					$("#pickup-observaciones").attr('disabled','disabled');
					$("#pickup-cp").attr('disabled','disabled');
					$("#pickup-celular").attr('disabled','disabled');
					$("#pickup-mail").attr('disabled','disabled');
					$("#pickup-activo").attr('disabled','disabled');
					$("#pickup-dias").attr('disabled','disabled');
					$("#pickup-horario").attr('disabled','disabled');
					$("#panel5 #btnActDatosPickup").css('display','none');
					$("#panel5 #btnBajaDatosPickup").css('display','none');

				}else{

					$('.mensaje-pickup').text('');
					$("#pickup-razon").attr('disabled',false);
					$("#pickup-provincia").attr('disabled',false);
					$("#pickup-localidad").attr('disabled',false);
					$("#pickup-calle").attr('disabled',false);
					$("#pickup-observaciones").attr('disabled',false);
					$("#pickup-cp").attr('disabled',false);
					$("#pickup-celular").attr('disabled',false);
					$("#pickup-mail").attr('disabled',false);
					$("#pickup-activo").attr('disabled',false);
					$("#pickup-dias").attr('disabled',false);
					$("#pickup-horario").attr('disabled',false);
					$("#panel5 #btnActDatosPickup").css('display','inline');
					$("#panel5 #btnBajaDatosPickup").css('display','none');
					$("#panel5 #rowInfoPickUp").css('display','none');

					if(result.msg == 'BAJ'){
						$('.mensaje-pickup').text('La dirección de pickup se encuentra desactivada.');
						$("#panel5 #btnActDatosPickup").text('Activar PickUp');
						$("#panel5 #rowInfoPickUp").css('display','');
					}
				}
			}
		},
		error: function(XMLHttpRequest, textStatus, errorThrown){
				// unloading();

				alert2("Hubo un error, al consultar el estado de domicilio pickup.");
				$("#pickup-razon").attr('disabled','disabled');
				$("#pickup-provincia").attr('disabled','disabled');
				$("#pickup-localidad").attr('disabled','disabled');
				$("#pickup-calle").attr('disabled','disabled');
				$("#pickup-observaciones").attr('disabled','disabled');
				$("#pickup-cp").attr('disabled','disabled');
				$("#pickup-celular").attr('disabled','disabled');
				$("#pickup-mail").attr('disabled','disabled');
				$("#pickup-activo").attr('disabled','disabled');
				$("#pickup-dias").attr('disabled','disabled');
				$("#pickup-horario").attr('disabled','disabled');
				$("#panel5 #btnActDatosPickup").css('display','none');
				$("#panel5 #btnBajaDatosPickup").css('display','none');
		},
		dataFilter: function (data, type) { return data; }
	});

}

function domicilioBaja(){

	confirm2("¿Deseás dar de baja tu domicilio? Quedará tu dirección de facturación como remitente.","domBaja();",null,{lblTitle:'Cancelar domicilio'} );

}

function diasPickup(){

	var mensaje = "";
	// loading();

	window.jQuery.ajax({
		type: "GET",
		url: la_url + '/dias-pickup',
		//data: poststr,
		dataType: 'json',
		success: function(result){
			// unloading();
			var mensaje = "";
			if (result == undefined || result.msg == undefined){
				mensaje = "Ocurrio un problema, intentelo nuevamente.";
			}else{
				//console.log();


			}
		},
		error: function(XMLHttpRequest, textStatus, errorThrown){
			// unloading();
			alert2("Hubo un error, intentelo nuevamente.");
		},
		dataFilter: function (data, type) { return data; }
	});
}

function horariosPickup(){
	var mensaje = "";
	// loading();

	window.jQuery.ajax({
		type: "GET",
		url: la_url + '/horarios-pickup',
		//data: poststr,
		dataType: 'json',
		success: function(result){
			// unloading();
			var mensaje = "";
			if (result == undefined || result.msg == undefined){
				mensaje = "Ocurrio un problema, intentelo nuevamente.";
			}else{


			}
		},
		error: function(XMLHttpRequest, textStatus, errorThrown){
			// unloading();
			alert2("Hubo un error, intentelo nuevamente.");
		},
		dataFilter: function (data, type) { return data; }
	});

}


function domBaja(){

	var mensaje = "";
	// loading();

	window.jQuery.ajax({
		type: "GET",
		url: la_url + '/baja-domicilio',
		//data: poststr,
		dataType: 'json',
		success: function(result){
			// unloading();
			var mensaje = "";
			if (result == undefined || result.msg == undefined){
				mensaje = "Ocurrio un problema, intentelo nuevamente.";
			}else{

				$("#remitente-razon").val(result.msg.RAZONSOCIAL);
				$("#remitente-provincia").val(result.msg.PROVINCIA);
				$("#remitente-localidad").val(result.msg.LOCALIDAD);
				$("#remitente-calle").val(result.msg.CALLE);
				$("#remitente-observaciones").val(result.msg.OBSERVACIONES);
				$("#remitente-cp").val(result.msg.CP);
				$("#remitente-celular").val(result.msg.CELULAR);
				$("#remitente-mail").val(result.msg.EMAIL);
				$("#panel5 #btnActDatosDomicilio").text('Guardar');
				$("#panel5 #btnBajaDatosDomicilio").hide();

			}
		},
		error: function(XMLHttpRequest, textStatus, errorThrown){
			// unloading();
			alert2("Hubo un error, intentelo nuevamente.");
		},
		dataFilter: function (data, type) { return data; }
	});
}

function traerColecta() {
	var mensaje = "";

	window.jQuery.ajax({
		type: "GET",
		url: la_url + '/traer-colecta?tipo=3',
		dataType: 'json',
		success: function(result) {
			// console.log("resultado colecta", result)
			var mensaje = "";

			if (result == undefined || result.datos == undefined) {
				mensaje = "Ocurrió un problema, intentelo nuevamente.";
			} else {
				$("#colecta-razon").val(result.datos.RAZONSOCIAL);
				$("#colecta-provincia").val(result.datos.PROVINCIA);
				$("#colecta-localidad").val(result.datos.LOCALIDAD);

				if (result.datos.ALTURA == '' || result.datos.ALTURA == null || result.datos.ALTURA == ' ') {
					$("#colecta-calle").val(result.datos.CALLE);
				} else {
					$("#colecta-calle").val(result.datos.CALLE + ' ' + result.datos.ALTURA + ' ' + result.datos.PISO + ' ' + result.datos.DEPARTAMENTO);
				}

				$("#colecta-observaciones").val(result.datos.OBSERVACIONES);
				$("#colecta-cp").val(result.datos.CP);

				if (result.datos.COD_AREA_CELULAR == null || result.datos.COD_AREA_CELULAR == '') {
					$("#colecta-celular").val(result.datos.CELULAR);
				} else {
					$("#colecta-celular").val(result.datos.COD_AREA_CELULAR + result.datos.CELULAR);
				}

				$("#colecta-mail").val(result.datos.EMAIL);

				if (result.datos.DIA_SEMANA == "8") {
					$("#colecta-dias").val("8");
				} else {
					$("#colecta-dias").val(""); // selecciona "Seleccione"
				}

				$("#colecta-horario").val(result.datos.RANGO_HORARIO);
				$("#tieneColecta").val(result.datos.COLECTA);

				if (result.datos.ACTIVO == 1) {
					document.getElementById("colecta-activo").checked = true;
					botonActualizarColecta();
				} else {
					document.getElementById("colecta-activo").checked = false;
				}
			}
		},
		error: function(XMLHttpRequest, textStatus, errorThrown) {
			alert2("Hubo un error, intentelo nuevamente.");
		},
		dataFilter: function(data, type) { return data; }
	});
}


function traerPickUp(){

	var mensaje = "";

	// loading();

	window.jQuery.ajax({
		type: "GET",
		url: la_url + '/traer-pickup',
		//data: poststr,
		dataType: 'json',
		success: function(result){
			// unloading();
			var mensaje = "";
			if (result == undefined || result.datos == undefined){
				mensaje = "Ocurrio un problema, intentelo nuevamente.";
			}else{

				$("#pickup-razon").val(result.datos.RAZONSOCIAL);
				$("#pickup-provincia").val(result.datos.PROVINCIA);
				$("#pickup-localidad").val(result.datos.LOCALIDAD);
				result.datos.ALTURA == ''  || result.datos.ALTURA == null || result.datos.ALTURA == ' ' ? $("#pickup-calle").val(result.datos.CALLE) : $("#pickup-calle").val(result.datos.CALLE +' '+ result.datos.ALTURA +' '+ result.datos.PISO +' '+ result.datos.DEPARTAMENTO);
				// $("#pickup-altura").val(result.datos.ALTURA);
				// $("#pickup-piso").val(result.datos.PISO);
				// $("#pickup-departamento").val(result.datos.DEPARTAMENTO);
				$("#pickup-observaciones").val(result.datos.OBSERVACIONES);
				$("#pickup-cp").val(result.datos.CP);
				result.datos.COD_AREA_CELULAR == null || result.datos.COD_AREA_CELULAR == '' ? $("#pickup-celular").val(result.datos.CELULAR):$("#pickup-celular").val(result.datos.COD_AREA_CELULAR +result.datos.CELULAR);
				// $("#pickup-cod_area").val(result.datos.COD_AREA_TELEFONO);
				// $("#pickup-telefono").val(result.datos.TELEFONO);
				// $("#pickup-cod_area_celular").val(result.datos.COD_AREA_CELULAR);
				// $("#pickup-celular").val(result.datos.CELULAR);
				$("#pickup-mail").val(result.datos.EMAIL);
				if ( $("#pickup-dias option").length == 1 )				// kb-105 new line
				var kb_105 = $("#pickup-dias").val();					// kb-105 new line
				else 													// kb-105 new line
				$("#pickup-dias").val(result.datos.DIA_SEMANA);			// kb-105
				$("#pickup-horario").val(result.datos.RANGO_HORARIO);	// kb-105
				$("#tienePickUp").val(result.datos.PICKUP);

				if(result.datos.ACTIVO == 1){
					document.getElementById( "pickup-activo").checked = true;
					botonActualizarPickup();
				}else{
					document.getElementById( "pickup-activo").checked = false;
				}
			}
		},
		error: function(XMLHttpRequest, textStatus, errorThrown){
			// unloading();
			alert2("Hubo un error, intentelo nuevamente.");
		},
		dataFilter: function ( data, type ) { return data; }
	});
}

function checkReq_colecta(){

	var mensaje = "";
	mensaje += checkCampos_colecta();

	if (mensaje == ""){
		return true;
	} else {
		$('#mensajeErrorDomicilioColecta').html("Por favor revise los campos:<br/>" + mensaje);
		$('#mensajeErrorDomicilioColecta').removeClass('d-none');
		// alert2("Por favor revise los campos:<br/>" + mensaje);
		return false;
	}
}

function checkReq_pickup(){

	var mensaje = "";
	mensaje += checkCampos_pickup();

	if (mensaje == ""){
		return true;
	} else {
		$('#mensajeErrorDomicilioPickup').html("Por favor revise los campos:<br/>" + mensaje);
		$('#mensajeErrorDomicilioPickup').removeClass('d-none');
		// alert2("Por favor revise los campos:<br/>" + mensaje);
		return false;
	}
}
function ValidarCamposVaciosDomicilioPickup(){

	if($("#pickup-dias").val() != null){
		var pickup_dias = valCamposNE($("#pickup-dias"));
	}else{
		var pickup_dias= false;
		$("#pickup-dias").addClass('border border-danger');
	}

	if($("#pickup-provincia").val() != null){
		var pickup_provincia = valCamposNE($("#pickup-provincia"));
	}else{
		var pickup_provincia= false;
		$("#pickup-provincia").addClass('border border-danger');
	}

	if($("#pickup-horario").val() != null){
		var pickup_horario = valCamposNE($("#pickup-horario"));
	}else{
		var pickup_horario= false;
		$("#pickup-horario").addClass('border border-danger');
	}

	var pickup_razon  		 	 = valCamposNE($("#pickup-razon"));
	var pickup_localidad  		 = valCamposNE($("#pickup-localidad"));
	var pickup_calle      		 = valCamposNE($("#pickup-calle"));
	var pickup_cp    	   		 = valCamposNE($("#pickup-cp"));
	var pickup_celular    	     = valCamposNE($("#pickup-celular"));
	var pickup_mail    	     	= valCamposNE($("#pickup-mail"));

	if(!pickup_razon || !pickup_dias|| !pickup_horario|| !pickup_provincia || !pickup_localidad || !pickup_calle || !pickup_cp || !pickup_celular || !pickup_mail){
		$('#mensajeErrorDomicilioPickup').removeClass('d-none');
		$('#mensajeErrorDomicilioPickup').html('*Campo Obligatorio');
		return false;
	}
	return true;
}

function checkCampos_colecta() {
	var mensaje = "";

	if (myTrim($("#colecta-razon").val()) != "") {
		var colecta_razon = myTrim($("#colecta-razon").val());

		var rletras = new RegExp("[^ 0-9 /. A-Z a-z Ã± Ã‘ Ã¡ Ã© Ã­ Ã³ Ãº Ã Ã‰ Ã Ã“ Ãš á Á é É í Í ó Ó ú Ú]");
		var rcolecta_razon = colecta_razon.match(rletras);
		if (rcolecta_razon != null) {
			mensaje += "El Nombre o Razón Social de colecta posee caracteres no válidos<br/>";
		}
	}

	if ((myTrim($("#colecta-cp").val()) != "") && ($("#colecta-cp").val().length != 4) || $("#colecta-cp").val() == '0000')
		mensaje += "Código postal de colecta no válido<br/>";

	if ((Number(PICKUP_CP_MIN_CONTROL)) && (myTrim($("#colecta-cp").val()) != "") && ($("#colecta-cp").val().length == 4) && (Number($("#colecta-cp").val()) < Number(PICKUP_CP_MIN_CONTROL)))
		mensaje += "Tu domicilio no se encuentra dentro de la zona de retiro. Ingrese otro domicilio o Cancele. Disculpe las molestias.<br/>";

	if ((Number(PICKUP_CP_MAX_CONTROL)) && (myTrim($("#colecta-cp").val()) != "") && ($("#colecta-cp").val().length == 4) && (Number($("#colecta-cp").val()) > Number(PICKUP_CP_MAX_CONTROL)))
		mensaje += "Tu domicilio no se encuentra dentro de la zona de retiro. Ingrese otro domicilio o Cancele. Disculpe las molestias.<br/>";

	if (($("#colecta-celular").val().length <= 7) || ($("#colecta-celular").val().length >= 15))
		mensaje += "Teléfono celular de colecta incorrecto, debe contener entre 8 y 14 caracteres<br/>";

	if (myTrim($("#colecta-celular").valorPrimitiva()) != "") {
		if (validar_numero2($("#colecta-celular").valorPrimitiva()) == false)
			mensaje += "El teléfono celular de colecta debe ser numérico<br/>";
	}

	return mensaje;
}


function checkCampos_pickup(){

		var mensaje = "";

		if (myTrim($("#pickup-razon").val()) != ""){

			var pickup_razon = myTrim($("#pickup-razon").val());

			var rletras = new RegExp("[^ 0-9 /. A-Z a-z Ã± Ã‘ Ã¡ Ã© Ã­ Ã³ Ãº Ã Ã‰ Ã Ã“ Ãš á Á é É í Í ó Ó ú Ú]");
			var rpickup_razon =  pickup_razon.match(rletras);
			if (rpickup_razon!=null ){
				mensaje += "El Nombre o Razón Social pickup posee caracteres no validos<br/>";
			}
		}

		if ( (myTrim($("#pickup-cp").val()) != "") && ($("#pickup-cp").val().length != 4 )  || $("#pickup-cp").val() =='0000'  )
			mensaje += "C&oacute;digo postal de pickup no v&aacute;lido<br/>";

		if ( (Number(PICKUP_CP_MIN_CONTROL)) && (myTrim($("#pickup-cp").val()) != "") && ($("#pickup-cp").val().length == 4 ) && (Number($("#pickup-cp").val()) < Number(PICKUP_CP_MIN_CONTROL))  )
			mensaje += "Tu domicilio no se encuentra dentro de la zona de retiro. Ingrese otro domicilio o Cancele. Disculpe las molestias.<br/>";

		if ( (Number(PICKUP_CP_MAX_CONTROL)) && (myTrim($("#pickup-cp").val()) != "") && ($("#pickup-cp").val().length == 4 ) && (Number($("#pickup-cp").val()) > Number(PICKUP_CP_MAX_CONTROL))  )
			mensaje += "Tu domicilio no se encuentra dentro de la zona de retiro. Ingrese otro domicilio o Cancele. Disculpe las molestias.<br/>";

		if (($("#pickup-celular").val().length <= 7 ) || ($("#pickup-celular").val().length >= 15 )) mensaje += "Teléfono Celular de pickup incorrecto, debe contener entre 8 y 14 caracteres<br/>";

		//Celular valida numeros
		if (myTrim($("#pickup-celular").valorPrimitiva()) != ""){
				if (validar_numero2($("#pickup-celular").valorPrimitiva()) == false)
					mensaje += "El tel&eacute;fono celular pickup debe ser num&eacute;rico<br/>";
		}
		// if ( (myTrim($("#pickup-mail").val()) == "") || (!validarMail("pickup-mail")) ){
		// 	mensaje += "Mail pickup (Debe ser v&aacute;lido)<br/>";
		// }
		return mensaje;
}

function checkReq_remitente(){

	var mensaje = "";
		mensaje += checkCampos_remitente();
		if (mensaje == ""){
			return true;
		} else {
			$('#mensajeErrorDomicilioRemitente').html("Por favor revise los campos:<br/>" + mensaje);
			$('#mensajeErrorDomicilioRemitente').removeClass('d-none');
			return false;
		}


}

function ValidarCamposVaciosDomicilioColecta() {
	var mensaje = "";

	var colecta_razon      = valCamposNE($("#colecta-razon"));
	var colecta_provincia  = valCamposNE($("#colecta-provincia"));
	var colecta_localidad  = valCamposNE($("#colecta-localidad"));
	var colecta_calle      = valCamposNE($("#colecta-calle"));
	var colecta_cp         = valCamposNE($("#colecta-cp"));
	var colecta_celular    = valCamposNE($("#colecta-celular"));
	var colecta_mail       = valCamposNE($("#colecta-mail"));

	if (!colecta_razon || !colecta_provincia || !colecta_localidad || !colecta_calle || !colecta_cp || !colecta_celular || !colecta_mail) {
		$('#mensajeErrorDomicilioColecta').removeClass('d-none');
		$('#mensajeErrorDomicilioColecta').html('*Campo Obligatorio');
		return false;
	}

	return true;
}


function ValidarCamposVaciosDomicilioRemitente(){
	var mensaje="";
	var rem_razon  		 	 = valCamposNE($("#remitente-razon"));
	var rem_provincia  		 = valCamposNE($("#remitente-provincia"));
	var rem_localidad  		 = valCamposNE($("#remitente-localidad"));
	var rem_calle      		 = valCamposNE($("#remitente-calle"));
	var rem_cp    	   		 = valCamposNE($("#remitente-cp"));
	var rem_celular    	     = valCamposNE($("#remitente-celular"));
	var rem_mail    	     = valCamposNE($("#remitente-mail"));

	if( !rem_razon || !rem_provincia || !rem_localidad || !rem_calle || !rem_cp || !rem_celular || !rem_mail){
		$('#mensajeErrorDomicilioRemitente').removeClass('d-none');
		$('#mensajeErrorDomicilioRemitente').html('*Campo Obligatorio');
		return false;
	}
	return true;
}
function checkCampos_remitente(){

		var mensaje = "";

		if (myTrim($("#remitente-razon").val()) != ""){

			var remitente_razon = myTrim($("#remitente-razon").val());

			var rletras = new RegExp("[^ 0-9 /. A-Z a-z Ã± Ã‘ Ã¡ Ã© Ã­ Ã³ Ãº Ã Ã‰ Ã Ã“ Ãš]");
			var rremitente_razon =  remitente_razon.match(rletras);
			if (rremitente_razon!=null ){
				mensaje += "El Nombre o Razón Social remitente posee caracteres no validos<br/>";
			}
		}

		if (myTrim($("#remitente-provincia").val()) == "") mensaje += "Provincia de remitente<br/>";

		if (myTrim($("#remitente-localidad").val()) == ""){
			mensaje += "Localidad de remitente<br/>";
		} else 	{
			if (validar_letraynros($("#remitente-localidad").val()) == false)
				mensaje += "La localidad de remitente solo acepta letras y n&uacute;meros.<br/>";
		}

		if (myTrim($("#remitente-calle").val()) == "")
			mensaje += "Calle de remitente<br/>";

		if ( (myTrim($("#remitente-cp").val()) == "") )
			mensaje += "C&oacute;digo postal de remitente<br/>";

		if ( (myTrim($("#remitente-cp").val()) != "") && ($("#remitente-cp").val().length != 4 ) || $("#remitente-cp").val() == '0000' )
			mensaje += "C&oacute;digo postal de remitente no v&aacute;lido<br/>";

		if (($("#remitente-celular").val().length <= 7 ) || ($("#remitente-celular").val().length >= 15 ))
		mensaje += "Teléfono Celular de remitente incorrecto, debe contener entre 8 y 14 caracteres<br/>";


		//Celular valida numeros
		if (myTrim($("#remitente-celular").valorPrimitiva()) != ""){
				if (validar_numero2($("#remitente-celular").valorPrimitiva()) == false)
					mensaje += "El tel&eacute;fono celular remitente debe ser num&eacute;rico<br/>";
		}
		if ( (myTrim($("#remitente-mail").val()) == "") || (!validarMail("remitente-mail")) ){
			mensaje += "Mail remitente (Debe ser v&aacute;lido)<br/>";
		}
		return mensaje;
}

function cambiarProvinciaModal() {

	var provincia = jQuery('#prov_adic').val();
	var localidad = "0";
	$('.datosSucursal').html('');

	$("#suc_adic").html('<option value="" selected="selected">Seleccionar ...</option>');

	if (provincia == "")
		return;

	jQuery.ajax({
	   type: "get",
	   url: url+'/sucursales/'+provincia+'/'+localidad +'/I',
	   data:'_token = '+token,
	   success: function( msg ) {
		  var sucus = msg.sucursales;
			// kb-156 - add
			var sucusAux = new Array();
			jQuery.ajax({
				type: "get",
				url: url+'/sucursales-pudo/'+provincia,
				data:'_token = '+token,
				success: function( res ) {
					sucusAux = res;
					$("#label-modal-locker-pudo").hide();
					//$("#label-screen-locker-pudo").hide();
					if (sucusAux.length > 0 ) {
						$("#label-modal-locker-pudo").show();
						//$("#label-screen-locker-pudo").show();
					}
					// sucus = sucusAux.concat(sucus);
					// sucus = sucus.sort(function (o1,o2) {if (o1.descripcion > o2.descripcion) {return 1;} else if (o1.descripcion < o2.descripcion) {return -1;} return 0;});
					for(var i = 0; i< sucus.length; i++ ){
						strselected = '';
						$("#suc_adic").append("<option value= "+sucus[i].codigoSucursal + strselected + ">"+sucus[i].descripcion+"</option>");
					}

				}
			});

	   }
   });
}




function btnDatosAdic(){
	var mensaje = "";
	$("#msgErrorModlal").html(mensaje);
	if ($("#prov_adic").val() == ""){
		mensaje = "Debe seleccionar una provincia para poder continuar";
		$("#msgErrorModlal").html(mensaje);

	} else if ($("#suc_adic").val() == ""){
		mensaje = "Debe seleccionar una sucursal para poder continuar";
		$("#msgErrorModlal").html(mensaje);
	} else {
			datoscombosok = true; //SE SETEO CORRECTAMENTE LAS SUCURSALES

			// MODO EDICION COMO CUANDO HACES CLIC EN EL ID DEL ENVIO
			var sucursal = $("#suc_adic").val();
			jQuery.ajax({
			   type: "get",
			   url: url+'/datoSucAdic/'+sucursal,
			   data:'_token = '+token,
			   dataType: 'json',
			   success: function( result ) {
			   		//console.log(result.msg);
			   		if(result.error!=1){
			   			$("#msgErrorModlal").html(result.msg);
			   		}else{
			   			$("#msgErrorModlal").html(result.msg);
			   		}
			   }
		   });
	}

}


function btnSaveCupon(){
	var mensaje = "";
	$("#msgErrorCuponModal").html(mensaje);
	if ($("#cupon").val() == ""){
		mensaje = "Debe Ingresar un cupón para poder continuar";
		$("#msgErrorCuponModal").html(mensaje);

	} else {


			var cupon = $("#cupon").val();

			var poststr = '_token=' + token;
				poststr += '&cupon=' + cupon;


			jQuery.ajax({
			   type: "POST",
			   url: url+'/addCupon',
			   data:poststr, //'_cupon = '+cupon+'&_token = '+token,
			   dataType: 'json',
			   success: function( result ) {
			   		if(result.msg != ''){
			   			$("#msgErrorCuponModal").html(result.msg);
			   		}
			   		else {
			   			$("#msgErrorCuponModal").html('Servicio no disponible. Reintente más tarde.');
			   		}

					if(result.status =="NOK")
					{
						$("#msgErrorCuponModal").addClass('text-danger');
						$("#msgErrorCuponModal").removeClass('text-success');
					}else if(result.status=="OK"){
						$("#msgErrorCuponModal").addClass('text-success');
						$("#msgErrorCuponModal").removeClass('text-danger');
					}

					// console.log(result);

					$("#dv_cupones").html(result.tabla);



			   }
		   });
	}

}

function cambioSucursales(valordefault){
			var provincia = jQuery('#prov_adic').val();
			var localidad = "0";

			$('.datosSucursal').html('');
			$("#suc_adic").html('<option value="" selected="selected">Seleccionar ...</option>');
			jQuery.ajax({
			   type: "get",
			   url: url+'/sucursales/'+provincia+'/'+localidad +'/I',
			   data:'_token = '+token,
			   success: function( msg ) {
				  var sucus = msg.sucursales;
					////////////////////////////////////////////////////////////////////////////////
					var sucusAux = new Array();
					jQuery.ajax({
						type: "get",
						url: url+'/sucursales-pudo/'+provincia,
						data:'_token = '+token,
						success: function( res ) {
							sucusAux = res;
							$("#label-modal-locker-pudo").hide();
							//$("#label-screen-locker-pudo").hide();
							if (sucusAux.length > 0 ) {
								$("#label-modal-locker-pudo").show();
								//$("#label-screen-locker-pudo").show();
							}
							//sucus = sucusAux.concat(sucus);
							//sucus = sucus.sort(function (o1,o2) {if (o1.descripcion > o2.descripcion) {return 1;} else if (o1.descripcion < o2.descripcion) {return -1;} return 0;});
							sucursalesPudoProvincia = sucusAux;
							// code anterior

				  sucursalesLockersProvincia = [];

				  for(var i = 0; i< sucus.length; i++ ){
						/*-- esto es para cuando se llama envío desde la búsqueda de index.html  --*/
						strselected = '';
						if (window.criterio_sucursal){
							/*-- tomo la prima parabola x q sino no matchea --*/
							str = sucus[i].descripcion.toUpperCase().substring(0, sucus[i].descripcion.indexOf(' ') );
							if (window.criterio_sucursal.indexOf( str ) >= 0 ){
								strselected = ' selected="selected" ';
							} else {
								strselected = '';
							}
						}
					sucursalesLockersProvincia[i] = cargaDatos(sucursalesLockersProvincia, sucus ,i);
					cargaLatLngCenter(sucursalesLockersProvincia, valordefault, i);
					$("#suc_adic").append("<option value= "+sucus[i].codigoSucursal + strselected + ">"+sucus[i].descripcion+"</option>");
					// initMap();

				  }

				 $("#suc_adic").val(valordefault);
				if (typeof valordefault !== 'undefined'){
					sucursalOrigen = busquedaEnDatos(sucus, valordefault);

					if (typeof sucursalOrigen['nombreProvincia'] !== 'undefined'){
						  $('.datosSucursal').html('<br/><p>'+sucursalOrigen['domicilio']+' | '+sucursalOrigen['nombreProvincia']+'</p><p>'+sucursalOrigen['horario']+'</p>');
					}
			 	}

				window.criterio_sucursal = '';
				return sucus;
						// en code anterior.
					}
				});

			   }

			});

		}

var hashcps = new Object();



function chgprov(eltoken){

	$("#localidad").html('<option value="" id="optionlocdefault" selected="selected">Cargando...</option>');
	jQuery.ajax({
		type: "post",
		url: url+'/localidades/'+$("#provincia").val(),
		data:'_token = ' + eltoken,
		success: function( msg ) {
			$("#localidad").empty();
			for(var i = 0; i< msg.length; i++ ){
				$("#localidad").append("<option value= "+msg[i].codigo+">"+msg[i].nombre+"</option>");
			}
			$("#optionlocdefault").html("Seleccionar...");
			/*if (localidad_edit != ""){
                $("#localidad").val(localidad_edit);
                localidad_edit = "";
            }*/
		}
	});
	$("#user-destino-cp").val("");



}


/* Carga el array con los datos de cada sucursal */
function cargaDatos(sucursalesLockersProvincia, sucus, i, tipo=""){

	sucursalesLockersProvincia[i] = new Object() ;
	sucursalesLockersProvincia[i].lat = Number(sucus[i]['latitud']);
	sucursalesLockersProvincia[i].lng = Number(sucus[i]['longitud']);
	sucursalesLockersProvincia[i].horario = sucus[i]['horario'];
	sucursalesLockersProvincia[i].domicilio = sucus[i]['domicilio'];
	sucursalesLockersProvincia[i].descripcion = sucus[i]['descripcion'];
	sucursalesLockersProvincia[i].provincia = sucus[i]['nombreProvincia'];
	sucursalesLockersProvincia[i].codigo = sucus[i]['codigoSucursal'];
	sucursalesLockersProvincia[i].cp = sucus[i]['CP'];


	if(tipo == ''){
		sucursalesLockersProvincia[i].altoMax = sucus[i]['altoMax'];
		sucursalesLockersProvincia[i].anchoMax = sucus[i]['anchoMax'];
		sucursalesLockersProvincia[i].largoMax = sucus[i]['largoMax'];
	}

	return sucursalesLockersProvincia[i];

}

function cargaLatLngCenter(sucursalesLockersProvincia, valordefault, i){

	if(valordefault == sucursalesLockersProvincia[i].codigo){
		latCenter = sucursalesLockersProvincia[i].lat;
		lngCenter = sucursalesLockersProvincia[i].lng;
	}
}

function checkcp(eltoken,cp){


/*
	if ( ($("#provincia").val() == "") || ($("#user-destino-cp").val() == "") ){

		return 0;
	}



 */
	var combinatoria = $("#provincia").val() + "-" + $("#user-destino-cp").val();
	if ( (hashcps[combinatoria] != undefined) && (hashcps[combinatoria] == "OK") ){

		return 1;
	}


	if (cp == ''){

		$("#localidad").html('<option value="" id="optionlocdefault" selected="selected">Cargando...</option>');
		jQuery.ajax({
			type: "post",
			url: url+'/localidades/'+$("#provincia").val(),
			data:'_token = ' + eltoken,
			success: function( msg ) {
				for(var i = 0; i< msg.length; i++ ){
					$("#localidad").append("<option value= "+msg[i].codigo+">"+msg[i].nombre+"</option>");
				}
				$("#optionlocdefault").html("Seleccionar...");
				/*if (localidad_edit != ""){
                    $("#localidad").val(localidad_edit);
                    localidad_edit = "";
                }*/
			}
		});
		$("#cp").val("");


	}




	var poststr = '_token=' + eltoken;
	poststr += '&prov=' + $("#provincia").val();
	poststr += '&cp='   + $("#user-destino-cp").val();

	// loading();
	window.jQuery.ajax({
		type: "POST",
		url: la_url + '/checkcp',
		data: poststr,
		dataType: 'json',
		success: function(result){

			// unloading();
			var mensaje = "";
			if (result == undefined || result.msg == undefined){
				mensaje = "Hubo un error, intentalo nuevamente.";
				return 0;
			}

			mensaje = result.msg;



			if (result.error == 1){
				// alert2("El c&oacute;digo postal no corresponde con la provincia seleccionada .", "$('#cp').val('')");
				$("#user-destino-cp").addClass('border border-danger');
				$("#provincia").addClass('border border-danger');

				$('#mensajeErrorCPDatosFacturacion').removeClass('d-none');
				$('#mensajeErrorCPDatosFacturacion').html('El c&oacute;digo postal no corresponde con la provincia seleccionada .');

				return 0;
			}
			if (result.error == "0"){
				hashcps[combinatoria] = "OK";
				$("#user-destino-cp").removeClass('border border-danger');
				$("#provincia").removeClass('border border-danger');

				$('#mensajeErrorDatosFacturacion').addClass('d-none');
				$('#mensajeErrorCPDatosFacturacion').addClass('d-none');
				return 1;
			}

		},
		error: function(XMLHttpRequest, textStatus, errorThrown){
			// unloading();
			on_error_session(XMLHttpRequest, textStatus, errorThrown);
			return 0;
		},
		dataFilter: function (data, type) { return data; }
	});

	return 1;
}
/* Busqueda */
function busquedaEnDatos(sucus, valordefault){
	var sucursal = [];

	for(var i=0; i < sucus.length ; i++){
		if(sucus[i].codigoSucursal){
			if(valordefault == sucus[i].codigoSucursal){
					sucursal = sucus[i];
			}
		}
		if(sucus[i].codigo){
			if(valordefault == sucus[i].codigo){
					sucursal = sucus[i];
			}
		}
	}
	return sucursal;
}
function GuardarMedidas(){

	if(ValidarCamposVacios()&&ValidarDimensionesMedidasFrecuentes()){
		var r = $("#recordar").is(":checked");
		// alert(token);
		r = r ? "y" : "n";
        $.post(la_url + "/guardarMedidasFrecuentes", {
			token: token, 
			uid: $("#uid").val(), 
			recordar: r, 
			largo: $("#largo").val(), 
			alto: $("#alto").val(), 
			ancho: $("#ancho").val(), 
			aliasMedidas: $("#aliasMedidas").val() 
		})
		.done(function(data){
			window.location.href = url+"/admin/user/m";
		});
		// $('#exampleModal').modal('toggle');
		// $('#medidasFrecuentes').val('-2');
	}

}
function EliminarMedidas(id){

	var r = $("#recordar").is(":checked");
	// alert(token);
	r = r ? "y" : "n";
	$.post(la_url + "/eliminarMedidasFrecuentes", { 
		token: token, 
		uid: $("#uid").val(), 
		recordar: r, 
		largo: $("#largo").val(), 
		alto: $("#alto").val(), 
		ancho: $("#ancho").val(), 
		aliasMedidas: $("#aliasMedidas").val(), 
		id: id 
	})
	.done(function(data){
		window.location.href = url+"/admin/user/m";
	});
	// $('#exampleModal').modal('toggle');
	// $('#medidasFrecuentes').val('-2');

}
function ModificarFormulario(id){
	$('#aliasMedidas').val($('#alias'+id).val());
	$('#largo').val($('#largo'+id).val());
	$('#alto').val($('#alto'+id).val());
	$('#ancho').val($('#ancho'+id).val());
	$('#esPred').val($('#predeterminado'+id).val());
	$('#mid').val(id);

	$("#btnGuardarMedidas").addClass("d-none");
	$("#btnModificarMedidas").removeClass("d-none");
	$("#btnCancelarModificar").removeClass("d-none");

}
function CancelarModificar(){
	$('#aliasMedidas').val('');
	$('#largo').val('');
	$('#alto').val('');
	$('#ancho').val('');
	$("#recordar").prop("checked", false) ;
	$('mid').val('');

	$("#btnGuardarMedidas").removeClass("d-none");
	$("#btnModificarMedidas").addClass("d-none");
	$("#btnCancelarModificar").addClass("d-none");

}
function ModificarMedidas(){
	// var r = $('#recordar').is(':checked');
	// r = (r) ? 'y' : 'n';

	// alert(token);
// alert( $('#uid').val()+'\n'
// + $('#largo').val()+'\n'
// + $('#alto').val()+'\n'
// + $('#ancho').val()+'\n'
// + $('#aliasMedidas').val()+'\n'
// + $('#mid').val()+'\n'
// +r);

	$.post(la_url + "/modificarMedidasFrecuentes", { 
		token: token, 
		uid: $("#uid").val(), 
		recordar: $("#esPred").val(), 
		largo: $("#largo").val(), 
		alto: $("#alto").val(), 
		ancho: $("#ancho").val(), 
		aliasMedidas: $("#aliasMedidas").val(), 
		id: $("#mid").val() 
	})
	.done(function(data){
		window.location.href = url+"/admin/user/m";
	});

}
function MedidaPredeterminada(obj){
	// console.log(obj.ID);
	$.post('/modificarMedidasFrecuentes', { token: token, uid: obj.ID_U, recordar: 'y', largo: obj.LA, alto: obj.AL, ancho: obj.AN, aliasMedidas: obj.ALIAS, id: obj.ID })
	.done(function(data){
		window.location.href = url+"/admin/user/m";
	});
}
function MostrarModalConfirmacion(accion, id=null){
	if(accion == 'M')
	{
		if(ValidarCamposVacios() && ValidarDimensionesMedidasFrecuentes()){
			// cambio mensaje para modificar y muestro el modal
			$('#header-content').html('Modificar medida frecuente');
			$('#mensaje-content').html('¿Seguro desea modificar la medida frecuente?');
			$("#btnConfirmarModificar").removeClass("d-none");
			$("#btnConfirmarEliminar").addClass("d-none");

			$("#showModal").modal('show');
		}
	}
	else if(accion=='D'){
		// cambio mensaje para eliminar y muestro el modal
		$('#header-content').html('Eliminar medida frecuente');
		$('#mensaje-content').html('¿Seguro desea eliminar la medida frecuente?');
		$("#btnConfirmarModificar").addClass("d-none");
		$("#btnConfirmarEliminar").removeClass("d-none");
		if(id!=null){
			$('#mid').val(id);
		}
		$("#showModal").modal('show');
	}
}
function ModalConfirmacion(accion){
	if(accion == 'M')
	{
		ModificarMedidas();

	}
	else if(accion=='D' ){
		// alert();
		EliminarMedidas($('#mid').val());
	}
}

function ValidarCamposVacios(){

	var flagAlias=valCamposEspacios($('#aliasMedidas'));
	var flagAlto = valCamposNE($('#alto'));
	var flagAncho  = valCamposNE($('#ancho')) ;
	var flagLargo = valCamposNE($('#largo'));

	if( !flagAlias|| !flagLargo || !flagAncho || !flagAlto){
		$('#mensajeError').removeClass('d-none');
		$('#mensajeError').html('*Campo Obligatorio');
		return false;
	}
	return true;
}
function ValidarDimensionesMedidasFrecuentes(){
	var mensaje ="";

	// console.log($('#ancho').val());
	// console.log($('#alto').val())
	// console.log($('#largo').val() );
	// console.log(MAXIMO_PERMITIDO_ALTURA_ENVIO);
	// console.log(MAXIMO_PERMITIDO_ANCHO_ENVIO);
	// console.log(MAXIMO_PERMITIDO_LARGO_ENVIO );
	var alto = parseInt($('#alto').val());
	var ancho = parseInt($('#ancho').val());
	var largo = parseInt($("#largo").val());

	var max_alto = parseInt(MAXIMO_PERMITIDO_ALTURA_ENVIO);
	var max_ancho = parseInt (MAXIMO_PERMITIDO_ANCHO_ENVIO);
	var max_largo = parseInt (MAXIMO_PERMITIDO_LARGO_ENVIO);

	if (alto > max_alto){
		mensaje +="* La altura no puede ser mayor a "+ MAXIMO_PERMITIDO_ALTURA_ENVIO +"cm<br>";
	}
	if (ancho > max_ancho){
		mensaje +="* El ancho no puede ser mayor a "+ MAXIMO_PERMITIDO_ANCHO_ENVIO +"cm<br>";
	}
	if (largo > max_largo){
		mensaje +="* El largo no puede ser mayor a "+ MAXIMO_PERMITIDO_LARGO_ENVIO +"cm<br>";
	}
	// console.log(parseInt(MAXIMO_PERMITIDO_ALTURA_ENVIO)+ parseInt(MAXIMO_PERMITIDO_ANCHO_ENVIO) + parseInt(MAXIMO_PERMITIDO_LARGO_ENVIO));

	if((largo + ancho + alto) > parseInt(MAXIMO_PERMITIDO_LARGO_ANCHO_ALTO)){
		mensaje +="* La suma del Alto x Largo x Ancho no puede ser superior a "+ MAXIMO_PERMITIDO_LARGO_ANCHO_ALTO +"cm<br>";
	}
	if (mensaje!="") {
		$('#mensajeError').removeClass('d-none');
		$('#mensajeError').html(mensaje);
		return false;
	}
	return true;


	MAXIMO_PERMITIDO_LARGO_ANCHO_ALTO
}
function valCamposEspacios(obj) {
    if ($(obj).val() == '' || ($(obj).val()).trim() === '') {
        $(obj).addClass('border border-danger');
        return false;
    }
    return true;
}
// ATENCION los event listeners on change estan en mcr/funciones.js, desde este lado no me los escuchaba

/*function ValidacionMedidasFrecuentes(accion=null){
	var mensajeError = '';
	if(!validar_alfaPlus($('#aliasMedidas').val())){
		mensajeError += "* El alias debe ser alfanumerico.\n" ;
		$('#aliasMedidas').addClass('border-danger');
	}
	if(!validar_numero2($('#alto').val())){
		mensajeError+=  "* El valor del campo Alto debe ser numérico.\n";
		$('#alto').addClass('border-danger');
	}
	if(!validar_numero2($('#ancho').val())){
		mensajeError+="* El valor del campo Ancho debe ser numérico.\n";
		$('#ancho').addClass('border-danger');

	}
	if(!validar_numero2($('#largo').val())){
		mensajeError+='* El valor del campo Largo debe ser numérico.\n';
		$('#largo').addClass('border-danger');

	}

	if(mensajeError=='')
	{
		if(accion == 'A')
		{
			GuardarMedidas()
		}
		else if(accion=='M' ){
			MostrarModalConfirmacion('M')
		}
	}
	else{
		$('#mensajeError').removeClass('d-none');
		$('#mensajeError').html(mensajeError);
	}
}
*/
