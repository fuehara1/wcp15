function resetOrders(){
	pag = "0";
	sortc = "FECHA_CREACION";
	sortr = "1";
}
function consultar(_pag,_sortc,_sortr){
	loading();
	if (_pag == undefined){
		resetOrders();
	}else 	{
			pag = _pag;
			sortc = _sortc;
			sortr = _sortr;
			}
	var poststr = '_token = ' + eltoken;
	var filtros = "";
	filtros += "&pag=" + pag;
	filtros += "&sortc=" + sortc;
	filtros += "&sortr=" + sortr;
	poststr += filtros;
	window.jQuery.ajax({
	type: "POST",
	url: laurl + '/qlistadoget_childs',
	data: poststr,
	dataType: 'text',
	success: function(result){
		setTimeout(function(){
			unloading("modalLoading");
		},500);
		var mensaje = "";
		if (result == undefined)
			mensaje = "Hubo un error, intentelo nuevamente.";
		else
			mensaje = result;
			$("#contenedor_tabla").html(mensaje);
	},
	error: function(XMLHttpRequest, textStatus, errorThrown){
		setTimeout(function(){
			unloading("modalLoading");
		},500);
		on_error_session(XMLHttpRequest, textStatus, errorThrown);
	},
	dataFilter: function (data, type) { return data; }
	});
}
jQuery(document).ready(function(){
	$.ajaxSetup({    
	headers: {'X-CSRF-TOKEN': eltoken}
	});
	consultar();
});
function reload(){
	$("#pag").val("0");
	goPage(0);
}
function cambiarEnvio(elid,username){
	confirm2("&iquest;Est&aacute;s seguro que desea tomar el control de este env&iacute;o?, el usuario " + username + " ya no lo tendr&aacute; disponible","cambiarEnvio2(" + elid + ");");
}
function cambiarEnvios(){
	if (obtenerIds() == ""){
		alert2("Debe seleccionar al menos un env&iacute;o");
	} else {
		confirm2("&iquest;Est&aacute;s seguro que desea tomar el control de los env&iacute;os seleccionados?, ya no pertenecer&aacute;n a los usuarios anteriores","cambiarEnvio2();");
	}
}
function cambiarEnvio2(elid){
	var poststr = '_token=' + eltoken;
	if (elid != undefined)
		poststr += '&ids=' + elid;
	else
		poststr += '&ids=' + obtenerIds();
	
	loading();
	window.jQuery.ajax({
	type: "POST",
	url: laurl + '/changechilds',
	data: poststr,
	dataType: 'json',
	success: function(result){
		//alert('error: ' + result.error + 'msg: ' + result.msg);
		setTimeout(function(){
			unloading("modalLoading");
		},500);
		var mensaje = "";
		if (result == undefined || result.msg == undefined)
			mensaje = "Hubo un error, intentalo nuevamente.";
		else
			mensaje = result.msg;
		
		if (result.error == 1){
			setTimeout(function(){
			alert2(mensaje);
		},500);
		} else	{
			setTimeout(function(){
				alert2(mensaje,"reload();");
			},500);
		}
	},
	error: function(XMLHttpRequest, textStatus, errorThrown){
		setTimeout(function(){
			unloading("modalLoading");
		},500);
		on_error_session(XMLHttpRequest, textStatus, errorThrown);
	},
	dataFilter: function (data, type) { return data; }
	});	
}