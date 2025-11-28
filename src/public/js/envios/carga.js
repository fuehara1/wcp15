		function restituirMascara() {
				$('#envio-largo').val($('#envio-largo').masked( $('#envio-largo').val() ));
				$('#envio-ancho').val($('#envio-ancho').masked( $('#envio-ancho').val() ));
				$('#envio-espesor').val($('#envio-espesor').masked($('#envio-espesor').val() ));
				$('#envio-valor').val($('#envio-valor').masked($('#envio-valor').val() ));
				$('#envio-destino-celular').val( $('#envio-destino-celular').masked( $('#envio-destino-celular').val()  ));
				$('#envio-destino-telefono').val($('#envio-destino-telefono').masked( $('#envio-destino-telefono').val()  ));				
		}
		function checkReq2(){
			if (checkReq()){
				$("#envio-destino-direccion").val($("#envio-destino-calle").val());
				$('#imgcargando').css('display','inline');
				$('#envio-destino-telefono').val($('#envio-destino-telefono').cleanVal())
				$('#envio-destino-celular').val($('#envio-destino-celular').cleanVal());
				$('#envio-largo').val(Number($('#envio-largo').valorPrimitiva() ));
				$('#envio-ancho').val(Number($('#envio-ancho').valorPrimitiva() )); 
				$('#envio-espesor').val(Number($('#envio-espesor').valorPrimitiva() ));
				$('#envio-valor').val(Number($('#envio-valor').valorPrimitiva() ));
				combosOrigenDisabled(false);
				document.getElementById("formEnvioAgregar").submit();
			}
		}
		function checkReqMod(){
			var id = jQuery('#id_envio').val();
			if (checkReq() && id != ''){
				$("#envio-destino-direccion").val($("#envio-destino-calle").val());
				$('#envio-largo').val(Number($('#envio-largo').valorPrimitiva() ));
				$('#envio-ancho').val(Number($('#envio-ancho').valorPrimitiva() ));
				$('#envio-espesor').val(Number($('#envio-espesor').valorPrimitiva() ));
				$('#envio-valor').val(Number($('#envio-valor').valorPrimitiva() ));
				$('#envio-destino-celular').val(Number($('#envio-destino-celular').valorPrimitiva()));
				const data = jQuery('#formEnvioAgregar').serializeArray();
				// Get the form data with our (yet to be defined) function.
				///const data = getFormDataAsJSON(form);
				$('#imgcargando').css('display','inline');
				jQuery.ajax({
					type: "PUT",
					url: laurl + '/envio/' + id,
					data: data,
					dataType: 'json',
					success: function( result ) {
						if (result == undefined || result.error == undefined){
						   alert2("Hubo un error, intentelo nuevamente.");
						   restituirMascara();
							$('#imgcargando').css('display','none');
						} else 	{
								   if (result.error == "1"){
									   alert2(result.msg);
								   } else 	{
											alert2("Modificado correctamente","window.reload();");
											}
								}
						$('#imgcargando').css('display','none');
					},
					error: function(XMLHttpRequest, textStatus, errorThrown){
							unloading();
							alert2("Se ha producido un error, intenta nuevamente.","window.reload();")
							on_error_session(XMLHttpRequest, textStatus, errorThrown);
							$('#imgcargando').css('display','none');
					},
					dataFilter: function (data, type) { return data; }	
				});
			}
		}
		function checkReq(){
			if (datoscombosok == false) { initSeleccionComboSucursal(); return; }
			var mensaje = "";
			mensaje += checkCampos1();
			mensaje += checkCampos2();
			mensaje += checkCampos3();
			if (mensaje == ""){
				return true;
			} else {
					alert2("Por favor complete los campos:<br/>" + mensaje);
					return false;
			}
			$('#imgcargando').css('display','inline');

		}
		function archiva(id){
			 jQuery.ajax({
					type: "get",
					url: laurl+'/envio-pendiente/' + id,
					data:'_token = ' + eltoken,
					success: function( result ) {				   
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
function seteoInicial(){
		if (prodef != ""){
			$("#envio-origen-provincia" ).val(prodef);
		}
		$("#envio-destino-sucursal").html('<option value="" selected="selected">Seleccionar ...</option>');
		$("#envio-origen-sucursal" ).val("");
		$("#envio-destino-provincia" ).val("");
		$("#envio-destino-localidad" ).val("");
		$("#envio-destino-sucursal" ).val("");
		$("#envio-destino-nombre").val("");
		document.getElementById("envio-destino-direccion-check").checked = false;
		$("#envio-destino-cod_area").val("");
		$("#envio-destino-telefono").val("");
		$("#envio-destino-celular").val("");
		$("#envio-destino-mail").val("");			
		$("#envio-peso").val("");
		$("#envio-largo").val("");
		$("#envio-ancho").val("");
		$("#envio-espesor").val("");
		$("#envio-valor").val("");
		jQuery("#envio-origen-nombre").find("input").attr("disabled", true);
		jQuery(".domicilio").find("input").attr("disabled", true);
		jQuery(".domicilio").find("select").attr("disabled", true);
		jQuery('#envio-direccion-facturacion-check').attr('checked',false);
		jQuery("#envio-destino-sucursal" ).hide();
		jQuery("#envio-destino-sucursal-label" ).hide();
		$('#lienviolink').addClass('active');
	}
	function scroll_arriba(id){
		$(id + ' a')[0].click();
		$('html, body').delay(500).animate({
							scrollTop: $(id + ' a').offset().top - 50
						},500);
	}
	function cambioLocalidades(valordefault,orig_dest){
		if (orig_dest == undefined) orig_dest = "origen";
		var provincia = jQuery('#envio-' + orig_dest + '-provincia').val();
		var localidad = "0";
		$("#envio-" + orig_dest + "-localidad").html('<option value="" selected="selected">Seleccionar ...</option>');
		if (($("#envio-" + orig_dest + "-provincia").val() == "")||($("#envio-" + orig_dest + "-provincia").val() == ""))
		return;
		
		jQuery.ajax({
			type: "get",
			url: laurl+'/localidades/'+provincia,
			data:'_token = ' + eltoken,
			success: function( msg ) {
			   for(var i = 0; i< msg.length; i++ ){
					$("#envio-" + orig_dest + "-localidad").append("<option value= "+msg[i].codigo+">"+msg[i].nombre+"</option>");
			   } 
			   if (valordefault != undefined) $("#envio-" + orig_dest + "-localidad").val(valordefault);
			}
		});
	}
	function cambioSucursales(valordefault,orig_dest){
		if (orig_dest == undefined) orig_dest = "origen";
		var provincia = jQuery('#envio-' + orig_dest + '-provincia').val();
		var localidad = "0";
		$("#envio-" + orig_dest + "-sucursal").html('<option value="" selected="selected">Seleccionar ...</option>');
		if (($("#envio-" + orig_dest + "-provincia").val() == "")||($("#envio-" + orig_dest + "-provincia").val() == ""))
		return;
		jQuery.ajax({
		   type: "get",
		   url: laurl+'/sucursales/'+provincia+'/'+localidad +'/I',
		   data:'_token = ' + eltoken,
		   success: function( msg ) {				   
			  var sucus = msg.sucursales;
			  for(var i = 0; i< sucus.length; i++ ){
					//{{-- esto es para cuando se llama envío desde la búsqueda de index.html  --}}
					strselected = '';
					if (window.criterio_sucursal){
						//{{-- tomo la prima parabola x q sino no matchea --}}
						str = sucus[i].descripcion.toUpperCase().substring(0, sucus[i].descripcion.indexOf(' ') ); 
						if (window.criterio_sucursal.indexOf( str ) >= 0 ){
							strselected = ' selected="selected" ';
						} else {
							strselected = '';
						}
					}
					$("#envio-" + orig_dest + "-sucursal").append("<option value= "+sucus[i].codigoSucursal + strselected + ">"+sucus[i].descripcion+"</option>");
			  }
			  if (valordefault != undefined) $("#envio-" + orig_dest + "-sucursal").val(valordefault);
			  window.criterio_sucursal = '';
		   }
	   });
	}
	jQuery(document).ready(function(){
		$('#envio-destino-altura').mask('AAAAAAAAAA');
		$('#envio-destino-piso').mask('#9999');
		$('#envio-destino-departamento').mask('AAA');
		$('#envio-destino-cp').mask('0000'    );
		$('#envio-destino-cod_area').mask('#000');
		$('#envio-destino-telefono').mask('0000 0000##');
		$('#envio-destino-celular').mask('00 0000 0000');
		$('#envio-peso').mask('00000');
		$('#envio-largo').mask('999');
		$('#envio-ancho').mask('999');
		$('#envio-espesor').mask('999');                                    
		$('#envio-valor').mask('#.##0,99',{reverse:true});
		jQuery("#id_envio").val("");
		$.ajaxSetup({
			headers: {'X-CSRF-TOKEN': eltoken}
		});
		if ($("#cant_envios").val() == "0") {
			$(".botonesSeleccion").hide();
		}	else 	{
						var elem = document.getElementsByName("chk_envios");
						for (var i=0;i<elem.length;i++){
							elem[i].checked = false;
						}
					}
		$.fn.extend({
			valorPrimitiva: function(){
				var valor;
				valor = this.val().replace(/\./g,''); //el orden importa, este va primero.
				valor = valor.replace(',','.');
				valor = valor.replace(/-/g,'');
				valor = valor.replace(/ /g,'');
				return valor;
			}
			
		});
		seteoInicial();
		$('a[title]').tooltip();
		$('.panel1').addClass('active');
        jQuery("#envio-origen-provincia" ).change(function () {
			//cambioLocalidades();
			window.criterio_sucursal = '';
			cambioSucursales();
        });
        jQuery("#envio-destino-provincia" ).change(function () {			
			//SETEAMOS SUCURSALES
			var provincia = jQuery('#envio-destino-provincia').val();
			var localidad = "0";			
			$("#envio-destino-sucursal").html('<option value="" selected="selected">Seleccionar ...</option>');
			jQuery.ajax({
			   type: "get",
			   url: laurl+'/sucursales/'+provincia+'/'+localidad+'/E',
			   data:'_token = ' + eltoken,
			   success: function( msg ) {
				  var sucus = msg.sucursales;
				  for(var i = 0; i< sucus.length; i++ ){
						$("#envio-destino-sucursal").append("<option value= " + sucus[i].codigoSucursal + ">"+sucus[i].descripcion+"</option>");	
				  }
 
			   }
		   });
        });		
        jQuery("#envio-destino-direccion-check" ).change(function () {  
            var direccionDestino = jQuery('#envio-destino-direccion-check').is(':checked');
            if(direccionDestino){
				jQuery(".domicilio-destino" ).fadeOut(800);
                jQuery("#envio-destino-sucursal" ).show();
                jQuery("#envio-destino-sucursal-label" ).show();
            }else{
			    jQuery(".domicilio-destino" ).fadeIn(800);				
                jQuery("#envio-destino-sucursal" ).hide();
                jQuery("#envio-destino-sucursal-label" ).hide();
	        }
        });
		jQuery("#envio-direccion-facturacion-check" ).change(function () {  
            var direccionFacturacion = jQuery('#envio-direccion-facturacion-check').is(':checked');
            if(direccionFacturacion){
				jQuery(".domicilio").find("input").attr("disabled", false);
				jQuery(".domicilio").find("select").attr("disabled", false);
			}else{
				jQuery(".domicilio").find("input").attr("disabled", true);
				jQuery(".domicilio").find("select").attr("disabled", true);
			}        		
		});
		$('#envio-origen-provincia').focus();
		//Click Envio carga valores en vista
		jQuery(".botonmodificar" ).click(function () {
            var id = $(this).attr('id_envio'); //jQuery(this).children( 'a').text().trim();  
            var duplicar =  $(this).attr('duplicar');
			var html = '';
			confirm2('Podés modificar o duplicar el envío a partir de los datos de el que seleccionaste' ,'habilitarmodificar('+ id +');', 'habilitarduplicar('+id+');',{'lblTitle' :'Seleccionaste un envío' , 'lblAceptar' : '<i class="fa fa-fa-btn fa-edit fa-fw"></i>Modificar' , 'lblCancelar':'<i class="fa fa-fa-btn fa-copy fa-fw"></i>Duplicar' })   
		});
		combosOrigenDisabled(true); //Lo deshabilitado siempre 
		$(".botonesSeleccion").hide(); //Oculto los checkbox y seleccion multiple
		$(".chkEnvios").hide(); //Oculto los checkbox y seleccion multiple
		$(".clsthSelTodos").hide(); //Oculto los checkbox y seleccion multiple
		if (provincia_origen != "" && sucursal_origen != ""){
			jQuery('#envio-origen-provincia').val(provincia_origen);
			cambioSucursales(sucursal_origen);
			datoscombosok = true;
			combosOrigenDisabled(true);
			//debugger;
			$('#dvModificarEnvio').removeClass('v-alineacion');
			$('#divSelProvincia').removeClass('col-sm-5');
			$('#divSelProvincia').addClass('col-sm-6');
			$("#dvModificarEnvio").css('display', "none");
		} else {
				$('#dvMoficarEnvio').css('display', "inline");
				$('#dvModificarEnvio').addClass('v-alineacion');
				$('#divSelProvincia').removeClass('col-sm-6');
				$('#divSelProvincia').addClass('col-sm-5');				
				initSeleccionComboSucursal();
		}
		textosumatoria = ' La suma del largo + ancho + altura no debe superar 2.5mts. ';
		if (maximo_largo != "" && maximo_largo != "0"){
			$("#spLargo").html("(Tolerancia " + (Number(maximo_largo)/100) + " metros)");
			$('#envio-largo').attr('title',$('#envio-largo').attr('texto_ayuda') + '. ' + $("#spLargo").html() + '. ' + textosumatoria );
		}
		if (maximo_ancho != "" && maximo_ancho != "0"){
			$("#spAncho").html("(Tolerancia " + (Number(maximo_ancho)/100) + " metros)");
			$('#envio-ancho').attr('title',$('#envio-ancho').attr('texto_ayuda') + '. ' + $("#spAncho").html() + '. ' + textosumatoria );
		}
		if (maximo_altura != "" && maximo_altura != "0"){
			$("#spAltura").html("(Tolerancia " + (Number(maximo_altura)/100) + " metros)");
			$('#envio-espesor').attr('title',$('#envio-espesor').attr('texto_ayuda') + '. ' + $("#spAltura").html() + '. ' + textosumatoria );
		}
		
	});
function setDatosForm(elid){
	$("#envio-origen-sucursal").html('<option value="" >Seleccionar ...</option>');
	$("#envio-destino-sucursal").html('<option value="" >Seleccionar ...</option>');
	document.getElementById("envio-destino-direccion-check").checked = false;
	loading();
	$('#divalerta').hide();
	jQuery.ajax({
		   type: "get",
		   url: laurl + '/envio/'+elid+'/',
		   data:'_token = ' + eltoken,
		   success: function( msg ) {
				datoscombosok=true;
				combosOrigenDisabled(true);
				var provincia_orig = jQuery.trim(msg.origen_provincia);
				var localidad_orig = jQuery.trim(msg.origen_localidad);
				var sucursal_orig = jQuery.trim(msg.origen_sucursal);
				jQuery('#envio-origen-provincia').removeAttr('selected');	
				jQuery('#envio-origen-provincia').val(provincia_orig);
				cambioLocalidades(localidad_orig,"origen");
				cambioSucursales(sucursal_orig,"origen");			
				var provincia_dest = ""; if (msg.destino_provincia != undefined && msg.destino_provincia != null) provincia_dest = jQuery.trim(msg.destino_provincia);						
				var localidad_dest = ""; if (msg.destino_localidad != undefined && msg.destino_localidad != null) localidad_dest = jQuery.trim(msg.destino_localidad);				
				var sucursal_dest  = ""; if (msg.destino_sucursal != undefined && msg.destino_sucursal != null)   sucursal_dest  = jQuery.trim(msg.destino_sucursal);
				jQuery('#envio-destino-provincia').removeAttr('selected');
				jQuery('#envio-destino-provincia').val(provincia_dest);
				if ( (sucursal_dest != undefined) && (sucursal_dest != null) && (sucursal_dest != '') ){
					document.getElementById("envio-destino-direccion-check").checked = true; //Destino en sucursal Checked
					cambioSucursales(sucursal_dest,"destino");
					$("#envio-destino-localidad").val("");
					jQuery(".domicilio-destino" ).fadeOut(800);
					jQuery("#envio-destino-sucursal" ).show();
					jQuery("#envio-destino-sucursal-label" ).show();
				}else{
					jQuery(".domicilio-destino" ).fadeIn(800);
					jQuery('#envio-destino-direccion-check').prop('checked',false);
					$("#envio-destino-localidad").val(localidad_dest);
					cambioSucursales("","destino");
					document.getElementById("envio-destino-direccion-check").checked = false;
					jQuery("#envio-destino-sucursal" ).hide();
				}
				unloading();
				var peso = "";
				var largo = "";
				var ancho = "";
				var altura = "";
				var valor = "";
				if (msg.peso   != undefined && msg.peso   != null) peso = msg.peso + ""; peso = peso.replace('.',',');
				if (msg.largo  != undefined && msg.largo  != null) largo = msg.largo + ""; largo = largo.replace('.',',');
				if (msg.ancho  != undefined && msg.ancho  != null) ancho = msg.ancho + ""; ancho = ancho.replace('.',',');
				if (msg.altura != undefined && msg.altura != null) altura = msg.altura + ""; altura = altura.replace('.',',');
				if (msg.valor  != undefined && msg.valor  != null) valor = msg.valor + ""; valor = valor.replace('.',',');
				jQuery("#envio-destino-nombre").val(msg.destino_nombre);
				jQuery("#envio-destino-altura").val(msg.destino_altura);
				jQuery("#envio-destino-calle").val(msg.destino_calle);
				jQuery("#envio-destino-piso").val(msg.destino_piso);
				jQuery("#envio-destino-departamento").val(msg.destino_departamento);
				jQuery("#envio-destino-observaciones").val(msg.destino_observaciones);
				jQuery("#envio-destino-cp").val(msg.destino_cp);
				jQuery("#envio-destino-cod_area").val(msg.destino_cod_area);
				jQuery("#envio-destino-telefono").val($("#envio-destino-telefono").masked(msg.destino_telefono));
				jQuery("#envio-destino-celular").val($("#envio-destino-celular").masked(msg.destino_celular));
				jQuery("#envio-destino-mail").val(msg.destino_mail);
				jQuery("#tipo_producto").val(msg.tipo_producto);
				jQuery("#envio-peso").val(parseInt(peso));
				jQuery("#envio-largo").val(parseInt(largo));
				jQuery("#envio-ancho").val(parseInt(ancho));
				jQuery("#envio-espesor").val(parseInt(altura));
				jQuery("#envio-valor").val($('#envio-valor').masked(msg.valor) );			
			},
			error: function(XMLHttpRequest, textStatus, errorThrown){
				unloading();
				on_error_session(XMLHttpRequest, textStatus, errorThrown);
			}
	});
}
function habilitarmodificar(id){
	$('#btnmodificar').css('display','block');
	$('#btnagregar').css('display','none');
	scroll_arriba('#lienvio');
	$('#mensaje_alerta').html('Se cargaron los datos del envío seleccionado para que lo puedas modidicar');
	$('#divalerta').show();
	jQuery("#id_envio").val( id );
	setDatosForm(id);
}
function habilitarduplicar(id){
	loading();
	setTimeout(function(){
		window.location.href="/duplicarenvio?id=" + id;
	},1000);
}	
function limpiaComboSucuLocalidad(){
	$("#envio-destino-localidad").val("");
	$("#envio-destino-sucursal").val("");
	$("#envio-destino-provincia").val("");
}
function cargandodash(){
	$('#modalZonas').modal('toggle');
	//loading3('<span style="font-size:18px;text-align:left !important;" >Cargando tu panel...</span>',"<img src='/img/cajasloading4.gif' style='width:65%;' />",undefined,'blink_text');
	loading("Cargando tu panel...");
	irConAjax('/dashboard',undefined,'GET');
}
function setComboSucursal(){
	var mensaje = "";
	if ($("#envio-origenmodal-provincia").val() == ""){
		mensaje = "Debe seleccionar una provincia para poder continuar";
		$("#msgErrorModlal").html(mensaje);
	} else if ($("#envio-origenmodal-sucursal").val() == ""){
		mensaje = "Debe seleccionar una sucursal para poder continuar";
		$("#msgErrorModlal").html(mensaje);
	} else {
			datoscombosok = true; //SE SETEO CORRECTAMENTE LAS SUCURSALES
			// MODO EDICION COMO CUANDO HACES CLIC EN EL ID DEL ENVIO
			var provincia_id = $("#envio-origenmodal-provincia").val();
			//DEPRECATED var localidad_id = $("#envio-origenmodal-localidad").val();
			var sucursal_id  = $("#envio-origenmodal-sucursal").val();			
			jQuery('#envio-origen-provincia').val(provincia_id);
			//DEPRECATED cambioLocalidades(localidad_id);
			cambioSucursales(sucursal_id);
			$('#modalZonas').modal('toggle');
			combosOrigenDisabled(true);
	}
}
function combosOrigenDisabled(param){
	document.getElementById("envio-origen-provincia").disabled = param;
	document.getElementById("envio-origen-sucursal").disabled = param;	
}
function cambiarProvinciaModal() {
	var provincia = jQuery('#envio-origenmodal-provincia').val();
	var localidad = "0";
	$("#envio-origenmodal-sucursal").html('<option value="" selected="selected">Seleccionar ...</option>');
	if (provincia == "")
	return;
	jQuery.ajax({
	   type: "get",
	   url: laurl+'/sucursales/'+provincia+'/'+localidad +'/I',
	   data:'_token = ' + eltoken,
	   success: function( msg ) {				   
		  var sucus = msg.sucursales;
		  for(var i = 0; i< sucus.length; i++ ){
				strselected = '';
				$("#envio-origenmodal-sucursal").append("<option value= "+sucus[i].codigoSucursal + strselected + ">"+sucus[i].descripcion+"</option>");
		  }
	   }
   });
}
function cambiacajita(tipo){
	if (tipo == undefined) {
		$('#imgcaja').attr('src','/img/cajamedidas.jpeg');
		return;
	}
	$('#imgcaja').attr('src','/img/cajamedidas_' + tipo + '.gif');
}		
	//js agrega evento para atrapar el click on tab y modifica el fondo para formar las img de flechas paso a paso --	
	$('a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
		var target = $(e.target).attr("href") // activated tab  
		if (target == '#panel2'){
			$('#destino').removeClass('botontab-estadoinicial');
			$('#ulenvios').css('background-position-y','-33px');
			cambiarClass('#envio','botontab','botontabsel');
			cambiarClass('#destino','botontab','botontabsel');
			cambiarClass('#producto','botontabsel','botontab');
			$('#etiqueta-datosdel').html('Destino');
			$('#envio-destino-nombre').focus();
		} else if(target == '#panel3') {
			$('#producto').removeClass('botontab-estadoinicial');
			$('#ulenvios').css('background-position-y','-66px');
			cambiarClass('#envio','botontab','botontabsel');
			cambiarClass('#destino','botontab','botontabsel');
			cambiarClass('#producto','botontab','botontabsel');
			$('#etiqueta-datosdel').html('Paquete');
			$('#tipo_producto').focus();
		} else if(target == '#panel1') {
			$('#ulenvios').css('background-position-y','0px');
			cambiarClass('#envio','botontab','botontabsel');
			cambiarClass('#destino','botontabsel','botontab');
			cambiarClass('#producto','botontabsel','botontab');
			$('#etiqueta-datosdel').html('Envío');
			$('#envio-origen-provincia').focus();
		}
	});
	function checkCampos1(){
		if (datoscombosok == false) { initSeleccionComboSucursal(); return; }
		var mensaje = "";
		if ($("#envio-origen-provincia").val() == ""){
			mensaje += "Provincia<br/>";
		}
		if ($("#envio-origen-sucursal").val() == ""){
			mensaje += "Sucursal<br/>";
		}
		return mensaje;
	}
	function checkCampos2(){
		if (datoscombosok == false) { initSeleccionComboSucursal(); return; }
		var mensaje = "";
			
		if (myTrim($("#envio-destino-nombre").val()) == "") mensaje += "Apellido y Nombre<br/>";
		if (myTrim($("#envio-destino-provincia").val()) == "") mensaje += "Provincia de destino<br/>";
		
		if (document.getElementById("envio-destino-direccion-check").checked == true){
				$("#retiraensucu").val("S");
				if (myTrim($("#envio-destino-sucursal").val()) == "")
					mensaje += "Sucursal de destino<br/>";					
		} else 	{
					$("#retiraensucu").val("N");
					if (myTrim($("#envio-destino-localidad").val()) == ""){
						mensaje += "Localidad  de destino<br/>";
					} else 	{
								if (validar_letraynros($("#envio-destino-localidad").val()) == false)
								mensaje += "La localidad solo acepta letras y n&uacute;meros.<br/>";
							}
					if (myTrim($("#envio-destino-calle").val()) == "")
						mensaje += "Calle de destino<br/>";
					if (myTrim($("#envio-destino-altura").val()) == "")
						mensaje += "Altura de destino<br/>";
				}
		if (myTrim($("#envio-destino-cp").val()) == "")
			mensaje += "C&oacute;digo postal de destino<br/>";
		
		//{{-- /*************uso de cleanVal de la librería maskplugin x q esos inputs tienen máscara *************/  --}}
		if (myTrim($("#envio-destino-telefono").valorPrimitiva()) == "") mensaje += "Tel&eacute;fono de destino<br/>";
		
		//Cod de area valida numeros
		if (myTrim($("#envio-destino-cod_area").val()) != ""){
				if (validar_numero2($("#envio-destino-cod_area").valorPrimitiva()) == false)
					mensaje += "El cod area debe ser num&eacute;rico<br/>";
		}
		
		//Telefono valida numeros
		if (myTrim($("#envio-destino-telefono").valorPrimitiva()) != ""){
				if (validar_numero2($("#envio-destino-telefono").valorPrimitiva()) == false)
					mensaje += "El tel&eacute;fono debe ser num&eacute;rico<br/>";
		}
		
		//Celular valida numeros
		if (myTrim($("#envio-destino-celular").valorPrimitiva()) != ""){
				if (validar_numero2($("#envio-destino-celular").valorPrimitiva()) == false)
					mensaje += "El tel&eacute;fono celular debe ser num&eacute;rico<br/>";
		}
		
		if ( (myTrim($("#envio-destino-mail").val()) == "") || (!validarMail("envio-destino-mail")) ){
			mensaje += "Mail (Debe ser v&aacute;lido)<br/>";
		}

		return mensaje;
	}
	function checkCampos3(){
		if (datoscombosok == false) { initSeleccionComboSucursal(); return; }
		var mensaje = "";
		var largo_ok = true;
		var ancho_ok = true;
		var alto_ok  = true;
		
		//{{-- /*************uso de cleanVal de la librería maskplugin x q esos inputs tienen máscara *************/  --}}			
		if (myTrim($("#tipo_producto").val()) == "") mensaje += "Tipo de producto<br/>";
		if (myTrim($("#envio-peso").valorPrimitiva()) == "") mensaje += "Peso<br/>";
		if (myTrim($("#envio-largo").valorPrimitiva()) == "") { largo_ok = false; mensaje += "Largo<br/>"; }
		if (myTrim($("#envio-ancho").valorPrimitiva()) == "") { ancho_ok = false; mensaje += "Ancho<br/>"; }
		if (myTrim($("#envio-espesor").valorPrimitiva()) == "") { alto_ok = false; mensaje += "Altura<br/>"; }
		if (myTrim($("#envio-valor").valorPrimitiva()) == "") mensaje += "Valor declarado<br/>";
		
		
		var tipoEntrega = "DOMICILIO";
		if (document.getElementById("envio-destino-direccion-check").checked == true){
			tipoEntrega = "SUCURSAL";
		}
		
		if (myTrim($("#envio-peso").valorPrimitiva()) != ""){
			
			if (validar_numero2($("#envio-peso").val().replace(',','.')) == false){
				mensaje += "El peso debe ser num&eacute;rico<br/>";
			} else 	{
					
						if (Number($("#envio-peso").val().replace(',','.')) <= 0){
							mensaje += "El peso debe ser mayor a 0.<br/>";
						} else 	{
									
									if (tolerancia[$("#tipo_producto").val() + "_" + tipoEntrega] != undefined){
										valorTolerancia = Number(tolerancia[$("#tipo_producto").val() + "_" + tipoEntrega]);
										if (Number($("#envio-peso").val().replace(',','.')) > valorTolerancia)
										mensaje += "El peso debe ser menor o igual a " + (valorTolerancia/1000) + " Kg.<br/>";
									} else {
											if (Number($("#envio-peso").val().replace(',','.')) > 30000)
											mensaje += "El peso debe ser menor a 30 Kg<br/>";
									}
									
								}
								
					}
		
		}
		
		if (myTrim($("#envio-largo").valorPrimitiva()) != ""){
			
			if (validar_numero($("#envio-largo").val().replace(',','.')) == false){
				mensaje += "El largo debe ser num&eacute;rico.<br/>";
				largo_ok = false;
			} 	else 	{
							var envio_largo = Number($("#envio-largo").val().replace(',','.'));
							if (envio_largo <= 0){
								mensaje += "El largo debe ser mayor a 0.<br/>";
								largo_ok = false;
							} else 	{
								
										if ( (maximo_largo != "") && (maximo_largo != "0") && (envio_largo > Number(maximo_largo)) ){
											mensaje += "El largo debe ser menor o igual a " + maximo_largo + " cm.<br/>";
											largo_ok = false;
										}
										
									}
					}
					
		}
		
		if (myTrim($("#envio-ancho").valorPrimitiva()) != ""){
			
			if (validar_numero($("#envio-ancho").val().replace(',','.')) == false){
				mensaje += "El ancho debe ser num&eacute;rico.<br/>";
				ancho_ok = false;
			}	else 	{
							var envio_ancho = Number($("#envio-ancho").val().replace(',','.'));
							if (envio_ancho <= 0){
								mensaje += "El ancho debe ser mayor a 0.<br/>";
								ancho_ok = false;
							} else 	{
								
										if ( (maximo_ancho != "") && (maximo_ancho != "0") && (envio_ancho > Number(maximo_ancho)) ){
											mensaje += "El ancho debe ser menor o igual a " + maximo_ancho + " cm.<br/>";
											ancho_ok = false;
										}
										
									}
						}
		
		}
		
		if (myTrim($("#envio-espesor").valorPrimitiva()) != ""){
			
			if (validar_numero($("#envio-espesor").val().replace(',','.')) == false){
				mensaje += "La altura debe ser num&eacute;rico.<br/>";
				alto_ok = false;
			}	else 	{
							var envio_espesor = Number($("#envio-espesor").val().replace(',','.'));
							if (envio_espesor <= 0){
								mensaje += "La altura debe ser mayor a 0.<br/>";
								alto_ok = false;
							} else 	{
								
										if ( (maximo_altura != "") && (maximo_altura != "0") && (envio_espesor > Number(maximo_altura)) ){
											mensaje += "La altura debe ser menor o igual a " + maximo_altura + " cm.<br/>";
											alto_ok = false;
										}
										
									}
						}
		
		}
		//Si tiene el largo, ancho y alto correcto verifico si la suma total no excede el maximo permitido.
		if ( (largo_ok == true) && (ancho_ok == true) && (alto_ok == true) ){
			
			var suma_laa = Number($("#envio-largo").val().replace(',','.')) + Number($("#envio-ancho").val().replace(',','.')) + Number($("#envio-espesor").val().replace(',','.'));
			
			if ( (maximo_laa != "") && (maximo_laa != "0") && (suma_laa > Number(maximo_laa)) ){
				
				maximo_laa_mtrs = Number(maximo_laa) / 100;
				mensaje += "La suma (largo + ancho + altura) debe ser menor o igual a " + maximo_laa_mtrs + " metros.<br/>";
				
			}
			
		}
		
		if (myTrim($("#envio-valor").valorPrimitiva()) != ""){
			
			if (validar_numero($("#envio-valor").valorPrimitiva()) == false){
				mensaje += "El valor declarado debe ser num&eacute;rico.<br/>";
			} else 	{
						var valordeclarado = Number($("#envio-valor").valorPrimitiva());
						if (valordeclarado <= 0){
							mensaje += "El valor declarado debe ser mayor 0.<br/>";
						}
					}
		
		}
		
		return mensaje;
	}
	function leyendaTolerancia(){
		var tipoEntrega = "DOMICILIO";
		if (document.getElementById("envio-destino-direccion-check").checked == true){
			tipoEntrega = "SUCURSAL";
		}
		if (tolerancia[$("#tipo_producto").val() + "_" + tipoEntrega] != undefined){
			valorTolerancia = Number(tolerancia[$("#tipo_producto").val() + "_" + tipoEntrega]);
			t_pesoMaximo = Number(toleranciaPesoMaximo[$("#tipo_producto").val() + "_" + tipoEntrega]);
			t_porcentaje = Number(toleranciaPorcentaje[$("#tipo_producto").val() + "_" + tipoEntrega]);
			
			var textotolerancia = "";
			if (t_porcentaje != 0){
				textotolerancia = "(Peso m&aacute;ximo " + t_pesoMaximo + " Kg + tolerancia " + t_porcentaje + " % = " + (valorTolerancia/1000) + " Kg)";
			} else {
				textotolerancia = "(Peso m&aacute;ximo " + t_pesoMaximo + " Kg)";
			}
			//$("#spTolerancia").html("(Tolerancia " + valorTolerancia + " grs)");
			//$("#spTolerancia").html("(Tolerancia " + (valorTolerancia/1000) + " Kg)");
			$("#spTolerancia").html(textotolerancia);
			//$("#envio-peso").attr('title', $("#envio-peso").attr('texto_ayuda') + '. dddddddd ' );
		} else 	{
				$("#spTolerancia").html("");
				}
	}
	function clicksiguiente(id){
		if (datoscombosok == false) { initSeleccionComboSucursal(); return; }
		if (id == "#lidestino"){
			var mensaje = checkCampos1();
			if (mensaje != ""){
				alert2("Para poder continuar debés ingresar los siguientes campos:<br/>" + mensaje);
				return;
			}
		}
		if (id == "#liproducto"){
			var mensaje = checkCampos2();
			if (mensaje != ""){
				alert2("Para poder continuar debés ingresar los siguientes campos:<br/>" + mensaje);
				return;
			} else {
				leyendaTolerancia();
			}
		}
		$(id + ' a')[0].click();
		$('html, body').delay(500).animate({
							scrollTop: $(id + ' a').offset().top - 50
						},500);

	}
	function cambiarClass(id,clase1,clase2){
		$(id).removeClass(clase1);
		$(id).addClass(clase2);
	}
	function activar_ayuda(){
		if ( $('#linkayuda').html() == "activar ayuda"){
			$('.ayudita').tooltip('enable');
			$('#envio-origen-nombre').tooltip('show');
			$('#destino-origen-nombre').tooltip('show');
			$('#tipo_producto').tooltip('show');			
			$('.ayudita').tooltip({trigger:'hover'});
			$('#linkayuda').html("desactivar la ayuda");
			
		} else {
			$('#envio-origen-nombre').tooltip('hide');
			$('#destino-origen-nombre').tooltip('hide');
			$('#tipo_producto').tooltip('hide');						
			$('.ayudita').tooltip('disable');
			$('#linkayuda').html("activar ayuda");
		}
	}
	$('.form-control').addClass('ayudita');
	$('.boton-siguiente').addClass('ayudita');
	window.criterio_sucursal = '<?php echo $criterio_sucursal; ?>';
	window.criterio_provincia = '<?php echo $criterio_provincia; ?>';

	$(document).ready(function(){
		$('.ayudita').tooltip('disable');
		$('.boton-siguiente').tooltip('disable');
		
		if (window.criterio_provincia){
			$("#envio-origen-provincia > option:contains('"+ window.criterio_provincia +"')").prop('selected', 'yes');
			$('#envio-origen-provincia').trigger('change');
		}
	});	
	function enviarpedido(){
		irConAjax(urlcheckout,"loading3('Cotizando...','<img src=\"/img/cubitozoomgira.gif\" />',undefined,'blink_text')",'GET','frmpedido');
	}
	function initSeleccionComboSucursal(){
		var html = "";
		$("#envio-origen-sucursal").val("");
		html += '<div class="form-group">';
		html += '	<label for="origen" class="col-sm-3 control-label v-alineacion">Provincia<span class="spReq" >*</span></label>';
		html += '		<div class="col-sm-6 v-alineacion" id="contenedor-combo-provincia-modal" >';
		html += ' 			<select title="Elegí la provincia y luego la localidad de la misma desde donde enviás" onchange="cambiarProvinciaModal();" name="origen_provincia_modal" id="envio-origenmodal-provincia" class="form-control " required>';
		html += '			<option value="" selected >Seleccionar...</option>';
							html += htmlprovincias;
		html += ' 			</select>';
		html += '		</div>';
		html += '	</div>';
		html += '</div>';
		html += '<div class="form-group">';
		html += '	<label for="origen" class="col-sm-3 control-label v-alineacion">Sucursal<span class="spReq" >*</span></label>';
		html += '		<div class="col-sm-6 v-alineacion" id="contenedor-combo-sucursal-modal" >';
		html += '			<select id="envio-origenmodal-sucursal" class="form-control" required ><option value="" >Seleccionar...</option></select>';
		html += '		</div>';
		html += '	</div>';
		html += '</div>';	
		html += '<div class="modal-footer" id="msgErrorModlal" ></div>';
		html += '<div class="modal-footer" id="dvBotonCierre" ><button type="button" class="btn btn-default" onclick="setComboSucursal();" >Aceptar</button><button type="button" class="btn btn-default" onclick="cargandodash();" >Salir</button></div>';

		alert2(html,"",{"idcuerpo":"modalZonasBody","idmodal":"modalZonas","idbotones":"modalZonasFooter","idtitle":"modalZonasMensaje","lblTitle":"Vas a llevar tu/s paquetes a:",'botonX':{'display':'none'} });
		$('#btnX2').css('display','none');
		$("#modalZonasFooter").hide();
		$("#msgErrorModlal").html("&nbsp;");
		$("#envio-origenmodal-provincia").val($("#envio-origen-provincia").val());
		cambioSucursales("","origenmodal");
	}