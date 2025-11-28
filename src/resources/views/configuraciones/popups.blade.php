@extends('layouts.app_correo_inicio')
@section('content')
<!-- Create Task Form... -->
	<style>
	.tdEdit{cursor:pointer;font-weight:bold;/*color:crimson;*/}
	.trFila{cursor:pointer;}
	</style>
	<script>
		function borrar(pid){
			confirm2("Seguro que desea borrar el popup: " + pid + " ? ","borrar2('"+pid+"');");
		}
		function borrar2(pid){
			$("#delete_hidden").val(pid);
			document.getElementById("formBorrado").submit();
		}
		function hideAlerts(){
			$(".alert-success").html("");
			$(".alert-warning").html("");
			$(".alert-danger").html("");
			$(".alert-success").hide("");
			$(".alert-warning").hide("");
			$(".alert-danger").hide("");
		}


        
		function modoEditar(pID,pFec_Inicio,pFec_Fin,pTitulo,pCuerpo,pHabilitado,pMandatorio){
			hideAlerts();
			$("#ID").val(pID);
			$("#Fec_Inicio").val(pFec_Inicio);
			$("#Fec_Fin").val(pFec_Fin);
            $("#Titulo").val(pTitulo);
            $("#Cuerpo").val(pCuerpo);
            $("#Habilitado").val(pHabilitado);
            $("#Mandatorio").val(pMandatorio);
			$(".spBotonLabel").html("Modificar");
			document.getElementById("ID").readOnly = true;
		}
		function clean(){
			hideAlerts();
			$("#ID").val("");
			$("#Fec_Inicio").val("");
			$("#Fec_Fin").val("");
            $("#Titulo").val("");
            $("#Cuerpo").val("");
            $("#Habilitado").val("");
            $("#Mandatorio").val("");
			$(".spBotonLabel").html("Insertar");
			document.getElementById("ID").readOnly = false;
			$("#delete_hidden").val("");
		}
		function limpiar(){
			$("#ID").val("");
			$("#Fec_Inicio").val("");
			$("#Fec_Fin").val("");
            $("#Titulo").val("");
            $("#Cuerpo").val("");
            $("#Habilitado").val("");
            $("#Mandatorio").val("");
            $(".spBotonLabel").html("Insertar");
			document.getElementById("ID").readOnly = false;
			$("#delete_hidden").val("");
		}
		jQuery(document).ready(function(){
			limpiar();
		});
	</script>
	<div class="row">
		<div>
			<h1 class="page-header">Popups</h1>
		</div>
        <!-- /.col-lg-12 -->
    </div>
	@include('common.errors')
		 
	<!-- New Task Form -->
	<form action="{{ url('/') }}/admin/popups" method="POST" class="form-horizontal">
		{{ csrf_field() }}
		<!-- Parametros Name -->
		<div class="form-group">
			<label for="task" class="col-sm-2 control-label">ID</label>
			<div class="col-sm-8">
				<input type="text" maxlength="50" name="ID" id="ID" class="form-control">
			</div>				
		</div>
		 <div class="form-group">
			<label for="task" class="col-sm-2 control-date">Fecha Inicio</label>
			<div class="col-sm-8">
				<input type="text" maxlength="255" name="Fec_Inicio" id="Fec_Inicio" class="form-control">
			</div>			
		</div>
        <div class="form-group">
			<label for="task" class="col-sm-2 control-date">Fecha Fin</label>
			<div class="col-sm-8">
				<input type="text" maxlength="255" name="Fec_Fin" id="Fec_Fin" class="form-control">
			</div>			
		</div>
        <div class="form-group">
			<label for="task" class="col-sm-2 control-label">Título</label>
			<div class="col-sm-8">
				<input type="text" maxlength="100" name="Titulo" id="Titulo" class="form-control">
			</div>			
		</div>
        <div class="form-group">
			<label for="task" class="col-sm-2 control-label">Cuerpo</label>
			<div class="col-sm-8">
				<input type="text" maxlength="500" name="Cuerpo" id="Cuerpo" class="form-control">
			</div>			
		</div>
		<div class="form-group">
			<label for="task" class="col-sm-2 control-label">Habilitado</label>
			 <div class="col-sm-8">
				<input type="text" maxlength="10" name="Habilitado" id="Habilitado" class="form-control">
			</div>
		</div>
        <div class="form-group">
			<label for="task" class="col-sm-2 control-label">Mandatorio</label>
			 <div class="col-sm-8">
				<input type="text" maxlength="10" name="Mandatorio" id="Mandatorio" class="form-control">
			</div>
		</div>
		<!-- Add Task Button -->
		<div class="form-group">
			<div class="col-sm-offset-8 col-sm-4">
				<button type="submit" class="btn btn-default">
					<i class="fa fa-plus btnLabel"></i><span class='spBotonLabel'> Insertar</span>
				</button>
				&nbsp;&nbsp;
				<button type="button" class="btn btn-default" onclick="clean();" >
					<i class="fa fa-plus btnClean"></i><span class='spBotonLabelClean'> Limpiar</span>
				</button>
			</div>
		</div>
	</form>
		
	@if (session('status'))
	<div class="alert alert-success" id="alerta1" >
		{{ session('status') }}
	</div>
	@endif
	@if (session('warning'))
		<div class="alert alert-warning" id="alerta2" >
			{{ session('warning') }}
		</div>
	@endif
	 @if (session('message'))
	<div class="message alert-success" id="alerta3" >
		{{ session('message') }}
	</div>
	@endif	
    <!-- Current Tasks -->
    @if (count($items) > 0)
        <div class="panel panel-default">
            <div class="panel-body">
                <table class="table table-striped task-table">
                    <!-- Table Headings -->
                    <thead>
                        <th>ID</th>
                        <th>Fecha Inicio</th>
						<th>Fecha Fin</th>
						<th>Titulo</th>
                        <th>Cuerpo</th>
                        <th>Habilitado</th>
                        <th>Mandatorio</th>
                    </thead>
                    <!-- Table Body -->
                    <tbody>
                        @foreach ($items as $item)
                            <tr class="trFila" onclick="modoEditar('{{ $item->ID }}','{{ $item->Fec_Inicio }}','{{ $item->Fec_Fin }}','{{ $item->Titulo }}','{{ $item->Cuerpo }}','{{ $item->Habilitado }}','{{ $item->Mandatorio }}');" >
                                <!-- Task Name -->
                                <td class="table-text tdEdit" >
                                    <div>{{ $item->ID }}</div>
                                </td>
								<td class="table-text">
                                    <div>{{ $item->Fec_Inicio }}</div>
                                </td>
								<td class="table-text">
                                    <div>{{ $item->Fec_Fin }}</div>
                                </td>
                                <td class="table-text">
                                    <div>{{ $item->Titulo }}</div>
                                </td>
                                <td class="table-text">
                                    <div>{{ $item->Cuerpo }}</div>
                                </td>
                                <td class="table-text">
                                    <div>{{ $item->Habilitado }}</div>
                                </td>
                                <td class="table-text">
                                    <div>{{ $item->Mandatorio }}</div>
                                </td>
                                <td>
									<button type="button" onclick="borrar('{{ $item->ID }}');" class="btn btn-default" ><i class="fa fa-trash-o fa-fw"></i> Borrar</button>
								</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
		<form action="{{ url('/') }}/admin/delpopup" id="formBorrado" method="post" >
			{{ csrf_field() }}
			<input type="hidden" id="delete_hidden" name="ID" value="" />
		</form>	
    @endif	
@endsection
<?php echo $modals; ?>