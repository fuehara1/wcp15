@extends('layouts.app_correo')

@section('content')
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

</style>

<?php
	$nroClienteSaved = $nroCliente; 
?>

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
	$('#btnsubmit').click();
}


$(document).ready(function(){
	activarLink('envio');
});

function envio(){ 		
	location.href = "{{ url('envio')}}";
}

<?php if ( $mercadopago_habilitado ) { /* add line y fn-js kb-61 */ ?> 
var actionPrev;
function modalMercadoPago() {
	var actionMP = $("#frm1").attr("data-action-mp");
	actionPrev = $("#frm1").attr("action");
	$("#frm1").attr("action", actionMP);
}
<?php } ?>
<?php if ( $cuentacorriente_habilitado) { /* add if kb-144 */ ?>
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
<?php } /* end fn payCtaCte */ ?>
</script>		
    <div class="row">
                <div class="col-lg-12">
                   <h1 class="page-header"> Forma de pago</h1>
                 </div>
                <!-- /.col-lg-12 -->
    </div>
    <!-- Bootstrap Boilerplate... -->
    <div class="row">
        <div class="col-lg-12">  
            <!-- Current Envios -->
            @if (count($envios) > 0)
                <div class="panel panel-default">
                    <div class="panel-heading">
						@if ( count($envios) == 1) 
							Vas a pagar por el siguiente envío
						@else 
							Vas a pagar por los siguientes <span style="font-weight:bold;font-color:#254888;">{{count($envios)}}</span> envíos
						@endif 
                    </div>

                    <div class="panel-body">
                        <div class="table-responsive">
                        <table class="table table-striped envio-table">
                            <thead>
								<th>INTEGRACIÓN</th>
								<th>N° INTEGRACIÓN</th>
								<th>ORIGEN</th>
                                <th>DESTINO</th>
								<th>PESO<br>(kg)</th>
                                <th>LARGO<br>(cm)</th>
                                <th>ANCHO<br>(cm)</th>
                                <th>ALTURA<br>(cm)</th>
								<!--th>cantidad</th-->
								<th>PRECIO UNITARIO C/DTO<br>(IVA incluído)</th>

								@if( $tiene_descuento)
									<th>DESCUENTO<br>(precio lista sin IVA)</th>
								@endif
								@if( $texto_posicion)
									<th>TEXTO DE POSICIÓN</th>
								@endif	
                            </thead>
                            <tbody>
                                @for($i = 0; $i < count($envios); $i++)
                                
                                    <tr>
										@if($envios[$i]->cli_grupo)
											<td class="table-text"><div>{{ $envios[$i]->cli_grupo }} </div></td>
										@else
											<td class="table-text"><div>MiCorreo </div></td>
										@endif
										@if($envios[$i]->orderNumber)
											<td class="table-text"><div>{{ $envios[$i]->orderNumber }} </div></td>
										@else
											<td class="table-text"><div>- </div></td>
										@endif
										<td class="table-text"><div>{{ $envios[$i]->origen_provincia_nombre }} </div></td>
										<td class="table-text"><div>{{ $envios[$i]->destino_provincia_nombre }} - {{ $envios[$i]->destino_nombre  }}</div></td>
                                        <td class="table-text"><div>{{ (int)($envios[$i]->peso)/1000 }}</div></td>
                                        <td class="table-text"><div>{{ $envios[$i]->largo }}</div></td>
                                        <td class="table-text"><div>{{ $envios[$i]->ancho }}</div></td>
                                        <td class="table-text"><div>{{ $envios[$i]->altura }}</div></td>  
										<!--td class="table-text"><div>{{ $envios[$i]->cantidad }}</div></td-->
										<td class="table-text"><div>${{ $envios[$i]->precioUnitario }}</div></td>
										@if( $tiene_descuento )
											<td>
												{{ $cotizacion->entity->listaDeEnviosAPreimponer[$i]->importeDescPosicion }}
											</td>
										@endif	
										@if( $texto_posicion )
											<td>
												{{ $cotizacion->entity->listaDeEnviosAPreimponer[$i]->texto }}
											</td>
										@endif
                                    </tr>
                                @endfor
                            </tbody>
                        </table>
                         </div>    
                    </div>
					 <div class="panel-heading">
					 	@if( $cotizacion->entity->importePickup )
							Precio PickUp sin IVA: <span style="font-weight:bold;font-size:1.1em;font-color:#254888;">{{$cotizacion->entity->importePickup}}</span>
							<br>
						@endif

						@if( $cotizacion->entity->textoCab )
	                        <span style="font-weight:bold;font-size:1.1em;font-color:#254888;">
	                        	{{$cotizacion->entity->textoCab}}
	                        </span>
	                        <br>
                        @endif

                        @if( $cotizacion->entity->importeDescCab )
							Descuento total sin IVA: <span style="font-weight:bold;font-size:1.1em;font-color:#254888;">{{$cotizacion->entity->importeDescCab}}</span>
							<br>
						@endif

                        Precio Total incluido IVA: <span style="font-weight:bold;font-size:1.1em;font-color:#254888;">{{$envios->importeTotal}}</span>
                    </div>
                </div>
            @endif
        </div>
	<?php $action_mp =""; ?>
	<?php if ( $mercadopago_habilitado ) { $action_mp = 'data-action-mp='.url('mercadopago/form').' '; } ?>
	<div class="col-lg-12" style="display:none;" id="div_mensaje_cc">
		<div class="row">
			<div class="col-sm-12">
				<div class="alert alert-info" id="div_mensaje_cc_2"></div>
				<button type="button" id="div_mensaje_cc_3" class="btn btn-arrow-left2" style="display:none;margin-left:12px;background-color:#D9D9D9;color:#393939;" onclick="envio();">Atrás</button>
			</div>
		</div>
	</div>
	<?php if ( $cuentacorriente_bloqueada ) { ?>
	<div class="col-lg-12">
		<div class="row">
			<div class="col-sm-12">
				<div class="alert alert-info">Estimado cliente, su cuenta se encuentra momentáneamente interrumpida. Le pedimos por favor regularizar su deuda para poder seguir operando desde MiCorreo o bien comunicarse con nosotros. Muchas gracias.</div>
				<button type="button" class="btn btn-arrow-left2" style="margin-left:12px;background-color:#D9D9D9;color:#393939;" onclick="envio();">Atrás</button>					
				<br/><br/>
			</div>
		</div>
	</div>
	<?php } /* end if usuario_cuentacorriente_bloqueada */ else { ?> 
	<form action="{{ url('spsdecidir/form') }}" method="POST" id="frm1" {{$action_mp}} >
		<input type="hidden" id="datoextra" name="datoextra" value="envio">
		<input type="hidden" id="importe_total" name="importe_total" value="{{$envios->importeTotal}}">
		<div class="col-lg-12">			

			<div class="row">
				<label for="pago" class="control-label col-sm-4"><h4>Seleccioná el medio de pago</h4></label>

				<!-- div class="btn-group" data-toggle="buttons" --> <?php /* OJO AL CAMBIAR EL ORDEN DE LOS RARIOS, DE CAMBIARLO, VER funcion js enviarForm, los index de los checked */ ?>
				<div class="col-sm-8" id="radios_checked">

					<?php
						$importe = $envios->importeTotal;
						$importe = str_replace("$","",$importe);
						$importe = str_replace(".","",$importe);
						$importe = (int)$importe;
					?>
					
					<label class="btn btn-default" id="tarjeta" style="margin:8px;width:180px;float:left;{{  ( $importe != 0 ) ? "display:block":"display:none" }}">
						Tarjeta de cr&eacute;dito <input name="tipo" value="1" id="radioTarjeta" type="radio" checked="checked">
					</label>
				
					<label class="btn btn-default" id="saldo" style="margin:8px;width:180px;float:left;{{ ( $saldo_habilitado  && $importe != 0 ) ? "display:block":"display:none" }}">
						Saldo <input name="tipo" value="2" id="radioSaldo" type="radio">
					</label>

					<label class="btn btn-default" id="mercadopago" style="margin:8px;width:180px;float:left;{{ ( $mercadopago_habilitado  && $importe != 0 ) ? "display:block":"display:none" }}">
						Mercado Pago <input name="tipo" value="3" id="radioMercadoPago" type="radio"> 
					</label>
					
					<label class="btn btn-default" id="cuentacorriente" style="margin:8px;width:180px;float:left;{{ ( $cuentacorriente_habilitado  && $importe != 0 ) ? "display:block":"display:none" }}">
						Cuenta Corriente <input name="tipo" value="4" id="radioCuentaCorriente" type="radio">
					</label>
				</div>

				
				@if($mostrar_mensaje_cc)
					<div class="row">
					<div class="col-lg-4"></div>
					<div class="col-lg-4"></div>	
					<div class="col-lg-4 float-center" >
						<div class="panel panel-default">
							<div class="panel-heading" style="color: blue; text-align: left;">
								Atención
							</div>
							<div class="panel-body" style="background-color: #e1e1e1;">
								<div class="table-responsive">
									<b>{{ $mensaje_cc }}</b>
								</div>
							</div>
						</div>			
					</div>
					</div>
				@endif

			</div>

			<div class="medio-saldo" style="display:none">	
				<label for="tarjeta" class="col-sm-4 control-label" style="margin-top:20px;">Tu saldo </label>
				<div class="col-sm-3" style="border: 1px solid #ccc;padding: 25px;padding-left:50px; gmargin-bottom: 14px;margin-left:10px;padding-right:50px;">
					<div class="row">
							Es de $<span style="font-weight:bold;font-size:1.2em;">{{$saldo}}</span>
							<br>
							<br>
					</div>		
					<div class="row">
						<div class="noalcanza"><span></span></div>
						Si queres recargar tu saldo presiona <a href="javascript:void(0);" onclick="modalSaldo('checkout');" title="antes de continuar con el pago del pedido cargar más saldo...">aquí</a>  
					</div>	
				</div>
			</div>	
		
		<!-- /.col-lg-12 -->

			<div class="col-lg-12" style="margin-bottom:60px;margin-top:60px;clear:both">	
				{{ csrf_field() }}
				
				<div style="margin:0 auto; text-align:center;">
					<div style="width:500px;margin:0 auto; text-align:left;">
						
						<button type="button" class="btn btn-arrow-left2" style="background-color:#D9D9D9;color:#393939;" onclick="envio();">Atrás</button>	
						
						<button type="button"  class="btn btn-arrow-right btn-arrow-actual" onclick="return false"  style="">Forma de pago</button>
					
						<button type="button" class="btn btn-arrow-right btn-arrow-siguiente" onclick="enviarForm()" style="">Pagar</button>

						{{-- se mantiene el button submit hidden para que evalue el atributo required del tag <select> y se lo activa x evento click() --}}
						<button id=btnsubmit type=submit style="visibility:hidden;"></button>
					</div>

				</div>				

			</div>
		 </div>	
	</form>	
	<?php } ?> 
</div>

@include('modals_containers',['fade' => 'fade','size' => 'modal-lg'])
	
	
@endsection


    
