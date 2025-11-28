/*
20180614GC
*/
jQuery(document).ready(function(){
	$('.dropdown').click(function(e){
		if ($(this).hasClass('open'))
			$(this).removeClass('open');
		else
			$(this).addClass('open');
	});
	activarLink('usuario');
	if (msg != ""){
		if (msg.indexOf("TODOOK") != -1)
			alert2(msg,"irDash();");
		else
			alert2(msg);
	}
	
	if (usatn == "N"){
		$('#destino_cp').mask('0000',{reverse:true});
		$("#nombre_des").val("");
		$("#calle_des").val("");
		$("#destino_localidad").val("");
		$("#destino_cp").val("");
		$("#destino_provincia").val("");
		$("#tn").val("");
		$("#importe").val("");
		$("#valor").val("");
		$("#tipoProducto").val("");
	}
	$("#detalle").val("");
	$("#asunto").val(asunto);
	$("#descripcion").val("");
	////if ( $('#documento').val().length == 11 ) // kb-172 - add line. //// kb-172 - b - comments
	////$('#documento').mask('00-00000000-0'); //// kb-172 - b - comments
	// checkNro("importe");
	// $('#importe').mask('AAAAAAPDD', {'translation': {
	// 	 A: {pattern: /[0-9]/, optional: true}
	// 	,P: {pattern: /[,]/}
	// 	,D: {pattern: /[0-9]/}
	//   }
	// });
	checkNro("valor");
	$('#valor').mask('AAAAAAPDD', {'translation': {
		 A: {pattern: /[0-9]/, optional: true}
		,P: {pattern: /[,]/}
		,D: {pattern: /[0-9]/}
	  }
	});
	
	
});
function atrasreclamo(){
	document.location.href = reclamosform;
}
function checkNro(id){
	var valor = $("#"+id).val();
	if (valor == ",") valor = "0";
	valor = Number(valor.replace(",",".")) + "";
	$("#"+id).val(valor.replace(".",","));
}

function agregaBorde(elemento) {
	hijo = "input"
	if(elemento.find('select').length>0) {
		hijo = "select"
	}
	if(elemento.find('textarea').length>0) {
		hijo = "textarea"
	}
	elemento.find(hijo).addClass('border border-danger');
}

function quitaBorde(elemento) {
	hijo = "input"
	if(elemento.find('select').length>0) {
		hijo = "select"
	}
	if(elemento.find('textarea').length>0) {
		hijo = "textarea"
	}
	elemento.find(hijo).removeClass('border border-danger');
}

