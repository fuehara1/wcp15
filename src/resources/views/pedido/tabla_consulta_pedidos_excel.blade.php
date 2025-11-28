<table  class="table table-striped envio-table">
	<tr>
		<td colspan="6" style="background:#ffcf17;color:#152663;border-bottom:1px solid silver;">
			<strong>MI CORREO - REPORTE FACTURACION</strong> ({{$opciones["reporte_fecha"]}})
		</td>
		<td colspan="4" style="background:#ffcf17;color:#152663;font-weight:bold;text-align:right;border-right:1px solid silver;border-bottom:1px solid silver;">
			Total monto: {{ number_format($opciones["total_monto"] ,2,",",".") }}
		</td>
	</tr>
	<thead> 
		<?php $styleTH = "style='background:gray;color:white;font-weight:bold;border-right:1px solid silver;border-bottom:1px solid silver;'"; ?>
			<th <?php echo $styleTH; ?>>id Pedido</th>
			<th <?php echo $styleTH; ?>>Cliente</th>
			<th <?php echo $styleTH; ?>>Nombre</th>
			<th <?php echo $styleTH; ?>>Apellido</th>
			<th <?php echo $styleTH; ?>>Descripcion</th>
			<th <?php echo $styleTH; ?>>Numero Oferta</th>
			<th <?php echo $styleTH; ?>>Tipo Pago</th>
			<th <?php echo $styleTH; ?>>Medio Pago</th>
			<th <?php echo $styleTH; ?>>Fecha</th>
			<th <?php echo $styleTH; ?>>Monto</th>			
	</thead>
	<tbody>
		<?php $rowIndex = 1; ?>
		@foreach ($movimientos as $movimiento) 
			<?php $bgStyle = ( $rowIndex % 2 == 0 ) ? "style='background:gainsboro;border-right:1px solid silver;border-bottom:1px solid silver;'" : "style='border-right:1px solid silver;border-bottom:1px solid silver;'"; ?>	
		<tr>
			<td <?php echo $bgStyle; ?> class="table-text">{{ $movimiento->id_pedido }}</td>
			<td <?php echo $bgStyle; ?> class="table-text"><div>{{ $movimiento->nrocliente }}</div></td>
			<td <?php echo $bgStyle; ?> class="table-text"><div>{{ $movimiento->name }}</div></td>
			<td <?php echo $bgStyle; ?> class="table-text"><div>{{ $movimiento->lastname }}</div></td>
			<td <?php echo $bgStyle; ?> class="table-text"><div>{{ $movimiento->descripcion}}</div></td>
			<td <?php echo $bgStyle; ?> class="table-text"><div>{{ $movimiento->numero_oferta }} </div></td>
			<td <?php echo $bgStyle; ?> class="table-text"><div>{{ $movimiento->tipo_pago }} </div></td>
			<td <?php echo $bgStyle; ?> class="table-text"><div>{{ $movimiento->medio_pago }} </div></td>
			<td <?php echo $bgStyle; ?> class="table-text"><div>{{ $movimiento->fecha }} </div></td>
			<td <?php echo $bgStyle; ?> class="table-text text-right">{{ number_format((float)$movimiento->monto,2,",",".") }}</td>
		</tr>
		<?php $rowIndex++; ?>
		@endforeach
	</tbody>
</table>