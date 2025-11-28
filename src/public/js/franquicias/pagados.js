var jsondatos = new Array();
var modelGrid = '<td class="table-text-button"><div><div class="col-sm-1 text-left"><form class="form-descargar" target="_blank" action="[%laurl%]/facturas/[%nroLegalFactura%]/[%nroDocSAP%]" method="GET" ><input name="_token" value="[%eltoken%]" type="hidden" /><button type="submit" class="btn btn-gris btn-svg btn-hover-azul"><svg class="icono_svg" style="margin-top:0px;"><use xlink:href="#icono-comprobante2"></use></svg></button></form></div><div class="col-sm-2 text-right">[{%nroLegalFactura%}]</div><div class="col-sm-2 text-right">[%fechaHoraDocumento%]</div><div class="col-sm-2 text-right">[%horaDocumento%]</div><div class="col-sm-2 text-right"></div>$ [%monto%]<div class="col-sm-2 text-right">[%tipoDocumento%]</div></div></td>';
var modelGrid = `
	<tbody class="table-text-button">
		<tr>
			<td class="table-text text-center">
				<form class="form-descargar" target="_blank" action="[%laurl%]/facturas/[%nroLegalFactura%]/[%nroDocSAP%]" method="GET" >
					<input name="_token" value="[%eltoken%]" type="hidden" />
					<button type="submit" class="btn btn-gris btn-svg btn-hover-azul">
						<svg class="icono_svg" style="margin-top:0px;">
							<use xlink:href="#icono-comprobante2">
							</use>
						</svg>
					</button>
				</form>
			</td>
			<td class="table-text text-center"><div>[{%nroLegalFactura%}]</div></td>
			<td class="table-text text-center"><div>[%fechaHoraDocumento%]</div></td>
			<td class="table-text text-center"><div>[%horaDocumento%]</div></td>
			<td class="table-text text-center"><div>$ [%monto%]</div></td>
			<td class="table-text text-center"><div>[%tipoDocumento%]</div></td>
		</tr>
	</tbody>
`

