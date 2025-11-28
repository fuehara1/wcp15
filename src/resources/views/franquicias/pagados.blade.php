

@extends('mcr.menu_completo')
@section('contenido_pagina')

@php
$date = date("YmdHis")
@endphp


<script src="{{ asset('js/datelang_bootstrap.js') }}?v={{ filemtime(public_path('js/datelang_bootstrap.js')) }}"></script>
<script type="text/javascript" src="{{ asset('js/jquery.mask.js') }}?v={{ filemtime(public_path('js/jquery.mask.js')) }}"></script>
<link rel="stylesheet" href="{{ asset('mcr/css/estilos-inputs-pill.css') }}?v={{ filemtime(public_path('mcr/css/estilos-inputs-pill.css')) }}">

<script src="{{ asset('js/franquicias/pagados.js') }}?v={{ filemtime(public_path('js/franquicias/pagados.js')) }}"></script>
<script src="{{ asset('js/grid/grid.js') }}?v={{ filemtime(public_path('js/grid/grid.js')) }}"></script>
<script src="{{ asset('js/validate.js') }}?v={{ filemtime(public_path('js/validate.js')) }}"></script>
<style>
	#detalle{
		white-space: nowrap;
    overflow: hidden;
     padding-right: 28px !important;
    text-overflow: ellipsis;

	}
</style>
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
                <h6>N&deg; Cliente: {{$NRO_CLIENTE}}</h6>
            </div>
            <div class="mt-4 px-1">
                <ul class="nav nav-tabs" id="myTab" role="tablist">
                    <li class="nav-item col-xs-3" id="li_pendientes" role="presentation">
                        <a class="nav-link "  href="{{url('/franquicias/pendientes')}}" role="tab">
                            Pendientes
						</a>
                    </li>
                    <li class="nav-item col-xs-3" id="li_agados" role="presentation">
                        <button class="nav-link active" data-bs-toggle="tab" href="#agados"  role="tab">
                            Pagados
                        </button>
                    </li>
                </ul>

                <div class="row d-flex justify-content-center pt-1">
		<div class="panel panel-default">
			<div class="collapse show" id="collapseExample">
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
						<div class=" col clearfi form-group mt-3">
							<div class="row">
							 
								

								
                                <!-- <div class="col-sm-3 mb-2">
										<div class="form-group form-floating">
											<input type="text" class="form-control rounded-pill" id="tn" name="tn" placeholder="TN"  maxlength="30" >
											<label class="text-secondary" for="tn">TN</label>
										</div>
									</div> -->
                                    <div class="col-sm-3 mb-2">
									<div class="form-group form-floating">
 										<select class="form-select rounded-pill" id="servicio" name="servicio" placeholder="Servicio">
										 <option value="">Todos</option> <!-- Opci�n por defecto -->
	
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
											{{-- 	@if (strpos($servicio->Producto, 'Telegrama') === false)--}}
													<option value="{{ $servicio->Producto }}">{{ $servicio->Producto }}</option>
												{{-- @endif --}}
											@endforeach
										</select>
										<label for="floatingInput">Detalle</label>
									</div>
									</div>
									<div class="col-sm-3 mb-2">

									<div class="form-group form-floating">
										<input type="text" class="form-control rounded-pill" id="seguimiento" name="seguimiento" placeholder="seguimiento"  maxlength="30" />
										<label for="floatingInput">N&deg; de seguimiento</label>
									</div>
									</div>
									<div class="col-sm-3 mb-2">
									<div class="form-group form-floating">
									<!-- <input type="text" class="form-control rounded-pill" id="fdesde" name="fdesde" placeholder="Fecha desde"  data-date-end-date="0d" value="" maxlength="10" readonly /> -->
									<input type="text" name="fdesde" id="fdesde" class="form-control rounded-pill" data-date-end-date="0d" placeholder="Fecha Desde" value="" maxlength="10" readonly />

 										<label for="floatingInput">Fecha desde</label>
									</div>
 
								</div>

								<div class="col-sm-3 mb-2">
									<div class="form-group form-floating">
									<input type="text" name="fhasta" id="fhasta" class="form-control rounded-pill" data-date-end-date="0d" placeholder="Fecha Hasta" value="" maxlength="10" readonly />
										<!-- <input data-checkfield="true" type="text" name="fhasta" id="fhasta" class="form-control rounded-pill" value="" data-date-end-date="0d" maxlength="10"  /> -->
										<label for="floatingInput">Fecha hasta</label>
									</div>
								</div>

								<div class="col-sm-3 mb-2">
									<div class="form-group form-floating">
									<select class="form-select rounded-pill" id="estado" name="estado" placeholder="estado">
										<option value="">Todos</option>
										<option value="Disponible">Disponible</option>
										<option value="Impuesto">Impuesto</option>
										<option value="Cancelado">Cancelado</option>
										<!-- <option value="Caducado">Caducado</option> -->
										</select>
										<label for="floatingInput">Estado</label>
									</div>
								</div>
								</div>
                                    <div class="form-group">
									<!-- <div class="d-flex h-100 flex-column justify-content-center"> -->
									<div class="col-sm-12 d-flex flex-row justify-content-end">
										<button class="btn btn-correo-tertiary btnClean" id="btnLimpia" onclick="limpiar();">&nbsp;Limpiar filtro</button>
 											<button class="btn btn-correo-primary " onclick="consultar()" id="buscar">Consultar</button>
 									</div>
								</div>
 							</div>
						</div>
					</div>
				</div>
			</div>

			<div class="row">
				<div class="col-lg-12 mt-2">
					<div class="panel panel-default">
						<div class="panel-body">
							<div class="d-flex flex-row justify-content-end">
								<p class="d-inline-flex gap-1 justify-content-end">
									<a class="btn btn-correo-link-primary collapsed" data-bs-toggle="collapse" style="font-family:'Gilroy-Semibold'" href="#collapseExample" role="button" aria-expanded="true" aria-controls="collapseExample">
										<img src="{{ asset('/mcr/img/filtros.png') }}" alt="">Filtrar
									</a>
								</p>
								<div>
									<button disabled="disabled" class="btn btn-correo-primary" id="btn_armar_rotulos_franquicia"  style="margin-bottom:5px; max-width:180px; float: right;padding-left: 14px;padding-right: 14px">Generar Sello</button>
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
	</div>
 <!--  -->
 <!-- <div style="max-height: 375px; overflow: auto;"> -->

 <!-- <table  class="table table-hover mcr-table table-responsive">  
	<thead class="cabeceratabla text-center align-middle" style="position:sticky;top:0;"> 
			<th class="text-center" >Servicios</th>  -->
			<!-- <th class="text-center">Stock</th> -->
 
	<!-- </thead>
	<tbody id="tableBody"> -->
			{{-- @foreach ($pagina->items() as $franquicia) 
				<!-- <tr   class="align-middle"  data-bs-toggle="collapse" data-bs-target="#sap_{{ $franquicia->codigoSAP }}" aria-expanded="false" aria-controls="sap_{{ $franquicia->codigoSAP }}">
					 
					<td class="table-text text-center"><div>{{  $franquicia->producto }}</div></td> -->
					<!-- <td class="table-text text-center"><div>{{ $franquicia->cantidad }} </div></td> --> --}} 
				
				<!-- </tr> -->
				  <!-- <tr  class=""   >  
					<td style="border-radius: 10px;" colspan="4" > -->
                    {{-- <!-- <div class="dvConsultaEnvios_{{ $franquicia->codigoSAP }} div_consulta collapse" id="sap_{{ $franquicia->codigoSAP }}"> -->--}}
                    
                <!-- </td>
				</tr>   -->
                
                {{--@endforeach --}}
			<div id="contenedor_tabla">
				<label for="name" class="col-sm-12 control-label lblCommentPestania mx-2" style="color:#49454f;">
					Registramos tus sellos pagados. Aplicá los filtros para verlos
				</label>
                    {{-- @include('franquicias.pagados_sub_tabla') --}}

                    </div>
			
	<!-- </tbody>
