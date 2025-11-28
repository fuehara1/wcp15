<table class="table table-striped envio-table">
	<thead>
		<th>Tipo de documento</th>
		<th>Detalle</th>
		<th>Operaciones</th>
	</thead>
	<tbody>
		 @foreach ($rotulos as $rotulo)
			<tr class="trRotulos" >
				<td class="table-text tdrotulos1" >
					<div>
					R&oacute;tulo
					</div>
				</td>
				<td class="table-text tdrotulos2" >
					<div>
					Peso {{ $rotulo->peso }} Kg -  Largo{{ $rotulo->largo }} cm - Ancho{{ $rotulo->ancho }} cm - Altura {{ $rotulo->altura }} cm - Origen {{ $rotulo->origen_provincia_nombre }} - Destino {{ $rotulo->destino_provincia_nombre }} - {{ $rotulo->destino_nombre  }} - TN {{ $rotulo->tn }}
					</div>
				</td>
				<td class="table-text tdrotulos3" >
					<button type="button" onclick="getRotuloId({{ $rotulo->id }})" class="btn btn-danger" alt="Descargar" title="Descargar" >
						<i class="fa fa-btn fa fa-download"></i>
					</button>
				</td>
			</tr>
		@endforeach	
			<tr class="trRotulos" >
				<td class="table-text tdrotulos1" colspan="3" >
					@if ($errormsgR != "")
						<div class="alert alert-danger" role="alert">
							<?php echo $errormsgR; ?>
						</div>
					@endif	
				</td>	
			</tr>
		@foreach ($facturas as $factura)
			<tr class="trFacturas" >
				<td class="table-text tdcomprobante1" >
					<div>
					Comprobante
					</div>
				</td>
				<td class="table-text tdcomprobante2">
					<div>
					Nro Factura {{ $factura->nroLegalFactura }} - Documento {{ $factura->nroDocSAP }}
					</div>
				</td>
				<td class="table-text tdcomprobante3">
					<div>
						<form class="form-descargar" target="_blank" action="{{ url('/facturas/'. $factura->nroLegalFactura. '/'. $factura->nroDocSAP.'/'.csrf_token()) }}" method="GET">
							{{ method_field('descargar') }}  
							{{ csrf_field() }}												
							<button type="submit" class="btn btn-success">
								<i class="fa fa-btn fa fa-download"></i>
							</button>
						</form>
					</div>
				</td>
			</tr>
		@endforeach	
			<tr class="trFacturas" >
				<td class="table-text tdcomprobante1" colspan="3" >
					@if ($errormsgC != "")
						<div class="alert alert-danger" role="alert">
							<?php echo $errormsgC; ?>
						</div>
					@endif	
				</td>	
			</tr>
	</tbody>
</table>