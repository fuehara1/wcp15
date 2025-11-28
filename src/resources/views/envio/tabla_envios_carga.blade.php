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
	<?php usort($envios, array('App\Http\Controllers\EnviosController', 'compararEnvios')) ?>
		
	@foreach ($envios as $envio)
		@if( $origen_provincia != $envio->origen_provincia_cotiza)	
			<?php $origen_provincia = $envio->origen_provincia_cotiza;?>
			@include('envio.partials.head_origen')			<!-- boton agrupador -->
			@include('envio.partials.head_cabecera_tabla')	<!-- nombres -->	
		@endif
		@include('envio.partials.body')
	@endforeach	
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
