<style>
	.tituloCargarSaldo{
		font-size: 22px;
		font-family: "Gilroy-Semibold";
		color: #191919;
	}
	.subTituloCargarSaldo{
		font-size: 16px !important;
		font-family: "Gilroy-Medium";
		color: #191919;
	}
	.saldoActual{
		color: #152663 !important;
		font-family: "Gilroy-Bold";
		font-size: 15px;
		/* background-color: #eeeeee; */
		padding-left: 25px;

	}
	.saldoActual + div{
		color: #49454f !important;
		font-family: "Gilroy-Medium";
		font-size: 14px;
		/* background-color: #eeeeee; */
		padding-left: 25px;
	}
	select#tipo_saldoModal, #valorcargaModal{
		font-size: 14px !important;
		/* height: 83px !important; */
		/* width: 295px !important; */
	}
	select#tipo_saldoModal #optionTipoSaldo {
    /* background-color:#eeeeee;  */
    color: #191919; 
	font-size: 13px;
}
#optionTipoSaldo:checked,#optionTipoSaldo:hover {
      background-color: #eeeeee;
    }

.modal-content{
	/* height: 588px;
	width: 500px; */
	/* background-color:#fafafa ; */
}
.modal-dialog{
	display: flex;
            align-items: center;
            justify-content: center;
}
form{
	padding: 0px !important;
}
/* .paddingMedia {
                padding: 0 45px;
            }
@media (max-width: 350px) {
            .paddingMedia {
                padding: 0px;
            }
        } */
		/* .offset-md-2{
			margin-left: 20.666667%;
		} */

		@media (min-width: 768px) {
    .offset-md-2 {
		margin-left: 20.666667%;
    }
}

