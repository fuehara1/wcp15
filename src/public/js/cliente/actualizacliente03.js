//20180524
jQuery(document).ready(function(){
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
			$('#apellido').mask('XXXXXXXXXXXXXXXXXXXXXXXXXXXXXX', {'translation': {
				X: {pattern: /[A-Za-z0-9 ÑñáéíóúÁÉÍÓÚ]/}
			  }
			});
		} else 	{
					$('#apellido').mask('XXXXXXXXXXXXXXXXXXXXXXXXXXXXXX', {'translation': {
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
	mascaraDomicilios();
	
	novedadesPickup();
	
	if ( ($("#pickup-razon").val() == undefined) || ($("#pickup-razon").val() == "") ){
		$('#btnBajaDatosPickup').hide();
	}
	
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
	
	if ( (myTrim($("#pan2_current-password").val()) == "") || (myTrim($("#pan2_password").val()) == "") && (myTrim($("#pan2_password_confirmation").val()) == "") ){
		alert2("Debe ingresar la contrase&ntilde;a actual y la nueva.","cleanPWDs();");
		return;
	}
	if ( myTrim($("#pan2_password").val()) != myTrim($("#pan2_password_confirmation").val()) ){
		alert2("La nueva contrase&ntilde;a y la confirmaci&oacute;n de la misma deben coincidir.","cleanPWDs();");
		return;
	}
	if ( myTrim($("#pan2_current-password").val()) == myTrim($("#pan2_password_confirmation").val()) ){
		alert2("La nueva contrase&ntilde;a debe ser distinta a la contrase&ntilde;a actual.","cleanPWDs();");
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
			if (result == undefined || result.msg == undefined)
				mensaje = "Hubo un error, intentelo nuevamente.";
			else
				mensaje = result.msg;
			alert2(mensaje,"cleanPWDs();");
		},
		error: function(XMLHttpRequest, textStatus, errorThrown){
			on_error_session(XMLHttpRequest, textStatus, errorThrown);
		},
		dataFilter: function (data, type) { return data; }
		});
	
}
function validaDatos(){
	var msg = "";
	if (myTrim($(".pan1_name").val()) == ""){
		msg += "Nombre<br>";
	}
	if (myTrim($(".pan1_lastname").val()) == ""){
		msg += "Apellido<br>";
	}
	if (myTrim($(".pan1_password").val()) == ""){
		msg += "Contrase&ntilde;a<br>";
	}
	
	if (msg != ""){
		alert2("Verifique los campos requeridos:<br>" + msg);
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
				if (result == undefined || result.msg == undefined)
						mensaje = "Hubo un error, intentelo nuevamente.";
				else
						mensaje = result.msg;
				alert2(mensaje,"$('.pan1_password').val('');");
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
	
	if (myTrim($("#email").val()) != ""){
		if (validarMail() == false)
		mensaje += "Debés ingresar un Email valido<br/>";
	}

	if (myTrim($("#provincia").val()) == ""){
			mensaje += "Provincia<br/>";
	}

	if (myTrim($("#localidad").val()) == ""){
		mensaje += "Localidad<br/>";
	}
	if (myTrim($("#altura").val()) == ""){
		mensaje += "Si no tiene el dato de la altura poner Sin Número.<br/>";
	}

	if (myTrim($("#user-destino-cp").val()) == ""){
		mensaje += "CP<br/>";
	}




	if (mensaje != ""){
		alert2("Verifique los campos requeridos:<br>"+mensaje);
		return;
	} else 	{
				
		var poststr  = '_token = ' + el_token;
			poststr += '&apellido=' + $("#apellido").val();
			poststr += '&provincia=' + $("#provincia").val();
			poststr += '&localidad=' + $("#localidad").val();
			poststr += '&email=' + $("#email").val();
			poststr += '&calle=' + $("#calle").val();
			poststr += '&altura=' + $("#altura").val();
			poststr += '&piso=' + $("#piso").val();
			poststr += '&departamento=' + $("#departamento").val();
			poststr += '&cp=' + $("#user-destino-cp").val();
			poststr += '&telefono=' + $("#telefono").val();
			poststr += '&pwd=' + $("#password_pan3").val();
			loading();

			window.jQuery.ajax({
				type: "POST",
				url: la_url + '/actualizainfocliente',
				data: poststr,
				dataType: 'json',
				success: function(result){

					unloading();
					var mensaje = "";
					if (result == undefined || result.msg == undefined)
						mensaje = "Ocurrio un problema, intentelo nuevamente.";
					else
						mensaje = result.msg;
					
					alert2(mensaje);
					if ( (result != undefined) && (result.error != undefined) && (result.error == "0") )
					$("#password_pan3").val("");
				},
				error: function(XMLHttpRequest, textStatus, errorThrown){
					unloading();
					alert2("Hubo un error, intentelo nuevamente.");
				},
				dataFilter: function (data, type) { return data; }
			});
	}
}


function domicilioDatos(){
	
	confirm2("¿Desea actualizar su domicilio remitente?", "domDatos();");
	
}

function domDatos(){
	
	if(!checkReq_remitente())
		return;

	var mensaje = "";	

	var rem_razon  		 	 = $("#remitente-razon").val();
	var rem_provincia  		 = $("#remitente-provincia").val();
	var rem_localidad  		 = $("#remitente-localidad").val();
	var rem_calle      		 = $("#remitente-calle").val();
	var rem_altura     		 = $("#remitente-altura").val();
	var rem_piso       		 = $("#remitente-piso").val();
	var rem_dto        		 = $("#remitente-departamento").val();
	var rem_observ     		 = $("#remitente-observaciones").val();
	var rem_cp    	   		 = $("#remitente-cp").val();
	var rem_cod_area   		 = $("#remitente-cod_area").val();
	var rem_telefono   		 = $("#remitente-telefono").val();
	var rem_cod_area_celular = $("#remitente-cod_area_celular").val();	
	var rem_celular    	     = $("#remitente-celular").val();
	var rem_mail    	     = $("#remitente-mail").val();
	
	if ( myTrim(rem_mail) != ""){
		if ( validarMail('remitente-mail') == false )
		mensaje += "Debés ingresar un Email para Domicilio Remitente valido<br/>";
	}
	
	if (mensaje != ""){
		alert2("Verifique los campos requeridos:<br>" + mensaje);
		return;
	} else 	{		
		var poststr  = '_token = ' + el_token;
			poststr += '&razon=' + rem_razon;
			poststr += '&provincia=' + rem_provincia;
			poststr += '&localidad=' + rem_localidad;
			poststr += '&calle=' + rem_calle;
			poststr += '&altura=' + rem_altura;
			poststr += '&piso=' + rem_piso;
			poststr += '&dto=' + rem_dto;
			poststr += '&observ=' + rem_observ;
			poststr += '&cp=' + rem_cp;
			poststr += '&cod_area=' + rem_cod_area;
			poststr += '&telefono=' + rem_telefono;
			poststr += '&cod_area_celular=' + rem_cod_area_celular;
			poststr += '&celular=' + rem_celular;
			poststr += '&mail=' + rem_mail;
			
			loading();
			
			window.jQuery.ajax({
				type: "POST",
				url: la_url + '/datos-domicilio',
				data: poststr,
				dataType: 'json',
				success: function(result){
					unloading();
					var mensaje = "";
					if (result == undefined || result.msg == undefined)
						mensaje = "Ocurrio un problema, intentelo nuevamente.";
					else {

						mensaje = result.msg;
					}
					
					alert2(mensaje);
					//location.reload();
					
				},
				error: function(XMLHttpRequest, textStatus, errorThrown){
					unloading();
					alert2("Hubo un error, intentelo nuevamente.");
				},
				dataFilter: function (data, type) { return data; }
			});
	}
}

function traerDomicilio(){

	var mensaje = "";	

	loading();
	
	window.jQuery.ajax({
		type: "GET",
		url: la_url + '/traer-domicilio',
		//data: poststr,
		dataType: 'json',
		success: function(result){
			unloading();
			var mensaje = "";
			if (result == undefined || result.msg == undefined){
				mensaje = "Ocurrio un problema, intentelo nuevamente.";
			}else{
			
				//console.log(result.msg);
			
				$("#remitente-razon").val(result.msg.RAZONSOCIAL);
				$("#remitente-provincia").val(result.msg.PROVINCIA);
				$("#remitente-localidad").val(result.msg.LOCALIDAD);
				$("#remitente-calle").val(result.msg.CALLE);
				$("#remitente-altura").val(result.msg.ALTURA);
				$("#remitente-piso").val(result.msg.PISO);
				$("#remitente-departamento").val(result.msg.DEPARTAMENTO);
				$("#remitente-observaciones").val(result.msg.OBSERVACIONES);
				$("#remitente-cp").val(result.msg.CP);
				$("#remitente-cod_area").val(result.msg.COD_AREA_TELEFONO);
				$("#remitente-telefono").val(result.msg.TELEFONO);
				$("#remitente-cod_area_celular").val(result.msg.COD_AREA_CELULAR);	
				$("#remitente-celular").val(result.msg.CELULAR);
				$("#remitente-mail").val(result.msg.EMAIL);
				
				botonActualizarRemitente();
			}			
		},
		error: function(XMLHttpRequest, textStatus, errorThrown){
			unloading();
			alert2("Hubo un error, intentelo nuevamente.");
		},
		dataFilter: function (data, type) { return data; }
	});
}


function pickUpDesactivar(){
	
	document.getElementById( "pickup-activo" ).checked = false;
	
	pickUpDatos("BAJA");

}


function pickUpDatos(accion){
	
	//if( document.getElementById( "pickup-activo" ).checked == false){
	if (accion == "BAJA"){
		confirm2("¿Querés desactivar el domicilio pickup?", "pickUpActualizaDatosBaja();");
		document.getElementById( "pickup-activo" ).checked = true;
	}else{
		pickUpActualizaDatos("");
	}
}
function pickUpActualizaDatosBaja(){ 
	pickUpActualizaDatos("BAJA"); 
}
function pickUpActualizaDatos(accion){

	if(!checkReq_pickup() && accion!="BAJA")
		return;

	var mensaje = "";	

	var pickup_razon  		 	 = $("#pickup-razon").val();
	var pickup_provincia  		 = $("#pickup-provincia").val();
	var pickup_localidad  		 = $("#pickup-localidad").val();
	var pickup_calle      		 = $("#pickup-calle").val();
	var pickup_altura     		 = $("#pickup-altura").val();
	var pickup_piso       		 = $("#pickup-piso").val();
	var pickup_dto        		 = $("#pickup-departamento").val();
	var pickup_observ     		 = $("#pickup-observaciones").val();
	var pickup_cp    	   		 = $("#pickup-cp").val();
	var pickup_cod_area   		 = $("#pickup-cod_area").val();
	var pickup_telefono   		 = $("#pickup-telefono").val();
	var pickup_cod_area_celular  = $("#pickup-cod_area_celular").val();	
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
			
			loading();
			
			window.jQuery.ajax({
				type: "POST",
				url: la_url + '/datos-pickup',
				data: poststr,
				dataType: 'json',
				success: function(result){
					unloading();
					var mensaje = "";
					if (result == undefined || result.msg == undefined)
						mensaje = "Ocurrio un problema, intentelo nuevamente.";
					else {
						mensaje = result.msg;
					}
					
					alert2(mensaje);
					//location.reload();

					// if (result.error != undefined && result.error == "1")
					// alert2(mensaje);
					// else
					// alert2(mensaje,"location.reload();");
					
				},
				error: function(XMLHttpRequest, textStatus, errorThrown){
					unloading();
					alert2("Hubo un error, intentelo nuevamente.");
				},
				dataFilter: function (data, type) { return data; }
			});
	}
}


function mascaraDomicilios(){
	
		//PickUp
		//$('#pickup-altura').mask('99999');
		$('#pickup-piso').mask('AAA');
		$('#pickup-departamento').mask('AAA');
		$('#pickup-cp').mask('0000');
		$('#pickup-cod_area').mask('#0000');
		$('#pickup-cod_area_celular').mask('#0000');
		$('#pickup-telefono').mask('0000000000');
		$('#pickup-celular').mask('0000000000');
		
		//Remitente
		//$('#remitente-altura').mask('99999');
		$('#remitente-piso').mask('AAA');
		$('#remitente-departamento').mask('AAA');
		$('#remitente-cp').mask('0000');
		$('#remitente-cod_area').mask('#0000');
		$('#remitente-cod_area_celular').mask('#0000');
		$('#remitente-telefono').mask('0000000000');
		$('#remitente-celular').mask('0000000000'); 
		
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
			alert2("C&oacute;digo postal de remitente no v&aacute;lido","$('#remitente-cp').val('');");
			return;
	}
}


function checkCpPickUp(){
	if ( ($("#pickup-cp").val() != "") && ($("#pickup-cp").val().length != 4 ) ){
			alert2("C&oacute;digo postal de pickup no v&aacute;lido","$('#pickup-cp').val('');");
			return;
	}
}







function botonActualizarRemitente(){
	var remitente_localidad  		 = $("#remitente-localidad").val();
	var remitente_calle      		 = $("#remitente-calle").val();
	var remitente_altura     		 = $("#remitente-altura").val();

	if( remitente_localidad != '' && remitente_calle != '' && remitente_altura != '' ){
		$("#panel5 #btnActDatosDomicilio").text('Actualizar'); //ES UNA MODIFICACION
	}else{
		$("#panel5 #btnBajaDatosDomicilio").hide(); //ES UNA ALTA
	}
}

function botonActualizarPickup(){
	var pickup_localidad  		 = $("#pickup-localidad").val();
	var pickup_calle      		 = $("#pickup-calle").val();
	var pickup_altura     		 = $("#pickup-altura").val();

	if( pickup_localidad != '' && pickup_calle != '' && pickup_altura != '' ){
		$("#panel5 #btnActDatosPickup").text('Actualizar'); //ES UNA MODIFICACION
	}else{
		$("#panel5 #btnBajaDatosPickup").hide(); //ES UNA ALTA
	}
	
}


function novedadesPickup(){
	$("#panel5 #rowInfoPickUp").css('display',''); //FILA INICIAL DONDE SE MUESTRA EL TEXTO RECIBIDO POR LA NOVEDADES DE PICKUP
	var mensaje = "";	
	loading();
	window.jQuery.ajax({
		type: "GET",
		url: la_url + '/novedades-pickup',
		dataType: 'json',
		success: function(result){
			unloading();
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
					$("#pickup-altura").attr('disabled',false);
					$("#pickup-piso").attr('disabled',false);
					$("#pickup-departamento").attr('disabled',false);
					$("#pickup-observaciones").attr('disabled',false);
					$("#pickup-cp").attr('disabled',false);
					$("#pickup-cod_area").attr('disabled',false);
					$("#pickup-telefono").attr('disabled',false);
					$("#pickup-cod_area_celular").attr('disabled',false);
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
					$("#pickup-altura").attr('disabled',false);
					$("#pickup-piso").attr('disabled',false);
					$("#pickup-departamento").attr('disabled',false);
					$("#pickup-observaciones").attr('disabled',false);
					$("#pickup-cp").attr('disabled',false);
					$("#pickup-cod_area").attr('disabled',false);
					$("#pickup-telefono").attr('disabled',false);
					$("#pickup-cod_area_celular").attr('disabled',false);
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
					$("#pickup-altura").attr('disabled',false);
					$("#pickup-piso").attr('disabled',false);
					$("#pickup-departamento").attr('disabled',false);
					$("#pickup-observaciones").attr('disabled',false);
					$("#pickup-cp").attr('disabled',false);
					$("#pickup-cod_area").attr('disabled',false);
					$("#pickup-telefono").attr('disabled',false);
					$("#pickup-cod_area_celular").attr('disabled',false);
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
					$("#pickup-altura").attr('disabled','disabled');
					$("#pickup-piso").attr('disabled','disabled');
					$("#pickup-departamento").attr('disabled','disabled');
					$("#pickup-observaciones").attr('disabled','disabled');
					$("#pickup-cp").attr('disabled','disabled');
					$("#pickup-cod_area").attr('disabled','disabled');
					$("#pickup-telefono").attr('disabled','disabled');
					$("#pickup-cod_area_celular").attr('disabled','disabled');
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
					$("#pickup-altura").attr('disabled',false);
					$("#pickup-piso").attr('disabled',false);
					$("#pickup-departamento").attr('disabled',false);
					$("#pickup-observaciones").attr('disabled',false);
					$("#pickup-cp").attr('disabled',false);
					$("#pickup-cod_area").attr('disabled',false);
					$("#pickup-telefono").attr('disabled',false);
					$("#pickup-cod_area_celular").attr('disabled',false);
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
				unloading();
			
				alert2("Hubo un error, al consultar el estado de domicilio pickup.");
				$("#pickup-razon").attr('disabled','disabled');
				$("#pickup-provincia").attr('disabled','disabled');
				$("#pickup-localidad").attr('disabled','disabled');
				$("#pickup-calle").attr('disabled','disabled');
				$("#pickup-altura").attr('disabled','disabled');
				$("#pickup-piso").attr('disabled','disabled');
				$("#pickup-departamento").attr('disabled','disabled');
				$("#pickup-observaciones").attr('disabled','disabled');
				$("#pickup-cp").attr('disabled','disabled');
				$("#pickup-cod_area").attr('disabled','disabled');
				$("#pickup-telefono").attr('disabled','disabled');
				$("#pickup-cod_area_celular").attr('disabled','disabled');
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
	
	confirm2("&iquest;Est&aacute;s seguro que dese&aacute;s dar de baja el domicilio Remitente?","domBaja();");
	
}

function diasPickup(){
	
	var mensaje = "";	
	loading();
	
	window.jQuery.ajax({
		type: "GET",
		url: la_url + '/dias-pickup',
		//data: poststr,
		dataType: 'json',
		success: function(result){
			unloading();
			var mensaje = "";
			if (result == undefined || result.msg == undefined){
				mensaje = "Ocurrio un problema, intentelo nuevamente.";
			}else{
				//console.log();
					
			
			}
		},
		error: function(XMLHttpRequest, textStatus, errorThrown){ 
			unloading();
			alert2("Hubo un error, intentelo nuevamente.");
		},
		dataFilter: function (data, type) { return data; }
	});
}

function horariosPickup(){
	var mensaje = "";	
	loading();
	
	window.jQuery.ajax({
		type: "GET",
		url: la_url + '/horarios-pickup',
		//data: poststr,
		dataType: 'json',
		success: function(result){
			unloading();
			var mensaje = "";
			if (result == undefined || result.msg == undefined){
				mensaje = "Ocurrio un problema, intentelo nuevamente.";
			}else{
				
			
			}
		},
		error: function(XMLHttpRequest, textStatus, errorThrown){
			unloading();
			alert2("Hubo un error, intentelo nuevamente.");
		},
		dataFilter: function (data, type) { return data; }
	});

}


function domBaja(){

	var mensaje = "";	
	loading();
	
	window.jQuery.ajax({
		type: "GET",
		url: la_url + '/baja-domicilio',
		//data: poststr,
		dataType: 'json',
		success: function(result){
			unloading();
			var mensaje = "";
			if (result == undefined || result.msg == undefined){
				mensaje = "Ocurrio un problema, intentelo nuevamente.";
			}else{
				
				$("#remitente-razon").val(result.msg.RAZONSOCIAL);	
				$("#remitente-provincia").val(result.msg.PROVINCIA);
				$("#remitente-localidad").val(result.msg.LOCALIDAD);
				$("#remitente-calle").val(result.msg.CALLE);
				$("#remitente-altura").val(result.msg.ALTURA);
				$("#remitente-piso").val(result.msg.PISO);
				$("#remitente-departamento").val(result.msg.DEPARTAMENTO);
				$("#remitente-observaciones").val(result.msg.OBSERVACIONES);
				$("#remitente-cp").val(result.msg.CP);
				$("#remitente-cod_area").val(result.msg.COD_AREA_TELEFONO);
				$("#remitente-telefono").val(result.msg.TELEFONO);
				$("#remitente-cod_area_celular").val(result.msg.COD_AREA_CELULAR);	
				$("#remitente-celular").val(result.msg.CELULAR);
				$("#remitente-mail").val(result.msg.EMAIL);
				$("#panel5 #btnActDatosDomicilio").text('Guardar');
				$("#panel5 #btnBajaDatosDomicilio").hide();

			}
		},
		error: function(XMLHttpRequest, textStatus, errorThrown){
			unloading();
			alert2("Hubo un error, intentelo nuevamente.");
		},
		dataFilter: function (data, type) { return data; }
	});
}


function traerPickUp(){

	var mensaje = "";	

	loading();
	
	window.jQuery.ajax({
		type: "GET",
		url: la_url + '/traer-pickup',
		//data: poststr,
		dataType: 'json',
		success: function(result){
			unloading();
			var mensaje = "";
			if (result == undefined || result.datos == undefined){
				mensaje = "Ocurrio un problema, intentelo nuevamente.";
			}else{
				
				$("#pickup-razon").val(result.datos.RAZONSOCIAL);				
				$("#pickup-provincia").val(result.datos.PROVINCIA);
				$("#pickup-localidad").val(result.datos.LOCALIDAD);
				$("#pickup-calle").val(result.datos.CALLE);
				$("#pickup-altura").val(result.datos.ALTURA);
				$("#pickup-piso").val(result.datos.PISO);
				$("#pickup-departamento").val(result.datos.DEPARTAMENTO);
				$("#pickup-observaciones").val(result.datos.OBSERVACIONES);
				$("#pickup-cp").val(result.datos.CP);
				$("#pickup-cod_area").val(result.datos.COD_AREA_TELEFONO);
				$("#pickup-telefono").val(result.datos.TELEFONO);
				$("#pickup-cod_area_celular").val(result.datos.COD_AREA_CELULAR);	
				$("#pickup-celular").val(result.datos.CELULAR);
				$("#pickup-mail").val(result.datos.EMAIL);
				if ( $("#pickup-dias option").length == 1 )				// kb-105 new line
				var kb_105 = $("#pickup-dias").val();					// kb-105 new line
				else 													// kb-105 new line
				$("#pickup-dias").val(result.datos.DIA_SEMANA);			// kb-105
				$("#pickup-horario").val(result.datos.RANGO_HORARIO);	// kb-105
				$("#tienePickUp").val(result.datos.PICKUP);
				//console.log(result.datos.ACTIVO);
			
				if(result.datos.ACTIVO == 1){
					document.getElementById( "pickup-activo").checked = true;
					botonActualizarPickup();
				}else{
					document.getElementById( "pickup-activo").checked = false;
				}			
			}
		},
		error: function(XMLHttpRequest, textStatus, errorThrown){
			unloading();
			alert2("Hubo un error, intentelo nuevamente.");
		},
		dataFilter: function ( data, type ) { return data; }
	});
}

function checkReq_pickup(){
	
	var mensaje = "";
	mensaje += checkCampos_pickup();

	if (mensaje == ""){			
		return true;
	} else {
		alert2("Por favor revise los campos:<br/>" + mensaje);
		return false;
	}
}

function checkReq_remitente(){
	
	var mensaje = "";
	mensaje += checkCampos_remitente();

	if (mensaje == ""){			
		return true;
	} else {
		alert2("Por favor revise los campos:<br/>" + mensaje);
		return false;
	}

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
					
		if (myTrim($("#pickup-provincia").val()) == "") mensaje += "Provincia de Pickup<br/>";
		
	
		if (myTrim($("#pickup-localidad").val()) == ""){
			mensaje += "Localidad de pickup<br/>";
		} else 	{
			if (validar_letraynros($("#pickup-localidad").val()) == false)
				mensaje += "La localidad de pickup solo acepta letras y n&uacute;meros.<br/>";
		}
		
		if (myTrim($("#pickup-calle").val()) == "")
			mensaje += "Calle de pickup<br/>";
		
		if (myTrim($("#pickup-altura").val()) == "")
			mensaje += "Altura de pickup<br/>";
	
		if ( (myTrim($("#pickup-cp").val()) == "") )
			mensaje += "C&oacute;digo postal de pickup<br/>";
		
		if ( (myTrim($("#pickup-cp").val()) != "") && ($("#pickup-cp").val().length != 4 )  )
			mensaje += "C&oacute;digo postal de pickup no v&aacute;lido<br/>";
		
		if ( (Number(PICKUP_CP_MIN_CONTROL)) && (myTrim($("#pickup-cp").val()) != "") && ($("#pickup-cp").val().length == 4 ) && (Number($("#pickup-cp").val()) < Number(PICKUP_CP_MIN_CONTROL))  )
			mensaje += "Tu domicilio no se encuentra dentro de la zona de retiro. Ingrese otro domicilio o Cancele. Disculpe las molestias.<br/>";
		
		if ( (Number(PICKUP_CP_MAX_CONTROL)) && (myTrim($("#pickup-cp").val()) != "") && ($("#pickup-cp").val().length == 4 ) && (Number($("#pickup-cp").val()) > Number(PICKUP_CP_MAX_CONTROL))  )
			mensaje += "Tu domicilio no se encuentra dentro de la zona de retiro. Ingrese otro domicilio o Cancele. Disculpe las molestias.<br/>";
		
		/*
		if ( ($("#pickup-cod_area").val() != "") || ($("#pickup-telefono").val() != "") ){
			if (($("#pickup-cod_area").val().length <= 1 ) || ( $("#pickup-cod_area").val().length >= 5 )) mensaje += "Código de Area de tel&eacute;fono de pickup incorrecto, debe contener entre 2 y 4 caracteres<br/>";
			if (($("#pickup-telefono").val().length <= 5 ) || ($("#pickup-telefono").val().length >= 11 )) mensaje += "Tel&eacute;fono de pickup incorrecto, debe contener entre 6 y 10 caracteres<br/>";
		}
		*/

		if (($("#pickup-cod_area_celular").val().length <= 1 ) || ( $("#pickup-cod_area_celular").val().length >= 5 )) mensaje += "Código de Área Celular de pickup incorrecto, debe contener entre 2 y 4 caracteres<br/>";
		if (($("#pickup-celular").val().length <= 5 ) || ($("#pickup-celular").val().length >= 11 )) mensaje += "Teléfono Celular de pickup incorrecto, debe contener entre 6 y 10 caracteres<br/>";
	
	
		//Cod de area valida numeros
		if (myTrim($("#pickup-cod_area").val()) != ""){
				if (validar_numero2($("#pickup-cod_area").valorPrimitiva()) == false)
					mensaje += "El código de área del teléfono fijo pickup debe ser num&eacute;rico<br/>";
		}
		if (myTrim($("#pickup-cod_area_celular").val()) != ""){
				if (validar_numero2($("#pickup-cod_area_celular").valorPrimitiva()) == false)
					mensaje += "El código de área del celular pickup debe ser num&eacute;rico<br/>";
		}
		
		//Telefono valida numeros
		if (myTrim($("#pickup-telefono").valorPrimitiva()) != ""){
				if (validar_numero2($("#pickup-telefono").valorPrimitiva()) == false)
					mensaje += "El tel&eacute;fono pickup debe ser num&eacute;rico<br/>";
		}
		
		//Celular valida numeros
		if (myTrim($("#pickup-celular").valorPrimitiva()) != ""){
				if (validar_numero2($("#pickup-celular").valorPrimitiva()) == false)
					mensaje += "El tel&eacute;fono celular pickup debe ser num&eacute;rico<br/>";
		}
		if ( (myTrim($("#pickup-mail").val()) == "") || (!validarMail("pickup-mail")) ){
			mensaje += "Mail pickup (Debe ser v&aacute;lido)<br/>";
		}
		return mensaje;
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
		
		if (myTrim($("#remitente-altura").val()) == "")
			mensaje += "Altura de remitente<br/>";
	
		if ( (myTrim($("#remitente-cp").val()) == "") )
			mensaje += "C&oacute;digo postal de remitente<br/>";
		
		if ( (myTrim($("#remitente-cp").val()) != "") && ($("#remitente-cp").val().length != 4 )  )
			mensaje += "C&oacute;digo postal de remitente no v&aacute;lido<br/>";
		
		/*
		if ( ($("#remitente-cod_area").val() != "") || ($("#remitente-telefono").val() != "") ){
			if (($("#remitente-cod_area").val().length <= 1 ) || ( $("#remitente-cod_area").val().length >= 5 )) mensaje += "Código de Area de tel&eacute;fono de remitente incorrecto, debe contener entre 2 y 4 caracteres<br/>";
			if (($("#remitente-telefono").val().length <= 5 ) || ($("#remitente-telefono").val().length >= 11 )) mensaje += "Tel&eacute;fono de remitente incorrecto, debe contener entre 6 y 10 caracteres<br/>";
		}
		*/

		if (($("#remitente-cod_area_celular").val().length <= 1 ) || ( $("#remitente-cod_area_celular").val().length >= 5 )) mensaje += "Código de Área Celular de remitente incorrecto, debe contener entre 2 y 4 caracteres<br/>";
		if (($("#remitente-celular").val().length <= 5 ) || ($("#remitente-celular").val().length >= 11 )) mensaje += "Teléfono Celular de remitente incorrecto, debe contener entre 6 y 10 caracteres<br/>";
	
	
		//Cod de area valida numeros
		if (myTrim($("#remitente-cod_area").val()) != ""){
				if (validar_numero2($("#remitente-cod_area").valorPrimitiva()) == false)
					mensaje += "El código de área del teléfono fijo remitente debe ser num&eacute;rico<br/>";
		}
		if (myTrim($("#remitente-cod_area_celular").val()) != ""){
				if (validar_numero2($("#remitente-cod_area_celular").valorPrimitiva()) == false)
					mensaje += "El código de área del celular remitente debe ser num&eacute;rico<br/>";
		}
		
		//Telefono valida numeros
		if (myTrim($("#remitente-telefono").valorPrimitiva()) != ""){
				if (validar_numero2($("#remitente-telefono").valorPrimitiva()) == false)
					mensaje += "El tel&eacute;fono remitente debe ser num&eacute;rico<br/>";
		}
		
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
				 	}

				 	console.log(sucursalesLockersProvincia);

					$("#suc_adic").val(valordefault);	
					if (typeof valordefault !== 'undefined'){	
						sucursalOrigen = busquedaEnDatos(sucus, valordefault);
						initMap();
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

	loading();
	window.jQuery.ajax({
		type: "POST",
		url: la_url + '/checkcp',
		data: poststr,
		dataType: 'json',
		success: function(result){

			unloading();
			var mensaje = "";
			if (result == undefined || result.msg == undefined){
				mensaje = "Hubo un error, intentalo nuevamente.";
				return 0;
			}

			mensaje = result.msg;



			if (result.error == 1){
				alert2("El c&oacute;digo postal no corresponde con la provincia seleccionada .", "$('#cp').val('')");
				$("#user-destino-cp").val('');
				return 0;
			}
			if (result.error == "0"){
				hashcps[combinatoria] = "OK";
				return 1;
			}

		},
		error: function(XMLHttpRequest, textStatus, errorThrown){
			unloading();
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
