@extends('layouts.app_correo')
@section('content')
<style>.dvsep{height:40px;}.dvsep20{height:20px;}.control-label{text-align:right;}.hReq{font-weight:bold;color:red !important;}
#fdesde{max-width:110px;background-color:white;}
#fhasta{max-width:110px;background-color:white;}
.sidebar-nav{display:none;}
#page-wrapper{margin-left:0px !important;}
#inputsFiltrosTxt{margin-bottom:20px;margin-left:15px;}
.chkBoxesPermisos{display:inline !important;}
</style>
<script>
function limpiar(){
	$('#rol').val("");
	$("#contenedor_tabla").html("");
	$("#nombre").val("");
	$("#nombre_a_mostrar").val("");
	$("#descripcion").val("");
}
jQuery(document).ready(function(){
	$.ajaxSetup({    
	headers: {'X-CSRF-TOKEN': '<?php echo csrf_token() ?>'}
	});
	limpiar();
});
function guardar(){
	
	var mensaje = "";
	
	if (myTrim($("#nombre").val()) == ""){
		mensaje += "Nombre del permiso<br>";
	}
	if (myTrim($("#nombre_a_mostrar").val()) == ""){
		mensaje += "Nombre a mostrar<br>";
	}
	if (myTrim($("#descripcion").val()) == ""){
		mensaje += "Descripci&oacute;n<br>";
	}
	
	if (mensaje != ""){
		
		alert2("Debe completar los siguientes campos:<br>" + mensaje);
		return;
		
	} else 	{
			loading();
			var poststr = '_token = <?php echo csrf_token() ?>';
				poststr += '&permiso=' + $("#nombre").val() + "&nombre_a_mostrar=" + $("#nombre_a_mostrar").val() + "&descripcion=" + $("#descripcion").val();
			var url= "{{ url('/') }}";
			window.jQuery.ajax({
			type: "POST",
			url: url + '/adminpermisosset',
			data: poststr,
			dataType: 'json',
			success: function(result){
				unloading();
				var mensaje = "";
				if ( (result == undefined ) || (result.msg == undefined ) )
					mensaje = "Hubo un error, intentelo nuevamente.";
				else
					mensaje = result.msg;
				
				if ( (result == undefined ) || (result.error == undefined ) )
					result.error = "1";
				
				if (result.error == "1")
				alert2(mensaje);
				else
				alert2(mensaje,"limpiar();");
				
			},
			error: function(XMLHttpRequest, textStatus, errorThrown){
				unloading();
				on_error_session(XMLHttpRequest, textStatus, errorThrown);
			},
			dataFilter: function (data, type) { return data; }
			});
		
		}
}
function goCheck(permiso){
	if (permiso == ""){
		getPermisosByRol($("#rol").val());
		return;
	} else 	{
			loading();
			var poststr = '_token = <?php echo csrf_token() ?>';
				poststr += '&rol_id=' + $("#rol").val() + "&permiso_id=" + permiso;
			var url= "{{ url('/') }}";
			window.jQuery.ajax({
			type: "POST",
			url: url + '/setterpermisosbyrol',
			data: poststr,
			dataType: 'text',
			success: function(result){
				unloading();
				if (result == undefined )
					result = "Hubo un error, intentelo nuevamente.";
				
				alert2(result,"recargaRol();");
				
			},
			error: function(XMLHttpRequest, textStatus, errorThrown){
				unloading();
				on_error_session(XMLHttpRequest, textStatus, errorThrown);
			},
			dataFilter: function (data, type) { return data; }
			});
		
		}
}
function recargaRol(){
	getPermisosByRol($("#rol").val());
}
function getPermisosByRol(valor){
	if (valor == ""){
		$("#contenedor_tabla").html("");
		return;
	} else 	{
			loading();
			var poststr = '_token = <?php echo csrf_token() ?>';
				poststr += '&rol_id=' + valor;			
			var url= "{{ url('/') }}";
			window.jQuery.ajax({
			type: "POST",
			url: url + '/getpermissionbyrol',
			data: poststr,
			dataType: 'text',
			success: function(result){
				unloading();
				if (result == undefined )
					result = "Hubo un error, intentelo nuevamente.";
				
				$("#contenedor_tabla").html(result);
				
			},
			error: function(XMLHttpRequest, textStatus, errorThrown){
				unloading();
				on_error_session(XMLHttpRequest, textStatus, errorThrown);
			},
			dataFilter: function (data, type) { return data; }
			});
		
		}
}
</script>
<div class="envio minHContainer" >
    <div class="row" >
		<div >
			<h1 class="page-header"><span class="fa fa-key fa-fw" style="font-size:2em;vertical-align:middle;color:#aaa"></span> Administrar permisos</h1>
		</div>
    </div>   
	<div class="panel panel-default">                        
		<div class="panel-body">		
				<div class="form-group">
					<div class="col-sm-12">
						Nuevo permiso
					</div>
				</div>
				<div id="inputsFiltros" >
					<div class="form-group">
						<label class="col-sm-2 control-label">Nombre del permiso (A-Z 0-9 y _)</label>   
						<div class="col-sm-3">
							<input type="text" name="nombre" id="nombre" class="form-control" value="" maxlength="50" />
						</div>
						<label class="col-sm-2 control-label">Nombre a mostrar</label>   
						<div class="col-sm-3">
							<input type="text" name="nombre_a_mostrar" id="nombre_a_mostrar" class="form-control" value="" maxlength="50" />
						</div>
					</div>
					<div class="row row-div dvsep" id="row_1"><div class="col-lg-6" id="row_2_col_1"></div><div class="col-lg-6" id="row_2_col_2"></div></div>
					<div class="form-group">
						<label class="col-sm-2 control-label">Descripci&oacute;n</label>   
						<div class="col-sm-3">
							<input type="text" name="descripcion" id="descripcion" class="form-control" value="" maxlength="50" />
						</div>
						<div class="col-sm-3">
							<button class="btn btn-success" id="btnConsulta" onclick="guardar();" >Guardar nuevo permiso</button>
						</div>
					</div>
				</div>
				<div class="row row-div dvsep" id="row_1"><div class="col-lg-6" id="row_2_col_1"></div><div class="col-lg-6" id="row_2_col_2"></div></div>
				<div id="inputsFiltros" >
					<div class="form-group">
						<label class="col-sm-2 control-label">Roles</label>   
						<div class="col-sm-5">
							 <select onchange="getPermisosByRol(this.value);" class="form-control" name="rol" id="rol" required >
								 <option value="" selected="selected">Cualquier rol ...</option>
								 @foreach ($roles as $rol)
										<option value="{{ $rol->id }}">{{ $rol->name }} - {{ $rol->display_name }}</option>
								@endforeach
							</select>
						</div>
					</div>
				</div>
		</div>
	</div>
    <!-- Bootstrap Boilerplate... -->
    <div class="row">
         <div class="col-lg-12">
            <!-- Current Envios -->
                <div class="panel panel-default">
                    <div class="panel-heading">
                        Permisos del rol
                    </div>
                    <div class="panel-body">
						<div class="table-responsive" id="contenedor_tabla" >
						
						</div>					 
                    </div>
                </div>			
        </div>
    </div>
 </div>	
<?php echo $modals; ?>
@endsection


    
