<style>
	.btn{margin-bottom:2px;}
	td.table-text.chkEnvios {
	    padding-left: 45px;
		width: 150px;
	}
	th#thSelTodos {
	    padding-left: 45px;
		width: 150px;
	}

	.table>caption+thead>tr>td, .table>caption+thead>tr>th, .table>colgroup+thead>tr>td, .table>colgroup+thead>tr>th, .table>thead>tr>td, .table>thead>tr>th {
	    background-color: #f0f0f0;;
	}

	thead.origen >tr>td , thead.origen >tr:first-child>td{
		 background-color: #E9E9E9 !important;
	}
</style>

<table class="table table-striped envio-table">
	<thead class="cabeceratabla"> 
		<th>&nbsp;</th>
	    <th>Operación</th>
	   	<th class="text-center">Cámara</th>
		<th class="text-center">Nro Expediente</th>
		<th class="text-center">Año</th>
		<th class="text-center">Cant. de gestiones</th>
		<th class="text-center">Estado</th>
		<th class="text-center">Comentario</th>
	</thead>			
	<tbody>
		@foreach ($envios as $envio)													
			<?php $origen_sucursal = $envio->origen_sucursal ; ?>	
			<tr>
				<td class="table-text chkEnvios"> 
					<div class="*checkbox *checkbox-primary">   
						<input type="checkbox" class="chkSelecTodosId *chkboxes {{$envio->origen_sucursal}}" name="chk_envios"  id="{{$envio->id}}" onclick="cambioEstadoChk(this);" padre="{{$envio->origen_sucursal}}_radio" />
						<label for="{{$envio->id}}">&nbsp;</label>
					</div>
				</td>
				<td class="id-envio">
					<div class="row">
						<div style="float:left;margin-left:5px;">
							<button style="float:left;" type="button" onclick="borrarSel({{ $envio->id }})" class="btn btn-gris btn-xs btn-hover-azul" alt="Borrar" title="Borrar" >
								<i class="fa fa-btn fa-trash"></i>
							</button>
						</div>
					</div>
				</td>
				<td class="table-text"><div class="text-center">{{ $envio->camara_oficio }}</div></td>
				<td class="table-text"><div class="text-center">{{ $envio->expe_oficio }} </div></td>
				<td class="table-text"><div class="text-center">{{ $envio->year_oficio }}</div></td>				
				<td class="table-text"><div class="text-center">{{ $envio->cantidad }}</div></td>
				<td class="table-text"><div class="text-center">{{ $envio->estadoWeb }}</div></td>
				<td class="table-text"><div class="text-center">{{ $envio->comentario }}</div></td>						
			</tr>
		@endforeach	
	</tbody>
</table>

<script>
	function cambioEstadoChk(m){
		vpadre= $(m).attr('padre');
		if ( $('input:checkbox[padre="'+ vpadre +'"]').length == $('input:checkbox[padre="'+ vpadre +'"]:checked').length  ) {
			$('#' + vpadre).prop('checked',true);
		} else {
			$('#' + vpadre).prop('checked',false);
		}
	}
</script>