</table> -->
<!-- </div> -->
                <!--  -->
            </div>
        </div>
    </div>
</div>

<?php echo $modals; ?>

 
@include('chatbot')
@include('mcr.footer2')
@include('modals_containers',['fade' => 'fade','size' => 'modal-lg'])

<style>

    .chkSelecTodosId,
	.chkradios {
		height: 18px;
		width: 18px;
	}
    .consultaEnvios  th{
	color: #191919 !important;
		font-family: "Gilroy-Semibold";
		font-size: 14px !important;
 }
 
.pagesDiv {
    text-align: center;
}

.pageNroClick {
    margin-left: 5px;
    margin-right: 5px;
    cursor: pointer;
    color: #49454F;
    font-style: normal;
}

.pageNro {
    font-weight: bold;
}

.pageNroClickActual {
    margin-left: 5px;
    margin-right: 5px;
    font-weight: bold;
    color: #152663;
    font-style: normal;
}
 

</style>

<script>
	function obtenerValues()
	{
		var elem = document.getElementsByName("chk_envios");
		var ids = "";

		for (var i = 0; i < elem.length; i++) {
			if (elem[i].checked){ ids += elem[i].getAttribute("value") + ";"; }
		}

		if (ids != "") ids = ids.substr(0,ids.length-1);
		return ids;
	}

	function armarRotuloFranquicia()
	{
		var idsenv = obtenerValues();
		var laurl= "{{ url('/') }}";

		var token="<?php echo csrf_token() ?>";

		var data = {
              ids:idsenv,
              _token:token
            };   

        alert2("Mientras procesamos tus sellos digitales, podes seguir operando con normalidad.");
	
		window.jQuery.ajax({
		type: "POST",
		url: laurl + '/generarSellos',
		data: data,
		dataType: 'text',
		success: function(result){
			imprimirRotuloFranquicia()
		},
		error: function(XMLHttpRequest, textStatus, errorThrown){
			unloading();
			on_error_session(XMLHttpRequest, textStatus, errorThrown);
		},
		dataFilter: function (data, type) { return data; }
		});
	}

	function imprimirRotuloFranquicia() 
	{
		$.ajax({
		    cache: false,
		    contentType: false,
		    type: "GET",
		    url: la_url + "/getPdfSello",
		    processData: false,
		    xhrFields: {
		        responseType: 'blob'
		    },
		    success: function (response, status, xhr) {
		        try {
		            var blob = new Blob([response], {type: 'application/pdf'});
				    var blobURL = URL.createObjectURL(blob);
					// console.log(blobURL);
				    iframe =  document.createElement('iframe');
				    document.body.appendChild(iframe);

				    iframe.style.display = 'none';
				    iframe.src = blobURL;
				    iframe.onload = function() {
				      setTimeout(function() {
				        iframe.focus();
				        iframe.contentWindow.print();
				      }, 1);
				    };

				    // window.close()
		        } catch (ex) {
		            console.log(ex);
		        }
		    },
		    error: function (err) {
		        ShowModalCargando(false);
		        console.log("Error al intentar imprimir el pdf: " + JSON.stringify(err));
		    }
		});
        }
	
	$('#btn_armar_rotulos_franquicia').on('click', function() {
        armarRotuloFranquicia();
	});
</script>

@endsection
