{{--@extends('layouts.app_correo')--}}
{{--@section('content')--}}
@extends('mcr.menu_completo')
@section('contenido_pagina')
<script src="{{ asset('js/datelang_bootstrap.js') }}"></script>

 
<style>
	.hide {
		display: none;
	}

	.firstGroupSep {
		margin-top: 20px;
	}

	.dvsep20 {
		height: 20px;
	}

	.form-group {
		margin-bottom: 25px;
	}

	.dvSubUsers {
		padding-top: 10px;
		padding-bottom: 10px;
	}

	#page-wrapper {
		margin: 0 auto;
		width: 90%;
	}

	.envio-table.detalle tr>th {
		background-color: #FFE166 !important;
	}

	.paginado>li {
		float: left;
		padding-left: 20px;
		list-style-type: none;
	}
	table.detalle > thead > tr > th, table.detalle > tbody > tr > td{
	font-size: small;
	} 
	.consultaEnvios  th{
	color: #191919 !important;
		font-family: "Gilroy-Semibold";
		font-size: 14px !important;
 }
 tr.consultaEnviosDatos td{
	color: #49454f !important;
		font-family: "Gilroy-Regular";
		font-size: 14px !important;
 }
 .cabeceratabla{
	color: #191919 !important;
		font-family: "Gilroy-Semibold";
		font-size: 14px !important;
 }
 #tableBody .table{
	--bs-table-bg:#eeeeee;
 }
 .tituloConsultaEnvios{
	color: #152663 !important;
		font-family: "Gilroy-Semibold";
		font-size: 14px !important;
 }
 .tablaSecundaria thead{
	position: static;
}
.contenedor-flex {
    display: flex;
    justify-content: space-between;
}
.cerrar{
	color: #191919 !important;
		font-family: "Gilroy-Medium";
		font-size: 14px !important;
}
.cerrar:hover {
    cursor: pointer;
}
/* input#fdesde+label,input#fhasta+label{
	padding-bottom: 0;
    padding-top: 5px;
	height: 30px;
} */
/* input#fdesde,input#fhasta{
	min-height: 34px;
	height: 34px;
   width: 250px;
} */
/* #buscar,#btnLimpia{
	height: 34px;
	padding-top: 0px !important;
	padding-bottom: 0px !important;
} */
 
</style>
<script src="{{ asset('js/grid/grid.js') }}"></script>

<script>
	// var jsondatos = new Array();
	// var modelGrid = '<td class="table-text text-center"><div class="col_sm_4">[%fechaEntrada%]</div></td><td class="table-text text-center"><div class="col_sm_4">$ [%importe%]</div></td><td class="table-text text-center"><div class="col_sm_4">[%tipoMovimiento%]</div></td>';

	var omitirFecha=true;
	var eltoken = "<?php echo csrf_token() ?>";
	var laurl = "{{ url('/') }}";


	function getEstadoPagos(pag) {
		var poststr = '_token = <?php echo csrf_token() ?>';

		// $(".div_consulta").html('');

		var fdesde = $("#fdesde").val();
		if (fdesde != "") {
			poststr += ' &fdesde=' + fdesde;
		}

		var fhasta = $("#fhasta").val();
		if (fhasta != "") {
			poststr += ' &fhasta=' + fhasta;
		}

		if (pag) {
			poststr += ' &pagina=' + pag;
		}

		// $(".dvConsultaPagos").html("");
		if( (omitirFecha == undefined) && ((myTrim($("#fdesde").val()) == "") || (myTrim($("#fhasta").val()) == "")) ){
			return false;
		}
		else{
			omitirFecha=undefined
			$(".div_consulta").html('');
			// $(".dvConsultaPagos").html("");
			$("#tableBody").html("");
			$(".div_paginado").hide();
			var url = "{{ url('/') }}";
			window.jQuery.ajax({
				type: "POST",
				url: url + '/cuentacorriente/consulta_result',
				data: poststr,
				dataType: 'text',
				success: function(result) {
				 if(result.includes('error')){
					result = JSON.parse(result);
					//$(".div_paginado").hide();
					//$(".dvConsultaPagos").html(result.msg);
					$("#contenedor_tabla_error").html(result.msg);
					$("#contenedor_tabla_error").show();
					//$(".dvConsultaPagos").show();
					$("#tableBody").html("");
				 }else{
					 $(".dvConsultaPagos").html(result);
					 $("#contenedor_tabla_error").hide();


				 }

				},
				error: function(XMLHttpRequest, textStatus, errorThrown) {
					on_error_session(XMLHttpRequest, textStatus, errorThrown);
				}
			});

		}

	}


	function listar_envios(id_pedido,id_corriente) {
				if(!$(".dvConsultaEnvios_" + id_pedido).is(":visible")){
			$(".div_consulta").html('');
			$(".no_mostrar").hide();
			var id_pedido = id_pedido;
			var id_corriente = id_corriente;
			var poststr = '_token = <?php echo csrf_token() ?>';
			poststr += '&id_pedido=' + id_pedido;
			poststr += '&id_corriente=' + id_corriente;
			var url = "{{ url('/') }}";
			if(id_pedido){
			window.jQuery.ajax({
				type: "POST",
				url: url + '/cuentacorriente/consulta_envios_result',
				data: poststr,
				dataType: 'text',
				success: function(result) {
					
					$(".dvConsultaEnvios_" + id_pedido).html(result);
					$("#tr_" + id_pedido).show();
				},
				error: function(XMLHttpRequest, textStatus, errorThrown) {
					on_error_session(XMLHttpRequest, textStatus, errorThrown);
				}
			});}
		}else{
			$(".no_mostrar").hide();

		}
	}

	function seteoInicial() {



		$("#id_pedido").val('');
		getEstadoPagos();
	}

	function clean() {
		$("#id_pedido").val('');
		$("#estado").val('');
		$("#nro_cliente").val('');
		$("#fdesde").val('');
		$("#fhasta").val('');
		$('#msgError1').addClass('d-none');
		borarRojo('#fdesde');
	borarRojo('#fhasta');

	}
	function borarRojo(obj){
	$(obj).removeClass('border border-danger');

}
function mostrarMsgError(campo1, campo2){
	// if(valCamposNE(campo1) && valCamposNE(campo2) ){
	// 	$('#msgError').addClass('d-none');

	// }
	// else{
	// 	$('#msgError').removeClass('d-none');
		
	// }

	if(!valCamposNE(campo1) && !valCamposNE(campo2) ){
		$('#msgError1').removeClass('d-none');

	}
	else if(valCamposNE(campo1)==false && valCamposNE(campo2)==true){
		$('#msgError1').removeClass('d-none');
		borarRojo(campo2);
	}
	else if(valCamposNE(campo1)==true && valCamposNE(campo2)==false){
		$('#msgError1').removeClass('d-none');
		borarRojo(campo1);
	}
	else{
		$('#msgError1').addClass('d-none');
		borarRojo(campo1);
		borarRojo(campo2);

	}
}

	jQuery(document).ready(function() {
		$.ajaxSetup({
			headers: {
				'X-CSRF-TOKEN': '<?php echo csrf_token() ?>'
			}
		});

		$("#buscar").click(function() {
			mostrarMsgError('#fdesde','#fhasta');

			getEstadoPagos();
		});

		seteoInicial();
		$(".btn").click(function(){
                // Alternar la clase "show" en el colapso
				var colapso = $(this).next(".collapse");
                // Alternar la clase "show" en el colapso
                colapso.toggleClass("toggle");
            });
	});
