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

<div class="container-fluid bg-correo-very-light-grey p-5 pt-3 pb-0">
	<div class="row justify-content-center">
		<div class="col-12 mx-5 d-flex bd-highlight">
			<h3 class=" me-auto p-2 bd-highligh text-correo-semibold">Realizá tu pago</h3>
			<small class="p-2 bd-highlight align-self-center gilroy-medium">Ítems cotizados: {{count($envios)}}</small>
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
								<th class="table-header" scope="col">Producto</th>
								<th class="table-header" scope="col">Integración</th>
								<th class="table-header" scope="col">N° de orden</th>
								@if(!isset($esSie) || (isset($esSie) && $esSie != true))
								<th class="table-header" scope="col">Origen</th>
								@endif
								<th class="table-header" scope="col">Destino</th>
								@if(isset($esSie))
								<th class="table-header" scope="col">Cantidad</th>
								@else
								<th class="table-header" scope="col">Peso<br><small>(informado)</small></th>
								<th class="table-header" scope="col">Peso<br><small>(volumétrico)</small></th>
								<th class="table-header" scope="col">Medidas<br><small>(Largo x Ancho x Altura)</small></th>
								@endif
								<th class="table-header" scope="col">Precio c/dto<br><small>(IVA incluído)</small></th>
									
									@if( $tiene_descuento)
										<!-- <th class="table-header" scope="col">Descuento<br><small>(precio lista sin IVA)</small></th> -->
									@endif

									@if( $texto_posicion)
										<th class="table-header" scope="col">Texto de posición</th>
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
												@if(substr($envios[$i]->tn, 0, 6) === '11111-')
													<i class="bi bi-envelope"></i>
												@elseif (substr($envios[$i]->tipo_producto, 0, 1) === 'T')
													<img class="" src="{{ asset('/mcr/img/telegrama.svg') }}" alt="Telegrama">
												@elseif ($envios[$i]->FullFilment === 1 || $envios[$i]->FullFilment === 0)
													{!! file_get_contents(public_path('icons/cart.svg')) !!}
												@else
													<img class="" src="{{ asset('/mcr/img/postal.svg') }}" alt="Encomienda">
												@endif
											</div>											
										</td>
										<td class="table-text text-center">
											<div>
												@if($envios[$i]->cli_grupo)
													{{ $envios[$i]->cli_grupo }}
												@else
													MiCorreo
												@endif
											</div>
										</td>
										<td class="table-text text-center">
											<div>
												@if($envios[$i]->orderNumber)
													{{ $envios[$i]->orderNumber }}
												@else
													-
												@endif
											</div>
										</td>
										@if(!isset($esSie) || (isset($esSie) && $esSie != true))
										<td class="table-text text-center">
											<div>
												@if(isset($esSie))
												{{ $envios[$i]->origen_calle }}
												@else
												{{ $envios[$i]->origen_provincia_nombre }}
												@endif
											</div>
										</td>											
										@endif
										<td class="table-text text-center">
											<div>
												@if(isset($esSie))
												{{ $envios[$i]->destino_nombre }}
												@else
												{{ $envios[$i]->destino_provincia_nombre }} - {{ $envios[$i]->destino_nombre  }}
												@endif
											</div>
										</td>
										@if(isset($esSie))
										<td class="table-text text-center">
											<div>
												{{ (int)($envios[$i]->cantidad) }}
											</div>
										</td>
										@else
										<td class="table-text text-center">
											<div>
												{{ number_format( (int)($envios[$i]->peso)/1000, 3, ',', '.') }}kg
											</div>
										</td>
										<td class="table-text text-center">
											<div>
												{{ number_format($envios[$i]->volumetrico, 3, ',', '.')  }}kg
											</div>
										</td>
										<td class="table-text text-center">
											<div>
												{{ intval($envios[$i]->largo) }}x{{ intval($envios[$i]->ancho) }}x{{ intval($envios[$i]->altura) }}cm
											</div>
										</td>
										@endif
										<td class="table-text text-center">
											<div>
												<?php 
													// precio unitario es total por ff
													$precioUnitario = floatval(str_replace(',', '.', $envios[$i]->precioTotal));
													$acumuladorSubtotal+= $precioUnitario;
												?>
										 
												${{ number_format($precioUnitario, 2, ',', '.')}}
 
											</div>
										</td>
										@if( $tiene_descuento )
												<!-- <td class="table-text text-center">
												<div>
													<?php 
														//$acumuladorDescuentos+= floatval(str_replace('$', '',$cotizacion->entity->listaDeEnviosAPreimponer[$i]->importeDescPosicion));
													?>
													{{ $cotizacion->entity->listaDeEnviosAPreimponer[$i]->importeDescPosicion }}
												</div>
											</td>  -->
										@endif
										@if( $texto_posicion )
											<td class="table-text text-center">
												<div>
													{{ $cotizacion->entity->listaDeEnviosAPreimponer[$i]->texto }}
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
									@if( $cotizacion->entity->importePickup )
										<span>Pickup:</span>		
									@endif
								</td>
								<td class="table-text text-center">
								&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 
								</td> 
								<td class="table-text text-center text-correo-semibold" title="Precio c/dto (IVA incluído)">
									@if (isset($esSie))
											{{$envios->importeTotal}}
									@else
										${{ number_format($acumuladorSubtotal, 2, ',', '.')}}
									@endif
									<br>
									<?php
										// comienzo cambio formato total
										$importeTotal = $envios->importeTotal;
										// Encontrar la posición de la primera coma desde el final
										$posicion_coma = strrpos($importeTotal, ',');

										// Separar la parte entera y la parte decimal
										$parte_entera = substr($importeTotal, 1, $posicion_coma - 1);
										$parte_decimal = substr($importeTotal, $posicion_coma + 1);

										// Reemplazar la coma por el punto en la parte entera
										$parte_entera = str_replace(',', '.', $parte_entera);

										// Formatear y mostrar el resultado
										$importeTotal = $parte_entera . ',' . $parte_decimal;
										$importeTotalNum = str_replace(',', '.', str_replace('.', '', $importeTotal));

										// fin cambio formato total
										$precioPickupConIVAyDescuentos = (float)$importeTotalNum - (float)$acumuladorSubtotal;
									?>
									@if( $cotizacion->entity->importePickup )
										<span class="mb-2">
											@if(number_format($precioPickupConIVAyDescuentos, 2, ',', '.') == "-0,00")
												{{"$0,00"}}
											@else
												${{ number_format($precioPickupConIVAyDescuentos, 2, ',', '.')}}
											@endif
										</span>
									@endif
								</td>
							</tr>
						</tbody>
					</table>
					@if( $cotizacion->entity->textoCab )
						<span class="mb-2">
							<?php 
							//comienzo explode string descuentos
							$textoCab = $cotizacion->entity->textoCab;

							// Separar el string en base a la barra ("/")
							$partes = explode('/', $textoCab);
							
							// Eliminar espacios en blanco al principio y al final de cada parte
							$textoCab1 = trim($partes[0]);
							$textoCab2 = count($partes) > 1 ?  trim($partes[1]) : "";
							
							// Mostrar las partes separadas
							// echo "Parte 1: " . $parte1 . "<br>";
							// echo "Parte 2: " . $parte2;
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
								Precio Total: ${{$importeTotal}}
							</span><br>
							<small>(con impuestos e IVA incluido)</small>
						</div>
						<div class="col-md-4 mt-auto pb-1 bd-highlight">
							<button type="button" onclick="enviarForm()" class="btn btn-correo-primary botonDimensiones d-none d-lg-block" id="btnPagar">
								Pagar
							</button>
						</div>
					</div>	
				</div>
				<div class="col-md-12 col-lg-8 order-lg-1 d-flex flex-column bd-highlight pt-3" style="min-height: 196px;">
					<div class="row bd-highlight">
						<?php $action_mp =""; ?>
						<?php if ( $mercadopago_habilitado ) { $action_mp = 'data-action-mp='.url('mercadopago/form').' '; } ?>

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
						<form action="{{ url('spsdecidir/form') }}" method="POST" id="frm1" {{$action_mp}} >
							<input type="hidden" id="datoextra" name="datoextra" value="{{$origen}}">
							@php
								Session::put('importe_final',((count($envios) > 0) ? $importeTotalNum : 0));
							@endphp
							<input type="hidden" id="importe_total" name="importe_total" value="{{$envios->importeTotal}}">
							<input type="hidden" id="id_pedido" name="id_pedido" value="{{$envios[0]['id_pedido']}}">
							@if(isset($_POST['id_envios']))
								<input type="hidden" id="id_envios" name="id_envios" value="{{$_POST['id_envios']}}">
							@endif
							@if(isset($nuevo_envios_seleccionados))
								@if($nuevo_envios_seleccionados)
									<input type="hidden" id="id_envios" name="id_envios" value=" {{ implode(';', $nuevo_envios_seleccionados) }}">
								@endif
							@endif
							<div class="col-12">
								<div class="row mb-2">
									<label class="gilroy-medium" style="font-size:15px;">Seleccioná un medio de pago</label>
								</div>
								<div class="row mb-2 mx-1">
									<div class="col-12" id="radios_checked">
											<?php
											$importe = $envios->importeTotal;
											$importe = str_replace("$","",$importe);
											$importe = str_replace(".","",$importe);
											$importe = (int)$importe;
											?>
										<div class="row gilroy-medium">
											<div class="form-check {{( $importe != 0 ) ? "col-xl-3 col-12":"d-none"}}">
												<input class="form-check-input" type="radio" name="tipo" id="radioTarjeta" value="1" checked="checked">
												<small class="form-check-label" style="color:#49454F" for="radioTarjeta">
													Tarjeta de cr&eacute;dito
												</small>
											</div>
											<div class="form-check {{( $saldo_habilitado  && $importe != 0 ) ? "col-xl-2 col-12":"d-none"}}">
												<input class="form-check-input" type="radio" name="tipo" id="radioSaldo" value="2">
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
												<label class="text-correo-bold">Saldo disponible: ${{number_format($saldo, 2, ',', '.')}}</label>
											</div>
											<div class="col-12 col-sm-5">
												<a href="javascript:void(0);" onclick="cargarSaldoModal('{{ isset($esSie) && $esSie ? 'checkoutSIE' : 'checkout' }}','{{ isset($esSie) && $esSie ? 'sie' : null }}');"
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
						<button type=button 
						onclick="@if(isset($esSie)) sie(); @else envio(); @endif"
						class="btn btn-correo-secondary botonDimensiones mt-2">
							Atrás
						</button >
						<button type="button" onclick="enviarForm()" class="btn btn-correo-primary botonDimensiones mt-2 d-lg-none" id="btnPagar">
							Pagar
						</button>
					</div>

					<?php } ?>

				</div>
			</div>
			@if($mostrar_mensaje_cc)
			<div class="row mx-3">
				<div class="col-lg-4 float-center" >
					<div class="panel panel-default">
						<div class="panel-heading" style="text-align: left;">
							Atención
						</div>
						<div class="panel-body" style="background-color: #e1e1e1; font-size: 10px;">
							<div class="table-responsive">
								<b>{{ $mensaje_cc }}</b>
							</div>
						</div>
					</div>
				</div>
			</div>
			@endif
		</div>
	</div>