function consultar(omitirFechas,porden){

	if (omitirFechas == undefined){
	
		// if ($('#fdesde').val() == "" || $('#fhasta').val() == ""){
		// 	alert2("Debe ingresar un rango de fecha desde y hasta");
		// 	let   valFhasta = valCamposNE('#fhasta') == true ? borarRojo('#fhasta') : false ;
        // 	let valFdesde = valCamposNE('#fdesde') == true ? borarRojo('#fdesde') : false ;
        // 	mostrarMsgError('#fdesde','#fhasta');
		// 	return;
		// }
		// if ( restaFechaStr( $('#fhasta').val() , $('#fdesde').val() ) < 0 )  {
		// 	alert2('La fecha desde debe ser menor o igual que la fecha hasta');
		// 	borarRojo('#fhasta');

        // 	borarRojo('#fdesde');

        // mostrarMsgError('#fdesde','#fhasta');
		// 	return false;
		// }
	
	}
	borarRojo('#fhasta');
    borarRojo('#fdesde');

    // if(omitirFechas !== true){
    //     mostrarMsgError('#fdesde','#fhasta')
    // }

	// loading()
	
	var poststr = "";
	var filtros = "";
	// if (omitirFechas == undefined || ($('#fdesde').val()!="" && $('#fhasta').val()!="")){
	// 	filtros += "&fechaDesde=" + $('#fdesde').val();
	// 	filtros += "&fechaHasta=" + $('#fhasta').val();
	// } else {
	// 	filtros += "&fechaDesde=";
	// 	filtros += "&fechaHasta=";
	// 	filtros += "&maxrecords=1";
	// }
    console.log("la url y el token: ", la_url, el_token)

	poststr = {
		 fechaDesde: $('#fdesde').val() ? $('#fdesde').val() : null,
		 fechaHasta: $('#fhasta').val() ? $('#fhasta').val() : null,
		 servicio: $('#servicio').val() ? $('#servicio').val() : null,
		 detalle: $('#detalle').val() ? $('#detalle').val() : null,
		 estado: $('#estado').val() ? $('#estado').val() : null,
		 seguimiento: $('#seguimiento').val() ? $('#seguimiento').val() : null,
		}
	$("#contenedor_tabla_error").hide();
	
	window.jQuery.ajax({
		type: "POST",
		url: la_url + '/franquicias/pagados',
		data: poststr,
        headers: {
            'x-csrf-token': el_token
        },
		// dataType: 'json',
		success: function(result){
			setTimeout(function(){
			unloading("modalLoading");
		},500)
			// $('#myModalGenerico').hide();
			$("#contenedor_tabla").hide();
			// $("#contenedor_tabla_error").hide();
            console.log("entra")
            console.log(result.error)
				
			if (result == undefined){
				// $("#contenedor_tabla_error").html("Hubo un error, intentelo nuevamente.");
				// $("#contenedor_tabla_error").show();
                console.log("error")

			}else	{
						if (result.error != undefined){
							$("#contenedor_tabla").show();
							$("#contenedor_tabla").html(result);
							// $("#contenedor_tabla #tableBody").hide();
							// $("#contenedor_tabla_error").html(result.msg);
							// $("#contenedor_tabla_error").show();
                            console.log("mas error")

						} else 	{
									$("#contenedor_tabla").show();
									// $("#contenedor_tabla #tableBody").show();
									// $("#contenedor_tabla thead").show();
									$("#contenedor_tabla").html(result.html);

                                    console.log("sin error")

									jsondatos = result;
									if (porden == undefined){
										// fsortTable('nroLegalFactura');
									}	else	{
										// $("#contenedor_tabla").html(result.msg);

												// $(".thCab").attr("order","");
												// document.getElementById("th"+porden).setAttribute("order","ASC");
												// fsortTable(porden);
												}
								}
				
					}
					
		},
		error: function(XMLHttpRequest, textStatus, errorThrown){
			setTimeout(function(){
			unloading("modalLoading");
		},500)
			$('#myModalGenerico').hide();
			on_error_session(XMLHttpRequest, textStatus, errorThrown);
		},
		dataFilter: function (data, type) { return data; }
	});	
}


function mostrarMsgError(campo1, campo2){

    if(valCamposNE(campo1) && valCamposNE(campo2) ){

        $('#msgError').addClass('d-none');
    }
    else{
        $('#msgError').removeClass('d-none');
    }

}

function borarRojo(obj){
    $(obj).removeClass('border border-danger');
}

