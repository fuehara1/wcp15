<link rel="stylesheet" href="{{ asset('mcr/css/estilos-inputs.css') }}">

<style>
	.form-floating label.test {
		transform: translateY(-50%)
	}

	.chkSelecTodosId,
	.chkradios {
		height: 18px;
		width: 18px;
	}




	@media (min-width: 1200px) {
		.row.mx-0.mx-md-5 {
			margin-right: 9rem !important;
			margin-left: 9rem !important;
			margin-top: 1rem;
		}

	}



	.form-floating>.form-control,
	.form-floating>.form-control-plaintext,
	.form-floating>.form-select {
		height: 38px !important;
	}

	input[type=number]::-webkit-inner-spin-button,
	input[type=number]::-webkit-outer-spin-button {
		-webkit-appearance: none;
		margin: 0;
	}

	input[type=number] {
		-moz-appearance: textfield;
	}

	.card {
		border-radius: 10px !important;
		border: 0 !important;
	}

	h4 {
		font-family: "Gilroy-SemiBold" !important;
	}

	.card-shadow {
		box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.175) !important;
	}

	.input-group-text {
		background-color: white !important;
		border: 0 !important;

	}

	.card.d-inline-flex.card-shadow {
		width: 216px;
	}

	.fade {
		opacity: 0;
		transition: opacity 0.3s ease-in-out;
	}

	.fade.show {
		opacity: 1;
	}

	.animated-inputs {
		opacity: 0;
		transition: opacity 0.5s ease-in-out;
		max-height: 0;
		overflow: hidden;
	}

	.animated-inputs.active {
		opacity: 1;
		max-height: 200px;
		/* ajusta según sea necesario */
	}

	input.form-control {
		height: 38px !important;
	}

	li.lista {
		border-bottom: 3px solid #FFCE00;
	}

	ul {
		border: 0;
	}

	.mi-boton {
		width: 100%;
		/* Ancho del botón al 100% del contenedor */
		height: 100%;
		/* Altura del botón al 100% del contenedor */
		display: flex;
		/* Color de fondo del botón */
		border: none;
		/* Sin borde */
		text-align: left;
	}

	.mi-boton::after {
		min-width: 20px;
		content: "";
		margin-left: auto;
		display: inline-block;
		width: 1.25rem;
		/* Ancho deseado */
		height: 1.25rem;
		/* Alto deseado */
		background-image: url('data:image/svg+xml,%3csvg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="%23212529"%3e%3cpath fill-rule="evenodd" d="M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z"/%3e%3c/svg%3e');
		background-size: cover;
		/* Ajusta el tamaño del fondo al tamaño del elemento */
		transition: transform 0.2s ease-in-out;
		/* transform: rotate(180deg); */
	}

	.mi-boton:not(.collapsed)::after {
		background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%23052c65'%3e%3cpath fill-rule='evenodd' d='M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z'/%3e%3c/svg%3e");
		transform: rotate(-180deg);
		/* transform: rotate(0deg); */
	}

	/* @media (max-width: 1729px) {
    .col-6-custom {
        flex: 0 0 50% !important;
        max-width: 50%;
    }
} */
	.col-3 {
		min-width: 240px;
		margin-bottom: 24px;
	}

	.titulo-item {
		max-width: 19rem;
	}

	.tab-pane.fade {
		max-width: 59rem;
	}

	.input-size {
		flex: none;
		width: 42px !important;
	}
</style>
@section('styles')

@endsection

