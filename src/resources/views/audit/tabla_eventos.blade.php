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
			<th class="thHeaderGrid" onclick="goPage(<?php echo $pagina_actual; ?>,'ID','<?php echo $sortr; ?>');" >
				Id 
				<?php 	if ($sortc == "ID" && $sortr == "0") echo "<i class='fa fa-arrow-up fa-fw' ></i>"; 
						if ($sortc == "ID" && $sortr == "1") echo "<i class='fa fa-arrow-down fa-fw' ></i>"; 
				?>
			</th>
			<th class="thHeaderGrid" onclick="goPage(<?php echo $pagina_actual; ?>,'USER_EMAIL','<?php echo $sortr; ?>');" >
				Usuario 
				<?php 
					if ($sortc == "USER_EMAIL" && $sortr == "0") echo "<i class='fa fa-arrow-up fa-fw' ></i>"; 
					if ($sortc == "USER_EMAIL" && $sortr == "1") echo "<i class='fa fa-arrow-down fa-fw' ></i>"; 
				?>
			</th>
			<th class="thHeaderGrid" onclick="goPage(<?php echo $pagina_actual; ?>,'AUDIT_TYPE','<?php echo $sortr; ?>');" >
				Tipo Auditoria 
				<?php 
					if ($sortc == "AUDIT_TYPE" && $sortr == "0") echo "<i class='fa fa-arrow-up fa-fw' ></i>"; 
					if ($sortc == "AUDIT_TYPE" && $sortr == "1") echo "<i class='fa fa-arrow-down fa-fw' ></i>"; 
				?>
			</th>
			<th class="thHeaderGrid" onclick="goPage(<?php echo $pagina_actual; ?>,'IP','<?php echo $sortr; ?>');" >
				IP 
				<?php 
					if ($sortc == "IP" && $sortr == "0") echo "<i class='fa fa-arrow-up fa-fw' ></i>"; 
					if ($sortc == "IP" && $sortr == "1") echo "<i class='fa fa-arrow-down fa-fw' ></i>"; 
				?>
				</th>
			<th class="thHeaderGrid" onclick="goPage(<?php echo $pagina_actual; ?>,'AGENTE','<?php echo $sortr; ?>');" >Agente 
				<?php 
					if ($sortc == "AGENTE" && $sortr == "0") echo "<i class='fa fa-arrow-up fa-fw' ></i>"; 
					if ($sortc == "AGENTE" && $sortr == "1") echo "<i class='fa fa-arrow-down fa-fw' ></i>"; 
					?>
			</th>
			<th class="thHeaderGrid" onclick="goPage(<?php echo $pagina_actual; ?>,'URL','<?php echo $sortr; ?>');" >
				URL 
				<?php 
					if ($sortc == "URL" && $sortr == "0") echo "<i class='fa fa-arrow-up fa-fw' ></i>"; 
					if ($sortc == "URL" && $sortr == "1") echo "<i class='fa fa-arrow-down fa-fw' ></i>"; 
				?>
			</th>
			<th class="thHeaderGrid" onclick="goPage(<?php echo $pagina_actual; ?>,'VALORES','<?php echo $sortr; ?>');" >
				Valores 
				<?php 
					if ($sortc == "VALORES" && $sortr == "0") echo "<i class='fa fa-arrow-up fa-fw' ></i>"; 
					if ($sortc == "VALORES" && $sortr == "1") echo "<i class='fa fa-arrow-down fa-fw' ></i>"; 
				?>
			</th>
	</thead>
	<tbody>
		@foreach ($eventos as $evento)
		<tr>
			<td class="table-text"><div>{{ $evento->FECHA_CREACION }}&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</div></td>
			<td class="table-text"><div>{{ $evento->ID }}&nbsp;&nbsp;&nbsp;&nbsp;</div></td>
			<td class="table-text"><div>{{ $evento->USER_EMAIL }} {{ $evento->USER_LASTNAME }} {{ $evento->USER_NAME }}&nbsp;&nbsp;&nbsp;&nbsp;</div></td>
			<td class="table-text"><div>{{ $evento->AUDIT_TYPE }}&nbsp;&nbsp;&nbsp;&nbsp;</div></td>
			<td class="table-text"><div>{{ $evento->IP }}&nbsp;&nbsp;&nbsp;&nbsp;</div></td>
			<td class="table-text"><div>{{ $evento->AGENTE }}&nbsp;&nbsp;&nbsp;&nbsp;</div></td>
			<td class="table-text"><div>{{ $evento->URL }}&nbsp;&nbsp;&nbsp;&nbsp;</div></td>
			<td class="table-text"><div>{{ $evento->VALORES }}&nbsp;&nbsp;&nbsp;&nbsp;</div></td>
		</tr>
		@endforeach
	</tbody>
</table>
<div class="pagesDiv" >
<?php echo $cadena; ?>
</div>