</div>
	@include('modals_containers',['fade' => 'fade','size' => 'modal-md'])
	<script type="text/javascript">
		@php
			$emarsys_info = App\Http\Controllers\ParametroController::getParametro('EMARSYS_INFO');
		@endphp

		@if ($emarsys_info && $emarsys_info == 'SI')
		var array = [];

		@foreach ($envios as $envio)
		var nroMaterialSap = {{$envio->codigo_de_material_SAP != null && $envio->codigo_de_material_SAP != ''? $envio->codigo_de_material_SAP : 0}};
		var precio =  {{ floatval(str_replace(',','.',$envio->precioTotal)) }};
		array.push({"item": nroMaterialSap, "price":precio, "quantity": 1});
		@endforeach

		ScarabQueue.push(['setEmail', '{{ auth()->user()->email }}']);

		ScarabQueue.push(['cart', [
			...array
		]]);
		ScarabQueue.push(['go']);
		@endif

		$(function(){
			// var mensajeSinSaldo = "<b>Saldo insuficiente</b>";
			var mensajeSinSaldo = "<b>Saldo insuficiente. Podés recargar o seleccionar otro medio de pago</b>";
			var mensajeSinSaldoCct = "<b>Saldo insuficiente. Seleccioná otro medio de pago</b>";
			
			$('.medio-decidir').show();

			var saldo = '{{$saldo}}';
			var importeTotal = '{{$envios->importeTotal}}';
			var saldoCCT = '{{$imp_descubierto}}';
let valorSinSimbolo = importeTotal.replace('$', '');
let partes = valorSinSimbolo.split(',');
    let valorFormateado = partes.slice(0, -1).join('') + '.' + partes[partes.length - 1];

let valorFinal = parseFloat(valorFormateado);


			// console.log(parseFloat(saldo))
			console.log(valorFinal)
			importeTotal = valorFinal;
			saldo = parseFloat(saldo);
			saldoCCT = parseFloat(saldoCCT);
			// importeTotal = Number(importeTotal.replace('.', '').replace(',', '.'));
			// saldo = Number(saldo.replace(".", "").replace(",", "."));
			$(".noalcanza span").html();
			$(".btn-arrow-siguiente").attr("disabled", false);
			// if($( "#radioSaldo" ).prop('checked')) {
			// 	if(saldo == '0,00'){
			// 		$(".btn-arrow-siguiente").attr("disabled", "disabled");
			// 		$(".noalcanza span").html(mensajeSinSaldo);
			// 	}
			// 	if(importeTotal > saldo ){
			// 		$(".btn-arrow-siguiente").attr("disabled", "disabled");
			// 		$(".noalcanza span").html(mensajeSinSaldo);
			// 	}

			// 	$('.medio-decidir').hide();
			// 	$('.medio-saldo').fadeIn("slow");
			// 	$('.medio-saldo-cct').fadeIn("slow");
			// 	$('#medio').removeAttr('required');
			// }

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

				// if ($("#radioSaldo").prop('checked')) {
				// 	if(saldo == '0,00'){
				// 		$(".btn-arrow-siguiente").attr("disabled", "disabled");
				// 		$(".noalcanza span").html(mensajeSinSaldo);
				// 	}
				// 	if(importeTotal > saldo ){
				// 		$(".btn-arrow-siguiente").attr("disabled", "disabled");
				// 		$(".noalcanza span").html(mensajeSinSaldo);
				// 	}

				// 	$('.medio-decidir').hide();
				// 	$('.medio-saldo').fadeIn("slow");
				// 	$('.medio-saldo-cct').fadeIn("slow");
				// 	$('#medio').removeAttr('required');
				// }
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
				// console.log("test1")
				// console.log("saldo: "+saldo)
				// console.log("importe: "+importeTotal)
				// if ($("#radioTarjeta").prop('checked')) {
					// 	$(".btn-arrow-siguiente").attr("disabled", false);
					// 	$('.medio-decidir').hide();
					// 	$('.medio-saldo').fadeIn("slow");
					// 	$('#medio').prop('required',true);
					// }
					$('.medio-saldo-cct').fadeOut("slow", function() {
							$('.medio-saldo').fadeIn("slow");
						});

				if ($("#radioSaldo").prop('checked')) {
					if(importeTotal > saldo ){
						//$(".btn-arrow-siguiente").attr("disabled", "disabled");
						$("#btnPagar").attr("disabled", "disabled");
						$(".noalcanza span").html(mensajeSinSaldo);
					}else{
						$("#btnPagar").removeAttr("disabled");
					}
					// $('.medio-saldo-cct').fadeOut("slow");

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

				idPedido = {{ $envios[0]['id_pedido'] }}


						nroCliente = "{{ $nroClienteSaved }}"

				//console.log("nroClienteinicial: ", nroCliente );

				external_reference = nroCliente + '-' + idPedido + '-envio';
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
			// alert("testq");

			$('#btnsubmit').click();
		}

		$(document).ready(function(){
			activarLink('envio');
		});

		function envio(){
			location.href = "{{ url('/mis-envios')}}";
		}
		function sie(){
			location.href = "{{ url('/serviciosPostalesListado')}}";
		}

		<?php if ( $mercadopago_habilitado ) { ?>
		var actionPrev;
		function modalMercadoPago() {
			console.log('MP')
			var actionMP = $("#frm1").attr("data-action-mp");
			actionPrev = $("#frm1").attr("action");
			$("#frm1").attr("action", actionMP);
		}
		<?php } ?>
		<?php if ( $cuentacorriente_habilitado) { ?>
			<?php
			Session::forget('importe_total_envios');
			Session::put('importe_total_envios',((count($envios) > 0) ? $envios->importeTotal : 0));
			Session::save();
			?>
		function payCtaCte() {
			loading();
			$("#pagar").attr("disabled", "disabled");
			jQuery.ajax({
				url: "{{ url('/cuentacorriente/pago') }}",
				method  : 'POST',
				data    : { _token : '<?php echo csrf_token() ?>',
							id_pedido: "{{$envios[0]['id_pedido']}}"},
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
						window.location.href = "cuentacorriente/payment";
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
	
	@include('mcr.footer2')
@endsection
