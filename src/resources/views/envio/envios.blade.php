
@extends('layouts.app_correo')
@section('content')
<style>
.hide{
	display:none;
}
</style>


<style class="cp-pen-styles">
@keyframes arrows {
  0% {
    border-left: 10px solid transparent;
    border-bottom: 10px solid transparent;
    transform: translate(0.33333px, -20.33333px) rotate(-45deg);
  }
  10%, 90% {
    border-left: 10px solid transparent;
    border-bottom: 10px solid transparent;
  }
  50% {
    border-left: 10px solid rgba(0, 0, 0, 0.4);
    border-bottom: 10px solid rgba(0, 0, 0, 0.4);
    transform: translate(0.33333px, 0px) rotate(-45deg);
  }
  100% {
    border-left: 10px solid transparent;
    border-bottom: 10px solid transparent;
    transform: translate(0.33333px, 20.33333px) rotate(-45deg);
  }
}
#spTolerancia{/*font-size:14px;font-weight:bold;*/}
#spLargo{font-size:14px;font-weight:bold;display:none;}
#spAncho{font-size:14px;font-weight:bold;display:none;}
#spAltura{font-size:14px;font-weight:bold;display:none;}
#envio-largo{display:inline;}
#envio-ancho{display:inline;}
#envio-espesor{display:inline;}
.clsEnvioPeso{display:inline;}
.botonLi1{margin-left:-33px;}
.botonLi3{margin-left:35px;}
.mensaje-pickup{font-weight:bold;color:#152663;}
</style>
<style class="cp-pen-styles">
	
@-webkit-keyframes rebote {
  0%,
  20%,
  50%,
  80%,
  100% {
    -webkit-transform: translateX(65px);
    transform: translateX(65px);
  }
  40% {
    -webkit-transform: translateX(50px);
    transform: translateX(50px);
  }
  60% {
    -webkit-transform: translateX(60px);
    transform: translateX(60px);
  }
}
@-moz-keyframes rebote {
  0%,
  20%,
  50%,
  80%,
  100% {
    transform: translateX(65px);
  }
  40% {
    transform: translateX(50px);
  }
  60% {
    transform: translateX(60px);
  }
}
@keyframes rebote {
  0%,
  20%,
  50%,
  80%,
  100% {
    -ms-transform: translateX(65px);
    transform: translateX(65px);
  }
  40% {
    -ms-transform: translateX(50px);
    transform: translateX(50px);
  }
  60% {
    -ms-transform: translateX(60px);
    transform: translateX(60px);
  }
}
.page-header{
  margin-left: 15px;
}	
.arrowderecha {
  opacity: 0.2;
  position: fixed;
  top: 50%;
  right: 0;
  margin-top: -20px;
  width: 40px;
  height: 40px;
  background-image: url("{{ url('/') }}/img/flechaderecha.svg");
  background-size: contain;
}
.rebote {
  -webkit-animation: bounce 2s infinite;
  animation: rebote 2s infinite;
}
#page-wrapper{
    margin: 0 auto;
    width: 90%;
}
.spReq{color:red;font-weight:bold;font-size:19px;margin-left:5px;}
.descripcion{ font-size:10px;}

@media (min-width: 1200px){
	.encabezado {
		margin-left: 130px;
	}
}

.col-sm-12.encabezado {
    margin-bottom: 45px;
}

.col-sm-12.encabezado p {
    font-weight: bold;
	text-align: center;
}

/*  Always set the map height 
	explicitly to define the size of the div
	* element that contains the map. 
*/
															  
	#map {
		height: 100%;
		width: 100%;
	}
  
	.map {
		height: 400px;
		width: 60%;
		margin-bottom: 20px;
		 margin-left: 26%;														
	}
	
	.encabezado .col-sm-3 {
		margin-left: 7%;
	}

	
	.showMap{
		display:none;
	}
	
	@media screen and (min-width: 765px) and (max-width: 1040px) {
		input#envio-destino-telefono{
			    width: 85%;
				margin-left: 10px;
		}
		
		input#envio-destino-celular{
				width: 85%;
				margin-left: 10px;
		}
	}
	
	span.datosSucursal {
		font-size: 10px;
		margin-top: -6px;
		margin-left: 10px;
		display: block;
	}
	span.datosSucursal1 {
		font-size: 10px;
		margin-top: -6px;
		margin-left: 10px;
		display: block;
	}

	span.datosLocker{
		font-size: 10px;
		margin-top: -6px;
		margin-left: 10px;
		display: block;
	}
	.envio .encabezado label { width: 200px; }
	
	/*
	label.no-disponible {
		font-size: 12px;
		color: lightgray;
	}
	*/
	/*
	 * 19-06-2019 : SP - Lockers no disponibles
	 */
	 
</style>


