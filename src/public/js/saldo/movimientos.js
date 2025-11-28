var jsondatos = new Array();
function limpiar(){
	$('#fdesde').val("");
	$('#fhasta').val("");
	borarRojo('#fdesde');
	borarRojo('#fhasta');
	$('#msgError1').addClass('d-none');

}
var modelGrid = '<td class="table-text text-center"><div class="col_sm_4">[%fechaEntrada%]</div></td><td class="table-text text-center"><div class="col_sm_4">$ [%importe%]</div></td><td class="table-text text-center"><div class="col_sm_4">[%tipoMovimiento%]</div></td>';
function consultar(omitirFechas){

	if ( (omitirFechas == undefined) && ( restaFechaStr( $('#fhasta').val() , $('#fdesde').val() ) < 0 ) )  {
		borarRojo('#fhasta');
		borarRojo('#fdesde');
		mostrarMsgError('#fdesde','#fhasta');
		// if($("#fdesde").hasClass("border border-danger") || $("#fhasta").hasClass("border border-danger")){
		// 	$("#msgError1").removeClass("d-none");
		// }
		//alert2('La fecha desde debe ser menor o igual que la fecha hasta');
		return false;
	}
	
	if ( (omitirFechas == undefined) && ( (myTrim($("#fdesde").val()) == "") || (myTrim($("#fhasta").val()) == "") ) ){
		let	valFhasta = valCamposNE('#fhasta') == true ? borarRojo('#fhasta') : false ;
		let valFdesde = valCamposNE('#fdesde') == true ? borarRojo('#fdesde') : false ;

		// if($("#fdesde").hasClass("border border-danger") || $("#fhasta").hasClass("border border-danger")){
		// 	$("#msgError").removeClass("d-none");
		// }

		mostrarMsgError('#fdesde','#fhasta');
		//alert2("Debe ingresar una fecha desde y una fecha hasta para realizar la b&uacute;squeda<br/>");
		return false;
	} else 	{

				borarRojo('#fhasta');
				borarRojo('#fdesde');
				if(omitirFechas !== true){
					mostrarMsgError('#fdesde','#fhasta')
				}
				loading();
				var poststr = '_token = ' + eltoken;
				var filtros = "";
				
				if (omitirFechas == undefined){
					filtros += "&fdesde=" + $("#fdesde").val();
					filtros += "&fhasta=" + $("#fhasta").val();
				} else 	{
							filtros += "&fdesde=";
							filtros += "&fhasta=";
							filtros += "&maxrecords=1";
						}
				poststr += filtros;
				window.jQuery.ajax({
				type: "POST",
				url: laurl + '/saldomovimientosget',
				data: poststr,
				dataType: 'json',
				success: function(result){
					setTimeout(function(){

						//unloading("modalLoading");
						unloading();

					},500)
					$("#contenedor_tabla").hide();
					$("#contenedor_tabla_error").hide();
					$("#tableBody").show();

					console.log(result);

					if (result == undefined){
						$("#contenedor_tabla_error").html("Hubo un error, intentelo nuevamente.");
						$("#contenedor_tabla_error").show();
					}else	{
								if (result.error != undefined && omitirFechas===undefined){
									$("#contenedor_tabla_error").html(result.msg);
									$("#contenedor_tabla_error").show();
									$("#contenedor_tabla").show();
                        			$("#contenedor_tabla #tableBody").hide();

								} else 	{
										$("#contenedor_tabla").show();
										jsondatos = result;
										// console.log(typeof(jsondatos))
										// console.log(jsondatos)
										fsortTable('fechaEntradareal');
										}
						
							}						
				},
				error: function(XMLHttpRequest, textStatus, errorThrown){
					setTimeout(function(){

						//unloading("modalLoading");
						unloading();

					},500)
					console.log('hola mundo');
					on_error_session(XMLHttpRequest, textStatus, errorThrown);
				},
				dataFilter: function (data, type) { return data; }
				});	
						
			}
}
jQuery(document).ready(function(){
	$.ajaxSetup({    
	headers: {'X-CSRF-TOKEN': eltoken}
	});
	$('#fdesde').datepicker({language: 'spa'});
	$('#fhasta').datepicker({language: 'spa'});
	limpiar();
	consultar(true);	
});
function reload(){
	$("#pag").val("0");
	goPage(0);
}
function borarRojo(obj){
	$(obj).removeClass('border border-danger');

}
function mostrarMsgError(campo1, campo2){
	if(valCamposNE(campo1) && valCamposNE(campo2) ){
		$('#msgError1').addClass('d-none');

	}
	else{
		$('#msgError1').removeClass('d-none');
		
	}
}

// function ValidarCamposVacios(){

// 	var flagAlias=valCamposEspacios($('#aliasMedidas'));
// 	var flagAlto = valCamposNE($('#alto'));
// 	var flagAncho  = valCamposNE($('#ancho')) ;
// 	var flagLargo = valCamposNE($('#largo'));

// 	if( !flagAlias|| !flagLargo || !flagAncho || !flagAlto){
// 		$('#mensajeError').removeClass('d-none');
// 		$('#mensajeError').html('*Campo Obligatorio');	
// 		return false;
// 	}
// 	return true;
// }