/* .form-floating > .form-select:focus ~ #recargarSaldoLabel,
.form-floating > .form-select:not(:placeholder-shown) ~ #recargarSaldoLabel {
	font-size: 16.47px;
 }
.form-floating > .form-control:focus ~ #recargarSaldoLabel,.form-floating > .form-control:not(:placeholder-shown) ~ #recargarSaldoLabel{
     font-size: 16.47px;
} */
</style>
<script>
		 

	function modalSaldo ( pantalla, extra ){

		// $.ajax({
        //         url: '/saldo/modal',
        //         type: 'GET',
        //         success: function(response) {
        //             $('#saldo-modal').html(response);
        //         },
        //         error: function(xhr) {
        //             console.error("Error al cargar el modal de saldo:", xhr);
        //         }
        //     });
        // }

		var modal_saldo = $("#contenedorModalSaldo").html();
		$("#mensajeModalFooterGen").hide();
		modal_saldo = modal_saldo.replace( /valorcarga/g, "valorcargaModal");
		modal_saldo = modal_saldo.replace( /alert-info/g, "alert-infoModal");
		modal_saldo = modal_saldo.replace( /carga_saldo/g, "carga_saldoModal");
		modal_saldo = modal_saldo.replace( /valor_diferencia/g, "valor_diferenciaModal");
		modal_saldo = modal_saldo.replace( /tipo_saldo/g, "tipo_saldoModal");
		modal_saldo = modal_saldo.replace( /cargaSaldo/g, "cargaSaldoModal");
		modal_saldo = modal_saldo.replace( /pantalla/g, "pantallaModal");
		modal_saldo = modal_saldo.replace( /otro/g, "datoModal");
		modal_saldo = modal_saldo.replace( /msgError/g, "msgErrorModal");
		
		console.log(" test:  ", pantalla,extra);
		// alert2(modal_saldo,'Aceptar');
		test123(modal_saldo,'Aceptar');
		//Asigno la pantalla desde donde viene
		if(pantalla != ''){
			$('#pantallaModal').val(pantalla);
 		}
		console.log(extra);
		if(extra!= ''){
			$('#datoModal').val(extra);
			$('#datoextra').val($('#datoModal').val());
		}

		$("#mensajeModalTitleGen").html("");
		$("#modalHeaderSaldo").html($("#modalHeaderSaldoOculto").html());

		

	}

	function cargarSaldo(pantalla){

		$('#carga_saldoModal').show();
		$('#valor_diferenciaModal').hide();

		if ($("#tipo_saldoModal").val()==''){
			$('#carga_saldoModal').fadeOut();
		} else {
			$('#carga_saldoModal').fadeIn();
		}

		switch($("#tipo_saldoModal").val()){

			case 'favor' :

				$('#valor_diferenciaModal').html('');
				$('#valorcargaModal').show();
				$('#valorcargaModal').val('');
				$('#valorcargaModal').focus();
				break;

			case 'faltante' :

				var v = '{{ $diferencia }}';
				v = v.replace('.',',');

				$('#valorcargaModal').val(v);
				$('#valor_diferenciaModal').show();
				$('#valor_diferenciaModal').html(v);
				$('#valorcargaModal').hide();

				break;

			case 'total':

				var v = '{{ $total }}';
				v= v.replace('.',',');

				$('#valorcargaModal').val(v);
				$('#valor_diferenciaModal').show();
				$('#valor_diferenciaModal').html(v);
				$('#valorcargaModal').hide();
				break;
		}

		if($("#tipo_saldoModal").val() != 'favor'){
			$('#carga_saldoModal').hide();
		}else{
			$('#carga_saldoModal').show();
		}


		$('#valorcargaModal').mask('99999999,00');

		$('#cargaSaldoModal input').on('keypress',function(e){
			return e.which !== 13;  {{-- /****evita que el enter dispare el form de carga****/ --}}
		});
	};

	function iraCarga(){

		var monto = jQuery("#valorcargaModal").val();
		// console.log('monto: '+monto);
		jQuery("#valorcargaModal").val( monto.replace(",",".") );
		// console.log(jQuery("#valorcargaModal").val());
 		$('#cargaSaldoModal').submit();

	}

	function borarRojo(obj){
	$(obj).removeClass('border border-danger');
	}
	function validaMontoModal(){
		
		$('#msgErrorModal').css('text-align', 'left');

		$('#alert-infoModal').hide();

		var monto = jQuery("#valorcargaModal").val();

		console.log( valCamposNE("#valorcargaModal"));

		monto = monto.replace(",",".");
		console.log('monto: '+monto);
		if(valCamposNE("#valorcargaModal")){
			$('#msgErrorModal').addClass('d-none');
			borarRojo('#valorcargaModal');
			if(monto.length > 9){
				$('#alert-infoModal').show();
				$('#alert-infoModal').html('El monto debe ser menor');
			}


			if(validar_numero(monto)){
				monto = parseFloat(monto);
				if(monto > 0){
					//smonto = $('#valorcarga').masked(monto.toString());
					iraCarga();
				}else{

					$('#alert-infoModal').show();
					$('#alert-infoModal').html('El monto debe ser mayor a 0 ');
				}

			}else{

				$('#alert-infoModal').show();
				$('#alert-infoModal').html('El monto no es válido');
			}
		}
		else{
			console.log("msg error")
			$('#msgErrorModal').removeClass('d-none');
		}
	}

	function checkout( ){
		$('#myModalGenerico').modal('toggle');
	}


	function test123(mensaje,fxaceptar,hash){
    var idcuerpo = ((hash!=undefined)&&(hash["idcuerpo"]!=undefined))?hash["idcuerpo"]:"mensajeModalBodyGen2";
	var idmodal = ((hash!=undefined)&&(hash["idmodal"]!=undefined))?hash["idmodal"]:"myModalGenerico1";
	var idbotones = ((hash!=undefined)&&(hash["idbotones"]!=undefined))?hash["idbotones"]:"mensajeModalFooterGen3";
	var idtitle = ((hash!=undefined)&&(hash["idtitle"]!=undefined))?hash["idtitle"]:"mensajeModalTitleGen";
	var lblTitle = ((hash!=undefined)&&(hash["lblTitle"]!=undefined))?hash["lblTitle"]:"Mensaje";	
	
	if (hash != undefined && hash['botonX'] != undefined) {
        $(".btn-close").css("display", hash['botonX']);
		//$('#btnX').css(hash['botonX']);
	}
	$("#"+idtitle).html(lblTitle);
	console.log(idtitle)
	console.log(lblTitle)

	var lblAceptar = ((hash!=undefined)&&(hash["lblAceptar"]!=undefined))?hash["lblAceptar"]:"Aceptar";
	var lblCancelar = ((hash!=undefined)&&(hash["lblCancelar"]!=undefined))?hash["lblCancelar"]:"Cancelar";
	
	var botones = '';
	
	// if ((hash!=undefined)&&(hash["entendido"]!=undefined)){
	// botones +='<p class="alineacion d-flex justify-content-center col-12"><input class="mx-2" type="checkbox" id="entendido" name="entendido">No volver a mostrar <label for="entendido"></p></label>';
	// }

    if ((hash!=undefined)&&(hash["fxCancelar"]!=undefined)){
		var onclickevento = "";
		if (hash["fxCancelar"] != " ")
		onclickevento = ' onclick="' + hash["fxCancelar"] + '" ';
		botones += '<button type="button" class="btn btn-correo-secondary" ' + onclickevento + ' data-bs-dismiss="modal">'+lblCancelar+'</button>';
	}
    
	// if (fxaceptar == undefined || fxaceptar == "")
	// botones += '<button type="button" class="btn btn-correo-primary" data-bs-dismiss="modal">'+lblAceptar+'</button>';
	// else
	// botones += '<button type="button" class="btn btn-correo-primary" onclick="'+ fxaceptar +'" data-bs-dismiss="modal">'+lblAceptar+'</button>';
	

	
	$(document).on('keypress', function(r){    if (r.keyCode==27){ $('#'+idmodal).modal('toggle')};  $(document).off('keypress');  })
	
	
	$("#"+idbotones).html(botones);
	$("#"+idcuerpo).html(mensaje);
	$("#"+idmodal).modal("show");
	$(".modal-content").fadeIn(500);

}
</script>
<link rel="stylesheet" href="{{ asset('mcr/css/estilos-inputs.css') }}">

