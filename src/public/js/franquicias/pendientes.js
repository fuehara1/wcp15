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
jQuery(document).ready(function(){
	console.log("test")
	$.ajaxSetup({    
	headers: {'X-CSRF-TOKEN': el_token}
	});
	$('#fdesde').datepicker({language: 'spa',dateFormat: 'dd/mm/yy'});
	$('#fhasta').datepicker({language: 'spa',dateFormat: 'dd/mm/yy'});
	limpiar();
	// $("#contenedor_tabla").hide();
	$(document).on('click', "#btnConsulta", function(){
		consultar(true)
	})
	
	
	
});
function reload(){
	$("#pag").val("0");
	goPage(0);
}

function limpiar(){
	$('#fdesde').val("");
	$('#fhasta').val("");
	$('#detalle').val("");
    $('#servicio').val("");
 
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
 
	// consultar(true,'fechaHoraDocumentoreal');
	borarRojo('#fdesde');
    borarRojo('#fhasta');
    $('#msgError').addClass('d-none');
	$("#contenedor_tabla_error").hide();
	
}