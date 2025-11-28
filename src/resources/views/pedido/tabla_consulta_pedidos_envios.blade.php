<hr>
<div class="row">
	<?php /* kb-151 - cambios varios look and feel paginado */?>
	<div class="row">
		<div class="col-sm-12 text-right" style="padding-right:30px;margin-bottom:5px;" >
				<?php 
					$selectOption = "<select class='form-control' style='height:30px;font-size:12px;width:100px;display:inline;' onchange='getEstadoPedidos(this.value);'>";
					foreach ($paginas as $pagina) $selectOption .= "<option value=".$pagina." ".(( $opciones["pagina_actual"] == $pagina ) ? "selected" : "").">".$pagina."</option>";
					$selectOption .= "</select>";
				?> 			
				<div>
					<span style="">Pagina</span>&nbsp;<?php echo $selectOption; ?> | 
					<form style="display:inline;" target="_blank" id="form_export_excel_top" method="POST" 
						action="{{ url('/admin/envios/consulta_result_export_excel') }}">
						<input type="hidden" id="export_filter_token_top" name="_token" />
						<input type="hidden" id="export_filter_id_pedido_top" name="id_pedido" />
						<input type="hidden" id="export_filter_estado_top" name="estado" />
						<input type="hidden" id="export_filter_nro_cliente_top" name="nro_cliente" />
						<input type="hidden" id="export_filter_fdesde_top" name="fdesde" />
						<input type="hidden" id="export_filter_fhasta_top" name="fhasta" />
						<input type="hidden" id="export_filter_pagina_top" name="pagina"/>
						<input type="hidden" id="export_filter_tipo_pago_top" name="tipo_pago"/>
						<input type="hidden" id="export_filter_tipo_prod_top" name="tipo_prod"/>
						<input type="hidden" id="export_filter_ecommers_top" name="ecommers"/>
						<input type="hidden" id="export_filter_tn_top" name="tn"/>
						<input style="height:30px;font-size:12px;" type="button" onclick="getReporteFacturacionExportarXLS(1);" 
							class="btn btn-default" value="Exportar" id="exportar" />
					</form> | 
					Total registros: {{ $opciones["total_registros"] }} | Total monto: {{ number_format($opciones["total_monto"],2,",",".")}}</div>
		</div>
	</div>
	<?php /* comment kb-151 <div class="form-group">
		<div class="col-sm-offset-6 col-sm-6 text-center" >
				<div>Total registros: {{ $opciones["total_registros"] }} | Total monto: {{ str_replace(".",",", str_replace(",", "", $opciones["total_monto"])) }}</div> <!-- kb-80 -->
		</div>
		<div class="col-sm-offset-4 col-sm-4 text-center">																
			<ul class="paginado">
				@foreach ($paginas as $pagina)
					@if ($opciones["pagina_actual"] == $pagina )
						<li style="float:left; padding-left:20px; list-style-type:none;color:red;"> <a style="color:red !important;" href="javascript:void(0);" onclick="getEstadoPedidos({{ $pagina }});">{{ $pagina }}</a></li>
					@else
						<li style="float:left; padding-left:20px; list-style-type:none;"> <a  href="javascript:void(0);" onclick="getEstadoPedidos({{ $pagina }});">{{ $pagina }}</a></li>
					@endif 
				@endforeach
			</ul>
		</div>
	</div> */ ?>
</div>

