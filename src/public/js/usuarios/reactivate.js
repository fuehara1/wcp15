function reactivarUsuario(){
	
	if ($("#email").val() == ""){
		$("#msgSuccess").hide();
		$("#msgSuccess").html("");
		$("#msgWarning").html("Ingrese un email para activar.");
		$("#msgWarning").show();
		return;
	}
	if ($("#captcha").val() == ""){
		$("#msgSuccess").hide();
		$("#msgSuccess").html("");
		$("#msgWarning").html("Ingres&aacute; el c&oacute;digo que ves en la imagen");
		$("#msgWarning").show();
		return;
	}
	
	$("#msgSuccess").show();
	$("#msgSuccess").html("Verificando...");
	$("#msgWarning").hide();
	$("#msgWarning").html("");
		
	var poststr = '_token = ' + eltoken;
	poststr += '&email=' + $("#email").val();
	poststr += '&g-recaptcha-response=' + $("#g-recaptcha-response").val();
	window.jQuery.ajax({
	type: "POST",
	url: url + '/reactivar',
	data: poststr,
	dataType: 'json',
	success: function(result){
		
		var mensaje = "";
		var error = "";
		if (result == undefined || result.error == undefined || result.msg == undefined){
			mensaje = "Ocurrió un error, intentalo nuevamente.";
			error = "1";
		} else	{	
					error = result.error;
					mensaje = result.msg;
				}
		
		$("#msgWarning").html("");
		$("#msgWarning").hide();
		$("#msgSuccess").html("");
		$("#msgSuccess").hide();
		
		if (error == "1"){
			$("#msgWarning").html(mensaje);
			$("#msgWarning").show();
		} else 	{
					$("#msgSuccess").html(mensaje);
					$("#msgSuccess").show();
					$("#email").val("");
				}
		$("#captcha").val("");		
		getCaptcha();
			
	},
	error: function(XMLHttpRequest, textStatus, errorThrown){
		$("#msgSuccess").hide();
		$("#msgSuccess").html("");
		$("#msgWarning").html("Hubo un error, intentelo nuevamente.");
		$("#msgWarning").show();
	},
	dataFilter: function (data, type) { return data; }
	});
			
}
function getCaptcha(){
	var poststr = '_token = ' + eltoken;
	window.jQuery.ajax({
	type: "POST",
	url: url + '/getcaptcha',
	data: poststr,
	dataType: 'text',
	success: function(result){
		var imagen = "";
		if (result == undefined){
			imagen = "Ocurrió un error en la imagen catpcha, intentalo nuevamente.";
		} else	{
					imagen = result;
				}
		$("#dvimagencaptcha").html(imagen);
	},
	error: function(XMLHttpRequest, textStatus, errorThrown){
		$("#dvimagencaptcha").html("Hubo un error en el captcha, intentelo nuevamente.");
	},
	dataFilter: function (data, type) { return data; }
	});
			
}