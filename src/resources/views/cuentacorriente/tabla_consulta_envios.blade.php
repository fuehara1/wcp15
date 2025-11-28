<div class="contenedor-flex">
    <p class="tituloConsultaEnvios">Env&Iacute;os - {{ $id_corriente }}</p>
    <p class="cerrar" onclick="listar_envios({{ $id_pedido }},{{ $id_corriente }});" id="{{ $id_pedido }}">Cerrar X</p>
</div>
<!-- <table class="table table-striped envio-table detalle"> -->
<table class="table mcr-table tablaSecundaria detalle"  >
	<thead class="consultaEnvios"> 			

			<th>Fecha</th>
			<th>TN</th>
			<th>Largo</th>
			<th>Ancho</th>
			<th>Altura</th>
			<th>Peso</th>
			<th>Cantidad</th>
			<th>Importe</th>
			<th>N. Oferta</th>
			<th>Origen Nombre</th>
			<th>Origen Provincia</th>
			<th>Origen Sucursal</th>
			<th>Origen CP</th>
			<th>Destino Provincia</th>
			<th>Destino Sucursal</th>
			<th>Destino CP</th>
	</thead>
	<tbody>
			 @foreach ($envios as $envio)
				<tr class="consultaEnviosDatos">
					<td class="table-text"><div>{{ $envio->updated_at }}</div></td>
					<td class="table-text"><div>{{ $envio->tn }}</div></td>
					<td class="table-text"><div>{{ $envio->largo ?? '0' }}</div></td>
					<td class="table-text"><div>{{ $envio->ancho ?? '0' }}</div></td>
					<td class="table-text"><div>{{ $envio->altura ?? '0' }}</div></td>		
					<td class="table-text"><div>{{ $envio->peso ?? '0' }}</div></td>	
					<td class="table-text"><div>{{ $envio->cantidad }}</div></td>	
					<td class="table-text text-right"><div>{{ $envio->importeTotalPosicion }}</div></td>
					<td class="table-text text-right"><div>{{ $envio->numero_oferta ?? '0' }}</div></td>
					<td class="table-text"><div>{{ $envio->origen_nombre ?? 'N/A' }}</div></td>	
					<td class="table-text"><div>{{ $envio->origen_provincia ?? 'N/A' }}</div></td>
					<td class="table-text"><div>{{ $envio->origen_sucursal ?? 'N/A' }}</div></td>
					<td class="table-text"><div>{{ $envio->origen_cp ?? 'N/A' }}</div></td>					
					<td class="table-text"><div>{{ $envio->destino_provincia ?? 'N/A' }}</div></td>	
					<td class="table-text"><div>{{ $envio->destino_sucursal ?? 'N/A' }}</div></td>
					<td class="table-text"><div>{{ $envio->destino_cp ?? 'N/A' }}</div></td>						
				</tr>
			@endforeach
	</tbody>
</table>