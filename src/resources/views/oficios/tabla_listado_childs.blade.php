<style>
.pagesDiv{text-align: center;}
.pageNroClick{margin-left:5px;margin-right:5px;cursor:pointer;font-weight:bold;}
.pageNro{text-decoration:underline;}
.pageNroClickActual{margin-left:5px;margin-right:5px;}
.thHeaderGrid{cursor:pointer;}
.table-text-button {width:50px !important;}
.btnCambiarEnvio{padding-right:100px !important;}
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
			<th id="thSelTodos" ><input id="chkSeleccionarTodos" type="checkbox" name="chk_envios_todos" onclick="selTodos(this);" />
			<label for="chkSeleccionarTodos"></label>Sel. Todos</th>
			<th>
				Tomar control del env&iacute;o
			</th>
			<th class="thHeaderGrid" onclick="goPage(<?php echo $pagina_actual; ?>,'FECHA_CREACION','<?php echo $sortr; ?>');" >
				Fecha
				<?php 
					if ($sortc == "FECHA_CREACION" && $sortr == "0") echo "<i class='fa fa-arrow-up fa-fw' ></i>"; 
					if ($sortc == "FECHA_CREACION" && $sortr == "1") echo "<i class='fa fa-arrow-down fa-fw' ></i>"; 
				?>
			</th>
			<th class="thHeaderGrid" onclick="goPage(<?php echo $pagina_actual; ?>,'SUBUSUARIO','<?php echo $sortr; ?>');" >
				Usuario 
				<?php 
					if ($sortc == "SUBUSUARIO" && $sortr == "0") echo "<i class='fa fa-arrow-up fa-fw' ></i>"; 
					if ($sortc == "SUBUSUARIO" && $sortr == "1") echo "<i class='fa fa-arrow-down fa-fw' ></i>"; 
				?>
			</th>
			<th class="thHeaderGrid" onclick="goPage(<?php echo $pagina_actual; ?>,'ESTADO_NOMBRE','<?php echo $sortr; ?>');" >
				Estado 
				<?php 
					if ($sortc == "ESTADO_NOMBRE" && $sortr == "0") echo "<i class='fa fa-arrow-up fa-fw' ></i>"; 
					if ($sortc == "ESTADO_NOMBRE" && $sortr == "1") echo "<i class='fa fa-arrow-down fa-fw' ></i>"; 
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
			
	</thead>
	<tbody>
		@foreach ($envios as $envio)
		<tr>
			<td><input type="checkbox"  padre="chkSeleccionarTodos" class="chkSelecTodosId" name="chk_envios" class="chkboxes" id="{{$envio->ID}}"  onclick="cambioEstadoChk()" />
				<label for="{{$envio->ID}}"></label
			</td>
			<td class="table-text-button">
				<div class="btnCambiarEnvio" >
					<button type="button" onclick="cambiarEnvio({{ $envio->ID }},'{{ $envio->SUBUSUARIO }}')" class="btn btn-gris btn-hover-azul" alt="Tomar control" title="Tomar control" >
						<svg class="icono_svg"><use xlink:href="#icono-toma-paquete"></use></svg> 
					</button>
					&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
				</div>
			</td>
			<td class="table-text"><div>{{ $envio->FECHA_CREACION }}&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</div></td>
			<td class="table-text"><div>{{ $envio->SUBUSUARIO }}&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</div></td>
			<td class="table-text"><div>{{ $envio->ESTADO_NOMBRE }}&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</div></td>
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

<script>
function cambioEstadoChk(){
	vpadre= 'chkSeleccionarTodos';
	if ( $('input:checkbox[padre="'+ vpadre +'"]').length == $('input:checkbox[padre="'+ vpadre +'"]:checked').length  ) {
		$('#' + vpadre).prop('checked',true);
	} else {
		$('#' + vpadre).prop('checked',false);
	}
}

</script>

<div class="pagesDiv" >
<?php echo $cadena; ?>
</div>