<!-- Modal Saldo -->
<!-- MODALS GENERICOS -->
<div class="modal" id="dvModalSaldo" role="dialog" data-backdrop="static" >
	<div class="modal-dialog modal-md" >
		<div class="modal-content">
			<div class="modal-header" id="modalHeaderSaldo" >
			</div>
			<div class="modal-header2" id="modalHeaderSaldoOculto" style="display:none;" >
				<button type="button" class="close" data-dismiss="modal">&times;</button>
				<h4 class="modal-title" id="mensajeModalTitleGenSaldo" >Mensaje</h4>
			</div>
			<div class="modal-body" id="mensajeModalBodyGenSaldo" style="padding-top: 0px;margin-top: -55px;" >
			</div>
			<div class="modal-footer" id="mensajeModalFooterGenSaldo" style="display:none;" >
				<button type="button" class="btn btn-default" data-dismiss="modal">Aceptar</button>
			</div>
		</div>
	</div>
</div>
<!-- END MODALS -->


<!-- testeo modal -->
<div class="modal modal-md rounded p-3" id="myModalGenerico1" role="dialog" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog  modal-dialog-centered" id="modal-content">
      <div class="modal-content" style="border-radius: 25px;">
        <div class="modal-headers border-0" style="padding-bottom: 0;">
          {{-- <h5 class="fw-bold" id="mensajeModalTitleGen" ></h5> --}}
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body" style="padding-top: 0;">
          <div class="row mb-3">
            <div class="col-12 d-flex justify-content-center">
                <h5 class="fw-bold" id="mensajeModalTitleGen4" ></h5>
            </div>
            <div class=" ">
                <div class="col-12 d-flex justify-content-center">
                  <!-- <div class="text-center" id="mensajeModalBodyGen"></div> -->
                  <div class="col-12 text-center" id="mensajeModalBodyGen2"></div>
                </div>
            </div>
          </div>
        </div>
 
      </div>
    </div>
  </div> 
