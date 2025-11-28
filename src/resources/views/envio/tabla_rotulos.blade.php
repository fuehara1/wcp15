<table class="table table-striped envio-table">
	<thead> <th>Peso</th>
			<th>Largo</th>
			<th>Ancho</th>
			<th>Altura</th>
			<th>Origen</th>
			<th>Destino</th>
			<th>TN</th>
			<th>Operaciones</th>
	</thead>
	<tbody>
		 @foreach ($envios as $envio)
			<tr>
				<td class="table-text"><div>{{ $envio->peso }}</div></td>
				<td class="table-text"><div>{{ $envio->largo }}</div></td>
				<td class="table-text"><div>{{ $envio->ancho }}</div></td>
				<td class="table-text"><div>{{ $envio->altura }}</div></td>
				<td class="table-text"><div>{{ $envio->origen_provincia_nombre }} </div></td>
				<td class="table-text"><div>{{ $envio->destino_provincia_nombre }} - {{ $envio->destino_nombre  }}</div></td>
				<td class="table-text"><div>{{ $envio->tn }}</div></td>
				<td>
				<button type="button" onclick="getRotuloId({{ $envio->id }})" class="btn btn-danger" alt="Descargar" title="Descargar" >
					<i class="fa fa-btn fa fa-download"></i>
				</button>  
				</td>
			</tr>
		@endforeach
	</tbody>
</table>