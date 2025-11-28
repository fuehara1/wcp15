<style>
.pagesDiv{text-align: center;}
.pageNroClick{margin-left:5px;margin-right:5px;cursor:pointer;font-weight:bold;}
.pageNro{text-decoration:underline;}
.pageNroClickActual{margin-left:5px;margin-right:5px;}
.thHeaderGrid{cursor:pointer;}
.table-text-button {width:50px !important;}
.spTN{
	background-color:#E3E4E4;
	color:black;
	margin-left:10px;
	margin-right:10px;
}
.tblMovimientos{background-color:#F4F4F4;color:#515151;width:100%;}
.trHeaderMovimientos{background-color:#C9C9C9;color:#4C4C4C;font-weight:bold;}
.tdHeaderMovimientos{padding:5px;}
.trMovimientos{}
.tdMovimientos{font-weight:bold;padding:5px;border-bottom:1px dashed #929292;}
.V201806041046{}
</style>
<div class="pagesDiv pageDivAlt" >
<?php
$cadena = ""; 
	if ($totalpaginas > 1){
	if (($totalpaginas > 1)&&($pagina_actual > 0)){
	 $cadena .= "<i class='fa fa-fast-backward fa-fw pageNroClick pageNroClickAlt' onclick='goPage(0)' ></i><i class='fa fa-backward fa-fw pageNroClick pageNroClickAlt' onclick='goPage(" . ($pagina_actual-1) . ")' ></i>";	
	}
	$paginaactual = $pagina_actual + 1;
	for ($i=1;$i<=$totalpaginas;$i++){
		$cadena .= ($paginaactual == $i)?"<i class='pageNroClickActual pageNroClickActualAlt'>".$i."</i>":"<i class='pageNroClick pageNro pageNroClickAlt' onclick='goPage(" . ($i-1) . ")' >".$i."</i>";
	}
	if ($paginaactual < $totalpaginas){
	 $cadena .= "<i class='fa fa-forward fa-fw pageNroClick pageNroClickAlt' onclick='goPage(" . ($pagina_actual+1) . ")' ></i><i class='fa fa-fast-forward fa-fw pageNroClick pageNroClickAlt' onclick='goPage(" . ($totalpaginas-1) . ")' ></i>";	
	}
	echo $cadena;
}
?>
</div>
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
			<!--th>
				Comprobante
			</th-->
			@permission('cancelar')
			<th>
				Cancelar
			</th>
			@endpermission
			<th>
				Detalle
			</th>
			<th>
				Seguimiento
			</th>
			<th class="thHeaderGrid" onclick="goPage(<?php echo $pagina_actual; ?>,'FECHA_CREACION','<?php echo $sortr; ?>');" >
				Fecha
				<?php 
					if ($sortc == "FECHA_CREACION" && $sortr == "0") echo "<i class='fa fa-arrow-up fa-fw' ></i>"; 
					if ($sortc == "FECHA_CREACION" && $sortr == "1") echo "<i class='fa fa-arrow-down fa-fw' ></i>"; 
				?>
			</th>
			<th class="thHeaderGrid" onclick="goPage(<?php echo $pagina_actual; ?>,'TN','<?php echo $sortr; ?>');" >
				TN
				<?php 
					if ($sortc == "TN" && $sortr == "0") echo "<i class='fa fa-arrow-up fa-fw' ></i>"; 
					if ($sortc == "TN" && $sortr == "1") echo "<i class='fa fa-arrow-down fa-fw' ></i>"; 
				?>
			</th>
			<th class="thHeaderGrid" onclick="goPage(<?php echo $pagina_actual; ?>,'ESTADO_NOMBRE','<?php echo $sortr; ?>');" >
				Estado
				<?php 
					if ($sortc == "ESTADO_NOMBRE" && $sortr == "0") echo "<i class='fa fa-arrow-up fa-fw' ></i>"; 
					if ($sortc == "ESTADO_NOMBRE" && $sortr == "1") echo "<i class='fa fa-arrow-down fa-fw' ></i>"; 
				?>
			</th>
			<th class="thHeaderGrid" onclick="goPage(<?php echo $pagina_actual; ?>,'USUARIO','<?php echo $sortr; ?>');" >
				Env&iacute;o cargado por
				<?php 
					if ($sortc == "USUARIO" && $sortr == "0") echo "<i class='fa fa-arrow-up fa-fw' ></i>"; 
					if ($sortc == "USUARIO" && $sortr == "1") echo "<i class='fa fa-arrow-down fa-fw' ></i>"; 
				?>
			</th>
			<th class="thHeaderGrid" onclick="goPage(<?php echo $pagina_actual; ?>,'PROV_ORIGEN_NOMBRE','<?php echo $sortr; ?>');" >
				Origen
				<?php 
					if ($sortc == "PROV_ORIGEN_NOMBRE" && $sortr == "0") echo "<i class='fa fa-arrow-up fa-fw' ></i>"; 
					if ($sortc == "PROV_ORIGEN_NOMBRE" && $sortr == "1") echo "<i class='fa fa-arrow-down fa-fw' ></i>"; 
				?>
			</th>
			<th class="thHeaderGrid" onclick="goPage(<?php echo $pagina_actual; ?>,'PROV_DESTINO_NOMBRE','<?php echo $sortr; ?>');" >
				Destino
				<?php 
					if ($sortc == "PROV_DESTINO_NOMBRE" && $sortr == "0") echo "<i class='fa fa-arrow-up fa-fw' ></i>"; 
					if ($sortc == "PROV_DESTINO_NOMBRE" && $sortr == "1") echo "<i class='fa fa-arrow-down fa-fw' ></i>"; 
				?>
			</th>
			<th class="thHeaderGrid" onclick="goPage(<?php echo $pagina_actual; ?>,'TIPO_ENTREGA','<?php echo $sortr; ?>');" >
				Tipo de Entrega
				<?php 
					if ($sortc == "TIPO_ENTREGA" && $sortr == "0") echo "<i class='fa fa-arrow-up fa-fw' ></i>"; 
					if ($sortc == "TIPO_ENTREGA" && $sortr == "1") echo "<i class='fa fa-arrow-down fa-fw' ></i>"; 
				?>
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
			<!--td class="table-text-button">
				<div>
					<form class="form-descargar" target="_blank" action="{{url('/')}}/facturas/{{$envio->NROLEGALFACTURA}}/{{$envio->NRODOCSAP}}" method="GET" >
						{{ csrf_field() }}
						<button type="submit" class="btn btn-success">
							<i class="fa fa-btn fa fa-tag"></i>
						</button>
					</form>
				</div>
			</td-->
			@permission('cancelar')
			<td class="table-text-button">
				<div>
					<button type="button" @if (strtoupper($envio->ESTADO_CODIGO) == "CANCEL") disabled="" @endif onclick="cancelar({{ $envio->ID }})" class="btn btn-gris btn-hover-rojo" alt="Cancelar" title="Cancelar" >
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
			<td class="table-text"><div>{{ $envio->TN }}&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</div></td>
			<td class="table-text"><div class="dvEstado-{{$envio->ID}}" >{{ $envio->ESTADO_REPO }}&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</div></td>
			<td class="table-text">
				<div>
				{{ $envio->USUARIO }}				
				</div>
			</td>
			<td class="table-text">
				<div>
				<!-- {{ $envio->PROV_ORIGEN_NOMBRE }} -->
				Sucursal {{ $envio->ORIGEN_SUCURSAL_NOMBRE }}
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
			<td class="table-text">
				<div> {{ $envio->TIPO_ENTREGA }} </div>
			</td>
			
		</tr>
		@endforeach
	</tbody>
</table>


@include('envio.tablaDetalleEnvio')

<div class="pagesDiv" >
<?php echo $cadena; ?>
</div>