</script>
<div class="minHContainer bg-correo-very-light-grey px-5">
	<div class="row d-flex justify-content-center">
		<div>
			<h3 class="my-3 ps-1">Movimientos</h3>
		</div>
		<div>

			<ul class="nav nav-tabs mb-4" id="myTab" role="tablist">
				<li class="nav-item col-xs-3 text-center" >
					<a style="width: 149px;height: 44px;" class="nav-link" href="{{url('/saldomovimientos')}}" >
						Saldo
					</a>
				</li>
				<li class="nav-item col-xs-3" id="li_pendientes" role="presentation">
					<button class="nav-link active" data-bs-toggle="tab" href="#pendientes" id="destino" role="tab">
						Cuenta corriente
					</button>
				</li>
			</ul>
		</div>
	</div>
	<div class="row d-flex justify-content-center">
		<div class="panel panel-default">
			<div class="collapse" id="collapseExample">
				<div class="panel-body">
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
					@if (session('message'))
					<div class="message alert-success">
						{{ session('message') }}
					</div>
					@endif
					<div class="row mx-1">
						<div id="exTab1">
						</div>
						<div class=" col clearfix  form-group">
							<div class="row">
								<div class="col-md-3 col-6 mb-3">
									<div class="form-floating">
										<input data-checkfield="true" type="text" name="fdesde" id="fdesde" class="form-control rounded-pill" value="" data-date-end-date="0d" maxlength="10" readonly />
										<label for="floatingInput">Fecha desde</label>
									</div>
									<div id="msgError1" class="d-none">
										<small class="text-danger fw-semibold">* Campo obligatorio</small>
									</div>
								</div>

								<div class="col-md-3 col-6 mb-3">
									<div class="form-floating">
										<input data-checkfield="true" type="text" name="fhasta" id="fhasta" class="form-control rounded-pill" value="" data-date-end-date="0d" maxlength="10" readonly />
										<label for="floatingInput">Fecha hasta</label>
									</div>
								</div>

								<div class="col-md-3 col-6 mb-3">
									<!-- <div class="d-flex h-100 flex-column justify-content-center"> -->
									<div class="d-flex h-100 flex-column justify-content-center">
										<div class="form-floating   d-flex justify-content-center">
											<button class="btn btn-correo-primary " id="buscar">Consultar movimientos</button>
										</div>
									</div>
								</div>


								<div class="col-md-3 col-6 mb-3">
									<!-- <div class="form-floating h-100 flex-column d-flex justify-content-center"> -->
									<div class="form-floating h-100 flex-column d-flex justify-content-center">
										<div class="form-floating  d-flex  justify-content-center">
											<button class="btn btn-correo-secondary btnClean" id="btnLimpia" onclick="clean();">&nbsp;Limpiar b&uacute;squeda</button>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>

			<div class="row">
				<div class="col-lg-12">
					<div class="panel panel-default">
						<div class="panel-body">
							<div class="d-flex flex-row justify-content-end">
								<p class="d-inline-flex gap-1 justify-content-end">
									<a class="btn btn-correo-link-primary" data-bs-toggle="collapse" style="font-family:'Gilroy-Semibold'" href="#collapseExample" role="button" aria-expanded="false" aria-controls="collapseExample">
										<img src="{{ asset('/mcr/img/filtros.png') }}" alt="">Filtrar
									</a>
								</p>
							</div>
						</div>
					</div>
				</div>
			</div>

			<div class="panel-body">
				<div class="form-group text-left px-0">
					<div class="col-xs-12 table-responsive alert alert-danger" id="contenedor_tabla_error" style="display:none;" ></div>
					<div class="col-xs-12 dvConsultaPagos" ></div>
				</div>
			</div>

		</div>
	</div>
</div>
@include('modals_containers',['fade' => 'fade','size' => 'modal-lg'])
@include('mcr.footer2')

@endsection