@extends('mcr.menu_completo')
@section('contenido_pagina')
<div class="container-fluid bg-correo-very-light-grey px-5">
	<div class="row justify-content-center ">
		<div class="col-xs-12 px-2">
			<div>
				<h3 class="fw-semibol mt-3">Punto Correo</h3>
			</div>
			<!-- <div class="col-md-12 py-2 px-1 textoOficio">
				Ingresá los datos solicitados. Se entiende por Gestiones toda aquella documentación solicitada en el oficio, (cantidad de copias/certificaciones solicitadas e informes de entregas de envíos requeridos en el oficio judicial).
				</div>	 -->
		</div>
	</div>
	<div class="row">
		<div class="col-sm-6 px-2  mt-2">
			<h5 class="gilroy-medium mb-0">{{$RAZON_SOCIAL}}</h5>
			<div class="col-md-12" style="font-size: 18px;">
				<h6>N° Cliente: {{$NRO_CLIENTE}}</h6>
			</div>
		</div>
	</div>
	<div class="  mt-2 mb-5 mx-0 px-0">
		<div class="" style="border: 0;">
			<div class="card-body text-center"> <!--  pe-5  -->
				<div class="row col-12 ">
					<div class="px-2"> <!-- pe-md-5 -->
						<div class="pe-2"><!-- pe-md-5 -->
							<div class="row mx-0" style=""><!--  me-md-5 -->

								 
 								<form class="mb-0" id="form-oficio" action="{{ url('franquicias') }}" role="form" method="POST">
									{{ csrf_field() }}

									<ul class="nav nav-tabs mb-3" id="myTab" role="tablist" style="border:0">
									@if(!empty($postal))
										<li class="nav-item lista" role="presentation">
											<a class="nav-link {{ $tabActivo === 'carta-tab' ? 'active' : '' }}" id="carta-tab" data-bs-toggle="tab" href="#postal1" role="tab" aria-controls="postal1" aria-selected="true">Postal</a>
										</li>
									@endif
									@if(!empty($encomienda))

										<li class="nav-item lista" role="presentation">
											<a class="nav-link {{ $tabActivo === 'encomienda-tab' ? 'active' : '' }}" id="encomienda-tab" data-bs-toggle="tab" href="#encomienda" role="tab" aria-controls="encomienda" aria-selected="false">Encomienda</a>
										</li>
									@endif
									@if(!empty($telegrafico))

										<li class="nav-item lista" role="presentation"  >
												<a class="nav-link {{ $tabActivo === 'telegrama-tab' ? 'active' : '' }}" id="telegrama-tab" data-bs-toggle="tab" href="#telegrama" role="tab" aria-controls="telegrama" aria-selected="false">Telegráfico</a>
											</li>
									@endif

									</ul>
									<div class="tab-content" id="myTabContent">
										@if(!empty($postal))
										<div class="tab-pane fade {{ $tabActivo === 'carta-tab' ? 'show active' : '' }}" id="postal1" role="tabpanel" aria-labelledby="carta-tab">
											<?php
											$primeraIteracion = true;
											?>
											@foreach($postal as $groupName => $items)
											<div class="">
												@if(!$primeraIteracion)
												<div class="col-12">
													<hr class="mt-0" />
												</div>
												@endif
												<?php
												$primeraIteracion = false;
												$items['id'] = ucwords(strtolower($items['id']));

												?>
												<div class="row pb-3 titulo-item">
													<div class="col text-start mi-boton" data-bs-toggle="collapse" data-bs-target="#{{$groupName}}" aria-controls="{{$groupName}}">
														<span class=" gilroy-medium">{{$items['id']}}</span>
													</div>
												</div>
												<div class="row text-start collapse show " id="{{$groupName}}">
													@foreach($items['items'] as $franquicias)
													<div class="col-3">
														<div class="card py-2 d-inline-flex card-shadow">
															<div class="input-group d-flex align-items-center ">
																<?php
																preg_match('/\b(hasta\b.*)$/', $franquicias->Producto, $matches);

																$producto = $matches ? $matches[0] : "";


																?>
																<div class="col-6" style="{{ $producto ? '' : 'display: none;' }}">
																	<span class="input-group-text">{{$producto}}</span>

																</div>
																<div class="  {{ $producto ? 'col-6 d-flex justify-content-end' : 'col-12 d-flex justify-content-center' }}   ">
																	<div class="input-group-prepend">
																		<button class="btn " type="button" onclick="decrementar({{$franquicias->id}})">-</button>
																	</div>
																	<input type="number" class="form-control text-center input-size" name="franquicia_{{$franquicias->id}}" id="franquicia_{{$franquicias->id}}" value="0" min="0">
																	<div class="input-group-append">
																		<button class="btn " type="button" onclick="incrementar({{$franquicias->id}})">+</button>
																	</div>
																</div>
															</div>
														</div>
													</div>
													@endforeach
												</div>
											</div>
											@endforeach
										</div>
										@endif

										@if(!empty($encomienda))
										<div class="tab-pane fade {{ $tabActivo === 'encomienda-tab' ? 'show active' : '' }}" id="encomienda" role="tabpanel" aria-labelledby="encomienda-tab">
											<div class="col-6">
												<select class="form-select mb-3" id="myTabSelect" aria-label="Select Tab">
													@foreach($encomienda as $groupName => $items)
													<?php
													$palabras = explode(' ', $items['id']);

													// Obtener la segunda palabra
													$grupo = isset($palabras[1]) ? $palabras[1] : '';
													$grupoMayus = ucfirst($grupo);
													$search = ['á', 'é', 'í', 'ó', 'ú', 'Á', 'É', 'Í', 'Ó', 'Ú'];
													$replace = ['a', 'e', 'i', 'o', 'u', 'A', 'E', 'I', 'O', 'U'];
													$grupo = str_replace($search, $replace, $grupo);
	
													?>
													<option value="#{{ $grupo }}" class="{{ $selectActivo == '#$grupo' ? 'selected' : '' }}">
														{{ $grupoMayus }}  
													</option>
													@endforeach
												</select>

											</div>
											<div class="tab-content" id="tabContentHijo">
												@foreach($encomienda as $groupName => $items)


												<?php
												$palabras = explode(' ', $items['id']);

												// Obtener la segunda palabra
												$grupo = isset($palabras[1]) ? $palabras[1] : '';

												// Remover las tildes de la segunda palabra
												$search = ['á', 'é', 'í', 'ó', 'ú', 'Á', 'É', 'Í', 'Ó', 'Ú'];
												$replace = ['a', 'e', 'i', 'o', 'u', 'A', 'E', 'I', 'O', 'U'];
												$grupo = str_replace($search, $replace, $grupo);

												$primeraIteracion = true;
												?>
												<div class="tab-pane tab-select fade {{$grupo}} {{ $selectActivo === '#'.$grupo ? 'show active' : '' }}" id="{{ $grupo }}" role="tabpanel" aria-labelledby="{{ $grupo }}-tab">
													@foreach($items['items'] as $groupName => $tipoEncomienda)
													<div class="">
														@if(!$primeraIteracion)
														<div class="col-12">
															<hr class="mt-0" />
														</div>
														@endif
														<?php
														$primeraIteracion = false;
														$tipoEncomienda['id'] = ucwords(strtolower($tipoEncomienda['id']));

														?>
														<div class="row pb-3 titulo-item">
															<div class="col text-start mi-boton" data-bs-toggle="collapse" data-bs-target="#{{$groupName}}" aria-controls="{{$groupName}}">
																<span class=" gilroy-medium">{{$tipoEncomienda['id']}}</span>
															</div>
														</div>
														<div class="row text-start collapse show " id="{{$groupName}}">
															@foreach($tipoEncomienda['items'] as $franquicias)
															<div class="col-3">
																<div class="card py-2 d-inline-flex card-shadow">
																	<div class="input-group d-flex align-items-center ">
																		<?php
																		preg_match('/\b(hasta\b.*)$/', $franquicias->Producto, $matches);

																		$producto = $matches ? $matches[0] : "";

																		?>
																		<div class="col-6" style="{{ $producto ? '' : 'display: none;' }}">
																			<span class="input-group-text">{{$producto}}</span>

																		</div>
																		<div class="  {{ $producto ? 'col-6 d-flex justify-content-end' : 'col-12 d-flex justify-content-center' }}   ">
																			<div class="input-group-prepend">
																				<button class="btn " type="button" onclick="decrementar({{$franquicias->id}})">-</button>
																			</div>
																			<input type="number" class="form-control text-center input-size" name="franquicia_{{$franquicias->id}}" id="franquicia_{{$franquicias->id}}" value="0" min="0">
																			<div class="input-group-append">
																				<button class="btn " type="button" onclick="incrementar({{$franquicias->id}})">+</button>
																			</div>
																		</div>
																	</div>
																</div>
															</div>
															@endforeach
														</div>
													</div>
													@endforeach
												</div>


												@endforeach
											</div>
										</div>
										@endif
										@if(!empty($telegrafico))
										<div class="tab-pane fade {{ $tabActivo === 'telegrama-tab' ? 'show active' : '' }}" id="telegrama" role="tabpanel" aria-labelledby="carta-tab">
											<?php
											$primeraIteracion = true;
											?>
											@foreach($telegrafico as $groupName => $items)
											<div class="">
												@if(!$primeraIteracion)
												<div class="col-12">
													<hr class="mt-0" />
												</div>
												@endif
												<?php
												$primeraIteracion = false;
												// $items['id'] = ucwords(strtolower($items['id']));
												$items['id'] = preg_replace_callback('/([^(]+)(\s*\(.*\))?/', function($matches) {
													// Convertimos a minúsculas y luego usamos ucwords solo en la parte fuera de paréntesis
													$modified = ucwords(strtolower($matches[1])); 
													// Si hay contenido entre paréntesis, lo dejamos como está
													return isset($matches[2]) ? $modified . $matches[2] : $modified;
												}, $items['id']);
												?>
												<div class="row pb-3 titulo-item" style="max-width: 25rem;">
													<div class="col text-start mi-boton" data-bs-toggle="collapse" data-bs-target="#{{$groupName}}" aria-controls="{{$groupName}}">
														<span   class=" gilroy-medium">{{$items['id']}}</span>
													</div>
												</div>
												<div class="row text-start collapse show "  id="{{$groupName}}">
													@foreach($items['items'] as $franquicias)
													<div class="col-3">
														<div class="card py-2 d-inline-flex card-shadow">
															<div class="input-group d-flex align-items-center ">
																<?php
																preg_match('/\b(hasta\b.*)$/', $franquicias->Producto, $matches);

																$producto = $matches ? $matches[0] : "";


																?>
																<div class="col-6" style="{{ $producto ? '' : 'display: none;' }}">
																	<span class="input-group-text">{{$producto}}</span>

																</div>
																<div class="  {{ $producto ? 'col-6 d-flex justify-content-end' : 'col-12 d-flex justify-content-center' }}   ">
																	<div class="input-group-prepend">
																		<button class="btn " type="button" onclick="decrementar({{$franquicias->id}})">-</button>
																	</div>
																	<input type="number" class="form-control text-center input-size" name="franquicia_{{$franquicias->id}}" id="franquicia_{{$franquicias->id}}" value="0" min="0">
																	<div class="input-group-append">
																		<button class="btn " type="button" onclick="incrementar({{$franquicias->id}})">+</button>
																	</div>
																</div>
															</div>
														</div>
													</div>
													@endforeach
												</div>
											</div>
											@endforeach
										</div>
										@endif
									</div>
									
									<!-- botones -->
									<div class="row ">
										<div class="col-12 row justify-content-center pt-1">
											<div class="col-12 col-md-6 text-center ">
												<button class="btn btn-correo-tertiary btnClean me-2" id="btnLimpia">
													<a class="nav-link " href="{{url('/franquicias/pendientes')}}" role="tab">
														Ir a pendientes
													</a>
												</button>

												<button id="" type="submit" class="btn btn-correo-primary" style="height: 44;width: 124;padding: 0 !important;">
													<!-- Guardar Oficio -->
													Guardar
												</button>
											</div>
										</div>
									</div>
									<input value="{{old('tabActivo', $request->tabActivo)}}" type="hidden" id="inputActiveTab" name="activeTab">
									<input value="{{old('selectActivo', $request->selectActivo)}}" type="hidden" id="inputSelectActiveTab" name="activeSelect">
								</form>
 

							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>



	@include('common.errors')
	@include('common.success')
	@include('common.warning')

	{{-- <div class="mt-4">
		<ul class="nav nav-tabs my-3" id="list_tabs" role="tablist">
			<li class="nav-item col-xs-3" id="li_pendientes" role="presentation">
				<button class="nav-link active" data-bs-toggle="tab" href="#pendientes" id="pendientes" role="tab" aria-selected="true">
					Pendientes
				</button>
			</li>
		</ul>
	</div>
	<div class="row mb-2 text-start">
		<div class="col-12">
			<div id="div-oficio-errors">
				<small id="small-grilla-errors" class="text-danger fw-semibold"></small>
			</div>
		</div>
	</div>
	 
								@include('franquicias.franquicias_pendientes_tabla') --}}
