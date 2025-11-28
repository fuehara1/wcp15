<hr>
<div class="row">
	<div class="col-sm-12 text-right" style="padding-right:30px;margin-bottom:5px;" >
		<form style="display:inline;" target="_blank" id="form_export_excel_top" method="POST" action="{{ url('/admin/pedidos/movimientos_result_export_excel') }}">
			<input type="hidden" id="export_filter_token_top" name="_token" />
			<input type="hidden" id="export_filter_nro_cliente_top" name="nro_cliente" />
			<input type="hidden" id="export_filter_fdesde_top" name="fdesde" />
			<input type="hidden" id="export_filter_fhasta_top" name="fhasta" />
			<input style="height:30px;font-size:12px;" type="button" onclick="getReporteFacturacionExportarXLS(1);" class="btn btn-default" value="Exportar" id="exportar" />
		</form> | Saldo Actual: {{ number_format(trim($opciones["saldo_actual"]) ,2,",",".") }} | Total registros: {{ $opciones["total_registros"] }} | Total monto movimientos: {{ number_format($opciones["total_monto"] ,2,",",".") }}
	</div>
</div>
<table  class="table table-striped envio-table">
	<thead> 
		<th>Fecha</th>
		<th>Tipo</th>
		<th>Importe</th>
	</thead>
	<tbody>
		 @foreach ($movimientos as $movimiento) 
			<tr>
				<td class="table-text" >{{ $movimiento->fecha_entrada }}</td>
				<td class="table-text"><div>{{ $movimiento->tipo }}</div></td>
				<td class="table-text text-right"><div>{{ number_format($movimiento->importe ,2,",",".") }}</div></td>
			</tr>
		@endforeach
	</tbody>
</table>
<div class="row">
	<div class="col-sm-12 text-right" style="padding-right:30px;margin-bottom:5px;" >		
		<form style="display:inline;" target="_blank" id="form_export_excel" method="POST" action="{{ url('/admin/pedidos/movimientos_result_export_excel') }}">
			<input type="hidden" id="export_filter_token" name="_token" />
			<input type="hidden" id="export_filter_nro_cliente" name="nro_cliente" />
			<input type="hidden" id="export_filter_fdesde" name="fdesde" />
			<input type="hidden" id="export_filter_fhasta" name="fhasta" />
			<input style="height:30px;font-size:12px;" type="button" onclick="getReporteFacturacionExportarXLS(2);" class="btn btn-default" value="Exportar" id="exportar" />
		</form> | Saldo Actual: {{ number_format(trim($opciones["saldo_actual"]) ,2,",",".") }} | Total registros: {{ $opciones["total_registros"] }} | Total monto movimientos: {{ number_format($opciones["total_monto"] ,2,",",".") }}
	</div>
</div>