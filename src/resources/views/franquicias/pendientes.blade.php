@extends('mcr.menu_completo')
@section('contenido_pagina')

<style>
    .chkSelecTodosId,
	.chkradios {
		height: 18px;
		width: 18px;
	}
	th{
		font-size: 14px;
	}
	#detalle{
		white-space: nowrap;
    overflow: hidden;
     padding-right: 20px !important;
    text-overflow: ellipsis;

	}
</style>
@php
$date = date("YmdHis")
@endphp
<script src="{{ asset('js/datelang_bootstrap.js') }}"></script>
<link rel="stylesheet" href="{{ asset('mcr/css/estilos-inputs-pill.css') }}">

<script type="text/javascript" src="{{ asset('js/jquery.mask.js') }}"></script>

<script src="{{ asset("js/franquicias/pendientes.js?date=$date") }}"></script>
<script src="{{ asset('js/grid/grid.js') }}"></script>
<script src="{{ asset('js/oficio.js') }}"></script>
<div class=" container-fluid bg-correo-very-ligth-grey px-5">
    <div>
        {{ csrf_field() }}
    </div>
    <div class="row justify-content-center ">
        <div class="col-12 mx-5 ">
            <div>
			<h3 class="fw-semibold mt-3">Punto Correo</h3>
			<!-- <h3 class="fw-semibold mt-3">Franquicias</h3> -->
            </div>
			<div class="pt-2">
            <h5 class="gilroy-medium mb-0">{{$RAZON_SOCIAL}}</h5>
            <div class="col-md-12" style="font-size: 18px;">
                <h6>N° Cliente: {{$NRO_CLIENTE}}</h6>
            </div>
        </div>
               <div class="mt-4 px-1">
                <ul class="nav nav-tabs" id="myTab" role="tablist">
                    <li class="nav-item col-xs-3" id="li_pendientes" role="presentation">
                        <button class="nav-link active" data-bs-toggle="tab" href="#pendientes" id="destino" role="tab">
                            Pendientes
                        </button>
                    </li>
					<li class="nav-item col-xs-3" id="li_pagados" role="presentation">
                        <a class="nav-link "  href="{{url('/franquicias/pagados')}}"  role="tab">
                            Pagados
						</a>
                    </li>
                </ul>

				<!-- nuevo -->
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
<div class="row d-flex justify-content-center pt-1">
		<div class="panel panel-default mb-1">
			<div class="collapse" id="collapseExample">
				<div class="panel-body">
					<div class="row mx-1">
						<div id="exTab1">
						</div>
						<div class=" col clearfix  form-group mt-3">
							<div class="row">
                                    <div class="col-sm-3 mb-2">
									<div class="form-group form-floating">
 										<select class="form-select rounded-pill" id="servicio" name="servicio" placeholder="servicio">
										<option value="">Todos</option> <!-- Opción por defecto -->
	
										@foreach ($franquiciasDesc as $franquiciasDesc => $subcoleccion)
											{{--@if ($franquiciasDesc != "Telegrafico")--}}
												<option value="{{ $franquiciasDesc }}">{{ $franquiciasDesc }}</option>
											{{--@endif--}}
											@endforeach
										</select>

										<label for="floatingInput">Servicio</label>
										
									</div>
									</div>
								 
									<div class="col-sm-3 mb-2">

									<div class="form-group form-floating">
										<!-- <input type="text" class="form-control rounded-pill" id="detalle" name="detalle" placeholder="detalle"  maxlength="30" /> -->
										<select class="form-select rounded-pill" id="detalle" name="detalle" placeholder="Detalle">
										<option value="">Todos</option>  
	
										 	@foreach ($franquicias as $servicio)
												{{--@if (strpos($servicio->Producto, 'Telegrama') === false)--}}
													<option value="{{ $servicio->Producto }}">{{ $servicio->Producto }}</option>
												{{--@endif--}}
											@endforeach	 
										</select>
										<label for="floatingInput">Detalle</label>
									</div>
									</div>

									<!-- <div class="col-sm-3 mb-2">
									<div class="form-group form-floating">
									<input type="text" class="form-control rounded-pill" id="fdesde" name="fdesde" placeholder="Fecha desde"  data-date-end-date="0d" value="" maxlength="10" readonly />

 										<label for="floatingInput">Fecha desde</label>
									</div>
 
								</div>

								<div class="col-sm-3 mb-2">
									<div class="form-group form-floating">
									<input type="text" name="fhasta" id="fhasta" class="form-control rounded-pill" data-date-end-date="0d" placeholder="Fecha Hasta" value="" maxlength="10" readonly />
 										<label for="floatingInput">Fecha hasta</label>
									</div>
								</div> -->
								</div>
                                    <div class="form-group">
									<!-- <div class="d-flex h-100 flex-column justify-content-center"> -->
									<div class="col-sm-12 d-flex flex-row justify-content-end">
										<button class="btn btn-correo-tertiary btnClean" id="btnLimpia" onclick="limpiar();">&nbsp;Limpiar filtro</button> <!-- b&uacute;squeda -->
 											<button class="btn btn-correo-primary " onclick="consultar()" id="buscar">Consultar</button>
 									</div>
								</div>
 							</div>
						</div>
					</div>
				</div>
			</div>

			<div class="row">
				<div class="col-lg-12">
					<div class="panel panel-default mb-1">
						<div class="panel-body">
							<div class="d-flex flex-row justify-content-end">
								<p class="d-inline-flex gap-1 justify-content-end">
									<a class="btn btn-correo-link-primary" data-bs-toggle="collapse" style="font-family:'Gilroy-Semibold'" href="#collapseExample" role="button" aria-expanded="false" aria-controls="collapseExample">
										<img src="{{ asset('/mcr/img/filtros.png') }}" alt="">Filtrar
									</a>
								</p>

							<div>
							@if (count($franquicias_pendientes) > 0)
				<form action="" method="GET" id="frmpedido">
					{{ csrf_field() }}
					{{-- {{ method_field('checkout') }} --}}
					@permission('pedidos')
					<button type="button" onclick="sendCotizacion()" class="btn btn-correo-primary"
							id="btnpedido">
						Cotizar
					</button>
					@endpermission
				</form>
			@endif
							</div>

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
		<div id="contenedor_tabla">
			@include('franquicias.franquicias_pendientes_tabla') 

		</div>

            </div>
        </div>
    </div>
