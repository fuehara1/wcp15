@extends('mcr.menu_completo')

@section('contenido_pagina')

<script src="{{ asset('js/envios.js') }}"></script>
<script src="{{ asset('js/pager.js') }}"></script>
<script src="{{ asset('js/datelang_bootstrap.js') }}"></script>
<script src="{{ asset('js/envios/operaciones.js') }}"></script>
<script src="js/envios/cookies.js"></script>
<link rel="stylesheet" href="{{ asset('css/envios/operaciones.css') }}" type="text/css" media="all" />
<link rel="stylesheet" href="{{ asset('css/alineacion.css') }}" type="text/css" media="all" />
<link rel="stylesheet" href="{{ asset('mcr/css/estilos-inputs-pill.css') }}">

<!-- <style>


.footer2{
	position: fixed;
	width: calc(100% - 6em);
	bottom: 0;
	margin-top: 3em;
	overflow: auto;

}



@media screen and (max-width:767px) {

.footer2
	{
	width: 100%;
	}
} 

</style> -->

<style>
	.tamanioConfirmar{
		width: 50px !important;
	}
	input[type="checkbox"] {
	  cursor: pointer;
	}
</style>
<script>
 
	var dashenviostokn = '<?php echo csrf_token() ?>';
	var dashurl = "{{ url('/') }}";
	var pag = "0";
	var sortc = "FECHA_CREACION";
	var sortr = "1";
	var templateurl = "listadooperaciones";
	var eltoken = "<?php echo csrf_token() ?>";
	var laurl = "{{ url('/') }}";

	function cancelar_pickup(id_pedido, cliente, numero_oferta, fechaProximoPickup, materialSAPPickUp) {
		console.log("cancelar_pickup", id_pedido, cliente, numero_oferta, fechaProximoPickup, materialSAPPickUp);
		$('#modal-content').addClass('modal-md');

		

		confirm2("&iquest;Est&aacute;s seguro que dese&aacute;s cancelar el pickup?", "cancelar_pickup2('" + id_pedido + "','" + cliente + "','" + numero_oferta + "','" + fechaProximoPickup + "','" + materialSAPPickUp + "');");
		$('#modal-content').removeClass('modal-md');


	}

	function cancelar_pickup2(id_pedido, cliente, numero_oferta, fechaProximoPickup, materialSAPPickUp) {
		// var poststr = '_token=' + eltoken;
		// if (elid != undefined)
		// 	poststr += '&ids=' + elid;
		// else
		// 	poststr += '&ids=' + obtenerIds();

		var data = {
			id_pedido: id_pedido,
			cliente: cliente,
			numero_oferta: numero_oferta,
			fechaProximoPickup: fechaProximoPickup,
			materialSAPPickUp: materialSAPPickUp,
			_token: eltoken
		};

		// loading();
		//console.log(id_pedido, cliente, numero_oferta, fechaProximoPickup, materialSAPPickUp);
		//return;

		//console.log(data);
		//return;

		window.jQuery.ajax({
			type: "POST",
			url: laurl + '/cancelar_pickup',
			data: data,
			dataType: 'json',
			success: function(result) {
				unloading();
				//console.log("success: ", result, result.error, result.msg, result == undefined, result.msg == undefined);
				var mensaje = "";
				if (result == undefined || result.msg == undefined)
					mensaje = "Hubo un error, intentalo nuevamente.";
				else
					mensaje = result.msg;

				if (result.error == 1) {
					alert2(mensaje);
				} else {
					alert2(mensaje, "location.reload();");
					console.log('aca recargar');
				}
			},
			error: function(XMLHttpRequest, textStatus, errorThrown) {
				unloading();
				on_error_session(XMLHttpRequest, textStatus, errorThrown);
			},
			dataFilter: function(data, type) {
				return data;
			}
		});
	}
</script>
<?php
      /**********si no tiene datos fact entonces es usuario recientemnte registrado x lo que no muestra el resto de los accesos para forzar a que cargue datos adic.***********************/
    $esPadre = \App\Http\Controllers\comunesController::esUsuarioPadreSt();

