Envios
<table class="table table-striped envio-table detalle">
	<thead> 			

			<th>Fecha</th>
			<th>TN</th>
			<th>Largo</th>
			<th>Ancho</th>
			<th>Altura</th>
			<th>Peso</th>
			<th>Cantidad</th>
			<th>Importe</th> <!-- kb-80 -->
			<th>N. Oferta</th> <!-- kb-80 -->			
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
				<tr>
					<td class="table-text"><div>{{ $envio->updated_at }}</div></td>
					<td class="table-text"><div>{{ $envio->tn }}</div></td>
					<td class="table-text"><div>{{ $envio->largo }}</div></td>
					<td class="table-text"><div>{{ $envio->ancho }}</div></td>
					<td class="table-text"><div>{{ $envio->altura }}</div></td>		
					<td class="table-text"><div>{{ $envio->peso }}</div></td>	
					<td class="table-text"><div>{{ $envio->cantidad }}</div></td>	
					<td class="table-text text-right"><div>{{ number_format($envio->importeTotalPosicion ,2,",",".") }}</div></td> <!-- kb-80 -->
					<td class="table-text text-right"><div>{{ $envio->numero_oferta }}</div></td> <!-- kb-80 -->
					<td class="table-text"><div>{{ $envio->origen_nombre }}</div></td>	
					<td class="table-text"><div>{{ $envio->origen_provincia }}</div></td>
					<td class="table-text"><div>{{ $envio->origen_sucursal }}</div></td>
					<td class="table-text"><div>{{ $envio->origen_cp }}</div></td>					
					<td class="table-text"><div>{{ $envio->destino_provincia }}</div></td>	
					<td class="table-text"><div>{{ $envio->destino_sucursal }}</div></td>
					<td class="table-text"><div>{{ $envio->destino_cp }}</div></td>						
				</tr>
			@endforeach
	</tbody>
</table>