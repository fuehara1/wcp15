@extends('layouts.app_correo_inicio')

@section('content')
    <!-- Create Task Form... -->
	<style>
	.tdEdit{cursor:pointer;font-weight:bold;/*color:crimson;*/}
	.trFila{cursor:pointer;}
	</style>
	<script>
		function borrar(pid,pidform){
			confirm2("Seguro que desea borrar el WS: " + pid + " ? ","borrar2('" + pidform + "');");
		}
		function borrar2(pidform){
			document.getElementById(pidform).submit();
		}
		function hideAlerts(){
			$(".alert-success").html("");
			$(".alert-warning").html("");
			$(".alert-danger").html("");
			$(".alert-success").hide("");
			$(".alert-warning").hide("");
			$(".alert-danger").hide("");
		}
		function modoEditar(pID,pDESCRIPCION,pVALOR){
			hideAlerts();
			$("#ID").val(pID);
			$("#DESCRIPCION").val(pDESCRIPCION);
			$("#VALOR").val(pVALOR);
			$(".spBotonLabel").html("Modificar");
			document.getElementById("ID").readOnly = true;
		}
		function clean(){
			hideAlerts();
			$("#ID").val("");
			$("#DESCRIPCION").val("");
			$("#VALOR").val("");
			$(".spBotonLabel").html("Insertar");
			document.getElementById("ID").readOnly = false;
			$("#delete_hidden").val("");
		}
		function limpiar(){
			$("#ID").val("");
			$("#DESCRIPCION").val("");
			$("#VALOR").val("");
			$(".spBotonLabel").html("Insertar");
			document.getElementById("ID").readOnly = false;
			$("#delete_hidden").val("");
		}
		jQuery(document).ready(function(){
			limpiar();
		});
	</script>
	<div class="row">
                <div >
                    <h1 class="page-header">WS</h1>
                </div>
                <!-- /.col-lg-12 -->
    </div>
		  @include('common.errors')
		 
	<!-- New Task Form -->
        <form action="{{ url('/') }}/admin/ws" method="POST" class="form-horizontal">
            {{ csrf_field() }}

            <!-- WS Name -->
            <div class="form-group">
                <label for="task" class="col-sm-2 control-label">Nombre</label>
                <div class="col-sm-2">
                    <input type="text" maxlength="50" name="ID" id="ID" class="form-control">
                </div>				
            </div>
			 <div class="form-group">
                <label for="task" class="col-sm-2 control-label">Descripción</label>
                <div class="col-sm-4">
                    <input type="text" maxlength="255" name="DESCRIPCION" id="DESCRIPCION" class="form-control">
                </div>			
            </div>
			<div class="form-group">
				<label for="task" class="col-sm-2 control-label">URL</label>
				 <div class="col-sm-6">
                    <input type="text" maxlength="255" name="VALOR" id="VALOR" class="form-control">
                </div>
            </div>
            <!-- Add Task Button -->
            <div class="form-group">
                <div class="col-sm-offset-8 col-sm-8">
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
		<div class="alert alert-success">
			{{ session('status') }}
		</div>
		@endif
		@if (session('warning'))
			<div class="alert alert-warning">
				{{ session('warning') }}
			</div>
		@endif
		 @if (session('message'))
		<div class="message alert-success">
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
                        <th>WS</th>
                        <th>&nbsp;</th>
						<th>&nbsp;</th>
                    </thead>
                    <!-- Table Body -->
                    <tbody>
                        @foreach ($items as $item)
                            <tr class="trFila" onclick="modoEditar('{{ $item->ID }}','{{ $item->DESCRIPCION }}','{{ $item->VALOR }}');" >
                                <!-- Task Name -->
                                <td class="table-text tdEdit">
                                    <div>{{ $item->ID }}</div>
                                </td>
								 <td class="table-text">
                                    <div>{{ $item->DESCRIPCION }}</div>
                                </td>
								<td class="table-text">
                                    <div>{{ $item->VALOR }}</div>
                                </td>
                                <td>
								<form action="{{ url('/') }}/admin/ws/{{$item->ID}}" id="formDelete_{{$item->ID}}" method="post">
									{{ csrf_field() }}
									{{ method_field('delete') }}
									<button type="button" onclick="borrar('{{$item->ID}}','formDelete_{{$item->ID}}');" class="btn btn-default" ><i class="fa fa-trash-o fa-fw"></i> Borrar</button>
								</form>
								</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection
<?php echo $modals; ?>