</div>
<form action="{{ url('franquicias/checkout') }}" method="POST" id="formFranquiciasCotizar" class="form-horizontal" onsubmit="return false;" >
    {{ csrf_field() }}
    <input type="hidden" class="id_franquicias" id="id_franquicias" name="id_franquicias" value="" >
</form>


@include('chatbot')
@include('mcr.footer2')
@include('modals_containers',['fade' => 'fade','size' => 'modal-lg'])
@endsection


@section('js')

<script>
    	document.addEventListener('DOMContentLoaded', function() {
		console.log("DOMContentLoaded");

		// // Inicializa el estado oculto al iniciar la página
		// document.querySelectorAll('.form-select').forEach(function(select) {
		// 	console.log("Calling handleSelectChange for initialization");
		// 	handleSelectChange(select);
		// });

		// // Agrega un event listener para el evento onchange de los selects
		// document.querySelectorAll('.hide-label-on-empty').forEach(function(select) {
		// 	select.addEventListener('change', function() {
		// 		console.log("Change event detected");
		// 		handleSelectChange(select);
		// 	});
		// });



		$('#servicio').on('change', function() {
        var parentId = $(this).val();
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
    });
	});

	// function handleSelectChange(select) {
	// 	var label = select.nextElementSibling; // Encuentra el siguiente elemento, que es el label

	// 	// Verifica si la opción seleccionada tiene un valor diferente a ""
	// 	if (select.value !== "") {
	// 		// Oculta el label si la opción seleccionada tiene un valor diferente a ""
	// 		label.style.display = 'block';
	// 	} else {

	// 		// Muestra el label si la opción seleccionada tiene el valor ""
	// 		label.style.display = 'none';
	// 	}
	// }

	var eltoken = "{{ csrf_token() }}";
	var laurl = "{{ url('/') }}";

	$('#btnpedido').attr('disabled', true);

	$("#showDeleteModal").on('hide.bs.modal', function() {
		handleBtnState(false);
	});

	$(".chkradios").change(function() {

		if ($(this).prop('checked') == true) {
			$('#btnpedido').attr('disabled', true);
			$(".chkSelecTodosId").prop('checked', true);
			handleBtnState(true);
		} else {
			$(".chkSelecTodosId").prop('checked', false);
			handleBtnState(false);
		}
	});

	const handleCheckState = (value) => {
		let parent = $(value).attr('padre');

		if ($('input:checkbox[padre="' + parent + '"]').length == $('input:checkbox[padre="' + parent + '"]:checked').length)
			$('#' + parent).prop('checked', true);
		else
			$('#' + parent).prop('checked', false);

		if ($(value).prop('checked') == true)
			handleBtnState(true);
		else {
			//at least one is selected
			if ($('input:checkbox[padre="' + parent + '"]:checked').length > 0)
				handleBtnState(true);
			else
				handleBtnState(false);
		}
	}

	const handleBtnState = (enabled) => {
		if (enabled) {
			// enabled btn cotizar, show btn delete
			$('#btnpedido').attr('disabled', false);
			$('#btnDeleteAll').removeClass('d-none');
		} else {
			$('#btnpedido').attr('disabled', true);
			$('#btnDeleteAll').addClass('d-none');
		}

		if ($('input:checkbox[padre="check_padre"]:checked').length > 1) {
			// $('#btnpedido').attr('disabled', true);
			console.log('Sólo puede cotizar un oficio a la vez.')
			$("#small-grilla-errors").append("<br>Sólo puede cotizar un oficio a la vez.");
		} else {
			$("#small-grilla-errors").html(' ');
		}
	}

	const enviarpedido = () => {
		if (obtenerIds() != "" && obtenerCantidadIds() == 1) {
			setTimeout(function() {
				$("#id_envios").val(obtenerIds());
				document.getElementById("formEnvioCotizar").submit();
				loading();
			}, 500);
		}
	}

	const getMatSaps = () => {
		var checkboxes = document.querySelectorAll('.franquiciasCheck');
    	var checkboxesMarcados = [];

		// Iterar sobre cada checkbox
		checkboxes.forEach(function(checkbox) {
			if (checkbox.checked) {
				checkboxesMarcados.push(checkbox.id);
		}})
		console.log(checkboxesMarcados)
		return checkboxesMarcados;
	}

	const deleteFranquicias = () => {
		let checkboxesMarcados = getMatSaps();
 
		$.ajax({
			url: la_url + '/franquicias/pendientes/eliminar',
			type: "POST",
			data: {checkboxesMarcados: checkboxesMarcados},
 			headers: {
				'x-csrf-token': el_token
			},
			success: function( result ) {
				var mensaje = "";
				if (result == undefined || result.msg == undefined)
					mensaje = "Hubo un error, intentalo nuevamente.";
				else
					mensaje = result.msg;

				if (result.error == 1)
					alert2(mensaje);
				else{
					$('.alertDelete').removeClass('d-none');
					setTimeout(function () {
						reload('pendientes');
					}, 500);
				}

			},
			error: function(XMLHttpRequest, textStatus, errorThrown){
				on_error_session(XMLHttpRequest, textStatus, errorThrown);
			},
			dataFilter: function (data, type) { return data; }
		});
	}

	function reload(_destino){
		if (_destino == undefined) _destino = templateurl;
		window.location.href = _destino;
	}

	const sendCotizacion = () => {
		let matSaps = getMatSaps();

		$.ajax({
			url: la_url + '/misEnviosConsultaActivado',
			type: "POST",
			dataType: 'json',
			headers: {
				'x-csrf-token': el_token
			},
			success: function(result){
				if(result.verificar==1){
					loading();
					setTimeout(function(){
						console.log("Enviando a cotizar...")
						console.log("mat saps: ", getMatSaps())
						$("#id_franquicias").val(getMatSaps());
						document.getElementById("formFranquiciasCotizar").submit();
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

	
function consultar(omitirFechas,porden){

if (omitirFechas == undefined){
 
}
 

// if(omitirFechas !== true){
//     mostrarMsgError('#fdesde','#fhasta')
// }

// loading()

var poststr = "";
var filtros = "";
 console.log("la url y el token: ", la_url, el_token)

poststr = {
    detalle: $('#detalle').val() ? $('#detalle').val() : null,
    servicio: $('#servicio').val() ? $('#servicio').val() : null,
	 fechaDesde: $('#fdesde').val() ? $('#fdesde').val() : null,
	 fechaHasta: $('#fhasta').val() ? $('#fhasta').val() : null,
 	}
$("#contenedor_tabla_error").hide();
console.log($('#servicio').val() ? $('#servicio').val() : null)
window.jQuery.ajax({
	type: "POST",
	url: la_url + '/franquicias/pendientes',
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




</script>
@endsection