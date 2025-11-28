@extends('layouts.app_correo_MP')
@section('content')
	@include('svgs')
	<script>	
		<?php
		$error = false;
		if ( $error == false ) { ?> 
		$(function() { 
			$("#mpstatus_imgcargando").show(); 
			//document.getElementById("footer").classList.add("navbar-fixed-bottom");
			
		} );
		time(10);
	setTimeout(function() {
			document.getElementById("formulariopayment").submit();	
		}, 3000);
		
		function time(count){
			count--;
			if(count!=0){
				$("#time").html(count);
				setTimeout(function(){time(count)},1000)
			}else{
				document.getElementById("formulariopayment").submit();
			}
		}
		<?php } ?>
	</script>


	<!--script src="{{ asset('js/envios.js') }}"></script-->
	<link rel="stylesheet" href="{{ asset('css/PedidosController/formulario-pago.css') }}" />

	<div class="panel-body" style="padding:0px;">
		<div class="row" >
			<div class="col-lg-12">
				<h1 class="page-header">Mercado Pago</h1>
				<div class="panel-heading">Estado: .. <strong><?php echo $msg; ?></strong>
				<?php if ( $error == false ) { ?> 
				<div id="mpstatus_imgcargando" style="font-size: 0.8em;color: #1c8895;display:none;">
					<img src="{{ url('/') }}/img/cargandochiquito2.gif" style="height:20px; " id="mpstatus_imgcarga">
					por favor espere <span id="time">10</span> segundos mientras se procesa el pedido...
				</div>
				<?php } ?>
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
		
		<?php if ( $error == false ) { ?> 
		<form action="{{ url('mercadopago/payment') }}" id="formulariopayment" method="GET" >
			<input type="hidden" name="datoExtra" id="datoExtra" value="{{ $extra }}">
			{{ csrf_field() }}
			{{ method_field('payment_mercadopago') }}				
		</form>	
		<?php } ?>
	</div>
	{!! $modals !!}
@endsection