</div>

<form action="{{ url('checkout_oficio') }}" method="POST" id="formEnvioCotizar" onsubmit="return false;">
	{{ csrf_field() }}
	<input type="hidden" id="id_envios" name="id_envios">
</form>

@include('modals_containers',['fade' => 'fade','size' => 'modal-lg'])
@include('mcr.footer2')
@include('chatbot')

@endsection

@section('js')

<script src="{{ asset('js/oficio.js') }}"></script>
<script type="text/javascript" src="{{ asset('js/jquery.mask.js') }}"></script>

<script>
	// document.addEventListener('DOMContentLoaded', function() {
	// 	console.log("DOMContentLoaded");

	// 	// Inicializa el estado oculto al iniciar la página
	// 	document.querySelectorAll('.form-select').forEach(function(select) {
	// 		console.log("Calling handleSelectChange for initialization");
	// 		handleSelectChange(select);
	// 	});

	// 	// Agrega un event listener para el evento onchange de los selects
	// 	document.querySelectorAll('.hide-label-on-empty').forEach(function(select) {
	// 		select.addEventListener('change', function() {
	// 			console.log("Change event detected");
	// 			handleSelectChange(select);
	// 		});
	// 	});
	// });

	const incrementar = (id) => {
		const input = document.getElementById(`franquicia_${id}`);
		if (input) {
			input.stepUp();
		}
	}
	const decrementar = (id) => {
		const input = document.getElementById(`franquicia_${id}`);
		if (input) {
			input.stepDown();
		}
	}
	document.getElementById('myTabSelect').addEventListener('change', function() {
		var selectedTab = this.value;
		var tabContent = document.querySelector(selectedTab);

		// Ocultar todos los paneles de pestañas
		var allTabPanes = document.querySelectorAll('.tab-select');
		allTabPanes.forEach(function(pane) {
			pane.classList.remove('show', 'active');
		});

		// Esperar un breve tiempo antes de mostrar el panel de pestaña seleccionado
		// Mostrar el panel de pestaña seleccionado
		tabContent.classList.add('show', 'active', 'fade');
	});
	//  document.addEventListener('DOMContentLoaded', function() {
	//     // Manejar el evento de cambio de pestaña y actualizar el valor del input oculto
	//     document.querySelectorAll('.nav-link').forEach(link => {
	//         link.addEventListener('click', function(event) {
	//             const activeTabId = event.target.getAttribute('data-bs-target');
	//             document.getElementById('inputActiveTab').value = activeTabId;
	// 			console.log(document.getElementById('inputActiveTab').value)
	// 			console.log(activeTabId)
	//         });

	//     });

	// });
	document.addEventListener('DOMContentLoaded', function() {
		document.querySelectorAll('.mi-boton').forEach(function(button) {
			var targetId = button.getAttribute('data-bs-target');
			var collapsible = document.querySelector(targetId);

			// Inicialmente, si el colapso está abierto, asegurarse de que la flecha esté en la posición correcta
			if (collapsible.classList.contains('show')) {
				button.classList.remove('collapsed');
			} else {
				button.classList.add('collapsed');
			}

			collapsible.addEventListener('show.bs.collapse', function() {
				button.classList.remove('collapsed');
			});

			collapsible.addEventListener('hide.bs.collapse', function() {
				button.classList.add('collapsed');
			});
		});

		// Obtener todos los enlaces dentro del elemento con id "myTab"
		var enlaces = document.querySelectorAll('#myTab .nav-link');
		var select = document.getElementById('myTabSelect');
		var elementoActivo = document.querySelector('#myTab .nav-item .nav-link.active');
		var selectedOptionActivo = select.options[select.selectedIndex].value;

		// Mostrar el valor de la opción seleccionada en la consola
		console.log("La opción seleccionada al cargar la página es: " + selectedOptionActivo);
		document.getElementById('inputSelectActiveTab').value = selectedOptionActivo;

		if (elementoActivo) {
			console.log("La pestaña activa al cargar la página es: " + elementoActivo.id);
			document.getElementById('inputActiveTab').value = elementoActivo.id;

		} else {
			console.log("No hay pestañas activas al cargar la página");
		}
		// Adjuntar un evento de cambio al elemento select
		select.addEventListener('change', function(event) {
			// Obtener el valor de la opción seleccionada
			var selectedOption = select.options[select.selectedIndex].value;

			// Realizar alguna acción según la opción seleccionada
			console.log("La opción seleccionada es: " + selectedOption);
			document.getElementById('inputSelectActiveTab').value = selectedOption;

		});
		enlaces.forEach(function(enlace) {
			enlace.addEventListener('click', function(event) {
				var listItem = event.target.parentNode;

				var listaItems = document.querySelectorAll('#myTab .nav-item');

				listaItems.forEach(function(item) {
					item.classList.remove('active');
				});

				listItem.classList.add('active');

				var textoActivo = enlace.innerText;
				console.log("El elemento activo es: " + enlace.id);
				document.getElementById('inputActiveTab').value = enlace.id;

			});
		});
		document.querySelectorAll('[id^="franquicia_"]').forEach(function(element) {
			element.addEventListener('focus', function() {
				if (this.value === '0') {
					this.value = '';
				}
				element.addEventListener('input', function() {


					if (this.value.length > 3) {
						// Truncar el valor a los primeros 3 caracteres
						this.value = this.value.slice(0, 3);
					}
				});
			});
			// Restaurar el valor a cero si el input queda vacío al perder el foco
			element.addEventListener('blur', function() {
				if (this.value === '') {
					this.value = '0';
				}
			});
		});

	});
</script>
@endsection