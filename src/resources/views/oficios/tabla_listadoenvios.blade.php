<style>
.pagesDiv{text-align: center;}
.pageNroClick{margin-left:5px;margin-right:5px;cursor:pointer;font-weight:bold;}
.pageNro{text-decoration:underline;}
.pageNroClickActual{margin-left:5px;margin-right:5px;}
.thHeaderGrid{cursor:pointer;}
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
			<th class="thHeaderGrid" onclick="goPage(<?php echo $pagina_actual; ?>,'FECHA_CREACION','<?php echo $sortr; ?>');" >
				Fecha de creaci&oacute;n 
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
			<th class="thHeaderGrid" onclick="goPage(<?php echo $pagina_actual; ?>,'LARGO','<?php echo $sortr; ?>');" >
				Largo
				<?php 
					if ($sortc == "LARGO" && $sortr == "0") echo "<i class='fa fa-arrow-up fa-fw' ></i>"; 
					if ($sortc == "LARGO" && $sortr == "1") echo "<i class='fa fa-arrow-down fa-fw' ></i>"; 
				?>
			</th>
				<th class="thHeaderGrid" onclick="goPage(<?php echo $pagina_actual; ?>,'ANCHO','<?php echo $sortr; ?>');" >
				Ancho
				<?php 
					if ($sortc == "ANCHO" && $sortr == "0") echo "<i class='fa fa-arrow-up fa-fw' ></i>"; 
					if ($sortc == "ANCHO" && $sortr == "1") echo "<i class='fa fa-arrow-down fa-fw' ></i>"; 
				?>
			</th>
				<th class="thHeaderGrid" onclick="goPage(<?php echo $pagina_actual; ?>,'ALTURA','<?php echo $sortr; ?>');" >
				Altura
				<?php 
					if ($sortc == "ALTURA" && $sortr == "0") echo "<i class='fa fa-arrow-up fa-fw' ></i>"; 
					if ($sortc == "ALTURA" && $sortr == "1") echo "<i class='fa fa-arrow-down fa-fw' ></i>"; 
				?>
			</th>
				<th class="thHeaderGrid" onclick="goPage(<?php echo $pagina_actual; ?>,'PESO','<?php echo $sortr; ?>');" >
				Peso
				<?php 
					if ($sortc == "PESO" && $sortr == "0") echo "<i class='fa fa-arrow-up fa-fw' ></i>"; 
					if ($sortc == "PESO" && $sortr == "1") echo "<i class='fa fa-arrow-down fa-fw' ></i>"; 
				?>
			</th>
			<th class="thHeaderGrid" onclick="goPage(<?php echo $pagina_actual; ?>,'PROV_ORIGEN_NOMBRE','<?php echo $sortr; ?>');" >
				Provincia de origen
				<?php 
					if ($sortc == "PROV_ORIGEN_NOMBRE" && $sortr == "0") echo "<i class='fa fa-arrow-up fa-fw' ></i>"; 
					if ($sortc == "PROV_ORIGEN_NOMBRE" && $sortr == "1") echo "<i class='fa fa-arrow-down fa-fw' ></i>"; 
				?>
			</th>
			</th>
			<th class="thHeaderGrid" onclick="goPage(<?php echo $pagina_actual; ?>,'ORIGEN_SUCURSAL_NOMBRE','<?php echo $sortr; ?>');" >
				Sucursal de origen
				<?php 
					if ($sortc == "ORIGEN_SUCURSAL_NOMBRE" && $sortr == "0") echo "<i class='fa fa-arrow-up fa-fw' ></i>"; 
					if ($sortc == "ORIGEN_SUCURSAL_NOMBRE" && $sortr == "1") echo "<i class='fa fa-arrow-down fa-fw' ></i>"; 
				?>
			</th>
			<th class="thHeaderGrid" onclick="goPage(<?php echo $pagina_actual; ?>,'PROV_DESTINO_NOMBRE','<?php echo $sortr; ?>');" >
				Provincia destino
				<?php 
					if ($sortc == "PROV_DESTINO_NOMBRE" && $sortr == "0") echo "<i class='fa fa-arrow-up fa-fw' ></i>"; 
					if ($sortc == "PROV_DESTINO_NOMBRE" && $sortr == "1") echo "<i class='fa fa-arrow-down fa-fw' ></i>"; 
				?>
			</th>
			</th>
			<th class="thHeaderGrid" onclick="goPage(<?php echo $pagina_actual; ?>,'DESTINO_SUCURSAL_NOMBRE','<?php echo $sortr; ?>');" >
				Sucursal destino
				<?php 
					if ($sortc == "DESTINO_SUCURSAL_NOMBRE" && $sortr == "0") echo "<i class='fa fa-arrow-up fa-fw' ></i>"; 
					if ($sortc == "DESTINO_SUCURSAL_NOMBRE" && $sortr == "1") echo "<i class='fa fa-arrow-down fa-fw' ></i>"; 
				?>
			</th>
			<th class="thHeaderGrid" onclick="goPage(<?php echo $pagina_actual; ?>,'DESTINO_CALLE','<?php echo $sortr; ?>');" >
				Destino Calle
				<?php 
					if ($sortc == "DESTINO_CALLE" && $sortr == "0") echo "<i class='fa fa-arrow-up fa-fw' ></i>"; 
					if ($sortc == "DESTINO_CALLE" && $sortr == "1") echo "<i class='fa fa-arrow-down fa-fw' ></i>"; 
				?>
			</th>
			<th class="thHeaderGrid" onclick="goPage(<?php echo $pagina_actual; ?>,'DESTINO','<?php echo $sortr; ?>');" >
				Destinatario
				<?php 
					if ($sortc == "DESTINO" && $sortr == "0") echo "<i class='fa fa-arrow-up fa-fw' ></i>"; 
					if ($sortc == "DESTINO" && $sortr == "1") echo "<i class='fa fa-arrow-down fa-fw' ></i>"; 
				?>
			</th>
			<th class="thHeaderGrid" onclick="goPage(<?php echo $pagina_actual; ?>,'TIPO_ENTREGA','<?php echo $sortr; ?>');" >
				Tipo de Entrega
				<?php 
					if ($sortc == "TIPO_ENTREGA" && $sortr == "0") echo "<i class='fa fa-arrow-up fa-fw' ></i>"; 
					if ($sortc == "TIPO_ENTREGA" && $sortr == "1") echo "<i class='fa fa-arrow-down fa-fw' ></i>"; 
				?>
			</th>
			<!--th class="thHeaderGrid" onclick="goPage(<?php echo $pagina_actual; ?>,'ESTADO_NOMBRE','<?php echo $sortr; ?>');" >
				Estado
				<?php 
					if ($sortc == "ESTADO_NOMBRE" && $sortr == "0") echo "<i class='fa fa-arrow-up fa-fw' ></i>"; 
					if ($sortc == "ESTADO_NOMBRE" && $sortr == "1") echo "<i class='fa fa-arrow-down fa-fw' ></i>"; 
				?>
			</th-->
	</thead>
	<tbody>
		@foreach ($envios as $envio)
		<tr>
			<td class="table-text"><div>{{ $envio->FECHA_CREACION }}&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</div></td>
			<td class="table-text"><div>{{ $envio->TN }}&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</div></td>
			
			<td class="table-text"><div>{{ $envio->LARGO }}&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</div></td>
			<td class="table-text"><div>{{ $envio->ANCHO }}&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</div></td>
			<td class="table-text"><div>{{ $envio->ALTURA }}&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</div></td>
			<td class="table-text"><div>{{ ($envio->PESO)/1000 }}&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</div></td>
			
			<td class="table-text"><div>{{ $envio->PROV_ORIGEN_NOMBRE }}&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</div></td>
			<td class="table-text"><div>{{ $envio->ORIGEN_SUCURSAL_NOMBRE }}&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</div></td>
			<td class="table-text"><div>{{ $envio->PROV_DESTINO_NOMBRE }}&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</div></td>
			<td class="table-text"><div>{{ $envio->DESTINO_SUCURSAL_NOMBRE }}&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</div></td>
			<td class="table-text"><div>{{ $envio->DESTINO_CALLE }}&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</div></td>
			<td class="table-text"><div>{{ $envio->DESTINO }}&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</div></td>
			<td class="table-text"><div>{{ $envio->TIPO_ENTREGA }}&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</div></td>
			<!--td class="table-text"><div>{{ $envio->ESTADO_NOMBRE }}&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</div></td-->
											
		</tr>
		@endforeach
	</tbody>
</table>
<div class="pagesDiv" >
<?php echo $cadena; ?>
</div>