//20180604
var modelGrid = '<tr>';
	modelGrid+=`
		<td class="id-envio">
		<div class="row">
		<div class="btn-group dropend">
			
			<button class="btn btn-outline rounded" type="button" data-bs-toggle="dropdown" aria-expanded="false">
				<i class="bi bi-three-dots-vertical"></i>
			</button>
			<ul class="dropdown-menu">
				<li><button class="dropdown-item" type="button" onclick="irReclamo([|%ID%|]);" [|%DISABLED%|]>Reclamo</button></li>
				<li><button class="dropdown-item" type="button" onclick="detalles([||%ID%||]);">Detalle</button></li>
				<li><button class="dropdown-item" type="button" onclick="seguimiento([|||%ID%|||]);" [||%DISABLED%||]>Seguimientos</button></li>
				
			</ul>
		</div>
		</div>
		</td>
	`
	
	modelGrid += '<td class="table-text text-center"><div>[%FECHA_CREACION%]</div></td>';
	
	modelGrid += '<td class="table-text text-center"><div>[%TN%]</div></td>';
	
	modelGrid += '<td class="table-text text-center"><div>[%ESTADO_REPO%]</div></td>';
	
	modelGrid += '<td class="table-text text-center"><div>[%USUARIO%]</div></td>';
	
	modelGrid += '<td class="table-text text-center" >';
	modelGrid += '<div>[%PROV_ORIGEN_NOMBRE%] [%ORIGEN_SUCURSAL_NOMBRE%]</div>';
	modelGrid += '</td>';
	
	modelGrid += '<td class="table-text text-center">';
	modelGrid += '<div>[%PROV_DESTINO_NOMBRE%] [%DESTINO_SUCURSAL_NOMBRE%] [%DESTINO_CALLE%] [%DESTINO%]</div>';
	modelGrid += '</td></tr>';
