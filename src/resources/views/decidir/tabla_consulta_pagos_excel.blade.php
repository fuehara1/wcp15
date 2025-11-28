<table  class="table table-striped envio-table">
	<tr>
		<td colspan="6" style="background:#ffc300;color:#005397;border-bottom:1px solid silver;">
			<strong>MI CORREO - REPORTE PAGOS DECIDIR</strong> ({{$opciones["reporte_fecha"]}})
		</td>
		<td colspan="5" style="background:#ffc300;color:#005397;font-weight:bold;text-align:right;border-right:1px solid silver;border-bottom:1px solid silver;">
			Total monto: {{ number_format($opciones["total_monto"] / 100 ,2,",",".") }}
		</td>
	</tr>
	<thead> 
		<?php $styleTH = "style='background:gray;color:white;font-weight:bold;border-right:1px solid silver;border-bottom:1px solid silver;'"; ?>
			<th <?php echo $styleTH; ?>>id Decidir</th>
			<th <?php echo $styleTH; ?>>Cliente</th>
			<th <?php echo $styleTH; ?>>Nombre</th>
			<th <?php echo $styleTH; ?>>Apellido</th>
			<th <?php echo $styleTH; ?>>Monto</th>
			<th <?php echo $styleTH; ?>>Status</th>
			<th <?php echo $styleTH; ?>>Fecha</th>
			<th <?php echo $styleTH; ?>>Descripcion</th>
			<th <?php echo $styleTH; ?>>Tipo Saldo</th>
			<th <?php echo $styleTH; ?>>Tipo Pago</th>
			<th <?php echo $styleTH; ?>>Medio Pago</th>
	</thead>
	<tbody>
		<?php $rowIndex = 1; ?>
		@foreach ($movimientos as $movimiento) 
			<?php $bgStyle = ( $rowIndex % 2 == 0 ) ? "style='background:gainsboro;border-right:1px solid silver;border-bottom:1px solid silver;'" : "style='border-right:1px solid silver;border-bottom:1px solid silver;'"; ?>	
		<tr>
			<td <?php echo $bgStyle; ?> class="table-text" >{{ $movimiento->id_pedido }}</td>
			<td <?php echo $bgStyle; ?> class="table-text"><div>{{ $movimiento->nrocliente }}</div></td>
			<td <?php echo $bgStyle; ?> class="table-text"><div>{{ $movimiento->name }}</div></td>
			<td <?php echo $bgStyle; ?> class="table-text"><div>{{ $movimiento->lastname }}</div></td>
			<td <?php echo $bgStyle; ?> class="table-text text-right">{{  number_format($movimiento->monto / 100 ,2,",",".") }}</td>
			<td <?php echo $bgStyle; ?> class="table-text"><div>{{ $movimiento->status}}</div></td>
			<td <?php echo $bgStyle; ?> class="table-text"><div>{{ $movimiento->date }} </div></td>
			<td <?php echo $bgStyle; ?> class="table-text"><div>{{ $movimiento->descripcion }} </div></td>
			<td <?php echo $bgStyle; ?> class="table-text"><div>{{ $movimiento->tipo_saldo }} </div></td>
			<td <?php echo $bgStyle; ?> class="table-text"><div>{{ $movimiento->tipo_pago }} </div></td>
			<td <?php echo $bgStyle; ?> class="table-text"><div>{{ $movimiento->medio_pago }} </div></td>
		</tr>
		<?php $rowIndex++; ?>
		@endforeach
	</tbody>
</table>