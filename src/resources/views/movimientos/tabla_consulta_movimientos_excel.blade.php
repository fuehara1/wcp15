<table  class="table table-striped envio-table">
	<tr>
		<td colspan="3" style="background:#ffcf17;color:#152663;border-right:1px solid silver;">
			<strong>MI CORREO - REPORTE MOVIMIENTOS</strong> ({{$opciones["reporte_fecha"]}})
		</td>
	</tr>
	<tr>
		<td style="background:#ffcf17;color:#152663;">Nro. Cliente: {{$opciones["nro_cliente"]}} (Saldo Actual: {{number_format((float)$opciones["saldo_actual"],2,",",".")}})</td>
		<td colspan="2" style="background:#ffcf17;color:#152663;border-right:1px solid silver;">Fecha : {{$opciones["fecha_desde"]}} al {{$opciones["fecha_hasta"]}}</td>
	</tr>
	<tr>
		<td colspan="3" style='background:#ffcf17;color:#152663;font-weight:bold;text-align:right;border-right:1px solid silver;border-bottom:1px solid silver;'>
			Total monto: {{ number_format($opciones["total_monto"] ,2,",",".") }}
		</td>
	</tr>
	<thead> 
		<?php $styleTH = "style='background:gray;color:white;font-weight:bold;border-right:1px solid silver;border-bottom:1px solid silver;'"; ?>
			<th <?php echo $styleTH; ?>>Fecha</th>
			<th <?php echo $styleTH; ?>>Tipo</th>
			<th <?php echo $styleTH; ?>>Importe</th>		
	</thead>
	<tbody>
		<?php $rowIndex = 1; ?>
		@foreach ($movimientos as $movimiento) 
			<?php $bgStyle = ( $rowIndex % 2 == 0 ) ? "style='background:gainsboro;border-right:1px solid silver;border-bottom:1px solid silver;'" : "style='border-right:1px solid silver;border-bottom:1px solid silver;'"; ?>	
		<tr>
			<td <?php echo $bgStyle; ?> class="table-text">{{ $movimiento->fecha_entrada }}</td>
			<td <?php echo $bgStyle; ?> class="table-text"><div>{{ $movimiento->tipo }}</div></td>
			<td <?php echo $bgStyle; ?> class="table-text text-right">{{ number_format((float)$movimiento->importe,2,",",".") }}</td>
		</tr>
		<?php $rowIndex++; ?>
		@endforeach
	</tbody>
</table>