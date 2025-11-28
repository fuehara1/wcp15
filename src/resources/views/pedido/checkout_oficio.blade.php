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
		.botonDimensiones{
			width: 124px;
    		height: 44px;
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
	</style>

	<?php $cuentacorriente_habilitado = session("usuario_cuentacorriente_tiene", false); /* add line kb-144 */ ?>
	<?php $cuentacorriente_bloqueada = session("usuario_cuentacorriente_bloqueada", false); /* add line kb-144 */ ?>

	<div class="container-fluid bg-correo-very-light-grey p-5 pt-3 pb-0">
		<div class="row justify-content-center">
			<div class="col-12 mx-5 d-flex bd-highlight">
				<h3 class="me-auto p-2 bd-highligh text-correo-semibold">Realizá tu pago</h3>
				<small class="p-2 bd-highlight align-self-center gilroy-medium">Ítems cotizados: {{count($envios)}}</small>
			</div>
			<div class="col-12 mx-5">
				<small class="p-2 align-self-center gilroy-medium" style="font-size: 18px; color: var(--color-correo-tertiary);">Finalizado el pago descargá el comprobante desde la sección "mis comprobantes". Luego, tramitá el expediente judicial en el sistema correspondiente.</small>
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
										<th class="table-header" scope="col">Cámara</th>
										<th class="table-header" scope="col">Nº de expediente</th>
										<th class="table-header" scope="col">Año</th>
										<th class="table-header" scope="col">Cant. de gestiones</th>
										<th class="table-header" scope="col">Precio unitario</th>
		                            </thead>
		                            <tbody>
		                                @foreach ($envios as $envio)
		                                    <tr>
												<td class="table-text text-center"><div>{{ $envio->camara_oficio }}</div></td>
												<td class="table-text text-center"><div>{{ $envio->expe_oficio }} </div></td>
												<td class="table-text text-center"><div>{{ $envio->year_oficio }}</div></td>
												<td class="table-text text-center"><div>{{ (int)$envio->cantidad }}</div></td>
												<td class="table-text text-center"><div>${{ number_format((float)$envio->precioUnitario, 2, ',', '.')}}</td>  												
		                                    </tr>
		                                @endforeach
		                            </tbody>
		                        </table>
		                    </div>    
		                </div>
		            </div>
		        @endif
		    	<div class="row">
					<div class="col-md-12 col-lg-4 order-lg-2  d-flex flex-column">
						<div class="row mt-auto">
							<div class="col-md-8">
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
								?>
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
							@php
								$action_mp ="";
								if ( $mercadopago_habilitado ) { 
									$action_mp = 'data-action-mp='.url('mercadopago/form').' '; 
								}	
							@endphp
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
						
						@if ( $cuentacorriente_bloqueada )
						<div class="col-lg-12">
							<div class="row">
								<div class="col-sm-12">
									<div class="alert alert-info">
										Estimado cliente, su cuenta se encuentra momentáneamente interrumpida. Le pedimos por favor regularizar su deuda para poder seguir operando desde MiCorreo o bien comunicarse con nosotros. Muchas gracias.
									</div>
									<button type="button" class="btn btn-correo-tertiary" style="margin-left:12px;" onclick="envio();">Atrás
									</button>
									<br/>
								</div>
							</div>
						</div> 
						@else 
						
						<div class="row bd-highlight  mt-1">
							<form action="{{ url('spsdecidir/form') }}" method="POST" id="frm1" {{$action_mp}} >
								<input type="hidden" id="datoextra" name="datoextra" value="oficio">
								<input type="hidden" id="id_pedido" name="id_pedido" value="{{$envios[0]['id_pedido']}}">
								<div class="col-12 mx-3">			
									<div class="row mb-2">
										<label class="gilroy-medium" style="font-size:15px;">Seleccioná un medio de pago</label>
									</div>
									<div class="row mb-2 mx-1">
										<div class="col-12" id="radios_checked">
											<div class="row  gilroy-medium">
												<div class="form-check col-xl-3 col-12">
													<input class="form-check-input" name="tipo" value="1" id="radioTarjeta" type="radio" checked="checked">
													<label class="form-check-label" for="radioTarjeta">
														Tarjeta de crédito 
													</label>
												</div>
												<div class="form-check col-xl-2 col-12">	
													<input class="form-check-input" name="tipo" value="2" id="radioSaldo" type="radio">
													<label class="form-check-label" for="radioSaldo">
														Saldo
													</label>
												</div>
												<div class="form-check {{ $mercadopago_habilitado ? "col-xl-3 col-12":"d-none"}}">
													<input class="form-check-input" type="radio" name="tipo" id="radioMercadoPago" value="3">
													<label class="form-check-label" for="radioMercadoPago">
														Mercado Pago
													</label>
												</div>
												{{-- <div class="form-check {{ $cuentacorriente_habilitado ? "col-xl-3 col-12":"d-none"}}">
													<input class="form-check-input" type="radio" name="tipo" id="radioCuentaCorriente" value="4">
													<label class="form-check-label" for="radioCuentaCorriente">
														Cuenta Corriente
													</label>
												</div> --}}
											</div>	
										</div>
									</div>

									<div class="medio-saldo row mt-3" style="display:none">
										<div class="col-12">
											<div class="row">
												<div class="col-12 col-sm-7" style="width: auto;">
													<label class="text-correo-bold">
														Disponible: ${{$saldo}}
													</label>
												</div>	
												<div class="col-12 col-sm-5">
													<a href="javascript:void(0);" onclick="cargarSaldoModal('checkout_oficio','oficio');"
														class="btn btn-correo-tertiary text-correo-semibold p-0"title="antes de continuar con el pago del pedido cargar más saldo..."> Recargar saldo
													</a>
												</div>
											</div>
											<div class="row">
												<div class="noalcanza"><span></span></div>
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
						@endif

						<div class="mt-auto bd-highlight justify-content-between mb-1">
							<button type=button onclick="envio();" class="btn btn-correo-secondary botonDimensiones mt-2">
								Atrás
							</button >
							<button type="button" onclick="enviarForm()" class="btn btn-correo-primary botonDimensiones mt-2 d-lg-none" id="btnPagar">
								Pagar
							</button>
						</div>
					</div>
				</div>

			</div>
		</div>
	</div>
	@include('mcr.footer2')

	@include('modals_containers',['fade' => 'fade','size' => 'modal-lg'])

<script type="text/javascript">
$(function(){
 
		var mensajeSinSaldo = "<b>Saldo insuficiente</b>";
		$('.medio-decidir').show();
		
		
		var saldo = '{{$saldo}}';
		var importeTotal = '{{$envios->importeTotal}}';
		
		
		importeTotal = Number(importeTotal.replace('.', '').replace(',', '.'));
		saldo = Number(saldo.replace(".", "").replace(",", "."));
		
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
		
		$( "#radioTarjeta" ).change(function () {	
				if ($("#radioTarjeta").prop('checked')) {	
					$(".btn-arrow-siguiente").attr("disabled", false);
					$('.medio-saldo').hide();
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
			
		$( "#radioSaldo" ).change(function () {
			
				if ($("#radioTarjeta").prop('checked')) {
					$(".btn-arrow-siguiente").attr("disabled", false);
					$('.medio-decidir').hide();
					$('.medio-saldo').fadeIn("slow");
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
		
	
});
function revertirAnim(){
	$('#imgbolita').css('padding-left','0px');			
}
function enviarForm(){
	<?php if ( $mercadopago_habilitado ) { ?> var radio_index = 3; <?php } else { ?> var radio_index = 2; <?php }  /* add line kb-144 */ ?>	
	<?php if ( $mercadopago_habilitado ) { ?> if ( $($("#radios_checked input")[2]).prop("checked") ) { modalMercadoPago(); } <?php } /* add line kb-61 */ ?>
	<?php if ( $cuentacorriente_habilitado ) { ?> if ( $($("#radios_checked input")[radio_index]).prop("checked") ) { payCtaCte(); return false; } <?php } /* add line kb-144 */ ?>	
					$('#btnsubmit').click();
}
$(document).ready(function(){
	activarLink('servicios');
});
function envio(){ 		
	location.href = "{{ url('oficiosjudiciales')}}";
}
<?php if ( $mercadopago_habilitado ) { /* add line y fn-js kb-61 */ ?> 
var actionPrev;
function modalMercadoPago() {
	var actionMP = $("#frm1").attr("data-action-mp");
	actionPrev = $("#frm1").attr("action");
	$("#frm1").attr("action", actionMP);
}
<?php } ?>
<?php if ( $cuentacorriente_habilitado ) { /* add if kb-144 */ ?>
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
		data    : { _token : '<?php echo csrf_token() ?>'},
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
@endsection


    
