<table class="table table-hover mcr-table table-responsive">
	<?php usort($envios, array('App\Http\Controllers\EnviosController', 'compararEnvios')) ?>

	

	@include('mcr.envios.partials.head_cabecera_tabla')
	@foreach ($envios as $envio)
		@include('mcr.envios.partials.body')
	@endforeach	
</table>
@include('mcr.mis_envios_grid_detalle')