<table  class="table table-striped envio-table">
	<thead> 
			<th>Integración</th>
			<th>N° Integración</th>
			<th>TN</th>
			<th>id Pedido</th>
			<th>Cliente</th>
			<th>Tipo Producto</th>
			<th>Nombre</th>
			<th>Apellido</th>
			<th>Descripcion</th>
			<th>Número Oferta </th>
			<th>Tipo Pago</th>
			<th>Medio Pago</th>
			<th>Fecha</th>
			<th>Monto</th>
	</thead>
	<tbody>
			 @foreach ($movimientos as $movimiento) 
				<tr>
					@if($movimiento->cli_grupo != '')
						<td class="table-text" >{{ $movimiento->cli_grupo }}</td>
						<td class="table-text" >{{ $movimiento->idPedido }}</td>
					@else
						<td class="table-text" >MiCorreo</td>
						<td class="table-text" >-</td>
					@endif
					<td class="table-text" >{{ $movimiento->tn }}</td>
					<td class="table-text" >{{ $movimiento->id_pedido }}</td>
					<td class="table-text"><div>{{ $movimiento->nrocliente }}</div></td>
					@if ($movimiento->tipo_producto != 'OF')
						<td class="table-text"><div>Envios</div></td>
					@else
						<td class="table-text"><div>Oficios</div></td>
					@endif
					<td class="table-text"><div>{{ $movimiento->name }}</div></td>
					<td class="table-text"><div>{{ $movimiento->lastname }}</div></td>					
					<td class="table-text"><div>{{ $movimiento->descripcion }} </div></td>
					<td class="table-text"><div>{{ $movimiento->numero_oferta }} </div></td>
					<td class="table-text"><div>{{ $movimiento->tipo_pago }} </div></td>
					<td class="table-text"><div>{{ $movimiento->medio_pago }} </div></td>		
					<td class="table-text"><div>{{ $movimiento->fecha }} </div></td>
					<td class="table-text text-right"><div>{{ str_replace(".",",", str_replace(",", "", $movimiento->monto) ) }} </div></td> <!-- kb-80 upd text-right -->
				</tr>
				
			@endforeach
			<!--tr> kb-80 comment
		
					<td  colspan="12" style= "text-align:right;" class="table-text" >Total:  {{ $opciones["total_monto"] }}
					</td>								
			</tr-->
	</tbody>
</table>

<div class="row">
	<?php /* kb-151 - cambios varios look and feel paginado */ ?>
	<div class="row">
		<div class="col-sm-12 text-right" style="padding-right:30px;margin-bottom:5px;" >
				<?php 
					$selectOption = "<select class='form-control' style='height:30px;font-size:12px;width:100px;display:inline;' onchange='getEstadoPedidos(this.value);'>";
					foreach ($paginas as $pagina) $selectOption .= "<option value=".$pagina." ".(( $opciones["pagina_actual"] == $pagina ) ? "selected" : "").">".$pagina."</option>";
					$selectOption .= "</select>";
				?> 			
				<div>
					<span style="">Pagina</span>&nbsp;<?php echo $selectOption; ?> | 
					<form style="display:inline;" target="_blank" id="form_export_excel" method="POST" 
						action="{{ url('/admin/envios/consulta_result_export_excel') }}">
						<input type="hidden" id="export_filter_token" name="_token" />
						<input type="hidden" id="export_filter_id_pedido" name="id_pedido" />
						<input type="hidden" id="export_filter_estado" name="estado" />
						<input type="hidden" id="export_filter_nro_cliente" name="nro_cliente" />
						<input type="hidden" id="export_filter_fdesde" name="fdesde" />
						<input type="hidden" id="export_filter_fhasta" name="fhasta" />
						<input type="hidden" id="export_filter_pagina" name="pagina"/>
						<input type="hidden" id="export_filter_tipo_pago" name="tipo_pago"/>
						<input type="hidden" id="export_filter_tipo_prod" name="tipo_prod"/>
						<input type="hidden" id="export_filter_ecommers" name="ecommers"/>
						<input type="hidden" id="export_filter_tn" name="tn"/>
						<input style="height:30px;font-size:12px;" type="button" onclick="getReporteFacturacionExportarXLS(2);" 
							class="btn btn-default" value="Exportar" id="exportar" />
					</form> | 
					Total registros: {{ $opciones["total_registros"] }} | Total monto: {{ number_format($opciones["total_monto"],2,",",".")}}</div>
		</div>
	</div>
	<?php /* comment kb-151 <div class="form-group">
		<div class="col-sm-offset-4 col-sm-4">
			<ul class="paginado">
				@foreach ($paginas as $pagina)
					@if ($opciones["pagina_actual"] == $pagina )
						<li style="color:red;"> <a style="color:red !important;" href="javascript:void(0);" onclick="getEstadoPedidos({{ $pagina }});">{{ $pagina }}</a></li>
					@else
						<li> <a  href="javascript:void(0);" onclick="getEstadoPedidos({{ $pagina }});">{{ $pagina }}</a></li>
					@endif 
				@endforeach
			</ul>	
		</div>
		<div class="col-sm-offset-6 col-sm-6 text-center" >
				<div>Total registros: {{ $opciones["total_registros"] }} | Total monto: {{ str_replace(".",",", str_replace(",", "",$opciones["total_monto"]) ) }}</div> <!-- kb-80 -->
		</div>
	</div> */ ?>
</div>