jQuery(document).ready(function(){
	$.ajaxSetup({    
	headers: {'X-CSRF-TOKEN': el_token}
	});
	$('#fdesde').datepicker({language: 'spa'});
	$('#fhasta').datepicker({language: 'spa'});
	limpiar();
	// $("#contenedor_tabla").hide();
	$(document).on('click', "#btnConsulta", function(){
		consultar(true)
	})
	
	
	
	console.log("test inicio")

        $(document).on('click', '.pageNroClick', function(event) {
            event.preventDefault();
            var url = $(this).data('url');
            fetchPage(url);
        });
        function fetchPage(url) {
			console.log(url)
			
			poststr = {
			 fechaDesde: $('#fdesde').val() ? $('#fdesde').val() : null,
			 fechaHasta: $('#fhasta').val() ? $('#fhasta').val() : null,
			 servicio: $('#servicio').val() ? $('#servicio').val() : null,
			 detalle: $('#detalle').val() ? $('#detalle').val() : null,
			 estado: $('#estado').val() ? $('#estado').val() : null,
			 seguimiento: $('#seguimiento').val() ? $('#seguimiento').val() : null,
			}
            $.ajax({
				type: "POST",
				url: url,
				data: poststr,
                 success: function(data) {
					console.log(data.html)

                    $('#contenedor_tabla').html(data.html);
                    // Si necesitas actualizar la URL en la barra de direcciones:
                    // window.history.pushState(null, '', url);
                },
                error: function(error) {
                    console.error('Error fetching page:', error);
                }
            });
        }

		$('#servicio').on('change', function() {
        var parentId = $(this).val();
        $('#detalle').empty().append('<option value="">Cargando...</option>');
		if (!parentId) {
			parentId ="null"
		}
		console.log(parentId);
        // if (parentId) {
            $.ajax({
                url: la_url +'/franquicias/' + parentId,
                type: 'GET',
                dataType: 'json',
                success: function(data) {
					var franquicias = data.datos;

					console.log(data);
					$('#detalle').empty().append('<option value="" > Todos </option>');

                    $.each(franquicias, function(key, value) {
						// if(!value.Producto.includes('Telegrama'))
                        $('#detalle').append('<option value="'+ value.Producto +'">'+ value.Producto +'</option>');
                    });
                }
            });
    });

	$(document).on('change', '#check_padre', function() {
        var isChecked = $(this).is(':checked');
		$('input[padre="padre_radio"]:not(:disabled)').prop('checked', isChecked);
		console.log("test");
    });
	function getActiveCheckboxes() {
                // Seleccionar solo los checkboxes con clase padre_radio que est�n chequeados y no est�n deshabilitados
                var activeCheckboxes = $('input.padre_radio:checked:not(:disabled)');
                var activeValues = [];
                activeCheckboxes.each(function() {
					activeValues.push($(this).val());
                });
                return activeValues;
            }
			

			const handleCheckboxChange = () => {
				var activeCheckboxes = getActiveCheckboxes();
                if (activeCheckboxes.length > 0) {
                    $('#btn_armar_rotulos_franquicia').prop('disabled', false);
                } else {
                    $('#btn_armar_rotulos_franquicia').prop('disabled', true);
                }
		  };

		  $(document).on('change', '#check_padre', function() {
			var isChecked = $(this).is(':checked');
                $('input[padre="padre_radio"]:not(:disabled)').prop('checked', isChecked);
                handleCheckboxChange(); // Verificar estado del bot�n despu�s de cambiar los checkboxes
            });

            // Manejar el cambio de los checkboxes individuales
			$(document).on('change', '.padre_radio', function() {
				console.log("toco check")
                handleCheckboxChange(); // Verificar estado del bot�n despu�s de cambiar los checkboxes individuales
            });

			
});
function reload(){
	$("#pag").val("0");
	consultar(true)
}

function limpiar(){
	$('#fdesde').val("");
	$('#fhasta').val("");
	$('#servicio').val("");
	$('#estado').val("");
	$('#detalle').val("");
	$('#seguimiento').val("");

	// consultar(true,'fechaHoraDocumentoreal');
	var parentId = false;
	$('#detalle').empty().append('<option value="">Cargando...</option>');
		if (!parentId) {
			parentId ="null"
		}
		console.log(parentId);
        // if (parentId) {
            $.ajax({
                url: la_url + '/franquicias/' + parentId,
                type: 'GET',
                dataType: 'json',
                success: function(data) {
					var franquicias = data.datos;

					console.log(data);
					$('#detalle').empty().append('<option value="" > Todos </option>');

                    $.each(franquicias, function(key, value) {
						// if(!value.Producto.includes('Telegrama'))
                        $('#detalle').append('<option value="'+ value.Producto +'">'+ value.Producto +'</option>');
                    });
                }
            });
 	borarRojo('#fdesde');
    borarRojo('#fhasta');
    $('#msgError').addClass('d-none');
	$("#contenedor_tabla_error").hide();
}

function cancelarFranquiciaModal(elid){
	console.log("ID del envio: ", elid);
	confirm2Modal("&iquest;Est&aacute;s seguro que dese&aacute;s cancelar el servicio?","cancelarFranquicia('" + elid + "');");
}

