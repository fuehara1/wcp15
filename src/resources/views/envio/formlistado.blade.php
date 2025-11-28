{{--@extends('layouts.app_correo')--}}
{{--@section('content')--}}

@extends('mcr.menu_completo')
@section('contenido_pagina')
<!-- <script src="{{ asset('js/datelang_bootstrap.js') }}"></script>	 -->
<script src="{{ asset('js/datelang_bootstrap.js') }}"></script>
<script src="{{ asset('js/envios.js') }}"></script>
<script src="{{ asset('js/envios/consulta.js') }}"></script>
<script src="{{ asset('js/pager.js') }}"></script>
<link rel="stylesheet" href="{{ asset('css/envios/consulta.css') }}" type="text/css" media="all" />


<div class="minHContainer container-fluid bg-correo-very-light-grey px-5 envio">
    <div class="row justify-content-center">
		<div>
			<h3 class="fw-semibold mt-3">Consultar mis env&iacute;os</h3>
		</div>
    </div> 
	<div class="mt-4">
		<ul class="nav nav-tabs mb-4" id="myTab" role="tablist">
			<li class="nav-item col-xs-3" >
				<a class="nav-link" href="{{url('/mis-envios')}}" >
					Pendientes
				</a>
			</li>
			<li class="nav-item col-xs-3" >
				<a class="nav-link" href="{{url('/listadooperaciones')}}" >
					Pagados
				</a>
			</li>
			<!-- <li class="nav-item col-xs-3" id="li_pendientes" role="presentation">
				<button class="nav-link active" data-bs-toggle="tab" href="#pendientes" id="destino" role="tab">
					Consulta
				</button>
			</li> -->
			<li class="nav-item col-xs-3" >
				<a class="nav-link" href="{{url('/listadochilds')}}" >
				Envíos de usuarios
				</a>
			</li>
		</ul>
		<div class="tab-content clearfix" id="myTabContent">
			<div id="pendientes" class=" tab-pane fade show active" role="tabpane5">
				<div class="panel panel-default row mb-3">                        
					<div class="panel-body ">				
							<div id="inputsFiltrosTxt" ></div>
							<div id="inputsFiltros" >
								<div class="form-group row margin-grupo-campos ">

									<div class="col-sm-3 mb-2">
										<div class="form-group form-floating">
											<input type="text" class="form-control rounded-pill" id="tn" name="tn" placeholder="TN"  maxlength="30" >
											<label class="text-secondary" for="tn">TN</label>
										</div>
									</div>

									<div class="col-sm-3 mb-2">
										<div class="form-group form-floating">
											<input type="text" class="form-control rounded-pill" id="destino_nombre" name="destino_nombre" placeholder="Destinatario"  maxlength="40" >
											<label class="text-secondary" for="destino_nombre">Destinatario</label>
										</div>
									</div>

									<div class="col-sm-3 mb-2">
										<div class="form-group form-floating">
											<input type="text" class="form-control rounded-pill" id="fdesde" name="fdesde" placeholder="Fecha desde"  data-date-end-date="0d"  maxlength="10" >
											<label class="text-secondary" for="fdesde">Fecha desde</label>
										</div>
									</div>

									<div class="col-sm-3 mb-2">
										<div class="form-group form-floating">
											<input type="text" class="form-control rounded-pill" id="fhasta" name="fhasta" placeholder="Fecha hasta"  data-date-end-date="0d"  maxlength="10" >
											<label class="text-secondary" for="fhasta">Fecha hasta</label>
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
											<label class="text-secondary" for="envio-origen-provincia">Provincia de origen</label>   
										</div>
									</div>

									<div class="col-sm-3 mb-2">
										<div class="form-group form-floating" >
											<select class="form-select rounded-pill" name="origen_sucursal" id="envio-origen-sucursal" >     
												<option value="" selected="selected">Seleccionar ...</option>
											</select>
											<label class="text-secondary" for="envio-origen-sucursal">Sucursal de origen</label>   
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
											<label class="text-secondary" for="envio-destino-provincia">Provincia de destino</label>   
										</div>
									</div>

									<div class="col-sm-3 mb-2">
										<div class="form-group form-floating ">
											<select class="form-select rounded-pill" name="destino_sucursal" id="envio-destino-sucursal">     
												<option value="" selected="selected">Seleccionar ...</option>
											</select>
											<label class="text-secondary" for="envio-destino-sucursal">Sucursal de destino</label>   
										</div>
									</div>
								</div>
							</div>
							<div class="form-group">
								<div class="col-sm-12">
									<button style="float:right;"  class="btn btn-correo-primary" id="btnConsulta" onclick="consultar(undefined,undefined,undefined,{{$dias_desde_a_mostrar_comprobantes}});" ><!--svg class="icono_svg" style="font-size:1.3em"><use xlink:href="#icono-buscar-paquete"></use></svg--> Consultar</button>
									<button style="float:right;margin-right:10px" class="btn btn-correo-tertiary" id="btnLimpiarCampos" onclick="limpiar();" ><!--i class="fa fa-btn fa fa-caret-left"></i-->&nbsp;Limpiar filtro</button>
									<button style="float:right;"  class="btn btn-correo-primary" id="btnLimpia" onclick="nuevabusqueda();" ><!--i class="fa fa-btn fa fa-caret-left"></i-->&nbsp;Nueva b&uacute;squeda</button>
								</div>
							</div>
					</div>
				</div>
				<!-- Bootstrap Boilerplate... -->
				<div class="row">
					 <div class="col-lg-12">
						<!-- Current Envios -->
							<div class="panel panel-default">
								<div class="panel-heading">
									Env&iacute;os del usuario
								</div>
								<div class="panel-body">
									<div class="table-responsive" id="contenedor_tabla" >
									
									</div>
								</div>
							</div>			
					</div>
					<div class="col-lg-12 text-center">
						<button class="btn btn-correo-tertiary" id="btnGoBack" onclick="goto('{{ url('/') }}/{{ $goback }}');">
							<!--i class='fa fa-tachometer fa-tachometer'></i><i class='fa fa-angle-left fa-fw'></i-->{{ $gobacktxt }}</a>
						</button><br/><br/>
					</div>
				</div>
			</div>
		</div>
    </div> 	
 </div>
@include('chatbot')
@include('mcr.footer2')
<?php //echo $modals; ?>
@include('modals_containers',['fade' => 'fade','size' => 'modal-lg'])
@endsection


    