<!-- fin testeo modal -->
<div id="contenedorModalSaldo" style="display:none;" >
	<div class="row">
		<div class="col-12 d-flex justify-content-center">
		<!-- <h5 class="page-header fw-bold tituloCargarSaldo" onmouseover="$('#ayudatitulo').stop().fadeIn();" onmouseout="$('#ayudatitulo').stop().fadeOut()">Recargar saldo</h5> -->
		<h5 class="page-header tituloCargarSaldo" onmouseover="$('#ayudatitulo').stop().fadeIn();" onmouseout="$('#ayudatitulo').stop().fadeOut()">Recargar saldo</h5>
			<!-- <div>
				<div style="font-size: 0.8em;color: #999;"><span id="ayudatitulo" style="display:none">(<i>tu saldo</i> es el crédito en pesos ($) que tenés en nuestro sistema para realizar los pagos de tus envío)</span>&nbsp;&nbsp;</div>
			</div> -->
		</div>
	</div>

	@if ($mensaje)
		<div class="row text-center">
			<small class="col-12 alert alert-info subTituloCargarSaldo" style="font-size: 0.8em;padding: top 0;">
				{{$mensaje}}
			</small>
		</div>
	@endif
	{{--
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
	--}}
	<div class="row">
		<div class="col-12 alert alert-info" style="display:none;">
		</div>
	</div>

	<!-- kb-61 -->
	<?php if ( $mercadopago_habilitado ) { ?>
	<div class="row mb-2">
	<!-- <div class="col-12 " style="min-width: 400px;"> -->
	<!-- <div class="col-11 offset-1" > 27/2-->
	<div class="col-12 " >
		<div class="row mx-4 justify-content-center mb-2">
				<!-- Mercado PAGO  col-md-6--> 
				<div class="form-check offset-1 col-md-5  col-12">
				<div class="row">
				<!-- <div class="col-md-3 col-3 text-end "> 27/2-->
				<div class=" p-md-0 col-md-2 col-4 text-end ">
						<input class="form-check-input float-none" type="radio" name="tipo" id="radioMercadoPago" value="3" onclick="cargarSaldoCon(this);">
	
							</div>
							<!-- <div class="col-md-3 col-6 text-start">  27/2-->
							<div class="col-md-10 col-6 text-start">
							<label class="form-check-label" for="radioMercadoPago" id="mercadopago">
						Mercado Pago
					</label>
						</div>
					</div>
					<!-- <input class="form-check-input" type="radio" name="tipo" id="radioMercadoPago" value="3" onclick="cargarSaldoCon(this);">
					<label class="form-check-label" for="radioMercadoPago" id="mercadopago">
						Mercado Pago
					</label> -->
				</div>
				
				<!-- TARJETA col-md-6-->
				<div class="form-check offset-1 offset-md-0 col-md-5 col-12 p-md-0">
					<div class="row ps-md-3">
					<!-- <div class="col-md-3 col-3 text-end " >27/2 -->
					<div class="p-md-0 col-md-3 col-4 text-end " >
							<input class="form-check-input float-none" type="radio" name="tipo" id="radioTarjeta" value="1" onclick="cargarSaldoCon(this);">

							</div>
							<!-- <div class="col-md-3 col-6 text-start"> -->
							<div class="col-md-6 col-6 text-start">
							<label class="form-check-label" for="radioTarjeta" id="radioTarjeta" >
							Tarjeta
							</label>
						</div>
					</div>
					<!-- <input class="form-check-input" type="radio" name="tipo" id="radioTarjeta" value="1" onclick="cargarSaldoCon(this);">
					<label class="form-check-label" for="radioTarjeta" id="radioTarjeta" >
						Tarjeta
					</label> -->
				</div>

				{{--<div class="col-md-3 col-12">
					<button type=button onclick="checkout();" class="btn btn-correo-secondary">
						Atrás
					</button >
				</div>--}}
			</div>
			<!-- <div class="row mb-3">
				<div class="medio-saldo">
					<div class="row">
						<div class="col-12 col-md-6 saldoActual">
						Tu saldo actual es:  $<span style="font-weight:bold;">{{ $saldo }}.-</span>
						</div>
						<div class="col-12 col-md-6">
							@if ($monto != null  && $monto != 0)
								<div class="col-lg-12 v-alineacion">
									Monto del pedido: $<span style="font-weight:bold;">{{ $monto }}.-</span>
								</div>
							@endif
						</div>
					</div>
				</div>
			</div> -->
			<div class="row mb-3 paddingMedia">
				<div class="medio-saldo" style="text-align: start;">
				<!-- <div class="row col-9 offset-1 py-2" style="background-color: #eeeeee;padding: 10px 0px;border-radius: 7px; width:79.6%;"> -->
				<!-- <div class=" py-2" style="background-color: #eeeeee;padding: 10px 0px;border-radius: 7px; width:79.6%;"> -->
				<!--27/2 <div class=" py-2" style="background-color: #eeeeee;padding: 10px 0px;border-radius: 7px;"> -->
				<div class="col-md-7 offset-md-2 offset-3 col-6 py-2" style="background-color: #eeeeee;padding: 10px 0px;border-radius: 7px;">
						<div class="col-12 text-center  saldoActual p-0">
						Saldo actual:  $<span style="font-weight:bold;color:#152663">{{ $saldo }}</span>
						</div>
						<div class="col-12  p-0 text-center">
							@if ($monto != null  && $monto != 0)
								<div class="col-lg-12 v-alineacion">
								<?php
									$monto = number_format($monto, 2, ',', '.');
									// echo (float)$monto;
									?>
 								Total a pagar: $<span style="">{{ $monto }}</span>
								</div>
							@endif
						</div>
					</div>
				</div>
			</div>
		</div>
		
	</div>
	<script>
		function cargarSaldoCon(obj) {
			var val 	= $(obj).val();
			var url_t 	= "{{ url('/spsdecidir/form') }}";
			var url_m 	= "{{ url('/mercadopago/form-saldo') }}";
			if ( val == "1" ) {
				$("#cargaSaldo").attr("action", url_t);
			} else {
				$("#cargaSaldo").attr("action", url_m);
			}
			$("#cargaSaldo").show();
		}
	</script>
		<?php $display = "style='display:none;'"; } else { $display = ""; } ?>
			<!-- end kb-61 -->

	<div class="marco_saldo row ">
	<!-- <div class="col-12"> -->
	<!-- <div class="col-11 offset-1"> 27/2 -->
	<div class="col-12">
			
			<form action="{{ url('/spsdecidir/form') }}" id="cargaSaldo" method="POST" <?php echo $display; ?> >
				{{ csrf_field() }}
				<input type="hidden" name="tipo" value="1" id="tipoPago" >
				<input type="hidden" id="otro" name="otro" value="">
				<input type="hidden" id="datoextra" name="datoextra" value="">
				<input type="hidden" name="pantalla" value="dashboard" id="pantalla" >
				<div class="">
					{{--<div class="col-12 col-md-6">
						<label for="saldo" class=control-label">
							@if ($monto != null && $monto != 0 )
								<span style="font-size:0.8em;color:#999;">(Recargar diferencia o total de la operación del envío)</span>
							@endif
						</label>
					</div>--}}
					<div class="col-12 mb-3">
					<!-- <div class="paddingMedia form-group form-floating"> -->
					<div class="paddingMedia form-group form-floating col-md-7 offset-md-2 offset-3 col-6">
							<select class="form-select" name="tipo_saldo" id="tipo_saldo" onchange="cargarSaldo();" required>
								@if ($monto != null && $monto != 0)
									<option id="optionTipoSaldo" value="total">Monto igual al total</option>
									<option id="optionTipoSaldo" value="faltante">Monto restante para cubrir el total</option>
									<option  id="optionTipoSaldo"value="favor" selected="selected" >Otro monto</option>
								@else
									<option id="optionTipoSaldo" value="favor" selected="selected" >Cargar saldo a favor</option>
								@endif
							</select>
							<label id="recargarSaldoLabel" for="tipo_saldo" style="">Saldo a Cargar</label>
						</div>
						<small for="saldo" class="control-label">
							@if ($monto != null && $monto != 0 )
								<!-- <span style="font-size:0.8em;color:#999;">(Recargar diferencia o total de la operación del envío)</span> -->
							@endif
						</small>
	
						{{--<select name="tipo_saldo" id="tipo_saldo" onchange="cargarSaldo();"  class="form-control">
							@if ($monto != null && $monto != 0)
								<option value="total">Cargar valor igual al total de la compra</option>
								<option value="faltante">Cargar diferencia en el saldo para cubrir el total de la compra</option>
								<option value="favor" selected="selected" >Cargar saldo a favor</option>
							@else
								<option value="">Seleccioná...</option>
								<option value="favor" selected="selected" >Cargar saldo a favor</option>
							@endif
						</select >--}}
					</div>
				</div>
				<div class="row mb-3" id="carga_saldo">
					{{--<div class="col-12 col-md-6">
						<small for="saldo" class="control-label">Valor en pesos ($) de la carga (Ej. 200,50)</small>
					</div>--}}
					<div class="col-12 mb-3">
					<!-- <div class="paddingMedia form-group form-floating"> -->
					<div class="paddingMedia form-group form-floating col-md-7 offset-md-2 offset-3 col-6">
							<input id="valorcarga"  type="text" class="form-control" name="carga_saldo"
								   maxlength="14" placeholder="Valor de la Carga"
							>
							<label id="recargarSaldoLabel" for="cp" style="">Valor de la Carga</label>
						</div>
	
						{{--<label id="valor_diferencia"> </label>--}}
	
						<!-- <small for="saldo" class="control-label" style="font-size:0.8em;color:#999;">Valor en pesos ($) de la carga (Ej. 200,50)</small> -->
	
						<div id="msgError" class="d-none">
							<small class="text-danger fw-semibold">* Campo obligatorio</small>
						</div>
					</div>
				</div>
				<!-- Saldo anterior -->
				<!-- <div class="row mb-3">
					<div class="medio-saldo">
						<div class="row">
							<div class="col-12 col-md-6 saldoActual">
							Saldo actual:  $<span style="font-weight:bold;color:#152663">{{ $saldo }}.-</span>
							</div>
							<div class="col-12 col-md-6">
								@if ($monto != null  && $monto != 0)
									<div class="col-lg-12 v-alineacion">
									 Total a pagar: $<span style="font-weight:bold;">{{ $monto }}.-</span>
									</div>
								@endif
							</div>
						</div>
					</div>
				</div> -->
				<div class="row my-3">
					<div class="col-12 d-flex justify-content-center">
						<div class="form-group">
							<button type=button class="btn btn-correo-secondary" data-bs-dismiss="modal" aria-label="Close"  style="height: 44px;width: 124px;" >
								Atrás
							</button >
							<button type="button" class="btn btn-correo-primary" style="height: 44px;width: 124px;" onclick="validaMontoModal()">
								<!-- Pagar -->
								Siguiente
							</button>
						</div>
					</div>
				</div>
			</form>
		</div>
	</div>
</div>
