<div class="row">
  <div class="col-lg-12">
    <a name="detalles_erroneos"></a>
		<div class="panel panel-default">
			<div class="panel-heading">
				Operaciones pendientes de confirmación 
				<span class="descripcion" >
					( por favor, seleccioná las que desees reenviar y presioná “Confirmar”. Luego, podrás continuar  operando como siempre. Tené en cuenta que esta gestión estará disponible hasta las 23 horas del mismo día en que se realizó la operación y no generará ningun cobro adicional )
				</span>
			</div>
			<div class="panel-body " id="divListadoErroneos">
				<div class="table-responsive dvEnviosErroneos">
					<?php echo $tabla_erroneos ?>
				</div>
				<input type="hidden" id="cant_envios_erroneos" value="<?php echo $cant_envios_erroneos; ?>" />
			</div>
		</div>

		<div style="margin-bottom:50px;float:right;padding-right:25px;">
			<?php if ($cant_envios_erroneos > 0){ ?>
			<form id="frmpedidoerroneo" method="POST" action="{{ route('reenviar') }}">					
				{{ csrf_field() }}
				
				@permission('pedidos')
					<button type="button" onclick="enviarpedidoerroneos()" class="btn *btn-success *boton-siguiente btn-primary *btn-activo  " id="btnpedidoerroneos" title="Reenviar pedido de los paquetes seleccionados" style="margin-top:2px;color:#fff;background-color:#6AA842;padding-left:20px">
					<div style="float:left;width:52px;"><div></div></div> Confirmar
				</button>
				@endpermission
				<input type='hidden' id='ids' name='ids'/>
			</form>
			<?php } ?>
		</div>
  </div>
</div>

<script>
function enviarpedidoerroneos()
	{
		var idsenv = obtenerIds();
		if (idsenv == "") {
			alert2("Debe seleccionar al menos un env&iacute;o err&oacute;neo para poder continuar");
		} 
		else{
      document.getElementById('ids').value = idsenv;
      document.getElementById("frmpedidoerroneo").submit();
		}
	}
</script>