?>
<!-- style="display: flex; min-height: 100%;flex-direction: column;"  -->
<div class="minHContainer container-fluid bg-correo-very-light-grey px-5 envio">
	<div class="row justify-content-center">
		<div style="col-12 mx-5 ">
			<div>
				<h3 class="fw-semibold mt-3"><!--span class="glyphicon glyphicon-briefcase fa-fw" style="font-size:2em;vertical-align:middle;color:#aaa"></span-->Mis Envios</h3>
			</div>
			<div class="mt-4">
				<ul class="nav nav-tabs" id="myTab" role="tablist">
					@permission('envios')
					<li class="nav-item col-xs-3">
						<a class="nav-link" href="{{url('/mis-envios')}}">
							Pendientes
						</a>
					</li>
					@endpermission

					<li class="nav-item col-xs-3" id="li_pendientes" role="presentation">
						<button class="nav-link active" data-bs-toggle="tab" href="#pendientes" id="destino" role="tab">
							Pagados
						</button>
					</li>
					<!-- <li class="nav-item col-xs-3" >
						<a class="nav-link" href="{{url('/listadoconsultas')}}" >
							Consulta
						</a>
					</li> -->
					@permission('envios_childs')
					<?php
					if ($esPadre){
					?>
					<li class="nav-item col-xs-3">
						<a class="nav-link" href="{{url('/listadochilds')}}">
						Env&iacute;os de usuario 
						</a>
					</li>
					<?php
					}
					?>
					@endpermission	
				</ul>
				<div class="tab-content clearfix" id="myTabContent">
					<div id="pendientes" class=" tab-pane fade show active" role="tabpane5">
						<!-- Panel filtros  -->
						<div class="panel panel-default row mb-1">
							<div class="panel-body ">
								<div class="collapse" id="collapseExample">
									<div class="row row-div " id="row_1">
										<div class="col-lg-6" id="row_2_col_1"></div>
										<div class="col-lg-6" id="row_2_col_2"></div>
									</div>
									<div id="inputsFiltrosTxt"></div>
									<div id="inputsFiltros">
										<div class="">
											<div class="form-group row margin-grupo-campos pt-3">
	
												<div class="col-sm-3 mb-2">
													<div class="form-group form-floating">
														<input type="text" class="form-control rounded-pill" id="tn" name="tn" placeholder="TN"  maxlength="30" >
														<label   for="tn">TN</label>
													</div>
												</div>
	
												<div class="col-sm-3 mb-2">
													<div class="form-group form-floating">
														<input type="text" class="form-control rounded-pill" id="destino_nombre" name="destino_nombre" placeholder="Destinatario"  maxlength="40" >
														<label   for="destino_nombre">Destinatario</label>
													</div>
												</div>
	
												<div class="col-sm-3 mb-2">
													<div class="form-group form-floating">
														<input type="text" class="form-control rounded-pill" id="fdesde" name="fdesde" placeholder="Fecha desde"  data-date-end-date="0d"  maxlength="10" >
														<label   for="fdesde">Fecha desde</label>
													</div>
												</div>
	
												<div class="col-sm-3 mb-2">
													<div class="form-group form-floating">
														<input type="text" class="form-control rounded-pill" id="fhasta" name="fhasta" placeholder="Fecha hasta"  data-date-end-date="0d"  maxlength="10" >
														<label   for="fhasta">Fecha hasta</label>
													</div>
												</div>
	
												<div class="col-sm-3 mb-2">
													<div class="form-group form-floating" >
														<select class="form-select rounded-pill" name="origen_provincia" id="envio-origen-provincia"  required>
															<option value="" >Todas...</option>
															@foreach ($provincias as $provincia)
															<option value="{{ $provincia['codigo'] }}"  >{{ $provincia['nombre'] }}</option>
															@endforeach
														</select>
														<label   for="envio-origen-provincia">Provincia de origen</label>   
													</div>
												</div>
	
												<div class="col-sm-3 mb-2">
													<div class="form-group form-floating" >
														<select class="form-select rounded-pill" name="origen_sucursal" id="envio-origen-sucursal" >     
															<option value="" selected="selected">Seleccionar ...</option>
														</select>
														<label   for="envio-origen-sucursal">Sucursal de origen</label>   
													</div>
												</div>
	
												<div class="col-sm-3 mb-2">
													<div class="form-group form-floating" >
														<select class="form-select rounded-pill" name="destino_provincia" id="envio-destino-provincia"  required>
															<option value="" >Todas...</option>
															@foreach ($provincias as $provincia)
															<option value="{{ $provincia['codigo'] }}"  >{{ $provincia['nombre'] }}</option>
															@endforeach
														</select>
														<label   for="envio-destino-provincia">Provincia de destino</label>   
													</div>
												</div>
	
												<div class="col-sm-3 mb-2">
													<div class="form-group form-floating ">
														<select class="form-select rounded-pill" name="destino_sucursal" id="envio-destino-sucursal">     
															<option value="" selected="selected">Seleccionar ...</option>
														</select>
														<label   for="envio-destino-sucursal">Sucursal de destino</label>   
													</div>
												</div>
											</div>
											<div class="form-group">
												<div class="col-sm-12">
													<button style="float:right;" class="btn btn-correo-primary" id="btnConsulta" onclick="consultar(undefined,undefined,undefined,{{$dias_desde_a_mostrar_comprobantes}});" ><!--svg class="icono_svg" style="font-size:1.3em"><use xlink:href="#icono-buscar-paquete"></use></svg--> Consultar</button>
													<button style="float:right;margin-right:10px;" class="btn btn-correo-tertiary" id="btnLimpiarCampos" onclick="limpiar();" ><!--i class="fa fa-btn fa fa-caret-left"></i-->&nbsp;Limpiar filtro</button>
													<!-- donde iba el boton nueva busqueda antes ¿? -->
												</div>
											</div>
										</div>
										
									</div>
									<button style="float:right;" class="btn btn-correo-primary" id="btnLimpia" onclick="nuevabusqueda();" ><!--i class="fa fa-btn fa fa-caret-left"></i-->&nbsp;Nueva b&uacute;squeda</button>

								</div>
							</div>
						</div>

						<!-- panel aviso -->
						<!-- <div class="row">
							<div class="col-lg-12">
								<div class="panel panel-default">
									<div class="panel-heading">
										<i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
										Aviso Importante
									</div>
									<div class="panel-body">
										<div class="table-responsive">
											Si llegaras a encontrar dificultades para imprimir los rótulos de tus envíos, no te preocupes porque podés ir a <a href="{{route('envio')}}">"Nuevo envío"</a> y al final de la página tenés la opción de confirmar tus operaciones <b>(sin costo adicional)</b> para que puedas imprimir los rótulos sin inconvenientes!
										</div>
									</div>
								</div>
							</div>
						</div> -->

						<!-- Bootstrap Boilerplate... -->
						<div class="row">
							<div class="col-lg-12">
								<!-- Current Envios -->
								<div class="panel panel-default">
									{{-- <div class="panel-heading">
										Env&iacute;os del usuario
									</div> --}}
									<div class="panel-body">
									<div class="d-flex flex-row justify-content-end">
											<p class="d-inline-flex gap-1 justify-content-end">
												<a class="btn btn-correo-link-primary" data-bs-toggle="collapse" style="font-family:'Gilroy-Semibold'" href="#collapseExample" role="button" aria-expanded="false" aria-controls="collapseExample">
													<img src="{{ asset('/mcr/img/filtros.png') }}" alt="">
													<!-- Filtros -->
													Filtrar
												</a>
											</p>
											<div>
												<button disabled="disabled" class="btn btn-correo-primary" id="btn_armar_rotulos" onclick="armar_rotulos();" style="margin-bottom:5px; max-width:180px; float: right;padding-left: 14px;padding-right: 14px">Generar Rótulos</button>
											</div>
									</div>
										<div class="table-responsive" id="contenedor_tabla" ></div>
									</div>
								</div>
					
								@include('envio.gestion.pickups')
							</div>
							<div class="col-lg-12 text-center">
								<!--<button class="btn btn-correo-tertiary" id="btnGoBack" onclick="goto('{{ url('/') }}/message-home');">
									i class='fa fa-tachometer fa-tachometer'></i><i class='fa fa-angle-left fa-fw'></i{{ $gobacktxt }}</a>
								</button><br/><br/>-->
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
									
<form id="formRotulo" target="_blank" method="post" action="{{ url('/') }}/getrotulo" >
{{ csrf_field() }}												
<input type="hidden" name="id" id="idRotulo" value="" />
</form>
<?php echo $modals; ?>
@include('chatbot')
<!-- <div id='fCla'class='justify-content-end'> -->
	@include('mcr.footer2')
<!-- </div> -->
@include('modals_containers',['fade' => 'fade','size' => 'modal-lg'])


@endsection


    