var filtros = "";
var filtrotexto = "";
var	pag = "0";
var	sortc = "FECHA_CREACION";
var	sortr = "1";
var jsondatos = new Array();
var clavesModelGrid = ['ID', 'FECHA_CREACION', 'TN', 'ESTADO_REPO', 'USUARIO', 'PROV_ORIGEN_NOMBRE', 'ORIGEN_SUCURSAL_NOMBRE', 'PROV_DESTINO_NOMBRE', 'DESTINO_SUCURSAL_NOMBRE', 'DESTINO_CALLE', 'DESTINO','TIPO_ENTREGA']
function nuevabusqueda(){
	$("#btnConsulta").show();
	$("#btnLimpiarCampos").show();
	$("#btnLimpia").hide();
	$("#inputsFiltros").fadeIn();
	$("#inputsFiltrosTxt").html("");
	$("#inputsFiltrosTxt").hide();
	$("#contenedor_tabla_error").hide();
	$("#contenedor_tabla").hide();
	$("#con")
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
	$("#contenedor_tabla_error").hide();
	$("#contenedor_tabla").hide();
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

//V201806041053
var jsonfields = ["fechaEntrada","fechaEntradareal","importe","importereal","tipoMovimiento","nroLegalFactura","nroDocSAP","fechaHoraDocumento","fechaHoraDocumentoreal","horaDocumento","tipoDocumento","monto","montoreal","ID","ORIGEN_CALLE","PROV_ORIGEN_NOMBRE","ORIGEN_SUCURSAL_NIS","ORIGEN_SUCURSAL_NOMBRE","PROV_DESTINO_NOMBRE","DESTINO_SUCURSAL_NIS","DESTINO_SUCURSAL_NOMBRE","DESTINO_CALLE","ESTADO_REPOSITORIO","ESTADO_REPO","TN","FECHA_CREACION","FECHA_CREACION_DDMMAAAA","ORIGEN","DESTINO", "TIPO_ENTREGA","ESTADO_NOMBRE","ESTADO_CODIGO","NRODOCSAP","NROLEGALFACTURA","LARGO","ANCHO","ALTURA","PESO","USUARIO","ORIGEN_PROV_SUCU_NOMBRE","DESTINO_PROV_SUC_CALLE_NOMBRE","FECHA_CREACION_YYYYMMDDHHMMSS","FECHA_CREACION_YYYYMMDD","ESTADO_CODIGO_DISABLE","CLI_GRUPO","IDPEDIDOPAQUETECLIENTE","ESTADO_ROTULO_DISABLE","ESTADO_SEGUIMIENTO_DISABLE"];
function fsortTable(pcol){
	var stylearrow = "";
	var elorden = document.getElementById("th"+pcol).getAttribute("order");
	if (elorden == "" || elorden == "DESC"){
		pdir = "ASC";
		stylearrow = "_ArrowUp";
	}	else	{
				pdir = "DESC";
				stylearrow = "_ArrowDown";
				}
	$(".arrows_grilla").hide();
	$(".thCab").attr("order","");
	document.getElementById("th"+pcol).setAttribute("order",pdir);
	$("#" + pcol + stylearrow).show();
	
	var pArr = new Array();
	var ordena = pcol + "_" + pdir;
	
	if ( (pcol == "ID") || (pcol == "LARGO") || (pcol == "ANCHO") || (pcol == "ALTURA") || (pcol == "PESO") || (pcol == "importereal") || (pcol == "montoreal")  ){
	
		if (pdir == "ASC"){
			eval('jsondatos.sort(function(obj1, obj2) { return obj1.' + pcol + ' - obj2.' + pcol + '; });');
		} else 	{
					eval('jsondatos.sort(function(obj1, obj2) { return obj2.' + pcol + ' - obj1.' + pcol + '; });');
				}
	
	} else 	{

				if (pdir == "ASC"){
					eval('jsondatos.sort(function(obj1, obj2) { var nameA=obj1.' + pcol + '.toLowerCase(); var nameB=obj2.' + pcol + '.toLowerCase(); if (nameA < nameB) { return -1; } if (nameA > nameB){ return 1; } return 0; });');
				} else 	{
							eval('jsondatos.sort(function(obj1, obj2) { var nameA=obj2.' + pcol + '.toLowerCase(); var nameB=obj1.' + pcol + '.toLowerCase(); if (nameA < nameB) { return -1; } if (nameA > nameB){ return 1; } return 0; });');
						}

			}
	fprintTable(jsondatos,"tableBody");
}
function fprintTable(pArr,pId){
	var salida = "";
	var rowBase = modelGrid;
	for (var i=0;i<pArr.length;i++){
		var rowBaseTmp = rowBase;
		
		for (var x=0;x<jsonfields.length;x++){
			
			for (let o = 0; o < clavesModelGrid.length; o++) {
				var clave = clavesModelGrid[o];
				
				if (!pArr[i].hasOwnProperty(clave)) {
				  pArr[i][clave] = ''; 
				}
			}
			if(jsonfields[x]=='TIPO_ENTREGA'){
				var tipoEntrega = pArr[i]['TIPO_ENTREGA'];
				var disabledCondition = tipoEntrega === '' ? 'disabled' : '';
				rowBaseTmp = rowBaseTmp.replace('[|%DISABLED%|]', disabledCondition);
				rowBaseTmp = rowBaseTmp.replace('[||%DISABLED%||]', disabledCondition);
			}
	
			if (pArr[i][jsonfields[x]] != undefined){				
				rowBaseTmp = rowBaseTmp.replace('[|||%' + jsonfields[x] + '%|||]',pArr[i][jsonfields[x]]);
				rowBaseTmp = rowBaseTmp.replace('[||%' + jsonfields[x] + '%||]',pArr[i][jsonfields[x]]);
				rowBaseTmp = rowBaseTmp.replace('[|%' + jsonfields[x] + '%|]',pArr[i][jsonfields[x]]);
				
				rowBaseTmp = rowBaseTmp.replace('[{{{%' + jsonfields[x] + '%}}}]',pArr[i][jsonfields[x]]);
				rowBaseTmp = rowBaseTmp.replace('[{{%' + jsonfields[x] + '%}}]',pArr[i][jsonfields[x]]);
				rowBaseTmp = rowBaseTmp.replace('[{%' + jsonfields[x] + '%}]',pArr[i][jsonfields[x]]);
				rowBaseTmp = rowBaseTmp.replace('[%' + jsonfields[x] + '%]',pArr[i][jsonfields[x]]);
				
				rowBaseTmp = rowBaseTmp.replace('[{{{%eltoken%}}}]',eltoken);
				rowBaseTmp = rowBaseTmp.replace('[{{%eltoken%}}]',eltoken);
				rowBaseTmp = rowBaseTmp.replace('[{%eltoken%}]',eltoken);
				rowBaseTmp = rowBaseTmp.replace('[%eltoken%]',eltoken);
				
				rowBaseTmp = rowBaseTmp.replace('[{{{%laurl%}}}]',laurl);
				rowBaseTmp = rowBaseTmp.replace('[{{%laurl%}}]',laurl);
				rowBaseTmp = rowBaseTmp.replace('[{%laurl%}]',laurl);
				rowBaseTmp = rowBaseTmp.replace('[%laurl%]',laurl);
				
			}
		}
		salida += '<tr>' + rowBaseTmp + '</tr>';
	}
	document.getElementById(pId).innerHTML = salida;
}
function consultar(_pag,_sortc,_sortr){
	$("#contenedor_tabla_error").hide();
	$("#contenedor_tabla").hide();
	if ( restaFechaStr( $('#fhasta').val() , $('#fdesde').val() ) < 0 )  {
		$("#contenedor_tabla_error").html('La fecha desde debe ser menor o igual que la fecha hasta');
		$("#contenedor_tabla_error").show()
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
	var poststr = '_token = ' + reclamosformtokn;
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
	filtros += "&paginado=";
	poststr += filtros;
	
	filtrotexto = "";
	if ($("#tn").val()!= "")
	filtrotexto += "<span class='spFiltroTXT' >TN:</span>" + $("#tn").val();

	if ($("#destino_nombre").val()!= "")
	filtrotexto += "<span class='spFiltroTXT' >Destinatario:</span>" + $("#destino_nombre").val();

	if ($("#fdesde").val()!= "")
	filtrotexto += "<span class='spFiltroTXT' >Fecha desde:</span>" + $("#fdesde").val();
	if ($("#fhasta").val()!= "")
	filtrotexto += "<span class='spFiltroTXT' >Fecha hasta:</span>" + $("#fhasta").val();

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
	url: recformurl + '/qlistadoget_reclamoform',
	data: poststr,
	dataType: 'json',
	success: function(result){
		
		setTimeout(function(){
			unloading("modalLoading");
		},500)
		
		/*
		var mensaje = "";
		if (result == undefined)
			mensaje = "Hubo un error, intentalo nuevamente.";
		else
			mensaje = result;
			$("#contenedor_tabla").html(mensaje);
		*/
		$("#contenedor_tabla").hide();
		$("#contenedor_tabla_error").hide();
		if (result == undefined){
			$("#contenedor_tabla_error").html("Hubo un error, intentelo nuevamente.");
			$("#contenedor_tabla_error").show();
		}else	{
					if (result.error != undefined){
						$("#contenedor_tabla_error").html(result.msg);
						$("#contenedor_tabla_error").show();
					} else 	{
							$("#contenedor_tabla").show();
							jsondatos = result;
							console.log(jsondatos)
							fsortTable('FECHA_CREACION_YYYYMMDDHHMMSS');
							}
			
				}

			if (filtrotexto != "")
			ocultarFiltrosInputs();
		if(result.hasOwnProperty('length') && result.length ==0) {
			$("#contenedor_tabla_error").html("No hubo resultados para esta busqueda");
			$("#contenedor_tabla_error").show();
		}

	},
	error: function(XMLHttpRequest, textStatus, errorThrown){
		setTimeout(function(){
			unloading("modalLoading");
		},500)
		on_error_session(XMLHttpRequest, textStatus, errorThrown);
	},
	dataFilter: function (data, type) { return data; }
	});


		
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
		setTimeout(function(){
			unloading("modalLoading");
		},500)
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
	var poststr = '_token = ' + reclamosformtokn + '&id=' + id;
	window.jQuery.ajax({
	type: "POST",
	url: recformurl + '/consultarseguimiento',
	data: poststr,
	dataType: 'json',
	success: function(result){
		setTimeout(function(){
			unloading("modalLoading");
		},500)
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
		setTimeout(function(){
			unloading("modalLoading");
		},500)
		on_error_session(XMLHttpRequest, textStatus, errorThrown);
	},
	dataFilter: function (data, type) { return data; }
	});
}
jQuery(document).ready(function(){
	$.ajaxSetup({    
	headers: {'X-CSRF-TOKEN': reclamosformtokn }
	});
	$('#fdesde').datepicker({language: 'spa'});
	$('#fhasta').datepicker({language: 'spa'});
	limpiar();
	$('#motivo').val("");
	cambioMotivo();
	$("#contenedor_tabla").hide();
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
		   url: recformurl+'/sucursales/'+provincia+'/'+localidad+'/E/',
		   data:'_token = ' + reclamosformtokn,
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
		   url: recformurl+'/sucursales/'+provincia+'/'+localidad+'/E/',
		   data:'_token = ' + reclamosformtokn,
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
//////////////////////VARIOS/////////////////////////////////////
function atrasreclamo(){
	limpiar();
	nuevabusqueda();
	$('#motivo').val("");
	cambioMotivo();
	$("#contenedor_tabla").hide();
	$("#containerStep1").show();
	$("#containerStep2").hide();
}
function cambioMotivo(){
	$("#asunto").val($("#motivo").val());
	if ($("#motivo").val() == ""){
		document.getElementById("btnsiguientemotivo").disabled = true;
		$("#btnsiguientemotivo").addClass("btn-gris");
	}	else 	{
				document.getElementById("btnsiguientemotivo").disabled  = false;
				$("#btnsiguientemotivo").removeClass("btn-gris");
				}	
}
function goNext(){
	$("#contenedor_tabla_error").hide();
	$("#contenedor_tabla").hide();
	if ($("#motivo").val() != ""){
		usatn = $("#motivo").val().split("_")[1];
		if (usatn == "1"){
			$("#containerStep1").hide();
			$("#containerStep2").show();
			
		}else if(usatn == "2"){
				$("#pmotivo").val($("#motivo").val());
				var elidff = $("#motivo").val().split("_")[0];
				$("#elasuntoff").val(elidff);
				$("#redirff").val("reclamosformff");
				document.getElementById("reclamosFormff").action = urlreclamosff;
				document.getElementById("reclamosFormff").submit();
		} else 	{
				$("#pmotivo").val($("#motivo").val());
				var elid = $("#motivo").val().split("_")[0];
				$("#elasunto").val(elid);
				$("#redir").val("reclamosform");
				document.getElementById("reclamosForm").action = urlreclamosnotn;
				document.getElementById("reclamosForm").submit();
		}
	}
}
function irReclamo(pid){
	$("#pmotivo").val($("#motivo").val());	
	var elid = $("#motivo").val().split("_")[0];
	$("#elasunto").val(elid);
	$("#envio_id").val(pid);
	$("#redir").val("reclamosform");
	document.getElementById("reclamosForm").action = urlreclamosnogrid;
	document.getElementById("reclamosForm").submit();
}