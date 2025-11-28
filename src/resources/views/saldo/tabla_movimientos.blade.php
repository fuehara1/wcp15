<table class="table table-striped envio-table">
	<thead> 
			<th class="thHeaderGrid thCab" id="thfechaEntradareal" onclick="fsortTable('fechaEntradareal');" order="" >
				Fecha
				<i class="fa fa-arrow-down fa-fw arrows_grilla" id="fechaEntradareal_ArrowDown" style="display:none;" ></i>
				<i class="fa fa-arrow-up fa-fw arrows_grilla" id="fechaEntradareal_ArrowUp" style="display:none;" ></i>
			</th>
			<th class="thHeaderGrid thCab" id="thimportereal" onclick="fsortTable('importereal');" order="" >
				Monto
				<i class="fa fa-arrow-down fa-fw arrows_grilla" id="importereal_ArrowDown" style="display:none;" ></i>
				<i class="fa fa-arrow-up fa-fw arrows_grilla" id="importereal_ArrowUp" style="display:none;" ></i>
			</th>
			<th class="thHeaderGrid thCab" id="thtipoMovimiento" onclick="fsortTable('tipoMovimiento');" order="" >
				Descripci&oacute;n
				<i class="fa fa-arrow-down fa-fw arrows_grilla" id="tipoMovimiento_ArrowDown" style="display:none;" ></i>
				<i class="fa fa-arrow-up fa-fw arrows_grilla" id="tipoMovimiento_ArrowUp" style="display:none;" ></i>
			</th>
	</thead>
	<tbody id="tableBody" >
	{{--
		@foreach ($movimientos as $movimiento)
		<tr>
			<td class="table-text">
				<div class="col_sm_4">
				{{ $movimiento->fechaEntrada }}
				</div>
			</td>
			<td class="table-text">
				<div class="col_sm_4">
				<?php
				// $importe = str_replace(',', '.', $movimiento->importe);
				// $importe = number_format($importe, 0, ',', '.');
				// echo (float)$importe;
				?>
				$ {{ $movimiento->importe }}
				</div>
			</td>
			<td class="table-text">
				<div class="col_sm_4">
				{{ $movimiento->tipoMovimiento }}
				</div>
			</td>
		</tr>
		@endforeach
	--}}	
	</tbody>
</table>
<div id="globalContainer" style="display:none;" >
	
	<[@@@@@]>
	{{ $jsonmovimientos }}
	<[@@@@@]>
	
	<td class="table-text">
		<div class="col_sm_4">
		[%fechaEntrada%]
		</div>
	</td>
	<td class="table-text">
		<div class="col_sm_4">
		$ [%importe%]
		</div>
	</td>
	<td class="table-text">
		<div class="col_sm_4">
		[%tipoMovimiento%]
		</div>
	</td>
	<[@@@@@]>
	
</div>