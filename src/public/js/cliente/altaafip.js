//20180725GC
function sp2_modalEmpresa() {
	$("#mensajeModalTitleGen").html("Completar CUIT");
	$("#mensajeModalBodyGen").html('<input placeholder="00-00000000-0" ayuda="Número de documento a quien se facturará el servicio. Sin puntos intermedios" type="text" name="documento" id="documento" class="form-control" value="" maxlength="13" /><input type="hidden" id="cuilok" value="" />');
	$("#mensajeModalFooterGen").html('<button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button><button type="button" id="btnVerificar" class="btn btn-success" onclick="sp2_verificarCUIL();">Verificar</button><button type="button" id="btnGuardarDatos" style="display:none;" class="btn btn-success" onclick="sp2_guardarDatosEmpresa();">Guardar datos</button>');
	$("#myModalGenerico").modal("show");
	$('#documento').mask('00-00000000-0');	
}
var resultadoAfip;
function sp2_verificarCUIL() {
	var mensaje = "";
	$("#btnVerificar").html("Verificando...");
	$("#mensajeModalTitleGen").html("Completar CUIT");
	$("#cuilok").val("");
	$('#documentohidden').val($('#documento').cleanVal());
	fnValidaCuil("documentohidden");
	if ($("#cuilok").val().toUpperCase() != "SI") {
		mensaje += "- Deb&eacute;s ingresar un CUIT valido<br/>";
		$("#mensajeModalTitleGen").html("Completar CUIT <span id='span_completarCUIT' >" + mensaje + "</span>");	
		$("#btnVerificar").html("Verificar");
		setTimeout( function() { $("#span_completarCUIT").fadeOut(); }, 3000 );
	}
	else {
		var poststr = '&cuitRepresentada=' + $("#documentohidden").val();
		poststr += '&idPersona=' + $("#documentohidden").val();
			
		window.jQuery.ajax({
			type: "POST",
			url: la_url + '/getDataByCUIT',
			data: poststr,
			dataType: 'json',
			success: function(result){
				if (result.error != "0") {
					if (result.msg == undefined || result.msg == "")
						result.msg = "Hubo un error, intentelo nuevamente.";
					$("#mensajeModalTitleGen").html("Completar CUIT <span id='span_completarCUIT' >" + result.msg + "</span>");
				} else 	{
							resultadoAfip = result;
							show_dataCUIT();
						}
				
				$("#btnVerificar").html("Verificar");
			},
			error: function(XMLHttpRequest, textStatus, errorThrown){
				$("#mensajeModalTitleGen").html("Completar CUIT <span id='span_completarCUIT' >Hubo un error, intentelo nuevamente.</span>");
				$("#btnVerificar").html("Verificar");				
			},
			dataFilter: function (data, type) { return data; }
		});
	}
}
function cambioProvincia(){
		var provincia = jQuery('#provincia_afip').val();
		if (provincia == "") return;
		$("#localidad_afip").html('<option value="" id="optionlocdefault" selected="selected">Cargando...</option>');
		jQuery.ajax({
			type: "get",
			url: url+'/localidades/'+provincia,
			data:'_token = ' + eltoken,
			success: function( msg ) {
			   for(var i = 0; i< msg.length; i++ ){
					 $("#localidad_afip").append("<option value= "+msg[i].codigo+">"+msg[i].nombre+"</option>");
			   }
			   $("#optionlocdefault").html("Seleccionar...");
			}
		});
}
var datosreqafip = "";
var datoslabelafip = "";
var ponermaskapellido = false;
var ponermaskcp = false;
var ponermasktel = false;
function show_dataCUIT(){
	var ejecajaxprov = false;
	datosreqafip = "";
	datoslabelafip = "";
	ponermaskapellido = false;
	ponermaskcp = false;
	ponermasktel = false;
	document.getElementById("btnGuardarDatos").style.display = "";
	document.getElementById("btnVerificar").style.display = "none";
	
	$("#fillCUIT").html($("#documento").val());
	
	var codCatFisc = myTrim(resultadoAfip.codCatFiscalAfip);

	//if (codCatFisc == "07" && myTrim(resultadoAfip.razonSocialAfip) == ""){
	if (myTrim(resultadoAfip.razonSocialAfip) == ""){
		$("#fillRazonSocial").html('<input name="apellido" id="INPUTAFIPapellido" class="form-control" value="" maxlength="30" type="text" />');
		datosreqafip += "apellido,";
		datoslabelafip += "Nombre completo o Raz&oacute;n social,";
		ponermaskapellido = true;
	}else	{
		
				$("#fillRazonSocial").html(resultadoAfip.razonSocialAfip);
			}

	//if (codCatFisc == "07" && myTrim(resultadoAfip.telefono) == ""){
	if (myTrim(resultadoAfip.telefono) == ""){
		$("#fillTelefono").html('<input name="telefono" id="INPUTAFIPtelefono" class="form-control" value="" maxlength="15" type="text" />');
		datosreqafip += "telefono,";
		datoslabelafip += "Tel&eacute;fono,";
		ponermasktel = true;
	}else	{
				$("#fillTelefono").html(resultadoAfip.telefono);
			}
	
	$("#fillCondicionImpositiva").html(resultadoAfip.codCatFiscalDesc);
	
	//if (codCatFisc == "07" && myTrim(resultadoAfip.direccionAfip) == ""){
	if (myTrim(resultadoAfip.direccionAfip) == ""){	
		$("#fillDomicilio").html('<input name="calle" id="INPUTAFIPcalle" class="form-control" value="" maxlength="30" type="text" />');
		datosreqafip += "calle,";
		datoslabelafip += "Domicilio,";
	}else	{
				$("#fillDomicilio").html(resultadoAfip.direccionAfip);
			}	

	var prov_vacia = "";
	
	//if ( (codCatFisc == "07") && (myTrim(resultadoAfip.codProvinciaAfip) == "") ){
	if (myTrim(resultadoAfip.codProvinciaAfip) == ""){	
		var comboprv = $("#dvComboProvincia").html();
			comboprv = comboprv.replace("provincia_afip0","INPUTAFIPprovincia_afip");
		$("#fillProvincia").html(comboprv);
		datosreqafip += "provincia_afip,";
		datoslabelafip += "Provincia,";
		prov_vacia = true;
		
	}else	{
				prov_vacia = false;
				$("#fillProvincia").html("<input type='hidden' id='INPUTAFIPprovincia_afip' value='" + resultadoAfip.codProvinciaAfip + "' />"+resultadoAfip.provinciaNombre);
			}
	
	
	//if ( (codCatFisc == "07") && (myTrim(resultadoAfip.localidadAfip) == "") ){
	if (myTrim(resultadoAfip.localidadAfip) == ""){	
		if (prov_vacia == false)
		ejecajaxprov = true; //EJECUTA EL AJAX Y CARGA LA PROVINCIA
		var comboloc = $("#dvComboLocalidad").html();
			comboloc = comboloc.replace("localidad_afip0","INPUTAFIPlocalidad_afip");
		$("#fillLocalidad").html(comboloc);
		datosreqafip += "localidad_afip,";
		datoslabelafip += "Localidad,";
	}else 	{
				//EN ESTE CASO AL TENER DATOS LA LOCALIDAD, NO RECARGO NADA AL CAMBIAR LA PROVINCIA
				//if ( (codCatFisc == "07") && (myTrim(resultadoAfip.codProvinciaAfip) == "") ){
				if (myTrim(resultadoAfip.codProvinciaAfip) == ""){
					var comboprv = $("#dvComboProvincia").html();
						comboprv = comboprv.replace("provincia_afip0","INPUTAFIPprovincia_afip");
						comboprv = comboprv.replace("onchange","oonchange");
					$("#fillProvincia").html(comboprv);
				}
				$("#fillLocalidad").html("<input type='hidden' id='INPUTAFIPlocalidad_afip' value='" + resultadoAfip.localidadAfip + "' />"+resultadoAfip.localidadAfip);
	
			}
			
	//if (codCatFisc == "07" && myTrim(resultadoAfip.codPostalAfip) == ""){
	if (myTrim(resultadoAfip.codPostalAfip) == ""){	
		$("#fillCP").html('<input name="cp" id="INPUTAFIPcp" class="form-control" value="" maxlength="4" type="text" />');
		datosreqafip += "cp,";
		datoslabelafip += "C&oacute;digo postal,";
		ponermaskcp = true;
	}	else	{
					$("#fillCP").html(resultadoAfip.codPostalAfip);
				}
	
	if (datosreqafip != ""){
		datosreqafip = datosreqafip.substring(0,datosreqafip.length-1);
		datoslabelafip = datoslabelafip.substring(0,datoslabelafip.length-1);
	}

				
	var cuerpohtml = $("#contenedorDatosEmpresa").html();
	cuerpohtml = cuerpohtml.replace("msgAltaEmpresaWarning","msgAltaEmpresaWarningNew");
	cuerpohtml = cuerpohtml.replace("msgAltaEmpresaReqs","msgAltaEmpresaReqsNew");
	cuerpohtml = cuerpohtml.replace(/INPUTAFIP/g,"");
	$("#mensajeModalBodyGen").html(cuerpohtml);
	if (ponermaskapellido){
		$('#apellido').mask('XXXXXXXXXXXXXXXXXXXXXXXXXXXXXX', {'translation': {
			X: {pattern: /[A-Za-z0-9 ÑñáéíóúÁÉÍÓÚ]/}
		  }
		});
	}
	if (ponermaskcp){
		$('#cp').mask('0000');
	}
	if (ponermasktel){
		$('#telefono').mask('000000000000000');
	}
	
	$("#msgAltaEmpresaWarningNew").hide();
	if (ejecajaxprov) cambioProvincia();
	if (codCatFisc == "07"){
		$("#msgAltaEmpresaWarningNew").show();
	}
}
function validarDatosReqAfip(){
	var mensaje = "";
	if (datosreqafip != ""){
		var vdatos = datosreqafip.split(",");
		var vdatoslabel = datoslabelafip.split(",");
		for (var i=0;i<vdatos.length;i++){
			if (myTrim($("#"+vdatos[i]).val()) == ""){
				mensaje += vdatoslabel[i] + "<br>";
			}
		}
		if ( (ponermaskcp) && ($("#cp").val() != "") && ($("#cp").val().length != 4) ){
			mensaje += "El C&oacute;digo postal debe ser v&aacute;lido<br>";
		}
	}
	return mensaje;
}
function getPostValoresReqAfip(){
	var poststr = "";
	if (datosreqafip != ""){
		var vdatos = datosreqafip.split(",");
		for (var i=0;i<vdatos.length;i++){
			poststr += "&" + vdatos[i] + "=" + $("#"+vdatos[i]).val();
		}
	}
	return poststr;
}
function sp2_guardarDatosEmpresa(){
	var mensaje = validarDatosReqAfip();
	if (mensaje != ""){
		$("#msgAltaEmpresaReqsNew").html("Verifique los campos requeridos:<br>"+mensaje);
		return;
	} else 	{

				var poststr = '&cuitRepresentada=' + $("#documentohidden").val();
					poststr += '&idPersona=' + $("#documentohidden").val();
					poststr += '&tipo=SET';
					poststr += getPostValoresReqAfip();
					poststr += '&provincia=' + $("#provincia_afip").val();
					poststr += '&localidad=' + $("#localidad_afip").val();
					poststr += '&campos=' + datosreqafip;
					
					//SI ES UN VALOR NUMERICO DEL COMBO ENTONCES TOMO EL TEXTO LITERAL
					if (Number($("#localidad_afip").val())) {
						poststr += '&localidadtxt=' + $("#localidad_afip option:selected").text();
					} else 	{
							//SI NO ES UN VALOR NUMERICO ENTONCES ES TEXTO.
							poststr += '&localidadtxt=' + $("#localidad_afip").val();
							}
					
					$("#msgAltaEmpresaReqsNew").html("Guardando datos...");
					document.getElementById("btnGuardarDatos").disabled = true;

					window.jQuery.ajax({
						type: "POST",
						url: la_url + '/getDataByCUIT',
						data: poststr,
						dataType: 'json',
						success: function(result){
							document.getElementById("btnGuardarDatos").disabled = false;
							if (result.error != "0") {
								$("#msgAltaEmpresaReqsNew").html(result.msg);
							} else 	{
										document.getElementById("btnGuardarDatos").style.display = "none";
										$("#msgAltaEmpresaReqsNew").html(result.msg + " - Redireccionando...");
										setTimeout("irDashBoardOk();",3000);
									}
						},
						error: function(XMLHttpRequest, textStatus, errorThrown){
							document.getElementById("btnGuardarDatos").disabled = false;
							$("#msgAltaEmpresaReqsNew").html("Hubo un error, intentelo nuevamente.");				
						},
						dataFilter: function (data, type) { return data; }
					});
			}
}
function irDashBoardOk(){
	window.location.href = la_url + '/message-home'; // kb-140 urldashboard por urlmessage_home
}
