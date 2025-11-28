<script>
// kb-173 scrpt
$(function() {
	var saldoCtaCte = '{{ $opciones["saldoCtaCte"] }}';	
	saldoCtaCte = saldoCtaCte == "" ? "-" : saldoCtaCte;
	if( $("#nro_cliente_saldo").length == 1 ) {
		$("#nro_cliente_saldo").html('Disponible: ' + saldoCtaCte );	 
	} else
		$("#nro_cliente").after('<div id=\'nro_cliente_saldo\'>Disponible: '+saldoCtaCte+'</div>');
});
function clean(){
	$("#id_pedido").val('');
	$("#estado").val('');
	$("#nro_cliente").val('');
	$("#fdesde").val('');
	$("#fhasta").val('');	
	$("#nro_cliente_saldo").html('');	
}
</script>
<hr>
<div class="row">
	<div class="row">
		<div class="col-sm-12 text-right" style="padding-right:30px;margin-bottom:5px;" >
				<?php 
				$selectOption = "<select class='form-control' style='height:30px;font-size:12px;width:100px;display:inline;' onchange='getEstadoPagos(this.value);'>";
				$paginaActual = $opciones["pagina_actual"];
				foreach ($paginas as $pagina) {
					$selected = "";
					if ( $paginaActual == $pagina ) $selected = "selected";
					$selectOption .= "<option value=".$pagina." ".$selected.">".$pagina."</option>";
				}
				$selectOption .= "</select>";
				?> 			
				<div>
					<span style="">Pagina</span>&nbsp;<?php echo $selectOption; ?> | 
					<form style="display:inline;" target="_blank" id="form_export_excel_top" method="POST" 
						action="{{ url('/admin/cuentacorriente/consulta_result_export_excel') }}">
						<input type="hidden" id="export_filter_token_top" name="_token" />
						<input type="hidden" id="export_filter_id_pedido_top" name="id_pedido" />
						<input type="hidden" id="export_filter_estado_top" name="estado" />
						<input type="hidden" id="export_filter_nro_cliente_top" name="nro_cliente" />
						<input type="hidden" id="export_filter_fdesde_top" name="fdesde" />
						<input type="hidden" id="export_filter_fhasta_top" name="fhasta" />
						<input type="hidden" id="export_filter_pagina_top" name="pagina"/>
						<input style="height:30px;font-size:12px;" type="button" onclick="getEstadoPagosExport(1);" 
							class="btn btn-default" value="Exportar" id="exportar" />
					</form> | 
					Total registros: {{ $opciones["total_registros"] }} | 
					Total monto: {{ str_replace( ".", ",", $opciones["total_monto"]) }}
				</div>
		</div>
	</div>
</div>
<table  class="table table-striped envio-table">
	<thead> 
			<th>id MiCorreo</th>
			<th>id Cta.Cte.</th> 
			<th>Cliente</th>
			<th>Nombre</th>
			<th>Apellido</th>
			<th class="text-right">Monto</th>
			<th>Status</th>
			<th class="text-center">Fecha</th>
			<th>Descripcion</th>
			<th>Tipo Saldo</th>
			<th>Tipo Pago</th>
			<th>Medio Pago</th>
	</thead>
	<tbody>
			 @foreach ($movimientos as $movimiento) 
				<tr>
					<td class="table-text" >
						<a href="javascript:void(0);"  
					onclick="listar_envios({{ $movimiento->id_pedido }}, {{ $movimiento->id_user }});" id="{{ $movimiento->id_pedido }}">{{ $movimiento->id_pedido }}</a></td>
					<td class="table-text"><div>{{ $movimiento->id_cuentacorriente }}</div></td>
					<td class="table-text"><div>{{ $movimiento->nrocliente }}</div></td>
					<td class="table-text"><div>{{ $movimiento->name }}</div></td>
					<td class="table-text"><div>{{ $movimiento->lastname }}</div></td>
					<td class="table-text text-right"><div>{{  $movimiento->monto }}</div></td>
					<td class="table-text"><div>{{ $movimiento->status}}</div></td-->
					<td class="table-text text-center"><div>{{ $movimiento->created_at }} </div></td>
					<td class="table-text"><div>{{ $movimiento->descripcion }} </div></td>
					<td class="table-text"><div>{{ $movimiento->tipo_saldo }} </div></td>
					<td class="table-text"><div>{{ $movimiento->tipo_pago }} </div></td>
					<td class="table-text"><div>{{ $movimiento->medio_pago }} </div></td>
				</tr>
				<tr>
					<td colspan="12" style="background-color:#f9e9f9;"><div class="dvConsultaEnvios_{{ $movimiento->id_pedido }} div_consulta"></div></td>
				</tr>
			@endforeach
			
	</tbody>
</table>
<div class="row">
	<div class="row">
		<div class="col-sm-12 text-right" style="padding-right:30px;margin-bottom:5px;" >
				<?php 
				$selectOption = "<select class='form-control' style='height:30px;font-size:12px;width:100px;display:inline;' onchange='getEstadoPagos(this.value);'>";
				$paginaActual = $opciones["pagina_actual"];
				foreach ($paginas as $pagina) {
					$selected = "";
					if ( $paginaActual == $pagina ) $selected = "selected";
					$selectOption .= "<option value=".$pagina." ".$selected.">".$pagina."</option>";
				}
				$selectOption .= "</select>";
				?> 
				<div>
					<span style="">Pagina</span>&nbsp;<?php echo $selectOption; ?> | 
					<form style="display:inline;" target="_blank" id="form_export_excel" method="POST" 
						action="{{ url('/admin/cuentacorriente/consulta_result_export_excel') }}">
						<input type="hidden" id="export_filter_token" name="_token" />
						<input type="hidden" id="export_filter_id_pedido" name="id_pedido" />
						<input type="hidden" id="export_filter_estado" name="estado" />
						<input type="hidden" id="export_filter_nro_cliente" name="nro_cliente" />
						<input type="hidden" id="export_filter_fdesde" name="fdesde" />
						<input type="hidden" id="export_filter_fhasta" name="fhasta" />
						<input type="hidden" id="export_filter_pagina" name="pagina"/>
						<input style="height:30px;font-size:12px;" type="button" onclick="getEstadoPagosExport(2);" 
							class="btn btn-default" value="Exportar" id="exportar" />
					</form> | 
					Total registros: {{ $opciones["total_registros"] }} | 
					Total monto: {{ str_replace( ".", ",", $opciones["total_monto"]) }}
				</div>
		</div>
	</div>
</div>
