//V20180614GC
var filtros = "";
var filtrotexto = "";
var	pag = "0";
var	sortc = "FECHA_CREACION";
var	sortr = "1";
var jsondatos = new Array();
var modelGrid = '';
function nuevabusqueda(){
	$("#btnConsulta").show();
	$("#btnLimpiarCampos").show();
	$("#btnLimpia").hide();
	$("#inputsFiltros").fadeIn();
	$("#inputsFiltrosTxt").html("");
	$("#inputsFiltrosTxt").hide();
}
function limpiar(){
	$('#fdesde').val("");
	$('#fhasta').val("");
	$('#tn').val("");
	$('#textobusuqeda').val("");
	filtros = "";
	filtrotexto = "";
	resetOrders();
	$("#btnConsulta").show();
	$("#btnLimpiarCampos").show();
	$("#btnLimpia").hide();
	$("#inputsFiltros").show();
	$("#inputsFiltrosTxt").hide();
	$("#inputsFiltrosTxt").html("");
	$("#envio-origen-provincia").val("");
	$("#envio-destino-provincia").val("");
	$("#envio-origen-sucursal").html('<option value="" selected="selected">Seleccionar ...</option>');
	$("#envio-destino-sucursal").html('<option value="" selected="selected">Seleccionar ...</option>');
	$("#destino_nombre").val("");
	

}
function ocultarFiltrosInputs(){
	$("#btnConsulta").hide();
	$("#btnLimpiarCampos").hide();
	$("#btnLimpia").show();
	$("#inputsFiltros").fadeOut();
	$("#inputsFiltrosTxt").html(filtrotexto);
	$("#inputsFiltrosTxt").show();
}
function resetOrders(){
	pag = "0";
	sortc = "FECHA_CREACION";
	sortr = "1";
}
var resultado;
function consultar(_pag,_sortc,_sortr, _dias=30){
	var today = new Date();
	if ( restaFechaStr( $('#fhasta').val() , $('#fdesde').val() ) < 0 )  {
		alert2('La fecha desde debe ser menor o igual que la fecha hasta');
		return false;
	}
	loading();
	if (_pag == undefined){
		resetOrders();
	}else 	{
			pag = _pag;
			sortc = _sortc;
			sortr = _sortr;
			}
	var poststr = '_token = ' + dashenviostokn;
	filtros = "";
	filtros += "&fdesde=" + $("#fdesde").val();
	filtros += "&fhasta=" + $("#fhasta").val();
	filtros += "&tn=" + $("#tn").val();
	filtros += "&provincia_orig=" + $("#envio-origen-provincia").val();
	filtros += "&provincia_dest=" + $("#envio-destino-provincia").val();
	filtros += "&sucu_orig=" + $("#envio-origen-sucursal").val();
	filtros += "&sucu_dest=" + $("#envio-destino-sucursal").val();
	filtros += "&destino_nombre=" + myTrim($("#destino_nombre").val());
	filtros += "&pag=" + pag;
	filtros += "&sortc=" + sortc;
	filtros += "&sortr=" + sortr;
	filtros += "&paginado="+pCantMaxDashBoard;
	poststr += filtros;
	
	filtrotexto = "";
	if ($("#tn").val()!= "")
	filtrotexto += "<span class='spFiltroTXT' >TN:</span>" + $("#tn").val();

	if ($("#destino_nombre").val()!= "")
	filtrotexto += "<span class='spFiltroTXT' >Destinatario:</span>" + $("#destino_nombre").val();

	// if ($("#fdesde").val()!= "")
	// filtrotexto += "<span class='spFiltroTXT' >Fecha desde:</span>" + $("#fdesde").val();
	// if ($("#fhasta").val()!= "")
	// filtrotexto += "<span class='spFiltroTXT' >Fecha hasta:</span>" + $("#fhasta").val();

	if ($("#fdesde").val()== "" && $("#fhasta").val()== ""){
		filtrotexto += "<span class='spFiltroTXT' >Fecha desde:</span>" + restaDias(today, _dias);
		filtrotexto += "<span class='spFiltroTXT' >Fecha hasta:</span>" + restaDias(today, 0);
	}
	if ($("#fdesde").val()== "" && $("#fhasta").val()!= ""){
		filtrotexto += "<span class='spFiltroTXT' >Fecha desde:</span>" + restaDias(armaFecha($("#fhasta").val()), _dias);
		filtrotexto += "<span class='spFiltroTXT' >Fecha hasta:</span>" + $("#fhasta").val();
	}
	if ($("#fdesde").val()!= "" && $("#fhasta").val()== ""){
		filtrotexto += "<span class='spFiltroTXT' >Fecha desde:</span>" + $("#fdesde").val();
		filtrotexto += "<span class='spFiltroTXT' >Fecha hasta:</span>" + restaDias(today, 0);
	}
	if ($("#fdesde").val()!= "" && $("#fhasta").val()!= ""){
		filtrotexto += "<span class='spFiltroTXT' >Fecha desde:</span>" + $("#fdesde").val();
		filtrotexto += "<span class='spFiltroTXT' >Fecha hasta:</span>" + $("#fhasta").val();
	}

	if ($("#envio-origen-provincia").val()!= "")
	filtrotexto += "<span class='spFiltroTXT' >Provincia de origen:</span>" + $("#envio-origen-provincia option:selected" ).text();
	if ($("#envio-origen-sucursal").val()!= "")
	filtrotexto += "<span class='spFiltroTXT' >Sucursal de origen:</span>" + $("#envio-origen-sucursal option:selected" ).text();

	if ($("#envio-destino-provincia").val()!= "")
	filtrotexto += "<span class='spFiltroTXT' >Provincia de destino:</span>" + $("#envio-destino-provincia option:selected" ).text();
	if ($("#envio-destino-sucursal").val()!= "")
	filtrotexto += "<span class='spFiltroTXT' >Sucursal de destino:</span>" + $("#envio-destino-sucursal option:selected" ).text();

	window.jQuery.ajax({
	type: "POST",
	url: dashurl + '/qlistadoget_consultadashboard',
	data: poststr,
	dataType: 'json',
	success: function(result){
		
		resultado = result;
		tratarGrilla();
		unloading();

	},
	error: function(XMLHttpRequest, textStatus, errorThrown){
		unloading();
		on_error_session(XMLHttpRequest, textStatus, errorThrown);
	},
	dataFilter: function (data, type) { return data; }
	});
		
}

