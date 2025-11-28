//V20181207GC
function checkCondImpo(valor){
	$("#obs_agente").val("");
	$(".grupoexentopercep").hide();
	$(".grupovaloresexento").hide();
	$(".grupoAgentePercepcion").hide();
	$("#esexento").val("");
	
	if (valor == "RESPINSCAGENTE"){
		$(".grupoAgentePercepcion").show();
	}
	if (valor == "RI"){
		$(".grupoexentopercep").show();
		$(".grupoAgentePercepcion").hide()
	}
}
function checkEsExento(valor){
	$("#nroCertificadoExencion").val("");
	$("#tasaExencion").val("");
	$("#fechaInicioExento").val("");
	$("#fechaHastaExento").val("");
	if (valor == "1"){
		$(".grupovaloresexento").show();
	} else {
			$(".grupovaloresexento").hide();
	}	
}
function checkMismosDatos(opcion){
	if ((document.getElementById("chkmismosdatos").checked) || (opcion == true)){
		$("#nombre").val($("#nombre_hidden").val());
		$("#apellido").val($("#apellido_hidden").val());
		$("#email").val($("#email_hidden").val());
	}else {
			$("#nombre").val("");
			$("#apellido").val("");
			$("#email").val("");
	}
}
function guardarDatos(){
	if ($("#condicion_impositiva").val() == null) { $("#condicion_impositiva").val(""); }
	var inputs = "tipo_documento,condicion_impositiva,telefono,calle,altura,provincia,localidad,cp";
	var inputslabel = "Tipo de Documento,Condicion impositiva,Telefono,Calle,Altura,Provincia,Localidad,Cod.Postal";
	var mensaje = "";
	
	if ( (hashtipodocumento[$("#tipo_documento").val()] != "CUIT") && (hashtipodocumento[$("#tipo_documento").val()] != "80") ){
		inputs = "apellido,nombre,documento," + inputs;
		inputslabel = "Apellido,Nombre,Documento," + inputslabel;
	} else {
			inputs = "apellido,documento," + inputs;
			inputslabel = "Raz&oacute;n Social,Documento," + inputslabel;
	}
	
	inputs = inputs.split(",");
	inputslabel = inputslabel.split(",");
	for (var i=0;i<inputs.length;i++){
		if (myTrim($("#"+inputs[i]).val()) == "")
			mensaje += inputslabel[i] + "<br/>";
		
		if ( (inputs[i] == "cp") && (myTrim($("#"+inputs[i]).val()) != "") && ( (!Number($("#"+inputs[i]).val())) || ($("#"+inputs[i]).val().length != 4) ) ){
			mensaje += "El C&oacute;digo postal debe ser v&aacute;lido<br/>";
		}
	}
	if (validar_numero2($("#telefono").val()) == false)
	mensaje += "Debés ingresar un tel&eacute;fono v&aacute;lido<br/>";

	if ( ($("#condicion_impositiva").val() == "RESPINSCAGENTE") && (myTrim($("#obs_agente").val()) == "") )
	mensaje += "Ingrese RG<br/>";
	
	if ( ($("#condicion_impositiva").val() == "RI") && ($("#esexento").val() == "") ){
		mensaje += "Exento de percepci&oacute;n<br/>";
	}

	if ( ($("#condicion_impositiva").val() == "RI") && ($("#esexento").val() == "1") ){
		
			if ($("#nroCertificadoExencion").val() == "")
			mensaje += "Nro de certificado exenci&oacute;n<br/>";
			if ( ($("#tasaExencion").val() == "") || ( ($("#tasaExencion").val() != "0") && (!Number($("#tasaExencion").val())) ) ){
			mensaje += "Tasa de Exenci&oacute;n no v&aacute;lida<br/>";
			} else {
				var tasaok = false;
				if ( (Number($("#tasaExencion").val()) >= 0) && (Number($("#tasaExencion").val()) <= 100) ){
					tasaok = true;
				}
				if (tasaok != true)
				mensaje += "Tasa de Exenci&oacute;n no v&aacute;lida (Rango 0 a 100)<br/>";
			}
			if ($("#fechaInicioExento").val() == "")
			mensaje += "Fecha de Inicio exento<br/>";
			if ($("#fechaHastaExento").val() == "")
			mensaje += "Fecha hasta exento<br/>";
			/*
			if ( ($("#fechaInicioExento").val() != "") && ($("#fechaHastaExento").val() != "") ){
				var vfdesde = $("#fechaInicioExento").val().split("/");
				var fdesde = Number(vfdesde[2]+vfdesde[1]+vfdesde[0]);
				
				var vfhasta = $("#fechaHastaExento").val().split("/");
				var fhasta = Number(vfhasta[2]+vfhasta[1]+vfhasta[0]);
				
				if (fhasta <= fdesde)
				mensaje += "La fecha de fin exento debe ser mayor a la fecha de inicio exento.<br/>";
			
			}*/
			if ( restaFechaStr( $('#fechaHastaExento').val() , $('#fechaInicioExento').val() ) < 0 ) {
				alert2('Error de ingreso: Fecha de exento Hasta es menor que Fecha Desde');
				return false;
			}
	}
	
	if (validarMail() == false)
	mensaje += "Debés ingresar un Email valido<br/>";

	if ($("#documento").cleanVal() != ""){
		if (  ($("#tipo_documento").val() == "") || (hashtipodocumento[$("#tipo_documento").val()] == "DNI") || (hashtipodocumento[$("#tipo_documento").val()] == "96") ){
			
			if ( ($("#documento").cleanVal().length > 8) || ($("#documento").cleanVal().length < 7) || (validar_numero2($("#documento").cleanVal()) == false) )
				mensaje += "Debés ingresar un DNI valido<br/>";
			
		}	else	{
						$("#cuilok").val("");
						$('#documentohidden').val($('#documento').cleanVal());
						fnValidaCuil("documentohidden");
						if ($("#cuilok").val().toUpperCase() != "SI"){
							mensaje += "Deb&eacute;s ingresar un CUIL v&aacute;lido<br/>";
						} else 	{
									if ( (hashtipodocumento[$("#tipo_documento").val()] == "CUIL") || (hashtipodocumento[$("#tipo_documento").val()] == "86") ){
										var documentocuil = $("#documento").cleanVal();
										if (documentocuil.substr(0,1) == "3"){
											//INGRESO UN CUIT EN VEZ DE CUIL
											mensaje += "Deb&eacute;s ingresar un CUIL v&aacute;lido.<br/>";
										}
									}
								}	
					}
	}
	if (mensaje != ""){
		alert2("Verifique los siguientes campos<br/>" + mensaje);
	} else 	{
			loading();
			var poststr = '_token = ' + eltoken;
			
			if ( (hashtipodocumento[$("#tipo_documento").val()] == "CUIT") || (hashtipodocumento[$("#tipo_documento").val()] == "80") )
				poststr += '&nombre=';
			else
				poststr += '&nombre=' + $("#nombre").val();
			
			poststr += '&apellido=' + $("#apellido").val();
			poststr += '&email=' + $("#email").val();
			poststr += '&telefono=' + $("#telefono").val();
			poststr += '&condicion_impositiva=' + $("#condicion_impositiva").val();
			poststr += '&obs_agente=' + $("#obs_agente").val();
			poststr += '&documento=' + $("#documento").cleanVal();
			poststr += '&tipo_documento=' + $("#tipo_documento").val();
			poststr += '&tipo_documento_codigo=' + hashtipodocumento[$("#tipo_documento").val()];
			poststr += '&calle=' + $("#calle").val();
			poststr += '&altura=' + $("#altura").val();
			poststr += '&piso=' + $("#piso").val();
			poststr += '&departamento=' + $("#departamento").val();
			poststr += '&provincia=' + $("#provincia").val();
			poststr += '&localidad=' + $("#localidad").val();
			poststr += '&localidadtxt=' + $("#localidad option:selected").text();
			poststr += '&cp=' + $("#cp").val();
			poststr += '&EXENTOPERCEPCION=' + $("#esexento").val();
			poststr += '&NROCERTIFICADOEXENCION=' + $("#nroCertificadoExencion").val();
			poststr += '&TASAEXENCION=' + $("#tasaExencion").val();
			poststr += '&FECHADESDEEXENTO=' + $("#fechaInicioExento").val();
			poststr += '&FECHAHASTAEXENTO=' + $("#fechaHastaExento").val();
			poststr += '&email_hidden=' +$("#email_hidden").val();
            
			document.getElementById("botonGuardar").disabled = true;
			document.getElementById("botonGuardar").innerHTML  = "Guardando...";

			window.jQuery.ajax({
			type: "POST",
			url: url + '/datosadicSet',
			data: poststr,
			dataType: 'json',
			success: function(result){
				unloading();
				document.getElementById("botonGuardar").disabled = false;
				document.getElementById("botonGuardar").innerHTML  = "Guardar datos";
				var mensaje = "";
				if (result == undefined || result.msg == undefined)
					mensaje = "Ocurrió un error, intentalo nuevamente.";
				else
					mensaje = result.msg;
				
				if (redirectenvio == "1"){
					
					if (result.error != "0") {
						//alert2("Se produjo un error en el registro del cliente, vuelva a intentar en unos minutos.",'logout();');
						alert2("Se produjo un error en el registro del cliente. "+"<br>"+mensaje);						
					}	
					else{
						alert2(mensaje,'recarga()');
					}
					
				} 
				else {
					alert2(mensaje);
					if (result.error == "0"){
						soloLectura();
					}
				}
			},
			error: function(XMLHttpRequest, textStatus, errorThrown){
				unloading();
				document.getElementById("botonGuardar").disabled = false;
				document.getElementById("botonGuardar").innerHTML  = "Guardar datos";
				on_error_session(XMLHttpRequest, textStatus, errorThrown);
			},
			dataFilter: function (data, type) { return data; }
			});
		}
}
function recarga(){
	//window.location.href = url + redireccion;
	window.location.href = urlmessage_home; // kb-132 urldashboard por urlmessage_home
}

