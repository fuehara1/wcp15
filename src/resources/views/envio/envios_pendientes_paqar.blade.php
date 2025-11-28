<div class="row">
  <div class="col-lg-12">
    <a name="detalles"></a>
		<div class="panel panel-default">
			<div class="panel-heading">
				Envíos Pendientes - Paq.ar Hoy
				<span class="descripcion" >
					( Se mostrarán como máximo {{$carga_limite}} envios )
				</span>
			</div>
			<div class="panel-body " id="divListado">
				<div class="table-responsive dvEnvios">
					<?php echo $tablaPaqar ?>
				</div>
				<div class="text-right botonesSeleccion" >
					<button class="btn btn-danger" onclick="borrarSel();" >
						<i class="fa fa-btn fa-trash"></i>
						&nbsp;Borrar seleccionados
					</button>&nbsp;
					<button class="btn btn-success" onclick="archivarSel();" >
						<i class="fa fa-btn fa fa-cloud-upload"></i>
						&nbsp;Guardar seleccionados
					</button>
				</div>
				<input type="hidden" id="cant_envios" value="{{ $cant_enviosPaqar }}" />
			</div>
		</div>
			
		@if ($cant_enviosPaqar > 0)
			<div style="margin-bottom:50px;float:left;">
				<button class="btn btn-primary " onclick="borrarSel();" >
					<i class="fa fa-btn fa-trash"></i>&nbsp;Borrar seleccionados
				</button>
			</div>
		@endif
		
		<div style="margin-bottom:50px;float:right;padding-right:25px;">
			@if($cant_enviosPaqar > 0)
				<form action="{{ url('checkout/') }}" method="GET" id="frmpedido">					
					{{ csrf_field() }}
					{{ method_field('checkout') }}
					@permission('pedidos')
						<button type="button" onclick="enviarpedido()" class="btn *btn-success *boton-siguiente btn-primary *btn-activo  " id="btnpedido" title="Hacer pedido de los paquetes seleccionados" style="margin-top:2px;color:#fff;background-color:#6AA842;padding-left:20px">
						<div style="float:left;width:52px;"><div></div></div> Cotizar
					</button>
					@endpermission						
				</form>
			@endif
		</div>
  </div>
</div>