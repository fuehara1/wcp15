var filtros = "";
var filtrotexto = "";
var	pag = "0";
var	sortc = "FECHA_CREACION";
var	sortr = "1";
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
jQuery(document).ready(function(){
	$.ajaxSetup({    
		headers: {'X-CSRF-TOKEN': el_token }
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
		   url: la_url +'/sucursales/'+provincia+'/'+localidad+'/E',
		   data:'_token = ' + el_token,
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
		   url: la_url + '/sucursales/' + provincia + '/' + localidad + '/E',
		   data:'_token = ' + el_token,
		   success: function( msg ) {
			  var sucus = msg.sucursales;
			  $("#envio-destino-sucursal").html('<option value="" selected="selected">Todas ...</option>');
			  for(var i = 0; i< sucus.length; i++ ){
					$("#envio-destino-sucursal").append("<option value= "+sucus[i].codigoSucursal +">"+sucus[i].descripcion+"</option>");
			  }
		   }
	   });
	});
});
function consultar(_pag,_sortc,_sortr, _dias=30){
	var today = new Date();
	
	if ( restaFechaStr( $('#fhasta').val() , $('#fdesde').val() ) < 0 )  {
		alert2('La fecha desde debe ser menor o igual que la fecha hasta');
		return false;
	}
	if ((myTrim($("#fdesde").val()) == "") && (myTrim($("#fhasta").val()) == "") && (myTrim($("#tn").val()) == "") && (myTrim($("#destino_nombre").val()) == "")){
		alert2("Al menos debés ingresar un valor para realizar la b&uacute;squeda<br/>");
	} else 	{
			loading();
			if (_pag == undefined){
				resetOrders();
			}else 	{
					pag = _pag;
					sortc = _sortc;
					sortr = _sortr;
					}
			var poststr = '_token = ' + el_token;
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
			url: la_url + '/qlistadoget_consulta',
			data: poststr,
			dataType: 'text',
			success: function(result){
				setTimeout(function(){
					unloading("modalLoading");
				},500);
				var mensaje = "";
				if (result == undefined)
					mensaje = "Hubo un error, intentalo nuevamente.";
				else
					mensaje = result;
					$("#contenedor_tabla").html(mensaje);
				ocultarFiltrosInputs();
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

function reload(){
	$("#pag").val("0");
	goPage(0);
}
function activar_ayuda(){		
		if ( $('#linkayuda').html() == "activar ayuda"){
			$('.ayudita').tooltip('enable');
			$('#imagen-rotulo').show();
			$('#tn').tooltip('show');	
			$('.ayudita').tooltip({trigger:'hover'});
			$('#linkayuda').html("desactivar la ayuda");
		} else {
			$('#tn').tooltip('hide');
			$('#imagen-rotulo').hide();						
			$('.ayudita').tooltip('disable');
			$('#linkayuda').html("activar ayuda");
		}
}
