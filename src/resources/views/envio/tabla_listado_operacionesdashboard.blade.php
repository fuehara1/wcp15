<style>
.pagesDiv{text-align: center;}
.pageNroClick{margin-left:5px;margin-right:5px;cursor:pointer;font-weight:bold;}
.pageNro{text-decoration:underline;}
.pageNroClickActual{margin-left:5px;margin-right:5px;}
.table-text-button {width:50px !important;}
</style>
<input type="hidden" id="sortc"  value="<?php echo $sortc; ?>" />
<input type="hidden" id="sortr"  value="<?php echo $sortr; ?>" />
<input type="hidden" id="pag"    value="<?php echo $pagina_actual; ?>" />
<table class="table table-striped envio-table">
	<thead> 
			@permission('rotulo')
			<th>
				R&oacute;tulo
			</th>
			@endpermission
			@permission('cancelar')
			<th>
				Cancelar
			</th>
			@endpermission
			<th>
				Detalle
			</th>
			<th>
				Seguimientos
			</th>
			<th class="thHeaderGrid" onclic_k="goPage(<?php echo $pagina_actual; ?>,'FECHA_CREACION','<?php echo $sortr; ?>');" >
				Fecha
			</th>
			<th class="thHeaderGrid" onclic_k="goPage(<?php echo $pagina_actual; ?>,'TN','<?php echo $sortr; ?>');" >
				TN
			</th>
			<th class="thHeaderGrid" onclic_k="goPage(<?php echo $pagina_actual; ?>,'ESTADO_NOMBRE','<?php echo $sortr; ?>');" >
				Estado
			</th>
			<th class="thHeaderGrid" onclic_k="goPage(<?php echo $pagina_actual; ?>,'USUARIO','<?php echo $sortr; ?>');" >
				Carg&oacute; el env&iacute;o
			</th>
			<th class="thHeaderGrid" onclic_k="goPage(<?php echo $pagina_actual; ?>,'PROV_ORIGEN_NOMBRE','<?php echo $sortr; ?>');" >
				Origen
			</th>
			<th class="thHeaderGrid" onclic_k="goPage(<?php echo $pagina_actual; ?>,'PROV_DESTINO_NOMBRE','<?php echo $sortr; ?>');" >
				Destino
			</th>
	</thead>
	<tbody>
		@foreach ($envios as $envio)
		<tr>
			@permission('rotulo')
			<td class="table-text-button">
				<div>
					<button type="button" @if (strtoupper($envio->ESTADO_CODIGO) == "CANCEL") disabled="" @endif onclick="getRotuloId({{ $envio->ID }})" class="btn btn-barcode btn-gris btn-hover-azul" alt="Descargar" title="Descargar" >
						<i class="fa fa-btn fa fa-ticket"></i>
					</button>
				</div>
			</td>
			@endpermission
			@permission('cancelar')
			<td class="table-text-button">
				<div>
					<button  @if ($envio->ESTADO_CODIGO == "cancel") disabled="" @endif type="button" onclick="cancelar({{ $envio->ID }})" class="btn btn-gris btn-hover-rojo" alt="Cancelar" title="Cancelar" >
						<i class="fa fa-btn fa fa-times-circle-o"></i>
					</button>
				</div>
			</td>
			@endpermission
			
			<td class="table-text-button">
				<button type="button"  class="btn btn-gris   btn-hover-azul" alt="Ver" title="Ampliar detalles de este envío" onclick="detalles({{ $envio->ID }});" >
					<i class="fa fa-btn fa fa-search-plus"></i>
				</button>
			</td>
			<td class="table-text-button">
				<div>
					<button type="button" onclick="seguimiento({{ $envio->ID }})" class="btn btn-gris btn-svg btn-hover-azul"  alt="Ver seguimiento" title="Ver seguimiento" >
						<svg class="icono_svg "  style="    "><use xlink:href="#icono-ver"></use></svg>
					</button>
				</div>
			</td>
			<td class="table-text"><div>{{ $envio->FECHA_CREACION }}&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</div></td>
			<td class="table-text"><div class="tn">{{ $envio->TN }}&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</div></td>
			<td class="table-text"><div>{{ $envio->ESTADO_NOMBRE }}&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</div></td>
			<td class="table-text">
				<div>
				{{ $envio->USUARIO }}				
				</div>
			</td>
			<td class="table-text">
				<div>
				{{ $envio->PROV_ORIGEN_NOMBRE }}
				{{ $envio->ORIGEN_SUCURSAL_NOMBRE }}
				</div>
			</td>
			<td class="table-text">

				<div>
				{{ $envio->PROV_DESTINO_NOMBRE }}
				{{ $envio->DESTINO_SUCURSAL_NOMBRE }}
				{{ $envio->DESTINO_CALLE }}
				{{ $envio->DESTINO }}
				</div>
			</td>
		</tr>
		@endforeach
	</tbody>
</table>
@include('envio.tablaDetalleEnvio')
