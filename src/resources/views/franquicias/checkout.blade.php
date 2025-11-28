@extends('mcr.menu_completo')
@section('contenido_pagina')
	<style>
		#page-wrapper{
			margin: 0 auto;
			width: 90%;
		}

		span.aclaracion {
			font-size: 10px;
		}

		#frm1 #saldo {
			width: 94px;
		}

		.card-checkout {
			height: 400px;
		}
		
		@media (min-width: 576px) {
			.card-checkout {
				height: 250px;
			}
		}

		@media (min-width: 1200px) {
			.card-checkout {
				height: 220px;
			}
		}
		.botonDimensiones{
			width: 124px;
    		height: 44px;
		}
		span {
			color: var(--color-correo-black);
		}		
		small{
			color: var(--color-correo-black);
		}
		h3 {
			color: var(--color-correo-black);
		}


	</style>

	<?php $nroClienteSaved = $nroCliente; ?>
	@php
  $usuario = DB::table('users')->where('email', '=', Illuminate\Support\Facades\Auth::user()->email)->first();
  $orig_user = App\User::find($usuario->id);
   @endphp
<div class="container-fluid bg-correo-very-light-grey p-5 pt-3 pb-0">
	<div class="row justify-content-center">
		<div class="col-12 mx-5 d-flex bd-highlight">
		@if($orig_user->Franquicia === 0 )
		<h3 class=" me-auto p-2 bd-highligh text-correo-semibold">Verificá la operación y generá los sellos</h3>

		@else
		<h3 class=" me-auto p-2 bd-highligh text-correo-semibold">Realizá tu pago</h3>
		
		@endif
			<small class="p-2 bd-highlight align-self-center gilroy-medium">Ítems cotizados: {{$cantidad}}</small>
		</div>
	</div>
	<div class="row justify-content-center">
		<div class="col-12 mx-5">
			@if (count($envios) > 0)
			<div class="panel panel-default">
				<div class="panel-heading">
				</div>
				<div class="panel-body mt-1">
					<div class="dvEnvios" style="max-height: 282px; overflow: auto;">
						<table class="table table-hover mcr-table table-responsive mb-0">
							<thead class="text-center align-middle">
								<th class="table-header" scope="col">Servicio</th>
								<th class="table-header" scope="col">Detalle</th>
								<th class="table-header" scope="col">Cantidad</th>
								<th class="table-header" scope="col">Precio Unitario c/dto<br><small>(Impuestos incluídos)</small></th>
								<th class="table-header" scope="col">Precio Total c/dto<br><small>(Impuestos incluídos)</small></th>
								@if ($tiene_descuento)
								<th class="table-header" scope="col">Descuento Total<br><small>(Sin impuestos)</small></th>
								@endif
							</thead>
							<tbody>		
								<?php 
								$acumuladorDescuentos=0.0;
								$acumuladorSubtotal=0.0;
								?>								
								@for($i = 0; $i < count($envios); $i++)
									<tr>
										<td class="table-text text-center">
											<div>
												@if($envios[$i]->Desc_Servicio === "Encomienda")
													<img class=" " src="{{ asset('/mcr/img/encomienda.svg') }}"></img>
												@elseif($envios[$i]->Desc_Servicio === "Postal")
													<img class=" " src="{{ asset('/mcr/img/postal.svg') }}"></img>
												@elseif($envios[$i]->Desc_Servicio === "Telegrafico")
													<img class=" " src="{{ asset('/mcr/img/telegrama.svg') }}"></img>
												@endif
											</div>
										</td>
										<td class="table-text text-center">
											<div>								
                                                {{$envios[$i]->Producto}}
											</div>
										</td>
                                        <td class="table-text text-center">
											<div>
                                                {{$envios[$i]->Cantidad}}
											</div>
										</td>
                                        <td class="table-text text-center">
										<?php
											$precioUnitario = $envios[$i]->precioUnitario;

											// Asegurarse de que sea una cadena y limpiar posibles caracteres no deseados
											$precioUnitario = preg_replace('/[^0-9.,]/', '', $precioUnitario);

											// Reemplazar comas con puntos si hay más de una coma
											if (substr_count($precioUnitario, ',') > 1) {
												$precioUnitario = str_replace(',', '', $precioUnitario);
											} else {
												$precioUnitario = str_replace(',', '.', $precioUnitario);
											}

											// Convertir a número flotante (opcional)
											$precioUnitarioFloat = (float)$precioUnitario;

											// Formatear la cadena como dinero
											$precioUnitarioFormateado = '$' . number_format($precioUnitarioFloat, 2, ',', '.');
 											?>
											<div>
												{{$precioUnitarioFormateado }}
											</div>
										</td>
										<td class="table-text text-center">

										<?php
											$precioTotal = $envios[$i]->precioTotal;

											// Asegurarse de que sea una cadena y limpiar posibles caracteres no deseados
											$precioTotal = preg_replace('/[^0-9.,]/', '', $precioTotal);

											// Reemplazar comas con puntos si hay más de una coma
											if (substr_count($precioTotal, ',') > 1) {
												$precioTotal = str_replace(',', '', $precioTotal);
											} else {
												$precioTotal = str_replace(',', '.', $precioTotal);
											}

											// Convertir a número flotante (opcional)
											$precioTotalFloat = (float)$precioTotal;

											// Formatear la cadena como dinero
											$precioTotalFormateado = '$' . number_format($precioTotalFloat, 2, ',', '.');
 											?>
											<div>
												{{$precioTotalFormateado}}
											</div>
										</td>
										@if ($tiene_descuento)
										<td class="table-text text-center"><?php
											$importeDescPosicion = $envios[$i]->importeDescPosicion;

											// Asegurarse de que sea una cadena y limpiar posibles caracteres no deseados
											$importeDescPosicion = preg_replace('/[^0-9.,]/', '', $importeDescPosicion);

											// Reemplazar comas con puntos si hay más de una coma
											if (substr_count($importeDescPosicion, ',') > 1) {
												$importeDescPosicion = str_replace(',', '', $importeDescPosicion);
											} else {
												$importeDescPosicion = str_replace(',', '.', $importeDescPosicion);
											}

											// Convertir a número flotante (opcional)
											$importeDescPosicionFloat = (float)$importeDescPosicion;

											// Formatear la cadena como dinero
											$importeDescPosicionFormateado = '$' . number_format($importeDescPosicionFloat, 2, ',', '.');
 											?>
											<div>
												{{$importeDescPosicionFormateado}}
											</div>
										</td>
										@endif
									</tr>
								@endfor
							</tbody>
						</table>
					</div>
				</div>
			</div>
			@endif
			<div class="row">
				<div class="col-md-12 col-lg-4 order-lg-2 d-flex flex-column">
					<table class="table table-hover mcr-table table-responsive mb-0">
						<tbody>
							<tr>									
								<td class="table-text text-start text-correo-bold">
									<span>Subtotal:</span> <br>
								</td>
								<td class="table-text text-center">
								&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 
								</td> 
								<td class="table-text text-center text-correo-semibold" title="Precio c/dto (IVA incluído)">
									{{isset($cotizacion) ? $cotizacion->entity->importeTotal : 0}}<br>
								</td> 
							</tr>
						</tbody>
					</table>
					@if( isset($cotizacion) && $cotizacion->entity->textoCab )
						<span class="mb-2">
							<?php 
							//comienzo explode string descuentos
							$textoCab = $cotizacion->entity->textoCab;

							// Separar el string en base a la barra ("/")
							$partes = explode('/', $textoCab);
							
							// Eliminar espacios en blanco al principio y al final de cada parte
							$textoCab1 = trim($partes[0]);
							$textoCab2 = count($partes) > 1 ?  trim($partes[1]) : "";
							//fin explode string descuentos
							?>
							<small>{{$textoCab1}}</small><br>
							@if($textoCab2 != "")
								<small>{{$textoCab2}}</small><br>
							@endif
							@if($cotizacion->entity->importeDescCab)
								<small>Descuento total sin IVA: {{$cotizacion->entity->importeDescCab}}</small>
							@endif
						</span>
						<hr class="divisor my-2">
					@endif	
					<div class="row mt-auto">
						<div class="col-md-8">
							<span class="mb-2 text-correo-bold">
								Precio Total: {{isset($cotizacion) ? $cotizacion->entity->importeTotal : 0}}
							</span><br>
							<small>(con impuestos e IVA incluido)</small>
						</div>
						<div class="col-md-4 mt-auto pb-1 bd-highlight">
						<?php
											$importe = isset($cotizacion) ? $cotizacion->entity->importeTotal : '0';
											$importe = str_replace("$","",$importe);
											$importe = str_replace(".","",$importe);
											$importe = (int)$importe;
											?>
							@if($cotiza)
							@if($orig_user->Franquicia === 0 )
							<button type="button" onclick="enviarForm()" class="btn btn-correo-primary botonDimensiones d-none d-lg-block {{ ($importe == 0 || !$cuentacorriente_habilitado) ? 'disabled' : '' }}">
								Generar 
							</button>
						@else
						<button type="button" onclick="enviarForm()" class="btn btn-correo-primary botonDimensiones d-none d-lg-block {{( $importe == 0 ) ? 'disabled':''}}" id="btnPagar">
								Pagar
							</button>
						@endif
							
							@else
							<button type="button" onclick="$('#btnnc').click();" class="btn btn-correo-primary botonDimensiones d-none d-lg-block" id="btnPagar">
								Generar
							</button>
							@endif
						</div>
						@if($orig_user->Franquicia === 0 )

						@if(!$cuentacorriente_habilitado)
						<div style="color:red">
							*No tiene habilitada la cuenta corriente
						</div>
						@endif
						@endif
					</div>	
				</div>
				<div class="col-md-12 col-lg-8 order-lg-1 d-flex flex-column bd-highlight pt-3" style="min-height: 196px;">
					<div class="row bd-highlight">
						<?php $action_mp =""; ?>
						<?php if ( $mercadopago_habilitado ) { $action_mp = 'data-action-mp='.url('franquicias/mercadopago/form').' '; } ?>

						<div class="col-lg-12" style="display:none;" id="div_mensaje_cc">
							<div class="row">
								<div class="col-sm-12">
									<div class="alert alert-info" id="div_mensaje_cc_2"></div>
									<button type="button" id="div_mensaje_cc_3" class="btn btn-correo-tertiary botonDimensiones"
											style="display:none; margin-left:12px;"
											onclick="envio();">
										Atrás
									</button>
								</div>
							</div>
						</div>
						<?php if ( $cuentacorriente_bloqueada ) { ?>
						<div class="col-lg-12">
							<div class="row">
								<div class="col-sm-12">
									<div class="alert alert-info">
										@if($flag_mensaje == "" || $flag_mensaje == null )
											Estimado cliente, su cuenta se encuentra momentáneamente interrumpida. Le pedimos por favor regularizar su deuda para poder seguir operando desde MiCorreo o bien comunicarse con nosotros. Muchas gracias.
										@else
											{{$flag_mensaje}}
										@endif
									</div>
									<button type="button" class="btn btn-correo-tertiary botonDimensiones"
											style="margin-left:12px;"
											onclick="envio();">
										Atrás
									</button>
									<br/>
								</div>
							</div>
						</div>
						<?php } /* end if usuario_cuentacorriente_bloqueada */ else { ?>					
					</div>						
					<!-- <div class="row bd-highlight"> -->
					<div class=" bd-highlight">
						<form action="{{url('franquicias/cuentacorriente/payment')}}" method="POST" id="fcc">
							<input type="hidden" id="_token" name="_token" value="{{csrf_token()}}">
							<input type="hidden" id="idPedido" name="idPedido" value="{{ $id_pedido}}">
							<button id='btncc' type=submit style="visibility:hidden;"></button>
						</form>
						<form action="{{url('franquicias/noCotiza')}}" method="POST" id="fnc">
							<input type="hidden" id="_token" name="_token" value="{{csrf_token()}}">
							<input type="hidden" id="idPedido" name="idPedido" value="{{ $id_pedido}}">
							<input type="hidden" id="materialesSAP" name="materialesSAP" value="{{ $materialesSAP}}">
							@if(isset($_POST['id_envios']))
							<input type="hidden" id="id_envios" name="id_envios" value="{{$_POST['id_envios']}}">
							@endif
							@if(isset($nuevo_envios_seleccionados))
								@if($nuevo_envios_seleccionados)
									<input type="hidden" id="id_envios" name="id_envios" value=" {{ implode(';', $nuevo_envios_seleccionados) }}">
								@endif
							@endif
							<button id='btnnc' type=submit style="visibility:hidden;"></button>
						</form>
						<form action="{{ url('franquicias/spsdecidir/form') }}" method="POST" id="frm1" {{$action_mp}} >
							<input type="hidden" id="datoextra" name="datoextra" value="fran">
							@php
								// Session::put('importe_final',((count($envios) > 0) ?  $cotizacion->entity->importeTotal : 0));
							@endphp
							<input type="hidden" id="importe_total" name="importe_total" value="{{ isset($cotizacion) ? $cotizacion->entity->importeTotal : 0}}">
							<input type="hidden" id="id_pedido" name="id_pedido" value="{{ $id_pedido}}">
							@if(isset($_POST['id_envios']))
								<input type="hidden" id="id_envios" name="id_envios" value="{{$_POST['id_envios']}}">
							@endif
							@if(isset($nuevo_envios_seleccionados))
								@if($nuevo_envios_seleccionados)
									<input type="hidden" id="id_envios" name="id_envios" value=" {{ implode(';', $nuevo_envios_seleccionados) }}">
								@endif
							@endif
							<div class="col-12">
								@if($cotiza)
								@if($orig_user->Franquicia === 0 )
								 
								<div class="row mb-2 mx-1">
									 <div class="col-12" id="radios_checked">
											<?php
											$importe = isset($cotizacion) ? $cotizacion->entity->importeTotal : '0';
											$importe = str_replace("$","",$importe);
											$importe = str_replace(".","",$importe);
											$importe = (int)$importe;
											?>
											<script>
												console.log({{$importe}} + {{$cuentacorriente_habilitado}});
											</script>
										<div class="row gilroy-medium">
											<div class="form-check {{( $importe != 0 ) ? "col-xl-3 col-12":"d-none"}}">
												<input hidden class="form-check-input" type="radio" name="tipo" id="radioTarjeta" value="1">
												<small hidden class="form-check-label" style="color:#49454F" for="radioTarjeta">
													Tarjeta de cr&eacute;dito
												</small>
											</div>
											<div class="form-check {{( $saldo_habilitado  && $importe != 0 ) ? "col-xl-2 col-12":"d-none"}}">
												<input hidden class="form-check-input" type="radio" name="tipo" id="radioSaldo" value="2" >
												<small hidden class="form-check-label" style="color:#49454F" for="radioSaldo">
													Saldo
												</small>
											</div>
											<div class="form-check {{( $mercadopago_habilitado  && $importe != 0 ) ? "col-xl-3 col-12":"d-none"}}">
												<input hidden class="form-check-input" type="radio" name="tipo" id="radioMercadoPago" value="3">
												<small hidden class="form-check-label" style="color:#49454F" for="radioMercadoPago">
													Mercado Pago
												</small>
											</div>
											<div class="form-check {{( $cuentacorriente_habilitado  && $importe != 0 ) ? "col-xl-3 col-12":"d-none"}}">
												<input hidden class="form-check-input" type="radio" name="tipo" id="radioCuentaCorriente" value="4" checked="checked">
												<small hidden class="form-check-label" style="color:#49454F" for="radioCuentaCorriente">
													Cuenta Corriente
												</small>
											</div>
										</div>
									</div>
								</div>
								@else
								<div class="row mb-2">
									<label class="gilroy-medium" style="font-size:15px;">Seleccioná un medio de pago</label>
								</div>
								<div class="row mb-2 mx-1">
									 <div class="col-12" id="radios_checked">
											<?php
											$importe = isset($cotizacion) ? $cotizacion->entity->importeTotal : '0';
											$importe = str_replace("$","",$importe);
											$importe = str_replace(".","",$importe);
											$importe = (int)$importe;
											?>
											<script>
												console.log({{$importe}} + {{$cuentacorriente_habilitado}});
											</script>
										<div class="row gilroy-medium">
											<div class="form-check {{( $importe != 0 ) ? "col-xl-3 col-12":"d-none"}}">
												<input class="form-check-input" type="radio" name="tipo" id="radioTarjeta" value="1">
												<small class="form-check-label" style="color:#49454F" for="radioTarjeta">
													Tarjeta de cr&eacute;dito
												</small>
											</div>
											<div class="form-check {{( $saldo_habilitado  && $importe != 0 ) ? "col-xl-2 col-12":"d-none"}}">
												<input class="form-check-input" type="radio" name="tipo" id="radioSaldo" value="2" checked="checked">
												<small class="form-check-label" style="color:#49454F" for="radioSaldo">
													Saldo
												</small>
											</div>
											<div class="form-check {{( $mercadopago_habilitado  && $importe != 0 ) ? "col-xl-3 col-12":"d-none"}}">
												<input class="form-check-input" type="radio" name="tipo" id="radioMercadoPago" value="3">
												<small class="form-check-label" style="color:#49454F" for="radioMercadoPago">
													Mercado Pago
												</small>
											</div>
											<div class="form-check {{( $cuentacorriente_habilitado  && $importe != 0 ) ? "col-xl-3 col-12":"d-none"}}">
												<input class="form-check-input" type="radio" name="tipo" id="radioCuentaCorriente" value="4">
												<small class="form-check-label" style="color:#49454F" for="radioCuentaCorriente">
													Cuenta Corriente
												</small>
											</div>
										</div>
									</div>
								</div>

								<div class="medio-saldo row mt-3" style="display:none">
									<div class="col-12">
										<div class="row">
											<div class="col-12 col-sm-7" style="width: auto;">
												<label class="text-correo-bold">Saldo disponible:  ${{number_format($saldo, 2, ',', '.')}}</label>
											</div>
											<div class="col-12 col-sm-5">
												<a href="javascript:void(0);" onclick="cargarSaldoModal('checkout_franquicia');"
													class="btn btn-correo-tertiary text-correo-semibold p-0" title="antes de continuar con el pago del pedido cargar más saldo..."
													> Recargar saldo</a>
											</div> 
										</div>
										<div class="row">
											<div class="noalcanza"><span></span></div>
										</div>
									</div>
								</div>
								<div class="medio-saldo-cct row mt-3" style="display:none">
									<div class="col-12">
										<div class="row">
											<div class="noalcanzaCct"><span></span></div>
										</div>
									</div>
								</div>
								@endif
								@endif
							</div>

							<div class="">
								{{ csrf_field() }}

								{{-- se mantiene el button submit hidden para que evalue el atributo required del tag <select> y se lo activa x evento click() --}}
								<button id=btnsubmit type=submit style="visibility:hidden;"></button>
							</div>
						</form>
					</div>
					
					<!-- <div class="row mt-auto bd-highlight justify-content-between mb-1"> -->
					<div class="mt-auto bd-highlight justify-content-between mb-1">
						<button type=button onclick="envio();" class="btn btn-correo-secondary botonDimensiones mt-2">
							Atrás
						</button >
						@if($cotiza)
						@if($orig_user->Franquicia === 0 )
						<button type="button" onclick="enviarForm()" class="btn btn-correo-primary botonDimensiones mt-2 d-lg-none {{ ($importe == 0 || !$cuentacorriente_habilitado) ? 'disabled' : '' }}">
							Generar
						</button>
						@else
						<button type="button" onclick="enviarForm()" class="btn btn-correo-primary botonDimensiones mt-2 d-lg-none {{( $importe == 0 ) ? 'disabled':''}}" id="btnPagar">
						Pagar
						</button>
						@endif
						@else
						<button type="button" onclick="$('#btnnc').click();" class="btn btn-correo-primary botonDimensiones mt-2 d-lg-none" id="btnPagar">
							Generar
						</button>
						@endif
					</div>

					<?php } ?>

				</div>
			</div>
		</div>
	</div>