function enviar(emarsys_info){
	var	mensaje = "";
	$("#btn-save-oficio").prop('disabled', true);
	$("#small-oficio-errors").html(' ');
	var error = false;

	
	//REMITENTE
	if (myTrim($("#fgnombre input").val()) == ""){
		mensaje = "*Raz&oacute;n social<br/>";
		
		agregaBorde($("#fgnombre"))
		error = true;
		$('#div-oficio-errors').removeClass('d-none');
		$("#small-oficio-errors").append(mensaje);

	} else {
		quitaBorde($("#fgnombre"))
	}

	if (myTrim($("#documento").val()) == ""){
		mensaje = "*DNI / CUIT / CUIL<br/>"; // kb-172 - b - add DNI

		agregaBorde($("#fgdocumento"))
		error = true;
		$('#div-oficio-errors').removeClass('d-none');
		$("#small-oficio-errors").append(mensaje);
	
	} else 	{
		quitaBorde($("#fgdocumento"))
		
				////fnValidaCuil("documento"); //// kb-172 - b - comments
				////if ( ($("#cuilok").val() == "no") || (myTrim($("#documento").val()).length < 11) ){
					////mensaje += "Debe ingresar un CUIT/CUIL v&aacute;lido<br/>";
					////$("#fgdocumento").addClass("has-error");
				////}
			}			
	
	if (myTrim($("#calle").val()) == ""){
	mensaje = "*Direcci&oacute;n f&iacute;sica<br/>";
		
	agregaBorde($("#fgcalle-domicilio"))
	error = true;
	$('#div-oficio-errors').removeClass('d-none');
	$("#small-oficio-errors").append(mensaje);

	} else {
		quitaBorde($("#fgcalle-domicilio"))
	}

	
	

	
	
	if (validarMail() == false){
	mensaje = "*Correo electr&oacute;nico (Debe ingresar un Email v&aacute;lido)<br/>";
	

	agregaBorde($("#fgemail"))
	error = true;
	$('#div-oficio-errors').removeClass('d-none');
	$("#small-oficio-errors").append(mensaje);

	} else {
		quitaBorde($("#fgemail"));
	}
	
	if (myTrim($("#telefono").val()) == ""){
	mensaje = "*Tel&eacute;fono<br/>";
	

	agregaBorde($("#fgtelefono"))
	error = true;
	$('#div-oficio-errors').removeClass('d-none');
	$("#small-oficio-errors").append(mensaje);

	} else {
		quitaBorde($("#fgtelefono"))
	}
	
	//DESTINATARIO
	/*
	if (myTrim($("#nombre_des").val()) == ""){
	mensaje += "Nombre del destinatario<br/>";
	$("#fgnombre_des").addClass("has-error");
	}
	
	if (myTrim($("#calle_des").val()) == ""){
	mensaje += "Domicilio del destinatario<br/>";
	$("#fgcalle_des").addClass("has-error");
	}
	
	if (myTrim($("#destino_localidad").val()) == ""){
	mensaje += "Localidad del destinatario<br/>";
	$("#fgdestino_localidad").addClass("has-error");
	}
	
	if (myTrim($("#destino_cp").val()) == ""){
	mensaje += "C&oacute;digo postal del destinatario<br/>";
	$("#fgdestino_cp").addClass("has-error");
	}
	
	if (myTrim($("#destino_provincia").val()) == ""){
	mensaje += "Provincia del destinatario<br/>";
	$("#fgdestino_provincia").addClass("has-error");
	}
	
	//DATOS DEL SERVICIO
	if (myTrim($("#tn").val()) == ""){
	mensaje += "TN<br/>";
	$("#fgtn").addClass("has-error");
	}
	
	if (myTrim($("#importe").val()) == ""){
	mensaje += "Importe abonado<br/>";
	$("#fgimporte").addClass("has-error");
	}
	
	if (myTrim($("#valor").val()) == ""){
	mensaje += "Valor del contenido<br/>";
	$("#fgvalor").addClass("has-error");
	}
		
	*/
	
	if (myTrim($("#detalle").val()) == ""){
	mensaje = "*Descripci&oacute;n del contenido<br/>";
	

	agregaBorde($("#fgdetalle"))
	error = true;
	$('#div-oficio-errors').removeClass('d-none');
	$("#small-oficio-errors").append(mensaje);


	} else {
		quitaBorde($("#fgdetalle"))
	}
	
	// checkNro("importe");
	checkNro("valor");
	if (myTrim($("#asunto").val()) == ""){
	mensaje = "*Asunto<br/>";
	

	agregaBorde($("#fgasunto"))
	error = true;
	$('#div-oficio-errors').removeClass('d-none');
	$("#small-oficio-errors").append(mensaje);


	} else {
		quitaBorde($("#fgasunto"))
	}

	if (myTrim($("#descripcion").val()) == ""){
	mensaje = "*Descripci&oacute;n<br/>";
	

	
	agregaBorde($("#fgdescripcion"))
	error = true;
	$('#div-oficio-errors').removeClass('d-none');
	$("#small-oficio-errors").append(mensaje);


	} else {
		quitaBorde($("#fgdescripcion"))
	}
	
	if (error == true){
		// alert2("Ingrese los siguientes campos<br/>" + mensaje);
		$("#small-oficio-errors").prepend("Ingrese los siguientes campos<br>")
		$("#btn-save-oficio").prop('disabled', false);
	} else 	{
		$('#div-oficio-errors').addClass('d-none');
		//----------------------------------EMARSYS
		if (emarsys_info && emarsys_info == 'SI'){
			var email = $("#email").val();
			var motivo = $("#asunto").val();

			ScarabQueue.push(['setEmail', email]);
			ScarabQueue.push(['tag','Contacto', {
				Motivo: motivo,
			}]);

			ScarabQueue.push(['go']);	
		}
		
		//-----------------------------------------
		//EL SETTIMEOUT LO AGREGO PORQUE EN NAVEGADORES COMO MOZILLA, EL SUBMIT ELIMINA EL EVENTO DE EMARSYS SI ESTOS SE EJECUTAN AL MISMO TIEMPO
		setTimeout(() => {
			document.getElementById("form_contacto").submit();	
		}, "1000");
	}
}
function sinError(id){
	$("#fg"+id).removeClass("has-error");
}
function irDash(){
	window.location.href = dashpage;
}