@extends('layouts.app_correo')
@section('content')
<style>.dvsep{height:40px;}.dvsep20{height:20px;}.control-label{text-align:right;}.hReq{font-weight:bold;color:red !important;}
#fdesde{max-width:110px;background-color:white;}
#fhasta{max-width:110px;background-color:white;}
.sidebar-nav{display:none;}
#page-wrapper{margin-left:0px !important;}
#inputsFiltrosTxt{margin-bottom:20px;margin-left:15px;}
</style>
<script src="{{ asset('js/datelang_bootstrap.js') }}"></script>	
<script>
var filtros = "";
var filtrotexto = "";
function limpiar(){
	$('#fdesde').val("");
	$('#fhasta').val("");
	$('#usuario').val("");
	$('#textobusuqeda').val("");
	$("#contenedor_tabla").html("");
	filtros = "";
	filtrotexto = "";
	resetOrders();
	$("#btnConsulta").show();
	$("#btnLimpia").hide();
	$("#btnDescarga").hide();
	$("#inputsFiltros").show();
	$("#inputsFiltrosTxt").hide();
	$("#inputsFiltrosTxt").html("");
}
function ocultarFiltrosInputs(){
	$("#btnConsulta").hide();
	$("#btnLimpia").show();
	$("#btnDescarga").show();
	$("#inputsFiltros").hide();
	$("#inputsFiltrosTxt").html(filtrotexto);
	$("#inputsFiltrosTxt").show();
}
function resetOrders(){
	pag = "0";
	sortc = "FECHA_CREACION";
	sortr = "1";
}
jQuery(document).ready(function(){
	$.ajaxSetup({    
	headers: {'X-CSRF-TOKEN': '<?php echo csrf_token() ?>'}
	});
	$('#fdesde').datepicker({language: 'spa'});
	$('#fhasta').datepicker({language: 'spa'});
	limpiar();
});
function goPage(_pag,_sortc,_sortr){
	if (_pag == undefined) _pag = $("#pag").val();
	if (_sortc == undefined) _sortc = $("#sortc").val();
	if (_sortr != undefined) {
		if (_sortr == "0") _sortr = "1"; else _sortr = "0";
	} else {
			_sortr = $("#sortr").val();
	}
	consultar(_pag,_sortc,_sortr);
}
function consultar(_pag,_sortc,_sortr){
	if ((myTrim($("#fdesde").val()) == "") && (myTrim($("#fhasta").val()) == "") && (myTrim($("#usuario").val()) == "") && (myTrim($("#textobusuqeda").val()) == "")){
		alert2("Al menos debe ingresar un valor para realizar la b&uacute;squeda<br/>");
	} else 	{
			loading();
			if (_pag == undefined){
				resetOrders();
			}else 	{
					pag = _pag;
					sortc = _sortc;
					sortr = _sortr;
					}
			var poststr = '_token = <?php echo csrf_token() ?>';
			filtros = "";
			filtros += "&fdesde=" + $("#fdesde").val();
			filtros += "&fhasta=" + $("#fhasta").val();
			filtros += "&usuario=" + $("#usuario").val();
			filtros += "&textobusuqeda=" + myTrim($("#textobusuqeda").val());
			filtros += "&pag=" + pag;
			filtros += "&sortc=" + sortc;
			filtros += "&sortr=" + sortr;
			poststr += filtros;
			
			filtrotexto = "";
			if ($("#fdesde").val()!= "")
			filtrotexto += "Fecha desde: " + $("#fdesde").val() + " ";
			if ($("#fhasta").val()!= "")
			filtrotexto += "Fecha hasta: " + $("#fhasta").val() + " ";
		
			if ($("#usuario").val()!= "")
			filtrotexto += "Usuario: " + $("#usuario" ).val() + " ";
		
			if ($("#textobusuqeda").val()!= "")
			filtrotexto += "Valor buscado: " + $("#textobusuqeda").val() + " ";

			var url= "{{ url('/') }}";
			window.jQuery.ajax({
			type: "POST",
			url: url + '/qauditget',
			data: poststr,
			dataType: 'text',
			success: function(result){
				unloading();
				var mensaje = "";
				if (result == undefined)
					mensaje = "Hubo un error, intentelo nuevamente.";
				else
					mensaje = result;
					$("#contenedor_tabla").html(mensaje);
				ocultarFiltrosInputs();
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
			<h1 class="page-header"><!--span class="fa fa-user-secret fa-fw" style="font-size:3em;vertical-align:middle;color:#aaa"></span-->Consulta de auditor&iacute;a</h1>
		</div>
    </div>   
	<div class="panel panel-default">                        
		<div class="panel-body">		
				<div class="form-group">
					<div class="col-sm-12">
						Filtros de la consulta
					</div>
				</div>
				<div class="row row-div dvsep" id="row_1"><div class="col-lg-6" id="row_2_col_1"></div><div class="col-lg-6" id="row_2_col_2"></div></div>
				<div id="inputsFiltrosTxt" ></div>
				<div id="inputsFiltros" >
					<div class="row form-group">
						<div class="form-group">
							<label class="col-sm-2 control-label">Usuario</label>   
							<div class="col-sm-3">
								 <!-- <select class="form-control" name="usuario" id="usuario" required >
									 <option value="" selected="selected">Cualquier usuario ...</option>
									 @foreach ($usuarios as $usuario)
											<option value="{{ $usuario->id }}">{{ $usuario->lastname }} - {{ $usuario->name }} - {{$usuario->email }}</option>
									@endforeach
								</select> -->
								<input type="number" name="usuario" id="usuario" class="form-control" value="" maxlength="10" />
							</div>
							<label class="col-sm-2 control-label">Texto a buscar</label>   
							<div class="col-sm-3">
								<input type="text" name="textobusuqeda" id="textobusuqeda" class="form-control" value="" maxlength="190" />
							</div>
						</div>
					</div>
						<!--div class="row row-div dvsep" id="row_2"><div class="col-lg-6" id="row_2_col_1"></div><div class="col-lg-6" id="row_2_col_2"></div></div-->
					<div class="row form-group">
						<div class="form-group">
							<label class="col-sm-2 control-label">Fecha desde</label>   
							<div class="col-sm-3">
								<input type="text" name="fdesde" id="fdesde" class="form-control" data-date-end-date="0d" value="" maxlength="10" readonly />
							</div>
							<label class="col-sm-2 control-label">Fecha hasta</label>   
							<div class="col-sm-3">
								<input type="text" name="fhasta" id="fhasta" class="form-control" data-date-end-date="0d" value="" maxlength="10" readonly />
							</div>
						</div>
					</div>	
					<!--div class="row row-div dvsep" id="row_2"><div class="col-lg-6" id="row_2_col_1"></div><div class="col-lg-6" id="row_2_col_2"></div></div-->
				</div>
				<div class="form-group">
					<div class="col-sm-8">
						<button class="btn btn-success" id="btnConsulta" onclick="consultar();" ><!--i class="fa fa-btn fa fa-search"></i--> Consultar</button>
						<button class="btn btn-success" id="btnLimpia" onclick="limpiar();" ><!--i class="fa fa-btn fa fa-search-minus"></i-->&nbsp;Limpiar b&uacute;squeda</button>
						<!--button class="btn btn-success" id="btnDescarga" onclick="archivarSel();" ><i class="fa fa-btn fa fa-cloud-download"></i>&nbsp;Descargar resultado</button-->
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
                        Eventos del sistema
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


    
