function selTodos(obj){
	var chequeado = obj.checked;
	var elem = document.getElementsByName("chk_envios");
	for (var i=0;i<elem.length;i++){
		elem[i].checked = chequeado;
	}
}
function obtenerIds(){
	var elem = document.getElementsByName("chk_envios");
	var ids = "";
	for (var i=0;i<elem.length;i++){
		if (elem[i].checked){ ids += elem[i].getAttribute("id") + ";"; }
	}
	if (ids != "") ids = ids.substr(0,ids.length-1);
	return ids;
}
function cancelaSel(elid){	
	if (elid != undefined){
		confirm2("&iquest;Est&aacute;s seguro que dese&aacute;s cancelar el env&iacute;o?","cancelar(" + elid + ");");
	} else 	{
				var chequeoAlguno = false;	
				var elem = document.getElementsByName("chk_envios");
				for (var i=0;i<elem.length;i++){
					if (elem[i].checked){chequeoAlguno=true; break;}
				}
				if (!chequeoAlguno){
					alert2("Deb&eacute;s seleccionar al menos un env&iacute;o");
				}	else 	{
							confirm2("&iquest;Est&aacute;s seguro que dese&aacute;s cancelar los env&iacute;os seleccionados?","cancelar();");
							}
			}
}
function cancelar(elid){
	confirm2("&iquest;Est&aacute;s seguro que dese&aacute;s cancelar el env&iacute;o?","cancelar2(" + elid + ");");
}
function cancelarModal(elid){
	console.log("ID del envio: ", elid);
	confirm2Modal("&iquest;Est&aacute;s seguro que dese&aacute;s cancelar el env&iacute;o?","cancelar2(" + elid + ");");
}
function cancelar2(elid){
	var poststr = '_token=' + eltoken;
	if (elid != undefined)
		poststr += '&ids=' + elid;
	else
		poststr += '&ids=' + obtenerIds();
	
	loading();
	window.jQuery.ajax({
	type: "POST",
	url: laurl + '/cancelar-envio',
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
			alert2(mensaje);
		} else	{
				alert2(mensaje,"reload();");
				}
	},
	error: function(XMLHttpRequest, textStatus, errorThrown){
		unloading();
		on_error_session(XMLHttpRequest, textStatus, errorThrown);
	},
	dataFilter: function (data, type) { return data; }
	});	
}
var hashcps = new Object();
function checkcp(){
	if ( ($("#envio-destino-provincia").val() == "") || ($("#envio-destino-cp").val() == "") ){
		return;
	}
	var combinatoria = $("#envio-destino-provincia").val() + "-" + $("#envio-destino-cp").val();
	if ( (hashcps[combinatoria] != undefined) && (hashcps[combinatoria] == "OK") ){
		return;
	}
	var poststr = '_token=' + eltoken;
		poststr += '&prov=' + $("#envio-destino-provincia").val();
		poststr += '&cp='   + $("#envio-destino-cp").val();
	
	loading();
	window.jQuery.ajax({
	type: "POST",
	url: laurl + '/checkcp',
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
			alert2("El c&oacute;digo postal no corresponde con la provincia seleccionada.", "$('#envio-destino-cp').val('')");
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
function almacenarSel(elid){	
	if (elid != undefined){
		confirm2("&iquest;Est&aacute;s seguro que dese&aacute;s almacenar el env&iacute;o?","almacena(" + elid + ");");
	} else 	{
				var chequeoAlguno = false;	
				var elem = document.getElementsByName("chk_envios");
				for (var i=0;i<elem.length;i++){
					if (elem[i].checked){chequeoAlguno=true; break;}
				}
				if (!chequeoAlguno){
					alert2("Deb&eacute;s seleccionar al menos un env&iacute;o");
				}	else 	{
							confirm2("&iquest;Est&aacute;s seguro que dese&aacute;s almacenar los env&iacute;os seleccionados?","almacena();");
							}
			}
}
function almacena(elid){
	var poststr = '_token=' + eltoken;
	if (elid != undefined)
		poststr += '&ids=' + elid;
	else
		poststr += '&ids=' + obtenerIds();
	
	loading();
	window.jQuery.ajax({
	type: "POST",
	url: laurl + '/envios-almacena',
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
			alert2(mensaje);
		} else	{
				reload();
				}
	},
	error: function(XMLHttpRequest, textStatus, errorThrown){
		unloading();
		on_error_session(XMLHttpRequest, textStatus, errorThrown);
	},
	dataFilter: function (data, type) { return data; }
	});	
}
function borrarSel(elid){	
	if (elid != undefined){
		confirm2("&iquest;Est&aacute;s seguro que dese&aacute;s eliminar el env&iacute;o?","borra(" + elid + ");");
	} else 	{
				var chequeoAlguno = false;	
				var elem = document.getElementsByName("chk_envios");
				for (var i=0;i<elem.length;i++){
					if (elem[i].checked){chequeoAlguno=true; break;}
				}
				if (!chequeoAlguno){
					alert2("Deb&eacute;s seleccionar al menos un env&iacute;o");
				}	else 	{
							confirm2("&iquest;Est&aacute;s seguro que dese&aacute;s eliminar los env&iacute;os seleccionados?","borra();");
							}
			}
}
function borra(elid){
	var poststr = '_token=' + eltoken;
	if (elid != undefined)
		poststr += '&ids=' + elid;
	else
		poststr += '&ids=' + obtenerIds();
	
	loading();
	window.jQuery.ajax({
	type: "POST",
	url: laurl + '/envios-del',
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
			alert2(mensaje);
		} else	{
				reload();
				//alert2(mensaje,"reload()");
				/*
				$("#cant_envios").val(result.cant_envios);
				if (result.cant_envios != "0")
				$(".divEnvios").html(result.tabla_envios);
				else $(".divEnvios").html(sinEnviosMsg);
				*/
				}
	},
	error: function(XMLHttpRequest, textStatus, errorThrown){
		unloading();
		on_error_session(XMLHttpRequest, textStatus, errorThrown);
	},
	dataFilter: function (data, type) { return data; }
	});	
}
function reload(_destino){
	if (_destino == undefined) _destino = templateurl;
	window.location.href = _destino;
}
function archivarSel(){
var chequeoAlguno = false;	
	var elem = document.getElementsByName("chk_envios");
	for (var i=0;i<elem.length;i++){
		if (elem[i].checked){chequeoAlguno=true; break;}
	}
	if (!chequeoAlguno){
		alert2("Deb&eacute;s seleccionar al menos un env&iacute;o");
	}	else 	{
				confirm2("&iquest;Est&aacute;s seguro que dese&aacute;s guardar los env&iacute;os seleccionados?","archiva();");
				}
}
function archiva(elid){
	var poststr = '_token='+eltoken;
	if (elid != undefined)
	poststr += '&ids=' + elid;
		else
	poststr += '&ids=' + obtenerIds();
	loading();
	window.jQuery.ajax({
	type: "POST",
	url: laurl + '/envios-archiva',
	data: poststr,
	dataType: 'json',
	success: function(result){
		var mensaje = "";
		if (result == undefined || result.msg == undefined)
			mensaje = "Hubo un error, intentalo nuevamente.";
		else
			mensaje = result.msg;
		unloading();
		if (result.error == 1){
			alert2(mensaje);
		}else	{
				reload();
				//alert2(mensaje,"reload()");
				/*
				$("#cant_envios").val(result.cant_envios);
				if (result.cant_envios != "0")
				$(".divEnvios").html(result.tabla_envios);
				else $(".divEnvios").html(sinEnviosMsg);
				*/
				}
	},
	error: function(XMLHttpRequest, textStatus, errorThrown){
		unloading();
		on_error_session(XMLHttpRequest, textStatus, errorThrown);
	},
	dataFilter: function (data, type) { return data; }
	});	
}


