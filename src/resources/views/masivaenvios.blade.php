@extends('mcr.menu_completo')

@section('contenido_pagina')

<script>
	//var divMostrarArchivo = document.getElementById('mostraArchivo');
	
	$(document).ready(function() {
		let divMostrarArchivo = document.getElementById('mostraArchivo');

	$('#btnsubir').on('change',function(){
		var seleccion = $(this).val().split('\\').pop();
		console.log('Has seleccionado: ' + seleccion);
		$('#fileName').text(seleccion);
		divMostrarArchivo.style.display = 'flex';

		// var seleccionT = $(this).val('');
		// console.log('Has seleccionado: ' + seleccionT);

	});

});

function eliminarArchivo(){
	let divMostrarArchivo = document.getElementById('mostraArchivo');

		event.preventDefault();
		$('#fileName').text('');
		$('#btnsubir').val('');
		divMostrarArchivo.style.display = 'none';
	}
</script>
<div>
  <!-- Este es el encabezado del colapsable -->


  <!-- Contenido del colapsable -->
  <div class="collapse" id="miColapsable">
    <div class="card card-body">
      Contenido del colapsable
    </div>
  </div>
</div>
<div class="container-fluid bg-correo-very-light-grey" style="min-height:100vh">
	<div id="prin" class="row justify-content-start">
    <div class="col-12 col-md-6 px-1 px-5 carga">
			<div>
				<h3 class="mt-3">Nuevo envío | Paqueteria</h3>
			</div>
			<div id="claEn" class="">
				<div class="mt-4">
					<div class="col-12 col-md-4 row justify-content-start ms-0 ms-md-1" style="border-bottom: 3px solid #FFCE00;">
						<!--button id="envioIndividual" class="btn-ne-n col-6 ">Individual</button-->
						<a href="{{ url('/envioCla') }}" class="btn-ne-n col-6 ">Individual</a>
						<button id="envioMasivo" class="btn-ne  col-6">Masivo</button>
					</div>
				</div>
			</div>

            <!-- envios masivos  -->
            <div id="em" class="pt-4 tipoFuenteGeneral">
            	
            	@if($MSG != '')
	            	<div class="alert alert-success" role="alert">
						<?php echo $MSG; ?>
					</div>
					<div class="alert alert-danger" role="alert">
						<?php echo $MSG; ?>
					</div>
					<br/>
				@endif

				@if (session('status'))
				<div class="alert alert-success" role="alert">
					{{ session('status') }}
				</div>
				@endif
				@if (session('warning'))
					<div class="alert alert-warning">
						{{ session('warning') }}
					</div>
				@endif
					
            	<div class="espacio col-12 mb-3">
                    <h5 class="fw-semibold">Cargá tu envío en 2 pasos</h5>
                </div>
				<br/>

                <div class="espacio">
                    <h6 class="mb-3"><strong>Paso 1 - Descargá la plantilla e ingresa tus envíos.</strong></h6>
                    <div class="mb-1">
                        <a style="color: #0E2889;" href="{{ asset('/files/Plantilla_Carga_Masiva.csv') }}" target="_blank" class="fuente-em text-decoration-none"><img class="download-img-em me-1" src="{{ asset('mcr/img/download.png') }}" alt=""> Plantilla de datos</a>
                    </div>
                    <div class="mb-1">
                        <a style="color: #0E2889;" style="color:#5C6892;" href="{{ asset('/files/codigos_sucursales_y_provincias_MiCorreo.xlsx') }}" target="_blank" class="fuente-em text-decoration-none"><img class="download-img-em me-1" src="{{ asset('mcr/img/download.png') }}" alt=""> Códigos de provincias y sucursales </a>
                        <small class="text-muted ms-2"> Última actualización: 06/07/23</small>
                    </div>
                    <div style="color:red;" class="mb-1">
                        <a style="color: #0E2889;" href="{{ asset('/files/carga_masiva_ejemplos_e_instrucciones.xlsx') }}" target="_blank" class="fuente-em text-decoration-none"><img class="download-img-em me-1" src="{{ asset('mcr/img/download.png') }}" alt=""> Instructivo y ejemplo de carga de datos</a>
                    </div>
                </div>
            </div>

			<br/>
			<br/>

            <!-- FORM VIEJO -->
			<!-- <a href="" type="button"  class="btn btn-correo-secondary" id="btnsubir2" onclick="document.getElementById('btnsubir').click();return false;">Seleccioná el archivo con tus envíos ingresados</a> -->
            <form action="{{ URL::to('importExcel') }}" class="form-horizontal" method="post" enctype="multipart/form-data">
					<div class="dvSteps" ><!--div class="pasos" style=""><img src="{{ url('/') }}/img/paso2.png"></div-->
					<strong>Paso 2 - Si ya ingreaste los envíos en la plantilla, subí el archivo a nuestra web para iniciar la carga masiva.</strong> <span class="spSteps" > </span><br/>
							<br/>
							<a href="" type="button"  class="btn btn-correo-secondary" onclick="document.getElementById('btnsubir').click();return false;" id="btnsubir2" >Subir</a>
							<input type="file" class="btn btn-success" style="display: none;"  name="import_file" id="btnsubir" />
						    <div id="mostraArchivo" style="margin-top: 1rem;display: none;">
								<p style="font-style: italic;color: #0E2889;margin:0 1rem 0 0;" id="fileName"> </p><a style="color:black; text-decoration:none" href="javascript:void(0);"  onclick="eliminarArchivo()"> Eliminar </a>
							</div>

						</div>
					<br/>
					<br/>
					<div class="dvSteps" ><!--div class="pasos" style=""><img src="{{ url('/') }}/img/paso3.png"></div-->
					<strong>Paso 3 - Seleccion&aacute; la provincia y sucursal de origen.</strong> <span class="spSteps" ></span><br/>
							<div class="row row-div dvsep" id="row_4"><div class="col-lg-6" id="row_2_col_1"></div><div class="col-lg-6" id="row_2_col_2"></div></div>
							<div class="form-group">
								<label for="origen" class="col-sm-2 control-label v-alineacion fw-semibold">Provincia<span class="spReq" >*</span></label>
								<div class="col-sm-6 v-alineacion form-floating" id="contenedor-combo-provincia-modal" >
									<select title="Eleg&iacute; la provincia y luego la sucursal de la misma desde donde envi&aacute;s" onchange="cambiarProvinciaModal();" name="origen_provincia" id="envio-origenmodal-provincia" class="form-control " required>
										<option value="" selected >Seleccionar...</option>
										@foreach ($provincias as $provincia)	
										<option value='{{ $provincia['codigo'] }}'  >{{ $provincia['nombre'] }}</option>
										@endforeach
									</select>
									<label for="floatingInput">Provincia</label>

								</div>
							</div>	
							<div class="row row-div dvsep" id="row_4"><div class="col-lg-6" id="row_2_col_1"></div><div class="col-lg-6" id="row_2_col_2"></div></div>
							<div class="form-group">
							<label for="origen" class="col-sm-2 control-label v-alineacion form-floating fw-semibold">Sucursal<span class="spReq" >*</span></label>
								<div class="col-sm-6 v-alineacion form-floating" id="contenedor-combo-sucursal-modal" >
									<select id="envio-origenmodal-sucursal" name="origen_sucu" class="form-control" required ><option value="" >Seleccionar...</option></select>
									<label for="floatingInput">Sucursal</label>

								</div>
							</div>
						
							{{ csrf_field() }}
							<!-- <div style="line-height:70px;text-align:center" >
								<button class="btn btn-success *btniniciar" style="display:none;" id="btnok" >Subir e iniciar carga masiva</button>
								<a href="" style="margin-left: 35px;" style="display:none;" type="button" class="btn btn-success" id="btnok2" onclick="document.getElementById('btnok').click();return false;">Subir e iniciar carga masiva</a>
							</div> -->

							<div class="col-12 row justify-content-center pt-4">
                    <div class="col-3 col-md-6 text-start pt-1 ">
                        <!--button id="cancel" class="btn-ne-c fw-semibold">Cancelar</button-->
                        <a href="{{ url('/message-home') }}" class="btn-ne-c fw-semibold">Cancelar</a>
                    </div>
                    <div class="col-9 col-md-6 text-end ">
                        <!-- <button id="prev" class="btn-atras-ne fw-semibold  d-none">Atrás</button> -->
                        <!-- <button id='next' class="btn-ne-s fw-semibold">Siguiente</button> -->
						<button class="btn btn-success *btniniciar" style="display:none;" id="btnok" >Siguiente</button>
						<a href="" class="btn-ne-s fw-semibold" style="margin-left: 35px;" style="display:none;" type="button" class="btn btn-success" id="btnok2" onclick="document.getElementById('btnok').click();return false;">Siguiente</a>

                    </div>
                </div>
					</div>
				</form>
		
				{{-- <div class='dv-comment'>
					<div class="sub-dv-comment-c" >
						<span class="spAclaracion" >A tener en cuenta para la carga masiva:</span>
					</div>
					<div class="sub-dv-comment-l" >
						<span class="spAclaracionDetalle" >
						@include('masiva_comentarios')
						</span>
					</div>
				</div> --}}


				
        </div>

        
        <!--  resumen envio masivo  -->
        <!-- <div class="col-12 col-md-6"> -->

		    <!--  resumnen -->
			<!-- <div class="col-12 p-0 p-md-5 resumen">
            <div class="row justify-content-center">
                <div id='infoRe' class="col-10"> -->
                    <!--form action="#" id="formPago" name="formPago"-->
                    <!-- <div class="border border-white bg-white p-5">
                        <div class="mb-3">
                            <h4>Resumen envio masivo</h4> -->
                        <!-- </div> -->
                        <!-- resumen origen  -->
                        <!-- <div class="row justify-content-center mb-3">
                            <div class="col-8">
                                <span class="fw-semibold">Origen</span>
                            </div>
                            <div class="col-3 text-end">
                                <small id="ediOri" class="editable">Editar</small>
                            </div>
                            <div class="col-1">
                                <i id="mosOri" class="bi bi-chevron-down"></i>
                            </div>
                        </div>

                        <div id="mosOri2" class="row justify-content-center mb-5 ediOri mosOri">
                            <div class="input-group input-group-sm mb-3">
                                <label for="narz" class="col-12 "><small class="text-muted">Nombre y apellido / Razón social</small></label>
                                <span id="narzL" class="text-muted">Origen nombre</span>
                                <input type="hidden" id="narz" name="narz" class="col-12 form-control" value="Origen nombre" disabled>
                            </div>
                            <div class="input-group input-group-sm">
                                <label for="dire" class="col-12"><small class="text-muted">Dirección</small></label>
                                <span id="direL" class="text-muted">Direccion completa</span>
                                <input type="hidden" id="dire" name="dire" class="col-12 form-control" value="Direccion completa" disabled>
                            </div>
                        </div>
                    // resumen medidas 
                        <div class="row justify-content-center mb-3">
                            <div class="col-8">
                                <span class="fw-semibold">Carga de datos</span>
                            </div>
                            <div class="col-3 text-end">
                                <small id="ediPaq" class="editable">Editar</small>
                            </div>
                            <div class="col-1">
                                <i id="mosPaq" class="bi bi-chevron-up"></i>
                            </div>
                        </div>

                        <div id="mosPaq2" class="row justify-content-start mb-5 ediPaq d-none mosPaq">
                            <div class="col-4">
                                <div class="input-group input-group-sm mb-3">
                                    <label for="medi" class="col-12 "><small class="text-muted">Medidas</small></label>
                                    <span id="mediL" class="text-muted">-</span>
                                    <input type="hidden" id="medi" name="medi" class="col-12 form-control" value="">
                                </div>
                            </div>

                            <div class="col-4">
                                <div class="input-group input-group-sm">
                                    <label for="pesoT" class="col-12"><small class="text-muted">Peso</small></label>
                                    <span id="pesoTotalL" class="text-muted">-</span>
                                    <input type="hidden" id="pesoTotal" name="pesoTotal" class="col-12 form-control" value="">
                                </div>
                            </div>

                            <div class="col-4">
                                <div class="input-group input-group-sm">
                                    <label for="valor" class="col-12"><small class="text-muted">Valor</small></label>
                                    <span id="valorL" class="text-muted">-</span>
                                    <input type="hidden" id="valor" name="valor" class="col-12 form-control" value="">
                                </div>
                            </div>
                        </div> -->

                        <!--  resumen Destino  -->
                        <!-- <div class="row justify-content-center mb-3">
                            <div class="col-8">
                                <span class="fw-semibold">Destino</span>
                            </div>
                            <div class="col-3 text-end">
                                <small id="ediDes" class="editable">Editar</small>
                            </div>
                            <div class="col-1">
                                <i id="mosDes" class="bi bi-chevron-up"></i>
                            </div>
                        </div>

                        <div id="mosDes2" class="row justify-content-start mb-5 d-none">
                            <small id="DN" class=" text-muted">-</small>
                            <input type="hidden" id="rsDestino" value="">
                            <small id="DU" class=" text-muted">-</small>
                        </div> 
                       </div>
                    form
                     <form id="formPagar" name="formPagar" action="{{ url('/misEnviosCheckout') }}" method="post">
                    {{-- <form id="formPagar" name="formPagar"  method="post" onsubmit="return false;" >--}}
                        {{ csrf_field() }}
                        <input type="hidden" id="id_envios" name="id_envios" value="">
                        <button type="button" id="pagar" class="col-12 fw-semibold btn-pagar-d" onclick="formPago()" disabled>Pagar</button>
                    </form>

                </div>
            </div>

        </div>
                -->
		

		{{--<div class=' dv-comment px-1 px-md-5 mt-5 '>
					<div class="sub-dv-comment-c text-center mb-4" >
						<span class="spAclaracion" >A tener en cuenta para la carga masiva:</span>
					</div>
					<div class="card card-body sub-dv-comment-l" >
						<span class="spAclaracionDetalle" >
						@include('masiva_comentarios')
						</span>
					</div>
				</div>--}}
    </div>
</div>
@include('mcr.footer2')

@endsection

@section('js')
<script>
var eltoken = "<?php echo csrf_token() ?>";
var elerror = "<?php echo $ERROR; ?>";
var url= "{{ url('/') }}";
</script>
<script src="{{ asset('js/envios/masivos.js') }}"></script>

<script>
    jQuery(document).ready(function(){
		$.ajaxSetup({    
			headers: {'X-CSRF-TOKEN': '<?php echo csrf_token() ?>'}
		});
		
		var provincia = "{{ $origen_provincia }}";
		var sucursal  = "{{ $origen_sucu }}";
		if (provincia != ""){
			$("#envio-origenmodal-provincia").val(provincia);
			cambiarProvinciaModal(sucursal);
		}
	});
</script>
@endsection