function restaDias(fecha, dias){ //Data, int
	console.log('restaDias: ', fecha, dias);

	var fecha_aux = new Date();

	fecha_aux.setDate(fecha.getDate() - dias);

	if(dias > fecha.getDate()){
		fecha_aux.setMonth(fecha.getMonth() - 1);

		if(fecha_aux.getMonth() == 12){
			fecha_aux.setYear(fecha_aux.getYear() - 1);
		}
	}

	//console.log('dias: ', dias, 'fecha: ', fecha, 'fecha_aux: ', fecha_aux);
  	
  	var dd = fecha_aux.getDate();
	var mm = fecha_aux.getMonth()+1; 
	var yyyy = fecha_aux.getFullYear();
	
	return dd + '/' + mm + '/' + yyyy;
}

function armaFecha(fecha_txt_esp) { //"5/12/2021"

	var dd = fecha_txt_esp.substring(0, fecha_txt_esp.indexOf('/'));
	var mm = fecha_txt_esp.substring(fecha_txt_esp.indexOf('/') + 1 ,  fecha_txt_esp.lastIndexOf('/'));
	var yyyy =  fecha_txt_esp.substring(fecha_txt_esp.lastIndexOf('/') + 1);

	var fecha_txt_eng = mm + '-' + dd + '-' + yyyy;
	var fecha_eng = new Date(fecha_txt_eng);

	//console.log('armaFecha: ', fecha_txt_esp, fecha_txt_eng, fecha_eng);

	return fecha_eng;
}

