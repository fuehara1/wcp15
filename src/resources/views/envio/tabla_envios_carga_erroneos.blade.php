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
		<th>Medio de Pago</th>
		<th>N° operación</th>
		<th>Monto</th>
		<th>Fecha y hora</th>
	</thead>		
	<tbody>
	@foreach ($envios as $envio)
		<tr>
			<td class="table-text chkEnvios"> 
				<div class="*checkbox *checkbox-primary">   
					<input type="checkbox" class="chkSelecTodosId *chkboxes {{$envio->id_pedido}}" name="chk_envios"  id="{{$envio->id_pedido}}" onclick="cambioEstadoChk(this);" padre="{{$envio->id_pedido}}_radio" />
					<label for="{{$envio->id_pedido}}">&nbsp;</label>
				</div>
			</td>
			<td class="table-text"><div>{{ $envio->descripcion }}</div></td>
			<td class="table-text"><div>{{ $envio->payment_id ?? '' }}</div></td>
			<td class="table-text"><div>$ {{ $envio->monto }}</div></td>
			<td class="table-text"><div>{{ $envio->created_at }}</div></td>						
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

@include('envio.tablaDetalleEnvio')
