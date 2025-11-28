@extends('mcr.menu_completo')
@section('contenido_pagina')
	@include('svgs')
	<script type="text/javascript">
		$(function(){
			<?php if ( $method_post ) { ?>
			//$(".mercadopago-button").html("Abrir").css("background", "#0064b4").click();
			$(".mercadopago-button").html("Abrir").click();
			//document.getElementById("footer").classList.add("navbar-fixed-bottom");
			setTimeout( function() { $(".loadingMPForm").hide(); }, 1000);
			<?php } ?>
		});
		window.addEventListener('unload', function (e) {
			$.post(la_url + "/recupero",
				function (data) {
					//var res = JSON.parse(data);
					console.log('llamó al recupero');
				}
				);					 
			// var confirmationMessage = '¿Estás seguro de que quieres abandonar la página?';
			// (e || window.event).returnValue = confirmationMessage; // For IE and Firefox
			// return confirmationMessage; // For Safari
		});
	</script>
	<!--script src="{{ asset('js/envios.js') }}"></script-->
	<link rel="stylesheet" href="{{ asset('css/PedidosController/formulario-pago.css') }}" />
	<!-- nro-cliente, nro-oferta -->
	<div class="container-fluid bg-correo-very-light-grey p-5">
		<div class="row justify-content-center ">
			<div class="col-12 mx-5 ">
				<div>
					<h4 class="fw-semibold">MercadoPago</h4>
				</div>
			</div>
			<div class="col-12 pt-4 ">
				<div class="panel-body">
					<div class="row" >
						<div class="col-lg-12">
							<div class="panel-heading">
								Formulario de Pago
								<div style="display:inline;">
									<form action="{{ url('mercadopago/status') }}" id="formMP" method="POST" style="display:inline;">
										{{ csrf_field() }}
										<script src="https://www.mercadopago.com.ar/integrations/v1/web-payment-checkout.js" data-preference-id="{{$preference->id}}"></script>

									</form>
								</div>
							</div>
							<br/>
							<div style="font-size: 1em;color: #1c8895;">
								Si ya se acredito su pago en mercado pago, aguarde un instante,<br/>
								caso contrario pulse el bot&oacute;n abrir para cargar los datos o<br/>
								ir al <a class="btn btn-correo-tertiary" href="{{ url('message-home') }}">Inicio</a>
							</div>
						</div>
					</div>
					@include('common.errors')
						<div class="alert mensaje alert-info"></div>
					@if (session('status'))
						<div class="alert alert-success">{{ session('status') }}</div>
					@endif
					@if (session('warning'))
						<div class="alert alert-warning">{{ session('warning') }}</div>
					@endif
				</div>
			</div>
		</div>
	</div>
	@include('modals_containers',['fade' => 'fade','size' => 'modal-md'])

	@include('mcr.footer2')
@endsection