@extends('mcr.menu_completo')
@section('contenido_pagina')

@include('svgs')

<style>
.panel-body {
    padding: 0px;
}

label.control-label.col-sm-4 {
    text-align: right;
}

@media (max-width: 768px){
	label {
	   width: 100%; 
	}
}	
.req {
    margin-left: 10%;
    margin-top: 15px;
    font-size: 12px;
}

.switch-field {
  padding-bottom: 20px;
  overflow: hidden;
}

.switch-title {
  margin-bottom: 6px;
}

.switch-field input {
    position: absolute !important;
    clip: rect(0, 0, 0, 0);
    height: 1px;
    width: 1px;
    border: 0;
    overflow: hidden;
}

.switch-field label {
  float: left;
}

.switch-field label {
  display: inline-block;
  width: 70px;
  background-color: #f4f4f4; 
  color: rgba(0, 0, 0, 0.6);
  font-size: 14px;
  font-weight: normal;
  text-align: center;
  text-shadow: none;
  padding: 6px 14px;
  -webkit-box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.3), 0 1px rgba(255, 255, 255, 0.1);
  box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.3), 0 1px rgba(255, 255, 255, 0.1);
  -webkit-transition: all 0.1s ease-in-out;
  -moz-transition:    all 0.1s ease-in-out;
  -ms-transition:     all 0.1s ease-in-out;
  -o-transition:      all 0.1s ease-in-out;
  transition:         all 0.1s ease-in-out;
}

.switch-field label:hover {
    cursor: pointer;
}

.switch-field input:checked + label {
   -webkit-box-shadow: none;
    box-shadow: none;
  	border: 2px solid #165396;
}

.switch-field input:hover + label {
	border: 2px solid gray;
}

.switch-field label {
  border-radius: 4px 4px 4px 4px;
}

