<div class="row">
	<div class="col-lg-12">
		<a name="detalles"></a>
		<div class="panel panel-default">
			<div class="panel-heading">
				{{--Envíos Pendientes
				<span class="descripcion" >
					( Se mostrarán como máximo {{$carga_limite}} envios )
				</span>--}}
			</div>
			<div class="col-12 mb-2 d-flex justify-content-end">	
				@if($cant_enviosComunes > 0)
				<form action="{{ url('checkout/') }}" method="GET" id="frmpedido">
						{{ csrf_field() }}
						{{ method_field('checkout') }}
						@permission('pedidos')
						<button type="button" onclick="sendCotizacion()" class="btn btn-correo-primary"
						id="btnpedido" disabled>
						Cotizar
						</button>
					@endpermission
				</form>
				@endif
			</div>
			<div class="col-12   d-flex justify-content-start">	
				<p class="p-0 m-0" id="cambiar-seleccionados">0</p>&nbsp; <p class="p-0 m-0">seleccionado</p>
			</div>
			<div class="panel-body " id="divListado">
				<div class="dvEnvios" style="max-height: 375px; overflow: auto;">
					<?php echo $tablaComun ?>
				</div>
				<!-- <div class="text-right" >
					<button id="btnDeleteAll" class="btn btn-correo-link-primary d-none" onclick="handleDeleteEnvio( false, true);">
						<i class="bi bi-trash"></i>
					</button>&nbsp;
				</div>
				<input type="hidden" id="cant_envios" value="{{ $cant_enviosComunes }}" /> -->
			</div>
		</div>
		<div class="col-12 my-2">
			<div class="row">
				<div class="col-6 d-flex justify-content-start">	
					<button style="text-decoration: none;" id="btnDeleteAll" class="btn btn-correo-link-primary d-none" onclick="handleDeleteEnvio( false, true);">
						<i class="bi bi-trash mensaje-hover"></i>
 					</button>&nbsp;
					<input type="hidden" id="cant_envios" value="{{ $cant_enviosComunes }}">
				</div>
			</div>
		</div>
		<!-- <div class="col-12 my-3 d-flex justify-content-end">
			@if($cant_enviosComunes > 0)
				<form action="{{ url('checkout/') }}" method="GET" id="frmpedido">
					{{ csrf_field() }}
					{{ method_field('checkout') }}
					@permission('pedidos')
					<button type="button" onclick="sendCotizacion()" class="btn btn-correo-primary"
							id="btnpedido" disabled>
						Cotizar
					</button>
					@endpermission
				</form>
			@endif
		</div> -->
	</div>
</div>
