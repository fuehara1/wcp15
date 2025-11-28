@extends('mcr.menu_completo')
@section('contenido_pagina')
<script>
	var templateurl = "review";
	var eltoken = "<?php echo csrf_token() ?>";
	var laurl= "{{ url('/') }}";

	function desactivar(){
		$("#pagar").attr("disabled", "disabled");
		$("#pagar").css("cursor", "not-allowed");
		
		$("#cancelar").attr("disabled", "disabled");
		$("#cancelar").css("cursor", "not-allowed");
		return true;
	}

	function confirmar() {
		confirm2("¿Estás seguro de cancelar el proceso de pago?", 'abandonar();', undefined, {
			'lblTitle': '',
			'lblCancelar': 'Continuar',
			'lblAceptar': 'Cancelar pago'
		});
		//abandonar();
		return false;
	}

	function abandonar(){
		loading();
		setTimeout(checkoutBySaldo, 500);
	}

	function checkout(){ 
		location.href = "{{ url('checkout')}}";
	}

	function checkoutBySaldo() {
		document.getElementById("checkoutBySaldo").submit();
		//alert('en mantenimiento..');
	}
</script>
<script src="{{ asset('js/envios.js') }}"></script>

<div class="container-fluid bg-correo-2 p-5">
	<div class="row justify-content-center ">
		<div class="col-12 mx-5 ">
			<div>
				<h4 class="fw-semibold">Pago con Saldo - {{$id_ped}}</h4>
			</div>
		</div>

		<div class="col-12 pt-4 ">
			<div class="panel-body">
				<div class="row" >
					<div class="col-lg-12">
						<div class="panel panel-default">
							<div class="panel-body">
								<div class="table-responsive">
									@if ($monto != null)
										<p>Monto Total: {{ $monto }}</p>
									@endif

									@if ($saldo != null)
										<p>Saldo Actual: {{ $saldo }}</p>
									@endif

									@if ($mensaje != null)
										<p>{{ $mensaje }}</p>
									@endif

								</div>
							</div>
						</div>
					</div>
				</div>

				@if ($error != 1)
					<form action="{{ url('/payment') }}" method="GET" onsubmit="desactivar();">
				@else
					<form action="{{ url('/saldo') }}" method="POST">
				@endif

				<div class="row mb-2">
					<div class="col-12 row justify-content-center pt-4">
						<div class="col-12 col-md-6 text-md-start text-center my-2">
							<button id="cancelar" type=button onclick="confirmar()" class="btn btn-correo-tertiary">
								Cancelar
							</button >
						</div>
						<div class="col-12 col-md-3 text-md-end text-center my-2">
							<button type="button" onclick="checkoutBySaldo();" class="btn btn-correo-secondary">
								Atrás
							</button>
						</div>
						@if ($error != 1)
							<div class="col-12 col-md-3 text-md-start text-center my-2 px-0">
								<button id="pagar" type="submit" class="btn btn-correo-primary">
									Pagar
								</button>
							</div>
						@endif
					</div>
				</div>

				<input type="hidden" id="tipoPedido" name="tipoPedido" value="envio">
				{{ csrf_field() }}
				{{ method_field('formulariosaldo') }}
				</form>

				<form action="{{ url('review/misEnviosCheckoutCla') }}" id="checkoutBySaldo" method="POST">
					<input type="hidden" value="{{ $id_ped }}" name="id_ped">
					<input type="hidden" id="id_envios" name="id_envios" value="{{$id_ped}}">
					{{ csrf_field() }}
					{{-- method_field('formulariosaldo') --}}
				</form>
				
			</div>
		</div>
	</div>
</div>
@include('modals_containers',['fade' => 'fade','size' => 'modal-md'])

@include('mcr.footer2')
@endsection