.tarjeta-ima{
	background-size: 58px;
	height: 40px;
	background-position: center;
	background-repeat: no-repeat;
	margin-right: 10px;
}
.form-group.form-floating .form-control:not(:placeholder-shown) + label,
  .form-group.form-floating .form-control.focused + label,
  .form-group.form-floating .form-control:focus + label,
  .form-group.form-floating .form-select:focus ~ label {	
    background-image: linear-gradient(to bottom, #fafafa 55%, white 45%);
    background-color: transparent !important; /* Anula el color de fondo de la mitad superior */

}


@media screen and (min-width: 993px) {
	.formulacioAncho{
		max-width: 724px;
	}
 /*     input#card_number{
		max-width: 354px;
		
	}
	#security_code{
		max-width: 221px;
	}
	#card_expiration_month, #card_expiration_year
	,#card_holder_doc_type, #card_holder_doc_number{
		max-width: 271px;

	}
	#card_holder_name{
		max-width: 566px;
	}*/
} 
</style>

<script src="https://live.decidir.com/static/v2.2/decidir.js"></script>

<script>
var templateurl = "formPago";
var eltoken = "<?php echo csrf_token() ?>";
var laurl= "{{ url('/') }}";
var msj_error = 'No se ha podido realizar la operación, por favor volvé a intentar en unos minutos.';
</script>

<script type="text/javascript">
const publicApiKey = "{{$public_key}}";
const urlSandbox = "{{$sandbox}}";
const inhabilitarCS = true;
const decidirSandbox = new Decidir(urlSandbox, inhabilitarCS);
decidirSandbox.setPublishableKey(publicApiKey);
decidirSandbox.setTimeout(0);//se configura sin timeout

// console.log(publicApiKey);
// console.log(urlSandbox);
// console.log(inhabilitarCS);
// console.log(decidirSandbox);
var modalHide = () => {
	$("#modalLoading").modal('hide');
}

//funcion para manejar la respuesta
function sdkResponseHandler(status, response) {
	if (status == '200' ||status == '201') {
		jQuery(".alert.mensaje").html('');
		var cn = jQuery("#card_number").val();
		var ori = jQuery("#pantalla_origen").val();
		var mp = jQuery("input.medio[type='radio']:checked").val();
		$("#pagardecidir").attr("disabled", "disabled");

		jQuery.ajax({
			url: "{{ url('/spsdecidir/pago') }}",
			method: 'POST',
			data:
			{
				 cn: cn,
				 t: response.id,
				 mp: mp,
				_token: '<?php echo csrf_token() ?>',
				id_pedido: '<?php echo $id_ped ?>',
				ori: ori
			},
			success: function (response) {
 				console.log("success", response);
			  	if( response.error == 0  ){
					// hide spinner
					$(".loading-spinner").attr('hidden', true);

					if(response["msg"] == "approved"){
						noBack();
						jQuery(".alert.mensaje").html("Pago realizado con exito.");
					}else{
						jQuery(".alert.mensaje").html('Error al pagar '+ response["msg"]);
						$("#pagardecidir").attr("disabled", false);
					}
					if(response.origen == 'checkout'){
						document.getElementById( "formulariocheckout" ).submit();
					}else if(response.origen == 'checkoutSIE'){
						document.getElementById( "formulariocheckoutSIE" ).submit();
					}else if(response.origen == 'checkout_oficio'){
						document.getElementById( "formulariocheckoutOficio" ).submit();
					}else if(response.origen == 'checkout_franquicia'){
						// alert(response.origen)

						document.getElementById( "formulariocheckoutFranquicias" ).submit();
					}else if(response.origen == 'SIE'){
						// alert(response.origen)

						document.getElementById( "formulariopaymentSIE" ).submit();
					}else if(response.pago == '1'){
						document.getElementById("formulariopayment").submit();
					}else if(response.pago == '2'){
						document.getElementById("formularioenvio").submit();
					}

			  	}else if( response.error == 2  ){

					jQuery(".alert.mensaje").html( "Pago: " + response["msg"] );
					$("#pagardecidir").attr("disabled", false);
			  	}else if( response.error == 3 || response.error == 6  ){

					jQuery(".alert.mensaje").html( response["msg"] );
					jQuery(".alert.mensaje").append( '<p> Por favor, volver a iniciar el proceso.</p>');
			  	}else if( response.error == 4  ){

					jQuery(".alert.mensaje").html( response["msg"] );
			  	}else if( response.error == 500  ){
					location.href = "{{ url('/') }}";
			  	}else{

					jQuery(".alert.mensaje").html(  "<p> Ha ocurrido un error. </p>" );
					jQuery(".alert.mensaje").append(  msj_error  );
			  	}

				// hide spinner
				$(".loading-spinner").attr('hidden', true);

			}, error   : function (e, status) {
				// hide spinner
				$(".loading-spinner").attr('hidden', true);

				console.log("error formulario-pago");
				//$("#pagar").attr("disabled", false);
				jQuery(".alert.mensaje").html(msj_error);
			}
		});

	} else {
		console.log("not-200", status);

		console.log("not-200 resp:", response);

		// hide spinner
		$(".loading-spinner").attr('hidden', true);

		var error = '';

		if( response == undefined || response.error == undefined ){
			jQuery(".alert.mensaje").html( msj_error );
			return;
		}

		if(response.error.length > 0){

			for( var i=0; i< response.error.length ; i++ ){

				if(response.error[i].error.type == 'invalid_card_number'){
					error += ' Número de tarjeta inválida <br>';
				}else if(response.error[i].error.type == 'empty_card_number'){
					error += 'Cargar Número de tarjeta <br>';
				}else if(response.error[i].error.type == 'empty_card_holder_name'){
					error += 'Cargar Nombre del titular <br>';
				}else if(response.error[i].error.type == 'invalid_expiry_date'){
					error += ' Fecha de vencimiento inválida <br>';
				}else{
					error += response.error[i].error.message + ' <br>';
				}
			}

			jQuery(".alert.mensaje").html( error );
		}else{
			jQuery(".alert.mensaje").html( msj_error );
		}
		 $("#pagardecidir").attr("disabled", false);

	}
}

$(document).ready(function(){
	@if ($metodo != 'saldo' )
		activarLink('envio');
	@else
		activarLink('saldo');
	@endif

	// hide spinner
	$(".loading-spinner").attr('hidden', true);

    $("#pagardecidir").click(function(){

		jQuery(".alert.mensaje").html('');

		if(checkFieldsComplete("form-decidir"))
			return false;

		$(this).attr("disabled", true);

		// show spinner
		$(".loading-spinner").attr('hidden', false);

		//loading("Pagando...");

		var mensaje = "";

		if ($("input.medio[type='radio']:checked").val() == "" || typeof $("input.medio[type='radio']:checked").val() === 'undefined') mensaje += "Seleccionar Tarjeta<br/>";

		if ($.trim($("#card_number").val()) == "") mensaje += "Cargar Número de Tarjeta<br/>";
		else if (validar_numero2($("#card_number").val())== false) mensaje += "Número de Tarjeta Inválido <br/>";

		if ($.trim($("#security_code").val()) == "") mensaje += "Cargar Código de Seguridad <br/>";
		else if (validar_numero2($("#security_code").val())== false) mensaje += "Código de Seguridad Inválido <br/>";

		if ($.trim($("#card_expiration_month").val()) == "") mensaje += "Mes de vencimiento Inválido<br/>";
		else if (validar_numero2($("#card_expiration_month").val())== false) mensaje += "Mes de vencimiento Inválido<br/>";

		if ($.trim($("#card_expiration_year").val()) == "") mensaje += "Año de vencimiento Inválido<br/>";
		else if (validar_numero2($("#card_expiration_year").val())== false) mensaje += "Año de vencimiento Inválido<br/>";

		if ($.trim($("#card_holder_name").val()) == "") mensaje += "Cargar Nombre del titular<br/>";
		else if (validar_nombres($("#card_holder_name").val()) == false) mensaje += "Nombre del titular Inválido<br/>";
		else if (!validar_nombres($.trim($("#card_holder_name").val()))) mensaje += "Nombre del titular Inválido<br/>";

		if ($.trim($("#card_holder_doc_number").val()) == "") mensaje += "Cargar Número de documento<br/>";
		else if (validar_numero2($("#card_holder_doc_number").val()) == false) mensaje += "Número de documento Inválido<br/>";
		else if ($.trim($("#card_holder_doc_number").val()) < 999999 ) mensaje += "Número de documento Inválido<br/>";

		if( mensaje != "" ){
			// show spinner
			$(".loading-spinner").attr('hidden', true);

			//unloading();
			jQuery(".alert.mensaje").html( mensaje );
			$("#pagardecidir").attr("disabled", false);
			return false;
		}

        //loading3('<span style="font-size:18px;text-align:left !important;" >Pagando...</span>',"<img src='{{ url('/') }}/img/cubitozoomgira.gif' style='width:65%;' />",undefined,'blink_text');


        //event.preventDefault();
		var form=document.querySelector('#form-decidir');
		if ($("#card_expiration_month").val().length === 1) {
        let expiration_month = '0' + $("#card_expiration_month").val();
        $("#card_expiration_month").val(expiration_month); // Actualizar el valor en el input
    }
		decidirSandbox.createToken(form, sdkResponseHandler);//formulario y callback

		//console.log(publicApiKey);
		//console.log(urlSandbox);
		//console.log(inhabilitarCS);
		//console.log('formulario: ', form, sdkResponseHandler, decidirSandbox);

		return false;
    });

    $('#card_number').mask('99999999999999999999');
    $('#card_expiration_month').mask('00');
    $('#card_expiration_year').mask('00');
    $('#card_holder_doc_number').mask('9999999999');

	$('#card_holder_name').mask('XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX',
			{'translation': {X: {pattern: /[A-Za-z ÑñáéíóúÁÉÍÓÚ]/}}});

    $('#card_number').focus();

});

function confirmar(){
	// let saldo=document.getElementById("checkoutBySaldo").val();
	// let saldoOf=document.getElementById("checkoutBySaldoOficio").val();
	// console.log(saldo)
	// console.log(saldoOf)
	confirm2("¿Estás seguro de cancelar el proceso de pago?",'abandonar();',undefined,{'lblTitle':'', 'lblCancelar':'Continuar','lblAceptar':'Cancelar pago'});
	return false;
}

function abandonar(){
	// loading("Cancelando pago...");
	// setTimeout("window.location.href='{{ url('/dashboard') }}';", 500);
	var extra = "{{ $extra }}";
	console.log(extra)

	var saldo = document.getElementById("btoSaldoAtras");
	var saldoOficio = document.getElementById("btoSaldoOficioAtras");
	var saldoFranquicia = document.getElementById("btoSaldoFranquiciaAtras");

	// if (saldo) {
	// 	loading("Cancelando pago...");
	// 	// setTimeout(checkoutBySaldo, 500);
	// 	setTimeout(window.location.href="{{ url('/') }}/mis-envios", 500);

	// } 
	// else if(saldoOficio) {
	// 	loading("Cancelando pago...");
	// 	setTimeout(window.location.href="{{ url('/') }}/oficiosjudiciales", 500);
	// }
	// else if(saldoFranquicia) {
	// 	loading("Cancelando pago...");
	// 	setTimeout(window.location.href="{{ url('/') }}/franquicias/pendientes", 500);
	// }
	// else{
	// 	console.log("error botones");
	// }
	if(extra == 'envio'){
		loading("Cancelando pago...");
		// setTimeout(checkoutBySaldo, 500);
		setTimeout(window.location.href="{{ url('/') }}/mis-envios", 500);
	}
	else if(extra == 'sie'){
		loading("Cancelando pago...");
		// setTimeout(checkoutBySaldo, 500);
		setTimeout(window.location.href="{{ url('/') }}/serviciosPostalesListado", 500);
	}
	else if(extra == 'oficio'){
		loading("Cancelando pago...");
		setTimeout(window.location.href="{{ url('/') }}/oficiosjudiciales", 500);
	}
	else if(extra == 'sfran'){
		loading("Cancelando pago...");
		setTimeout(window.location.href="{{ url('/') }}/franquicias/pendientes", 500);
	}
	else{
		loading("Cancelando pago...");
		setTimeout(window.location.href=document.referrer, 500);
	}
}

function checkout(){
	location.href = "{{ url('/checkout')}}";
}

function checkoutBySaldo(){
	document.getElementById("checkoutBySaldo").submit();
}

function checkoutBySaldoOficio(){
	document.getElementById("checkoutBySaldoOficio").submit();
}

function noBack(){
	jQuery(".btn-arrow-left.btn-arrow-cancelar").prop("disabled",true);
	jQuery(".btn-arrow-left2.btn-arrow-siguiente").prop("disabled",true);
	jQuery(".btn-arrow-left.btn-arrow-cancelar").prop("onclick","");
	jQuery(".btn-arrow-left2.btn-arrow-siguiente").prop("onclick","");
	return false;
}

function atras(){
	document.getElementById( "formulariocheckoutFranquicias" ).submit();

}
</script>
<script src="{{ asset('js/envios.js') }}?v={{ filemtime(public_path('js/envios.js')) }}"></script>
<link rel="stylesheet" href="{{ asset('css/PedidosController/formulario-pago.css') }}?v={{ filemtime(public_path('css/PedidosController/formulario-pago.css')) }}" />
<link rel="stylesheet" href="{{ asset('mcr/css/estilos-inputs.css') }}?v={{ filemtime(public_path('mcr/css/estilos-inputs.css')) }}">

<div class="minHContainer bg-correo-very-light-grey">
	<div class="row justify-content-center px-5 g-0">
		<div class="col-12 mx-5 ">
			<div>
				@if ($metodo != 'saldo' )
					<h3 class="mt-3">Confirmar pago | Formulario de Pago</h3>
				@else
					<h3 class="mt-3">Confirmar pago | Formulario de carga de saldo</h3>
				@endif
 			</div>
		</div>
		<div class="col-12 pt-2">
			<div class="row">
				<form action="{{ url('/payment') }}" id="formulariopayment" method="GET" >
					<input type="hidden" name="tipoPedido" id="tipoPedido" value="{{$extra}}">
					<input type="hidden" name="id_pedido" value="{{$id_ped}}">
					{{ csrf_field() }}
					{{ method_field('payment_decidir') }}
				</form>
				<form action="{{ url('/message-home') }}" id="formularioenvio" method="GET" >
					{{ csrf_field() }}
					{{ method_field('payment_saldo') }}
				</form>
				<form action="{{ url('/checkout') }}" id="formulariocheckout" method="GET" >
					{{ csrf_field() }}
					{{ method_field('formulario_checkout') }}
				</form>
				<form action="{{ url('/checkoutSIE') }}" id="formulariocheckoutSIE" method="GET" >
					{{ csrf_field() }}
					{{ method_field('formulario_checkout') }}
				</form>
				<form action="{{ url('/checkout_oficio') }}" id="formulariocheckoutOficio" method="GET" >
					{{ csrf_field() }}
					{{ method_field('formulario_checkout') }}
				</form>
				<form action="{{ url('/franquicias/checkout') }}" id="formulariocheckoutFranquicias" method="GET" >
					{{ csrf_field() }}
					{{ method_field('formulario_checkout') }}
				</form>
				<form action="{{ url('/paymentSIE') }}" id="formulariopaymentSIE" method="GET" >
					<input type="hidden" name="tipoPedido" id="tipoPedido" value="{{$extra}}">
					<input type="hidden" name="id_pedido" value="{{$id_ped}}">
					{{ csrf_field() }}
					{{ method_field('formulario_checkout') }}
				</form>
				<form action="#" id="form-decidir" {{-- onsubmit="sendFormFunc()" --}} >
					<input type="hidden" id="pantalla_origen" class="pantalla_origen" name="pantalla_origen" value="{{ $pantalla_origen }}"  />
					<div class="row">
						<div class="medio-decidir" >
							<label for="tarjeta" class=" control-label col-sm-4" style="margin-top:20px;"></label>
							<div class="col d-flex justify-content-center">
								<div class="switch-field">
									<div class="switch-title">¿Con qué tarjeta vas a abonar?</div>
									@foreach ($medios as $medio)
										<input title="{{ $medio->nombre }}" type="radio" id="switch_{{ $medio->nombre }}" class="medio" name="medio" value="{{ $medio->id_medio }}"  />
										<label title="{{ $medio->nombre }}" for="switch_{{ $medio->nombre }}" class="tarjeta-ima" style="background-image: url(' {{ url('/') }}{{ $medio->logo }}'); "></label>
									@endforeach

								</div>
							</div>
						</div>
					</div>
					<div class="container formulacioAncho">
					<div class="row justify-content-center">
						<div class="col-12 col-md-4 col-lg-5 mb-2">
							<div class="form-group form-floating">
								<input id="card_number" type="text" class="form-control" name="card_number"
									   data-decidir="card_number" size="20" maxlength="20" pattern="[0-9]{1,20}$" placeholder="Número de tarjeta (XXXXXXXXXXXXXXXXXXXX)"
									   data-checkfield="true"
								>
								<label for="card_number">Número de tarjeta</label>
							</div>
						</div>
						<div class="col-12 col-md-4 col-lg-3 mb-2">
							<div class="form-group form-floating">
								<input id="security_code" type="text" class="form-control" name="security_code"
									   data-decidir="security_code" maxlength="4" size="4" placeholder="Código de seguridad (XXXX)"
									   data-checkfield="true"
								>
								<label for="security_code">Código de seguridad</label>
							</div>
						</div>
					</div>
					<div class="row justify-content-center">
						<div class="col-12 col-md-4 col-lg-4 mb-2">
							<div class="form-group form-floating">
								<input id="card_expiration_month" type="text" class="form-control" name="card_expiration_month"
									   data-decidir="card_expiration_month" size="2" maxlength="2" pattern="[0-9]{1,2}$"  placeholder="Mes de vencimiento (MM)"
									   data-checkfield="true"
								>
								<label for="card_expiration_month">Mes de vencimiento</label>
							</div>
						</div>
						<div class="col-12 col-md-4 col-lg-4 mb-2">
							<div class="form-group form-floating">
								<input id="card_expiration_year" type="text" class="form-control" name="card_expiration_year"
									   data-decidir="card_expiration_year" size="2" maxlength="2" pattern="[0-9]{1,2}$"  placeholder="Año de vencimiento (AA)"
									   data-checkfield="true"
								>
								<label for="card_expiration_year">Año de vencimiento</label>
							</div>
						</div>
					</div>
					<div class="row justify-content-center">
						<div class="col-12 col-md-8 mb-2">
							<div class="form-group form-floating">
								<input id="card_holder_name" type="text" class="form-control" name="card_holder_name"
									   data-decidir="card_holder_name" size="65" maxlength="65" placeholder="Nombre del titular"
									   data-checkfield="true"
								>
								<label for="card_holder_name">Nombre del titular</label>
							</div>
						</div>
					</div>
					<div class="row justify-content-center">
						<div class="col-12 col-md-4 col-lg-4 mb-2">
							<div class="form-group form-floating">
								<select class="form-select" id="card_holder_doc_type" name="card_holder_doc_type" data-decidir="card_holder_doc_type" data-checkfield="true">
									<option value="dni">DNI</option>
								</select>
								<label for="card_holder_doc_type">Tipo de documento</label>
							</div>
						</div>
						<div class="col-12 col-md-4 col-lg-4 mb-2">
							<div class="form-group form-floating">
								<input id="card_holder_doc_number" type="text" class="form-control" name="card_holder_doc_number"
									   data-decidir="card_holder_doc_number" size="10" maxlength="10" pattern="[0-9]{1,10}$" placeholder="Número de documento (XXXXXXXXXX)"
									   data-checkfield="true"
								>
								<label for="card_holder_name">Número de documento</label>
							</div>
						</div>
					</div>
					<div class="row mb-2 text-start">
						<div class="col-12">
							<div id="form-decidir-errors" class="d-none">
								<small class="text-danger fw-semibold">* Campo obligatorio</small>
							</div>
						</div>
					</div>
					</div>
					<div class="row mb-2 text-start">
						<div class="col-12">
							<!-- Display Validation Errors -->
							@include('common.errors')

							<div class="alert mensaje alert-info" >
							</div>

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
						</div>
					</div>
					<div class="container formulacioAncho mb-2">
						<div class="col-md-12 row justify-content-center pt-4">
							@if ($metodo != 'saldo')

								<!-- <div class="col-12 col-md-6 text-md-start text-center my-2">
									<button type=button onclick="confirmar()" class="btn btn-correo-tertiary">
										Cancelar
									</button >
								</div>
								<div class="col-12 col-md-3 text-md-end text-center my-2">
									@if ($extra != 'oficio')
										<button style="width: 124px;"type="button" id="btoSaldoAtras" onclick="checkoutBySaldo();" class="btn btn-correo-secondary">
											Atrás
										</button>
									@else
										<button style="width: 124px;"type="button" id="btoSaldoOficioAtras" onclick="checkoutBySaldoOficio();" class="btn btn-correo-secondary">
											Atrás
										</button>
									@endif
								</div>

								<div class="col-12 col-md-3 text-md-start text-center my-2 px-0">
									<button style="width: 124px;"id="pagar" value="Generar Token" type="button" class="btn btn-correo-primary">
										Confirmar
										<span class="loading-spinner spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
									</button>
								</div> -->
								<div class="me-md-5 col-12 col-md-3 text-md-end text-center my-2">
									<button type=button onclick="confirmar()" class="btn btn-correo-tertiary">
										Cancelar
									</button >
								</div>
								<div class="col-12 col-md-3 text-md-end text-center my-2">
									@if ($extra == 'oficio')
										<button style="width: 124px;"type="button" id="btoSaldoOficioAtras" onclick="window.location.href='{{ asset('oficiosjudiciales') }}'" class="btn btn-correo-secondary">
											Atrás
										</button>
									@elseif ($extra == 'sie')
										<button style="width: 124px;"type="button" id="btoSaldoAtras" onclick="window.location.href='{{ asset('serviciosPostalesListado') }}'"  class="btn btn-correo-secondary">
											Atrás
										</button>
									@else
										<button style="width: 124px;"type="button" id="btoSaldoAtras" onclick="window.location.href='{{ asset('mis-envios') }}'"  class="btn btn-correo-secondary">
											Atrás
										</button>
									@endif
								</div>

								<div class="col-12 col-md-3 text-md-start text-center my-2 px-0">
									<button style="width: 124px;"id="pagardecidir" value="Generar Token" type="button" class="btn btn-correo-primary">
										Confirmar
										<span class="loading-spinner spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
									</button>
								</div>
							@else
 

								<!-- <div class="col-12 col-md-6 text-md-start text-center my-2">
									<button type=button onclick="confirmar()" class="btn btn-correo-tertiary">
										Cancelar
									</button >
								</div>
								<div class="col-12 col-md-3 text-md-end text-center my-2">
									@if ($extra != 'oficio')
										<button type="button" style="width: 124px;"id="btoSaldoAtras" onclick="checkoutBySaldo();" class="btn btn-correo-secondary">
											Atrás
										</button>
									@else
										<button type="button" style="width: 124px;"id="btoSaldoOficioAtras" onclick="checkoutBySaldoOficio();" class="btn btn-correo-secondary">
											Atrás
										</button>
									@endif
								</div>
								<div class="col-12 col-md-3 text-md-start text-center my-2 px-0">
									<button id="pagar" style="width: 124px;" value="Generar Token" type="button" class="btn btn-correo-primary">
										Confirmar
										<span class="loading-spinner spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
									</button>
								</div> -->
								<div class="me-md-5 col-12 col-md-3 text-md-end text-center my-2">
									<button type=button onclick="confirmar()" class="btn btn-correo-tertiary">
										Cancelar
									</button >
								</div>
								<div class="col-12 col-md-3 text-md-end text-center my-2">
									@if ($extra == 'sfran')
										<button type="button" style="width: 124px;"id="btoSaldoFranquiciaAtras" onclick="window.location.href='{{ asset('franquicias/pendientes') }}'" class="btn btn-correo-secondary">
											Atrás
										</button>
									@elseif ($extra == 'oficio')
										<button type="button" style="width: 124px;"id="btoSaldoOficioAtras" onclick="window.location.href='{{ asset('oficiosjudiciales') }}'" class="btn btn-correo-secondary">
											Atrás
										</button>
									@elseif ($extra == 'envio')
									<button type="button" style="width: 124px;"id="btoSaldoOficioAtras" onclick="window.location.href='{{ asset('mis-envios') }}'"  class="btn btn-correo-secondary">
											Atrás
										</button>
									@elseif ($extra == 'sie')
										<button type="button" style="width: 124px;"id="btoSaldoOficioAtras" onclick="window.location.href='{{ asset('serviciosPostalesListado') }}'"  class="btn btn-correo-secondary">
											Atrás
										</button>
									@else
										<button type="button" style="width: 124px;"id="btoSaldoAtras" onclick="window.location.href=document.referrer"  class="btn btn-correo-secondary">
											Atrás
										</button>
									@endif
								</div>
								<div class="col-12 col-md-3 text-md-start text-center my-2 px-0">
									<button id="pagardecidir" style="width: 124px;" value="Generar Token" type="button" class="btn btn-correo-primary">
										Confirmar
										<span class="loading-spinner spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
									</button>
								</div>
							@endif
						</div>
					</div>
				</form>

			<form action="{{ url('review/misEnviosCheckoutCla') }}" id="checkoutBySaldo" method="POST">
				@if(isset($_POST['id_envios']))
				<input type="hidden" id="id_envios" name="id_envios" value="{{$_POST['id_envios']}}">
				@endif
				<input type="hidden" value="{{ $id_ped }}" name="id_ped">
				{{ csrf_field() }}
				{{-- method_field('formulariotarjeta') --}}
			</form>
			<form action="{{ url('review/checkout_oficio') }}" id="checkoutBySaldoOficio" method="GET">
				<input type="hidden" value="{{ $id_ped }}" name="id_ped">
				{{ csrf_field() }}
				{{ method_field('formulariotarjeta') }}
			</form>
		</div>

	</div>
</div>
@include('modals_containers',['fade' => 'fade','size' => 'modal-md'])

@include('mcr.footer2')
@endsection