<style>
.pagesDiv{text-align: center;}
.pageNroClick{margin-left:5px;margin-right:5px;cursor:pointer;font-weight:bold;}
.pageNro{text-decoration:underline;}
.pageNroClickActual{margin-left:5px;margin-right:5px;}
.thHeaderGrid{cursor:pointer;white-space:nowrap;}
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
			<th id="thSelTodos" >
				<div class="checkbox checkbox-primary">
					<input id="chkSeleccionarTodos" type="checkbox"  name="chk_envios_todos" onclick="selTodos(this);">
					<label for="chkSeleccionarTodos" style="white-space:nowrap;font-weight:bold;">
						Sel. Todos
					</label>
				</div>				
				<!--input id="chkSeleccionarTodos" type="checkbox" name="chk_envios_todos" onclick="selTodos(this);" />&nbsp;Sel. Todos -->
			</th>
			<th>Operaciones</th>
			<th class="thHeaderGrid" onclick="goPage(<?php echo $pagina_actual; ?>,'FECHA_CREACION','<?php echo $sortr; ?>');" >
				Fecha
				<?php 
					if ($sortc == "FECHA_CREACION" && $sortr == "0") echo "<i class='fa fa-arrow-up fa-fw' ></i>"; 
					if ($sortc == "FECHA_CREACION" && $sortr == "1") echo "<i class='fa fa-arrow-down fa-fw' ></i>"; 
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
			<th class="thHeaderGrid" onclick="goPage(<?php echo $pagina_actual; ?>,'ESTADO_NOMBRE','<?php echo $sortr; ?>');" >
				Estado actual
				<?php 
					if ($sortc == "ESTADO_NOMBRE" && $sortr == "0") echo "<i class='fa fa-arrow-up fa-fw' ></i>"; 
					if ($sortc == "ESTADO_NOMBRE" && $sortr == "1") echo "<i class='fa fa-arrow-down fa-fw' ></i>"; 
				?>
			</th>
	</thead>
	<tbody>
		@foreach ($envios as $envio)
		<tr>
			<td>
				<div class="checkbox checkbox-primary">
					<input type="checkbox" class="chkSelecTodosId" name="chk_envios" class="chkboxes" id="{{$envio->ID}}" />
					<label for="{{$envio->ID}}" >&nbsp;</label>
				</div>
			</td>
			<td class="table-text">
				<div>
					<button type="button"  class="btn btn-info   botondetalles" alt="Ver" title="Ampliar detalles de este envío" onclick="detalles({{ $envio->ID }});" >
						<i class="fa fa-btn fa fa-search-plus"></i>
					</button>
					<button type="button" onclick="activa({{ $envio->ID  }})" class="btn btn-success" alt="Activar" title="Activar" >
						<i class="fa fa-btn fa fa-mail-forward"></i>
					</button>
					<button type="button" onclick="borrarSel({{ $envio->ID }})" class="btn btn-danger" alt="Borrar" title="Borrar" >
						<i class="fa fa-btn fa-trash"></i>
					</button>
				</div>
			</td>
			<td class="table-text"><div>{{ $envio->FECHA_CREACION }}&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</div></td>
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
			<td class="table-text">
				<div>
				{{ $envio->ESTADO_NOMBRE }}
				</div>
			</td>
		</tr>
		@endforeach
	</tbody>
</table>


@include('envio.tablaDetalleEnvio')

<div class="pagesDiv" >
<?php echo $cadena; ?>
</div>
