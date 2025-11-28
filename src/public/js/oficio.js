jQuery(document).ready(function(){
	// Listen for the input event.
	jQuery("#nroexpediente").on('input', function (evt) {
		// Allow only numbers.
		jQuery(this).val(jQuery(this).val().replace(/[^0-9]/g, ''));
	});
	jQuery("#anio").on('input', function (evt) {
		// Allow only numbers.
		jQuery(this).val(jQuery(this).val().replace(/[^0-9]/g, ''));
	});

	soloNumerosConLimite($('#nroexpediente'), 6);
    soloNumerosConLimite($('#anio'), 4);
    soloNumerosConLimite($('#cantidad'), 4);
});
function obtenerIds(){
	var elem = document.getElementsByName("chk_envios");
	var ids = "";
	for (var i=0;i<elem.length;i++){
		if (elem[i].checked){ ids += elem[i].getAttribute("id") + ";"; }
	}
	if (ids != "") ids = ids.substr(0,ids.length-1);
	return ids;
}
function obtenerCantidadIds(){
	var elem = document.getElementsByName("chk_envios");
	var ids = 0;
	for (var i=0;i<elem.length;i++){
		if (elem[i].checked){ ids++; }
	}
	return ids;
}
function validarLenght(expe){
	var expediente = $.trim(expe);
	if(expediente.length>6 || expediente=='' || expediente<=0 ){
		return true; 
	}else{
		return false;
	}
}
function validarAnio(years){
	var anios = $.trim(years);
	var fecha = new Date();
	var anio = fecha.getFullYear();
	if(anios.length!=4 || anios=='' || anios > anio || anios<=0 ){
		return true; 
	}else{
		return false;
	}
}
function validarCampos()
{
	var expediente = $("#nroexpediente").val();
	var years = $("#anio").val();
	var camara = $("#camara").val();
	var cantidad = $("#cantidad").val();
	var mensaje = '';

	if(camara==0){
		mensaje+='- Seleccione una Cámara</br>';
	}
	if(validarLenght(expediente)){
		mensaje+='- El expediente esta vacio o es solo 0</br>';
	}
	if(validarAnio(years)){
		mensaje+='- El Año ingresado es invalido o vacio</br>';
	}
	if(cantidad == ''){
		mensaje+='- Ingrese cantidad</br>';
	}
	if(mensaje!=''){
		var texto = 'Por favor verifique los suguientes campos:</br>';
		alert2(texto+mensaje);
	}else{
		$("#formEnvioAgregar").submit();
	}
}
function borrarSel(elid){
	console.log('borrar');
	if (elid != undefined){
		borra(elid);
	}
}
function borra(elid){
	alert('ACA');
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
				window.location.href = laurl + '/oficiosjudiciales';
		}
	},
	error: function(XMLHttpRequest, textStatus, errorThrown){
		unloading();
		on_error_session(XMLHttpRequest, textStatus, errorThrown);
	},
	dataFilter: function (data, type) { return data; }
	});	
}