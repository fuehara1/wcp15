<hr>
<div class="row">
	<?php /* kb-149 - cambios varios look and feel paginado */ ?>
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
				
				<div><span style="">Pagina</span>&nbsp;<?php echo $selectOption; ?> | <form style="display:inline;" target="_blank" id="form_export_excel_top" method="POST" action="{{ url('/admin/spsdecidir/consulta_result_export_excel') }}"><input type="hidden" id="export_filter_token_top" name="_token" /><input type="hidden" id="export_filter_id_pedido_top" name="id_pedido" /><input type="hidden" id="export_filter_estado_top" name="estado" /><input type="hidden" id="export_filter_nro_cliente_top" name="nro_cliente" /><input type="hidden" id="export_filter_fdesde_top" name="fdesde" /><input type="hidden" id="export_filter_fhasta_top" name="fhasta" /><input type="hidden" id="export_filter_pagina_top" name="pagina"/><input style="height:30px;font-size:12px;" type="button" onclick="getEstadoPagosExport(1);" class="btn btn-default" value="Exportar" id="exportar"></form> | Total registros: {{ $opciones["total_registros"] }} | Total monto: {{ number_format($opciones["total_monto"] / 100 ,2,",",".") }}</div> <!-- kb-80 -->
		</div>
	</div>
</div>

<table  class="table table-striped envio-table">
	<thead id="headerTable"> 
			<th>id Decidir</th> <?php /* kb-110 replace 'id Pedido' por 'id Decidir' */ ?>
			<!--th>id Decidir</th--> <?php /* kb-110 hidden column */ ?>
			<th>Cliente</th>
			<th>Nombre</th>
			<th>Apellido</th>
			<th>Monto</th>
			<th>Status</th>
			<th>Fecha</th>
			<th>Descripcion</th>
			<th>Tipo Saldo</th>
			<th>Tipo Pago</th>
			<th>Medio Pago</th>
	</thead>
	<tbody>
			 @foreach ($movimientos as $movimiento) 
				<tr>
					<td class="table-text" ><a href="javascript:void(0);"  onclick="listar_envios({{ $movimiento->id_pedido }});" id="{{ $movimiento->id_pedido }}" >{{ $movimiento->id_pedido }}</a>
					</td>
					<!--td class="table-text"><div>{{ $movimiento->id_decidir }}</div></td-->
					<td class="table-text"><div>{{ $movimiento->nrocliente }}</div></td>
					<td class="table-text"><div>{{ $movimiento->name }}</div></td>
					<td class="table-text"><div>{{ $movimiento->lastname }}</div></td>
					<td class="table-text text-right"><div>{{  number_format($movimiento->monto / 100 ,2,",",".") }}</div></td> <!-- kb-80 text-right -->
					<td class="table-text"><div>{{ $movimiento->status}}</div></td>
					<td class="table-text"><div>{{ $movimiento->date }} </div></td>
					<td class="table-text"><div>{{ $movimiento->descripcion }} </div></td>
					<td class="table-text"><div>{{ $movimiento->tipo_saldo }} </div></td>
					<td class="table-text"><div>{{ $movimiento->tipo_pago }} </div></td>
					<td class="table-text"><div>{{ $movimiento->medio_pago }} </div></td>
					
				</tr>
				<tr>
					<td colspan="11" style="background-color:#f9e9f9;"><div class="dvConsultaEnvios_{{ $movimiento->id_pedido }} div_consulta"></div></td>
				</tr>
			@endforeach
			
	</tbody>
</table>

<div class="row">
	<?php /* kb-149 - cambios varios look and feel paginado */ ?>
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
				
				<div><span style="">Pagina</span>&nbsp;<?php echo $selectOption; ?> | <form style="display:inline;" target="_blank" id="form_export_excel" method="POST" action="{{ url('/admin/spsdecidir/consulta_result_export_excel') }}"><input type="hidden" id="export_filter_token_top" name="_token" /><input type="hidden" id="export_filter_id_pedido_top" name="id_pedido" /><input type="hidden" id="export_filter_estado_top" name="estado" /><input type="hidden" id="export_filter_nro_cliente_top" name="nro_cliente" /><input type="hidden" id="export_filter_fdesde_top" name="fdesde" /><input type="hidden" id="export_filter_fhasta_top" name="fhasta" /><input type="hidden" id="export_filter_pagina_top" name="pagina"/><input style="height:30px;font-size:12px;" type="button" onclick="getEstadoPagosExport(2);" class="btn btn-default" value="Exportar" id="exportar"></form> | Total registros: {{ $opciones["total_registros"] }} | Total monto: {{ number_format($opciones["total_monto"] / 100 ,2,",",".") }}</div> <!-- kb-80 -->
		</div>
	</div>
</div>