</div>
	@include('modals_containers',['fade' => 'fade','size' => 'modal-md'])
	@include('mcr.footer2')
	<script type="text/javascript">
		@php
			$emarsys_info = App\Http\Controllers\ParametroController::getParametro('EMARSYS_INFO');
		@endphp
		idPedido = {{ $id_pedido}};
		@if ($emarsys_info && $emarsys_info == 'SI')
		var array = [];

		@foreach ($envios as $envio)
		var nroMaterialSap = {{$envio->codigo_de_material_SAP}};
		var precio =  {{ floatval(str_replace(',','.',$envio->precioUnitario)) }};
		array.push({"item": nroMaterialSap, "price":precio, "quantity": 1});
		@endforeach

		ScarabQueue.push(['setEmail', '{{ auth()->user()->email }}']);

		ScarabQueue.push(['cart', [
			...array
		]]);
		ScarabQueue.push(['go']);
		@endif

		$(function(){
			var mensajeSinSaldo = "<b>Saldo insuficiente. Podés recargar o seleccionar otro medio de pago</b>";
			var mensajeSinSaldoCct = "<b>Saldo insuficiente. Seleccioná otro medio de pago</b>";
			$('.medio-decidir').show();

			var saldo = '{{$saldo}}';
			var importeTotal = '{{isset($cotizacion) ? $cotizacion->entity->importeTotal : "0"}}';
			var saldoCCT = '{{$imp_descubierto}}';

			let valorSinSimbolo = importeTotal.replace('$', '');
			let valorSinPuntos = valorSinSimbolo.replace(/\./g, '');
			let valorConPuntoDecimal = valorSinPuntos.replace(',', '.');
			importeTotal = parseFloat(valorConPuntoDecimal);
			saldo = parseFloat(saldo);
			saldoCCT = parseFloat(saldoCCT);
			// importeTotal = Number(importeTotal.replace('.', '').replace(',', '.'));
			// saldo = Number(saldo.replace(".", "").replace(",", "."));

			$(".noalcanza span").html();
			$(".btn-arrow-siguiente").attr("disabled", false);
			if($( "#radioSaldo" ).prop('checked')) {
				if(saldo == '0,00'){
					$(".btn-arrow-siguiente").attr("disabled", "disabled");
					$(".noalcanza span").html(mensajeSinSaldo);
				}
				if(importeTotal > saldo ){
					$(".btn-arrow-siguiente").attr("disabled", "disabled");
					$(".noalcanza span").html(mensajeSinSaldo);
				}

				$('.medio-decidir').hide();
				$('.medio-saldo').fadeIn("slow");
				$('#medio').removeAttr('required');
			}

			$("input[name='tipo']:radio").change(function(){
				console.log($(this).val())
				// if($(this).val() === '2') {
				// 	$('.medio-saldo').fadeIn("slow");
				// }else{
				// 	$('.medio-saldo').fadeOut("slow");
				// }
				if($(this).val() === '1' || $(this).val() === '3') {
					$('.medio-saldo').fadeOut("slow");
					$('.medio-saldo-cct').fadeOut("slow");
			}
			});

			$( "#radioTarjeta" ).change(function () {
				$("#btnPagar").removeAttr("disabled");
				if ($("#radioTarjeta").prop('checked')) {
					$(".btn-arrow-siguiente").attr("disabled", false);
					// $('.medio-saldo').hide();
					$('.medio-decidir').fadeIn("slow");
					$('#medio').prop('required',true);
				}

				if ($("#radioSaldo").prop('checked')) {
					if(saldo == '0,00'){
						$(".btn-arrow-siguiente").attr("disabled", "disabled");
						$(".noalcanza span").html(mensajeSinSaldo);
					}
					if(importeTotal > saldo ){
						$(".btn-arrow-siguiente").attr("disabled", "disabled");
						$(".noalcanza span").html(mensajeSinSaldo);
					}

					$('.medio-decidir').hide();
					$('.medio-saldo').fadeIn("slow");
					$('#medio').removeAttr('required');
				}
			});
			$( "#radioMercadoPago" ).change(function () {
				$("#btnPagar").removeAttr("disabled");

			})
			$( "#radioCuentaCorriente" ).change(function () {
				if ($("#radioTarjeta").prop('checked')) {
					console.log("tets")
					$(".btn-arrow-siguiente").attr("disabled", false);
					$('.medio-decidir').hide();
					$('.medio-saldo-cct').fadeIn("slow");
					$('#medio').prop('required',true);
				}
				$('.medio-saldo').fadeOut("slow", function() {
                        $('.medio-saldo-cct').fadeIn("slow");
                    });
					
				if ($("#radioCuentaCorriente").prop('checked')) {
					if(importeTotal > saldoCCT ){
						//$(".btn-arrow-siguiente").attr("disabled", "disabled");
						$("#btnPagar").attr("disabled", "disabled");
						$(".noalcanzaCct span").html(mensajeSinSaldoCct);
					}
					else{
						$("#btnPagar").removeAttr("disabled");

					}
				}
				$('.medio-decidir').hide();
				// 	$('.medio-saldo-cct').fadeIn("slow");
					$('#medio').removeAttr('required');

			})
			$( "#radioSaldo" ).change(function () {
				$('.medio-saldo-cct').fadeOut("slow", function() {
							$('.medio-saldo').fadeIn("slow");
						});
						console.log("test1")

				if ($("#radioTarjeta").prop('checked')) {
					$(".btn-arrow-siguiente").attr("disabled", false);
					$('.medio-decidir').hide();
					$('.medio-saldo').fadeIn("slow");
					$('#medio').prop('required',true);
				}

				if ($("#radioSaldo").prop('checked')) {
					if(importeTotal > saldo ){
						//$(".btn-arrow-siguiente").attr("disabled", "disabled");
						$("#btnPagar").attr("disabled", "disabled");
						$(".noalcanza span").html(mensajeSinSaldo);
					}

					$('.medio-decidir').hide();
					// $('.medio-saldo').fadeIn("slow");
					$('#medio').removeAttr('required');
				}
			});
		});

		function revertirAnim(){
			$('#imgbolita').css('padding-left','0px');
		}

		function enviarForm(){
			<?php
			if ( $mercadopago_habilitado ) {
				?>
			var radio_index = 3;
				<?php
			}
			else {
				?>
			var radio_index = 2;
				<?php
			}  /* add line kb-144 */
			?>
			<?php if ( $mercadopago_habilitado ) {
				?>

			if ( $($("#radios_checked input")[2]).prop("checked") ) {

				//console.log('voy con MP');

				idPedido = {{ $id_pedido}}


				nroCliente = "{{ $nroClienteSaved }}"

				//console.log("nroClienteinicial: ", nroCliente );

				external_reference = nroCliente + '-' + idPedido + '-fran';
				var token = '{{csrf_token()}}';

				var data = {
					_token: token,
					pedido: idPedido,
					external_reference: external_reference
				};

				console.log(data);

				$.ajax({
					url: "{{ url('/mercadopago/webPagosMP') }}",
					type  : 'POST',
					data    : data,
					success : function (msg) {
						console.log('success', msg);
					},
				});

				//console.log('llamada por ajax');

				//return;
				modalMercadoPago();
			}

				<?php
			}
			?>

			<?php if ( $cuentacorriente_habilitado || $saldo_habilitado ) { ?>
			if ( $($("#radios_checked input")[radio_index]).prop("checked") ) {
				payCtaCte();
				return false;
			}

			<?php } ?>

			$('#btnsubmit').click();
		}

		$(document).ready(function(){
			activarLink('envio');
		});

		function envio(){
			location.href = "{{ url('/franquicias/pendientes')}}";
		}

		<?php if ( $mercadopago_habilitado ) { ?>
		var actionPrev;
		function modalMercadoPago() {
			var actionMP = $("#frm1").attr("data-action-mp");
			actionPrev = $("#frm1").attr("action");
			$("#frm1").attr("action", actionMP);
		}
		<?php } ?>
		<?php if ( $cuentacorriente_habilitado) { ?>
			<?php
			Session::forget('importe_total_envios');
			Session::put('importe_total_envios',((count($envios) > 0) ? $importe : 0));
			Session::save();
			?> 
		function payCtaCte() {
			loading();
			$("#pagar").attr("disabled", "disabled");
			jQuery.ajax({
				url: "{{ url('/franquicias/cuentacorriente/pago') }}",
				method  : 'POST',
				data    : { _token : '<?php echo csrf_token() ?>',
							pedido: idPedido},
				success : function (response) {
					if( response.error ) {
						switch( response.code ) {
							case "COD-BLOQ":
								$("#div_mensaje_cc_2").html(response.msg);
								$("#div_mensaje_cc").show();
								$("#div_mensaje_cc_3").show();
								$("#frm1").hide();
								unloading();
								break;
							case "COD-REI":
							case "COD-ERR":
							case "COD-IMPMAY":
							case "COD-CTADIS":
								$("#pagar").attr("disabled", false);
								$("#div_mensaje_cc_2").html(response.msg);
								$("#div_mensaje_cc").show();
								unloading();
								break;
							case "COD-OUT": window.location.href = "logout"; break;
							case "COD-LOG": window.location.href = "login"; break;
							case "COD-ENV": window.location.href = "envio"; break;
							case "COD-EXP": window.location.href = "sesion-expirada"; break;
							default: alert2(response.msg); unloading(); break;
						}
					}  else {
						$('#btncc').click();
						// window.location.href = "franquicias/cuentacorriente/payment";
					}
				},
				error: function (e, status)
				{
					unloading();
					$("#pagar").attr("disabled", false);
					alert2("Se ha producido un error, intenta nuevamente.");
				}
			});
		}
		<?php } ?>
	</script>
@endsection