function tratarGrilla(){
	
	$("#contenedor_tabla").hide();
	$("#contenedor_tabla_error").hide();
	
	if (resultado == undefined){
		$("#contenedor_tabla_error").html("Hubo un error, intentelo nuevamente.");
		$("#contenedor_tabla_error").show();
	}else	{
		if (resultado.error != undefined){
			$("#contenedor_tabla_error").html(resultado.msg);
			$("#contenedor_tabla_error").show();
		} else 	{
			$("#contenedor_tabla").show();
			jsondatos = resultado;
			fsortTable('FECHA_CREACION_YYYYMMDDHHMMSS');
		}
		
	}
			
	if (dashfirstexec){
		dashfirstexec = false;
	} else 	{
			if (filtrotexto != "")
			ocultarFiltrosInputs();
	}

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
				alert2(mensaje,"dashfirstexec = true; reload();");
				
				}
	},
	error: function(XMLHttpRequest, textStatus, errorThrown){
		unloading();
		on_error_session(XMLHttpRequest, textStatus, errorThrown);
	},
	dataFilter: function (data, type) { return data; }
	});	
}
function reload(){
	$("#pag").val("0");
	goPage(0);
}
function getRotuloId(elid){
	$("#idRotulo").val(elid);
	document.getElementById("formRotulo").submit();
}
function seguimiento(id){
	loading();
	var poststr = '_token = ' + dashenviostokn + '&id=' + id;
	window.jQuery.ajax({
	type: "POST",
	url: dashurl + '/consultarseguimiento',
	data: poststr,
	dataType: 'json',
	success: function(result){
		unloading();
		var mensaje = "";
		if (result == undefined){
			alert2("Hubo un error, intentelo nuevamente.");
		}else{
				if (result.error == "2"){
					alert("Hubo un error, vuelva a intentarlo.");
					logout();
					return;
				} 	else if (result.error == "1") {
						alert2(result.msg);
				}	else	{
					var movs   = result.movimientos;
					eval("movs = " + result.movimientos);
					var tabla  = "<table class='tblMovimientos' >";
						tabla += "<tr class='trHeaderMovimientos' ><td class='tdHeaderMovimientos' >Fecha</td><td class='tdHeaderMovimientos' >Planta</td><td class='tdHeaderMovimientos' >Historia</td>";
						tabla += "<td class='tdHeaderMovimientos' >Estado</td>";
						tabla += "</tr>";
					for (var i=0;i<movs.length;i++){
						tabla += "<tr class='trMovimientos' ><td class='tdMovimientos' >" + movs[i]["fecha"] + "</td><td class='tdMovimientos' >" + movs[i]["planta"] + "</td><td class='tdMovimientos' >" + movs[i]["historia"] + "</td>";
						tabla += "<td class='tdMovimientos' >" + movs[i]["estado"] + "</td>";
						tabla += "</tr>";
					}
					tabla += "</table>";
					tabla2 = tabla;
					resultado = movs;
					alert2(tabla,"",{"lblTitle":"<span class='spMovimientos' >Movimientos del env&iacute;o</span><span class='spTN' >" + result.tn + "</span>"});		
							
				}
		}
	},
	error: function(XMLHttpRequest, textStatus, errorThrown){
		unloading();
		on_error_session(XMLHttpRequest, textStatus, errorThrown);
	},
	dataFilter: function (data, type) { return data; }
	});
}
var dashfirstexec = true;
jQuery(document).ready(function(){
	$.ajaxSetup({    
	headers: {'X-CSRF-TOKEN': dashenviostokn }
	});
	

	$('#fdesde').datepicker({language: 'spa'});
	$('#fhasta').datepicker({language: 'spa'});
	limpiar();
	
	jQuery("#envio-origen-provincia" ).change(function () {
		
		var provincia = jQuery('#envio-origen-provincia').val();
		var localidad = "0";
		$("#envio-origen-sucursal").html('<option value="" selected="selected">Cargando ...</option>');
		if (($("#envio-origen-provincia").val() == "")||($("#envio-origen-provincia").val() == "")){
			$("#envio-origen-sucursal").html('<option value="" selected="selected">Todas ...</option>');
			return;
		}		
		jQuery.ajax({
		   type: "get",
		   url: dashurl+'/sucursales/'+provincia+'/'+localidad+'/E',
		   data:'_token = ' + dashenviostokn,
		   success: function( msg ) {
			  var sucus = msg.sucursales;
			  $("#envio-origen-sucursal").html('<option value="" selected="selected">Todas ...</option>');
			  for(var i = 0; i< sucus.length; i++ ){
					$("#envio-origen-sucursal").append("<option value= "+sucus[i].codigoSucursal +">"+sucus[i].descripcion+"</option>");
			  }
		   }
	   });
	   
	});
	jQuery("#envio-destino-provincia" ).change(function () {
		
		var provincia = jQuery('#envio-destino-provincia').val();
		var localidad = "0";
		$("#envio-destino-sucursal").html('<option value="" selected="selected">Cargando ...</option>');
		if (($("#envio-destino-provincia").val() == "")||($("#envio-destino-provincia").val() == "")){
			$("#envio-destino-sucursal").html('<option value="" selected="selected">Todas ...</option>');
			return;
		}	
		jQuery.ajax({
		   type: "get",
		   url: dashurl+'/sucursales/'+provincia+'/'+localidad+'/E',
		   data:'_token = ' + dashenviostokn,
		   success: function( msg ) {
			  var sucus = msg.sucursales;
			  $("#envio-destino-sucursal").html('<option value="" selected="selected">Todas ...</option>');
			  for(var i = 0; i< sucus.length; i++ ){
					$("#envio-destino-sucursal").append("<option value= "+sucus[i].codigoSucursal +">"+sucus[i].descripcion+"</option>");
			  }
		   }
	   });
	   
	});
	if (catfiscalafip == undefined){
		setTimeout("consultar();",350);
	} else 	{
				if (catfiscalafip != "07"){
					setTimeout("consultar();",350);
				}
			}
});