function alert2Modal(mensaje,fxaceptar,hash){
	console.log("teststst")
    var idcuerpo = ((hash!=undefined)&&(hash["idcuerpo"]!=undefined))?hash["idcuerpo"]:"mensajeModalBodyGenMD";
	var idmodal = ((hash!=undefined)&&(hash["idmodal"]!=undefined))?hash["idmodal"]:"myModalGenericoMD";
	var idbotones = ((hash!=undefined)&&(hash["idbotones"]!=undefined))?hash["idbotones"]:"mensajeModalFooterGenMD";
	var idtitle = ((hash!=undefined)&&(hash["idtitle"]!=undefined))?hash["idtitle"]:"mensajeModalTitleGenMD";
	var lblTitle = ((hash!=undefined)&&(hash["lblTitle"]!=undefined))?hash["lblTitle"]:"Mensaje";	
	
	if (hash != undefined && hash['botonX'] != undefined) {
        $(".btn-close").css("display", hash['botonX']);
		//$('#btnX').css(hash['botonX']);
	}
	$("#"+idtitle).html(lblTitle);
	console.log(idtitle)
	console.log(lblTitle)

	var lblAceptar = ((hash!=undefined)&&(hash["lblAceptar"]!=undefined))?hash["lblAceptar"]:"Aceptar";
	var lblCancelar = ((hash!=undefined)&&(hash["lblCancelar"]!=undefined))?hash["lblCancelar"]:"Cancelar";
	
	var botones = '';
	
	if ((hash!=undefined)&&(hash["entendido"]!=undefined)){
	botones +='<p class="alineacion d-flex justify-content-center col-12"><input class="mx-2" type="checkbox" id="entendido" name="entendido">No volver a mostrar <label for="entendido"></p></label>';
	}

    if ((hash!=undefined)&&(hash["fxCancelar"]!=undefined)){
		var onclickevento = "";
		if (hash["fxCancelar"] != " ")
		onclickevento = ' onclick="' + hash["fxCancelar"] + '" ';
		botones += '<button type="button" class="btn btn-correo-secondary" ' + onclickevento + ' data-bs-dismiss="modal">'+lblCancelar+'</button>';
	}
    
	if (fxaceptar == undefined || fxaceptar == "")
	botones += '<button type="button" class="btn btn-correo-primary" data-bs-dismiss="modal">'+lblAceptar+'</button>';
	else
	botones += '<button type="button" class="btn btn-correo-primary" onclick="'+ fxaceptar +'" data-bs-dismiss="modal">'+lblAceptar+'</button>';
	

	
	$(document).on('keypress', function(r){    if (r.keyCode==27){ $('#'+idmodal).modal('toggle')};  $(document).off('keypress');  })
	
	
	$("#"+idbotones).html(botones);
	$("#"+idcuerpo).html(mensaje);
	$("#"+idmodal).modal("show");
	$(".modal-content").fadeIn(500);
	console.log(idmodal)
	console.log(idcuerpo)
	console.log(idbotones)
}

function cancelarFranquicia(elid){

	var eltoken = "{{ csrf_token() }}";
	var laurl = "{{ url('/') }}";
	var poststr = '_token=' + eltoken;
	if (elid != undefined)
		poststr += '&ids=' + elid;
	else
		poststr += '&ids=' + obtenerIds();
	console.log(el_token, la_url)
        //  var url = $(this).attr('action');
        // var formData = $(this).serialize(); // Serializar los datos del formulario
		loading();

         $.ajax({
            type: "POST",
			url: la_url + '/franquicias/pagados/cancelar',
			data: {tn: elid},
			headers: {
				'x-csrf-token': el_token
			},
            dataType: 'json',
            success: function(result) {
				setTimeout(function(){

					unloading();
		
				},1000);
                console.log('Success:', result);
                var mensaje = "";
				if (result == undefined || result.msg == undefined)
					mensaje = "Hubo un error, intentalo nuevamente.";
				else
					mensaje = result.msg;
				
				if (result.error == 1){
					alert2Modal(mensaje);
				} else	{
				alert2Modal(mensaje,"dashfirstexec = true; reload();");
				
				}
            },
            error: function(xhr, status, error) {
				setTimeout(function(){

					unloading();
		
				},1000);
                console.error('Error:', error);
                //  alert('Hubo un problema al cancelar el env�o.');
            }
        });
}