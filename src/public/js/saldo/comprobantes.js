//V201805311737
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
function limpiar(){
	$('#fdesde').val("");
	$('#fhasta').val("");
	// consultar(true,'fechaHoraDocumentoreal');
	borarRojo('#fdesde');
    borarRojo('#fhasta');
    $('#msgError').addClass('d-none');
	$("#contenedor_tabla_error").hide();
}
function consultar(omitirFechas,porden){
	let error = false;
// console.log(omitirFechas)
	if (omitirFechas == undefined){
	
		if ($('#fdesde').val() == "" || $('#fhasta').val() == ""){
			// alert2("Debe ingresar un rango de fecha desde y hasta");
			let   valFhasta = valCamposNE('#fhasta') == true ? borarRojo('#fhasta') : false ;
        	let valFdesde = valCamposNE('#fdesde') == true ? borarRojo('#fdesde') : false ;
        	mostrarMsgError('#fdesde','#fhasta');
			error = true;
			return;
		}
		if ( restaFechaStr( $('#fhasta').val() , $('#fdesde').val() ) < 0 )  {
			// alert2('La fecha desde debe ser menor o igual que la fecha hasta');
			// borarRojo('#fhasta');

        	borarRojo('#fdesde');

        mostrarMsgError('#fdesde','#fhasta');
		error = true;

			return false;
		}
	
	}
	borarRojo('#fhasta');
    borarRojo('#fdesde');

    if(omitirFechas !== true){
        mostrarMsgError('#fdesde','#fhasta')
    }

	loading()
	
	var poststr = '_token = ' + eltoken;
	var filtros = "";
	if (omitirFechas == undefined || ($('#fdesde').val()!="" && $('#fhasta').val()!="")){
		filtros += "&fechaDesde=" + $('#fdesde').val();
		filtros += "&fechaHasta=" + $('#fhasta').val();
	} else {
		filtros += "&fechaDesde=";
		filtros += "&fechaHasta=";
		filtros += "&maxrecords=1";
	}
	poststr += filtros;
	$("#contenedor_tabla_error").hide();
	if(!error){
		window.jQuery.ajax({
			type: "POST",
			url: laurl + '/qlistadoget_comprobantes',
			data: poststr,
			dataType: 'json',
			success: function(result){
				setTimeout(function(){
				unloading("modalLoading");
			},500)
				$('#myModalGenerico').hide();
				$("#contenedor_tabla").hide();
				$("#contenedor_tabla_error").hide();
					
				if (result == undefined){
					$("#contenedor_tabla_error").html("Hubo un error, intentelo nuevamente.");
					$("#contenedor_tabla_error").show();
				}else	{
							if (result.error != undefined){
								$("#contenedor_tabla").show();
								$("#contenedor_tabla #tableBody").hide();
								$("#contenedor_tabla_error").html(result.msg);
								$("#contenedor_tabla_error").show();
							} else 	{
										$("#contenedor_tabla").show();
										$("#contenedor_tabla #tableBody").show();
										$("#contenedor_tabla thead").show();
										jsondatos = result;
										if (porden == undefined){
											fsortTable('nroLegalFactura');
										}	else	{
													$(".thCab").attr("order","");
													document.getElementById("th"+porden).setAttribute("order","ASC");
													fsortTable(porden);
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
	headers: {'X-CSRF-TOKEN': eltoken}
	});
	$('#fdesde').datepicker({language: 'spa'});
	$('#fhasta').datepicker({language: 'spa'});
	limpiar();
            var today = new Date();
            var day = ("0" + today.getDate()).slice(-2);
            var month = ("0" + (today.getMonth() + 1)).slice(-2); // Los meses empiezan en 0
            var year = today.getFullYear();
console.log("tes")
            var formattedDate = day + '/' + month + '/' + year;
            document.getElementById('fdesde').value = formattedDate;
            document.getElementById('fhasta').value = formattedDate;

	$("#contenedor_tabla").hide();
	// $(document).on('click', "#btnConsulta", function(){
	// 	consultar(true)
	// })
	
	
	
});
function reload(){
	$("#pag").val("0");
	goPage(0);
}