function activa(elid,_destino){
	var poststr = '_token='+eltoken;
	if (elid != undefined)
	poststr += '&ids=' + elid;
		else
	poststr += '&ids=' + obtenerIds();
	loading();
	window.jQuery.ajax({
	type: "POST",
	url: laurl + '/envios-activa',
	data: poststr,
	dataType: 'json',
	success: function(result){
		var mensaje = "";
		if (result == undefined || result.msg == undefined)
			mensaje = "Hubo un error, intentalo nuevamente.";
		else
			mensaje = result.msg;
		unloading();
		if (result.error == 1){
			alert2(mensaje);
		}else	{
				if (_destino != undefined) reload(_destino); else reload();
				//alert2(mensaje,"reload()");
				/*
				$("#cant_envios").val(result.cant_envios);
				if (result.cant_envios != "0")
				$(".divEnvios").html(result.tabla_envios);
				else $(".divEnvios").html(sinEnviosMsg);
				*/
				}
	},
	error: function(XMLHttpRequest, textStatus, errorThrown){
		unloading();
		on_error_session(XMLHttpRequest, textStatus, errorThrown);
	},
	dataFilter: function (data, type) { return data; }
	});	
}


function novedadesPickup(){
	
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
				var estaActivo = result.activo;
				if(result.msg == 'ACE' && estaActivo == "1"){
					
					$('.mensaje-pickup').text('Su solicitud de pickup fue aceptada - El envio será recolectado.');
							
				}else if(result.msg == 'CAN' && estaActivo == "1"){		
				
					$('.mensaje-pickup').text('Tiene una dirección de pickup cancelada.');
					
				}else if(result.msg == 'REC' && estaActivo == "1"){		

					$('.mensaje-pickup').text('Tu solicitud de pickup fue rechazada. Tu domicilio no se encuentra dentro de la zona de retiro, puedes cargar otra dirección');
				
				}else if(result.msg == 'REG' && estaActivo == "1"){		

					$('.mensaje-pickup').text('Tu solicitud de pickup está siendo evaluada por áreas operativas.');
					
				}else{
					
					$('.mensaje-pickup').text('');
							
				}
			}
		},
		error: function(XMLHttpRequest, textStatus, errorThrown){
			unloading();
		},
		dataFilter: function (data, type) { return data; }
	});
	
}
