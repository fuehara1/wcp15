//V20180606GC
jQuery(document).ready(function(){
	$('.dropdown').click(function(e){
		if ($(this).hasClass('open'))
			$(this).removeClass('open');
		else
			$(this).addClass('open');
	});	
	activarLink('usuario');
	//$('#telefono').mask('0000000000');
	$('#documento').mask('00000000000');
	$('#cp').mask('0000',{reverse:true});
	if ( (esreadonly != "") && ( ($("#tipo_documento_codigo").val() == "80") || ($("#tipo_documento_codigo").val() == "86") ) ){
		$('#documento').mask('00-00000000-0');
	}
	
	
	if (islogin == false){
		$('#codigo_area').mask('0000');
		$('#telefono').mask('0000000000');
	}


});
function irVuelta(){
	if ($("#redir").val() == "reclamosform"){
		window.location.href = reclamosform;
	} else {
		window.history.back()
	}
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

function validateMail(elemento){
	
   var mail = myTrim(elemento.val() );   
   if(mail ==''|| elemento == "undefined" || elemento.length == 0){ 
		return false;  
   }

   var emailReg = /^([\w-\.]+@([\w-]+\.)+[\w-]{2,4})?$/;
   var validacionMail = emailReg.test( mail );	
	if(validacionMail){
		return true;
	}else {
		return false;
	}
}

function enviar(emarsys_info){
	var	mensaje = "";
	$("#btn-save-oficio").prop('disabled', true);
	$("#small-oficio-errors").html(' ');
	var error = false;

	if ($("#nombre").val() == ""){
	mensaje = "*Nombre completo<br/>";
	//
	agregaBorde($("#fgnombre"))
	error = true;
	$('#div-oficio-errors').removeClass('d-none');
	$("#small-oficio-errors").append(mensaje);
	} else {
		quitaBorde($("#fgnombre"))
	}

	if (validateMail($("#fgemail input")) == false){
	mensaje = "*Correo electr&oacute;nico (Debe ingresar un Correo electr&oacute;nico v&aacute;lido)<br/>";
	agregaBorde($("#fgemail"))
	error = true;
	$('#div-oficio-errors').removeClass('d-none');
	$("#small-oficio-errors").append(mensaje);
	} else {
		quitaBorde($("#fgemail"))
	}
	
	if ((!islogin) && ($("#codigo_area").val() == "")){
	mensaje = "*C&oacute;digo de area<br/>";
	agregaBorde($("#fgcodigo_area"))
	error = true;
	$('#div-oficio-errors').removeClass('d-none');
	$("#small-oficio-errors").append(mensaje);
	} else {
		quitaBorde($("#fgcodigo_area"))
	}
	
	if ((!islogin) && ($("#telefono").val() == "")){
	mensaje = "*Tel&eacute;fono<br/>";
	agregaBorde($("#fgtelefono"))
	error = true;
	$('#div-oficio-errors').removeClass('d-none');
	$("#small-oficio-errors").append(mensaje);
	}else {
		quitaBorde($("#fgtelefono"))
	}
	
	if ((islogin) && ($("#calle").val() == "")){
	mensaje = "*Direcci&oacute;n<br/>";
	agregaBorde($("#fgcalle"))
	error = true;
	$('#div-oficio-errors').removeClass('d-none');
	$("#small-oficio-errors").append(mensaje);
	}else {
		quitaBorde($("#fgcalle"))
	}
	
	if ((islogin) && ($("#fglocalidad localidad").val() == "") && ($("#asuntoreadonly").val() != "S")){
	mensaje = "*Localidad<br/>";
	agregaBorde($("#fglocalidad"))
	error = true;
	$('#div-oficio-errors').removeClass('d-none');
	$("#small-oficio-errors").append(mensaje);
	}else {
		quitaBorde($("#fglocalidad"))
	}
	
	if ((islogin) && ($("#fgcp input").val() == "")){
	mensaje = "*C&oacute;digo postal<br/>";
	agregaBorde($("#fgcp"))
	error = true;
	$('#div-oficio-errors').removeClass('d-none');
	$("#small-oficio-errors").append(mensaje);
	}else {
		quitaBorde($("#fgcp"))
	}
	
	if ((islogin) && ($("#fgprovincia input").val() == "")){
	mensaje = "*Provincia<br/>";
	agregaBorde($("#fgprovincia"))
	error = true;
	$('#div-oficio-errors').removeClass('d-none');
	$("#small-oficio-errors").append(mensaje);
	}else {
		quitaBorde($("#fgprovincia"))
	}
	
	if ((islogin) && ($("#tipo_documento").val() == "")){
	mensaje = "*Tipo de documento<br/>";
	agregaBorde($("#fgtipo_documento"))
	error = true;
	$('#div-oficio-errors').removeClass('d-none');
	$("#small-oficio-errors").append(mensaje);
	}else {
		quitaBorde($("#fgtipo_documento"))
	}
	
	
	if (islogin){
		if ($("#documento").val() == ""){
		mensaje = "*Nro de documento<br/>";
		error = true;
		agregaBorde($("#fgdocumento"))
		$('#div-oficio-errors').removeClass('d-none');
		$("#small-oficio-errors").append(mensaje);
		} else 	{
			
				quitaBorde($("#fgdocumento"))
			
					if (esreadonly == ""){
						var ptipo_documento = $("#tipo_documento").val();
						if (ptipo_documento == "DNI"){
							
							if ( ($("#documento").cleanVal().length > 8) || ($("#documento").cleanVal().length < 7) || (validar_numero2($("#documento").cleanVal()) == false) )
								mensaje = "*Debés ingresar un DNI valido<br/>";
								error = true;
								$('#div-oficio-errors').removeClass('d-none');
								$("#small-oficio-errors").append(mensaje);
						} else 	{

									$("#cuilok").val("");
									$('#documentohidden').val($('#documento').cleanVal());
									fnValidaCuil("documentohidden");
									if ($("#cuilok").val().toUpperCase() != "SI"){
										mensaje = "*Deb&eacute;s ingresar un " + ptipo_documento + " v&aacute;lido<br/>";
										error = true;
										$('#div-oficio-errors').removeClass('d-none');
										$("#small-oficio-errors").append(mensaje);
									} else 	{
												if (ptipo_documento == "CUIL"){
													fnValidaSoloCuil("documentohidden");
													if ($("#cuilok").val().toUpperCase() != "SI"){
														mensaje = "*Deb&eacute;s ingresar un CUIL v&aacute;lido<br/>";
														error = true;
														$('#div-oficio-errors').removeClass('d-none');
														$("#small-oficio-errors").append(mensaje);
													}
												}
											}
						
								}					
					}
				}
	}

	if ($("#asunto").val() == ""){
	mensaje = "*Asunto<br/>";
	agregaBorde($("#fgasunto"))
	error = true;
	$('#div-oficio-errors').removeClass('d-none');
	$("#small-oficio-errors").append(mensaje);
	}else {
		quitaBorde($("#fgasunto"))
	}
	
	if ($("#mensaje").val() == ""){
	mensaje = "*Descripci&oacute;n del problema<br/>";
	agregaBorde($("#fgmensaje"))
	error = true;
	$('#div-oficio-errors').removeClass('d-none');
	$("#small-oficio-errors").append(mensaje);
	}else {
		quitaBorde($("#fgmensaje"))
	}
	
	if ($("#txtcaptcha").val() == ""){
	mensaje = "*C&oacute;digo de seguridad<br/>";
	agregaBorde($("#fgcaptcha"))
	error = true;
	$('#div-oficio-errors').removeClass('d-none');
	$("#small-oficio-errors").append(mensaje);
	}else {
		quitaBorde($("#fgcaptcha"))
	}

	

	if (error == true){

		document.getElementById("nombre").focus();
		$("#small-oficio-errors").prepend("Ingrese los siguientes campos<br>")
		//alert2("Ingrese los siguientes campos<br/>" + mensaje);
		if ($("#nombre").val() == ""){
			agregaBorde($("#fgnombre"))
		} else {
			quitaBorde($("#fgnombre"))
		}
		$("#btn-save-oficio").prop('disabled', false);
	} else 	{
		$('#div-oficio-errors').addClass('d-none');
		var email = $("#email").val();
		var motivo = $("#asunto").val();
		var motivo_dos = $("#mensaje").find("option:selected").html();

		if (motivo.trim() == "Tipo de problema"){
			motivo = motivo_dos;
		}

		if (emarsys_info && emarsys_info == 'SI'){
			ScarabQueue.push(['setEmail', email]);
			ScarabQueue.push(['tag','Contacto', {
				Motivo: motivo,
			}]);
			ScarabQueue.push(['go']);
		}

		//EL SETTIMEOUT LO AGREGO PORQUE EN NAVEGADORES COMO MOZILLA, EL SUBMIT ELIMINA EL EVENTO DE EMARSYS SI ESTOS SE EJECUTAN AL MISMO TIEMPO
		setTimeout(() => {
			document.getElementById("form_contacto").submit();	
		}, "1000");
	
	}	
}
function cambiaTipoDoc(valor){
	
	if ((valor == "DNI")||(valor == "")){
		$('#documento').mask('00000000');
	} else {
		$('#documento').mask('00-00000000-0');
	}
	
}
function sinError(id){
	$("#fg"+id).removeClass("has-error");
}
function irDash(){
	window.location.href = dashpage;
}
function irHomeRaiz(){
	window.location.href = homeraiz;
}
function atrasreclamo(){
	document.location.href = reclamosform;
}