<script>
	traerDomicilio();
		var templateurl = "envio";
		var eltoken = "<?php echo csrf_token() ?>";
		var laurl= "{{ url('/') }}";
		var sinEnviosMsg = "Sin env&iacute;os";
		var sucursalesLockersProvincia = [];
		var latCenter;
		var lngCenter;
		var sucursalesPudoProvincia = []; /* kb-156 - add line */
		function restituirMascara() {
				$('#envio-largo').val($('#envio-largo').masked( $('#envio-largo').val() ));
				$('#envio-ancho').val($('#envio-ancho').masked( $('#envio-ancho').val() ));
				$('#envio-espesor').val($('#envio-espesor').masked($('#envio-espesor').val() ));
				$('#envio-valor').val($('#envio-valor').masked($('#envio-valor').val() ));
				$('#envio-peso').val($('#envio-peso').masked($('#envio-peso').val() ));
				$('#envio-destino-celular').val( $('#envio-destino-celular').masked( $('#envio-destino-celular').val()  ));
				$('#envio-destino-telefono').val($('#envio-destino-telefono').masked( $('#envio-destino-telefono').val()  ));
		}
		function checkReq2(){
			if (checkReq()){
				checkNro("envio-peso");
				checkNro("envio-valor");
				$("#envio-destino-direccion").val($("#envio-destino-calle").val());
				$('#imgcargando').css('display','inline');
				$('#envio-destino-telefono').val($('#envio-destino-telefono').cleanVal())
				$('#envio-destino-celular').val($('#envio-destino-celular').cleanVal());
				$('#envio-largo').val(Number($('#envio-largo').valorPrimitiva() ));
				$('#envio-ancho').val(Number($('#envio-ancho').valorPrimitiva() )); 
				$('#envio-espesor').val(Number($('#envio-espesor').valorPrimitiva() ));
				$('#envio-valor').val(Number($('#envio-valor').valorPrimitiva() ));
				
				var pesoKiloAGramos = Number($("#envio-peso").valorPrimitiva()) * 1000;
				$("#envio-peso-hidden").val($("#envio-peso").val());
				$("#envio-peso").hide();
				$("#envio-peso-hidden").show();
				$("#envio-peso").val(pesoKiloAGramos.toFixed(0));
				document.getElementById("formEnvioAgregar").submit();
			}
		}
		function checkReqMod(){
			var id = jQuery('#id_envio').val();
			if (checkReq() && id != ''){
				checkNro("envio-peso");
				checkNro("envio-valor");
				$("#envio-destino-direccion").val($("#envio-destino-calle").val());
				$('#envio-largo').val(Number($('#envio-largo').valorPrimitiva() ));
				$('#envio-ancho').val(Number($('#envio-ancho').valorPrimitiva() ));
				$('#envio-espesor').val(Number($('#envio-espesor').valorPrimitiva() ));
				$('#envio-valor').val(Number($('#envio-valor').valorPrimitiva() ));
				$('#envio-destino-celular').val(Number($('#envio-destino-celular').valorPrimitiva()));
				
				var pesoOriginal = $('#envio-peso').val(); //El original estaba en kilos
				var pesoKiloAGramos = Number($('#envio-peso').valorPrimitiva()) * 1000; //Convierto kilo a gramos
				$('#envio-peso').val(pesoKiloAGramos.toFixed(0));
				const data = jQuery('#formEnvioAgregar').serializeArray(); //Lo serializo

				$('#envio-peso').val(pesoOriginal); //Guardo en el input el valor original (kilos)
				
				// Get the form data with our (yet to be defined) function.
				///const data = getFormDataAsJSON(form);
				$('#imgcargando').css('display','inline');

				/////////////////////////////////////////////////////
				// console.log('data: ', data);

				// // console.log('data[6]: ', data[6]);

				// // console.log('data[6].name: ', data[6].name);
				// // console.log('data[6].value: ', data[6].value);
				
				
				// if( data[6].name == 'check_pickup' && data[6].value == 'si'){
				// 	data[33] = {name: 'logistica', value: 'pickup'};
				// 	$('#envio-logistica').val('pickup');
				// }
				// else{
				// 	$('#envio-logistica').val('drop_off');
				// 	data[33] = {name: 'logistica', value: 'drop_off'};
				// }

				//console.log('data: ', data);
				
				/////////////////////////////////////////////////////

				jQuery.ajax({
					type: "PUT",
					url: laurl + '/envio/' + id,
					data: data,
					dataType: 'json',
					success: function( result ) {
						console.log(result);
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

			//console.log("mensaje: ", mensaje);
			
			
			if (mensaje == ""){
				verificarCamposSucursal();
				return true;
			} else {
					alert2("Por favor complete los campos:<br/>" + mensaje);
					return false;
			}
			$('#imgcargando').css('display','inline');

		}
		function traerDomicilio(){

			var mensaje = "";	

			loading();

			window.jQuery.ajax({
				type: "GET",
				url: la_url + '/traer-domicilio',
				//data: poststr,
				dataType: 'json',
				success: function(result){
					unloading();
					var mensaje = "";
					if (result == undefined || result.msg == undefined){
						mensaje = "Ocurrio un problema, intentelo nuevamente.";
					}else{
					
						//console.log(result.msg);
					
						
						$("#remitente-provincia").val(result.msg.PROVINCIA);
						$("#remitente-localidad").val(result.msg.LOCALIDAD);
						$("#remitente-cp").val(result.msg.CP);					
					}			
				},
				error: function(XMLHttpRequest, textStatus, errorThrown){
					unloading();
					alert2("Hubo un error, intentelo nuevamente.");
				},
				dataFilter: function (data, type) { return data; }
			});
			}

		function archiva(id){
			
			 var url= "{{ url('/') }}";
			 jQuery.ajax({
					type: "get",
					url: url+'/envio-pendiente/' + id,
					data:'_token = <?php echo csrf_token() ?>',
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

		$(document).ready(function() {
    	
	    $('#check_pickup').change(function() {
	      if($('#check_pickup').val() == 'si') {
	        
	        $("#envio-origen-provincia" ).prop('disabled', true);
	      	$("#envio-origen-sucursal" ).prop('disabled', true);
	      }
	      else {
	      	$("#envio-origen-provincia" ).prop('disabled', false);
	      	$("#envio-origen-sucursal" ).prop('disabled', false);
	      }    
	    });
		});
		
		function seteoInicial(){
			var prodef = "<?php echo isset($datos_facturacion->PROVINCIA)?$datos_facturacion->PROVINCIA:""; ?>";
			// if (prodef != ""){
			// 	$("#envio-origen-provincia" ).val(prodef);
			// }
			 
			$("#envio-origen-nombre").val("{{$origen_nombre}}");
			$("#envio-destino-sucursal").html('<option value="" selected="selected">Seleccionar ...</option>');
			$(".datosSucursal").html('');
		//	$("#envio-destino-localidad").html('<option value="" selected="selected">Seleccionar ...</option>');
			$("#envio-origen-sucursal" ).val("");
			$("#envio-destino-provincia" ).val("");
			$("#envio-destino-localidad" ).val("");
			$("#envio-destino-sucursal" ).val("");
			$("#envio-destino-nombre").val("");
			//document.getElementById("envio-destino-direccion-check").checked = false;
			$("#envio-destino-cod_area").val("");
			$("#envio-destino-cod_area_celular").val("");
			$("#envio-destino-telefono").val("");
			$("#envio-destino-celular").val("");
			$("#envio-destino-mail").val("");			
			$("#envio-peso").val("");
			$("#envio-largo").val("");
			$("#envio-ancho").val("");
			$("#envio-espesor").val("");
			$("#envio-valor").val("");
			$("#cpDestiSucu").val("");	
			$("#cpOrigenSucu").val("");	
			//jQuery("#envio-origen-nombre").find("input").attr("disabled", true);
			jQuery(".domicilio").find("input").attr("disabled", true);
			jQuery(".domicilio").find("select").attr("disabled", true);
			jQuery('#envio-direccion-facturacion-check').attr('checked',false);
			//jQuery("#envio-origen-sucursal" ).hide();
			//jQuery("#envio-origen-sucursal-label" ).hide();
			jQuery("#envio-destino-sucursal" ).hide();
			jQuery("#envio-destino-sucursal-label" ).hide();
			jQuery("#envio-destino-locker-label" ).hide();
			jQuery("#sucursal_destino_label" ).hide();
			
			$('#lienviolink').addClass('active');
			
			@if( isset($_tienePickUp) && $_tienePickUp == true)
				$("#envio-origen-provincia").prop('disabled', true);
				$("#envio-origen-sucursal").prop('disabled', true);
			@endif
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
			var url= "{{ url('/') }}";
			$("#envio-" + orig_dest + "-localidad").html('<option value="" selected="selected">Seleccionar ...</option>');
			if (($("#envio-" + orig_dest + "-provincia").val() == "")||($("#envio-" + orig_dest + "-provincia").val() == ""))
			return;
			
			jQuery.ajax({
				type: "get",
				url: url+'/localidades/'+provincia,
				data:'_token = <?php echo csrf_token() ?>',
				success: function( msg ) {
				   for(var i = 0; i< msg.length; i++ ){
						$("#envio-" + orig_dest + "-localidad").append("<option value= "+msg[i].codigo+">"+msg[i].nombre+"</option>");
				   } 
				   if (valordefault != undefined) $("#envio-" + orig_dest + "-localidad").val(valordefault);
				}
			});
		}

		function cambioSucursales(valordefault,orig_dest){
			$('.datosSucursal').html('');
			$('.datosSucursal1').html('');
			$('.datosLocker').html('');
		
			if(orig_dest == undefined){
				$("#cpOrigenSucu").val(valordefault);						
			}

			if (orig_dest == undefined) orig_dest = "origen";
			var provincia = jQuery('#envio-' + orig_dest + '-provincia').val();
			var localidad = "0";
			var sucursalOrigen = [];
			var tipo = "";

			if(orig_dest == "destino"){
				tipo = "E";
			}else{
				tipo = "I";
			}
			
			var url= "{{ url('/') }}";
			$("#envio-" + orig_dest + "-sucursal").html('<option value="" selected="selected">Seleccionar ...</option>');
			
			if (($("#envio-" + orig_dest + "-provincia").val() == "")||($("#envio-" + orig_dest + "-provincia").val() == ""))
			return;
			jQuery.ajax({
			   type: "get",
			   url: url+'/sucursales/'+provincia+'/'+localidad +'/'+tipo,
			   data:'_token = <?php echo csrf_token() ?>',
			   success: function( msg ) {				   
				  var sucus = msg.sucursales;

					var sucusAux = new Array();
					jQuery.ajax({
						type: "get",
						// url: url+'/sucursales-pudo/'+provincia, //para el nuevo envio tiene que ir con lockers
						url: url+'/sucursales-pudos/'+provincia+'/I', //para el nuevo envio tiene que ir con lockers
						data:'_token = <?php echo csrf_token() ?>',
						success: function( res ) {
							sucusAux = res;
							$("#label-modal-locker-pudo").hide();
							//$("#label-screen-locker-pudo").hide();												
							if (sucusAux.length > 0 ) {
								$("#label-modal-locker-pudo").show();
								//$("#label-screen-locker-pudo").show();
							}
							sucus = sucusAux.concat(sucus);
							sucus = sucus.sort(function (o1,o2) {if (o1.descripcion > o2.descripcion) {return 1;} else if (o1.descripcion < o2.descripcion) {return -1;} return 0;});
							sucursalesPudoProvincia = sucusAux;
							// code anterior 

				  sucursalesLockersProvincia = [];
				  
				  for(var i = 0; i< sucus.length; i++ ){
						{{-- esto es para cuando se llama envío desde la búsqueda de index.html  --}}
						strselected = '';
						if (window.criterio_sucursal){
							{{-- tomo la prima parabola x q sino no matchea --}}
							str = sucus[i].descripcion.toUpperCase().substring(0, sucus[i].descripcion.indexOf(' ') ); 
							if (window.criterio_sucursal.indexOf( str ) >= 0 ){
								strselected = ' selected="selected" ';
							} else {
								strselected = '';
							}
						}				
						
						if(orig_dest == 'destino'){
														
							sucursalesLockersProvincia[i] = cargaDatos(sucursalesLockersProvincia, sucus ,i);
													
							cargaLatLngCenter(sucursalesLockersProvincia, valordefault, i);
						
						}
					$("#envio-" + orig_dest + "-sucursal").append("<option value= "+sucus[i].codigoSucursal + strselected + ">"+sucus[i].descripcion+"</option>");
				  }
				  
				  if(orig_dest == 'destino'){
					   setTimeout(function(){ initMap(); }, 1000);
					  $(".showMap").show();
				  }	  
			   
				 $("#envio-" + orig_dest + "-sucursal").val(valordefault);	
				 
				 if (typeof valordefault !== 'undefined'){									
						sucursalOrigen = busquedaEnDatos(sucus, valordefault);
						if (typeof sucursalOrigen['nombreProvincia'] !== 'undefined'){		  
							  $('.datosSucursal').html('<br/><p>'+sucursalOrigen['domicilio']+' | '+sucursalOrigen['nombreProvincia']+'</p><p>'+sucursalOrigen['horario']+'</p>');	
						}

						if (typeof sucursalOrigen['nombreProvincia'] !== 'undefined'){		  
							  $('.datosSucursal1').html('<br/><p>'+sucursalOrigen['domicilio']+' | '+sucursalOrigen['nombreProvincia']+'</p><p>'+sucursalOrigen['horario']+'</p>');	
						}

						if (typeof sucursalOrigen['nombreProvincia'] !== 'undefined' && orig_dest == "destino"){
							$("#cpDestiSucu").val(sucursalOrigen['codigoSucursal']);	
						}

				  }

				  window.criterio_sucursal = '';
				  return sucus;	
							// en code anterior.
						}
					});
			   }
			   
			}); 		
		}

		function LockerCambio(valordefault,orig_dest){

			$('.datosLocker').html('');
			var provincia = jQuery('#envio-' + orig_dest + '-provincia').val();
			var localidad = "0";
			var sucursalOrigen = [];
			var url= "{{ url('/') }}";
			$("#envio-" + orig_dest + "-sucursal").html('<option value="" selected="selected">Seleccionar ...</option>');
			
			if (($("#envio-" + orig_dest + "-provincia").val() == "")||($("#envio-" + orig_dest + "-provincia").val() == ""))
			return;
			jQuery.ajax({
			   type: "get",
			   url: url+'/sucursales/'+provincia+'/'+localidad +'/I',
			   data:'_token = <?php echo csrf_token() ?>',
			   success: function( msg ) {				   
				  var sucus = msg.sucursales;

					var sucusAux = new Array();
					jQuery.ajax({
						type: "get",
						url: url+'/sucursales-pudos/'+provincia+'/E', //para el nuevo envio tiene que ir con lockers
						data:'_token = <?php echo csrf_token() ?>',
						success: function( res ) {
							sucusAux = res;
							$("#label-modal-locker-pudo").hide();
							//$("#label-screen-locker-pudo").hide();												
							if (sucusAux.length > 0 ) {
								$("#label-modal-locker-pudo").show();
								//$("#label-screen-locker-pudo").show();
							}
							sucus = sucusAux.concat(sucus);
							sucus = sucus.sort(function (o1,o2) {if (o1.descripcion > o2.descripcion) {return 1;} else if (o1.descripcion < o2.descripcion) {return -1;} return 0;});
							sucursalesPudoProvincia = sucusAux;
							// code anterior 

				  sucursalesLockersProvincia = [];
				  
				  for(var i = 0; i< sucus.length; i++ ){
						{{-- esto es para cuando se llama envío desde la búsqueda de index.html  --}}
						strselected = '';
						if (window.criterio_sucursal){
							{{-- tomo la prima parabola x q sino no matchea --}}
							str = sucus[i].descripcion.toUpperCase().substring(0, sucus[i].descripcion.indexOf(' ') ); 
							if (window.criterio_sucursal.indexOf( str ) >= 0 ){
								strselected = ' selected="selected" ';
							} else {
								strselected = '';
							}
						}				
						
						if(orig_dest == 'destino'){
														
							sucursalesLockersProvincia[i] = cargaDatos(sucursalesLockersProvincia, sucus ,i);
													
							cargaLatLngCenter(sucursalesLockersProvincia, valordefault, i);
						
						}
					$("#envio-" + orig_dest + "-sucursal").append("<option value= "+sucus[i].codigoSucursal + strselected + ">"+sucus[i].descripcion+"</option>");
				  }
				  
				  if(orig_dest == 'destino'){
					   setTimeout(function(){ initMap(); }, 1000);
					  $(".showMap").show();
				  }	  
			   
				 $("#envio-" + orig_dest + "-sucursal").val(valordefault);	

				 
				 if (typeof valordefault !== 'undefined'){									
						sucursalOrigen = busquedaEnDatos(sucus, valordefault);
						if (typeof sucursalOrigen['nombreProvincia'] !== 'undefined'){		  
							  $('.datosLocker').html('<br/><p>'+sucursalOrigen['domicilio']+' | '+sucursalOrigen['nombreProvincia']+'</p><p>'+sucursalOrigen['horario']+'</p>');	
						}
				  }

				  window.criterio_sucursal = '';
				  return sucus;	
							// en code anterior.
						}
					});
			   }			   
			}); 		
		}
		
	
		/* Carga el array con los datos de cada sucursal */
		function cargaDatos(sucursalesLockersProvincia, sucus, i, tipo=""){
			
			sucursalesLockersProvincia[i] = new Object() ;
			sucursalesLockersProvincia[i].lat = Number(sucus[i]['latitud']);
			sucursalesLockersProvincia[i].lng = Number(sucus[i]['longitud']);
			sucursalesLockersProvincia[i].horario = sucus[i]['horario'];
			sucursalesLockersProvincia[i].domicilio = sucus[i]['domicilio'];
			sucursalesLockersProvincia[i].descripcion = sucus[i]['descripcion'];
			sucursalesLockersProvincia[i].provincia = sucus[i]['nombreProvincia'];
			sucursalesLockersProvincia[i].codigo = sucus[i]['codigoSucursal'];
			sucursalesLockersProvincia[i].cp = sucus[i]['CP'];

			
			if(tipo == ''){
				sucursalesLockersProvincia[i].altoMax = sucus[i]['altoMax'];
				sucursalesLockersProvincia[i].anchoMax = sucus[i]['anchoMax'];
				sucursalesLockersProvincia[i].largoMax = sucus[i]['largoMax'];
			}
			
			
			return sucursalesLockersProvincia[i];
			
		}
		

		/* Busqueda */
		function busquedaEnDatos(sucus, valordefault){ 
			var sucursal = [];
			
			for(var i=0; i < sucus.length ; i++){
				if(sucus[i].codigoSucursal){	
					if(valordefault == sucus[i].codigoSucursal){					
							sucursal = sucus[i];	
					}
				}
				if(sucus[i].codigo){	
					if(valordefault == sucus[i].codigo){					
							sucursal = sucus[i];	
					}
				}				
			}
			return sucursal;	
		}
		
		
		/* Inicializa foco en el centro del mapa */
		function cargaLatLngCenter(sucursalesLockersProvincia, valordefault, i){ 
		
			if(valordefault == sucursalesLockersProvincia[i].codigo){
				latCenter = sucursalesLockersProvincia[i].lat;
				lngCenter = sucursalesLockersProvincia[i].lng; 		
			}
		}
		
		
		function cambioLockers(valordefault,orig_dest){

			
			if (orig_dest == undefined) orig_dest = "origen";
			var provincia = jQuery('#envio-' + orig_dest + '-provincia').val();
			var localidad = "0";
			var url= "{{ url('/') }}";
			
			$("#envio-" + orig_dest + "-lockers").html('<option value="" selected="selected">Seleccionar ...</option>');
			
			if (($("#envio-" + orig_dest + "-provincia").val() == "")||($("#envio-" + orig_dest + "-provincia").val() == ""))
			return;
	
			jQuery.ajax({
			   type: "get",
			   url: url+'/sucursales-locker/'+provincia+'/'+localidad +'/E',
			   data:'_token = <?php echo csrf_token() ?>',
			   success: function( msg ) {	
				
				  var sucus = msg;				  
				  sucursalesLockersProvincia = [];
		  
				  for(var i = 0; i< sucus.length; i++ ){
						{{-- esto es para cuando se llama envío desde la búsqueda de index.html  --}}
						strselected = '';
						if (window.criterio_sucursal){
							{{-- tomo la prima parabola x q sino no matchea --}}
							str = sucus[i].descripcion.toUpperCase().substring(0, sucus[i].descripcion.indexOf(' ') ); 
							if (window.criterio_sucursal.indexOf( str ) >= 0 ){
								strselected = ' selected="selected" ';
							} else {
								strselected = '';
							}
						}
											
						sucursalesLockersProvincia[i] = cargaDatos(sucursalesLockersProvincia, sucus, i);
			
						cargaLatLngCenter(sucursalesLockersProvincia, valordefault, i);
						
						$("#envio-" + orig_dest + "-lockers").append("<option value= "+sucus[i].codigoSucursal + strselected + ">"+sucus[i].descripcion+"</option>");	
				  }
				  
				  $(".showMap").show();

				  setTimeout(function(){ initMap(); }, 1000);
						
				  if (valordefault != undefined) $("#envio-" + orig_dest + "-lockers").val(valordefault);
				  window.criterio_sucursal = '';
			   }
		   });
		}
		
		var tolerancia = new Object();
		var toleranciaPesoMaximo = new Object();
		var toleranciaPorcentaje = new Object();
		<?php 
			foreach ($tolerancia as $clave => $valor) {
				echo ' tolerancia["' . $clave . '"] = "' . $valor . '"; ';
			}
			foreach ($toleranciaPesoMaximo as $clave => $valor) {
				echo ' toleranciaPesoMaximo["' . $clave . '"] = "' . $valor . '"; ';
			}
			foreach ($toleranciaPorcentaje as $clave => $valor) {
				echo ' toleranciaPorcentaje["' . $clave . '"] = "' . $valor . '"; ';
			}
		?>
		
		var maximo_largo  = "{{ $maximo_largo }}";
		var maximo_ancho  = "{{ $maximo_ancho }}";
		var maximo_altura = "{{ $maximo_altura }}";
		var maximo_laa    = "{{ $maximo_laa }}";	
		
		var resultado;
		jQuery(document).ready(function(){
			$(".chkradios").change(function(){
					
				//Seleccion radio todos
				var idRadio = $(this).attr("id");	
				var resRadio = idRadio.split("_");
					
				if($(this).prop('checked') == true){				
					$("."+resRadio[0]).prop('checked', true);
				}else{				
					$("."+resRadio[0]).prop('checked', false);
				}
			});
			//$('#envio-destino-altura').mask('99999');
			$('#envio-destino-piso').mask('AAA');
			$('#envio-destino-departamento').mask('AAA');
			$('#envio-destino-cp').mask('0000');
			$('#envio-destino-cod_area').mask('#0000');
			$('#envio-destino-cod_area_celular').mask('#0000'); // kb-74 4x3 - a 4 nuevamente kb-108
			$('#envio-destino-telefono').mask('0000000000');
			$('#envio-destino-celular').mask('00000000'); // kb-74 10x8
			$('#envio-peso').mask('00000');
			$('#envio-largo').mask('999');
			$('#envio-ancho').mask('999');
			$('#envio-espesor').mask('999');                                    
			$("#envio-destino-cp").val("");
			//DEPRECADO $('#envio-valor').mask('#.##0,00',{reverse:true});
			//DEPRECADO $('#envio-peso').mask('00,000',{reverse:true});
			$('#envio-peso').mask('AAPDDD', {'translation': {
				 A: {pattern: /[0-9]/, optional: true}
				,P: {pattern: /[,]/}
				,D: {pattern: /[0-9]/}
			  }
			});
			$('#envio-valor').mask('AAAAAAPDD', {'translation': {
				 A: {pattern: /[0-9]/, optional: true}
				,P: {pattern: /[,]/}
				,D: {pattern: /[0-9]/}
			  }
			});
			jQuery("#id_envio").val("");
			$.ajaxSetup({
				headers: {'X-CSRF-TOKEN': '<?php echo csrf_token() ?>'}
			});
			if ($("#cant_envios").val() == "0") {
				$(".botonesSeleccion").hide();
			}	else {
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
			$("input[type='radio'][value='domicilio']").click();
			$(".showMap").hide();
			jQuery("#envio-origen-provincia" ).change(function () {
				cambioLocalidades();
				window.criterio_sucursal = '';
				cambioSucursales();
			});
			jQuery("#envio-destino-provincia" ).change(function () {

				//console.log('change province');
				
				//SETEAMOS LOCALIDADES
				var provincia = jQuery('#envio-destino-provincia').val();
				var url= "{{ url('/') }}";
				$("#envio-destino-localidad").html('<option value="" selected="selected">Seleccionar ...</option>');
				
				jQuery.ajax({
					type: "get",
					url: url+'/localidades/'+provincia,
					data:'_token = <?php echo csrf_token() ?>',
					success: function( msg ) {
						
					   for(var i = 0; i< msg.length; i++ ){
							 $("#envio-destino-localidad").append("<option value= "+msg[i].codigo+">"+msg[i].nombre+"</option>");							
					   } 				  
					}
				});
				
				//SETEAMOS SUCURSALES
				var provincia = jQuery('#envio-destino-provincia').val();
				var localidad = "0";
				var url= "{{ url('/') }}";			
				$("#envio-destino-sucursal").html('<option value="" selected="selected">Seleccionar ...</option>');
				
				sucursalesLockersProvincia = [];				
				var tipoDestino = $("input[type='radio'][name='tipoDestino']:checked").val();

				if(tipoDestino == "sucursal" ){
				
						jQuery.ajax({
						   type: "get",
						   url: url+'/sucursales/'+provincia+'/'+localidad+'/E',
						   data:'_token = <?php echo csrf_token() ?>',
						   success: function( msg ) {
							  var sucus = msg.sucursales;
					  
							  if(sucus.length > 0){
									latCenter=Number(sucus[0]['latitud']);
									lngCenter=Number(sucus[0]['longitud']);
							  }
							  
							  for(var i = 0; i< sucus.length; i++ ){
									$("#envio-destino-sucursal").append("<option value= " + sucus[i].codigoSucursal + ">"+sucus[i].descripcion+"</option>");	
									 
									sucursalesLockersProvincia[i] = cargaDatos(sucursalesLockersProvincia, sucus, i, tipo = "sucursal");
							  }

							  initMap();
						   }
					   });
			   
				}else if(tipoDestino == "locker"){
						lockers();
				}
				$("#envio-destino-cp").val("");
			});		
			jQuery("#envio-destino-sucursal" ).change(function () {
				if( sucursalesLockersProvincia.length > 0 ){				
					for (var i=0; i < sucursalesLockersProvincia.length; i++){
						cargaLatLngCenter(sucursalesLockersProvincia, $(this).val(), i);						
					}
				}
				initMap();				
			});
			jQuery("#envio-destino-lockers" ).change(function () {	
			
				if( sucursalesLockersProvincia.length > 0 ){				
					for (var i=0; i < sucursalesLockersProvincia.length; i++){
					
						cargaLatLngCenter(sucursalesLockersProvincia, $(this).val(), i);
						
					}
				}				
	
				initMap();				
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

			//SI el pickup es si, obtengo el codigo postal de domicilio pickup que se encuentre en miperfil - domicilios - domiciliopickup
			if($('#check_pickup').val()=='si'){		
				jQuery.ajax({
					type: "GET",
					url: la_url + '/traer-pickup',
					//data: poststr,
					dataType: 'json',
					success: function(result){
						unloading();
						var mensaje = "";
						if (result == undefined || result.datos == undefined){
							mensaje = "Ocurrio un problema, intentelo nuevamente.";
						}else{
							$("#cpOrigenSucu").val(result.datos.CP);
							$("#origenPickup").val(result.datos.PROVINCIA);
						}
					},
					error: function(XMLHttpRequest, textStatus, errorThrown){
						unloading();
						alert2("Hubo un error, intentelo nuevamente.");
					},
					dataFilter: function ( data, type ) { return data; }
				});				
			}
			//si el check_pick up cambia, si la opcion es si hago lo mismo que arriba, sino obtengo el SUC_CODIGO de la sucursal se encuentra en sucursal cabecera. 
			$('#check_pickup').change(function(){
				if($('#check_pickup').val()=='si'){		
					jQuery.ajax({
						type: "GET",
						url: la_url + '/traer-pickup',
						//data: poststr,
						dataType: 'json',
						success: function(result){
							unloading();
							var mensaje = "";
							if (result == undefined || result.datos == undefined){
								mensaje = "Ocurrio un problema, intentelo nuevamente.";
							}else{
								$("#cpOrigenSucu").val(result.datos.CP);
								$("#origenPickup").val(result.datos.PROVINCIA);

							}
						},
						error: function(XMLHttpRequest, textStatus, errorThrown){
							unloading();
							alert2("Hubo un error, intentelo nuevamente.");
						},
						dataFilter: function ( data, type ) { return data; }
					});				
				}else{
					$("#cpOrigenSucu").val(jQuery('#envio-origen-sucursal').val());
					$("#origenPickup").val(jQuery('').val());

				}
			});


			jQuery("#envio-origen-sucursal" ).change(function () {  
				var data1 = cambioSucursales( $(this).val());				
			});			
			jQuery("#locker").click(function () {  
				$('.datosLocker').html('');					
			});
			jQuery("#envio-destino-provincia").change(function () {  
				$('.datosLocker').html('');		
				$("#cpDestiSucu").val('');			
			});

			jQuery("#envio-destino-lockers").change(function () {  
				$('.datosLocker').html('');
				var data1 = LockerCambio( $(this).val(),"destino");
					
			});
			jQuery("#envio-destino-sucursal").change(function(){
				var data1 = cambioSucursales( $(this).val(),"destino");

			});

			$('#envio-origen-provincia').focus();
			//Click Envio carga valores en vista
		
			jQuery(".botonmodificar" ).click(function () {  
				var id = $(this).attr('id_envio'); //jQuery(this).children( 'a').text().trim();  
				var duplicar =  $(this).attr('duplicar');
				var url= "{{ url('/') }}";
				var html = '';
								
				confirm2('Podés modificar o duplicar el envío a partir de los datos del que seleccionaste' ,'habilitarmodificar('+ id +');', 'habilitarduplicar('+id+');',{'lblTitle' :'Seleccionaste un envío' , 'lblAceptar' : '<i class="fa fa-fa-btn fa-edit fa-fw"></i>Modificar' , 'lblCancelar':'<i class="fa fa-fa-btn fa-copy fa-fw"></i>Duplicar' })   
				
			});
			$(".botonesSeleccion").hide(); //Oculto los checkbox y seleccion multiple
			//$(".chkEnvios").hide(); //Oculto los checkbox y seleccion multiple
			//$(".clsthSelTodos").hide(); //Oculto los checkbox y seleccion multiple
			var provincia_origen = "{{ $provincia_origen }}";
			var localidad_origen = "";
			var sucursal_origen = "{{ $sucursal_origen }}";
			var provincia_adicional = "{{ $provincia_adicional }}";
			var sucursal_adicional = "{{ $sucursal_adicional }}";
			jQuery('#envio-provincia-adicional').val(provincia_adicional);
			if (provincia_adicional != "" && sucursal_adicional != ""){
				if(provincia_origen != "" && sucursal_origen != ""){
					//console.log(provincia_origen);
					jQuery('#envio-origen-provincia').val(provincia_origen);
					//cambioLocalidades(localidad_origen);
					cambioSucursales(sucursal_origen);
				}else{
					var pro_suc_adic = "{{ $pro_suc_adic }}";
					//console.log(pro_suc_adic);
					jQuery('#envio-origen-provincia').val(pro_suc_adic);
					//cambioLocalidades(localidad_origen);
					cambioSucursales(sucursal_adicional);
				}
				
				
				datoscombosok = true;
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

			
			if ($("#chkSeleccionarTodos").length > 0){
				document.getElementById("chkSeleccionarTodos").checked = false;
				selTodos(document.getElementById("chkSeleccionarTodos"));
			}
			
			
			novedadesPickup();
			
		});
		function checkNro(id){
			var valor = $("#"+id).val();
			if (valor == ",") valor = "0";
			valor = Number(valor.replace(",",".")) + "";
			$("#"+id).val(valor.replace(".",","));
		}
		function setDatosForm(elid){
			$(".showMap").hide();
			jQuery("#envio-destino-lockers" ).hide();
			jQuery("#envio-destino-lockers-label" ).hide();
			jQuery("#sucursal_destino_label" ).hide();
			jQuery("#envio-destino-lockers-label" ).hide();
	
			//$("#envio-destino-lockers" ).hide();
			
			$(".datosSucursal").html('');
			$("#envio-origen-sucursal").html('<option value="" >Seleccionar ...</option>');
			$("#envio-destino-sucursal").html('<option value="" >Seleccionar ...</option>');
			$("#envio-destino-lockers").html('<option value="" >Seleccionar ...</option>');
			document.getElementById("sucursal").checked = false;
			document.getElementById("locker").checked = false;
			loading();
			$('#divalerta').hide();
			jQuery.ajax({
				   type: "get",
				   url: laurl + '/envio/'+elid,
				   data:'_token = ' + eltoken,
				   success: function( msg ) {
						datoscombosok=true;
						var provincia_orig = jQuery.trim(msg.origen_provincia_cotiza);
						var localidad_orig = jQuery.trim(msg.origen_localidad);
						var sucursal_orig = jQuery.trim(msg.origen_sucursal_cotiza);
						var origen_cp_cotiza = $("#postalOrigen");
						var pickup = jQuery.trim(msg.logistica);
						var sucuChecksi = "{{ $sucursal_origen }}";
						var provChecksi = "{{ $provincia_origen }}";
						if(provincia_orig == null || provincia_orig == ""){
							provincia_orig = jQuery.trim(msg.origen_provincia);
						}

						if(sucursal_orig == null || sucursal_orig == ""){
							sucursal_orig = jQuery.trim(msg.origen_sucursal);
						}

						if (pickup=="drop_off") {
							$("#check_pickup").val("no");
							$("#envio-origen-provincia").prop('disabled', false);
							$("#envio-origen-sucursal").prop('disabled', false);
							jQuery('#envio-origen-provincia').val(provincia_orig);
							jQuery('#envio-origen-sucursal').val(sucursal_orig);
							jQuery('#cpOrigenSucu').val(sucursal_orig);
						}else{
							$("#check_pickup").val("si");
							$("#envio-origen-provincia").prop('disabled', true);
							$("#envio-origen-sucursal").prop('disabled', true);
							$("#envio-origen-provincia").val(provChecksi);
							$("#envio-origen-sucursal").val(sucuChecksi); 
						}
						
						//jQuery('#envio-origen-provincia').removeAttr('selected');	
						// jQuery('#envio-origen-sucursal').val(sucursal_orig);
						jQuery("#postalOrigen").val(origen_cp_cotiza);
						cambioLocalidades(localidad_orig,"origen");
						cambioSucursales(sucursal_orig,"origen");			
						var provincia_dest = ""; if (msg.destino_provincia != undefined && msg.destino_provincia != null) provincia_dest = jQuery.trim(msg.destino_provincia);						
						var localidad_dest = ""; if (msg.destino_localidad != undefined && msg.destino_localidad != null) localidad_dest = jQuery.trim(msg.destino_localidad);				
						var sucursal_dest  = ""; if (msg.destino_sucursal != undefined && msg.destino_sucursal != null)   sucursal_dest  = jQuery.trim(msg.destino_sucursal);
						jQuery('#envio-destino-provincia').removeAttr('selected');
						jQuery('#envio-destino-provincia').val(provincia_dest);
						
						
						if ( (sucursal_dest != undefined) && (sucursal_dest != null) && (sucursal_dest != '') ){
							
							
							if(msg.tipo_entrega == 'sucursal'){
								document.getElementById("sucursal").checked = true; //Destino en sucursal Checked
								cambioSucursales(sucursal_dest,"destino");
								jQuery("#sucursal_destino_label" ).show();
								jQuery("#envio-destino-sucursal" ).show();
								jQuery("#envio-destino-sucursal-label" ).show();
								jQuery("#envio-destino-lockers-label" ).hide();
								jQuery(".lockers" ).hide();
														
							}else if(msg.tipo_entrega == 'locker'){
								document.getElementById("locker").checked = true; //Destino en Locker Checked
								cambioLockers(sucursal_dest,"destino");
								jQuery("#envio-destino-lockers" ).show();
								jQuery(".form-group.lockers" ).show();
								//jQuery("#envio-destino-lockers-label" ).show();
								jQuery(".lockers" ).show();
							}
								
							$("#envio-destino-localidad").val("");
							jQuery(".domicilio-destino" ).fadeOut(800);
			
						}else{
							
							jQuery(".domicilio-destino" ).fadeIn(800);
							//jQuery('#domicilio').prop('checked',false);
							$("#envio-destino-localidad").val(localidad_dest);
							//cambioSucursales("","destino");
							jQuery('#domicilio').prop('checked',true);
							//document.getElementById("envio-destino-direccion-check").checked = false;
							jQuery("#envio-destino-sucursal" ).hide();
							jQuery("#envio-destino-lockers-label" ).hide();
							jQuery(".lockers" ).hide();
							$(".showMap").hide();
							
							jQuery("#envio-destino-cp").val(msg.destino_cp);
							

						}
						setTipoProductoTipoEntrega(msg.tipo_entrega,true);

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
						
						jQuery("#envio-origen-nombre").val(msg.origen_nombre);
						jQuery("#envio-destino-nombre").val(msg.destino_nombre);
						jQuery("#envio-destino-altura").val(msg.destino_altura);
						jQuery("#envio-destino-calle").val(msg.destino_calle);
						jQuery("#envio-destino-piso").val(msg.destino_piso);
						jQuery("#envio-destino-departamento").val(msg.destino_departamento);
						jQuery("#envio-destino-observaciones").val(msg.destino_observaciones);
						
						if(msg.destino_cp == "" || msg.destino_cp == " "){
							jQuery("#envio-destino-cp").val('');
						}	
						jQuery("#envio-destino-cod_area").val(msg.destino_cod_area);
						jQuery("#envio-destino-cod_area_celular").val(msg.destino_cod_area_celular);
						jQuery("#envio-destino-telefono").val($("#envio-destino-telefono").masked(msg.destino_telefono));
						jQuery("#envio-destino-celular").val($("#envio-destino-celular").masked(msg.destino_celular));

						jQuery("#envio-destino-mail").val(msg.destino_mail);
						jQuery("#tipo_producto").val(msg.tipo_producto);
						if (Number(peso)){
							var pesoGramosAKilos = parseInt(peso) / 1000;
							pesoGramosAKilos = pesoGramosAKilos + "";
							pesoGramosAKilos = pesoGramosAKilos.replace(".",",");
							//jQuery("#envio-peso").val(pesoGramosAKilos);
							//jQuery("#envio-peso").val($('#envio-peso').masked(pesoGramosAKilos) );			
							jQuery("#envio-peso").val(pesoGramosAKilos);
						}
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
			$('#btnmodificar').css('display','inline');
			$('#btnagregar').css('display','none');
			//$('#lbl_modificar').html('Guardar envío id: ' + id);
			scroll_arriba('#lienvio');
			$('#mensaje_alerta').html('Se cargaron los datos del envío seleccionado para que lo puedas modidicar');
			$('#divalerta').show();
			jQuery("#id_envio").val( id );
			$(".showMap").hide();
			setDatosForm(id);
		}

		function habilitarduplicar(id){
			loading("Duplicando...");
			setTimeout(function(){
				window.location.href="{{ url('/') }}/duplicarenvio?id=" + id;
			},1000);
		}
						
		function limpiaComboSucuLocalidad(){
			$("#envio-destino-localidad").val("");
			$("#envio-destino-sucursal").val("");
			$("#envio-destino-provincia").val("");			
		}
		function validaAltura(id){
			$('#' + id).val($('#' + id).val().toUpperCase());

			var complete_value = $('#' + id).val().toUpperCase();
			var first_letter = complete_value.charAt(0);
			var last_letter = complete_value.substr(-1);
			var last_letter_position = complete_value.length;
			var value_without_last_character = complete_value.substring(0, complete_value.length - 1);

			// console.log(complete_value);
			// console.log(first_letter);
			// console.log(last_letter);
			// console.log(last_letter_position);
			// console.log(isNaN(last_letter));
			// console.log(complete_value == 'SN');

			if(last_letter_position == 1 && isNaN(last_letter) && last_letter != 'S'){
				complete_value = value_without_last_character;
				$('#' + id).val(complete_value);
			}

			if(last_letter_position == 2 && first_letter == 'S' && last_letter != 'N'){
				complete_value = value_without_last_character;
				$('#' + id).val(complete_value);
			}

			if(last_letter_position > 2 && ( isNaN(last_letter) || value_without_last_character == 'SN')){
				complete_value = value_without_last_character;
				$('#' + id).val(complete_value);
			}
		}
		function completaSNAltura(id){
			if($('#' + id).val() == ""){
				$('#' + id).val('SN');
			}
		}
</script>

@if ($emarsys_info && $emarsys_info == 'SI')
	<script type="text/javascript">
	var ScarabQueue = ScarabQueue || [];
	(function(id) {
	  if (document.getElementById(id)) return;
	  var js = document.createElement('script'); js.id = id;
	  js.src = '//cdn.scarabresearch.com/js/101553EADBC16227/scarab-v2.js';
	  var fs = document.getElementsByTagName('script')[0];
	  fs.parentNode.insertBefore(js, fs);
	})('scarab-js-api');
	//console.log(ScarabQueue)
	</script>
@endif

<script src="{{ asset('js/envios.js') }}"></script>
<style>
#msgErrorModlal{color:red;font-weight:bold;}
</style>	
<script>
var datoscombosok = false;
function modificarOrigen(){
	datoscombosok = false;
	initSeleccionComboSucursal('modificar');
}
function initSeleccionComboSucursal(accion){
	var html = "";
	
	if (accion == undefined){
		$("#envio-origen-sucursal").val("");
		html +='<h2>Sucursal Cabecera para envíos de otras plataformas</h2>'
		html += '<div class="modal-footer" style="border-bottom: 1px solid #e5e5e5;margin-bottom: 20px;text-align: left !important;">Indicanos la sucursal de cabecera en la que vas a ir a depositar habitualmente tus envíos provenientes de plataformas de ecommerce (quedará pre establecido para los próximos envíos) o bien podes hacerlo en cada una de las cargas individuales de paquetes que realices. El cambio de sucursal puede llegar a generar modificaciones en el precio cotizado.</div>';
		html += '<div class="form-group">';
		html += '	<label for="origen" class="col-sm-3 control-label v-alineacion">Provincia<span class="spReq" >*</span></label>';
		html += '		<div class="col-sm-6 v-alineacion" id="contenedor-combo-provincia-modal" >';
		html += ' 			<select title="Elegí la provincia y luego la localidad de la misma desde donde enviás" onchange="cambiarProvinciaModal();" name="origen_provincia_modal" id="envio-origenmodal-provincia" class="form-control " required>';
		html += '			<option value="" selected >Seleccionar...</option>';
							@foreach ($provincias as $provincia)	
							html += "<option value='{{ $provincia['codigo'] }}'  >{{ $provincia['nombre'] }}</option>";
							@endforeach
		html += ' 			</select>';
		html += '		</div>';
		html += '	</div>';
		html += '</div>';
		html += '<div class="form-group">';
		html += '	<label for="origen" class="col-sm-3 control-label v-alineacion">Sucursal<span id="label-modal-locker-pudo" style="display:none;">/Locker</span><span class="spReq" >*</span></label>';
		html += '		<div class="col-sm-6 v-alineacion" id="contenedor-combo-sucursal-modal" >';
		html += '			<select id="envio-origenmodal-sucursal" class="form-control" required  onchange="cambioSucursalModal();" ><option value="" >Seleccionar...</option></select>';
		html +=	'			<span class="datosSucursal1"></span>';
		html += '		</div>';
		html += '	</div>';
		html += '</div>';
		
		html += '<div class="modal-footer" id="msgErrorModlal" ></div>';
		
		html += '<div class="modal-footer" id="dvBotonCierre" ><button type="button" class="btn btn-default" onclick="setComboSucursal();" >Aceptar</button><button type="button" class="btn btn-default" onclick="cargandodash();" >Salir</button></div>';
		alert2(html,"",{"idcuerpo":"modalZonasBody","idmodal":"modalZonas","idbotones":"modalZonasFooter","idtitle":"modalZonasMensaje","lblTitle":"Vas a llevar tu/s paquetes a:",'botonX':{'display':'none'} });
		$('#btnX2').css('display','none');
		$("#modalZonasFooter").hide();
		$("#msgErrorModlal").html("&nbsp;");
		$("#envio-origenmodal-provincia").val($("#envio-provincia-adicional").val());
		//DEPRECATED cambioLocalidades($("#envio-origen-localidad").val(),"origenmodal");
		cambioSucursales("","origenmodal");	
	} else if(accion == 'modificar') {
		html += '<div class="form-group">';
		html += '	<label for="origen" class="col-sm-3 control-label v-alineacion">Provincia<span class="spReq" >*</span></label>';
		html += '		<div class="col-sm-6 v-alineacion" id="contenedor-combo-provincia-modal" >';
		html += ' 			<select title="Elegí la provincia y luego la localidad de la misma desde donde enviás" onchange="cambiarProvinciaModal();" name="origen_provincia_modal" id="envio-origenmodal-provincia" class="form-control " required>';
		html += '			<option value="" selected >Seleccionar...</option>';
							@foreach ($provincias as $provincia)	
							html += "<option value='{{ $provincia['codigo'] }}'  >{{ $provincia['nombre'] }}</option>";
							@endforeach
		html += ' 			</select>';
		html += '		</div>';
		html += '	</div>';
		html += '</div>';
		html += '<div class="form-group">';
		html += '	<label for="origen" class="col-sm-3 control-label v-alineacion">Sucursal<span class="spReq" >*</span></label>';
		html += '		<div class="col-sm-6 v-alineacion" id="contenedor-combo-sucursal-modal" >';
		html += '			<select id="envio-origenmodal-sucursal" class="form-control" required  onchange="cambioSucursalModal();"><option value="" >Seleccionar...</option></select>';
		html +=	'			<span class="datosSucursal1"></span>';
		html += '		</div>';
		html += '	</div>';
		html += '</div>';	
		html += '<div class="modal-footer" id="msgErrorModlal" ></div>';
		html += '<div class="modal-footer" id="dvBotonCierre" ><button type="button" class="btn btn-default" onclick="setComboSucursal();" >Aceptar</button><button type="button" class="btn btn-default" onclick="$(\'#modalZonas\').modal(\'hide\');" >Cancelar</button></div>';
		alert2(html,"",{"idcuerpo":"modalZonasBody","idmodal":"modalZonas","idbotones":"modalZonasFooter","idtitle":"modalZonasMensaje","lblTitle":"Vas a llevar tu/s paquetes a:",'botonX':{'display':'none'} });
	
	}
}
function cargandodash(){
	$('#modalZonas').modal('toggle');
	//loading3('<span style="font-size:18px;text-align:left !important;" >Cargando tu panel...</span>',"<img src='/img/cajasloading4.gif' style='width:65%;' />",undefined,'blink_text');
	loading("Cargando tu panel...");
	irConAjax("{{ url('/') }}/dashboard",undefined,'GET');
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
			var sucursal = $("#envio-origenmodal-sucursal").val();
			$("#envio_datoAdicional_sucursal").val(sucursal);
		
			document.getElementById("formAdicionalAgregar").submit();		
	}
}
function cambioSucursalModal(){
	var data1 = cambioSucursales( $("#envio-origenmodal-sucursal").val(),"origenmodal");
}
function cambiarProvinciaModal() {
	
	var provincia = jQuery('#envio-origenmodal-provincia').val();
	var localidad = "0";
	var url= "{{ url('/') }}";
	$("#envio-origenmodal-sucursal").html('<option value="" selected="selected">Seleccionar ...</option>');

	if (provincia == "")
		return;
	
	jQuery.ajax({
	   type: "get",
	   url: url+'/sucursales/'+provincia+'/'+localidad +'/I',
	   data:'_token = <?php echo csrf_token() ?>',
	   success: function( msg ) {				   
		  var sucus = msg.sucursales;
			
			// kb-156 - add 
			var sucusAux = new Array();
			jQuery.ajax({
				type: "get",
				url: url+'/sucursales-pudo/'+provincia,
				data:'_token = <?php echo csrf_token() ?>',
				success: function( res ) {
					sucusAux = res;
					$("#label-modal-locker-pudo").hide();
					//$("#label-screen-locker-pudo").hide();					
					if (sucusAux.length > 0 ) {
						$("#label-modal-locker-pudo").show();
						//$("#label-screen-locker-pudo").show();
					}					
					sucus = sucusAux.concat(sucus);
					sucus = sucus.sort(function (o1,o2) {if (o1.descripcion > o2.descripcion) {return 1;} else if (o1.descripcion < o2.descripcion) {return -1;} return 0;});					
					for(var i = 0; i< sucus.length; i++ ){
						strselected = '';
						$("#envio-origenmodal-sucursal").append("<option value= "+sucus[i].codigoSucursal + strselected + ">"+sucus[i].descripcion+"</option>");
					}
				}
			});
			// kb-156 - end add 

		  // kb-156 - before for here.
	   }
   });

	
}
function lockers() {
	var provincia = jQuery("#envio-destino-provincia").val();
	var localidad = "0";
	var url = "{{ url('/') }}";
	var sucursalOrigen = [];
	
	$("#envio-origenmodal-sucursal").html('<option value="" selected="selected">Seleccionar ...</option>');
	$("#envio-destino-lockers").html('<option value="" selected="selected">Seleccionar ...</option>');

	if (provincia == "")
	return;

	jQuery.ajax({
	   type: "get",
	//    url: url+'/sucursales-locker/'+provincia+'/'+localidad +'/E',
	//    url: url+'/sucursales-pudo/'+provincia,
	url: url+'/sucursales-pudos/'+provincia+'/E',
	   data:'_token = <?php echo csrf_token() ?>',
	   success: function( msg ) {  
		  var sucus = msg;
		  sucursalesLockersProvincia = [];

		  //console.log(provincia, localidad, "sucus: ", sucus);
		  
		  if(sucus.length > 0){
				latCenter=Number(sucus[0]['latitud']);
				lngCenter=Number(sucus[0]['longitud']);
		  }
		  
		  for(var i= 0 ; i < sucus.length ; i++){
			  
			 sucursalesLockersProvincia[i] = cargaDatos(sucursalesLockersProvincia,sucus, i);
			 											 
			$("#envio-destino-lockers").append("<option value = " + sucus[i].codigoSucursal + ">"+sucus[i].descripcion+"</option>");
		  }
			
			
		  $("#envio-destino-lockers").show();
		 
		  initMap();
		  
	   }
    });
}
/* kb-156 - add fn */
function addLockersPudo(sucus, valordefault, orig_dest,provincia, localidad) {
	var url= "{{ url('/') }}";
	var sucusAux = new Array();
	jQuery.ajax({
		type: "get",
		url: url+'/sucursales-pudo/'+provincia,
		data:'_token = <?php echo csrf_token() ?>',
		success: function( res ) {
			sucusAux = res;
			sucusAux.concat(sucus);
			return sucusAux;
			//console.log(sucusAux);
		}
	});
	//return sucus;
}
/* end - kb-156 - add fn */
</script>

{{--  div de ayuda que se activa con mouseover o focus  --}}

<div class="envio">
    <div class="row">
		<div >
			<h1 class="page-header">Nuevo envío</h1>
		</div>
		<!-- /.col-lg-12 -->
    </div>
	<div class="panel panel-default">
		<div class="panel-heading">		
			Datos del <span id="etiqueta-datosdel" style="font-weight:bold;">Envío</span>                       
		</div>            
		<div class="panel-body">
			<!-- Display Validation Errors -->
						@include('common.errors')

						@if (session('status'))
						<div class="alert alert-success">
							{{ session('status') }}
						</div>
						@endif
						@if (session('warning'))
							<div class="alert alert-warning">
								{{ session('warning') }}
							</div>
						@endif
			<!-- New envio Form -->	
			<!-- Nav tabs -->
			<div class="col-xs-12">
				<!-- Nav tabs -->
				<div id="exTab1" >
						<ul class=" tabenvios" id="ulenvios" style="margin:0 auto;">
							<li class="active nav-item col-xs-4 lienvios" style="background:none !important;	border:none !important;" id="lienvio">
								<a class="botontabsel botonLi1" data-toggle="tab" href="#panel1" role="tab" id="envio">Origen</a>
							</li>
							<li class="nav-item col-xs-4 lienvios" style="background:none !important;	border:none !important;" id="lidestino">
								<a class="botontab botontab-estadoinicial botonLi2"  data-toggle="tab" href="#panel2" id="destino" role="tab" >Destino</a>
							</li>
							<li class="nav-item col-xs-4 lienvios" style="background:none !important;	border:none !important;" id="liproducto">
								<a class="botontab botontab-estadoinicial botonLi3"  data-toggle="tab" href="#panel3" id="producto" role="tab" >Paquete</a>
							</li>
						</ul>	
				</div>
				
				<!-- Tab panels -->
				<div class="tab-content clearfix">
					<div style="color: #1c8895;"><i class="fa fa-question-circle-o fa-fw" style="font-size:1.2em"></i>
						<a href="#" onclick="activar_ayuda(); return false;" style="color: #1c8895;text-decoration:none" id="linkayuda">activar ayuda</a>

					</div>
					<form action="{{ url('envioAdicional') }}" method="post" id="formAdicionalAgregar" class="form-horizontal" >
						<input type="hidden" id="envio_datoAdicional_sucursal" name="envio_datoAdicional_sucursal">
					</form>

          <form action="{{ url('envio') }}" method="POST" id="formEnvioAgregar" class="form-horizontal" onsubmit="return checkReq();" >
            {{ csrf_field() }}
						<input type="hidden" class="id_envio" id="id_envio" value="" >	
						<input type="hidden" id="flagF5" name="flagF5" value="{{ $flagF5 }}">
						<input type="hidden" id="envio-provincia-adicional" name="envio-provincia-adicional">      
            <div class="row">
							<!--Panel 1-->
							<div class="tab-content datos">
										<div class="alert alert-info alert-dismissable fade in" style="display:none;" id="divalerta">
											<a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
											<p id="mensaje_alerta"></p>
										</div>
										<p class="mensaje-pickup"></p>
										<div id="panel1" class="tab-pane fade in active" role="tabpanel">
											<div class="col-xs-10">
												<br/>
												<br/>
												<div class="form-group">
													<label for="cp" class="col-sm-5 control-label v-alineacion" id="envio-origen-nombre-label"  >Razón Social / Nombre y Apellido</label>
													<div class="col-sm-6 v-alineacion">
														<input title="El nombre de la empresa que realiza el envío o si lo realizás vos, tu nombre y apellido" maxlength="35"  type="text" name="origen_nombre"  id="envio-origen-nombre"  class="form-control "   value="{{$origen_nombre}}" >
													</div>
												</div>
												<div class="form-group" style="display:none">
													<label for="cp" class="col-sm-5 control-label v-alineacion" id="envio-origen-fantasia-label" maxlength="40">Nombre Fantasía</label>
													<div class="col-sm-6 v-alineacion" >
														<input title="Nombre ficticio con el que opera tu empresa" type="text" name="origen_fantasia" id="envio-origen-fantasia" class="form-control "    >
													</div>
												</div>
												<div class="form-group">
													<label for="envio" class="col-sm-5 control-label v-alineacion" id="envio-origen-mail-label">Correo electrónico</label>
													<div class="col-sm-6 v-alineacion">
														<input readonly title="Correo electrónico (e-mail) de contacto de la empresa o persona que envía" type="text" name="origen_mail"  id="envio-origen-mail-celular" maxlength="100" class="form-control" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,3}$"  placeholder="nombre@correoe.com" value="{{$datos_facturacion->EMAIL}}" type="email" data-fv-emailaddress-message="La dirección de correo no es correcta" required >
													</div>
												</div>
												@if( isset($_tienePickUp) && $_tienePickUp == true )
												<div class="form-group">
													<label for="check_pickup" class="col-sm-5 control-label v-alineacion">Utiliza PickUps </label>
													<div class="col-sm-6 v-alineacion"> 
														 <select title="Elegí si utilizarás PickUp" name="check_pickup" id="check_pickup" class="form-control" required>
														 		<option value="si" selected>Sí</option>
																<option value="no">No</option>
														</select>
													</div>											
												</div>
												@endif
												<div class="form-group">
													 <label for="origen" class="col-sm-5 control-label v-alineacion">Vas a llevar tu/s paquetes a:</label>  
												</div>

												<div class="form-group">
													<label for="envio" class="col-sm-5 control-label v-alineacion">Provincia<span class="spReq" >*</span></label>
													<div class="col-sm-6 v-alineacion" id="divSelProvincia"> 
														 <select title="Elegí la provincia y luego la localidad de la misma desde donde enviás" name="origen_provincia" id="envio-origen-provincia"  class="form-control " required>
														 	
														 	@if( isset($_tienePickUp) && $_tienePickUp == true )
																@foreach($provincias as $provincia)
																	@if( $provincia['codigo'] == $usuario->extradata->prov_adic )
																		<option value="{{ $provincia['codigo'] }}" selected="selected">{{ $provincia['nombre'] }}</option>
																	@endif
																@endforeach
															@endif

															@foreach ($provincias as $provincia)
																<option value="{{ $provincia['codigo'] }}"  >{{ $provincia['nombre'] }}</option>
															@endforeach
														</select>
													</div>		
													<input type="hidden" id="input_origen_provincia" name="input_origen_provincia">	
													<input type="hidden" id="input_origen_sucursal" name="input_origen_sucursal">									
												</div>
												
												<div class="form-group">
													<label for="cp" class="col-sm-5 control-label v-alineacion">Sucursal<span id="label-screen-locker-pudo" style="display:none;">/Locker</span><span class="spReq" >*</span></label>
													 <div class="col-sm-6 v-alineacion">
														 <select title="Marcaste que llevás el paquete a la sucursal, ahora podés indicar a cuál." class="form-control" name="origen_sucursal" id="envio-origen-sucursal" class="form-control">     
															<option  value="" selected="selected">Seleccionar ...</option>	
															@foreach ($sucursales as $sucursal)																
																			<option value="{{ $sucursal['codigoSucursal'] }}"  >{{ $sucursal['descripcion'] }}</option>							
															@endforeach
														 </select>
														 
														 <span class="datosSucursal"></span>
														 <input type="hidden" name="cpOrigenSucu" id="cpOrigenSucu">
														 <input type="hidden" name="origenPickup" id="origenPickup">
														 <input type="hidden" name="remitente_localidad" id="remitente-localidad" class="form-control" maxlength="35"  />
														<input type="hidden" title="Provincia" class="form-control" name="remitente_provincia" id="remitente-provincia" class="form-control" >
														<input title="Código postal del domicilio consignado arriba. Solo los 4 números, por ejemplo: 1842 " type="hidden"  name="remitente_cp" id="remitente-cp" maxlength="4" class="form-control" /> 
													 </div>
												</div>

												
												
												<div class="form-group">													
													<label for="cp" class="col-sm-6 control-label v-alineacion"><span class="spReq" >*</span>Campos requeridos</label>
												</div>
												<div class="domicilio" style="display:none">
														<div class="form-group ">
															<label for="envio" class="col-sm-5 control-label  v-alineacion" id="envio-origen-calle-label" >Calle</label>
															<div class="col-sm-6 v-alineacion">
																<input title="Nombre de la calle desde donde realizás el envío" type="text" name="origen_calle" id="envio-origen-calle" class="form-control " value="{{$datos_facturacion->CALLE}}" maxlength="150">
															</div>
														</div>
														<div class="form-group ">
															<label for="envio" class="col-sm-5 control-label  v-alineacion" id="envio-origen-altura-label"  >Altura</label>
															<div class="col-sm-6 v-alineacion">
																<input title="Altura de la calle desde donde realizás el envío" type="text" name="origen_altura" id="envio-origen-altura" class="form-control " maxlength="6" oninput="validaAltura('envio-origen-altura')" onblur="completaSNAltura('envio-origen-altura')" value="{{$datos_facturacion->ALTURA}}">
															</div>
														</div>
														<div class="form-group ">
															<label for="envio" class="col-sm-5 control-label  v-alineacion" id="envio-origen-piso-label">Piso</label>
															<div class="col-sm-2 v-alineacion">
																<input title="Piso del domicilio desde donde realizás el envío" type="text" name="origen_piso" id="envio-origen-piso" class="form-control" maxlength="3" pattern="[a-z0-9]{1,3}$"  value="{{$datos_facturacion->PISO}}">
															</div>
															<label for="envio" class="col-sm-2 control-label  v-alineacion" id="envio-origen-departamento-label" >Depto</label>
															<div class="col-sm-2 v-alineacion">
																<input title="Departamento del domicilio desde donde realizás el envío" type="text" name="origen_departamento" id="envio-origen-departamento" class="form-control " maxlength="3" pattern="[a-z0-9]{1,3}$" value="{{$datos_facturacion->DEPARTAMENTO}}">
															</div>
														</div>
														<div class="form-group ">
															<label for="envio" class="col-sm-5 control-label hide v-alineacion" id="envio-origen-observaciones-label">Observaciones del domicilio</label>
															<div class="col-sm-6 v-alineacion">
																<textarea title="Si necesitás hacer alguna observación que ayude a encontrar el dommicilio arriba consignado, ingresalo aquí" name="origen_observaciones" id="envio-origen-observaciones" class="form-control hide"  maxlength="30"></textarea>
															</div>
														</div>
														<div class="form-group">
															<label for="origen_cp" class="col-sm-5 control-label  v-alineacion" id="envio-origen-cp-label" >Código postal</label>
															<div class="col-sm-6  v-alineacion">
																<input title="Código postal del domicilio consignado arriba" type="text" name="origen_cp" id="envio-origen-cp" class="form-control" maxlength="8"  pattern="[a-z0-9]{1,8}$"  value="{{$datos_facturacion->CP}}" >
															</div>
														</div>
														<div class="form-group">
															<label for="envio" class="col-sm-5 control-label v-alineacion" id="envio-origen-cod_area-label">Cód. Área - Teléfono</label>
															<div class="col-sm-2 v-alineacion">
																<input title="Código de área del número de teléfono. Ej. 011 CABA, 0351 Córdoba... " type="text" name="origen_cod_area" id="envio-origen-cod_area" class="form-control" maxlength="6" pattern="[0-9]{1,6}$" >
															</div>
															<div class="col-sm-4 v-alineacion">
																<input title="Sólo número de teléfono, sin guiones ni otro caracter." type="text" name="origen_telefono" id="envio-origen-telefono" class="form-control" maxlength="10" pattern="[0-9]{1,10}$" value="{{$datos_facturacion->TELEFONO}}" >
															</div>
														</div>									
													<div class="form-group" >
														<label for="envio" class="col-sm-5 control-label v-alineacion"  id="envio-origen-celular-label">Celular</label>
														<div class="col-sm-6 v-alineacion">
															<input title="Ingresá un número de teléfono celular para contacto. Anteponé el código de área del mismo." type="text" name="origen_celular" id="envio-origen-celular" class="form-control" maxlength="15" pattern="[0-9]{1,15}$">
														</div>
													</div> 
												</div>
												<!-- FIN ORIGEN  -->    
												<!-- Siguiente Button -->
												<div class="form-group">
													<div  class="col-sm-offset-1 col-sm-12">
														<button id="btn-siguiente-envios" style="" title="Continuá con el siguiente paso donde consignas los datos del destino del paquete" type="button"  onClick='clicksiguiente("#lidestino")' class="btn btn-primary boton-siguiente btn-siguiente-envios">
															 Siguiente <i class="fa fa-arrow-right"></i>
														</button>
														<button style="" class="btn btn-gris btn-hover-rojo btn-cancelar-envios" type=button onclick="window.location.href='{{ url("/envio") }}'; ">
															Cancelar envío
														</button >
													</div>
												</div>			
											</div>
										</div>
										<!--/.Panel 1-->

										
										<!--Panel 2-->
										<div id="panel2" class="tab-pane fade" role="tabpanel">																			
										<div class="color">
											<div class="col-xs-10">												
												<div class="form-group">	
															<div class="col-sm-12 encabezado">															
																<!-- p>Antes de completar los datos de "destino", te pedimos que selecciones que modalidad de entrega vas a querer:</p -->
																<p>COMPLETAR LOS DATOS DE "DESTINO", TE PEDIMOS QUE SELECCIONES QUE MODALIDAD DE ENTREGA VAS A QUERER:</p>
																	<br/>															
																	<div class="col-sm-3">
																	  <!-- label for="domicilio">Entrega en Domicilio</label -->
																	  <label for="domicilio">ENTREGA EN DOMICILIO</label>
																	  <input type="radio" id="domicilio" name="tipoDestino" value="domicilio" onClick="destino(this);" >
																	</div>
																	<div class="col-sm-3">
																	  <!-- label for="sucursal">Entrega en Sucursal</label -->
																	  <label for="sucursal">ENTREGA EN SUCURSAL</label>
																	  <input type="radio" id="sucursal" name="tipoDestino" value="sucursal" onClick="destino(this);">
																	</div>
																	
																		<div class="col-sm-3">
																		  <!-- label for="locker">Entrega en Lockers</label-->
																		  <label for="locker">ENTREGA EN LOCKERS</label>
																		  <input type="radio" id="locker" name="tipoDestino" value="locker" onClick="destino(this);" disabled/>
																			<br/>
																			<span class="no-disponible">Por favor, comuniquese para habilitar envio a lockers.</span>
																			
																			{{-- @if( $existeTipoEntregaLocker == false || true ) --}}
																			{{-- @if( false )
																					<input type="radio" id="locker" name="tipoDestino" value="locker" disabled />
																					<br/><span class="no-disponible">Por favor, comuniquese para habilitar envío a lockers.</span>
																				@else
																					<input type="radio" id="locker" name="tipoDestino" value="locker" onClick="destino(this);" >
																				@endif --}}

																		</div>


																	
															</div>
														
															<!-- DESTINO  -->
															<div class="destino">
																<div class="form-group">
																		<label for="cp" class="col-sm-5 control-label v-alineacion" id="envio-destino-nombre-label" maxlength="40" >Nombre y Apellido<span class="spReq" >*</span></label>
																		<div class="col-sm-6 v-alineacion">
																			<input title="Nombre de la empresa que recibirá el paquete o el nombre y apellido de la persona que lo hará" type="text" name="destino_nombre" id="envio-destino-nombre" class="form-control" required />
																		</div>
																</div>
																	<div class="form-group">
																		<label for="envio" class="col-sm-5 control-label v-alineacion">Provincia<span class="spReq" >*</span></label>
																		<div class="col-sm-6 v-alineacion">
																			 <select title="Provincia a la que enviás el paquete" class="form-control" name="destino_provincia" id="envio-destino-provincia" class="form-control" required>
																				 <option value="" selected="selected">Seleccionar ...</option>
																				@foreach ($provincias as $provincia)
																					   <option value="{{ $provincia['codigo'] }}">{{ $provincia['nombre'] }}</option>
																				@endforeach
																			</select>
																		</div>
																	</div>
																	<div class="form-group" id="sucursal_destino_label">
																		<label for="cp" class="col-sm-5 control-label v-alineacion" >Sucursal de destino</label>
																		<input type="hidden" id="retiraensucu" name="retiraensucu" value="" />
																		<!-- div class="col-sm-1 ckecbox v-alineacion">
																			
																			<input title="Si al paquete que enviás lo retiran en la sucursal marcá esta casilla" type="checkbox" name="destino_direccion_check" id="envio-destino-direccion-check" class="form-control" onclickk="limpiaComboSucuLocalidad();" />
																			<label for="envio-destino-direccion-check" ></label>
																		</div -->
																		<div class="col-sm-5 v-alineacion">
																			 <select title="Como has marcado «Sucursal de destino» debés elegir aquí qué sucursal" class=" form-control " name="destino_sucursal" id="envio-destino-sucursal">

																			</select>
																			
																			<input type="hidden" name= "cpDestiSucu" id="cpDestiSucu">

																		 </div>	 
																	</div>
																	
																	<div class="form-group lockers" >
																		<label for="envio" class="col-sm-5 control-label v-alineacion" id="envio-destino-lockers-label">Entrega en Locker<span class="spReq" >*</span></label>
																		<div class="col-sm-6 v-alineacion">
																			<select title="Como has marcado «Entrega en Lockers» debés elegir aquí qué locker" class="form-control" name="destino_lockers"  id="envio-destino-lockers">   
																				                                                             
																			</select>
																			<span class="datosLocker"></span>
																		</div>
																		<!--
																		<div class="col-sm-6 v-alineacion">
																		<select title="Provincia a la que enviás el paquete" class="form-control" name="destino_provincia" id="envio-destino-provincia" class="form-control" required>
																				 <option value="" selected="selected">Seleccionar ...</option>
																				{{-- @foreach ($lockers as $locker)
																				<option value="{{ $locker['codigoSucursal'] }}"  >{{ $locker['descripcion'] }}</option>
																				@endforeach --}}
																			</select>
																		</div>
																		-->
																	</div>
																	<div class="domicilio-destino">
																		<div class="form-group">
																		 <label for="envio" class="col-sm-5 control-label v-alineacion">Localidad<span class="spReq" >*</span></label>   
																		 <div class="col-sm-6 v-alineacion">
																			<input  title="Indicá la localidad a la cual va dirigido el paquete" type="text" name="destino_localidad" id="envio-destino-localidad" class="form-control" maxlength="35" required />
																			<!-- select title="Indicá la localidad a la cual va dirigido el paquete" class="form-control" name="destino_localidad" id="envio-destino-localidad" >                                                                     
																			</select -->
																		</div>
																		
																		
																		</div>
																		<div class="form-group" style="display:none;" >
																			<label for="cp" class="col-sm-5 control-label  v-alineacion" id="envio-destino-direccion-label">Dirección</label>
																			<div class="col-sm-6 v-alineacion">
																				<input title="" type="text" name="destino_direccion" id="envio-destino-direccion" class="form-control" maxlength="35">
																			</div>
																		</div>
																		<div class="form-group">
																			<label for="envio" class="col-sm-5 control-label  v-alineacion" id="envio-destino-calle-label">Calle<span class="spReq" >*</span></label>
																			<div class="col-sm-6 v-alineacion">
																				<input title="Nombre de la calle de la empresa a la que se le envía o de quién recibe" type="text" name="destino_calle" id="envio-destino-calle" class="form-control" maxlength="150">
																			</div>
																		</div>
																		<div class="form-group">
																			<label for="envio" class="col-sm-5 control-label  v-alineacion" id="envio-destino-altura-label" >Altura<span class="spReq" >*</span></label>
																			<div class="col-sm-6 v-alineacion">
																				<input title="Altura de la calle ingresada arriba" type="text" name="destino_altura" id="envio-destino-altura" class="form-control" maxlength="6" oninput="validaAltura('envio-destino-altura')" onblur="completaSNAltura('envio-destino-altura')">
																			</div>
																		</div>
																		<div class="form-group">
																			<label for="envio" class="col-sm-5 control-label  v-alineacion" id="envio-destino-piso-label">Piso</label>
																			<div class="col-sm-6 v-alineacion">
																				<input title="Piso, si aplica, del domicilio consignado arriba" type="text" name="destino_piso" id="envio-destino-piso" class="form-control" maxlength="3" pattern="[a-z0-9]{1,3}$" />
																			</div>
																		</div>
																		<div class="form-group">
																			<label for="envio" class="col-sm-5 control-label  v-alineacion" id="envio-destino-departamento-label" >Departamento</label>
																			<div class="col-sm-6 v-alineacion">
																				<input title="Departamento del domicilio" type="text" name="destino_departamento" id="envio-destino-departamento" class="form-control " maxlength="3" pattern="[a-z0-9]{1,3}$">
																			</div>
																		</div>
																		<div class="form-group">
																			<label for="envio" class="col-sm-5 control-label  v-alineacion" id="envio-destino-observaciones-label">Observaciones del domicilio</label>
																			<div class="col-sm-6 v-alineacion">
																				<textarea title="Observaciones que consideres necesarias acerca del domicilio de entrega" name="destino_observaciones" id="envio-destino-observaciones" class="form-control" maxlength="30" ></textarea>
																			</div>
																		</div>
																		<div class="form-group">
																			<label for="destino_cp" class="col-sm-5 control-label  v-alineacion" id="envio-destino-cp-label">CP<span class="spReq" >*</span></label>
																			<div class="col-sm-6 v-alineacion">
																				<input title="Código postal del domicilio de destino del paquete consignado arriba. Solo los 4 números, por ejemplo: 1842 " type="text" onblur="checkCp();" name="destino_cp" id="envio-destino-cp" maxlength="4" class="form-control" pattern="[a-z0-9]{1,8}$" onchange="checkcp();" /> 
																			</div>
																		</div>
																	</div>		

																	<div class="datosContactoEntrega">		
																		<div class="form-group">
																			<label for="envio" class="col-sm-5 control-label v-alineacion" id="envio-destino-cod_area-label"  >Cód. Área</label>
																			<div class="col-sm-2 v-alineacion">
																				<input title="Código de área del teléfono de la empresa o persona a la que va dirigido el paquete" type="text" name="destino_cod_area" id="envio-destino-cod_area" class="form-control" maxlength="4" pattern="[0-9]{1,4}$">
																			</div>
																			<label for="" style="padding-left: 1px;"  class="col-sm-1 control-label v-alineacion">
																			 Teléfono
																			</label>
																			<div class="col-sm-3 v-alineacion" style="padding-right:19px;">
																				<input title="Sólo el número de teléfono de la empresa o persona a la que va dirigido el paquete" type="text" name="destino_telefono" id="envio-destino-telefono" class="form-control hacia-izquierda" maxlength="10" pattern="[0-9]{1,10}$">
																			</div>
																		</div>										
																		<div class="form-group" >
																			<label for="envio" class="col-sm-5 control-label v-alineacion" id="envio-destino-celular-label" style="padding-bottom:25px;">Cód. Área</label> <!-- kb-61 add style padding-bottom -->
																			<div class="col-sm-2 v-alineacion">
																				<input onkeyup="return (($(this).val()[0] == 0)?$(this).val(''):$(this).val());" title="Código de área del teléfono celular de la empresa o persona a la que va dirigido el paquete" type="text" name="destino_cod_area_celular" id="envio-destino-cod_area_celular" class="form-control" maxlength="4" pattern="[0-9]{1,4}$"> 
																				<!-- kb-74 --><span class="" style="color:grey;font-size:12px;">Ingrese número sin 0</span><!-- kb-74 -->
																			</div>
																			<label for="" style="padding-left: 1px;padding-bottom:25px;" class="col-sm-1 control-label v-alineacion">Celular</label> <!-- kb-61 add style padding-bottom (rechange kb-144) -->
																			<div class="col-sm-3 v-alineacion"  style="padding-right:19px;">
																				<input  title="Número de teléfono celular de la empresa o persona a la que va dirigido el paquete" type="text" name="destino_celular" id="envio-destino-celular" class="form-control hacia-izquierda" maxlength="8" pattern="[0-9]{1,8}$">
																				<!-- kb-74 --><span class="" style="color:grey;font-size:12px;">Ingrese número sin 15</span> <!-- kb-74 -->
																			</div>
																		</div>
																		<div class="form-group" >
																			<label for="envio" class="col-sm-5 control-label v-alineacion" id="envio-destino-mail-label">Correo electrónico<span class="spReq" >*</span></label>
																			<div class="col-sm-6 v-alineacion">
																				<input title="Correo electrónico de la empresa o persona a la que va dirigido el paquete" type="text" name="destino_mail" id="envio-destino-mail" class="form-control" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,3}$"   placeholder="name@email.com" maxlength="100"  type="email" data-fv-emailaddress-message="La dirección de correo no es correcta" >
																			</div>
																		</div>																	
																	</div>

																	<div class="form-group">
																		<label for="cp" class="col-sm-6 control-label v-alineacion"><span class="spReq" >*</span>Campos requeridos</label>
																	</div>
															</div>												
														<!-- MAPA -->
								
															<div class=" showMap">												
																	<div class="col-sm-12 text-center">																	
																		<center>	
																			<div class="map">	
																				<div id="map"></div>
																			</div>
																		</center>	
																	</div>
															</div>
																																		
														<!-- FIN MAPA -->

													<!-- Siguiente Button -->
													<div class="form-group">
														<div class="col-sm-offset-1 col-sm-12">
															<button title="Volver a la carga de la información de envío" type="button"  tabindex="-1" onClick='clickAtras("#lienvio")' class="btn btn-primary boton-siguiente btn-atras-envios">
																 Atrás <i class="fa fa-arrow-left"></i>
															</button>
															<button   title="Próximo paso para consignar las especificaciones del paquete" type="button"  onClick='clicksiguiente("#liproducto")' class="btn btn-primary boton-siguiente btn-siguiente-envios">
																 Siguiente <i class="fa fa-arrow-right"></i>
															</button>
															<button style="" class="btn btn btn-gris btn-hover-rojo btn-cancelar-envios" type=button onclick="window.location.href='{{ url("/envio") }}'; ">
																Cancelar envío
															</button> 
														</div>
													</div>
											</div>
										<!-- FIN DESTINO  -->        
										</div>
									</div>
								</div>
								<!--/.Panel 2-->
								<!--Panel 3-->
								<div id="panel3" class="tab-pane fade"  role="tabpanel">
								
									<!-- <p>url: http://10.1.10.18:8180/IntegradorWC/rest/cliente/consultaTipoProductoCliente</p>
									<p>+"entity": {#1621 ▼</p>
									<p id="nroClienteSap"></p>
									<p id="codigo_origen"></p>
									<p id="codigo_desti"></p> -->
									<input type="hidden" id="postalOrigen"  name="postalOrigen">
									<input type="hidden" id="postalDestino" name="postalDestino">
									<input type="hidden" id="val_destino" name="val_destino">

									<div class="col-xs-10">
										<div class="form-group">
											<label for="envio" class="col-sm-5 control-label v-alineacion">Tipo Producto<span class="spReq" >*</span></label>
											<div class="col-sm-6 v-alineacion">
												 <select title="Indicá por cuál servicio de paquetería realizarás tu envío" class="form-control" name="tipo_producto" id="tipo_producto" onchange="leyendaTolerancia();" class="form-control" required>
												
												</select>
											</div>
										</div> 
										<div class="form-group">
											<label for="envio" class="col-sm-5 control-label v-alineacion">Peso (kg)<span class="spReq" >*</span></label>
											<div class="col-sm-6 v-alineacion">
												<input pattern="[0-9.]{1,6}$" onblur="checkNro('envio-peso');" title="Peso en kilogramos del paquete que enviás" texto_ayuda="Peso en kilogramos del paquete que enviás" type="text" name="peso" id="envio-peso"  class="form-control clsEnvioPeso" size="9" placeholder="3 Kgs" required />
												<input pattern="[0-9.]{1,6}$" onblur="checkNro('envio-peso-hidden');" title="Peso en kilogramos del paquete que enviás" texto_ayuda="Peso en kilogramos del paquete que enviás" type="text" id="envio-peso-hidden"  class="form-control clsEnvioPeso" size="9" pattern="[0-9.]{1,6}$" placeholder="3 Kgs" style="display:none;" />
												<br><span id="spTolerancia" class="spn-tolerancia" ></span>
											</div>
										</div>
										<div class="form-group">
											<label for="envio" class="col-sm-5 control-label v-alineacion">Largo (cm)<span class="spReq" >*</span></label>
											<div class="col-sm-6 v-alineacion">
												<input onfocus="cambiacajita('largo');" onblur="cambiacajita()" title="Largo en centímetros del paquete que enviás" texto_ayuda="Largo en centímetros del paquete que enviás" type="text" name="largo" id="envio-largo" maxlength_="5" class="form-control" size="9" pattern="[0-9]{1,3}$" placeholder="10 cm">
												<br><span id="spLargo" class="spn-tolerancia"></span>
											</div>
										</div>
										<div class="form-group">
											<label for="envio" class="col-sm-5 control-label v-alineacion">Ancho (cm)<span class="spReq" >*</span></label>
											<div class="col-sm-6 v-alineacion">
												<input onfocus="cambiacajita('ancho');" onblur="cambiacajita()" title="Ancho en centímetros del paquete que enviás" texto_ayuda="Ancho en centímetros del paquete que enviás" type="text" name="ancho" id="envio-ancho" maxlength_="5" class="form-control" size="9" pattern="[0-9]{1,3}$" placeholder="10 cm">
												<br><span id="spAncho" class="spn-tolerancia" ></span>
											</div>
										</div>

										

										<div class="form-group">
											<label for="envio" class="col-sm-5 control-label v-alineacion">Altura (cm)<span class="spReq" >*</span></label>
											<div class="col-sm-6 v-alineacion">
												<input onfocus="cambiacajita('altura')" onblur="cambiacajita()" title="Altura en centímetros del paquete que envías" texto_ayuda="Altura en centímetros del paquete que envías" type="text" name="altura" id="envio-espesor" maxlength_="5" class="form-control" size="9" pattern="[0-9]{1,3}$" placeholder="10 cm">
												<br><span id="spAltura" class="spn-tolerancia" ></span>
											</div>
										</div>
										<style>
										.precarga_imagenes{
											display:none;
											width:0px;
											height:0px;
											background-image: url('{{ url('/') }}/img/cajamedidas_altura.gif'), 
																url('{{ url('/') }}/img/cajamedidas_ancho.gif'),
																url('{{ url('/') }}/img/cajamedidas_largo.gif');
										}
										</style>
										<script>
											function cambiacajita(tipo){
												if (tipo == undefined) {
													$('#imgcaja').attr('src', "{{ url('/') }}/img/cajamedidas.jpeg");
													return;
												}
												$('#imgcaja').attr('src', "{{ url('/') }}/img/cajamedidas_" + tipo + ".gif");
											}
										</script>													
										<div id="cajamedidas">
											<img id="imgcaja" src="{{ url('/') }}/img/cajamedidas.jpeg" style="width:144px;height:116px">
										</div>

										<div class="form-group" id="ultfilas">
											<label for="valor" class="col-sm-5 control-label v-alineacion">Valor del contenido<span class="spReq" >*</span><br/>No constituye un seguro</label> <!-- kb-53 -->
											<div class="col-sm-6 v-alineacion">
												<input pattern="[0-9]{1,9}$" onblur="checkNro('envio-valor');" title="Qué valor monetario en moneda o mercancía declarás que estás enviando en tu paquete. NO CONSTITUYE UN SEGURO" type="text" name="valor" id="envio-valor" maxlength="10" size="9" class="form-control" />  <!-- kb-53 -->
											</div>
										</div>
										<div class="form-group" id="ultfilas">
											<label for="cp" class="col-sm-6 control-label v-alineacion"><span class="spReq" >*</span>Campos requeridos</label>
										</div>
										<!-- Add envio Button -->
										<div class="row" id="ultfilas">
											<div class="col-sm-offset-1 col-sm-12">
												<button title="Volver a la carga de la información de destino" type="button"  tabindex="-1" onClick='clickAtras("#lidestino");' class="btn btn-primary boton-siguiente btn-atras-envios">
													 Atrás <i class="fa fa-arrow-left"></i>
												</button>
												
												<button id="btnagregar" title="Haciendo click o tab en este botón agregás el paquete consignado con su información de remitente y destino a la lista de tus envíos" type="button" onclick="checkReq2();" class="btn btn-primary boton-siguiente btn-siguiente-envios">
													<i class="fa fa-plus"></i> Agregar Env&iacute;o
												</button>
												<button style="display:none ;float:right" id="btnmodificar" title="Haicendo click o tab a este botón modificás el paquete que previamente seleccionaste de la lista" type="button" onclick="checkReqMod();" class="btn btn-default boton-primary ayudita" data-original-title="Haciendo click o tab en este botón modificas el paquete consignado con su información de remitente y destino a la lista de tus envíos">
													<i class="fa fa-edit"></i> <span id="lbl_modificar">Guardar envío</span>
												</button>
												
												<div id="imgcargando" style="font-size: 0.8em; width: 120% !important; color: #1c8895; float: right; width: 50%; position: absolute; margin: 20px; margin-top: 20px; display:none">
													<img src="{{ url('/') }}/img/cargandochiquito2.gif" style="height:20px; " id="imgcarga">
													por favor esperá un momento mientras se agrega el envío...
												</div>
												
												<button style="" class=" btn btn-gris btn-hover-rojo btn-cancelar-envios" type=button onclick="window.location.href='{{ url("/envio") }}'; ">
													Cancelar envío
												</button > 
												
											</div>
										</div>
									</div>
							    </div>
								<!--/.Panel 3-->
								<style>
									@media only screen and (max-width: 360px)  {
										#panel3{
											height: 1050px;
										}				
										
										#panel3 label{
											width: 100%;
											margin: 10px;
										}

										.envio #panel3 input{
											width: 60%;
											
										}

										#ultfilas{
											position: relative;
											top: 180px;
										}
									}
								</style>
							</div> 
						</div>							
                    </form>
                </div>
			</div>
		</div>					
	</div>
	<div class="row">
    <div class="col-lg-12">
      <div class="panel panel-default">
        <div class="panel-heading">
          <i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
          Aviso Importante
        </div>
       	<div class="panel-body">
					<div class="table-responsive">
						Si tuviste dificultades para imprimir los rótulos de tus envíos, más abajo encontrarás la opción para que puedas confirmar la operación <b>(sin costo adicional)</b>. Luego podrás imprimirlos como siempre.
					</div>
    		</div>
  		</div>
		</div>
	</div>
  @include('envio.envios_pendientes_paqar')
  @include('envio.envios_pendientes')
  @include('envio.envios_erroneos')
 </div>
 <script>
	/* GMAP */
	function initMap() {
		 locations = sucursalesLockersProvincia;
		 
		  if(latCenter && lngCenter){
			var map = new google.maps.Map(document.getElementById('map'), {
			  zoom: 9,
			  center: {lat: latCenter, lng: lngCenter}
			});
		  }else{
			  
			  var map = new google.maps.Map(document.getElementById('map'), {
				zoom: 9,
				center: {lat: -34.63483919, lng: -58.48796013},
				mapTypeId: 'roadmap'
			  });
		  }
	  
		/*
		var infowindow = new google.maps.InfoWindow();

		// Event that closes the InfoWindow with a click on the map
		google.maps.event.addListener(map, 'click', function() {
			infoWindow.close();
		});
		*/
		
		// Add some markers to the map.
		// Note: The code uses the JavaScript Array.prototype.map() method to
		// create an array of markers based on a given "locations" array.
		// The map() method here has nothing to do with the Google Maps API.
		
		var markers = locations.map(function(location, i) {
											
		var codigoOrig = location.codigo;
		var descOrig = location.descripcion;		
		 var marker = new google.maps.Marker({
			position: location,
			title: location.descripcion,
			codigo: location.codigo,
			lat: location.lat, 
			lng: location.lng,
			content: '<p><b>'+location.descripcion+'</b></p><p>'+location.domicilio+' | '+location.provincia+'</p><p>'+location.horario+'</p>',
			//label: labels[i % labels.length], 
			icon: 'https://www.correoargentino.com.ar/sites/all/modules/custom/ca_forms/img/icono.png'
		  });
		  
		  marker.addListener('click', function(location) {

		  var infowindow = new google.maps.InfoWindow();	
	  
		  var tipoDestino = $("input[type='radio'][name='tipoDestino']:checked").val();
		
		  if(tipoDestino == "sucursal" ){
			  
			  $('#envio-destino-sucursal').find('option[value=""]').val('').attr("selected", false); 		  
			  $('#envio-destino-sucursal').find('option[value=""]').val('').remove(); 

			  $('#envio-destino-sucursal option[selected="selected"]').attr("selected", false);
			  $('#envio-destino-sucursal option[value="'+marker.codigo+'"]').attr("selected", true);			  
			  $('#envio-destino-sucursal option[text="'+descOrig+'"]').attr("selected", true);			 

		  }else if(tipoDestino == "locker" ){

			  $('#envio-destino-lockers').find('option[value=""]').val('').attr("selected", false);  			   
			  $('#envio-destino-lockers').find('option[value=""]').val('').remove(); 			   

			  $('#envio-destino-lockers option[selected="selected"]').attr("selected", false);
			  $('#envio-destino-lockers option[value="'+marker.codigo+'"]').attr("selected", true);	  
			  $('#envio-destino-lockers option[text="'+descOrig+'"]').attr("selected", true);
	
		  }		

		   infowindow.setContent(marker.content);
		   infowindow.open(map, marker);
		
		 });
		 
		   // Event that closes the Info Window with a click on the map
		  return marker; 
		});

		// Add a marker clusterer to manage the markers.
		var markerCluster = new MarkerClusterer(map, markers,
			{imagePath: 'https://developers.google.com/maps/documentation/javascript/examples/markerclusterer/m'});
	}
	
	var locations = sucursalesLockersProvincia;
</script>
<script>
	{{-- js agrega evento para atrapar el click on tab y modifica el fondo para formar las img de flechas paso a paso --}}	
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
	function checkCp(){
		if ( ($("#envio-destino-cp").val() != "") && ($("#envio-destino-cp").val().length != 4 ) ){
			alert2("C&oacute;digo postal de destino no v&aacute;lido","$('#envio-destino-cp').val('');");
			return;
		}
	}
	function checkCampos1(){
		if (datoscombosok == false) { initSeleccionComboSucursal(); return; }
		var mensaje = "";

		if ($("#envio-origen-provincia").val() == "" ||  $("#envio-origen-provincia").val() == null ){
			mensaje += "Provincia<br/>";
		}
		if ($("#envio-origen-sucursal").val() == "" ||  $("#envio-origen-sucursal").val() == null ){
			mensaje += "Sucursal<br/>";
		}
		//console.log("mensaje: ", mensaje);
		return mensaje;
	}
	function checkCampos2(){
		if (datoscombosok == false) { initSeleccionComboSucursal(); return; }
		var mensaje = "";
			
		if (myTrim($("#envio-destino-nombre").val()) == "") mensaje += "Apellido y Nombre<br/>";
		if (myTrim($("#envio-destino-provincia").val()) == "") mensaje += "Provincia de destino<br/>";
		
		if (document.getElementById("sucursal").checked == true){
				$("#retiraensucu").val("S");
				if (myTrim($("#envio-destino-sucursal").val()) == "")
					mensaje += "Sucursal de destino<br/>";	
		}else if (document.getElementById("locker").checked == true){
				$("#retiraensucu").val("L");
				if (myTrim($("#envio-destino-lockers").val()) == "")
					mensaje += "Locker de destino<br/>";			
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
		if ( (myTrim($("#envio-destino-cp").val()) == "") && ($("#retiraensucu").val() == "N") )
			mensaje += "C&oacute;digo postal de destino<br/>";
		
		if ( (myTrim($("#envio-destino-cp").val()) != "") && ($("#envio-destino-cp").val().length != 4 ) && ($("#retiraensucu").val() == "N") )
			mensaje += "C&oacute;digo postal de destino no v&aacute;lido<br/>";
		
		
		/*if ( ($("#envio-destino-cod_area").val() != "") || ($("#envio-destino-telefono").val() != "") ){
			if (($("#envio-destino-cod_area").val().length <= 1 ) || ( $("#envio-destino-cod_area").val().length >= 5 )) mensaje += "Código de Area de tel&eacute;fono de destino incorrecto, debe contener entre 2 y 4 caracteres<br/>";
			if (($("#envio-destino-telefono").val().length <= 5 ) || ($("#envio-destino-telefono").val().length >= 11 )) mensaje += "Tel&eacute;fono de destino incorrecto, debe contener entre 6 y 10 caracteres<br/>";
		}*/
		////// kb-74 comments
		////// if (($("#envio-destino-cod_area_celular").val().length <= 1 ) || ( $("#envio-destino-cod_area_celular").val().length >= 5 )) mensaje += "Código de Area Celular de destino incorrecto, debe contener entre 2 y 4 caracteres<br/>";
		////// if (($("#envio-destino-celular").val().length <= 5 ) || ($("#envio-destino-celular").val().length >= 11 )) mensaje += "Teléfono Celular de destino incorrecto, debe contener entre 6 y 10 caracteres<br/>";
		//var mensajeCodAreaNroCelular = validarCodAreaNroCelular(); 					// kb-74 add line
		//if ( mensajeCodAreaNroCelular != "" ) mensaje += mensajeCodAreaNroCelular;	// kb-74 add line
		//Cod de area valida numeros
		if (myTrim($("#envio-destino-cod_area").val()) != ""){
				if (validar_numero2($("#envio-destino-cod_area").valorPrimitiva()) == false)
					mensaje += "El código de área del teléfono fijo debe ser num&eacute;rico<br/>";
		}
		if (myTrim($("#envio-destino-cod_area_celular").val()) != ""){
				if (validar_numero2($("#envio-destino-cod_area_celular").valorPrimitiva()) == false)
					mensaje += "El código de área del celular debe ser num&eacute;rico<br/>";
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
		var is_pudo	 = (($("#envio-origen-sucursal" ).val()).slice(0,3) == "999" ); // kb-156 - add line
		{{-- /*************uso de cleanVal de la librería maskplugin x q esos inputs tienen máscara *************/  --}}			
		if (myTrim($("#tipo_producto").val()) == "") mensaje += "Tipo de producto<br/>";
		if (myTrim($("#envio-peso").valorPrimitiva()) == "") mensaje += "Peso<br/>";
		if (myTrim($("#envio-largo").valorPrimitiva()) == "") { largo_ok = false; mensaje += "Largo<br/>"; }
		if (myTrim($("#envio-ancho").valorPrimitiva()) == "") { ancho_ok = false; mensaje += "Ancho<br/>"; }
		if (myTrim($("#envio-espesor").valorPrimitiva()) == "") { alto_ok = false; mensaje += "Altura<br/>"; }
		if (myTrim($("#envio-valor").valorPrimitiva()) == "") mensaje += "Valor del contenido<br/>";
		
		var tipoEntrega = "DOMICILIO";
		if (document.getElementById("sucursal").checked == true){
			tipoEntrega = "SUCURSAL";
		}
		
		if (document.getElementById("locker").checked == true){
			tipoEntrega = "LOCKER";
				
		}

		if ( is_pudo ) {																	// kb-156 - es pudo
			mensaje = checkCamposPudo(mensaje, tipoEntrega, largo_ok, ancho_ok, alto_ok );	// kb-156 - es pudo
		} else {																			// kb-156 - es pudo
		
			/* Validación de medidas Lockers */
			if (tipoEntrega == "LOCKER"){
				
				mensaje += checkCamposLocker(mensaje,tipoEntrega);
			
				
			}else{
			
				mensaje += checkCamposSucursal(mensaje, tipoEntrega, largo_ok, ancho_ok, alto_ok );	
					
			}

		} // kb-156 - end if is_pudo

		return mensaje;
	}
	
	function checkCamposLocker(mensaje,tipoEntrega){
		mensaje = checkPesoTolerancia(mensaje,tipoEntrega);
		if( sucursalesLockersProvincia.length > 0 ){				
			for (var i=0; i < sucursalesLockersProvincia.length; i++){
				if($('#envio-destino-lockers').val() == sucursalesLockersProvincia[i].codigo){
					

					altoMax = sucursalesLockersProvincia[i].altoMax;
					anchoMax = sucursalesLockersProvincia[i].anchoMax;
					largoMax = sucursalesLockersProvincia[i].largoMax;
				
					if (myTrim($("#envio-largo").valorPrimitiva()) != ""){	
						if (validar_numero($("#envio-largo").val().replace(',','.')) == false){
							mensaje += "El largo debe ser num&eacute;rico.<br/>";
						} 	else 	{
							var envio_largo = Number($("#envio-largo").val().replace(',','.'));
							if (envio_largo <= 0){
								mensaje += "El largo debe ser mayor a 0.<br/>";
							} else 	{
								
								if ( (largoMax != "") && (largoMax != "0") && (envio_largo > Number(largoMax)) ){
									
									
									mensaje += "El largo debe ser menor o igual a " + largoMax + " cm.<br/>";
								}							
							}
						}		
					}
					if (myTrim($("#envio-ancho").valorPrimitiva()) != ""){
						if (validar_numero($("#envio-ancho").val().replace(',','.')) == false){
							mensaje += "El ancho debe ser num&eacute;rico.<br/>";							
						}	else 	{
							var envio_ancho = Number($("#envio-ancho").val().replace(',','.'));
							if (envio_ancho <= 0){
								mensaje += "El ancho debe ser mayor a 0.<br/>";									
							} else 	{
								
								if ( (anchoMax != "") && (anchoMax != "0") && (envio_ancho > Number(anchoMax)) ){
									mensaje += "El ancho debe ser menor o igual a " + anchoMax + " cm.<br/>";
									ancho_ok = false;
								}							
							}
						}
					}
					if (myTrim($("#envio-espesor").valorPrimitiva()) != ""){
						if (validar_numero($("#envio-espesor").val().replace(',','.')) == false){
							mensaje += "La altura debe ser num&eacute;rico.<br/>";								
						}	else 	{
							var envio_espesor = Number($("#envio-espesor").val().replace(',','.'));
							if (envio_espesor <= 0){
								mensaje += "La altura debe ser mayor a 0.<br/>";								
							} else 	{
								
								if ( (altoMax != "") && (altoMax != "0") && (envio_espesor > Number(altoMax)) ){
									mensaje += "La altura debe ser menor o igual a " + altoMax + " cm.<br/>";
								}							
							}
						}
					}								
				}		
			}
		}
		
		return mensaje;	
	}
	function checkPesoTolerancia(mensaje,tipoEntrega){
		if (myTrim($("#envio-peso").valorPrimitiva()) != ""){
			if (validar_numero($("#envio-peso").val().replace(',','.')) == false){
				mensaje += "El peso debe ser num&eacute;rico<br/>";
			} else 	{
					
					if (Number($("#envio-peso").val().replace(',','.')) <= 0){
						mensaje += "El peso debe ser mayor a 0.<br/>";
					} else 	{
						var pesoActualKg = Number($("#envio-peso").val().replace(',','.')) * 1000;
						if (tolerancia[$("#tipo_producto").val() + "_" + tipoEntrega] != undefined){
							valorTolerancia = Number(tolerancia[$("#tipo_producto").val() + "_" + tipoEntrega]);
							if (pesoActualKg > valorTolerancia)
							mensaje += "El peso debe ser menor o igual a " + (valorTolerancia/1000) + " Kg.<br/>";
						} else {
								if (pesoActualKg > 30000)
								mensaje += "El peso debe ser menor a 30 Kg<br/>";
						}								
					}				
			}
		}
		return mensaje;
	}
	function checkCamposSucursal(mensaje, tipoEntrega, largo_ok, ancho_ok, alto_ok ){

		mensaje = checkPesoTolerancia(mensaje,tipoEntrega);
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
				mensaje += "El valor del contenido debe ser num&eacute;rico.<br/>";
			} else 	{
				var valordeclarado = Number($("#envio-valor").valorPrimitiva());
				if (valordeclarado <= 0){
					mensaje += "El valor del contenido debe ser mayor 0.<br/>";
				}
			}
		}	
	
		return mensaje;
	}
	
	function verificarCamposSucursal(){
		//Cuando esta chequeado Sucursal de destino,
		if (document.getElementById("sucursal").checked == true){
			$("#envio-destino-localidad").val("");
			$("#envio-destino-calle").val("");
			$("#envio-destino-altura").val("");
			$("#envio-destino-piso").val("");
			$("#envio-destino-departamento").val("");
			$("#envio-destino-observaciones").val("")
			$("#envio-destino-cp").val("");
		}else if (document.getElementById("locker").checked == true){
			$("#envio-destino-localidad").val("");
			$("#envio-destino-calle").val("");
			$("#envio-destino-altura").val("");
			$("#envio-destino-piso").val("");
			$("#envio-destino-departamento").val("");
			$("#envio-destino-observaciones").val("")
			$("#envio-destino-cp").val("");	
		} else 	{
				if ($("#envio-destino-sucursal").length > 0){
					$("#envio-destino-sucursal").val("");
				}
		}
	}
	function leyendaTolerancia(){

		if (document.getElementById("tipo_producto").value == '99'){
			// alert2('<h3>Para utilizar PAQ.AR HOY asegurate de:</h3><br>-Seleccionar retiro por Pickup.<br>-Que la entrega del envio sea a domicilio particular.<br><br><br>Revisá que estos datos sean correctos para utilizar PAQ.AR HOY');
			alert2('Este servicio opera únicamente con entrega en domicilio. Podés modificarlo para continuar.');
			$('#tipo_producto').prop("selectedIndex", 0);
			clickAtras('#lidestino');
		}else if (document.getElementById("tipo_producto").value == '98'){
			alert2('Este servicio opera únicamente con origen pickup. Podés modificarlo para continuar.');
			$('#tipo_producto').prop("selectedIndex", 0);
			clickAtras('#lienvio');
		}else if (document.getElementById("tipo_producto").value == '97'){

			alert2('Actualmente el servicio no se encuentra disponible para las zonas seleccionadas. Podés consultarlas ingresando en <a target="_blank" href="{{url("/")}}/faqs#c33">preguntas frecuentes.</a>');
			$('#tipo_producto').prop("selectedIndex", 0);
			
		}

		var tipoEntrega = "DOMICILIO";
		if (document.getElementById("sucursal").checked == true){
			tipoEntrega = "SUCURSAL";
		}
		
		if (document.getElementById("locker").checked == true){
			tipoEntrega = "LOCKER";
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
		if (datoscombosok == false) { 
			initSeleccionComboSucursal(); 
			return; 
		}
		
		if (id == "#lidestino"){
			completaSNAltura('envio-origen-altura');
			var mensaje = checkCampos1();
			if (mensaje != ""){
				alert2("Para poder continuar debés ingresar los siguientes campos:<br/>" + mensaje);
				return;
			}
			else{
				$("#envio-origen-provincia").prop('disabled', true);
				$("#envio-origen-sucursal").prop('disabled', true);
				$("#input_origen_provincia").val($("#envio-origen-provincia").val());
				$("#input_origen_sucursal").val($("#envio-origen-sucursal").val()); 
				$("#cpOrigenSucu").prop('readonly', true);
				$("#origenPickup").prop('readonly', true);
				$("#remitente-localidad").prop('readonly', true);
				$("#remitente-provincia").prop('readonly', true);
				$("#remitente-cp").prop('readonly', true);
			}
		}

		if (id == "#liproducto"){
			completaSNAltura('envio-destino-altura');
			quitarCaracteresEspecialesEnvioDestino(); // add line 112, remove kb-94			
			var mensaje = checkCampos2();
			if (mensaje != ""){
				alert2("Para poder continuar debés ingresar los siguientes campos:<br/>" + mensaje + "<br/><small>NOTA: Tenga en cuenta que si copia y pega texto desde otro lado, verifique que los mismos no dispongan de caracteres ocultos, ejemplo tabulaciones, para evitar estos problemas escribalo manualmente en caso de surgir un error al respecto.</small>");
				return;
			} else {
				leyendaTolerancia();
			}

		}
		

		var cpOrigen = $("#cpOrigenSucu").val();
		cpDestino = $("#envio-destino-cp").val();
		var consultaCp="";

		if(cpDestino == "" || cpDestino == null){
			cpDestino = $("#cpDestiSucu").val();
			consultaCp = cpDestino;
		}
		var codigo_origen = "";
		var codigo_destino = "";
		//AJAX PARA OBTENER LOS CODIGOS POSTALES A TRAVES DEL SUC_CODIGO
		var url= "{{ url('/') }}";
		if((cpOrigen != "" && cpOrigen != null)){
			jQuery.ajax({
					type: "get",
					url: url+'/cpOrigen/'+cpOrigen,
					success: function( msg ) {
						codigo_origen = msg.codigoOrigen;		
						// $("#cpOrigenSucu").val(codigo_origen);
					},
					error:function(XMLHttpRequest, textStatus, errorThrown){					
					},
				});		
			if ((consultaCp != "" && consultaCp != null)) {

				jQuery.ajax({
					type: "get",
					url: url+'/cpDestino/'+cpDestino,
					success: function( msg ) {
						codigo_destino = msg.codigoDestino;							
					},
					error:function(XMLHttpRequest, textStatus, errorThrown){						
					},
				});		
			}else if(cpDestino != "" || cpDestino != null){
			}
		}
		
		//Una vez obtenidos los envio a la ruta para obtener los productos
		var valorOrigen = $("#cpOrigenSucu").val();
		var valorDestino = $("#cpDestiSucu").val();

		if(valorDestino ==""){
			valorDestino = cpDestino;
		}

		if(valorOrigen != "" && valorDestino !=""){
			tipoProducto(valorOrigen,valorDestino);
		}

		$(id + ' a')[0].click();
		$('html, body').delay(500).animate({
							scrollTop: $(id + ' a').offset().top - 50
						},500);
	}

	function tipoProducto(cpOrigen, cpDestino){
		var url= "{{ url('/') }}";
		// $('#tipo_producto').html("<option value =''>Cargando productos...</option>");
		$('#tipo_producto').html("<option value=''>Seleccione un tipo de producto</option><option id='valor5' class='optTipoProducto_Sucursal' value='CP'>PAQ.AR CLASICO</option><option id='valor8' class='optTipoProducto_Sucursal' value='EP'>PAQ.AR EXPRESO</option>");
		//$('#tipo_producto').prop('disabled',true);
		var cadena ="<option value=''>Seleccione un tipo de producto</option>";
		var habilitado = "{{ app\Http\Controllers\ParametroController::getParametro('TIPO_PROD_UP') }}";

		var id_envio = jQuery("#id_envio").val();
		var _tipo_producto = '';

		if(id_envio != ''){
			jQuery.ajax({
				type: "GET",
				url: url+'/envio/'+id_envio,
				success: function( data ) {
				console.log('aca', data);	
					_tipo_producto = data.tipo_producto;
				}
			});
		}
		
		jQuery.ajax({
			type: "GET",
			url: url+'/tipoProducto/'+cpOrigen+'/'+cpDestino,
			success: function( data ) {
				$("#nroClienteSap").html(`+"nroClienteSap":"`+data.nroClienteSap+`"`);
				$("#codigo_origen").html(`+"codigoOrigen":"`+data.codigoOrigen+`"`);	
				$("#codigo_desti").html(`+"codigoDestino":"`+data.codigoDestino+`"}`);	
				$("#postalDestino").val(data.codigoDestino);
				$("#postalOrigen").val(data.codigoOrigen);
				var tipoDestino = $("#val_destino").val();
		
				var valor = $("input[type='radio'][name='tipoDestino']:checked").val();
				var codigos = [];
				
				for (let i = 0; i < data.tproductos.length; i++) {

					if(data.tproductos[i].tipoEntrega.toLowerCase() == tipoDestino){	
										
						if($("#check_pickup").val()=="no" && data.tproductos[i].codigoProducto == "UP"){
							cadena+='<option id="valor'+i+'"class="optTipoProducto_'+data.tproductos[i].tipoEntrega+'" value="98">'+ data.tproductos[i].descripcionProd+'</option>';	
						}else if($("#check_pickup").val()=="si" && data.tproductos[i].codigoProducto == "UP" && valor != "domicilio"){
							cadena+='<option id="valor'+i+'"class="optTipoProducto_'+data.tproductos[i].tipoEntrega+'" value="99">'+ data.tproductos[i].descripcionProd+'</option>';	
						}else{
							var _value = data.tproductos[i].codigoProducto.trim();
							var _selected = '';

							//console.log(_value , _tipo_producto);

							if(_value == _tipo_producto){
								_selected = 'selected';
							}

							if( data.tproductos[i].descripcionProd.toUpperCase() != 'PAQAR HOY NO DISPONIBLE'){
								cadena+='<option '+_selected+' id="valor'+i+'"class="optTipoProducto_'+data.tproductos[i].tipoEntrega+'" value="'+_value+'">'+ data.tproductos[i].descripcionProd +'</option>';
							}

							//cadena+='<option '+_selected+' id="valor'+i+'"class="optTipoProducto_'+data.tproductos[i].tipoEntrega+'" value="'+_value+'">'+ (data.tproductos[i].descripcionProd == 'PAqAR HOY no disponible' ? 'PAqAR HOY' : data.tproductos[i].descripcionProd) +'</option>';
						}			
					}

					codigos.push(data.tproductos[i].codigoProducto);
				}
				// console.log("data: "+JSON.stringify(data));
				var primMayus = tipoDestino.charAt(0).toUpperCase() + tipoDestino.slice(1);
								
				if(codigos.includes("99") && habilitado == 'SI'){
					cadena+='<option class="optTipoProducto_'+primMayus+'" value="97">PAQAR HOY</option>';
				}

				// $("#tipo_producto").html(cadena);	
				//esta es la parte de los reintentos (probar)
				// console.log(data.datosws);
				if(data.tproductos.length >0){
					$("#tipo_producto").prop( "disabled", false );
					$("#tipo_producto").html(cadena);					
				}else{
					// alert2('<h4>No se pudieron recuperar los productos. Intente mas tarde por favor.</h4>');
					$("#tipo_producto").prop( "disabled", false );
					$("#tipo_producto").html("<option value=''></option>");					
				}
			},
			error:function(XMLHttpRequest, textStatus, errorThrown){
				$('#tipo_producto').html("<option value=''>Seleccione un tipo de producto</option><option id='valor5' class='optTipoProducto_Sucursal' value='CP'>PAQ.AR CLASICO</option><option id='valor8' class='optTipoProducto_Sucursal' value='EP'>PAQ.AR EXPRESO</option>");
			},
		});		
	}
	
	function clickAtras(id){
		$(id + ' a')[0].click();
		$('html, body').delay(500).animate({
							scrollTop: $(id + ' a').offset().top - 50
						},500);

		if(id == "#lienvio")
		{
			$("#envio-origen-provincia").prop( "disabled", false );
			$("#envio-origen-sucursal").prop( "disabled", false );
			if($("#check_pickup").val()=="si"){
				$("#envio-origen-provincia").prop( "disabled", true );
				$("#envio-origen-sucursal").prop( "disabled", true);
			}
			$("#cpOrigenSucu").prop( "readonly", false );
			$("#origenPickup").prop( "readonly", false );
			$("#remitente-localidad").prop( "readonly", false );
			$("#remitente-provincia").prop( "readonly", false );
			$("#remitente-cp").prop( "readonly", false );		
		}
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
		var idsenv = obtenerIds();
		if (idsenv == ""){
			alert2("Debe seleccionar al menos un env&iacute;o para poder continuar");
		} else 	{
			
			// VALIDAR SI VIENE MAS DE UNA Sucursal
			var suc = new Array();
			$(".panel-body").find(".chkSelecTodosId.chkboxes").each(function(){
				var clasesCheck = $(this).attr("class");
				var claseSucursal = clasesCheck.split(" ");							

				if(  $( this ).prop("checked") == true  ){
					suc.push(claseSucursal[ claseSucursal.length - 1 ]);					
				}
			});
		
			var flag = false;
			var anterior = "";

			for(var i=0; i < suc.length;i++ ){			
				if(anterior == "" || anterior == suc[i]){
					anterior = suc[i];
				}else{
					flag = true;
				}
			}
			
			if(flag==true){
				alert2("Para cotizar debe seleccionar solo una sucursal de origen");
			}else{
									
				//irConAjax('{{ url('checkout/') }}',"loading3('Estamos cotizando tu pedido...','<img src=\"/img/cubitozoomgira.gif\" />',undefined,'blink_text')",'GET','frmpedido');
				window.jQuery.ajax({
				type: "POST",
				url: laurl + '/consultaActivado',
				dataType: 'json',
				success: function(result){
					if(result.verificar==1){
						loading();
						setTimeout(function(){
							$("#id_envios").val(obtenerIds());
							document.getElementById("formEnvioCotizar").submit();	
						},500);
					}else{
						alert2("Estamos procesando el alta del usuario, por favor espere unos minutos y vuelva a intentarlo.")
					}
						
				},
				error: function(XMLHttpRequest, textStatus, errorThrown){
					unloading();
					on_error_session(XMLHttpRequest, textStatus, errorThrown);
				},
				dataFilter: function (data, type) { return data; }
				});	
					
			}
		}
	}

	function cambiarColapso(o){
		$('#divListado').collapse('toggle'); 
		if ($('#divListado').attr('aria-expanded') == 'true') {
			o.find('span').removeClass('fa-plus-square').addClass('fa-minus-square');
		} else {
			o.find('span').removeClass('fa-minus-square').addClass('fa-plus-square');
		}	
	}
	//04-09-2019 filtro tproductos
	function setTipoProductoTipoEntrega(tipoDestino,modoedicion){
		if (tipoDestino==undefined) tipoDestino = "";
		$(".optTipoProductos").hide();
		
		if(tipoDestino == "locker" ){
			
			$(".optTipoProducto_Locker").show();
			
		} else if(tipoDestino == "sucursal" ){
			
			$(".optTipoProducto_Sucursal").show();
			
		} else {
			
			$(".optTipoProducto_Domicilio").show();
			
		}
		$("#val_destino").val(tipoDestino);
		if (modoedicion == undefined || modoedicion == false)
		$("#tipo_producto").val("");
	}
	function destino(obj){
		$("#envio-destino-lockers").html('<option value="" selected="selected">Seleccionar ...</option>');
		
		sucursalesLockersProvincia = [];
		
		limpiaComboSucuLocalidad();
		
		var tipoDestino = $(obj).val();
		
		
		
		if(tipoDestino == "locker" ){
			
			
			jQuery(".showMap" ).show();	
			jQuery(".domicilio-destino" ).fadeOut(800);
			jQuery("#envio-destino-sucursal" ).hide();
			jQuery("#sucursal_destino_label" ).hide();
			jQuery("#envio-destino-sucursal-label" ).hide();	
			jQuery(".lockers" ).show();
			jQuery("#envio-destino-lockers").show();
			lockers();
			
		}else if(tipoDestino == "sucursal"){
			$("#cpDestiSucu").val('');			
			jQuery(".showMap" ).show();
			jQuery(".domicilio-destino" ).fadeOut(800);
			jQuery("#envio-destino-sucursal" ).show();
			jQuery("#sucursal_destino_label" ).show();
			jQuery("#envio-destino-sucursal-label" ).show();			
			jQuery(".lockers" ).hide();
			initMap();
			
		}else{
			jQuery(".showMap" ).hide();
			jQuery(".domicilio-destino" ).fadeIn(800);				
			jQuery("#envio-destino-sucursal" ).hide();
			jQuery("#sucursal_destino_label" ).hide();
			jQuery("#envio-destino-sucursal-label" ).hide();
			jQuery(".lockers" ).hide();
		}
		
		setTipoProductoTipoEntrega(tipoDestino);
	}
	// kb-74 add fn
	function validarCodAreaNroCelular_kb74() {
		var mensaje = "";
		var edcac = $("#envio-destino-cod_area_celular").val();
		var edcacMsj = "Código de Área Celular de destino incorrecto, ";
		/* Valido que ingrese minimo 2, maximo 3 numeros. */
		if ((edcac.length <= 1 ) || ( edcac.length >= 4 )) 
			mensaje += edcacMsj + "debe contener entre 2 y 3 caracteres<br/>";
		else {
			if ( edcac[0] == "0" )
				mensaje += edcacMsj + " no anteponga el número 0<br/>";				
		}
		if (($("#envio-destino-celular").val().length == 0 )) mensaje += "Tel&eacute;fono celular de destino incorrecto, debe contener entre 6 y 8 d&iacute;gitos.<br/>";
		return mensaje;
	}

	// kb-74 es actualizada por kb-108
	function validarCodAreaNroCelular() {
		var mensaje = "";
		var edcacMsj = "Código de Área Celular de destino incorrecto, ";
		var edcac = $("#envio-destino-cod_area_celular").val();		
		var edc__ = $("#envio-destino-celular").val();	
		
		if ( edcac.length + edc__.length > 10 ) {
			mensaje += "Entre el código de área y número de celular no pueden superar los 10 caracteres.<br/>";	
        } else {
			if ((edcac.length <= 1 ) || ( edcac.length >= 5 )) { 
				mensaje += edcacMsj + "debe contener entre 2 y 4 caracteres<br/>";
		    } else { 
				if ( edcac[0] == "0" ) 
					mensaje += edcacMsj + " no anteponga el número 0<br/>";	
			} 

			if (edc__.length < 4 || edc__.length > 8 ) 
				mensaje += "Teléfono Celular de destino debe contener entre 4 y 8 caracteres.<br/>";
		}
		return mensaje;
	}

	// kb-94 add fn	
	function quitarCaracteresEspecialesEnvioDestino() {
		var arrReqEnvioDestino = new Array();
		arrReqEnvioDestino.push( "envio-destino-nombre" );
		arrReqEnvioDestino.push( "envio-destino-localidad" );
		arrReqEnvioDestino.push( "envio-destino-calle" );
		arrReqEnvioDestino.push( "envio-destino-altura" );
		arrReqEnvioDestino.push( "envio-destino-piso" );
		arrReqEnvioDestino.push( "envio-destino-departamento" );
		arrReqEnvioDestino.push( "envio-destino-observaciones" );
		arrReqEnvioDestino.push( "envio-destino-cp" );
		arrReqEnvioDestino.push( "envio-destino-cod_area" );
		arrReqEnvioDestino.push( "envio-destino-telefono" );
		arrReqEnvioDestino.push( "envio-destino-cod_area_celular" );
		arrReqEnvioDestino.push( "envio-destino-celular" );
		arrReqEnvioDestino.push( "envio-destino-mail" );
		
		var res = arrReqEnvioDestino.map( function ( elementID ) { 
			if ( $( "#" +  elementID ).is(":visible") ) {
				var san = $( "#" +  elementID ).val();
				san 	= san.split("\t").join(" ");
				san 	= san.split("\n").join(" ");
				$("#" +  elementID ).val(san);
		   }
		} );
	}
	
	// kb-156
	function checkCamposPudo(mensaje, tipoEntrega, largo_ok, ancho_ok, alto_ok ){

		mensaje = checkPesoTolerancia(mensaje,tipoEntrega);
		// --------------------------------------------------------------
		var maximo_largo_pudo = 52; // kb-166 change msg tmb
		var maximo_ancho_pudo = 32; // kb-166 change msg tmb		
		var maximo_altura_pudo = 68; // kb-166 change msg tmb
		var maximo_laa_pudo = 0; 
		// ---------------------------------------------------------------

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
					if ( envio_largo > Number(maximo_largo_pudo) ){
						// mensaje += "El largo debe ser menor o igual a 52 cm.<br/>";
						mensaje += "El largo del paquete excede el tamaño del locker, debe ser menor o igual a 52 cm.<br/>";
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
					
					if ( envio_ancho > Number(maximo_ancho_pudo) ) {
						// mensaje += "El ancho debe ser menor o igual a 32 cm.<br/>";
						mensaje += "El ancho del paquete excede el tamaño del locker, debe ser menor o igual a 32 cm.<br/>";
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
					
					if ( envio_espesor > Number(maximo_altura_pudo) ){
						// mensaje += "La altura debe ser menor o igual a 68 cm.<br/>";
						mensaje += "La altura del paquete excede el tamaño del locker, debe ser menor o igual a 68 cm.<br/>";						
						alto_ok = false;
					}							
				}
			}
		}
		//Si tiene el largo, ancho y alto correcto verifico si la suma total no excede el maximo permitido.
		if ( (largo_ok == true) && (ancho_ok == true) && (alto_ok == true) ){
			var suma_laa = Number($("#envio-largo").val().replace(',','.')) + Number($("#envio-ancho").val().replace(',','.')) + Number($("#envio-espesor").val().replace(',','.'));
			if ( (maximo_laa_pudo != "") && (maximo_laa_pudo != "0") && (suma_laa > Number(maximo_laa_pudo)) ){
				
				var maximo_laa_mtrs_pudo = Number(maximo_laa_pudo) / 100;
				mensaje += "La suma (largo + ancho + altura) debe ser menor o igual a " + maximo_laa_mtrs_pudo + " metros.<br/>";
				
			}			
		}
		if (myTrim($("#envio-valor").valorPrimitiva()) != ""){
			if (validar_numero($("#envio-valor").valorPrimitiva()) == false){
				mensaje += "El valor del contenido debe ser num&eacute;rico.<br/>";
			} else 	{
				var valordeclarado = Number($("#envio-valor").valorPrimitiva());
				if (valordeclarado <= 0){
					mensaje += "El valor del contenido debe ser mayor 0.<br/>";
				}
			}
		}	

		return mensaje;
	}	
</script>

<script src="{{ url('/') }}/js/gmap/markerclusterer/markerclusterer.js"></script>
<script async defer src="https://maps.googleapis.com/maps/api/js?key={{ config('googlemaps.key') }}&callback=initMap" ></script>


<form action="{{ url('checkout') }}" method="POST" id="formEnvioCotizar" class="form-horizontal" onsubmit="return false;" >
	{{ csrf_field() }}
	<input type="hidden" class="id_envio" id="id_envios" name="id_envios" value="" >	
</form>
<!-- script src="/js/ayudita.js"></script-->
<?php echo $modals; ?>
<!-- MODALS ZONAS -->
<div class="modal " id="modalZonas" role="dialog" data-backdrop="static" data-keyboard="false">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" id="btnX2">&times;</button>
				<h4 class="modal-title" id="modalZonasMensaje" >Mensaje</h4>
			</div>
			<div class="modal-body" id="modalZonasBody" ></div>
			<div class="modal-footer" id="modalZonasFooter" >
				<button type="button" class="btn btn-default" data-dismiss="modal">Aceptar</button>
			</div>
		</div>
	</div>
</div> 
<!-- END MODALS -->
<!-- V20180729GCSP -->
@endsection
