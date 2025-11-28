@extends('layouts.app_correo')
@section('content')
<style>.dvsep{height:40px;}.dvsep20{height:20px;}.control-label{text-align:right;}.hReq{font-weight:bold;color:red !important;}
#fdesde{max-width:110px;background-color:white;}
#fhasta{max-width:110px;background-color:white;}
.sidebar-nav{display:none;}
#page-wrapper{margin-left:0px !important;}
#inputsFiltrosTxt{margin-bottom:20px;margin-left:15px;}
.chkBoxesRoles{display:inline !important;}
#resultado_busqueda div {
    cursor: pointer; 
}

#resultado_busqueda div:hover {
    background-color: #f0f0f083 !important;
    transition: background-color 0.3s ease;
}


</style>
<script>
//20180710GC
function limpiar(){
	$('#user_id').val("");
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
		mensaje += "Nombre del rol<br>";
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
				poststr += '&rol=' + $("#nombre").val() + "&nombre_a_mostrar=" + $("#nombre_a_mostrar").val() + "&descripcion=" + $("#descripcion").val();
			var url= "{{ url('/') }}";
			window.jQuery.ajax({
			type: "POST",
			url: url + '/adminrolesset',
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
function goCheck(rol){
	var id = $("#user_id").val();
	if (rol == ""){
		getRolbyUser(id);
		return;
	} else 	{
			loading();
			var poststr = '_token=' + '<?php echo csrf_token() ?>';
				poststr += '&user_id=' + $("#user_id").val() + "&rol_id=" + rol;
			var url= "{{ url('/') }}";
			window.jQuery.ajax({
			type: "POST",
			url: url + '/setterrolbyuser',
			data: poststr,
			dataType: 'text',
			success: function(result){
				unloading();
				if (result == undefined )
					result = "Hubo un error, intentelo nuevamente.";
				
					alert2(result, `recargaUser(${id});`);
				
			},
			error: function(XMLHttpRequest, textStatus, errorThrown){
				unloading();
				console.error("Error:", textStatus, errorThrown);
				// console.log("Response Text:", XMLHttpRequest.responseText);
				on_error_session(XMLHttpRequest, textStatus, errorThrown);
			},
			dataFilter: function (data, type) { return data; }
			});
		
		}
}
function recargaUser(id) {
    getRolbyUser(id);
}
function getRolbyUser(valor){
	if (valor == ""){
		$("#contenedor_tabla").html("");
		return;
	} else 	{
			loading();
			var poststr = '_token = <?php echo csrf_token() ?>';
				poststr += '&user_id=' + valor;			
			var url= "{{ url('/') }}";
			window.jQuery.ajax({
			type: "POST",
			url: url + '/getrolbyuser',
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

$(document).ready(function () {
    $("#buscar_usuario").keypress(function (e) {
        if (e.which == 13) {
            buscarUsuario();
        }
    });
});

function buscarUsuario() {
    var query = $("#buscar_usuario").val();

    if (query.length < 4) {
        $("#resultado_busqueda").html('<p>Ingrese al menos 4 caracteres para buscar.</p>').show();
        return;
    }

    $.ajax({
        type: "GET",
        url: "{{ url('/') }}/buscar-usuario",
        data: { email: query },
        dataType: 'json',
        success: function(data) {
            $("#resultado_busqueda").html("");
            if (data.length) {
                data.forEach(function(usuario) {
                    $("#resultado_busqueda").append(`<div onclick="selectUsuario('${usuario.id}', '${usuario.email}')">${usuario.email} - ${usuario.lastname} - ${usuario.name}</div>`);
                });
                $("#resultado_busqueda").show();
            } else {
                $("#resultado_busqueda").html('<p>No se encontraron usuarios.</p>');
                $("#resultado_busqueda").show();
            }
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
            console.error("Error en la búsqueda:", errorThrown);
            $('#resultado_busqueda').html('<p>Error al buscar el usuario.</p>');
            $("#resultado_busqueda").show();
        }
    });
}

function selectUsuario(id, email) {
    $("#buscar_usuario").val(email);
    $("#user_id").val(id);
    getRolbyUser(id);
    $("#resultado_busqueda").hide();
}


</script>
<div class="envio minHContainer" >
    <div class="row" >
		<div >
			<h1 class="page-header"><span class="fa fa-male fa-fw" style="font-size:2em;vertical-align:middle;color:#aaa"></span> Administrar roles</h1>
		</div>
    </div>   
	<div class="panel panel-default">                        
		<div class="panel-body">		
				<div class="form-group">
					<div class="col-sm-12">
						Nuevo rol
					</div>
				</div>
				<div id="inputsFiltros" >
					<div class="form-group">
						<label class="col-sm-2 control-label">Nombre del rol (A-Z 0-9 y _)</label>   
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
							<button class="btn btn-success" id="btnConsulta" onclick="guardar();" >Guardar nuevo rol</button>
						</div>
					</div>
				</div>
				<div class="row row-div dvsep" id="row_1"><div class="col-lg-6" id="row_2_col_1"></div><div class="col-lg-6" id="row_2_col_2"></div></div>
				{{-- <div id="inputsFiltros" >
					<div class="form-group">
						<label class="col-sm-2 control-label">Usuarios</label>   
						<div class="col-sm-5">
							 <select onchange="getRolbyUser(this.value);" class="form-control" name="user" id="user" required >
								 <option value="" selected="selected">Cualquier usuario ...</option>
								 @foreach ($usuarios as $usuario)
										<option value="{{ $usuario->id }}">{{ $usuario->email }} - {{ $usuario->lastname }} - {{ $usuario->name }} </option>
								@endforeach
							</select>
						</div>
					</div>
				</div> --}}
				<div id="inputsFiltros">
					<div class="form-group">
						<label class="col-sm-2 control-label">Usuarios</label>
						<div class="col-sm-5">
							<input type="email" id="buscar_usuario" class="form-control" name="buscar_usuario" />
							<input type="hidden" id="user_id" name="user_id" />
							<div id="resultado_busqueda" class="dropdown-content"></div>
						</div>
						<button class="btn btn-primary" id="btnBuscar" onclick="buscarUsuario()">Buscar</button>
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
                        Roles del usuario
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


    
