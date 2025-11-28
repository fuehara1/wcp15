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
<?php $cuentacorriente_habilitado = session("usuario_cuentacorriente_tiene", false); /* add line kb-144 */ ?>
<?php $cuentacorriente_bloqueada = session("usuario_cuentacorriente_bloqueada", false); /* add line kb-144 */ ?>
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
    <div class="row">
                <div class="col-lg-12">
                   <h1 class="page-header"> Forma de pago</h1>
                 </div>
                <!-- /.col-lg-12 -->
				<div class="col-xs-12">
					Ahora podes abonar tus oficios desde MiCorreo. Finalizando el pago, los mismo se tramitan en el Sistema DEOX. Recordá ingresar a la sección "mis comprobantes" para descargar el comprobante de pago en formato PDF.</br>
				</div>
    </div>
    <!-- Bootstrap Boilerplate... -->
    <div class="row">
        <div class="col-lg-12">  
            <!-- Current Envios -->
            @if (count($envios) > 0)
                <div class="panel panel-default">
                    <div class="panel-heading">
							Vas a pagar 
                    </div>

                    <div class="panel-body">
                        <div class="table-responsive">
                        <table class="table table-striped envio-table">
                            <thead>
								<th>Cámara</th>
								<th>Nro Expediente</th>
								<th>Año</th>
								<!--th>cantidad</th-->
								<th>Precio unitario</th>
                            </thead>
                            <tbody>
                                @foreach ($envios as $envio)
                                    <tr>
										<td class="table-text"><div>{{ $envio->camara_oficio }}</div></td>
										<td class="table-text"><div>{{ $envio->expe_oficio }} </div></td>
										<td class="table-text"><div>{{ $envio->year_oficio }}</div></td>
										<td class="table-text"><div>{{ $envio->precioUnitario }}</div></td>  												
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                         </div>    
                    </div>
					 <div class="panel-heading">
					 Precio Total (con impuestos e IVA incluido): <span style="font-weight:bold;font-size:1.1em;font-color:#254888;">{{$envios->importeTotal}}</span>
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
		<input type="hidden" id="datoextra" name="datoextra" value="oficio">
		<div class="col-lg-12">			

			<div class="row">
				<label for="pago" class="control-label col-sm-4"><h4>Seleccioná el medio de pago</h4></label>

				<!-- div class="btn-group" data-toggle="buttons" --> <?php /* OJO AL CAMBIAR EL ORDEN DE LOS RARIOS, DE CAMBIARLO, VER funcion js enviarForm, los index de los checked */ ?>
				<div class="col-sm-8" id="radios_checked">
					<label class="btn btn-default" id="tarjeta" style="margin:8px;width:180px;">
						Tarjeta de cr&eacute;dito <input name="tipo" value="1" id="radioTarjeta" type="radio" checked="checked">
					</label>
					<label class="btn btn-default" id="saldo" style="margin:8px;width:180px;">
						Saldo <input name="tipo" value="2" id="radioSaldo" type="radio"> 
					</label>
					<?php if ( $mercadopago_habilitado ) { ?>
					<label class="btn btn-default" id="mercadopago" style="margin:8px;width:180px;">
						Mercado Pago <input name="tipo" value="3" id="radioMercadoPago" type="radio"> 
					</label>								
					<?php } ?>
					
				</div>
				<!-- /div -->
			</div>
			<br>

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
						Si queres recargar tu saldo presiona <a href="javascript:void(0);" onclick="modalSaldo('checkout_oficio','oficio');" title="antes de continuar con el pago del pedido cargar más saldo...">aquí</a>  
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


    