function logout(){
	window.location.href = urllogout;
}
function cambiarTipoDoc(){
	$('#documento').val('');
	if ($("#tipo_documento").val() == "") { $(".claseNombre").show(); return; }
	if ( (hashtipodocumento[$("#tipo_documento").val()] == "CUIT") || (hashtipodocumento[$("#tipo_documento").val()] == "80") ){
		$(".claseNombre").hide();
		$(".cksApellidoRazonSocial").html('Raz&oacute;n Social');
	} else {
		$(".claseNombre").show();
		$(".cksApellidoRazonSocial").html('Apellido');
	}
	
	if ( ($("#tipo_documento").val() == "") || (hashtipodocumento[$("#tipo_documento").val()] == "DNI") || (hashtipodocumento[$("#tipo_documento").val()] == "96") ){
		$('#documento').mask('00000000');
	} else {
		$('#documento').mask('00-00000000-0');
	}
	$(".clsTipoDocumentoTxt").html($("#tipo_documento option:selected" ).text());
}
function cambioProvincia(){
		var provincia = jQuery('#provincia').val();
		$("#cp").val("");
		if (provincia == "") return;
		$("#localidad").html('<option value="" id="optionlocdefault" selected="selected">Cargando...</option>');
		jQuery.ajax({
			type: "post",
			url: url+'/localidades/'+provincia,
			data:'_token = ' + eltoken,
			success: function( msg ) {
			   for(var i = 0; i< msg.length; i++ ){
					 $("#localidad").append("<option value= "+msg[i].codigo+">"+msg[i].nombre+"</option>");
			   }
			   $("#optionlocdefault").html("Seleccionar...");
			   if (localidad_edit != ""){
				   $("#localidad").val(localidad_edit);
				   localidad_edit = "";
			   }
			}
		});
		$("#cp").val("");
}
function soloLectura(){
	$(".btnguardar").hide();
	var inputs = "apellido,nombre,documento,tipo_documento,condicion_impositiva,telefono,calle,altura,provincia,localidad,cp,email,esexento,nroCertificadoExencion,tasaExencion,fechaInicioExento,fechaHastaExento,piso,departamento";
	inputs = inputs.split(",");
	for (var i=0;i<inputs.length;i++){
		document.getElementById(inputs[i]).disabled = true;
	}	
}
jQuery(document).ready(function(){
	$.ajaxSetup({    
	//headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')}
	headers: {'X-CSRF-TOKEN': eltoken}
	});
	jQuery("#provincia" ).change(function () {
		cambioProvincia();
	});
	document.getElementById("chkmismosdatos").checked = false;
	
	$('#fechaInicioExento').datepicker({language: 'spa'});
	$('#fechaHastaExento').datepicker({language: 'spa'});
	
	$("#fechaInicioExento").val("");
	$("#fechaHastaExento").val("");
	
	$("#nombre").val("");
	$("#apellido").val("");
	$("#email").val("");
	$("#telefono").val("");
	$("#condicion_impositiva").val("");
	$("#obs_agente").val("");
	$("#documento").val("");
	$('#documentohidden').val("");
	$("#calle").val("");
	$("#altura").val("");
	$("#piso").val("");
	$("#departamento").val("");
	$("#provincia").val("");
	$("#localidad").val("");
	$("#cp").val("");
	$("#tipo_documento").val(hashtipodocumentocodigo["96"]);
	
	$("#esexento").val("0");
	$("#tasaExencion").val("");
	$("#fechaInicioExento").val("");
	$("#fechaHastaExento").val("");
	$("#nroCertificadoExencion").val(NROCERTIFICADOEXENCION);
	
	$("#condicion_impositiva").val("CONSUMIDORFINAL");
	document.getElementById("condicion_impositiva").readOnly = true;
	checkCondImpo("CONSUMIDORFINAL");
	checkEsExento("0");
	
	editMode();
	$(".divMismosDatos").hide();
	
	if (tienedatos == "1")
	soloLectura();

	$("#btnVolverHeader").attr("onclick","window.location.href='" + la_url + "/home';");
	$("#btnVolverHeader").attr("href","");
	setTimeout("cambiarTipoDoc();",1000);
});
var hashcps = new Object();
function checkcp(){
	if ( ($("#provincia").val() == "") || ($("#cp").val() == "") ){
		return;
	}
	var combinatoria = $("#provincia").val() + "-" + $("#cp").val();
	if ( (hashcps[combinatoria] != undefined) && (hashcps[combinatoria] == "OK") ){
		return;
	}
	
	var poststr = '_token=' + eltoken;
		poststr += '&prov=' + $("#provincia").val();
		poststr += '&cp='   + $("#cp").val();
	
	loading();
	window.jQuery.ajax({
	type: "POST",
	url: url + '/checkcp',
	data: poststr,
	dataType: 'json',
	success: function(result){
		unloading();
		var mensaje = "";
		if (result == undefined || result.msg == undefined)
			mensaje = "Hubo un error, intentalo nuevamente.";
		else
			mensaje = result.msg;
		
		if (result.error == 1){
			alert2("El c&oacute;digo postal no corresponde con la provincia seleccionada.", "$('#cp').val('')");
		}
		if (result.error == "0"){
			hashcps[combinatoria] = "OK";
		}
	},
	error: function(XMLHttpRequest, textStatus, errorThrown){
		unloading();
		on_error_session(XMLHttpRequest, textStatus, errorThrown);
	},
	dataFilter: function (data, type) { return data; }
	});	
}